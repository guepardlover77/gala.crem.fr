<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        $googleUser = Socialite::driver('google')->user();

        $adminEmails = config('services.admin_emails', []);
        $venteEmails = config('services.vente_emails', []);
        $allAllowed = array_merge($adminEmails, $venteEmails);

        if (!empty($allAllowed) && !in_array($googleUser->getEmail(), $allAllowed)) {
            return redirect()->route('login')->with('error', 'Accès refusé. Votre email n\'est pas autorisé.');
        }

        $user = User::updateOrCreate(
            ['google_id' => $googleUser->getId()],
            [
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'avatar' => $googleUser->getAvatar(),
            ]
        );

        Auth::login($user, remember: true);

        // Redirect vente users to inscription interface, admins to dashboard
        if (in_array($googleUser->getEmail(), $venteEmails) && !in_array($googleUser->getEmail(), $adminEmails)) {
            return redirect()->route('inscription.index');
        }

        return redirect()->route('admin.dashboard');
    }

    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    }
}
