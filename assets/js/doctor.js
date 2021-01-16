/*=============================================
Detalle del médico: horarios disponibles
y formulario de agendamiento
=============================================*/

const doctorId = new URLSearchParams(window.location.search).get('id');
let selectedSlot = null;

async function loadDoctor(){

	const doctor = await api.get('api/doctors.php?id=' + doctorId);

	if(doctor.error){
		toast(doctor.error, 'danger');
		window.location = 'index.php';
		return;
	}

	document.getElementById('doctorName').textContent = doctor.name;
	document.getElementById('doctorSpecialty').innerHTML =
		'<span class="badge text-bg-primary">' + doctor.consultorio_name + '</span>';
	document.getElementById('doctorBio').textContent = doctor.bio || '';
	document.getElementById('doctorSchedule').textContent =
		doctor.work_start.substring(0, 5) + ' - ' + doctor.work_end.substring(0, 5);

	/* Fecha mínima: hoy */
	document.getElementById('appointmentDate').min = new Date().toISOString().split('T')[0];

}

/* Carga los horarios del día seleccionado */
async function loadSlots(){

	const date = document.getElementById('appointmentDate').value;

	if(!date) return;

	selectedSlot = null;
	document.getElementById('patientFields').classList.add('d-none');

	const result = await api.get('api/slots.php?doctor_id=' + doctorId + '&date=' + date);

	const wrapper = document.getElementById('slotsWrapper');
	const grid = document.getElementById('slotsGrid');

	grid.innerHTML = '';

	if(result.error){
		toast(result.error, 'danger');
		wrapper.classList.add('d-none');
		return;
	}

	wrapper.classList.remove('d-none');

	const available = result.slots.filter(slot => slot.available);

	if(available.length === 0){
		grid.innerHTML = '<div class="text-muted">No hay horarios disponibles en esta fecha</div>';
		return;
	}

	result.slots.forEach(slot => {

		const button = document.createElement('button');
		button.type = 'button';
		button.className = 'btn btn-sm ' + (slot.available ? 'btn-outline-primary slot-btn' : 'btn-outline-secondary');
		button.textContent = slot.time;
		button.disabled = !slot.available;

		if(slot.available){

			button.addEventListener('click', () => {

				document.querySelectorAll('.slot-btn').forEach(btn => btn.classList.remove('active'));
				button.classList.add('active');

				selectedSlot = slot.time;

				document.getElementById('selectedSlotLabel').textContent =
					result.date + ' a las ' + slot.time;
				document.getElementById('patientFields').classList.remove('d-none');

			});

		}

		grid.appendChild(button);

	});

}

document.addEventListener('DOMContentLoaded', () => {

	if(!doctorId){
		window.location = 'index.php';
		return;
	}

	loadDoctor();

	document.getElementById('appointmentDate').addEventListener('change', loadSlots);

	document.getElementById('appointmentForm').addEventListener('submit', async event => {

		event.preventDefault();

		if(!selectedSlot){
			toast('Selecciona un horario', 'warning');
			return;
		}

		const button = document.getElementById('btnBook');
		button.disabled = true;
		button.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Agendando...';

		const data = {
			doctor_id: doctorId,
			date: document.getElementById('appointmentDate').value,
			time: selectedSlot,
			name: document.getElementById('patientName').value.trim(),
			email: document.getElementById('patientEmail').value.trim(),
			phone: document.getElementById('patientPhone').value.trim(),
			document: document.getElementById('patientDocument').value.trim(),
			birth_date: document.getElementById('patientBirthDate').value,
			reason: document.getElementById('appointmentReason').value.trim()
		};

		const appointment = await api.post('api/appointments.php', data);

		button.disabled = false;
		button.innerHTML = '<i class="bi bi-calendar-check"></i> Confirmar cita';

		if(appointment.error){
			toast(appointment.error, 'danger');
			loadSlots();
			return;
		}

		window.location = 'index.php?page=cita&code=' + appointment.code;

	});

});
