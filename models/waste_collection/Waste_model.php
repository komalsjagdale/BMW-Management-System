<?php date_default_timezone_set('Asia/Kolkata');

class Waste_model extends CI_Model
{

	function add_record_waste()
	{
		$collectionID = $this->waste_model->get_max_collection();
		$page = $this->input->post('page');
		$barcode = $this->input->post('barcode');
		$customer_id = $this->input->post('occupier_id');
		$from_date = $this->input->post('from');
		$weight = $this->input->post('total_bag_wt');
		$bag_cnt = $this->input->post('total_bag_cnt');
		$batch_id = $this->input->post('batch_id');
		$waste_types = $this->input->post('waste_types');
		$today_time = date('Y-m-d h:i:s');
		$data = array(
			'BatchID' => $batch_id,
			'BatchNo' => $batch_id,
			'ProcessType' => $waste_types,
			'BatchDate' => $today_time,
			'StartTime' => $today_time,
			'EndTime' => $today_time,
			'Status' => 0
		);

		$this->db->insert('batch_process_master', $data);
		$id = $this->insert_db();

		$query = $this->db->query("insert into waste_collection_outward(occupier_id,Barcode,CollectionDate,CollectionTime,VehicleID,NoOfBags,Weight,OutwardType,
		MachineID,BatchID) (select occupier_id,dw.Barcode ,date(now()),time(now()),VehicleID, NoOfBags,dw.Weight,'$waste_types' as InwardType,MachineNo,batch_id
		from daily_waste_collection dw, temp_waste_outward t where t.barcode=dw.Barcode and  t.batch_id='$batch_id' );");

		return $id;
	}
	function add_waste_inward_in_plant()
	{
		$page = $this->input->post('page');
		$uid = $this->session->userdata('user_id');
		$barcode = $this->input->post('barcode');
		$inward_weight = $this->input->post('weight');
		$inward_date = date('Y-m-d', strtotime($this->input->post('inward_date')));
		$inward_time = date('H:i:s');
		$inward_vehicle = $this->input->post('inward_vehicle');
		$inward_machine = $this->input->post('inward_machine');

		$query = $this->db->query("update daily_waste_collection set inward_MachineNo='$inward_machine', inwardTime='$inward_time',  inward_VehicleID='$inward_vehicle', inward_flag=1, inwardByID='$uid',inwarddate='$inward_date', inward_weight='$weight' where barcode='$barcode'");
		if ($query) {
			$query = $this->db->query("select CollectionID from daily_waste_collection where barcode='$barcode'");

			$cid = $query->row('CollectionID');
			$user_se_id = $this->session->userdata('session_id');
			$uid = $this->session->userdata('user_id');
			//$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$page_name = "Waste Inward In Plant";
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 2, $page_name, 'daily_waste_collection', 'CollectionID', $cid);
			return 1;
		} else return 0;
	}

	function get_barcode($barcode)
	{
		$query = $this->db->query("select d.Barcode as barcode from daily_waste_collection d, new_barcode n where d.CollectionID = n.collection_id and n.old_barcode = '$barcode'");
		return $query->row('barcode');
	}
	////---------------Start Scanning Machine---------------------------------//////////////

	function get_scanning_records()
	{
		$id = $this->uri->segment('3');
		$query = $this->db->query("select * from scanning_machine_master where id= '$id'");
		return $query->result();
	}

	function update_scanning_machine()
	{
		$id = $this->input->post('id');
		$scanning_machine = $this->input->post('scanning_machine');
		$remark = $this->input->post('remark');

		$data = array(

			'scanning_machine' => $this->input->post('scanning_machine'),
			'remark' => $this->input->post('remark'),
		);
		$this->db->where('id', $id);
		$res = $this->db->update('scanning_machine_master', $data);
		if ($res) {

			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 2, $page_name[1], 'scanning_machine_master', 'id', $id);

			return true;
		} else {
			return false;
		}
	}

	function get_scanned_records()
	{
		$query = $this->db->query("select * from scanning_machine_master  order by scanning_machine;");
		return $query->result();
	}

	function add_scanning_record()
	{
		$id = $this->input->post('id');
		$flag = 0;
		$query = $this->db->query("select * from scanning_machine_master where id = '$id'");
		if ($query->num_rows() >= 1) {
			$flag = 1;
			return $flag;
		}
		$data = array(
			'scanning_machine' => $this->input->post('scanning_machine'),
			'remark' => $this->input->post('remark')
		);

		$this->db->insert('scanning_machine_master', $data);
		$insert_id = $this->db->insert_id();
		$uid = $this->session->userdata('user_id');
		$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg = add_log_entry($uid, 1, $page_name[1], 'scanning_machine_master', 'id', $insert_id);
		return $flag;
	}

	function get_machine_records()
	{

		$query = $this->db->query("select * from scanning_machine_master");
		return $query->result();
	}


	function delete_machine_record()
	{
		$this->db->where('id', $id);
		$this->db->delete('scanning_machine_master');

		$uid = $this->session->userdata('user_id');
		$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg = add_log_entry($uid, 3, $page_name[1], 'scanning_machine_master', 'id', $id);
	}

	/////-----------------End Scanning Machine-------------------------------////////////////////////////////

	/*-----------Material Description ---------------------------------------------*/


	function add_material()
	{
		$material_id = $this->input->post('material_id');
		$flag = 0;
		$query = $this->db->query("select * from material_description where material_id = '$material_id'");
		if ($query->num_rows() >= 1) {
			$flag = 1;
			return $flag;
		}
		$data = array(
			'material_name' => $this->input->post('material_name'),
		);

		$this->db->insert('material_description', $data);
		$insert_id = $this->db->insert_id();
		$uid = $this->session->userdata('user_id');
		$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg = add_log_entry($uid, 1, $page_name[1], 'material_description', 'material_id', $insert_id);
		return $flag;
	}

	function get_material_records()
	{
		$material_id = $this->uri->segment('3');
		$query = $this->db->query("select * from material_description where material_id= '$material_id'");
		return $query->result();
	}


	function get_material_description()
	{

		$query = $this->db->query("select * from material_description");
		return $query->result();
	}


	function update_material_desc()
	{
		$material_id = $this->input->post('material_id');
		$material_name = $this->input->post('material_name');

		$data = array(

			'material_name' => $this->input->post('material_name'),
		);
		$this->db->where('material_id', $material_id);
		$res = $this->db->update('material_description', $data);
		if ($res) {

			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 2, $page_name[1], 'material_description', 'material_id', $material_id);
			return true;
		} else {
			return false;
		}
	}

	//---------------------------------------Working Time------------------------------------------------------------------


	function get_working_time()
	{

		$query = $this->db->query("select * from working_time");
		return $query->result();
	}


	function add_time()
	{
		$working_time = $this->input->post('working_time');
		$flag = 0;
		$query = $this->db->query("select * from working_time where working_time = '$working_time'");
		if ($query->num_rows() >= 1) {
			$flag = 1;
			return $flag;
		}
		$data = array(
			'working_time' => $this->input->post('working_time'),
		);

		$this->db->insert('working_time', $data);
		$insert_id = $this->db->insert_id();
		$uid = $this->session->userdata('user_id');
		$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg = add_log_entry($uid, 1, $page_name[1], 'working_time', 'id', $insert_id);
		return $flag;
	}

	function get_time()
	{
		$id = $this->uri->segment('3');
		$query = $this->db->query("select * from working_time where id= '$id'");
		return $query->result();
	}


	function update_time()
	{
		$id = $this->input->post('id');
		$working_time = $this->input->post('working_time');

		$data = array(

			'working_time' => $this->input->post('working_time'),
		);
		$this->db->where('id', $id);
		$res = $this->db->update('working_time', $data);
		if ($res) {

			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 2, $page_name[1], 'working_time', 'id', $id);
			return true;
		} else {
			return false;
		}
	}



	//------------------------------------------------------------------------------------------------------------------------
	function add_waste_outward($collectionID, $customerID, $barcode, $vehicleid, $weight, $waste_types, $batch_id, $machineid)
	{

		$data = array(
			'CollectionID' => $collectionID,
			'occupier_id' => $customerID,
			'Barcode' => $barcode,
			'CollectionDate' => date(now()),
			'CollectionTime' => time(now()),
			'VehicleID' => $vehicleid,
			'NoOfBags' => $bag_cnt,
			'Weight' => $weight,
			'OutwardType' => $waste_types,
			'BatchID' => $batch_id,
			'MachineID' => $machineid
		);

		$this->db->insert('waste_collection_outward12', $data);
		$id = $this->insert_db();
		return $id;
	}

	function get_records()
	{
		$date = date('Y-m-d');
		$query = $this->db->get('daily_waste_collection');
		return $query->result();
	}

	function get_max_collection()
	{
		$query = $this->db->query('select max(CollectionID)+1 as collectionID from daily_waste_collection ');
		return $query->row('collectionID');
	}

	function get_waste_out_records($outward_type)
	{
		$from = $this->input->post('from');
		$query = $this->db->query("select Barcode,Weight,NoOfBags,occu_name from waste_collection_outward o,bmwregistration r where r.occupier_id=o.occupier_id
			and CollectionDate='$from'");
		return $query->result();
	}

	function get_max_batch_id($outward_type)
	{
		$from = $this->input->post('from');
		$query = $this->db->query("select  one.weight, one.bag_cnt, if(two.batch_id>coalesce(three.batch_id,0),two.batch_id+1, coalesce(three.batch_id,0)+1) as
			batch_id from (select sum(Weight) as weight,sum(NoOfBags) as bag_cnt ,occu_name,barcode from waste_collection_outward dw,bmwregistration r
			where r.occupier_id=dw.occupier_id and CollectionDate='$from' and OutwardType='$outward_type') as one INNER JOIN (select max(BatchID) as batch_id
			from waste_collection_outward) as two on (1=1) LEFT JOIN (select max(batch_id) as batch_id from temp_waste_outward) as three on (1=1); ");
		return $query->result();
	}


	function get_waste_outward_record($session)
	{
		$collectiondate = date('Y-m-d');
		$batch = $this->input->post('batch_id');
		$query = $this->db->query("SELECT dw.Barcode,dw.Weight,r.occu_name FROM temp_waste_outward t,daily_waste_collection dw,bmwregistration r
			where r.occupier_id=dw.occupier_id and t.barcode=dw.barcode and t.batch_id='$batch' and cdate='$collectiondate';");
		return $query->result();
	}

	function get_waste_outward_record_list()
	{
		$from_date = $this->input->post('from');
		$waste_type = $this->input->post('waste_type');
		$f_date = date("Y-m-d", strtotime($from_date));
		$query = $this->db->query("select wc.CollectionID, wc.occupier_id, wc.Barcode, wc.Weight, wc.BatchID, b.occu_name from waste_collection_outward wc,
			bmwregistration b where b.occupier_id = wc.occupier_id and wc.OutwardType = '$waste_type' and wc.CollectionDate = '$f_date' ");
		return $query->result();
	}

	function sum_of($data)
	{
		$query = $this->db->query("SELECT count(*) as total_bag_cnt,SUM(weight) as total_weight FROM temp_waste_outward
									WHERE session = '$data'");
	}

	function get_daily_waste_records($barcode)
	{
		/*$color=substr($barcode,15,1);
			$size=substr($barcode,16,1);*/
		$color = substr($barcode, 8, 1);
		$size = substr($barcode, 9, 1);

		$query = $this->db->query("select two.occupier_id,two.is_closed, coalesce(IF(one.incount>0,'FALSE',three.bag_capacity),0) as Weight,
			coalesce(IF(zero.outcount=0,'FALSE',two.occu_name),0) as occu_name from (select count(*) as outcount from barcodedtls where Barcode='$barcode') as
			zero LEFT Join (select count(*) as incount from daily_waste_collection where Barcode='$barcode') as one on (1=1) LEFT JOIN (select occu_name, r.is_closed,
			r.occupier_id from bmwregistration r,barcodedtls b where r.occupier_id=b.occupier_id and b.Barcode='$barcode') as two on (1=1) LEFT JOIN
			(select bag_capacity from bag_data_entity where color like '$color%' and size_no=$size and item_type='Bag' ) as three on (1=1) LEFT Join (select count(*) as usecount
			from daily_waste_collection where Barcode='$barcode') as four on (1=1);");

		return $query->result();
	}

	function get_daily_collected_barcode($barcode)
	{
		$query = $this->db->query("select vehicle_id,r.occupier_id,barcode,weight,occu_name,reg_no,bag_capacity,inward_flag from daily_waste_collection dw, bmwregistration r,vehicle_data_entity v ,bag_data_entity b, bag_color_master bc where r.occupier_id=dw.occupier_id and v.vehicle_id=dw.VehicleID and b.color_id=bc.color_id and substr(b.size_no,1,1)=substr(barcode,10,1) and bc.color_code=substr(barcode,9,1) and Barcode='$barcode' and b.size_no=substr(barcode,10,1)");
		return $query->result();
	}

	function get_outward_register_records($barcode)
	{
		$color = substr($barcode, 8, 1);
		$size = substr($barcode, 9, 1);

		$query = $this->db->query("select  zero.issue_cnt as issue_cnt, one.collect_cnt, two.out_cnt, three.* from (select count(*) as issue_cnt from barcodedtls where barcode = '$barcode') as zero left join (select count(*) as collect_cnt from daily_waste_collection where Barcode = '$barcode') as one on (1=1) left join (select count(*) as  out_cnt from waste_collection_outward where Barcode = '$barcode') as two on (1=1) left join (select r.occupier_id, r.cust_no, r.cust_code, r.occu_name, d.CollectionID, d.Barcode, d.VehicleID, d.Weight, d.InwardType from bmwregistration r, daily_waste_collection d where r.occupier_id = d.occupier_id and d.barcode = '$barcode') as three on (1=1)");
		/*
			$query=$this->db->query("select r.occupier_id, r.cust_no, r.cust_code, r.occu_name, d.CollectionID, d.occupier_id, d.Barcode, d.VehicleID, d.Weight, d.InwardType from bmwregistration r, daily_waste_collection d where r.occupier_id = d.occupier_id and d.barcode = '$barcode'");
			return $query->result();
            */
	}

	/* --------------- -------------------------- -------------------------- -----------------------------*/


	function add_barcode_details()
	{
		$barcode = $this->input->post('barcode');

		$customerid = $this->input->post('customer_id');
		$weight = $this->input->post('bag_wt');

		/*	if (strpos($barcode,'Y') !== false) {
					 	$inward_type="Y";
            		}
			elseif (strpos($barcode,'R') !== false) {
			    $inward_type="R";
			}
			elseif (strpos($barcode,'W') !== false) {
				$inward_type="W";
			}
			elseif (strpos($barcode,'B') !== false) {
                	$inward_type="B";
            		}*/

		$inward_type = substr($barcode, 8, 1);

		$today_date = $this->input->post('from_date');
		$today_date1 = date("Y-m-d", strtotime($today_date));
		$data = array(

			'occupier_id' => $customerid,
			'Barcode' => $barcode,
			'CollectionDate' => $today_date1,
			'CollectionTime' => date('H:i:s'),
			'VehicleID' => $this->input->post('vehicle_id'),
			'NoOfBags' => '1',
			'Weight' => $this->input->post('bag_wt'),
			'MachineNo' => $this->input->post('machine_no'),
			'InwardType' => $inward_type,
			/*below line added by siddharth*/
			'CreatedByID' => $this->input->post('createdbyid'),
		);
		$this->db->insert('daily_waste_collection', $data);
		$insert_id = $this->db->insert_id();

		if ($insert_id) {
			$user_se_id = $this->session->userdata('session_id');
			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 1, $page_name[1], 'daily_waste_collection', 'CollectionID', $insert_id);
			return $insert_id;
		}
	}
	function add_regenerate_barcode_details($barcode, $old_barcode)
	{
		$customerid = $this->input->post('occupier_id');
		$weight = $this->input->post('bag_wt');
		$covid_flag = $this->input->post('covid_flag');
		$inward_type = substr($barcode, 8, 1);

		$today_date1 = date("Y-m-d", strtotime($this->input->post('from')));
		$data = array(
			'occupier_id' => $customerid,
			'Barcode' => $barcode,
			'CollectionDate' => $today_date1,
			'CollectionTime' => date('H:i:s'),
			'VehicleID' => $this->input->post('vehicle_id'),
			'NoOfBags' => '1',
			'Weight' => $this->input->post('bag_wt'),
			'MachineNo' => $this->input->post('machine_no'),
			'InwardType' => $inward_type,
			'CreatedByID' => $covid_flag,
		);
		$this->db->insert('daily_waste_collection', $data);
		$insert_id = $this->db->insert_id();

		$data1 = array(
			'collection_id' => $insert_id,
			'old_barcode' => $old_barcode,
			'new_barcode' => $barcode,
		);
		$this->db->insert('new_barcode', $data1);



		if ($insert_id) {
			$user_se_id = $this->session->userdata('session_id');
			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 1, $page_name[1], 'daily_waste_collection', 'CollectionID', $insert_id);
			return $insert_id;
		}
	}
	function add_new_generate_barcode_details($barcode, $customerid, $weight, $collection_date, $collection_time, $VehicleID)
	{
		$inward_type = substr($barcode, 8, 1);

		//$today_date1 = date("Y-m-d", strtotime($this->input->post('from')) );
		$data = array(
			'occupier_id' => $customerid,
			'Barcode' => $barcode,
			'CollectionDate' => $collection_date,
			'CollectionTime' => $collection_time,
			'VehicleID' => $VehicleID,
			'NoOfBags' => '1',
			'Weight' => $weight,
			'MachineNo' => '',
			'InwardType' => $inward_type,
		);
		$this->db->insert('daily_waste_collection', $data);
		$insert_id = $this->db->insert_id();



		if ($insert_id) {
			$user_se_id = $this->session->userdata('session_id');
			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 1, $page_name[1], 'daily_waste_collection', 'CollectionID', $insert_id);
			return $insert_id;
		}
	}
	function add_barcode_test()
	{
		//echo "1233";

		//$start_barcode;$end_barcode;
		$quantity = 1;
		$old_barcode = $this->input->post('barcode');
		$occupier_id = $this->input->post('customer_id');

		$bag_id = substr($old_barcode, 4, 2);

		$color_id = $this->get_color_id($bag_id);
		$size_no = $this->get_size_no($bag_id);
		$color = $this->get_color($color_id);

		// check old barcode exist
		$o_query = $this->db->query("select count(*) as cnt from barcodedtls where bag_id = '$bag_id' and occupier_id = '$occupier_id'");
		$cnt = $o_query->row('cnt');

		if ($cnt > 0) {

			$query = $this->db->query("select one.cust_no, one.occupier_id, three.ID as barcode_master_id,
                                            coalesce(two.barcodeno,0)+1 as barcodeno,
                                            coalesce(two.barcodeid,0)+1 as barcodeid,
                                            coalesce(two.barcode,'') as Barcode,
                                            coalesce(two.prefix,'A') as prefix
                                            from (select cust_no,occupier_id from bmwregistration where occupier_id='$occupier_id') as one
                                            LEFT JOIN (select occupier_id,BarcodeNo,Barcode,BarcodeID, prefix,
                                            bag_id from barcodedtls b where b.occupier_id = '$occupier_id' and b.bag_id = '$bag_id'
                                            order by BarcodeID desc limit 1)as two on (one.occupier_id=two.occupier_id) LEFT JOIN (select ID, occupier_id
                                            from barcodemaster) as three on (one.occupier_id=three.occupier_id)");


			$start['temp1'] = $query->result();
			$barcodeid = '';
			$barcodeno = '';
			$start_code = '';

			$this->load->helper('user_helper');
			/*$state_code = get_state_code();
            $operator_code = get_operator_code();
            */

			$query1 = $this->db->query("select state_code,operator_code from company;");
			$state_code = $query1->row('state_code');
			$operator_code = $query1->row('operator_code');

			foreach ($start['temp1'] as $row) {
				$start_code = $row->Barcode;
				$barcodeid = $row->barcodeid;
				$cust_no = $row->cust_no;
				$barcodeno = $row->barcodeno;
				$prefix = $row->cust_no;
			}  // end for
			$color_prefix = $this->get_color_prefix($bag_id);
			$color_code = $this->get_color_code($bag_id);

			static $new_code = 0;
			$start_code;
			//$temp_code = '('.$color_prefix.')'.'GEN'.$state_code.$operator_code.$cust_no.$color_code.$size_no;

			$temp_code = $state_code . $operator_code . $cust_no . $color_code . $size_no;

			$last_digits = substr($start_code, 10, 5);
			$last_digits;

			$this->load->helpers('barcodedetails_helper');
			$x = generate_next_barcode($last_digits, $quantity);

			//$new_temp_code = $temp_code.$x;
			//print_r($x);
			//exit;
			$i = 0;

			for ($i = 0; $i < count($x); $i++) {
				$new_temp_code = $temp_code . $x[$i];
				$barcodeno++;
				if ($i == 0)
					$start_code = $new_temp_code;
				$this->load->model('barcode/Barcodedtls_model');
				$this->Barcodedtls_model->add_record($barcodeid, $barcodeno, $barcode_master_id, $occupier_id, $prefix, $color, $size_no, $new_temp_code, $bag_id);
			} // end for
			$end_code = $new_temp_code;

			/*if (strpos($start_code,'Y') !== false) {
                            $inward_type="Y";
                }
                elseif (strpos($start_code,'R') !== false) {
                    $inward_type="R";
                }
                elseif (strpos($start_code,'W') !== false) {
                    $inward_type="W";
                }
                elseif (strpos($start_code,'B') !== false) {
                    $inward_type="B";
                }*/

			$inward_type = substr($start_code, 8, 1);

			//$endcode=$add_code;
			//return $start_code."-".$end_code;
			$today_date = $this->input->post('from');
			$today_date1 = date("Y-m-d", strtotime($today_date));
			$data = array(

				'occupier_id' => $occupier_id,
				'Barcode' => $start_code,
				'CollectionDate' => $today_date1,
				'CollectionTime' => date('H:i:s'),
				'VehicleID' => $this->input->post('vehicle_id'),
				'NoOfBags' => '1',
				'Weight' => $this->input->post('bag_wt'),
				'MachineNo' => $this->input->post('machine_no'),
				'InwardType' => $inward_type,
			);
			$this->db->insert('daily_waste_collection', $data);
			$insert_id = $this->db->insert_id();

			$data1 = array(
				'collection_id' => $insert_id,
				'old_barcode' => $old_barcode,
				'new_barcode' => $start_code,
			);
			$this->db->insert('new_barcode', $data1);
			$insert_id1 = $this->db->insert_id();
		} // end if

		else if ($cnt == 0) {

			//echo "hi";


			$start_barcode = $this->start_barcode($bag_id, $endcode, $quantity, $color, $size_no, $occupier_id, $barcode_master_id);
			$newbarcode = explode("-", $start_barcode);
			//print_r($start_barcode);
			//exit;
			$start_barcode = $newbarcode[0];
			$end_barcode = $newbarcode[1];

			$weight = $this->input->post('bag_wt');

			/*if (strpos($start_barcode,'Y') !== false) {
    					 	$inward_type="Y";
                }
    			elseif (strpos($start_barcode,'R') !== false) {
    			    $inward_type="R";
    			}
    			elseif (strpos($start_barcode,'W') !== false) {
    				$inward_type="W";
    			}
    			elseif (strpos($start_barcode,'B') !== false) {
                    $inward_type="B";
                }*/

			$inward_type = substr($start_barcode, 8, 1);

			$today_date = $this->input->post('from');
			$today_date1 = date("Y-m-d", strtotime($today_date));
			$data = array(

				'occupier_id' => $occupier_id,
				'Barcode' => $start_barcode,
				'CollectionDate' => $today_date1,
				'CollectionTime' => date('H:i:s'),
				'VehicleID' => $this->input->post('vehicle_id'),
				'NoOfBags' => '1',
				'Weight' => $this->input->post('bag_wt'),
				'MachineNo' => $this->input->post('machine_no'),
				'InwardType' => $inward_type,
			);
			$this->db->insert('daily_waste_collection', $data);
			$insert_id = $this->db->insert_id();

			if ($insert_id) {
				$data = array(
					'collection_id' => $insert_id,
					'old_barcode' => $old_barcode,
					'new_barcode' => $start_barcode,
				);
				$this->db->insert('new_barcode', $data);
				$insert_id = $this->db->insert_id();
			} // end if

		} // end else if

		else {
		}

		return $insert_id;
	} // end function

	function get_color_id($bag_id)
	{
		$query = $this->db->query("select color_id from bag_data_entity where bag_id = '$bag_id'");
		return $query->row('color_id');
	}

	function get_color($id)
	{
		$query = $this->db->query("select color_code from bag_color_master where color_id = '$id'");
		return $query->row('color_code');
	}

	function get_size_no($id)
	{
		$query = $this->db->query("select size_no from bag_data_entity where bag_id = '$id'");
		return $query->row('size_no');
	}

	function start_barcode($bag_id, &$endcode, $quantity, $color, $size_no, $occupier_id, $barcode_master_id)
	{
		// Generate all barcode

		//$occupier_id = $this->input->post('occupier_id');
		/*
			$query = $this->db->query("select one.cust_no, one.occupier_id, three.ID as barcode_master_id,
			coalesce(two.barcodeno,0)+1 as barcodeno,
			coalesce(two.barcodeid,0)+1 as barcodeid,
			coalesce(two.barcode,'') as Barcode,
			coalesce(two.prefix,'A') as prefix
			from (select cust_no,occupier_id from bmwregistration where occupier_id='$occupier_id') as one
			LEFT JOIN (select occupier_id,BarcodeNo,Barcode,BarcodeID, prefix, bag_id from barcodedtls b where
			b.occupier_id = '$occupier_id' and b.bag_id = '$bag_id' order by BarcodeID desc limit 1)as two on (one.occupier_id=two.occupier_id)");
	        */

		$query = $this->db->query("select one.cust_no, one.occupier_id, three.ID as barcode_master_id,
            coalesce(two.barcodeno,0)+1 as barcodeno,
            coalesce(two.barcodeid,0)+1 as barcodeid,
            coalesce(two.barcode,'') as Barcode,
            coalesce(two.prefix,'A') as prefix
            from (select cust_no,occupier_id from bmwregistration where occupier_id='$occupier_id') as one
            LEFT JOIN (select occupier_id,BarcodeNo,Barcode,BarcodeID, prefix,
            bag_id from barcodedtls b where b.occupier_id = '$occupier_id' and b.bag_id = '$bag_id'
            order by BarcodeID desc limit 1)as two on (one.occupier_id=two.occupier_id) LEFT JOIN (select ID, occupier_id from barcodemaster) as
            three on (one.occupier_id=three.occupier_id)");


		$start['temp1'] = $query->result();
		$barcodeid = '';
		$barcodeno = '';
		$start_code = '';

		$this->load->helper('user_helper');
		/*$state_code = get_state_code();
			$operator_code = get_operator_code();
			*/

		$query1 = $this->db->query("select state_code,operator_code from company;");
		$state_code = $query1->row('state_code');
		$operator_code = $query1->row('operator_code');

		foreach ($start['temp1'] as $row) {
			$start_code = $row->Barcode;
			$barcodeid = $row->barcodeid;
			$cust_no = $row->cust_no;
			$barcodeno = $row->barcodeno;
			$prefix = $row->cust_no;
		}
		$color_prefix = $this->get_color_prefix($bag_id);
		$color_code = $this->get_color_code($bag_id);

		static $new_code = 0;
		echo $start_code;
		//$temp_code = '('.$color_prefix.')'.'GEN'.$state_code.$operator_code.$cust_no.$color_code.$size_no;

		$temp_code = $state_code . $operator_code . $cust_no . $color_code . $size_no;

		$last_digits = substr($start_code, 10, 5);
		echo $last_digits;

		$this->load->helpers('barcodedetails_helper');
		$x = generate_next_barcode($last_digits, $quantity);

		//$new_temp_code = $temp_code.$x;
		//print_r($x);
		//exit;
		$i = 0;

		for ($i = 0; $i < count($x); $i++) {
			$new_temp_code = $temp_code . $x[$i];
			$barcodeno++;
			if ($i == 0)
				$start_code = $new_temp_code;
			$this->load->model('barcode/Barcodedtls_model');
			$this->Barcodedtls_model->add_record($barcodeid, $barcodeno, $barcode_master_id, $occupier_id, $prefix, $color, $size_no, $new_temp_code, $bag_id);
		}
		$end_code = $new_temp_code;

		//$endcode=$add_code;
		return $start_code . "-" . $end_code;
	}

	function get_color_code($id)
	{
		$query = $this->db->query("select color_code from bag_color_master m,bag_data_entity b where b.color_id=m.color_id and b.bag_id='$id';");
		return $query->row('color_code');
	}

	function get_color_prefix($id)
	{
		$query = $this->db->query("select color_prefix from bag_color_master m,bag_data_entity b where b.color_id=m.color_id and b.bag_id='$id';");
		return $query->row('color_prefix');
	}



	function get_daily_waste($vehicle_id, $t_date)
	{
		$date = date('Y-m-d', strtotime($t_date));
		$query = $this->db->query("select one.*, two.reg_no from (select d.*, r.occu_name from daily_waste_collection d, bmwregistration r where d.occupier_id = r.occupier_id and d.CollectionDate = '$date' and d.VehicleID = '$vehicle_id' order by d.CollectionID desc limit 5)as one left join (select * from vehicle_data_entity)as two on(one.VehicleID = two.vehicle_id)");
		return $query->result();
	}

	function get_daily_waste_inward($cdate)
	{
		$cdate = date('Y-m-d', strtotime($cdate));
		$query = $this->db->query("select d.*, b.cust_code, b.occu_name from daily_waste_collection d, bmwregistration b where d.occupier_id=b.occupier_id and  inward_flag=1 and inwardDate='$cdate' order by inwardtime desc");
		return $query->result();
	}

	function get_daily_waste_by_today()
	{
		$from_date = date('Y-m-d');
		$date = date("Y-m-d", strtotime($from_date));

		$query = $this->db->query("select * from daily_waste_collection,bmwregistration
		where daily_waste_collection.occupier_id=bmwregistration.occupier_id
		and CollectionDate= '$date' order by occu_name asc;  ");
		return $query->result();
	}


	function get_daily_waste_collection()
	{
		$condition = '';
		$from_date = $this->input->post('from');
		$machine_no = $this->input->post('machine_no');
		$date = date("Y-m-d", strtotime($from_date));
		$includebag = $this->input->post('includebag');

		$covid_status = $this->input->post('covid');

		$covidCondition = "";
		$barcodescancon = "";


		if ($includebag == 'YES') {
			$barcodescancon = " AND bde.bags_description IS NOT NULL AND bde.bags_description <> ''";
		} elseif ($includebag == 'NO') {
			$barcodescancon = " AND (bde.bags_description IS NULL OR bde.bags_description = '')";
		} else
			$barcodescancon = "";


		if ($covid_status == 'ALL')
			$covidCondition = "";

		if ($covid_status == 'OC')
			$covidCondition = "and CreatedByID= 9 ";

		if ($covid_status == 'EC')
			$covidCondition = "and (CreatedByID=0 OR CreatedByID is null)";

		if ($machine_no != '') {
			$condition = "and CollectionDate= '$date' and MachineNo = '$machine_no'";
		} else {
			$condition = "and CollectionDate= '$date'";
		}
		// $query = $this->db->query("select one.*, two.reg_no from (select d.*, r.occu_name from daily_waste_collection d, bmwregistration r where d.occupier_id = r.occupier_id $condition $covidCondition)as one left join(select * from vehicle_data_entity order by vehicle_id)as two on(one.VehicleID = two.vehicle_id)  ");
		// $query = $this->db->query("select SUBSTR(one.Barcode, 9, 1)  AS color_code, SUBSTR(one.Barcode,10, 1)  AS size_no,one.*, two.reg_no, bcm.color_id, bde.bags_description from (select d.*, r.occu_name from daily_waste_collection d, bmwregistration r where d.occupier_id = r.occupier_id $condition $covidCondition and substr(d.barcode,10,1)!='Q' )as one left join(select * from vehicle_data_entity order by vehicle_id)as two on(one.VehicleID = two.vehicle_id) LEFT JOIN ( SELECT color_code, GROUP_CONCAT(color_id) AS color_id FROM bag_color_master GROUP BY color_code ) AS bcm ON SUBSTR(one.Barcode, 9, 1) = bcm.color_code LEFT JOIN bag_data_entity bde ON FIND_IN_SET(bde.color_id, bcm.color_id) AND bde.size_no = SUBSTR(one.Barcode,10, 1) WHERE 1=1 $barcodescancon ");

		$query = $this->db->query("select SUBSTR(one.Barcode, 9, 1)  AS color_code, SUBSTR(one.Barcode,10, 1)  AS size_no,one.*, two.reg_no, bcm.color_id, bde.bags_description from (select d.*, r.occu_name from daily_waste_collection d, bmwregistration r where d.occupier_id = r.occupier_id $condition $covidCondition and substr(d.barcode,10,1)!='Q' )as one left join(select * from vehicle_data_entity order by vehicle_id)as two on(one.VehicleID = two.vehicle_id) LEFT JOIN ( SELECT color_code, GROUP_CONCAT(color_id) AS color_id FROM bag_color_master GROUP BY color_code ) AS bcm ON SUBSTR(one.Barcode, 9, 1) = bcm.color_code LEFT JOIN bag_data_entity bde ON FIND_IN_SET(bde.color_id, bcm.color_id) AND bde.size_no = SUBSTR(one.Barcode,10, 1) WHERE 1=1 $barcodescancon ");

		return $query->result();
	}


	function get_batch_code_count($batch_code)
	{
		$query = $this->db->query(" select count(*)as rcount from batch_process_master where BatchNo like '%$batch_code%' ");
		return $query->row('rcount');
	}

	function get_batch_id($batch_id)
	{
		$query = $this->db->query(" select count(*)as rcount from batch_process_master where BatchID like '%$batch_id%' ");
		return $query->row('rcount');
	}

	function waste_collection_outward_master()
	{
		$outward_type = $this->input->post('waste_types');
		$insert_id = $this->input->post('pri_key');
		$customerid = $this->input->post('customer_id');
		$barcode = $this->input->post('barcode');
		$weight = $this->input->post('weight');
		$vehicle_id = $this->input->post('vehicle_id');

		$yr = date('y');
		$batch_code = 'BPM' . '/' . $yr;
		$batch_count = $this->get_batch_code_count($batch_code);
		$next_batch_no = $batch_count + 1;
		$digit = sprintf("%1$04d", $next_batch_no);
		$b_code = $batch_code . '/' . $digit;

		$no = '0000';
		$batch_code = 'BPM';
		$batch_count = $this->get_batch_id($batch_code);
		$next_batch_no = $batch_count + 1;
		$digit = sprintf("%1$04d", $next_batch_no);
		$b_id = $batch_code . '-' . $digit;

		$b_date = date("Y-m-d", strtotime($this->input->post('today_date')));
		$start_time = date("Y-m-d H:i:s", strtotime($this->input->post('start_time')));
		$end_time = date("Y-m-d H:i:s", strtotime($this->input->post('end_time')));


		$data = array(
			'BatchID' => $b_id,
			'BatchNo' => $b_code,
			'ProcessType' => $outward_type,
			'BatchDate' => $b_date,
			'StartTime' => $start_time,
			'EndTime' => date("Y-m-d H:i:s"),
			'Status' => '',
			'total_wt' => $this->input->post('running_bag_wt'),
		);
		$this->db->insert('batch_process_master', $data);
		$insert_id = $this->db->insert_id();

		if ($insert_id) {
			for ($i = 0; $i < count($_POST['barcode']); $i++) {
				if (($_POST['barcode'][$i]) != '') {
					$data1 = array(
						'occupier_id' => $_POST['customer_id'][$i],
						'Barcode' => $_POST['barcode'][$i],
						'CollectionDate' => date('Y-m-d'),
						'CollectionTime' => date('H:i:s'),
						'VehicleID' => $vehicle_id,
						'NoOfBags' => '1',
						'Weight' => $_POST['weight'][$i],
						'OutwardType' => $outward_type,
						'BatchID' => $b_code,
					);
					$this->db->insert('waste_collection_outward', $data1);
				}
			}
		}
		if ($insert_id) {
			$user_se_id = $this->session->userdata('session_id');
			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 1, $page_name[1], 'batch_process_master', 'b_id', $insert_id);
			return $insert_id;
		}
	}




	function waste_outward_to_plant()
	{

		$challan_no = $this->input->post('chalan_no');
		$supplier_id = $this->input->post('supplier_id');
		$bag_wt = $this->input->post('bag_wt');
		$vehicle_id = $this->input->post('vehicle_id');
		$outward_date = date("Y-m-d", strtotime($this->input->post('outward_date')));

		$data = array(
			'challan_no' => $challan_no,
			'outward_date' => $outward_date,
			'supplier_id' => $supplier_id,
			'vehicle_id' => $vehicle_id,
			'total_bag_wt' => $bag_wt,
		);
		$this->db->insert('waste_outward_to_plant_master', $data);
		$insert_id = $this->db->insert_id();

		if ($insert_id) {
			for ($i = 0; $i < count($_POST['barcode']); $i++) {
				if (($_POST['barcode'][$i]) != '') {
					$data1 = array(
						'id' => $insert_id,
						'Barcode' => $_POST['barcode'][$i],
						'occupier_id' => $_POST['customer_id'][$i],
						'bag_wt' => $_POST['weight'][$i],
					);
					$this->db->insert('waste_outward_to_plant_tx', $data1);
				}
			}
		}

		if ($insert_id) {
			$user_se_id = $this->session->userdata('session_id');
			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 1, $page_name[1], 'waste_outward_to_plant_master', 'id', $insert_id);
			return $insert_id;
		}
	}

	function get_outward_plant($from, $to)
	{
		$from_date = date('Y-m-d', strtotime($from));
		$to_date = date('Y-m-d', strtotime($to));

		//     $query=$this->db->query("select wm.id, wm.outward_date, s.supp_name, wm.total_bag_wt from waste_outward_to_plant_master wm, supplier_data_entity s, waste_outward_to_plant_tx wt where wm.id = wt.id and wm.supplier_id = s.supp_id group by id");

		$query = $this->db->query("select wm.id, wm.outward_date, s.supp_name, wm.total_bag_wt from waste_outward_to_plant_master wm, supplier_data_entity s, waste_outward_to_plant_tx wt where wm.id = wt.id and wm.supplier_id = s.supp_id and wm.outward_date between '$from_date' and '$to_date' group by id;");
		return $query->result();
	}

	function get_outward_plant_id()
	{
		$id = $this->uri->segment('3');
		$query = $this->db->query("select * from waste_outward_to_plant_master where id = '$id'");
		return $query->result();
	}

	function get_outward_plant_tx_id()
	{
		$id = $this->uri->segment('3');
		$query = $this->db->query("select wm.id, wm.outward_date, r.occu_name, wt.* from waste_outward_to_plant_master wm, bmwregistration r, waste_outward_to_plant_tx wt where wm.id = wt.id and wt.occupier_id = r.occupier_id and wm.id = '$id'");
		return $query->result();
	}

	function update_waste_outward_to_plant()
	{

		$id = $this->input->post('id');
		$challan_no = $this->input->post('chalan_no');
		$supplier_id = $this->input->post('supplier_id');
		$bag_wt = $this->input->post('bag_wt');
		$vehicle_id = $this->input->post('vehicle_id');
		$outward_date = date("Y-m-d", strtotime($this->input->post('outward_date')));
		$data = array(
			'challan_no' => $challan_no,
			'outward_date' => $outward_date,
			'supplier_id' => $supplier_id,
			'vehicle_id' => $vehicle_id,
			'total_bag_wt' => $bag_wt,
		);
		$this->db->where('id', $id);
		$this->db->update('waste_outward_to_plant_master', $data);
		if ($id) {
			for ($i = 0; $i < count($_POST['barcode']); $i++) {
				if (($_POST['barcode'][$i]) != '') {
					$data1 = array(
						'id' => $id,
						'Barcode' => $_POST['barcode'][$i],
						'occupier_id' => $_POST['customer_id'][$i],
						'bag_wt' => $_POST['weight'][$i],
					);
					$this->db->insert('waste_outward_to_plant_tx', $data1);
				}
			}
		}
		return true;
	}


	function update_waste_out_master()
	{
		$insert_id = $this->input->post('pri_key');
		$end_time = date("Y-m-d H:i:s", strtotime($this->input->post('end_time')));
		$query = $this->db->query("update batch_process_master set EndTime = '$end_time' where BatchID = '$insert_id' ");
		return true;
	}


	function temp_insert_data()
	{
		$barcode = $this->input->post('barcode');
		$batch_id = $this->input->post('batch_id');
		//$weight=$this->input->post('weight');
		$occu_name = $this->input->post('occu_name');
		//$bag_cnt=$this->input->post('bag_cnt');
		//$bag_weight=$this->input->post('bag_weight');
		$session = $this->input->post('session_value');
		//$waste_type=$this->input->post('waste_types');
		$collectiondate = date('Y-m-d');

		$data = array(
			'barcode' => $barcode,
			'weight' => '',
			'occu_name' => $occu_name,
			'total_bag_cnt' => '',
			'total_bag_weight' => '',
			'waste_type' => '',
			'batch_id' => $batch_id,
			'session' => $session,
			'cdate' => $collectiondate
		);
		$this->db->insert('temp_waste_outward', $data);
	}


	function delete_temp_insert_data($session)
	{
		$this->db->query("DELETE from temp_waste_outward where session='$session' ;");
	}


	function get_max_batch()
	{
		$query = $this->db->query("select count(BatchID)+1 as batch_id from waste_collection_outward");
		return $query->result();
	}

	function edit_daily_waste_collection_by_id()
	{
		$id = $this->uri->segment('3');
		$query = $this->db->query("select d.CollectionID, d.Barcode, d.Weight, b.occu_name, CollectionDate, CollectionTime from daily_waste_collection d,bmwregistration b where
			d.occupier_id=b.occupier_id and d.CollectionID = '$id' ");
		return $query->result();
	}

	function update_waste_collection()
	{
		$id = $this->input->post('coll_id');
		$wt = $this->input->post('new_bag_wt');
		$collection_date = $this->input->post('from');
		$today_date1 = date("Y-m-d", strtotime($collection_date));
		$ctime = date('H:i:s', strtotime($this->input->post('ctime')));

		$data = array(
			'Weight' => $wt,
			'CollectionDate' => $today_date1,
			'CollectionTime' => $ctime,
		);
		$this->db->where('CollectionID', $id);
		$this->db->update('daily_waste_collection', $data);
		return $id;
	}


	function get_daily_waste_process()
	{
		$from_date = $this->input->post('from');
		$machin = $this->input->post('machine_no');


		$query = $this->db->query("select * from daily_waste_collection,bmwregistration where daily_waste_collection.occupier_id=bmwregistration.occupier_id
			and CollectionDate= '$from_date' and MachineNo= $machin order by occu_name asc; ");
		return $query->result();
	}


	//waste inward_outward
	function get_inward_outward_records_collection()
	{
		date_default_timezone_set('Asia/Kolkata');

		$outward_process = $this->input->post('outward_process');
		$from_date = date('Y-m-d', strtotime($this->input->post('from')));
		$to_date = date('Y-m-d', strtotime($this->input->post('to')));

		if ($outward_process == '0') {
			$processquery = " and InwardType='Y' ";
			$outprocessquery = " and OutwardType = 'I' ";
		} elseif ($outward_process == '1') {
			$processquery = " and (InwardType='R' or InwardType='B')  ";
			$outprocessquery = " and OutwardType = 'A' ";
		} elseif ($outward_process == '2') {
			$processquery = " and InwardType='W' ";
			$outprocessquery = " and OutwardType = 'D' ";
		} else {
			$processquery = "";
			$outprocessquery = "";
		}

		if ($direct == '0')
			$directquery = " and v.direct_billing='N' ";
		elseif ($direct == '1')
			$directquery = " and v.direct_billing='Y' ";
		else
			$directquery = "";

		$query = $this->db->query("select zero.datevalue,cdate,ddate, one.cweight, two.dweight from (select datevalue from date_master where datevalue
				 between '$from_date' and '$to_date') as zero LEFT JOIN (SELECT d.CollectionDate as cdate,sum(d.Weight) as cweight FROM daily_waste_collection d,
				 division_data_entity v,bmwregistration r where v.div_id = r.occu_division and d.occupier_id = r.occupier_id $processquery and
				 d.CollectionDate between '$from_date' AND '$to_date' group by d.CollectionDate) as one on(zero.datevalue=one.cdate)
				 LEFT JOIN(SELECT w.CollectionDate as ddate,sum(w.Weight) as dweight FROM waste_collection_outward w,division_data_entity v,bmwregistration r
				 where v.div_id = r.occu_division and w.occupier_id = r.occupier_id $outprocessquery and w.CollectionDate >= '$from_date'
				 AND w.CollectionDate <= '$to_date' group by w.CollectionDate) as two on (zero.datevalue=two.ddate);");

		return $query->result();
	}


	function get_records_timewise_waste()
	{
		date_default_timezone_set('Asia/Kolkata');

		$diff_from = $this->input->post('diff_from');

		$time_diff = "";
		$time_sec = $diff_from * 3600;
		if ($diff_from != "") {
			$time_diff = "and TIME_TO_SEC(timediff(b.CollectionTime,CONCAT(CONCAT(d.CollectionDate,' '),d.CollectionTime))) < " . $time_sec;
		}
		$from_date = date('Y-m-d', strtotime($this->input->post('from')));
		$to_date = date('Y-m-d', strtotime($this->input->post('to')));

		$query = $this->db->query("SELECT b.Barcode,b.Weight as dweight,date(b.CollectionDate) as ddate,time(b.CollectionTime) as dtime,d.CollectionDate as
			cdate, d.CollectionTime as ctime, timediff(b.CollectionTime,CONCAT(CONCAT(d.CollectionDate,' '),d.CollectionTime)) as difference FROM
			daily_waste_collection d, waste_collection_outward b where b.CollectionDate between '$from_date'  AND '$to_date' " . $time_diff . " and
			b.barcode=d.barcode order by b.CollectionDate, b.collectiontime,d.CollectionDate");

		return $query->result();
	}


	function get_records_timewise_waste_48_hours()
	{

		$diff_from = $this->input->post('diff_from');
		$billing_schema_id = $this->input->post('occu_schema_id');
		$direct = $this->input->post('direct');
		$time_diff = "";
		$time_sec = 48 * 3600;
		$time_diff = "and TIME_TO_SEC(timediff(b.CollectionTime,d.CollectionTime)) >  " . $time_sec;

		$from_date = date('Y-m-d', strtotime($this->input->post('from')));
		$to_date = date('Y-m-d', strtotime($this->input->post('to')));
		$occu_ward = $this->input->post('occu_ward');
		$zone = $this->input->post('zone');
		$mpcb_zone = $this->input->post('mpcb_zone');
		$occu_area = $this->input->post('city');
		$occu_location_id = $this->input->post('occu_location_id');
		$divi = $this->input->post('division');
		$category = $this->input->post('category');
		$vehicle_frequency = $this->input->post('vehicle_frequency');
		$undertaking = $this->input->post('undertaking');
		$occu_route_id = implode(',', $this->input->post('occu_route_id'));

		$wardcondition = "";
		$zonecondition = "";
		$mpcbzonecondition = "";
		$citycondition = "";
		$loccondition = "";
		$divicondition = "";
		$categorycondition = "";
		$vehiclefrequencycondition = "";
		$undertakingcondition = "";
		$occurouteidcondition = "";

		if ($category != "")
			$categorycondition = "and r.occu_category='$category'";
		else
			$categorycondition = "";
		if ($occu_area != "")
			$citycondition = "and r.occu_area='$occu_area'";
		else
			$citycondition = "";
		if ($zone != "")
			$zonecondition = "and r.zone='$zone'";
		else
			$zonecondition = "";
		if ($mpcb_zone != "")
			$mpcbzonecondition = "and r.mpcb_zone='$mpcb_zone'";
		else
			$mpcbzonecondition = "";
		if ($occu_ward != "")
			$wardcondition = "and d.occu_ward = '$occu_ward'";
		else
			$wardcondition = "";
		if ($occu_location_id != "")
			$loccondition = "and occu_location_id='$occu_location_id'";
		else
			$loccondition = "";
		if ($vehicle_frequency != "")
			$vehiclefrequencycondition = "and r.vehicle_frequency='$vehicle_frequency'";
		else
			$vehiclefrequencycondition = "";

		if ($undertaking != "")
			$undertakingcondition = "and ed.undertaking='$undertaking'";
		else
			$undertakingcondition = "";

		if ($occu_route_id != "")
			$occurouteidcondition = "and r.occu_route_id in($occu_route_id)";
		else
			$occurouteidcondition = "";
		if ($divi != "")
			$divicondition = "and r.occu_division = $divi";
		else
			$divicondition = "";
		$query = $this->db->query("select zero.CollectionID, zero.Barcode, zero.Weight, zero.CollectionDate as d_date, zero.CollectionTime as d_time,
                one.Barcode, one.CollectionDate as w_date, one.CollectionTime as w_time, two.diff from (select d.CollectionID, d.Barcode, d.Weight,
                d.CollectionDate, d.CollectionTime from daily_waste_collection d, bmwregistration r, division_data_entity q,occupier_extra_details ed where d.occupier_id = r.occupier_id
                and r.occu_division = q.div_id and r.occupier_id=ed.occupier_id and d.CollectionDate between '$from_date' AND '$to_date' $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $vehiclefrequencycondition
				$occurouteidcondition $undertakingcondition) as zero left join
                ( select CollectionID, Barcode, Weight, CollectionDate, CollectionTime from waste_collection_outward) as one on (zero.Barcode = one.Barcode) left join
                (select d.Barcode, datediff(w.CollectionDate, d.CollectionDate) as diff from daily_waste_collection d, waste_collection_outward w where
                d.Barcode = w.Barcode having diff >= 2) as two on (zero.Barcode = two.Barcode) group by zero.CollectionID order by zero.CollectionDate");
		return $query->result();
	}

	function get_records_outward_timewise()
	{
		$from_date = date('Y-m-d', strtotime($this->input->post('from')));
		$to_date = date('Y-m-d', strtotime($this->input->post('to')));

		$query = $this->db->query("SELECT Barcode as dbarcode, waste_collection_outward.CollectionDate as
							ddate,waste_collection_outward.Weight as dweight,CollectionTime as dtime
							FROM waste_collection_outward Where
							waste_collection_outward.CollectionDate >= '$from_date'
							AND waste_collection_outward.CollectionDate <= '$to_date'");
		return $query->result();
	}

	function get_inward_outward_records_waste()
	{

		$outward_process = $this->input->post('outward_process');
		$direct = $this->input->post('direct');
		$from_date = date('Y-m-d', strtotime($this->input->post('from')));
		$to_date = date('Y-m-d', strtotime($this->input->post('to')));

		if ($outward_process == 0)
			$outward = "and waste_collection_outward.OutwardType like '%I%'";
		else if ($outward_process == 1)
			$outward = "and waste_collection_outward.OutwardType like '%A%'";
		else if ($outward_process == 2)
			$outward = "and waste_collection_outward.OutwardType like '%D%'";
		else
			$outward = "";


		if ($direct == 0) {
			$query = $this->db->query("SELECT   waste_collection_outward.CollectionDate as ddate,sum(waste_collection_outward.Weight) as dweight
				FROM waste_collection_outward,division_data_entity,bmwregistration
				WHERE division_data_entity.div_id = bmwregistration.occu_division
				and waste_collection_outward.occupier_id = bmwregistration.occupier_id
				and division_data_entity.direct_billing='N'
				and waste_collection_outward.CollectionDate >= '$from_date'
				AND waste_collection_outward.CollectionDate <= '$to_date'
				" . $outward . " group by waste_collection_outward.CollectionDate");
			return $query->result();
		}
		if ($direct == 1) {
			$query = $this->db->query("SELECT waste_collection_outward.CollectionDate as ddate,sum(waste_collection_outward.Weight) as dweight
				FROM waste_collection_outward,division_data_entity,bmwregistration
				WHERE division_data_entity.div_id = bmwregistration.occu_division
				and waste_collection_outward.occupier_id = bmwregistration.occupier_id
				and division_data_entity.direct_billing='Y'
				and waste_collection_outward.CollectionDate >= '$from_date'
				AND waste_collection_outward.CollectionDate <= '$to_date'
				" . $outward . " group by waste_collection_outward.CollectionDate");
			return $query->result();
		}
		if ($direct == 2) {
			$query = $this->db->query("SELECT waste_collection_outward.CollectionDate as ddate,sum(waste_collection_outward.Weight) as dweight
				FROM waste_collection_outward
				Where
				waste_collection_outward.CollectionDate >= '$from_date'
				AND waste_collection_outward.CollectionDate <= '$to_date'
				" . $outward . " group by waste_collection_outward.CollectionDate");
			return $query->result();
		}
	}

	function get_batwise_process_details_processwise()
	{
		$from_date = date('Y-m-d', strtotime($this->input->post('from')));
		$query = $this->db->query("select  w.OutwardType as outtype, b.batchno as batchno, w.BatchID as batchid, time(w.CollectionTime)as stime,
		     w.Barcode as barcode, w.CollectionDate as cdate, w.weight as weight from waste_collection_outward w, batch_process_master b where w.CollectionDate='$from_date' and w.batchid=b.BatchNo order by outtype;");
		return $query->result();
	}

	/* --------------- -------------------------- -------------------------- -----------------------------*/


	function get_batchwise_opening()
	{
		date_default_timezone_set('Asia/Kolkata');
		$from_date = date('Y-m-d', strtotime($this->input->post('from')));

		$query = $this->db->query("select one.bcode, (three.daily_count-four.out_count) as op_bal_count, (three.daily_weight-four.out_weight) as op_bal_weight,one.col_count, one.col_weight, coalesce(two.out_count,0) as out_count, coalesce(two.out_weight,0) as out_weight
			from (select round(sum(weight),3) as col_weight,count(*) as col_count,
			InwardType as bcode
			from daily_waste_collection
			where CollectionDate = IF(dayofweek(date_sub('$from_date', INTERVAL 1 day))=1,date_sub('$from_date',INTERVAL 2 day),date_sub('$from_date', INTERVAL 1 day)) group by InwardType) as one
			LEFT JOIN (select round(sum(weight),3) as out_weight ,count(*) as out_count,
			OutwardType as bcode
			from waste_collection_outward where CollectionDate = '$from_date' group by
			OutwardType) as two on (one.bcode=two.bcode)
			INNER JOIN (select count(*) as daily_count, round(sum(weight),3) as daily_weight,
			InwardType as bcode
			from daily_waste_collection
			where CollectionDate between '2009-11-19' and date_sub('$from_date', INTERVAL 1 day) group by InwardType) as three on (three.bcode=one.bcode)
			LEFT JOIN (select count(*) as out_count, round(sum(weight),3) as out_weight,
			OutwardType as bcode from waste_collection_outward
			where CollectionDate between '2009-11-19' and date_sub('$from_date', INTERVAL 1 day)
			group by OutwardType) as four on (three.bcode=four.bcode) where one.bcode='R' OR one.bcode='Y' OR one.bcode='W';");

		return $query->result();
	}

	function get_batwise_process_details_opening()
	{
		date_default_timezone_set('Asia/Kolkata');

		$from_date = date('Y-m-d', strtotime($this->input->post('from')));

		$query = $this->db->query("select sum(weight) as sweight, InwardType, count(*) as cnt from daily_waste_collection where CollectionDate > '$from_date' group by InwardType;
			");
		return $query->result();
	}



	//waste outward Register
	function get_outward_records()
	{

		$outward_process = $this->input->post('outward_process');
		$data['occu_division'] = $this->input->post('occu_division');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$from_date = date('Y-m-d', strtotime($this->input->post('from')));


		$query = $this->db->query("SELECT * FROM barcodedtls ,bag_data_entity
			Where barcodedtls.bag_id =bag_data_entity.bag_id");

		return $query->result();
	}

	function get_excess_weight_records_occupier_wise($occupier_id)
	{
		date_default_timezone_set('Asia/Kolkata');
		$from = date('Y-m-d', strtotime($this->input->post('from')));
		$to = date('Y-m-d', strtotime($this->input->post('to')));
		$occu_schema_id = $this->input->post('occu_schema_id');
		$cust_code = $this->input->post('cust_code');
		$direct = $this->input->post('direct');
		$vehicle_id = $this->input->post('vehicle_id');
		$machine_no = $this->input->post('machine_no');

		$covid_status = $this->input->post('covid');
		$occu_ward = $this->input->post('occu_ward');
		$zone = $this->input->post('zone');
		$mpcb_zone = $this->input->post('mpcb_zone');
		$occu_area = $this->input->post('city');
		$occu_location_id = $this->input->post('occu_location_id');
		$divi = $this->input->post('division');
		$category = $this->input->post('category');
		$vehicle_frequency = $this->input->post('vehicle_frequency');
		$undertaking = $this->input->post('undertaking');
		//$occu_route_id = implode(',', $this->input->post('occu_route_id'));
				$occu_route_id = $this->input->post('occu_route_id');

		$from_date = $from;
		$to_date = $to;

		$vehiclecondition = "";
		$machinecondition = "";
		$occupiercondition = "";
		$covidCondition = "";
		$wardcondition = "";
		$zonecondition = "";
		$mpcbzonecondition = "";
		$citycondition = "";
		$loccondition = "";
		$divicondition = "";
		$categorycondition = "";
		$vehiclefrequencycondition = "";
		$undertakingcondition = "";
		$occurouteidcondition = "";

		if ($divi != "")
			$divicondition = "and r.occu_division = $divi";
		elseif (($direct == 2) && ($divi == ""))
			$divicondition = "and dv.direct_billing='N'";
		elseif (($direct == 1) && ($divi == ""))
			$divicondition = "and dv.direct_billing='Y'";
		else
			$divicondition = "";

		if ($category != "")
			$categorycondition = "and r.occu_category='$category'";
		else
			$categorycondition = "";
		if ($occu_area != "")
			$citycondition = "and r.occu_area='$occu_area'";
		else
			$citycondition = "";
		if ($zone != "")
			$zonecondition = "and r.zone='$zone'";
		else
			$zonecondition = "";
		if ($mpcb_zone != "")
			$mpcbzonecondition = "and r.mpcb_zone='$mpcb_zone'";
		else
			$mpcbzonecondition = "";
		if ($occu_ward != "")
			$wardcondition = "and dv.occu_ward = '$occu_ward'";
		else
			$wardcondition = "";
		if ($occu_location_id != "")
			$loccondition = "and occu_location_id='$occu_location_id'";
		else
			$loccondition = "";
		if ($vehicle_frequency != "")
			$vehiclefrequencycondition = "and r.vehicle_frequency='$vehicle_frequency'";
		else
			$vehiclefrequencycondition = "";

		if ($undertaking != "")
			$undertakingcondition = "and ed.undertaking='$undertaking'";
		else
			$undertakingcondition = "";

		if ($occu_route_id != "")
			$occurouteidcondition = "and r.occu_route_id in($occu_route_id)";
		else
			$occurouteidcondition = "";
		if ($occupier_id != "")
			$occupiercondition = "and r.occupier_id='$occupier_id'";
		else
			$occupiercondition = "";

		if ($occupier_id != "")
			$occupiercon = "and occupier_id='$occupier_id'";
		else
			$occupiercon = "";

		if ($vehicle_id != "") {
			$vehiclecondition = "and v.vehicle_id ='$vehicle_id'";
			$groupby = ",VehicleID";
		} else {
			$groupby = "";
		}

		if ($covid_status == 'ALL')
			$covidCondition = "";

		if ($covid_status == 'OC')
			$covidCondition = "and CreatedByID= 9 ";

		if ($covid_status == 'EC')
			$covidCondition = "and (CreatedByID=0 OR CreatedByID is null)";


		// $query = $this->db->query("select category_name,name,cust_code,d.occupier_id,occu_name,d.VehicleID ,CollectionDate as datevalue, v.reg_no, SUM(IF(InwardType ='Y',weight,0))	AS yweight, sum(If(InwardType='Y',1,0)) as ycount , SUM(IF(InwardType ='R',weight,0)) AS rweight, sum(If(InwardType='R',1,0)) as rcount, SUM(IF(InwardType ='W' ,weight,0)) AS wweight, sum(If(InwardType='W',1,0)) as wcount ,  SUM(IF(InwardType ='B',weight,0)) AS bweight, sum(If(InwardType='B',1,0)) as bcount from daily_waste_collection d, bmwregistration r,division_data_entity dv, category_data_entity c, vehicle_data_entity v,occupier_extra_details ed where r.occupier_id=d.occupier_id and r.occu_division=dv.div_id and r.occu_category=c.cat_id and d.VehicleID = v.vehicle_id and r.occupier_id=ed.occupier_id $divicondition $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $categorycondition $vehiclefrequencycondition
		// $occurouteidcondition $undertakingcondition	$occupiercondition $vehiclecondition and CollectionDate between '$from_date' and '$to_date' $covidCondition group by CollectionDate,occupier_id $groupby order by CollectionDate asc,occu_name asc");
		$query = $this->db->query("select one.*, two.* from(select category_name,name,cust_code,d.occupier_id,occu_name,d.VehicleID ,CollectionDate as datevalue, v.reg_no, SUM(IF(InwardType ='Y',weight,0))AS yweight, sum(If(InwardType='Y',1,0)) as ycount , SUM(IF(InwardType ='R',weight,0)) AS rweight, sum(If(InwardType='R',1,0)) as rcount, SUM(IF(InwardType ='W' ,weight,0)) AS wweight, sum(If(InwardType='W',1,0)) as wcount ,  SUM(IF(InwardType ='B',weight,0)) AS bweight, sum(If(InwardType='B',1,0)) as bcount from daily_waste_collection d, bmwregistration r,division_data_entity dv, category_data_entity c, vehicle_data_entity v,occupier_extra_details ed where r.occupier_id=d.occupier_id and r.occu_division=dv.div_id and r.occu_category=c.cat_id and d.VehicleID = v.vehicle_id and r.occupier_id=ed.occupier_id $divicondition $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $categorycondition $vehiclefrequencycondition $occurouteidcondition $undertakingcondition	$occupiercondition $vehiclecondition and CollectionDate between '$from_date' and '$to_date' $covidCondition group by CollectionDate,occupier_id $groupby order by CollectionDate asc,occu_name asc)as one left join(select CollectionDate as datevalue1,occupier_id as occuid,SUM(IF(InwardType ='Y',inward_weight,0)) AS r_yweight, sum(If(InwardType='Y',1,0)) as r_ycount , SUM(IF(InwardType ='R',inward_weight,0)) AS r_rweight, sum(If(InwardType='R',1,0)) as r_rcount, SUM(IF(InwardType ='W' ,inward_weight,0)) AS r_wweight, sum(If(InwardType='W',1,0)) as r_wcount , SUM(IF(InwardType ='B',inward_weight,0)) AS r_bweight, sum(If(InwardType='B',1,0)) as r_bcount from daily_waste_collection where inward_flag=1 $occupiercon and CollectionDate between '$from_date' and '$to_date' group by CollectionDate,occupier_id order by CollectionDate)as two on one.occupier_id=two.occuid and one.datevalue = two.datevalue1");
		return $query->result();
	}

	function get_excess_weight_records()
	{
		date_default_timezone_set('Asia/Kolkata');

		//	$month_id = $this->input->post('month_id');
		//	$month_id=date('Y-m',strtotime($this->input->post('month_id'))); echo "<br>";

		$occupier_id = $this->input->post('occupier_id');
		$occu_schema_id = $this->input->post('occu_schema_id');
		$direct = $this->input->post('direct');

		$occu_ward = $this->input->post('occu_ward');
		$zone = $this->input->post('zone');
		$mpcb_zone = $this->input->post('mpcb_zone');
		$occu_area = $this->input->post('city');
		$occu_location_id = $this->input->post('occu_location_id');
		$divi = $this->input->post('division');
		$category = $this->input->post('category');
		$vehicle_frequency = $this->input->post('vehicle_frequency');
		$undertaking = $this->input->post('undertaking');
		$occu_route_id = implode(',', $this->input->post('occu_route_id'));

		$wardcondition = "";
		$zonecondition = "";
		$mpcbzonecondition = "";
		$citycondition = "";
		$loccondition = "";
		$divicondition = "";
		$categorycondition = "";
		$vehiclefrequencycondition = "";
		$undertakingcondition = "";
		$occurouteidcondition = "";

		if ($divi != "")
			$divicondition = "and r.occu_division = $divi";
		elseif (($direct == 2) && ($divi == ""))
			$divicondition = "and e.direct_billing='N'";
		elseif (($direct == 1) && ($divi == ""))
			$divicondition = "and e.direct_billing='Y'";
		else
			$divicondition = "";
		if ($category != "")
			$categorycondition = "and r.occu_category='$category'";
		else
			$categorycondition = "";
		if ($occu_area != "")
			$citycondition = "and r.occu_area='$occu_area'";
		else
			$citycondition = "";
		if ($zone != "")
			$zonecondition = "and r.zone='$zone'";
		else
			$zonecondition = "";
		if ($mpcb_zone != "")
			$mpcbzonecondition = "and r.mpcb_zone='$mpcb_zone'";
		else
			$mpcbzonecondition = "";
		if ($occu_ward != "")
			$wardcondition = "and e.occu_ward = '$occu_ward'";
		else
			$wardcondition = "";
		if ($occu_location_id != "")
			$loccondition = "and occu_location_id='$occu_location_id'";
		else
			$loccondition = "";
		if ($vehicle_frequency != "")
			$vehiclefrequencycondition = "and r.vehicle_frequency='$vehicle_frequency'";
		else
			$vehiclefrequencycondition = "";

		if ($undertaking != "")
			$undertakingcondition = "and ed.undertaking='$undertaking'";
		else
			$undertakingcondition = "";

		if ($occu_route_id != "")
			$occurouteidcondition = "and r.occu_route_id in($occu_route_id)";
		else
			$occurouteidcondition = "";

		$covid_status = $this->input->post('covid');
		if ($covid_status == 'ALL')
			$covidCondition = "";

		if ($covid_status == 'OC')
			$covidCondition = "and CreatedByID= 9 ";

		if ($covid_status == 'EC')
			$covidCondition = "and (CreatedByID=0 OR CreatedByID is null)";

		$this->load->model('admin/month_model');
		$arr = explode("-", $this->input->post('month_id'), 2);
		$year = $arr[1];
		$month = $arr[0];

		$from_date = date('Y-m-d', strtotime('01-' . $month . '-' . $year));
		function days_in_month($month, $year)
		{
			// calculate number of days in a month
			return $month == 2 ? ($year % 4 ? 28 : ($year % 100 ? 29 : ($year % 400 ? 28 : 29))) : (($month - 1) % 7 % 2 ? 30 : 31);
		}
		$no_of_days = days_in_month($month, $year);
		//and (r.is_closed != 'YES' OR r.occu_closure_date > '$from_date')

		$to_date = date('Y-m-d', strtotime($no_of_days . '-' . $month . '-' . $year));

		$query = $this->db->query("select seven.billing_bedwise,one.occu_category,$no_of_days as noofdays,one.occupier_id, one.cust_code, one.name,
			IF(coalesce(five.beds,0)=0,coalesce(one.beds_count,0),coalesce(five.beds,0)) as beds_count,seven.excess_wt_freq, one.category_name,
			one.occu_registration, one.occu_closure_date, one.is_closed,one.charge_beds,
			IF(seven.assure_wt=0,seven.per_day,seven.assure_wt) as assure_wt,
			one.occu_name, coalesce(two.ycount,0) as ycount,
			coalesce(two.yweight,0) as yweight,
			coalesce(three.rcount,0) as rcount,
			coalesce(three.rweight,0) as rweight,
			coalesce(six.bcount,0) as bcount,
			coalesce(six.bweight,0) as bweight,
			coalesce(four.wweight,0) as wweight,
			coalesce(four.wcount,0) as wcount,
			coalesce(two.yweight,0)+coalesce(three.rweight,0)+coalesce(four.wweight,0)+coalesce(six.bweight,0) as total
			from (select occu_schema_id,d.datevalue,c.category_name, e.name,r.occu_registration,r.occu_closure_date, r.is_closed,
			r.cust_code, r.occu_name, r.occupier_id,r.beds_count,r.charge_beds,occu_category
			from date_master d, bmwregistration r, category_data_entity c,
			division_data_entity e,occupier_extra_details ed where datevalue between '$from_date' and '$to_date'
			and r.occu_division=e.div_id and r.occu_category=c.cat_id and r.occupier_id=ed.occupier_id
			$loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $vehiclefrequencycondition
$occurouteidcondition $undertakingcondition
			group by cust_code,occupier_id) as one
			LEFT JOIN (select occupier_id,CollectionDate, sum(weight) as yweight, count(*) as ycount from daily_waste_collection where CollectionDate between '$from_date' and '$to_date' and InwardType='Y' $covidCondition group by occupier_id) as two on (two.occupier_id=one.occupier_id)
			LEFT JOIN (select occupier_id,CollectionDate, sum(weight) as rweight, count(*) as rcount from daily_waste_collection where CollectionDate between '$from_date' and '$to_date' and InwardType='R' $covidCondition group by occupier_id) as three on (three.occupier_id=one.occupier_id)
			LEFT JOIN (select occupier_id,CollectionDate, sum(weight) as bweight, count(*) as bcount from daily_waste_collection where CollectionDate between '$from_date' and '$to_date' and InwardType='B' $covidCondition group by occupier_id) as six on (six.occupier_id=one.occupier_id)
			LEFT JOIN (select occupier_id,CollectionDate, sum(weight) as wweight, count(*) as wcount from daily_waste_collection where CollectionDate between '$from_date' and '$to_date' and    InwardType='W' $covidCondition group by occupier_id) as four on (four.occupier_id=one.occupier_id)
            LEFT JOIN (select b1.updated_date,b1.billing_schema_id,schema_name,bed_rate,excess_rate,excess_wt_freq,billing_bedwise,assure_wt,per_day from (select excess_wt_freq,updated_date,billing_schema_id,schema_name,monthly_charges,transport,bed_rate,excess_rate,billing_bedwise,assure_wt,per_day,assured_rate_type,tax_applicable,discount_applicable,interest_chargable from billing_schema where updated_date<='$to_date') as b1 JOIN (select max(updated_date) as last_date, billing_schema_id from billing_schema where updated_date<='$to_date' group by billing_schema_id ) as b2 on ( b1.updated_date=b2.last_date and b1.billing_schema_id=b2.billing_schema_id)) as seven on (one.occu_schema_id=seven.billing_schema_id)
            LEFT JOIN (select b1.occu_id,beds from (select occu_id,beds,date from occupier_bed_data_entity where date<='$to_date') as b1 JOIN (select max(date) as last_date, occu_id from  occupier_bed_data_entity where date<='$to_date' group by occu_id ) as b2 on ( b1.date=b2.last_date and b1.occu_id=b2.occu_id)) as five on (one.occupier_id=five.occu_id)
			where coalesce(two.yweight,0)+coalesce(three.rweight,0)+coalesce(four.wweight,0)+coalesce(six.bweight,0)>0 order by one.name, one.category_name,one.cust_code");

		return $query->result();
	}

	//waste proceesing details
	function get_waste_procees_records_opening()
	{
		date_default_timezone_set('Asia/Kolkata');
		$from_date = date('Y-m-d', strtotime($this->input->post('from')));
		$to_date = date('Y-m-d', strtotime($this->input->post('to')));

		$query = $this->db->query("select one.bcode, one.prev_count, one.prev_weight,
			 two.count, two.weight,(one.prev_count-two.count) as countdiff,
			 (one.prev_weight-two.weight) as weightdiff
			 from (select round(sum(weight),3) as prev_weight,count(*) as prev_count,
			  SUBSTR(Barcode,9,1) as bcode
			  from daily_waste_collection
			  where CollectionDate between '$from_date'
			  and date_sub('$from_date', INTERVAL 1 day) group by SUBSTR(Barcode,9,1)) as one
			  LEFT JOIN (select round(sum(weight),3) as weight ,count(*) as count,
			  SUBSTR(Barcode,9,1) as bcode
			  from waste_collection_outward
			  where CollectionDate between '$to_date'
			  and date_sub('$from_date', INTERVAL 1 day) group by SUBSTR(Barcode,9,1)) as two on (one.bcode=two.bcode)
			  where one.bcode='R' OR one.bcode='Y' OR one.bcode='W';
			");

		return $query->result();
	}

	function get_waste_procees_records()
	{
		date_default_timezone_set('Asia/Kolkata');
		$from_date = date('Y-m-d', strtotime($this->input->post('from')));
		$to_date = date('Y-m-d', strtotime($this->input->post('to')));

		$query = $this->db->query("select three.bcode,three.CollectionDate,three.count as collected_qty,
			three.weight as collected_wt, four.count as out_qty, four.weight as out_wt
			from (select CollectionDate,round(sum(weight),3) as weight,count(*) as count, SUBSTR(Barcode,8,1) as bcode
			from daily_waste_collection
			where CollectionDate between '$from_date' and '$to_date'
			group by SUBSTR(Barcode,9,1), CollectionDate) as three
			LEFT JOIN (select round(sum(weight),3) as weight ,count(*) as count,
			SUBSTR(Barcode,9,1) as bcode, CollectionDate
			from waste_collection_outward
			where CollectionDate between '$from_date' and '$to_date'
			group by SUBSTR(Barcode,8,1), CollectionDate) as four on
			(three.bcode=four.bcode and three.CollectionDate=four.CollectionDate)
			where three.bcode='R' OR three.bcode='Y' OR three.bcode='W'
			order by three.CollectionDate, three.bcode ;
			");

		return $query->result();
	}


	//waste defaulter for mpcb

	function get_waste_defaulters_records()
	{
		date_default_timezone_set('Asia/Kolkata');

		$occu_schema_id = $this->input->post('occu_schema_id');
		$direct = $this->input->post('direct');
		$waste_category = $this->input->post('waste_category');
		$occu_ward = $this->input->post('occu_ward');
		$zone = $this->input->post('zone');
		$mpcb_zone = $this->input->post('mpcb_zone');
		$occu_area = $this->input->post('city');
		$occu_location_id = $this->input->post('occu_location_id');
		$divi = $this->input->post('division');
		$category = $this->input->post('category');
		$vehicle_frequency = $this->input->post('vehicle_frequency');
		$undertaking = $this->input->post('undertaking');
		$occu_route_id = implode(',', $this->input->post('occu_route_id'));
		$w_color = "";
		$wardcondition = "";
		$zonecondition = "";
		$mpcbzonecondition = "";
		$citycondition = "";
		$loccondition = "";
		$divicondition = "";
		$categorycondition = "";
		$vehiclefrequencycondition = "";
		$undertakingcondition = "";
		$occurouteidcondition = "";
		$from_date = date('Y-m-d', strtotime($this->input->post('from_date')));
		$to_date = date('Y-m-d', strtotime($this->input->post('to_date')));

		if ($category != "")
			$categorycondition = "and r.occu_category='$category'";
		else
			$categorycondition = "";
		if ($occu_area != "")
			$citycondition = "and r.occu_area='$occu_area'";
		else
			$citycondition = "";
		if ($zone != "")
			$zonecondition = "and r.zone='$zone'";
		else
			$zonecondition = "";
		if ($mpcb_zone != "")
			$mpcbzonecondition = "and r.mpcb_zone='$mpcb_zone'";
		else
			$mpcbzonecondition = "";
		if ($occu_ward != "")
			$wardcondition = "and d.occu_ward = '$occu_ward'";
		else
			$wardcondition = "";
		if ($occu_location_id != "")
			$loccondition = "and occu_location_id='$occu_location_id'";
		else
			$loccondition = "";
		if ($vehicle_frequency != "")
			$vehiclefrequencycondition = "and r.vehicle_frequency='$vehicle_frequency'";
		else
			$vehiclefrequencycondition = "";

		if ($undertaking != "")
			$undertakingcondition = "and ed.undertaking='$undertaking'";
		else
			$undertakingcondition = "";

		if ($occu_route_id != "")
			$occurouteidcondition = "and r.occu_route_id in($occu_route_id)";
		else
			$occurouteidcondition = "";
		if ($divi != "")
			$divicondition = "and r.occu_division = $divi";
		else
			$divicondition = "";

		if ($w_color == 'YELLOW') {
			$w_cond = "coalesce(three.ywt,0) as ywt, coalesce(three.ycnt,0) as ycnt";
			$wastecondition = "left join (select sum(NoOfBags) as ycnt, sum(weight) ywt, CollectionDate, occupier_id from daily_waste_collection where Barcode not in (select Barcode from waste_collection_outward) and Barcode like '%Y%' and CollectionDate between '$from_date' and '$to_date' group by occupier_id) as three on (one.occupier_id = three.occupier_id)";
		} else if ($w_color == 'RED') {
			$w_cond = "coalesce(two.rwt,0) as rwt, coalesce(two.rcnt,0) as rcnt";
			$wastecondition = "left join (select sum(NoOfBags) as rcnt, sum(weight) rwt, CollectionDate, occupier_id from daily_waste_collection where Barcode not in (select Barcode from waste_collection_outward) and Barcode like '%R%' and CollectionDate between '$from_date' and '$to_date' group by occupier_id) as two on (one.occupier_id = two.occupier_id)";
		} else if ($w_color == 'WHITE') {
			$w_cond = "coalesce(five.wwt,0) as wwt, coalesce(five.wcnt,0) as wcnt";
			$wastecondition = "left join (select sum(NoOfBags) as wcnt, sum(weight) wwt, CollectionDate, occupier_id from daily_waste_collection where Barcode not in (select Barcode from waste_collection_outward) and Barcode like '%W%' and CollectionDate between '$from_date' and '$to_date' group by occupier_id) as five on (one.occupier_id = five.occupier_id)";
		} else if ($w_color == 'BLUE') {
			$w_cond = "coalesce(four.bwt,0) as bwt, coalesce(four.bcnt,0) as bcnt";
			$wastecondition = "left join (select sum(NoOfBags) as bcnt, sum(weight) bwt, CollectionDate, occupier_id from daily_waste_collection where Barcode not in (select Barcode from waste_collection_outward) and Barcode like '%B%' and CollectionDate between '$from_date' and '$to_date' group by occupier_id) as four on (one.occupier_id = four.occupier_id)";
		} else {
			$w_cond = "coalesce(two.rwt,0) as rwt, coalesce(two.rcnt,0) as rcnt, coalesce(three.ywt,0) as ywt, coalesce(three.ycnt,0) as ycnt,
                        coalesce(four.bwt,0) as bwt, coalesce(four.bcnt,0) as bcnt, coalesce(five.wwt,0) as wwt, coalesce(five.wcnt,0) as wcnt";
			$wastecondition = "left join (select sum(NoOfBags) as rcnt, sum(weight) rwt, CollectionDate, occupier_id from daily_waste_collection where Barcode not in (select Barcode from waste_collection_outward) and Barcode like '%R%' and CollectionDate between '$from_date' and '$to_date' group by occupier_id) as two on (one.occupier_id = two.occupier_id) left join (select sum(NoOfBags) as ycnt, sum(weight) ywt, CollectionDate, occupier_id from daily_waste_collection where Barcode not in (select Barcode from waste_collection_outward) and Barcode like '%Y%' and CollectionDate between '$from_date' and '$to_date' group by occupier_id) as three on (one.occupier_id = three.occupier_id) left join (select sum(NoOfBags) as bcnt, sum(weight) bwt, CollectionDate, occupier_id from daily_waste_collection where Barcode not in (select Barcode from waste_collection_outward) and Barcode like '%B%' and CollectionDate between '$from_date' and '$to_date' group by occupier_id) as four on (one.occupier_id = four.occupier_id) left join (select sum(NoOfBags) as wcnt, sum(weight) wwt, CollectionDate, occupier_id from daily_waste_collection where Barcode not in (select Barcode from waste_collection_outward) and Barcode like '%W%' and CollectionDate between '$from_date' and '$to_date' group by occupier_id) as five on (one.occupier_id = five.occupier_id);";
		}


		$query = $this->db->query("select one.*, $w_cond from (select r.occupier_id, r.cust_code, r.occu_name, r.occu_mobile, r.occu_tel_office,
        concat(r.occu_add1, ' ',r.occu_add2, ' ',r.occu_add3, ' ',r.occu_add4) as address, r.occu_email from bmwregistration r,
        division_data_entity d, category_data_entity c, occupier_extra_details ed  where r.occu_division = d.div_id and r.occu_category = c.cat_id and r.occupier_id=ed.occupier_id
		$loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $vehiclefrequencycondition
		$occurouteidcondition $undertakingcondition group by r.occupier_id ) as one $wastecondition");

		return $query->result();
	}







	function get_waste_defaulters_records_yt()
	{
		date_default_timezone_set('Asia/Kolkata');

		//	$month_id =$this->input->post('month_id');
		$month_id =  date('Y-m', strtotime($this->input->post('month_id')));
		$divi = $this->input->post('division_id');
		$occu_schema_id = $this->input->post('occu_schema_id');
		$category = $this->input->post('category');
		$direct = $this->input->post('direct');
		$divicondition = "";
		$categorycondition = "";

		if ($divi != "")
			$divicondition = "and b.occu_division = $divi";
		elseif (($direct == 2) && ($divi == ""))
			$divicondition = "and e.direct_billing='N'";
		elseif (($direct == 1) && ($divi == ""))
			$divicondition = "and e.direct_billing='Y'";
		else
			$divicondition = "";
		if ($category != "")
			$categorycondition = "and b.occu_category='$category'";
		else
			$categorycondition = "";
		$from_date1 = strtotime($month_id . '-01');
		$from_date = date('Y-m-d', $from_date1);

		$query = $this->db->query("select  r.cust_code, r.occu_name, r.occu_add1, r.occu_add2, r.occu_add3, r.occu_add4, r.occu_pin, r.occu_tel_office,
			r.ocuu_tel_resi, r.occu_mobile, coalesce(big.Ycount,0) as Ycount, coalesce(big.Rcount,0) as Rcount
			from (select cust_code,occu_name,occu_add1,occu_add2,occu_add3,occu_add4,occu_pin,occu_tel_office,ocuu_tel_resi,occu_mobile
			from bmwregistration b,division_data_entity e where b.occu_division= e.div_id and occupier_id >0 $divicondition $categorycondition) as r
			LEFT JOIN (select yel.cust_code,yel.occupier_id,yel.count as
			Ycount,coalesce(rub.count,0) as Rcount
			from (select sub.occupier_id,cust_code,sub.bcode,count(*) as count
			from (select occupier_id, CollectionDate, substr(barcode,9,1) as bcode
			from daily_waste_collection where CollectionDate between '$from_date' and last_day('$from_date')
			and barcode like '______Y%' group by occupier_id, CollectionDate) as sub,
			bmwregistration r where r.occupier_id=sub.occupier_id group by occupier_id ) as yel
			LEFT JOIN (select red.occupier_id,count(*) as count
			from (select occupier_id,CollectionDate, substr(barcode,9,1) as bcode
			from daily_waste_collection
			where CollectionDate between '$from_date' and last_day('$from_date')
			and barcode like '______R%' group by occupier_id, CollectionDate)
			as red group by occupier_id) as rub on (rub.occupier_id=yel.occupier_id)
			group by occupier_id) as big on (r.cust_code=big.cust_code) order by r.cust_code");


		return $query->result();
	}

	function get_waste_defaulters_records_match()
	{
		date_default_timezone_set('Asia/Kolkata');
		$month_id = $this->input->post('month_id');
		$divi = $this->input->post('occu_division');
		$occu_schema_id = $this->input->post('occu_schema_id');


		$this->load->model('admin/month_model');
		$temp['temp'] = $this->month_model->get_dates_of_fin_year($this->input->post('month_id'));

		$no_of_days = $temp['temp']->no_of_days;
		$month_name = $temp['temp']->month_name;

		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();

		$data['fin_year'] = $data['temp']->active_year;

		$from_date = strtotime('1-' . $month_name . '-' . $data['fin_year']);
		$to_date = strtotime($month_name . '-' . $no_of_days . '-' . $data['fin_year']);
		$occu_division = $this->input->post('occu_division');
		$occu_schema_id = $this->input->post('occu_schema_id');



		$from_date = date('Y-m-d', $from_date);
		$to_date = date('Y-m-d', $to_date);

		$query = $this->db->query("select occupier_id,cust_code,occu_name,occu_add1,occu_tel_office,ocuu_tel_resi,occu_mobile,occupier_id, count(*) as day
			from (select occupier_id,CollectionDate from daily_waste_collection
			where CollectionDate between '$from_date' and '$to_date' and barcode like '______R%'
			group by occupier_id, CollectionDate) as sub, bmwregistration r where occupier_id=Occupier_id
			and r.occu_schema_id='$occu_schema_id' group by occupier_id order by cust_code");


		return $query->result();
	}

	//waste collection details mpcb

	function get_waste_collection_mpcb()
	{
		date_default_timezone_set('Asia/Kolkata');

		$from_date = date('Y-m-d', strtotime($this->input->post('from')));
		$to_date = date('Y-m-d', strtotime($this->input->post('to')));
		$weight = $this->input->post('weight');
		$covid_status = $this->input->post('covid');
		$occu_ward = $this->input->post('occu_ward');
		$zone = $this->input->post('zone');
		$mpcb_zone = $this->input->post('mpcb_zone');
		$occu_area = $this->input->post('city');
		$occu_location_id = $this->input->post('occu_location_id');
		$divi = $this->input->post('division');
		$category = $this->input->post('category');
		$vehicle_frequency = $this->input->post('vehicle_frequency');
		$undertaking = $this->input->post('undertaking');
		$occu_route_id = implode(',', $this->input->post('occu_route_id'));
		$covidCondition = "";
		$wardcondition = "";
		$zonecondition = "";
		$mpcbzonecondition = "";
		$citycondition = "";
		$loccondition = "";
		$divicondition = "";
		$categorycondition = "";
		$vehiclefrequencycondition = "";
		$undertakingcondition = "";
		$occurouteidcondition = "";

		if ($category != "")
			$categorycondition = "and r.occu_category='$category'";
		else
			$categorycondition = "";
		if ($occu_area != "")
			$citycondition = "and r.occu_area='$occu_area'";
		else
			$citycondition = "";
		if ($zone != "")
			$zonecondition = "and r.zone='$zone'";
		else
			$zonecondition = "";
		if ($mpcb_zone != "")
			$mpcbzonecondition = "and r.mpcb_zone='$mpcb_zone'";
		else
			$mpcbzonecondition = "";
		if ($occu_ward != "")
			$wardcondition = "and dv.occu_ward = '$occu_ward'";
		else
			$wardcondition = "";
		if ($occu_location_id != "")
			$loccondition = "and occu_location_id='$occu_location_id'";
		else
			$loccondition = "";
		if ($vehicle_frequency != "")
			$vehiclefrequencycondition = "and r.vehicle_frequency='$vehicle_frequency'";
		else
			$vehiclefrequencycondition = "";

		if ($undertaking != "")
			$undertakingcondition = "and ed.undertaking='$undertaking'";
		else
			$undertakingcondition = "";

		if ($occu_route_id != "")
			$occurouteidcondition = "and r.occu_route_id in($occu_route_id)";
		else
			$occurouteidcondition = "";
		if ($divi != "")
			$divicondition = "and r.occu_division = $divi";
		else
			$divicondition = "";
		if ($covid_status == 'ALL')
			$covidCondition = "";

		if ($covid_status == 'OC')
			$covidCondition = "and CreatedByID= 9 ";

		if ($covid_status == 'EC')
			$covidCondition = "and (CreatedByID=0 OR CreatedByID is null)";

		if ($weight == 0) {
			$query = $this->db->query("select c.category_name, cust_code,d.occupier_id,occu_name,r.beds_count,d.VehicleID ,CollectionDate as datevalue, SUM(IF(InwardType ='Y',weight,0)) AS yellow_weight, sum(IF(InwardType ='Y',NoOfBags,0)) as yellow_count, SUM(IF(InwardType ='R',weight,0)) AS red_weight, sum(IF(InwardType ='R',NoOfBags,0)) as red_count, SUM(IF(InwardType ='W',weight,0)) AS white_weight, sum(IF(InwardType ='W',NoOfBags,0)) as white_count,  SUM(IF(InwardType ='B',weight,0)) AS blue_weight,sum(IF(InwardType ='B',NoOfBags,0)) as blue_count,((IF(InwardType ='Y',NoOfBags,0))+sum(IF(InwardType ='R',NoOfBags,0))+sum(IF(InwardType ='W',NoOfBags,0))+sum(IF(InwardType ='B',NoOfBags,0))) as total_count,(SUM(IF(InwardType ='Y',weight,0))+SUM(IF(InwardType ='R',weight,0))+SUM(IF(InwardType ='B',weight,0))+SUM(IF(InwardType ='W',weight,0))) as total_weight from daily_waste_collection d use index(dw_collection_date_index), bmwregistration r, category_data_entity c, occupier_extra_details ed, division_data_entity dv where r.occu_category=c.cat_id and r.occupier_id=d.occupier_id and r.occupier_id=ed.occupier_id and r.occu_division=dv.div_id  $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $vehiclefrequencycondition $occurouteidcondition $undertakingcondition $covidCondition and CollectionDate between '$from_date' and '$to_date' group by occupier_id order by cust_code");
			return $query->result();
		} else {
			$query = $this->db->query("select c.category_name, cust_code,r.occupier_id,occu_name,r.beds_count from bmwregistration r, category_data_entity c, occupier_extra_details ed, division_data_entity dv  where r.occu_category=c.cat_id and r.occupier_id=ed.occupier_id and r.occu_division=dv.div_id $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $vehiclefrequencycondition $occurouteidcondition $undertakingcondition and r.occupier_id not in(select occupier_id from daily_waste_collection use index(dw_collection_date_index) where CollectionDate between '$from_date' and '$to_date') group by r.occupier_id order by cust_code");
			return $query->result();
		}

		/*
			 * select c.category_name, cust_code,d.occupier_id,occu_name,r.beds_count,d.VehicleID,'A' as status ,CollectionDate as datevalue, SUM(IF(InwardType ='Y',weight,0)) AS yellow_weight, sum(IF(InwardType ='Y',NoOfBags,0)) as yellow_count, SUM(IF(InwardType ='R',weight,0)) AS red_weight, sum(IF(InwardType ='R',NoOfBags,0)) as red_count, SUM(IF(InwardType ='W',weight,0)) AS white_weight, sum(IF(InwardType ='W',NoOfBags,0)) as white_count,  SUM(IF(InwardType ='B',weight,0)) AS blue_weight,sum(IF(InwardType ='B',NoOfBags,0)) as blue_count,((IF(InwardType ='Y',NoOfBags,0))+sum(IF(InwardType ='R',NoOfBags,0))+sum(IF(InwardType ='W',NoOfBags,0))+sum(IF(InwardType ='B',NoOfBags,0))) as total_count,(SUM(IF(InwardType ='Y',weight,0))+SUM(IF(InwardType ='R',weight,0))+SUM(IF(InwardType ='B',weight,0))+SUM(IF(InwardType ='W',weight,0))) as total_weight from daily_waste_collection d use index(dw_collection_date_index), bmwregistration r, category_data_entity c, occupier_extra_details ed,
division_data_entity dv where r.occu_category=c.cat_id and r.occupier_id=d.occupier_id and r.occupier_id=ed.occupier_id and r.occu_division=dv.div_id and r.occu_route_id in(13)   and CollectionDate between '2025-02-15' and '2025-02-20' group by occupier_id UNION select c.category_name, cust_code, occupier_id, occu_name, beds_count, machine_id as vehicle_id, 'X' as status, collectiondate as datevalue,'0' as yellow_weight,'0' as yellow_count,'0' as red_weight,'0' as red_count,'0' as white_weight,'0' a
s white_count,'0' as blue_weight,'0' as blue_count,'0' as total_count,'0' as total_weight from direct_inward d, bmwregistration r, category_data_entity c where substr(d.barcode,5,4)=r.cust_no and c.cat_id=occu_category and collectiondate between '2025-02-15' and '2025-02-20' and substr(d.barcode,10,6)='X00000' group by cust_no, collectiondate UNION select c.category_name, cust_code, occupier_id, occu_name, beds_count, machine_id as vehicle_id, 'Z' as status, collectiondate as datevalue,'0' as yellow_weight,'0' as yellow_count,'0' as red_weight,'0' as red_count,'0' as white_weight,'0' as white_count,'0' as blue_weight,'0' as blue_count,'0' as total_count,'0' as total_weight from direct_inward d, bmwregistration r, category_data_entity c where substr(d.barcode,5,4)=r.cust_no and c.cat_id=occu_category and collectiondate between '2025-02-15' and '2025-02-20' and substr(d.barcode,10,6)='X00000' group by cust_no, collectiondate order by cust_code;
			 */
	}

	function get_bag_colour()
	{
		$query = $this->db->query("select * from bag_color_master order by color_name; ");
		return $query->result();
	}

	///////////////////pending bags to disposed/////////////////////////

	function get_pending_bags_records()
	{
		date_default_timezone_set('Asia/Kolkata');
		$time = date('Y-m-d');
		$from_date = date('Y-m-d', strtotime($this->input->post('from')));
		$to_date = date('Y-m-d', strtotime($this->input->post('to')));

		//$query=$this->db->query("select occupier_id,Barcode,CollectionDate,CollectionTime,Weight, timestampdiff(HOUR,concat(CollectionDate,' ',CollectionTime), '$today 00:00:00') as difference from daily_waste_collection d where CollectionDate between '$from_date' and '$to_date' and CollectionDate not in (select CollectionDate from waste_collection_outward) ;");
		$query = $this->db->query("select occupier_id, Barcode, Weight, CollectionDate, CollectionTime from daily_waste_collection where CollectionDate between '$from_date' and '$to_date' and Barcode not in (select Barcode from waste_collection_outward)");
		return $query->result();
	}

	//waste collection details Mpcb
	function get_waste_collection_mpcb_records()
	{
		date_default_timezone_set('Asia/Kolkata');
		$from = $this->input->post('from');
		$to = $this->input->post("to");
		$weiht = $this->input->post("weight");
		$occu_division = $this->input->post('occu_division');
		$occu_schema_id = $this->input->post('occu_schema_id');

		$query = $this->db->query("select cust_code,occu_name,");
		return $query->result();
	}

	function get_registration_date($occupier_id)
	{
		$query = $this->db->query("select occu_registration as r_date,occu_category,occu_division from bmwregistration r where r.occupier_id=$occupier_id;");
		return $query->result();
	}

	function get_div_cat_name($division, $category)
	{
		$query = $this->db->query("select category_name,name as division_name, r.* from bmwregistration r ,division_data_entity d ,category_data_entity c
	        where r.occu_category=c.cat_id and d.div_id =r.occu_division and r.occu_category='$category' and r.occu_division='$division' group by occu_division,occu_category ");
		return $query->result();
	}

	function get_cust_code($occupier_id)
	{
		$query = $this->db->query("select cust_code from bmwregistration r where r.occupier_id=$occupier_id;");
		return $query->row('cust_code');
	}

	function get_total_waste_records($from_date, $to_date)
	{
		if ($this->input->post('data_id') == '')
			$occupier_id = $this->input->post('pc_waste_id');
		else
			$occupier_id = $this->input->post('data_id');





		$query = $this->db->query("select zero.cust_code,zero.occu_name,zero.occu_add1,zero.occu_add2,zero.occu_add3,zero.occu_add4,zero.occu_pin,'$from_date' as from_date,'$to_date' as to_date,coalesce(one.rcount,0) as red_count, coalesce(one.rweight,0) as red_weight,
	                                      coalesce(two.wcount,0) as white_count, coalesce(two.wweight,0) as white_weight, coalesce(three.ycount,0) as yellow_count,
	                                      coalesce(three.yweight,0) as yellow_weight,(coalesce(one.rcount,0)+coalesce(two.wcount,0)+coalesce(three.ycount,0)) as total_count,
	                                      (coalesce(one.rweight,0)+coalesce(two.wweight,0)+coalesce(three.yweight,0)) as total_weight
	                                      from (select cust_code,occu_name, occupier_id,occu_add1,occu_add2,occu_add3,occu_add4,occu_pin from bmwregistration r where r.occupier_id='$occupier_id') as zero LEFT JOIN (select occupier_id,count(*) as rcount, sum(Weight) as rweight from daily_waste_collection d
	                                      where CollectionDate between '$from_date' and '$to_date' and occupier_id='$occupier_id' and substr(Barcode,9,1)='R' group by occupier_id) as one on (zero.occupier_id=one.occupier_id)
	                                      LEFT JOIN (select occupier_id,count(*) as wcount, sum(Weight) as wweight from daily_waste_collection
	                                      where CollectionDate between '$from_date' and '$to_date' and occupier_id='$occupier_id' and substr(Barcode,9,1)='W' group by occupier_id) as two on
	                                      (zero.occupier_id=two.occupier_id) LEFT JOIN (select occupier_id,count(*) as ycount, sum(Weight) as yweight from daily_waste_collection where CollectionDate between '$from_date' and '$to_date'
	                                      and substr(Barcode,9,1)='Y' and occupier_id='$occupier_id' group by occupier_id) as three on (zero.occupier_id=three.occupier_id) order by zero.cust_code; ");
		return $query->result();
	}

	function get_outstanding_balance($from_date, $ledger_id)
	{
		$query = $this->db->query("select round(coalesce(two1.opening_sum,0)+coalesce(two.opening,0),2) as opening_bal
		    from
		    (select r.cust_code,
		    Case when opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END
		    as opening
		    from bmwregistration r where r.cust_code='$ledger_id'
		    order by r.cust_code) as two
		    LEFT JOIN
		    (select r.cust_code, SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end)
		    AS opening_sum
		    from bmwregistration r, ledger_transactions l
		    where r.ledger_id = l.OccupierID
		    and VoucherDate < '$from_date'
		    and r.cust_code='$ledger_id'
		    group by cust_code)
		    as two1 on (two1.cust_code=two.cust_code);");

		return $query->row('opening_bal');
	}

	function get_certificate_records($occupier_id, $from_date)
	{
		$query = $this->db->query("select IFNULL(two.beds,one.beds_count) as beds_count,two.beds,one.cust_code,one.occu_name ,one.occu_add1,one.occu_add2,one.occu_add3,one.occu_add4,one.occu_pin,one.occu_category,one.cust_no from (select cust_code,occu_name ,beds_count,occu_add1,occu_add2,occu_add3,occu_add4,occu_pin,
	       occu_category,cust_no,occupier_id from bmwregistration r where occupier_id='$occupier_id') as one
	       LEFT JOIN (select beds,occu_id from (select beds,occu_id from occupier_bed_data_entity where date <='$from_date' order by date desc ) temp group by occu_id) as two
	       on(one.occupier_id=two.occu_id);
	       ");
		return $query->result();
	}

	function add_machine_details()
	{

		$data = array(
			'mac_no' => $this->input->post('machine_no'),
			'make' => $this->input->post('make'),
			'power' => $this->input->post('Power'),
			'diesel' => $this->input->post('Diesel'),
			'temp' => $this->input->post('temp'),
			'mac_type' => $this->input->post('mac_type')

		);
		$this->db->insert('machine_master', $data);

		return $insert_id;
	}
	/*
		 function get_color()
	    {
	        $query=$this->db->query("select color from bag_data_entity where item_type='Bag' group by color");
	        return $query->result();
	    }
    */

	////////////////////////////Return Waste Collection////////////////////////////////

	function get_daily_waste_collection_records($barcode)
	{
		$query = $this->db->query("select * from daily_waste_collection d, bmwregistration b where b.occupier_id=d.occupier_id and d.Barcode='$barcode'");
		return $query->result();
	}

	function add_return_waste_collection()
	{

		$barcode = $this->input->post('barcode');

		$query = $this->db->query("delete from daily_waste_collection where Barcode='$barcode'");

		if ($query) {
			$data = array(
				'bmw_return_date' => $this->input->post('return_date'),
				'bmw_registration_date' => $this->input->post('collection_date'),
				'barcode' => $this->input->post('barcode'),
				'occupier_id' => $this->input->post('occupier_id'),
				'weight' => $this->input->post('weight'),

			);
			$this->db->insert('return_waste_collection', $data);

			return $insert_id;
		}
	}

	function get_return_waste_collection_records()
	{
		$query = $this->db->query("select * from return_waste_collection d,bmwregistration b where d.occupier_id=b.occupier_id");
		return $query->result();
	}


	function delete_waste_collection_record($id)
	{
		$query = $this->db->query("select count(*) as cnt from waste_collection_outward where Barcode='$id'");

		$cnt = $query->row('cnt');

		if ($cnt == 0) {
			$this->db->where('Barcode', $id);
			$this->db->delete('daily_waste_collection');

			$user_se_id = $this->session->userdata('user_id');
			$session_id = $this->session->userdata('session_id');
			$ci = get_instance();
			$ci->load->helper('log');
			add_record($user_se_id, $session_id, 'daily_waste_collection', 'Waste Details', $id, '3', '');
			return 1;
		} else {
			return 0;
		}
	}

	function update_waste_collection_record($id)
	{
		$query = $this->db->query("select Barcode from daily_waste_collection where CollectionID='$id'");

		$barcode = $query->row('Barcode');

		$query1 = $this->db->query("select count(*) as cnt from waste_collection_outward where Barcode='$barcode'");

		$cnt = $query1->row('cnt');

		$weight = $this->input->post('weight');

		if ($cnt == 0) {
			$query = $this->db->query("update daily_waste_collection set Weight='$weight' where CollectionID='$id'");

			$user_se_id = $this->session->userdata('user_id');
			$session_id = $this->session->userdata('session_id');
			$ci = get_instance();
			$ci->load->helper('log');
			add_record($user_se_id, $session_id, 'daily_waste_collection', 'Waste Details', $id, '3', '');
			return 1;
		} else {
			return 0;
		}
	}


	function check_driver_login()
	{
		$uid = $this->input->post('uid');
		$pwd = $this->input->post('pwd');
		$query = $this->db->query("select count(*) as cnt from driver_login where driver='$uid' and driver_pwd = '$pwd'");
		return $query->row('cnt');
	}

	function add_gen_barcode()
	{
		$barcode = $this->input->post('barcode');
		$weight = $this->input->post('weight');

		if (strpos($barcode, 'Y') !== false) {
			$inward_type = "Y";
		} elseif (strpos($barcode, 'R') !== false) {
			$inward_type = "R";
		} elseif (strpos($barcode, 'W') !== false) {
			$inward_type = "W";
		} elseif (strpos($barcode, 'B') !== false) {
			$inward_type = "B";
		}

		$today_date = date("Y-m-d");

		$cust_code = substr($barcode, 4, 4);

		$occupier_id = $this->get_occupier_id($cust_code);


		$data = array(
			'occupier_id' => $occupier_id,
			'Barcode' => $barcode,
			'CollectionDate' => $today_date,
			'CollectionTime' => date('H:i:s'),
			'VehicleID' => $this->input->post('vehicle_id'),
			'NoOfBags' => '1',
			'Weight' => $this->input->post('weight'),
			'MachineNo' => $this->input->post('machine_id'),
			'InwardType' => $inward_type,
		);
		$this->db->insert('daily_waste_collection', $data);
		$insert_id = $this->db->insert_id();
		return $insert_id;
	}

	function get_occupier_id($cust_code)
	{
		$query = $this->db->query("select occupier_id from bmwregistration where cust_no = '$cust_code'");
		return $query->row('occupier_id');
	}

	function add_temp_vehicle()
	{
		$vehicle = $this->input->post('vehicle');
		$machine_id = $this->input->post('machine_id');
		$data = array(
			'v_id' => $vehicle,
			'm_id' => $machine_id,
		);
		$this->db->insert('temp_vehicle_id', $data);
		$insert_id = $this->db->insert_id();
		return $insert_id;
	}

	function temp_veh_rec()
	{
		$query = $this->db->query("select * from temp_vehicle_id");
		return $query->result();
	}

	function delete_temp_vehicle()
	{
		$query = $this->db->query("delete from temp_vehicle_id");
		return true;
	}
	function get_occupier_details()
	{

		$query = $this->db->query("select occupier_id,occu_name, is_closed, cust_code from bmwregistration order by occu_name ");
		return $query->result();
	}
	function get_manual_bag_details()
	{

		$query = $this->db->query("select * from bag_data_entity where size_no=0 and bags_description like '%manual'");
		return $query->result();
	}
	function get_daily_waste_records_for_12_digit($barcode)
	{
		$occupier_id = substr($barcode, 0, 4);
		$bag_id = substr($barcode, 4, 2);
		$query = $this->db->query("select occu_name, occupier_id from bmwregistration where occupier_id='$occupier_id'");
		return $query->result();
	}
	function get_invalid_barcode_list()
	{
		$date = date('Y-m-01', strtotime($this->input->post('from')));
		$m = date('m', strtotime($date));
		$y = date('Y', strtotime($date));
		$query = $this->db->query("select * from april18_data where month(date)='$m' and year(date)='$y' ");
		return $query->result();
	}

	function get_occupier_wise_monthly_waste_collection_details($from, $to)
	{

		// $from = date('Y-m-01', strtotime($from));
		// $to = date('Y-m-t', strtotime($to));
		$from = date('Y-m-d', strtotime($from));
		$to = date('Y-m-d', strtotime($to));

		$covid_status = $this->input->post('covid');

		$occu_ward = $this->input->post('occu_ward');
		$mpcb_zone = $this->input->post('mpcb_zone');
		$zone = $this->input->post('zone');
		$occu_area = $this->input->post('city');
		$occu_location_id = $this->input->post('occu_location_id');
		$divi = $this->input->post('division');
		$category = $this->input->post('category');
		$undertaking = $this->input->post('undertaking');
		$occupier_id = $this->input->post('occupier_id');
		$category_group = $this->input->post('category_group');
		$discontinue_status = $this->input->post('discontinue_status');
		$billing_type = $this->input->post('billing_type');
		$occu_route_id = $this->input->post('occu_route_id');
		$rating_id = $this->input->post('rating_id');

		$discontinue_condition = "";
		$InvoiceFrequency = '';
		$occurouteidcondition = "";
		$ratecondition = "";
		$wardcondition = "";
		$occupiercondition = "";
		$cat_group_condition = "";
		$mpcbzonecondition = "";
		$zonecondition = "";
		$citycondition = "";
		$loccondition = "";
		$divicondition = "";
		$categorycondition = "";
		$undertakingcondition = "";

		if ($rating_id != "")
			$ratecondition = "and ed.rating_id='$rating_id'";
		else
			$ratecondition = "";
		if ($discontinue_status != "")
			$discontinue_condition = "and r.discontinue_status='$discontinue_status'";
		else
			$discontinue_condition = "";
		if ($billing_type != "")
			$InvoiceFrequency = "and ed.InvoiceFrequency='$billing_type'";
		else
			$InvoiceFrequency = "";
		if ($occu_route_id != "")
			$occurouteidcondition = "and find_in_set($occu_route_id, r.occu_route_id) ";
		else
			$occurouteidcondition = "";
		if ($category_group != "")
			$cat_group_condition = "and c.master_cat_id=$category_group";
		else
			$cat_group_condition = "";
		if ($occupier_id != "")
			$occupiercondition = "and d.occupier_id='$occupier_id'";
		else
			$occupiercondition = "";

		if ($category != "")
			$categorycondition = "and r.occu_category='$category'";
		else
			$categorycondition = "";
		if ($occu_area != "")
			$citycondition = "and r.occu_area='$occu_area'";
		else
			$citycondition = "";
		if ($zone != "")
			$zonecondition = "and r.zone='$zone'";
		else
			$zonecondition = "";
		if ($mpcb_zone != "")
			$mpcbzonecondition = "and r.mpcb_zone='$mpcb_zone'";
		else
			$mpcbzonecondition = "";
		if ($occu_ward != "")
			$wardcondition = "and dv.occu_ward = '$occu_ward'";
		else
			$wardcondition = "";
		if ($occu_location_id != "")
			$loccondition = "and occu_location_id='$occu_location_id'";
		else
			$loccondition = "";
		if ($undertaking != "")
			$undertakingcondition = "and ed.undertaking='$undertaking'";
		else
			$undertakingcondition = "";
		if ($divi != "")
			$divicondition = "and r.occu_division = $divi";
		else
			$divicondition = "";


		if ($covid_status == 'ALL')
			$covidCondition = "";

		if ($covid_status == 'OC')
			$covidCondition = "and CreatedByID= 9 ";

		if ($covid_status == 'EC')
			$covidCondition = "and (CreatedByID=0 OR CreatedByID is null)";

		// $query = $this->db->query("select ed.InvoiceFrequency,r.occu_route_id,r.discontinue_status,c.master_cat_id,a.area_name,l.loc_name,r.occu_mobile,r.occupier_id,r.occu_add1, r.occu_add2,r.occu_add3, r.occu_add4,r.occu_pin,r.cust_code,r.occu_name,CollectionDate as datevalue, SUM(IF(InwardType ='Y',weight,0)) AS yweight, sum(InwardType='Y') as ycount, SUM(IF(InwardType ='R',weight,0)) AS rweight, sum(InwardType='R') as rcount, SUM(IF(InwardType ='W',weight,0)) AS wweight, sum(InwardType='W') as wcount, SUM(IF(InwardType ='B',weight,0)) AS bweight, sum(InwardType='B') as bcount from daily_waste_collection d, bmwregistration r,division_data_entity dv, category_data_entity c,occupier_extra_details ed,area_data_entity a, location_data_entity l where r.occupier_id=d.occupier_id and r.occu_division=dv.div_id and r.occu_category=c.cat_id and r.occupier_id=ed.occupier_id and r.occu_area=a.area_id and r.occu_location_id = l.loc_id $covidCondition $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $undertakingcondition $occupiercondition $cat_group_condition $occurouteidconditio $discontinue_condition $InvoiceFrequency and CollectionDate between '$from' and '$to' and substr(d.barcode,10,1)!='Q' and d.weight>0 group by r.occupier_id,month(CollectionDate) order by occu_name,datevalue asc");
		$query = $this->db->query("select one.* from (select r.discontinue_date,r.occu_registration,ed.InvoiceFrequency,ed.rating_id,r.occu_route_id,r.discontinue_status,c.master_cat_id,a.area_name,l.loc_name,r.occu_mobile,r.occupier_id,r.occu_add1, r.occu_add2,r.occu_add3, r.occu_add4,r.occu_pin,r.cust_code,r.occu_name,CollectionDate as datevalue, SUM(IF(InwardType ='Y',weight,0)) AS yweight, sum(InwardType='Y') as ycount, SUM(IF(InwardType ='R',weight,0)) AS rweight, sum(InwardType='R') as rcount, SUM(IF(InwardType ='W',weight,0)) AS wweight, sum(InwardType='W') as wcount, SUM(IF(InwardType ='B',weight,0)) AS bweight, sum(InwardType='B') as bcount from daily_waste_collection d, bmwregistration r,division_data_entity dv, category_data_entity c,occupier_extra_details ed,area_data_entity a, location_data_entity l where r.occupier_id=d.occupier_id and r.occu_division=dv.div_id and r.occu_category=c.cat_id and r.occupier_id=ed.occupier_id and r.occu_area=a.area_id and r.occu_location_id = l.loc_id $covidCondition $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $undertakingcondition $occupiercondition $cat_group_condition $occurouteidcondition $discontinue_condition $InvoiceFrequency $ratecondition and CollectionDate between '$from' and '$to' and substr(d.barcode,10,1)!='Q' and d.weight>0 group by r.occupier_id,month(CollectionDate) order by occu_name,datevalue asc)as one LEFT JOIN ( select * from occupier_ratings) as o_rate on one.rating_id=o_rate.rating_id order by one.occu_name,one.datevalue asc");
		return $query->result();
	}


	function get_annual_print($from, $to)
	{

		if ($this->input->post('print_type') == 2)
			$id = implode(",", $_POST['new_bill_print']);

		$from = date('Y-m-01', strtotime($from));
		$to = date('Y-m-t', strtotime($to));

		$query = $this->db->query("select a.area_name,l.loc_name,r.occu_mobile,r.occupier_id,r.occu_add1, r.occu_add2,r.occu_add3, r.occu_add4,r.occu_pin,r.cust_code,r.occu_name from bmwregistration r,division_data_entity dv, category_data_entity c,occupier_extra_details ed,area_data_entity a, location_data_entity l where  r.occu_division=dv.div_id and r.occu_category=c.cat_id and r.occupier_id=ed.occupier_id and r.occu_area=a.area_id and r.occu_location_id = l.loc_id and r.occupier_id in ($id) group by r.occupier_id order by occu_name asc");

		return $query->result();
	}
	function get_unreadable_barcodes($occupier_id)
	{
		$query = $this->db->query("select * from barcodedtls where occupier_id=$occupier_id and barcode not in (select Barcode from daily_waste_collection where occupier_id=$occupier_id)");
		return $query->result();
	}
	function add_unreadable_barcodes()
	{
		$barcode = $this->input->post('barcode');
		$inward_type = substr($barcode, 8, 1);
		$outward_type = $this->input->post('waste_types');
		$odate = $this->input->post('outward_date');
		$outward_time = $this->input->post('outward_time');

		$data = array(
			'occupier_id' => $this->input->post('occupier_id'),
			'Barcode' => $barcode,
			'CollectionDate' => date("Y-m-d", strtotime($this->input->post('cdate'))),
			'CollectionTime' => date('H:i:s', strtotime($this->input->post('ctime'))),
			'VehicleID' => $this->input->post('vehicle_id'),
			'MachineNo' => $this->input->post('machine_no'),
			'NoOfBags' => '1',
			'Weight' => $this->input->post('weight'),
			'InwardType' => $inward_type,
			'CreatedByID' => 0,
			'inwardByID ' => $this->session->userdata('user_id'),
			'inwardDate' => date("Y-m-d", strtotime($this->input->post('pdate'))),
			'inwardTime' => date('H:i:s', strtotime($this->input->post('ptime'))),
			'inward_flag' => 1,
			'inward_weight' => $this->input->post('plant_weight'),
			'inward_VehicleID' => $this->input->post('vehicle_id'),
			'inward_MachineNo' => $this->input->post('machine_no'),
		);
		$this->db->insert('daily_waste_collection', $data);
		$insert_id = $this->db->insert_id();

		$batch_code = 'BPM' . '/' . date('y');
		$batch_count = $this->get_batch_code_count($batch_code);
		$next_batch_no = $batch_count + 1;
		$digit = sprintf("%1$04d", $next_batch_no);
		$b_code = $batch_code . '/' . $digit;

		$batch_code = 'BPM';
		$batch_count = $this->get_batch_id($batch_code);
		$next_batch_no = $batch_count + 1;
		$digit = sprintf("%1$04d", $next_batch_no);
		$b_id = $batch_code . '-' . $digit;

		$data = array(
			'BatchID' => $b_id,
			'BatchNo' => $b_code,
			'ProcessType' => $outward_type,
			'BatchDate' => date("Y-m-d", strtotime($this->input->post('outward_date'))),
			'StartTime' => date("Y-m-d H:i:s", strtotime("$odate $outward_time")),
			'EndTime' => date('H:i:s', strtotime($this->input->post('outward_time'))),
			'Status' => '',
			'total_wt' => $this->input->post('outward_weight'),
		);
		$this->db->insert('batch_process_master', $data);
		$insert_id1 = $this->db->insert_id();

		if ($insert_id1) {
			$data1 = array(
				'occupier_id' => $this->input->post('occupier_id'),
				'Barcode' => $barcode,
				'CollectionDate' => date("Y-m-d", strtotime($this->input->post('outward_date'))),
				'CollectionTime' => date('H:i:s', strtotime($this->input->post('outward_time'))),
				'VehicleID' => $this->input->post('vehicle_id'),
				'MachineID' => $this->input->post('machine_no'),
				'NoOfBags' => '1',
				'Weight' => $this->input->post('outward_weight'),
				'OutwardType' => $outward_type,
				'BatchID' => $b_code,
				'CreatedByID ' => $this->session->userdata('user_id'),
				'CreatedDateByID' => date("Y-m-d"),
			);
			$this->db->insert('waste_collection_outward', $data1);
		}
		if ($insert_id) {
			$user_se_id = $this->session->userdata('session_id');
			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 1, $page_name[1], 'daily_waste_collection', 'CollectionID', $insert_id);
			return $insert_id;
		}
	}

	function get_plant_inward_data()
	{
		date_default_timezone_set('Asia/Kolkata');
		$from = date('Y-m-d', strtotime($this->input->post('from')));
		$to = date('Y-m-d', strtotime($this->input->post('to')));
		$occu_schema_id = $this->input->post('occu_schema_id');
		$vehicle_id = $this->input->post('vehicle_id');
		$machine_no = $this->input->post('machine_no');
		$occupier_id = $this->input->post('occupier_id');
		$occu_ward = $this->input->post('occu_ward');
		$zone = $this->input->post('zone');
		$mpcb_zone = $this->input->post('mpcb_zone');
		$occu_area = $this->input->post('city');
		$occu_location_id = $this->input->post('occu_location_id');
		$divi = $this->input->post('division');
		$category = $this->input->post('category');
		$vehicle_frequency = $this->input->post('vehicle_frequency');
		$undertaking = $this->input->post('undertaking');
		$occu_route_id = implode(',', $this->input->post('occu_route_id'));

		$from_date = $from;
		$to_date = $to;
		$wardcondition = "";
		$zonecondition = "";
		$mpcbzonecondition = "";
		$citycondition = "";
		$loccondition = "";
		$divicondition = "";
		$categorycondition = "";
		$vehiclefrequencycondition = "";
		$undertakingcondition = "";
		$occurouteidcondition = "";

		$vehiclecondition = "";
		$machinecondition = "";
		$occupiercondition = "";
		$groupby = "";
		if ($category != "")
			$categorycondition = "and r.occu_category='$category'";
		else
			$categorycondition = "";
		if ($occu_area != "")
			$citycondition = "and r.occu_area='$occu_area'";
		else
			$citycondition = "";
		if ($zone != "")
			$zonecondition = "and r.zone='$zone'";
		else
			$zonecondition = "";
		if ($mpcb_zone != "")
			$mpcbzonecondition = "and r.mpcb_zone='$mpcb_zone'";
		else
			$mpcbzonecondition = "";
		if ($occu_ward != "")
			$wardcondition = "and dv.occu_ward = '$occu_ward'";
		else
			$wardcondition = "";
		if ($occu_location_id != "")
			$loccondition = "and occu_location_id='$occu_location_id'";
		else
			$loccondition = "";
		if ($vehicle_frequency != "")
			$vehiclefrequencycondition = "and r.vehicle_frequency='$vehicle_frequency'";
		else
			$vehiclefrequencycondition = "";

		if ($undertaking != "")
			$undertakingcondition = "and ed.undertaking='$undertaking'";
		else
			$undertakingcondition = "";

		if ($occu_route_id != "")
			$occurouteidcondition = "and r.occu_route_id in($occu_route_id)";
		else
			$occurouteidcondition = "";
		if ($divi != "")
			$divicondition = "and r.occu_division = $divi";
		else
			$divicondition = "";
		if ($occupier_id != "")
			$occupiercondition = "and r.occupier_id='$occupier_id'";
		else
			$occupiercondition = "";

		if ($vehicle_id != "") {
			$vehiclecondition = "and v.vehicle_id ='$vehicle_id'";
			$groupby = ",VehicleID";
		}

		$query = $this->db->query("select category_name,name,cust_code,d.occupier_id,occu_name,d.VehicleID ,inwarddate as datevalue, v.reg_no, SUM(IF(InwardType ='Y',inward_weight,0))AS yweight, sum(If(InwardType='Y',1,0)) as ycount , SUM(IF(InwardType ='R',inward_weight,0)) AS rweight, sum(If(InwardType='R',1,0)) as rcount, SUM(IF(InwardType ='W' ,inward_weight,0)) AS wweight, sum(If(InwardType='W',1,0)) as wcount ,  SUM(IF(InwardType ='B',inward_weight,0)) AS bweight, sum(If(InwardType='B',1,0)) as bcount from daily_waste_collection d, bmwregistration r,division_data_entity dv, category_data_entity c, vehicle_data_entity v,occupier_extra_details ed  where r.occupier_id=d.occupier_id and r.occu_division=dv.div_id and r.occu_category=c.cat_id and d.inward_VehicleID = v.vehicle_id and r.occupier_id=ed.occupier_id and inward_flag=1 $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $vehiclefrequencycondition
		$occurouteidcondition $undertakingcondition $occupiercondition $vehiclecondition and inwarddate between '$from_date' and '$to_date' group by inwarddate,occupier_id $groupby order by inwarddate asc,occu_name asc");
		return $query->result();
	}


	function add_waste_manual_entry()
	{
		$occupier_id = $this->input->post('occupier_id');
		$status = $this->input->post('status');

		$this->load->model('occupier/Occupier_model');
		$data['occu_details'] = $this->Occupier_model->get_records_by_code($occupier_id);

		foreach ($data['occu_details'] as $row) {
			$data['occu_name'] = $row->occu_name;
			$cust_no = $row->cust_no;
			$data['cust_code'] = $row->cust_code;
		}
		$this->load->model('company/company_model');
		$data['company_details'] = $this->company_model->get_company_records();
		foreach ($data['company_details'] as $row) {
			$unique_code = $row->state_code . $row->operator_code;
		}
		if ($status == 1) {
			$ybag = $this->input->post('ybag');
			$yweight = $this->input->post('yweight');
			$red_bag = $this->input->post('red_bag');
			$red_weight = $this->input->post('red_weight');
			$white_bag = $this->input->post('white_bag');
			$white_weight = $this->input->post('white_weight');
			$blue_bag = $this->input->post('blue_bag');
			$blue_weight = $this->input->post('blue_weight');
			if ($yweight > 0) {
				$ycnt = $digit = sprintf("%1$05d", $ybag);
				$barcode = $unique_code . $cust_no . 'YQ' . $ycnt;
				$data = array(
					'barcode' => $barcode,
					'collectiondate' => date('Y-m-d', strtotime($this->input->post('collectiondate'))),
					'collectiontime' => date('H:i:s', strtotime($this->input->post('collectionTime'))),
					'weight' => $yweight,
					'machine_id' => $this->input->post('machine_id'),
					'numbags' =>  $ybag,
					'latitude' => $this->input->post('Latitude'),
					'longitude' => $this->input->post('Longitude'),
					'covid' => 0
				);
				$this->db->insert('direct_inward', $data);
				$insert_id = $this->db->insert_id();
			}
			if ($red_weight > 0) {
				$rcnt = $digit = sprintf("%1$05d", $red_bag);
				$barcode = $unique_code . $cust_no . 'RQ' . $rcnt;
				$data = array(
					'barcode' => $barcode,
					'collectiondate' => date('Y-m-d', strtotime($this->input->post('collectiondate'))),
					'collectiontime' => date('H:i:s', strtotime($this->input->post('collectionTime'))),
					'weight' => $red_weight,
					'machine_id' => $this->input->post('machine_id'),
					'numbags' =>  $red_bag,
					'latitude' => $this->input->post('Latitude'),
					'longitude' => $this->input->post('Longitude'),
					'covid' => 0
				);
				$this->db->insert('direct_inward', $data);
				$insert_id = $this->db->insert_id();
			}
			if ($white_weight > 0) {
				$wcnt = $digit = sprintf("%1$05d", $white_bag);
				$barcode = $unique_code . $cust_no . 'WQ' . $wcnt;
				$data = array(
					'barcode' => $barcode,
					'collectiondate' => date('Y-m-d', strtotime($this->input->post('collectiondate'))),
					'collectiontime' => date('H:i:s', strtotime($this->input->post('collectionTime'))),
					'weight' => $white_weight,
					'machine_id' => $this->input->post('machine_id'),
					'numbags' =>  $white_bag,
					'latitude' => $this->input->post('Latitude'),
					'longitude' => $this->input->post('Longitude'),
					'covid' => 0
				);
				$this->db->insert('direct_inward', $data);
				$insert_id = $this->db->insert_id();
			}
			if ($blue_weight > 0) {
				$bcnt = $digit = sprintf("%1$05d", $blue_bag);
				$barcode = $unique_code . $cust_no . 'BQ' . $bcnt;
				$data = array(
					'barcode' => $barcode,
					'collectiondate' => date('Y-m-d', strtotime($this->input->post('collectiondate'))),
					'collectiontime' => date('H:i:s', strtotime($this->input->post('collectionTime'))),
					'weight' => $blue_weight,
					'machine_id' => $this->input->post('machine_id'),
					'numbags' =>  $blue_bag,
					'latitude' => $this->input->post('Latitude'),
					'longitude' => $this->input->post('Longitude'),
					'covid' => 0
				);
				$this->db->insert('direct_inward', $data);
				$insert_id = $this->db->insert_id();
			}
			// if ($blue_weight > 0) {
			// 	$bcnt = sprintf("%1$05d", $blue_bag);
			// 	$barcode = $unique_code . $cust_no . 'BQ' . $bcnt;
			// 	$data = array(
			// 		'barcode' => $barcode,
			// 		'collectiondate' => date('Y-m-d', strtotime($this->input->post('collectiondate'))),
			// 		'collectiontime' => date('H:i:s', strtotime($this->input->post('collectionTime'))),
			// 		'weight' => $blue_weight,
			// 		'machine_id' => $this->input->post('machine_id'),
			// 		'numbags' =>  $blue_bag,
			// 		'latitude' => $this->input->post('Latitude'),
			// 		'longitude' => $this->input->post('Longitude'),
			// 		'covid' => 0
			// 	);
			// 	$this->db->insert('direct_inward', $data);
			// 	$insert_id = $this->db->insert_id();

			// }










		} else if ($status == 2)
			$barcode = $unique_code . $cust_no . '0000000'; // zero waste
		else if ($status == 3)
			$barcode = $unique_code . $cust_no . '0X00000'; //occupier closed

		if ($status == 3 || $status == 2) {
			$data = array(
				'barcode' => $barcode,
				'collectiondate' => date('Y-m-d', strtotime($this->input->post('collectiondate'))),
				'collectiontime' => date('H:i:s', strtotime($this->input->post('collectionTime'))),
				'weight' => 0,
				'machine_id' => $this->input->post('machine_id'),
				'numbags' => 1,
				'latitude' => $this->input->post('Latitude'),
				'longitude' => $this->input->post('Longitude'),
				'covid' => 0
			);
			$this->db->insert('direct_inward', $data);
			$insert_id = $this->db->insert_id();
		}

		$uid = $this->session->userdata('user_id');
		$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg = add_log_entry($uid, 1, $page_name[1], 'direct_inward', 'sno', $insert_id);
		return $insert_id;
	}





	function get_no_call_data()
	{
		date_default_timezone_set('Asia/Kolkata');
		$from = date('Y-m-d', strtotime($this->input->post('from')));
		$to = date('Y-m-d', strtotime($this->input->post('to')));
		$from_date = $from;
		$to_date = $to;
		$status = $this->input->post('status');
		$occu_ward = $this->input->post('occu_ward');
		$mpcb_zone = $this->input->post('mpcb_zone');
		$zone = $this->input->post('zone');
		$occu_area = $this->input->post('city');
		$occu_location_id = $this->input->post('occu_location_id');
		$divi = $this->input->post('division');
		$category = $this->input->post('category');
		$occu_route_id = $this->input->post('occu_route_id');
		$category_group = $this->input->post('category_group');
		$undertaking = $this->input->post('undertaking');
		$waste_status = $this->input->post('waste_status');

		$occurouteidcondition = "";
		$datecon = "";
		$waste_status_con = "";
		$wardcondition = "";
		$mpcbzonecondition = "";
		$zonecondition = "";
		$citycondition = "";
		$loccondition = "";
		$divicondition = "";
		$categorycondition = "";
		$categorygroupcon = "";
		$undertakingcondition = "";

		if ($waste_status == 1) {
			$waste_status_con = "and (((substr(di.barcode,10,6)='Z00000' or substr(di.barcode,10,6)='X00000') or (substr(di.barcode,10,1)='Q' and di.weight=0 ) or (substr(di.barcode,10,1)='0' and di.weight=0 ))and di.status='No Waste')";
		} elseif ($waste_status == 2) {
			$waste_status_con = "and substr(di.barcode,10,6)='X00000' and di.status='Closed' and di.weight=0";
		} else
			$waste_status_con = "";

		if ($category_group != "")
			$categorygroupcon = "and c.master_cat_id=$category_group";
		else
			$categorygroupcon = "";

		if ($occu_route_id != "")
			$occurouteidcondition = "and d.route_master_id in($occu_route_id)";
		else
			$occurouteidcondition = "";
		if ($category != "")
			$categorycondition = "and b.occu_category='$category'";
		else
			$categorycondition = "";
		if ($divi != "")
			$divicondition = "and b.occu_division = $divi";
		else
			$divicondition = "";
		if ($occu_area != "")
			$citycondition = "and b.occu_area='$occu_area'";
		else
			$citycondition = "";
		if ($zone != "")
			$zonecondition = "and b.zone='$zone'";
		else
			$zonecondition = "";
		if ($mpcb_zone != "")
			$mpcbzonecondition = "and b.mpcb_zone='$mpcb_zone'";
		else
			$mpcbzonecondition = "";
		if ($occu_ward != "")
			$wardcondition = "and dv.occu_ward = '$occu_ward'";
		else
			$wardcondition = "";
		if ($occu_location_id != "")
			$loccondition = "and occu_location_id='$occu_location_id'";
		else
			$loccondition = "";
		if ($undertaking != "")
			$undertakingcondition = "and ed.undertaking='$undertaking'";
		else
			$undertakingcondition = "";
		if ($status == 2) {
			$datecon = "and collectiondate between '$from_date' and '$from_date'";
		} elseif ($status == 3) {
			$datecon = "and collectiondate between '$from_date' and '$to_date'";
		}

		if ($status == 1) //No Call
		{
			if ($from_date != $to_date) {
				// $query = $this->db->query("select stop_name, cust_no, occupier_id,occu_name,cust_code,dv.name as city_name,c.category_name,r.route_name from routedetails d, bmwregistration b,division_data_entity dv, category_data_entity c, routemaster r where d.hce_id=b.occupier_id and b.occu_division=dv.div_id and b.occu_category=c.cat_id and d.route_master_id = r.route_master_id  and d.route_master_id='$occu_route_id'  $occurouteidcondition $categorycondition $divicondition and cust_no not in(select distinct(substr(barcode,5,4)) from direct_inward where collectiondate between '$from_date' and '$to_date') order by cust_code");
				$query = $this->db->query("select stop_name, cust_no, b.occupier_id,occu_name,cust_code,dv.name as city_name,c.category_name,c.master_cat_id,r.route_name from routedetails d, bmwregistration b,division_data_entity dv,occupier_extra_details ed, category_data_entity c, routemaster r where d.hce_id=b.occupier_id and b.occu_division=dv.div_id and b.occupier_id=ed.occupier_id and b.occu_category=c.cat_id and d.route_master_id = r.route_master_id  and d.route_master_id='$occu_route_id'  $occurouteidcondition $categorycondition $divicondition $categorygroupcon $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $undertakingcondition and cust_no not in(select distinct(substr(barcode,5,4)) from direct_inward where collectiondate between '$from_date' and '$to_date') order by cust_code");
				log_message('error', "get no call data " . $this->db->last_query());
			} else {
				$query = $this->db->query("select stop_name, cust_no, b.occupier_id,occu_name,cust_code,dv.name as city_name,c.category_name,c.master_cat_id,r.route_name from routedetails d, bmwregistration b,division_data_entity dv,occupier_extra_details ed, category_data_entity c, routemaster r where d.hce_id=b.occupier_id and b.occu_division=dv.div_id and b.occupier_id=ed.occupier_id and b.occu_category=c.cat_id and d.route_master_id = r.route_master_id  and d.route_master_id='$occu_route_id'  $occurouteidcondition $categorycondition $divicondition $categorygroupcon $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $undertakingcondition and cust_no not in(select distinct(substr(barcode,5,4)) from direct_inward where collectiondate in (select route_date from route_details where route_master_id='$occu_route_id' and route_date between '$from_date' and '$to_date'))order by cust_code");
				log_message('error', "get no call data " . $this->db->last_query());
			}
		} elseif ($status == 2)  // Daily No Call 
		{
			// $query = $this->db->query("select occu_name, cust_code,b.occupier_id, occu_route_id, cust_no, count(*)as actual_visits,LENGTH(occu_route_id) - LENGTH(REPLACE(occu_route_id, ',', '')) + 1 AS routes_count from bmwregistration b , direct_inward di,routedetails d,division_data_entity dv,occupier_extra_details ed,category_data_entity c where b.cust_no=substring(di.barcode,5,4) and b.occupier_id=d.hce_id and b.occu_division=dv.div_id and b.occupier_id=ed.occupier_id and b.occu_category = c.cat_id $occurouteidcondition $categorycondition $divicondition $categorygroupcon $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $undertakingcondition $datecon group by substring(di.barcode,5,4), machine_id, collectiondate;");
			//   echo "select COUNT(DISTINCT CONCAT(machine_id, collectiondate)) AS actual_visits,occu_name, cust_code,GROUP_CONCAT(DISTINCT r.route_name) AS route_name,b.occupier_id, occu_route_id, cust_no, count(*)as actual_visits1,COUNT(DISTINCT CASE WHEN r.route_name LIKE CONCAT('%', DAYNAME('$from_date'), '%') THEN r.route_master_id END) AS routes_count from bmwregistration b , direct_inward di,routedetails d,routemaster r,division_data_entity dv,occupier_extra_details ed,category_data_entity c where b.cust_no=substring(di.barcode,5,4) and b.occupier_id=d.hce_id and FIND_IN_SET(r.route_master_id, b.occu_route_id) and b.occu_division=dv.div_id and b.occupier_id=ed.occupier_id and b.occu_category = c.cat_id $occurouteidcondition $categorycondition $divicondition $categorygroupcon $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $undertakingcondition $datecon group by substring(di.barcode,5,4), machine_id, collectiondate;";
			// echo "select COUNT(DISTINCT CONCAT(machine_id, collectiondate)) AS actual_visits,occu_name, cust_code,GROUP_CONCAT(DISTINCT r.route_name) AS route_name,b.occupier_id, occu_route_id, cust_no,COUNT(DISTINCT CASE WHEN r.route_name LIKE CONCAT('%', DAYNAME('$from_date'), '%') THEN r.route_master_id END) AS routes_count from bmwregistration b , direct_inward di,routedetails d,routemaster r,division_data_entity dv,occupier_extra_details ed,category_data_entity c where b.cust_no=substring(di.barcode,5,4) and b.occupier_id=d.hce_id and FIND_IN_SET(r.route_master_id, b.occu_route_id) and b.occu_division=dv.div_id and b.occupier_id=ed.occupier_id and b.occu_category = c.cat_id $occurouteidcondition $categorycondition $divicondition $categorygroupcon $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $undertakingcondition $datecon $waste_status_con group by substring(di.barcode,5,4), machine_id, collectiondate;";
			$query = $this->db->query("select COUNT(DISTINCT CONCAT(machine_id, collectiondate)) AS actual_visits,occu_name, cust_code,GROUP_CONCAT(DISTINCT r.route_name) AS route_name,b.occupier_id, occu_route_id, cust_no,COUNT(DISTINCT CASE WHEN r.route_name LIKE CONCAT('%', DAYNAME('$from_date'), '%') THEN r.route_master_id END) AS routes_count from bmwregistration b , direct_inward di,routedetails d,routemaster r,division_data_entity dv,occupier_extra_details ed,category_data_entity c where b.cust_no=substring(di.barcode,5,4) and b.occupier_id=d.hce_id and FIND_IN_SET(r.route_master_id, b.occu_route_id) and b.occu_division=dv.div_id and b.occupier_id=ed.occupier_id and b.occu_category = c.cat_id $occurouteidcondition $categorycondition $divicondition $categorygroupcon $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $undertakingcondition $datecon $waste_status_con group by substring(di.barcode,5,4), machine_id, collectiondate;");
		
		} elseif ($status == 3)  //  Weekly no call
		{
			// echo "select one.* from (select COUNT(DISTINCT CONCAT(machine_id, collectiondate)) AS actual_visits,occu_name, cust_code,b.occupier_id, occu_route_id, cust_no, count(*)as actual_visits1,LENGTH(occu_route_id) - LENGTH(REPLACE(occu_route_id, ',', '')) + 1 AS routes_count from bmwregistration b , direct_inward di,routedetails d,division_data_entity dv,occupier_extra_details ed,category_data_entity c where b.cust_no=substring(di.barcode,5,4) and b.occupier_id=d.hce_id and b.occu_division=dv.div_id and b.occupier_id=ed.occupier_id and b.occu_category = c.cat_id $occurouteidcondition $categorycondition $divicondition $categorygroupcon $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $undertakingcondition $datecon group by substring(di.barcode,5,4), machine_id) as one left join (select occu_name, cust_code,b.occupier_id, occu_route_id from bmwregistration b , direct_inward di,routedetails d,division_data_entity dv,occupier_extra_details ed,category_data_entity c where b.cust_no=substring(di.barcode,5,4) and b.occupier_id=d.hce_id and b.occu_division=dv.div_id and b.occupier_id=ed.occupier_id and b.occu_category = c.cat_id $occurouteidcondition $categorycondition $divicondition $categorygroupcon $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $undertakingcondition $datecon group by substring(di.barcode,5,4), machine_id, collectiondate)as two on one.occupier_id=two.occupier_id";
			// $query = $this->db->query("select COUNT(DISTINCT CONCAT(machine_id, collectiondate)) AS actual_visits,occu_name, cust_code,b.occupier_id, occu_route_id, cust_no, count(*)as actual_visits,LENGTH(occu_route_id) - LENGTH(REPLACE(occu_route_id, ',', '')) + 1 AS routes_count from bmwregistration b , direct_inward di,routedetails d,division_data_entity dv,occupier_extra_details ed,category_data_entity c where b.cust_no=substring(di.barcode,5,4) and b.occupier_id=d.hce_id and b.occu_division=dv.div_id and b.occupier_id=ed.occupier_id and b.occu_category = c.cat_id $occurouteidcondition $categorycondition $divicondition $categorygroupcon $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $undertakingcondition $datecon group by substring(di.barcode,5,4), machine_id, collectiondate;");
			$query = $this->db->query("select one.* from (select machine_id,substring(di.barcode,5,4) as barcode,COUNT(DISTINCT CONCAT(machine_id, collectiondate)) AS actual_visits,occu_name, cust_code,b.occupier_id, occu_route_id, cust_no, count(*)as actual_visits1,LENGTH(occu_route_id) - LENGTH(REPLACE(occu_route_id, ',', '')) + 1 AS routes_count from bmwregistration b , direct_inward di,routedetails d,division_data_entity dv,occupier_extra_details ed,category_data_entity c where b.cust_no=substring(di.barcode,5,4) and b.occupier_id=d.hce_id and b.occu_division=dv.div_id and b.occupier_id=ed.occupier_id and b.occu_category = c.cat_id $occurouteidcondition $categorycondition $divicondition $categorygroupcon $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $undertakingcondition $datecon $waste_status_con  group by occupier_id) as one left join (select occu_name, cust_code,b.occupier_id, occu_route_id from bmwregistration b , direct_inward di,routedetails d,division_data_entity dv,occupier_extra_details ed,category_data_entity c where b.cust_no=substring(di.barcode,5,4) and b.occupier_id=d.hce_id and b.occu_division=dv.div_id and b.occupier_id=ed.occupier_id and b.occu_category = c.cat_id $occurouteidcondition $categorycondition $divicondition $categorygroupcon $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $undertakingcondition $datecon $waste_status_con group by substring(di.barcode,5,4), machine_id, collectiondate)as two on one.occupier_id=two.occupier_id group by one.occupier_id;");
		} elseif ($status == 4)  // No Waste
		{
			$query = $this->db->query("select cust_code, b.occupier_id, occu_name, occu_route_id, 'Z' as status, CollectionDate as datevalue,count(*)as actual_visits,LENGTH(occu_route_id) - LENGTH(REPLACE(occu_route_id, ',', '')) + 1 AS routes_count,'0' as yellow_weight,'0' as yellow_count,'0' as red_weight,'0' as red_count,'0' as white_weight,'0' as white_count,'0' as blue_weight,'0' as blue_count,'0' as total_count,'0' as total_weight from direct_inward di, bmwregistration b,routedetails d,division_data_entity dv, category_data_entity c, occupier_extra_details ed where substr(di.barcode,5,4)=b.cust_no and b.occupier_id=d.hce_id and b.occu_division=dv.div_id and c.cat_id=occu_category and b.occupier_id=ed.occupier_id $occurouteidcondition $categorycondition $divicondition $categorygroupcon $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $undertakingcondition and collectiondate between '$from_date' and '$to_date' and (substr(di.barcode,10,6)='Z00000' or (substr(di.barcode,10,1)='Q' and di.weight=0 ) or (substr(di.barcode,10,1)='0' and di.weight=0 )) group by substring(di.barcode,5,4),machine_id, datevalue order by cust_code,datevalue asc");
		} else  // HCF closed
		{
			$query = $this->db->query("select cust_code, b.occupier_id, occu_name, occu_route_id, 'X' as status, CollectionDate as datevalue,count(*)as actual_visits,LENGTH(occu_route_id) - LENGTH(REPLACE(occu_route_id, ',', '')) + 1 AS routes_count,'0' as yellow_weight,'0' as yellow_count,'0' as red_weight,'0' as red_count,'0' as white_weight,'0' as white_count,'0' as blue_weight,'0' as blue_count,'0' as total_count,'0' as total_weight from direct_inward di, bmwregistration b,routedetails d,division_data_entity dv, category_data_entity c, occupier_extra_details ed where substr(di.barcode,5,4)=b.cust_no and b.occupier_id=d.hce_id and b.occu_division=dv.div_id and c.cat_id=occu_category and b.occupier_id=ed.occupier_id $occurouteidcondition $categorycondition $divicondition $categorygroupcon $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $undertakingcondition and collectiondate between '2026-01-28' and '2026-01-28' and substr(di.barcode,10,6)='X00000' group by substring(di.barcode,5,4),machine_id, datevalue order by cust_code,datevalue asc");
		}

		return $query->result();
	}

	function get_no_call_data_records()
	{
		date_default_timezone_set('Asia/Kolkata');
		$from = date('Y-m-d', strtotime($this->input->post('from')));
		$to = date('Y-m-d', strtotime($this->input->post('to')));
		$divi = $this->input->post('division');
		$category = $this->input->post('category');
		$occu_route_id = $this->input->post('occu_route_id');
		$status = $this->input->post('status1');
		$waste_status = $this->input->post('waste_status1');
		$occu_ward = $this->input->post('occu_ward');
		$mpcb_zone = $this->input->post('mpcb_zone');
		$zone = $this->input->post('zone');
		$occu_area = $this->input->post('city');
		$occu_location_id = $this->input->post('occu_location_id');
		$category_group = $this->input->post('category_group');
		$undertaking = $this->input->post('undertaking');
		$from_date = $from;
		$to_date = $to;
		$waste_status = $this->input->post('waste_status');

		$occurouteidcondition = "";
		$datecon = "";
		$waste_status_con = "";
		$wardcondition = "";
		$mpcbzonecondition = "";
		$zonecondition = "";
		$citycondition = "";
		$loccondition = "";
		$divicondition = "";
		$categorycondition = "";
		$categorygroupcon = "";
		$undertakingcondition = "";

		if ($waste_status == 1) {
			$waste_status_con = "and (((substr(di.barcode,10,6)='Z00000' or substr(di.barcode,10,6)='X00000') or (substr(di.barcode,10,1)='Q' and di.weight=0 ) or (substr(di.barcode,10,1)='0' and di.weight=0 ))and di.status='No Waste')";
		} elseif ($waste_status == 2) {
			$waste_status_con = "and substr(di.barcode,10,6)='X00000' and di.status='Closed' and di.weight=0";
		} else
			$waste_status_con = "";
		if ($category_group != "")
			$categorygroupcon = "and c.master_cat_id=$category_group";
		else
			$categorygroupcon = "";

		if ($occu_route_id != "")
			$occurouteidcondition = "and d.route_master_id in($occu_route_id)";
		else
			$occurouteidcondition = "";
		if ($category != "")
			$categorycondition = "and b.occu_category='$category'";
		else
			$categorycondition = "";
		if ($divi != "")
			$divicondition = "and b.occu_division = $divi";
		else
			$divicondition = "";
		if ($occu_area != "")
			$citycondition = "and b.occu_area='$occu_area'";
		else
			$citycondition = "";
		if ($zone != "")
			$zonecondition = "and b.zone='$zone'";
		else
			$zonecondition = "";
		if ($mpcb_zone != "")
			$mpcbzonecondition = "and b.mpcb_zone='$mpcb_zone'";
		else
			$mpcbzonecondition = "";
		if ($occu_ward != "")
			$wardcondition = "and dv.occu_ward = '$occu_ward'";
		else
			$wardcondition = "";
		if ($occu_location_id != "")
			$loccondition = "and occu_location_id='$occu_location_id'";
		else
			$loccondition = "";
		if ($undertaking != "")
			$undertakingcondition = "and ed.undertaking='$undertaking'";
		else
			$undertakingcondition = "";

		if ($status == 2) {

			$datecon = "and collectiondate between '$from_date' and '$from_date'";
		} elseif ($status == 3) {
			$datecon = "and collectiondate between '$from_date' and '$to_date'";
		}


		if ($status == 1) //No Call
		{
			$query = $this->db->query("select stop_name, cust_no, occupier_id,occu_name,cust_code,dv.name as city_name,c.category_name,r.route_name from routedetails d, bmwregistration b,division_data_entity dv, category_data_entity c, routemaster r where d.hce_id=b.occupier_id and b.occu_division=dv.div_id and b.occu_category=c.cat_id and d.route_master_id = r.route_master_id  and d.route_master_id='$occu_route_id'  $occurouteidcondition $categorycondition $divicondition $categorygroupcon $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $undertakingcondition and cust_no not in(select distinct(substr(barcode,5,4)) from direct_inward where collectiondate in (select route_date from route_details where route_master_id='$occu_route_id' and route_date between '$from_date' and '$to_date'))");
		} elseif ($status == 2)  // Daily No Call 
		{
			$query = $this->db->query("select COUNT(DISTINCT CONCAT(machine_id, collectiondate)) AS actual_visits,occu_name, cust_code,GROUP_CONCAT(DISTINCT r.route_name) AS route_name,b.occupier_id, occu_route_id, cust_no,COUNT(DISTINCT CASE WHEN r.route_name LIKE CONCAT('%', DAYNAME('$from_date'), '%') THEN r.route_master_id END) AS routes_count from bmwregistration b , direct_inward di,routedetails d,routemaster r,division_data_entity dv,occupier_extra_details ed,category_data_entity c where b.cust_no=substring(di.barcode,5,4) and b.occupier_id=d.hce_id and FIND_IN_SET(r.route_master_id, b.occu_route_id) and b.occu_division=dv.div_id and b.occupier_id=ed.occupier_id and b.occu_category = c.cat_id $occurouteidcondition $categorycondition $divicondition $categorygroupcon $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $undertakingcondition $datecon $waste_status_con  group by substring(di.barcode,5,4), machine_id, collectiondate;");
		} elseif ($status == 3)  //  Weekly no call
		{
			$query = $this->db->query("select one.* from (select machine_id,substring(di.barcode,5,4) as barcode,COUNT(DISTINCT CONCAT(machine_id, collectiondate)) AS actual_visits,occu_name, cust_code,b.occupier_id, occu_route_id, cust_no, count(*)as actual_visits1,LENGTH(occu_route_id) - LENGTH(REPLACE(occu_route_id, ',', '')) + 1 AS routes_count from bmwregistration b , direct_inward di,routedetails d,division_data_entity dv,occupier_extra_details ed,category_data_entity c where b.cust_no=substring(di.barcode,5,4) and b.occupier_id=d.hce_id and b.occu_division=dv.div_id and b.occupier_id=ed.occupier_id and b.occu_category = c.cat_id $occurouteidcondition $categorycondition $divicondition $categorygroupcon $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $undertakingcondition $datecon $waste_status_con  group by occupier_id) as one left join (select occu_name, cust_code,b.occupier_id, occu_route_id from bmwregistration b , direct_inward di,routedetails d,division_data_entity dv,occupier_extra_details ed,category_data_entity c where b.cust_no=substring(di.barcode,5,4) and b.occupier_id=d.hce_id and b.occu_division=dv.div_id and b.occupier_id=ed.occupier_id and b.occu_category = c.cat_id $occurouteidcondition $categorycondition $divicondition $categorygroupcon $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $undertakingcondition $datecon $waste_status_con group by substring(di.barcode,5,4), machine_id, collectiondate)as two on one.occupier_id=two.occupier_id group by one.occupier_id;");
		} elseif ($status == 4)  // No Waste
		{
			$query = $this->db->query("select cust_code, b.occupier_id, occu_name, occu_route_id, 'Z' as status, CollectionDate as datevalue,count(*)as actual_visits,LENGTH(occu_route_id) - LENGTH(REPLACE(occu_route_id, ',', '')) + 1 AS routes_count,'0' as yellow_weight,'0' as yellow_count,'0' as red_weight,'0' as red_count,'0' as white_weight,'0' as white_count,'0' as blue_weight,'0' as blue_count,'0' as total_count,'0' as total_weight from direct_inward di, bmwregistration b,routedetails d,division_data_entity dv, category_data_entity c, occupier_extra_details ed where substr(di.barcode,5,4)=b.cust_no and b.occupier_id=d.hce_id and b.occu_division=dv.div_id and c.cat_id=occu_category and b.occupier_id=ed.occupier_id $occurouteidcondition $categorycondition $divicondition $categorygroupcon $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $undertakingcondition and collectiondate between '$from_date' and '$to_date' and (substr(di.barcode,10,6)='Z00000' or (substr(di.barcode,10,1)='Q' and di.weight=0 ) or (substr(di.barcode,10,1)='0' and di.weight=0 )) group by substring(di.barcode,5,4),machine_id, datevalue order by cust_code,datevalue asc");
		} else  // HCF closed
		{
			$query = $this->db->query("select cust_code, b.occupier_id, occu_name, occu_route_id, 'X' as status, CollectionDate as datevalue,count(*)as actual_visits,LENGTH(occu_route_id) - LENGTH(REPLACE(occu_route_id, ',', '')) + 1 AS routes_count,'0' as yellow_weight,'0' as yellow_count,'0' as red_weight,'0' as red_count,'0' as white_weight,'0' as white_count,'0' as blue_weight,'0' as blue_count,'0' as total_count,'0' as total_weight from direct_inward di, bmwregistration b,routedetails d,division_data_entity dv, category_data_entity c, occupier_extra_details ed where substr(di.barcode,5,4)=b.cust_no and b.occupier_id=d.hce_id and b.occu_division=dv.div_id and c.cat_id=occu_category and b.occupier_id=ed.occupier_id $occurouteidcondition $categorycondition $divicondition $categorygroupcon $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $undertakingcondition and collectiondate between '2026-01-28' and '2026-01-28' and substr(di.barcode,10,6)='X00000' group by substring(di.barcode,5,4),machine_id, datevalue order by cust_code,datevalue asc");
		}
		return $query->result();
	}

	//waste collection details get_waste_collection_no_call_report

	function get_waste_collection_no_call_report()
	{
		date_default_timezone_set('Asia/Kolkata');

		$from_date = date('Y-m-d', strtotime($this->input->post('from')));
		$to_date = date('Y-m-d', strtotime($this->input->post('to')));
		$weight = $this->input->post('weight');
		 $status = $this->input->post('status');
		$occupier_id = $this->input->post('occupier_id');
		$category_group = $this->input->post('category_group');
		$covid_status = $this->input->post('covid');
		$occu_ward = $this->input->post('occu_ward');
		$zone = $this->input->post('zone');
		$mpcb_zone = $this->input->post('mpcb_zone');
		$occu_area = $this->input->post('city');
		$occu_location_id = $this->input->post('occu_location_id');
		$divi = $this->input->post('division');
		$category = $this->input->post('category');
		$vehicle_frequency = $this->input->post('vehicle_frequency');
		$undertaking = $this->input->post('undertaking');
		// echo $occu_route_id = implode(',', $this->input->post('occu_route_id'));
		$occu_route_id = $this->input->post('occu_route_id');

		$covidCondition = "";
		$cat_group_condition = "";
		$wardcondition = "";
		$zonecondition = "";
		$mpcbzonecondition = "";
		$citycondition = "";
		$loccondition = "";
		$divicondition = "";
		$categorycondition = "";
		$vehiclefrequencycondition = "";
		$undertakingcondition = "";
		$occurouteidcondition = "";
		$occupiercondition = "";

		if ($category_group != "")
			$cat_group_condition = "and c.master_cat_id=$category_group";
		else
			$cat_group_condition = "";

		if ($category != "")
			$categorycondition = "and r.occu_category='$category'";
		else
			$categorycondition = "";
		if ($occu_area != "")
			$citycondition = "and r.occu_area='$occu_area'";
		else
			$citycondition = "";
		if ($zone != "")
			$zonecondition = "and r.zone='$zone'";
		else
			$zonecondition = "";
		if ($mpcb_zone != "")
			$mpcbzonecondition = "and r.mpcb_zone='$mpcb_zone'";
		else
			$mpcbzonecondition = "";
		if ($occu_ward != "")
			$wardcondition = "and r.occu_ward = '$occu_ward'";
		else
			$wardcondition = "";
		if ($occu_location_id != "")
			$loccondition = "and occu_location_id='$occu_location_id'";
		else
			$loccondition = "";
		if ($vehicle_frequency != "")
			$vehiclefrequencycondition = "and r.vehicle_frequency='$vehicle_frequency'";
		else
			$vehiclefrequencycondition = "";

		if ($undertaking != "")
			$undertakingcondition = "and ed.undertaking='$undertaking'";
		else
			$undertakingcondition = "";

		if ($occu_route_id != "")
			$occurouteidcondition = "and find_in_set($occu_route_id,r.occu_route_id)";

		else
			$occurouteidcondition = "";
		if ($divi != "")
			$divicondition = "and r.occu_division = $divi";
		else
			$divicondition = "";
		if ($occupier_id != "")
			$occupiercondition = "and r.occupier_id='$occupier_id'";
		else
			$occupiercondition = "";

		if ($covid_status == 'ALL')
			$covidCondition = "";

		if ($covid_status == 'OC')
			$covidCondition = "and CreatedByID= 9 ";

		if ($covid_status == 'EC')
			$covidCondition = "and (CreatedByID=0 OR CreatedByID is null)";
		// if ($weight == 0) {
		// 	$query = $this->db->query("select c.category_name, cust_code,d.occupier_id,occu_name,r.beds_count,d.VehicleID ,CollectionDate as datevalue, SUM(IF(InwardType ='Y',weight,0))
		// 	AS yellow_weight, sum(IF(InwardType ='Y',NoOfBags,0)) as yellow_count, SUM(IF(InwardType ='R',weight,0)) AS red_weight, sum(IF(InwardType ='R',NoOfBags,0)) as red_count,
		// 	SUM(IF(InwardType ='W',weight,0)) AS white_weight, sum(IF(InwardType ='W',NoOfBags,0)) as white_count,  SUM(IF(InwardType ='B',weight,0)) AS blue_weight,sum(IF(InwardType ='B',NoOfBags,0)) as blue_count,((IF(InwardType ='Y',NoOfBags,0))+sum(IF(InwardType ='R',NoOfBags,0))+sum(IF(InwardType ='W',NoOfBags,0))+sum(IF(InwardType ='B',NoOfBags,0))) as total_count,(SUM(IF(InwardType ='Y',weight,0))+SUM(IF(InwardType ='R',weight,0))+SUM(IF(InwardType ='B',weight,0))+SUM(IF(InwardType ='W',weight,0))) as total_weight from daily_waste_collection d use index(dw_collection_date_index), bmwregistration r, category_data_entity c, occupier_extra_details ed, division_data_entity dv where r.occu_category=c.cat_id and r.occupier_id=d.occupier_id and r.occupier_id=ed.occupier_id and r.occu_division=dv.div_id  $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $vehiclefrequencycondition
		// 	$occurouteidcondition $undertakingcondition $covidCondition and CollectionDate between '$from_date' and '$to_date' group by occupier_id order by cust_code");
		// 	return $query->result();
		// } else {
		// 	$query = $this->db->query("select c.category_name, cust_code,r.occupier_id,occu_name,r.beds_count from bmwregistration r, category_data_entity c, occupier_extra_details ed, division_data_entity dv  where r.occu_category=c.cat_id and r.occupier_id=ed.occupier_id and r.occu_division=dv.div_id $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $vehiclefrequencycondition
		// 		$occurouteidcondition $undertakingcondition and r.occupier_id not in(select occupier_id from daily_waste_collection use index(dw_collection_date_index) where CollectionDate between '$from_date' and '$to_date') group by r.occupier_id order by cust_code");

		if ($status == 1) //waste available
		{
			// $query = $this->db->query("select '' as latitude,'' as longitude,d.CollectionTime,d.barcode,c.master_cat_id,c.category_name, cust_code,d.occupier_id,occu_name,occu_route_id,r.beds_count,d.VehicleID,'A' as status ,CollectionDate as datevalue, SUM(IF(InwardType ='Y',weight,0)) AS yellow_weight, sum(IF(InwardType ='Y',NoOfBags,0)) as yellow_count, SUM(IF(InwardType ='R',weight,0)) AS red_weight, sum(IF(InwardType ='R',NoOfBags,0)) as red_count, SUM(IF(InwardType ='W',weight,0)) AS white_weight, sum(IF(InwardType ='W',NoOfBags,0)) as white_count,  SUM(IF(InwardType ='B',weight,0)) AS blue_weight,sum(IF(InwardType ='B',NoOfBags,0)) as blue_count,((IF(InwardType ='Y',NoOfBags,0))+sum(IF(InwardType ='R',NoOfBags,0))+sum(IF(InwardType ='W',NoOfBags,0))+sum(IF(InwardType ='B',NoOfBags,0))) as total_count,(SUM(IF(InwardType ='Y',weight,0))+SUM(IF(InwardType ='R',weight,0))+SUM(IF(InwardType ='B',weight,0))+SUM(IF(InwardType ='W',weight,0))) as total_weight from daily_waste_collection d use index(dw_collection_date_index), bmwregistration r, category_data_entity c, occupier_extra_details ed,
			// division_data_entity dv where r.occu_category=c.cat_id and r.occupier_id=d.occupier_id and r.occupier_id=ed.occupier_id and r.occu_division=dv.div_id and d.weight>0 $occurouteidcondition $wardcondition $categorycondition $citycondition $zonecondition $mpcbzonecondition $divicondition $loccondition $undertakingcondition $vehiclefrequencycondition $occupiercondition $cat_group_condition and CollectionDate between '$from_date' and '$to_date' and substr(d.barcode,10,1)!='Q' group by occupier_id,datevalue order by datevalue asc");
			$query = $this->db->query("select two.latitude,two.longitude,one.* from(select d.CollectionTime,d.barcode,c.master_cat_id,c.category_name, cust_code,d.occupier_id,occu_name,occu_route_id,r.beds_count,d.VehicleID,'A' as status ,CollectionDate as datevalue, SUM(IF(InwardType ='Y',weight,0)) AS yellow_weight, sum(IF(InwardType='Y',NoOfBags,0)) as yellow_count, SUM(IF(InwardType ='R',weight,0)) AS red_weight, sum(IF(InwardType ='R',NoOfBags,0)) as red_count, SUM(IF(InwardType ='W',weight,0))AS white_weight, sum(IF(InwardType ='W',NoOfBags,0)) as white_count, SUM(IF(InwardType ='B',weight,0)) AS blue_weight,sum(IF(InwardType ='B',NoOfBags,0)) as blue_count,(sum(IF(InwardType ='Y',NoOfBags,0))+sum(IF(InwardType ='R',NoOfBags,0))+sum(IF(InwardType ='W',NoOfBags,0))+sum(IF(InwardType ='B',NoOfBags,0))) as total_count,(SUM(IF(InwardType ='Y',weight,0))+SUM(IF(InwardType ='R',weight,0))+SUM(IF(InwardType ='B',weight,0))+SUM(IF(InwardType ='W',weight,0))) as total_weight, sum(weight)as actual_weight from daily_waste_collection d use index(dw_collection_date_index), bmwregistration r, category_data_entity c, occupier_extra_details ed, division_data_entity dv where r.occu_category=c.cat_id and r.occupier_id=d.occupier_id and r.occupier_id=ed.occupier_id and r.occu_division=dv.div_id and d.weight>0 $occurouteidcondition $wardcondition $categorycondition $citycondition $zonecondition $mpcbzonecondition $divicondition $loccondition $undertakingcondition $vehiclefrequencycondition $occupiercondition $cat_group_condition and CollectionDate between '$from_date' and '$to_date' and substr(d.barcode,10,1)!='Q' group by occupier_id,datevalue order by datevalue asc)as one left join (select latitude,longitude,barcode,collectiondate,machine_id from direct_inward)as two on SUBSTR(one.barcode, 1, 9) = SUBSTR(two.barcode, 1, 9) and one.datevalue=two.collectiondate group by occupier_id,one.datevalue order by one.datevalue asc");
		} elseif ($status == 2) // no waste
		{

			// $query = $this->db->query("select d.barcode,c.category_name, cust_code, occupier_id, occu_name, occu_route_id,beds_count, machine_id as vehicle_id, 'Z' as status, CollectionDate as datevalue,'0' as yellow_weight,'0' as yellow_count,'0' as red_weight,'0' as red_count,'0' as white_weight,'0' as white_count,'0' as blue_weight,'0' as blue_count,'0' as total_count,'0' as total_weight from direct_inward d, bmwregistration r, category_data_entity c where substr(d.barcode,5,4)=r.cust_no and c.cat_id=occu_category and collectiondate between '$from_date' and '$to_date' and (substr(d.barcode,10,6)='Z00000' or (substr(d.barcode,10,1)='Q' and d.weight=0 ) or (substr(d.barcode,10,1)='0' and d.weight=0 )) $occurouteidcondition $wardcondition $categorycondition $citycondition $zonecondition $mpcbzonecondition $divicondition $loccondition $undertakingcondition $vehiclefrequencycondition $occupiercondition group by cust_no, datevalue order by cust_code,datevalue desc");
			// $query = $this->db->query("select d.latitude,d.longitude,d.collectiontime as CollectionTime,d.barcode,c.master_cat_id,c.category_name, cust_code, r.occupier_id, occu_name, occu_route_id,beds_count, machine_id as vehicle_id, 'Z' as status, CollectionDate as datevalue,'0' as yellow_weight,'0' as yellow_count,'0' as red_weight,'0' as red_count,'0' as white_weight,'0' as white_count,'0' as blue_weight,'0' as blue_count,'0' as total_count,'0' as total_weight from direct_inward d, bmwregistration r, category_data_entity c, occupier_extra_details ed where substr(d.barcode,5,4)=r.cust_no and c.cat_id=occu_category and r.occupier_id=ed.occupier_id and collectiondate between '$from_date' and '$to_date' and (substr(d.barcode,10,6)='Z00000' or (substr(d.barcode,10,1)='Q' and d.weight=0 ) or (substr(d.barcode,10,1)='0' and d.weight=0 )) $occurouteidcondition $wardcondition $categorycondition $citycondition $zonecondition $mpcbzonecondition $divicondition $loccondition $undertakingcondition $vehiclefrequencycondition $occupiercondition $cat_group_condition group by cust_no, datevalue order by cust_code,datevalue asc");
			$query = $this->db->query("select d.latitude,d.longitude,d.collectiontime as CollectionTime,d.barcode,c.master_cat_id,c.category_name, cust_code, r.occupier_id, occu_name, occu_route_id,beds_count, machine_id as vehicle_id, 'Z' as status, CollectionDate as datevalue,'0' as yellow_weight,'0' as yellow_count,'0' as red_weight,'0' as red_count,'0' as white_weight,'0' as white_count,'0' as blue_weight,'0' as blue_count,'0' as total_count,'0' as total_weight from direct_inward d, bmwregistration r, category_data_entity c, occupier_extra_details ed where substr(d.barcode,5,4)=r.cust_no and c.cat_id=occu_category and r.occupier_id=ed.occupier_id and collectiondate between '$from_date' and '$to_date' and ((((substr(d.barcode,10,6)='Z00000') or (substr(d.barcode,10,6)='X00000') and d.status='No Waste') or (substr(d.barcode,10,1)='Q' and d.weight=0 ) or (substr(d.barcode,10,1)='0' and d.weight=0 ))) $occurouteidcondition $wardcondition $categorycondition $citycondition $zonecondition $mpcbzonecondition $divicondition $loccondition $undertakingcondition $vehiclefrequencycondition $occupiercondition $cat_group_condition group by cust_no, datevalue order by cust_code,datevalue asc");
		} elseif ($status == 3)  //Closed
		{
			// $query = $this->db->query("select d.barcode,c.category_name, cust_code, occupier_id, occu_name,occu_route_id, beds_count, machine_id as vehicle_id, 'X' as status, CollectionDate as datevalue,'0' as yellow_weight,'0' as yellow_count,'0' as red_weight,'0' as red_count,'0' as white_weight,'0' as white_count,'0' as blue_weight,'0' as blue_count,'0' as total_count,'0' as total_weight from direct_inward d, bmwregistration r, category_data_entity c where substr(d.barcode,5,4)=r.cust_no and c.cat_id=occu_category $occurouteidcondition $wardcondition $categorycondition $citycondition $zonecondition $mpcbzonecondition $divicondition $loccondition $undertakingcondition $vehiclefrequencycondition $occupiercondition and CollectionDate between '$from_date' and '$to_date' and substr(d.barcode,10,6)='X00000' group by cust_no, datevalue order by datevalue");
			// $query = $this->db->query("select d.latitude,d.longitude,d.collectiontime as CollectionTime,d.barcode,c.master_cat_id,c.category_name, cust_code, r.occupier_id, occu_name,occu_route_id, beds_count, machine_id as vehicle_id, 'X' as status, CollectionDate as datevalue,'0' as yellow_weight,'0' as yellow_count,'0' as red_weight,'0' as red_count,'0' as white_weight,'0' as white_count,'0' as blue_weight,'0' as blue_count,'0' as total_count,'0' as total_weight from direct_inward d, bmwregistration r, category_data_entity c, occupier_extra_details ed where substr(d.barcode,5,4)=r.cust_no and c.cat_id=r.occu_category and r.occupier_id=ed.occupier_id $occurouteidcondition $wardcondition $categorycondition $citycondition $zonecondition $mpcbzonecondition $divicondition $loccondition $undertakingcondition $vehiclefrequencycondition $occupiercondition $cat_group_condition and CollectionDate between '$from_date' and '$to_date' and substr(d.barcode,10,6)='X00000' and d.weight=0 group by cust_no, datevalue order by datevalue asc");
			$query = $this->db->query("select d.latitude,d.longitude,d.collectiontime as CollectionTime,d.barcode,c.master_cat_id,c.category_name, cust_code, r.occupier_id, occu_name,occu_route_id, beds_count, machine_id as vehicle_id, 'X' as status, CollectionDate as datevalue,'0' as yellow_weight,'0' as yellow_count,'0' as red_weight,'0' as red_count,'0' as white_weight,'0' as white_count,'0' as blue_weight,'0' as blue_count,'0' as total_count,'0' as total_weight from direct_inward d, bmwregistration r, category_data_entity c, occupier_extra_details ed where substr(d.barcode,5,4)=r.cust_no and c.cat_id=r.occu_category and r.occupier_id=ed.occupier_id $occurouteidcondition $wardcondition $categorycondition $citycondition $zonecondition $mpcbzonecondition $divicondition $loccondition $undertakingcondition $vehiclefrequencycondition $occupiercondition $cat_group_condition and CollectionDate between '$from_date' and '$to_date' and substr(d.barcode,10,6)='X00000' and (d.status = 'Closed' OR d.status = '') and d.weight=0 group by cust_no, datevalue order by datevalue asc");
		} else  //all
		{
			//and substr(d.barcode,10,1)!='Q'

			// 		$query = $this->db->query("select two.latitude,two.longitude,one.* from(select d.CollectionTime,d.barcode,c.master_cat_id,c.category_name, cust_code,d.occupier_id,occu_name,occu_route_id,r.beds_count,d.VehicleID,'A' as status ,CollectionDate as datevalue, SUM(IF(InwardType ='Y',weight,0)) AS yellow_weight, sum(IF(InwardType='Y',NoOfBags,0)) as yellow_count, SUM(IF(InwardType ='R',weight,0)) AS red_weight, sum(IF(InwardType ='R',NoOfBags,0)) as red_count, SUM(IF(InwardType ='W',weight,0))AS white_weight, sum(IF(InwardType ='W',NoOfBags,0)) as white_count, SUM(IF(InwardType ='B',weight,0)) AS blue_weight,sum(IF(InwardType ='B',NoOfBags,0)) as blue_count,(sum(IF(InwardType ='Y',NoOfBags,0))+sum(IF(InwardType ='R',NoOfBags,0))+sum(IF(InwardType ='W',NoOfBags,0))+sum(IF(InwardType ='B',NoOfBags,0))) as total_count,(SUM(IF(InwardType ='Y',weight,0))+SUM(IF(InwardType ='R',weight,0))+SUM(IF(InwardType ='B',weight,0))+SUM(IF(InwardType ='W',weight,0))) as total_weight,sum(weight)as actual_weight from daily_waste_collection d use index(dw_collection_date_index), bmwregistration r, category_data_entity c, occupier_extra_details ed, division_data_entity dv where r.occu_category=c.cat_id and r.occupier_id=d.occupier_id and r.occupier_id=ed.occupier_id and r.occu_division=dv.div_id and d.weight>0 $occurouteidcondition $wardcondition $categorycondition $citycondition $zonecondition $mpcbzonecondition $divicondition $loccondition $undertakingcondition $vehiclefrequencycondition $occupiercondition $cat_group_condition and CollectionDate between '$from_date' and '$to_date' and substr(d.barcode,10,1)!='Q'  group by occupier_id,datevalue order by datevalue asc)as one left join (select latitude,longitude,barcode,collectiondate,machine_id from direct_inward)as two on SUBSTR(one.barcode, 1, 9) = SUBSTR(two.barcode, 1, 9) and one.datevalue=two.collectiondate group by one.occupier_id,one.datevalue
			// UNION select d.latitude,d.longitude,d.collectiontime as CollectionTime,d.barcode,c.master_cat_id,c.category_name, cust_code, r.occupier_id, occu_name,occu_route_id, beds_count, machine_id as vehicle_id, 'X' as status, CollectionDate as datevalue,'0' as yellow_weight,'0' as yellow_count,'0' as red_weight,'0' as red_count,'0' as white_weight,'0' as white_count,'0' as blue_weight,'0' as blue_count,'0' as total_count,'0' as total_weight, '' as actual_weight from direct_inward d, bmwregistration r, category_data_entity c, occupier_extra_details ed where substr(d.barcode,5,4)=r.cust_no and c.cat_id=r.occu_category and r.occupier_id=ed.occupier_id $occurouteidcondition $wardcondition $categorycondition $citycondition $zonecondition $mpcbzonecondition $divicondition $loccondition $undertakingcondition $vehiclefrequencycondition $occupiercondition $cat_group_condition and CollectionDate between '$from_date' and '$to_date' and substr(d.barcode,10,6)='X00000' and d.weight=0 group by cust_no, datevalue   
			// UNION select d.latitude,d.longitude,d.collectiontime as CollectionTime,d.barcode,c.master_cat_id,c.category_name, cust_code, r.occupier_id, occu_name, occu_route_id,beds_count, machine_id as vehicle_id, 'Z' as status, CollectionDate as datevalue,'0' as yellow_weight,'0' as yellow_count,'0' as red_weight,'0' as red_count,'0' as white_weight,'0' as white_count,'0' as blue_weight,'0' as blue_count,'0' as total_count,'0' as total_weight, '' as actual_weight from direct_inward d, bmwregistration r, category_data_entity c, occupier_extra_details ed where substr(d.barcode,5,4)=r.cust_no and c.cat_id=occu_category and r.occupier_id=ed.occupier_id and collectiondate between '$from_date' and '$to_date' and (substr(d.barcode,10,6)='Z00000' or (substr(d.barcode,10,1)='Q' and d.weight=0 ) or (substr(d.barcode,10,1)='0' and d.weight=0 )) $occurouteidcondition $wardcondition $categorycondition $citycondition $zonecondition $mpcbzonecondition $divicondition $loccondition $undertakingcondition $vehiclefrequencycondition $occupiercondition $cat_group_condition group by cust_no, datevalue order by cust_code,datevalue asc ");

			$query = $this->db->query("select two.latitude,two.longitude,one.* from(select d.CollectionTime,d.barcode,c.master_cat_id,c.category_name, cust_code,d.occupier_id,occu_name,occu_route_id,r.beds_count,d.VehicleID,'A' as status ,CollectionDate as datevalue, SUM(IF(InwardType ='Y',weight,0)) AS yellow_weight, sum(IF(InwardType='Y',NoOfBags,0)) as yellow_count, SUM(IF(InwardType ='R',weight,0)) AS red_weight, sum(IF(InwardType ='R',NoOfBags,0)) as red_count, SUM(IF(InwardType ='W',weight,0))AS white_weight, sum(IF(InwardType ='W',NoOfBags,0)) as white_count, SUM(IF(InwardType ='B',weight,0)) AS blue_weight,sum(IF(InwardType ='B',NoOfBags,0)) as blue_count,(sum(IF(InwardType ='Y',NoOfBags,0))+sum(IF(InwardType ='R',NoOfBags,0))+sum(IF(InwardType ='W',NoOfBags,0))+sum(IF(InwardType ='B',NoOfBags,0))) as total_count,(SUM(IF(InwardType ='Y',weight,0))+SUM(IF(InwardType ='R',weight,0))+SUM(IF(InwardType ='B',weight,0))+SUM(IF(InwardType ='W',weight,0))) as total_weight,sum(weight)as actual_weight from daily_waste_collection d use index(dw_collection_date_index), bmwregistration r, category_data_entity c, occupier_extra_details ed, division_data_entity dv where r.occu_category=c.cat_id and r.occupier_id=d.occupier_id and r.occupier_id=ed.occupier_id and r.occu_division=dv.div_id and d.weight>0 $occurouteidcondition $wardcondition $categorycondition $citycondition $zonecondition $mpcbzonecondition $divicondition $loccondition $undertakingcondition $vehiclefrequencycondition $occupiercondition $cat_group_condition and CollectionDate between '$from_date' and '$to_date' and substr(d.barcode,10,1)!='Q'  group by occupier_id,datevalue order by datevalue asc)as one left join (select latitude,longitude,barcode,collectiondate,machine_id from direct_inward)as two on SUBSTR(one.barcode, 1, 9) = SUBSTR(two.barcode, 1, 9) and one.datevalue=two.collectiondate group by one.occupier_id,one.datevalue
	UNION select d.latitude,d.longitude,d.collectiontime as CollectionTime,d.barcode,c.master_cat_id,c.category_name, cust_code, r.occupier_id, occu_name,occu_route_id, beds_count, machine_id as vehicle_id, 'X' as status, CollectionDate as datevalue,'0' as yellow_weight,'0' as yellow_count,'0' as red_weight,'0' as red_count,'0' as white_weight,'0' as white_count,'0' as blue_weight,'0' as blue_count,'0' as total_count,'0' as total_weight, '' as actual_weight from direct_inward d, bmwregistration r, category_data_entity c, occupier_extra_details ed where substr(d.barcode,5,4)=r.cust_no and c.cat_id=r.occu_category and r.occupier_id=ed.occupier_id $occurouteidcondition $wardcondition $categorycondition $citycondition $zonecondition $mpcbzonecondition $divicondition $loccondition $undertakingcondition $vehiclefrequencycondition $occupiercondition $cat_group_condition and CollectionDate between '$from_date' and '$to_date' and substr(d.barcode,10,6)='X00000' and(d.status = 'Closed' OR d.status = '') and d.weight=0 group by cust_no, datevalue   
	UNION select d.latitude,d.longitude,d.collectiontime as CollectionTime,d.barcode,c.master_cat_id,c.category_name, cust_code, r.occupier_id, occu_name, occu_route_id,beds_count, machine_id as vehicle_id, 'Z' as status, CollectionDate as datevalue,'0' as yellow_weight,'0' as yellow_count,'0' as red_weight,'0' as red_count,'0' as white_weight,'0' as white_count,'0' as blue_weight,'0' as blue_count,'0' as total_count,'0' as total_weight, '' as actual_weight from direct_inward d, bmwregistration r, category_data_entity c, occupier_extra_details ed where substr(d.barcode,5,4)=r.cust_no and c.cat_id=occu_category and r.occupier_id=ed.occupier_id and collectiondate between '$from_date' and '$to_date' and ((((substr(d.barcode,10,6)='Z00000') or (substr(d.barcode,10,6)='X00000') and d.status='No Waste') or (substr(d.barcode,10,1)='Q' and d.weight=0 ) or (substr(d.barcode,10,1)='0' and d.weight=0 )))  $occurouteidcondition $wardcondition $categorycondition $citycondition $zonecondition $mpcbzonecondition $divicondition $loccondition $undertakingcondition $vehiclefrequencycondition $occupiercondition $cat_group_condition group by cust_no, datevalue order by cust_code,datevalue asc ");

}
		return $query->result();
	}

	function get_scan_rescan_data_records()
	{
		date_default_timezone_set('Asia/Kolkata');
		$from = date('Y-m-d', strtotime($this->input->post('from')));
		$to = date('Y-m-d', strtotime($this->input->post('to')));
		$occupier_id = $this->input->post('occupier_id');

		$from_date = $from;
		$to_date = $to;
		$occupiercondition = "";
		if ($occupier_id != "")
			$occupiercondition = "and r.occupier_id='$occupier_id'";
		else
			$occupiercondition = "";
		// $query = $this->db->query("select s.*,r.cust_code,r.occu_name from bmwregistration r, scan_rescan s  where r.occupier_id=s.occupier_id and s.sdate between '$from_date' and '$to_date' $occupiercondition order by s.sdate desc");
		$query = $this->db->query("select s.*,r.cust_code,r.occu_name from bmwregistration r, scan_rescan s  where r.occupier_id=s.occupier_id and s.sdate between '$from_date' and '$to_date' $occupiercondition union SELECT d.CollectionID AS code, d.occupier_id, d.Barcode AS qr_code, d.CollectionDate AS sdate, d.CollectionTime AS stime, d.NoOfBags AS gt_bags, d.Weight AS gt_weight,  CASE WHEN d.InwardType = 'Y' THEN d.NoOfBags ELSE 0 END AS y_bags, CASE WHEN d.InwardType = 'Y' THEN d.Weight ELSE 0 END AS y_weight, CASE WHEN d.InwardType = 'R' THEN d.NoOfBags ELSE 0 END AS r_bags, CASE WHEN d.InwardType = 'R' THEN d.Weight ELSE 0 END AS r_weight, CASE WHEN d.InwardType = 'W' THEN d.NoOfBags ELSE 0 END AS w_bags, CASE WHEN d.InwardType = 'W' THEN d.Weight ELSE 0 END AS w_weight, CASE WHEN d.InwardType = 'B' THEN d.NoOfBags ELSE 0 END AS b_bags, CASE WHEN d.InwardType = 'B' THEN d.Weight ELSE 0 END AS b_weight, CASE WHEN d.inward_flag = 1 THEN d.inwardDate ELSE 0 END AS rdate, CASE WHEN d.inward_flag = 1 THEN d.inwardTime ELSE 0 END AS rtime, d.NoOfBags AS gtr_bags, d.Weight AS gtr_weight,CASE WHEN d.InwardType = 'Y' AND d.inward_flag = 1 THEN d.NoOfBags ELSE 0 END AS yr_bags,
		CASE WHEN d.InwardType = 'Y' AND d.inward_flag = 1 THEN d.Weight ELSE 0 END AS yr_weight, CASE WHEN d.InwardType = 'R' AND d.inward_flag = 1 THEN d.NoOfBags ELSE 0 END AS rr_bags, CASE WHEN d.InwardType = 'R' AND d.inward_flag = 1 THEN d.Weight ELSE 0 END AS rr_weight, CASE WHEN d.InwardType = 'W' AND d.inward_flag = 1 THEN d.NoOfBags ELSE 0 END AS wr_bags, CASE WHEN d.InwardType = 'W' AND d.inward_flag = 1 THEN d.Weight ELSE 0 END AS wr_weight, CASE WHEN d.InwardType = 'B' AND d.inward_flag =
		1 THEN d.NoOfBags ELSE 0 END AS br_bags, CASE WHEN d.InwardType = 'B' AND d.inward_flag = 1 THEN d.Weight ELSE 0 END AS br_weight, 0 AS diff, r.cust_code, r.occu_name FROM bmwregistration r, daily_waste_collection d where r.occupier_id = d.occupier_id and d.inwardDate between '$from_date' and '$to_date' $occupiercondition order by sdate, stime asc");		
		return $query->result();
	}

	function get_hcf_no_call_list()
	{
		$from = date('Y-m-d', strtotime($this->input->post('from')));
		$to = date('Y-m-d', strtotime($this->input->post('to')));

		$from_date = $from;
		$to_date = $to;
		$machine = $this->input->post('machine_id');
		$status = $this->input->post('status');
		$occu_ward = $this->input->post('occu_ward');
		$mpcb_zone = $this->input->post('mpcb_zone');
		$zone = $this->input->post('zone');
		$occu_area = $this->input->post('city');
		$occu_location_id = $this->input->post('occu_location_id');
		$divi = $this->input->post('division');
		$category = $this->input->post('category');
		$category_group = $this->input->post('category_group');

		$undertaking = $this->input->post('undertaking');
		$occupier_id = $this->input->post('occupier_id');
		$occu_route_id = $this->input->post('occu_route_id');
		$occurouteidcondition = "";
		$wardcondition = "";
		$occupiercondition = "";
		$mpcbzonecondition = "";
		$zonecondition = "";
		$citycondition = "";
		$loccondition = "";
		$divicondition = "";
		$categorycondition = "";
		$categorygroupcon = "";
		$undertakingcondition = "";
		$dateCondition = '';
		$machineCondition = '';
		$statusCondition = '';

		if ($category_group != "")
			$categorygroupcon = "and c.master_cat_id=$category_group";
		else
			$categorygroupcon = "";

		if ($occupier_id != "")
			$occupiercondition = "and b.occupier_id='$occupier_id'";
		else
			$occupiercondition = "";

		if ($category != "")
			$categorycondition = "and b.occu_category='$category'";
		else
			$categorycondition = "";
		if ($occu_area != "")
			$citycondition = "and b.occu_area='$occu_area'";
		else
			$citycondition = "";
		if ($zone != "")
			$zonecondition = "and b.zone='$zone'";
		else
			$zonecondition = "";
		if ($mpcb_zone != "")
			$mpcbzonecondition = "and b.mpcb_zone='$mpcb_zone'";
		else
			$mpcbzonecondition = "";
		if ($occu_ward != "")
			$wardcondition = "and dv.occu_ward = '$occu_ward'";
		else
			$wardcondition = "";
		if ($occu_location_id != "")
			$loccondition = "and occu_location_id='$occu_location_id'";
		else
			$loccondition = "";
		if ($undertaking != "")
			$undertakingcondition = "and ed.undertaking='$undertaking'";
		else
			$undertakingcondition = "";
		if ($divi != "")
			$divicondition = "and b.occu_division = $divi";
		else
			$divicondition = "";

		if ($from_date != '' && $to_date != '') {
			$dateCondition = "and d.collectiondate between '$from_date' and '$to_date' ";
		}
		if ($machine != '') {
			$machineCondition = "and d.machine_id='$machine' ";
		}

		if ($status == 1) {
			$statusCondition = "and d.weight>0 ";
		} else if ($status == 2) {
			$statusCondition = "and substring(d.barcode,10,6)='000000' ";
		} else if ($status == 3) {
			$statusCondition = "and substring(d.barcode,10,6)='X00000'";
		}
		if ($occu_route_id != "")
			$occurouteidcondition = "and find_in_set($occu_route_id,b.occu_route_id)";

		else
			$occurouteidcondition = "";

		//   echo "select route_name,three.latitude as hcf_lati,three.longitude as hcf_longi,one.occupier_id,sno,one.latitude,one.longitude,one.collectiontime,weight,machine_id,processed,one.barcode,two.barcode as bcnt,two.collectiondate as datevalue, occu_name, cust_code,occu_route_id, one.collectiondate, vehicle_id, one.driver_name from (select d.latitude,d.longitude,d.sno,d.collectiontime,d.weight,d.machine_id,concat(dd.driver_firstname,' ',dd.driver_lastname) as driver_name, processed,barcode, b.occu_name, b.cust_code,b.occu_route_id,rm.route_name,b.occupier_id, collectiondate, vehicle_id from direct_inward d, route_details r, bmwregistration b,division_data_entity dv,occupier_extra_details ed, driver_data_entity dd,routemaster rm where d.machine_id=r.machine_no $dateCondition $machineCondition $statusCondition $occurouteidcondition and r.route_date = d.collectiondate and b.cust_no=substring(d.barcode,5,4) and b.occu_division=dv.div_id and dd.driver_id=r.driver_id and b.occupier_id=ed.occupier_id and b.occu_route_id = rm.route_master_id  $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $undertakingcondition $occupiercondition) as one LEFT JOIN (select barcode, collectiondate from daily_waste_collection) as two on (one.barcode=two.barcode) LEFT JOIN (select * from hcf_cpcb_data) as three on (one.occupier_id=three.occupier_id) ";
		//   $query=$this->db->query("select route_name,three.latitude as hcf_lati,three.longitude as hcf_longi,one.occupier_id,sno,one.latitude,one.longitude,one.collectiontime,weight,machine_id,processed,one.barcode,two.barcode as bcnt,two.collectiondate as datevalue, occu_name, cust_code,occu_route_id, one.collectiondate, vehicle_id, one.driver_name from (select d.latitude,d.longitude,d.sno,d.collectiontime,d.weight,d.machine_id,concat(dd.driver_firstname,' ',dd.driver_lastname) as driver_name, processed,barcode, b.occu_name, b.cust_code,b.occu_route_id,rm.route_name,b.occupier_id, collectiondate, vehicle_id from direct_inward d, route_details r, bmwregistration b,division_data_entity dv,occupier_extra_details ed, driver_data_entity dd,routemaster rm where d.machine_id=r.machine_no $dateCondition $machineCondition $statusCondition $occurouteidcondition and r.route_date = d.collectiondate and b.cust_no=substring(d.barcode,5,4) and b.occu_division=dv.div_id and dd.driver_id=r.driver_id and b.occupier_id=ed.occupier_id and b.occu_route_id = rm.route_master_id  $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $undertakingcondition $occupiercondition) as one LEFT JOIN (select barcode, collectiondate from daily_waste_collection) as two on (one.barcode=two.barcode) LEFT JOIN (select * from hcf_cpcb_data) as three on (one.occupier_id=three.occupier_id) ");
		$query = $this->db->query("select route_name,three.latitude as hcf_lati,three.longitude as hcf_longi,one.occupier_id,sno,one.latitude,one.longitude,one.collectiontime,weight,machine_id,processed,one.barcode,two.barcode as bcnt,two.collectiondate as datevalue, occu_name, cust_code,occu_route_id, one.collectiondate, vehicle_id, one.driver_name from (select d.latitude,d.longitude,d.sno,d.collectiontime,d.weight,d.machine_id,concat(dd.driver_firstname,' ',dd.driver_lastname) as driver_name, processed,barcode,c.master_cat_id, b.occu_name, b.cust_code,b.occu_route_id,rm.route_name,b.occupier_id, collectiondate, vehicle_id from direct_inward d, route_details r, bmwregistration b,division_data_entity dv,occupier_extra_details ed,category_data_entity c, driver_data_entity dd,routemaster rm where d.machine_id=r.machine_no $dateCondition $machineCondition $statusCondition $occurouteidcondition and r.route_date = d.collectiondate and b.cust_no=substring(d.barcode,5,4) and b.occu_division=dv.div_id and dd.driver_id=r.driver_id and b.occupier_id=ed.occupier_id and b.occu_category = c.cat_id and b.occu_route_id = rm.route_master_id $categorygroupcon $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $undertakingcondition $occupiercondition) as one LEFT JOIN (select barcode, collectiondate from daily_waste_collection) as two on (one.barcode=two.barcode) LEFT JOIN (select * from hcf_cpcb_data) as three on (one.occupier_id=three.occupier_id) ");

		return $query->result();
	}

	function get_weekly_no_call_report()
	{
		date_default_timezone_set('Asia/Kolkata');

		$from_date = date('Y-m-d', strtotime($this->input->post('from')));
		$to_date = date('Y-m-d', strtotime($this->input->post('to')));
		$weight = $this->input->post('weight');
		$status = $this->input->post('status');
		$occupier_id = $this->input->post('occupier_id');
		$category_group = $this->input->post('category_group');
		$covid_status = $this->input->post('covid');
		$occu_ward = $this->input->post('occu_ward');
		$zone = $this->input->post('zone');
		$mpcb_zone = $this->input->post('mpcb_zone');
		$occu_area = $this->input->post('city');
		$occu_location_id = $this->input->post('occu_location_id');
		$divi = $this->input->post('division');
		$category = $this->input->post('category');
		$vehicle_frequency = $this->input->post('vehicle_frequency');
		$undertaking = $this->input->post('undertaking');
		// echo $occu_route_id = implode(',', $this->input->post('occu_route_id'));
		$occu_route_id = $this->input->post('occu_route_id');

		$covidCondition = "";
		$cat_group_condition = "";
		$wardcondition = "";
		$zonecondition = "";
		$mpcbzonecondition = "";
		$citycondition = "";
		$loccondition = "";
		$divicondition = "";
		$categorycondition = "";
		$vehiclefrequencycondition = "";
		$undertakingcondition = "";
		$occurouteidcondition = "";
		$occupiercondition = "";

		if ($category_group != "")
			$cat_group_condition = "and c.master_cat_id=$category_group";
		else
			$cat_group_condition = "";

		if ($category != "")
			$categorycondition = "and r.occu_category='$category'";
		else
			$categorycondition = "";
		if ($occu_area != "")
			$citycondition = "and r.occu_area='$occu_area'";
		else
			$citycondition = "";
		if ($zone != "")
			$zonecondition = "and r.zone='$zone'";
		else
			$zonecondition = "";
		if ($mpcb_zone != "")
			$mpcbzonecondition = "and r.mpcb_zone='$mpcb_zone'";
		else
			$mpcbzonecondition = "";
		if ($occu_ward != "")
			$wardcondition = "and r.occu_ward = '$occu_ward'";
		else
			$wardcondition = "";
		if ($occu_location_id != "")
			$loccondition = "and occu_location_id='$occu_location_id'";
		else
			$loccondition = "";
		if ($vehicle_frequency != "")
			$vehiclefrequencycondition = "and r.vehicle_frequency='$vehicle_frequency'";
		else
			$vehiclefrequencycondition = "";

		if ($undertaking != "")
			$undertakingcondition = "and ed.undertaking='$undertaking'";
		else
			$undertakingcondition = "";

		if ($occu_route_id != "")
			$occurouteidcondition = "and find_in_set($occu_route_id,r.occu_route_id)";

		else
			$occurouteidcondition = "";
		if ($divi != "")
			$divicondition = "and r.occu_division = $divi";
		else
			$divicondition = "";
		if ($occupier_id != "")
			$occupiercondition = "and r.occupier_id='$occupier_id'";
		else
			$occupiercondition = "";

		if ($covid_status == 'ALL')
			$covidCondition = "";

		if ($covid_status == 'OC')
			$covidCondition = "and CreatedByID= 9 ";

		if ($covid_status == 'EC')
			$covidCondition = "and (CreatedByID=0 OR CreatedByID is null)";

		// $query = $this->db->query("select d.latitude,d.longitude,d.collectiontime as CollectionTime,d.barcode,c.master_cat_id,c.category_name, cust_code, r.occupier_id, occu_name, occu_route_id,beds_count, machine_id as vehicle_id, 'Z' as status, CollectionDate as datevalue,'0' as yellow_weight,'0' as yellow_count,'0' as red_weight,'0' as red_count,'0' as white_weight,'0' as white_count,'0' as blue_weight,'0' as blue_count,'0' as total_count,'0' as total_weight from direct_inward d, bmwregistration r, category_data_entity c, occupier_extra_details ed where substr(d.barcode,5,4)=r.cust_no and c.cat_id=occu_category and r.occupier_id=ed.occupier_id and collectiondate between '$from_date' and '$to_date' and (substr(d.barcode,10,6)='Z00000' or (substr(d.barcode,10,1)='Q' and d.weight=0 ) or (substr(d.barcode,10,1)='0' and d.weight=0 )) $occurouteidcondition $wardcondition $categorycondition $citycondition $zonecondition $mpcbzonecondition $divicondition $loccondition $undertakingcondition $vehiclefrequencycondition $occupiercondition $cat_group_condition group by cust_no, datevalue order by cust_code,datevalue asc");
		$query = $this->db->query("select * from direct_inward limit 1");

		return $query->result();
	}


	function edit_daily_waste_inward_by_id()
	{
		$id = $this->uri->segment('3');
		$query = $this->db->query("select d.*, b.cust_code, b.occu_name from daily_waste_collection d,bmwregistration b where d.occupier_id=b.occupier_id and d.CollectionID = '$id' ");
		return $query->result();
	}

	function update_inward_plant()
	{
		$id = $this->input->post('coll_id');
		$wt = $this->input->post('new_bag_wt');
		$collection_date = $this->input->post('from');
		$today_date1 = date("Y-m-d", strtotime($collection_date));
		$ctime = date('H:i:s', strtotime($this->input->post('ctime')));

		$data = array(
			'Weight' => $wt,
			// 'CollectionDate' => $today_date1,
			// 'CollectionTime' => $ctime,
			'inwardTime' => $ctime,
			'inwardDate' => $today_date1,
		);
		$this->db->where('CollectionID', $id);
		$this->db->update('daily_waste_collection', $data);
		return $id;
	}
}
