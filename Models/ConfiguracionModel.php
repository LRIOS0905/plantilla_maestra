<?php
class ConfiguracionModel extends Mysql
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Obtener configuración principal
     * @return array|false
     */
    public function getConfiguracion()
    {
        $sql = "SELECT nombre, correo, telefono, direccion, logo, favicon 
                FROM configuracion 
                WHERE id = 1 LIMIT 1";
        return $this->select($sql);
    }

    /**
     * Actualizar datos generales (sin logo ni favicon)
     * @param string $nombre
     * @param string $correo
     * @param string $telefono
     * @param string $direccion
     * @return bool
     */
    public function updateConfiguracion($nombre, $correo, $telefono, $direccion)
    {
        $sql = "UPDATE configuracion 
                SET nombre = ?, correo = ?, telefono = ?, direccion = ?
                WHERE id = 1";
        $arrData = [$nombre, $correo, $telefono, $direccion];
        $request = $this->update($sql, $arrData);
        return $request ? true : false;
    }

    /**
     * Actualizar logo y favicon
     * @param string $logo
     * @param string $favicon
     * @return bool
     */
    public function updateLogoFavicon($logo, $favicon)
    {
        $sql = "UPDATE configuracion 
                SET logo = ?, favicon = ?
                WHERE id = 1";
        $arrData = [$logo, $favicon];
        $request = $this->update($sql, $arrData);
        return $request ? true : false;
    }
}