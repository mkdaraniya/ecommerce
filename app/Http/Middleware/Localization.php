<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class Localization
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = null;

        if ($request->hasHeader('Accept-Language')) {
            $locale = $request->header('Accept-Language');
        }

        if ($request->has('lang')) {
            $locale = $request->get('lang');
        }

        if ($request->user() && $request->user()->language) {
            $locale = $request->user()->language;
        }

        if (Session::has('locale')) {
            $locale = Session::get('locale');
        }

        $locale = $locale ?? config('app.locale', 'en');

        $supportedLocales = ['en', 'es', 'fr', 'de', 'ar', 'zh', 'hi', 'pt', 'ru', 'ja'];

        if (!in_array($locale, $supportedLocales)) {
            $locale = config('app.locale', 'en');
        }

        App::setLocale($locale);
        Session::put('locale', $locale);

        return $next($request);
    }
}
