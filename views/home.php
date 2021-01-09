<!-- Hero (contenido editable desde el gestor del inicio) -->
<section class="hero text-white text-center">
	<div class="container py-5">
		<h1 class="display-4 fw-bold"><?php echo $inicio['titulo'] ?></h1>
		<p class="lead"><?php echo $inicio['subtitulo'] ?></p>
		<a href="#medicos" class="btn btn-light btn-lg mt-2">
			<i class="bi bi-calendar-plus"></i> Agendar cita
		</a>
	</div>
</section>

<div class="container">

	<!-- Descripción de la clínica -->
	<?php if($inicio['descripcion'] != ''): ?>
		<section class="py-5 text-center">
			<div class="row justify-content-center">
				<div class="col-lg-8">
					<p class="lead text-muted"><?php echo $inicio['descripcion'] ?></p>
				</div>
			</div>
		</section>
	<?php endif ?>

	<!-- Consultorios -->
	<section id="consultorios" class="py-5">
		<h2 class="text-center mb-4">Consultorios</h2>
		<div class="row g-4" id="consultoriosGrid"></div>
	</section>

	<!-- Médicos -->
	<section id="medicos" class="py-5">
		<h2 class="text-center mb-4">Nuestros médicos</h2>

		<div class="card shadow-sm mb-4">
			<div class="card-body">
				<div class="row g-2">
					<div class="col-md-4">
						<select class="form-select" id="filterConsultorio">
							<option value="">Todos los consultorios</option>
						</select>
					</div>
					<div class="col-md-4 ms-auto">
						<div class="input-group">
							<span class="input-group-text"><i class="bi bi-search"></i></span>
							<input type="text" class="form-control" id="doctorSearch" placeholder="Buscar médico...">
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="row g-4" id="doctorsGrid"></div>
	</section>

</div>
