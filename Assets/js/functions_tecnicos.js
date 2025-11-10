// ===============================================
// CONSTANTES Y VARIABLES GLOBALES
// ===============================================
let tableTecnicos;
let rowTable = "";

// URL base, asumimos que está definida globalmente (ej: base_url)
const URL_TECNICOS_GET = `${base_url}/Tecnicos/getTecnicos`;
const URL_TECNICOS_SET = `${base_url}/Tecnicos/setTecnico`;
const UPLOADS_PATH = `${base_url}/Assets/images/uploads/`; // Ruta de subidas

// --- CONSTANTES PARA LA CARGA DINÁMICA ---
const modalContainer = document.getElementById("modalContainer");
const URL_MODAL_GET = `${base_url}/Tecnicos/getModal`;

// ===============================================
// FUNCIÓN PRINCIPAL DE CARGA DINÁMICA DEL MODAL 🚀
// ===============================================

/**
 * Carga el HTML del modal desde el controlador (via AJAX) y lo inyecta en el DOM.
 * Este proceso es CRÍTICO, ya que asigna todos los listeners al contenido inyectado.
 */
async function loadModalTecnico() {
    try {
        const res = await fetch(URL_MODAL_GET);

        if (!res.ok) {
            throw new Error(`HTTP error! status: ${res.status}`);
        }

        const htmlContent = await res.text();

        // 1. Inyecta el HTML en el contenedor
        modalContainer.innerHTML = htmlContent;

        // 2. Obtener referencias de los elementos inyectados
        const formTecnicoInjected = document.getElementById("formTecnico");
        const fotoPerfilInput = document.getElementById("foto_perfil");
        const fotoCedulaInput = document.getElementById("foto_cedula");

        if (!formTecnicoInjected) {
            throw new Error("El contenido del modal no se cargó correctamente (form ID missing).");
        }

        // 3. Asignar el listener de SUBMIT al formulario inyectado
        formTecnicoInjected.addEventListener("submit", handleFormTecnico);

        // 4. Asignar LISTENERS DE INPUT FILE al contenido inyectado
        if (fotoPerfilInput) {
            fotoPerfilInput.addEventListener("change", function () {
                previewImage(this);
            });
        }
        if (fotoCedulaInput) {
            fotoCedulaInput.addEventListener("change", function () {
                previewImage(this);
            });
        }

        // 5. Inicializar plugins para los elementos dentro del modal (Select2, Switch, etc.)
        // Se llama a la función global expuesta en footerAdmin.php
        if (typeof window.initPluginsDinamicos === 'function') {
            window.initPluginsDinamicos();
        }

    } catch (error) {
        console.error("Error al cargar o inicializar el modal:", error);
        mostrarError("Error al cargar la plantilla del formulario. Intente recargar la página.");
    }
}

// ===============================
// INICIO (MODIFICADO)
// ===============================
document.addEventListener("DOMContentLoaded", () => {
    initDataTableTecnicos();

    // 🚀 Llamar a la función de carga dinámica al iniciar la página
    loadModalTecnico();

    // --- Listener delegado para el botón de remover (PERMANECE AQUÍ) ---
    document.addEventListener("click", function (e) {
        if (e.target.closest(".btn-remove-img")) {
            e.preventDefault();
            const btn = e.target.closest(".btn-remove-img");
            const inputId = btn.getAttribute("data-input");

            // Llama a la función de reseteo específica
            resetImageInput(inputId);
        }
    });
});

// ===============================
// DATA TABLE TÉCNICOS
// ===============================
function initDataTableTecnicos() {
    tableTecnicos = $("#tableTecnicos").dataTable({
        responsive: true,
        aProcessing: true,
        aServerSide: true,
        language: { url: `${base_url}/Assets/js/plugins/Spanish.json` },
        ajax: { url: URL_TECNICOS_GET, dataSrc: "data" },
        columns: [
            { data: "id_tecnico" },
            { data: "nombre" },
            { data: "cedula" },
            { data: "telefono" },
            { data: "tecnologia" },
            { data: "status" },
            { data: "options" }
        ],
        bDestroy: true,
        iDisplayLength: 10,
        order: [[0, "desc"]]
    });
}

function reloadTableTecnicos() {
    tableTecnicos.api().ajax.reload(null, false);
}

// ===============================
// FORMULARIO TÉCNICO (GUARDAR/EDITAR)
// ===============================
async function handleFormTecnico(e) {
    e.preventDefault();

    // Referencia al formulario inyectado
    const formTecnicoInjected = e.target;

    // Captura y sanitización simple de campos
    const tecnico = {
        strNombre: formTecnicoInjected.querySelector("#txtNombre").value.trim(),
        strCedula: formTecnicoInjected.querySelector("#txtCedula").value.trim(),
        strTecnologia: formTecnicoInjected.querySelector("#listTecnologia").value,
        intStatus: formTecnicoInjected.querySelector("#listStatus").value
    };

    // Usando tu función de validación
    if (!validateObject(tecnico)) {
        return alertaMensaje("El Nombre, Cédula, Tecnología y Estado son obligatorios.");
    }

    // postFormData usa FormData(formTecnicoInjected)
    const req = await postFormData(URL_TECNICOS_SET, formTecnicoInjected);

    if (req.status) {
        $("#modalFormTecnico").modal("hide");
        openModal(true); // reset modal
        reloadTableTecnicos();
    }
}

// ===============================
// ABRIR MODAL NUEVO TÉCNICO (MODIFICADO)
// ===============================
function openModal(resetOnly = false) {
    const formTecnicoInjected = document.getElementById("formTecnico");

    if (!formTecnicoInjected) {
        return mostrarError("Error interno: El formulario del modal no está en el DOM.");
    }

    // Si no es solo un reset, aseguramos que el ID esté vacío para una nueva creación
    if (!resetOnly) formTecnicoInjected.querySelector("#idTecnico").value = "";

    document.querySelector("#titleModal").textContent = "Nuevo Técnico";

    // Adaptar las clases del header y botón
    const header = document.querySelector(".modal-header");
    header.classList.remove("headerUpdate");
    header.classList.add("headerRegister");

    const btn = document.querySelector("#btnActionForm");
    btn.classList.remove("btn-info");
    btn.classList.add("btn-primary");
    document.querySelector("#btnText").textContent = "Guardar";

    formTecnicoInjected.reset();

    // --- LIMPIAR CAMPOS DE IMÁGENES y previsualizaciones al resetear el modal ---
    formTecnicoInjected.querySelector("#foto_actual_perfil").value = "";
    formTecnicoInjected.querySelector("#foto_remove_perfil").value = 0;
    formTecnicoInjected.querySelector("#foto_perfil").nextElementSibling.textContent = "Subir Imagen...";

    formTecnicoInjected.querySelector("#foto_actual_cedula").value = "";
    formTecnicoInjected.querySelector("#foto_remove_cedula").value = 0;
    formTecnicoInjected.querySelector("#foto_cedula").nextElementSibling.textContent = "Subir Imagen...";

    document.getElementById("previewPerfil").innerHTML = "";
    document.getElementById("previewCedula").innerHTML = "";
    // -------------------------------------------------------------------------

    // Re-inicializar plugins (Select2, Switch, etc.) después del reset
    if (typeof window.initPluginsDinamicos === 'function') {
        window.initPluginsDinamicos();
    }

    $('#modalFormTecnico').modal("show");
}

// ===============================
// EDITAR TÉCNICO (MODIFICADO)
// ===============================
async function fntEditTecnico(idtecnico) {
    try {
        const formTecnicoInjected = document.getElementById("formTecnico");

        if (!formTecnicoInjected) {
            return mostrarError("Error interno: El formulario del modal no está en el DOM.");
        }

        const req = await getJSON(`${base_url}/Tecnicos/getTecnico/${idtecnico}`);

        if (!req.status) {
            return alertaMensaje(`Error al cargar: ${req.msg}`);
        }

        const data = req.data;

        // Rellenar campos del formulario
        formTecnicoInjected.querySelector("#idTecnico").value = data.id_tecnico;
        formTecnicoInjected.querySelector("#txtNombre").value = data.nombre;
        formTecnicoInjected.querySelector("#txtCedula").value = data.cedula;
        formTecnicoInjected.querySelector("#txtTelefono").value = data.telefono;
        formTecnicoInjected.querySelector("#listTecnologia").value = data.tecnologia;
        formTecnicoInjected.querySelector("#listStatus").value = data.status;

        // --- Llenar campos de fotos (RUTAS Y PREVISUALIZACIÓN) ---
        // 1. Asignar rutas y resetear flags
        formTecnicoInjected.querySelector("#foto_actual_perfil").value = data.img_perfil || "";
        formTecnicoInjected.querySelector("#foto_remove_perfil").value = 0;
        formTecnicoInjected.querySelector("#foto_actual_cedula").value = data.img_cedula || "";
        formTecnicoInjected.querySelector("#foto_remove_cedula").value = 0;

        // 2. Recargar las previsualizaciones usando la función principal
        previewImage(formTecnicoInjected.querySelector("#foto_perfil"));
        previewImage(formTecnicoInjected.querySelector("#foto_cedula"));
        // ------------------------------------------------------------------

        // Cambiar textos y estilos para edición
        document.querySelector("#titleModal").textContent = "Actualizar Técnico";

        const header = document.querySelector(".modal-header");
        header.classList.remove("headerRegister");
        header.classList.add("headerUpdate");

        const btn = document.querySelector("#btnActionForm");
        btn.classList.remove("btn-primary");
        btn.classList.add("btn-info");
        document.querySelector("#btnText").textContent = "Actualizar";

        // Re-inicializar plugins (Select2, Switch, etc.)
        if (typeof window.initPluginsDinamicos === 'function') {
            window.initPluginsDinamicos();
        }

        $("#modalFormTecnico").modal("show");
    } catch (error) {
        mostrarError(error);
    }
}

// ===============================
// 6. Función para Ver Detalles del Técnico (Vista Premium)
// ===============================
async function fntViewTecnico(idtecnico) {
    try {
        const req = await getJSON(`${base_url}/Tecnicos/getTecnico/${idtecnico}`);

        $("#modalViewTecnico").modal('show');

        if (!req.status) {
            Swal.fire('Error', req.msg, 'error');
            document.getElementById("btnPdfTecnico").setAttribute("disabled", "true");
            return;
        }

        const data = req.data;

        // --- 1. Formatear y Asignar Estado ---
        const estadoBadge = document.getElementById("celEstado");
        const statusText = data.status == 1 ? 'Activo' : 'Inactivo';
        estadoBadge.textContent = statusText;
        estadoBadge.classList.remove('badge-success', 'badge-danger', 'badge-secondary');
        estadoBadge.classList.add(data.status == 1 ? 'badge-success' : 'badge-danger');

        // --- 2. Definir Icono, Color y Rutas de Imágenes ---
        let techBadgeClass = 'badge-secondary';
        let techIconClass = 'fas fa-tools';
        let techColorClass = 'text-secondary';

        switch (data.tecnologia) {
            case 'HFC': techBadgeClass = 'badge-primary'; techIconClass = 'fas fa-network-wired'; techColorClass = 'text-primary'; break;
            case 'GPON': techBadgeClass = 'badge-info'; techIconClass = 'fas fa-globe-americas'; techColorClass = 'text-info'; break;
            case 'ADSL': techBadgeClass = 'badge-warning'; techIconClass = 'fas fa-plug'; techColorClass = 'text-warning'; break;
            case 'DTH': techBadgeClass = 'badge-danger'; techIconClass = 'fas fa-satellite-dish'; techColorClass = 'text-danger'; break;
        }

        const imgPerfilSrc = data.img_perfil ? UPLOADS_PATH + data.img_perfil : `${base_url}/Assets/images/uploads/default_perfil.png`;
        const imgCedulaSrc = data.img_cedula ? UPLOADS_PATH + data.img_cedula : `${base_url}/Assets/images/uploads/no_cedula.png`;


        // --- 3. Aplicar estilos e Inyectar datos en los IDs ---

        // Datos de Perfil y Generales
        document.getElementById("titleModalView").innerHTML = `<i class="fas fa-tools mr-2"></i> Perfil del Técnico: ${data.nombre}`;
        document.getElementById("celNombreCompleto").textContent = data.nombre;
        document.getElementById("celIdTecnico").textContent = data.id_tecnico;
        document.getElementById("celCedula").textContent = data.cedula;
        document.getElementById("celTelefono").textContent = data.telefono || 'N/A';
        document.getElementById("celFechaRegistro").textContent = data.fecha_creacion || 'N/A';

        // Tecnología
        document.getElementById("celTecnologia").classList.remove('badge-primary', 'badge-info', 'badge-warning', 'badge-danger', 'badge-secondary');
        document.getElementById("celTecnologia").classList.add(techBadgeClass);
        document.getElementById("celTecnologia").textContent = data.tecnologia;

        // Icono de Tecnología
        const iconoTecnologia = document.getElementById("celIconoTecnologia");
        iconoTecnologia.className = techIconClass + ` fa-3x mb-2 ${techColorClass}`;

        // Imágenes 
        // 1. En la Card de Perfil (Columna Izquierda)
        const imgPerfilCard = document.querySelector("#viewImgPerfil[style*='150px']");
        if (imgPerfilCard) imgPerfilCard.src = imgPerfilSrc;

        // 2. En la Pestaña de Perfil (Columna Derecha)
        const imgPerfilTab = document.querySelector("#tabDocPerfil #viewImgPerfil");
        if (imgPerfilTab) imgPerfilTab.src = imgPerfilSrc;

        // 3. En la Pestaña de Cédula (Columna Derecha)
        if (document.getElementById("viewImgCedula")) document.getElementById("viewImgCedula").src = imgCedulaSrc;

        // Mostrar la primera pestaña (DocPerfil)
        $('#imageTabs a[href="#tabDocPerfil"]').tab('show');

        // --- LÓGICA AGREGADA: HABILITAR BOTÓN PDF ---
        document.getElementById("btnPdfTecnico").removeAttribute("disabled");
        document.getElementById("btnPdfTecnico").innerHTML = '<i class="fas fa-file-pdf mr-1"></i> Descargar Reporte PDF';


    } catch (error) {
        mostrarError(error);
        document.getElementById("btnPdfTecnico").setAttribute("disabled", "true");
    }
}

// ===============================
// ELIMINAR TÉCNICO (INACTIVAR)
// ===============================
function fntDelTecnico(idtecnico) {
    Swal.fire({
        title: "Módulo Técnicos",
        text: "¿Seguro que desea eliminar (inactivar) el registro del Técnico?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, inactivar!"
    }).then(async (result) => {
        if (!result.isConfirmed) return;

        // Enviamos la petición al Controlador
        const req = await postFormData(`${base_url}/Tecnicos/delTecnico/`, null, { idTecnico: idtecnico });

        if (req.status) {
            reloadTableTecnicos();
        }
    });
}

// ===============================
// 7. MANEJO DE INPUTS FILE (PREVIEW Y RESET) - LÓGICA DE IMAGEN
// ===============================

/**
 * Muestra la previsualización (imagen seleccionada o imagen actual).
 * @param {HTMLInputElement} input - El input de tipo file ('foto_perfil' o 'foto_cedula').
 */
function previewImage(input) {
    // Identificar los IDs relacionados dinámicamente
    const isPerfil = input.id === 'foto_perfil';
    const previewId = isPerfil ? 'previewPerfil' : 'previewCedula';
    const hiddenActualId = isPerfil ? 'foto_actual_perfil' : 'foto_actual_cedula';
    const hiddenRemoveId = isPerfil ? 'foto_remove_perfil' : 'foto_remove_cedula';

    const previewContainer = document.getElementById(previewId);
    const hiddenActual = document.getElementById(hiddenActualId);
    const removeFlag = document.getElementById(hiddenRemoveId).value;

    previewContainer.innerHTML = '';

    // Si se selecciona un archivo nuevo, anula la remoción
    if (input.files && input.files[0]) {
        document.getElementById(hiddenRemoveId).value = 0; // Deshacer remoción si ya se había marcado
    }

    // 1. Si se seleccionó un archivo nuevo
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = (e) => {
            const imgPath = e.target.result;
            previewContainer.innerHTML = createPreviewHTML(imgPath, input.id);
        };
        reader.readAsDataURL(input.files[0]);
    } else if (hiddenActual.value && removeFlag == 0) {
        // 2. Muestra la imagen actual (solo aplica en edición y si no se marcó para remover)
        const imgPath = UPLOADS_PATH + hiddenActual.value;
        previewContainer.innerHTML = createPreviewHTML(imgPath, input.id);
    } else {
        // 3. No hay imagen o se ha marcado para remover
        previewContainer.innerHTML = '<span class="text-muted small">No hay imagen seleccionada.</span>';
    }

    // Actualiza el texto del label del input file (para inputs customizados de Bootstrap)
    const fileName = input.files.length > 0
        ? input.files[0].name
        : (hiddenActual.value && removeFlag == 0 ? hiddenActual.value : "Subir Imagen...");

    // Asegurarse de que el elemento nextElementSibling exista (típicamente el label en BS)
    if (input.nextElementSibling) {
        input.nextElementSibling.textContent = fileName;
    }
}

/**
 * Genera el HTML para la previsualización con el botón de remover.
 */
function createPreviewHTML(imgPath, inputId) {
    return `
        <div class="img-upload-container position-relative">
            <img src="${imgPath}" alt="Preview" class="img-thumbnail" style="max-height: 100px;">
            <button type="button" class="btn btn-sm btn-danger btn-remove-img position-absolute" data-input="${inputId}" style="top:5px; right:5px;">
                <i class="fas fa-trash-alt"></i>
            </button>
        </div>
    `;
}

/**
 * Resetea el input file y marca el flag de remoción.
 * @param {string} inputId - El ID del input file a resetear ('foto_perfil' o 'foto_cedula').
 */
function resetImageInput(inputId) {
    const inputElement = document.getElementById(inputId);
    const isPerfil = inputId === 'foto_perfil';
    const hiddenActualId = isPerfil ? 'foto_actual_perfil' : 'foto_actual_cedula';
    const hiddenRemoveId = isPerfil ? 'foto_remove_perfil' : 'foto_remove_cedula';

    // Resetear input file (limpiar la selección del navegador)
    inputElement.value = "";

    // Marcar para remover si existía una imagen persistida
    if (document.getElementById(hiddenActualId).value) {
        document.getElementById(hiddenRemoveId).value = 1;
    }

    // Llamar a previewImage para actualizar la visualización (mostrará "No hay imagen...")
    previewImage(inputElement);
}


// ===============================
// UTILIDADES (HELPERS)
// ===============================
function alertaMensaje(msg) {
    Swal.fire({
        icon: "warning",
        title: "Validación",
        text: msg,
        timer: 1500,
        showConfirmButton: false
    });
}

function validateObject(obj) {
    // Verifica que ningún valor del objeto sea cadena vacía, null o undefined
    return Object.values(obj).every(v => v !== "" && v !== null && v !== undefined);
}

function mostrarError(error) {
    Swal.fire("Oops!", "Ocurrió un error en el Sistema, por favor inténtalo de nuevo.", "error");
    console.error(error);
}

// ===============================
// FETCH HELPERS (Funciones de utilidad para peticiones AJAX)
// ===============================
async function getJSON(url) {
    const res = await fetch(url);
    if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
    return await res.json();
}

async function postFormData(url, form = null, extra = {}) {
    try {
        const formData = form ? new FormData(form) : new FormData();
        for (const key in extra) formData.append(key, extra[key]);

        const res = await fetch(url, { method: "POST", body: formData });
        const req = await res.json();

        // Asumiendo que SweetAlert2 ya está disponible
        Swal.fire(req.status ? "Éxito" : "Error", req.msg, req.status ? "success" : "error");

        return req;
    } catch (error) {
        mostrarError(error);
        return { status: false, msg: "Error de conexión o parseo." };
    }
}

// ===============================
// DESCARGAR PDF DEL TÉCNICO
// ===============================
function fntPdfTecnico(element) {
    // 1. Obtenemos el ID del técnico desde el ID del modal (celIdTecnico)
    const idTecnico = document.getElementById("celIdTecnico").textContent;

    if (idTecnico && idTecnico !== 'N/A') {

        // 2. Guardamos el estado original del botón
        const originalText = element.innerHTML;

        // 3. Deshabilitamos el botón y cambiamos el texto/icono mientras descarga
        element.setAttribute("disabled", "true");
        element.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Generando...';

        // 4. Redirigimos al controlador para generar el PDF (Abrir en una nueva ventana)
        const url = `${base_url}/Tecnicos/reporte/${idTecnico}`;
        window.open(url, '_blank');

        // 5. Habilitamos el botón después de un breve retraso (simula la espera de generación del PDF)
        setTimeout(() => {
            element.removeAttribute("disabled");
            element.innerHTML = originalText;
        }, 2000); // Esperamos 2 segundos

    } else {
        Swal.fire('Error', 'No se ha podido obtener el ID del técnico para generar el reporte.', 'error');
    }
}