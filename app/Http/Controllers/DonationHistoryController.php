<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class DonationHistoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view("account.donations.index");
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
        return view("profile.donations.show", compact("donation"));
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

    public function download(){
        $periodLabel = 'December 2026';
        $donations = [
            ['date' => "03/12/2026", 'amount'=> "€5", "project" => 'Montego Bay', "country" => "Jamaica"],
            ];

            return Pdf::loadView('account.donations.pdf', compact('donations', 'periodLabel'))
            ->setPaper("a4", 'portrait')
            ->download('donations.pdf');
    }
}
