<div class="content-wrapper">
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-sm-6">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="<?= base_url('statistik') ?>">Dashboard</a></li>
						<li class="breadcrumb-item"><a href="<?= base_url('datasantri') ?>">Data Santri</a></li>
						<li class="breadcrumb-item active">Detail Data</li>
					</ol>
				</div>
			</div>
		</div>
	</div>

	<section class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-md-12" style="padding: 8px;">
					<div class="card card-default">
						<div class="card-header">
							<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;color: #007bff; margin-block: 15px;">
								Detail Data Santri
							</h3>
							<button type="submit" class="btn btn-block btn-danger btn-sm" style="width: 34px; float: inline-end; margin-block: 11px; margin-left: 4px;">
								<i class="fas fa-file-pdf"></i>
							</button>
							<button type="submit" class="btn btn-block btn-success btn-sm" style="width: 34px; float: inline-end;margin-block: 11px; margin-left: 4px;">
								<i class="fas fa-file-excel"></i>
							</button>
							<button class="btn btn-block btn-primary btn-sm" style="width: 34px;margin-bottom: -36px;float: inline-end;margin-block: 11px;">
								<i class="fas fa-print"></i>
							</button>
						</div>
					</div>

					<div class="callout callout-danger">
						<div class="card-header">
							<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;">
								Detail Santri
							</h3>
						</div>
						<div class="card-body">
							<dl class="row">
								<dt class="col-sm-3">Nama </dt>
								<dd class="col-sm-8">: <?= $tablesantri['nama']; ?></dd>
								<dt class="col-sm-3">NISM</dt>
								<dd class="col-sm-8">: <?= $tablesantri['nism']; ?></dd>
								<dt class="col-sm-3">NISN</dt>
								<dd class="col-sm-8">: <?= $tablesantri['nisn']; ?></dd>
								<dt class="col-sm-3">NIK</dt>
								<dd class="col-sm-8">: <?= $tablesantri['nik']; ?></dd>
								<dt class="col-sm-3">Tempat Lahir</dt>
								<dd class="col-sm-8">: <?= $tablesantri['tempat_ttl']; ?></dd>
								<dt class="col-sm-3">Tanggal Lahir</dt>
								<dd class="col-sm-8">: <?= $tablesantri['tanggal_ttl']; ?></dd>
								<dt class="col-sm-3">Tahun Masuk/Angkatan</dt>
								<dd class="col-sm-8">: <?= $tablesantri['tahun_masuk']; ?></dd>
								<dt class="col-sm-3">Jenis Kelamin</dt>
								<dd class="col-sm-8">: <?= $tablesantri['jenis_kelamin']; ?></dd>
								<dt class="col-sm-3">Hobi</dt>
								<dd class="col-sm-8">: <?= $tablesantri['hobi']; ?></dd>
								<dt class="col-sm-3">cita_cita</dt>
								<dd class="col-sm-8">: <?= $tablesantri['cita_cita']; ?></dd>
								<dt class="col-sm-3">Kewarganegara</dt>
								<dd class="col-sm-8">: <?= $tablesantri['kewarganegara']; ?></dd>
								<dt class="col-sm-3">Kebutuhan khusus</dt>
								<dd class="col-sm-8">: <?= $tablesantri['kebutuhan_khusus']; ?></dd>
								<dt class="col-sm-3">Setatus Rumah</dt>
								<dd class="col-sm-8">: <?= $tablesantri['setatus_rumah']; ?></dd>
								<dt class="col-sm-3">Setatus Mukim</dt>
								<dd class="col-sm-8">: <?= $tablesantri['status_mukim']; ?></dd>
								<dt class="col-sm-3">Foto / Profile</dt>
								<dd class="col-sm-8">
									<img src="<?= $tablesantri['profile']; ?>">
								</dd>
							</dl>

						</div>
					</div>
					<div class="callout callout-info">
						<div class="card-header">
							<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;">
								Detail Ayah
							</h3>
						</div>
						<div class="card-body">
							<dl class="row">
								<dt class="col-sm-3">No.KK</dt>
								<dd class="col-sm-8">: <?= $tablesantri['no_kk']; ?></dd>
								<dt class="col-sm-3">NIK Ayah</dt>
								<dd class="col-sm-8">: <?= $tablesantri['nik_ayah']; ?></dd>
								<dt class="col-sm-3">Nama Ayah</dt>
								<dd class="col-sm-8">: <?= $tablesantri['nama_ayah']; ?></dd>
								<dt class="col-sm-3">Pekerjaan Ayah</dt>
								<dd class="col-sm-8">: <?= $tablesantri['pekerjaan_ayah']; ?></dd>
								<dt class="col-sm-3">Pendidikan Ayah</dt>
								<dd class="col-sm-8">: <?= $tablesantri['pendidikan_ayah']; ?></dd>
								<dt class="col-sm-3">Telp Ayah</dt>
								<dd class="col-sm-8">: <?= $tablesantri['telp_ayah']; ?></dd>
								<dt class="col-sm-3">Rata-rata Penghasilan</dt>
								<dd class="col-sm-8">: <?= $tablesantri['rata_penghasilan_ayah']; ?></dd>
							</dl>
						</div>
					</div>
					<div class="callout callout-warning">
						<div class="card-header">
							<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;">
								Detail Ibu
							</h3>
						</div>
						<div class="card-body">
							<dl class="row">
								<dt class="col-sm-3">NIK Ibu</dt>
								<dd class="col-sm-8">: <?= $tablesantri['nik_ibu']; ?></dd>
								<dt class="col-sm-3">Nama Ibu</dt>
								<dd class="col-sm-8">: <?= $tablesantri['nama_ibu']; ?></dd>
								<dt class="col-sm-3">Pekerjaan Ibu</dt>
								<dd class="col-sm-8">: <?= $tablesantri['pekerjaan_ibu']; ?></dd>
								<dt class="col-sm-3">Pendidikan Ibu</dt>
								<dd class="col-sm-8">: <?= $tablesantri['pendidikan_ibu']; ?></dd>
								<dt class="col-sm-3">Telp Ibu</dt>
								<dd class="col-sm-8">: <?= $tablesantri['telp_ibu']; ?></dd>
							</dl>
						</div>
					</div>
					<div class="callout callout-success">
						<div class="card-header">
							<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;">
								Detail Wali
							</h3>
						</div>
						<div class="card-body">
							<dl class="row">
								<dt class="col-sm-3">Hubungan Wali</dt>
								<dd class="col-sm-8">: <?= $tablesantri['hubungan_wali']; ?></dd>
								<dt class="col-sm-3">NIK Wali</dt>
								<dd class="col-sm-8">: <?= $tablesantri['nik_wali']; ?></dd>
								<dt class="col-sm-3">Nama Wali</dt>
								<dd class="col-sm-8">: <?= $tablesantri['nama_wali']; ?></dd>
								<dt class="col-sm-3">Pekerjaan Wali</dt>
								<dd class="col-sm-8">: <?= $tablesantri['pekerjaan_wali']; ?></dd>
								<dt class="col-sm-3">Rata-rata Penghasilan</dt>
								<dd class="col-sm-8">: <?= $tablesantri['rata_penghasilan_wali']; ?></dd>
							</dl>
						</div>
					</div>
					<div class="callout callout-info">
						<div class="card-header">
							<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;">
								Detail Alamat
							</h3>
						</div>
						<div class="card-body">
							<dl class="row">
								<dt class="col-sm-3">Alamat Rumah</dt>
								<dd class="col-sm-8">: <?= $tablesantri['alamat_rumah']; ?></dd>
								<dt class="col-sm-3">RT/RW</dt>
								<dd class="col-sm-8">: <?= $tablesantri['rt_rw']; ?></dd>
								<dt class="col-sm-3">Provinsi</dt>
								<dd class="col-sm-8">: <?= $tablesantri['propinsi']; ?></dd>
								<dt class="col-sm-3">Kabupaten/Kota</dt>
								<dd class="col-sm-8">: <?= $tablesantri['kabupaten_kota']; ?></dd>
								<dt class="col-sm-3">Kecamatan</dt>
								<dd class="col-sm-8">: <?= $tablesantri['kecamatan']; ?></dd>
								<dt class="col-sm-3">Kode Pos</dt>
								<dd class="col-sm-8">: <?= $tablesantri['kode_pos']; ?></dd>
							</dl>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<a id="back-to-top" href="<?= base_url('data_santri/detail_santri/') ?>" class="btn btn-primary back-to-top" role="button" aria-label="Scroll to top">
		<i class="fas fa-chevron-up"></i>
	</a>
</div>