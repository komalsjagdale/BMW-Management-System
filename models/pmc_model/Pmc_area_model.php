<?php

class Pmc_area_model extends CI_Model {
	
	function get_records()
	{
		$query = $this->db->query("select * from area_data_entity order by area_name");
		return $query->result();
	}

	function get_records_sort_by_order()
	{
		$corpoation= $this->session->userdata('corporation');
		if($corpoation==0) 
		{
			// $query = $this->db->query("select one.*, two.username from (select  * from area_data_entity order by area_name asc)as one left join(select concat(FirstName,' ',LastName)as username, user_id from users)as two on(one.supervisor=two.user_id)");
			$query = $this->db->query("select one.*, two.username,zonename  from (select  * from area_data_entity a, zone_master z where a.corp_id=z.z_id order by area_name asc)as one left join(select concat(FirstName,' ',LastName)as username, user_id from users)as two on(one.supervisor=two.user_id)");
		}
		else
		{
			// $query = $this->db->query("select one.*, two.username from (select  * from area_data_entity where area_id in($corpoation) order by area_name asc)as one left join(select concat(FirstName,' ',LastName)as username, user_id from users)as two on(one.supervisor=two.user_id)");
			$query = $this->db->query("select one.*, two.username,zonename from (select  * from area_data_entity a, zone_master z where a.corp_id=z.z_id and area_id in($corpoation) order by area_name asc)as one left join(select concat(FirstName,' ',LastName)as username, user_id from users)as two on(one.supervisor=two.user_id)");
		}

		return $query->result();
	}
	
	
	function get_time()
	{
		$this->db->order_by('working_time','asc');
		$query = $this->db->get('working_time');
		return $query->result();
	}
	

	function get_records_by_id()
	{
        $id=$this->uri->segment('3');
		$this->db->where('area_id', $id);
		$query = $this->db->get('area_data_entity');

		return $query->result();
	}

	function add_pmc_record()
	{
		$area_name = $this->input->post('area_name');
		$flag=0;
		$query = $this->db->query("select * from area_data_entity where area_name = '$area_name'");

		if($query->num_rows()>= 1)
		{
			$flag = 1;
			return $flag;
		}

		$data = array(

			'area_name' => $this->input->post('area_name'),
			'corp_id' => $this->input->post('zone_id'),

		);
		$this->db->insert('area_data_entity', $data);
		$insert_id=$this->db->insert_id();
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,1,$page_name[1],'area_data_entity','area_id',$insert_id);		   
        return $flag;
		
	}

	function update_pmc_record()
	{
		$id=$this->input->post('id');
		$area_name= $this->input->post('area_name');

		$data = array(
		  	'area_name' => $this->input->post('area_name'),
			'corp_id' => $this->input->post('zone_id'),
			// 'supervisor' => $this->input->post('supervisor'),
		);
		$this->db->where('area_id',$id);
		$res=$this->db->update('area_data_entity', $data);
		if($res)
        {
        $uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,2,$page_name[1],'area_data_entity','area_id',$id);		   
		return true;
        }
        else
        {
        return false;
        }
	}

	function get_area_name($id)
	{
		$query=$this->db->query("select area_name from area_data_entity where area_id='$id';");
		return $query->row('area_name');
	}

	function delete_record($id)
	{
		$area_name=$this->get_area_name($id);
		$this->db->where('area_id', $id);
		$res=$this->db->delete('area_data_entity');
        if($res)
        {
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,3,$page_name[1],'area_data_entity','area_id',$id);	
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

			'area_name' => $this->input->post('area_name'),
			'corp_id' => $this->session->userdata('corp_id'),

		);
		$this->db->where('area_id',$id);
		$this->db->update('area_data_entity', $data);
	}

	function get_area_wise_supervisor($area_id)
	{
		$query = $this->db->query("select one.*, two.username, two.mobile_no from (select * from area_data_entity where area_id=$area_id order by area_name asc)as one left join(select concat(FirstName,' ',LastName)as username, user_id,mobile_no from users)as two on(one.supervisor=two.user_id)");

		return $query->result();
	}
	
}
