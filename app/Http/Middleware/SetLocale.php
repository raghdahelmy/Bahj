<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        // ناخد اللغة من الهيدر
        $locale = $request->header('lang');

        // لو اللغة en أو ar، استخدمها
        if (in_array($locale, ['en', 'ar'])) {
            App::setLocale($locale);
        } else {
            App::setLocale('ar'); // اللغة الافتراضية
        }

        return $next($request);
    }
}
