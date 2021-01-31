/*=============================================
Usuarios del admin (secretarias y
administradores): CRUD vía AJAX
=============================================*/

const usersRole = window.USERS_ROLE;

async function loadUsers(){

	const users = await api.get('api.php?resource=users&role=' + usersRole);

	const tbody = document.getElementById('usersTable');
	tbody.innerHTML = '';

	if(users.error){
		toast(users.error, 'danger');
		return;
	}

	if(users.length === 0){
		tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-4">Sin usuarios</td></tr>';
		return;
	}

	users.forEach(user => {

		const tr = document.createElement('tr');
		tr.innerHTML =
			'<td><strong>' + user.name + '</strong></td>' +
			'<td>' + user.email + '</td>' +
			'<td>' + formatDate(user.created_at) + '</td>' +
			'<td class="text-right">' +
				'<button class="btn btn-sm btn-outline-primary mr-1" onclick="editUser(' + user.id + ')"><i class="fas fa-pencil-alt"></i></button>' +
				'<button class="btn btn-sm btn-outline-danger" onclick="deleteUser(' + user.id + ')"><i class="fas fa-trash"></i></button>' +
			'</td>';
		tbody.appendChild(tr);

	});

}

function editUser(id){

	api.get('api.php?resource=users&role=' + usersRole).then(users => {

		const user = users.find(row => String(row.id) === String(id));

		if(!user){
			toast('Usuario no encontrado', 'danger');
			return;
		}

		document.getElementById('userModalTitle').textContent = 'Editar usuario';
		document.getElementById('userId').value = user.id;
		document.getElementById('userName').value = user.name;
		document.getElementById('userEmail').value = user.email;
		document.getElementById('userPassword').value = '';

		$('#userModal').modal('show');

	});

}

function deleteUser(id){

	if(!confirm('¿Eliminar este usuario?')) return;

	api.delete('api.php?resource=users&id=' + id).then(result => {

		if(result.error){
			toast(result.error, 'danger');
			return;
		}

		toast(result.message);
		loadUsers();

	});

}

document.addEventListener('DOMContentLoaded', () => {

	loadUsers();

	document.getElementById('btnNewUser').addEventListener('click', () => {

		document.getElementById('userModalTitle').textContent = 'Nuevo usuario';
		document.getElementById('userForm').reset();
		document.getElementById('userId').value = '';

	});

	document.getElementById('userForm').addEventListener('submit', async event => {

		event.preventDefault();

		const id = document.getElementById('userId').value;

		const data = {
			name: document.getElementById('userName').value.trim(),
			email: document.getElementById('userEmail').value.trim(),
			password: document.getElementById('userPassword').value,
			role: usersRole
		};

		if(!id && data.password === ''){
			toast('La contraseña es obligatoria para un usuario nuevo', 'warning');
			return;
		}

		const result = id
			? await api.put('api.php?resource=users&id=' + id, data)
			: await api.post('api.php?resource=users', data);

		if(result.error){
			toast(result.error, 'danger');
			return;
		}

		toast(id ? 'Usuario actualizado' : 'Usuario creado');
		$('#userModal').modal('hide');
		loadUsers();

	});

});
