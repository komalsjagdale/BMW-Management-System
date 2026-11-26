<?php

class registration extends CI_Controller {
	
	
	
/////////////////////////////////////////////////////////////////////////////////////////////////////

function registration_form()
{
	$data['main_content'] = 'registration/form';
	$this->load->view('includes/template', $data);
	
}
   
function add_record_controller()
	{
  		$this->load->model('models/registration_model');
		$insert_id=$this->registration_model->add_record_model();
        
        if($insert_id!='')
        {
        	$this->session->set_flashdata('success', 'Record Successfully Saved');
			redirect('Registration/form.html');
        }
		else
		{
			$this->session->set_flashdata('warning', 'Duplicate Record');
			redirect('Registration/form.html');
		}	

	}	
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

}
?>

