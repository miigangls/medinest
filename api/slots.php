<?php

/*=============================================
Horarios disponibles de un médico en una fecha
GET api/slots.php?doctor_id=X&date=Y-m-d
=============================================*/

require_once __DIR__.'/../app/helpers.php';
require_once __DIR__.'/../app/models/Doctor.php';

if($_SERVER['REQUEST_METHOD'] !== 'GET'){
	json_response(array('error' => 'Método no permitido'), 405);
}

required_fields($_GET, array('doctor_id', 'date'));

$doctor = Doctor::find($_GET['doctor_id']);

if(!$doctor){
	json_response(array('error' => 'Médico no encontrado'), 404);
}

if(!valid_date($_GET['date'])){
	json_response(array('error' => 'Fecha no válida (formato Y-m-d)'), 422);
}

json_response(array(
	'doctor_id' => (int) $doctor['id'],
	'date' => $_GET['date'],
	'slots' => Doctor::slots($doctor, $_GET['date'])
));
