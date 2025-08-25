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
					<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;color: #007bff; float: none; text-align: center;">
						Jadwal Diniyah
					</h3>
				</div>
				<div class="card-body text-center">
					<div class="row">
						<div class="col-6">
							<div style="overflow-x: auto;">
								<table style="width: 100%;max-width: 100%;margin-top: 20px;border-collapse: collapse;overflow-x: auto;display: block;">
									<thead>
										<tr>
											<th rowspan="2" style="background-color: #4CAF50;color: white;border: 1px solid #ddd;padding: 10px;text-align: center;">Waktu</th>
											<th colspan="7" style="background-color: #c2c084;color: white;border: 1px solid #ddd;padding: 10px;text-align: center;">Hari</th>
											<th rowspan="2" style="background-color: #dc3545;color: white;border: 1px solid #ddd;padding: 10px;text-align: center;">Aksi</th>
										</tr>
										<tr>
											<th style="background-color: #3399ff; color: white; border: 1px solid #ddd; padding: 10px; text-align: center;">Senin</th>
											<th style="background-color: #3399ff; color: white; border: 1px solid #ddd; padding: 10px; text-align: center;">Selasa</th>
											<th style="background-color: #3399ff; color: white; border: 1px solid #ddd; padding: 10px; text-align: center;">Rabu</th>
											<th style="background-color: #3399ff; color: white; border: 1px solid #ddd; padding: 10px; text-align: center;">Kamis</th>
											<th style="background-color: #3399ff; color: white; border: 1px solid #ddd; padding: 10px; text-align: center;">Jumat</th>
											<th style="background-color: #3399ff; color: white; border: 1px solid #ddd; padding: 10px; text-align: center;">Sabtu</th>
											<th style="background-color: #3399ff; color: white; border: 1px solid #ddd; padding: 10px; text-align: center;">Minggu</th>
										</tr>

									</thead>

									<tbody>
										<tr>
											<td style="border: 1px solid #ddd;padding: 10px;text-align: center;">08:00 - 10:00</td>
											<td style="border: 1px solid #ddd;padding: 10px;text-align: center;">08:00 - 10:00</td>
											<td style="border: 1px solid #ddd;padding: 10px;text-align: center;">Matematika</td>
											<td style="border: 1px solid #ddd;padding: 10px;text-align: center;">A1</td>
											<td style="border: 1px solid #ddd;padding: 10px;text-align: center;">Mr. Smith</td>
											<td style="border: 1px solid #ddd;padding: 10px;text-align: center;">Mr. Smith</td>
											<td style="border: 1px solid #ddd;padding: 10px;text-align: center;">Mr. Smith</td>
											<td style="border: 1px solid #ddd;padding: 10px;text-align: center;">Mr. Smith</td>
											<td style="border: 1px solid #ddd;padding: 10px;text-align: center;"><button type="button" class="btn btn-primary">Edit</button></td> <!-- Tombol Edit -->
										</tr>
										<!-- ... (Baris berikutnya) ... -->
									</tbody>
								</table>
							</div>
						</div>
						<div class="col-6">
							<div style="overflow-x: auto;">
								<table style="width: 100%;max-width: 100%;margin-top: 20px;border-collapse: collapse;overflow-x: auto;display: block;">
									<thead>
										<tr>
											<th style=" border: 1px solid #ddd; padding: 10px; text-align: center;">.No</th>
											<th style=" border: 1px solid #ddd; padding: 10px; text-align: center;">Kode Jadwal</th>
											<th style=" border: 1px solid #ddd; padding: 10px; text-align: center;">Nama Guru</th>
											<th style=" border: 1px solid #ddd; padding: 10px; text-align: center;">Kode Guru</th>
											<th style=" border: 1px solid #ddd; padding: 10px; text-align: center;">Mapel</th>
											<th style=" border: 1px solid #ddd; padding: 10px; text-align: center;">Jenis Kitab</th>
											<!-- <th style=" border: 1px solid #ddd; padding: 10px; text-align: center;">Aksi</th> -->
										</tr>
									</thead>

									<tbody>
										<tr>
											<td style="border: 1px solid #ddd;padding: 10px;text-align: center;">1</td>
											<td style="border: 1px solid #ddd;padding: 10px;text-align: center;">B-1</td>
											<td style="border: 1px solid #ddd;padding: 10px;text-align: center;">bapak</td>
											<td style="border: 1px solid #ddd;padding: 10px;text-align: center;">c-1</td>
											<td style="border: 1px solid #ddd;padding: 10px;text-align: center;">Taisirul</td>
											<td style="border: 1px solid #ddd;padding: 10px;text-align: center;">Ahlak</td>
											<!-- <td style="border: 1px solid #ddd;padding: 10px;text-align: center;"><button type="button" class="btn btn-primary">Edit</button></td> Tombol Edit -->
										</tr>
										<!-- ... (Baris berikutnya) ... -->
									</tbody>
								</table>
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