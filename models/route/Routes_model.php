<?php

class Routes_model extends CI_Model {


	function get_route_master()
	{
		$user_se_id=$this->session->userdata('user_id');
		$this->load->helper('myaccess');
		$query = $this->db->query("select * from routemaster order by route_name asc;");
		return $query->result();
	}
	function get_route_master_by_id()
	{
		$id = $this->uri->segment('3');
		$query=$this->db->query("select * from routemaster where route_master_id='$id'");
		return $query->result();
	}
	function add_route_master_record()
	{
		$name = $this->input->post('name');
		$flag=0;
		$query = $this->db->query("select * from routemaster where route_name = '$name' ");
		if($query->num_rows()>= 1)
		{
			$flag = 1;
			return $flag;
		}

		$name=$this->input->post('name');
		$phone_num= $this->input->post('phone_num');

		$data = array(
			'route_name' => $name,
			'route_mobile_number' => $phone_num,
		);

		$this->db->insert('routemaster', $data);
		$insert_id=$this->db->insert_id();
		$uid = $this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,1,$page_name[1],'routemaster','route_master_id',$insert_id);
		return $flag;

	}
	function update_route_master()
	{
		$id=$this->input->post('id');
		$name=$this->input->post('Name');
		$phone_num= $this->input->post('mobile_no');

		$route_details= "Route Name:".$name." | Mobile No. :".$phone_num;

		$data = array(
			'route_name' => $name,
			'route_mobile_number' => $phone_num,
		);
		$this->db->where('route_master_id',$id);
		$insert_id=$this->db->update('routemaster', $data);
		//   $insert_id = $id;
		if($insert_id==1)
		{

			$uid = $this->session->userdata('user_id');
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($uid,2,$page_name[1],'routemaster','route_master_id',$insert_id);
			return true;
		}
		else
		{
			return false;
		}
	}

	function get_route_id($id)
	{
		$query=$this->db->query("select route_name from routemaster where route_master_id='$id'");
		return $query->result('route_name');
	}

	function delete_route_master($id)
	{
		$route ="route_master_id :" .$this -> get_route_id($id);
		$this -> db -> where('route_master_id', $id);
		$res=$this->db->delete('routemaster');
		if($res){
			$user_se_id=$this->session->userdata('session_id');
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($user_se_id,3,$page_name[1],'routemaster','route_master_id',$id);

			return true;
		}
		else {
			return false;
		}

	}

	function delete_route_master_rt($id)
	{
		$query=$this->db->query("select * from routemaster where route_master_id='$id';");
		$temp['records']=$query->result();
		foreach($temp['records'] as $row)
		{
			$name=$row->route_name;
			$phone_num= $row->route_mobile_number;
		}

		$route_details= "Route Name:".$name." | Mobile No. :".$phone_num;

		$this->db->where('route_master_id', $id);
		$res=$this->db->delete('routemaster');
		if($res)
		{
			$user_se_id=$this->session->userdata('user_id');
			$session_id=$this->session->userdata('session_id');
			$ci = get_instance();
			$ci->load->helper('log');
			add_record($user_se_id,$session_id,'routemaster','Route Master Details',$route_details,'3','');
			return true;
		}
		else {
			return false;
		}
	}
	function get_records()
	{
		$this -> db -> order_by('route_name', 'asc');
		$query = $this->db->get('routemaster');
		return $query->result();
	}
	function get_arrival_time($occupier_code)
	{
		$query=$this->db->query("select rt.arrival_time from routedetails rt,bmwregistration bm where rt. route_master_id = bm.occu_route_id and bm.cust_code='$occupier_code'");
		return $query->row('arrival_time');
	}

	function get_route_records($occupier_id)
	{
		$query=$this->db->query("select stop_name,time(arrival_time) as at from routedetails rd,bmwregistration r where r.occupier_id=rd.hce_id and r.cust_code='$occupier_id' group by occupier_id");
		return $query->result();
	}
	function get_route_details($id)
	{
		$query=$this->db->query("select * from (select * from routedetails r where route_detail_id='$id' ) as one left join (select * from routemaster m ) as two on (one.route_master_id=two.route_master_id) ;");
		$temp['records']=$query->result();
		foreach ($temp['records'] as $row) {
			$route_name=$row->route_name;
			$type= $row->type;
			$stop_name =$row->stop_name;
			$address=$row->address;
			$arrival_time =$row->arrival_time;
			$departure_time=$row->departure_time;

		}
		$route_details=$route_details="Route:".$route_name." | TYPE".$type." | Stop:".$stop_name." | Address".$address." | Arrival Time:".$arrival_time." | Departure Time:".$departure_time;
		"Arrival Time:".$arrival_time."Departure Time:".$departure_time;
		return $route_details;
	}

	function delete_record($id,$route_master_id)
	{
		//// Delete Query ///
		//$route_details=$this->get_route_details($id);
		//$query=$this->db->query("delete from routedetails where route_detail_id='$id'");
		$delete_query_res=$this->db->query("select * from routedetails where route_master_id ='$route_master_id' and route_detail_id='$id';");
		$temp1['records'] = $delete_query_res->result();
		foreach($temp1['records'] as $r)
		{
			$route_master_id=$r->route_master_id;
			$type = $r->type;
			$address= $r->address;
			$arrival_time= $r->arrival_time;
			$waiting_time = $r->waiting_time;
			$departure_time = $r->departure_time;
			$travel_time = $r->travel_time;
			$stop_name = $r->stop_name;
			$hce_id = $r->hce_id;

		}
		$route_name=$this->get_route_name($route_master_id);
		$route_details="Route :".$route_name." | TYPE".$type." | Stop:".$stop_name." | Address".$address." | Arrival Time:".$arrival_time." | Departure Time:".$departure_time." | Hce Id:".$hce_id;

		$query_temp_drop = $this->db->query("DROP TABLE IF EXISTS temp_route ;");
		$query_temp= $this->db->query("create temporary table temp_route as select * from routedetails where route_master_id= $route_master_id;");
		$query_dlt = $this->db->query("delete from routedetails  WHERE route_master_id= $route_master_id;");
		$query2=$this->db->query("select  * from temp_route where route_detail_id < $id;");
		$temp['records'] = $query2->result();
		foreach($temp['records'] as $row)
		{
			$data = array(
				'route_master_id' => $row->route_master_id,
				'type' => $row->type,
				'address' => $row->address,
				'arrival_time' => $row->arrival_time,
				'waiting_time' => $row->waiting_time,
				'departure_time' => $row->departure_time,
				'travel_time' => $row->travel_time,
				'stop_name' => $row->stop_name,
				'hce_id' => $row->hce_id,
			);
			$this->db->insert('routedetails', $data);
		}

		$query3=$this->db->query("select * from temp_route where route_detail_id > $id;");	//Next record
		$temp['current_records'] = $query3->result();
		foreach($temp['current_records'] as $row)
		{
			$query4=$this->db->query("select * from routedetails order by route_detail_id desc limit 1;"); //previous record
			$temp['next_records'] = $query4->result();
			foreach($temp['next_records'] as $r)
			{
				$t_time =$r->travel_time;
				$time = strtotime($r->departure_time);
				$time += 60 * $t_time;
				$a_time = date('H:i:s', $time);

				$time1 = strtotime($a_time);
				$time1 += 60 * $row->waiting_time;
				$d_time = date('H:i:s', $time1);

				$data = array(
					'route_master_id' => $row->route_master_id,
					'type' => $row->type,
					'address' => $row->address,
					'arrival_time' => $a_time,
					'waiting_time' => $row->waiting_time,
					'departure_time' => $d_time,
					'travel_time' => $row->travel_time,
					'stop_name' => $row->stop_name,
					'hce_id' => $row->hce_id,
				);

				$this->db->insert('routedetails', $data);
			}
		}

		
		
		$uid = $this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,1,$page_name[1],'routedetails','route_detail_id',$id);
	}

	function get_records_by_id($id)
	{
		//$id = $this->uri->segment('3');
		$this->db->where('route_master_id', $id);
		$query = $this->db->get('routemaster');
		return $query->result();
	}
	function get_route_name($id)
	{
		$query=$this->db->query("select route_name from routemaster where route_master_id='$id';");
		return $query->row('route_name');
	}

	function add_route_details_record()
	{
		$id=$this->input->post('route');
		$previous_dep_time =$this->input->post('departure');
		$arrival_time = $this->input->post('arrival_time');
		$departure_time = $this->input->post('departure_time');
		$waiting_time = (strtotime($departure_time)-strtotime($arrival_time))/60;

		$travel_time_for_next= $this->input->post('travel_time');
		$route_master_id = $this->input->post('route_master_id');
		$route_name=$this->get_route_name($route_master_id);
		$address=$this->input->post('address');
		$hce_id = $this->input->post('occupier_id');
		
		$this->load->model('occupier/occupier_model');
		$stop_name=$this->occupier_model->get_records_by_id_as_row($hce_id);
			
		$collection_mode=$this->input->post('myradio');
		/*if($collection_mode == 'hce')
		{*/
			$type ="HCE";
		/*}
		else
		{
			$type= "CP";
			$stop_name= $this->input->post('cp_name');
		}*/

		$tt =((strtotime($arrival_time)-strtotime($previous_dep_time))/60);
		$query = $this->db->query("UPDATE routedetails SET travel_time = '$tt' WHERE route_detail_id =$id;");

		$query_temp_drop = $this->db->query("DROP TABLE IF EXISTS temp_route ;");
		$query_temp= $this->db->query("create temporary table temp_route as select * from routedetails where route_master_id= $route_master_id;");
		$query_dlt = $this->db->query("delete from routedetails  WHERE route_master_id= $route_master_id;");
		$query2=$this->db->query("select  * from temp_route where route_detail_id <= $id;");
		$temp['records'] = $query2->result();
		foreach($temp['records'] as $row)
		{
			$data = array(
				'route_master_id' => $row->route_master_id,
				'type' => $row->type,
				'address' => $row->address,
				'arrival_time' => $row->arrival_time,
				'waiting_time' => $row->waiting_time,
				'departure_time' => $row->departure_time,
				'travel_time' => $row->travel_time,
				'stop_name' => $row->stop_name,
				'hce_id' => $row->hce_id,
			);
			$this->db->insert('routedetails', $data);
		}
		// manualy insert new record
		$data = array(
			'route_master_id' => $route_master_id,
			'type' => $type,
			'address' => $address,
			'arrival_time' => $arrival_time,
			'waiting_time' => $waiting_time,
			'departure_time' => $departure_time,
			'travel_time' => $travel_time_for_next,
			'stop_name' => $stop_name,
			'hce_id' => $hce_id,
		);
		$this->db->insert('routedetails', $data);
		$insert_id = $this->db->insert_id();

		$query3=$this->db->query("select * from temp_route where route_detail_id > $id;");	//Next record
		$temp['current_records'] = $query3->result();
		foreach($temp['current_records'] as $row)
		{
			$query4=$this->db->query("select * from routedetails order by route_detail_id desc limit 1;"); //previous record
			$temp['next_records'] = $query4->result();
			foreach($temp['next_records'] as $r)
			{
				$t_time =$r->travel_time;
				$time = strtotime($r->departure_time);
				$time += 60 * $t_time;
				$a_time = date('H:i:s', $time);

				$time1 = strtotime($a_time);
				$time1 += 60 * $row->waiting_time;
				$d_time = date('H:i:s', $time1);

				$data = array(
					'route_master_id' => $row->route_master_id,
					'type' => $row->type,
					'address' => $row->address,
					'arrival_time' => $a_time,
					'waiting_time' => $row->waiting_time,
					'departure_time' => $d_time,
					'travel_time' => $row->travel_time,
					'stop_name' => $row->stop_name,
					'hce_id' => $row->hce_id,
				);

				$this->db->insert('routedetails', $data);
			}
		}
		//	$route_details="Route:".$route_name." | TYPE".$type." | Stop:".$stop_name." | Address".$address." | Arrival Time:".$arrival_time." | Departure Time:".$departure_time;

		$insert_id=$this->db->insert_id();
		$uid = $this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,1,$page_name[1],'routedetails','route_detail_id',$insert_id);
		return $insert_id;

	}

	function update_record($id) //Route Details
	{
		$route_master_id = $this->input->post('route_master_id');
		$address=$this->input->post('address');
		$arrival_time = $this->input->post('arrival_time');
		$departure_time = $this->input->post('departure_time');
		$waiting_time = (strtotime($departure_time)-strtotime($arrival_time))/60;
		$travel_time_for_next= $this->input->post('travel_time');
		$hce_id = $this->input->post('hce_id');
		// $stop_name= $this->input->post('cp_name');
		$type ="HCE";
			$this->load->model('occupier/occupier_model');
			$stop_name=$this->occupier_model->get_records_by_id_as_row($this->input->post('hce_id'));
		

		$route_details="Route:".$stop_name." | TYPE".$type." | Stop:".$stop_name." | Address".$address." | Arrival Time:".$arrival_time." | Departure Time:".$departure_time;
		$data = array(
		
			'route_master_id' => $route_master_id,
			'type' => $type,
			'address' => $address,
			'arrival_time' => $arrival_time,
			'waiting_time' => $waiting_time,
			'departure_time' => $departure_time,
			'travel_time' => $travel_time_for_next,
			'stop_name' => $stop_name,
			'hce_id' => $hce_id
		);
		$this->db->where('route_detail_id',$id);
		$this->db->update('routedetails',$data);

		////////////////////////////////////////////////
		$query1 = $this->db->query("select route_detail_id from routedetails where route_master_id= $route_master_id and route_detail_id < '$id' order by route_detail_id desc limit 1;"); // privious id
		$new_id = $query1->row('route_detail_id');
		if($new_id)
		{
			//$new_id = $id-1;
			$last_dept = $this->db->query("select  departure_time from routedetails where route_detail_id = $new_id;");
			$previous_dep_time = $last_dept->row('departure_time');
			$a = strtotime($arrival_time);
			$b =  strtotime($previous_dep_time);
			$tt =($a-$b)/60;
			//echo $tt =((strtotime($arrival_time)-strtotime($previous_dep_time))/60);
			$query = $this->db->query("UPDATE routedetails SET travel_time = '$tt' WHERE route_detail_id =$new_id;");
		}

		$query_temp_drop = $this->db->query("DROP TABLE IF EXISTS temp_route ;");
		$query_temp= $this->db->query("create temporary table temp_route as select * from routedetails where route_master_id= $route_master_id;");
		$query_dlt = $this->db->query("delete from routedetails  WHERE route_master_id= $route_master_id;");
		$query2=$this->db->query("select  * from temp_route where route_detail_id <= $id;");
		$temp['records'] = $query2->result();
		foreach($temp['records'] as $row)
		{
			$data = array(
				'route_master_id' => $row->route_master_id,
				'type' => $row->type,
				'address' => $row->address,
				'arrival_time' => $row->arrival_time,
				'waiting_time' => $row->waiting_time,
				'departure_time' => $row->departure_time,
				'travel_time' => $row->travel_time,
				'stop_name' => $row->stop_name,
				'hce_id' => $row->hce_id,
			);
			$this->db->insert('routedetails', $data);  //insert upto current id
		}

		$query3=$this->db->query("select * from temp_route where route_detail_id > $id;");	//Next record
		$temp['current_records'] = $query3->result();
		foreach($temp['current_records'] as $row)
		{
			$query4=$this->db->query("select * from routedetails order by route_detail_id desc limit 1;"); //previous record
			$temp['next_records'] = $query4->result();
			foreach($temp['next_records'] as $r)
			{
				$t_time =$r->travel_time;
				$time = strtotime($r->departure_time);
				$time += 60 * $t_time;
				$a_time = date('H:i:s', $time);

				$time1 = strtotime($a_time);
				$time1 += 60 * $row->waiting_time;
				$d_time = date('H:i:s', $time1);

				$data = array(
					'route_master_id' => $row->route_master_id,
					'type' => $row->type,
					'address' => $row->address,
					'arrival_time' => $a_time,
					'waiting_time' => $row->waiting_time,
					'departure_time' => $d_time,
					'travel_time' => $row->travel_time,
					'stop_name' => $row->stop_name,
					'hce_id' => $row->hce_id,
				);

				$this->db->insert('routedetails', $data);
			}
		}
		///////////////////////////////////////

		$uid = $this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,2,$page_name[1],'routedetails','route_detail_id',$id);
		return $id;

	}

	function add_route_record()
	{
		$route_name = $this->input->post('route_name');
		$flag=0;
		$query = $this->db->query("select * from routemaster where route_name = '$route_name'");
		if($query->num_rows()>= 1)
		{
			$flag = 1;
			return $flag;
		}
		$data = array(

			'route_name' => $route_name,

		);
		$this->db->insert('routemaster', $data);
		return $flag;
	}
	function get_records_sort_by_order()
	{
		$this->db->order_by('route_name','asc');
		$query = $this->db->get('routemaster');
		return $query->result();
	}
	function get_route_records_by_id($route_master_id)
	{

		$this->db->where('route_master_id', $route_master_id);
		$query = $this->db->get('routemaster');
		return $query->result();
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
	function get_records_route()
	{
		$t_date = date('Y-m-d');
		$query = $this->db->query("select r.route_name,r.route_master_id, rd.machine_no, rd.route_date, v.reg_no, d.driver_firstname, d.driver_lastname, d.driver_mobile from routemaster r, route_details rd, vehicle_data_entity v, driver_data_entity d where r.route_master_id = rd.route_master_id and rd.vehicle_id = v.vehicle_id and rd.driver_id = d.driver_id and rd.route_date = '$t_date' order by route_date");
		// $date = date('Y-m-d',strtotime($this->input->post('from')));
		// $todate = date('Y-m-d',strtotime($this->input->post('to')));
		// 		$date = date('Y-m-d');
		// 		$todate = date('to');

		// $query = $this->db->query("select r.route_name,r.route_master_id, rd.machine_no, rd.route_date, v.reg_no, d.driver_firstname, d.driver_lastname, d.driver_mobile from routemaster r, route_details rd, vehicle_data_entity v, driver_data_entity d where r.route_master_id = rd.route_master_id and rd.vehicle_id = v.vehicle_id and rd.driver_id = d.driver_id and rd.route_date between '$date' and '$todate' order by route_date");

		return $query->result();
	}

	function get_records_route_details($from, $to, $driver_id) {
		$from = date('Y-m-d', strtotime($from));
		$to = date('Y-m-d', strtotime($to));
		$vehicle_id=$this->input->post('vehicle_id');
		$machine_no =$this->input->post('machine_no');

		$driver_condition=''; $vehiclecondition=""; $machine_condition='';


		if($driver_id!='')
		$driver_condition="and rd.driver_id=$driver_id";
		if($vehicle_id != "")
		{
			 $vehiclecondition="and rd.vehicle_id ='$vehicle_id'";
		}
		if($machine_no!='')
		$machine_condition="and rd.machine_no=$machine_no";

		// $query = $this->db->query("select r.route_name,r.route_master_id, rd.machine_no, rd.route_date, v.reg_no, d.driver_firstname, d.driver_lastname, d.driver_mobile from routemaster r, route_details rd, vehicle_data_entity v, driver_data_entity d where r.route_master_id = rd.route_master_id and rd.vehicle_id = v.vehicle_id and rd.driver_id = d.driver_id and rd.route_date = '$date' order by route_date");
		$query = $this->db->query("select r.route_name,r.route_master_id, rd.machine_no, rd.route_date,rd.days,rd.r_id,rd.driver_id,rd.vehicle_id, v.reg_no, d.driver_firstname, d.driver_lastname, d.driver_mobile from routemaster r, route_details rd, vehicle_data_entity v, driver_data_entity d where r.route_master_id = rd.route_master_id and rd.vehicle_id = v.vehicle_id and rd.driver_id = d.driver_id and rd.route_date between '$from' and '$to' $driver_condition $vehiclecondition $machine_condition order by route_date, route_name");

		return $query->result();
	}


	function get_todays_update()
	{
		$date = date('Y-m-d');
		$query = $this->db->query("select count(*) as updatecount from route_details where route_date = '$date';");
		
		return $query->row('updatecount');
	}
	function last_update_date()
	{
		$query = $this->db->query("select max(route_date) as last_update from route_details;");
		return $query->row('last_update');
	}
	function add_record_by_route_id()
	{	
		$date_day_wise=$this->input->post('date_day_wise');		
		if($date_day_wise==1)
		{
			$data = array(
				'route_date' => date('Y-m-d',strtotime($this->input->post('from'))),
				'route_master_id' => $this->input->post('route_master_id'),
				'vehicle_id' => $this->input->post('vehicle_id'),
				'driver_id' => $this->input->post('driver_id'),
				'machine_no' =>  $this->input->post('machine_no'),
				'days' =>   date('l',strtotime($this->input->post('from'))),
			);
			$this->db->insert('route_details',$data);
			$insert_id=$this->db->insert_id();
		}
		else
		{	
			$startDate=date('Y-m-d',strtotime($this->input->post('from_date')));
			$toDate=date('Y-m-d',strtotime($this->input->post('to_date')));
			$endDate=strtotime($toDate);
			$days = trim($this->input->post('days'));
			for($i = strtotime($days, strtotime($startDate)); $i <= $endDate; $i = strtotime('+1 week', $i))
			{
				$data = array(
					'route_date' => date('Y-m-d',$i),
					'route_master_id' => $this->input->post('route_master_id'),
					'vehicle_id' => $this->input->post('vehicle_id'),
					'driver_id' => $this->input->post('driver_id'),
					'machine_no' =>  $this->input->post('machine_no'),
					'days' =>  date('l', $i),
				);
				$this->db->insert('route_details',$data);
				$insert_id=$this->db->insert_id();
			 }
		 }
		$uid = $this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,1,$page_name[1],'route_details','r_id',$insert_id);
		return $insert_id;

	}

function get_latest_route_records()
{
	$query = $this->db->query("select top 6 distinct route_name,route_master_id,reg_no,driver_firstname from passco_db.daily_details,passco_db.vehicle_data_entity,passco_db.driver_data_entity,passco_db.routemaster
	where daily_details.VehicalID=vehicle_data_entity.vehicle_id
	and	daily_details.DriverID=driver_data_entity.driver_id
	and routemaster.route_master_id=daily_details.RouteID order by Date1 desc");
	return $query->result();
}

function update_route_data() {
	$id=$this->input->post('occupier_id');

	$a_id = $this->input->post('area_id');
	$z_id = $this->input->post('zone_id');


	$data = array(
		'occu_route_id' => implode(',',$this->input->post('route_id')),
		'zone'=>$z_id,
		'occu_location_id'=>$a_id
	);
	$this->db->where('occupier_id',$id);
	$this->db->update('bmwregistration', $data);
	return true;
}


function app_registration_data()
{
	$flag=0;
	$query = $this->db->query(" select * from app_registration where active=1 ");
	if($query->num_rows()>= 15)
	{
		$flag = 1;
		return $flag;
	}

	$data = array(
		'name' => $this->input->post('name'),
		'area' => $this->input->post('area'),
		'macid' => $this->input->post('macid'),
		'macid1' => $this->input->post('macid1'),
		'active' => $this->input->post('active'),
		'language' => $this->input->post('language'),
		'scan' => $this->input->post('scan')

	);

	$this->db->insert('app_registration', $data);
	$insert_id=$this->db->insert_id();

	$uid = $this->session->userdata('user_id');
	$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
	$ci = get_instance();
	$ci->load->helper('log');
	$log_msg=add_log_entry($uid,1,$page_name[1],'app_registration','sno',$insert_id);
	
	if($insert_id>0)
	{
	    return $flag;
	}
	else{
	    // do something in success case
	    return 1;
	}

}


function update_app_registration_data()
{
	$sno=$this->input->post('id');

	$data = array(
		'name' => $this->input->post('name'),
		'area' => $this->input->post('area'),
		'macid' => $this->input->post('macid'),
		'macid1' => $this->input->post('macid1'),
		'active' => $this->input->post('active'),
		'language' => $this->input->post('language'),
		'scan' => $this->input->post('scan')

	);

	$this->db->where('sno',$sno);
	if($this->db->update('app_registration', $data))
	{
	    return true;
	}
	else{
	    return false;
	}
}

function get_app_records()
{
	$query = $this->db->query("select * from app_registration ");
	return $query->result();
}

function get_app_records_by_id($id)
{
	$query = $this->db->query("select * from app_registration where sno=$id ");
	return $query->result();
}

function delete_app_registration_record($id)
{
	$this->db->where('sno', $id);
	$res=$this->db->delete('app_registration');
	if($res)
	{
		$user_se_id=$this->session->userdata('session_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($user_se_id,3,$page_name[1],'app_registration','sno',$id);
		return true;
	}
	else
	{
		return false;
	}
}

function insert_expense_registration()
{
	$flag=0;
	$query = $this->db->query(" select * from expense_app_registration where active=1 ");
	if($query->num_rows()>= 5)
	{
		$flag = 1;
		return $flag;
	}

	$data = array(
		'name' => $this->input->post('name'),
		'area' => $this->input->post('area'),
		'macid' => $this->input->post('macid'),
		'macid1' => $this->input->post('macid1'),
		'active' => $this->input->post('active')
	);

	$this->db->insert('expense_app_registration', $data);
	$insert_id=$this->db->insert_id();

	$uid = $this->session->userdata('user_id');
	$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
	$ci = get_instance();
	$ci->load->helper('log');
	$log_msg=add_log_entry($uid,1,$page_name[1],'expense_app_registration','sno',$insert_id);
	return $flag;
}

function get_expense_app_records()
{
	$query = $this->db->query("select * from expense_app_registration ");
	return $query->result();
}

function get_expense_app_records_by_id($id)
{
	$query = $this->db->query("select * from expense_app_registration where sno=$id ");
	return $query->result();
}

function update_expense_app_registration_data()
{
	$sno=$this->input->post('id');

	$data = array(
		'name' => $this->input->post('name'),
		'area' => $this->input->post('area'),
		'macid' => $this->input->post('macid'),
		'macid1' => $this->input->post('macid1'),
		'active' => $this->input->post('active')
	);

	$this->db->where('sno',$sno);
	$this->db->update('expense_app_registration', $data);
	return true;
}

function delete_expense_app_registration_record($id)
{
	$this->db->where('sno', $id);
	$res=$this->db->delete('expense_app_registration');
	if($res)
	{
		$user_se_id=$this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($user_se_id,3,$page_name[1],'expense_app_registration','sno',$id);
		return true;
	}
	else
	{
		return false;
	}
}



function update_occupier_city_data()
{
	$occupier_id = $this->input->post('occupier_id');
	$count=count($occupier_id);

	for($i=0;$i<$count;$i++)
	{
		$data = array(
			'occu_area' => $this->input->post('city_id')
		);

		$this->db->where('occupier_id',$_POST['occupier_id'][$i]);
    $this->db->update('bmwregistration', $data);
	}
}


function get_occupier_on_division_data($division)
{
	$query = $this->db->query(" select occupier_id, cust_code, occu_name, name, category_name ,area_name  from bmwregistration r, category_data_entity c, division_data_entity d,  area_data_entity a where r.occu_area=a.area_id and r.occu_division=d.div_id and r.occu_category =c.cat_id and r.occu_division = '$division' ");
	return $query->result();
}
function get_records_daily_route()
{
	$route_master_id = $this->uri->segment('3');

	$date = date('Y-m-d',strtotime($this->input->post('from')));
$query = $this->db->query("select one.*,nine.mpcb_zone_name,five.zonename,two.ward_name,three.loc_name,six.area_name from (select b.*,r.route_name,name, r.route_master_id from routemaster r,bmwregistration b,division_data_entity d where r.route_master_id = b.occu_route_id and b.occu_division=d.div_id and is_closed = '0' and find_in_set($route_master_id, b.occu_route_id)) as one 
LEFT JOIN (select * from zone_master) as five on (one.zone=five.z_id)
LEFT JOIN (select * from ward_data_entity) as two on (one.occu_ward=two.ward_id)
LEFT JOIN (select * from location_data_entity l) as three on (one.occu_location_id=three.loc_id)
LEFT JOIN (select * from area_data_entity) as six on(one.occu_area= six.area_id)
left join (select * from mpcb_zone) as nine on (one.mpcb_zone = nine.mpcb_z_id)
order by one.route_name");

	return $query->result();
}

function get_daily_route()
{
	$route_master_id = $this->uri->segment('3');
	$query = $this->db->query("select  * from routemaster where route_master_id='$route_master_id'");

	return $query->result();
}
function add_occupier_route_data()
{
	

$data = array(
	'pickup_date' => date('Y-m-d',strtotime($this->input->post('pickup_date'))),
	'route_master_id' => $this->input->post('route_master_id'),
	'occupier_id' => $this->input->post('occupier_id'),
	'created_by' => $this->session->userdata('user_id'),
	'created_date' => date('Y-m-d H:i:s')

);
$this->db->insert('occupier_route_details',$data);
$insert_id=$this->db->insert_id();

$uid = $this->session->userdata('user_id');
$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
$ci = get_instance();
$ci->load->helper('log');
$log_msg=add_log_entry($uid,1,$page_name[1],'occupier_route_details','occupier_r_id',$insert_id);
return $insert_id;


}

function get_occupier_route_data()
{
	// $query = $this->db->query("select * from occupier_route_details order by pickup_date desc");
	$query = $this->db->query("select one.*, two.occupier_id,two.occu_name, two.is_closed, two.cust_code, three.route_name from occupier_route_details one, bmwregistration two, routemaster three where one.occupier_id=two.occupier_id and one.route_master_id=three.route_master_id order by one.pickup_date desc");

	return $query->result();
}

function get_occupier_route($id)
{
	$query = $this->db->query("select zonename from zone_master where z_id='$id'");
	return $query->row('zonename');
}

function delete_occupier_route_details($id)
{
$query=$this->db->query("delete from occupier_route_details where occupier_r_id='$id'");
return true;
}
function update_daily_route_data($id)
{

	$data = array(
		'machine_no' => $this->input->post('machine_no'),
		'vehicle_id' => $this->input->post('vehicle_id'),
		'driver_id' => $this->input->post('driver_id'),

	);
	$this->db->where('r_id', $id);
	$res = $this->db->update('route_details', $data);


	if ($id) {
		$user_se_id = $this->session->userdata('user_id');
		$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg = add_log_entry($user_se_id, 2, $page_name[1], 'route_details', 'r_id', $id);

	}
	return $id;

}

function delete_daily_route_data($r_id)
{
	$this->db->where('r_id', $r_id);
	$res=$this->db->delete('route_details');
	if($res)
	{
		$user_se_id=$this->session->userdata('session_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg = add_log_entry($user_se_id, 3, $page_name[1], 'route_details', 'r_id', $r_id);
		return true;
	}
	else
	{
		return false;
	}

}
function get_routedetails_by_id_date($route_id, $date)
{
	$query=$this->db->query("select * from route_details where route_master_id=$route_id and route_date='$date'");
	return $query->result();
}
/**************************   end modle***********************************************/
}
