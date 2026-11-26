<?php date_default_timezone_set('Asia/Kolkata');



     class Others extends CI_Controller

   {

    function __construct() {
             parent::__construct();
           	$this->is_logged_in();
    }
	
	function is_logged_in() {
        $is_logged_in = $this->session->userdata('is_logged_in');
        if(!isset($is_logged_in) || $is_logged_in != true)
        {
            echo 'You don\'t have permission to access this page. <a href="../login">Login</a>';
            die();
        }
    }
		
		
	function show_pending_bag_dispose()
		{
			$data['title'] = "Pending Bags To Be Disposed";
			$data['from'] = date('Y-m-d');
			$data['to'] = date('Y-m-d');
			$data['main_content'] = 'others/view_pending_bag_dispose';
			$this->load->view('ncludes/template', $data);
		}

		function get_pending_bag_dispose()
		{
			$data['title'] = "Pending Bags To Be Disposed";
			$data['from']=$this->input->post('from');
			$data['to']=$this->input->post('to');
			$this->load->model('waste_collection/waste_model');
			$data['waste_records'] =$this->waste_model->get_pending_bags_records();
			$data['main_content'] = 'others/view_pending_bag_dispose';
			$this->load->view('ncludes/template', $data);

		}

		function export_pending_bag_dispose()
		{
			$data['title'] = "Pending Bags To Be Disposed";
			$data['from']=$this->input->post('from');
			$data['to']=$this->input->post('to');
			$this->load->model('waste_collection/waste_model');
			$data['waste_records'] =$this->waste_model->get_pending_bags_records();
			$this->load->view('excel_reports/export_pending_bag_dispose', $data);
		}

		function print_pending_bag_dispose()
		{
			$data['title'] = "Pending Bags To Be Disposed";
			$data['from']=$this->input->post('from');
			$data['to']=$this->input->post('to');
			$this->load->model('waste_collection/waste_model');
			$data['waste_records'] =$this->waste_model->get_pending_bags_records();
			$this->load->view('prints/print_pending_bag_dispose', $data);

		}
		
		
		
		
///////////////////////////////////////////////////////////////////////////////////////

   }

?>

