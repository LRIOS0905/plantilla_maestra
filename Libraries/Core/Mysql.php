<?php
require_once 'Conexion.php';

class Mysql extends Conexion
{
    private $conexion;
    private $strquery;
    private $arrValues;

    public function __construct()
    {
        parent::__construct();
        $this->conexion = $this->conect();
    }

    // ---------------- Insertar un registro ----------------
    public function insert(string $query, array $arrValues)
    {
        $this->strquery = $query;
        $this->arrValues = $arrValues;

        $stmt = $this->conexion->prepare($this->strquery);
        $resInsert = $stmt->execute($this->arrValues);

        return $resInsert ? $this->conexion->lastInsertId() : 0;
    }

    // ---------------- Buscar un registro ----------------
    public function select(string $query, array $arrValues = [])
    {
        $this->strquery = $query;
        $this->arrValues = $arrValues;

        $stmt = $this->conexion->prepare($this->strquery);
        $stmt->execute($this->arrValues);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ---------------- Devuelve todos los registros ----------------
    public function select_all(string $query, array $arrValues = [])
    {
        $this->strquery = $query;
        $this->arrValues = $arrValues;

        $stmt = $this->conexion->prepare($this->strquery);
        $stmt->execute($this->arrValues);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ---------------- Actualiza registros ----------------
    public function update(string $query, array $arrValues)
    {
        $this->strquery = $query;
        $this->arrValues = $arrValues;

        $stmt = $this->conexion->prepare($this->strquery);
        return $stmt->execute($this->arrValues);
    }

    // ---------------- Elimina registros ----------------
    public function delete(string $query, array $arrValues = [])
    {
        $this->strquery = $query;
        $this->arrValues = $arrValues;

        $stmt = $this->conexion->prepare($this->strquery);
        return $stmt->execute($this->arrValues);
    }

}
?>
