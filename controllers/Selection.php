<?php
 date_default_timezone_set('Asia/Kolkata');

class Selection extends CI_Controller
{

    function __construct() {
               parent::__construct();
               $this->is_logged_in();
      }

      function is_logged_in() {
          $is_logged_in = $this->session->userdata('is_logged_in');
          if(!isset($is_logged_in) || $is_logged_in != true)
          {
              echo 'You don\'t have permission to access this page. <a href="../login">Login</a>';
              die();
          }
      }


    function select_day_wise_vehicle()
    {
      $data['title'] = "Day Wise Selection";

      $this->load->model('bags/Bags_master_model');
			$data['occu_records']=$this->Bags_master_model->get_occupier_details();

      $this->load->model('route/Routes_model');
      $data['routes_records'] =$this->Routes_model->get_records();

      $data['main_content'] = 'admin/select_day_wise_vehicle';
  		$this->load->view('includes/template', $data);
    }

    function add_day_wise_selection()
  	{
      $this->load->model('division/pmc_division_model');
      $insert_id=$this->pmc_division_model->add_day_wise_selection_data();
      if($insert_id!='')
      $this->session->set_flashdata('success', 'Record Successfully Saved');
      redirect('selection/select_day_wise_vehicle');
  	}

    function get_occupier() {
  		$this->load->model('division/pmc_division_model');
  		$data['records'] = $this -> pmc_division_model -> get_occupier_records();

      if(!empty($data['records']))
  		$this->load->view('admin/select_occupier', $data);
	}

  function view_barcode_report()
  {
    $data['title']="Barcode Report";
    $data['from'] = date('d-m-Y');
    $data['route_master_id']="";

    $this->load->model('route/Routes_model');
    $data['routes_records'] =$this->Routes_model->get_records();

    $this->load->model('division/pmc_division_model');
    $data['barcode_details']= array();

    $data['main_content']='reports/view_barcode_report';
    $this->load->view('includes/template',$data);
  }

  function get_barcode_report()
  {
    $data['title']="Barcode Report";

    $data['from'] = $this->input->post('from');
    $data['route_master_id']=$this->input->post('route_master_id');
    $from_date =$this->input->post('from');
    $this->load->model('route/Routes_model');
    $data['routes_records'] =$this->Routes_model->get_records();

    $this->load->model('division/pmc_division_model');
    $data['records'] = $this->pmc_division_model->get_cust_no();

    //print_r($data['records']);
    $data['barcode_details']=array();
    foreach($data['records'] as $row1)
    {
      $customer_no =$row1->cust_no ;

      $this->load->model('division/pmc_division_model');
      $data['details'] = $this->pmc_division_model->get_barcode_records($customer_no,$data['from']);
      if($data['details'])
	     {
         array_push($data['barcode_details'],$data['details']);
	     }
    }
      //print_r($data['barcode_details']);

    $data['main_content']='reports/view_barcode_report';
    $this->load->view('includes/template',$data);
  }


  function print_barcode_report()
  {
    $data['title']="Barcode Report";

    $this->load->model('report_model/report_model');
		$data['print_company_name']=$this->report_model->get_company_details_print();

    $data['from'] = $this->input->post('from');
    $data['route_master_id']=$this->input->post('route_master_id');
    $from_date =$this->input->post('from');
    $this->load->model('route/Routes_model');
    $data['routes_records'] =$this->Routes_model->get_records();

    $this->load->model('division/pmc_division_model');
    $data['records'] = $this->pmc_division_model->get_cust_no();

    //print_r($data['records']);
    $data['barcode_details']=array();
    foreach($data['records'] as $row1)
    {
      $customer_no =$row1->cust_no ;

      $this->load->model('division/pmc_division_model');
      $data['details'] = $this->pmc_division_model->get_barcode_records($customer_no,$data['from']);
      if($data['details'])
	     {
         array_push($data['barcode_details'],$data['details']);
	     }
    }

    $this->load->view('prints/print_barcode_report', $data);
  }


  function export_barcode_report()
  {
    $data['title']="Barcode Report";

    $this->load->model('report_model/report_model');
		$data['print_company_name']=$this->report_model->get_company_details_print();

    $data['from'] = $this->input->post('from');
    $data['route_master_id']=$this->input->post('route_master_id');
    $from_date =$this->input->post('from');
    $this->load->model('route/Routes_model');
    $data['routes_records'] =$this->Routes_model->get_records();

    $this->load->model('division/pmc_division_model');
    $data['records'] = $this->pmc_division_model->get_cust_no();

    //print_r($data['records']);
    $data['barcode_details']=array();
    foreach($data['records'] as $row1)
    {
      $customer_no =$row1->cust_no ;

      $this->load->model('division/pmc_division_model');
      $data['details'] = $this->pmc_division_model->get_barcode_records($customer_no,$data['from']);
      if($data['details'])
	     {
         array_push($data['barcode_details'],$data['details']);
	     }
    }

    $this->load->view('excel_reports/export_barcode_report', $data);
  }

/////////////////////
}
?>
