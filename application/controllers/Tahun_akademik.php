<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class Tahun_akademik extends CI_Controller {

	public function index()
	{
		$this->load->view('template/header');
		$this->load->helper('custom');
		$this->load->view('sidebar/views-main-sidebar');
		$this->load->view('navbar/views-navbar');
		$this->load->view('content/views-tahunakademik');
		$this->load->view('template/footer');
		$this->load->view('template/scriptfooter');
	}
}
