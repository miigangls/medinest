/*=============================================
Consultorios del admin: CRUD vía AJAX
=============================================*/

async function loadConsultorios(){

	const consultorios = await api.get('api.php?resource=consultorios');

	const tbody = document.getElementById('consultoriosTable');
	tbody.innerHTML = '';

	if(consultorios.error){
		toast(consultorios.error, 'danger');
		return;
	}

	if(consultorios.length === 0){
		tbody.innerHTML = '<tr><td colspan="3" class="text-center text-muted py-4">Sin consultorios</td></tr>';
		return;
	}

	consultorios.forEach(consultorio => {

		const tr = document.createElement('tr');
		tr.innerHTML =
			'<td><strong>' + consultorio.name + '</strong></td>' +
			'<td>' + (consultorio.description || '—') + '</td>' +
			'<td class="text-right">' +
				'<button class="btn btn-sm btn-outline-primary mr-1" onclick="editConsultorio(' + consultorio.id + ')"><i class="fas fa-pencil-alt"></i></button>' +
				'<button class="btn btn-sm btn-outline-danger" onclick="deleteConsultorio(' + consultorio.id + ')"><i class="fas fa-trash"></i></button>' +
			'</td>';
		tbody.appendChild(tr);

	});

}

function editConsultorio(id){

	api.get('api.php?resource=consultorios&id=' + id).then(consultorio => {

		if(consultorio.error){
			toast(consultorio.error, 'danger');
			return;
		}

		document.getElementById('consultorioModalTitle').textContent = 'Editar consultorio';
		document.getElementById('consultorioId').value = consultorio.id;
		document.getElementById('consultorioName').value = consultorio.name;
		document.getElementById('consultorioDescription').value = consultorio.description || '';

		$('#consultorioModal').modal('show');

	});

}

function deleteConsultorio(id){

	if(!confirm('¿Eliminar este consultorio?')) return;

	api.delete('api.php?resource=consultorios&id=' + id).then(result => {

		if(result.error){
			toast(result.error, 'danger');
			return;
		}

		toast(result.message);
		loadConsultorios();

	});

}

document.addEventListener('DOMContentLoaded', () => {

	loadConsultorios();

	document.getElementById('btnNewConsultorio').addEventListener('click', () => {

		document.getElementById('consultorioModalTitle').textContent = 'Nuevo consultorio';
		document.getElementById('consultorioForm').reset();
		document.getElementById('consultorioId').value = '';

	});

	document.getElementById('consultorioForm').addEventListener('submit', async event => {

		event.preventDefault();

		const id = document.getElementById('consultorioId').value;

		const data = {
			name: document.getElementById('consultorioName').value.trim(),
			description: document.getElementById('consultorioDescription').value.trim()
		};

		const result = id
			? await api.put('api.php?resource=consultorios&id=' + id, data)
			: await api.post('api.php?resource=consultorios', data);

		if(result.error){
			toast(result.error, 'danger');
			return;
		}

		toast(id ? 'Consultorio actualizado' : 'Consultorio creado');
		$('#consultorioModal').modal('hide');
		loadConsultorios();

	});

});
