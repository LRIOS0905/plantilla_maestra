<?php
class Views
{
    public function getView(object $controller, string $view, mixed $data = "")
    {
        $controllerName = get_class($controller);

        if ($controllerName === "Home") {
            $viewPath = "Views/{$view}.php";
        } else {
            $viewPath = "Views/{$controllerName}/{$view}.php";
        }

        // Verificar que el archivo exista
        if (file_exists($viewPath)) {
            require_once($viewPath);
        } else {
            // Cargar vista de error si no existe
            require_once("Views/Template/error.php");
        }
    }

    // Dentro de la clase Views { ... }

    /**
     * Carga una vista específica y devuelve su contenido como una cadena (string).
     * Útil para generar contenido que será usado por librerías de terceros (como Dompdf).
     * @param object $controller Instancia del controlador que llama.
     * @param string $view Nombre de la vista a cargar.
     * @param array $data Datos a pasar a la vista.
     * @return string Contenido HTML renderizado.
     */
    public function getHtmlView($controller, $view, $data = "")
    {
        // Obtener la ruta del módulo (ej: Tecnicos)
        $controllerName = get_class($controller);

        // Ruta de la vista específica del módulo (ej: Views/Tecnicos/reporte.php)
        $viewPath = "Views/" . $controllerName . "/" . $view . ".php";

        if (file_exists($viewPath)) {
            // Iniciar el buffer de salida para capturar el contenido
            ob_start();

            // Pasar los datos a la vista
            require_once($viewPath);

            // Obtener el contenido del buffer y limpiarlo
            $html = ob_get_clean();
            return $html;
        } else {
            // Manejo de error si la vista no existe
            return "Error: View file not found: " . $viewPath;
        }
    }
}
