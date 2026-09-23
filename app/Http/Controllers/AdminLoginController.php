<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLoginController extends Controller
{

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()
                ->route('admin.dashboard');
        }

        return response()
            ->view('admin.login')
            ->withHeaders([
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
                'Pragma' => 'no-cache',
                'Expires' => '0',
            ]);
    }


    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);


        $loginData = [
            'name' => $credentials['username'],
            'password' => $credentials['password'],
        ];


        if (Auth::attempt($loginData)) {

            $request->session()->regenerate();

            return redirect()
                ->route('admin.dashboard');
        }


        return back()
            ->withErrors([
                'username' => 'Username atau password salah.',
            ]);
    }



    public function logout(Request $request)
    {

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();


        return redirect()
            ->route('admin.login');

    }

}