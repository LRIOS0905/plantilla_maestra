<?php

// Retorna la URL del proyecto
function base_url(): string
{
    return Config::BASE_URL;
}

// Retorna la URL del Assets
function media(): string
{
    return Config::BASE_URL . "/Assets";
}

// Header Admin
function headerAdmin(array $data = [])
{
    $view_header = "Views/Template/header_admin.php";
    require_once($view_header);
}

// Footer Admin
function footerAdmin(array $data = [])
{
    $view_footer = "Views/Template/footer_admin.php";
    require_once($view_footer);
}

// Muestra información formateada para debug
function dep($data): string
{
    return '<pre>' . print_r($data, true) . '</pre>';
}

// Levanta modal en las vistas
function getModal(string $nameModal, $data = [])
{
    $view_modal = "Views/Template/Modals/{$nameModal}.php";
    if (file_exists($view_modal)) {
        require_once $view_modal;
    }
}

// Obtiene permisos de un módulo
function getPermisos(int $idmodulo): void
{
    if (!isset($_SESSION['userData']['idrol'])) return;

    require_once("Models/PermisosModel.php");
    $objPermisos = new PermisosModel();
    $idrol = $_SESSION['userData']['idrol'];
    $arrPermisos = $objPermisos->permisosModulo($idrol);

    $_SESSION['permisos'] = $arrPermisos;
    $_SESSION['permisosMod'] = $arrPermisos[$idmodulo] ?? [];
}

// Inicia sesión de usuario
function sessionUser(int $idpersona)
{
    require_once("Models/LoginModel.php");
    $objLogin = new LoginModel();
    return $objLogin->sessionLogin($idpersona);
}

// Subir imagen de forma segura
/**
 * Sube una imagen al servidor y devuelve el nombre generado o false si falla.
 *
 * @param array  $file   $_FILES['campo']
 * @param string $folder subcarpeta dentro de Assets/images (por defecto 'uploads')
 * @param int    $maxSize bytes (por defecto 2MB)
 * @return string|false  nombre del archivo guardado o false si hubo error
 */
function uploadImage(array $file, string $folder = 'uploads', int $maxSize = 2097152): string|false
{
    // Validar error upload
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) return false;

    // Validar tamaño
    if (isset($file['size']) && $file['size'] > $maxSize) return false;

    // Validar MIME real con finfo (más seguro que $file['type'])
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/pjpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp'
    ];

    if (!isset($allowed[$mime])) return false;

    $ext = $allowed[$mime];

    // Nombre único seguro
    try {
        $uniqueName = bin2hex(random_bytes(10)) . '.' . $ext;
    } catch (Exception $e) {
        $uniqueName = uniqid('', true) . '.' . $ext;
    }

    // Construir ruta absoluta en el servidor (evitar rutas relativas)
    // Helpers.php está en /ruta/proyecto/Helpers -> project root = dirname(__DIR__)
    $projectRoot = dirname(__DIR__); // ajusta si Helpers.php está en otra carpeta
    $uploadDir = $projectRoot . DIRECTORY_SEPARATOR . 'Assets' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . $folder . DIRECTORY_SEPARATOR;

    // Crear carpeta si no existe
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            return false;
        }
    }

    $destination = $uploadDir . $uniqueName;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return $uniqueName;
    }

    return false;
}


// Eliminar archivo de forma segura
function deleteFile(string $filePath): bool
{
    if (empty($filePath)) return false;

    $file = "Assets/images/uploads/" . $filePath;
    if (file_exists($file) && is_file($file)) {
        return unlink($file);
    }

    return false;
}

// Limpia cadenas de forma básica
function strClean(string $strCadena): string
{
    $string = preg_replace(['/^\s+|\s+$/', '/\s+/'], ['', ' '], $strCadena);
    $string = stripslashes($string);
    $string = str_ireplace(
        [
            "<script>",
            "</script>",
            "<script src>",
            "<script type=>",
            "SELECT * FROM",
            "DELETE FROM",
            "INSERT INTO",
            "SELECT COUNT(*) FROM",
            "DROP TABLE",
            "OR '1'='1'",
            "OR \"1\"=\"1\"",
            "OR ´1´=´1´",
            "is NULL; --",
            "LIKE '",
            "LIKE \"",
            "LIKE ´",
            "OR 'a'='a'",
            "OR \"a\"=\"a\"",
            "OR ´a´=´a'",
            "--",
            "^",
            "[",
            "]",
            "=="
        ],
        "",
        $string
    );
    return $string;
}

// Genera contraseña segura
function passGenerator(int $length = 10): string
{
    $chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz1234567890";
    $pass = "";
    $max = strlen($chars) - 1;
    for ($i = 0; $i < $length; $i++) {
        $pass .= $chars[random_int(0, $max)];
    }
    return $pass;
}

// Genera token seguro
function token(): string
{
    return bin2hex(random_bytes(16)) . '-' . bin2hex(random_bytes(16));
}

// Formato monetario
function formatMoney(float $cantidad): string
{
    return number_format($cantidad, 2, Config::FORMAT['decimal'], Config::FORMAT['thousand']);
}

function validarLicenciaGlobal()
{
    $ci = new LicenciasModel(); // o como instancias tu modelo
    $idUsuario = $_SESSION['idUser'] ?? 0;

    if ($idUsuario <= 0) return false;

    $tieneLicencia = $ci->tieneLicenciaActiva($idUsuario);
    if (!$tieneLicencia) {
        // Bloquear acceso
        echo json_encode([
            'status' => false,
            'msg' => 'Tu licencia ha expirado. Contacta con el administrador.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    return true;
}
