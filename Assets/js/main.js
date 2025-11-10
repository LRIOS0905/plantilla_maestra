function iniciarInactividad(TIEMPO_INACTIVO = 1 * 60 * 1000, TIEMPO_AVISO = 30 * 1000) {
    let timerInactividad, timerAviso;

    const cerrarSesion = () => {
        window.location.href = base_url + "/logout";
    }

    const mostrarAviso = () => {
        let tiempoRestante = TIEMPO_AVISO / 1000;

        Swal.fire({
            title: "¿Sigues aquí?",
            html: `Tu sesión se cerrará en <b>${tiempoRestante}</b> segundos por inactividad.`,
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Seguir conectado",
            cancelButtonText: "Cerrar sesión",
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                const b = Swal.getHtmlContainer().querySelector("b");
                timerAviso = setInterval(() => {
                    tiempoRestante--;
                    b.textContent = tiempoRestante;
                    if (tiempoRestante <= 0) {
                        clearInterval(timerAviso);
                        Swal.close();
                        cerrarSesion();
                    }
                }, 1000);
            },
            willClose: () => clearInterval(timerAviso)
        }).then((result) => {
            if (result.isConfirmed) resetTimer();
            else cerrarSesion();
        });
    }

    const resetTimer = () => {
        if (timerInactividad) clearTimeout(timerInactividad);
        timerInactividad = setTimeout(mostrarAviso, TIEMPO_INACTIVO - TIEMPO_AVISO);
    }

    ['mousemove', 'keydown', 'click', 'scroll', 'touchstart'].forEach(evt => {
        document.addEventListener(evt, resetTimer);
    });

    resetTimer();
}
