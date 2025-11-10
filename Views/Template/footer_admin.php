<footer class="main-footer">
  <div class="float-right d-none d-sm-block">
    <b>Version</b> 3.2.0-rc
  </div>
  <strong>&copy; <?= date('Y'); ?> <a href="https://adminlte.io">AdminLTE.io</a>.</strong> All rights reserved.
</footer>

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark"></aside>
<!-- /.control-sidebar -->

</div> <!-- ./wrapper -->

<!-- Variables globales -->
<script>
  const base_url = "<?= base_url(); ?>";
  const media_url = "<?= media(); ?>";
  const sessionUserId = <?= $_SESSION['idUser'] ?? 0 ?>;
</script>

<!-- Core JS -->
<script src="<?= media(); ?>/js/plugins/jquery/jquery.min.js"></script>
<script src="<?= media(); ?>/js/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= media(); ?>/js/plugins/fontawesome-free/js/all.min.js"></script>
<script src="<?= media(); ?>/js/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?= media(); ?>/js/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= media(); ?>/js/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?= media(); ?>/js/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="<?= media(); ?>/js/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?= media(); ?>/js/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="<?= media(); ?>/js/plugins/jszip/jszip.min.js"></script>
<script src="<?= media(); ?>/js/plugins/pdfmake/pdfmake.min.js"></script>
<script src="<?= media(); ?>/js/plugins/pdfmake/vfs_fonts.js"></script>
<script src="<?= media(); ?>/js/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="<?= media(); ?>/js/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="<?= media(); ?>/js/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<script src="<?= media(); ?>/js/plugins/select2/js/select2.full.min.js"></script>
<script src="<?= media(); ?>/js/plugins/sweetalert2/sweetalert2.min.js"></script>
<script src="<?= media(); ?>/js/plugins/bootstrap-switch/js/bootstrap-switch.min.js"></script>
<script src="<?= media(); ?>/js/plugins/chart.js/Chart.min.js"></script>
<script src="<?= media(); ?>/js/adminlte.min.js"></script>
<script src="<?= media(); ?>/js/main.js"></script>

<!-- Funciones globales -->
<script src="<?= media(); ?>/js/functions_admin.js"></script>

<!-- Funciones específicas del módulo -->
<?php if (!empty($data['page_functions_js'])): ?>
  <script src="<?= media(); ?>/js/<?= $data['page_functions_js']; ?>"></script>
<?php endif; ?>

<script>
document.addEventListener("DOMContentLoaded", () => {

  // Inicializar Select2
  function initSelect2() {
    $('.select2').select2();
    $('.select2bs4').select2({ theme: 'bootstrap4' });
  }

  // Inicializar Bootstrap Switch
  function initBootstrapSwitch() {
    $("input[data-bootstrap-switch]").each(function() {
      $(this).bootstrapSwitch('state', $(this).prop('checked'));
    });
  }

  // Ejecutar inicialización global
  initSelect2();
  initBootstrapSwitch();

  // Función para inicializar plugins dinámicos cuando se agregan elementos nuevos
  window.initPluginsDinamicos = () => {
    initSelect2();
    initBootstrapSwitch();
  }

});
</script>