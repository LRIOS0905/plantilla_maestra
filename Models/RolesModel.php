<?php

class RolesModel extends Mysql
{
    private int $idRol;
    private string $rol;
    private string $descripcion;
    private int $status;

    public function __construct()
    {
        parent::__construct();
    }

    public function selectRoles(): array
    {
        $whereAdmin = $_SESSION['idUser'] != 1 ? " AND idrol != 1" : "";
        $sql = "SELECT * FROM rol WHERE status != 0" . $whereAdmin;
        return $this->select_all($sql);
    }

    public function selectRol(int $idrol): array
    {
        $this->idRol = $idrol;
        $sql = "SELECT * FROM rol WHERE idrol = ?";
        return $this->select($sql, [$this->idRol]);
    }

    public function insertRol(string $rol, string $descripcion, int $status)
    {
        $this->rol = $rol;
        $this->descripcion = $descripcion;
        $this->status = $status;

        $sqlCheck = "SELECT * FROM rol WHERE nombrerol = ?";
        $exists = $this->select_all($sqlCheck, [$this->rol]);

        if (!empty($exists)) return "exist";

        $sqlInsert = "INSERT INTO rol (nombrerol, descripcion, status) VALUES (?, ?, ?)";
        return $this->insert($sqlInsert, [$this->rol, $this->descripcion, $this->status]);
    }

    public function updateRol(int $idrol, string $rol, string $descripcion, int $status)
    {
        $this->idRol = $idrol;
        $this->rol = $rol;
        $this->descripcion = $descripcion;
        $this->status = $status;

        $sqlCheck = "SELECT * FROM rol WHERE nombrerol = ? AND idrol != ?";
        $exists = $this->select_all($sqlCheck, [$this->rol, $this->idRol]);

        if (!empty($exists)) return "exist";

        $sqlUpdate = "UPDATE rol SET nombrerol = ?, descripcion = ?, status = ? WHERE idrol = ?";
        return $this->update($sqlUpdate, [$this->rol, $this->descripcion, $this->status, $this->idRol]);
    }

    public function deleteRol(int $idrol)
    {
        $this->idRol = $idrol;

        $sqlCheck = "SELECT * FROM persona WHERE rolid = ?";
        $exists = $this->select_all($sqlCheck, [$this->idRol]);

        if (!empty($exists)) return "exist";

        $sqlDelete = "UPDATE rol SET status = 0 WHERE idrol = ?";
        return $this->update($sqlDelete, [$this->idRol]) ? "ok" : "error";
    }
}
