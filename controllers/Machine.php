<?php
 error_reporting(0);
 
class Machine extends CI_Controller {

	public function __construct()
    {
         parent::__construct();
         $this->is_logged_in();
		// change database name
		// $this->load->helper('pageaccess');
	 	 //change_db_name();
    }

    function is_logged_in()

    {
        $is_logged_in = $this->session->userdata('is_logged_in');
        if(!isset($is_logged_in) || $is_logged_in != true)
        {
            echo 'You don\'t have permission to access this page. <a href="../login">Login</a>';
           // redirect('pcmc/login/');
           die();
        }
    }	
//////////////////////////start Incinerator Add Edit Delete Start///////////////////////////////////////////

	function incinerator_details()
	{
		$data['title'] = "Incinerator Details";
		$data['incinerator_id'] = "";
		$this->load->model('machine/Machine_model');
		$data['incinerator_records']=$this->Machine_model->get_incinerator_records();

		$data['main_content'] = 'machine_details/incinerator/add_incinerator';
		$this->load->view('includes/template', $data);
	}
	function add_incinerator_data()
	{
		$data['title'] = "Incinerator Details";
		$this->load->model('machine/machine_model');
		$flag=$this->machine_model->add_incinerator_data();
		if($flag == 0)
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('machine/incinerator_details_list');
		}
		else
		{
			$this->session->set_flashdata('error','Make Name Already Exist');
			redirect('machine/incinerator_details');
		}
	}
	function edit_incinerator()
	{
		$data['title'] = "Incinerator Details(Edit)";
		$id=$this->input->post("incinerator_id");
		$this->load->model('machine/machine_model');
		$data['incinerator_records']=$this->machine_model->get_incinerator_records();
		$data['incinerator_details']=$this->machine_model->get_incinerator_record_by_id();
		$data['incinerator_id']=$id;
		$data['main_content'] = 'machine_details/incinerator/edit_incinerator';
		$this->load->view('includes/template', $data);
	}
	function edit_incinerator_data()
	{
		$data['title'] = "Incinerator Details(Edit)";
		$this->load->model('machine/machine_model');
		$id = $this->machine_model->update_incinerator_record();
		if($id==1)
		{
			$this->session->set_flashdata('success','Record Successfully Updated');
			redirect('machine/incinerator_details_list');
		}
        else
        {
            $this->session->set_flashdata('error','Make name already exist');
            redirect('machine/incinerator_details_list');
        }
	}
	
	function incinerator_details_list()
	{
		$data['title'] = "Incinerator Details";
		$data['incinerator_id'] = "";
		$this->load->model('machine/Machine_model');
		$data['incinerator_records']=$this->Machine_model->get_incinerator_records(); 
		$data['main_content'] = 'machine_details/incinerator/view_incinerator_list';
		$this->load->view('includes/template', $data);
	}
	
	function delete_incinerator()
	{
		$id = $this->input->post('post_id');
		$this->load->model('machine/machine_model');
		$res=$this->machine_model->delete_record($id);
		echo $res;
	}
//////////////////////////////Incinerator Edit Delete End//////////////////////////////////////////


///////////////// ///////////////Autoclave Add Edit Delete Start////////////////////////////////////////
	function autoclave_details()
	{
		$data['title'] = "Autoclave Details";
		$data['autoclave_id'] = "";
		$this->load->model('machine/machine_model');
		$data['autoclave_records']=$this->machine_model->get_autoclave_records();
		$data['main_content'] = 'machine_details/autoclave/add_autoclave';
		$this->load->view('includes/template', $data);
	}
	function add_autoclave_data()
	{
		$data['title'] = "Autoclave Details";
		$this->load->model('machine/machine_model');
		$flag=$this->machine_model->add_autoclave_data();
		if($flag == 0)
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('machine/autoclave_details_list');
		}
		else
		{
			$this->session->set_flashdata('error','Record Already Exist');
			redirect('machine/autoclave_details');
		}
	}
	function edit_autoclave()
	{
		$data['title'] = "Autoclave Details(Edit)";
		$id=$this->input->post("autoclave_id");
		$this->load->model('machine/machine_model');
		$data['autoclave_records']=$this->machine_model->get_autoclave_records();
		$data['autoclave_details']=$this->machine_model->get_autoclave_record_by_id();
		$data['autoclave_id']=$id;
		$data['main_content'] = 'machine_details/autoclave/edit_autoclave';
		$this->load->view('includes/template', $data);
	}
	function edit_autoclave_data()
	{
		$data['title'] = "Autoclave Details(Edit)";
		$this->load->model('machine/machine_model');
		$id = $this->machine_model->update_autoclave_record();

		if($id==1)
		{
			$this->session->set_flashdata('success','Record Successfully Updated');
			redirect('machine/autoclave_details_list');
		}
        else
        {
            $this->session->set_flashdata('error','Record already exist');
            redirect('machine/autoclave_details_list');
        }
	}
	
	function autoclave_details_list()
	{
		$data['title'] = "Autoclave Details";
		$data['autoclave_id'] = "";
		$this->load->model('machine/machine_model'); 
		$data['autoclave_records']=$this->machine_model->get_autoclave_records();
 
		$data['main_content'] = 'machine_details/autoclave/view_autoclave_list';
		$this->load->view('includes/template', $data);
	}
	
	function delete_autoclave()
	{
		$id = $this->input->post('post_id');
		$this->load->model('machine/machine_model');
		$res=$this->machine_model->delete_autoclave_record($id);
		echo $res;
	}
///////////////////////////////Autoclave Edit Delete End////////////////////////////////////////


//////////////////////////////shredder Add Edit Delete start//////////////////////////////////////

	function shredder_details()
	{
		$data['title'] = "shredder Details";
		$data['shredder_id'] = "";
		$this->load->model('machine/machine_model');
		$data['shredder_records']=$this->machine_model->get_shredder_records();

		$data['main_content'] = 'machine_details/shredder/add_shredder';
		$this->load->view('includes/template', $data);
	}
	function add_shredder_data()
	{
		$data['title'] = "shredder Details";
		$this->load->model('machine/machine_model');
		$flag=$this->machine_model->add_shredder_data();
		if($flag == 0)
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('machine/shredder_details_list');
		}
		else
		{
			$this->session->set_flashdata('error','Make Name Already Exist');
			redirect('machine/shredder_details');
		}
	}
	function edit_shredder()
	{
		$data['title'] = "shredder Details(Edit)";
		$id=$this->input->post("shredder_id");
		$this->load->model('machine/machine_model');
		$data['shredder_records']=$this->machine_model->get_shredder_records();
		$data['shredder_details']=$this->machine_model->get_shredder_record_by_id();
		$data['shredder_id']=$id;
		$data['main_content'] = 'machine_details/shredder/edit_shredder';
		$this->load->view('includes/template', $data);
	}
	function edit_shredder_data()
	{
		$data['title'] = "shredder Details(Edit)";
		$this->load->model('machine/machine_model');
		$id = $this->machine_model->update_shredder_record();
		if($id==1)
		{
			$this->session->set_flashdata('success','Record Successfully Updated');
			redirect('machine/shredder_details_list');
		}
        else
        {
            $this->session->set_flashdata('error','Make name already exist');
            redirect('machine/shredder_details');
        }
	}
	
	function shredder_details_list()
	{
		$data['title'] = "shredder Details";
		$data['shredder_id'] = "";
		$this->load->model('machine/machine_model');
		$data['shredder_records']=$this->machine_model->get_shredder_records(); 
		$data['main_content'] = 'machine_details/shredder/view_shredder_list';
		$this->load->view('includes/template', $data);
	}

	function delete_shredder()
	{
		$id = $this->input->post('post_id');
		$this->load->model('machine/machine_model');
		$res=$this->machine_model->delete_shredder_record($id);
		echo $res;
	}
///////////////////////////shredder Edit Delete End////////////////////////////////////////
	
}


?>

