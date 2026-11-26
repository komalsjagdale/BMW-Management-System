<?php

class Pmc_type_of_estb_model extends CI_Model {

	function get_records()
	{
		$query = $this->db->get('type_establishment_data_entry');
		return $query->result();
	}

	function get_records_sort_by_order()
	{
		$this->db->order_by('est_type','asc');
		$query = $this->db->get('type_establishment_data_entry');
		return $query->result();
	}

	function get_records_by_id($id)
	{
       $id=$this->uri->segment('3');
		$this->db->where('estid', $id);
		$query = $this->db->get('type_establishment_data_entry');

		return $query->result();
	}

	function add_pmc_record()
	{
		$est_type = $this->input->post('est_type');
		$flag=0;
		$query = $this->db->query("select * from type_establishment_data_entry where est_type = '$est_type'");
		if($query->num_rows()>= 1)
		{
			$flag = 1;
			return $flag;
		}
		$data = array(

			'est_type' => $this->input->post('est_type'),
		);
		$this->db->insert('type_establishment_data_entry', $data);
		
		$insert_id=$this->db->insert_id();
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,1,$page_name[1],'type_establishment_data_entry','estid',$insert_id);		   
        return $flag;
		
	}

	function update_pmc_record()
	{
		$id=$this->input->post('id');

		$est_type = $this->input->post('est_type');
		$data = array(

			'est_type' => $this->input->post('est_type'),
		);
		$this->db->where('estid',$id);
		$res=$this->db->update('type_establishment_data_entry', $data);
		if($res)
        {
        	
		$insert_id=$this->db->insert_id();
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,2,$page_name[1],'type_establishment_data_entry','estid',$id);	
		return true;
		}
        else {
	    return false;
        }
	}

	function update_record_by_id()
	{
		$id=$this->input->post('id');

		$data = array(

			'est_type' => $this->input->post('est_type'),

		);
		$this->db->where('estid',$id);
		$this->db->update('type_establishment_data_entry', $data);


	}
	function get_name($id)
	{
		$query=$this->db->query("select est_type from type_establishment_data_entry where estid='$id';");
		return $query->row('est_type');
	}
	
	function delete_record($id)
	{
		$est_type=$this->get_name($id);
		$this->db->where('estid', $id);
		$res=$this->db->delete('type_establishment_data_entry');
        if($res)
        {
        	
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,3,$page_name[1],'type_establishment_data_entry','estid',$id);	
		return true;	
		}
        else {
        return false;
        }
	}

}