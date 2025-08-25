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
								Detail Data pendidik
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
								Detail Ustadz
							</h3>
						</div>
						<div class="card-body">
							<dl class="row">
								<dt class="col-sm-3">Satminkal </dt>
								<dd class="col-sm-8">: <?= $table_pendidik['satminkal']; ?></dd>
								<dt class="col-sm-3">Nama</dt>
								<dd class="col-sm-8">: <?= $table_pendidik['nama']; ?></dd>
								<dt class="col-sm-3">Tempat Lahir</dt>
								<dd class="col-sm-8">: <?= $table_pendidik['tempat_ttl']; ?></dd>
								<dt class="col-sm-3">Tanggal Lahir</dt>
								<dd class="col-sm-8">: <?= $table_pendidik['ttl']; ?></dd>
								<dt class="col-sm-3">Agama</dt>
								<dd class="col-sm-8">: <?= $table_pendidik['agama']; ?></dd>
								<dt class="col-sm-3">No.Telp Rumah</dt>
								<dd class="col-sm-8">: <?= $table_pendidik['no_tlp_rumah']; ?></dd>
								<dt class="col-sm-3">No.Telephone</dt>
								<dd class="col-sm-8">: <?= $table_pendidik['no_tlp_hp']; ?></dd>
								<dt class="col-sm-3">Nama Ibu</dt>
								<dd class="col-sm-8">: <?= $table_pendidik['nama_ibu']; ?></dd>
								<dt class="col-sm-3">Pendidikan Terakhir</dt>
								<dd class="col-sm-8">: <?= $table_pendidik['pendidikan_terakhir']; ?></dd>
								<dt class="col-sm-3">NIK/Passport</dt>
								<dd class="col-sm-8">: <?= $table_pendidik['nik_passport']; ?></dd>
								<dt class="col-sm-3">Kode Guru</dt>
								<dd class="col-sm-8">: <?= $table_pendidik['kode_guru']; ?></dd>
							</dl>

						</div>
					</div>
					<div class="callout callout-info">
						<div class="card-header">
							<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;">
								Detail Riwayat Keaktifan
							</h3>
						</div>
						<div class="card-body">
							<dl class="row">
								<dt class="col-sm-3">Status Keaktifan</dt>
								<dd class="col-sm-8">: <?= $table_pendidik['status_keaktifan']; ?></dd>
								<dt class="col-sm-3">Tanggal Mulai Bertugas</dt>
								<dd class="col-sm-8">: <?= $table_pendidik['tanggal_bertugas']; ?></dd>
								<dt class="col-sm-3">Status Kepegawaian</dt>
								<dd class="col-sm-8">: <?= $table_pendidik['status_kepegawaian']; ?></dd>
								<dt class="col-sm-3">Status Penugasan</dt>
								<dd class="col-sm-8">: <?= $table_pendidik['status_penugasan']; ?></dd>
								<dt class="col-sm-3">Tugas Utama</dt>
								<dd class="col-sm-8">: <?= $table_pendidik['tugas_utama']; ?></dd>
							</dl>
						</div>
					</div>
					<div class="callout callout-warning">
						<div class="card-header">
							<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;">
								Detail Bank
							</h3>
						</div>
						<div class="card-body">
							<dl class="row">
								<dt class="col-sm-3">No.Rekening</dt>
								<dd class="col-sm-8">: <?= $table_pendidik['no_rekening']; ?></dd>
								<dt class="col-sm-3">Nama Rekening</dt>
								<dd class="col-sm-8">: <?= $table_pendidik['nama_rekening']; ?></dd>
								<dt class="col-sm-3">Nama Bank</dt>
								<dd class="col-sm-8">: <?= $table_pendidik['nama_bank']; ?></dd>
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