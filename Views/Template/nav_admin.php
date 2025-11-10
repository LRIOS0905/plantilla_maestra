<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?= base_url(); ?>/dashboard" class="brand-link">
        <?php $config = $_SESSION['config'] ?? ['logo' => 'AdminLTELogo.png', 'favicon' => 'favicon.png']; ?>
        <img src="<?= media(); ?>/images/uploads/<?= $config['logo']; ?>"
            alt="Logo Sistema" class="brand-image img-circle elevation-3" style="opacity:.8">
        <span class="brand-text font-weight-light"><?= $_SESSION['userData']['nombrerol']; ?></span>
    </a>
    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="<?= !empty($_SESSION['userData']['img_user'])
                                ? media() . '/images/uploads/' . $_SESSION['userData']['img_user'] . '?v=' . time()
                                : media() . '/images/user2-160x160.jpg'; ?>"
                    class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="<?= base_url(); ?>/usuarios/perfil" class="d-block">
                    <?= $_SESSION['userData']['nombres'] . ' ' . $_SESSION['userData']['apellidos']; ?>
                    <br><small><?= $_SESSION['userData']['nombrerol']; ?></small>
                </a>
            </div>
        </div>

        <?php $urlActual = $_SERVER['REQUEST_URI']; ?>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">

                <?php if (!empty($_SESSION['permisos'][1]['r'])): ?>
                    <li class="nav-item">
                        <a href="<?= base_url(); ?>/dashboard" class="nav-link <?= strpos($urlActual, 'dashboard') !== false ? 'active' : ''; ?>">
                            <i class="nav-icon fa-brands fa-dashcube"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (!empty($_SESSION['permisos'][2]['r'])):
                    $activeUsuarios = (strpos($urlActual, 'usuarios') !== false || strpos($urlActual, 'roles') !== false) ? 'menu-open' : '';
                ?>
                    <li class="nav-item <?= $activeUsuarios ?>">
                        <a href="#" class="nav-link <?= $activeUsuarios ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-users"></i>
                            <p>
                                Usuarios
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview" style="<?= $activeUsuarios ? 'display:block;' : 'display:none;'; ?>">
                            <li class="nav-item">
                                <a href="<?= base_url(); ?>/usuarios" class="nav-link <?= strpos($urlActual, 'usuarios') !== false ? 'active' : ''; ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Usuarios</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url(); ?>/roles" class="nav-link <?= strpos($urlActual, 'roles') !== false ? 'active' : ''; ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Roles</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>

                <?php if (!empty($_SESSION['permisos'][4]['r'])): // Módulo ID 4: Técnicos 
                ?>
                    <li class="nav-item">
                        <a href="<?= base_url(); ?>/Tecnicos" class="nav-link <?= strpos($urlActual, 'Tecnicos') !== false ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-tools"></i>
                            <p>Gestión de Técnicos</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (!empty($_SESSION['userData']['nombrerol']) && $_SESSION['userData']['nombrerol'] === 'Administrador'): ?>
                    <li class="nav-item">
                        <a href="<?= base_url(); ?>/backup"
                            class="nav-link <?= strpos($urlActual, 'backup') !== false ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-database"></i>
                            <p>Respaldos</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (!empty($_SESSION['userData']['nombrerol']) && $_SESSION['userData']['nombrerol'] === 'Administrador'): ?>
                    <li class="nav-item">
                        <a href="<?= base_url(); ?>/licencias"
                            class="nav-link <?= strpos($urlActual, 'licencias') !== false ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-key"></i>
                            <p>Licencias</p>
                        </a>
                    </li>
                <?php endif; ?>

                <li class="nav-item">
                    <a href="<?= base_url(); ?>/logout" class="nav-link">
                        <i class="nav-icon fas fa-sign-out-alt icon-logout"></i>
                        <p>Salir</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
    <!-- /.sidebar -->
</aside>