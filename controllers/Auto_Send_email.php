<?php date_default_timezone_set('Asia/Kolkata'); ?>
<?php
	class Auto_Send_email extends CI_Controller {

	function email_yearly_invoice_for_jalna() 
	{	         
			$mailSentcnt=0;  
           		$this->load->helper('mybagopeningbalance');
			$this->load->helper('myopeningbalance');
			$this->load->helper('menu_helper');

			$from_email = $this->input->post('from_email');
			$this->load->model('setup/setup_model');
			$data['config']=$this->setup_model->get_email_config_records_by_id($from_email);
			$port='';$username='';$password='';$host='';
			foreach ($data['config'] as $key) {
			    $port = $key->smtp_port;
			    $username = $key->user_name;
			    $password = $key->password;
			    $host     = $key->smtp_host_name;
			    $smtp_secure=$key->smtp_secure;
			}
			
			$this->load->model('company/Company_model');
			$data['company']=$this->Company_model->get_company_records();
			
			foreach($data['company'] as $row)
			{							
				$company_name = $row->company_name;			
				$company_header = $row->company_header;		
				$company_footer = $row->company_footer;					
				$invoice_ref_no = $row->invoice_ref_no;
				$company_logo = $row->logo;
				$company_add1 = $row->company_add1;
				$company_add2 = $row->company_add2;
				$company_city = $row->company_city;
				$company_pin = $row->company_pin;
				$company_state = $row->company_state;
				$company_website = $row->company_website;
				$company_email = $row->company_email;
				$company_gst_no =$row->gst_number;
				$company_pan_no = $row->pan_number;
				$company_address = $row->company_add1.' '.$row->company_add2;
				$unique_code=$row->state_code.$row->operator_code;			
			} 
			
			$this->load->model('invoices/Invoices_model');	
			$data['records']=$this->Invoices_model->get_invoice_list_jalna();
				
			foreach($data['records'] as $r) 
			{				
				$invoice_id = $r->InvoiceID;
				$InvoiceCode = $r->InvoiceCode;
				$this->load->model('invoices/Invoices_model');		
				$sentcount=$this->Invoices_model->check_emailsent_count($InvoiceCode);
				if($sentcount==0)
				{
				$data['bill_records']=$this->Invoices_model->email_yearly_invoice($invoice_id);
					
				foreach($data['bill_records'] as $row) 
				{
				       $occupier_id=$row->occupier_id;
					$email = $row->occu_email;
					$InvoiceCode = $row->InvoiceCode;
					$InvoiceDate = date('d-M-Y',strtotime($row->InvoiceDate));
					$cust_code = $row->cust_code;
					$occu_name = $row->occu_name;
					
					$occu_info = '['.$row->cust_code.']'.' '.$occu_name;
					
					$address = $row->occu_add1.$row->occu_add2."<br>".$row->occu_add3.' '.$row->occu_add4." - ".$row->occu_pin;
					
					$from = date('d-m-Y',strtotime($row->FromDate));
					$to = date('d-m-Y',strtotime($row->ToDate));
					$start_ts = strtotime($row->FromDate);
					$end_ts = strtotime($row->ToDate);
					$diff = $end_ts - $start_ts;
					$days= (round($diff / 86400))+1;
					$inv_month_yr = date('M-Y',strtotime($row->FromDate));
					$due_date = date('M',strtotime($row->FromDate));
					
					$category_name=get_category_name($row->category_id);
					if($category_name=='NURSING HOME') {
						$beds = $row->BedStrength;
					}
					else {
						$beds = '-';
					} 	

					$beds = $row->BedStrength;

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
						
					
					$pending_bal = sprintf('%0.2f',$row->pending_bal);
					
					if($tot_amt+$row->pending_bal<0) {
						$net_balance=$tot_amt+$row->pending_bal;
						$net_total=sprintf('%0.2f',(-1)*($net_balance));
	 					$type = 'CR'.' '.$net_total;
					}
					else {
						$net_balance=$tot_amt+$row->pending_bal;
						$net_total=sprintf('%0.2f',$net_balance);
 						$type ='DR'.' '.$net_total;
					}
					
					if($net_balance <=0) {
						$net_total = 'Nill'; 
					}
					else {
						$net_total =convert_number_to_words($net_total); 
					}
					$hsn_code = get_hsn_code();
					if(($row->sgst_percentage != '') && ($row->cgst_percentage != '')) { $hsn_code= $hsn_code; } else { $hsn_code= "N/A"; } 
					$this->load->model('invoices/Email_format');
					echo $html=$this->Email_format->get_yearly_email_content($unique_code,$occupier_id,$cust_code,$occu_name,$InvoiceCode,$InvoiceDate,$occu_info,$address,$from,$to,$days,$category_name,$allowed_wt,$beds,$bed_rate,$total_allowed_wt,$rate,$amt,$subtotal,$cgst_percentage,$cgst_amount,$sgst_percentage,$sgst_amount,$igst_percentage,$igst_amount,$total_gst,$tot_amt,$DiscRs,$pending_bal,$type,$net_total,$company_gst_no,$company_pan_no,$company_name,$company_add1,$company_add2,$company_header,$company_logo,$company_footer,$invoice_ref_no,$hsn_code);
				        
                        include_once APPPATH.'/third_party/mpdf/mpdf.php';
			$mpdf=new mPDF('c'); 
			$mpdf->WriteHTML($html);
                        $filename = $occu_name.".pdf";                        
                        //$email = "sonamphade11@gmail.com";

                        if($email!='')
		  	{
	                $email_subject='';$email_msg='';
	                if($unique_code=='MH01') //thane
			{
				$email_subject="Envirovigil membership invoice [$InvoiceCode]";
				$email_msg= "			
					We thank you for business with Envirovigil regarding safe disposal of biomedical waste
					generated in your healthcare clinic. Our association with you has been fruitful in the
					past several years, and we wish to continue the same in the coming years. Valuable
					patrons like you will always motivate us to perform better and excel in our field. With
					growing years, we have established ourselves as one of the strongest contenders in
					the industry. It has been an endeavour to satisfy our esteemed customers.
					Please find your attached invoice for membership bill period $from to $to for Rs.$net_balance/-
					. We appreciate your prompt payment. Please make payment before due date $due_date 30.
					";
			}
			else if($unique_code=='MH04') //aurangabad
			{
				$email_subject="Invoice for " .$inv_month_yr. " for " .$cust_code;
				$email_msg= "Your Invoice for Collection, Transportation, Treatment and Disposal of BMW 
				for the period ".$from." To ".$to. 'has been generated. 
				Please pay within 5 days from getting invoice.<br><br><br>
				For online transaction and Cheque our bank details as follows..<br>
				Account Name - Atul Environment Services<br>
				Account No -910020035355090<br>
				IFS Code - UTIB0000750<br>
				Bank - Axis Bank Ltd.<br>
				Branch - Cidco, Aurangabad<br>
				If you done transaction by online please resend us reference number  or 
				transaction number for our reference.<br>';
			}
			else {
				$email_subject="Invoice for " .$inv_month_yr. " for " .$cust_code;
				$email_msg= "Your Invoice for Collection, Transportation, Treatment and Disposal of BMW for the period ".$from." To ".$to. 'has been generated. Please pay within 5 days from getting invoice.<br>';
			}
			$message = "Dear Customer,";
                        $message .= "<br>";
                        $message .= "<br>";
                        $message .= $email_msg;
                        $message .= "<br>";
                        $message .= "Please ignore if you have already paid";
                        $message .= "<br>";
                        $message .= 'Download the attached pdf';
                        $message .= "<br>";
                        $message .= "<br>";
                        $message .= "We look forward to more opportunities to serve you.";
                        $message .= "<br>";
                        $message .= "Warm Regards,<br><br>";
                        $message .= "<b>".$company_name."</b>";
                        $message .= "<br>";
                        $message .= "<b>".$company_address."</b>";
                        $message .= "<br>";


			/////////////////////////////////////////////////////
			$config = Array(
			    'protocol' => 'smtp',
			    'smtp_host' => $host,
			    'smtp_port' => $port,
			    'smtp_timeout' => '20',
			    'smtp_user' => $username,
			    'smtp_pass' => $password,
			    'smtp_crypto'=>$smtp_secure,
			    'mailtype'  => 'html',
			    'charset'   => 'iso-8859-1'
			);
			$this->load->library('email');
			$this->email->clear(TRUE);
			$this->email->initialize($config);
			$this->email->set_newline("\r\n");
			$this->email->from($company_email, $company_name);		          									
			$this->email->to("$email");
			//$this->email->to("sonamphade11@gmail.com");
			//$this->email->to("sonamphade11@gmail.com");
			$this->email->subject("$email_subject");
			$this->email->message("$message");
			$this->email->attach($mpdf->Output('', 'S'), $filename, $occu_name, $type = 'application/pdf');
			$sent=$this->email->send();
			if($sent) 
			{
		            $this->load->model('invoices/invoices_model');
		            $hid=$this->invoices_model->put_email_records($occupier_id,$email,$InvoiceCode,$message,$attachment);
		            $mailSentcnt++;
		        }
		        else {
		            $mailSentcnt=0;   
		        }   

			if($mailSentcnt==500)
				exit;
			/////////////////////////////////////////////////////////////////
		    }  // end if					
	        } // end foreach
		}  //end if of sentcount
 	   } // end forexh loop of $records				    
	   
	} 
 	
	function email_yearly_invoice_for_parbhani() 
	{	         
			$mailSentcnt=0;  
           		$this->load->helper('mybagopeningbalance');
			$this->load->helper('myopeningbalance');
			$this->load->helper('menu_helper');

			$from_email = $this->input->post('from_email');
			$this->load->model('setup/setup_model');
			$data['config']=$this->setup_model->get_email_config_records_by_id($from_email);
			$port='';$username='';$password='';$host='';
			foreach ($data['config'] as $key) {
			    $port = $key->smtp_port;
			    $username = $key->user_name;
			    $password = $key->password;
			    $host     = $key->smtp_host_name;
			    $smtp_secure=$key->smtp_secure;
			}
			
			$this->load->model('company/Company_model');
			$data['company']=$this->Company_model->get_company_records();
			
			foreach($data['company'] as $row)
			{							
				$company_name = $row->company_name;			
				$company_header = $row->company_header;		
				$company_footer = $row->company_footer;					
				$invoice_ref_no = $row->invoice_ref_no;
				$company_logo = $row->logo;
				$company_add1 = $row->company_add1;
				$company_add2 = $row->company_add2;
				$company_city = $row->company_city;
				$company_pin = $row->company_pin;
				$company_state = $row->company_state;
				$company_website = $row->company_website;
				$company_email = $row->company_email;
				$company_gst_no =$row->gst_number;
				$company_pan_no = $row->pan_number;
				$company_address = $row->company_add1.' '.$row->company_add2;
				$unique_code=$row->state_code.$row->operator_code;			
			} 
			
			$this->load->model('invoices/Invoices_model');	
			$data['records']=$this->Invoices_model->get_invoice_list_parbhani();
				
			foreach($data['records'] as $r) 
			{				
				$invoice_id = $r->InvoiceID;
				$InvoiceCode = $r->InvoiceCode;
				$this->load->model('invoices/Invoices_model');		
				$sentcount=$this->Invoices_model->check_emailsent_count($InvoiceCode);
				if($sentcount==0)
				{
				$data['bill_records']=$this->Invoices_model->email_yearly_invoice($invoice_id);
					
				foreach($data['bill_records'] as $row) 
				{
				       $occupier_id=$row->occupier_id;
					$email = $row->occu_email;
					$InvoiceCode = $row->InvoiceCode;
					$InvoiceDate = date('d-M-Y',strtotime($row->InvoiceDate));
					$cust_code = $row->cust_code;
					$occu_name = $row->occu_name;
					
					$occu_info = '['.$row->cust_code.']'.' '.$occu_name;
					
					$address = $row->occu_add1.$row->occu_add2."<br>".$row->occu_add3.' '.$row->occu_add4." - ".$row->occu_pin;
					
					$from = date('d-m-Y',strtotime($row->FromDate));
					$to = date('d-m-Y',strtotime($row->ToDate));
					$start_ts = strtotime($row->FromDate);
					$end_ts = strtotime($row->ToDate);
					$diff = $end_ts - $start_ts;
					$days= (round($diff / 86400))+1;
					$inv_month_yr = date('M-Y',strtotime($row->FromDate));
					$due_date = date('M',strtotime($row->FromDate));
					
					$category_name=get_category_name($row->category_id);
					if($category_name=='NURSING HOME') {
						$beds = $row->BedStrength;
					}
					else {
						$beds = '-';
					} 	

					$beds = $row->BedStrength;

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
						
					
					$pending_bal = sprintf('%0.2f',$row->pending_bal);
					
					if($tot_amt+$row->pending_bal<0) {
						$net_balance=$tot_amt+$row->pending_bal;
						$net_total=sprintf('%0.2f',(-1)*($net_balance));
	 					$type = 'CR'.' '.$net_total;
					}
					else {
						$net_balance=$tot_amt+$row->pending_bal;
						$net_total=sprintf('%0.2f',$net_balance);
 						$type ='DR'.' '.$net_total;
					}
					
					if($net_balance <=0) {
						$net_total = 'Nill'; 
					}
					else {
						$net_total =convert_number_to_words($net_total); 
					}
					$hsn_code = get_hsn_code();
					if(($row->sgst_percentage != '') && ($row->cgst_percentage != '')) { $hsn_code= $hsn_code; } else { $hsn_code= "N/A"; } 
					$this->load->model('invoices/Email_format');
					echo $html=$this->Email_format->get_yearly_email_content($unique_code,$occupier_id,$cust_code,$occu_name,$InvoiceCode,$InvoiceDate,$occu_info,$address,$from,$to,$days,$category_name,$allowed_wt,$beds,$bed_rate,$total_allowed_wt,$rate,$amt,$subtotal,$cgst_percentage,$cgst_amount,$sgst_percentage,$sgst_amount,$igst_percentage,$igst_amount,$total_gst,$tot_amt,$DiscRs,$pending_bal,$type,$net_total,$company_gst_no,$company_pan_no,$company_name,$company_add1,$company_add2,$company_header,$company_logo,$company_footer,$invoice_ref_no,$hsn_code);
				        
                        include_once APPPATH.'/third_party/mpdf/mpdf.php';
			$mpdf=new mPDF('c'); 
			$mpdf->WriteHTML($html);
                        $filename = $occu_name.".pdf";                        
                        //$email = "sonamphade11@gmail.com";

                        if($email!='')
		  	{
	                $email_subject='';$email_msg='';
	                if($unique_code=='MH01') //thane
			{
				$email_subject="Envirovigil membership invoice [$InvoiceCode]";
				$email_msg= "			
					We thank you for business with Envirovigil regarding safe disposal of biomedical waste
					generated in your healthcare clinic. Our association with you has been fruitful in the
					past several years, and we wish to continue the same in the coming years. Valuable
					patrons like you will always motivate us to perform better and excel in our field. With
					growing years, we have established ourselves as one of the strongest contenders in
					the industry. It has been an endeavour to satisfy our esteemed customers.
					Please find your attached invoice for membership bill period $from to $to for Rs.$net_balance/-
					. We appreciate your prompt payment. Please make payment before due date $due_date 30.
					";
			}
			else if($unique_code=='MH04') //aurangabad
			{
				$email_subject="Invoice for " .$inv_month_yr. " for " .$cust_code;
				$email_msg= "Your Invoice for Collection, Transportation, Treatment and Disposal of BMW 
				for the period ".$from." To ".$to. 'has been generated. 
				Please pay within 5 days from getting invoice.<br><br><br>
				For online transaction and Cheque our bank details as follows..<br>
				Account Name - Atul Environment Services<br>
				Account No -910020035355090<br>
				IFS Code - UTIB0000750<br>
				Bank - Axis Bank Ltd.<br>
				Branch - Cidco, Aurangabad<br>
				If you done transaction by online please resend us reference number  or 
				transaction number for our reference.<br>';
			}
			else {
				$email_subject="Invoice for " .$inv_month_yr. " for " .$cust_code;
				$email_msg= "Your Invoice for Collection, Transportation, Treatment and Disposal of BMW for the period ".$from." To ".$to. 'has been generated. Please pay within 5 days from getting invoice.<br>';
			}
			$message = "Dear Customer,";
                        $message .= "<br>";
                        $message .= "<br>";
                        $message .= $email_msg;
                        $message .= "<br>";
                        $message .= "Please ignore if you have already paid";
                        $message .= "<br>";
                        $message .= 'Download the attached pdf';
                        $message .= "<br>";
                        $message .= "<br>";
                        $message .= "We look forward to more opportunities to serve you.";
                        $message .= "<br>";
                        $message .= "Warm Regards,<br><br>";
                        $message .= "<b>".$company_name."</b>";
                        $message .= "<br>";
                        $message .= "<b>".$company_address."</b>";
                        $message .= "<br>";


			/////////////////////////////////////////////////////
			$config = Array(
			    'protocol' => 'smtp',
			    'smtp_host' => $host,
			    'smtp_port' => $port,
			    'smtp_timeout' => '20',
			    'smtp_user' => $username,
			    'smtp_pass' => $password,
			    'smtp_crypto'=>$smtp_secure,
			    'mailtype'  => 'html',
			    'charset'   => 'iso-8859-1'
			);
			$this->load->library('email');
			$this->email->clear(TRUE);
			$this->email->initialize($config);
			$this->email->set_newline("\r\n");
			$this->email->from($company_email, $company_name);		          									
			$this->email->to("$email");
			//$this->email->to("sonamphade11@gmail.com");
			//$this->email->to("sonamphade11@gmail.com");
			$this->email->subject("$email_subject");
			$this->email->message("$message");
			$this->email->attach($mpdf->Output('', 'S'), $filename, $occu_name, $type = 'application/pdf');
			$sent=$this->email->send();
			if($sent) 
			{
		            $this->load->model('invoices/invoices_model');
		            $hid=$this->invoices_model->put_email_records($occupier_id,$email,$InvoiceCode,$message,$attachment);
		            $mailSentcnt++;
		        }
		        else {
		            $mailSentcnt=0;   
		        }   

			if($mailSentcnt==500)
				exit;
			/////////////////////////////////////////////////////////////////
		    }  // end if					
	        } // end foreach
		}  //end if of sentcount
 	   } // end forexh loop of $records				    
	   
	} 
	
	
	function email_yearly_invoice_for_hingoli() 
	{	         
			$mailSentcnt=0;  
           		$this->load->helper('mybagopeningbalance');
			$this->load->helper('myopeningbalance');
			$this->load->helper('menu_helper');

			$from_email = $this->input->post('from_email');
			$this->load->model('setup/setup_model');
			$data['config']=$this->setup_model->get_email_config_records_by_id($from_email);
			$port='';$username='';$password='';$host='';
			foreach ($data['config'] as $key) {
			    $port = $key->smtp_port;
			    $username = $key->user_name;
			    $password = $key->password;
			    $host     = $key->smtp_host_name;
			    $smtp_secure=$key->smtp_secure;
			}
			
			$this->load->model('company/Company_model');
			$data['company']=$this->Company_model->get_company_records();
			
			foreach($data['company'] as $row)
			{							
				$company_name = $row->company_name;			
				$company_header = $row->company_header;		
				$company_footer = $row->company_footer;					
				$invoice_ref_no = $row->invoice_ref_no;
				$company_logo = $row->logo;
				$company_add1 = $row->company_add1;
				$company_add2 = $row->company_add2;
				$company_city = $row->company_city;
				$company_pin = $row->company_pin;
				$company_state = $row->company_state;
				$company_website = $row->company_website;
				$company_email = $row->company_email;
				$company_gst_no =$row->gst_number;
				$company_pan_no = $row->pan_number;
				$company_address = $row->company_add1.' '.$row->company_add2;
				$unique_code=$row->state_code.$row->operator_code;			
			} 
			
			$this->load->model('invoices/Invoices_model');	
			$data['records']=$this->Invoices_model->get_invoice_list_hingoli();
				
			foreach($data['records'] as $r) 
			{				
				$invoice_id = $r->InvoiceID;
				$InvoiceCode = $r->InvoiceCode;
				$this->load->model('invoices/Invoices_model');		
				$sentcount=$this->Invoices_model->check_emailsent_count($InvoiceCode);
				if($sentcount==0)
				{
				$data['bill_records']=$this->Invoices_model->email_yearly_invoice($invoice_id);
					
				foreach($data['bill_records'] as $row) 
				{
				       $occupier_id=$row->occupier_id;
					$email = $row->occu_email;
					$InvoiceCode = $row->InvoiceCode;
					$InvoiceDate = date('d-M-Y',strtotime($row->InvoiceDate));
					$cust_code = $row->cust_code;
					$occu_name = $row->occu_name;
					
					$occu_info = '['.$row->cust_code.']'.' '.$occu_name;
					
					$address = $row->occu_add1.$row->occu_add2."<br>".$row->occu_add3.' '.$row->occu_add4." - ".$row->occu_pin;
					
					$from = date('d-m-Y',strtotime($row->FromDate));
					$to = date('d-m-Y',strtotime($row->ToDate));
					$start_ts = strtotime($row->FromDate);
					$end_ts = strtotime($row->ToDate);
					$diff = $end_ts - $start_ts;
					$days= (round($diff / 86400))+1;
					$inv_month_yr = date('M-Y',strtotime($row->FromDate));
					$due_date = date('M',strtotime($row->FromDate));
					
					$category_name=get_category_name($row->category_id);
					if($category_name=='NURSING HOME') {
						$beds = $row->BedStrength;
					}
					else {
						$beds = '-';
					} 	

					$beds = $row->BedStrength;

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
						
					
					$pending_bal = sprintf('%0.2f',$row->pending_bal);
					
					if($tot_amt+$row->pending_bal<0) {
						$net_balance=$tot_amt+$row->pending_bal;
						$net_total=sprintf('%0.2f',(-1)*($net_balance));
	 					$type = 'CR'.' '.$net_total;
					}
					else {
						$net_balance=$tot_amt+$row->pending_bal;
						$net_total=sprintf('%0.2f',$net_balance);
 						$type ='DR'.' '.$net_total;
					}
					
					if($net_balance <=0) {
						$net_total = 'Nill'; 
					}
					else {
						$net_total =convert_number_to_words($net_total); 
					}
					$hsn_code = get_hsn_code();
					if(($row->sgst_percentage != '') && ($row->cgst_percentage != '')) { $hsn_code= $hsn_code; } else { $hsn_code= "N/A"; } 
					$this->load->model('invoices/Email_format');
					echo $html=$this->Email_format->get_yearly_email_content($unique_code,$occupier_id,$cust_code,$occu_name,$InvoiceCode,$InvoiceDate,$occu_info,$address,$from,$to,$days,$category_name,$allowed_wt,$beds,$bed_rate,$total_allowed_wt,$rate,$amt,$subtotal,$cgst_percentage,$cgst_amount,$sgst_percentage,$sgst_amount,$igst_percentage,$igst_amount,$total_gst,$tot_amt,$DiscRs,$pending_bal,$type,$net_total,$company_gst_no,$company_pan_no,$company_name,$company_add1,$company_add2,$company_header,$company_logo,$company_footer,$invoice_ref_no,$hsn_code);
				        
                        include_once APPPATH.'/third_party/mpdf/mpdf.php';
			$mpdf=new mPDF('c'); 
			$mpdf->WriteHTML($html);
                        $filename = $occu_name.".pdf";                        
                        //$email = "sonamphade11@gmail.com";

                        if($email!='')
		  	{
	                $email_subject='';$email_msg='';
	                if($unique_code=='MH01') //thane
			{
				$email_subject="Envirovigil membership invoice [$InvoiceCode]";
				$email_msg= "			
					We thank you for business with Envirovigil regarding safe disposal of biomedical waste
					generated in your healthcare clinic. Our association with you has been fruitful in the
					past several years, and we wish to continue the same in the coming years. Valuable
					patrons like you will always motivate us to perform better and excel in our field. With
					growing years, we have established ourselves as one of the strongest contenders in
					the industry. It has been an endeavour to satisfy our esteemed customers.
					Please find your attached invoice for membership bill period $from to $to for Rs.$net_balance/-
					. We appreciate your prompt payment. Please make payment before due date $due_date 30.
					";
			}
			else if($unique_code=='MH04') //aurangabad
			{
				$email_subject="Invoice for " .$inv_month_yr. " for " .$cust_code;
				$email_msg= "Your Invoice for Collection, Transportation, Treatment and Disposal of BMW 
				for the period ".$from." To ".$to. 'has been generated. 
				Please pay within 5 days from getting invoice.<br><br><br>
				For online transaction and Cheque our bank details as follows..<br>
				Account Name - Atul Environment Services<br>
				Account No -910020035355090<br>
				IFS Code - UTIB0000750<br>
				Bank - Axis Bank Ltd.<br>
				Branch - Cidco, Aurangabad<br>
				If you done transaction by online please resend us reference number  or 
				transaction number for our reference.<br>';
			}
			else {
				$email_subject="Invoice for " .$inv_month_yr. " for " .$cust_code;
				$email_msg= "Your Invoice for Collection, Transportation, Treatment and Disposal of BMW for the period ".$from." To ".$to. 'has been generated. Please pay within 5 days from getting invoice.<br>';
			}
			$message = "Dear Customer,";
                        $message .= "<br>";
                        $message .= "<br>";
                        $message .= $email_msg;
                        $message .= "<br>";
                        $message .= "Please ignore if you have already paid";
                        $message .= "<br>";
                        $message .= 'Download the attached pdf';
                        $message .= "<br>";
                        $message .= "<br>";
                        $message .= "We look forward to more opportunities to serve you.";
                        $message .= "<br>";
                        $message .= "Warm Regards,<br><br>";
                        $message .= "<b>".$company_name."</b>";
                        $message .= "<br>";
                        $message .= "<b>".$company_address."</b>";
                        $message .= "<br>";


			/////////////////////////////////////////////////////
			$config = Array(
			    'protocol' => 'smtp',
			    'smtp_host' => $host,
			    'smtp_port' => $port,
			    'smtp_timeout' => '20',
			    'smtp_user' => $username,
			    'smtp_pass' => $password,
			    'smtp_crypto'=>$smtp_secure,
			    'mailtype'  => 'html',
			    'charset'   => 'iso-8859-1'
			);
			$this->load->library('email');
			$this->email->clear(TRUE);
			$this->email->initialize($config);
			$this->email->set_newline("\r\n");
			$this->email->from($company_email, $company_name);		          									
			$this->email->to("$email");
			//$this->email->to("sonamphade11@gmail.com");
			//$this->email->to("sonamphade11@gmail.com");
			$this->email->subject("$email_subject");
			$this->email->message("$message");
			$this->email->attach($mpdf->Output('', 'S'), $filename, $occu_name, $type = 'application/pdf');
			$sent=$this->email->send();
			if($sent) 
			{
		            $this->load->model('invoices/invoices_model');
		            $hid=$this->invoices_model->put_email_records($occupier_id,$email,$InvoiceCode,$message,$attachment);
		            $mailSentcnt++;
		        }
		        else {
		            $mailSentcnt=0;   
		        }   http://117.218.173.247:9090/BMW/index.php/Auto_Send_email/email_yearly_invoice_for_jalna

			if($mailSentcnt==500)
				exit;
			/////////////////////////////////////////////////////////////////
		    }  // end if					
	        } // end foreach
		}  //end if of sentcount
 	   } // end forexh loop of $records				    
	   
	} 

	
	function email_yearly_invoice_for_buldhana() 
	{	         
			$mailSentcnt=0;  
           		$this->load->helper('mybagopeningbalance');
			$this->load->helper('myopeningbalance');
			$this->load->helper('menu_helper');

			$from_email = $this->input->post('from_email');
			$this->load->model('setup/setup_model');
			$data['config']=$this->setup_model->get_email_config_records_by_id($from_email);
			$port='';$username='';$password='';$host='';
			foreach ($data['config'] as $key) {
			    $port = $key->smtp_port;
			    $username = $key->user_name;
			    $password = $key->password;
			    $host     = $key->smtp_host_name;
			    $smtp_secure=$key->smtp_secure;
			}
			
			$this->load->model('company/Company_model');
			$data['company']=$this->Company_model->get_company_records();
			
			foreach($data['company'] as $row)
			{							
				$company_name = $row->company_name;			
				$company_header = $row->company_header;		
				$company_footer = $row->company_footer;					
				$invoice_ref_no = $row->invoice_ref_no;
				$company_logo = $row->logo;
				$company_add1 = $row->company_add1;
				$company_add2 = $row->company_add2;
				$company_city = $row->company_city;
				$company_pin = $row->company_pin;
				$company_state = $row->company_state;
				$company_website = $row->company_website;
				$company_email = $row->company_email;
				$company_gst_no =$row->gst_number;
				$company_pan_no = $row->pan_number;
				$company_address = $row->company_add1.' '.$row->company_add2;
				$unique_code=$row->state_code.$row->operator_code;			
			} 
			
			$this->load->model('invoices/Invoices_model');	
			$data['records']=$this->Invoices_model->get_invoice_list_buldhana();
				
			foreach($data['records'] as $r) 
			{				
				$invoice_id = $r->InvoiceID;
				$InvoiceCode = $r->InvoiceCode;
				$this->load->model('invoices/Invoices_model');		
				$sentcount=$this->Invoices_model->check_emailsent_count($InvoiceCode);
				if($sentcount==0)
				{
				$data['bill_records']=$this->Invoices_model->email_yearly_invoice($invoice_id);
					
				foreach($data['bill_records'] as $row) 
				{
				       $occupier_id=$row->occupier_id;
					$email = $row->occu_email;
					$InvoiceCode = $row->InvoiceCode;
					$InvoiceDate = date('d-M-Y',strtotime($row->InvoiceDate));
					$cust_code = $row->cust_code;
					$occu_name = $row->occu_name;
					
					$occu_info = '['.$row->cust_code.']'.' '.$occu_name;
					
					$address = $row->occu_add1.$row->occu_add2."<br>".$row->occu_add3.' '.$row->occu_add4." - ".$row->occu_pin;
					
					$from = date('d-m-Y',strtotime($row->FromDate));
					$to = date('d-m-Y',strtotime($row->ToDate));
					$start_ts = strtotime($row->FromDate);
					$end_ts = strtotime($row->ToDate);
					$diff = $end_ts - $start_ts;
					$days= (round($diff / 86400))+1;
					$inv_month_yr = date('M-Y',strtotime($row->FromDate));
					$due_date = date('M',strtotime($row->FromDate));
					
					$category_name=get_category_name($row->category_id);
					if($category_name=='NURSING HOME') {
						$beds = $row->BedStrength;
					}
					else {
						$beds = '-';
					} 	

					$beds = $row->BedStrength;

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
						
					
					$pending_bal = sprintf('%0.2f',$row->pending_bal);
					
					if($tot_amt+$row->pending_bal<0) {
						$net_balance=$tot_amt+$row->pending_bal;
						$net_total=sprintf('%0.2f',(-1)*($net_balance));
	 					$type = 'CR'.' '.$net_total;
					}
					else {
						$net_balance=$tot_amt+$row->pending_bal;
						$net_total=sprintf('%0.2f',$net_balance);
 						$type ='DR'.' '.$net_total;
					}
					
					if($net_balance <=0) {
						$net_total = 'Nill'; 
					}
					else {
						$net_total =convert_number_to_words($net_total); 
					}
					$hsn_code = get_hsn_code();
					if(($row->sgst_percentage != '') && ($row->cgst_percentage != '')) { $hsn_code= $hsn_code; } else { $hsn_code= "N/A"; } 
					$this->load->model('invoices/Email_format');
					echo $html=$this->Email_format->get_yearly_email_content($unique_code,$occupier_id,$cust_code,$occu_name,$InvoiceCode,$InvoiceDate,$occu_info,$address,$from,$to,$days,$category_name,$allowed_wt,$beds,$bed_rate,$total_allowed_wt,$rate,$amt,$subtotal,$cgst_percentage,$cgst_amount,$sgst_percentage,$sgst_amount,$igst_percentage,$igst_amount,$total_gst,$tot_amt,$DiscRs,$pending_bal,$type,$net_total,$company_gst_no,$company_pan_no,$company_name,$company_add1,$company_add2,$company_header,$company_logo,$company_footer,$invoice_ref_no,$hsn_code);
				        
                        include_once APPPATH.'/third_party/mpdf/mpdf.php';
			$mpdf=new mPDF('c'); 
			$mpdf->WriteHTML($html);
                        $filename = $occu_name.".pdf";                        
                        //$email = "sonamphade11@gmail.com";

                        if($email!='')
		  	{
	                $email_subject='';$email_msg='';
	                if($unique_code=='MH01') //thane
			{
				$email_subject="Envirovigil membership invoice [$InvoiceCode]";
				$email_msg= "			
					We thank you for business with Envirovigil regarding safe disposal of biomedical waste
					generated in your healthcare clinic. Our association with you has been fruitful in the
					past several years, and we wish to continue the same in the coming years. Valuable
					patrons like you will always motivate us to perform better and excel in our field. With
					growing years, we have established ourselves as one of the strongest contenders in
					the industry. It has been an endeavour to satisfy our esteemed customers.
					Please find your attached invoice for membership bill period $from to $to for Rs.$net_balance/-
					. We appreciate your prompt payment. Please make payment before due date $due_date 30.
					";
			}
			else if($unique_code=='MH04') //aurangabad
			{
				$email_subject="Invoice for " .$inv_month_yr. " for " .$cust_code;
				$email_msg= "Your Invoice for Collection, Transportation, Treatment and Disposal of BMW 
				for the period ".$from." To ".$to. 'has been generated. 
				Please pay within 5 days from getting invoice.<br><br><br>
				For online transaction and Cheque our bank details as follows..<br>
				Account Name - Atul Environment Services<br>
				Account No -910020035355090<br>
				IFS Code - UTIB0000750<br>
				Bank - Axis Bank Ltd.<br>
				Branch - Cidco, Aurangabad<br>
				If you done transaction by online please resend us reference number  or 
				transaction number for our reference.<br>';
			}
			else {
				$email_subject="Invoice for " .$inv_month_yr. " for " .$cust_code;
				$email_msg= "Your Invoice for Collection, Transportation, Treatment and Disposal of BMW for the period ".$from." To ".$to. 'has been generated. Please pay within 5 days from getting invoice.<br>';
			}
			$message = "Dear Customer,";
                        $message .= "<br>";
                        $message .= "<br>";
                        $message .= $email_msg;
                        $message .= "<br>";
                        $message .= "Please ignore if you have already paid";
                        $message .= "<br>";
                        $message .= 'Download the attached pdf';
                        $message .= "<br>";
                        $message .= "<br>";
                        $message .= "We look forward to more opportunities to serve you.";
                        $message .= "<br>";
                        $message .= "Warm Regards,<br><br>";
                        $message .= "<b>".$company_name."</b>";
                        $message .= "<br>";
                        $message .= "<b>".$company_address."</b>";
                        $message .= "<br>";


			/////////////////////////////////////////////////////
			$config = Array(
			    'protocol' => 'smtp',
			    'smtp_host' => $host,
			    'smtp_port' => $port,
			    'smtp_timeout' => '20',
			    'smtp_user' => $username,
			    'smtp_pass' => $password,
			    'smtp_crypto'=>$smtp_secure,
			    'mailtype'  => 'html',
			    'charset'   => 'iso-8859-1'
			);
			$this->load->library('email');
			$this->email->clear(TRUE);
			$this->email->initialize($config);
			$this->email->set_newline("\r\n");
			$this->email->from($company_email, $company_name);		          									
			$this->email->to("$email");
			//$this->email->to("sonamphade11@gmail.com");
			//$this->email->to("sonamphade11@gmail.com");
			$this->email->subject("$email_subject");
			$this->email->message("$message");
			$this->email->attach($mpdf->Output('', 'S'), $filename, $occu_name, $type = 'application/pdf');
			$sent=$this->email->send();
			if($sent) 
			{
		            $this->load->model('invoices/invoices_model');
		            $hid=$this->invoices_model->put_email_records($occupier_id,$email,$InvoiceCode,$message,$attachment);
		            $mailSentcnt++;
		        }
		        else {
		            $mailSentcnt=0;   
		        }   

			if($mailSentcnt==500)
				exit;
			/////////////////////////////////////////////////////////////////
		    }  // end if					
	        } // end foreach
		}  //end if of sentcount
 	   } // end forexh loop of $records				    
	   
	} 
}?>

