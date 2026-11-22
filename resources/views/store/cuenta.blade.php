@extends('layouts.app')
@section('title', 'Mi cuenta | LÚMINA')

@section('content')
<header class="store-hero store-hero--compact">
    <div class="container">
        <p class="eyebrow">Tu espacio LÚMINA</p>
        <h1>Mi cuenta</h1>
    </div>
</header>
<section class="store-section">
    <div class="container lumina-account">
        <x-flash />
        <div class="lumina-account__intro">
            <div>
                <p class="eyebrow">Bienvenido</p>
                <h2>{{ $usuario->nombre }}</h2>
                <p>{{ $usuario->correo }}</p>
            </div>
            <a class="button button--ghost" href="{{ route('catalogo.index') }}">Explorar catálogo</a>
        </div>

        <h2 class="lumina-account__title">Mis pedidos</h2>
        @forelse ($pedidos as $pedido)
            <article class="lumina-account__order">
                <div class="lumina-account__orderhead">
                    <strong>Pedido #{{ $pedido->id }}</strong>
                    <span class="lumina-account__status">{{ $pedido->estado }}</span>
                </div>
                <ul class="lumina-account__products">
                    @foreach ($pedido->detalles as $detalle)
                        <li>
                            <span>{{ $detalle->producto?->nombre ?? 'Producto' }} × {{ $detalle->cantidad }}</span>
                            <span>${{ number_format($detalle->precio_unitario * $detalle->cantidad, 2) }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="lumina-account__total">
                    Total: ${{ number_format($pedido->detalles->sum(fn ($d) => $d->precio_unitario * $d->cantidad), 2) }}
                </div>
            </article>
        @empty
            <div class="lumina-account__empty">
                <x-icon name="cart" size="26" />
                <p>Aún no tienes pedidos asociados a esta cuenta.</p>
                <a class="button button--primary" href="{{ route('catalogo.index') }}">Ver joyas</a>
            </div>
        @endforelse
        <p class="lumina-account__note">
            Los pedidos realizados antes de crear la cuenta no se vinculan automáticamente por correo, para proteger tu información.
        </p>
    </div>
</section>
@endsection
