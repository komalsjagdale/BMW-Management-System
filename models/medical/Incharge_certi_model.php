<?php

class incharge_certi_model extends CI_Model {

	function get_records()
	{
		$query = $this->db->get('occupier_incharge_certi_data_entity');
		return $query->result();
	}

	function get_records_by_id($id)
	{
		$this->db->where('occupier_incharge_id',$id);
		$query = $this->db->get('occupier_incharge_certi_data_entity');
		return $query->result();
	}

	function update_pmc_record()
	{
		$id=$this->input->post('id');
		$data = array(

			'qual_name' => $this->input->post('qual_name')
		);
		$this->db->where('qual_id',$id);
		$this->db->update('occupier_incharge_certi_data_entity', $data);
	}

	function add_occupier_incharge_certificates($incharge_id)
	{
			$assoc=$this->input->post('assoc');
			
			$this->db->query("delete from occupier_incharge_certi_data_entity where occupier_id = '$incharge_id'");

			$data = array(
		    	'occupier_id' => $incharge_id,
			'certi_id' => $assoc
			);
			$this->db->insert('occupier_incharge_certi_data_entity', $data);
			$insert_id=$this->db->insert_id();

	}

}
