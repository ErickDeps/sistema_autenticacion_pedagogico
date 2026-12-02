<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /*
    * Muestra la vista del formulario de registro
    */
    public function create():View {
        return view('auth.register');
    }

    /**
     * Procesa la solicitud de registro
     */
    public function store(Request $request): RedirectResponse {
        // 1. Validar los datos entrantes
        $datos = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required', 'email', 'string', 'lowercase', 'email', 'max:255'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        // 2. Crear el usuario en la base de datos
        $user = User::create([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'password' => $datos['password']
        ]);

        // 3. Disparar el evento de registro (útil para la verificación de correo) (opcional).
        // event(new Registered($user));

        // 4. Redirigir al usuario al login
        return redirect()->route('login');

    }
}
