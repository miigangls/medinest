<?php

require_once __DIR__.'/../db.php';

/*=============================================
Modelo del contenido editable del inicio
(fila única con la información de la clínica)
=============================================*/

class Inicio{

	public static function get(){

		return DB::pdo()->query("SELECT * FROM inicio WHERE id = 1")->fetch();

	}

	public static function update($data){

		$stmt = DB::pdo()->prepare(
			"UPDATE inicio
			 SET titulo = :titulo, subtitulo = :subtitulo, descripcion = :descripcion,
			     telefono = :telefono, email = :email, direccion = :direccion, horario = :horario
			 WHERE id = 1"
		);

		$stmt->execute(array(
			'titulo' => trim($data['titulo']),
			'subtitulo' => isset($data['subtitulo']) ? trim($data['subtitulo']) : '',
			'descripcion' => isset($data['descripcion']) ? trim($data['descripcion']) : '',
			'telefono' => isset($data['telefono']) ? trim($data['telefono']) : '',
			'email' => isset($data['email']) ? trim($data['email']) : '',
			'direccion' => isset($data['direccion']) ? trim($data['direccion']) : '',
			'horario' => isset($data['horario']) ? trim($data['horario']) : ''
		));

		return self::get();

	}

}
