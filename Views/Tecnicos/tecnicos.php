<?php
headerAdmin($data);
getModal('modalTecnicos', $data); // Modal de Crear/Editar
getModal('modalViewTecnico', $data); // Nuevo Modal de Vista
?>

<div id="contentAjax"></div>

<div class="content-wrapper">

    <section class="content-header pt-3 pb-0">
        <div class="container-fluid">
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-body text-center bg-gradient-primary text-white rounded">
                    <h1 class="m-0 font-weight-bold">
                        <i class="fas fa-tools mr-2"></i> <?= htmlspecialchars($data['page_title']) ?>
                    </h1>
                    <p class="mb-0 small">Gestión y control del personal técnico de campo</p>
                </div>
            </div>
        </div>
    </section>

    <section class="content pt-0">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow rounded-lg">

                        <div class="card-header d-flex justify-content-between align-items-center bg-light border-bottom-0">

                            <h3 class="card-title font-weight-bold text-info">
                                <i class="fas fa-users-cog mr-2"></i> Listado de Técnicos
                            </h3>

                            <button class="btn btn-info btn-lg shadow-sm" type="button" onclick="openModal();">
                                <i class="fas fa-plus-circle mr-1"></i> Nuevo Técnico
                            </button>
                        </div>

                        <div class="card-body p-4">
                            <div class="table-responsive">
                                <table id="tableTecnicos" class="table table-borderless table-hover w-100">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre</th>
                                            <th>Cédula</th>
                                            <th>Teléfono</th>
                                            <th>Tecnología</th>
                                            <th>Estado</th>
                                            <th>Opciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="card-footer text-right bg-light border-top-0">
                            <small class="text-muted">Última actualización: <?= date('d/m/Y H:i') ?></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div id="modalContainer"></div>

</div>

<?php
// Incluye el footer (con la inclusión del functions_tecnicos.js)
footerAdmin($data);
?>