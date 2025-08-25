<?php
?>
<div class="content-wrapper">
	<!--Navbar content-->
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-sm-6">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="<?= base_url('statistik') ?>">Akademik</a></li>
						<li class="breadcrumb-item active">Katalog kitab</li>
					</ol>
				</div>
			</div>
		</div>
	</div>

	<section class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<div class="card card-primary card-outline">
						<div class="card-header">
							<div class="card-tools">
								<button type="button" class="btn btn-tool" data-card-widget="collapse">
									<i class="fas fa-minus"></i>
								</button>
								<button type="button" class="btn btn-tool" data-card-widget="remove">
									<i class="fas fa-times"></i>
								</button>
							</div>
							<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;color: #007bff; float: none; text-align: center; font-size: 19px;">
								Rekapitulasi Mengajar
							</h3>
						</div>
						<div class="card-body">
							<div class="row">
								<div class="col-sm-6">
									<div class="form-grup" style="text-align: center;">
										<label style="color: #007bff;font-family: sans-serif;">Rekap Berdasarkan Nama</label>
										<div class="input-group">
											<select class="custom-select">
												<option disabled selected>-- Pilih Nama Ustadz --</option>
												<option>
													Laki Laki
												</option>
												<option>
													Perempuan
												</option>
											</select>
										</div>
									</div>
								</div>
								<div class="col-sm-6">
									<div class="form-grup" style="text-align: center;">
										<label style="color: #007bff;font-family: sans-serif;">Rekap Berdasarkan Pelajaran</label>
										<div class="input-group">
											<select class="custom-select">
												<option disabled selected>-- Pilih Matapelajaran --</option>
												<option>
													Laki Laki
												</option>
												<option>
													Perempuan
												</option>
											</select>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="card-footer" style="padding: 25px;">
							<div class="row">
								<button type="button" class="btn btn-success" data-toggle="modal" data-target="#rekapModal"> <i class="fas fa-table"></i> REKAP DATA</button>
							</div>
						</div>
					</div>
					<div class="modal fade" id="rekapModal" tabindex="-1" role="dialog" aria-labelledby="rekapModalLabel" aria-hidden="true">
						<div class="modal-dialog modal-lg" role="document">
							<div class="modal-content">
								<div class="modal-header">
									<h5 class="modal-title" id="rekapModalLabel">Rekap Data</h5>
									<button type="button" class="close" data-dismiss="modal" aria-label="Close">
										<span aria-hidden="true">&times;</span>
									</button>
								</div>
								<div class="card-body table-responsive p-0">
									<table class="table table-hover text-nowrap">
										<thead>
											<tr>
												<th>NAMA USER GURU</th>
												<th>JUMLAH HADIR</th>
											</tr>
										</thead>
										<tbody>
											<?php foreach ($rekap as $row) : ?>
												<tr>
													<td><?= $row->name; ?></td>
													<td><?= $row->jumlah_hadir; ?></td>
												</tr>
											<?php endforeach; ?>
										</tbody>
									</table>
								</div>
								<div class="modal-footer">
									<button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
								</div>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-header" style="text-align: center;">
									<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;color: #007bff; float: none; text-align: center; font-size: 19px;">
										Data Jurnal Mengajar
									</h3>
								</div>
								<!-- /.card-header -->
								<div class="card-body table-responsive p-0">
									<table class="table table-hover text-nowrap">
										<thead>
											<tr>
												<th>NO.</th>
												<th>NAMA USTADZ</th>
												<th>TANGGAL MASUK</th>
												<th>JM/WAKTU</th>
												<th>MATA PELAJARAN</th>
												<th>KELAS</th>
											</tr>
										</thead>
										<tbody>
											<?php
											$no = 1;
											foreach ($table_jurnal as $j) {
											?>
												<tr>
													</td>
													<td><?= $no++; ?></td>
													<td><?= $j['name']; ?></td>
													<td><?= $j['tanggal']; ?></td>
													<td><?= $j['waktu']; ?></td>
													<td><?= $j['mata_pelajaran']; ?></td>
													<td><?= $j['kelas']; ?></td>
												</tr>
											<?php
											}
											?>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<a id="back-to-top" href="<?= base_url('katalog_kitab') ?>" class="btn btn-primary back-to-top" role="button" aria-label="Scroll to top">
		<i class="fas fa-chevron-up"></i>
	</a>
</div>

<script>
</script>