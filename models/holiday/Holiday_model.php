<?php date_default_timezone_set('Asia/Kolkata');

class Holiday_model extends CI_Model {

	function get_records()
	{
		$query = $this->db->get('holiday_master');
		return $query->result();
	}

	function get_records_sort_by_order()
	{
		$this->db->order_by('holiday_desc','asc');
		$query = $this->db->get('holiday_master');
		return $query->result();
	}
	function get_holiday_details($id)
	{
		$query = $this->db->query("select * from holiday_master where holiday_Id = $id");
		$temp['records']=$query->result();
		foreach ($temp['records'] as $row)
		{
			$holiday_date = $row->holiday_date;
			$holiday_desc = $row->holiday_desc;
			$holiady_details = $holiday_date.$holiday_desc;
		}
		$holiday_details = $holiday_date."|".$holiday_desc;
        return $holiday_details;
	}
	
	
	function delete_record($id)
	{
		
		//$this->db->where('holiday_Id', $id);
		//$this->db->delete('holiday_location');
        $this->db->where('holiday_Id', $id);
        $this->db->delete('holiday_master');
		
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,3,$page_name[1],'holiday_master','holiday_Id',$id);		   
	}

	function get_records_by_id_as_row($id)
	{
		$id=$this->uri->segment('3');
		$this->db->where('holiday_Id', $id);
		$query = $this->db->get('holiday_master');
		return $query->result();
	}
	function get_records_by_id($id)
	{
		
		$this->db->where('holiday_Id', $id);
		$query = $this->db->get('holiday_master');
		return $query->result();
	}

    function get_selected_location($id)
    {
        $query=$this->db->query("select * from holiday_master where holiday_Id='$id'");
        return $query->result();
    }

	function add_holiday_record()
	{
		$time = strtotime($this->input->post('holiday_date'));
		$select_date = date('y-m-d',$time);
		$flag=0;
		$query = $this->db->query("select * from holiday_master where holiday_date = '$select_date'");
		if($query->num_rows()>= 1)
		{
			$flag = 1;
			return $flag;
		}

			$data = array(
			'holiday_date' =>$select_date ,
			'holiday_desc' => $this->input->post('holiday_desc'),
			);
		$this->db->insert('holiday_master', $data);
        $insert_id=$this->db->insert_id();

        /*$data['rec']=$this->input->post('holiday');

        foreach ($data['rec'] as $key => $value) {
            $locations .= $value . ',';
        $data = array(
            'loc_id' =>$value,
            'holiday_Id' => $insert_id,
        );
            $this->db->insert('holiday_location', $data);
        }*/

        		
		$insert_id=$this->db->insert_id();
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,1,$page_name[1],'holiday_master','holiday_Id',$insert_id);		   
        return $flag;	
	}

	function update_holiday_record()
	{
		$time = strtotime($this->input->post('holiday_date'));
		$select_date = date('y-m-d',$time);
		$id=$this->input->post('id');
        $locations='';
		$data = array(
			'holiday_date' => $select_date,
			'holiday_desc' => $this->input->post('holiday_desc')
		);
		$this->db->where('holiday_Id',$id);
		$this->db->update('holiday_master', $data);

       /* $data['rec']=$this->input->post('holiday');
        $query=$this->db->query("delete from holiday_location where holiday_Id='$id'");
        foreach ($data['rec'] as $key => $value) {
            $locations .= $value . ',';
        $data = array(
            'loc_id' =>$value,
            'holiday_Id' => $id,
        );
            $this->db->insert('holiday_location', $data);
            $insert_id=$this->db->insert_id();
        }*/

        
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,2,$page_name[1],'holiday_master','holiday_Id',$id);		   
        return $id;
		
    }

	function update_record_by_id()
	{
		$id=$this->input->post('id');

		$time = strtotime($this->input->post('holiday_date'));
		$select_date = date('y-m-d',$time);
		$data = array(
			'holiday_desc' => $this->$select_date,
			'holiday_date' => $this->input->post('holiday_date'),
		);
		$this->db->where('holiday_Id',$id);
		$this->db->update('holiday_master', $data);
	}

    function get_company_location_records()
    {
        $query=$this->db->query("select loc_name,loc_id from company_location order by loc_name");
        return $query->result();

        }

}