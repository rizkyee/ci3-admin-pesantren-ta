<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mlogin extends CI_Model{

	function query_validasi_name ($name ){
		$result = $this->db->query("SELECT * FROM table_user WHERE user_name ='$name ' LIMIT 1");
		return $result;
	}

	function query_validasi_password($name ,$password){
		// $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
		$result = $this->db->query("SELECT * FROM table_user WHERE user_name ='$name ' AND user_password= '$password' ");
		return $result;
// var_dump($hashedPassword);
	}
}
