<?php

/*=============================================
Front controller del panel de administración
(roles: administrador, secretaria y doctor)
=============================================*/

session_start();

require_once __DIR__.'/../app/config.php';
require_once __DIR__.'/../app/models/User.php';
require_once __DIR__.'/../app/models/Doctor.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

/* Cierre de sesión */
if($page === 'logout'){
	session_destroy();
	header('Location: index.php?page=login');
	exit;
}

/* Procesar login */
$error = '';

if($page === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST'){

	$user = User::login(
		isset($_POST['email']) ? trim($_POST['email']) : '',
		isset($_POST['password']) ? $_POST['password'] : ''
	);

	if($user){

		$_SESSION['user_id'] = $user['id'];
		$_SESSION['user_name'] = $user['name'];
		$_SESSION['user_role'] = $user['role'];

		/* Si es doctor, se guarda su médico asociado para filtrar sus citas */
		if($user['role'] === 'doctor'){

			$doctor = Doctor::findByUserId($user['id']);
			$_SESSION['doctor_id'] = $doctor ? $doctor['id'] : 0;

		}

		header('Location: index.php');
		exit;

	}

	$error = 'Correo o contraseña incorrectos';

}

/* Login si no hay sesión */
if(empty($_SESSION['user_id'])){
	$page = 'login';
}

/* Módulos del panel y roles que pueden verlos */
$pages = array(
	'login' => array('view' => 'login.php', 'title' => 'Ingresar', 'js' => '', 'roles' => array()),
	'dashboard' => array('view' => 'dashboard.php', 'title' => 'Dashboard', 'js' => 'dashboard.js', 'roles' => array('administrador', 'secretaria', 'doctor')),
	'appointments' => array('view' => 'appointments.php', 'title' => 'Gestor de Citas', 'js' => 'appointments.js', 'roles' => array('administrador', 'secretaria', 'doctor')),
	'consultorios' => array('view' => 'consultorios.php', 'title' => 'Gestor de Consultorios', 'js' => 'consultorios.js', 'roles' => array('administrador', 'secretaria')),
	'doctors' => array('view' => 'doctors.php', 'title' => 'Gestor de Doctores', 'js' => 'doctors.js', 'roles' => array('administrador', 'secretaria')),
	'patients' => array('view' => 'patients.php', 'title' => 'Gestor de Pacientes', 'js' => 'patients.js', 'roles' => array('administrador', 'secretaria')),
	'secretarias' => array('view' => 'users.php', 'title' => 'Gestor de Secretarias', 'js' => 'users.js', 'roles' => array('administrador')),
	'administradores' => array('view' => 'users.php', 'title' => 'Gestor de Administradores', 'js' => 'users.js', 'roles' => array('administrador')),
	'inicio' => array('view' => 'inicio.php', 'title' => 'Gestor del Inicio', 'js' => 'inicio.js', 'roles' => array('administrador'))
);

if(!isset($pages[$page])){
	$page = 'dashboard';
}

if($page === 'login'){

	require __DIR__.'/views/login.php';
	exit;

}

/* Rol del usuario en sesión y validación de acceso al módulo */
$userRole = $_SESSION['user_role'];

if(!in_array($userRole, $pages[$page]['roles'])){
	$page = 'dashboard';
}

/* Rol que gestiona la vista genérica de usuarios */
$usersRole = '';
if($page === 'secretarias') $usersRole = 'secretaria';
if($page === 'administradores') $usersRole = 'administrador';

$title = $pages[$page]['title'];
$pageJs = $pages[$page]['js'];

require __DIR__.'/views/layout/header.php';
require __DIR__.'/views/'.$pages[$page]['view'];
require __DIR__.'/views/layout/footer.php';
