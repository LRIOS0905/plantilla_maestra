<div class="modal fade" id="modalLicenciaSistema" tabindex="-1" role="dialog" aria-labelledby="titleModalLicenciaSistema" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg border-0 rounded-lg">
            <form id="formLicenciaSistema">
                
                <div class="modal-header bg-primary bg-gradient text-white border-bottom-0 rounded-top-lg">
                    <h4 class="modal-title fw-bold" id="titleModalLicenciaSistema">
                        <i class="fas fa-key me-2"></i> Crear Licencia del Sistema
                    </h4>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body pb-4">
                    <input type="hidden" id="idLicenciaSistema" name="idLicenciaSistema">
                    
                    <div id="infoRenovacionCard" class="alert alert-info border-left-3 border-info mb-4 py-2" style="display: none;">
                        <i class="fas fa-history me-2"></i> Estás **renovando** la licencia actual. La fecha anterior se anulará.
                    </div>

                    <div class="form-group">
                        <label for="txtNombreSistema"><i class="fas fa-tag me-1 text-muted"></i> Nombre del Sistema <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="txtNombreSistema" name="nombre" placeholder="Ej: Software ERP Pro" required>
                    </div>

                    <div class="form-group">
                        <label for="txtDescripcionSistema"><i class="fas fa-comment-dots me-1 text-muted"></i> Descripción</label>
                        <textarea class="form-control" id="txtDescripcionSistema" name="descripcion" rows="2" placeholder="Licencia principal del sistema operativo."></textarea>
                    </div>

                    <div class="form-group">
                        <label for="fechaExpiracionSistema" class="fw-bold"><i class="fas fa-calendar-alt me-1 text-primary"></i> Fecha de Expiración <span class="text-danger">*</span></label>
                        <input type="date" class="form-control form-control-lg" id="fechaExpiracionSistema" name="fecha_expiracion" required>
                        <small class="form-text text-muted">Selecciona la nueva fecha de vencimiento.</small>
                    </div>

                     <div class="form-group mt-4">
                        <label for="txtIdLicenciaOculto"><i class="fas fa-lock me-1 text-muted"></i> ID de Licencia (Referencia)</label>
                        <input type="text" class="form-control" id="txtIdLicenciaOculto" name="id_referencia" placeholder="LIC-XXXX-XXXX" readonly>
                        <small class="form-text text-muted">Este ID es de referencia y no se puede modificar.</small>
                    </div>
                </div>

                <div class="modal-footer justify-content-between border-top-0">
                    <button type="button" class="btn btn-default rounded-pill px-4" data-dismiss="modal">
                        <i class="fas fa-times-circle me-1"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-gradient-warning btn-lg rounded-pill px-5 fw-bold" id="btnTextLicenciaSistema">
                        <i class="fas fa-sync-alt me-2"></i> ACTUALIZAR
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>