<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\QuoteRequest;
use App\Models\Quote;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Lets administrators manage the employee quotes shown on the homepage.
 */
class QuoteController extends Controller
{
    public function index(): View
    {
        return view('admin.quotes.index', [
            'quotes' => Quote::query()->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.quotes.create', ['quote' => new Quote]);
    }

    public function store(QuoteRequest $request): RedirectResponse
    {
        $quote = new Quote($request->safe()->only(['quote', 'name']));
        $quote->image_path = Quote::storeUploadedImage($request->file('image'));
        $quote->save();

        return redirect()
            ->route('admin.quotes.index')
            ->with('status', __('The quote by :name has been added.', ['name' => $quote->name]));
    }

    public function edit(Quote $quote): View
    {
        return view('admin.quotes.edit', ['quote' => $quote]);
    }

    /**
     * Update the quote. A newly uploaded photo replaces the previous one.
     */
    public function update(QuoteRequest $request, Quote $quote): RedirectResponse
    {
        $quote->fill($request->safe()->only(['quote', 'name']));

        if ($request->hasFile('image')) {
            $quote->deleteUploadedImage();
            $quote->image_path = Quote::storeUploadedImage($request->file('image'));
        }

        $quote->save();

        return redirect()
            ->route('admin.quotes.index')
            ->with('status', __('The quote by :name has been updated.', ['name' => $quote->name]));
    }

    public function destroy(Quote $quote): RedirectResponse
    {
        $quote->delete();
        $quote->deleteUploadedImage();

        return redirect()
            ->route('admin.quotes.index')
            ->with('status', __('The quote by :name has been deleted.', ['name' => $quote->name]));
    }
}
