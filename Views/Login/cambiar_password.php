<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $data['page_tag'] ?></title>
    <link rel="shortcut icon" href="<?= media(); ?>/images/favicon.ico">

    <!-- Google Font -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= media(); ?>/js/plugins/fontawesome-free/css/all.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <!-- SweetAlert2 -->
    <link rel="stylesheet"
        href="<?= media(); ?>/js/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="<?= media(); ?>/css/adminlte.min.css">
</head>

<body class="hold-transition login-page"
    style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); min-height:100vh;">

    <div class="login-box animate__animated animate__fadeInDown">
        <!-- Logo o título -->
        <div class="login-logo text-white">
            <b><i class="fas fa-shield-alt"></i> Secury</b>Tech
            <h6 class="text-light mt-2">Restablecer contraseña</h6>
        </div>

        <!-- Card principal -->
        <div class="card card-outline card-primary shadow-lg">
            <div class="card-body">
                <p class="login-box-msg text-muted mb-4">
                    Ingresa tu nueva contraseña para acceder nuevamente a tu cuenta.
                </p>

                <form id="formCambiarPass" method="post">
                    <input type="hidden" name="idUsuario" value="<?= $data['idpersona']; ?>">
                    <input type="hidden" name="txtEmail" value="<?= $data['email']; ?>">
                    <input type="hidden" name="txtToken" value="<?= $data['token']; ?>">

                    <!-- Campo nueva contraseña -->
                    <div class="input-group mb-3">
                        <input type="password" id="txtPassword" name="txtPassword" class="form-control"
                            placeholder="Nueva contraseña" required>
                        <div class="input-group-append">
                            <span class="input-group-text bg-primary text-white"><i class="fas fa-lock"></i></span>
                        </div>
                    </div>

                    <!-- Campo confirmar contraseña -->
                    <div class="input-group mb-4">
                        <input type="password" id="txtPasswordConfirm" name="txtPasswordConfirm" class="form-control"
                            placeholder="Confirmar contraseña" required>
                        <div class="input-group-append">
                            <span class="input-group-text bg-primary text-white"><i class="fas fa-check"></i></span>
                        </div>
                    </div>

                    <!-- Botón -->
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-key"></i> Cambiar Contraseña
                    </button>

                    <div class="text-center mt-3">
                        <a href="<?= base_url(); ?>/login" class="text-muted">
                            <i class="fas fa-angle-left"></i> Volver al inicio de sesión
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="lockscreen-footer text-center text-white-50 mt-2">
            <small>&copy; <?= date('Y'); ?> <b>SecuryTech</b>. Todos los derechos reservados.</small>
        </div>
    </div>

    <!-- JS -->
    <script src="<?= media(); ?>/js/plugins/jquery/jquery.min.js"></script>
    <script src="<?= media(); ?>/js/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= media(); ?>/js/adminlte.min.js"></script>
    <script src="<?= media(); ?>/js/plugins/sweetalert2/sweetalert2.min.js"></script>
    <script src="<?= media(); ?>/js/functions_login.js"></script>
    <script>
        const base_url = "<?= base_url(); ?>";
    </script>
</body>

</html>