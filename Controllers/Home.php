<?php

class Home extends Controllers
{

	protected $views;

	public function __construct()
	{
		parent::__construct();

		// 🔹 Iniciar sesión solo si no hay sesión activa
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}

		// 🔹 Expiración por inactividad (30 min)
		$maxInactividad = 1800; // 30 minutos
		$now = time();
		if (isset($_SESSION['ultimo_acceso']) && ($now - $_SESSION['ultimo_acceso']) > $maxInactividad) {
			session_unset();
			session_destroy();
			$this->handleSessionExpired();
		}
		$_SESSION['ultimo_acceso'] = $now;

		// 🔹 Detectar si es petición AJAX / fetch
		$isAjax = (
			(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
			|| (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false)
		);

		// 🔹 Verificar login
		if (empty($_SESSION['login'])) {
			$this->handleSessionExpired($isAjax);
		}

		// 🔹 Regenerar ID de sesión solo después de validar login
		session_regenerate_id(true);
	}

	// 🔹 Función para manejar sesión expirada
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


	public function home()
	{
		$data = [
			'page_id'      => 1,
			'page_tag'     => "Home",
			'page_title'   => "Página principal",
			'page_name'    => "home",
			'page_content' => "Lorem ipsum dolor sit amet, consectetur adipisicing elit. Et, quis. Perspiciatis repellat perferendis accusamus, ea natus id omnis, ratione alias quo dolore tempore dicta cum aliquid corrupti enim deserunt voluptas."
		];

		$this->views->getView($this, "home", $data);
	}
}
