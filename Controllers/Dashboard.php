<?php

class Dashboard extends Controllers
{
	protected $model;
	protected $views;

	public function __construct()
	{
		parent::__construct();

		// 🔹 Asegurarse de usar la sesión iniciada desde config.php
		if (session_status() === PHP_SESSION_NONE) {
			session_start(); // Configuración de cookies ya se hizo en config.php
		}

		// 🔹 Validar sesión activa
		if (empty($_SESSION['login'])) {
			// Detectar AJAX / fetch
			$isAjax = (
				!empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
				strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
			);

			if ($isAjax) {
				header('Content-Type: application/json; charset=utf-8');
				echo json_encode(['error' => 'Sesión expirada. Por favor inicia sesión de nuevo.']);
			} else {
				header('Location: ' . base_url() . '/login');
			}
			exit;
		}

		// 🔹 Regenerar ID para seguridad
		session_regenerate_id(true);

		// 🔹 Obtener permisos y configuración
		getPermisos(1);
		if (!isset($_SESSION['config'])) {
			require_once(dirname(__DIR__, 1) . "/Models/ConfiguracionModel.php");
			$configModel = new ConfiguracionModel();
			$_SESSION['config'] = $configModel->getConfiguracion();
		}
	}
	
	// Método por defecto
	public function index()
	{
		$data = [
			'page_id'           => 2,
			'page_tag'          => "Dashboard",
			'page_title'        => "Administrador Dashboard",
			'page_name'         => "dashboard",
			'page_functions_js' => "functions_dashboard.js",
			'config'            => $_SESSION['config'] // 🔹 Pasar config a la vista
		];

		$this->views->getView($this, "dashboard", $data);
	}
}
