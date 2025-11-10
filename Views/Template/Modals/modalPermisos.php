<!-- Modal Permisos Moderno -->
<div class="modal fade modalPermisos" tabindex="-1" role="dialog" aria-labelledby="modalPermisosLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title text-white" id="modalPermisosLabel">Permisos Roles de Usuarios</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="formPermisos" name="formPermisos">
                    <input type="hidden" id="idrol" name="idrol" value="<?= $data['idrol']; ?>" required>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="bg-info text-white">
                                <tr>
                                    <th>#</th>
                                    <th>Módulo</th>
                                    <th class="text-center">Ver</th>
                                    <th class="text-center">Crear</th>
                                    <th class="text-center">Actualizar</th>
                                    <th class="text-center">Eliminar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $modulos = $data['modulos'];
                                foreach ($modulos as $i => $modulo):
                                    $permisos = $modulo['permisos'];
                                    $rCheck = $permisos['r'] == 1 ? "checked" : "";
                                    $wCheck = $permisos['w'] == 1 ? "checked" : "";
                                    $uCheck = $permisos['u'] == 1 ? "checked" : "";
                                    $dCheck = $permisos['d'] == 1 ? "checked" : "";
                                ?>
                                <tr>
                                    <td>
                                        <?= $no; ?>
                                        <input type="hidden" name="modulos[<?= $i; ?>][idmodulo]" value="<?= $modulo['idmodulo']; ?>" required>
                                    </td>
                                    <td><?= $modulo['titulo']; ?></td>
                                    <?php foreach (['r' => $rCheck, 'w' => $wCheck, 'u' => $uCheck, 'd' => $dCheck] as $key => $check): ?>
                                    <td class="text-center">
                                        <div class="toggle-flip">
                                            <label>
                                                <input type="checkbox" name="modulos[<?= $i; ?>][<?= $key; ?>]" <?= $check ?>>
                                                <span class="flip-indecator" data-toggle-on="ON" data-toggle-off="OFF"></span>
                                            </label>
                                        </div>
                                    </td>
                                    <?php endforeach; ?>
                                </tr>
                                <?php $no++; endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-3">
                        <button type="submit" class="btn btn-success" style="width: 140px;">
                            <i class="fa fa-check-circle"></i> Guardar
                        </button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal" style="width: 140px;">
                            <i class="fas fa-sign-out-alt"></i> Salir
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>