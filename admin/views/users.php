<div class="card">
	<div class="card-header">
		<div class="row w-100">
			<div class="col text-right">
				<button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#userModal" id="btnNewUser">
					<i class="fas fa-plus"></i> Nuevo usuario
				</button>
			</div>
		</div>
	</div>
	<div class="card-body table-responsive p-0">
		<table class="table table-hover mb-0">
			<thead>
				<tr>
					<th>Nombre</th>
					<th>Correo</th>
					<th>Registrado</th>
					<th class="text-right">Acciones</th>
				</tr>
			</thead>
			<tbody id="usersTable"></tbody>
		</table>
	</div>
</div>

<!-- Modal usuario -->
<div class="modal fade" id="userModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<form id="userForm">
				<div class="modal-header">
					<h5 class="modal-title" id="userModalTitle">Nuevo usuario</h5>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>
				<div class="modal-body">
					<input type="hidden" id="userId">
					<div class="form-group">
						<label>Nombre completo *</label>
						<input type="text" class="form-control" id="userName" required>
					</div>
					<div class="form-group">
						<label>Correo electrónico *</label>
						<input type="email" class="form-control" id="userEmail" required>
					</div>
					<div class="form-group">
						<label>Contraseña <small class="text-muted">(vacía para no cambiarla)</small></label>
						<input type="password" class="form-control" id="userPassword" autocomplete="new-password">
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
					<button type="submit" class="btn btn-primary">Guardar</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script>
	/* Rol que gestiona esta vista: lo define el front controller */
	window.USERS_ROLE = '<?php echo $usersRole ?>';
</script>
