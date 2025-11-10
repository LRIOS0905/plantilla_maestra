<?php

/**
 * Class LicenciasModel
 *
 * @extends Mysql
 *
 * @method array select(string $sql, array $params = []) Realiza una consulta de un solo registro
 * @method array select_all(string $sql, array $params = []) Realiza consultas múltiples registros
 * @method int insert(string $sql, array $params = []) Inserta un registro y devuelve el ID
 * @method bool update(string $sql, array $params = []) Actualiza registros
 * @method bool delete(string $sql, array $params = []) Elimina registros
 */
class LicenciasModel extends Mysql
{
    private int $idLicencia;
    private string $nombre;
    private string $descripcion;
    private int $duracion;
    private int $status;

    public function __construct()
    {
        parent::__construct();
    }

    // ========================
    // LICENCIAS
    // ========================
    public function selectLicencias(): array
    {
        $this->actualizarLicenciasVencidas();
        $sql = "SELECT * FROM licencias WHERE status != 0";
        return $this->select_all($sql);
    }

    public function selectLicencia(int $idlicencia): array
    {
        $sql = "SELECT * FROM licencias WHERE idlicencia = ?";
        return $this->select($sql, [$idlicencia]);
    }

    public function insertLicencia(string $nombre, string $descripcion, int $duracion, int $status, array $usuarios = [])
    {
        $this->duracion = $duracion;

        $sqlCheck = "SELECT * FROM licencias WHERE nombre = ?";
        if (!empty($this->select_all($sqlCheck, [$nombre]))) return "exist";

        $sqlInsert = "INSERT INTO licencias(nombre, descripcion, duracion, status) VALUES (?, ?, ?, ?)";
        $idInsert = $this->insert($sqlInsert, [$nombre, $descripcion, $duracion, $status]);

        if ($idInsert > 0 && !empty($usuarios)) $this->assignUsuarios($idInsert, $usuarios);

        return $idInsert;
    }

    /**
     * Inserta o actualiza la licencia del sistema
     */
    public function guardarLicenciaSistema(string $nombre, string $descripcion, string $fecha_expiracion)
    {
        // Revisar si ya existe
        $sqlCheck = "SELECT * FROM licencia_sistema LIMIT 1";
        $exist = $this->select($sqlCheck);

        if ($exist) {
            // Actualizar
            $sqlUpdate = "UPDATE licencia_sistema SET nombre = ?, descripcion = ?, fecha_expiracion = ?, estado = 'activa' WHERE id = ?";
            return $this->update($sqlUpdate, [$nombre, $descripcion, $fecha_expiracion, $exist['id']]);
        } else {
            // Insertar
            $sqlInsert = "INSERT INTO licencia_sistema(nombre, descripcion, fecha_expiracion, estado) VALUES (?, ?, ?, 'activa')";
            return $this->insert($sqlInsert, [$nombre, $descripcion, $fecha_expiracion]);
        }
    }


    public function updateLicencia(int $idlicencia, string $nombre, string $descripcion, int $duracion, int $status, array $usuarios = [])
    {
        $this->duracion = $duracion;

        $sqlCheck = "SELECT * FROM licencias WHERE nombre = ? AND idlicencia != ?";
        if (!empty($this->select_all($sqlCheck, [$nombre, $idlicencia]))) return "exist";

        $sqlUpdate = "UPDATE licencias SET nombre = ?, descripcion = ?, duracion = ?, status = ? WHERE idlicencia = ?";
        $res = $this->update($sqlUpdate, [$nombre, $descripcion, $duracion, $status, $idlicencia]);

        if (!empty($usuarios)) $this->assignUsuarios($idlicencia, $usuarios);

        return $res;
    }

    public function deleteLicencia(int $idlicencia)
    {
        $sqlCheck = "SELECT COUNT(*) as total FROM usuario_licencia WHERE idlicencia = ?";
        $result = $this->select($sqlCheck, [$idlicencia]);

        if (!empty($result) && intval($result['total']) > 0) return "exist";

        $sqlDelete = "DELETE FROM licencias WHERE idlicencia = ?";
        $deleteResult = $this->delete($sqlDelete, [$idlicencia]);

        return $deleteResult ? "ok" : "error";
    }

    private function assignUsuarios(int $idlicencia, array $usuarios)
    {
        $sqlDelete = "DELETE FROM usuario_licencia WHERE idlicencia = ?";
        $this->delete($sqlDelete, [$idlicencia]);

        $sqlInsert = "INSERT INTO usuario_licencia(idusuario, idlicencia, fecha_expiracion, status) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL ? DAY), 1)";
        foreach ($usuarios as $idpersona) {
            $this->insert($sqlInsert, [$idpersona, $idlicencia, $this->duracion]);
        }
    }

    public function selectLicenciaUsuario(int $idUsuario): array
    {
        if ($idUsuario === 1) return ['activa' => true, 'licencias' => []];

        $sql = "SELECT ul.*, l.nombre, l.duracion, l.status
                FROM usuario_licencia ul
                INNER JOIN licencias l ON ul.idlicencia = l.idlicencia
                WHERE ul.idusuario = ? AND l.status = 1";

        $res = $this->select_all($sql, [$idUsuario]);
        $activa = false;
        $fechaHoy = date('Y-m-d');

        foreach ($res as $lic) {
            if ($lic['fecha_expiracion'] >= $fechaHoy) {
                $activa = true;
                break;
            }
        }

        return ['activa' => $activa, 'licencias' => $res ?? []];
    }

    // ========================
    // LICENCIA GLOBAL
    // ========================
    public function tieneLicenciaActiva(int $idUsuario = null): bool
    {
        // Si el usuario es el administrador (id 1), nunca se bloquea
        if ($idUsuario === 1) {
            return true;
        }

        $sql = "SELECT * FROM licencia_sistema WHERE estado = 'activa' AND fecha_expiracion >= CURDATE() LIMIT 1";
        $res = $this->select($sql);

        return !empty($res);
    }

    /**
     * Devuelve información de la licencia global
     */
    public function getLicenciaGlobal(): array
    {
        $sql = "SELECT * FROM licencia_sistema ORDER BY id DESC LIMIT 1";
        $res = $this->select($sql);
        return $res ?? [];
    }


    // ========================
    // UTILIDADES
    // ========================
    public function actualizarLicenciasVencidas()
    {
        $sql = "UPDATE usuario_licencia SET status = 0 WHERE fecha_expiracion < NOW() AND status = 1";
        return $this->update($sql, []);
    }

    public function selectAsignaciones(int $idLicencia): array
    {
        $sql = "SELECT p.idpersona AS idusuario,
                       CONCAT(p.nombres, ' ', p.apellidos) AS usuario,
                       l.nombre AS licencia,
                       DATE(ul.fecha_asignacion) AS fecha_asignacion,
                       DATE(ul.fecha_expiracion) AS fecha_expiracion,
                       ul.status
                  FROM usuario_licencia ul
                  INNER JOIN persona p ON p.idpersona = ul.idusuario
                  INNER JOIN licencias l ON l.idlicencia = ul.idlicencia
                 WHERE ul.idlicencia = ?
                 ORDER BY ul.fecha_expiracion DESC";

        return $this->select_all($sql, [$idLicencia]);
    }

    public function selectUsuariosByLicencia(int $idlicencia): array
    {
        $sql = "SELECT CONCAT(p.nombres, ' ', p.apellidos) AS nombre_completo,
                       ul.fecha_expiracion,
                       ul.status
                  FROM usuario_licencia ul
                  INNER JOIN persona p ON ul.idusuario = p.idpersona
                 WHERE ul.idlicencia = ?";

        return $this->select_all($sql, [$idlicencia]);
    }

    public function eliminarLicenciaVencida(int $idUsuario, int $idLicencia)
    {
        $sql = "DELETE FROM usuario_licencia WHERE idusuario = ? AND idlicencia = ?";
        return $this->delete($sql, [$idUsuario, $idLicencia]);
    }

    public function eliminarLicencia(int $idUsuario, int $idLicencia)
    {
        $sql = "DELETE FROM usuario_licencia WHERE idusuario = ? AND idlicencia = ?";
        return $this->delete($sql, [$idUsuario, $idLicencia]);
    }

    // Extender licencia
    public function extenderLicencia(int $idlicencia, int $dias, int $usuario_id)
    {
        $sql = "UPDATE licencias 
            SET fecha_expiracion = DATE_ADD(fecha_expiracion, INTERVAL ? DAY)
            WHERE idlicencia = ?";
        $res = $this->update($sql, [$dias, $idlicencia]);

        if ($res) {
            // Registrar en historial
            $sqlHist = "INSERT INTO licencias_historial(idlicencia, dias_agregados, usuario_id) VALUES (?, ?, ?)";
            $this->insert($sqlHist, [$idlicencia, $dias, $usuario_id]);
        }

        return $res ? ['status' => true, 'msg' => 'Licencia extendida correctamente.']
            : ['status' => false, 'msg' => 'Error al renovar la licencia.'];
    }

    // Obtener historial de una licencia
    public function getHistorialLicencia(int $idlicencia): array
    {
        $sql = "SELECT lh.*, CONCAT(p.nombres, ' ', p.apellidos) AS usuario 
            FROM licencias_historial lh
            INNER JOIN persona p ON lh.usuario_id = p.idpersona
            WHERE lh.idlicencia = ?
            ORDER BY lh.fecha_cambio DESC";
        return $this->select_all($sql, [$idlicencia]);
    }
}
