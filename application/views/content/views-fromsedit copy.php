<div class="content-wrapper">
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-sm-6">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="<?= base_url('statistik') ?>">Dashboard</a></li>
						<li class="breadcrumb-item"><a href="<?= base_url('datasantri') ?>">Data Santri</a></li>
						<li class="breadcrumb-item active">Edit Data</li>
					</ol>
				</div>
			</div>
		</div>
	</div>

	<section class="content">
		<div class="container-fluid">
			<form method="post" action="<?= base_url('data_santri/update'); ?>">
				<div class="row">
					<!-- Edit data santri -->
					<section class="col-lg-6 connectedSortable">
						<div class="card">
							<div class="card-header border-0">
								<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;color: #007bff;">
									<i class="fas fa-pencil-alt"></i>
									Edit Data Santri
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
													<input type="text" class="form-control" name="nama" id="textInput1" value="<?= $record['nama']; ?>" oninput="validateText('textInput1')">
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar nama sesuai KK dan lain-lain .</small>
											</div>

											<div class="form-group">
												<label>NISM</label>
												<div class="input-group">
													<input type="text" class="form-control" name="nism" id="angkaInput1" value="<?= $record['nism']; ?>" oninput="validateAngka('angkaInput1')">
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar NISM (Nomor Induk Siswa Madrasah) sesuai rapor madrasah anda (bila ada).</small>
											</div>

											<div class="form-group">
												<label>NISN</label>
												<div class="input-group">
													<input type="text" class="form-control" name="nisn" id="angkaInput2" value="<?= $record['nisn']; ?>" oninput="validateAngka('angkaInput2')">
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar NISN (Nomor Induk Siswa Nasional) sesuai rapor siswa/e-rapot Anda.</small>
											</div>

											<div class="form-group">
												<label>NIK</label>
												<div class="input-group">
													<input type="text" class="form-control" name="nik" id="angkaInput3" value="<?= $record['nik']; ?>" oninput="validateAngka('angkaInput3')">
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar NIK sesuai KK Anda.</small>
											</div>

											<div class="form-group">
												<label>Tempat/Tanggal Lahir</label>
												<div class="input-group">
													<div class="col-sm-6">
														<input type="text" class="form-control" name="tempat_ttl" id="textInput2" value="<?= $record['tempat_ttl']; ?>" oninput="validateText('textInput2')" required>
														<small id="nikHelp" class="form-text text-muted">Isi tempat lahir dan tanggal anda sesuai akte kelahiran Anda .</small>
													</div>
													<div class="col-sm-6">
														<input type="date" class="form-control" name="tanggal_ttl" value="<?= $record['tanggal_ttl']; ?>" required>
													</div>
												</div>
											</div>
											<div class="form-group">
												<label>Tahun Masuk/Angkatan</label>
												<div class="input-group">
													<select class="custom-select" name="tahun_masuk">
														<option selected disabled> -- Pilih Tahun Masuk --</option>
														<option value="2023" <?= ($record['tahun_masuk'] == '2023') ? 'selected' : ''; ?>>
															2023
														</option>
														<option value="2024" <?= ($record['tahun_masuk'] == '2024') ? 'selected' : ''; ?>>
															2024
														</option>
														<option value="2025" <?= ($record['tahun_masuk'] == '2025') ? 'selected' : ''; ?>>
															2025
														</option>
														<option value="2026" <?= ($record['tahun_masuk'] == '2026') ? 'selected' : ''; ?>>
															2026
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih tahun masuk berdasakan tahun anda masuk/daftar.</small>
											</div>

											<div class="form-group">
												<label>Jenis Kelamin</label>
												<div class="input-group">
													<select class="custom-select" aria-label="Default select example" name="jenis_kelamin">
														<option selected disabled> -- Pilih Jenis Kelamin --</option>
														<option value="Laki Laki" <?= ($record['jenis_kelamin'] == 'Laki Laki') ? 'selected' : ''; ?>>
															Laki Laki
														</option>
														<option value="Perempuan" <?= ($record['jenis_kelamin'] == 'Perempuan') ? 'selected' : ''; ?>>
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
														<option selected disabled> -- Pilih Hobi --</option>
														<option value="Memasak" <?= ($record['hobi'] == 'Memasak') ? 'selected' : ''; ?>>
															Memasak
														</option>
														<option value="Olahraga" <?= ($record['hobi'] == 'Olahraga') ? 'selected' : ''; ?>>
															Olahraga
														</option>
														<option value="Membaca" <?= ($record['hobi'] == 'Membaca') ? 'selected' : ''; ?>>
															Membaca
														</option>
														<option value="Musik" <?= ($record['hobi'] == 'Musik') ? 'selected' : ''; ?>>
															Musik
														</option>
														<option value="Menulis" <?= ($record['hobi'] == 'Menulis') ? 'selected' : ''; ?>>
															Menulis
														</option>
														<option value="Berkebun" <?= ($record['hobi'] == 'Berkebun') ? 'selected' : ''; ?>>
															Berkebun
														</option>
														<option value="Fotografi" <?= ($record['hobi'] == 'Fotografi') ? 'selected' : ''; ?>>
															Fotografi
														</option>
														<option value="Traveling" <?= ($record['hobi'] == 'Traveling') ? 'selected' : ''; ?>>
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
														<option selected disabled> -- Pilih Cita-cita --</option>
														<option value="Dokter" <?= ($record['cita_cita'] == 'Dokter') ? 'selected' : ''; ?>>
															Menjadi Dokter
														</option>
														<option value="Insinyur" <?= ($record['cita_cita'] == 'Insinyur') ? 'selected' : ''; ?>>
															Menjadi Insinyur
														</option>
														<option value="Pengusaha" <?= ($record['cita_cita'] == 'Pengusaha') ? 'selected' : ''; ?>>
															Menjadi Pengusaha
														</option>
														<option value="Ilmuwan" <?= ($record['cita_cita'] == 'Ilmuwan') ? 'selected' : ''; ?>>
															Menjadi Ilmuwan
														</option>
														<option value="Seniman" <?= ($record['cita_cita'] == 'Seniman') ? 'selected' : ''; ?>>
															Menjadi Seniman
														</option>
														<option value="Guru" <?= ($record['cita_cita'] == 'Guru') ? 'selected' : ''; ?>>
															Menjadi Guru
														</option>
														<option value="Atlet" <?= ($record['cita_cita'] == 'Atlet') ? 'selected' : ''; ?>>
															Menjadi Atlet
														</option>
														<option value="Teknisi" <?= ($record['cita_cita'] == 'Teknisi') ? 'selected' : ''; ?>>
															Menjadi Teknisi
														</option>
														<option value="Pilot" <?= ($record['cita_cita'] == 'Pilot') ? 'selected' : ''; ?>>
															Menjadi Pilot
														</option>
														<option value="Desainer" <?= ($record['cita_cita'] == 'Desainer') ? 'selected' : ''; ?>>
															Menjadi Desainer
														</option>
														<option value="Penulis" <?= ($record['cita_cita'] == 'Penulis') ? 'selected' : ''; ?>>
															Menjadi Penulis
														</option>
														<option value="Koki" <?= ($record['cita_cita'] == 'Koki') ? 'selected' : ''; ?>>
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
														<option selected disabled> -- Pilih Kewarganegaraan --</option>
														<option value="Indonesia" <?= ($record['kewarganegara'] == 'Indonesia') ? 'selected' : ''; ?>>
															Indonesia
														</option>
														<option value="Malaysia" <?= ($record['kewarganegara'] == 'Malaysia') ? 'selected' : ''; ?>>
															Malaysia
														</option>
														<option value="Singapura" <?= ($record['kewarganegara'] == 'Singapura') ? 'selected' : ''; ?>>
															Singapura
														</option>
														<option value="Brunei" <?= ($record['kewarganegara'] == 'Brunei') ? 'selected' : ''; ?>>
															Brunei
														</option>
														<option value="Thailand" <?= ($record['kewarganegara'] == 'Thailand') ? 'selected' : ''; ?>>
															Thailand
														</option>
														<option value="Filipina" <?= ($record['kewarganegara'] == 'Filipina') ? 'selected' : ''; ?>>
															Filipina
														</option>
														<option value="Vietnam" <?= ($record['kewarganegara'] == 'Vietnam') ? 'selected' : ''; ?>>
															Vietnam
														</option>
														<option value="Myanmar" <?= ($record['kewarganegara'] == 'Myanmar') ? 'selected' : ''; ?>>
															Myanmar
														</option>
														<option value="Laos" <?= ($record['kewarganegara'] == 'Laos') ? 'selected' : ''; ?>>
															Laos
														</option>
														<option value="Kamboja" <?= ($record['kewarganegara'] == 'Kamboja') ? 'selected' : ''; ?>>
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
														<option selected disabled> -- Pilih Kebeutuhan Khusus --</option>
														<option value="Tidak_ada" <?= ($record['kebutuhan_khusus'] == 'Tidak_ada') ? 'selected' : ''; ?>>
															Tidak Ada
														</option>
														<option value="Tunagrahita" <?= ($record['kebutuhan_khusus'] == 'Tunagrahita') ? 'selected' : ''; ?>>
															Tunagrahita
														</option>
														<option value="Tunarungu" <?= ($record['kebutuhan_khusus'] == 'Tunarungu') ? 'selected' : ''; ?>>
															Tunarungu
														</option>
														<option value="Tunadaksa" <?= ($record['kebutuhan_khusus'] == 'Tunadaksa') ? 'selected' : ''; ?>>
															Tunadaksa
														</option>
														<option value="Tunalaras" <?= ($record['kebutuhan_khusus'] == 'Tunalaras') ? 'selected' : ''; ?>>
															Tunalaras
														</option>
														<option value="Tunawicara" <?= ($record['kebutuhan_khusus'] == 'Tunawicara') ? 'selected' : ''; ?>>
															Tunawicara
														</option>
														<option value="Buta_warna" <?= ($record['kebutuhan_khusus'] == 'Buta_warna') ? 'selected' : ''; ?>>
															Buta Warna
														</option>
														<option value="Autisme" <?= ($record['kebutuhan_khusus'] == 'Autisme') ? 'selected' : ''; ?>>
															Autisme
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar kebutuhan khusus sesuai kebutuhan Anda.</small>
											</div>
											<div class="form-group">
												<label>Setatus Rumah</label>
												<div class="input-group">
													<select class="custom-select" name="setatus_rumah">
														<option selected disabled> -- Pilih Setatus Rumah--</option>
														<option value="Milik_sendiri" <?= ($record['setatus_rumah'] == 'Milik_sendiri') ? 'selected' : ''; ?>>
															Milik Sendiri
														</option>
														<option value="Sewa" <?= ($record['setatus_rumah'] == 'Sewa') ? 'selected' : ''; ?>>
															Sewa
														</option>
														<option value="Kontrak" <?= ($record['setatus_rumah'] == 'Kontrak') ? 'selected' : ''; ?>>
															Kontrak
														</option>
														<option value="Tinggal_bersama_orang_tua" <?= ($record['setatus_rumah'] == 'Tinggal_bersama_orang_tua') ? 'selected' : ''; ?>>
															Tinggal Bersama Orang Tua
														</option>
														<option value="Lainnya" <?= ($record['setatus_rumah'] == 'Lainnya') ? 'selected' : ''; ?>>
															Lainnya
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar setatus rumah sesuai setatus rumah anda sekarang.</small>
											</div>
											<div class="form-group">
												<label>Setatus Mukim</label>
												<div class="input-group">
													<select class="custom-select" name="status_mukim">
														<option selected disabled> -- Pilih Setatus Mukim --</option>
														<option value="Tetap" <?= ($record['status_mukim'] == 'Tetap') ? 'selected' : ''; ?>>
															Tetap
														</option>
														<option value="Sementara" <?= ($record['status_mukim'] == 'Sementara') ? 'selected' : ''; ?>>
															Sementara
														</option>
														<option value="Pindah" <?= ($record['status_mukim'] == 'Pindah') ? 'selected' : ''; ?>>
															Pindah
														</option>
														<option value="Lainnya" <?= ($record['status_mukim'] == 'Lainnya') ? 'selected' : ''; ?>>
															Lainnya
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar setatus mukim sesuai setatus mukim anda sekarang.</small>
											</div>
											<div class="form-group">
												<label for="photo">Foto:</label>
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
					<!-- End edit data santri -->

					<!-- Edit data ayah -->
					<section class="col-lg-6 connectedSortable">
						<div class="card">
							<div class="card-header border-0">
								<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;color: #007bff;">
									<i class="fas fa-pencil-alt"></i>
									Edit Data Ayah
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
													<input type="text" class="form-control" name="no_kk" id="angkaInput6" value="<?= $record['no_kk']; ?>" oninput="validateAngka('angkaInput6')" required>
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar No.KK sesui No.KK di (Kartu Keluarga) .</small>
											</div>

											<div class="form-group">
												<label>NIK Ayah</label>
												<div class="input-group">
													<input type="text" class="form-control" id="angkaInput5" name="nik_ayah" value="<?= $record['nik_ayah']; ?>" oninput="validateAngka('angkaInput5')" required>
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar NIK ayah sesui NIK ayah di (Kartu Keluarga) .</small>
											</div>

											<div class="form-group">
												<label>Nama Ayah</label>
												<div class="input-group">
													<input type="text" class="form-control" id="textInput3" name="nama_ayah" value="<?= $record['nama_ayah']; ?>" oninput="validateText('textInput3')" required>
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar nama ayah sesuai (Kartu Keluarga) .</small>
											</div>

											<div class="form-group">
												<label>Pekerjaan Ayah</label>
												<div class="input-group">
													<select class="custom-select" name="pekerjaan_ayah">
														<option selected disabled> -- Pilih Pekerjaan Ayah --</option>
														<option value="Pegawai Kantor" <?= ($record['pekerjaan_ayah'] == 'Pegawai Kantor') ? 'selected' : ''; ?>>
															Pegawai Kantor
														</option>
														<option value="Wiraswasta" <?= ($record['pekerjaan_ayah'] == 'Wiraswasta') ? 'selected' : ''; ?>>
															Wiraswasta
														</option>
														<option value="Petani" <?= ($record['pekerjaan_ayah'] == 'Petani') ? 'selected' : ''; ?>>
															Petani
														</option>
														<option value="Pengusaha" <?= ($record['pekerjaan_ayah'] == 'Pengusaha') ? 'selected' : ''; ?>>
															Pengusaha
														</option>
														<option value="PNS" <?= ($record['pekerjaan_ayah'] == 'PNS') ? 'selected' : ''; ?>>
															PNS
														</option>
														<option value="TNI/Polri" <?= ($record['pekerjaan_ayah'] == 'TNI/Polri') ? 'selected' : ''; ?>>
															TNI/Polri
														</option>
														<option value="Buruh" <?= ($record['pekerjaan_ayah'] == 'Buruh') ? 'selected' : ''; ?>>
															Buruh
														</option>
														<option value="Guru/Dosen" <?= ($record['pekerjaan_ayah'] == 'Guru/Dosen') ? 'selected' : ''; ?>>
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
														<option selected disabled> -- Pilih Pendidikan Ayah --</option>
														<option value="SD" <?= ($record['pendidikan_ayah'] == 'SD') ? 'selected' : ''; ?>>
															SD
														</option>
														<option value="SMP" <?= ($record['pendidikan_ayah'] == 'SMP') ? 'selected' : ''; ?>>
															SMP
														</option>
														<option value="SMA/SMK" <?= ($record['pendidikan_ayah'] == 'SMA/SMK') ? 'selected' : ''; ?>>
															SMA/SMK
														</option>
														<option value="Diploma" <?= ($record['pendidikan_ayah'] == 'Diploma') ? 'selected' : ''; ?>>
															Diploma
														</option>
														<option value="Sarjana (S1)" <?= ($record['pendidikan_ayah'] == 'Sarjana (S1)') ? 'selected' : ''; ?>>
															Sarjana (S1)
														</option>
														<option value="Magister (S2)" <?= ($record['pendidikan_ayah'] == 'Magister (S2)') ? 'selected' : ''; ?>>
															Magister (S2)
														</option>
														<option value="Doktor (S3)" <?= ($record['pendidikan_ayah'] == 'Doktor (S3)') ? 'selected' : ''; ?>>
															Doktor (S3)
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar pendidikan ayah sesuai (Pendidikan Yang Sekarang).</small>
											</div>

											<div class="form-group">
												<label>Telp Ayah</label>
												<div class="input-group">
													<input type="text" class="form-control" id="angkaInput12" name="telp_ayah" value="<?= $record['telp_ayah']; ?>" oninput="validateAngka('angkaInput12')" required>
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar nomor telephone yang aktif .</small>
											</div>
											<div class="form-group">
												<label>Rata-rata Penghasilan</label>
												<div class="input-group">
													<select class="custom-select" name="rata_penghasilan_ayah">
														<option selected disabled> -- Pilih Rata Penghasilan --</option>
														<option value="Kurang dari 1 Juta" <?= ($record['rata_penghasilan_ayah'] == 'Kurang dari 1 Juta') ? 'selected' : ''; ?>>
															Kurang dari 1 Juta
														</option>
														<option value="1 Juta - 3 Juta" <?= ($record['rata_penghasilan_ayah'] == '1 Juta - 3 Juta') ? 'selected' : ''; ?>>
															1 Juta - 3 Juta
														</option>
														<option value="3 Juta - 5 Juta" <?= ($record['rata_penghasilan_ayah'] == '3 Juta - 5 Juta') ? 'selected' : ''; ?>>
															3 Juta - 5 Juta
														</option>
														<option value="5 Juta - 10 Juta" <?= ($record['rata_penghasilan_ayah'] == '5 Juta - 10 Juta') ? 'selected' : ''; ?>>
															5 Juta - 10 Juta
														</option>
														<option value="Lebih dari 10 Juta" <?= ($record['rata_penghasilan_ayah'] == 'Lebih dari 10 Juta') ? 'selected' : ''; ?>>
															Lebih dari 10 Juta
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar rata penghasilan ayah .</small>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>
					<!-- End edit data ayah -->

					<!-- Edit data ibu -->
					<section class="col-lg-6 connectedSortable">
						<div class="card">
							<div class="card-header border-0">
								<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;color: #007bff;">
									<i class="fas fa-pencil-alt"></i>
									Edit Data Ibu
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
													<input type="text" class="form-control" name="nik_ibu" id="angkaInput7" value="<?= $record['nik_ibu']; ?>" oninput="validateAngka('angkaInput7')" required>
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar NIK sesui di (Kartu Keluarga) .</small>
											</div>

											<div class="form-group">
												<label>Nama Ibu</label>
												<div class="input-group">
													<input type="text" class="form-control" name="nama_ibu" id="textInput4" value="<?= $record['nama_ibu']; ?>" oninput="validateText('textInput4')" required>
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar NIK sesui di (Kartu Keluarga) .</small>
											</div>

											<div class="form-group">
												<label>Pekerjaan Ibu</label>
												<div class="input-group">
													<select class="custom-select" name="pekerjaan_ibu">
														<option selected disabled> -- Pilih Pekerjaan Ibu --</option>
														<option value="Ibu Rumah Tangga" <?= ($record['pekerjaan_ibu'] == 'Ibu Rumah Tangga') ? 'selected' : ''; ?>>
															Ibu Rumah Tangga
														</option>
														<option value="Pegawai Kantor" <?= ($record['pekerjaan_ibu'] == 'Pegawai Kantor') ? 'selected' : ''; ?>>
															Pegawai Kantor
														</option>
														<option value="Wiraswasta" <?= ($record['pekerjaan_ibu'] == 'Wiraswasta') ? 'selected' : ''; ?>>
															Wiraswasta
														</option>
														<option value="Petani" <?= ($record['pekerjaan_ibu'] == 'Petani') ? 'selected' : ''; ?>>
															Petani
														</option>
														<option value="Pengusaha" <?= ($record['pekerjaan_ibu'] == 'Pengusaha') ? 'selected' : ''; ?>>
															Pengusaha
														</option>
														<option value="PNS" <?= ($record['pekerjaan_ibu'] == 'PNS') ? 'selected' : ''; ?>>
															PNS
														</option>
														<option value="TNI/Polri" <?= ($record['pekerjaan_ibu'] == 'TNI/Polri') ? 'selected' : ''; ?>>
															TNI/Polri
														</option>
														<option value="Buruh" <?= ($record['pekerjaan_ibu'] == 'Buruh') ? 'selected' : ''; ?>>
															Buruh
														</option>
														<option value="Guru/Dosen" <?= ($record['pekerjaan_ibu'] == 'Guru/Dosen') ? 'selected' : ''; ?>>
															Guru/Dosen
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar pekerjaan ibu sesuai (Pekerjaan Yang Sekarang).</small>
											</div>

											<div class="form-group">
												<label>Pendidikan Ibu</label>
												<div class="input-group">
													<select class="custom-select" name="pendidikan_ibu">
														<option selected disabled> -- Pilih Pendidikan Ibu --</option>
														<option value="Tidak Sekolah" <?= ($record['pendidikan_ibu'] == 'Tidak Sekolah') ? 'selected' : ''; ?>>
															Tidak Sekolah
														</option>
														<option value="SD" <?= ($record['pendidikan_ibu'] == 'SD') ? 'selected' : ''; ?>>
															SD
														</option>
														<option value="SMP" <?= ($record['pendidikan_ibu'] == 'SMP') ? 'selected' : ''; ?>>
															SMP
														</option>
														<option value="SMA/SMK" <?= ($record['pendidikan_ibu'] == 'SMA/SMK') ? 'selected' : ''; ?>>
															SMA/SMK
														</option>
														<option value="Diploma" <?= ($record['pendidikan_ibu'] == 'Diploma') ? 'selected' : ''; ?>>
															Diploma
														</option>
														<option value="Sarjana (S1)" <?= ($record['pendidikan_ibu'] == 'Sarjana (S1)') ? 'selected' : ''; ?>>
															Sarjana (S1)
														</option>
														<option value="Magister (S2)" <?= ($record['pendidikan_ibu'] == 'Magister (S2)') ? 'selected' : ''; ?>>
															Magister (S2)
														</option>
														<option value="Doktor (S3)" <?= ($record['pendidikan_ibu'] == 'Doktor (S3)') ? 'selected' : ''; ?>>
															Doktor (S3)
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar pendidikan sesuai (Pendidikan Yang Sekarang).</small>
											</div>
											<div class="form-group">
												<label>Telp Ibu</label>
												<div class="input-group">
													<input type="text" class="form-control" name="telp_ibu" id="angkaInput8" value="<?= $record['telp_ibu']; ?>" oninput="validateAngka('angkaInput8')" required>
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar nomor telephone yang aktif .</small>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>
					<!-- End data ibu -->

					<!-- Edit data wali -->
					<section class="col-lg-6 connectedSortable">
						<div class="card">
							<div class="card-header border-0">
								<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;color: #007bff;">
									<i class="fas fa-pencil-alt"></i>
									Edit Data Wali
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
												<label>Hubungan Wali</label>
												<div class="input-group">
													<select class="custom-select" name="hubungan_wali">
														<option selected disabled> -- Pilih Hubungan Wali --</option>
														<option value="Ayah Kandung" <?= ($record['hubungan_wali'] == 'Ayah Kandung') ? 'selected' : ''; ?>>
															Ayah Kandung
														</option>
														<option value="Ibu Kandung" <?= ($record['hubungan_wali'] == 'Ibu Kandung') ? 'selected' : ''; ?>>
															Ibu Kandung
														</option>
														<option value="Kakek" <?= ($record['hubungan_wali'] == 'Kakek') ? 'selected' : ''; ?>>
															Kakek
														</option>
														<option value="Nenek" <?= ($record['hubungan_wali'] == 'Nenek') ? 'selected' : ''; ?>>
															Nenek
														</option>
														<option value="Paman" <?= ($record['hubungan_wali'] == 'Paman') ? 'selected' : ''; ?>>
															Paman
														</option>
														<option value="Bibi" <?= ($record['hubungan_wali'] == 'Bibi') ? 'selected' : ''; ?>>
															Bibi
														</option>
														<option value="Lainnya" <?= ($record['hubungan_wali'] == 'Lainnya') ? 'selected' : ''; ?>>
															Lainnya
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar hubungan wali sesuai (Hubungan Yang Sekarang).</small>
											</div>

											<div class="form-group">
												<label>NIK Wali</label>
												<div class="input-group">
													<input type="text" class="form-control" name="nik_wali" id="angkaInput9" value="<?= $record['nik_wali']; ?>" oninput="validateAngka('angkaInput9')" required>
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar NIK wali sesuai KK Anda.</small>
											</div>

											<div class="form-group">
												<label>Nama Wali:</label>
												<div class="input-group">
													<input type="text" class="form-control" name="nama_wali" id="textInput5" value="<?= $record['nama_wali']; ?>" oninput="validateText('textInput5')" required>
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar Nama wali sesuai Nama yang ada di KK.</small>
											</div>

											<div class="form-group">
												<label>Pekerjaan Wali</label>
												<select class="custom-select" name="pekerjaan_wali">
													<option selected disabled> -- Pilih Pekerjaan Wali --</option>
													<option value="Pegawai Kantor" <?= ($record['pekerjaan_wali'] == 'Pegawai Kantor') ? 'selected' : ''; ?>>
														Pegawai Kantor
													</option>
													<option value="Wiraswasta" <?= ($record['pekerjaan_wali'] == 'Wiraswasta') ? 'selected' : ''; ?>>
														Wiraswasta
													</option>
													<option value="Petani" <?= ($record['pekerjaan_wali'] == 'Petani') ? 'selected' : ''; ?>>
														Petani
													</option>
													<option value="Pengusaha" <?= ($record['pekerjaan_wali'] == 'Pengusaha') ? 'selected' : ''; ?>>
														Pengusaha
													</option>
													<option value="PNS" <?= ($record['pekerjaan_wali'] == 'PNS') ? 'selected' : ''; ?>>
														PNS
													</option>
													<option value="TNI/Polri" <?= ($record['pekerjaan_wali'] == 'TNI/Polri') ? 'selected' : ''; ?>>
														TNI/Polri
													</option>
													<option value="Buruh" <?= ($record['pekerjaan_wali'] == 'Buruh') ? 'selected' : ''; ?>>
														Buruh
													</option>
													<option value="Guru/Dosen" <?= ($record['pekerjaan_wali'] == 'Guru/Dosen') ? 'selected' : ''; ?>>
														Guru/Dosen
													</option>
												</select>
											</div>
											<small id="nikHelp" class="form-text text-muted">Pilih dengan benar pekerjaan wali sesuai (Pekerjaan Yang Sekarang).</small>

											<div class="form-group">
												<label>Rata-rata Penghasilan:</label>
												<div class="input-group">
													<select class="custom-select" name="rata_penghasilan_wali">
														<option selected disabled> -- Pilih Penghasilan Wali --</option>
														<option value="Kurang dari 1 Juta" <?= ($record['rata_penghasilan_wali'] == 'Kurang dari 1 Juta') ? 'selected' : ''; ?>>
															Kurang dari 1 Juta
														</option>
														<option value="1 Juta - 3 Juta" <?= ($record['rata_penghasilan_wali'] == '1 Juta - 3 Juta') ? 'selected' : ''; ?>>
															1 Juta - 3 Juta
														</option>
														<option value="3 Juta - 5 Juta" <?= ($record['rata_penghasilan_wali'] == '3 Juta - 5 Juta') ? 'selected' : ''; ?>>
															3 Juta - 5 Juta
														</option>
														<option value="5 Juta - 10 Juta" <?= ($record['rata_penghasilan_wali'] == '5 Juta - 10 Juta') ? 'selected' : ''; ?>>
															5 Juta - 10 Juta
														</option>
														<option value="Lebih dari 10 Juta" <?= ($record['rata_penghasilan_wali'] == 'Lebih dari 10 Juta') ? 'selected' : ''; ?>>
															Lebih dari 10 Juta
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar penghasilan wali.</small>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>
					<!-- End data wali  -->

					<!-- Edit data alamat -->
					<section class="col-lg-6 connectedSortable">
						<div class="card">
							<div class="card-header border-0">
								<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;color: #007bff;">
									<i class="fas fa-pencil-alt"></i>
									Edit Data Alamat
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
												<label>Alamat Rumah</label>
												<div class="input-group">
													<input type="text" class="form-control" name="alamat_rumah" value="<?= $record['alamat_rumah']; ?>" required>
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar Alamat Rumah sesuai alamat Anda.</small>
											</div>

											<div class="form-group">
												<label>RT/RW</label>
												<div class="input-group">
													<input type="text" class="form-control" name="rt_rw" value="<?= $record['rt_rw']; ?>">
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar RT/RW sesuai alamat Anda.</small>
											</div>

											<div class="form-group">
												<label>Provinsi</label>
												<div class="input-group">
													<select class="custom-select" name="propinsi" id="provinsiSelect" onchange="updateKabupaten()">
														<option selected disabled> -- Pilih Provinsi --</option>
														<option value="Jawa Timur" <?= ($record['propinsi'] == 'Jawa Timur') ? 'selected' : ''; ?>>
															Jawa Timur
														</option>
														<option value="Jawa Tengah" <?= ($record['propinsi'] == 'Jawa Tengah') ? 'selected' : ''; ?>>
															Jawa Tengah
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar perovinsi Anda.</small>
											</div>

											<div class="form-group">
												<label>Kabupaten/Kota</label>
												<select class="custom-select" name="kabupaten_kota" id="kabupatenKotaSelect" onchange="updateKecamatan()">
													<option selected disabled> -- Pilih Kabupaten/Kota --</option>
													<option value="<?= $record['kabupaten_kota']; ?>">
														<?= $record['kabupaten_kota']; ?>
													</option>
												</select>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar kabupaten/kota Anda.</small>
											</div>

											<div class="form-group">
												<label>Kecamatan</label>
												<div class="input-group">
													<select class="custom-select" name="kecamatan" id="kecamatanSelect">
														<option value="<?= $record['kecamatan']; ?>">
															<?= $record['kecamatan']; ?>
														</option>
														<!-- Opsi kecamatan akan diisi melalui JavaScript -->
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar kecamatan Anda.</small>
											</div>

											<div class="form-group">
												<label>Kode Pos</label>
												<div class="input-group">
													<input type="text" class="form-control" name="kode_pos" value="<?= $record['kode_pos']; ?>">
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>
					<!-- End edit data alamat -->

					<!-- button tambah close -->
					<div class="row">
						<div class="col-md-12" style="padding: 16px;">
							<input type="hidden" name="id" value="<?= $record['id']; ?>">
							<button type="submit" class="btn btn-success" style="float: right"><i class="fas fa-edit"></i>
								Update
							</button>
							<a href="<?= base_url('data_santri') ?>">
								<button type="button" class="btn btn-secondary"></i>
									Cancel
								</button>
							</a>
						</div>
					</div>
					<!-- End button tambah close -->
				</div>
			</form>
		</div>
	</section>
</div>

<script>

	/*	Validasi input text */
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


	/*	Validasi input Angka */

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
</script>