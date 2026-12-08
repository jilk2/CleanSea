<?php

namespace App\Http\Controllers;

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
     * Display a listing of the resource.
     */
    public function index() {}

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

        $projectsByCountry = DB::table('projects')
            ->select('id', 'name', 'country')
            ->orderBy('country')
            ->orderBy('name')
            ->get()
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
            'amount' => ['required', 'numeric', 'regex:/^\d{1,5}(?:\.\d{1,2})?$/', 'min:0.5', 'max:99999'],
            'frequency' => ['required', 'in:one_time,monthly'],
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
            'frequency' => ['required', 'in:one_time,monthly'],
            'amount' => ['required', 'numeric', 'regex:/^\d{1,5}(?:\.\d{1,2})?$/', 'min:0.5', 'max:99999'],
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

    public function confirmation(Request $request): View|RedirectResponse
    {
        $donation = $request->session()->get('pending_donation');

        if (! is_array($donation)) {
            return redirect()->route('donate.create');
        }

        $user = $request->user();

        if ($donation['frequency'] === 'monthly' && $user === null) {
            return redirect()->route('donate.create')->with([
                'open_auth_modal' => 'register',
                'auth_return_to' => route('donate.confirmation'),
            ]);
        }

        $name = '';
        $surname = '';
        $email = '';

        if ($donation['frequency'] === 'monthly') {
            $name = $user->name;
            $surname = $user->surname;
            $email = $user->email;
        }

        $hasUnpaidDonation = $this->findUnpaidDonationId($request) !== null;

        return view('donation_confirmation', [
            'donation' => $donation,
            'step' => $this->isReadyForPayment($request) && $request->query('step') !== 'details' ? 'payment' : 'details',
            'details' => $hasUnpaidDonation
                ? $request->session()->get('pending_payment.details')
                : ['name' => $name, 'surname' => $surname, 'email' => $email],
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
        $donation = $request->session()->get('pending_donation');

        if (! is_array($donation)) {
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

        $unpaidDonationId = $this->findUnpaidDonationId($request);

        $donationId = DB::transaction(function () use ($request, $donation, $contact, $project, $unpaidDonationId): int {
            $donor = $request->user() ?? User::query()->firstOrCreate(
                ['email' => Str::lower($contact['email'])],
                [
                    'name' => $contact['name'],
                    'surname' => $contact['surname'],
                    'password' => Str::random(40),
                ],
            );

            $values = [
                'user_id' => $donor->getKey(),
                'project_id' => $project->id,
                'amount' => $this->toCents($donation['amount']),
                'country' => $project->country,
                'status' => 'Pending',
                'monthly' => $donation['frequency'] === 'monthly',
                'updated_at' => now(),
            ];

            // Coming back from the payment page updates the unpaid donation instead of adding a duplicate.
            if ($unpaidDonationId !== null) {
                DB::table('donations')->where('id', $unpaidDonationId)->update($values);

                return $unpaidDonationId;
            }

            return DB::table('donations')->insertGetId([...$values, 'created_at' => now()]);
        });

        $request->session()->put('pending_payment', [
            'donation_id' => $donationId,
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
        $donation = $request->session()->get('pending_donation');
        $unpaidDonationId = $this->findUnpaidDonationId($request);

        if (! is_array($donation) || $unpaidDonationId === null) {
            return redirect()->route('donate.create');
        }

        if (! $this->isReadyForPayment($request)) {
            return redirect()->route('donate.confirmation');
        }

        $request->validate([
            'card_number' => ['required', 'digits_between:12,19'],
            'expiry_month' => ['required', 'integer', 'between:1,12'],
            'expiry_year' => ['required', 'digits:2'],
            'cvc' => ['required', 'digits_between:3,4'],
        ]);

        DB::table('donations')->where('id', $unpaidDonationId)->update([
            'status' => 'Fulfilled',
            'updated_at' => now(),
        ]);

        $projectId = DB::table('donations')->where('id', $unpaidDonationId)->value('project_id');

        $details = $request->session()->get('pending_payment.details');

        $request->session()->put('completed_donation', [
            'donation' => $donation,
            'contact' => [
                'name' => trim($details['name'].' '.$details['surname']),
                'email' => $details['email'],
                'companyName' => $details['company_name'] ?? null,
            ],
            'projectName' => $this->findProject($projectId)?->name,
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
     * @return object{id: int, name: string, country: string}|null
     */
    private function findProject(int|string|null $projectId): ?object
    {
        if ($projectId === null || $projectId === '') {
            return null;
        }

        return DB::table('projects')
            ->where('id', $projectId)
            ->first(['id', 'name', 'country']);
    }

    /**
     * The id of this session's donation that is saved but still waiting for payment, if any.
     */
    private function findUnpaidDonationId(Request $request): ?int
    {
        $donationId = $request->session()->get('pending_payment.donation_id');

        if ($donationId === null) {
            return null;
        }

        $isUnpaid = DB::table('donations')
            ->where('id', $donationId)
            ->where('status', 'Pending')
            ->exists();

        return $isUnpaid ? (int) $donationId : null;
    }

    /**
     * Whether the donor confirmed their details for the current donation, so it can be paid.
     */
    private function isReadyForPayment(Request $request): bool
    {
        return $this->findUnpaidDonationId($request) !== null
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

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
