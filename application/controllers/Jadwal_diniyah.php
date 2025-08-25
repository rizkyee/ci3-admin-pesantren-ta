<?php
defined('BASEPATH') or exit('No direct script access allowed');


class Jadwal_diniyah extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('Datamodel');
	}
	public function index()
	{
		$this->load->view('template/header');
		$this->load->helper('custom');
		$this->load->view('sidebar/views-main-sidebar');
		$this->load->view('navbar/views-navbar');
		$this->load->view('content/views-jadwaldiniyah');
		$this->load->view('template/footer');
		$this->load->view('template/scriptfooter');
	}
}
