<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // TODO (backend): validar credenciales, Auth::attempt(), regenerar sesión
        // y redirigir según el rol (admin.dashboard / trabajador.dashboard).
        return redirect()->route('trabajador.dashboard');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // TODO (backend): validar (name, email, password, password_confirmation, terms),
        // crear el usuario y hacer login.
        return redirect()->route('trabajador.dashboard');
    }

    public function logout(Request $request)
    {
        // TODO (backend): Auth::logout(), invalidar sesión y regenerar token.
        return redirect()->route('login');
    }
}
