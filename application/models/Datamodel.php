<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Datamodel extends CI_Model
{

	public function rekapData()
	{
		$query = $this->db->select('name, COUNT(name) as jumlah_hadir')
			->from('table_jurnal')
			->group_by('name')
			->get();

		return $query->result();
	}

	// Function getalllogin mengambil database dari table table_user
	public function getAllLogin()
	{
		return $this->db->get('table_user')->result_array();
	}

	// Update Data Login 
	public function updateDataLogin($id, $data)
	{
		// Update data di tabel user berdasarkan ID
		$this->db->where('user_id', $id);
		$this->db->update('table_user', $data);
	}

	/*Function tambah Data pengguna*/
	function TambahdataPengguna($data)
	{
		$this->db->insert('table_user', $data);
	}

	// Function edit kitab by id getLoginById
	public function getLoginyId($id)
	{
		$query = $this->db->get_where('table_user', array('user_id' => $id));
		return $query->row_array();
	}


	/*	Get ambil data getAllUser dari tablesantri */
	public function getAllUser()
	{
		return $this->db->get('tablesantri')->result_array();
	}

	/*	Get ambil data getAllPendidik */
	public function getAllPendidik()
	{
		return $this->db->get('table_pendidik')->result_array();
	}


	public function updateDatakitab($id, $data)
	{
		// Update data kitab berdasarkan id
		$this->db->where('id', $id);
		$this->db->update('table_kitab', $data);
		// Gantilah 'nama_tabel_kitab' dengan nama tabel kitab yang sesuai di database Anda
	}

	// Function edit kitab by id table_kitab
	public function editDataKitab($id, $data)
	{
		$this->db->where('id', $id);
		$this->db->update('table_kitab', $data);
	}

	// Function edit kitab by id getKitabById
	public function getKitabById($id)
	{
		$query = $this->db->get_where('table_kitab', array('id' => $id));
		return $query->row_array();
	}

	/*	Get ambil data getAllKitab */
	public function getAllKitab()
	{
		$this->db->order_by("id", "desc");
		return $this->db->get('table_kitab')->result_array();
	}

	public function getKitabByJenis($jenis_kitab)
	{
		$this->db->order_by("id", "desc");
		return $this->db->where('jenis_kitab', $jenis_kitab)
			->get('table_kitab')
			->result_array();
	}


	public function getAllDataisijurnal()
	{

		return $this->db->get('table_jurnal')->result_array();
	}

	public function getDatapendidik()
	{
		return $this->db->get('table_pendidik')->result_array();
	}

	/*	Delete Data Santri*/
	public function deleteSelectedDataSantri($selectedIds)
	{
		$this->db->where_in('id', $selectedIds);
		$this->db->delete('tablesantri');
	}

	/*	Delete Data Users*/
	public function deleteSelectedDataUser($selectedIds)
	{
		$this->db->where_in('id', $selectedIds);
		$this->db->delete('tablesantri');
	}

	/*	Delete Data Pendidik*/
	public function deleteSelectedDataPendidik($selectedIds)
	{
		$this->db->where_in('id', $selectedIds);
		$this->db->delete('table_pendidik');
	}
	/*	Delete Data isi jurnal*/
	public function deleteSelectedDatajurnal($selectedIds)
	{
		$this->db->where_in('id', $selectedIds);
		$this->db->delete('table_jurnal');
	}

	/*Tambah Data Santri*/
	function tambahDatasantri($data)
	{
		$this->db->insert('tablesantri', $data);
	}

	/*Tambah Data Pendidik*/
	function tambahDatapendidik($data)
	{
		$this->db->insert('table_pendidik', $data);
	}

	/*Tambah Data Kitab*/
	function tambahDatakitab($data)
	{
		$this->db->insert('table_kitab', $data);
	}

	/*Tambah Data & isi Jurnal Mengajar*/
	function isiJurnalmengajar($data)
	{
		$this->db->insert('table_jurnal', $data);
	}

	/* Update */
	public function getDataById($id)
	{
		// Ambil data dari tabel santri berdasarkan ID
		$this->db->where('id', $id);
		$query = $this->db->get('tablesantri');
		return $query->row_array();
	}
	// Update Data Santri
	public function updateDataSantri($id, $data)
	{
		// Update data di tabel santri berdasarkan ID
		$this->db->where('id', $id);
		$this->db->update('tablesantri', $data);
	}

	public function editDataPendidik($id)
	{
		// Ambil data dari tabel santri berdasarkan ID
		$this->db->where('id', $id);
		$query = $this->db->get('table_pendidik');
		return $query->row_array();
	}

	public function updateDataPendidik($id, $data)
	{
		// Update data di tabel santri berdasarkan ID
		$this->db->where('id', $id);
		$this->db->update('table_pendidik', $data);
	}


	public function get_santri_by_id($id)
	{
		$query = $this->db->get_where('tablesantri', array('id' => $id));
		return $query->row_array();
	}

	// Function edit pendidik setiap id 
	public function get_pendidik_by_id($id)
	{
		$query = $this->db->get_where('table_pendidik', array('id' => $id));
		return $query->row_array();
	}

	/*login */

	function query_validasi_email($email)
	{
		$result = $this->db->query("SELECT * FROM table_user WHERE user_email='$email' LIMIT 1");
		return $result;
	}

	function query_validasi_password($email, $password)
	{
		$result = $this->db->query("SELECT * FROM table_user WHERE user_email='$email' AND user_password=SHA2('$password', 224) LIMIT 1");
		return $result;
	}
}
