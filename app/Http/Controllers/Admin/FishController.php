<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FishRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use stdClass;

/**
 * Lets administrators manage the fish of the fishdex.
 *
 * The fishdex is still being built: there is no Fish model yet, so the pages read the fish table
 * directly and saving, updating and deleting are left for the fishdex team to implement.
 */
class FishController extends Controller
{
    /**
     * The columns of the fish table the admin forms fill in.
     *
     * @var list<string>
     */
    private const array FISH_COLUMNS = ['id', 'name', 'region', 'description', 'criteria', 'icon_path', 'image_path'];

    public function index(): View
    {
        return view('admin.fish.index', [
            'fish' => DB::table('fish')->orderBy('name')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.fish.create', [
            'fish' => (object) array_fill_keys(self::FISH_COLUMNS, null),
        ]);
    }

    public function store(FishRequest $request): RedirectResponse
    {
        // TODO (fishdex): store the uploaded icon and image, then create the fish.

        return redirect()
            ->route('admin.fish.index')
            ->with('status', __('Adding fish is not available yet.'));
    }

    public function edit(int $fish): View
    {
        return view('admin.fish.edit', ['fish' => $this->findFish($fish)]);
    }

    public function update(FishRequest $request, int $fish): RedirectResponse
    {
        $this->findFish($fish);

        // TODO (fishdex): replace the icon and image when new ones are uploaded, then update the fish.

        return redirect()
            ->route('admin.fish.index')
            ->with('status', __('Updating fish is not available yet.'));
    }

    public function destroy(int $fish): RedirectResponse
    {
        $this->findFish($fish);

        // TODO (fishdex): delete the fish and its uploaded icon and image.

        return redirect()
            ->route('admin.fish.index')
            ->with('status', __('Deleting fish is not available yet.'));
    }

    /**
     * Replace with route model binding once the Fish model exists.
     */
    private function findFish(int $fishId): stdClass
    {
        $fish = DB::table('fish')->find($fishId, self::FISH_COLUMNS);

        abort_if($fish === null, 404);

        return $fish;
    }
}
