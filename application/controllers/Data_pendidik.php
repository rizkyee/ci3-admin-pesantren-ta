<?php
defined('BASEPATH') or exit('No direct script access allowed');


class Data_pendidik extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->model('Datamodel');
	}
	public function edit_pendidik($id)
	{
		$data['pendidik'] = $this->Datamodel->editDataPendidik($id);
		$this->load->view('template/header');
		$this->load->helper('custom');
		$this->load->view('sidebar/views-main-sidebar');
		$this->load->view('navbar/views-navbar');
		$this->load->view('content/views-fromseditpendidik', $data);
		$this->load->view('template/footer');
		$this->load->view('template/scriptfooter');
	}

	public function tambah_pendidik()
	{
		$data['pendidik'] = $this->Datamodel->getDatapendidik();
		$this->load->view('template/header');
		$this->load->helper('custom');
		$this->load->view('sidebar/views-main-sidebar');
		$this->load->view('navbar/views-navbar');
		$this->load->view('content/views-fromstambahpendidik', $data);
		$this->load->view('template/footer');
		$this->load->view('template/scriptfooter');
	}

	public function detail_pendidik($id)
	{
		$data['table_pendidik'] = $this->Datamodel->get_pendidik_by_id($id);
		$this->load->view('template/header');
		$this->load->helper('custom');
		$this->load->view('sidebar/views-main-sidebar');
		$this->load->view('navbar/views-navbar');
		$this->load->view('content/views-detailpendidik', $data);
		$this->load->view('template/footer');
		$this->load->view('template/scriptfooter');
	}


	public function deleteSelected()
	{
		$selectedIds = $this->input->post('selected_ids');

		if (!empty($selectedIds)) {
			// Lakukan proses penghapusan berdasarkan ID yang dipilih
			$this->load->model('Datamodel');
			$this->Datamodel->deleteSelectedDataPendidik($selectedIds);
		}
		redirect('data_pendidik');
	}


	public function update()
	{
		$id = $this->input->post('id');
		$data = array(
			'satminkal' => $this->input->post('satminkal'),
			'nama' => $this->input->post('nama'),
			'ttl' => $this->input->post('ttl'),
			'jenis_kelamin' => $this->input->post('jenis_kelamin'),
			'agama' => $this->input->post('agama'),
			'no_tlp_rumah' => $this->input->post('no_tlp_rumah'),
			'no_tlp_hp' => $this->input->post('no_tlp_hp'),
			'nama_ibu' => $this->input->post('nama_ibu'),
			'nik_passport' => $this->input->post('nik_passport'),
			'pendidikan_terakhir' => $this->input->post('pendidikan_terakhir'),
			'status_keaktifan' => $this->input->post('status_keaktifan'),
			'tanggal_bertugas' => $this->input->post('tanggal_bertugas'),
			'status_kepegawaian' => $this->input->post('status_kepegawaian'),
			'status_penugasan' => $this->input->post('status_penugasan'),
			'tugas_utama' => $this->input->post('tugas_utama'),
			'no_rekening' => $this->input->post('no_rekening'),
			'nama_rekening' => $this->input->post('nama_rekening'),
			'nama_bank' => $this->input->post('nama_bank'),
			'tempat_ttl' => $this->input->post('tempat_ttl'),

		);

		$this->Datamodel->updateDataPendidik($id, $data);
		// Redirect atau tampilkan pesan sukses setelah proses update
		redirect('data_pendidik');
	}

	// Fungsi tambah data pendidik
	public function fungsiTambahpendidik()
	{
		$satminkal = $this->input->post('satminkal');
		$nama = $this->input->post('nama');
		$ttl = $this->input->post('ttl');
		$jenis_kelamin = $this->input->post('jenis_kelamin');
		$agama = $this->input->post('agama');
		$no_tlp_rumah = $this->input->post('no_tlp_rumah');
		$no_tlp_hp = $this->input->post('no_tlp_hp');
		$nama_ibu = $this->input->post('nama_ibu');
		$nik_passport = $this->input->post('nik_passport');
		$pendidikan_terakhir = $this->input->post('pendidikan_terakhir');
		$status_keaktifan = $this->input->post('status_keaktifan');
		$tanggal_bertugas = $this->input->post('tanggal_bertugas');
		$status_kepegawaian = $this->input->post('status_kepegawaian');
		$status_penugasan = $this->input->post('status_penugasan');
		$tugas_utama = $this->input->post('tugas_utama');
		$no_rekening = $this->input->post('no_rekening');
		$nama_rekening = $this->input->post('nama_rekening');
		$nama_bank = $this->input->post('nama_bank');
		$tempat_ttl = $this->input->post('tempat_ttl');

		$ArrInsert = array(
			'satminkal' => $satminkal,
			'nama' => $nama,
			'ttl' => $ttl,
			'jenis_kelamin' => $jenis_kelamin,
			'agama' => $agama,
			'no_tlp_rumah' => $no_tlp_rumah,
			'no_tlp_hp' => $no_tlp_hp,
			'nama_ibu' => $nama_ibu,
			'nik_passport' => $nik_passport,
			'pendidikan_terakhir' => $pendidikan_terakhir,
			'status_keaktifan' => $status_keaktifan,
			'tanggal_bertugas' => $tanggal_bertugas,
			'status_kepegawaian' => $status_kepegawaian,
			'status_penugasan' => $status_penugasan,
			'tugas_utama' => $tugas_utama,
			'no_rekening' => $no_rekening,

			'nama_rekening' => $nama_rekening,
			'nama_bank' => $nama_bank,
			'tempat_ttl' => $tempat_ttl,
		);
		$this->Datamodel->tambahDatapendidik($ArrInsert);
		redirect(base_url('data_pendidik'));
	}

	// End Fungsi tambah data pendidik

	public function index()
	{
		$data['table_pendidik'] = $this->Datamodel->getAllPendidik();
		$this->load->view('template/header');
		$this->load->helper('custom');
		$this->load->view('sidebar/views-main-sidebar');
		$this->load->view('navbar/views-navbar');
		$this->load->view('content/views-datapendidik', $data);
		$this->load->view('template/footer');
		$this->load->view('template/scriptfooter');
	}
}
