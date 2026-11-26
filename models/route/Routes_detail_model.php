<?php

class Routes_detail_model extends CI_Model {

	function get_records()
	{
		$query = $this->db->get('routedetails');
		return $query->result();
	}

	function get_records_by_master_id($id)
	{
		// $this->db->where('route_master_id', $id);
		// $query = $this->db->get('routedetails');
		// $query = $this->db->query("select * from routedetails where route_master_id='$id' order by arrival_time asc;");
		$query = $this->db->query("select b.occu_name,b.occu_add1,b.discontinue_status,r.* from routedetails r,bmwregistration b where r.hce_id=b.occupier_id and r.route_master_id='$id' and b.discontinue_status=0 order by r.arrival_time asc;");

		
		return $query->result();
	}

	function get_records_by_id($id)
	{
		$this->db->where('route_detail_id', $id);
		$query = $this->db->get('routedetails');
		return $query->result();
	}

	function add_record()
	{
		$today_date = date('Y-m-d');
		$data = array(

			'supp_name' => $this->input->post('supp_name'),
			'supp_lastname' => $this->input->post('supp_lastname'),
			'supp_firstname' => $this->input->post('supp_firstname'),
			'supp_email' => $this->input->post('supp_email'),
			'supp_telephone' => $this->input->post('supp_telephone'),
			'supp_mobile' => $this->input->post('supp_mobile'),
			'supp_faxno' => $this->input->post('supp_faxno'),
			'supp_add1' => $this->input->post('supp_add1'),
			'supp_add2' => $this->input->post('supp_add2'),
			'supp_city' => $this->input->post('supp_city'),
			'supp_state' => $this->input->post('supp_state'),
			'supp_website' => $this->input->post('supp_website'),
			'supp_date' => $today_date,
			'supp_createdBy' => $this->session->userdata('user_id')

		);
		$this->db->insert('supplier_data_entity', $data);
		return;
	}

	function update_record_by_id()
	{
		$id=$this->input->post('id');

		$data = array(

			'supp_name' => $this->input->post('supp_name'),
			'supp_lastname' => $this->input->post('supp_lastname'),
			'supp_firstname' => $this->input->post('supp_firstname'),
			'supp_email' => $this->input->post('supp_email'),
			'supp_telephone' => $this->input->post('supp_telephone'),
			'supp_mobile' => $this->input->post('supp_mobile'),
			'supp_faxno' => $this->input->post('supp_faxno'),
			'supp_add1' => $this->input->post('supp_add1'),
			'supp_add2' => $this->input->post('supp_add2'),
			'supp_city' => $this->input->post('supp_city'),
			'supp_state' => $this->input->post('supp_state'),
			'supp_website' => $this->input->post('supp_website'),
		);
		$this->db->where('supp_id',$id);
		$this->db->update('supplier_data_entity', $data);


	}

}