<?php

class Controllers
{
    protected $views;
    protected $model;

    public function __construct()
    {
        $this->views = new Views();
        $this->loadModel();
        $this->verificarLicenciaGlobal();
    }

    protected function loadModel()
    {
        $model = get_class($this) . "Model";
        $routClass = "Models/" . $model . ".php";
        if (file_exists($routClass)) {
            require_once($routClass);
            $this->model = new $model();
        }
    }

    /**
     * Verifica la licencia global del sistema
     * Admin (idUser=1) nunca es bloqueado
     */
    private function verificarLicenciaGlobal()
    {
        // 🔹 Iniciar sesión si no está activa
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }

        $rutaActual = $_SERVER['REQUEST_URI'];

        // 🔹 Excluir login/logout y rutas públicas
        $rutasExcluidas = ['/login', '/logout'];
        foreach ($rutasExcluidas as $ruta) {
            if (strpos($rutaActual, $ruta) !== false) {
                return;
            }
        }

        // 🔹 Detectar usuario logueado
        $userId = $_SESSION['idUser'] ?? $_SESSION['userData']['idpersona'] ?? null;
        if (!$userId) return; // Sin usuario → no bloqueamos

        // 🔹 Permitir acceso al admin
        if (intval($userId) === 1) return;

        // 🔹 Cargar modelo de licencias
        require_once(__DIR__ . "/../../Models/LicenciasModel.php");
        $licModel = new LicenciasModel();

        // 🔹 Licencia activa → continuar
        if ($licModel->tieneLicenciaActiva()) return;

        // 🔹 Licencia vencida → obtener info
        $licencia = $licModel->getLicenciaGlobal();
        $nombreLic = $licencia['nombre'] ?? 'Desconocida';
        $fechaExp = $licencia['fecha_expiracion'] ?? '---';

        // 🔹 Detectar petición AJAX o JSON
        $isAjax = (
            !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
        ) || (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false);

        if ($isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'status' => false,
                'msg' => "Tu licencia \"$nombreLic\" ha vencido ($fechaExp). Contacta con el administrador."
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // 🔹 Bloqueo HTML para usuarios normales
        http_response_code(403);
        $base = base_url();
        echo <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Licencia vencida</title>
<style>
body {background:#111;color:#fff;font-family:'Segoe UI',sans-serif;display:flex;flex-direction:column;justify-content:center;align-items:center;height:100vh;margin:0;}
.container {text-align:center; max-width:600px;}
h1 {color:#ffcc00;font-size:2.2rem;}
p {margin:15px 0;font-size:1.1rem;line-height:1.6;}
.btn {display:inline-block;background:#ffcc00;color:#111;padding:10px 20px;border-radius:5px;font-weight:bold;text-decoration:none;margin-top:10px;}
.btn:hover {background:#ffaa00;}
</style>
</head>
<body>
<div class="container">
<h1>🚫 Licencia del sistema vencida</h1>
<p>Tu licencia "<strong>$nombreLic</strong>" ha expirado el <strong>$fechaExp</strong>.</p>
<p>Contacta con el administrador para renovarla.</p>
<a href="{$base}/logout" class="btn">Cerrar sesión</a>
</div>
</body>
</html>
HTML;
        exit;
    }
}