<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = new User($request->safe()->only(['name', 'email', 'phone', 'password']));
        // Set explicitly: the request only allows tenant or landlord
        $user->role = $request->validated('role');
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect($user->homePath());
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        if (! Auth::attempt($request->validated() + ['is_active' => true], $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => __('Invalid email or password.')]);
        }

        $request->session()->regenerate();

        return redirect()->intended($request->user()->homePath());
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
