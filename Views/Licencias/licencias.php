<?php
headerAdmin($data);

// ---------------------------------------------------
// VARIABLES DE TU CÓDIGO ACTUAL (Mantenidas)
$licenciaSistema = $data['licenciaSistema'] ?? [];
$esAdmin = $_SESSION['userData']['idpersona'] === 1;

$existeLicencia = !empty($licenciaSistema);
$estadoActivo = $existeLicencia && strtotime($licenciaSistema['fecha_expiracion']) >= strtotime(date('Y-m-d'));
$diasVencidos = $existeLicencia && !$estadoActivo ? floor((strtotime(date('Y-m-d')) - strtotime($licenciaSistema['fecha_expiracion'])) / (60*60*24)) : 0;
$diasRestantes = $existeLicencia && $estadoActivo ? floor((strtotime($licenciaSistema['fecha_expiracion']) - strtotime(date('Y-m-d'))) / (60*60*24)) : 0;

// Definición de colores y textos principales
if ($existeLicencia) {
    if ($estadoActivo && $diasRestantes > 30) {
        $statusClass = 'bg-success';
        $statusText = 'ACTIVA';
        $mainIcon = 'fas fa-check-circle';
        $detailText = 'DÍAS RESTANTES';
        $detailValue = $diasRestantes;
        $headerIconColor = 'text-success';
        $actionButtonClass = 'btn-outline-success';
    } elseif ($estadoActivo && $diasRestantes <= 30) {
        $statusClass = 'bg-warning';
        $statusText = 'PRÓXIMO A VENCER';
        $mainIcon = 'fas fa-hourglass-half';
        $detailText = 'DÍAS RESTANTES';
        $detailValue = $diasRestantes;
        $headerIconColor = 'text-warning';
        $actionButtonClass = 'btn-warning';
    } else { // Vencida
        $statusClass = 'bg-danger';
        $statusText = 'VENCIDA';
        $mainIcon = 'fas fa-exclamation-triangle';
        $detailText = 'DÍAS VENCIDOS';
        $detailValue = $diasVencidos;
        $headerIconColor = 'text-danger';
        $actionButtonClass = 'btn-danger';
    }
} else {
    $statusClass = 'bg-secondary';
    $statusText = 'NO EXISTE';
    $mainIcon = 'fas fa-times-circle';
    $detailText = 'ACCIÓN REQUERIDA';
    $detailValue = 'N/A';
    $headerIconColor = 'text-secondary';
    $actionButtonClass = 'btn-success';
}

// ---------------------------------------------------
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid pt-4">

            <div class="row justify-content-center">
                <div class="col-xl-9 col-lg-10"> 

                    <div class="d-flex align-items-center mb-5 mt-3 border-bottom pb-3"> 
                        <i class="<?= $mainIcon ?> fa-3x <?= $headerIconColor ?> me-3"></i> 
                        <div>
                            <h1 class="fw-bold mb-0 text-dark">LICENCIA PRINCIPAL DEL SISTEMA</h1> 
                            <p class="text-muted mb-0">Vista resumida y estado actual del licenciamiento.</p>
                        </div>
                    </div>

                    <div class="card shadow-lg mb-5 rounded-3 border-0">
                        <div class="card-body p-4 <?= $statusClass ?> text-white text-center">
                            <i class="<?= $mainIcon ?> fa-4x mb-2"></i>
                            <h2 class="display-5 fw-bold text-uppercase mb-0"><?= $statusText ?></h2>
                            <p class="fs-6 opacity-90 mb-0"><?= $existeLicencia ? htmlspecialchars($licenciaSistema['nombre']) : 'Instalación sin licencia' ?></p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 col-sm-6">
                            <div class="small-box bg-light shadow-sm">
                                <div class="inner">
                                    <h3 class="text-dark">
                                        <?= $existeLicencia ? date('d/m/Y', strtotime($licenciaSistema['fecha_expiracion'])) : 'N/A' ?>
                                    </h3>
                                    <p class="text-muted fw-bold mb-0">FECHA DE EXPIRACIÓN</p>
                                </div>
                                <div class="icon">
                                    <i class="ion ion-calendar"></i>
                                </div>
                                <a href="#" class="small-box-footer text-dark">Ver Historial <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="small-box bg-light shadow-sm">
                                <div class="inner">
                                    <h3 class="text-dark">
                                        <?= $detailValue ?>
                                    </h3>
                                    <p class="text-muted fw-bold mb-0"><?= $detailText ?></p>
                                </div>
                                <div class="icon">
                                    <i class="ion ion-clock"></i>
                                </div>
                                <a href="#" class="small-box-footer text-dark">Ver Alertas <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-12">
                            <div class="small-box bg-light shadow-sm">
                                <div class="inner">
                                    <h3 class="text-dark">
                                        <?= $existeLicencia ? htmlspecialchars($licenciaSistema['id']) : '000' ?>
                                    </h3>
                                    <p class="text-muted fw-bold mb-0">ID DE REGISTRO</p>
                                </div>
                                <div class="icon">
                                    <i class="ion ion-pricetag-outline"></i>
                                </div>
                                <a href="#" class="small-box-footer text-dark">Copiar ID <i class="fas fa-copy"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-5 mb-5">
                        <?php if ($esAdmin && $existeLicencia && !$estadoActivo) : ?>
                            <button id="btnRenovarLicencia" class="btn <?= $actionButtonClass ?> btn-lg shadow-lg fw-bold"
                                    onclick="openModalLicenciaSistema(<?= $licenciaSistema['id'] ?>)">
                                <i class="fas fa-sync-alt me-2"></i> RENOVAR LICENCIA
                            </button>
                        <?php elseif ($esAdmin && !$existeLicencia) : ?>
                            <button class="btn <?= $actionButtonClass ?> btn-lg shadow-lg fw-bold" onclick="openModalLicenciaSistema();">
                                <i class="fas fa-plus-circle me-2"></i> CREAR LICENCIA
                            </button>
                        <?php elseif ($esAdmin && $estadoActivo) : ?>
                            <button class="btn btn-outline-secondary btn-lg shadow-sm fw-bold disabled">
                                <i class="fas fa-check-double me-2"></i> LICENCIA ACTIVA Y VIGENTE
                            </button>
                        <?php endif; ?>
                    </div>
                    
                </div>
            </div>

        </div>
    </section>
</div>

<?php getModal('modalLicenciaSistema', $data); ?>
<?php footerAdmin($data); ?>