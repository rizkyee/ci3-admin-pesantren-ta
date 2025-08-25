<?php
?>
<div class="content-wrapper">
	<!--Navbar content-->
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-sm-6">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="<?= base_url('statistik') ?>">Dashboard</a></li>
						<li class="breadcrumb-item active">Data Santri</li>
					</ol>
				</div>
			</div>
		</div>
	</div>

	<section class="content">
		<div class="container-fluid">
			<!-- Info boxes -->
			<div class="row">
				<div class="col-lg-3 col-6">
					<!-- small card -->
					<div class="small-box bg-info">
						<div class="inner">
							<h3>2024</h3>
							<input class="form-check-input" type="radio" name="radio1" checked style="    margin-left: 35px;background-color: #28a745;">
							<p>Aktif</p>
						</div>
						<div class="icon">
						</div>
						<a href="#" class="small-box-footer">
							<div class="btn-group" role="group" aria-label="Basic example" style="width: 100%; margin-bottom: -3px;">
								<button type="button" class="btn btn-info btn-sm">
									<i class="fas fa-eye"></i> Detail
								</button>
								<button type="button" class="btn btn-info btn-sm">
									<i class="fas fa-edit"></i> Edit
								</button>
								<button type="button" class="btn btn-info btn-sm">
									<i class="fas fa-trash"></i> Delete
								</button>
							</div>
						</a>
					</div>
				</div>
				<div class="col-lg-3 col-6">
					<div class="small-box bg-info">
						<div class="overlay dark">
							<i class="fas fa-3x fa-sync-alt"></i>
						</div>
						<div class="inner">
							<h3>2025</h3>
							<p>Proses...Loading</p>
						</div>
						<div class="icon">
						</div>
						<div class="btn-group" role="group" aria-label="Basic example" style="width: 100%;">
							<button type="button" class="btn btn-info btn-sm">
								<i class="fas fa-eye"></i> Detail
							</button>
							<button type="button" class="btn btn-info btn-sm">
								<i class="fas fa-edit"></i> Edit
							</button>
							<button type="button" class="btn btn-info btn-sm">
								<i class="fas fa-trash"></i> Delete
							</button>
						</div>
					</div>
				</div>
				
				<!-- Tambah data/tambah akademik -->
				<div class="col-lg-3 col-6">
					<div class="small-box bg-white">
						<div class="inner">
							<h3><sup style="font-size: 20px">+</sup></h3>
							<p>Tambah Tahun Akademik</p>
						</div>
						<div class="icon">
							<i class="fas fa-plus"></i> <!-- Menggunakan ikon tambah dari Font Awesome -->
						</div>
						<a href="#" class="small-box-footer" data-bs-toggle="modal" data-bs-target="#exampleModal">
							Tambah <i class="fas fa-arrow-circle-right"></i>
						</a>
					</div>
				</div>
				<!-- End Tambah data/tambah akademik -->

			</div>
			<!-- Form Modal Tambah -->
			<form method="post" action="">
				<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
					<div class="modal-dialog modal-lg">
						<div class="modal-content">
							<div class="modal-header">
								<h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Data Akademik</h1>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
							</div>
							<div class="modal-body">
								<form>
									<div class="form-group">
										<label>Tahun Akademik</label>
										<div class="input-group mb-3">
											<div class="input-group-prepend">
												<span class="input-group-text"> <i class="nav-icon fas fa-calendar-alt"></i>
												</span>
											</div>
											<input type="number" class="form-control" placeholder="Tahun Akademik">
										</div>
										<small id="nikHelp" class="form-text text-muted">Isi tahun akademik berupa tahun sekarang contoh(2024) .</small>
									</div>
									<div class="form-group">
										<label> Status</label>
										<div class="custom-control custom-switch custom-switch-on-success">
											<input type="checkbox" class="custom-control-input" id="customSwitch3">
											<label class="custom-control-label" for="customSwitch3" style="color: #6c757d;"> Aktif.</label>
										</div>
										<div class="custom-control custom-switch custom-switch-on-danger">
											<input type="checkbox" class="custom-control-input" id="customSwitch2">
											<label class="custom-control-label" for="customSwitch2" style="color: #6c757d;"> Tidak Aktif.</label>
										</div>
										<div class="custom-control custom-switch">
											<input type="checkbox" class="custom-control-input" id="customSwitch1">
											<label class="custom-control-label" for="customSwitch1" style="color: #6c757d;"> Sedang peroses... </label>
										</div>
									</div>
									<div class="form-group">
										<label>Apload File</label>
										<div class="custom-file">
											<input type="file" class="custom-file-input" id="customFile">
											<label class="custom-file-label" for="customFile">Choose file</label>
										</div>
										<small id="nikHelp" class="form-text text-muted">Isi file berupa SQL .</small>
									</div>
								</form>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
								<input type="hidden" name="id">
								<button type="submit" class="btn btn-success"  style="float: right"><i class="fas fa-check-circle"></i>
									Tambah
								</button>
							</div>
						</div>
					</div>
				</div>
			</form>
			<!-- End Form Modal Tambah -->
		</div>
	</section>
</div>

<script>
</script>
