<?php

class Machine_model extends CI_Model {

/////////////////// Incinerator starts////////////////////
	function get_incinerator_records()
	{
		$this->db->order_by('make','asc');
		$query = $this->db->get('incinerator');
		return $query->result();
	}
	function get_incinerator_record_by_id()
	{
		$id = $this->uri->segment('3');
		$query=$this->db->query("select * from incinerator where incinerator_id='$id'");
		return $query->result();
	}
/////////////////////Incinerator End/////////////////////	
	
	function get_make_name($id)
	{
		$query=$this->db->query("select make from incinerator where incinerator_id='$id'");
		return $query->row('make');
	}
	function delete_record($id)
	{
		$make_name=$this->get_make_name($id);
		$this->db->where('incinerator_id', $id);
		$res=$this->db->delete('incinerator');
        if($res)
        {
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,3,$page_name[1],'incinerator','incinerator_id',$id);		   
       	
		return true;
	    }
        else {
	    return false;
        }
	}

	function add_incinerator_data()
	{
		$make = $this->input->post('make');
		$capacity = $this->input->post('capacity');
		$pow_con = $this->input->post('pc');
		//$temp = $this->input->post('temp');
		$date = $this->input->post('date');
		$primary_temp = $this->input->post('primary_temp');
		$secondary_temp = $this->input->post('secondary_temp');
		$flag=0;
		$query = $this->db->query("select * from incinerator where make = '$make'");
		if($query->num_rows()>= 1)
		{
			$flag = 1;
			return $flag;
		}
		$data = array(
			'make' => $make,
			'capacity' => $capacity,
			'power_consumption' => $pow_con,
          //  'temprature' => $temp,
            'primary_temp_range' => $primary_temp,
            'secondary_temp_range' => $secondary_temp,
            'date' => $date
		);
		$this->db->insert('incinerator', $data);

		$insert_id=$this->db->insert_id();
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,1,$page_name[1],'incinerator','incinerator_id',$insert_id);		   
        return $flag;
		
	}
	
	function update_incinerator_record()
	{
		$id=$this->input->post('id');
		$make = $this->input->post('make');
		$capacity = $this->input->post('capacity');
		$pow_con = $this->input->post('pc');
		//$temp = $this->input->post('temp');
		$primary_temp = $this->input->post('primary_temp');
		$secondary_temp = $this->input->post('secondary_temp');
				
		$data = array(
			'make' => $make,
			'capacity' => $capacity,
			'power_consumption' => $pow_con,
         //   'temprature' => $temp,
            'primary_temp_range' => $primary_temp,
            'secondary_temp_range' => $secondary_temp,
           
		);
		$this->db->where('incinerator_id',$id);
		$res=$this->db->update('incinerator', $data);
        if($res)
        {
        	
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,2,$page_name[1],'incinerator','incinerator_id',$id);		   
        return true;
        }
        else
        {
            return false;
        }
	}
 //// End Incinerator functions
 
 
 /// Autoclave Functions starts
	function get_autoclave_records()
	{
		$this->db->order_by('make','asc');
		$query = $this->db->get('autoclave');
		return $query->result();
	}
	function get_autoclave_record_by_id()
	{
		$a_id=$this->uri->segment('3');		
		$query=$this->db->query("select * from autoclave where autoclave_id='$a_id'");
		return $query->result();
	}
	function get_autoclave_make_name($id)
	{
		$query=$this->db->query("select make from autoclave where autoclave_id='$id'");
		return $query->row('make');
	}
	function delete_autoclave_record($id)
	{
		$make_name=$this->get_autoclave_make_name($id);
		$this->db->where('autoclave_id', $id);
		$res=$this->db->delete('autoclave');
        if($res)
        {
        	
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,3,$page_name[1],'autoclave','autoclave_id',$id);		   
        			
		return true;
	    }
        else {
	    return false;
        }
	}

	function add_autoclave_data()
	{
		$make = $this->input->post('make');
		$capacity = $this->input->post('capacity');
		$pow_con = $this->input->post('pc');
		$temp = $this->input->post('temp');
		$date = $this->input->post('date');
		$cycle_time = $this->input->post('cycle_time');
		$pressure = $this->input->post('pressure');
		$sr_no = $this->input->post('sr_no');
		
		$flag=0;
		$query = $this->db->query("select * from autoclave where make = '$make'");
		if($query->num_rows()>= 1)
		{
			$flag = 1;
			return $flag;
		}
		$data = array(
			'make' => $make,
			'capacity' => $capacity,
			'power_consumption' => $pow_con,
            'temprature' => $temp,
            'cycle_time' =>$cycle_time,
            'pressure' => $pressure,
            'sr_no' => $sr_no,
            'date' => $date
		);
		$this->db->insert('autoclave', $data);
		
		$insert_id=$this->db->insert_id();
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,1,$page_name[1],'autoclave','autoclave_id',$insert_id);		   
        return $flag;
		
	}
	function update_autoclave_record()
	{
		$id=$this->input->post('id');
		$make = $this->input->post('make');
		$capacity = $this->input->post('capacity');
		$pow_con = $this->input->post('pc');
		$temp = $this->input->post('temp');
		$cycle_time = $this->input->post('cycle_time');
		$pressure = $this->input->post('pressure');
		$sr_no = $this->input->post('sr_no');
		$data = array(
			'make' => $make,
			'capacity' => $capacity,
			'power_consumption' => $pow_con,
            'temprature' => $temp,
            'cycle_time' =>$cycle_time,
            'pressure' => $pressure,
            'sr_no' => $sr_no,
		);
		$this->db->where('autoclave_id',$id);
		$res=$this->db->update('autoclave', $data);
        if($res)
        {
        	
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,2,$page_name[1],'autoclave','autoclave_id',$id);		   
        return true;
        }
        else
        {
            return false;
        }
	}
 //// End autoclave functions
 
 /// Shredder Functions starts
	function get_shredder_records()
	{
		$this->db->order_by('make','asc');
		$query = $this->db->get('shredder');
		return $query->result();
	}
	function get_shredder_record_by_id()
	{
		$s_id=$this->uri->segment('3');	
		$query=$this->db->query("select * from shredder where shredder_id='$s_id'");
		return $query->result();
	}
	function get_shredder_make_name($id)
	{
		$query=$this->db->query("select make from shredder where shredder_id='$id'");
		return $query->row('make');
	}
	function delete_shredder_record($id)
	{
		$make_name=$this->get_shredder_make_name($id);
		$this->db->where('shredder_id', $id);
		$res=$this->db->delete('shredder');
        if($res)
        {
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,3,$page_name[1],'shredder','shredder_id',$id);		   
        return true;
	    }
        else {
	    return false;
        }
	}

	function add_shredder_data()
	{
		$make = $this->input->post('make');
		$capacity = $this->input->post('capacity');
		$pow_con = $this->input->post('pc');
		$date = $this->input->post('date');
		$flag=0;
		$query = $this->db->query("select * from shredder where make = '$make'");
		if($query->num_rows()>= 1)
		{
			$flag = 1;
			return $flag;
		}
		$data = array(
			'make' => $make,
			'capacity' => $capacity,
			'power_consumption' => $pow_con,
			'date' => $date
		);
		$this->db->insert('shredder', $data);
		
		$insert_id=$this->db->insert_id();
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,1,$page_name[1],'shredder','shredder_id',$insert_id);		   
        return $flag;
		
	}
	function update_shredder_record()
	{
		$id=$this->input->post('id');
		$make = $this->input->post('make');
		$capacity = $this->input->post('capacity');
		$pow_con = $this->input->post('pc');
		$data = array(
			'make' => $make,
			'capacity' => $capacity,
			'power_consumption' => $pow_con,
		);
		$this->db->where('shredder_id',$id);
		$res=$this->db->update('shredder', $data);
        if($res)
        {
        $uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,2,$page_name[1],'shredder','shredder_id',$id);		   
        	
		return true;
        }
        else
        {
            return false;
        }
	}
 //// End Shredder functions

}