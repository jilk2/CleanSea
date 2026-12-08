<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class MonthlyDonationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view("account.donations.monthly");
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
