<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Secury Tech">
    <meta name="theme-color" content="#009688">
    <link rel="shortcut icon" href="<?= media(); ?>/images/favicon.png">
    <title><?= $data['page_tag'] ?></title>

    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= media(); ?>/js/plugins/fontawesome-free/css/all.min.css">
    <!-- iCheck -->
    <link rel="stylesheet" href="<?= media(); ?>/js/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="<?= media(); ?>/js/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="<?= media(); ?>/css/adminlte.min.css">
    <link rel="stylesheet" href="<?= media(); ?>/css/style.css">
</head>

<body class="hold-transition login-page" style="
    background: linear-gradient(135deg, #004d7a, #008793, #00bf72);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
">

    <div class="login-box" style="width: 380px;">
        <div class="card shadow-lg border-0 rounded-lg animate__animated animate__fadeIn">
            <div class="card-header text-center bg-primary text-white rounded-top">
                <h3 class="m-0">
                    <i class="fas fa-shield-alt mr-2"></i>
                    <strong>Secury</strong>Tech
                </h3>
            </div>

            <div class="card-body">

                <!-- FORMULARIO LOGIN -->
                <!-- FORMULARIO DE LOGIN -->
                <form id="formLogin" name="formLogin" onsubmit="return false;">
                    <h3 class="login-head text-center mb-4">
                        <i class="fas fa-user-circle fa-2x text-primary mb-2"></i><br>
                        <strong>Iniciar Sesión</strong>
                    </h3>

                    <!-- Correo -->
                    <div class="input-group mb-3">
                        <input id="txtEmail" name="txtEmail" type="email" class="form-control" placeholder="Correo electrónico" required>
                        <div class="input-group-append">
                            <div class="input-group-text bg-primary text-white">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Contraseña -->
                    <div class="input-group mb-3">
                        <input id="txtPassword" name="txtPassword" type="password" class="form-control" placeholder="Contraseña" required>
                        <div class="input-group-append">
                            <div class="input-group-text bg-primary text-white">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Recordarme -->
                    <div class="form-group d-flex justify-content-between align-items-center mb-3">
                        <div class="icheck-primary">
                            <input type="checkbox" id="rememberMe">
                            <label for="rememberMe"> Recuérdame </label>
                        </div>
                        <a href="#" data-toggle="flip" class="text-primary text-sm">
                            ¿Olvidaste tu contraseña?
                        </a>
                    </div>

                    <!-- Botón -->
                    <div class="text-center mb-3">
                        <button type="submit" class="btn btn-primary btn-block shadow-sm">
                            <i class="fas fa-sign-in-alt mr-2"></i> Ingresar
                        </button>
                    </div>

                    <div id="alertLogin" class="text-center"></div>
                </form>

                <!-- FORMULARIO RECUPERAR CONTRASEÑA -->
                <form id="formResetPass" name="formResetPass" class="forget-form" style="display:none;">
                    <div class="text-center mb-3">
                        <h4 class="text-dark font-weight-bold">Recuperar Contraseña</h4>
                        <p class="text-muted small">Ingresa tu correo y te enviaremos un enlace de recuperación</p>
                    </div>

                    <div class="form-group mb-3">
                        <input id="txtEmailReset" name="txtEmailReset" class="form-control" type="email" placeholder="Correo electrónico" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block mb-3">
                        <i class="fa fa-unlock-alt mr-2"></i> Recuperar
                    </button>

                    <div class="text-center">
                        <a href="#" data-toggle="flip" class="small text-primary">
                            <i class="fas fa-angle-left"></i> Volver a Iniciar Sesión
                        </a>
                    </div>
                </form>

            </div>

            <div class="card-footer text-center text-muted small bg-light rounded-bottom">
                © <?= date('Y') ?> SecuryTech — Todos los derechos reservados
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="<?= media(); ?>/js/plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap -->
    <script src="<?= media(); ?>/js/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE -->
    <script src="<?= media(); ?>/js/adminlte.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="<?= media(); ?>/js/plugins/sweetalert2/sweetalert2.min.js"></script>
    <!-- JS principal -->
    <script src="<?= media(); ?>/js/<?= $data['page_functions_js']; ?>"></script>
    <script>
        const base_url = "<?= base_url(); ?>";

        // 🔁 Alternar entre login y recuperación
        document.querySelectorAll('[data-toggle="flip"]').forEach(el => {
            el.addEventListener('click', e => {
                e.preventDefault();
                document.getElementById('formLogin').style.display =
                    document.getElementById('formLogin').style.display === 'none' ? 'block' : 'none';
                document.getElementById('formResetPass').style.display =
                    document.getElementById('formResetPass').style.display === 'none' ? 'block' : 'none';
            });
        });
    </script>

</body>

</html>