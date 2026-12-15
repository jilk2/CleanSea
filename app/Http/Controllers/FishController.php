<?php

namespace App\Http\Controllers;

use App\Models\Fish;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

    public function equipBadge(Request $request, Fish $fish): RedirectResponse
    {
        $validated = $request->validate([
            'badge_slot' => ['required', 'integer', 'between:1,3'],
        ]);

        $user = $request->user();
        abort_unless($user instanceof User, 401);

        $slot = (int) $validated['badge_slot'];

        DB::transaction(function () use ($user, $fish, $slot): void {
            if (! $user->fish()->whereKey($fish->getKey())->exists()) {
                abort(403, 'You can only equip fish you have collected.');
            }

            DB::table('fish_users')
                ->where('user_id', $user->getKey())
                ->where('badge_slot', $slot)
                ->update(['badge_slot' => null]);

            DB::table('fish_users')
                ->where('user_id', $user->getKey())
                ->where('fish_id', $fish->getKey())
                ->update(['badge_slot' => $slot]);
        });

        return redirect()
            ->route('account.fishdex')
            ->with('status', 'Fish equipped as a badge.');
    }
}
