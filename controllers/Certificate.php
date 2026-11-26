<?php date_default_timezone_set('Asia/Kolkata'); ?>
<?php
	class Certificate extends CI_Controller {

		
	function view_certificate() //used in select_edit_occupier
	{
		$certificate_id=$this->uri->segment('3');
	   	$this->load->model('company/company_model');
       		$data['company_records']= $this->company_model->get_company_records();
	   	foreach($data['company_records'] as $row)
		{
			$unique_code=$row->state_code.$row->operator_code;
		}
		$this->load->model('occupier/occupier_model');
		$data['records']= $this->occupier_model->get_certificate_history_records($certificate_id);
	   	foreach($data['records'] as $row)
		{
			$occupier_id=$row->occupier_id;
		}

		$data['child_records']= $this->occupier_model->get_child_data($occupier_id);

	    	//if($unique_code=='MH04')  // aurangabad
       		//	$this->load->view('occupier/certificate_aes',$data);
		//else
		$this->load->view('occupier/certificate',$data);
	}
	function HCE_registration() //used in select_edit_occupier
	{
		$data['title'] = "BMW Registration (Add)";
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();

		$this->load->model('division/pmc_division_model');
		$data['division_records'] =$this->pmc_division_model->get_records();
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_area_model');
		$data['area_records'] =$this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_type_of_estb_model');
		$data['pmc_type_of_estb_records'] =$this->pmc_type_of_estb_model->get_records_sort_by_order();
        	$this->load->model('medical/pmc_medical_model');
        	$data['qualification_records']=$this->pmc_medical_model->get_records();
        	$data['medical_records']=$this->pmc_medical_model->get_records_medical();
		$this->load->model('pmc_model/routes_model');
		$data['routes_records'] =$this->routes_model->get_records();
		$this->load->model('occupier/occupier_model');
		$value1 =$this->occupier_model->get_occupier_reg_no();
		$strLen = strlen($value1);
		$value  = (((int) $value1) + 1);
		$data['cust_reg_no'] = str_pad($value, $strLen, '0', STR_PAD_LEFT);
		$this->load->model('category/category_model');
		$data['category_records']=$this->category_model->get_records_sort_by_order();
		$data['zone_list']=$this->category_model->get_zone_list();
		$this->load->model('division/pmc_division_model');
		$data['pmc_divison_records']=$this->pmc_division_model->get_records();

		$this->load->model('pmc_model/pmc_area_model');
		$data['time'] =$this->pmc_area_model->get_time();	//Working time

		$this->load->model('occupier/occupier_model');
	 	$temp_cust_code = $this->occupier_model->get_cust_code();
	 	$cust_code = generate_cust_code($temp_cust_code);
		$data['cust_no']= $cust_code;

		$this->load->model('occupier/occupier_model');
		$data['occu_parent']=$this->occupier_model->get_occu_parent_records();

		$data['main_content'] = 'occupier/direct_add_bmw_register';
		$this->load->view('includes/direct_template', $data);
	}
	
	function direct_add_occupier()
	{
		$data['title'] = "BMW Registration (Add)";
		$this->load->model('occupier/occupier_model');
		$insert_id = $this->occupier_model->direct_add_occupier_record();

		$data['edit_occupier_id']= $insert_id;
		try{
			$this->load->model('medical/incharge_qual_model');
			$this->incharge_qual_model->add_occupier_incharge_certificates($insert_id);
			$this->load->model('medical/incharge_certi_model');
			$this->incharge_certi_model->add_occupier_incharge_certificates($insert_id);
		}
		catch(Exception $e)
		{
			echo $e;
		}
		if($insert_id!='')
		{
			$this->session->set_flashdata('success','Record Successfully Saved');
			redirect('certificate/HCE_registration');
		}
		else 
		{
			$this->session->set_flashdata('error','Record Not Saved');
			redirect('certificate/HCE_registration');
		}
	}
}?>

