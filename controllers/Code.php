<?php
date_default_timezone_set('Asia/Kolkata');
defined('BASEPATH') OR exit('No direct script access allowed');

    class Code extends CI_Controller {
    
    function __construct() {
         parent::__construct();
         $this->is_logged_in();
    }   
    
    function code() {
        $data['main_content'] = 'code/code';
        $this->load->view('includes/template', $data);  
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
    
    
    
    
}?>
