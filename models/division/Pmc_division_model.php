<?php

class Pmc_division_model extends CI_Model 
{

	function get_records()
	{
		$corpoation= $this->session->userdata('corporation');
		if($corpoation==0)
		{
			$query = $this->db->query("select  * from division_data_entity order by name asc");
		}
		else
		{
			$query = $this->db->query("select  * from division_data_entity where corp_id in($corpoation) order by name asc");
		}
		return $query->result();
	}
	function get_division_list_records()
	{
		// $query = $this->db->query("select one.*, two.area_name from (select * from division_data_entity order by name asc) as one left join(select * from area_data_entity)as two on (one.corp_id=two.area_id)");
		// $query = $this->db->query("select one.*,two.loc_name,three.area_name from (select * from division_data_entity order by name asc)as one left join (select * from location_data_entity)as two on one.loc_id=two.loc_id left join (select * from area_data_entity)as three on two.area_id = three.area_id");
		$query = $this->db->query("select one.*,two.loc_name,three.area_name,four.zonename,five.mpcb_zone_name,six.ward_name from (select * from division_data_entity order by name asc)as one  left join (select * from location_data_entity)as two on (one.loc_id=two.loc_id)  left join (select * from area_data_entity)as three on (one.corp_id = three.area_id) left join (select * from zone_master)as four on (one.zone = four.z_id) left join (select * from mpcb_zone)as five on (one.mpcb_zone = five.mpcb_z_id) left join (select * from ward_data_entity)as six on (one.occu_ward = six.ward_id)");

		return $query->result();
	}

	function get_village_list_records()
	{
		
		$query = $this->db->query("select * from city_village_master order by city_name");

		return $query->result();
	}

	function get_division_name($id)
	{
		$query=$this->db->query("select name from division_data_entity where div_id='$id'");
		return $query->row('name');
	}

	function get_records_village_id()
	{
		$id = $this->uri->segment('3');
		
		
			$query=$this->db->query("select * from city_village_master where id='$id'");
			return $query->result();
	}














	function delete_record($id)
	{
		$division_name ="div_id :" .$this -> get_division_name($id);
		$this -> db -> where('div_id', $id);
		$res=$this->db->delete('division_data_entity');
		if($res){
			$user_se_id=$this->session->userdata('session_id');
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($user_se_id,3,$page_name[1],'division_data_entity','div_id',$id);
			return true;
		}
		else {
			return false;
		}
	}
	function get_records_by_id()
	{
		$id = $this->uri->segment('3');
		// $query=$this->db->query("select one.*, two.area_id from (select * from division_data_entity d where div_id='$id')as one left join(select * from area_data_entity)as two on(one.corp_id=two.area_id)");

		// 		$query=$this->db->query("select one.*,two.loc_name,three.area_name,three.area_id,four.zonename,five.mpcb_zone_name,six.ward_name from (select * from division_data_entity d where div_id='$id') as one left join (select * from location_data_entity)as two on (one.loc_id=two.loc_id) 
// left join (select * from area_data_entity)as three on (two.area_id = three.area_id)
// left join (select * from zone_master)as four on (three.area_id = four.z_id)
// left join (select * from mpcb_zone)as five on (four.mpcb_z_id = five.mpcb_z_id)
// left join (select * from ward_data_entity)as six on (five.ward_id = six.ward_id) order by one.name asc");
		
$query=$this->db->query("select one.*,two.loc_name,three.area_name,three.area_id,four.zonename,five.mpcb_zone_name,six.ward_name from (select * from division_data_entity d where div_id='$id') as one 
left join (select * from location_data_entity)as two on (one.loc_id=two.loc_id) 
left join (select * from area_data_entity)as three on (one.corp_id = three.area_id)
left join (select * from zone_master)as four on (one.zone = four.z_id)
left join (select * from mpcb_zone)as five on (one.mpcb_zone = five.mpcb_z_id)
left join (select * from ward_data_entity)as six on (one.occu_ward = six.ward_id) order by one.name asc");
return $query->result();
	}
	function get_division_change()
	{
		$division_id = $this->input->post('division_id');
		$query= $this->db->query("select * from billing_schema_view,division_data_entity where division_data_entity.div_id = billing_schema_view.division_id and billing_schema_view.division_id = '$division_id'" );
		return $query->result();
	}

	function add_division_record()
	{
		$name = $this->input->post('name');
		$flag=0;
		$query = $this->db->query("select * from division_data_entity where name = '$name'");
		if($query->num_rows()>= 1)
		{
			$flag = 1;
			return $flag;
		}
		$name=$this->input->post('name');
		$texable=$this->input->post('texable');
		$direct_billing = $this->input->post('direct_billing');
		$conveyance = $this->input->post('conveyance');
		$div_prefix = $this->input->post('div_prefix');
			$data = array(
			'name' => $this->input->post('name'),
			'taxable' =>$this->input->post('texable'),
			'corp_id' => $this->input->post('occu_area'),
			'div_prefix' => $this->input->post('div_prefix'),
			'tax_invoice' => $this->input->post('tax_invoice'),
			'proforma_invoice' => $this->input->post('proforma_invoice'),
			'loc_id' => $this->input->post('occu_location_id'),
			'zone' => $this->input->post('zone_id'),
			'mpcb_zone' => $this->input->post('mpcb_zone_id'),
			'occu_ward' => $this->input->post('occu_ward'),

		);
		$this->db->insert('division_data_entity', $data);

		$insert_id=$this->db->insert_id();
			$uid = $this->session->userdata('user_id');
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($uid,1,$page_name[1],'division_data_entity','div_id',$insert_id);
	        return $flag;
	}

	function update_pmc_record()
	{
		$id=$this->input->post('id');
		$name=$this->input->post('name');
		$texable=$this->input->post('texable');
		$remark = $this->input->post('remark');
		$div_prefix = $this->input->post('div_prefix');

		$data = array(
			'name' => $this->input->post('name'),
			'taxable' =>$this->input->post('texable'),
			'remark' => $this->input->post('remark'),
			'corp_id' => $this->input->post('occu_area'),
			'div_prefix' => $this->input->post('div_prefix'),
			'tax_invoice' => $this->input->post('tax_invoice'),
			'proforma_invoice' => $this->input->post('proforma_invoice'),
			'loc_id' => $this->input->post('occu_location_id'),
			'zone' => $this->input->post('zone_id'),
			'mpcb_zone' => $this->input->post('mpcb_zone_id'),
			'occu_ward' => $this->input->post('occu_ward'),

		);
		$this->db->where('div_id',$id);
		$res=$this->db->update('division_data_entity', $data);
		if($res==1)
        	{
			$uid = $this->session->userdata('user_id');
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
		      $log_msg=add_log_entry($uid,2,$page_name[1],'division_data_entity','div_id',$id);
		  	return true;
        	}
        	else
        	{
        		return false;
        	}
	}

	function get_division_prefix($id)
	{
		$this -> db -> where('div_id', $id);
		$query = $this -> db -> get('division_data_entity');
		return $query -> row('div_prefix');
	}





	function add_day_wise_selection_data()
	{
			$data = array(
						'occupier_id' => $this -> input -> post('occupier_id'),
						'route_id' => $this -> input -> post('route_master_id'),

						'monday' => $this -> input -> post('monday'),
						'tuesday' => $this -> input -> post('tuesday'),
						'wednesday' => $this -> input -> post('wednesday'),
						'thursday' => $this -> input -> post('thursday'),
						'friday' => $this -> input -> post('friday'),
						'saturday' => $this -> input -> post('saturday'),
						'sunday' => $this -> input -> post('sunday'),

			);
			$this->db->insert('vehicle_selectiom_data_entity',$data);
			$insert_id = $this->db->insert_id();

			return $insert_id;
	}

	function get_occupier_records() {
		$route = $this -> input -> post('route_id');
		$query=$this->db->query("select occupier_id,concat(cust_code,'-',occu_name) as value  from bmwregistration where is_closed != '1' and occu_route_id ='$route' group by cust_no");
		return $query -> result();
	}


	function get_cust_no()
	{
		$day = date('l', strtotime($this->input->post('from')));
		$route = $this->input->post('route_master_id');

		$query=$this->db->query(" select cust_no from bmwregistration r, vehicle_selectiom_data_entity v where r.occupier_id=v.occupier_id and occu_route_id='$route' and $day=1 ");
		return $query->result();
	}


	function get_barcode_records($cust,$from)
	//function get_barcode_records()
	{
			$from_date = date('Y-m-d', strtotime($this->input->post('from')));
			$day = date('l', strtotime($this->input->post('from')));
			$route = $this->input->post('route_master_id');

		//	$query=$this->db->query(" select count(*)as count, barcode, collectiondate, weight, machine_id from direct_inward where barcode like '%$cust%' and CollectionDate ='$from_date' ");
			$query=$this->db->query(" select  count(*)as count, cust_no,cust_code,occu_name, barcode, collectiondate,collectiontime ,weight, machine_id from direct_inward d, bmwregistration r where r.cust_no='$cust' and  barcode like '%$cust%' and CollectionDate ='$from_date' ");
			return $query->result();
	}


	function add_village_record()
	{
			$data = array(
			'city_name' => $this -> input -> post('city_name'),
						

			);
			$this->db->insert('city_village_master',$data);
			$insert_id = $this->db->insert_id();

			return $insert_id;
	}

	function update_village_record($id)
	{
		
		$data = array(
			'city_name' => $this->input->post('city_name'),
			

		);
		$this->db->where('id',$id);
		$res=$this->db->update('city_village_master', $data);
		if($res==1)
        	{
			$uid = $this->session->userdata('user_id');
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
		      $log_msg=add_log_entry($uid,2,$page_name[1],'city_village_master','id',$id);
		  	return true;
        	}
        	else
        	{
        		return false;
        	}
	}




/////main function end
}
