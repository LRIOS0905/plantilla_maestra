<?php headerAdmin($data); ?>

<div class="content-wrapper">
    <!-- Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="card shadow-lg border-0">
                <div class="card-body text-center bg-gradient-primary text-white rounded">
                    <h1 class="m-0 font-weight-bold">
                        <i class="fas fa-cogs mr-2"></i> <?= htmlspecialchars($data['page_title']) ?>
                    </h1>
                    <p class="mb-0 small">Gestión avanzada de configuración del sistema</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card shadow-sm rounded-lg">
                <div class="card-header d-flex justify-content-between align-items-center bg-white border-bottom-0">
                    <h3 class="card-title font-weight-bold text-primary">
                        <i class="fas fa-tools mr-2"></i> Configuración General
                    </h3>
                </div>
                <div class="card-body">
                    <form id="formConfiguracion" method="post" action="<?= base_url(); ?>/configuracion/setConfiguracion" enctype="multipart/form-data">
                        <input type="hidden" name="logo_actual" value="<?= htmlspecialchars($data['config']['logo']); ?>">
                        <input type="hidden" name="favicon_actual" value="<?= htmlspecialchars($data['config']['favicon']); ?>">

                        <!-- Datos Generales -->
                        <div class="row mb-4">
                            <div class="col-md-6 col-12 mb-3">
                                <label for="nombre">Nombre del Sistema</label>
                                <input type="text" class="form-control form-control-lg" id="nombre" name="nombre" 
                                    value="<?= htmlspecialchars($data['config']['nombre']); ?>" 
                                    placeholder="Ej: Mi Sistema" required>
                                <small class="text-muted">Nombre visible en la aplicación</small>
                            </div>
                            <div class="col-md-6 col-12 mb-3">
                                <label for="correo">Correo</label>
                                <input type="email" class="form-control form-control-lg" id="correo" name="correo" 
                                    value="<?= htmlspecialchars($data['config']['correo']); ?>" 
                                    placeholder="Ej: contacto@midominio.com" required>
                                <small class="text-muted">Correo de contacto principal</small>
                            </div>
                            <div class="col-md-6 col-12 mb-3">
                                <label for="telefono">Teléfono</label>
                                <input type="text" class="form-control form-control-lg" id="telefono" name="telefono" 
                                    value="<?= htmlspecialchars($data['config']['telefono']); ?>" 
                                    placeholder="Ej: +504 1234-5678">
                                <small class="text-muted">Número de contacto</small>
                            </div>
                            <div class="col-md-6 col-12 mb-3">
                                <label for="direccion">Dirección</label>
                                <textarea class="form-control form-control-lg" id="direccion" name="direccion" placeholder="Dirección física"><?= htmlspecialchars($data['config']['direccion']); ?></textarea>
                                <small class="text-muted">Dirección de la empresa o institución</small>
                            </div>
                        </div>

                        <!-- Logo y Favicon -->
                        <div class="row">
                            <!-- Card Logo -->
                            <div class="col-md-6 col-12 mb-3">
                                <div class="card shadow-sm border-0">
                                    <div class="card-header bg-info text-white">
                                        <h5 class="card-title mb-0"><i class="fas fa-image"></i> Logo Actual</h5>
                                    </div>
                                    <div class="card-body text-center">
                                        <img id="previewLogo" 
                                            src="<?= !empty($data['config']['logo']) ? media() . '/images/uploads/' . htmlspecialchars($data['config']['logo']) : media() . '/images/default-logo.png'; ?>"
                                            alt="Logo actual" class="img-fluid rounded shadow-sm img-preview" style="max-height:120px; cursor:pointer;">
                                        <div class="custom-file my-2">
                                            <input type="file" class="custom-file-input" id="logo" name="logo" accept="image/*">
                                            <label class="custom-file-label" for="logo">Seleccionar nuevo logo</label>
                                        </div>
                                        <button type="button" id="resetLogo" class="btn btn-outline-warning btn-sm">
                                            <i class="fas fa-undo"></i> Restablecer logo
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Favicon -->
                            <div class="col-md-6 col-12 mb-3">
                                <div class="card shadow-sm border-0">
                                    <div class="card-header bg-success text-white">
                                        <h5 class="card-title mb-0"><i class="fas fa-image"></i> Favicon Actual</h5>
                                    </div>
                                    <div class="card-body text-center">
                                        <img id="previewFavicon" 
                                            src="<?= !empty($data['config']['favicon']) ? media() . '/images/uploads/' . htmlspecialchars($data['config']['favicon']) : media() . '/images/default-favicon.ico'; ?>"
                                            alt="Favicon actual" class="img-fluid rounded shadow-sm img-preview" style="max-height:64px; cursor:pointer;">
                                        <div class="custom-file my-2">
                                            <input type="file" class="custom-file-input" id="favicon" name="favicon" accept="image/x-icon,image/png">
                                            <label class="custom-file-label" for="favicon">Seleccionar nuevo favicon</label>
                                        </div>
                                        <button type="button" id="resetFavicon" class="btn btn-outline-warning btn-sm">
                                            <i class="fas fa-undo"></i> Restablecer favicon
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de acción -->
                        <div class="form-group mt-3 text-end">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-save"></i> Guardar Cambios
                            </button>
                            <button type="reset" class="btn btn-secondary btn-lg">
                                <i class="fas fa-undo"></i> Restablecer campos
                            </button>
                        </div>
                    </form>
                </div>

                <div class="card-footer text-right bg-white border-top-0">
                    <small class="text-muted">Última actualización: <?= date('d/m/Y H:i') ?></small>
                </div>
            </div>
        </div>
    </section>
</div>

<?php footerAdmin($data); ?>

<!-- Modal para preview de imágenes -->
<div class="modal fade" id="modalPreview" tabindex="-1" role="dialog" aria-labelledby="modalPreviewLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img id="imgPreviewModal" src="" class="img-fluid rounded" alt="Preview">
            </div>
        </div>
    </div>
</div>