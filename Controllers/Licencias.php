<?php
class Licencias extends Controllers
{
    protected $model;
    protected $views;

    public function __construct()
    {
        parent::__construct();

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Expiración por inactividad
        $maxInactividad = 1800; // 30 minutos
        $now = time();
        if (isset($_SESSION['ultimo_acceso']) && ($now - $_SESSION['ultimo_acceso']) > $maxInactividad) {
            session_unset();
            session_destroy();
            $this->handleSessionExpired();
        }
        $_SESSION['ultimo_acceso'] = $now;

        if (empty($_SESSION['login'])) {
            $this->handleSessionExpired();
        }

        getPermisos(3); // ID módulo Licencias
    }

    private function handleSessionExpired()
    {
        header('Location: ' . base_url() . '/login');
        exit;
    }

    public function index()
    {
        if (!$_SESSION['permisosMod']['r']) header('location: ' . base_url() . '/dashboard');

        $licModel = new LicenciasModel();
        $licenciaSistema = $licModel->getLicenciaGlobal(); // Trae el registro más reciente de licencia_sistema

        $data = [
            'page_id' => 10,
            'page_tag' => "Licencias",
            'page_name' => "licencias",
            'page_title' => "LICENCIA DEL SISTEMA",
            'page_functions_js' => "functions_licencias.js",
            'licenciaSistema' => $licenciaSistema // ⚠️ importante
        ];

        $this->views->getView($this, "licencias", $data);
    }


    public function getLicencia()
    {
        if ($_SESSION['permisosMod']['r']) {
            $data = $this->model->selectLicencias();
            $response = empty($data)
                ? ['status' => false, 'msg' => 'Licencia no encontrada.']
                : ['status' => true, 'data' => $data];

            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($response, JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    // Obtener licencia del sistema
    public function getLicenciaSistema()
    {
        $licModel = new LicenciasModel();
        $data = $licModel->getLicenciaGlobal();

        if ($data) {
            echo json_encode(['status' => true, 'data' => $data], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode(['status' => false, 'msg' => 'No se encontró la licencia del sistema'], JSON_UNESCAPED_UNICODE);
        }
    }

    // Crear o actualizar licencia (solo admin)
    public function setLicencia()
    {
        if ($_POST) {
            $idLicencia = intval($_POST['idLicenciaSistema'] ?? 0);
            $nombre = trim($_POST['nombre'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $fechaExpiracion = trim($_POST['fecha_expiracion'] ?? '');

            if (empty($nombre) || empty($fechaExpiracion)) {
                echo json_encode(['status' => false, 'msg' => 'Datos incompletos. Nombre y fecha de expiración son obligatorios.'], JSON_UNESCAPED_UNICODE);
                die();
            }

            if (!DateTime::createFromFormat('Y-m-d', $fechaExpiracion)) {
                echo json_encode(['status' => false, 'msg' => 'Formato de fecha no válido.'], JSON_UNESCAPED_UNICODE);
                die();
            }

            // ✅ Usamos el método que maneja ambos casos (insertar o actualizar)
            $request = $this->model->guardarLicenciaSistema($nombre, $descripcion, $fechaExpiracion);

            if ($request > 0 || $request === true) {
                $arrResponse = [
                    'status' => true,
                    'msg' => ($idLicencia > 0)
                        ? 'Licencia del sistema actualizada correctamente.'
                        : 'Licencia del sistema creada correctamente.'
                ];
            } else {
                $arrResponse = ['status' => false, 'msg' => 'No fue posible guardar la licencia del sistema.'];
            }

            echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
            die();
        }
    }

    public function getLicencias()
    {
        // Obtener todas las licencias
        $arrData = $this->model->selectLicencias();

        // Recorrer y formatear cada registro para el DataTable
        for ($i = 0; $i < count($arrData); $i++) {
            // Opciones de botones: Editar y Eliminar
            $arrData[$i]['options'] = '<div class="text-center">
            <button class="btn btn-primary btn-sm" onclick="fntEditLicencia(' . $arrData[$i]['idlicencia'] . ')" title="Editar">
                <i class="fas fa-edit"></i>
            </button>
            <button class="btn btn-danger btn-sm" onclick="fntDelLicencia(' . $arrData[$i]['idlicencia'] . ')" title="Eliminar">
                <i class="fas fa-trash-alt"></i>
            </button>
        </div>';

            // Formatear el estado
            $arrData[$i]['status'] = $arrData[$i]['status'] == 1
                ? '<span class="badge badge-success">Activa</span>'
                : '<span class="badge badge-danger">Inactiva</span>';
        }

        // Devolver como JSON
        echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function delLicencia()
    {
        if ($_SESSION['permisosMod']['d'] && $_POST) {
            $idLic = intval($_POST['idLicencia']);
            $result = $this->model->deleteLicencia($idLic);

            $response = ['status' => false, 'msg' => 'Error al eliminar la licencia'];
            if ($result === "ok") $response = ['status' => true, 'msg' => 'Licencia eliminada'];

            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($response, JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    /**
     * Valida la licencia global antes de usar la app (JSON)
     */
    public function validarLicenciaSistema()
    {
        $userId = $_SESSION['idUser'] ?? 0;

        // Si es admin (ID = 1), siempre retornar licencia válida
        if ($userId === 1) {
            echo json_encode([
                'status' => true,
                'msg' => 'Licencia válida',
                'diasRestantes' => 999,
                'licencia' => ['nombre' => 'Administrador']
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $licencia = $this->model->getLicenciaGlobal();
        $fechaHoy = date('Y-m-d');

        $activa = !empty($licencia) && $licencia['fecha_expiracion'] >= $fechaHoy && $licencia['estado'] === 'activa';
        $diasRestantes = !empty($licencia) ? (strtotime($licencia['fecha_expiracion']) - strtotime($fechaHoy)) / 86400 : 0;

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'status' => $activa,
            'msg' => $activa ? 'Licencia válida' : 'Tu licencia "' . ($licencia['nombre'] ?? 'Desconocida') . '" ha vencido (' . ($licencia['fecha_expiracion'] ?? '---') . '). Contacta con el administrador.',
            'diasRestantes' => intval($diasRestantes),
            'licencia' => $licencia ?? []
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Renovar licencia (solo admin)
    public function renovarLicencia()
    {
        if ($_SESSION['idUser'] != 1) {
            echo json_encode(['status' => false, 'msg' => 'Solo el administrador puede renovar la licencia'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $licModel = new LicenciasModel();
        $licencia = $licModel->getLicenciaGlobal();

        if (!$licencia) {
            echo json_encode(['status' => false, 'msg' => 'No se encontró la licencia del sistema'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $dias = intval($licencia['duracion']);
        $res = $licModel->extenderLicencia($licencia['id'], $dias, $_SESSION['idUser']);

        echo json_encode($res, JSON_UNESCAPED_UNICODE);
    }

    // Obtener historial
    public function historialLicencia($idLic)
    {
        if (!$_SESSION['permisosMod']['r']) exit;

        $historial = $this->model->getHistorialLicencia(intval($idLic));

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status' => true, 'data' => $historial], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function getLicenciasSistema()
    {
        // Traer todas las licencias del sistema
        $arrData = $this->model->getLicenciaGlobal(); // ya devuelve un array de la tabla licencia_sistema

        $data = [];
        if (!empty($arrData)) {
            // Convertimos en array de DataTable
            $data[] = [
                'id' => $arrData['id'],
                'nombre' => $arrData['nombre'],
                'descripcion' => $arrData['descripcion'],
                'fecha_expiracion' => date('d/m/Y', strtotime($arrData['fecha_expiracion'])),
                'estado' => strtotime($arrData['fecha_expiracion']) >= strtotime(date('Y-m-d'))
                    ? '<span class="badge badge-success">Activa</span>'
                    : '<span class="badge badge-danger">Vencida</span>',
                'options' => '<div class="text-center">
                <button class="btn btn-warning btn-sm" onclick="openModalLicenciaSistema(' . $arrData['id'] . ')">
                    <i class="fas fa-sync-alt"></i> Renovar
                </button>
            </div>'
            ];
        }

        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
}
