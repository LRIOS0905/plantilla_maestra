<?php
// ---------------------------
// Configuración básica
// ---------------------------
require_once(__DIR__ . "/Config/Config.php");
require_once(__DIR__ . "/Helpers/Helpers.php");

// ---------------------------
// Clases base del MVC
// ---------------------------
require_once(__DIR__ . "/Libraries/Core/Views.php");
require_once(__DIR__ . "/Libraries/Core/Controllers.php");

// ---------------------------
// Autoload de modelos
// ---------------------------
require_once(__DIR__ . "/Libraries/Core/Autoload.php");

// ---------------------------
// Capturar URL
// ---------------------------
$url = !empty($_GET['url']) ? $_GET['url'] : 'dashboard';
$arrUrl = explode("/", $url);

$controller = ucfirst($arrUrl[0]);                      // Controlador
$method     = !empty($arrUrl[1]) ? $arrUrl[1] : 'index'; // Método por defecto
$params     = !empty($arrUrl[2]) ? array_slice($arrUrl, 2) : []; // Parámetros

// ---------------------------
// Rutas especiales
// ---------------------------

// Logout
if($controller === "Logout"){
    require_once(__DIR__ . "/Controllers/Logout.php");
    $logout = new Logout();
    exit();
}

// ---------------------------
// Controladores normales
// ---------------------------
$controllerFile = __DIR__ . "/Controllers/$controller.php";

if(file_exists($controllerFile)){
    require_once($controllerFile);
    $controllerObj = new $controller();

    if(method_exists($controllerObj, $method)){
        call_user_func_array([$controllerObj, $method], $params);
    } else {
        // Método no encontrado → Error 404
        require_once(__DIR__ . "/Controllers/Errors.php");
        $notFound = new Errors();
        $notFound->notFound("Método '$method' no encontrado en '$controller'");
    }

} else {
    // Controlador no encontrado → Error 404
    require_once(__DIR__ . "/Controllers/Errors.php");
    $notFound = new Errors();
    $notFound->notFound("Controlador '$controller' no encontrado");
}