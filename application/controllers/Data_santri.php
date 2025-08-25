<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Data_santri extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->helper('download');
		$this->load->model('Datamodel');
	}

	public function edit_santri($id)
	{
		$data['record'] = $this->Datamodel->getDataById($id);
		$this->load->view('template/header');
		$this->load->helper('custom');
		$this->load->view('sidebar/views-main-sidebar');
		$this->load->view('navbar/views-navbar');
		$this->load->view('content/views-fromsedit', $data);
		$this->load->view('template/footer');
		$this->load->view('template/scriptfooter');
	}

	public function detail_santri($id)
	{
		$data['tablesantri'] = $this->Datamodel->get_santri_by_id($id);
		$this->load->view('template/header');
		$this->load->helper('custom');
		$this->load->view('sidebar/views-main-sidebar');
		$this->load->view('navbar/views-navbar');
		$this->load->view('content/views-detailsantri', $data);
		$this->load->view('template/footer');
		$this->load->view('template/scriptfooter');
	}


	public function deleteSelected()
	{
		$selectedIds = $this->input->post('selected_ids');

		if (!empty($selectedIds)) {
			// Panggil model untuk menghapus data
			$this->load->model('Datamodel');
			$this->Datamodel->deleteSelectedDataSantri($selectedIds);
		}
		redirect('data_santri');
	}



	public function index()
	{
		$data['tablesantri'] = $this->Datamodel->getAllUser();
		$this->load->view('template/header');
		$this->load->helper('custom');
		$this->load->view('sidebar/views-main-sidebar');
		$this->load->view('navbar/views-navbar');
		$this->load->view('content/views-datasantri', $data);
		$this->load->view('template/footer');
		$this->load->view('template/scriptfooter');
	}


	/*Baru Update*/
	public function update()
	{
		$id = $this->input->post('id');
		$data = array(
			'nama' => $this->input->post('nama'),
			'nism' => $this->input->post('nism'),
			'nisn' => $this->input->post('nisn'),
			'nik' => $this->input->post('nik'),
			'tempat_ttl' => $this->input->post('tempat_ttl'),
			'tanggal_ttl' => $this->input->post('tanggal_ttl'),
			'jenis_kelamin' => $this->input->post('jenis_kelamin'),
			'agama' => $this->input->post('agama'),
			'hobi' => $this->input->post('hobi'),
			'cita_cita' => $this->input->post('cita_cita'),
			'tahun_masuk' => $this->input->post('tahun_masuk'),
			'kewarganegara' => $this->input->post('kewarganegara'),
			'kebutuhan_khusus' => $this->input->post('kebutuhan_khusus'),
			'setatus_rumah' => $this->input->post('setatus_rumah'),
			'status_mukim' => $this->input->post('status_mukim'),
			'profile' => $this->input->post('profile'),
			'no_kk' => $this->input->post('no_kk'),
			'nik_ayah' => $this->input->post('nik_ayah'),
			'nama_ayah' => $this->input->post('nama_ayah'),
			'pekerjaan_ayah' => $this->input->post('pekerjaan_ayah'),
			'pendidikan_ayah' => $this->input->post('pendidikan_ayah'),
			'telp_ayah' => $this->input->post('telp_ayah'),
			'rata_penghasilan_ayah' => $this->input->post('rata_penghasilan_ayah'),
			'nik_ibu' => $this->input->post('nik_ibu'),
			'nama_ibu' => $this->input->post('nama_ibu'),
			'pekerjaan_ibu' => $this->input->post('pekerjaan_ibu'),
			'pendidikan_ibu' => $this->input->post('pendidikan_ibu'),
			'telp_ibu' => $this->input->post('telp_ibu'),
			'hubungan_wali' => $this->input->post('hubungan_wali'),
			'nik_wali ' => $this->input->post('nik_wali'),
			'nama_wali' => $this->input->post('nama_wali'),
			'pekerjaan_wali' => $this->input->post('pekerjaan_wali'),
			'rata_penghasilan_wali' => $this->input->post('rata_penghasilan_wali'),
			'alamat_rumah' => $this->input->post('alamat_rumah'),
			'rt_rw' => $this->input->post('rt_rw'),
			'propinsi' => $this->input->post('propinsi'),
			'kabupaten_kota' => $this->input->post('kabupaten_kota'),
			'kecamatan' => $this->input->post('kecamatan'),
			'kode_pos' => $this->input->post('kode_pos'),


		);

		$this->Datamodel->updateDataSantri($id, $data);
		redirect('data_santri');
	}

	// exportToExcel

	public function downloadExcel() {
        $data = $this->Datamodel->getAllUser();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $row = 1;
        foreach ($data as $item) {
            $col = 1;
            foreach ($item as $value) {
                $sheet->setCellValueByColumnAndRow($col, $row, $value);
                $col++;
            }
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'data_export.xlsx';
        $writer->save($filename);

        force_download($filename, NULL);
    }
}
