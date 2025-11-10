// =======================
// VALIDACIONES DE INPUTS
// =======================
function controlTag(e) {
    const tecla = (document.all) ? e.keyCode : e.which;
    if ([0, 8, 9].includes(tecla)) return true;
    const patron = /[0-9\s]/;
    const n = String.fromCharCode(tecla);
    return patron.test(n);
}
function testText(txtString) { return /^[a-zA-ZÑñÁáÉéÍíÓóÚúÜü\s]+$/.test(txtString); }
function testEntero(intCant) { return /^([0-9])*$/.test(intCant); }
function fntEmailValidate(email) { return /^([a-zA-Z0-9_.+-])+@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})$/.test(email); }
function fntValidText() { document.querySelectorAll(".validText").forEach(el => el.addEventListener('keyup', function() { this.classList.toggle('is-invalid', !testText(this.value)); })); }
function fntValidNumber() { document.querySelectorAll(".validNumber").forEach(el => el.addEventListener('keyup', function() { this.classList.toggle('is-invalid', !testEntero(this.value)); })); }
function fntValidEmail() { document.querySelectorAll(".validEmail").forEach(el => el.addEventListener('keyup', function() { this.classList.toggle('is-invalid', !fntEmailValidate(this.value)); })); }

// =======================
// BLOQUEO POR INACTIVIDAD
// =======================
const tiempoInactividad = 5 * 60 * 1000; // 5 minutos
let temporizadorInactividad;

function reiniciarTemporizador() { 
    clearTimeout(temporizadorInactividad); 
    temporizadorInactividad = setTimeout(bloquearPantalla, tiempoInactividad); 
}
function bloquearPantalla() { window.location.href = `${base_url}/lockscreen`; }

["mousemove", "keydown", "click", "scroll", "touchstart"].forEach(evt => document.addEventListener(evt, reiniciarTemporizador));
reiniciarTemporizador();

// =======================
// VERIFICACION DE LICENCIA GLOBAL
// =======================
const intervaloLicencia = 60 * 1000; // 1 min

async function verificarLicenciaGlobal() {
    try {
        const res = await fetch(`${base_url}/Licencias/validarLicenciaSistema`, {
            method: "GET",
            credentials: "include",
            headers: { "Accept": "application/json" }
        });
        const data = await res.json();

        if (!data.status) {
            // Bloquear sistema si licencia vencida
            bloquearSistema(data.msg);
        } else if (data.diasRestantes <= 5 && data.diasRestantes > 0) {
            // Preaviso de vencimiento
            mostrarPreAviso(data.licencia, data.diasRestantes);
        }
    } catch (error) {
        console.error("Error al verificar licencia:", error);
    }
}

// =======================
// Overlay bloqueante
// =======================
function bloquearSistema(mensaje) {
    if (document.getElementById('overlayLicencia')) return; // evitar duplicados

    const overlay = document.createElement('div');
    overlay.id = 'overlayLicencia';
    overlay.style.cssText = `
        position: fixed; top:0; left:0; width:100%; height:100%;
        background: rgba(0,0,0,0.95); color:white; z-index:9999;
        display:flex; flex-direction:column; justify-content:center; align-items:center;
        font-size:1.2rem; text-align:center; padding:20px;
    `;

    overlay.innerHTML = `
        <div style="max-width:500px;">
            <i class="fas fa-exclamation-triangle" style="font-size:3rem; color:#ffcc00;"></i>
            <h2 style="margin-top:15px;">Licencia Vencida</h2>
            <p style="margin-top:10px;">${mensaje}</p>
            <button id="btnCerrarSesion" class="btn btn-warning" style="margin-top:20px; font-weight:bold;">
                Cerrar Sesión
            </button>
        </div>
    `;
    document.body.appendChild(overlay);

    document.getElementById('btnCerrarSesion').addEventListener('click', () => {
        window.location.href = `${base_url}/logout`; // 🔹 redirige a logout correctamente
    });
}

// =======================
// Preaviso de licencia
// =======================
function mostrarPreAviso(licencia, dias) {
    if (document.getElementById('preAvisoLicencia')) return;

    const aviso = document.createElement('div');
    aviso.id = 'preAvisoLicencia';
    aviso.style.cssText = `
        position: fixed; bottom:20px; right:20px;
        background:#ffcc00; color:#333; padding:15px 20px;
        border-radius:8px; font-size:0.95rem; z-index:99999;
        box-shadow:0 2px 8px rgba(0,0,0,0.2);
    `;
    aviso.innerHTML = `⚠️ La licencia "${licencia.nombre}" vence en ${dias} día(s) (${licencia.fecha_expiracion})`;
    document.body.appendChild(aviso);

    setTimeout(() => { if (document.body.contains(aviso)) aviso.remove(); }, 10000);
}

// =======================
// Inicializar al cargar
// =======================
document.addEventListener('DOMContentLoaded', () => {
    fntValidText();
    fntValidEmail();
    fntValidNumber();
    verificarLicenciaGlobal();
    setInterval(verificarLicenciaGlobal, intervaloLicencia);
});