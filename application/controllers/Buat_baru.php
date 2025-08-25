<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class Buat_baru extends CI_Controller {
	function __construct(){
		parent::__construct();
		$this->load->model('Datamodel');
	}

	public function fungsiTambah()
	{
		$nama = $this->input->post('nama');
		$nism = $this->input->post('nism');
		$nisn = $this->input->post('nisn');
		$nik = $this->input->post('nik');
		$tempat_ttl = $this->input->post('tempat_ttl');
		$tanggal_ttl = $this->input->post('tanggal_ttl');
		$jenis_kelamin = $this->input->post('jenis_kelamin');
		$agama = $this->input->post('agama');
		$hobi = $this->input->post('hobi');
		$cita_cita = $this->input->post('cita_cita');
		$tahun_masuk = $this->input->post('tahun_masuk');
		$kewarganegara = $this->input->post('kewarganegara');
		$kebutuhan_khusus = $this->input->post('kebutuhan_khusus');
		$setatus_rumah = $this->input->post('setatus_rumah');
		$status_mukim = $this->input->post('status_mukim');
		$profile = $this->input->post('profile');
		$no_kk = $this->input->post('no_kk');
		$nik_ayah = $this->input->post('nik_ayah');
		$nama_ayah = $this->input->post('nama_ayah');
		$pekerjaan_ayah = $this->input->post('pekerjaan_ayah');
		$pendidikan_ayah = $this->input->post('pendidikan_ayah');
		$telp_ayah = $this->input->post('telp_ayah');
		$rata_penghasilan_ayah = $this->input->post('rata_penghasilan_ayah');
		$nik_ibu = $this->input->post('nik_ibu');
		$nama_ibu = $this->input->post('nama_ibu');
		$pekerjaan_ibu = $this->input->post('pekerjaan_ibu');
		$pendidikan_ibu = $this->input->post('pendidikan_ibu');
		$telp_ibu = $this->input->post('telp_ibu');
		$hubungan_wali = $this->input->post('hubungan_wali');
		$nik_wali = $this->input->post('nik_wali');
		$nama_wali = $this->input->post('nama_wali');
		$pekerjaan_wali = $this->input->post('pekerjaan_wali');
		$rata_penghasilan_wali = $this->input->post('rata_penghasilan_wali');
		$alamat_rumah = $this->input->post('alamat_rumah');
		$rt_rw = $this->input->post('rt_rw');
		$propinsi = $this->input->post('propinsi');
		$kabupaten_kota = $this->input->post('kabupaten_kota');
		$kecamatan = $this->input->post('kecamatan');
		$kode_pos = $this->input->post('kode_pos');

		$ArrInsert= array(
			'nama' => $nama,
			'nism' => $nism,
			'nisn' => $nisn,
			'nik' => $nik,
			'tempat_ttl' => $tempat_ttl,
			'tanggal_ttl' => $tanggal_ttl,
			'jenis_kelamin' => $jenis_kelamin,
			'agama' => $agama,
			'hobi' => $hobi,
			'cita_cita' => $cita_cita,
			'tahun_masuk' => $tahun_masuk,
			'kewarganegara' => $kewarganegara,
			'kebutuhan_khusus' => $kebutuhan_khusus,
			'setatus_rumah' => $setatus_rumah,
			'status_mukim' => $status_mukim,
			'profile' => $profile,

			'no_kk' => $no_kk,
			'nik_ayah' => $nik_ayah,
			'nama_ayah' => $nama_ayah,
			'pekerjaan_ayah' => $pekerjaan_ayah,
			'pendidikan_ayah' => $pendidikan_ayah,
			'telp_ayah' => $telp_ayah,
			'rata_penghasilan_ayah' => $rata_penghasilan_ayah,

			'nik_ibu' => $nik_ibu,
			'nama_ibu' => $nama_ibu,
			'pekerjaan_ibu' => $pekerjaan_ibu,
			'pendidikan_ibu' => $pendidikan_ibu,
			'telp_ibu' => $telp_ibu,

			'hubungan_wali' => $hubungan_wali,
			'nik_wali' => $nik_wali,
			'nama_wali' => $nama_wali,
			'pekerjaan_wali' => $pekerjaan_wali,
			'rata_penghasilan_wali' => $rata_penghasilan_wali,


			'alamat_rumah' => $alamat_rumah,
			'rt_rw' => $rt_rw,
			'propinsi' => $propinsi,
			'kabupaten_kota' => $kabupaten_kota,
			'kecamatan' => $kecamatan,
			'kode_pos' => $kode_pos,

		);
		$this->Datamodel->tambahDatasantri($ArrInsert);
		redirect(base_url('data_santri'));
	}

	public function index()
	{
		$data['current_page'] = 'statistik';
		$this->load->view('template/header');
		$this->load->helper('custom');
		$this->load->view('sidebar/views-main-sidebar', $data);
		$this->load->view('navbar/views-navbar');
		$this->load->view('content/views-fromstambah');
		$this->load->view('template/footer');
		$this->load->view('template/scriptfooter');
	}
}
