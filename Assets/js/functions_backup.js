document.addEventListener("DOMContentLoaded", function() {
    const btnBackup = document.getElementById("btnBackup");
    const result = document.getElementById("backupResult");
    const list = document.getElementById("backupList");
    const loading = document.getElementById("loadingMessage");

    async function cargarBackups() {
        if (!list || !loading) return;
        loading.style.display = "block";

        try {
            const res = await fetch(`${base_url}/Backup/listar`, {
                method: "GET",
                credentials: "include",
                headers: { "Accept": "application/json" }
            });

            const text = await res.text();
            let data;

            try {
                data = JSON.parse(text);
            } catch {
                console.warn("Respuesta no JSON (posible login):", text.slice(0,100));
                list.innerHTML = `<tr><td colspan="4" class="text-center text-danger">Sesión expirada. Por favor inicia sesión.</td></tr>`;
                return;
            }

            loading.style.display = "none";
            list.innerHTML = "";

            if (data.error) {
                list.innerHTML = `<tr><td colspan="4" class="text-center text-danger">${data.error}</td></tr>`;
                return;
            }

            if (!Array.isArray(data) || data.length === 0) {
                list.innerHTML = `<tr><td colspan="4" class="text-center text-muted">No hay respaldos registrados aún.</td></tr>`;
                return;
            }

            data.forEach(file => {
                list.innerHTML += `
                    <tr>
                        <td>${file.name}</td>
                        <td>${file.date}</td>
                        <td>${file.size}</td>
                        <td>
                            <a href="${file.url}" class="btn btn-primary btn-sm" download>
                                <i class="fas fa-download"></i>
                            </a>
                            <button class="btn btn-danger btn-sm" onclick="eliminarBackup('${file.name}')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>`;
            });

        } catch (err) {
            console.error("Error cargando backups:", err);
            loading.style.display = "none";
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudo cargar la lista de backups.'
            });
        }
    }

    window.eliminarBackup = async (nombre) => {
        const { isConfirmed } = await Swal.fire({
            title: `Eliminar respaldo: ${nombre}?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        });

        if (!isConfirmed) return;

        try {
            const res = await fetch(`${base_url}/Backup/eliminar/${nombre}`, { credentials: "include" });
            const data = await res.json();
            Swal.fire({
                icon: data.status ? 'success' : 'error',
                title: data.status ? '¡Eliminado!' : 'Error',
                text: data.msg
            });
            cargarBackups();
        } catch (err) {
            console.error("Error eliminando backup:", err);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudo eliminar el respaldo.'
            });
        }
    };

    if (btnBackup) {
        btnBackup.addEventListener("click", async () => {
            btnBackup.disabled = true;
            btnBackup.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generando...';
            try {
                const res = await fetch(`${base_url}/Backup/generar`, { credentials: "include" });
                const data = await res.json();
                Swal.fire({
                    icon: data.status ? 'success' : 'error',
                    title: data.status ? '¡Respaldo generado!' : 'Error',
                    text: data.msg
                });
                if (data.status) {
                    result.innerHTML = `<a href="${data.file}" class="btn btn-primary mt-3" download>Descargar respaldo</a>`;
                    cargarBackups();
                }
            } catch (err) {
                console.error("Error generando backup:", err);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo generar el respaldo.'
                });
            } finally {
                btnBackup.disabled = false;
                btnBackup.innerHTML = '<i class="fas fa-download mr-1"></i> Generar Respaldo';
            }
        });
    }

    cargarBackups();
});