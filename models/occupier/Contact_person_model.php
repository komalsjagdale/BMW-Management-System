<?php

class Contact_person_model extends CI_Model {
	
	function get_records()
	{
		$query = $this->db->get('occupier_contact_person_data_entity');
		return $query->result();
	}
	
		
	function get_records_by_id($id) 
	{
		
		$this->db->where('occu_id', $id);
		$query = $this->db->get('occupier_contact_person_data_entity');
		
		return $query->result();
	}
		
	function add_record() 
	{
		$id=$this->input->post('id');
	
		if($this->input->post('contact_name') == '')
		{
		//	return;
		}
	
		$data = array(
		
			'contact_name' => $this->input->post('contact_name'),
			'contact_email' => $this->input->post('contact_email'),
			'contact_telephone' => $this->input->post('contact_telephone'),
			'contact_mobile' => $this->input->post('contact_mobile'),			
			
			'occu_id'=>$id
		);
		
		$this->db->insert('occupier_contact_person_data_entity', $data);
		$insert_id=$this->db->insert_id();
		
		return $insert_id;
	}
	
	function update_record_by_id() 
	{	
		$id=$this->input->post('id');
			
		$data = array(
		
			'contact_name' => $this->input->post('contact_name'),
			'contact_email' => $this->input->post('contact_email'),
			'contact_telephone' => $this->input->post('contact_telephone'),
			'contact_mobile' => $this->input->post('contact_mobile'),			
			
			'occu_id'=>$id
		);
		$this->db->where('occu_id',$id);
		$this->db->update('occupier_contact_person_data_entity', $data);
		
		
	}	

}