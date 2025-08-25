<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Users extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Datamodel');
        $this->load->library('upload');
    }

    public function index()
    {
        $id = $this->input->get('id');
        $dataa['user'] = $this->Datamodel->getLoginyId($id);
        $data['table_user'] = $this->Datamodel->getAllLogin();

        $this->load->view('template/header');
        $this->load->helper('custom');
        $this->load->view('sidebar/views-main-sidebar');
        $this->load->view('navbar/views-navbar');
        $this->load->view('content/views-users', $data, $dataa);
        $this->load->view('template/footer');
        $this->load->view('template/scriptfooter');
    }

    public function updatelogin()
    {
        // Memuat pustaka Upload
        $this->load->library('upload');

        // Konfigurasi untuk unggah berkas
        $config['upload_path'] = './assets/dist/img/';
        $config['allowed_types'] = 'gif|jpg|jpeg|png';
        $config['max_size'] = 2048; // dalam kilobyte

        $this->upload->initialize($config);

        // Periksa apakah ada berkas yang dipilih untuk diunggah
        if (!$this->upload->do_upload('user_profile')) {
            // Jika tidak ada gambar yang diunggah, biarkan foto profil tetap
            $user_profile = $this->input->post('existing_user_profile');
        } else {
            // Berkas berhasil diunggah, dapatkan data berkas baru
            $upload_data = $this->upload->data();
            $user_profile = $upload_data['file_name'];
        }
        // $password = md5($this->input->post('user_password')); // Assuming you're getting the password from a form submission
        // $hashedPassword = password_hash($password, PASSWORD_BCRYPT);        
        $id = $this->input->post('user_id');
        $data = array(
            'user_name' => $this->input->post('user_name'),
            'user_email' => $this->input->post('user_email'),
            'user_password' => md5($this->input->post('user_password')),
            'user_status' => $this->input->post('user_status'),
            'user_profile' => $user_profile,
        );
        $this->Datamodel->updateDataLogin($id, $data);
        redirect('users');
    }


    public function deleteSelected()
	{
		$selectedIds = $this->input->post('selected_ids');

		if (!empty($selectedIds)) {
			// Panggil model untuk menghapus data
			$this->load->model('Datamodel');
			$this->Datamodel->deleteSelectedDataUser($selectedIds);
		}
		redirect('users');
	}

    public function fungsiTambahpengguna()
    {
        // Memuat pustaka Upload
        $this->load->library('upload');

        // Konfigurasi untuk unggah berkas
        $config['upload_path'] = './assets/dist/img/';
        $config['allowed_types'] = 'gif|jpg|jpeg|png';
        $config['max_size'] = 2048; // dalam kilobyte

        $this->upload->initialize($config);

        // Periksa apakah ada berkas yang dipilih untuk diunggah
        if (!$this->upload->do_upload('user_profile')) {
            // Jika gagal unggah, tangani kesalahan
            $error = array('error' => $this->upload->display_errors());
            print_r($error);
        } else {
            // Berkas berhasil diunggah, dapatkan data berkas
            $upload_data = $this->upload->data();
            $user_profile = $upload_data['file_name'];

            $user_name = $this->input->post('user_name');
            $user_email = $this->input->post('user_email');
            $password = $this->input->post('user_password');
            $hashed_password = md5($password);
            $user_status = $this->input->post('user_status');
            


            $ArrInsert = array(
                'user_name' => $user_name,
                'user_email' => $user_email,
                'user_password' => $hashed_password, // Gunakan password yang di-hash MD5
                'user_status' => $user_status,
                'user_profile' => $user_profile,
                'user_akses' => 2,

            );
            $this->Datamodel->TambahdataPengguna($ArrInsert);
            redirect(base_url('users'));
        }
    }
}
