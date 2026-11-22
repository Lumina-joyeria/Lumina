<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegistroClienteController extends Controller
{
    public function create(): View
    {
        return view('auth.registro');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'nombre' => trim((string) $request->input('nombre')),
            'correo' => Str::lower(trim((string) $request->input('correo'))),
        ]);

        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'correo' => ['required', 'email', 'max:100', Rule::unique('usuarios', 'correo')],
            'telefono' => ['nullable', 'string', 'max:20'],
            'contrasena' => ['required', 'confirmed', 'max:128', Password::min(10)->letters()->numbers()],
        ], [
            'correo.unique' => 'Ya existe una cuenta con este correo. Inicia sesión.',
            'contrasena.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $usuario = DB::transaction(function () use ($datos): Usuario {
            $rolCliente = Rol::query()->where('nombre', 'Cliente')->firstOrFail();

            $usuario = Usuario::create([
                'nombre' => $datos['nombre'],
                'correo' => $datos['correo'],
                'contrasena' => Hash::make($datos['contrasena']),
                // NUNCA aceptar id_rol desde el formulario público.
                'id_rol' => $rolCliente->id,
            ]);

            // No reutilizar clientes antiguos por correo: sus pedidos podrían
            // pertenecer a otra persona. Se vincula únicamente esta ficha nueva.
            Cliente::create([
                'id_usuario' => $usuario->id,
                'nombre' => $usuario->nombre,
                'correo' => $usuario->correo,
                'telefono' => $datos['telefono'] ?? null,
            ]);

            return $usuario;
        });

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->intended(route('cuenta.index'))
            ->with('success', '¡Tu cuenta de LÚMINA está lista!');
    }
}
