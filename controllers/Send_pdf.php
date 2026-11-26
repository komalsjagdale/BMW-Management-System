<?php date_default_timezone_set('Asia/Kolkata'); ?>
<?php
    
        class Send_pdf extends CI_Controller {
            
            // yearly
            function email_occupier_invoice_yearly() {
                    
                $from_email = $this->input->post('from_email');
                
                $this->load->helper('mybagopeningbalance');
                $this->load->helper('myopeningbalance');
                
                $this->load->model('pmc/company/company_model');
                $data['company']=$this->company_model->get_records();
                foreach($data['company'] as $r) 
                {       
                    $bank_name = $r->bank_name;
                    $branch_name = $r->branch_name;
                    $current_acc_no = $r->current_acc_no;
                    $ifsc_code = $r->ifsc_code;
                    $micr_code = $r->micr_code;
                    $gstin = $r->gst_no;    
                    $pan_no = $r->pan_no;
                    $company_add1 = $r->company_add1;
                    $company_phone= $r->company_telephone;
                    $company_add2 = $r->company_add2;
                    $company_faxno = $r->company_faxno;
                    $company_pin = $r->company_pin;
                    $site_address1 = $r->site_address1;
                    $site_address2 = $r->site_address2;
                    $company_email = $r->company_email  ;
                    $company_website = $r->company_website;
                                
                    if($division=='pmc') {
                         $company_name = "Medical Officer of Health, PCMC";
                    } 
                    else {
                         $company_name = $r->company_name;
                    }
                    
                    if($division!='pespl') {
                        $footer = $r->company_remark;
                    }   
                } // end foreach 1
                
                        
                for ($k = 0; $k < count($_POST['invoice_id']); $k++)
                {
                    $invoice_id = $_POST['invoice_id'][$k];
                    $check = $_POST['check_box_cust2'][$k];
                    
                    $this->load->model('pmc/invoices/invoices_model');      
                    $data['bill_records']=$this->invoices_model->email_invoice_for_direct_occ($invoice_id);
                        
                    foreach($data['bill_records'] as $row) 
                    {   
                        $occu_name = $row->occu_name;
                        $bar_ref = $row->cust_no;
                        $address = $row->occu_add1.' '.$row->occu_add2."<br>".$row->occu_add3.' '.$row->occu_add4." - ".$row->occu_pin;
                        $div_name=get_division_name($row->division_id);
                        $inv_no = $row->InvoiceCode;
                        $ph_no = $row->ocuu_tel_resi.$row->occu_tel_office.$row->occu_mobile;
                        $gst_no = $row->gst_number;
                        $inv_date = date('d-M-Y',strtotime($row->InvoiceDate));
                        $inv_month_yr = date('M-Y',strtotime($row->FromDate));
                        $contact_person = $row->contact_person;
                        $po_no = $row->po_no;
                        $cust_reg_no = $row->cust_no;
                        $email = $row->occu_email;
                        $doctor_name = $row->doctor_name;
                        $cust_code = $row->cust_code;
                        
                        $gst_applicable=get_gst_applicable_category($row->category_id);  
                        if($gst_applicable=='Yes') {
                            $invoice_headeing='TAX INVOICE'; 
                        }
                        else {
                            $invoice_headeing='BILL OF SUPPLY'; 
                        }
                        
                        $from_date = date('d-M-Y',strtotime($row->FromDate));
                        $to_date = date('d-M-Y',strtotime($row->ToDate));
                        
                        $category_name=get_category_name($row->category_id);
                        $master_category_name=get_master_category_name($row->category_id);
                        $month=date('m',strtotime($row->ToDate));$yr=date('y',strtotime($row->ToDate));
                        $num = cal_days_in_month(CAL_GREGORIAN, $month, $yr);
                        
                        if($master_category_name=='NURSING HOME') {
                            $temp_val =  '('.$row->BedStrength.' X '.$row->per_day.' X '.$num .')';
                        }
                        
                        $invoice_period =  date('M  Y',strtotime($row->ToDate));
                        $bed_cnt =  $row->beds_count;
                        if($bed_cnt > 0) {
                            $temp_cnt = $bed_cnt;
                        }
                        else {
                            $temp_cnt = "N/A";
                        }   
                        
                        $received_wt = sprintf("%0.3f",$row->TotalWtRecd);
                        $allowed_wt = sprintf("%0.3f",$row->TotalAssuredWeight);
                        $excess_wt = sprintf("%0.3f",$row->ExcessWeightRecd);
                        $rate = sprintf("%0.2f",$row->charges);
                        $calculated_amt= sprintf("%0.2f",$row->ExcessAmt);
                        $SubTotal= sprintf("%0.2f",$row->SubTotal);
                        
                        if($division=='pespl') {
                            $calculated_amt= sprintf("%0.2f",$row->ExcessAmt);
                            $gst = "GST";
                        }               
                        $cgst = $row->cgst_percentage;
                        $sgst = $row->sgst_percentage;
                        $igst = $row->igst_percentage;
                        $total_per=sprintf("%0.2f",($row->cgst_percentage+$row->sgst_percentage+$row->igst_percentage));
                        $tax2 = sprintf("%0.2f",$tax= $row->cgst_amount);
                        $tax3 = sprintf("%0.2f",$tax= $row->sgst_amount);
                        $tax4 = sprintf("%0.2f",$tax= $row->igst_amount);
                        
                        
                        $sum_tax = $tax2 + $tax3;
                        $sum_tax2 = $tax2 + $tax3 + $tax4;
                        if($row->PendingAmount >=0) {
                                                    $pending_bal=$row->PendingAmount;
                                                     $a="DR "."".sprintf("%0.2f",$row->PendingAmount);
                                                  }
                                                  else {
                                                     $pending_bal=$row->PendingAmount;
                                                      $a="CR "."".sprintf("%0.2f",(-1*$row->PendingAmount));
                                                  }
            
                                        
                        $tot_amt= $row->GrandTotal;
                        $bill_period = date('d-M-Y',strtotime($row->ToDate));
                        
                        if($category_name=='NURSING HOME' || $category_name=='PATHOLOGICAL LAB' ) {
                            $tot_amt = $row->SubTotal+(round($row->ServiceTaxRs));
                        } 
                        else {
                            $tot_amt = $row->GrandTotal;
                        }
                        
                        if($tot_amt+$pending_bal<0) {
                            if($division=='pmc') {
                                $t_name = "PCMC";
                            }
                            else {
                                $t_name = "PESPL";
                            }
                            $net_balance=round($tot_amt+$pending_bal);
                            $net_total=sprintf("%0.2f",(-1)*($net_balance));
                            $temp_bal = "CR  ".$net_total;
                        }
                        else {
                            $net_balance=round($tot_amt+$pending_bal);
                            $net_total=sprintf("%0.2f",$net_balance);
                            $temp_bal = "DR  ".$net_total;
                        }
                        
                        if($net_balance <=0) {
                             $amt_pay = 'Nill';
                        } 
                        else {
                            $amt_pay = convert_number_to_words($net_total);
                        }
                        
                                           
                        $html='
                            <HTML>
                            
                            <style>
                            table, th, td {
                                border: 1px solid black;
                                border-collapse: collapse;
                                font-size: 11px;
                            }
                            </style>
                            
                            <body>
                                <table cellspacing=0 width=100% >
                                      <tr>
                                          <td align=left><img width=100px height=100px src=http://www.greenearthnetwork.in/pcmc/public/images/invoice_logo.png></td>
                                          <td align=right><img width=100px height=100px src=http://www.greenearthnetwork.in/pcmc/public/images/passco_logo.png></td>
                                      </tr>
                                </table>
                                <table width="100%" >
                                        <tr>
                                            <td width="10%">0CCUPIER NAME:</td>
                                            <td width="45%">'.$occu_name.'</td>
                                            <td width="10%">BARCODE REF. :</td>
                                            <td width="35%">'.$bar_ref.'</td>
                                        </tr>                           
                                        <tr>
                                            <td>ADDRESS :</td>
                                            <td>'.$address.'</td>
                                            <td>'.$t_name.' REG NO :</td>
                                            <td>'.$cust_reg_no.'</td>
                                        </tr>
                                        <tr>
                                            <td>DIVISION :</td>
                                            <td>'.$div_name.'</td>
                                            <td>INV.NO. :   </td>
                                            <td>'.$inv_no.'</td>
                                        </tr>
                                        <tr>
                                            <td>PH.NO. :</td>
                                            <td>'.$ph_no.'</td>
                                            <td>GSTIN/UIN :</td>
                                            <td>'.$gst_no.'</td>
                                        </tr>
                                        <tr>
                                            <td>INV DATE :</td>
                                            <td>'.$inv_date.'</td>
                                            <td>PO No. :</td>
                                            <td>'.$po_no.'</td>
                                        </tr>
                                        <tr>
                                            <td>Contact Person :</td>
                                            <td>'.$contact_person.'</td>
                                            <td colspan=2></td>
                                        </tr>
                                        <tr>
                                            <td>'.$invoice_headeing.' :</td>
                                            <td colspan=3 align=center>For the Treatment of BIO-MEDICAL WASTE</td>
                                        </tr>
                                        <tr>
                                            <td>BILLING PERIOD  :</td>
                                            <td colspan=3 align=center>'.$from_date.' To '.$to_date.'</td>
                                        </tr>
                                        <tr>
                                            <td colspan=4 align=center>
                                                '.$invoice_headeing.' FOR - COLLECTION, STORAGE, TRANSPORTATION, PROCESSING<br/>
                                               AND FINAL DISPOSAL OF BIO-MEDICAL WASTE (SAC Codes : 999424 / 999433)
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan=4 align=center>
                                                <h3>'.$invoice_headeing.'</h3>
                                            </td>
                                        </tr>
                                </table>
                                <table width="100%" >
                                    <tr align="center" >
                                        <th width="200px">PARTICULARS</th>
                                        <th>CATEGORY</th>
                                        <th>ALLOWED WEIGHT <br /> '.$temp_val.' </th>
                                        <th>Beds</th>
                                        <th>RATE(Rs)</th>
                                        <th>AMOUNT(Rs)</th>
                                    </tr>
                                    <tr>
                                        <td width="300px" >
                                            STANDARD INVOICING FOR '.$invoice_period.'
                                        </td>                                   
                                        <td style="border: 1px solid"><b>'.$category_name.'</b></td>
                                        <td align="center" >'.$allowed_wt.'</td>
                                        <td align="center" >'.$temp_cnt.'</td>
                                        <td align="center" >'.$rate.'</td>
                                        <td align="center" ><b>'.$SubTotal.'</b></td>
                                    </tr>
                                    <tr>
                                        <td colspan=5 ><b>CGST ON '.$calculated_amt.' @ '.$cgst.' % :</b></td>
                                        <td align="right"><b>'.$tax2.'</b></td>
                                     </tr>                              
                                     <tr>
                                        <td colspan=5 ><b>SGST ON '.$calculated_amt.' @ '.$sgst.' % :</b></td>
                                        <td align="right"><b>'.$tax3.'</b></td>
                                     </tr>                          
                                     <tr>
                                        <td colspan=5 ><b>IGST ON '.$calculated_amt.' @ '.$igst.' % :</b></td>
                                        <td align="right"><b>'.$tax4.'</b></td>
                                     </tr>                      
                                     <tr>
                                        <td colspan=5 ><b>Total GST ON '.$calculated_amt.' @ '.$total_per.' % :</b></td>
                                        <td align="right"><b>'.$sum_tax2.'</b></td>
                                     </tr>                  
                                     <tr>
                                        <td colspan=5 ><b>TOTAL (Rs.) AMOUNT '.$gst.':</b></td>
                                        <td align="right"><b>'.$tot_amt.'</b></td>
                                     </tr>                  
                                     <tr>
                                        <td colspan=5 ><b>TOTAL BILL FOR PERIOD: '.$bill_period.':</b></td>
                                        <td align="right"><b>'.$tot_amt.'</b></td>
                                     </tr>
                                    <tr>
                                        <td colspan=5 ><b>MONTHLY PREVIOUS BALANCE:</b></td>
                                        <td align="right"><b>'.$a.'</b></td>
                                     </tr>          
                                        <tr>
                                        <td colspan=5 >
                                          <b>NET BALANCE TO BE PAID  '.$t_name.' </b>
                                        </td>
                                        <td align="right" >
                                            <b>
                                                  '.$temp_bal.'
                                            </b>
                                        </td>
                                     </tr>
                                </table>
                                <table width="100%" >
                                    <tr>
                                        <td width="20%" ><b>AMOUNT PAYABLE :</b></td>
                                        <td ><b style="font-size: 12px;">'.$amt_pay.'</b></td>
                                    </tr>
                                </table>
                                <table width="100%" >
                                    <tr>
                                        <td > <b>
                                            Bank Details for RTGS/NEFT : '.$bank_name.' , '.$branch_name.' , C/A No '.$current_acc_no.' , IFSC : '.$ifsc_code.' , 
                                            MICR Code : '.$micr_code.' , Cheque / DD (favouring: Atul Environmental Solutions Pvt. Ltd.)
                                            Note : Biomedical Waste Management Services to Clinical Establishments are exempted from GST.
                                            </b>
                                        </td>
                                    </tr>
                                </table>
                                <table width="100%" >
                                    <tr>
                                        <td width="33%" >
                                           PESPL Registration Details <br />
                                           GSTIN : '.$gstin.' <br> 
                                           Pan No : '.$pan_no.' <br> 
                                        </td>
                                        <td width="33%" >
                                            ANY OBJECTION IN THIS BILL MUST BE RAISED WITHIN SEVEN WORKING DAYS.
                                        </td>
                                        <td align="center" >
                                            <b>This is a Computer generated invoice</b> <br>
                                            <b> and does not require a Signature</b><br /><br>
                                            <b>'.$company_name.'</b>
                                        </td>
                                    </tr>
                                </table>
                                <table width="100%" >
                                    <tr>
                                        <td >
                                            <b>'.$company_name.'</b>
                                            <br>
                                            Operator : Common Bio-Medical Waste Treatment Facility For P.M.C. & P.C.M.C. Area
                                            <br>
                                            Regd. Office : '.$company_add1.'  Tel '.$company_phone.'
                                            <br>
                                            '.$company_add2.' Telefax : '.$company_faxno.' Pune- '.$company_pin.'
                                            <br>
                                            P.C.M.C Site Office : '.$site_address1.'
                                            <br>
                                            '.$site_address2.'
                                            <br>
                                                CIN: U33129PN2005PTC020340 E-mail : '.$company_email.'  Web Site : '.$company_website.'
                                            <br>                                        
                                        </td>
                                    </tr>
                                </table>
                                <table width="100%" >
                                    <tr>
                                        <td >
                                            <font size="1px" ><br />
                                                 <B>*BMW ANNUAL CERTIFICATE WILL BE ISSUED BY PESPL,ONCE IN A YEAR IN THE MONTH OF JANUARY.</B></font>
                                        </td>
                                    </tr>
                                </table>
                            </body>
                            </html>';
                    
                        $this->load->library('m_pdf');
                        $pdf = $this->m_pdf->load();
                        
                        $pdf->WriteHTML($html);
                        
                        $filename = $occu_name.".pdf";
                        $email = "eshan.kulkarni15@gmail.com";
                                   
                    //    $content = $pdf->Output('', 'S'); // Saving pdf to attach to email 
                    //    $content = chunk_split(base64_encode($content));
                        
                        echo $this->load->library('My_PHPMailer');
                        $mail = new PHPMailer();
                        $mail->IsSMTP();
                        $mail->SMTPDebug = 1;
                        $mail->SMTPAuth = TRUE;
                        $mail->SMTPSecure = "ssl";
                        $mail->Port     = 465;  
                        $mail->Username = "atulenvironmentservices1@gmail.com";
                        $mail->Password = "Namste12345";
                        $mail->Host     = "smtp.gmail.com";
                        $mail->Mailer   = "smtp";
                        $mail->SetFrom("atulenvironmentservices1@gmail.com", "Atul Environment Services Pvt. Ltd.");
                        $mail->AddReplyTo("atulenvironmentservices1@gmail.com", "Atul Environmental Services Pvt. Ltd.");
                        $mail->AddAddress($email);
                        $mail->Subject = "Yearly BMW Invoice for " .$inv_month_yr. " for " .$cust_code;
                        $mail->WordWrap = 80;             
                        $to=$email;
                        
                        $message = "To,<br>";
                        $message .= $doctor_name.'-'.$occu_name.'<br>';
                        $message .= "<br>";
                        $message .= "Please find attached yearly invoice as of ".$inv_month_yr." for treatment of BMW for the period ".$from_date." To ".$to_date.'<br>';
                        $message .= "<br>";
                        $message .= "<br>";
                        $message .= "Please ignore if you have already paid"; 
                        $message .= "<br>";
                        $message .= "<br>";
                        $message .= "Thanks & Regards,";
                        $message .= "Atul Environment Services Pvt. Ltd.  <br /> .<br />";
                        $message .= "<br>";
                        $message .= "<br>";
                        $message .= 'Download the attached pdf';
                         
                        
                        $mail->MsgHTML($message);
                        $mail->IsHTML(true);
                        $mail->addStringAttachment($pdf->Output('', 'S'), $filename, $encoding = 'base64', $type = 'application/pdf'); // attachment
                       
                        $sent = $mail->Send();
                        echo $sent;
                        
                        $mpdf->Output($filename,'D'); // For Download
                    
                    }
                }
            }
            
            
            // monthly
            function email_occupier_invoice_monthly() {
        
                $this->load->helper('mybagopeningbalance');
                $this->load->helper('myopeningbalance');
                
                $this->load->model('pmc/company/company_model');
                $data['company']=$this->company_model->get_records();
                foreach($data['company'] as $r) 
                {       
                    $bank_name = $r->bank_name;
                    $branch_name = $r->branch_name;
                    $current_acc_no = $r->current_acc_no;
                    $ifsc_code = $r->ifsc_code;
                    $micr_code = $r->micr_code;
                    $gstin = $r->gst_no;    
                    $pan_no = $r->pan_no;
                    $company_add1 = $r->company_add1;
                    $company_phone= $r->company_telephone;
                    $company_add2 = $r->company_add2;
                    $company_faxno = $r->company_faxno;
                    $company_pin = $r->company_pin;
                    $site_address1 = $r->site_address1;
                    $site_address2 = $r->site_address2;
                    $company_email = $r->company_email  ;
                    $company_website = $r->company_website;
                                
                    if($division=='pmc') {
                         $company_name = "Medical Officer of Health, PCMC";
                    } 
                    else {
                         $company_name = $r->company_name;
                    }
                    
                    if($division!='pespl') {
                        $footer = $r->company_remark;
                    }   
                } 
                
                        
                for ($k = 0; $k < count($_POST['invoice_id']); $k++)
                {
                    $invoice_id = $_POST['invoice_id'][$k];
                    $check_pending = $_POST['Pending_balance'][$k];
                    /*if($_POST['invoice_id'][$k]==$_POST['Pending_balance'][$k])
                        echo $check_pending='Yes';
                    else
                        echo $check_pending='No';*/ 
                    
                    $this->load->model('pmc/invoices/invoices_model');      
                    $data['bill_records']=$this->invoices_model->email_invoice_for_direct_occ($invoice_id);
                        
                    foreach($data['bill_records'] as $row) 
                    {   
                        $occu_name = $row->occu_name;
                        $bar_ref = $row->cust_no;
                        $address = $row->occu_add1." ".$row->occu_add2."<br>".$row->occu_add3." ".$row->occu_add4." - ".$row->occu_pin;
                        $div_name=get_division_name($row->division_id);
                        $inv_no = $row->InvoiceCode;
                        $ph_no = $row->ocuu_tel_resi.$row->occu_tel_office.$row->occu_mobile;
                        $gst_no = $row->gst_number;
                        $inv_date = date('d-M-Y',strtotime($row->InvoiceDate));
                        $inv_month_yr = date('M-Y',strtotime($row->FromDate));
                        $contact_person = $row->contact_person;
                        $po_no = $row->po_no;
                        $cust_reg_no = $row->cust_no;
                        $email = $row->occu_email;
                        $doctor_name = $row->doctor_name;
                        $cust_code = $row->cust_code;
                        
                        $gst_applicable=get_gst_applicable_category($row->category_id);  
                        if($gst_applicable=='Yes') {
                            $invoice_headeing='TAX INVOICE'; 
                        }
                        else {
                            $invoice_headeing='BILL OF SUPPLY'; 
                        }
                        
                        $from_date = date('d-M-Y',strtotime($row->FromDate));
                        $to_date = date('d-M-Y',strtotime($row->ToDate));
                        
                        $category_name=get_category_name($row->category_id);
                        $master_category_name=get_master_category_name($row->category_id);
                        $month=date('m',strtotime($row->ToDate));$yr=date('y',strtotime($row->ToDate));
                        $num = cal_days_in_month(CAL_GREGORIAN, $month, $yr);
                        
                        if($master_category_name=='NURSING HOME') {
                            $temp_val =  '('.$row->BedStrength.' X '.$row->per_day.' X '.$num .')';
                        }
                        
                        $invoice_period =  date('M  Y',strtotime($row->ToDate));
                        $bed_cnt =  $row->beds_count;
                        if($bed_cnt > 0) {
                            $temp_cnt = $bed_cnt;
                        }
                        else {
                            $temp_cnt = "N/A";
                        }   
                        
                        $received_wt = sprintf("%0.3f",$row->TotalWtRecd);
                        $allowed_wt = sprintf("%0.3f",$row->TotalAssuredWeight);
                        $excess_wt = sprintf("%0.3f",$row->ExcessWeightRecd);
                        $rate = sprintf("%0.2f",$row->ExcessRate);
                        $calculated_amt= sprintf("%0.2f",$row->ExcessAmt);
                        $fix_charges=sprintf("%0.2f",$row->charges);
                        
                        $subtotal=$fix_charges+$calculated_amt;
                        
                        if($division=='pespl') {
                            $calculated_amt= sprintf("%0.2f",$row->ExcessAmt);
                            $gst = "GST";
                        }               
                        $cgst = $row->cgst_percentage;
                        $sgst = $row->sgst_percentage;
                        $igst = $row->igst_percentage;
                        
                        $tax2 = sprintf("%0.2f",$tax= $row->cgst_amount);
                        $tax3 = sprintf("%0.2f",$tax= $row->sgst_amount);
                        $tax4 = sprintf("%0.2f",$tax= $row->igst_amount);
                        $total_per=sprintf("%0.2f",($row->cgst_percentage+$row->sgst_percentage+$row->igst_percentage));
                        
                        $sum_tax = $tax2 + $tax3;
                        $sum_tax2 = $tax2 + $tax3 + $tax4;
                        if($row->PendingAmount >=0) {
                                                    $pending_bal=$row->PendingAmount;
                                                     $a="DR "."".sprintf("%0.2f",$row->PendingAmount);
                                                  }
                                                  else {
                                                     $pending_bal=$row->PendingAmount;
                                                      $a="CR "."".sprintf("%0.2f",(-1*$row->PendingAmount));
                                                  }
            
                        
                        
                        $tot_amt= $row->GrandTotal;
                        $bill_period = date('d-M-Y',strtotime($row->ToDate));
                        
                        if($category_name=='NURSING HOME' || $category_name=='PATHOLOGICAL LAB' ) {
                            $tot_amt = $row->SubTotal+(round($row->ServiceTaxRs));
                        } 
                        else {
                            $tot_amt = $row->GrandTotal;
                        }
                        
                        if($tot_amt+$pending_bal<0) {
                            if($division=='pmc') {
                                $t_name = "PCMC";
                            }
                            else {
                                $t_name = "PESPL";
                            }
                            $net_balance=round($tot_amt+$pending_bal);
                            $net_total=sprintf("%0.2f",(-1)*($net_balance));
                            $temp_bal = "CR  ".$net_total;
                        }
                        else {
                            $net_balance=round($tot_amt+$pending_bal);
                            $net_total=sprintf("%0.2f",$net_balance);
                            $temp_bal = "DR  ".$net_total;
                        }
                        
                        if($net_balance <=0) {
                             $amt_pay = 'Nill';
                        } 
                        else {
                            $amt_pay = convert_number_to_words($net_total);
                        }
                        
                        
                        if($check_pending=='Yes')
                        {
                            
                        $pending_bal_tr="<tr><td colspan=7><b>MONTHLY PREVIOUS BALANCE:</b></td>
                            <td align=right><b>$a</b></td></tr>";
                        }
                        else {
                        $pending_bal_tr=''; 
                        }   
                        
                        $html='
                            <HTML>
                            <style>
                                table, th, td {
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    font-size: 11px;
                                }
                            </style>
                            
                            <body>
                            
                                <table width=100% >
                                      <tr>
                                          <td align=left><img width=100px height=100px src=http://www.greenearthnetwork.in/pcmc/public/images/invoice_logo.png></td>
                                          <td align=right><img width=100px height=100px src=http://www.greenearthnetwork.in/pcmc/public/images/passco_logo.png></td>
                                      </tr>
                                </table>
                                <table width="100%">
                                        <tr>
                                            <td width="10%">0CCUPIER NAME:</td>
                                            <td width="45%">'.$occu_name.'</td>
                                            <td width="10%">BARCODE REF. :</td>
                                            <td width="35%">'.$bar_ref.'</td>
                                        </tr>                           
                                        <tr>
                                            <td>ADDRESS :</td>
                                            <td>'.$address.'</td>
                                            <td>'.$t_name.' REG NO :</td>
                                            <td>'.$cust_reg_no.'</td>
                                        </tr>
                                        <tr>
                                            <td>DIVISION :</td>
                                            <td>'.$div_name.'</td>
                                            <td>INV.NO. :   </td>
                                            <td>'.$inv_no.'</td>
                                        </tr>
                                        <tr>
                                            <td>PH.NO. :</td>
                                            <td>'.$ph_no.'</td>
                                            <td>GSTIN/UIN :</td>
                                            <td>'.$gst_no.'</td>
                                        </tr>
                                        <tr>
                                            <td>INV DATE :</td>
                                            <td>'.$inv_date.'</td>
                                            <td>PO No. :</td>
                                            <td>'.$po_no.'</td>
                                        </tr>
                                        <tr>
                                            <td>Contact Person :</td>
                                            <td>'.$contact_person.'</td>
                                            <td colspan=2></td>
                                        </tr>
                                        <tr>
                                            <td>'.$invoice_headeing.' :</td>
                                            <td colspan=3 align=center>For the Treatment of BIO-MEDICAL WASTE</td>
                                        </tr>
                                        <tr>
                                            <td>BILLING PERIOD  :</td>
                                            <td colspan=3 align=center>'.$from_date.' To '.$to_date.'</td>
                                        </tr>
                                        <tr>
                                            <td colspan=4 align=center>
                                                '.$invoice_headeing.' FOR - COLLECTION, STORAGE, TRANSPORTATION, PROCESSING<br/>
                                               AND FINAL DISPOSAL OF BIO-MEDICAL WASTE (SAC Codes : 999424 / 999433)
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan=4 align=center>
                                                <h3>'.$invoice_headeing.'</h3>
                                            </td>
                                        </tr>
                                </table>
                                <table width="100%">
                                    <tr align="center">
                                        <th width="200px">PARTICULARS</th>
                                        <th>Beds</th>
                                        <th>CATEGORY</th>
                                        <th>RECEIVED WEIGHT</th>
                                        <th>ALLOWED WEIGHT </th>
                                        <th>EXCESS WEIGHT</th>
                                        <th>RATE(Rs)</th>
                                        <th>AMOUNT(Rs)</th>
                                    </tr>
                                    <tr>
                                       <td width="300px" >
                                            MONTHLY FIX CHARGE
                                        </td>                                   
                                        <td align="center">'.$temp_cnt.'</td>
                                        <td><b>'.$category_name.'</b></td>
                                        <td align="center"></td>
                                        <td align="center">'.$allowed_wt.'</td>
                                        <td align="center"></td>
                                        <td align="center">'.$rate.'</td>
                                        <td align="right"><b>'.$fix_charges.'</b></td>
                                    </tr>
                                    <tr>
                                        <td width="300px" class="border-black">
                                            EXCESS WEIGHT INVOICING FOR '.$invoice_period.'
                                        </td>                                   
                                        <td align="center">'.$temp_cnt.'</td>
                                        <td><b>'.$category_name.'</b></td>
                                        <td align="center">'.$received_wt.'</td>
                                        <td align="center">'.$allowed_wt.'</td>
                                        <td align="center">'.$excess_wt.'</td>
                                        <td align="center">'.$rate.'</td>
                                        <td align="right"><b>'.$calculated_amt.'</b></td>
                                    </tr>
                                    
                                    <tr>
                                        <td colspan=7><b>CGST ON '.$subtotal.' @ '.$cgst.' % :</b></td>
                                        <td align="right"><b>'.$tax2.'</b></td>
                                     </tr>                              
                                     <tr>
                                        <td colspan=7><b>SGST ON '.$subtotal.' @ '.$sgst.' % :</b></td>
                                        <td align="right"><b>'.$tax3.'</b></td>
                                     </tr>                          
                                     <tr>
                                        <td colspan=7><b>IGST ON '.$subtotal.' @ '.$igst.' % :</b></td>
                                        <td align="right"><b>'.$tax4.'</b></td>
                                     </tr>                      
                                     <tr>
                                        <td colspan=7><b>Total GST ON '.$subtotal.' @ '.$total_per.' % :</b></td>
                                        <td align="right"><b>'.$sum_tax2.'</b></td>
                                     </tr>                  
                                     <tr>
                                        <td colspan=7><b>TOTAL (Rs.) AMOUNT '.$gst.':</b></td>
                                        <td align="right"><b>'.$tot_amt.'</b></td>
                                     </tr>                  
                                     <tr>
                                        <td colspan=7><b>TOTAL BILL FOR PERIOD: '.$bill_period.':</b></td>
                                        <td align="right"><b>'.$tot_amt.'</b></td>
                                     </tr>
                                        
                                    <tr>
                                        <td colspan=7>
                                          <b>NET BALANCE TO BE PAID  '.$t_name.' </b>
                                        </td>
                                        <td align="right">
                                            <b>
                                                  '.$temp_bal.'
                                            </b>
                                        </td>
                                     </tr>
                                </table>
                                <table width="100%">
                                    <tr>
                                        <td width="20%"><b>AMOUNT PAYABLE :</b></td>
                                        <td><b style="font-size: 12px;">'.$amt_pay.'</b></td>
                                    </tr>
                                </table>
                                <table width="100%" >
                                <tr>
                                    <td > <b>
                                        Bank Details for RTGS/NEFT : '.$bank_name.' , '.$branch_name.' , C/A No '.$current_acc_no.' , IFSC : '.$ifsc_code.' , 
                                        MICR Code : '.$micr_code.' , Cheque / DD (favouring: Atul Environmental Solutions Pvt. Ltd.)
                                        Note : Biomedical Waste Management Services to Clinical Establishments are exempted from GST.
                                        </b>
                                    </td>
                                </tr>
                                </table>
                                <table width="100%" >
                                    <tr>
                                        <td width="33%" >
                                           PESPL Registration Details <br />
                                           GSTIN : '.$gstin.' <br> 
                                           Pan No : '.$pan_no.' <br> 
                                        </td>
                                        <td width="33%" >
                                            ANY OBJECTION IN THIS BILL MUST BE RAISED WITHIN SEVEN WORKING DAYS.
                                        </td>
                                        <td align="center" >
                                            <b>This is a Computer generated invoice</b> <br>
                                            <b> and does not require a Signature</b><br /><br>
                                            <b>'.$company_name.'</b>
                                        </td>
                                    </tr>
                                </table>
                                <table width="100%" >
                                    <tr>
                                        <td >
                                            <b>'.$company_name.'</b>
                                            <br>
                                            Operator : Common Bio-Medical Waste Treatment Facility For P.M.C. & P.C.M.C. Area
                                            <br>
                                            Regd. Office : '.$company_add1.'  Tel '.$company_phone.'
                                            <br>
                                            '.$company_add2.' Telefax : '.$company_faxno.' Pune- '.$company_pin.'
                                            <br>
                                            P.C.M.C Site Office : '.$site_address1.'
                                            <br>
                                            '.$site_address2.'
                                            <br>
                                                CIN: U33129PN2005PTC020340 E-mail : '.$company_email.'  Web Site : '.$company_website.'
                                            <br>                                        
                                        </td>
                                    </tr>
                                </table>
                                <table width="100%" >
                                    <tr>
                                        <td >
                                            <font size="1px" ><br />
                                                 <B>*BMW ANNUAL CERTIFICATE WILL BE ISSUED BY PESPL,ONCE IN A YEAR IN THE MONTH OF JANUARY.</B></font>
                                        </td>
                                    </tr>
                                </table>
                                </body>
                                </html>';
                                
                        $this->load->library('m_pdf');
                        $pdf = $this->m_pdf->load();
            
                        $pdf->WriteHTML($html);
            
                        $filename = $occu_name.".pdf";
                   //     $email = "eshan.kulkarni15@gmail.com";
                        
                        $this->load->library('My_PHPMailer');
                        $mail = new PHPMailer();
                        $mail->IsSMTP();
                        $mail->SMTPDebug = 0;
                        $mail->SMTPAuth = TRUE;
                        $mail->SMTPSecure = "ssl";
                        $mail->Port     = 465;  
                        $mail->Username = "pespl.pcmc@passco.in";
                        $mail->Password = "pp@1616*";
                        $mail->Host     = "mail.passco.in";
                        $mail->Mailer   = "smtp";
                        $mail->SetFrom("pespl.pcmc@passco.in", "Atul Environmental Solutions Pvt. Ltd.");
                        $mail->AddReplyTo("pespl.pcmc@passco.in", "Atul Environmental Solutions Pvt. Ltd.");
                        $mail->AddAddress($email);
                        $mail->Subject = "Monthly BMW Invoice for " .$inv_month_yr. " for " .$cust_code;
                        $mail->WordWrap = 80;             
                        $to=$email;
                        
                        $message = "To,<br>";
                        $message .= $doctor_name.'-'.$occu_name.'<br>';
                        $message .= "<br>";
                        $message .= "Please find attached monthly invoice as of ".$inv_month_yr." for treatment of BMW for the period ".$from_date." To ".$to_date.'<br>';
                        $message .= "<br>";
                        $message .= "Please ignore if you have already paid";
                        $message .= "<br>"; 
                        $message .= "<br>";
                        $message .= "Thanks & Regards,";
                        $message .= "Atul Environmental Solutions Pvt. Ltd.  <br /> S. No. 172,173 & 174, Ground floor, <br /> Y. C. M. Hospital Compound, Sant Tukaram Nagar, Pimpri,<br /> Pune 411018. (Maharashtra). Ph. No. 020-27420395,<br /> Fax.- 020 -25467096. Mobile no. +91 7722078077.<br />";
                        $message .= "<br>";
                        $message .= "<br>";
                        $message .= 'Download the attached pdf';
                 
                        $mail->MsgHTML($message);
                        $mail->IsHTML(true);
                        $mail->addStringAttachment($pdf->Output('', 'S'), $filename, $encoding = 'base64', $type = 'application/pdf'); // attachment
                       
                        $sent = $mail->Send();
                        echo $sent;
                        
                        $mpdf->Output($filename,'D'); // For Download        
                    } // end foreach 2                 
                } // end for
            } // end function 
            
            
            // excess wt
            function email_occupier_invoice_excess_weight() {
                    
                $this->load->helper('mybagopeningbalance');
                $this->load->helper('myopeningbalance');
                
                $this->load->model('pmc/company/company_model');
                $data['company']=$this->company_model->get_records();
                foreach($data['company'] as $r) 
                {       
                    $bank_name = $r->bank_name;
                    $branch_name = $r->branch_name;
                    $current_acc_no = $r->current_acc_no;
                    $ifsc_code = $r->ifsc_code;
                    $micr_code = $r->micr_code;
                    $gstin = $r->gst_no;    
                    $pan_no = $r->pan_no;
                    $company_add1 = $r->company_add1;
                    $company_phone= $r->company_telephone;
                    $company_add2 = $r->company_add2;
                    $company_faxno = $r->company_faxno;
                    $company_pin = $r->company_pin;
                    $site_address1 = $r->site_address1;
                    $site_address2 = $r->site_address2;
                    $company_email = $r->company_email  ;
                    $company_website = $r->company_website;
                                
                    if($division=='pmc') {
                         $company_name = "Medical Officer of Health, PCMC";
                    } 
                    else {
                         $company_name = $r->company_name;
                    }
                    
                    if($division!='pespl') {
                        $footer = $r->company_remark;
                    }   
                } 
                
                        
                for ($k = 0; $k < count($_POST['invoice_id']); $k++)
                {
                    $invoice_id = $_POST['invoice_id'][$k];
                    
                    
                    
                    
                    $this->load->model('pmc/invoices/invoices_model');      
                    $data['bill_records']=$this->invoices_model->email_invoice_for_direct_occ($invoice_id);
                        
                    foreach($data['bill_records'] as $row) 
                    {   
                        $occu_name = $row->occu_name;
                        $bar_ref = $row->cust_no;
                        $address = $row->occu_add1." ".$row->occu_add2."<br>".$row->occu_add3." ".$row->occu_add4." - ".$row->occu_pin;
                        $div_name=get_division_name($row->division_id);
                        $inv_no = $row->InvoiceCode;
                        $ph_no = $row->ocuu_tel_resi.$row->occu_tel_office.$row->occu_mobile;
                        $gst_no = $row->gst_number;
                        $inv_date = date('d-M-Y',strtotime($row->InvoiceDate));
                        $inv_month_yr = date('M-Y',strtotime($row->FromDate));
                        $contact_person = $row->contact_person;
                        $po_no = $row->po_no;
                        $cust_reg_no = $row->cust_no;
                        $email = $row->occu_email;
                        $doctor_name = $row->doctor_name;
                        $cust_code = $row->cust_code;
                        
                        $gst_applicable=get_gst_applicable_category($row->category_id);  
                        if($gst_applicable=='Yes') {
                            $invoice_headeing='TAX INVOICE'; 
                        }
                        else {
                            $invoice_headeing='BILL OF SUPPLY'; 
                        }
                        
                        $from_date = date('d-M-Y',strtotime($row->FromDate));
                        $to_date = date('d-M-Y',strtotime($row->ToDate));
                        
                        $category_name=get_category_name($row->category_id);
                        $master_category_name=get_master_category_name($row->category_id);
                        $month=date('m',strtotime($row->ToDate));$yr=date('y',strtotime($row->ToDate));
                        $num = cal_days_in_month(CAL_GREGORIAN, $month, $yr);
                        
                        if($master_category_name=='NURSING HOME') {
                            $temp_val =  '('.$row->BedStrength.' X '.$row->per_day.' X '.$num .')';
                        }
                        
                        $invoice_period =  date('M  Y',strtotime($row->ToDate));
                        $bed_cnt =  $row->beds_count;
                        if($bed_cnt > 0) {
                            $temp_cnt = $bed_cnt;
                        }
                        else {
                            $temp_cnt = "N/A";
                        }   
                        
                        $received_wt = sprintf("%0.3f",$row->TotalWtRecd);
                        $allowed_wt = sprintf("%0.3f",$row->TotalAssuredWeight);
                        $excess_wt = sprintf("%0.3f",$row->ExcessWeightRecd);
                        $rate = sprintf("%0.2f",$row->ExcessRate);
                        $calculated_amt= sprintf("%0.2f",$row->ExcessAmt);
                        $fix_charges=sprintf("%0.2f",$row->charges);
                        
                        if($division=='pespl') {
                            $calculated_amt= sprintf("%0.2f",$row->ExcessAmt);
                            $gst = "GST";
                        }               
                        $cgst = $row->cgst_percentage;
                        $sgst = $row->sgst_percentage;
                        $igst = $row->igst_percentage;
                        $total_per=sprintf("%0.2f",($row->cgst_percentage+$row->sgst_percentage+$row->igst_percentage));
                        $tax2 = sprintf("%0.2f",$tax= $row->cgst_amount);
                        $tax3 = sprintf("%0.2f",$tax= $row->sgst_amount);
                        $tax4 = sprintf("%0.2f",$tax= $row->igst_amount);
                        
                        $sum_tax = $tax2 + $tax3;
                        $sum_tax2 = $tax2 + $tax3 + $tax4;
                        if($row->PendingAmount >=0) {
                                                    $pending_bal=$row->PendingAmount;
                                                     $a="DR "."".sprintf("%0.2f",$row->PendingAmount);
                                                  }
                                                  else {
                                                     $pending_bal=$row->PendingAmount;
                                                      $a="CR "."".sprintf("%0.2f",(-1*$row->PendingAmount));
                                                  }
            
                        
                        
                        $tot_amt= $row->GrandTotal;
                        $bill_period = date('d-M-Y',strtotime($row->ToDate));
                        
                        if($category_name=='NURSING HOME' || $category_name=='PATHOLOGICAL LAB' ) {
                            $tot_amt = $row->SubTotal+(round($row->ServiceTaxRs));
                        } 
                        else {
                            $tot_amt = $row->GrandTotal;
                        }
                        
                        if($tot_amt+$pending_bal<0) {
                            if($division=='pmc') {
                                $t_name = "PCMC";
                            }
                            else {
                                $t_name = "PESPL";
                            }
                            $net_balance=round($tot_amt+$pending_bal);
                            $net_total=sprintf("%0.2f",(-1)*($net_balance));
                            $temp_bal = "CR  ".$net_total;
                        }
                        else {
                            $net_balance=round($tot_amt+$pending_bal);
                            $net_total=sprintf("%0.2f",$net_balance);
                            $temp_bal = "DR  ".$net_total;
                        }
                        
                        if($net_balance <=0) {
                             $amt_pay = 'Nill';
                        } 
                        else {
                            $amt_pay = convert_number_to_words($net_total);
                        }
                        
                        $html='
                            <HTML>
                            
                            <style>
                                table, th, td {
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    font-size: 11px;
                                }
                            </style>
                            
                            <body>
                                            
                                <table width="100%" >
                                      <tr>
                                          <td align=left><img width=100px height=100px src=http://www.greenearthnetwork.in/pcmc/public/images/invoice_logo.png></td>
                                          <td align=right><img width=100px height=100px src=http://www.greenearthnetwork.in/pcmc/public/images/passco_logo.png></td>
                                      </tr>
                                </table>
                                <table width="100%" >
                                        <tr>
                                            <td width="10%">0CCUPIER NAME:</td>
                                            <td width="45%">'.$occu_name.'</td>
                                            <td width="10%">BARCODE REF. :</td>
                                            <td width="35%">'.$bar_ref.'</td>
                                        </tr>                           
                                        <tr>
                                            <td>ADDRESS :</td>
                                            <td>'.$address.'</td>
                                            <td>'.$t_name.' REG NO :</td>
                                            <td>'.$cust_reg_no.'</td>
                                        </tr>
                                        <tr>
                                            <td>DIVISION :</td>
                                            <td>'.$div_name.'</td>
                                            <td>INV.NO. :   </td>
                                            <td>'.$inv_no.'</td>
                                        </tr>
                                        <tr>
                                            <td>PH.NO. :</td>
                                            <td>'.$ph_no.'</td>
                                            <td>GSTIN/UIN :</td>
                                            <td>'.$gst_no.'</td>
                                        </tr>
                                        <tr>
                                            <td>INV DATE :</td>
                                            <td>'.$inv_date.'</td>
                                            <td>PO No. :</td>
                                            <td>'.$po_no.'</td>
                                        </tr>
                                        <tr>
                                            <td>Contact Person :</td>
                                            <td>'.$contact_person.'</td>
                                            <td colspan=2></td>
                                        </tr>
                                        <tr>
                                            <td>'.$invoice_headeing.' :</td>
                                            <td colspan=3 align=center>For the Treatment of BIO-MEDICAL WASTE</td>
                                        </tr>
                                        <tr>
                                            <td>BILLING PERIOD  :</td>
                                            <td colspan=3 align=center>'.$from_date.' To '.$to_date.'</td>
                                        </tr>
                                        <tr>
                                            <td colspan=4 align=center>
                                                '.$invoice_headeing.' FOR - COLLECTION, STORAGE, TRANSPORTATION, PROCESSING<br/>
                                               AND FINAL DISPOSAL OF BIO-MEDICAL WASTE (SAC Codes : 999424 / 999433)
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan=4 align=center>
                                                <h3>'.$invoice_headeing.'</h3>
                                            </td>
                                        </tr>
                                </table>
                                <table width=100%>
                                    <tr align="center">
                                        <th width="200px">PARTICULARS</th>
                                        <th>Beds</th>
                                        <th>CATEGORY</th>
                                        <th>RECEIVED WEIGHT</th>
                                        <th>ALLOWED WEIGHT </th>
                                        <th>EXCESS WEIGHT</th>
                                        <th>RATE(Rs)</th>
                                        <th>AMOUNT(Rs)</th>
                                    </tr>
                                    <tr>
                                        <td width="300px">
                                            EXCESS WEIGHT INVOICING FOR '.$invoice_period.'
                                        </td>                                   
                                        <td align="center">'.$temp_cnt.'</td>
                                        <td><b>'.$category_name.'</b></td>
                                        <td align="center">'.$received_wt.'</td>
                                        <td align="center">'.$allowed_wt.'</td>
                                        <td align="center">'.$excess_wt.'</td>
                                        <td align="center">'.$rate.'</td>
                                        <td align="right"><b>'.$calculated_amt.'</b></td>
                                    </tr>
                                    <tr>
                                        <td colspan=7><b>CGST ON '.$calculated_amt.' @ '.$cgst.' % :</b></td>
                                        <td align="right"><b>'.$tax2.'</b></td>
                                    </tr>                               
                                    <tr>
                                        <td colspan=7><b>SGST ON '.$calculated_amt.' @ '.$sgst.' % :</b></td>
                                        <td align="right"><b>'.$tax3.'</b></td>
                                    </tr>                           
                                    <tr>
                                        <td colspan=7><b>IGST ON '.$calculated_amt.' @ '.$igst.' % :</b></td>
                                        <td align="right"><b>'.$tax4.'</b></td>
                                    </tr>                       
                                    <tr>
                                        <td colspan=7><b>Total GST ON '.$calculated_amt.' @ '.$total_per.' % :</b></td>
                                        <td align="right"><b>'.$sum_tax2.'</b></td>
                                    </tr>                   
                                    <tr>
                                        <td colspan=7><b>TOTAL (Rs.) AMOUNT '.$gst.':</b></td>
                                        <td align="right"><b>'.$tot_amt.'</b></td>
                                     </tr>                  
                                     <tr>
                                        <td colspan=7><b>TOTAL BILL FOR PERIOD: '.$bill_period.':</b></td>
                                        <td align="right"><b>'.$tot_amt.'</b></td>
                                     </tr>
                                     <tr>
                                         <td colspan=7><b>MONTHLY PREVIOUS BALANCE:</b></td>
                                         <td align=right><b>'.$a.'</b></td>
                                     </tr>  
                                     <tr>
                                         <td colspan=7>
                                            <b>NET BALANCE TO BE PAID  '.$t_name.' </b>
                                         </td>
                                         <td align="right">
                                            <b>
                                                  '.$temp_bal.'
                                            </b>
                                         </td>
                                     </tr>
                                </table>
                                <table width="100%">
                                    <tr>
                                        <td width="20%"><b>AMOUNT PAYABLE :</b></td>
                                        <td><b style="font-size: 12px;">'.$amt_pay.'</b></td>
                                    </tr>
                                </table>
                                <table width="100%">
                                    <tr>
                                        <td>
                                            Bank Details for RTGS/NEFT : <b> '.$bank_name.' , '.$branch_name.' , C/A No '.$current_acc_no.' , IFSC : '.$ifsc_code.' , 
                                            MICR Code : '.$micr_code.' , Cheque / DD (favouring Atul Environmental Solutions Pvt. Ltd.)
                                            Note : Biomedical Waste Management Services to Clinical Establishments are exempted from GST.</b>
                                        </td>
                                    </tr>
                                </table>
                                <table width="100%">
                                    <tr>
                                        <td width="33%">
                                           PESPL Registration Details <br />
                                           GSTIN : '.$gstin.' <br> 
                                           Pan No : '.$pan_no.' <br> 
                                        </td>
                                        <td width="33%">
                                            ANY OBJECTION IN THIS BILL MUST BE RAISED WITHIN SEVEN WORKING DAYS.
                                        </td>
                                        <td align="center">
                                            <b>This is a Computer generated invoice</b> <br>
                                            <b> and does not require a Signature</b><br /><br>
                                            <b>'.$company_name.'</b>
                                        </td>
                                    </tr>
                                </table>
                                <table width="100%"> 
                                    <tr>
                                        <td>
                                            <b>'.$company_name.'</b>
                                            <br>
                                            Operator : Common Bio-Medical Waste Treatment Facility For P.M.C. & P.C.M.C. Area
                                            <br>
                                            Regd. Office : '.$company_add1.'  Tel '.$company_phone.'
                                            <br>
                                            '.$company_add2.' Telefax : '.$company_faxno.' Pune- '.$company_pin.'
                                            <br>
                                            P.C.M.C Site Office : '.$site_address1.'
                                            <br>
                                            '.$site_address2.'
                                            <br>
                                                CIN: U33129PN2005PTC020340 E-mail : '.$company_email.'  Web Site : '.$company_website.'
                                            <br>                                        
                                        </td>
                                    </tr>
                                    
                                </table>
                                <table width="100%">
                                    <tr>
                                        <td>
                                            <font size="1px"><br />
                                                 <B>*BMW ANNUAL CERTIFICATE WILL BE ISSUED BY PESPL,ONCE IN A YEAR IN THE MONTH OF JANUARY.</B></font>
                                        </td>
                                    </tr>
                                </table>
                               </body></html>';
                                               
                        $this->load->library('m_pdf');
                        $pdf = $this->m_pdf->load();
                        $pdf->WriteHTML($html);
                        $filename = $occu_name.".pdf";
                //        $email = "eshan.kulkarni15@gmail.com";
                    
                        $this->load->library('My_PHPMailer');
                        $mail = new PHPMailer();
                        $mail->IsSMTP();
                        $mail->SMTPDebug = 0;
                        $mail->SMTPAuth = TRUE;
                        $mail->SMTPSecure = "ssl";
                        $mail->Port     = 465;  
                        $mail->Username = "pespl.pcmc@passco.in";
                        $mail->Password = "pp@1616*";
                        $mail->Host     = "mail.passco.in";
                        $mail->Mailer   = "smtp";
                        $mail->SetFrom("pespl.pcmc@passco.in", "Atul Environmental Solutions Pvt. Ltd.");
                        $mail->AddReplyTo("pespl.pcmc@passco.in", "Atul Environmental Solutions Pvt. Ltd.");
                        $mail->AddAddress($email);
                        $mail->Subject = "Excess Weight Invoice for " .$inv_month_yr. " for " .$cust_code;
                        $mail->WordWrap = 80;             
                        $to=$email;
                        
                        $message = "To,<br>";
                        $message .= $doctor_name.'-'.$occu_name;
                        $message .= "<br>";
                        $message .= "<br>";
                        $message .= "Please find attached excess weight invoice as of ".$inv_month_yr." for treatment of BMW for the period ".$from_date." To ".$to_date.'<br>';
                        $message .= "<br>";
                        $message .= "<br>";
                        $message .= "Please ignore if you have already paid";
                        $message .= "<br>";
                        $message .= "<br>"; 
                        $message .= "Thanks & Regards,";
                        $message .= "<br>";
                        $message .= "<br>";
                        $message .= "Atul Environmental Solutions Pvt. Ltd.  <br /> S. No. 172,173 & 174, Ground floor, <br /> Y. C. M. Hospital Compound, Sant Tukaram Nagar, Pimpri,<br /> Pune 411018. (Maharashtra). Ph. No. 020-27420395,<br /> Fax.- 020 -25467096. Mobile no. +91 7722078077.<br />";
                        $message .= "<br>";
                        $message .= "<br>";
                        $message .= 'Download the attached pdf';
                        
                        $mail->MsgHTML($message);
                        $mail->IsHTML(true);
                        $mail->addStringAttachment($pdf->Output('', 'S'), $filename, $encoding = 'base64', $type = 'application/pdf'); // attachment
                       
                        $sent = $mail->Send();
                        echo $sent;
                        
                        $mpdf->Output($filename,'D'); // For Download
                    }
                }     
            }
            
            // pcmc excess wt inv.
            function email_excess_weight_invoice_pcmc() {
       
                $this->load->helper('mybagopeningbalance');
                $this->load->helper('myopeningbalance');
                for ($k = 0; $k < count($_POST['invoice_id']); $k++)
                {
                    $invoice_id = $_POST['invoice_id'][$k];
                    
                    $this->load->model('pmc/invoices/invoices_model');      
                    $data['bill_records']=$this->invoices_model->email_invoice_for_direct_occ($invoice_id);
                        
                    foreach($data['bill_records'] as $row) 
                    {   
                        $occu_name = $row->occu_name;
                        $bar_ref = $row->cust_no;
                        $address = $row->occu_add1.' '.$row->occu_add2."<br>".$row->occu_add3.' '.$row->occu_add4." - ".$row->occu_pin;
                        $div_name=get_division_name($row->division_id);
                        $inv_no = $row->InvoiceCode;
                        $ph_no = $row->ocuu_tel_resi.$row->occu_tel_office.$row->occu_mobile;
                        $gst_no = $row->gst_number;
                        $inv_date = date('d-M-Y',strtotime($row->InvoiceDate));
                        $pcmc_outward_date = date('d-M-Y',strtotime($row->pcmc_outward_date));
                        $inv_month_yr = date('M-Y',strtotime($row->FromDate));
                        $contact_person = $row->contact_person;
                        $po_no = $row->po_no;
                        $cust_reg_no = $row->cust_no;
                        $email = $row->occu_email;
                        $doctor_name = $row->doctor_name;
                        $cust_code = $row->cust_code;
                        
                        $gst_applicable=get_gst_applicable_category($row->category_id);  
                        if($gst_applicable=='Yes') {
                            $invoice_headeing='TAX INVOICE'; 
                        }
                        else {
                            $invoice_headeing='BILL OF SUPPLY'; 
                        }
                       
                        $from_date = date('d-M-Y',strtotime($row->FromDate));
                        $to_date = date('d-M-Y',strtotime($row->ToDate));
                        
                        $category_name=get_category_name($row->category_id);
                        $master_category_name=get_master_category_name($row->category_id);
                        $month=date('m',strtotime($row->ToDate));$yr=date('y',strtotime($row->ToDate));
                        $num = cal_days_in_month(CAL_GREGORIAN, $month, $yr);
                       
                        
                        /*
                        
                        if($master_category_name=="NURSING HOME") {
                            $temp_val =  '('.$row[20].' X '.$row[17].' X '.$num .')';
                        }
                        else {
                            
                        }
                        
                         */
                        
                        $invoice_period =  date('M  Y',strtotime($row->ToDate));
                        $bed_cnt =  $row->beds_count;
                        if($bed_cnt > 0) {
                            $temp_cnt = $bed_cnt;
                        }
                        else {
                            $temp_cnt = "N/A";
                        }   
                        
                        $received_wt = sprintf("%0.3f",$row->TotalWtRecd);
                        $allowed_wt = sprintf("%0.3f",$row->TotalAssuredWeight);
                        $excess_wt = sprintf("%0.3f",$row->ExcessWeightRecd);
                        $rate = sprintf("%0.2f",$row->ExcessRate);
                        $calculated_amt= sprintf("%0.2f",$row->ExcessAmt);
                        $GrandTotal= sprintf("%0.2f",$row->GrandTotal);
                        $fix_charges=sprintf("%0.2f",$row->charges);
                        $pcmc_outward_no=$row->pcmc_outward_no;
                        
                        if($division=='pespl') {
                            $calculated_amt= sprintf("%0.2f",$row->ExcessAmt);
                            $gst = "GST";
                        }               
                        $cgst = $row->cgst_percentage;
                        $sgst = $row->sgst_percentage;
                        $igst = $row->igst_percentage;
                        
                        $tax2 = sprintf("%0.2f",$tax= $row->cgst_amount);
                        $tax3 = sprintf("%0.2f",$tax= $row->sgst_amount);
                        $tax4 = sprintf("%0.2f",$tax= $row->igst_amount);
                        
                        $sum_tax = $tax2 + $tax3;
                        $sum_tax2 = $tax2 + $tax3 + $tax4;
                        if($row->PendingAmount >=0) 
                        {
                        $pending_bal=$row->PendingAmount;
                         $a="DR "."".sprintf("%0.2f",$row->PendingAmount);
                        }
                        else {
                         $pending_bal=$row->PendingAmount;
                          $a="CR "."".sprintf("%0.2f",(-1*$row->PendingAmount));
                        }
            
                        
                        
                        $tot_amt= $row->GrandTotal;
                        $bill_period = date('d-M-Y',strtotime($row->ToDate));
                        
                        
                        
                        if($tot_amt+$pending_bal<0) {
                            if($division=='pmc') {
                                $t_name = "PCMC";
                            }
                            else {
                                $t_name = "PESPL";
                            }
                            $net_balance=round($tot_amt+$pending_bal);
                            $net_total=sprintf("%0.2f",(-1)*($net_balance));
                            $temp_bal = "CR  ".$net_total;
                        }
                        else {
                            $net_balance=round($tot_amt+$pending_bal);
                            $net_total=sprintf("%0.2f",$net_balance);
                            $temp_bal = "DR  ".$net_total;
                        }
                        
                        if($net_balance <=0) {
                             $amt_pay = 'Nill';
                        } 
                        else {
                            $amt_pay = convert_number_to_words($net_total);
                        }
                        
                        $html='
                                <HTML>
                                <body>
                                <style>
                                    table, th,{
                                        border: 1px solid black;
                                        border-collapse: collapse;
                                        font-size: 11px;
                                    }
                                </style>
                                <table width="100%">
                                    <tr>
                                          <td width="50px">
                                          <img width=50px height=100px src=http://www.greenearthnetwork.in/pcmc/public/images/pcmc_logo.jpg>
                                          </td>
                                          <td align=right>
                                                Pimpri Chinchwad Municipal Corporation, Pimpri Pune 18 <br /> 
                                                Medical Department, Head Office <br /> 
                                                PCMC Outward No: '.$pcmc_outward_no.',<br />
                                                Date: '.$pcmc_outward_date.' <br />
                                          </td>
                                    </tr>
                                 </table>
                                 <table width="100%">   
                                    <tr>    
                                      <td>To, <br />'.$occu_name.'-'.$address.'</td>
                                    </tr>
                                    <br /><br />
                                    <tr>
                                      <td>Subject:Billing for excess weight of bio medical waste(B.M.W)</td>
                                    </tr>
                                    <br /><br />
                                    <tr>
                                        <td>
                                            Dear Sir/Madam,<br />
                                            Your Health Care Establishment is registered with the Medical Department of 
                                            Pimpri Chinchwad Municipal corporation vide registration number '.$bar_ref.' 
                                            hence every month Ms Atul Environmental Solutions Pvt Ltd collects Bio Medical 
                                            Waste from you.  
                                            Below mentioned is the extra bio medical waste (more than agreed/allowed weight) 
                                            that was collected from your establishment during the period
                                            '.$from_date.' to '.$to_date.'
                                        </td>
                                    </tr>
                                    <br /><br />
                                </table>
                                <table width="100%">
                                    <tr align="center">
                                        <th>Excess Weight(Kg.)</th>
                                        <th>Rate per kg(Rs.)</th>
                                        <th>Amount(Rs.)</th>
                                        <th>Previous outstanding(Rs.)</th>
                                        <th>Total Amount(Rs.)</th>
                                    </tr>
                                    <tr>
                                        <td align="center" style="border: 1px solid">'.$excess_wt.'</td>
                                        <td align="center" style="border: 1px solid">'.$rate.'</td>
                                        <td align="center" style="border: 1px solid">'.$calculated_amt.'</td>
                                        <td align="center" style="border: 1px solid">'.$a.'</td>
                                        <td align="right" style="border: 1px solid"><b>'.$temp_bal.'</b></td>
                                    </tr>
                                </table>
                                <table width="100%">
                                    <tr>
                                        <td>
                                            The total outstanding for excess weight collected between '.$from_date.' to '.$to_date.' 
                                            and that of previous unpaid bills as on '.$to_date.' is Rs. '.$temp_bal.' in words 
                                            <b>'.$amt_pay.'</b> as displayed in the above table. 
                                            You are requested to clear your total outstanding either by cash or demand draft 
                                            (Commissioner PCMC) at Medical Department of Pimpri Chinchwad Municipal Corporation 
                                            within 7 days of receipt of this bill. 
                                        </td>
                                    </tr>
                               </table>
                               </body></html>';
                               
                                $this->load->library('m_pdf');
                                $pdf = $this->m_pdf->load();
                                $pdf->WriteHTML($html);
                                
                                $filename = $occu_name.".pdf";
                   //             $email = "eshan.kulkarni15@gmail.com";
                                                 
                                $this->load->library('My_PHPMailer');
                                $mail = new PHPMailer();
                                $mail->IsSMTP();
                                $mail->SMTPDebug = 0;
                                $mail->SMTPAuth = TRUE;
                                $mail->SMTPSecure = "ssl";
                                $mail->Port     = 465;  
                                $mail->Username = "pespl.pcmc@passco.in";
                                $mail->Password = "pp@1616*";
                                $mail->Host     = "mail.passco.in";
                                $mail->Mailer   = "smtp";
                                $mail->SetFrom("pespl.pcmc@passco.in", "Atul Environmental Solutions Pvt. Ltd.");
                                $mail->AddReplyTo("pespl.pcmc@passco.in", "Atul Environmental Solutions Pvt. Ltd.");
                                $mail->AddAddress($email);
                                $mail->Subject = "Billing for excess weight of bio medical waste(B.M.W) for " .$inv_month_yr. " for " .$cust_code;
                                $mail->WordWrap = 80;             
                                $to=$email;
                                
                                $message = "To,<br>";
                                $message .= $occu_name.'-'.$address;
                                $message .= "<br>";
                                $message .= "<br>";
                                $message .= "Please find attached excess weight invoice as of ".$inv_month_yr." for treatment of BMW for the period ".$from_date." To ".$to_date.'<br>';
                                $message .= "<br>";
                                $message .= "Please ignore if you have already paid";
                                $message .= "<br>";
                                $message .= "<br>"; 
                                $message .= "Thanks & Regards,";
                                $message .= "<br>";
                                $message .= "<br>";
                                $message .= "Health Department,";
                                $message .= "<br>";
                                $message .= "<br>";
                                $message .= "Atul.";
                                $message .= "<br>";
                                $message .= "<br>";
                                $message .= 'Download the attached pdf';
                                
                                $mail->MsgHTML($message);
                                $mail->IsHTML(true);
                                $mail->addStringAttachment($pdf->Output('', 'S'), $filename, $encoding = 'base64', $type = 'application/pdf'); // attachment
                               
                                $sent = $mail->Send();
                                echo $sent;
                                
                                $mpdf->Output($filename,'D'); // For Download
                               
                            } // end foreach 2                  
                        } // end for
                    } // end function
                    
                    
                    // pcmc yearly inv.
                    function email_yearly_invoice_pcmc() {
        
                        $this->load->helper('mybagopeningbalance');
                        $this->load->helper('myopeningbalance');
                        for ($k = 0; $k < count($_POST['invoice_id']); $k++)
                        {
                            $invoice_id = $_POST['invoice_id'][$k];
                            
                            $this->load->model('pmc/invoices/invoices_model');      
                            $data['bill_records']=$this->invoices_model->email_invoice_for_direct_occ($invoice_id);
                                
                            foreach($data['bill_records'] as $row) 
                            {   
                                $occu_name = $row->occu_name;
                                $bar_ref = $row->cust_no;
                                $address = $row->occu_add1.' '.$row->occu_add2."<br>".$row->occu_add3.' '.$row->occu_add4." - ".$row->occu_pin;
                                $div_name=get_division_name($row->division_id);
                                $inv_no = $row->InvoiceCode;
                                $ph_no = $row->ocuu_tel_resi.$row->occu_tel_office.$row->occu_mobile;
                                $gst_no = $row->gst_number;
                                $inv_date = date('d-M-Y',strtotime($row->InvoiceDate));
                                $pcmc_outward_date = date('d-M-Y',strtotime($row->pcmc_outward_date));
                                $inv_month_yr = date('M-Y',strtotime($row->FromDate));
                                $contact_person = $row->contact_person;
                                $po_no = $row->po_no;
                                $cust_reg_no = $row->cust_no;
                                $email = $row->occu_email;
                                $doctor_name = $row->doctor_name;
                                $cust_code = $row->cust_code;
                                
                                $gst_applicable=get_gst_applicable_category($row->category_id);  
                                if($gst_applicable=='Yes') {
                                    $invoice_headeing='TAX INVOICE'; 
                                }
                                else {
                                    $invoice_headeing='BILL OF SUPPLY'; 
                                }
                                
                                $from_date = date('d-M-Y',strtotime($row->FromDate));
                                $to_date = date('d-M-Y',strtotime($row->ToDate));
                                
                                $category_name=get_category_name($row->category_id);
                                $master_category_name=get_master_category_name($row->category_id);
                                $month=date('m',strtotime($row->ToDate));$yr=date('y',strtotime($row->ToDate));
                                $num = cal_days_in_month(CAL_GREGORIAN, $month, $yr);
                                
                                if($master_category_name=='NURSING HOME') {
                                    $temp_val =  '('.$row[20].' X '.$row[17].' X '.$num .')';
                                }
                                
                                $invoice_period =  date('M  Y',strtotime($row->ToDate));
                                $bed_cnt =  $row->beds_count;
                                if($bed_cnt > 0) {
                                    $temp_cnt = $bed_cnt;
                                }
                                else {
                                    $temp_cnt = "N/A";
                                }   
                                
                                $received_wt = sprintf("%0.3f",$row->TotalWtRecd);
                                $allowed_wt = sprintf("%0.3f",$row->TotalAssuredWeight);
                                $excess_wt = sprintf("%0.3f",$row->ExcessWeightRecd);
                                $rate = sprintf("%0.2f",$row->ExcessRate);
                                $calculated_amt= sprintf("%0.2f",$row->ExcessAmt);
                                $GrandTotal= sprintf("%0.2f",$row->GrandTotal);
                                $fix_charges=sprintf("%0.2f",$row->charges);
                                $pcmc_outward_no=$row->pcmc_outward_no;
                                
                                if($division=='pespl') {
                                    $calculated_amt= sprintf("%0.2f",$row->ExcessAmt);
                                    $gst = "GST";
                                }               
                                $cgst = $row->cgst_percentage;
                                $sgst = $row->sgst_percentage;
                                $igst = $row->igst_percentage;
                                
                                $tax2 = sprintf("%0.2f",$tax= $row->cgst_amount);
                                $tax3 = sprintf("%0.2f",$tax= $row->sgst_amount);
                                $tax4 = sprintf("%0.2f",$tax= $row->igst_amount);
                                
                                $sum_tax = $tax2 + $tax3;
                                $sum_tax2 = $tax2 + $tax3 + $tax4;
                                if($row->PendingAmount >=0) 
                                {
                                $pending_bal=$row->PendingAmount;
                                 $a="DR "."".sprintf("%0.2f",$row->PendingAmount);
                              }
                              else {
                                 $pending_bal=$row->PendingAmount;
                                  $a="CR "."".sprintf("%0.2f",(-1*$row->PendingAmount));
                              }
                    
                                
                                
                                $tot_amt= $row->GrandTotal;
                                $bill_period = date('d-M-Y',strtotime($row->ToDate));
                                
                                
                                
                                if($tot_amt+$pending_bal<0) {
                                    if($division=='pmc') {
                                        $t_name = "PCMC";
                                    }
                                    else {
                                        $t_name = "PESPL";
                                    }
                                    $net_balance=round($tot_amt+$pending_bal);
                                    $net_total=sprintf("%0.2f",(-1)*($net_balance));
                                    $temp_bal = "CR  ".$net_total;
                                }
                                else {
                                    $net_balance=round($tot_amt+$pending_bal);
                                    $net_total=sprintf("%0.2f",$net_balance);
                                    $temp_bal = "DR  ".$net_total;
                                }
                                
                                if($net_balance <=0) {
                                     $amt_pay = 'Nill';
                                } 
                                else {
                                    $amt_pay = convert_number_to_words($net_total);
                                }
                                
                                $html='
                                        <HTML>
                                        <body>
                                        <style>
                                            table, th, {
                                                border: 1px solid black;
                                                border-collapse: collapse;
                                                font-size: 11px;
                                            }
                                        </style>
                                        <table width="100%">
                                            <tr>
                                                  <td width="50px">
                                                  <img width=50px height=100px src=http://www.greenearthnetwork.in/pcmc/public/images/pcmc_logo.jpg>
                                                  </td>
                                                  <td align=right>
                                                        Pimpri Chinchwad Municipal Corporation, Pimpri Pune 18 <br /> 
                                                        Medical Department, Head Office <br /> 
                                                        PCMC Outward No: '.$pcmc_outward_no.',<br />
                                                        Date: '.$pcmc_outward_date.' <br />
                                                  </td>
                                            </tr>
                                         </table>
                                         <table width="100%">   
                                            <tr>    
                                              <td>To, <br />'.$occu_name.'-'.$address.'</td>
                                            </tr>
                                            <br /><br />
                                            <tr>
                                              <td>Subject:Yearly Invoice of bio medical waste(B.M.W)</td>
                                            </tr>
                                            <br /><br />
                                            <tr>
                                                <td>
                                                    Dear Sir/Madam,<br />
                                                    Your Health Care Establishment is registered with the Medical Department of 
                                                    Pimpri Chinchwad Municipal corporation vide registration number '.$bar_ref.' 
                                                    hence every month Ms Atul Environmental Solutions Pvt Ltd collects Bio Medical 
                                                    Waste from you.  
                                                    Below mentioned is the extra bio medical waste (more than agreed/allowed weight) 
                                                    that was collected from your establishment during the period
                                                    '.$from_date.' to '.$to_date.'
                                                </td>
                                            </tr>
                                            <br /><br />
                                        </table>
                                        <table cellspacing=0 width=100%>
                                            <tr align="center" >
                                                <th width="200px">PARTICULARS</th>
                                                <th>CATEGORY</th>
                                                <th>ALLOWED WEIGHT <br /> '.$temp_val.' </th>
                                                <th>Beds</th>
                                                <th>RATE(Rs)</th>
                                                <th>AMOUNT(Rs)</th>
                                            </tr>
                                            <tr>
                                                <td width="300px" style="border: 1px solid">
                                                    STANDARD INVOICING FOR '.$invoice_period.'
                                                </td>                                   
                                                <td style="border: 1px solid"><b>'.$category_name.'</b></td>
                                                <td style="border: 1px solid">'.$allowed_wt.'</td>
                                                <td style="border: 1px solid">'.$temp_cnt.'</td>
                                                <td style="border: 1px solid">'.$rate.'</td>
                                                <td style="border: 1px solid"><b>'.$SubTotal.'</b></td>
                                            </tr>
                                        </table>
                                        <table cellspacing=0 width=100%>
                                            <tr>
                                                <td>
                                                    The total outstanding for excess weight collected between '.$from_date.' to '.$to_date.' 
                                                    and that of previous unpaid bills as on '.$to_date.' is Rs. '.$temp_bal.' in words 
                                                    <b>'.$amt_pay.'</b> as displayed in the above table. 
                                                    You are requested to clear your total outstanding either by cash or demand draft 
                                                    (Commissioner PCMC) at Medical Department of Pimpri Chinchwad Municipal Corporation 
                                                    within 7 days of receipt of this bill. 
                                                </td>
                                            </tr>
                                       </table>
                                       </body></html>';
                                       
                                        $this->load->library('m_pdf');
                                        $pdf = $this->m_pdf->load();
                                        $pdf->WriteHTML($html);
                                        
                                        $filename = $occu_name.".pdf";
                             //           $email = "eshan.kulkarni15@gmail.com";
                                                            
                                        $this->load->library('My_PHPMailer');
                                        $mail = new PHPMailer();
                                        $mail->IsSMTP();
                                        $mail->SMTPDebug = 0;
                                        $mail->SMTPAuth = TRUE;
                                        $mail->SMTPSecure = "ssl";
                                        $mail->Port     = 465;  
                                        $mail->Username = "pespl.pcmc@passco.in";
                                        $mail->Password = "pp@1616*";
                                        $mail->Host     = "mail.passco.in";
                                        $mail->Mailer   = "smtp";
                                        $mail->SetFrom("pespl.pcmc@passco.in", "Atul Environmental Solutions Pvt. Ltd.");
                                        $mail->AddReplyTo("pespl.pcmc@passco.in", "Atul Environmental Solutions Pvt. Ltd.");
                                        $mail->AddAddress($email);
                                        $mail->Subject = "Yearly Invoice of bio medical waste(B.M.W) for " .$inv_month_yr. " for " .$cust_code;
                                        $mail->WordWrap = 80;             
                                        $to=$email;
                                        
                                        $message = "To,<br>";
                                        $message .= $occu_name.'-'.$address;
                                        $message .= "<br>";
                                        $message .= "<br>";
                                        $message .= "Please find attached excess weight invoice as of ".$inv_month_yr." for treatment of BMW for the period ".$from_date." To ".$to_date.'<br>';
                                        $message .= "<br>";
                                        $message .= "Please ignore if you have already paid";
                                        $message .= "<br>";
                                        $message .= "<br>"; 
                                        $message .= "Thanks & Regards,";
                                        $message .= "<br>";
                                        $message .= "<br>";
                                        $message .= "Health Department,";
                                        $message .= "<br>";
                                        $message .= "<br>";
                                        $message .= "Atul.";
                                        $message .= "<br>";
                                        $message .= "<br>";
                                        $message .= 'Download the attached pdf';
                                   
                                        $mail->MsgHTML($message);
                                        $mail->IsHTML(true);
                                        $mail->addStringAttachment($pdf->Output('', 'S'), $filename, $encoding = 'base64', $type = 'application/pdf'); // attachment
                                       
                                        $sent = $mail->Send();
                                        echo $sent;
                                        
                                        $mpdf->Output($filename,'D'); // For Download
                                       
                                    } // end foreach 2                  
                                } // end for
                            } // end function
                    
        



}?>
