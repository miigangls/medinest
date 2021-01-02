<?php

require_once __DIR__.'/env.php';

/*=============================================
Configuración general del sistema
=============================================*/

define('APP_NAME', 'MediNest');

define('DB_HOST', env_val('DB_HOST', 'localhost'));
define('DB_NAME', env_val('DB_NAME', 'medinestdb'));
define('DB_USER', env_val('DB_USER', 'root'));
define('DB_PASS', env_val('DB_PASS', ''));

/* Estados válidos de una cita */
define('APPOINTMENT_STATUSES', array('pendiente', 'confirmada', 'completada', 'cancelada'));

/* Roles de usuarios del sistema */
define('USER_ROLES', array('administrador', 'secretaria', 'doctor'));

date_default_timezone_set('America/Bogota');
