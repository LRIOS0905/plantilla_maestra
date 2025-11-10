/*======================================
     * SELECT DE USUARIOS ACTIVOS (para <select>)
     ======================================*/
	public function getSelectUsuarios()
	{
		$htmlOptions = "";
		$arrData = $this->model->selectUsuariosActivos();

		if (count($arrData) > 0) {
			foreach ($arrData as $row) {
				$nombreCompleto = htmlspecialchars($row['nombres'] . ' ' . $row['apellidos']);
				$htmlOptions .= '<option value="' . $row['idpersona'] . '">' . $nombreCompleto . '</option>';
			}
		}

		echo $htmlOptions;
		die();
	}

	/*======================================
 * OBTENER USUARIOS ACTIVOS
 ======================================*/
	public function getUsuariosActivos()
	{
		if ($_SESSION['permisosMod']['r']) { // Solo si tiene permiso de lectura
			$usuarios = $this->model->selectUsuariosActivos();

			$arrData = [];
			if (!empty($usuarios)) {
				foreach ($usuarios as $u) {
					$arrData[] = [
						'idpersona' => $u['idpersona'],
						'nombres' => $u['nombres'],
						'apellidos' => $u['apellidos']
					];
				}
			}

			echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
		}
		exit;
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