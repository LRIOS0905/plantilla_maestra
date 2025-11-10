<?php
class Backup extends Controllers
{
    protected $views;

    public function __construct()
    {
        parent::__construct();

        // ✅ La sesión ya se inició en config.php, no necesitamos session_start aquí
        // Solo verificamos login y expiración
        $isAjax = (
            !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
        );

        // 🔹 Expiración por inactividad (opcional si quieres controlar 30 min de inactividad)
        $maxInactividad = 1800; // 30 minutos
        $now = time();
        if (isset($_SESSION['ultimo_acceso']) && ($now - $_SESSION['ultimo_acceso']) > $maxInactividad) {
            session_unset();
            session_destroy();
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['error' => 'Sesión expirada. Por favor inicia sesión de nuevo.']);
            } else {
                header('Location: ' . base_url() . '/login');
            }
            exit;
        }
        $_SESSION['ultimo_acceso'] = $now;

        // 🔹 Validar login
        if (empty($_SESSION['login'])) {
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['error' => 'Sesión expirada. Por favor inicia sesión de nuevo.']);
            } else {
                header('Location: ' . base_url() . '/login');
            }
            exit;
        }

        // 🔹 Permisos del módulo (si aplica)
        // getPermisos(MODULE_ID);
    }

    public function index()
    {
        $data = [
            'page_tag' => "Respaldo de Base de Datos",
            'page_title' => "Respaldo <small>Sistema</small>",
            'page_name' => "backup",
            'page_functions_js' => "functions_backup.js"
        ];
        $this->views->getView($this, "backup", $data);
    }

    public function generar()
    {
        date_default_timezone_set(Config::TIMEZONE);
        $fecha = date('Y-m-d_H-i-s');
        $nombreArchivo = "backup_{$fecha}.sql";
        $rutaBackup = __DIR__ . "/../backups/";

        if (!is_dir($rutaBackup)) mkdir($rutaBackup, 0777, true);

        $filePath = $rutaBackup . $nombreArchivo;

        try {
            $pdo = new PDO(
                "mysql:host=" . Config::DB['host'] . ";dbname=" . Config::DB['name'],
                Config::DB['user'],
                Config::DB['pass'],
                [PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"]
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "-- Respaldo generado el " . date('d/m/Y H:i:s') . "\n";
            $sql .= "-- Base de datos: " . Config::DB['name'] . "\n\n";

            $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);

            foreach ($tables as $table) {
                $create = $pdo->query("SHOW CREATE TABLE `$table`")->fetch(PDO::FETCH_ASSOC);
                $sql .= "DROP TABLE IF EXISTS `$table`;\n";
                $sql .= $create['Create Table'] . ";\n\n";

                $rows = $pdo->query("SELECT * FROM `$table`")->fetchAll(PDO::FETCH_ASSOC);
                foreach ($rows as $row) {
                    $values = array_map(fn($v) => isset($v) ? $pdo->quote($v) : 'NULL', array_values($row));
                    $sql .= "INSERT INTO `$table` VALUES (" . implode(',', $values) . ");\n";
                }
                $sql .= "\n\n";
            }

            file_put_contents($filePath, $sql);

            echo json_encode([
                'status' => true,
                'msg' => 'Respaldo generado correctamente.',
                'file' => base_url() . "/backups/" . $nombreArchivo
            ]);
        } catch (Exception $e) {
            echo json_encode(['status' => false, 'msg' => 'Error: ' . $e->getMessage()]);
        }
        exit;
    }

    public function listar()
    {
        header('Content-Type: application/json; charset=utf-8');

        $ruta = __DIR__ . "/../backups/";
        $archivos = [];

        if (!is_dir($ruta) || !is_readable($ruta)) {
            echo json_encode(['error' => 'No se puede acceder a la carpeta de backups']);
            exit;
        }

        $files = array_diff(scandir($ruta, SCANDIR_SORT_DESCENDING), ['.', '..']);

        foreach ($files as $file) {
            $filePath = $ruta . $file;
            if (!is_file($filePath) || !is_readable($filePath)) continue;

            $archivos[] = [
                'name' => $file,
                'date' => date("d/m/Y H:i", filemtime($filePath)),
                'size' => round(filesize($filePath) / 1024, 2) . ' KB',
                'url'  => base_url() . "/backups/" . urlencode($file)
            ];
        }

        echo json_encode($archivos, JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function eliminar($nombre)
    {
        $ruta = __DIR__ . "/../backups/" . basename($nombre);

        if (file_exists($ruta)) {
            unlink($ruta);
            echo json_encode(['status' => true, 'msg' => 'Respaldo eliminado correctamente.']);
        } else {
            echo json_encode(['status' => false, 'msg' => 'El archivo no existe.']);
        }
        exit;
    }
}
