<?php date_default_timezone_set('Asia/Kolkata');
/**
* route details
*/

class Route extends CI_Controller {

	function __construct(){
		parent::__construct();
		$this->is_logged_in();
	}
	function is_logged_in(){
		$is_logged_in = $this->session->userdata('is_logged_in');
		if(!isset($is_logged_in) || $is_logged_in != true)  {
			echo 'You don\'t have permission to access this page. <a href="../login">Login</a>';
			// redirect('login/');
			die();
		}
	}

	/////////////////////////////////////Route Details Start//////////////////////////////////

	function add_route_master() { // In use
		$data['title'] = "Route Master";
		$this->load->model('route/Routes_model');
		$data['pmc_route_records']=$this->Routes_model->get_route_master();
		$data['route_master_id']="";
		$data['main_content'] = 'route/add_route_master';
		$this->load->view('includes/template', $data);
	}

	function view_route_master_list() { // In use
		$this->load->model('route/Routes_model');
		$data['pmc_route_records']=$this->Routes_model->get_route_master();

		$data['main_content'] = 'route/route_master_list';
		$this->load->view('includes/template', $data);
	}

	function add_route_master_data() { // In use
		$data['title'] = "Route Master";
		$this->load->model('route/Routes_model');
		$flag=$this->Routes_model->add_route_master_record();
		if($flag == 0)
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('Route/view_route_master_list');
		}
		else
		{
			$this->session->set_flashdata('error','Route Name Already Exist');
			redirect('Route/add_route_master');
		}
	}

	function add_route(){
		$data['title'] = "Route Details";
		$this->load->model('route/Routes_model');
		$data['routes_records'] =$this->Routes_model->get_records();
		$this->load->model('occupier/Occupier_model');
		$data['occupier_records']=$this->Occupier_model->get_name_records();
		$data['selected_master_id'] =1;
		$data['main_content']='route/add_route';
		$this->load->view('includes/template',$data);
	}

	function add_route_form(){ 		//Route Details
		$data['title'] = "Route Details";
		$route_master_id =$this->input->post('route_master_id');
		$this->load->model('route/Routes_model');
		$data['routes_records'] =$this->Routes_model->get_records();
		$this->load->model('occupier/Occupier_model');
		$data['occupier_records']=$this->Occupier_model->get_name_records();
		$data['selected_master_id'] =1;
		$data['route_id'] =$this->input->post('route');
		$data['route_master_id'] =$this->input->post('route_master_id');
		$data['travel_time'] =$this->input->post('travel_time');
		$data['departure'] =$this->input->post('departure');
		$this->load->model('occupier/Occupier_model');
		$data['occupier_record']=$this->Occupier_model->get_all_occupiers_details($route_master_id);

		$data['main_content']='route/add_route_details';
		$this->load->view('includes/template',$data);
	}

	function select_route_details() {
		$data['title'] = "Route Details";
		$route_master_id =$this->input->post('route_master_id');
		$data['route_master_id']=$route_master_id;
		$this->load->model('route/Routes_detail_model');
		if($q2 = $this->Routes_detail_model->get_records_by_master_id($route_master_id)) {
			$data['route_details_records'] = $q2;
		}
		$this->load->view('route/select_routes', $data);
	}

	function edit_route() {
		$data['title'] = "Route Details";
		$id=$this->input->post('route');
		$this->load->model('route/Routes_model');
		$data['routes_records'] =$this->Routes_model->get_records();
		$this->load->model('route/Routes_detail_model');
		$data['routes_details'] =$this->Routes_detail_model->get_records_by_id($id);
		$this->load->model('occupier/Occupier_model');
		$data['occupier_records']=$this->Occupier_model->get_name_records();
		$data['main_content']='route/edit_route';
		$this->load->view('includes/template',$data);
		//	$this->load->view('route/edit_route',$data);
	}

	function delete_route()	{ // ajax
		$id = $this->input->post('post_id');
		$route_master_id = $this->input->post('route_master_id');

		$this->load->model('route/Routes_model');
		$this->Routes_model->delete_record($id,$route_master_id);
		echo json_encode("success");
	}

	function add_pmc_route_details() {
		$data['title'] = "Route Details";
		$this->load->model('route/Routes_model');
		$data['route_records']=$this->Routes_model->get_records_sort_by_order();
		$data['route_id']="";

		$data['main_content']='route/add_route_details';
		$this->load->view('includes/template',$data);
	}

	function add_new_route() {
		$data['title'] = "Route Details";
		$this->load->model('route/Routes_model');
		$flag=$this->Routes_model->add_route_record();
		if($flag == 0){
			$this->add_pmc_route_details();
		}
		else {
			$data['main_content'] = 'error_insert_message';
			$this->load->view('includes/template', $data);
		}
	}

	function edit_route_details($route_master_id) {
		$data['title'] = "Route Details";
		$this->load->model('route/Routes_model');
		$data['route_details']=$this->Routes_model->get_route_records_by_id($route_master_id);
		$data['route_records']=$this->Routes_model->get_records_sort_by_order();
		$data['route_id']=$route_master_id;
		$data['main_content']='route/edit_route_details';
		$this->load->view('includes/template',$data);
	}

	function add_pmc_route_details_with_id($route_master_id) {
		$data['title'] = "Route Details";
		$this->load->model('route/Routes_model');
		$data['route_records']=$this->Routes_model->get_records_sort_by_order();
		$data['route_id']=$route_master_id;
		$data['main_content']='route/add_route_details';
		$this->load->view('includes/template',$data);
	}

	function add_route_data() { //Route Details
		$data['title'] = "Route Details";
		$this->load->model('route/Routes_model');
		$insert_id = $this->Routes_model->add_route_details_record();

		if($insert_id!='')
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('route/add_route');
		}

		header("HTTP/1.1 303 See Other");
		header("location:".base_url().'index.php/route/add_route');
	}

	function edit_route_data() {
		$id=$this->input->post('route');
		$this->load->model('route/Routes_model');
		$id = $this->Routes_model->update_record($id);
		if($id!='')
		{
			$this->session->set_flashdata('success','Record Successfully Updated');
			redirect('route/add_route');
		}
	}

	function show_daily_route_details() {
		$data['title'] = "Daily Route Details";
		$data['from']=date('d-m-Y');
		// $data['to']=date('d-m-Y');
		$data['from_date']=date('d-m-Y');
		$data['to_date']=date('d-m-Y');

		$data['selected_master_id'] =1;
		$data['driv_id'] =1;
		$data['vehi_id'] =1;

		$data['date_day_wise']='';
		if($this->input->post('date_wise')){

			$data['date_wise']=$this->input->post('date_wise');
		}
		else{
			$data['date_wise']=date('d-m-Y');
		}

		$this->load->model('route/Routes_model');
		$data['routes_records'] =$this->Routes_model->get_records();
		$data['record'] =$this->Routes_model->get_records_route();
		$data['today_route_update'] =$this->Routes_model->get_todays_update();
		$data['last_update_on'] =$this->Routes_model->last_update_date();

		$this->load->model('report_model/report_model');
		$data['machine_records'] = $this->report_model->get_machine_id();
	
		// $this->load->model('vehicle/Vehicle_model');
		// $data['vehical_records']=$this->Vehicle_model->get_not_expired_vehicle_list();
		// $data['driver_records']=$this->Vehicle_model->get_records_sort_by_order();
		$this->load->model('vehicle/Vehicle_model');
		$data['driver_records']=$this->Vehicle_model->get_records_sort_by_order();

		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records']=$this->vehicle_model->get_records();

		
		$data['main_content']='route/view_daily_route_details';
		$this->load->view('includes/template',$data);
	}


	function add_route_records_id()	{
		$data['title'] = "Daily Route Details";
		$data['from']=$this->input->post('from');
		$data['from_date']=$this->input->post('from_date');
		$data['to_date']=$this->input->post('to_date');

		$data['selected_master_id'] =$this->input->post('route_master_id');
		$data['driv_id'] =$this->input->post('driver_id');
		$data['vehi_id'] =$this->input->post('vehicle_id');
		$data['date_day_wise']=$this->input->post('date_day_wise');

		$this->load->model('route/Routes_model');
		$data['routes_records'] =$this->Routes_model->get_records();
		$data['records'] =$this->Routes_model->add_record_by_route_id();
		$data['record'] =$this->Routes_model->get_records_route();
		$data['today_route_update'] =$this->Routes_model->get_todays_update();
		$data['last_update_on'] =$this->Routes_model->last_update_date();

		$this->load->model('vehicle/Vehicle_model');
		$data['vehical_records']=$this->Vehicle_model->get_not_expired_vehicle_list();
		$data['driver_records']=$this->Vehicle_model->get_records_sort_by_order();

		$this->load->model('Login_model');
		$this->Login_model->alert_for_expiry();
		redirect('route/show_daily_route_details');
		//$data['main_content']='pmc/route/view_daily_route_details';
		//$this->load->view('includes/template',$data);
	}

	function edit_route_master() {
		$data['title'] = "Route Master(Edit)";
		$id=$this->input->post("route_id");
		$this->load->model('route/Routes_model');
		$data['pmc_route_records']=$this->Routes_model->get_route_master();
		$data['pmc_route_details']=$this->Routes_model->get_route_master_by_id($id);
		$data['route_master_id']=$id;
		$data['main_content'] = 'route/edit_route_master';
		$this->load->view('includes/template', $data);
	}

	function edit_route_master_data() {
		$data['title'] = "Route Master(Edit)";
		$this->load->model('route/Routes_model');
		$id = $this->Routes_model->update_route_master();
		if($id==1)
		{
			$this->session->set_flashdata('success','Record Successfully Updated');
			redirect('route/view_route_master_list');
		}
		else
		{
			$this->session->set_flashdata('error','Route name already exist');
			redirect('route/edit_route_master');
		}
	}

	function delete_route_master() {
		$id = $this->input->post('post_id');
		$this->load->model('route/Routes_model');
		$res=$this->Routes_model->delete_route_master($id);
		echo $res;
	}

	function view_route_records() {
		$this->load->model('route/Routes_model');
		$data['record'] ='';
		$data['from'] = date('01-01-Y');
		$data['to'] = date('d-m-Y');
		$data['driver_id']='';
		$data['vehi_id'] ='';
		$data['machine_no'] ='';

		$this->load->model('report_model/report_model');
		$data['machine_records'] = $this->report_model->get_machine_id();

		$this->load->model('vehicle/Vehicle_model');
		$data['driver_records']=$this->Vehicle_model->get_records_sort_by_order();

		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records']=$this->vehicle_model->get_records();

		$data['main_content']='route/view_route_details';
		$this->load->view('includes/template',$data);
	}

	function get_route_records() {
		$this->load->model('route/Routes_model');
		$data['from'] = date('d-m-Y', strtotime($this->input->post('from')));
		$data['to'] = date('d-m-Y', strtotime($this->input->post('to')));
		// $id1 = $this->input->post('r_id');
		$data['driver_id']=$this->input->post('driver_id');
		$data['vehi_id'] =$this->input->post('vehicle_id');
		$data['machine_no'] =$this->input->post('machine_no');

		$this->load->model('report_model/report_model');
		$data['machine_records'] = $this->report_model->get_machine_id();
	
		$this->load->model('vehicle/Vehicle_model');
		$data['driver_records']=$this->Vehicle_model->get_records_sort_by_order();

		$this->load->model('vehicle/vehicle_model');
		$data['vehical_records']=$this->vehicle_model->get_records();

		$data['record'] =$this->Routes_model->get_records_route_details($data['from'], $data['to'],$data['driver_id']);
		$data['main_content']='route/view_route_details';
		$this->load->view('includes/template',$data);
	}

	function edit_route_records() {
		$this->load->model('occupier/Occupier_model');
		$data['occupier_records']=$this->Occupier_model->get_occu_records();
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] =$this->routes_model->get_records();
		$this->load->model('category/category_model');
		$data['zone_records']=$this->category_model->get_zone_list();
		$this->load->model('pmc_model/pmc_location_model');
		$data['area_records'] =$this->pmc_location_model->get_records_sort_by_order();
		$data['main_content'] = 'route/edit_route_details';
		$this->load->view('includes/template', $data);
	}

	function update_route_data() {
		$this->load->model('route/Routes_model');
		$id = $this->Routes_model->update_route_data();
		if($id==1) {
			$this->session->set_flashdata('success','Record Successfully Updated');
			redirect('route/edit_route_records');
		}
	}
	function update_daily_route_data() {
		$r_id = $this->input->post('r_id');

		$this->load->model('route/Routes_model');
		$id = $this->Routes_model->update_daily_route_data($r_id);
			
		$this->session->set_flashdata('success','Record Successfully Updated');
			redirect('route/view_route_records');

	}
	function delete_daily_route_data()
	{
		$r_id = $this->input->post('r_id');
		$this->load->model('route/Routes_model');
		$res = $this->Routes_model->delete_daily_route_data($r_id);

			echo json_encode("success");
	
	
	}

	function mobile_app_registration()
	{
		$data['title'] = "Mobile App Registration";

		$data['main_content'] = 'route/add_mobile_app_registration';
		$this->load->view('includes/template', $data);
	}

	function add_app_registration_data()
	{
		$data['title'] = "Mobile App Registration";
		$this->load->model('route/Routes_model');
		$flag=$this->Routes_model->app_registration_data();
		
		if($flag == 0)
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('Route/mobile_app_registration_list');
		}
		else
		{
			$this->session->set_flashdata('error','Exceeding limit of active users i.e(15) OR Duplicate entry !');
			redirect('Route/mobile_app_registration');
		}
	}

	function mobile_app_registration_list()
	{
		$data['title'] = "Mobile App Registration";
		$this->load->model('route/Routes_model');
		$data['app_records'] =$this->Routes_model->get_app_records();

		$data['main_content'] = 'route/list_mobile_app_registration';
		$this->load->view('includes/template', $data);
	}

	function mobile_app_registration_edit()
	{
		$data['title'] = "Mobile App Registration";
		$id = $this->uri->segment('3');

		$this->load->model('route/Routes_model');
		$data['app_records'] =$this->Routes_model->get_app_records_by_id($id);

		$data['main_content'] = 'route/edit_mobile_app_registration';
		$this->load->view('includes/template', $data);
	}

	function edit_app_registration_data()
	{
		$this->load->model('route/Routes_model');
		$id = $this->Routes_model->update_app_registration_data();
		if($id==1)
		{
			$this->session->set_flashdata('success','Record Successfully Updated');
			redirect('route/mobile_app_registration_list');
		}
		else
		{
			$this->session->set_flashdata('error','Failed to update !');
			redirect('Route/mobile_app_registration_list');
		}
	}

	function delete_app_registration_data()
	{
		$id = $this->input->post('post_id');
		$this->load->model('route/Routes_model');
		$res=$this->Routes_model->delete_app_registration_record($id);
		echo $res;
	}

///Expense app registration
	function expense_app_registration()
	{
		$data['title'] = "Expense App Registration";

		$data['main_content'] = 'route/expense_app_registration';
		$this->load->view('includes/template', $data);
	}

	function add_expense_registration_data()
	{
		$data['title'] = "Expense App Registration";
		$this->load->model('route/Routes_model');
		$flag=$this->Routes_model->insert_expense_registration();

		if($flag == 0)
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('Route/expense_app_registration_list');
		}
		else
		{
			$this->session->set_flashdata('error','Exceeding limit of active users i.e(5) !');
			redirect('Route/expense_app_registration_list');
		}
	}

	function expense_app_registration_list()
	{
		$data['title'] = "Expense App Registration";
		$this->load->model('route/Routes_model');
		$data['app_records'] =$this->Routes_model->get_expense_app_records();

		$data['main_content'] = 'route/list_expense_app_registration';
		$this->load->view('includes/template', $data);
	}

	function expense_app_registration_edit()
	{
		$data['title'] = "Expense App Registration";
		$id = $this->uri->segment('3');

		$this->load->model('route/Routes_model');
		$data['app_records'] =$this->Routes_model->get_expense_app_records_by_id($id);

		$data['main_content'] = 'route/edit_expense_app_registration';
		$this->load->view('includes/template', $data);
	}

	function edit_expense_app_registration_data()
	{
		$this->load->model('route/Routes_model');
		$id = $this->Routes_model->update_expense_app_registration_data();
		if($id==1)
		{
			$this->session->set_flashdata('success','Record Successfully Updated');
			redirect('route/expense_app_registration_list');
		}
		else
		{
			$this->session->set_flashdata('error','Failed to update !');
			redirect('Route/expense_app_registration_list');
		}
	}

	function delete_expense_app_registration_data()
	{
		$id = $this->input->post('post_id');
		$this->load->model('route/Routes_model');
		$res=$this->Routes_model->delete_expense_app_registration_record($id);
		echo $res;
	}

	function change_occupier_city_using_division()
	{
		$data['title'] = "Change Occupier City";

		$this->load->model('division/pmc_division_model');
		$data['division_records'] =$this->pmc_division_model->get_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();

		$data['main_content'] = 'route/change_occupier_city';
		$this->load->view('includes/template', $data);
	}

	function get_occupier_on_division()
	{
	  $division = $this->input->post('division_id');
		$this->load->model('route/Routes_model');
		$data['occupier_records'] =$this->Routes_model->get_occupier_on_division_data($division);
	  $this->load->view('ajax/show_occupier_on_division',$data);
	}

	function update_occupier_city()
	{
		$this->load->model('route/Routes_model');
    $id = $this->Routes_model->update_occupier_city_data();


    if($id=='')
    {
      $this->session->set_flashdata('success','Record Successfully Updated');
      redirect('route/change_occupier_city_using_division');
    }
    else
    {
      $this->session->set_flashdata('error','Failed');
      redirect('route/change_occupier_city_using_division');
    }
	}


	function get_daily_route() // in use
	{
		$data['title'] = "Daily Route Details";

		$this->load->model('route/Routes_model');
		$data['records'] =$this->Routes_model->get_records_daily_route();

		$this->load->model('route/Routes_model');
		$data['route_name'] =$this->Routes_model->get_daily_route();


		$data['main_content']='route/daily_route_list';
		$this->load->view('includes/template',$data);
	}

	function export_daily_route()
	{
		$data['title'] = "Daily Route Details";
		$this->load->model('report_model/report_model');
		$data['print_company_name']=$this->report_model->get_company_details_print();
		$this->load->model('route/Routes_model');
		$data['route_name'] =$this->Routes_model->get_daily_route();

		$this->load->model('route/Routes_model');
		$data['records'] =$this->Routes_model->get_records_daily_route();
		$this->load->view('excel_reports/export_daily_route',$data);
	}

	function print_daily_route()
	{
		$data['title'] = "Daily Route Details";
		$this->load->model('report_model/report_model');
		$data['print_company_name']=$this->report_model->get_company_details_print();
		$this->load->model('route/Routes_model');
		$data['route_name'] =$this->Routes_model->get_daily_route();

		$this->load->model('route/Routes_model');
		$data['records'] =$this->Routes_model->get_records_daily_route();
		$this->load->view('prints/print_daily_route',$data);
	}

	/////////////////////////// occupier in route ///////////////////////
	function show_occupier_in_route_details() {
		$data['title'] = "Occupier In Route Details";
		$data['from']=date('d-m-Y');
		$data['selected_master_id'] =1;
		$data['occupier_id']="";

		$this->load->model('route/Routes_model');
		$data['routes_records'] =$this->Routes_model->get_records();

		$this->load->model('bags/Bag_purchase_model');
		$data['occu_records']=$this->Bag_purchase_model->get_occupier_details();
	
		$data['main_content']='route/view_occupier_in_route_details';
		$this->load->view('includes/template',$data);
	}

    function add_occupier_route_data()
	{
        $data['log_id'] ='';
		$this->load->model('route/Routes_model');
		$insert_id = $this->Routes_model->add_occupier_route_data();
		$this->session->set_flashdata('success','Record Successfully Saved');
		redirect('route/occupier_in_route_details_list');
	}

	function occupier_in_route_details_list()
	{
		$this->load->model('route/Routes_model');
	   $data['records']=$this->Routes_model->get_occupier_route_data();
	   $data['main_content']='route/occupier_in_route_details_list';

	   $this->load->view('includes/template', $data);		
	}
	function delete_occupier_route_details()	{ 
		
		
			$id = $this->uri->segment('3');

			$this->load->model('route/Routes_model');
			$data['user_records'] = $this->Routes_model->delete_occupier_route_details($id);
			$this->session->set_flashdata('success', 'Delete Record Successfully');
			redirect('route/occupier_in_route_details_list');
	

	}


	function export_route()
	{
		$data['title'] = " Route Details";
		$this->load->model('route/Routes_model');
		$data['routes_records'] =$this->Routes_model->get_records();
		$this->load->model('occupier/Occupier_model');
		$data['occupier_records']=$this->Occupier_model->get_name_records();
		$data['selected_master_id'] =1;


		$route_master_id =$this->input->post('route_master_id');
		$data['route_master_id']=$route_master_id;
		$this->load->model('route/Routes_detail_model');
		if($q2 = $this->Routes_detail_model->get_records_by_master_id($route_master_id)) {
			$data['route_details_records'] = $q2;
		}
				
		$this->load->view('excel_reports/export_route',$data);
	}
/****************************** End CI model ***********************************************/
}
?>
