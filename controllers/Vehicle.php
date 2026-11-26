<?php date_default_timezone_set('Asia/Kolkata');


class Vehicle extends CI_Controller {
	public function __construct()
    {
             parent::__construct();
             $this->is_logged_in();
    }
    function is_logged_in()
    {
        $is_logged_in = $this->session->userdata('is_logged_in');
        if(!isset($is_logged_in) || $is_logged_in != true)
        {
            echo 'You don\'t have permission to access this page. <a href="../login">Login</a>';
           // redirect('login/');
            die();
        }
    }

//////////////////////////////////////////Add Vehival Details Start////////////////////////////////////////	
	
	function add_vehicle() {
		$data['title'] = "Vehicle Details";
		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records']=$this->vehicle_model->get_records();
		$data['vehi_id']="";
		$data['main_content']='vehicle/add_vehical';
		$this->load->view('includes/template',$data);
	}
	function add_vehicle_with_id($vehi_id) {
		$data['title'] = "Vehicle Details";
		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records']=$this->vehicle_model->get_records();
		$data['vehi_id']=$vehi_id;
		$data['main_content']='vehicle/add_vehical';
		$this->load->view('includes/template',$data);
	}
	
	function view_vehicle_list()
	 {
	 	$this->load->model('vehicle/vehicle_model');
	 	$data['vehical_records']=$this->vehicle_model->get_records();
	 	$data['main_content'] = 'vehicle/vehicle_list';

		$this->load->view('includes/template', $data);
	 }
	
	function add_records(){
		$data['title'] = "vehicle Details";
		$this->load->model('vehicle/vehicle_model');
		$flag=$this->vehicle_model->add_vehicle();
		if($flag == 0)
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('vehicle/view_vehicle_list');
		}
		else
		{
			$this->session->set_flashdata('error','RTO Registration No Already Exist');
			redirect('vehicle/add_vehicle');
		}
	}

	function update_vehicle()	{
		$data['title'] = "Vehicle Details";
		$this->load->model('vehicle/vehicle_model');
		$id= $this->vehicle_model->update_vehicle();
		if($id==1)
		{
			$this->load->model('Login_model');
		    $this->Login_model->alert_for_expiry();
				
			$this->session->set_flashdata('success','Record Successfully Updated');
			redirect('vehicle/view_vehicle_list');
		}
        else
        {
            $this->session->set_flashdata('error','RTO Registration No Already Exist');
            redirect('vehicle/view_vehicle_list');
        }
	}

	function edit_vehicle()
	{
		$data['title'] = "Vehicle Details";
		$id=$this->input->post('vehical');
		$this->load->model('vehicle/vehicle_model');
		$data['vehicle_details']=$this->vehicle_model->get_records_by_id($id);
		$data['vehical_records']=$this->vehicle_model->get_records();
		$data['vehi_id']=$id;
		$data['main_content'] = 'vehicle/edit_vehical';
		$this->load->view('includes/template', $data);
	}

	function delete_vehicle()
	{
		$id = $this->input->post('post_id');
		$this->load->model('vehicle/vehicle_model');
		$res=$this->vehicle_model->delete_record($id);
		echo $res;
	}

//////////////////////////////////////////Vehical Details End//////////////////////////////////

///////////////////////////////// Driver Details Start /////////////////////////////

	function add_driver() {
		$data['title'] = "Driver Details";
		$this->load->model('vehicle/vehicle_model');
		$data['driver_records']=$this->vehicle_model->get_records_sort_by_order();
		$data['driv_id']="";
		$data['main_content']='vehicle/add_driver';
		$this->load->view('includes/template',$data);
	}
	
	function add_driver_with_id($driv_id) {
		$data['title'] = "Driver Details";
		$this->load->model('vehicle/vehicle_model');
		$data['driver_records']=$this->vehicle_model->get_records_sort_by_order();
		$data['driv_id']=$driv_id;

		$data['main_content']='vehicle/add_driver';
		$this->load->view('includes/template',$data);
	}
	
	function check_driver_age()
		{
			$driver_dob = $this->input->post('driver_dob');
			$dob = strtotime($driver_dob);
			$current_time = time();
			$age_years = date('Y',$current_time) - date('Y',$dob);
			
			if($age_years>18)
			{
				echo 0;
			}
			else {
				echo 1;
			}
		}


	//Driver Data
  function add_driver_records()
  {
  		$this->load->model('vehicle/vehicle_model');
		$flag=$this->vehicle_model->add_driver_records();
		if($flag == 0)
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('vehicle/view_driver_list');
		}
		else
		{
			$this->session->set_flashdata('error','Driver License No Already Exist');
			redirect('vehicle/add_driver');
		}
  }

     function view_driver_list()
	 {
	 	$this->load->model('vehicle/vehicle_model');
		$data['driver_records']=$this->vehicle_model->get_driver_records();
	 	$data['main_content'] = 'vehicle/driver_list';

		$this->load->view('includes/template', $data);		
	 }

	public function edit_driver()
	{
		$data['title'] = "Driver Details";
		$id=$this->input->post('driver');
		$this->load->model('vehicle/vehicle_model');
		$data['driver_details']=$this->vehicle_model->get_driver_records_byid($id);
		$data['driver_records']=$this->vehicle_model->get_driver_records();
		$data['driv_id']=$id;
		$data['main_content'] = 'vehicle/edit_driver';
		$this->load->view('includes/template', $data);
	}

	function update_driver()
	{
		$data['title'] = "Driver Details";
		$this->load->model('vehicle/vehicle_model');
		$id = $this->vehicle_model->update_driver_records();
		if($id==1)
		{
			$this->load->model('Login_model');
            $this->Login_model->alert_for_expiry();
			$this->session->set_flashdata('success','Record Successfully Updated');
			redirect('vehicle/view_driver_list');
		}
        else
        {
            $this->session->set_flashdata('error','Driver License No Already Exist');
            redirect('vehicle/view_driver_list');
        }
	}
  function delete_driver()
  {
  		$id = $this->input->post('post_id');
		$this->load->model('vehicle/vehicle_model');
		$res=$this->vehicle_model->delete_driver_record($id);
		echo $res;
  }
  //show vehicle
	function show_vehicle_details()
	{
		$data['title'] = "Vehicle Details";
		$data['from']=date('Y-m-d');
		$data['expiry_type']= $this->input->post('expiry_type');
		$this->load->model('vehicle/vehicle_model');
		$data['vehicle_records_insexp']=array();
		$data['vehicle_records_regexp']=array();
		$data['vehicle_records_rtoexp']=array();
		$data['vehicle_records_mpcbexp']=array();
		$data['vehicle_records_pucexp']=array();
		$data['vehicle_records_hydroexp']=array();
		$data['main_content'] = 'vehicle/show_vehicle';
		$this->load->view('includes/template', $data);
	}
	function get_vehicle_details()
	{
  		$data['title'] = "Vehicle Details";
		$data['from']=$this->input->post('from');
		$data['expiry_type']= $this->uri->segment('3');
		if(!$data['expiry_type'])
		{
			$data['expiry_type']= $this->input->post('expiry_type');
		}
		
		if(!$data['from'])
		{
			$data['from'] = date('Y-m-d');
		}
		$this->load->model('vehicle/vehicle_model');
		$data['vehicle_records_insexp']=$this->vehicle_model->get_vehicle_Insurance_expriry_datewise($data['from']);
		$data['vehicle_records_regexp']=$this->vehicle_model->get_vehicle_registration_expriry_datewise($data['from']);
		$data['vehicle_records_rtoexp']=$this->vehicle_model->get_vehicle_rtofitness_expriry_datewise($data['from']);
		$data['vehicle_records_mpcbexp']=$this->vehicle_model->get_vehicle_mpcbaut_expriry_datewise($data['from']);
		$data['vehicle_records_pucexp']=$this->vehicle_model->get_vehicle_puccerti_expriry_datewise($data['from']);
		$data['vehicle_records_hydroexp']=$this->vehicle_model->get_vehicle_hydrotest_expriry_datewise($data['from']);
		$data['main_content'] = 'vehicle/show_vehicle';
		$this->load->view('includes/template', $data);
	}

	function export_vehicle_expiry()
	{
		$data['title'] = "Vehicle Details";
		$data['from']=$this->input->post('from');
		if(!$data['from'])
		{
			$data['from'] = date('Y-m-d');
		}
		$this->load->model('vehicle/vehicle_model');
		$data['vehicle_records_insexp']=$this->vehicle_model->get_vehicle_Insurance_expriry_datewise($data['from']);
		$data['vehicle_records_regexp']=$this->vehicle_model->get_vehicle_registration_expriry_datewise($data['from']);
		$data['vehicle_records_rtoexp']=$this->vehicle_model->get_vehicle_rtofitness_expriry_datewise($data['from']);
		$data['vehicle_records_mpcbexp']=$this->vehicle_model->get_vehicle_mpcbaut_expriry_datewise($data['from']);
		$data['vehicle_records_pucexp']=$this->vehicle_model->get_vehicle_puccerti_expriry_datewise($data['from']);
		$data['vehicle_records_hydroexp']=$this->vehicle_model->get_vehicle_hydrotest_expriry_datewise($data['from']);
		$this->load->view('excel_reports/export_vehicle_expiry', $data);
	}
	function print_vehicle_expiry_date()
	{
		$data['title'] = "Vehicle Details";
		$data['from']=$this->input->post('from');
		if(!$data['from'])
		{
			$data['from'] = date('Y-m-d');
		}
		$this->load->model('vehicle/vehicle_model');
		$data['vehicle_records_insexp']=$this->vehicle_model->get_vehicle_Insurance_expriry_datewise($data['from']);
		$data['vehicle_records_regexp']=$this->vehicle_model->get_vehicle_registration_expriry_datewise($data['from']);
		$data['vehicle_records_rtoexp']=$this->vehicle_model->get_vehicle_rtofitness_expriry_datewise($data['from']);
		$data['vehicle_records_mpcbexp']=$this->vehicle_model->get_vehicle_mpcbaut_expriry_datewise($data['from']);
		$data['vehicle_records_pucexp']=$this->vehicle_model->get_vehicle_puccerti_expriry_datewise($data['from']);
		$data['vehicle_records_hydroexp']=$this->vehicle_model->get_vehicle_hydrotest_expriry_datewise($data['from']);
		$this->load->view('prints/print_vehicle_expiry', $data);
	}
///////////////////////////////////// Vehicle Report//////////////////////////////////////////
		
		function vehicle_travel() // in use
		{
			$data['title'] = "Vehicle Travel Details";
			$data['from'] = date('d-m-Y');
			$data['to'] = date('d-m-Y');
			$data['main_content']='others/view_vehicle_travel';
			$this->load->view('includes/template',$data);
		}

		function get_vehicle_travel() // in use
		{
			$data['title'] = "Vehicle Travel Details";
			$data['from']=$this->input->post("from");
			$data['to']=$this->input->post("to");
			$this->load->model('vehicle/vehicle_model');
			$data['records'] =$this->vehicle_model->get_vehicle_records();
			$data['main_content']='others/view_vehicle_travel';
			$this->load->view('includes/template',$data);
		}

		function export_vehicle_travel()
		{
			$data['title'] = "Vehicle Travel Details";
			$this->load->model('report_model/report_model');
			$data['print_company_name']=$this->report_model->get_company_details_print();
			$data['from']=$this->input->post("from");
			$data['to']=$this->input->post("to");
			$this->load->model('vehicle/vehicle_model');
			$data['records'] =$this->vehicle_model->get_vehicle_records();
			$this->load->view('excel_reports/export_vehicle_travel',$data);
		}

		function print_vehicle_travel()
		{
			$data['title'] = "Vehicle Travel Details";
			$this->load->model('report_model/report_model');
			$data['print_company_name']=$this->report_model->get_company_details_print();
			$data['from']=$this->input->post("from");
			$data['to']=$this->input->post("to");
			$this->load->model('vehicle/vehicle_model');
			$data['records'] =$this->vehicle_model->get_vehicle_records();
			$this->load->view('prints/print_vehicle_travel',$data);
		}

/////////////////////////////////////Annual Summary Start/////////////////////////////////////////////
		function annual_summary()
		{
			$data['title'] = "Annual Summary ";
			$data['from']=date('Y-m-d');
			$data['to']=date('Y-m-d');
			$data['main_content']='others/view_annual_summary';
			$this->load->view('includes/template',$data);
		}

		function get_annual_summary()
		{
			$data['title'] = "Annual Summary ";
			$data['from']=$this->input->post("from");
			$data['to']=$this->input->post("to");
			$data['main_content']='others/view_annual_summary';
			$this->load->view('includes/template',$data);
		}
		
		function annual_certificate()
		{
			$data['title'] = "Annual Certificate ";
			$this->load->model('bags/Bag_purchase_model');
			$data['occu_records']=$this->Bag_purchase_model->get_occupier_details();
			//$data['from_date']=date('Y');
			$data['ref_date']=date('Y-m-d');
			$data['cust_code']="";
			$data['occupier_display_name'] ="";
			$data['occupier_id']="";
             $data['ref_name']='';
	        $this->load->model('admin/finance_model');
	        $temp['temp'] =$this->finance_model->get_active_fin_year_descr();
	        $from_date=$temp['temp']->from_date;
	        $to_date=$temp['temp']->to_date;
	        $data['from_date'] =date('Y',strtotime($from_date))-1;
	        $data['to_date'] =$to_date;
			$data['main_content']='others/view_anual_certificate';
			$this->load->view('includes/template',$data);
		}

		function get_annual_certificate()
		{
			$data['title'] = "Annual Certificate ";
			$this->load->model('bags/Bag_purchase_model');
			$data['occu_records']=$this->Bag_purchase_model->get_occupier_details();
			$data['from_date'] = $this->input->post('from_date');
			$data['ref_date'] = $this->input->post('ref_date');
			$data['cust_code']="";
			$data['occupier_display_name'] ="";
			$data['occupier_id']="";
			$data['main_content']='others/view_anual_certificate';
			$this->load->view('includes/template',$data);

		}
/////////////////////////////////////Annual Summary End/////////////////////////////////////////////

////// EMAIL and Mobile HISTORY
		
		
		function view_email_history() {
			
			$data['title']="Email History";
			
			$data['from'] = date('d-m-Y');
			
			$data['to'] = date('d-m-Y');
			
			$data['main_content']='vehicle/view_email_history';
	
			$this->load->view('includes/template',$data);
		
		}
		
		function get_email_history(){
			
			$data['title']="Email History";
			
			$data['from']=$this->input->post('from');
			$data['to']=$this->input->post('to');
			
			$this->load->model('vehicle/vehicle_model');
			$data['records'] = $this->vehicle_model->get_mail_details($data['from'],$data['to']);
			
			$data['main_content']='vehicle/view_email_history';
			
			$this->load->view('includes/template',$data);
		
		}
		
		function export_email_history()
		{			
			$data['title']="Email History";	
			$this->load->model('report_model/report_model');
			$data['print_company_name']=$this->report_model->get_company_details_print();		
			$data['from']=$this->input->post('from');
			$data['to']=$this->input->post('to');
			
			$this->load->model('vehicle/vehicle_model');
			$data['records'] = $this->vehicle_model->get_mail_details($data['from'],$data['to']);
			
			//$data['main_content']='excel_report/export_email_history';			
			$this->load->view('excel_reports/export_email_history',$data);		
		}
//// message
		
		function view_message_history() {
			
			$data['title']="Message History";
			
			$data['from'] = date('d-m-Y');
			
			$data['to'] = date('d-m-Y');
			
			$data['main_content']='vehicle/view_message_history';
	
			$this->load->view('includes/template',$data);
		
		}
		
		function get_message_history(){
			
			$data['title']="Message History";
			
			$data['from']=$this->input->post('from');
			$data['to']=$this->input->post('to');
			
			$this->load->model('vehicle/vehicle_model');
			$data['records'] = $this->vehicle_model->get_msg_details($data['from'],$data['to']);
			
			$data['main_content']='vehicle/view_message_history';			
			$this->load->view('includes/template',$data);
		
		}
		
//////////////////////////////////////////////////////////////////////////////////////////////////////	
	}

?>

