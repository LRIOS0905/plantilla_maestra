<?php

class Permisos extends Controllers
{

    protected $model;
    protected $views;

    public function __construct()
    {
        parent::__construct();

        // 🔹 Iniciar sesión solo si no existe
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => 28800, // 8 horas
                'path' => '/',
                'domain' => '',       // mismo dominio
                'secure' => false,    // true si usas HTTPS
                'httponly' => true,
                'samesite' => 'Lax'
            ]);
            session_start();
        }

        // 🔹 Expiración por inactividad (30 min)
        $maxInactividad = 1800;
        $now = time();
        if (isset($_SESSION['ultimo_acceso']) && ($now - $_SESSION['ultimo_acceso']) > $maxInactividad) {
            session_unset();
            session_destroy();
            $this->handleSessionExpired();
        }
        $_SESSION['ultimo_acceso'] = $now;

        // 🔹 Detectar si es AJAX / fetch
        $isAjax = (
            (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
            || (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false)
        );

        // 🔹 Validar login
        if (empty($_SESSION['login'])) {
            $this->handleSessionExpired($isAjax);
        }

        // 🔹 Inicializar permisos si tu módulo lo requiere
        // getPermisos(4); // Ajustar según ID de módulo
    }

    /**
     * 🔹 Función para manejar sesión expirada
     */
    private function handleSessionExpired(bool $isAjax = false)
    {
        if ($isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'Sesión expirada. Por favor, inicia sesión de nuevo.'], JSON_UNESCAPED_UNICODE);
        } else {
            header('Location: ' . base_url() . '/login');
        }
        exit;
    }

    public function getPermisosRol(int $idrol)
    {
        $rolid = intval($idrol);
        if ($rolid > 0) {
            // Obtener todos los módulos activos
            $arrModulos = $this->model->selectModulos();

            // Obtener permisos asignados al rol, indexados por idmodulo
            $arrPermisosRol = $this->model->permisosModulo($rolid);

            $arrPermisoRol = array('idrol' => $rolid);

            // Recorremos los módulos y asignamos permisos
            for ($i = 0; $i < count($arrModulos); $i++) {
                $moduloId = $arrModulos[$i]['idmodulo'];
                if (isset($arrPermisosRol[$moduloId])) {
                    $arrModulos[$i]['permisos'] = array(
                        'r' => $arrPermisosRol[$moduloId]['r'],
                        'w' => $arrPermisosRol[$moduloId]['w'],
                        'u' => $arrPermisosRol[$moduloId]['u'],
                        'd' => $arrPermisosRol[$moduloId]['d']
                    );
                } else {
                    // Si el rol no tiene permisos asignados para este módulo
                    $arrModulos[$i]['permisos'] = array('r' => 0, 'w' => 0, 'u' => 0, 'd' => 0);
                }
            }

            $arrPermisoRol['modulos'] = $arrModulos;
            // Abrir modal con los datos de permisos
            $html = getModal('modalPermisos', $arrPermisoRol);
        }
        die();
    }

    public function setPermisos()
    {
        if ($_POST) {
            $intIdrol = intval($_POST['idrol']);
            $modulos = $_POST['modulos'];

            // Eliminar permisos antiguos
            $this->model->deletePermisos($intIdrol);

            $success = true;

            foreach ($modulos as $modulo) {
                $idModulo = $modulo['idmodulo'];
                $r = empty($modulo['r']) ? 0 : 1;
                $w = empty($modulo['w']) ? 0 : 1;
                $u = empty($modulo['u']) ? 0 : 1;
                $d = empty($modulo['d']) ? 0 : 1;

                $result = $this->model->insertPermisos($intIdrol, $idModulo, $r, $w, $u, $d);
                if ($result <= 0) $success = false;
            }

            $arrResponse = $success
                ? array('status' => true, 'msg' => 'Permisos asignados correctamente.')
                : array('status' => false, 'msg' => 'No es posible asignar los permisos.');

            echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
        }
        die();
    }
}
