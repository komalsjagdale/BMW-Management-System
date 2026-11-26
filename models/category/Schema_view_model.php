<?php

class Schema_view_model extends CI_Model {

	function get_records()
	{
		$query = $this->db->get('billing_schema_view');
		return $query->result();
	}

	function get_record_by_name($name)
	{

		$this->db->where('schema_name', $name);
		$query = $this->db->get('billing_schema_view');

		if($query->num_rows >= 1)
		{
			return -1;
		}

		return 0;
	}
	function get_billing_name_by_id($id)
	{
		$query = $this->db->query("select schema_name from billing_schema_view where billing_schema_id= '$id';");
		return $query->row('schema_name');
	}
	
	function get_records_by_division_name($division_name)
	{

		$this->db->where('name', $division_name);
		$this->db->join('division_data_entity','division_data_entity.div_id = billing_schema_view.division_id');
		$query = $this->db->get('billing_schema_view');

		return $query->result();
	}

	function get_records_by_division_id($id)
	{

		$this->db->where('division_id', $id);
		$this->db->join('division_data_entity','division_data_entity.div_id = billing_schema_view.division_id');
		$query = $this->db->get('billing_schema_view');

		return $query->result();
	}

	function get_records_sort_by_order()
	{
		// $query = $this->db->query('select one.* from (select bs.*,d.name,d.div_id,c.cat_id,c.category_name from billing_schema_view bs,division_data_entity d,category_data_entity c where bs.division_id=d.div_id and bs.category_id=c.cat_id) as one inner join(select max(billing_schema_trans_id) as billing_schema_trans_id from billing_schema_view group by billing_schema_code having max(updated_date)) as two on(one.billing_schema_trans_id=two.billing_schema_trans_id) order by billing_schema_code;');
		$query = $this->db->query(" SELECT one.*, IF(one.billing_freq = 'F','Yearly', IF(one.billing_freq = 'M','Monthly', IF(one.billing_freq = 'Q','Quarterly', IF(one.billing_freq = 'H','Half Yr','')))) AS billing_frequency FROM  (select bs.*,d.name,d.div_id,c.cat_id,c.category_name from billing_schema_view bs,division_data_entity d,category_data_entity c where bs.division_id=d.div_id and bs.category_id=c.cat_id) as one inner join(select max(billing_schema_trans_id) as billing_schema_trans_id from billing_schema_view group by billing_schema_code having max(updated_date)) as two on(one.billing_schema_trans_id=two.billing_schema_trans_id)  ORDER BY one.billing_schema_code ");
		
		return $query->result();
	}
	
	function get_billing_schema_records_for_occupier()
	{
		
		$query=$this->db->query("select * from (select monthly_charges,billing_bedwise,billing_schema_code,billing_schema_id,d.name,d.div_id,c.cat_id,c.category_name,if(billing_bedwise='Y',bed_rate,monthly_charges)as bed_rate,transport, if(billing_freq='F','Yearly', if(billing_freq='M', 'monthly', if(billing_freq='Q', 'quarterly',if(billing_freq='H', 'Half Yr',''))))as billing_freq,billing_schema_trans_id from billing_schema_view bs,division_data_entity d,category_data_entity c where bs.division_id=d.div_id and bs.category_id=c.cat_id) as one inner join(select max(billing_schema_trans_id) as billing_schema_trans_id from billing_schema_view group by billing_schema_code ) as two on(one.billing_schema_trans_id=two.billing_schema_trans_id)");
		return $query->result();
	}
	
	function get_billing_schema_records_for_occupier2($id)
    {
        $query=$this->db->query("select * from (select billing_bedwise,billing_schema_code,billing_schema_id,d.name,d.div_id,c.cat_id,c.category_name,if(billing_bedwise='Y',bed_rate,monthly_charges)as bed_rate,transport, if(billing_freq='F','Yearly', if(billing_freq='M', 'monthly', if(billing_freq='Q', 'quarterly',if(billing_freq='H', 'Half Yr',''))))as billing_freq,billing_schema_trans_id from billing_schema_view bs,division_data_entity d,category_data_entity c, bmwregistration r where bs.billing_schema_id = r.occu_schema_id and bs.division_id=d.div_id and bs.category_id=c.cat_id and r.occupier_id = '$id') as one inner join(select max(billing_schema_trans_id) as billing_schema_trans_id from billing_schema_view group by billing_schema_code having max(updated_date) ) as two on(one.billing_schema_trans_id=two.billing_schema_trans_id) order by billing_schema_code");
        return $query->result();
    }
	
	// sales_bsticker
	function get_records_sort_by_order_sales_bsticker()
	{
		$query = $this->db->query('select * from billing_schema_view order by schema_name asc,updated_date asc');
		return $query->result();
	}
	
	// sales_details_bsticker
	function get_records_sort_by_order_bstikcer()
	{
		$query = $this->db->query('select * from billing_schema_view order by schema_name asc,updated_date asc');
		return $query->result();
	}
	
	
	function get_schema_name()
	{
		$id = $this->input->post('div_id');
		$query = $this->db->query("select * from billing_schema_view where division_id= '$id';");
		return $query->result();
	}
	/*
	function get_records_by_id($id)
	{
		$this->db->where('billing_schema_trans_id', $id);
        $this->db->join('division_data_entity','division_data_entity.div_id = billing_schema_view.division_id');
		 $this->db->join('category_data_entity','category_data_entity.cat_id = billing_schema_view.category_id');
		$query = $this->db->get('billing_schema_view');

		return $query->result();
	}
    */
    function get_billing_schema_records($id)
    {
        $query=$this->db->query("select * from billing_schema_view bs ,division_data_entity d where d.div_id=bs.division_id and billing_schema_trans_id='$id';");
        return $query->result();
    }

	function add_record()
	{

		$time=strtotime($this->input->post('updated_date'));
		$updated = date('Y-m-d',$time);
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
			'supp_date' => $today_date,
			'supp_createdBy' => $this->session->userdata('user_id')

		);
		$this->db->insert('supplier_data_entity', $data);
		return;
	}

	function update_record_by_id()
	{
		$id=$this->input->post('id');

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
		);
		$this->db->where('supp_id',$id);
		$this->db->update('supplier_data_entity', $data);


	}

}
