<?php

class registration_model extends CI_model{
	
	function add_record_model()
	{
	 $data = array(
			'Name' =>  $this->input->post('textnames'),
			'Mother_Name' =>  $this->input->post('mothername'),
			'Current_Address' =>  $this->input->post('current_address'),
			'Permenant_Address' =>  $this->input->post('permenant_address'),
			'Gender' =>  $this->input->post('Gender'),
			'Course' =>  $this->input->post('Course'),
			'Pincode' =>  $this->input->post('pincode'),
			'EmailId' =>  $this->input->post('emailid'),
			'DOB' =>  $this->input->post('dob'),
			'MobileNo' =>  $this->input->post('MobileNo')
			);
	    $this->db->insert('Registration', $data);
		$insert_id=$this->db->insert_id();
		return $insert_id;
		
	}	
}

?>