/*=============================================
Helpers globales: API, formato y notificaciones
=============================================*/

const api = {

	async request(url, options = {}){

		options.headers = Object.assign(
			{ 'Content-Type': 'application/json' },
			options.headers || {}
		);

		const response = await fetch(url, options);

		let data = null;

		try{
			data = await response.json();
		}catch(e){
			data = { error: 'Respuesta inválida del servidor' };
		}

		if(!response.ok && !data.error){
			data.error = 'Error ' + response.status;
		}

		return data;

	},

	get(url){
		return this.request(url);
	},

	post(url, body){
		return this.request(url, { method: 'POST', body: JSON.stringify(body) });
	},

	put(url, body){
		return this.request(url, { method: 'PUT', body: JSON.stringify(body) });
	},

	patch(url, body){
		return this.request(url, { method: 'PATCH', body: JSON.stringify(body) });
	},

	delete(url){
		return this.request(url, { method: 'DELETE' });
	}

};

/* Formato de moneda colombiana */
function money(value){

	return new Intl.NumberFormat('es-CO', {
		style: 'currency',
		currency: 'COP',
		maximumFractionDigits: 0
	}).format(value || 0);

}

function formatDate(value){

	if(!value) return '';

	return new Date(value.replace(' ', 'T')).toLocaleDateString('es-CO', {
		year: 'numeric',
		month: 'short',
		day: 'numeric'
	});

}

/* Badge de estado de cita */
function statusBadge(status){

	const badges = {
		pendiente: 'warning',
		confirmada: 'info',
		completada: 'success',
		cancelada: 'secondary'
	};

	const color = badges[status] || 'secondary';

	return '<span class="badge bg-' + color + '">' + status + '</span>';

}

/* Notificación flotante (Bootstrap 5; con fallback simple) */
function toast(message, type = 'success'){

	/* Fallback sin Bootstrap (panel AdminLTE usa Bootstrap 4) */
	if(typeof bootstrap === 'undefined'){

		const element = document.createElement('div');
		element.style.cssText = 'position:fixed;bottom:20px;right:20px;z-index:9999;padding:12px 20px;border-radius:6px;color:#fff;background:' +
			(type === 'danger' ? '#dc3545' : type === 'warning' ? '#ffc107' : '#28a745');
		element.textContent = message;
		document.body.appendChild(element);

		setTimeout(() => element.remove(), 3000);
		return;

	}

	const containerId = 'toastContainer';
	let container = document.getElementById(containerId);

	if(!container){

		container = document.createElement('div');
		container.id = containerId;
		container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
		document.body.appendChild(container);

	}

	const element = document.createElement('div');
	element.className = 'toast align-items-center text-bg-' + type + ' border-0';
	element.setAttribute('role', 'alert');
	element.innerHTML =
		'<div class="d-flex">' +
			'<div class="toast-body">' + message + '</div>' +
			'<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>' +
		'</div>';

	container.appendChild(element);

	const instance = new bootstrap.Toast(element, { delay: 3000 });
	instance.show();

}

/* Debounce para los buscadores */
function debounce(fn, wait = 350){

	let timeout;

	return function(...args){
		clearTimeout(timeout);
		timeout = setTimeout(() => fn.apply(this, args), wait);
	};

}
