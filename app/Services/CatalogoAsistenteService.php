<?php

namespace App\Services;

use App\Models\Producto;
use Illuminate\Support\Str;

class CatalogoAsistenteService
{
    private const LIMITE_RESULTADOS = 25;
    
    public function contexto(string $pregunta): array
    {
        $terminos = $this->terminosDeBusqueda($pregunta);
        
        $consulta = Producto::query()
            ->select([
                'id',
                'nombre',
                'description',
                'precio',
                'stock',
                'id_categoria'
            ])
            ->with('categoria:id,nombre');
            
        // Buscar productos según la pregunta.
        if ($terminos !== []) {
            $consulta->where(function ($query) use ($terminos) {
                foreach ($terminos as $termino) {
                    
                    // Reconocer singular y plural.
                    $variantes = [$termino];
                    
                    if (str_ends_with($termino, 's')) {
                        $variantes[] = mb_substr($termino, 0, -1);
                    }
                    
                    if (str_ends_with($termino, 'es')) {
                        $variantes[] = mb_substr($termino, 0, -2);
                    }
                    
                    foreach (array_unique($variantes) as $variante) {
                        if (mb_strlen($variante) < 3) {
                            continue;
                        }
                        
                        $patron = '%' .
                            addcslashes($variante, '%_\\') . '%';
                            
                        $query->orWhere('nombre', 'like', $patron)
                            ->orWhere('description', 'like', $patron)
                            ->orWhereHas(
                                'categoria',
                                function ($categorias) use ($patron) {
                                    $categorias->where(
                                        'nombre',
                                        'like',
                                        $patron
                                    );
                                }
                            );
                    }
                }
            });
        }
        
        $preguntaNormalizada = mb_strtolower($pregunta);
        
        // Consultar disponibilidad.
        if (preg_match(
            '/agotad[oa]s?|sin stock|no disponibles?/u',
            $preguntaNormalizada
        )) {
            $consulta->where('stock', '<=', 0);
        } elseif (preg_match(
            '/\bdisponibles?\b|\ben stock\b|\bcon stock\b/u',
            $preguntaNormalizada
        )) {
            $consulta->where('stock', '>', 0);
        }
        
        // Ordenar por precio cuando corresponda.
        if (preg_match(
            '/\b(m[aá]s barat[oa]s?|m[aá]s econ[oó]mic[oa]s?|menor precio|precio m[aá]s bajo|menos cuesta)\b/u',
            $preguntaNormalizada
        )) {
            $consulta->orderBy('precio')->orderBy('id');
            
        } elseif (preg_match(
            '/\b(m[aá]s car[oa]s?|mayor precio|precio m[aá]s alto)\b/u',
            $preguntaNormalizada
        )) {
            $consulta->orderByDesc('precio')->orderBy('id');
            
        } else {
            $consulta->orderBy('nombre')->orderBy('id');
        }
        
        // Contar coincidencias.
        $totalCoincidencias = (clone $consulta)->count();
        $totalCatalogo = Producto::query()->count();
        
        // Obtener únicamente información pública.
        $productos = $consulta
            ->limit(self::LIMITE_RESULTADOS)
            ->get()
            ->map(fn (Producto $producto) => [
                'nombre' => $producto->nombre,
                
                'categoria' =>
                    $producto->categoria?->nombre ?? 'Sin categoría',
                    
                'descripcion' => Str::limit(
                    trim(strip_tags($producto->description ?? '')),
                    250
                ),
                
                'precio_usd' => number_format(
                    (float) $producto->precio,
                    2,
                    '.',
                    ''
                ),
                
                'stock' => (int) $producto->stock,
                
                'disponible' => (int) $producto->stock > 0,
                
                'url' => route(
                    'catalogo.show',
                    $producto->id,
                    false
                ),
            ])
            ->values()
            ->all();
            
        return [
            'total_catalogo' => $totalCatalogo,
            'coincidencias_busqueda' => $totalCoincidencias,
            'busqueda_aplicada' => $terminos !== [],
            'criterios' => $terminos,
            'resultados_incompletos' =>
                $totalCoincidencias > count($productos),
            'productos' => $productos,
        ];
    }
    
    private function terminosDeBusqueda(string $pregunta): array
    {
        $palabras = preg_split(
            '/[^\pL\pN]+/u',
            mb_strtolower($pregunta),
            -1,
            PREG_SPLIT_NO_EMPTY
        ) ?: [];
        
        // Palabras que no aportan información a la búsqueda.
        $omitidas = [
            'que', 'qué', 'cual', 'cuál', 'cuales', 'cuáles',
            'como', 'cómo', 'donde', 'dónde',
            'cuando', 'cuándo', 'para', 'por',
            'con', 'sin', 'una', 'uno', 'unos', 'unas',
            'las', 'los', 'del', 'esta', 'este',
            'estos', 'estas', 'hay', 'tienen', 'tiene',
            'tienes', 'tenemos', 'quiero', 'quisiera',
            'puedo', 'podria', 'podría', 'necesito',
            'busco', 'mostrar', 'muestrame', 'muéstrame',
            'dame', 'saber', 'sobre', 'cuanto', 'cuánto',
            'cuesta', 'cuestan', 'vale', 'valen',
            'precio', 'precios', 'producto', 'productos',
            'joya', 'joyas', 'joyeria', 'joyería',
            'lumina', 'lúmina', 'disponible', 'disponibles',
            'stock', 'existencias',
            'agotado', 'agotada', 'agotados', 'agotadas',
            'mas', 'más', 'menos',
            'barato', 'baratos', 'barata', 'baratas',
            'economico', 'económico',
            'economicos', 'económicos',
            'cara', 'caras', 'caro', 'caros',
            'favor', 'gracias', 'hola',
            'buenas', 'buenos', 'dias', 'días',
            'tardes', 'noches', 'toda', 'todo',
            'todos', 'todas', 'entre', 'hasta',
            'desde', 'costo', 'valor',
        ];
        
        $terminos = [];
        
        foreach ($palabras as $palabra) {
            if (
                mb_strlen($palabra) < 3 ||
                in_array($palabra, $omitidas, true)
            ) {
                continue;
            }
            
            $terminos[] = $palabra;
        }
        
        return array_slice(
            array_values(array_unique($terminos)),
            0,
            6
        );
    }
}