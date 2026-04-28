<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    /**
     * Supported locales for the app.
     */
    protected array $locales = ['en', 'bn'];

    public function handle(Request $request, Closure $next)
    {
        $locale = $request->session()->get('locale', config('app.locale', 'en'));

        if (in_array($locale, $this->locales, true)) {
            App::setLocale($locale);
        }

        return $next($request);
    }
}
