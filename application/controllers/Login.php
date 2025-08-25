<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {
	function __construct(){
		parent::__construct();
		$this->load->model('Mlogin','Mlogin');
	}

	function index(){
		if($this->session->userdata('logged') !=TRUE){
			$this->load->view('template/header-login');
			$this->load->view('login/views-login');
			$this->load->view('template/scriptfooter');
		}else{
			$url=base_url('statistik');
			redirect($url);
		};
	}

	function autentikasi(){
		$name = $this->input->post('name');
		// $password = $this->input->post('pass');
		$password = md5($this->input->post('pass')); // Assuming you're getting the password from a form submission
    //    var_dump($password);
		// $hashedPassword = password_hash($password, PASSWORD_BCRYPT);   

		$validasi_name = $this->Mlogin->query_validasi_name($name);

		if($validasi_name->num_rows() > 0){
			$validate_ps = $this->Mlogin->query_validasi_password($name, $password);

			if($validate_ps->num_rows() > 0){
				$x = $validate_ps->row_array();

				if($x['user_akses'] >= '1'){
					$this->session->set_userdata('logged', TRUE);
					$this->session->set_userdata('user', $name);
					$id = $x['user_id'];
					$this->session->set_userdata('user_profile', $x['user_profile']);

					if($x['user_akses'] == '1'){ // Administrator
						$name = $x['user_name'];
						$this->session->set_userdata('access', 'Administrator');
						$this->session->set_userdata('id', $id);
						$this->session->set_userdata('name', $name);
						$this->session->set_userdata('user_status', $x['user_status']);
						redirect('statistik');

					} elseif($x['user_akses'] == '2'){ // Guru
						$name = $x['user_name'];
						$this->session->set_userdata('access', 'Guru');
						$this->session->set_userdata('id', $id);
						$this->session->set_userdata('name', $name);
						$this->session->set_userdata('user_status', $x['user_status']);
						redirect('statistik');

					} else {
						$url = base_url('login');
						$this->session->set_flashdata('msg', '<span onclick="this.parentElement.style.display=`none`" class="w3-button w3-large w3-display-topright">&times;</span>
								<p>Akun kamu tidak memiliki akses yang valid.</p>');
						redirect($url);
					}
				} else {
					$url = base_url('login');
					$this->session->set_flashdata('msg', '<span onclick="this.parentElement.style.display=`none`" class="w3-button w3-large w3-display-topright">&times;</span>
							<p>Akun kamu telah di blokir. Silahkan hubungi admin.</p>');
					redirect($url);
				}
			} else {
				$url = base_url('login');
				$this->session->set_flashdata('msg', '<span onclick="this.parentElement.style.display=`none`" class="w3-button w3-large w3-display-topright">&times;</span>
						<p>Password yang kamu masukan salah.</p>');
				redirect($url);
			}
		} else {
			$url = base_url('login');
			$this->session->set_flashdata('msg', '<span onclick="this.parentElement.style.display=`none`" class="w3-button w3-large w3-display-topright">&times;</span>
					<p>name yang kamu masukan salah.</p>');
			redirect($url);
		}
	}

	function logout(){
		$this->session->sess_destroy();
		$url = base_url('login');
		redirect($url);
	}

}
