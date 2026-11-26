<?php
 date_default_timezone_set('Asia/Kolkata');

class Pmc_data extends CI_Controller 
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
           // redirect('login/');
            die();
        }
    }
	
////////////////////////////////////////// PMC Ward Start////////////////////////////////
	function pmc_ward_details()
	{
		$data['title'] = "PMC Ward Details";
		$this->load->model('pmc_model/pmc_ward_model');
		$data['pmc_ward_records']=$this->pmc_ward_model->get_records();
		$data['pward_id']=" ";
		$data['main_content']='pmc_view/add_pmc_ward_details';
		$this->load->view('includes/template', $data);
	}
	function pmc_ward_details_with_id() 
	{
		$data['title'] = "PMC Ward Details";
		$this->load->model('pmc_model/pmc_ward_model');
		$data['pmc_ward_records']=$this->pmc_ward_model->get_records();
		$data['pward_id']=$pward_id;
		$data['main_content']='pmc_view/add_pmc_ward_details';
		$this->load->view('includes/template', $data);
	}
	function add_pmc_ward_details()
	{
		$data['title'] = "PMC Ward Details";
		$this->load->model('pmc_model/pmc_ward_model');
		$flag=$this->pmc_ward_model->add_pmc_record();
		if($flag == 0)
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('pmc_data/view_pmc_ward_details_list');
		}
		else
		{
			$this->session->set_flashdata('error','Ward No/Name Already Exist');
			redirect('pmc_data/pmc_ward_details');
		}
	}
	function view_pmc_ward_details_list()
    {
	 	$this->load->model('pmc_model/pmc_ward_model');
		$data['pmc_ward_records']=$this->pmc_ward_model->get_records();		
	 	$data['main_content']='pmc_view/pmc_ward_details_list';
		$this->load->view('includes/template', $data);
	}
	function edit_pmc_ward_details() {
		$data['title'] = "PMC Ward Details";
		$id=$this->input->post('ward');
		$this->load->model('pmc_model/pmc_ward_model');
		$data['pmc_ward_records']=$this->pmc_ward_model->get_records();
		$data['pmc_ward_details']=$this->pmc_ward_model->get_records_by_id($id);
		$data['pward_id']=$id;
		$data['main_content']='pmc_view/edit_pmc_ward_details';
		$this->load->view('includes/template', $data);
	}

	function update_pmc_ward_details()
	{
		$data['title'] = "PMC Ward Details";
		$this->load->model('pmc_model/pmc_ward_model');
		$id = $this->pmc_ward_model->update_pmc_record();
		if($id==1)
		{
			$this->session->set_flashdata('success','Record Successfully Updated');
			redirect('pmc_data/view_pmc_ward_details_list');
		}
        else
        {
            $this->session->set_flashdata('error','Ward No/Name Already Exist');
            redirect('pmc_data/view_pmc_ward_details_list');
        }
	}
	function delete_ward()
	{
		$id = $this->input->post('post_id');
		$this->load->model('pmc_model/pmc_ward_model');
		echo $res=$this->pmc_ward_model->delete_record($id);
		exit;
		echo $res;
	}

/////////////////////////////////////PMC ward End///////////////////////////////////////////

///////////////////////////// Nursing Home And Clinic Types start///////////////////////////
	function nursuing_types()
	{
		$data['title'] = "Nursing Home and Clinic Types";
		$data['main_content']='pmc_view/nursuing_types';
		$this->load->view('includes/template',$data);
	}
	function add_type_of_est_details()
	{
		$data['title'] = "Nursing Home and Clinic Types";
		$this->load->model('pmc_model/pmc_type_of_estb_model');
		$data['types_records']=$this->pmc_type_of_estb_model->get_records_sort_by_order();
		$data['clinic_id']="";
		$data['main_content']='pmc_view/add_nursuing_types';
		$this->load->view('includes/template',$data);
	}
	function add_type_of_est_data()
	{
		$data['title'] = "Nursing Home and Clinic Types";
		$this->load->model('pmc_model/pmc_type_of_estb_model');
		$flag=$this->pmc_type_of_estb_model->add_pmc_record();
		if($flag == 0)
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('pmc_data/view_type_of_est_details_list');
		}
		else
		{
			$this->session->set_flashdata('error','Clinic Type Name Already Exist');
			redirect('pmc_data/add_type_of_est_details');
		}
	 }
	function view_type_of_est_details_list()
	{
		$this->load->model('pmc_model/pmc_type_of_estb_model');
		$data['types_records']=$this->pmc_type_of_estb_model->get_records_sort_by_order();
	    $data['main_content']='pmc_view/nursing_type_list';
		$this->load->view('includes/template',$data);	
	}
	function add_type_of_est_details_with_id($clinic_id)
	{
		$data['title'] = "Nursing Home and Clinic Types";
		$this->load->model('pmc_model/pmc_type_of_estb_model');
		$data['types_records']=$this->pmc_type_of_estb_model->get_records_sort_by_order();
		$data['clinic_id']=$clinic_id;
		$data['main_content']='pmc_view/add_nursuing_types';
		$this->load->view('includes/template',$data);
	}
	function edit_type_of_est_data()
	{
		$data['title'] = "Nursing Home and Clinic Types";
		$this->load->model('pmc_model/pmc_type_of_estb_model');
		$id = $this->pmc_type_of_estb_model->update_pmc_record();
		if($id==1)
		{
			$this->session->set_flashdata('success','Record Successfully Updated');
			redirect('pmc_data/view_type_of_est_details_list');
		}
        else
        {
            $this->session->set_flashdata('error','Clinic Type Name Already Exist');
            redirect('pmc_data/view_type_of_est_details_list');
        }
	}

	function edit_type_of_est_details()
	{
		$data['title'] = "Nursing Home and Clinic Types";
		$id=$this->input->post('estid');
		$this->load->model('pmc_model/pmc_type_of_estb_model');
		$data['types_records']=$this->pmc_type_of_estb_model->get_records_sort_by_order();
		$data['types_details']=$this->pmc_type_of_estb_model->get_records_by_id($id);
		$data['clinic_id']=$id;
		$data['main_content']='pmc_view/edit_nursuing_types';
		$this->load->view('includes/template',$data);

	}
	function delete_nursing_types()
	{
		$id = $this->input->post('post_id');
		$this->load->model('pmc_model/pmc_type_of_estb_model');
		$res=$this->pmc_type_of_estb_model->delete_record($id);
		echo $res;
	}

///////////////////////////// Nursing Home And Clinic Types End///////////////////////////

////////////////////////////////Location Details Start///////////////////////////////
	function add_pmc_location_details()
	{
		$data['title'] = "Location Details";
		$this->load->model('pmc_model/pmc_area_model');
		$data['area_records'] =$this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records']=$this->pmc_location_model->get_records_sort_by_order();
		$data['location_id']="";
		$data['main_content']='pmc_view/add_location_details';
		$this->load->view('includes/template',$data);
	}
	function add_pmc_location_details_with_id($location_id)
	{
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records']=$this->pmc_location_model->get_records_sort_by_order();
		$data['location_id']=$location_id;
		$data['main_content']='pmc_view/add_location_details';
		$this->load->view('includes/template',$data);
	}
	function add_location_data()
	{
		$data['title'] = "Location Details";
		$this->load->model('pmc_model/pmc_location_model');
		$flag=$this->pmc_location_model->add_pmc_record();
		if($flag == 0)
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('pmc_data/view_location_details_list');
		}
		else
		{
			$this->session->set_flashdata('error','Location Name Already Exist');
			redirect('pmc_data/add_pmc_location_details');
		}
	}
	function view_location_details_list()
	 {
	 	$this->load->model('pmc_model/pmc_location_model');
		$data['location_records']=$this->pmc_location_model->get_records_sort_by_order();
		$data['main_content']='pmc_view/location_details_list';
		$this->load->view('includes/template',$data);
	 }

	function edit_location_details()
	{
		$data['title'] = "Location Details";
		$id=$this->input->post('location');
		$this->load->model('pmc_model/pmc_area_model');
		$data['area_records'] =$this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_location_model');
		$data['location_details']=$this->pmc_location_model->get_records_by_id($id);
		$data['location_records']=$this->pmc_location_model->get_records_sort_by_order();
		$data['location_id']=$id;
		$data['main_content']='pmc_view/edit_location_details';
		$this->load->view('includes/template',$data);
	}
	function edit_location_data()
	{
		$data['title'] = "Location Details";
		$this->load->model('pmc_model/pmc_location_model');
		$id =$this->pmc_location_model->update_pmc_record();
		if($id==1)
		{
			$this->session->set_flashdata('success','Record Successfully Updated');
			redirect('pmc_data/view_location_details_list');
		}
        else
        {
            $this->session->set_flashdata('error','Location Name Already Exist');
            redirect('pmc_data/view_location_details_list');
        }
	}	
	function location_details()
	{
		$data['title'] = "Location Details";
		$data['main_content']='pmc_view/location_details';
		$this->load->view('includes/template',$data);
	}
	function delete_location()
	{
		$id = $this->input->post('post_id');
		$this->load->model('pmc_model/pmc_location_model');
		$res=$this->pmc_location_model->delete_record($id);
		echo $res;
	}

////////////////////////////////Location Details End/////////////////////////////////
	
///////////////////////////////////// Area details Start/////////////////////////////////////	
	function add_area_details()
	{
		$data['title'] = "Area Details";
        $data['log_id'] = "";
		$this->load->model('category/category_model');
		$data['zone_list']=$this->category_model->get_zone_list();
		$this->load->model('pmc_model/pmc_area_model');
		$data['area_records']=$this->pmc_area_model->get_records();
		$data['area_records']=$this->pmc_area_model->get_records_sort_by_order();
		$data['parea_id']=" ";
		$data['main_content']='pmc_view/add_area_details';
		$this->load->view('includes/template',$data);
	}

	function add_area_details_with_id($parea_id)
	{
		$data['title'] = "Area Details";
		$this->load->model('pmc_model/pmc_area_model');
		$data['area_records']=$this->pmc_area_model->get_records();
		$data['area_records']=$this->pmc_area_model->get_records_sort_by_order();
		$data['parea_id']=$parea_id;
		$data['main_content']='pmc_view/add_area_details';
		$this->load->view('includes/template',$data);
	}	
	function add_area_data()
	{
		$data['title'] = "Area Details";
		$this->load->model('pmc_model/pmc_area_model');
		$flag=$this->pmc_area_model->add_pmc_record();
		if($flag == 0)
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('pmc_data/view_area_data_list');
		}
		else
		{
			$this->session->set_flashdata('success','Area Name Already Exist');
			redirect('pmc_data/add_area_details');
		}
	}
     function view_area_data_list()	 
	 {
	 	$this->load->model('pmc_model/pmc_area_model');
		$data['area_records']=$this->pmc_area_model->get_records_sort_by_order();		
	 	$data['main_content']='pmc_view/area_details_list';
		$this->load->view('includes/template',$data);
	 }

	function edit_area_data()
	{
		$data['title'] = "Area Details";
        	$data['log_id'] = "";
		$id=$this->input->post('area');

		$this->load->model('admin/Access_control');
		$data['user_records'] =$this->Access_control->get_user_names();
		$this->load->model('category/category_model');
		$data['zone_list']=$this->category_model->get_zone_list();

		$this->load->model('pmc_model/pmc_area_model');
		$data['area_records']=$this->pmc_area_model->get_records_sort_by_order();
		$data['area_details']=$this->pmc_area_model->get_records_by_id($id);
		$data['parea_id']=$id;
		$data['main_content']='pmc_view/edit_area_details';
		$this->load->view('includes/template',$data);
	}
	function update_area_data()
	{
		$data['title'] = "Area Details";
		$this->load->model('pmc_model/pmc_area_model');
		$id = $this->pmc_area_model->update_pmc_record();
		if($id==1)
		{
			$this->session->set_flashdata('success','Record Successfully Updated');
			redirect('pmc_data/view_area_data_list');
		}
        else
        {
            $this->session->set_flashdata('error','Area Name Already Exist');
            redirect('pmc_data/view_area_data_list');
        }
	}
	function delete_area()
	{
		$id = $this->input->post('post_id');
		$this->load->model('pmc_model/pmc_area_model');
		$res=$this->pmc_area_model->delete_record($id);
		echo $res;
		exit;
	}

/////////////////////////////////////// Area details End///////////////////////////////////////////////

	//////////////////  Corporation Details ///////////////////////////////	
	
	function add_corporation_details()
    {
        $data['title'] = "Corporation Details";
        $this->load->model('pmc_model/pmc_corp_model');
        $data['corporation_records']=$this->pmc_corp_model->get_corp_records();
         $data['corp_rec']="";
        $data['main_content']='pmc_view/add_corporation_details';
        $this->load->view('includes/template',$data);
    }
    function add_corporation_data()
    {
        $data['title'] = "Corporation Details";
        $this->load->model('pmc_model/pmc_corp_model');
        $id=$this->pmc_corp_model->add_corp_records();
        if($id!='')
        $this->session->set_flashdata('success', 'Record Successfully Saved');
        redirect('pmc_data/add_corporation_details');
    }
    function edit_corporation_data()
    {
        $data['title'] = "Corporation Details";
        $id=$this->input->post('corporation');
        $this->load->model('pmc_model/pmc_corp_model');
        $data['corporation_records']=$this->pmc_corp_model->get_corp_records();
        $this->load->model('pmc_model/pmc_corp_model');
        $data['corp_details']=$this->pmc_corp_model->get_corp_details($id);
        $data['corp_rec']=$id;
        $data['main_content']='pmc_view/edit_corporation_details';
        $this->load->view('includes/template',$data);
    }

    function edit_corporation()
    {
         $data['title'] = "Corporation Details";
         $id=$this->input->post('corporation');
        $this->load->model('pmc_model/pmc_corp_model');
        $id=$this->pmc_corp_model->update_corp_records();
        if($id==1)
        {
	        $this->session->set_flashdata('success', 'Record Successfully Updated');
	        redirect('pmc_data/add_corporation_details');
        }
        else {
        $this->session->set_flashdata('error', 'Corporation already exist');
        redirect('pmc_data/add_corporation_details');
        }
    }

    function delete_corporation()
    {
        $id = $this->input->post('post_id');
        $this->load->model('pmc_model/pmc_corp_model');
        $s_id=$this->pmc_corp_model->delete_corp_records($id);
        if($s_id=='1')
        echo 1;
        else
        echo 0;
    }

	////////////  Order details ///////////////////
    function add_order()
    {
        $data['title'] = "Corporation Details";
        $data['corp_id']=$this->input->post('corporation');
        $this->load->model('pmc_model/pmc_corp_model');
        $data['order_records']=$this->pmc_corp_model->get_orders($data['corp_id']);
        $data['order_rec']="";
        $data['main_content']='pmc_view/add_order';
        $this->load->view('includes/template',$data);
    }
    function add_order_data()
    {
        $data['title'] = "Order Details";
        $this->load->model('pmc_model/pmc_corp_model');
        $insert_id=$this->pmc_corp_model->add_order_records();
        if($insert_id!='')
		{
	         $this->session->set_flashdata('success', 'Record Successfully Saved');
	         redirect('pmc_data/add_order');
        }
	    else 
	    {
	        $this->session->set_flashdata('error', 'Corporation already exist');
	        redirect('pmc_data/add_order');
        }
    }
    function edit_order_data()
	{
            $data['title'] = "Corporation Details";
            $id=$this->input->post('orders');
            $this->load->model('pmc_model/pmc_corp_model');
            $corp_id=$this->input->post('corporation');
            $data['order_records']=$this->pmc_corp_model->get_orders($corp_id);
            $this->load->model('pmc_model/pmc_corp_model');
            $data['order_details']=$this->pmc_corp_model->get_order_details($id);
            $data['order_rec']=$id;
            $data['main_content']='pmc_view/edit_order';
            $this->load->view('includes/template',$data);
    }
    function edit_orders()
    {
         $data['title'] = "Order Details";
         $id=$this->input->post('order');
        $this->load->model('pmc_model/pmc_corp_model');
        $id=$this->pmc_corp_model->update_order_records();
        if($id!='')
		{
	        $this->session->set_flashdata('success', 'Record Successfully Updated');
	        redirect('pmc_data/add_order');
		}
	    else 
	    {
	        $this->session->set_flashdata('error', 'Corporation already exist');
	        redirect('pmc_data/add_order');
        }
    }
    function delete_order()
    {
        $id = $this->input->post('post_id');
        $this->load->model('pmc_model/pmc_corp_model');
        $s_id=$this->pmc_corp_model->delete_order_records($id);
        if($s_id=='1')
        echo 1;
        else
        echo 0;
    }
///////////////////////////////////add Units details start//////////////////////////////////
    function add_unit_details()
    {
         $data['title'] = " Unit Details";
        $this->load->model('pmc_model/pmc_corp_model');
        $data['corp_rec']=$this->pmc_corp_model->get_corp_records();

        $this->load->model('pmc_model/pmc_corp_model');
        $data['unit_rec']=$this->pmc_corp_model->get_unit_records();
        $data['p_id']='';
        $data['main_content']='pmc_view/add_unit';
        $this->load->view('includes/template',$data);
    }
    function add_unit_data()
    {
        $data['title'] = "Unit Details";
        $this->load->model('pmc_model/pmc_corp_model');
        $insert_id=$this->pmc_corp_model->add_units_records();
        if($insert_id!='')
		{
	         $this->session->set_flashdata('success', 'Record Successfully Saved');
	         redirect('pmc_data/add_unit_details');
		}	
        else
        {
         $this->session->set_flashdata('error', 'Unit Already exist');
         redirect('pmc_data/add_unit_details');

        }
    }
    function unit_details_list()
	{
		 $this->load->model('pmc_model/pmc_corp_model');
        $data['unit_rec']=$this->pmc_corp_model->get_unit_records();		
		 $data['main_content']='pmc_view/unit_list';
        $this->load->view('includes/template',$data);		
	}
    function edit_unit_details()
    {
         $data['title'] = "Unit Details";
        $id=$this->input->post('plant_id');
        $this->load->model('pmc_model/pmc_corp_model');
        $data['corp_rec']=$this->pmc_corp_model->get_selected_corp_records($id);
        $this->load->model('pmc_model/pmc_corp_model');
        $data['unit_details']=$this->pmc_corp_model->get_unit_details($id);
        $this->load->model('pmc_model/pmc_corp_model');
        $data['unit_rec']=$this->pmc_corp_model->get_unit_records();
        $data['p_id']=$id;
        $data['main_content']='pmc_view/edit_unit';
        $this->load->view('includes/template',$data);
    }
    function edit_units()
    {
         $data['title'] = "Order Details";
         $this->load->model('pmc_model/pmc_corp_model');
         $id=$this->pmc_corp_model->update_unit_records();
         if($id==1)
         {
         	$this->session->set_flashdata('success', 'Record Successfully Updated');
        	 redirect('pmc_data/add_unit_details');
         }
         else
         {
	         $this->session->set_flashdata('error', 'Unit Already exist');
	         redirect('pmc_data/add_unit_details');
         }
    }

    function delete_units()
    {
        $id = $this->input->post('post_id');
        $this->load->model('pmc_model/pmc_corp_model');
        $s_id=$this->pmc_corp_model->delete_plants_records($id);
        if($s_id=='1')
        echo 1;
        else
        echo 0;
    }
    function add_company_locations()
    {
         $data['title'] = "Company Location Details";
        $this->load->model('pmc_model/pmc_corp_model');
        $data['comp_rec']=$this->pmc_corp_model->get_company_location_records();
        $data['loc_id']='';
        $this->load->model('pmc_model/pmc_corp_model');
        //$data['unit_rec']=$this->pmc_corp_model->get_unit_records();
        $data['main_content']='pmc_view/add_company_location';
        $this->load->view('includes/template',$data);
    }
    function add_company_location_data()
    {
        $data['title'] = "Company Location Details";
        $this->load->model('pmc_model/pmc_corp_model');
        $insert_id=$this->pmc_corp_model->add_comp_location_records();
        if($insert_id!='')
		{
         $this->session->set_flashdata('success', 'Record Successfully Saved');
         redirect('pmc_data/add_company_locations');
		}
        else
        {
	         $this->session->set_flashdata('error', 'Record Already exist');
	         redirect('pmc_data/add_unit_details');
        }
    }

    function view_company_location_details_list()
	{
		$this->load->model('pmc_model/pmc_corp_model');
         $data['comp_rec']=$this->pmc_corp_model->get_company_location_records();
		$data['main_content']='pmc_view/company_location_list';
        $this->load->view('includes/template',$data);
	}

    function edit_company_location_details()
    {
        $data['title'] = "Company Location Details";
        $this->load->model('pmc_model/pmc_corp_model');
        $data['comp_rec']=$this->pmc_corp_model->get_company_location_records();
        $id=$this->input->post('loc_id');
        $this->load->model('pmc_model/pmc_corp_model');
        $data['company_details']=$this->pmc_corp_model->get_company_location_details($id);
        $this->load->model('pmc_model/pmc_corp_model');
        $data['unit_rec']=$this->pmc_corp_model->get_unit_records();
        $data['loc_id']=$id;
        $data['main_content']='pmc_view/edit_company_location';
        $this->load->view('includes/template',$data);
    }
    function edit_company_locations()
    {
        $data['title'] = "Company Location Details";
        $this->load->model('pmc_model/pmc_corp_model');
        $_id=$this->pmc_corp_model->update_comp_location_records();
		
        if($id==1)
        {
         $this->session->set_flashdata('success', 'Record Successfully Updated...');
         redirect('pmc_data/add_company_locations');
        }
        else
        {
             $this->session->set_flashdata('error', 'Company Location already exist');
             redirect('pmc_data/add_company_locations');
         }
    }
    function delete_company_locations()
    {
        $id = $this->input->post('post_id');
        $this->load->model('pmc_model/pmc_corp_model');
        $s_id=$this->pmc_corp_model->delete_company_locations_records($id);
        if($s_id=='1')
        echo 1;
        else
        echo 0;
    }

////////////////////////// occupier beds count////////////////////////////////
    function view_pmc_beds_count()
    {   
	$data['log_id']='';

        $data['title'] = " Summary Of Occupiers' Beds Count ";

		$data['occu_ward']=$this->input->post('occu_ward');	
		$data['mpcb_zone']=$this->input->post('mpcb_zone');
		$data['zone']=$this->input->post('zone_id');
		$data['occu_location_id']=$this->input->post('occu_location_id');
		$data['division_id']=$this->input->post('division_id');
		$data['undertaking']=$this->input->post('undertaking');
		$data['category_group'] =$this->input->post('category_group');

		$this->load->model('pmc_model/pmc_location_model');
	$data['zone_records'] =$this->pmc_location_model->get_zone_records();
	$data['mpcb_zone_list']=$this->pmc_location_model->get_mpcb_zone_list();
	$this->load->model('pmc_model/pmc_ward_model');
	$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
	$this->load->model('pmc_model/pmc_location_model');
	$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
	$this->load->model('division/pmc_division_model');
	$data['division_records'] =$this->pmc_division_model->get_records();
	$this->load->model('category/category_model');
	$data['category_groups']=$this->category_model->get_records_category_master();


	//total occupier and beds
	$this->load->model('pmc_model/pmc_beds');
        $data['pmc_occupier_bed_details']=$this->pmc_beds->get_pmc_occupier_bed_details();
	$data['pmc_dis_occupier_bed_details']=$this->pmc_beds->get_dis_pmc_occupier_bed_details();
	$this->load->model('pmc_model/pmc_area_model');
	$data['area_records'] =$this->pmc_area_model->get_records();
        $data['main_content']='reports/occupier_listing/view_pmc_occupier_beds_count';
        $this->load->view('includes/template',$data);
    }

	function print_pmc_beds_count() 
	{
		$data['title'] = " Summary Of Occupiers' Beds Count ";
		$data['division_id']=$this->input->post('division_id');
		$data['occu_ward']=$this->input->post('occu_ward');	
		$data['mpcb_zone']=$this->input->post('mpcb_zone');
		$data['zone']=$this->input->post('zone_id');
		$data['category_group'] =$this->input->post('category_group');
		$data['city']=$this->input->post('city_id');
		$data['occu_location_id']=$this->input->post('occu_location_id');
		$data['undertaking']=$this->input->post('undertaking');
		$this->load->model('pmc_model/pmc_location_model');
	$data['zone_records'] =$this->pmc_location_model->get_zone_records();
	$data['mpcb_zone_list']=$this->pmc_location_model->get_mpcb_zone_list();
	$this->load->model('pmc_model/pmc_ward_model');
	$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
	$this->load->model('pmc_model/pmc_location_model');
	$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
	$this->load->model('category/category_model');
	$data['category_groups']=$this->category_model->get_records_category_master();

	$this->load->model('division/pmc_division_model');
	$data['division_records'] =$this->pmc_division_model->get_records();
	$this->load->model('division/pmc_division_model');
	$data['pmc_divison_records']=$this->pmc_division_model->get_records();
	$this->load->model('pmc_model/pmc_area_model');
	$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();



		$this->load->model('report_model/report_model');
		$data['print_company_name']=$this->report_model->get_company_details_print();
		
		$this->load->model('pmc_model/pmc_beds');
        	$data['pmc_occupier_bed_details']=$this->pmc_beds->get_pmc_occupier_bed_details();
		$data['pmc_dis_occupier_bed_details']=$this->pmc_beds->get_dis_pmc_occupier_bed_details();
		$this->load->model('pmc_model/pmc_area_model');
		$data['area_records'] =$this->pmc_area_model->get_records();        
		$this->load->view('prints/print_pmc_beds_count.php', $data);
	}

	function export_pmc_beds_count() 
	{
		$data['log_id']='';
		$data['division_id']=$this->input->post('division_id');
		$data['occu_ward']=$this->input->post('occu_ward');	
		$data['mpcb_zone']=$this->input->post('mpcb_zone');
		$data['zone']=$this->input->post('zone_id');
		$data['category_group'] =$this->input->post('category_group');
		$data['city']=$this->input->post('city_id');
		$data['occu_location_id']=$this->input->post('occu_location_id');
		$data['undertaking']=$this->input->post('undertaking');
		$this->load->model('pmc_model/pmc_location_model');
	$data['zone_records'] =$this->pmc_location_model->get_zone_records();
	$data['mpcb_zone_list']=$this->pmc_location_model->get_mpcb_zone_list();
	$this->load->model('pmc_model/pmc_ward_model');
	$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
	$this->load->model('pmc_model/pmc_location_model');
	$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
	$this->load->model('category/category_model');
	$data['category_groups']=$this->category_model->get_records_category_master();

	$this->load->model('division/pmc_division_model');
	$data['division_records'] =$this->pmc_division_model->get_records();
	$this->load->model('division/pmc_division_model');
	$data['pmc_divison_records']=$this->pmc_division_model->get_records();
	$this->load->model('pmc_model/pmc_area_model');
	$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();



		$this->load->model('report_model/report_model');
		$data['print_company_name']=$this->report_model->get_company_details_print();
		
		$this->load->model('pmc_model/pmc_beds');
        $data['pmc_occupier_bed_details']=$this->pmc_beds->get_pmc_occupier_bed_details();
		$data['pmc_dis_occupier_bed_details']=$this->pmc_beds->get_dis_pmc_occupier_bed_details();
		$this->load->model('pmc_model/pmc_area_model');
		$data['area_records'] =$this->pmc_area_model->get_records();
        $data['title'] = " Summary Of Occupiers' Beds Count ";
		$this->load->view('excel_reports/export_pmc_beds_count', $data);
	}

    function view_pmc_beds_statistics()
    {
        $data['title'] = "Statistics of Hospitals and Beds ";
    	$data['log_id']='';
        $data['from']=date('Y-m-d');
        $data['area_id']='';
        $data['category_id']='';
		//total record
		$data['total_rec']='';
        $this->load->model('category/category_model');
        $data['category_records']=$this->category_model->get_records();
		$data['area_records'] ='';
		$data['total_rec'] ='';

		$data['city'] ="";
		$data['occu_location_id']="";
		$data['mpcb_zone']="";
		$data['occu_ward']="";
		$data['occu_area']="";
		$data['division_id']="";
		$data['category_group'] ="";
		$data['undertaking'] ="";
		$this->load->model('pmc_model/pmc_location_model');
	$data['zone_records'] =$this->pmc_location_model->get_zone_records();
	$data['mpcb_zone_list']=$this->pmc_location_model->get_mpcb_zone_list();
	$this->load->model('pmc_model/pmc_ward_model');
	$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
	$this->load->model('pmc_model/pmc_location_model');
	$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
	$this->load->model('category/category_model');
	$data['category_groups']=$this->category_model->get_records_category_master();

	$this->load->model('division/pmc_division_model');
	$data['division_records'] =$this->pmc_division_model->get_records();
	$this->load->model('division/pmc_division_model');
	$data['pmc_divison_records']=$this->pmc_division_model->get_records();
	$this->load->model('pmc_model/pmc_area_model');
	$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();


        $this->load->model('pmc_model/pmc_area_model');
        $data['area_records']=$this->pmc_area_model->get_records();
        $data['main_content']='reports/occupier_listing/view_pmc_occupier_beds_statistics';
        $this->load->view('includes/template',$data);
    }
    
    function get_pmc_beds_statistics()
    {
         $data['title'] = "Statistics of Hospitals and Beds ";
    	$data['log_id']='';
        $data['from']=$this->input->post('from');

        $data['area_id']=$this->input->post('area_id');     
        $data['category_id']=$this->input->post('category_id');
		$data['division_id']=$this->input->post('division_id');
		$data['occu_ward']=$this->input->post('occu_ward');	
		$data['mpcb_zone']=$this->input->post('mpcb_zone');
		$data['zone']=$this->input->post('zone_id');
		$data['category_group'] =$this->input->post('category_group');
		$data['city']=$this->input->post('city_id');
		$data['occu_location_id']=$this->input->post('occu_location_id');
		$data['undertaking']=$this->input->post('undertaking');
	


	$this->load->model('pmc_model/pmc_location_model');
	$data['zone_records'] =$this->pmc_location_model->get_zone_records();
	$data['mpcb_zone_list']=$this->pmc_location_model->get_mpcb_zone_list();
	$this->load->model('pmc_model/pmc_ward_model');
	$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
	$this->load->model('pmc_model/pmc_location_model');
	$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
	$this->load->model('category/category_model');
	$data['category_groups']=$this->category_model->get_records_category_master();

	$this->load->model('division/pmc_division_model');
	$data['division_records'] =$this->pmc_division_model->get_records();
	$this->load->model('division/pmc_division_model');
	$data['pmc_divison_records']=$this->pmc_division_model->get_records();
	$this->load->model('pmc_model/pmc_area_model');
	$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();

        $this->load->model('category/category_model');
        $data['category_records']=$this->category_model->get_records();
        $this->load->model('pmc_model/pmc_area_model');
        $data['area_records']=$this->pmc_area_model->get_records();
        $this->load->model('pmc_model/pmc_beds');
        $data['bed_rec']=$this->pmc_beds->get_pmc_bed_records($data['from']);
        $this->load->model('pmc_model/pmc_beds');
        $data['area_rec']=$this->pmc_beds->get_pmc_beds_details_records($data['from']);
        //total record
        $data['total_rec']=$this->pmc_beds->get_pmc_beds_details_total_records($data['from']);
        $data['main_content']='reports/occupier_listing/view_pmc_occupier_beds_statistics';
        $this->load->view('includes/template',$data);
    }
	function export_pmc_occupier_bed_statistics()
    {
        $data['title'] = "Statistics of Hospitals and Beds ";
    	$data['log_id']='';
        $data['from']=$this->input->post('from');
        $data['area_id']=$this->input->post('area_id');     
        $data['category_id']=$this->input->post('category_id');
		$data['division_id']=$this->input->post('division_id');
		$data['occu_ward']=$this->input->post('occu_ward');	
		$data['mpcb_zone']=$this->input->post('mpcb_zone');
		$data['zone']=$this->input->post('zone_id');
		$data['category_group'] =$this->input->post('category_group');
		$data['city']=$this->input->post('city_id');
		$data['occu_location_id']=$this->input->post('occu_location_id');
		$data['undertaking']=$this->input->post('undertaking');
	


	$this->load->model('pmc_model/pmc_location_model');
	$data['zone_records'] =$this->pmc_location_model->get_zone_records();
	$data['mpcb_zone_list']=$this->pmc_location_model->get_mpcb_zone_list();
	$this->load->model('pmc_model/pmc_ward_model');
	$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
	$this->load->model('pmc_model/pmc_location_model');
	$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
	$this->load->model('category/category_model');
	$data['category_groups']=$this->category_model->get_records_category_master();

	$this->load->model('division/pmc_division_model');
	$data['division_records'] =$this->pmc_division_model->get_records();
	$this->load->model('division/pmc_division_model');
	$data['pmc_divison_records']=$this->pmc_division_model->get_records();
	$this->load->model('pmc_model/pmc_area_model');
	$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();

        $this->load->model('category/category_model');
        $data['category_records']=$this->category_model->get_records();
        $this->load->model('pmc_model/pmc_area_model');
        $data['area_records']=$this->pmc_area_model->get_records();
        $this->load->model('pmc_model/pmc_beds');
        $data['bed_rec']=$this->pmc_beds->get_pmc_bed_records($data['from']);
        $this->load->model('pmc_model/pmc_beds');
        $data['area_rec']=$this->pmc_beds->get_pmc_beds_details_records($data['from']);
        //total record
        $data['total_rec']=$this->pmc_beds->get_pmc_beds_details_total_records($data['from']);
		$this->load->view('excel_reports/export_pmc_occupier_beds_statistics', $data);
    }
    function export_pmc_bed_statistics()
    {
        $data['title'] = "Statistics of Hospitals and Beds ";
    	$data['log_id']='';
        $data['from']=$this->input->post('from');
        $data['area_id']=$this->input->post('area_id'); 
        $data['category_id']=$this->input->post('category_id');

        $this->load->model('category/category_model');
        $data['category_records']=$this->category_model->get_records();

        $this->load->model('pmc_model/pmc_area_model');
        $data['area_records']=$this->pmc_area_model->get_records();
        $this->load->model('pmc_model/pmc_beds');
        $data['bed_rec']=$this->pmc_beds->get_pmc_bed_records($data['from']);
        $this->load->model('pmc_model/pmc_beds');
        $data['area_rec']=$this->pmc_beds->get_pmc_beds_details_records($data['from']);
		$this->load->view('excel_reports/export_pmc_beds_statistics', $data);
    }

    /* indivial occu data */
    
    function view_individual_occu_data() {
        $this->load->model('occupier/Occupier_model');
        $data['occu_records'] = $this->Occupier_model->get_occu_records();
        $data['main_content'] = 'reports/occupier_listing/individual_occu_data';
        $this->load->view('includes/template',$data);
    }

    function get_individual_occu_data() {
        $this->load->model('occupier/Occupier_model');
		$data['occupier_id ']=$this->input->post('occupier_id ');
        $data['occu_details'] = $this->Occupier_model->get_occu_details();
        $data['main_content'] = 'reports/occupier_listing/individual_occu_data_detail';
        $this->load->view('includes/template',$data);
    }


}?>

