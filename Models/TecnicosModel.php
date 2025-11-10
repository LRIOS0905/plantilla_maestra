<?php

class TecnicosModel extends Mysql
{
    // Propiedades de la clase (para almacenar los datos del técnico)
    private int $idTecnico;
    private string $nombre;
    private string $cedula;
    private string $telefono;
    private string $tecnologia;
    private int $status;
    // Nuevas propiedades para las rutas de imágenes
    private string $imgPerfil;
    private string $imgCedula;

    public function __construct()
    {
        parent::__construct();
    }

    // =========================
    // 1. SELECT ALL: Obtener todos los técnicos activos (NO NECESITA CAMBIOS MAYORES AQUÍ)
    // =========================
    public function selectTecnicos(): array
    {
        // Traer todos los técnicos cuyo status sea 1 (Activo)
        // No traemos las imágenes en el listado principal para optimizar la carga.
        $sql = "SELECT id_tecnico, nombre, cedula, telefono, tecnologia, status 
                FROM tecnicos 
                WHERE status != 0";

        return $this->select_all($sql);
    }

    // =========================
    // 2. SELECT ONE: Obtener un técnico por ID (AÑADIR CAMPOS DE IMAGEN)
    // =========================
    public function selectTecnico(int $idtecnico): array
    {
        $this->idTecnico = $idtecnico;
        // Agregamos img_perfil y img_cedula a la consulta SELECT
        $sql = "SELECT id_tecnico, nombre, cedula, telefono, tecnologia, status, img_perfil, img_cedula, fecha_creacion 
                FROM tecnicos 
                WHERE id_tecnico = ?";

        return $this->select($sql, [$this->idTecnico]);
    }

    // =========================
    // 3. INSERT: Insertar un nuevo técnico (AÑADIR PARÁMETROS DE IMAGEN)
    // =========================
    public function insertTecnico(string $nombre, string $cedula, string $telefono, string $tecnologia, int $status, string $imgPerfil, string $imgCedula)
    {
        $this->nombre = $nombre;
        $this->cedula = $cedula;
        $this->telefono = $telefono;
        $this->tecnologia = $tecnologia;
        $this->status = $status;
        // Asignar nuevas propiedades
        $this->imgPerfil = $imgPerfil;
        $this->imgCedula = $imgCedula;

        // Validar que la cédula (identificación) no exista (clave única)
        $sqlCheck = "SELECT cedula FROM tecnicos WHERE cedula = ?";
        $exists = $this->select_all($sqlCheck, [$this->cedula]);

        if (!empty($exists)) return "exist";

        // Añadir las columnas img_perfil y img_cedula y sus valores (?) a la consulta
        $sqlInsert = "INSERT INTO tecnicos (nombre, cedula, telefono, tecnologia, status, img_perfil, img_cedula) 
                      VALUES (?, ?, ?, ?, ?, ?, ?)";

        $arrData = [
            $this->nombre,
            $this->cedula,
            $this->telefono,
            $this->tecnologia,
            $this->status,
            $this->imgPerfil, // Nuevo
            $this->imgCedula  // Nuevo
        ];

        return $this->insert($sqlInsert, $arrData);
    }

    // =========================
    // 4. UPDATE: Actualizar datos de un técnico (AÑADIR PARÁMETROS DE IMAGEN)
    // =========================
    public function updateTecnico(int $idtecnico, string $nombre, string $cedula, string $telefono, string $tecnologia, int $status, string $imgPerfil, string $imgCedula)
    {
        $this->idTecnico = $idtecnico;
        $this->nombre = $nombre;
        $this->cedula = $cedula;
        $this->telefono = $telefono;
        $this->tecnologia = $tecnologia;
        $this->status = $status;
        // Asignar nuevas propiedades
        $this->imgPerfil = $imgPerfil;
        $this->imgCedula = $imgCedula;

        // Validar que la cédula no se repita en OTRO técnico
        $sqlCheck = "SELECT cedula FROM tecnicos WHERE cedula = ? AND id_tecnico != ?";
        $exists = $this->select_all($sqlCheck, [$this->cedula, $this->idTecnico]);

        if (!empty($exists)) return "exist";

        // Añadir las columnas img_perfil = ? y img_cedula = ? a la cláusula SET
        $sqlUpdate = "UPDATE tecnicos 
                      SET nombre = ?, cedula = ?, telefono = ?, tecnologia = ?, status = ?, img_perfil = ?, img_cedula = ?
                      WHERE id_tecnico = ?";

        $arrData = [
            $this->nombre,
            $this->cedula,
            $this->telefono,
            $this->tecnologia,
            $this->status,
            $this->imgPerfil, // Nuevo
            $this->imgCedula, // Nuevo
            $this->idTecnico
        ];

        $result = $this->update($sqlUpdate, $arrData);

        return $result ? "ok" : 0;
    }

    // =========================
    // 5. DELETE: Eliminación lógica (cambio de status a 0)
    // =========================
    public function deleteTecnico(int $idtecnico)
    {
        $this->idTecnico = $idtecnico;

        // Validar si el técnico tiene asignaciones pendientes
        $sqlCheck = "SELECT * FROM asignaciones WHERE id_tecnico = ? AND estado_asignacion = 'Pendiente'";
        $exists = $this->select_all($sqlCheck, [$this->idTecnico]);

        if (!empty($exists)) return "exist";

        $sqlDelete = "UPDATE tecnicos SET status = 0 WHERE id_tecnico = ?";

        return $this->update($sqlDelete, [$this->idTecnico]) ? "ok" : "error";
    }
}
