<div class="modal fade" id="modalFormTecnico" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header header-primary">
                <h5 class="modal-title" id="titleModal">Nuevo Técnico</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form id="formTecnico" name="formTecnico" class="needs-validation" novalidate>
                    <input type="hidden" id="idTecnico" name="idTecnico" value="">
                    <input type="hidden" id="foto_actual_perfil" name="foto_actual_perfil" value="">
                    <input type="hidden" id="foto_remove_perfil" name="foto_remove_perfil" value="0">
                    <input type="hidden" id="foto_actual_cedula" name="foto_actual_cedula" value="">
                    <input type="hidden" id="foto_remove_cedula" name="foto_remove_cedula" value="0">

                    <p class="text-primary">Todos los campos con (*) son obligatorios.</p>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="txtNombre">Nombre Completo *</label>
                            <input type="text" class="form-control" id="txtNombre" name="txtNombre" placeholder="Nombre y Apellido del Técnico" required>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="txtCedula">Cédula (Identificación) *</label>
                            <input type="text" class="form-control" id="txtCedula" name="txtCedula" placeholder="Ej: 001-010190-0000A" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="foto_perfil">Foto del Técnico (Perfil)</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="foto_perfil" name="foto_perfil" accept=".jpg, .jpeg, .png">
                                <label class="custom-file-label" for="foto_perfil" data-browse="Elegir">Subir Imagen...</label>
                            </div>
                            <div class="preview-img mt-2" id="previewPerfil">
                            </div>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="foto_cedula">Imagen de la Cédula (Frente)</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="foto_cedula" name="foto_cedula" accept=".jpg, .jpeg, .png">
                                <label class="custom-file-label" for="foto_cedula" data-browse="Elegir">Subir Imagen...</label>
                            </div>
                            <div class="preview-img mt-2" id="previewCedula">
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="txtTelefono">Teléfono</label>
                            <input type="text" class="form-control" id="txtTelefono" name="txtTelefono" placeholder="Ej: 8888-8888">
                        </div>

                        <div class="form-group col-md-4">
                            <label for="listTecnologia">Tecnología *</label>
                            <select class="form-control" id="listTecnologia" name="listTecnologia" required>
                                <option value="" selected disabled>Seleccione</option>
                                <option value="HFC">HFC</option>
                                <option value="GPON">GPON</option>
                                <option value="ADSL">ADSL</option>
                                <option value="DTH">DTH</option>
                                <option value="MULTIPLE">Múltiple</option>
                            </select>
                        </div>

                        <div class="form-group col-md-4">
                            <label for="listStatus">Estado *</label>
                            <select class="form-control" id="listStatus" name="listStatus" required>
                                <option value="1">Activo</option>
                                <option value="2">Inactivo</option>
                            </select>
                        </div>
                    </div>

                    <div class="tile-footer">
                        <button id="btnActionForm" class="btn btn-primary" type="submit">
                            <i class="fa fa-fw fa-lg fa-check-circle"></i><span id="btnText">Guardar</span>
                        </button>&nbsp;&nbsp;&nbsp;
                        <button class="btn btn-secondary" type="button" data-dismiss="modal">
                            <i class="fa fa-fw fa-lg fa-times-circle"></i>Cerrar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalViewTecnico" tabindex="-1" role="dialog" aria-labelledby="titleModalView" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content shadow-lg rounded-lg">

            <div class="modal-header headerView bg-gradient-info text-white">
                <h5 class="modal-title font-weight-bold" id="titleModalView">
                    <i class="fas fa-tools mr-2"></i> Perfil del Técnico
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body p-4">
                <div class="row">

                    <div class="col-md-4 text-center border-right">

                        <div class="card shadow-lg mb-4">
                            <div class="card-body p-4">
                                <img src="" id="viewImgPerfil" alt="Foto de Perfil" class="rounded-circle mb-3 border border-dark p-1" style="width: 150px; height: 150px; object-fit: cover;">

                                <h4 class="mt-2 font-weight-bold" id="celNombreCompleto"></h4>

                                <p class="mb-3">
                                    <span id="celEstado" class="badge px-3 py-1 font-weight-bold text-uppercase"></span>
                                </p>
                            </div>
                        </div>

                        <div class="card shadow-sm">
                            <div class="card-header bg-gradient-light font-weight-bold text-info">
                                <i class="fas fa-signal mr-1"></i> Indicadores Operativos
                            </div>
                            <div class="card-body">

                                <div class="mb-3 p-2 border rounded" id="techContainer">
                                    <i id="celIconoTecnologia" class="fas fa-hard-hat fa-3x mb-2"></i>
                                    <p class="small text-muted mb-1">Tecnología Principal:</p>
                                    <h5 class="font-weight-bold"><span id="celTecnologia"></span></h5>
                                </div>

                                <hr class="my-2">

                                <p class="mb-1 small text-muted">Última Asignación:</p>
                                <p class="font-weight-bold text-success">#20240058 (Completada)</p>

                                <p class="mb-1 small text-muted mt-3">Vehículo Asignado:</p>
                                <p class="font-weight-bold text-primary">Placa ABC-123 / Furgón</p>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-8">

                        <h5 class="mb-3 text-info"><i class="fas fa-id-card-alt mr-1"></i> Información de Identidad</h5>
                        <div class="card shadow-sm mb-4">
                            <ul class="list-group list-group-flush small">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong class="text-muted"><i class="fas fa-hashtag mr-2"></i> ID Técnico:</strong>
                                    <span id="celIdTecnico" class="font-weight-bold"></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong class="text-muted"><i class="fas fa-id-badge mr-2"></i> Cédula:</strong>
                                    <span id="celCedula" class="font-weight-bold"></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong class="text-muted"><i class="fas fa-phone mr-2"></i> Teléfono:</strong>
                                    <span id="celTelefono" class="font-weight-bold"></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong class="text-muted"><i class="fas fa-calendar-alt mr-2"></i> Fecha de Registro:</strong>
                                    <span id="celFechaRegistro" class="font-weight-bold"></span>
                                </li>
                            </ul>
                        </div>


                        <h5 class="mb-3 text-info"><i class="fas fa-file-alt mr-1"></i> Documentación Digital</h5>
                        <div class="row">
                            <div class="col-12">
                                <ul class="nav nav-tabs" id="imageTabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="doc-perfil-tab" data-toggle="tab" href="#tabDocPerfil" role="tab" aria-controls="tabDocPerfil" aria-selected="true">
                                            <i class="fas fa-camera mr-1"></i> Foto de Perfil
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="doc-cedula-tab" data-toggle="tab" href="#tabDocCedula" role="tab" aria-controls="tabDocCedula" aria-selected="false">
                                            <i class="fas fa-address-card mr-1"></i> Cédula
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content border border-top-0 p-3 bg-light rounded-bottom text-center">
                                    <div class="tab-pane fade show active" id="tabDocPerfil" role="tabpanel" aria-labelledby="doc-perfil-tab">
                                        <img src="" id="viewImgPerfil" alt="Foto de Perfil" class="img-fluid rounded shadow" style="max-height: 350px; border: 1px solid #ccc;">
                                    </div>
                                    <div class="tab-pane fade" id="tabDocCedula" role="tabpanel" aria-labelledby="doc-cedula-tab">
                                        <img src="" id="viewImgCedula" alt="Foto de Cédula" class="img-fluid rounded shadow" style="max-height: 350px; border: 1px solid #ccc;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-danger mr-auto" onclick="fntPdfTecnico(this)" id="btnPdfTecnico" disabled>
                    <i class="fas fa-file-pdf mr-1"></i> Descargar Reporte PDF
                </button>

                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Cerrar
                </button>
            </div>

        </div>
    </div>
</div>