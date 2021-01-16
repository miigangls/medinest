<?php

/*=============================================
Estadísticas del dashboard (AJAX / JSON)
=============================================*/

require_once __DIR__.'/../app/helpers.php';
require_once __DIR__.'/../app/models/Appointment.php';
require_once __DIR__.'/../app/models/Patient.php';
require_once __DIR__.'/../app/models/Doctor.php';

if($_SERVER['REQUEST_METHOD'] !== 'GET'){
	json_response(array('error' => 'Método no permitido'), 405);
}

$stats = Appointment::stats();
$stats['total_patients'] = Patient::count();
$stats['total_doctors'] = count(Doctor::all('', '', false));

json_response($stats);
