<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class FishController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $fish = DB::table('fish')
            ->leftJoin('fish_users', function ($join) {
                $join->on('fish.id', '=', 'fish_users.fish_id')
                    ->where('fish_users.user_id', auth()->id());
            })
            ->select('fish.*')
            ->selectRaw('CASE WHEN fish_users.fish_id IS NULL THEN 0 ELSE 1 END AS collected')
            ->get();

        return view('account/fishdex', compact('fish', 'user'));
    }
}
