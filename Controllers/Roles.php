<?php

class Roles extends Controllers
{
    protected $model;
    protected $views;

    public function __construct()
    {
        parent::__construct();

        // =========================
        // Configuración de sesión
        // =========================
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => 28800,       // 8 horas
                'path' => '/',
                'domain' => '',            // mismo dominio
                'secure' => isset($_SERVER['HTTPS']), // true si HTTPS
                'httponly' => true,
                'samesite' => 'Lax'
            ]);
            session_start();
        }

        // =========================
        // Expiración por inactividad
        // =========================
        $maxInactividad = 1800; // 30 minutos
        $now = time();

        if (isset($_SESSION['ultimo_acceso']) && ($now - $_SESSION['ultimo_acceso']) > $maxInactividad) {
            session_unset();
            session_destroy();
            $this->handleSessionExpired();
        }
        $_SESSION['ultimo_acceso'] = $now;

        // =========================
        // Detectar si es AJAX / fetch
        // =========================
        $isAjax = (
            (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
            || (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false)
        );

        // =========================
        // Validar login
        // =========================
        if (empty($_SESSION['login'])) {
            $this->handleSessionExpired($isAjax);
        }

        // =========================
        // Inicializaciones comunes
        // =========================
        getPermisos(2); // Ajustar al módulo correspondiente
    }

    // =========================
    // Función para manejar sesión expirada
    // =========================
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

    // Vista principal de Roles
    public function index()
    {
        if (!$_SESSION['permisosMod']['r']) {
            header('location: ' . base_url() . '/dashboard');
            exit;
        }

        $data = [
            'page_id' => 3,
            'page_tag' => "Roles Usuario",
            'page_name' => "rol_usuario",
            'page_title' => "MANTENIMIENTO ROLES DE USUARIO",
            'page_functions_js' => "functions_roles.js"
        ];

        $this->views->getView($this, "roles", $data);
    }

    // Obtener todos los roles (para DataTable)
    public function getRoles()
    {
        if ($_SESSION['permisosMod']['r']) {
            $roles = $this->model->selectRoles();

            foreach ($roles as $key => $role) {
                // Formatear status
                $roles[$key]['status'] = $role['status'] == 1
                    ? '<span class="badge badge-success">Activo</span>'
                    : '<span class="badge badge-danger">Inactivo</span>';

                // Botones según permisos
                $btnPermisos = $_SESSION['permisosMod']['u']
                    ? '<button class="btn btn-secondary btn-sm" onclick="fntPermisos(' . $role['idrol'] . ')" title="Permisos"><i class="fas fa-cog"></i></button> '
                    : '';

                $btnEdit = $_SESSION['permisosMod']['u']
                    ? '<button class="btn btn-primary btn-sm" onclick="fntEditRol(' . $role['idrol'] . ')" title="Editar"><i class="fas fa-edit"></i></button> '
                    : '';

                $btnDelete = $_SESSION['permisosMod']['d']
                    ? '<button class="btn btn-danger btn-sm" onclick="fntDelRol(' . $role['idrol'] . ')" title="Eliminar"><i class="fas fa-minus-circle"></i></button>'
                    : '';

                $roles[$key]['options'] = '<div class="text-center">' . $btnPermisos . $btnEdit . $btnDelete . '</div>';
            }

            echo json_encode($roles, JSON_UNESCAPED_UNICODE);
        }

        exit;
    }

    // Obtener un solo rol
    public function getRol(int $idrol)
    {
        if ($_SESSION['permisosMod']['r']) {
            $idrol = intval(strClean($idrol));
            $data = $this->model->selectRol($idrol);

            $response = empty($data)
                ? ['status' => false, 'msg' => 'Datos no encontrados.']
                : ['status' => true, 'data' => $data];

            echo json_encode($response, JSON_UNESCAPED_UNICODE);
        }

        exit;
    }

    // Crear o actualizar un rol
    public function setRol()
    {
        if ($_SESSION['permisosMod']['w'] && $_POST) {
            $idRol = intval($_POST['idRol'] ?? 0);
            $nombrerol = strClean($_POST['txtNombre']);
            $descripcion = strClean($_POST['txtDescripcion']);
            $status = intval($_POST['listStatus']);

            if ($idRol === 0) {
                $result = $this->model->insertRol($nombrerol, $descripcion, $status);
                $msg = "Datos guardados correctamente.";
            } else {
                $result = $this->model->updateRol($idRol, $nombrerol, $descripcion, $status);
                $msg = "Datos actualizados correctamente.";
            }

            if ($result === "exist") {
                $response = ['status' => false, 'msg' => '¡Atención! El rol ya existe.'];
            } elseif ($result > 0) {
                $response = ['status' => true, 'msg' => $msg];
            } else {
                $response = ['status' => false, 'msg' => 'No es posible almacenar los datos.'];
            }

            echo json_encode($response, JSON_UNESCAPED_UNICODE);
        }

        exit;
    }

    // Eliminar un rol
    public function delRol()
    {
        if ($_SESSION['permisosMod']['d'] && $_POST) {
            $idRol = intval($_POST['idrol']);
            $result = $this->model->deleteRol($idRol);

            switch ($result) {
                case "ok":
                    $response = ['status' => true, 'msg' => 'Se ha eliminado el Rol'];
                    break;
                case "exist":
                    $response = ['status' => false, 'msg' => 'No es posible eliminar un Rol asociado a usuarios'];
                    break;
                default:
                    $response = ['status' => false, 'msg' => 'Error al eliminar el Rol'];
            }

            echo json_encode($response, JSON_UNESCAPED_UNICODE);
        }

        exit;
    }

    // Opcional: obtener roles para select en formularios
    public function getSelectRoles()
    {
        $roles = $this->model->selectRoles();
        $options = "";
        foreach ($roles as $role) {
            $options .= '<option value="' . $role['idrol'] . '">' . $role['nombrerol'] . '</option>';
        }
        echo $options;
        exit;
    }
}
