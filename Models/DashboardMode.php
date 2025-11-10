<?php

// Asumo que tu clase base 'Mysql' ya está disponible
class DashboardModel extends Mysql
{
    // No necesitamos propiedades privadas para ID o datos específicos ya que solo consultamos resúmenes

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Obtiene los contadores principales del dashboard (Usuarios, Roles, Permisos, Alertas).
     * @return array Un array asociativo con los contadores.
     */
    public function getDashboardStats(): array
    {
        // 💡 Consulta para Usuarios (Asumo 'usuario' es la tabla y 'status != 0' es activo)
        $sqlUsuarios = "SELECT COUNT(idusuario) as totalUsuarios FROM usuario WHERE status != 0";
        $dataUsuarios = $this->select($sqlUsuarios);

        // 💡 Consulta para Roles (Asumo 'rol' es la tabla y 'status != 0' es activo)
        $sqlRoles = "SELECT COUNT(idrol) as totalRoles FROM rol WHERE status != 0";
        $dataRoles = $this->select($sqlRoles);

        // 💡 Consulta para Permisos (Asumo 'permiso' es la tabla)
        $sqlPermisos = "SELECT COUNT(idpermiso) as totalPermisos FROM permiso";
        $dataPermisos = $this->select($sqlPermisos);

        // 💡 Consulta para Alertas (Necesitas una tabla de log/auditoría. Aquí simulamos 'log_auditoria')
        // Consideramos 'Alertas' como eventos críticos/pendientes no vistos.
        $sqlAlertas = "SELECT COUNT(id) as totalAlertas FROM log_auditoria WHERE nivel = 'Critico' AND visto = 0";
        $dataAlertas = $this->select($sqlAlertas);

        // Combinamos los resultados en una única respuesta
        return [
            'totalUsuarios' => $dataUsuarios['totalUsuarios'] ?? 0,
            'totalRoles'    => $dataRoles['totalRoles'] ?? 0,
            'totalPermisos' => $dataPermisos['totalPermisos'] ?? 0,
            'totalAlertas'  => $dataAlertas['totalAlertas'] ?? 0,
        ];
    }

    /**
     * Obtiene el feed de actividad reciente (simulando una tabla de log o auditoría).
     * @param int $limit El número máximo de actividades a mostrar.
     * @return array Array de objetos con la actividad.
     */
    public function getRecentActivity(int $limit = 5): array
    {
        // 💡 Nota: Asegúrate de tener una tabla 'log_auditoria' con columnas: 'fecha', 'descripcion', 'icono', 'color'
        $sql = "SELECT DATE_FORMAT(fecha, '%d-%m-%Y %H:%i') as fecha, descripcion, icono, color 
                FROM log_auditoria 
                ORDER BY fecha DESC 
                LIMIT ?";

        // Usamos la consulta preparada con el límite
        return $this->select_all($sql, [$limit]);
    }

    // ... dentro de class DashboardModel extends Mysql ...

    /**
     * Obtiene el conteo de usuarios creados/activos por mes en el último año.
     * Esto será llamado por AJAX y servirá para actualizar la gráfica.
     * @return array Array con las etiquetas (meses) y los datos (cantidades).
     */
    public function getUsuariosChartData(): array
    {
        // 💡 Consulta de Agregación: Cuenta usuarios agrupados por mes.
        // Asumo que tu tabla 'usuario' tiene una columna 'datecreated'.
        $sql = "SELECT 
                    MONTH(datecreated) AS mes_numero,
                    DATE_FORMAT(datecreated, '%b') AS mes_etiqueta,
                    COUNT(idusuario) AS total
                FROM usuario
                WHERE YEAR(datecreated) = YEAR(CURDATE()) -- Solo el año actual
                AND status != 0 -- Usuarios activos
                GROUP BY mes_numero, mes_etiqueta
                ORDER BY mes_numero ASC";

        $data = $this->select_all($sql);

        $labels = [];
        $values = [];

        // Formatear los datos para Chart.js
        foreach ($data as $row) {
            $labels[] = $row['mes_etiqueta'];
            $values[] = $row['total'];
        }

        return [
            'labels' => $labels,
            'values' => $values
        ];
    }

    // ... fin de class DashboardModel ...
}
