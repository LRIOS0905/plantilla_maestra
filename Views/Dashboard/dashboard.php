<?php headerAdmin($data); ?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">
                        <i class="fas fa-chart-line text-primary mr-2"></i> Dashboard <small class="text-muted">| Secury Tech Overview</small>
                    </h1>
                </div><div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>/dashboard"><i class="fas fa-home"></i> Inicio</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div></div></div></div>
    <section class="content">
        <div class="container-fluid">

            <div class="jumbotron shadow-lg border-0 mb-4 rounded-lg text-white" 
                 style="background-image: linear-gradient(135deg, #4e73df 0%, #36b9cc 100%); background-size: cover; padding: 2rem;">
                <h1 class="display-4 font-weight-bold animate__animated animate__fadeInDown">
                    ¡Hola de nuevo, <?= $_SESSION['userData']['nombres'] ?>!
                </h1>
                <p class="lead animate__animated animate__fadeInUp">
                    Tu panel de control de **Secury Tech** está listo. Rol actual: **<?= $_SESSION['userData']['nombrerol'] ?>**.
                </p>
                <hr class="my-3 border-white">
                <p class="animate__animated animate__fadeInUp">
                    Aquí encontrarás las métricas clave y la actividad reciente del sistema.
                </p>
            </div>

            <div class="row">
                <?php
                $cards = [
                    ['title' => 'Usuarios Activos', 'count' => 12, 'icon' => 'fas fa-user-plus', 'bg' => 'bg-info', 'link' => base_url() . '/usuarios'],
                    ['title' => 'Roles Definidos', 'count' => 5, 'icon' => 'fas fa-user-shield', 'bg' => 'bg-success', 'link' => base_url() . '/roles'],
                    ['title' => 'Permisos Asignados', 'count' => 8, 'icon' => 'fas fa-key', 'bg' => 'bg-warning', 'link' => base_url() . '/permisos'],
                    ['title' => 'Alertas Críticas', 'count' => 3, 'icon' => 'fas fa-exclamation-triangle', 'bg' => 'bg-danger', 'link' => '#']
                ];
                foreach ($cards as $c):
                ?>
                    <div class="col-lg-3 col-6 mb-4">
                        <div class="small-box <?= $c['bg'] ?> elevation-3 hover-shadow-lg animate__animated animate__zoomIn">
                            <div class="inner">
                                <h3><?= $c['count'] ?><sup style="font-size: 20px"> +</sup></h3>
                                <p class="font-weight-bold"><?= $c['title'] ?></p>
                            </div>
                            <div class="icon">
                                <i class="<?= $c['icon'] ?>"></i>
                            </div>
                            <a href="<?= $c['link'] ?>" class="small-box-footer">
                                Más info <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <hr class="mt-4 mb-4">

            <div class="row">
                <div class="col-lg-8">
                    <div class="card card-primary card-outline shadow-lg">
                        <div class="card-header">
                            <h3 class="card-title font-weight-bold">
                                <i class="fas fa-chart-bar mr-1"></i> 
                                Estadísticas de Usuarios (Últimos 8 meses)
                            </h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <button type="button" class="btn btn-tool" id="refreshUsuariosChart">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="text-muted text-sm mb-3">Gráfico de barras que muestra la tendencia de usuarios activos en la plataforma.</p>
                            <div class="chart">
                                <canvas id="usuariosChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                            </div>
                        </div>
                        <div class="card-footer text-right text-sm text-muted">
                            <i class="fas fa-clock mr-1"></i> Última actualización: <span id="lastUpdateChart"><?= date('d/m/Y H:i') ?></span>
                        </div>
                    </div>
                    
                    <div class="info-box bg-gradient-navy shadow-sm mb-4">
                        <span class="info-box-icon"><i class="fas fa-shield-alt"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Nivel de Seguridad del Sistema</span>
                            <span class="info-box-number">95% Completo</span>
                            <div class="progress">
                                <div class="progress-bar bg-warning" style="width: 95%"></div>
                            </div>
                            <span class="progress-description">
                                5% pendiente en hardening de BBDD.
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card card-warning card-outline shadow-lg">
                        <div class="card-header">
                            <h3 class="card-title font-weight-bold">
                                <i class="fas fa-stream mr-1"></i> Feed de Actividad
                            </h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" id="refreshActividad"><i class="fas fa-sync-alt"></i></button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <ul class="products-list product-list-in-card list-group-flush" id="listaActividad" style="max-height:400px; overflow-y:auto;">
                                <li class="item p-3 border-bottom">
                                    <div class="product-img">
                                        <i class="fas fa-user-plus text-success fa-2x"></i>
                                    </div>
                                    <div class="product-info">
                                        <a href="javascript:void(0)" class="product-title">Usuario **"Juan"** agregado</a>
                                        <span class="product-description">Hace 5 min.</span>
                                    </div>
                                </li>
                                <li class="item p-3 border-bottom">
                                    <div class="product-img">
                                        <i class="fas fa-edit text-primary fa-2x"></i>
                                    </div>
                                    <div class="product-info">
                                        <a href="javascript:void(0)" class="product-title">Rol **"Editor"** modificado</a>
                                        <span class="product-description">Hace 15 min.</span>
                                    </div>
                                </li>
                                <li class="item p-3 border-bottom">
                                    <div class="product-img">
                                        <i class="fas fa-key text-warning fa-2x"></i>
                                    </div>
                                    <div class="product-info">
                                        <a href="javascript:void(0)" class="product-title">Permiso **"Acceso Admin"** asignado</a>
                                        <span class="product-description">Hace 1 hora.</span>
                                    </div>
                                </li>
                                <li class="item p-3 border-bottom">
                                    <div class="product-img">
                                        <i class="fas fa-exclamation-triangle text-danger fa-2x"></i>
                                    </div>
                                    <div class="product-info">
                                        <a href="javascript:void(0)" class="product-title">Alerta de seguridad</a>
                                        <span class="product-description">Hace 3 horas.</span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="card-footer text-center">
                            <a href="javascript:void(0)" class="uppercase">Ver todo el historial de logs</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<?php footerAdmin($data); ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

<script src="<?= media(); ?>/js/plugins/chart.js/Chart.min.js"></script>
<script>
    // Configuración de la gráfica (Ligeros cambios de estilo para un look más AdminLTE)
    const ctx = document.getElementById('usuariosChart').getContext('2d');
    let usuariosChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago'],
            datasets: [{
                label: 'Usuarios activos',
                data: [10, 12, 15, 14, 18, 20, 22, 25],
                // Color primario de AdminLTE
                backgroundColor: 'rgba(0, 123, 255, 0.7)', 
                borderColor: 'rgba(0, 123, 255, 1)', 
                borderWidth: 1,
                // Agregamos un borde redondeado a las barras
                borderRadius: 5, 
            }]
        },
        options: {
            maintainAspectRatio: false, // Importante para que el tamaño sea responsivo
            responsive: true,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    mode: 'index',
                    intersect: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        drawBorder: false,
                        color: "#f0f0f0"
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Botón actualizar gráfica
    document.getElementById('refreshUsuariosChart').addEventListener('click', () => {
        usuariosChart.data.datasets[0].data = Array.from({
            length: 8
        }, () => Math.floor(Math.random() * 30) + 5);
        usuariosChart.update();
        document.getElementById('lastUpdateChart').textContent = new Date().toLocaleDateString('es-ES', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    });

    // Actividad reciente dinámica
    document.getElementById('refreshActividad').addEventListener('click', () => {
        const actividades = [
            '<li class="item p-3 border-bottom"><div class="product-img"><i class="fas fa-user-plus text-success fa-2x"></i></div><div class="product-info"><a href="javascript:void(0)" class="product-title">Usuario **"María"** agregado</a><span class="product-description">Recién ahora.</span></div></li>',
            '<li class="item p-3 border-bottom"><div class="product-img"><i class="fas fa-edit text-primary fa-2x"></i></div><div class="product-info"><a href="javascript:void(0)" class="product-title">Rol **"Administrador"** modificado</a><span class="product-description">Hace 1 min.</span></div></li>',
            '<li class="item p-3 border-bottom"><div class="product-img"><i class="fas fa-key text-warning fa-2x"></i></div><div class="product-info"><a href="javascript:void(0)" class="product-title">Permiso **"Editor"** asignado</a><span class="product-description">Hace 5 min.</span></div></li>',
            '<li class="item p-3 border-bottom"><div class="product-img"><i class="fas fa-exclamation-triangle text-danger fa-2x"></i></div><div class="product-info"><a href="javascript:void(0)" class="product-title">Alerta de seguridad crítica</a><span class="product-description">Hace 10 min.</span></div></li>',
            '<li class="item p-3 border-bottom"><div class="product-img"><i class="fas fa-user-minus text-danger fa-2x"></i></div><div class="product-info"><a href="javascript:void(0)" class="product-title">Usuario **"Pedro"** eliminado</a><span class="product-description">Hace 20 min.</span></div></li>'
        ];
        const lista = document.getElementById('listaActividad');
        lista.classList.add('animate__animated', 'animate__flipInX');
        setTimeout(() => {
            lista.classList.remove('animate__flipInX');
            lista.innerHTML = actividades.join('');
        }, 500); // Pequeño delay para que se vea la animación
    });
</script>