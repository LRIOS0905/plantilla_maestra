<?php
class Lockscreen extends Controllers
{
    protected $views;

    public function __construct()
    {
        parent::__construct();

        // ✅ Usar sesión ya iniciada desde config.php
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // ✅ Expiración por inactividad (solo si es necesario)
        $maxInactividad = 1800; // 30 minutos
        $now = time();
        if (isset($_SESSION['ultimo_acceso']) && ($now - $_SESSION['ultimo_acceso']) > $maxInactividad) {
            session_unset();
            session_destroy();
            // Para LockScreen podemos redirigir al login directo
            header('Location: ' . base_url() . '/login');
            exit;
        }
        $_SESSION['ultimo_acceso'] = $now;

        // ✅ Detectar AJAX / fetch
        $isAjax = (
            (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
            || (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false)
        );

        // ✅ Validar que haya login previo
        if (empty($_SESSION['login'])) {
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['error' => 'Sesión expirada. Por favor, inicia sesión de nuevo.']);
            } else {
                header('Location: ' . base_url() . '/login');
            }
            exit;
        }

        // LockScreen no necesita regenerar ID aquí
    }

    public function index()
    {
        $_SESSION['locked'] = true; // Marcar sesión como bloqueada
        $data = [
            'page_tag' => "Bloqueo de pantalla",
            'page_title' => "Bloqueo de sesión",
            'page_name' => "lockscreen",
            'page_functions_js' => "functions_lockscreen.js"
        ];
        $this->views->getView($this, "lockscreen", $data);
    }

    public function desbloquear()
    {
        if ($_POST) {
            $password = $_POST['txtPassword'] ?? '';
            $idUser = $_SESSION['idUser'];

            require_once("Models/LoginModel.php");
            $loginModel = new LoginModel();
            $user = $loginModel->getUserById($idUser); // método nuevo o existente

            if (!empty($user) && password_verify($password, $user['password'])) {
                $_SESSION['locked'] = false;
                echo json_encode(['status' => true, 'msg' => 'Sesión desbloqueada']);
            } else {
                echo json_encode(['status' => false, 'msg' => 'Contraseña incorrecta']);
            }
        }
        die();
    }
}
