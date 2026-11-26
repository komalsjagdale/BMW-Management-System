<?php

class Corporation_model extends CI_Model {
	
	function get_records()
	{
		$query = $this->db->get('corporation_data_entity');
		return $query->result();
	}
	
	function get_records_for_bag()
	{
		$this->db->join('bag_stock_data_entity','bag_data_entity.bag_id = bag_stock_data_entity.bag_id');
		$this->db->join('bag_price_data_entity','bag_data_entity.bag_id = bag_price_data_entity.bag_id');
		
		
		$query = $this->db->get('bag_data_entity');
		return $query->result();
	}
	
	function get_records_by_id($id) 
	{
		$this->db->join('bag_stock_data_entity','bag_data_entity.bag_id = bag_stock_data_entity.bag_id');
		$this->db->join('bag_price_data_entity','bag_data_entity.bag_id = bag_price_data_entity.bag_id');
		$this->db->join('corporation_data_entity','bag_data_entity.corp_id = corporation_data_entity.corp_id');
		$this->db->where('bag_data_entity.bag_id', $id);
		$query = $this->db->get('bag_data_entity');
		
		return $query->result();
	}
		
	function add_record() 
	{
		$data = array(
		
			'insurance_name' => $this->input->post('name'),
			'insurance_type' => $this->input->post('type'),
			'insurance_price' => $this->input->post('price'),
			'insurance_duration' => $this->input->post('duration'),
			
		);
		$this->db->insert('insurance', $data);
		return;
	}
	
	function update_record_by_id() 
	{	
		$id=$this->input->post('id');
		
	//	$desc =""+ SMALL 12X20 ( 1 PKT = 100 BAGS )"
		
		$data = array(
		
			'width' => $this->input->post('name'),
			'height' => $this->input->post('type'),
			'color' => $this->input->post('price'),
			'bag_capacity' => $this->input->post('duration'),
			'bag_weight50'=>$this->input->post('duration'),
			'bag_reorder' => $this->input->post('name'),
			'bag_alarm' => $this->input->post('type'),
			'bags_description' =>$desc,
			'remark' => $this->input->post('duration'),
			'corp_id'=>$this->input->post('duration'),
		);
		$this->db->where('bag_id',$id);
		$this->db->update('bag_data_entity', $data);
		
		
	}	

}