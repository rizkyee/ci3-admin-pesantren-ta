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
		<!-- Data Table Santri -->
		<section class="content">
			<div class="container-fluid">
				<div class="row">
					<div class="col-12">
						<div class="card card-primary card-outline">
							<div class="card-header">
								<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;color: #007bff;">
									Data Santri
								</h3>
							</div>
							<div class="card-body">
								<form id="deleteForm" action="<?= base_url('data_santri/deleteSelected') ?>" method="POST">
									<table id="example1" class="table table-bordered table-striped">
										<!--id="example1"-->
										<!-- TO Delete, Excel, Pdf, Print, Delete -->
										<button onclick="return deleteSelected()" class="btn btn-block btn-danger btn-sm" style="width: 34px; margin-block: 5px;">
											<i class="far fa-trash-alt"></i>
										</button>
										<!-- <button class="btn btn-block btn-primary btn-sm" style="width: 34px;margin-bottom: -36px;margin-left: 40px;">
											<i class="fas fa-print"></i>
										</button>
										<button type="submit" class="btn btn-block btn-success btn-sm" style="width: 34px;margin-bottom: -36px;margin-left: 80px;">
											<i class="fas fa-file-excel"></i>
										</button>
										<button type="submit" class="btn btn-block btn-danger btn-sm" style="width: 34px;margin-bottom: -29px;margin-left: 121px;">
											<i class="fas fa-file-pdf"></i>
										</button> -->
										<!-- End Delete, Excel, Pdf, Print, Delete -->
										<div class="input-group input-group-sm" style="width: 150px; float: right; margin-block: -32px">
											<span style="padding: 2px;"> Search</span>
											<input type="text" id="searchInput" name="table_search" class="form-control float-right" placeholder="Search" oninput="handleSearchInput()">
										</div>
										<thead>
											<tr>
												<th><input type="checkbox" id="check-all"></th> <!-- Checkbox pilih semua -->
												<th>NO.</th>
												<th>NAMA</th>
												<th>NO.NISN</th>
												<th>NO.NISM</th>
												<th>NO.NIK</th>
												<th>TAHUN MASUK</th>
												<th>ALAMAT</th>
												<th>AKSI</th>
											</tr>
										</thead>
										<tbody id="searchResultsBody">
											<?php
											$no = 1;
											foreach ($tablesantri as $u) {
											?>
												<tr>
													<td><input type="checkbox" class="delete-checkbox" name="selected_ids[]" value="<?= $u['id']; ?>"></td>
													</td>
													<td><?= $no++; ?></td>
													<td><?= $u['nama']; ?></td>
													<td><?= $u['nisn']; ?></td>
													<td><?= $u['nism']; ?></td>
													<td><?= $u['nik']; ?></td>
													<td><?= $u['tahun_masuk']; ?></td>
													<td><?= $u['alamat_rumah']; ?></td>
													<td>


														<?php if ($this->session->userdata('access') == 'Administrator') : ?>
															<div class="btn-group">
																<a href="<?= base_url('data_santri/edit_santri/' . $u['id']) ?>">
																	<button type="button" class="btn btn-block bg-gradient-success" style="width: 37px">
																		<i class="fas fa-edit"></i>
																	</button>
																</a>
															</div>
															<div class="btn-group">
																<a href="<?= base_url('data_santri/detail_santri/' . $u['id']) ?>">
																	<button type="button" class="btn btn-block bg-gradient-warning" style="width: 38px">
																		<i class="fas fa-eye"></i>
																	</button>
																</a>
															</div>
														<?php elseif ($this->session->userdata('access') == 'Guru') : ?>
															<div class="btn-group">
																<a href="<?= base_url('data_santri/detail_santri/' . $u['id']) ?>">
																	<button type="button" class="btn btn-block bg-gradient-warning" style="width: 38px">
																		<i class="fas fa-eye"></i>
																	</button>
																</a>
															</div>
														<?php endif; ?>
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
				</div>
			</div>
		</section>
		<a id="back-to-top" href="<?= base_url('data_santri') ?>" class="btn btn-primary back-to-top" role="button" aria-label="Scroll to top">
			<i class="fas fa-chevron-up"></i>
		</a>
	</div>
	<!-- End Data Table Santri -->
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

		document.getElementById('check-all').addEventListener('change', function() {
			var checkboxes = document.getElementsByClassName('delete-checkbox');
			for (var i = 0; i < checkboxes.length; i++) {
				checkboxes[i].checked = this.checked;
			}
		});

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