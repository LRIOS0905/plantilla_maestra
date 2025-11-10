document.addEventListener('DOMContentLoaded', function() {
    const MAX_SIZE = 2 * 1024 * 1024; // 2MB

    // -------------------------------
    // Función para manejar previews
    // -------------------------------
    function previewImage(inputId, previewId, defaultImg) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);
        if(!input || !preview) return;

        input.addEventListener("change", function(){
            const [file] = input.files;
            if(file){
                // Validar tipo
                const validTypes = inputId === 'logo' 
                    ? ['image/png','image/jpeg','image/jpg'] 
                    : ['image/png','image/x-icon','image/vnd.microsoft.icon'];

                if(!validTypes.includes(file.type)){
                    Swal.fire('Error', 'Tipo de archivo no válido.', 'error');
                    input.value = '';
                    return;
                }

                // Validar tamaño
                if(file.size > MAX_SIZE){
                    Swal.fire('Error', 'El archivo supera 2MB.', 'error');
                    input.value = '';
                    return;
                }

                // Actualizar preview
                preview.src = URL.createObjectURL(file);

                // Actualizar favicon si corresponde
                if(inputId === 'favicon'){
                    const faviconTag = document.querySelector("link[rel='icon']");
                    if(faviconTag) faviconTag.href = preview.src;
                }

                // Mostrar nombre del archivo en el input
                const label = input.nextElementSibling;
                if(label) label.textContent = file.name;
            }
        });

        // Modal para ver imagen
        preview.addEventListener('click', function() {
            const modalImg = document.getElementById('imgPreviewModal');
            modalImg.src = preview.src;
            $('#modalPreview').modal('show');
        });

        // Resetear imagen
        const resetBtn = document.getElementById(`reset${inputId.charAt(0).toUpperCase() + inputId.slice(1)}`);
        if(resetBtn){
            resetBtn.addEventListener('click', function(){
                preview.src = defaultImg;
                input.value = '';

                // Limpiar hidden para que backend use default
                const hiddenInput = document.querySelector(`input[name="${inputId}_actual"]`);
                if(hiddenInput) hiddenInput.value = "";

                // Restaurar nombre del input file
                const label = input.nextElementSibling;
                if(label) label.textContent = inputId === 'logo' ? 'Seleccionar nuevo logo' : 'Seleccionar nuevo favicon';

                // Actualizar favicon si corresponde
                if(inputId === 'favicon'){
                    const faviconTag = document.querySelector("link[rel='icon']");
                    if(faviconTag) faviconTag.href = defaultImg;
                }

                // Actualizar logo en navbar
                if(inputId === 'logo'){
                    const navLogo = document.querySelector(".nav-logo-img");
                    if(navLogo) navLogo.src = defaultImg;
                }
            });
        }
    }

    // Inicializar previews
    previewImage("logo", "previewLogo", base_url + '/Assets/images/default-logo.png');
    previewImage("favicon", "previewFavicon", base_url + '/Assets/images/default-favicon.ico');

    // -------------------------------
    // Enviar formulario con AJAX
    // -------------------------------
    const form = document.getElementById('formConfiguracion');
    if(form){
        form.addEventListener('submit', function(e){
            e.preventDefault();
            const formData = new FormData(this);

            fetch(base_url + "/configuracion/setConfiguracion", {
                method: "POST",
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if(data.status){
                    Swal.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: data.msg,
                        timer: 2000,
                        showConfirmButton: false
                    });

                    // Actualizar logo/fav en preview y navbar
                    const logoPath = data.logo 
                        ? base_url + '/Assets/images/uploads/' + data.logo
                        : base_url + '/Assets/images/default-logo.png';
                    const faviconPath = data.favicon 
                        ? base_url + '/Assets/images/uploads/' + data.favicon
                        : base_url + '/Assets/images/default-favicon.ico';

                    document.getElementById('previewLogo').src = logoPath;
                    document.getElementById('previewFavicon').src = faviconPath;

                    // Actualizar favicon en la pestaña
                    const faviconTag = document.querySelector("link[rel='icon']");
                    if(faviconTag) faviconTag.href = faviconPath;

                    // Actualizar logo en navbar
                    const navLogo = document.querySelector(".nav-logo-img");
                    if(navLogo) navLogo.src = logoPath;

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.msg
                    });
                }
            })
            .catch(err => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Ocurrió un problema, intenta nuevamente.'
                });
                console.error(err);
            });
        });
    }
});