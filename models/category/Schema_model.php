<?php

class Schema_model extends CI_Model {

	function get_records()
	{
		$query = $this->db->get('billing_schema');
		return $query->result();
	}

	function get_records_sort_by_order()
	{
		$this->db->order_by('schema_name','asc');
		$query = $this->db->get('billing_schema');
		return $query->result();
	}

	function get_records_for_billing_schema($billing_schema)
	{
		$this->db->where('billing_schema_id',$billing_schema);
		$query = $this->db->get('billing_schema');
		return $query->result();
	}

	function get_records_with_cat_division()
	{
		   $occu_ward=$this->input->post('occu_ward');
		   $zone=$this->input->post('zone');
		   $mpcb_zone=$this->input->post('mpcb_zone');
		   $occu_area=$this->input->post('city');
		   $occu_location_id=$this->input->post('occu_location_id');
		//    $divi=$this->input->post('division');
		   $divi=$this->input->post('division_id');
		   $category=$this->input->post('category');
		   $vehicle_frequency = $this->input->post('vehicle_frequency');
		   $undertaking = $this->input->post('undertaking');
		   $occu_route_id = implode(',',$this->input->post('occu_route_id'));
		$wardcondition=""; $zonecondition=""; $mpcbzonecondition=""; $citycondition=""; $loccondition=""; $divicondition=""; $categorycondition="";$vehiclefrequencycondition="";$undertakingcondition = "";$occurouteidcondition="";

		if($divi != "" )
            $divicondition="and d.div_id = $divi";

		if($category != "")
			$categorycondition="and c.cat_id = '$category'";
			
	   if($occu_area != "")
		   $citycondition="and corp_id='$occu_area'";
	   else
		   $citycondition="";
	   if($zone != "")
		   $zonecondition="and zone='$zone'";
	   else
		   $zonecondition="";
	   if($mpcb_zone != "")
		   $mpcbzonecondition="and mpcb_zone='$mpcb_zone'";
	   else
		   $mpcbzonecondition="";
	   if($occu_ward != "")
			$wardcondition="and occu_ward = '$occu_ward'";
	   else
		   $wardcondition="";
	   if($occu_location_id != "")
		   $loccondition="and loc_id='$occu_location_id'";
	   else
	   $loccondition="";
	   if($vehicle_frequency != "")
		   $vehiclefrequencycondition="and r.vehicle_frequency='$vehicle_frequency'";
	   else
		   $vehiclefrequencycondition="";
				   
	   if ($undertaking != "") 
			   $undertakingcondition = "and ed.undertaking='$undertaking'";	
	   else
	   $undertakingcondition="";

	   if($occu_route_id != "")
	   $occurouteidcondition="and r.occu_route_id in($occu_route_id)";
		   else
	   $occurouteidcondition="";

        // $query=$this->db->query("select * from billing_schema bs ,category_data_entity c,division_data_entity d, zone_master z
        // where bs.category_id=c.cat_id and bs.division_id=d.div_id and bs.zone_id = z.z_id $divicondition $categorycondition order by name,schema_name,updated_date desc;");
		
		$query=$this->db->query("select *, cm.category_name as category_group_name, c.category_name as category_type_name from billing_schema bs ,category_data_entity c,division_data_entity d, zone_master z,category_master cm, cpcb_hcf_type ct 
		where bs.category_id=c.cat_id and bs.division_id=d.div_id and bs.zone_id = z.z_id and c.master_cat_id = cm.cat_id and c.hcf_type =ct.sno $citycondition $mpcbzonecondition  $loccondition $divicondition $categorycondition $zonecondition $wardcondition order by name,schema_name,updated_date desc");

		// $query=$this->db->query("select * from billing_schema bs ,category_data_entity c,division_data_entity d, zone_master z,  bmwregistration r, occupier_extra_details ed where bs.category_id=c.cat_id and bs.division_id=d.div_id and bs.zone_id = z.z_id and d.div_id = r.occu_division and r.occupier_id=ed.occupier_id $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $vehiclefrequencycondition
		// $occurouteidcondition $undertakingcondition order by name,schema_name,updated_date desc");
		return $query->result();

	}

	function get_history_with_cat_division($billing_schema)
	{
		$this->db->join('category_data_entity','category_data_entity.cat_id = billing_schema.category_id');
		$this->db->join('division_data_entity','division_data_entity.div_id = billing_schema.division_id');
		$this->db->where('billing_schema_id',$billing_schema);
		$this->db->order_by("updated_date","desc");
		$query = $this->db->get('billing_schema');
		return $query->result();

	}
	function schema_list_record()
	{
		$query = $this->db->get('billing_schema;');
		return $query->result();

	}

	function delete_record($id)
	{
	    $transport='';$bed_rate='';$monthly_charges='';$assure_wt='';$per_day='';
		$query=$this->db->query("select * from billing_schema where billing_schema_trans_id ='$id'");
		$temp['result']=$query->result();
		foreach($temp['result'] as $row)
		{
			$transport=$row->transport;
			$excess_rate=$row->excess_rate;
			//$excess_wt=$row->excess_wt;
			$bed_rate=$row->bed_rate;
			$per_day=$row->per_day;
			$assure_wt=$row->assure_wt;
			$fixed_sec_deposit_amount =$row->fixed_sec_deposit_amount;
	        $schema_name=$row->schema_name;
	        $monthly_charges=$row->monthly_charges;
		}

		$this->db->where('billing_schema_trans_id', $id);
		$res=$this->db->delete('billing_schema');
        if($res)
        {
			//$this->db->insert('billing_schema', $data);
			//$insert_id=$this->db->insert_id();
			$uid = $this->session->userdata('user_id');
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($uid,3,$page_name[1],'billing_schema','billing_schema_trans_id',$id);
        	return true;
        }
        else
        {
           return false;
        }
	}

	function get_schema_records_by_id() {
	    $id = $this->uri->segment('3');
	    $query=$this->db->query("select bs.*, d.div_id, c.cat_id, c.min_beds, c.max_beds, cm.is_beded from billing_schema bs, category_data_entity c, category_master cm, division_data_entity d where bs.division_id = d.div_id and bs.category_id = c.cat_id and c.master_cat_id = cm.cat_id and billing_schema_trans_id ='$id'");
        return $query->result();
	}



	function get_records_by_id()
	{
		$category_id =$this->input->post('cat_id');
		$division_id =$this->input->post('division_id');

		$this->db->from('billing_schema');
		$this->db->where('category_id', $category_id);
		$this->db->where('division_id', $division_id);
		$query = $this->db->get();

		return $query->result();
	}

	function get_max_billing_schema_trans_id_no(){

		$query=$this->db->query("select max(billing_schema_code) as max_id from billing_schema");
		return $query->row('max_id');
	}
	/*
	function check_duplicate_schema() {
		$id = $this->input->post("billing_schema_id");
	 	$cat_id = $this->input->post("category_id");
		$div_id = $this->input->post("division_id");
		$zone_id = $this->input->post("zone_id");
		$billing_freq = $this->input->post("billing_freq");
		$billing_bedwise1 = $this->input->post("billing_bedwise");
		$bb;
		if($billing_bedwise == 'Y') {
			$bb = 'Y';
		}
		else if($billing_bedwise == 'N') {
			$bb = 'N';
		}
		else {

		}
		$assured_rate_type = $this->input->post("assured_rate_type");
		$u_date = date('Y-m-d', strtotime($this->input->post("updated_date"))) ;

	 	$query=$this->db->query("select count(*) as cnt from billing_schema where
	 							division_id='$div_id' and category_id='$cat_id' and zone_id='$zone_id' and billing_freq = '$billing_freq' and billing_bedwise = '$bb'
	 							and assured_rate_type = '$assured_rate_type' and updated_date='$u_date' and billing_schema_id = '$id'");
		return $query->row('cnt');
	}
	*/

	function add_bill_schema_record()
	{
		date_default_timezone_set('Asia/Kolkata');

		$schema_name =$this->input->post('schema_name');
		$this->load->model('category/schema_view_model');
		$num_rows =$this->schema_view_model->get_record_by_name($schema_name);
		if($num_rows == -1)
		{
			return 1;
		}

		$max_id=$this->get_max_billing_schema_trans_id_no();
		$sdcode=str_pad(substr($max_id,3)+1,4,'0',STR_PAD_LEFT);
		$code="BS/".$sdcode;

		$billing_bedwise= $this->input->post('billing_bedwise');
        $assured_rate_type = $this->input->post('assured_rate_type');
        $per_day=$this->input->post('per_day');
        $bed_rate=$this->input->post('bed_rate');
        $std_rate= $this->input->post('std_rate');
        $assure_wt=$this->input->post('assure_wt');
		$b_type=$this->input->post('b_type');

        $beded = $this->input->post('beded');

        if($beded == 0) {
            $billing_bedwise = 'N';
            //$per_day = 0;
            //$bed_rate = 0;
        }
        else if($beded == -1) {
            $assured_rate_type = 'M';

            //$std_rate = 0;
            //$assure_wt = 0;
        }
		$schema_id = $this->input->post('billing_schema_id');
		$cat_id = $this->input->post('category_id');
		$sub_cat_id = $this->input->post('sub_category_id');
		$division_id = $this->input->post('division_id');
		$time=strtotime($this->input->post('updated_date'));
		$updated = date('Y-m-d',$time);
		$transport=$this->input->post('transport');
		$excess_rate=$this->input->post('excess_rate');
		$fixed_sec_deposit_amount =$this->input->post('fixed_sec_deposit_amount');
		$billing_freq = $this->input->post('billing_freq');
		$excess_wt_freq= $this->input->post('excess_wt');
		$min_beds=$this->input->post('min_beds');
		$max_beds= $this->input->post('max_beds');
		$billing_schema_id=$schema_id;
		$pespl_sec_dep_amount =$this->input->post('pespl_sec_dep_amount');
		$pespl_sec_dep_type= $this->input->post('pespl_sec_dep_type');
		$pespl_sec_period = $this->input->post('pespl_sec_dep_period1');
		$pespl_sec_period_desc = $this->input->post('pespl_period');
		$cor_sec_amount= $this->input->post('cor_sec_dep_amount');
		$cor_sec_dep_type = $this->input->post('cor_sec_dep_type');
		$cor_sec_period =$this->input->post('cor_sec_dep_period1');
		$cor_sec_period_desc=$this->input->post('corp_pespl_period');
		$reg_fees = $this->input->post('reg_fees');
		$interest_chargable = $this->input->post('charge_interest');
		$bill_red_bags = $this->input->post('red_bag');
		$special_category = $this->input->post('special_category');


		$data = array(

			'transport' => $this->input->post('transport'),
			'updated_date' => $updated,
			'excess_rate' => $this->input->post('excess_rate'),
			'assure_wt' => $assure_wt,
			'per_day' => $per_day,
			'std_rate' => $std_rate,
			'monthly_charges' => $std_rate,
			'fixed_sec_deposit_amount' => $this->input->post('fixed_sec_deposit_amount'),
			'bed_rate' => $bed_rate,
			'bed_rate_type' =>$this->input->post('b_type'),
			'billing_freq' => $this->input->post('billing_freq'),
			'billing_bedwise' => $billing_bedwise,
			'excess_wt_freq' => $this->input->post('excess_wt'),
			'schema_name' =>$this->input->post('schema_name'),
			'min_beds' => $this->input->post('min_beds'),
			'max_beds' => $this->input->post('max_beds'),
			'billing_schema_id'=>$schema_id,
			'pespl_sec_dep_amount' => $this->input->post('pespl_sec_dep_amount'),
			'pespl_sec_dep_type' => $this->input->post('pespl_sec_dep_type'),
			'pespl_sec_period' => $this->input->post('pespl_sec_dep_period1'),
			'pespl_sec_period_desc' => $this->input->post('pespl_period'),
			'cor_sec_amount' => $this->input->post('cor_sec_dep_amount'),
			'cor_sec_dep_type' => $this->input->post('cor_sec_dep_type'),
			'cor_sec_period' => $this->input->post('cor_sec_dep_period1'),
			'cor_sec_period_desc' => $this->input->post('corp_pespl_period'),
			'reg_fees' => $this->input->post('reg_fees'),
			'interest_chargable' => $this->input->post('charge_interest'),
			'bill_red_bags' => $this->input->post('red_bag'),
			'category_id' => $sub_cat_id,
			'division_id' => $division_id,
			'special_category'=>$special_category,
			'assured_rate_type'=>$assured_rate_type,
			'billing_schema_code'=>$code,
			'security_deposit' => $this->input->post('pespl_sec_dep'),
			'zone_id' => $this->input->post('zone_id'),
			'tax_applicable' => $this->input->post('tax_applicable'),
			'discount_applicable' => $this->input->post('discount_applicable'),
			'remark' => $this->input->post('remark'),
		);
		$this->db->insert('billing_schema', $data);
		$insert_id=$this->db->insert_id();
		$uid = $this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,1,$page_name[1],'billing_schema','billing_schema_trans_id',$insert_id);

		return 0;
	}

	function update_record_by_id()
	{
		date_default_timezone_set('Asia/Kolkata');

		$billing_schema_id = $this->input->post('billing_schema_id');
		$schema_name = $this->input->post('billing_schema_name');
		$cat_id = $this->input->post('category_id');
		$division_id = $this->input->post('division_id');
		$time=strtotime($this->input->post('updated_date'));
		$updated = date('Y-m-d',$time);
		$transport=$this->input->post('transport');
		$excess_rate=$this->input->post('excess_rate');
		$per_day=$this->input->post('per_day');
		$assure_wt=$this->input->post('assure_wt');
		$std_rate= $this->input->post('std_rate');
		$fixed_sec_deposit_amount =$this->input->post('fixed_sec_deposit_amount');
		$bed_rate=$this->input->post('bed_rate');
		$b_type=$this->input->post('b_type');
		$billing_freq = $this->input->post('billing_freq');
		$billing_bedwise= $this->input->post('billing_bedwise');
		$excess_wt_freq= $this->input->post('excess_wt');
		$min_beds=$this->input->post('min_beds');
		$max_beds= $this->input->post('max_beds');
		$pespl_sec_dep_amount =$this->input->post('pespl_sec_dep_amount');
		$pespl_sec_dep_type= $this->input->post('pespl_sec_dep_type');
		$pespl_sec_period = $this->input->post('pespl_sec_dep_period1');
		$pespl_sec_period_desc = $this->input->post('pespl_period');
		$cor_sec_amount= $this->input->post('cor_sec_dep_amount');
		$cor_sec_dep_type = $this->input->post('cor_sec_dep_type');
		$cor_sec_period =$this->input->post('cor_sec_dep_period1');
		$cor_sec_period_desc=$this->input->post('corp_pespl_period');
		$reg_fees = $this->input->post('reg_fees');
		$interest_chargable = $this->input->post('charge_interest');
        	$bill_red_bags = $this->input->post('red_bag');
        	$assured_rate_type = $this->input->post('assured_rate_type');
		$code = $this->input->post('code');

		$data = array(
			 'category_id' =>   $cat_id,
			 'division_id'  =>   $division_id,
			 'billing_freq'  =>  $this->input->post('billing_freq'),
			 'billing_bedwise' => $this->input->post('billingBed'),
			 'cor_sec_period' =>  $this->input->post('cor_sec_dep_period1'),
			 'cor_sec_period_desc' =>  $this->input->post('corp_pespl_period'),
			 'fixed_sec_deposit_amount' => $this->input->post('fixed_sec_deposit_amount'),
			 'excess_wt_freq'  => $this->input->post('excess_wt'),
			 'bed_rate' =>   $this->input->post('bed_rate'),
			 'bed_rate_type' =>   $this->input->post('b_type'),
			 'std_rate' =>   $this->input->post('std_rate'),
			 'assure_wt'   =>  $this->input->post('assure_wt'),
			 'excess_rate'  => $this->input->post('excess_rate'),
			 'monthly_charges' =>  $this->input->post('std_rate'),
			 'per_day' =>    $this->input->post('per_day'),
			 'transport' => $this->input->post('transport'),
			 'updated_date' => $updated,
			 'billing_schema_id' => $billing_schema_id,
			 'schema_name' =>   $schema_name ,
			 'pespl_sec_dep_amount' => $this->input->post('pespl_sec_dep_amount'),
			 'pespl_sec_dep_type'  => $this->input->post('pespl_sec_dep_type'),
			 'cor_sec_amount'   =>  $this->input->post('cor_sec_dep_amount'),
			 'cor_sec_dep_type'  =>  $this->input->post('cor_sec_dep_type'),
			 'reg_fees'    =>  $this->input->post('reg_fees'),
			 'min_beds'     =>    $this->input->post('min_beds'),
			 'max_beds'     =>    $this->input->post('max_beds'),
			 'interest_chargable' => $this->input->post('charge_interest'),
			 'pespl_sec_period'  =>  $this->input->post('pespl_sec_dep_period1'),
			 'pespl_sec_period_desc' =>  $this->input->post('pespl_period'),
			 'bill_red_bags'    =>   $this->input->post('red_bag'),
			 'special_category'    =>   $this->input->post('special_category'),
			 'assured_rate_type'=>$assured_rate_type,
			 'security_deposit' => $this->input->post('pespl_sec_dep'),
			 'zone_id' => $this->input->post('zone_id'),
			 'billing_schema_code'=>$code,
			 'tax_applicable' => $this->input->post('tax_applicable'),
			 'discount_applicable' => $this->input->post('discount_applicable'),
			'remark' => $this->input->post('remark'),
			);

		$this->db->insert('billing_schema', $data);
		$insert_id= $this->db->insert_id();

		if($insert_id)
		{
	       		$user_se_id=$this->session->userdata('user_id');
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($user_se_id,1,$page_name[1],'billing_schema','billing_schema_trans_id',$id);
			return $insert_id;
		}
	}

    function update_schema_record_by_id()
    {
        date_default_timezone_set('Asia/Kolkata');

        $id = $this->input->post('id');
        $schema_name = $this->input->post('schema_name');
        $cat_id = $this->input->post('category_id');
        $division_id = $this->input->post('division_id');
        $time=strtotime($this->input->post('updated_date'));
        $updated = date('Y-m-d',$time);
        $transport=$this->input->post('transport');
        $excess_rate=$this->input->post('excess_rate');
        $per_day=$this->input->post('per_day');
        $assure_wt=$this->input->post('assure_wt');
        $std_rate= $this->input->post('std_rate');
        $fixed_sec_deposit_amount =$this->input->post('fixed_sec_deposit_amount');
        $bed_rate=$this->input->post('bed_rate');
		$b_type=$this->input->post('b_type');
        $billing_freq = $this->input->post('billing_freq');
        $billing_bedwise= $this->input->post('billing_bedwise');
        $excess_wt_freq= $this->input->post('excess_wt');
        $min_beds=$this->input->post('min_beds');
        $max_beds= $this->input->post('max_beds');
        $pespl_sec_dep_amount =$this->input->post('pespl_sec_dep_amount');
        $pespl_sec_dep_type= $this->input->post('pespl_sec_dep_type');
        $pespl_sec_period = $this->input->post('pespl_sec_dep_period1');
        $pespl_sec_period_desc = $this->input->post('pespl_period');
        $cor_sec_amount= $this->input->post('cor_sec_dep_amount');
        $cor_sec_dep_type = $this->input->post('cor_sec_dep_type');
        $cor_sec_period =$this->input->post('cor_sec_dep_period1');
        $cor_sec_period_desc=$this->input->post('corp_pespl_period');
        $reg_fees = $this->input->post('reg_fees');
        $interest_chargable = $this->input->post('charge_interest');
        $bill_red_bags = $this->input->post('red_bag');
        $assured_rate_type = $this->input->post('assured_rate_type');

        $data = array(
            // 'category_id' =>   $cat_id,
           //  'division_id'  =>   $division_id,
             'billing_freq'  =>  $this->input->post('billing_freq'),
             'billing_bedwise' => $this->input->post('billingBed'),
             'cor_sec_period' =>  $this->input->post('cor_sec_dep_period1'),
             'cor_sec_period_desc' =>  $this->input->post('corp_pespl_period'),
             'fixed_sec_deposit_amount' => $this->input->post('fixed_sec_deposit_amount'),
             'excess_wt_freq'  => $this->input->post('excess_wt'),
             'bed_rate' =>   $this->input->post('bed_rate'),
             'bed_rate_type' =>   $this->input->post('b_type'),
             'std_rate' =>   $this->input->post('std_rate'),
             'assure_wt'   =>  $this->input->post('assure_wt'),
             'excess_rate'  => $this->input->post('excess_rate'),
             'monthly_charges' =>  $this->input->post('std_rate'),
             'per_day' =>    $this->input->post('per_day'),
             'transport' => $this->input->post('transport'),
             'updated_date' => $updated,
           //  'billing_schema_id' => $billing_schema_id,
           //  'schema_name' =>   $schema_name ,
             'pespl_sec_dep_amount' => $this->input->post('pespl_sec_dep_amount'),
             'pespl_sec_dep_type'  => $this->input->post('pespl_sec_dep_type'),
             'cor_sec_amount'   =>  $this->input->post('cor_sec_dep_amount'),
             'cor_sec_dep_type'  =>  $this->input->post('cor_sec_dep_type'),
             'reg_fees'    =>  $this->input->post('reg_fees'),
             'min_beds'     =>    $this->input->post('min_beds'),
             'max_beds'     =>    $this->input->post('max_beds'),
             'interest_chargable' => $this->input->post('charge_interest'),
             'pespl_sec_period'  =>  $this->input->post('pespl_sec_dep_period1'),
             'pespl_sec_period_desc' =>  $this->input->post('pespl_period'),
             'bill_red_bags'    =>   $this->input->post('red_bag'),
             'special_category'    =>   $this->input->post('special_category'),
             'security_deposit' => $this->input->post('pespl_sec_dep'),
			 'zone_id' => $this->input->post('zone_id'),
			 'tax_applicable' => $this->input->post('tax_applicable'),
			 'discount_applicable' => $this->input->post('discount_applicable'),
			 'assured_rate_type'=>$assured_rate_type,
			'remark' => $this->input->post('remark'),
            );
        $this->db->where('billing_schema_trans_id',$id);
        $res=$this->db->update('billing_schema', $data);
		if (!$res && $this->db->_error_number()==1062) {
		   echo "hi";
			exit;
		} else {
		   //other logics here
		}


        if($res)
        {
       		$user_se_id=$this->session->userdata('user_id');
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($user_se_id,2,$page_name[1],'billing_schema','billing_schema_trans_id',$id);
	        return $id;
        }
        else {
        return false;
        }
    }

}
