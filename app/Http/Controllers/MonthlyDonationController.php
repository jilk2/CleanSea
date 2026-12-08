<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Donate;

class MonthlyDonationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $donations = Donate::query()
        ->where('user_id', $request->user()->id)
        ->where("monthly", true)
        ->where('status', Donate::STATUS_FULFILLED)
        ->with('project')
        ->orderBy('next_payment')
        ->get();
        return view("account.donations.monthly", compact('donations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $donation = [
            'date' => "03/12/2026", 'amount'=> "€5", "project" => 'Montego Bay', "country" => "Jamaica"
        ];
        return view("account.donations.show", compact("donation"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {

        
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
