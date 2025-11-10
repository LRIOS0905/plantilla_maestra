<!-- Modal Registro de Rol -->
<!-- Modal Roles Premium (Solo HTML + CSS) -->
<div class="modal fade" id="modalFormRol" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title" id="titleModal">
                    <i class="fas fa-cubes"></i> <span id="modalTitleText">Nuevo Rol</span>
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form id="formRol" name="formRol" autocomplete="off">
                    <input type="hidden" id="idRol" name="idRol" value="">

                    <div class="form-group">
                        <label for="txtNombre">Nombre del Rol <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="txtNombre" name="txtNombre" placeholder="Ej: Administrador" required>
                        <small class="form-text text-muted">Nombre visible para los usuarios.</small>
                    </div>

                    <div class="form-group">
                        <label for="txtDescripcion">Descripción <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="txtDescripcion" name="txtDescripcion" rows="3" placeholder="Escribe una breve descripción" required></textarea>
                        <small class="form-text text-muted">Explica brevemente la función de este rol.</small>
                    </div>

                    <div class="form-group">
                        <label for="listStatus">Estado</label>
                        <select class="form-control" id="listStatus" name="listStatus" required>
                            <option value="1" selected>Activo</option>
                            <option value="2">Inactivo</option>
                        </select>
                    </div>

                    <div id="mensaje" class="text-danger small mb-2"></div>

                    <div class="d-flex justify-content-between">
                        <button id="btnActionForm" type="submit" class="btn btn-gradient-primary shadow-sm">
                            <i class="fa fa-check-circle"></i> <span id="btnText">Guardar</span>
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow-sm" data-dismiss="modal">
                            <i class="fa fa-times-circle"></i> Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
