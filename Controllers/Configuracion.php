<?php
class Configuracion extends Controllers
{
    protected $model;
    protected $views;

    public function __construct()
    {
        parent::__construct();

        // 🔹 Solo usar la sesión ya iniciada en config.php
        if (session_status() === PHP_SESSION_NONE) {
            session_start(); // la configuración de cookies y lifetime ya se hace en config.php
        }

        // 🔹 Expiración por inactividad (30 minutos)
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

        // 🔹 Inicializaciones comunes
        // getPermisos(1); // si aplica para este módulo
    }

    // 🔹 Función para manejar sesión expirada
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

    public function index()
    {
        $config = $this->model->getConfiguracion();
        $data['page_tag'] = "Configuración";
        $data['page_title'] = "Configuración del sistema";
        $data['page_name'] = "configuracion";
        $data['config'] = $config;
        $data['page_functions_js'] = "functions_configuracion.js";
        $this->views->getView($this, "configuracion", $data);
    }

    public function setConfiguracion()
    {
        if ($_POST) {
            // Sanitización básica
            $nombre    = trim(strip_tags($_POST['nombre']));
            $correo    = trim(strip_tags($_POST['correo']));
            $telefono  = trim(strip_tags($_POST['telefono']));
            $direccion = trim(strip_tags($_POST['direccion']));

            $logo = '';
            $favicon = '';

            $uploadDir = $_SERVER['DOCUMENT_ROOT'] . "/plantilla_maestra/Assets/images/uploads/";
            if (!file_exists($uploadDir)) mkdir($uploadDir, 0755, true);

            $allowedLogoTypes = ['image/png', 'image/jpeg', 'image/jpg'];
            $allowedFaviconTypes = ['image/png', 'image/x-icon', 'image/vnd.microsoft.icon'];
            $maxSize = 2 * 1024 * 1024; // 2MB

            // -------- Logo --------
            if (!empty($_FILES['logo']['name'])) {
                if (in_array($_FILES['logo']['type'], $allowedLogoTypes) && $_FILES['logo']['size'] <= $maxSize) {
                    $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
                    $logo = 'logo_' . bin2hex(random_bytes(5)) . "." . $ext;
                    move_uploaded_file($_FILES['logo']['tmp_name'], $uploadDir . $logo);

                    // Borrar logo anterior si no es por defecto
                    if (!empty($_POST['logo_actual']) && $_POST['logo_actual'] != 'default-logo.png' && file_exists($uploadDir . $_POST['logo_actual'])) {
                        unlink($uploadDir . $_POST['logo_actual']);
                    }
                }
            } elseif (isset($_POST['logo_actual']) && $_POST['logo_actual'] == '') {
                // Resetear a logo por defecto
                if (!empty($_POST['logo_actual']) && $_POST['logo_actual'] != 'default-logo.png' && file_exists($uploadDir . $_POST['logo_actual'])) {
                    unlink($uploadDir . $_POST['logo_actual']);
                }
                $logo = 'default-logo.png';
            } else {
                $logo = $_POST['logo_actual'] ?? 'default-logo.png';
            }

            // -------- Favicon --------
            if (!empty($_FILES['favicon']['name'])) {
                if (in_array($_FILES['favicon']['type'], $allowedFaviconTypes) && $_FILES['favicon']['size'] <= $maxSize) {
                    $ext = pathinfo($_FILES['favicon']['name'], PATHINFO_EXTENSION);
                    $favicon = 'favicon_' . bin2hex(random_bytes(5)) . "." . $ext;
                    move_uploaded_file($_FILES['favicon']['tmp_name'], $uploadDir . $favicon);

                    if (!empty($_POST['favicon_actual']) && $_POST['favicon_actual'] != 'default-favicon.ico' && file_exists($uploadDir . $_POST['favicon_actual'])) {
                        unlink($uploadDir . $_POST['favicon_actual']);
                    }
                }
            } elseif (isset($_POST['favicon_actual']) && $_POST['favicon_actual'] == '') {
                // Resetear a favicon por defecto
                if (!empty($_POST['favicon_actual']) && $_POST['favicon_actual'] != 'default-favicon.ico' && file_exists($uploadDir . $_POST['favicon_actual'])) {
                    unlink($uploadDir . $_POST['favicon_actual']);
                }
                $favicon = 'default-favicon.ico';
            } else {
                $favicon = $_POST['favicon_actual'] ?? 'default-favicon.ico';
            }

            // -------- Actualización en BD --------
            $update = $this->model->updateConfiguracion($nombre, $correo, $telefono, $direccion);

            // Guardar logo/fav en BD
            $this->model->updateLogoFavicon($logo, $favicon);

            // 🔥 Guardar también en sesión para que nav_admin.php lo use directamente
            $_SESSION['config']['logo'] = $logo;
            $_SESSION['config']['favicon'] = $favicon;

            $arrResponse = $update
                ? [
                    'status' => true,
                    'msg'    => 'Configuración actualizada correctamente',
                    'logo'   => $logo,
                    'favicon' => $favicon
                ]
                : [
                    'status' => false,
                    'msg'    => 'Error al actualizar configuración'
                ];

            echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
            die();
        }
    }
}
