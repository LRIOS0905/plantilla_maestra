<?php
headerAdmin($data);
?>
<div id="contentAjax"></div>

<div class="content-wrapper">
    <!-- Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="card shadow-lg border-0">
                <div class="card-body text-center bg-gradient-primary text-white rounded">
                    <h1 class="m-0 font-weight-bold">
                        <i class="fas fa-database mr-2"></i> <?= htmlspecialchars($data['page_title']) ?>
                    </h1>
                    <p class="mb-0 small">Genera y administra respaldos de la base de datos del sistema</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-sm rounded-lg">
                        <div class="card-header bg-white border-bottom-0 d-flex justify-content-between align-items-center">
                            <h3 class="card-title font-weight-bold text-primary">
                                <i class="fas fa-shield-alt mr-2"></i>Gestión de Respaldos
                            </h3>
                            <button id="btnBackup" class="btn btn-success btn-lg shadow-sm">
                                <i class="fas fa-download mr-1"></i> Generar Respaldo
                            </button>
                        </div>

                        <div class="card-body text-center">
                            <p class="lead text-muted mb-4">
                                Presiona el botón para crear un respaldo completo de la base de datos.
                            </p>

                            <div id="backupResult" class="mt-3"></div>

                            <hr>

                            <h5 class="text-secondary mb-3">
                                <i class="fas fa-folder-open mr-1"></i> Respaldos existentes
                            </h5>

                            <div id="loadingMessage" class="text-muted mb-3" style="display:none;">
                                <i class="fas fa-spinner fa-spin"></i> Cargando respaldos...
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped table-hover align-middle" id="tableBackups">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Archivo</th>
                                            <th>Fecha</th>
                                            <th>Tamaño</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="backupList">
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">
                                                <i class="fas fa-info-circle mr-1"></i> No hay respaldos registrados aún.
                                            </td>
                                        </tr>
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