<?php

    date_default_timezone_set('Asia/Kolkata');

class Export_to_excel extends CI_Controller {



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

	function export_qualification() {

		$this->load->model('report_model/report_model');

		$data['record_qualification']=$this->report_model->get_qualification();

		$this->load->view('excel_reports/export_qualification', $data);


	}

	function export_medical()

	{

	    $this->load->model('report_model/report_model');

	    $data['record_medical']=$this->report_model->get_medical();	

	    $this->load->view('excel_reports/export_medical', $data);

        $from_date='2013-09-01';

        $to_date='2013-09-30';

	}

function export_subcategory()

	{

	    $this->load->model('report_model/report_model');

	    $data['record_subcategory']=$this->report_model->get_subcategory();	

	    $this->load->view('excel_reports/export_subcategory', $data);



        $from_date='2013-09-01';

        $to_date='2013-09-30';

	}


	function export_nursuing() {

		$this->load->model('report_model/report_model');

		$data['record_nursuing']=$this->report_model->get_nursuing();

		$this->load->view('excel_reports/export_nursuing', $data);

	}



	function export_location()

	{

		$this->load->model('report_model/report_model');

		$data['record_location']=$this->report_model->get_location();

		$this->load->view('excel_reports/export_location', $data);

	}



	function export_ward()

	{

		$this->load->model('report_model/report_model');

		$data['record_ward']=$this->report_model->get_ward();

		$this->load->view('excel_reports/export_ward', $data);

	}

	function export_division()

	{

		$this->load->model('report_model/report_model');

		$data['record_division']=$this->report_model->get_division();

		$this->load->view('excel_reports/export_division', $data);

	}

	function export_category() {

        $this->load->model('report_model/report_model');
        $data['print_company_name']=$this->report_model->get_company_details_print();

		$this->load->model('report_model/report_model');

		$data['record_category']=$this->report_model->get_category();

		$this->load->view('excel_reports/export_category', $data);

	}



	function export_vehicle()

	{
	    $this->load->model('report_model/report_model');
        $data['print_company_name']=$this->report_model->get_company_details_print();

		$this->load->model('vehicle/vehicle_model');

		$data['vehical_records']=$this->vehicle_model->get_records();

		$this->load->view('excel_reports/export_vehicle', $data);



	}



	function export_driver()

	{

		$this->load->model('vehicle/vehicle_model');

		$data['driver_records']=$this->vehicle_model->get_driver_records();

		$this->load->view('excel_reports/export_driver', $data);



	}



	function export_bags() {
		$this->load->model('report_model/report_model');
		
		$data['print_company_name']=$this->report_model->get_company_details_print();
		
		$this->load->model('report_model/report_model');

		$data['record_bags']=$this->report_model->get_bags();

		$this->load->view('excel_reports/export_bags', $data);



	}



	function export_supplier() {
        
        $this->load->model('report_model/report_model');
        
        $data['print_company_name']=$this->report_model->get_company_details_print();
        
		$this->load->model('report_model/report_model');

		$data['record_supplier']=$this->report_model->get_supplier();

		$this->load->view('excel_reports/export_supplier', $data);

	}



	function export_bags_parameter_inward()

	{

		$this->load->model('supplier/supplier_model');

		$data['supplier_records']=$this->supplier_model->get_records();



		$this->load->model('bags/bags_master_model');

		$data['bags_records']=$this->bags_master_model->get_records();



		$this->load->model('bags/bags_purchase_model');

		$data['records']=$this->bags_purchase_model->get_records_for_parameter();



		$data['from']= $this->input->post('from');

		$data['to']=  $this->input->post('to');

		$data['supplier_id']=  $this->input->post('supp_id');

		$data['bag_id']= $this->input->post('bag_id');



		$this->load->view('excel_reports/export_bags_inward', $data);

	}
	
	
	function export_barcode_sticker() {
	    
        $this->load->model('report_model/report_model');        
        $data['print_company_name']=$this->report_model->get_company_details_print();

		$this->load->model('report_model/report_model');

		$data['record_bags']=$this->report_model->get_barcode_sticker();

		$this->load->view('excel_reports/export_barcode_sticker', $data);



	}
    
	function export_category_group() {
	    $this->load->model('report_model/report_model');        
        $data['print_company_name']=$this->report_model->get_company_details_print();

		$this->load->model('report_model/report_model');
		$data['record_category_group']=$this->report_model->get_category_group();
		$this->load->view('excel_reports/export_category_group', $data);

	}


}

?>

