<?php

class Errors extends Controllers
{

	protected $views;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function notFound($message = "La página que buscas no existe")
	{
		http_response_code(404); // Indica 404 al navegador

		// Asegurarnos que $data sea un array
		$data = [];
		$data['message'] = $message;

		$this->views->getView($this, "errors", $data);
	}
}

$notFound = new Errors();
$notFound->notFound();
