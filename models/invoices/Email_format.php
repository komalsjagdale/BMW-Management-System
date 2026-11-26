<?php 
class Email_format extends CI_Model
{
				
    function get_yearly_email_content($unique_code,$occupier_id,$cust_code,$occu_name,$InvoiceCode,$InvoiceDate,$occu_info,$address,$from,$to,$days,$category_name,$allowed_wt,$beds,$bed_rate,$total_allowed_wt,$rate,$amt,$subtotal,$cgst_percentage,$cgst_amount,$sgst_percentage,$sgst_amount,$igst_percentage,$igst_amount,$total_gst,$tot_amt,$DiscRs,$pending_bal,$type,$net_total,$company_gst_no,$company_pan_no,$company_name,$company_add1,$company_add2,$company_header,$company_logo,$company_footer,$invoice_ref_no,$hsn_code,$cust_gst_number,$cust_pan_number)
	{ 
             	$companyhead='';$companyfoot = "";
		$print_header= $this->input->post('print_header');
		//if($print_header=='yes') { 
		$head='data:' .';base64,' . base64_encode($company_header);
		$foot='data:' .';base64,' . base64_encode($company_footer);
		$companyhead= "<table width=100% >			  
				       <tr> 
					  <td> <img src=".$head." height='120px' width='100%' /></td>
					</tr>
				</table>";
	        $companyfoot = "<table width=100%>
					<tr>
					    <td align=center>
					       <img src=$foot width=800px />
					    </td>
					</tr>
			        </table>";
		// } 


		$c_logo = base64_encode($company_logo);
		$c_header = 'data:' .';base64,' . base64_encode($company_header);       
		if($unique_code=='MH01') //thane
		{
			$py= date('Y');
			$pm= date('m',strtotime($to));
			if($pm=='09') $pmonth='Oct';
			else $pmonth ='Apr';
			
			$note_period= $pmonth.' '.$py;
			$invoice_ref_no=str_replace("#period","$note_period","$invoice_ref_no");

			$this->load->helper('myopeningbalance');

			$discount_detils=get_Onlinediscount_amount($occupier_id);	
			$discount=0; $days_tot=0;$onlinrdiscount_tr='';$finalAmt=0;$discount_amount=0;
			foreach($discount_detils as $r)
			{
				$inv_date = $r->InvoiceDate;
				$inv_from_date= $r->FromDate;
				$inv_to_date= $r->ToDate;
				$discount=$r->discount;
				
				$today=  date('Y-m-d');			
				$datetime1 = date_create($inv_date);
				$datetime2 = date_create($today);
				$interval = date_diff($datetime1,$datetime2);
				$days_tot = $interval->format('%a');		
			}
			/*$isDiscount_applicable=  get_online_discount_count($occupier_id, date('Y'));
			if($isDiscount_applicable>=0)
			{
				$net_balance=$tot_amt+$pending_bal;
		    		if(($days_tot<=30) && (date('m')=='04')  && ($net_balance >$discount))
				{
					$discount_amount=$discount;
					$onlinrdiscount_tr= "<tr><td></td><td></td><td align=center>Discount(If paid before 30 Apr".date('Y').")</td>
					     <td align=right>".sprintf("%0.2f",$discount_amount)."</td></tr>";
			
				}
				else if(($days_tot<=30) && (date('m')=='10')  && ($net_balance >$discount))
				{
					$discount_amount=$discount;
					$onlinrdiscount_tr=  "<tr><td></td><td></td><td align=center>Discount(If paid before 30 Oct".date('Y').")</td>
					      <td align=right>".sprintf("%0.2f",$discount_amount)."</td></tr>";
			
			 	} else $discount_amount=0;
			 }*/
			if($discount_amount>0)
			{
				$finalAmt=sprintf("%0.2f",$tot_amt+$pending_bal-$discount_amount);
			}
			else { $finalAmt=sprintf("%0.2f",$tot_amt+$pending_bal); }

			$child_record = print_yearly_invoice_for_child($occupier_id,$from,$to);
		 	$cld_SubTotal=0; $cld_cgst_percentage=0; $cld_cgst_amount=0; $cld_sgst_percentage=0; $cld_sgst_amount=0; $cld_igst_percentage=0; $cld_igst_amount=0;
		 	$cld_disc=0; $cldGrandTotal=0; $child_inv_details='';
		 	foreach($child_record as $cld)
			{
				$cld_SubTotal= sprintf("%0.2f",$cld->SubTotal);
				$child_period = substr($cld->FromDate, 0, 4)." - ".substr($cld->ToDate, 0, 4);
				$child_inv_details = $child_inv_details."
				  <tr>
				  		<td align=center>BMW DISPOSAL FOR $child_period</td>
				  		<td align=center>$cld_SubTotal</td>
				  </tr>";
				  
			    	$cld_cgst_percentage=$cld->cgst_percentage; $cld_cgst_amount=$cld->cgst_amount; 
				$cld_sgst_percentage=$cld->sgst_percentage; $cld_sgst_amount=$cld->sgst_amount;
				$cld_igst_percentage=$cld->igst_percentage; $cld_igst_amount=$cld->igst_amount;
				$cld_disc = $cld->DiscRs ; 
				$cldGrandTotal=$cld->GrandTotal; 
			}
			
			$subtotal=$subtotal+$cld_SubTotal;
			$cgst_percentage=$cgst_percentage+$cld_cgst_percentage;
			$cgst_amount=$cgst_amount+$cld_cgst_amount;
			$sgst_percentage=$sgst_percentage+$cld_sgst_percentage;
			$sgst_amount=$sgst_amount+$cld_sgst_amount;
			$igst_percentage=$igst_percentage+$cld_igst_percentage;
			$igst_amount=$igst_amount+$cld_igst_amount;
			$total_gst=$total_gst+$cld_cgst_amount+$cld_sgst_amount+$cld_igst_amount;
			$DiscRs=sprintf("%0.2f",($DiscRs+$cld_disc));
			$tot_amt=$tot_amt+$cldGrandTotal;
    								
			$html="<HTML>
    		        	<style>
                            table, th, td {
                                border: 1px solid black;
                                border-collapse: collapse;
                                font-size: 11px;
                            }
                        </style>
    		            <body>
    		            
                        	<table width=100% height='200px' border=1px cellpadding=3>
		  		<tr>
		  			<td align=center><b><font style=font-size:150%;>
						<img src=".$head." height='120px' width='100%' />
					</td>
				</tr>
			  	</table>
				<table width=100%>
					<tr>
				  		<td align=left>Invoice Code :&nbsp;&nbsp;&nbsp;&nbsp; $InvoiceCode </td>    						  		
				  		
						<td align=right>Invoice Date :&nbsp;&nbsp;&nbsp;&nbsp; $InvoiceDate </td>    								
					</tr>
				</table>
    						
    						
				<table width=100%>		
					<tr>
						<td><b>Occupier:</b> $occu_info</td>
					</tr>
				</table>
				<table width=100%> 	
					<tr>
						<td colspan=2><b>Address:</b> $address</td>
					</tr>
				  	
				</table>
				<table width=100%> 	
					<tr>
					<td align=center>
					<b>INVOICE FOR-COLLECTION, STORAGE, TRANSPORTATION, PROCESSING AND FINAL DISPOSAL OF BIO-MEDICAL WASTE</b>
					</td>
					 </tr>    							
				</table>
				<table width=100%> 	
					<tr>
				        <thead>
				                        <td align=center width=500px>PARTICULARS</td>
				                        <td align=center >HSN Code</td>
				                        <td align=center  colspan=2>AMOUNT</td>
				        </thead>
					</tr>  			
				  		<tr>
				  			<td align=center>
								BMW DISPOSAL FOR &nbsp;&nbsp; $from - $to 
							</td>
							<td align=right><b>$hsn_code</b></td>
							<td align=right colspan=2><b>$amt</b></td>
						</tr>  		
				  		$child_inv_details
				  		<tr >
							<td></td>  
							<td></td>
				  			<td align=center>Sub Total</td>
				  			<td align=right>$subtotal</td>
				  		</tr>
						<tr >
							<td></td>  
							<td></td>
				  			<td align=center>CGST $cgst_percentage (%)
				  			<td align=right>$cgst_amount</td>
				  		</tr>
				  		<tr >
							<td></td>  
							<td></td>
				  			<td align=center>SGST $sgst_percentage (%)
				  			<td align=right>$sgst_amount</td>
				  		</tr>
				  		<tr >
							<td></td>  
							<td></td>
				  			<td align=center>IGST $igst_percentage(%)
				  			<td align=right>$igst_amount</td>
				  		</tr>
				  		<tr >  	
							<td></td>  
							<td></td>		
				  			<td align=center>Total GST </td>
				  			<td align=right>$total_gst</td>
				  		</tr>
				  		<tr>
							<td></td>  
							<td></td>
							<td align=center><b>Discount </b></td>
							<td align=right><b>$DiscRs</b></td>
						</tr>
				  		<tr>
							<td></td>  
							<td></td>
							<td align=center><b>TOTAL BILL </b></td>
							<td align=right><b>$tot_amt</b></td>
						</tr>
						<tr >
				  			<td></td> 
							<td></td>  
							<td align=center height=20px>PENDING BALANCE:</td>  		
				  			<td align=right>$pending_bal</td>
				  		</tr>
						$onlinrdiscount_tr
				  		<tr>
								<td></td>  
								<td></td>
								<td align=center><b>NET BALANCE</b></td>
								<td align=right><b style=font-size: 12px;>&nbsp;&nbsp;$finalAmt</b>
							</td>
						</tr>
				  		<tr >
				  			<td colspan=4><b>AMOUNT PAYABLE :</b> <b style=font-size: 12px;>$net_total</b></td>
				  		</tr>
					  </table>
					  <table style=width:100%>
							<tr>
							  	<td>
							  		<b>GSTIN : $company_gst_no </b><br>
							  		<b>PAN No&nbsp;&nbsp;: $company_pan_no </b>
							  	</td>
								<td>$invoice_ref_no</td>
							  	<td>
							  	    <br />
							  		<center><b>For $company_name </b></center><br><br><br>
							  		<center><b>AUTHORISED SIGNATORY</b></center>
							  	</td>
							 </tr>
							<tr><td colspan=3 align=center>
								This is computer generated Invoice hence signatory is not required.
							</td></tr>
						</table>
					 </table>
				    </body></html>";
				}	
				else if($unique_code=='MH02')  //NAGPUR
				{
					
					$this->load->helper('myopeningbalance');
					$this->load->helper('mybagopeningbalance');
					$child_record = print_yearly_invoice_for_child($occupier_id,$from,$to);
				 	$cld_SubTotal=0; $cld_cgst_percentage=0; $cld_cgst_amount=0; $cld_sgst_percentage=0; $cld_sgst_amount=0; $cld_igst_percentage=0; $cld_igst_amount=0;
				 	$cld_disc=0; $cldGrandTotal=0; $child_inv_details='';
				 	foreach($child_record as $cld)
					{
						$cld_SubTotal= sprintf("%0.2f",$cld->SubTotal);
						$child_period = substr($cld->FromDate, 0, 4)." - ".substr($cld->ToDate, 0, 4);
						$cld_category_name=get_category_name($cld->category_id);
						$cld_beds=$cld->BedStrength;
						$cld_bed_rate=$cld->BedRate;
						$cld_charges=$cld->charges;
						
						$child_inv_details = $child_inv_details."
						  <tr>
						  		<td align=center>BMW DISPOSAL FOR $child_period</td>
						  		<td align=center>$cld_category_name</td>
						  		<td align=center>$cld_beds</td>
						  		<td align=center>$cld_bed_rate</td>
						  		<td align=center>$cld_charges</td>
						  		<td align=center>$cld_SubTotal</td>
						  </tr>";
						  
					    $cld_cgst_percentage=$cld->cgst_percentage; $cld_cgst_amount=$cld->cgst_amount; 
						$cld_sgst_percentage=$cld->sgst_percentage; $cld_sgst_amount=$cld->sgst_amount;
						$cld_igst_percentage=$cld->igst_percentage; $cld_igst_amount=$cld->igst_amount;
						$cld_disc = $cld->DiscRs ; 
						$cldGrandTotal=$cld->GrandTotal; 
					}
					
					$subtotal=$subtotal+$cld_SubTotal;
					$cgst_percentage=$cgst_percentage+$cld_cgst_percentage;
					$cgst_amount=$cgst_amount+$cld_cgst_amount;
					$sgst_percentage=$sgst_percentage+$cld_sgst_percentage;
					$sgst_amount=$sgst_amount+$cld_sgst_amount;
					$igst_percentage=$igst_percentage+$cld_igst_percentage;
					$igst_amount=$igst_amount+$cld_igst_amount;
					$total_gst=$total_gst+$cld_cgst_amount+$cld_sgst_amount+$cld_igst_amount;
					$DiscRs=sprintf("%0.2f",($DiscRs+$cld_disc));
					$tot_amt=$tot_amt+$cldGrandTotal;
			
					$html="<HTML>
    		        	<style>
                            table, th, td {
                                border: 1px solid black;
                                border-collapse: collapse;
                                font-size: 11px;
                            }
                        </style>
    		            <body>
    		            
                        	<table width=100%>
    								
    						</table>
    						<table width=100%>
    							<tr>
    						  		<td align=left>Invoice Code :&nbsp;&nbsp;&nbsp;&nbsp; $InvoiceCode </td>
    						  		
    						  		
    								<td align=right>Invoice Date :&nbsp;&nbsp;&nbsp;&nbsp; $InvoiceDate </td>
    								
    							</tr>
    							
    						</table>
    						<table width=100%>  		
    							<tr>
    								<td><b>Occupier:</b> $occu_info </td>
    							</tr>
    						</table>
    						<table width=100%> 	
    							<tr>
    								<td colspan=2><b>Address:</b> $address </td>
    							</tr>
    						  	
    						</table>
    						<table width=100%>
    							<tr>
    								<td align=center>
    									<b>INVOICE FOR-COLLECTION, STORAGE, TRANSPORTATION, PROCESSING AND FINAL DISPOSAL OF BIO-MEDICAL WASTE</b>
    								</td>
    							 </tr>
    							 
    							
    						</table>
    						<table width=100%>
    							<tr>
							        <thead>
                                        <td align=center>PARTICULARS</td>
                                        <td align=center>CATEGORY</td>
                                        <td align=center >BEDS</td>
                                        <td align=center >RATE(Rs)<br />Per Bed Per Day</td>
                                        <td align=center >RATE(Rs)<br />Per Year</td>
                                        <td align=center >AMOUNT</td>
							        </thead>
    							</tr>  			
						  		<tr>
    						  			<td align=center>
    										STANDERD INVOICING FOR &nbsp;&nbsp; from - $to INVOICE FOR $days DAYS
    									</td>
    									<td align=center><b>$category_name</b></td>
    									<td align=center>$beds</td>
    									<td align=center>$bed_rate</td>
    									<td align=right>$rate</td>
    									<td align=right ><b>$amt</b></td>
								</tr>  		
						  		$child_inv_details
						  		<tr>
    									<td colspan=4></td>
    						  			<td align=center>Sub Total</td>
    						  			<td align=right>$subtotal</td>
						  		</tr>
    						  		
						  		<tr>
						  			<td colspan=4></td>
									<td align=center><b>TOTAL BILL </b></td>
									<td align=right><b>$tot_amt</b></td>
								</tr>
								<tr >
						  			<td colspan=4></td>
						  			<td align=center width=0% height=20px>PENDING BALANCE:</td>  		
						  			<td align=right>$pending_bal</td>
						  		</tr>
						  		<tr >
					  				<td colspan=4></td>
									<td align=center><b>NET BALANCE</b></td>
									<td align=right><b style=font-size: 12px;>&nbsp;&nbsp;$type</b></td>									
								</tr>
						  		<tr >
						  			<td><b>AMOUNT PAYABLE :</b></td>
									<td colspan=3><b style=font-size: 12px;>$net_total</b></td>	
									<td colspan=2></td>		
						  		</tr>
    							</table>
    							<table style=width:100%>
    								<tr>
    								  	<td>
    								  		<b>GSTIN : $company_gst_no.</b><br>
    								  		<b>PAN No&nbsp;&nbsp;: $company_pan_no </b>
    								  	</td>
    								  	<td>
    								  		1.ANY OBJECTION INTO THIS BILL MUST BE RAISED WITHIN SEVEN DAYS <br />
    								  		2.GOODS ONCE SOLD WILL NOT BE TAKEN BACK. <br />
    								  		3.BILL OUTSTANDING FOR PAYMENT MORE THAN 15 DAYS WILL ATTRACT INTEREST @24% P.A.
    								  	</td>
    								 </tr>
    							</table>
    					</body></html>";
				}	               
                else if($unique_code=='MH04') // Aurangabad
		{		
				
			$this->load->helper('myopeningbalance');			
			$this->load->helper('mybagopeningbalance');	
	
			$start_ts = strtotime($from);$end_ts = strtotime($to);
			$diff = $end_ts - $start_ts;$days= (round($diff / 86400))+1;
			if($beds>0) 
				$days_calculation1 = $days;else $days_calculation = '-';
			
			if($beds>0) $days_calculation2 = "-"; else $days_calculation2= 1;			
							
			if($rate>0) $rate_charges= sprintf("%0.2f",$rate); else $rate_charges= '-';
										
				$last_inv_details='';
				$last_rec=get_last_four_invoice_records($occupier_id,date('Y-m-d',strtotime($from)));
					
				foreach($last_rec as $l)
				{
					$amt_received=0;
					$inv_date = date('M-y',strtotime($l->InvoiceDate));
					$fromDate= date('Y-m-01',strtotime("$l->InvoiceDate"));
					$toDate= date('Y-m-31',strtotime("$l->InvoiceDate"));
					$TDS_amt=get_tds_amount($l->occupier_id,$fromDate,$toDate);
					$Discount_amt=get_discount_amount($l->occupier_id,$fromDate,$toDate);
				      $Received_amt=round(get_received_amount_from_type($l->occupier_id,$fromDate,$toDate,'R'));
					$Debit_note=round(get_amount_from_type($l->occupier_id,$fromDate,$toDate,'D'));
					$Credit_note=round(get_amount_from_type($l->occupier_id,$fromDate,$toDate,'C'));
					$account_id1= get_accountid_by_occupierid($l->occupier_id); 
    					$PA= calculate_opening_bal_with_type($fromDate,$account_id1,1);
					
					$GT = $l->GrandTotal;
					$GT_amt = $l->GrandTotal+$l->Debit_note;
					$GTOT = $GT_amt+$PA;
					$amt_received= $Received_amt+$TDS_amt+$Credit_note;		
					$calculated_amt =round(($GTOT)-($amt_received));
						
						$last_inv_details = $last_inv_details."
							  <tr>
							  		<td align=center>$inv_date</td>
							  		<td align=center>$GT_amt</td>
							  		<td align=center>$PA</td>
							  		<td align=center>$GTOT</td>
							  		<td align=center>$amt_received</td>
							  		<td align=center>$calculated_amt</td>
							  </tr>
						  ";
					}
					$last_inv_details='';
					$num=convert_number_to_words($tot_amt);					
					$account_id= get_accountid_by_occupierid($occupier_id); 
					$openingBalance= calculate_opening_bal_with_type($InvoiceDate,$account_id,'1');
					$final_payable_amt=$tot_amt+$openingBalance;
					//$final_payable_amt=$tot_amt;
					if($openingBalance <0 ) $pending_bal1= $openingBalance; else $pending_bal1='';
					
					if($openingBalance >0 ) $pending_bal2= $openingBalance; else $pending_bal2='';
					$html="<HTML>
    		        	<style>
                            table, th,  {
                                border: 1px solid black;
                                border-collapse: collapse;
                                font-size: 11px;
                            }
                        </style>
    		            <body>
    		                		            
						  	<table width=100% height='200px' border='1' cellpadding=0>
						  		<tr>
						  			<td width=45% rowspan=2 align=center><b><font style=font-size:150%;>$company_name</font><font style=font-size:80%;><br>$company_add1 $company_add2</font></b></td>
						  			<td>Invoice No : $InvoiceCode</td>
						  			<td>Date :&nbsp; $InvoiceDate</td>
					  			</tr>
						  		<tr>						  			
						  			<td align=left colspan=2>Invoice Period :&nbsp; $from To $to</td>
						  		</tr>
						  	</table>
						  	<table width=100% height='300px' border='1' cellpadding=0>  		
							  	<tr>
							  		<td width=45%>
								  		<table width=100%>	
								  			<tr><td><b>To:</b></td></tr>
								  			<tr><td></td><td>$occu_name</td></tr>
								  			<tr><td></td><td>$address</td></tr>
								  			<tr><td></td><td>Registration Code:$cust_code</td></tr>
											<tr><td></td><td>GST No: $cust_gst_number  PAN No: $cust_pan_number</td></tr>
								  		</table>
							  		</td>
							  		<!--<td>
							  			<table width=100% border=1>	
								  			<tr>	
										  		<td align=center>Invoice Date</td>
										  		<td align=center>Invoice Amount</td>
										  		<td align=center>Previous Balance</td>
										  		<td align=center>Total Amount</td>
										  		<td align=center>Amount Received</td>
										  		<td align=center>Balance Amount</td>
								  			</tr>
								  			$last_inv_details
							  			</table>	
							  		</td>-->
						  		</tr>
							</table>
							<table width=100% border=1 cellpadding=3>
								<tr>
									<td align=left width=50%>GSTIN :-</td>
									<td align=center>State :- Maharashtra</td>
									<td align=center>Code :- 27</td>
								</tr>
							</table>
							<table border=1 width=100% cellpadding=3>
									<tr>
										<td align=center width=20% rowspan=2>Description</td>
										<td align=center rowspan=2>SAC</td>
										<td colspan=3 align=center>No. Of</td>
										<td colspan=2 align=center>Rate</td>
										<td align=center width=20%>Amount</td>
									</tr>	
									<tr>										
										<td align=center>Days</td>
										<td align=center>Month</td>
										<td align=center>Bed</td>
										<td align=center>Per Day/Bed</td>
										<td align=center width=15%>Monthly</td>
										<td align=center>Rs.</td>
									</tr>
									<tr>
										<td align=left>COLLECTION,TRANSPORTATION,<br>TREATMENT & DISPOSAL OF <br> BIO-MEDICAL WASTES</td>
										<td align=center>999424/<br>999433</td>
										<td align=center> $days_calculation1</td>
										<td align=center> $days_calculation2</td>
										<td align=center>$beds</td>
										<td align=center>$allowed_wt</td>
										<td align=center>$rate_charges</td>
										<td align=center><b>$subtotal</b></td>			
									</tr>
									<tr>
										<td colspan=6 rowspan=2>Amount (In words) : $num </td>
										<td align=center>CGST $cgst_percentage % </td>
							  			<td align=center>$cgst_amount</td>	
									</tr>
									<tr>
										<td align=center>SGST $sgst_percentage % </td>
							  			<td align=center>$sgst_amount</td>		
									</tr>
									<tr>
										<td colspan=6><b>GSTIN : $company_gst_no</b></td>
										<td align=center><b>TOTAL </b></td>
										<td align=center><b>$tot_amt</b></td>	
									</tr>
									<tr>
										<td colspan=5 rowspan=4>Bill Received By :<p>Name :</p>Date :&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Signature :</td>
										<td colspan=3 rowspan=4 align=center>$company_name<br><br><br>Authorised Signatory</td>
									</tr>
								</table>		
					   			<table width=100% border=1 cellpadding=3>
					   				<tr>
										<td align='center'><font style='font-size:115%; font-weight:bold;'>Payment accepted only by our Mobile app(BMW Manager), Cheque & Online.'GO DIGITAL'</font></td>
				   					</tr>
					   			</table>		
					   			<table width=100% cellpadding=3>		
						   		   <tr style='border-bottom:1px solid gray;border-left:0px solid gray;border-right:1px solid gray;'>
						   					<td align=left>Pre Adv Amt : Rs. $pending_bal1</td> 
						   					<td align=center>Pre Bal Amt : Rs. $pending_bal2</td>
						   					<td align=right>Total Payable Amt : Rs. $final_payable_amt</td>
					   					</tr>	
								</table>   
								<table width=100%>
									<tr>
									<td align=center>This is computer generated invoice hence Signature is not required.</td>
									</tr>
								</table>                     	
    					</body></html>";
				}	
				else // default
				{
					$html="<HTML>
		    		        	<style>
		                            table, th, td {
		                                border: 1px solid black;
		                                border-collapse: collapse;
		                                font-size: 11px;
		                            }
		                        </style>
		    		            <body>
		    		            
		                        	<table width=100%>
		    								
		    						</table>
		    						<table width=100%>
		    							<tr>
		    						  		<td align=left>Invoice Code :&nbsp;&nbsp;&nbsp;&nbsp; $InvoiceCode </td>
		    						  		
		    						  		
		    								<td align=right>Invoice Date :&nbsp;&nbsp;&nbsp;&nbsp; $InvoiceDate </td>
		    								
		    							</tr>
		    							
		    						</table>
		    						<table width=100%>  		
		    							<tr>
		    								<td><b>Occupier:</b> $occu_info </td>
		    							</tr>
		    						</table>
		    						<table width=100%> 	
		    							<tr>
		    								<td colspan=2><b>Address:</b> $address </td>
		    							</tr>
		    						  	
		    						</table>
		    						<table width=100%>
		    							<tr>
		    								<td align=center>
		    									<b>INVOICE FOR-COLLECTION, STORAGE, TRANSPORTATION, PROCESSING AND FINAL DISPOSAL OF BIO-MEDICAL WASTE</b>
		    								</td>
		    							 </tr>
		    							 
		    							
		    						</table>
		    						<table width=100%>
		    							<tr>
									        <thead>
		                                        <td align=center>PARTICULARS</td>
		                                        <td align=center>CATEGORY</td>
		                                        <td align=center>ALLOWED WEIGHT</td>
		                                        <td align=center>BEDS</td>
		                                        <td align=center>RATE(Rs)<br />Per Bed Per Day</td>
		                                        <td align=center>ALLOWED WEIGHT</td>
		                                        <td align=center>RATE(Rs)<br />Per Year</td>
		                                        <td align=center colspan=2>AMOUNT</td>
									        </thead>
							     
		                                
		    								
		    							</tr>  			
		    						  		<tr>
		    						  			<td align=center>
		    										STANDERD INVOICING FOR &nbsp;&nbsp; $from - $to INVOICE FOR $days DAYS
		    									</td>
		    									<td align=center><b>$category_name</b></td>
		    									<td align=center>$allowed_wt Kg/Bed/Day</td>
		    									<td align=center>$beds</td>
		    									<td align=center>$bed_rate</td>
		    									<td align=center>$total_allowed_wt Kg /month</td>
		    									<td align=right>$rate</td>
		    									<td align=right colspan=2><b>$amt</b></td>
		    								</tr>  		
		    						  		
		    						  		<tr >
		    									<td colspan=7></td>
		    						  			<td align=center>Sub Total</td>
		    						  			<td align=right>$subtotal</td>
		    						  		</tr>
		    								<tr >
		    						  			<td width=0%  colspan=7></td>
		    						  			<td align=center>CGST $cgst_percentage(%)
		    						  			<td align=right>$cgst_amount</td>
		    						  		</tr>
		    						  		<tr >
		    						  			<td width=0% colspan=7></td>
		    						  			<td align=center>SGST $sgst_percentage (%)
		    						  			<td align=right>$sgst_amount</td>
		    						  		</tr>
		    						  		<tr >
		    						  			<td width=0% colspan=7></td>
		    						  			<td align=center>IGST $igst_percentage(%)
		    						  			<td align=right>$igst_amount</td>
		    						  		</tr>
		    						  		<tr >  			
		    						  			<td colspan=7></td>
		    						  			<td align=center>Total GST </td>
		    						  			<td align=right>$total_gst</td>
		    						  		</tr>
		    						  		<tr>
		    						  			<td colspan=7></td>
		    									<td align=center><b>TOTAL BILL </b></td>
		    									<td align=right><b>$tot_amt</b></td>
		    								</tr>
		    								<tr >
		    						  			<td colspan=7></td>
		    						  			<td align=center width=0% height=20px>PENDING BALANCE:</td>  		
		    						  			<td align=right>$pending_bal</td>
		    						  		</tr>
		    						  		<tr >
		    						  			<td colspan=7></td>
		    										<td><b>NET BALANCE</b></td>
		    										<td align=right><b style=font-size: 12px;>&nbsp;&nbsp;$type</b>
		    									</td>
		    								</tr>
		    						  		<tr >
		    						  			<td><b>AMOUNT PAYABLE :</b></td>
		    									<td colspan=4><b style=font-size: 12px;>$net_total</b></td>	
		    									<td colspan=4></td>		
		    						  		</tr>
		    							</table>
		    							<table style=width:100%>
		    								<tr>
		    								  	<td>
		    								  		<b>GSTIN : $company_gst_no.</b><br>
		    								  		<b>PAN No&nbsp;&nbsp;: $company_pan_no </b>
		    								  	</td>
		    								  	<td>
		    								  		1.ANY OBJECTION INTO THIS BILL MUST BE RAISED WITHIN SEVEN DAYS <br />
		    								  		2.GOODS ONCE SOLD WILL NOT BE TAKEN BACK. <br />
		    								  		3.BILL OUTSTANDING FOR PAYMENT MORE THAN 15 DAYS WILL ATTRACT INTEREST @24% P.A.
		    								  	</td>
		    								 </tr>
		    							</table>
		    					</body></html>";
						}	
    					return $html;
		
		}
		
		function get_excessWT_email_content($unique_code,$InvoiceCode,$InvoiceDate,$occu_info,$address,$InvoiceDateFor,$category_name,$hsn_code,$TotalWtRecd,$total_allowed_wt,$ExcessWeightRecd,$rate,$amt,$subtotal,$cgst_percentage,$cgst_amount,$sgst_percentage,$sgst_amount,$igst_percentage,$igst_amount,$total_gst,$tot_amt,$pending_bal,$type,$net_total,$company_gst_no,$company_pan_no,$company_name,$company_add1,$company_add2,$company_header,$company_logo,$company_footer,$invoice_ref_no,$Transport,$covid_flag)
		{
		$head='data:' .';base64,' . base64_encode($company_header);
		$foot='data:' .';base64,' . base64_encode($company_footer);

		$py= date('Y');
		$pm= date('m',strtotime($InvoiceDate));
		if($pm=='09') $pmonth='Oct';
		else $pmonth ='Apr';
		
		$note_period= $pmonth.' '.$py;
		$invoice_ref_no=str_replace("#period","$note_period","$invoice_ref_no");


		if($covid_flag==0)
		{
			$html="
	        	<HTML>
	            <style>
                    table, th, td {
                        border: 1px solid black;
                        border-collapse: collapse;
                        font-size: 11px;
                    }
                </style>
	            <body>	            
				<table width=100% height=200px border=1px cellpadding=3>
		  		<tr>
		  			<td align=center><b><font style=font-size:150%;>
						<img src=".$head." height='120px' width='100%' />
					</td>
				</tr>
			  	</table>
				<table width=100% border=1px cellpadding=3>
		  		<tr>
		  			<td align='left'>Invoice Code :&nbsp;&nbsp;&nbsp;&nbsp; $InvoiceCode </td>
					<td align='right'>Invoice Date :&nbsp;&nbsp;&nbsp;&nbsp; $InvoiceDate </td>
				</tr>
			  	</table>
					
					<table width='100%'>  		
						<tr>
							<td><b>Occupier:</b> $occu_info </td>
						</tr>
						<tr>
							<td><b>Address:</b> $address </td>
						</tr>
					</table>
					<table width=100%>						
						 <tr>
						 	<td align='center'><b>EXCESS WEIGHT INVOICE</b></td>
						 </tr>
					</table>
					<table width='100%'>
						    <tr height='8px'>
								<td align='center' width='35%'>PARTICULARS</td>
								<td align='center' width='7%'>CATEGORY</td>
								<td align='center' width='10%'>HSN Code</td>
								<td align='center' width='8%'>RECEIVED WEIGHT</td>
								<td align='center' width='8%'>ALLOWED WEIGHT</td>
								<td align='center' width='8%'>EXCESS WEIGHT</td>
								<td align='center' width='15%'>RATE(Rs)</td>
								<td align='center' width='15%' >AMOUNT(Rs)</td>
						    </tr>  			
					  	    
						     <tr>
					  			<td>EXCESS WEIGHT INVOICING FOR $InvoiceDateFor</td>
					  			<td>$category_name</td>
					  			<td>$hsn_code</td>
					  			<td>$TotalWtRecd</td>
					  			<td>$total_allowed_wt</td>
					  			<td>$ExcessWeightRecd</td> 
					  			<td>$rate</td>
					  			<td align='right'>$amt</td>		
				  		     </tr> 		
					  		
					  		<tr height='20px'>
								<td colspan='6'></td>
					  			<td align='center'>Sub Total</td>
					  			<td align='right'>$amt</td>
					  		</tr>
							<tr height=20px>
					  			<td width=0%  colspan=6></td>
					  			<td align='center'>CGST $cgst_percentage(%)
					  			<td align='right'>$cgst_amount</td>
					  		</tr>
					  		<tr height='20px'>
					  			<td width='0%' colspan='6'></td>
					  			<td align='center'>SGST $sgst_percentage(%)
					  			<td align='right'>$sgst_amount</td>
					  		</tr>
					  		<tr height='20px'>
					  			<td width='0%' colspan='6'></td>
					  			<td align='center'>IGST $igst_percentage(%)
					  			<td align='right'>$igst_amount</td>
					  		</tr>
					  		<tr height='20px'>  			
					  			<td colspan='6'></td>
					  			<td align='center'>Total GST </td>
					  			<td align='right'>$total_gst</td>
					  		</tr>
					  		<tr height='20px'>
					  			<td colspan='6'></td>
								<td align='center'><b>TOTAL BILL </b></td>
								<td align='right'><b>$tot_amt</b></td>
							</tr>
							<tr height='20px'>
					  			<td colspan='6'></td>
					  			<td align='center' width='0%' height='20px'>PENDING BALANCE:</td>  		
					  			<td align='right'>$pending_bal</td>
					  		</tr>
					  		<tr height='20px'>
					  			<td colspan='6'></td>
									<td align='center'><b>NET BALANCE</b></td>
									<td align='right'><b style='font-size: 12px;'>&nbsp;&nbsp;$type</b>
								</td>
							</tr>
					  		<tr height='20px'>
					  			<td><b>AMOUNT PAYABLE :</b></td>
								<td colspan='7'><b style='font-size: 12px;'>$net_total</b></td>	
					  		</tr>
						</table>
						<table width='100%'>
							<tr>
							  	<td>
							  		<b>GSTIN : $company_gst_no </b><br>
							  		<b>PAN No&nbsp;&nbsp;: $company_pan_no </b>
							  	</td>
								<td>$invoice_ref_no</td>
								<td>
							  	    <br />
							  		<center><b>For $company_name </b></center><br><br><br>
							  		<center><b>AUTHORISED SIGNATORY</b></center>
							  	</td>
							 </tr>
							<tr>
								<td colspan=3 align=center>
								This is computer generated Invoice hence signatory is not required.
								</td>
							</tr>
						</table>
						<tr height='15px'></tr>
				</body></html>";
		}  //end covid flag=0

		else if($covid_flag==1)
		{
			$html="
	        	<HTML>
	            <style>
                    table, th, td {
                        border: 1px solid black;
                        border-collapse: collapse;
                        font-size: 11px;
                    }
                </style>
	            <body>	            
				<table width=100% height=200px border=1px cellpadding=3>
		  		<tr>
		  			<td align=center><b><font style=font-size:150%;>
						<img src=".$head." height='120px' width='100%' />
					</td>
				</tr>
			  	</table>
				<table width=100% border=1px cellpadding=3>
		  		<tr>
		  			<td align='left'>Invoice Code :&nbsp;&nbsp;&nbsp;&nbsp; $InvoiceCode </td>
					<td align='right'>Invoice Date :&nbsp;&nbsp;&nbsp;&nbsp; $InvoiceDate </td>
				</tr>
			  	</table>
					
					<table width='100%'>  		
						<tr>
							<td><b>Occupier:</b> $occu_info </td>
						</tr>
						<tr>
							<td><b>Address:</b> $address </td>
						</tr>
					</table>
					<table width=100%>						
						 <tr>
						 	<td align='center'><b>COVID-19 INVOICE</b></td>
						 </tr>
					</table>
					<table width='100%'>
						    <tr height='8px'>
								<td align='center'>PARTICULARS</td>
								<td align='center' width='10%'>HSN Code</td>
								<th>RECEIVED COVID WEIGHT</thd>			
								<th>RATE(Rs)</th>
								<th>AMOUNT(Rs)</th>
						    </tr>  						     
					  		<tr>
					  			<td>Bio Medical Waste Charges FOR $InvoiceDateFor</td>
					  			<td>$hsn_code</td>
								<td></td>
								<td></td>
								<td align='right'><b>$Transport</b></td>
							</tr> 	
					  		<tr>
					  			<td>COVID-19 Waste Received FOR $InvoiceDateFor</td>
					  			<td>$hsn_code</td>
								<td>$TotalWtRecd</td>
								<td>$rate</td>
								<td align='right'><b>$amt</b></td>
							</tr>			
					  		
					  		<tr height='20px'>
								<td colspan='3'></td>
					  			<td align='center'>Sub Total</td>
					  			<td align='right'>$subtotal</td>
					  		</tr>
							<tr height=20px>
					  			<td width=0%  colspan=3></td>
					  			<td align='center'>CGST $cgst_percentage(%)
					  			<td align='right'>$cgst_amount</td>
					  		</tr>
					  		<tr height='20px'>
					  			<td width='0%' colspan='3'></td>
					  			<td align='center'>SGST $sgst_percentage(%)
					  			<td align='right'>$sgst_amount</td>
					  		</tr>
					  		<tr height='20px'>
					  			<td width='0%' colspan='3'></td>
					  			<td align='center'>IGST $igst_percentage(%)
					  			<td align='right'>$igst_amount</td>
					  		</tr>
					  		<tr height='20px'>  			
					  			<td colspan='3'></td>
					  			<td align='center'>Total GST </td>
					  			<td align='right'>$total_gst</td>
					  		</tr>
					  		<tr height='20px'>
					  			<td colspan='3'></td>
								<td align='center'><b>TOTAL BILL </b></td>
								<td align='right'><b>$tot_amt</b></td>
							</tr>
					  		<tr height='20px'>
					  			<td colspan='3'></td>
								<td align='center'><b>NET BALANCE</b></td>
								<td align='right'><b style='font-size: 12px;'>&nbsp;&nbsp;$type</b>
								</td>
							</tr>
					  		<tr height='20px'>
					  			<td><b>AMOUNT PAYABLE :</b></td>
								<td colspan='4'><b style='font-size: 12px;'>$net_total</b></td>	
					  		</tr>
						</table>
						<table width='100%'>
							<tr>
							  	<td>
							  		<b>GSTIN : $company_gst_no </b><br>
							  		<b>PAN No&nbsp;&nbsp;: $company_pan_no </b>
							  	</td>
								<td>$invoice_ref_no</td>
								<td>
							  	    <br />
							  		<center><b>For $company_name </b></center><br><br><br>
							  		<center><b>AUTHORISED SIGNATORY</b></center>
							  	</td>
							 </tr>
							<tr>
								<td colspan=3 align=center>
								This is computer generated Invoice hence signatory is not required.
								</td>
							</tr>
						</table>
						<tr height='15px'></tr>
				</body></html>";
			}  //end covid flag=1

		   return $html;
	}

	function get_registration_email_content($unique_code,$InvoiceCode,$InvoiceDate,$occu_info,$address,$from,$to,$category_name,$subtotal,$cgst_percentage,$cgst_amount,$sgst_percentage,$sgst_amount,$igst_percentage,$igst_amount,$total_gst,$tot_amt,$pending_bal,$type,$net_total,$company_gst_no,$company_pan_no)
	{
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
	        
	            <table width="100%">
	                <tr valign="top">
	                    <td align="right"><img src="" height="65px";width="35px"; /></td>
	                </tr>   
	            </table>
	            <table width="100%">
	                <tr>
	                    <td align="left">Invoice Code :&nbsp;&nbsp;&nbsp;&nbsp; '.$InvoiceCode.' </td>
	                    <td align="right">Invoice Date :&nbsp;&nbsp;&nbsp;&nbsp; '.$InvoiceDate.' </td>
	                </tr>
	            </table>
	            <table width="100%">        
	                <tr>
	                    <td><b>Occupier:</b> '.$occu_info.' </td>
	                </tr>   
	                <tr>
	                    <td><b>Address:</b> '.$address.' </td>
	                </tr>
	            </table>
	            <table width="100%">	                 
	                 <tr>
	                    <td align="center"><b>REGISTRATION INVOICE</b></td>
	                 </tr>
	            </table>
	            <table width="100% height="100%"">
	                    <tr>
	                        <td width="35%">PARTICULARS</td>
	                        <td width="7%">CATEGORY</td>
	                        <td width="15%">Registration Charges</td>
	                    </tr>           
	                    <tr>
	                        <td height="20px" >
	                            Registration Charges FOR &nbsp;&nbsp; '.$from.' - '.$to.'
	                        </td>
	                        <td><b>'.$category_name.'</b></td>
	                        <td align="right">'.$subtotal.'</td>
	                    </tr>       
	                   
	                    <tr>
	                        <td></td>
	                        <td  align="center">Sub Total</td>
	                        <td align="right">'.$subtotal.'</td>
	                    </tr>
	                    <tr>
	                        <td></td>
	                        <td align="center">CGST '.$cgst_percentage.'(%)
	                        <td align="right">'.$cgst_amount.'</td>
	                    </tr>
	                    <tr>
	                        <td></td>
	                        <td align="center">SGST '.$sgst_percentage.'(%)
	                        <td align="right">'.$sgst_amount.'</td>
	                    </tr>
	                   <tr height="20px">  			
				  			<td></td>
				  			<td align="center">Total GST </td>
				  			<td align="right">'.$total_gst.'</td>
				  		</tr>
				  		<tr height="20px">
				  			<td></td>
							<td align="center"><b>TOTAL BILL </b></td>
							<td align="right"><b>'.$tot_amt.'</b></td>
						</tr>							
				  		<tr height="20px">
				  				<td></td>
								<td align="center"><b>NET BALANCE</b></td>
								<td align="right"><b style="font-size: 12px;">&nbsp;&nbsp;'.$type.'</b></td>
						</tr>
				  		<tr height="20px">
				  			<td><b>AMOUNT PAYABLE :</b></td>
							<td colspan="7"><b style="font-size: 12px;">'.$net_total.'</b></td>	
				  		</tr>
	                   
	                </table>
	                <table width="100%">
	                    <tr>
	                        <td>
	                            <b>GSTIN : '.$company_gst_no.' </b><br>
	                            <b>PAN No&nbsp;&nbsp;: '.$company_pan_no.' </b>
	                        </td>
				<td>$invoice_ref_no</td>
	                        <td>
	                            1.ANY OBJECTION INTO THIS BILL MUST BE RAISED WITHIN SEVEN DAYS <br />
	                            2.GOODS ONCE SOLD WILL NOT BE TAKEN BACK. <br />
	                            3.BILL OUTSTANDING FOR PAYMENT MORE THAN 15 DAYS WILL ATTRACT INTEREST @24% P.A.
	                        </td>
	                     </tr>
	                </table>
	                <tr height="15px"></tr>
	        </body></html>';
			
			return $html;
	}
	
	function get_transportation_email_content($unique_code,$InvoiceCode,$InvoiceDate,$occu_info,$address,$from,$to,$category_name,$transport_rate,$subtotal,$cgst_percentage,$cgst_amount,$sgst_percentage,$sgst_amount,$igst_percentage,$igst_amount,$total_gst,$tot_amt,$pending_bal,$type,$net_total,$company_gst_no,$company_pan_no)
	{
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
	        
	            <table width="100%">
	                <tr valign="top">
	                    <td align="right"><img src="" height="65px";width="35px"; /></td>
	                </tr>   
	            </table>
	            <table width="100%">
	                <tr>
	                    <td align="left">Invoice Code :&nbsp;&nbsp;&nbsp;&nbsp; '.$InvoiceCode.' </td>
	                    <td align="right">Invoice Date :&nbsp;&nbsp;&nbsp;&nbsp; '.$InvoiceDate.' </td>
	                </tr>
	            </table>
	            <table width="100%">        
	                <tr>
	                    <td><b>Occupier:</b> '.$occu_info.' </td>
	                </tr>   
	                <tr>
	                    <td><b>Address:</b> '.$address.' </td>
	                </tr>
	            </table>
	            <table width="100%">	                 
	                 <tr>
	                    <td align="center"><b>TRANSPORTATION CHARGES INVOICE</b></td>
	                 </tr>
	            </table>
	            <table width="100% height="100%"">
	                    <tr>
	                        <td width="35%">PARTICULARS</td>
	                        <td width="7%">CATEGORY</td>
	                        <td width="7%">P.M. RATE(Rs)</td>
	                        <td width="15%">AMOUNT</td>
	                    </tr>           
	                    <tr>
	                        <td height="20px" >
	                            Transportaton Charges FOR &nbsp;&nbsp; '.$from.' - '.$to.'
	                        </td>
	                        <td><b>'.$category_name.'</b></td>
	                        <td><b>'.$transport_rate.'</b></td>
	                        <td align="right">'.$subtotal.'</td>
	                    </tr>   
	                    <tr>
	                        <td></td>
	                        <td></td>
	                        <td  align="center">Sub Total</td>
	                        <td align="right">'.$subtotal.'</td>
	                    </tr>
	                    <tr>
	                        <td></td>
	                        <td></td>
	                        <td  align="center">CGST '.$cgst_percentage.'(%)</td>
	                        <td align="right">'.$cgst_amount.'</td>
	                    </tr>
	                   <tr height="20px">  			
				  			<td></td><td></td>
				  			<td align="center">Total GST </td>
				  			<td align="right">'.$total_gst.'</td>
				  		</tr>
				  		<tr height="20px">
				  			<td></td>
				  			<td></td>
							<td align="center"><b>TOTAL BILL </b></td>
							<td align="right"><b>'.$tot_amt.'</b></td>
						</tr>							
				  		<tr height="20px">
				  				<td></td><td></td>
								<td align="center"><b>NET BALANCE</b></td>
								<td align="right"><b style="font-size: 12px;">&nbsp;&nbsp;'.$type.'</b></td>
						</tr>
				  		<tr height="20px">
				  			<td><b>AMOUNT PAYABLE :</b></td>
							<td colspan="7"><b style="font-size: 12px;">'.$net_total.'</b></td>	
				  		</tr>
	                   
	                </table>
	                <table width="100%">
	                    <tr>
	                        <td>
	                            <b>GSTIN : '.$company_gst_no.' </b><br>
	                            <b>PAN No&nbsp;&nbsp;: '.$company_pan_no.' </b>
	                        </td>
	                        <td>
	                            1.ANY OBJECTION INTO THIS BILL MUST BE RAISED WITHIN SEVEN DAYS <br />
	                            2.GOODS ONCE SOLD WILL NOT BE TAKEN BACK. <br />
	                            3.BILL OUTSTANDING FOR PAYMENT MORE THAN 15 DAYS WILL ATTRACT INTEREST @24% P.A.
	                        </td>
	                     </tr>
	                </table>
	                <tr height="15px"></tr>
	        </body></html>';
			
			return $html;
	}

	function get_ledger_email_content($unique_code,$occupier_id,$ledger_id,$cust_code,$occu_name,$occu_info,$address,$type,$period,$opening_bal,$company_gst_no,$company_pan_no,$company_name,$company_add1,$company_add2,$company_header,$company_logo,$rounded,$from,$to,$ledger_type)
	{		
		$this->load->model('occupier/ledger_transaction_model');
		$data['ledger_records'] =$this->ledger_transaction_model->get_records_with_dates_with_interest_debit($ledger_id,$from,$to,$ledger_type);
		
		$count =0;$total =0;$totalc=0;	$credit_amount=0;$debit_amount=0;$display_total_row=0; $j=1;
		$for_loop=0;$closing_row=0;$display_total_closing=0;$i=0; $opening_details ='';$main_details='';
		$display_total1=''; $display_total2='';
		$this->load->helper('myopeningbalance');
 		if($for_loop == 0)	
		{
      	  	   if($opening_bal > 0) 
		   {
		    
			$opening_details = "<tr>
				<td>Dr. Opening Balance</td>
				<td ></td>
				<td ></td>
				<td ></td>
				<td ></td>
				<td ></td>
				<td align='right'> $opening_bal Dr</td>
		   	</tr>";
		    } 
		    else 
		    {
			$opening_details = "<tr bgcolor='#ccccc'>

				<td >Cr. Opening Balance</td>
				<td></td>
				<td ></td>
				<td ></td>
				<td ></td>
				<td ></td>
				<td align='right'> $opening_bal Cr</td>
		   	</tr>";
		    }
		}
			
		if(!empty($data['ledger_records'])) 
		{

            	   foreach($data['ledger_records'] as $row)
		   {
			$close_bal=$opening_bal;
			$for_loop++;
			if($row->voucher_type == 'S')
				$vtype_details= 'Sales';
			if($row->voucher_type == 'R')
				$vtype_details= 'Receipt';
			if($row->voucher_type == 'I')
				$vtype_details= 'Interest';
			if($row->voucher_type == 'C')
				$vtype_details= 'Credit Note';
			if($row->voucher_type == 'D')
				$vtype_details= 'Debit Note';
			if($row->voucher_type == 'P')
				$vtype_details= 'Cheque Return';
			if($row->voucher_type == 'DIS')
				$vtype_details= 'Discount';
			if($row->voucher_type == 'SD')
				$vtype_details= 'Security Deposit';
			if($row->voucher_type == 'SDG')
				$vtype_details= 'Security Deposit Generated';
			if($row->voucher_type == 'SDRG')
				$vtype_details= 'Security Deposit Refund Request';
			if($row->voucher_type == 'PSD')
				$vtype_details= 'Security Deposit Cheque Return';

			if($row->voucher_type == 'REG')
				$vtype_details ='Registraton Charges';
			if($row->voucher_type == 'Item Sale')
				$vtype_details ='Item Sale';
			if($row->voucher_type == 'Item Purchase')
				$vtype_details= 'Item Purchase';
			if($row->voucher_type == 'PAY')
				$vtype_details= 'Payment';
			if($row->voucher_type == 'RD')
				$vtype_details= 'Refund Deposit';
			if($row->voucher_type == 'T')
				$vtype_details= 'TDS';
			if($row->voucher_type == 'Sales CGST')
				$vtype_details= 'Sales CGST';
			if($row->voucher_type == 'Sales SGST')
				$vtype_details= 'Sales SGST';
			if($row->voucher_type == 'Sales GST')
				$vtype_details= 'Sales GST';
			if($row->voucher_type == 'Purchase GST')
				$vtype_details= 'Purchase GST';

	 	      if(($row->narration=='invoice generated' || $row->narration=='Excess weight invoice generated') && $row->voucher_type =='S')
		      {
			       $narration_type =get_invoice_details($row->voucher_code);
		      }
		      else if($row->narration=='Covid weight invoice generated')
			echo 'Covid invoice '.get_invoice_details($row->voucher_code);
		      else 
			       $narration_type= $row->narration;

			$voucher_date = date('d-M-Y',strtotime($row->voucher_date));
			if($rounded=='yes') $tamount = round($row->amount); else $tamount = $row->amount;
			if(strtoupper($row->drcr_type)=="DR") 
			{
   				$display_total1= number_format((float)$tamount, 2, '.', '');
		   		$debit_amount = $debit_amount + $tamount;  
			}
			else $display_total='';
		   				

			if(strtoupper($row->drcr_type)=="CR")
			{
		   		$display_total2= number_format((float)$tamount, 2, '.', '');
				$credit_amount = $credit_amount + $tamount;
			}
			else $display_total='';

			
			$val_to = date( 'y-m-d', strtotime( $to) );
	   		$val_to = strtotime($to);
	   		$time2 = strtotime($row->voucher_date);
	   		if( $time2 < $val_to):
	   			if(strtoupper($row->drcr_type)=="DR"):
	 	  			$total = $total + $tamount;
	   			endif;
	   			if(strtoupper($row->drcr_type)=="CR"):
	   				$total = $total - $tamount;
				endif;
	   		endif;			
			$voucher_code=$row->voucher_code;			
			//if ($row->voucher_date>0 && $row->amount>0)
		        //{
			$main_details = $main_details."			
			<tr>
			      
				<td>$j</td>
	   			<td>$voucher_date</td>
	   			<td>$narration_type</td>
		   		<td>$voucher_code</td>
		   		<td>$vtype_details</td>
		   		<td>$display_total1</td>	
		   		<td>$display_total2</td>	
	 		</tr> ";			
			$j++; //}
			$display_total1=''; $display_total2='';
		    }
		}	
		 $display_total_cr=0;				
		if($opening_bal > 0)
		{
			$display_total_db = $debit_amount + $opening_bal;
			$display_total_cr = $credit_amount;
		}
		else {
		    $opening_bal=$opening_bal*-1;
			$display_total_cr = $credit_amount+$opening_bal;
			$display_total_db = $debit_amount;
		}  			
		$display_total= number_format((float)($display_total_db), 2, '.', '');
		if($display_total_cr < 0)
			$display_total= number_format((float)($display_total_cr*-1), 2, '.', '');
		else
			$display_total= number_format((float)($display_total_cr), 2, '.', '');

		if($display_total_cr < 0)
			$bal = $display_total_db - ($display_total_cr*-1);
		else {
			$bal = $display_total_db - ($display_total_cr);
		}
		$closing_details1="
				 <tr>
	   				<td ></td>
		   			<td ></td>
		   			<td ></td>
					<td ></td>
		   			<td style='font-weight: bold'>Trans Total:</td>
		   			<td align='right' style='font-weight: bold'>$debit_amount</td>		   			
		   			<td align='right' style='font-weight: bold'>$credit_amount</td>
		   			
		   		 </tr>";
		if($bal > 0) 
		{
			$display_total= number_format((float)($bal), 2, '.', '');
			$closing_details2="
	   		  <tr bgcolor='#ccccc'>
		   			<td >Dr. Closing Balance</td>
		   			<td ></td>
		   			<td ></td>
	   				<td ></td>
	   				<td ></td>
		   			<td ></td>
	   				<td align='right' style='font-weight: bold'>$display_total Dr</td>
   			</tr>";
		} 
		else 
		{
			$display_total= number_format((float)($bal*-1), 2, '.', '');
			$closing_details2="
		   		 <tr bgcolor='#ccccc'>
		   			<td >Cr. Closing Balance</td>
		   			<td ></td>
		   			<td></td>
		   		  	<td></td>
					<td></td>
		   			<td ></td>
					<td align='right' style='font-weight: bold'>$display_total Cr</td>
		   		</tr>";
		}				



		$html="
	        <HTML>
	        <style>
	            table, th, td {
	                border: 1px solid black;
	                border-collapse: collapse;
	                font-size: 13px;
	            }
	        </style>
	        <body>
	        
	            <table width=100% border=1px cellpadding=3>
	  		<tr height='100px' >
	  			<td width=45% align=center colspan=2><b><font style=font-size:150%;>
					$company_name</font><font style=font-size:80%;><br>$company_add1 $company_add2</font></b>
				</td>
  			</tr>
	  		<tr height='50px' >						
				<td align=left style='border-right=0px;'><b>Name :&nbsp; $cust_code  $occu_name</b></td>  			
	  			<td align=left style='border-left=0px;'><b>Period :&nbsp; $from to $to</b></td>
	  		</tr>
  		    </table>
		    <table width='100%' cellpadding='2px' cellspacing='0px' >
				<tr><td colspan='7'><hr /></td></tr>
	          		<tr>
			   		 <td >Sno</td>
			   		 <td >Date</td>
			   		 <td >Particulars</td>
			   		 <td >Voucher Code</td>
			   		 <td >Voucher Type</td>
			   		 <td >Debit</td>
			   		 <td >Credit</td>
	   		   	</tr>
	   		   	<tr><td colspan='7'><hr /></td></tr>
				$opening_details 
				$main_details
				<tfoot>
					$closing_details1
					$closing_details2
				</tfoot>
		     </table>
	        </body></html>";
			
		return $html;
	} 
}?>




