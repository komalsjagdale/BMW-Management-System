<?php date_default_timezone_set('Asia/Kolkata');

    class Users extends CI_Controller {
        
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
                //$this->load->view('login/login_form');
            }
        }
        
        
        
        /***** validate_occupier start *****/
    
        function validate_occupier() {
            $data['main_content'] = 'users/validate_occupier';
            $this->load->view('includes/template', $data);
        }
    
        function validate_occupier_credentials() {
            
            $occupier_id = $this->input->post('occupier_id');
            $this->load->model('users/Users_model');
            $id = $this->Users_model->validate_occupier_credentials();
            if($id) {
                $this->session->set_flashdata('success','');
                redirect("users/view_occupier_account_detail?id=$occupier_id");
            }
            else {
                $this->session->set_flashdata('error', 'Invalid Username or Password...');
                redirect('users/validate_occupier');
            }
        }
        
        function view_occupier_account_detail() {
            $data['id']=$this->input->get('id');
            
            if($data['id']!='')
                $data['id']=$this->input->get('id');
            else 
                $data['id']='';
            
            //$data['main_content'] = 'users/view_occupier_account_detail';
            $this->load->view('users/view_occupier_account_detail', $data);
        }
        
        
        function view_pmc_receipt_list() {
            $this->load->model('users/Users_model');
            $data['receipt']=$this->Users_model->transport_receipt_list();
            
            $data['main_content']='users/receipt_pmc_occupier_list.php';
            $this->load->view('includes/template',$data);
        }   
        
        function get_print_direct_occupier_invoice() {
            $this->load->model('users/Users_model');
            $data['records']=$this->Users_model->get_direct_occupier_print_invoice();
            
            $data['main_content'] = 'users/yearly_invoice.php';
            $this->load->view('includes/template', $data);
        }
    
        /***** validate_occupier end *****/
    
        
    




}?>
