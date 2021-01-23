			</div>
		</section>
	</div>

	<footer class="main-footer text-center">
		<strong><?php echo APP_NAME ?></strong> — Sistema de citas médicas online
	</footer>

</div>

<!-- jQuery + Bootstrap 4 + AdminLTE 3.2 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/js/adminlte.min.js"></script>
<!-- Chart.js 4 -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

<script src="../assets/js/app.js"></script>
<?php if($pageJs != ''): ?>
	<script src="assets/js/<?php echo $pageJs ?>"></script>
<?php endif ?>

</body>
</html>
