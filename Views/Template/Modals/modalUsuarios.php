<!-- Modal: Formulario de Usuario -->
<div class="modal fade" id="modalFormUsuario" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded shadow-sm">

            <!-- Header -->
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title" id="titleModal">
                    <i class="fas fa-user-plus mr-2"></i> Nuevo Usuario
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Body -->
            <div class="modal-body">
                <form id="formUsuario" name="formUsuario" class="form-horizontal" enctype="multipart/form-data">
                    <input type="hidden" id="idUsuario" name="idUsuario" value="">
                    <input type="hidden" name="foto_remove" id="foto_remove" value="0">
                    <p class="text-primary mb-3"><i class="fas fa-info-circle mr-1"></i> Todos los campos son obligatorios.</p>

                    <div class="row" id="accordionUsuario">

                        <!-- Columna izquierda -->
                        <div class="col-12 col-md-7">

                            <!-- Datos Personales -->
                            <div class="card card-outline card-primary mb-3">
                                <div class="card-header py-2 d-md-none" data-toggle="collapse" data-target="#collapseDatos" aria-expanded="true">
                                    <h6 class="mb-0">
                                        <i class="fas fa-id-card mr-1"></i> Datos Personales
                                        <i class="fas fa-chevron-down float-right"></i>
                                    </h6>
                                </div>
                                <div id="collapseDatos" class="collapse show d-md-block" data-parent="#accordionUsuario">
                                    <div class="card-body p-3">
                                        <div class="form-group mb-2">
                                            <label for="txtIdentificacion">Identificación</label>
                                            <div class="input-group input-group-sm">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fa fa-id-card"></i></span>
                                                </div>
                                                <input type="text" class="form-control valid" id="txtIdentificacion" name="txtIdentificacion" placeholder="Ingrese su identificación">
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-group col-md-6 mb-2">
                                                <label for="txtNombre">Nombres</label>
                                                <div class="input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fa fa-user"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control valid" id="txtNombre" name="txtNombre" placeholder="Ingrese sus nombres">
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6 mb-2">
                                                <label for="txtApellido">Apellidos</label>
                                                <div class="input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fa fa-user"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control valid" id="txtApellido" name="txtApellido" placeholder="Ingrese sus apellidos">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group mb-2">
                                            <label for="txtTelefono">Teléfono</label>
                                            <div class="input-group input-group-sm">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fa fa-phone"></i></span>
                                                </div>
                                                <input type="text" class="form-control valid" id="txtTelefono" name="txtTelefono" placeholder="Ingrese su teléfono">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Acceso y Rol -->
                            <div class="card card-outline card-secondary mb-3">
                                <div class="card-header py-2 d-md-none" data-toggle="collapse" data-target="#collapseAcceso" aria-expanded="false">
                                    <h6 class="mb-0">
                                        <i class="fas fa-lock mr-1"></i> Acceso y Rol
                                        <i class="fas fa-chevron-down float-right"></i>
                                    </h6>
                                </div>
                                <div id="collapseAcceso" class="collapse d-md-block" data-parent="#accordionUsuario">
                                    <div class="card-body p-3">
                                        <div class="form-row">
                                            <div class="form-group col-md-6 mb-2">
                                                <label for="txtEmail">Email</label>
                                                <div class="input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                                                    </div>
                                                    <input type="email" class="form-control valid" id="txtEmail" name="txtEmail" placeholder="usuario@ejemplo.com">
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6 mb-2">
                                                <label for="listRolid">Tipo de Usuario</label>
                                                <div class="input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fa fa-users"></i></span>
                                                    </div>
                                                    <select class="form-control valid" name="listRolid" id="listRolid"></select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-group col-md-6 mb-2">
                                                <label for="listStatus">Estado</label>
                                                <div class="input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fa fa-toggle-on"></i></span>
                                                    </div>
                                                    <select class="form-control valid" name="listStatus" id="listStatus">
                                                        <option value="1">Activo</option>
                                                        <option value="2">Inactivo</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6 mb-2">
                                                <label for="txtPassword">Contraseña</label>
                                                <div class="input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fa fa-lock"></i></span>
                                                    </div>
                                                    <input type="password" class="form-control" id="txtPassword" name="txtPassword" placeholder="Ingrese su contraseña">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Columna derecha -->
                        <div class="col-12 col-md-5">
                            <div class="card card-outline card-info">
                                <div class="card-header py-2 d-md-none" data-toggle="collapse" data-target="#collapseFoto" aria-expanded="false">
                                    <h6 class="mb-0 text-center">
                                        <i class="fas fa-camera mr-1"></i> Foto de Perfil
                                        <i class="fas fa-chevron-down float-right"></i>
                                    </h6>
                                </div>
                                <div id="collapseFoto" class="collapse d-md-block" data-parent="#accordionUsuario">
                                    <div class="card-body text-center">

                                        <div class="prevPhoto mb-3 mx-auto" style="width: 100%; height: 250px; max-width: 300px;">
                                            <img id="img" src="Assets/images/uploads/portada_perfil.png" alt="Previsualización" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                                        </div>

                                        <input type="file" class="form-control form-control-sm mb-2" id="foto" name="foto" accept="image/*">
                                        <div id="form_alert" class="text-danger mb-2"></div>

                                        <button type="button" class="btn btn-danger btn-sm delPhoto">
                                            <i class="fas fa-times"></i>
                                        </button>

                                        <input type="hidden" id="foto_actual" name="foto_actual" value="">
                                        <input type="hidden" id="foto_remove" name="foto_remove" value="0">
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Footer -->
                    <div class="text-center mt-3">
                        <button id="btnActionForm" class="btn btn-primary btn-sm px-4" type="submit">
                            <i class="fa fa-check-circle"></i> <span id="btnText">Guardar</span>
                        </button>
                        <button class="btn btn-danger btn-sm px-4" type="button" data-dismiss="modal">
                            <i class="fa fa-times-circle"></i> Cerrar
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<!-- Modal: Detalles de Usuario -->
<div class="modal fade" id="modalViewUsuario" tabindex="-1" role="dialog" aria-labelledby="titleModal" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg rounded-lg">

            <!-- Header -->
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title font-weight-bold" id="titleModal">
                    <i class="fas fa-id-card-alt mr-2"></i> Perfil del Usuario
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Body -->
            <div class="modal-body">
                <div class="row align-items-center">

                    <!-- Foto a la izquierda -->
                    <div class="col-md-4 text-center mb-3">
                        <img id="celFoto" src="Assets/images/uploads/portada_perfil.png" 
                             alt="Foto de Usuario" 
                             class="img-fluid rounded-circle border shadow-sm" 
                             style="width: 150px; height: 150px; object-fit: cover;">
                    </div>

                    <!-- Datos a la derecha -->
                    <div class="col-md-8">
                        <div class="row">

                            <!-- Identificación -->
                            <div class="col-6 mb-2">
                                <div class="card shadow-sm p-2">
                                    <small class="text-muted"><i class="fas fa-id-badge mr-1"></i> Identificación</small>
                                    <p class="mb-0 font-weight-bold" id="celIdentificacion"></p>
                                </div>
                            </div>

                            <!-- Nombre -->
                            <div class="col-6 mb-2">
                                <div class="card shadow-sm p-2">
                                    <small class="text-muted"><i class="fas fa-user mr-1"></i> Nombre</small>
                                    <p class="mb-0 font-weight-bold" id="celNombre"></p>
                                </div>
                            </div>

                            <!-- Apellido -->
                            <div class="col-6 mb-2">
                                <div class="card shadow-sm p-2">
                                    <small class="text-muted"><i class="fas fa-user mr-1"></i> Apellido</small>
                                    <p class="mb-0 font-weight-bold" id="celApellido"></p>
                                </div>
                            </div>

                            <!-- Teléfono -->
                            <div class="col-6 mb-2">
                                <div class="card shadow-sm p-2">
                                    <small class="text-muted"><i class="fas fa-phone mr-1"></i> Teléfono</small>
                                    <p class="mb-0 font-weight-bold" id="celTelefono"></p>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-12 mb-2">
                                <div class="card shadow-sm p-2">
                                    <small class="text-muted"><i class="fas fa-envelope mr-1"></i> Email</small>
                                    <p class="mb-0 font-weight-bold" id="celEmail"></p>
                                </div>
                            </div>

                            <!-- Tipo Usuario -->
                            <div class="col-6 mb-2">
                                <div class="card shadow-sm p-2">
                                    <small class="text-muted"><i class="fas fa-users mr-1"></i> Tipo Usuario</small>
                                    <p class="mb-0"><span id="celTipoUsuario" class="badge badge-info px-2 py-1"></span></p>
                                </div>
                            </div>

                            <!-- Estado -->
                            <div class="col-6 mb-2">
                                <div class="card shadow-sm p-2">
                                    <small class="text-muted"><i class="fas fa-toggle-on mr-1"></i> Estado</small>
                                    <p class="mb-0"><span id="celEstado" class="badge px-3 py-1"></span></p>
                                </div>
                            </div>

                            <!-- Fecha Registro -->
                            <div class="col-12 mb-2">
                                <div class="card shadow-sm p-2">
                                    <small class="text-muted"><i class="fas fa-calendar-alt mr-1"></i> Fecha de Registro</small>
                                    <p class="mb-0 font-weight-bold" id="celFechaRegistro"></p>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

            <!-- Footer -->
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Cerrar
                </button>
            </div>

        </div>
    </div>
</div>