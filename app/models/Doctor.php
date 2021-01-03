<?php

require_once __DIR__.'/../db.php';

/*=============================================
Modelo de médicos
=============================================*/

class Doctor{

	public static function all($consultorioId = '', $search = '', $onlyActive = true){

		$pdo = DB::pdo();

		$sql = "SELECT d.*, c.name AS consultorio_name
		        FROM doctors d
		        INNER JOIN consultorios c ON c.id = d.consultorio_id";

		$where = array();
		$params = array();

		if($onlyActive){
			$where[] = "d.status = 'activo'";
		}

		if($consultorioId !== ''){
			$where[] = "d.consultorio_id = :consultorio";
			$params['consultorio'] = $consultorioId;
		}

		if($search !== ''){
			$where[] = "d.name LIKE :search";
			$params['search'] = '%'.$search.'%';
		}

		if(!empty($where)){
			$sql .= " WHERE ".implode(" AND ", $where);
		}

		$sql .= " ORDER BY d.name ASC";

		$stmt = $pdo->prepare($sql);
		$stmt->execute($params);

		return $stmt->fetchAll();

	}

	public static function find($id){

		$stmt = DB::pdo()->prepare(
			"SELECT d.*, c.name AS consultorio_name
			 FROM doctors d
			 INNER JOIN consultorios c ON c.id = d.consultorio_id
			 WHERE d.id = :id"
		);
		$stmt->execute(array('id' => $id));

		return $stmt->fetch();

	}

	/* Médico asociado a una cuenta de usuario (rol doctor) */
	public static function findByUserId($userId){

		$stmt = DB::pdo()->prepare(
			"SELECT d.*, c.name AS consultorio_name
			 FROM doctors d
			 INNER JOIN consultorios c ON c.id = d.consultorio_id
			 WHERE d.user_id = :user_id"
		);
		$stmt->execute(array('user_id' => $userId));

		return $stmt->fetch();

	}

	public static function create($data){

		$stmt = DB::pdo()->prepare(
			"INSERT INTO doctors (consultorio_id, user_id, name, email, phone, bio, work_start, work_end, slot_minutes, status)
			 VALUES (:consultorio_id, :user_id, :name, :email, :phone, :bio, :work_start, :work_end, :slot_minutes, :status)"
		);

		$stmt->execute(array(
			'consultorio_id' => (int) $data['consultorio_id'],
			'user_id' => !empty($data['user_id']) ? (int) $data['user_id'] : null,
			'name' => trim($data['name']),
			'email' => isset($data['email']) ? trim($data['email']) : '',
			'phone' => isset($data['phone']) ? trim($data['phone']) : '',
			'bio' => isset($data['bio']) ? trim($data['bio']) : '',
			'work_start' => isset($data['work_start']) ? $data['work_start'] : '08:00',
			'work_end' => isset($data['work_end']) ? $data['work_end'] : '17:00',
			'slot_minutes' => isset($data['slot_minutes']) ? (int) $data['slot_minutes'] : 30,
			'status' => isset($data['status']) ? $data['status'] : 'activo'
		));

		return self::find(DB::pdo()->lastInsertId());

	}

	public static function update($id, $data){

		$stmt = DB::pdo()->prepare(
			"UPDATE doctors
			 SET consultorio_id = :consultorio_id, name = :name, email = :email, phone = :phone,
			     bio = :bio, work_start = :work_start, work_end = :work_end,
			     slot_minutes = :slot_minutes, status = :status
			 WHERE id = :id"
		);

		$stmt->execute(array(
			'consultorio_id' => (int) $data['consultorio_id'],
			'name' => trim($data['name']),
			'email' => isset($data['email']) ? trim($data['email']) : '',
			'phone' => isset($data['phone']) ? trim($data['phone']) : '',
			'bio' => isset($data['bio']) ? trim($data['bio']) : '',
			'work_start' => $data['work_start'],
			'work_end' => $data['work_end'],
			'slot_minutes' => (int) $data['slot_minutes'],
			'status' => $data['status'],
			'id' => $id
		));

		return self::find($id);

	}

	public static function delete($id){

		$stmt = DB::pdo()->prepare("DELETE FROM doctors WHERE id = :id");
		$stmt->execute(array('id' => $id));

		return $stmt->rowCount() > 0;

	}

	/* Horas ya ocupadas del médico en una fecha */
	public static function takenSlots($doctorId, $date){

		$stmt = DB::pdo()->prepare(
			"SELECT time FROM appointments
			 WHERE doctor_id = :doctor_id
			   AND date = :date
			   AND status IN ('pendiente', 'confirmada')"
		);
		$stmt->execute(array('doctor_id' => $doctorId, 'date' => $date));

		return array_map(function($row){
			return substr($row['time'], 0, 5);
		}, $stmt->fetchAll());

	}

	/* Genera los horarios del día con su disponibilidad */
	public static function slots($doctor, $date){

		$taken = self::takenSlots($doctor['id'], $date);

		$slots = array();
		$current = strtotime($doctor['work_start']);
		$end = strtotime($doctor['work_end']);
		$step = (int) $doctor['slot_minutes'] * 60;

		while($current + $step <= $end){

			$time = date('H:i', $current);

			$slots[] = array(
				'time' => $time,
				'available' => !in_array($time, $taken)
			);

			$current += $step;

		}

		return $slots;

	}

}
