<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DonateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $projectsByCountry = DB::table('projects')
            ->select('id', 'name', 'country')
            ->orderBy('country')
            ->orderBy('name')
            ->get()
            ->groupBy('country');

        return view('donate', [
            'projectsByCountry' => $projectsByCountry,
            'initialImpactEstimate' => $this->formatImpactEstimate(10, 'one_time'),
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
    public function store(Request $request): RedirectResponse
    {
        $donation = $request->validate([
            'frequency' => ['required', 'in:one_time,monthly'],
            'amount' => ['required', 'numeric', 'regex:/^\d{1,5}(?:\.\d{1,2})?$/', 'min:0.5', 'max:99999'],
            'currency' => ['required', 'in:EUR,USD'],
            'country' => ['nullable', 'string', Rule::exists('projects', 'country')],
            'project_id' => [
                'nullable',
                'integer',
                Rule::exists('projects', 'id')->where('country', $request->input('country')),
            ],
        ]);

        $request->session()->put('pending_donation', $donation);

        if ($donation['frequency'] === 'monthly' && $request->user() === null) {
            $request->session()->put(
                'url.intended',
                route('donate.confirmation', absolute: false),
            );
            $request->session()->put('donation.require_manual_login', true);

            return redirect()->route('register');
        }

        return redirect()->route('donate.confirmation');
    }

    public function confirmation(Request $request): View|RedirectResponse
    {
        $donation = $request->session()->get('pending_donation');

        if (! is_array($donation)) {
            return redirect()->route('donate.create');
        }

        $name = '';
        $surname = '';
        $email = '';

        if ($donation['frequency'] === 'monthly') {
            $user = $request->user();

            if ($user === null) {
                $request->session()->put(
                    'url.intended',
                    route('donate.confirmation', absolute: false),
                );

                return redirect()->route('login');
            }

            $nameParts = preg_split('/\s+/', trim($user->name), 2) ?: [];
            $name = $nameParts[0] ?? '';
            $surname = $nameParts[1] ?? '';
            $email = $user->email;
        }

        $projectName = null;

        if (! empty($donation['project_id'])) {
            $projectName = DB::table('projects')
                ->where('id', $donation['project_id'])
                ->value('name');
        }

        return view('donation_confirmation', [
            'donation' => $donation,
            'name' => $name,
            'surname' => $surname,
            'email' => $email,
            'projectName' => $projectName,
            'impactEstimate' => $this->formatImpactEstimate(
                (float) $donation['amount'],
                $donation['frequency'],
            ),
        ]);
    }

    public function thankYou(Request $request): View|RedirectResponse
    {
        $donation = $request->session()->get('pending_donation');

        if (! is_array($donation)) {
            return redirect()->route('donate.create');
        }

        $contact = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'is_business' => ['nullable', 'boolean'],
            'company_name' => ['required_if:is_business,1', 'nullable', 'string', 'max:255'],
        ]);

        $projectName = null;

        if (! empty($donation['project_id'])) {
            $projectName = DB::table('projects')
                ->where('id', $donation['project_id'])
                ->value('name');
        }

        return view('donation_thank_you', [
            'donation' => $donation,
            'contact' => [
                'name' => trim($contact['name'].' '.$contact['surname']),
                'email' => $contact['email'],
                'companyName' => $contact['company_name'] ?? null,
            ],
            'projectName' => $projectName,
        ]);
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
