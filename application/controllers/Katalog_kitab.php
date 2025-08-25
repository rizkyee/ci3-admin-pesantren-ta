<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Katalog_kitab extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Datamodel');
        $this->load->library('upload'); // Menambahkan library upload di sini
    }

    public function index()
    {
        $id = $this->input->get('id');
        $dataa['recordd'] = $this->Datamodel->getKitabById($id);
        $data['semuakitab'] = $this->Datamodel->getAllKitab();
        $data['kitabFiqihData'] = $this->Datamodel->getKitabByJenis('kitabfiqih');
        $data['kitabAkhlakData'] = $this->Datamodel->getKitabByJenis('kitabAkhlak');
        $data['kitabNahwuData'] = $this->Datamodel->getKitabByJenis('kitabNahwu');
        $data['kitabTauhidData'] = $this->Datamodel->getKitabByJenis('kitabTauhid');
        $data['kitabHadistData'] = $this->Datamodel->getKitabByJenis('kitabHadist');
        $this->load->view('template/header');
        $this->load->helper('custom');
        $this->load->view('sidebar/views-main-sidebar', $data);
        $this->load->view('navbar/views-navbar');
        $this->load->view('content/views-katalogkitab', $dataa, $data);
        $this->load->view('template/footer');
        $this->load->view('template/scriptfooter');
    }

    public function fungsiTambah()
    {
        // Memuat pustaka Upload
        $this->load->library('upload');

        // Konfigurasi untuk unggah berkas
        $config['upload_path'] = './assets/dist/img/';
        $config['allowed_types'] = 'gif|jpg|jpeg|png';
        $config['max_size'] = 2048; // dalam kilobyte

        $this->upload->initialize($config);

        // Periksa apakah ada berkas yang dipilih untuk diunggah
        if (!$this->upload->do_upload('gambar_kitab')) {
            // Jika gagal unggah, tangani kesalahan
            $error = array('error' => $this->upload->display_errors());
            print_r($error);
        } else {
            // Berkas berhasil diunggah, dapatkan data berkas
            $upload_data = $this->upload->data();
            $gambar_kitab = $upload_data['file_name'];

            $id = $this->input->post('id');
            $judul_kitab = $this->input->post('judul_kitab');
            $jenis_kitab = $this->input->post('jenis_kitab');
            $keterangan = $this->input->post('keterangan');
            $pencapaian_kitab = $this->input->post('pencapaian_kitab');
            $status = $this->input->post('status');


            $ArrInsert = array(
                'id' => $id,
                'judul_kitab' => $judul_kitab,
                'jenis_kitab' => $jenis_kitab,
                'keterangan' => $keterangan,
                'pencapaian_kitab' => $pencapaian_kitab,
                'status' => $status,
                'gambar_kitab' => $gambar_kitab,
            );

            // $this->Datamodel->tambahDatakitab($ArrInsert);
            // redirect(base_url('katalog_kitab'));
            // Periksa apakah id ada untuk menentukan aksi tambah atau edit
            if (!empty($id)) {
                // Proses untuk update data
                $this->Datamodel->updateDatakitab($id, $ArrInsert);

                // Fetch the updated data
                $updatedData = $this->Datamodel->getKitabById($id);

                // Pass the updated data to the view
                $dataa['recordd'] = $updatedData;

                // Redirect to the edit page for the specific item
                redirect(base_url('katalog_kitab/?id=' . $id));
            } else {
                // Proses untuk tambah data
                $this->Datamodel->tambahDatakitab($ArrInsert);

                // Redirect to the main page
                redirect(base_url('katalog_kitab'));
            }
        }
    }
}
