<?php

/*=============================================
API de consultorios médicos (AJAX / JSON)
=============================================*/

require_once __DIR__.'/../app/helpers.php';
require_once __DIR__.'/../app/models/Consultorio.php';

if($_SERVER['REQUEST_METHOD'] !== 'GET'){
	json_response(array('error' => 'Método no permitido'), 405);
}

if(isset($_GET['id'])){

	$consultorio = Consultorio::find($_GET['id']);

	if(!$consultorio){
		json_response(array('error' => 'Consultorio no encontrado'), 404);
	}

	json_response($consultorio);

}

json_response(Consultorio::all());
