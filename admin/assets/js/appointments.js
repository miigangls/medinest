/*=============================================
Citas del admin: listado, estados y eliminación
=============================================*/

async function loadAppointments(){

	const status = document.getElementById('filterStatus').value;
	const date = document.getElementById('filterDate').value;
	const search = document.getElementById('appointmentSearch').value.trim();

	let url = 'api.php?resource=appointments&status=' + encodeURIComponent(status);
	url += '&date=' + encodeURIComponent(date);
	url += '&search=' + encodeURIComponent(search);

	const appointments = await api.get(url);

	const tbody = document.getElementById('appointmentsTable');
	tbody.innerHTML = '';

	if(appointments.error){
		toast(appointments.error, 'danger');
		return;
	}

	if(appointments.length === 0){
		tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">Sin resultados</td></tr>';
		return;
	}

	appointments.forEach(appointment => {

		const tr = document.createElement('tr');
		tr.innerHTML =
			'<td>' + appointment.code + '</td>' +
			'<td>' + appointment.patient_name + '<br><small class="text-muted">' + appointment.patient_email + '</small></td>' +
			'<td>' + appointment.doctor_name + '<br><small class="text-muted">' + appointment.consultorio_name + '</small></td>' +
			'<td><small>' + appointment.date + '<br>' + appointment.time.substring(0, 5) + '</small></td>' +
			'<td>' + statusBadge(appointment.status) + '</td>' +
			'<td class="text-right">' +
				'<div class="btn-group btn-group-sm">' +
					(appointment.status === 'pendiente'
						? '<button class="btn btn-outline-info" title="Confirmar" onclick="changeStatus(' + appointment.id + ', \'confirmada\')"><i class="fas fa-check"></i></button>'
						: '') +
					(appointment.status === 'confirmada'
						? '<button class="btn btn-outline-success" title="Completar" onclick="changeStatus(' + appointment.id + ', \'completada\')"><i class="fas fa-check-double"></i></button>'
						: '') +
					(appointment.status !== 'cancelada' && appointment.status !== 'completada'
						? '<button class="btn btn-outline-warning" title="Cancelar" onclick="changeStatus(' + appointment.id + ', \'cancelada\')"><i class="fas fa-ban"></i></button>'
						: '') +
					'<button class="btn btn-outline-danger" title="Eliminar" onclick="deleteAppointment(' + appointment.id + ')"><i class="fas fa-trash"></i></button>' +
				'</div>' +
			'</td>';
		tbody.appendChild(tr);

	});

}

function changeStatus(id, status){

	api.patch('api.php?resource=appointments&id=' + id, { status: status }).then(result => {

		if(result.error){
			toast(result.error, 'danger');
			return;
		}

		toast('Cita ' + status);
		loadAppointments();

	});

}

function deleteAppointment(id){

	if(!confirm('¿Eliminar esta cita?')) return;

	api.delete('api.php?resource=appointments&id=' + id).then(result => {

		if(result.error){
			toast(result.error, 'danger');
			return;
		}

		toast(result.message);
		loadAppointments();

	});

}

document.addEventListener('DOMContentLoaded', () => {

	loadAppointments();

	document.getElementById('filterStatus').addEventListener('change', loadAppointments);
	document.getElementById('filterDate').addEventListener('change', loadAppointments);
	document.getElementById('appointmentSearch').addEventListener('input', debounce(loadAppointments));

});
