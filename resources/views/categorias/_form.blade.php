{{-- ==========================================
    LÚMINA | FORMULARIO DE CATEGORÍAS
========================================== --}}

<div class="form-grid form-grid--single">

    {{-- ==========================================
        NOMBRE DE LA CATEGORÍA
    ========================================== --}}
    <div class="field">

        <label for="nombre">
            Nombre de la categoría <span>*</span>
        </label>

        <input
            class="input"
            type="text"
            id="nombre"
            name="nombre"
            value="{{ old('nombre', $categoria->nombre ?? '') }}"
            maxlength="50"
            placeholder="Nombre de la categoría"
            required
        >

        {{-- Mensaje de validación --}}
        @error('nombre')
            <p class="field__error">
                {{ $message }}
            </p>
        @enderror

        <p class="field__hint">
            Máximo 50 caracteres.
        </p>

    </div>

    {{-- ==========================================
        DESCRIPCIÓN DE LA CATEGORÍA
    ========================================== --}}
    <div class="field">

        <label for="descripcion">
            Descripción
        </label>

        <textarea
            class="input input--textarea"
            id="descripcion"
            name="descripcion"
            maxlength="255"
            rows="5"
            placeholder="Describe brevemente esta categoría..."
        >{{ old('descripcion', $categoria->descripcion ?? '') }}</textarea>

        {{-- Mensaje de validación --}}
        @error('descripcion')
            <p class="field__error">
                {{ $message }}
            </p>
        @enderror

        <p class="field__hint">
            Opcional · Máximo 255 caracteres.
        </p>

    </div>

</div>