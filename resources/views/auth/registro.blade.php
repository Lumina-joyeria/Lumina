<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#17221d">

    <title>Crear cuenta | LÚMINA</title>
    <link
    rel="icon"
    type="image/png"
    href="{{ asset('images/lumina/LÚMINA.PNG') }}"
    >
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="auth-body">

    <main class="auth-shell">

        {{-- ==========================================
            PRESENTACIÓN DE LÚMINA
        ========================================== --}}
        <section
            class="auth-visual"
            aria-label="Bienvenida a LÚMINA"
        >

            <a
                href="{{ url('/') }}"
                aria-label="Volver al inicio"
            >
                <x-brand light />
            </a>

            <div class="auth-visual__content">

                <p class="eyebrow">
                    Tu historia comienza aquí
                </p>

                <h1>
                    Una joya para cada momento.
                </h1>

                <p>
                    Crea tu cuenta para guardar tus pedidos
                    y descubrir el universo LÚMINA.
                </p>

            </div>

            <div
                class="auth-visual__jewel"
                aria-hidden="true"
            >
                <span></span>
            </div>

            <p class="auth-visual__foot">
                Joyería contemporánea · Ecuador
            </p>

        </section>

        {{-- ==========================================
             FORMULARIO DE REGISTRO
        ========================================== --}}
        <section class="auth-form-wrap">

            <a
                class="auth-back"
                href="{{ url('/') }}"
            >
                <x-icon name="arrow-left" size="18" />
                Volver a la tienda
            </a>

            <div class="auth-form-card">

                <div class="auth-mobile-brand">
                    <x-brand />
                </div>

                <p class="eyebrow">
                    Bienvenido a LÚMINA
                </p>

                <h2>
                    Crea tu cuenta
                </h2>

                <p class="auth-intro">
                    Regístrate para finalizar compras
                    y consultar tus propios pedidos.
                </p>

                {{-- Mensajes de error --}}
                @if ($errors->any())

                    <div
                        class="alert alert--error"
                        role="alert"
                    >
                        <span class="alert__icon">
                            <x-icon name="alert" />
                        </span>

                        <div>
                            <strong>
                                Revisa los datos
                            </strong>

                            <p>
                                {{ $errors->first() }}
                            </p>
                        </div>
                    </div>

                @endif

                {{-- ==================================
                     DATOS DEL CLIENTE
                ================================== --}}
                <form
                    action="{{ route('registro.store') }}"
                    method="POST"
                    class="form-stack"
                >

                    @csrf

                    {{-- Nombre completo --}}
                    <div class="field">

                        <label for="registro-nombre">
                            Nombre completo
                        </label>

                        <div class="field__control">

                            <x-icon name="user" size="18" />

                            <input
                                id="registro-nombre"
                                name="nombre"
                                type="text"
                                maxlength="100"
                                value="{{ old('nombre') }}"
                                placeholder="Nombre y apellido"
                                autocomplete="name"
                                required
                            >

                        </div>

                        @error('nombre')
                            <p class="field__error">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- Correo electrónico --}}
                    <div class="field">

                        <label for="registro-correo">
                            Correo electrónico
                        </label>

                        <div class="field__control">

                            <x-icon name="user" size="18" />

                            <input
                                id="registro-correo"
                                name="correo"
                                type="email"
                                maxlength="100"
                                value="{{ old('correo') }}"
                                placeholder="Correo electrónico"
                                autocomplete="email"
                                required
                            >

                        </div>

                        @error('correo')
                            <p class="field__error">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- Teléfono --}}
                    <div class="field">

                        <label for="registro-telefono">
                            Teléfono (opcional)
                        </label>

                        <div class="field__control">

                            <x-icon name="user" size="18" />

                            <input
                                id="registro-telefono"
                                name="telefono"
                                type="tel"
                                maxlength="20"
                                value="{{ old('telefono') }}"
                                placeholder="Número de contacto"
                                autocomplete="tel"
                            >

                        </div>

                        @error('telefono')
                            <p class="field__error">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- ==================================
                         CONTRASEÑAS
                    ================================== --}}

                    {{-- Contraseña --}}
                    <div class="field">

                        <label for="registro-contrasena">
                            Contraseña
                        </label>

                        <div class="field__control">

                            <x-icon name="gem" size="18" />

                            <input
                                id="registro-contrasena"
                                name="contrasena"
                                type="password"
                                minlength="10"
                                maxlength="128"
                                autocomplete="new-password"
                                placeholder="Mínimo 10 caracteres"
                                required
                                data-password
                            >

                            <button
                                type="button"
                                class="field__action"
                                aria-label="Mostrar contraseña"
                                data-password-toggle
                            >
                                <x-icon name="eye" size="18" />
                            </button>

                        </div>

                        <p class="field__hint">
                            Mínimo 10 caracteres,
                            con letras y números.
                        </p>

                        @error('contrasena')
                            <p class="field__error">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- Confirmar contraseña --}}
                    <div class="field">

                        <label for="registro-confirmacion">
                            Confirmar contraseña
                        </label>

                        <div class="field__control">

                            <x-icon name="gem" size="18" />

                            <input
                                id="registro-confirmacion"
                                name="contrasena_confirmation"
                                type="password"
                                minlength="10"
                                maxlength="128"
                                autocomplete="new-password"
                                placeholder="Repite tu contraseña"
                                required
                                data-password
                            >

                            <button
                                type="button"
                                class="field__action"
                                aria-label="Mostrar contraseña"
                                data-password-toggle
                            >
                                <x-icon name="eye" size="18" />
                            </button>

                        </div>

                    </div>

                    {{-- ==================================
                         CREAR CUENTA
                    ================================== --}}
                    <button
                        class="button button--primary button--full"
                        type="submit"
                    >
                        Crear mi cuenta

                        <x-icon
                            name="arrow-right"
                            size="18"
                        />
                    </button>

                </form>

                {{-- Iniciar sesión --}}
                <p class="auth-help">

                    ¿Ya tienes una cuenta?

                    <a
                        class="lumina-inline-link"
                        href="{{ route('login') }}"
                    >
                        Iniciar sesión
                    </a>

                </p>

            </div>

        </section>

    </main>

</body>
</html>
