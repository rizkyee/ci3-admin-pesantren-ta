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
			<form method="post" action="<?= base_url('data_pendidik/fungsiTambahpendidik'); ?>">
				<div class="row">
					<section class="col-lg-6 connectedSortable">
						<div class="card">
							<div class="card-header border-0">
								<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;color: #007bff;">
									<i class="fas fa-pencil-alt"></i>
									Tambah Data Uztad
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
												<label>Satminkal</label>
												<div class="input-group">
													<select class="custom-select" name="satminkal">
														<option selected disabled> -- Pilih Satminkal --</option>
														<option value="NUR ANNAJIYAH">
															NUR ANNAJIYAH
														</option>
														<option value="Lainya">
															Lainnya
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar satmikal sesuai nama asrama/pondok sekarang.</small>
											</div>

											<div class="form-group">
												<label>Nama</label>
												<div class="input-group">
													<input type="text" class="form-control" name="nama" id="textInput3" oninput="validateText('textInput3')">
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar nama sesuai KK dan lain-lain .</small>
											</div>

											<div class="form-group">
												<label>Tempat/Tanggal Lahir</label>
												<div class="input-group">
													<div class="col-sm-6">
														<input type="text" class="form-control" name="tempat_ttl" id="textInput2" oninput="validateText('textInput2')" required>
														<small id="nikHelp" class="form-text text-muted">Isi tempat lahir dan tanggal anda .</small>
													</div>

													<div class="col-sm-6">
														<input type="date" class="form-control" name="ttl" required>
													</div>
												</div>
											</div>

											<div class="form-group">
												<label> Agama</label>
												<div class="input-group">
													<select class="custom-select" name="agama">
														<option selected disabled> -- Pilih Agama --</option>
														<option value="Keristen">
															Keristen
														</option>
														<option value="Islam">
															Islam
														</option>
														<option value="Hindu">
															Hindu
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar agama sesuai agama Anda.</small>
											</div>

											<div class="form-group">
												<label>No. Telp Rumah</label>
												<div class="input-group">
													<input type="text" class="form-control" name="no_tlp_rumah" id="angkaInput2" oninput="validateAngka('angkaInput2')">
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar no.telp rumah.</small>
											</div>
											<div class="form-group">
												<label>No.HP</label>
												<div class="input-group">
													<div class="input-group">
														<input type="text" class="form-control" name="no_tlp_hp" id="angkaInput3" oninput="validateAngka('angkaInput3')">
													</div>
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar nomor telephone.</small>
											</div>

											<div class="form-group">
												<label>Nama Ibu</label>
												<div class="input-group">
													<input type="text" class="form-control" name="nama_ibu" id="textInput4" oninput="validateText('textInput4')">
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar nama ibu Anda.</small>
											</div>

											<div class="form-group">
												<label>Pendidikan Terakhir</label>
												<div class="input-group">
													<select class="custom-select" name="pendidikan_terakhir">
														<option selected disabled> -- Pilih Pendidikan Terakhir --</option>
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
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar pendidikan ayah sesuai (Pendidikan Yang Terakhir).</small>
											</div>

											<div class="form-group">
												<label>NIK/Passport</label>
												<div class="input-group">
													<div class="input-group">
														<input type="text" class="form-control" name="nik_passport" id="angkaInput4" oninput="validateAngka('angkaInput4')">
													</div>
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar NIk/PASSPORT Anda.</small>
											</div>

											<div class="form-group">
												<label>Kode Guru</label>
												<div class="input-group">
													<input type="text" class="form-control" name="kode_guru">
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar code seperti (A-2, B-4) dan isikan angka dan huruf.</small>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>

					<section class="col-lg-6 connectedSortable">
						<div class="card">
							<div class="card-header border-0">
								<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;color: #007bff;">
									<i class="fas fa-pencil-alt"></i>
									Tambah Data Riwayat Keaktifan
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
												<label>Status Keaktifan</label>
												<div class="input-group">
													<select class="custom-select" name="status_keaktifan">
														<option selected disabled> -- Pilih Status Keaktifan --</option>
														<option value="Aktif">
															Aktif
														</option>
														<option value="Tidak Aktif">
															Tidak Aktif
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar status keaktifan Anda.</small>
											</div>

											<div class="form-group">
												<label>Tanggal Mulai Bertugas</label>
												<div class="input-group">
													<input type="date" class="form-control" name="tanggal_bertugas" required>
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar tanggal mulain bertugas sesuai anda mulai bertugas.</small>
											</div>

											<div class="form-group">
												<label> Status Kepegawaian</label>
												<div class="input-group">
													<select class="custom-select" class="form-select" name="status_kepegawaian">
														<option selected disabled> -- Pilih Status Kepegawaian --</option>
														<option value="PNS">
															PNS (Pegawai Negeri Sipil)
														</option>
														<option value="Non-PNS">
															Non-PNS (Non Pegawai Negeri Sipil)
														</option>
														<!-- Add more options as needed -->
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar status kepegawaian anda yang sekarang.</small>
											</div>
											<div class="form-group">
												<label> Status Penugasan</label>
												<div class="input-group">
													<select class="custom-select" class="form-select" name="status_penugasan">
														<option selected disabled> -- Pilih Status Penugasan --</option>
														<option value="Tugas Belajar">
															Tugas Belajar
														</option>
														<option value="Cuti">
															Cuti
														</option>
														<option value="Mutasi">
															Mutasi
														</option>
														<option value="Pensiun">
															Pensiun
														</option>
														<option value="Sementara Tidak Mengajar">
															Sementara Tidak Mengajar
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar status penugasan anda yang sekarang.</small>
											</div>
											<div class="form-group">
												<label> Tugas Utama</label>
												<div class="input-group">
													<select class="custom-select" class="form-select" name="tugas_utama">
														<option selected disabled> -- Pilih Tugas Utama --</option>
														<option value="Pengajaran Kitab Kuning">
															Pengajaran Kitab Kuning
														</option>
														<option value="Tafsir Al-Qur'an">
															Tafsir Al-Qur'an
														</option>
														<option value="Pembinaan Akhlak">
															Pembinaan Akhlak
														</option>
														<option value="Pendidikan Agama Islam">
															Pendidikan Agama Islam
														</option>
													</select>
												</div>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar tugas utama anda yang sekarang.</small>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>

					<section class="col-lg-6 connectedSortable">
						<div class="card">
							<div class="card-header border-0">
								<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;color: #007bff;">
									<i class="fas fa-pencil-alt"></i>
									Tambah Data Bank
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
												<label>No.Rekening</label>
												<div class="input-group">
													<input type="text" class="form-control" name="no_rekening" id="angkaInput5" oninput="validateAngka('angkaInput5')">
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar no rekening anda (Rekening yang aktif).</small>
											</div>
											<div class="form-group">
												<label>Nama Rekening</label>
												<div class="input-group">
													<input type="text" class="form-control" name="nama_rekening" id="textInput7" oninput="validateText('textInput7')">
												</div>
												<small id="nikHelp" class="form-text text-muted">Isi dengan benar nama rekening Anda.</small>
											</div>
											<div class="form-group">
												<label>Nama Bank</label>
												<select class="custom-select" name="nama_bank">
													<option selected disabled> -- Pilih Nama Bank --</option>
													<option value="Bank Mandiri">
														Bank Mandiri
													</option>
													<option value="BNI">
														Bank Negara Indonesia (BNI)
													</option>
													<option value="BRI">
														Bank Rakyat Indonesia (BRI)
													</option>
													<option value="BCA">
														Bank Central Asia (BCA)
													</option>
												</select>
												<small id="nikHelp" class="form-text text-muted">Pilih dengan benar nama bank Anda.</small>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>
				</div>
				<!-- Button tambah cancel -->
				<div class="row">
					<div class="col-md-12" style="padding: 27px;">
						<button type="submit" class="btn btn-success" style="float: right"><i class="fas fa-plus"></i>
							Tambah
						</button>
						<a href="<?= base_url('data_pendidik') ?>">
							<button type="button" class="btn btn-secondary"></i>
								Cancel
							</button>
						</a>
					</div>
				</div>
				<!-- End button tambah cancel -->
			</form>
	</section>
</div>


<script>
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
</script>