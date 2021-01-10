<?php

require_once __DIR__.'/../db.php';

/*=============================================
Modelo de citas médicas
=============================================*/

class Appointment{

	public static function all($status = '', $search = '', $date = '', $doctorId = ''){

		$pdo = DB::pdo();

		$sql = "SELECT a.*, p.name AS patient_name, p.email AS patient_email, p.phone AS patient_phone,
		               d.name AS doctor_name, c.name AS consultorio_name
		        FROM appointments a
		        INNER JOIN patients p ON p.id = a.patient_id
		        INNER JOIN doctors d ON d.id = a.doctor_id
		        INNER JOIN consultorios c ON c.id = d.consultorio_id";

		$where = array();
		$params = array();

		if($doctorId !== ''){
			$where[] = "a.doctor_id = :doctor_id";
			$params['doctor_id'] = $doctorId;
		}

		if($status !== ''){
			$where[] = "a.status = :status";
			$params['status'] = $status;
		}

		if($date !== ''){
			$where[] = "a.date = :date";
			$params['date'] = $date;
		}

		if($search !== ''){
			$where[] = "(a.code LIKE :search OR p.name LIKE :search OR d.name LIKE :search)";
			$params['search'] = '%'.$search.'%';
		}

		if(!empty($where)){
			$sql .= " WHERE ".implode(" AND ", $where);
		}

		$sql .= " ORDER BY a.date DESC, a.time DESC";

		$stmt = $pdo->prepare($sql);
		$stmt->execute($params);

		return $stmt->fetchAll();

	}

	public static function find($id){

		$stmt = DB::pdo()->prepare(
			"SELECT a.*, p.name AS patient_name, p.email AS patient_email, p.phone AS patient_phone,
			        p.document AS patient_document, d.name AS doctor_name, c.name AS consultorio_name
			 FROM appointments a
			 INNER JOIN patients p ON p.id = a.patient_id
			 INNER JOIN doctors d ON d.id = a.doctor_id
			 INNER JOIN consultorios c ON c.id = d.consultorio_id
			 WHERE a.id = :id"
		);
		$stmt->execute(array('id' => $id));

		return $stmt->fetch();

	}

	public static function findByCode($code){

		$stmt = DB::pdo()->prepare(
			"SELECT a.*, p.name AS patient_name, p.email AS patient_email, p.phone AS patient_phone,
			        d.name AS doctor_name, c.name AS consultorio_name
			 FROM appointments a
			 INNER JOIN patients p ON p.id = a.patient_id
			 INNER JOIN doctors d ON d.id = a.doctor_id
			 INNER JOIN consultorios c ON c.id = d.consultorio_id
			 WHERE a.code = :code"
		);
		$stmt->execute(array('code' => $code));

		return $stmt->fetch();

	}

	public static function nextCode(){

		$count = (int) DB::pdo()->query("SELECT COUNT(*) FROM appointments")->fetchColumn();

		return 'CITA-'.date('Y').'-'.str_pad($count + 1, 4, '0', STR_PAD_LEFT);

	}

	/* Valida que el horario siga libre */
	public static function slotAvailable($doctorId, $date, $time){

		$stmt = DB::pdo()->prepare(
			"SELECT COUNT(*) FROM appointments
			 WHERE doctor_id = :doctor_id
			   AND date = :date
			   AND time = :time
			   AND status IN ('pendiente', 'confirmada')"
		);
		$stmt->execute(array(
			'doctor_id' => $doctorId,
			'date' => $date,
			'time' => $time
		));

		return (int) $stmt->fetchColumn() === 0;

	}

	public static function create($data, $patientId){

		$stmt = DB::pdo()->prepare(
			"INSERT INTO appointments (code, doctor_id, patient_id, date, time, reason, status, notes)
			 VALUES (:code, :doctor_id, :patient_id, :date, :time, :reason, :status, :notes)"
		);

		$stmt->execute(array(
			'code' => self::nextCode(),
			'doctor_id' => (int) $data['doctor_id'],
			'patient_id' => $patientId,
			'date' => $data['date'],
			'time' => $data['time'],
			'reason' => isset($data['reason']) ? trim($data['reason']) : '',
			'status' => 'pendiente',
			'notes' => isset($data['notes']) ? trim($data['notes']) : ''
		));

		return self::find(DB::pdo()->lastInsertId());

	}

	public static function updateStatus($id, $status){

		if(!in_array($status, APPOINTMENT_STATUSES)){
			return false;
		}

		$stmt = DB::pdo()->prepare("UPDATE appointments SET status = :status WHERE id = :id");
		$stmt->execute(array('status' => $status, 'id' => $id));

		return self::find($id);

	}

	public static function delete($id){

		$stmt = DB::pdo()->prepare("DELETE FROM appointments WHERE id = :id");
		$stmt->execute(array('id' => $id));

		return $stmt->rowCount() > 0;

	}

	public static function stats(){

		$pdo = DB::pdo();

		$byStatus = array();
		$stmt = $pdo->query("SELECT status, COUNT(*) AS total FROM appointments GROUP BY status");

		foreach($stmt->fetchAll() as $row){
			$byStatus[$row['status']] = (int) $row['total'];
		}

		$totalAppointments = (int) $pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn();

		$today = (int) $pdo->query(
			"SELECT COUNT(*) FROM appointments WHERE date = CURDATE() AND status != 'cancelada'"
		)->fetchColumn();

		$stmt = $pdo->query(
			"SELECT a.id, a.code, a.date, a.time, a.status,
			        p.name AS patient_name, d.name AS doctor_name
			 FROM appointments a
			 INNER JOIN patients p ON p.id = a.patient_id
			 INNER JOIN doctors d ON d.id = a.doctor_id
			 ORDER BY a.id DESC LIMIT 5"
		);
		$recent = $stmt->fetchAll();

		/* Citas por mes para la gráfica */
		$stmt = $pdo->query(
			"SELECT DATE_FORMAT(date, '%Y-%m') AS month, COUNT(*) AS total
			 FROM appointments
			 GROUP BY month ORDER BY month ASC LIMIT 12"
		);
		$byMonth = $stmt->fetchAll();

		return array(
			'total_appointments' => $totalAppointments,
			'today' => $today,
			'by_status' => $byStatus,
			'recent' => $recent,
			'by_month' => $byMonth
		);

	}

}
