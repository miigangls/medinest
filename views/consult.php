<div class="container py-4">
	<div class="row justify-content-center">
		<div class="col-lg-7">

			<div class="card shadow-sm mb-4">
				<div class="card-header bg-white fw-bold">Consultar cita</div>
				<div class="card-body">
					<div class="input-group">
						<span class="input-group-text"><i class="bi bi-ticket-perforated"></i></span>
						<input type="text" class="form-control" id="appointmentCode" placeholder="Código de cita (ej: CITA-2021-0001)">
						<button class="btn btn-primary" id="btnFindAppointment">Consultar</button>
					</div>
				</div>
			</div>

			<div id="appointmentResult"></div>

		</div>
	</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {

	const params = new URLSearchParams(window.location.search);
	const code = params.get('code');

	if(code){
		document.getElementById('appointmentCode').value = code;
		findAppointment(code);
	}

	document.getElementById('btnFindAppointment').addEventListener('click', () => {
		findAppointment(document.getElementById('appointmentCode').value.trim());
	});

});

async function findAppointment(code){

	const result = document.getElementById('appointmentResult');

	if(!code){
		result.innerHTML = '<div class="alert alert-warning">Ingresa un código de cita</div>';
		return;
	}

	const appointment = await api.get('api/appointments.php?code=' + encodeURIComponent(code));

	if(appointment.error){
		result.innerHTML = '<div class="alert alert-danger">' + appointment.error + '</div>';
		return;
	}

	let banner = '';

	if(appointment.status === 'confirmada'){

		banner = '<div class="alert alert-info"><i class="bi bi-info-circle"></i> Tu cita está confirmada. ¡Te esperamos!</div>';

	}else if(appointment.status === 'completada'){

		banner = '<div class="alert alert-success"><i class="bi bi-check-circle"></i> Esta cita ya fue atendida.</div>';

	}else if(appointment.status === 'cancelada'){

		banner = '<div class="alert alert-secondary"><i class="bi bi-slash-circle"></i> Esta cita fue cancelada.</div>';

	}else{

		banner = '<div class="alert alert-warning"><i class="bi bi-clock"></i> Tu cita está pendiente de confirmación.</div>';

	}

	result.innerHTML =
		banner +
		'<div class="card shadow-sm">' +
			'<div class="card-body">' +
				'<div class="d-flex justify-content-between align-items-center mb-3">' +
					'<h2 class="h4 mb-0">' + appointment.code + '</h2>' +
					statusBadge(appointment.status) +
				'</div>' +
				'<div class="row">' +
					'<div class="col-md-6">' +
						'<h6 class="text-muted">Médico</h6>' +
						'<div class="fs-5">' + appointment.doctor_name + '</div>' +
						'<div class="text-muted">' + appointment.consultorio_name + '</div>' +
					'</div>' +
					'<div class="col-md-6">' +
						'<h6 class="text-muted">Paciente</h6>' +
						'<div>' + appointment.patient_name + '</div>' +
						'<div class="text-muted">' + appointment.patient_email + '</div>' +
					'</div>' +
				'</div>' +
				'<hr>' +
				'<div class="row text-center">' +
					'<div class="col-4"><div class="text-muted small">Fecha</div><strong>' + appointment.date + '</strong></div>' +
					'<div class="col-4"><div class="text-muted small">Hora</div><strong>' + appointment.time.substring(0, 5) + '</strong></div>' +
					'<div class="col-4"><div class="text-muted small">Motivo</div><strong>' + (appointment.reason || '—') + '</strong></div>' +
				'</div>' +
			'</div>' +
		'</div>';

}
</script>
