<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Organisation details
    |--------------------------------------------------------------------------
    |
    | Shown to donors before they start a monthly donation and in the
    | confirmation emails, so they know who they are making an agreement with.
    |
    */

    'organisation' => [
        'name' => env('DONATIONS_ORGANISATION_NAME', 'Stichting CleanSea'),
        'address' => env('DONATIONS_ORGANISATION_ADDRESS', 'Wijnhaven 107, 3011 WN Rotterdam, the Netherlands'),
        'email' => env('DONATIONS_ORGANISATION_EMAIL', 'donations@cleansea.test'),
        'chamber_of_commerce_number' => env('DONATIONS_ORGANISATION_KVK', '00000000'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Monthly donation terms version
    |--------------------------------------------------------------------------
    |
    | Saved with every monthly donation the donor agrees to. Change it whenever
    | the terms shown on the confirmation page change.
    |
    */

    'terms_version' => '2026-12-10',

];
