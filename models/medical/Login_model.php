<?php

class Login_model extends CI_Model {
		
	
	
	function validate()
	{
		$username = $this->input->post('username');
		$password = $this->input->post('inputPassword');
		
		$this->db->select('*');		
		$this->db->where('login_username', $username);
		$this->db->where('login_password', $password);	
		$query = $this->db->get('login');
		return $query->num_rows;
	}
}
?>