<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{

    public function index(): View
    {
        return view('auth.login');
    }


    public function authenticate(Request $request)
    {
        $credenciales = $request->validate([
            'email' => ['required', 'email', 'string', 'lowercase'],
            'password' => ['required']
        ]);

        $remember = true;

        if(!Auth::attempt($credenciales, $remember)) {
            return back()->withErrors([
                'email' => 'Las credenciales no son correctas',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
