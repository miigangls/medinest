<div class="card">
	<div class="card-header">
		<div class="row w-100">
			<div class="col-md-3">
				<select class="form-control form-control-sm" id="filterStatus">
					<option value="">Todos los estados</option>
					<option value="pendiente">Pendiente</option>
					<option value="confirmada">Confirmada</option>
					<option value="completada">Completada</option>
					<option value="cancelada">Cancelada</option>
				</select>
			</div>
			<div class="col-md-3">
				<input type="date" class="form-control form-control-sm" id="filterDate">
			</div>
			<div class="col-md-4 ml-auto">
				<div class="input-group input-group-sm">
					<input type="text" class="form-control" id="appointmentSearch" placeholder="Buscar por código, paciente o médico...">
					<div class="input-group-append">
						<span class="input-group-text"><i class="fas fa-search"></i></span>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="card-body table-responsive p-0">
		<table class="table table-hover mb-0">
			<thead>
				<tr>
					<th>Código</th>
					<th>Paciente</th>
					<th>Médico</th>
					<th>Fecha y hora</th>
					<th>Estado</th>
					<th class="text-right">Acciones</th>
				</tr>
			</thead>
			<tbody id="appointmentsTable"></tbody>
		</table>
	</div>
</div>
