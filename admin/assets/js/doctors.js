/*=============================================
Doctores del admin: CRUD vía AJAX
(con creación opcional de su usuario)
=============================================*/

async function loadConsultorioOptions(selected = ''){

	const consultorios = await api.get('api.php?resource=consultorios');

	const select = document.getElementById('doctorConsultorio');
	select.innerHTML = '';

	consultorios.forEach(consultorio => {

		const option = document.createElement('option');
		option.value = consultorio.id;
		option.textContent = consultorio.name;

		if(String(consultorio.id) === String(selected)){
			option.selected = true;
		}

		select.appendChild(option);

	});

}

async function loadDoctors(){

	const search = document.getElementById('doctorSearch').value.trim();
	const doctors = await api.get('api.php?resource=doctors&search=' + encodeURIComponent(search));

	const tbody = document.getElementById('doctorsTable');
	tbody.innerHTML = '';

	if(doctors.error){
		toast(doctors.error, 'danger');
		return;
	}

	if(doctors.length === 0){
		tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Sin resultados</td></tr>';
		return;
	}

	doctors.forEach(doctor => {

		const tr = document.createElement('tr');
		tr.innerHTML =
			'<td><strong>' + doctor.name + '</strong><br><small class="text-muted">' + (doctor.email || '') + '</small></td>' +
			'<td>' + doctor.consultorio_name + '</td>' +
			'<td><small>' + doctor.work_start.substring(0, 5) + ' - ' + doctor.work_end.substring(0, 5) + '<br>citas de ' + doctor.slot_minutes + ' min</small></td>' +
			'<td><span class="badge ' + (doctor.status === 'activo' ? 'bg-success' : 'bg-secondary') + '">' + doctor.status + '</span></td>' +
			'<td class="text-right">' +
				'<button class="btn btn-sm btn-outline-primary mr-1" onclick="editDoctor(' + doctor.id + ')"><i class="fas fa-pencil-alt"></i></button>' +
				'<button class="btn btn-sm btn-outline-danger" onclick="deleteDoctor(' + doctor.id + ')"><i class="fas fa-trash"></i></button>' +
			'</td>';
		tbody.appendChild(tr);

	});

}

function editDoctor(id){

	api.get('api.php?resource=doctors&id=' + id).then(doctor => {

		if(doctor.error){
			toast(doctor.error, 'danger');
			return;
		}

		document.getElementById('doctorModalTitle').textContent = 'Editar médico';
		document.getElementById('doctorId').value = doctor.id;
		document.getElementById('doctorName').value = doctor.name;
		document.getElementById('doctorEmail').value = doctor.email || '';
		document.getElementById('doctorPassword').value = '';
		document.getElementById('doctorPhone').value = doctor.phone || '';
		document.getElementById('doctorWorkStart').value = doctor.work_start.substring(0, 5);
		document.getElementById('doctorWorkEnd').value = doctor.work_end.substring(0, 5);
		document.getElementById('doctorSlotMinutes').value = doctor.slot_minutes;
		document.getElementById('doctorStatus').value = doctor.status;
		document.getElementById('doctorBio').value = doctor.bio || '';

		loadConsultorioOptions(doctor.consultorio_id);

		$('#doctorModal').modal('show');

	});

}

function deleteDoctor(id){

	if(!confirm('¿Eliminar este médico?')) return;

	api.delete('api.php?resource=doctors&id=' + id).then(result => {

		if(result.error){
			toast(result.error, 'danger');
			return;
		}

		toast(result.message);
		loadDoctors();

	});

}

document.addEventListener('DOMContentLoaded', () => {

	loadDoctors();
	loadConsultorioOptions();

	document.getElementById('doctorSearch').addEventListener('input', debounce(loadDoctors));

	document.getElementById('btnNewDoctor').addEventListener('click', () => {

		document.getElementById('doctorModalTitle').textContent = 'Nuevo médico';
		document.getElementById('doctorForm').reset();
		document.getElementById('doctorId').value = '';
		loadConsultorioOptions();

	});

	document.getElementById('doctorForm').addEventListener('submit', async event => {

		event.preventDefault();

		const id = document.getElementById('doctorId').value;

		const data = {
			consultorio_id: document.getElementById('doctorConsultorio').value,
			name: document.getElementById('doctorName').value.trim(),
			email: document.getElementById('doctorEmail').value.trim(),
			password: document.getElementById('doctorPassword').value,
			phone: document.getElementById('doctorPhone').value.trim(),
			work_start: document.getElementById('doctorWorkStart').value,
			work_end: document.getElementById('doctorWorkEnd').value,
			slot_minutes: document.getElementById('doctorSlotMinutes').value,
			status: document.getElementById('doctorStatus').value,
			bio: document.getElementById('doctorBio').value.trim()
		};

		const result = id
			? await api.put('api.php?resource=doctors&id=' + id, data)
			: await api.post('api.php?resource=doctors', data);

		if(result.error){
			toast(result.error, 'danger');
			return;
		}

		toast(id ? 'Médico actualizado' : 'Médico creado');
		$('#doctorModal').modal('hide');
		loadDoctors();

	});

});
