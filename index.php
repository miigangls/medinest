<?php

/*=============================================
Front controller del sitio público
=============================================*/

require_once __DIR__.'/app/config.php';
require_once __DIR__.'/app/models/Inicio.php';

/* Contenido editable del inicio (gestor del inicio del panel) */
$inicio = Inicio::get();

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

$pages = array(
	'home' => array('view' => 'home.php', 'title' => 'Citas médicas en línea', 'js' => 'home.js'),
	'doctor' => array('view' => 'doctor.php', 'title' => 'Agendar cita', 'js' => 'doctor.js'),
	'cita' => array('view' => 'consult.php', 'title' => 'Consultar cita', 'js' => '')
);

if(!isset($pages[$page])){
	$page = 'home';
}

$title = $pages[$page]['title'];
$pageJs = $pages[$page]['js'];

require __DIR__.'/views/layout/header.php';
require __DIR__.'/views/'.$pages[$page]['view'];
require __DIR__.'/views/layout/footer.php';
