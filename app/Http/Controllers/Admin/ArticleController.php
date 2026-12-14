<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArticleRequest;
use App\Models\Article;
use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    /**
     * Uploaded header images live on the public disk and are served from public/storage.
     */
    private const string UPLOADED_IMAGE_PREFIX = 'storage/';

    /**
     * List every article, newest first.
     */
    public function index(): View
    {
        return view('admin.articles.index', [
            'articles' => Article::query()->with('project')->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.articles.create', [
            'article' => new Article,
            'projects' => $this->projectOptions(),
        ]);
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $article = new Article($request->safe()->except('image'));
        $article->user_id = $request->user()->id;
        $article->image_path = $this->storeImage($request->file('image'));
        $article->save();

        return redirect()
            ->route('admin.articles.index')
            ->with('status', __('The article ":title" has been published.', ['title' => $article->title]));
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.edit', [
            'article' => $article,
            'projects' => $this->projectOptions(),
        ]);
    }

    /**
     * Update the article. A newly uploaded header image replaces the previous one.
     */
    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        $article->fill($request->safe()->except('image'));

        if ($request->hasFile('image')) {
            $this->deleteUploadedImage($article->image_path);
            $article->image_path = $this->storeImage($request->file('image'));
        }

        $article->save();

        return redirect()
            ->route('admin.articles.index')
            ->with('status', __('The article ":title" has been updated.', ['title' => $article->title]));
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();
        $this->deleteUploadedImage($article->image_path);

        return redirect()
            ->route('admin.articles.index')
            ->with('status', __('The article ":title" has been deleted.', ['title' => $article->title]));
    }

    /**
     * @return Collection<int, Project>
     */
    private function projectOptions(): Collection
    {
        return Project::query()->orderBy('country')->orderBy('name')->get(['id', 'name', 'country']);
    }

    /**
     * Store the image on the public disk and return the path the views pass to asset().
     */
    private function storeImage(UploadedFile $image): string
    {
        return self::UPLOADED_IMAGE_PREFIX.$image->store('articles', 'public');
    }

    /**
     * Delete an image uploaded through the admin dashboard. Images shipped in public/images are left alone.
     */
    private function deleteUploadedImage(string $imagePath): void
    {
        if (Str::startsWith($imagePath, self::UPLOADED_IMAGE_PREFIX)) {
            Storage::disk('public')->delete(Str::after($imagePath, self::UPLOADED_IMAGE_PREFIX));
        }
    }
}
