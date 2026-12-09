<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Throwable;

abstract class Controller
{
    /**
     * Login and register are a modal: show it on top of the page the visitor came from instead of a separate page.
     */
    protected function redirectToAuthModal(Request $request, string $tab): RedirectResponse
    {
        // Keep flashed messages (such as "your password has been reset") for the page the modal opens on.
        Session::reflash();

        $pageBehindModal = collect([$request->headers->get('referer'), url()->previous()])
            ->map(fn (?string $url): ?string => $this->sameSiteUrl($url, $request))
            ->first(fn (?string $url): bool => $url !== null && ! $this->routeUsesMiddleware($url, ['auth', 'guest']));

        return redirect()->to($pageBehindModal ?? url('/'))->with('open_auth_modal', $tab);
    }

    /**
     * Where to go after logging in or registering: the page the modal was opened on, unless that page is guest-only.
     */
    protected function urlAfterAuthentication(Request $request): string
    {
        $returnTo = $this->sameSiteUrl($request->input('return_to'), $request);

        if ($returnTo === null || $this->routeUsesMiddleware($returnTo, ['guest'])) {
            return url('/');
        }

        return $returnTo;
    }

    private function sameSiteUrl(mixed $url, Request $request): ?string
    {
        if (! is_string($url) || $url === '') {
            return null;
        }

        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            $url = url($url);
        }

        return parse_url($url, PHP_URL_HOST) === $request->getHost() ? $url : null;
    }

    /**
     * Whether the GET route for the URL uses middleware starting with one of the given names (such as "auth" or "guest").
     * URLs without a GET route count as using it, so they are never used as a destination.
     *
     * @param  list<string>  $middlewareNames
     */
    private function routeUsesMiddleware(string $url, array $middlewareNames): bool
    {
        try {
            $route = Route::getRoutes()->match(Request::create($url));
        } catch (Throwable) {
            return true;
        }

        return collect($route->gatherMiddleware())->contains(
            fn (mixed $middleware): bool => is_string($middleware)
                && collect($middlewareNames)->contains(fn (string $name): bool => str_starts_with($middleware, $name)),
        );
    }
}
