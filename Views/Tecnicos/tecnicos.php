<?php
headerAdmin($data);
getModal('modalTecnicos', $data); // Modal de Crear/Editar
getModal('modalViewTecnico', $data); // Nuevo Modal de Vista
?>

<div id="contentAjax"></div>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="card shadow-lg border-0">
                <div class="card-body text-center bg-gradient-primary text-white rounded">
                    <h1 class="m-0 font-weight-bold">
                        <i class="fas fa-users-cog mr-2"></i> <?= htmlspecialchars($data['page_title']) ?>
                    </h1>
                    <p class="mb-0 small">Gestión del personal técnico y asignación de tecnología (HFC, GPON, ADSL, DTH)</p>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm rounded-lg">
                        <div class="card-header d-flex justify-content-between align-items-center bg-white border-bottom-0">
                            <h3 class="card-title font-weight-bold text-primary">
                                <i class="fas fa-tools mr-2"></i> Listado de Técnicos
                            </h3>
                            <?php if ($_SESSION['permisosMod']['w']) { ?>
                                <button class="btn btn-success btn-lg shadow-sm" type="button" onclick="openModal();">
                                    <i class="fas fa-plus-circle mr-1"></i> Nuevo Técnico
                                </button>
                            <?php } ?>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="tableTecnicos" class="table table-borderless table-hover w-100">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre</th>
                                            <th>Cédula</th>
                                            <th>Teléfono</th>
                                            <th>Tecnología</th>
                                            <th>Status</th>
                                            <th>Opciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="card-footer text-right bg-white border-top-0">
                            <small class="text-muted">Módulo de Mantenimiento de Técnicos</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php
// Incluye el footer (con la inclusión del functions_tecnicos.js)
footerAdmin($data);
?>