/*=============================
 VARIABLES GLOBALES
=============================*/
const formUsuario = document.getElementById("formUsuario");
const formPerfil = document.getElementById("formPerfil");
const formDatosFiscal = document.getElementById('formDatosFiscal');
const formCambiarPhotoPefil = document.getElementById('cambiarPhotoPefil');
const buttonPhotoPerfil = document.getElementById("fntEditPerfil");
const cambiarPhotoPefil = document.getElementById("cambiarPhotoPefil");
let tableUsuarios;

/*=============================
 DOCUMENT READY
=============================*/
document.addEventListener("DOMContentLoaded", function () {
    // -------------------------------
    // Previews de imagen y validaciones
    // -------------------------------
    const fotoInput = document.getElementById('foto');
    const previewFoto = document.getElementById('previewFoto');

    if (fotoInput && previewFoto) {
        fotoInput.addEventListener('change', function () {
            const [file] = fotoInput.files;
            if (file) {
                // Validaciones de tipo y tamaño
                if (!['image/png', 'image/jpeg', 'image/jpg'].includes(file.type)) {
                    Swal.fire('Error', 'Tipo de archivo no válido.', 'error');
                    fotoInput.value = '';
                    return;
                }
                if (file.size > 2 * 1024 * 1024) {
                    Swal.fire('Error', 'El archivo supera 2MB.', 'error');
                    fotoInput.value = '';
                    return;
                }
                // Actualizar preview
                previewFoto.src = URL.createObjectURL(file);
                document.getElementById('foto_remove').value = 0; // asegurar que no borra
            }
        });
    }

    // -------------------------------
    // Botón de reset de foto
    // -------------------------------
    const resetFotoBtn = document.getElementById('resetFotoBtn');
    if (resetFotoBtn) {
        resetFotoBtn.addEventListener('click', function () {
            document.getElementById('foto_remove').value = 1; // marcar para eliminar
            previewFoto.src = base_url + '/Assets/images/portada_perfil.png';
            fotoInput.value = ''; // limpiar input file
        });
    }
    // Inicializar DataTable
    tableUsuarios = $("#tableUsuarios").DataTable({
        responsive: true,
        aProcessing: true,
        aServerSide: true,
        ajax: { url: base_url + "/Usuarios/getUsuarios", dataSrc: "" },
        columns: [
            { data: "idpersona" },
            {
                data: "img_user",
                render: function (data) {
                    let img = "default_user.png"; // por defecto

                    if (data && data.trim() !== "") {
                        img = data;
                    }

                    // URL completa con cache-buster
                    let imgUrl = `${base_url}/Assets/images/uploads/${img}?v=${new Date().getTime()}`;

                    return `
            <img src="${imgUrl}" 
                 class="img-thumbnail rounded-circle" 
                 style="width:45px;height:45px;object-fit:cover;">
        `;
                },
                orderable: false,
                searchable: false
            },
            { data: "nombres" },
            { data: "apellidos" },
            { data: "email_user" },
            { data: "telefono" },
            { data: "nombrerol" },
            {
                data: "status",
                render: function (data) {
                    return data.includes("Activo")
                        ? '<span class="badge badge-success">Activo</span>'
                        : '<span class="badge badge-danger">Inactivo</span>';
                }
            },
            { data: "options" }
        ],
        language: { url: `${base_url}/Assets/js/plugins/Spanish.json` },
        dom: "<'row'<'col-sm-4'l><'col-sm-4 text-center'B><'col-sm-4'f>>" +
            "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-5'i><'col-sm-7'p>>",
        buttons: [
            { extend: "copyHtml5", text: "<i class='far fa-copy'></i> Copiar", className: "btn btn-secondary btn-sm" },
            { extend: "excelHtml5", text: "<i class='fas fa-file-excel'></i> Excel", className: "btn btn-success btn-sm" },
            { extend: "pdfHtml5", text: "<i class='fas fa-file-pdf'></i> PDF", className: "btn btn-danger btn-sm" },
            { extend: "csvHtml5", text: "<i class='fas fa-file-csv'></i> CSV", className: "btn btn-info btn-sm" }
        ],
        bDestroy: true,
        iDisplayLength: 10,
        order: [[0, "desc"]],
    });

    // Formularios
    if (formUsuario) formUsuario.addEventListener("submit", validarUsuario);
    if (formPerfil) formPerfil.addEventListener("submit", validarPerfil);
    if (formDatosFiscal) formDatosFiscal.addEventListener("submit", validarFiscal);
    if (buttonPhotoPerfil) buttonPhotoPerfil.addEventListener("click", modalPerfil);
    if (cambiarPhotoPefil) cambiarPhotoPefil.addEventListener("submit", verificarPhoto);

    // Previsualización y eliminación de foto
    previsualizarFoto();
    borrarFoto();

    // Cargar roles en el select
    cargarRoles();

    // Botón para abrir modal de nuevo usuario
    const btnNuevoUsuario = document.getElementById("btnNuevoUsuario");
    if (btnNuevoUsuario) btnNuevoUsuario.addEventListener("click", openModal);

});

/*=============================
 FUNCIONES GENERALES
=============================*/
function openModalPerfil() {
    // Resetea el formulario si es necesario
    $('#formPerfil')[0].reset();
    // Muestra el modal
    $('#modalPerfil').modal('show');
}

function openModal() {
    formUsuario.reset();
    document.getElementById("idUsuario").value = "";
    document.getElementById("titleModal").textContent = "Nuevo Usuario";
    document.getElementById("btnText").textContent = "Guardar";
    document.getElementById("btnActionForm").classList.replace("btn-info", "btn-primary");

    // Foto por defecto
    document.getElementById("img").src = base_url + "/Assets/images/uploads/portada_perfil.png";
    document.getElementById("foto_actual").value = "portada_perfil.png";
    document.getElementById("foto_remove").value = 0;
    document.querySelector('.delPhoto').classList.add("notBlock");

    $("#modalFormUsuario").modal("show");
}

function validar(obj) {
    return !Object.values(obj).every(input => input !== '');
}

/*=============================
 CARGAR ROLES
=============================*/
function cargarRoles() {
    const listRolid = document.getElementById("listRolid");
    if (!listRolid) return;
    fetch(base_url + "/Roles/getSelectRoles")
        .then(res => res.text())
        .then(html => { listRolid.innerHTML = html; });
}

/*=============================
 USUARIOS
=============================*/
function validarUsuario(e) {
    e.preventDefault();
    const usuario = {
        strIdentificacion: document.getElementById("txtIdentificacion").value,
        strNombre: document.getElementById("txtNombre").value,
        strApellido: document.getElementById("txtApellido").value,
        strEmail: document.getElementById("txtEmail").value,
        intTelefono: document.getElementById("txtTelefono").value,
        intTipoUsuario: document.getElementById("listRolid").value,
        intStatus: document.getElementById("listStatus").value
    };

    let elementsValid = document.getElementsByClassName("valid");
    for (let i = 0; i < elementsValid.length; i++) {
        if (elementsValid[i].classList.contains("is-invalid")) {
            Swal.fire("Atención!", "Por favor verifique los campos en rojo!", "error");
            return false;
        }
    }

    if (validar(usuario)) {
        Swal.fire("", "Todos los campos son obligatorios!", "info");
        return;
    }

    nuevoUsuario();
}

/*=============================
 NUEVO USUARIO / EDITAR USUARIO
=============================*/
/*=============================
NUEVO USUARIO / EDITAR USUARIO
=============================*/
const nuevoUsuario = async () => {
    const formData = new FormData(formUsuario);

    // Campos clave
    const fotoActualInput = document.getElementById("foto_actual");
    const fotoRemoveInput = document.getElementById("foto_remove");
    const fotoInput = document.getElementById("foto");
    const idUsuarioInput = document.getElementById("idUsuario");

    // Aseguramos que siempre se envíe idUsuario (0 = nuevo)
    formData.set('idUsuario', idUsuarioInput.value || 0);

    // -----------------------------
    // Manejo robusto de foto
    // -----------------------------
    if (fotoInput.files.length > 0) {
        // Subida de nueva foto
        formData.set('foto_remove', '0'); // no eliminar aún, se hace backend
    } else if (fotoRemoveInput.value === '1') {
        // Se borró la foto
        formData.set('foto_actual', 'portada_perfil.png');
    } else {
        // Mantener la foto actual
        formData.set('foto_actual', fotoActualInput.value);
        formData.set('foto_remove', '0');
    }

    try {
        const res = await fetch(base_url + '/Usuarios/setUsuario', {
            method: 'POST',
            body: formData
        });

        const data = await res.json();

        if (data.status) {
            $("#modalFormUsuario").modal("hide");
            formUsuario.reset();

            // Reset preview
            document.getElementById('img').src = base_url + "/Assets/images/uploads/portada_perfil.png";
            fotoActualInput.value = "portada_perfil.png";
            fotoRemoveInput.value = 0;
            fotoInput.value = "";

            tableUsuarios.ajax.reload(null, false);
            Swal.fire("", data.msg, "success");
        } else {
            Swal.fire("Error", data.msg, "error");
        }

    } catch (error) {
        console.log(error);
        Swal.fire("Oops!", "Ocurrió un error en el sistema.", "error");
    }
}

/*=============================
EDITAR USUARIO
=============================*/
function fntEditUsuario(idpersona) {
    fetch(`${base_url}/Usuarios/getUsuario/${idpersona}`)
        .then(res => res.json())
        .then(objData => {
            if (!objData.status) {
                Swal.fire("Error", objData.msg, "error");
                return;
            }

            const u = objData.data;

            // Campos principales
            document.getElementById("idUsuario").value = u.idpersona;
            document.getElementById("txtIdentificacion").value = u.identificacion;
            document.getElementById("txtNombre").value = u.nombres;
            document.getElementById("txtApellido").value = u.apellidos;
            document.getElementById("txtTelefono").value = u.telefono;
            document.getElementById("txtEmail").value = u.email_user;
            document.getElementById("listRolid").value = u.idrol;
            document.getElementById("listStatus").value = u.status == 1 ? 1 : 2;

            // Foto
            const imgPreview = document.getElementById("img");
            imgPreview.src = u.url_portada || base_url + "/Assets/images/uploads/portada_perfil.png";
            document.getElementById("foto_actual").value = u.img_user || "portada_perfil.png";
            document.getElementById("foto_remove").value = 0;

            const delPhotoBtn = document.querySelector('.delPhoto');
            if (u.img_user && u.img_user !== 'portada_perfil.png') {
                delPhotoBtn.classList.remove('notBlock');
            } else {
                delPhotoBtn.classList.add('notBlock');
            }

            // Contraseña vacía
            document.getElementById("txtPassword").value = "";

            // Modal
            document.getElementById("titleModal").textContent = "Actualizar Usuario";
            document.getElementById("btnText").textContent = "Actualizar";
            document.getElementById("btnActionForm").classList.replace("btn-primary", "btn-info");

            $("#modalFormUsuario").modal("show");
        })
        .catch(error => {
            console.log(error);
            Swal.fire("Error", "No se pudo obtener la información del usuario.", "error");
        });
}

function fntViewUsuario(idpersona) {
    fetch(`${base_url}/Usuarios/getUsuario/${idpersona}`)
        .then(res => res.json())
        .then(objData => {
            if (objData.status) {
                const user = objData.data;

                // Foto
                const foto = document.getElementById("celFoto");
                foto.src = user.url_portada;

                // Borde y glow según estado
                if (user.status == 1) { // Activo
                    foto.style.border = "3px solid #28a745"; // verde
                    foto.style.boxShadow = "0 0 15px 3px rgba(40, 167, 69, 0.7)"; // glow verde
                } else { // Inactivo
                    foto.style.border = "3px solid #dc3545"; // rojo
                    foto.style.boxShadow = "0 0 15px 3px rgba(220, 53, 69, 0.7)"; // glow rojo
                }

                // Datos
                document.getElementById("celIdentificacion").textContent = user.identificacion;
                document.getElementById("celNombre").textContent = user.nombres;
                document.getElementById("celApellido").textContent = user.apellidos;
                document.getElementById("celTelefono").textContent = user.telefono;
                document.getElementById("celEmail").textContent = user.email_user;

                // Tipo Usuario con color dinámico
                const tipoUsuarioBadge = document.getElementById("celTipoUsuario");
                tipoUsuarioBadge.textContent = user.nombrerol;
                tipoUsuarioBadge.className = 'badge px-2 py-1'; // reset
                switch (user.nombrerol.toLowerCase()) {
                    case 'administrador':
                        tipoUsuarioBadge.classList.add('badge-danger'); break;
                    case 'tecnico':
                        tipoUsuarioBadge.classList.add('badge-success'); break;
                    default:
                        tipoUsuarioBadge.classList.add('badge-info');
                }

                // Estado con badge
                const estadoBadge = document.getElementById("celEstado");
                estadoBadge.innerHTML = user.status == 1
                    ? '<span class="badge badge-success px-3 py-1">Activo</span>'
                    : '<span class="badge badge-danger px-3 py-1">Inactivo</span>';

                // Fecha de registro
                document.getElementById("celFechaRegistro").textContent = user.fechaRegistro;

                $("#modalViewUsuario").modal("show");
            } else {
                Swal.fire("Error", objData.msg, "error");
            }
        });
}

/*=============================
 BOTÓN RESET FOTO
=============================*/
document.getElementById('resetFotoBtn')?.addEventListener('click', function () {
    const fotoInput = document.getElementById('foto');
    const imgPreview = document.getElementById('img');

    // Marcar para eliminar
    document.getElementById('foto_remove').value = 1;

    // Reset a portada por defecto
    imgPreview.src = base_url + '/Assets/images/portada_perfil.png';
    fotoInput.value = '';
});

function fntDelUsuario(idpersona) {
    Swal.fire({
        title: 'Está seguro de eliminar el Usuario?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Si, borrar!'
    }).then(result => {
        if (result.isConfirmed) {
            fetch(`${base_url}/Usuarios/delUsuario/`, {
                method: 'POST',
                body: "idUsuario=" + idpersona,
                headers: { "Content-type": "application/x-www-form-urlencoded" }
            })
                .then(res => res.json())
                .then(data => {
                    if (data.status) {
                        Swal.fire("", data.msg, "success");
                        tableUsuarios.ajax.reload(null, false);
                    } else {
                        Swal.fire("Atención!", data.msg, "error");
                    }
                });
        }
    });
}

/*=============================
 PERFIL USUARIO
=============================*/
function validarPerfil(e) {
    e.preventDefault();
    const perfil = {
        strIdentificacion: document.getElementById("txtIdentificacion").value,
        strNombre: document.getElementById("txtNombre").value,
        strApellido: document.getElementById("txtApellido").value,
        intTelefono: document.getElementById("txtTelefono").value
    };

    const strPassword = document.getElementById("txtPassword")?.value;
    const strPasswordConfirm = document.getElementById("txtPasswordConfirm")?.value;

    if (validar(perfil)) {
        Swal.fire("", "Todos los campos son obligatorios!", "info");
        return false;
    }

    if ((strPassword || strPasswordConfirm) && strPassword !== strPasswordConfirm) {
        Swal.fire("Atención!", "Las contraseñas no son iguales", "info");
        return false;
    }

    actualizarPerfil();
}

const actualizarPerfil = async () => {
    const formData = new FormData(formPerfil);
    try {
        const res = await fetch(base_url + "/Usuarios/putPerfil", { method: 'POST', body: formData });
        const data = await res.json();
        if (data.status) {
            $("#modalFormPerfil").modal("hide");
            Swal.fire("", data.msg, "success").then(() => location.reload());
        } else {
            Swal.fire("", data.msg, "error");
        }
    } catch (error) {
        console.log(error);
    }
}

/*=============================
 DATOS FISCALES
=============================*/
function validarFiscal(e) {
    e.preventDefault();
    const fiscal = {
        strNit: document.getElementById("txtNit").value,
        strNombreFiscal: document.getElementById("txtNombreFiscal").value,
        strtxtDirFiscal: document.getElementById("txtDirFiscal").value
    };

    if (validar(fiscal)) {
        Swal.fire("", "Todos los campos son obligatorios!", "info");
        return false;
    }

    actualizarFiscal();
}

const actualizarFiscal = async () => {
    const formData = new FormData(formDatosFiscal);
    try {
        const res = await fetch(base_url + "/Usuarios/putDFical", { method: 'POST', body: formData });
        const data = await res.json();
        if (data.status) {
            Swal.fire("", data.msg, "success").then(() => location.reload());
        }
    } catch (error) {
        console.log(error);
    }
}

/*=============================
 FOTO DE PERFIL: SUBIR, PREVISUALIZAR Y ELIMINAR
=============================*/

const previsualizarFoto = () => {
    const fotoInput = document.getElementById("foto");
    if (!fotoInput) return;

    fotoInput.onchange = function () {
        const file = this.files[0];
        const imgPreview = document.getElementById('img');
        const delPhotoBtn = document.querySelector('.delPhoto');

        if (!file) return;

        // Validación de tipo y tamaño
        const maxSize = 2 * 1024 * 1024; // 2MB
        if (!['image/jpeg', 'image/jpg', 'image/png'].includes(file.type) || file.size > maxSize) {
            document.getElementById('form_alert').innerHTML = '<p class="errorArchivo">Archivo inválido o demasiado grande</p>';
            removePhoto();
            return;
        }

        // Previsualización
        imgPreview.src = URL.createObjectURL(file);
        delPhotoBtn.classList.remove("notBlock");

        // ⚡ Marcar que la foto anterior se debe eliminar
        if (document.getElementById("foto_actual").value !== 'portada_perfil.png') {
            document.getElementById("foto_remove").value = 1;
        } else {
            document.getElementById("foto_remove").value = 0;
        }
    }
}

const removePhoto = () => {
    const imgPreview = document.getElementById('img'); // preview en modal
    const fotoInput = document.getElementById('foto'); // input file
    const delPhotoBtn = document.querySelector('.delPhoto');

    // Preview por defecto
    imgPreview.src = base_url + "/Assets/images/uploads/portada_perfil.png";
    // Limpiar input file
    if (fotoInput) fotoInput.value = "";
    // Ocultar botón eliminar
    if (delPhotoBtn) delPhotoBtn.classList.add("notBlock");

    // ⚡ Marcar para backend
    document.getElementById("foto_remove").value = 1;
    document.getElementById("foto_actual").value = "portada_perfil.png";
};

// Botón de reset adicional si lo tienes
const resetFotoBtn = document.getElementById('resetFotoBtn');
if (resetFotoBtn) resetFotoBtn.addEventListener('click', removePhoto);

// También el botón con clase .delPhoto
const delPhotoBtn = document.querySelector('.delPhoto');
if (delPhotoBtn) delPhotoBtn.addEventListener('click', removePhoto);

const borrarFoto = () => {
    const delPhotoBtn = document.querySelector(".delPhoto");
    if (delPhotoBtn) delPhotoBtn.onclick = removePhoto;
}

// ✅ Inicializar al cargar el DOM
document.addEventListener("DOMContentLoaded", () => {
    previsualizarFoto();
    borrarFoto();
});


const verificarPhoto = e => {
    e.preventDefault();
    if (!document.getElementById("foto_actual").value) {
        Swal.fire("Mensaje de advertencia!!", "Debe seleccionar una imagen de perfil", "warning");
        return false;
    }
    updatePerfilPhoto();
}

const updatePerfilPhoto = async () => {
    const formData = new FormData(formCambiarPhotoPefil);
    try {
        const res = await fetch(base_url + "/Usuarios/setImagen", { method: 'POST', body: formData });
        const data = await res.json();
        if (data.status) Swal.fire("Mensaje de confirmación!!", data.msg, "success");
    } catch (error) {
        console.log(error);
    }
}
