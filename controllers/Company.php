<?php date_default_timezone_set('Asia/Kolkata');

class Company extends CI_Controller
{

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
	   }
	}

/////////////////////////////////////Company Details Start//////////////////////////////////

    function check_timeout()
    {

    }

    function add_company() {
	$data['title'] = "Company Details";			
	$this->load->model('company/company_model');
	$data['company_details']=$this->company_model->get_company_records();
	$data['main_content'] = 'company/company_edit';
	$this->load->view('includes/template', $data);
    }

	function update_company()
	{
		$data['title'] = "Company Details";	
		$this->load->model('company/company_model');
		$id =$this->company_model->update_company_record_by_id();
		if($id!='')
		{
			$this->session->set_flashdata('flashSuccess','Record Successfully Updated');
			redirect('company/add_company');
		}
		else {
             $this->session->set_flashdata('flashSuccess', 'Record Not Updated');

         redirect('company/add_company');
        }
	}
	///////////////////////////////////Company Details End/////////////////////////////////////////////////////
	
		
	///////////////////////////////////outward Waste End/////////////////////////////////////////////////////
	
	function view_material_outward_form() {
		$data['title'] = "Outward Details";
		$this->load->model('company/company_model');
		$data['supplier_records']=$this->company_model->get_vendor_records();
		$data['supplier_type_records']=$this->company_model->get_vendor_type();
		$data['material_records']=$this->company_model->get_material_records();
		$data['main_content'] = 'company/material_outward_form';
		$this->load->view('includes/template', $data);
	}
	
	function view_material_outward_list() {
		$data['title'] = "Outward Details";
			if($this->input->post('from'))
				{
					$data['from']=$this->input->post('from');
					$data['to']=$this->input->post('to');	
				}
				else { 
					$data['from']=date('Y-m-d');
					$data['to']=date('Y-m-d');	
				}

		$this->load->model('company/company_model');
		$data['material_records'] = $this->company_model->get_material_list($data['from'],$data['to']);
		$data['main_content'] = 'company/material_outward_list';
		$this->load->view('includes/template', $data);
	}
	
	function view_material_outward_edit() {
		$data['title'] = "Outward Details";
		$data['chalan_no']=$this->input->post('chalan_no');
		$data['vehical_no']=$this->input->post('vehical_no');
		$data['bags']=$this->input->post('bags');
		$data['total_bags']=$this->input->post('total_bags');
		$data['quantity']=$this->input->post('quantity');
		$data['material_outward_id']=$this->input->post('material_outward_id');
		$data['total_quantity']=$this->input->post('total_quantity');
		$data['narration']=$this->input->post('narration');
	//	$data['vendor']=$this->input->post('vendor');
		$data['challan_date']=date('d-m-Y');
		
		$this->load->model('company/company_model');
		$data['supplier_records']=$this->company_model->get_vendor_records();
		$data['material_records']=$this->company_model->get_material_records();
		$data['grey_records'] = $this->company_model->get_grey_records();
		$data['records']=$this->company_model->get_material_edit();
		
		$data['main_content'] = 'company/material_outward_edit';
		$this->load->view('includes/template', $data);
	}
	
	function add_material_outward_records() {
		$data['title'] = "Material Outward";
		$this->load->model('company/company_model');
		$id=$this->company_model->add_material_record();
        if($id!=''){
        $this->session->set_flashdata('success', 'Record Successfully Saved');
        redirect('company/view_material_outward_list');
        }	
		else {
			$this->session->set_flashdata('error', 'Record Not added !! Duplicate Entry ');
			redirect('company/view_material_outward_form');
		}
	 }
	
	function update_material_outward_records() {
		$id = $this->input->post('material_outward_id');
		
		$data['title'] = "Material Outward";
		$this->load->model('company/company_model');
		$id=$this->company_model->update_material_record();
        if($id){
        $this->session->set_flashdata('success', 'Record Successfully Updated');
        redirect('company/view_material_outward_list');
        }	
		else {
			$this->session->set_flashdata('error', 'Record Not added !! Duplicate Entry ');
			redirect('company/view_material_outward_edit');
		}
	 }
	
	///////////////////////////////////Outward Waste End/////////////////////////////////////////////////////
	
//Setup - Department
function view_department() {
        $data['title']="Department";
	$this->load->model('pmc_model/pmc_area_model');
	$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
        $data['main_content'] = 'company/view_department.php';
        $this->load->view('includes/template', $data);
    }

function add_department_data() {
        $this->load->model('company/company_model');
        $id = $this->company_model->add_department();   
        if($id!='') {
            $this->session->set_flashdata('success','Record Successfully Updated');
            redirect('company/view_department_list');   
        }
        else {
            $this->session->set_flashdata('Failed');
            redirect('company/view_department');        
        }
    }

function view_department_list() {
        $this->load->model('company/company_model');
        $data['records']=$this->company_model->get_dept_list();
        $data['main_content'] = 'company/view_department_list.php';
        $this->load->view('includes/template', $data);
    }

    function edit_department() {
    
	$this->load->model('pmc_model/pmc_area_model');
	$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
        
        $this->load->model('company/company_model');
        $data['records']=$this->company_model->get_dept_list_id();
        $data['main_content'] = 'company/edit_department';
        $this->load->view('includes/template', $data);
    }

     function update_department_data() {
        $this->load->model('company/company_model');
        $id = $this->company_model->update_department();    
        if($id!='') {
            $this->session->set_flashdata('success','Record Successfully Updated');
            redirect('company/view_department_list');     
        }
        else {
            $this->session->set_flashdata('Failed');
             redirect('company/view_department');             
        }
    }
	
	////////// SMS Template ///////////  
    function view_sms_template() {
        $data['title'] = "SMS Template";
        $this->load->model('company/company_model');
        $data['sms_details']=$this->company_model->get_sms_records();

        $data['main_content'] = 'company/view_sms_template';
        $this->load->view('includes/template', $data);
        
    }

    function update_sms_template() 
   {

        $data['title'] = "SMS Template";
        
        $data['id']= $this->input->post('id');
        $this->load->model('company/company_model');
        $id = $this->company_model->udpate_sms_record();
        
        if($id!='')
        {
            $this->session->set_flashdata('flashSuccess','Record Successfully Updated');
            redirect('company/view_sms_template');
        }
    }    
    
    function edit_sms_template()    {
        $data['title'] = "SMS Template";
        $data['id'] = $this->uri->segment('3');
        $this->load->model('company/company_model');
        $data['sms_details']=$this->company_model->get_sms_records_by_id($data['id']);

        $data['main_content'] = 'company/edit_sms_template';
        $this->load->view('includes/template', $data);
        
    }
	///////  Send sms 
	function send_sms_detail() 
	{
		$id= $this->uri->segment('3');
		$data['message'] =''; 
	    $data['title']="Send SMS";
	    $data['category']='';
	    $data['division_id']='';
	    $data['occupier_id'] = "";
	    $data['occupier_display_name'] = "";
	    $this -> load -> model('report_model/report_model');
	    $data['pmc_divison_records'] = $this -> report_model -> get_division_change();
	
	    $this -> load -> model('category/category_model');
	    $data['category_records'] = $this -> category_model -> get_records_sort_by_order();
		if($id==1)
	      $data['message'] = "SMS send Sucessfully";			 
	    $data['main_content'] = 'company/send_sms_detail';
	    $this->load->view('includes/template', $data);    
	}

}//End

?>

