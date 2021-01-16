<div class="container py-4">
	<div class="row g-4">
		<div class="col-lg-5">
			<div class="card shadow-sm">
				<div class="card-body text-center py-5 doctor-photo">
					<i class="bi bi-person-badge display-1"></i>
				</div>
				<div class="card-body">
					<h2 class="h4" id="doctorName"></h2>
					<div class="mb-2" id="doctorSpecialty"></div>
					<p class="text-muted" id="doctorBio"></p>
					<div class="text-muted small">
						<i class="bi bi-clock"></i> Horario: <span id="doctorSchedule"></span>
					</div>
				</div>
			</div>
		</div>

		<div class="col-lg-7">
			<div class="card shadow-sm">
				<div class="card-header bg-white fw-bold">Agendar cita</div>
				<div class="card-body">
					<form id="appointmentForm">
						<div class="mb-3">
							<label class="form-label">Fecha de la cita *</label>
							<input type="date" class="form-control" id="appointmentDate" required>
						</div>

						<div class="mb-3 d-none" id="slotsWrapper">
							<label class="form-label">Horarios disponibles</label>
							<div class="d-flex flex-wrap gap-2" id="slotsGrid"></div>
						</div>

						<div id="patientFields" class="d-none">
							<hr>
							<div class="row g-3">
								<div class="col-md-6">
									<label class="form-label">Nombre completo *</label>
									<input type="text" class="form-control" id="patientName">
								</div>
								<div class="col-md-6">
									<label class="form-label">Correo electrónico *</label>
									<input type="email" class="form-control" id="patientEmail">
								</div>
								<div class="col-md-6">
									<label class="form-label">Teléfono</label>
									<input type="text" class="form-control" id="patientPhone">
								</div>
								<div class="col-md-6">
									<label class="form-label">Documento</label>
									<input type="text" class="form-control" id="patientDocument">
								</div>
								<div class="col-md-6">
									<label class="form-label">Fecha de nacimiento</label>
									<input type="date" class="form-control" id="patientBirthDate">
								</div>
								<div class="col-md-6">
									<label class="form-label">Motivo de la consulta</label>
									<input type="text" class="form-control" id="appointmentReason" placeholder="Ej: control general">
								</div>
							</div>

							<div class="d-flex justify-content-between align-items-center mt-4 p-3 bg-light rounded">
								<div>
									<div class="small text-muted">Cita seleccionada</div>
									<div class="fw-bold" id="selectedSlotLabel"></div>
								</div>
								<button type="submit" class="btn btn-primary btn-lg" id="btnBook">
									<i class="bi bi-calendar-check"></i> Confirmar cita
								</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
