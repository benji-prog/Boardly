<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Az inaktivált fiók munkamenete a következő kérésnél megszűnik,
 * így az adminisztrátor által letiltott felhasználó azonnal kijelentkezik.
 */
class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->is_active === false) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            abort(401, __('This account has been deactivated.'));
        }

        return $next($request);
    }
}
