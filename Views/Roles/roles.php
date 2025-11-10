<?php
headerAdmin($data);
getModal('modalRoles', $data);
?>
<div id="contentAjax"></div>

<div class="content-wrapper">
    <!-- Content Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="card shadow-lg border-0">
                <div class="card-body text-center bg-gradient-primary text-white rounded">
                    <h1 class="m-0 font-weight-bold">
                        <i class="fas fa-layer-group mr-2"></i> <?= htmlspecialchars($data['page_title']) ?>
                    </h1>
                    <p class="mb-0 small">Gestión avanzada de roles y permisos de usuarios</p>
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
                                <i class="fas fa-cogs mr-2"></i>Roles de Usuario
                            </h3>
                            <?php if ($_SESSION['permisosMod']['w']) { ?>
                                <button class="btn btn-success btn-lg shadow-sm" type="button" onclick="openModal();">
                                    <i class="fas fa-plus-circle mr-1"></i> Nuevo Rol
                                </button>
                            <?php } ?>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="tableRoles" class="table table-borderless table-hover w-100">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Rol</th>
                                            <th>Descripción</th>
                                            <th>Status</th>
                                            <th>Opciones</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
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