/*=============================================
Dashboard del admin: estadísticas y gráfica
=============================================*/

document.addEventListener('DOMContentLoaded', async () => {

	const stats = await api.get('../api/stats.php');

	if(stats.error){
		toast(stats.error, 'danger');
		return;
	}

	document.getElementById('statAppointments').textContent = stats.total_appointments;
	document.getElementById('statToday').textContent = stats.today;
	document.getElementById('statDoctors').textContent = stats.total_doctors;
	document.getElementById('statPatients').textContent = stats.total_patients;

	/* Gráfica de citas por mes */
	const labels = stats.by_month.map(row => row.month);
	const counts = stats.by_month.map(row => row.total);

	new Chart(document.getElementById('monthChart'), {
		type: 'bar',
		data: {
			labels: labels,
			datasets: [{
				label: 'Citas',
				data: counts,
				backgroundColor: '#17a2b8'
			}]
		},
		options: {
			plugins: { legend: { display: false } },
			scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
		}
	});

	/* Citas recientes */
	const tbody = document.getElementById('recentAppointments');
	tbody.innerHTML = '';

	stats.recent.forEach(appointment => {

		const tr = document.createElement('tr');
		tr.innerHTML =
			'<td>' + appointment.code + '</td>' +
			'<td>' + appointment.patient_name + '</td>' +
			'<td>' + appointment.doctor_name + '</td>' +
			'<td>' + statusBadge(appointment.status) + '</td>';
		tbody.appendChild(tr);

	});

});
