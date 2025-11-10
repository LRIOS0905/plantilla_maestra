<?php
headerAdmin($data);
getModal('modalPerfil', $data);
?>

<div class="content-wrapper">

    <!-- Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="card shadow-lg border-0">
                <div class="card-body text-center bg-gradient-primary text-white rounded">
                    <h1 class="m-0 font-weight-bold">
                        <i class="fas fa-user-circle mr-2"></i> <?= htmlspecialchars($data['page_title']) ?>
                    </h1>
                    <p class="mb-0 small">Gestión completa de perfil y datos fiscales</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">

                <!-- Avatar y datos principales -->
                <div class="col-lg-4 col-md-5 mb-3">
                    <div class="card shadow-sm rounded-lg text-center border-0">
                        <div class="card-body">
                            <div class="mb-3">
                                <img src="<?= base_url(); ?>/Assets/images/uploads/<?= !empty($_SESSION['userData']['img_user']) ? $_SESSION['userData']['img_user'] : 'portada_perfil.png'; ?>"
                                    alt="Avatar"
                                    class="img-fluid rounded-circle shadow"
                                    style="width:160px;height:160px;object-fit:cover;">
                            </div>
                            <h4 class="font-weight-bold"><?= $_SESSION['userData']['nombres'] . ' ' . $_SESSION['userData']['apellidos'] ?></h4>
                            <span class="badge badge-info px-3 py-1"><?= $_SESSION['userData']['nombrerol'] ?></span>
                            <div class="mt-3">
                                <button class="btn btn-primary btn-sm shadow-sm" onclick="openModalPerfil();">
                                    <i class="fas fa-pencil-alt mr-1"></i> Editar perfil
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabs de información -->
                <div class="col-lg-8 col-md-7">
                    <div class="card shadow-sm rounded-lg border-0">
                        <div class="card-header p-0 bg-white border-bottom-0">
                            <ul class="nav nav-pills nav-justified">
                                <li class="nav-item">
                                    <a class="nav-link active" href="#datosPersonales" data-toggle="tab">
                                        <i class="fas fa-id-card mr-1"></i> Datos Personales
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#dataFiscales" data-toggle="tab">
                                        <i class="fas fa-file-invoice-dollar mr-1"></i> Datos Fiscales
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <div class="tab-content">

                                <!-- Datos Personales -->
                                <div class="tab-pane active" id="datosPersonales">
                                    <div class="row mb-3">
                                        <div class="col-md-6 card p-2 shadow-sm mb-2">
                                            <i class="fas fa-id-badge text-primary mr-1"></i>
                                            <strong>Identificación:</strong> <?= $_SESSION['userData']['identificacion']; ?>
                                        </div>
                                        <div class="col-md-6 card p-2 shadow-sm mb-2">
                                            <i class="fas fa-phone-alt text-primary mr-1"></i>
                                            <strong>Teléfono:</strong> <?= $_SESSION['userData']['telefono']; ?>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-6 card p-2 shadow-sm mb-2">
                                            <i class="fas fa-envelope text-primary mr-1"></i>
                                            <strong>Email:</strong> <?= $_SESSION['userData']['email_user']; ?>
                                        </div>
                                        <div class="col-md-6 card p-2 shadow-sm mb-2">
                                            <i class="fas fa-user-tag text-primary mr-1"></i>
                                            <strong>Rol:</strong> <?= $_SESSION['userData']['nombrerol']; ?>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <button class="btn btn-primary btn-sm shadow-sm" onclick="openModalPerfil();">
                                            <i class="fas fa-pencil-alt mr-1"></i> Editar
                                        </button>
                                    </div>
                                </div>

                                <!-- Datos Fiscales -->
                                <div class="tab-pane" id="dataFiscales">
                                    <form id="formDatosFiscal">
                                        <div class="card shadow-sm p-3 mb-3">
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label class="font-weight-bold">Identificación Tributaria</label>
                                                    <input type="text" class="form-control" id="txtNit" name="txtNit" value="<?= $_SESSION['userData']['nit']; ?>">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="font-weight-bold">Nombre Fiscal</label>
                                                    <input type="text" class="form-control" id="txtNombreFiscal" name="txtNombreFiscal" value="<?= $_SESSION['userData']['nombrefiscal']; ?>">
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-12">
                                                    <label class="font-weight-bold">Dirección Fiscal</label>
                                                    <input type="text" class="form-control" id="txtDirFiscal" name="txtDirFiscal" value="<?= $_SESSION['userData']['direccionfiscal']; ?>">
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <button class="btn btn-success btn-sm shadow-sm">
                                                    <i class="fas fa-check-circle mr-1"></i> Guardar
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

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