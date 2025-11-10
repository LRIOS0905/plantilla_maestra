<?php

class UsuariosModel extends Mysql
{
    private $intIdUsuario;
    private $strIdentificacion;
    private $strNombre;
    private $strApellido;
    private $intTelefono;
    private $strEmail;
    private $strPassword;
    private $intTipoId;
    private $intStatus;
    private $strNit;
    private $imgPerfil;
    private $strNomFiscal;
    private $strDirFiscal;

    public function __construct()
    {
        parent::__construct();
    }

    // Insertar nuevo usuario (con foto)
    public function insertUsuario(
        string $identificacion,
        string $nombre,
        string $apellido,
        int $telefono,
        string $email,
        string $password,
        int $tipoid,
        int $status,
        string $foto
    ) {
        $this->strIdentificacion = $identificacion;
        $this->strNombre = $nombre;
        $this->strApellido = $apellido;
        $this->intTelefono = $telefono;
        $this->strEmail = $email;
        $this->strPassword = password_hash($password, PASSWORD_DEFAULT);
        $this->intTipoId = $tipoid;
        $this->intStatus = $status;
        $this->imgPerfil = $foto;

        // Validar si ya existe correo o identificación
        $sql = "SELECT * FROM persona WHERE email_user = ? OR identificacion = ?";
        $request = $this->select_all($sql, [$this->strEmail, $this->strIdentificacion]);

        if (empty($request)) {
            $query_insert = "INSERT INTO persona(identificacion,nombres,apellidos,telefono,email_user,password,rolid,status,img_user) 
                             VALUES(?,?,?,?,?,?,?,?,?)";
            $arrData = [
                $this->strIdentificacion,
                $this->strNombre,
                $this->strApellido,
                $this->intTelefono,
                $this->strEmail,
                $this->strPassword,
                $this->intTipoId,
                $this->intStatus,
                $this->imgPerfil
            ];
            return $this->insert($query_insert, $arrData);
        } else {
            return "exist";
        }
    }

    // Obtener todos los usuarios
    public function selectUsuarios()
    {
        $whereAdmin = ($_SESSION['idUser'] != 1) ? " AND p.idpersona != 1 " : "";
        $sql = "SELECT p.idpersona,p.identificacion,p.nombres,p.apellidos,p.telefono,p.email_user,p.status,
                       p.img_user, r.idrol,r.nombrerol
                FROM persona p
                INNER JOIN rol r ON p.rolid = r.idrol
                WHERE p.status != 0 " . $whereAdmin;
        return $this->select_all($sql);
    }

    // Obtener un usuario
    public function selectUsuario(int $idpersona)
    {
        $sql = "SELECT p.idpersona,p.identificacion,p.nombres,p.apellidos,p.telefono,p.email_user,
                       p.nit,p.nombrefiscal,p.direccionfiscal,
                       r.idrol,r.nombrerol,p.img_user,p.status,
                       DATE_FORMAT(p.datecreated, '%d-%m-%Y') as fechaRegistro
                FROM persona p
                INNER JOIN rol r ON p.rolid = r.idrol
                WHERE p.idpersona = ?";
        return $this->select($sql, [$idpersona]);
    }

    // Actualizar usuario (con foto)
    public function updateUsuario(
        int $idUsuario,
        string $identificacion,
        string $nombre,
        string $apellido,
        int $telefono,
        string $email,
        string $password = "",
        int $tipoid,
        int $status,
        string $foto,
        bool $fotoRemoved = false
    ) {
        // Validar duplicados de email o identificación
        $sql = "SELECT * FROM persona 
            WHERE (email_user = ? AND idpersona != ?) 
               OR (identificacion = ? AND idpersona != ?)";
        $request = $this->select_all($sql, [$email, $idUsuario, $identificacion, $idUsuario]);
        if (!empty($request)) return "exist";

        // ----------------------------
        // Manejo de la foto (robusto)
        // ----------------------------
        if ($fotoRemoved) {
            // Si se eliminó manualmente, usamos portada_perfil.png
            $foto = 'portada_perfil.png';
        } elseif (empty($foto)) {
            // Si no se envió ninguna foto, verificamos si hay una actual
            $current = $this->select("SELECT img_user FROM persona WHERE idpersona = ?", [$idUsuario]);
            if (!empty($current)) {
                $foto = $current['img_user'] ?: 'portada_perfil.png';
            } else {
                $foto = 'portada_perfil.png';
            }
        }


        // Preparar los datos para la actualización
        $arrData = [$identificacion, $nombre, $apellido, $telefono, $email];

        $sqlUpdate = "UPDATE persona SET identificacion=?, nombres=?, apellidos=?, telefono=?, email_user=?";

        // Solo actualizar la contraseña si se envió
        if (!empty($password)) {
            // Hashear la contraseña antes de guardar
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $sqlUpdate .= ", password=?";
            $arrData[] = $hashedPassword;
        }

        $sqlUpdate .= ", rolid=?, status=?, img_user=? WHERE idpersona=?";
        $arrData[] = $tipoid;
        $arrData[] = $status;
        $arrData[] = $foto;
        $arrData[] = $idUsuario;

        return $this->update($sqlUpdate, $arrData);
    }


    // Eliminar usuario (soft delete)
    public function deleteUsuario(int $idpersona)
    {
        $sql = "UPDATE persona SET status=? WHERE idpersona=?";
        return $this->update($sql, [0, $idpersona]);
    }

    // Actualizar solo foto de perfil
    public function updatePhotoPerfil(int $idUsuario, string $photo_perfil)
    {
        $sql = "UPDATE persona SET img_user=? WHERE idpersona=?";
        return $this->update($sql, [$photo_perfil, $idUsuario]);
    }

    // Actualizar datos fiscales
    public function updateDataFiscal(int $idUsuario, string $strNit, string $strNomFiscal, string $strDirFiscal)
    {
        $sql = "UPDATE persona SET nit=?, nombrefiscal=?, direccionfiscal=? WHERE idpersona=?";
        return $this->update($sql, [$strNit, $strNomFiscal, $strDirFiscal, $idUsuario]);
    }

    // Actualizar perfil general (sin rol y estado)
    public function updatePerfil(
        int $idUsuario,
        string $identificacion,
        string $nombre,
        string $apellido,
        int $telefono,
        string $password = ""
    ) {
        // Base de datos a actualizar
        $arrData = [$identificacion, $nombre, $apellido, $telefono];
        $sqlUpdate = "UPDATE persona SET identificacion=?, nombres=?, apellidos=?, telefono=?";

        // Si viene nueva contraseña, la hasheamos aquí
        if (!empty($password)) {
            $passwordHashed = password_hash($password, PASSWORD_DEFAULT);
            $sqlUpdate .= ", password=?";
            $arrData[] = $passwordHashed;
        }

        // Filtro por el usuario
        $sqlUpdate .= " WHERE idpersona=?";
        $arrData[] = $idUsuario;

        // Ejecutar actualización
        return $this->update($sqlUpdate, $arrData);
    }

    // Obtener usuarios activos (solo los que se pueden asignar)
    public function selectUsuariosActivos()
    {
        $sql = "SELECT idpersona, nombres, apellidos 
                FROM persona 
                WHERE status = 1 
                ORDER BY nombres ASC";
        return $this->select_all($sql);
    }

    public function selectDuracionLicencia(int $idLicencia)
    {
        $sql = "SELECT duracion FROM licencias WHERE idlicencia = $idLicencia AND status != 0";
        return $this->select($sql);
    }
}
