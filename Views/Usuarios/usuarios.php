<?php
headerAdmin($data);
getModal('modalUsuarios', $data);
?>
<div id="contentAjax"></div>

<div class="content-wrapper">
    <!-- Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="card shadow-lg border-0">
                <div class="card-body text-center bg-gradient-primary text-white rounded">
                    <h1 class="m-0 font-weight-bold">
                        <i class="fas fa-users mr-2"></i> <?= htmlspecialchars($data['page_title']) ?>
                    </h1>
                    <p class="mb-0 small">Gestión avanzada de usuarios y sus permisos</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm rounded-lg">
                        <div class="card-header d-flex justify-content-between align-items-center bg-white border-bottom-0">
                            <h3 class="card-title font-weight-bold text-primary">
                                <i class="fas fa-user-cog mr-2"></i> Lista de Usuarios
                            </h3>
                            <?php if ($_SESSION['permisosMod']['w']) { ?>
                                <button id="btnNuevoUsuario" class="btn btn-success btn-lg shadow-sm" type="button">
                                    <i class="fas fa-user-plus mr-1"></i> Nuevo Usuario
                                </button>
                            <?php } ?>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="tableUsuarios" class="table table-borderless table-hover w-100">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Foto</th>
                                            <th>Nombres</th>
                                            <th>Apellidos</th>
                                            <th>Email</th>
                                            <th>Teléfono</th>
                                            <th>Rol</th>
                                            <th>Status</th>
                                            <th>Opciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Datos cargados vía AJAX -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="card-footer text-right bg-white border-top-0">
                            <small class="text-muted">Última actualización: <?= date('d/m/Y H:i') ?></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php footerAdmin($data); ?>