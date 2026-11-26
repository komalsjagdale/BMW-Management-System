<?php date_default_timezone_set('Asia/Kolkata');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Reports extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->is_logged_in();
	}

	function is_logged_in()
	{
		$is_logged_in = $this->session->userdata('is_logged_in');
		if (!isset($is_logged_in) || $is_logged_in != true) {
			echo 'You don\'t have permission to access this page. <a href="../login">Login</a>';
			die();
		}
	}

	function print_company_name_and_address()
	{ // in use
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$data['main_content'] = 'prints/print_company_name_address';
		$this->load->view('includes/template', $data);
	}

	function incinerator_details() // in use
	{
		$data['title'] = "Incinerator Details";
		$data['incinerator_id'] = "";
		/*	$this->load->model('machine/machine_model');
		$data['incinerator_records']=$this->machine_model->get_incinerator_records();*/
		$data['main_content'] = 'add_incinerator';
		$this->load->view('includes/template', $data);
	}

	function autoclave_details() // in use
	{
		$data['title'] = "Autoclave Details";
		$data['autoclave_id'] = "";
		/*	$this->load->model('machine/machine_model');
		$data['autoclave_records']=$this->machine_model->get_autoclave_records();*/
		$data['main_content'] = 'add_autoclave.php';
		$this->load->view('includes/template', $data);
	}

	function shredder_details() // in use
	{
		$data['title'] = "shredder Details";
		$data['shredder_id'] = "";
		/*	$this->load->model('machine/machine_model');
		$data['shredder_records']=$this->machine_model->get_shredder_records();*/

		$data['main_content'] = 'add_shredder';
		$this->load->view('includes/template', $data);
	}
	///// Qualification//////////////
	function view_qualification()
	{ // in use
		$data['title'] = "Report-Qualification";
		$this->load->model('report_model/report_model');
		$data['record_qualification'] = $this->report_model->get_qualification();
		$data['main_content'] = 'medical/qualification';
		$this->load->view('includes/template', $data);
	}

	function print_qualification()
	{ // in use
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('report_model/report_model');
		$data['record_qualification'] = $this->report_model->get_qualification();
		$this->load->view('prints/print_qualification', $data);
	}
	///////medical accociation /////

	function view_medical()
	{ // in use
		$data['title'] = "Report-Medical";
		$this->load->model('report_model/report_model');
		$data['record_medical'] = $this->report_model->get_medical();
		$data['main_content'] = 'medical/view_medical';
		$this->load->view('includes/template', $data);
	}

	function print_medical()
	{ //medical accociation report // in use
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('report_model/report_model');
		$data['record_medical'] = $this->report_model->get_medical();
		$this->load->view('prints/print_medical', $data);
	}

	//////nursuing home/////

	function view_nursuing()
	{ // in use
		$data['title'] = "Report-Nursuing Home/Clinic Type";
		$this->load->model('report_model/report_model');
		$data['record_nursuing'] = $this->report_model->get_nursuing();
		$data['main_content'] = 'pmc_view/view_nursuing';
		$this->load->view('includes/template', $data);
	}

	function print_nursuing()
	{ // in use
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('report_model/report_model');
		$data['record_nursuing'] = $this->report_model->get_nursuing();
		$this->load->view('prints/print_nursuing', $data);
	}

	//////Location/////

	function view_location()
	{ // in use
		$data['title'] = "Report-Location";
		$this->load->model('report_model/report_model');
		$data['record_location'] = $this->report_model->get_location();
		$data['main_content'] = 'pmc_view/view_location';
		$this->load->view('includes/template', $data);
	}

	function print_location()
	{ // in use
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('report_model/report_model');
		$data['record_location'] = $this->report_model->get_location();
		$this->load->view('prints/print_location', $data);
	}

	/////Ward Data Entity/////

	function view_ward()
	{ // in use
		$data['title'] = "Report-Ward";
		$this->load->model('report_model/report_model');
		$data['record_ward'] = $this->report_model->get_ward();
		$data['main_content'] = 'pmc_view/view_ward';
		$this->load->view('includes/template', $data);
	}

	function print_ward()
	{ // in use
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('report_model/report_model');
		$data['record_ward'] = $this->report_model->get_ward();
		$this->load->view('prints/print_ward', $data);
	}

	//////////////////Bags Data Entity//////////////////////

	function view_bags()
	{
		$data['title'] = "Report-Bag Master";
		$this->load->model('report_model/report_model');
		$data['record_bags'] = $this->report_model->get_bags_records();
		$data['main_content'] = 'bags/view_bags';
		$this->load->view('includes/template', $data);
	}

	function print_bags()
	{
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('report_model/report_model');
		$data['record_bags'] = $this->report_model->get_bags();
		$this->load->view('prints/print_bags', $data);
	}

	///////////////Supplier Data Entity/////////////////

	function view_supplier()
	{
		$data['title'] = "Report-Suppiler Master";
		$this->load->model('report_model/report_model');
		$data['record_supplier'] = $this->report_model->get_supplier();
		$data['main_content'] = 'supplier/view_supplier';
		$this->load->view('includes/template', $data);
	}

	function print_supplier()
	{
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('report_model/report_model');
		$data['record_supplier'] = $this->report_model->get_supplier();
		$this->load->view('prints/print_supplier', $data);
	}

	/////////////////Category Data Entity///////////////////////

	function view_category()
	{
		$data['title'] = "Report-Category";
		$this->load->model('report_model/report_model');
		$data['record_category'] = $this->report_model->get_category();
		$data['main_content'] = 'category/view_category';
		$this->load->view('includes/template', $data);
	}

	function view_category_schema()
	{
		$data['title'] = "Report-Category";
		$this->load->model('report_model/report_model');
		$data['record_category'] = $this->report_model->get_subcategory_schema();
		$data['main_content'] = 'category/view_category_schema';
		$this->load->view('includes/template', $data);
	}

	function print_category_schema()
	{
		$data['title'] = "Report-Category";
		$this->load->model('report_model/report_model');
		$data['record_category'] = $this->report_model->get_subcategory_schema();
		$data['main_content'] = 'category/print_category_schema';
		$this->load->view('includes/template', $data);
	}

	function print_category()
	{
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('report_model/report_model');
		$data['record_category'] = $this->report_model->get_category();
		$this->load->view('prints/print_category', $data);
	}

	/////////////////Incinerator///////////////////////

	function view_incinerator()
	{
		$data['title'] = "Report-Category";
		$this->load->model('report_model/report_model');
		$data['record_incinerator'] = $this->report_model->get_incinerator();
		$data['main_content'] = 'machine_details/incinerator/view_incinerator';
		$this->load->view('includes/template', $data);
	}

	function print_incinerator()
	{
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('report_model/report_model');
		$data['record_incinerator'] = $this->report_model->get_incinerator();
		$this->load->view('prints/print_incinerator', $data);
	}

	/////////////////Shredder///////////////////////

	function view_shredder()
	{
		$data['title'] = "Report-Category";
		$this->load->model('report_model/report_model');
		$data['record_shredder'] = $this->report_model->get_shredder();
		$data['main_content'] = 'machine_details/shredder/view_shredder';
		$this->load->view('includes/template', $data);
	}

	function print_shredder()
	{
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('report_model/report_model');
		$data['record_shredder'] = $this->report_model->get_shredder();
		$this->load->view('prints/print_shredder', $data);
	}

	/////////////////Autoclave///////////////////////

	function view_autoclave()
	{
		$data['title'] = "Report-Category";
		$this->load->model('report_model/report_model');
		$data['record_autoclave'] = $this->report_model->get_autoclave();
		$data['main_content'] = 'machine_details/autoclave/view_autoclave';
		$this->load->view('includes/template', $data);
	}

	function print_autoclave()
	{
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('report_model/report_model');
		$data['record_autoclave'] = $this->report_model->get_autoclave();
		$this->load->view('prints/print_autoclave', $data);
	}

	/////////////////////////////////////////////////////

	function view_zone()
	{

		$data['title'] = "Report-Zone";

		$this->load->model('report_model/report_model');

		$data['record_zone'] = $this->report_model->get_zone();

		$data['main_content'] = 'category/view_zone';

		$this->load->view('includes/template', $data);
	}

	//////////////////Division Data Entity//////////////////////

	function view_division()
	{
		$data['title'] = "Report-Division";
		$this->load->model('report_model/report_model');
		$data['record_division'] = $this->report_model->get_division();
		$data['main_content'] = 'division/view_division';
		$this->load->view('includes/template', $data);
	}
	function print_division()
	{
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('report_model/report_model');
		$data['record_division'] = $this->report_model->get_division();
		$this->load->view('prints/print_division', $data);
	}

	//////////////////////////Occupier Discontinued Listing Start//////////////////////////////////////////

	function view_occupier_discontinued()
	{
		$data['title'] = "Report-Discontinued Occupiers";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['corporation_id'] = "";
		$data['occu_schema_id'] = "";
		$data['occupier_id'] = "";
		$data['cust_code'] = "";
		$data['city_flag'] = "";
		$data['occu_ward'] = "";
		$data['mpcb_zone'] = "";
		$data['zone'] = "";
		$data['city'] = "";
		$data['occu_location_id'] = "";
		$data['division_id'] = "";
		$data['category'] = "";
		$data['taxcategory'] = "";
		$data['category_group'] = "";
		$data['btype'] = "";
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();
		$data['undertaking'] = "";


		$data['to'] = date('d-m-Y');
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));
		$data['occupier_id'] = "";
		$data['occupier_display_name'] = "";
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('report_model/report_model');
		$data['record_occu_discon'] = array();
		//$data['record_occu_discon']=get_discon_occupier();
		$data['main_content'] = 'reports/occupier_listing/list_occupier_discon';
		$this->load->view('includes/template', $data);
	}

	function get_occupier_discontued()
	{
		$data['title'] = "Report-Discontinued Occupiers";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['corporation_id'] = $this->input->post('corpo');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['cust_code'] = $this->input->post('cust_code');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['show'] = 0;
		$data['city_flag'] = $this->input->post('city_flag');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');
		$data['taxcategory'] = $this->input->post('taxcategory');
		$data['undertaking'] = $this->input->post('undertaking');

		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$data['occupier_display_name'] = "";
		if ($this->input->post('occupier_id') != '') {
			$this->load->model('occupier/occupier_model');
			$temp['occupier_display_name'] = $this->occupier_model->get_occupier_diplay_name($data['occupier_id']);
			//	$data['occupier_display_name'] = $temp['occupier_display_name']->cust_code .' '.$temp['occupier_display_name']->occu_name;
		}
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('report_model/report_model');
		$data['record_occu_discon'] = $this->report_model->get_occupier_result_discontinu();
		$data['main_content'] = 'reports/occupier_listing/list_occupier_discon';
		$this->load->view('includes/template', $data);
	}

	function print_occupier_discontued()
	{
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['corporation_id'] = $this->input->post('corpo');
		$data['division_id'] = $this->input->post('division');
		$data['city'] = $this->input->post('city');
		$data['direct'] = $this->input->post('direct');
		$data['category'] = $this->input->post('category');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['city_flag'] = $this->input->post('city_flag');
		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');
		$data['taxcategory'] = $this->input->post('taxcategory');
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();
		$data['undertaking'] = $this->input->post('undertaking');

		$data['occupier_display_name'] = "";
		if ($this->input->post('occupier_id') != '') {
			$this->load->model('occupier/occupier_model');
			$temp['occupier_display_name'] = $this->occupier_model->get_occupier_diplay_name($data['occupier_id']);
			//$data['occupier_display_name'] = $temp['occupier_display_name']->cust_code .' '.$temp['occupier_display_name']->occu_name;
		}

		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('report_model/report_model');
		$data['record_occu_discon'] = $this->report_model->get_occupier_result_discontinu();
		$this->load->view('prints/print_list_occupier_discon', $data);
	}

	function export_occupier_discontued()
	{
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['corporation_id'] = $this->input->post('corpo');
		$data['division_id'] = $this->input->post('division');
		$data['city'] = $this->input->post('city');
		$data['direct'] = $this->input->post('direct');
		$data['category'] = $this->input->post('category');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['city_flag'] = $this->input->post('city_flag');
		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');
		$data['taxcategory'] = $this->input->post('taxcategory');
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();
		$data['undertaking'] = $this->input->post('undertaking');

		$data['occupier_display_name'] = "";
		if ($this->input->post('occupier_id') != '') {
			$this->load->model('occupier/occupier_model');
			$temp['occupier_display_name'] = $this->occupier_model->get_occupier_diplay_name($data['occupier_id']);
			//$data['occupier_display_name'] = $temp['occupier_display_name']->cust_code .' '.$temp['occupier_display_name']->occu_name;
		}

		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('report_model/report_model');
		$data['record_occu_discon'] = $this->report_model->get_occupier_result_discontinu();
		$this->load->view('excel_reports/export_list_occupier_discon', $data);
	}

	function get_result_occupier()
	{
		$this->load->model('division/pmc_division_model');

		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');

		$data['record_occu_discon'] = $this->report_model->get_occupier_result();

		$data['main_content'] = 'reports/list_occupier_discon';

		$this->load->view('includes/template', $data);
	}

	////////////////////////////Occupier  Listing///////////////////////////////////////////////
	function view_occupier()
	{
		$data['title'] = "Report-Occupier Listing";
		$data['corporation_id'] = "";
		$data['division_id'] = "";
		$data['direct'] = "";
		$data['occu_schema_id'] = "";
		$data['category'] = "";
		$data['medical_id'] = "";
		$data['doc_id'] = "";
		$data['occu_ward'] = "";
		$data['occu_location_id'] = "";
		$data['from'] = date('Y-m-d');
		$data['sorto'] = "";
		//$data['close_occupier']="";
		$data['discontinue_status'] = "";
		$data['undertaking'] = "";
		$data['vehicle_frequency'] = "";
		$data['occu_route_id'] = "";
		$data['category_group'] = "";
		$data['btype'] = "";

		$data['zone'] = "";
		$data['mpcb_zone'] = "";
		$data['city'] = "";
		$data['occu_area'] = "";
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$this->load->model('medical/pmc_medical_model');
		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();
		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('medical/pmc_medical_model');
		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();

		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);

		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');
		// $data['record_occu']=array();
		$data['record_occu'] = $this->report_model->view_occupier_list();
		// print_r($data['record_occu']);
		$data['main_content'] = 'reports/occupier_listing/list_occupier';
		$this->load->view('includes/template', $data);
	}

	public function get_division_change()

	{
		$this->load->model('report_model/report_model');
		$data['records'] = $this->report_model->get_division_change();
		$this->load->view('ajax/select_division', $data);
	}

	public function get_category_change()
	{
		$this->load->model('report_model/report_model');
		$data['records'] = $this->report_model->get_category_change();
		$this->load->view('ajax/select_category', $data);
	}

	function get_list_occupier()
	{
		$data['title'] = "Report-Occupier Listing";
		$data['corporation_id'] = $this->input->post('corpo');
		$data['division_id'] = $this->input->post('division');
		$data['direct'] = $this->input->post('direct');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['sorto'] = $this->input->post('sorto');
		//	$data['close_occupier']=$this->input->post('close_occupier');
		$data['discontinue_status'] = $this->input->post('discontinue_status');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['vehicle_frequency'] = $this->input->post('vehicle_frequency');
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');

		$data['zone'] = $this->input->post('zone');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['city'] = $this->input->post('city');
		$data['occu_area'] = $this->input->post('city');
		$data['category'] = $this->input->post('category');
		$data['show'] = 0;
		$data['medical_id'] = $this->input->post('medical_id');
		$data['doc_id'] = $this->input->post('doc_id');
		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();

		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);


		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$data['occu_ward'] = $this->input->post('occu_ward');

		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$this->load->model('category/schema_view_model');

		//$data['schema_records']=$this->schema_view_model->get_records();

		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('medical/pmc_medical_model');

		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();

		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();

		$this->load->model('medical/pmc_medical_model');

		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		// $data['category_records']=$this->category_model->get_records_sort_by_order();
		$data['category_records'] = $this->category_model->get_records();

		$this->load->model('report_model/report_model');
		$data['record_occu'] = $this->report_model->get_occupier_list();
		$data['main_content'] = 'reports/occupier_listing/list_occupier';

		$this->load->view('includes/template', $data);
	}
	function print_occupier()
	{

		$this->load->model('report_model/report_model');
		$data['record_occu'] = $this->report_model->get_occupier_list();
		$this->load->view('prints/list_occupier', $data);
	}
	/*
	function print_list_occupier()
	{
	$this->load->model('report_model/report_model');
	$data['print_company_name']=$this->report_model->get_company_details_print();
	$data['corporation_id']=$this->input->post('corpo');
	$data['division_id']=$this->input->post('division');
	$data['direct']=$this->input->post('direct');
	$data['occu_schema_id']=$this->input->post('occu_schema_id');
	$data['from']=$this->input->post('from');
	$data['sorto']=$this->input->post('sorto');
	$data['close_occupier']=$this->input->post('close_occupier');
	$data['show']=0;
	$data['medical_id']=$this->input->post('medical_id');
	$data['doc_id']=$this->input->post('doc_id');
	$data['occu_ward']=$this->input->post('occu_ward');
	$data['occu_location_id']=$this->input->post('occu_location_id');
	$data['category']=$this->input->post('category');
	$this->load->model('division/pmc_division_model');
	$data['pmc_divison_records']=$this->pmc_division_model->get_records();
	$this->load->model('category/category_model');
	$data['category_records']=$this->category_model->get_records_sort_by_order();
	$this->load->model('category/schema_view_model');
	$data['schema_records']=$this->schema_view_model->get_records_sort_by_order();
	$this->load->model('report_model/report_model');
	$data['record_occu']=$this->report_model->get_occupier_list();
	$this->load->view('prints/print_list_occupier', $data);
}
	 */

	function print_list_occupier()
	{
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$data['corporation_id'] = $this->input->post('corpo');
		$data['division_id'] = $this->input->post('division');
		$data['direct'] = $this->input->post('direct');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['sorto'] = $this->input->post('sorto');
		//	$data['close_occupier']=$this->input->post('close_occupier');
		$data['discontinue_status'] = $this->input->post('discontinue_status');
		$data['zone'] = $this->input->post('zone');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');

		$data['city'] = $this->input->post('city');
		$data['occu_area'] = $this->input->post('city');
		$data['category'] = $this->input->post('category');
		$data['show'] = 0;
		$data['medical_id'] = $this->input->post('medical_id');
		$data['doc_id'] = $this->input->post('doc_id');
		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$data['occu_ward'] = $this->input->post('occu_ward');

		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$this->load->model('category/schema_view_model');

		//$data['schema_records']=$this->schema_view_model->get_records();

		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('medical/pmc_medical_model');

		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();

		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();

		$this->load->model('medical/pmc_medical_model');

		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');

		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');

		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('report_model/report_model');

		$data['pmc_divison_records'] = $this->report_model->get_division_change();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('report_model/report_model');

		$data['record_occu'] = $this->report_model->get_occupier_list();
		$this->load->view('prints/print_list_occupier', $data);
	}
	function print_daily_collection_card()
	{
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$data['corporation_id'] = $this->input->post('corpo');
		$data['division_id'] = $this->input->post('division');
		$data['direct'] = $this->input->post('direct');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['sorto'] = $this->input->post('sorto');

		$data['discontinue_status'] = $this->input->post('discontinue_status');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_area'] = $this->input->post('city');
		$data['category'] = $this->input->post('category');
		$data['show'] = 0;
		$data['medical_id'] = $this->input->post('medical_id');
		$data['doc_id'] = $this->input->post('doc_id');

		$this->load->model('report_model/report_model');
		$data['record_occu'] = $this->report_model->get_occupier_list();

		$this->load->model('occupier/Occupier_model');
		$this->Occupier_model->add_card_print_details($data['record_occu']);

		$this->load->view('prints/print_daily_collection_card', $data);
	}
	function print_daily_collection_card_details()
	{

		$data['occu_area'] = $this->input->post('city');
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$data['corporation_id'] = $this->input->post('corpo');
		$data['division_id'] = $this->input->post('division');
		$data['direct'] = $this->input->post('direct');
		$data['category'] = $this->input->post('category');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['sorto'] = $this->input->post('sorto');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['show'] = 0;
		$data['medical_id'] = $this->input->post('medical_id');
		$data['doc_id'] = $this->input->post('doc_id');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['zone'] = $this->input->post('zone');
		$data['zone'] = $this->input->post('mpcb_zone');
		$data['city'] = $this->input->post('city');

		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$data['occu_typofest'] = $this->input->post('occu_typofest');
		$data['discontinue_status'] = $this->input->post('discontinue_status');
		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('pmc_model/Pmc_type_of_estb_model');
		$data['pmc_type_of_estb_records'] = $this->Pmc_type_of_estb_model->get_records();
		$data['close_occupier'] = $this->input->post('close_occupier');
		$this->load->model('medical/pmc_medical_model');
		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();
		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('medical/pmc_medical_model');
		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();

		$this->load->model('report_model/report_model');
		// $data['record_occu']=$this->report_model->get_occupier_list();
		$data['record_occu_list'] = $this->report_model->get_occupier_details_list();

		$this->load->model('occupier/Occupier_model');
		$this->Occupier_model->add_card_print_details($data['record_occu_list']);

		$this->load->view('prints/print_daily_collection_card_details', $data);
	}
	function export_list_occupier()
	{
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$data['corporation_id'] = $this->input->post('corpo');
		$data['division_id'] = $this->input->post('division');
		$data['direct'] = $this->input->post('direct');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['sorto'] = $this->input->post('sorto');
		$data['close_occupier'] = $this->input->post('close_occupier');
		$data['discontinue_status'] = $this->input->post('discontinue_status');
		$data['zone'] = $this->input->post('zone');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['city'] = $this->input->post('city');
		$data['occu_area'] = $this->input->post('city');
		$data['category'] = $this->input->post('category');
		$data['show'] = 0;
		$data['medical_id'] = $this->input->post('medical_id');
		$data['doc_id'] = $this->input->post('doc_id');
		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$data['occu_ward'] = $this->input->post('occu_ward');

		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$this->load->model('category/schema_view_model');

		//$data['schema_records']=$this->schema_view_model->get_records();

		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('medical/pmc_medical_model');

		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();

		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();

		$this->load->model('medical/pmc_medical_model');

		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');

		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');

		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('report_model/report_model');

		$data['pmc_divison_records'] = $this->report_model->get_division_change();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('report_model/report_model');

		$data['record_occu'] = $this->report_model->get_occupier_list();
		$this->load->view('excel_reports/export_list_occupier', $data);
	}

	///////////////////////////Occupier Details  Listing///////////////////////////////////////

	function view_occupier_details()
	{
		$data['title'] = "Report-Occupier Details";
		$data['corporation_id'] = "";
		$data['division_id'] = "";
		$data['direct'] = "";
		$data['occu_schema_id'] = "";
		$data['category'] = "";
		$data['medical_id'] = "";
		$data['doc_id'] = "";
		$data['occu_ward'] = "";
		$data['occu_location_id'] = "";
		$data['occu_pin'] = "";
		$data['sorto'] = "";
		$data['zone'] = "";
		$data['mpcb_zone'] = "";
		$data['city'] = "";
		$data['occu_typofest'] = "";
		$data['discontinue_status'] = "";
		$data['vehicle_frequency'] = "";
		$data['undertaking'] = "";
		$data['occu_route_id'] = "";
		$data['category_group'] = "";
		$data['btype'] = "";
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$data['show'] = 1;
		$data['occu_pin'] = "";
		// $data['from']=date('Y-m-d');
		// $data['from']=date('Y-m-d');
		$data['to'] = date('d-m-Y');
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));

		$data['cpcb_register'] = "";

		$data['bill_print'] = "";
		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();

		$data['include_child'] = 1;
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$data['close_occupier'] = "";
		$this->load->model('medical/pmc_medical_model');
		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();
		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('medical/pmc_medical_model');
		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');
		// $data['record_occu_list']=array();
		$data['record_occu_list'] = $this->report_model->view_occupier_details_list();

		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);


		//$data['fname']=(basename__FILE__);
		$data['main_content'] = 'reports/occupier_listing/list_occupier_details';
		$this->load->view('includes/template', $data);
	}

	function get_detail_result_occupier()
	{
		$data['title'] = "Report-Occupier Details";

		$data['corporation_id'] = $this->input->post('corpo');
		$data['division_id'] = $this->input->post('division');
		$data['direct'] = $this->input->post('direct');
		$data['category'] = $this->input->post('category');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$data['sorto'] = $this->input->post('sorto');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['show'] = 0;
		$data['medical_id'] = $this->input->post('medical_id');
		$data['doc_id'] = $this->input->post('doc_id');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['zone'] = $this->input->post('zone');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		//$data['occu_route_id'] = implode(',',$this->input->post('occu_route_id'));
		$data['cpcb_register'] = $this->input->post('cpcb_register');

		$data['city'] = $this->input->post('city');
		$data['occu_typofest'] = $this->input->post('occu_typofest');

		//	if ($this->input->post('bill_print')=='')
		$data['bill_print'] = $this->input->post('bill_print');
		//	else
		//		$data['bill_print']=2;

		log_message("debug", "Bill print filter option in listing:" . $data['bill_print']);
		$data['include_child'] = $this->input->post('include_child');
		$data['discontinue_status'] = $this->input->post('discontinue_status');
		$data['vehicle_frequency'] = $this->input->post('vehicle_frequency');

		$data['undertaking'] = $this->input->post('undertaking');
		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();

		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);


		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$data['close_occupier'] = $this->input->post('close_occupier');
		$this->load->model('medical/pmc_medical_model');
		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();
		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('medical/pmc_medical_model');
		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');
		$data['record_occu_list'] = $this->report_model->get_occupier_details_list();
		$data['main_content'] = 'reports/occupier_listing/list_occupier_details';
		$this->load->view('includes/template', $data);
	}

	function print_detail_result_occupier()
	{
		$data['undertaking'] = $this->input->post('undertaking');

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$data['corporation_id'] = $this->input->post('corpo');
		$data['division_id'] = $this->input->post('division');
		$data['direct'] = $this->input->post('direct');
		$data['category'] = $this->input->post('category');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['sorto'] = $this->input->post('sorto');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['show'] = 0;
		$data['medical_id'] = $this->input->post('medical_id');
		$data['doc_id'] = $this->input->post('doc_id');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['zone'] = $this->input->post('zone');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['city'] = $this->input->post('city');
		$data['cpcb_register'] = $this->input->post('cpcb_register');

		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$data['occu_typofest'] = $this->input->post('occu_typofest');
		$data['discontinue_status'] = $this->input->post('discontinue_status');
		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['vehicle_frequency'] = $this->input->post('vehicle_frequency');

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('pmc_model/Pmc_type_of_estb_model');
		$data['pmc_type_of_estb_records'] = $this->Pmc_type_of_estb_model->get_records();
		$data['close_occupier'] = $this->input->post('close_occupier');
		$this->load->model('medical/pmc_medical_model');
		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();
		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('medical/pmc_medical_model');
		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');
		$data['record_occu_list'] = $this->report_model->get_occupier_details_list();
		$this->load->view('prints/print_list_occupier_details', $data);
	}

	function export_detail_result_occupier()
	{
		$data['undertaking'] = $this->input->post('undertaking');
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$data['cpcb_hcf_type'] = $this->category_model->get_cpcb_hcf_type();
		// $this->load->model('division/pmc_division_model');
		// $data['pmc_village_records']=$this->pmc_division_model->get_village_list_records();
		// $this->load->model('category/schema_view_model');
		// $data['schema_records']=$this->schema_view_model->get_billing_schema_records_for_occupier($occupier_id);
		// $this->load->model('medical/pmc_medical_model');
		// $data['qualification_records']=$this->pmc_medical_model->get_occupier_qualification($occupier_id);
		// $data['medical_records']=$this->pmc_medical_model->get_occupier_medical_asscociation($occupier_id);
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		$data['cpcb_register'] = $this->input->post('cpcb_register');
		$data['bill_print'] = $this->input->post('bill_print');

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$data['corporation_id'] = $this->input->post('corpo');
		$data['division_id'] = $this->input->post('division');
		$data['direct'] = $this->input->post('direct');
		$data['category'] = $this->input->post('category');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['sorto'] = $this->input->post('sorto');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['show'] = 0;
		$data['medical_id'] = $this->input->post('medical_id');
		$data['doc_id'] = $this->input->post('doc_id');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['zone'] = $this->input->post('zone');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['city'] = $this->input->post('city');
		$data['occu_typofest'] = $this->input->post('occu_typofest');
		$data['discontinue_status'] = $this->input->post('discontinue_status');
		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();
		$data['vehicle_frequency'] = $this->input->post('vehicle_frequency');

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);


		$this->load->model('pmc_model/Pmc_type_of_estb_model');
		$data['pmc_type_of_estb_records'] = $this->Pmc_type_of_estb_model->get_records();
		$data['close_occupier'] = $this->input->post('close_occupier');
		$this->load->model('medical/pmc_medical_model');
		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();
		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('medical/pmc_medical_model');
		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');
		$data['record_occu_list'] = $this->report_model->get_occupier_details_list();
		$this->load->view('excel_reports/export_list_occupier_details', $data);
		/*
		require_once APPPATH . '../vendor/autoload.php';
		$this->load->helper('user_helper');
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('Occupier Details');
		// 1. Set Header Information (The top metadata table)
		$sheet->setCellValue('A1', 'Report Date: ' . date('d-M-Y'));
		$sheet->setCellValue('A2', 'Reg. From: ' . date('d-M-Y', strtotime($from)));
		$sheet->setCellValue('B2', 'Reg. To: ' . date('d-M-Y', strtotime($to)));

		// 2. Define Table Headers
		$headers = [
			'City/Division', 'Category Type', 'Degree Reg. No', 'Code', 'Occupier Name', 
			'GST No.', 'PAN No.', 'Rate', 'Billing Frequency', 'Registration No.', 
			'Reg Date', 'Reg Upto', 'Contact Person', 'RO/Ward', 'MPCB Zone', 'Zone',
			'District', 'Taluka/Area', 'City/Division', 'Vehicle Frequency', 'Rating',
			'Undertaking', 'Invoice Frequency', 'Tax Category', 'Total Beds', 
			'Address1', 'Address2', 'Address3', 'Pincode', 'Residential Address',
			'Mobile No1', 'Mobile No2', 'Email', 'MPCB Auth. No', 'MPCB Auth. Date',
			'Valid Till', 'BNH No', 'BNH From date', 'BNH Valid Till', 'BNH Beds',
			'Route', 'Working Time', 'Occupier Name(Marathi)', 'Address1(M)', 
			'Address2(M)', 'Address3(M)', 'Address4(M)', 'Pincode(M)', 'City(M)'
			// Add remaining columns as per your original table...
		];

		$headerColumn = 'A';
		foreach ($headers as $headerText) {
			$sheet->setCellValue($headerColumn . '5', $headerText);
			$headerColumn++;
		}

		// 3. Populate Data
		$rowNum = 6;
		$totalBeds = 0;

		if(!empty($record_occu_list)) {
			foreach($record_occu_list as $row) {
				$sheet->setCellValue('A' . $rowNum, $row->name);
				$sheet->setCellValue('B' . $rowNum, $row->category_name);
				$sheet->setCellValue('C' . $rowNum, $row->degree_reg_no);
				$sheet->setCellValue('D' . $rowNum, $row->cust_code);
				$sheet->setCellValue('E' . $rowNum, $row->occu_name);

				// ... Populate all standard fields ...

				// Frequence Logic
				$v_freq = '';
				if($row->vehicle_frequency==0) $v_freq = 'Daily';
				elseif($row->vehicle_frequency==1) $v_freq = 'One Time a Week';
				// etc...
				$sheet->setCellValue('T' . $rowNum, $v_freq);

				// MPCB / BNH Dates (Format them as Excel dates or strings)
				$sheet->setCellValue('AK' . $rowNum, ($row->bnh_fdate != "0000-00-00") ? date('d-m-Y', strtotime($row->bnh_fdate)) : '');

				// DEVANAGARI / MARATHI FIELDS
				// PhpSpreadsheet handles UTF-8 automatically
				$sheet->setCellValue('AQ' . $rowNum, $row->occu_name_marathi);
				$sheet->setCellValue('AR' . $rowNum, $row->occu_add1_marathi);
				$sheet->setCellValue('AS' . $rowNum, $row->occu_add2_marathi);

				$totalBeds += (int)$row->beds_count;
				$rowNum++;
			}
		}

		// 4. Footer Summary
		$sheet->setCellValue('A' . $rowNum, 'Total Beds Count');
		$sheet->setCellValue('Y' . $rowNum, $totalBeds);

		// 5. Set Headers and Download
		$filename = 'List_Occupier_Details.xlsx';

		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="'. $filename .'"');
		header('Cache-Control: max-age=0');

		$writer = new Xlsx($spreadsheet);
		$writer->save('php://output');
		exit;
	 */
	}
	public function export_detail_result_occupier_new()
	{
		$data['undertaking'] = $this->input->post('undertaking');
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		$data['cpcb_register'] = $this->input->post('cpcb_register');
		$data['bill_print'] = $this->input->post('bill_print');
		$data['corporation_id'] = $this->input->post('corpo');
		$data['division_id'] = $this->input->post('division');
		$data['direct'] = $this->input->post('direct');
		$data['category'] = $this->input->post('category');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$from = $this->input->post('from');
		$to = $this->input->post('to');
		$data['from'] = $from;
		$data['to'] = $to;
		$data['sorto'] = $this->input->post('sorto');
		$data['show'] = 0;
		$data['medical_id'] = $this->input->post('medical_id');
		$data['doc_id'] = $this->input->post('doc_id');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['zone'] = $this->input->post('zone');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['city'] = $this->input->post('city');
		$data['occu_typofest'] = $this->input->post('occu_typofest');
		$data['discontinue_status'] = $this->input->post('discontinue_status');
		$data['category_group'] = $this->input->post('category_group');
		$data['category'] = $this->input->post('category');

		$data['btype'] = $this->input->post('billing_type');
		$data['vehicle_frequency'] = $this->input->post('vehicle_frequency');
		$data['close_occupier'] = $this->input->post('close_occupier');

		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$cpcb_hcf_type = $this->category_model->get_cpcb_hcf_type();
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$record_occu_list = $this->report_model->get_occupier_details_list();

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$data['route_name_records'] = $this->routes_model->get_route_records(isset($data['occupier_id']) ? $data['occupier_id'] : 0);

		$this->load->model('pmc_model/Pmc_type_of_estb_model');
		$data['pmc_type_of_estb_records'] = $this->Pmc_type_of_estb_model->get_records();

		$this->load->model('medical/pmc_medical_model');
		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();
		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();

		$this->load->model('category/schema_view_model');
		$schema_records = $this->schema_view_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();

		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();

		$this->load->helper('user_helper');

		// PhpSpreadsheet setup
		require_once APPPATH . '../vendor/autoload.php';

		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('Occupier Details');

		$company_name = '';
		if (!empty($data['print_company_name'])) {
			$company_name = $data['print_company_name'][0]->company_name;
		}

		$sheet->mergeCells('A1:CU1');
		$sheet->setCellValue('A1', $company_name);
		$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
		$sheet->getStyle('A1')->getAlignment()->setHorizontal(
			\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER
		);



		// RO/Ward
		$ward_name = '';
		foreach ($data['ward_records'] as $r) {
			if ($r->ward_id == $data['occu_ward']) {
				$ward_name = $r->ward_name;
				break;
			}
		}

		// MPCB Zone
		$mpcb_zone_name = '';
		foreach ($data['mpcb_zone_list'] as $r) {
			if ($r->mpcb_z_id == $data['mpcb_zone']) {
				$mpcb_zone_name = $r->mpcb_zone_name;
				break;
			}
		}

		// Zone
		$zone_name = '';
		foreach ($data['zone_records'] as $r) {
			if ($r->z_id == $data['zone']) {
				$zone_name = $r->zonename;
				break;
			}
		}

		// District
		$district_name = '';
		foreach ($data['city_records'] as $r) {
			if ($r->area_id == $data['city']) {
				$district_name = $r->area_name;
				break;
			}
		}

		// Taluka/Area
		$taluka_name = '';
		if (isset($data['location_records'])) {
			foreach ($data['location_records'] as $r) {
				if ($r->loc_id == $data['occu_location_id']) {
					$taluka_name = $r->loc_name;
					break;
				}
			}
		}

		// City/Division
		$division_name = '';
		foreach ($data['pmc_divison_records'] as $r) {
			if ($r->div_id == $data['division_id']) {
				$division_name = $r->name;
				break;
			}
		}

		// Category Group
		$category_group_name = '';
		foreach ($data['category_groups'] as $r) {
			if ($r->cat_id == $data['category_group']) {
				$category_group_name = $r->category_name;
				break;
			}
		}

		// Category Type
		$category_name = '';
		foreach ($data['category_records'] as $r) {
			if ($r->cat_id == $data['category']) {
				$category_name = $r->category_name;
				break;
			}
		}

		// Undertaking
		$undertaking_name = '';
		if ($data['undertaking'] == 'Government') {
			$undertaking_name = 'Government';
		} elseif ($data['undertaking'] == 'Private') {
			$undertaking_name = 'Private';
		} elseif ($data['undertaking'] == 'other') {
			$undertaking_name = 'Other';
		} elseif ($data['undertaking'] == 'Trust') {
			$undertaking_name = 'Trust';
		}

		// Invoice Frequency
		$invoice_frequency = '';
		if ($data['btype'] == 'YEARLY LETTER') {
			$invoice_frequency = 'YEARLY LETTER';
		} elseif ($data['btype'] == 'END BILL') {
			$invoice_frequency = 'MONTHLY END BILL';
		} elseif ($data['btype'] == 'ADV BILL') {
			$invoice_frequency = 'MONTHLY ADV BILL';
		}

		// Discontinue Status
		$discontinue = '';
		switch ($data['discontinue_status']) {
			case '0':
				$discontinue = 'No';
				break;
			case '1':
				$discontinue = 'Refuse By Doctor';
				break;
			case '2':
				$discontinue = 'Temporary Close';
				break;
			case '3':
				$discontinue = 'Permanent Close';
				break;
			case '4':
				$discontinue = 'No Service';
				break;
			case '5':
				$discontinue = 'Not Join';
				break;
		}

		// Vehicle Frequency
		$vehicle_frequency = '';
		switch ($data['vehicle_frequency']) {
			case '1':
				$vehicle_frequency = 'Alternate';
				break;
			case '2':
				$vehicle_frequency = 'Self Deposit';
				break;
			case '3':
				$vehicle_frequency = 'Phone Calls';
				break;
		}

		// Bill Print
		$bill_print = '';
		if ($data['bill_print'] == '0') {
			$bill_print = 'Yes';
		} elseif ($data['bill_print'] == '1') {
			$bill_print = 'No';
		}

		// CPCB Register
		$cpcb_register = '';
		if ($data['cpcb_register'] == '0') {
			$cpcb_register = 'No (Not Register)';
		} elseif ($data['cpcb_register'] == '1') {
			$cpcb_register = 'Yes (Register)';
		}

		// Route
		$route_name = '';
		foreach ($data['routes_records'] as $r) {
			if ($r->route_master_id == $data['occu_route_id']) {
				$route_name = $r->route_name;
				break;
			}
		}


		$sheet->setCellValue('A1', 'Report Date: ' . date('d-M-Y'));
		$sheet->setCellValue('A2', 'Reg. From: ' . ($from ? date('d-M-Y', strtotime($from)) : '-'));
		$sheet->setCellValue('B2', 'Reg. To: ' . ($to ? date('d-M-Y', strtotime($to)) : '-'));

		$sheet->setCellValue('A4', 'RO/Ward : ' . $ward_name);
		$sheet->setCellValue('C4', 'MPCB Zone : ' . $mpcb_zone_name);
		$sheet->setCellValue('E4', 'Zone : ' . $zone_name);
		$sheet->setCellValue('G4', 'District : ' . $district_name);
		$sheet->setCellValue('I4', 'Taluka/Area : ' . $taluka_name);
		$sheet->setCellValue('K4', 'City/Division : ' . $division_name);

		$sheet->setCellValue('A5', 'Category Group : ' . $category_group_name);
		$sheet->setCellValue('C5', 'Category Type : ' . $category_name);
		$sheet->setCellValue('E5', 'Undertaking : ' . $undertaking_name);
		$sheet->setCellValue('H5', 'Invoice Frequency : ' . $invoice_frequency);

		$sheet->setCellValue('A6', 'Discontinue : ' . $discontinue);
		$sheet->setCellValue('D6', 'Vehicle Frequency : ' . $vehicle_frequency);

		$sheet->setCellValue('A7', 'Bill Print : ' . $bill_print);
		$sheet->setCellValue('D7', 'CPCB Register : ' . $cpcb_register);

		$sheet->setCellValue('A8', 'Route : ' . $route_name);


		// headers all column
		$headers = [
			'City/Division',
			'Category Type',
			'Degree Reg. No',
			'Code',
			'Occupier Name',
			'GST No.',
			'PAN No.',
			'Rate',
			'Billing Frequency',
			'Registration No.',
			'Registration Date',
			'Registration Upto',
			'Contact Person',
			'RO/Ward',
			'MPCB Zone',
			'Zone',
			'District',
			'Taluka/Area',
			'City/Division',
			'Vehicle Frequency',
			'Rating',
			'Undertaking',
			'Invoice Frequency',
			'Tax Category',
			'Total Beds',
			'Address1',
			'Address2',
			'Address3',
			'Pincode',
			'Residential Address',
			'Mobile No1',
			'Mobile No2',
			'Email',
			'MPCB Auth. No',
			'MPCB Auth. Date',
			'Valid Till',
			'U/T Submitted (Y/N)',
			'BNH No',
			'BNH From date',
			'BNH Valid Till',
			'BNH Beds',
			'Route',
			'Working Time',
			'Occupier Name(Marathi)',
			'Address1',
			'Address2',
			'Address3',
			'Address4',
			'Pincode',
			'City',
			'Activation Date',
			'Registration Till Date',
			'HCU Gov',
			'Category Group',
			'Spcb No',
			'MPCB Uid',
			'MBHM Uid',
			'Latitude',
			'Longitude',
			'Billing Bedwise',
			'General/ Other Bed',
			'Maternity',
			'Icu/Nicu bed',
			'Special Beds',
			'Chargeable Beds',
			'From Date',
			'Beds',
			'BNH Issue Date',
			'Dr Name',
			'Designation',
			'Village/Area',
			'Dr. Birth Date',
			'Dr. Whatsapp No',
			'Dr. Email',
			'Satelite Station',
			'Leave Days',
			'Certificate Type',
			'Bill Print',
			'Discontinue',
			'Contact Person 1',
			'Birth Date 1',
			'Mobile No 1',
			'Whatsapp No 1',
			'Email 1',
			'Type 1',
			'Contact Person 2',
			'Birth Date 2',
			'Mobile No 2',
			'Whatsapp No 2',
			'Email 2',
			'Type 2',
			'Contact Person 3',
			'Birth Date 3',
			'Mobile No 3',
			'Whatsapp No 3',
			'Email 3',
			'Type 3',
			'Billing Schema',
			'Certificate Last Date',
			'MBHM 5 Digit Code'
		];

		$headerColumn = 'A';
		foreach ($headers as $headerText) {
			$sheet->setCellValue($headerColumn . '10', $headerText);
			$headerColumn++;
		}
		$sheet->getStyle('A10:CV10')->getFont()->setBold(true);
		// data loop
		$rowNum = 11;
		$totalBeds = 0;
		$tot_count = 0;

		if (!empty($record_occu_list)) {
			foreach ($record_occu_list as $row) {
				$sheet->setCellValue('A' . $rowNum, isset($row->name) ? $row->name : '');
				$sheet->setCellValue('B' . $rowNum, isset($row->category_name) ? $row->category_name : '');
				$sheet->setCellValue('C' . $rowNum, isset($row->degree_reg_no) ? $row->degree_reg_no : '');
				$sheet->setCellValue('D' . $rowNum, isset($row->cust_code) ? $row->cust_code : '');
				$sheet->setCellValue('E' . $rowNum, isset($row->occu_name) ? $row->occu_name : '');
				$sheet->setCellValue('F' . $rowNum, isset($row->gst_number) ? $row->gst_number : '');
				$sheet->setCellValue('G' . $rowNum, isset($row->pan_number) ? $row->pan_number : '');
				$sheet->setCellValue('H' . $rowNum, isset($row->bed_rate) ? $row->bed_rate : '');
				$sheet->setCellValue('I' . $rowNum, isset($row->billing_freq) ? $row->billing_freq : '');
				$sheet->setCellValue('J' . $rowNum, isset($row->cust_no) ? $row->cust_no : '');

				// Dates check
				$sheet->setCellValue('K' . $rowNum, (isset($row->occu_registration) && $row->occu_registration != "0000-00-00" && $row->occu_registration != 'NULL') ? date('d-M-Y', strtotime($row->occu_registration)) : '');
				$sheet->setCellValue('L' . $rowNum, (isset($row->reg_till_date) && $row->reg_till_date != "0000-00-00" && $row->reg_till_date != 'NULL') ? date('d-M-Y', strtotime($row->reg_till_date)) : '');

				$sheet->setCellValue('M' . $rowNum, isset($row->contact_person) ? $row->contact_person : '');
				$sheet->setCellValue('N' . $rowNum, isset($row->ward_name) ? $row->ward_name : '');
				$sheet->setCellValue('O' . $rowNum, isset($row->mpcb_zone_name) ? $row->mpcb_zone_name : '');
				$sheet->setCellValue('P' . $rowNum, isset($row->zonename) ? $row->zonename : '');
				$sheet->setCellValue('Q' . $rowNum, isset($row->area_name) ? $row->area_name : '');
				$sheet->setCellValue('R' . $rowNum, isset($row->loc_name) ? $row->loc_name : '');
				$sheet->setCellValue('S' . $rowNum, isset($row->name) ? $row->name : '');

				// Vehicle Frequency 
				$v_freq = '';
				if (isset($row->vehicle_frequency)) {
					if ($row->vehicle_frequency == 0) $v_freq = 'Daily';
					elseif ($row->vehicle_frequency == 1) $v_freq = 'One Time a Week';
					elseif ($row->vehicle_frequency == 2) $v_freq = 'Two Time a Week';
					elseif ($row->vehicle_frequency == 3) $v_freq = 'Three Time a Week';
					elseif ($row->vehicle_frequency == 4) $v_freq = 'Regular Interval';
				}
				$sheet->setCellValue('T' . $rowNum, $v_freq);

				$sheet->setCellValue('U' . $rowNum, isset($row->rating_name) ? $row->rating_name : '');
				$sheet->setCellValue('V' . $rowNum, isset($row->undertaking) ? $row->undertaking : '');
				$sheet->setCellValue('W' . $rowNum, isset($row->InvoiceFrequency) ? $row->InvoiceFrequency : '');
				$sheet->setCellValue('X' . $rowNum, isset($row->TaxCategory) ? $row->TaxCategory : '');

				// Beds Count
				$beds = "NA";
				if (isset($row->beds_count) && $row->beds_count > 0) {
					$beds = $row->beds_count;
					$totalBeds += (int)$row->beds_count;
				}
				$sheet->setCellValue('Y' . $rowNum, $beds);

				$sheet->setCellValue('Z' . $rowNum, isset($row->occu_add1) ? $row->occu_add1 : '');
				$sheet->setCellValue('AA' . $rowNum, (isset($row->occu_add2) && $row->occu_add2 != 'NULL') ? $row->occu_add2 : '');
				$sheet->setCellValue('AB' . $rowNum, (isset($row->occu_add3) && $row->occu_add3 != 'NULL') ? $row->occu_add3 : '');
				$sheet->setCellValue('AC' . $rowNum, isset($row->occu_pin) ? $row->occu_pin : '');
				$sheet->setCellValue('AD' . $rowNum, isset($row->doctor_address) ? $row->doctor_address : '');
				$sheet->setCellValue('AE' . $rowNum, isset($row->occu_mobile) ? $row->occu_mobile : '');

				$tel = (isset($row->occu_tel_office) ? $row->occu_tel_office : '') . ' ' . (isset($row->ocuu_tel_resi) ? $row->ocuu_tel_resi : '');
				$sheet->setCellValue('AF' . $rowNum, trim($tel));
				$sheet->setCellValue('AG' . $rowNum, isset($row->occu_email) ? $row->occu_email : '');
				$sheet->setCellValue('AH' . $rowNum, isset($row->mpcb_registration_no) ? $row->mpcb_registration_no : '');

				$sheet->setCellValue('AI' . $rowNum, (isset($row->mpcb_date) && $row->mpcb_date != "0000-00-00" && $row->mpcb_date != '' && $row->mpcb_date != '1970-01-01') ? date('d-m-Y', strtotime($row->mpcb_date)) : '');
				$sheet->setCellValue('AJ' . $rowNum, (isset($row->mpcb_valid_upto) && $row->mpcb_valid_upto != "0000-00-00" && $row->mpcb_valid_upto != '' && $row->mpcb_valid_upto != '1970-01-01') ? date('d-m-Y', strtotime($row->mpcb_valid_upto)) : '');
				$sheet->setCellValue('AK' . $rowNum, ''); // U/T Submitted Blank

				$sheet->setCellValue('AL' . $rowNum, isset($row->bnh_no) ? $row->bnh_no : '');
				$sheet->setCellValue('AM' . $rowNum, (isset($row->bnh_fdate) && $row->bnh_fdate != "0000-00-00" && $row->bnh_fdate != '' && $row->bnh_fdate != '1970-01-01') ? date('d-m-Y', strtotime($row->bnh_fdate)) : '');
				$sheet->setCellValue('AN' . $rowNum, (isset($row->bnh_tdate) && $row->bnh_tdate != "0000-00-00" && $row->bnh_tdate != '' && $row->bnh_tdate != '1970-01-01') ? date('d-m-Y', strtotime($row->bnh_tdate)) : '');
				$sheet->setCellValue('AO' . $rowNum, isset($row->bnh_beds) ? $row->bnh_beds : '');

				$sheet->setCellValue('AP' . $rowNum, (isset($row->occu_route_id) && $row->occu_route_id != '') ? get_route_name($row->occu_route_id) : '');
				$sheet->setCellValue('AQ' . $rowNum, isset($row->working_time) ? get_occu_working_time($row->working_time) : '');

				// marathi fields
				$sheet->setCellValue('AR' . $rowNum, isset($row->occu_name_marathi) ? $row->occu_name_marathi : '');
				$sheet->setCellValue('AS' . $rowNum, isset($row->occu_add1_marathi) ? $row->occu_add1_marathi : '');
				$sheet->setCellValue('AT' . $rowNum, isset($row->occu_add2_marathi) ? $row->occu_add2_marathi : '');
				$sheet->setCellValue('AU' . $rowNum, isset($row->occu_add3_marathi) ? $row->occu_add3_marathi : '');
				$sheet->setCellValue('AV' . $rowNum, isset($row->occu_add4_marathi) ? $row->occu_add4_marathi : '');
				$sheet->setCellValue('AW' . $rowNum, isset($row->occu_pin_marathi) ? $row->occu_pin_marathi : '');
				$sheet->setCellValue('AX' . $rowNum, isset($row->occu_area_marathi) ? $row->occu_area_marathi : '');

				$sheet->setCellValue('AY' . $rowNum, isset($row->occu_acti_date) ? $row->occu_acti_date : '');
				$sheet->setCellValue('AZ' . $rowNum, isset($row->reg_till_date) ? $row->reg_till_date : '');

				// CPCB Type 
				$hcf_val = '';
				if (!empty($cpcb_hcf_type) && isset($row->htype)) {
					foreach ($cpcb_hcf_type as $r) {
						if ($r->hcf_type == $row->htype) {
							$hcf_val = $r->hcf_type . ' ' . $r->hcf_type_name;
							break;
						}
					}
				}
				$sheet->setCellValue('BA' . $rowNum, $hcf_val);

				$sheet->setCellValue('BB' . $rowNum, isset($row->cat_group) ? $row->cat_group : '');
				$sheet->setCellValue('BC' . $rowNum, isset($row->spcb_no) ? $row->spcb_no : '');
				$sheet->setCellValue('BD' . $rowNum, isset($row->codestring) ? $row->codestring : '');
				$sheet->setCellValue('BE' . $rowNum, isset($row->old_cust_no) ? $row->old_cust_no : '');
				$sheet->setCellValue('BF' . $rowNum, isset($row->latitude) ? $row->latitude : '');
				$sheet->setCellValue('BG' . $rowNum, isset($row->longitude) ? $row->longitude : '');
				$sheet->setCellValue('BH' . $rowNum, isset($row->billing_bedwise) ? $row->billing_bedwise : '');
				$sheet->setCellValue('BI' . $rowNum, isset($row->general_other_bed) ? $row->general_other_bed : '');
				$sheet->setCellValue('BJ' . $rowNum, isset($row->maternity) ? $row->maternity : '');
				$sheet->setCellValue('BK' . $rowNum, isset($row->icu_nicu_bed) ? $row->icu_nicu_bed : '');
				$sheet->setCellValue('BL' . $rowNum, isset($row->special_beds) ? $row->special_beds : '');
				$sheet->setCellValue('BM' . $rowNum, isset($row->charge_beds) ? $row->charge_beds : '');


				$sheet->setCellValue('BN' . $rowNum, (isset($row->mpcb_fdate) && $row->mpcb_fdate != "0000-00-00" && $row->mpcb_fdate != '' && $row->mpcb_fdate != '1970-01-01') ? date('d-m-Y', strtotime($row->mpcb_fdate)) : '');
				$sheet->setCellValue('BO' . $rowNum, isset($row->mpcb_beds) ? $row->mpcb_beds : '');
				$sheet->setCellValue('BP' . $rowNum, (isset($row->bnh_date) && $row->bnh_date != "0000-00-00" && $row->bnh_date != '' && $row->bnh_date != '1970-01-01') ? date('d-m-Y', strtotime($row->bnh_date)) : '');
				$sheet->setCellValue('BQ' . $rowNum, isset($row->doctor_name) ? $row->doctor_name : '');
				$sheet->setCellValue('BR' . $rowNum, isset($row->dr_designation) ? $row->dr_designation : '');
				$sheet->setCellValue('BS' . $rowNum, isset($row->city) ? $row->city : '');
				$sheet->setCellValue('BT' . $rowNum, isset($row->dr_birth_date) ? $row->dr_birth_date : '');
				$sheet->setCellValue('BU' . $rowNum, isset($row->occu_mobile1) ? $row->occu_mobile1 : '');
				$sheet->setCellValue('BV' . $rowNum, isset($row->occu_email1) ? $row->occu_email1 : '');
				$sheet->setCellValue('BW' . $rowNum, isset($row->satelite_station) ? $row->satelite_station : '');
				$sheet->setCellValue('BX' . $rowNum, isset($row->leave_days) ? $row->leave_days : '');


				// Is Covid Condition
				$covid_status = '';
				if (isset($row->is_covid)) {
					if ($row->is_covid == 0) $covid_status = 'Regular/Standared';
					elseif ($row->is_covid == 1) $covid_status = 'Covid';
					elseif ($row->is_covid == 2) $covid_status = 'Provisional';
				}
				$sheet->setCellValue('BY' . $rowNum, $covid_status);

				// Bill Print Condition
				$b_print = '';
				if (isset($row->bill_print)) {
					$b_print = ($row->bill_print == 0) ? 'Yes' : 'No';
				}
				$sheet->setCellValue('BZ' . $rowNum, $b_print);

				// Discontinue Status Condition
				$disc_status = '';
				if (isset($row->discontinue_status)) {
					if ($row->discontinue_status == 0) $disc_status = 'No';
					elseif ($row->discontinue_status == 1) $disc_status = 'Refuse By Doctor';
					elseif ($row->discontinue_status == 2) $disc_status = 'Temporary Close';
					elseif ($row->discontinue_status == 3) $disc_status = 'Permanent Close';
					elseif ($row->discontinue_status == 4) $disc_status = 'No Service';
					elseif ($row->discontinue_status == 5) $disc_status = 'Not Join';
				}
				$sheet->setCellValue('CA' . $rowNum, $disc_status);

				// Contact Person Helplines 
				if (isset($row->occupier_id)) {
					$cp1 = contact_person_1_rec($row->occupier_id);
					$cp2 = contact_person_2_rec($row->occupier_id);
					$cp3 = contact_person_3_rec($row->occupier_id);

					// Contact Person 1
					$sheet->setCellValue('CB' . $rowNum, isset($cp1->contact_person) ? $cp1->contact_person : '');
					$sheet->setCellValue('CC' . $rowNum, isset($cp1->birth_date) ? $cp1->birth_date : '');
					$sheet->setCellValue('CD' . $rowNum, isset($cp1->occu_mobile) ? $cp1->occu_mobile : '');
					$sheet->setCellValue('CE' . $rowNum, isset($cp1->occu_mobile1) ? $cp1->occu_mobile1 : '');
					$sheet->setCellValue('CF' . $rowNum, isset($cp1->occu_email) ? $cp1->occu_email : '');
					$sheet->setCellValue('CG' . $rowNum, isset($cp1->occu_type) ? $cp1->occu_type : '');

					// Contact Person 2
					$sheet->setCellValue('CH' . $rowNum, isset($cp2->contact_person) ? $cp2->contact_person : '');
					$sheet->setCellValue('CI' . $rowNum, isset($cp2->birth_date) ? $cp2->birth_date : '');
					$sheet->setCellValue('CJ' . $rowNum, isset($cp2->occu_mobile) ? $cp2->occu_mobile : '');
					$sheet->setCellValue('CK' . $rowNum, isset($cp2->occu_mobile1) ? $cp2->occu_mobile1 : '');
					$sheet->setCellValue('CL' . $rowNum, isset($cp2->occu_email) ? $cp2->occu_email : '');
					$sheet->setCellValue('CM' . $rowNum, isset($cp2->occu_type) ? $cp2->occu_type : '');

					// Contact Person 3
					$sheet->setCellValue('CN' . $rowNum, isset($cp3->contact_person) ? $cp3->contact_person : '');
					$sheet->setCellValue('CO' . $rowNum, isset($cp3->birth_date) ? $cp3->birth_date : '');
					$sheet->setCellValue('CP' . $rowNum, isset($cp3->occu_mobile) ? $cp3->occu_mobile : '');
					$sheet->setCellValue('CQ' . $rowNum, isset($cp3->occu_mobile1) ? $cp3->occu_mobile1 : '');
					$sheet->setCellValue('CR' . $rowNum, isset($cp3->occu_email) ? $cp3->occu_email : '');
					$sheet->setCellValue('CS' . $rowNum, isset($cp3->occu_type) ? $cp3->occu_type : '');
				}

				// Billing Schema Loop 
				$schema_val = '';
				if (!empty($schema_records) && isset($row->occu_schema_id)) {
					foreach ($schema_records as $r) {
						if ($row->occu_schema_id == $r->billing_schema_id) {
							$schema_val = $r->billing_schema_code . '- ' . $r->billing_frequency . '- ' . $r->monthly_charges;
							break;
						}
					}
				}
				$sheet->setCellValue('CT' . $rowNum, $schema_val);

				$certi_date = get_cust_certificate_last_date($row->occupier_id);

				$sheet->setCellValue('CU' . $rowNum, $certi_date);
				$sheet->setCellValue('CV' . $rowNum, isset($row->mbhm_5digit_no) ? $row->mbhm_5digit_no : '');

				// occupier is closed, set the row background color to Pink
				if (isset($row->is_closed) && $row->is_closed == 1) {
					$sheet->getStyle('A' . $rowNum . ':CV' . $rowNum)->getFill()
						->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
						->getStartColor()->setARGB('FFFFC0CB'); // Pink Color Code
				}

				$tot_count++;
				$rowNum++;
			}
		}

		// Footer Summary
		$sheet->setCellValue('A' . $rowNum, 'Total Beds Count');
		$sheet->setCellValue('Y' . $rowNum, $totalBeds);
		$sheet->getStyle('A' . $rowNum . ':CV' . $rowNum)->getFont()->setBold(true);
		$rowNum++;

		$sheet->setCellValue('A' . $rowNum, 'Total Records: ' . $tot_count . ' Records');
		$sheet->getStyle('A' . $rowNum)->getFont()->setBold(true);

		$filename = 'List_Occupier_Details' . '.xlsx';

		// --- ADDED FIX FOR CORRUPT DATA ---
		// Clean out any buffered outputs or PHP notices/warnings before writing spreadsheet
		if (ob_get_length()) ob_end_clean();
		ob_start();

		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="' . $filename . '"');
		header('Cache-Control: max-age=0');
		header('Cache-Control: max-age=1');
		header('Expires: Mon, 26 Jul 2027 05:00:00 GMT');
		header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
		header('Cache-Control: cache, must-revalidate');
		header('Pragma: public');

		$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
		$writer->save('php://output');
		exit;
	}


	function export_detail_result_occupier_mpcb_status()
	{
		$data['vehicle_frequency'] = $this->input->post('vehicle_frequency');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['cpcb_register'] = $this->input->post('cpcb_register');

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$data['corporation_id'] = $this->input->post('corpo');
		$data['division_id'] = $this->input->post('division');
		$data['direct'] = $this->input->post('direct');
		$data['category'] = $this->input->post('category');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['sorto'] = $this->input->post('sorto');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['show'] = 0;

		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$data['medical_id'] = $this->input->post('medical_id');
		$data['doc_id'] = $this->input->post('doc_id');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['zone'] = $this->input->post('zone');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['city'] = $this->input->post('city');
		$data['occu_typofest'] = $this->input->post('occu_typofest');
		$data['discontinue_status'] = $this->input->post('discontinue_status');
		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('pmc_model/Pmc_type_of_estb_model');
		$data['pmc_type_of_estb_records'] = $this->Pmc_type_of_estb_model->get_records();
		$data['close_occupier'] = $this->input->post('close_occupier');
		$this->load->model('medical/pmc_medical_model');
		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();
		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('medical/pmc_medical_model');
		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('report_model/report_model');
		$data['pmc_divison_records'] = $this->report_model->get_division_change();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');
		$data['record_occu_list'] = $this->report_model->get_occupier_details_list();
		$this->load->view('excel_reports/export_list_occupier_details_mpcb_status', $data);
	}

	function print_individual_ledger()
	{
		$data['title'] = "Report-Individual Ledger Details";
		$occupier_id = $this->input->post('occupier_id');
		if ($this->input->post('occupier_id') != "") {
			$data['occupier_id'] = $this->input->post('occupier_id');
		} else if ($this->input->post('occ_id') != "") {
			$data['occupier_id'] = $this->input->post('occ_id');
		} else {
			$data['occupier_id'] = $this->input->post('occupier_id');
		}
		if ($this->input->post('from') == "") {
			$this->load->model('occupier/occupier_model');
			$data['occupier_detail'] =  $this->occupier_model->get_occupier_all_details($data['occupier_id']);
			foreach ($data['occupier_detail'] as $row) {
				$from = $row->occu_registration;
			}
			$data['from'] = $from;
			//echo one.$data['from'].$from;
		} else {
			$data['from'] = $this->input->post('from');
		}
		if ($this->input->post('to') == "") {
			$data['to'] = date('Y-m-d');
		} else {
			$data['to'] = $this->input->post('to');
		}
		$this->load->model('occupier/occupier_model');
		$data['occupier_records'] = $this->occupier_model->get_records();
		$data['occupier_display_name'] = $this->input->post('occupier_name');
		if ($this->input->post('occupier_id') != '' || $this->input->post('occ_id') != '') {
			$this->load->model('occupier/occupier_model');
			$temp['occupier_display_name'] = $this->occupier_model->get_occupier_diplay_name($data['occupier_id']);
			$data['occupier_display_name'] = $temp['occupier_display_name']->cust_code . ' ' . $temp['occupier_display_name']->occu_name;
		}
		$this->load->model('occupier/occupier_model');
		$ledger_id = $this->occupier_model->get_ledger_id_by_id_as_row($data['occupier_id']);
		$this->load->model('occupier/ledger_transaction_model');
		$data['ledger_transaction_records'] = $this->ledger_transaction_model->get_records_with_dates_with_interest_debit($ledger_id, $data['from'], $data['to']);
		$this->load->view('prints/print_individual_ledger_details', $data);
	}

	function export_individual_ledger()
	{
		$data['title'] = "Report-Individual Ledger Details";
		$occupier_id = $this->input->post('occupier_id');
		if ($this->input->post('occupier_id') != "") {
			$data['occupier_id'] = $this->input->post('occupier_id');
		} else if ($this->input->post('occ_id') != "") {
			$data['occupier_id'] = $this->input->post('occ_id');
		} else {
			$data['occupier_id'] = $this->input->post('occupier_id');
		}
		if ($this->input->post('from') == "") {
			$this->load->model('occupier/occupier_model');
			$data['occupier_detail'] =  $this->occupier_model->get_occupier_all_details($data['occupier_id']);
			foreach ($data['occupier_detail'] as $row) {
				$from = $row->occu_registration;
			}
			$data['from'] = $from;
			//echo one.$data['from'].$from;
		} else {
			$data['from'] = $this->input->post('from');
		}
		if ($this->input->post('to') == "") {
			$data['to'] = date('Y-m-d');
		} else {
			$data['to'] = $this->input->post('to');
		}
		$this->load->model('occupier/occupier_model');
		$data['occupier_records'] = $this->occupier_model->get_records();
		$data['occupier_display_name'] = $this->input->post('occupier_name');
		if ($this->input->post('occupier_id') != '' || $this->input->post('occ_id') != '') {
			$this->load->model('occupier/occupier_model');
			$temp['occupier_display_name'] = $this->occupier_model->get_occupier_diplay_name($data['occupier_id']);
			$data['occupier_display_name'] = $temp['occupier_display_name']->cust_code . ' ' . $temp['occupier_display_name']->occu_name;
		}
		$this->load->model('occupier/occupier_model');
		$ledger_id = $this->occupier_model->get_ledger_id_by_id_as_row($data['occupier_id']);
		$this->load->model('occupier/ledger_transaction_model');
		$data['ledger_transaction_records'] = $this->ledger_transaction_model->get_records_with_dates_with_interest_debit($ledger_id, $data['from'], $data['to']);
		$this->load->view('excel_reports/export_individual_ledger_details', $data);
	}

	//Stock Statement

	function stock_statement()
	{

		$this->load->model('report_model/report_model');

		$data['record_stock_list'] = $this->report_model->get_stock_statement();

		$data['main_content'] = 'reports/list_stock_statement';

		$this->load->view('includes/template', $data);
	}

	function view_occupier_registration()
	{
		$data['title'] = "Report-Registration Date Wise Occupiers List";
		$data['to'] = date('Y-m-d');
		$data['corporation_id'] = "";
		$data['cust_code'] = "";
		$data['occu_schema_id'] = "";
		$data['beds_count_from'] = "";
		$data['beds_count_to'] = "";
		$data['occupier_id'] = "";
		$data['occupier_display_name'] = "";
		$data['sorto'] = "";
		$data['direct'] = "";
		$data['discontinue_status'] = "";
		$data['show'] = "";
		$data['occu_ward'] = "";
		$data['mpcb_zone'] = "";
		$data['zone'] = "";
		$data['city'] = "";
		$data['occu_location_id'] = "";
		$data['division_id'] = "";
		$data['category'] = "";
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();

		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = $data['temp']->from_date;
		$this->load->model('report_model/report_model');
		$data['record_occu_list'] = array();
		$data['main_content'] = 'reports/occupier_listing/list_occupier_registration';
		$this->load->view('includes/template', $data);
	}

	function get_occupier_registration()
	{
		$data['title'] = "Report-Registration Date Wise Occupiers List";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['beds_count_from'] = $this->input->post('beds_count_from');
		$data['beds_count_to'] = $this->input->post('beds_count_to');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['cust_code'] = $this->input->post('cust_code');
		$data['sorto'] = $this->input->post('sorto');
		$data['direct'] = $this->input->post('direct');
		$data['discontinue_status'] = $this->input->post('discontinue_status');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['show'] = 0;
		$data['occupier_display_name'] = "";
		if ($this->input->post('occupier_id') != '') {
			$this->load->model('occupier/occupier_model');
			$temp['occupier_display_name'] = $this->occupier_model->get_occupier_diplay_name($data['occupier_id']);
			$data['occupier_display_name'] = $temp['occupier_display_name']->cust_code . ' ' . $temp['occupier_display_name']->occu_name;
		}
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();

		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('report_model/report_model');
		$data['record_occu_list'] = $this->report_model->get_details_occupier_reg_datewise();
		$data['main_content'] = 'reports/occupier_listing/list_occupier_registration';
		$this->load->view('includes/template', $data);
	}

	function print_occupier_registration()
	{
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['category'] = $this->input->post('category');
		$data['division'] = $this->input->post('division');
		$data['beds_count_from'] = $this->input->post('beds_count_from');
		$data['beds_count_to'] = $this->input->post('beds_count_to');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['cust_code'] = $this->input->post('cust_code');
		$data['sorto'] = $this->input->post('sorto');
		$data['discontinue_status'] = $this->input->post('discontinue_status');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['occupier_display_name'] = "";
		if ($this->input->post('occupier_id') != '') {
			$this->load->model('occupier/occupier_model');
			$temp['occupier_display_name'] = $this->occupier_model->get_occupier_diplay_name($data['occupier_id']);
			$data['occupier_display_name'] = $temp['occupier_display_name']->cust_code . ' ' . $temp['occupier_display_name']->occu_name;
		}
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');
		$data['record_occu_list'] = $this->report_model->get_details_occupier_reg_datewise();
		$this->load->view('prints/print_list_occupier_registration', $data);
	}

	function export_occupier_registration()

	{

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['category'] = $this->input->post('category');
		$data['division'] = $this->input->post('division');
		$data['beds_count_from'] = $this->input->post('beds_count_from');
		$data['beds_count_to'] = $this->input->post('beds_count_to');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['cust_code'] = $this->input->post('cust_code');
		$data['sorto'] = $this->input->post('sorto');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['discontinue_status'] = $this->input->post('discontinue_status');
		$data['occupier_display_name'] = "";

		if ($this->input->post('occupier_id') != '') {

			$this->load->model('occupier/occupier_model');

			$temp['occupier_display_name'] = $this->occupier_model->get_occupier_diplay_name($data['occupier_id']);

			$data['occupier_display_name'] = $temp['occupier_display_name']->cust_code . ' ' . $temp['occupier_display_name']->occu_name;
		}

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');

		$data['record_occu_list'] = $this->report_model->get_details_occupier_reg_datewise();
		$this->load->view('excel_reports/export_list_occupier_registration', $data);
	}

	function export_occupier_registration_list()
	{

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['category'] = $this->input->post('category');
		$data['division'] = $this->input->post('division');
		$data['beds_count_from'] = $this->input->post('beds_count_from');
		$data['beds_count_to'] = $this->input->post('beds_count_to');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['cust_code'] = $this->input->post('cust_code');
		$data['sorto'] = $this->input->post('sorto');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['occupier_display_name'] = "";
		if ($this->input->post('occupier_id') != '') {
			$this->load->model('occupier/occupier_model');
			$temp['occupier_display_name'] = $this->occupier_model->get_occupier_diplay_name($data['occupier_id']);
			$data['occupier_display_name'] = $temp['occupier_display_name']->cust_code . ' ' . $temp['occupier_display_name']->occu_name;
		}

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');
		$data['record_occu_list'] = $this->report_model->get_details_occupier_reg_datewise();
		$this->load->view('excel_reports/export_occupier_registration_list', $data);
	}


	////////////////////////////////Vehical////////////////////////////////
	function view_vehicle()
	{
		$data['title'] = "Report-Vehicle Master";
		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records'] = $this->vehicle_model->get_records();
		$data['main_content'] = 'vehicle/view_vehicle';
		$this->load->view('includes/template', $data);
	}

	function print_vehicle()
	{
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records'] = $this->vehicle_model->get_records();
		$this->load->view('prints/print_vehicle', $data);
	}

	/////////////////////Driver//////////////////////

	function view_driver()
	{
		$data['title'] = "Report-Driver";
		$this->load->model('vehicle/vehicle_model');
		$data['driver_records'] = $this->vehicle_model->get_driver_records();
		$data['main_content'] = 'vehicle/view_driver';
		$this->load->view('includes/template', $data);
	}

	function print_driver()
	{
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('vehicle/vehicle_model');
		$data['driver_records'] = $this->vehicle_model->get_driver_records();
		$this->load->view('prints/print_driver', $data);
	}

	function sale_statement()
	{
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');
		$data['record_sales'] = $this->report_model->get_sale_statement();
		$data['main_content'] = 'reports/view_sale_statement';
		$this->load->view('includes/template', $data);
	}

	function get_sale_statement()
	{
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');
		$data['record_sales'] = $this->report_model->get_sale_statement_result();
		$data['main_content'] = 'reports/view_sale_statement';
		$this->load->view('includes/template', $data);
	}

	/*******************Start of Abhijit Shelar****************/

	/////////////////////////////////Beds History Start////////////////////////////////

	function view_beds_history()
	{
		$data['title'] = "Report-Bed History";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['division_id'] = "";
		$data['occupier_id'] = "";
		$data['from'] = date('d-m-Y');
		$data['to'] = date('d-m-Y');
		//	$data['cust_code']="";
		$data['show'] = "";
		//	$data['direct']="";
		$data['occupier_display_name'] = "";

		$data['category'] = "";
		$data['occu_ward'] = "";
		$data['undertaking'] = "";
		$data['category_group'] = "";
		$data['zone'] = "";
		$data['mpcb_zone'] = "";
		$data['city'] = "";
		$data['occu_area'] = "";

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();


		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$data['main_content'] = 'reports/occupier_listing/view_beds_history';
		$this->load->view('includes/template', $data);
	}

	function get_beds_history()
	{

		$data['title'] = "Report-Bed History";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$data['division_id'] = $this->input->post('division');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['category_group'] = $this->input->post('category_group');
		$data['zone'] = $this->input->post('zone');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['city'] = $this->input->post('city');
		$data['occu_area'] = $this->input->post('city');
		$data['category'] = $this->input->post('category');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();

		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();


		//	$data['cust_code']=$this->input->post('cust_code');

		$this->load->model('division/pmc_division_model');

		//	$data['direct']=$this->input->post('direct');

		$data['show'] = 0;

		$data['occupier_display_name'] = "";
		if ($this->input->post('occupier_id') != '') {
			$this->load->model('occupier/occupier_model');
			$temp['occupier_display_name'] = $this->occupier_model->get_occupier_diplay_name($data['occupier_id']);
			//	$data['occupier_display_name'] = $temp['occupier_display_name']->cust_code .' '.$temp['occupier_display_name']->occu_name;
		}

		$this->load->model('report_model/report_model');
		$data['pmc_divison_records'] = $this->report_model->get_division_change();

		$this->load->model('occupier/occupier_beds_model');
		// $data['records']=$this->occupier_beds_model->get_records($data['occupier_id'],$data['division_id']);
		$data['records'] = $this->occupier_beds_model->get_records($data['occupier_id']);

		$data['main_content'] = 'reports/occupier_listing/view_beds_history';
		$this->load->view('includes/template', $data);
	}

	function print_beds_history()
	{
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		//	$data['cust_code']=$this->input->post('cust_code');
		$this->load->model('division/pmc_division_model');
		//	$data['direct']=$this->input->post('direct');
		$data['show'] = 0;
		$data['occupier_display_name'] = "";

		$data['division_id'] = $this->input->post('division');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['category_group'] = $this->input->post('category_group');
		$data['zone'] = $this->input->post('zone');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['city'] = $this->input->post('city');
		$data['occu_area'] = $this->input->post('city');
		$data['category'] = $this->input->post('category');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		if ($this->input->post('occupier_id') != '') {
			$this->load->model('occupier/occupier_model');
			$temp['occupier_display_name'] = $this->occupier_model->get_occupier_diplay_name($data['occupier_id']);
			//	$data['occupier_display_name'] = $temp['occupier_display_name']->cust_code .' '.$temp['occupier_display_name']->occu_name;
		}
		$this->load->model('occupier/occupier_beds_model');
		$data['records'] = $this->occupier_beds_model->get_records($data['occupier_id'], $data['division_id']);
		$this->load->view('prints/print_beds_history', $data);
	}

	function export_beds_history()
	{
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['cust_code'] = $this->input->post('cust_code');
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$data['occupier_display_name'] = "";
		$data['division_id'] = $this->input->post('division');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['category_group'] = $this->input->post('category_group');
		$data['zone'] = $this->input->post('zone');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['city'] = $this->input->post('city');
		$data['occu_area'] = $this->input->post('city');
		$data['category'] = $this->input->post('category');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		if ($this->input->post('occupier_id') != '') {
			$this->load->model('occupier/occupier_model');
			$temp['occupier_display_name'] = $this->occupier_model->get_occupier_diplay_name($data['occupier_id']);
			//	$data['occupier_display_name'] = $temp['occupier_display_name']->cust_code .' '.$temp['occupier_display_name']->occu_name;
		}
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$this->load->model('occupier/occupier_beds_model');
		$data['records'] = $this->occupier_beds_model->get_records($data['occupier_id'], $data['division']);
		$this->load->view('excel_reports/export_beds_history', $data);
	}

	function view_occupier_summary_count()
	{
		$data['title'] = "Report-Occupier Summary Count";
		$data['from'] = date('d-m-Y');

		$data['undertaking'] = "";
		$data['zone'] = "";
		$data['mpcb_zone'] = "";
		$data['city'] = "";
		$data['occu_ward'] = "";
		$data['occu_location_id'] = "";
		$data['division_id'] = "";
		$data['covid_type'] = "";

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_sub_category_records_sort_by_order();
		$this->load->model('occupier/occupier_model');
		$data['records'] = $this->occupier_model->get_occupier_summary_count();
		$data['main_content'] = 'reports/occupier_listing/view_occupier_summary_count';
		$this->load->view('includes/template', $data);
	}

	function get_occupier_summary_count()
	{
		$data['title'] = "Report-Occupier Summary Count";
		$data['from'] = $this->input->post('from');

		$data['division_id'] = $this->input->post('division');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['zone'] = $this->input->post('zone');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['city'] = $this->input->post('city');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['covid_type'] = $this->input->post('covid_type');

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('occupier/occupier_model');
		$data['records'] = $this->occupier_model->get_occupier_summary_count();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_sub_category_records_sort_by_order();
		$data['main_content'] = 'reports/occupier_listing/view_occupier_summary_count';
		$this->load->view('includes/template', $data);
	}

	//function print_occupier_summary_count() {
	//	$this->load->model('report_model/report_model');
	//	$data['print_company_name']=$this->report_model->get_company_details_print();
	//	$data['from'] =$this->input->post('from');
	//	$this->load->model('occupier/occupier_model');
	//	$data['records_summary']=$this->occupier_model->get_occupier_summary_count();
	//	$this->load->view('prints/print_occupier_summary_count', $data);
	//}

	function print_occupier_summary_count()
	{

		// $data['from'] =$this->uri->segment('3');
		$data['from'] = $this->input->post('from');
		$data['division_id'] = $this->input->post('division');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['zone'] = $this->input->post('zone');
		$data['covid_type'] = $this->input->post('covid_type');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['city'] = $this->input->post('city');
		$data['undertaking'] = $this->input->post('undertaking');

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('occupier/occupier_model');

		$data['records'] = $this->occupier_model->get_occupier_summary_count();
		$this->load->model('report_model/report_model');

		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_sub_category_records_sort_by_order();

		$this->load->view('prints/print_occupier_summary_count', $data);
	}

	function export_occupier_summary_count()
	{
		/*	$this->load->model('report_model/report_model');
	$data['print_company_name']=$this->report_model->get_company_details_print();
	$data['from'] =$this->input->post('from');
	$this->load->model('occupier/occupier_model');
	$data['records']=$this->occupier_model->get_occupier_summary_count();
	 */
		$data['from'] = $this->input->post('from');
		$data['division_id'] = $this->input->post('division');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['zone'] = $this->input->post('zone');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['city'] = $this->input->post('city');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['covid_type'] = $this->input->post('covid_type');

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('occupier/occupier_model');

		$data['records'] = $this->occupier_model->get_occupier_summary_count();
		$this->load->model('report_model/report_model');

		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_sub_category_records_sort_by_order();
		$this->load->view('excel_reports/export_occupier_summary_count', $data);
	}

	//////////////////////Billing Schema//////////////////////////

	function view_billing_schema()
	{
		$data['title'] = "Report-Billing Schema";
		$data['schema_id'] = "";
		$data['occu_ward'] = "";
		$data['mpcb_zone'] = "";
		$data['zone'] = "";
		$data['city'] = "";
		$data['occu_location_id'] = "";
		$data['division_id'] = "";
		$data['category'] = "";
		$data['vehicle_frequency'] = "";
		$data['undertaking'] = "";
		$data['occu_route_id'] = "";
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		// $this->load->model('division/pmc_division_model');
		// $data['pmc_divison_records']=$this->pmc_division_model->get_records();
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();

		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);

		$this->load->model('category/schema_model');
		$data['records'] = array();
		$data['show'] = 1;
		// $this->load->model('category/category_model');
		// $data['category_records']=$this->category_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$data['main_content'] = 'category/view_billing_schema';
		$this->load->view('includes/template', $data);
	}

	function get_billing_schema()
	{
		$data['title'] = "Report-Billing Schema";


		$data['schema_id'] = "";

		$data['show'] = 1;
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		// $data['division_id']=$this->input->post('division');
		$data['division_id'] = $this->input->post('division_id');

		$data['category'] = $this->input->post('category');
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		$data['vehicle_frequency'] = $this->input->post('vehicle_frequency');
		$data['undertaking'] = $this->input->post('undertaking');
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		// $this->load->model('division/pmc_division_model');
		// $data['pmc_divison_records']=$this->pmc_division_model->get_records();
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);

		$this->load->model('category/schema_model');
		$data['records'] = $this->schema_model->get_records_with_cat_division();
		$data['main_content'] = 'category/view_billing_schema';
		$this->load->view('includes/template', $data);
	}

	function print_billing_schema()
	{
		$data['schema_id'] = $this->input->post('schema_id');
		$data['division_id'] = $this->input->post('division_id');
		$data['category'] = $this->input->post('category');
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$schema_id = $this->input->post('schema_id');
		$this->load->model('category/schema_model');
		if ($schema_id == "")
			$data['records'] = $this->schema_model->get_records_with_cat_division();
		else
			$data['records'] = $this->schema_model->get_history_with_cat_division($schema_id);
		$this->load->view('prints/print_billing_schema', $data);
	}

	function export_billing_schema()
	{
		$data['schema_id'] = $this->input->post('schema_id');
		$data['division_id'] = $this->input->post('division_id');
		$data['category'] = $this->input->post('category');
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$schema_id = $this->input->post('schema_id');
		$this->load->model('category/schema_model');
		if ($schema_id == "")
			$data['records'] = $this->schema_model->get_records_with_cat_division();
		else
			$data['records'] = $this->schema_model->get_history_with_cat_division($schema_id);
		$this->load->view('excel_reports/export_billing_schema', $data);
	}


	//////////////////////////////////////////Defaulters Start///////////////////////////////////////////////

	function list_of_defaulters() // in use
	{
		$data['title'] = "List of Defaulters";
		$data['days'] = '';
		$data['from'] = date('Y-m-d');
		$data['to'] = date('Y-m-d');
		$data['division_id'] = '';
		$data['category'] = '';
		$data['direct'] = '';
		$data['show'] = '';
		$data['waste_types'] = "";
		$data['min_days'] = '';
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$data['main_content'] = 'reports/account/list_of_defaulters.php';
		$this->load->view('includes/template', $data);
	}

	function get_list_of_defaulters()
	{
		$data['title'] = "List of Defaulters";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['days'] = $this->input->post('days');
		$data['show'] = '';
		$data['division_id'] = $this->input->post('division_id');
		$data['category'] = $this->input->post('category');
		$data['direct'] = $this->input->post('direct');
		$data['waste_types'] = $this->input->post('waste_types');
		$data['min_days'] = $this->input->post('min_days');
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/Report_model');
		$data['records'] = $this->Report_model->get_list_of_defaulters();
		$data['main_content'] = 'reports/account/list_of_defaulters.php';
		$this->load->view('includes/template', $data);
	}

	function export_list_of_defaulters()
	{
		$data['title'] = "List of Defaulters";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['days'] = $this->input->post('days');
		$data['show'] = '';
		$data['division_id'] = $this->input->post('division_id');
		$data['category'] = $this->input->post('category');
		$data['direct'] = $this->input->post('direct');
		$data['waste_types'] = $this->input->post('waste_types');
		$data['min_days'] = $this->input->post('min_days');
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/Report_model');
		$data['records'] = $this->Report_model->get_list_of_defaulters();
		$this->load->view('excel_reports/export_list_of_defaulters', $data);
	}

	function print_list_of_defaulters()
	{
		$data['title'] = "List of Defaulters";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['days'] = $this->input->post('days');
		$data['show'] = '';
		$data['division_id'] = $this->input->post('division_id');
		$data['category'] = $this->input->post('category');
		$data['direct'] = $this->input->post('direct');
		$data['waste_types'] = $this->input->post('waste_types');
		$data['min_days'] = $this->input->post('min_days');
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/Report_model');
		$data['records'] = $this->Report_model->get_list_of_defaulters();
		$this->load->view('prints/print_list_of_defaulters', $data);
	}


	/////////////////////////////////////////////////////////////////////////////////////////////////////////////////

	//////////////////////////////////Payment Defaulters Start////////////////////////////////////////////

	function payment_defaulters_details()

	{
		$data['title'] = "Payment Defaulters Details";
		$data['from'] = date('Y-m-d');
		$data['division_id'] = "";
		$data['direct'] = "";
		$data['occu_schema_id'] = "";
		$data['category'] = "";
		$data['show'] = 1;
		$data['occu_ward'] = "";
		$data['location_types'] = "";
		$data['max_days'] = "";
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		// $data['records']=array();
		$data['main_content'] = 'reports/account/view_payment_defaulters_details';
		$this->load->view('includes/template', $data);
	}

	function print_payment_defaulters_details()
	{
		$data['show'] = '';
		$data['from'] = $this->input->post('from');
		$data['division_id'] = $this->input->post('division_id');
		$data['direct'] = $this->input->post('direct');
		$data['category'] = $this->input->post('category');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['location_types'] = $this->input->post('location_types');
		$data['max_days'] = $this->input->post('max_days');
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('report_model/Report_model');
		$data['records'] = $this->Report_model->get_payment_defaulters();
		$this->load->view('prints/print_payment_defaulters_details', $data);
	}

	function get_payment_defaulters_details()
	{
		$data['title'] = "Payment Defaulters Details";
		$data['show'] = '';
		$data['from'] = $this->input->post('from');
		$data['division_id'] = $this->input->post('division_id');
		$data['direct'] = $this->input->post('direct');
		$data['category'] = $this->input->post('category');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['location_types'] = $this->input->post('location_types');
		$data['max_days'] = $this->input->post('max_days');
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('report_model/Report_model');
		$data['records'] = $this->Report_model->get_payment_defaulters();
		$data['main_content'] = 'others/view_payment_defaulters_details';
		$this->load->view('includes/template', $data);
	}

	//////////////////////////////////Payment Defaulters End////////////////////////////////////////////

	//////////////////  Account Report Start/////////////////////////////
	function view_cheque_return()
	{
		$data['title'] = "Report-Cheque Return Statement";
		$data['from'] = date('d-m-Y');
		$data['to'] = date('d-m-Y');
		$data['show'] = "";
		$data['direct'] = "";
		// $data['division_id']="";
		$data['category_id'] = "";
		$data['occu_ward'] = "";
		$data['mpcb_zone'] = "";
		$data['zone'] = "";
		$data['city'] = "";
		$data['occu_location_id'] = "";
		$data['division_id'] = "";

		$data['occupier_id'] = "";
		$data['cancel_inv'] = "1";
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();

		$this->load->model('accounts/debit_note');
		$data['sandray_ledger_records'] = $this->debit_note->get_gen_ledger_records();
		// $this->load->model('division/pmc_division_model');
		// $data['division_records'] =$this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from_date'] = date('d-m-Y', strtotime($data['temp']->from_date));
		$this->load->model('occupier/occupier_model');
		$data['records'] = $this->occupier_model->get_cheque_return();
		$data['main_content'] = 'reports/account/list_occupier_cheque_returns';
		$this->load->view('includes/template', $data);
	}

	function get_cheque_return()
	{
		$data['title'] = "Report-Cheque Return Statement";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['from_date'] = $this->input->post('from');
		// $data['division_id']=$this->input->post('division_id');
		$data['category_id'] = $this->input->post('category_id');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['cancel_inv'] = $this->input->post('cancel_inv');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');

		$this->load->model('accounts/debit_note');
		$data['sandray_ledger_records'] = $this->debit_note->get_gen_ledger_records();

		// $this->load->model('division/pmc_division_model');
		// $data['division_records'] =$this->pmc_division_model->get_records();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();

		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();

		$this->load->model('occupier/occupier_model');
		$data['records'] = $this->occupier_model->get_cheque_return();

		$data['main_content'] = 'reports/account/list_occupier_cheque_returns';
		$this->load->view('includes/template', $data);
	}
	function print_cheque_return()
	{
		$data['title'] = "Report-Debit Note Statement";
		$data['to'] = $this->input->post('to');
		$data['from'] = $this->input->post('from');
		// $data['division_id']=$this->input->post('division_id');
		$data['category_id'] = $this->input->post('category_id');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['zone_id'] = $this->input->post('zone_id');
		$data['cancel_inv'] = $this->input->post('cancel_inv');

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('accounts/debit_note');
		$data['sandray_ledger_records'] = $this->debit_note->get_gen_ledger_records();

		// $this->load->model('division/pmc_division_model');
		// $data['division_records'] =$this->pmc_division_model->get_records();

		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$data['zone_list'] = $this->category_model->get_zone_list();

		$this->load->model('occupier/occupier_model');
		$data['records'] = $this->occupier_model->get_cheque_return();

		$this->load->view('prints/print_occupier_cheque_returns', $data);
	}

	function export_cheque_return()
	{
		$data['title'] = "Report-Debit Note Statement";
		$data['to'] = $this->input->post('to');
		$data['from'] = $this->input->post('from');
		// $data['division_id']=$this->input->post('division_id');
		$data['category_id'] = $this->input->post('category_id');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['zone_id'] = $this->input->post('zone_id');
		$data['cancel_inv'] = $this->input->post('cancel_inv');

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('accounts/debit_note');
		$data['sandray_ledger_records'] = $this->debit_note->get_gen_ledger_records();

		// $this->load->model('division/pmc_division_model');
		// $data['division_records'] =$this->pmc_division_model->get_records();

		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$data['zone_list'] = $this->category_model->get_zone_list();

		$this->load->model('occupier/occupier_model');
		$data['records'] = $this->occupier_model->get_cheque_return();

		$this->load->view('excel_reports/export_occupier_cheque_returns', $data);
	}
	function view_receipt_register_details()
	{
		$data['title'] = "Report-Receipt Register Statement";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$data['to'] = date('d-m-Y');
		$data['period'] = '';
		$data['city'] = "";
		$data['category_id'] = "";
		$data['occupier_id'] = "";
		$data['cash'] = "";
		$data['cheque'] = "";
		$data['other'] = "";
		$data['cancel'] = 0;
		$data['zone'] = '';
		$data['occu_location_id'] = "";
		$data['mpcb_zone'] = "";
		$data['occu_ward'] = "";
		$data['occu_area'] = "";
		$data['division_id'] = "";
		$data['category_group'] = "";
		$data['undertaking'] = "";

		$data['ledger_type'] = 3;
		$data['date_filter'] = 1;
		$data['covid_receipt'] = 1;
		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_area_model');
		$data['area_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('occupier/occupier_model');
		$data['records'] = $this->occupier_model->get_receipt_register_with_dates();
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));
		$data['main_content'] = 'reports/account/list_occupier_receipt_register';
		$this->load->view('includes/template', $data);
	}

	function get_receipt_register_details()
	{
		$data['title'] = "Report-Receipt Register Statement";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['occupier_id'] = $this->input->post('occupier_id');

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['cash'] = $this->input->post('cash');
		$data['cheque'] = $this->input->post('cheque');
		$data['other'] = $this->input->post('other');
		$data['cancel'] = $this->input->post('cancel');
		// $data['occu_location_id']="";
		// $data['mpcb_zone']="";
		// $data['occu_ward']="";
		// $data['occu_area']="";
		// $data['occu_location_id']="";
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone_id');

		$data['city'] = $this->input->post('city_id');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['undertaking'] = $this->input->post('undertaking');

		$data['bagreceipt'] = $this->input->post('bagreceipt');
		$data['division_id'] = $this->input->post('division_id');
		$data['category_id'] = $this->input->post('category_id');
		$data['zone'] = $this->input->post('zone_id');
		$data['period'] = $this->input->post('period');
		$data['ledger_type'] = $this->input->post('ledger_type');
		$data['covid_receipt'] = $this->input->post('covid_receipt');
		$data['date_filter'] = $this->input->post('date_filter');
		$data['category_group'] = $this->input->post('category_group');
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_area_model');
		$data['area_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		foreach ($data['print_company_name'] as $row) {
			$data['unique_code'] = $row->state_code . $row->operator_code;
		}

		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		// $data['category_records']=$this->category_model->get_records_sort_by_order();
		$data['category_records'] = $this->category_model->get_records();

		$this->load->model('occupier/occupier_model');

		$data['records'] = $this->occupier_model->get_receipt_register_with_dates();
		$data['main_content'] = 'reports/account/list_occupier_receipt_register';
		$this->load->view('includes/template', $data);
	}


	function print_receipt_register_details()
	{
		$data['title'] = "Report-Receipt Register Statement";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['cash'] = $this->input->post('cash');
		$data['cheque'] = $this->input->post('cheque');
		$data['other'] = $this->input->post('other');
		$data['cancel'] = $this->input->post('cancel');
		$data['bagreceipt'] = $this->input->post('bagreceipt');
		$data['division_id'] = $this->input->post('division_id');
		$data['category_id'] = $this->input->post('category_id');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone_id'] = $this->input->post('zone_id');
		$data['city'] = $this->input->post('city_id');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$data['category_group'] = $this->input->post('category_group');
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();
		$data['undertaking'] = $this->input->post('undertaking');

		$data['date_filter'] = $this->input->post('date_filter');
		$data['ledger_type'] = $this->input->post('ledger_type');
		$data['covid_receipt'] = $this->input->post('covid_receipt');
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();

		$data['period'] = $this->input->post('period');
		$data['occupier_display_name'] = "";
		$data['show'] = "";
		$data['direct'] = $this->input->post('direct');
		if ($this->input->post('occupier_id') != '') {
			$this->load->model('occupier/occupier_model');
			$temp['occupier_display_name'] = $this->occupier_model->get_occupier_diplay_name($data['occupier_id']);
			//$data['occupier_display_name'] = $temp['occupier_display_name']->cust_code .' '.$temp['occupier_display_name']->occu_name;
		}
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		foreach ($data['print_company_name'] as $row) {
			$data['unique_code'] = $row->state_code . $row->operator_code;
		}
		$this->load->model('category/category_model');
		// $data['category_records']=$this->category_model->get_records_sort_by_order();
		$data['category_records'] = $this->category_model->get_records();

		$data['zone_list'] = $this->category_model->get_zone_list();
		$this->load->model('occupier/occupier_model');
		$data['records'] = $this->occupier_model->get_receipt_register_with_dates();

		$this->load->view('prints/print_receipt_register_details', $data);
	}


	function export_receipt_register_details()
	{
		$data['title'] = "Report-Receipt Register Statement";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['cash'] = $this->input->post('cash');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$data['category_group'] = $this->input->post('category_group');
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();
		$data['undertaking'] = $this->input->post('undertaking');

		$data['cheque'] = $this->input->post('cheque');
		$data['other'] = $this->input->post('other');
		$data['cancel'] = $this->input->post('cancel');
		$data['bagreceipt'] = $this->input->post('bagreceipt');
		$data['division_id'] = $this->input->post('division_id');
		$data['category_id'] = $this->input->post('category_id');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone_id'] = $this->input->post('zone_id');
		$data['city'] = $this->input->post('city_id');
		$data['date_filter'] = $this->input->post('date_filter');
		$data['ledger_type'] = $this->input->post('ledger_type');
		$data['covid_receipt'] = $this->input->post('covid_receipt');
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['period'] = $this->input->post('period');
		$data['occupier_display_name'] = "";
		$data['show'] = "";
		$data['direct'] = $this->input->post('direct');

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();

		if ($this->input->post('occupier_id') != '') {
			$this->load->model('occupier/occupier_model');
			$temp['occupier_display_name'] = $this->occupier_model->get_occupier_diplay_name($data['occupier_id']);
			//$data['occupier_display_name'] = $temp['occupier_display_name']->cust_code .' '.$temp['occupier_display_name']->occu_name;
		}
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		foreach ($data['print_company_name'] as $row) {
			$data['unique_code'] = $row->state_code . $row->operator_code;
		}
		$this->load->model('category/category_model');
		// $data['category_records']=$this->category_model->get_records_sort_by_order();
		$data['category_records'] = $this->category_model->get_records();

		$data['zone_list'] = $this->category_model->get_zone_list();
		$this->load->model('occupier/occupier_model');
		$data['records'] = $this->occupier_model->get_receipt_register_with_dates();

		$this->load->view('excel_reports/export_receipt_register_details', $data);
	}

	/////
	function view_debit_note()
	{
		$data['title'] = "Report-Debit Note Statement";
		$data['to'] = date('d-m-Y');
		// $data['division_id']="";
		// $data['category_id'] ="";
		$data['occupier_id'] = "";
		// $data['zone_id']="";
		$data['cancel_inv'] = 1;
		$data['occu_ward'] = "";
		$data['mpcb_zone'] = "";
		$data['zone'] = "";
		$data['city'] = "";
		$data['occu_location_id'] = "";
		$data['division_id'] = "";
		$data['category'] = "";

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();


		$this->load->model('accounts/debit_note');
		$data['sandray_ledger_records'] = $this->debit_note->get_gen_ledger_records();

		// $this->load->model('division/pmc_division_model');
		// $data['division_records'] =$this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		// $data['category_records']=$this->category_model->get_records_sort_by_order();
		$data['category_records'] = $this->category_model->get_records();

		// $data['zone_list']=$this->category_model->get_zone_list();

		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));

		$this->load->model('occupier/occupier_model');
		$data['records'] = $this->occupier_model->get_debit_notes_with_dates();

		$data['main_content'] = 'reports/account/list_occupier_debit_notes';
		$this->load->view('includes/template', $data);
	}


	function get_debit_note()
	{
		$data['title'] = "Report-Debit Note Statement";
		$data['to'] = $this->input->post('to');
		$data['from'] = $this->input->post('from');
		// $data['division_id']=$this->input->post('division_id');
		// $data['category_id'] =$this->input->post('category_id');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['occupier_display_name'] = "";
		// $data['zone_id']=$this->input->post('zone_id');
		$data['cancel_inv'] = $this->input->post('cancel_inv');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();


		$this->load->model('accounts/debit_note');
		$data['sandray_ledger_records'] = $this->debit_note->get_gen_ledger_records();

		// $this->load->model('division/pmc_division_model');
		// $data['division_records'] =$this->pmc_division_model->get_records();

		$this->load->model('category/category_model');
		// $data['category_records']=$this->category_model->get_records_sort_by_order();
		$data['category_records'] = $this->category_model->get_records();

		// $data['zone_list']=$this->category_model->get_zone_list();

		$this->load->model('occupier/occupier_model');
		$data['records'] = $this->occupier_model->get_debit_notes_with_dates();

		$data['main_content'] = 'reports/account/list_occupier_debit_notes';
		$this->load->view('includes/template', $data);
	}

	function print_debit_note()
	{
		$data['title'] = "Report-Debit Note Statement";
		$data['to'] = $this->input->post('to');
		$data['from'] = $this->input->post('from');
		$data['division_id'] = $this->input->post('division_id');
		$data['category_id'] = $this->input->post('category_id');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['occupier_display_name'] = "";
		$data['zone_id'] = $this->input->post('zone_id');
		$data['cancel_inv'] = $this->input->post('cancel_inv');

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('accounts/debit_note');
		$data['sandray_ledger_records'] = $this->debit_note->get_gen_ledger_records();

		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();

		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$data['zone_list'] = $this->category_model->get_zone_list();

		$this->load->model('occupier/occupier_model');
		$data['records'] = $this->occupier_model->get_debit_notes_with_dates();

		$this->load->view('prints/print_debit_note', $data);
	}

	function export_debit_note()
	{
		$data['title'] = "Report-Debit Note Statement";
		$data['to'] = $this->input->post('to');
		$data['from'] = $this->input->post('from');
		$data['division_id'] = $this->input->post('division_id');
		$data['category_id'] = $this->input->post('category_id');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['occupier_display_name'] = "";
		$data['zone_id'] = $this->input->post('zone_id');
		$data['cancel_inv'] = $this->input->post('cancel_inv');

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('accounts/debit_note');
		$data['sandray_ledger_records'] = $this->debit_note->get_gen_ledger_records();

		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();

		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$data['zone_list'] = $this->category_model->get_zone_list();

		$this->load->model('occupier/occupier_model');
		$data['records'] = $this->occupier_model->get_debit_notes_with_dates();

		$this->load->view('excel_reports/export_debit_note', $data);
	}


	function view_invoice_list_details()
	{
		$data['title'] = "Report-Receipt Register Statement";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['occupier_id'] = "";
		$data['undertaking'] = "";
		$data['rating_id'] = "";
		$data['btype'] = "";

		$data['to'] = date('d-m-Y');
		$data['from'] = date('01-01-Y');
		// $data['division_id']="";
		// $data['category']="";
		// $data['zone']="";
		$data['occu_ward'] = "";
		$data['mpcb_zone'] = "";
		$data['zone'] = "";
		$data['city'] = "";
		$data['occu_location_id'] = "";
		$data['division_id'] = "";
		$data['category'] = "";
		$data['category_group'] = "";
		$data['taxcategory'] = "";

		$data['invoice_type'] = "5";
		$data['cancel_inv'] = 2;
		// $this->load->model('report_model/report_model');
		// $data['pmc_divison_records']=$this->report_model->get_division_change();

		// $this->load->model('category/category_model');
		// $data['category_records']=$this->category_model->get_records_sort_by_order();

		// $this->load->model('pmc_model/pmc_location_model');
		// $data['zone_records'] =$this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$this->load->model('occupier/occupier_model');
		$data['occu_ratings'] = $this->occupier_model->get_occu_ratings();

		$data['records'] = "";

		$data['main_content'] = 'reports/account/list_invoice';
		$this->load->view('includes/template', $data);
	}

	function get_invoice_list_details()
	{
		$data['title'] = "Report-Receipt Register Statement";
		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));
		// $data['division_id'] = $this->input->post('division');
		// $data['category'] = $this->input->post('category');
		// $data['zone'] = $this->input->post('zone');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['category_group'] = $this->input->post('category_group');
		$data['taxcategory'] = $this->input->post('taxcategory');
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['rating_id'] = $this->input->post('rating_id');
		$data['btype'] = $this->input->post('billing_type');

		$data['invoice_type'] = $this->input->post('invoice_type');
		$data['cancel_inv'] = $this->input->post('cancel_inv');
		// $this->load->model('report_model/report_model');
		// $data['pmc_divison_records']=$this->report_model->get_division_change();

		// $this->load->model('category/category_model');
		// $data['category_records']=$this->category_model->get_records_sort_by_order();

		// $this->load->model('pmc_model/pmc_location_model');
		// $data['zone_records'] =$this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$this->load->model('occupier/occupier_model');
		$data['occu_ratings'] = $this->occupier_model->get_occu_ratings();

		$data['records'] = $this->occupier_model->get_invoice_list_with_dates();

		$data['main_content'] = 'reports/account/list_invoice';
		$this->load->view('includes/template', $data);
	}

	function print_invoice_list_details()
	{
		$data['title'] = "Report-Receipt Register Statement";
		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['zone'] = $this->input->post('zone');
		$data['invoice_type'] = $this->input->post('invoice_type');
		$data['cancel_inv'] = $this->input->post('cancel_inv');
		$this->load->model('report_model/report_model');
		$data['pmc_divison_records'] = $this->report_model->get_division_change();
		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');
		$data['taxcategory'] = $this->input->post('taxcategory');
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['rating_id'] = $this->input->post('rating_id');
		$data['city'] = $this->input->post('city');


		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('occupier/occupier_model');
		$data['records'] = $this->occupier_model->get_invoice_list_with_dates();
		$data['occu_ratings'] = $this->occupier_model->get_occu_ratings();

		$this->load->view('prints/print_invoice_list_details', $data);
	}

	function export_invoice_list_details()
	{
		$data['title'] = "Report-Receipt Register Statement";
		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['zone'] = $this->input->post('zone');
		$data['invoice_type'] = $this->input->post('invoice_type');
		$data['cancel_inv'] = $this->input->post('cancel_inv');
		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');
		$data['taxcategory'] = $this->input->post('taxcategory');
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['rating_id'] = $this->input->post('rating_id');
		$data['city'] = $this->input->post('city');


		$this->load->model('report_model/report_model');
		$data['pmc_divison_records'] = $this->report_model->get_division_change();
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('occupier/occupier_model');
		$data['records'] = $this->occupier_model->get_invoice_list_with_dates();
		$data['occu_ratings'] = $this->occupier_model->get_occu_ratings();

		$this->load->view('excel_reports/export_invoice_list_details', $data);
	}

	function export_direct_invoice_list_details()
	{
		$data['title'] = "Report-Receipt Register Statement";
		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['zone'] = $this->input->post('zone');
		$data['invoice_type'] = $this->input->post('invoice_type');
		$data['cancel_inv'] = $this->input->post('cancel_inv');
		$this->load->model('report_model/report_model');
		$data['pmc_divison_records'] = $this->report_model->get_division_change();

		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('occupier/occupier_model');
		$data['records'] = $this->occupier_model->get_direct_invoice_list_with_dates();
		$this->load->view('excel_reports/export_invoice_list_details', $data);
	}

	function view_credit_note()
	{
		$data['title'] = "Report-Credit Note Statement";
		$data['from'] = "";
		// $data['from']=date('Y-m-d');
		$data['to'] = date('d-m-Y');
		// $data['division_id']="";
		// $data['category_id'] ="";
		$data['occupier_id'] = "";
		// $data['zone_id']="";
		$data['cancel_inv'] = 1;
		$data['occu_ward'] = "";
		$data['mpcb_zone'] = "";
		$data['zone'] = "";
		$data['city'] = "";
		$data['occu_location_id'] = "";
		$data['division_id'] = "";
		$data['category'] = "";
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();

		$this->load->model('accounts/debit_note');
		$data['sandray_ledger_records'] = $this->debit_note->get_gen_ledger_records();
		// $this->load->model('division/pmc_division_model');
		// $data['division_records'] =$this->pmc_division_model->get_records();
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));
		// $this->load->model('category/category_model');
		// $data['category_records']=$this->category_model->get_records_sort_by_order();
		// $data['zone_list']=$this->category_model->get_zone_list();
		$this->load->model('occupier/occupier_model');
		$data['records'] = $this->occupier_model->get_credit_notes_with_dates();
		$data['main_content'] = 'reports/account/list_occupier_credit_notes';
		$this->load->view('includes/template', $data);
	}

	function get_credit_note()
	{
		$data['title'] = "Report-Credit Note Statement";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['from_date'] = $this->input->post('from');

		// $data['division_id']=$this->input->post('division_id');
		// $data['category_id'] =$this->input->post('category_id');
		$data['occupier_id'] = $this->input->post('occupier_id');
		// $data['zone_id']= $this->input->post('zone_id');
		$data['cancel_inv'] = $this->input->post('cancel_inv');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();

		$this->load->model('accounts/debit_note');
		$data['sandray_ledger_records'] = $this->debit_note->get_gen_ledger_records();
		// $this->load->model('division/pmc_division_model');
		// $data['division_records'] =$this->pmc_division_model->get_records();
		// $this->load->model('category/category_model');
		// $data['category_records']=$this->category_model->get_records_sort_by_order();
		// $data['zone_list']=$this->category_model->get_zone_list();
		$this->load->model('occupier/occupier_model');
		$data['records'] = $this->occupier_model->get_credit_notes_with_dates();
		$data['main_content'] = 'reports/account/list_occupier_credit_notes';
		$this->load->view('includes/template', $data);
	}

	function print_credit_note()
	{
		$data['title'] = "Report-Credit Note Statement";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['from_date'] = $this->input->post('from');

		$data['division_id'] = $this->input->post('division_id');
		$data['category_id'] = $this->input->post('category_id');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['zone_id'] = $this->input->post('zone_id');
		$data['cancel_inv'] = $this->input->post('cancel_inv');

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('accounts/debit_note');
		$data['sandray_ledger_records'] = $this->debit_note->get_gen_ledger_records();
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$data['zone_list'] = $this->category_model->get_zone_list();
		$this->load->model('occupier/occupier_model');
		$data['records'] = $this->occupier_model->get_credit_notes_with_dates();

		$this->load->view('prints/print_credit_note', $data);
	}

	function export_credit_note()
	{
		$data['title'] = "Report-Credit Note Statement";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['from_date'] = $this->input->post('from');

		$data['division_id'] = $this->input->post('division_id');
		$data['category_id'] = $this->input->post('category_id');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['zone_id'] = $this->input->post('zone_id');
		$data['cancel_inv'] = $this->input->post('cancel_inv');

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('accounts/debit_note');
		$data['sandray_ledger_records'] = $this->debit_note->get_gen_ledger_records();
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$data['zone_list'] = $this->category_model->get_zone_list();
		$this->load->model('occupier/occupier_model');
		$data['records'] = $this->occupier_model->get_credit_notes_with_dates();

		$this->load->view('excel_reports/export_credit_note', $data);
	}

	//security deposit with pespl
	function view_security_deposit_pespl()
	{
		$data['type'] = 'Security Deposit';
		$data['from'] = "";
		$data['to'] = date('d-m-Y');
		// $data['division_id']="";
		// $data['category_id'] ="";
		$data['occupier_id'] = "";
		$data['occu_ward'] = "";
		$data['mpcb_zone'] = "";
		$data['zone'] = "";
		$data['city'] = "";
		$data['occu_location_id'] = "";
		$data['division_id'] = "";
		$data['category'] = "";

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();

		$this->load->model('accounts/debit_note');
		$data['sandray_ledger_records'] = $this->debit_note->get_gen_ledger_records();

		// $this->load->model('division/pmc_division_model');
		// $data['division_records'] =$this->pmc_division_model->get_records();

		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));

		// $this->load->model('category/category_model');
		// $data['category_records']=$this->category_model->get_records_sort_by_order();

		$this->load->model('occupier/occupier_model');
		$data['records'] = $this->occupier_model->get_security_deposite_with_dates();
		$data['main_content'] = 'reports/account/list_occupier_security_deposit.php';
		$this->load->view('includes/template', $data);
	}
	function get_security_deposit()
	{
		$data['type'] = 'Security Deposit';
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['from_date'] = $this->input->post('from');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');

		// $data['division_id']=$this->input->post('division_id');
		// $data['category_id'] =$this->input->post('category_id');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();

		$this->load->model('accounts/debit_note');
		$data['sandray_ledger_records'] = $this->debit_note->get_gen_ledger_records();
		// $this->load->model('division/pmc_division_model');
		// $data['division_records'] =$this->pmc_division_model->get_records();
		// $this->load->model('category/category_model');
		// $data['category_records']=$this->category_model->get_records_sort_by_order();
		$this->load->model('occupier/occupier_model');
		$data['records'] = $this->occupier_model->get_security_deposite_with_dates();
		$data['main_content'] = 'reports/account/list_occupier_security_deposit.php';
		$this->load->view('includes/template', $data);
	}


	////////////////////// Account Report End////////////////////////


	function view_barcode_details()
	{
		$this->load->model('category/barcode_model');
		$data['records'] = $this->barcode_model->get_records();
		$data['main_content'] = 'reports/view_all_barcode_details';
		$this->load->view('includes/template', $data);
	}


	function view_security_deposit_pespl_stmt()
	{

		$data['type'] = 'PESPL';
		$data['title'] = "Report-Security Deposit With PESPL";

		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));
		$data['to'] = date('Y-m-d');

		$data['occupier_id'] = '';

		$data['occupier'] = '';

		$data['category_id'] = '';
		$this->load->model('security_deposit/pmc_security_deposit_model');

		$data['category_records'] = $this->pmc_security_deposit_model->get_category_records();

		$data['records'] = array();

		$data['main_content'] = 'reports/account/view_pespl_dep_stmt';

		$this->load->view('includes/template', $data);
	}
	function get_security_deposit_pespl_stmt()

	{

		$data['type'] = 'PESPL';

		$data['title'] = "Report-Security Deposit With PESPL";
		$data['from'] = $this->input->post('from');

		$data['to'] = $this->input->post('to');

		$data['occupier_id'] = $this->input->post('occupier_id');

		$data['occupier'] = $this->input->post('occupier');

		$data['category_id'] = $this->input->post('category_id');
		$this->load->model('security_deposit/pmc_security_deposit_model');

		$data['category_records'] = $this->pmc_security_deposit_model->get_category_records();

		$data['records'] = $this->pmc_security_deposit_model->get_security_deposit_stmt($data['type'], $data['from'], $data['to'], $data['occupier_id'], $data['category_id']);
		$data['main_content'] = 'reports/account/view_pespl_dep_stmt';

		$this->load->view('includes/template', $data);
	}
	function print_security_deposit_pespl()

	{

		$data['type'] = $this->input->post('type');

		$this->load->model('security_deposit/pmc_security_deposit_model');

		$occupier_id = '';

		$data['records'] = $this->pmc_security_deposit_model->get_security_deposit($data['type'], $occupier_id);
		$this->load->view('prints/print_security_deposit_pespl', $data);
	}

	function export_security_deposit_pespl()

	{

		$this->load->model('report_model/report_model');

		$data['depo_records'] = $this->report_model->get_security_deposit_with_pespl();
		$this->load->view('excel_reports/export_security_deposit_pespl', $data);
	}

	function view_direct_sec_deposit()

	{

		$this->load->model('category/barcode_model');

		$data['records'] = $this->barcode_model->get_records();

		$data['main_content'] = 'reports/view_all_barcode_details';

		$this->load->view('includes/template', $data);
	}

	//bags report

	function view_bags_inwards()
	{
		$data['title'] = "Report-Inward Summary (BMW Bags)";
		$this->load->model('supplier/supplier_model');

		$data['supplier_records'] = $this->supplier_model->get_records();

		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();
		$this->load->model('admin/finance_model');

		$data['temp'] = $this->finance_model->get_active_fin_year_descr();

		$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));

		$data['to'] = date('d-m-Y');

		$data['supp_id'] = "";

		$data['bag_id'] = "";
		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bag_purchase_model');

		$data['records'] = array();

		$data['main_content'] = 'reports/bmw_bags/view_bags_inward';
		$this->load->view('includes/template', $data);
	}
	function get_bags_parameter_inward()
	{
		$data['title'] = "Report-Inward Summary (BMW Bags)";
		$this->load->model('supplier/supplier_model');

		$data['supplier_records'] = $this->supplier_model->get_records();
		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$data['from'] = $this->input->post('from');

		$data['to'] = $this->input->post('to');

		$data['bag_id'] = $this->input->post('bag_id');

		$data['supp_id'] = $this->input->post('supp_id');
		$this->load->model('bags/bag_purchase_model');

		$data['records'] = $this->bag_purchase_model->get_bags_record();
		$data['main_content'] = 'reports/bmw_bags/view_bags_inward';
		$this->load->view('includes/template', $data);
	}

	function print_bags_parameter_inward()
	{
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('supplier/supplier_model');
		$data['supplier_records'] = $this->supplier_model->get_records();

		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();
		$data['from'] = $this->input->post('from');

		$data['to'] = $this->input->post('to');

		$data['bag_id'] = $this->input->post('bag_id');

		$data['supp_id'] = $this->input->post('supp_id');
		$this->load->model('bags/bag_purchase_model');

		$data['records'] = $this->bag_purchase_model->get_bags_record();
		$this->load->view('prints/print_bags_parameter_inward', $data);
	}
	function export_bags_parameter_inward()
	{
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('supplier/supplier_model');
		$data['supplier_records'] = $this->supplier_model->get_records();

		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$data['from'] = $this->input->post('from');

		$data['to'] = $this->input->post('to');

		$data['bag_id'] = $this->input->post('bag_id');

		$data['supp_id'] = $this->input->post('supp_id');
		$this->load->model('bags/bag_purchase_model');

		$data['records'] = $this->bag_purchase_model->get_bags_record();

		$this->load->view('excel_reports/export_bags_parameter_inward', $data);
	}
	function view_bags_inwards_details()
	{
		$data['title'] = "Report-Inward Statement Details (BMW Bags)";
		$this->load->model('supplier/supplier_model');

		$data['supplier_records'] = $this->supplier_model->get_records();
		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();
		$this->load->model('admin/finance_model');

		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));

		$data['to'] = date('d-m-Y');
		$data['supp_id'] = "";
		$data['bag_id'] = "";
		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bag_purchase_model');
		$data['records'] = array();
		$data['main_content'] = 'reports/bmw_bags/view_bags_inward_details';
		$this->load->view('includes/template', $data);
	}
	function get_bags_parameter_inward_details()
	{
		$data['title'] = "Report-Inward Statement Details (BMW Bags)";
		$this->load->model('supplier/supplier_model');

		$data['supplier_records'] = $this->supplier_model->get_records();
		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$data['from'] = $this->input->post('from');

		$data['to'] = $this->input->post('to');

		$data['bag_id'] = $this->input->post('bag_id');

		$data['supp_id'] = $this->input->post('supp_id');
		$this->load->model('bags/bag_purchase_model');

		$data['records'] = $this->bag_purchase_model->get_bags_record_details();
		$data['main_content'] = 'reports/bmw_bags/view_bags_inward_details';
		$this->load->view('includes/template', $data);
	}
	function print_bags_parameter_inward_details_BMW_Bags()
	{

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('supplier/supplier_model');
		$data['supplier_records'] = $this->supplier_model->get_records();

		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['bag_id'] = $this->input->post('bag_id');
		$data['supp_id'] = $this->input->post('supp_id');

		$this->load->model('bags/bag_purchase_model');
		$data['records'] = $this->bag_purchase_model->get_bags_record_details();
		$this->load->view('prints/print_bags_parameter_inward_details_BMW_Bags', $data);
	}

	function export_bags_parameter_inward_details_BMW_Bags()
	{
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('supplier/supplier_model');
		$data['supplier_records'] = $this->supplier_model->get_records();

		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['bag_id'] = $this->input->post('bag_id');
		$data['supp_id'] = $this->input->post('supp_id');

		$this->load->model('bags/bag_purchase_model');
		$data['records'] = $this->bag_purchase_model->get_bags_record_details();

		$this->load->view('excel_reports/export_bags_parameter_inward_details_BMW_Bags', $data);
	}
	///////////end Bag Inward Reports /////////////

	function view_sales_statement()
	{
		$data['title'] = "Report-Sales Statement (BMW Bags)";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$this->load->model('supplier/supplier_model');

		$data['supplier_records'] = $this->supplier_model->get_records();

		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();
		$this->load->model('admin/finance_model');

		$data['temp'] = $this->finance_model->get_active_fin_year_descr();

		$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));
		$data['to'] = date('d-m-Y');
		$data['show'] = "";
		$data['cancel'] = "1";
		$data['category'] = "";
		$data['supp_id'] = "";
		$data['bag_id'] = "";
		$data['cash'] = "";
		$data['cheque'] = "";
		$data['credit'] = "";
		$data['other'] = "";
		$data['occu_location_id'] = "";
		$data['occu_area'] = "";
		$data['zone'] = "";
		$data['mpcb_zone'] = "";
		$data['occu_ward'] = "";

		$data['division_id'] = $this->input->post('division_id');

		$data['occu_schema_id'] = $this->input->post('occu_schema_id');

		$data['occupier_id'] = "";

		$data['cust_code'] = $this->input->post('cust_code');

		$this->load->model('pmc_model/pmc_area_model');
		$data['area_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();

		// $data['category_records']=$this->category_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();

		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();

		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bags_purchase_model');
		$data['records1'] = array();
		$data['main_content'] = 'reports/bmw_bags/view_sales_statement';
		$this->load->view('includes/template', $data);
	}
	function get_sales_statement()
	{
		$data['title'] = "Report-Sales Statement (BMW Bags)";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$this->load->model('supplier/supplier_model');
		$data['supplier_records'] = $this->supplier_model->get_records();
		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();
		$data['category'] = $this->input->post('category');
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['division_id'] = $this->input->post('division_id');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['cash'] = $this->input->post('cash');
		$data['cheque'] = $this->input->post('cheque');
		$data['credit'] = $this->input->post('credit');
		$data['other'] = $this->input->post('other');
		$data['cancel'] = $this->input->post('cancel');

		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['cust_code'] = $this->input->post('cust_code');
		$data['bag_id'] = $this->input->post('bag_id');
		$data['supp_id'] = $this->input->post('supp_id');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['occu_area'] = $this->input->post('occu_area');
		$data['zone'] = $this->input->post('zone');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['occu_ward'] = $this->input->post('occu_ward');

		$this->load->model('pmc_model/pmc_area_model');
		$data['area_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();

		// $data['category_records']=$this->category_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bag_purchase_model');
		$data['records1'] = $this->bag_purchase_model->get_sales_record();
		//$data['records']=$this->bag_purchase_model->get_sales_record_extra_barcode();
		$data['main_content'] = 'reports/bmw_bags/view_sales_statement';
		$this->load->view('includes/template', $data);
	}
	function print_sales_statement()
	{
		$data['title'] = "Report-Sales Statement (BMW Bags)";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$this->load->model('supplier/supplier_model');
		$data['supplier_records'] = $this->supplier_model->get_records();
		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();
		$data['category'] = $this->input->post('category');
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['division_id'] = $this->input->post('division_id');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['cash'] = $this->input->post('cash');
		$data['cheque'] = $this->input->post('cheque');
		$data['credit'] = $this->input->post('credit');
		$data['other'] = $this->input->post('other');
		$data['cancel'] = $this->input->post('cancel');

		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['cust_code'] = $this->input->post('cust_code');
		$data['bag_id'] = $this->input->post('bag_id');
		$data['supp_id'] = $this->input->post('supp_id');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['occu_area'] = $this->input->post('occu_area');

		$this->load->model('pmc_model/pmc_area_model');
		$data['area_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('bags/bag_purchase_model');
		$data['records1'] = $this->bag_purchase_model->get_sales_record();

		$this->load->view('prints/print_sales_statement', $data);
	}

	function export_sales_statement_BMW_Bags()
	{
		$data['title'] = "Report-Sales Statement (BMW Bags)";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$this->load->model('supplier/supplier_model');
		$data['supplier_records'] = $this->supplier_model->get_records();
		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();
		$data['category'] = $this->input->post('category');
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['division_id'] = $this->input->post('division_id');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['cash'] = $this->input->post('cash');
		$data['cheque'] = $this->input->post('cheque');
		$data['credit'] = $this->input->post('credit');
		$data['other'] = $this->input->post('other');
		$data['cancel'] = $this->input->post('cancel');

		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['cust_code'] = $this->input->post('cust_code');
		$data['bag_id'] = $this->input->post('bag_id');
		$data['supp_id'] = $this->input->post('supp_id');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['occu_area'] = $this->input->post('occu_area');

		$this->load->model('pmc_model/pmc_area_model');
		$data['area_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('bags/bag_purchase_model');
		$data['records1'] = $this->bag_purchase_model->get_sales_record();

		$this->load->view('excel_reports/export_sales_statement_BMW_Bags', $data);
	}

	function view_sales_statement_bsticker()
	{

		$data['title'] = "Report-Sales Statement (BMW Bags)";

		$this->load->model('supplier/supplier_model');

		$data['supplier_records'] = $this->supplier_model->get_records();

		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();
		$this->load->model('admin/finance_model');

		$data['temp'] = $this->finance_model->get_active_fin_year_descr();

		$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));

		$data['to'] = date('d-m-Y');
		$data['category'] = "";
		$data['supp_id'] = "";
		$data['bag_id'] = "";
		$data['cash'] = "";
		$data['cheque'] = "";
		$data['division_id'] = $this->input->post('division_id');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['occupier_id'] = "";
		$this->load->model('division/pmc_division_model');

		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');

		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();

		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bags_purchase_model');
		$data['records'] = array();
		$data['main_content'] = 'reports/bmw_sticker/view_sale_statement_sticker';
		$this->load->view('includes/template', $data);
	}
	//////

	function get_sales_statement_bsticker()

	{

		$data['title'] = "Report-Sales Statement (BMW Bags)";

		$this->load->model('supplier/supplier_model');

		$data['supplier_records'] = $this->supplier_model->get_records();

		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();
		$data['category'] = $this->input->post('category');

		$data['from'] = $this->input->post('from');

		$data['to'] = $this->input->post('to');

		$data['division_id'] = $this->input->post('division_id');

		$data['occu_schema_id'] = $this->input->post('occu_schema_id');

		$data['cash'] = $this->input->post('cash');

		$data['cheque'] = $this->input->post('cheque');

		$data['show'] = "";

		$data['direct'] = $this->input->post('direct');

		$data['occupier_id'] = $this->input->post('occupier_id');

		$data['cust_code'] = $this->input->post('cust_code');

		$data['occupier_display_name'] = "";

		if ($this->input->post('occupier_id') != '') {

			$this->load->model('occupier/occupier_model');

			$temp['occupier_display_name'] = $this->occupier_model->get_occu_diplay_name($data['occupier_id']);
			foreach ($temp['occupier_display_name'] as $r) {
				$data['occupier_display_name'] = $r->cust_code . ' ' . $r->occu_name;
			}
		}
		$this->load->model('division/pmc_division_model');

		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');

		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();

		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bags_purchase_model');

		$data['records'] = array();
		$this->load->model('bags/bag_purchase_model');

		$data['records1'] = $this->bag_purchase_model->get_sales_record_bsticker();
		$this->load->model('bags/bag_purchase_model');

		$data['records'] = $this->bag_purchase_model->get_sales_record_extra_barcode_bsticker();
		$data['main_content'] = 'reports/bmw_sticker/view_sale_statement_sticker';

		$this->load->view('includes/template', $data);
	}

	function print_view_sales_statement()
	{
		$this->load->model('supplier/supplier_model');

		$data['supplier_records'] = $this->supplier_model->get_records();

		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();
		$data['category'] = $this->input->post('category');

		$data['from'] = $this->input->post('from');

		$data['to'] = $this->input->post('to');

		$data['division_id'] = $this->input->post('division_id');

		$data['occu_schema_id'] = $this->input->post('occu_schema_id');

		$data['cash'] = $this->input->post('cash');

		$data['cheque'] = $this->input->post('cheque');

		$data['occupier_id'] = $this->input->post('occupier_id');

		$data['cust_code'] = $this->input->post('cust_code');
		$this->load->model('division/pmc_division_model');

		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');

		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();

		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bags_purchase_model');


		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('bags/bag_purchase_model');
		$data['records1'] = $this->bag_purchase_model->get_sales_record();
		$this->load->model('bags/bag_purchase_model');
		$data['records'] = $this->bag_purchase_model->get_sales_record_extra_barcode();
		$this->load->view('prints/print_view_sales_statement', $data);
	}
	function export_view_sales_statement()
	{

		$this->load->model('supplier/supplier_model');

		$data['supplier_records'] = $this->supplier_model->get_records();

		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();
		$data['category'] = $this->input->post('category');

		$data['from'] = $this->input->post('from');

		$data['to'] = $this->input->post('to');

		$data['division_id'] = $this->input->post('division_id');

		$data['occu_schema_id'] = $this->input->post('occu_schema_id');

		$data['cash'] = $this->input->post('cash');

		$data['cheque'] = $this->input->post('cheque');

		$data['occupier_id'] = $this->input->post('occupier_id');

		$data['cust_code'] = $this->input->post('cust_code');
		$this->load->model('division/pmc_division_model');

		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');

		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();

		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bags_purchase_model');


		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('bags/bag_purchase_model');
		$data['records1'] = $this->bag_purchase_model->get_sales_record();
		$this->load->model('bags/bag_purchase_model');

		//$data['records']=$this->bag_purchase_model->get_sales_record_extra_barcode();
		$this->load->view('excel_reports/export_sales_statement', $data);
	}

	function view_sales_statement_details()
	{
		$data['title'] = "Report-Sales Statement (BMW Bags)";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$this->load->model('supplier/supplier_model');
		$data['supplier_records'] = $this->supplier_model->get_records();

		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));
		$data['to'] = date('d-m-Y');

		$data['supp_id'] = "";
		$data['bag_id'] = "";
		$data['category'] = "";
		$data['cash'] = "";
		$data['cheque'] = "";
		$data['credit'] = "";
		$data['other'] = "";
		$data['cancel'] = "";
		$data['division_id'] = "";
		$data['occu_schema_id'] = "";
		$data['occupier_id'] = "";
		$data['city_id'] = "";
		$data['occu_location_id'] = "";
		$data['zone'] = "";
		$data['mpcb_zone'] = "";
		$data['occu_ward'] = "";

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();

		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();
		$data['bags_records1'] = $this->bags_master_model->get_selected_bags();
		$this->load->model('category/category_model');
		// $data['category_records']=$this->category_model->get_records_sort_by_order();
		$data['category_records'] = $this->category_model->get_records();

		$this->load->model('bags/bags_purchase_model');
		$data['records'] = array();

		$data['main_content'] = 'reports/bmw_bags/view_sales_statement_details';
		$this->load->view('includes/template', $data);
	}
	function get_sales_statement_details()
	{
		$data['title'] = "Report-Sales Statement (BMW Bags)";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['supp_id'] = "";

		$data['bag_id'] = '';
		if (isset($_POST["bag_id"]))
			$data['bag_id'] = implode(",", $_POST["bag_id"]);

		$data['cash'] = $this->input->post('cash');
		$data['cheque'] = $this->input->post('cheque');
		$data['credit'] = $this->input->post('credit');
		$data['other'] = $this->input->post('other');
		$data['cancel'] = "";
		$data['division_id'] = $this->input->post('division_id');
		$data['category'] = $this->input->post('category');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['city_id'] = $this->input->post('city_id');
		$data['occu_location_id'] = "";
		$data['zone'] = "";
		$data['mpcb_zone'] = "";
		$data['occu_ward'] = "";

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		// $data['category_records']=$this->category_model->get_records_sort_by_order();
		$data['category_records'] = $this->category_model->get_records();

		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();

		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();
		$data['bags_records1'] = $this->bags_master_model->get_selected_bags();
		$this->load->model('bags/bag_purchase_model');
		$data['records1'] = $this->bag_purchase_model->get_sales_record_details();
		$data['main_content'] = 'reports/bmw_bags/view_sales_statement_details';
		$this->load->view('includes/template', $data);
	}
	///	Print and Excel

	function print_general_sales_statement()
	{
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['supp_id'] = "";
		$data['bag_id'] = $this->input->post('bag_id');
		$data['cash'] = $this->input->post('cash');
		$data['cheque'] = $this->input->post('cheque');
		$data['credit'] = $this->input->post('credit');
		$data['other'] = $this->input->post('other');
		$data['cancel'] = "";
		$data['division_id'] = $this->input->post('division_id');
		$data['category'] = $this->input->post('category');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();

		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();
		$data['bags_records1'] = $this->bags_master_model->get_selected_bags();
		$this->load->model('bags/bag_purchase_model');
		$data['records1'] = $this->bag_purchase_model->get_sales_record_details();
		$this->load->view('prints/print_general_sales_statement', $data);
	}

	function export_general_sales_statement()
	{
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['supp_id'] = "";
		$data['bag_id'] = $this->input->post('bag_id');
		$data['cash'] = $this->input->post('cash');
		$data['cheque'] = $this->input->post('cheque');
		$data['credit'] = $this->input->post('credit');
		$data['other'] = $this->input->post('other');
		$data['cancel'] = "";
		$data['division_id'] = $this->input->post('division_id');
		$data['category'] = $this->input->post('category');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();

		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();
		$data['bags_records1'] = $this->bags_master_model->get_selected_bags();
		$this->load->model('bags/bag_purchase_model');
		$data['records1'] = $this->bag_purchase_model->get_sales_record_details();
		$this->load->view('excel_reports/export_general_sales_statement', $data);
	}
	/////////////////////////////////////////////
	function view_sales_statement_details_bstikcer()
	{
		$data['title'] = "Report-Sales Statement (BMW Bags)";
		$this->load->model('supplier/supplier_model');
		$data['supplier_records'] = $this->supplier_model->get_records();
		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();

		$data['from'] = $data['temp']->from_date;
		$data['to'] = date('Y-m-d');
		$data['supp_id'] = "";
		$data['bag_id'] = "";
		$data['category'] = "";
		$data['cash'] = "";
		$data['cheque'] = "";
		$data['credit'] = "";
		$data['other'] = "";
		$data['cancel'] = "";
		$data['division_id'] = "";
		$data['occu_schema_id'] = "";
		$data['occupier_id'] = "";

		$data['occupier_display_name'] = "";

		$data['show'] = "";

		$data['direct'] = "";

		$this->load->model('division/pmc_division_model');

		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/schema_view_model');

		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();

		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('bags/bags_purchase_model');

		$data['records'] = array();

		$data['main_content'] = 'reports/bmw_sticker/view_sale_statement_detail_sticker';

		$this->load->view('includes/template', $data);
	}
	function get_sales_statement_details_bsticker()
	{
		$data['title'] = "Report-Sales Statement (BMW Bags)";
		$this->load->model('supplier/supplier_model');
		$data['supplier_records'] = $this->supplier_model->get_records();
		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['supp_id'] = "";
		$data['bag_id'] = "";
		$data['cash'] = $this->input->post('cash');
		$data['cheque'] = $this->input->post('cheque');
		$data['cancel'] = "";
		$data['division_id'] = $this->input->post('division_id');
		$data['category'] = $this->input->post('category');

		$data['occu_schema_id'] = $this->input->post('occu_schema_id');

		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['occupier_display_name'] = "";
		$data['show'] = "";

		$data['direct'] = $this->input->post('direct');

		if ($this->input->post('occupier_id') != '') {

			$this->load->model('occupier/occupier_model');

			$temp['occupier_display_name'] = $this->occupier_model->get_occu_diplay_name($data['occupier_id']);
			foreach ($temp['occupier_display_name'] as $r) {
				$data['occupier_display_name'] = $r->cust_code . ' ' . $r->occu_name;
			}
		}

		$this->load->model('division/pmc_division_model');

		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');

		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();

		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bag_purchase_model');

		$data['records1'] = $this->bag_purchase_model->get_sales_record_details_bsticker();
		$data['main_content'] = 'reports/bmw_sticker/view_sale_statement_detail_sticker';

		$this->load->view('includes/template', $data);
	}

	function print_view_sales_statement_details()
	{
		$this->load->model('supplier/supplier_model');
		$data['supplier_records'] = $this->supplier_model->get_records();
		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$data['supp_id'] = "";

		$data['bag_id'] = "";

		$data['cash'] = $this->input->post('cash');

		$data['cheque'] = $this->input->post('cheque');

		$data['division_id'] = $this->input->post('division_id');

		$data['category'] = $this->input->post('category');

		$data['occupier_id'] = $this->input->post('occupier_id');

		$data['occupier_display_name'] = "";

		if ($this->input->post('occupier_id') != '') {

			$this->load->model('occupier/occupier_model');

			$temp['occupier_display_name'] = $this->occupier_model->get_occupier_diplay_name($data['occupier_id']);

			$data['occupier_display_name'] = $temp['occupier_display_name']->cust_code . ' ' . $temp['occupier_display_name']->occu_name;
		}

		$this->load->model('division/pmc_division_model');

		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');

		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();

		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bag_purchase_model');

		$data['records1'] = $this->bag_purchase_model->get_sales_record_details();
		$this->load->view('prints/print_sales_statement_details', $data);
	}

	function export_view_sales_statement_details()

	{

		$this->load->model('supplier/supplier_model');

		$data['supplier_records'] = $this->supplier_model->get_records();

		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();
		$data['from'] = $this->input->post('from');

		$data['to'] = $this->input->post('to');

		$data['supp_id'] = "";

		$data['bag_id'] = "";

		$data['cash'] = $this->input->post('cash');

		$data['cheque'] = $this->input->post('cheque');

		$data['division_id'] = $this->input->post('division_id');

		$data['category'] = $this->input->post('category');

		$data['occupier_id'] = $this->input->post('occupier_id');

		$data['occupier_display_name'] = "";

		if ($this->input->post('occupier_id') != '') {

			$this->load->model('occupier/occupier_model');

			$temp['occupier_display_name'] = $this->occupier_model->get_occupier_diplay_name($data['occupier_id']);

			$data['occupier_display_name'] = $temp['occupier_display_name']->cust_code . ' ' . $temp['occupier_display_name']->occu_name;
		}

		$this->load->model('division/pmc_division_model');

		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');

		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();

		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bag_purchase_model');

		$data['records1'] = $this->bag_purchase_model->get_sales_record_details();
		$this->load->view('excel_reports/export_sales_statement_details', $data);
	}

	function view_stock_statement()
	{
		$data['title'] = "Report-Stock Statement (BMW Bags)";
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = $data['temp']->from_date;
		$data['to'] = date('Y-m-d');
		$data['city_id'] = '';
		$data['supp_id'] = "";
		$data['bag_id'] = "";
		$data['cash'] = "";
		$data['cheque'] = "";
		$data['cancel'] = "";

		$this->load->model('company/company_model');
		$data['store_records'] = $this->company_model->get_dept_list();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();

		$this->load->model('bags/bags_master_model');
		//$data['bags_records']=$this->bags_master_model->get_records();
		$data['bags_records'] = $this->bags_master_model->get_bag_except_manual_bag();

		$this->load->model('bags/bags_purchase_model');
		$data['records'] = array();
		$data['main_content'] = 'reports/bmw_bags/view_stock_stmt';
		$this->load->view('includes/template', $data);
	}

	function get_stock_statement()
	{
		$data['title'] = "Report-Stock Statement (BMW Bags)";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['supp_id'] = "";
		$data['bag_id'] = '';
		if (isset($_POST["bag_id"]))
			$data['bag_id'] = implode(",", $_POST["bag_id"]);
		$data['city_id'] = $this->input->post('city_id');
		$data['cash'] = "";
		$data['cheque'] = "";
		$data['cancel'] = "";
		$this->load->model('company/company_model');
		$data['store_records'] = $this->company_model->get_dept_list();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();

		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_bag_except_manual_bag();
		$this->load->model('bags/bag_purchase_model');
		$data['purchase_rec'] = $this->bag_purchase_model->get_min_stock_details();

		$data['main_content'] = 'reports/bmw_bags/view_stock_stmt';
		$this->load->view('includes/template', $data);
	}

	function print_stock_statement()
	{
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['supp_id'] = "";
		$data['bag_id'] = $this->input->post('bag_id');
		$data['city_id'] = $this->input->post('city_id');
		$data['cash'] = "";
		$data['cheque'] = "";
		$data['cancel'] = "";

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('company/company_model');
		$data['store_records'] = $this->company_model->get_dept_list();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();

		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();

		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();

		$this->load->model('bags/bag_purchase_model');
		$data['purchase_rec'] = $this->bag_purchase_model->get_min_stock_details();

		$this->load->view('prints/print_stock_statement', $data);
	}

	function export_stock_statement()
	{
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['supp_id'] = "";
		$data['bag_id'] = $this->input->post('bag_id');
		$data['city_id'] = $this->input->post('city_id');
		$data['cash'] = "";
		$data['cheque'] = "";
		$data['cancel'] = "";

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();

		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();

		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();

		$this->load->model('bags/bag_purchase_model');
		$data['purchase_rec'] = $this->bag_purchase_model->get_min_stock_details();
		$this->load->view('excel_reports/export_stock_statement', $data);
	}

	function download_stock_statment_pdf()
	{
		error_reporting(0);
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$from = date('d-m-Y', strtotime($this->input->post('from')));
		$to = date('d-m-Y', strtotime($this->input->post('to')));
		$today = date('d-m-Y');
		$data['supp_id'] = "";
		$data['bag_id'] = $this->input->post('bag_id');
		$data['city_id'] = $this->input->post('city_id');
		$company_unique_code = $this->session->userdata('company_unique_code');
		$company_name = '';
		$storeName = "";

		$this->load->model('company/company_model');
		$data['store_records'] = $this->company_model->get_dept_list();
		foreach ($data['store_records'] as $r) {
			if ($data['city_id'] == $r->dept_id) {
				$storeName = $r->dept_name;
			}
		}

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		foreach ($data['print_company_name'] as $row) {
			$company_name = $row->company_name;
		}
		if ($company_unique_code == 'MH04') $company_name = "Atul Enterprises";

		$desc = '';
		$i = 1;
		$tot_opening = 0;
		$tot_receipt = 0;
		$tot_issue = 0;
		$tot_issue = 0;
		$tot_sr_qty = 0;
		$tot_or_qty = 0;
		$tot_stock_adjust = 0;
		$tot_InternalStock = 0;
		$tot_closing = 0;
		$this->load->model('bags/bag_purchase_model');
		$data['purchase_rec'] = $this->bag_purchase_model->get_min_stock_details();
		foreach ($data['purchase_rec'] as $r) {
			$open_balance = sprintf("%0.2f", $r->open_balance);
			$bags_description = $r->bags_description;
			$receipt_total = sprintf("%0.2f", $r->receipt_total);
			$issue_total = sprintf("%0.2f", $r->issue_total);
			$sr_quantity = sprintf("%0.2f", $r->sr_quantity);
			$or_quantity = sprintf("%0.2f", $r->or_quantity);
			$stock_adjust = sprintf("%0.2f", $r->stock_adjust);
			$internal_stock = sprintf("%0.2f", $r->internal_stock);
			$closing_balance = sprintf("%0.2f", $r->closing_balance);

			$tot_opening = sprintf("%0.2f", $tot_opening + $r->open_balance);
			$tot_receipt = sprintf("%0.2f", $tot_receipt + $r->receipt_total);
			$tot_issue = sprintf("%0.2f", $tot_issue + $r->issue_total);
			$tot_sr_qty = sprintf("%0.2f", $tot_sr_qty + $r->sr_quantity);
			$tot_or_qty = sprintf("%0.2f", $tot_or_qty + $r->or_quantity);
			$tot_stock_adjust = sprintf("%0.2f", $tot_stock_adjust + $r->stock_adjust);
			$tot_InternalStock = sprintf("%0.2f", $tot_InternalStock + $r->internal_stock);
			$tot_closing = sprintf("%0.2f", $tot_closing + $r->closing_balance);

			$desc = $desc . "

		<tr>
		<td>$i</td>
		<td>$bags_description</td>
		<td align='right'>$open_balance</td >
		<td align='right'>$receipt_total</td >
		<td align='right'>$issue_total</td >
		<td align='right'>$sr_quantity</td >
		<td align='right'>$or_quantity</td >
		<td align='right'>$stock_adjust</td >
		<td align='right'>$internal_stock</td >
		<td align='right'>$closing_balance</td>
		</tr>
		";
			$i++;
		}
		$html = "
	<table width=100%>
	<tr>
	<td align='center'><h3><b>$company_name</b></h3></td>
	</tr>
	<tr>
	<td align='center'><h3><b>Stock Statement (BMW Bags)</b></h3></td>
	</tr>
	</table>
	<table  width=100%>
	<tr>
		<td><b>Store :&nbsp;&nbsp; $storeName </b></td>
	</tr>
	<tr><td><b>From :&nbsp;&nbsp;$from &nbsp;&nbsp; To :&nbsp;&nbsp; $to </b></td>
	<td>&nbsp;</td>
	<td align='right'><b>Report Date:&nbsp;&nbsp;&nbsp; $today </b></td>
	</tr>
	</table>

	<table width=100% border=1 cellspacing=0 cellpadding=1>
	<tr>
	<th>Sr.No</th>
	<th>Item Description</th>
	<th>Opening</th>
	<th>Purchased</th>
	<th>Issued</th>
	<th>Return To Supplier</th>
	<th>Return From Occupier</th>
	<th>Stock Adjustment</th>
	<th>Internal Transfer</th>
	<th>Closing</th>
	</tr>
	$desc
	<tfoot>
	<tr>
	<th></th>
	<th>Total</th>
	<th align='right'>$tot_opening</th>
	<th align='right'>$tot_receipt</th>
	<th align='right'>$tot_issue</th>
	<th align='right'>$tot_sr_qty</th>
	<th align='right'>$tot_or_qty</th>
	<th align='right'>$tot_stock_adjust</th>
	<th align='right'>$tot_InternalStock</th>
	<th align='right'>$tot_closing</th>
	</tr>
	</tfoot>
	</table>
	";

		error_reporting(0);
		include_once APPPATH . '/third_party/mpdf/mpdf.php';
		$mpdf = new mPDF('c');
		$mpdf->WriteHTML($html);
		$filename = "bag_stock_statment.pdf";
		$mpdf->Output($filename, 'D');
		$data['main_content'] = 'reports/bmw_bags/view_stock_stmt';
		$this->load->view('includes/template.php', $data);
	}
	////////////////////////////////////////////////////
	function view_minimum_stock()

	{

		$data['title'] = "Report-Minimum Level Stock";

		$this->load->model('supplier/supplier_model');

		$data['supplier_records'] = $this->supplier_model->get_records();

		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();
		$this->load->model('admin/finance_model');

		$data['temp'] = $this->finance_model->get_active_fin_year_descr();

		$data['from'] = $data['temp']->from_date;

		$data['to'] = date('d-m-Y');

		$data['supp_id'] = "";

		$data['bag_id'] = "";
		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bags_purchase_model');

		$data['records'] = array();

		$data['main_content'] = 'reports/bmw_bags/view_min_stock';

		$this->load->view('includes/template', $data);
	}
	function get_minimum_stock()

	{

		$data['title'] = "Report-Minimum Level Stock";

		//$data['from'] =$this->input->post('from');

		$data['to'] = $this->input->post('to');

		$this->load->model('supplier/supplier_model');

		$data['supplier_records'] = $this->supplier_model->get_records();

		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();

		//$from_date = date('Y-m-d', strtotime($this -> input -> post('from')));
		//$to_date = date('d-m-Y', strtotime($this -> input -> post('to')));


		$data['supp_id'] = "";

		$data['bag_id'] = "";
		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bags_purchase_model');

		$data['records'] = array();
		$this->load->model('bags/bag_purchase_model');

		$data['records'] = $this->bag_purchase_model->get_min_level_stock_details();
		$data['main_content'] = 'reports/bmw_bags/view_min_stock';

		$this->load->view('includes/template', $data);
	}

	function print_minimum_stock()

	{

		$data['to'] = $this->input->post('to');

		$this->load->model('supplier/supplier_model');
		$data['supplier_records'] = $this->supplier_model->get_records();
		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();

		$data['supp_id'] = "";
		$data['bag_id'] = "";

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();

		$this->load->model('bags/bags_purchase_model');
		$data['records'] = array();

		$this->load->model('bags/bag_purchase_model');
		$data['records'] = $this->bag_purchase_model->get_min_level_stock_details();

		$this->load->view('prints/print_min_stock', $data);
	}

	function export_minimum_stock()

	{

		$data['to'] = $this->input->post('to');

		$this->load->model('supplier/supplier_model');
		$data['supplier_records'] = $this->supplier_model->get_records();
		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();

		$data['supp_id'] = "";
		$data['bag_id'] = "";

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();

		$this->load->model('bags/bags_purchase_model');
		$data['records'] = array();

		$this->load->model('bags/bag_purchase_model');
		$data['records'] = $this->bag_purchase_model->get_min_level_stock_details();
		$this->load->view('excel_reports/export_min_stock', $data);
	}

	function view_reorder_stock()

	{

		$data['title'] = "Report-Reorder Level Stock";

		$this->load->model('supplier/supplier_model');

		$data['supplier_records'] = $this->supplier_model->get_records();

		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();
		$this->load->model('admin/finance_model');

		$data['temp'] = $this->finance_model->get_active_fin_year_descr();

		$data['from'] = $data['temp']->from_date;

		$data['to'] = date('d-m-Y');

		$data['supp_id'] = "";

		$data['bag_id'] = "";

		$data['cash'] = "";

		$data['cheque'] = "";

		$data['cancel'] = "";
		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bags_purchase_model');

		$data['records'] = array();

		$data['main_content'] = 'reports/bmw_bags/view_reordered_stock';

		$this->load->view('includes/template', $data);
	}

	function get_reorder_stock()

	{

		$data['title'] = "Report-Reorder Level Stock";

		$this->load->model('supplier/supplier_model');

		$data['supplier_records'] = $this->supplier_model->get_records();

		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();
		$data['from'] = "";

		$data['to'] = $this->input->post('to');

		$data['supp_id'] = "";

		$data['bag_id'] = "";
		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bag_purchase_model');

		$data['records'] = $this->bag_purchase_model->get_reorder_level_stock_details();
		$data['main_content'] = 'reports/bmw_bags/view_reordered_stock';

		$this->load->view('includes/template', $data);
	}

	function print_reorder_stock()

	{
		$this->load->model('supplier/supplier_model');
		$data['supplier_records'] = $this->supplier_model->get_records();
		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();

		$data['from'] = "";
		$data['to'] = $this->input->post('to');
		$data['supp_id'] = "";
		$data['bag_id'] = "";

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();

		$this->load->model('bags/bag_purchase_model');
		$data['records'] = $this->bag_purchase_model->get_reorder_level_stock_details();

		$this->load->view('prints/print_reorder_stock', $data);
	}

	function export_reorder_stock()

	{

		$this->load->model('supplier/supplier_model');
		$data['supplier_records'] = $this->supplier_model->get_records();
		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();

		$data['from'] = "";
		$data['to'] = $this->input->post('to');
		$data['supp_id'] = "";
		$data['bag_id'] = "";

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();

		$this->load->model('bags/bag_purchase_model');
		$data['records'] = $this->bag_purchase_model->get_reorder_level_stock_details();
		$this->load->view('excel_reports/export_reorder_stock', $data);
	}
	function view_bags_ledger()

	{

		$data['title'] = "Report-BMW Bags Ledger";

		$this->load->model('supplier/supplier_model');

		$data['supplier_records'] = $this->supplier_model->get_records();

		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();
		$this->load->model('admin/finance_model');

		$data['temp'] = $this->finance_model->get_active_fin_year_descr();

		//	$data['from']=$data['temp']->from_date;

		$data['from'] = date('d-m-Y');

		$data['to'] = date('d-m-Y');
		$data['supp_id'] = "";

		$data['bag_id'] = "";

		$data['cust_code'] = "";

		$data['occupier_id'] = "";

		$data['occupier_display_name'] = "";
		if ($this->input->post('occupier_id') != '') {

			$this->load->model('occupier/occupier_model');

			$temp['occupier_display_name'] = $this->occupier_model->get_occupier_diplay_name($data['occupier_id']);

			$data['occupier_display_name'] = $temp['occupier_display_name']->cust_code . ' ' . $temp['occupier_display_name']->occu_name;
		}

		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bags_purchase_model');

		$data['records'] = array();
		$data['main_content'] = 'reports/bmw_bags/view_bmw_bags_ledger';

		$this->load->view('includes/template', $data);
	}
	function get_bags_ledger()

	{

		$data['title'] = "Report-BMW Bags Ledger";

		$this->load->model('supplier/supplier_model');
		$data['supplier_records'] = $this->supplier_model->get_records();
		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['bag_id'] = $this->input->post('bag_id');
		$data['supp_id'] = $this->input->post('supp_id');
		$data['cust_code'] = "";
		$data['occupier_id'] = "";
		$data['occupier_display_name'] = "";
		if ($this->input->post('occupier_id') != '') {

			$this->load->model('occupier/occupier_model');

			$temp['occupier_display_name'] = $this->occupier_model->get_occupier_diplay_name($data['occupier_id']);

			$data['occupier_display_name'] = $temp['occupier_display_name']->cust_code . ' ' . $temp['occupier_display_name']->occu_name;
		}

		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bags_purchase_model');

		$data['records'] = array();
		$this->load->model('bags/bag_purchase_model');

		$data['records'] = $this->bag_purchase_model->get_bags_ledger_details();
		$this->load->model('bags/bag_purchase_model');

		$data['opening_rec'] = $this->bag_purchase_model->get_bags_ledger_details_opening();
		$data['main_content'] = 'reports/bmw_bags/view_bmw_bags_ledger';

		$this->load->view('includes/template', $data);
	}

	function print_bags_ledger()

	{

		$this->load->model('supplier/supplier_model');

		$data['supplier_records'] = $this->supplier_model->get_records();

		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();
		$data['from'] = $this->input->post('from');

		$data['to'] = $this->input->post('to');

		$data['bag_id'] = $this->input->post('bag_id');

		$data['supp_id'] = $this->input->post('supp_id');
		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bag_purchase_model');

		$data['records'] = $this->bag_purchase_model->get_bags_ledger_details();
		$this->load->model('bags/bag_purchase_model');

		$data['opening_rec'] = $this->bag_purchase_model->get_bags_ledger_details_opening();
		$this->load->view('prints/print_bags_ledger', $data);
	}

	function export_bags_ledger()

	{

		$this->load->model('supplier/supplier_model');

		$data['supplier_records'] = $this->supplier_model->get_records();

		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();
		$data['from'] = $this->input->post('from');

		$data['to'] = $this->input->post('to');

		$data['bag_id'] = $this->input->post('bag_id');

		$data['supp_id'] = $this->input->post('supp_id');
		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bag_purchase_model');

		$data['records'] = $this->bag_purchase_model->get_bags_ledger_details();
		$this->load->model('bags/bag_purchase_model');

		$data['opening_rec'] = $this->bag_purchase_model->get_bags_ledger_details_opening();
		$this->load->view('excel_reports/export_bags_ledger', $data);
	}
	function view_occupier_stock_statement()

	{

		$data['title'] = "Report-Occupier Wise Stock Statement";

		$data['category_id'] = "";

		$data['division_id'] = "";

		$data['occupier_id'] = "";

		$data['occupier_display_name'] = "";

		$data['cust_code'] = "";

		$data['occupier_id'] = "";
		$data['occupier_display_name'] = "";

		if ($this->input->post('occupier_id') != '') {

			$this->load->model('occupier/occupier_model');

			$temp['occupier_display_name'] = $this->occupier_model->get_occupier_diplay_name($data['occupier_id']);

			$data['occupier_display_name'] = $temp['occupier_display_name']->cust_code . ' ' . $temp['occupier_display_name']->occu_name;
		}

		$this->load->model('division/pmc_division_model');

		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('category/schema_view_model');

		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();

		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bags_purchase_model');

		$data['records'] = array();

		$data['main_content'] = 'reports/bmw_bags/view_occupier_stock_stmt';

		$this->load->view('includes/template', $data);
	}
	function get_occupier_stock_statement()

	{

		$data['title'] = "Report-Occupier Wise Stock Statement";

		$data['division_id'] = $this->input->post('division_id');

		$data['category_id'] = $this->input->post('category_id');

		$data['cancel'] = "";

		$data['cust_code'] = $this->input->post('cust_code');

		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['occupier_display_name'] = "";
		if ($this->input->post('occupier_id') != '') {

			$this->load->model('occupier/occupier_model');

			$temp['occupier_display_name'] = $this->occupier_model->get_occu_diplay_name($data['occupier_id']);

			//$data['occupier_display_name'] = $temp['occupier_display_name']->cust_code .' '.$temp['occupier_display_name']->occu_name;

			foreach ($temp['occupier_display_name'] as $r) {
				$data['occupier_display_name'] = $r->cust_code . ' ' . $r->occu_name;
			}
		}
		$this->load->model('division/pmc_division_model');

		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('category/schema_view_model');

		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();

		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bags_purchase_model');

		$data['records'] = array();
		$this->load->model('bags/bag_purchase_model');

		$data['records'] = $this->bag_purchase_model->get_occupier_stock_details();
		$data['main_content'] = 'reports/bmw_bags/view_occupier_stock_stmt';

		$this->load->view('includes/template', $data);
	}

	function print_occupier_stock_statement()

	{

		$data['division_id'] = $this->input->post('division_id');

		$data['category_id'] = $this->input->post('category_id');

		$data['cancel'] = "";

		$data['cust_code'] = $this->input->post('cust_code');

		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['occupier_display_name'] = "";
		if ($this->input->post('occupier_id') != '') {

			$this->load->model('occupier/occupier_model');

			$temp['occupier_display_name'] = $this->occupier_model->get_occupier_diplay_name($data['occupier_id']);

			$data['occupier_display_name'] = $temp['occupier_display_name']->cust_code . ' ' . $temp['occupier_display_name']->occu_name;
		}
		$this->load->model('division/pmc_division_model');

		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('bags/bag_purchase_model');

		$data['records'] = $this->bag_purchase_model->get_occupier_stock_details();
		$this->load->view('prints/print_occupier_wise_stock_stat', $data);
	}

	function export_occupier_stock_statement()

	{

		$data['division_id'] = $this->input->post('division_id');

		$data['category_id'] = $this->input->post('category_id');

		$data['cancel'] = "";

		$data['cust_code'] = $this->input->post('cust_code');

		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['occupier_display_name'] = "";
		if ($this->input->post('occupier_id') != '') {

			$this->load->model('occupier/occupier_model');

			$temp['occupier_display_name'] = $this->occupier_model->get_occupier_diplay_name($data['occupier_id']);

			$data['occupier_display_name'] = $temp['occupier_display_name']->cust_code . ' ' . $temp['occupier_display_name']->occu_name;
		}
		$this->load->model('division/pmc_division_model');

		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('bags/bag_purchase_model');

		$data['records'] = $this->bag_purchase_model->get_occupier_stock_details();
		$this->load->view('excel_reports/export_occupier_wise_stock_stat', $data);
	}
	/*******************End of code by Abhijit Shelar****************/
	function get_birthday_record()

	{

		$data['title'] = "Reminder/Birthday";

		date_default_timezone_set('Asia/Kolkata');

		$data['from'] = $this->input->post('from');

		//$data['from']=$from_date;
		$this->load->model('report_model/report_model');

		$data['birth_records'] = $this->report_model->get_birthday_record();
		$data['main_content'] = 'reports/reminders/view_birthday';

		$this->load->view('includes/template', $data);
	}
	function show_birth_details()

	{

		date_default_timezone_set('Asia/Kolkata');

		$data['title'] = "Reminder/Birthday";

		$data['from'] = date('Y-m-d');
		$this->load->model('report_model/report_model');

		$data['birth_records'] = array();
		$data['main_content'] = 'reports/reminders/view_birthday';

		$this->load->view('includes/template', $data);
	}
	function export_birthday_aniversary_reminder()

	{

		$data['from'] = $this->input->post('from');

		$this->load->model('report_model/report_model');

		$data['birth_records'] = $this->report_model->get_birthday_record();

		$this->load->view('excel_reports/reminders/export_birthday_reminder', $data);
	}
	function print_birthday_aniversary_reminder()

	{

		$data['from'] = $this->input->post('from');

		$this->load->model('report_model/report_model');

		$data['birth_records'] = $this->report_model->get_birthday_record();

		$this->load->view('prints/reminders/print_birthday_reminder', $data);
	}	//driver licenses details

	function show_driver_license_details()
	{
		$data['title'] = "Reminder/Driver Licenses";
		date_default_timezone_set('Asia/Kolkata');
		$data['from'] = date('Y-m-d');
		$data['to'] = date('Y-m-d');
		$this->load->model('vehicle/vehicle_model');
		$data['driv_lic_reco'] = array();
		$data['main_content'] = 'reports/reminders/view_driver_reminder';
		$this->load->view('includes/template', $data);
	}
	function view_driver_liecnse_details()

	{
		$data['title'] = "Reminder/Driver Licenses";
		$data['from'] = $this->input->post('from');

		if (!$data['from']) {
			$data['from'] = date('D-m-Y');
		}

		$this->load->model('vehicle/vehicle_model');
		$data['driv_lic_reco'] = $this->vehicle_model->get_driver_details_reg_datewise($data['from']);
		$data['main_content'] = 'reports/reminders/view_driver_reminder';
		$this->load->view('includes/template', $data);
	}	//yeraly advance billing reminder

	function show_advance_billing_reminder()
	{
		$data['title'] = "Reminder/Advance Billing";
		$data['from'] = "";
		date_default_timezone_set('Asia/Kolkata');
		$data['from'] = date('Y-m-d');
		$this->load->model('report_model/report_model');
		$data['bill_rec'] = array();
		$data['main_content'] = 'reports/reminders/view_advance_billing_reminder';
		$this->load->view('includes/template', $data);
	}

	function show_certificate_renewal_reminder()
	{
		$data['title'] = "Reminder/Certificate Renewal";
		$data['occupier_id'] = "";
		$data['from'] = date('Y-m-d');
		$data['display_name'] = "";
		$this->load->model('accounts/debit_note');
		$data['sandray_ledger_records'] = $this->debit_note->get_gen_ledger_records();
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('report_model/report_model');
		$data['certificate_renewal'] = array();
		$data['main_content'] = 'reports/reminders/view_certificate_renewal_reminder';
		$this->load->view('includes/template', $data);
	}

	function get_certificate_renewal_reminder()
	{
		$data['title'] = "Reminder/Certificate Renewal";
		$data['occupier_id'] = $this->input->post('occupier');
		$data['from'] = $this->input->post('from');
		$data['display_name'] = $this->input->post('occu_name');
		$this->load->model('accounts/debit_note');
		$data['sandray_ledger_records'] = $this->debit_note->get_gen_ledger_records();
		$this->load->model('report_model/report_model');
		$data['certificate_renewal'] = $this->report_model->get_certificate_renewal_list();
		if (!$data['from']) {
			$data['from'] = date('Y-m-d');
		}
		$data['main_content'] = 'reports/reminders/view_certificate_renewal_reminder';
		$this->load->view('includes/template', $data);
	}

	function print_certificate_renewal_reminder()
	{
		$data['title'] = "Reminder/Certificate Renewal";
		date_default_timezone_set('Asia/Kolkata');
		$data['from'] = $this->input->post('from');
		$data['display_name'] = $this->input->post('occu_name');
		$this->load->model('report_model/report_model');
		$data['certificate_renewal'] = $this->report_model->get_certificate_renewal_list();
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		if (!$data['from']) {
			$data['from'] = date('Y-m-d');
		}
		$this->load->view('prints/print_certificate_renewal_reminder', $data);
	}

	function export_certificate_renewal_reminder()
	{
		$data['title'] = "Reminder/Certificate Renewal";
		date_default_timezone_set('Asia/Kolkata');
		$data['from'] = $this->input->post('from');
		$data['display_name'] = $this->input->post('occu_name');
		$this->load->model('report_model/report_model');
		$data['certificate_renewal'] = $this->report_model->get_certificate_renewal_list();
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		if (!$data['from']) {
			$data['from'] = date('Y-m-d');
		}
		$this->load->view('excel_reports/export_certificate_renewal_reminder', $data);
	}

	function get_advance_billing_reminder()

	{

		$data['title'] = "Reminder/Yearly Advance Billing";

		date_default_timezone_set('Asia/Kolkata');

		$data['from'] = $this->input->post('from');
		$data['FromDate'] = $this->input->post('FromDate');

		$data['ToDate'] = $this->input->post('ToDate');
		$this->load->model('report_model/report_model');

		$data['bill_rec'] = $this->report_model->advance_billing_reminder();
		$data['main_content'] = 'reports/reminders/view_advance_billing_reminder';

		$this->load->view('includes/template', $data);
	}

	function print_advance_billing_reminder()

	{

		$data['title'] = "Reminder/Yearly Advance Billing";

		date_default_timezone_set('Asia/Kolkata');

		$data['from'] = $this->input->post('from');
		$data['FromDate'] = $this->input->post('FromDate');

		$data['ToDate'] = $this->input->post('ToDate');
		$this->load->model('report_model/report_model');

		$data['bill_rec'] = $this->report_model->advance_billing_reminder();
		$this->load->view('prints/print_advance_billing_reminder', $data);
	}

	function export_advance_billing_reminder()

	{

		$data['title'] = "Reminder/Yearly Advance Billing";

		date_default_timezone_set('Asia/Kolkata');

		$data['from'] = $this->input->post('from');
		$data['FromDate'] = $this->input->post('FromDate');

		$data['ToDate'] = $this->input->post('ToDate');
		$this->load->model('report_model/report_model');

		$data['bill_rec'] = $this->report_model->advance_billing_reminder();
		$this->load->view('excel_reports/export_advance_billing_reminder', $data);
	}

	/* link to bmw registration from*/

	function get_security_deposit_pespl_individual()

	{
		$occupier_id = $this->input->post('occupier_id');

		$data['title'] = "Report-Security Deposit ";

		$this->load->model('security_deposit/pmc_security_deposit_model');

		$data['category_records'] = $this->pmc_security_deposit_model->get_category_records();

		$occupier_id = $this->input->post('occupier_id');

		if ($this->input->post('occupier_id') != "") {

			$data['occupier_id'] = $this->input->post('occupier_id');
		} else if ($this->input->post('occ_id_secu') != "") {

			$data['occupier_id'] = $this->input->post('occ_id_secu');
		} else {

			$data['occupier_id'] = $this->input->post('occupier_id');
		}
		$type = $this->get_division($data['occupier_id']);

		if ($type == 'N') {

			$data['type'] = 'PMC';

			$data['category_id'] = '';

			$this->load->model('security_deposit/pmc_security_deposit_model');

			$data['records'] = $this->pmc_security_deposit_model->get_security_deposit($data['type'], $data['occupier_id'], $data['category_id']);

			$data['main_content'] = 'reports/account/view_pmc_sec_deposit';

			$this->load->view('includes/template', $data);
		} else {

			$data['type'] = 'PESPL';

			$data['category_id'] = '';

			$this->load->model('security_deposit/pmc_security_deposit_model');

			$data['records'] = $this->pmc_security_deposit_model->get_security_deposit($data['type'], $data['occupier_id'], $data['category_id']);

			$data['main_content'] = 'reports/account/view_pespl_sec_deposit';

			$this->load->view('includes/template', $data);
		}
	}

	function get_division($occupier_id)

	{

		$query = $this->db->query("select direct_billing from division_data_entity d,bmwregistration r where r.occu_division=d.div_id and r.occupier_id='$occupier_id'");

		return $query->row('direct_billing');
	}

	//security deposit with pmc Ends...

	function show_refund_deposit_with_pespl()
	{

		$data['title'] = "Report-Refund Deposit With PESPL";

		$this->load->model('accounts/refund_deposit_model');

		$data['voucher_no'] = $this->refund_deposit_model->get_max_id();
		$this->load->model('accounts/refund_deposit_model');
		$data['records'] = $this->refund_deposit_model->get_records_sort_by_order();

		$data['main_content'] = 'reports/account/view_refund_deposit_with_pespl';
		$this->load->view('includes/template', $data);
	}

	function print_refund_deposit_with_pespl()
	{
		$this->load->model('accounts/refund_deposit_model');

		$data['voucher_no'] = $this->refund_deposit_model->get_max_id();
		$this->load->model('accounts/refund_deposit_model');

		$data['records'] = $this->refund_deposit_model->get_records_sort_by_order();
		$this->load->view('prints/print_refund_deposit_with_pespl', $data);
	}

	function export_refund_deposit_with_pespl()
	{
		$this->load->model('accounts/refund_deposit_model');

		$data['voucher_no'] = $this->refund_deposit_model->get_max_id();
		$this->load->model('accounts/refund_deposit_model');

		$data['records'] = $this->refund_deposit_model->get_records_sort_by_order();
		$this->load->view('excel_reports/export_refund_deposit_with_pespl', $data);
	}
	//division wise category wise outstanding
	function division_category_wise_outstanding()

	{

		$data['title'] = "Report-Division Category Wise Outstanding";

		$data['from'] = date('d-m-Y');

		$data['pmc_direct'] = "pmc";
		$this->load->model('report_model/report_model');

		$data['div_cat'] = array();

		$data['records'] = array();
		$data['main_content'] = 'reports/account/view_division_category_outstanding';

		$this->load->view('includes/template', $data);
	}

	function get_division_category_wise_outstanding()

	{

		$data['title'] = "Report-Division Category Wise Outstanding";

		$data['from'] = $this->input->post('from');

		$data['pmc_direct'] = $this->input->post('pmc_division');
		$this->load->model('report_model/report_model');

		$data['div_cat'] = $this->report_model->get_div_cat_name();

		//$data['records'] =$this->report_model->get_division_category_wise_outstanding();
		$data['main_content'] = 'reports/account/view_division_category_outstanding';

		$this->load->view('includes/template', $data);
	}

	function print_div_cat_wise_outstanding()

	{

		$data['title'] = "Report-Division Category Wise Outstanding";

		$data['from'] = $this->input->post('from');

		$data['pmc_direct'] = $this->input->post('pmc_division');
		$this->load->model('report_model/report_model');

		$data['div_cat'] = $this->report_model->get_div_cat_name();
		$this->load->view('prints/print_div_cat_wise_outstanding', $data);
	}

	function export_div_cat_wise_outstanding()

	{

		$data['from'] = $this->input->post('from');

		$data['pmc_direct'] = $this->input->post('pmc_division');
		$this->load->model('report_model/report_model');

		$data['div_cat'] = $this->report_model->get_div_cat_name();
		$data['main_content'] = 'excel_reports/export_div_cat_wise_outstanding';

		$this->load->view('includes/template', $data);
	}

	function bill_wise_breakup_outstanding()

	{

		$data['title'] = "Report-Bill-Wise Breakup Of Outstanding Balances";

		$data['from'] = date('d-m-Y');

		$data['division_id'] = "";

		$data['occu_schema_id'] = "";

		$data['category'] = "";

		$data['direct'] = "";

		$data['show'] = "";

		$data['occu_ward'] = "";
		$this->load->model('division/pmc_division_model');

		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_ward_model');

		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$data['main_content'] = 'reports/account/view_bill_wise_breakup_outstanding';

		$this->load->view('includes/template', $data);
	}

	function get_billing_wise_breakup_outstanding()

	{

		$data['title'] = "Report-Bill-Wise Breakup Of Outstanding Balances";

		$data['from'] = $this->input->post('from');

		$data['division_id'] = $this->input->post('division_id');

		$data['occu_schema_id'] = $this->input->post('occu_schema_id');

		$data['occu_ward'] = $this->input->post('occu_ward');

		$data['category'] = $this->input->post('category');

		$data['direct'] = $this->input->post('direct');

		$data['show'] = "";
		$this->load->model('division/pmc_division_model');

		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_ward_model');

		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('report_model/report_model');

		$data['records'] = $this->report_model->get_billing_records();
		$data['main_content'] = 'reports/account/view_bill_wise_breakup_outstanding';

		$this->load->view('includes/template', $data);
	}

	function print_bill_wise_breakup_outstanding()

	{

		$data['from'] = $this->input->post('from');

		$data['division_id'] = $this->input->post('division_id');

		$data['occu_schema_id'] = $this->input->post('occu_schema_id');

		$data['occu_ward'] = $this->input->post('occu_ward');

		$data['category'] = $this->input->post('category');

		$data['direct'] = $this->input->post('direct');

		$data['show'] = "";
		$this->load->model('division/pmc_division_model');

		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records_sort_by_order();

		$this->load->model('category/schema_view_model');

		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_ward_model');

		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('report_model/report_model');

		$data['records'] = $this->report_model->get_billing_records();
		$this->load->model('report_model/report_model');

		$data['bill_records'] = $this->report_model->get_billing_records_match();
		$this->load->view('prints/print_bill_wise_breakup_outstanding', $data);
	}

	function export_bill_wise_breakup_outstanding()

	{

		$data['from'] = $this->input->post('from');

		$data['division_id'] = $this->input->post('division_id');

		$data['occu_schema_id'] = $this->input->post('occu_schema_id');

		$data['occu_ward'] = $this->input->post('occu_ward');

		$data['category'] = $this->input->post('category');

		$data['direct'] = $this->input->post('direct');

		$data['show'] = "";
		$this->load->model('division/pmc_division_model');

		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records_sort_by_order();

		$this->load->model('category/schema_view_model');

		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('pmc_ward_model');

		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('report_model/report_model');

		$data['records'] = $this->report_model->get_billing_records();
		$this->load->model('report_model/report_model');

		$data['bill_records'] = $this->report_model->get_billing_records_match();
		$this->load->view('excel_reports/export_bill_wise_breakup_outstanding', $data);
	}

	function summary_of_invoices()

	{

		$data['title'] = "Report-Invoice Summary";

		$data['interest'] = "NO";

		$data['division'] = "";

		$data['direct'] = "";

		$data['occu_schema_id'] = "";

		$data['category'] = "";

		$data['show'] = "";

		$data['billing_month'] = date('Y-m');

		$data['invoice_type'] = 'M';
		$this->load->model('division/pmc_division_model');

		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records();
		$data['main_content'] = 'reports/summary_of_invoices';

		$this->load->view('includes/template', $data);
	}

	function get_summary_of_invoices()
	{

		$data['title'] = "Report-Invoice Summary";

		$interest = $this->input->post('interest');

		if ($interest == '')

			$data['interest'] = "NO";

		else

			$data['interest'] = $interest;

		$data['division'] = $this->input->post('division');

		$data['billing_month'] = $this->input->post('billing_month');

		$data['direct'] = $this->input->post('direct');

		$data['occu_schema_id'] = "";

		$data['category'] = $this->input->post('category');

		$data['show'] = "";

		$data['invoice_type'] = $this->input->post('invoice_type');
		$this->load->model('division/pmc_division_model');

		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');

		$data['records'] = $this->report_model->get_invoice_summary($interest);
		$data['main_content'] = 'reports/summary_of_invoices';

		$this->load->view('includes/template', $data);
	}

	function print_summary_of_invoice()

	{

		$data['title'] = "Report-Invoice Summary";

		$interest = $this->input->post('interest');

		if ($interest == '')

			$data['interest'] = "NO";

		else

			$data['interest'] = $interest;

		$data['division'] = $this->input->post('division');

		$data['billing_month'] = $this->input->post('billing_month');

		$data['direct'] = $this->input->post('direct');

		$data['occu_schema_id'] = "";

		$data['category'] = $this->input->post('category');

		$data['show'] = "";

		$data['invoice_type'] = $this->input->post('invoice_type');
		$this->load->model('division/pmc_division_model');

		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');

		$data['records'] = $this->report_model->get_invoice_summary($interest);
		$this->load->view('prints/print_summary_of_invoices', $data);
	}

	function export_summary_of_invoice()

	{

		$interest = $this->input->post('interest');

		if ($interest == '')

			$data['interest'] = "NO";

		else

			$data['interest'] = $interest;

		$data['division'] = $this->input->post('division');

		$data['billing_month'] = $this->input->post('billing_month');

		$data['direct'] = $this->input->post('direct');

		$data['occu_schema_id'] = "";

		$data['category'] = $this->input->post('category');

		$data['show'] = "";

		$data['invoice_type'] = $this->input->post('invoice_type');
		$this->load->model('division/pmc_division_model');

		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');

		$data['records'] = $this->report_model->get_invoice_summary($interest);
		$this->load->view('excel_reports/export_summary_of_invoices', $data);
	}
	function show_acc_summary_pmc()

	{

		$data['title'] =  "Report-Account Summary(PMC)";

		$this->load->model('admin/finance_model');

		$data['temp'] = $this->finance_model->get_active_fin_year_descr();

		$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));

		$data['to'] = date('d-m-Y');

		$data['show'] = "";

		$data['direct'] = "";

		$data['division_id'] = "";

		$data['category_id'] = "";
		$this->load->model('division/pmc_division_model');

		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('admin/finance_model');

		$data['temp'] = $this->finance_model->get_active_fin_year_descr();

		$data['from_date'] = date('d-m-Y', strtotime($data['temp']->from_date));
		$this->load->model('occupier/ledger_transaction_model');

		$data['ledger_transaction_records'] = "";
		$this->load->model('admin/finance_model');

		$data['temp'] = $this->finance_model->get_active_fin_year_descr();

		$data['from_date'] = date('d-m-Y', strtotime($data['temp']->from_date));
		$data['main_content'] = 'reports/account/account_summary_of_pmc';

		$this->load->view('includes/template', $data);
	}

	function get_acc_summary_pmc()

	{

		$data['title'] =  "Report-Account Summary(PMC)";

		$data['from'] = $this->input->post('from');

		$data['to'] = $this->input->post('to');
		$data['direct'] = $this->input->post('direct');

		$data['division_id'] = $this->input->post('division_id');

		$data['category_id'] = $this->input->post('category_id');

		$data['show'] = "";

		$condition = 'NO';

		$this->load->model('division/pmc_division_model');

		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('occupier/temp_debit_credit_model');

		$data['account_summary_records'] = $this->temp_debit_credit_model->get_accounts_summary_pmc($condition);
		$data['main_content'] = 'reports/account/account_summary_of_pmc';

		$this->load->view('includes/template', $data);
	}    // fee collection statement for challan
	function view_fee_collection_statement()

	{

		$data['title'] =  "Report-Fee Collection Statement ";

		$data['from'] = date('d-m-Y');

		$data['to'] = date('d-m-Y');

		$data['category_id'] = "";
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records();
		$data['main_content'] = 'reports/account/fee_collection_statement';

		$this->load->view('includes/template', $data);
	}

	function get_fee_collection_statement()

	{

		$data['title'] =  "Report-Account Summary(PMC)";

		$data['from'] = $this->input->post('from');

		$data['to'] = $this->input->post('to');
		$data['category_id'] = $this->input->post('category_id');
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');

		$data['fee_records'] = $this->report_model->get_fee_collection_statement($data['from'], $data['to'], $data['category_id']);
		$data['main_content'] = 'reports/account/fee_collection_statement';

		$this->load->view('includes/template', $data);
	}
	// payment tracking
	function view_payment_tracking()

	{

		$data['title'] = " Reminder - Payment Tracking";

		$data['from'] = date('Y-m-d');
		$data['main_content'] = 'reports/reminders/payment_tracking';

		$this->load->view('includes/template', $data);
	}



	function get_payment_tracking()

	{

		$data['title'] = " Reminder - Payment Tracking";

		$data['from'] = $this->input->post('from');

		if ($data['from'] == '')

			$data['from'] = date('Y-m-d');
		$this->load->model('report_model/report_model');

		$data['payment_rec'] = $this->report_model->get_payment_records($data['from']);
		$data['main_content'] = 'reports/reminders/payment_tracking';

		$this->load->view('includes/template', $data);
	}

	function view_annual_summary()
	{
		$data['title'] = "Report-Annual Summary Statement ";
		$data['from'] = date('d-m-Y');
		$data['to'] = date('d-m-Y');
		$data['main_content'] = 'reports/account/annual_summary';
		$this->load->view('includes/template', $data);
	}

	function get_annual_summary()
	{
		$data['title'] =  "Report-Annual Summary Statement ";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$this->load->model('report_model/report_model');
		$data['payment_rec'] = $this->report_model->get_annual_summary_records($data['from'], $data['to']);
		$data['main_content'] = 'reports/account/annual_summary';
		$this->load->view('includes/template', $data);
	}

	function payment_details_pmc_to_passco()

	{

		$data['title'] =  "Report-Payment Details PMC TO PASSCO ";

		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = date('Y-m', strtotime($data['temp']->from_date));
		$data['to'] = date('Y-m', strtotime($data['temp']->to_date));

		$data['main_content'] = 'reports/account/payment_pmc_to_passco';

		$this->load->view('includes/template', $data);
	}
	function get_payment_details_pmc_to_passco()

	{

		$data['title'] =  "Report-Annual Summary Statement ";

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$this->load->model('report_model/report_model');

		$data['payment_rec'] = $this->report_model->get_pmc_payment_records($data['from'], $data['to']);
		$data['main_content'] = 'reports/account/payment_pmc_to_passco';

		$this->load->view('includes/template', $data);
	}
	///////////////////////////////certificate reports Start////////////////////////////////

	function occupier_certificate()
	{
		$data['title'] = " Occupier's Certificate";

		if ($this->input->post('from')) {

			$data['from'] = $this->input->post('from');
			$data['to'] = $this->input->post('to');
			$data['occupier_id'] = $this->input->post('occupier_id');
		} else {
			$data['from'] = date('01-m-Y');
			$data['to'] = date('d-m-Y');
			$data['occupier_id'] = '';
		}
		$data['driv_id'] = 1;
		$this->load->model('vehicle/Vehicle_model');
		$data['driver_records'] = $this->Vehicle_model->get_records_sort_by_order();

		$this->load->model('report_model/report_model');
		$data['certificate_records'] = $this->report_model->get_certificate_records($data['from'], $data['to'], $data['occupier_id']);

		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$data['main_content'] = 'reports/occupier_listing/view_occupier_certificate';
		$this->load->view('includes/template', $data);
	}

	function print_occupier_certificate()
	{
		$data['title'] = " Occupier's Certificate";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['driv_id'] = 1;
		$this->load->model('vehicle/Vehicle_model');
		$data['driver_records'] = $this->Vehicle_model->get_records_sort_by_order();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('report_model/report_model');
		$data['certificate_records'] = $this->report_model->get_certificate_records($data['from'], $data['to'], $data['occupier_id']);

		$this->load->view('prints/print_occupier_certificate', $data);
	}

	function export_occupier_certificate()
	{
		$data['title'] = " Occupier's Certificate";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['driv_id'] = 1;
		$this->load->model('vehicle/Vehicle_model');
		$data['driver_records'] = $this->Vehicle_model->get_records_sort_by_order();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('report_model/report_model');
		$data['certificate_records'] = $this->report_model->get_certificate_records($data['from'], $data['to'], $data['occupier_id']);

		$this->load->view('excel_reports/export_occupier_certificate', $data);
	}
	function export_certificate_format()
	{
		$data['title'] = " Occupier's Certificate";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['driv_id'] = 1;
		$this->load->model('vehicle/Vehicle_model');
		$data['driver_records'] = $this->Vehicle_model->get_records_sort_by_order();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('report_model/report_model');
		$data['certificate_records'] = $this->report_model->get_certi_format_rec($data['from'], $data['to'], $data['occupier_id']);

		$this->load->view('excel_reports/export_certificate_format', $data);
	}
	public function export_certificate_format_new()
	{

		$from = $this->input->post('from');
		$to = $this->input->post('to');
		$data['from'] = $from;
		$data['to'] = $to;
		$data['driv_id'] = 1;
		$data['show'] = 0;
		$data['occupier_id'] = $this->input->post('occupier_id');

		$this->load->model('vehicle/Vehicle_model');
		$data['driver_records'] = $this->Vehicle_model->get_records_sort_by_order();
		$this->load->model('occupier/Occupier_model');
		$data['occu_records'] = $this->Occupier_model->get_all_occupier_list();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$certificate_records = $this->report_model->get_certi_format_rec($data['from'], $data['to'], $data['occupier_id']);

		$this->load->helper('myopeningbalance');

		// PhpSpreadsheet setup
		require_once APPPATH . '../vendor/autoload.php';

		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('Occupier Certificate');

		$company_name = '';
		if (!empty($data['print_company_name'])) {
			$company_name = $data['print_company_name'][0]->company_name;
		}

		$sheet->mergeCells('A1:U2');
		$sheet->setCellValue('A1', $company_name);
		$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
		$sheet->getStyle('A1')->getAlignment()->setHorizontal(
			\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER
		);

		// occupier
		$occu_name = '';
		foreach ($data['occu_records'] as $r) {
			if ($r->occupier_id == $data['occupier_id']) {
				$occu_name = $r->occu_name;
				break;
			}
		}

		$sheet->setCellValue('A2', 'Report Date: ' . date('d-M-Y'));
		$sheet->setCellValue('A3', 'Reg. From: ' . ($from ? date('d-M-Y', strtotime($from)) : '-'));
		$sheet->setCellValue('B2', 'Reg. To: ' . ($to ? date('d-M-Y', strtotime($to)) : '-'));

		$sheet->setCellValue('A4', 'Occupier : ' . $occu_name);

		// headers all column
		$headers = [
			'Sr No',
			'OUTWARD NO',
			'CODE',
			'Occupier Name',
			'Occupier Name',
			'Driver',
			'Driver ISSUE Date',
			'Beds',
			'Issue Date',
			'Certificate From Date',
			'Certificate To Date',
			'OC Received',
			'OC Date',
			'OC Code',
			'BNH Registration Number',
			'BNH Issue Date',
			'BNH Validity',
			'Total Number of Beds',
			'Consent/ CCA Number',
			'MPCB Issue Date',
			'MPCB Validity up to'
		];

		$headerColumn = 'A';
		foreach ($headers as $headerText) {
			$sheet->setCellValue($headerColumn . '7', $headerText);
			$headerColumn++;
		}
		$sheet->getStyle('A10:CV10')->getFont()->setBold(true);
		// data loop
		$rowNum = 8;
		$totalBeds = 0;
		$tot_count = 0;

		if (!empty($certificate_records)) { $i=1;
			foreach ($certificate_records as $row) {


				//////////////////////// BNH ///////////////////////////
				$bnh_reg_no = $row->b_no; //certificate
				$bnh_no_res = '';
				$bnh_issue_date = '';
				$bnh_end_date = '';
				$bnh_beds = '';
				$bnh_fdate = '';
				if ($bnh_reg_no != '') { // all data from certificate
					$bnh_no_res = $bnh_reg_no;

					$bnh_issue_date = date('d-M-Y', strtotime($row->b_date ?? ''));
					if ($bnh_issue_date != '01-Jan-1970' && $bnh_issue_date != '') {
						$bnh_issue_date;
					} else {
						$bnh_issue_date = '';
					}

					$bnh_end_date = date('d-M-Y', strtotime($row->b_tdate ?? ''));
					if ($bnh_end_date != '01-Jan-1970' && $bnh_end_date != '') {
						$bnh_issue_date;
					} else {
						$bnh_end_date = '';
					}

					$bnh_beds = $row->b_beds;

					$bnh_fdate = date('d-M-Y', strtotime($row->b_fdate ?? ''));
					if ($bnh_fdate != '01-Jan-1970' && $bnh_fdate != '') {
						$bnh_fdate;
					} else {
						$bnh_fdate = '';
					}
				}

				/////////////////////////////// MPCB ///////////////////////////////

				$m_reg_no = $row->m_registration_no; //certificate
				$mpcb_no_res = '';
				$mpcb_issue_date = '';
				$mpcb_end_date = '';
				$mpcb_fdate = '';
				$mpcb_beds = '';
				if ($m_reg_no != '') { // all data from certificate
					$mpcb_no_res = $m_reg_no;

					$mpcb_issue_date = date('d-M-Y', strtotime($row->m_date ?? ''));
					if ($mpcb_issue_date != '01-Jan-1970' && $mpcb_issue_date != '') {
						$mpcb_issue_date;
					} else {
						$mpcb_issue_date = '';
					}

					$mpcb_end_date = date('d-M-Y', strtotime($row->m_valid_upto ?? ''));
					if ($mpcb_end_date != '01-Jan-1970' && $mpcb_end_date != '') {
						$mpcb_end_date;
					} else {
						$mpcb_end_date = '';
					}

					$mpcb_fdate = date('d-M-Y', strtotime($row->m_fdate ?? ''));
					if ($mpcb_fdate != '01-Jan-1970' && $mpcb_fdate != '') {
						$mpcb_fdate;
					} else {
						$mpcb_fdate = '';
					}

					$mpcb_beds = $row->m_beds;
				}



				$sheet->setCellValue('A' . $rowNum, isset($i) ? $i : '');
				$sheet->setCellValue('B' . $rowNum, isset($row->CertificateNo) ? $row->CertificateNo : '');
				$sheet->setCellValue('C' . $rowNum, isset($row->cust_code) ? $row->cust_code : '');
				$sheet->setCellValue('D' . $rowNum, isset($row->occu_name) ? $row->occu_name : '');
				$sheet->setCellValue('E' . $rowNum, isset($row->occu_name_marathi) ? $row->occu_name_marathi : '');

				$driver_name = '';

				foreach ($driver_records as $driver) {
					if ($driver->driver_id == $row->oc_driver) {
						$driver_name = $driver->driver_firstname . ' ' . $driver->driver_lastname;
						break;
					}
				}

				$sheet->setCellValue('F' . $rowNum, $driver_name);
				$sheet->setCellValue(
					'G' . $rowNum,
					!empty($row->driver_date) ? date('d-M-Y', strtotime($row->driver_date)) : ''
				);


				$sheet->setCellValue('H' . $rowNum, $row->Beds);

				$sheet->setCellValue(
					'I' . $rowNum,
					!empty($row->CertificateDate) ? date('d-M-Y', strtotime($row->CertificateDate)) : ''
				);

				$sheet->setCellValue(
					'J' . $rowNum,
					!empty($row->CertificateFrom) ? date('d-M-Y', strtotime($row->CertificateFrom)) : ''
				);

				$sheet->setCellValue(
					'K' . $rowNum,
					!empty($row->CertificateTo) ? date('d-M-Y', strtotime($row->CertificateTo)) : ''
				);

				$oc_received = ($row->oc_received == 1) ? 'Yes' : 'No';
				$sheet->setCellValue('L' . $rowNum, $oc_received);

				$sheet->setCellValue(
					'M' . $rowNum,
					!empty($row->oc_date) ? date('d-M-Y', strtotime($row->oc_date)) : ''
				);

				$sheet->setCellValue('N' . $rowNum, $row->oc_code);

				$sheet->setCellValue('O' . $rowNum, $bnh_reg_no);

				$sheet->setCellValue('P' . $rowNum, $bnh_issue_date);

				$sheet->setCellValue('Q' . $rowNum, $bnh_end_date);

				$sheet->setCellValue('R' . $rowNum, $bnh_beds);

				$sheet->setCellValue('S' . $rowNum, $m_reg_no);

				$sheet->setCellValue('T' . $rowNum, $mpcb_issue_date);

				$sheet->setCellValue('U' . $rowNum, $mpcb_end_date);

				// occupier is closed, set the row background color to Pink
				if (isset($row->Iscancelled) && $row->Iscancelled == 1) {
					$sheet->getStyle('A' . $rowNum . ':U' . $rowNum)->getFill()
						->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
						->getStartColor()->setARGB('E79999'); // Pink Color Code
				}
$i++;
				$tot_count++;
				$rowNum++;
			}
		}


		$filename = 'certificate_format' . '.xlsx';

		// --- ADDED FIX FOR CORRUPT DATA ---
		// Clean out any buffered outputs or PHP notices/warnings before writing spreadsheet
		if (ob_get_length()) ob_end_clean();
		ob_start();

		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="' . $filename . '"');
		header('Cache-Control: max-age=0');
		header('Cache-Control: max-age=1');
		header('Expires: Mon, 26 Jul 2027 05:00:00 GMT');
		header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
		header('Cache-Control: cache, must-revalidate');
		header('Pragma: public');

		$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
		$writer->save('php://output');
		exit;
	}
	function occupier_covid_certificate()
	{
		$data['title'] = " Occupier's Covid Certificate";

		if ($this->input->post('from')) {

			$data['from'] = $this->input->post('from');
			$data['to'] = $this->input->post('to');
		} else {
			$data['from'] = date('01-m-Y');
			$data['to'] = date('d-m-Y');
		}

		$this->load->model('report_model/report_model');
		$data['certificate_records'] = $this->report_model->get_certificate_records($data['from'], $data['to']);
		$data['main_content'] = 'reports/occupier_listing/view_occupier_covid_certificate';
		$this->load->view('includes/template', $data);
	}
	////////////////////////////Certificate Reports End//////////////////////////////////////

	function view_barcode_sticker()
	{
		$data['title'] = "Report-Barcode Sticker Master";
		$this->load->model('report_model/report_model');
		$data['record_bags'] = $this->report_model->get_barcode_sticker();
		$data['main_content'] = 'barcode/view_barcode_sticker';
		$this->load->view('includes/template', $data);
	}

	function print_barcode_sticker()
	{
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('report_model/report_model');
		$data['record_bags'] = $this->report_model->get_barcode_sticker();
		$this->load->view('prints/print_barcode_sticker', $data);
	}

	/////////////////////Sub Category///////////////////////////

	function view_sub_category()
	{
		$data['title'] = "Report-Category Master";
		$this->load->model('report_model/report_model');
		$data['record_category_group'] = $this->report_model->get_category_group();
		$data['main_content'] = 'category/view_category_group';
		$this->load->view('includes/template', $data);
	}

	function print_category_group()
	{
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('report_model/report_model');
		$data['record_category_group'] = $this->report_model->get_category_group();
		$this->load->view('prints/print_category_group', $data);
	}

	/////////////////////////////BMW Sticker Reports////////////////////////////////

	function view_bmw_sticker_inwards()
	{
		$data['title'] = "Report-Inward Summary (BMW Sticker)";

		$this->load->model('supplier/supplier_model');

		//$data['supplier_records']=$this->supplier_model->get_records();

		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();

		$this->load->model('admin/finance_model');

		$data['temp'] = $this->finance_model->get_active_fin_year_descr();

		$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));

		$data['to'] = date('d-m-Y');

		$data['supp_id'] = "";

		$data['color_id'] = "";
		$this->load->model('category/category_model');

		$data['color_records'] = $this->category_model->get_sticker_colour();
		$this->load->model('bags/bag_purchase_model');

		$data['records'] = array();

		$data['main_content'] = 'reports/bmw_sticker/view_bmw_sticker_inward';

		$this->load->view('includes/template', $data);
	}

	function get_bmw_parameter_inward()

	{

		$data['title'] = "Report-Inward Summary (BMW Bags)";

		$this->load->model('supplier/supplier_model');

		$data['supplier_records'] = $this->supplier_model->get_records();
		$this->load->model('category/category_model');

		$data['color_records'] = $this->category_model->get_sticker_colour();
		$data['from'] = $this->input->post('from');

		$data['to'] = $this->input->post('to');

		$data['color_id'] = $this->input->post('color_id');

		$data['supp_id'] = $this->input->post('supp_id');
		$this->load->model('barcode/barcode_model');

		$data['records'] = $this->barcode_model->get_bmw_sticker_records();
		$data['main_content'] = 'reports/bmw_sticker/view_bmw_sticker_inward';

		$this->load->view('includes/template', $data);
	}

	function print_bmw_sticker_inward()

	{

		$this->load->model('supplier/supplier_model');

		$data['supplier_records'] = $this->supplier_model->get_records();

		$this->load->model('category/category_model');

		$data['color_records'] = $this->category_model->get_sticker_colour();
		$data['from'] = $this->input->post('from');

		$data['to'] = $this->input->post('to');

		$data['color_id'] = $this->input->post('color_id');

		$data['supp_id'] = $this->input->post('supp_id');
		$this->load->model('barcode/barcode_model');

		$data['records'] = $this->barcode_model->get_bmw_sticker_records();

		$this->load->view('prints/print_bmw_sticker_inward', $data);
	}

	function view_bmw_sticker_inwards_details()

	{

		$data['title'] = "Report-Inward Statement Details (BMW Sticker)";

		$this->load->model('supplier/supplier_model');

		$data['supplier_records'] = $this->supplier_model->get_records();

		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();
		$this->load->model('admin/finance_model');

		$data['temp'] = $this->finance_model->get_active_fin_year_descr();

		$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));

		$data['to'] = date('d-m-Y');

		$data['supp_id'] = "";

		$data['color_id'] = "";
		$this->load->model('category/category_model');

		$data['color_records'] = $this->category_model->get_sticker_colour();

		$this->load->model('bags/bag_purchase_model');

		$data['records'] = array();

		$data['main_content'] = 'reports/bmw_sticker/view_bmw_sticker_inward_details';

		$this->load->view('includes/template', $data);
	}

	function get_bmw_sticker_parameter_inward_details()

	{

		$data['title'] = "Report-Inward Statement Details (BMW Bags)";

		$this->load->model('supplier/supplier_model');

		$data['supplier_records'] = $this->supplier_model->get_records();
		$this->load->model('category/category_model');

		$data['color_records'] = $this->category_model->get_sticker_colour();
		$data['from'] = $this->input->post('from');

		$data['to'] = $this->input->post('to');

		$data['color_id'] = $this->input->post('color_id');

		$data['supp_id'] = $this->input->post('supp_id');
		$this->load->model('barcode/barcode_model');

		$data['records'] = $this->barcode_model->get_bmw_sticker_record_details();
		$data['main_content'] = 'reports/bmw_sticker/view_bmw_sticker_inward_details';

		$this->load->view('includes/template', $data);
	}

	function view_barcode_sticker_stock_statement()

	{

		$data['title'] = "Report-Stock Statement (BMW Sticker)";

		$this->load->model('admin/finance_model');

		$data['temp'] = $this->finance_model->get_active_fin_year_descr();

		$data['from'] = $data['temp']->from_date;

		$data['to'] = date('Y-m-d');

		$data['supp_id'] = "";

		$data['bag_id'] = "";

		$data['cash'] = "";

		$data['cheque'] = "";

		$data['cancel'] = "";
		$this->load->model('division/pmc_division_model');

		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/schema_view_model');

		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();

		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bags_purchase_model');

		$data['records'] = array();

		$data['main_content'] = 'reports/bmw_sticker/view_bmw_sticker_stock_stmt';

		$this->load->view('includes/template', $data);
	}
	function bmw_sticker_stock_statement()

	{

		$data['title'] = "Report-Stock Statement (BMW Bags)";

		$data['from'] = $this->input->post('from');

		$data['to'] = $this->input->post('to');

		$data['supp_id'] = "";

		$data['bag_id'] = "";

		$data['cash'] = "";

		$data['cheque'] = "";

		$data['cancel'] = "";

		$this->load->model('division/pmc_division_model');

		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/schema_view_model');

		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();

		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bag_purchase_model');

		$data['purchase_rec'] = $this->bag_purchase_model->get_bmw_sticker_min_stock_details();
		$data['main_content'] = 'reports/bmw_sticker/view_bmw_sticker_stock_stmt';

		$this->load->view('includes/template', $data);
	}

	function view_bmw_sticker_minimum_stock()

	{

		$data['title'] = "Report-Minimum Level Stock";

		$this->load->model('supplier/supplier_model');

		$data['supplier_records'] = $this->supplier_model->get_records();

		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();
		$this->load->model('admin/finance_model');

		$data['temp'] = $this->finance_model->get_active_fin_year_descr();

		$data['from'] = $data['temp']->from_date;

		$data['to'] = date('d-m-Y');

		$data['supp_id'] = "";

		$data['bag_id'] = "";
		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bags_purchase_model');

		$data['records'] = array();

		$data['main_content'] = 'reports/bmw_sticker/view_bmw_sticker_min_stock';

		$this->load->view('includes/template', $data);
	}

	function get_bmw_sticker_minimum_stock()

	{

		$data['title'] = "Report-Minimum Level Stock";

		$this->load->model('supplier/supplier_model');

		$data['supplier_records'] = $this->supplier_model->get_records();

		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();
		$data['from'] = $this->input->post('from');

		$data['to'] = $this->input->post('to');

		$data['supp_id'] = "";

		$data['bag_id'] = "";
		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bags_purchase_model');

		$data['records'] = array();
		$this->load->model('bags/bag_purchase_model');

		$data['records'] = $this->bag_purchase_model->get_min_level_bmw_sticker_stock_details();
		$data['main_content'] = 'reports/bmw_sticker/view_bmw_sticker_min_stock';

		$this->load->view('includes/template', $data);
	}

	function view_bmw_sticker_reorder_stock()

	{

		$data['title'] = "Report-Reorder Level Stock";

		$this->load->model('supplier/supplier_model');

		$data['supplier_records'] = $this->supplier_model->get_records();

		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();
		$this->load->model('admin/finance_model');

		$data['temp'] = $this->finance_model->get_active_fin_year_descr();

		$data['from'] = $data['temp']->from_date;

		$data['to'] = date('d-m-Y');

		$data['supp_id'] = "";

		$data['bag_id'] = "";

		$data['cash'] = "";

		$data['cheque'] = "";

		$data['cancel'] = "";
		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bags_purchase_model');

		$data['records'] = array();

		$data['main_content'] = 'reports/bmw_sticker/view_bmw_sticker_reordered_stock';

		$this->load->view('includes/template', $data);
	}

	function get_bmw_sticker_reorder_stock()

	{

		$data['title'] = "Report-Reorder Level Stock";

		$this->load->model('supplier/supplier_model');

		$data['supplier_records'] = $this->supplier_model->get_records();

		$data['supplier_records'] = $this->supplier_model->get_records_sort_by_order();
		$data['from'] = "";

		$data['to'] = $this->input->post('to');

		$data['supp_id'] = "";

		$data['bag_id'] = "";
		$this->load->model('bags/bags_master_model');

		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bag_purchase_model');

		$data['records'] = $this->bag_purchase_model->get_bmw_sticker_reorder_level_stock_details();
		$data['main_content'] = 'reports/bmw_sticker/view_bmw_sticker_reordered_stock';

		$this->load->view('includes/template', $data);
	}

	//////////////////////Report Black Bag///////////////////////////////////////////////////

	function view_black_bag_stock_statement()

	{

		$data['title'] = "Report-Stock Statement (Black Bags)";

		$this->load->model('admin/finance_model');

		$data['temp'] = $this->finance_model->get_active_fin_year_descr();

		$data['from'] = $data['temp']->from_date;

		$data['to'] = date('Y-m-d');

		$data['supp_id'] = "";

		$data['bag_id'] = "";

		$data['cash'] = "";

		$data['cheque'] = "";

		$data['cancel'] = "";
		/*$this->load->model('division/pmc_division_model');

		$data['pmc_divison_records']=$this->pmc_division_model->get_records();
		$this->load->model('category/schema_view_model');

		$data['schema_records']=$this->schema_view_model->get_records_sort_by_order();

		$this->load->model('bags/bags_master_model');

		$data['bags_records']=$this->bags_master_model->get_records();
		$this->load->model('bags/bags_purchase_model');

		$data['records']=array(); */

		$data['main_content'] = 'reports/bmw_bags/view_black_bags_stock_stmt';

		$this->load->view('includes/template', $data);
	}

	function black_bags_stock_statement()

	{

		$data['title'] = "Report-Stock Statement (BMW Bags)";

		$data['from'] = $this->input->post('from');

		$data['to'] = $this->input->post('to');

		$data['supp_id'] = "";

		$data['bag_id'] = "";

		$data['cash'] = "";

		$data['cheque'] = "";

		$data['cancel'] = "";
		$this->load->model('bags/bag_purchase_model');

		$data['purchase_rec'] = $this->bag_purchase_model->get_black_bags_stock_details();
		$data['main_content'] = 'reports/bmw_bags/view_black_bags_stock_stmt';

		$this->load->view('includes/template', $data);
	}

	function view_recent_barcode()
	{

		$data['title'] = "Report-Recent Barcode";

		$this->load->model('report_model/report_model');

		$data['record_bags'] = $this->report_model->get_recent_barcode();

		$data['main_content'] = 'barcode/view_recent_barcode';

		$this->load->view('includes/template', $data);
	}

	function view_return_waste_collection_details()

	{

		$data['title'] = "Report-Return Waste Collection";
		$this->load->model('waste_collection/waste_model');

		$data['waste_records'] = $this->waste_model->get_return_waste_collection_records();

		$data['main_content'] = 'waste_collection/return_waste_collection_report';
		$this->load->view('includes/template', $data);
	}
	///////////////////////////Zone Details////////////////////////

	function view_zone_details()
	{
		$data['title'] = "Report-Zone";
		$this->load->model('category/category_model');
		$data['zone_records'] = $this->category_model->get_records_sort_by_order_zone();
		$data['main_content'] = 'barcode/view_zone_report';
		$this->load->view('includes/template', $data);
	}
	/*

	function get_listing()
	{
	$data['title'] = "Report-Mixed Occupier Listing";
	$data['corporation_id']=$this->input->post('corpo');
	$data['division_id']=$this->input->post('division');
	$data['direct']=$this->input->post('direct');
	$data['occu_schema_id']=$this->input->post('occu_schema_id');
	$data['from']=date('d-m-Y',strtotime($this->input->post('from')));
	$data['sorto']=$this->input->post('sorto');
	$data['close_occupier']=$this->input->post('close_occupier');
	$data['zone']=$this->input->post('zone');
	$data['city']=$this->input->post('city');
	$data['occu_area']=$this->input->post('city');
	$data['category']=$this->input->post('category');
	$data['show']=0;
	$data['medical_id']=$this->input->post('medical_id');
	$data['doc_id']=$this->input->post('doc_id');
	$data['occupier_id']=$this->input->post('occupier_id');
	$this->load->model('pmc_model/pmc_location_model');
	$data['zone_records'] =$this->pmc_location_model->get_zone_records();

	$this->load->model('pmc_model/pmc_area_model');
	$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();

	$data['occu_ward']=$this->input->post('occu_ward');

	$data['occu_location_id']=$this->input->post('occu_location_id');
	$this->load->model('category/schema_view_model');

	//$data['schema_records']=$this->schema_view_model->get_records();

	$data['schema_records']=$this->schema_view_model->get_records_sort_by_order();
	$this->load->model('medical/pmc_medical_model');

	$data['medical_records']=$this->pmc_medical_model->get_records_medical();

	$data['medical_records']=$this->pmc_medical_model->get_records_sort_by_order();

	$this->load->model('medical/pmc_medical_model');

	$data['medical_rec']=$this->pmc_medical_model->get_records_sort_by_order_qual();
	$this->load->model('pmc_model/pmc_ward_model');

	$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
	$this->load->model('pmc_model/pmc_location_model');

	$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
	$this->load->model('report_model/report_model');
	$data['pmc_divison_records']=$this->report_model->get_division_change();

	$this->load->model('report_model/report_model');
	$data['occu_parent']=$this->report_model->get_parent_only();

	$this->load->model('category/category_model');
	$data['category_records']=$this->category_model->get_records_sort_by_order();

	$this->load->model('report_model/report_model');
	$data['record_occu']=$this->report_model->get_list();

	$data['main_content'] = 'reports/occupier_listing/mixed_occupier_listing';
	$this->load->view('includes/template', $data);
}
	 */



	///// MIXED parent and child - Working
	function view_mixed_occupier_child() // show only child
	{
		$data['title'] = "Report-Mixed Occupier Listing";
		$data['corporation_id'] = $this->input->post('corpo');
		$data['division_id'] = $this->input->post('division');
		$data['direct'] = $this->input->post('direct');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['sorto'] = $this->input->post('sorto');
		$data['close_occupier'] = $this->input->post('close_occupier');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_area'] = $this->input->post('city');
		$data['category'] = $this->input->post('category');
		$data['show'] = 0;
		$data['medical_id'] = $this->input->post('medical_id');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['doc_id'] = $this->input->post('doc_id');
		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('report_model/report_model');
		$data['record_occu'] = $this->report_model->get_only_child();

		$this->load->model('report_model/report_model');
		$data['occu_parent'] = $this->report_model->get_parent_only();


		$data['occu_ward'] = $this->input->post('occu_ward');

		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$this->load->model('category/schema_view_model');

		//$data['schema_records']=$this->schema_view_model->get_records();

		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('medical/pmc_medical_model');

		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();

		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();

		$this->load->model('medical/pmc_medical_model');

		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');

		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');

		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('report_model/report_model');

		$data['pmc_divison_records'] = $this->report_model->get_division_change();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records_sort_by_order();

		$this->load->model('report_model/report_model');
		$data['record_occu'] = $this->report_model->get_only_child();

		$data['main_content'] = 'reports/occupier_listing/mixed_occupier_listing';
		$this->load->view('includes/template', $data);
	}


	function get_mixed_occupier_parent() // get parent
	{
		$data['title'] = "Report-Mixed Occupier Listing";
		$data['corporation_id'] = $this->input->post('corpo');
		$data['division_id'] = $this->input->post('division');
		$data['direct'] = $this->input->post('direct');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['sorto'] = $this->input->post('sorto');
		$data['close_occupier'] = $this->input->post('close_occupier');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_area'] = $this->input->post('city');
		$data['category'] = $this->input->post('category');
		$data['show'] = 0;
		$data['medical_id'] = $this->input->post('medical_id');
		$data['doc_id'] = $this->input->post('doc_id');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('report_model/report_model');
		$data['record_occu'] = $this->report_model->get_parent_record();

		$this->load->model('report_model/report_model');
		$data['occu_parent'] = $this->report_model->get_parent_only();

		$data['occu_ward'] = $this->input->post('occu_ward');

		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$this->load->model('category/schema_view_model');

		//$data['schema_records']=$this->schema_view_model->get_records();

		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();

		$this->load->model('medical/pmc_medical_model');

		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();

		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();

		$this->load->model('medical/pmc_medical_model');

		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');

		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');

		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('report_model/report_model');

		$data['pmc_divison_records'] = $this->report_model->get_division_change();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records_sort_by_order();

		$data['main_content'] = 'reports/occupier_listing/mixed_occupier_listing';
		$this->load->view('includes/template', $data);
	}

	function print_mixed_occupier_listing()
	{
		$data['title'] = "Report-Mixed Occupier Listing";
		$data['corporation_id'] = $this->input->post('corpo');
		$data['division_id'] = $this->input->post('division');
		$data['direct'] = $this->input->post('direct');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['sorto'] = $this->input->post('sorto');
		$data['close_occupier'] = $this->input->post('close_occupier');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_area'] = $this->input->post('city');
		$data['category'] = $this->input->post('category');
		$data['show'] = 0;
		$data['medical_id'] = $this->input->post('medical_id');
		$data['doc_id'] = $this->input->post('doc_id');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('report_model/report_model');
		$data['record_occu'] = $this->report_model->get_parent_record();

		$this->load->model('report_model/report_model');
		$data['occu_parent'] = $this->report_model->get_parent_only();

		$data['occu_ward'] = $this->input->post('occu_ward');

		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$this->load->model('category/schema_view_model');

		//$data['schema_records']=$this->schema_view_model->get_records();

		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();

		$this->load->model('medical/pmc_medical_model');

		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();

		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();

		$this->load->model('medical/pmc_medical_model');

		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');

		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');

		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('report_model/report_model');

		$data['pmc_divison_records'] = $this->report_model->get_division_change();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records_sort_by_order();

		$this->load->view('prints/print_mixed_occupier_listing', $data);
	}



	function export_mixed_occupier_listing()
	{
		$data['title'] = "Report-Mixed Occupier Listing";
		$data['corporation_id'] = $this->input->post('corpo');
		$data['division_id'] = $this->input->post('division');
		$data['direct'] = $this->input->post('direct');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['sorto'] = $this->input->post('sorto');
		$data['close_occupier'] = $this->input->post('close_occupier');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_area'] = $this->input->post('city');
		$data['category'] = $this->input->post('category');
		$data['show'] = 0;
		$data['medical_id'] = $this->input->post('medical_id');
		$data['doc_id'] = $this->input->post('doc_id');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('report_model/report_model');
		$data['record_occu'] = $this->report_model->get_parent_record();

		$this->load->model('report_model/report_model');
		$data['occu_parent'] = $this->report_model->get_parent_only();

		$data['occu_ward'] = $this->input->post('occu_ward');

		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$this->load->model('category/schema_view_model');

		//$data['schema_records']=$this->schema_view_model->get_records();

		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();

		$this->load->model('medical/pmc_medical_model');

		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();

		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();

		$this->load->model('medical/pmc_medical_model');

		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');

		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');

		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('report_model/report_model');

		$data['pmc_divison_records'] = $this->report_model->get_division_change();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_records_sort_by_order();

		$this->load->view('excel_reports/export_mixed_occupier_listing', $data);
	}

	/////////	Sticker Statement

	function view_sticker_statement()
	{
		$data['title'] = "Sticker Statement";
		$data['from'] = date('d-m-Y');
		$data['to'] = date('d-m-Y');
		$data['main_content'] = 'reports/bmw_bags/view_sticker_statement';
		$this->load->view('includes/template', $data);
	}

	function get_sticker_statement()
	{
		$data['title'] = "Sticker Statement";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$this->load->model('report_model/report_model');
		$data['records'] = $this->report_model->get_barcode_invoice_list($data['from'], $data['to']);
		$data['main_content'] = 'reports/bmw_bags/view_sticker_statement';
		$this->load->view('includes/template', $data);
	}

	function print_sticker_statement()
	{
		$data['title'] = "Sticker Statement";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('report_model/report_model');
		$data['records'] = $this->report_model->get_barcode_invoice_list($data['from'], $data['to']);
		$this->load->view('prints/print_sticker_statement', $data);
	}

	function export_sticker_statement()
	{
		$data['title'] = "Sticker Statement";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('report_model/report_model');
		$data['records'] = $this->report_model->get_barcode_invoice_list($data['from'], $data['to']);
		$this->load->view('excel_reports/export_sticker_statement', $data);
	}


	function view_occupier_frequency()
	{
		$data['title'] = "Occupier Frequency";
		$data['vehicle_frequency'] = "";

		$data['main_content'] = 'reports/list_occupier_frequency';
		$this->load->view('includes/template', $data);
	}

	function get_occupier_frequency()
	{
		$data['title'] = "Occupier Frequency";
		$data['vehicle_frequency'] = $this->input->post('vehicle_frequency');

		$this->load->model('report_model/report_model');
		$data['records'] = $this->report_model->get_occu_frequency();

		$data['main_content'] = 'reports/list_occupier_frequency';
		$this->load->view('includes/template', $data);
	}

	//Stock Adjustment

	function view_stock_adjustment()

	{
		$data['title'] = "Report-Stock Adjustment";

		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = $data['temp']->from_date;
		$data['to'] = date('Y-m-d');

		$data['bag_id'] = "";

		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();

		$this->load->model('bags/bags_master_model');
		$data['records'] = array();

		$data['main_content'] = 'reports/bmw_bags/view_stock_adjustment';
		$this->load->view('includes/template', $data);
	}

	function get_stock_adjustment()

	{
		$data['title'] = "Report-Stock Adjustment";

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['bag_id'] = $this->input->post('bag_id');

		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();
		$data['records'] = $this->bags_master_model->get_stockadjustment();

		$data['main_content'] = 'reports/bmw_bags/view_stock_adjustment';
		$this->load->view('includes/template', $data);
	}

	function print_stock_adjustment()

	{
		$data['title'] = "Report Print-Stock Adjustment";

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['bag_id'] = $this->input->post('bag_id');

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();
		$data['records'] = $this->bags_master_model->get_stockadjustment();

		$this->load->view('prints/print_stock_adjustment', $data);
	}

	function export_stock_adjustment()
	{
		$data['title'] = "Report Print-Stock Adjustment";

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['bag_id'] = $this->input->post('bag_id');

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();
		$data['records'] = $this->bags_master_model->get_stockadjustment();

		$this->load->view('excel_reports/export_stock_adjustment', $data);
	}

	//Internal Transfer

	function view_internal_transfer()
	{

		$data['title'] = "Report-Internal Transfer";

		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = $data['temp']->from_date;
		$data['to'] = date('Y-m-d');

		$data['bag_id'] = "";
		$data['department'] = "";

		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();

		$this->load->model('setup/setup_model');
		$data['department_records'] = $this->setup_model->get_department_list();

		$this->load->model('bags/bags_master_model');
		$data['records'] = array();

		$data['main_content'] = 'reports/bmw_bags/view_internal_transfer';
		$this->load->view('includes/template', $data);
	}

	function get_internal_transfer()

	{
		$data['title'] = "Report-Internal Transfer";

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['bag_id'] = $this->input->post('bag_id');
		$data['department'] = $this->input->post('department');

		$this->load->model('setup/setup_model');
		$data['department_records'] = $this->setup_model->get_department_list();

		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();
		$data['records'] = $this->bags_master_model->get_internalTransfer();

		$data['main_content'] = 'reports/bmw_bags/view_internal_transfer';
		$this->load->view('includes/template', $data);
	}

	function print_internal_transfer()
	{
		$data['title'] = "Report-Internal Transfer";

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['bag_id'] = $this->input->post('bag_id');
		$data['department'] = $this->input->post('department');

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('setup/setup_model');
		$data['department_records'] = $this->setup_model->get_department_list();

		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();
		$data['records'] = $this->bags_master_model->get_internalTransfer();

		$this->load->view('prints/print_internal_transfer', $data);
	}

	function export_internal_transfer()
	{
		$data['title'] = "Report-Internal Transfer";

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['bag_id'] = $this->input->post('bag_id');
		$data['department'] = $this->input->post('department');

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('setup/setup_model');
		$data['department_records'] = $this->setup_model->get_department_list();

		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();
		$data['records'] = $this->bags_master_model->get_internalTransfer();

		$this->load->view('excel_reports/export_internal_transfer', $data);
	}


	/////////////////////////// Invoice Renewal ///////////////////////////////////////

	function view_invoice_renewal()
	{
		$data['title'] = "Invoice Renewal";
		$data['corporation_id'] = "";
		$data['division_id'] = "";
		$data['direct'] = "";
		$data['occu_schema_id'] = "";
		$data['category'] = "";
		$data['medical_id'] = "";
		$data['doc_id'] = "";
		$data['occu_ward'] = "";
		$data['occu_location_id'] = "";
		$data['occu_pin'] = "";
		$data['sorto'] = "";
		$data['zone'] = "";
		$data['city'] = "";
		$data['show'] = 1;
		$data['occu_pin'] = "";
		$data['from'] = date('Y-m-d');

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$data['close_occupier'] = "";
		$this->load->model('medical/pmc_medical_model');
		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();
		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('medical/pmc_medical_model');
		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = array();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');
		$data['record_occu_list'] = array();
		$data['main_content'] = 'reports/account/view_invoice_renewal';
		$this->load->view('includes/template', $data);
	}

	function get_invoice_renewal()
	{
		$data['title'] = "Invoice Renewal";
		$data['corporation_id'] = $this->input->post('corpo');
		$data['division_id'] = $this->input->post('division');
		$data['direct'] = $this->input->post('direct');
		$data['category'] = $this->input->post('category');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['from'] = $this->input->post('from');
		$data['sorto'] = $this->input->post('sorto');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['show'] = 0;
		$data['medical_id'] = $this->input->post('medical_id');
		$data['doc_id'] = $this->input->post('doc_id');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$data['close_occupier'] = $this->input->post('close_occupier');
		$this->load->model('medical/pmc_medical_model');
		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();
		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('medical/pmc_medical_model');
		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('report_model/report_model');
		$data['pmc_divison_records'] = $this->report_model->get_division_change();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');
		$data['record_occu_list'] = $this->report_model->get_invoice_renewal_details();
		$data['main_content'] = 'reports/account/view_invoice_renewal';
		$this->load->view('includes/template', $data);
	}


	function print_invoice_renewal()
	{
		$data['title'] = "Invoice Renewal";
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$data['corporation_id'] = $this->input->post('corpo');
		$data['division_id'] = $this->input->post('division');
		$data['direct'] = $this->input->post('direct');
		$data['category'] = $this->input->post('category');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['from'] = $this->input->post('from');
		$data['sorto'] = $this->input->post('sorto');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['show'] = 0;
		$data['medical_id'] = $this->input->post('medical_id');
		$data['doc_id'] = $this->input->post('doc_id');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$data['close_occupier'] = $this->input->post('close_occupier');
		$this->load->model('medical/pmc_medical_model');
		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();
		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('medical/pmc_medical_model');
		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('report_model/report_model');
		$data['pmc_divison_records'] = $this->report_model->get_division_change();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');
		$data['record_occu_list'] = $this->report_model->get_invoice_renewal_details();

		$this->load->view('prints/print_invoice_renewal', $data);
	}

	function export_invoice_renewal()
	{
		$data['title'] = "Invoice Renewal";
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$data['corporation_id'] = $this->input->post('corpo');
		$data['division_id'] = $this->input->post('division');
		$data['direct'] = $this->input->post('direct');
		$data['category'] = $this->input->post('category');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['from'] = $this->input->post('from');
		$data['sorto'] = $this->input->post('sorto');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['show'] = 0;
		$data['medical_id'] = $this->input->post('medical_id');
		$data['doc_id'] = $this->input->post('doc_id');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$data['close_occupier'] = $this->input->post('close_occupier');
		$this->load->model('medical/pmc_medical_model');
		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();
		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('medical/pmc_medical_model');
		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('report_model/report_model');
		$data['pmc_divison_records'] = $this->report_model->get_division_change();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');
		$data['record_occu_list'] = $this->report_model->get_invoice_renewal_details();

		$this->load->view('excel_reports/export_invoice_renewal', $data);
	}


	//////////////  Occupier  Online Payment //////

	function view_occupier_online_payment()
	{
		$data['title'] = "Report-Online Payment";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$data['occupier_id'] = "";
		$data['cust_code'] = "";
		$data['from'] = date('d-m-Y');
		$data['to'] = date('d-m-Y');

		$data['record_occu_payment'] = array();
		$data['main_content'] = 'reports/occupier_listing/online_payment_details';
		$this->load->view('includes/template', $data);
	}

	function get_occupier_online_payment()
	{
		//$data['title'] = "Report-Discontinued Occupiers";
		$data['title'] = "Report-Online Payment";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();


		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['occupier_id'] = $this->input->post('occupier_id');

		$this->load->model('report_model/report_model');
		$data['record_occu_payment'] = $this->report_model->get_online_payment_report();
		$data['main_content'] = 'reports/occupier_listing/online_payment_details';
		$this->load->view('includes/template', $data);
	}

	function print_online_payment()
	{
		$data['title'] = "Report-Online Payment";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['occupier_id'] = $this->input->post('occupier_id');

		$this->load->model('report_model/report_model');
		$data['record_occu_payment'] = $this->report_model->get_online_payment_report();

		$this->load->view('prints/print_occupier_online_payment', $data);
	}
	////Online Payment Failure

	function view_occupier_online_payment_failure()
	{
		$data['title'] = "Report-Online Payment";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$data['occupier_id'] = "";
		$data['cust_code'] = "";
		$data['from'] = date('d-m-Y');
		$data['to'] = date('d-m-Y');

		$data['record_occu_payment'] = array();
		$data['main_content'] = 'reports/occupier_listing/online_payment_failure';
		$this->load->view('includes/template', $data);
	}

	function get_occupier_online_payment_failure()
	{
		$data['title'] = "Report-Discontinued Occupiers";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();


		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['occupier_id'] = $this->input->post('occupier_id');

		$this->load->model('report_model/report_model');
		$data['record_occu_payment'] = $this->report_model->get_online_payment_failure();
		$data['main_content'] = 'reports/occupier_listing/online_payment_failure';
		$this->load->view('includes/template', $data);
	}


	function print_occupier_online_payment_failure()
	{
		$data['title'] = "Report-Discontinued Occupiers";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();


		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['occupier_id'] = $this->input->post('occupier_id');

		$this->load->model('report_model/report_model');
		$data['record_occu_payment'] = $this->report_model->get_online_payment_failure();

		$this->load->view('prints/print_occupier_online_payment_failure', $data);
	}
	////invoice due report  //for Thane by sonam

	function view_occupier_invoice_due_report()
	{
		$data['title'] = "Report-Occupier Details";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$this->load->model('admin/Finance_model');
		$data['finance_records'] = $this->Finance_model->get_records();

		$this->load->model('category/category_model');
		$data['zone_list'] = $this->category_model->get_zone_list();

		$data['occupier_id'] = "";
		$data['zone'] = "";
		$data['from'] = date('d-m-Y');
		$data['to'] = date('d-m-Y');
		$data['records'] = array();
		$data['main_content'] = 'reports/occupier_listing/view_occupier_invoice_due';
		$this->load->view('includes/template', $data);
	}

	function get_occupier_invoice_due_report()
	{
		$data['title'] = "Report-Occupier Details";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$this->load->model('admin/Finance_model');
		$data['finance_records'] = $this->Finance_model->get_records();

		$this->load->model('category/category_model');
		$data['zone_list'] = $this->category_model->get_zone_list();

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['zone'] = $this->input->post('zone_id');

		$this->load->model('report_model/report_model');
		$data['records'] = $this->report_model->get_occupier_invoice_due_report();
		$data['main_content'] = 'reports/occupier_listing/view_occupier_invoice_due';
		$this->load->view('includes/template', $data);
	}


	function print_occupier_invoice_due_report()
	{
		$data['title'] = "Report-Discontinued Occupiers";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();


		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['zone'] = $this->input->post('zone_id');

		$this->load->model('report_model/report_model');
		$data['records'] = $this->report_model->get_occupier_invoice_due_report();

		$this->load->view('prints/print_occupier_invoice_due', $data);
	}
	function export_occupier_invoice_due_report()
	{
		$data['title'] = "Report-Discontinued Occupiers";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();


		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['zone'] = $this->input->post('zone_id');

		$this->load->model('report_model/report_model');
		$data['records'] = $this->report_model->get_occupier_invoice_due_report();

		$this->load->view('excel_reports/export_occupier_invoice_due', $data);
	}
	////occupier wise waste collection    //for Thane by sonam

	function view_waste_collection_report()
	{
		$data['title'] = "Report-Occupier Details";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$this->load->model('admin/Finance_model');
		$data['finance_records'] = $this->Finance_model->get_records();

		$this->load->model('category/category_model');
		$data['zone_list'] = $this->category_model->get_zone_list();

		$data['occupier_id'] = "";
		$data['zone'] = "";
		$data['from'] = date('d-m-Y');
		$data['to'] = date('d-m-Y');
		$data['records'] = array();
		$data['main_content'] = 'reports/occupier_listing/view_occupier_waste_details';
		$this->load->view('includes/template', $data);
	}

	function get_waste_collection_report()
	{
		$data['title'] = "Report-Occupier Details";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$this->load->model('admin/Finance_model');
		$data['finance_records'] = $this->Finance_model->get_records();

		$this->load->model('category/category_model');
		$data['zone_list'] = $this->category_model->get_zone_list();

		$data['occupier_id'] = "";
		$data['zone'] = "";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$this->load->model('report_model/report_model');
		$data['records'] = $this->report_model->get_occupier_waste_report();
		$data['main_content'] = 'reports/occupier_listing/view_occupier_waste_details';
		$this->load->view('includes/template', $data);
	}


	function print_waste_collection_report()
	{
		$data['title'] = "Report-Occupier Details";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('admin/Finance_model');
		$data['finance_records'] = $this->Finance_model->get_records();

		$this->load->model('category/category_model');
		$data['zone_list'] = $this->category_model->get_zone_list();

		$data['occupier_id'] = "";
		$data['zone'] = "";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$this->load->model('report_model/report_model');
		$data['records'] = $this->report_model->get_occupier_waste_report();

		$this->load->view('prints/print_occupier_waste_details', $data);
	}
	////City wise Invoice and outstanding report    //for Thane by sonam

	function view_city_wise_outstanding_report()
	{
		$data['title'] = "Report-City Wise Outstanding Details";

		$data['from'] = date('Y-m-01');
		$data['to'] = date('Y-m-d');
		$data['division'] = $this->input->post('division');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['bagsales'] = "YES";
		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();

		$this->load->model('report_model/report_model');
		$data['records'] = $this->report_model->view_city_wise_outstanding_report($data['from'], $data['to']);
		$data['main_content'] = 'reports/account/view_city_wise_outstanding';
		$this->load->view('includes/template', $data);
	}

	function get_city_wise_outstanding_report()
	{
		$data['title'] = "Report-City Wise Outstanding Details";

		$data['from'] = date('Y-m-d', strtotime($this->input->post('from')));
		$data['to'] = date('Y-m-d', strtotime($this->input->post('to')));
		$data['division'] = $this->input->post('division');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['bagsales'] = $this->input->post('bagsales');
		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();

		$this->load->model('report_model/report_model');
		$data['records'] = $this->report_model->view_city_wise_outstanding_report($data['from'], $data['to']);
		$data['main_content'] = 'reports/account/view_city_wise_outstanding';
		$this->load->view('includes/template', $data);
	}

	function print_city_wise_outstanding_report()
	{
		$data['title'] = "Report-City Wise Outstanding Details";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['division'] = $this->input->post('division');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$data['records'] = $this->report_model->view_city_wise_outstanding_report($data['from'], $data['to']);
		$this->load->view('prints/print_city_wise_outstanding', $data);
	}

	function export_city_wise_outstanding_report()
	{
		$data['title'] = "Report-City Wise Outstanding Details";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['division'] = $this->input->post('division');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$data['records'] = $this->report_model->view_city_wise_outstanding_report($data['from'], $data['to']);
		$this->load->view('excel_reports/export_city_wise_outstanding', $data);
	}


	//Messenger Report

	function view_messenger_report()
	{
		$data['title'] = "Messenger";

		$data['from'] = date('d-m-Y');
		$data['to'] = date('d-m-Y');



		$data['main_content'] = 'reports/occupier_listing/view_messenger_report';
		$this->load->view('includes/template', $data);
	}

	function get_messenger_report()
	{
		$data['title'] = "Messenger";

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$this->load->model('report_model/report_model');
		$data['records'] = $this->report_model->get_messenger_deta($data['from'], $data['to']);

		$data['main_content'] = 'reports/occupier_listing/view_messenger_report';
		$this->load->view('includes/template', $data);
	}


	//AES New reports

	function view_monthwise_occupier_details()
	{
		$data['title'] = "Month Wise Occupier Details";
		// $data['division']="";
		// $data['zone']="";
		// $data['city']="";
		$data['occu_ward'] = "";
		$data['mpcb_zone'] = "";
		$data['zone'] = "";
		$data['city'] = "";
		$data['occu_location_id'] = "";
		$data['division_id'] = "";
		$data['category'] = "";

		$data['month'] = date('m-Y');

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		// $this->load->model('pmc_model/pmc_location_model');
		// $data['zone_records'] =$this->pmc_location_model->get_zone_records();

		// $this->load->model('pmc_model/pmc_area_model');
		// $data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();

		// $this->load->model('division/pmc_division_model');
		// $data['pmc_divison_records']=$this->pmc_division_model->get_records();

		$this->load->model('report_model/report_model');
		$data['records'] = array();


		$data['main_content'] = 'reports/account/view_monthwise_occupier_details';
		$this->load->view('includes/template', $data);
	}


	function get_monthwise_occupier_details()
	{
		$data['title'] = "Month Wise Occupier Details";
		// $data['division']=$this->input->post('division');
		// $data['zone']=$this->input->post('zone');
		// $data['city']=$this->input->post('city');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['month'] = $this->input->post('month');

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		// $this->load->model('pmc_model/pmc_location_model');
		// $data['zone_records'] =$this->pmc_location_model->get_zone_records();

		// $this->load->model('pmc_model/pmc_area_model');
		// $data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();

		// $this->load->model('division/pmc_division_model');
		// $data['pmc_divison_records']=$this->pmc_division_model->get_records();

		$this->load->model('report_model/report_model');
		$data['records'] = $this->report_model->get_monthwise_occupiers_counts();

		$data['main_content'] = 'reports/account/view_monthwise_occupier_details';
		$this->load->view('includes/template', $data);
	}

	function print_monthwise_occupier_details()
	{
		$data['title'] = "Month Wise Occupier Details";
		$data['division'] = $this->input->post('division');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['month'] = $this->input->post('month');

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$data['records'] = $this->report_model->get_monthwise_occupiers_counts();

		$this->load->view('prints/print_monthwise_occupier_details', $data);
	}

	function export_monthwise_occupier_details()
	{
		$data['title'] = "Month Wise Occupier Details";
		$data['division'] = $this->input->post('division');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['month'] = $this->input->post('month');

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$data['records'] = $this->report_model->get_monthwise_occupiers_counts();

		$this->load->view('excel_reports/export_monthwise_occupier_details', $data);
	}


	function view_monthwise_account_details()
	{
		$data['title'] = "Month Wise account details";
		$data['occu_ward'] = "";
		$data['mpcb_zone'] = "";
		$data['zone'] = "";
		$data['city'] = "";
		$data['occu_location_id'] = "";
		$data['division_id'] = "";
		$data['category'] = "";
		$data['month'] = date('m-Y');

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');
		$data['records'] = array();

		$data['main_content'] = 'reports/account/view_monthwise_account_details';
		$this->load->view('includes/template', $data);
	}

	function get_monthwise_account_details()
	{
		$data['title'] = "Month Wise account details";

		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['month'] = $this->input->post('month');
		$selectedDate = '01-' . $this->input->post('month');
		$currentMonth = date('m', strtotime($selectedDate));
		$currentYear = date('Y', strtotime($selectedDate));
		$privious_month = date('m', strtotime("$selectedDate -1 month"));
		$priviousYear = date('Y', strtotime("$selectedDate -1 month"));

		$d1 = cal_days_in_month(CAL_GREGORIAN, $currentMonth, $currentYear);
		$d2 = cal_days_in_month(CAL_GREGORIAN, $privious_month, $priviousYear);

		$data['f1'] = date('Y-m-d', strtotime($selectedDate));
		$data['t1'] = date('Y-m-d', strtotime($d1 . '-' . $currentMonth . '-' . $currentYear));
		$data['f2'] = date('Y-m-d', strtotime('01-' . $privious_month . '-' . $priviousYear));
		$data['t2'] = date('Y-m-d', strtotime($d2 . '-' . $privious_month . '-' . $priviousYear));

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();

		$this->load->model('report_model/report_model');
		$data['records'] = $this->report_model->get_monthwise_account();

		$data['main_content'] = 'reports/account/view_monthwise_account_details';
		$this->load->view('includes/template', $data);
	}

	function print_monthwise_account_details()
	{
		$data['title'] = "Month Wise account details";
		$data['division'] = $this->input->post('division');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['month'] = $this->input->post('month');
		$selectedDate = '01-' . $this->input->post('month');
		$currentMonth = date('m', strtotime($selectedDate));
		$currentYear = date('Y', strtotime($selectedDate));
		$privious_month = date('m', strtotime("$selectedDate -1 month"));
		$priviousYear = date('Y', strtotime("$selectedDate -1 month"));

		$d1 = cal_days_in_month(CAL_GREGORIAN, $currentMonth, $currentYear);
		$d2 = cal_days_in_month(CAL_GREGORIAN, $privious_month, $priviousYear);

		$data['f1'] = date('Y-m-d', strtotime($selectedDate));
		$data['t1'] = date('Y-m-d', strtotime($d1 . '-' . $currentMonth . '-' . $currentYear));
		$data['f2'] = date('Y-m-d', strtotime('01-' . $privious_month . '-' . $priviousYear));
		$data['t2'] = date('Y-m-d', strtotime($d2 . '-' . $privious_month . '-' . $priviousYear));

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$data['records'] = $this->report_model->get_monthwise_account();

		$this->load->view('prints/print_monthwise_account_details', $data);
	}

	function export_monthwise_account_details()
	{
		$data['title'] = "Month Wise account details";
		$data['division'] = $this->input->post('division');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['month'] = $this->input->post('month');
		$selectedDate = '01-' . $this->input->post('month');
		$currentMonth = date('m', strtotime($selectedDate));
		$currentYear = date('Y', strtotime($selectedDate));
		$privious_month = date('m', strtotime("$selectedDate -1 month"));
		$priviousYear = date('Y', strtotime("$selectedDate -1 month"));

		$d1 = cal_days_in_month(CAL_GREGORIAN, $currentMonth, $currentYear);
		$d2 = cal_days_in_month(CAL_GREGORIAN, $privious_month, $priviousYear);

		$data['f1'] = date('Y-m-d', strtotime($selectedDate));
		$data['t1'] = date('Y-m-d', strtotime($d1 . '-' . $currentMonth . '-' . $currentYear));
		$data['f2'] = date('Y-m-d', strtotime('01-' . $privious_month . '-' . $priviousYear));
		$data['t2'] = date('Y-m-d', strtotime($d2 . '-' . $privious_month . '-' . $priviousYear));

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$data['records'] = $this->report_model->get_monthwise_account();


		$this->load->view('excel_reports/export_monthwise_account_details', $data);
	}

	function view_collection_card_report()
	{
		$data['month'] = date('m-Y');
		$data['occu_ward'] = "";
		$data['mpcb_zone'] = "";
		$data['zone'] = "";
		$data['city'] = "";
		$data['occu_location_id'] = "";
		$data['division_id'] = "";
		$data['category'] = "";
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('occupier/Occupier_model');
		$data['records'] = '';

		$data['main_content'] = 'reports/occupier_listing/collection_card_report';
		$this->load->view('includes/template', $data);
	}

	function get_collection_card_report()
	{
		$data['month'] = $this->input->post('month');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('occupier/Occupier_model');
		$data['records'] = $this->Occupier_model->get_collection_card_record();

		$data['main_content'] = 'reports/occupier_listing/collection_card_report';
		$this->load->view('includes/template', $data);
	}

	function print_collection_card_report()
	{
		$data['month'] = $this->input->post('month');
		$this->load->model('occupier/Occupier_model');
		$data['records'] = $this->Occupier_model->get_collection_card_record();
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->view('prints/print_collection_card_report', $data);
	}

	function export_collection_card_report()
	{
		$data['month'] = $this->input->post('month');
		$this->load->model('occupier/Occupier_model');
		$data['records'] = $this->Occupier_model->get_collection_card_record();
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->view('excel_reports/export_collection_card_report', $data);
	}


	function view_direct_inward_barcode()
	{
		$data['from'] = date('Y-m-d');
		$data['to'] = date('Y-m-d');
		$data['machine_id'] = '';
		$data['status'] = '';
		$this->load->model('report_model/report_model');
		$data['records'] = $this->report_model->get_direct_inward_barcode($data['from'], $data['to']);
		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records'] = $this->vehicle_model->get_records();

		$data['main_content'] = 'reports/add_direct_inward_barcode';
		$this->load->view('includes/template', $data);
	}

	function get_direct_inward_barcode()
	{
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['machine_id'] = $this->input->post('machine_id');
		$data['status'] = $this->input->post('status');

		$this->load->model('report_model/report_model');
		$data['machine_records'] = $this->report_model->get_machine_id();
		$data['records'] = $this->report_model->get_direct_inward_barcode($data['from'], $data['to']);
		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records'] = $this->vehicle_model->get_records();

		$data['main_content'] = 'reports/add_direct_inward_barcode';
		$this->load->view('includes/template', $data);
	}

	function export_direct_inward_barcode()
	{
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['machine_id'] = $this->input->post('machine_id');
		$data['status'] = $this->input->post('status');

		$this->load->model('report_model/report_model');
		$data['machine_records'] = $this->report_model->get_machine_id();
		$data['records'] = $this->report_model->get_direct_inward_barcode($data['from'], $data['to']);

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		//$data['main_content'] = 'reports/add_direct_inward_barcode';
		$this->load->view('excel_reports/export_direct_inward_barcode', $data);
	}

	// function add_dir_inward_barcode()
	// {
	// 	$this->load->model('report_model/report_model');
	// 	$insert_id=$this->report_model->add_direct_inward_barcode_data();
	// 	if($insert_id !='')
	// 	{
	// 		$this->session->set_flashdata('success', 'Record Successfully Inserted');
	// 		redirect('reports/view_direct_inward_barcode');
	// 	}
	// }


	function add_dir_inward_barcode()
	{
		$this->load->model('report_model/report_model');
		$insert_id = $this->report_model->add_direct_inward_barcode_data();

		if ($insert_id == 0) {
			$this->session->set_flashdata('success', 'Record Successfully Saved');
			redirect('reports/view_direct_inward_barcode');
		} elseif ($insert_id == 1) {
			$this->session->set_flashdata('error', 'Barcode already exist');
			redirect('reports/view_direct_inward_barcode');
		} else {
			$this->session->set_flashdata('error', 'Unknown error');
			redirect('reports/view_direct_inward_barcode');
		}
	}

	function delete_inward_barcode()
	{
		$sno = $this->input->post('sno');
		$id = $this->input->post('post_id');
		$machine = $this->input->post('mc_id');
		$collection = $this->input->post('c_date');


		$this->load->model('accounts/debit_note');
		$data = $this->debit_note->delete_inward_barcode_data($sno, $id, $machine, $collection);
		echo 1;
	}


	function view_occupier_working_time()
	{
		$data['closed'] = '';
		$data['category_id'] = '';

		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();

		$this->load->model('occupier/Occupier_model');
		$data['records'] = array();

		$data['main_content'] = 'reports/occupier_listing/view_occupier_working_time';
		$this->load->view('includes/template', $data);
	}

	function get_occupier_working_time()
	{
		$data['closed'] = $this->input->post('closed');
		$data['category_id'] = $this->input->post('category_id');

		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();

		$this->load->model('occupier/Occupier_model');
		$data['records'] = $this->Occupier_model->get_occupier_working_time_records();

		$data['main_content'] = 'reports/occupier_listing/view_occupier_working_time';
		$this->load->view('includes/template', $data);
	}

	function print_occupier_working_time()
	{
		$data['closed'] = $this->input->post('closed');
		$data['category_id'] = $this->input->post('category_id');

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();

		$this->load->model('occupier/Occupier_model');
		$data['records'] = $this->Occupier_model->get_occupier_working_time_records();

		$this->load->view('prints/print_occupier_working_time', $data);
	}

	function export_occupier_working_time()
	{
		$data['closed'] = $this->input->post('closed');
		$data['category_id'] = $this->input->post('category_id');

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();

		$this->load->model('occupier/Occupier_model');
		$data['records'] = $this->Occupier_model->get_occupier_working_time_records();

		$this->load->view('excel_reports/export_occupier_working_time', $data);
	}

	function view_bag_ledger_details()
	{
		$data['title'] = "Report-Bag Ledger";
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = $data['temp']->from_date;
		$data['to'] = date('Y-m-d');
		$data['bag_id'] = $this->input->post('bag_id');
		$data['city_id'] = '';

		$this->load->model('company/company_model');
		$data['store_records'] = $this->company_model->get_dept_list();

		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();

		$data['records'] = array();
		$data['main_content'] = 'reports/bmw_bags/view_bag_ledger_transaction';
		$this->load->view('includes/template', $data);
	}

	function get_bag_ledger_details()
	{
		$data['title'] = "Report-Bag Ledger";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['bag_id'] = $this->input->post('bag_id');
		$data['city_id'] = $this->input->post('city_id');

		$this->load->model('company/company_model');
		$data['store_records'] = $this->company_model->get_dept_list();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('bags/bags_master_model');
		$data['bags_records'] = $this->bags_master_model->get_records();
		$this->load->model('bags/bag_purchase_model');
		$data['purchase_rec'] = $this->bag_purchase_model->get_ledger_details();

		$data['main_content'] = 'reports/bmw_bags/view_bag_ledger_transaction';
		$this->load->view('includes/template', $data);
	}


	/////////////////////// Sale Receipt detaisl  /////////////////////

	function view_sale_receipt_details()
	{
		$data['title'] = "Report-Receipt Register Statement";
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));
		$data['to'] = date('d-m-Y');

		$data['city_id'] = "";
		$data['closed'] = "0";
		$data['occupier_id'] = "";
		$data['division_id'] = "";
		$data['occupier_id'] = "";
		$data['bagreceipt'] = "3";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('occupier/occupier_model');
		$data['records'] = $this->occupier_model->get_receipt_register_with_dates();

		$data['main_content'] = 'reports/account/sale_receipt_details';
		$this->load->view('includes/template', $data);
	}

	function get_sale_receipt_details()
	{
		$data['title'] = "Report-Receipt Register Statement";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['closed'] = $this->input->post('closed');

		$fdate = date('Y-m-d', strtotime($data['from']));
		$tdate = date('Y-m-t', strtotime($data['to']));
		$year1 = date('Y',  strtotime($data['from']));
		$year2 = date('Y', strtotime($data['to']));

		$month1 = date('m',  strtotime($data['from']));
		$month2 = date('m', strtotime($data['to']));

		$data['diff'] = (($year2 - $year1) * 12) + ($month2 - $month1) + 1;
		//$data['diff'] =date('m-y', strtotime($tdate))-date('m-y', strtotime($fdate))+1;


		$data['bagreceipt'] = $this->input->post('bagreceipt');
		$data['division_id'] = $this->input->post('division_id');
		$data['city_id'] = $this->input->post('city_id');
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();

		$this->load->model('report_model/Report_model');
		$data['records'] = $this->Report_model->get_occupier_sale_receipt_details();

		$data['main_content'] = 'reports/account/sale_receipt_details';
		$this->load->view('includes/template', $data);
	}

	function print_sale_receipt_details()
	{
		$data['title'] = "Report-Receipt Register Statement";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['occupier_id'] = $this->input->post('occupier_id');

		$fdate = date('Y-m-d', strtotime($data['from']));
		$tdate = date('Y-m-t', strtotime($data['to']));
		$year1 = date('Y',  strtotime($data['from']));
		$year2 = date('Y', strtotime($data['to']));

		$month1 = date('m',  strtotime($data['from']));
		$month2 = date('m', strtotime($data['to']));

		$data['diff'] = (($year2 - $year1) * 12) + ($month2 - $month1) + 1;
		//$data['diff'] =date('m-y', strtotime($tdate))-date('m-y', strtotime($fdate))+1;


		$data['bagreceipt'] = $this->input->post('bagreceipt');
		$data['division_id'] = $this->input->post('division_id');
		$data['city_id'] = $this->input->post('city_id');
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('report_model/Report_model');
		$data['records'] = $this->Report_model->get_occupier_sale_receipt_details();

		$this->load->view('prints/print_sale_receipt_details', $data);
	}

	function export_sale_receipt_details()
	{
		$data['title'] = "Report-Receipt Register Statement";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['occupier_id'] = $this->input->post('occupier_id');

		$fdate = date('Y-m-d', strtotime($data['from']));
		$tdate = date('Y-m-t', strtotime($data['to']));
		$year1 = date('Y',  strtotime($data['from']));
		$year2 = date('Y', strtotime($data['to']));

		$month1 = date('m',  strtotime($data['from']));
		$month2 = date('m', strtotime($data['to']));

		$data['diff'] = (($year2 - $year1) * 12) + ($month2 - $month1) + 1;
		//$data['diff'] =date('m-y', strtotime($tdate))-date('m-y', strtotime($fdate))+1;


		$data['bagreceipt'] = $this->input->post('bagreceipt');
		$data['division_id'] = $this->input->post('division_id');
		$data['city_id'] = $this->input->post('city_id');
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('report_model/Report_model');
		$data['records'] = $this->Report_model->get_occupier_sale_receipt_details();

		$this->load->view('excel_reports/export_sale_receipt_details', $data);
	}


	//Direct Receipt

	function view_direct_receipt()
	{
		$corpoation = $this->session->userdata('corporation');
		if ($corpoation == 0) {
			$this->load->model('admin/Access_control');
			$data['user_records'] = $this->Access_control->get_user_names();
		} else {
			//$data['user_records'] =" ";
			$this->load->model('admin/Access_control');
			$data['user_records'] = $this->Access_control->get_user_names();
		}

		// $data['user_name'] ="";
		// $data['division_id'] ="";

		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		// $data['from']=date('d-m-Y',strtotime($data['temp']->from_date));
		// $data['to'] =date('d-m-Y');

		/*
	if($this->input->post('from')!="")
	{
		$data['from'] =$this->input->post('from');
	}
	else
	{
		$data['from']=date('d-m-Y',strtotime($data['temp']->from_date));
	}

	if($this->input->post('to') !="")
	{
		$data['to'] =$this->input->post('to');
	}
	else
	{
		$data['to'] =date('d-m-Y');
	}

	if($this->input->post('division_id') != "")
	{
		$data['division_id'] =$this->input->post('division_id');
	}
	else
	{
	$data['division_id'] ="";
	}
 */


		if ($this->uri->segment(3) != "" && $this->input->post('from') == "") {
			$data['division_id'] = $this->uri->segment(5);
			$data['from'] = $this->uri->segment(3);
			$data['to'] = $this->uri->segment(4);
			$data['user_name'] = $this->uri->segment(6);
		}

		if ($this->uri->segment(3) == "" && $this->input->post('from') != "") {
			$data['from'] = $this->input->post('from');
			$data['to'] = $this->input->post('to');
			$data['division_id'] = $this->input->post('division_id');
			$data['user_name'] = $this->input->post('user_name');
		}

		if ($this->uri->segment(3) == '' && $this->input->post('from') == '') {
			$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));
			$data['to'] = date('d-m-Y');
			$data['division_id'] = "";
			$data['user_name'] = "";
		}

		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();

		$this->load->model('accounts/debit_note');
		$data['records'] = $this->debit_note->get_direct_receipt($data['from'], $data['to'], $data['division_id'], $data['user_name']);

		$data['main_content'] = 'reports/view_direct_receipt';
		$this->load->view('includes/template', $data);
	}

	function print_direct_receipt()
	{
		$corpoation = $this->session->userdata('corporation');
		if ($corpoation == 0) {
			$this->load->model('admin/Access_control');
			$data['user_records'] = $this->Access_control->get_user_names();
		} else {
			$data['user_records'] = "";
		}

		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();

		if ($this->uri->segment(3) != "" && $this->input->post('from') == "") {
			$data['division_id'] = $this->uri->segment(5);
			$data['from'] = $this->uri->segment(3);
			$data['to'] = $this->uri->segment(4);
			$data['user_name'] = $this->uri->segment(6);
		}

		if ($this->uri->segment(3) == "" && $this->input->post('from') != "") {
			$data['from'] = $this->input->post('from');
			$data['to'] = $this->input->post('to');
			$data['division_id'] = $this->input->post('division_id');
			$data['user_name'] = $this->input->post('user_name');
		}

		if ($this->uri->segment(3) == '' && $this->input->post('from') == '') {
			$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));
			$data['to'] = date('d-m-Y');
			$data['division_id'] = "";
			$data['user_name'] = "";
		}

		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();

		$this->load->model('accounts/debit_note');
		$data['records'] = $this->debit_note->get_direct_receipt($data['from'], $data['to'], $data['division_id'], $data['user_name']);

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->view('prints/print_direct_receipt', $data);
	}

	function export_direct_receipt()
	{
		$corpoation = $this->session->userdata('corporation');
		if ($corpoation == 0) {
			$this->load->model('admin/Access_control');
			$data['user_records'] = $this->Access_control->get_user_names();
		} else {
			$data['user_records'] = "";
		}

		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();

		if ($this->uri->segment(3) != "" && $this->input->post('from') == "") {
			$data['division_id'] = $this->uri->segment(5);
			$data['from'] = $this->uri->segment(3);
			$data['to'] = $this->uri->segment(4);
			$data['user_name'] = $this->uri->segment(6);
		}

		if ($this->uri->segment(3) == "" && $this->input->post('from') != "") {
			$data['from'] = $this->input->post('from');
			$data['to'] = $this->input->post('to');
			$data['division_id'] = $this->input->post('division_id');
			$data['user_name'] = $this->input->post('user_name');
		}

		if ($this->uri->segment(3) == '' && $this->input->post('from') == '') {
			$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));
			$data['to'] = date('d-m-Y');
			$data['division_id'] = "";
			$data['user_name'] = "";
		}

		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();

		$this->load->model('accounts/debit_note');
		$data['records'] = $this->debit_note->get_direct_receipt($data['from'], $data['to'], $data['division_id'], $data['user_name']);

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->view('excel_reports/export_direct_receipt', $data);
	}

	function get_direct_receipt()
	{
		$data['user_name'] = $this->input->post('user_name');
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['division_id'] = $this->input->post('division_id');

		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();

		$this->load->model('admin/Access_control');
		$data['user_records'] = $this->Access_control->get_user_names();

		$this->load->model('accounts/debit_note');
		$data['records'] = $this->debit_note->get_direct_receipt();

		$data['main_content'] = 'reports/view_direct_receipt';
		$this->load->view('includes/template', $data);
	}

	function add_direct_receipt()
	{
		$from = trim($this->input->post('from'));
		$to = trim($this->input->post('to'));
		$division_id = trim($this->input->post('division_id'));
		$user_name = trim($this->input->post('user_name'));

		$this->load->model('accounts/debit_note');
		$insert_id = $this->debit_note->add_direct_receipt_data();
		if ($insert_id != '') {
			$this->session->set_flashdata('success', 'Record Successfully Inserted');
		} else {
			$this->session->set_flashdata('error', 'Record was already present ');
		}
		// redirect('reports/view_direct_receipt');
		redirect("reports/view_direct_receipt/" . $from . '/' . $to . '/' . $division_id . '/' . $user_name);
	}


	function delete_direct_receipt()
	{
		$id = $this->input->post('post_id');
		$this->load->model('accounts/debit_note');
		$data = $this->debit_note->delete_direct_receipt_data($id);
		echo 1;

		//$this->output->set_output(json_encode($data));
		//echo json_encode("success");
	}

	//Expences

	function view_expenses_details()
	{
		$data['title'] = "Expenses Details";
		$data['to'] = date('d-m-Y');
		$data['from'] = date('01-m-Y');
		$this->load->model('admin/Access_control');
		$data['user_records'] = $this->Access_control->get_user_names();

		$data['uid'] = $this->session->userdata('user_id');
		$this->load->model('accounts/debit_note');
		$data['records'] = $this->debit_note->get_expenses_records($data['uid']);

		$data['main_content'] = 'reports/view_expenses_details';
		$this->load->view('includes/template', $data);
	}

	function get_expenses_details()
	{
		$data['title'] = "Expenses Details";
		$data['to'] = $this->input->post('to');
		$data['from'] = $this->input->post('from');

		$data['uid'] = $this->input->post('user_name');
		$this->load->model('admin/Access_control');
		$data['user_records'] = $this->Access_control->get_user_names();
		$this->load->model('accounts/debit_note');
		$data['records'] = $this->debit_note->get_expenses_records($data['uid']);

		$data['main_content'] = 'reports/view_expenses_details';
		$this->load->view('includes/template', $data);
	}

	function print_expenses_details()
	{
		$data['title'] = "Expenses Details";
		$data['to'] = $this->input->post('to');
		$data['from'] = $this->input->post('from');

		$data['uid'] = $this->input->post('user_name');
		$this->load->model('admin/Access_control');
		$data['user_records'] = $this->Access_control->get_user_names();
		$this->load->model('accounts/debit_note');
		$data['records'] = $this->debit_note->get_expenses_records($data['uid']);

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->view('prints/print_expenses_details', $data);
	}

	function export_expenses_details()
	{
		$data['title'] = "Expenses Details";
		$data['to'] = $this->input->post('to');
		$data['from'] = $this->input->post('from');

		$data['uid'] = $this->input->post('user_name');
		$this->load->model('admin/Access_control');
		$data['user_records'] = $this->Access_control->get_user_names();
		$this->load->model('accounts/debit_note');
		$data['records'] = $this->debit_note->get_expenses_records($data['uid']);

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->view('excel_reports/export_expenses_details', $data);
	}

	function view_account_statement()
	{
		$data['title'] = "Reprot-Account Statement";
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = $data['temp']->from_date;
		$data['to'] = date('Y-m-d');
		$data['occupier_id'] = "";
		$data['ledger_type'] = '3';

		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$this->load->model('company/company_model');
		$data['logo_details'] = $this->company_model->get_company_records();
		foreach ($data['logo_details'] as $row) {
			$data['unique_code'] = $row->state_code . $row->operator_code;
		}
		$data['main_content'] = 'reports/account/view_account_details';
		$this->load->view('includes/template', $data);
	}


	function get_account_statement()
	{
		$data['title'] = "Reprot-Account Statement";
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$occu_id = $this->input->post('occupier_id');
		$data['ledger_type'] = $this->input->post('ledger_type');

		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$this->load->model('company/company_model');
		$data['logo_details'] = $this->company_model->get_company_records();
		foreach ($data['logo_details'] as $row) {
			$data['unique_code'] = $row->state_code . $row->operator_code;
		}
		$this->load->model('occupier/ledger_transaction_model');
		$data['account_records'] = $this->ledger_transaction_model->get_account_statement($occu_id, $data['from'], $data['to']);
		$data['main_content'] = 'reports/account/view_account_details';
		$this->load->view('includes/template', $data);
	}

	//Add Expenses
	function add_dir_expenses()
	{
		$data['to'] = $this->input->post('to');
		$data['from'] = $this->input->post('from');

		$data['uid'] = $this->input->post('user_name');

		$this->load->model('accounts/debit_note');
		$insert_id = $this->debit_note->add_dir_expenses_data();
		if ($insert_id != '') {
			$this->session->set_flashdata('success', 'Record Successfully Inserted');
		} else {
			$this->session->set_flashdata('error', 'Record was already present ');
		}
		//redirect('reports/view_expenses_details');
		$data['main_content'] = 'reports/view_expenses_details';
		$this->load->view('includes/template', $data);
	}


	function mpcs_city_wise_report()
	{
		$data['title'] = "MPCS report";

		$data['from'] = date('Y-m-01');
		$data['to'] = date('Y-m-d');
		$data['division'] = $this->input->post('division');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['bagsales'] = "YES";
		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();

		$this->load->model('report_model/report_model');
		$data['records'] = $this->report_model->view_city_wise_outstanding_report($data['from'], $data['to']);

		$data['main_content'] = 'reports/account/view_mpcs_report';
		$this->load->view('includes/template', $data);
	}


	function get_mpcs_city_wise_report()
	{
		$data['title'] = "MPCS report";
		$data['from'] = date('Y-m-d', strtotime($this->input->post('from')));
		$data['to'] = date('Y-m-d', strtotime($this->input->post('to')));
		$data['division'] = $this->input->post('division');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['bagsales'] = $this->input->post('bagsales');
		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();

		$this->load->model('report_model/report_model');
		$data['records'] = $this->report_model->view_city_wise_outstanding_report($data['from'], $data['to']);

		$data['main_content'] = 'reports/account/view_mpcs_report';
		$this->load->view('includes/template', $data);
	}

	function print_mpcs_city_wise_report()
	{
		$data['title'] = "MPSC report";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['division'] = $this->input->post('division');
		$data['city'] = $this->input->post('city');

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();

		$this->load->model('report_model/report_model');
		$data['records'] = array();

		$this->load->view('prints/print_mpcs_city_wise_report', $data);
	}

	function export_mpcs_city_wise_report()
	{
		$data['title'] = "MPSC report";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['division'] = $this->input->post('division');
		$data['city'] = $this->input->post('city');

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();

		$this->load->model('report_model/report_model');
		$data['records'] = array();

		$this->load->view('excel_reports/export_mpcs_city_wise_report', $data);
	}


	function doctors_login_report()
	{
		$data['title'] = "Doctord login details";
		$data['from'] = date('01-m-Y');
		$data['to'] = date('d-m-Y');
		$data['division'] = $this->input->post('division');
		$data['city'] = $this->input->post('city');

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();

		$this->load->model('report_model/report_model');
		$data['records'] = array();

		$data['main_content'] = 'reports/doctors_login_report';
		$this->load->view('includes/template', $data);
	}
	function get_doctors_login_report()
	{
		$data['title'] = "Doctord login details";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['division'] = $this->input->post('division');
		$data['city'] = $this->input->post('city');

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();

		$this->load->model('report_model/report_model');
		$data['records'] = $this->report_model->get_doctors_login_report($data['from'], $data['to']);

		$data['main_content'] = 'reports/doctors_login_report';
		$this->load->view('includes/template', $data);
	}

	/////////////////////////////// OC report Start////////////////////////////////
	function view_oc_report()
	{
		$data['title'] = " OC Report";

		if ($this->input->post('from')) {

			$data['from'] = $this->input->post('from');
			$data['to'] = $this->input->post('to');
			$data['driver_id'] = $this->input->post('driver_id');
			$data['oc_received'] = $this->input->post('oc_received');
		} else {
			$data['from'] = date('01-m-Y');
			$data['to'] = date('d-m-Y');
			$data['driver_id'] = '';
			$data['oc_received'] = '';
		}
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');
		$data['taxcategory'] = $this->input->post('taxcategory');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['pending_days'] = $this->input->post('pending_days');
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();


		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();


		$data['driv_id'] = 1;
		$this->load->model('vehicle/Vehicle_model');
		$data['driver_records'] = $this->Vehicle_model->get_records_sort_by_order();

		$this->load->model('report_model/report_model');
		$data['oc_records'] = $this->report_model->get_oc_records($data['from'], $data['to'], $data['driver_id'], $data['oc_received']);

		$data['main_content'] = 'reports/occupier_listing/view_oc_report';
		$this->load->view('includes/template', $data);
	}



	function print_oc_report()
	{
		$data['title'] = " OC Report";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['driver_id'] = $this->input->post('driver_id');
		$data['oc_received'] = $this->input->post('oc_received');

		$data['driv_id'] = 1;
		$this->load->model('vehicle/Vehicle_model');
		$data['driver_records'] = $this->Vehicle_model->get_records_sort_by_order();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('report_model/report_model');
		$data['oc_records'] = $this->report_model->get_oc_records($data['from'], $data['to'], $data['driver_id'], $data['oc_received']);

		$this->load->view('prints/print_oc_report', $data);
	}

	function export_oc_report()
	{
		$data['title'] = " OC Report";
		if ($this->input->post('from')) {

			$data['from'] = $this->input->post('from');
			$data['to'] = $this->input->post('to');
			$data['driver_id'] = $this->input->post('driver_id');
			$data['oc_received'] = $this->input->post('oc_received');
		} else {
			$data['from'] = date('01-m-Y');
			$data['to'] = date('d-m-Y');
			$data['driver_id'] = '';
			$data['oc_received'] = '';
		}
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');
		$data['taxcategory'] = $this->input->post('taxcategory');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['pending_days'] = $this->input->post('pending_days');
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();


		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();


		$data['driv_id'] = 1;
		$this->load->model('vehicle/Vehicle_model');
		$data['driver_records'] = $this->Vehicle_model->get_records_sort_by_order();

		$this->load->model('report_model/report_model');
		$data['oc_records'] = $this->report_model->get_oc_records($data['from'], $data['to'], $data['driver_id'], $data['oc_received']);

		$this->load->view('excel_reports/export_oc_report', $data);
	}


	function view_gst_return_file_bag_barcode()
	{
		$data['title'] = "GST Return File Bags and Barcode";

		$data['from'] = date('Y-m-d');
		$data['to'] = date('Y-m-d');

		$this->load->model('admin/Interest_setting');
		$data['lastest_gst_detail'] = $this->Interest_setting->get_lastest_gst_detail();
		$data['lastest_gst_detail1'] = $this->Interest_setting->get_latest_gst_detail_for_bmw_sticker();

		$data['main_content'] = 'reports/bmw_bags/view_gst_return_file_bag_barcode';
		$this->load->view('includes/template', $data);
	}

	function get_gst_return_file_bag_barcode()
	{
		$data['title'] = "GST Return File Bags and Barcode";

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$this->load->model('admin/Interest_setting');
		$data['lastest_gst_detail'] = $this->Interest_setting->get_lastest_gst_detail();
		$data['lastest_gst_detail1'] = $this->Interest_setting->get_latest_gst_detail_for_bmw_sticker();

		//$this ->load->model('bags/Bag_purchase_model');
		//$data['records1']=$this->Bag_purchase_model->get_gst_bag_barcode_records();
		//$data['records']=$this->Bag_purchase_model->get_gst_bag_extra_barcode_records();

		$data['main_content'] = 'reports/bmw_bags/view_gst_return_file_bag_barcode';
		$this->load->view('includes/template', $data);
	}


	function print_gst_return_bag_barcode()
	{

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$this->load->model('accounts/debit_note');
		$data['lastest_gst_detail'] = $this->debit_note->get_lastest_gst_detail($data['from']);
		$data['lastest_gst_detail1'] = $this->debit_note->get_latest_gst_detail_for_bmw_sticker($data['from']);


		$this->load->model('bags/bag_purchase_model');
		$data['records1'] = $this->bag_purchase_model->get_gst_bag_barcode_records();


		$this->load->model('bags/bag_purchase_model');
		$data['records'] = $this->bag_purchase_model->get_gst_bag_extra_barcode_records();

		$this->load->view('prints/print_gst_return_bag_barcode', $data);
	}

	function export_gst_return_bag_barcode()
	{

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$this->load->model('accounts/debit_note');
		$data['lastest_gst_detail'] = $this->debit_note->get_lastest_gst_detail($data['from']);
		$data['lastest_gst_detail1'] = $this->debit_note->get_latest_gst_detail_for_bmw_sticker($data['from']);


		$this->load->model('bags/bag_purchase_model');
		$data['records1'] = $this->bag_purchase_model->get_gst_bag_barcode_records();


		$this->load->model('bags/bag_purchase_model');
		$data['records'] = $this->bag_purchase_model->get_gst_bag_extra_barcode_records();

		$this->load->view('excel_reports/export_gst_return_bag_barcode', $data);
	}


	function view_gstn_cbwtf()
	{
		$data['title'] = "GSTN CBWTF";

		$data['from'] = date('Y-m-d');
		$data['to'] = date('Y-m-d');

		$data['main_content'] = 'reports/bmw_bags/view_gstn_cbwtf';
		$this->load->view('includes/template', $data);
	}

	function get_gstn_cbwtf()
	{

		$data['title'] = "GSTN CBWTF";

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$this->load->model('report_model/report_model');
		$data['records'] = $this->report_model->get_cbwtf($data['from'], $data['to']);

		$data['main_content'] = 'reports/bmw_bags/view_gstn_cbwtf';
		$this->load->view('includes/template', $data);
	}

	function print_gstn_cbwtf()
	{

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$this->load->model('report_model/report_model');
		$data['records'] = $this->report_model->get_cbwtf($data['from'], $data['to']);

		$this->load->view('prints/print_gstn_cbwtf', $data);
	}

	function export_cbwtf()
	{

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$this->load->model('report_model/report_model');
		$data['records'] = $this->report_model->get_cbwtf($data['from'], $data['to']);

		$this->load->view('excel_reports/export_cbwtf', $data);
	}

	function get_e_invoicing_report()
	{
		$data['title'] = "e-Invoicing Report";

		if ($this->input->post('from')) {
			$data['from'] = $this->input->post('from');
			$data['to'] = $this->input->post('to');
		} else {
			$data['from'] = date('Y-m-01');
			$data['to'] = date('Y-m-d');
		}
		$this->load->model('admin/Interest_setting');
		$data['lastest_gst_detail'] = $this->Interest_setting->get_lastest_gst_detail();
		$data['lastest_gst_detail1'] = $this->Interest_setting->get_latest_gst_detail_for_bmw_sticker();

		$this->load->model('bags/bag_purchase_model');
		$data['records'] = $this->bag_purchase_model->get_e_invoicing_records();
		$data['records1'] = $this->bag_purchase_model->get_barcode_e_invoicing_report();

		$data['main_content'] = 'reports/bmw_bags/view_e_invoicing_report';
		$this->load->view('includes/template', $data);
	}

	function export_e_invoicing_report()
	{
		$data['title'] = "e-Invoicing Report";

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$this->load->model('admin/Interest_setting');
		$data['lastest_gst_detail'] = $this->Interest_setting->get_lastest_gst_detail();
		$data['lastest_gst_detail1'] = $this->Interest_setting->get_latest_gst_detail_for_bmw_sticker();

		$this->load->model('bags/bag_purchase_model');
		$data['records'] = $this->bag_purchase_model->get_e_invoicing_records();
		$data['records1'] = $this->bag_purchase_model->get_barcode_e_invoicing_report();

		$this->load->view('excel_reports/export_e_invoicing_report', $data);
	}

	function view_e_invoicing_BMW_monthly_report()
	{
		$data['title'] = "E-Invoicing BMW Monthly Report";

		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = date('Y-m-d');
		$data['to'] = date('Y-m-d');

		$this->load->model('bags/bag_purchase_model');
		$data['invoice_gst_master_records'] = $this->bag_purchase_model->get_invoice_gst_records();
		$data['records'] = array();
		$data['main_content'] = 'reports/bmw_bags/view_e_invoicing_BMW_monthly_report';
		$this->load->view('includes/template', $data);
	}

	function get_e_invoicing_BMW_monthly_report()
	{
		$data['title'] = "E-Invoicing BMW Monthly Report";

		if ($this->input->post('from')) {
			$data['from'] = $this->input->post('from');
			$data['to'] = $this->input->post('to');
		} else {
			$data['from'] = date('Y-m-01');
			$data['to'] = date('Y-m-d');
		}

		$this->load->model('bags/bag_purchase_model');
		$data['invoice_gst_master_records'] = $this->bag_purchase_model->get_invoice_gst_records();
		$data['records'] = $this->bag_purchase_model->get_e_invoicing_BMW_monthly_records();
		$data['registration_records'] = $this->bag_purchase_model->get_e_invoicing_BMW_registration_records();

		$data['main_content'] = 'reports/bmw_bags/view_e_invoicing_BMW_monthly_report';
		$this->load->view('includes/template', $data);
	}

	function export_e_invoicing_BMW_monthly_report()
	{
		$data['title'] = "E-Invoicing BMW Monthly Report";

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$this->load->model('bags/bag_purchase_model');
		$data['invoice_gst_master_records'] = $this->bag_purchase_model->get_invoice_gst_records();
		$data['records'] = $this->bag_purchase_model->get_e_invoicing_BMW_monthly_records();
		$data['registration_records'] = $this->bag_purchase_model->get_e_invoicing_BMW_registration_records();

		$this->load->view('excel_reports/export_e_invoicing_BMW_monthly_report', $data);
	}

	///////////////////////////  B2B ////////////////////////////

	function view_gst_reports()
	{
		$data['title'] = "GST(B2B/B2C/HSN)";
		$data['from'] = date('Y-m-d');
		$data['to'] = date('Y-m-d');
		$data['main_content'] = 'reports/bmw_bags/view_b2b_gstn';
		$this->load->view('includes/template', $data);
	}

	function get_gst_details()
	{

		$data['title'] = "GST(B2B/B2C/HSN)";

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		// print_r($data['to']);
		$from_date = date('Y-m-d', strtotime($this->input->post('from')));
		$to_date = date('Y-m-d', strtotime($this->input->post('to')));

		// $fdate =date('Y-m-01', strtotime($data['from']));
		// print_r("$fdate");
		// $tdate =date('Y-m-t', strtotime($data['to']));
		// print_r("$tdate");

		$this->load->model('report_model/report_model');
		$data['b2b_records'] = $this->report_model->get_gstn_b2b_records($data['from'], $data['to']);
		$data['b2c_records'] = $this->report_model->get_gstn_b2c_records($data['from'], $data['to']);
		$data['b2c_record1'] = $this->report_model->get_gstn_summary_b2c_records1($data['from'], $data['to']);
		$data['b2c_record'] = $this->report_model->get_gstn_summary_b2c_records($data['from'], $data['to']);
		$data['b2c_record2'] = $this->report_model->get_gstn_summary_b2c_records2($data['from'], $data['to']);
		$data['invoice_monthly_summary1'] = $this->report_model->get_first_invoice_monthly_summary_rec($data['from'], $data['to']);
		$data['invoice_monthly_summary2'] = $this->report_model->get_last_invoice_monthly_summary_rec($data['from'], $data['to']);
		$data['invoice_monthly_summary3'] = $this->report_model->get_first_invoice_reg_summary_rec($data['from'], $data['to']);
		$data['invoice_monthly_summary4'] = $this->report_model->get_last_invoice_reg_summary_rec($data['from'], $data['to']);
		$data['hsn_records'] = $this->report_model->get_gstn_hsn_records($data['from'], $data['to']);
		$data['main_content'] = 'reports/bmw_bags/view_b2b_gstn';
		$this->load->view('includes/template', $data);
	}

	function print_b2b_gstn()
	{

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$this->load->model('report_model/report_model');
		$data['b2b_records'] = $this->report_model->get_gstn_b2b_records($data['from'], $data['to']);

		$this->load->view('prints/print_b2b_gstn', $data);
	}

	function export_b2b_gstn()
	{

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$this->load->model('report_model/report_model');
		$data['b2b_records'] = $this->report_model->get_gstn_b2b_records($data['from'], $data['to']);

		$this->load->view('excel_reports/export_b2b_gstn', $data);
	}

	///////////////////////////  B2C ////////////////////////////


	function print_b2c_gstn()
	{

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$this->load->model('report_model/report_model');
		$data['b2c_records'] = $this->report_model->get_gstn_b2c_records($data['from'], $data['to']);

		$this->load->view('prints/print_b2c_gstn', $data);
	}

	function export_b2c_gstn()
	{

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$this->load->model('report_model/report_model');
		$data['b2c_records'] = $this->report_model->get_gstn_b2c_records($data['from'], $data['to']);

		$this->load->view('excel_reports/export_b2c_gstn', $data);
	}
	///////////////////////////  B2C Summary ////////////////////////////


	function print_b2c_gstn_summary()
	{

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$this->load->model('report_model/report_model');
		$data['b2c_records'] = $this->report_model->get_gstn_b2c_records($data['from'], $data['to']);
		$data['b2c_record'] = $this->report_model->get_gstn_summary_b2c_records($data['from'], $data['to']);
		$data['b2c_record1'] = $this->report_model->get_gstn_summary_b2c_records1($data['from'], $data['to']);
		$data['b2c_record2'] = $this->report_model->get_gstn_summary_b2c_records2($data['from'], $data['to']);

		$this->load->view('prints/print_b2c_gstn_summary', $data);
	}
	function export_b2c_gstn_summary()
	{

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$this->load->model('report_model/report_model');
		$data['b2c_records'] = $this->report_model->get_gstn_b2c_records($data['from'], $data['to']);
		$data['b2c_record'] = $this->report_model->get_gstn_summary_b2c_records($data['from'], $data['to']);
		$data['b2c_record1'] = $this->report_model->get_gstn_summary_b2c_records1($data['from'], $data['to']);
		$data['b2c_record2'] = $this->report_model->get_gstn_summary_b2c_records2($data['from'], $data['to']);

		$this->load->view('excel_reports/export_b2c_gstn_summary', $data);
	}
	///////////////////////////  invoice monthly Summary ////////////////////////////


	function print_invoice_monthly_summary()
	{

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$fdate = date('Y-m-d', strtotime($data['from']));

		$tdate = date('Y-m-t', strtotime($data['to']));

		$this->load->model('report_model/report_model');
		$data['invoice_monthly_summary1'] = $this->report_model->get_first_invoice_monthly_summary_rec($data['from'], $data['to']);
		$data['invoice_monthly_summary2'] = $this->report_model->get_last_invoice_monthly_summary_rec($data['from'], $data['to']);
		$data['invoice_monthly_summary3'] = $this->report_model->get_first_invoice_reg_summary_rec($data['from'], $data['to']);
		$data['invoice_monthly_summary4'] = $this->report_model->get_last_invoice_reg_summary_rec($data['from'], $data['to']);

		$this->load->view('prints/print_invoice_monthly_summary', $data);
	}
	function export_invoice_monthly_summary()
	{

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$this->load->model('report_model/report_model');
		$data['invoice_monthly_summary1'] = $this->report_model->get_first_invoice_monthly_summary_rec($data['from'], $data['to']);
		$data['invoice_monthly_summary2'] = $this->report_model->get_last_invoice_monthly_summary_rec($data['from'], $data['to']);
		$data['invoice_monthly_summary3'] = $this->report_model->get_first_invoice_reg_summary_rec($data['from'], $data['to']);
		$data['invoice_monthly_summary4'] = $this->report_model->get_last_invoice_reg_summary_rec($data['from'], $data['to']);

		$this->load->view('excel_reports/export_invoice_monthly_summary', $data);
	}

	///////////////////////////  HSN ////////////////////////////


	function print_hsn_gstn()
	{

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$this->load->model('report_model/report_model');
		$data['hsn_records'] = $this->report_model->get_gstn_hsn_records($data['from'], $data['to']);

		$this->load->view('prints/print_hsn', $data);
	}

	function export_hsn_gstn()
	{

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$this->load->model('report_model/report_model');
		$data['hsn_records'] = $this->report_model->get_gstn_hsn_records($data['from'], $data['to']);

		$this->load->view('excel_reports/export_hsn', $data);
	}

	/////////////////////////////// BI report Start////////////////////////////////
	function view_bi_report()
	{
		$data['title'] = " Bag Invoice Report";

		if ($this->input->post('from')) {

			$data['from'] = $this->input->post('from');
			$data['to'] = $this->input->post('to');
			$data['driver_id'] = $this->input->post('driver_id');
			$data['bi_received'] = $this->input->post('bi_received');
		} else {
			$data['from'] = date('01-m-Y');
			$data['to'] = date('d-m-Y');
			$data['driver_id'] = '';
			$data['bi_received'] = '';
		}
		$data['packing_dispatch'] = $this->input->post('packing_dispatch');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['pending_days'] = $this->input->post('pending_days');

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();


		$data['driv_id'] = 1;
		$this->load->model('vehicle/Vehicle_model');
		$data['driver_records'] = $this->Vehicle_model->get_records_sort_by_order();

		$this->load->model('report_model/report_model');
		$data['bi_records'] = $this->report_model->get_bi_records($data['from'], $data['to'], $data['driver_id'], $data['bi_received']);

		$data['main_content'] = 'reports/occupier_listing/view_bi_report';
		$this->load->view('includes/template', $data);
	}



	function print_bi_report()
	{
		$data['title'] = " Bag Invoice Report";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['driver_id'] = $this->input->post('driver_id');
		$data['bi_received'] = $this->input->post('bi_received');
		$data['pending_days'] = $this->input->post('pending_days');
		$data['packing_dispatch'] = $this->input->post('packing_dispatch');

		$data['driv_id'] = 1;
		$this->load->model('vehicle/Vehicle_model');
		$data['driver_records'] = $this->Vehicle_model->get_records_sort_by_order();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('report_model/report_model');
		$data['bi_records'] = $this->report_model->get_bi_records($data['from'], $data['to'], $data['driver_id'], $data['bi_received']);

		$this->load->view('prints/print_bi_report', $data);
	}

	function export_bi_report()
	{
		$data['title'] = " Bag Invoice Report";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['driver_id'] = $this->input->post('driver_id');
		$data['bi_received'] = $this->input->post('bi_received');
		$data['packing_dispatch'] = $this->input->post('packing_dispatch');

		$data['driv_id'] = 1;
		$this->load->model('vehicle/Vehicle_model');
		$data['driver_records'] = $this->Vehicle_model->get_records_sort_by_order();
		$data['pending_days'] = $this->input->post('pending_days');

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('report_model/report_model');
		$data['bi_records'] = $this->report_model->get_bi_records($data['from'], $data['to'], $data['driver_id'], $data['bi_received']);

		$this->load->view('excel_reports/export_bi_report', $data);
	}

	/////////////////////////////// Barcode Sticker report Start////////////////////////////////
	function view_bs_report()
	{
		$data['title'] = " Barcode Invoice Report";

		if ($this->input->post('from')) {

			$data['from'] = $this->input->post('from');
			$data['to'] = $this->input->post('to');
			$data['driver_id'] = $this->input->post('driver_id');
			$data['bs_received'] = $this->input->post('bs_received');
		} else {
			$data['from'] = date('01-m-Y');
			$data['to'] = date('d-m-Y');
			$data['driver_id'] = '';
			$data['bs_received'] = '';
		}
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['pending_days'] = $this->input->post('pending_days');

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();


		$data['driv_id'] = 1;
		$this->load->model('vehicle/Vehicle_model');
		$data['driver_records'] = $this->Vehicle_model->get_records_sort_by_order();

		$this->load->model('report_model/report_model');
		$data['bs_records'] = $this->report_model->get_bs_records($data['from'], $data['to'], $data['driver_id'], $data['bs_received']);

		$data['main_content'] = 'reports/occupier_listing/view_bs_report';
		$this->load->view('includes/template', $data);
	}



	function print_bs_report()
	{
		$data['title'] = " Bag Invoice Report";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['driver_id'] = $this->input->post('driver_id');
		$data['bs_received'] = $this->input->post('bs_received');
		$data['pending_days'] = $this->input->post('pending_days');

		$data['driv_id'] = 1;
		$this->load->model('vehicle/Vehicle_model');
		$data['driver_records'] = $this->Vehicle_model->get_records_sort_by_order();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('report_model/report_model');
		$data['bs_records'] = $this->report_model->get_bs_records($data['from'], $data['to'], $data['driver_id'], $data['bs_received']);

		$this->load->view('prints/print_bs_report', $data);
	}

	function export_bs_report()
	{
		$data['title'] = " Barcode Invoice Report";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['driver_id'] = $this->input->post('driver_id');
		$data['bs_received'] = $this->input->post('bs_received');
		$data['pending_days'] = $this->input->post('pending_days');

		$data['driv_id'] = 1;
		$this->load->model('vehicle/Vehicle_model');
		$data['driver_records'] = $this->Vehicle_model->get_records_sort_by_order();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('report_model/report_model');
		$data['bs_records'] = $this->report_model->get_bs_records($data['from'], $data['to'], $data['driver_id'], $data['bs_received']);

		$this->load->view('excel_reports/export_bs_report', $data);
	}





	/////////////////////////////////Beds History Start////////////////////////////////

	function view_occu_reg_history()
	{
		$data['title'] = "Report-Occupier Registration History";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['division_id'] = "";
		$data['occupier_id'] = "";
		$data['from'] = date('d-m-Y');
		$data['to'] = date('d-m-Y');
		$data['show'] = "";
		$data['occupier_display_name'] = "";
		$data['category'] = "";
		$data['occu_ward'] = "";
		$data['undertaking'] = "";
		$data['category_group'] = "";
		$data['zone'] = "";
		$data['mpcb_zone'] = "";
		$data['city'] = "";
		$data['occu_area'] = "";

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$data['main_content'] = 'reports/occupier_listing/view_occu_reg_history';
		$this->load->view('includes/template', $data);
	}

	function get_occu_reg_history()
	{

		$data['title'] = "Report-Occupier Registration History";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['division_id'] = $this->input->post('division');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['category_group'] = $this->input->post('category_group');
		$data['zone'] = $this->input->post('zone');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['city'] = $this->input->post('city');
		$data['occu_area'] = $this->input->post('city');
		$data['category'] = $this->input->post('category');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('division/pmc_division_model');
		$data['show'] = 0;

		$data['occupier_display_name'] = "";
		if ($this->input->post('occupier_id') != '') {
			$this->load->model('occupier/occupier_model');
			$temp['occupier_display_name'] = $this->occupier_model->get_occupier_diplay_name($data['occupier_id']);
		}

		$this->load->model('report_model/report_model');
		$data['pmc_divison_records'] = $this->report_model->get_division_change();

		$this->load->model('occupier/occupier_beds_model');
		$data['records'] = $this->occupier_beds_model->get_records($data['occupier_id']);

		$data['main_content'] = 'reports/occupier_listing/view_occu_reg_history';
		$this->load->view('includes/template', $data);
	}

	function print_occu_reg_history()
	{
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$this->load->model('division/pmc_division_model');
		$data['show'] = 0;
		$data['occupier_display_name'] = "";
		$data['division_id'] = $this->input->post('division');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['category_group'] = $this->input->post('category_group');
		$data['zone'] = $this->input->post('zone');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['city'] = $this->input->post('city');
		$data['occu_area'] = $this->input->post('city');
		$data['category'] = $this->input->post('category');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		if ($this->input->post('occupier_id') != '') {
			$this->load->model('occupier/occupier_model');
			$temp['occupier_display_name'] = $this->occupier_model->get_occupier_diplay_name($data['occupier_id']);
		}
		$this->load->model('occupier/occupier_beds_model');
		$data['records'] = $this->occupier_beds_model->get_records($data['occupier_id'], $data['division_id']);
		$this->load->view('prints/print_occu_reg_history', $data);
	}

	function export_occu_reg_history()
	{
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['cust_code'] = $this->input->post('cust_code');
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['occupier_display_name'] = "";
		$data['division_id'] = $this->input->post('division');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['category_group'] = $this->input->post('category_group');
		$data['zone'] = $this->input->post('zone');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['city'] = $this->input->post('city');
		$data['occu_area'] = $this->input->post('city');
		$data['category'] = $this->input->post('category');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		if ($this->input->post('occupier_id') != '') {
			$this->load->model('occupier/occupier_model');
			$temp['occupier_display_name'] = $this->occupier_model->get_occupier_diplay_name($data['occupier_id']);
		}
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$this->load->model('occupier/occupier_beds_model');
		$data['records'] = $this->occupier_beds_model->get_records($data['occupier_id'], $data['division']);
		$this->load->view('excel_reports/export_occu_reg_history', $data);
	}

	///////////////////////////  MPCB-BNH History  ///////////////////////////////////////

	function view_mpcb_bnh_history()
	{
		$data['title'] = "Report-Occupier Details";
		$data['corporation_id'] = "";
		$data['division_id'] = "";
		$data['direct'] = "";
		$data['occu_schema_id'] = "";
		$data['category'] = "";
		$data['medical_id'] = "";
		$data['doc_id'] = "";
		$data['occu_ward'] = "";
		$data['occu_location_id'] = "";
		$data['occu_pin'] = "";
		$data['sorto'] = "";
		$data['zone'] = "";
		$data['mpcb_zone'] = "";
		$data['city'] = "";
		$data['occu_typofest'] = "";
		$data['discontinue_status'] = "";
		$data['vehicle_frequency'] = "";
		$data['undertaking'] = "";
		$data['occu_route_id'] = "";
		$data['category_group'] = "";
		$data['btype'] = "";
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$data['show'] = 1;
		$data['occu_pin'] = "";
		// $data['from']=date('Y-m-d');
		// $data['from']=date('Y-m-d');
		$data['to'] = date('d-m-Y');
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));

		$data['cpcb_register'] = "";

		$data['bill_print'] = "";
		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();

		$data['include_child'] = 1;
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$data['close_occupier'] = "";
		$this->load->model('medical/pmc_medical_model');
		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();
		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('medical/pmc_medical_model');
		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');

		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);

		$this->load->model('report_model/report_model');
		$data['mpcb_bnh'] = array();

		//$data['fname']=(basename__FILE__);
		$data['main_content'] = 'reports/occupier_listing/view_mpcb_bnh_history';
		$this->load->view('includes/template', $data);
	}

	function get_mpcb_bnh_history()
	{
		$data['title'] = "Report-Occupier Details";

		$data['corporation_id'] = $this->input->post('corpo');
		$data['division_id'] = $this->input->post('division');
		$data['direct'] = $this->input->post('direct');
		$data['category'] = $this->input->post('category');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$data['sorto'] = $this->input->post('sorto');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['show'] = 0;
		$data['medical_id'] = $this->input->post('medical_id');
		$data['doc_id'] = $this->input->post('doc_id');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['zone'] = $this->input->post('zone');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		//$data['occu_route_id'] = implode(',',$this->input->post('occu_route_id'));
		$data['cpcb_register'] = $this->input->post('cpcb_register');

		$data['city'] = $this->input->post('city');
		$data['occu_typofest'] = $this->input->post('occu_typofest');

		//	if ($this->input->post('bill_print')=='')
		$data['bill_print'] = $this->input->post('bill_print');
		//	else
		//		$data['bill_print']=2;

		log_message("debug", "Bill print filter option in listing:" . $data['bill_print']);
		$data['include_child'] = $this->input->post('include_child');
		$data['discontinue_status'] = $this->input->post('discontinue_status');
		$data['vehicle_frequency'] = $this->input->post('vehicle_frequency');

		$data['undertaking'] = $this->input->post('undertaking');
		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();

		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);


		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$data['close_occupier'] = $this->input->post('close_occupier');
		$this->load->model('medical/pmc_medical_model');
		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();
		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('medical/pmc_medical_model');
		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');
		$data['mpcb_bnh'] = $this->report_model->get_mpcb_bnh_records();

		$data['main_content'] = 'reports/occupier_listing/view_mpcb_bnh_history';
		$this->load->view('includes/template', $data);
	}

	function print_mpcb_bnh_history()
	{
		$data['undertaking'] = $this->input->post('undertaking');

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$data['corporation_id'] = $this->input->post('corpo');
		$data['division_id'] = $this->input->post('division');
		$data['direct'] = $this->input->post('direct');
		$data['category'] = $this->input->post('category');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['sorto'] = $this->input->post('sorto');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['show'] = 0;
		$data['medical_id'] = $this->input->post('medical_id');
		$data['doc_id'] = $this->input->post('doc_id');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['zone'] = $this->input->post('zone');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['city'] = $this->input->post('city');
		$data['cpcb_register'] = $this->input->post('cpcb_register');

		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$data['occu_typofest'] = $this->input->post('occu_typofest');
		$data['discontinue_status'] = $this->input->post('discontinue_status');
		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['vehicle_frequency'] = $this->input->post('vehicle_frequency');

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('pmc_model/Pmc_type_of_estb_model');
		$data['pmc_type_of_estb_records'] = $this->Pmc_type_of_estb_model->get_records();
		$data['close_occupier'] = $this->input->post('close_occupier');
		$this->load->model('medical/pmc_medical_model');
		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();
		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('medical/pmc_medical_model');
		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');
		$data['mpcb_bnh'] = $this->report_model->get_mpcb_bnh_records();

		$this->load->view('prints/print_mpcb_bnh_history', $data);
	}

	function export_mpcb_bnh_history()
	{
		$data['undertaking'] = $this->input->post('undertaking');
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$data['cpcb_hcf_type'] = $this->category_model->get_cpcb_hcf_type();
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		$data['cpcb_register'] = $this->input->post('cpcb_register');
		$data['bill_print'] = $this->input->post('bill_print');

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$data['corporation_id'] = $this->input->post('corpo');
		$data['division_id'] = $this->input->post('division');
		$data['direct'] = $this->input->post('direct');
		$data['category'] = $this->input->post('category');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['sorto'] = $this->input->post('sorto');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['show'] = 0;
		$data['medical_id'] = $this->input->post('medical_id');
		$data['doc_id'] = $this->input->post('doc_id');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['zone'] = $this->input->post('zone');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['city'] = $this->input->post('city');
		$data['occu_typofest'] = $this->input->post('occu_typofest');
		$data['discontinue_status'] = $this->input->post('discontinue_status');
		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();
		$data['vehicle_frequency'] = $this->input->post('vehicle_frequency');

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);


		$this->load->model('pmc_model/Pmc_type_of_estb_model');
		$data['pmc_type_of_estb_records'] = $this->Pmc_type_of_estb_model->get_records();
		$data['close_occupier'] = $this->input->post('close_occupier');
		$this->load->model('medical/pmc_medical_model');
		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();
		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('medical/pmc_medical_model');
		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');
		$data['mpcb_bnh'] = $this->report_model->get_mpcb_bnh_records();

		$this->load->view('excel_reports/export_mpcb_bnh_history', $data);
	}
	///////////////////////////  Rate History  ///////////////////////////////////////

	function view_rate_history()
	{
		$data['title'] = "Report-Rate History";
		$data['corporation_id'] = "";
		$data['division_id'] = "";
		$data['direct'] = "";
		$data['occu_schema_id'] = "";
		$data['category'] = "";
		$data['medical_id'] = "";
		$data['doc_id'] = "";
		$data['occu_ward'] = "";
		$data['occu_location_id'] = "";
		$data['occu_pin'] = "";
		$data['sorto'] = "";
		$data['zone'] = "";
		$data['mpcb_zone'] = "";
		$data['city'] = "";
		$data['occu_typofest'] = "";
		$data['discontinue_status'] = "";
		$data['vehicle_frequency'] = "";
		$data['undertaking'] = "";
		$data['occu_route_id'] = "";
		$data['category_group'] = "";
		$data['btype'] = "";
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$data['show'] = 1;
		$data['occu_pin'] = "";
		// $data['from']=date('Y-m-d');
		// $data['from']=date('Y-m-d');
		$data['to'] = date('d-m-Y');
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));

		$data['cpcb_register'] = "";

		$data['bill_print'] = "";
		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();

		$data['include_child'] = 1;
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$data['close_occupier'] = "";
		$this->load->model('medical/pmc_medical_model');
		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();
		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('medical/pmc_medical_model');
		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();

		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);

		$this->load->model('report_model/report_model');
		$data['schema_rec'] = array();

		//$data['fname']=(basename__FILE__);
		$data['main_content'] = 'reports/occupier_listing/view_rate_history';
		$this->load->view('includes/template', $data);
	}

	function get_rate_history()
	{
		$data['title'] = "Report-Rate History";

		$data['corporation_id'] = $this->input->post('corpo');
		$data['division_id'] = $this->input->post('division');
		$data['direct'] = $this->input->post('direct');
		$data['category'] = $this->input->post('category');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$data['sorto'] = $this->input->post('sorto');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['show'] = 0;
		$data['medical_id'] = $this->input->post('medical_id');
		$data['doc_id'] = $this->input->post('doc_id');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['zone'] = $this->input->post('zone');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		//$data['occu_route_id'] = implode(',',$this->input->post('occu_route_id'));
		$data['cpcb_register'] = $this->input->post('cpcb_register');

		$data['city'] = $this->input->post('city');
		$data['occu_typofest'] = $this->input->post('occu_typofest');

		//	if ($this->input->post('bill_print')=='')
		$data['bill_print'] = $this->input->post('bill_print');
		//	else
		//		$data['bill_print']=2;

		log_message("debug", "Bill print filter option in listing:" . $data['bill_print']);
		$data['include_child'] = $this->input->post('include_child');
		$data['discontinue_status'] = $this->input->post('discontinue_status');
		$data['vehicle_frequency'] = $this->input->post('vehicle_frequency');

		$data['undertaking'] = $this->input->post('undertaking');
		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();

		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);


		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$data['close_occupier'] = $this->input->post('close_occupier');
		$this->load->model('medical/pmc_medical_model');
		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();
		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('medical/pmc_medical_model');
		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');
		$data['record_occu_list'] = $this->report_model->get_occupier_details_list();
		$this->load->model('report_model/report_model');
		$data['schema_rec'] = $this->report_model->get_schema_records();

		$data['main_content'] = 'reports/occupier_listing/view_rate_history';
		$this->load->view('includes/template', $data);
	}

	function print_rate_history()
	{
		$data['undertaking'] = $this->input->post('undertaking');

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$data['corporation_id'] = $this->input->post('corpo');
		$data['division_id'] = $this->input->post('division');
		$data['direct'] = $this->input->post('direct');
		$data['category'] = $this->input->post('category');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['sorto'] = $this->input->post('sorto');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['show'] = 0;
		$data['medical_id'] = $this->input->post('medical_id');
		$data['doc_id'] = $this->input->post('doc_id');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['zone'] = $this->input->post('zone');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['city'] = $this->input->post('city');
		$data['cpcb_register'] = $this->input->post('cpcb_register');

		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$data['occu_typofest'] = $this->input->post('occu_typofest');
		$data['discontinue_status'] = $this->input->post('discontinue_status');
		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['vehicle_frequency'] = $this->input->post('vehicle_frequency');

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('pmc_model/Pmc_type_of_estb_model');
		$data['pmc_type_of_estb_records'] = $this->Pmc_type_of_estb_model->get_records();
		$data['close_occupier'] = $this->input->post('close_occupier');
		$this->load->model('medical/pmc_medical_model');
		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();
		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('medical/pmc_medical_model');
		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');
		$data['record_occu_list'] = $this->report_model->get_occupier_details_list();
		$this->load->model('report_model/report_model');
		$data['schema_rec'] = $this->report_model->get_schema_records();

		$this->load->view('prints/print_rate_history', $data);
	}

	function export_rate_history()
	{
		$data['undertaking'] = $this->input->post('undertaking');
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$data['cpcb_hcf_type'] = $this->category_model->get_cpcb_hcf_type();
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		$data['cpcb_register'] = $this->input->post('cpcb_register');
		$data['bill_print'] = $this->input->post('bill_print');

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$data['corporation_id'] = $this->input->post('corpo');
		$data['division_id'] = $this->input->post('division');
		$data['direct'] = $this->input->post('direct');
		$data['category'] = $this->input->post('category');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['sorto'] = $this->input->post('sorto');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['show'] = 0;
		$data['medical_id'] = $this->input->post('medical_id');
		$data['doc_id'] = $this->input->post('doc_id');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['occu_pin'] = $this->input->post('occu_pin');
		$data['zone'] = $this->input->post('zone');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['city'] = $this->input->post('city');
		$data['occu_typofest'] = $this->input->post('occu_typofest');
		$data['discontinue_status'] = $this->input->post('discontinue_status');
		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();
		$data['vehicle_frequency'] = $this->input->post('vehicle_frequency');

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);


		$this->load->model('pmc_model/Pmc_type_of_estb_model');
		$data['pmc_type_of_estb_records'] = $this->Pmc_type_of_estb_model->get_records();
		$data['close_occupier'] = $this->input->post('close_occupier');
		$this->load->model('medical/pmc_medical_model');
		$data['medical_records'] = $this->pmc_medical_model->get_records_medical();
		$data['medical_records'] = $this->pmc_medical_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('medical/pmc_medical_model');
		$data['medical_rec'] = $this->pmc_medical_model->get_records_sort_by_order_qual();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('report_model/report_model');
		$data['record_occu_list'] = $this->report_model->get_occupier_details_list();

		$this->load->model('report_model/report_model');
		$data['schema_rec'] = $this->report_model->get_schema_records();

		$this->load->view('excel_reports/export_rate_history', $data);
	}

	//////////////////////////////////////////////////////////////////////////
	function view_occupier_summary_count_new()
	{
		$data['title'] = "Report-Occupier Summary Count";
		$data['from'] = date('d-m-Y');

		$data['undertaking'] = "";
		$data['zone'] = "";
		$data['mpcb_zone'] = "";
		$data['city'] = "";
		$data['occu_ward'] = "";
		$data['occu_location_id'] = "";
		$data['division_id'] = "";

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_sub_category_records_sort_by_order();
		$this->load->model('occupier/occupier_model');
		$data['records'] = $this->occupier_model->get_occupier_summary_count_new();
		$data['main_content'] = 'reports/occupier_listing/view_occupier_summary_count_new';
		$this->load->view('includes/template', $data);
	}

	function get_occupier_summary_count_new()
	{
		$data['title'] = "Report-Occupier Summary Count";
		$data['from'] = $this->input->post('from');

		$data['division_id'] = $this->input->post('division');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['zone'] = $this->input->post('zone');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['city'] = $this->input->post('city');
		$data['undertaking'] = $this->input->post('undertaking');

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('occupier/occupier_model');
		$data['records'] = $this->occupier_model->get_occupier_summary_count_new();

		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_sub_category_records_sort_by_order();
		$data['main_content'] = 'reports/occupier_listing/view_occupier_summary_count_new';
		$this->load->view('includes/template', $data);
	}
	function print_occupier_summary_count_new()
	{

		// $data['from'] =$this->uri->segment('3');
		$data['from'] = $this->input->post('from');
		$data['division_id'] = $this->input->post('division');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['zone'] = $this->input->post('zone');
		$data['covid_type'] = $this->input->post('covid_type');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['city'] = $this->input->post('city');
		$data['undertaking'] = $this->input->post('undertaking');

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('occupier/occupier_model');

		$data['records'] = $this->occupier_model->get_occupier_summary_count_new();
		$this->load->model('report_model/report_model');

		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_sub_category_records_sort_by_order();

		$this->load->view('prints/print_occupier_summary_count_new', $data);
	}

	function export_occupier_summary_count_new()
	{
		/*	$this->load->model('report_model/report_model');
	$data['print_company_name']=$this->report_model->get_company_details_print();
	$data['from'] =$this->input->post('from');
	$this->load->model('occupier/occupier_model');
	$data['records']=$this->occupier_model->get_occupier_summary_count();
	 */
		$data['from'] = $this->input->post('from');
		$data['division_id'] = $this->input->post('division');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['zone'] = $this->input->post('zone');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['city'] = $this->input->post('city');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['covid_type'] = $this->input->post('covid_type');

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('occupier/occupier_model');

		$data['records'] = $this->occupier_model->get_occupier_summary_count_new();
		$this->load->model('report_model/report_model');

		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('category/category_model');

		$data['category_records'] = $this->category_model->get_sub_category_records_sort_by_order();
		$this->load->view('excel_reports/export_occupier_summary_count_new', $data);
	}

	function update_regenerate_bar_flag()
	{
		$sno_id = $this->input->post('sno_id');

		$this->load->model('report_model/report_model');
		$this->report_model->update_regenerate_bar_flag($sno_id);

		echo 1;
	}

	/************************************************************************/
}
