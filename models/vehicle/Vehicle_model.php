<?php date_default_timezone_set('Asia/Kolkata');
/**
 * Vehicle class
 */
class Vehicle_model extends CI_Model {

	function get_records()
	{
		$query=$this->db->query("SELECT * from vehicle_data_entity order by reg_no");
		return $query->result();
	}
	function get_not_expired_vehicle_list()
	{
		$date=date('Y-m-d');
		$query=$this->db->query("SELECT * from vehicle_data_entity where reg_expiry > '$date' order by reg_no");
		return $query->result();
	}
	function get_driver_records()
	{
		$query=$this->db->query("SELECT * from driver_data_entity where cancel=0 ");		
		return $query->result();
	}
	function get_records_sort_by_order()
	{
		$date=date('Y-m-d');
		$query=$this->db->query("SELECT * from driver_data_entity where driver_lic_expiry > '$date' and cancel=0 order by driver_firstname");		
		return $query->result();
	}
	function get_records_by_id($id)
	{
		$id=$this->uri->segment('3');
		$this->db->where('vehicle_id', $id);
		$query = $this->db->get('vehicle_data_entity');

		return $query->result();
	}
	//license expirary date
	function get_driver_details_reg_datewise($from)
	{
	   	/*	
	   	$this->db->where('driver_lic_expiry <=' ,$from);
		$query = $this->db->get('er driver_data_entity');
		*/
		$from1=date('Y-m-d',strtotime($from));
		$after30day = date('Y-m-d', strtotime("$from1 +30 day"));
		$query=$this->db->query("SELECT * from driver_data_entity where driver_lic_expiry between '$from1' and '$after30day' || driver_lic_expiry < '$from1' and cancel=0");
		return $query->result();
	}
	//vehicle expiry date
	function get_vehicle_Insurance_expriry_datewise($from)
	{
		$from1=date('Y-m-d',strtotime($from));
		$after30day = date('Y-m-d', strtotime("$from1 +30 day"));
		$query=$this->db->query("select * from vehicle_data_entity where insurance_date between '$from1' and '$after30day' || insurance_date < '$from1' ");
		return $query->result();
	}
	function get_vehicle_registration_expriry_datewise($from)
	{
		$from1=date('Y-m-d',strtotime($from));
		$after30day = date('Y-m-d', strtotime("$from1 +30 day"));
		$query=$this->db->query("select * from vehicle_data_entity where reg_expiry between '$from1' and '$after30day' || reg_expiry < '$from1' ");
		return $query->result();
	}
	function get_vehicle_rtofitness_expriry_datewise($from)
	{
		$from1=date('Y-m-d',strtotime($from));
		$after30day = date('Y-m-d', strtotime("$from1 +30 day"));
		$query=$this->db->query("select * from vehicle_data_entity where rto_fit_date between '$from1' and '$after30day' || rto_fit_date < '$from1' ");
		return $query->result();
	}
	function get_vehicle_mpcbaut_expriry_datewise($from)
	{
		$from1=date('Y-m-d',strtotime($from));
		$after30day = date('Y-m-d', strtotime("$from1 +30 day"));
		$query=$this->db->query("select * from vehicle_data_entity where mpcb_date between '$from1' and '$after30day' || mpcb_date < '$from1' ");
		return $query->result();
	}
	function get_vehicle_puccerti_expriry_datewise($from)
	{
		$from1=date('Y-m-d',strtotime($from));
		$after30day = date('Y-m-d', strtotime("$from1 +30 day"));
		$query=$this->db->query("select * from vehicle_data_entity where puc_date between '$from1' and '$after30day' || puc_date < '$from1' ");
		return $query->result();
	}
	function get_vehicle_hydrotest_expriry_datewise($from)
	{
		$from1=date('Y-m-d',strtotime($from));
		$after30day = date('Y-m-d', strtotime("$from1 +30 day"));
		$query=$this->db->query("select * from vehicle_data_entity where hydro_date>=DATE_ADD('$from1', INTERVAL -1 MONTH)");
		return $query->result();
	}
    function get_vehicle_records()
    {
		$from_date = date('Y-m-d',strtotime($this->input->post('from')));
	    $to_date = date('Y-m-d',strtotime($this->input->post('to')));
		$query=$this->db->query("select r.route_name, rd.machine_no, rd.route_date, v.reg_no, d.driver_firstname, d.driver_lastname, d.driver_mobile from routemaster r, route_details rd, vehicle_data_entity v, driver_data_entity d where r.route_master_id = rd.route_master_id and rd.vehicle_id = v.vehicle_id and rd.driver_id = d.driver_id and rd.route_date between '$from_date' and '$to_date' order by route_date");
		return $query->result();
	}

	function get_vehicle_detils($id)
	{
		$query=$this->db->query("select * from vehicle_data_entity where vehicle_id='$id';");
		$temp['records']=$query->result();
		foreach ($temp['records'] as $row)
		{
			$reg_no = $row->reg_no;
			$reg_expiry= $row->reg_expiry;
			$mpcb_date =$row->mpcb_date;
			$hydro_date=$row->hydro_date;
		}
		$vehicle_details="RTO Reg NO:".$reg_no."RTO Reg Exp:".$reg_expiry."MPCB Auth valid:".$mpcb_date."Hydro Test:".$hydro_date;
		return $vehicle_details;
	}
	
	function delete_record($id)
	{
		$vehicle_details=$this->get_vehicle_detils($id);
		$this->db->where('vehicle_id', $id);
		$res=$this->db->delete('vehicle_data_entity');
		if($res){
		$user_se_id=$this->session->userdata('session_id');			
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($user_se_id,3,$page_name[1],'vehicle_data_entity','vehicle_id',$id);
		return true;
		}	
		else {
		return false;	
		}
	}
	
	public function add_vehicle()
	{
		$reg_no = $this->input->post('reg_no');
		$flag=0;
		$query = $this->db->query("select * from vehicle_data_entity where reg_no = '$reg_no'");
		if($query->num_rows()>= 1)
		{
			$flag = 1;
			return $flag;
		}
		$today_date = date('Y-m-d');
		/*$time=strtotime($this->input->post('hydro_date'));//Hydro date :".$hydro_date." |
		$hydro_date=date('Y-m-d',$time);*/
		$time=strtotime($this->input->post('mpcb_date'));
		$mpcb_date=date('Y-m-d',$time);
		$time=strtotime($this->input->post('ins_date'));
		$ins_date=date('Y-m-d',$time);
		$time=strtotime($this->input->post('date_reg'));
		$date_reg=date('Y-m-d',$time);
		$time=strtotime($this->input->post('reg_expiry'));
		$reg_expiry=date('Y-m-d',$time);
		$trans_make=$this->input->post('trans_make');
		$reg_no= $this->input->post('reg_no');
		$puc_date=$this->input->post('puc');
		$puc_certificate_no= $this->input->post('puc_certificate_no');
		$insurance = $this->input->post('insurance');
		$out_source = $this->input->post('out_source');
		
		$rto_fit = date('Y-m-d',strtotime($this->input->post('rto_fit')));
		$puc_date = date('Y-m-d',strtotime($this->input->post('puc_certificate_date')));
		

		$data = array(
		    'puc_certificate_no' => $this->input->post('puc_certificate_no'),
			'trans_make' => $this->input->post('trans_make'),
			'reg_no' => $reg_no,
			'date_reg' => $date_reg,
			'reg_expiry' => $reg_expiry,
			'chassis_no' => $this->input->post('chassis_no'),
			'rto_fit' => $rto_fit,
			//'hydro_date' => $hydro_date,
			'puc_date' => $puc_date,
			'mpcb_auth' => $this->input->post('mpcb_auth'),
			'mpcb_date' => $mpcb_date,
			'insurance' => $this->input->post('insurance'),
			'insurance_company' => $this->input->post('out_source'),
			'insurance_date' =>$ins_date,
			'engine_no' =>$this->input->post('engine_no'),
		);
		$this->db->insert('vehicle_data_entity', $data);
		$insert_id=$this->db->insert_id();
		
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,1,$page_name[1],'vehicle_data_entity','vehicle_id',$insert_id);		   
        return $flag;
		
	}

	function update_vehicle()
	{
		/*$time=strtotime($this->input->post('hydro_date'));// Hydro date :".$hydro_date." |
		$hydro_date=date('Y-m-d',$time);*/
	//	$time=$this->input->post('mpcb_date');
		
	//	$mpcb_date=date('Y-m-d',$time);
		
	//	$time=strtotime($this->input->post('ins_date'));
		
	//	$ins_date=date('Y-m-d',$time);
	//	$time=strtotime($this->input->post('date_reg'));
	//	$date_reg=date('Y-m-d',$time);
	//	$time=strtotime($this->input->post('reg_expiry'));
	//	$reg_expiry=date('Y-m-d',$time);

	//	$reg_no= $this->input->post('reg_no');
		
		$id=$this->input->post('vehicle_id');
		$data = array(
			'trans_make' => $this->input->post('trans_make'),   // vehical make
			'reg_no' => $this->input->post('reg_no'),     		// registration no
			'date_reg' => date('Y-m-d',strtotime($this->input->post('date_reg'))),		// RTO registration Date
			'reg_expiry' => date('Y-m-d',strtotime($this->input->post('reg_expiry'))),	// RTO regis valid till
			'chassis_no' => $this->input->post('chassis_no'), 	// chassis no
			'engine_no' =>$this->input->post('engine_no'),		// Engine No
			'rto_fit' => date('Y-m-d',strtotime($this->input->post('rto_fit'))),			//RTO fitness valid till
			'puc_certificate_no' => $this->input->post('puc_certificate_no'), //PUC certificate no
			'puc_date' => date('Y-m-d',strtotime($this->input->post('puc'))), 	// PUC certificate date
			'mpcb_auth' => $this->input->post('mpcb_auth'), //mpcb authorised
			'mpcb_date' =>date('Y-m-d',strtotime($this->input->post('mpcb_date'))), //mpcb date
			'insurance' => $this->input->post('insurance'),	// insurance no	
			'insurance_company' => $this->input->post('out_source'),	// insurance company
			'insurance_date' => date('Y-m-d',strtotime($this->input->post('ins_date'))),		//insurance date
			
		);
		$this->db->where('vehicle_id',$id);
		$res=$this->db->update('vehicle_data_entity', $data);
        if($res)
        {
        	
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,2,$page_name[1],'vehicle_data_entity','vehicle_id',$id);		   
        	
		return true;
        }
        else {
         return false;
        }
	}

	function add_driver_records()
	{
		$driver_dob=date('Y-m-d',strtotime($this->input->post('driver_dob')));
		$driver_date_of_joining=date('Y-m-d',strtotime($this->input->post('driver_date_of_joining')));
		$driver_lic_expiry=date('Y-m-d',strtotime($this->input->post('driver_lic_expiry')));
		$today_date = date('Y-m-d');
		$driver_firstname = $this->input->post('driver_firstname');
		$driver_lastname= $this->input->post('driver_lastname');
		$driver_lienseno = $this->input->post('driver_lienseno');
		//$driver_lic_expiry=$this->input->post('driver_lic_expiry');
		$driver_add1 = $this->input->post('driver_add1');
		$driver_add2 = $this->input->post('driver_add2');
		$driver_city = $this->input->post('driver_city');
		$driver_state = $this->input->post('driver_state');

		$flag=0;
        $query = $this->db->query("select  * from driver_data_entity where driver_lienseno = '$driver_lienseno'");
		if($query->num_rows()>= 1)
		{
			$flag = 1;
			return $flag;
		}

		$data = array(
			'driver_firstname' => $this->input->post('driver_firstname'),
			'driver_lastname' => $this->input->post('driver_lastname'),
			'driver_telephone' => $this->input->post('driver_telephone'),
			'driver_mobile' => $this->input->post('driver_mobile'),
			'driver_add1' => $this->input->post('driver_add1'),
			'driver_add2' => $this->input->post('driver_add2'),
			'driver_city' => $this->input->post('driver_city'),
			'driver_state' => $this->input->post('driver_state'),
			'driver_dob' => $driver_dob,
			'driver_refrence' => $this->input->post('driver_refrence'),
			'driver_lienseno' => $this->input->post('driver_lienseno'),
			'driver_licensing_auth' => $this->input->post('driver_licensing_auth'),
			'driver_date_of_joining' => $driver_date_of_joining,
			'driver_lic_expiry' => $driver_lic_expiry,
			'driver_pincode' => $this->input->post('driver_pincode'),
		  );
		$this->db->insert('driver_data_entity', $data);
		$insert_id=$this->db->insert_id();
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,1,$page_name[1],'driver_data_entity','driver_id',$insert_id);		   
        return $flag;
		
	}
    function get_driver_records_byid()
    {
    	$id=$this->uri->segment('3');  
   		$this->db->where('driver_id', $id);
		$query = $this->db->get('driver_data_entity');
		return $query->result();
    }
	function update_driver_records()
	{
		$driver_dob=date('Y-m-d',strtotime($this->input->post('driver_dob')));
		$driver_date_of_joining=date('Y-m-d',strtotime($this->input->post('driver_date_of_joining')));
		$driver_lic_expiry=date('Y-m-d',strtotime($this->input->post('driver_lic_expiry')));
		$id=$this->input->post('id');
		$driver_firstname = $this->input->post('driver_firstname');
		$driver_lastname= $this->input->post('driver_lastname');
		$driver_lienseno = $this->input->post('driver_lienseno');
		$driver_add1 = $this->input->post('driver_add1');
		$driver_add2 = $this->input->post('driver_add2');
		$driver_city = $this->input->post('driver_city');
		$driver_state = $this->input->post('driver_state');

		$data = array(

			'driver_firstname' => $this->input->post('driver_firstname'),
			'driver_lastname' => $this->input->post('driver_lastname'),
			'driver_telephone' => $this->input->post('driver_telephone'),
			'driver_mobile' => $this->input->post('driver_mobile'),
			'driver_add1' => $this->input->post('driver_add1'),
			'driver_add2' => $this->input->post('driver_add2'),
			'driver_city' => $this->input->post('driver_city'),
			'driver_state' => $this->input->post('driver_state'),
			'driver_dob' => $driver_dob,
			'driver_refrence' => $this->input->post('driver_refrence'),
			'driver_lienseno' => $this->input->post('driver_lienseno'),
			'driver_licensing_auth' => $this->input->post('driver_licensing_auth'),
			'driver_date_of_joining' => $driver_date_of_joining,
			'driver_lic_expiry' => $driver_lic_expiry,
			'driver_pincode' => $this->input->post('driver_pincode'),
			// 'cancel' => $this->input->post('status'),
		);
			$this->db->where('driver_id',$id);
		    $res=$this->db->update('driver_data_entity', $data);
        if($res)
        {
        	
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,2,$page_name[1],'driver_data_entity','driver_id',$id);		   
			
		return true;
        }
        else {
        return false;
        }
	}
	function get_driver_detils($id)
	{
		$query=$this->db->query("select * from driver_data_entity where driver_id='$id';");
		$temp['records']=$query->result();
		foreach ($temp['records'] as $row)
		{
			$driver_firstname = $row->driver_firstname;
			$driver_lastname= $row->driver_lastname;
			$driver_lienseno =$row->driver_lienseno;
			$driver_lic_expiry=$row->driver_lic_expiry;
		}
		$driver_details="Name:".$driver_firstname.$driver_lastname."Liensen no:".$driver_lienseno."License Expiry".$driver_lic_expiry;
		return $driver_details;
	}

	function get_driver_count($id){  					
    				
			
    	$query = $this->db->query("select count(*)as t_count from route_details where driver_id='$id'");
    	return $query->result();
    }

	function delete_driver_record($id)
	{
		$driver_count=$this->get_driver_count($id);
		
		if ($driver_count > 0) {        
			$query = $this->db->query("update driver_data_entity SET cancel = 1 where driver_id = '$id' ");		
				return true;
		} else {
			$this->db->where('driver_id', $id);
			$res = $this->db->delete('driver_data_entity');
			return $res;
		}
		
		if($res){
		$user_se_id=$this->session->userdata('session_id');			
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($user_se_id,3,$page_name[1],'driver_data_entity','driver_id',$id);
		return true;
		}	
		else {
		return false;	
		}
			   
		
		
	}

	function delete_driver_record1($id)
	{
		$driver_details=$this->get_driver_detils($id);

		try{
		$this->db->where('driver_id', $id);
		$this->db->delete('driver_data_entity');
		$db_error = $this->db->error();
		
		if (!empty($db_error)) {
            throw new Exception('Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message']);
            return 1; // unreachable retrun statement !!!
        }
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,3,$page_name[1],'driver_data_entity','driver_id',$id);	
        return 0;
		
		}	
		catch(Exception $e){
			
		}
			   
		
		
	}
	
	function get_mail_details($from, $to){  					
    				
		$from = date('Y-m-d',strtotime($this->input->post('from')));
    	$to = date('Y-m-d',strtotime($this->input->post('to')));
			
    	$query = $this->db->query("select occu_name, cust_code, email_id, created_date,invoice_no from bmwregistration r, email_history e where e.occupier_id = r.occupier_id and date(created_date) between '$from' and '$to'");
    	return $query->result();
    }
	
   function get_msg_details($from, $to)
   { 				
	$from = date('Y-m-d',strtotime($from));
	$to = date('Y-m-d',strtotime($to));
		
	$query = $this->db->query("select occu_name, cust_code, mobile, created_date from bmwregistration r, message_history m where m.occupier_id = r.occupier_id and date(created_date) between '$from' and '$to'");


    	  return $query->result();
    }
}
?>
