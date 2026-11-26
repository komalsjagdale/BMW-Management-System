<?php date_default_timezone_set('Asia/Kolkata'); ?>
<?php

	class Send_sms extends CI_Controller {

	function send_receipt_message()
	{	
		$sms_count=0;
		for ($k = 0; $k < count($_POST['receipt_id']); $k++)
    		{
        		$receipt_id = $_POST['receipt_id'][$k];               
                
		        $this->load->model('accounts/debit_note');      
		        $data['records']=$this->debit_note->get_receipt_details($receipt_id);
		            
		        foreach($data['records'] as $row) 
		        {
				$name=$row->occu_name;
				$cust_code=$row->cust_code;
				$inv_no=$row->voucher_code;
				$amount=$row->amount;
				$mobile=$row->occu_mobile;
				$mobile1=$row->occu_mobile1;
				$voucher_date=date('d-M-y',strtotime($row->voucher_date));
				$occupier_id=$row->occupier_id;
				$receipt_type=$row->receipt_type;
				$cheque_no=$row->cheque_no;
				$cheque_date=date('d-M-y',strtotime($row->cheque_date));

				if($receipt_type=='cash')
					$template_type=3;
				else
					$template_type=4;

				$this->load->model('setup/setup_model');
				$sms_msg=$this->setup_model->get_sms_template($template_type);
				$template_id=$this->setup_model->get_sms_template_id($template_type);

			 	//$sms_msg=str_replace("#occupiercode","$cust_code","$sms_msg");
			 	$sms_msg=str_replace("#amount","$amount","$sms_msg");
			 	$sms_msg=str_replace("#ondate","$voucher_date","$sms_msg");
			 	$sms_msg=str_replace("#chequeNo","$cheque_no","$sms_msg");
			 	$sms_msg=str_replace("#chequeDate","$cheque_date","$sms_msg");
			 	
			 
				 $phonenum = $mobile;
				 $message = $sms_msg;
				 $debug = true;

				 if($amount>0)
				 {
			 	 	$this->SMSSend($phonenum,$message,$debug,$occupier_id,$inv_no,$template_id);
					$sms_count++;
				 }
									
			}
		} // end of for
		echo $sms_count;
	}

	function httpRequest($url)
	{
		$args='';
        $pattern = "/http...([0-9a-zA-Z-.]*).([0-9]*).(.*)/";
    	preg_match($pattern,$url,$args);
    	$in = "";
    	$fp = fsockopen($args[1],80, $errno, $errstr, 30);
    	if (!$fp) {
      	  return("$errstr ($errno)");
    	}
    	else
    	{
	  		$args[3] = "C".$args[3];
	        $out = "GET /$args[3] HTTP/1.1\r\n";
	        $out .= "Host: $args[1]:$args[2]\r\n";
	        $out .= "User-agent: PARSHWA WEB SOLUTIONS\r\n";
	        $out .= "Accept: */*\r\n";
	        $out .= "Connection: Close\r\n\r\n";

	        fwrite($fp, $out);
	        while (!feof($fp)) {
	           $in.=fgets($fp, 128);
	        }
    	}
    	fclose($fp);
    	return($in);
	}


	
	function SMSSend($phone, $msg, $debug=true, $occu_id,$inv_no,$template_id)
	{
	      global $user,$password,$senderid,$smsurl;		 
		  
		$this->load->model('setup/setup_model');
            	$data['config1']=$this->setup_model->get_sms_config_records();
            	$user='';$password='';$senderid='';$smsurl='';$direct_use_url='';
            	foreach ($data['config1'] as $key) 
		{
		        $user = $key->user_id;
		        $senderid = $key->senderid;
		        $APIkey = $key->apikey;
		        $password = $key->password;
		        $smsurl   = $key->smsurl;
			$direct_use_url= $key->direct_use_url;
            	}
            	//https://ultronsms.com/api/mt/SendSMS?APIKey=UdHBNZDwfkCCHRGivweplA&senderid=MHMBHM&channel=Trans&DCS=0&flashsms=0&number=#to&text=#msg&route=2&peid=1301162756835008543&DLTTemplateId=#templateid
            
		// $phone="9921630221";  //sonam
		// $phone="7040452874";  //komal 
 
	        //$url= '&priority=1';
	        //$url.= '&dnd=1';
	        //$url.= '&unicode=1';

	        $smsurl=str_replace("#to","$phone","$smsurl");
	        $smsurl=str_replace("#msg",rawurlencode($msg),"$smsurl");
	        $smsurl=str_replace("#templateid",$template_id,"$smsurl");
		if($direct_use_url==1)
		  $urltouse =  $smsurl;
		else
    	        $urltouse =  $smsurl.$url;

// if (extension_loaded('curl')) {
//     echo "STEP 1: CURL Extension Loaded Successfully";
// } else {
//     echo "ERROR: CURL Extension Not Loaded";
// }

// echo "<br>";

// if (function_exists('curl_init')) {
//     echo "STEP 2: curl_init() Function Available";
// } else {
//     echo "ERROR: curl_init() Function Not Available";
// }
//$response = @file_get_contents($urltouse);

		$ch = curl_init();
	      	curl_setopt($ch, CURLOPT_URL, $urltouse);

	  	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

	  	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	  	 $response = curl_exec($ch);

      		curl_close($ch);
    

		//$sms_error=exec("/usr/bin/curl \"$urltouse\"");
		// print_r($response);
		
	       //if ($debug) { echo "Request: <br>$urltouse<br><br>"; }

	       //Open the URL to send the message
	       //  $response = $this->httpRequest($urltouse);
	        /* if ($debug) {
	           echo "Response: <br><pre>".
	           str_replace(array("<",">"),array("&lt;","&gt;"),$response).
	           "</pre><br>"; }
		  */
		  
		  $this->load->model('invoices/invoices_model');
          	  $cnt=$this->invoices_model->put_mobile_records($phone,$msg,$occu_id,$inv_no);

	     
	      return($response);
	 }
		
	function send_sms_for_yearly_invoice()
	{	
		$sms_count=0;
		$company_unique_code= $this->session->userdata('company_unique_code');
	 	for ($k = 0; $k < count($_POST['sms_checkbox']); $k++)
         	{
		    $invoice_id = $_POST['sms_checkbox'][$k];
		    $this->load->model('invoices/invoices_model');
		    $data['bill_records']=$this->invoices_model->email_yearly_invoice($invoice_id);
		    foreach($data['bill_records'] as $row)
		    {
    			$occupier_id=$row->occupier_id;
			$email = $row->occu_email;
			$occu_mobile = $row->occu_mobile;
			$InvoiceCode = $row->InvoiceCode;
			$InvoiceDate = date('d-M-Y',strtotime($row->InvoiceDate));
			$cust_code = $row->cust_code;
			$occu_name = $row->occu_name;
			$inv_no= $row->InvoiceID;
			$occu_info = '['.$row->cust_code.']'.' '.$occu_name;
			
			$address = $row->occu_add1.$row->occu_add2."<br>".$row->occu_add3.$row->occu_add4." - ".$row->occu_pin;
					
			$from = date('d-m-Y',strtotime($row->FromDate));
			$to = date('d-m-Y',strtotime($row->ToDate));
			$start_ts = strtotime($row->FromDate);
			$end_ts = strtotime($row->ToDate);
			$diff = $end_ts - $start_ts;
			$days= (round($diff / 86400))+1;
			$inv_month_yr = date('M-Y',strtotime($row->FromDate));
			
			
				$beds = '-';
			
			$allowed_wt = $row->AssuWtBedDay;	
			$bed_rate = $row->BedRate;	
			$total_allowed_wt = sprintf('%0.2f',$row->TotalAssuredWeight);	
			$rate = $row->charges;
			$amt= sprintf('%0.2f',$row->SubTotal);
			$DiscRs = $row->DiscRs;
			$subtotal = sprintf('%0.2f',$row->SubTotal);
			$cgst_percentage = $row->cgst_percentage;					
			$cgst_amount = sprintf('%0.2f',$row->cgst_amount);
			$sgst_percentage = $row->sgst_percentage;					
			$sgst_amount = sprintf('%0.2f',$row->sgst_amount);
			$igst_percentage = $row->igst_percentage;					
			$igst_amount = sprintf('%0.2f',$row->igst_amount);				 
			$total_gst = $row->cgst_amount+$row->sgst_amount+$row->igst_amount;
							
			$tot_amt= $row->GrandTotal;
				
			
			$pending_bal = sprintf('%0.2f',$row->PendingAmount);
					
					
			$net_total=sprintf("%0.2f",$row->GrandTotal);
			if($company_unique_code=='MH01')  //thane
			{
				$from_date= date('M', strtotime($from));
				$to_date= date('M', strtotime($to));
				$period= $from_date.' to '.$to_date;
			}
			else
			{
				$from_date= date('M', strtotime($from));
				$to_date= date('Y', strtotime($to));
				$period= '1st to 30th '.$from_date.' '.$to_date;
			}
			$dueMonth= date('M', strtotime($from)).' 30';
			////////////// SMS //////////////////
			 $sms_msg=$this->invoices_model->get_invoice_template(1);
			 $this->load->model('setup/setup_model');
			 $template_id=$this->setup_model->get_sms_template_id(1);

			 //$sms_msg=str_replace("#occupiercode","$cust_code","$sms_msg");
			 $sms_msg=str_replace("#finyear","$period","$sms_msg");
			 $sms_msg=str_replace("#outstanding","$net_total","$sms_msg");					 
			 $sms_msg=str_replace("#duemonth","$dueMonth","$sms_msg");
			 
			 //Dear Dr. Your payment for Envirovigil membership bill period April to March for Rs.1,50,000/- is due. Please pay before due date April 30 and oblige .
			 //$url = "http://kit19.com/ComposeSMS.aspx?username=pespl108977&password=73605&sender=Passco&to=9921630221&message=$sms_msg&priority=0&dnd=1&unicode=0";
			 $phonenum = $occu_mobile;
			 $message = $sms_msg;
			 $debug = true;
			 if($tot_amt>0)
			 {
			 	$this->SMSSend($phonenum,$message,$debug,$occupier_id,$InvoiceCode,$template_id);
				$sms_count++;
			 }
                 }   //end foreach record
            } //end for loop
			echo $sms_count;
	}
	function send_monthly_invoice_message()
	{
	 	for ($k = 0; $k < count($_POST['sms_checkbox']); $k++)
         {
            $invoice_id = $_POST['sms_checkbox'][$k];
                $this->load->model('invoices/invoices_model');
                $data['bill_records']=$this->invoices_model->email_excess_wt_invoice($invoice_id);
                    foreach($data['bill_records'] as $row)
                    {
			$occupier_id=$row->occupier_id;
			$email = $row->occu_email;
			$occu_mobile = $row->occu_mobile;
                    	$InvoiceCode = $row->InvoiceCode;
			$InvoiceDate = date('d-M-Y',strtotime($row->InvoiceDate));
			$InvoiceDateFor = date('M-Y',strtotime($row->InvoiceDate));
					$c_code = $row->cust_no;
					$occu_name = $row->occu_name;
					if($c_code!='') {
						$occu_info = '['.$c_code.']'.' '.$occu_name;
					} 
					else {
						$occu_info = $occu_name;
					}
					$address = $row->occu_add1.$row->occu_add2."<br>".$row->occu_add3.$row->occu_add4." - ".$row->occu_pin;
					
					$from = date('Y',strtotime($row->FromDate));
					$to = date('Y',strtotime($row->ToDate));
					$start_ts = strtotime($row->FromDate);
					$end_ts = strtotime($row->ToDate);
					$diff = $end_ts - $start_ts;
					$days= (round($diff / 86400))+1;
				    	$email = $row->occu_email;
					
					
					$subtotal = sprintf('%0.2f',$row->SubTotal);
					$cgst_percentage = $row->cgst_percentage;					
					$cgst_amount = sprintf('%0.2f',$row->cgst_amount);
					$sgst_percentage = $row->sgst_percentage;					
					$sgst_amount = sprintf('%0.2f',$row->sgst_amount);
					$igst_percentage = $row->igst_percentage;					
					$igst_amount = sprintf('%0.2f',$row->igst_amount);				 
					$total_gst = $row->cgst_amount+$row->sgst_amount+$row->igst_amount;
					
					$net_total= $row->GrandTotal;

					$from_date= date('M', strtotime($InvoiceDateFor));
					$to_date= date('M', strtotime($row->ToDate));

					////////////// SMS //////////////////
					 $sms_msg=$this->invoices_model->get_invoice_template(2);
					 $this->load->model('setup/setup_model');
					 $template_id=$this->setup_model->get_sms_template_id(2);

					 //$sms_msg=str_replace("#occupiercode","$cust_code","$sms_msg");
					 $sms_msg=str_replace("#finyear","$InvoiceDateFor","$sms_msg");
					 $sms_msg=str_replace("#outstanding","$net_total","$sms_msg");	
						 $phonenum = $occu_mobile;
						 $message = $sms_msg;
						 $debug = true;
						 if($net_total>0)
						 	$this->SMSSend($phonenum,$message,$debug, $occupier_id,$InvoiceCode,$template_id);
                 }   //end foreach record
            } //end for loop
			echo 1;
	}


	function send_sms_for_outstanding_list()
	{	

		$sms_count=0;
		$template_id = $this->input->post('template_id');

		$company_unique_code= $this->session->userdata('company_unique_code');
	 	for ($k = 0; $k < count($_POST['sms_checkbox']); $k++)
         	{
		    $checkbox = $_POST['sms_checkbox'][$k];
				$tmp= explode('|',$checkbox);
				$occupier_id= $tmp[0];   
				$occu_mobile= $tmp[1];
				 $net_total= sprintf("%0.2f",$tmp[2]);
				 
				 
			////////////// SMS //////////////////
		    $this->load->model('invoices/invoices_model');
			 $sms_msg=$this->invoices_model->get_invoice_template($template_id); 
			 $this->load->model('setup/setup_model');
			 $template_code=$this->setup_model->get_sms_template_id($template_id);
			 $sms_msg=str_replace("#outstanding","$net_total","$sms_msg");					 
			 $phonenum = $occu_mobile;
			 $message = $sms_msg;
			 $debug = true;
		
			 if ($net_total > 0) {
				$this->SMSSend($phonenum, $message, $debug, $occupier_id, '', $template_code);
				$sms_count++;
			}
			
            } //end for loop
			echo $sms_count;
	}
		
	function send_sms_for_registration_invoice()
	{	

		$sms_count=0;
		$template_id = $this->input->post('template_id');

		$company_unique_code= $this->session->userdata('company_unique_code');
	 	for ($k = 0; $k < count($_POST['sms_checkbox']); $k++)
         	{
		    $checkbox = $_POST['sms_checkbox'][$k];
				$tmp= explode('|',$checkbox);
				$InvoiceID= $tmp[0];   
				$occupier_id= $tmp[1];   
				$occu_mobile= $tmp[2];
				$net_total= sprintf("%0.2f",$tmp[3]);
				$InvoiceCode= $tmp[4];
				 
			////////////// SMS //////////////////
		    $this->load->model('invoices/invoices_model');
			 $sms_msg=$this->invoices_model->get_invoice_template($template_id); 
			 $this->load->model('setup/setup_model');
			 $template_code=$this->setup_model->get_sms_template_id($template_id);
			 $sms_msg=str_replace("#outstanding","$net_total","$sms_msg");					 
			 $phonenum = $occu_mobile;
			 $message = $sms_msg;
			 $debug = true;
		
			 if ($net_total > 0) {
				$this->SMSSend($phonenum, $message, $debug, $occupier_id, $InvoiceCode, $template_code);
				$sms_count++;
			}
			
            } //end for loop
			echo $sms_count;
	}

	function send_sms_for_generate_pi()
	{	

		$sms_count=0;
		$template_id = $this->input->post('template_id');

		$company_unique_code= $this->session->userdata('company_unique_code');
	 	for ($k = 0; $k < count($_POST['sms_checkbox']); $k++)
         	{
		    $checkbox = $_POST['sms_checkbox'][$k];
				$tmp= explode('|',$checkbox);
				$InvoiceID= $tmp[0];   
				$occupier_id= $tmp[1];   
				$occu_mobile= $tmp[2];
				$net_total= sprintf("%0.2f",$tmp[3]);
				$InvoiceCode= $tmp[4];
				 
			////////////// SMS //////////////////
		    $this->load->model('invoices/invoices_model');
			 $sms_msg=$this->invoices_model->get_invoice_template($template_id); 
			 $this->load->model('setup/setup_model');
			 $template_code=$this->setup_model->get_sms_template_id($template_id);
			 $sms_msg=str_replace("#outstanding","$net_total","$sms_msg");					 
			 $phonenum = $occu_mobile;
			 $message = $sms_msg;
			 $debug = true;
		
			 if ($net_total > 0) {
				$this->SMSSend($phonenum, $message, $debug, $occupier_id, $InvoiceCode, $template_code);
				$sms_count++;
			}
			
            } //end for loop
			echo $sms_count;
	}


}?>
