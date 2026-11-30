<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => fn() => $request->user()
                    ? $request->user()// ->only('id', 'name', 'email', 'email_verified_at', 'role')
                    : null,
            ],
            'flash' => [
                'status' => session('status'),
            ],
            'csrf' => csrf_token(),
            'locale' => App::currentLocale(),
            'locales' => config('app.available_locales'),
            'isProduction' => App::isProduction(),
        ];
    }
}
