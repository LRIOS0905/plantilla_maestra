<?php

class Usuarios extends Controllers
{

	protected $model;
	protected $views;

	public function __construct()
	{
		parent::__construct();

		// =========================
		// Iniciar sesión solo si no existe
		// =========================
		if (session_status() === PHP_SESSION_NONE) {
			session_start(); // ya configurada en config.php
		}

		// =========================
		// Expiración por inactividad
		// =========================
		$maxInactividad = 1800; // 30 minutos
		$now = time();
		if (isset($_SESSION['ultimo_acceso']) && ($now - $_SESSION['ultimo_acceso']) > $maxInactividad) {
			session_unset();
			session_destroy();
			$this->handleSessionExpired();
		}
		$_SESSION['ultimo_acceso'] = $now;

		// =========================
		// Detectar si es AJAX / fetch
		// =========================
		$isAjax = (
			(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
			|| (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false)
		);

		// =========================
		// Validar login
		// =========================
		if (empty($_SESSION['login'])) {
			$this->handleSessionExpired($isAjax);
		}

		// =========================
		// Permisos del módulo
		// =========================
		getPermisos(2); // ID de módulo Usuarios
	}

	// =========================
	// Función para manejar sesión expirada
	// =========================
	private function handleSessionExpired(bool $isAjax = false)
	{
		if ($isAjax) {
			header('Content-Type: application/json; charset=utf-8');
			echo json_encode(['error' => 'Sesión expirada. Por favor, inicia sesión de nuevo.'], JSON_UNESCAPED_UNICODE);
		} else {
			header('Location: ' . base_url() . '/login');
		}
		exit;
	}

	public function index()
	{
		if (empty($_SESSION['permisosMod']['r'])) {
			header('location: ' . base_url() . '/dashboard');
		}
		$data['page_id'] = 3;
		$data['page_tag'] = "Usuarios";
		$data['page_title'] = "MANTENIMIENTO USUARIOS";
		$data['page_name'] = "usuarios";
		$data['page_functions_js'] = "functions_usuarios.js";
		$this->views->getView($this, "usuarios", $data);
	}

	public function setUsuario()
	{
		if ($_POST) {
			// ----------------------------
			// Validación de campos obligatorios
			// ----------------------------
			$required = ['txtIdentificacion', 'txtNombre', 'txtApellido', 'txtTelefono', 'txtEmail', 'listRolid', 'listStatus'];
			foreach ($required as $field) {
				if (empty($_POST[$field])) {
					echo json_encode(['status' => false, 'msg' => 'Todos los campos son obligatorios.'], JSON_UNESCAPED_UNICODE);
					exit;
				}
			}

			// ----------------------------
			// Recoger datos
			// ----------------------------
			$idUsuario         = intval($_POST['idUsuario']);
			$strIdentificacion = strClean($_POST['txtIdentificacion']);
			$strNombre         = ucwords(strClean($_POST['txtNombre']));
			$strApellido       = ucwords(strClean($_POST['txtApellido']));
			$intTelefono       = intval(strClean($_POST['txtTelefono']));
			$strEmail          = strtolower(strClean($_POST['txtEmail']));
			$intTipoId         = intval(strClean($_POST['listRolid']));
			$intStatus         = intval(strClean($_POST['listStatus']));

			// ----------------------------
			// Manejo de contraseña
			// ----------------------------
			if ($idUsuario == 0) {
				$strPassword = !empty($_POST['txtPassword']) ? $_POST['txtPassword'] : passGenerator();
			} else {
				$strPassword = !empty($_POST['txtPassword']) ? $_POST['txtPassword'] : "";
			}

			// ----------------------------
			// Manejo de foto de usuario (versión robusta)
			// ----------------------------
			$foto        = $_FILES['foto'] ?? null;
			$fotoRemoved = isset($_POST['foto_remove']) && $_POST['foto_remove'] == 1;
			$fotoActual  = $_POST['foto_actual'] ?? '';
			$imgUsuario  = 'portada_perfil.png'; // Valor base por defecto

			// Caso 1: Se sube nueva foto
			if ($foto && !empty($foto['name'])) {
				$newFile = uploadImage($foto, 'uploads');
				if ($newFile !== false) {
					if (!empty($fotoActual) && $fotoActual != 'portada_perfil.png') {
						deleteFile($fotoActual);
					}
					$imgUsuario = $newFile;
				}
			}
			// Caso 2: Se elimina manualmente o no existe imagen actual
			elseif ($fotoRemoved || empty($fotoActual)) {
				if (!empty($fotoActual) && $fotoActual != 'portada_perfil.png') {
					deleteFile($fotoActual);
				}
				$imgUsuario = 'portada_perfil.png';
			}
			// Caso 3: No hay cambios → mantener actual
			else {
				$imgUsuario = $fotoActual;
			}

			// ----------------------------
			// Guardar o actualizar usuario
			// ----------------------------
			$request_user = 0;
			if ($idUsuario == 0 && $_SESSION['permisosMod']['w']) {
				$request_user = $this->model->insertUsuario(
					$strIdentificacion,
					$strNombre,
					$strApellido,
					$intTelefono,
					$strEmail,
					$strPassword,
					$intTipoId,
					$intStatus,
					$imgUsuario
				);
				$option = 1;
			} elseif ($idUsuario > 0 && $_SESSION['permisosMod']['u']) {
				$request_user = $this->model->updateUsuario(
					$idUsuario,
					$strIdentificacion,
					$strNombre,
					$strApellido,
					$intTelefono,
					$strEmail,
					$strPassword,
					$intTipoId,
					$intStatus,
					$imgUsuario,
					$fotoRemoved  // ✅ pásalo aquí
				);
				$option = 2;
			}

			// ----------------------------
			// Actualizar sesión si es el mismo usuario logueado
			// ----------------------------
			if ($request_user > 0 && $idUsuario == $_SESSION['idUser']) {
				$_SESSION['userData']['nombres']    = $strNombre;
				$_SESSION['userData']['apellidos']  = $strApellido;
				$_SESSION['userData']['email_user'] = $strEmail;
				$_SESSION['userData']['telefono']   = $intTelefono;
				$_SESSION['userData']['img_user']   = $imgUsuario;
			}

			// ----------------------------
			// Respuesta final
			// ----------------------------
			if ($request_user > 0) {
				$arrResponse = [
					'status' => true,
					'msg'    => $option == 1 ? 'Usuario creado correctamente.' : 'Usuario actualizado correctamente.'
				];
			} elseif ($request_user == 'exist') {
				$arrResponse = ['status' => false, 'msg' => '¡Atención! El email o identificación ya existe.'];
			} else {
				$arrResponse = ['status' => false, 'msg' => 'No es posible almacenar los datos.'];
			}

			echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
		}
		die();
	}

	public function setImagen()
	{
		if ($_POST && $_SESSION['permisosMod']['w']) {
			$intIdPerfil = intval($_POST['idPerfil']);
			$foto        = $_FILES['foto'] ?? null;
			$fotoActual  = $_POST['foto_actual'] ?? '';
			$fotoRemoved = isset($_POST['foto_remove']) && $_POST['foto_remove'] == 1;

			// Por defecto, si no hay foto, usamos portada_perfil.png
			$imgPerfil = 'portada_perfil.png';

			// Caso 1: Se sube nueva foto
			if ($foto && isset($foto['name']) && $foto['name'] != '') {
				$newFile = 'perfil_' . md5(date('d-m-Y H:i:s')) . '.jpg';
				if (uploadImage($foto, $newFile)) {
					// Borrar foto anterior si no es la portada
					if (!empty($fotoActual) && $fotoActual != 'portada_perfil.png') {
						deleteFile($fotoActual);
					}
					$imgPerfil = $newFile;
				}
			}
			// Caso 2: Se eliminó manualmente la foto
			elseif ($fotoRemoved) {
				if (!empty($fotoActual) && $fotoActual != 'portada_perfil.png') {
					deleteFile($fotoActual);
				}
				$imgPerfil = 'portada_perfil.png';
			}
			// Caso 3: No se cambia foto → se mantiene la actual si existe
			elseif (!empty($fotoActual)) {
				$imgPerfil = $fotoActual;
			}

			// Guardar en la base de datos
			if ($intIdPerfil == 0) {
				$request_perfil = $this->model->insertPerfil($imgPerfil);
			} else {
				$request_perfil = $this->model->updatePhotoPerfil($intIdPerfil, $imgPerfil);
			}

			// Respuesta
			if ($request_perfil > 0) {
				$arrResponse = [
					'status' => true,
					'msg'    => 'Imagen de perfil actualizada con éxito.',
					'icono'  => 'success',
					'img'    => $imgPerfil
				];
			} else {
				$arrResponse = [
					'status' => false,
					'msg'    => 'No se pudo actualizar la imagen.',
					'icono'  => 'error'
				];
			}

			echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
		}
		die();
	}

	public function getUsuarios()
	{
		if ($_SESSION['permisosMod']['r']) {
			$arrData = $this->model->selectUsuarios();

			for ($i = 0; $i < count($arrData); $i++) {

				// Status con badge
				$arrData[$i]['status'] = $arrData[$i]['status'] == 1
					? '<span class="badge badge-success px-2 py-1">Activo</span>'
					: '<span class="badge badge-danger px-2 py-1">Inactivo</span>';

				// 👇 Solo devolvemos el nombre del archivo, no la etiqueta <img>
				$arrData[$i]['img_user'] = !empty($arrData[$i]['img_user'])
					? $arrData[$i]['img_user']
					: 'default_user.png';

				// Nombre completo
				$arrData[$i]['nombres_completos'] = htmlspecialchars($arrData[$i]['nombres']) . ' ' . htmlspecialchars($arrData[$i]['apellidos']);

				// Rol (badge)
				$rolNombre = isset($arrData[$i]['nombrerol']) ? $arrData[$i]['nombrerol'] : 'Sin rol';
				$arrData[$i]['rol'] = '<span class="badge badge-info px-2 py-1">' . htmlspecialchars($rolNombre) . '</span>';

				// Botones
				$btnView = $_SESSION['permisosMod']['r']
					? '<button class="btn btn-info btn-sm shadow-sm" onclick="fntViewUsuario(' . $arrData[$i]['idpersona'] . ')" title="Ver Usuario"><i class="far fa-eye"></i></button>'
					: '';
				$btnEdit = $_SESSION['permisosMod']['u']
					? '<button class="btn btn-primary btn-sm shadow-sm" onclick="fntEditUsuario(' . $arrData[$i]['idpersona'] . ')" title="Editar Usuario"><i class="fas fa-edit"></i></button>'
					: '';
				if ($_SESSION['permisosMod']['d']) {
					$btnDelete = $arrData[$i]['idpersona'] == 1
						? '<button class="btn btn-danger btn-sm shadow-sm" disabled title="No se puede eliminar el superadmin"><i class="fas fa-minus-circle"></i></button>'
						: '<button class="btn btn-danger btn-sm shadow-sm" onclick="fntDelUsuario(' . $arrData[$i]['idpersona'] . ')" title="Eliminar Usuario"><i class="fas fa-minus-circle"></i></button>';
				} else {
					$btnDelete = '';
				}
				$arrData[$i]['options'] = '<div class="btn-group" role="group">' . $btnView . ' ' . $btnEdit . ' ' . $btnDelete . '</div>';
			}

			echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
		}
		die();
	}


	public function getUsuario($idpersona)
	{
		if ($_SESSION['permisosMod']['r']) {
			$idusuario = intval($idpersona);
			if ($idusuario > 0) {
				$arrData = $this->model->selectUsuario($idusuario);
				if (empty($arrData)) {
					$arrResponse = array('status' => false, 'msg' => 'Datos no encontrados.');
				} else {
					$arrData['url_portada'] = media() . '/images/uploads/' . $arrData['img_user'];
					$arrResponse = array('status' => true, 'data' => $arrData);
				}
				echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
			}
		}
		die();
	}

	public function delUsuario()
	{
		if ($_POST && $_SESSION['permisosMod']['d']) {
			$intIdpersona = intval($_POST['idUsuario']);

			// 🚨 Protección: nunca permitir borrar al superadmin (id=1)
			if ($intIdpersona === 1) {
				$arrResponse = array(
					'status' => false,
					'msg' => 'No es posible eliminar al usuario Superadmin.'
				);
			} else {
				$requestDelete = $this->model->deleteUsuario($intIdpersona);
				$arrResponse = $requestDelete
					? array('status' => true, 'msg' => 'Se ha eliminado el usuario.')
					: array('status' => false, 'msg' => 'Error al eliminar el usuario.');
			}

			echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
		}
		die();
	}


	public function perfil()
	{
		$data['page_tag'] = "Perfil";
		$data['page_title'] = "PERFIL DE USUARIO";
		$data['page_name'] = "perfil";
		$data['page_functions_js'] = "functions_usuarios.js";
		$this->views->getView($this, "perfil", $data);
	}

	public function putPerfil()
	{
		if ($_POST) {
			if (empty($_POST['txtIdentificacion']) || empty($_POST['txtNombre']) || empty($_POST['txtApellido']) || empty($_POST['txtTelefono'])) {
				$arrResponse = array("status" => false, "msg" => 'Datos incorrectos.');
			} else {
				$idUsuario = $_SESSION['idUser'];
				$strIdentificacion = strClean($_POST['txtIdentificacion']);
				$strNombre = strClean($_POST['txtNombre']);
				$strApellido = strClean($_POST['txtApellido']);
				$intTelefono = intval(strClean($_POST['txtTelefono']));

				// Pasar la contraseña tal cual al modelo, sin hashear
				$strPassword = !empty($_POST['txtPassword']) ? $_POST['txtPassword'] : "";

				$request_user = $this->model->updatePerfil($idUsuario, $strIdentificacion, $strNombre, $strApellido, $intTelefono, $strPassword);

				if ($request_user) {
					sessionUser($_SESSION['idUser']);
					$arrResponse = array('status' => true, 'msg' => 'Datos Actualizados correctamente.');
				} else {
					$arrResponse = array("status" => false, "msg" => 'No es posible actualizar los datos.');
				}
			}
			sleep(1);
			echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
		}
		die();
	}


	public function putDFical()
	{
		if ($_POST) {
			if (empty($_POST['txtNit']) || empty($_POST['txtNombreFiscal']) || empty($_POST['txtDirFiscal'])) {
				$arrResponse = array("status" => false, "msg" => 'Datos incorrectos.');
			} else {
				$idUsuario = $_SESSION['idUser'];
				$strNit = strClean($_POST['txtNit']);
				$strNomFiscal = strClean($_POST['txtNombreFiscal']);
				$strDirFiscal = strClean($_POST['txtDirFiscal']);
				$request_datafiscal = $this->model->updateDataFiscal($idUsuario, $strNit, $strNomFiscal, $strDirFiscal);

				if ($request_datafiscal) {
					sessionUser($_SESSION['idUser']);
					$arrResponse = array('status' => true, 'title' => 'Datos fiscales', 'msg' => 'Datos Actualizados correctamente.');
				} else {
					$arrResponse = array("status" => false, "msg" => 'No es posible actualizar los datos.');
				}
			}
			sleep(1);
			echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
		}
		die();
	}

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
}
