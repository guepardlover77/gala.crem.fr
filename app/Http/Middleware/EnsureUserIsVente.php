<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsVente
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        $venteEmails = config('services.vente_emails', []);
        $adminEmails = config('services.admin_emails', []);
        $allowed = array_merge($venteEmails, $adminEmails);

        if (!empty($allowed) && !in_array($request->user()->email, $allowed)) {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Acces refuse.');
        }

        return $next($request);
    }
}
