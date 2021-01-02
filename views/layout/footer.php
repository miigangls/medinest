</main>

<footer class="py-4 mt-5">
	<div class="container">
		<div class="row small text-center text-md-start">
			<div class="col-md-4 mb-2">
				<i class="bi bi-hospital"></i> <strong><?php echo APP_NAME ?></strong>
				<div class="text-muted">Sistema de Citas Médicas Online</div>
			</div>
			<div class="col-md-4 mb-2">
				<i class="bi bi-geo-alt"></i> <?php echo $inicio['direccion'] ?><br>
				<i class="bi bi-clock"></i> <?php echo $inicio['horario'] ?>
			</div>
			<div class="col-md-4 mb-2">
				<i class="bi bi-telephone"></i> <?php echo $inicio['telefono'] ?><br>
				<i class="bi bi-envelope"></i> <?php echo $inicio['email'] ?>
			</div>
		</div>
	</div>
</footer>

<!-- Bootstrap 5.3 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/app.js"></script>
<?php if($pageJs != ''): ?>
	<script src="assets/js/<?php echo $pageJs ?>"></script>
<?php endif ?>

</body>
</html>
