<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class GuestLayout extends Component
{
    /**
     * @param  string  $title  The page title in the browser tab, so every account page has its own (WCAG 2.4.2).
     */
    public function __construct(public string $title = 'Account | CleanSea') {}

    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('layouts.guest');
    }
}
