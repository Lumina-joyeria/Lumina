<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::withExists('pedidos')
            ->orderBy('nombre')
            ->get();

        return view('clientes.index', [
            'clientes' => $clientes,
        ]);
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        Cliente::create($this->validarDatos($request));

        return redirect()
            ->route('clientes.index')
            ->with('success', 'Cliente registrado correctamente.');
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', [
            'cliente' => $cliente,
        ]);
    }

    public function update(Request $request, Cliente $cliente)
    {
        $datos = $this->validarDatos($request, $cliente);

        if ($cliente->id_usuario !== null && (
            $datos['nombre'] !== $cliente->nombre ||
            mb_strtolower($datos['correo']) !== mb_strtolower($cliente->correo)
        )) {
            return back()->withErrors([
                'correo' => 'Los datos de identidad de una cuenta registrada no se modifican desde este formulario.'
            ])->withInput();
        }

        $cliente->update($datos);

        return redirect()
            ->route('clientes.index')
            ->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente)
    {
        if ($cliente->id_usuario !== null) {
            return redirect()->route('clientes.index')
                ->with('error', 'No se puede eliminar la ficha de una cuenta registrada.');
        }

        if ($cliente->pedidos()->exists()) {
            return redirect()
                ->route('clientes.index')
                ->with('error', 'No se puede eliminar este cliente porque tiene pedidos registrados.');
        }

        $cliente->delete();

        return redirect()
            ->route('clientes.index')
            ->with('success', 'Cliente eliminado correctamente.');
    }

    private function validarDatos(Request $request, ?Cliente $cliente = null): array
    {
        $correoUnico = Rule::unique('clientes', 'correo');

        if ($cliente) {
            $correoUnico->ignore($cliente);
        }

        // Las fichas de cuentas verifican su identidad contra usuarios.
        // Pueden coexistir clientes antiguos con el mismo correo, pero
        // no se permite cambiar nombre/correo desde este CRUD.
        $reglasCorreo = ['required', 'email', 'max:100'];
        if (!$cliente || $cliente->id_usuario === null) {
            $reglasCorreo[] = $correoUnico;
        }

        return $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'correo' => $reglasCorreo,
            'telefono' => ['nullable', 'string', 'max:20'],
        ], [
            'nombre.required' => 'Escribe el nombre del cliente.',
            'nombre.string' => 'El nombre debe ser texto.',
            'nombre.max' => 'El nombre admite hasta :max caracteres.',
            'correo.required' => 'Escribe el correo del cliente.',
            'correo.email' => 'Escribe un correo electrónico válido.',
            'correo.max' => 'El correo admite hasta :max caracteres.',
            'correo.unique' => 'Ya existe un cliente con este correo.',
            'telefono.string' => 'El teléfono debe ser texto.',
            'telefono.max' => 'El teléfono admite hasta :max caracteres.',
        ]);
    }
}
