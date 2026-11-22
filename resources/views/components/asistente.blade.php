{{-- Asistente virtual de LÚMINA --}}
<div
    class="lumina-asistente"
    data-asistente
    data-usuario-id="{{ auth()->id() ?? 'visitante' }}"
    data-endpoint="{{ route('asistente.preguntar') }}"
    data-csrf-token="{{ csrf_token() }}"
>
    {{-- Ventana de conversación --}}
    <section
        class="lumina-asistente__panel"
        id="lumina-asistente-panel"
        aria-label="Asistente virtual de LÚMINA"
        hidden
    >
        {{-- Encabezado --}}
        <header class="lumina-asistente__head">
            
            <div class="lumina-asistente__identity">
                <span
                    class="lumina-asistente__emblem"
                    aria-hidden="true"
                >
                    <x-icon name="gem" :size="22" />
                </span>
                
                <div>
                    <strong>Asistente LÚMINA</strong>
                    <small>
                        Tu asesor virtual de joyería
                    </small>
                </div>
            </div>
            
            {{-- Acciones del asistente --}}
            <div class="lumina-asistente__actions">
                
                {{-- Limpiar conversación --}}
                <button
                    type="button"
                    class="lumina-asistente__clear"
                    data-asistente-clear
                    aria-label="Limpiar conversación"
                    title="Limpiar conversación"
                >
                    <x-icon name="trash" :size="18" />
                </button>
                
                {{-- Cerrar ventana --}}
                <button
                    type="button"
                    class="lumina-asistente__close"
                    data-asistente-close
                    aria-label="Cerrar asistente"
                    title="Cerrar asistente"
                >
                    <x-icon name="close" :size="19" />
                </button>
                
            </div>
        </header>
        
        {{-- Área de mensajes --}}
        <div
            class="lumina-asistente__messages"
            data-asistente-messages
            role="log"
            aria-live="polite"
            aria-relevant="additions"
        >
            {{-- Mensaje inicial --}}
            <div
                class="lumina-asistente__message
                    lumina-asistente__message--bot
                    lumina-asistente__message--welcome"
            >
                <p>¡Hola! Soy el asistente virtual de LÚMINA.</p>
                
                <p>
                    Puedo ayudarte a encontrar productos,
                    consultar precios y verificar disponibilidad.
                </p>
                
                <p>¿En qué puedo ayudarte?</p>
            </div>
        </div>
        
        {{-- Formulario de conversación --}}
        <form
            class="lumina-asistente__form"
            data-asistente-form
        >
            <label
                class="lumina-asistente__sr-only"
                for="lumina-asistente-texto"
            >
                Escribe tu pregunta
            </label>
            
            <textarea
                id="lumina-asistente-texto"
                data-asistente-texto
                rows="2"
                maxlength="1000"
                placeholder="Pregunta por anillos, precios..."
                required
            ></textarea>
            
            <button
                class="lumina-asistente__enviar"
                type="submit"
                data-asistente-enviar
                aria-label="Enviar mensaje"
            >
                <x-icon name="arrow-right" :size="20" />
            </button>
        </form>
        
        {{-- Aviso informativo --}}
        <p class="lumina-asistente__nota">
            Asistente informativo.
            No realiza compras ni pagos.
        </p>
    </section>
    
    {{-- Botón flotante --}}
    <button
        class="lumina-asistente__launcher"
        type="button"
        data-asistente-abrir
        aria-controls="lumina-asistente-panel"
        aria-expanded="false"
        aria-label="Abrir asistente virtual LÚMINA"
    >
        <x-icon name="gem" :size="24" />
        
        <span>
            ¿Necesitas ayuda?
        </span>
    </button>
</div>
