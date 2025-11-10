// ===============================
// VARIABLES GLOBALES
// ===============================
const formRol = document.getElementById("formRol");
let tableRoles;

// ===============================
// INICIO
// ===============================
document.addEventListener("DOMContentLoaded", () => {
    initDataTableRoles();
    formRol.addEventListener("submit", handleFormRol);
});

// ===============================
// DATA TABLE ROLES
// ===============================
function initDataTableRoles() {
    tableRoles = $("#tableRoles").dataTable({
        responsive: true,
        aProcessing: true,
        aServerSide: true,
        language: { url: `${base_url}/Assets/js/plugins/Spanish.json` },
        ajax: { url: `${base_url}/Roles/getRoles`, dataSrc: "" },
        columns: [
            { data: "idrol" },
            { data: "nombrerol" },
            { data: "descripcion" },
            { data: "status" },
            { data: "options" }
        ],
        bDestroy: true,
        iDisplayLength: 10,
        order: [[0, "desc"]]
    });
}

function reloadTableRoles() {
    tableRoles.api().ajax.reload(null, false);
}

// ===============================
// FORMULARIO ROL
// ===============================
async function handleFormRol(e) {
    e.preventDefault();

    const rol = {
        strNombre: document.getElementById("txtNombre").value.trim(),
        strDescripcion: document.getElementById("txtDescripcion").value.trim(),
        intStatus: document.getElementById("listStatus").value
    };

    if (!validateObject(rol)) return alertaMensaje("Todos los campos son obligatorios");

    const idRol = document.getElementById("idRol").value;
    const req = await postFormData(`${base_url}/Roles/setRol`, formRol, { idRol });

    if (req.status) {
        $("#modalFormRol").modal("hide");
        openModal(true); // reset modal para próximo uso
        reloadTableRoles();
    }
}

// ===============================
// ABRIR MODAL NUEVO ROL
// ===============================
function openModal(resetOnly = false) {
    if (!resetOnly) document.getElementById("idRol").value = "";

    document.querySelector("#titleModal").textContent = "Nuevo Rol";
    const header = document.querySelector(".modal-header");
    header.classList.remove("headerUpdate");
    header.classList.add("headerRegister");

    const btn = document.querySelector("#btnActionForm");
    btn.classList.remove("btn-info");
    btn.classList.add("btn-primary");
    document.querySelector("#btnText").textContent = "Guardar";

    formRol.reset();
    $("#modalFormRol").modal("show");
}

// ===============================
// EDITAR ROL
// ===============================
async function fntEditRol(idrol) {
    try {
        const req = await getJSON(`${base_url}/Roles/getRol/${idrol}`);
        if (!req.status) return;

        const { nombrerol, descripcion, status } = req.data;

        document.getElementById("idRol").value = idrol;
        document.getElementById("txtNombre").value = nombrerol;
        document.getElementById("txtDescripcion").value = descripcion;
        document.getElementById("listStatus").value = status;

        document.querySelector("#titleModal").textContent = "Actualizar Rol";

        const header = document.querySelector(".modal-header");
        header.classList.remove("headerRegister");
        header.classList.add("headerUpdate");

        const btn = document.querySelector("#btnActionForm");
        btn.classList.remove("btn-primary");
        btn.classList.add("btn-info");
        document.querySelector("#btnText").textContent = "Actualizar";

        $("#modalFormRol").modal("show");
    } catch (error) {
        mostrarError(error);
    }
}

// ===============================
// ELIMINAR ROL
// ===============================
function fntDelRol(idrol) {
    Swal.fire({
        title: "Módulo Roles de Usuario",
        text: "¿Seguro que desea eliminar el Rol?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, borrar!"
    }).then(async (result) => {
        if (!result.isConfirmed) return;
        await postFormData(`${base_url}/Roles/delRol/`, null, { idrol });
        reloadTableRoles();
    });
}

// ===============================
// PERMISOS
// ===============================
async function fntPermisos(idrol) {
    try {
        const html = await getText(`${base_url}/Permisos/getPermisosRol/${idrol}`);
        document.querySelector("#contentAjax").innerHTML = html;
        $(".modalPermisos").modal("show");

        const formPermisos = document.getElementById("formPermisos");
        formPermisos.removeEventListener("submit", fntSavePermisos);
        formPermisos.addEventListener("submit", fntSavePermisos);
    } catch (error) {
        mostrarError(error);
    }
}

async function fntSavePermisos(e) {
    e.preventDefault();
    await postFormData(`${base_url}/Permisos/setPermisos`, document.getElementById("formPermisos"));
}

// ===============================
// UTILIDADES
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
    return Object.values(obj).every(v => v !== "");
}

function mostrarError(error) {
    Swal.fire("Oops!", "Ocurrió un error en el Sistema, por favor inténtalo de nuevo.", "error");
    console.error(error);
}

// ===============================
// FETCH HELPERS
// ===============================
async function getJSON(url) {
    const res = await fetch(url);
    return await res.json();
}

async function getText(url) {
    const res = await fetch(url);
    return await res.text();
}

async function postFormData(url, form = null, extra = {}) {
    try {
        const formData = form ? new FormData(form) : new FormData();
        for (const key in extra) formData.append(key, extra[key]);

        const res = await fetch(url, { method: "POST", body: formData });
        const req = await res.json();
        Swal.fire(req.status ? "Éxito" : "Error", req.msg, req.status ? "success" : "error");
        return req;
    } catch (error) {
        mostrarError(error);
    }
}