<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-dark" style="background-color: #007bff; border-color: white">
	<!-- Left navbar links -->
	<ul class="navbar-nav">
		<li class="nav-item">
			<a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
		</li>
		<li class="nav-item d-none d-sm-inline-block">
			<a href="<?= base_url('statistik') ?>" class="nav-link">Home</a>
		</li>
	</ul>

	<!-- Right navbar links -->
	<ul class="navbar-nav ml-auto">
		<li class="nav-item">
			<a class="nav-link" data-widget="fullscreen" href="#" role="button">
				<i class="fas fa-expand-arrows-alt"></i>
			</a>
		</li>
		<li class="nav-item" style="margin-right: 17px;">
			<div class="dropdown">
				<!-- <button data-bs-toggle="dropdown" aria-expanded="false"> -->
				<div class="user-panel" data-bs-toggle="dropdown" aria-expanded="false" style="overflow: hidden;">
					<!-- <div class="user-panel mt-2 pb-2 mb-2 d-flex" style="height: 46px;"> -->
						<div class="image" style="display: flex;">
							<?php
							$userProfile = $this->session->userdata('user_profile');
							$imageType = 'image/png'; // Sesuaikan tipe gambar sesuai dengan kolom di database Anda
							$src = base_url('assets/dist/img/' . $userProfile);
							?>
							<img src="<?= $src ?>" class="img-circle elevation-2" alt="User Image" style="    width: 42px;height: 37px;">
						</div>
					<!-- </div> -->

				</div>
				<!-- </button> -->
				<ul class="dropdown-menu" style=" margin-left: -83px;height: 94px;margin-block: 10px;">
					<li><a class="dropdown-item" href="<?php echo site_url('login/logout'); ?>" style="font-family: sans-serif;font-weight: bold;color: #dc3545;"><i class="fas fa-lock-open" style="margin-left: 6px;color: #dc3545;"></i> Keluar</a></li>
				</ul>
			</div>
		</li>
	</ul>
</nav>
<!-- /.navbar -->