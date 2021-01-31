<div class="card">
	<div class="card-header">
		<h3 class="card-title">Contenido de la página de inicio</h3>
	</div>
	<form id="inicioForm">
		<div class="card-body">
			<div class="row">
				<div class="col-md-6 form-group">
					<label>Título principal *</label>
					<input type="text" class="form-control" id="inicioTitulo" required>
				</div>
				<div class="col-md-6 form-group">
					<label>Subtítulo</label>
					<input type="text" class="form-control" id="inicioSubtitulo">
				</div>
				<div class="col-12 form-group">
					<label>Descripción de la clínica</label>
					<textarea class="form-control" id="inicioDescripcion" rows="3"></textarea>
				</div>
				<div class="col-md-4 form-group">
					<label>Teléfono</label>
					<input type="text" class="form-control" id="inicioTelefono">
				</div>
				<div class="col-md-4 form-group">
					<label>Correo de contacto</label>
					<input type="email" class="form-control" id="inicioEmail">
				</div>
				<div class="col-md-4 form-group">
					<label>Horario de atención</label>
					<input type="text" class="form-control" id="inicioHorario" placeholder="Lun - Vie: 7:00 am - 6:00 pm">
				</div>
				<div class="col-12 form-group">
					<label>Dirección</label>
					<input type="text" class="form-control" id="inicioDireccion">
				</div>
			</div>
		</div>
		<div class="card-footer text-right">
			<button type="submit" class="btn btn-primary">
				<i class="fas fa-save"></i> Guardar cambios
			</button>
		</div>
	</form>
</div>
