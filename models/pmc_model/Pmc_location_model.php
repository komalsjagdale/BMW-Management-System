<?php

class Pmc_location_model extends CI_Model {

	function get_records()
	{
		$query = $this->db->get('location_data_entity');
		return $query->result();
	}

	function get_zone_records() {
		$query = $this -> db -> query("select * from zone_master order by zonename asc");
		return $query -> result();
	}
	function get_mpcb_zone_list()
	{
			$query = $this->db->query("select  * from mpcb_zone group by mpcb_zone_name order by mpcb_zone_name asc");
		
		return $query->result();
	}

	function get_records_sort_by_order(){
	    // $this->db->order_by('loc_name','asc');
		// $query = $this->db->get('location_data_entity');
		$query = $this->db->query("select one.*,two.area_name from location_data_entity as one left join (select * from area_data_entity)as two on one.area_id = two.area_id");
		return $query->result();
	}

	function get_lname($id)
	{
		$query=$this->db->query("select loc_name from location_data_entity where loc_id='$id';");
		return $query->row('loc_name');

	}
	function delete_record($id)
	{
		$loc_name=$this->get_lname($id);
		$this->db->where('loc_id', $id);
		$res=$this->db->delete('location_data_entity');
        if($res)
        {
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,3,$page_name[1],'location_data_entity','loc_id',$id);		
			
		return true;
        }
        else {
            return false;
        }
	}

	function get_records_by_id($id)
	{
         $id=$this->uri->segment('3');
		$this->db->where('loc_id', $id);
		$query = $this->db->get('location_data_entity');

		return $query->result();
	}

	function add_pmc_record()
	{
		$loc_name = $this->input->post('loc_name');

		$flag=0;
		$query = $this->db->query("select * from location_data_entity where loc_name = '$loc_name'");

		if($query->num_rows()>= 1)
		{
			$flag = 1;
			return $flag;
		}
		$data = array(

			'loc_name' => $this->input->post('loc_name'),
			'corp_id' => $this->session->userdata('corp_id'),
			'area_id' => $this->input->post('occu_area'),
		);
		$this->db->insert('location_data_entity', $data);

		$insert_id=$this->db->insert_id();
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,1,$page_name[1],'location_data_entity','loc_id',$insert_id);		   
        return $flag;

	}

	function update_pmc_record()
	{
		$id=$this->input->post('id');
		$loc_name= $this->input->post('loc_name');
		$data = array(

			'loc_name' => $this->input->post('loc_name'),
			'corp_id' => $this->session->userdata('corp_id'),
			'area_id' => $this->input->post('occu_area'),

		);
		$this->db->where('loc_id',$id);
		$res=$this->db->update('location_data_entity', $data);
		if($res)
		{
					
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,2,$page_name[1],'location_data_entity','loc_id',$id);		   
			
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

}