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
        $phone_num= $this->input->post('mobile_no');

        $route_details= "Route Name:".$name." | Mobile No. :".$phone_num;

        $data = array(
            'route_name' => $name,
            'route_mobile_number' => $phone_num,
        );
        $this->db->insert('routemaster', $data);
        $user_se_id=$this->session->userdata('user_id');
        $session_id=$this->session->userdata('session_id');
        $ci = get_instance();
        $ci->load->helper('log');
        add_record($user_se_id,$session_id,'routemaster','Route Master Details',$route_details,'1','');

        return $flag;
    }
    function update_route_master()
    {
        $id=$this->input->post('id');
        $name=$this->input->post('name');
        $phone_num= $this->input->post('mobile_no');

        $route_details= "Route Name:".$name." | Mobile No. :".$phone_num;

        $data = array(
            'route_name' => $name,
            'route_mobile_number' => $phone_num,
        );
        $this->db->where('route_master_id',$id);
        $res=$this->db->update('routemaster', $data);
        if($res==1)
        {
        $user_se_id=$this->session->userdata('user_id');
        $session_id=$this->session->userdata('session_id');
        $ci = get_instance();
        $ci->load->helper('log');
        add_record($user_se_id,$session_id,'routemaster','Route Master Details',$route_details,'2','');
        return true;
        }
        else
        {
        return false;
        }
    }
    function delete_route_master($id)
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
		$this->db->order_by('route_name','asc');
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

		$user_se_id=$this->session->userdata('user_id');
		$session_id=$this->session->userdata('session_id');
		$ci = get_instance();
		$ci->load->helper('log');
	    add_record($user_se_id,$session_id,'routedetails','Route Details',$route_details,'3','');
	}

	function get_records_by_id($id)
	{
		$this->db->where('route_master_id', $id);
		$query = $this->db->get('routemaster');
		return $query->result();
	}
	function get_route_name($id)
	{
		$query=$this->db->query("select route_name from routemaster where route_master_id='$id';");
		return $query->row('route_name');
	}

	function add_record()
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
		$hce_id = $this->input->post('hce_id');

		$collection_mode=$this->input->post('myradio');
		if($collection_mode == 'hce')
		{
			$type ="HCE";
			$this->load->model('pmc/occupier/occupier_model');
			$stop_name=$this->occupier_model->get_records_by_id_as_row($hce_id);
		}
		else
		{
			$type= "CP";
			$stop_name= $this->input->post('cp_name');
		}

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
		$route_details="Route:".$route_name." | TYPE".$type." | Stop:".$stop_name." | Address".$address." | Arrival Time:".$arrival_time." | Departure Time:".$departure_time;
		$user_se_id=$this->session->userdata('user_id');
		$session_id=$this->session->userdata('session_id');
		$ci = get_instance();
		$ci->load->helper('log');
	    add_record($user_se_id,$session_id,'routedetails','Route Details',$route_details,'1','');
		return $insert_id;
	}

	function update_record($id)
	{
		$route_master_id = $this->input->post('route_master_id');
		$address=$this->input->post('address');
		$arrival_time = $this->input->post('arrival_time');
		$departure_time = $this->input->post('departure_time');
		$waiting_time = (strtotime($departure_time)-strtotime($arrival_time))/60;
		$travel_time_for_next= $this->input->post('travel_time');
		$hce_id = $this->input->post('hce_id');
		$stop_name= $this->input->post('cp_name');
		$collection_mode=$this->input->post('myradio');
		$type= "CP";
		if($collection_mode == 'hce')
		{
			$type ="HCE";
			$this->load->model('pmc/occupier/occupier_model');
			$stop_name=$this->occupier_model->get_records_by_id_as_row($this->input->post('hce_id'));
		}
		//$route_name=$this->get_route_name($route_master_id);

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

		$user_se_id=$this->session->userdata('user_id');
		$session_id=$this->session->userdata('session_id');
		$ci = get_instance();
		$ci->load->helper('log');
	    add_record($user_se_id,$session_id,'routedetails','Route Details',$route_details,'2','');
		return $route_master_id;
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
		$query = $this->db->query("select m.route_name,m.route_master_id,m.route_mobile_number,BarcodeMachNo,reg_no,r.driver_firstname ,r.driver_id, d.driver_telephone ,d.driver_mobile,
								  d.driver_lastname from latest_route_records r , routemaster m ,driver_data_entity d where r.route_master_id=m.route_master_id and r.driver_id = d.driver_id");
		return $query->result();
	}
	function get_todays_update()
	{
		$date = date('Y-m-d');
		$query = $this->db->query("select count(*) as updatecount from daily_details where Date1='$date';");
		return $query->row('updatecount');
	}
	function last_update_date()
	{
		$query = $this->db->query("select max(Date1) as last_update from daily_details;");
		return $query->row('last_update');
	}
	function add_record_by_route_id()
	{
		$data = array(
			'RouteID' => $this->input->post('route_master_id'),
			'VehicalID' => $this->input->post('vehicle_id'),
			'DriverID' => $this->input->post('driver_id'),
			'Date1' => $this->input->post('from'),
			'BarcodeMachNo' =>  $this->input->post('machine_no')
		);

		$this->db->insert('daily_details',$data);

       $route_details="Route Id :".$this->input->post('route_master_id')." | Date:".$this->input->post('from')." | Vechicle ID :".$this->input->post('vehicle_id').
       " | Driver ID:".$this->input->post('driver_id'). " | Machine No:".$this->input->post('machine_no');

        $user_se_id=$this->session->userdata('user_id');
        $session_id=$this->session->userdata('session_id');
        $ci = get_instance();
        $ci->load->helper('log');
        add_record($user_se_id,$session_id,'daily_details','Daily Route Details',$route_details,'1','');

		return;
	}

	function get_latest_route_records()
	{
		$query = $this->db->query("select top 6 distinct route_name,route_master_id,reg_no,driver_firstname from passco_db.daily_details,passco_db.vehicle_data_entity,passco_db.driver_data_entity,passco_db.routemaster
		where daily_details.VehicalID=vehicle_data_entity.vehicle_id
		and	daily_details.DriverID=driver_data_entity.driver_id
		and routemaster.route_master_id=daily_details.RouteID order by Date1 desc");
		return $query->result();
	}

}