/*=============================================
Pacientes del admin: listado con búsqueda
=============================================*/

async function loadPatients(){

	const search = document.getElementById('patientSearch').value.trim();
	const patients = await api.get('api.php?resource=patients&search=' + encodeURIComponent(search));

	const tbody = document.getElementById('patientsTable');
	tbody.innerHTML = '';

	if(patients.error){
		toast(patients.error, 'danger');
		return;
	}

	if(patients.length === 0){
		tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Sin resultados</td></tr>';
		return;
	}

	patients.forEach(patient => {

		const tr = document.createElement('tr');
		tr.innerHTML =
			'<td>' + patient.name + '</td>' +
			'<td>' + patient.email + '</td>' +
			'<td>' + (patient.phone || '—') + '</td>' +
			'<td>' + (patient.document || '—') + '</td>' +
			'<td>' + formatDate(patient.created_at) + '</td>';
		tbody.appendChild(tr);

	});

}

document.addEventListener('DOMContentLoaded', () => {

	loadPatients();

	document.getElementById('patientSearch').addEventListener('input', debounce(loadPatients));

});
