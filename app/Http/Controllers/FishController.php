<?php

namespace App\Http\Controllers;

use App\Models\Fish;
use Illuminate\View\View;

class FishController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $fish = Fish::query()->orderBy('id')->paginate(18);

        foreach ($fish as $fishItem) {
            $fishItem->collected = $user->fish->contains($fishItem);
        }

        return view('account/fishdex', compact('fish', 'user'));
    }
}