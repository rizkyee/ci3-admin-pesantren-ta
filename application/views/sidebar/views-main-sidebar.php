<!--Main Sidebar Container-->

<aside class="main-sidebar sidebar-dark-primary elevation-4">
	<!-- Brand Logo -->
	<a href="index3.html" class="brand-link" style="background-color: #007bff">
		<img src="<?= base_url('assets/'); ?>dist/img/logoadmin.jpeg" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
		<span class="brand-text font-weight-light">Admin-ponpes</span>
	</a>
	<!-- Sidebar -->
	<div class="sidebar" style="background-color: #252728">
		<div class="user-panel mt-3 pb-3 mb-3 d-flex" style="height: 46px;">
			<div class="image" style="display: flex;">
				<?php
				$userProfile = $this->session->userdata('user_profile');
				$imageType = 'image/png'; // Sesuaikan tipe gambar sesuai dengan kolom di database Anda
				$src = base_url('assets/dist/img/' . $userProfile);
				?>
				<img src="<?= $src ?>" class="img-circle elevation-2" alt="User Image">
			</div>

			<div class="info">
				<a href="#" class="d-block" style="font-size: 16px"><?= $this->session->userdata('name'); ?>
					<?php
					$statusIcon = ($this->session->userdata('user_status') == 'Aktif') ? 'fa-check-circle text-success' : 'fa-times-circle text-danger';
					?>
					<span><i class="fas <?= $statusIcon; ?>"></i></span>
				</a>
			</div>
		</div>
		<!-- SidebarSearch Form -->
		<div class="form-inline">
			<div class="input-group" data-widget="sidebar-search">
				<input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
				<div class="input-group-append">
					<button class="btn btn-sidebar">
						<i class="fas fa-search fa-fw"></i>
					</button>
				</div>
			</div>
		</div>

		<!-- Sidebar Menu -->
		<nav class="mt-2">
			<ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
				<?php if ($this->session->userdata('access') == 'Administrator') : ?>
					<?php $this->load->view('sidebar/sidebar-admin'); ?>
				<?php elseif ($this->session->userdata('access') == 'Guru') : ?>
					<?php $this->load->view('sidebar/sidebar-guru'); ?>
				<?php endif; ?>
			</ul>
		</nav>
	</div>
	<!-- /.sidebar -->
</aside>