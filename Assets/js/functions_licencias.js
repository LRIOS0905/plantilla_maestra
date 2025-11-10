document.addEventListener("DOMContentLoaded", function () {

    const baseUrl = base_url;

    // ================================
    // ABRIR MODAL RENOVAR / CREAR LICENCIA
    // ================================
    window.openModalLicenciaSistema = function (id = null) {
        const form = document.getElementById("formLicenciaSistema");
        const title = document.getElementById("titleModalLicenciaSistema");
        // const btnText = document.getElementById("btnTextLicenciaSistema"); // Ya no necesitamos esta variable
        const btnSubmit = document.getElementById("btnTextLicenciaSistema");
        const infoCard = document.getElementById("infoRenovacionCard");
        const idReferencia = document.getElementById("txtIdLicenciaOculto");

        if (!form || !title || !btnSubmit || !infoCard || !idReferencia) return;

        form.reset();
        document.getElementById("idLicenciaSistema").value = id || "";

        // 1. Títulos y Clases
        title.innerHTML = id
            ? '<i class="fas fa-sync-alt me-2"></i> Renovar Licencia del Sistema'
            : '<i class="fas fa-key me-2"></i> Crear Licencia del Sistema';

        // 2. Botón de Submit (Aplicando el ícono y la clase gradiente/primaria)
        btnSubmit.className = "btn btn-lg fw-bold rounded-pill px-5"; // Resetear clases básicas

        if (id) {
            // Modo ACTUALIZAR / RENOVAR (Icono de renovación + Gradiente)
            btnSubmit.classList.add("btn-gradient-warning");
            btnSubmit.innerHTML = '<i class="fas fa-sync-alt me-2"></i> ACTUALIZAR';
            infoCard.style.display = "block";
            idReferencia.value = id; // Mostrar el ID de referencia actual
        } else {
            // Modo GUARDAR (Icono de guardar + Color primario)
            btnSubmit.classList.add("btn-primary");
            btnSubmit.innerHTML = '<i class="fas fa-save me-2"></i> GUARDAR';
            infoCard.style.display = "none";
            idReferencia.value = "Nueva Licencia"; // Texto para nueva licencia
        }

        // 3. Carga de datos y apertura del modal
        if (id) window.cargarLicenciaSistema();

        $("#modalLicenciaSistema").modal({ backdrop: "static", keyboard: false });
        $("#modalLicenciaSistema").modal("show");
    };

    // ================================
    // CARGAR DATOS DE LA LICENCIA
    // ================================
    window.cargarLicenciaSistema = async function () {
        try {
            const res = await fetch(`${baseUrl}/Licencias/getLicenciaSistema`);
            const data = await res.json();

            if (data.status && data.data) {
                const lic = data.data;
                document.getElementById("idLicenciaSistema").value = lic.id;
                document.getElementById("txtNombreSistema").value = lic.nombre;
                document.getElementById("txtDescripcionSistema").value = lic.descripcion;
                document.getElementById("fechaExpiracionSistema").value = lic.fecha_expiracion;

                // [AJUSTE PREMIUM] No necesitamos este código porque la vista PHP maneja el renderizado del botón
                // const hoy = new Date().toISOString().split("T")[0];
                // const btnRenovar = document.getElementById("btnRenovarLicencia");
                // if (btnRenovar) {
                //     btnRenovar.style.display = lic.fecha_expiracion < hoy ? "inline-block" : "none";
                // }

                // [AJUSTE PREMIUM] Eliminamos el código de actualización de badge y fecha
                // Ya que la vista Premium no usa esos IDs, y el usuario verá los cambios al recargar la página o al actualizar los Small Boxes.

                // Si deseas actualizar las Small Boxes sin recargar la página, podrías llamara a una función de actualización aquí.
            }
        } catch (error) {
            console.error("Error cargando la licencia del sistema:", error);
        }
    };

    // ================================
    // GUARDAR / RENOVAR LICENCIA
    // ================================
    const formLicenciaSistema = document.getElementById("formLicenciaSistema");
    if (formLicenciaSistema) {
        formLicenciaSistema.addEventListener("submit", async function (e) {
            e.preventDefault();
            const formData = new FormData(formLicenciaSistema);

            try {
                const res = await fetch(`${baseUrl}/Licencias/setLicencia`, { method: "POST", body: formData });
                const data = await res.json();

                if (data.status) {
                    $("#modalLicenciaSistema").modal("hide");
                    formLicenciaSistema.reset();

                    Swal.fire("Éxito", data.msg, "success").then(() => {
                        // [AJUSTE PREMIUM] En lugar de actualizar elementos individuales, lo más limpio es recargar la página
                        // para que el PHP reconstruya la vista con los nuevos colores/datos.
                        window.location.reload();

                        // NOTA: El siguiente bloque de código se ha eliminado/comentado
                        // ya que la recarga de la página se encarga de todo.
                        /*
                        const btnRenovar = document.getElementById("btnRenovarLicencia");
                        if (btnRenovar) btnRenovar.style.display = "none";
                        const badgeEstado = document.getElementById("badgeEstadoLicencia");
                        // ... más código de actualización de elementos que no usamos ...
                        */

                    });
                } else {
                    Swal.fire("Error", data.msg, "error");
                }
            } catch (error) {
                console.error(error);
                Swal.fire("Oops!", "Ocurrió un error al guardar la licencia.", "error");
            }
        });
    }

    // [AJUSTE PREMIUM] Eliminamos la función renovarLicencia() ya que el botón principal
    // en la vista Premium llama directamente a openModalLicenciaSistema().
    /* window.renovarLicencia = async function () {
        // ... (código anterior) ...
        // ... (referencias a info-boxes que ya no existen) ...
    };
    */
});