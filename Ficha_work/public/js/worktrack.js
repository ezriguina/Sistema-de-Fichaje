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
