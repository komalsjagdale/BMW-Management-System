<?php date_default_timezone_set('Asia/Kolkata');

	class Occupier_beds_model extends CI_Model

{

/*		function get_records($occupier_id,$divi) {
			$occupier_id=$this->input->post('occupier_id');
			$direct=$this->input->post('direct');
			$divicondition="";
			if($divi != "" )
				$divicondition=" and r.occu_division = $divi";
			elseif(($direct == 2)&&($divi == ""))
				$divicondition=" and d.direct_billing='N'";
			elseif(($direct == 1)&&($divi == ""))
				$divicondition=" and d.direct_billing='Y'";
			else
				$divicondition="";

			if(($occupier_id !="")||($divi=="") || ($direct<3))
			{
				$query = $this->db->query("select r.cust_code,c.category_name, d.name,r.occu_name,r.occu_add1, occu_add2,occu_add3,occu_add4, r.occu_pin, r.ocuu_tel_resi, r.occu_tel_office,occu_mobile,IFNULL(b.beds,r.beds_count) as beds,b.date
				from occupier_bed_data_entity b, bmwregistration r, category_data_entity c, division_data_entity d
				where b.occu_id = r.occupier_id	and r.occu_category = c.cat_id	$divicondition	and r.occu_division = d.div_id and
				(r.occu_category =1 or r.occu_category =2)	and is_closed='0' and (beds!=0 || beds_count!=0) 	order by cust_code , date desc" );
				return $query->result();
			}
			elseif ($occupier_id != "")
			{
			 	$query=$this->db->query("select r.cust_code,c.category_name, d.name,r.occu_name,r.occu_add1, occu_add2,occu_add3,occu_add4, r.occu_pin, r.ocuu_tel_resi, r.occu_tel_office,occu_mobile,IFNULL(b.beds,r.beds_count) as beds,b.date
				from occupier_bed_data_entity b, bmwregistration r, category_data_entity c, division_data_entity d where b.occu_id = r.occupier_id and r.occupier_id = '$occupier_id'
				and r.occu_category = c.cat_id and r.occu_division = d.div_id $divicondition and (r.occu_category =1 or r.occu_category =2) and is_closed='0' and (beds!=0 || beds_count!=0)order by cust_code, date desc");
				return $query->result();
			}
			else
			{
				$query = $this->db->query("select r.cust_code,c.category_name, d.name,r.occu_name,r.occu_add1, occu_add2,occu_add3,occu_add4, r.occu_pin, r.ocuu_tel_resi, r.occu_tel_office,occu_mobile,IFNULL(b.beds,r.beds_count) as beds,b.date
				from occupier_bed_data_entity b, bmwregistration r, category_data_entity c, division_data_entity d
				where b.occu_id = r.occupier_id	and r.occu_category = c.cat_id	and r.occu_division = d.div_id and (r.occu_category =1 or r.occu_category =2) and is_closed='0'
				and (beds!=0 || beds_count!=0) order by cust_code , date desc" );
				return $query->result();
			}
		}
 *
 */


		function get_records() {

			$divi=$this->input->post('division');
			$category=$this->input->post('category');
			$occu_ward=$this->input->post('occu_ward');
			$occu_location_id=$this->input->post('occu_location_id');
			$undertaking = $this->input->post('undertaking');
			$zone=$this->input->post('zone');
			$mpcb_zone=$this->input->post('mpcb_zone');
			$occu_area=$this->input->post('city');
			$category_group=$this->input->post('category_group');

			$occupier_id=$this->input->post('occupier_id');
			$from_date=date('Y-m-d', strtotime($this->input->post('from')));
			$to_date=date('Y-m-d', strtotime($this->input->post('to')));

			$divicondition="";
			$categorycondition="";
			$wardcondition="";
			$loccondition="";
			$undertakingcondition = "";$cat_group_condition="";
			if($category_group != "" )
			$cat_group_condition="and c.master_cat_id=$category_group";
			else
			$cat_group_condition = "";

			if($divi != "" )
			$divicondition="and r.occu_division = $divi";
		else
			$divicondition="";

		if($category != "")
			 $categorycondition="and r.occu_category='$category'";
		else
			 $categorycondition="";

		if($occu_ward != "")
			 $wardcondition="and d.occu_ward = '$occu_ward'";
			else
			$wardcondition="";
		if($occu_location_id != "")
			$loccondition="and occu_location_id='$occu_location_id'";
		else
		$loccondition="";
		if($zone != "")
		$zonecondition="and r.zone='$zone'";
	else
		$zonecondition="";
		if($mpcb_zone != "")
		$mpcbzonecondition="and r.mpcb_zone='$mpcb_zone'";
	else
		$mpcbzonecondition="";
		if ($undertaking != "") 
				$undertakingcondition = "and ed.undertaking='$undertaking'";	
		else
		$undertakingcondition="";
		if($occu_area != "")
			$citycondition="and r.occu_area='$occu_area'";
		else
			$citycondition="";

			if(($occupier_id !=""))
			{
				$query=$this->db->query("select r.cust_code,c.category_name,c.master_cat_id, d.name,r.occu_name,r.occu_add1, occu_add2,occu_add3,occu_add4, r.occu_pin, r.ocuu_tel_resi, r.occu_tel_office,occu_mobile,IFNULL(b.beds,r.beds_count) as beds,b.date
				from occupier_bed_data_entity b, bmwregistration r, category_data_entity c, division_data_entity d where b.occu_id = r.occupier_id and r.occupier_id = '$occupier_id' $divicondition $categorycondition $wardcondition $loccondition 
				$cat_group_condition $zonecondition $mpcbzonecondition $citycondition and b.date between '$from_date' and '$to_date'
				and r.occu_category = c.cat_id and r.occu_division = d.div_id  and is_closed='0' and (beds!=0 || beds_count!=0)order by cust_code, date desc");
				return $query->result();
			}

			else
			{
				// $query = $this->db->query("select r.cust_code,c.category_name,c.master_cat_id, d.name,r.occu_name,r.occu_add1, occu_add2,occu_add3,occu_add4, r.occu_pin, r.ocuu_tel_resi, r.occu_tel_office,occu_mobile,IFNULL(b.beds,r.beds_count) as beds,b.date
				// from occupier_bed_data_entity b, bmwregistration r, category_data_entity c, division_data_entity d where b.occu_id = r.occupier_id	and r.occu_category = c.cat_id	and r.occu_division = d.div_id and is_closed='0' and b.date between '$from_date' and '$to_date'
				// and (beds!=0 || beds_count!=0) order by occu_division,date desc" );

				$query = $this->db->query("select r.cust_code,c.category_name,c.master_cat_id, d.name,r.occu_name,r.occu_add1, occu_add2,occu_add3,occu_add4, r.occu_pin, r.ocuu_tel_resi, r.occu_tel_office,occu_mobile,IFNULL(b.beds,r.beds_count) as beds,b.date
				from occupier_bed_data_entity b, bmwregistration r, category_data_entity c, division_data_entity d where b.occu_id = r.occupier_id $divicondition $categorycondition $wardcondition $loccondition 
				$cat_group_condition $zonecondition $mpcbzonecondition $citycondition and r.occu_category = c.cat_id	and r.occu_division = d.div_id and is_closed='0' and b.date between '$from_date' and '$to_date'
				and (beds!=0 || beds_count!=0) order by occu_division,date desc" );

				return $query->result();
			}


			/*
			if(($occupier_id !=""))
			{
				$query=$this->db->query("select er1 r.cust_code,c.category_name, d.name,r.occu_name,r.occu_add1, occu_add2,occu_add3,occu_add4, r.occu_pin, r.ocuu_tel_resi, r.occu_tel_office,occu_mobile,IFNULL(b.beds,r.beds_count) as beds,b.date
				from occupier_bed_data_entity b, bmwregistration r, category_data_entity c, division_data_entity d where b.occu_id = r.occupier_id and r.occupier_id = '$occupier_id'
				and r.occu_category = c.cat_id and r.occu_division = d.div_id  and (r.occu_category =1 or r.occu_category =2) and is_closed='0' and (beds!=0 || beds_count!=0)order by cust_code, date desc");
				return $query->result();
			}

			else
			{
				$query = $this->db->query("select er2r.cust_code,c.category_name, d.name,r.occu_name,r.occu_add1, occu_add2,occu_add3,occu_add4, r.occu_pin, r.ocuu_tel_resi, r.occu_tel_office,occu_mobile,IFNULL(b.beds,r.beds_count) as beds,b.date
				from occupier_bed_data_entity b, bmwregistration r, category_data_entity c, division_data_entity d
				where b.occu_id = r.occupier_id	and r.occu_category = c.cat_id	and r.occu_division = d.div_id and (r.occu_category =1 or r.occu_category =2) and is_closed='0'
				and (beds!=0 || beds_count!=0) order by occu_division, zone,date desc" );
				return $query->result();
			}
			*/
		}


		function get_records_by_id($occupier_id) {
			// $query = $this->db->query("select bmwregistration.cust_code,bmwregistration.occu_registration,category_data_entity.category_name,division_data_entity.name, bmwregistration.occu_name, bmwregistration.occu_tel_office, occupier_bed_data_entity.beds,occupier_bed_data_entity.date, occupier_bed_data_entity.remark from occupier_bed_data_entity, bmwregistration, category_data_entity, division_data_entity
	        // where occupier_bed_data_entity.occu_id = bmwregistration.occupier_id and bmwregistration.occu_category = category_data_entity.cat_id and
	        // bmwregistration.occu_division = division_data_entity.div_id and (bmwregistration.occu_category =1 or bmwregistration.occu_category =2)  and bmwregistration.occupier_id = '$occupier_id' and
	        // beds != 0  order by date desc;" );
			$query = $this->db->query("select bmwregistration.cust_code,bmwregistration.occu_registration,category_data_entity.category_name,division_data_entity.name, bmwregistration.occu_name, bmwregistration.occu_tel_office, occupier_bed_data_entity.beds,occupier_bed_data_entity.date, occupier_bed_data_entity.remark , occupier_bed_data_entity.total_bed, occupier_bed_data_entity.special_beds, occupier_bed_data_entity.icu_nicu_bed, occupier_bed_data_entity.maternity, occupier_bed_data_entity.general_other_bed
			from occupier_bed_data_entity, bmwregistration, category_data_entity, division_data_entity
	        where occupier_bed_data_entity.occu_id = bmwregistration.occupier_id and bmwregistration.occu_category = category_data_entity.cat_id and
	        bmwregistration.occu_division = division_data_entity.div_id and (bmwregistration.occu_category =1 or bmwregistration.occu_category =2)  and bmwregistration.occupier_id = '$occupier_id' and
	        beds != 0  order by date desc;" );

			return $query->result();
		}

		function get_records_order_by_date() {
			$occupier_id=$this->uri->segment('3');
			// $query = $this->db->query("select beds_count as pbeds_cnt,cust_code,occu_registration,occu_tel_office,b.beds,b.date,b.beds_id, b.remark
	      	// from occupier_bed_data_entity b, bmwregistration r  where b.occu_id = r.occupier_id and
	      	// r.occupier_id = '$occupier_id' order by date desc;" );
			  $query = $this->db->query("select beds_count as pbeds_cnt,cust_code,occu_registration,occu_tel_office,b.beds,b.date,b.beds_id, b.remark,b.general_other_bed,b.maternity,b.icu_nicu_bed,b.special_beds,b.total_bed
	      	from occupier_bed_data_entity b, bmwregistration r  where b.occu_id = r.occupier_id and
	      	r.occupier_id = '$occupier_id' order by date desc;" );

			return $query->result();
		}

		function get_records_by_code($id) {
		/*	$query = $this->db->query("select bmwregistration.cust_code,category_data_entity.category_name,division_data_entity.name, bmwregistration.occu_name, bmwregistration.occu_tel_office, occupier_bed_data_entity.beds,occupier_bed_data_entity.date
		    from occupier_bed_data_entity, bmwregistration, category_data_entity, division_data_entity  where occupier_bed_data_entity.occu_id = bmwregistration.occupier_id and
	        bmwregistration.occu_category = category_data_entity.cat_id and  bmwregistration.occu_division = division_data_entity.div_id and
	        (bmwregistration.occu_category =1 or bmwregistration.occu_category =2) and bmwregistration.cust_code = '$occupier_code' and beds != 0 order by date desc;" );


			$query = $this->db->query("select ob.beds, ob.date, r.cust_code, r.occu_name, r.occu_tel_office, c.category_name, d.name from bmwregistration r, category_data_entity c, division_data_entity d, occupier_bed_data_entity ob where ob.occu_id = r.occupier_id and r.occu_category = c.cat_id and r.occu_division = d.div_id and
			r.cust_code = '$occupier_code' and beds != 0 order by date desc;");
		  */

		   $query = $this->db->query("select * from occupier_bed_data_entity where occu_id = '$id' order by date;");
		    return $query->result();
		}

		function add_record_data($occu_id,$beds,$sel_date,$general_bed,$maternity,$icu_bed,$special_beds,$chargeable_beds) {
			$data = array(
				'occu_id' => $occu_id,
				'total_bed' => $beds,
				'date' => $sel_date,
				'general_other_bed' => $general_bed,
				'maternity' => $maternity,
				'icu_nicu_bed' => $icu_bed,
				'special_beds' => $special_beds,
				'beds' => $chargeable_beds,
			);
			$this->db->insert('occupier_bed_data_entity', $data);
	        $insert_id=$this->db->insert_id();

			$uid = $this->session->userdata('user_id');
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($uid,1,$page_name[1],'occupier_bed_data_entity','beds_id',$insert_id);

	        $this->load->model('occupier/occupier_model');
	        $this->occupier_model->update_record_beds_count($occu_id,$beds,$sel_date);


		}

		function add_record()
		{
			$from_date=date('Y-m-d',strtotime($this->input->post('from_date')));
			$code=$this->input->post('cust_code');
	        	$id=$this->input->post('id');
	        	$remark=$this->input->post('remark');

	       		$data = array(
					'occu_id' => $this->input->post('id'),
					'beds' => $this->input->post('chargeable_beds'),
					'total_bed' => $this->input->post('beds'),
					'general_other_bed' => $this->input->post('general_bed'),
					'maternity' => $this->input->post('maternity'),
					'icu_nicu_bed' => $this->input->post('icu_bed'),
					'special_beds' => $this->input->post('special_beds'),
					'date' => $from_date,
					'remark' => $remark,
				);
			$this->db->insert('occupier_bed_data_entity', $data);
			$insert_id=$this->db->insert_id();

			$uid = $this->session->userdata('user_id');
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($uid,1,$page_name[1],'occupier_bed_data_entity','beds_id',$insert_id);

	        if($insert_id!='')
	        {
			$this->load->model('occupier/occupier_model');
			$this->occupier_model->update_record_beds_count($this->input->post('id'),$this->input->post('beds'),$from_date,$this->input->post('chargeable_beds'));
	        }

		}

		function update_record_by_id() {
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

?>
