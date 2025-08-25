<body class="hold-transition login-page">
	<div class="login-box">
		<!-- /.login-logo -->
		<div class="card card-outline card-primary">
			<div class="logo-container" style="margin-left: 128px;margin-top: 27px;">
				<img src="<?= base_url('assets/dist/img/logo.png')?>" alt="Logo">
			</div>
			<div class="card-header text-center">
				<a href="../../index2.html">
					<h4 style="font-family: sans-serif;">Sistem Infomasi Pondok Pesantren</h4>
				</a>
			</div>
			<div class="card-body">
				<form action="<?= site_url('login/autentikasi'); ?>" method="post">
					<div class="input-group mb-3">
						<input type="name" class="form-control" placeholder="name" name="name">
						<div class="input-group-append">
							<div class="input-group-text">
								<span class="fas fa-envelope"></span>
							</div>
						</div>
					</div>
					<div class="input-group mb-3">
						<input type="password" aria-describedby="passwordHelpBlock" class="form-control" placeholder="password" name="pass">
						<div class="input-group-append">
							<div class="input-group-text">
								<span class="fas fa-lock"></span>
							</div>
						</div>
					</div>
					<div class="w3-panel w3-blue w3-display-container">
						<?php echo $this->session->flashdata('msg'); ?>
					</div>

					<div class="row">
						<div class="col-8">
							<div class="icheck-primary">
								<input type="checkbox" id="remember">
								<label for="remember">
									Remember Me
								</label>
							</div>
						</div>
						<!-- /.col -->
						<div class="col-4">
							<button type="submit" class="btn btn-primary btn-block">Sign In</button>
						</div>
						<!-- /.col -->
					</div>
				</form>
				<!-- /.social-auth-links -->

				<p class="mb-1">
					<a href="forgot-password.html">I forgot my password</a>
				</p>
				<p class="mb-0">
					<a href="register.html" class="text-center">Register a new membership</a>
				</p>
			</div>
			<!-- /.card-body -->
		</div>
		<!-- /.card -->
	</div>
</body>
<style>
	body {
		display: flex;
		justify-content: center;
		align-items: center;
		height: 100vh;
		margin: 0;
	}

	.logo-container {
		width: 100px;
		/* Sesuaikan ukuran sesuai kebutuhan */
		height: 100px;
		/* Sesuaikan ukuran sesuai kebutuhan */
		overflow: hidden;
		border-radius: 50%;
	}

	.logo-container img {
		width: 100%;
		height: 100%;
		object-fit: cover;
		border-radius: 50%;
	}
</style>
