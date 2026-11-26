<?php

class Category_model extends CI_Model
{

	function get_master_category($sub_cat_id)
	{
		$query = $this->db->query("select master_cat_id from category_data_entity where cat_id='$sub_cat_id'");
		$cat_id = $query->row('master_cat_id');

		$query = $this->db->query("select category_name from category_master where cat_id='$cat_id'");
		return $query->row('category_name');
	}

	function get_category_by_id()
	{
		$cat_id = $this->uri->segment('3');
		$query = $this->db->query("select  * from category_master where cat_id='$cat_id'");
		return $query->result();
	}
	function get_hcf_category_by_id()
	{
		$sno = $this->uri->segment('3');
		$query = $this->db->query("select  * from cpcb_hcf_type where sno='$sno'");
		return $query->result();
	}

	function get_category_bedwise()
	{
		$sub_cat_id = $this->input->post('sub_category_id');
		$query1 = $this->db->query("select master_cat_id from category_data_entity where cat_id='$sub_cat_id'");
		$cat_id = $query1->row('master_cat_id');

		$query = $this->db->query("select is_beded from category_master where cat_id = '$cat_id'");

		return $query->result();
	}

	function get_records()
	{

		$this->db->order_by('category_name', 'asc');
		$query = $this->db->get('category_data_entity');
		return $query->result();
	}

	function get_sub_category_records_sort_by_order()
	{

		$this->db->order_by('category_name', 'asc');
		$query = $this->db->get('category_master');
		return $query->result();
	}

	function get_records_sort_by_order()
	{
		$id = $this->uri->segment('3');
		// $query = $this->db->query("select c.*, h.hcf_type_name from category_data_entity c, cpcb_hcf_type h where c.hcf_type=h.sno order by category_name asc");
		// $query = $this->db->query("select one.category_name as category_type_name,one.cat_prefix,one.master_cat_id,one.cat_id,two.category_name as category_group_name,three.hcf_type_name,three.hcf_type from category_data_entity as one left join (select * from category_master)as two on one.master_cat_id=two.cat_id left join (select * from cpcb_hcf_type)as three on three.hcf_type = one.cat_prefix order by one.category_name asc");
		// $query = $this->db->query("select one.category_name as category_type_name,one.cat_code,one.cat_prefix,one.master_cat_id,one.cat_id,one.hcf_type,two.category_name as category_group_name,three.hcf_type_name,three.hcf_type,three.sno from category_data_entity as one left join (select * from category_master)as two on one.master_cat_id=two.cat_id left join (select * from cpcb_hcf_type)as three on three.sno= one.hcf_type order by two.category_name asc");
		$query = $this->db->query("SELECT one.category_name AS category_group_name,two.category_name AS category_type_name,three.hcf_type_name,three.hcf_type,two.cat_id,two.cat_code,two.cat_prefix,three.sno FROM category_master AS one LEFT JOIN category_data_entity AS two ON one.cat_id = two.master_cat_id LEFT JOIN cpcb_hcf_type AS three ON three.sno = two.hcf_type");

		return $query->result();
	}

	// sales_bsticker
	function get_records_sort_by_order_sales_bsticker()
	{
		$id = $this->uri->segment('4');
		$this->db->order_by('category_name', 'asc');
		$query = $this->db->get('category_data_entity');
		return $query->result();
	}

	// sales_details_bsticker
	function get_records_sort_by_order_bstikcer()
	{
		$id = $this->uri->segment('4');
		$this->db->order_by('category_name', 'asc');
		$query = $this->db->get('category_data_entity');
		return $query->result();
	}

	//category name from master catgeory id
	function get_category_by_master_cat_id()
	{
		$category_id = $this->input->post('category_id');
		$query = $this->db->query("select cat_id,category_name from category_data_entity where master_cat_id='$category_id'");
		return $query->result();
	}

	function get_records_category_master()
	{
		$query = $this->db->query("select one.*,two.cat_id as cat_type_id from category_master as one LEFT JOIN category_data_entity AS two ON one.cat_id = two.master_cat_id group by cat_id");
		// $this->db->order_by('category_name', 'asc');
		// $query = $this->db->get('category_master');
		return $query->result();
	}
	function get_records_category_types()
	{

		$this->db->order_by('category_name', 'asc');
		$query = $this->db->get('category_data_entity');
		return $query->result();
	}


	function get_records_hcf_category()
	{

		$this->db->order_by('hcf_type_name', 'asc');
		$query = $this->db->get('cpcb_hcf_type');
		return $query->result();
	}

	function get_waste_category()
	{
		$this->db->order_by('cat_number', 'asc');
		//$query = $this->db->query("select if(two.cat_number is null,'freec',two.cat_number) as exists_cond,one.cat_number,one.cat_desc from (select * from waste_category_master ) as one left join (select * from bag_color_category) as two on(one.cat_number=two.cat_number);");
		$query = $this->db->query("select * from waste_category_master wc,bag_color_master bc where bc.color_id=wc.color_id");
		return $query->result();
	}

	function get_max_min_beds_count()
	{
		$sub_category_id = $this->input->post('sub_category_id');
		$query = $this->db->query("select min_beds,max_beds from category_data_entity where cat_id='$sub_category_id'");
		return $query->result();
	}

	function get_category_name($id)
	{
		$query = $this->db->query("select category_name from category_master where cat_id='$id'");
		return $query->row('category_name');
	}

	function get_sub_category_name($id)
	{
		$query = $this->db->query("select category_name from category_data_entity where cat_id='$id'");
		return $query->row('category_name');
	}
	function get_hcf_category_name($id)
	{
		$query = $this->db->query("select hcf_type_name from cpcb_hcf_type where sno='$id'");
		return $query->row('hcf_type_name');
	}

	function delete_record($id)
	{
		$category_name = "cat_id :" . $this->get_category_name($id);
		$this->db->where('cat_id', $id);
		$res = $this->db->delete('category_master');
		if ($res) {
			$user_se_id = $this->session->userdata('session_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 3, $page_name[1], 'category_master', 'cat_id', $id);

			return true;
		} else {
			return false;
		}
	}
	function delete_hcf_record($id)
	{
		$hcf_type_name = "sno :" . $this->get_hcf_category_name($id);
		$this->db->where('sno', $id);
		$res = $this->db->delete('cpcb_hcf_type');
		if ($res) {
			$user_se_id = $this->session->userdata('session_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 3, $page_name[1], 'cpcb_hcf_type', 'sno', $id);

			return true;
		} else {
			return false;
		}
	}


	function delete_record_supp($id)
	{
		$supplier_details = "Supplier Id:" . $this->get_supp_details($id);
		$this->db->where('supp_id', $id);
		$this->db->delete('supplier_data_entity');

		$uid = $this->session->userdata('user_id');
		$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg = add_log_entry($uid, 3, $page_name[1], 'supplier_data_entity', 'supp_id', $id);
	}


	function delete_record_zone($id)
	{
		$zone_name = $this->get_zone_name($id);
		$this->db->where('z_id', $id);
		$res = $this->db->delete('zone_master');
		if ($res) {
			$user_se_id = $this->session->userdata('user_id');
			$session_id = $this->session->userdata('session_id');
			$ci = get_instance();
			$ci->load->helper('log');
			add_record($user_se_id, $session_id, 'zone_master', 'Zone Details', "Zone Name: " . $zone_name, '3', '');
			return true;
		} else {
			return false;
		}
	}

	function get_records_by_id_as_row()
	{
		$id = $this->uri->segment('3');
		$this->db->where('cat_id', $id);
		$query = $this->db->get('category_data_entity');
		return $query->row('cat_prefix');
	}

	function get_records_by_id_as_row_code($id)
	{
		$this->db->where('cat_id', $id);
		$query = $this->db->get('category_data_entity');
		return $query->row('cat_prefix');
	}

	function get_records_by_id_as_row_zone()
	{
		$id = $this->uri->segment('3');
		$this->db->where('z_id', $id);
		$query = $this->db->get('zone_master');
		return $query->result();
	}

	function get_records_by_id()
	{
		$id = $this->uri->segment('3');
		$this->db->where('cat_id', $id);
		$query = $this->db->get('category_data_entity');
		return $query->result();
	}

	function add_pmc_catschema_record()
	{
		$category_name = $this->input->post('category_name');
		$prefix = $this->input->post('prefix');
		//$discount = $this->input->post('discount');
		//$is_beded = $this->input->post('is_beded');
		$hcf_type = $this->input->post('hcf_type');

		$flag = 0;
		$query = $this->db->query("select * from category_data_entity where category_name = '$category_name'");
		if ($query->num_rows() >= 1) {
			$flag = 1;
			return $flag;
		}

		$data = array(
			'category_name' => $this->input->post('category_name'),
			'cat_prefix' => $this->input->post('prefix'),
			'master_cat_id' => $this->input->post('category_id'),
			'min_beds' => $this->input->post('min_beds'),
			'max_beds' => $this->input->post('max_beds'), // 'is_discount' => $this->input->post('discount')
			'hcf_type' => $this->input->post('hcf_type'),
			'cat_code' => $this->input->post('digit_code'),

		);
		$this->db->insert('category_data_entity', $data);

		$insert_id = $this->db->insert_id();
		$uid = $this->session->userdata('user_id');
		$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg = add_log_entry($uid, 1, $page_name[1], 'category_data_entity', 'cat_id', $insert_id);
		return $flag;
	}

	//////////////////Category Master//////////////////

	function get_category_master_records_by_id($id)
	{
		$this->db->where('cat_id', $id);
		$query = $this->db->get('category_master');
		return $query->result();
	}
	function add_hcf_category_group_record()
	{
		$hcf_type_name = $this->input->post('hcf_type_name');
		$hcf_type = $this->input->post('hcf_type');
		$flag = 0;
		$query = $this->db->query("select * from cpcb_hcf_type where hcf_type_name = '$hcf_type_name'");
		if ($query->num_rows() >= 1) {
			$flag = 1;
			return $flag;
		}

		$data = array('hcf_type_name' => $this->input->post('hcf_type_name'), 'hcf_type' => $this->input->post('hcf_type'));
		$this->db->insert('cpcb_hcf_type', $data);
		$insert_id = $this->db->insert_id();

		$uid = $this->session->userdata('user_id');
		$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg = add_log_entry($uid, 1, $page_name[1], 'cpcb_hcf_type', 'sno', $insert_id);
		return $flag;
	}


	function add_category_group_record()
	{
		$category_name = $this->input->post('category_name');
		$prefix = $this->input->post('prefix');
		$discount = $this->input->post('discount');
		$is_beded = $this->input->post('is_beded');
		$flag = 0;
		$query = $this->db->query("select * from category_master where category_name = '$category_name'");
		if ($query->num_rows() >= 1) {
			$flag = 1;
			return $flag;
		}

		$data = array('category_name' => $this->input->post('category_name'), 'is_beded' => $this->input->post('is_beded'), 'is_discount' => $this->input->post('discount'));
		$this->db->insert('category_master', $data);
		$insert_id = $this->db->insert_id();

		$uid = $this->session->userdata('user_id');
		$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg = add_log_entry($uid, 1, $page_name[1], 'category_master', 'cat_id', $insert_id);
		return $flag;
	}

	function update_pmc_hcf_record()
	{
		$id = $this->input->post('sid');
		$hcf_type_name = $this->input->post('hcf_type_name');
		$prefix = $this->input->post('prefix');
		$hcf_type = $this->input->post('hcf_type');
		$data = array('hcf_type_name' => $this->input->post('hcf_type_name'), 'hcf_type' => $this->input->post('hcf_type'));
		$this->db->where('sno', $id);
		$insert_id = $this->db->update('cpcb_hcf_type', $data);
		if ($id) {
			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 2, $page_name[1], 'cpcb_hcf_type', 'sno', $id);
			return true;
		} else {
			return false;
		}
	}

	function update_pmc_record()
	{
		$id = $this->input->post('cid');
		$category_name = $this->input->post('category_name');
		$prefix = $this->input->post('prefix');
		$is_beded = $this->input->post('is_beded');
		$data = array('category_name' => $this->input->post('category_name'), 'is_beded' => $this->input->post('is_beded'), 'is_discount' => $this->input->post('discount'));
		$this->db->where('cat_id', $id);
		$insert_id = $this->db->update('category_master', $data);
		if ($id) {
			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 2, $page_name[1], 'category_master', 'cat_id', $id);
			return true;
		} else {
			return false;
		}
	}

	function update_pmc_catschema_record()
	{
		$id = $this->input->post('category');
		$category_name = $this->input->post('category_name');
		$prefix = $this->input->post('prefix');
		$mast_category = $this->input->post('category_id');
		$min_beds = $this->input->post('min_beds');
		$max_beds = $this->input->post('max_beds');
		$hcf_type = $this->input->post('hcf_type');
		$cat_code = $this->input->post('digit_code');

		/*if($mast_category==1)
		{
			$min_beds=$this->input->post('min_beds');
			$max_beds=$this->input->post('max_beds');
		}
		else 
		{
			$min_beds='';
			$max_beds='';
		}*/
		//$is_beded = $this->input->post('is_beded');
		$data =
			array(
				'category_name' => $this->input->post('category_name'),
				'cat_prefix' => $this->input->post('prefix'),
				'master_cat_id' => $this->input->post('category_id'),
				'min_beds' => $min_beds,
				'max_beds' => $max_beds,
				'hcf_type' => $hcf_type,
				'cat_code' => $cat_code,

				//'is_beded' => $this->input->post('is_beded'),
				//'is_discount' => $this->input->post('discount')
			);
		$this->db->where('cat_id', $id);
		$res = $this->db->update('category_data_entity', $data);
		if ($res) {
			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 1, $page_name[1], 'category_data_entity', 'cat_id', $id);

			return true;
		} else {
			return false;
		}
	}

	function delete_sub_category_record($id)
	{
		$category_name = $this->get_sub_category_name($id);
		$this->db->where('cat_id', $id);
		$res = $this->db->delete('category_data_entity');
		if ($res) {

			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 3, $page_name[1], 'category_data_entity', 'cat_id', $id);

			return true;
		} else {
			return false;
		}
	}

	////////////////////////////Category Master End/////////////////////////////
	function get_mpcb_zone_list()
	{
		$corpoation = $this->session->userdata('corporation');
		if ($corpoation == 0) {
			$query = $this->db->query("select  * from mpcb_zone group by mpcb_zone_name");
		} else {
			$query = $this->db->query("select  * from mpcb_zone where mpcb_city_id in($corpoation) group by mpcb_zone_name");
		}
		return $query->result();
	}
	function get_zone_list()
	{
		$corpoation = $this->session->userdata('corporation');
		if ($corpoation == 0) {
			$query = $this->db->query("select  * from zone_master order by zonename asc");
		} else {
			$query = $this->db->query("select  * from zone_master where city_id in($corpoation) order by zonename asc");
		}
		return $query->result();
	}

	function get_zone_name($id)
	{
		$query = $this->db->query("select zonename from zone_master where z_id='$id'");
		return $query->row('zonename');
	}

	function get_records_sort_by_order_zone()
	{
		$query = $this->db->query("select one.*, two.area_name from (select * from zone_master  order by zonename asc)as one left join(select * from area_data_entity)as two on (one.city_id=two.area_id)");
		return $query->result();
	}
	function add_zone_record()
	{
		$data = array('zonename' => $this->input->post('zonename'), 'city_id' => $this->input->post('occu_area'));
		$this->db->insert('zone_master', $data);

		$insert_id = $this->db->insert_id();
		$uid = $this->session->userdata('user_id');
		$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg = add_log_entry($uid, 1, $page_name[1], 'zone_master', 'z_id', $insert_id);
		return $insert_id;
	}

	function update_record_by_id()
	{
		$id = $this->input->post('id');
		$data = array('category_name' => $this->input->post('category_name'), 'is_beded' => $this->input->post('is_beded'), 'is_discount' => $this->input->post('is_discount'));
		$this->db->where('cat_id', $id);
		$this->db->update('category_master', $data);
	}

	function update_zone_record()
	{
		$id = $this->input->post('zone');

		$zone_name = $this->input->post('zone_name');

		$data = array('zonename' => $this->input->post('zone_name'), 'city_id' => $this->input->post('occu_area'), 'mpcb_z_id' => $this->input->post('mpcb_zone_id'));
		$this->db->where('z_id', $id);
		$res = $this->db->update('zone_master', $data);
		if ($res) {

			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 2, $page_name[1], 'zone_master', 'z_id', $id);

			return true;
		} else {
			return false;
		}
	}

	function add_mpcb_zone_record()
	{
		$data = array('mpcb_zone_name' => $this->input->post('mpcb_zone_name'), 'ward_id' => $this->input->post('occu_ward'), 'zone_id' => $this->input->post('zone_id'));
		$this->db->insert('mpcb_zone', $data);


		$insert_id = $this->db->insert_id();
		$uid = $this->session->userdata('user_id');
		$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg = add_log_entry($uid, 1, $page_name[1], 'mpcb_zone', 'mpcb_z_id', $insert_id);
		return $insert_id;
	}
	function update_mpcb_zone_record()
	{
		$id = $this->input->post('mpcbzone');

		$mpcb_zone_name = $this->input->post('mpcb_zone_name');

		$data = array('mpcb_zone_name' => $this->input->post('mpcb_zone_name'), 'ward_id' => $this->input->post('occu_ward'), 'zone_id' => $this->input->post('zone_id'));
		$this->db->where('mpcb_z_id', $id);
		$res = $this->db->update('mpcb_zone', $data);
		if ($res) {

			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 2, $page_name[1], 'mpcb_zone', 'mpcb_z_id', $id);

			return true;
		} else {
			return false;
		}
	}

	function get_records_by_id_as_row_mpcb_zone()
	{
		$id = $this->uri->segment('3');
		$this->db->where('mpcb_z_id', $id);
		$query = $this->db->get('mpcb_zone');
		return $query->result();
	}
	function get_mpcb_zone_name($id)
	{
		$query = $this->db->query("select mpcb_zone_name from mpcb_zone where mpcb_z_id='$id'");
		return $query->row('mpcb_zone_name');
	}

	function delete_record_mpcb_zone($id)
	{
		$mpcb_zone_name = $this->get_mpcb_zone_name($id);
		$this->db->where('mpcb_z_id', $id);
		$res = $this->db->delete('mpcb_zone');
		if ($res) {
			$user_se_id = $this->session->userdata('user_id');
			$session_id = $this->session->userdata('session_id');
			$ci = get_instance();
			$ci->load->helper('log');
			add_record($user_se_id, $session_id, 'mpcb_zone', 'MPCB Zone Details', "MPCB Zone Name: " . $mpcb_zone_name, '3', '');
			return true;
		} else {
			return false;
		}
	}



	function add_waste_category()
	{
		$cat_no = $this->input->post('category_number');
		$cat_desc = $this->input->post('cat_desc');
		$waste_color = $this->input->post('waste_color');

		$flag = 0;
		$query = $this->db->query("select * from waste_category_master where cat_number = '$cat_no'");
		if ($query->num_rows() >= 1) {
			$flag = 1;
			return $flag;
		}
		$query = $this->db->query("select * from waste_category_master where cat_desc = '$cat_desc'");
		if ($query->num_rows() >= 1) {
			$flag = 1;
			return $flag;
		}
		$data = array('cat_number' => $this->input->post('category_number'), 'cat_desc' => $this->input->post('cat_desc'), 'color_id' => $this->input->post('waste_color'),);
		$this->db->insert('waste_category_master', $data);

		$insert_id = $this->db->insert_id();
		$uid = $this->session->userdata('user_id');
		$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg = add_log_entry($uid, 1, $page_name[1], 'waste_category_master', 'waste_category_id', $insert_id);
		return $flag;
	}

	function get_waste_category_details()
	{
		$id = $this->uri->segment('3');
		$query = $this->db->query("select * from waste_category_master where cat_number='$id';");
		return $query->result();
	}

	function update_waste_category()
	{
		$cat_no = $this->input->post('category_number');
		$cat_desc = $this->input->post('cat_desc');
		$waste_color = $this->input->post('waste_color');
		$waste_category_id = $this->input->post('waste_category_id');

		$data = array('cat_number' => $this->input->post('category_number'), 'cat_desc' => $this->input->post('cat_desc'), 'color_id' => $this->input->post('waste_color'),);
		$this->db->where('waste_category_id', $waste_category_id);
		$res = $this->db->update('waste_category_master', $data);
		if ($res) {

			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 2, $page_name[1], 'waste_category_master', 'waste_category_id', $id);
			return true;
		} else {
			return false;
		}
	}

	function delete_waste_category_master_records($id)
	{
		$query1 = $this->db->query("select * from waste_category_master where cat_number='$id';");
		$data['temp'] = $query1->result();
		foreach ($data['temp'] as $r) {
			$cat_number = $r->cat_number;
			$cat_desc = $r->cat_desc;
		}
		$cat_details = "$cat_number | $cat_desc";

		$query = $this->db->query("delete from waste_category_master where cat_number='$id'");

		if ($query) {

			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 3, $page_name[1], 'waste_category_master', 'waste_category_id', $id);

			return true;
		} else {
			return false;
		}
	}

	function delete_bag_color_records($id)
	{
		$query1 = $this->db->query("select * from bag_color_master where color_id='$id';");
		$data['temp'] = $query1->result();
		foreach ($data['temp'] as $r) {
			$cat_number = $r->color_name;
			$cat_desc = $r->color_code;
		}
		$cat_details = "$cat_number | $cat_desc";

		$query = $this->db->query("delete from bag_color_master where color_id='$id'");

		if ($query) {

			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 3, $page_name[1], 'bag_color_master', 'color_id', $id);
			return true;
		} else {
			return false;
		}
	}

	function get_bag_colour()
	{
		$query = $this->db->query("select *, if(bag_applicable='Y','Bag','Sticker')as bagtype from bag_color_master order by bagtype,color_name ");
		return $query->result();
	}

	function get_sticker_colour()
	{
		$query = $this->db->query("select * from bag_data_entity where is_sticker='Y' ");
		return $query->result();
	}

	function get_bag_applicable_color()
	{
		//$query = $this -> db -> query("select * from bag_color_master where bag_applicable='Y'");
		$query = $this->db->query("select * from bag_color_master");
		return $query->result();
	}

	function get_bag_color_id()
	{
		$color_id = $this->uri->segment('3');
		$query = $this->db->query("select * from bag_color_master where color_id=$color_id");
		return $query->result();
	}

	function get_color_code()
	{
		$color_id = $this->input->post('color_id');
		$query = $this->db->query("select * from bag_size_master where color_id=$color_id ");
		return $query->result();
	}

	/* start of waste color category*/
	function add_bag_color_record()
	{
		$color_name = $this->input->post('color_name');
		$color_code = $this->input->post('color_code');
		$color_prefix = $this->input->post('color_prefix');
		$bag_applicable = $this->input->post('bag_applicable');
		//$data1['rec']=$this->input->post('category_number');

		$flag = 0;
		$query = $this->db->query("select * from bag_color_master where color_name = '$color_name' and color_code = '$color_code' and bag_applicable = '$bag_applicable'");
		if ($query->num_rows() >= 1) {
			$flag = 1;
			return $flag;
		}
		$query = $this->db->query("select * from bag_color_master where color_name = '$color_name' and color_code = '$color_code' and bag_applicable = '$bag_applicable'");
		if ($query->num_rows() >= 1) {
			$flag = 1;
			return $flag;
		}
		$data = array('color_name' => $color_name, 'color_code' => $color_code, 'color_prefix' => $color_prefix, 'bag_applicable' => $bag_applicable);
		$this->db->insert('bag_color_master', $data);
		$id = $this->db->insert_id();
		// $this->db->_error_message();
		$insert_id = $this->db->insert_id();
		$uid = $this->session->userdata('user_id');
		$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg = add_log_entry($uid, 1, $page_name[1], 'bag_color_master', 'color_id', $insert_id);
		return $flag;
	}

	function get_bag_color_category()
	{
		$query = $this->db->query("select color_name,cat_desc,bc.color_id,bc.cat_number,bag_applicable from bag_color_master cm,bag_color_category bc, waste_category_master wm where cm.color_id=bc.color_id and wm.cat_number=bc.cat_number group by color_id order by color_name,cat_desc;");
		//$query=$this->db->query("select bm.color_id,color_name,cat_desc,bag_applicable from bag_color_master bm,waste_category_master wc where bm.color_id=wc.color_id");
		return $query->result();
	}

	function get_bag_color_category_group_by_color($color_id)
	{
		$query = $this->db->query("select color_name,color_code,cat_desc,bc.color_id,bc.cat_number,cm.bag_applicable from bag_color_master cm,bag_color_category bc, waste_category_master wm where cm.color_id=bc.color_id and wm.cat_number=bc.cat_number and bc.color_id='$color_id' group by color_id order by color_name,cat_desc;");
		return $query->result();
	}

	function get_selected_category($color_id)
	{
		//$query=$this->db->query("select if(two.cat_number is null,'freec',two.cat_number) as exists_cond,cat_desc,one.cat_number as cat_number,two.cat_number as cat_no from (select cat_desc,cat_number from waste_category_master wm) as one left join (select cat_number from bag_color_category bc where bc.color_id='$color_id' group by cat_number) as two on (one.cat_number=two.cat_number)");
		$query = $this->db->query("select w.cat_number,b.color_id, w.cat_desc from waste_category_master w natural left join bag_color_category b where b.cat_number IS NULL or w.cat_number=b.cat_number and b.color_id=$color_id");
		return $query->result();
	}

	function update_bag_color_record()
	{
		$color_name = $this->input->post('color_name');
		$color_id = $this->input->post('color_id');
		$color_prefix = $this->input->post('color_prefix');
		$cat_desc = $this->input->post('color_code');
		$bag_applicable = $this->input->post('bag_applicable');
		$locations = '';
		$res = $this->db->query("update bag_color_master set color_code='$cat_desc' , color_name='$color_name', color_prefix='$color_prefix', bag_applicable='$bag_applicable' where color_id='$color_id' ");
		if ($res) {
			// $query=$this->db->query("delete from bag_color_category where color_id='$color_id'");

			/*foreach ($data['rec'] as $key => $value) {
			 $catnumber .= $value . ',';
			 $data = array(
			 'cat_number' =>$value,
			 'color_id' => $color_id,
			 );
			 $this->db->insert('bag_color_category', $data);
			 $insert_id=$this->db->insert_id();
			 }*/

			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 2, $page_name[1], 'bag_color_master', 'color_id', $id);

			return true;
		} else {
			return false;
		}
	}

	function get_category_id($id)
	{
		$query = $this->db->query("select cat_number from bag_color_category where color_id='$id'");
		return $query->row('cat_number');
	}

	function delete_waste_category_record($id)
	{
		$cat_number = $this->get_category_id($id);
		$this->db->where('color_id', $id);
		$res = $this->db->delete('bag_color_category');
		if ($res) {
			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 3, $page_name[1], 'bag_color_category', 'color_id', $id);
			return true;
		} else {
			return false;
		}
	}


	/*end for waste color category*/

	///////////////////////////////////BARCODE STICKER/////////////////////////////////////////////

	function get_barcode_sticker_list()
	{
		$query = $this->db->query("select b.bag_id,color,bag_reorder,bag_alarm,opening_stock,remark,bag_value from bag_data_entity b,bag_price_data_entity bp where b.bag_id=bp.bag_id and is_sticker='Y' group by bag_id desc");
		return $query->result();
	}

	function add_barcode_sticker_record()
	{
		$color = $this->input->post('color');
		$min_level = $this->input->post('min_level');
		$reorder_level = $this->input->post('reorder_level');
		$opening_stock = $this->input->post('opening_stock');
		$sticker_price = $this->input->post('sticker_price');
		$remark = $this->input->post('remark');

		$flag = 0;

		$query = $this->db->query("select color_name from bag_color_master where color_id='$color'");
		$color_name = $query->row('color_name');

		$data = array(
			'color' => $color_name,
			'color_id' => $color,
			'bag_alarm' => $min_level,
			'bag_reorder' => $reorder_level,
			'opening_stock' => $opening_stock,
			'corp_id' => 2,
			'size_no' => 1,
			'remark' => $remark,
			'is_sticker' => 'Y',
			'bags_description' => $color_name
			//'sticker_prize' => $sticker_prize,

		);
		$this->db->insert('bag_data_entity', $data);
		$id = $this->db->insert_id();


		$data2 = array(
			'bag_id' => $id,
			'bag_value' => $sticker_price


		);
		$this->db->insert('bag_price_data_entity', $data2);

		$insert_id = $this->db->insert_id();
		$uid = $this->session->userdata('user_id');
		$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg = add_log_entry($uid, 1, $page_name[1], 'bag_data_entity', 'bag_id', $insert_id);
		return $flag;
	}

	function get_barcode_sticker_id()
	{
		$id = $this->uri->segment('3');
		$query = $this->db->query("select bd.*,bag_value from bag_data_entity bd,bag_price_data_entity bp where bd.bag_id=bp.bag_id and is_sticker='Y' and bd.bag_id='$id' order by bag_price_id desc limit 1");
		//$query = $this -> db -> query("select * from bag_data_entity where is_sticker='Y' and bag_id='$id'");
		return $query->result();
	}

	function update_barcode_sticker()
	{
		$id = $this->input->post('bag_id');
		//$color = $this->input->post('color');
		$min_level = $this->input->post('min_level');
		$reorder_level = $this->input->post('reorder_level');
		$opening_stock = $this->input->post('opening_stock');
		$sticker_price = $this->input->post('sticker_price');
		$remark = $this->input->post('remark');

		$data = array('bag_alarm' => $min_level, 'bag_reorder' => $reorder_level, 'opening_stock' => $opening_stock, 'remark' => $remark);
		$this->db->where('bag_id', $id);
		$res = $this->db->update('bag_data_entity', $data);

		if ($res) {

			$data1 = array(
				'bag_id' => $id,
				'bag_value' => $sticker_price,

			);
			$this->db->insert('bag_price_data_entity', $data1);
			$insert_id = $this->db->insert_id();


			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 2, $page_name[1], 'bag_data_entity', 'bag_id', $id);

			return true;
		} else {
			return false;
		}
	}

	function delete_barcode_sticker_record($id)
	{
		$res = $this->db->query("delete from bag_price_data_entity where bag_id='$id'");

		if ($res) {
			$this->db->where('bag_id', $id);
			$res1 = $this->db->delete('bag_data_entity');

			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 3, $page_name[1], 'bag_data_entity', 'bag_id', $id);
			return true;
		} else {
			return false;
		}
	}

	function get_sticker_price_list()
	{
		$query = $this->db->query("select * from barcode_sticker_price order by bsticker_price_id desc");
		return $query->result();
	}

	function get_count_of_div_cat()
	{

		$sub_category_id = $this->input->post('sub_category_id');
		$div = $this->input->post('div');
		$query = $this->db->query("select count(*) as cnt from billing_schema where division_id='$div' and category_id='$sub_category_id'");
		return $query->result();
	}
	function get_isbeded_from_cat_id()
	{
		$category_id = $this->input->post('category_id');
		$query = $this->db->query("select is_beded from category_master where cat_id='$category_id'");
		return $query->row('is_beded');
	}
	function get_cpcb_hcf_type()
	{
		// $query = $this->db->query("select * from cpcb_hcf_type order by hcf_type");
		$query = $this->db->query("select one.*, two.cat_id from cpcb_hcf_type as one LEFT JOIN category_data_entity AS two ON one.sno = two.hcf_type group by sno");

		return $query->result();
		// $id = $this->uri->segment('3');
		// $this->db->where('sno', $id);
		// $query = $this->db->get('cpcb_hcf_type');
		// return $query->row('hcf_type');
	}

	function get_records_by_occu_division_code($id)
	{

		// $query = $this->db->query("select * from category_data_entity where master_cat_id='$id' ");
		$query = $this->db->query(" SELECT ch.*, ce.master_cat_id  FROM category_data_entity AS ce join cpcb_hcf_type AS ch  ON ch.sno = ce.hcf_type where ce.master_cat_id='$id' group by ce.hcf_type ");
		return $query->result();
	}

	function get_records_by_cpcb_hcf_type($id)
	{
		// $query = $this->db->query("SELECT ch.*  FROM cpcb_hcf_type AS ch  JOIN category_data_entity AS ce ON ce.cat_prefix = ch.hcf_type  WHERE ce.cat_id = '$id' ");
		$query = $this->db->query("select * from category_data_entity where hcf_type='$id' ");
		return $query->result();
	}

	function get_records_sort_by_order_city_loop()
	{
		// $query = $this->db->query("select one.corp_id,one.name,two.loc_name,three.area_name,four.zonename,five.mpcb_zone_name,six.ward_name from division_data_entity as one 
		// left join (select * from location_data_entity)as two on one.loc_id=two.loc_id 
		// left join (select * from area_data_entity)as three on two.area_id = three.area_id
		// left join (select * from zone_master)as four on three.area_id = four.z_id
		// left join (select * from mpcb_zone)as five on four.mpcb_z_id = five.mpcb_z_id
		// left join (select * from ward_data_entity)as six on five.ward_id = six.ward_id  order by one.name asc;
		// ");
		$query = $this->db->query("select one.corp_id,one.name,two.loc_name,three.area_name,four.zonename,five.mpcb_zone_name,six.ward_name from(select * from division_data_entity order by name asc)as one  left join (select * from location_data_entity)as two on (one.loc_id=two.loc_id)  left join (select * from area_data_entity)as three on (one.corp_id = three.area_id) left join (select * from zone_master)as four on (one.zone = four.z_id) left join (select * from mpcb_zone)as five on (one.mpcb_zone = five.mpcb_z_id) left join (select * from ward_data_entity)as six on (one.occu_ward = six.ward_id) ");
		return $query->result();
	}

	function get_records_sort_by_order_mpcb_zone()
	{
		// $query = $this->db->query("select one.*,two.ward_name from mpcb_zone as one left join (select * from ward_data_entity)as two on one.ward_id=two.ward_id");
// 		$query = $this->db->query("select one.*,two.zonename,three.ward_name from (select * from mpcb_zone)as one 
// left join(select * from zone_master )as two on(one.mpcb_z_id=two.mpcb_z_id) 
// left join(select  * from ward_data_entity )as three on(one.ward_id=three.ward_num)");
$query = $this->db->query("select one.*,two.zonename,three.ward_name from (select * from mpcb_zone)as one  left join(select * from zone_master )as two on(one.zone_id=two.z_id)  left join(select  * from ward_data_entity )as three on(one.ward_id=three.ward_num)");

		return $query->result();
	}



}
