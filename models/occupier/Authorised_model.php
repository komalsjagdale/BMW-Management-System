<?php

class Authorised_model extends CI_Model {

	function get_records()
	{
		$query = $this->db->get('occupier_authoroized_data_entity');
		return $query->result();
	}


	function get_records_by_id($id)
	{
		$this->db->where('occu_id', $id);
		$query = $this->db->get('occupier_authoroized_data_entity');

		return $query->result();
	}

	function add_record($id)
	{
		date_default_timezone_set('Asia/Kolkata');

		$this->db->where('occu_id', $id);
		$query = $this->db->get('occupier_authoroized_data_entity');

		if($query->num_rows() >= 1)
		{
			return;
		}


		$time= strtotime($this->input->post('autho_dob'));
		$sel_date = date('Y-m-d',$time);

		$time= strtotime($this->input->post('autho_anniversary'));
		$autho_anniversary = date('Y-m-d',$time);

		$data = array(

			'autho_firstname' => $this->input->post('autho_firstname'),
			'autho_lastname' => $this->input->post('autho_lastname'),
			'auth_email' => $this->input->post('auth_email'),
			'autho_telephone' => $this->input->post('autho_telephone'),
			'autho_dob' => $sel_date,
			'autho_anniversary' => $autho_anniversary,
			'autho_add1' => $this->input->post('autho_add1'),
			'autho_add2' => $this->input->post('autho_add2'),
			'autho_mobile' => $this->input->post('autho_mobile'),
			'autho_city' => $this->input->post('autho_city'),
			'autho_state' => $this->input->post('autho_state'),
			'autho_mname' => $this->input->post('autho_mname'),

			'occu_id'=>$id
		);

		$this->db->insert('occupier_authoroized_data_entity', $data);
		$insert_id=$this->db->insert_id();

		return $insert_id;
	}

	function update_record_by_id()
	{
		date_default_timezone_set('Asia/Kolkata');
		$id=$this->input->post('id');

		$time= strtotime($this->input->post('autho_dob'));
		$sel_date = date('Y-m-d',$time);

		$time= strtotime($this->input->post('autho_anniversary'));
		$autho_anniversary = date('Y-m-d',$time);

		$data = array(

			'autho_firstname' => $this->input->post('autho_firstname'),
			'autho_lastname' => $this->input->post('autho_lastname'),
			'auth_email' => $this->input->post('auth_email'),
			'autho_telephone' => $this->input->post('autho_telephone'),
			'autho_dob' => $sel_date,
			'autho_anniversary' => $autho_anniversary,
			'autho_add1' => $this->input->post('autho_add1'),
			'autho_add2' => $this->input->post('autho_add2'),
			'autho_mobile' => $this->input->post('autho_mobile'),
			'autho_city' => $this->input->post('autho_city'),
			'autho_state' => $this->input->post('autho_state'),
			'autho_mname' => $this->input->post('autho_mname'),

			'occu_id'=>$id
		);
		$this->db->where('occu_id',$id);
		$this->db->update('occupier_authoroized_data_entity', $data);

		$details="Name:".$this->input->post('autho_firstname')."| Email:".$this->input->post('auth_email')."| Telephone ".$this->input->post('autho_telephone').
                          "| Mobile:".$this->input->post('autho_mobile')."| Address:".$this->input->post('autho_add1').$this->input->post('autho_add2').$this->input->post('autho_city').$this->input->post('autho_state')
                          ."| DOB".$sel_date."| Anniversary".$autho_anniversary;
        $user_se_id=$this->session->userdata('user_id');
        $session_id=$this->session->userdata('session_id');
        $ci = get_instance();
        $ci->load->helper('log');
        add_record($user_se_id,$session_id,'occupier_authoroized_data_entity','Occupier Authorized Person',$details,'Record Added ','');

	}

}