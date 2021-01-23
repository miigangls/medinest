<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo $title ?> | <?php echo APP_NAME ?></title>

	<!-- Font Awesome -->
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
	<!-- AdminLTE 3.2 -->
	<link href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/css/adminlte.min.css" rel="stylesheet">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

	<!-- Navbar -->
	<nav class="main-header navbar navbar-expand navbar-white navbar-light">
		<ul class="navbar-nav">
			<li class="nav-item">
				<a class="nav-link" data-lte-toggle="sidebar" data-widget="pushmenu" href="#" role="button">
					<i class="fas fa-bars"></i>
				</a>
			</li>
			<li class="nav-item d-none d-sm-inline-block">
				<a href="../index.php" class="nav-link" target="_blank">Ver sitio público</a>
			</li>
		</ul>
		<ul class="navbar-nav ml-auto">
			<li class="nav-item">
				<span class="nav-link">
					<i class="fas fa-user-circle"></i> <?php echo $_SESSION['user_name'] ?>
					<span class="badge badge-info ml-1"><?php echo $userRole ?></span>
				</span>
			</li>
			<li class="nav-item">
				<a href="index.php?page=logout" class="nav-link text-danger">
					<i class="fas fa-sign-out-alt"></i> Salir
				</a>
			</li>
		</ul>
	</nav>

	<!-- Sidebar -->
	<aside class="main-sidebar sidebar-dark-primary elevation-4">
		<a href="index.php" class="brand-link">
			<i class="fas fa-hospital brand-image ml-3 mr-2"></i>
			<span class="brand-text font-weight-bold">MediNest</span>
		</a>
		<div class="sidebar">
			<nav class="mt-2">
				<ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

					<li class="nav-item">
						<a href="index.php" class="nav-link <?php echo $page == 'dashboard' ? 'active' : '' ?>">
							<i class="nav-icon fas fa-tachometer-alt"></i>
							<p>Dashboard</p>
						</a>
					</li>
					<li class="nav-item">
						<a href="index.php?page=appointments" class="nav-link <?php echo $page == 'appointments' ? 'active' : '' ?>">
							<i class="nav-icon fas fa-calendar-check"></i>
							<p>Citas</p>
						</a>
					</li>

					<?php if(in_array($userRole, array('administrador', 'secretaria'))): ?>
						<li class="nav-item">
							<a href="index.php?page=consultorios" class="nav-link <?php echo $page == 'consultorios' ? 'active' : '' ?>">
								<i class="nav-icon fas fa-building"></i>
								<p>Consultorios</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="index.php?page=doctors" class="nav-link <?php echo $page == 'doctors' ? 'active' : '' ?>">
								<i class="nav-icon fas fa-user-md"></i>
								<p>Doctores</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="index.php?page=patients" class="nav-link <?php echo $page == 'patients' ? 'active' : '' ?>">
								<i class="nav-icon fas fa-users"></i>
								<p>Pacientes</p>
							</a>
						</li>
					<?php endif ?>

					<?php if($userRole === 'administrador'): ?>
						<li class="nav-header">USUARIOS</li>
						<li class="nav-item">
							<a href="index.php?page=secretarias" class="nav-link <?php echo $page == 'secretarias' ? 'active' : '' ?>">
								<i class="nav-icon fas fa-female"></i>
								<p>Secretarias</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="index.php?page=administradores" class="nav-link <?php echo $page == 'administradores' ? 'active' : '' ?>">
								<i class="nav-icon fas fa-user-shield"></i>
								<p>Administradores</p>
							</a>
						</li>
						<li class="nav-header">CONFIGURACIÓN</li>
						<li class="nav-item">
							<a href="index.php?page=inicio" class="nav-link <?php echo $page == 'inicio' ? 'active' : '' ?>">
								<i class="nav-icon fas fa-home"></i>
								<p>Gestor del Inicio</p>
							</a>
						</li>
					<?php endif ?>

				</ul>
			</nav>
		</div>
	</aside>

	<!-- Content -->
	<div class="content-wrapper">
		<section class="content-header">
			<div class="container-fluid">
				<h1><?php echo $title ?></h1>
			</div>
		</section>
		<section class="content">
			<div class="container-fluid">
