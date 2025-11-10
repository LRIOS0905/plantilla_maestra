<?php
class LoginModel extends Mysql
{
    private $intIdUsuario;
    private $strUsuario;
    private $strPassword;
    private $strToken;

    public function __construct()
    {
        parent::__construct();
    }

    // ---------------- Login de usuario ----------------
    public function loginUser(string $usuario, string $password)
    {
        $this->strUsuario = $usuario;
        $this->strPassword = $password;

        $sql = "SELECT idpersona, password, status FROM persona WHERE email_user = ? AND status != 0";
        $request = $this->select($sql, [$this->strUsuario]);

        if (!empty($request) && password_verify($this->strPassword, $request['password'])) {
            unset($request['password']); // por seguridad
            return $request;
        }
        return [];
    }

    // ---------------- Genera sesión del usuario ----------------
    public function sessionLogin(int $iduser)
    {
        $this->intIdUsuario = $iduser;

        $sql = "SELECT p.idpersona,
                       p.identificacion,
                       p.nombres,
                       p.apellidos,
                       p.telefono,
                       p.email_user,
                       p.nit,
                       p.nombrefiscal,
                       p.direccionfiscal,
                       r.idrol,
                       r.nombrerol,
                       p.img_user,
                       p.status
                FROM persona p
                INNER JOIN rol r ON p.rolid = r.idrol
                WHERE p.idpersona = ?";
        $request = $this->select($sql, [$this->intIdUsuario]);

        $_SESSION['userData'] = $request;
        return $request;
    }

    // ---------------- Obtener usuario por email ----------------
    public function getUserEmail(string $strEmail)
    {
        $sql = "SELECT idpersona,nombres,apellidos,status FROM persona WHERE email_user = ? AND status = 1";
        return $this->select($sql, [$strEmail]);
    }

    // ---------------- Guardar token de recuperación ----------------
    public function setTokenUser(int $idpersona, string $token)
    {
        $sql = "UPDATE persona SET token = ? WHERE idpersona = ?";
        return $this->update($sql, [$token, $idpersona]);
    }

    // ---------------- Obtener usuario por email y token ----------------
    public function getUsuario(string $email, string $token)
    {
        $sql = "SELECT idpersona FROM persona WHERE email_user = ? AND token = ? AND status = 1";
        return $this->select($sql, [$email, $token]);
    }

    // ---------------- Actualizar contraseña ----------------
    public function insertPassword(int $idPersona, string $password)
    {
        $hashPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE persona SET password = ?, token = '' WHERE idpersona = ?";
        return $this->update($sql, [$hashPassword, $idPersona]);
    }

    public function getUserById($idUser)
    {
        $sql = "SELECT idpersona, password FROM persona WHERE idpersona = ?";
        $request = $this->select($sql, [$idUser]);
        return $request;
    }

    public function getFechaLicencia()
    {
        $sql = "SELECT fecha_expiracion FROM licencias WHERE estado = 1 LIMIT 1";
        $request = $this->select($sql);
        return $request;
    }
}
