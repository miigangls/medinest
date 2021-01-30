<div class="card">
	<div class="card-header">
		<div class="row w-100 align-items-center">
			<div class="col-md-4">
				<div class="input-group input-group-sm">
					<input type="text" class="form-control" id="doctorSearch" placeholder="Buscar médico...">
					<div class="input-group-append">
						<span class="input-group-text"><i class="fas fa-search"></i></span>
					</div>
				</div>
			</div>
			<div class="col text-right">
				<button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#doctorModal" id="btnNewDoctor">
					<i class="fas fa-plus"></i> Nuevo médico
				</button>
			</div>
		</div>
	</div>
	<div class="card-body table-responsive p-0">
		<table class="table table-hover mb-0">
			<thead>
				<tr>
					<th>Médico</th>
					<th>Consultorio</th>
					<th>Horario</th>
					<th>Estado</th>
					<th class="text-right">Acciones</th>
				</tr>
			</thead>
			<tbody id="doctorsTable"></tbody>
		</table>
	</div>
</div>

<!-- Modal médico -->
<div class="modal fade" id="doctorModal" tabindex="-1">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<form id="doctorForm">
				<div class="modal-header">
					<h5 class="modal-title" id="doctorModalTitle">Nuevo médico</h5>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>
				<div class="modal-body">
					<input type="hidden" id="doctorId">
					<div class="row">
						<div class="col-md-6 form-group">
							<label>Nombre completo *</label>
							<input type="text" class="form-control" id="doctorName" required>
						</div>
						<div class="col-md-6 form-group">
							<label>Consultorio *</label>
							<select class="form-control" id="doctorConsultorio" required></select>
						</div>
						<div class="col-md-6 form-group">
							<label>Correo</label>
							<input type="email" class="form-control" id="doctorEmail">
						</div>
						<div class="col-md-6 form-group">
							<label>Contraseña de acceso <small class="text-muted">(crea el usuario del doctor)</small></label>
							<input type="password" class="form-control" id="doctorPassword" autocomplete="new-password">
						</div>
						<div class="col-md-6 form-group">
							<label>Teléfono</label>
							<input type="text" class="form-control" id="doctorPhone">
						</div>
						<div class="col-md-4 form-group">
							<label>Inicio de jornada</label>
							<input type="time" class="form-control" id="doctorWorkStart" value="08:00">
						</div>
						<div class="col-md-4 form-group">
							<label>Fin de jornada</label>
							<input type="time" class="form-control" id="doctorWorkEnd" value="17:00">
						</div>
						<div class="col-md-4 form-group">
							<label>Duración cita (min)</label>
							<select class="form-control" id="doctorSlotMinutes">
								<option value="20">20</option>
								<option value="30" selected>30</option>
								<option value="45">45</option>
								<option value="60">60</option>
							</select>
						</div>
						<div class="col-md-6 form-group">
							<label>Estado</label>
							<select class="form-control" id="doctorStatus">
								<option value="activo">Activo</option>
								<option value="inactivo">Inactivo</option>
							</select>
						</div>
						<div class="col-12 form-group">
							<label>Biografía</label>
							<textarea class="form-control" id="doctorBio" rows="2"></textarea>
						</div>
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
