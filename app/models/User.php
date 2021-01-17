<?php

require_once __DIR__.'/../db.php';

/*=============================================
Modelo de usuarios del sistema (roles:
administrador, secretaria y doctor)
=============================================*/

class User{

	public static function all($role = ''){

		$pdo = DB::pdo();

		if($role !== ''){

			$stmt = $pdo->prepare(
				"SELECT id, name, email, role, created_at FROM users WHERE role = :role ORDER BY name ASC"
			);
			$stmt->execute(array('role' => $role));

		}else{

			$stmt = $pdo->query("SELECT id, name, email, role, created_at FROM users ORDER BY name ASC");

		}

		return $stmt->fetchAll();

	}

	public static function find($id){

		$stmt = DB::pdo()->prepare("SELECT id, name, email, role, created_at FROM users WHERE id = :id");
		$stmt->execute(array('id' => $id));

		return $stmt->fetch();

	}

	public static function findByEmail($email){

		$stmt = DB::pdo()->prepare("SELECT * FROM users WHERE email = :email");
		$stmt->execute(array('email' => $email));

		return $stmt->fetch();

	}

	/* Verifica credenciales y retorna el usuario o false */
	public static function login($email, $password){

		$user = self::findByEmail(trim($email));

		if(!$user || !password_verify($password, $user['password'])){
			return false;
		}

		unset($user['password']);

		return $user;

	}

	public static function create($data){

		$stmt = DB::pdo()->prepare(
			"INSERT INTO users (name, email, password, role)
			 VALUES (:name, :email, :password, :role)"
		);

		$stmt->execute(array(
			'name' => trim($data['name']),
			'email' => trim($data['email']),
			'password' => password_hash($data['password'], PASSWORD_BCRYPT),
			'role' => $data['role']
		));

		return self::find(DB::pdo()->lastInsertId());

	}

	public static function update($id, $data){

		$fields = "name = :name, email = :email";
		$params = array(
			'name' => trim($data['name']),
			'email' => trim($data['email']),
			'id' => $id
		);

		/* La contraseña solo se actualiza si viene una nueva */
		if(!empty($data['password'])){
			$fields .= ", password = :password";
			$params['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
		}

		$stmt = DB::pdo()->prepare("UPDATE users SET ".$fields." WHERE id = :id");
		$stmt->execute($params);

		return self::find($id);

	}

	public static function delete($id){

		$stmt = DB::pdo()->prepare("DELETE FROM users WHERE id = :id");
		$stmt->execute(array('id' => $id));

		return $stmt->rowCount() > 0;

	}

}
