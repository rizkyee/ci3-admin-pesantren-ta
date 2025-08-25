<?php
?>

<!--sidebar admin-->
<li class="nav-header">DASHBOARD</li>
<li class="nav-item">
    <a href="<?= base_url('statistik') ?>" class="nav-link <?= is_active_menu('statistik') ?>">
        <i class="nav-icon fas fa-chart-bar"></i>
        <p>Statistik dan data</p>
    </a>
</li>
<li class="nav-item">
    <a href="<?= base_url('tahun_akademik') ?>" class="nav-link <?= is_active_menu('tahun_akademik') ?>">
        <i class="nav-icon fas fa-calendar-alt"></i>
        <p>Tahun Akademik</p>
    </a>
</li>
<li class="nav-header">SANTRI</li>
<li class="nav-item">
	<a href="<?= base_url('data_santri') ?>" class="nav-link  <?= is_active_menu('data_santri') ?>">
		<i class="nav-icon fa fa-users"></i>
		<p>
			Data santri
		</p>
	</a>
</li>
<li class="nav-item">
	<a href="<?= base_url('buat_baru')?>" class="nav-link  <?= is_active_menu('buat_baru') ?>">
		<i class="nav-icon fas fa-user-plus"></i>
		<p>
			Buat baru
		</p>
	</a>
</li>
<!--<li class="nav-item">-->
<!--	<a href="pages/gallery.html" class="nav-link">-->
<!--		<i class="nav-icon fas fa-business-time"></i>-->
<!--		<p>-->
<!--			Absensi kehadiran santri-->
<!--		</p>-->
<!--	</a>-->
<!--</li>-->
<!--<li class="nav-header">CMS</li>-->
<!--<li class="nav-item">-->
<!--	<a href="pages/gallery.html" class="nav-link">-->
<!--		<i class="nav-icon fa fa-pen-square"></i>-->
<!--		<p>-->
<!--			Buat surat-->
<!--		</p>-->
<!--	</a>-->
<!--</li>-->
<!--<li class="nav-item">-->
<!--	<a href="pages/gallery.html" class="nav-link">-->
<!--		<i class="nav-icon fas fa-envelope-open"></i>-->
<!--		<p>-->
<!--			Surat masuk-->
<!--		</p>-->
<!--	</a>-->
<!--</li>-->
<!--<li class="nav-item">-->
<!--	<a href="pages/gallery.html" class="nav-link">-->
<!--		<i class="nav-icon fas fa-paper-plane"></i>-->
<!--		<p>-->
<!--			Surat keluar-->
<!--		</p>-->
<!--	</a>-->
<!--</li>-->
<li class="nav-header">PENDIDIK</li>
<li class="nav-item">
	<a href="<?= base_url('data_pendidik')?>" class="nav-link  <?= is_active_menu('data_pendidik') ?>">
		<i class="nav-icon fa fa-graduation-cap"></i>
		<p>
			Data pendidik
		</p>
	</a>
</li>
<li class="nav-header">AKADEMIK</li>
<li class="nav-item">
	<a href="<?= base_url('katalog_kitab') ?>" class="nav-link  <?= is_active_menu('katalog_kitab') ?>">
		<i class="nav-icon fas fa-book-open"></i>
		<p>
		Katalog Kitab
		</p>
	</a>
</li>
<!-- <li class="nav-item">
	<a href="pages/gallery.html" class="nav-link">
		<i class="nav-icon fas fa-school"></i>
		<p>
			Ruang Kelas
		</p>
	</a>
</li> -->
<!--<li class="nav-item">-->
<!--	<a href="pages/gallery.html" class="nav-link">-->
<!--		<i class="nav-icon fas fa-file-signature"></i>-->
<!--		<p>-->
<!--			Registrasi santri-->
<!--		</p>-->
<!--	</a>-->
<!--</li>-->
<li class="nav-item">
	<a href="<?= base_url('jadwal_diniyah')?>" class="nav-link <?= is_active_menu('jadwal_diniyah') ?>">
		<i class="nav-icon fas fa-quran"></i>
		<p>
			Jadwal diniyah
		</p>
	</a>
</li>
<!--<li class="nav-item">-->
<!--	<a href="pages/gallery.html" class="nav-link">-->
<!--		<i class="nav-icon fas fa-chart-pie"></i>-->
<!--		<p>-->
<!--			Rekapitulasi kehadiran-->
<!--		</p>-->
<!--	</a>-->
<!--</li>-->
<li class="nav-item">
<a href="<?= base_url('rekapitulasi_mengajar')?>" class="nav-link <?= is_active_menu('rekapitulasi_mengajar') ?>">
		<i class="nav-icon fas fa-chalkboard-teacher"></i>
		<p>
			Rekapitulasi mengajar
		</p>
	</a>
</li>
<li class="nav-header">SETTING APP</li>
<li class="nav-item">
<a href="<?= base_url('users')?>" class="nav-link <?= is_active_menu('users') ?>">
		<i class="nav-icon fas fa-user"></i>
		<p>
		Users
		</p>
	</a>
</li>
<br>
<br>
<!--end sidebar admin-->
