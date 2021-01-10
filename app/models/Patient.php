<?php

require_once __DIR__.'/../db.php';

/*=============================================
Modelo de pacientes
=============================================*/

class Patient{

	public static function all($search = ''){

		$pdo = DB::pdo();

		if($search !== ''){

			$stmt = $pdo->prepare(
				"SELECT * FROM patients
				 WHERE name LIKE :search OR email LIKE :search OR document LIKE :search
				 ORDER BY name ASC"
			);
			$stmt->execute(array('search' => '%'.$search.'%'));

		}else{

			$stmt = $pdo->query("SELECT * FROM patients ORDER BY name ASC");

		}

		return $stmt->fetchAll();

	}

	public static function find($id){

		$stmt = DB::pdo()->prepare("SELECT * FROM patients WHERE id = :id");
		$stmt->execute(array('id' => $id));

		return $stmt->fetch();

	}

	public static function findByEmail($email){

		$stmt = DB::pdo()->prepare("SELECT * FROM patients WHERE email = :email");
		$stmt->execute(array('email' => $email));

		return $stmt->fetch();

	}

	/* Reutiliza el paciente por correo o lo crea */
	public static function findOrCreate($data){

		$existing = self::findByEmail(trim($data['email']));

		if($existing){
			return $existing;
		}

		$stmt = DB::pdo()->prepare(
			"INSERT INTO patients (name, email, phone, document, birth_date)
			 VALUES (:name, :email, :phone, :document, :birth_date)"
		);

		$stmt->execute(array(
			'name' => trim($data['name']),
			'email' => trim($data['email']),
			'phone' => isset($data['phone']) ? trim($data['phone']) : '',
			'document' => isset($data['document']) ? trim($data['document']) : '',
			'birth_date' => !empty($data['birth_date']) ? $data['birth_date'] : null
		));

		return self::find(DB::pdo()->lastInsertId());

	}

	public static function count(){

		return (int) DB::pdo()->query("SELECT COUNT(*) FROM patients")->fetchColumn();

	}

}
