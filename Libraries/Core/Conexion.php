<?php
require_once './Config/Config.php';

class Conexion
{
    private PDO $conect;

    public function __construct()
    {
        $db = Config::DB;
        $dsn = "mysql:host={$db['host']};dbname={$db['name']};charset={$db['charset']}";
        try {
            $this->conect = new PDO($dsn, $db['user'], $db['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);
        } catch (PDOException $e) {
            // Registrar error en log y mostrar mensaje genérico
            error_log($e->getMessage(), 3, __DIR__ . '/../logs/db_errors.log');
            die("Error de conexión a la base de datos");
        }
    }

    // Método clásico para obtener la conexión
    public function conect(): PDO
    {
        return $this->conect;
    }
}
