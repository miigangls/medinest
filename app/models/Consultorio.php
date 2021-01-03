<?php

require_once __DIR__.'/../db.php';

/*=============================================
Modelo de consultorios médicos
=============================================*/

class Consultorio{

	public static function all(){

		return DB::pdo()->query("SELECT * FROM consultorios ORDER BY name ASC")->fetchAll();

	}

	public static function find($id){

		$stmt = DB::pdo()->prepare("SELECT * FROM consultorios WHERE id = :id");
		$stmt->execute(array('id' => $id));

		return $stmt->fetch();

	}

	public static function create($data){

		$stmt = DB::pdo()->prepare(
			"INSERT INTO consultorios (name, description)
			 VALUES (:name, :description)"
		);

		$stmt->execute(array(
			'name' => trim($data['name']),
			'description' => isset($data['description']) ? trim($data['description']) : ''
		));

		return self::find(DB::pdo()->lastInsertId());

	}

	public static function update($id, $data){

		$stmt = DB::pdo()->prepare(
			"UPDATE consultorios SET name = :name, description = :description WHERE id = :id"
		);

		$stmt->execute(array(
			'name' => trim($data['name']),
			'description' => isset($data['description']) ? trim($data['description']) : '',
			'id' => $id
		));

		return self::find($id);

	}

	public static function delete($id){

		$stmt = DB::pdo()->prepare("DELETE FROM consultorios WHERE id = :id");
		$stmt->execute(array('id' => $id));

		return $stmt->rowCount() > 0;

	}

}
