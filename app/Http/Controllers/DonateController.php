<?php

namespace App\Http\Controllers;

use App\Enums\FishCriterion;
use App\Mail\DonationConfirmed;
use App\Models\Article;
use App\Models\Donate;
use App\Models\Fish;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DonateController extends Controller
{
    /**
     * At most 5 whole-number digits and 2 decimals.
     */
    private const AMOUNT_RULES = ['required', 'numeric', 'regex:/^\d{1,5}(?:\.\d{1,2})?$/', 'min:0.5', 'max:99999'];

    private const FREQUENCY_RULES = ['required', 'in:one_time,monthly'];

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        // Coming back to this page (or failing to log in from the modal) keeps the donation the donor already chose.
        $formDefaults = [
            'frequency' => 'one_time',
            'amount' => 10,
            'currency' => 'EUR',
            'country' => '',
            'project_id' => '',
            ...$request->session()->get('pending_donation', []),
        ];

        // Donating from an article preselects that article's project.
        $linkedProject = $this->findProject($request->integer('project') ?: null);

        if ($linkedProject !== null) {
            $formDefaults['country'] = $linkedProject->country;
            $formDefaults['project_id'] = $linkedProject->id;
        }

        $projects = Project::query()
            ->acceptingDonations()
            ->orderBy('country')
            ->orderBy('name')
            ->get(['id', 'name', 'country']);

        return view('donate', [
            'projectsByCountry' => $projects->groupBy('country'),
            'projectArticles' => $this->articlesForProjects($projects, $request->integer('article') ?: null),
            'formDefaults' => $formDefaults,
            'initialImpactEstimate' => $this->formatImpactEstimate(
                (float) $formDefaults['amount'],
                $formDefaults['frequency'],
            ),
            'unlockableFishByCountry' => Fish::query()
                ->where('criteria', FishCriterion::DonatedToCountry->value)
                ->whereIn('criteria_value', $projects->pluck('country')->unique())
                ->orderBy('id')
                ->get()
                ->groupBy('criteria_value'),
            'collectedFishIds' => $request->user()?->fish->pluck('id') ?? collect(),
        ]);
    }

    public function impact(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'amount' => self::AMOUNT_RULES,
            'frequency' => self::FREQUENCY_RULES,
        ]);

        return response()->json([
            'impact' => $this->formatImpactEstimate(
                (float) $validated['amount'],
                $validated['frequency'],
            ),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $donation = $request->validate([
            'frequency' => self::FREQUENCY_RULES,
            'amount' => self::AMOUNT_RULES,
            'currency' => ['required', 'in:EUR,USD'],
            'country' => [
                'required',
                'string',
                Rule::exists('projects', 'country')->whereNot('status', Project::STATUS_COMPLETED),
            ],
            'project_id' => [
                'required',
                'integer',
                Rule::exists('projects', 'id')
                    ->where('country', $request->input('country'))
                    ->whereNot('status', Project::STATUS_COMPLETED),
            ],
        ], [
            'country.required' => __('Please select a country and project for your donation.'),
            'project_id.required' => __('Please select a project for your donation.'),
        ]);

        $request->session()->put('pending_donation', $donation);

        // A changed donation has to pass the details step again before it can be paid.
        if ($request->session()->has('pending_payment')) {
            $request->session()->put('pending_payment.details_confirmed', false);
        }

        if ($donation['frequency'] === 'monthly' && $request->user() === null) {
            return $this->askForAccount($request);
        }

        if ($request->wantsJson()) {
            return response()->json(['redirect' => route('donate.confirmation')]);
        }

        return redirect()->route('donate.confirmation');
    }

    public function confirmation(Request $request): View|RedirectResponse|JsonResponse
    {
        $donation = $this->pendingDonation($request);

        if ($donation === null) {
            return redirect()->route('donate.create');
        }

        $user = $request->user();
        $isMonthly = $donation['frequency'] === 'monthly';

        if ($isMonthly && $user === null) {
            return $this->askForAccount($request);
        }

        $unpaidDonation = $this->findUnpaidDonation($request);

        return view('donation_confirmation', [
            'donation' => $donation,
            'step' => $this->isReadyForPayment($request, $unpaidDonation) && $request->query('step') !== 'details' ? 'payment' : 'details',
            'details' => match (true) {
                $unpaidDonation !== null => $request->session()->get('pending_payment.details'),
                $user !== null => $user->only(['name', 'surname', 'email']),
                default => ['name' => '', 'surname' => '', 'email' => ''],
            },
            'projectName' => $this->findProject($donation['project_id'] ?? null)?->name,
            'impactEstimate' => $this->formatImpactEstimate(
                (float) $donation['amount'],
                $donation['frequency'],
            ),
        ]);
    }

    /**
     * The terms and conditions a donor agrees to before starting a monthly donation.
     */
    public function terms(): View
    {
        return view('donation_terms', [
            'organisation' => config('donations.organisation'),
            'termsVersion' => config('donations.terms_version'),
        ]);
    }

    /**
     * Save the confirmed donation as pending and continue to the (mock) payment step.
     */
    public function submitConfirmation(Request $request): RedirectResponse
    {
        $donation = $this->pendingDonation($request);

        if ($donation === null) {
            return redirect()->route('donate.create');
        }

        if ($donation['frequency'] === 'monthly' && $request->user() === null) {
            return redirect()->route('donate.confirmation');
        }

        $isMonthly = $donation['frequency'] === 'monthly';

        $this->normaliseBusinessNumbers($request);

        $contact = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'is_business' => ['nullable', 'boolean'],
            // Business details are only kept for a business donation, which needs a KvK or a VAT number.
            'company_name' => ['exclude_unless:is_business,1', 'required', 'string', 'max:255'],
            'kvk_number' => ['exclude_unless:is_business,1', 'nullable', 'required_without:vat_number', 'digits:8'],
            'vat_number' => ['exclude_unless:is_business,1', 'nullable', 'required_without:kvk_number', 'regex:/^[A-Z]{2}[A-Z0-9]{2,12}$/'],
            'accept_terms' => $isMonthly ? ['accepted'] : ['exclude'],
        ], [
            'accept_terms.accepted' => __('Please agree to the terms of your monthly donation.'),
            'kvk_number.required_without' => __('Please enter the KvK number or the VAT number of your business.'),
            'vat_number.required_without' => __('Please enter the KvK number or the VAT number of your business.'),
            'kvk_number.digits' => __('A KvK number has exactly 8 digits.'),
            'vat_number.regex' => __('Enter the VAT number with its country code, for example NL123456789B01.'),
        ]);
        unset($contact['accept_terms']);

        $project = $this->findProject($donation['project_id'] ?? null);

        if ($project === null) {
            $request->session()->forget('pending_donation');

            return redirect()->route('donate.create')->withErrors([
                'project_id' => __('The selected project is no longer available. Please choose another project.'),
            ]);
        }

        $unpaidDonation = $this->findUnpaidDonation($request);

        $savedDonation = DB::transaction(function () use ($request, $donation, $contact, $project, $unpaidDonation, $isMonthly): Donate {
            $donor = $request->user() ?? User::findOrCreateGuest($contact['email'], $contact['name'], $contact['surname']);

            $attributes = [
                'user_id' => $donor->getKey(),
                'project_id' => $project->id,
                'amount' => $this->toCents($donation['amount']),
                'next_payment' => null,
                'status' => Donate::STATUS_PENDING,
                'monthly' => $isMonthly,
                // Proof of which monthly donation terms the donor agreed to, and when.
                'terms_accepted_at' => $isMonthly ? now() : null,
                'terms_version' => $isMonthly ? config('donations.terms_version') : null,
                'company_name' => $contact['company_name'] ?? null,
                'kvk_number' => $contact['kvk_number'] ?? null,
                'vat_number' => $contact['vat_number'] ?? null,
            ];

            // Coming back from the payment page updates the unpaid donation instead of adding a duplicate.
            if ($unpaidDonation !== null) {
                $unpaidDonation->update($attributes);

                return $unpaidDonation;
            }

            return Donate::query()->create($attributes);
        });

        $request->session()->put('pending_payment', [
            'donation_id' => $savedDonation->id,
            'details' => $contact,
            'details_confirmed' => true,
        ]);

        return redirect()->route('donate.confirmation');
    }

    /**
     * Accept the mock card details and mark the donation as fulfilled. Card details are never stored.
     */
    public function pay(Request $request): RedirectResponse
    {
        $donation = $this->pendingDonation($request);
        $unpaidDonation = $this->findUnpaidDonation($request);

        if ($donation === null || $unpaidDonation === null) {
            return redirect()->route('donate.create');
        }

        if (! $this->isReadyForPayment($request, $unpaidDonation)) {
            return redirect()->route('donate.confirmation');
        }

        $request->validate([
            'card_number' => ['required', 'digits_between:12,19'],
            'expiry_month' => ['required', 'integer', 'between:1,12'],
            'expiry_year' => ['required', 'digits:2'],
            'cvc' => ['required', 'digits_between:3,4'],
        ]);

        // A card stays valid until the end of its expiry month.
        $expiryDate = Carbon::create(2000 + (int) $request->input('expiry_year'), (int) $request->input('expiry_month'), 1)->endOfMonth();

        if ($expiryDate->isPast()) {
            throw ValidationException::withMessages([
                'expiry_month' => 'This card has expired.',
            ]);
        }

        $unpaidDonation->markAsPaid();
        $unpaidDonation->user?->recordDonationForStreak();
        $unlockedFish = $unpaidDonation->user->awardFish();

        Mail::to($unpaidDonation->user)->send(new DonationConfirmed($unpaidDonation));
        $unpaidDonation->update(['confirmation_sent_at' => now()]);

        $details = $request->session()->get('pending_payment.details');

        $request->session()->put('completed_donation', [
            'donation' => $donation,
            'contact' => [
                'name' => trim($details['name'].' '.$details['surname']),
                'email' => $details['email'],
                'companyName' => $unpaidDonation->company_name,
                'kvkNumber' => $unpaidDonation->kvk_number,
                'vatNumber' => $unpaidDonation->vat_number,
            ],
            'projectName' => $unpaidDonation->project?->name,
            'nextPaymentDate' => $unpaidDonation->next_payment?->format('d/m/Y'),
            'accountEmail' => $unpaidDonation->user?->email,
            // A donor without an account gets a link to claim one in the confirmation email.
            'donatedAsGuest' => $unpaidDonation->user?->guest === true,
            // A logged out donor whose email has an account must log in to see this donation there.
            'donatedWhileLoggedOut' => $request->user() === null,
            // The fish this donation unlocked, shown on the thank you page.
            'unlockedFishIds' => $unlockedFish->pluck('id')->all(),
        ]);
        $request->session()->forget(['pending_donation', 'pending_payment']);

        return redirect()->route('donate.thank-you');
    }

    public function thankYou(Request $request): View|RedirectResponse
    {
        $completedDonation = $request->session()->get('completed_donation');

        if (! is_array($completedDonation)) {
            return redirect()->route('donate.create');
        }

        return view('donation_thank_you', [
            ...$completedDonation,
            'unlockedFish' => Fish::query()->whereKey($completedDonation['unlockedFishIds'] ?? [])->get(),
        ]);
    }

    /**
     * Monthly donations need an account: open the login/register modal on the donate page.
     * After logging in or registering, the donor continues to the confirmation page.
     */
    private function askForAccount(Request $request): RedirectResponse|JsonResponse
    {
        if ($request->wantsJson()) {
            return response()->json([
                'requires_account' => true,
                'return_to' => route('donate.confirmation'),
            ]);
        }

        return redirect()->route('donate.create')->with([
            'open_auth_modal' => 'register',
            'auth_return_to' => route('donate.confirmation'),
        ]);
    }

    /**
     * The donation chosen on the donate page, if the donor has chosen one this session.
     *
     * @return array{frequency: string, amount: string, currency: string, country: string, project_id: int|string}|null
     */
    private function pendingDonation(Request $request): ?array
    {
        $donation = $request->session()->get('pending_donation');

        return is_array($donation) ? $donation : null;
    }

    /**
     * Accept KvK and VAT numbers as people write them, with spaces, dots or dashes and in lowercase.
     */
    private function normaliseBusinessNumbers(Request $request): void
    {
        foreach (['kvk_number', 'vat_number'] as $field) {
            if (is_string($request->input($field))) {
                $request->merge([$field => strtoupper((string) preg_replace('/[\s.\-]/', '', $request->input($field)))]);
            }
        }
    }

    /**
     * The project with this id, as long as it still accepts donations.
     */
    private function findProject(int|string|null $projectId): ?Project
    {
        if ($projectId === null || $projectId === '') {
            return null;
        }

        return Project::query()->acceptingDonations()->find($projectId, ['id', 'name', 'country']);
    }

    /**
     * The article shown for each project on the donate page: the linked article for its own project, otherwise the latest one.
     *
     * @param  Collection<int, Project>  $projects
     * @return Collection<int, Article>
     */
    private function articlesForProjects(Collection $projects, ?int $linkedArticleId): Collection
    {
        $articles = Article::query()
            ->unarchived()
            ->whereIn('project_id', $projects->pluck('id'))
            ->latest()
            ->latest('id')
            ->get(['id', 'project_id', 'title', 'summary', 'created_at']);

        return $articles
            ->sortByDesc(fn (Article $article): bool => $article->id === $linkedArticleId)
            ->unique('project_id')
            ->keyBy('project_id');
    }

    /**
     * This session's donation that is saved but still waiting for payment, if any.
     */
    private function findUnpaidDonation(Request $request): ?Donate
    {
        $donationId = $request->session()->get('pending_payment.donation_id');

        if ($donationId === null) {
            return null;
        }

        return Donate::query()->pending()->find($donationId);
    }

    /**
     * Whether the donor confirmed their details for the current unpaid donation, so it can be paid.
     */
    private function isReadyForPayment(Request $request, ?Donate $unpaidDonation): bool
    {
        return $unpaidDonation !== null
            && $request->session()->get('pending_payment.details_confirmed') === true;
    }

    /**
     * Convert a validated donation amount (at most two decimals) to whole cents.
     */
    private function toCents(float|int|string $amount): int
    {
        return (int) round((float) $amount * 100);
    }

    private function formatImpactEstimate(float $amount, string $frequency): string
    {
        $bottleCount = (int) ceil($amount * 53 * ($frequency === 'monthly' ? 12 : 1));

        if ($bottleCount < 1000) {
            $formattedCount = (string) $bottleCount;
        } else {
            $thousands = ceil($bottleCount / 100) / 10;

            if ($thousands >= 1000) {
                $millions = ceil($thousands / 100) / 10;
                $formattedCount = rtrim(rtrim(number_format($millions, 1, '.', ''), '0'), '.').'M';
            } else {
                $formattedCount = rtrim(rtrim(number_format($thousands, 1, '.', ''), '0'), '.').'k';
            }
        }

        return $formattedCount.' bottles'.($frequency === 'monthly' ? ' per year' : '');
    }
}
