<div class="row">
	<div class="col-lg-3 col-6">
		<div class="small-box bg-info">
			<div class="inner">
				<h3 id="statAppointments">—</h3>
				<p>Citas totales</p>
			</div>
			<div class="icon"><i class="fas fa-calendar-check"></i></div>
		</div>
	</div>
	<div class="col-lg-3 col-6">
		<div class="small-box bg-success">
			<div class="inner">
				<h3 id="statToday">—</h3>
				<p>Citas de hoy</p>
			</div>
			<div class="icon"><i class="fas fa-calendar-day"></i></div>
		</div>
	</div>
	<div class="col-lg-3 col-6">
		<div class="small-box bg-warning">
			<div class="inner">
				<h3 id="statDoctors">—</h3>
				<p>Médicos</p>
			</div>
			<div class="icon"><i class="fas fa-user-md"></i></div>
		</div>
	</div>
	<div class="col-lg-3 col-6">
		<div class="small-box bg-danger">
			<div class="inner">
				<h3 id="statPatients">—</h3>
				<p>Pacientes</p>
			</div>
			<div class="icon"><i class="fas fa-users"></i></div>
		</div>
	</div>
</div>

<div class="row">
	<div class="col-lg-7">
		<div class="card">
			<div class="card-header">
				<h3 class="card-title">Citas por mes</h3>
			</div>
			<div class="card-body">
				<canvas id="monthChart" height="180"></canvas>
			</div>
		</div>
	</div>
	<div class="col-lg-5">
		<div class="card">
			<div class="card-header">
				<h3 class="card-title">Citas recientes</h3>
			</div>
			<div class="card-body p-0">
				<table class="table table-striped mb-0">
					<thead>
						<tr>
							<th>Código</th>
							<th>Paciente</th>
							<th>Médico</th>
							<th>Estado</th>
						</tr>
					</thead>
					<tbody id="recentAppointments"></tbody>
				</table>
			</div>
		</div>
	</div>
</div>
