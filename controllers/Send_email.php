<?php date_default_timezone_set('Asia/Kolkata'); ?>
<?php
	class Send_email extends CI_Controller {

		function email_yearly_invoice() 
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
			
			foreach($data['company'] as $row) {
							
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
				
			for ($k = 0; $k < count($_POST['email_checkbox']); $k++)
			{				
				$invoice_id = $_POST['email_checkbox'][$k];
				$this->load->model('invoices/Invoices_model');		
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
					$cust_gst_number=$row->gst_number;
					$cust_pan_number=$row->pan_number;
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
					 $html=$this->Email_format->get_yearly_email_content($unique_code,$occupier_id,$cust_code,$occu_name,$InvoiceCode,$InvoiceDate,$occu_info,$address,$from,$to,$days,$category_name,$allowed_wt,$beds,$bed_rate,$total_allowed_wt,$rate,$amt,$subtotal,$cgst_percentage,$cgst_amount,$sgst_percentage,$sgst_amount,$igst_percentage,$igst_amount,$total_gst,$tot_amt,$DiscRs,$pending_bal,$type,$net_total,$company_gst_no,$company_pan_no,$company_name,$company_add1,$company_add2,$company_header,$company_logo,$company_footer,$invoice_ref_no,$hsn_code,$cust_gst_number,$cust_pan_number);
				        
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
			/*$config = array(
				'protocol' => 'smtp',
				'smtp_host' => 'smtp.gmail.com', 
				'smtp_port' => 465,
				'smtp_crypto' => 'ssl',
				'smtp_timeout' => '20',
				'smtp_user' => 'pcmcbmw@pcmcindia.gov.in',
				'smtp_pass' => 'uasjpbtnfpdsxyxo',
				'mailtype'  => 'html',
				'charset'   => 'iso-8859-1'
			);*/
			$this->load->library('email');
			$this->email->clear(TRUE);
			$this->email->initialize($config);
			$this->email->set_newline("\r\n");
			$this->email->from("pcmcbmw@pcmcindia.gov.in", "Medical Department PCMC");
			//$this->email->from($company_email, $company_name);	    									
			$this->email->to("$email");
			//$this->email->to("sonamphade11@gmail.com");
			//$this->email->to("sonamphade11@gmail.com");
			$this->email->subject("$email_subject");
			$this->email->message("$message");
			$this->email->attach($mpdf->Output('', 'S'), $filename, $occu_name, $type = 'application/pdf');
			$sent=$this->email->send();
			echo $this->email->print_debugger();
			if($sent) 
			{
		            $this->load->model('invoices/invoices_model');
		            $hid=$this->invoices_model->put_email_records($occupier_id,$email,$InvoiceCode,$message,$attachment);
		            $mailSentcnt++;
		        }
		        else {
		            $mailSentcnt=0;   
		        }   
			/////////////////////////////////////////////////////////////////
		    }  // end if					
	        } // end foreach
 	   } // end for loop				   
	   echo $mailSentcnt;
	} 
 	

	
	function email_excess_wt_invoice() 
	{	
		$mailSentcnt=0;
		$this->load->helper('mybagopeningbalance');
		$this->load->helper('myopeningbalance');
		$this->load->helper('menu');
		$from_email='';	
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
		
		foreach($data['company'] as $row) {
						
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
		
		$covid_flag = $_POST['covid_flag'];			
		for ($k = 0; $k < count($_POST['email_checkbox']); $k++)
		{	
			$html='';		
			$invoice_id = $_POST['email_checkbox'][$k];
			$this->load->model('invoices/Invoices_model');		
			$data['bill_records']=$this->Invoices_model->email_excess_wt_invoice($invoice_id);
				
			foreach($data['bill_records'] as $row) 
			{
				$InvoiceCode = $row->InvoiceCode;
				$InvoiceDate = date('d-M-Y',strtotime($row->InvoiceDate));
				$InvoiceDateFor = date('M-Y',strtotime($row->FromDate));
				$c_code = $row->cust_code;
				$occu_name = $row->occu_name;
				$occupier_id=$row->occupier_id;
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
				
				$category_name=get_category_name($row->category_id);
				
				if($category_name=='NURSING HOME') {
					$beds = $row->BedStrength;
				}
				else {
					$beds = '-';
				} 	
				$Transport= sprintf('%0.2f',$row->Transport);
				$TotalWtRecd = $row->TotalWtRecd;	
				$total_allowed_wt = sprintf('%0.2f',$row->TotalAssuredWeight);	
				$ExcessWeightRecd = $row->ExcessWeightRecd;	
				$rate = $row->ExcessRate;
				$amt= sprintf('%0.2f',$row->ExcessAmt);
				
				$subtotal = sprintf('%0.2f',$row->SubTotal);
				$cgst_percentage = $row->cgst_percentage;					
				$cgst_amount = sprintf('%0.2f',$row->cgst_amount);
				$sgst_percentage = $row->sgst_percentage;					
				$sgst_amount = sprintf('%0.2f',$row->sgst_amount);
				$igst_percentage = $row->igst_percentage;					
				$igst_amount = sprintf('%0.2f',$row->igst_amount);				 
				$total_gst = $row->cgst_amount+$row->sgst_amount+$row->igst_amount;
				
				$hsn_code = get_hsn_code();
				if(($row->sgst_percentage != '') && ($row->cgst_percentage != '')) { $hsn_code= $hsn_code; } else { $hsn_code= "N/A"; } 
				
				if($category_name=='NURSING HOME' || $category_name=='PATHOLOGICAL LAB' ) {
					$tot_amt=$row->SubTotal+(round($row->cgst_amount+$row->sgst_amount)); 
				}
				else {
					$tot_amt= $row->GrandTotal;
				}	
				
				$pending_bal = sprintf('%0.2f',$row->pending_bal);
				
				if($tot_amt+$row->pending_bal<0) {
					$net_balance=$tot_amt+$row->pending_bal;
					$net_total=sprintf('%0.2f',(-1)*($net_balance));
 					$type = 'CR'.' '.$net_total;
				}
				else {
					$net_balance=$tot_amt+$row->pending_bal;
					$net_total=sprintf('%0.2f',$net_balance);
					$type ='DR'.' '.$net_total.'(to be paid)';
				}
				
				if($net_balance <=0) {
					$net_total = 'Nill'; 
				}
				else {
					$net_total =convert_number_to_words($net_total); 
				}
					
                    		$to = $row->occu_email;
					
				$this->load->model('invoices/Email_format');
				$html=$this->Email_format->get_excessWT_email_content($unique_code,$InvoiceCode,$InvoiceDate,$occu_info,$address,$InvoiceDateFor,$category_name,$hsn_code,$TotalWtRecd,$total_allowed_wt,$ExcessWeightRecd,$rate,$amt,$subtotal,$cgst_percentage,$cgst_amount,$sgst_percentage,$sgst_amount,$igst_percentage,$igst_amount,$total_gst,$tot_amt,$pending_bal,$type,$net_total,$company_gst_no,$company_pan_no,$company_name,$company_add1,$company_add2,$company_header,$company_logo,$company_footer,$invoice_ref_no,$Transport,$covid_flag);
				
		
			 include_once APPPATH.'/third_party/mpdf/mpdf.php';
			$mpdf=new mPDF('c'); 
			$mpdf->WriteHTML($html);
                        $filename = $occu_name.".pdf";						
			/*$this->load->library('M_pdf');
			$pdf = new mpdf();
                        $this->m_pdf->pdf->WriteHTML($html);
                        $filename = $occu_name.".pdf";  */                      
                        //$email = "sonamphade11@gmail.com";
			//$email= "envirovigil2003@gmail.com";
                        
            		if($email!='')
   		        {
                        $this->load->library('My_PHPMailer');
                        $mail = new PHPMailer(true);
                        $mail->IsSMTP();
                        $mail->SMTPDebug = 0;
                        $mail->SMTPAuth = TRUE;
                        $mail->SMTPSecure = $smtp_secure;
			$mail->Port = $port;
			$mail->Username = $username;
                        $mail->Password = $password;
                        $mail->Host = $host;
                        $mail->Mailer = "smtp";
                        $mail->SetFrom($company_email, $company_name);
                        //$mail->AddReplyTo($username, $company_name);
			 $mail->AddAddress($email);
				
			if($unique_code=='MH01') //thane
			{	
				if($covid_flag==0)
				$email_subject="Envirovigil excess waste invoice [$InvoiceCode]";
				else
				$email_subject="Envirovigil Covid-19 waste invoice [$InvoiceCode]";
				$email_msg= "We thank you for business with Envirovigil regarding safe disposal of biomedical waste
				generated in your healthcare clinic. Our association with you has been fruitful in the
				past several years, and we wish to continue the same in the coming years. Valuable
				patrons like you will always motivate us to perform better and excel in our field. With
				growing years, we have established ourselves as one of the strongest contenders in
				the industry. It has been an endeavour to satisfy our esteemed customers.
				Please find your attached invoice for excess waste bill period $InvoiceDateFor for Rs.$net_balance/- .
				We appreciate your prompt payment. Please make payment before due date which is 30 days
				from date of invoice.";
			}
			else {
				$email_subject="BMW Excess Invoice";
				$email_msg= "Please find attached excess weight invoice for treatment of BMW for the period ".$from." To ".$to.'<br>';
			}						
					
		        $mail->Subject = $email_subject;
		        $mail->WordWrap = 80;             
			    
		        $message = "Dear $occu_info ,";   
		        $message .= $email_msg;
		        $message .= "<br>";
		        $message .= "<br>";
		        $message .= "Please ignore if you have already paid"; 
		        $message .= "<br>";
		        $message .= "<br>";
		        $message .= "We look forward to more opportunities to serve you.";
		        $message .= "<br>";
		        $message .= "<br>";
		        $message .= "Thanks & Regards,";
		        $message .= "<br>";
		        $message .= "<br>";
		        $message .= $company_name;
		        $message .= "<br>";
		        $message .= $company_address;
		        $message .= "<br>";
		        $message .= $company_email;
		        $message .= "<br>";
		        $message .= "<br>";
		        $message .= 'Download the attached pdf';
                					
	    	$mail->MsgHTML($message);
                $mail->IsHTML(true);
		$mail->addStringAttachment($mpdf->Output('', 'S'), $filename, $encoding = 'base64', $type = 'application/pdf'); // attachment
                //$mail->addStringAttachment($this->m_pdf->pdf->Output('', 'S'), $filename, $encoding = 'base64', $type = 'application/pdf'); // attachment
                    
                    $attachment=$html;
                    $sent = $mail->Send();
                    if($sent) {
                        $this->load->model('invoices/invoices_model');
                        $hid=$this->invoices_model->put_email_records($occupier_id,$email,$InvoiceCode,$message,$attachment);
                        $mailSentcnt++;
                    }
                    else {
                        $mailSentcnt=0;   
                    }	
		  }  // end if
		}  // end foreach
	     }  // end of for loop
	    echo $mailSentcnt;
	}


        function email_registration_invoice() 
       {
            
            $this->load->helper('mybagopeningbalance');
            $this->load->helper('myopeningbalance');
            $this->load->helper('menu_helper.php');
            
            $this->load->model('company/Company_model');
            $data['company']=$this->Company_model->get_company_records();
            
            foreach($data['company'] as $row) {
                    
                $company_name = $row->company_name;         
                $company_header_pmc = $row->print_header_pmc;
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
            $data['config_records']=$this->Invoices_model->get_email_configuration();                   
            
            foreach($data['config_records'] as $row) {
                $smtp_host_name = $row->smtp_host_name;
                $smtp_port = $row->smtp_port;
                $user_name = $row->user_name;
                $password = $row->password;
            }   
                    
            for ($k = 0; $k < count($_POST['email_checkbox']); $k++)
            {
                
                $invoice_id = $_POST['email_checkbox'][$k];
                $this->load->model('invoices/Invoices_model');      
                $data['bill_records']=$this->Invoices_model->email_registration_invoice($invoice_id);
                    
                foreach($data['bill_records'] as $row) 
                {
                    
                    $InvoiceCode = $row->InvoiceCode;
                    $InvoiceDate = date('d-M-Y',strtotime($row->InvoiceDate));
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
                    
                    $category_name=get_category_name($row->category_id);
                    $beds = $row->BedStrength;
                    
                    $subtotal = sprintf('%0.2f',$row->SubTotal);
                    $cgst_percentage = $row->cgst_percentage;                   
                    $cgst_amount = sprintf('%0.2f',$row->cgst_amount);
                    $sgst_percentage = $row->sgst_percentage;                   
                    $sgst_amount = sprintf('%0.2f',$row->sgst_amount);
                    $igst_percentage = $row->igst_percentage;                   
                    $igst_amount = sprintf('%0.2f',$row->igst_amount);               
                    $total_gst = $row->cgst_amount+$row->sgst_amount+$row->igst_amount;
                    
                    if($category_name=='NURSING HOME' || $category_name=='PATHOLOGICAL LAB' ) {
                        $tot_amt=$row->SubTotal+(round($row->cgst_amount+$row->sgst_amount)); 
                    }
                    else {
                        $tot_amt= $row->GrandTotal;
                    }   
                    
                    $pending_bal = sprintf('%0.2f',$row->pending_bal);
                    
                    if($tot_amt+$row->pending_bal<0) {
                        $net_balance=$tot_amt+$row->pending_bal;
                        $net_total=sprintf('%0.2f',(-1)*($net_balance));
                        $type = 'CR'.' '.$net_total;
                    }
                    else {
                        $net_balance=$tot_amt+$row->pending_bal;
                        $net_total=sprintf('%0.2f',$net_balance);
                        $type ='DR'.' '.$net_total.'(to be paid)';
                    }
                    
                    if($net_balance <=0) {
                        $net_total = 'Nill'; 
                    }
                    else {
                        $net_total =convert_number_to_words($net_total); 
                    }
                    
                    $this->load->model('invoices/Email_format');
					echo $html=$this->Email_format->get_registration_email_content($unique_code,$InvoiceCode,$InvoiceDate,$occu_info,$address,$from,$to,$category_name,$subtotal,$cgst_percentage,$cgst_amount,$sgst_percentage,$sgst_amount,$igst_percentage,$igst_amount,$total_gst,$tot_amt,$pending_bal,$type,$net_total,$company_gst_no,$company_pan_no);
					
                    $to = "pravingkwd@gmail.com";                                
                    $this->load->library('m_pdf');
                    $pdf = $this->m_pdf->load();
                
                    $pdf->WriteHTML($html);
                
                    $filename = $occu_name.".pdf";
            
                    $this->load->library('My_PHPMailer');
                    $mail = new PHPMailer();
                    $mail->IsSMTP();
                    $mail->SMTPDebug = 0;
                    $mail->SMTPAuth = TRUE;
                    $mail->SMTPSecure = "ssl";
                    $mail->Port     = $smtp_port;  
                    $mail->Username = "$user_name";
                    $mail->Password = "$password";
                    $mail->Host     = "$smtp_host_name";
                    $mail->Mailer   = "smtp";
                    $mail->SetFrom("$company_email", "$company_name");
                    $mail->AddReplyTo("$company_email", "$company_name");
                    $mail->AddAddress($email);
                    $mail->Subject = "Registration Invoice ";
                    $mail->WordWrap = 80;             
                    $to=$email;
                   
                    $message = "Please find attached Registration invoice of BMW";
                    $message .= "<br>";
                    $message .= "<br>";
                    $message .= "Thanks & Regards,";
                    $message .= $company_name;
                    $message .= "<br>";
                    $message .= $company_address;
                    $message .= "<br>";
                    $message .= $company_email;
                    $message .= "<br>";
                    $message .= 'Download the attached pdf';
                    
                    $mail->MsgHTML($message);
                        $mail->IsHTML(true);
                        $mail->addStringAttachment($this->m_pdf->pdf->Output('', 'S'), $filename, $encoding = 'base64', $type = 'application/pdf'); // attachment
                        
                        $attachment=$html;
                        $sent = $mail->Send();
                        if($sent) {
                            //$this->load->model('invoices/invoices_model');
                            //$hid=$this->invoices_model->put_email_records($occupier_id,$email,$InvoiceCode,$message,$attachment);
                            $res=1;
                        }
                        else {
                            $res=0;   
                        }
                        
                }   
			    echo $res;             
             } 
        }
        
        function email_transportation_invoice() 
		{	           
            $this->load->helper('mybagopeningbalance');
			$this->load->helper('myopeningbalance');
			
			//$this->load->library('m_pdf');
			//$pdf = $this->m_pdf->load();
			
			//$from_email = $this->input->post('from_email');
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
			
			foreach($data['company'] as $row) {
							
				$company_name = $row->company_name;			
				$company_header = $row->company_header;	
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
								
			for ($k = 0; $k < count($_POST['email_checkbox']); $k++)
			{				
				$invoice_id = $_POST['email_checkbox'][$k];
				$this->load->model('invoices/Invoices_model');		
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
					
					$address = $row->occu_add1.$row->occu_add2."<br>".$row->occu_add3.$row->occu_add4." - ".$row->occu_pin;
					
					$from = date('d-m-Y',strtotime($row->FromDate));
					$to = date('d-m-Y',strtotime($row->ToDate));
					$start_ts = strtotime($row->FromDate);
					$end_ts = strtotime($row->ToDate);
					$diff = $end_ts - $start_ts;
					$days= (round($diff / 86400))+1;
					$inv_month_yr = date('M-Y',strtotime($row->FromDate));
					
					$category_name=get_category_name($row->category_id);
					if($category_name=='NURSING HOME') {
						$beds = $row->BedStrength;
					}
					else {
						$beds = '-';
					} 	
					
					$allowed_wt = $row->AssuWtBedDay;	
					$bed_rate = $row->BedRate;	
					$total_allowed_wt = sprintf('%0.2f',$row->TotalAssuredWeight);	
					$transport_rate = $row->transport;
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
					
					$this->load->model('invoices/Email_format');
					echo $html=$this->Email_format->get_transportation_email_content($unique_code,$InvoiceCode,$InvoiceDate,$occu_info,$address,$from,$to,$category_name,$transport_rate,$subtotal,$cgst_percentage,$cgst_amount,$sgst_percentage,$sgst_amount,$igst_percentage,$igst_amount,$total_gst,$tot_amt,$pending_bal,$type,$net_total,$company_gst_no,$company_pan_no);
				        
                        //$pdf->WriteHTML($html);
                        $this->m_pdf->pdf->WriteHTML($html);
                        $filename = $occu_name.".pdf";
                        
                        $email = "pravingkwd@gmail.com";
                        
                        $this->load->library('My_PHPMailer');
                        $mail = new PHPMailer(true);
                        $mail->IsSMTP();
                        $mail->SMTPDebug = 0;
                        $mail->SMTPAuth = TRUE;
                        $mail->SMTPSecure = "tls";
                        $mail->Port = "465";
                        $mail->Username = "pravin";
                        $mail->Password = "pravingkwd";
                        $mail->Host = "www.greenearthnetwork.in";
                        $mail->Mailer = "smtp";
                        //$mail->SetFrom($username, $company_name);
                        //$mail->AddReplyTo($username, $company_name);
                        
                        
                        $mail->AddAddress($email);
                        $mail->Subject = "Invoice for " .$inv_month_yr. " for " .$cust_code;
                        $mail->WordWrap = 80;             
                        
                       
                        $message = "Please find attached invoice for treatment of BMW for the period ".$from." To ".$to.'<br>';
                        $message .= "<br>";
                        $message .= "<br>";
                        $message .= "Please ignore if you have already paid";
                        $message .= "<br>";
                        $message .= 'Download the attached pdf';
                        $message .= "<br>";
                        $message .= "<br>";
                        $message .= "Warm Regards,<br><br>";
                        $message .= $company_name;
                        $message .= "<br>";
                        $message .= $company_address;
                        $message .= "<br>";
                        
                        $mail->MsgHTML($message);
                        $mail->IsHTML(true);
                        $mail->addStringAttachment($this->m_pdf->pdf->Output('', 'S'), $filename, $encoding = 'base64', $type = 'application/pdf'); // attachment
                        
                        $attachment=$html;
                        $sent = $mail->Send();
                        if($sent) {
                            //$this->load->model('invoices/invoices_model');
                            //$hid=$this->invoices_model->put_email_records($occupier_id,$email,$InvoiceCode,$message,$attachment);
                            $res=1;
                        }
                        else {
                            $res=0;   
                        }   						
				} 		   
			echo $res;
			} 
	} 


         function send_receipt_email()
         {
		$mailSentcnt=0;
		$this->load->helper('mybagopeningbalance');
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
		
		foreach($data['company'] as $row) {						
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
               for ($k = 0; $k < count($_POST['receipt_id']); $k++)
               {
                    $receipt_id = $_POST['receipt_id'][$k];
                    
                    $this->load->model('accounts/debit_note');      
                    $data['records']=$this->debit_note->get_receipt_details($receipt_id);
                        
                    foreach($data['records'] as $row) 
                    {
		            $occu_name=$row->occu_name;
		            $cust_code=$row->cust_code;
		            $occupier_id=$row->occupier_id;
		            $email=$row->occu_email;		            
	             	    $occu_add1=$row->occu_add1;$occu_add2=$row->occu_add2;$occu_add3=$row->occu_add3;
			    $occu_add4=$row->occu_add4;$occu_pin=$row->occu_pin;

		            $receipt_no=$row->voucher_code;
			    $receipt_date=date('d-M-y',strtotime($row->voucher_date));
		            $amount=sprintf('%0.2f',$row->amount);
			    $total_InWords =convert_number_to_words($amount);
			    $voucher_type= $row->voucher_type;			    
			    $remark= $row->narration;
			    $receipt_type= $row->receipt_type;
			    $cheque_no = $row->cheque_no;
			    $cheque_date= date('d-M-y',strtotime($row->cheque_date));
			    $paymeny_by_details='';
				if($voucher_type=='R')
				 $voucher_type= 'Receipt For BMW Charges';
				else if($voucher_type=='P')
				 $voucher_type= 'Cheque Return';
				else if($voucher_type=='SD')
				 $voucher_type= 'Security Deposit';
				else if($voucher_type=='PSD')
				 $voucher_type= 'Cheque Return Of Security Deposit';
				else if($voucher_type=='RSD')
				 $voucher_type= 'Refund Security Deposit';
				else if($voucher_type=='PAY')
				 $voucher_type= 'Payment Receipt';
				else if($voucher_type=='REG')
				 $voucher_type= 'Registration Receipt';


			        if($receipt_type=='cheque') 
					$paymeny_by_details= 'Cheque'.' Cheque No:'.$cheque_no.' Date:'. $cheque_date;
				else if ($receipt_type=='cash') 
					$paymeny_by_details= 'CASH' ;
			        else if($receipt_type=='other') 
					$paymeny_by_details= 'Other' ;
  				   	  
                    }   
                    $head='data:' .';base64,' . base64_encode($company_header);        
                    $html="
			  <HTML>
			  <style>
				body {
				    font-family:Arial, Helvetica, sans-serif;
				}
				table {
				    border-collapse: collapse;
				    font-size: 14px;
				}
			   </style>
			  <body>
				<table width=100% height='200px' border=1px cellpadding=3>
			  		<tr>
			  			<td align=center>
							<img src=$head height='120px' width='100%' />
						</td>
					</tr>
			  	</table>
 
			        <table>
				 	<tr height='30px'><td></td></tr>
			        </table>

			        <table width='100%'>
	     				<tr height='20px'><td></td><td></td></tr>
				  	<tr>
				 		<td align='left'>Receipt No. $receipt_no</td>
				 		<td align='right'>Receipt Date $receipt_date</td>
				 	</tr>
				 	
				 	<tr>
				 		<td colspan='2'><hr /><br /></td>
				 	</tr>
	  		        </table>

  			    <table width='100%' height=400px>
	  			<tr>
		  			<td>&nbsp;Received From :</td>
		  			<td><b>[$cust_code]  $occu_name </b></td>
	  			</tr>
	  			<tr>
	  				<td></td>
	  				<td> $occu_add1, $occu_add2, $occu_add3, $occu_add4 - $occu_pin </td>
	  			</tr>
	  			<tr>
	  				<td>&nbsp;RS :</td>
	  				<td><b> $amount </b></td>
	  			</tr>
	  			<tr>
	  				<td>&nbsp;For : </td>
	  				<td>$voucher_type</td>
	  			</tr>
	  			<tr>
	  				<td>&nbsp;By :</td>
	  				<td>$paymeny_by_details</td>
	  			</tr>
	  			<tr>
	  				<td>&nbsp;Narration :</td>
	  				<td>$remark</td>
	  			</tr>
	  			<tr>
	  				<td>&nbsp;Sum Of : </td>
	  				<td>$total_InWords</td>
	  			</tr>
	  			<tr>
	  				<td colspan='2' height='20px'></td>
	  			</tr>
	  			<tr>
	  				<td>&nbsp;Total Amount Rs.</td>
	  				<td>
				        <b><label style='border: 1px solid #000000; padding: 10px; '>$amount</label></b>
	  				</td>
	  			</tr>
	  			<tr>
	  				<td><br /></td>
	  			</tr>
				<tr>
				    <td align='right' colspan='2'><b>For  $company_name</b></td>
				</tr>
				<tr height='20px'></tr>
	  			<tr>
	  				<td align='right' colspan='2'><b>AUTHORISED SIGN.</b></td>
	  			</tr>
  			</table>
			<br><br>
			 <table width='100%'>
			 	<tr><td align=center>This is computer generated receipt hence signature is not required.</td></tr>
		          </table>
		</body></html>
		";
                        
		  include_once APPPATH.'/third_party/mpdf/mpdf.php';
		  $mpdf=new mPDF('c'); 
		  $mpdf->WriteHTML($html);
                  $filename = $occu_name.".pdf";    
		  //$email="sonamphade11@gmail.com";

                  $this->load->library('My_PHPMailer');
                  $mail = new PHPMailer(true);
                  $mail->IsSMTP();
                  $mail->SMTPDebug = 0;
                  $mail->SMTPAuth = TRUE;
                  $mail->SMTPSecure = $smtp_secure;
	          $mail->Port = $port;
	          $mail->Username = $username;
                  $mail->Password = $password;
                  $mail->Host = $host;
                  $mail->Mailer = "smtp";
                  $mail->SetFrom($company_email, $company_name);
	                    
		  if($email!='')
		  {   
		        $mail->AddAddress($email);
		        $mail->Subject = "Thank you for Payment";
		        $mail->WordWrap = 80;
		        $email_msg="We received your payment. We thank you for business with us.";

		        $message='';		        
		        $message .= "Dear ".$occu_name.'-'.$cust_code.'<br>';
		        $message .= "<br>";
		        $message .= "<br>";		        
		        $message .= $email_msg;
		        $message .= "<br>";
		        $message .= "<br>";
		        $message .= 'Download the attached pdf.';
		        $message .= "<br>";
		        $message .= "We look forward to more opportunities to serve you.";
		        $message .= "<br>";
		        $message .= "Warm Regards,<br><br>";
		        $message .= $company_name;
		        $message .= "<br>";
		        $message .= $company_address;
		        $message .= "<br>";

			$mail->MsgHTML($message);
                        $mail->IsHTML(true);
                        $mail->addStringAttachment($mpdf->Output('', 'S'), $filename, $encoding = 'base64', $type = 'application/pdf'); // attachment
                        
                        $attachment=$html;
                        $sent = $mail->Send();
			if($sent) 
			{
                            $this->load->model('invoices/invoices_model');
                            $hid=$this->invoices_model->put_email_records($occupier_id,$email,$receipt_no,$message,$attachment);
                            $mailSentcnt++;
                        }
                        else {
                            $mailSentcnt=0;   
                        }                           
	 	}   //end of if
            }  // end of for loop
	    echo $mailSentcnt;
        }

	////////////////// BAG INVOICE /////////////////
	function email_bag_invoice()
         {
		$mailSentcnt=0;
		$this->load->helper('mybagopeningbalance');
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
		
		foreach($data['company'] as $row) {						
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
               for ($k = 0; $k < count($_POST['email_checkbox']); $k++)
               {
                    $inv_id = $_POST['email_checkbox'][$k];
                    
                    $this->load->model('bags/Bag_sale_transaction_data_entity_model');
		    $data['records']=$this->Bag_sale_transaction_data_entity_model->get_records_by_id($inv_id);
                        
                    foreach($data['records'] as $row) 
                    {
	                $fin_id = $row1->invoice_finid;
			$invoice_no=$row1->InvoiceNo;
		  	$s_date = $row1->sale_date;
		  	$c_code = $row1->cust_code;
		  	$occu_name = $row1->occu_name;
		  	$invoice_id = $row1->invoice_id;
			$ReceiptTo= $row1->ReceiptTo;
			$cheque_date = $row1->cheque_date;
			$cheque_no = $row1->cheque_no;
			$receipt_to=$row1->ReceiptTo;
			$sale_total=$row1->sale_totalvalue;
			$gst_number = $row1->gst_number;
			$subtotal=$row1->SubTotal;
			$cgst_amt = $row1->cgst_amount;
			$sgst_amt = $row1->sgst_amount;
			$igst_amt = $row1->igst_amount;
			$cgst_percentage = $row1->cgst_percentage;
			$sgst_percentage = $row1->sgst_percentage;
			$igst_percentage = $row1->igst_percentage;
			$occu_add1 = $row1->occu_add1;
			$occu_add2 = $row1->occu_add2;
			$occu_add3 = $row1->occu_add3;
			$occu_add4 = $row1->occu_add4;
			$occu_pin = $row1->occu_pin;
			$occu_mobile = $row1->occu_mobile;
			$occu_tel_office = $row1->occu_tel_office;
  			if($ReceiptTo=='7') 
				$paymeny_by_details= 'Cheque'.' Cheque No:'.$cheque_no.' Date:'. $cheque_date;
			else if ($ReceiptTo=='1') 
				$paymeny_by_details= 'CASH' ;
		        else if($receipt_type=='3') 
				$paymeny_by_details= 'Other' ;	
		        else if($receipt_type=='4') 
				$paymeny_by_details= 'Pending' ;	   	  
                    }   
                    $head='data:' .';base64,' . base64_encode($company_header);        
                    $html="";
                        
		  include_once APPPATH.'/third_party/mpdf/mpdf.php';
		  $mpdf=new mPDF('c'); 
		  $mpdf->WriteHTML($html);
                  $filename = $occu_name.".pdf";    
		  //$email="sonamphade11@gmail.com";

                  $this->load->library('My_PHPMailer');
                  $mail = new PHPMailer(true);
                  $mail->IsSMTP();
                  $mail->SMTPDebug = 0;
                  $mail->SMTPAuth = TRUE;
                  $mail->SMTPSecure = $smtp_secure;
	          $mail->Port = $port;
	          $mail->Username = $username;
                  $mail->Password = $password;
                  $mail->Host = $host;
                  $mail->Mailer = "smtp";
                  $mail->SetFrom($company_email, $company_name);
	                    
		  if($email!='')
		  {   
		        $mail->AddAddress($email);
		        $mail->Subject = "Thank you for Payment";
		        $mail->WordWrap = 80;
		        $email_msg="We received your payment. We thank you for business with us.";

		        $message='';		        
		        $message .= "Dear ".$occu_name.'-'.$cust_code.'<br>';
		        $message .= "<br>";
		        $message .= "<br>";		        
		        $message .= $email_msg;
		        $message .= "<br>";
		        $message .= "<br>";
		        $message .= 'Download the attached pdf.';
		        $message .= "<br>";
		        $message .= "We look forward to more opportunities to serve you.";
		        $message .= "<br>";
		        $message .= "Warm Regards,<br><br>";
		        $message .= $company_name;
		        $message .= "<br>";
		        $message .= $company_address;
		        $message .= "<br>";

			$mail->MsgHTML($message);
                        $mail->IsHTML(true);
                        $mail->addStringAttachment($mpdf->Output('', 'S'), $filename, $encoding = 'base64', $type = 'application/pdf'); // attachment
                        
                        $attachment=$html;
                        $sent = $mail->Send();
			if($sent) 
			{
                            $this->load->model('invoices/invoices_model');
                            $hid=$this->invoices_model->put_email_records($occupier_id,$email,$receipt_no,$message,$attachment);
                            $mailSentcnt++;
                        }
                        else {
                            $mailSentcnt=0;   
                        }                           
	 	}   //end of if
            }  // end of for loop
	    echo $mailSentcnt;
        }
	////////////////////////////////////////
	function email_individual_ledger()
	{
		error_reporting(0);
		$mailSentcnt=0; 
		$from= date('Y-m-d',strtotime($this->input->post('from')));
		$to=  date('Y-m-d',strtotime($this->input->post('to')));;

		$type = $this->input->post('type');
		$ledger_type = $this->input->post('ledger_type');
		$account_id=$this->input->post('occupier_id');
		$period=$this->input->post('period');
		
		$from_email='';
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
		
		foreach($data['company'] as $row) {						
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
			$rounded= $row->account_values_rounded;			
		}

		$this->load->model('occupier/occupier_model');
        	$occupier_id =  $this->occupier_model->get_occu_id_from_acc_ledger_id($account_id);
        	$data['occupier_detail'] =  $this->occupier_model->get_occupier_all_details($occupier_id);
		
		foreach($data['occupier_detail'] as $row)
		{
		    	$occupier_id=$row->occupier_id;
			$email = $row->occu_email;
			$cust_code = $row->cust_code;
			$occu_name = $row->occu_name;		
			$occu_info = '['.$row->cust_code.']'.' '.$occu_name;		
			$address = $row->occu_add1.$row->occu_add2."<br>".$row->occu_add3.' '.$row->occu_add4." - ".$row->occu_pin;
		
			$this->load->helper('myopeningbalance');
			$opening_bal=calculate_opening_bal($from,$account_id);

			$this->load->model('invoices/Email_format');
			$html=$this->Email_format->get_ledger_email_content($unique_code,$occupier_id,$account_id,$cust_code,$occu_name,$occu_info,$address,$type,$period,$opening_bal,$company_gst_no,$company_pan_no,$company_name,$company_add1,$company_add2,$company_header,$company_logo,$rounded,$from,$to,$ledger_type);
						
		          include_once APPPATH.'/third_party/mpdf/mpdf.php';
			  $mpdf=new mPDF('c'); 
			  $mpdf->WriteHTML($html);
		          $filename = $occu_name.".pdf";    
			 // $email="sonamphade11@gmail.com";

		          $this->load->library('My_PHPMailer');
		          $mail = new PHPMailer(true);
		          $mail->IsSMTP();
		          $mail->SMTPDebug = 0;
		          $mail->SMTPAuth = TRUE;
		          $mail->SMTPSecure = $smtp_secure;
			  $mail->Port = $port;
			  $mail->Username = $username;
		          $mail->Password = $password;
		          $mail->Host = $host;
		          $mail->Mailer = "smtp";
		          $mail->SetFrom($company_email, $company_name);
		        
		        $email_subject="Individual Ledger for " .$cust_code;
			$email_msg= "Please find attached Ledger for treatment of BMW <br>";
			if($email!='')
		  	{ 	
				$mail->AddAddress($email);
				$mail->Subject = $email_subject;
				$mail->WordWrap = 80;             
				
				$message = "Dear Dr ,";
				$message .= "<br>";
				$message .= "<br>";
				$message .= $email_msg;
				$message .= "<br>";
				$message .= "<br>";
				$message .= 'Download the attached pdf';
				$message .= "<br>";
				$message .= "We look forward to more opportunities to serve you.";
				$message .= "<br>";
				$message .= "Warm Regards,<br><br>";
				$message .= $company_name;
				$message .= "<br>";
				$message .= $company_address;
				$message .= "<br>";
				
				$mail->MsgHTML($message);
				$mail->IsHTML(true);
				$mail->addStringAttachment($mpdf->Output('', 'S'), $filename, $encoding = 'base64', $type = 'application/pdf'); // attachment
				
				$attachment=$html;
				$sent = $mail->Send();
				if($sent) {
				    $this->load->model('invoices/invoices_model');
				    $hid=$this->invoices_model->put_email_records($occupier_id,$email,'Individual Ledger',$message,$attachment);
				    $mailSentcnt=1;
				}
				else {
				    $mailSentcnt=0; 
				}   
			} //end if email! null						
	    } // end of foreach 		   
	    echo 1;
		 
	}
	
}?>

