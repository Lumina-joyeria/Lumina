<?php

namespace App\Http\Controllers;

use App\Services\CatalogoAsistenteService;
use App\Services\GeminiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class AsistenteController extends Controller
{
    public function responder(
        Request $request,
        CatalogoAsistenteService $catalogo,
        GeminiService $gemini
    ): JsonResponse {
        
        // 1. Validar el mensaje y el historial.
        $datos = $request->validate([
            'mensaje' => [
                'required',
                'string',
                'max:1000'
            ],
            
            'historial' => [
                'sometimes',
                'array',
                'max:6'
            ],
            
            'historial.*.rol' => [
                'required',
                'in:user,model'
            ],
            
            'historial.*.texto' => [
                'required',
                'string',
                'max:1000'
            ],
        ]);
        
        try {
            
            // 2. Obtener información pública del catálogo.
            $contexto = $catalogo->contexto(
                $datos['mensaje']
            );
            
            // 3. Identificar al usuario autenticado.
            $usuario = $request->user();
            
            // No enviar correo, contraseña ni datos privados.
            $contexto['visitante'] = [
                'nombre' => $usuario?->nombre,
                
                'rol' => $usuario?->rol?->nombre
                    ?? 'Visitante',
            ];
            
            // Funciones informativas del rol Administrador.
            if ($usuario && (int) $usuario->id_rol === 1) {
                $contexto['funciones_administrador'] = [
                    'Gestionar productos y categorías.',
                    'Registrar, editar y eliminar clientes.',
                    'Crear y administrar pedidos.',
                    'Confirmar, entregar y cancelar pedidos.',
                    'Registrar compras de inventario.',
                    'Consultar y registrar movimientos financieros.',
                ];
            }
            
            // 4. Consultar Gemini.
            $respuesta = $gemini->responder(
                $datos['mensaje'],
                $contexto,
                $datos['historial'] ?? []
            );
            
            // 5. Determinar si mostraremos productos.
            $mostrarProductos =
                $contexto['busqueda_aplicada']
                || (bool) preg_match(
                    '/producto|joya|cat[aá]logo|precio|disponible|agotad/u',
                    mb_strtolower($datos['mensaje'])
                );
                
            // 6. Devolver la respuesta al navegador.
            return response()->json([
                'success' => true,
                
                'respuesta' => $respuesta,
                
                'productos' => $mostrarProductos
                    ? array_slice(
                        $contexto['productos'],
                        0,
                        3
                    )
                    : [],
            ]);
            
        } catch (Throwable $e) {
            
            // Registrar el error internamente.
            report($e);
            
            // No revelar detalles técnicos al visitante.
            return response()->json([
                'success' => false,
                
                'mensaje' =>
                    'El asistente no está disponible '
                    . 'en este momento. Inténtalo de nuevo.',
            ], 503);
        }
    }
}