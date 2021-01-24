<?php

/*=============================================
API del panel de administración (requiere sesión)
=============================================*/

session_start();

require_once __DIR__.'/../app/helpers.php';
require_once __DIR__.'/../app/models/User.php';
require_once __DIR__.'/../app/models/Consultorio.php';
require_once __DIR__.'/../app/models/Doctor.php';
require_once __DIR__.'/../app/models/Patient.php';
require_once __DIR__.'/../app/models/Appointment.php';
require_once __DIR__.'/../app/models/Inicio.php';

if(empty($_SESSION['user_id'])){
	json_response(array('error' => 'No autorizado'), 401);
}

$role = $_SESSION['user_role'];

/* Solo el administrador gestiona usuarios y el inicio */
function require_admin(){
	if($_SESSION['user_role'] !== 'administrador'){
		json_response(array('error' => 'Solo el administrador puede hacer esto'), 403);
	}
}

/* El administrador y la secretaria gestionan la clínica */
function require_staff(){
	if(!in_array($_SESSION['user_role'], array('administrador', 'secretaria'))){
		json_response(array('error' => 'No tienes permisos para este módulo'), 403);
	}
}

$resource = isset($_GET['resource']) ? $_GET['resource'] : '';
$method = $_SERVER['REQUEST_METHOD'];

switch($resource){

	/*------------- Consultorios -------------*/
	case 'consultorios':

		require_staff();

		switch($method){

			case 'GET':

				if(isset($_GET['id'])){

					$consultorio = Consultorio::find($_GET['id']);

					if(!$consultorio){
						json_response(array('error' => 'Consultorio no encontrado'), 404);
					}

					json_response($consultorio);

				}

				json_response(Consultorio::all());

				break;

			case 'POST':

				$data = json_body();
				required_fields($data, array('name'));

				json_response(Consultorio::create($data), 201);

				break;

			case 'PUT':

				if(!isset($_GET['id'])){
					json_response(array('error' => 'Falta el id del consultorio'), 422);
				}

				$data = json_body();
				required_fields($data, array('name'));

				json_response(Consultorio::update($_GET['id'], $data));

				break;

			case 'DELETE':

				if(!isset($_GET['id']) || !Consultorio::delete($_GET['id'])){
					json_response(array('error' => 'Consultorio no encontrado'), 404);
				}

				json_response(array('message' => 'Consultorio eliminado'));

				break;

		}

		break;

	/*------------- Doctores -------------*/
	case 'doctors':

		require_staff();

		switch($method){

			case 'GET':

				if(isset($_GET['id'])){

					$doctor = Doctor::find($_GET['id']);

					if(!$doctor){
						json_response(array('error' => 'Médico no encontrado'), 404);
					}

					json_response($doctor);

				}

				$search = isset($_GET['search']) ? trim($_GET['search']) : '';
				json_response(Doctor::all('', $search, false));

				break;

			case 'POST':

				$data = json_body();
				required_fields($data, array('consultorio_id', 'name'));

				if(!Consultorio::find($data['consultorio_id'])){
					json_response(array('error' => 'El consultorio no existe'), 422);
				}

				/* Si viene contraseña, se crea la cuenta de acceso del doctor */
				if(!empty($data['password'])){

					if(empty($data['email'])){
						json_response(array('error' => 'El correo es obligatorio para crear el usuario'), 422);
					}

					if(User::findByEmail($data['email'])){
						json_response(array('error' => 'Ya existe un usuario con ese correo'), 422);
					}

					$user = User::create(array(
						'name' => $data['name'],
						'email' => $data['email'],
						'password' => $data['password'],
						'role' => 'doctor'
					));

					$data['user_id'] = $user['id'];

				}

				json_response(Doctor::create($data), 201);

				break;

			case 'PUT':

				if(!isset($_GET['id'])){
					json_response(array('error' => 'Falta el id del médico'), 422);
				}

				$data = json_body();
				required_fields($data, array('consultorio_id', 'name', 'work_start', 'work_end', 'slot_minutes', 'status'));

				$doctor = Doctor::find($_GET['id']);

				if(!$doctor){
					json_response(array('error' => 'Médico no encontrado'), 404);
				}

				/* Actualiza la contraseña de la cuenta vinculada si viene una nueva */
				if(!empty($data['password']) && !empty($doctor['user_id'])){

					User::update($doctor['user_id'], array(
						'name' => $data['name'],
						'email' => $data['email'],
						'password' => $data['password']
					));

				}

				json_response(Doctor::update($_GET['id'], $data));

				break;

			case 'DELETE':

				if(!isset($_GET['id']) || !Doctor::delete($_GET['id'])){
					json_response(array('error' => 'Médico no encontrado'), 404);
				}

				json_response(array('message' => 'Médico eliminado'));

				break;

		}

		break;

	/*------------- Citas -------------*/
	case 'appointments':

		switch($method){

			case 'GET':

				$status = isset($_GET['status']) ? trim($_GET['status']) : '';
				$search = isset($_GET['search']) ? trim($_GET['search']) : '';
				$date = isset($_GET['date']) ? trim($_GET['date']) : '';

				/* El doctor solo ve sus propias citas */
				$doctorId = ($role === 'doctor') ? $_SESSION['doctor_id'] : '';

				json_response(Appointment::all($status, $search, $date, $doctorId));

				break;

			case 'PATCH':

				if(!isset($_GET['id'])){
					json_response(array('error' => 'Falta el id de la cita'), 422);
				}

				$data = json_body();

				if(empty($data['status'])){
					json_response(array('error' => 'Falta el estado'), 422);
				}

				$appointment = Appointment::updateStatus($_GET['id'], $data['status']);

				if(!$appointment){
					json_response(array('error' => 'Estado no válido'), 422);
				}

				json_response($appointment);

				break;

			case 'DELETE':

				require_staff();

				if(!isset($_GET['id']) || !Appointment::delete($_GET['id'])){
					json_response(array('error' => 'Cita no encontrada'), 404);
				}

				json_response(array('message' => 'Cita eliminada'));

				break;

		}

		break;

	/*------------- Pacientes -------------*/
	case 'patients':

		require_staff();

		if($method !== 'GET'){
			json_response(array('error' => 'Método no permitido'), 405);
		}

		$search = isset($_GET['search']) ? trim($_GET['search']) : '';
		json_response(Patient::all($search));

		break;

	/*------------- Usuarios (secretarias y administradores) -------------*/
	case 'users':

		require_admin();

		switch($method){

			case 'GET':

				$userRole = isset($_GET['role']) ? trim($_GET['role']) : '';

				if($userRole !== '' && !in_array($userRole, USER_ROLES)){
					json_response(array('error' => 'Rol no válido'), 422);
				}

				json_response(User::all($userRole));

				break;

			case 'POST':

				$data = json_body();
				required_fields($data, array('name', 'email', 'password', 'role'));

				if(!in_array($data['role'], USER_ROLES)){
					json_response(array('error' => 'Rol no válido'), 422);
				}

				if(User::findByEmail($data['email'])){
					json_response(array('error' => 'Ya existe un usuario con ese correo'), 422);
				}

				json_response(User::create($data), 201);

				break;

			case 'PUT':

				if(!isset($_GET['id'])){
					json_response(array('error' => 'Falta el id del usuario'), 422);
				}

				$data = json_body();
				required_fields($data, array('name', 'email'));

				json_response(User::update($_GET['id'], $data));

				break;

			case 'DELETE':

				if(!isset($_GET['id'])){
					json_response(array('error' => 'Falta el id del usuario'), 422);
				}

				if((int) $_GET['id'] === (int) $_SESSION['user_id']){
					json_response(array('error' => 'No puedes eliminar tu propio usuario'), 422);
				}

				if(!User::delete($_GET['id'])){
					json_response(array('error' => 'Usuario no encontrado'), 404);
				}

				json_response(array('message' => 'Usuario eliminado'));

				break;

		}

		break;

	/*------------- Gestor del inicio -------------*/
	case 'inicio':

		require_admin();

		switch($method){

			case 'GET':

				json_response(Inicio::get());

				break;

			case 'PUT':

				$data = json_body();
				required_fields($data, array('titulo'));

				json_response(Inicio::update($data));

				break;

		}

		break;

	default:

		json_response(array('error' => 'Recurso no encontrado'), 404);

}
