/* WorkTrack - mejoras de usabilidad compartidas (auth, admin y trabajador) */
(function () {
    'use strict';

    /* 1. Marca el enlace activo del menu lateral para lectores de pantalla */
    document.querySelectorAll('.sidebar-link.active').forEach(function (a) {
        a.setAttribute('aria-current', 'page');
    });

    /* 2. Mostrar / ocultar contraseña en todos los campos password */
    document.querySelectorAll('.input-icon input[type="password"]').forEach(function (input) {
        const boton = document.createElement('button');
        boton.type = 'button';
        boton.className = 'toggle-password';
        boton.setAttribute('aria-label', 'Mostrar contraseña');
        boton.innerHTML = '<i class="bi bi-eye" aria-hidden="true"></i>';

        boton.addEventListener('click', function () {
            const visible = input.type === 'text';
            input.type = visible ? 'password' : 'text';
            boton.setAttribute('aria-label', visible ? 'Mostrar contraseña' : 'Ocultar contraseña');
            boton.firstElementChild.className = visible ? 'bi bi-eye' : 'bi bi-eye-slash';
        });

        input.parentElement.appendChild(boton);
    });

    /* 3. Evita envios dobles: bloquea el boton y muestra un spinner */
    document.querySelectorAll('form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (event.defaultPrevented || form.hasAttribute('data-no-lock')) return;

            const boton = form.querySelector('button[type="submit"]');
            if (!boton) return;

            // Se difiere para no interferir con el envio del formulario
            setTimeout(function () {
                boton.classList.add('is-loading');
                boton.setAttribute('aria-busy', 'true');
                boton.dataset.original = boton.innerHTML;
                boton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Procesando...';
                boton.disabled = true;
            }, 0);
        });
    });

    // Si el usuario vuelve atras (cache del navegador), restaura los botones
    window.addEventListener('pageshow', function (event) {
        if (!event.persisted) return;
        document.querySelectorAll('button.is-loading').forEach(function (boton) {
            boton.classList.remove('is-loading');
            boton.removeAttribute('aria-busy');
            boton.disabled = false;
            if (boton.dataset.original) boton.innerHTML = boton.dataset.original;
        });
    });

    /* 4. Las alertas de exito / info se cierran solas a los 6 segundos */
    document.querySelectorAll('.alert-success.alert-dismissible, .alert-info.alert-dismissible').forEach(function (alerta) {
        setTimeout(function () {
            if (!document.body.contains(alerta) || typeof bootstrap === 'undefined') return;
            bootstrap.Alert.getOrCreateInstance(alerta).close();
        }, 6000);
    });
})();

/* ==========================================================================
   Dropzone: arrastrar y soltar archivos con vista previa y validacion
   Marcado: ver resources/views/componentes/dropzone.blade.php
   ========================================================================== */
(function () {
    'use strict';

    function formatearTamano(bytes) {
        if (bytes < 1024 * 1024) return Math.max(1, Math.round(bytes / 1024)) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
    }

    document.querySelectorAll('[data-dropzone]').forEach(function (zona) {
        const input = zona.querySelector('input[type="file"]');
        const prompt = zona.querySelector('[data-dz-prompt]');
        const preview = zona.querySelector('[data-dz-preview]');
        const thumb = zona.querySelector('[data-dz-thumb]');
        const nombre = zona.querySelector('[data-dz-name]');
        const tamano = zona.querySelector('[data-dz-size]');
        const quitar = zona.querySelector('[data-dz-remove]');
        const error = zona.parentElement.querySelector('[data-dz-error]');

        const maxBytes = parseFloat(zona.dataset.maxMb || '2') * 1024 * 1024;
        const permitidos = (zona.dataset.accept || '').split(',').map(function (t) { return t.trim(); }).filter(Boolean);
        let urlActual = null;

        function mostrarError(texto) {
            error.textContent = texto || '';
            zona.classList.toggle('is-invalid', !!texto);
        }

        function limpiar() {
            if (urlActual) { URL.revokeObjectURL(urlActual); urlActual = null; }
            input.value = '';
            thumb.removeAttribute('src');
            preview.hidden = true;
            prompt.hidden = false;
            zona.classList.remove('has-file');
        }

        function validar(archivo) {
            if (permitidos.length && permitidos.indexOf(archivo.type) === -1) {
                return 'Formato no permitido. Usa una imagen JPG, PNG o WebP.';
            }
            if (archivo.size > maxBytes) {
                return 'El archivo pesa ' + formatearTamano(archivo.size) + ' y el máximo es ' + (maxBytes / 1024 / 1024) + ' MB.';
            }
            return '';
        }

        function procesar(archivo) {
            const problema = validar(archivo);
            if (problema) {
                limpiar();
                mostrarError(problema);
                return;
            }

            mostrarError('');
            if (urlActual) URL.revokeObjectURL(urlActual);
            urlActual = URL.createObjectURL(archivo);

            thumb.src = urlActual;
            nombre.textContent = archivo.name;
            tamano.textContent = formatearTamano(archivo.size);
            prompt.hidden = true;
            preview.hidden = false;
            zona.classList.add('has-file');
        }

        // Seleccion normal (clic o teclado)
        input.addEventListener('change', function () {
            if (input.files.length) procesar(input.files[0]);
            else limpiar();
        });

        // Arrastrar y soltar
        ['dragenter', 'dragover'].forEach(function (ev) {
            zona.addEventListener(ev, function (e) {
                e.preventDefault();
                zona.classList.add('is-dragover');
            });
        });
        ['dragleave', 'dragend'].forEach(function (ev) {
            zona.addEventListener(ev, function () { zona.classList.remove('is-dragover'); });
        });
        zona.addEventListener('drop', function (e) {
            e.preventDefault();
            zona.classList.remove('is-dragover');

            const archivo = e.dataTransfer && e.dataTransfer.files[0];
            if (!archivo) return;

            // Asigna el archivo soltado al input para que viaje con el formulario
            const lista = new DataTransfer();
            lista.items.add(archivo);
            input.files = lista.files;
            procesar(archivo);
        });

        quitar.addEventListener('click', function () {
            limpiar();
            mostrarError('');
            input.focus();
        });
    });

    // Si sueltas un archivo fuera de la zona, el navegador no debe abrirlo y salir de la pagina
    ['dragover', 'drop'].forEach(function (ev) {
        window.addEventListener(ev, function (e) {
            if (e.dataTransfer && Array.prototype.indexOf.call(e.dataTransfer.types || [], 'Files') !== -1) {
                e.preventDefault();
            }
        });
    });
})();
