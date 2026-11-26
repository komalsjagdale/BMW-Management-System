<?php

date_default_timezone_set('Asia/Kolkata');

class Admin extends CI_Controller {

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




	function registration_form() {
	   $data['title'] = " Registration ";
	   $data['main_content'] = 'registration/form';
	   $this->load->view('includes/template', $data);
    }

	function select_fin_year() {
		$this->load->model('admin/Finance_model');
		$this->Finance_model->select_record();
		$this->add_finance();
	}

	function add_fin_year() {
	//	$data['title'] = "Finance Details";
		$this->load->model('admin/Finance_model');
		$flag=$this->Finance_model->add_finicial_record();
		if($flag == 0) {
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('admin/add_finance');
		}
		else {
			$this->session->set_flashdata('success','Finance Date Already Exist');
			redirect('admin/add_finance');
		}
	}

 	function add_finance()
	{
		$data['title'] = "Finance Details";
		$this->load->model('admin/finance_model');
		$data['finance_records'] =$this->finance_model->get_records();
		$data['temp'] =$this->finance_model->get_active_fin_year_descr();
		$data['from_date']=$data['temp']->from_date;
		$temp['data']=$this->finance_model->get_active_fin_year();
		$data['from_date']=$temp['data']->from_date;
		$data['to_date']=$temp['data']->to_date;
		$data['main_content'] = 'admin/add_finance';
		$this->load->view('includes/template', $data);
	}

	function view_login_dashboard() {
		$data['title'] = "Login Dashboard";
		$this->load->model('occupier/Occupier_model');
		$data['occupier_list'] =$this->Occupier_model->get_occupier_list_dashboard();

        	$this->load->model('admin/Access_control');
		$data['occupier']=$this->Access_control->dashboard_total_occupiers();
		$data['category']=$this->Access_control->dashboard_total_category();
        	$data['bags_procced']=$this->Access_control->dashboard_total_bags_procced();
		 //   $data['receipt']=$this->Access_control->get_receipt();
		$data['bag_sale']=$this->Access_control->get_bag_sale();
		$data['inward']=$this->Access_control->get_daily_waste_inward();
		$data['outward']=$this->Access_control->get_daily_waste_outward();
    	        //    $data['yesterday_date']=$this->Access_control->get_yesterday_date();

		$data['from']=date('Y-m-01');
        	$data['to']=date('Y-m-d');

		$this->load->model('report_model/report_model');
		$data['records']=$this->report_model->view_city_wise_outstanding_dashboard($data['from'], $data['to']);
		$data['certificate_reminder']=$this->report_model->certificate_renewal_reminder($data['from'], $data['to']);
		$data['main_content'] = 'dashboard.php';
		$this->load->view('includes/template', $data);
	}
	function dateDifference($date_1,$date_2 ,$format)
	{
	    $datetime1 = date_create($date_1);
	    $datetime2 = date_create($date_2);

	    $interval = date_diff($datetime1,$datetime2);
	    return $interval->format($format);
	}

	function monthDiff($date_1,$date_2)
    {
        $datetime1 = date('m',strtotime($date_1));
        $datetime2 = date('m',strtotime($date_2));
        return ($datetime2-$datetime1);
    }
	function daily_barcode_proccessed_barchart()
	{
		$year = date('Y', strtotime($this->input->post('month_year')));
   		$month = date('m', strtotime($this->input->post('month_year')));
		$date = $year.'-'.$month.'-01';
		$d=cal_days_in_month(CAL_GREGORIAN,$month,$year);
		$labels=array();
		$values=array();

		$this->load->model('barcode/Barcode_model');
		$data['barcode_list'] =$this->Barcode_model->daily_barcode_proccessed_barchart($date);
		$dcnt=0;
		foreach($data['barcode_list'] as $row_master)
		{
			$total_value=$row_master->total;
			$data_date=$row_master->CollectionDate;

			if ($dcnt==0)
			{
				while ($this->dateDifference($date,$data_date,'%a') > 0)
				{
					array_push($values,'NA');
					$date = date('Y-m-d', strtotime('+1 day', strtotime($date)));
				}
				$dcnt=1;
			}
			else
			{
				while ($this->dateDifference($date,$data_date,'%a') > 1)
				{
					array_push($values,'NA');
					$date = date('Y-m-d', strtotime('+1 day', strtotime($date)));
				}
			}
			array_push($values,$total_value);
		}

		if($d==28)
			array_push ($labels, "01","02","03","04","05","06","07","08","09","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28");
		elseif($d==29)
			array_push ($labels, "01","02","03","04","05","06","07","08","09","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29");
		elseif($d==30)
			array_push ($labels, "01","02","03","04","05","06","07","08","09","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30");
		elseif($d==31)
			array_push ($labels, "01","02","03","04","05","06","07","08","09","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31");

		echo json_encode(array($labels,$values), JSON_NUMERIC_CHECK);
	}
	function daily_barcode_collection_barchart()
	{
		$year = date('Y', strtotime($this->input->post('month_year')));
   		$month = date('m', strtotime($this->input->post('month_year')));
		$date = $year.'-'.$month.'-01';
		$d=cal_days_in_month(CAL_GREGORIAN,$month,$year);
		$labels=array();
		$values=array();

		for($j=0; $j<$d; $j++)
		{
			$data_date= date('Y-m-d',strtotime("$date +$j day"));
			$this->load->model('barcode/Barcode_model');
			$data['barcode_list'] =$this->Barcode_model->daily_barcode_collection_barchart($data_date);

			foreach($data['barcode_list'] as $row_master)
			{
				$total_value=$row_master->total;
				$data_date=$row_master->CollectionDate;
			}
			array_push($values,$total_value);

		}

		if($d==28)
			array_push ($labels, "01","02","03","04","05","06","07","08","09","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28");
		elseif($d==29)
			array_push ($labels, "01","02","03","04","05","06","07","08","09","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29");
		elseif($d==30)
			array_push ($labels, "01","02","03","04","05","06","07","08","09","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30");
		elseif($d==31)
			array_push ($labels, "01","02","03","04","05","06","07","08","09","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31");

		echo json_encode(array($labels,$values), JSON_NUMERIC_CHECK);
	}

	//monthly bargraph
    function monthly_barcode_proccessed_barchart()
	{
		$year = $this->input->post('year');
		$date = $year.'-01-01';
		$labels=array();
		$values=array();

		$this->load->model('barcode/Barcode_model');
		$data['barcode_list'] =$this->Barcode_model->monthly_barcode_proccessed_barchart($date);
		$dcnt=0;
		foreach($data['barcode_list'] as $row_master)
		{
			$total_value=$row_master->total;
			$data_date=$row_master->CollectionDate;

			if ($dcnt==0)
			{
				while ($this->monthDiff($date,$data_date) > 0)
				{
					array_push($values,'NA');
					$date = date('Y-m-d', strtotime('+1 month', strtotime($date)));
				}
				$dcnt=1;
			}
			else
			{
				while ($this->monthDiff($date,$data_date) > 1)
				{
					array_push($values,'NA');
					$date = date('Y-m-d', strtotime('+1 month', strtotime($date)));
				}
			}



			array_push($values,$total_value);

		}

		array_push ($labels, "Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec");
		echo json_encode(array($labels,$values), JSON_NUMERIC_CHECK);
	}
	function monthly_barcode_collection_barchart()
	{
		$year = $this->input->post('year');
		$date = $year.'-01-01';
		$labels=array();
		$values=array();

		$this->load->model('barcode/Barcode_model');
		$data['barcode_list'] =$this->Barcode_model->monthly_barcode_collection_barchart($date);
		$dcnt=0;
		foreach($data['barcode_list'] as $row_master)
		{
			$total_value=$row_master->total;
			$data_date=$row_master->CollectionDate;

			if ($dcnt==0)
			{
				while ($this->monthDiff($date,$data_date) > 0)
				{
					array_push($values,'NA');
					$date = date('Y-m-d', strtotime('+1 month', strtotime($date)));
				}
				$dcnt=1;
			}
			else
			{
				while ($this->monthDiff($date,$data_date) > 1)
				{
					array_push($values,'NA');
					$date = date('Y-m-d', strtotime('+1 month', strtotime($date)));
				}
			}
			array_push($values,$total_value);
			$date=$data_date;
		}
		array_push ($labels, "Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec");
		echo json_encode(array($labels,$values), JSON_NUMERIC_CHECK);
	}

	function monthly_barcode_proccessed_pie_chrt()
	{
		$year = $this->input->post('year');
		$date = $year.'-01-01';
		$labels=array();
		$values1=array();
		$values2=array();
		$values3=array();

		$this->load->model('barcode/Barcode_model');
		$data['barcode_list'] =$this->Barcode_model->monthly_barcode_proccess_by_type($date);
		$dcnt=0;
		foreach($data['barcode_list'] as $row_master)
		{
			$total_value1=$row_master->incn_total;
			$total_value2=$row_master->autoclave_total;
			$total_value3=$row_master->disin_total;
			$data_date=$row_master->CollectionDate;

			/*if ($dcnt==0)
			{
				while ($this->monthDiff($date,$data_date) > 0)
				{
					array_push($values1,'0');
					array_push($values2,'0');
					array_push($values3,'0');
					array_push($labels,date('m', strtotime($date)));
					$date = date('Y-m-d', strtotime('+1 month', strtotime($date)));
				}
				$dcnt=1;
			}
			else
			{
				while ($this->monthDiff($date,$data_date) > 1)
				{
					array_push($values1,'0');
					array_push($values2,'0');
					array_push($values3,'0');
					array_push($labels,date('m', strtotime($date)));
					$date = date('Y-m-d', strtotime('+1 month', strtotime($date)));
				}
			}*/
			array_push($values1,$total_value1);
			array_push($values2,$total_value2);
			array_push($values3,$total_value3);
			array_push($labels,date('m', strtotime($data_date)));
		}
		//array_push ($labels, "01","02","03","04","05","06","07","08","09","10","11","12");
		echo json_encode(array($labels,$values1,$values2,$values3), JSON_NUMERIC_CHECK);
	}


	function interest_setting() {
		$data['title'] = "Interest Details";
		$data['main_content']='Admin/interest_setting';
		$this->load->view('includes/template',$data);
	}

	function service_tax() {
		$data['title'] = "Service Tax Details";
		$data['main_content']='admin/service_tax';
		$this->load->view('includes/template',$data);
	}

	function invoice() {
		$data['title'] = "Invoice Details";
		$this->load->view('admin/invoice');
	}

	function yearly_invoice() {
		$data['title'] = "Finance Details";
		$this->load->view('admin/yearly_invoice');
	}

	function monthly_invoice() {
		$this->load->view('admin/monthly_invoice');
	}

	function pmc_yearly_invoice() {
		$this->load->view('admin/pmc_yearly_invoice');
	}

	function search_byname_occupier_id_for_invoice() {
		$name = $this->input->post('name');
		$this->load->model('bags/Bags_master_model');
		$data['occupier_records']=$this->Bags_master_model->get_records_name_for_invoice($name);
		$this->load->view('ajax/result_bag_sale_detail_occupier_id',$data);
	}

	function search_bycode_occupier_id_for_invoice() {
		$name = $this->input->post('name');
		$this->load->model('bags/Bags_master_model');
		$data['occupier_records']=$this->Bags_master_model->get_records_code_for_invoice($name);
		$this->load->view('ajax/result_bag_sale_detail_occupier_id',$data);
	}

	function search_byname_occupier_id_for_bag_sale() {
		$name = $this->input->post('name');
		$this->load->model('bags/Bags_master_model');
		$data['occupier_records']=$this->Bags_master_model->get_records_name($name);
		$this->load->view('ajax/result_bag_sale_detail_occupier_id',$data);
	}
	function search_occu_name_for_barcode()
	{
		$name = $this->input->post('barcode');
		$this->load->model('bags/Bags_master_model');
		$data['occupier_records']=$this->Bags_master_model->get_occupier_name($name);
		$this->load->view('ajax/result_bag_sale_detail_occupier_id',$data);
	}

	function search_bycode_occupier_id_for_bag_sale()
	{
		$name = $this->input->post('name');
		$this->load->model('bags/Bags_master_model');
		$data['occupier_records']=$this->Bags_master_model->get_records_code($name);
		$this->load->view('ajax/result_bag_sale_detail_occupier_id',$data);
	}

	function search_bydoctor_occupier_id_for_bag_sale()	{
		$name = $this->input->post('name');
		$this->load->model('Bags/Bags_master_model');
		$data['occupier_records']=$this->Bags_master_model->get_records_doctor($name);
		$this->load->view('ajax/result_bag_sale_detail_occupier_id',$data);
	}

	function search_byname_occupier_id_for_bag_return()	{
		$name = $this->input->post('name');
		$this->load->model('bags/Bags_master_model');
		$data['occupier_records']=$this->Bags_master_model->get_records_name($name);
		$this->load->view('ajax/result_occupier_id',$data);
	}

	function search_bycode_occupier_id_for_bag_return()	{
		$name = $this->input->post('name');
		$this->load->model('bags/Bags_master_model');
		$data['occupier_records']=$this->Bags_master_model->get_records_code($name);
		$this->load->view('ajax/result_occupier_id',$data);
	}

	function search_byname_occupier_id() {
        $division='';
		$name = $this->input->post('name');
        $page = $this->input->post('page');
        $division = $this->input->post('division');

        if($division=='pmc') {
            $this->load->model('bags/Bags_master_model');
            $data['occupier_records']=$this->Bags_master_model->get_records_code_division_occupier();
        }
        else {
        $this->load->model('bags/Bags_master_model');
        $data['occupier_records']=$this->Bags_master_model->get_records_name($name);
        }

       if($page=='C')
            $this->load->view('ajax/result_cheque_return_pmc',$data);
       else if($page=='D')
            $this->load->view('ajax/result_cheque_return_deposit',$data);
        else
            $this->load->view('ajax/result_prev_bal_occupier_id',$data);
	}

	function search_byname_for_barcode_error_list()	{
		$name = $this->input->post('name');
		$this->load->model('bags/Bags_master_model');
		$data['occupier_records']=$this->Bags_master_model->get_records_by_name($name);
		$this->load->view('ajax/result_occupier_id',$data);
	}

	//direct occupier cheq

	function search_bycode_occupier_id() {
        $division='';
		$name = $this->input->post('name');
        $page = $this->input->post('page');
         $division = $this->input->post('division');

		if($division=='pmc'){
            $this->load->model('bags/Bags_master_model');
            $data['occupier_records']=$this->Bags_master_model->get_records_code_division_occupier();
        }
        else {
        $this->load->model('bags/Bags_master_model');
        $data['occupier_records']=$this->Bags_master_model->get_records_code_division_occupier($name);
        }
        if($page=='C')
            $this->load->view('ajax/result_cheque_return_pmc',$data);
        else if($page=='D')
            $this->load->view('ajax/result_cheque_return_deposit',$data);
        else
            $this->load->view('ajax/result_prev_bal_occupier_id',$data);
	}

	function search_bycode_for_barcode_error_list() {
		$name = $this->input->post('name');
		$this->load->model('bags/Bags_master_model');
		$data['occupier_records']=$this->Bags_master_model->get_records_by_code($name);
		$this->load->view('ajax/result_occupier_id',$data);
	}

	function search_byname_prev_balance_occupier_id() {
		$name = $this->input->post('name');
		$this->load->model('bags/Bags_master_model');
		$data['occupier_records']=$this->Bags_master_model->get_records_name($name);
		$this->load->view('ajax/result_prev_bal_occupier_id',$data);
	}
	//for bag sale receipt
	function search_byname_prev_balance_for_bagsale() {
		$name = $this->input->post('name');
        $page = $this->input->post('page');
		$this->load->model('bags/Bags_master_model');
		$data['occupier_records']=$this->Bags_master_model->get_occu_name_with_credit();
        $this->load->view('ajax/result_prev_bal_bagsale_receipt',$data);
	}

	function search_bycode_prev_balance_for_bagsale() {
		$name = $this->input->post('name');
        $page = $this->input->post('page');
		$this->load->model('bags/Bags_master_model');
		$data['occupier_records']=$this->Bags_master_model->get_occu_code_with_credit();
	    $this->load->view('ajax/result_prev_bal_bagsale_receipt',$data);
	}

	function get_prev_bal_bagsale() {
		$this->load->model('bags/Bags_master_model');
		$data['prev_bal']=$this->Bags_master_model->get_prev_bal_bagsale();
		$this->load->view('ajax/prev_bal_bagsale',$data);
	}

	function get_occupier_data_prev_bal_beds_data() {

		$this->load->model('occupier/Occupier_model');
		$temp['data']=$this->Occupier_model->get_occupier_beds();
		$data['prev_bal'] = $temp['data']->opening_sum + $temp['data']->opening;
		$data['prev_bal'] = sprintf("%0.2f",$data['prev_bal'] );
		$data['beds'] =  $temp['data']->beds_count;
		$data['amount'] =  $temp['data']->beds_count * $temp['data']->bed_rate ;
		$data['amount'] = sprintf("%0.2f",$data['amount'] );
		$data['beds_rate'] =  $temp['data']->bed_rate;
		$data['beds_rate'] = sprintf("%0.2f",$data['beds_rate'] );
		$this->load->view('ajax/occupier_details_prev_bal_beds',$data);
	}

	function get_occupier_data_prev_bal_beds() {
		$name = $this->input->post('name');
		$this->load->model('bags/Bags_master_model');
		$data['occupier_records']=$this->Bags_master_model->get_records_name_division();
		$this->load->view('ajax/occupier_details_for_direct_occupier',$data);
	}

	function search_bycode_prev_balance_occupier_id() {
		$name = $this->input->post('name');
		$this->load->model('bags/Bags_master_model');
		$data['occupier_records']=$this->Bags_master_model->get_records_code($name);
		$this->load->view('ajax/result_prev_bal_occupier_id',$data);
	}

	function search_bycode_prev_balance_occupier_id_with_division() {
		$name = $this->input->post('name');
        $page = $this->input->post('page');
		$this->load->model('bags/Bags_master_model');
//		$data['occupier_records']=$this->Bags_master_model->get_records_code($name);
		$data['occupier_records']=$this->Bags_master_model->get_records_code_division();
		 if($page=='C')
            $this->load->view('ajax/result_cheque_return_pmc',$data);
        else
            $this->load->view('ajax/result_prev_bal_occupier_id',$data);
	}

	function search_bycode_prev_balance_occupier_id_with_occupier() {
		$name = $this->input->post('name');
		$this->load->model('bags/Bags_master_model');
		$data['occupier_records']=$this->Bags_master_model->get_records_code_division_occupier();
		$this->load->view('ajax/result_prev_bal_occupier_id',$data);
	}

	/*function search_byname() { // in use
		$name = $this->input->post('name');
		$this->load->model('bags/Bags_master_model');
		$data['occupier_records']=$this->Bags_master_model->get_records_name($name);
		$this->load->view('ajax/result_occupier',$data);
	}

	function search_bycode() { // in use
		$name = $this->input->post('name');
		$this->load->model('bags/Bags_master_model');
		$data['occupier_records']=$this->Bags_master_model->get_records_code($name);
		$this->load->view('ajax/result_occupier',$data);
	}

	function search_by_pespl_code()	{ //in use
		$name = $this->input->post('name');
		$this->load->model('bags/Bags_master_model');
		$data['occupier_records']=$this->Bags_master_model->get_records_pespl_code($name);
		$this->load->view('ajax/result_occupier_pespl_code',$data);
	}

	function search_by_contact_person()	{
		$name = $this->input->post('name');
		$this->load->model('bags/Bags_master_model');
		$data['occupier_records']=$this->Bags_master_model->get_records_contact_person($name);
		$this->load->view('ajax/result_occupier_contact_person',$data);
	}

	function search_by_mobile()	{ // in use
		$name = $this->input->post('name');
		$this->load->model('bags/Bags_master_model');
		$data['occupier_records']=$this->Bags_master_model->get_records_mobile($name);
		$this->load->view('ajax/result_occupier_mobile',$data);
	}
	*/
	function search_occupier() { // in use
		$this->load->model('admin/Ajax_validation_model');
		$data['occupier_records']=$this->Ajax_validation_model->get_occupier_records();
		$this->load->view('ajax/result_occupier',$data);
	}
	/*
	function get_occupier_data() {
		$this->load->model('bags/Bags_master_model');
		$data['occupier_data']=$this->Bags_master_model->get_occupier();
		$this->load->view('ajax/occupier_details.php',$data);
	}
	*/
	function get_occupier_data_prev_bal() {
        $data['period']='';$data['period_desc']='';$data['amount']='';
		$this->load->model('occupier/Occupier_model');
		$temp['prev_bal_details']=$this->Occupier_model->get_occupier_prev_bal();
		foreach($temp['prev_bal_details'] as $r)
		{
			$data['prev_bal'] = $r->opening_sum + $r->opening;
		}

        if($data['prev_bal'] > 0)
		$data['prev_bal'] = sprintf("%0.2f",$data['prev_bal'] )." DR";
        else
        $data['prev_bal'] = sprintf("%0.2f",$data['prev_bal'] )." CR";

        $this->load->model('occupier/Occupier_model');

        $temp['beds_detls']=$this->Occupier_model->get_occupier_beds();
		foreach($temp['beds_detls'] as $b)
		{
			 $data['beds'] =  $b->beds_count;
			 $data['beds_rate'] =  $b->bed_rate;
			 $occu_category = $b->occu_category;
			 $direct_billing = $b->direct_billing;
			 $cor_sec_dep_type = $b->cor_sec_dep_type;
			 $pespl_sec_dep_type = $b->pespl_sec_dep_type;
			 $billing_freq =$b->billing_freq;
			 $cor_sec_period = $b->cor_sec_period;
			 $cor_sec_period_desc=$b->cor_sec_period_desc;
			 $bed_rate=$b->bed_rate;
			 $cor_sec_amount=$b->cor_sec_amount;
			 $pespl_sec_period=$b->pespl_sec_period;
			 $pespl_sec_period_desc=$b->pespl_sec_period_desc;
			 $pespl_sec_dep_amount=$b->pespl_sec_dep_amount;
			 $occupier_id=$b->occupier_id;
			 $monthly_charges = $b->monthly_charges;
		}

        $data['beds_rate'] = sprintf("%0.2f",$data['beds_rate'] );
        $this->load->helper('myinterest');
        $bed_no=0;
        if($occu_category==1)   // used for deposit calculation
        {
              $occu_records=get_occuier_beds($occupier_id);
              foreach ($occu_records as $r)
              {
              if ($bed_no < $r->beds)
              {
                $bed_calc=$r->beds-$bed_no;
                if($direct_billing=='N')
                {
                    if($cor_sec_dep_type==-1)
                    {
		                $data['period'] =  $cor_sec_period;
		                $data['period_desc'] =  $cor_sec_period_desc;
		                $data['amount'] =  $bed_calc * $bed_rate * ($data['period']* 30) ; //30 used for 1 month=30 days
		                $data['amount'] = sprintf("%0.2f",$data['amount'] );
                    }
                    else {
		                $data['period'] = '';
		                $data['period_desc'] = '';
		                $data['amount'] =  $cor_sec_amount ;
		                $data['amount'] = sprintf("%0.2f",$data['amount'] );
                    }
                }
                else
                {
                      if($pespl_sec_dep_type==-1)
                      {
		                $data['period'] =  $pespl_sec_period;
		                $data['period_desc'] = $pespl_sec_period_desc;
		                $data['amount'] =  $bed_calc * $bed_rate*($data['period']* 30) ;
		                $data['amount'] = sprintf("%0.2f",$data['amount'] );
                      }
                      else
                      {
		                 $data['period'] = '';
		                 $data['period_desc'] ='';
		                 $data['amount'] =  $pespl_sec_dep_amount ;
		                 $data['amount'] = sprintf("%0.2f",$data['amount'] );
                      }
                }
             $bed_no=$r->beds;
           }
           else
           {
                $bed_calc=$r->beds-$bed_no;
                if($bed_calc <0 )
                    $bed_calc=0;
                else
                    $bed_calc=$r->beds-$bed_no;
                if($direct_billing=='N')
                {
                    if($cor_sec_dep_type==-1)
                    {
		                $data['period'] =  $cor_sec_period;
		                $data['period_desc'] =  $cor_sec_period_desc;
		                $data['amount'] =  $bed_calc * $bed_rate * ($data['period']* 30) ; //30 used for 1 month=30 days
		                $data['amount'] = sprintf("%0.2f",$data['amount'] );
                    }
                    else {
		                $data['period'] = '';
		                $data['period_desc'] = '';
		                $data['amount'] =  $cor_sec_amount ;
		                $data['amount'] = sprintf("%0.2f",$data['amount'] );
                    }
                }
                else
                {
                      if($pespl_sec_dep_type==-1)
                      {
			                $data['period'] =  $pespl_sec_period;
			                $data['period_desc'] = $pespl_sec_period_desc;
			                $data['amount'] =  $bed_calc * $bed_rate*($data['period']* 30) ;
			                $data['amount'] = sprintf("%0.2f",$data['amount'] );
                      }
                      else
                      {
			                $data['period'] = '';
			                $data['period_desc'] ='';
			                $data['amount'] =  $pespl_sec_dep_amount ;
			                $data['amount'] = sprintf("%0.2f",$data['amount'] );
                      }
                }
             $bed_no=$r->beds;
            }
         }
       } //occu_cat=1
       else
       {
            if($direct_billing=='N')
            {
                if($cor_sec_dep_type==-1)
                {
                   if($billing_freq=='M')
                   {
                    $data['period'] =  $cor_sec_period;
                    $data['period_desc'] =  $cor_sec_period_desc;
                    $data['amount'] =  $monthly_charges *$data['period'];
                    $data['amount'] = sprintf("%0.2f",$data['amount'] );
                   }
                   else {

                    $data['period'] =  $cor_sec_period;
                    $data['period_desc'] =  $cor_sec_period_desc;
                    $data['amount'] =  ($monthly_charges/12) *$data['period'];
                    $data['amount'] = sprintf("%0.2f",$data['amount'] );

                   }
                }
                else {
		            $data['period'] = '';
		            $data['period_desc'] = '';
		            $data['amount'] =  $cor_sec_amount ;
		            $data['amount'] = sprintf("%0.2f",$data['amount'] );
                }
            }
            else
            {
                  if($pespl_sec_dep_type==-1)
                  {
                        if($billing_freq=='M')
                        {
		                    $data['period'] =  $pespl_sec_period;
		                    $data['period_desc'] = $pespl_sec_period_desc;
		                    $data['amount'] =  $monthly_charges *$data['period'];
		                    $data['amount'] = sprintf("%0.2f",$data['amount'] );
                    	}
                    	else
                    	{
	                     	$data['period'] =  $pespl_sec_period;
	                    	$data['period_desc'] = $pespl_sec_period_desc;
	                   		$data['amount'] =  ($monthly_charges/12) *$data['period'];
	                    	$data['amount'] = sprintf("%0.2f",$data['amount'] );
                    	}

                }
          		else
          		{
		            $data['period'] = '';
		            $data['period_desc'] ='';
		            $data['amount'] =  $pespl_sec_dep_amount ;
		            $data['amount'] = sprintf("%0.2f",$data['amount'] );
                }
            }
        } // used for deposit calculation

		$this->load->view('ajax/occupier_details_prev_bal',$data);

	}

	function get_occupier_data_bag_sale_details() {
		$this->load->model('bags/Bags_master_model');
		$data['occupier_data']=$this->Bags_master_model->get_occupier_certificate();

		$this->load->model('occupier/Occupier_model');
		$temp['prev_bal_rec']=$this->Occupier_model->get_occupier_prev_bal();
		foreach($temp['prev_bal_rec'] as $r)
		{
			$data['prev_bal'] = $r->opening_sum + $r->opening;
		}
		$data['prev_receipt']=$this->Occupier_model->get_occupier_prev_receipt();
		$data['last_payment_date']=$this->Occupier_model->get_last_payment_date();
		$data['bag_records']=$this->Occupier_model->get_occupier_bag_descr();
		$this->load->view('ajax/occupier_details_bag_sales_details',$data);
	}

	function get_occupier_data_bag_return() {
		$this->load->model('bags/Bags_master_model');
		$data['occupier_data']=$this->Bags_master_model->get_occupier_by_id();

		$this->load->model('occupier/Occupier_model');
		$temp['prev_bal_rec']=$this->Occupier_model->get_occupier_prev_bal();
		foreach($temp['prev_bal_rec'] as $r)
		{
			$data['prev_bal'] = $r->opening_sum + $r->opening;
		}

		$data['prev_receipt']=$this->Occupier_model->get_occupier_prev_receipt();
		$data['bag_records']=$this->Occupier_model->get_occupier_bag_descr();
		$this->load->view('ajax/occupier_details_return',$data);
	}
////////////////////////////////// Holiday master Start//////////////////////////////////////
	function add_holiday() {
		$data['title'] = "Holiday Details";
		$this->load->model('holiday/Holiday_model');
		$data['holiday_records']=$this->Holiday_model->get_records();
		$data['ho_id']="";
        $data['location_id']="";
		$data['holiday_date']=date('Y-m-d');
        $data['company_location']=$this->Holiday_model->get_company_location_records();
		$data['main_content'] = 'holiday/add_holiday';
		$this->load->view('includes/template', $data);
	}

	function add_holiday_with_id($ho_id) {
		$data['title'] = "Holiday Details";
		$this->load->model('holiday/Holiday_model');
		$data['holiday_records']=$this->Holiday_model->get_records();
		$data['ho_id']=$ho_id;
		$data['main_content'] = 'holiday/add_holiday';
		$this->load->view('includes/template', $data);
	}

	function add_holiday_data() {
		$data['title'] = "Holiday Details";
		$this->load->model('holiday/Holiday_model');
		$flag=$this->Holiday_model->add_holiday_record();
		if($flag == 0)	{
			$this->session->set_flashdata('success', 'Record Successfully Saved');
            redirect('admin/add_holiday');
		}
		else {
			$this->session->set_flashdata('error', 'Holiday Date Already Exist');
            redirect('admin/add_holiday');
		}
	}

    function view_holiday_details_list() {
	 	$this->load->model('holiday/Holiday_model');
		$data['holiday_records']=$this->Holiday_model->get_records();
    	$data['main_content'] = 'holiday/holiday_list';
		$this->load->view('includes/template', $data);
    }

	function edit_holiday_details() {
		$id=$this->uri->segment('3');
		$data['title'] = "Holiday Details";
		//$id=$this->input->post('holiday');
		$this->load->model('holiday/Holiday_model');
		$data['holiday_date']=date('Y-m-d');
		$data['holiday_records']=$this->Holiday_model->get_records();
        $data['selected_holiday_records']=$this->Holiday_model->get_records_by_id($id);
        $data['location_records']=$this->Holiday_model->get_selected_location($id);
		$data['ho_id']=$id;
		$data['main_content'] = 'holiday/edit_holiday';
		$this->load->view('includes/template', $data);
	}

	function edit_holiday() {
		$data['title'] = "Holiday Details";
		$this->load->model('holiday/Holiday_model');
		$insert_id=$this->Holiday_model->update_holiday_record();
		if($insert_id!='')
		{
	        $this->session->set_flashdata('success', 'Record Successfully Updated');
	        redirect('admin/view_holiday_details_list');
        }
		else {
			$this->session->set_flashdata('erroe', 'Record Not Updated');
	        redirect('admin/view_holiday_details_list');
		}
	}

	function delete_holiday() {
		$id = $this->input->post('post_id');
		$this->load->model('holiday/Holiday_model');
		$this->Holiday_model->delete_record($id);
		echo json_encode("success");
	}

///////////////////////////////////Holiday master End////////////////////////////////////////////

//////////////////////////// USer Access Control Start /////////////////////////////////

	function get_user_exits() {
		$this->load->model('admin/Access_control');
		$user_count =$this->Access_control->get_user_exits();
		echo json_encode($user_count);
	}

	function add_user()	{
		$data['msg']="";
		$data['title'] = "Add New User";
		$this->load->model('pmc_model/pmc_area_model');
		$data['area_records'] =$this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('admin/Access_control');
		$data['records'] =$this->Access_control->get_group_name();
		$data['user_records'] =$this->Access_control->get_user_names();
		$data['main_content'] = 'access_control/add_new_user';
		$this->load->view('includes/template', $data);
	}

	function view_add_user() {
		$data['title'] = "Add New User";
		$msg = $_REQUEST['msg'];
		$data['msg'] = $msg;
		$this->load->model('pmc_model/pmc_area_model');
		$data['area_records'] =$this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('admin/Access_control');
		$data['records'] =$this->Access_control->get_group_name();
		$data['user_records'] =$this->Access_control->get_user_names();
		$data['main_content'] = 'access_control/add_new_user';
		$this->load->view('includes/template', $data);
	}

	function add_new_user()	{
		$data['title'] = "Add New User";
		$this->load->model('admin/Access_control');
		$user_id =$this->Access_control->add_user();

        if($user_id) {
            $this->session->set_flashdata('success','Record Successfully Updated');
            redirect('admin/view_new_user_list');
        }
        else {
            $this->session->set_flashdata('success','Record Successfully Updated');
            redirect('admin/add_new_user');
        }
        /*
		$msg = "User Created Successfully";
		redirect('admin/view_add_user?msg='.$msg);
        */
	}

	function view_user_edit() {
		$data['title'] = "Add New User";
		$data['msg']="";
		$user_id = $this->input->post('user_id');

		$this->load->model('pmc_model/pmc_area_model');
		$data['area_records'] =$this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('admin/Access_control');
		$data['user'] =$this->Access_control->get_user_by_id_uri();
		$data['records'] =$this->Access_control->get_group_name();
		$data['main_content'] = 'access_control/edit_user';
		$this->load->view('includes/template', $data);
	}

	function edit_user() {
		$data['title'] = "Add New User";
		$this->load->model('admin/Access_control');
		$user_id = $this->Access_control->edit_user();

		if($user_id!='') {
                $this->session->set_flashdata('success','Record Successfully Updated');
                redirect('admin/view_new_user_list');
        }
        else {
            $this->session->set_flashdata('success','Duplicate Records');
            redirect('admin/view_user_edit');
        }

	/*	$data['records'] =$this->Access_control->get_group_name();
		$data['user_records'] =$this->Access_control->get_user_names();
		$user_name = $this->input->post('user_fname');
		$data['msg']="Record Updated for ".$user_name;
		$data['main_content'] = 'access_control/add_new_user';
		$this->load->view('includes/template', $data); */

	}

    function delete_user() {
        $this->load->model('admin/Access_control');
        $flag = $this->Access_control->delete_user();

        if($flag==0) {
                $this->session->set_flashdata('success','Record Successfully Deleted');
                redirect('admin/view_new_user_list');
        }
        else {
            $this->session->set_flashdata('success','Cannot Delete Records');
            redirect('admin/view_new_user_list');
        }
    }


	function view_new_user_list() {

		$this->load->model('admin/Access_control');
		$data['user_records'] =$this->Access_control->get_user_names();

		$data['main_content'] = 'access_control/new_user_list';
		$this->load->view('includes/template', $data);
	}



	function edit_user_profile() {
		$data['title'] = "Add New User";
		$user_id=$this->session->userdata('user_id');
		$this->load->model('admin/Access_control');
		$query = $this->Access_control->edit_user_profile();
		$data['user'] =$this->Access_control->get_user_by_id($user_id);
		$data['records'] =$this->Access_control->get_group_name();
		$data['user_records'] =$this->Access_control->get_user_names();
		$user_name = $this->input->post('user_fname');
		$data['msg']="Record Updated for ".$user_name;
		$data['main_content'] = 'login/profile';
		$this->load->view('includes/template', $data);
	}


	function user_access_control()	{
		$data['title'] = "Manage User";
		$data['user_id']="";
		$data['main_menu'] ="";
		$data['msg']="";
		$this->load->model('admin/Access_control');
		$data['user_records'] = $this->Access_control->get_user_names();

        $data['main_content'] = 'access_control/manage_user';
		$this->load->view('includes/template', $data);
	}

	function select_user()	{
		$data['title'] = "Manage User";
		$data['user_id']=$this->input->post('user_name');
		$this->load->model('admin/Access_control');
		$data['user_records'] =$this->Access_control->get_user_names();
		$data['user_details'] =$this->Access_control->get_user_details();
		$data['main_menu'] =$this->Access_control->get_sub_menu_records();
		$data['sub_menu'] =$this->Access_control->get_sub_menu_records2();
		$data['checkbox'] =$this->Access_control->get_user_wise_menu();
		$data['msg']=""	;
		$data['main_content'] = 'access_control/manage_user';
		$this->load->view('includes/template', $data);
	}

	function manage_user()	{
		$data['title'] = "Manage User";
		$this->load->model('admin/Access_control');
		$data['user_records'] =$this->Access_control->get_user_names();
		$data['user_delete'] =$this->Access_control->change_user_access();
		$data['main_menu'] ="";
		$data['user_id']=$this->input->post('user_name');
		$data['msg']="User Access Changed";
		$data['main_content'] = 'access_control/manage_user';
		$this->load->view('includes/template', $data);
	}

////////////////////////////////USer Access Control End///////////////////////////////////


	//*********** Group Access Control **********//

    function get_group_exits() {
        $this->load->model('admin/Access_control');
        $group_count =$this->Access_control->get_group_exits();
        echo json_encode($group_count);
    }

	function add_user_group() {
		$data['title'] = "Add New Group";
		$data['msg']="";
		$this->load->model('admin/Access_control');
		$data['user_records'] =$this->Access_control->get_menu_records();
		$data['main_content'] = 'access_control/add_new_group';
		$this->load->view('includes/template', $data);
	}

	function add_group() {
		$data['title'] = "Add New Group";
		$this->load->model('admin/Access_control');
		$group_id =$this->Access_control->add_group();
	//	$query =$this->Access_control->add_group_access($group_id);
		$data['msg']="Group Created";
		$data['main_content'] = 'access_control/add_new_group';
		$this->load->view('includes/template', $data);
	}

	function edit_user_group()	{
		$data['msg']="";
		$data['title'] = "Edit Group";
		$this->load->model('admin/Access_control');
		$data['group_records'] =$this->Access_control->get_group_name();
		$data['group'] = "";
        $data['log_id']="";
		$data['main_content'] = 'access_control/edit_group_list';
		$this->load->view('includes/template', $data);
	}

	function edit_group() {

		$group_id = $this->input->post('group_id');

		$this->load->model('admin/Access_control');
		$data['group_records'] =$this->Access_control->get_group_name();
		$data['group'] =$this->Access_control->get_group_by_id();

		$data['main_content'] = 'access_control/edit_group';
		$this->load->view('includes/template', $data);
	}

	function edit_group_by_id()	{
		$group_id = $this->input->post('group_id');

		$this->load->model('admin/Access_control');
		$group_id = $this->Access_control->edit_group();
	//	$data['group_records'] =$this->Access_control->get_group_name();

		if($group_id!='') {
                $this->session->set_flashdata('success','Record Successfully Saved');
                redirect('admin/edit_user_group');
        }
        else {
            $this->session->set_flashdata('success','Record already exist');
            redirect('admin/edit_group');
        }

		$data['main_content'] = 'access_control/edit_group';
		$this->load->view('includes/template', $data);
	}

	function group_access_control()	{
		$data['title'] = "Group Access Details";
		$data['group_id']="";
		$data['msg']="";
		$this->load->model('admin/Access_control');
		$data['group_records'] =$this->Access_control->get_group_name();
		$data['main_content'] = 'access_control/manage_group';
		$this->load->view('includes/template', $data);
	}

	function select_group()	{
		$data['title'] = "Manage Group";
		$data['group_id']=$this->input->post('group_name');
		$data['msg']=""	;
		$this->load->model('admin/Access_control');
		$data['group_records'] =$this->Access_control->get_group_name();
		$data['main_content'] = 'access_control/manage_group';
		$this->load->view('includes/template', $data);
	}

	function manage_group()	{
		$data['title'] = "Manage Group";
		$this->load->model('admin/Access_control');
		$data['group_records'] =$this->Access_control->get_group_name();
		$data['user_delete'] =$this->Access_control->delete_group_access();
		$data['group_id']=$this->input->post('group_name');
		$data['msg']="Group Access Changed";
		$data['main_content'] = 'access_control/manage_group';
		$this->load->view('includes/template', $data);
	}

	//*********** page Access Control **********//

	function page_access_group() {
		$data['title'] = "Page Access Details";
		$data['msg']="";
		$data['group_id']="";
		$this->load->model('admin/Access_control');
		$data['group_records'] =$this->Access_control->get_group_name();
		$data['main_content'] = 'access_control/page_access_group';
		$this->load->view('includes/template', $data);
	}

	function view_page_name() {
		$data['title'] = "Page Access Details";
		$data['group_id']=$this->input->post('group_name');
		$data['msg']=""	;
		$this->load->model('admin/Access_control');
		$data['group_records'] =$this->Access_control->get_group_name();
		$data['page_records'] =$this->Access_control->get_page_names();
		$data['checkbox'] ="";
		$data['main_content'] = 'access_control/page_access_group';
		$this->load->view('includes/template', $data);
	}

	function manage_page_access() {
		$data['title'] = "Manage Page Access";
		$this->load->model('admin/Access_control');
		$data['group_records'] =$this->Access_control->get_group_name();
		$data['user_delete'] =$this->Access_control->add_page_access();
		$data['group_id']=$this->input->post('group_name');
		$data['msg']="Page Access Changed";
		$data['main_content'] = 'access_control/page_access_group';
		$this->load->view('includes/template', $data);
	}

	//*********** page Access Control for Group **********//

	function page_access_user()	{
		$data['title'] = "Page Access Details";
		$data['msg']="";
		$data['user_id']="";
		$this->load->model('admin/Access_control');
		$data['user_records'] =$this->Access_control->get_user_names();
		$data['main_content'] = 'access_control/page_access_user';
		$this->load->view('includes/template', $data);
	}

	function view_pages_for_user()	{
		$data['title'] = "Page Access Details";
		$data['user_id']=$this->input->post('user_name');
		$data['msg']=""	;
		$this->load->model('admin/Access_control');
		$data['user_records'] =$this->Access_control->get_user_names();
		$data['page_records'] =$this->Access_control->get_page_names();
		$data['checkbox'] ="";
		$data['main_content'] = 'access_control/page_access_user';
		$this->load->view('includes/template', $data);
	}

	function manage_page_access_user()	{
		$data['title'] = "Manage Page Access";
		$this->load->model('admin/Access_control');
		$data['user_records'] =$this->Access_control->get_user_names();
		$data['user_delete'] =$this->Access_control->add_page_access_for_user();
		$data['user_id']=$this->input->post('user_name');
		$data['msg']="Page Access Changed";
		$data['main_content'] = 'access_control/page_access_user';
		$this->load->view('includes/template', $data);
	}

	function view_page_timeout_control() {
		$data['title'] = "Manage Page Timeout Access";
		$data['msg']=""	;
		$this->load->model('admin/Access_control');
		$data['page_names'] =$this->Access_control->get_page_names_for_timeout();
		$data['main_content'] = 'access_control/page_timeout_control';
		$this->load->view('includes/template', $data);
	}

	function manage_page_timeout_control()	{
		$data['title'] = "Manage Page Timeout Access";
		$this->load->model('admin/Access_control');
		$data['page_names'] =$this->Access_control->update_timeout_value();
		$data['page_names'] =$this->Access_control->get_page_names_for_timeout();
		$data['msg']="Page Timeout Changed";
		$data['main_content'] = 'access_control/page_timeout_control';
		$this->load->view('includes/template', $data);
	}

/////////////////////Intreast details start////////////////////////////////

	function view_interest_details_edit(){ //in use
		$data['title'] = "Interest Details";
		$this->load->model('admin/Interest_setting');
		$data['interest_records'] =$this->Interest_setting->get_interest();
		$data['msg']="";
		$data['main_content'] = 'admin/intrest_details_edit';
		$this->load->view('includes/template', $data);
	}

	function view_interest_details_list(){ //in use
		$data['title'] = "Interest Details";
		$this->load->model('admin/Interest_setting');
		$data['interest_records_list'] =$this->Interest_setting->get_interest_details();
		$data['main_content'] = 'admin/intrest_details_list';
		$this->load->view('includes/template', $data);
	}

	function add_interest_records() { //in use
		$this->load->model('admin/Interest_setting');
		$insert_id=$this->Interest_setting->add_intrest_details();
		if($insert_id) {
			$this->session->set_flashdata('success', 'Data added successfully');
			redirect('admin/view_interest_details_list');
		}
		else {
			$this->session->set_flashdata('error', 'Record Not added !! Duplicate Entry ');
			redirect('admin/view_interest_details_list');
		}
	}

/*	function view_interest_details_add(){
		$data['title'] = "Interest Details";
		$data['main_content'] = 'admin/intrest_details_add';
		$this->load->view('includes/template', $data);
	}

	function view_interest_detailsqqqqqqqqq()
	{
		$data['title'] = "Interest Details";
		$this->load->model('admin/interest_setting');
		$data['interest_records'] =$this->interest_setting->get_interest_details();
		$data['msg']="";
		$data['main_content'] = 'admin/tax_details';
		$this->load->view('includes/template', $data);
	}

	function update_interest_details()	{
		$data['title'] = "Interest Details";
		$this->load->model('admin/Interest_setting');
		$this->Interest_setting->update_interest_details();
		$data['interest_records'] =$this->Interest_setting->get_interest_details();
		$data['msg']="Updated Successully";
		$data['main_content'] = 'admin/tax_details';
	    $this->load->view('includes/template', $data);
	}

	function update_interest_records() {
		$this->load->model('admin/Interest_setting');
		$insert_id= $this->Interest_setting->update_intrest_details();
		if($insert_id) {
			$this->session->set_flashdata('success', 'Data Updated successfully');
			redirect('admin/view_interest_details_list');
		}
		else {
			$this->session->set_flashdata('error', 'Record Not Updated !! Duplicate Entry ');
			redirect('admin/view_interest_details_list');
		}
	}
	*/
////////////////////////////////Intreast details end//////////////////////////////////////

//////////////////////////////////// Discount//////////////////////////////////////////

	function view_discount_details_add()   { //in use
        $data['title'] = "Discount Details";

        $this->load->model('admin/Interest_setting');
        $data['discount_rec'] =$this->Interest_setting->get_discount_records_id();

        $this->load->model('division/pmc_division_model');
	$data['pmc_divison_records']=$this->pmc_division_model->get_records();

        $this->load->model('category/category_model');
        $data['category_records']=$this->category_model->get_records_sort_by_order();

        $data['msg']="";
        $data['main_content'] = 'admin/discount_details_add';
        $this->load->view('includes/template', $data);
    }


	function view_discount_details_edit()   { //in use
        $data['title'] = "Discount Details";
        $this->load->model('admin/Interest_setting');
        $data['discount_rec'] =$this->Interest_setting->get_discount_records_id();

	$this->load->model('division/pmc_division_model');
	$data['pmc_divison_records']=$this->pmc_division_model->get_records();

	$this->load->model('category/category_model');
	$data['category_records']=$this->category_model->get_records_sort_by_order();

        $data['msg']="";
        $data['main_content'] = 'admin/discount_details_edit';
        $this->load->view('includes/template', $data);
    }

	function view_discount_details_list()   { // in use
        $data['title'] = "Discount Details";
        $this->load->model('admin/Interest_setting');
        $data['discount_records'] =$this->Interest_setting->get_discount_records();
        $data['msg']="";
        $data['main_content'] = 'admin/discount_details_list';
        $this->load->view('includes/template', $data);
    }

	function add_discount_details()  { //in use
        $data['title'] = "Discount Details";
        $this->load->model('admin/Interest_setting');
        $insert_id =$this->Interest_setting->add_discount();

        if($insert_id!='') {
            $this->session->set_flashdata('success', 'Record Successfully Saved');
            redirect('admin/view_discount_details_list');
        }
        else {
            $this->session->set_flashdata('error', 'Record Not Added');
            redirect('admin/view_discount_details_add');
        }

    }

    function update_discount_details()  {
        $data['title'] = "Discount Details";
        $this->load->model('admin/Interest_setting');
        $res=$this->Interest_setting->update_discount();
        $data['discount_rec'] =$this->Interest_setting->get_discount_records();
        if($res==1) {
             $this->session->set_flashdata('success', 'Record Successfully Updated');
             redirect('admin/view_discount_details_list');
        }
        else {
            $this->session->set_flashdata('error', 'Record Not Updated');
            redirect('admin/view_discount_details_edit');
        }
    }


/*	function view_discount_details_add()   {
        $data['title'] = "Discount Details";
        $this->load->model('admin/Interest_setting');
        $data['discount_rec'] =$this->Interest_setting->get_discount_records();
        $data['msg']="";
        $data['main_content'] = 'admin/discount_details_add';
        $this->load->view('includes/template', $data);
    }

    function update_discount_details()  {
        $data['title'] = "Discount Details";
        $this->load->model('admin/Interest_setting');
        $res=$this->Interest_setting->update_discount();
        $data['discount_rec'] =$this->Interest_setting->get_discount_records();
        if($res==1)
        {
             $this->session->set_flashdata('success', 'Record Successfully Updated');

         redirect('admin/view_discount_details_list');
        }
        else {
             $this->session->set_flashdata('error', 'Record Not Updated');

         redirect('admin/view_discount_details_list');
        }
    }
 */
////////////////////////////////////////////Discount End////////////////////////////////////

	function view_tax_details()	{
		$data['title'] = "Tax Details";
		$this->load->model('admin/Interest_setting');
		$data['interest_records'] =$this->Interest_setting->get_tax_details();
		$data['msg']="";
		$data['main_content'] = 'admin/service_tax';
		$this->load->view('includes/template', $data);
	}

	function update_tax_details()	{
		$data['title'] = "Tax Details";
		$this->load->model('admin/Interest_setting');
		$this->Interest_setting->update_tax_details();
		$data['interest_records'] =$this->Interest_setting->get_tax_details();
		$data['msg']="Updated Successully";
		$data['main_content'] = 'admin/service_tax';
	    $this->load->view('includes/template', $data);
	}

	function view_vat_details()	{
		$data['title'] = "Vat Details";
		$this->load->model('admin/Interest_setting');
		$data['vat_records'] =$this->Interest_setting->get_vat_details();
		$data['msg']="";
		$data['main_content'] = 'admin/vat_details';
		$this->load->view('includes/template', $data);
	}

	function update_vat_details()	{
		$data['title'] = "Vat Details";
		$this->load->model('admin/Interest_setting');
		$this->Interest_setting->update_vat_details();
		$data['vat_records'] =$this->Interest_setting->get_vat_details();
		$data['msg']="Updated Successully";
		$data['main_content'] = 'admin/vat_details';
	    $this->load->view('includes/template', $data);
	}

	function set_timeouts()	{
		$data['title'] = "Set Timeouts Details";
		$this->load->model('admin/Interest_setting');
		$data['time_records'] =$this->Interest_setting->get_timeout_details();
		$data['msg']="";
		$data['main_content'] = 'admin/timeout_details';
		$this->load->view('includes/template', $data);
	}

	function update_timeouts()	{
		$data['title'] = "Set Timeouts Details";
		$this->load->model('admin/Interest_setting');
		$this->Interest_setting->update_time_details();
		$data['time_records'] =$this->Interest_setting->get_timeout_details();
		$data['msg']="Updated Successully";
		$data['main_content'] = 'admin/timeout_details';
	    $this->load->view('includes/template', $data);
	}

	function show_font_setting_page() {
		$data['title'] = "Font Setup";
		$this->load->model('admin/Access_control');
		$data['font_data'] = $this->Access_control->get_font();
		$data['main_content'] = 'admin/font_settings';
	    $this->load->view('includes/template', $data);
	}

	function add_font()	{
		$data['title'] = "Font Setup";
		$this->load->model('admin/Access_control');
		$this->Access_control->add_font();
		$data['font_data'] = $this->Access_control->get_font();
		$data['main_content'] = 'admin/font_settings';
	    $this->load->view('includes/template', $data);
	}

	function view_log_details()	{
		$data['title'] = "Log Details";
		$data['from'] =date('d-m-Y');
		$data['to'] =date('d-m-Y');
		$data['user_id']='';
		$data['page_name']='';
        $data['tr_type']='';
        $data['keyword']='';
		$this->load->model('admin/Access_control');
		$data['user_records'] =$this->Access_control->get_user_names();
		$data['page_records'] =$this->Access_control->get_page_names_for_log();
        $data['tr_records'] =$this->Access_control->get_transactions_type();
		$data['main_content'] = 'login/log_details';
	    $this->load->view('includes/template', $data);
	}

	function get_log_details()	{
		$data['title'] = "Log Details";
		$data['from'] =$this->input->post('from');
		$data['to'] =$this->input->post('to');
		$data['user_id']=$this->input->post('user_name');
		$data['page_name']= $this->input->post('page_name');
		$data['tr_type']=$this->input->post('tr_type');
		$data['keyword']=$this->input->post('keyword');
		$this->load->model('admin/Access_control');
		$data['user_records'] =$this->Access_control->get_user_names();
		$data['log_records'] =$this->Access_control->get_log_details();
        	$data['tr_records'] =$this->Access_control->get_transactions_type();
		$data['page_records'] =$this->Access_control->get_page_names_for_log();
		$data['main_content'] = 'login/log_details';
	    $this->load->view('includes/template', $data);
	}

    function view_log_desc() {
        $this->load->model('admin/Access_control');
        $data['log_records'] =$this->Access_control->get_log_desc();
        $data['main_content'] = 'login/log_desc';
        $this->load->view('includes/template', $data);
    }

// log reports for customer

    function select_customer_log($code){
        $data['log_id']=$code;
        $this->load->model('admin/Access_control');
        $data['log_records'] =$this->Access_control->get_log_details_by_id($code);
        $data['main_content'] = 'login/customer_log_details';
        //$this->load->view('includes/template', $data);
        $this->load->view('login/customer_log_creation_details', $data);
    }

    function select_customer_history($code)  {
        $data['log_id']=$code;
        $this->load->model('admin/Access_control');
        $data['log_records'] =$this->Access_control->get_log_history_by_id($code);
        $data['main_content'] = 'login/customer_log_details';
        //$this->load->view('includes/template', $data);
        $this->load->view('login/customer_log_details', $data);
    }

    // log reports for bmw edit page

    function select_bmw_customer_log($code)  {
        $data['log_id']=$code;
        $this->load->model('admin/Access_control');
        $data['log_records'] =$this->Access_control->get_bmw_history_by_id($code);
        $data['main_content'] = 'login/customer_log_details';
        //$this->load->view('includes/template', $data);
        $this->load->view('login/customer_log_details', $data);
    }



   /* function view_discount_details()

    {

        $data['title'] = "Discount Details";

        $this->load->model('admin/Interest_setting');

        $data['discount_records'] =$this->interest_setting->get_discount_details();



        $data['msg']="";



        $data['main_content'] = 'admin/discount_details';

        $this->load->view('includes/template', $data);



    }

*/

    // calculation of diccount logic

    function calculate_discount() {
        $data['title'] = "Discount Calculation";
        $this->load->model('admin/Interest_setting');
        $this->interest_setting->cal_discount();
        $data['discount_records'] =$this->Interest_setting->get_discount_details();
    }

    function send_web_notice() {
        $data['title'] = "Send Web Notice";
        $data['occupier_id']='';
        $this->load->model('occupier/Occupier_model');
        $data['occupier_records']=$this->Occupier_model->get_occupier_records();
        $data['msg']="";
        $data['main_content'] = 'admin/web_notice';
        $this->load->view('includes/template', $data);
    }

    function add_notice()  {
        $data['title'] = "Send Web Notice";
        $data['occupier_id']=$this->input->post('occupier_id');
        $this->load->model('occupier/Occupier_model');
        $data['occupier_records']=$this->Occupier_model->get_occupier_records();
        $this->Occupier_model->add_notice_records();
        $data['msg']="Notice Sucessfully Send To Occupier";
        $data['main_content'] = 'admin/web_notice';
        $this->load->view('includes/template', $data);
    }

	function test_navbar_click() {
		$this->load->view('includes/header');
		$this->load->view('includes/top_navbar2');
	}

	function demo_topnav_hover() {
		$data['title'] = "Category Details";
       	$this->load->view('includes/header');
		$this->load->view('includes/topnav');
		$this->load->view('category/add_category');
	}

	/* ----------- GST strt ------------ */

	function view_gst_list() {
		$this->load->model('admin/Interest_setting');
		$data['gst_list'] = $this->Interest_setting->get_gst_records_sort_by_order();
		$data['main_content']='admin/list_gst';
		$this->load->view('includes/template',$data);
	}

	function view_gst_form() {
		$data['main_content']='admin/add_gst';
		$this->load->view('includes/template',$data);
	}

	function view_edit_gst() {
		$id=$this->input->post('gst_master_id');
		$hsn_code=$this->input->post('hsn_code');

		$this->load->model('admin/Interest_setting');
		$data['sub_gst_details']=$this->Interest_setting->get_gst_records_by_id($id);
		$data['gst_rec']=$id;

		$data['main_content']='admin/edit_gst';
		$this->load->view('includes/template',$data);
	}

	function add_gst_data() {
		$this->load->model('admin/Interest_setting');
		$id=$this->Interest_setting->add_gst_record();

        if($id!=''){
        	$this->session->set_flashdata('success', 'Record Successfully Saved');
			redirect('admin/view_gst_list');
        }
		else{
			$this->session->set_flashdata('warning', 'Duplicate Record');
			redirect('admin/view_gst_form');
		}
  	}

	function update_gst_data() {
		$id=$this->input->post('gst_master_id');
		//$category_name=$this->input->post('category_name');
		$this->load->model('admin/Interest_setting');
		$id = $this->Interest_setting->update_gst_record();

		if($id==1)
		{
			$this->session->set_flashdata('flashSuccess','Record Successfully Updated');
			redirect('admin/view_gst_list');
		}
        else
        {
            $this->session->set_flashdata('warning', 'Duplicate Record');
            redirect('admin/view_edit_gst');
        }
	}

	function get_count_of_type_of_item()
	{
		$this->load->model('admin/Interest_setting');
		$data['count']=$this->Interest_setting->get_count_of_type_of_item();

		foreach ($data['count'] as $row) {
			$cnt= $row->count;
		}
		$value=array('cnt'=>$cnt);
		echo json_encode($value);
	}


	/* ----------- GST end ------------ */

    /*-----------------------------Email Configuration Start-----------------------------------*/

	function add_email_configuration_details()
	{
        $data['title'] = "Email Configuration Details";
		$this->load->model('admin/Access_control');
		$data['email_configuration_details']=$this->Access_control->get_email_configuration_details();
        $data['main_content'] = 'admin/add_email_configuration.php';
 		$this->load->view('includes/template', $data);
	}

	function update_email_configuration()
	{
		$data['title'] = "Email Configuration Details";
		$this->load->model('admin/Access_control');
		$id =$this->Access_control->update_email_configuration();
		if($id!='')
		{
			$this->session->set_flashdata('flashSuccess','Record Successfully Updated');
			redirect('Admin/add_email_configuration_details');
		}
		else {
             $this->session->set_flashdata('flashSuccess', 'Record Not Updated');

         redirect('Admin/add_email_configuration_details');
        }
	}

	/*-----------------------------Email Configuration End-----------------------------------*/

/*-----------------------------------Complaint Start -------------------------------------------------*/

	function view_complaint_add()
	{
	  $data['main_content'] = 'admin/add_complaint_master';
	  $this->load->view('includes/template', $data);
	}

	function add_complaint_data()
	{
  		$this->load->model('admin/Access_control');
		$insert_id=$this->Access_control->insert_complaint_data();

        if($insert_id!=''){
        	$this->session->set_flashdata('success', 'Record Successfully Saved');
			redirect('admin/view_customer_complaint_list');
        }
		else{
			$this->session->set_flashdata('warning', 'Duplicate Record');
			redirect('admin/view_complaint_add');
		}
	}

	function view_customer_complaint_list() { // list page
		$this->load->model('admin/Access_control');
		$data['cust_records']=$this->Access_control->get_complaint_record();
		$data['main_content'] = 'admin/view_complaint_master_list';
		$this->load->view('includes/template', $data);
	}

	function edit_complaint_master() { // edit page
		$id=$this->input->post('id');
		$type = $this->input->post('type');
		$this->load->model('admin/Access_control');
		$data['complaint_records']=$this->Access_control->get_complaint_record_by_id($id);
		$data['main_content'] = 'admin/edit_complaint_master.php';
		$this->load->view('includes/template', $data);
	}

	function update_complaint_master () { // update code
  	    $data['title'] = "Complaint Master Details";
		$this->load->model('admin/Access_control');
		$id =$this->Access_control->update_comlpaint_master();
		if($id!='')
		{
			$this->session->set_flashdata('flashSuccess','Record Successfully Updated');
			redirect('Admin/view_customer_complaint_list');
		}
		else {
             $this->session->set_flashdata('flashSuccess', 'Record Not Updated');

         redirect('Admin/view_customer_complaint_list');
        }
  	}

	 function delete_comp_master_list(){
   	        $id = $this->input->post('id');
			$this->load->model('admin/Access_control');
			$res=$this->Access_control->delete_comp_master_record($id);
			echo $res;
   }

/******************************************Complaint End ************************************************/

/************************************Complaint Registration Start ********************************************/

   function view_complaint_register() // view
	{
		$this->load->model('admin/Access_control');
		$data['occupier_record'] = $this->Access_control->occupier_name();
		$data['occupier_type'] = $this->Access_control->occupier_type();
		$data['executive'] = $this->Access_control->get_user_names();
	   	$data['main_content'] = 'admin/add_complaint_register';
	 	$this->load->view('includes/template', $data);
	}

  function add_complaint_register_data() { // insert code
		$this->load->model('admin/Access_control');
		$insert_id=$this->Access_control->insert_register_data();

        if($insert_id){
        	$this->session->set_flashdata('success', 'Record Successfully Saved');
			redirect('Admin/view_customer_registration_list');
        }
		else{
			$this->session->set_flashdata('warning', 'Duplicate Record');
			redirect('Admin/complaint_register');
		}
  }

	function edit_complaint_register(){
		$this->load->model('admin/Access_control');
		$data['occupier_record'] = $this->Access_control->occupier_name();
		$data['occupier_type'] = $this->Access_control->occupier_type();
		$data['executive'] = $this->Access_control->get_user_names();
		$data['comp_details']=$this->Access_control->get_complaint_record_by_idd();
		$data['main_content'] = 'admin/edit_complaint_register.php';
		$this->load->view('includes/template', $data);
	}

	function view_customer_registration_list() { // list page
		$data['from'] =date('01-m-Y');
		$data['to'] =date('d-m-Y');
		$this->load->model('admin/Access_control');
		$data['cust_reg_records']=$this->Access_control->get_comp_reg_list($data['from'],$data['to']);
		$data['main_content'] = 'admin/view_complaint_registration_list';
		$this->load->view('includes/template', $data);
	}

	function export_complaint_registration() { // export page
		$data['from'] =$this->input->post('from');
		$data['to'] =$this->input->post('to');

		$this->load->model('report_model/report_model');
		$data['print_company_name']=$this->report_model->get_company_details_print();

		$this->load->model('admin/Access_control');
		$data['cust_reg_records']=$this->Access_control->get_comp_reg_list($data['from'],$data['to']);
		$this->load->view('admin/export_complaint_registration', $data);
	}

	function get_customer_registration_list() { // list page
		$data['from'] =$this->input->post('from');
		$data['to'] =$this->input->post('to');

		$this->load->model('admin/Access_control');
		$data['cust_reg_records']=$this->Access_control->get_comp_reg_list($data['from'],$data['to']);
		$data['main_content'] = 'admin/view_complaint_registration_list';
		$this->load->view('includes/template', $data);
	}
/*	function get_edit_complaint () {
  	    $data['title'] = "Complaint Master Details";
		$this->load->model('admin/Access_control');
		$id =$this->Access_control->get_complaint_record_by_idd();
		if($id!='')
		{
			$this->session->set_flashdata('flashSuccess','Record Successfully Updated');
			redirect('Admin/view_customer_registration_list');
		}
		else {
             $this->session->set_flashdata('flashSuccess', 'Record Not Updated');

         redirect('Admin/view_complaint_register');
        }
  	}
 *
 */

	function update_complaint_register() { // update code

  		$data['title'] = "Complaint register Details";
		$this->load->model('admin/Access_control');
		$id =$this->Access_control->update_complaint_register_list();
		if($id!='')
		{
			$this->session->set_flashdata('flashSuccess','Record Successfully Updated');
			redirect('Admin/view_customer_registration_list');
		}
		else {
             $this->session->set_flashdata('flashSuccess', 'Record Not Updated');

         redirect('Admin/edit_complaint_register');
        }
  	}

   function delete_cust_registration_list() {
		$id = $this->input->post('id');
		$this->load->model('admin/Access_control');
		$res=$this->Access_control->delete_comp_reg_record($id);
		echo $res;
	}

   ////////////////// Sticker Rate


	function sticker_rate_add() {
		$data['title'] = "Sticker Rate";
		$data['from'] =date('d-m-Y');
		$data['main_content'] = 'admin/sticker_rate_add';
        $this->load->view('includes/template', $data);
	}

	function add_sticker_rate()  { //in use
        $data['title'] = "Sticker Rate";
        $this->load->model('admin/Interest_setting');
        $insert_id =$this->Interest_setting->add_sticker_rate();

        if($insert_id!='') {
            $this->session->set_flashdata('success', 'Record Successfully Saved');
            redirect('admin/sticker_rate_list');
        }
        else {
            $this->session->set_flashdata('error', 'Record Not Added');
            redirect('admin/sticker_rate_add');
        }

    }


	function sticker_rate_list()   { // in use
        $data['title'] = "Sticker Rate";
        $this->load->model('admin/Interest_setting');
        $data['sticker_records'] =$this->Interest_setting->get_sticker_records();
        $data['msg']="";
        $data['main_content'] = 'admin/sticker_rate_list';
        $this->load->view('includes/template', $data);
    }

	function sticker_rate_edit()   { //in use
        $data['title'] = "Sticker Rate";
        $this->load->model('admin/Interest_setting');
        $data['sticker_rec'] =$this->Interest_setting->get_sticker_record_id();

		$data['main_content'] = 'admin/sticker_rate_edit';
        $this->load->view('includes/template', $data);
    }

	 function update_sticker_rate_records()
    {
       	$data['id']=$this->input->post('id');

		$this->load->model('admin/Interest_setting');
		$id = $this->Interest_setting->update_sticker();


         if($id==1)
         {
         	$this->session->set_flashdata('success', 'Record Successfully Updated');
         	redirect('admin/sticker_rate_list');
         }
         else
         {
            $this->session->set_flashdata('error','Record Already Exist');
            redirect('admin/sticker_rate_list');
         }
    }

	function delete_sticker_rate(){
		$this->load->model('admin/Interest_setting');
		$res = $this->Interest_setting->delete_sticker_rate();
		echo $res;
	}

	function view_renew_license()
	{
		$data['main_content'] = 'login/renew_license';
        $this->load->view('includes/template', $data);
	}

	function renew_license()
	{
        $key_2=$this->input->post('key');

        $this->load->model('company/company_model');
        $data['company_rec'] = $this->company_model->get_company_records();
        foreach ($data['company_rec'] as $row) {
            $state_code = $row->state_code;
            $op_code = $row->operator_code;
            $b_key = $row->barcode;
        }
        $code_1 = $state_code.$op_code;

        if(strlen($b_key)==24)
        {
              $first = substr($key_2, 0, 1);
              $last = substr($key_2, -1, 1);
              $middle = substr($key_2, 1, 24);
              $mid_len = strlen($middle);

               if($first == 'G' && $mid_len == 24 && $last == 'N')
               {
               		$this->load->helper('user_helper.php');
	               	$v_final = decrypt_code($middle, $code_1); // decode seriel_key
	                $v_date = decrypt_seriel_key($v_final); // get date
	                $today_date = date('d-m-Y');
	                $present_date = date('Y-m-d',strtotime($today_date));
	                $exp_date = date('Y-m-d',strtotime($v_date));
	                if($present_date < $exp_date)
	                {
	                    $this->load->model('Login_model');
	                    $this->Login_model->update_value_company($key_2);
					    $this->Login_model->alert_for_expiry();
	                    $data['main_content'] = 'login/renew_license';
					    $this->load->view('includes/template', $data);
					}
					else {
						$this->session->set_flashdata('warning', "Invalid License Key ");
                  		$data['main_content'] = 'login/renew_license';
				  		$this->load->view('includes/template', $data);
					}
               }
               else {
                  $this->session->set_flashdata('warning', "Invalid License Key ");
                  $data['main_content'] = 'login/renew_license';
				  $this->load->view('includes/template', $data);
               }
          }
          else {
                    $this->session->set_flashdata('warning', "Something Went Wrong...!!! ");
                    $this->load->view('login/key_login.php');
          }

	}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function view_messenger()	{
	$data['title'] = "Messenger";
	$data['user_id']="";
	$data['parent_id']=0;
	$this->load->model('admin/Access_control');
	$data['user_records'] =$this->Access_control->get_user_names();
	$data['main_content'] = 'admin/view_messanger';
    	$this->load->view('includes/template', $data);
}

   function add_messenger_data()
   {
		$data['title'] = "Messenger";
		$allowedExts = array("jpeg","jpg","pdf","png","csv","txt","doc");
		//$data['file_name']=$_FILES["file"]["name"];
		$file_tmp = $_FILES['file']['tmp_name'];
		$temp = explode(".", $_FILES["file"]["name"]);
		$extension = end($temp);
		$file_path='';

		if (($_FILES["file"]["size"] < 8000000) && in_array($extension, $allowedExts))
		{
			if ($_FILES["file"]["error"] > 0)
		        {
				    $this->session->set_flashdata('error', 'File not uploaded!!!');
		    	}

			else
		    	{
				move_uploaded_file($file_tmp, "/var/www/html/BMW/uploads/" . $_FILES["file"]["name"]);
				$file_path = $_FILES["file"]["name"];
				$message_date = $this->input->post('message_date');
				$user_id = $this->input->post('user');
				$msg_box = $this->input->post('msg_box');
			}

			$this->load->model('admin/Access_control');
        		$id =$this->Access_control->insert_documents($file_path,$message_date,$msg_box);

			$this->session->set_flashdata('success', 'Record Successfully added');
         		redirect('admin/view_messenger');

		}
		elseif($file_tmp=='')
		{
			$file_path = '';
			$message_date = $this->input->post('message_date');
			$user_id = $this->input->post('user');
			$msg_box = $this->input->post('msg_box');

			$this->load->model('admin/Access_control');
        		$id =$this->Access_control->insert_documents($file_path,$message_date,$msg_box);

			$this->session->set_flashdata('success', 'Record Successfully added, But empty attachment');
		    redirect('admin/view_messenger');
		}
		else{
			$this->session->set_flashdata('error','Failed to Upload. Please check file size and extension');
		    	redirect('admin/view_messenger');
		}
	}


	function view_messenger_list()
	{
		$data['title'] = "Messenger";
		if($this->input->post('from'))
		{
			$data['from']=$this->input->post('from');
			$data['to']=$this->input->post('to');
		}
		else {
			$data['from']=date('Y-m-d');
			$data['to']=date('Y-m-d');
		}

		$data['user_id']="";
		$this->load->model('admin/Access_control');
		$data['user_records'] =$this->Access_control->get_user_names();
        	$data['sent_msg']=$this->Access_control->sent_messenger_list($data['from'],$data['to']);
        	$data['received_msg']=$this->Access_control->received_messenger_list($data['from'],$data['to']);

		$data['main_content'] = 'admin/view_messenger_list';
    		$this->load->view('includes/template', $data);
	}

	function detailed_messenger_data() {
		$data['title'] = "Messenger";
		$id = $this->uri->segment('3');
		$data['msg_id'] = $id;

		$this->load->model('admin/Access_control');
		$id =$this->Access_control->update_messeneger_seen_data($data['msg_id']);
		$data['msg_data']=$this->Access_control->message_details_by_id($data['msg_id']);

		$data['main_content'] = 'admin/view_message_details';
    	$this->load->view('includes/template', $data);
	}
	function view_messenger_reply_form()
	{
		$data['title'] = "Messenger";
		$uid = $this->uri->segment('3');
		$parent_id = $this->uri->segment('4');
		$data['user_id']=$uid;
		$data['parent_id']=$parent_id;
		$this->load->model('admin/Access_control');
		$data['user_records'] =$this->Access_control->get_user_names();
		$data['main_content'] = 'admin/view_messanger';
	  $this->load->view('includes/template', $data);
  }

  function view_all_occupier()
  {
    $data['title'] = "View All Occupier";
    $this->load->model('admin/Access_control');
    $data['records'] =$this->Access_control->get_all_occupier();
    $data['main_content'] = 'admin/view_all_occupier';
    $this->load->view('includes/template', $data);
  }
  function dbbackup()
	{
		// Load the DB utility class
		$this->load->dbutil();
		$date = date('Y-m-d h:i:s');
		$prefs = array(
			'tables'        => array('bmwregistration', 'invoice_master', 'voucher_transaction', 'proforma_invoice_master'),   // Array of tables to backup.
			'ignore'        => array('daily_waste_collection', 'daily_waste_collection_new'),                     // List of tables to omit from the backup
			'format'        => 'txt',                       // gzip, zip, txt
			'filename'      => 'mybackup.sql',              // File name - NEEDED ONLY WITH ZIP FILES
			'add_drop'      => TRUE,                        // Whether to add DROP TABLE statements to backup file
			'add_insert'    => TRUE,                        // Whether to add INSERT data to backup file
			'newline'       => "\n"                         // Newline character used in backup file
		);
		// Backup your entire database and assign it to a variable
		//echo "Starting Database backup";
		$backup = $this->dbutil->backup($prefs);
		//echo "Starting Database backup";

		// Load the file helper and write the file to your server
		$this->load->helper('file');
		write_file("/home/webadmin/chiplunbmw/BMW/MBHM_database$date.sql.gz", $backup);

		// Load the download helper and send the file to your desktop
		//$this->load->helper('download');
		//force_download("MBHM_database$date.sql.gz", $backup);
	}
/***********************************    End CI Controller*************************************/
}
?>
