<?php

use Dompdf\Dompdf; // <-- ¡ESTA ES LA CORRECCIÓN CLAVE!

class Tecnicos extends Controllers
{
    protected $model;
    protected $views;

    public function __construct()
    {
        // Llamada al constructor padre
        parent::__construct();
        getPermisos(4);

        // =================================================================
        // ⚠️ CORRECCIÓN CRÍTICA: DEFINICIÓN DE UPLOADS_ROUTE
        // =================================================================
        if (!defined('UPLOADS_ROUTE')) {
            // Define el path absoluto para acceder a los archivos localmente.
            $base_dir = dirname(__DIR__, 1); // Subir un nivel desde Controllers
            define('UPLOADS_ROUTE', $base_dir . '/Assets/images/uploads/');
        }
    }

    // =========================
    // Vista principal de Técnicos (Tabla de Listado)
    // =========================
    public function index()
    {
        if (!$_SESSION['permisosMod']['r']) {
            header('location: ' . base_url() . '/dashboard');
            exit;
        }

        $data = [
            'page_id' => 4,
            'page_tag' => "Técnicos",
            'page_name' => "tecnicos",
            'page_title' => "MANTENIMIENTO DE PERSONAL TÉCNICO",
            'page_functions_js' => "functions_tecnicos.js"
        ];
        $this->views->getView($this, "tecnicos", $data);
    }

    // =========================
    // NUEVA FUNCIÓN: Obtener el contenido HTML del Modal (Vía AJAX) 🚀
    // =========================
    public function getModal()
    {
        // Solo necesitamos permiso de lectura (r) para cargar la plantilla, 
        // pero puedes usar (w) o (u) si quieres restringir el acceso al modal.
        if (!$_SESSION['permisosMod']['r']) {
            echo "Acceso denegado."; // Puedes devolver un mensaje de error simple
            exit;
        }

        // Asumimos que la vista del modal se llama 'modalTecnico.php' y está en Views/Tecnicos/
        // La función getHtmlView renderiza la vista y devuelve su contenido HTML.
        $htmlModal = $this->views->getHtmlView($this, "modalTecnico", null);

        // Devolvemos el HTML directamente para que JavaScript lo inyecte.
        echo $htmlModal;
        exit;
    }

    // =========================
    // 1. Obtener todos los técnicos (para DataTable)
    // =========================
    public function getTecnicos()
    {
        // ... (Tu código actual de getTecnicos permanece sin cambios) ...
        if ($_SESSION['permisosMod']['r']) {
            $arrData = $this->model->selectTecnicos();

            foreach ($arrData as $key => $tecnico) {
                // Formatear Status
                $status = $tecnico['status'];
                $arrData[$key]['status'] = $status == 1
                    ? '<span class="badge badge-success">Activo</span>'
                    : '<span class="badge badge-danger">Inactivo</span>';

                // Mostrar la tecnología con un badge
                $arrData[$key]['tecnologia'] = '<span class="badge badge-info">' . $tecnico['tecnologia'] . '</span>';

                // --- Botones de Opciones: Estilizados y con Sombra ---
                $btnView = $_SESSION['permisosMod']['r']
                    ? '<button class="btn btn-info btn-sm shadow-sm rounded-pill btnViewTecnico" onClick="fntViewTecnico(' . $tecnico['id_tecnico'] . ')" title="Ver Detalle"><i class="fas fa-eye"></i></button> '
                    : '';

                $btnEdit = $_SESSION['permisosMod']['u']
                    ? '<button class="btn btn-warning btn-sm shadow-sm rounded-pill btnEditTecnico" onClick="fntEditTecnico(' . $tecnico['id_tecnico'] . ')" title="Editar"><i class="fas fa-edit"></i></button> '
                    : '';

                $btnDelete = $_SESSION['permisosMod']['d']
                    ? '<button class="btn btn-danger btn-sm shadow-sm rounded-pill btnDelTecnico" onClick="fntDelTecnico(' . $tecnico['id_tecnico'] . ')" title="Eliminar"><i class="fas fa-trash-alt"></i></button>' // Usamos fa-trash-alt por ser más común
                    : '';

                $arrData[$key]['options'] = '<div class="text-center">' . $btnView . $btnEdit . $btnDelete . '</div>';
            }

            echo json_encode(['data' => $arrData], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    // =========================
    // 2. Crear o actualizar un técnico (INTEGRANDO IMÁGENES)
    // =========================
    public function setTecnico()
    {
        // ... (Tu código actual de setTecnico permanece sin cambios) ...
        if (($_SESSION['permisosMod']['w'] || $_SESSION['permisosMod']['u']) && $_POST) {

            // 1. Sanitización y captura de datos POST
            $idTecnico    = intval($_POST['idTecnico'] ?? 0);
            $nombre       = strClean($_POST['txtNombre']);
            $cedula       = strClean($_POST['txtCedula']);
            $telefono     = strClean($_POST['txtTelefono']);
            $tecnologia   = strClean($_POST['listTecnologia']);
            $status       = intval($_POST['listStatus']);

            // Campos de IMÁGENES de control (valores del formulario)
            $imgPerfilActual = strClean($_POST['foto_actual_perfil']);
            $imgCedulaActual = strClean($_POST['foto_actual_cedula']);
            $removerPerfil   = intval($_POST['foto_remove_perfil']);
            $removerCedula   = intval($_POST['foto_remove_cedula']);

            $imgPerfil = $imgPerfilActual;
            $imgCedula = $imgCedulaActual;

            // Validación mínima
            if (empty($nombre) || empty($cedula) || empty($tecnologia)) {
                $response = ['status' => false, 'msg' => 'Todos los campos obligatorios deben estar llenos.'];
                echo json_encode($response, JSON_UNESCAPED_UNICODE);
                exit;
            }

            // =======================================================
            // 2. PROCESAMIENTO DE IMÁGENES usando el HELPER
            // =======================================================

            // --- FOTO DE PERFIL ---
            if ($_FILES['foto_perfil']['name'] != "") {
                $uploadResult = uploadImage($_FILES['foto_perfil']);

                if ($uploadResult === false) {
                    $response = ['status' => false, 'msg' => 'Error al subir la imagen de perfil. Verifique el formato o tamaño.'];
                    echo json_encode($response, JSON_UNESCAPED_UNICODE);
                    exit;
                }

                if ($imgPerfilActual != "") {
                    deleteFile($imgPerfilActual);
                }
                $imgPerfil = $uploadResult;
            } elseif ($removerPerfil == 1) {
                if ($imgPerfilActual != "") {
                    deleteFile($imgPerfilActual);
                }
                $imgPerfil = ""; // Limpiar DB
            }

            // --- FOTO DE CÉDULA ---
            if ($_FILES['foto_cedula']['name'] != "") {
                $uploadResult = uploadImage($_FILES['foto_cedula']);

                if ($uploadResult === false) {
                    $response = ['status' => false, 'msg' => 'Error al subir la imagen de la cédula. Verifique el formato o tamaño.'];
                    echo json_encode($response, JSON_UNESCAPED_UNICODE);
                    exit;
                }

                if ($imgCedulaActual != "") {
                    deleteFile($imgCedulaActual);
                }
                $imgCedula = $uploadResult;
            } elseif ($removerCedula == 1) {
                if ($imgCedulaActual != "") {
                    deleteFile($imgCedulaActual);
                }
                $imgCedula = ""; // Limpiar DB
            }


            // 3. LLAMADA AL MODELO 
            if ($idTecnico === 0) {
                $result = $this->model->insertTecnico($nombre, $cedula, $telefono, $tecnologia, $status, $imgPerfil, $imgCedula);
                $msg = "Técnico guardado correctamente.";
            } else {
                $result = $this->model->updateTecnico($idTecnico, $nombre, $cedula, $telefono, $tecnologia, $status, $imgPerfil, $imgCedula);
                $msg = "Técnico actualizado correctamente.";
            }

            // Manejo de la respuesta del Modelo
            if ($result === "exist") {
                $response = ['status' => false, 'msg' => '¡Atención! La cédula de este técnico ya está registrada.'];
            } elseif ($result > 0 || $result === "ok") {
                $response = ['status' => true, 'msg' => $msg];
            } else {
                $response = ['status' => false, 'msg' => 'Error al guardar o actualizar los datos.'];
            }

            echo json_encode($response, JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    // =========================
    // 3. Obtener un solo técnico (para editar/ver)
    // =========================
    public function getTecnico(int $idtecnico)
    {
        // ... (Tu código actual de getTecnico permanece sin cambios) ...
        if ($_SESSION['permisosMod']['r']) {
            $idtecnico = intval(strClean($idtecnico));

            if ($idtecnico > 0) {
                $data = $this->model->selectTecnico($idtecnico);

                $response = empty($data)
                    ? ['status' => false, 'msg' => 'Datos del técnico no encontrados.']
                    : ['status' => true, 'data' => $data];

                echo json_encode($response, JSON_UNESCAPED_UNICODE);
            }
        }
        exit;
    }

    // =========================
    // 4. Eliminar un técnico (Inactivar)
    // =========================
    public function delTecnico()
    {
        // ... (Tu código actual de delTecnico permanece sin cambios) ...
        if ($_SESSION['permisosMod']['d'] && $_POST) {
            $idTecnico = intval($_POST['idTecnico']);

            $result = $this->model->deleteTecnico($idTecnico);

            switch ($result) {
                case "ok":
                    $response = ['status' => true, 'msg' => 'El Técnico ha sido inactivado correctamente.'];
                    break;
                case "exist":
                    $response = ['status' => false, 'msg' => 'No es posible eliminar. El técnico tiene asignaciones pendientes.'];
                    break;
                default:
                    $response = ['status' => false, 'msg' => 'Error al intentar inactivar el Técnico.'];
            }

            echo json_encode($response, JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    // =========================
    // 5. Generar Reporte PDF (Premium)
    // =========================
    public function reporte(int $idTecnico)
    {
        // ... (Tu código actual de reporte permanece sin cambios) ...
        // 1. Verificación de Permisos
        if (!$_SESSION['permisosMod']['r']) {
            header('location: ' . base_url() . '/dashboard');
            exit;
        }

        $idTecnico = intval(strClean($idTecnico));

        if ($idTecnico <= 0) {
            header('location: ' . base_url() . '/tecnicos');
            exit;
        }

        // 2. Obtener los Datos
        $tecnicoData = $this->model->selectTecnico($idTecnico);

        if (empty($tecnicoData)) {
            header('location: ' . base_url() . '/tecnicos');
            exit;
        }

        // --- Preparación de datos para la vista del PDF ---
        $tecnicoData['status_text'] = $tecnicoData['status'] == 1 ? 'ACTIVO' : 'INACTIVO';
        $tecnicoData['status_color'] = $tecnicoData['status'] == 1 ? '#28a745' : '#dc3545';

        // --- LÓGICA DE IMÁGENES (CON VERIFICACIÓN Y BASE64 para Dompdf) ---

        $ruta_base_uploads = UPLOADS_ROUTE;
        $tecnicoData['img_perfil_url'] = '';
        $tecnicoData['img_cedula_url'] = '';

        // Perfil
        $filePathPerfil = $ruta_base_uploads . $tecnicoData['img_perfil'];
        if (!empty($tecnicoData['img_perfil']) && file_exists($filePathPerfil)) {
            $mimeType = $this->getMimeType($filePathPerfil);
            $tecnicoData['img_perfil_url'] = 'data:' . $mimeType . ';base64,' . base64_encode(file_get_contents($filePathPerfil));
        }

        // Cédula
        $filePathCedula = $ruta_base_uploads . $tecnicoData['img_cedula'];
        if (!empty($tecnicoData['img_cedula']) && file_exists($filePathCedula)) {
            $mimeType = $this->getMimeType($filePathCedula);
            $tecnicoData['img_cedula_url'] = 'data:' . $mimeType . ';base64,' . base64_encode(file_get_contents($filePathCedula));
        }


        // 3. Cargar la Vista HTML del Reporte
        $data = [
            'tecnico' => $tecnicoData,
            'empresa_nombre' => "SECURYTECH SERVICES"
        ];

        $html = $this->views->getHtmlView($this, "reporte", $data);


        // 4. GENERACIÓN DEL PDF CON DOMPDF (ACTIVADA)
        require_once("vendor/autoload.php");

        $dompdf = new Dompdf();

        $options = $dompdf->getOptions();
        $options->set('isRemoteEnabled', TRUE);
        $options->set('defaultFont', 'sans-serif');
        $dompdf->setOptions($options);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('letter', 'portrait');
        $dompdf->render();

        // Forzar la descarga del PDF
        $filename = 'REPORTE_TECNICO_' . $tecnicoData['id_tecnico'] . '_' . strClean($tecnicoData['nombre']) . '.pdf';
        $dompdf->stream($filename, ["Attachment" => 1]);

        exit;
    }

    // =========================
    // FUNCIÓN PRIVADA: Obtener Tipo MIME
    // =========================
    private function getMimeType($filename)
    {
        if (!file_exists($filename)) {
            return 'application/octet-stream';
        }
        // Requiere la extensión 'fileinfo' de PHP
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $filename);
        finfo_close($finfo);
        return $mimeType;
    }
}
