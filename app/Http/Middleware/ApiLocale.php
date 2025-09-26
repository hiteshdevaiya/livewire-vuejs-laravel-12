<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\App;

class ApiLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->header('Accept-Language', config('app.locale'));
        $locale = $this->parseLocale($locale);
        App::setLocale($locale);

        return $next($request);
    }

    protected function parseLocale(string $locale): string
    {
        $locale = explode(',', $locale)[0];
        $locale = explode(';', $locale)[0];
        $locale = str_replace('_', '-', strtolower($locale));

        return $locale;
    }
}
