<?php  date_default_timezone_set('Asia/Kolkata');

class Medical extends CI_Controller {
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
           // redirect('pmc/login/');
            die();
        }
    }
	
////////////////////////////////Doctor Qualification Start///////////////////////////////////
	
	function add_doctor_qualification()
	{
		$data['title'] = "Doctor’s Qualification Details";
		$this->load->model('medical/pmc_medical_model');
		$data['medical_records']=$this->pmc_medical_model->get_records_sort_by_order_qual();
		$data['doc_id']="";
		$data['main_content'] = 'medical/add_doctor_qualification';
		$this->load->view('includes/template', $data);
	}

	function add_doctor_qualification_with_id()
	{
		$data['title'] = "Doctor’s Qualification Details";
		$this->load->model('medical/pmc_medical_model');
		$data['medical_records']=$this->pmc_medical_model->get_records_sort_by_order_qual();
		$data['doc_id']=$doc_id;
		$data['main_content'] = 'medical/add_doctor_qualification';
		$this->load->view('includes/template', $data);
	}

	function delete_qual()
	{
		$id = $this->input->post('post_id');
		$this->load->model('medical/pmc_medical_model');
		$res=$this->pmc_medical_model->delete_qual($id);
		echo $res;
	}
	function add_doctor_qualification_data()
	{
		$data['title'] = "Doctor’s Qualification Details";
		$this->load->model('medical/pmc_medical_model');
		$flag=$this->pmc_medical_model->add_pmc_record();
		if($flag == 0)
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('medical/view_doctor_qualification_list');
		}
		else
		{
			$this->session->set_flashdata('error','Qualification Name Already Exist');
			redirect('medical/add_doctor_qualification');
		}
	}

	function edit_doctor_qualification_data()
	{
		$data['title'] = "Doctor’s Qualification Details";
		$this->load->model('medical/pmc_medical_model');
		$id =$this->pmc_medical_model->update_pmc_record();
		if($id==1)
		{
			$this->session->set_flashdata('success','Record Successfully Updated');
			redirect('medical/view_doctor_qualification_list');
		}
        else
        {
            $this->session->set_flashdata('error','Qualification Name Already Exist');
            redirect('medical/view_doctor_qualification_list');
        }
	}
    function view_doctor_qualification_list()
	{
	  	$this->load->model('medical/pmc_medical_model');
		$data['medical_records']=$this->pmc_medical_model->get_records_sort_by_order_qual();
		$data['main_content'] ='medical/doctor_qualification_list';
		$this->load->view('includes/template', $data);
	}
	function edit_doctor_qualification()
	{
		$data['title'] = "Doctor’s Qualification Details";
		$id=$this->input->post('qualification');
		$data['doc_id']=$id;
		$this->load->model('medical/pmc_medical_model');
		$data['medical_details']=$this->pmc_medical_model->get_records_by_id($id);
		$data['medical_records']=$this->pmc_medical_model->get_records_sort_by_order_qual();
		$data['main_content'] = 'medical/edit_doctor_qualification';
		$this->load->view('includes/template', $data);
	}
	
///////////////////////////////////Doctor Qualification End/////////////////////////////////////	
	
/////////////////////////////////////Medical data Start/////////////////////////////////////////
	function add_medical()
	{
		$data['title'] = "Medical Association";
		$this->load->model('medical/pmc_medical_model');
		$data['medical_records']=$this->pmc_medical_model->get_records_medical();
		$data['medical_records']=$this->pmc_medical_model->get_records_sort_by_order();
		$data['medical_id']="";
		$data['main_content']='medical/add_medical';
		$this->load->view('includes/template',$data);
	}
	
	
	function add_medical_data()
	{
		$data['title'] = "Medical Association";
		$this->load->model('medical/pmc_medical_model');
		$flag=$this->pmc_medical_model->add_pmc_record_medical();
		if($flag == 0)
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('medical/view_medical_list');
		}
		else
		{
			$this->session->set_flashdata('error','Medical Association Name Already Exist');
			redirect('medical/add_medical');
			//$data['main_content'] = 'pmc/error_insert_message';
			//$this->load->view('includes/template', $data);
		}
	}
	
	function add_scanning(){
		$data['title'] = "Scanning Machine";
		
		$data['main_content']='medical/add_scanning';
		$this->load->view('includes/template',$data);
		
	}
	
	
	
	function add_scanning_machine(){
		
		$data['title'] = "Scanning Machine";
		$this->load->model('medical/pmc_medical_model');
		$flag=$this->pmc_medical_model->add_scanning_record();
		if($flag == 0)
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			//redirect('medical/view_medical_list');
		}
		else
		{
			$this->session->set_flashdata('error','Failed');
			redirect('medical/add_scanning');
			
		}
	}
	
	
	function add_medical_with_id()
	{
		$data['title'] = "Medical Association";
		$this->load->model('medical/pmc_medical_model');
		$data['medical_records']=$this->pmc_medical_model->get_records_medical();
		$data['medical_records']=$this->pmc_medical_model->get_records_sort_by_order();
		$data['medical_id']=$medical_id;
		$data['main_content']='medical/add_medical';
		$this->load->view('includes/template',$data);
	}
    function view_medical_list()
	{
	 	$this->load->model('medical/pmc_medical_model');
		$data['medical_records']=$this->pmc_medical_model->get_records_medical();
		$data['main_content']='medical/medical_list';
		$this->load->view('includes/template',$data);
	}

	function edit_medical_details()
	{
		$data['title'] = "Medical Association";
		$id=$this->input->post('medical');
		$this->load->model('medical/pmc_medical_model');
		$data['medical_details']=$this->pmc_medical_model->get_records_by_id_medical($id);
		$data['medical_records']=$this->pmc_medical_model->get_records_medical();
		$data['medical_id']=$id;
		$data['main_content']='medical/edit_medical';
		$this->load->view('includes/template',$data);
	}
	function edit_medical_data()
	{
		$data['title'] = "Medical Association";
		$this->load->model('medical/pmc_medical_model');
		$id=$this->pmc_medical_model->update_pmc_record_medical();
		if($id==1)
		{
			$this->session->set_flashdata('success','Record Successfully Updated');
			redirect('medical/view_medical_list');
		}
        else
        {
            $this->session->set_flashdata('error','Medical Association Name Already Exist');
            redirect('medical/view_medical_list');
        }
	}

	function delete_medical()
	{
		$id = $this->input->post('post_id');
		$this->load->model('medical/pmc_medical_model');
		$res=$this->pmc_medical_model->delete_medical($id);
		echo $res;
	}

//////////////////////////////////Medical Data End/////////////////////////////////////////////
	
}
?>
