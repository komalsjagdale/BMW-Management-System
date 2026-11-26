<?php

class Pmc_ward_model extends CI_Model {

	function get_records()
	{
	    $this->db->order_by('ward_num',' asc');
		$query = $this->db->get('ward_data_entity');
		return $query->result();
	}

	function get_records_sort_by_order()
	{
		$this->db->order_by('ward_name','asc');
		$query = $this->db->get('ward_data_entity');
		return $query->result();
	}

	function get_ward_name($id)
	{
		$query=$this->db->query("select ward_num,ward_name from ward_data_entity where ward_id='$id';");
		return $query->row('ward_name');
	}

	function delete_record($id) //in use
	{
		$ward_name=$this->get_ward_name($id);
		$this->db->where('ward_id', $id);
		$res=$this->db->delete('ward_data_entity');
		if($res){
		$user_se_id=$this->session->userdata('session_id');			
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($user_se_id,3,$page_name[1],'ward_data_entity','ward_id',$id);
		
		return true;
		}	
		else {
		return false;	
		}
		
	}

/*	function delete_record($id)
	{
		$query=$this->db->query("select ward_num,ward_name from ward_data_entity where ward_id='$id';");
		$temp['records']=$query->result();
		foreach($temp['records'] as $row)
		{
			$ward_num=$row->ward_num;
			$ward_name=$row->ward_name;
		}

		$this->db->where('ward_id', $id);
		$res=$this->db->delete('ward_data_entity');
        if($res)
        {
        $uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,3,$page_name[1],'ward_data_entity','ward_id',$id);	
			
		 return true;
        }
        else {
            return false;
        }
	}	*/

	function get_records_by_id()
	{
       $id=$this->uri->segment('3');
		$this->db->where('ward_id', $id);
		$query = $this->db->get('ward_data_entity');

		return $query->result();
	}

	function add_pmc_record()
	{
		$ward_num = $this->input->post('ward_num');
		$ward_name = $this->input->post('ward_name');

	//	$ward_details="Ward No :".$ward_num."| Ward Name :".$ward_name;
		$flag=0;
		$query = $this->db->query("select * from ward_data_entity where ward_num = '$ward_num'");

		if($query->num_rows()>= 1)
		{
			$flag = 1;
			return $flag;
		}
		$query = $this->db->query("select * from ward_data_entity where ward_name = '$ward_name'");
		if($query->num_rows()>= 1)
		{
			$flag = 1;
			return $flag;
		}
		$data = array(

			'remark' => $this->input->post('remark'),
			'ward_name' => $this->input->post('ward_name'),
			'ward_num'  => $this->input->post('ward_num'),
		);
		$this->db->insert('ward_data_entity', $data);
		$insert_id=$this->db->insert_id();
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,1,$page_name[1],'ward_data_entity','ward_id',$insert_id);		   
		return $flag;
		
	}

	function update_pmc_record()
	{
		$id=$this->input->post('id');
		$ward_name = $this->input->post('ward_name');
		$ward_num=$this->input->post('ward_num');

	//	$ward_details="Ward No :".$ward_num." | Ward Name :".$ward_name;

		$data = array(

		    'remark' => $this->input->post('remark'),
			'ward_name' => $this->input->post('ward_name'),
			'ward_num'  => $this->input->post('ward_num'),

		);
		$this->db->where('ward_id',$id);
		$res=$this->db->update('ward_data_entity', $data);
        if($res)
        {
        $uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,2,$page_name[1],'ward_data_entity','ward_id',$id);		   
		return true;
        }
        else
        {
         return false;
        }
	}

	function update_record_by_id()
	{
		$id=$this->input->post('id');
		$data = array(

		    'remark' => $this->input->post('remark'),
			'ward_name' => $this->input->post('ward_name'),
			'ward_num'  => $this->input->post('ward_num'),

		);
		$this->db->where('ward_id',$id);
		$this->db->update('ward_data_entity', $data);

	}


}