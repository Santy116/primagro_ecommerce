<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $supportedLocales = ['id', 'en', 'es', 'de', 'ja', 'ar'];

        if (Auth::check() && in_array(Auth::user()->locale, $supportedLocales, true)) {
            App::setLocale(Auth::user()->locale);
            session(['locale' => Auth::user()->locale]);
        } elseif (session()->has('locale') && in_array(session('locale'), $supportedLocales, true)) {
            App::setLocale(session('locale'));
        } else {
            App::setLocale('id');
            session(['locale' => 'id']);
        }

        return $next($request);
    }
}