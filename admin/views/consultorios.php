<div class="card">
	<div class="card-header">
		<div class="row w-100">
			<div class="col text-right">
				<button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#consultorioModal" id="btnNewConsultorio">
					<i class="fas fa-plus"></i> Nuevo consultorio
				</button>
			</div>
		</div>
	</div>
	<div class="card-body table-responsive p-0">
		<table class="table table-hover mb-0">
			<thead>
				<tr>
					<th>Nombre</th>
					<th>Descripción</th>
					<th class="text-right">Acciones</th>
				</tr>
			</thead>
			<tbody id="consultoriosTable"></tbody>
		</table>
	</div>
</div>

<!-- Modal consultorio -->
<div class="modal fade" id="consultorioModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<form id="consultorioForm">
				<div class="modal-header">
					<h5 class="modal-title" id="consultorioModalTitle">Nuevo consultorio</h5>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>
				<div class="modal-body">
					<input type="hidden" id="consultorioId">
					<div class="form-group">
						<label>Nombre *</label>
						<input type="text" class="form-control" id="consultorioName" required>
					</div>
					<div class="form-group">
						<label>Descripción</label>
						<textarea class="form-control" id="consultorioDescription" rows="2"></textarea>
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
