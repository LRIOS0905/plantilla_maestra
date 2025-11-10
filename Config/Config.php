<?php
class Config
{
    // URL base de la aplicación
    const BASE_URL = "http://localhost/plantilla_maestra";

    // Zona horaria
    const TIMEZONE = 'America/Managua';

    // Configuración de la base de datos
    const DB = [
        'host' => 'localhost',
        'name' => 'bd_plantilla_maestra',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4'
    ];

    // Formatos
    const FORMAT = [
        'decimal' => '.',
        'thousand' => ',',
        'money' => 'C$'
    ];

    // Información de la empresa
    const COMPANY = "Secury Tech Services";
}

// Aplicar zona horaria
date_default_timezone_set(Config::TIMEZONE);

// =========================
// SESIÓN SEGURA GLOBAL
// =========================
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.gc_maxlifetime', 7200); // Sesión válida 2 horas
    session_set_cookie_params(7200);         // Cookie 2 horas
    session_start();
    if (!isset($_SESSION['initiated'])) {
        session_regenerate_id(true);
        $_SESSION['initiated'] = true;
    }
}