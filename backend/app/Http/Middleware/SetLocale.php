<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * A felület nyelvét a kliens az Accept-Language fejlécben küldi (hu vagy en).
 * Ez alapján a validációs és hibaüzenetek is a megfelelő nyelven érkeznek.
 */
class SetLocale
{
    public const SUPPORTED = ['hu', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->getPreferredLanguage(self::SUPPORTED) ?? config('app.locale');
        app()->setLocale($locale);

        return $next($request);
    }
}
