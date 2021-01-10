<?php

/*=============================================
API de citas médicas (AJAX / JSON)
=============================================*/

require_once __DIR__.'/../app/helpers.php';
require_once __DIR__.'/../app/models/Doctor.php';
require_once __DIR__.'/../app/models/Patient.php';
require_once __DIR__.'/../app/models/Appointment.php';

$method = $_SERVER['REQUEST_METHOD'];

switch($method){

	/* Consulta pública por código de cita */
	case 'GET':

		if(empty($_GET['code'])){
			json_response(array('error' => 'Falta el código de la cita'), 422);
		}

		$appointment = Appointment::findByCode($_GET['code']);

		if(!$appointment){
			json_response(array('error' => 'Cita no encontrada'), 404);
		}

		json_response($appointment);

		break;

	/* Agendar cita desde el sitio público */
	case 'POST':

		$data = json_body();

		required_fields($data, array('doctor_id', 'date', 'time', 'name', 'email'));

		$doctor = Doctor::find($data['doctor_id']);

		if(!$doctor || $doctor['status'] !== 'activo'){
			json_response(array('error' => 'El médico no está disponible'), 422);
		}

		if(!valid_date($data['date'])){
			json_response(array('error' => 'Fecha no válida (formato Y-m-d)'), 422);
		}

		if($data['date'] < date('Y-m-d')){
			json_response(array('error' => 'No se pueden agendar citas en fechas pasadas'), 422);
		}

		if(!filter_var($data['email'], FILTER_VALIDATE_EMAIL)){
			json_response(array('error' => 'Correo electrónico no válido'), 422);
		}

		/* Valida que el horario exista en la agenda del médico */
		$slots = array_column(Doctor::slots($doctor, $data['date']), 'time');

		if(!in_array($data['time'], $slots)){
			json_response(array('error' => 'El horario no hace parte de la agenda del médico'), 422);
		}

		if(!Appointment::slotAvailable($doctor['id'], $data['date'], $data['time'])){
			json_response(array('error' => 'Ese horario ya está ocupado, elige otro'), 409);
		}

		$patient = Patient::findOrCreate($data);
		$appointment = Appointment::create($data, $patient['id']);

		json_response($appointment, 201);

		break;

	default:

		json_response(array('error' => 'Método no permitido'), 405);

}
