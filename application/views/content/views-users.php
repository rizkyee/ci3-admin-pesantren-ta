<?php
?>
<div class="content-wrapper">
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
	<!-- data Table user / login -->
	<section class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<div class="card card-primary card-outline">
						<div class="card-header">
							<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal"> <i class="fas fa-plus"></i> Tambah Pengguna</button>
						</div>

						<div class="card-body">
							<form method="post" id="deleteForm" action="<?= base_url('users/deleteSelected'); ?>">
								<table id="example1" class="table table-bordered table-striped">
									<!--id="example1"-->
									<!-- TO Excel, Pdf, Print, Delete -->
									<button onclick="return deleteSelected()" class="btn btn-block btn-danger btn-sm" style="width: 34px; margin-block: 5px;">
										<i class="far fa-trash-alt"></i>
									</button>
									<!-- End Excel, Pdf, Print, Delete -->

									<div class="input-group input-group-sm" style="width: 150px; float: right; margin-block: -32px">
										<span style="padding: 2px;"> Search</span>
										<input type="text" id="searchInput" name="table_search" class="form-control float-right" placeholder="Search" oninput="handleSearchInput()">
									</div>
									<thead>
										<tr>
											<th><input type="checkbox" id="check-all"></th> <!-- Checkbox pilih semua -->
											<th>NO.</th>
											<th>NAME</th>
											<th>EMAIL</th>
											<th>STATUS</th>
											<th>PROFILE</th>
											<th>AKSI</th>
										</tr>
									</thead>
									<tbody id="searchResultsBody">
										<?php
										$no = 1;
										foreach ($table_user as $L) {
										?>
											<tr>
												<td><input type="checkbox" class="delete-checkbox" name="selected_ids[]" value="<?= $L['user_id']; ?>"></td>
												<!-- <?php var_dump('user_id') ?> -->
												</td>
												<td><?= $no++; ?></td>
												<td><?= $L['user_name']; ?></td>
												<td><?= $L['user_email']; ?></td>
												<td style="color: <?= ($L['user_status'] == 'Aktif') ? 'green' : 'red'; ?>">
													<?= ($L['user_status'] == 'Aktif') ? '<i class="fas fa-circle" style="color: green;"></i> Aktif' : '<i class="fas fa-circle" style="color: red;"></i> Tidak Aktif'; ?>
												</td>

												<td style="text-align: center;">
													<div class="widget-user-header text-white" style="background-image: url('<?= base_url('assets/dist/img/' . $L['user_profile']); ?>'); background-size: cover; background-repeat: no-repeat; background-position: center; width: 75px; height: 75px; border-radius: 50%; overflow: hidden; display: inline-block; position: relative;">
														<!-- Tambahkan elemen overlay untuk efek transparan -->
														<div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.3);"></div>
														<!-- Tambahkan ikon atau teks lainnya di atas gambar jika diperlukan -->
														<i class="fas fa-camera" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 24px;"></i>
													</div>
												</td>

												<td>
													<button type="button" class="btn btn-block bg-gradient-success" data-bs-toggle="modal" data-bs-target="#staticBackdrop<?= $L['user_id'] ?>" style="width: 37px">
														<i class="fas fa-edit"></i>
													</button>
												</td>
											</tr>
										<?php
										} ?>
									</tbody>
								</table>
							</form>
						</div>
					</div>
				</div>
				<!-- Modal tambah pengguna -->
				<form method="post" action="<?= base_url('users/fungsiTambahpengguna'); ?>" enctype="multipart/form-data">
					<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
						<div class="modal-dialog modal-lg">
							<div class="modal-content">
								<div class="modal-header">
									<h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Pengguna</h1>
									<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
								</div>
								<div class="modal-body" style="padding: 25px;">
									<div class="form-group">
										<label>Nama</label>
										<div class="input-group">
											<input type="text" class="form-control" name="user_name" id="textInput1">
										</div>
										<small id="nikHelp" class="form-text text-muted">Isi dengan benar nama (yang mudah anda ingat) .</small>
									</div>

									<div class="form-group">
										<label>Email</label>
										<div class="input-group">
											<input type="email" class="form-control" name="user_email">
										</div>
										<small id="nikHelp" class="form-text text-muted">Isi dengan benar email di awali dengan (nama@gmail.com) .</small>
									</div>

									<div class="form-group">
										<label>Password</label>
										<div class="input-group">
											<input type="password" class="form-control" name="user_password" md5>
										</div>
										<small id="nikHelp" class="form-text text-muted">Isi dengan benar password yang mudah anda ingat .</small>
									</div>

									<div class="form-group">
										<label>Status</label>
										<div class="input-group">
											<select class="custom-select" name="user_status">
												<option disabled selected>-- Pilih Status --</option>
												<option value="Aktif">Aktif</option>
												<option value="Tidak Aktif">Tidak Aktif</option>
											</select>
										</div>
										<small id="nikHelp" class="form-text text-muted">Pilih dengan benar status sesuai status Anda.</small>
									</div>


									<div class="form-group">
										<label for="user_profile">Foto Profil</label>
										<input type="file" id="user_profile" name="user_profile" accept="image/*" onchange="displayImage(this)">
										<br>
										<img id="previewImage" style="max-width: 100px; max-height: 100px; display: none;" alt="Pratinjau Foto Profil">
									</div>
									<small id="nikHelp" class="form-text text-muted">Profile harus foto Anda sendiri.</small>
								</div>
								<div class="modal-footer">
									<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
									<input type="hidden" name="user_id">
									<button type="submit" class="btn btn-success" style="float: right"><i class="fas fa-check-circle"></i>
										Tambah
									</button>
								</div>
							</div>
						</div>
					</div>
				</form>
				<!-- End Modal tambah pengguna -->
				<?php
				$no = 1;
				foreach ($table_user as $L) {
				?>
					<!-- Modal Edit	 -->
					<div class="modal fade" id="staticBackdrop<?= $L['user_id'] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
						<div class="modal-dialog modal-lg">
							<form method="post" action="<?= base_url('users/updatelogin'); ?>" enctype="multipart/form-data">
								<div class="modal-content">
									<div class="modal-header">
										<h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Users</h1>
										<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
									</div>
									<div class="modal-body" style="padding: 25px;">
										<div class="form-group">
											<label>Nama</label>
											<div class="input-group">
												<input type="text" class="form-control" name="user_name" id="textInput1" value="<?= $L['user_name']; ?>">
											</div>
											<small id="nikHelp" class="form-text text-muted">Isi dengan benar nama sesuai KK dan lain-lain .</small>
										</div>

										<div class="form-group">
											<label>Email</label>
											<div class="input-group">
												<input type="email" class="form-control" name="user_email" value="<?= $L['user_email']; ?>">
											</div>
											<small id="nikHelp" class="form-text text-muted">Isi dengan benar nama sesuai KK dan lain-lain .</small>
										</div>

										<div class="form-group">
											<label>Password</label>
											<div class="input-group">
												<input type="password" class="form-control" name="user_password" value="<?= $L['user_password']; ?>">
											</div>
											<small id="nikHelp" class="form-text text-muted">Isi dengan benar nama sesuai KK dan lain-lain .</small>
										</div>

										<div class="form-group">
											<label>Status</label>
											<div class="input-group">
												<select class="custom-select" name="user_status">
													<option disabled selected>-- Pilih Status --</option>
													<option value="Aktif" <?= ($L['user_status'] == 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
													<option value="Tidak Aktif" <?= ($L['user_status'] == 'Tidak Aktif') ? 'selected' : ''; ?>>Tidak Aktif</option>
												</select>
											</div>
										</div>

										<div class="form-group">
											<label for="user_profile">Foto Profil</label>
											<input type="file" id="user_profile" name="user_profile" accept="image/*" onchange="displayImage(this)">
											<?php if (!empty($L['user_profile'])) : ?>
												<!-- Tampilkan foto profil yang ada di database -->
												<br>
												<img src="<?= base_url('assets/dist/img/' . $L['user_profile']); ?>" alt="Foto Profil" style="max-width: 100px; max-height: 100px;">
												<br>
											<?php endif; ?>
											<?php if (!empty($L['user_profile'])) : ?>
												<!-- Sembunyikan field ini jika tidak ada foto profil di database -->
												<input type="hidden" name="existing_user_profile" value="<?= $L['user_profile']; ?>">
											<?php endif; ?>
										</div>


										<!-- Input File untuk unggah foto -->
										<!-- <div class="form-group">
											<div class="btn btn-success btn-file">
												<i class="fas fa-upload"></i>
												Upload Foto Kitab
												<input type="file" id="attachmentInput" name="user_profile" value="<?= $L['user_profile']; ?>" onchange="displayImage()">
											</div>
											<button class="btn btn-danger" onclick="cancelUpload()"><i class="fas fa-times"></i> Cancel Upload</button>
										</div> -->


									</div>
									<div class="modal-footer">
										<input type="hidden" name="user_id" value="<?= $L['user_id']; ?>">
										<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
										<button type="submit" class="btn btn-success"> <i class="fas fa-edit"></i> Update</button>
									</div>
								</div>
							</form>
						</div>
					</div>
					<!-- End Modal Edit	 -->
				<?php
				} ?>
			</div>
		</div>
	</section>
</div>
<!-- End data Table user / login -->
</div>
<script>
	// function Search
	function handleSearchInput() {
		const searchInput = document.getElementById("searchInput");
		const query = searchInput.value.trim().toLowerCase();

		const rows = document.querySelectorAll("#searchResultsBody tr");

		let found = false;

		rows.forEach(row => {
			const cells = row.getElementsByTagName("td");
			let rowFound = false;

			for (let i = 0; i < cells.length; i++) {
				const cellValue = cells[i].textContent.toLowerCase();

				if (cellValue.includes(query)) {
					rowFound = true;
					found = true;
					break;
				}
			}

			row.style.display = rowFound ? "" : "none";
		});

		// Hapus pemberitahuan sebelumnya (jika ada)
		const previousNoResultsMessage = document.getElementById("noResultsMessage");
		if (previousNoResultsMessage) {
			previousNoResultsMessage.remove();
		}

		// Tampilkan pemberitahuan langsung pada tabel jika tidak ada hasil
		if (!found) {
			const noResultsMessage = document.createElement("tr");
			noResultsMessage.id = "noResultsMessage";
			noResultsMessage.innerHTML = `<td colspan="9" style="text-align: center;">Tidak ada hasil ditemukan.</td>`;
			document.getElementById("searchResultsBody").appendChild(noResultsMessage);
		}
	}
	// Function chec all seluruh item
	document.getElementById('check-all').addEventListener('change', function() {
		var checkboxes = document.getElementsByClassName('delete-checkbox');
		for (var i = 0; i < checkboxes.length; i++) {
			checkboxes[i].checked = this.checked;
		}
	});

	function displayImage(input) {
		var previewImage = document.getElementById('previewImage');
		if (input.files && input.files[0]) {
			var reader = new FileReader();
			reader.onload = function(e) {
				previewImage.src = e.target.result;
				previewImage.style.display = 'block';
			};
			reader.readAsDataURL(input.files[0]);
		}
	}

	// Function delete checkbox
	function deleteSelected() {
		var selectedIds = [];
		// Loop melalui checkbox untuk mengumpulkan ID data yang dipilih
		var checkboxes = document.getElementsByClassName('delete-checkbox');
		for (var i = 0; i < checkboxes.length; i++) {
			if (checkboxes[i].checked) {
				selectedIds.push(checkboxes[i].value);
			}
		}

		// Periksa apakah ada checkbox yang dipilih
		if (selectedIds.length === 0) {
			Swal.fire({
				title: "Pilih setidaknya satu item untuk dihapus",
				icon: "info"
			});
			return false; // Mencegah pengiriman formulir
		}

		// Tampilkan SweetAlert2 untuk konfirmasi
		Swal.fire({
			title: "Apakah Anda yakin?",
			text: "Anda tidak akan bisa mengembalikannya!",
			icon: "warning",
			showCancelButton: true,
			confirmButtonText: "Ya, hapus!",
			cancelButtonText: "Tidak, batalkan",
			reverseButtons: true
		}).then((result) => {
			if (result.isConfirmed) {
				// Kirim formulir jika pengguna mengonfirmasi
				document.getElementById('deleteForm').submit();

				// Logika tambahan setelah penghapusan berhasil
				Swal.fire({
					title: "Berhasil!",
					text: "Data berhasil dihapus.",
					icon: "success"
				});
			}
		});
		return false; // Mencegah pengiriman formulir
	}
</script>