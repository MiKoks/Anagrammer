<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocaleFromHeader
{
    public function handle(Request $request, Closure $next)
    {
        $lang = $request->header('Accept-Language', 'en');
        $locale = str_starts_with($lang, 'et') ? 'et' : 'en';

        App::setLocale($locale);

        return $next($request);
    }
}
