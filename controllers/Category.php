<?php
date_default_timezone_set('Asia/Kolkata');
defined('BASEPATH') OR exit('No direct script access allowed');

class Category extends CI_Controller {
	
	public function __construct() {
         parent::__construct();
       	 $this->is_logged_in();
    }	
	
	function get_category_master()
	{
		$sub_cat_id = $this->input->post('sub_cat_id');
		$this->load->model('category/category_model');
		$category_name=$this->category_model->get_master_category($sub_cat_id);
		echo $category_name;
	}
////////////////////////////////////////Add Category Start/////////////////////////////////////////	
	function add_category_details()
	{
       // $data['log_id'] ='';
        $data['main_content'] = 'category/add_category';
 		$this->load->view('includes/template', $data);	
	}
	
	function view_category_list() {
		$this->load->model('category/Category_model');
		$data['category_records'] = $this->Category_model->get_records_category_master();
		$data['main_content'] = 'category/category_list.php';
		$this->load->view('includes/template', $data);
	}

	function edit_category() {
		$this->load->model('category/Category_model');
		//$data['category_records_id'] = $this->Category_model->get_desig_list_by_id();
		$data['category_records_id'] = $this->Category_model->get_category_by_id();
		$data['main_content'] = 'category/edit_category.php';
		$this->load->view('includes/template', $data);
	}
	
	function add_category_data()
	{
        // $data['log_id'] ='';
        $this->load->model('category/Category_model');
		$flag = $this->Category_model->add_category_group_record();
		if($flag == 0)
		{
  			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('category/view_category_list');
		}
		else
		{
			$this->session->set_flashdata('error','Category Name Already Exist');
			redirect('Category/view_category_list');
		}
	}	
	 function update_category() {
		$this->load->model('category/Category_model');
		$insert_id = $this->Category_model->update_pmc_record();
		if($insert_id) {
			$this->session->set_flashdata('success', 'Data updated successfully');
			redirect('category/view_category_list');
		}
	}
	
	function delete_category()
	{
		$id = $this->input->post('post_id');
		$category_name = $this->input->post('category_name');
		$this->load->model('category/category_model');
		$res=$this->category_model->delete_record($id);
        echo $res;
	}
///////////////////////////////////////////Category End////////////////////////////////////////////// 

	//////////////////////////////////////// HCF Category (GOV) Start/////////////////////////////////////////	
	function add_hcf_category_details()
	{
		$this->load->model('category/category_model');
		$data['cpcb_hcf_type']=$this->category_model->get_cpcb_hcf_type();

        $data['main_content'] = 'category/add_hcf_category';
 		$this->load->view('includes/template', $data);	
	}
	
	function view_hcf_category_list() {
		$this->load->model('category/Category_model');
		$data['hcf_category_records'] = $this->Category_model->get_records_hcf_category();
		$data['main_content'] = 'category/hcf_category_list.php';
		$this->load->view('includes/template', $data);
	}

	function edit_hcf_category() {
		
		$data['title'] = "HCU Gov Details(Edit)";
		$this->load->model('category/category_model');	
		$data['cpcb_hcf_type']=$this->category_model->get_cpcb_hcf_type();
		$data['hcf_category_records_id'] = $this->category_model->get_hcf_category_by_id();
		$data['main_content'] = 'category/edit_hcf_category.php';
		$this->load->view('includes/template', $data);
	}
	
	function add_hcf_category_data()
	{
        $this->load->model('category/Category_model');
		$flag = $this->Category_model->add_hcf_category_group_record();
		if($flag == 0)
		{
  			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('category/view_hcf_category_list');
		}
		else
		{
			$this->session->set_flashdata('error','Category Name Already Exist');
			redirect('Category/view_hcf_category_list');
		}
	}	
	 function update_hcf_category() {
		
		$this->load->model('category/Category_model');
		$insert_id = $this->Category_model->update_pmc_hcf_record();
		if($insert_id) {
			$this->session->set_flashdata('success', 'Data updated successfully');
			redirect('category/view_hcf_category_list');
		}
	}
	
	function delete_hfc_category()
	{
		$id = $this->input->post('post_id');
		$hcf_type_name = $this->input->post('hcf_type_name');
		$this->load->model('category/category_model');
		$res=$this->category_model->delete_hcf_record($id);
        echo $res;
	}
/////////////////////////////////////////// HCF Category (GOV) End////////////////////////////////////////////// 




///////////////////////////////////////Schema Details Start////////////////////////////////////////

 	function add_schema_details()
	{
		$data['title'] = "Schema Details";
		$this->load->model('division/pmc_division_model');
		$data['division_records'] =$this->pmc_division_model->get_records();
		$this->load->model('category/category_model');

		$data['sub_category_records']=$this->category_model->get_records_sort_by_order();
		//$data['category_records']=$this->category_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		$data['schema_records']=$this->schema_view_model->get_records_sort_by_order();
		$this->load->model('category/Category_model');		
		$data['zone_list']=$this->Category_model->get_records_sort_by_order_zone();	
		$data['category_records'] = $this->Category_model->get_records_category_master();
		$data['sch_id']="";
		$data['updated_date']=date('d-m-Y');
		$data['main_content'] = 'category/add_schema';
 		$this->load->view('includes/template', $data);
		//$data['main_content'] = 'category/add_schema.php';
		//$this->load->view('includes/template', $data);
	}	
	
	function get_count_of_div_cat()
	{
		$this->load->model('category/category_model');
		$data['count']=$this->category_model->get_count_of_div_cat();
		
		foreach ($data['count'] as $row) {
			$cnt= $row->cnt;
		}
		$value=array('cnt'=>$cnt);
		echo json_encode($value);
	}
	function get_isbeded_from_cat_id()
	{
		$this->load->model('category/category_model');
		$isbed =$this->category_model->get_isbeded_from_cat_id();
		
		echo $isbed;
	}
	function get_max_min_beds()
	{
		$this->load->model('category/category_model');
		$data['bed_count']=$this->category_model->get_max_min_beds_count();
		
		foreach ($data['bed_count'] as $row) {
			$min= $row->min_beds;
			$max=$row->max_beds;
		}
		$value=array('min'=>$min,'max'=>$max);
		echo json_encode($value);
	}	
	function add_schema_with_id()
	{
		$data['title'] = "Schema Details(Edit)";
		$id=$this->input->post('schema_name');
		$this->load->model('division/pmc_division_model');
		$data['division_records'] =$this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records']=$this->category_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		//$data['schema_records']=$this->schema_view_model->get_records();
		$data['schema_records']=$this->schema_view_model->get_records_sort_by_order();
		$this->load->model('category/schema_model');
		$data['records']=$this->schema_model->get_history_with_cat_division($id);
		$this->load->model('category/schema_view_model');

		if($q2 = $this->schema_view_model->get_records_by_id($id))
		{
			$data['schema_details'] = $q2;
		}
			$data['sch_id']=$id;
			$data['main_content'] = 'category/edit_schema';
			$this->load->view('includes/template', $data);
	}	
	function add_billing_schema()
	{
		$this->load->model('category/schema_model');
		$flag=$this->schema_model->add_bill_schema_record();
		if($flag == 0)
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('category/get_schema_details_list');
		}
		else
		{
			$this->session->set_flashdata('error','Schema Name Already Exist');
			redirect('category/get_schema_details_list');
		}
	}	
	function get_schema_details_list()
	{
		$this->load->model('category/schema_view_model');
		$data['schema_records']=$this->schema_view_model->get_records_sort_by_order();
		$data['main_content'] = 'category/schema_list';
		$this->load->view('includes/template', $data);
	}	
	function view_edit_schema_details()
	{
	    $data['log_id'] ='';
		$data['title'] = "Schema Details(Edit)";
		$id=$this->input->post('schema_name');
		$this->load->model('division/pmc_division_model');
		$data['division_records'] =$this->pmc_division_model->get_records();
		$data['sch_id']="";
		$this->load->model('category/schema_view_model');
		$data['schema_records']=$this->schema_view_model->get_records_sort_by_order();
		$data['schema_details'] = "";
		$data['records']="";
		$data['sch_id']="";
		$data['d_id']="";
		$data['main_content'] = 'category/edit_schema';
		$this->load->view('includes/template', $data);
	}
	
	function get_edit_schema_details()
	{
        $data['log_id'] ='';
		$data['title'] = "Schema Details(Edit)";
		//$id=$this->input->post('schema_name');
		$id=$this->uri->segment(3);
		$this->load->model('division/pmc_division_model');
		$data['division_records'] =$this->pmc_division_model->get_records();
		$this->load->model('category/schema_view_model');
		$data['schema_records']=$this->schema_view_model->get_records_sort_by_order();
		$this->load->model('category/category_model');
		//$data['category_records']=$this->category_model->get_records_subcategory();
        $data['category_records']=$this->category_model->get_records_category_master();
        $this->load->model('category/category_model');		
		$data['zone_records']=$this->category_model->get_records_sort_by_order_zone();	
        $data['sub_category_records']=$this->category_model->get_records_sort_by_order();
		$this->load->model('category/schema_model');
        $data['records']=$this->schema_model->get_history_with_cat_division($id);
		$data['schema_details'] = $this->schema_model->get_schema_records_by_id();
        
		$this->load->model('category/schema_view_model');
    	$data['billing_schema_name']=$this->schema_view_model->get_billing_name_by_id($id);
		$data['sch_id']=$id;
		$data['d_id']=$this->input->post('division_id');
		$data['main_content'] = 'category/edit_schema';
		$this->load->view('includes/template', $data);
	}	

	function edit_schema_category_details()
	{
		$data['title'] = "Schema Details(Edit)";
		$id=$this->input->post('schema_name');
		$this->load->model('division/pmc_division_model');
		$data['division_records'] =$this->pmc_division_model->get_records();
		$this->load->model('category/category_model');
		$data['category_records']=$this->category_model->get_records_sort_by_order();
		$this->load->model('category/schema_view_model');
		//$data['schema_records']=$this->schema_view_model->get_records();
		$data['schema_records']=$this->schema_view_model->get_records_sort_by_order();
        $this->load->model('category/schema_model');
        $data['records']=$this->schema_model->get_history_with_cat_division($id);
		$this->load->model('category/schema_view_model');
		if($q2 = $this->schema_view_model->get_records_by_id($id))
		{
			$data['schema_details'] = $q2;
		}
		$data['sch_id']=$id;
		$data['main_content'] = 'category/edit_schema';
		$this->load->view('includes/template', $data);
	}
	
	function delete_schema()
	{
		$id = $this->input->post('post_id');
		$this->load->model('category/schema_model');
		$res=$this->schema_model->delete_record($id);
        echo $res;		
	}
	
	function view_schema_history()
	{
		$data['title'] = "Reprot-Billing Schema";
		$schema_id = $this->input->post('schema_id');
		$data['schema_id']=$this->input->post('schema_id');
		$this->load->model('category/schema_model');
		$data['records']=$this->schema_model->get_history_with_cat_division($schema_id);
		$data['main_content'] = 'reports/view_billing_schema';
		$this->load->view('includes/template', $data);
	}
	
	function update_billing_schema_details()
    {
        $data['title'] = "Schema Details(Edit)";
        $id=$this->input->post('schema_id');
        $this->load->model('division/pmc_division_model');
        $data['division_records'] =$this->pmc_division_model->get_records();
        $this->load->model('category/schema_view_model');
        $data['schema_records']=$this->schema_view_model->get_records_sort_by_order();
        $this->load->model('category/category_model');
        $data['category_records']=$this->category_model->get_records_sort_by_order();
        $this->load->model('category/schema_view_model');
        $data['schema_details'] = $this->schema_view_model->get_billing_schema_records($id);
        $data['main_content'] = 'category/update_edit_schema';
        $this->load->view('includes/template', $data);
    }
	
	function update_edit_schema_data()
    {
        $data['title'] = "Schema Details(Edit)";
        $id=$this->input->post('id');
        $this->load->model('category/schema_model');
        $res = $this->schema_model->update_schema_record_by_id($id);
        if($res==1)
        {
            $this->session->set_flashdata('success','Record Successfully Updated');
            redirect('category/get_schema_details_list');
        }
    }	
	function edit_schema_data()
	{
        $data['log_id'] ='';
		$data['title'] = "Schema Details(Edit)";
		$check_date = $this->input->post('check_date');
		$updated_date = $this->input->post('updated_date');
		$this->load->model('category/schema_model');
		if($updated_date==$check_date) 	{
			$id = $this->schema_model->update_schema_record_by_id();
		}
		else {
			$id = $this->schema_model->update_record_by_id();	
		}
		if($id!='')

		{
			$this->session->set_flashdata('success','Record Successfully Updated');
			redirect('category/get_schema_details_list');
		}
	}
	
	public function get_category_from_master_cat_id()

	{

		 $this->load->model('category/category_model');
		 
         $data['records']=$this->category_model->get_category_by_master_cat_id();

		$this->load->view('ajax/select_category', $data);

	}
///////////////////////////////////////Schema Details End////////////////////////////////////////


////////////////////////////////////Category Starts///////////////////////////////////////////////
function export_category_type() {

	$this->load->model('report_model/report_model');
	$data['print_company_name']=$this->report_model->get_company_details_print();

	$this->load->model('report_model/report_model');

	$data['record_category']=$this->report_model->get_category();

	$this->load->model('category/category_model');
	$data['sub_category_records']=$this->category_model->get_records_sort_by_order();		


	$this->load->view('excel_reports/export_category_type', $data);

}


function add_category_schema()
	{
        $data['log_id'] ='';
		$data['title'] = "Category Details";
		$this->load->model('category/category_model');
		$data['category_records']=$this->category_model->get_records_category_master();
		$data['sub_category_records']=$this->category_model->get_records_sort_by_order();
		//$data['sub_category_records']=$this->category_model->get_records_subcategory();
		$data['cpcb_hcf_type']=$this->category_model->get_cpcb_hcf_type();

		$data['category_rec']="";
		$data['main_content'] = 'category/category_schema(sub)';
		$this->load->view('includes/template', $data);
	}   

	function view_category_schema_list()
	{
		$this->load->model('category/category_model');
		$data['sub_category_records']=$this->category_model->get_records_sort_by_order();		
		$data['main_content'] = 'category/category_schema_list';
		$this->load->view('includes/template', $data);
	}
	
	function add_category_with_id()
	{
        $data['log_id'] ='';
		$data['title'] = "Category Details";
		$this->load->model('category/category_model');
		//$data['category_records']=$this->category_model->get_records();
		$data['category_records']=$this->category_model->get_records_sort_by_order();
		$data['category_rec']=$category_id;
		$data['cpcb_hcf_type']=$this->category_model->get_cpcb_hcf_type();

		$data['main_content'] = 'category/add_category';
		$this->load->view('includes/template', $data);
	}	
	
	function add_category_schema_data()
	{
        $data['log_id'] ='';
		$this->load->model('category/category_model');
		$flag = $this->category_model->add_pmc_catschema_record();
		if($flag == 0)
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('category/view_category_schema_list');
		}
		else
		{
			$this->session->set_flashdata('error','Category Name Already Exist');
			redirect('category/add_category_schema');
		}
	}	
	
	
function edit_category_schema_details()

	{
        $data['log_id'] ='';
		$data['title'] = "Category /Schema Details(Edit)";
		$id=$this->input->post('category');
		$category_name=$this->input->post('category_name');
		$this->load->model('category/category_model');
		//$data['category_records']=$this->category_model->get_records();
		$data['category_records']=$this->category_model->get_records_category_master();
		$data['sub_category_records']=$this->category_model->get_records_sort_by_order();
		$data['sub_category_details']=$this->category_model->get_records_by_id($id);
		$data['cpcb_hcf_type']=$this->category_model->get_cpcb_hcf_type();

		
		$data['category_rec']=$id;
		$data['main_content'] = 'category/edit_category_schema';
		$this->load->view('includes/template', $data);

	}

function edit_category_schema_data()
	{
        $data['log_id'] ='';
		$data['title'] = "Category Details(Edit)";
		$id=$this->input->post('category1');
		$category_name=$this->input->post('category_name');
		$this->load->model('category/category_model');
		$id = $this->category_model->update_pmc_catschema_record();
		if($id==1)
		{
			$this->session->set_flashdata('success','Record Successfully Updated');
			redirect('category/view_category_schema_list');
		}
        else
        {
            $this->session->set_flashdata('success','Category name or prefix already exist.');
            redirect('category/add_category_schema');
        }

	}

function delete_sub_category()
    {
        $id = $this->input->post('post_id');
        $category_name = $this->input->post('category_name');
        $this->load->model('category/category_model');
        $res=$this->category_model->delete_sub_category_record($id);
        echo $res;
    }



	
//function get_color_change()
    //{
  //       $this->load->model('pmc/category/category_model');
   //      $data['color_records']=$this->category_model->get_color_code();
    //     $this->load->view('ajax/select_color_code',$data);
    //}

////////////////////////////////////Category End////////////////////////////////////////////

/////////////////////////////////////Waste Category Start///////////////////////////////////////

	function waste_categories()
	{
		$data['title'] = "Waste Categoies";
		$this->load->model('category/category_model');
		$data['category_records']=$this->category_model->get_waste_category();
       		$data['bag_color']=$this->category_model->get_bag_colour();
		$data['category_rec']="";
		$data['main_content'] = 'category/add_waste_categories';
		$this->load->view('includes/template', $data);
	}

	function add_waste_category_data()
	{
		$this->load->model('category/category_model');
		$data['bag_color']=$this->category_model->get_bag_colour();
		$flag = $this->category_model->add_waste_category();
		if($flag == 0)
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('category/view_waste_category_details_list');
		}
		else
		{
			$this->session->set_flashdata('error','Category Description Already Exist');
			redirect('category/waste_categories');
		}
	}

     function view_waste_category_details_list()
	 {
	 	$this->load->model('category/category_model');
		$data['category_records']=$this->category_model->get_waste_category();
	 	$data['main_content'] = 'category/waste_categories_list';
		$this->load->view('includes/template', $data);
	 }

	function edit_waste_category_details()
	{
		$data['title'] = "Waste Category Details(Edit)";
		$id=$this->input->post('category');
		$category_name=$this->input->post('cat_no');
		$this->load->model('category/category_model');
		$data['bag_color']=$this->category_model->get_bag_colour();
		$data['category_records']=$this->category_model->get_waste_category();
		$data['category_details']=$this->category_model->get_waste_category_details($id);
		$data['category_rec']=$id;
		$data['main_content'] = 'category/edit_waste_category';
		$this->load->view('includes/template', $data);
	}
    function edit_waste_category_data()
    {
       $data['title'] = "Waste Category Details";
        $this->load->model('category/category_model');
        $id=$this->category_model->update_waste_category();		
		$data['bag_color']=$this->category_model->get_bag_colour();
         if($id==1)
         {
         	$this->session->set_flashdata('success', 'Record Successfully Updated');
         	redirect('category/view_waste_category_details_list');
         }
         else
         {
            $this->session->set_flashdata('error','Record Already Exist');
            redirect('category/view_waste_category_details_list');
         }
    }

	function delete_holiday() {
		$id = $this->input->post('post_id');
		$this->load->model('holiday/Holiday_model');
		$this->Holiday_model->delete_record($id);
		echo json_encode("success");
	}

	function delete_waste_category()
    {
        $id = $this->input->post('post_id');
        $this->load->model('category/category_model');
        $this->category_model->delete_waste_category_record($id);
		echo json_encode("success");
    }
	
/////////////////////////////////////////Waste category End/////////////////////////////////////

/////////////////////////////////////Bag Colours Start//////////////////////////////////

	function bag_colors()
	{
		$data['title'] = "Bag colours";
        $data['color_id'] = "";$data['color_code'] = "";
        $this->load->model('category/category_model');
        $data['colour_records']=$this->category_model->get_bag_colour();
        $this->load->model('category/category_model');
        $data['waste_category']=$this->category_model->get_waste_category();
        $data['category_rec']="";
        $this->load->model('category/category_model');
        //$data['category_records']=$this->category_model->get_bag_color_category();
		$data['main_content'] = 'category/add_bag_colours';
		$this->load->view('includes/template', $data);
	}
    function get_color_change()
    {
         $this->load->model('category/category_model');
         $data['color_records']=$this->category_model->get_color_code();
         $this->load->view('ajax/select_color_code',$data);
    }
    function add_bag_colour_data() 
    {
            $this->load->model('category/category_model');
            $flag = $this->category_model->add_bag_color_record();
            if($flag==0)
            {
                $this->session->set_flashdata('success','Record Successfully Saved');
                redirect('category/view_bag_category_details_list');
            }
            else
            {
                $this->session->set_flashdata('error','Color name already exist');
                redirect('category/bag_colors');
            }
    }    
	function edit_bag_colour_details()
    {
        $data['title'] = "Bag colours";
        $id=$this->input->post('color_id');
        $category_name=$this->input->post('category_name');
        $this->load->model('category/category_model');
        $insert_id=$this->category_model->update_bag_color_record();
        if($insert_id==1)
        {
        	$this->session->set_flashdata('success', 'Record Successfully Updated');
       		redirect('category/view_bag_category_details_list');
        }
        else
        {
                $this->session->set_flashdata('error','Color name already exist');
                redirect('category/view_bag_category_details_list');
        }
    }
	function view_bag_category_details_list()
	{
		$this->load->model('category/category_model');
        $data['colour_records']=$this->category_model->get_bag_colour();		
		$data['main_content'] = 'category/bag_color_list';
        $this->load->view('includes/template', $data);		
	}
	
	function edit_bag_category_details()
    {
		$data['title'] = "Bag colours";
		$data['color_id'] = "";$data['color_code'] = "";
        $id=$this->input->post('category');
		$this->load->model('category/category_model');
        $data['colour_records']=$this->category_model->get_bag_colour();
        $this->load->model('category/category_model');
        $data['category_details']=$this->category_model->get_bag_color_id($id);		 
        $data['category_rec']=$id;
        $data['main_content'] = 'category/edit_bag_colours';
        $this->load->view('includes/template', $data);
    }
	
/////////////////////////////////////Bag Colours End//////////////////////////////////

/////////////////////////////////Add Zone Start/////////////////////////////////
    function add_zone()
	{
        $data['log_id'] ='';
		$data['title'] = "Zone Details";
		$this->load->model('pmc_model/pmc_area_model');
		$data['area_records'] =$this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('category/category_model');
		$data['zone_records']=$this->category_model->get_records_sort_by_order_zone();
		$data['mpcb_zone_list']=$this->category_model->get_mpcb_zone_list();

		$data['zone_rec']="";
		$data['main_content'] = 'category/add_zone';
		$this->load->view('includes/template', $data);
	}
    function add_zone_data()
	{
        $data['log_id'] ='';
		$this->load->model('category/category_model');
		$insert_id = $this->category_model->add_zone_record();
		$this->session->set_flashdata('success','Record Successfully Saved');
		redirect('category/view_zone_details_list');
	}

    	function view_zone_details_list()
	{		
		$this->load->model('category/category_model');		
		$data['zone_records']=$this->category_model->get_records_sort_by_order_zone();		 
		$data['main_content'] = 'category/zone_list';
		$this->load->view('includes/template', $data);		
	}
	function edit_zone_details()
	{
        	$data['log_id'] ='';
		$data['title'] = "Zone Details(Edit)";
		$id=$this->input->post('zone');
		$zone_name=$this->input->post('zone_name');

		$this->load->model('pmc_model/pmc_area_model');
		$data['area_records'] =$this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('category/category_model');
		//$data['category_records']=$this->category_model->get_records();
		$data['zone_records']=$this->category_model->get_records_sort_by_order_zone();
		$data['zone_details']=$this->category_model->get_records_by_id_as_row_zone($id);
		$data['mpcb_zone_list']=$this->category_model->get_mpcb_zone_list();

   		$data['zone_rec']=$id;
		$data['main_content'] = 'category/edit_zone';

		$this->load->view('includes/template', $data);		
	}
    	function update_zone_details()
	{
        $data['log_id'] ='';
		$data['title'] = "Zone Details(Edit)";

		$id=$this->input->post('zone');
		$category_name=$this->input->post('zone_name');
		$this->load->model('category/category_model');
		$id = $this->category_model->update_zone_record();
		if($id==1)
		{
			$this->session->set_flashdata('success','Record Successfully Updated');
			redirect('category/view_zone_details_list');
		}
        else
        {
            $this->session->set_flashdata('error','Zone already exist.');
            redirect('category/add_zone');
        }	
	}
	function delete_zone()
	{
		$id = $this->input->post('post_id');
		$zone_name = $this->input->post('zone_name');
		$this->load->model('category/category_model');
		$res=$this->category_model->delete_record_zone($id);
        echo $res;
	}
	
/////////////////////////////////Add Zone End/////////////////////////////////

///////////////////////////////////Barcode Sticker Start////////////////////////////////////////

function barcode_sticker_master()
	{
		$data['title'] = "Barcode Sticker Master";
        //$data['color_id'] = "";
        //$data['color_code'] = "";
        $this->load->model('category/category_model');
        $data['bag_color']=$this->category_model->get_bag_colour();
        $data['barcode_sticker']=$this->category_model->get_barcode_sticker_list(); 
        $data['barcode_rec']="";
        $data['main_content'] = 'category/add_barcode_sticker';
		$this->load->view('includes/template', $data);
	}
	
	function add_barcode_sticker() 
	{
		$this->load->model('category/category_model');
        $flag = $this->category_model->add_barcode_sticker_record();
        if($flag == 0)
        {
            $this->session->set_flashdata('success','Record Successfully Saved');
            redirect('category/view_barcode_sticker_details_list');
        }
        else
        {
            $this->session->set_flashdata('error','Color name already exist');
            redirect('pmc/category/barcode_sticker_master');
        }
    }
	function view_barcode_sticker_details_list()
	{
		$this->load->model('category/category_model');		
		$data['barcode_sticker']=$this->category_model->get_barcode_sticker_list(); 
		$data['main_content'] = 'category/barcode_sticker_list';
        $this->load->view('includes/template', $data);
		
	}
	function edit_barcode_sticker_details()
    {
		$data['title'] = "Barcode Sticker Master";
		//$data['color_id'] = "";
		//$data['color_code'] = "";
        $id=$this->input->post('bag_id');
		$this->load->model('category/category_model');
        $data['bag_color']=$this->category_model->get_bag_colour();
		$data['barcode_sticker']=$this->category_model->get_barcode_sticker_list(); 
        $data['barcode_sticker_details']=$this->category_model->get_barcode_sticker_id($id);
        $data['barcode_rec']=$id;
        $data['main_content'] = 'category/edit_barcode_sticker';
        $this->load->view('includes/template', $data);
    }
	
	 function edit_barcode_sticker_details_id()
    {
        $data['title'] = "Barcode";
        $id=$this->input->post('bag_id');
        $this->load->model('category/category_model');
        $insert_id=$this->category_model->update_barcode_sticker();
        if($insert_id==1)
        {
        $this->session->set_flashdata('success', 'Record Successfully Updated');
        redirect('category/view_barcode_sticker_details_list');
        }
        else
        {
                $this->session->set_flashdata('error','Color name already exist');
                redirect('category/barcode_sticker_master');
        }

    }

     function delete_barcode_sticker()
    {
		$id = $this->input->post('post_id');
        $this->load->model('category/category_model');
        $res=$this->category_model->delete_barcode_sticker_record($id);
		echo $res;
    }  
	
///////////////////////////////////Barcode Sticker End////////////////////////////////////////


	function is_logged_in()
    {
        $is_logged_in = $this->session->userdata('is_logged_in');
        if(!isset($is_logged_in) || $is_logged_in != true)
        {
            echo 'You don\'t have permission to access this page. <a href="../login">Login</a>';
            die();
        }

    }
	
///////////////////////////////////City Loop////////////////////////////////////////

	function view_city_loop()
	{		
		$this->load->model('category/category_model');		
		$data['city_loop_records']=$this->category_model->get_records_sort_by_order_city_loop();		 
		$data['main_content'] = 'category/city_loop_list';
		$this->load->view('includes/template', $data);		
	}

/////////////////////////////////Add MPCB Zone Start/////////////////////////////////
function add_mpcb_zone()
{
	$data['log_id'] ='';
	$data['title'] = "MPCB Zone Details";
	$this->load->model('category/category_model');
	$data['mpcb_zone_records']=$this->category_model->get_records_sort_by_order_mpcb_zone();
	$data['zone_list']=$this->category_model->get_zone_list();

	$this->load->model('pmc_model/pmc_ward_model');
	$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();

	$data['mpcb_zone_rec']="";
	$data['main_content'] = 'category/add_mpcb_zone';
	$this->load->view('includes/template', $data);
}
function add_mpcb_zone_data()
{
	$data['log_id'] ='';
	$this->load->model('category/category_model');
	$insert_id = $this->category_model->add_mpcb_zone_record();
	$this->session->set_flashdata('success','Record Successfully Saved');
	redirect('category/view_mpcb_zone_details_list');
}

	function view_mpcb_zone_details_list()
{		
	$this->load->model('category/category_model');		
	$data['mpcb_zone_records']=$this->category_model->get_records_sort_by_order_mpcb_zone();		 
	$data['main_content'] = 'category/mpcb_zone_list';
	$this->load->view('includes/template', $data);		
}
function edit_mpcb_zone_details()
{
		$data['log_id'] ='';
	$data['title'] = "MPCB Zone Details(Edit)";
	$id=$this->input->post('mpcbzone');
	$mpcb_zone_name=$this->input->post('mpcb_zone_name');

	$this->load->model('category/category_model');
	$data['mpcb_zone_records']=$this->category_model->get_records_sort_by_order_mpcb_zone();
	$data['mpcb_zone_details']=$this->category_model->get_records_by_id_as_row_mpcb_zone($id);
	$data['zone_list']=$this->category_model->get_zone_list();

	$this->load->model('pmc_model/pmc_ward_model');
	$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();

	   $data['mpcb_zone_rec']=$id;
	$data['main_content'] = 'category/edit_mpcb_zone';

	$this->load->view('includes/template', $data);		
}
	function update_mpcb_zone_details()
{
	$data['log_id'] ='';
	$data['title'] = "MPCB Zone Details(Edit)";

	$id=$this->input->post('mpcbzone');
	$category_name=$this->input->post('mpcb_zone_name');
	$this->load->model('category/category_model');
	$id = $this->category_model->update_mpcb_zone_record();
	if($id==1)
	{
		$this->session->set_flashdata('success','Record Successfully Updated');
		redirect('category/view_mpcb_zone_details_list');
	}
	else
	{
		$this->session->set_flashdata('error','Zone already exist.');
		redirect('category/add_mpcb_zone');
	}	
}
function delete_mpcb_zone()
{
	$id = $this->input->post('post_id');
	$mpcb_zone_name = $this->input->post('mpcb_zone_name');
	$this->load->model('category/category_model');
	$res=$this->category_model->delete_record_mpcb_zone($id);
	echo $res;
}

/////////////////////////////////Add MPCB Zone End/////////////////////////////////



	
	
	
	
}	
