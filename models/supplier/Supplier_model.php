<?php
date_default_timezone_set('Asia/Kolkata');
class Supplier_model extends CI_Model {

	function get_records()
	{
		$query = $this->db->query("select * from supplier_data_entity order by supp_name");
		return $query->result();
	}

	function get_records_sort_by_order()
	{
		$this->db->order_by('supp_name','asc');
		$query = $this->db->get('supplier_data_entity');
		return $query->result();
	}
	function get_supp_details($id)
	{
		$query = $this->db->query("select * from supplier_data_entity where supp_id = $id");
		$temp['records']=$query->result();
		foreach ($temp['records'] as $row)
		{
			$supp_name = $row->supp_name;
			$supp_lastname = $row->supp_lastname;
			$supp_firstname = $row->supp_firstname;
			$supp_email = $row->supp_email;
			$supp_mobile = $row->supp_mobile;
			$supp_add1 = $row->supp_add1;
			$supp_city = $row->supp_city;
			$supp_state = $row->supp_state;
		}

		$supplier_details = "company name:".$supp_name." | Supplier Name:".$supp_firstname." ".$supp_lastname." | Address:".$supp_add1.", ".$supp_city.", ".$supp_state.
		" | Email:".$supp_email." | Mobile:".$supp_mobile;
		return $supplier_details;
	}
	function delete_record($id)
	{
		$supplier_details = "Supplier Id:".$this->get_supp_details($id);
		$this->db->where('supp_id', $id);
		$this->db->delete('supplier_data_entity');

		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,3,$page_name[1],'supplier_data_entity','supp_id',$id);		   
		
	}

	function get_supplier() {
		// $this->db->join('corporation_data_entity','supplier_data_entity.corp_id = corporation_data_entity.corp_id');
		$this->db->order_by('supp_name','asc');
		$query = $this->db->get('supplier_data_entity');
		return $query->result();
	}
	

	function get_records_by_id()
	{
	 	$id=$this->uri->segment(3);
		$this->db->where('supp_id', $id);
		$query = $this->db->get('supplier_data_entity');
		return $query->result();
	}

	function add_supplier_record($grp_no)
	{
		$supp_name = $this->input->post('supp_name');

		$flag=0;
		$query = $this->db->query("select * from supplier_data_entity where supp_name = '$supp_name'");

		if($query->num_rows()>= 1)
		{
			$flag = 1;
			return $flag;
		}

		$today_date = date('Y-m-d');

		$supp_name = $this->input->post('supp_name');
		$supp_lastname = $this->input->post('supp_lastname');
		$supp_firstname = $this->input->post('supp_firstname');
		$supp_email = $this->input->post('supp_email');
		$supp_mobile = $this->input->post('supp_mobile');
		$supp_add1 = $this->input->post('supp_add1');
		$supp_city = $this->input->post('supp_city');
		$supp_state = $this->input->post('supp_state');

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
			'company_website' => $this->input->post('company_website'),
			'supp_pincode' => $this->input->post('supp_pincode'),
			'supp_date' => $today_date,
			'contact_person_mobile'=>$this->input->post('contact_person_mobile'),
			'contact_person_email'=>$this->input->post('contact_person_email'),
			'supp_createdBy' =>$this->session->userdata('user_id'),
			'supp_type' => $this->input->post('sup_type')

		);
		$this->db->insert('supplier_data_entity', $data);
		$insert_id=$this->db->insert_id();		
		//$grp_no = $this->get_group_number();		
		$data1 = array(
		'account_name' => $supp_name,
		'group_no' => $grp_no,
		'supplier_id' => $insert_id,
		'opening_bal_type' => 'Cr',
		);
		$this->db->insert('general_ledger', $data1);		
		
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,1,$page_name[1],'supplier_data_entity','supp_id',$insert_id);		   
        return $flag;
	}

	function update_record_by_id()
	{
		$id=$this->input->post('id');

		$supp_name = $this->input->post('supp_name');
		$supp_lastname = $this->input->post('supp_lastname');
		$supp_firstname = $this->input->post('supp_firstname');
		$supp_email = $this->input->post('supp_email');
		$supp_mobile = $this->input->post('supp_mobile');
		$supp_add1 = $this->input->post('supp_add1');
		$supp_city = $this->input->post('supp_city');
		$supp_state = $this->input->post('supp_state');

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
			'company_website' => $this->input->post('company_website'),
			'supp_pincode' => $this->input->post('supp_pincode'),
			'contact_person_mobile'=>$this->input->post('contact_person_mobile'),
            'contact_person_email'=>$this->input->post('contact_person_email'),
			'supp_type' => $this->input->post('sup_type')
		);
		$this->db->where('supp_id',$id);
		$this->db->update('supplier_data_entity', $data);
		
		$insert_id=$this->db->insert_id();
			$uid = $this->session->userdata('user_id');		
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($uid,2,$page_name[1],'supplier_data_entity','supp_id',$id);		   
	        return $id;
		
	}

	function get_supplier_type_list() {
		$query=$this->db->query("select * from supplier_type order by supplier_type asc ");
		return $query->result();
	}
	
	function get_supplier_type_list_id() {
		$id=$this->uri->segment(3);
		$query=$this->db->query("select * from supplier_type where supplier_type_id = '$id' ");
		return $query->result();
	}
	
	function add_supplier_type() {
		
		$data = array(
			'supplier_type' => $this->input->post('supp_type'),
			'remark' => $this->input->post('desc'),
		);
		$this->db->insert('supplier_type', $data);
		$insert_id=$this->db->insert_id();
        return $insert_id;
		
	}
	
	function update_supplier_type() {
		$id=$this->input->post('supp_id');
		$data = array(
			'supplier_type' => $this->input->post('supp_type'),
			'remark' => $this->input->post('desc'),
		);
		$this->db->where('supplier_type_id',$id);
		$this->db->update('supplier_type', $data);
        return true;
	}
	
function get_supplier_records_using_supplier_type()
{
	$vendor_type=$this->input->post('vendor_type');
	$query = $this->db->query("select supp_id,supp_name,supp_lastname,supp_firstname from supplier_data_entity where supp_type='$vendor_type' order by supp_name asc");
    return $query->result();
}	
}
?>