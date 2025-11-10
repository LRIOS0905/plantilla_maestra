<?php
class Logout
{
    public function __construct()
    {
        // 🔹 Limpiar todas las variables de sesión
        $_SESSION = [];

        // 🔹 Destruir la sesión
        session_destroy();

        // 🔹 Limpiar la cookie de sesión del navegador
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        // 🔹 Redirigir a login
        header('Location: ' . base_url() . '/login');
        exit();
    }
}
