<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $data['page_title'] ?></title>

  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?= media(); ?>/js/plugins/fontawesome-free/css/all.min.css">
  <!-- AdminLTE -->
  <link rel="stylesheet" href="<?= media(); ?>/css/adminlte.min.css">
  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="<?= media(); ?>/js/plugins/sweetalert2/sweetalert2.min.css">
</head>
<body class="hold-transition lockscreen">

<div class="lockscreen-wrapper text-center">
  <!-- Logo / Nombre -->
  <div class="lockscreen-logo mb-2">
    <a href="#"><b><?= htmlspecialchars($_SESSION['userData']['nombres']) ?></b></a>
  </div>

  <!-- Nombre del usuario -->
  <div class="lockscreen-name mb-3"><?= htmlspecialchars($_SESSION['userData']['email_user']) ?></div>

  <!-- START LOCK SCREEN ITEM -->
  <div class="lockscreen-item mx-auto" style="max-width: 360px;">
    <!-- Imagen del usuario -->
    <div class="lockscreen-image">
      <img src="<?= media(); ?>/images/uploads/<?= $_SESSION['userData']['img_user'] ?: 'user2-160x160.jpg'; ?>" alt="User Image">
    </div>

    <!-- Formulario de contraseña -->
    <form class="lockscreen-credentials" id="formUnlock">
      <div class="input-group">
        <input type="password" class="form-control" placeholder="Contraseña" name="txtPassword" required>
        <div class="input-group-append">
          <button type="submit" id="btnUnlock" class="btn btn-light">
            <i class="fas fa-arrow-right text-muted"></i>
          </button>
        </div>
      </div>
    </form>
  </div>
  <!-- /.lockscreen-item -->

  <div class="help-block mt-3">
    Ingresa tu contraseña para continuar la sesión.
  </div>

  <div class="text-center mt-2">
    <a href="<?= base_url(); ?>/logout" class="text-muted">
      <i class="fas fa-sign-out-alt mr-1"></i> Iniciar sesión con otro usuario
    </a>
  </div>

  <div class="lockscreen-footer text-center text-muted mt-3">
    &copy; <?= date('Y') ?> <b>Secury Tech Services</b> — Todos los derechos reservados.
  </div>
</div>

<!-- Variables para JS -->
<script>
  const base_url = "<?= base_url(); ?>";
  window.userName = "<?= $_SESSION['userData']['nombres']; ?>";
  window.userImage = "<?= media(); ?>/images/uploads/<?= $_SESSION['userData']['img_user'] ?: 'user2-160x160.jpg'; ?>";
</script>

<!-- Scripts -->
<script src="<?= media(); ?>/js/plugins/jquery/jquery.min.js"></script>
<script src="<?= media(); ?>/js/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= media(); ?>/js/plugins/sweetalert2/sweetalert2.min.js"></script>
<script src="<?= media(); ?>/js/functions_lockscreen.js"></script>

</body>
</html>
