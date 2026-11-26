<?php
class Division extends CI_Controller 
{
    public function __construct()
    {
         parent::__construct();
         $this->is_logged_in();
    }	
	function add_division()
	{
		$data['title'] = "Division Details";
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
		
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();

		$this->load->model('category/category_model');
		$data['zone_list']=$this->category_model->get_zone_list();
		$data['mpcb_zone_list']=$this->category_model->get_mpcb_zone_list();

		$this->load->model('pmc_model/pmc_area_model');
		$data['area_records'] =$this->pmc_area_model->get_records_sort_by_order();
		$data['division_id']="";
		$data['main_content'] = 'division/add_division';
		$this->load->view('includes/template', $data);
	}
	function add_division_data()
	{
		$data['title'] = "Division Details";

		$this->load->model('division/pmc_division_model');
		$flag=$this->pmc_division_model->add_division_record();
		if($flag == 0)
		{
			$this->session->set_flashdata('Success','Record Successfully Saved');
			redirect('division/view_division_list');
		}
		else
		{
			$this->session->set_flashdata('Success','Division Name Already Exist');
			redirect('division/add_division');
		}
	}
	function view_division_list()
	{
	    $this->load->model('division/pmc_division_model');
	    $data['pmc_divison_records']=$this->pmc_division_model->get_division_list_records();	
	    $data['main_content'] = 'division/division_list';
	   $this->load->view('includes/template', $data);	
	}
	function delete_division()
	{
		$id = $this->input->post('post_id');

		$this->load->model('division/pmc_division_model');
		$res=$this->pmc_division_model->delete_record($id);
		echo $res;
	}



	function view_village_list()
	{
		$data['title'] = "Village Area";
		
		
		$data['main_content'] = 'division/add_village_list';
		$this->load->view('includes/template', $data);
	}

	function add_village_data()
	{
		$data['title'] = "Village Area";

		$this->load->model('division/pmc_division_model');
		$flag=$this->pmc_division_model->add_village_record();
		if($flag == 0)
		{
			$this->session->set_flashdata('Success','Record Successfully Saved');
			redirect('division/view_village');
		}
		else
		{
			$this->session->set_flashdata('Success','Division Name Already Exist');
			redirect('division/view_village');
		}
	}


	function view_village()
	{
	    $this->load->model('division/pmc_division_model');
	    $data['pmc_divison_records']=$this->pmc_division_model->get_village_list_records();	
	    $data['main_content'] = 'division/village_list';
	   $this->load->view('includes/template', $data);	
	}


	function edit_village() {

		$data['title'] = "Village Details(Edit)";
		

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_details']=$this->pmc_division_model->get_records_village_id();
		$data['main_content'] = 'division/edit_village';
		$this->load->view('includes/template', $data);

	}

	function edit_village_data()
	{
		$data['title'] = "Village Details(Edit)";
		$id=$this->input->post("id");

		$this->load->model('division/pmc_division_model');
		$id = $this->pmc_division_model->update_village_record($id);

		if($id==1)
		{
			$this->session->set_flashdata('Success','Record Successfully Updated');

			redirect('division/view_village');
		}
		else
		{
		    $this->session->set_flashdata('Success','Village name already exist');

		    redirect('division/view_village');
		}
	}

	
	function edit_division() {

		$data['title'] = "Division Details(Edit)";
		$id=$this->input->post("division");
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('category/category_model');
		$data['zone_list']=$this->category_model->get_zone_list();
		$data['mpcb_zone_list']=$this->category_model->get_mpcb_zone_list();
		$this->load->model('pmc_model/pmc_area_model');
		$data['area_records'] =$this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_details']=$this->pmc_division_model->get_records_by_id();
		$data['main_content'] = 'division/edit_division';
		$this->load->view('includes/template', $data);

	}
	function edit_division_data()
	{
		$data['title'] = "Division Details(Edit)";
		$this->load->model('division/pmc_division_model');
		$id = $this->pmc_division_model->update_pmc_record();

		if($id==1)
		{
			$this->session->set_flashdata('Success','Record Successfully Updated');

			redirect('division/view_division_list');
		}
		else
		{
		    $this->session->set_flashdata('Success','Division name already exist');

		    redirect('division/view_division_list');
		}
	}
	
    function is_logged_in()
    {
        $is_logged_in = $this->session->userdata('is_logged_in');
        if(!isset($is_logged_in) || $is_logged_in != true)
        {
            echo 'You don\'t have permission to access this page. <a href="../login">Login</a>';
            die();
        }
    }
////////////////////////////////////////Division details End/////////////////////////////////////////

}



?>

