<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function indexLogin(){
        return view('main-1.auth.login');
    }

    public function storeLogin(Request $request)
    {
        $request->validate(
            [
                'usuario' => 'required|string|max:55',
                'password' => 'required|string|max:55',
            ],
            [
            ],
            [
                'password' => 'contraseña', // 👈 alias para password
            ]
        );
        $credentials = [
            'name' => $request->input('usuario'),  // Obtener el valor directamente
            'password' => $request->input('password')  // Obtener el valor directamente
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('certificados.index');
        }

        return back()->withErrors([
            'usuario' => 'Las credenciales no coinciden con nuestros registros',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('verificar.carnet.index');
    }


}
