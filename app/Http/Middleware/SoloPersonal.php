<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SoloPersonal
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || !in_array((int) $request->user()->id_rol, [1, 2], true)) {
            abort(403, 'Esta sección es exclusiva del personal de LÚMINA.');
        }

        return $next($request);
    }
}
