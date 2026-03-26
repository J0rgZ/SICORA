<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        $captcha = rand(1000, 9999);
        $request->session()->put('login_captcha', $captcha);
        return view('auth.login', compact('captcha'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'dni' => ['required', 'string'],
            'password' => ['required', 'string'],
            'captcha' => ['required', 'numeric'],
        ], [
            'captcha.required' => 'El código de seguridad es obligatorio.',
            'captcha.numeric' => 'El código de seguridad debe ser numérico.',
        ]);

        if ($request->captcha != $request->session()->get('login_captcha')) {
            return back()->withErrors([
                'captcha' => 'El código de verificación ingresado no coincide.',
            ])->onlyInput('dni');
        }

        $credentials = $request->only('dni', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            if ($user->rol === 'admin') {
                return redirect()->intended(route('admin.inventory'));
            } elseif ($user->rol === 'operador') {
                return redirect()->intended(route('operator.dashboard'));
            } else {
                return redirect()->intended(route('user.dashboard'));
            }
        }

        return back()->withErrors([
            'dni' => 'Las credenciales proporcionadas no son correctas.',
        ])->onlyInput('dni');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
