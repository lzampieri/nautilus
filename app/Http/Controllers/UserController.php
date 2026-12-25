<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function register()
    {
        return Inertia::render('register');
    }

    public function register_post(Request $request)
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:191', 'unique:users,username'],
            'email' => [
                'required',
                'string',
                'email',
                'max:181',
                'unique:login_methods,credential'
            ],
        ]);

        $email = Str::lower(trim($validated['email']));

        $user = User::create([
            'username' => $validated['username'],
        ]);

        $user->loginMethods()->create([
            'driver' => 'email',
            'credential' => $email,
        ]);

        return redirect()->route('home');
    }
}
