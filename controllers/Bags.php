<?php

 	$page_name=basename($_SERVER['PHP_SELF']);
	error_reporting(0);
 	date_default_timezone_set('Asia/Kolkata');

	class Bags extends CI_Controller {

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
				//$this->load->view('login/login_form');
			}
		}

/////////////////////////////////////////////Add Bag Size Start//////////////////////////////////////////

	function add_bag_size()
    {
         $data['title'] = "Bag Size Description";
         $this->load->model('category/category_model');
         //$data['color_records']=$this->category_model->get_bag_applicable_color();
	 $data['color_records']=$this->category_model->get_bag_colour();
         $data['rec']='';
         $this->load->model('bags/bags_master_model');

         $data['bag_size_records']=$this->bags_master_model->get_bag_size_records();
         $data['main_content'] = 'bags/add_bag_size';
         $this->load->view('includes/template', $data);
    }

    function add_bag_size_data()
    {
        $this->load->model('bags/bags_master_model');
        $flag=$this->bags_master_model->add_size_record();
        if($flag==0)
        {
                $this->session->set_flashdata('success','Record Successfully Saved');
                redirect('bags/view_bag_size_details_list');
        }
        else
        {
            $this->session->set_flashdata('success','Bag size already exist');
            redirect('bags/add_bag_size');
        }
    }

	function view_bag_size_details_list()
	{
		$this->load->model('bags/bags_master_model');
        	 $data['bag_size_records']=$this->bags_master_model->get_bag_size_records();
	  	 $data['main_content'] = 'bags/bag_size_list';
         	$this->load->view('includes/template', $data);
	}

       function edit_bag_size_details()
     {
         $data['title'] = "Bag Size Description";
         $id=$this->input->post('id');
         $this->load->model('category/category_model');
         $data['color_records']=$this->category_model->get_bag_colour();
         $data['rec']=$id;

         $this->load->model('bags/bags_master_model');
         $data['bag_size_records']=$this->bags_master_model->get_bag_size_records();

         $data['records']=$this->bags_master_model->get_bag_size_records_by_id($id);

         $data['main_content'] = 'bags/edit_bag_size';
         $this->load->view('includes/template', $data);
    }

    function edit_bag_size()
    {
         $id=$this->input->post('id');

         $this->load->model('bags/bags_master_model');
         $flag=$this->bags_master_model->update_bag_size_records();

         if($flag==1)
         {
                $this->session->set_flashdata('success','Record Successfully Updated');
                redirect('bags/view_bag_size_details_list');
         }
        else
        {
            $this->session->set_flashdata('success','Bag size already exist');
            redirect('bags/add_bag_size');
        }
    }

////////////////////////////////////////Add Bag Size End ///////////////////////////////////////////////


		/* Bed Change Start*/

		function add_beds_count() {
		$data['title'] = "Beds Change";
		$this->load->model('occupier/Occupier_model');

		//$data['occupier_records']=$this->Occupier_model->get_records_nursing_home_sort_by_order();
		$data['occupier_records']=$this->Occupier_model->get_all_occupier_list();
		$data['main_content'] = 'occupier/add_beds_count';
		$this->load->view('includes/template', $data);
		}

	function edit_beds_details()
	{

		$data['title'] = "Beds Change(Edit)";
		//$occupier_id=$this->input->post('change_bed');
       		//$data['log_id']=$occupier_id;
		$occupier_id=$this->uri->segment('3');

		$this->load->model('occupier/Occupier_model');
		$data['occupier_records']=$this->Occupier_model->get_records_nursing_home_sort_by_order();


		$this->load->model('occupier/Occupier_beds_model');
		$data['beds_records']=$this->Occupier_beds_model->get_records_order_by_date();
    		$data['occupier_id']=$occupier_id;
		$data['occupier_display_name'] ="";

		$this->load->model('occupier/Occupier_model');
		$data['rec'] =$this->Occupier_model->get_occupier_diplay_name();

	    	$data['cust_code']=$cust_code;
		$data['main_content'] = 'occupier/edit_beds_count';
		$this->load->view('includes/template', $data);

  	}

 	function get_security_deposit()  {

        $occupier_id=$this->input->post('occupier_id');
        $this->load->model('occupier/Occupier_model');
        $data=$this->Occupier_model->get_occupier_records_beds_change($occupier_id);
        $this->output->set_output(json_encode($data));

		}

		function edit_beds_details_data()
		{
			$data['display_name'] = $this->input->post('sel_date');
			$occupier_id = $this->input->post('id');
			$this->load->model('occupier/occupier_beds_model');
			$data['beds_records']=$this->occupier_beds_model->add_record();
	        	$data['beds']='';
			$this->load->model('occupier/occupier_model');
			$data['occupier_records']=$this->occupier_model->get_records_nursing_home_sort_by_order();
			$this->load->model('occupier/occupier_beds_model');
			$data['beds_records']=$this->occupier_beds_model->get_records_by_id($occupier_id);
			$data['occupier_display_name'] ="";
            		$this->load->model('occupier/occupier_model');
			$temp['rec'] =$this->occupier_model->get_occupier_diplay_name($occupier_id);

			$data['main_content'] = 'occupier/edit_beds_count';
			$this->load->view('includes/template', $data);
		}
	/*	function check_bag_barocde_applicable() {
	        $this->load->model('bags/Bags_master_model');
	        $barcode_applicable=$this->Bags_master_model->check_bag_barocde_applicable();
	        echo $barcode_applicable;
		}
	*/

		/* Bed Change End*/


		/* Bag Invoice Start */
		function view_bag_invoice_list() {

			if($this->input->post('from'))
			{
			$data['from']=$this->input->post('from');
			$data['to']=$this->input->post('to');

			}
			else {
			$data['from']=date('Y-01-01');
			$data['to']=date('Y-m-d');
			}
			$data['driv_id'] =1;
			$this->load->model('bags/Bag_purchase_model');
			$data['occu_records']=$this->Bag_purchase_model->get_occupier_details();
			$data['occupier_id']=$this->input->post('occupier_id');
		
			$data['city']=$this->input->post('city');
			$data['undertaking'] = $this->input->post('undertaking');
			$data['category_group'] =$this->input->post('category_group');
			$data['occu_location_id']=$this->input->post('occu_location_id');
			$this->load->model('pmc_model/pmc_area_model');
			$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
			$this->load->model('pmc_model/pmc_location_model');
			$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
			$this->load->model('category/category_model');
			$data['category_records']=$this->category_model->get_records();
			$this->load->model('category/category_model');
			$data['category_groups']=$this->category_model->get_records_category_master();
				

			$this->load->model('vehicle/Vehicle_model');
			$data['driver_records']=$this->Vehicle_model->get_records_sort_by_order();
	
			$this->load->model('bags/Bag_purchase_model');
			$data['records1']=$this->Bag_purchase_model->get_bag_sales_record($data['from'],$data['to']);
		    
			$data['main_content'] = 'bags/bags_invoice_list';
			$this->load->view('includes/template', $data);
		}

		function bag_invoice() {
			$data['title'] = "Bag Invoice";
	        	$data['log_id'] = "";
	        	$data['occu_id'] = $this->input->post('occupier_id');

			$this->load->model('company/company_model');
			$data['store_records']=$this->company_model->get_dept_list();
			$this->load->model('bags/Bags_master_model');
			$data['bag_bill']=$this->Bags_master_model->get_bag_bill();
			$data['bags_records']=$this->Bags_master_model->get_bag_except_manual_bag();
			$data['max_id']=$this->Bags_master_model->get_id();
			$data['user_records']=$this->Bags_master_model->get_user_details();
			$data['occu_records']=$this->Bags_master_model->get_occupier_details();

			$this->load->model('admin/Interest_setting');
			$data['gst_per']=$this->Interest_setting->get_lastest_gst_detail();

			$this->load->model('accounts/debit_note');
			$data['bank_records'] =$this->debit_note->get_bank_records();
			$data['cash_records'] =$this->debit_note->get_cash_records();

	    		$data['main_content'] = 'bags/bag_invoice';
			$this->load->view('includes/template', $data);
	   	}

		function add_bag_sale() {

			$this->load->model('bags/Bag_sale_header_model');
			$insert_id=$this->Bag_sale_header_model->add_record();

		/*	$this->load->model('bags/Bag_stock_model');
			$this->Bag_stock_model->add_record_stock_bag_invoice($insert_id);

			$this->load->model('bags/Bag_sale_transaction_data_entity_model');
			$this->Bag_sale_transaction_data_entity_model->add_record($insert_id);
		*/
			if($insert_id!='' && $insert_id!='0') {
		            $this->session->set_flashdata('success','Record Successfully Saved');
		            redirect('bags/view_bag_invoice_list');
	        	}
			else {
				    $this->session->set_flashdata('warning','Record Not Saved.');
				    redirect('bags/bag_invoice');
			}
		}
		function get_search_bag_by_id() {
			$data['title'] = "Bag Invoice(Edit)";
			$data['invoice_finid']=$this->input->post('invoice_finid');
	        	$data['invoice_id']=$this->input->post('invoice_id');
			$data['occupier']=$this->input->post('occupier');
			$id = $this->uri->segment('3');
			$data['log_id']=$id;

			$this->load->model('company/company_model');
			$data['store_records']=$this->company_model->get_dept_list();
			$this->load->model('bags/Bags_master_model');
			$occupier_id=$this->Bags_master_model->get_occupier_id($id);
			$data['user_records']=$this->Bags_master_model->get_user_details();

			$this->load->model('bags/Bag_sale_transaction_data_entity_model');
			$data['bag_record']=$this->Bag_sale_transaction_data_entity_model->get_records_by_id($id);

			$this->load->model('bags/Bags_master_model');
			$data['occupier_data']=$this->Bags_master_model->get_occupier_bag_sale_certificate($occupier_id);
			//$data['prev_bal'] = $temp['data']->opening_sum + $temp['data']->opening;

			$this->load->model('accounts/debit_note');
			$data['bank_records'] =$this->debit_note->get_bank_records();
			$data['cash_records'] =$this->debit_note->get_cash_records();

			$data['bag_records']=$this->Bags_master_model->get_occupier_bag_sale_descr($occupier_id);

			$this->load->model('admin/Interest_setting');
			$data['gst_per']=$this->Interest_setting->get_latest_gst_detail_for_bmw_sticker();

			$data['main_content'] = 'bags/edit_bag_invoice';
			$this->load->view('includes/template', $data);
		}

		function update_bag_sale() {
			$id = $this->input->post('invoice_id');
			$this->load->model('bags/Bag_sale_header_model');
			$insert_id=$this->Bag_sale_header_model->update_record($id);
		//	echo $insert_id;
			if($insert_id!='') {
		            $this->session->set_flashdata('success','Record Successfully Updated');
		            redirect('bags/view_bag_invoice_list');
	        }
	        else {
		            $this->session->set_flashdata('warning','Duplicate Records');
		            redirect('bags/get_search_bag_by_id');
	        }
		}

		function get_bag_quantity() {
	        $this->load->model('bags/Bags_master_model');
	        $quantity=$this->Bags_master_model->get_bag_quantity_records();
	        echo $quantity;
		}

		function get_bag_stock() {
	 	$this->load->model('bags/Bag_stock_model');
        $bag_opening=$this->Bag_stock_model->get_bag_opening_stock();
		$sticker_opening=$this->Bag_stock_model->get_sticker_opening_stock();

		$json=array('bag_opening'=>$bag_opening,'sticker_opening'=>$sticker_opening);
		echo json_encode($json);
		}

		function print_bag_invoice()
		{
			//$id = $this->uri->segment('3');
			$id = implode(",", $_POST['bill_print']);
			$this->load->model('bags/Bag_sale_transaction_data_entity_model');
			$data['bag_record']=$this->Bag_sale_transaction_data_entity_model->get_bag_invoice_details_id($id);
			$data['company_record']=$this->Bag_sale_transaction_data_entity_model->get_company_details();
			$this->load->model('company/company_model');
       			$data['company_records']= $this->company_model->get_company_records();
			$this->load->model('admin/Interest_setting');
			$data['gst_per']=$this->Interest_setting->get_lastest_gst_detail();

			$company_unique_code= $this->session->userdata('company_unique_code');
			if($company_unique_code=='MH04' || $company_unique_code=='MH05' )
			$this->load->view('bags/print/bag_invoice_print_AES', $data);
			else
			$this->load->view('bags/print/bag_invoice_print', $data);
		}
		function new_print_bag_invoice()
		{
			//$id = $this->uri->segment('3');
			$id = implode(",", $_POST['bill_print']);
			$this->load->model('bags/Bag_sale_transaction_data_entity_model');
			$data['bag_record']=$this->Bag_sale_transaction_data_entity_model->get_bag_invoice_details_id($id);
			$data['company_record']=$this->Bag_sale_transaction_data_entity_model->get_company_details();
			$this->load->model('company/company_model');
       			$data['company_records']= $this->company_model->get_company_records();
			$this->load->model('admin/Interest_setting');
			$data['gst_per']=$this->Interest_setting->get_lastest_gst_detail();

			$company_unique_code= $this->session->userdata('company_unique_code');
			if($company_unique_code=='MH04' || $company_unique_code=='MH05' )
			$this->load->view('bags/print/bag_invoice_print_AES', $data);
			else
			$this->load->view('bags/print/new_bag_invoice_print', $data);
		}
		function add_print_status() {
			$invoiceid=$this->input->post('insert_id');
	        $bag_id=$this->input->post('bag_id');
			$invoice_id=trim($invoiceid);
			$this->load->model('bags/bag_sale_transaction_data_entity_model');
			$insert_id=$this->bag_sale_transaction_data_entity_model->update_print($invoice_id,$bag_id);
			echo $insert_id;
		}

		/* Bag Invoice End */


		/* Proforma Invoice Start */

		function show_proforma_invoice() {
			$data['title'] = "Proforma Invoice";
			$this->load->model('bags/Bags_master_model');

            $data['bags_records']=$this->Bags_master_model->get_bag_except_manual_bag();
			$data['occu_records']=$this->Bags_master_model->get_occupier_details();

			$this->load->model('bags/Bag_sale_proheader_model');
			$data['max_id']=$this->Bag_sale_proheader_model->get_id();
			$data['invoice_no']="PI/".$data['max_id'];

			$this->load->model('admin/Interest_setting');
			$data['gst_per']=$this->Interest_setting->get_lastest_gst_detail();

			$this->load->model('accounts/debit_note');
			$data['bank_records'] =$this->debit_note->get_bank_records();
			$data['cash_records'] =$this->debit_note->get_cash_records();

			$data['main_content'] = 'bags/proforma_bag_invoice';
			$this->load->view('includes/template', $data);
		}

		function add_pro_bag_sale() {

			$this->load->model('bags/Bag_sale_proheader_model');
			$insert_id=$this->Bag_sale_proheader_model->add_record();

		//	$this->load->model('bags/Bag_sale_protransaction_data_entity_model');
		//	$this->Bag_sale_protransaction_data_entity_model->add_record($insert_id);

			if($insert_id!='') {
					$this->session->set_flashdata('success','Record Successfully Saved');
		            redirect('bags/proforma_invoice_list');
	        }
	        else {
		            $this->session->set_flashdata('warning','Duplicate Records');
		            redirect('bags/show_proforma_invoice');
	        }
		}

		function proforma_invoice_list() {

			if($this->input->post('from'))
				{
				$data['from']=$this->input->post('from');
				$data['to']=$this->input->post('to');

				}
				else {
				$data['from']=date('Y-m-d');
				$data['to']=date('Y-m-d');
				}

			$this->load->model('bags/Bags_master_model');
			$data['proforma_records']=$this->Bags_master_model->get_proforma_records($data['from'],$data['to']);
			$data['main_content'] = 'bags/proforma_invoice_list';
			$this->load->view('includes/template', $data);
		}

		function print_probag_invoice() {

			$insert_id = $this->uri->segment('3');


			$this->load->model('bags/Bag_sale_transaction_data_entity_model');
			$data['company_record']=$this->Bag_sale_transaction_data_entity_model->get_company_details();
			$this->load->model('company/company_model');
       $data['company_records']= $this->company_model->get_company_records();
			$this->load->model('bags/bag_sale_proheader_model');
			$data['records']=$this->bag_sale_proheader_model->get_bag_invoice_details($insert_id);

			$this->load->model('bags/bag_sale_protransaction_data_entity_model');
			$data['trans_records']=$this->bag_sale_protransaction_data_entity_model->get_bag_invoice_transaction_details($insert_id);

			$this->load->view('bags/print/print_probag_invoice',$data);

		}

		function edit_proforma_invoice() {
			$this->load->model('bags/Bags_master_model');
			$data['proforma_records']=$this->Bags_master_model->get_proforma_records_id();
			$data['main_content'] = 'bags/edit_proforma_invoice';
			$this->load->view('includes/template', $data);
		}

		/* Proforma Invoice End */

		/* Bag Inward Challan Start */

		function view_inward_bag_challan_list() {

			if($this->input->post('from'))
				{
				$data['from']=$this->input->post('from');
				$data['to']=$this->input->post('to');

				}
				else {
				$data['from']=date('Y-m-d');
				$data['to']=date('Y-m-d');
				}

			$this->load->model('bags/Bags_purchase_model');
			$data['inward_records']=$this->Bags_purchase_model->get_records_inward_list();
			$data['main_content'] = 'bags/bag_inward_challan_entry_list';
			$this->load->view('includes/template', $data);

		}

        function view_inward_bag_challan_list_detail() {

            if($this->input->post('from'))
                {
                $data['from']=$this->input->post('from');
                $data['to']=$this->input->post('to');

                }
                else {
                $data['from']=date('Y-m-d');
                $data['to']=date('Y-m-d');
                }

            $this->load->model('bags/Bags_purchase_model');
            $data['inward_records']=$this->Bags_purchase_model->view_inward_bag_challan_list_detail($data['from'],$data['to']);
            $data['main_content'] = 'bags/bag_inward_challan_entry_list';
            $this->load->view('includes/template', $data);

        }


	function show_bag_inward()
	{
		$data['title'] = "Bags Inward Challan Entry";

		$this->load->model('supplier/Supplier_model');
		$data['supplier_records']=$this->Supplier_model->get_records();
		$this->load->model('company/company_model');
        	$data['store_records']=$this->company_model->get_dept_list();

		$this->load->model('admin/Interest_setting');
		$data['gst_per']=$this->Interest_setting->get_lastest_gst_detail_bag_purchase();

	     	$this->load->model('bags/Bags_master_model');
		$data['bags_records']=$this->Bags_master_model->get_bag_except_manual_bag_for_purchase();
	        $data['max_id']=$this->Bags_master_model->get_id();

		$data['main_content'] = 'bags/inward_bag_challan';
		$this->load->view('includes/template', $data);
	}

	function add_bag_inward() {
		   	$this->load->model('bags/Bag_purchase_model');
			$insert_id = $this->Bag_purchase_model->add_record();

			if($insert_id!='')	{
				$this->session->set_flashdata('success','Record Successfully Saved');
				redirect('Bags/view_inward_bag_challan_list');
			}
			else {
				$this->session->set_flashdata('success','Record Not Saved');
				redirect('Bags/show_bag_inward');
			}
	}
	function get_search_bag_inward_challan_by_id()
	{
		$data['title'] = "Bag Inward challan (Edit)";
		$data['invoice_finid']=$this->input->post('invoice_finid');
        	$data['purchase_id']=$this->input->post('purchase_id');
		$data['supplier']=$this->input->post('supplier');
		$id = $this->input->post('purchase_id');
		$data['log_id']=$id;
		$this->load->model('company/company_model');
        	$data['store_records']=$this->company_model->get_dept_list();

		$this->load->model('bags/Bags_master_model');
		$supplier_id=$this->Bags_master_model->get_supplier_id($id);
		$data['bags_records']=$this->Bags_master_model->get_records();

		$this->load->model('bags/Bag_purchase_model');
		$data['purchase_header']=$this->Bag_purchase_model->get_bag_purchase_header();
		$data['bag_record']=$this->Bag_purchase_model->get_records_by_id();

		$data['main_content'] = 'bags/edit_bag_inward_challan_entry';
		$this->load->view('includes/template', $data);
	}

	function print_bag_inward_challan_entry_list() {
		$data['title'] = "Bag Inward challan (Print)";
		$data['purchase_id']=$this->input->post('purchase_id');

		$this->load->model('bags/Bags_master_model');
		$data['bags_records']=$this->Bags_master_model->get_records();

		$this->load->model('bags/Bags_purchase_model');
		$data['inward_records']=$this->Bags_purchase_model->get_records_inward_list();

		$this->load->model('bags/Bag_purchase_model');
		$data['purchase_header']=$this->Bag_purchase_model->get_bag_purchase_header();
		$data['bag_record']=$this->Bag_purchase_model->get_records_by_id();

		$this->load->view('bags/print/print_bag_inward_challan_entry_list', $data);
	}



	function update_bag_inward_challan() {
		$id = $this->input->post('purchase_id');

	    // update master table
		$this->load->model('bags/Bag_purchase_model');
		$insert_id=$this->Bag_purchase_model->update_record($id);

		if($insert_id!='')	{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('bags/view_inward_bag_challan_list');
		}
		else {
			$this->session->set_flashdata('Warning','Record Not Saved');
			redirect('bags/get_search_bag_inward_challan_by_id');
		}
	}

	/* Bag Inward Challan End */


	/* Return to Supplier Start*/

	function return_bags_to_supplier_list() {
		$this->load->model('bags/Bag_return_to_supplier_model');
		$data['records']=$this->Bag_return_to_supplier_model->get_return_to_supplier_list();
		$data['main_content'] = 'bags/return_bags_to_supplier_list';
		$this->load->view('includes/template', $data);
	}

	function show_return_bags_to_supplier() {

		$data['title'] = "Bag Return to Supplier";
		$data['receipt_date']=date('d-m-Y');

		$this->load->model('company/company_model');
		$data['store_records']=$this->company_model->get_dept_list();
		$this->load->model('supplier/Supplier_model');
		$data['supplier_records']=$this->Supplier_model->get_records();

     	$this->load->model('bags/Bags_master_model');
		$data['bags_records']=$this->Bags_master_model->get_records();
		$data['max_id']=$this->Bags_master_model->get_supplier_return_id();

		$data['main_content'] = 'bags/return_bags_to_supplier';
		$this->load->view('includes/template', $data);
	}

	function add_return_to_supplier() {
		$page=$this->input->post('page');
		$session=$this->input->post('session_value');
		$data['receipt_date']=$this->input->post('receipt_date');

		$this->load->model('bags/Bag_return_to_supplier_model');
		$insert_id = $this->Bag_return_to_supplier_model->add_record();

		if($insert_id!='') {
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('Bags/return_bags_to_supplier_list');
		}
		else {
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('Bags/show_return_bags_to_supplier');
		}
	}

	function edit_return_to_supplier_by_id()
	{

		$this->load->model('company/company_model');
		$data['store_records']=$this->company_model->get_dept_list();
		$this->load->model('bags/Bags_master_model');
		$data['return_s_record']=$this->Bags_master_model->get_return_bag_to_supplier();
		$data['bags_records']=$this->Bags_master_model->get_records();
		$data['bag_record']=$this->Bags_master_model->get_supplier_bag_record();

		$this->load->model('supplier/Supplier_model');
		$data['supplier_records']=$this->Supplier_model->get_records();

		$data['main_content'] = 'bags/edit_return_bag_to_supplier';
		$this->load->view('includes/template', $data);
	}

	function update_return_to_supplier() {
		$page=$this->input->post('page');
		$quantity=$this->input->post('quantity');
		$session=$this->input->post('session_value');
		$data['receipt_date']=$this->input->post('receipt_date');

		$this->load->model('bags/Bag_return_to_supplier_model');
		$insert_id = $this->Bag_return_to_supplier_model->update_master_record();

		if($insert_id!='')
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('Bags/return_bags_to_supplier_list');
		}
		else {
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('Bags/edit_return_to_supplier_by_id');
		}
	}


		/* Return to Supplier End */


		/* Return from Occupier Start */

        function edit_return_from_occupier_by_id()
       {
		$this->load->model('company/company_model');
		$data['store_records']=$this->company_model->get_dept_list();
		$this->load->model('bags/Bags_master_model');
		$data['return_o_record']=$this->Bags_master_model->get_return_bag_from_occupier();
		$data['bags_records']=$this->Bags_master_model->get_records();
		$data['bag_record']=$this->Bags_master_model->get_occupier_bag_record();

		$data['main_content'] = 'bags/edit_return_bag_from_occupier';
		$this->load->view('includes/template', $data);
	}

	function update_return_from_occupier() {
		$page=$this->input->post('page');
		$quantity=$this->input->post('quantity');
		$session=$this->input->post('session_value');
		$data['receipt_date']=$this->input->post('receipt_date');

		$this->load->model('bags/Bag_return_from_occupier_model');
		$insert_id = $this->Bag_return_from_occupier_model->update_master_record();

		if($insert_id!='')
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('Bags/return_bags_from_occupier_list');
		}
		else {
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('Bags/edit_return_from_occupier_by_id');
		}
	}

	function return_bags_from_occupier_list() {
		$this->load->model('bags/Bag_return_from_occupier_model');
		$data['records']=$this->Bag_return_from_occupier_model->get_return_from_occupier_list();
		$data['main_content'] = 'bags/return_bags_from_occupier_list';
		$this->load->view('includes/template', $data);
	}

	function show_return_bags_from_occupier() {

		$data['title'] = "Bag Return from Occupier";
		$data['receipt_date']=date('d-m-Y');

		$this->load->model('company/company_model');
		$data['store_records']=$this->company_model->get_dept_list();
		$this->load->model('bags/Bags_master_model');
		$data['bags_records']=$this->Bags_master_model->get_records();
		$data['max_id']=$this->Bags_master_model->get_bag_return_occupier_id();
	   	$data['occu_records']=$this->Bags_master_model->get_occupier_details();

		$data['main_content'] = 'bags/return_bags_from_occupier';
		$this->load->view('includes/template', $data);
	}

	function add_return_from_occupier() {
		$page_name=$this->input->post("page");
		$data['receipt_date']=$this->input->post('receipt_date');

		$this->load->model('bags/Bag_return_from_occupier_model');
		$insert_id = $this->Bag_return_from_occupier_model->add_record();

		if($insert_id!='') {
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('Bags/return_bags_from_occupier_list');
		}
		else {
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('Bags/show_return_bags_from_occupier');
		}
	}

	/* Return from Occupier End */


	//used for white container invoice

	function get_white_barcode_data() {
		$this->load->model('bags/Bags_master_model');
		$data['occupier_data']=$this->Bags_master_model->get_white_barcode_sale();
		$this->load->view('ajax/white_barcode_details',$data);
	}

	function get_white_barcode_by_name() {
		$this->load->model('bags/Bags_master_model');
		$data['occupier_data']=$this->Bags_master_model->get_white_barcode_sale_by_name();
		$this->load->view('ajax/white_barcode_details_name',$data);
	}


	/* Stock Adjustment Start */

	function stock_adjustment_list() {

        $data['from']=date('Y-m-d');
        $data['to']=date('Y-m-d');


		$this->load->model('bags/Bag_stock_model');
		$data['stock_records']=$this->Bag_stock_model->get_stock_adjustment_list($data['from'],$data['to']);
		$data['main_content'] = 'bags/list_stock_adjustment';
		$this->load->view('includes/template', $data);
	}

        function stock_adjustment_list_detail() {

            $from_date = date('Y-m-d',strtotime($this->input->post('from')));
            $to_date = date('Y-m-d',strtotime($this->input->post('to')));

	    $this->load->model('company/company_model');
	    $data['store_records']=$this->company_model->get_dept_list();

            if($this->input->post('from')) {
                $data['from']=$this->input->post('from');
                $data['to']=$this->input->post('to');
            }
            else {
                $data['from']=date('Y-m-d');
                $data['to']=date('Y-m-d');
            }

            $this->load->model('bags/Bag_stock_model');
            $data['stock_records']=$this->Bag_stock_model->get_stock_adjustment_list_detail($from_date,$to_date);
            $data['main_content'] = 'bags/list_stock_adjustment';
            $this->load->view('includes/template', $data);
        }


	function show_stock_adjustment()
	{
		$data['title'] = "Stock Adjustment";

    		$this->load->model('bags/Bags_master_model');
	 	//$data['bags_records']=$this->Bags_master_model->get_records();
    		$data['bags_records']=$this->Bags_master_model->get_bag_except_manual_bag();
		$sticker='N';

		$this->load->model('company/company_model');
		$data['store_records']=$this->company_model->get_dept_list();

		$data['main_content'] = 'bags/stock_adjustment';
		$this->load->view('includes/template', $data);
	}

	function add_bag_stock() {
		$this->load->model('bags/Bag_stock_model');
		$insert_id = $this->Bag_stock_model->add_record();

		if($insert_id!='') {
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('Bags/stock_adjustment_list');
		}
		else {
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('Bags/show_stock_adjustment');
		}
	}

        function view_stock_adj_details() {

	    $this->load->model('company/company_model');
	    $data['store_records']=$this->company_model->get_dept_list();

            $this->load->model('bags/Bag_stock_model');
            $data['bags_records']=$this->Bag_stock_model->get_bag_stock_details();
            $data['bags_rec']=$this->Bag_stock_model->get_bag_stk_list();

            $data['main_content'] = 'bags/stock_adjustment_detail';
            $this->load->view('includes/template', $data);
        }

		/* Stock Adjustment End */

		/*bmw bags start*/

	function add_bags()
	{
		$data['title'] = "Bag Details";
		$data['msg'] = '';
		$this->load->model('bags/Bags_master_model');
		$data['bags_records']=$this->Bags_master_model->get_records();
		$data['bags_all_details']=$this->Bags_master_model->get_records();
	        $data['bag_size_records']=$this->Bags_master_model->get_bag_size_records();

		$this->load->model('corporation/Corporation_model');
		$data['corporation_records']=$this->Corporation_model->get_records();

	        $this->load->model('category/Category_model');
	        $data['color_records']=$this->Category_model->get_bag_applicable_color();
		$data['bg_id']="";
		$data['main_content'] = 'bags/add_bags';
		$this->load->view('includes/template', $data);
	}

	function add_bags_data()
	{
		$this->load->model('bags/Bags_master_model');
		//$bag_count =$this->Bags_master_model->get_bag_exist();
		$bag_count=0;
		if($bag_count==0)
		{
			$this->load->model('bags/Bags_master_model');
			$flag=$this->Bags_master_model->add_bag_master_record();

			if($flag!='') {
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('bags/view_bags_list');
			}

		}
		else
		{
			$this->session->set_flashdata('warning','Bag With same Color,Size Already Exist');
			redirect('bags/add_bags');
		}
	}

    	function view_bags_list() {
	    	$this->load->model('bags/Bags_master_model');
			$data['record_bags']=$this->Bags_master_model->get_bags_records();
	    	$data['main_content'] = 'bags/bags_list';
			$this->load->view('includes/template', $data);
	}
	function edit_bags()
	{
	 	$data['title'] = "Bag Details";
		$id = $this->uri->segment('3');
		$this->load->model('bags/Bags_master_model');
		$data['bags_records']=$this->Bags_master_model->get_records();
        	$data['bag_size_records']=$this->Bags_master_model->get_bag_size_records();
		$data['bags_all_details']=$this->Bags_master_model->get_records_by_id($id);

         	$this->load->model('category/Category_model');
        	$data['color_records']=$this->Category_model->get_bag_applicable_color();

		$this->load->model('corporation/Corporation_model');
		$data['corporation_records']=$this->Corporation_model->get_records();

		$data['bg_id']=$id;
		$data['main_content'] = 'bags/edit_bags';
		$this->load->view('includes/template', $data);
	}

	function update_bags() 
	{
    		$data['title'] = "Bag Details";
            	$this->load->model('bags/Bags_master_model');
            	$id=$this->Bags_master_model->update_record_by_id();
            	if($id==1)
            	{
	            $this->session->set_flashdata('success','Record Successfully Saved');
	            redirect('bags/view_bags_list');
            	}
            	else
            	{
	            $this->session->set_flashdata('success','Bag With same Color,Size and Corporation Already Exist');
	            redirect('bags/view_bags_list');
            	}
	}

	function delete_bags() {
		$id = $this->input->post('post_id');
		$this->load->model('bags/Bags_master_model');
		$res=$this->Bags_master_model->delete_record($id);
		echo $res;
	}

	function add_bags_with_id($bg_id) {
		$data['title'] = "Bag Details";
		$this->load->model('bags/Bags_master_model');
		$data['bags_records']=$this->Bags_master_model->get_records();
		$data['bags_all_details']=$this->Bags_master_model->get_records();

		$this->load->model('corporation/Corporation_model');
		$data['corporation_records']=$this->Corporation_model->get_records();
		$data['bg_id']=$bg_id;
		$data['main_content'] = 'bags/add_bags';
		$this->load->view('includes/template', $data);
	}

	/*bmw bags end*/

	/* ash/sludge start*/

	function ash_sludge_generation() {
		$data['title'] = "Ash/Sludge Generation";

		$this->load->model('bags/Bags_master_model');
		$data['ash_sludge_records']=$this->Bags_master_model->get_records_ash_sludge();
		$data['ash_sludge_rec']="";

		$data['main_content'] = 'bags/add_ash_sludge_generation';
		$this->load->view('includes/template', $data);
	}

    	function add_ash_sludge_gen() {
			$page=$this->input->post('page');

			$this->load->model('bags/Bag_purchase_model');
			$insert_id = $this->Bag_purchase_model->add_ash_sludge_gen();

			if($insert_id!='') {
				$this->session->set_flashdata('success','Record Successfully Saved');
				redirect('bags/view_ash_sludge_gen_list');
			}
			else {
				$this->session->set_flashdata('warning','Record Not Saved');
				redirect('bags/ash_sludge_generation');
			}
		}

		function view_ash_sludge_gen_list() {
			$this->load->model('bags/Bags_master_model');
			$data['ash_sludge_records']=$this->Bags_master_model->get_records_ash_sludge();

			$data['main_content'] = 'bags/ash_sludge_generation_list';
			$this->load->view('includes/template', $data);
		}

		function edit_ash_sludge_gen() {
	        $data['log_id'] ='';
			$data['title'] = "Ash Sludge(Edit)";
			$id=$this->input->post('asgen');

			$this->load->model('bags/Bags_master_model');
			$data['ash_sludge_records']=$this->Bags_master_model->get_records_ash_sludge();
			$data['ash_sludge_records_details']=$this->Bags_master_model->get_records_ash_sludge_by_id($id);
			$data['ash_sludge_rec']=$id;

			$data['main_content'] = 'bags/edit_ash_sludge_gen';
			$this->load->view('includes/template', $data);
		}

		function ash_sludge_generation_update()	{
	        $data['log_id'] ='';
			$data['title'] = "ash sludge genration(Edit)";
			$id=$this->input->post('asgen_id');

	        $this->load->model('bags/Bags_master_model');
			$id = $this->Bags_master_model->update_ash_sludge_record();

			if($id==1) {
				$this->session->set_flashdata('success','Record Successfully Updated');
				redirect('bags/view_ash_sludge_gen_list');
			}
	        else {
	            $this->session->set_flashdata('success','Record Not Updated');
	            redirect('bags/view_ash_sludge_gen_list');
	        }
		}

		function delete_ash_sludge_gen_record()	{
			$id = $this->input->post('post_id');

			$this->load->model('bags/Bags_master_model');
			$res=$this->Bags_master_model->delete_record_of_ash_sludge($id);

	        echo $res;
		}

   		/* ash/sludge end*/

////////////////////////////Pending Bags Dispose Start////////////////////////////////////////

	function show_pending_bag_dispose() //In use
		{
			$data['title'] = "Pending Bags To Be Disposed";
			$data['from']=date('d-m-Y');
			$data['to']=date('d-m-Y');
			$data['main_content'] = 'bags/view_pending_bag_dispose';
			$this->load->view('includes/template', $data);
		}

		function get_pending_bag_dispose() //In use
		{
			$data['title'] = "Pending Bags To Be Disposed";
			$data['from']=date('d-m-Y',strtotime($this->input->post('from')));
			$data['to']=date('d-m-Y',strtotime($this->input->post('to')));

			$this->load->model('waste_collection/waste_model');
			$data['waste_records'] =$this->waste_model->get_pending_bags_records();
			$data['main_content'] = 'bags/view_pending_bag_dispose';
			$this->load->view('includes/template', $data);
		}

		function export_pending_bag_dispose() //In use
		{
			$data['title'] = "Pending Bags To Be Disposed";
			$data['from']=$this->input->post('from');
			$data['to']=$this->input->post('to');
			$this->load->model('waste_collection/waste_model');
			$data['waste_records'] =$this->waste_model->get_pending_bags_records();
			$this->load->view('excel_reports/export_pending_bag_dispose', $data);
		}

		function print_pending_bag_dispose() //In use
		{
			$data['title'] = "Pending Bags To Be Disposed";
			$this->load->model('report_model/report_model');
			$data['print_company_name']=$this->report_model->get_company_details_print();
			$data['from']=$this->input->post('from');
			$data['to']=$this->input->post('to');
			$this->load->model('waste_collection/waste_model');
			$data['waste_records'] =$this->waste_model->get_pending_bags_records();
			$this->load->view('prints/print_pending_bag_dispose', $data);
		}

/////////////////////////////Pending Bags Dispose End//////////////////////////////////////

	function internal_transfer_list() //In use
	{
		$data['title'] = "Internal Transfer List";

		$data['from']=date('Y-m-d');
		$data['to']=date('Y-m-d');

		$this->load->model('bags/Bags_master_model');
		$data['stock_records']=$this->Bags_master_model->get_internal_transfer_list($data['from'],$data['to']);
		$data['main_content'] = 'bags/list_internal_transfer';
		$this->load->view('includes/template', $data);
	}

	function get_internal_transfer_list() //In use
	{
		$data['title'] = "Internal Transfer List";

		$data['from']=date('Y-m-d');
		$data['to']=date('Y-m-d');

		$this->load->model('bags/Bags_master_model');
		$data['stock_records']=$this->Bags_master_model->get_internal_transfer_list($data['from'],$data['to']);
		$data['main_content'] = 'bags/list_internal_transfer';
		$this->load->view('includes/template', $data);
	}

	function add_internal_stock_transfer()
	{
		$data['title'] = "Internal Stock Transfer";

    		$this->load->model('bags/Bags_master_model');
	 	$data['bags_records']=$this->Bags_master_model->get_bag_except_manual_bag();
		$this->load->model('company/company_model');
		$data['store_records']=$this->company_model->get_dept_list();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
		$sticker='N';

		$data['main_content'] = 'bags/stock_internal_transfer_add';
		$this->load->view('includes/template', $data);
	}

	function add_internal_stock() {
		$this->load->model('bags/Bags_master_model');
		$insert_id = $this->Bags_master_model->add_internal_stock_record();

		if($insert_id!='') {
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('Bags/add_internal_stock_transfer');
		}
		else {
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('Bags/add_internal_stock_transfer');
		}
	}

	function view_internal_transfer_details()
	{
		$id=$this->uri->segment('3');
		$this->load->model('company/company_model');
		$data['store_records']=$this->company_model->get_dept_list();
		$this->load->model('bags/Bags_master_model');
		$data['stock_records']=$this->Bags_master_model->get_internal_transfer_records($id);
		$data['details_records']=$this->Bags_master_model->get_internal_transfer_details_records($id);
		$data['main_content'] = 'bags/details_internal_transfer';
		$this->load->view('includes/template', $data);
	}


//Make Payment Bag Invoice

function get_payment_by_id() {
  $data['title'] = "Make Payment";
  $data['invoice_finid']=$this->input->post('invoice_finid');
  $data['invoice_id']=$this->input->post('invoice_id');
  $data['occupier']=$this->input->post('occupier');
  $id = $this->uri->segment('3');
  $data['log_id']=$id;

  $this->load->model('company/company_model');
  $data['store_records']=$this->company_model->get_dept_list();
  $this->load->model('bags/Bags_master_model');
  $occupier_id=$this->Bags_master_model->get_occupier_id($id);
  $data['user_records']=$this->Bags_master_model->get_user_details();

  $this->load->model('bags/Bag_sale_transaction_data_entity_model');
  $data['bag_record']=$this->Bag_sale_transaction_data_entity_model->get_for_make_payment_record($id);

  $this->load->model('bags/Bags_master_model');
  $data['occupier_data']=$this->Bags_master_model->get_occupier_bag_sale_certificate($occupier_id);

  $this->load->model('accounts/debit_note');
  $data['bank_records'] =$this->debit_note->get_bank_records();
  $data['cash_records'] =$this->debit_note->get_cash_records();

  $data['bag_records']=$this->Bags_master_model->get_occupier_bag_sale_descr($occupier_id);

  $this->load->model('admin/Interest_setting');
  $data['gst_per']=$this->Interest_setting->get_latest_gst_detail_for_bmw_sticker();

  $data['main_content'] = 'bags/make_payment_bag_invoice';
  $this->load->view('includes/template', $data);
}

function insert_make_payment() {
  $id = $this->input->post('invoice_id');
  $this->load->model('bags/Bag_sale_header_model');
  $insert_id=$this->Bag_sale_header_model->insert_make_payment_record($id);

  if($insert_id!='') {
            $this->session->set_flashdata('success','Record Successfully Added');
            redirect('bags/get_payment_by_id/'.$id);
      }
      else {
            $this->session->set_flashdata('success','Record Not Saved');
            redirect('bags/get_payment_by_id/'.$id);
      }
}

// function view_alter_table()
// {
//   $data['title'] = "Internal Stock Transfer";
//   $this->load->model('bags/bags_master_model');
//   $data['records']=$this->bags_master_model->get_alter();
//
//   $data['main_content'] = 'division/view_alter_table';
//   $this->load->view('includes/template', $data);
// }
//
//
// function alter_table()
// {
//   $this->load->model('bags/bags_master_model');
//   $res=$this->bags_master_model->alter_table();
//   echo $res;
// }


function view_add_bag_invoice_details() 
{
	$data['invoice_id']=$this->uri->segment('3');
	$id=$this->input->post('invoice_id');
	$data['title'] = "Add Bag Invoice Details";


	$this->load->helpers('user');
	$from_date = get_fin_year_from_date();
	$to_date = get_fin_year_to_date();		
	$code_prifix = 'BI/'. date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/";
	// print_r("$code_prifix");
	$this->load->model('bags/Bag_sale_header_model');
	// $num = $this->Bag_sale_header_model->get_next_bi_code($code_prifix)+1;	
	$num = $this->Bag_sale_header_model->get_next_bi_code($code_prifix, 'bi_code', 'bag_sale_header', 10) + 1;
	// print_r("$num");

	$digit=sprintf("%1$04d",$num);
	// print_r("$digit");

	$data['code'] =$code_prifix.$digit;
	// print_r($data['code']);


	
	if($this->input->post('bi_date')){

		$data['bi_date']=$this->input->post('bi_date');
	}
	else{
		$data['bi_date']=date('d-m-Y');
	}

	// print_r($data['code']);
	$data['driv_id'] =1;
	$this->load->model('vehicle/Vehicle_model');
	$data['driver_records']=$this->Vehicle_model->get_records_sort_by_order();

	$this->load->model('bags/Bag_sale_header_model');
	$data['bi_details']=$this->Bag_sale_header_model->get_records_by_id_as_row_bi($id);


	$data['main_content'] = 'bags/bag_invoice_details';
	$this->load->view('includes/template', $data);

}
function add_bag_invoice_details_data()
{		$id=$this->input->post('invoice_id');

	$data['log_id'] ='';
	$this->load->model('bags/Bag_sale_header_model');
	$data=$this->Bag_sale_header_model->update_bag_invoice_details_records($id);

	$this->session->set_flashdata('success','Record Successfully Saved');
	redirect('bags/view_bag_invoice_list');
}

public function view_edit_bag_invoice_details()
{
	$data['title'] = " Bag Invoice Details";
	$id=$this->input->post('invoice_id');
	$data['driv_id'] =1;
	// $data['driv_id']=$id;


	$this->load->helpers('user');
	$from_date = get_fin_year_from_date();
	$to_date = get_fin_year_to_date();		
	$code_prifix = 'BI/'. date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/";
	$this->load->model('bags/Bag_sale_header_model');
	// $num = $this->Bag_sale_header_model->get_next_bi_code($code_prifix)+1;	
	$num = $this->Bag_sale_header_model->get_next_bi_code($code_prifix, 'bi_code', 'bag_sale_header', 10) + 1;

	$digit=sprintf("%1$04d",$num);
	$data['code'] =$code_prifix.$digit;

	
	$this->load->model('vehicle/Vehicle_model');
	$data['driver_records']=$this->Vehicle_model->get_records_sort_by_order();
	$this->load->model('bags/Bag_sale_header_model');
	$data['bag_details']=$this->Bag_sale_header_model->get_bag_invoice_by_id($id);

	$data['main_content'] = 'bags/edit_bag_invoice_details';
	$this->load->view('includes/template', $data);
}

function update_bag_invoice_details()
{
	$data['title'] = " Bag Invoice Details";
	$this->load->model('bags/Bag_sale_header_model');
	$id = $this->Bag_sale_header_model->update_bag_invoice_details();
	if($id==1)
	{
		$this->load->model('Login_model');
		$this->Login_model->alert_for_expiry();
		$this->session->set_flashdata('success','Record Successfully Updated');
		redirect('bags/view_bag_invoice_list');
	}
	else
	{
		$this->session->set_flashdata('error','Record Not Updated');
		redirect('bags/view_bag_invoice_list');
	}
}
//////////////////////////////////////////   Bag Dispatch start
function view_bag_dispatch_list() {

	if($this->input->post('from'))
	{
	$data['from']=$this->input->post('from');
	$data['to']=$this->input->post('to');

	}
	else {
	$data['from']=date('Y-01-01');
	$data['to']=date('Y-m-d');
	}
	$data['driv_id'] =1;
	$this->load->model('vehicle/Vehicle_model');
	$data['driver_records']=$this->Vehicle_model->get_records_sort_by_order();

	$this->load->model('bags/Bag_purchase_model');
	$data['records1']=$this->Bag_purchase_model->get_bag_dispatch_record($data['from'],$data['to']);
	$data['main_content'] = 'bags/bags_dispatch_list';
	$this->load->view('includes/template', $data);
}
function view_add_dispatch_details() 
{
	$data['invoice_id']=$this->uri->segment('3');
	$id=$this->input->post('invoice_id');
	$data['title'] = "Add Dispatch Details";


	if($this->input->post('bi_date')){

		$data['bi_date']=$this->input->post('bi_date');
	}
	else{
		$data['bi_date']=date('d-m-Y');
	}

	// print_r($data['code']);
	$data['driv_id'] =1;
	$this->load->model('vehicle/Vehicle_model');
	$data['driver_records']=$this->Vehicle_model->get_records_sort_by_order();

	$this->load->model('bags/Bag_sale_header_model');
	$data['bi_details']=$this->Bag_sale_header_model->get_records_by_id_as_row_bi($id);


	$data['main_content'] = 'bags/add_bag_dispatch_details';
	$this->load->view('includes/template', $data);

}
function add_bag_dispatch_details_data()
{		$id=$this->input->post('invoice_id');

	$data['log_id'] ='';
	$this->load->model('bags/Bag_sale_header_model');
	$data=$this->Bag_sale_header_model->add_bag_dispatch_records($id);

	$this->session->set_flashdata('success','Record Successfully Saved');
	redirect('bags/view_bag_dispatch_list');
}

public function view_edit_dispatch_details()
{
	$data['title'] = "	  Bag Dispatch";
	$data['invoice_id']=$this->uri->segment('3');
	$data['driv_id'] =1;

	$this->load->model('vehicle/Vehicle_model');
	$data['driver_records']=$this->Vehicle_model->get_records_sort_by_order();
	$this->load->model('bags/Bag_sale_header_model');
	$data['bag_details']=$this->Bag_sale_header_model->get_dispatch_details_by_id();
	$data['main_content'] = 'bags/edit_dispatch_details';
	$this->load->view('includes/template', $data);
}

function update_dispatch_details()
{
	$data['title'] = " Dispatch Details";
	$this->load->model('bags/Bag_sale_header_model');
	$id = $this->Bag_sale_header_model->update_dispatch_details();
	if($id==1)
	{
		$this->load->model('Login_model');
		$this->Login_model->alert_for_expiry();
		$this->session->set_flashdata('success','Record Successfully Updated');
		redirect('bags/view_bag_dispatch_list');
	}
	else
	{
		$this->session->set_flashdata('error','Record Not Updated');
		redirect('bags/view_bag_dispatch_list');
	}
}

function export_bag_invoice_list() {

	$data['from'] =$this->input->post('from');
	$data['to'] =$this->input->post('to');

	$this->load->model('bags/Bag_purchase_model');
	$data['occu_records']=$this->Bag_purchase_model->get_occupier_details();
	$data['occupier_id']=$this->input->post('occupier_id');

	$data['city']=$this->input->post('city');
	$data['undertaking'] = $this->input->post('undertaking');
	$data['category_group'] =$this->input->post('category_group');
	$data['occu_location_id']=$this->input->post('occu_location_id');
	$this->load->model('pmc_model/pmc_area_model');
	$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
	$this->load->model('pmc_model/pmc_location_model');
	$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
	$this->load->model('category/category_model');
	$data['category_records']=$this->category_model->get_records();
	$this->load->model('category/category_model');
	$data['category_groups']=$this->category_model->get_records_category_master();
		

	$this->load->model('vehicle/Vehicle_model');
	$data['driver_records']=$this->Vehicle_model->get_records_sort_by_order();
	$this->load->model('report_model/report_model');
	$data['print_company_name']=$this->report_model->get_company_details_print();

	$this->load->model('bags/Bag_purchase_model');
	$data['records1']=$this->Bag_purchase_model->get_bag_sales_record($data['from'],$data['to']);

	$this->load->view('excel_reports/export_bag_invoice_list', $data);
}
function print_dispatch_list() {


	$data['from']=$this->input->post('from');
	$data['to']=$this->input->post('to');

	$this->load->model('vehicle/Vehicle_model');
	$data['driver_records']=$this->Vehicle_model->get_records_sort_by_order();

	$this->load->model('bags/Bag_purchase_model');
	$data['records1']=$this->Bag_purchase_model->get_bag_dispatch_record($data['from'],$data['to']);
	$this->load->view('prints/print_dispatch_list',$data);

}

function export_dispatch_list() {

	$data['from'] =$this->input->post('from');
	$data['to'] =$this->input->post('to');

	$this->load->model('vehicle/Vehicle_model');
	$data['driver_records']=$this->Vehicle_model->get_records_sort_by_order();

	$this->load->model('bags/Bag_purchase_model');
	$data['records1']=$this->Bag_purchase_model->get_bag_dispatch_record($data['from'],$data['to']);

	$this->load->view('excel_reports/export_dispatch_list', $data);
}








}
?>
