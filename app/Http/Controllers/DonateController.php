<?php

namespace App\Http\Controllers;

use App\Models\Donate;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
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

        $projectsByCountry = Project::query()
            ->orderBy('country')
            ->orderBy('name')
            ->get(['id', 'name', 'country'])
            ->groupBy('country');

        return view('donate', [
            'projectsByCountry' => $projectsByCountry,
            'formDefaults' => $formDefaults,
            'initialImpactEstimate' => $this->formatImpactEstimate(
                (float) $formDefaults['amount'],
                $formDefaults['frequency'],
            ),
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
            'country' => ['required', 'string', Rule::exists('projects', 'country')],
            'project_id' => [
                'required',
                'integer',
                Rule::exists('projects', 'id')->where('country', $request->input('country')),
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
                $isMonthly => $user->only(['name', 'surname', 'email']),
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

        $contact = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'is_business' => ['nullable', 'boolean'],
            'company_name' => ['required_if:is_business,1', 'nullable', 'string', 'max:255'],
        ]);

        $project = $this->findProject($donation['project_id'] ?? null);

        if ($project === null) {
            $request->session()->forget('pending_donation');

            return redirect()->route('donate.create')->withErrors([
                'project_id' => __('The selected project is no longer available. Please choose another project.'),
            ]);
        }

        $unpaidDonation = $this->findUnpaidDonation($request);

        $savedDonation = DB::transaction(function () use ($request, $donation, $contact, $project, $unpaidDonation): Donate {
            $donor = $request->user() ?? User::query()->firstOrCreate(
                ['email' => Str::lower($contact['email'])],
                [
                    'name' => $contact['name'],
                    'surname' => $contact['surname'],
                    'password' => Str::random(40),
                ],
            );

            $attributes = [
                'user_id' => $donor->getKey(),
                'project_id' => $project->id,
                'amount' => $this->toCents($donation['amount']),
                'next_payment' => null,
                'status' => Donate::STATUS_PENDING,
                'monthly' => $donation['frequency'] === 'monthly',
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

        $unpaidDonation->markAsPaid();

        $details = $request->session()->get('pending_payment.details');

        $request->session()->put('completed_donation', [
            'donation' => $donation,
            'contact' => [
                'name' => trim($details['name'].' '.$details['surname']),
                'email' => $details['email'],
                'companyName' => $details['company_name'] ?? null,
            ],
            'projectName' => $unpaidDonation->project?->name,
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

        return view('donation_thank_you', $completedDonation);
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

    private function findProject(int|string|null $projectId): ?Project
    {
        if ($projectId === null || $projectId === '') {
            return null;
        }

        return Project::query()->find($projectId, ['id', 'name', 'country']);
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
