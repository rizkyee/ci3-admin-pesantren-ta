<?php
defined('BASEPATH') or exit('No direct script access allowed');


class Rekapitulasi_mengajar extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('Datamodel');
	}
	public function index()
	{
		$data['table_jurnal'] = $this->Datamodel->getAllDataisijurnal();
		$data['rekap'] = $this->Datamodel->rekapData();
		$this->load->view('template/header');
		$this->load->helper('custom');
		$this->load->view('sidebar/views-main-sidebar');
		$this->load->view('navbar/views-navbar');
		$this->load->view('content/views-rekapitulasimengajar', $data);
		$this->load->view('template/footer');
		$this->load->view('template/scriptfooter');
	}
}
