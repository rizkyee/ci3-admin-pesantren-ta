<?php
defined('BASEPATH') or exit('No direct script access allowed');


class Jurnal_mengajar extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('Datamodel');
	}
	public function index()
	{
		$data['table_jurnal'] = $this->Datamodel->getAllDataisijurnal();
		$this->load->view('template/header');
		$this->load->helper('custom');
		$this->load->view('sidebar/views-main-sidebar');
		$this->load->view('navbar/views-navbar');
		$this->load->view('content/views-jurnalmengajar', $data);
		$this->load->view('template/footer');
		$this->load->view('template/scriptfooter');
	}
	public function deleteSelected() {
		$selectedIds = $this->input->post('selected_ids');

		if (!empty($selectedIds)) {
			// Lakukan proses penghapusan berdasarkan ID yang dipilih
			$this->Datamodel->deleteSelectedDatajurnal($selectedIds);
		}
		redirect('jurnal_mengajar');
	}

	public function fungsiTambahjurnal()
	{
		$name = $this->input->post('name');
		$tanggal = $this->input->post('tanggal');
		$waktu = $this->input->post('waktu');
		$materi = $this->input->post('materi');
		$mata_pelajaran = $this->input->post('mata_pelajaran');
		$kelas = $this->input->post('kelas');
		$keterangan = $this->input->post('keterangan');
		

		$ArrInsert = array(
			'name' => $name,
			'tanggal' => $tanggal,
			'waktu' => $waktu,
			'materi' => $materi,
			'mata_pelajaran' => $mata_pelajaran,
			'kelas' => $kelas,
			'keterangan' => $keterangan,

		);
		$this->Datamodel->isiJurnalmengajar($ArrInsert);
		redirect(base_url('jurnal_mengajar'));
	}
}
