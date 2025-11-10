<?php headerAdmin($data); ?>
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Error 404</h1></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url(); ?>/dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item active">404</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="error-page text-center">
            <h2 class="headline text-danger">404</h2>
            <div class="error-content">
                <h3><i class="fas fa-exclamation-triangle text-danger"></i> ¡Oops! Página no encontrada.</h3>
                <p><?= $data['message']; ?></p>

                <form class="search-form" action="<?= base_url(); ?>/search" method="get">
                    <div class="input-group mb-3">
                        <input type="text" name="query" class="form-control" placeholder="Buscar...">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-danger"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </form>

                <div class="mt-4">
                    <a href="<?= base_url(); ?>/dashboard" class="btn btn-primary"><i class="fas fa-home"></i> Dashboard</a>
                    <a href="<?= base_url(); ?>/usuarios" class="btn btn-secondary"><i class="fas fa-users"></i> Usuarios</a>
                    <a href="<?= base_url(); ?>/settings" class="btn btn-warning"><i class="fas fa-cogs"></i> Configuración</a>
                </div>
            </div>
        </div>
    </section>
</div>
<?php footerAdmin($data); ?>