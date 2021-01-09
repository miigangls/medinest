/*=============================================
Home: consultorios y médicos con filtros AJAX
=============================================*/

async function loadConsultorios(){

	const consultorios = await api.get('api/consultorios.php');

	const grid = document.getElementById('consultoriosGrid');
	grid.innerHTML = '';

	const select = document.getElementById('filterConsultorio');

	consultorios.forEach(consultorio => {

		const col = document.createElement('div');
		col.className = 'col-md-4 col-sm-6';
		col.innerHTML =
			'<div class="card shadow-sm h-100 text-center specialty-card">' +
				'<div class="card-body">' +
					'<i class="bi bi-building display-4 text-primary"></i>' +
					'<h3 class="h5 mt-3">' + consultorio.name + '</h3>' +
					'<p class="text-muted small mb-0">' + (consultorio.description || '') + '</p>' +
				'</div>' +
			'</div>';
		grid.appendChild(col);

		const option = document.createElement('option');
		option.value = consultorio.id;
		option.textContent = consultorio.name;
		select.appendChild(option);

	});

}

async function loadDoctors(){

	const consultorioId = document.getElementById('filterConsultorio').value;
	const search = document.getElementById('doctorSearch').value.trim();

	let url = 'api/doctors.php?consultorio_id=' + encodeURIComponent(consultorioId);
	url += '&search=' + encodeURIComponent(search);

	const doctors = await api.get(url);

	const grid = document.getElementById('doctorsGrid');
	grid.innerHTML = '';

	if(doctors.error){
		toast(doctors.error, 'danger');
		return;
	}

	if(doctors.length === 0){
		grid.innerHTML = '<div class="col-12 text-center text-muted py-5">No hay médicos con esos filtros</div>';
		return;
	}

	doctors.forEach(doctor => {

		const col = document.createElement('div');
		col.className = 'col-md-4 col-sm-6';
		col.innerHTML =
			'<div class="card shadow-sm h-100 doctor-card">' +
				'<div class="doctor-photo">' +
					'<i class="bi bi-person-badge"></i>' +
				'</div>' +
				'<div class="card-body">' +
					'<h3 class="h5 mb-1">' + doctor.name + '</h3>' +
					'<div class="mb-2"><span class="badge text-bg-primary">' + doctor.consultorio_name + '</span></div>' +
					'<p class="text-muted small">' + (doctor.bio || '') + '</p>' +
					'<div class="text-muted small mb-3">' +
						'<i class="bi bi-clock"></i> ' + doctor.work_start.substring(0, 5) + ' - ' + doctor.work_end.substring(0, 5) +
					'</div>' +
					'<a href="index.php?page=doctor&id=' + doctor.id + '" class="btn btn-primary w-100">Agendar cita</a>' +
				'</div>' +
			'</div>';
		grid.appendChild(col);

	});

}

document.addEventListener('DOMContentLoaded', () => {

	loadConsultorios();
	loadDoctors();

	document.getElementById('filterConsultorio').addEventListener('change', loadDoctors);
	document.getElementById('doctorSearch').addEventListener('input', debounce(loadDoctors));

});
