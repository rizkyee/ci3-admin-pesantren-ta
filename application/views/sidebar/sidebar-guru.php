

<!--sidebar admin-->
<?php
if($this->session->userdata('user_status') == 'Tidak Aktif'){
	?>
	<li class="nav-header">DASHBOARD</li>
<li class="nav-item">
	<a href="<?= base_url('statistik') ?>" class="nav-link  <?= is_active_menu('statistik') ?>">
		<i class="nav-icon fas fa-chart-bar"></i>
		<p>Statistik dan data</p>
	</a>
</li>
<?php
}else {
	?>
<li class="nav-header">DASHBOARD</li>
<li class="nav-item">
	<a href="<?= base_url('statistik') ?>" class="nav-link  <?= is_active_menu('statistik') ?>">
		<i class="nav-icon fas fa-chart-bar"></i>
		<p>Statistik dan data</p>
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
	<li class="nav-header">ABSENSI</li>
<li class="nav-item">
	<a href="<?= base_url('jurnal_mengajar')?>" class="nav-link  <?= is_active_menu('jurnal_mengajar') ?>">
		<i class="nav-icon fa fa-book"></i>
		<p>
			Jurnal mengajar
		</p>
	</a>
</li>
<li class="nav-header">AKADEMIK</li>
<li class="nav-item">
	<a href="pages/gallery.html" class="nav-link">
		<i class="nav-icon fas fa-book-open"></i>
		<p>
		Katalog Kitab
		</p>
	</a>
</li>
<li class="nav-item">
	<a href="pages/gallery.html" class="nav-link">
		<i class="nav-icon fas fa-school"></i>
		<p>
			Kelas
		</p>
	</a>
</li>
<li class="nav-item">
	<a href="pages/gallery.html" class="nav-link">
		<i class="nav-icon fas fa-quran"></i>
		<p>
			Jadwal diniyah
		</p>
	</a>
</li>
<?php
}

?>




<!--end sidebar admin-->
