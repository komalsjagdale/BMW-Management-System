<?php

class Pmc_medical_model extends CI_Model {

	function get_records()
	{
		$query = $this->db->get('qualification');
		return $query->result();
	}
	
	function get_occupier_qualification($occupier_id)
	{
		
		$query=$this->db->query("select qual_name,one.qual_id,two.qualification_id from (select * from qualification) as one left join (select * from occupier_incharge_qual_data_entity where occupier_id='$occupier_id') as two on(one.qual_id=two.qualification_id)");
		return $query->result();
	}
	
	function get_records_sort_by_order_qual()
	{
		$this->db->order_by('qual_name','asc');
		$query = $this->db->get('qualification');
		return $query->result();
	}

	function get_records_sort_by_order()
	{
		$this->db->order_by('name','asc');
		$query = $this->db->get('certification_data_entity');
		return $query->result();

	}
	
	function get_occupier_medical_asscociation($occupier_id)
	{
		
		$query=$this->db->query("select name,document_id,two.certi_id from (select * from certification_data_entity) as one left join (select * from occupier_incharge_certi_data_entity where occupier_id='$occupier_id') as two on(one.document_id=two.certi_id)");
		return $query->result();
	}
	
	function get_association_name($id)
	{
		$query=$this->db->query("select name from certification_data_entity where document_id='$id';");
		return $query->row('name');
		}
	function get_qual_name($id)
	{
		$query=$this->db->query("select qual_name from qualification where qual_id='$id';");
		return $query->row('qual_name');
	}
	
	function delete_qual($id)
	{
		$qual_name=$this->get_qual_name($id);
		$this->db->where('qual_id', $id);
		$res=$this->db->delete('qualification');
		if($res){
		$user_se_id=$this->session->userdata('session_id');			
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($user_se_id,3,$page_name[1],'qualification','qual_id',$id);	
		
		
		return true;
		}	
		else {
		return false;	
		}
		
	}

	function get_records_by_id_as_row($id)
	{

		$this->db->where('qual_id', $id);
		$query = $this->db->get('qualification');

		return $query->row('qual_name');
	}

	function get_records_by_id($id)
	{
      $id=$this->uri->segment('3');
		$this->db->where('qual_id', $id);
		$query = $this->db->get('qualification');

		return $query->result();
	}

	function add_pmc_record()
	{

		$qual_name = $this->input->post('qual_name');

		$flag=0;
		$query = $this->db->query("select * from qualification where qual_name = '$qual_name'");

		if($query->num_rows()>= 1)
		{
			$flag = 1;
			return $flag;
		}

		$data = array(

			'qual_name' => $this->input->post('qual_name')
		);
		$this->db->insert('qualification', $data);
		$insert_id=$this->db->insert_id();
		
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,1,$page_name[1],'qualification','qual_id',$insert_id);		   
        return $flag;
		
   	}


	function update_pmc_record()
	{
		$id=$this->input->post('id');
		$name=$this->input->post('qual_name');
		$data = array(

			'qual_name' => $this->input->post('qual_name')
		);
		$this->db->where('qual_id',$id);
		$res=$this->db->update('qualification', $data);

        if($res)
        {
        	
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,2,$page_name[1],'qualification','qual_id',$id);		   
			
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

			'qual_name' => $this->input->post('qual_name')
		);
		$this->db->where('qual_id',$id);
		$this->db->update('qualification', $data);


	}

	function get_records_medical()
		{
		$query = $this->db->get('certification_data_entity');
		return $query->result();
	}


	function delete_medical($id) //in use
	{
		$name=$this->get_association_name($id);
		$this->db->where('document_id', $id);
		$res=$this->db->delete('certification_data_entity');
		
		$user_se_id=$this->session->userdata('session_id');			
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($user_se_id,3,$page_name[1],'certification_data_entity','document_id',$id);
		if($res){
		return true;
		}	
		else {
		return false;	
		}
		
	}

	function get_records_by_id_medical()
	{
        $id=$this->uri->segment('3');
		$this->db->where('document_id', $id);
		$query = $this->db->get('certification_data_entity');

		return $query->result();
	}

	function add_pmc_record_medical()
	{

		$name = $this->input->post('name');
		$flag=0;
		$query = $this->db->query("select * from certification_data_entity where name = '$name'");
		if($query->num_rows()>= 1)
		{
			$flag = 1;
			return $flag;
		}
		$data = array(
			'name' => $this->input->post('name')
		);

		$this->db->insert('certification_data_entity', $data);
		$insert_id=$this->db->insert_id();
		
		$uid = $this->session->userdata('user_id');		
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($uid,1,$page_name[1],'certification_data_entity','document_id',$insert_id);		   
	        return $flag;

	}
	

	function update_pmc_record_medical()
	{
		$id=$this->input->post('id');
		$name = $this->input->post('name');
		
		
		$query = $this->db->query("select * from certification_data_entity where name = '$name' and document_id!=$id");
		if($query->num_rows()>= 1)
		{
			return false;
		}	
			
		
		$data = array(

			'name' => $this->input->post('name')
		);
		$this->db->where('document_id',$id);
		$res=$this->db->update('certification_data_entity', $data);
		if($res)
        {
        $uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,2,$page_name[1],'certification_data_entity','document_id',$id);		   
			
		return true;
        }
        else
        {
         return false;
        }
	}

	function update_record_by_id_medical()
	{
		$id=$this->input->post('id');
		$name = $this->input->post('name');
		$data = array(

			'name' => $this->input->post('name')
		);
		$this->db->where('document_id',$id);
		$this->db->update('certification_data_entity', $data);

		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,2,$page_name[1],'certification_data_entity','document_id',$id);		   
		
	}
	
	function add_scanning_machine()
	{
		$id = $this->input->post('id');
		
		$scanning_machine = $this->input->post('scanning_machine');
		$remark = $this->input->post('remark');
		
		$data = array(

			'scanning_machine' => $this->input->post('scanning_machine'),
			'remark' => $this->input->post('supp_lastname')
		);
		
		$this->db->insert('scanning_machine_master', $data);
		$id=$this->db->id();		
		
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,1,$page_name[1],'scanning_machine_master','id');		   
        return $flag;
	}
	
	

}