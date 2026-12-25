<?php

namespace App\Http\Controllers;

use App\Models\LoginMethod;
use App\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{

    public function google_redirect()
    {
        abort_unless(
            config('services.google.client_id') && config('services.google.client_secret'),
            503,
            'Google login is not configured.',
        );

        if (Auth::check()) {
            return redirect()->route('home');
        }

        return Socialite::driver('google')
            ->setScopes(['openid', 'email'])
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function google_callback(Request $request)
    {
        $googleUser = Socialite::driver('google')->user();
        $email = Str::lower(trim((string) $googleUser->getEmail()));

        $loginMethod = LoginMethod::where('driver', 'google')
                ->where('credential', $email)
                ->first();
        
        if( !$loginMethod )
            abort(403, "Indirizzo email non riconosciuto");

        $loginMethod->login();

        return redirect()->intended(route('home'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
