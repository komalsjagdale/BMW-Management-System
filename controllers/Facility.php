<?php

/**
 * company add and edit fuction
 */
class Facility extends CI_Controller {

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
			die();
			//$this->load->view('login/login_form');
		}
	}

////////////////////////////////////////Facility Details Start////////////////////////////////////////////	
	function add_facility()
	{
		$data['title'] = "Facility Details";
		$this->load->model('company/facility_model');
		$data['facility_records']=$this->facility_model->get_records_sort_by_order();
		$this->load->model('company/company_model');
		$data['company_records']=$this->company_model->get_records();
		$this->load->model('corporation/corporation_model');
		$data['corporation_records']=$this->corporation_model->get_records();
		$data['faci_id']="";
		$data['main_content'] = 'company/add_facility';
		$this->load->view('includes/template', $data);
	}

	function add_facility_with_id($faci_id)
	{
		$data['title'] = "Facility Details";
		$this->load->model('company/facility_model');
		//$data['facility_records']=$this->facility_model->get_records();
		$data['facility_records']=$this->facility_model->get_records_sort_by_order();
		$this->load->model('company/company_model');
		$data['company_records']=$this->company_model->get_records();
		$this->load->model('corporation/corporation_model');
		$data['corporation_records']=$this->corporation_model->get_records();
		$data['faci_id']=$faci_id;
		$data['main_content'] = 'company/add_facility';
		$this->load->view('includes/template', $data);
	}

      function view_facility_list()
	  {
	  	$this->load->model('company/facility_model');
	  	$data['facility_records']=$this->facility_model->get_records_sort_by_order();
	  	$data['main_content'] = 'company/facility_list';
		$this->load->view('includes/template', $data);
	  }

	function edit_facility_details()
	{
		$data['title'] = "Facility Details";
		$id=$this->input->post('facility');
		$this->load->model('company/facility_model');
		$data['corporation']="";
		$data['facility_details']=$this->facility_model->get_records_by_id($id);
		$data['facility_records']=$this->facility_model->get_records_sort_by_order();

		$this->load->model('company/company_model');
		$data['company_records']=$this->company_model->get_records();

		$this->load->model('company/facility_model');
        $data['corp_rec']=$this->facility_model->get_selected_corp_records_for_facility($id);
		$this->load->model('company/facility_corporation_model');
		$data['available_corp']=$this->facility_corporation_model->get_records_by_id($id);
		$data['faci_id']=$id;
		$data['main_content'] = 'company/edit_facility';
		$this->load->view('includes/template', $data);
	}
	function add_facility_data()
	{
		$data['title'] = "Facility Details";
		$this->load->model('company/facility_model');
		$flag=$this->facility_model->add_facility_record();
		if($flag == 0)
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('facility/add_facility');
		}
		else
		{
			$this->session->set_flashdata('error','Facility Name Already Exist');
			redirect('facility/add_facility');
		}
	}
	function edit_facility_data()
	{
		$this->load->model('company/facility_model');
		$id = $this->facility_model->update_record_by_id();
		if($id==1)
		{
			$this->session->set_flashdata('success','Record Successfully Updated');
			redirect('facility/add_facility');
		}
        else
        {
            $this->session->set_flashdata('error','Facility Name Already Exist');
            redirect('facility/add_facility');
        }
	}

	function delete_facility()
	{
		$id = $this->input->post('post_id');
		$this->load->model('company/facility_model');
		$this->facility_model->delete_record($id);
		echo json_encode("success");
	}

///////////////////////////////////////Facility Details End///////////////////////////////////////////////

}

