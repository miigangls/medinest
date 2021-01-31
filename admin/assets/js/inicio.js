/*=============================================
Gestor del inicio: edita el contenido
de la página principal del sitio público
=============================================*/

async function loadInicio(){

	const inicio = await api.get('api.php?resource=inicio');

	if(inicio.error){
		toast(inicio.error, 'danger');
		return;
	}

	document.getElementById('inicioTitulo').value = inicio.titulo || '';
	document.getElementById('inicioSubtitulo').value = inicio.subtitulo || '';
	document.getElementById('inicioDescripcion').value = inicio.descripcion || '';
	document.getElementById('inicioTelefono').value = inicio.telefono || '';
	document.getElementById('inicioEmail').value = inicio.email || '';
	document.getElementById('inicioDireccion').value = inicio.direccion || '';
	document.getElementById('inicioHorario').value = inicio.horario || '';

}

document.addEventListener('DOMContentLoaded', () => {

	loadInicio();

	document.getElementById('inicioForm').addEventListener('submit', async event => {

		event.preventDefault();

		const data = {
			titulo: document.getElementById('inicioTitulo').value.trim(),
			subtitulo: document.getElementById('inicioSubtitulo').value.trim(),
			descripcion: document.getElementById('inicioDescripcion').value.trim(),
			telefono: document.getElementById('inicioTelefono').value.trim(),
			email: document.getElementById('inicioEmail').value.trim(),
			direccion: document.getElementById('inicioDireccion').value.trim(),
			horario: document.getElementById('inicioHorario').value.trim()
		};

		const result = await api.put('api.php?resource=inicio', data);

		if(result.error){
			toast(result.error, 'danger');
			return;
		}

		toast('Contenido del inicio actualizado');

	});

});
