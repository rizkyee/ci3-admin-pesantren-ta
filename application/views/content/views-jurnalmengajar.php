	<div class="content-wrapper">
		<div class="content-header">
			<div class="container-fluid">
				<div class="row mb-2">
					<div class="col-sm-6">
						<ol class="breadcrumb">
							<li class="breadcrumb-item"><a href="<?= base_url('statistik') ?>">Dashboard</a></li>
							<li class="breadcrumb-item active">Jurnal mengajar</li>
						</ol>
					</div>
				</div>
			</div>
		</div>


		<section class="content">
			<div class="container-fluid">
				<div class="row">
					<div class="col-12">
						<div class="card">
							<div class="card-header">
								<div class="card-title">
									<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal"> <i class="fas fa-plus"></i>
										Tambah Data Jurnal</button>
								</div>
								<div class="card-tools" style="margin-block: 8px;">
									<div class="input-group input-group-sm" style="width: 150px;">
										<input type="text" name="table_search" class="form-control float-right" placeholder="Search">

										<div class="input-group-append">
											<button type="submit" class="btn btn-default">
												<i class="fas fa-search"></i>
											</button>
										</div>
									</div>
								</div>
							</div>
							<!-- Modal tambah jurnal -->
							<form method="post" action="<?= base_url('jurnal_mengajar/fungsiTambahjurnal'); ?>">
								<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
									<div class="modal-dialog modal-lg">
										<div class="modal-content">
											<div class="modal-header">
												<h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Jurnal Mengajar</h1>
												<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
											</div>
											<div class="modal-body" style="padding: 30px;margin-block: -10px;">
												<form>
													<div class="mb-3">
														<label class="col-form-label">Nama</label>
														<?php
														// Mengambil nama pengguna dari sesi
														$namaPengguna = $this->session->userdata('name');
														?>
														    <input type="text" class="form-control" id="nama" name="name" value="<?= $namaPengguna ?>" readonly>
														<!-- <input type="text" class="form-control" name="name" value=""> -->
													</div>
													<div class="mb-3">
														<label class="col-form-label">Tanggal Masuk</label>
														<input type="date" class="form-control" name="tanggal" value="">
													</div>
													<div class="mb-3">
														<label class="col-form-label">Jm/Waktu</label>
														<input type="time" class="form-control" name="waktu" value="">
													</div>
													<div class="mb-3">
														<label class="col-form-label">Pelajaran</label>
														<select class="form-select" name="mata_pelajaran" id="">
															<option value=""> ---- Pilih Pelajaran/Kitab ----</option>
															<option value="Kitab Kholasoh">
																Kitab Kholasoh
															</option>
															<option value="Tahsin Fassohah">
																Tahsin Fassohah
															</option>
														</select>
													</div>
													<div class="mb-3">
														<label class="col-form-label">Materi</label>
														<textarea class="form-control" name="materi"></textarea>
													</div>
													<div class="mb-3">
														<label class="col-form-label">Kelas Diniyah</label>
														<select class="form-select" name="kelas" id="">
															<option value=""> ---- Pilih Kelas Diniyah ----</option>
															<option value="Umum">
																Umum
															</option>
															<option value="Wustho">
																wustho
															</option>
														</select>
													</div>
													<div class="mb-3">
														<label class="col-form-label">Keterangan</label>
														<textarea class="form-control" name="keterangan"></textarea>
													</div>
												</form>
											</div>
											<div class="modal-footer">
												<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
												<input type="hidden" name="id">
												<button type="submit" class="btn btn-success" style="float: right"><i class="fas fa-check-circle"></i>
													Tambah
												</button>
											</div>
										</div>
									</div>
								</div>
							</form>
							<!-- End modal tambah jurnal -->
							<form method="post" action="<?= base_url('jurnal_mengajar/deleteSelected'); ?>">
								<div class="card-body">
									<div class="card-body table-responsive p-0">
										<table class="table table-hover text-nowrap">
											<button type="button" class="btn btn-block btn-danger btn-sm delete-btn" data-toggle="modal" data-target="#confirmDeleteModal" style="width: 73px;">
												<i class="fas fa-trash"></i> Delete
											</button>
											<thead>
												<tr>
													<th><input type="checkbox" id="check-all"></th> <!-- Checkbox pilih semua -->
													<th>NO.</th>
													<th>NAMA USTADZ</th>
													<th>TANGGAL MASUK</th>
													<th>JM/WAKTU</th>
													<th>MATA PELAJARAN</th>
													<th>KELAS</th>
													<th>AKSI</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$no = 1;
												foreach ($table_jurnal as $j) {
												?>
													<tr>
														<td><input type="checkbox" class="data-checkbox" name="selected_ids[]" value="<?= $j['id']; ?>"></td>
														</td>
														<td><?= $no++; ?></td>
														<td><?= $j['name']; ?></td>
														<td><?= $j['tanggal']; ?></td>
														<td><?= $j['waktu']; ?></td>
														<td><?= $j['mata_pelajaran']; ?></td>
														<td><?= $j['kelas']; ?></td>
														<td>

															<div class="btn-group">
																<a href="<?= base_url('data_pendidik/edit_pendidik/' . $j['id']) ?>">
																	<button type="button" class="btn btn-block btn-success" style="width: 37px">
																		<i class="fas fa-edit"></i>
																	</button>
																</a>
															</div>
														</td>
													</tr>
												<?php
												}
												?>
											</tbody>
										</table>
									</div>
									<nav aria-label="...">
										<ul class="pagination" style="float: inline-end;margin-block: 13px;">
											<li class="page-item disabled">
												<span class="page-link">Previous</span>
											</li>
											<li class="page-item active" aria-current="page">
												<span class="page-link">1</span>
											</li>
											<li class="page-item">
												<a class="page-link" href="#">Next</a>
											</li>
										</ul>
									</nav>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</section>
	</div>
	<script>
		document.getElementById('check-all').addEventListener('change', function() {
			var checkboxes = document.getElementsByClassName('data-checkbox');
			for (var i = 0; i < checkboxes.length; i++) {
				checkboxes[i].checked = this.checked;
			}
		});

		// ... your existing script ...

		// After form submission for deletion, show the success modal
		function showSuccessModal() {
			$('#successModal').modal('show');
		}
	</script>