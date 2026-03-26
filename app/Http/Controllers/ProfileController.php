<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show()
    {
        return view('profile.settings', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'nombres'   => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'celular'   => 'nullable|string|max:20',
            'cargo'     => 'nullable|string|max:100',
        ]);

        $user->nombres   = $request->nombres;
        $user->apellidos = $request->apellidos;
        $user->celular   = $request->celular;
        $user->cargo     = $request->cargo;
        $user->save();

        return back()->with('success', 'Perfil actualizado correctamente.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password'          => 'required|string',
            'password'                  => 'required|string|min:6|confirmed',
            'password_confirmation'     => 'required|string|min:6',
        ], [
            'password.confirmed'        => 'La nueva contraseña no coincide con la confirmación.',
            'password.min'              => 'La nueva contraseña debe tener mínimo 6 caracteres.',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'La contraseña actual no es correcta.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', '¡Contraseña actualizada correctamente!');
    }
}
