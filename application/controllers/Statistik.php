<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class Statistik extends CI_Controller {
	function __construct(){
		parent::__construct();
		if($this->session->userdata('logged') !=TRUE){
			$url=base_url('login');
			redirect($url);
		};
	}

	public function index()
	{
		$data['current_page'] = 'statistik';
		$this->load->view('template/header');
		$this->load->helper('custom');
		$this->load->view('sidebar/views-main-sidebar', $data);
		$this->load->view('navbar/views-navbar');
		$this->load->view('content/views-statistik');
		$this->load->view('template/footer');
		$this->load->view('template/scriptfooter');
	}
}
