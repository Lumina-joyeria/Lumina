<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class CuentaClienteController extends Controller
{
    public function index(Request $request): View
    {
        $cliente = $request->user()->cliente;
        $pedidos = $cliente
            ? $cliente->pedidos()->with('detalles.producto')->orderByDesc('id')->get()
            : collect();

        return view('store.cuenta', [
            'usuario' => $request->user(),
            'cliente' => $cliente,
            'pedidos' => $pedidos,
        ]);
    }
}
