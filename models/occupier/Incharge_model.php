<?php

class Incharge_model extends CI_Model {

	function get_records()
	{
		$query = $this->db->get('occupier_incharge_data_entity');
		return $query->result();
	}


	function get_records_by_id($id)
	{

		$this->db->where('incharge_id', $id);
		$query = $this->db->get('occupier_incharge_data_entity');

		return $query->result();
	}

	function add_record()
	{
		date_default_timezone_set('Asia/Kolkata');

		try{
			$qualification ="";
			if($this->input->post('qual')!= ''){
			foreach ($this->input->post('qual') as $key => $value) {

			$this->load->model('medical/pmc_medical_model');
			$qual_str = $this->pmc_medical_model->get_records_by_id_as_row($value);
			$qualification = $qualification.' , '.$qual_str;
			}

			}
		}catch(Exception $e){

		}

		$time= strtotime($this->input->post('incharge_dob'));
		$sel_date = date('Y-m-d',$time);

		$time= strtotime($this->input->post('incharge_anniversery'));
		$incharge_anniversery = date('Y-m-d',$time);
        $incharge_name = $this->input->post('fname').' '.$this->input->post('mname').' '.$this->input->post('lname');
        $occu_email = $this->input->post('occu_email');
        $incharge_telR = $this->input->post('incharge_telR');
        $incharge_telO =$this->input->post('incharge_telO');
        $incharge_mobile = $this->input->post('incharge_mobile');
        $incharge_add1 = $this->input->post('incharge_add1');
        $incharge_add2 = $this->input->post('incharge_add2');
        $incharge_city = $this->input->post('incharge_city');
        $incharge_state = $this->input->post('incharge_state');

		$data = array(

			'incharge_name' => $this->input->post('fname').' '.$this->input->post('mname').' '.$this->input->post('lname'),
			'occu_email' => $this->input->post('occu_email'),
			'incharge_telR' => $this->input->post('incharge_telR'),
			'incharge_telO' => $this->input->post('incharge_telO'),
			'incharge_mobile' => $this->input->post('incharge_mobile'),
			'incharge_add1' => $this->input->post('incharge_add1'),
			'incharge_add2' => $this->input->post('incharge_add2'),
			'incharge_city' => $this->input->post('incharge_city'),
			'incharge_state' => $this->input->post('incharge_state'),
			'incharge_dob' => $sel_date,
			'incharge_anniversery' => $incharge_anniversery,

			'incharge_qual'=>$qualification
		);

		$this->db->insert('occupier_incharge_data_entity', $data);
		$insert_id=$this->db->insert_id();

		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,1,$page_name[1],'occupier_incharge_data_entity','incharge_id',$insert_id);		   
        return $insert_id;
	
	}

	function update_record_by_id()
	{
		date_default_timezone_set('Asia/Kolkata');
		$id=$this->input->post('incharge_id');

		$qualification ="";

		if($this->input->post('qual') !=''){

			foreach ($this->input->post('qual') as $key => $value) {

			$this->load->model('pmc/medical/pmc_medical_model');
			$qual_str = $this->pmc_medical_model->get_records_by_id_as_row($value);
			 $qualification = $qualification.' , '.$qual_str;
		}

		}

		$time= strtotime($this->input->post('incharge_dob'));
		$sel_date = date('Y-m-d',$time);

		$time= strtotime($this->input->post('incharge_anniversery'));
		$incharge_anniversery = date('Y-m-d',$time);

        $incharge_name = $this->input->post('occu_name');
        $occu_email = $this->input->post('occu_email');
        $incharge_telR = $this->input->post('incharge_telR');
        $incharge_telO =$this->input->post('incharge_telO');
        $incharge_mobile = $this->input->post('incharge_mobile');
        $incharge_add1 = $this->input->post('incharge_add1');
        $incharge_add2 = $this->input->post('incharge_add2');
        $incharge_city = $this->input->post('incharge_city');
        $incharge_state = $this->input->post('incharge_state');

		$data = array(

			'incharge_name' => $this->input->post('occu_name'),
			'occu_email' => $this->input->post('occu_email'),
			'incharge_telR' => $this->input->post('incharge_telR'),
			'incharge_telO' => $this->input->post('incharge_telO'),
			'incharge_mobile' => $this->input->post('incharge_mobile'),
			'incharge_add1' => $this->input->post('incharge_add1'),
			'incharge_add2' => $this->input->post('incharge_add2'),
			'incharge_city' => $this->input->post('incharge_city'),
			'incharge_state' => $this->input->post('incharge_state'),
			'incharge_dob' => $sel_date,
			'incharge_anniversery' => $incharge_anniversery,

			'incharge_qual'=>$qualification
		);
		$this->db->where('incharge_id',$id);
		$this->db->update('occupier_incharge_data_entity', $data);

        $incharge_details="Incharge Name:".$incharge_name."| Email:".$occu_email."| Telephone Resi:".$incharge_telR."| Telephone office:".$incharge_telO.
                          "Incharge Mobile:".$incharge_mobile."| Address:".$incharge_add1.$incharge_add2.$incharge_city.$incharge_state."| Incharge DOB:".$sel_date."| Incharge Anniversary:".$incharge_anniversery."| Incharge Qual".$qualification;
        $user_se_id=$this->session->userdata('user_id');
        $session_id=$this->session->userdata('session_id');
        $ci = get_instance();
        $ci->load->helper('log');
        add_record($user_se_id,$session_id,'occupier_incharge_data_entity','Occupier Incharge',$incharge_details,'Record Updated ','');
	}

}