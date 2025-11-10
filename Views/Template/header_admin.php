<?php
// Iniciar sesión solo si no hay sesión activa
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 28800, // 8 horas
        'path' => '/',
        'domain' => '',       // mismo dominio
        'secure' => false,    // true si usas HTTPS
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
    session_regenerate_id(true);
}

// Detectar si la petición es AJAX/Fetch
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

// Verificar login
if (empty($_SESSION['login'])) {
    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'Sesión expirada. Por favor, inicia sesión de nuevo.']);
    } else {
        header('Location: ' . base_url() . '/login');
    }
    exit;
}

// Datos de usuario y configuración
$userData = $_SESSION['userData'] ?? [];
$config = $data['config'] ?? ['logo' => 'AdminLTELogo.png', 'favicon' => 'favicon.png'];

// Bloqueo de pantalla
if (isset($_SESSION['locked']) && $_SESSION['locked'] === true) {
    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'Pantalla bloqueada.']);
    } else {
        header('location: ' . base_url() . '/lockscreen');
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?= $data['page_tag'] ?? 'Sistema'; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Secury Tech">
    <meta name="theme-color" content="#009688">
    <link rel="shortcut icon" href="<?= media(); ?>/images/uploads/<?= $config['favicon']; ?>">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= media(); ?>/js/plugins/fontawesome-free/css/all.min.css">

    <!-- Plugins CSS -->
    <link rel="stylesheet" href="<?= media(); ?>/js/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
    <link rel="stylesheet" href="<?= media(); ?>/js/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="<?= media(); ?>/js/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
    <link rel="stylesheet" href="<?= media(); ?>/js/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?= media(); ?>/js/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="<?= media(); ?>/js/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
    <link rel="stylesheet" href="<?= media(); ?>/js/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="<?= media(); ?>/css/adminlte.min.css">
    <link rel="stylesheet" href="<?= media(); ?>/css/style.css">
</head>

<body class="hold-transition sidebar-mini layout-fixed sidebar-closed sidebar-collapse text-sm layout-navbar-fixed layout-footer-fixed">

    <div class="wrapper">
        <input type="hidden" id="idUsuario" value="<?= $_SESSION['idUser']; ?>">
        <!-- Preloader -->
        <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__shake" src="<?= media(); ?>/images/logo.png" alt="Logo" height="60" width="60">
        </div>

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-dark">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
                </li>
            </ul>

            <ul class="navbar-nav ml-auto">
                <!-- User Dropdown -->
                <li class="nav-item dropdown">
                    <?php
                    $userImg = !empty($userData['img_user'])
                        ? media() . '/images/uploads/' . $userData['img_user'] . '?v=' . time()
                        : media() . '/images/user2-160x160.jpg';
                    ?>
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarUserDropdown"
                        role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <img src="<?= $userImg ?>" class="img-circle elevation-2 mr-2" alt="User Image" style="width:35px;height:35px;object-fit:cover;">
                        <span><?= $userData['nombres'] ?? 'Usuario'; ?></span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right shadow-lg" aria-labelledby="navbarUserDropdown">
                        <a href="<?= base_url(); ?>/usuarios/perfil" class="dropdown-item">
                            <i class="fas fa-user-cog mr-2"></i> Perfil
                        </a>
                        <a href="<?= base_url(); ?>/configuracion" class="dropdown-item">
                            <i class="fas fa-cogs mr-2"></i> Configuración
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="<?= base_url(); ?>/logout" class="dropdown-item text-danger">
                            <i class="fas fa-sign-out-alt mr-2"></i> Salir
                        </a>
                    </div>
                </li>
            </ul>
        </nav>

        <script src="<?= media(); ?>/js/functions_lockscreen.js"></script>
        <!-- Sidebar -->
        <?php require_once("nav_admin.php"); ?>