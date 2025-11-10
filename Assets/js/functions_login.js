// ---------------- FLIPBOX CONTROL ----------------
document.querySelectorAll('.login-content [data-toggle="flip"]').forEach(el => {
    el.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation(); // Evita salto
        const loginBox = document.querySelector(".login-box");
        if (loginBox) {
            loginBox.classList.toggle("flipped");
            window.scrollTo({ top: 0, behavior: "smooth" });
        }
    });
});

// ---------------- CONSTANTES ----------------
const formLogin = document.getElementById('formLogin');
const formResetPass = document.getElementById('formResetPass');
const formCambiarPass = document.getElementById('formCambiarPass');
const MIN_PASSWORD_LENGTH = 8;
const validarEmail = email => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

// ---------------- FUNCIÓN INICIAL ----------------
document.addEventListener("DOMContentLoaded", () => {
    const rememberedEmail = localStorage.getItem("rememberedEmail");
    const inputEmail = document.querySelector("#txtEmail");
    const rememberMeCheckbox = document.querySelector("#rememberMe");

    if (rememberedEmail && inputEmail && rememberMeCheckbox) {
        inputEmail.value = rememberedEmail;
        rememberMeCheckbox.checked = true;
    }

    if (formLogin) formLogin.addEventListener("submit", e => { e.preventDefault(); e.stopPropagation(); validarUsuario(); });
    if (formResetPass) formResetPass.addEventListener("submit", e => { e.preventDefault(); e.stopPropagation(); resetPass(); });
    if (formCambiarPass) formCambiarPass.addEventListener("submit", e => { e.preventDefault(); e.stopPropagation(); validarNuevaPass(); });
});

// ---------------- UTILS: BOTÓN LOADER ----------------
function activarLoader(btn, texto = "Procesando...") {
    if (!btn) return;
    btn.dataset.originalHTML = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> ${texto}`;
}
function desactivarLoader(btn) {
    if (!btn) return;
    btn.disabled = false;
    btn.innerHTML = btn.dataset.originalHTML || btn.innerHTML;
}

// ---------------- LOGIN ----------------
async function validarUsuario() {
    const emailInput = document.querySelector("#txtEmail");
    const passwordInput = document.querySelector("#txtPassword");
    const rememberCheckbox = document.querySelector("#rememberMe");

    if (!emailInput || !passwordInput) return;

    const strEmail = emailInput.value.trim();
    const strPassword = passwordInput.value.trim();
    const rememberMe = rememberCheckbox?.checked ?? false;

    if (!strEmail || !strPassword)
        return Swal.fire('', 'Debe ingresar usuario y contraseña', 'warning');

    if (!validarEmail(strEmail))
        return Swal.fire('', 'Ingrese un correo válido', 'warning');

    rememberMe
        ? localStorage.setItem("rememberedEmail", strEmail)
        : localStorage.removeItem("rememberedEmail");

    const submitBtn = formLogin.querySelector('button[type="submit"]');
    activarLoader(submitBtn, "Ingresando...");

    try {
        const formData = new FormData(formLogin);
        const res = await fetch(base_url + "/Login/loginUsser", {
            method: "POST",
            body: formData
        });
        const data = await res.json();

        if (data.status) {
            Swal.fire({
                text: 'Acceso concedido, Bienvenido',
                icon: "success",
                confirmButtonText: "Ingresar"
            }).then(() => (window.location = base_url + "/dashboard"));
        } else {
            Swal.fire('', data.msg, 'error');
        }
    } catch (error) {
        Swal.fire("Error", "Ocurrió un error inesperado. Intenta nuevamente.", "error");
        console.error(error);
    } finally {
        desactivarLoader(submitBtn);
    }
}

// ---------------- RESET PASSWORD ----------------
function resetPass() {
    const emailResetInput = document.getElementById('txtEmailReset');
    if (!emailResetInput) return;

    const strEmail = emailResetInput.value.trim();
    if (!strEmail) return Swal.fire("Por favor", "Escribe tu correo electrónico.", "error");
    if (!validarEmail(strEmail)) return Swal.fire("Por favor", "Correo inválido.", "error");

    enviarSolicitud(emailResetInput.closest('form'));
}

async function enviarSolicitud(form) {
    if (!form) return;
    const submitBtn = form.querySelector('button[type="submit"]');
    activarLoader(submitBtn, "Enviando...");

    try {
        const formData = new FormData(form);
        const res = await fetch(base_url + "/Login/resetPass", { method: "POST", body: formData });
        const data = await res.json();

        if (data.status) {
            Swal.fire({
                title: 'Token generado',
                html: `<p>${data.msg}</p><p><a href="#" id="btnRecovery">Ir a la recuperación</a></p>`,
                icon: 'success',
                showCloseButton: true,
                showConfirmButton: false,
                timer: 8000,
                toast: true,
                position: 'top-end',
                didOpen: () => {
                    const btn = Swal.getPopup().querySelector('#btnRecovery');
                    if (btn) btn.addEventListener('click', () => window.location.href = data.recovery_url);
                }
            });
        } else {
            Swal.fire("Atención", data.msg, "error");
        }
    } catch (error) {
        Swal.fire("Error", "Ocurrió un error inesperado. Intenta nuevamente.", "error");
        console.error(error);
    } finally {
        desactivarLoader(submitBtn);
    }
}

// ---------------- CAMBIAR CONTRASEÑA ----------------
function validarNuevaPass() {
    if (!formCambiarPass) return;

    const passInput = document.getElementById("txtPassword");
    const confirmInput = document.getElementById("txtPasswordConfirm");
    if (!passInput || !confirmInput) return;

    const strPassword = passInput.value.trim();
    const strPasswordConfirm = confirmInput.value.trim();

    if (!strPassword || !strPasswordConfirm)
        return Swal.fire("Por favor", "Escribe la nueva contraseña.", "error");

    if (strPassword.length < MIN_PASSWORD_LENGTH)
        return Swal.fire("Atención", `La contraseña debe tener al menos ${MIN_PASSWORD_LENGTH} caracteres.`, "info");

    if (strPassword !== strPasswordConfirm)
        return Swal.fire("Atención", "Las contraseñas no son iguales.", "error");

    cambiarContraseña(formCambiarPass);
}

async function cambiarContraseña(form) {
    if (!form) return;
    const submitBtn = form.querySelector('button[type="submit"]');
    activarLoader(submitBtn, "Actualizando...");

    try {
        const formData = new FormData(form);
        const res = await fetch(base_url + "/Login/setPassword", { method: "POST", body: formData });
        const data = await res.json();

        if (data.status) {
            Swal.fire({
                text: data.msg,
                icon: "success",
                confirmButtonText: "Iniciar sesión"
            }).then(() => (window.location = base_url + "/login"));
        } else {
            Swal.fire("Atención", data.msg, "error");
        }
    } catch (error) {
        Swal.fire("Error", "Ocurrió un error inesperado. Intenta nuevamente.", "error");
        console.error(error);
    } finally {
        desactivarLoader(submitBtn);
    }
}