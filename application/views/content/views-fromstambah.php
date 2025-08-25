<div class="content-wrapper">
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-sm-6">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="<?= base_url('statistik') ?>">Dashboard</a></li>
						<li class="breadcrumb-item active">Buat Baru</li>
					</ol>
				</div>
			</div>
		</div>
	</div>
	<section class="content">
		<div class="container-fluid">
			<form method="post" action="<?= base_url('Buat_baru/fungsiTambah'); ?>">
				<div class="row">
					<!-- Tambah data santri -->
					<section class="col-lg-6 connectedSortable">
						<div class="card">
							<div class="card-header border-0">
								<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;color: #007bff;">
									<i class="fas fa-pencil-alt"></i>
									Tambah Data Santri
								</h3>
								<div class="card-tools">
									<button type="button" class="btn btn-primary btn-sm" data-card-widget="collapse" title="Collapse">
										<i class="fas fa-minus"></i>
									</button>
								</div>
							</div>
							<div class="card-body">
								<div class="row">
									<div class="col-md-12">
										<div class="card-body">
											<div class="form-group">
												<label>Nama</label>
												<div class="input-group">
													<input type="text" class="form-control" id="nama" name="nama" id="textInput1" oninput="validateText('textInput1')" required>
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar nama sesuai KK dan lain-lain .</small>
											</div>

											<div class="form-group">
												<label>NISM</label>
												<div class="input-group">
													<input type="text" class="form-control" name="nism" id="angkaInput1" oninput="validateAngka('angkaInput1')">
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar NISM (Nomor Induk Siswa Madrasah) sesuai rapor madrasah anda (bila ada).</small>
											</div>


											<div class="form-group">
												<label>NISN</label>
												<div class="input-group">
													<input type="text" class="form-control" id="nisn" name="nisn" id="angkaInput2" oninput="validateAngka('angkaInput2')">
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar NISN (Nomor Induk Siswa Nasional) sesuai rapor siswa/e-rapot Anda.</small>
											</div>

											<div class="form-group">
												<label>NIK</label>
												<div class="input-group">
													<input type="text" class="form-control" name="nik" id="angkaInput3" oninput="validateAngka('angkaInput3')">
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar NIK sesuai KK Anda.</small>
											</div>


											<div class="form-group">
												<label>Tempat/Tanggal Lahir</label>
												<div class="input-group">
													<div class="col-sm-6">
														<input type="text" class="form-control" name="tempat_ttl" id="textInput2" oninput="validateText('textInput2')" required>
														<small id="nikHelp" class="form-text text-muted">Isi tempat lahir dan tanggal anda sesuai akte kelahiran Anda .</small>
													</div>
													<div class="col-sm-6">
														<input type="date" class="form-control" name="tanggal_ttl" required>
													</div>
												</div>
											</div>

											<div class="form-group">
												<label>Tahun Masuk/Angkatan</label>
												<div class="input-group">
													<select class="custom-select" name="tahun_masuk">
														<option selected disabled> -- Pilih Tahun Masuk --</option>
														<option value="2023">
															2023
														</option>
														<option value="2024">
															2024
														</option>
														<option value="2025">
															2025
														</option>
														<option value="2026">
															2026
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih tahun masuk berdasakan tahun anda masuk/daftar.</small>
											</div>

											<div class="form-group">
												<label>Jenis Kelamin</label>
												<div class="input-group">
													<select class="custom-select" name="jenis_kelamin">
														<option disabled selected>-- Pilih Jenis Kelamin --</option>
														<option value="Laki Laki">
															Laki Laki
														</option>
														<option value="Perempuan">
															Perempuan
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar jenis kelamin sesuai jenis kelamin Anda.</small>
											</div>

											<div class="form-group">
												<label>Hobi</label>
												<div class="input-group">
													<select class="custom-select" name="hobi">
														<option selected disabled> ---- Pilih Hobi ----</option>
														<option value="Memasak">
															Memasak
														</option>
														<option value="Olahraga">
															Olahraga
														</option>
														<option value="Membaca">
															Membaca
														</option>
														<option value="Musik">
															Musik
														</option>
														<option value="Menulis">
															Menulis
														</option>
														<option value="Berkebun">
															Berkebun
														</option>
														<option value="Fotografi">
															Fotografi
														</option>
														<option value="Traveling">
															Traveling
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar hobi sesuai dengan hobi Anda.</small>
											</div>

											<div class="form-group">
												<label>Cita-cita</label>
												<div class="input-group">
													<select class="custom-select" name="cita_cita">
														<option selected disabled> ---- Pilih Cita Cita ----</option>
														<option value="Dokter">
															Menjadi Dokter
														</option>
														<option value="Insinyur">
															Menjadi Insinyur
														</option>
														<option value="Pengusaha">
															Menjadi Pengusaha
														</option>
														<option value="Ilmuwan">
															Menjadi Ilmuwan
														</option>
														<option value="Seniman">
															Menjadi Seniman
														</option>
														<option value="Guru">
															Menjadi Guru
														</option>
														<option value="Atlet">
															Menjadi Atlet
														</option>
														<option value="Teknisi">
															Menjadi Teknisi
														</option>
														<option value="Pilot">
															Menjadi Pilot
														</option>
														<option value="Desainer">
															Menjadi Desainer
														</option>
														<option value="Penulis">
															Menjadi Penulis
														</option>
														<option value="Koki">
															Menjadi Koki
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar cita-cita sesuai dengan cita-cita Anda.</small>
											</div>
											<div class="form-group">
												<label>Kewarganegaraan</label>
												<div class="input-group">
													<select class="custom-select" name="kewarganegara">
														<option selected disabled> ---- Pilih Kewarganegaraan ----</option>
														<option value="Indonesia">
															Indonesia
														</option>
														<option value="Malaysia">
															Malaysia
														</option>
														<option value="Singapura">
															Singapura
														</option>
														<option value="Brunei">
															Brunei
														</option>
														<option value="Thailand">
															Thailand
														</option>
														<option value="Filipina">
															Filipina
														</option>
														<option value="Vietnam">
															Vietnam
														</option>
														<option value="Myanmar">
															Myanmar
														</option>
														<option value="Laos">
															Laos
														</option>
														<option value="Kamboja">
															Kamboja
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar kewarganegaraan sesuai tempat tinggal Anda.</small>
											</div>
											<div class="form-group">
												<label>Kebutuhan Khusus</label>
												<div class="input-group">
													<select class="custom-select" name="kebutuhan_khusus">
														<option selected disabled> ---- Pilih Kebutuhan Khusus----</option>
														<option value="Tidak_ada">
															Tidak Ada
														</option>
														<option value="Tunagrahita">
															Tunagrahita
														</option>
														<option value="Tunarungu">
															Tunarungu
														</option>
														<option value="Tunadaksa">
															Tunadaksa
														</option>
														<option value="Tunalaras">
															Tunalaras
														</option>
														<option value="Tunawicara">
															Tunawicara
														</option>
														<option value="Buta_warna">
															Buta Warna
														</option>
														<option value="Autisme">
															Autisme
														</option>
													</select>
												</div>
											</div>
											<div class="form-group">
												<label>Setatus Rumah</label>
												<div class="input-group">
													<select class="custom-select" name="setatus_rumah">
														<option selected> ---- Pilih Setatus Rumah----</option>
														<option value="Milik_sendiri">
															Milik Sendiri
														</option>
														<option value="Sewa">
															Sewa
														</option>
														<option value="Kontrak">
															Kontrak
														</option>
														<option value="Tinggal_bersama_orang_tua">
															Tinggal Bersama Orang Tua
														</option>
														<option value="Lainnya">
															Lainnya
														</option>
													</select>
												</div>
											</div>
											<div class="form-group">
												<label>Setatus Mukim</label>
												<div class="input-group">
													<select class="custom-select" name="status_mukim">
														<option selected disabled> ---- Pilih Setatus Mukim ----</option>
														<option value="Tetap">
															Tetap
														</option>
														<option value="Sementara">
															Sementara
														</option>
														<option value="Pindah">
															Pindah
														</option>
														<option value="Lainnya">
															Lainnya
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar setatus mukim sesuai setatus mukim anda sekarang.</small>
											</div>
											<div class="form-group">
												<label for="photo">Foto</label>
												<div class="input-group">
													<input type="file" class="form-control-file" id="photo" name="profile" onchange="previewImage(this)">
													<small id="photoHelp" class="form-text text-muted">Maksimal 300Kb, Minimal 100px x 100px, Tipe file: .JPG, .JPEG, .PNG
														<br>Pastikan foto wajah Anda terlihat jelas seperti foto di KTP/KIA. Gunakan latar belakang yang sederhana,
														hindari penggunaan topi atau aksesoris yang menutupi wajah, dan berpakaian sopan.
													</small>
												</div>
												<img id="preview" src="<?= $record['profile'] ?? '' ?>" alt="Current Profile" class="mt-2" style="max-width: 100px; max-height: 100px; display: <?= empty($record['profile']) ? 'none' : 'block' ?>">
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>
					<!-- End tambah data santri -->

					<!-- Tambah data ayah -->
					<section class="col-lg-6 connectedSortable">
						<div class="card">
							<div class="card-header border-0">
								<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;color: #007bff;">
									<i class="fas fa-pencil-alt"></i>
									Tambah Data Ayah
								</h3>
								<div class="card-tools">
									<button type="button" class="btn btn-primary btn-sm" data-card-widget="collapse" title="Collapse">
										<i class="fas fa-minus"></i>
									</button>
								</div>
							</div>
							<div class="card-body">
								<div class="row">
									<div class="col-md-12">
										<div class="card-body">
											<div class="form-group">
												<label>No.KK</label>
												<div class="input-group">
													<input type="text" class="form-control" name="no_kk" id="angkaInput6" oninput="validateAngka('angkaInput6')" required>
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar No.KK sesui No.KK di (Kartu Keluarga) .</small>
											</div>

											<div class="form-group">
												<label>NIK Ayah</label>
												<div class="input-group">
													<input type="text" class="form-control" id="angkaInput5" name="nik_ayah" oninput="validateAngka('angkaInput5')" required>
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar NIK ayah sesui NIK ayah di (Kartu Keluarga) .</small>
											</div>

											<div class="form-group">
												<label>Nama Ayah</label>
												<div class="input-group">
													<input type="text" class="form-control" id="textInput3" name="nama_ayah" oninput="validateText('textInput3')" required>
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar nama ayah sesuai (Kartu Keluarga) .</small>
											</div>

											<div class="form-group">
												<label>Pekerjaan Ayah</label>
												<div class="input-group">
													<select class="custom-select" name="pekerjaan_ayah">
														<option selected disabled> -- Pilih Pekerjaan Ayah --</option>
														<option value="Pegawai Kantor">
															Pegawai Kantor
														</option>
														<option value="Wiraswasta">
															Wiraswasta
														</option>
														<option value="Petani">
															Petani
														</option>
														<option value="Pengusaha">
															Pengusaha
														</option>
														<option value="PNS">
															PNS
														</option>
														<option value="TNI/Polri">
															TNI/Polri
														</option>
														<option value="Buruh">
															Buruh
														</option>
														<option value="Guru/Dosen">
															Guru/Dosen
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar pekerjaan ayah sesuai (Pekerjaan Yang Sekarang).</small>
											</div>

											<div class="form-group">
												<label>Pendidikan Ayah</label>
												<div class="input-group">
													<select class="custom-select" name="pendidikan_ayah">
														<option selected disabled> ---- Pilih Pendidikan Ayah ----</option>
														<option value="SD">
															SD
														</option>
														<option value="SMP">
															SMP
														</option>
														<option value="SMA/SMK">
															SMA/SMK
														</option>
														<option value="Diploma">
															Diploma
														</option>
														<option value="Sarjana (S1)">
															Sarjana (S1)
														</option>
														<option value="Magister (S2)">
															Magister (S2)
														</option>
														<option value="Doktor (S3)">
															Doktor (S3)
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar pendidikan ayah sesuai (Pendidikan Yang Sekarang).</small>
											</div>

											<div class="form-group">
												<label>Telp Ayah</label>
												<div class="input-group">
													<input type="text" class="form-control" id="angkaInput6" name="telp_ayah" oninput="validateAngka('angkaInput6')" required>
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar nomor telephone yang aktif .</small>
											</div>
											<div class="form-group">
												<label>Rata-rata Penghasilan</label>
												<div class="input-group">
													<select class="custom-select" name="rata_penghasilan_ayah">
														<option selected disabled> ---- Pilih Penghasilan Ayah ----</option>
														<option value="Kurang dari 1 Juta">
															Kurang dari 1 Juta
														</option>
														<option value="1 Juta - 3 Juta">
															1 Juta - 3 Juta
														</option>
														<option value="3 Juta - 5 Juta">
															3 Juta - 5 Juta
														</option>
														<option value="5 Juta - 10 Juta">
															5 Juta - 10 Juta
														</option>
														<option value="Lebih dari 10 Juta">
															Lebih dari 10 Juta
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar rata penghasilan ayah .</small>
											</div>
										</div>
									</div>
									<input type="hidden" name="id">
								</div>
							</div>
						</div>
					</section>
					<!-- End tambah data ayah -->


					<!--  Tambah data ibu -->
					<section class="col-lg-6 connectedSortable">
						<div class="card">
							<div class="card-header border-0">
								<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;color: #007bff;">
									<i class="fas fa-pencil-alt"></i>
									Tambah Data Ibu
								</h3>
								<div class="card-tools">
									<button type="button" class="btn btn-primary btn-sm" data-card-widget="collapse" title="Collapse">
										<i class="fas fa-minus"></i>
									</button>
								</div>
							</div>
							<div class="card-body">
								<div class="row">
									<div class="col-md-12">
										<div class="card-body">
											<div class="form-group">
												<label>NIK Ibu</label>
												<div class="input-group">
													<input type="text" class="form-control" name="nik_ibu" id="angkaInput7" oninput="validateAngka('angkaInput7')" required>
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar NIK sesui di (Kartu Keluarga) .</small>
											</div>

											<div class="form-group">
												<label>Nama Ibu</label>
												<div class="input-group">
													<input type="text" class="form-control" name="nama_ibu" id="textInput4" oninput="validateText('textInput4')" required>
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar NIK sesui di (Kartu Keluarga) .</small>
											</div>

											<div class="form-group">
												<label>Pekerjaan Ibu</label>
												<div class="input-group">
													<select class="custom-select" name="pekerjaan_ibu">
														<option selected disabled> ---- Pilih Pekerjaan Ibu ----</option>
														<option value="Ibu Rumah Tangga">
															Ibu Rumah Tangga
														</option>
														<option value="Pegawai Kantor">
															Pegawai Kantor
														</option>
														<option value="Wiraswasta">
															Wiraswasta
														</option>
														<option value="Petani">
															Petani
														</option>
														<option value="Pengusaha">
															Pengusaha
														</option>
														<option value="PNS">
															PNS
														</option>
														<option value="TNI/Polri">
															TNI/Polri
														</option>
														<option value="Buruh">
															Buruh
														</option>
														<option value="Guru/Dosen">
															Guru/Dosen
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar pekerjaan sesuai (Pekerjaan Yang Sekarang).</small>
											</div>

											<div class="form-group">
												<label>Pendidikan Ibu</label>
												<div class="input-group">
													<select class="custom-select" name="pendidikan_ibu">
														<option selected disabled> ---- Pilih Pendidikan Ibu ----</option>
														<option value="Tidak Sekolah">
															Tidak Sekolah
														</option>
														<option value="SD">
															SD
														</option>
														<option value="SMP">
															SMP
														</option>
														<option value="SMA/SMK">
															SMA/SMK
														</option>
														<option value="Diploma">
															Diploma
														</option>
														<option value="Sarjana (S1)">
															Sarjana (S1)
														</option>
														<option value="Magister (S2)">
															Magister (S2)
														</option>
														<option value="Doktor (S3)">
															Doktor (S3)
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar pendidikan sesuai (Pendidikan Yang Sekarang).</small>
											</div>
											<div class="form-group">
												<label>Telp Ibu</label>
												<div class="input-group">
													<input type="text" class="form-control" name="telp_ibu" id="angkaInput8" oninput="validateAngka('angkaInput8')" required>
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar nomor telephone yang aktif .</small>
											</div>
										</div>
									</div>
									<input type="hidden" name="id">
								</div>
							</div>
						</div>
					</section>
					<!-- End Tambah data ibu -->

					<!-- Tambah data wali -->
					<section class="col-lg-6 connectedSortable">
						<div class="card">
							<div class="card-header border-0">
								<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;color: #007bff;">
									<i class="fas fa-pencil-alt"></i>
									Tambah Data Wali
								</h3>
								<div class="card-tools">
									<button type="button" class="btn btn-primary btn-sm" data-card-widget="collapse" title="Collapse">
										<i class="fas fa-minus"></i>
									</button>
								</div>
							</div>
							<div class="card-body">
								<div class="row">
									<div class="col-md-12">
										<div class="card-body">
											<div class="form-group">
												<label>Hubungan Wali</label>
												<div class="input-group">
													<select class="custom-select" name="hubungan_wali">
														<option selected disabled> ---- Pilih Hubungan Wali ----</option>
														<option value="Ayah Kandung">
															Ayah Kandung
														</option>
														<option value="Ibu Kandung">
															Ibu Kandung
														</option>
														<option value="Kakek">
															Kakek
														</option>
														<option value="Nenek">
															Nenek
														</option>
														<option value="Paman">
															Paman
														</option>
														<option value="Bibi">
															Bibi
														</option>
														<option value="Lainnya">
															Lainnya
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar hubungan wali sesuai (Hubungan Yang Sekarang).</small>
											</div>

											<div class="form-group">
												<label>NIK Wali</label>
												<div class="input-group">
													<input type="text" class="form-control" name="nik_wali" id="angkaInput9" oninput="validateAngka('angkaInput9')" required>
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar NIK wali sesuai KK Anda.</small>
											</div>

											<div class="form-group">
												<label>Nama Wali</label>
												<div class="input-group">
													<input type="text" class="form-control" name="nama_wali" id="textInput5" oninput="validateText('textInput5')" required>
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar Nama wali sesuai Nama yang ada di KK.</small>
											</div>

											<div class="form-group">
												<label>Pekerjaan Wali</label>
												<select class="custom-select" name="pekerjaan_wali">
													<option selected disabled> ---- Pilih Pekerjaan Wali ----</option>
													<option value="Pegawai Kantor">
														Pegawai Kantor
													</option>
													<option value="Wiraswasta">
														Wiraswasta
													</option>
													<option value="Petani">
														Petani
													</option>
													<option value="Pengusaha">
														Pengusaha
													</option>
													<option value="PNS">
														PNS
													</option>
													<option value="TNI/Polri">
														TNI/Polri
													</option>
													<option value="Buruh">
														Buruh
													</option>
													<option value="Guru/Dosen">
														Guru/Dosen
													</option>
												</select>
											</div>
											<small id="nikHelp" class="form-text text-muted">Pilih dengan benar pekerjaan wali sesuai (Pekerjaan Yang Sekarang).</small>

											<div class="form-group">
												<label>Rata-rata Penghasilan:</label>
												<div class="input-group">
													<select class="custom-select" name="rata_penghasilan_wali">
														<option selected disabled> ---- Pilih Penghasilan Wali ----</option>
														<option value="Kurang dari 1 Juta">
															Kurang dari 1 Juta
														</option>
														<option value="1 Juta - 3 Juta">
															1 Juta - 3 Juta
														</option>
														<option value="3 Juta - 5 Juta">
															3 Juta - 5 Juta
														</option>
														<option value="5 Juta - 10 Juta">
															5 Juta - 10 Juta
														</option>
														<option value="Lebih dari 10 Juta">
															Lebih dari 10 Juta
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar penghasilan wali.</small>
											</div>
										</div>
									</div>
									<input type="hidden" name="id">
								</div>
							</div>
						</div>
					</section>
					<!-- End tambah data wali -->

					<!-- Tambah data alamat -->
					<section class="col-lg-6 connectedSortable">
						<div class="card">
							<div class="card-header border-0">
								<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;color: #007bff;">
									<i class="fas fa-pencil-alt"></i>
									Tambah Data Alamat
								</h3>
								<!-- card tools -->
								<div class="card-tools">
									<button type="button" class="btn btn-primary btn-sm" data-card-widget="collapse" title="Collapse">
										<i class="fas fa-minus"></i>
									</button>
								</div>
							</div>
							<div class="card-body">
								<div class="row">
									<div class="col-md-12">
										<div class="card-body">
											<div class="form-group">
												<label>Alamat Rumah</label>
												<div class="input-group">
													<input type="text" class="form-control" name="alamat_rumah" required>
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar Alamat Rumah sesuai alamat Anda.</small>
											</div>

											<div class="form-group">
												<label>RT/RW</label>
												<div class="input-group">
													<input type="text" class="form-control" name="rt_rw">
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar RT/RW sesuai alamat Anda.</small>
											</div>


											<div class="form-group">
												<label>Provinsi</label>
												<div class="input-group">
													<select class="custom-select" name="propinsi" id="provinsiSelect" onchange="updateKabupaten()">
														<option selected disabled> ---- Pilih Provinsi ----</option>
														<option value="Jawa Timur">
															Jawa Timur
														</option>
														<option value="Jawa Tengah">
															Jawa Tengah
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar perovinsi Anda.</small>
											</div>

											<div class="form-group">
												<label>Kabupaten/Kota</label>
												<select class="custom-select" name="kabupaten_kota" id="kabupatenKotaSelect" onchange="updateKecamatan()">
													<option selected disabled> ---- Pilih Kabupaten/Kota ----</option>
													<option>
													</option>
													<!-- Opsi kabupaten/kota akan diisi melalui JavaScript -->
												</select>
											</div>
											<small id="nikHelp" class="form-text text-muted">Pilih dengan benar kabupaten/kota Anda.</small>

											<div class="form-group">
												<label>Kecamatan</label>
												<div class="input-group">
													<select class="custom-select" name="kecamatan" id="kecamatanSelect">
														<option selected disabled> ---- Pilih Kecamatan ----</option>
														<option>
														</option>
														<!-- Opsi kecamatan akan diisi melalui JavaScript -->
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar kecamatan Anda.</small>
											</div>

											<div class="form-group">
												<label>Kode Pos</label>
												<div class="input-group">
													<input type="text" class="form-control" name="kode_pos">
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar kode pos Anda.</small>
											</div>
											<!-- <input type="hidden" name="id">
												<button type="submit" class="btn btn-success" style="float: right"><i class="fas fa-check-circle"></i>
													Tambah
												</button> -->
										</div>
									</div>
								</div>
							</div>
					</section>
					<!-- End tambah data alamat -->
				</div>
				<div class="row">
					<div class="col-md-12" style="padding: 27px;">
						<input type="hidden" name="id">
						<button type="submit" class="btn btn-success" style="float: right"><i class="fas fa-plus"></i>
							Tambah
						</button>
						<!-- <a href="<?= base_url('data_pendidik') ?>"> -->
						<button type="button" class="btn btn-secondary" onclick="cancel()"></i>
							Cancel
						</button>
						<!-- </a> -->
					</div>
				</div>
			</form>
		</div>
	</section>
	<a id="back-to-top" href="<?= base_url('buat_baru') ?>" class="btn btn-primary back-to-top" role="button" aria-label="Scroll to top">
		<i class="fas fa-chevron-up"></i>
	</a>
</div>
<script>
	// function unutuk hapus isi formulir
	function cancel() {
		// Cek apakah ada nilai input
		const namaInput = document.getElementById("nama").value;
		const nisnInput = document.getElementById("nisn").value;
		// ... (Ambil nilai input lainnya sesuai kebutuhan)

		if (namaInput.trim() !== '' || nisnInput.trim() !== '') {
			// Jika ada nilai, konfirmasi sebelum mengosongkan formulir
			if (confirm("Anda yakin ingin mengosongkan formulir?")) {
				// Bersihkan nilai input
				clearForm();
			}
		} else {
			// Bersihkan nilai input jika tidak ada nilai
			clearForm();
		}
	}

	function clearForm() {
		document.getElementById("nama").value = '';
		document.getElementById("nisn").value = '';
		// ... (Bersihkan nilai input lainnya sesuai kebutuhan)
	}

	// Edn function unutuk hapus isi formulir



	/*	Validasi text */

	function validateText(inputId) {
		var input = document.getElementById(inputId);
		var namaHelp = document.getElementById(inputId + 'Help');

		// Menghapus karakter selain huruf dan spasi
		input.value = input.value.replace(/[^a-zA-Z\s]/g, '');

		// Memeriksa apakah masih terdapat angka dalam input
		if (/\d/.test(input.value)) {
			namaHelp.textContent = 'Hanya huruf yang diizinkan';
			input.setCustomValidity('Hanya huruf yang diizinkan');
		} else {
			textHelp.textContent = '';
			input.setCustomValidity('');
		}
	}


	/*	validasi Angka */

	function validateAngka(inputId) {
		var input = document.getElementById(inputId);
		var nismHelp = document.getElementById(inputId + 'Help');

		// Menghapus karakter selain angka
		input.value = input.value.replace(/\D/g, '');

		// Memeriksa apakah terdapat karakter selain angka
		if (/\D/.test(input.value)) {
			nismHelp.textContent = 'Hanya angka yang diizinkan';
			input.setCustomValidity('Hanya angka yang diizinkan');
		} else {
			angkaHelp.textContent = '';
			input.setCustomValidity('');
		}
	}


	/*Click next perevios*/

	document.addEventListener('DOMContentLoaded', function() {

		const prevBtn = document.getElementById('prevBtn');
		const nextBtn = document.getElementById('nextBtn');
		const formSections = document.querySelectorAll('.form-section');
		let currentSection = 0;


		showSection(currentSection);

		prevBtn.addEventListener('click', () => {
			if (currentSection > 0) {
				currentSection--;
				showSection(currentSection);
			}
		});

		nextBtn.addEventListener('click', () => {
			if (currentSection < formSections.length - 1) {
				currentSection++;
				showSection(currentSection);
			}
		});

		function showSection(index) {
			formSections.forEach((section, idx) => {
				if (idx === index) {
					section.style.display = 'block';
				} else {
					section.style.display = 'none';
				}
			});

			prevBtn.style.display = index === 0 ? 'none' : 'block';
			nextBtn.style.display = index === formSections.length - 1 ? 'none' : 'block';
		}
	});


	/* Otomatiskan option Perovinsi Kabupaten Kecamatan*/
	// Inisialisasi data kabupaten/kota dan kecamatan berdasarkan propinsi terpilih
	var dataKabupaten = {
		'Jawa Tengah': [
			'Solo', 'Semarang', 'Surakarta', 'Magelang', 'Purwokerto', 'Tegal', 'Pekalongan', 'Salatiga', 'Kudus', 'Demak'
		],
		'Jawa Timur': [
			'Surabaya', 'Sidoarjo', 'Malang', 'Jember', 'Madiun', 'Batu', 'Pasuruan', 'Probolinggo', 'Mojokerto', 'Kediri', 'Jombang'
		],
		// Tambahkan data kabupaten/kota untuk provinsi lainnya sesuai kebutuhan
	};

	var dataKecamatan = {
		'Solo': [
			'Jebres', 'Laweyan', 'Serengan', 'Banjarsari', 'Pasar Kliwon', 'Serengan Baru'
		],
		'Semarang': [
			'Candisari', 'Gajah Mungkur', 'Tembalang', 'Banyumanik', 'Genuk', 'Gunung Pati'
		],
		'Surakarta': [
			'Banjarsari', 'Jebres', 'Laweyan', 'Serengan', 'Pasar Kliwon', 'Serengan Baru'
		],
		'Magelang': [
			'Magelang Utara', 'Magelang Selatan', 'Mungkid', 'Borobudur', 'Sawangan', 'Mertoyudan'
		],
		'Purwokerto': [
			'Purwokerto Utara', 'Purwokerto Selatan', 'Purwokerto Barat', 'Purwokerto Timur', 'Kembaran', 'Sokaraja'
		],
		'Tegal': [
			'Tegal Barat', 'Tegal Timur', 'Margadana', 'Tegal Selatan', 'Slawi', 'Pemalang'
		],
		'Pekalongan': [
			'Pekalongan Barat', 'Pekalongan Timur', 'Pekalongan Utara', 'Pekalongan Selatan', 'Kajen', 'Wonokerto'
		],
		'Salatiga': [
			'Sidorejo', 'Ujung', 'Tingkir', 'Plosokerep', 'Sidomukti', 'Argomulyo'
		],
		'Kudus': [
			'Jekulo', 'Undaan', 'Bae', 'Kaliwungu', 'Dawe', 'Mejobo'
		],
		'Demak': [
			'Demak', 'Sayung', 'Karang Tengah', 'Mijen', 'Mranggen', 'Bonang'
		],
		'Surabaya': [
			'Gubeng', 'Wonokromo', 'Rungkut', 'Kenjeran', 'Dukuh Pakis', 'Tambaksari'
		],
		'Sidoarjo': [
			'Sukodono', 'Buduran', 'Taman', 'Waru', 'Wonoayu', 'Krian'
		],
		'Malang': [
			'Klojen', 'Blimbing', 'Lowokwaru', 'Sukun', 'Kedungkandang', 'Singosari'
		],
		'Jember': [
			'Kaliwates', 'Sumbersari', 'Patrang', 'Puger', 'Ambulu', 'Kencong'
		],
		'Madiun': [
			'Manguharjo', 'Kartoharjo', 'Taman', 'Wonoasih', 'Kota', 'Jiwan'
		],
		'Batu': [
			'Batu', 'Junrejo', 'Bumiaji', 'Batu City', 'Pujon', 'Ngantang'
		],
		'Pasuruan': [
			'Gadingrejo', 'Krembung', 'Pandaan', 'Lumbang', 'Purwosari', 'Pasuruan City'
		],
		'Probolinggo': [
			'Wonoasih', 'Kademangan', 'Mayangan', 'Sukapura', 'Paiton', 'Banyuputih'
		],
		'Mojokerto': [
			'Mojosari', 'Mojoanyar', 'Mojokerto City', 'Pungging', 'Kemlagi', 'Trowulan'
		],
		'Kediri': [
			'Pesantren', 'Bubulan', 'Gurah', 'Gampengrejo', 'Pare', 'Ngasem'
		],
		'Jombang': [
			'Jombang Kota', 'Megaluh', 'Tembelang', 'Sumobito', 'Peterongan', 'Jatirogo'
		]
		// Tambahkan data kecamatan untuk kabupaten/kota lainnya sesuai kebutuhan
	};

	function updateKabupaten() {
		var provinsiSelect = document.getElementById('provinsiSelect');
		var kabupatenKotaSelect = document.getElementById('kabupatenKotaSelect');

		var selectedProvinsi = provinsiSelect.value;
		var kabupatenOptions = dataKabupaten[selectedProvinsi] || [];

		// Hapus opsi sebelumnya
		kabupatenKotaSelect.innerHTML = '';

		// Tambahkan opsi kabupaten/kota baru
		kabupatenOptions.forEach(function(kabupaten) {
			var option = document.createElement('option');
			option.value = kabupaten;
			option.text = kabupaten;
			kabupatenKotaSelect.add(option);
		});

		// Memanggil fungsi updateKecamatan setelah mengubah kabupaten/kota
		updateKecamatan();
	}

	function updateKecamatan() {
		var kabupatenKotaSelect = document.getElementById('kabupatenKotaSelect');
		var kecamatanSelect = document.getElementById('kecamatanSelect');

		var selectedKabupatenKota = kabupatenKotaSelect.value;
		var kecamatanOptions = dataKecamatan[selectedKabupatenKota] || [];

		// Hapus opsi sebelumnya
		kecamatanSelect.innerHTML = '';

		// Tambahkan opsi kecamatan baru
		kecamatanOptions.forEach(function(kecamatan) {
			var option = document.createElement('option');
			option.value = kecamatan;
			option.text = kecamatan;
			kecamatanSelect.add(option);
		});
	}

	// Memanggil fungsi updateKabupaten saat halaman dimuat
	updateKabupaten();

	// profile
	function previewImage(input) {
		var preview = document.getElementById('preview');
		var file = input.files[0];
		var reader = new FileReader();

		reader.onloadend = function() {
			preview.src = reader.result;
			preview.style.display = 'block';
		}

		if (file) {
			reader.readAsDataURL(file);
		} else {
			preview.src = '';
			preview.style.display = 'none';
		}
	}
	$(function() {
		//Initialize Select2 Elements
		$('.select2').select2()
	});
</script>