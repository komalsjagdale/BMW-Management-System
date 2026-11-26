<?php
date_default_timezone_set('Asia/Kolkata');
error_reporting(1);

class Waste_collection extends  CI_Controller
{
	public function __construct()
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
	/*-----------------------------------------------------------------------------------------------------*/
	//	Waste Process - Waste inward in Plant
	function show_waste_inward_plant()
	{
		$data['id'] = '';
		//$yesterday = date("d-m-Y", mktime(0, 0, 0, date("m") , date("d")-1,date("Y")));
		$data['from'] = date('d-m-Y');
		$data['f_date'] = $this->input->post('from');
		$data['machine_no'] = "";
		$data['barcode'] = "";
		$data['occu_name'] = "";
		$data['bag_wt'] = "";
		$data['vehicle_id'] = "";

		//$this->load->model('waste_collection/Waste_model');
		//$data['scanning_records']=$this->Waste_model->get_scanned_records();

		$this->load->model('waste_collection/Waste_model');
		$data['waste_records'] = $this->Waste_model->get_daily_waste_inward($data['from']);
		//$data['color_records'] =$this->Waste_model->get_color();
		//$this->load->model('vehicle/Vehicle_model');
		//$data['vehicle_records']=$this->Vehicle_model->get_not_expired_vehicle_list();

		$data['main_content'] = 'waste_collection/view_waste_inward_plant';
		$this->load->view('includes/template', $data);
	}
	function add_waste_inward_in_plant()
	{
		$this->load->model('waste_collection/Waste_model');
		$status = $this->Waste_model->add_waste_inward_in_plant();
		echo $status;
	}

	function add_second_level_check_old()
	{
		$this->load->model('waste_collection/waste_model');
		$status = $this->waste_model->add_second_level_check_old();
		echo $status;
	}


	function view_waste_inward_plant_list()
	{
		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		if ($this->input->post('from') == '')
			$data['from'] = date('d-m-Y');

		$this->load->model('waste_collection/Waste_model');
		$data['waste_records'] = $this->Waste_model->get_daily_waste_inward($data['from']);

		$data['main_content'] = 'waste_collection/view_waste_inward_plant_list';
		$this->load->view('includes/template', $data);
	}

	function export_waste_inward_plant_list()
	{
		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));

		$this->load->model('waste_collection/Waste_model');
		$data['waste_records'] = $this->Waste_model->get_daily_waste_inward($data['from']);

		$data['main_content'] = '';
		$this->load->view('waste_collection/export_waste_inward_plant_list', $data);
	}
	function edit_waste_inward_plant()
	{

		$this->load->model('waste_collection/Waste_model');
		$data['waste_rec'] = $this->Waste_model->edit_daily_waste_inward_by_id();
		$data['main_content'] = 'waste_collection/edit_waste_inward_plant';
		$this->load->view('includes/template', $data);
	}

	function update_waste_inward_plant()
	{

		$this->load->model('waste_collection/Waste_model');
		$insert_id = $this->Waste_model->update_inward_plant();
		if ($insert_id != '') {
			$this->session->set_flashdata('success', 'Record Successfully Updated');
			redirect('waste_collection/view_waste_inward_plant_list');
		} else {
			$this->session->set_flashdata('warning', 'Duplicate Records');
			redirect('waste_collection/edit_waste_inward_plant');
		}
	}
	/* --------------- --------------------Setup Scanning Machine -------------------------- -----------------------------*/

	function show_scanning_machine()
	{
		$data['id'] = $this->input->post('id');

		$this->load->model('waste_collection/Waste_model');
		$data['machine_records'] = $this->Waste_model->get_machine_records();


		$data['main_content'] = 'waste_collection/view_scanning_machine';
		$this->load->view('includes/template', $data);
	}

	function add_scanning_machine()
	{
		$data['title'] = "Scanning Machine";
		$this->load->model('waste_collection/Waste_model');
		$flag = $this->Waste_model->add_scanning_record();
		if ($flag == 0) {
			$this->session->set_flashdata('success', 'Record Successfully Saved');
			redirect('waste_collection/view_scanning_machine_list');
		} else {
			$this->session->set_flashdata('error');
			redirect('waste_collection/view_scanning_machine');
		}
	}
	function view_scanning_machine_list()
	{
		$data['id'] = $this->input->post('id');
		$this->load->model('waste_collection/Waste_model');
		$data['machine_records'] = $this->Waste_model->get_machine_records();

		$data['main_content'] = 'waste_collection/view_scanning_machine_list';
		$this->load->view('includes/template', $data);
	}
	function edit_scanning_machine_list()
	{
		$data['id'] = $this->input->post('id');
		$this->load->model('waste_collection/Waste_model');
		$data['records'] = $this->Waste_model->get_scanning_records();

		$data['main_content'] = 'waste_collection/edit_scanning_machine_list';
		$this->load->view('includes/template', $data);
	}
	function update_scanning_machine_list()
	{
		$data['id'] = $this->input->post('id');
		$this->load->model('waste_collection/Waste_model');
		$id = $this->Waste_model->update_scanning_machine();
		if ($id == 1) {
			$this->session->set_flashdata('success', 'Record Successfully Updated');
			redirect('waste_collection/view_scanning_machine_list');
		} else {
			$this->session->set_flashdata('error', 'Record Already Exist');
			redirect('waste_collection/view_scanning_machine_list');
		}
	}
	function delete_machine()
	{
		$data['id'] = $this->input->post('id');
		$this->load->model('waste_collection/Waste_model');
		$res = $this->Waste_model->delete_machine_record();
		echo $res;
	}
	/*---------------------Material Description -------------------------------------------------------------------*/

	function show_material_description()
	{
		$data['title'] = "Material Description";
		$data['material_id'] = $this->input->post('material_id');
		$this->load->model('waste_collection/Waste_model');
		$data['machine_records'] = $this->Waste_model->get_material_description();
		$data['main_content'] = 'waste_collection/view_material_description';
		$this->load->view('includes/template', $data);
	}
	function add_material_desc()
	{
		$data['title'] = "Material Description";
		$this->load->model('waste_collection/Waste_model');
		$flag = $this->Waste_model->add_material();
		if ($flag == 0) {
			$this->session->set_flashdata('success', 'Record Successfully Saved');
			redirect('waste_collection/view_material_desc_list');
		} else {
			$this->session->set_flashdata('error');
			redirect('waste_collection/view_material_description');
		}
	}
	function view_material_desc_list()
	{
		$data['material_id'] = $this->input->post('material_id');
		$this->load->model('waste_collection/Waste_model');
		$data['machine_records'] = $this->Waste_model->get_material_description();
		$data['main_content'] = 'waste_collection/view_material_desc_list';
		$this->load->view('includes/template', $data);
	}

	function edit_material_description()
	{
		$data['material_id'] = $this->input->post('material_id');
		$this->load->model('waste_collection/Waste_model');
		$data['records'] = $this->Waste_model->get_material_records();

		$data['main_content'] = 'waste_collection/edit_material_description';
		$this->load->view('includes/template', $data);
	}
	function update_material_desc_list()
	{
		$data['material_id'] = $this->input->post('material_id');

		$this->load->model('waste_collection/Waste_model');
		$id = $this->Waste_model->update_material_desc();
		if ($id == 1) {
			$this->session->set_flashdata('success', 'Record Successfully Updated');
			redirect('waste_collection/view_material_desc_list');
		} else {
			$this->session->set_flashdata('error', 'Record Already Exist');
			redirect('waste_collection/view_material_desc_list');
		}
	}
	/*	--------------------------End Material Description----------------------------------------*/

	/*------------------------------------Working Time ---------------------------------------------------------*/
	function show_working_time()
	{
		$data['title'] = "Working Time";
		$data['id'] = $this->input->post('id');
		$this->load->model('waste_collection/Waste_model');
		$data['time'] = $this->Waste_model->get_working_time();
		$data['main_content'] = 'waste_collection/view_working_time';
		$this->load->view('includes/template', $data);
	}
	function add_working_time()
	{
		$data['title'] = "Working Time";
		$this->load->model('waste_collection/Waste_model');
		$flag = $this->Waste_model->add_time();
		if ($flag == 0) {
			$this->session->set_flashdata('success', 'Record Successfully Saved');
			redirect('waste_collection/view_working_time_list');
		} else {
			$this->session->set_flashdata('error');
			redirect('waste_collection/view_working_time');
		}
	}
	function view_working_time_list()
	{
		$data['id'] = $this->input->post('id');
		$this->load->model('waste_collection/Waste_model');
		$data['time'] = $this->Waste_model->get_working_time();
		$data['main_content'] = 'waste_collection/view_working_time_list';
		$this->load->view('includes/template', $data);
	}
	function edit_working_time()
	{
		$data['id'] = $this->input->post('id');
		$this->load->model('waste_collection/Waste_model');
		$data['time'] = $this->Waste_model->get_time();

		$data['main_content'] = 'waste_collection/edit_working_time';
		$this->load->view('includes/template', $data);
	}
	function update_working_time()
	{
		$data['id'] = $this->input->post('id');

		$this->load->model('waste_collection/Waste_model');
		$id = $this->Waste_model->update_time();


		if ($id == 1) {
			$this->session->set_flashdata('success', 'Record Successfully Updated');
			redirect('waste_collection/view_working_time_list');
		} else {
			$this->session->set_flashdata('error', 'Record Already Exist');
			redirect('waste_collection/view_working_time_list');
		}
	}
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	function show_daily_waste_collection()
	{
		$data['id'] = $this->input->get('id');
		$data['f_date'] = $this->input->get('f_date');

		if ($data['id'] != '')
			$data['id'] = $this->input->get('id');
		else
			$data['id'] = '';

		if ($data['f_date'] != '')
			$data['f_date'] = $this->input->get('f_date');
		else
			$data['f_date'] = date('d-m-Y');

		//$yesterday = date("d-m-Y", mktime(0, 0, 0, date("m") , date("d")-1,date("Y")));
		//$data['f_date']=$this->input->post('from');

		$data['machine_no'] = "";
		$data['barcode'] = "";
		$data['occu_name'] = "";
		$data['bag_wt'] = "";
		$data['vehicle_id'] = "";

		//$date=$_REQUEST['f_date'];

		$this->load->model('waste_collection/Waste_model');
		$data['scanning_records'] = $this->Waste_model->get_scanned_records();

		$this->load->model('waste_collection/Waste_model');
		$data['waste_records'] = $this->Waste_model->get_daily_waste($data['id'], $data['f_date']);

		//$data['color_records'] =$this->Waste_model->get_color();
		$this->load->model('vehicle/Vehicle_model');
		$data['vehicle_records'] = $this->Vehicle_model->get_not_expired_vehicle_list();

		$data['main_content'] = 'waste_collection/view_daily_waste_collection';
		$this->load->view('includes/template', $data);
	}
	function show_daily_waste_collection_corona()
	{
		$data['id'] = $this->input->get('id');
		$data['f_date'] = $this->input->get('f_date');

		if ($data['id'] != '')
			$data['id'] = $this->input->get('id');
		else
			$data['id'] = '';

		if ($data['f_date'] != '')
			$data['f_date'] = $this->input->get('f_date');
		else
			$data['f_date'] = date('d-m-Y');

		//$yesterday = date("d-m-Y", mktime(0, 0, 0, date("m") , date("d")-1,date("Y")));
		//$data['f_date']=$this->input->post('from');

		$data['machine_no'] = "";
		$data['barcode'] = "";
		$data['occu_name'] = "";
		$data['bag_wt'] = "";
		$data['vehicle_id'] = "";

		//$date=$_REQUEST['f_date'];

		$this->load->model('waste_collection/Waste_model');
		$data['scanning_records'] = $this->Waste_model->get_scanned_records();

		$this->load->model('waste_collection/Waste_model');
		$data['waste_records'] = $this->Waste_model->get_daily_waste($data['id'], $data['f_date']);

		//$data['color_records'] =$this->Waste_model->get_color();
		$this->load->model('vehicle/Vehicle_model');
		$data['vehicle_records'] = $this->Vehicle_model->get_not_expired_vehicle_list();

		$data['main_content'] = 'waste_collection/view_daily_waste_collection_corona';
		$this->load->view('includes/template', $data);
	}
	function add_barcode()
	{

		$barcode = $this->input->post('barcode');
		$length = strlen($barcode);

		if ($length == 12) {
			$machine_no = $this->input->post('machine_no');
			$page = $this->input->post('page');
			//$data['from']=$this->input->post('from');
			//$f=$data['from'];
			$v_id = $this->input->post('vehicle_id');
			$f_date = $this->input->post('from');

			$this->load->model('waste_collection/Waste_model');
			$this->Waste_model->add_barcode_test();

			redirect("waste_collection/show_daily_waste_collection?id=$v_id&f_date=$f_date");
		} else if ($length == 15) {
			$this->load->model('waste_collection/Waste_model');
			$v_id = $this->input->post('vehicle_id');
			$f_date = $this->input->post('from');
			$status = $this->Waste_model->add_barcode_details($page);
			//echo $status;
			//redirect("waste_collection/show_daily_waste_collection_old?id='$v_id'");
			if ($this->input->post('createdbyid') == 9)
				redirect("waste_collection/show_daily_waste_collection_corona?id=$v_id&f_date=$f_date");
			else

				redirect("waste_collection/show_daily_waste_collection?id=$v_id&f_date=$f_date");
		} else {
		}
	}

	function view_waste_collection_list()
	{
		//$yesterday = date("d-m-Y", mktime(0, 0, 0, date("m") , date("d")-1,date("Y")));
		$data['from'] = date('d-m-Y');
		$data['machine_no'] = '';
		$data['color_records'] = array();
		$data['waste_records'] = array();
		$data['waste_outward'] = array();
		$data['covid'] = 'ALL';


		$data['includebag'] = '';
    // clear old filter
    $this->session->unset_userdata('waste_filter');

    $data['waste_records'] = array();

		$this->load->model('waste_collection/Waste_model');
		$data['scanning_records'] = $this->Waste_model->get_scanned_records();

		$this->load->model('report_model/report_model');
		$data['machine_records'] = $this->report_model->get_machine_id();

		$data['main_content'] = 'waste_collection/view_daily_waste_collection_list';
		$this->load->view('includes/template', $data);
	}

	function get_daily_waste_collection()
	{
		$filter = array(
			'from'       => $this->input->post('from')
		);
	
		// If coming from redirect (POST empty), read SESSION
		if (empty($filter['from'])) {
			$filter = $this->session->userdata('waste_filter');
		} else {
			$this->session->set_userdata('waste_filter', $filter);
		}
		$data['from']       = $filter['from'];
		$data['machine_no'] = $this->input->post('machine_no');
	//   $data['from'] = $this->input->post('from');

		$data['covid'] = $this->input->post('covid');

		$data['includebag'] = $this->input->post('includebag');

		$this->load->model('waste_collection/Waste_model');
		//$data['color_records'] = $this->Waste_model->get_color();
		$data['waste_records'] = $this->Waste_model->get_daily_waste_collection();
		//	$data['waste_outward'] = $this->Waste_model->get_waste_collection_outward();
		$data['scanning_records'] = $this->Waste_model->get_scanned_records();

		$this->load->model('report_model/report_model');
		$data['machine_records'] = $this->report_model->get_machine_id();

		$data['main_content'] = 'waste_collection/view_daily_waste_collection_list';
		$this->load->view('includes/template', $data);
	}

	function export_daily_waste_collection()
	{

		$data['machine_no'] = $this->input->post('machine_no');
		$data['from'] = $this->input->post('from');
		$data['covid'] = $this->input->post('covid');

		$this->load->model('waste_collection/Waste_model');
		//$data['color_records'] = $this->Waste_model->get_color();
		$data['waste_records'] = $this->Waste_model->get_daily_waste_collection();
		//	$data['waste_outward'] = $this->Waste_model->get_waste_collection_outward();
		$data['scanning_records'] = $this->Waste_model->get_scanned_records();

		$this->load->view('waste_collection/export_daily_waste_collection_list', $data);
	}
	function edit_daily_waste_collection()
	{

		$this->load->model('waste_collection/Waste_model');
		$data['waste_rec'] = $this->Waste_model->edit_daily_waste_collection_by_id();
		$data['main_content'] = 'waste_collection/edit_daily_waste_collection';
		$this->load->view('includes/template', $data);
	}

	function update_daily_waste_collection()
	{

		$this->load->model('waste_collection/Waste_model');
		 $insert_id = $this->Waste_model->update_waste_collection();
		if ($insert_id != '') {
			$this->session->set_flashdata('success', 'Record Successfully Updated');
			redirect('waste_collection/get_daily_waste_collection');
		} else {
			$this->session->set_flashdata('warning', 'Duplicate Records');
			redirect('waste_collection/edit_daily_waste_collection');
		}
	}


	function show_waste_outward_register()
	{
		$data['title'] = "Waste OutWard Register";
		$data['from'] = date('Y-m-d');
		$data['waste_types'] = "";

		$this->load->model('waste_collection/Waste_model');
		$data['waste_rec'] = $this->Waste_model->get_max_batch();

		$data['main_content'] = 'waste_collection/view_waste_outward_register';

		$this->load->view('includes/template', $data);
	}

	function add_waste_outward_master()
	{
		$this->load->model('waste_collection/Waste_model');
		$insert_id = $this->Waste_model->waste_collection_outward_master();
		if ($insert_id != '') {
			$this->session->set_flashdata('success', 'Record Successfully Updated');
			redirect('waste_collection/waste_collection_outward_list');
		} else {
			$this->session->set_flashdata('warning', 'Duplicate Records');
			redirect('waste_collection/show_waste_outward_register');
		}
	}
	/*----------------------Waste Outward To Plant-----------------------------------------------*/

	function show_waste_outward_to_plant()
	{
		$data['title'] = "Waste Outward To Plant";

		$this->load->model('company/company_model');
		$data['supplier_records'] = $this->company_model->get_vendor_records();
		$this->load->model('vehicle/Vehicle_model');
		$data['vehicle_records'] = $this->Vehicle_model->get_not_expired_vehicle_list();
		$data['main_content'] = 'waste_collection/view_waste_outward_to_plant';
		$this->load->view('includes/template', $data);
	}

	function view_waste_outward_plant_list()
	{
		$data['title'] = "Waste Outward Plant List";
		if ($this->input->post('from')) {
			$data['from'] = $this->input->post('from');
			$data['to'] = $this->input->post('to');
		} else {
			$data['from'] = date('Y-m-d');
			$data['to'] = date('Y-m-d');
		}
		//	$data['from'] = date('d-m-y');
		$this->load->model('waste_collection/Waste_model');
		$data['waste_records'] = $this->Waste_model->get_outward_plant($data['from'], $data['to']);
		$data['main_content'] = 'waste_collection/view_waste_outward_plant_list';
		$this->load->view('includes/template', $data);
	}
	function view_edit_outward_plant()
	{
		$this->load->model('company/company_model');
		$data['supplier_records'] = $this->company_model->get_vendor_records();
		$this->load->model('vehicle/Vehicle_model');
		$data['vehicle_records'] = $this->Vehicle_model->get_not_expired_vehicle_list();
		$this->load->model('waste_collection/Waste_model');
		$data['waste_records'] = $this->Waste_model->get_outward_plant_id();
		$data['records'] = $this->Waste_model->get_outward_plant_tx_id();
		$data['main_content'] = 'waste_collection/edit_waste_outward_to_plant';
		$this->load->view('includes/template', $data);
	}

	function add_waste_outward_to_plant()
	{
		$this->load->model('waste_collection/Waste_model');
		$insert_id = $this->Waste_model->waste_outward_to_plant();
		if ($insert_id != '') {
			$this->session->set_flashdata('success', 'Record Successfully Updated');
			redirect('waste_collection/view_waste_outward_plant_list');
		} else {
			$this->session->set_flashdata('warning', 'Duplicate Records');
			redirect('waste_collection/show_waste_outward_to_plant');
		}
	}

	function update_waste_outward_to_plant()
	{
		$this->load->model('waste_collection/Waste_model');
		$insert_id = $this->Waste_model->update_waste_outward_to_plant();
		if ($insert_id != '') {
			$this->session->set_flashdata('success', 'Record Successfully Updated');
			redirect('waste_collection/view_waste_outward_plant_list');
		} else {
			$this->session->set_flashdata('warning', 'Duplicate Records');
			redirect('waste_collection/view_edit_outward_plant');
		}
	}
	/*--------------------------End Waste Outward To Plant------------------------------------------*/
	/*----------------------Waste Outward To Plant-----------------------------------------------*/
	function waste_manual_entries()
	{
		$data['title'] = "Waste Manual Entries";

		$this->load->model('bags/Bags_master_model');
		$data['occu_records'] = $this->Bags_master_model->get_occupier_details();

		$this->load->model('route/Routes_model');
		$data['routes_records'] = $this->Routes_model->get_records();

		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records'] = $this->vehicle_model->get_records();

		$this->load->model('vehicle/Vehicle_model');
		$data['driver_records'] = $this->Vehicle_model->get_records_sort_by_order();

		$this->load->model('report_model/report_model');
		$data['machine_records'] = $this->report_model->get_machine_id();

		$data['main_content'] = 'waste_collection/waste_manual_entries';
		$this->load->view('includes/template', $data);
	}
	function add_waste_manual_entry()
	{
		// print_r($_POST);
		// exit;

		$data['title'] = "BMW Registration (Add)";
		$this->load->model('waste_collection/Waste_model');
		echo $insert_id = $this->Waste_model->add_waste_manual_entry();
		// if($insert_id)
		// {
		// 	$this->session->set_flashdata('success','Record Successfully Saved');
		// 	redirect('Waste_collection/waste_manual_entries');
		// }
		// else {
		// 	$this->session->set_flashdata('error','Record Not Saved');
		// 	redirect('Waste_collection/waste_manual_entries');
		// }
	}

	public function add_waste_manual_entry_data()
	{
		$route_master_id = $this->input->post('route_master_id');
		$data = array(

			'collectiondate' => date('Y-m-d', strtotime($this->input->post('collectiondate'))),
			'collectiontime' => date('H:i:s', strtotime($this->input->post('collectionTime'))),
			'machine_id' => $this->input->post('machine_id'),
			'latitude' => $this->input->post('Latitude'),
			'longitude' => $this->input->post('Longitude'),

		);

		$this->load->model('waste_collection/Waste_model');
		$update_status = $this->Waste_model->add_waste_manual_entry_data($route_master_id, $data);

		echo $update_status ? 1 : 0; // Return success or failure
	}
	/*--------------------------End End Waste manual  entries------------------------------------------*/

	function waste_collection_outward_list()
	{
		$data['from'] = date('d-m-Y');
		$data['waste_type'] = '';
		$this->load->model('waste_collection/Waste_model');
		$data['waste_records'] = array();
		$data['main_content'] = 'waste_collection/view_waste_outward_list';
		$this->load->view('includes/template', $data);
	}

	function get_waste_collection_outward()
	{
		$data['from'] = $this->input->post('from');
		$data['waste_type'] = $this->input->post('waste_type');
		$this->load->model('waste_collection/Waste_model');
		$data['waste_records'] = $this->Waste_model->get_waste_outward_record_list();
		$data['main_content'] = 'waste_collection/view_waste_outward_list';
		$this->load->view('includes/template', $data);
	}

	function waste_outward_record()
	{
		$barcode = $this->input->post('name');

		$this->load->model('waste_collection/Waste_model');
		$data['waste_records'] = $this->Waste_model->get_outward_register_records($barcode);

		foreach ($data['waste_records'] as $row) {
			$issue_cnt = $row->issue_cnt;
			$collect_cnt = $row->collect_cnt;
			$out_cnt = $row->out_cnt;
			$occupier_id = $row->occupier_id;
			$cust_no = $row->cust_no;
			$cust_code = $row->cust_code;
			$occu_name = $row->occu_name;
			$CollectionID = $row->CollectionID;
			$Barcode = $row->Barcode;
			$VehicleID = $row->VehicleID;
			$Weight = $row->Weight;
			$InwardType = $row->InwardType;
		}
		$value = array(
			'issue_cnt' => $issue_cnt,
			'collect_cnt' => $collect_cnt,
			'out_cnt' => $out_cnt,
			'occupier_id' => $occupier_id,
			'cust_no' => $cust_no,
			'cust_code' => $cust_code,
			'occu_name' => $occu_name,
			'CollectionID' => $CollectionID,
			'Barcode' => $Barcode,
			'VehicleID' => $VehicleID,
			'Weight' => $Weight,
			'InwardType' => $InwardType
		);
		echo json_encode($value);
	}

	function get_batch_id()
	{
		$this->load->model('waste_collection/Waste_model');
		$data = $this->Waste_model->get_batch_id();
	}
	function show_waste_inward_outward()
	{

		$data['title'] = "Waste Inward And Outward Flow";

		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));
		$data['to'] = date('d-m-Y');
		$data['outward_process'] = "";

		$data['main_content'] = 'waste_collection/view_waste_inward_outward';
		$this->load->view('includes/template', $data);
	}

	function get_waste_inward_outward()
	{

		$data['title'] = "Waste Inward And Outward Flow";
		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));
		$data['outward_process'] = $this->input->post('outward_process');

		$this->load->model('waste_collection/Waste_model');
		$data['waste_records'] = $this->Waste_model->get_inward_outward_records_collection();

		$data['main_content'] = 'waste_collection/view_waste_inward_outward';
		$this->load->view('includes/template', $data);
	}

	function show_waste_time_wise_outward()
	{

		$data['title'] = "Time Wise Outward";

		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$x = $data['temp']->from_date;
		$data['from'] = date('d-m-Y', strtotime($x));
		$data['to'] = date('d-m-Y');
		$data['diff_from'] = "";

		$data['main_content'] = 'waste_collection/view_waste_time_wise_outward';
		$this->load->view('includes/template', $data);
	}

	function get_waste_inward_outward_timewise()
	{

		$data['title'] = "Time Wise Outward";
		$data['from_date'] = $this->input->post('from');
		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));
		$data['diff_from'] = $this->input->post('diff_from');
		$from_date = date('Y-m-d', strtotime($this->input->post('from')));
		$to_date = date('Y-m-d', strtotime($this->input->post('to')));

		$this->load->model('waste_collection/Waste_model');
		$data['waste_records'] = $this->Waste_model->get_records_timewise_waste();
		$data['main_content'] = 'waste_collection/view_waste_time_wise_outward';

		$this->load->view('includes/template', $data);
	}

	function show_batch_wise_waste_details()
	{

		$data['title'] = "Batch-Wise Waste Process Details";
		$data['from'] = date('d-m-Y');

		$data['yellowq'] = "";
		$data['yelloww'] = "";
		$data['yellowopen'] = "";
		$data['yellowweight'] = "";
		$data['yellowoutward'] = "";
		$data['yellowoutweight'] = "";

		$data['redq'] = "";
		$data['redw'] = "";
		$data['redopen'] = "";
		$data['redweight'] = "";
		$data['redoutward'] = "";
		$data['redoutweight'] = "";

		$data['whitew'] = "";
		$data['whiteopen'] = "";
		$data['whiteweight'] = "";

		$data['total_yellow'] = "";
		$data['total_yellow_wt'] = "";

		$data['total_red'] = "";
		$data['total_red_wt'] = "";

		$data['total_white_wt'] = "";

		$data['total_closing_yellow'] = "";
		$data['total_closing_yellow_wt'] = "";

		$data['total_closing_red'] = "";
		$data['total_closing_red_wt'] = "";

		$data['total_closing_white_wt'] = "";

		$data['main_content'] = 'waste_collection/view_batch_wise_waste_details';
		$this->load->view('includes/template', $data);
	}

	function get_batch_wise_waste_details()
	{

		$data['title'] = "Batch-Wise Waste Process Details";
		date_default_timezone_set('Asia/Kolkata');
		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));

		$this->load->model('waste_collection/Waste_model');
		$data['waste_rec'] = $this->Waste_model->get_batchwise_opening();

		foreach ($data['waste_rec'] as $r) {
			if ($r->bcode == 'Y') {

				$data['yellowq'] = $r->col_count;
				$data['yelloww'] = $r->col_weight;
				$data['yellowopen'] = $r->op_bal_count;
				$data['yellowweight'] = $r->op_bal_weight;
				$data['yellowoutward'] = $r->out_count;
				$data['yellowoutweight'] = $r->out_weight;
			} elseif ($r->bcode == 'R') {

				$data['redq'] = $r->col_count;
				$data['redw'] = $r->col_weight;
				$data['redopen'] = $r->op_bal_count;
				$data['redweight'] = $r->op_bal_weight;
				$data['redoutward'] = $r->out_count;
				$data['redoutweight'] = $r->out_weight;
			} elseif ($r->bcode == 'B') {

				$data['blueq'] = $r->col_count;
				$data['bluew'] = $r->col_weight;
				$data['blueopen'] = $r->op_bal_count;
				$data['blueweight'] = $r->op_bal_weight;
				$data['blueoutward'] = $r->out_count;
				$data['blueoutweight'] = $r->out_weight;
			} elseif ($r->bcode == 'W') {

				$data['whitew'] = $r->col_weight;
				$data['whiteopen'] = $r->op_bal_weight;
				$data['whiteweight'] = $r->out_weight;
			}
		}

		//total

		$data['total_yellow'] = $data['yellowopen'];

		$data['total_yellow_wt'] = $data['yellowweight'];

		$data['total_red'] = $data['redopen'];
		$data['total_red_wt'] = $data['redweight'];
		$data['total_white_wt'] = $data['whiteopen'];

		//closing

		$data['total_closing_yellow'] = $data['total_yellow'] - $data['yellowoutward'];
		$data['total_closing_yellow_wt'] = $data['total_yellow_wt'] - $data['yellowoutweight'];
		$data['total_closing_red'] = $data['total_red'] - $data['redoutward'];
		$data['total_closing_red_wt'] = $data['total_red_wt'] - $data['redoutweight'];
		$data['total_closing_white_wt'] = $data['total_white_wt'] - $data['whiteweight'];
		$data['total_closing_blue'] = $data['total_blue'] - $data['blueoutward'];
		$data['total_closing_blue_wt'] = $data['total_blue_wt'] - $data['blueoutweight'];


		$this->load->model('waste_collection/Waste_model');
		$data['waste_process_rec'] = $this->Waste_model->get_batwise_process_details_processwise();
		$data['main_content'] = 'waste_collection/view_batch_wise_waste_details';
		$this->load->view('includes/template', $data);
	}

	function show_waste_not_incinerated()
	{

		$data['title'] = "Waste Not Incinerated Within 48 hours";

		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$x = $data['temp']->from_date;
		$data['from'] = date('d-m-Y', strtotime($x));
		$data['to'] = date('d-m-Y');
		$data['billing_schema_id'] = "";
		$data['show'] = "";
		$data['direct'] = "";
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
		$data['diff_from'] = "";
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
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);
		$data['schema_records'] = array();

		$data['main_content'] = 'waste_collection/view_waste_not_incinerated';
		$this->load->view('includes/template', $data);
	}

	function get_waste_not_incinerated()
	{

		$data['title'] = "Waste Not Incinerated Within 48 hours";

		date_default_timezone_set('Asia/Kolkata');

		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));
		$data['diff_from'] = $this->input->post('diff_from');
		$data['billing_schema_id'] = $this->input->post('occu_schema_id');
		$data['direct'] = $this->input->post('direct');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		$data['vehicle_frequency'] = $this->input->post('vehicle_frequency');
		$data['undertaking'] = $this->input->post('undertaking');

		$from_date = date('Y-m-d', strtotime($this->input->post('from')));
		$to_date = date('Y-m-d', strtotime($this->input->post('to')));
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
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);
		$this->load->model('waste_collection/Waste_model');
		$data['waste_records'] = $this->Waste_model->get_records_timewise_waste_48_hours();

		$this->load->model('category/schema_view_model');
		$data['schema_records'] = array();

		$data['main_content'] = 'waste_collection/view_waste_not_incinerated';
		$this->load->view('includes/template', $data);
	}


	function waste_defaulter_for_mpcb()
	{

		$data['title'] = "Waste Defaulters For MPCB";
		$data['from_date'] = date('01-01-Y');
		$data['to_date'] = date('d-m-Y');
		$data['direct'] = "";
		$data['waste_category'] = "";
		$data['show'] = "";
		$data['occu_schema_id'] = "";
		$data['month_id'] = date('m-Y');
		$data['financial_details_id'] = "";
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
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['fin_year'] = $data['temp']->active_year;
		$this->load->model('admin/month_model');
		$data['month_records'] = $this->month_model->get_records();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('waste_collection/Waste_model');
		$data['color_records'] = $this->Waste_model->get_bag_colour();
		$data['main_content'] = 'waste_collection/view_waste_defaulter_for_mpcb';
		$this->load->view('includes/template', $data);
	}

	function get_waste_defaulter_for_mpcb()
	{
		$data['title'] = "Waste Defaulters For MPCB";
		$data['division_id'] = $this->input->post('division_id');
		$data['from_date'] = $this->input->post('from_date');
		$data['to_date'] = $this->input->post('to_date');
		$data['waste_category'] = $this->input->post('waste_category');
		//	$data['from']= date('d-m-Y',strtotime($this->input->post('from')));
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['financial_details_id'] = $this->input->post('financial_details_id');
		$data['direct'] = $this->input->post('direct');
		$data['show'] = "";
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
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
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);
		$this->load->model('admin/month_model');
		$data['month_records'] = $this->month_model->get_records();
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['fin_year'] = $data['temp']->active_year;
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('waste_collection/Waste_model');
		$data['waste_records'] = $this->Waste_model->get_waste_defaulters_records();
		$this->load->model('waste_collection/Waste_model');
		$data['color_records'] = $this->Waste_model->get_bag_colour();
		$data['main_content'] = 'waste_collection/view_waste_defaulter_for_mpcb';
		$this->load->view('includes/template', $data);
	}


	function print_waste_defaulter_for_mpcb()
	{
		$data['title'] = "Waste Defaulters For MPCB";
		$data['division_id'] = $this->input->post('division_id');
		$data['from_date'] = $this->input->post('from_date');
		$data['to_date'] = $this->input->post('to_date');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['waste_category'] = $this->input->post('waste_category');
		$data['category'] = $this->input->post('category');
		//	$data['from']= date('d-m-Y',strtotime($this->input->post('from')));
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['financial_details_id'] = $this->input->post('financial_details_id');
		$data['direct'] = $this->input->post('direct');
		$data['show'] = "";
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();

		$this->load->model('waste_collection/Waste_model');
		$data['waste_records'] = $this->Waste_model->get_waste_defaulters_records();

		$this->load->model('waste_collection/Waste_model');
		$data['color_records'] = $this->Waste_model->get_bag_colour();

		$this->load->view('waste_collection/print_waste_defaulter_for_mpcb', $data);
	}

	function export_waste_defaulter_for_mpcb()
	{
		$data['title'] = "Waste Defaulters For MPCB";
		$data['division_id'] = $this->input->post('division_id');
		$data['from_date'] = $this->input->post('from_date');
		$data['to_date'] = $this->input->post('to_date');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['waste_category'] = $this->input->post('waste_category');
		$data['category'] = $this->input->post('category');
		//	$data['from']= date('d-m-Y',strtotime($this->input->post('from')));
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['financial_details_id'] = $this->input->post('financial_details_id');
		$data['direct'] = $this->input->post('direct');
		$data['show'] = "";
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('admin/month_model');
		$data['month_records'] = $this->month_model->get_records();
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['fin_year'] = $data['temp']->active_year;
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('waste_collection/Waste_model');
		$data['waste_records'] = $this->Waste_model->get_waste_defaulters_records();
		$this->load->model('waste_collection/Waste_model');
		$data['color_records'] = $this->Waste_model->get_bag_colour();
		$this->load->view('waste_collection/export_waste_defaulter_for_mpcb', $data);
	}

	////
	function waste_collection_details()
	{
		$data['title'] = "Waste Collection Details(MPCB)";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$x = $data['temp']->from_date;
		$data['from'] = date('d-m-Y', strtotime($x));
		$data['to'] = date('d-m-Y');
		$data['collection_status'] = "";
		$data['category_group'] = "";

		$data['weight'] = "";
		$data['show'] = "";
		$data['direct'] = "";
		$data['occu_schema_id'] = "";
		$data['occu_ward'] = "";
		$data['mpcb_zone'] = "";
		$data['zone'] = "";
		$data['city'] = "";
		$data['occu_location_id'] = "";
		$data['division_id'] = "";
		$data['category'] = "";
		$data['vehicle_frequency'] = "";
		$data['undertaking'] = "";
		$data['status'] = "";
		$data['occupier_id'] = "";

		$data['occu_route_id'] = "";
		$data['covid'] = "";
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$data['vehi_id'] = $this->input->post('vehicle_id');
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
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records'] = $this->vehicle_model->get_records();

		$data['main_content'] = 'waste_collection/view_waste_collection_details';
		$this->load->view('includes/template', $data);
	}

	function get_waste_collection_details()
	{
		
		$data['title'] = "Waste Collection Details(MPCB)";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['direct'] = $this->input->post('direct');
		$data['show'] = "";
		$data['occupier_id'] = $this->input->post('occupier_id');

		 $data['status'] = $this->input->post('status');
		$data['vehi_id'] = $this->input->post('vehicle_id');
		$data['weight'] = $this->input->post('weight');
		$data['covid'] = $this->input->post('covid');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		$data['vehicle_frequency'] = $this->input->post('vehicle_frequency');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['collection_status'] = $this->input->post('collection_status');
		$data['category_group'] = $this->input->post('category_group');
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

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
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);
		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records'] = $this->vehicle_model->get_records();
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();

		$this->load->model('waste_collection/Waste_model');
		$data['waste_records_no_call'] = $this->Waste_model->get_waste_collection_no_call_report();
		// print_r($data['waste_records_no_call']);

		$data['main_content'] = 'waste_collection/view_waste_collection_details';
		$this->load->view('includes/template', $data);
	}


	function print_waste_collection_details_mpcb()
	{

		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));
		$data['category'] = $this->input->post('category');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['division_id'] = $this->input->post('division');
		$data['direct'] = $this->input->post('direct');
		$data['show'] = "";
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['weight'] = $this->input->post('weight');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['covid'] = $this->input->post('covid');
		$data['collection_status'] = $this->input->post('collection_status');
		//$data['status'] = $this->input->post('$status');
				$data['status'] = $this->input->post('status');

		$data['occu_route_id'] = $this->input->post('occu_route_id');
		$data['category_group'] = $this->input->post('category_group');
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();

		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();

		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);

		$this->load->model('waste_collection/Waste_model');
		$data['waste_records_no_call'] = $this->Waste_model->get_waste_collection_no_call_report();

		$this->load->view('waste_collection/print_waste_collection_details_mpcb', $data);
	}

	function export_waste_collection_details_mpcb()
	{

		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));
		$data['category'] = $this->input->post('category');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['division_id'] = $this->input->post('division');
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['status'] = $this->input->post('status');

		$data['direct'] = $this->input->post('direct');
		$data['show'] = "";
		$data['weight'] = $this->input->post('weight');
		$data['covid'] = $this->input->post('covid');
		$data['collection_status'] = $this->input->post('collection_status');
		//$data['status'] = $this->input->post('$status');
		$data['vehicle_frequency'] = $this->input->post('vehicle_frequency');

		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['category_group'] = $this->input->post('category_group');
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] = $this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] = $this->pmc_location_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list'] = $this->pmc_location_model->get_mpcb_zone_list();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();

		$this->load->model('category/category_model');
		// $data['category_records']=$this->category_model->get_records_sort_by_order();
		$data['category_records'] = $this->category_model->get_records();

		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);

		$this->load->model('waste_collection/Waste_model');
		$data['waste_records_no_call'] = $this->Waste_model->get_waste_collection_no_call_report();

		$this->load->view('waste_collection/export_waste_collection_details_mpcb', $data);
	}

	/////

	function show_excess_weight_details()
	{

		$data['title'] = "Excess Weight Details";
		//	$data['from']=date('m-d-Y');
		$data['from'] = date('m-Y');
		$data['month_id'] = date('m-Y');
		$data['financial_details_id'] = "";
		// $data['division_id'] ="";
		$data['occu_schema_id'] = "";
		// $data['category'] ="";
		$data['show'] = "";
		$data['direct'] = "";
		$data['weight'] = "";
		// $data['zone']="";
		// $data['city']="";
		$data['covid'] = "All";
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
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);

		// $this->load->model('pmc_model/pmc_area_model');
		// $data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();

		// $this->load->model('pmc_model/pmc_location_model');
		// $data['zone_records'] =$this->pmc_location_model->get_zone_records();

		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['fin_year'] = $data['temp']->active_year;
		$data['finance_records'] = $this->finance_model->get_records();

		$this->load->model('admin/month_model');
		$data['month_records'] = $this->month_model->get_records();

		// $this->load->model('category/category_model');
		// $data['category_records']=$this->category_model->get_records_sort_by_order();

		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();

		// $this->load->model('division/pmc_division_model');
		// $data['division_records'] =$this->pmc_division_model->get_records();

		$data['main_content'] = 'waste_collection/view_excess_weight_details';
		$this->load->view('includes/template', $data);
	}

	function get_excess_weight_details()
	{

		$data['title'] = "Excess Weight Details";
		$data['from'] = $this->input->post('from');
		$data['weight'] = $this->input->post('weight');
		$data['month_id'] = $this->input->post('month_id');
		// $data['division_id']=$this->input->post('division_id');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		// $data['category'] =$this->input->post('category');
		$data['show'] = "";
		$data['direct'] = $this->input->post('direct');
		// $data['zone']=$this->input->post('zone');
		// $data['city']=$this->input->post('city');
		$data['covid'] = $this->input->post('covid');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		$data['vehicle_frequency'] = $this->input->post('vehicle_frequency');
		$data['undertaking'] = $this->input->post('undertaking');

		// $this->load->model('pmc_model/pmc_area_model');
		// $data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
		//  $this->load->model('pmc_model/pmc_location_model');
		//  $data['zone_records'] =$this->pmc_location_model->get_zone_records();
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
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);


		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['fin_year'] = $data['temp']->active_year;
		$data['finance_records'] = $this->finance_model->get_records();

		$this->load->model('admin/month_model');
		$data['month_records'] = $this->month_model->get_records();

		// $this->load->model('category/category_model');
		// $data['category_records']=$this->category_model->get_records_sort_by_order();

		// $this->load->model('division/pmc_division_model');
		// $data['division_records'] =$this->pmc_division_model->get_records();

		$this->load->model('waste_collection/Waste_model');
		$data['waste_records'] = $this->Waste_model->get_excess_weight_records();

		$data['main_content'] = 'waste_collection/view_excess_weight_details';
		$this->load->view('includes/template', $data);
	}

	function print_excess_weight_waste_details()
	{

		$data['title'] = "Excess Weight Details";
		$data['from'] = $this->input->post('from');
		$data['weight'] = $this->input->post('weight');
		$data['month_id'] = $this->input->post('month_id');
		$data['division_id'] = $this->input->post('division_id');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['category'] = $this->input->post('category');
		$data['show'] = "";
		$data['direct'] = $this->input->post('direct');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');

		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['fin_year'] = $data['temp']->active_year;
		$data['finance_records'] = $this->finance_model->get_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('admin/month_model');
		$data['month_records'] = $this->month_model->get_records();

		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();

		$this->load->model('waste_collection/Waste_model');
		$data['waste_records'] = $this->Waste_model->get_excess_weight_records();

		$this->load->view('waste_collection/print_excess_weight_waste_details', $data);
	}



	function export_excess_weight_waste_details()
	{

		$data['title'] = "Excess Weight Details";
		$data['from'] = $this->input->post('from');
		$data['weight'] = $this->input->post('weight');
		$data['month_id'] = $this->input->post('month_id');
		$data['division_id'] = $this->input->post('division_id');
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['category'] = $this->input->post('category');
		$data['show'] = "";
		$data['direct'] = $this->input->post('direct');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');

		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['fin_year'] = $data['temp']->active_year;
		$data['finance_records'] = $this->finance_model->get_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('admin/month_model');
		$data['month_records'] = $this->month_model->get_records();

		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();

		$this->load->model('waste_collection/Waste_model');
		$data['waste_records'] = $this->Waste_model->get_excess_weight_records();

		$this->load->view('waste_collection/export_excess_weight_waste_details', $data);
	}

	////

	function get_daily_waste_record()
	{
		$barcode = $this->input->post('name');
		$customer_id = $this->input->post('customer_id');
		$this->load->model('waste_collection/Waste_model');
		$data = $this->Waste_model->get_daily_waste_records($barcode);
		$this->output->set_output(json_encode($data));
		json . parse_str($data['waste_outward_records']);
	}

	function daily_collected_barcode()
	{

		$barcode = $this->input->post('name');
		$customer_id = $this->input->post('customer_id');
		$this->load->model('waste_collection/Waste_model');
		$data = $this->Waste_model->get_daily_collected_barcode($barcode);
		$this->output->set_output(json_encode($data));
		json . parse_str($data['waste_outward_records']);
	}


	function show_occupier_wise_collection_details()
	{

		$data['title'] = "Occupier Wise Collection Details";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));
		$data['to'] = date('d-m-Y');
		$data['vehi_id'] = $this->input->post('vehicle_id');
		$data['category'] = "";
		$data['show'] = "";
		$data['direct'] = "";
		$data['division_id'] = "";
		$data['cust_code'] = "";
		$data['occupier_display_name'] = "";
		$data['occupier_id'] = "";
		$data['occu_type'] = "";
		$data['machine'] = "";
		$data['city'] = "";
		$zone['zone'] = "";
		$data['covid'] = "All";

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('category/Category_model');
		$data['category_records'] = $this->Category_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records'] = $this->vehicle_model->get_records();
		$data['main_content'] = 'waste_collection/view_occpier_wise_collection_details';
		$this->load->view('includes/template', $data);
	}

	function get_occpier_wise_collection_details()
	{
		$data['title'] = "Occupier Wise Collection Details";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['month_id'] = $this->input->post('month_id');
		$data['vehi_id'] = $this->input->post('vehicle_id');
		$data['category'] = $this->input->post('category');
		$data['show'] = "";
		$data['division_id'] = $this->input->post('division_id');
		$data['cust_code'] = $this->input->post('cust_code');
		$data['machine'] = $this->input->post('machine_no');
		$data['occu_type'] = $this->input->post('occu_type');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['covid'] = $this->input->post('covid');

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		if ($this->input->post('occupier_id') != "") {
			$data['occupier_id'] = $this->input->post('occupier_id');
		} else if ($this->input->post('occ_id_waste') != "") {
			$data['occupier_id'] = $this->input->post('occ_id_waste');
		} else {
			$data['occupier_id'] = $this->input->post('occupier_id');
		}
		if ($this->input->post('from') == "") {
			/*$this->load->model('occupier/occupier_model');
		        $data['occupier_detail'] =  $this->occupier_model->get_occupier_all_details($data['occupier_id']);
		        foreach($data['occupier_detail'] as $row) {
				$from = $row->occu_registration;
			}
			$data['from']=$from;*/

			$this->load->model('admin/finance_model');
			$data['temp'] = $this->finance_model->get_active_fin_year_descr();
			$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));
		} else {
			$data['from'] = $this->input->post('from');
		}
		if ($this->input->post('to') == "") {
			$data['to'] = date('d-m-Y');
		} else {
			$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));
		}
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records'] = $this->vehicle_model->get_records();
		$this->load->model('waste_collection/waste_model');
		$data['waste_records'] = $this->waste_model->get_excess_weight_records_occupier_wise($data['occupier_id']);
		$data['main_content'] = 'waste_collection/view_occpier_wise_collection_details';
		$this->load->view('includes/template', $data);
	}


	function print_occpier_wise_waste_collection_details()
	{
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['month_id'] = $this->input->post('month_id');
		$data['vehi_id'] = $this->input->post('vehicle_id');
		$data['category'] = $this->input->post('category');
		$data['show'] = "";
		$data['division_id'] = $this->input->post('division_id');
		$data['cust_code'] = $this->input->post('cust_code');
		$data['machine'] = $this->input->post('machine_no');
		$data['occu_type'] = $this->input->post('occu_type');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['covid'] = $this->input->post('covid');

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		if ($this->input->post('occupier_id') != "") {
			$data['occupier_id'] = $this->input->post('occupier_id');
		} else if ($this->input->post('occ_id_waste') != "") {
			$data['occupier_id'] = $this->input->post('occ_id_waste');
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
			$data['to'] = date('d-m-Y');
		} else {
			$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));
		}

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records'] = $this->vehicle_model->get_records();
		$this->load->model('waste_collection/waste_model');
		$data['waste_records'] = $this->waste_model->get_excess_weight_records_occupier_wise($data['occupier_id']);
		$this->load->view('waste_collection/print_occpier_wise_waste_collection_details', $data);
	}


	function export_occpier_wise_waste_collection_details()
	{
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['month_id'] = $this->input->post('month_id');
		$data['vehi_id'] = $this->input->post('vehicle_id');
		$data['category'] = $this->input->post('category');
		$data['show'] = "";
		$data['division_id'] = $this->input->post('division_id');
		$data['cust_code'] = $this->input->post('cust_code');
		$data['machine'] = $this->input->post('machine_no');
		$data['occu_type'] = $this->input->post('occu_type');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['covid'] = $this->input->post('covid');

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		if ($this->input->post('occupier_id') != "") {
			$data['occupier_id'] = $this->input->post('occupier_id');
		} else if ($this->input->post('occ_id_waste') != "") {
			$data['occupier_id'] = $this->input->post('occ_id_waste');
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
			$data['to'] = date('d-m-Y');
		} else {
			$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));
		}
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records'] = $this->vehicle_model->get_records();
		$this->load->model('waste_collection/waste_model');
		$data['waste_records'] = $this->waste_model->get_excess_weight_records_occupier_wise($data['occupier_id']);
		$this->load->view('waste_collection/export_occpier_wise_waste_collection_details', $data);
	}

	/////////////////////////////////////VEHICAL WISE WASTE REPORT START/////////////////////////////////////////////

	function view_vehical_wise_waste_report()
	{
		$data['title'] = "VEHICAL WISE WASTE REPORT";
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = date('d-m-Y');
		$data['to'] = date('d-m-Y');
		$data['vehi_id'] = $this->input->post('vehicle_id');
		$data['show'] = "";
		$data['direct'] = "";
		$data['cust_code'] = "";
		$data['occupier_display_name'] = "";
		$data['occupier_id'] = "";
		$data['occu_type'] = "";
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
		$data['covid'] = "ALL";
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
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);
		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records'] = $this->vehicle_model->get_records();
		$data['main_content'] = 'waste_collection/view_vehical_wise_report';
		$this->load->view('includes/template', $data);
	}

	function get_vehical_wise_details()
	{
		$data['title'] = "VEHICAL WISE WASTE REPORT";
		$data['month_id'] = $this->input->post('month_id');
		$data['vehi_id'] = $this->input->post('vehicle_id');
		$data['show'] = "";
		$data['cust_code'] = $this->input->post('cust_code');
		$data['machine'] = $this->input->post('machine_no');
		$data['occu_type'] = $this->input->post('occu_type');
		$data['covid'] = $this->input->post('covid');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		$data['vehicle_frequency'] = $this->input->post('vehicle_frequency');
		$data['undertaking'] = $this->input->post('undertaking');
		if ($this->input->post('occupier_id') != "") {
			$data['occupier_id'] = $this->input->post('occupier_id');
		} else if ($this->input->post('occ_id_waste') != "") {
			$data['occupier_id'] = $this->input->post('occ_id_waste');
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
			$data['to'] = date('d-m-Y');
		} else {
			$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));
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
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);
		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records'] = $this->vehicle_model->get_records();
		$this->load->model('waste_collection/waste_model');
		$data['waste_records'] = $this->waste_model->get_excess_weight_records_occupier_wise($data['occupier_id']);
		$data['main_content'] = 'waste_collection/view_vehical_wise_report';
		$this->load->view('includes/template', $data);
	}


	function print_vehical_wise_report()
	{
		$data['month_id'] = $this->input->post('month_id');
		$data['vehi_id'] = $this->input->post('vehicle_id');
		$data['category'] = $this->input->post('category');
		$data['show'] = "";
		$data['division_id'] = $this->input->post('division_id');
		$data['cust_code'] = $this->input->post('cust_code');
		$data['machine'] = $this->input->post('machine_no');
		$data['occu_type'] = $this->input->post('occu_type');
		$data['covid'] = $this->input->post('covid');


		if ($this->input->post('occupier_id') != "") {
			$data['occupier_id'] = $this->input->post('occupier_id');
		} else if ($this->input->post('occ_id_waste') != "") {
			$data['occupier_id'] = $this->input->post('occ_id_waste');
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
			$data['to'] = date('d-m-Y');
		} else {
			$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));
		}
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records'] = $this->vehicle_model->get_records();
		$this->load->model('waste_collection/waste_model');
		$data['waste_records'] = $this->waste_model->get_excess_weight_records_occupier_wise($data['occupier_id']);
		$this->load->view('prints/print_vehical_wise_report', $data);
	}

	function export_vehical_wise_report()
	{
		$data['month_id'] = $this->input->post('month_id');
		$data['vehi_id'] = $this->input->post('vehicle_id');
		$data['category'] = $this->input->post('category');
		$data['show'] = "";
		$data['division_id'] = $this->input->post('division_id');
		$data['cust_code'] = $this->input->post('cust_code');
		$data['machine'] = $this->input->post('machine_no');
		$data['occu_type'] = $this->input->post('occu_type');
		$data['covid'] = $this->input->post('covid');

		if ($this->input->post('occupier_id') != "") {
			$data['occupier_id'] = $this->input->post('occupier_id');
		} else if ($this->input->post('occ_id_waste') != "") {
			$data['occupier_id'] = $this->input->post('occ_id_waste');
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
			$data['to'] = date('d-m-Y');
		} else {
			$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));
		}
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records'] = $this->vehicle_model->get_records();
		$this->load->model('waste_collection/waste_model');
		$data['waste_records'] = $this->waste_model->get_excess_weight_records_occupier_wise($data['occupier_id']);
		$this->load->view('excel_reports/export_vehical_wise_report', $data);
	}

	/////////////////////////////////////VEHICAL WISE WASTE REPORT END/////////////////////////////////////////////


	function show_waste_processing_details()
	{

		$data['title'] = "Waste Processing Details";

		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));
		$data['to'] = date('d-m-Y');

		$data['yellowq'] = "";
		$data['yelloww'] = "";
		$data['redq'] = "";
		$data['redw'] = "";
		$data['whitew'] = "";
		$data['yellowR'] = "";
		$data['yellowwt'] = "";
		$data['yellowoutward'] = "";
		$data['yellowoutweight'] = "";

		$data['redR'] = "";
		$data['redwt'] = "";
		$data['redoutward'] = "";
		$data['redoutweight'] = "";

		$data['white'] = "";
		$data['whiteweight'] = "";

		$data['main_content'] = 'waste_collection/view_waste_processing_details';
		$this->load->view('includes/template', $data);
	}

	function get_waste_processing_details()
	{

		$data['title'] = "Waste Processing Details";

		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');

		$this->load->model('waste_collection/waste_model');
		$data['waste_records_opening'] = $this->waste_model->get_waste_procees_records_opening();

		foreach ($data['waste_records_opening'] as $r) {
			if ($r->bcode == 'Y') {

				$data['yellowq'] = $r->countdiff;
				$data['yelloww'] = $r->weightdiff;
			} elseif ($r->bcode == 'R') {

				$data['redq'] = $r->countdiff;
				$data['redw'] = $r->weightdiff;
			} elseif ($r->bcode == 'W') {

				$data['whitew'] = $r->weightdiff;
			}
		}

		$this->load->model('waste_collection/waste_model');
		$data['waste_records'] = $this->waste_model->get_waste_procees_records();


		foreach ($data['waste_records'] as $r1) {


			if ($r1->bcode == 'Y') {

				$data['yellowR'] = $r1->collected_qty;
				$data['yellowwt'] = $r1->collected_wt;
				$data['yellowoutward'] = $r1->out_qty;
				$data['yellowoutweight'] = $r1->out_wt;
			} elseif ($r1->bcode == 'R') {

				$data['redR'] = $r1->collected_qty;
				$data['redwt'] = $r1->collected_wt;
				$data['redoutward'] = $r1->out_qty;
				$data['redoutweight'] = $r1->out_wt;
			} elseif ($r1->bcode == 'W') {

				$data['white'] = $r1->collected_wt;
				$data['whiteweight'] = $r1->out_wt;
			}
		}

		$data['main_content'] = 'waste_collection/view_waste_processing_details';
		$this->load->view('includes/template', $data);
	}

	/* --------------- -------------------------- -------------------------- -----------------------------*/

	function show_daily_waste_collection_old()
	{
		$data['id'] = $this->input->get('id');
		if ($data['id'] != '')
			$data['id'] = $this->input->get('id');
		else
			$data['id'] = '';


		//$yesterday = date("d-m-Y", mktime(0, 0, 0, date("m") , date("d")-1,date("Y")));
		$data['from'] = date('d-m-Y');
		$data['f_date'] = $this->input->post('from');

		$data['machine_no'] = "";
		$data['barcode'] = "";
		$data['occu_name'] = "";
		$data['bag_wt'] = "";
		$data['vehicle_id'] = "";

		$date = $_REQUEST['f_date'];

		$this->load->model('waste_collection/Waste_model');
		//$data['waste_records'] =$this->Waste_model->get_daily_waste($date);
		$data['color_records'] = $this->Waste_model->get_color();


		$this->load->model('vehicle/Vehicle_model');
		$data['vehicle_records'] = $this->Vehicle_model->get_not_expired_vehicle_list();

		$data['main_content'] = 'waste_collection/view_daily_waste_collection_old';
		$this->load->view('includes/template', $data);
	}

	/*
		function add_barcode_old() {

		 	echo $machine_no=$this->input->post('machine_no');
			$page=$this->input->post('page');
	        $data['from']=$this->input->post('from');
			$f=$data['from'];

            $this->load->model('waste_collection/Waste_model');
            $status=$this->Waste_model->add_barcode_details1_old();
            /*
		 	$this->load->model('waste_collection/Waste_model');
			$this->Waste_model->add_barcode_details_old();

			//redirect('waste_collection/show_daily_waste_collection_old');
		}
        */

	function test()
	{
		$machine_no = $this->input->post('machine_no');
		$page = $this->input->post('page');
		$data['from'] = $this->input->post('from');
		$f = $data['from'];
		//$id=$this->input->post('customer_id');

		$this->load->model('waste_collection/Waste_model');
		$v_id = $this->input->post('vehicle_id');;
		$status = $this->Waste_model->add_barcode_test();
		//echo $status;

		//redirect("waste_collection/show_daily_waste_collection_old?id='$v_id'");
		redirect("waste_collection/show_daily_waste_collection_old?id=$v_id");
	}



	function view_new_barcode()
	{
		$id = $this->session->userdata('vehicle');
		//$mid = $this->session->userdata('machine_id');

		//$data['vehicle_id'] = $id;
		//$data['machine_id'] = $this->input->post('machine_id');

		$this->load->model('waste_collection/Waste_model');
		$data['vehicle_rec'] = $this->Waste_model->temp_veh_rec();


		$this->load->model('vehicle/Vehicle_model');
		$data['vehicle_records'] = $this->Vehicle_model->get_not_expired_vehicle_list();

		$data['main_content'] = 'waste_collection/generate_new_barcode';
		$this->load->view('includes/template', $data);
	}


	function view_driver_login()
	{
		$data['main_content'] = 'waste_collection/driver_login';
		$this->load->view('includes/template', $data);
	}

	function check_driver_login()
	{
		$this->load->model('waste_collection/Waste_model');
		$flag = $this->Waste_model->check_driver_login();
		if ($flag == 1) {
			$this->session->set_flashdata('success', 'Success');
			redirect('waste_collection/view_driver_vehicle');
		} else {
			$this->session->set_flashdata('warning', 'Error');
			redirect('waste_collection/view_driver_login');
		}
	}

	function view_driver_vehicle()
	{
		$this->load->model('waste_collection/Waste_model');
		$this->Waste_model->delete_temp_vehicle();

		$this->load->model('vehicle/Vehicle_model');
		$data['vehicle_records'] = $this->Vehicle_model->get_not_expired_vehicle_list();

		$data['main_content'] = 'waste_collection/driver_vehicle';
		$this->load->view('includes/template', $data);
	}

	function add_temp_vehicle()
	{
		$this->load->model('waste_collection/Waste_model');
		$insert_id = $this->Waste_model->add_temp_vehicle();
		if ($insert_id != '') {
			$this->session->set_flashdata('success', 'Success');
			redirect('waste_collection/view_new_barcode');
		} else {
			$this->session->set_flashdata('warning', 'Error');
			redirect('waste_collection/view_driver_vehicle');
		}
	}


	function add_gen_barcode()
	{
		$this->load->model('waste_collection/Waste_model');
		$insert_id = $this->Waste_model->add_gen_barcode();
		if ($insert_id != '') {
			$this->session->set_flashdata('success', 'Success');
			redirect('waste_collection/view_new_barcode');
		} else {
			$this->session->set_flashdata('warning', 'Error');
			redirect('waste_collection/view_new_barcode');
		}
	}

	function accept_invalid_barcode()
	{
		$data['barcode'] = $this->uri->segment('3');
		$data['covid_flag'] = $this->uri->segment('4');

		$data['machine_no'] = "";
		$data['bag_wt'] = "";
		$data['vehicle_id'] = "";
		$data['f_date'] = date('d-m-Y');
		$data['occupier_id'] = '';
		$data['bag_id'] = '';
		//$this->load->model('bags/Bag_purchase_model');
		//$data['occu_records']=$this->Bag_purchase_model->get_occupier_details();
		//$data['bag_records']=$this->Bag_purchase_model->get_manual_bag_details();

		$this->load->model('waste_collection/Waste_model');
		$data['scanning_records'] = $this->Waste_model->get_scanned_records();
		$data['occu_records'] = $this->Waste_model->get_occupier_details();
		$data['bag_records'] = $this->Waste_model->get_manual_bag_details();
		if (strlen($data['barcode']) == 15) {
			$data['occu_details'] = $this->Waste_model->get_daily_waste_records($data['barcode']);
			foreach ($data['occu_details'] as $r) {
				$data['occupier_id'] = $r->occupier_id;
			}
			$color = substr($data['barcode'], 8, 1);
			if ($color != '') {
				$this->load->model('barcode/Barcodedtls_model');
				$data['bag_id'] = $this->Barcodedtls_model->find_bag_id_from_color($color);
			}
		}
		if (strlen($data['barcode']) == 12) {
			$data['occu_details'] = $this->Waste_model->get_daily_waste_records_for_12_digit($data['barcode']);
			foreach ($data['occu_details'] as $r) {
				$data['occupier_id'] = $r->occupier_id;
			}
			$bag_id = substr($data['barcode'], 4, 2);
			$color_id = $this->Waste_model->get_color_id($bag_id);
			$size_no = $this->Waste_model->get_size_no($bag_id);
			$color = $this->Waste_model->get_color($color_id);
			if ($color != '') {
				$this->load->model('barcode/Barcodedtls_model');
				$data['bag_id'] = $this->Barcodedtls_model->find_bag_id_from_color($color);
			}
		}

		$this->load->model('vehicle/Vehicle_model');
		$data['vehicle_records'] = $this->Vehicle_model->get_not_expired_vehicle_list();

		$data['main_content'] = 'waste_collection/Re_generate_barcode.php';
		$this->load->view('includes/template', $data);
	}
	function regenerate_barcode()
	{
		$old_barcode = $this->input->post('barcode');
		$covid_flag = $this->input->post('covid_flag');
		$bag_id = $this->input->post('bag_color');
		$vehicle_id = $this->input->post('vehicle_id');
		$date = $this->input->post('from');
		$quantity = 1;
		$this->load->model('barcode/Barcodedtls_model');
		$color = $this->Barcodedtls_model->find_bag_color($bag_id);
		$size_no = $this->Barcodedtls_model->find_bag_size($bag_id);
		$occupier_id = $this->input->post('occupier_id');
		$endcode = '';
		$barcode_master_id = '';
		if ($color != '' && $occupier_id != '' && $size_no != '') {
			$this->load->model('bags/Bag_sale_header_model');
			$start_barcode = $this->Bag_sale_header_model->start_barcode($bag_id, $endcode, $quantity, $color, $size_no, $occupier_id, $barcode_master_id);

			$newbarcode = explode("-", $start_barcode);
			$start_barcode = $newbarcode[0];
			$this->load->model('waste_collection/Waste_model');
			$this->Waste_model->add_regenerate_barcode_details($start_barcode, $old_barcode);
		}
		if ($covid_flag == 9)
			redirect("waste_collection/show_daily_waste_collection_corona?id=$vehicle_id&f_date=$date");

		else
			redirect("waste_collection/show_daily_waste_collection?id=$vehicle_id&f_date=$date");
	}
	function accept_invalid_barcode_list()
	{
		$data['f_date'] = date('m-Y');
		$data['main_content'] = 'waste_collection/invalid_barcode.php';
		$this->load->view('includes/template', $data);
	}
	function manualy_regenerate_barcode()
	{
		$date = $this->input->post('from');
		$quantity = 1;

		$this->load->model('waste_collection/Waste_model');
		$data['rec'] = $this->Waste_model->get_invalid_barcode_list();

		foreach ($data['rec'] as $r) {
			$old_barcode = '';
			//$bag_id =$r->bagid;
			$vehicle_id = $r->vid;
			$occupier_id = $r->occupier_id;
			$weight = $r->weight;
			$collection_date = $r->date;
			$collection_time = $r->time;
			$color_code = $r->color_code;

			$this->load->model('barcode/Barcodedtls_model');
			$size_no =  '0';
			$bag_color_id = $this->Barcodedtls_model->get_bag_color_id($color_code);
			$bag_id = $this->Barcodedtls_model->find_bag_id_from_size_color($bag_color_id, $size_no);
			$color =  $this->Barcodedtls_model->find_bag_color($bag_id);
			$endcode = '';
			$barcode_master_id = '';
			if ($color != '' && $occupier_id != '' && $size_no != '') {
				$this->load->model('bags/Bag_sale_header_model');
				$start_barcode = $this->Bag_sale_header_model->start_barcode($bag_id, $endcode, $quantity, $color, $size_no, $occupier_id, $barcode_master_id);

				$newbarcode = explode("-", $start_barcode);
				echo $start_barcode = $newbarcode[0];
				echo "<br>";
				$this->load->model('waste_collection/Waste_model');
				$this->Waste_model->add_new_generate_barcode_details($start_barcode, $occupier_id, $weight, $collection_date, $collection_time, $vehicle_id);
			}
		}
		//redirect("waste_collection/show_daily_waste_collection?id=$vehicle_id&f_date=$date");
	}

	function view_occupier_wise_monthly_waste_collection()
	{

		$data['title'] = "Waste Annual Report";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		//$data['from']=date('d-m-Y',strtotime($data['temp']->from_date));

		$data['covid'] = "All";

		$data['from'] = date('d-m-Y', strtotime('today - 30 days'));
		$data['to'] = date('d-m-Y');
		$data['from_date'] = date('d-m-Y');
		$data['to_date'] = date('d-m-Y');

		$data['occupier_display_name'] = "";
		$data['occupier_id'] = "";

		$data['occu_ward'] = "";
		$data['mpcb_zone'] = "";
		$data['zone'] = "";
		$data['city'] = "";
		$data['occu_location_id'] = "";
		$data['division_id'] = "";
		$data['category'] = "";
		$data['undertaking'] = "";
		$data['category_group'] = "";
		$data['discontinue_status'] = "";
		$data['btype'] = "";
		$data['occu_route_id'] = "";
		$data['rating_id'] = "";
		$this->load->model('occupier/occupier_model');
		$data['occu_ratings'] = $this->occupier_model->get_occu_ratings();

		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);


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

		$this->load->model('waste_collection/waste_model');
		$data['waste_records'] = array();

		$data['main_content'] = 'waste_collection/view_occupier_wise_monthly_waste_collection';
		$this->load->view('includes/template', $data);
	}

	function get_occupier_wise_monthly_waste_collection()
	{
		$data['title'] = "Waste Annual Report";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		//$data['from']=date('d-m-Y',strtotime($data['temp']->from_date));

		$data['covid'] = $this->input->post('covid');

		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));;
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));
		$data['from_date'] = date('d-m-Y', strtotime($this->input->post('from')));;
		$data['to_date'] = date('d-m-Y', strtotime($this->input->post('to')));


		$data['occupier_id'] = $this->input->post('occupier_id');

		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		$data['rating_id'] = $this->input->post('rating_id');
		$this->load->model('occupier/occupier_model');
		$data['occu_ratings'] = $this->occupier_model->get_occu_ratings();
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);


		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');
		$data['discontinue_status'] = $this->input->post('discontinue_status');

		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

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


		$this->load->model('waste_collection/Waste_model');
		// $data['waste_records']=$this->Waste_model->get_occupier_wise_monthly_waste_collection_details($data['occupier_id'],$data['from'],$data['to']);
		$data['waste_records'] = $this->Waste_model->get_occupier_wise_monthly_waste_collection_details($data['from'], $data['to']);

		//print_r($data['waste_records']);
		$data['main_content'] = 'waste_collection/view_occupier_wise_monthly_waste_collection';
		$this->load->view('includes/template', $data);
	}


	function print_occupier_wise_monthly_waste_collection()
	{
		$data['title'] = "Waste Annual Report";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		//$data['from']=date('d-m-Y',strtotime($data['temp']->from_date));

		$data['from'] = date('M-Y', strtotime($this->input->post('from')));;
		$data['to'] = date('M-Y', strtotime($this->input->post('to')));
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['covid'] = $this->input->post('covid');
		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');
		$data['discontinue_status'] = $this->input->post('discontinue_status');
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		$data['rating_id'] = $this->input->post('rating_id');
		$this->load->model('occupier/occupier_model');
		$data['occu_ratings'] = $this->occupier_model->get_occu_ratings();

		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);

		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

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
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('waste_collection/waste_model');
		$data['waste_records'] = $this->waste_model->get_occupier_wise_monthly_waste_collection_details($data['from'], $data['to']);

		$this->load->view('waste_collection/print_occupier_wise_monthly_waste_collection', $data);
	}

	function annual_print_occupier_wise_monthly_waste_collection()
	{


		$data['title'] = "Waste Annual Report";

		$data['from'] = date('M-Y', strtotime($this->input->post('from')));;
		$data['to'] = date('M-Y', strtotime($this->input->post('to')));
		$data['from_date'] = date('Y-m-01', strtotime($this->input->post('from')));;
		$data['to_date'] = date('Y-m-t', strtotime($this->input->post('to')));
		$data['print_type'] = $this->input->post('print_type');
		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');
		$data['discontinue_status'] = $this->input->post('discontinue_status');
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);
		$data['rating_id'] = $this->input->post('rating_id');
		$this->load->model('occupier/occupier_model');
		$data['occu_ratings'] = $this->occupier_model->get_occu_ratings();

		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();
		if ($data['print_type'] == 2) {
			$this->load->model('waste_collection/waste_model');
			$data['waste_records'] = $this->waste_model->get_annual_print($data['from'], $data['to']);
			$this->load->view('waste_collection/annual_print_occupier_wise_monthly_waste_collection', $data);
		}
	}

	function export_occupier_wise_monthly_waste_collection()
	{
		$data['title'] = "Waste Annual Report";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		//$data['from']=date('d-m-Y',strtotime($data['temp']->from_date));

		$data['covid'] = $this->input->post('covid');

		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));;
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));
		$data['from_date'] = date('d-m-Y', strtotime($this->input->post('from')));;
		$data['to_date'] = date('d-m-Y', strtotime($this->input->post('to')));


		$data['occupier_id'] = $this->input->post('occupier_id');

		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		$data['rating_id'] = $this->input->post('rating_id');
		$this->load->model('occupier/occupier_model');
		$data['occu_ratings'] = $this->occupier_model->get_occu_ratings();
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);


		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');
		$data['discontinue_status'] = $this->input->post('discontinue_status');

		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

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


		$this->load->model('waste_collection/Waste_model');
		// $data['waste_records']=$this->Waste_model->get_occupier_wise_monthly_waste_collection_details($data['occupier_id'],$data['from'],$data['to']);
		$data['waste_records'] = $this->Waste_model->get_occupier_wise_monthly_waste_collection_details($data['from'], $data['to']);


		$this->load->view('waste_collection/export_occupier_wise_monthly_waste_collection', $data);
	}
	function unreadable_barcode_processing()
	{
		$today = date('Y-m-d');
		if ($today == '2023-06-30') {
			echo "Page Not available more. Please contact to Green earth network.";
		} else {
			$data['occupier_id'] = '';
			$this->load->model('bags/Bag_purchase_model');
			$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
			$this->load->model('vehicle/Vehicle_model');
			$data['vehicle_records'] = $this->Vehicle_model->get_not_expired_vehicle_list();
			$this->load->model('waste_collection/Waste_model');
			$data['scanning_records'] = $this->Waste_model->get_scanned_records();
			$data['records'] = array();

			$data['main_content'] = 'waste_collection/unreadable_barcode_processing';
			$this->load->view('includes/template', $data);
		}
	}
	function get_unreadable_barcode()
	{
		$data['occupier_id'] = $this->input->post('occupier_id');
		if ($data['occupier_id'] == '')
			$data['occupier_id'] = $this->uri->segment('3');
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$this->load->model('vehicle/Vehicle_model');
		$data['vehicle_records'] = $this->Vehicle_model->get_not_expired_vehicle_list();
		$this->load->model('waste_collection/Waste_model');
		$data['scanning_records'] = $this->Waste_model->get_scanned_records();
		$data['records'] = $this->Waste_model->get_unreadable_barcodes($data['occupier_id']);

		$data['main_content'] = 'waste_collection/unreadable_barcode_processing';
		$this->load->view('includes/template', $data);
	}
	function add_unreadable_barcode()
	{
		$barcode = $this->input->post('barcode');
		$data['occupier_id'] = $this->input->post('occupier_id');
		$occu_id = $data['occupier_id'];
		$length = strlen($barcode);
		if ($length == 15) {
			$this->load->model('waste_collection/Waste_model');
			$insert_id = $this->Waste_model->add_unreadable_barcodes();

			if ($insert_id) {
				$this->session->set_flashdata('success', 'Barcode added');
				redirect("waste_collection/get_unreadable_barcode/$occu_id");
			}
		} else {
			$this->session->set_flashdata('error', 'Invalid Barcode');
			redirect("waste_collection/get_unreadable_barcode/$occu_id");
		}
	}

	/////////// waste inward in plant Report /////

	function view_plant_inward_details()
	{
		$data['title'] = "Waste Inward Into Plant";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$data['from'] = date('d-m-Y', strtotime($data['temp']->from_date));
		$data['to'] = date('d-m-Y');
		$data['vehi_id'] = $this->input->post('vehicle_id');
		$data['occupier_id'] = "";
		$data['machine'] = "";
		$data['covid'] = "All";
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
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records'] = $this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);
		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records'] = $this->vehicle_model->get_records();
		$data['main_content'] = 'waste_collection/view_plant_inward_collection_details';
		$this->load->view('includes/template', $data);
	}

	function get_plant_inward_details()
	{
		$data['title'] = "Occupier Wise Collection Details";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['month_id'] = $this->input->post('month_id');
		$data['vehi_id'] = $this->input->post('vehicle_id');


		$data['machine'] = $this->input->post('machine_no');

		$data['occupier_id'] = $this->input->post('occupier_id');

		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		$data['vehicle_frequency'] = $this->input->post('vehicle_frequency');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['from'] = $this->input->post('from');
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));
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
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);
		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records'] = $this->vehicle_model->get_records();
		$this->load->model('waste_collection/waste_model');
		$data['waste_records'] = $this->waste_model->get_plant_inward_data();
		$data['main_content'] = 'waste_collection/view_plant_inward_collection_details';
		$this->load->view('includes/template', $data);
	}

	function print_plant_inward_details()
	{
		$data['title'] = "Occupier Wise Collection Details";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['month_id'] = $this->input->post('month_id');
		$data['vehi_id'] = $this->input->post('vehicle_id');
		$data['category'] = $this->input->post('category');

		$data['division_id'] = $this->input->post('division_id');

		$data['machine'] = $this->input->post('machine_no');

		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occupier_id'] = $this->input->post('occupier_id');

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$data['from'] = $this->input->post('from');
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));

		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records'] = $this->vehicle_model->get_records();
		$this->load->model('waste_collection/waste_model');
		$data['waste_records'] = $this->waste_model->get_plant_inward_data();
		$this->load->view('waste_collection/print_plant_inward_collection_details', $data);
	}

	function export_plant_inward_details()
	{
		$data['title'] = "Occupier Wise Collection Details";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['month_id'] = $this->input->post('month_id');
		$data['vehi_id'] = $this->input->post('vehicle_id');
		$data['category'] = $this->input->post('category');

		$data['division_id'] = $this->input->post('division_id');

		$data['machine'] = $this->input->post('machine_no');

		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occupier_id'] = $this->input->post('occupier_id');

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$data['from'] = $this->input->post('from');
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));

		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records'] = $this->vehicle_model->get_records();
		$this->load->model('waste_collection/waste_model');
		$data['waste_records'] = $this->waste_model->get_plant_inward_data();
		$this->load->view('waste_collection/export_plant_inward_collection_details', $data);
	}

	/////////// No Call Report /////

	function view_no_call_report()
	{
		$data['title'] = "No Call Details";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['from'] = date('d-m-Y');
		$data['to'] = date('d-m-Y');
		$data['occupier_id'] = "";
		$data['occu_ward'] = "";
		$data['mpcb_zone'] = "";
		$data['zone'] = "";
		$data['city'] = "";
		$data['occu_location_id'] = "";
		$data['division_id'] = "";
		$data['category_group'] = "";
		$data['category'] = "";
		$data['undertaking'] = "";
		$data['status'] = "1";
		$data['waste_status'] = " ";
		$data['occu_route_id'] = "";

		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();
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

		$this->load->model('waste_collection/waste_model');
		$data['no_call_records'] = array();

		$data['main_content'] = 'waste_collection/view_no_call_details';
		$this->load->view('includes/template', $data);
	}

	function get_view_no_call_details()
	{
		$data['title'] = "No Call Details";
		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['status'] = $this->input->post('status');
		$data['waste_status'] = $this->input->post('waste_status');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		$data['category_group'] = $this->input->post('category_group');

		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();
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

		$this->load->model('waste_collection/waste_model');
		$data['no_call_records'] = $this->waste_model->get_no_call_data();

		$data['main_content'] = 'waste_collection/view_no_call_details';
		$this->load->view('includes/template', $data);
	}

	function print_no_call_details()
	{
		$data['title'] = "No Call Details";
		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['status'] = $this->input->post('status1');
		$data['waste_status'] = $this->input->post('waste_status1');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		$data['category_group'] = $this->input->post('category_group');

		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();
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


		$this->load->model('waste_collection/waste_model');
		$data['no_call_records'] = $this->waste_model->get_no_call_data_records();
		$this->load->view('waste_collection/print_no_call_details', $data);
	}

	function export_no_call_details()
	{
		$data['title'] = "No Call Details";
		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['status'] = $this->input->post('status1');
		$data['waste_status'] = $this->input->post('waste_status1');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		$data['category_group'] = $this->input->post('category_group');

		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);
		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();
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

		$this->load->model('waste_collection/waste_model');
		$data['no_call_records'] = $this->waste_model->get_no_call_data_records();
		$this->load->view('waste_collection/export_no_call_details', $data);
	}

/////////// Weekly No Calls Report  /////	Not used 

	function view_weekly_no_calls_report()
	{
		$data['title'] = "Weekly No Call Details";
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		$x = $data['temp']->from_date;
		$data['from'] = date('Y-m-d');
		$data['to'] = date('Y-m-d');
			$data['collection_status'] = "";

		$data['weight'] = "";
		$data['show'] = "";
		$data['direct'] = "";
		$data['occu_schema_id'] = "";
		$data['occu_ward'] = "";
		$data['mpcb_zone'] = "";
		$data['zone'] = "";
		$data['city'] = "";
		$data['occu_location_id'] = "";
		$data['division_id'] = "";
		$data['category'] = "";
		$data['vehicle_frequency'] = "";
		$data['undertaking'] = "";
		$data['status'] = "";

		$data['occu_route_id'] = "";
		$data['covid'] = "";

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
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);
		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();

		$data['main_content'] = 'waste_collection/view_weekly_no_calls_details';
		$this->load->view('includes/template', $data);
	}

	function get_view_weekly_no_calls_details()
	{
		$data['title'] = "Weekly No Call Details";
		if( $this->input->post('from'))
		{
			$data['from'] = $this->input->post('from');
			$data['to'] = $this->input->post('to');
		}
		else {
			$data['from'] = date('Y-m-d', strtotime('monday this week'));
			$data['to'] = date('Y-m-d', strtotime('sunday this week'));
		}
		
		$data['occu_schema_id'] = $this->input->post('occu_schema_id');
		$data['direct'] = $this->input->post('direct');
		$data['show'] = "";

		$data['status'] = $this->input->post('status');

		$data['weight'] = $this->input->post('weight');
		$data['covid'] = $this->input->post('covid');
		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		$data['vehicle_frequency'] = $this->input->post('vehicle_frequency');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['collection_status'] = $this->input->post('collection_status');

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
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);

		$this->load->model('category/schema_view_model');
		$data['schema_records'] = $this->schema_view_model->get_records_sort_by_order();

		$this->load->model('waste_collection/Waste_model');
		$data['waste_records_no_call'] = $this->Waste_model->get_weekly_no_call_report();
	
		$data['main_content'] = 'waste_collection/view_weekly_no_calls_details';
		$this->load->view('includes/template', $data);
	}

	function print_view_weekly_no_calls_details()
	{
		$data['title'] = "Print Weekly No Call Details";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['month_id'] = $this->input->post('month_id');
		$data['vehi_id'] = $this->input->post('vehicle_id');
		$data['category'] = $this->input->post('category');

		$data['division_id'] = $this->input->post('division_id');

		$data['machine'] = $this->input->post('machine_no');

		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occupier_id'] = $this->input->post('occupier_id');

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records'] = $this->vehicle_model->get_records();
		$this->load->model('waste_collection/waste_model');
		$data['waste_records'] = $this->waste_model->get_plant_inward_data();
		$this->load->view('waste_collection/print_view_weekly_no_calls_details', $data);
	}

	function export_view_weekly_no_calls_details()
	{
		$data['title'] = "Weekly No Call Details";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['month_id'] = $this->input->post('month_id');
		$data['vehi_id'] = $this->input->post('vehicle_id');
		$data['category'] = $this->input->post('category');

		$data['division_id'] = $this->input->post('division_id');

		$data['machine'] = $this->input->post('machine_no');

		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occupier_id'] = $this->input->post('occupier_id');

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] = $this->pmc_location_model->get_zone_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] = $this->pmc_area_model->get_records_sort_by_order();

		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));

		$this->load->model('category/category_model');
		$data['category_records'] = $this->category_model->get_records_sort_by_order();
		$this->load->model('division/pmc_division_model');
		$data['division_records'] = $this->pmc_division_model->get_records();
		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records'] = $this->vehicle_model->get_records();
		$this->load->model('waste_collection/waste_model');
		$data['waste_records'] = $this->waste_model->get_plant_inward_data();
		$this->load->view('waste_collection/export_view_weekly_no_calls_details', $data);
	}

	/////////// scan rescan Report /////

	function view_scan_rescan_report()
	{
		$data['title'] = "Scan Rescan Details";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['from'] = date('d-m-Y');
		$data['to'] = date('d-m-Y');
		$data['occupier_id'] = "";

		$data['main_content'] = 'waste_collection/view_scan_rescan_details';
		$this->load->view('includes/template', $data);
	}

	function get_view_scan_rescan_details()
	{
		$data['title'] = "Scan Rescan Details";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));

		$this->load->model('waste_collection/waste_model');
		$data['scan_rescan_records'] = $this->waste_model->get_scan_rescan_data_records();

		$data['main_content'] = 'waste_collection/view_scan_rescan_details';
		$this->load->view('includes/template', $data);
	}

	function print_scan_rescan_details()
	{
		$data['title'] = "Scan Rescan Details";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));

		$data['occupier_id'] = $this->input->post('occupier_id');



		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();

		$this->load->model('waste_collection/waste_model');
		$data['scan_rescan_records'] = $this->waste_model->get_scan_rescan_data_records();
		$this->load->view('waste_collection/print_scan_rescan_details', $data);
	}

	function export_scan_rescan_details()
	{
		$data['title'] = "Scan Rescan Details";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$data['occupier_id'] = $this->input->post('occupier_id');

		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));
		$this->load->model('report_model/report_model');
		$data['print_company_name'] = $this->report_model->get_company_details_print();


		$this->load->model('waste_collection/waste_model');
		$data['scan_rescan_records'] = $this->waste_model->get_scan_rescan_data_records();
		$this->load->view('waste_collection/export_scan_rescan_details', $data);
	}


	////////////////////////////////////////////  HCF No Call List    ///////////////////////////////////////////
	function view_hcf_no_cal_list()
	{

		$data['title'] = "Radial Distance No Calls";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$data['from'] = date('d-m-Y');
		$data['to'] = date('d-m-Y');
		$data['occupier_display_name'] = "";
		$data['occupier_id'] = "";
		$data['machine_id'] = '';
		$data['status'] = "";

		$data['occu_ward'] = "";
		$data['mpcb_zone'] = "";
		$data['zone'] = "";
		$data['city'] = "";
		$data['occu_location_id'] = "";
		$data['division_id'] = "";
		$data['category'] = "";
		$data['undertaking'] = "";
		$data['category_group'] = "";
		$data['discontinue_status'] = "";
		$data['btype'] = "";
		$data['occu_route_id'] = "";
		$data['rating_id'] = "";
		$data['radial_distance'] = "";

		$this->load->model('occupier/occupier_model');
		$data['occu_ratings'] = $this->occupier_model->get_occu_ratings();

		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);

		$this->load->model('report_model/report_model');
		$data['machine_records'] = $this->report_model->get_machine_id();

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

		$this->load->model('waste_collection/waste_model');
		$data['records'] = array();
		$data['main_content'] = 'waste_collection/view_hcf_no_cal_list';
		$this->load->view('includes/template', $data);
	}

	function get_hcf_no_cal_list()
	{


		$data['title'] = "Radial Distance No Calls";
		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));

		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();

		$data['machine_id'] = $this->input->post('machine_id');
		$data['radial_distance'] = $this->input->post('radial_distance');

		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['status'] = $this->input->post('status');

		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		$data['rating_id'] = $this->input->post('rating_id');
		$this->load->model('occupier/occupier_model');
		$data['occu_ratings'] = $this->occupier_model->get_occu_ratings();
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);

		$this->load->model('report_model/report_model');
		$data['machine_records'] = $this->report_model->get_machine_id();

		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');
		$data['discontinue_status'] = $this->input->post('discontinue_status');

		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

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


		$this->load->model('waste_collection/Waste_model');
		$data['records'] = $this->Waste_model->get_hcf_no_call_list();

		//print_r($data['waste_records']);
		$data['main_content'] = 'waste_collection/view_hcf_no_cal_list';
		$this->load->view('includes/template', $data);
	}


	function print_hcf_no_cal_list()
	{
		$data['title'] = "Radial Distance No Calls";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		//$data['from']=date('d-m-Y',strtotime($data['temp']->from_date));

		$data['machine_id'] = $this->input->post('machine_id');
		$data['radial_distance'] = $this->input->post('radial_distance');

		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));;
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));

		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['status'] = $this->input->post('status');

		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		$data['rating_id'] = $this->input->post('rating_id');
		$this->load->model('occupier/occupier_model');
		$data['occu_ratings'] = $this->occupier_model->get_occu_ratings();
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);

		$this->load->model('report_model/report_model');
		$data['machine_records'] = $this->report_model->get_machine_id();

		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');
		$data['discontinue_status'] = $this->input->post('discontinue_status');

		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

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


		$this->load->model('waste_collection/Waste_model');
		$data['records'] = $this->Waste_model->get_hcf_no_call_list();

		$this->load->view('waste_collection/print_hcf_no_cal_list', $data);
	}

	function export_hcf_no_cal_list()
	{
		$data['title'] = "Radial Distance No Calls";
		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records'] = $this->Bag_purchase_model->get_occupier_details();
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_year_descr();
		//$data['from']=date('d-m-Y',strtotime($data['temp']->from_date));

		$data['machine_id'] = $this->input->post('machine_id');
		$data['radial_distance'] = $this->input->post('radial_distance');

		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));;
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));

		$data['occupier_id'] = $this->input->post('occupier_id');
		$data['status'] = $this->input->post('status');

		$data['occu_ward'] = $this->input->post('occu_ward');
		$data['mpcb_zone'] = $this->input->post('mpcb_zone');
		$data['zone'] = $this->input->post('zone');
		$data['city'] = $this->input->post('city');
		$data['occu_location_id'] = $this->input->post('occu_location_id');
		$data['division_id'] = $this->input->post('division');
		$data['category'] = $this->input->post('category');
		$data['undertaking'] = $this->input->post('undertaking');
		$data['occu_route_id'] = $this->input->post('occu_route_id');
		$data['rating_id'] = $this->input->post('rating_id');
		$this->load->model('occupier/occupier_model');
		$data['occu_ratings'] = $this->occupier_model->get_occu_ratings();
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] = $this->routes_model->get_records();
		$this->load->model('pmc_model/routes_model');
		$data['route_name_records'] = $this->routes_model->get_route_records($data['occupier_id']);

		$this->load->model('report_model/report_model');
		$data['machine_records'] = $this->report_model->get_machine_id();

		$data['category_group'] = $this->input->post('category_group');
		$data['btype'] = $this->input->post('billing_type');
		$data['discontinue_status'] = $this->input->post('discontinue_status');

		$this->load->model('category/category_model');
		$data['category_groups'] = $this->category_model->get_records_category_master();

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


		$this->load->model('waste_collection/Waste_model');
		$data['records'] = $this->Waste_model->get_hcf_no_call_list();

		$this->load->view('waste_collection/export_hcf_no_cal_list', $data);
	}
}
