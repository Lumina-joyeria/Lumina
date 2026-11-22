
@props([
    'producto',
    'href' => null,
    'addAction' => null
])

@php
    // Imágenes alternativas para productos sin fotografía.
    $fallbacks = [
        'product-necklace.jpg',
        'product-ring.jpg',
        'product-earrings.jpg',
        'product-bracelet.jpg'
    ];

    $fallbackImage = $fallbacks[
        ((int) $producto->id - 1) % count($fallbacks)
    ];
@endphp

<article class="product-card">

    {{-- ==========================================
         IMAGEN DEL PRODUCTO
    ========================================== --}}
    <div class="product-card__media">

        <img
            src="{{ $producto->imagen
                ? asset('storage/' . $producto->imagen)
                : asset('images/lumina/' . $fallbackImage) }}"
            alt="{{ $producto->nombre }}"
            loading="lazy"
        >

        {{-- Últimas unidades --}}
        @if ($producto->stock <= 5 && $producto->stock > 0)

            <span class="product-card__badge">
                Últimas unidades
            </span>

        @endif

    </div>

    {{-- ==========================================
         INFORMACIÓN DEL PRODUCTO
    ========================================== --}}
    <div class="product-card__body">

        {{-- Categoría --}}
        <p>
            {{ $producto->categoria?->nombre ?? 'Colección LÚMINA' }}
        </p>

        {{-- Nombre --}}
        <h2>
            {{ $producto->nombre }}
        </h2>

        {{-- Precio y disponibilidad --}}
        <div>

            <strong>
                ${{ number_format($producto->precio, 2) }}
            </strong>

            <span>
                {{ $producto->stock > 0 ? 'Disponible' : 'Agotado' }}
            </span>

        </div>

        {{-- ======================================
             VER DETALLES
        ====================================== --}}
        @if ($href)

            <a
                class="product-card__link"
                href="{{ $href }}"
                aria-label="Ver {{ $producto->nombre }}"
            >
                Ver detalles

                <x-icon
                    name="arrow-right"
                    size="16"
                />
            </a>

        @else

            <span
                class="product-card__link product-card__link--disabled"
            >
                Detalle pendiente de ruta
            </span>

        @endif

        {{-- ======================================
             AGREGAR AL CARRITO
        ====================================== --}}
        @if ($producto->stock > 0)

            <form
                action="{{ $addAction ?? route('carrito.store') }}"
                method="POST"
                class="product-card__quick-add"
            >

                @csrf

                <input
                    type="hidden"
                    name="id_producto"
                    value="{{ $producto->id }}"
                >

                <input
                    type="hidden"
                    name="cantidad"
                    value="1"
                >

                <button
                    class="button button--primary button--full"
                    type="submit"
                >
                    <x-icon
                        name="cart"
                        size="18"
                    />

                    Agregar al carrito
                </button>

            </form>

        @endif

    </div>

</article>
