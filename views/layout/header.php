<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo $title ?> | <?php echo APP_NAME ?></title>

	<!-- Bootstrap 5.3 -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
	<link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
	<div class="container">
		<a class="navbar-brand" href="index.php">
			<i class="bi bi-hospital"></i> <?php echo APP_NAME ?>
		</a>
		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
			<span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse" id="mainNav">
			<ul class="navbar-nav ms-auto">
				<li class="nav-item">
					<a class="nav-link" href="index.php">Inicio</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="index.php#consultorios">Consultorios</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="index.php#medicos">Médicos</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="index.php?page=cita">Consultar cita</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="admin/" target="_blank">
						<i class="bi bi-lock"></i> Admin
					</a>
				</li>
			</ul>
		</div>
	</div>
</nav>

<main>
