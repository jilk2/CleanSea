<?php

namespace App\Http\Controllers\Admin;

use App\Enums\FishCriterion;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FishRequest;
use App\Models\Fish;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Lets administrators manage the fish users can collect in their fishdex.
 */
class FishController extends Controller
{
    /**
     * Icons and images uploaded through the admin dashboard. Like the seeded fish, their paths are
     * relative to the public disk, which the fishdex serves from public/storage.
     */
    private const string UPLOAD_DIRECTORY = 'images/fish/uploads';

    public function index(): View
    {
        return view('admin.fish.index', [
            'fish' => Fish::query()->withCount('users')->orderBy('name')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.fish.create', [
            'fish' => new Fish(['criteria' => FishCriterion::Registered]),
            'countries' => $this->countryOptions(),
        ]);
    }

    public function store(FishRequest $request): RedirectResponse
    {
        $fish = new Fish($request->fishAttributes());
        $fish->icon_path = $this->storeImage($request->file('icon'));
        $fish->image_path = $this->storeImage($request->file('image'));
        $fish->save();

        return redirect()
            ->route('admin.fish.index')
            ->with('status', __('The fish ":name" has been added to the fishdex.', ['name' => $fish->name]));
    }

    public function edit(Fish $fish): View
    {
        return view('admin.fish.edit', [
            'fish' => $fish,
            'countries' => $this->countryOptions(),
        ]);
    }

    /**
     * Update the fish. A newly uploaded icon or image replaces the previous one.
     */
    public function update(FishRequest $request, Fish $fish): RedirectResponse
    {
        $fish->fill($request->fishAttributes());

        foreach (['icon' => 'icon_path', 'image' => 'image_path'] as $field => $column) {
            if ($request->hasFile($field)) {
                $this->deleteUploadedImage($fish->{$column});
                $fish->{$column} = $this->storeImage($request->file($field));
            }
        }

        $fish->save();

        return redirect()
            ->route('admin.fish.index')
            ->with('status', __('The fish ":name" has been updated.', ['name' => $fish->name]));
    }

    /**
     * Delete the fish. It also disappears from the fishdex of every user who collected it.
     */
    public function destroy(Fish $fish): RedirectResponse
    {
        $fish->delete();
        $this->deleteUploadedImage($fish->icon_path);
        $this->deleteUploadedImage($fish->image_path);

        return redirect()
            ->route('admin.fish.index')
            ->with('status', __('The fish ":name" has been deleted from the fishdex.', ['name' => $fish->name]));
    }

    /**
     * The countries a "donated to a country" fish can point to: those with a project that still accepts donations.
     *
     * @return Collection<string, string>
     */
    private function countryOptions(): Collection
    {
        return Project::query()->acceptingDonations()->distinct()->orderBy('country')->pluck('country', 'country');
    }

    private function storeImage(UploadedFile $image): string
    {
        return $image->store(self::UPLOAD_DIRECTORY, 'public');
    }

    /**
     * Delete an image uploaded through the admin dashboard. The images of the seeded fish are left alone.
     */
    private function deleteUploadedImage(?string $imagePath): void
    {
        if ($imagePath !== null && Str::startsWith($imagePath, self::UPLOAD_DIRECTORY.'/')) {
            Storage::disk('public')->delete($imagePath);
        }
    }
}
