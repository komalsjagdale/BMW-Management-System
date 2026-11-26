<?php
date_default_timezone_set('Asia/Kolkata');
defined('BASEPATH') OR exit('No direct script access allowed');

	class Setup extends CI_Controller {
	
	public function __construct() {
         parent::__construct();
       	 $this->is_logged_in();
    }
	
	/*------------------------------- Access Control starts ----------------------------*/
	
	
	function delete_record() {
		$this->load->model('setup/Setup_model');
		$result = $this->Setup_model->delete_record();
	    echo $result;
	}
    
	function delete_record2() {
		$this->load->model('setup/Setup_model');
		$result = $this->Setup_model->delete_record2();
	    echo $result;
	}
    
    function delete_record3() {
        $this->load->model('setup/Setup_model');
        $result = $this->Setup_model->delete_record3();
        echo $result;
    }
    
	function delete_record5() {
		$this->load->model('setup/Setup_model');
		$result = $this->Setup_model->delete_record5();
	    echo $result;
	}
	function update_record() {
		$this->load->model('setup/Setup_model');
		$result = $this->Setup_model->update_record();
	    echo $result;
	}
	function update_mulrecord() {
		$this->load->model('setup/Setup_model');
		$result = $this->Setup_model->update_mulrecord();
	    echo $result;
	}
	function delete_bag_stock()
	{
		$this->load->model('setup/Setup_model');
		$result = $this->Setup_model->delete_bag_stock();
	    echo true;	
	}
	function cancel_record() {
		$this->load->model('setup/Setup_model');
		$result = $this->Setup_model->cancel_record();
	    echo true;	
	}
	
	function cancel_voucher_record() {
		$this->load->model('setup/Setup_model');
		$result = $this->Setup_model->cancel_voucher_record();
	    echo true;	
	}
	
	function approve_record()
	{
		$this->load->model('setup/Setup_model');
		$result = $this->Setup_model->approve_record();
	    echo true;
	}
	function reject_record()
	{
		$this->load->model('setup/Setup_model');
		$result = $this->Setup_model->reject_record();
	    echo $result;
	}
	
    function cancel_delete_barcode() {
        $this->load->model('setup/Setup_model');
        $result = $this->Setup_model->cancel_delete_barcode();
        echo true;
    }
    function cancel_delete_bag_purchase()
    {
        $this->load->model('setup/Setup_model');
        $result = $this->Setup_model->cancel_delete_bag_purchase();
        echo true;
    }
    function cancel_record2() {
        $this->load->model('setup/Setup_model');
        $result = $this->Setup_model->cancel_record2();
        echo $result;
    }
	
	/* ------ Profile Starts ------ */
	
	function profile() {
		$data['msg']="";
		$user_id=$this->session->userdata('user_id');
		$this->load->model('admin/Access_control');
		$data['user'] =$this->Access_control->get_user_by_id($user_id);
		$data['records'] =$this->Access_control->get_group_name();
		$data['main_content'] = 'login/profile';
		$this->load->view('includes/template', $data);
	}
	
	
	
	/* ------ Profile Ends ------ */
	
	
	
	
	////////////////******* Create Group *********//////////////////////
	
	
	
	
	////////////////******* Log Out *********//////////////////////
	function is_logged_in() {
		$is_logged_in = $this->session->userdata('is_logged_in');
		if(!isset($is_logged_in) || $is_logged_in != true) {
			echo "You don\'t have permission to access this page. <a href='".base_url()."index.php/login'>Login</a>";	
			die();
			//$this->load->view('login/login_form');
		}		
	}
	/*-------------------------------- Access Control ends -----------------------------*/
}
