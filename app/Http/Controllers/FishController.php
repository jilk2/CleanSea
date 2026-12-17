<?php

namespace App\Http\Controllers;

use App\Models\Fish;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

    public function equipBadge(Request $request, Fish $fish): RedirectResponse
    {
        $validated = $request->validate([
            'badge_slot' => ['required', 'integer', 'between:1,3'],
        ]);

        $user = $request->user();
        abort_unless($user instanceof User, 401);

        $slot = (int) $validated['badge_slot'];

        $isUnequipping = DB::transaction(function () use ($user, $fish, $slot): bool {
            if (! $user->fish()->whereKey($fish->getKey())->exists()) {
                abort(403, 'You can only equip fish you have collected.');
            }

            $isAlreadyEquipped = DB::table('fish_users')
                ->where('user_id', $user->getKey())
                ->where('fish_id', $fish->getKey())
                ->where('badge_slot', $slot)
                ->exists();

            if ($isAlreadyEquipped) {
                DB::table('fish_users')
                    ->where('user_id', $user->getKey())
                    ->where('fish_id', $fish->getKey())
                    ->update(['badge_slot' => null]);
                return true;
            }

            DB::table('fish_users')
                ->where('user_id', $user->getKey())
                ->where('badge_slot', $slot)
                ->update(['badge_slot' => null]);

            DB::table('fish_users')
                ->where('user_id', $user->getKey())
                ->where('fish_id', $fish->getKey())
                ->update(['badge_slot' => $slot]);
            return false;
        });

        // Back to the page the fish is on, so a fish on page 2 does not send the user to page 1.
        return back()
            ->with('status', $isUnequipping ? 'Fish unequipped as a badge.' : 'Fish equipped as a badge.');
    }
}
