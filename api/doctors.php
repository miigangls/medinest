<?php

/*=============================================
API de médicos (AJAX / JSON)
=============================================*/

require_once __DIR__.'/../app/helpers.php';
require_once __DIR__.'/../app/models/Doctor.php';

if($_SERVER['REQUEST_METHOD'] !== 'GET'){
	json_response(array('error' => 'Método no permitido'), 405);
}

if(isset($_GET['id'])){

	$doctor = Doctor::find($_GET['id']);

	if(!$doctor){
		json_response(array('error' => 'Médico no encontrado'), 404);
	}

	json_response($doctor);

}

$consultorioId = isset($_GET['consultorio_id']) ? trim($_GET['consultorio_id']) : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

json_response(Doctor::all($consultorioId, $search));
