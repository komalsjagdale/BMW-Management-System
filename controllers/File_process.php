<?php date_default_timezone_set('Asia/Kolkata');

    class File_process extends CI_Controller {

        function __construct() {
        parent::__construct();
        $this->is_logged_in();
    	}

    	function is_logged_in() {
        $is_logged_in = $this->session->userdata('is_logged_in');
        if(!isset($is_logged_in) || $is_logged_in != true) {
            echo 'You don\'t have permission to access this page. <a href="../login">Login</a>';
           // redirect('login/');
            die();
    	    }
	    }

		function file_upload() {
		$data['title'] = "Process Waste Collection Files";
		$data['msg'] ="";
		$data['main_content'] = 'waste_collection/view_file_upload';
		$this->load->view('includes/template', $data);
		}
            /*
		function process_file()	{
		$data['title'] = "Process Waste Collection Files";
		$allowedExts = array("csv", "csvp","xlsx");
		$temp = explode(".", $_FILES["file"]["name"]);
		$extension = end($temp);
		if (($_FILES["file"]["size"] < 2000000)
		&& in_array($extension, $allowedExts)) {
			if ($_FILES["file"]["error"] > 0) {
				    echo "Return Code: " . $_FILES["file"]["error"] . "<br>";
		    	}
			else {
					move_uploaded_file($_FILES["file"]["tmp_name"], "/var/www/html/uploads/" . $_FILES["file"]["name"]);
					$upfilename="uploads/" . $_FILES["file"]["name"];
					/* for direct csv files use below line */
					//$processed="/opt/uploads/" . $_FILES["file"]["name"];
			       /* for xlsx files use below line 
				   $processed=exec("/usr/sbin/convert_to_csv '$upfilename'");*/
					//Copy /usr/sbin/convert_to_csv to server and create directory /opt/upload with 777 permission
/*  				}

			//$data['processed']=$processed;
			//$data['collection_date']= $_POST['collection_date'];
/*		    $data['main_content'] = 'waste_collection/show_uploaded_barcodes';
			$this->load->view('includes/template', $data);

            $user_se_id=$this->session->userdata('user_id');
            $session_id=$this->session->userdata('session_id');
            $ci = get_instance();
            $ci->load->helper('log');
            add_record($user_se_id,$session_id,'daily_waste_collection','Process Waste Collection Files',"File Name :".$_FILES["file"]["name"] ,'Daily Waste collection Excel File Is Processed','');
  		}

		else {
			$data['msg'] = "Invalied File Type  :"." ".$_FILES["file"]["name"].'<br>'.
							"OR Invalied File Size :"." ".$_FILES["file"]["size"]."KB";

			$data['main_content'] = 'waste_collection/view_file_upload';
			$this->load->view('includes/template', $data);
		}
	}
    */

    function process_file() 
    {
        //error_reporting(1);     
        $allowedExts = array("csv", "xls","xlsx");
        $temp = explode(".", $_FILES["file"]["name"]);
        $extension = end($temp);
        if (($_FILES["file"]["size"] < 2000000) && in_array($extension, $allowedExts)) {
		if ($_FILES["file"]["error"] > 0) {
		echo "Return Code: " . $_FILES["file"]["error"] . "<br>";
        }
        else 
        {
		// $_FILES["student_scan_upload"]["tmp_name"];                
		move_uploaded_file($_FILES["file"]["tmp_name"], "/home/webadmin/chiplunbmw/BMW/uploads/" . $_FILES["file"]["name"]);           
		$processed="uploads/" . $_FILES["file"]["name"];                
		/* for direct csv files use below line
		$processed="uploads/" . $_FILES["file"]["name"];
		/* for xlsx files use below line
		$processed=exec("/usr/sbin/convert_to_txt '$upfilename'");
		//   echo "hi";
		//  echo $processed;
		//exit;
		//Copy /usr/sbin/convert_to_csv to server and create directory /opt/upload with 777 permission*/
		}
		$data['processed']=$processed;  
		    
		$data['main_content'] = 'waste_collection/show_uploaded_barcodes';
		$this->load->view('includes/template', $data);

		$user_se_id=$this->session->userdata('session_id');			
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($user_se_id,1,$page_name[1],'daily_waste_collection','CollectionID',$processed);	
        }
        else {
            $data['msg'] = "Invalied File Type  :"." ".$_FILES["file"]["name"].'<br>'.

                            "OR Invalied File Size :"." ".$_FILES["file"]["size"]."KB";

            $data['main_content'] = 'waste_collection/view_file_upload';
            $this->load->view('includes/template', $data);
        }
    }
    

    	function print_process_file() {

  			if(!empty($_POST['barcode_name1'])) {
    			    	
    			    $data['barcode1']= $_POST['barcode_name1'];
    			    $data['status1'] = $_POST['status1'];
    				$data['remark1'] = $_POST['msg1'];
    			    $data['date1'] = $_POST['date1'];
    				$data['time1'] = $_POST['time1'];
    				$data['occ_id1'] = $_POST['occ_id1'];
    				$data['weight1'] = $_POST['weight1'];
    				$data['machine1'] = $_POST['machin1'];
    			}
			else {
    			    $data['barcode1']= "";
    			    $data['status1'] = "";
    			    $data['remark1'] = "";
    			    $data['date1'] ="";
    				$data['time1'] = "";
    				$data['occ_id1'] = "";
    				$data['weight1'] = "";
    				$data['machine1'] = "";
    			}
   			if(!empty($_POST['barcode_name2'])) {
    			 
				    $data['barcode2']= $_POST['barcode_name2'];
    			    $data['status2'] = $_POST['status2'];
    			    $data['remark2'] = $_POST['msg2'];
    			    $data['date2'] = $_POST['date2'];
    				$data['time2'] = $_POST['time2'];
    				$data['occ_id2'] = $_POST['occ_id2'];
    				$data['weight2'] = $_POST['weight2'];
    				$data['machine2'] = $_POST['machin2'];
    			}
    			else {

    			    $data['barcode2']= "";
    				$data['status2'] = "";
    			    $data['remark2'] = "";
    				$data['date2'] = "";
    				$data['time2'] = "";
    				$data['occ_id2'] = "";
    				$data['weight2'] ="";
    				$data['machine2'] = "";
    			}

    			if(!empty($_POST['msg'])) {
    			    $data['msg']= $_POST['msg'];
    			}

    			else {
    			    $data['msg']= "";
    			}

    			$this->load->view('prints/print_process_file_barcode', $data);
    	}

        function outward_barcode_file() {
            $data['title'] = "Process Outward Collection Files";
            $data['msg'] ="";
            $data['main_content'] = 'waste_collection/outward_collection_file_upload';
            $this->load->view('includes/template', $data);
        }

        function process_outward_barcode_file() {
            $data['title'] = "Process Outward Collection Files";
            $allowedExts = array("csv", "csvp","xlsx");
            $temp = explode(".", $_FILES["file"]["name"]);
            $extension = end($temp);
            if (($_FILES["file"]["size"] < 2000000)
            && in_array($extension, $allowedExts)) {
                	
                if ($_FILES["file"]["error"] > 0) {
                        echo "Return Code: " . $_FILES["file"]["error"] . "<br>";
                    }
                
                else {
						move_uploaded_file($_FILES["file"]["tmp_name"], "/opt/uploads/" . $_FILES["file"]["name"]);
                        $upfilename="/opt/uploads/" . $_FILES["file"]["name"];
                        /* for direct csv files use below line */
                        //$processed="/opt/uploads/" . $_FILES["file"]["name"];
                       /* for xlsx files use below line */
                       $processed=exec("/usr/sbin/convert_to_csv '$upfilename'");
                        //Copy /usr/sbin/convert_to_csv to server and create directory /opt/upload with 777 permission
                    }

                $data['processed']=$processed;
                //$data['outward_date']= $_POST['collection_date'];
                //$data['outward_time']= $_POST['collection_date'];
                $data['main_content'] = 'waste_collection/show_outward_barcodes';
                $this->load->view('includes/template', $data);
            }

            else {
                $data['msg'] = "Invalied File Type  :"." ".$_FILES["file"]["name"].'<br>'.
                                "OR Invalied File Size :"." ".$_FILES["file"]["size"]."KB";
                $data['main_content'] = 'waste_collection/view_file_upload';
                $this->load->view('includes/template', $data);
            }

        }

}

?>

