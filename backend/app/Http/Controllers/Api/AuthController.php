<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Regisztráció, bejelentkezés és a saját fiók kezelése.
 * A bejelentkezést a Laravel munkamenete tartja meg (a böngésző sütiben kapja az azonosítóját).
 */
class AuthController extends Controller
{
    public function register(Request $request)
    {
        // Az e-mail-címet és a felhasználónevet mentés előtt kisbetűssé alakítjuk.
        $request->merge([
            'email' => mb_strtolower(trim((string) $request->input('email'))),
            'username' => mb_strtolower(trim((string) $request->input('username'))),
        ]);

        $data = $request->validate([
            'email' => ['required', 'email', 'max:254', 'unique:users,email'],
            'username' => ['required', 'string', 'min:3', 'max:30', 'regex:/^[a-z0-9_]+$/', 'unique:users,username'],
            'full_name' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'username.regex' => __('The username may only contain lowercase letters, numbers and underscores.'),
        ]);

        $user = User::create([
            'email' => $data['email'],
            'username' => $data['username'],
            'full_name' => $data['full_name'],
            'password_hash' => $data['password'],   // a modell hash-eli
        ])->fresh();                                // az adatbázis alapértékeivel (téma, szerepkör) együtt

        Auth::login($user);
        $request->session()->regenerate();

        return response()->json($user, 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', mb_strtolower(trim($data['email'])))->first();

        if (! $user || ! Hash::check($data['password'], $user->password_hash)) {
            throw ValidationException::withMessages(['email' => __('Incorrect email or password.')]);
        }
        if (! $user->is_active) {
            throw ValidationException::withMessages(['email' => __('This account has been deactivated.')]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $user;
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->noContent();
    }

    /** A munkamenet állapota: a bejelentkezett felhasználó, vagy null (hibakód nélkül). */
    public function session(Request $request)
    {
        $user = $request->user();

        return ['user' => $user?->is_active ? $user : null];
    }

    public function me(Request $request)
    {
        return $request->user();
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['sometimes', 'string', 'max:100'],
            'theme' => ['sometimes', Rule::in(['light', 'dark', 'system'])],
        ]);

        $request->user()->update($data);

        return $request->user()->fresh();
    }

    /**
     * Jelszócsere. A többi eszközön a bejelentkezés megszűnik: az auth.session middleware
     * minden kérésnél összeveti a munkamenetben tárolt jelszó-hasht az aktuálissal.
     */
    public function password(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        $user = $request->user();

        if (! Hash::check($data['current_password'], $user->password_hash)) {
            throw ValidationException::withMessages(['current_password' => __('The current password is incorrect.')]);
        }

        $user->password_hash = $data['password'];
        $user->save();

        return response()->noContent();
    }
}
