
/*
 * LÚMINA - Asistente virtual Gemini
 * Historial persistente durante la navegación.
 */

const asistente = document.querySelector('[data-asistente]');

if (asistente) {
    const panel = asistente.querySelector(
        '#lumina-asistente-panel'
    );

    const launcher = asistente.querySelector(
        '[data-asistente-abrir]'
    );

    const cerrar = asistente.querySelector(
        '[data-asistente-close]'
    );

const limpiar = asistente.querySelector(
    '[data-asistente-clear]'
);

// Conservar el mensaje inicial de bienvenida.
const bienvenida = asistente
    .querySelector('[data-asistente-messages]')
    .firstElementChild
    ?.cloneNode(true);

    const form = asistente.querySelector(
        '[data-asistente-form]'
    );

    const texto = asistente.querySelector(
        '[data-asistente-texto]'
    );

    const enviar = asistente.querySelector(
        '[data-asistente-enviar]'
    );

    const mensajes = asistente.querySelector(
        '[data-asistente-messages]'
    );

    // Claves de almacenamiento por pestaña.
    const CLAVE_USUARIO = 'lumina-chat-usuario';
    const CLAVE_HISTORIAL = 'lumina-chat-historial';
    const CLAVE_ABIERTO = 'lumina-chat-abierto';

    // Eliminar la conversación al cerrar sesión.
    document.querySelector('[data-cerrar-sesion]')
        ?.addEventListener('submit', () => {

            try {
                sessionStorage.removeItem(CLAVE_HISTORIAL);
                sessionStorage.removeItem(CLAVE_ABIERTO);
                sessionStorage.removeItem(CLAVE_USUARIO);
            } catch (error) {
                // No impedir el cierre de sesión.
            }

        });

    const usuarioActual =
        asistente.dataset.usuarioId || 'visitante';

    const conversacion = [];

    let procesando = false;

    // Separar el historial entre diferentes cuentas.
    try {
        if (
            sessionStorage.getItem(CLAVE_USUARIO)
            !== usuarioActual
        ) {
            sessionStorage.removeItem(CLAVE_HISTORIAL);
            sessionStorage.removeItem(CLAVE_ABIERTO);

            sessionStorage.setItem(
                CLAVE_USUARIO,
                usuarioActual
            );
        }
    } catch (error) {
        // Continuar aunque el almacenamiento esté bloqueado.
    }

    // Guardar los últimos 40 mensajes.
    const guardar = () => {
        try {
            sessionStorage.setItem(
                CLAVE_HISTORIAL,
                JSON.stringify(conversacion.slice(-40))
            );
        } catch (error) {
            // El chat seguirá funcionando sin persistencia.
        }
    };

    // Abrir y cerrar el asistente.
    const mostrar = (abierto) => {
        panel.hidden = !abierto;

        launcher.setAttribute(
            'aria-expanded',
            String(abierto)
        );

        launcher.setAttribute(
            'aria-label',
            abierto
                ? 'Ocultar asistente LÚMINA'
                : 'Abrir asistente virtual LÚMINA'
        );

        try {
            sessionStorage.setItem(
                CLAVE_ABIERTO,
                abierto ? '1' : '0'
            );
        } catch (error) {
            // No interrumpir la navegación.
        }

        if (abierto) {
            texto.focus();
        } else {
            launcher.focus();
        }
    };

    // Limpiar Markdown de las respuestas.
    const limpiarRespuesta = (contenido) => {
        return String(contenido ?? '')
            .replace(
                /\s*\(\[[^\]]+\]\(\/catalogo\/\d+\/?\)\)/g,
                ''
            )
            .replace(
                /\[[^\]]+\]\(\/catalogo\/\d+\/?\)/g,
                ''
            )
            .replace(/\*\*/g, '')
            .replace(/^[ \t]*[-*][ \t]+/gm, '• ')
            .replace(/\n{3,}/g, '\n\n')
            .trim();
    };

    // Mostrar un mensaje en pantalla.
    const agregarMensaje = (contenido, rol) => {
        const mensaje = document.createElement('div');

        mensaje.className =
            `lumina-asistente__message ` +
            `lumina-asistente__message--${rol}`;

        // Mostrar texto sin ejecutar HTML.
        mensaje.textContent = contenido;

        mensajes.append(mensaje);

        mensajes.scrollTop = mensajes.scrollHeight;

        return mensaje;
    };

    // Mostrar productos relacionados.
    const mostrarProductos = (productos) => {
        if (
            !Array.isArray(productos) ||
            productos.length === 0
        ) {
            return;
        }

        const enlaces = document.createElement('div');

        enlaces.className = 'lumina-asistente__products';

        const etiqueta = document.createElement('small');

        etiqueta.textContent = 'Productos relacionados';

        enlaces.append(etiqueta);

        productos.slice(0, 3).forEach((producto) => {
            if (!producto?.url || !producto?.nombre) {
                return;
            }

            let url;

            try {
                url = new URL(
                    producto.url,
                    window.location.origin
                );
            } catch (error) {
                return;
            }

            // Solo enlaces internos al catálogo.
            if (
                url.origin !== window.location.origin ||
                !/^\/catalogo\/\d+\/?$/.test(url.pathname)
            ) {
                return;
            }

            const enlace = document.createElement('a');

            enlace.href = url.pathname;

            enlace.textContent =
                `${producto.nombre} · $${producto.precio_usd}`;

            enlaces.append(enlace);
        });

        if (enlaces.childElementCount > 1) {
            mensajes.append(enlaces);
        }

        mensajes.scrollTop = mensajes.scrollHeight;
    };

    /*
     * RECUPERAR EL HISTORIAL
     *
     * Este bloque devuelve los mensajes anteriores
     * cuando se cambia de página.
     */
    try {
        const recuperado = JSON.parse(
            sessionStorage.getItem(CLAVE_HISTORIAL) || '[]'
        );

        if (Array.isArray(recuperado)) {
            recuperado.slice(-40).forEach((item) => {
                if (
                    !item ||
                    !['user', 'model'].includes(item.rol) ||
                    typeof item.texto !== 'string'
                ) {
                    return;
                }

                const entrada = {
                    rol: item.rol,
                    texto: item.texto.slice(0, 4000),
                    productos:
                        item.rol === 'model' &&
                        Array.isArray(item.productos)
                            ? item.productos.slice(0, 3)
                            : []
                };

                conversacion.push(entrada);

                agregarMensaje(
                    entrada.texto,
                    entrada.rol === 'user'
                        ? 'user'
                        : 'bot'
                );

                if (entrada.rol === 'model') {
                    mostrarProductos(entrada.productos);
                }
            });
        }

        // Mantener la ventana abierta entre páginas.
        if (
            sessionStorage.getItem(CLAVE_ABIERTO) === '1'
        ) {
            panel.hidden = false;

            launcher.setAttribute(
                'aria-expanded',
                'true'
            );
        }
    } catch (error) {
        try {
            sessionStorage.removeItem(CLAVE_HISTORIAL);
        } catch (ignored) {}
    }

// Limpiar conversación manualmente.
limpiar.addEventListener('click', () => {

    if (procesando) {
        return;
    }

    const confirmar = window.confirm(
        '¿Deseas borrar toda la conversación del asistente?'
    );

    if (!confirmar) {
        return;
    }

    // Vaciar el historial de memoria.
    conversacion.length = 0;

    // Eliminar el historial guardado en la pestaña.
    try {
        sessionStorage.removeItem(CLAVE_HISTORIAL);
    } catch (error) {
        // Continuar si el almacenamiento no está disponible.
    }

    // Restaurar únicamente la bienvenida inicial.
    if (bienvenida) {
        mensajes.replaceChildren(
            bienvenida.cloneNode(true)
        );
    } else {
        mensajes.replaceChildren();
    }

    // Limpiar cualquier texto pendiente.
    texto.value = '';
    texto.focus();
});

    // Eventos de apertura y cierre.
    launcher.addEventListener('click', () => {
        mostrar(panel.hidden);
    });

    cerrar.addEventListener('click', () => {
        mostrar(false);
    });

    document.addEventListener('keydown', (event) => {
        if (
            event.key === 'Escape' &&
            !panel.hidden
        ) {
            mostrar(false);
        }
    });

    // Enviar preguntas al backend.
    const enviarPregunta = async () => {
        const pregunta = texto.value.trim();

        if (!pregunta || procesando) {
            return;
        }

        procesando = true;

        enviar.disabled = true;
        texto.disabled = true;
        limpiar.disabled = true;

        agregarMensaje(pregunta, 'user');

        texto.value = '';

        const cargando = agregarMensaje(
            'Consultando el catálogo…',
            'bot'
        );

        cargando.classList.add(
            'lumina-asistente__message--loading'
        );

        const cancelacion = new AbortController();

        const limite = window.setTimeout(() => {
            cancelacion.abort();
        }, 35000);

        try {
            const respuesta = await fetch(
                asistente.dataset.endpoint,
                {
                    method: 'POST',
                    credentials: 'same-origin',
                    signal: cancelacion.signal,

                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN':
                            asistente.dataset.csrfToken,
                        'X-Requested-With':
                            'XMLHttpRequest'
                    },

                    body: JSON.stringify({
                        mensaje: pregunta,

                        // Enviar solamente los últimos
                        // seis mensajes como contexto.
                        historial: conversacion
                            .slice(-6)
                            .map(({ rol, texto }) => ({
                                rol,
                                texto: texto.slice(0, 1000)
                            }))
                    })
                }
            );

            const datos = await respuesta.json()
                .catch(() => ({}));

            if (respuesta.status === 419) {
                throw new Error(
                    'Tu sesión expiró. Actualiza la página.'
                );
            }

            if (respuesta.status === 429) {
                throw new Error(
                    'Has realizado varias consultas. ' +
                    'Espera un minuto.'
                );
            }

            if (respuesta.status === 422) {
                throw new Error(
                    'La pregunta debe contener entre ' +
                    '1 y 1000 caracteres.'
                );
            }

            if (
                !respuesta.ok ||
                !datos.success ||
                !datos.respuesta
            ) {
                throw new Error(
                    datos.mensaje ||
                    'No fue posible consultar el asistente.'
                );
            }

            const textoLimpio = limpiarRespuesta(
                datos.respuesta
            );

            cargando.textContent = textoLimpio;

            cargando.classList.remove(
                'lumina-asistente__message--loading'
            );

            mostrarProductos(datos.productos);

            /*
             * Guardar la conversación correcta
             * después de recibir una respuesta.
             */
            conversacion.push({
                rol: 'user',
                texto: pregunta,
                productos: []
            });

            conversacion.push({
                rol: 'model',
                texto: textoLimpio,
                productos: Array.isArray(datos.productos)
                    ? datos.productos.slice(0, 3)
                    : []
            });

            if (conversacion.length > 40) {
                conversacion.splice(
                    0,
                    conversacion.length - 40
                );
            }

            guardar();

        } catch (error) {
            cargando.textContent =
                error.name === 'AbortError'
                    ? 'La solicitud tardó demasiado. ' +
                      'Inténtalo nuevamente.'
                    : error.message;

            cargando.classList.remove(
                'lumina-asistente__message--loading'
            );

        } finally {
            window.clearTimeout(limite);

            procesando = false;

            enviar.disabled = false;
            texto.disabled = false;
            limpiar.disabled = false;

            if (!panel.hidden) {
                texto.focus();
            }

            mensajes.scrollTop = mensajes.scrollHeight;
        }
    };

    // Enviar formulario.
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        enviarPregunta();
    });

    // Enter envía; Shift + Enter crea una nueva línea.
    texto.addEventListener('keydown', (event) => {
        if (
            event.key === 'Enter' &&
            !event.shiftKey &&
            !event.isComposing
        ) {
            event.preventDefault();
            form.requestSubmit();
        }
    });
}
