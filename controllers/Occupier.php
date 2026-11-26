<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

date_default_timezone_set('Asia/Kolkata');

class Occupier extends CI_Controller {

/////////////////////////////////BMW Registration Start////////////////////////////////////////

	function __construct() {
            parent::__construct();
           	$this->load->helper('barcodedetails_helper.php');
    }

 function bmwregister_occupier() // in use
	{
		$data['title'] = "BMW Registration (Add)";
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['division_records'] =$this->pmc_division_model->get_records();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_area_model');
		$data['area_records'] =$this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_type_of_estb_model');
		$data['pmc_type_of_estb_records'] =$this->pmc_type_of_estb_model->get_records_sort_by_order();
        	$this->load->model('medical/pmc_medical_model');
        	$data['qualification_records']=$this->pmc_medical_model->get_records();
        	$data['medical_records']=$this->pmc_medical_model->get_records_medical();
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] =$this->routes_model->get_records();
		$this->load->model('occupier/occupier_model');
		$value1 =$this->occupier_model->get_occupier_reg_no();
		$strLen = strlen($value1);
		$value  = (((int) $value1) + 1);
		$data['cust_reg_no'] = str_pad($value, $strLen, '0', STR_PAD_LEFT);
		$this->load->model('category/category_model');
		$data['category_records']=$this->category_model->get_records_sort_by_order();
		$data['cpcb_hcf_type']=$this->category_model->get_cpcb_hcf_type();
		$data['zone_list']=$this->category_model->get_zone_list();
		$data['category_groups']=$this->category_model->get_records_category_master();
		$data['mpcb_zone_list']=$this->category_model->get_mpcb_zone_list();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records']=$this->pmc_division_model->get_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['time'] =$this->pmc_area_model->get_time();	//Working time
		$this->load->model('division/pmc_division_model');
	    $data['pmc_village_records']=$this->pmc_division_model->get_village_list_records();	
		$this->load->model('occupier/occupier_model');
	 	$temp_cust_code = $this->occupier_model->get_cust_code();
	 	$cust_code = generate_cust_code($temp_cust_code);
		$data['cust_no']= $cust_code;

		$this->load->model('occupier/occupier_model');
		$data['occu_parent']=$this->occupier_model->get_occu_parent_records();
		$data['occu_ratings']=$this->occupier_model->get_occu_ratings();

		$data['main_content'] = 'occupier/add_bmw_register';
		$this->load->view('includes/template', $data);
	}


	public function check_no_of_beds()
	{
		$this->load->model('occupier/occupier_model');
		$data['bed_count']=$this->occupier_model->check_no_of_beds();
		foreach ($data['bed_count'] as $row) {
			$cnt= $row->cnt;
			$min= $row->min_beds;
			$max=$row->max_beds;
		}
		$value=array('cnt'=>$cnt,'min'=>$min,'max'=>$max);
		echo json_encode($value);
	}

	 function select_edit_occupier() // in use
	{
		$data['title'] = "BMW Registration (Edit)";
		$data['disp_name']="";
		$data['occupier_id']="";
        	$data['edit_occupier_id']="";
		$data['main_content'] = 'occupier/select_edit_occupier';
		$this->load->view('includes/template', $data);
	}

	function add_occupier() // in use
	{	
		// print_r($_POST);	
		// exit;
		
		$data['title'] = "BMW Registration (Add)";
		$this->load->model('occupier/occupier_model');		
	 $insert_id = $this->occupier_model->add_occupier_record();



		$data['edit_occupier_id']= $insert_id;

		try{
			$this->load->model('medical/incharge_qual_model');
			$this->incharge_qual_model->add_occupier_incharge_certificates($insert_id);
			$this->load->model('medical/incharge_certi_model');
			$this->incharge_certi_model->add_occupier_incharge_certificates($insert_id);
			

		}
		catch(Exception $e)
		{	
			echo $e;
		}
		if($insert_id!='')
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('occupier/bmwregister_occupier');
		}
		else {
		$this->session->set_flashdata('error','Record Not Saved');
		redirect('occupier/bmwregister_occupier');
			}

	}
    function generate_certificate()
	{
	 	$data['from'] =date('Y-m-d');
		$data['to'] =date('Y-m-d');
		$this->load->model('occupier/Occupier_model');
		$data['occupier_records']=$this->Occupier_model->get_all_occupier_list();
		$data['occupier_id']=$this->uri->segment('3');
		$data['occupier_details']=$this->Occupier_model->get_records_by_occupier($data['occupier_id']);
		
		
		$data['main_content'] = 'occupier/generate_occupier_certificate';
		$this->load->view('includes/template', $data);
	}
	function view_occupier_certificate() //used in select_edit_occupier
	{
		$occupier_id=$this->input->post('occupier_id');
		$data['from'] =$this->input->post('from');
		$data['to'] =$this->input->post('to');
		$this->load->model('waste_collection/waste_model');
	    $data['temp']=$this->waste_model->get_registration_date($occupier_id);
	    foreach($data['temp'] as $row)
  	    {
	          $r_date=$row->r_date;
	          $category=$row->occu_category;
	          $division=$row->occu_division;
        }
        $data['records']=$this->waste_model->get_div_cat_name($division,$category);
        foreach($data['records'] as $row1)
        {
          $category_name=$row1->category_name;
          $data['division_name']=$row1->division_name;
        }

        $this->load->model('waste_collection/waste_model');
        $data['waste_records']=$this->waste_model->get_certificate_records($occupier_id,$data['from']);

	    $this->load->model('occupier/occupier_model');
	    $insert_id = $this->occupier_model->add_certificate_history($data['waste_records']);

	    // redirect('Occupier/view_certificate/'.$insert_id);
		redirect('Reports/occupier_certificate/'.$insert_id);

	}
    	function view_certificate() //used in select_edit_occupier
	{
		$certificate_id=$this->uri->segment('3');
	   	$this->load->model('company/company_model');
       		$data['company_records']= $this->company_model->get_company_records();
	   	foreach($data['company_records'] as $row)
		{
			$unique_code=$row->state_code.$row->operator_code;
		}
		$this->load->model('occupier/occupier_model');
		$data['records']= $this->occupier_model->get_certificate_history_records($certificate_id);
	   	foreach($data['records'] as $row)
		{
			$occupier_id=$row->occupier_id;
		}

		$data['child_records']= $this->occupier_model->get_child_data($occupier_id);

	    	//if($unique_code=='MH04')  // aurangabad
       		//	$this->load->view('occupier/certificate_aes',$data);
		//else
		$this->load->view('occupier/certificate',$data);
	}
	function view_certificate_contract() //used in select_edit_occupier
	{
		$certificate_id=$this->uri->segment('3');
	   	$this->load->model('company/company_model');
       		$data['company_records']= $this->company_model->get_company_records();
	   	foreach($data['company_records'] as $row)
		{
			$unique_code=$row->state_code.$row->operator_code;
		}
		$this->load->model('occupier/occupier_model');
		$data['records']= $this->occupier_model->get_certificate_contract_history_records($certificate_id);
	   	foreach($data['records'] as $row)
		{
			$occupier_id=$row->occupier_id;
		}

		$data['child_records']= $this->occupier_model->get_child_data($occupier_id);

		$this->load->view('occupier/certificate_contract',$data);
	}

	function view_add_oc() 
	{
		$data['certificate_id']=$this->uri->segment('3');
		$id=$this->input->post('certificate_id');
		$data['title'] = "Add OC";

		// $prifix='OC/'.date('y').'/';
		// $this->load->model('occupier/occupier_model');
		// $num = $this->occupier_model->get_next_code($prifix,'oc_code','certificatehistory',7)+1;
		// $digit=sprintf("%1$04d",$num);
		// if($digit=='0023')
		// $digit='0893';
		// $data['code'] =$prifix.$digit;

		$this->load->helpers('user');
		$from_date = get_fin_year_from_date();
		$to_date = get_fin_year_to_date();		
		$code_prifix = 'OC/'. date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/";
		

		$this->load->model('occupier/occupier_model');
		$num = $this->occupier_model->get_next_oc_code($code_prifix)+1;	
		// print_r("$num");

		$digit=sprintf("%1$04d",$num);
		$data['code'] =$code_prifix.$digit;
		
		if($this->input->post('oc_date')){

			$data['oc_date']=$this->input->post('oc_date');
		}
		else{
			$data['oc_date']=date('d-m-Y');
		}

		// print_r($data['code']);
		$data['driv_id'] =1;
		$this->load->model('vehicle/Vehicle_model');
		$data['driver_records']=$this->Vehicle_model->get_records_sort_by_order();
		$this->load->model('occupier/occupier_model');
		// $data['oc_details']=$this->occupier_model->get_records_by_id_as_row_oc($id);
		$data['oc_details']=$this->occupier_model->get_records_by_id_as_row_oc($id);

		$data['main_content'] = 'occupier/add_oc';
		$this->load->view('includes/template', $data);

	}
    function add_oc_data()
	{		$id=$this->input->post('certificate_id');
		// $data['oc_date']=date('d-m-Y',strtotime($this->input->post('oc_date')));;

        $data['log_id'] ='';
		$this->load->model('occupier/occupier_model');
		$data=$this->occupier_model->update_oc_records($id);

		$this->session->set_flashdata('success','Record Successfully Saved');
		redirect('Reports/occupier_certificate');
	}








    	function view_add_oc_list()
	{		
		$this->load->model('occupier/occupier_model');
		$data['oc_records']=$this->occupier_model->get_records_sort_by_add_oc();	

		$data['main_content'] = 'occupier/add_oc_list';
		$this->load->view('includes/template', $data);		
	}

	function edit_oc_details()
	{
		$data['title'] = "OC details(Edit)";
		$id=$this->input->post('oc');

		if($this->input->post('from')){

			$data['from']=$this->input->post('from');
		}
		else{
			$data['from']=date('d-m-Y');
		}
		$data['driv_id'] =1;
		$this->load->model('vehicle/Vehicle_model');
		$data['driver_records']=$this->Vehicle_model->get_records_sort_by_order();
		$data['oc_records']=$id;
		$this->load->model('occupier/occupier_model');
		$data['oc_details']=$this->occupier_model->get_records_by_id_as_row_oc($id);

		$data['main_content'] = 'occupier/edit_oc_details';

		$this->load->view('includes/template', $data);		
	}





     function get_cust_no()//used in add_bmw_registration
	{
		$cust_no = $this->input->post('name');
		$this->load->model('occupier/occupier_model');
		$data=$this->occupier_model->get_cust_no($cust_no);
		$this->output->set_output(json_encode($data));
	}

	//  function get_occupier_code() //used in add_bmw_registration
	// {
	// 	$cat_id = $this->input->post('category_id');
	// 	$div_id = $this->input->post('div_id');
	// 	$this->load->model('category/category_model');
	// 	$category_prefix=$this->category_model->get_records_by_id_as_row_code($cat_id);
	// 	$this->load->model('division/Pmc_division_model');
	// 	$division_prefix=$this->Pmc_division_model->get_division_prefix($div_id);
	// 	$prefix=$division_prefix.$category_prefix;

	// 	$this->load->model('occupier/occupier_model');
	// 	$max_code =$this->occupier_model->get_occupier_code($prefix);
	// 	$digit=str_pad(substr($max_code,4)+1,4,'0',STR_PAD_LEFT);
	// 	$next_number=sprintf("%04d",$digit);
    //     	$cust_code=$prefix.$next_number;
	// 	echo $cust_code;
	// 	/*
	// 	$strLen = strlen($value1);
	// 	$start_str = substr($value1, 0,2);
	// 	$value1 = substr($value1, 2,$strLen);
	// 	$value  = (((int) $value1) + 1);
	// 	$code= str_pad($value, $strLen-2, '0', STR_PAD_LEFT);
	// 	$cust_code = $start_str.$code;
	// 	if($cust_code ==1)
	// 	{
	// 	}*/
	// }

	function edit_occupier()
	{
		$data['title'] = "BMW Registration (Edit)";

		$data['created_date'] =date('Y-m-d');
		if($this->input->post('schema_date')){

			$data['schema_date']=$this->input->post('schema_date');
		}
		else{
			$data['schema_date']=date('d-m-Y');
		}
		$occupier_code = $this->input->post('occupier_id');

        	$data['log_id']=$occupier_code;

        	$this->load->model('occupier/occupier_model');
		$occupier_id = $this->occupier_model->get_occupier_id_from_code_as_row($occupier_code);
		$occu_id = $this->occupier_model->get_occupier_id_from_code_as_row($occupier_code);

		$this->load->model('medical/pmc_medical_model');
		$data['qualification_records']=$this->pmc_medical_model->get_occupier_qualification($occupier_id);
		$data['medical_records']=$this->pmc_medical_model->get_occupier_medical_asscociation($occupier_id);

		$data['disp_name']=	$this->input->post('occupier');
        	$data['occupier_id']=$this->input->post('occupier_id');
		$this->load->model('accounts/Debit_note');
		$data['ledger_id']=$this->Debit_note->get_customer_account_id($occu_id);

		$data['edit_occupier_id'] = $this->occupier_model->get_occupier_id_from_code_as_row($occupier_code);
		//$data['dr_qualification'] = $this->occupier_model->get_dr_quali_details();
		/*$this->load->model('occupier/authorised_model');
		$this->authorised_model->add_record($data['edit_occupier_id']);*/
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('corporation/corporation_model');
		$data['corporation_records'] =$this->corporation_model->get_records();
		$this->load->model('division/pmc_division_model');
		$data['division_records'] =$this->pmc_division_model->get_records();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_area_model');
		$data['area_records'] =$this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_type_of_estb_model');
		$data['pmc_type_of_estb_records'] =$this->pmc_type_of_estb_model->get_records_sort_by_order();
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] =$this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] =$this->routes_model->get_route_records($data['occupier_id']);
		$this->load->model('category/category_model');
		$data['category_records']=$this->category_model->get_records_sort_by_order();
		$data['cpcb_hcf_type']=$this->category_model->get_cpcb_hcf_type();
		$data['zone_list']=$this->category_model->get_zone_list();
		$data['category_groups']=$this->category_model->get_records_category_master();
		$data['mpcb_zone_list']=$this->category_model->get_mpcb_zone_list();	
	
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records']=$this->pmc_division_model->get_records();
		$this->load->model('category/schema_view_model');
		$data['schema_records']=$this->schema_view_model->get_billing_schema_records_for_occupier($occupier_id);
		$data['schema_records2']=$this->schema_view_model->get_billing_schema_records_for_occupier2($occupier_id);
		$this->load->model('occupier/occupier_model');
		$data['occupier_details']=$this->occupier_model->get_records_by_code($occupier_id);
		$this->load->model('occupier/occupier_beds_model');
		$data['beds_records']=$this->occupier_beds_model->get_records_by_code($occupier_id);
		$this->load->model('occupier/occupier_model');
		$data['schema_rec']=$this->occupier_model->get_schema_records($occupier_id);
		$data['schema_date']=$this->occupier_model->get_schema_date($occupier_id);

		$data['mpcb_bnh']=$this->occupier_model->get_mpcb_bnh_records($occupier_id);

		$this->load->model('pmc_model/pmc_area_model');
		$data['time'] =$this->pmc_area_model->get_time();	//Working Time

		$this->load->model('division/pmc_division_model');
	    $data['pmc_village_records']=$this->pmc_division_model->get_village_list_records();

		$data['image_records']=$this->occupier_model->get_image_document($occupier_id);
        	$this->load->model('occupier/occupier_model');
        	$data['occu_parent']=$this->occupier_model->get_occu_parent_records();
			$data['occu_ratings']=$this->occupier_model->get_occu_ratings();
			$data['cp_records']=$this->occupier_model->get_contact_person_records($occupier_id);

		$data['main_content'] = 'occupier/select_edit_occupier';
		$this->load->view('includes/template', $data);
	}


	function edit_occupier_from_dashboard()
	{
		$data['title'] = "BMW Registration (Edit)";
		$occupier_code = $this->uri->segment('3');
		$data['log_id']=$occupier_code;
    $this->load->model('occupier/occupier_model');
		$occupier_id = $this->occupier_model->get_occupier_id_from_code_as_row($occupier_code);
		$occu_id = $this->occupier_model->get_occupier_id_from_code_as_row($occupier_code);

		$this->load->model('medical/pmc_medical_model');
		$data['qualification_records']=$this->pmc_medical_model->get_occupier_qualification($occupier_id);
		$data['medical_records']=$this->pmc_medical_model->get_occupier_medical_asscociation($occupier_id);
		$data['disp_name']=	$this->input->post('occupier');
    $data['occupier_id']=$this->input->post('occupier_id');

		$this->load->model('accounts/Debit_note');
		$data['ledger_id']=$this->Debit_note->get_customer_account_id($occu_id);
		$data['edit_occupier_id'] = $this->occupier_model->get_occupier_id_from_code_as_row($occupier_code);
		//$data['dr_qualification'] = $this->occupier_model->get_dr_quali_details();
		/*$this->load->model('occupier/authorised_model');
		$this->authorised_model->add_record($data['edit_occupier_id']);*/
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();

		$this->load->model('corporation/corporation_model');
		$data['corporation_records'] =$this->corporation_model->get_records();

		$this->load->model('division/pmc_division_model');
		$data['division_records'] =$this->pmc_division_model->get_records();

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_area_model');
		$data['area_records'] =$this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_type_of_estb_model');
		$data['pmc_type_of_estb_records'] =$this->pmc_type_of_estb_model->get_records_sort_by_order();

		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] =$this->routes_model->get_records();

		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] =$this->routes_model->get_route_records($data['occupier_id']);

		$this->load->model('category/category_model');
		$data['category_records']=$this->category_model->get_records_sort_by_order();
  	$data['zone_list']=$this->category_model->get_zone_list();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records']=$this->pmc_division_model->get_records();

		$this->load->model('category/schema_view_model');
		$data['schema_records']=$this->schema_view_model->get_billing_schema_records_for_occupier($occupier_id);
  	$data['schema_records2']=$this->schema_view_model->get_billing_schema_records_for_occupier2($occupier_id);

		$this->load->model('occupier/occupier_model');
		$data['occupier_details']=$this->occupier_model->get_records_by_code($occupier_id);

		$this->load->model('occupier/occupier_beds_model');
		$data['beds_records']=$this->occupier_beds_model->get_records_by_code($occupier_id);

		$this->load->model('occupier/occupier_model');

		$this->load->model('pmc_model/pmc_area_model');
		$data['time'] =$this->pmc_area_model->get_time();	//Working Time

		$data['image_records']=$this->occupier_model->get_image_document($occupier_id);
  	$this->load->model('occupier/occupier_model');

  	$data['occu_parent']=$this->occupier_model->get_occu_parent_records();
		$data['main_content'] = 'occupier/select_edit_occupier';
		$this->load->view('includes/template', $data);
	}

	function print_edit_occupier()
	{
		$data['occupier_id'] = $this->input->post('occupier_id');
		$this->load->model('bags/Bag_sale_transaction_data_entity_model');
		$data['company_record']=$this->Bag_sale_transaction_data_entity_model->get_company_details();

		$this->load->model('occupier/occupier_model');
		$data['record_occu']=$this->occupier_model->get_print_document($data['occupier_id']);
		//$data['main_content'] = 'prints/print_edit_occupier';
		$this->load->view('prints/print_edit_occupier', $data);
		//$this->load->view('prints/print_edit_occupier', $data);
	}

	function edit_occupier_data()
	{

		$data['title'] = "BMW Registration (Edit)";
		$id=$this->input->post('id');
		$this->load->model('occupier/occupier_model');
		$res = $this->occupier_model->update_record_by_id();
		if($res==1)
        	{
 		    $this->load->model('medical/incharge_qual_model');
		    $this->incharge_qual_model->add_occupier_incharge_certificates($id);
		    $this->load->model('medical/incharge_certi_model');
		    $this->incharge_certi_model->add_occupier_incharge_certificates($id);
	 	    $this->session->set_flashdata('success', 'Record Successfully Updated');
		    redirect('occupier/select_edit_occupier');
		}
        	else {
		 $this->session->set_flashdata('error', 'Record Not Saved');
        	 redirect('occupier/select_edit_occupier');
         	}

	}

    function get_category_code()//used in add_bmw_registration
	{
		$this->load->model('occupier/occupier_model');
		$category_name=$this->occupier_model->get_category_code();

		echo $category_name;
	}

 	function get_division_change() //used in add_bmw_registration
	{
		$this->load->model('occupier/occupier_model');
		$data['schema_records']=$this->occupier_model->get_division_change();
		$this->load->view('ajax/select_schema', $data);
	}



	 function get_billing_rate() //used in add_bmw_registration
    {
        $this->load->model('occupier/occupier_model');
        $data=$this->occupier_model->get_billing_rates_for_occupier();
        $this->output->set_output(json_encode($data));
    }

    function check_certificate_alreay_issued() //used in add_bmw_registration
    {
        /*$this->load->model('admin/finance_model');
        $data['temp'] =$this->finance_model->get_active_fin_year_descr();
        $from_date=$data['temp']->from_date;
        $to_date=$data['temp']->to_date;*/
         $this->load->model('occupier/occupier_model');
         $cnt = $this->occupier_model->check_for_certificate_alreay_issued();
         echo $cnt;
    }

    function check_for_certificate_expiry_date() //used in add_bmw_registration
    {
        $occupier_id=$this->input->post('occupier_id');
         $this->load->model('occupier/occupier_model');
         $expiry_date = $this->occupier_model->check_for_certificate_expiry_date($occupier_id);
         echo $expiry_date;
    }

	/////////////////////////////////BMW Registration End////////////////////////////////////////

	////////////////////////// Functions///////////////////////////

 	function is_direct_billing()
	{
		$id= $this->input->post('division_id');
		$this->load->model('occupier/occupier_model');
		$direct_billing=$this->occupier_model->get_direct_billing($id);
		echo $direct_billing;

	}

 	function get_interest_applicable()//interest applicable
	{
		$this->load->model('occupier/occupier_model');
		$data['temp']=$this->occupier_model->get_interest_applicable();
		foreach($data['temp'] as $row)
		{
			$is_interest_applicable =$row->is_interest_applicable;
		}
		echo $is_interest_applicable;

	}

 	function get_transpotation_charge()
	{
		$this->load->model('occupier/occupier_model');
		$conveyance=$this->occupier_model->get_transpotation_charge();
		//$conveyance =trim(preg_replace('/\s+/', ' ', $conveyance));
		echo $conveyance;
	}

	function get_category_bedwise()
	{
		$this->load->model('occupier/occupier_model');
		$data['temp']=$this->occupier_model->get_category_bedwise();
		foreach($data['temp'] as $row)
		{
			$is_beded =$row->is_beded;
		}
		echo $is_beded;

	}

	function view_individual_ledger_details()
	{
		$data['title'] = "Report-Individual Ledger Details";
		$data['from']=date('d-m-Y');
		$data['to']=date('d-m-Y');
		$data['occupier_id'] ="";

		$this->load->model('report_model/report_model');
		$data['company_records']=$this->report_model->get_company_details_print();
		$data['ledger_type'] ='1';
		$data['type'] = '';
		$data['occu_detail'] = '';
        	$data['period']='';
		$this->load->model('accounts/debit_note');
		$data['account_records'] = $this->debit_note->get_account_group_list();

		$this->load->model('occupier/occupier_model');
		$data['occupier_records']=$this->occupier_model->get_records();
		$this->load->model('occupier/ledger_transaction_model');
		$data['ledger_transaction_records'] ="";
		$data['pi_records'] ="";

		$this->load->model('admin/finance_model');
		$data['temp'] =$this->finance_model->get_active_fin_year_descr();
		$data['from']=$data['temp']->from_date;
		$data['main_content'] = 'reports/account/view_individual_ledger_details';
		$this->load->view('includes/template', $data);
	}

	function search_individual_ledger_details()
	{
		$data['from']=date('d-m-Y',strtotime($this->input->post('from')));;
		$data['to']=date('d-m-Y',strtotime($this->input->post('to')));
		$data['title'] = "Report-Individual Ledger Details";

		$data['type'] = $this->input->post('type');
		$data['ledger_type'] = $this->input->post('ledger_type');
		//$data['occupier_id']=$this->input->post('occupier');
		$data['occupier_id']=$this->input->post('occupier_id');
		$data['period']=$this->input->post('period');

		$this->load->model('report_model/report_model');
		$data['company_records']=$this->report_model->get_company_details_print();

		$this->load->model('occupier/occupier_model');
        	$data['occupier_detail'] =  $this->occupier_model->get_occupier_all_details($data['occupier_id']);

		foreach($data['occupier_detail'] as $row)
		{
		    $from = $row->occu_registration;
		    $data['beds'] = $row->beds_count;
		    $data['closed'] = $row->is_closed;
		    $data['closed_date'] = $row->occu_closure_date;
				if($row->occu_closure_date=='0000-00-00')
				{
				$data['closed_date']='NA';
				}
				else {
				$data['closed_date']=$row->occu_closure_date;
				}
				$data['beds_updated_date']=$row->beds_updated_date;

		}
		if($this->input->post('from')=="")
		{
		    $data['from']=$from;
		}

		else
		{
		    $data['from']=$this->input->post('from');
		}
		if($this->input->post('to')=="")
		{
		    $data['to']=date('Y-m-d');
		}
		else
		{
		    $data['to']=$this->input->post('to');
		}
			$this->load->model('occupier/occupier_model');
			$data['occupier_records']=$this->occupier_model->get_records();

			$this->load->model('occupier/occupier_model');
			$ledger_id = $this->occupier_model->get_ledger_id_by_id_as_row($data['occupier_id']);

			$this->load->model('accounts/debit_note');
			$data['sandray_ledger_records'] =$this->debit_note->get_gen_ledger_records();
		$data['occu_detail']=$this->debit_note->get_acc_details2();
		$data['account_records'] = $this->debit_note->get_account_group_list();

		$this->load->model('occupier/ledger_transaction_model');
		$data['ledger_transaction_records'] =$this->ledger_transaction_model->get_records_with_dates_with_interest_debit($data['occupier_id'],$data['from'],$data['to'],$data['ledger_type'],$data['type']);
		$data['pi_records'] =$this->ledger_transaction_model->get_proforma_invoice_details($data['from'],$data['to'],$data['occupier_id']);
		// print_r($data['pi_records']);

		$data['main_content'] = 'reports/account/view_individual_ledger_details';
		$this->load->view('includes/template', $data);
	}

	function get_individual_ledger_details()
	{
		$data['title'] = "Report-Individual Ledger Details";
		$this->load->model('admin/finance_model');
		$data['temp'] =$this->finance_model->get_active_fin_year_descr();
		$data['from']=$data['temp']->from_date;
		$data['to']=date('d-m-Y');

		$data['type'] = 8;
		$data['ledger_type'] = 3;
		$data['occupier_id']=$this->input->post('occupier_id');
		$data['period']='';

		$this->load->model('occupier/occupier_model');
        	$data['occupier_detail'] =  $this->occupier_model->get_occupier_all_details($data['occupier_id']);

		foreach($data['occupier_detail'] as $row)
		{
		    $from = $row->occu_registration;
		    $data['beds'] = $row->beds_count;
		    $data['closed'] = $row->is_closed;
		    $data['closed_date'] = $row->occu_closure_date;
				if($row->occu_closure_date=='0000-00-00')
				{
				$data['closed_date']='NA';
				}
				else {
				$data['closed_date']=$row->occu_closure_date;
				}
				$data['beds_updated_date']=$row->beds_updated_date;
		}
		$this->load->model('report_model/report_model');
		$data['company_records']=$this->report_model->get_company_details_print();

		//$this->load->model('occupier/occupier_model');
		//$data['occupier_records']=$this->occupier_model->get_records();

		$this->load->model('accounts/debit_note');
		$ledger_id = $this->debit_note->get_customer_account_id_for_invoice($data['occupier_id']);
		$data['occupier_id']=$ledger_id;
		$data['sandray_ledger_records'] =$this->debit_note->get_gen_ledger_records();
		$data['occu_detail']=$this->debit_note->get_acc_details1($ledger_id);
		$data['account_records'] = $this->debit_note->get_account_group_list();

		$this->load->model('occupier/ledger_transaction_model');
		$data['ledger_transaction_records'] = $this->ledger_transaction_model->get_records_with_dates_with_interest_debit($ledger_id,$data['from'],$data['to'],3,$data['type']);
		$data['main_content'] = 'reports/account/view_individual_ledger_details';
		$this->load->view('includes/template', $data);
	}

	function print_individual_ledger_account_details()
	{
		$data['from']=date('d-m-Y',strtotime($this->input->post('from')));;
		$data['to']=date('d-m-Y',strtotime($this->input->post('to')));

		$data['type'] = $this->input->post('type');
		$data['ledger_type'] = $this->input->post('ledger_type');
		$data['occupier_id']=$this->input->post('occupier_id');
		$data['period']=$this->input->post('period');

		$this->load->model('occupier/occupier_model');
        	$data['occupier_detail'] =  $this->occupier_model->get_occupier_all_details($data['occupier_id']);

		foreach($data['occupier_detail'] as $row)
		{
		    $from = $row->occu_registration;
		    $data['beds'] = $row->beds_count;
		    $data['closed'] = $row->is_closed;
		    $data['closed_date'] = $row->occu_closure_date;
				if($row->occu_closure_date=='0000-00-00')
				{
				$data['closed_date']='NA';
				}
				else {
				$data['closed_date']=$row->occu_closure_date;
				}
				$data['beds_updated_date']=$row->beds_updated_date;

		}
		if($this->input->post('from')=="")
		{
		    $data['from']=$from;
		}

		else
		{
		    $data['from']=$this->input->post('from');
		}
		if($this->input->post('to')=="")
		{
		    $data['to']=date('Y-m-d');
		}
		else
		{
		    $data['to']=$this->input->post('to');
		}
			$this->load->model('report_model/report_model');
			$data['print_company_name']=$this->report_model->get_company_details_print();

			$this->load->model('occupier/occupier_model');
			$data['occupier_records']=$this->occupier_model->get_records();

			$this->load->model('occupier/occupier_model');
			$ledger_id = $data['occupier_id'];

			$this->load->model('accounts/debit_note');
			//$data['sandray_ledger_records'] =$this->debit_note->get_gen_ledger_records();
		$data['occu_detail']=$this->debit_note->get_acc_details2();
		$data['account_records'] = $this->debit_note->get_account_group_list();

			$this->load->model('occupier/ledger_transaction_model');
			$data['ledger_transaction_records'] =$this->ledger_transaction_model->get_records_with_dates_with_interest_debit($ledger_id,$data['from'],$data['to'],$data['ledger_type'],$data['type']);
			$data['pi_records'] =$this->ledger_transaction_model->get_proforma_invoice_details($data['from'],$data['to'],$data['occupier_id']);
		$this->load->view('prints/print_individual_ledger_account_details', $data);
	}


	function export_individual_ledger_account_details()
	{
		$data['from']=date('d-m-Y',strtotime($this->input->post('from')));;
		$data['to']=date('d-m-Y',strtotime($this->input->post('to')));
		$data['type'] = $this->input->post('type');
		$data['ledger_type'] = $this->input->post('ledger_type');
	        $data['occupier_id']=$this->input->post('occupier_id');
	        $data['period']=$this->input->post('period');

		$this->load->model('occupier/occupier_model');
	        $data['occupier_detail'] =  $this->occupier_model->get_occupier_all_details($data['occupier_id']);

	        foreach($data['occupier_detail'] as $row)
	        {
	            $from = $row->occu_registration;
	            $data['beds'] = $row->beds_count;
	            $data['closed'] = $row->is_closed;
	            $data['closed_date'] = $row->occu_closure_date;
			if($row->occu_closure_date=='0000-00-00')
			{
			$data['closed_date']='NA';
			}
			else {
			$data['closed_date']=$row->occu_closure_date;
			}
			$data['beds_updated_date']=$row->beds_updated_date;

	        }
	        if($this->input->post('from')=="")
	        {
	            $data['from']=$from;
	        }

	        else
	        {
	            $data['from']=$this->input->post('from');
	        }
	        if($this->input->post('to')=="")
	        {
	            $data['to']=date('Y-m-d');
	        }
	        else
	        {
	            $data['to']=$this->input->post('to');
	        }

		$this->load->model('report_model/report_model');
		$data['print_company_name']=$this->report_model->get_company_details_print();
		$this->load->model('occupier/occupier_model');
		$data['occupier_records']=$this->occupier_model->get_records();

		$this->load->model('occupier/occupier_model');
		$ledger_id = $data['occupier_id'];

		$this->load->model('accounts/debit_note');
		//$data['sandray_ledger_records'] =$this->debit_note->get_gen_ledger_records();
		$data['occu_detail']=$this->debit_note->get_acc_details2();
		$data['account_records'] = $this->debit_note->get_account_group_list();

		$this->load->model('occupier/ledger_transaction_model');
		$data['ledger_transaction_records'] =$this->ledger_transaction_model->get_records_with_dates_with_interest_debit($ledger_id,$data['from'],$data['to'],$data['ledger_type'],$data['type']);
		$data['pi_records'] =$this->ledger_transaction_model->get_proforma_invoice_details($data['from'],$data['to'],$data['occupier_id']);
		$this->load->view('excel_reports/export_individual_ledger_account_details', $data);
	}
	
////////////////////////////////////Functions End//////////////////////////////////////////////

/////////////////////////////////////////Discontinued Report start////////////////////////////////

	function view_account_summary_discontined_occupier() // in use
	{
		$data['title'] = "Report-Account Summary Of discontinued Clients";
		$data['to'] =date('Y-m-d');
		$data['show'] ="";
		$data['direct'] ="";
		// $data['division_id']="";
		// $data['category_id'] ="";
		$data['direct'] ="";
		$data['occu_ward']=$this->input->post('occu_ward');	
	$data['mpcb_zone']=$this->input->post('mpcb_zone');
	$data['zone']=$this->input->post('zone');
	$data['city']=$this->input->post('city');
	$data['occu_location_id']=$this->input->post('occu_location_id');
        $data['division_id']=$this->input->post('division');
        $data['category']=$this->input->post('category');

		$data['ledger_type']=3;

		// $this->load->model('division/pmc_division_model');
		// $data['division_records'] =$this->pmc_division_model->get_records();
		// $this->load->model('category/category_model');
		// $data['category_records']=$this->category_model->get_records();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list']=$this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] =$this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records']=$this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records']=$this->category_model->get_records();
	
		$this->load->model('admin/finance_model');
		$data['temp'] =$this->finance_model->get_active_fin_year_descr();
		$data['from']=date('d-m-Y',strtotime($data['temp']->from_date));
		$this->load->model('occupier/ledger_transaction_model');
		$data['ledger_transaction_records'] ="";
		$data['main_content'] = 'reports/account/view_account_summary_discontnued_occupier';
		$this->load->view('includes/template', $data);
	}
	function search_account_summary_discontined_occupier()
	{
		$data['title'] = "Report-Account Summary Of discontinued Clients";
		$data['from'] =$this->input->post('from');
		$data['to'] =$this->input->post('to');
		// $data['division_id']=$this->input->post('division_id');
		// $data['category_id'] =$this->input->post('category_id');
		$condition ='YES';
		$data['ledger_type']=$this->input->post('ledger_type');
		$data['occu_ward']=$this->input->post('occu_ward');	
	$data['mpcb_zone']=$this->input->post('mpcb_zone');
	$data['zone']=$this->input->post('zone');
	$data['city']=$this->input->post('city');
	$data['occu_location_id']=$this->input->post('occu_location_id');
        $data['division_id']=$this->input->post('division');
        $data['category']=$this->input->post('category');

	
        $this->load->model('pmc_model/pmc_ward_model');
	$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
	$this->load->model('pmc_model/pmc_location_model');
	$data['mpcb_zone_list']=$this->pmc_location_model->get_mpcb_zone_list();
	$data['zone_records'] =$this->pmc_location_model->get_zone_records();
	$this->load->model('pmc_model/pmc_area_model');
	$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
	$this->load->model('pmc_model/pmc_location_model');
	$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
	$this->load->model('division/pmc_division_model');
	$data['pmc_divison_records']=$this->pmc_division_model->get_records();
	$this->load->model('category/category_model');
	$data['category_records']=$this->category_model->get_records();

		// $this->load->model('division/pmc_division_model');
		// $data['division_records'] =$this->pmc_division_model->get_records();
		// $this->load->model('category/category_model');
		// $data['category_records']=$this->category_model->get_records();
		$this->load->model('occupier/temp_debit_credit_model');
		$data['account_summary_records'] =$this->temp_debit_credit_model->get_accounts_summary($condition);
		$data['main_content'] = 'reports/account/view_account_summary_discontnued_occupier';
		$this->load->view('includes/template', $data);
	}
	function print_account_summary_discontinued_occupier()
	{
		$data['title'] = "Report-Account Summary Of discontinued Clients";
		$data['from'] =$this->input->post('from');
		$data['to'] =$this->input->post('to');
		$data['division_id']=$this->input->post('division_id');
		$data['category_id'] =$this->input->post('category_id');
		$condition ='YES';
		$data['ledger_type']=$this->input->post('ledger_type');
		$this->load->model('division/pmc_division_model');
		$data['division_records'] =$this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records']=$this->category_model->get_records();
		$this->load->model('occupier/temp_debit_credit_model');
		$this->load->model('report_model/report_model');
		$data['print_company_name']=$this->report_model->get_company_details_print();
		$data['account_summary_records'] =$this->temp_debit_credit_model->get_accounts_summary($condition);
		$this->load->view('prints/print_account_summary_discontinued_occupier', $data);
	}
	function export_account_summary_discontinued_occupier()
	{
		$data['title'] = "Report-Account Summary Of discontinued Clients";
		$data['from'] =$this->input->post('from');
		$data['to'] =$this->input->post('to');
		$data['division_id']=$this->input->post('division_id');
		$data['category_id'] =$this->input->post('category_id');
		$condition ='YES';
		$data['ledger_type']=$this->input->post('ledger_type');
		$this->load->model('division/pmc_division_model');
		$data['division_records'] =$this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records']=$this->category_model->get_records();
		$this->load->model('report_model/report_model');
		$data['print_company_name']=$this->report_model->get_company_details_print();
		$this->load->model('occupier/temp_debit_credit_model');
		$data['account_summary_records'] =$this->temp_debit_credit_model->get_accounts_summary($condition);
		$this->load->view('excel_reports/export_account_summary_discontinued_occupier', $data);
	}

////////////////////////////////////Discontinued Report end//////////////////////////////////////

/////////////////////////////Account Summary Start///////////////////////////////////

	function view_account_summary() // in use
	{
		$data['title'] = "Reprot-Account Summary";
		$this->load->model('admin/finance_model');
		$data['temp'] =$this->finance_model->get_active_fin_year_descr();
		$data['from']=$data['temp']->from_date;
		$data['to'] =date('Y-m-d');
		$data['show'] ="";
		$data['occupier_id'] ="";
		// $data['division_id']="";
		// $data['category_id'] ="";
        	$data['close'] ="";
		// $data['city']="";
		// $data['zone_id']='';
		$data['ledger_type']=1;
		$data['occu_ward']="";
		$data['mpcb_zone']="";
		$data['zone']="";
		$data['city']="";
		$data['occu_location_id']="";
		$data['division_id']="";
		$data['category']="";
		$data['pi_include_flag']="2";
		$data['undertaking'] ="";
		$data['rating_id']="";

		$data['category_group'] ="";
		$data['btype']="";
		$data['taxcategory']="";
		$this->load->model('category/category_model');
		$data['category_groups']=$this->category_model->get_records_category_master();
		$this->load->model('occupier/occupier_model');
		$data['occu_ratings']=$this->occupier_model->get_occu_ratings();
	

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list']=$this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] =$this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records']=$this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records']=$this->category_model->get_records();
		// $this->load->model('pmc_model/pmc_area_model');
		// $data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();

		// $this->load->model('division/pmc_division_model');
		// $data['division_records'] =$this->pmc_division_model->get_records();
		// $this->load->model('category/category_model');
		// $data['category_records']=$this->category_model->get_records();
		// $data['zone_list']=$this->category_model->get_zone_list();

		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records']=$this->Bag_purchase_model->get_occupier_details();

		$this->load->model('admin/finance_model');
		$data['temp'] =$this->finance_model->get_active_fin_year_descr();
		$data['from_date']=$data['temp']->from_date;
		$this->load->model('occupier/ledger_transaction_model');
		$data['ledger_transaction_records'] ="";
		$this->load->model('admin/finance_model');
		$data['temp'] =$this->finance_model->get_active_fin_year_descr();
		$data['from_date']=$data['temp']->from_date;

		$this->load->model('company/company_model');
       		 $data['logo_details']= $this->company_model->get_company_records();
		foreach($data['logo_details'] as $row)
		{
			$data['unique_code']=$row->state_code.$row->operator_code;
		}
		$data['main_content'] = 'reports/account/view_account_summary';
		$this->load->view('includes/template', $data);
	}

	function search_account_summary() // in use
	{
		$data['title'] = "Reprot-Account Summary";
		$data['from'] =$this->input->post('from');
		$data['to'] =$this->input->post('to');
		$data['occupier_id'] =$this->input->post('occupier_id');
		$data['ledger_type']=$this->input->post('ledger_type');
		$data['occu_ward']=$this->input->post('occu_ward');	
		$data['mpcb_zone']=$this->input->post('mpcb_zone');
		$data['zone']=$this->input->post('zone');
		$data['city']=$this->input->post('city');
		$data['occu_location_id']=$this->input->post('occu_location_id');
			$data['division_id']=$this->input->post('division');
			$data['category']=$this->input->post('category');
			$data['category_group'] =$this->input->post('category_group');
		$data['btype']=$this->input->post('billing_type');
	$data['taxcategory']=$this->input->post('taxcategory');
	$data['pi_include_flag']=$this->input->post('pi_include');
	$data['undertaking']=$this->input->post('undertaking');
	$data['rating_id']=$this->input->post('rating_id');

		$data['show'] ="";
        	$data['close'] =$this->input->post('close');
		$condition ='NO';
		// $this->load->model('pmc_model/pmc_area_model');
		// $data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
		// $this->load->model('division/pmc_division_model');
		// $data['division_records'] =$this->pmc_division_model->get_records();
		// $this->load->model('category/category_model');
		// $data['category_records']=$this->category_model->get_records();
		// $data['zone_list']=$this->category_model->get_zone_list();
		$this->load->model('category/category_model');
		$data['category_groups']=$this->category_model->get_records_category_master();
	
		$this->load->model('occupier/occupier_model');
		$data['occu_ratings']=$this->occupier_model->get_occu_ratings();
	
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list']=$this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] =$this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records']=$this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records']=$this->category_model->get_records();
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records']=$this->Bag_purchase_model->get_occupier_details();

		$this->load->model('occupier/temp_debit_credit_model');

		$this->load->model('company/company_model');
        	$data['logo_details']= $this->company_model->get_company_records();
		foreach($data['logo_details'] as $row)
		{
			$data['unique_code']=$row->state_code.$row->operator_code;
		}
		$this->load->model('occupier/temp_debit_credit_model');
		$data['account_summary_records'] =$this->temp_debit_credit_model->get_accounts_summary($condition);
		$data['main_content'] = 'reports/account/view_account_summary';
		$this->load->view('includes/template', $data);

	}


	function print_acc_summary() // in use
	{
		$data['from'] =$this->input->post('from');
		$data['to'] =$this->input->post('to');
		$data['occupier_id'] =$this->input->post('occupier_id');
		$data['ledger_type']=$this->input->post('ledger_type');
		$data['occu_ward']=$this->input->post('occu_ward');	
		$data['mpcb_zone']=$this->input->post('mpcb_zone');
		$data['zone']=$this->input->post('zone');
		$data['city']=$this->input->post('city');
		$data['occu_location_id']=$this->input->post('occu_location_id');
			$data['division_id']=$this->input->post('division');
			$data['category']=$this->input->post('category');
			$data['category_group'] =$this->input->post('category_group');
		$data['btype']=$this->input->post('billing_type');
	$data['taxcategory']=$this->input->post('taxcategory');
	$data['pi_include_flag']=$this->input->post('pi_include');
	$data['undertaking']=$this->input->post('undertaking');
	$data['rating_id']=$this->input->post('rating_id');

		$data['show'] ="";
        	$data['close'] =$this->input->post('close');
		$condition ='NO';
		// $this->load->model('pmc_model/pmc_area_model');
		// $data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
		// $this->load->model('division/pmc_division_model');
		// $data['division_records'] =$this->pmc_division_model->get_records();
		// $this->load->model('category/category_model');
		// $data['category_records']=$this->category_model->get_records();
		// $data['zone_list']=$this->category_model->get_zone_list();
		$this->load->model('category/category_model');
		$data['category_groups']=$this->category_model->get_records_category_master();
	
		$this->load->model('occupier/occupier_model');
		$data['occu_ratings']=$this->occupier_model->get_occu_ratings();
	
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list']=$this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] =$this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records']=$this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records']=$this->category_model->get_records();
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records']=$this->Bag_purchase_model->get_occupier_details();

		$this->load->model('occupier/temp_debit_credit_model');

		$this->load->model('company/company_model');
        	$data['logo_details']= $this->company_model->get_company_records();
		foreach($data['logo_details'] as $row)
		{
			$data['unique_code']=$row->state_code.$row->operator_code;
		}
		$this->load->model('occupier/temp_debit_credit_model');
		$data['account_summary_records'] =$this->temp_debit_credit_model->get_accounts_summary($condition);
		// $this->load->view('prints/print_acc_summary_blankAES', $data);
		$this->load->view('prints/print_acc_summary', $data);

	}
	function export_acc_summary() // in use
	{
		$data['from'] =$this->input->post('from');
		$data['to'] =$this->input->post('to');
		$data['occupier_id'] =$this->input->post('occupier_id');
		$data['ledger_type']=$this->input->post('ledger_type');
		$data['occu_ward']=$this->input->post('occu_ward');	
		$data['mpcb_zone']=$this->input->post('mpcb_zone');
		$data['zone']=$this->input->post('zone');
		$data['city']=$this->input->post('city');
		$data['occu_location_id']=$this->input->post('occu_location_id');
			$data['division_id']=$this->input->post('division');
			$data['category']=$this->input->post('category');
			$data['category_group'] =$this->input->post('category_group');
		$data['btype']=$this->input->post('billing_type');
	$data['taxcategory']=$this->input->post('taxcategory');
	$data['pi_include_flag']=$this->input->post('pi_include');
	$data['undertaking']=$this->input->post('undertaking');
	$data['rating_id']=$this->input->post('rating_id');

		$data['show'] ="";
        	$data['close'] =$this->input->post('close');
		$condition ='NO';
		// $this->load->model('pmc_model/pmc_area_model');
		// $data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
		// $this->load->model('division/pmc_division_model');
		// $data['division_records'] =$this->pmc_division_model->get_records();
		// $this->load->model('category/category_model');
		// $data['category_records']=$this->category_model->get_records();
		// $data['zone_list']=$this->category_model->get_zone_list();
		$this->load->model('category/category_model');
		$data['category_groups']=$this->category_model->get_records_category_master();
	
		$this->load->model('occupier/occupier_model');
		$data['occu_ratings']=$this->occupier_model->get_occu_ratings();
	
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list']=$this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] =$this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records']=$this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records']=$this->category_model->get_records();
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records']=$this->Bag_purchase_model->get_occupier_details();

		$this->load->model('occupier/temp_debit_credit_model');

		$this->load->model('company/company_model');
        	$data['logo_details']= $this->company_model->get_company_records();
		foreach($data['logo_details'] as $row)
		{
			$data['unique_code']=$row->state_code.$row->operator_code;
		}
		$this->load->model('occupier/temp_debit_credit_model');
		$data['account_summary_records'] =$this->temp_debit_credit_model->get_accounts_summary($condition);
		$this->load->view('excel_reports/export_acc_summary', $data);

	}
	function export_zero_receipt_acc_summary() // in use
	{
		$data['from'] =$this->input->post('from');
		$data['to'] =$this->input->post('to');
		$data['division_id']=$this->input->post('division_id');
		$data['category_id'] =$this->input->post('category_id');
		$data['city']=$this->input->post('city');
		$data['show'] ="";
        	$data['close'] =$this->input->post('close');
		$data['zone_id']=$this->input->post('zone_id');
		$data['bagsales']=$this->input->post('ledger_type');
		$condition ='NO';
		$data['pi_include_flag']=$this->input->post('pi_include');
        $data['undertaking']=$this->input->post('undertaking');
		$data['rating_id']=$this->input->post('rating_id');

		$data['category_group'] =$this->input->post('category_group');
		$data['btype']=$this->input->post('billing_type');
	$data['taxcategory']=$this->input->post('taxcategory');
	$this->load->model('category/category_model');
	$data['category_groups']=$this->category_model->get_records_category_master();
	$this->load->model('occupier/occupier_model');
	$data['occu_ratings']=$this->occupier_model->get_occu_ratings();

		$this->load->model('report_model/report_model');
		$data['print_company_name']=$this->report_model->get_company_details_print();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['division_records'] =$this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records']=$this->category_model->get_records();	
		$this->load->model('occupier/temp_debit_credit_model');
		$data['account_summary_records'] =$this->temp_debit_credit_model->get_accounts_summary($condition);
		$this->load->view('excel_reports/export_zero_receipt_acc_summary', $data);

	}
/////////////////////////Account Summary End///////////////////////////////////////


/////////////////////////////Account outstanding Start///////////////////////////////////

    function view_account_outstanding() // in use
    {
        $data['title'] = "Reprot-Account Summary";
        $this->load->model('admin/finance_model');
        $data['temp'] =$this->finance_model->get_active_fin_year_descr();
        $data['from']=$data['temp']->from_date;
        $data['to'] =date('Y-m-d');
        $data['close'] ="1";
        $data['occupier_id']="";
	$data['ledger_type']="1";
	$data['covid_receipt']="1";
	$data['credit']="";
	$data['occu_ward']="";
	$data['mpcb_zone']="";
	$data['zone']="";
	$data['city']="";
	$data['occu_location_id']="";
	$data['division_id']="";
	$data['category']="";
	$data['sms_template']="";
	$this->load->model('bags/Bag_purchase_model');
	$data['occu_records']=$this->Bag_purchase_model->get_occupier_details();
	$data['occupier_id']="";
	$data['undertaking'] ="";
	$data['rating_id']="";
	$data['btype']="";
	$data['category_group'] ="";
	$data['hide_row']="1";

	$this->load->model('pmc_model/pmc_ward_model');
	$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
	$this->load->model('pmc_model/pmc_location_model');
	$data['mpcb_zone_list']=$this->pmc_location_model->get_mpcb_zone_list();
	$data['zone_records'] =$this->pmc_location_model->get_zone_records();
	$this->load->model('pmc_model/pmc_area_model');
	$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
	$this->load->model('pmc_model/pmc_location_model');
	$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
	$this->load->model('division/pmc_division_model');
	$data['pmc_divison_records']=$this->pmc_division_model->get_records();
	$this->load->model('category/category_model');
	$data['category_records']=$this->category_model->get_records();
	$this->load->model('company/company_model');
	$data['sms_details']=$this->company_model->get_sms_records();
	$this->load->model('occupier/occupier_model');
	$data['occu_ratings']=$this->occupier_model->get_occu_ratings();
	$this->load->model('category/category_model');
	$data['category_groups']=$this->category_model->get_records_category_master();

        $this->load->model('admin/finance_model');
        $data['temp'] =$this->finance_model->get_active_fin_year_descr();
        $data['from_date']=$data['temp']->from_date;
        $this->load->model('occupier/ledger_transaction_model');
        $data['ledger_transaction_records'] ="";
        $this->load->model('admin/finance_model');
        $data['temp'] =$this->finance_model->get_active_fin_year_descr();
        $data['from_date']=$data['temp']->from_date;
        $data['main_content'] = 'reports/account/view_account_outstanding';
        $this->load->view('includes/template', $data);
    }

    function search_account_outstanding() // in use
    {
        $data['title'] = "Reprot-Account Summary";
        $data['from'] =$this->input->post('from');
        $data['to'] =$this->input->post('to');
	$data['occupier_id']=$this->input->post('occupier_id');
        $data['close'] =$this->input->post('close');
        $condition =$data['close'];
		$data['category_group'] =$this->input->post('category_group');
		$data['hide_row']=$this->input->post('hide_row');

	$data['ledger_type']=$this->input->post('ledger_type');
	$data['covid_receipt']=$this->input->post('covid_receipt');
	$data['credit']= $this->input->post('credit_bal');
	$data['occu_ward']=$this->input->post('occu_ward');	
	$data['mpcb_zone']=$this->input->post('mpcb_zone');
	$data['zone']=$this->input->post('zone');
	$data['city']=$this->input->post('city');
	$data['sms_template']=$this->input->post('sms_template');
	$data['occu_location_id']=$this->input->post('occu_location_id');
        $data['division_id']=$this->input->post('division');
        $data['category']=$this->input->post('category');
		$this->load->model('company/company_model');
        $data['sms_details']=$this->company_model->get_sms_records();
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records']=$this->Bag_purchase_model->get_occupier_details();
		$data['occupier_id']=$this->input->post('occupier_id');
			$data['undertaking']=$this->input->post('undertaking');
			$data['rating_id']=$this->input->post('rating_id');
			$this->load->model('occupier/occupier_model');
			$data['occu_ratings']=$this->occupier_model->get_occu_ratings();
			$this->load->model('category/category_model');
	$data['category_groups']=$this->category_model->get_records_category_master();
	$data['taxcategory']=$this->input->post('taxcategory');
	$this->load->model('bags/Bag_purchase_model');
	$data['occu_records']=$this->Bag_purchase_model->get_occupier_details();
	$data['occupier_id']=$this->input->post('occupier_id');
        $data['undertaking']=$this->input->post('undertaking');
		$data['rating_id']=$this->input->post('rating_id');
		$data['btype']=$this->input->post('billing_type');

		$this->load->model('invoices/Invoices_model');
		$data['sms_msg']=$this->Invoices_model->get_invoice_template(1);

	$this->load->model('pmc_model/pmc_ward_model');
	$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
	$this->load->model('pmc_model/pmc_location_model');
	$data['mpcb_zone_list']=$this->pmc_location_model->get_mpcb_zone_list();
	$data['zone_records'] =$this->pmc_location_model->get_zone_records();
	$this->load->model('pmc_model/pmc_area_model');
	$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
	$this->load->model('pmc_model/pmc_location_model');
	$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
	$this->load->model('division/pmc_division_model');
	$data['pmc_divison_records']=$this->pmc_division_model->get_records();
	$this->load->model('category/category_model');
	$data['category_records']=$this->category_model->get_records();
        $this->load->model('occupier/temp_debit_credit_model');
        $data['account_summary_records'] =$this->temp_debit_credit_model->account_outstanding($condition);
        $data['main_content'] = 'reports/account/view_account_outstanding';
        $this->load->view('includes/template', $data);
    }
    function print_account_outstanding() // in use
    {
        $data['title'] = "Reprot-Account Summary";
        $data['from'] =$this->input->post('from');
        $data['to'] =$this->input->post('to');
        // $data['division_id']=$this->input->post('division_id');
        // $data['category_id'] =$this->input->post('category_id');
        $data['division_id']=$this->input->post('division');
        $data['category']=$this->input->post('category');
		$data['zone']=$this->input->post('zone');
		$data['sms_template']=$this->input->post('sms_template');
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records']=$this->Bag_purchase_model->get_occupier_details();
		$data['occupier_id']=$this->input->post('occupier_id');
			$data['undertaking']=$this->input->post('undertaking');
			$data['rating_id']=$this->input->post('rating_id');
			$this->load->model('occupier/occupier_model');
			$data['occu_ratings']=$this->occupier_model->get_occu_ratings();
			$this->load->model('category/category_model');
			$data['category_groups']=$this->category_model->get_records_category_master();
			$data['taxcategory']=$this->input->post('taxcategory');
	$this->load->model('bags/Bag_purchase_model');
	$data['occu_records']=$this->Bag_purchase_model->get_occupier_details();
	$data['occupier_id']=$this->input->post('occupier_id');
        $data['undertaking']=$this->input->post('undertaking');
		$data['rating_id']=$this->input->post('rating_id');
		$data['btype']=$this->input->post('billing_type');

		$data['occu_ward']=$this->input->post('occu_ward');	
		$data['mpcb_zone']=$this->input->post('mpcb_zone');
		$data['occu_location_id']=$this->input->post('occu_location_id');
		$data['ledger_type']=$this->input->post('ledger_type');
	$data['covid_receipt']=$this->input->post('covid_receipt');
	$data['hide_row']=$this->input->post('hide_row');

        $data['city']=$this->input->post('city');
        $data['close'] =$this->input->post('close');
	// $data['zone_id'] =$this->input->post('zone_id');
        $condition =$data['close'];
	$data['credit']= $this->input->post('credit_bal');
		$this->load->model('report_model/report_model');
		$data['print_company_name']=$this->report_model->get_company_details_print();
		$this->load->model('pmc_model/pmc_area_model');
        $data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
        $this->load->model('division/pmc_division_model');
        $data['division_records'] =$this->pmc_division_model->get_records();
        $this->load->model('category/category_model');
        $data['category_records']=$this->category_model->get_records();

        $this->load->model('occupier/temp_debit_credit_model');
        $data['account_summary_records'] =$this->temp_debit_credit_model->account_outstanding($condition);
        $this->load->view('prints/print_account_outstanding', $data);

    }

    function export_account_outstanding() // in use
    {
        $data['from'] =$this->input->post('from');
        $data['to'] =$this->input->post('to');
        $data['direct'] =$this->input->post('direct');
        // $data['division_id']=$this->input->post('division_id');
        // $data['category_id'] =$this->input->post('category_id');
		$data['division_id']=$this->input->post('division');
        $data['category']=$this->input->post('category');
		$data['zone']=$this->input->post('zone');
		$data['occu_ward']=$this->input->post('occu_ward');	
		$data['mpcb_zone']=$this->input->post('mpcb_zone');
		$data['occu_location_id']=$this->input->post('occu_location_id');
		$data['ledger_type']=$this->input->post('ledger_type');
	$data['covid_receipt']=$this->input->post('covid_receipt');
	$data['sms_template']=$this->input->post('sms_template');
	$this->load->model('bags/Bag_purchase_model');
	$data['occu_records']=$this->Bag_purchase_model->get_occupier_details();
	$data['occupier_id']=$this->input->post('occupier_id');
		$data['undertaking']=$this->input->post('undertaking');
		$data['rating_id']=$this->input->post('rating_id');
		$this->load->model('occupier/occupier_model');
		$data['occu_ratings']=$this->occupier_model->get_occu_ratings();
		$this->load->model('category/category_model');
		$data['category_groups']=$this->category_model->get_records_category_master();
		$data['taxcategory']=$this->input->post('taxcategory');
	$this->load->model('bags/Bag_purchase_model');
	$data['occu_records']=$this->Bag_purchase_model->get_occupier_details();
	$data['occupier_id']=$this->input->post('occupier_id');
        $data['undertaking']=$this->input->post('undertaking');
		$data['rating_id']=$this->input->post('rating_id');
		$data['btype']=$this->input->post('billing_type');
		$data['hide_row']=$this->input->post('hide_row');

        $data['city']=$this->input->post('city');
        $data['show'] ="";
        $data['close'] =$this->input->post('close');
	$data['credit']= $this->input->post('credit_bal');
		// $data['zone_id'] =$this->input->post('zone_id');
        $condition =$data['close'];
		$this->load->model('report_model/report_model');
		$data['print_company_name']=$this->report_model->get_company_details_print();
		$this->load->model('pmc_model/pmc_area_model');
        $data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
        $this->load->model('division/pmc_division_model');
        $data['division_records'] =$this->pmc_division_model->get_records();
        $this->load->model('category/category_model');
        $data['category_records']=$this->category_model->get_records();

        $this->load->model('occupier/temp_debit_credit_model');
        $data['account_summary_records'] =$this->temp_debit_credit_model->account_outstanding($condition);
        $this->load->view('excel_reports/export_account_outstanding', $data);

    }

/////////////////////////Account outstanding End///////////////////////////////////////


/////////////////////////Account Details Start /////////////////////////

	function view_account_details() // in use
	{
		$data['title'] = "Report-Account Details";
		$data['from'] ="";
		$this->load->model('admin/finance_model');
		$data['temp'] =$this->finance_model->get_active_fin_year_descr();
		$data['from']=$data['temp']->from_date;
		$data['to'] =date('Y-m-d');
		$data['show'] ="";
		$data['direct'] ="";
		$data['division_id']=$this->input->post('division_id');
		$data['category_id'] =$this->input->post('category_id');
		$data['occupier_id']=$this->input->post('occupier_id');
		$data['occupier_display_name'] ="";
		if($this->input->post('occupier_id') != '')
		{
			$this->load->model('occupier/occupier_model');
			$temp['occupier_display_name'] =$this->occupier_model->get_occupier_diplay_name($data['occupier_id']);
			$data['occupier_display_name'] = $temp['occupier_display_name']->cust_code .' '.$temp['occupier_display_name']->occu_name;
		}
		$this->load->model('division/pmc_division_model');
		$data['division_records'] =$this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records']=$this->category_model->get_records();
		$data['main_content'] = 'reports/account/view_account_details';
		$this->load->view('includes/template', $data);

	}

	function get_account_details()
	{
		$data['title'] = "Report-Account Details";
		$data['from'] =$this->input->post('from');
		$data['to'] =$this->input->post('to');
		$data['show'] ="";
		$data['direct'] =$this->input->post('direct');
		$data['division_id']=$this->input->post('division_id');
		$data['category_id'] =$this->input->post('category_id');
		$data['occupier_id']=$this->input->post('occupier_id');
		$data['occupier_display_name'] ="";
		if($this->input->post('occupier_id') != '')
		{
			$this->load->model('occupier/occupier_model');
			$temp['occupier_display_name'] =$this->occupier_model->get_occupier_diplay_name($data['occupier_id']);
			$data['occupier_display_name'] = $temp['occupier_display_name']->cust_code .' '.$temp['occupier_display_name']->occu_name;
		}
		$this->load->model('division/pmc_division_model');
		$data['division_records'] =$this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records']=$this->category_model->get_records();
		$this->load->model('admin/finance_model');
		$data['temp'] =$this->finance_model->get_active_fin_year_descr();
		$data['from_date']=$data['temp']->from_date;
		$this->load->model('occupier/temp_debit_credit_model');
		$data['account_summary_records'] =$this->temp_debit_credit_model->account_details();
		$data['main_content'] = 'reports/account/view_account_details';
		$this->load->view('includes/template', $data);

	}
	function occupier_certificate()
	{
		$data['from'] =date('Y-m-d');
		$data['to'] =date('Y-m-d');
		$this->load->model('occupier/Occupier_model');
		$data['occupier_records']=$this->Occupier_model->get_all_occupier_list();
		$data['occupier_id']='';
		$data['occupier_details']="";
		$data['main_content'] = 'occupier/generate_occupier_certificate';
		$this->load->view('includes/template', $data);
	}
     function occupier_certificate_renewal()  //inuse
     {
        $data['title'] = "Reprot-Account Summary";
        $this->load->model('admin/finance_model');
        $data['temp'] =$this->finance_model->get_active_fin_year_descr();
        $data['from']=$data['temp']->from_date;
        $data['to'] =date('Y-m-d');
        $data['division_id']="";
        $data['category_id'] ="";
        $data['close'] ="";
        $data['city']="";
        $data['occupier_id']="";
	$data['zone_id']="";

        $this->load->model('pmc_model/pmc_area_model');
        $data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();

        $this->load->model('division/pmc_division_model');
        $data['division_records'] =$this->pmc_division_model->get_records();
        $this->load->model('category/category_model');
        $data['category_records']=$this->category_model->get_records();
	$data['zone_list']=$this->category_model->get_zone_list();

        $this->load->model('admin/finance_model');
        $data['temp'] =$this->finance_model->get_active_fin_year_descr();
        $data['from_date']=$data['temp']->from_date;
        $this->load->model('occupier/ledger_transaction_model');
        $data['ledger_transaction_records'] ="";
        $this->load->model('admin/finance_model');
        $data['temp'] =$this->finance_model->get_active_fin_year_descr();
        $data['from_date']=$data['temp']->from_date;
        $data['main_content'] = 'occupier/certificate_renewal';
        $this->load->view('includes/template', $data);
    }

    function get_certificate_renewal_list() // in use
    {
        $data['title'] = "Reprot-Account Summary";
        $data['from'] =$this->input->post('from');
        $data['to'] =$this->input->post('to');
	if($data['to']=='')
	 $data['to'] = date('Y-m-d');
        // $data['division_id']=$this->input->post('division_id');
        // $data['category_id'] =$this->input->post('category_id');
	$data['occupier_id']=$this->input->post('occupier_id');
	// $data['zone_id']=$this->input->post('zone_id');
	$data['undertaking'] = $this->input->post('undertaking');

	$data['occu_ward']=$this->input->post('occu_ward');	
	$data['mpcb_zone']=$this->input->post('mpcb_zone');
	$data['zone']=$this->input->post('zone');
	$data['city']=$this->input->post('city');
	$data['occu_location_id']=$this->input->post('occu_location_id');
        $data['division_id']=$this->input->post('division');
        $data['category']=$this->input->post('category');
		$data['category_group'] =$this->input->post('category_group');
		$data['btype']=$this->input->post('billing_type');
		$this->load->model('category/category_model');
		$data['category_groups']=$this->category_model->get_records_category_master();

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list']=$this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] =$this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records']=$this->pmc_division_model->get_records();


        $this->load->model('pmc_model/pmc_area_model');
        $data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
        // $this->load->model('division/pmc_division_model');
        // $data['division_records'] =$this->pmc_division_model->get_records();
        $this->load->model('category/category_model');
        $data['category_records']=$this->category_model->get_records();
	$data['zone_list']=$this->category_model->get_zone_list();
        $this->load->model('occupier/occupier_model');
        $data['records'] =$this->occupier_model->get_certificate_renewal_list();
        $data['main_content'] = 'occupier/certificate_renewal';
        $this->load->view('includes/template', $data);
    }
	function export_cerificate_renewal() // in use
    {
        $data['title'] = "Export Cerificate Renewal";
        $data['from'] =$this->input->post('from');
        $data['to'] =$this->input->post('to');
	if($data['to']=='')
	 $data['to'] = date('Y-m-d');
        // $data['division_id']=$this->input->post('division_id');
        // $data['category_id'] =$this->input->post('category_id');
	$data['occupier_id']=$this->input->post('occupier_id');
	// $data['zone_id']=$this->input->post('zone_id');
	$data['undertaking'] = $this->input->post('undertaking');

	$data['occu_ward']=$this->input->post('occu_ward');	
	$data['mpcb_zone']=$this->input->post('mpcb_zone');
	$data['zone']=$this->input->post('zone');
	$data['city']=$this->input->post('city');
	$data['occu_location_id']=$this->input->post('occu_location_id');
        $data['division_id']=$this->input->post('division');
        $data['category']=$this->input->post('category');
		$data['category_group'] =$this->input->post('category_group');
		$data['btype']=$this->input->post('billing_type');
		$this->load->model('category/category_model');
		$data['category_groups']=$this->category_model->get_records_category_master();

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list']=$this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] =$this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records']=$this->pmc_division_model->get_records();


        $this->load->model('pmc_model/pmc_area_model');
        $data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
        // $this->load->model('division/pmc_division_model');
        // $data['division_records'] =$this->pmc_division_model->get_records();
        $this->load->model('category/category_model');
        $data['category_records']=$this->category_model->get_records();
	$data['zone_list']=$this->category_model->get_zone_list();
        $this->load->model('occupier/occupier_model');
        $data['records'] =$this->occupier_model->get_certificate_renewal_list();
		$this->load->view('excel_reports/export_cerificate_renewal', $data);

    }

    function generate_occupier_certificate()
    {
	$cnt=0;
	$this->load->helpers('user');
	$from_date=get_fin_year_from_date();
	$to_date=get_fin_year_to_date();
	$data['rec'] = $this->input->post('cust_codes');
	for ($i = 0; $i < count($_POST['cust_codes']); $i++)
        {
		$ledger_id=$_POST['cust_codes'][$i];
		if($ledger_id!='')
		{
			$this->load->model('accounts/debit_note');
			$occupier_id=$this->debit_note->get_customer_id_using_accountid($ledger_id);
		        $this->load->model('occupier/occupier_model');
		        $res=$this->occupier_model->generate_auto_certificate($from_date,$to_date,$occupier_id);
			if($res!=0)
				$cnt++;
		}
	}
	if($cnt>0)
	$this->session->set_flashdata('success','Record Successfully Saved...'.' '.$cnt.' '.'Certificates generated');
	else
	$this->session->set_flashdata('error','Certificates not generated');
	redirect('Occupier/occupier_certificate_renewal');
    }
///////////////////////////////////Account Details End////////////////////////////////

    function view_new_account_listing() // New Page after outstanding listing
    {
        $data['title'] = "Reprot";
        $this->load->model('admin/finance_model');
        $data['temp'] =$this->finance_model->get_active_fin_year_descr();
        $data['from']=$data['temp']->from_date;
        $data['to'] =date('Y-m-d');
        $data['show'] ="";
        $data['direct'] ="";
        $data['division_id']="";
        $data['category_id'] ="";
        $data['close'] ="";
        $data['city']="";
        $data['occupier_id']="";

        $this->load->model('pmc_model/pmc_area_model');
        $data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
        $this->load->model('division/pmc_division_model');
        $data['division_records'] =$this->pmc_division_model->get_records();
        $this->load->model('category/category_model');
        $data['category_records']=$this->category_model->get_records();
        $this->load->model('admin/finance_model');
        $data['temp'] =$this->finance_model->get_active_fin_year_descr();
        $data['from_date']=$data['temp']->from_date;
        $this->load->model('occupier/ledger_transaction_model');
        $data['ledger_transaction_records'] ="";
        $this->load->model('admin/finance_model');
        $data['temp'] =$this->finance_model->get_active_fin_year_descr();
        $data['from_date']=$data['temp']->from_date;
        $data['main_content'] = 'reports/account/view_new_account_listing';
        $this->load->view('includes/template', $data);
    }

     function get_new_account_listing() // in use
    {
        $data['title'] = "Reprot-Account Summary";
        $data['from'] =$this->input->post('from');
        $data['to'] =$this->input->post('to');
        $data['direct'] =$this->input->post('direct');
        $data['division_id']=$this->input->post('division_id');
        $data['category_id'] =$this->input->post('category_id');
        $data['city']=$this->input->post('city');
        $data['show'] ="";
        $data['close'] =$this->input->post('close');
        $data['occupier_id']=$this->input->post('occupier_id');
        $condition ='NO';
        $this->load->model('pmc_model/pmc_area_model');
        $data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
        $this->load->model('division/pmc_division_model');
        $data['division_records'] =$this->pmc_division_model->get_records();
        $this->load->model('category/category_model');
        $data['category_records']=$this->category_model->get_records();
        $this->load->model('occupier/temp_debit_credit_model');
        $data['account_summary_records'] =$this->temp_debit_credit_model->account_outstanding($condition);
        $data['main_content'] = 'reports/account/view_new_account_listing';
        $this->load->view('includes/template', $data);

    }

    function print_new_account_listing() // in use
    {
        $data['title'] = "Reprot-Account Summary";
        $data['from'] =$this->input->post('from');
        $data['to'] =$this->input->post('to');
        $data['direct'] =$this->input->post('direct');
        $data['division_id']=$this->input->post('division_id');
        $data['category_id'] =$this->input->post('category_id');
        $data['city']=$this->input->post('city');
        $data['show'] ="";
        $data['close'] =$this->input->post('close');
        $data['occupier_id']=$this->input->post('occupier_id');
        $condition ='NO';
        $this->load->model('pmc_model/pmc_area_model');
        $data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
        $this->load->model('division/pmc_division_model');
        $data['division_records'] =$this->pmc_division_model->get_records();
        $this->load->model('category/category_model');
        $data['category_records']=$this->category_model->get_records();
        $this->load->model('occupier/temp_debit_credit_model');
        $data['account_summary_records'] =$this->temp_debit_credit_model->account_outstanding($condition);
        $this->load->view('prints/print_new_account_listing', $data);

    }

     function export_new_account_listing() // in use
    {
        $data['title'] = "Reprot-Account Summary";
        $data['from'] =$this->input->post('from');
        $data['to'] =$this->input->post('to');
        $data['direct'] =$this->input->post('direct');
        $data['division_id']=$this->input->post('division_id');
        $data['category_id'] =$this->input->post('category_id');
        $data['city']=$this->input->post('city');
        $data['show'] ="";
        $data['close'] =$this->input->post('close');
        $data['occupier_id']=$this->input->post('occupier_id');
        $condition ='NO';
        $this->load->model('pmc_model/pmc_area_model');
        $data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
        $this->load->model('division/pmc_division_model');
        $data['division_records'] =$this->pmc_division_model->get_records();
        $this->load->model('category/category_model');
        $data['category_records']=$this->category_model->get_records();
        $this->load->model('occupier/temp_debit_credit_model');
        $data['account_summary_records'] =$this->temp_debit_credit_model->account_outstanding($condition);
        $this->load->view('excel_reports/export_new_account_listing', $data);
    }

    function view_occupier_vehicle_freq(){
       $data['title'] = "Occupier Frequency";

       $this->load->model('bags/Bags_master_model');
       $data['occu_records']=$this->Bags_master_model->get_occupier_details();

       $data['main_content'] = 'occupier/view_occupier_vehicle_freq';
       $this->load->view('includes/template', $data);
    }


    function update_vehicle_freq()
    {
        $this->load->model('occupier/occupier_model');
        $id = $this->occupier_model->update_vehicle_freq();

         if($id==1)
         {
            $this->session->set_flashdata('success', 'Record Successfully Updated');
            redirect('occupier/view_occupier_vehicle_freq');
         }
         else
         {
            $this->session->set_flashdata('error','Record Already Exist');
             redirect('occupier/view_occupier_vehicle_freq');
         }
    }

    function view_special_barcode()
    {
        $data['occupier_id']=$this->input->post('occupier_id');
        $this->load->model('occupier/Occupier_model');
        $data['occu_details']= $this->Occupier_model->get_records_by_code($data['occupier_id']);

        foreach($data['occu_details'] as $row)
        {
            $data['occu_name']=$row->occu_name;
            $data['cust_no']=$row->cust_no;
            $data['cust_code']=$row->cust_code;
        }


        $this->load->model('company/company_model');
        $data['company_details']= $this->company_model->get_company_records();
        foreach($data['company_details'] as $row)
        {
            $data['unique_code']=$row->state_code.$row->operator_code;
        }
       $data['main_content'] = 'occupier/view_occupier_special_barcode';
       $this->load->view('includes/template', $data);
    }
    function print_zero_barcode()
    {
    	//$this->load->model('occupier/Occupier_model');
        //$data['occu_records']=$this->Occupier_model->get_occupier_list();
        
        $data['occu_name']=$this->input->post('occu_name');
        $data['barcode']=$this->input->post('barocde');
        $this->load->view('barcode/print/print_zero_barcode', $data);
    }

	function get_child_occpier_details() {
		$data['occupier_id']=$this->input->post('occupier_id');
		$this->load->model('occupier/Occupier_model');
        $data['child_details']= $this->Occupier_model->get_child_data($data['occupier_id']);
		$data['main_content'] = 'occupier/view_occupier_child_details';
       	$this->load->view('includes/template', $data);
	}

//Occupier Registration in marathi

function occupier_registration_marathi()
	{
		$data['title'] = "BMW Registration";
		$this->load->model('occupier/Occupier_model');
		$data['occupier_records']=$this->Occupier_model->get_all_occupier_list();
		$data['occupier_id']='';
		$data['main_content'] = 'occupier/occupier_registration_in_marathi';
		$this->load->view('includes/template', $data);
	}

	function view_occu_registration_marathi()
	{
		//$occupier_id=$this->uri->segment('3');
		$data['occupier_id'] = $this->input->post('occupier_id');
        //echo $occupier_id;
        $this->load->model('pmc_model/pmc_area_model');
		$data['area_records'] =$this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('occupier/Occupier_model');
		$data['occupier_records']=$this->Occupier_model->get_all_occupier_list();

		$this->load->model('occupier/occupier_model');
		$data['records']= $this->occupier_model->get_registered_occupier_record($data['occupier_id']);

	   	$data['main_content'] = 'occupier/occupier_registration_in_marathi';
		$this->load->view('includes/template', $data);
	}

	function edit_registered_occu_data()
	{
		$data['title'] = "BMW Registration (Edit)";
		$id=$this->input->post('id');
		$this->load->model('occupier/occupier_model');
		$res = $this->occupier_model->update_registered_occupier();
		if($res==1)
        	{
		 	    $this->session->set_flashdata('success', 'Record Successfully Updated');
			    redirect('occupier/occupier_registration_marathi');
			}
        	else {
		 		$this->session->set_flashdata('error', 'Record Not Saved');
        	 	redirect('occupier/occupier_registration_marathi');
         	}

	}
/*function send_registration_date_message()  // for testing
{

		$this->load->model('occupier/occupier_model');
		$res = $this->occupier_model->send_registration_date_message(957);
}*/


  function view_occupier_password()
  {
    $data['title'] = "Occupier Password";
		$data['city_id'] ="";
		$data['division_id']="";

		$this->load->model('division/pmc_division_model');
		$data['division_records'] =$this->pmc_division_model->get_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();

    $this->load->model('occupier/occupier_model');
    $data['records'] ="";

		$data['main_content'] = 'occupier/view_occupier_password';
    $this->load->view('includes/template', $data);
  }

	function get_occupier_password()
  {
    $data['title'] = "Occupier Password";
		$data['city_id'] = $this->input->post('city_id');
		$data['division_id']= $this->input->post('division_id');

		$this->load->model('division/pmc_division_model');
		$data['division_records'] =$this->pmc_division_model->get_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();

    $this->load->model('occupier/occupier_model');
    $data['records'] = $this->occupier_model->get_occu_password_records();

		$data['main_content'] = 'occupier/view_occupier_password';
    $this->load->view('includes/template', $data);
  }

	function print_occupier_password()
  {
    $data['title'] = "Occupier Password";
		$data['city_id'] = $this->input->post('city_id');
		$data['division_id']= $this->input->post('division_id');

		$this->load->model('report_model/report_model');
		$data['print_company_name']=$this->report_model->get_company_details_print();

		$this->load->model('division/pmc_division_model');
		$data['division_records'] =$this->pmc_division_model->get_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();

    $this->load->model('occupier/occupier_model');
    $data['records'] = $this->occupier_model->get_occu_password_records();

		$this->load->view('prints/print_occupier_password', $data);
  }

  function excel_occupier_password()
  {
    	$data['title'] = "Occupier Password";
	$data['city_id'] = $this->input->post('city_id');
	$data['division_id']= $this->input->post('division_id');

	$this->load->model('report_model/report_model');
	$data['print_company_name']=$this->report_model->get_company_details_print();

	$this->load->model('division/pmc_division_model');
	$data['division_records'] =$this->pmc_division_model->get_records();

	$this->load->model('pmc_model/pmc_area_model');
	$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();

    $this->load->model('occupier/occupier_model');
    $data['records'] = $this->occupier_model->get_occu_password_records();

		$this->load->view('excel_reports/excel_occupier_password', $data);
  }

	function block_occupier()
	{
		$id = $this->input->post('post_id');
		$this->load->model('occupier/occupier_model');
		$res=$this->occupier_model->block_occupier_data($id);
		echo $res;
	}

	function unblock_occupier()
	{
			$id = $this->input->post('post_id');
			$this->load->model('occupier/occupier_model');
			$res=$this->occupier_model->unblock_occupier_data($id);
			echo $res;
	}
	
	function generate_hcfkey()
	{
		$this->load->model('occupier/occupier_model');
		$res=$this->occupier_model->generate_hcfkey();
		echo $res;
	}
	
	function edit_occupier_certificate() 
	{
		$data['title'] = "Occupier Certificate";

		$data['certificate_id']=$this->uri->segment('3');
		$id=$this->input->post('certificate_id');
		
		$this->load->model('occupier/occupier_model');
		$data['occupier_details']=$this->occupier_model->get_occupier_certificate_records($id);

		$data['main_content'] = 'occupier/edit_occupier_certificate';
		$this->load->view('includes/template', $data);

	}

    function update_occupier_certificate()
	{		$id=$this->input->post('certificate_id');

        $data['log_id'] ='';
		$this->load->model('occupier/occupier_model');
		$data=$this->occupier_model->update_occupier_certificate($id);

		$this->session->set_flashdata('success','Record Successfully Saved');
		redirect('Reports/occupier_certificate');
	}
/////////////////////////////////Add PO Details/////////////////////////////////
function po_details()
{
	$data['log_id'] ='';
	$data['title'] = "PO Details";

	$data['occupier_id']=$this->input->post('occupier_id');
	$this->load->model('bags/Bag_purchase_model');
	$data['occu_records']=$this->Bag_purchase_model->get_occupier_details();
	$this->load->model('occupier/occupier_model');
	$data['po_details_records'] =$this->occupier_model->get_occupier_wise_po_details();
	// print_r($data['po_details_records']);

	
	$data['main_content'] = 'occupier/add_po_details';
	$this->load->view('includes/template', $data);
}
function add_po_details()
{
	$data['log_id'] ='';	
	$this->load->model('occupier/occupier_model');
	$insert_id = $this->occupier_model->add_po_details_record();
	
	$this->session->set_flashdata('success','Record Successfully Saved');
	redirect('occupier/po_details');
}
function edit_po_details()
{
	$data['occupier_id']=$this->input->post('occupier_id');
	$this->load->model('bags/Bag_purchase_model');
	$data['occu_records']=$this->Bag_purchase_model->get_occupier_details();

	$this->load->model('occupier/occupier_model');
		$data['po_details_records_id'] = $this->occupier_model->get_po_details_by_id();
		$data['main_content'] = 'occupier/edit_po_details';
		$this->load->view('includes/template', $data);
	
}
function update_po_details() {
	$this->load->model('occupier/occupier_model');
	$insert_id = $this->occupier_model->update_po_details();
	if($insert_id) {
		$this->session->set_flashdata('success', 'Data updated successfully');
		redirect('occupier/po_details');
	}
}

function delete_po_details()
{
	$id = $this->input->post('sr_no');
	$this->load->model('occupier/occupier_model');
	$res=$this->occupier_model->delete_po_details_record($id);
	echo $res;
}

/***********************************************************************************/
}

?>
