<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        $adminEmails = config('services.admin_emails', []);

        if (!empty($adminEmails) && !in_array($request->user()->email, $adminEmails)) {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Accès refusé. Votre email n\'est pas autorisé.');
        }

        return $next($request);
    }
}
