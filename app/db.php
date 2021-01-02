<?php

require_once __DIR__.'/config.php';

/*=============================================
Conexión a la base de datos (PDO, singleton)
=============================================*/

class DB{

	private static $instance = null;

	public static function pdo(){

		if(self::$instance === null){

			try{

				self::$instance = new PDO(
					'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',
					DB_USER,
					DB_PASS,
					array(
						PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
						PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
						PDO::ATTR_EMULATE_PREPARES => false
					)
				);

			}catch(PDOException $e){

				http_response_code(500);
				header('Content-Type: application/json; charset=utf-8');
				echo json_encode(array('error' => 'Error de conexión a la base de datos'));
				exit;

			}

		}

		return self::$instance;

	}

}
