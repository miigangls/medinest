<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Ingresar | <?php echo APP_NAME ?></title>

	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark d-flex align-items-center" style="min-height: 100vh">

<div class="container">
	<div class="row justify-content-center">
		<div class="col-md-4">
			<div class="card shadow">
				<div class="card-body p-4">
					<h1 class="h4 text-center mb-4"><?php echo APP_NAME ?></h1>

					<?php if($error != ''): ?>
						<div class="alert alert-danger"><?php echo $error ?></div>
					<?php endif ?>

					<form method="POST" action="index.php?page=login">
						<div class="mb-3">
							<label class="form-label">Correo electrónico</label>
							<input type="email" class="form-control" name="email" required autofocus>
						</div>
						<div class="mb-3">
							<label class="form-label">Contraseña</label>
							<input type="password" class="form-control" name="password" required>
						</div>
						<button type="submit" class="btn btn-primary w-100">Ingresar</button>
					</form>
				</div>
			</div>
			<p class="text-center text-muted small mt-3">Panel de administración de citas</p>
		</div>
	</div>
</div>

</body>
</html>
