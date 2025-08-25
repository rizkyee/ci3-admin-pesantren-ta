<?php
?>
<div class="content-wrapper">
	<!--Navbar content-->
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-sm-6">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="<?= base_url('statistik') ?>">Akademik</a></li>
						<li class="breadcrumb-item active">Katalog kitab</li>
					</ol>
				</div>
			</div>
		</div>
	</div>

	<section class="content">
		<div class="container-fluid">
			<div class="col-md-12">
				<div class="row">
					<div class="card card-primary card-outline">
						<div class="card-header">
							<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;color: #007bff;">
								Katalog Kitab
							</h3>
						</div>
					</div>

					<div class="col-md-3">
						<div class="card">
							<div class="card-header">
								<h3 class="card-title">Jenis Kitab</h3>

								<div class="card-tools">
									<button type="button" class="btn btn-tool" data-card-widget="collapse">
										<i class="fas fa-minus"></i>
									</button>
								</div>
							</div>
							<div class="card-body p-0">
								<ul class="nav nav-pills flex-column">
									<li class="nav-item">
										<a id="navAllKitab" onclick="showData('allKitab')" class="nav-link" style="cursor: pointer;">
											ALL KITAB
										</a>
									</li>

									<li class="nav-item">
										<a id="navKitabFiqih" onclick="showData('kitabFiqih')" class="nav-link" style="cursor: pointer;">
											FIQIH
										</a>
									</li>
									<li class="nav-item">
										<a id="navKitabAkhlak" onclick="showData('kitabAkhlak')" class="nav-link" style="cursor: pointer;">
											AKHLAK
										</a>
									</li>
									<li class="nav-item">
										<a id="navKitabNahwu" onclick="showData('kitabNahwu')" class="nav-link" style="cursor: pointer;">
											NAHWU
										</a>
									</li>
									<li class="nav-item">
										<a id="navKitabTauhid" onclick="showData('kitabTauhid')" class="nav-link" style="cursor: pointer;">
											TAUHID
										</a>
									</li>

								</ul>
							</div>
							<!-- /.card-body -->
						</div>
					</div>
					<div class="col-md-9">
						<div class="card">
							<div class="card-header">
								<div class="card-tools">
									<button type="button" class="btn btn-tool" data-card-widget="collapse">
										<i class="fas fa-minus"></i>
									</button>
									<button type="button" class="btn btn-tool" data-card-widget="remove">
										<i class="fas fa-times"></i>
									</button>
								</div>
								<h3 class="card-title">Data Kitab</h3>

							</div>
							<div class="card-body">
								<div class="row">
									<div class="col-md-12">
										<!-- Menampilkan data setiap jenis kitab -->
										<!-- <div class="row"> -->
										<div id="allKitab" class="row" style="display: block;">
											<div class="row">
												<?php foreach ($semuakitab as $kitab) : ?>
													<div class="col-md-4">
														<div class="card card-widget widget-user">
															<div class="widget-user-header text-white" style="background-image: url('<?= base_url('assets/dist/img/' . $kitab['gambar_kitab']); ?>'); background-size: cover; background-repeat: no-repeat; background-position: center;">
																<h3 class="widget-user-username text-right" style="color: black; font-family: auto; margin-left: 70px;"><?= $kitab['judul_kitab']; ?></h3>
																<span style="color: <?= ($kitab['status'] == 'Aktif') ? 'green' : (($kitab['status'] == 'Segera Hadir') ? 'yellow' : 'red'); ?> ; float: inline-end;">
																	<?= ($kitab['status'] == 'Aktif') ? '<i class="fas fa-circle" style="color: green;"></i> Aktif' : (($kitab['status'] == 'Segera Hadir') ? '<i class="fas fa-circle" style="color: yellow;"></i> Segera Hadir' : '<i class="fas fa-circle" style="color: red;"></i> Tidak Aktif'); ?>
																</span>
															</div>
															<div class="card-footer" style="padding: 7px;">
																<div class="row">
																	<div class="col-sm-4" style="text-align: center; cursor: pointer; padding: 0px;">
																		<button type="button" class="btn btn-outline-secondary border-0" style="width: 100%;height: 100%;margin-block: 6px;">
																			<div class="description-block">
																				<h5 class="description-header">EDIT</h5>
																			</div>
																			<i class="fas fa-edit"></i>
																		</button>
																	</div>
																	<div class="col-sm-4" style="text-align: center; cursor: pointer; padding: 0px;">
																		<button type="button" class="btn btn-outline-secondary border-0" style="width: 100%;height: 100%;margin-block: 6px;">
																			<div class="description-block">
																				<h5 class="description-header">DELETE</h5>
																			</div>
																			<i class="far fa-trash-alt"></i>
																		</button>
																	</div>
																	<div class="col-sm-4" style="text-align: center; cursor: pointer; padding: 0px;">
																		<button type="button" class="btn btn-outline-secondary border-0" data-bs-toggle="modal" data-bs-target="#staticBackdrop" style="width: 100%;height: 100%;margin-block: 6px;">
																			<div class="description-block">
																				<h5 class="description-header">DETAIL</h5>
																			</div>
																			<i class="fas fa-eye"></i>
																		</button>
																	</div>
																</div>
															</div>
														</div>
													</div>
												<?php endforeach; ?>
											</div>
										</div>
										<div id="kitabFiqihData" class="row" style="display: none;">
											<div class="row">
												<?php foreach ($kitabFiqihData as $kitab) : ?>
													<div class="col-md-4">
														<div class="card card-widget widget-user">
															<div class="widget-user-header text-white" style="background-image: url('<?= base_url('assets/dist/img/' . $kitab['gambar_kitab']); ?>'); background-size: cover; background-repeat: no-repeat; background-position: center;">
																<h3 class="widget-user-username text-right" style="color: black; font-family: auto; margin-left: 70px;"><?= $kitab['judul_kitab']; ?></h3>
																<span style="color: <?= ($kitab['status'] == 'Aktif') ? 'green' : (($kitab['status'] == 'Segera Hadir') ? 'yellow' : 'red'); ?> ; float: inline-end;">
																	<?= ($kitab['status'] == 'Aktif') ? '<i class="fas fa-circle" style="color: green;"></i> Aktif' : (($kitab['status'] == 'Segera Hadir') ? '<i class="fas fa-circle" style="color: yellow;"></i> Segera Hadir' : '<i class="fas fa-circle" style="color: red;"></i> Tidak Aktif'); ?>
																</span>
															</div>
															<div class="card-footer" style="padding: 7px;">
																<div class="row">
																	<div class="col-sm-4" style="text-align: center; cursor: pointer; padding: 0px;">
																		<button type="button" class="btn btn-outline-secondary border-0" style="width: 100%;height: 100%;margin-block: 6px;">
																			<div class="description-block">
																				<h5 class="description-header">EDIT</h5>
																			</div>
																			<i class="fas fa-edit"></i>
																		</button>
																	</div>
																	<div class="col-sm-4" style="text-align: center; cursor: pointer; padding: 0px;">
																		<button type="button" class="btn btn-outline-secondary border-0" style="width: 100%;height: 100%;margin-block: 6px;">
																			<div class="description-block">
																				<h5 class="description-header">DELETE</h5>
																			</div>
																			<i class="far fa-trash-alt"></i>
																		</button>
																	</div>
																	<div class="col-sm-4" style="text-align: center; cursor: pointer; padding: 0px;">
																		<button type="button" class="btn btn-outline-secondary border-0" data-bs-toggle="modal" data-bs-target="#staticBackdrop" style="width: 100%;height: 100%;margin-block: 6px;">
																			<div class="description-block">
																				<h5 class="description-header">DETAIL</h5>
																			</div>
																			<i class="fas fa-eye"></i>
																		</button>
																	</div>
																</div>
															</div>
														</div>
													</div>
												<?php endforeach; ?>
											</div>
										</div>
										<div id="kitabAkhlakData" class="row" style="display: none;">
											<div class="row">
												<?php foreach ($kitabAkhlakData as $kitab) : ?>
													<div class="col-md-4">
														<div class="card card-widget widget-user">
															<div class="widget-user-header text-white" style="background-image: url('<?= base_url('assets/dist/img/' . $kitab['gambar_kitab']); ?>'); background-size: cover; background-repeat: no-repeat; background-position: center;">
																<h3 class="widget-user-username text-right" style="color: black; font-family: auto; margin-left: 70px;"><?= $kitab['judul_kitab']; ?></h3>
																<span style="color: <?= ($kitab['status'] == 'Aktif') ? 'green' : (($kitab['status'] == 'Segera Hadir') ? 'yellow' : 'red'); ?> ; float: inline-end;">
																	<?= ($kitab['status'] == 'Aktif') ? '<i class="fas fa-circle" style="color: green;"></i> Aktif' : (($kitab['status'] == 'Segera Hadir') ? '<i class="fas fa-circle" style="color: yellow;"></i> Segera Hadir' : '<i class="fas fa-circle" style="color: red;"></i> Tidak Aktif'); ?>
																</span>
															</div>
															<div class="card-footer" style="padding: 7px;">
																<div class="row">
																	<div class="col-sm-4" style="text-align: center; cursor: pointer; padding: 0px;">
																		<a href="<?= base_url('katalog_kitab/?id=') ?><?= $kitab['id'] ?>">
																			<button type="button" class="btn btn-outline-secondary border-0" style="width: 100%;height: 100%;margin-block: 6px;">
																				<div class="description-block">
																					<h5 class="description-header">EDIT</h5>
																				</div>
																				<i class="fas fa-edit"></i>
																			</button>
																		</a>
																	</div>
																	<div class="col-sm-4" style="text-align: center; cursor: pointer; padding: 0px;">
																		<button type="button" class="btn btn-outline-secondary border-0" style="width: 100%;height: 100%;margin-block: 6px;">
																			<div class="description-block">
																				<h5 class="description-header">DELETE</h5>
																			</div>
																			<i class="far fa-trash-alt"></i>
																		</button>
																	</div>
																	<div class="col-sm-4" style="text-align: center; cursor: pointer; padding: 0px;">
																		<button type="button" class="btn btn-outline-secondary border-0" data-bs-toggle="modal" data-bs-target="#staticBackdrop" style="width: 100%;height: 100%;margin-block: 6px;">
																			<div class="description-block">
																				<h5 class="description-header">DETAIL</h5>
																			</div>
																			<i class="fas fa-eye"></i>
																		</button>
																	</div>
																</div>
															</div>
														</div>
													</div>
												<?php endforeach; ?>
											</div>
										</div>
										<div id="kitabNahwuData" class="row" style="display: none;">
											<div class="row">
												<?php foreach ($kitabNahwuData as $kitab) : ?>
													<div class="col-md-4">
														<div class="card card-widget widget-user">
															<div class="widget-user-header text-white" style="background-image: url('<?= base_url('assets/dist/img/' . $kitab['gambar_kitab']); ?>'); background-size: cover; background-repeat: no-repeat; background-position: center;">
																<h3 class="widget-user-username text-right" style="color: black; font-family: auto; margin-left: 70px;"><?= $kitab['judul_kitab']; ?></h3>
																<span style="color: <?= ($kitab['status'] == 'Aktif') ? 'green' : (($kitab['status'] == 'Segera Hadir') ? 'yellow' : 'red'); ?> ; float: inline-end;">
																	<?= ($kitab['status'] == 'Aktif') ? '<i class="fas fa-circle" style="color: green;"></i> Aktif' : (($kitab['status'] == 'Segera Hadir') ? '<i class="fas fa-circle" style="color: yellow;"></i> Segera Hadir' : '<i class="fas fa-circle" style="color: red;"></i> Tidak Aktif'); ?>
																</span>
															</div>
															<div class="card-footer" style="padding: 7px;">
																<div class="row">
																	<div class="col-sm-4" style="text-align: center; cursor: pointer; padding: 0px;">
																		<button type="button" class="btn btn-outline-secondary border-0" style="width: 100%;height: 100%;margin-block: 6px;">
																			<div class="description-block">
																				<h5 class="description-header">EDIT</h5>
																			</div>
																			<i class="fas fa-edit"></i>
																		</button>
																	</div>
																	<div class="col-sm-4" style="text-align: center; cursor: pointer; padding: 0px;">
																		<button type="button" class="btn btn-outline-secondary border-0" style="width: 100%;height: 100%;margin-block: 6px;">
																			<div class="description-block">
																				<h5 class="description-header">DELETE</h5>
																			</div>
																			<i class="far fa-trash-alt"></i>
																		</button>
																	</div>
																	<div class="col-sm-4" style="text-align: center; cursor: pointer; padding: 0px;">
																		<button type="button" class="btn btn-outline-secondary border-0" data-bs-toggle="modal" data-bs-target="#staticBackdrop" style="width: 100%;height: 100%;margin-block: 6px;">
																			<div class="description-block">
																				<h5 class="description-header">DETAIL</h5>
																			</div>
																			<i class="fas fa-eye"></i>
																		</button>
																	</div>
																</div>
															</div>
														</div>
													</div>
												<?php endforeach; ?>
											</div>
										</div>

										<div id="kitabTauhidData" class="row" style="display: none;">
											<div class="row">
												<?php foreach ($kitabTauhidData as $kitab) : ?>
													<div class="col-md-4">
														<div class="card card-widget widget-user">
															<div class="widget-user-header text-white" style="background-image: url('<?= base_url('assets/dist/img/' . $kitab['gambar_kitab']); ?>'); background-size: cover; background-repeat: no-repeat; background-position: center;">
																<h3 class="widget-user-username text-right" style="color: black; font-family: auto; margin-left: 70px;"><?= $kitab['judul_kitab']; ?></h3>
																<span style="color: <?= ($kitab['status'] == 'Aktif') ? 'green' : (($kitab['status'] == 'Segera Hadir') ? 'yellow' : 'red'); ?> ; float: inline-end;">
																	<?= ($kitab['status'] == 'Aktif') ? '<i class="fas fa-circle" style="color: green;"></i> Aktif' : (($kitab['status'] == 'Segera Hadir') ? '<i class="fas fa-circle" style="color: yellow;"></i> Segera Hadir' : '<i class="fas fa-circle" style="color: red;"></i> Tidak Aktif'); ?>
																</span>
															</div>
															<div class="card-footer" style="padding: 7px;">
																<div class="row">
																	<div class="col-sm-4" style="text-align: center; cursor: pointer; padding: 0px;">
																		<button type="button" class="btn btn-outline-secondary border-0" style="width: 100%;height: 100%;margin-block: 6px;">
																			<div class="description-block">
																				<h5 class="description-header">EDIT</h5>
																			</div>
																			<i class="fas fa-edit"></i>
																		</button>
																	</div>
																	<div class="col-sm-4" style="text-align: center; cursor: pointer; padding: 0px;">
																		<button type="button" class="btn btn-outline-secondary border-0" style="width: 100%;height: 100%;margin-block: 6px;">
																			<div class="description-block">
																				<h5 class="description-header">DELETE</h5>
																			</div>
																			<i class="far fa-trash-alt"></i>
																		</button>
																	</div>
																	<div class="col-sm-4" style="text-align: center; cursor: pointer; padding: 0px;">
																		<button type="button" class="btn btn-outline-secondary border-0" data-bs-toggle="modal" data-bs-target="#staticBackdrop" style="width: 100%;height: 100%;margin-block: 6px;">
																			<div class="description-block">
																				<h5 class="description-header">DETAIL</h5>
																			</div>
																			<i class="fas fa-eye"></i>
																		</button>
																	</div>
																</div>
															</div>
														</div>
													</div>
												<?php endforeach; ?>
											</div>
										</div>

										<div id="kitabHadistData" class="row" style="display: none;">
											<div class="row">
												<?php foreach ($kitabHadistData as $kitab) : ?>
													<div class="col-md-4">
														<div class="card card-widget widget-user">
															<div class="widget-user-header text-white" style="background-image: url('<?= base_url('assets/dist/img/' . $kitab['gambar_kitab']); ?>'); background-size: cover; background-repeat: no-repeat; background-position: center;">
																<h3 class="widget-user-username text-right" style="color: black; font-family: auto; margin-left: 70px;"><?= $kitab['judul_kitab']; ?></h3>
																<span style="color: <?= ($kitab['status'] == 'Aktif') ? 'green' : (($kitab['status'] == 'Segera Hadir') ? 'yellow' : 'red'); ?> ; float: inline-end;">
																	<?= ($kitab['status'] == 'Aktif') ? '<i class="fas fa-circle" style="color: green;"></i> Aktif' : (($kitab['status'] == 'Segera Hadir') ? '<i class="fas fa-circle" style="color: yellow;"></i> Segera Hadir' : '<i class="fas fa-circle" style="color: red;"></i> Tidak Aktif'); ?>
																</span>
															</div>
															<div class="card-footer" style="padding: 7px;">
																<div class="row">
																	<div class="col-sm-4" style="text-align: center; cursor: pointer; padding: 0px;">
																		<button type="button" class="btn btn-outline-secondary border-0" style="width: 100%;height: 100%;margin-block: 6px;">
																			<div class="description-block">
																				<h5 class="description-header">EDIT</h5>
																			</div>
																			<i class="fas fa-edit"></i>
																		</button>
																	</div>
																	<div class="col-sm-4" style="text-align: center; cursor: pointer; padding: 0px;">
																		<button type="button" class="btn btn-outline-secondary border-0" style="width: 100%;height: 100%;margin-block: 6px;">
																			<div class="description-block">
																				<h5 class="description-header">DELETE</h5>
																			</div>
																			<i class="far fa-trash-alt"></i>
																		</button>
																	</div>
																	<div class="col-sm-4" style="text-align: center; cursor: pointer; padding: 0px;">
																		<button type="button" class="btn btn-outline-secondary border-0" data-bs-toggle="modal" data-bs-target="#staticBackdrop" style="width: 100%;height: 100%;margin-block: 6px;">
																			<div class="description-block">
																				<h5 class="description-header">DETAIL</h5>
																			</div>
																			<i class="fas fa-eye"></i>
																		</button>
																	</div>
																</div>
															</div>
														</div>
													</div>
												<?php endforeach; ?>
											</div>
										</div>
										<!-- </div> -->
										<!-- End Menampilkan data setiap jenis kitab -->
									</div>
								</div>
								<!-- Modal More Info-->
								<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
									<div class="modal-dialog modal-lg">
										<div class="modal-content">
											<div class="modal-header">
												<h1 class="modal-title fs-5" id="staticBackdropLabel">More Info</h1>
												<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
											</div>
											<div class="modal-body">
												<dl class="row">
													<dt class="col-sm-4">Judul kitab</dt>
													<dd class="col-sm-8"> Mabadiul Fiqiyah</dd>
													<dt class="col-sm-4">Keterangan kitab</dt>
													<dd class="col-sm-8">Kitab Mabadi'ul Fiqhiyyah merupakan kitab bermadzhab Imam Asy-Syafi‟i yang disusun oleh Umar Abdul Jabbar yang membahas tentang ibadah keseharian, seperti: thaharah, najis, istinja‟, mandi wajib, tayamum, shalat, zakat, puasa, haji, dll. Hal demikian sering dikenal dengan sebutan Fiqh. Fiqh adalah suatu bidang ilmu ...</dd>
													<dt class="col-sm-4">Pencapaian kitab</dt>
													<dd class="col-sm-8">setiap 2 bulan</dd>
													<dt class="col-sm-4">Setatus kitab</dt>
													<dd class="col-sm-8">Aktif</dd>
												</dl>
											</div>
										</div>
									</div>
								</div>
								<!-- End Modal More Info-->
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php
			// Ambil nilai 'id' dari parameter URL
			$id = $this->input->get('id');
			?>
			<!-- Kode HTML untuk form tambah -->
			<?php if (empty($id)) : ?>
				<?php echo form_open_multipart('katalog_kitab/fungsiTambah'); ?>
				<!-- Tambah Kitab -->
				<div class="card card-primary card-outline">
					<div class="card-header">
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse">
								<i class="fas fa-minus"></i>
							</button>
							<button type="button" class="btn btn-tool" data-card-widget="remove">
								<i class="fas fa-times"></i>
							</button>
						</div>
						<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;color: #007bff;">
							Tambah Kitab
						</h3>
					</div>
					<form method="post" action="<?= base_url('Katalog_kitab/fungsiTambah'); ?>" enctype="multipart/form-data">
						<div class="card-body">
							<div class="form-group">
								<input class="form-control" name="judul_kitab" placeholder="Judul Kitab" pattern="[A-Za-z0-9]+" maxlength="20" title="Hanya huruf dan angka, maksimal 20 karakter" required>
								<small id="nikHelp" class="form-text text-muted">Isi judul kitab seperti contoh(mabadiul juz 3) .</small>
							</div>

							<div class="form-group">
								<div class="input-group">
									<select class="custom-select" name="jenis_kitab">
										<option disabled selected>-- Pilih Jenis Kitab --</option>
										<option value="kitabFiqih">Kitab fiqih</option>
										<option value="kitabAkhlak">Kitab akhlak</option>
										<option value="kitabNahwu">Kitab nahwu</option>
										<option value="kitabTauhid">Kitab tauhid</option>
										<option value="kitabHadist">Kitab hadist</option>
									</select>
								</div>
							</div>

							<div class="form-group">
								<textarea class="form-control" rows="3" name="keterangan" placeholder="Keterangan Kitab"></textarea>
								<small id="nikHelp" class="form-text text-muted">Isi judul keterangan kitab berupa inti pokok dari kitab tersebut .</small>
							</div>
							<div class="form-group">
								<input class="form-control" name="pencapaian_kitab" placeholder="Pencapaian Kitab">
								<small id="nikHelp" class="form-text text-muted">Isi judul pencapaian kitab berdasarkan pencapain kitab atau(khatam).</small>
							</div>


							<div class="form-group">
								<label style="color: #6c757d;">Status Kitab</label>

								<!-- Checkbox untuk status Aktif -->
								<div class="custom-control custom-switch custom-switch-on-success">
									<input type="checkbox" class="custom-control-input" id="customSwitch3" name="status" value="Aktif" onclick="handleCheckboxClick(this)">
									<label class="custom-control-label" for="customSwitch3" style="color: #6c757d;">Aktif.</label>
								</div>

								<!-- Checkbox untuk status Tidak Aktif -->
								<div class="custom-control custom-switch custom-switch-on-danger">
									<input type="checkbox" class="custom-control-input" id="customSwitch2" name="status" value="Tidak Aktif" onclick="handleCheckboxClick(this)">
									<label class="custom-control-label" for="customSwitch2" style="color: #6c757d;">Tidak Aktif.</label>
								</div>

								<!-- Checkbox untuk status Segera Hadir -->
								<div class="custom-control custom-switch custom-switch-on-warning">
									<input type="checkbox" class="custom-control-input" id="customSwitch1" name="status" value="Segera Hadir" onclick="handleCheckboxClick(this)">
									<label class="custom-control-label" for="customSwitch1" style="color: #6c757d;">Segera Hadir</label>
								</div>
							</div>
							<div class="form-group">
								<div class="btn btn-success btn-file">
									<i class="fas fa-upload"></i>
									Unggah Foto Kitab
									<input type="file" id="attachmentInput" name="gambar_kitab" onchange="displayImage()">
								</div>
								<button class="btn btn-danger" onclick="cancelUpload()"><i class="fas fa-times"></i> Batal Unggah</button>
							</div>
							<!-- Tampilkan gambar yang diunggah di sini -->
							<img id="uploadedImage" style="max-width:100%; height:auto; display:none;">
						</div>
						<div class="card-footer">
							<div class="float-right">
								<input type="hidden" name="id">
								<button type="submit" class="btn btn-success"> <i class="fas fa-plus"></i> Tambah</button>
							</div>
						</div>
					</form>
				</div>
				<!-- End Tambah Kitab -->
				<?php echo form_close(); ?>

				<!-- Kode HTML untuk form edit -->
			<?php else : ?>
				<?php echo form_open_multipart('katalog_kitab/fungsiTambah'); ?>
				<!-- Edit Kitab -->
				<div class="card card-primary card-outline">
					<div class="card-header">
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse">
								<i class="fas fa-minus"></i>
							</button>
							<button type="button" class="btn btn-tool" data-card-widget="remove">
								<i class="fas fa-times"></i>
							</button>
						</div>
						<h3 class="card-title" style="font-family: sans-serif;font-weight: bolder;color: #007bff;">
							Edit Kitab
						</h3>
					</div>

					<form method="post" action="<?= base_url('Katalog_kitab/fungsiTambah'); ?>" enctype="multipart/form-data">
						<div class="card-body">
							<div class="form-group">
								<input class="form-control" name="judul_kitab" value="<?= $recordd['judul_kitab']; ?>" pattern="[A-Za-z0-9]+" maxlength="20" title="Hanya huruf dan angka, maksimal 20 karakter" required>
								<small id="nikHelp" class="form-text text-muted">Isi judul kitab seperti contoh(mabadiul juz 3) .</small>
							</div>

							<div class="form-group">
								<div class="input-group">
									<select class="custom-select" name="jenis_kitab" value="<?= $recordd['gambar_kitab']; ?>">
										<option disabled selected>-- Pilih Jenis Kitab --</option>
										<option value="kitabFiqih">Kitab fiqih</option>
										<option value="kitabAkhlak">Kitab akhlak</option>
										<option value="kitabNahwu">Kitab nahwu</option>
										<option value="kitabTauhid">Kitab tauhid</option>
										<option value="kitabHadist">Kitab hadist</option>
									</select>
								</div>
							</div>

							<div class="form-group">
								<textarea class="form-control" rows="3" name="keterangan" placeholder="Keterangan Kitab"></textarea>
								<small id="nikHelp" class="form-text text-muted">Isi judul keterangan kitab berupa inti pokok dari kitab tersebut .</small>
							</div>
							<div class="form-group">
								<input class="form-control" name="pencapaian_kitab" placeholder="Pencapaian Kitab">
								<small id="nikHelp" class="form-text text-muted">Isi judul pencapaian kitab berdasarkan pencapain kitab atau(khatam).</small>
							</div>


							<div class="form-group">
								<label style="color: #6c757d;">Status Kitab</label>

								<!-- Checkbox untuk status Aktif -->
								<div class="custom-control custom-switch custom-switch-on-success">
									<input type="checkbox" class="custom-control-input" id="customSwitch3" name="status" value="Aktif" onclick="handleCheckboxClick(this)">
									<label class="custom-control-label" for="customSwitch3" style="color: #6c757d;">Aktif.</label>
								</div>

								<!-- Checkbox untuk status Tidak Aktif -->
								<div class="custom-control custom-switch custom-switch-on-danger">
									<input type="checkbox" class="custom-control-input" id="customSwitch2" name="status" value="Tidak Aktif" onclick="handleCheckboxClick(this)">
									<label class="custom-control-label" for="customSwitch2" style="color: #6c757d;">Tidak Aktif.</label>
								</div>

								<!-- Checkbox untuk status Segera Hadir -->
								<div class="custom-control custom-switch custom-switch-on-warning">
									<input type="checkbox" class="custom-control-input" id="customSwitch1" name="status" value="Segera Hadir" onclick="handleCheckboxClick(this)">
									<label class="custom-control-label" for="customSwitch1" style="color: #6c757d;">Segera Hadir</label>
								</div>
							</div>
							<div class="form-group">
								<div class="btn btn-success btn-file">
									<i class="fas fa-upload"></i>
									Unggah Foto Kitab
									<input type="file" id="attachmentInput" name="gambar_kitab" value="<?= $recordd['gambar_kitab']; ?>" onchange="displayImage()">
								</div>
								<button class="btn btn-danger" onclick="cancelUpload()"><i class="fas fa-times"></i> Batal Unggah</button>
							</div>
							<!-- Tampilkan gambar yang diunggah di sini -->
							<img id="uploadedImage" style="max-width:100%; height:auto; display:none;">
						</div>
						<div class="card-footer">
							<div class="float-right">
								<input type="hidden" name="id" value="<?= $recordd['id']; ?>">
								<button type="submit" class="btn btn-success"> <i class="fas fa-edit"></i> Update</button>
							</div>
						</div>
					</form>
				</div>
				<!-- End Edit Kitab -->
				<?php echo form_close(); ?>
			<?php endif; ?>
		</div>
	</section>
	<a id="back-to-top" href="<?= base_url('katalog_kitab') ?>" class="btn btn-primary back-to-top" role="button" aria-label="Scroll to top">
		<i class="fas fa-chevron-up"></i>
	</a>
</div>

<script>
	// Function event clickedCheckbox di pilih hanya satu
	function handleCheckboxClick(clickedCheckbox) {
		var checkboxes = document.getElementsByName('status');

		// Setiap kali checkbox diklik
		checkboxes.forEach(function(checkbox) {
			if (checkbox !== clickedCheckbox) {
				// Nonaktifkan checkbox lainnya
				checkbox.checked = false;
			}
		});
	}

	// Menyimpan referensi tombol yang aktif
	var activeNavItem = null;

	// Panggil fungsi ini saat halaman dimuat
	document.addEventListener("DOMContentLoaded", function() {
		// Tampilkan semua data dan tandai tombol "All Kitab"
		showAllData();
		activeNavItem = document.getElementById('navAllKitab');
		activeNavItem.classList.add('active');

		hideAllData();
		document.getElementById('allKitab').style.display = 'block';


	});

	function showData(kitab) {
		// Sembunyikan semua elemen data terlebih dahulu
		hideAllData();

		// Hapus kelas "active" dari tombol sebelumnya
		if (activeNavItem) {
			activeNavItem.classList.remove('active');
		}

		// Menandai tombol yang sedang aktif
		activeNavItem = document.getElementById('nav' + kitab.charAt(0).toUpperCase() + kitab.slice(1));
		activeNavItem.classList.add('active');

		switch (kitab) {
			case 'allKitab':
				// Tampilkan semua data
				document.getElementById('allKitab').style.display = 'block';
				break;
			case 'kitabFiqih':
				document.getElementById('kitabFiqihData').style.display = 'block';
				break;
			case 'kitabAkhlak':
				document.getElementById('kitabAkhlakData').style.display = 'block';
				break;
			case 'kitabNahwu':
				document.getElementById('kitabNahwuData').style.display = 'block';
				break;
			case 'kitabTauhid':
				document.getElementById('kitabTauhidData').style.display = 'block';
				break;
			default:
				break;
		}
	}


	function hideAllData() {
		// Sembunyikan semua elemen data

		document.getElementById('allKitab').style.display = 'none';
		document.getElementById('kitabFiqihData').style.display = 'none';
		document.getElementById('kitabAkhlakData').style.display = 'none';
		document.getElementById('kitabNahwuData').style.display = 'none';
		document.getElementById('kitabTauhidData').style.display = 'none';
		document.getElementById('kitabHadistData').style.display = 'none';
	}

	function showAllData() {
		// Tampilkan semua elemen data
		document.getElementById('allKitab').style.display = 'block';
		document.getElementById('kitabFiqihData').style.display = 'block';
		document.getElementById('kitabAkhlakData').style.display = 'block';
		document.getElementById('kitabNahwuData').style.display = 'block';
		document.getElementById('kitabTauhidData').style.display = 'block';
		document.getElementById('kitabHadistData').style.display = 'block';
	}


	// Fungsi JavaScript untuk menampilkan gambar yang diupload
	function displayImage() {
		var input = document.getElementById('attachmentInput');
		var uploadedImage = document.getElementById('uploadedImage');

		if (input.files && input.files[0]) {
			var reader = new FileReader();

			reader.onload = function(e) {
				uploadedImage.src = e.target.result;
				uploadedImage.style.display = 'block';
			};

			reader.readAsDataURL(input.files[0]);
		}
	}

	// Fungsi JavaScript untuk membatalkan upload gambar
	function cancelUpload() {
		var input = document.getElementById('attachmentInput');
		var uploadedImage = document.getElementById('uploadedImage');

		// Clear input and hide the image
		input.value = '';
		uploadedImage.style.display = 'none';
	}
</script>