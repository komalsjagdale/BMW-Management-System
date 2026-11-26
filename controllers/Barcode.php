<?php date_default_timezone_set('Asia/Kolkata');



class Barcode extends CI_Controller {

	function __construct() {
		parent::__construct();
		$this->is_logged_in();
	}

	function is_logged_in() {
		$is_logged_in = $this->session->userdata('is_logged_in');
		if(!isset($is_logged_in) || $is_logged_in != true) {
			echo 'You don\'t have permission to access this page. <a href="../login">Login</a>';
			// redirect('login/');
			die();
		}
	}


	/* Sticker Inward Challan Start */

	function sticker_inward_challan_list() {
		$this->load->model('barcode/Barcode_model');
		$data['bag_record']=$this->Barcode_model->get_sticker_records();

		$data['main_content'] = 'barcode/sticker_inward_challan_entry_list';
		$this->load->view('includes/template', $data);
	}

	function sticker_inward_entry() {
		$data['title'] = "Sticker Inward Challan Entry";

		$this->load->model('category/Category_model');
		$data['color_records']=$this->Category_model->get_sticker_colour();

		$this->load->model('bags/Bags_master_model');
		//$this->Bags_master_model->delete_bag_inward_data();

		$this->load->model('supplier/Supplier_model');
		$data['supplier_records']=$this->Supplier_model->get_records();

		$data['max_id']=$this->Bags_master_model->get_id();

		$data['main_content'] = 'barcode/sticker_inward';
		$this->load->view('includes/template', $data);
	}

	function add_sticker_inward() {
		$page=$this->input->post('page');
		$session = $this->input->post('session_value');

		$this->load->model('barcode/Barcode_model');
		$insert_id = $this->Barcode_model->add_sticker_record();

		if($insert_id!='')
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('barcode/sticker_inward_challan_list');
		}
		else {
			$this->session->set_flashdata('error','Record Not Saved');
			redirect('barcode/sticker_inward_entry');
		}
	}



	function get_search_sticker_inward_challan_by_id() {
		$page=$this->input->post('page');
		$data['title'] = "Sticker Inward challan (Edit)";
		$data['invoice_finid']=$this->input->post('invoice_finid');
		$data['purchase_id']=$this->input->post('purchase_id');
		$data['supplier']=$this->input->post('supplier');
		$id = $this->input->post('purchase_id');
		$data['log_id']=$id;
		/*
		$this->load->model('bags/Bags_master_model');

		$supplier_id=$this->Bags_master_model->get_supplier_id($id);
		*/

		$this->load->model('category/Category_model');
		$data['color_records']=$this->Category_model->get_sticker_colour();

		$this->load->model('barcode/Barcode_model');
		$data['bag_record']=$this->Barcode_model->get_sticker_records_by_id();

		$data['main_content'] = 'barcode/edit_sticker_inward_entry';
		$this->load->view('includes/template', $data);
	}

	function update_sticker_inward_challan() {
		$id = $this->input->post('purchase_id');
		$page=$this->input->post('page');
		$session = $this->input->post('session_value');

		$this->load->model('barcode/Barcode_model');
		$insert_id=$this->Barcode_model->update_sticker_record($id);

		$this->load->model('bags/Barcode_model');
		$this->Barcode_model->update_trans_records();

		if($insert_id!='') {
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('Barcode/sticker_inward_challan_list');
		}
		else {
			$this->session->set_flashdata('error','Record Not Saved');
			redirect('Barcode/get_search_sticker_inward_challan_by_id');
		}
	}

	/* Sticker Inward Challan End */

	/* Extra Barcode Invoice Start */

	function show_extra_barcode_invoice_list()
	{
		if($this->input->post('from'))
		{
			$data['from']=$this->input->post('from');
			$data['to']=$this->input->post('to');
		}
		else {
			$data['from']=date('Y-m-d');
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

		$this->load->model('barcode/Barcode_transactions_model');
		$data['records']=$this->Barcode_transactions_model->get_barcode_invoice_list($data['from'],$data['to']);
		$data['main_content'] = 'bags/extra_barcode_invoice_list';
		$this->load->view('includes/template', $data);
	}

	function extra_barcode_invoice()
	{
		$data['title'] = "Extra Barcode Printing";
		$data['log_id']='';
		$data['occu_id'] = $this->input->post('occupier_id');

		$this->load->model('company/company_model');
		$data['store_records']=$this->company_model->get_dept_list();
		$this->load->model('bags/Bags_master_model');
		//$data['bags_records']=$this->Bags_master_model->get_blue_white();
		$data['bags_records']=$this->Bags_master_model->get_bag_except_manual_bag2();
		$data['occu_records']=$this->Bags_master_model->get_occupier_details();
		//$data['color_records']=$this->Bags_master_model->get_bag_except_manual_bag2();

		//$this->load->model('category/Category_model');
		//$data['color_records']=$this->Category_model->get_sticker_colour();

		$this->load->model('admin/Finance_model');
		$temp['temp'] =$this->Finance_model->get_active_fin_year();

		$from_date=$temp['temp']->from_date;
		$to_date=$temp['temp']->to_date;

		$this->load->model('barcode/Barcode_transactions_model');
		//$data['sticker_price']=$this->Barcodedtls_model->get_sticker_price();
		$data['max_id']=$this->Barcode_transactions_model->get_barcode_invoice_maxid();
		$this->load->model('admin/Interest_setting');
		$data['gst_per']=$this->Interest_setting->get_latest_gst_detail_for_bmw_sticker();
		$data['sticker_amount'] = $this->Interest_setting->get_sticker_amount();


		$this->load->model('accounts/debit_note');
		$data['bank_records'] =$this->debit_note->get_bank_records();
		$data['cash_records'] =$this->debit_note->get_cash_records();

		$data['fin_num']=$data['max_id'];
		$data['Cancelled']='';
		$var="";
		$code=$data['max_id'];
	// 	// $data['max_id']='BCS/'.$code;
	// 	$invoicecode=$this->input->post('invoice_fin_id');
	// 	$this->load->helpers('user');
	// 	$fdate_finyr=get_fin_year_from_date();
	// 	$todate_finyr=get_fin_year_to_date();

	// 	$company_code='MBHS';
	// 	$code_prifix=$company_code."/Bar/".date('y',strtotime($fdate_finyr))."-". date('y',strtotime($todate_finyr))."/";
	// 	$digit=sprintf("%1$05d",$fin_num);
	// $InvoiceCode =$code_prifix.$digit;
	// print_r($InvoiceCode);
	
		$data['main_content'] = 'bags/extra_barcode_invoice';
		$this->load->view('includes/template', $data);
	}

	function get_edit_extra_barcode()
	{
		$data['title'] = "Extra Barcode";
		$data['occupier']=$this->input->post('occupier');

		$this->load->model('company/company_model');
		$data['store_records']=$this->company_model->get_dept_list();
		$id=$this->input->post('invoice_id');
		$data['log_id']=$id;
		$data['occupier_id']=$this->input->post('occupier_id');
		$data['invoice_id']=$this->input->post('invoice_id');

		$this->load->model('barcode/Barcode_transactions_model');
		$data['barcode_record']=$this->Barcode_transactions_model->get_extra_barcode_detils();
		$occupier_id=$this->Barcode_transactions_model->get_occu_name($id);

		$this->load->model('category/Category_model');
		$data['color_records']=$this->Category_model->get_sticker_colour();

		$this->load->model('accounts/debit_note');
		$data['bank_records'] =$this->debit_note->get_bank_records();
		$data['cash_records'] =$this->debit_note->get_cash_records();
		$data['main_content'] = 'bags/edit_extra_barcode_invoice';
		$this->load->view('includes/template', $data);
	}


	function add_extra_barcode() {
		$session=$this->input->post('session_value');
		$page=$this->input->post('page');

		$this->load->model('barcode/Barcode_transactions_model');
		$insert_id=$this->Barcode_transactions_model->add_record_extra_barcode();

		if($insert_id!=''){
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('barcode/show_extra_barcode_invoice_list');
		}
		else {
			$this->session->set_flashdata('error','Record Not Saved');
			redirect('barcode/extra_barcode_invoice');
		}
	}


	function update_extra_barcode() {
		$id = $this->input->post('invoiceid');
		$session=$this->input->post('session_value');
		$page=$this->input->post('page');

		$this->load->model('barcode/Barcode_transactions_model');
		$insert_id=$this->Barcode_transactions_model->update_extra_barcode_record($id);

		if($insert_id!=''){
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('barcode/show_extra_barcode_invoice_list');
		}
		else {
			$this->session->set_flashdata('error','Record Not Saved');
			redirect('barcode/get_edit_extra_barcode');
		}
	}

	function print_barcode_invoice() {
		$this->load->model('barcode/Barcode_transactions_model');
		$data['barcode_record']=$this->Barcode_transactions_model->get_extra_barcode_detils();
		$this->load->model('company/company_model');
		$data['company_records']= $this->company_model->get_company_records();
		$this->load->model('bags/Bag_sale_transaction_data_entity_model');
		$data['company_record']=$this->Bag_sale_transaction_data_entity_model->get_company_details();
		$this->load->model('admin/Interest_setting');
		$data['gst_per']=$this->Interest_setting->get_latest_gst_detail_for_bmw_sticker();
		$company_unique_code= $this->session->userdata('company_unique_code');
		if($company_unique_code=='MH04' || $company_unique_code=='MH05' )
		$this->load->view('barcode/print/print_barcode_invoice_AES', $data);
		if($company_unique_code=='MH07') //chandrapur
		$this->load->view('barcode/print/print_barcode_invoice_ch', $data);
		else
		$this->load->view('barcode/print/print_barcode_invoice', $data);


	}
	function new_print_barcode_invoice() {
		$this->load->model('barcode/Barcode_transactions_model');
		$data['barcode_record']=$this->Barcode_transactions_model->get_extra_barcode_detils();
		$this->load->model('company/company_model');
		$data['company_records']= $this->company_model->get_company_records();
		$this->load->model('bags/Bag_sale_transaction_data_entity_model');
		$data['company_record']=$this->Bag_sale_transaction_data_entity_model->get_company_details();
		$this->load->model('admin/Interest_setting');
		$data['gst_per']=$this->Interest_setting->get_latest_gst_detail_for_bmw_sticker();
		$company_unique_code= $this->session->userdata('company_unique_code');
		if($company_unique_code=='MH04' || $company_unique_code=='MH05' )
		$this->load->view('barcode/print/print_barcode_invoice_AES', $data);
		if($company_unique_code=='MH07') //chandrapur
		$this->load->view('barcode/print/print_barcode_invoice_ch', $data);
		else
		$this->load->view('barcode/print/new_print_barcode_invoice', $data);


	}

	/* Extra Barcode Invoice End */

	/* Stock Adjustment Start */

	function show_sticker_stock_adjustment() {
		$data['title'] = "Stock Adjustment";
		$this->load->model('bags/Bags_master_model');
		//$this->Bags_master_model->delete_temp_bag_stock_data();

		$this->load->model('category/Category_model');
		$data['color_records']=$this->Category_model->get_sticker_colour();

		$this->load->model('bags/Bag_stock_model');
		$sticker='Y';
		$data['transid']=$this->Bag_stock_model->get_max_transid($sticker);

		$data['main_content'] = 'barcode/sticker_stock_adjustment';
		$this->load->view('includes/template', $data);
	}

	function view_bag_stock_list() {
		$this->load->model('bags/Bag_stock_model');
		$data['stock_records']= $this->Bag_stock_model->get_stock_adjustment_list();

		$data['main_content'] = 'barcode/list_stock_adjustment';
		$this->load->view('includes/template', $data);
	}

	function add_sticker_stock() {
		$page=$this->input->post('page');
		$this->load->model('bags/Bag_stock_model');
		$insert_id = $this->Bag_stock_model->add_sticker_record();
		if($insert_id!=''){
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('barcode/view_bag_stock_list');
		}
		else {
			$this->session->set_flashdata('error','Record Not Saved');
			redirect('barcode/show_sticker_stock_adjustment');
		}
	}

	/* Stock Adjustment End */



	/* Barcode Report Start */

	function view_barcodes_selected_occupier() {
		$data['title'] = "Reprot-Barcodes of selected occupier";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records']=$this->Bag_purchase_model->get_occupier_details();
		$data['occupier_id']="";
		$data['occu_type'] ="";

		$data['main_content'] = 'barcode/view_barcodes_selected_occupier';
		$this->load->view('includes/template', $data);
	}

	function get_barcodes_selected_occupier() {
		$data['title'] = "Reprot-Barcodes of selected occupier";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records']=$this->Bag_purchase_model->get_occupier_details();

		$occupier_id = $this->input->post('occupier_id');
		$data['occupier_id']=implode(',',$this->input->post('occupier_id'));

		$data['occu_type'] =$this->input->post('occu_type');
		$this->load->model('barcode/Barcodedtls_model');
		$data['records']=$this->Barcodedtls_model->barcode_details_for_occupier_id($data['occupier_id']);
		$data['main_content'] = 'barcode/view_barcodes_selected_occupier';
		$this->load->view('includes/template', $data);
	}

	function export_barcodes_selected_occupier()
	{
		$data['title'] = "Reprot-Barcodes of selected occupier";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records']=$this->Bag_purchase_model->get_occupier_details();

		$occupier_id = $this->input->post('occupier_id');
		$data['occupier_id']=implode(',',$this->input->post('occupier_id'));

		$this->load->model('report_model/report_model');
		$data['print_company_name']=$this->report_model->get_company_details_print();

		$data['occu_type'] =$this->input->post('occu_type');
		$this->load->model('barcode/Barcodedtls_model');
		$data['records']=$this->Barcodedtls_model->barcode_details_for_occupier_id($data['occupier_id']);

		$this->load->view('barcode/export_barcodes_selected_occupier', $data);
	}

	function view_barcode_status() {
		$data['title'] = "Reprot-Barcode Status";
		$data['barcode']="";
		$data['records']='';
		$data['barcode_records']='';
		$data['outward_records']='';
		$data['inward_records']='';

		$data['main_content'] = 'barcode/barcode_status';
		$this->load->view('includes/template', $data);
	}
	function get_barcode_status() {
		$data['title'] = "Reprot-Barcode Status";
		$data['barcode']=$this->input->post('barcode');

		$this->load->model('barcode/Barcodedtls_model');
		$data['records']=$this->Barcodedtls_model->barcode_details();

		$this->load->model('barcode/Barcodedtls_model');
		$data['barcode_records']=$this->Barcodedtls_model->barcode_details_for_occupier();

		$this->load->model('barcode/Barcodedtls_model');
		$data['outward_records']=$this->Barcodedtls_model->barcode_outward_details_for_occupier();
		$data['inward_records']=$this->Barcodedtls_model->barcode_inward_details_for_occupier();
		
		$data['main_content'] = 'barcode/barcode_status';
		$this->load->view('includes/template', $data);
	}

	function view_barcodes_active_selected_occupier() {
		$data['title'] = "Reprot-Barcodes of Active Occupier";
		$data['seperate']= array();

		$this->load->model('barcode/barcodedtls_model');
		$data['records']= array();

		$data['main_content'] = 'barcode/view_barcodes_details_active';
		$this->load->view('includes/template', $data);
	}

	function get_barcodes_active_selected_occupier() {
		$data['title'] = "Reprot-Barcodes of Active Occupier";
		$data['seperate']= $this->input->post('seperate');

		$this->load->model('barcode/barcodedtls_model');
		$data['records']=$this->barcodedtls_model->barcode_details_for_active_occupier_id();

		$data['main_content'] = 'barcode/view_barcodes_details_active';
		$this->load->view('includes/template', $data);
	}

	function barcode_error_list() {
		$data['title'] = "Waste Collection Barcode Error List";
		$data['from'] =date('Y-m-d');
		$data['to'] =date('Y-m-d');

		$data['main_content'] = 'barcode/view_barcodes_error_list';
		$this->load->view('includes/template', $data);
	}

	function get_barcodes_error_list() {

		$data['title'] = "Waste Collection Barcode Error List";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$this->load->model('barcode/barcodedtls_model');
		$data['records'] = $this->barcodedtls_model->barcode_error_list();

		$data['main_content'] = 'barcode/view_barcodes_error_list';
		$this->load->view('includes/template', $data);

	}
	public function change_weight_form()
	{
		$data['title'] = "Report-Manual Barcode";
		$data['barcode'] = $this->input->post('barcode');
		$data['occu_name'] = $this->input->post('occu_name');
		$data['cust_code'] = $this->input->post('cust_code');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['weight'] = $this->input->post('weight');
		$data['remark'] = $this->input->post('remark');
		$data['status'] = $this->input->post('status');
		$data['machine_no'] = $this->input->post('machine_no');
		$data['c_date'] = $this->input->post('c_date');
		$data['c_time'] = $this->input->post('c_time');
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$bag_color= substr($data['barcode'],8,1);
		$bag_size= substr($data['barcode'],9,1);
		$this->load->model('barcode/barcodedtls_model');
		$data['bag_capacity']= $this->barcodedtls_model->check_weight($data['weight'],$bag_color,$bag_size,$data['barcode']);

		$data['main_content'] = 'barcode/change_bag_weight';
		$this->load->view('includes/template', $data);
	}
	public function add_change_weight()
	{
		$data['barcode'] = $this->input->post('barcode');
		$data['cust_code'] = $this->input->post('cust_code');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['weight'] = $this->input->post('weight');
		$data['machime_no'] = $this->input->post('machime_no');
		$data['c_date'] = $this->input->post('c_date');
		$data['c_time'] = $this->input->post('c_time');
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$bag_color= substr($data['barcode'],8,1);

		$this->load->helper('barcodedetails');
		$insert_id = insert_barcode_in_DailyWasteCollection($data['occupier_id'],$data['barcode'],$data['c_date'],$data['c_time'],'',$data['weight'],$data['machime_no'],$bag_color);

		if($insert_id!='')
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('barcode/view_bag_stock_list');
		}
		else {
			$this->session->set_flashdata('error','Record Not Saved');
			redirect('barcode/show_sticker_stock_adjustment');
		}



	}
	/* Barcode Report End */


////////////////////////////////////////     Barcode Invoice Details /////////////////////////////

function view_add_barcode_invoice_details() 
{
	$data['invoice_id']=$this->uri->segment('3');
	$id=$this->input->post('invoice_id');
	$data['title'] = "Add Barcode Invoice Details";


	$this->load->helpers('user');
	$from_date = get_fin_year_from_date();
	$to_date = get_fin_year_to_date();		
	$code_prifix = 'BSI/'. date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/";
	$this->load->model('barcode/Barcode_transactions_model');
	// $num = $this->Barcode_transactions_model->get_next_bs_code($code_prifix)+1;	
	$num = $this->Barcode_transactions_model->get_next_bs_code($code_prifix, 'bs_code', 'barcodeinvmaster', 11) + 1;

	$digit=sprintf("%1$04d",$num);
	$data['code'] =$code_prifix.$digit;


	
	if($this->input->post('bs_date')){

		$data['bs_date']=$this->input->post('bs_date');
	}
	else{
		$data['bs_date']=date('d-m-Y');
	}

	// print_r($data['code']);
	$data['driv_id'] =1;
	$this->load->model('vehicle/Vehicle_model');
	$data['driver_records']=$this->Vehicle_model->get_records_sort_by_order();

	$this->load->model('barcode/Barcode_transactions_model');
	$data['bs_details']=$this->Barcode_transactions_model->get_records_by_id_as_row_bs($id);


	$data['main_content'] = 'barcode/barcode_invoice_details';
	$this->load->view('includes/template', $data);

}
function add_barcode_invoice_details_data()
{		$id=$this->input->post('invoice_id');

	$data['log_id'] ='';
	$this->load->model('barcode/Barcode_transactions_model');
	$data=$this->Barcode_transactions_model->update_barcode_invoice_details_records($id);

	$this->session->set_flashdata('success','Record Successfully Saved');
	redirect('barcode/show_extra_barcode_invoice_list');
}
public function view_edit_barcode_invoice_details()
{
	$data['title'] = " Barcode Invoice Details";
	$id=$this->input->post('invoice_id');
	$data['driv_id'] =1;
	// $data['driv_id']=$id;

	$this->load->helpers('user');
	$from_date = get_fin_year_from_date();
	$to_date = get_fin_year_to_date();		
	$code_prifix = 'BSI/'. date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/";
	$this->load->model('barcode/Barcode_transactions_model');
	// $num = $this->Barcode_transactions_model->get_next_bs_code($code_prifix)+1;	
	$num = $this->Barcode_transactions_model->get_next_bs_code($code_prifix, 'bs_code', 'barcodeinvmaster', 11) + 1;

	$digit=sprintf("%1$04d",$num);
	$data['code'] =$code_prifix.$digit;


	$this->load->model('vehicle/Vehicle_model');
	$data['driver_records']=$this->Vehicle_model->get_records_sort_by_order();
	$this->load->model('barcode/Barcode_transactions_model');
	$data['barcode_details']=$this->Barcode_transactions_model->get_barcode_invoice_by_id($id);

	$data['main_content'] = 'barcode/edit_barcode_invoice_details';
	$this->load->view('includes/template', $data);
}

function update_barcode_invoice_details()
{
	$data['title'] = " Barcode Invoice Details";
	$this->load->model('barcode/Barcode_transactions_model');
	$id = $this->Barcode_transactions_model->update_barcode_invoice_details();
	if($id==1)
	{
		$this->load->model('Login_model');
		$this->Login_model->alert_for_expiry();
		$this->session->set_flashdata('success','Record Successfully Updated');
		redirect('barcode/show_extra_barcode_invoice_list');
	}
	else
	{
		$this->session->set_flashdata('error','Record Successfully Not Updated');
		redirect('barcode/show_extra_barcode_invoice_list');
	}
}

function export_barcode_invoice_list() {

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

	$this->load->model('barcode/Barcode_transactions_model');
	$data['records']=$this->Barcode_transactions_model->get_barcode_invoice_list($data['from'],$data['to']);

	$this->load->view('excel_reports/export_barcode_inv_list', $data);
}

}
?>
