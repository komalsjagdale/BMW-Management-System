<?php

class Temp_debit_credit_model extends CI_Model {

	function get_records_discontinued_occupier()
	{
		$this->delete_credit_records();
		$this->delete_debit_records();
		$data=array();

		date_default_timezone_set('Asia/Kolkata');

		$division_id=$this->input->post('division_id');
		$category_id =$this->input->post('category_id');

		if($division_id != '' && $category_id == '')
		{
			$data =$this->credit_rows_divisionwise_discontinued_occu($division_id);
		}
		else if($category_id != '' && $division_id == '')
		{
			$data =$this->credit_rows_categorywise_discontinued_occu($category_id);
		}
		else if($category_id != '' && $division_id != '')
		{
			$data =$this->credit_rows_division_categorywise_discontinued_occu($division_id,$category_id);
		}
		else {
			$data =$this->credit_rows_data_discontinued_occu();
		}

		return $data;
	}

	function get_records()
	{
		$this->delete_credit_records();
		$this->delete_debit_records();
		$data=array();

		date_default_timezone_set('Asia/Kolkata');

		$division_id=$this->input->post('division_id');
		$category_id =$this->input->post('category_id');

		if($division_id != '' && $category_id == '')
		{
			$data =$this->credit_rows_divisionwise($division_id);
		}
		else if($category_id != '' && $division_id == '')
		{
			$data =$this->credit_rows_categorywise($category_id);
		}
		else if($category_id != '' && $division_id != '')
		{
			$data =$this->credit_rows_division_categorywise($division_id,$category_id);
		}
		else {
			$data =$this->credit_rows_data();
		}

		return $data;
	}

	function credit_rows_division_categorywise_discontinued_occu($division_id,$category_id)
	{
		date_default_timezone_set('Asia/Kolkata');
		$from = $this->input->post('from');

		$from_date=date("Y-m-d",strtotime($from));
		$query= $this->db->query("select cust_code,SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS opening_sum , Case when
		opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END as opening
		from bmwregistration, ledger_transactions
		where bmwregistration.ledger_id = ledger_transactions.OccupierID and
		bmwregistration.occu_category = '$category_id' and
		bmwregistration.is_closed = 'YES' and
		bmwregistration.occu_division = '$division_id' and
		VoucherDate <= '$from_date'
		group by cust_code " );

		$data =$query->result();

		foreach ($data as $row) {

			$this->add_credit_record($row->cust_code,$row->opening_sum+$row->opening);
		}

		$to = $this->input->post('to');
		$to_date=date("Y-m-d",strtotime($to));

		$query= $this->db->query("select cust_code,SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS opening_sum , Case when
		opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END as opening
		from bmwregistration, ledger_transactions
		where bmwregistration.ledger_id = ledger_transactions.OccupierID and
		bmwregistration.occu_category = '$category_id' and
		bmwregistration.is_closed = 'YES' and
		bmwregistration.occu_division = '$division_id' and
		VoucherDate <= '$to_date'
		group by cust_code" );

		$data =$query->result();

		foreach ($data as $row) {

			$this->add_debit_record($row->cust_code,$row->opening_sum+$row->opening);
		}

		$query= $this->db->query("select bmwregistration.cust_code as customer_code,occu_name, SUM(CASE WHEN VoucherType = 'S' THEN Amount ELSE 0 END) AS salesSum,SUM(CASE
		WHEN VoucherType = 'I' THEN Amount ELSE 0 END) AS interest_sum,SUM(CASE WHEN VoucherType = 'P' THEN Amount ELSE 0 END) AS chequereturn_sum,SUM(CASE WHEN
		VoucherType = 'R' THEN Amount ELSE 0 END) AS receipt_sum,SUM(CASE WHEN VoucherType = 'D' THEN Amount ELSE 0
		END) AS debit_sum,SUM(CASE WHEN VoucherType = 'N' THEN Amount ELSE 0 END) AS credit_sum, debit_amount,credit_amount
		from bmwregistration, ledger_transactions,temp_opening_balance,temp_closing_balance
		where bmwregistration.ledger_id = ledger_transactions.OccupierID and
		bmwregistration.cust_code = temp_opening_balance.cust_code and
		bmwregistration.occu_category = '$category_id' and
		bmwregistration.is_closed = 'YES' and
		bmwregistration.occu_division = '$division_id' and
		bmwregistration.cust_code = temp_closing_balance.cust_code and
		VoucherDate >= '$from_date' and
		VoucherDate <= '$to_date'
		group by bmwregistration.cust_code" );

		return $query->result();

	}

	function credit_rows_categorywise_discontinued_occu($category_id)
	{
		date_default_timezone_set('Asia/Kolkata');
		$from = $this->input->post('from');

		$from_date=date("Y-m-d",strtotime($from));
		$query= $this->db->query("select cust_code,SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS opening_sum , Case when
		opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END as opening
		from bmwregistration, ledger_transactions
		where bmwregistration.ledger_id = ledger_transactions.OccupierID and
		bmwregistration.occu_category = '$category_id' and
		bmwregistration.is_closed = 'YES' and
		VoucherDate <= '$from_date'
		group by cust_code " );

		$data =$query->result();

		foreach ($data as $row) {

			$this->add_credit_record($row->cust_code,$row->opening_sum+$row->opening);
		}

		$to = $this->input->post('to');
		$to_date=date("Y-m-d",strtotime($to));

		$query= $this->db->query("select cust_code,SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS opening_sum , Case when
		opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END as opening
		from bmwregistration, ledger_transactions
		where bmwregistration.ledger_id = ledger_transactions.OccupierID and
		bmwregistration.occu_category = '$category_id' and
		bmwregistration.is_closed = 'YES' and
		VoucherDate <= '$to_date'
		group by cust_code" );

		$data =$query->result();

		foreach ($data as $row) {

			$this->add_debit_record($row->cust_code,$row->opening_sum+$row->opening);
		}

		$query= $this->db->query("select bmwregistration.cust_code as customer_code,occu_name, SUM(CASE WHEN VoucherType = 'S' THEN Amount ELSE 0 END) AS salesSum,SUM(CASE
		WHEN VoucherType = 'I' THEN Amount ELSE 0 END) AS interest_sum,SUM(CASE WHEN VoucherType = 'P' THEN Amount ELSE 0 END) AS chequereturn_sum,SUM(CASE WHEN
		VoucherType = 'R' THEN Amount ELSE 0 END) AS receipt_sum,SUM(CASE WHEN VoucherType = 'D' THEN Amount ELSE 0
		END) AS debit_sum,SUM(CASE WHEN VoucherType = 'N' THEN Amount ELSE 0 END) AS credit_sum, debit_amount,credit_amount
		from bmwregistration, ledger_transactions,temp_opening_balance,temp_closing_balance
		where bmwregistration.ledger_id = ledger_transactions.OccupierID and
		bmwregistration.cust_code = temp_opening_balance.cust_code and
		bmwregistration.occu_category = '$category_id' and
		bmwregistration.is_closed = 'YES' and
		bmwregistration.cust_code = temp_closing_balance.cust_code and
		VoucherDate >= '$from_date' and
		VoucherDate <= '$to_date'
		group by bmwregistration.cust_code" );

		return $query->result();

	}

	function credit_rows_divisionwise_discontinued_occu($division_id)
	{
		date_default_timezone_set('Asia/Kolkata');
		$from = $this->input->post('from');

		$from_date=date("Y-m-d",strtotime($from));
		$query= $this->db->query("select cust_code,SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS opening_sum , Case when
		opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END as opening
		from bmwregistration, ledger_transactions
		where bmwregistration.ledger_id = ledger_transactions.OccupierID and
		bmwregistration.occu_division = '$division_id' and
		bmwregistration.is_closed = 'YES' and
		VoucherDate <= '$from_date'
		group by cust_code " );

		$data =$query->result();

		foreach ($data as $row) {

			$this->add_credit_record($row->cust_code,$row->opening_sum+$row->opening);
		}

		$to = $this->input->post('to');
		$to_date=date("Y-m-d",strtotime($to));

		$query= $this->db->query("select cust_code,SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS opening_sum , Case when
		opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END as opening
		from bmwregistration, ledger_transactions
		where bmwregistration.ledger_id = ledger_transactions.OccupierID and
		bmwregistration.occu_division = '$division_id' and
		bmwregistration.is_closed = 'YES' and
		VoucherDate <= '$to_date'
		group by cust_code" );

		$data =$query->result();

		foreach ($data as $row) {

			$this->add_debit_record($row->cust_code,$row->opening_sum+$row->opening);
		}

		$query= $this->db->query("select bmwregistration.cust_code as customer_code,occu_name, SUM(CASE WHEN VoucherType = 'S' THEN Amount ELSE 0 END) AS salesSum,SUM(CASE
		WHEN VoucherType = 'I' THEN Amount ELSE 0 END) AS interest_sum,SUM(CASE WHEN VoucherType = 'P' THEN Amount ELSE 0 END) AS chequereturn_sum,SUM(CASE WHEN
		VoucherType = 'R' THEN Amount ELSE 0 END) AS receipt_sum,SUM(CASE WHEN VoucherType = 'D' THEN Amount ELSE 0
		END) AS debit_sum,SUM(CASE WHEN VoucherType = 'N' THEN Amount ELSE 0 END) AS credit_sum, debit_amount,credit_amount
		from bmwregistration, ledger_transactions,temp_opening_balance,temp_closing_balance
		where bmwregistration.ledger_id = ledger_transactions.OccupierID and
		bmwregistration.cust_code = temp_opening_balance.cust_code and
		bmwregistration.occu_division = '$division_id' and
		bmwregistration.is_closed = 'YES' and
		bmwregistration.cust_code = temp_closing_balance.cust_code and
		VoucherDate >= '$from_date' and
		VoucherDate <= '$to_date'
		group by bmwregistration.cust_code" );

		return $query->result();

	}

	function credit_rows_data_discontinued_occu()
	{
		date_default_timezone_set('Asia/Kolkata');
		$from = $this->input->post('from');

		$from_date=date("Y-m-d",strtotime($from));
		$query= $this->db->query("select cust_code,SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS opening_sum , Case when
		opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END as opening
		from bmwregistration, ledger_transactions
		where bmwregistration.ledger_id = ledger_transactions.OccupierID and
		bmwregistration.is_closed = 'YES' and
		VoucherDate <= '$from_date'
		group by cust_code " );

		$data =$query->result();

		foreach ($data as $row) {

			$this->add_credit_record($row->cust_code,$row->opening_sum+$row->opening);
		}

		$to = $this->input->post('to');
		$to_date=date("Y-m-d",strtotime($to));

		$query= $this->db->query("select cust_code,SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS opening_sum , Case when
		opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END as opening
		from bmwregistration, ledger_transactions
		where bmwregistration.ledger_id = ledger_transactions.OccupierID and
		bmwregistration.is_closed = 'YES' and
		VoucherDate <= '$to_date'
		group by cust_code" );

		$data =$query->result();

		foreach ($data as $row) {

			$this->add_debit_record($row->cust_code,$row->opening_sum+$row->opening);
		}

		$query= $this->db->query("select bmwregistration.cust_code as customer_code,occu_name, SUM(CASE WHEN VoucherType = 'S' THEN Amount ELSE 0 END) AS salesSum,SUM(CASE
		WHEN VoucherType = 'I' THEN Amount ELSE 0 END) AS interest_sum,SUM(CASE WHEN VoucherType = 'P' THEN Amount ELSE 0 END) AS chequereturn_sum,SUM(CASE WHEN
		VoucherType = 'R' THEN Amount ELSE 0 END) AS receipt_sum,SUM(CASE WHEN VoucherType = 'D' THEN Amount ELSE 0
		END) AS debit_sum,SUM(CASE WHEN VoucherType = 'N' THEN Amount ELSE 0 END) AS credit_sum, debit_amount,credit_amount
		from bmwregistration, ledger_transactions,temp_opening_balance,temp_closing_balance
		where bmwregistration.ledger_id = ledger_transactions.OccupierID and
		bmwregistration.cust_code = temp_opening_balance.cust_code and
		bmwregistration.cust_code = temp_closing_balance.cust_code and
		bmwregistration.is_closed = 'YES' and
		VoucherDate >= '$from_date' and
		VoucherDate <= '$to_date'
		group by bmwregistration.cust_code" );

		return $query->result();

	}

	function get_accounts_summary($close_condtion)
	{
		date_default_timezone_set('Asia/Kolkata');

		 $from_date=date('Y-m-d',strtotime($this->input->post('from')));
		 $to_date = date('Y-m-d',strtotime($this->input->post('to'))).' 23:59:59';

		// $category=$this->input->post('category_id');
		// $divi=$this->input->post('division_id');
		$close=$this->input->post('close');
		// $city=$this->input->post('city');
		// $zone = $this->input->post('zone_id');
		$occupier_id = $this->input->post('occupier_id');
		$bagsales=$this->input->post('ledger_type');

		$occu_ward=$this->input->post('occu_ward');
		$zone=$this->input->post('zone');
		$mpcb_zone=$this->input->post('mpcb_zone');
		$occu_area=$this->input->post('city');
		$occu_location_id=$this->input->post('occu_location_id');
		$divi=$this->input->post('division');
		$category=$this->input->post('category');
		$billing_type=$this->input->post('billing_type');
		$category_group=$this->input->post('category_group');
		$taxcategory=$this->input->post('taxcategory');
        $undertaking=$this->input->post('undertaking');
		$rating_id=$this->input->post('rating_id');

		$InvoiceFrequency='';$cat_group_condition="";$TaxCategory = "";

		$divicondition="";  $categorycondition="";  $occu_condition="";
		$citycondition=""; $close_condtion="";$ratecondition="";
		$wardcondition="";
		$zonecondition="";
		$mpcbzonecondition="";
		$loccondition="";
		// if($divi != "" )
		// $divicondition="and r.occu_division = $divi";
		// if($category!= "")
		// $categorycondition="and r.occu_category='$category'";
		// if($city != "")
		// $citycondition="and r.occu_area='$city'";
		if($occupier_id != "")
		$occu_condition="and r.occupier_id='$occupier_id'";

		if($close_condtion == "YES")
		{
			$close_condtion="and r.is_closed > 0";
			//$close_condtion="and (r.is_closed = 'YES' and r.occu_closure_date>'$from_date')";
		}
		// if($zone!='') {
		// 	$zone_condition ="and r.zone='$zone'";
		// }
		if($rating_id != "")
  $ratecondition="and e.rating_id='$rating_id'";
else
  $ratecondition="";
		if ($undertaking != "") 
		$undertakingcondition = "and e.undertaking='$undertaking'";	
else
$undertakingcondition="";
		if($category_group != "" )
		$cat_group_condition="and c.master_cat_id=$category_group";
		else
		$cat_group_condition = "";

		if($billing_type != "" )
		$InvoiceFrequency="and e.InvoiceFrequency='$billing_type'";
		else
			$InvoiceFrequency = "";

			if($taxcategory != "" )
			$TaxCategory="and e.TaxCategory='$taxcategory'";
			else
			$TaxCategory = "";


		if($category != "")
		$categorycondition="and r.occu_category='$category'";
   else
		$categorycondition="";
   if($occu_area != "")
	   $citycondition="and r.occu_area='$occu_area'";
   else
	   $citycondition="";
   if($zone != "")
	   $zonecondition="and r.zone='$zone'";
   else
	   $zonecondition="";
   if($mpcb_zone != "")
	   $mpcbzonecondition="and r.mpcb_zone='$mpcb_zone'";
   else
	   $mpcbzonecondition="";
   if($occu_ward != "")
		$wardcondition="and d.occu_ward = '$occu_ward'";
   else
	   $wardcondition="";
   if($occu_location_id != "")
	   $loccondition="and occu_location_id='$occu_location_id'";
   else
   $loccondition="";
   if($divi != "" )
	   $divicondition="and r.occu_division = $divi";
   else
	   $divicondition="";

		if($bagsales=="3") //both
		{
			$salessum="l.voucher_type in('S','Item Sale','REG','SDG')";
			$Bag_condition="";
		}
		elseif($bagsales=="2") //bag & sticker
		{
			$salessum="l.voucher_type in('S') and l.trans_type in('Sticker Sale','Bag sale')";
			$Bag_condition="and l.trans_type in('Sticker Sale','Bag sale')";
		}
		elseif($bagsales=="1") //service
		{
			$salessum="l.voucher_type in('S','REG') and l.trans_type not in('Sticker Sale','Bag sale')";
			$Bag_condition="and l.trans_type not in('Sticker Sale','Bag sale')";
		}

	// $query=$this->db->query("select pi2.pi_grandtotal_notacc, eleven.pi_opening,pi.*,zero.account_id, ten.gst_amount, zero.name,zero.occupier_id,one.voucher_date, one.cheque_no, one.voucher_code, zero.old_cust_no,zero.cust_code,zero.cust_code,zero.is_closed, zero.occu_name, zero.occu_closure_date, round(coalesce(two1.opening_sum,0)+coalesce (two.opening,0),2) as open_bal, round(coalesce(one.sales_sum+coalesce(ten.gst_amount,0),0)) as salesSum,coalesce(one.sales_sum,0) as basicAmt, coalesce(one.cgst+one.sgst+one.Igst,0) as GST_AMT, round(coalesce(one.interest_sum,0),2) as interest_sum, round(coalesce(one.chequereturn_sum,0),2) as chequereturn_sum, round(coalesce(one.jv,0),2) as jv, round(coalesce(one.receipt_sum,0),2) as receipt_sum, round(coalesce(one.debit_sum,0),2) as debit_sum, round(coalesce(one.credit_sum,0),2) as credit_sum,round(coalesce(one.tds_sum,0),2) as tds_sum, round(coalesce(one.GSTtds_sum,0),2) as GSTtds_sum, round((coalesce(one.sales_sum+ten.gst_amount,0)+coalesce(one.interest_sum,0)+coalesce(one.chequereturn_sum,0) +coalesce (one.debit_sum,0)+coalesce(two1.opening_sum,0)+coalesce(two.opening,0)+coalesce(one.jv,0) -coalesce(one.receipt_sum,0)-coalesce(one.credit_sum,0)-coalesce(one.tds_sum,0)-coalesce(one.GSTtds_sum,0)),2)as close_bal from (select occu_name, is_closed, occu_closure_date,cust_code,old_cust_no,r.occupier_id,account_id,r.zone,d.name FROM bmwregistration r, division_data_entity d, general_ledger gl, category_data_entity c, occupier_extra_details e, occupier_ratings o_rate  where r.occu_division = d.div_id and r.occupier_id = gl.customer_id and r.occu_category = c.cat_id and r.occupier_id = e.occupier_id and e.rating_id = o_rate.rating_id $wardcondition $categorycondition $loccondition $mpcbzonecondition $zonecondition $divicondition $citycondition $occu_condition $undertakingcondition $ratecondition $cat_group_condition $InvoiceFrequency $TaxCategory $close_condtion GROUP BY gl.account_id ) AS zero
	// LEFT JOIN (select l.voucher_date, l.cheque_no, l.voucher_code, SUM(CASE WHEN l.voucher_type = 'I' THEN amount ELSE 0 END) AS interest_sum, SUM(CASE WHEN l.voucher_type in('P') THEN amount ELSE 0 END) AS chequereturn_sum, SUM(CASE WHEN l.voucher_type in('J') and l.drcr_type='Dr' THEN amount ELSE 0 END) AS jv, SUM(CASE WHEN l.voucher_type in('R','SD','BC','J') and drcr_type = 'Cr' $Bag_condition THEN amount ELSE 0 END) AS receipt_sum, SUM(CASE WHEN l.voucher_type = 'D' THEN amount ELSE 0 END) AS debit_sum, SUM(CASE WHEN l.voucher_type = 'C' THEN amount ELSE 0 END) AS credit_sum,SUM(CASE WHEN l.voucher_type = 'T' THEN amount ELSE 0 END) AS tds_sum, SUM(CASE WHEN l.voucher_type = 'GT' THEN amount ELSE 0 END) AS GSTtds_sum, SUM(CASE WHEN $salessum THEN (amount) ELSE 0 END) AS sales_sum, SUM(CASE WHEN l.voucher_type='Sales CGST' and l.drcr_type='dr' THEN amount ELSE 0 END) AS cgst, SUM(CASE WHEN l.voucher_type='Sales SGST' and l.drcr_type='dr' THEN amount ELSE 0 END) AS sgst, SUM(CASE WHEN l.voucher_type='Sales
	// IGST' and l.drcr_type='dr' THEN amount ELSE 0 END) AS Igst, l.account_id from voucher_transaction l where date(l.voucher_date) between '$from_date' and '$to_date' and l.cancel=0 group by l.account_id) 
	// AS one ON zero.account_id = one.account_id 
	// LEFT JOIN (select SUM(CASE WHEN drcr_type = 'Dr' THEN amount ELSE (-amount) end)
	// AS opening_sum,account_id from voucher_transaction l where l.voucher_date < '$from_date' and cancel=0 $Bag_condition group by l.account_id) as two1 on (zero.account_id=two1.account_id) LEFT JOIN (select Case when gl.opening_bal_type ='Dr' THEN gl.opening_balance ELSE -gl.opening_balance END as opening,account_id from general_ledger gl group by gl.account_id)as two on (zero.account_id=two.account_id) LEFT JOIN (select one.occupier_id,sum(one.gst_amount) as gst_amount from (select round(sum(amount)) as gst_amount, occupier_id From voucher_transaction v, general_ledger l where (voucher_type='Sales CGST' or voucher_type='Sales SGST' or voucher_type='Sales IGST') and v.account_id=l.account_id and v.occupier_id=l.customer_id and l.group_no=8 and date(v.voucher_date) between '$from_date' and '$to_date' group by voucher_code) as one group by one.occupier_id) as ten on (zero.occupier_id=ten.occupier_id)
	// LEFT JOIN ( select p.occupier_id, coalesce(sum(p.GrandTotal),0) as pi_grandtotal from proforma_invoice_master p where date(p.InvoiceDate) between '$from_date' and '$to_date' and p.IsCancelled=0 and p.status='G' group by p.occupier_id ) as pi on zero.occupier_id=pi.occupier_id 
	// LEFT JOIN ( select p.occupier_id, coalesce(sum(p.GrandTotal),0) as pi_grandtotal_notacc from proforma_invoice_master p where date(p.InvoiceDate) between '$from_date' and '$to_date' and p.IsCancelled=0 and p.status='G' and accepted=0 group by p.occupier_id ) as pi2 on zero.occupier_id=pi2.occupier_id 
	// LEFT JOIN ( select p.occupier_id, coalesce(sum(p.GrandTotal),0) as pi_opening from proforma_invoice_master p where date(p.InvoiceDate) < '$from_date'  and p.IsCancelled=0 and p.status='G' group by p.occupier_id ) as eleven on zero.occupier_id=eleven.occupier_id order by zero.occu_name;");
 
	$query=$this->db->query("select pi2.pi_grandtotal_notacc, eleven.pi_opening,pi.*,zero.account_id, ten.gst_amount,zero.rating_id,zero.name,zero.occupier_id,one.voucher_date, one.cheque_no, one.voucher_code, zero.old_cust_no,zero.cust_code,zero.cust_code,zero.is_closed, zero.occu_name, zero.occu_closure_date, round(coalesce(two1.opening_sum,0)+coalesce (two.opening,0),2) as open_bal, round(coalesce(one.sales_sum+coalesce(ten.gst_amount,0),0)) as salesSum,coalesce(one.sales_sum,0) as basicAmt, coalesce(one.cgst+one.sgst+one.Igst,0) as GST_AMT, round(coalesce(one.interest_sum,0),2) as interest_sum, round(coalesce(one.chequereturn_sum,0),2) as chequereturn_sum, round(coalesce(one.jv,0),2) as jv, round(coalesce(one.receipt_sum,0),2) as receipt_sum, round(coalesce(one.debit_sum,0),2) as debit_sum, round(coalesce(one.credit_sum,0),2) as credit_sum,round(coalesce(one.tds_sum,0),2) as tds_sum, round(coalesce(one.GSTtds_sum,0),2) as GSTtds_sum, round((coalesce(one.sales_sum+ten.gst_amount,0)+coalesce(one.interest_sum,0)+coalesce(one.chequereturn_sum,0) +coalesce (one.debit_sum,0)+coalesce(two1.opening_sum,0)+coalesce(two.opening,0)+coalesce(one.jv,0) -coalesce(one.receipt_sum,0)-coalesce(one.credit_sum,0)-coalesce(one.tds_sum,0)-coalesce(one.GSTtds_sum,0)),2)as close_bal from (select occu_name, is_closed, occu_closure_date,cust_code,old_cust_no,r.occupier_id,account_id,r.zone,d.name,e.rating_id FROM bmwregistration r, division_data_entity d, general_ledger gl, category_data_entity c, occupier_extra_details e  where r.occu_division = d.div_id and r.occupier_id = gl.customer_id and r.occu_category = c.cat_id and r.occupier_id = e.occupier_id $wardcondition $categorycondition $loccondition $mpcbzonecondition $zonecondition $divicondition $citycondition $occu_condition $undertakingcondition $ratecondition $cat_group_condition $InvoiceFrequency $TaxCategory $close_condtion GROUP BY gl.account_id ) AS zero
	LEFT JOIN (select l.voucher_date, l.cheque_no, l.voucher_code, SUM(CASE WHEN l.voucher_type = 'I' THEN amount ELSE 0 END) AS interest_sum, SUM(CASE WHEN l.voucher_type in('P') THEN amount ELSE 0 END) AS chequereturn_sum, SUM(CASE WHEN l.voucher_type in('J') and l.drcr_type='Dr' THEN amount ELSE 0 END) AS jv, SUM(CASE WHEN l.voucher_type in('R','SD','BC','J') and drcr_type = 'Cr' $Bag_condition THEN amount ELSE 0 END) AS receipt_sum, SUM(CASE WHEN l.voucher_type = 'D' THEN amount ELSE 0 END) AS debit_sum, SUM(CASE WHEN l.voucher_type = 'C' THEN amount ELSE 0 END) AS credit_sum,SUM(CASE WHEN l.voucher_type = 'T' THEN amount ELSE 0 END) AS tds_sum, SUM(CASE WHEN l.voucher_type = 'GT' THEN amount ELSE 0 END) AS GSTtds_sum, SUM(CASE WHEN $salessum THEN (amount) ELSE 0 END) AS sales_sum, SUM(CASE WHEN l.voucher_type='Sales CGST' and l.drcr_type='dr' THEN amount ELSE 0 END) AS cgst, SUM(CASE WHEN l.voucher_type='Sales SGST' and l.drcr_type='dr' THEN amount ELSE 0 END) AS sgst, SUM(CASE WHEN l.voucher_type='Sales
	IGST' and l.drcr_type='dr' THEN amount ELSE 0 END) AS Igst, l.account_id from voucher_transaction l where date(l.voucher_date) between '$from_date' and '$to_date' and l.cancel=0 group by l.account_id) 
	AS one ON zero.account_id = one.account_id 
	LEFT JOIN (select SUM(CASE WHEN drcr_type = 'Dr' THEN amount ELSE (-amount) end)
	AS opening_sum,account_id from voucher_transaction l where l.voucher_date < '$from_date' and cancel=0 $Bag_condition group by l.account_id) as two1 on (zero.account_id=two1.account_id) LEFT JOIN (select Case when gl.opening_bal_type ='Dr' THEN gl.opening_balance ELSE -gl.opening_balance END as opening,account_id from general_ledger gl group by gl.account_id)as two on (zero.account_id=two.account_id) LEFT JOIN (select one.occupier_id,sum(one.gst_amount) as gst_amount from (select round(sum(amount)) as gst_amount, occupier_id From voucher_transaction v, general_ledger l where (voucher_type='Sales CGST' or voucher_type='Sales SGST' or voucher_type='Sales IGST') and v.account_id=l.account_id and v.occupier_id=l.customer_id and l.group_no=8 and date(v.voucher_date) between '$from_date' and '$to_date' group by voucher_code) as one group by one.occupier_id) as ten on (zero.occupier_id=ten.occupier_id)
	LEFT JOIN ( select p.occupier_id, coalesce(sum(p.GrandTotal),0) as pi_grandtotal from proforma_invoice_master p where date(p.InvoiceDate) between '$from_date' and '$to_date' and p.IsCancelled=0 and p.status='G' group by p.occupier_id ) as pi on zero.occupier_id=pi.occupier_id 
	LEFT JOIN ( select p.occupier_id, coalesce(sum(p.GrandTotal),0) as pi_grandtotal_notacc from proforma_invoice_master p where date(p.InvoiceDate) between '$from_date' and '$to_date' and p.IsCancelled=0 and p.status='G' and accepted=0 group by p.occupier_id ) as pi2 on zero.occupier_id=pi2.occupier_id 
	LEFT JOIN ( select p.occupier_id, coalesce(sum(p.GrandTotal),0) as pi_opening from proforma_invoice_master p where date(p.InvoiceDate) < '$from_date'  and p.IsCancelled=0 and p.status='G' group by p.occupier_id ) as eleven on zero.occupier_id=eleven.occupier_id
	LEFT JOIN ( select * from occupier_ratings) as o_rate on zero.rating_id=o_rate.rating_id order by zero.occu_name;");

	return $query->result();



	}

	function account_outstanding($close_condtion)
	{
		$to_date = date('Y-m-d',strtotime($this->input->post('to')));
		$lastMonth_date = date('Y-m-d',strtotime("$to_date -1 month"));
		$direct=$this->input->post('direct');
		// $category=$this->input->post('category_id');
		// $divi=$this->input->post('division_id');
		$close=$this->input->post('close');
		// $city=$this->input->post('city');
		$occupier_id=$this->input->post('occupier_id');
		// $zone = $this->input->post('zone_id');
		$ledger_type=$this->input->post('ledger_type');
		$covid_receipt = $this->input->post('covid_receipt');

		$occu_ward=$this->input->post('occu_ward');
		$zone=$this->input->post('zone');
		$mpcb_zone=$this->input->post('mpcb_zone');
		$occu_area=$this->input->post('city');
		$occu_location_id=$this->input->post('occu_location_id');
		$divi=$this->input->post('division');
		$category=$this->input->post('category');
		$billing_type=$this->input->post('billing_type');
		$category_group=$this->input->post('category_group');
		$taxcategory=$this->input->post('taxcategory');
		$undertaking = $this->input->post('undertaking');
		$occupier_id=$this->input->post('occupier_id');
		$rating_id=$this->input->post('rating_id');

		$undertakingcondition = "";$occupiercondition="";$ratecondition="";$InvoiceFrequency='';$cat_group_condition="";$TaxCategory = "";
		$divicondition="";  $categorycondition="";  $citycondition=""; 
		$bagcondition='';$wardcondition="";
		$zonecondition="";
		$mpcbzonecondition="";
		$loccondition="";

		if ($undertaking != "") 
		$undertakingcondition = "and e.undertaking='$undertaking'";	
else
$undertakingcondition="";
		if($occupier_id != "")
  $occupiercondition="and r.occupier_id='$occupier_id'";
else
  $occupiercondition="";
if($rating_id != "")
  $ratecondition="and e.rating_id='$rating_id'";
else
  $ratecondition="";
		if($category_group != "" )
		$cat_group_condition="and c.master_cat_id=$category_group";
		else
		$cat_group_condition = "";

		if($billing_type != "" )
		$InvoiceFrequency="and e.InvoiceFrequency='$billing_type'";
		else
			$InvoiceFrequency = "";

			if($taxcategory != "" )
			$TaxCategory="and e.TaxCategory='$taxcategory'";
			else
			$TaxCategory = "";


		if($category != "")
			 $categorycondition="and r.occu_category='$category'";
		else
			 $categorycondition="";
		if($occu_area != "")
			$citycondition="and r.occu_area='$occu_area'";
		else
			$citycondition="";
		if($zone != "")
			$zonecondition="and r.zone='$zone'";
		else
			$zonecondition="";
		if($mpcb_zone != "")
			$mpcbzonecondition="and r.mpcb_zone='$mpcb_zone'";
		else
			$mpcbzonecondition="";
		if($occu_ward != "")
			 $wardcondition="and d.occu_ward = '$occu_ward'";
		else
			$wardcondition="";
		if($occu_location_id != "")
			$loccondition="and occu_location_id='$occu_location_id'";
		else
		$loccondition="";
		if($divi != "" )
			$divicondition="and r.occu_division = $divi";
		else
			$divicondition="";

		$close_condtion="";
		/*if($close=='')
			$close_condtion="and r.is_closed=0";//both occupier consider
		else if($close=='1')
			$close_condtion="and discontinue_status in(0,1,2,4,5,'',null)";//Active and Temporary closed
		else if($close=='2')
			$close_condtion="and discontinue_status in(0,'',null)";//only active
		else if($close=='3')
			$close_condtion="and discontinue_status in(1,2,4,5)";//Temporary closed
		else
			$close_condtion="and r.is_closed = '0'"; //occupier which is not close*/
		
		if($ledger_type=="3") //both
		{
			if($covid_receipt=="1") // include covid receipt
			$bagcondition="";
			if($covid_receipt=="2") // exclude covid receipt
			$bagcondition="and (trans_type not in('CDR') OR narration!='Covid weight invoice generated')";
			if($covid_receipt=="3") // only covid receipt
			$bagcondition="and (trans_type in('CDR') OR narration='Covid weight invoice generated')";
		}
		elseif($ledger_type=="2") //bag & sticker
		$bagcondition="and trans_type in('Sticker Sale','Bag sale')";
		elseif($ledger_type=="1") //service
		{
			if($covid_receipt=="1") // include covid receipt
			$bagcondition="and trans_type not in('Sticker Sale','Bag sale')";
			if($covid_receipt=="2") // exclude covid receipt
			$bagcondition="and (trans_type not in('Sticker Sale','Bag sale','CDR') OR narration!='Covid weight invoice generated')";
			if($covid_receipt=="3") // only covid receipt
			$bagcondition="and (trans_type in('CDR') OR narration='Covid weight invoice generated')";
		}

		// FLOOR funtion userd in query to avoid decimal places
// $query=$this->db->query("  select coalesce(m_id,0) as message_id,one.rating_id,one.account_id, one.occupier_id, one.name, one.opening, cust_code, one.occu_name, one.is_closed, one.occu_mobile, one.contact_person, two.proforma_close_bal,two.InvoiceDate from (select e.rating_id,d.name, gl.account_id,gl.customer_id, Case when opening_bal_type ='DR' THEN round(gl.opening_balance) ELSE round(-gl.opening_balance) END as opening, occu_name, is_closed, r.occu_mobile, r.contact_person, occu_closure_date, cust_code,r.occupier_id, r.zone from general_ledger gl, bmwregistration r, division_data_entity d,category_data_entity c,occupier_extra_details e where r.occu_division=d.div_id and r.occupier_id=gl.customer_id and r.occu_category = c.cat_id and r.occupier_id=e.occupier_id $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $close_condtion $InvoiceFrequency $cat_group_condition $TaxCategory $undertakingcondition $occupiercondition $ratecondition group by gl.account_id)as one left join(select InvoiceCode,InvoiceDate,occupier_id, coalesce(sum(GrandTotal),0)as proforma_close_bal, accepted_value ,status from (select k.*, if(status='G',0,coalesce(accepted_value,0)) as accepted_value  from (select p.InvoiceCode,p.InvoiceDate,p.occupier_id, GrandTotal, receipt_id, p.status from proforma_invoice_master p, general_ledger gl, bmwregistration r, division_data_entity d,category_data_entity c,occupier_extra_details e where r.occu_division=d.div_id and p.occupier_id=r.occupier_id and r.occupier_id=gl.customer_id and r.occu_category = c.cat_id and r.occupier_id=e.occupier_id and IsCancelled=0 and status='G' and invoicedate<= '$to_date' $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $close_condtion $InvoiceFrequency $cat_group_condition $TaxCategory $undertakingcondition $occupiercondition $ratecondition)as k left join(select voucher_id, if(voucher_date is null, 0, 1) as accepted_value from voucher_transaction where  date(voucher_date)<= '$to_date' )as v on(k.receipt_id=v.voucher_id)) as tmp2 where accepted_value=0  group by occupier_id)as two on(one.occupier_id=two.occupier_id)left join( select m_id,invoice_no,occupier_id from message_history group by invoice_no) as three on (two.InvoiceCode=three.invoice_no) ");

$query=$this->db->query("select coalesce(m_id,0) as message_id,one.rating_id,one.account_id, one.occupier_id, one.name, one.opening, cust_code, one.occu_name, one.is_closed, one.occu_mobile, one.contact_person, two.proforma_close_bal,two.InvoiceDate from (select e.rating_id,d.name, gl.account_id,gl.customer_id, Case when opening_bal_type ='DR' THEN round(gl.opening_balance) ELSE round(-gl.opening_balance) END as opening, occu_name, is_closed, r.occu_mobile, r.contact_person, occu_closure_date, cust_code,r.occupier_id, r.zone from general_ledger gl, bmwregistration r, division_data_entity d,category_data_entity c,occupier_extra_details e where r.occu_division=d.div_id and r.occupier_id=gl.customer_id and r.occu_category = c.cat_id and r.occupier_id=e.occupier_id $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $close_condtion $InvoiceFrequency $cat_group_condition $TaxCategory $undertakingcondition $occupiercondition $ratecondition group by gl.account_id)as one left join(select InvoiceCode,InvoiceDate,occupier_id, coalesce(sum(GrandTotal),0)as proforma_close_bal, accepted_value ,status from (select k.*, if(status='G',0,coalesce(accepted_value,0)) as accepted_value  from (select p.InvoiceCode,p.InvoiceDate,p.occupier_id, GrandTotal, receipt_id, p.status from proforma_invoice_master p, general_ledger gl, bmwregistration r, division_data_entity d,category_data_entity c,occupier_extra_details e where r.occu_division=d.div_id and p.occupier_id=r.occupier_id and r.occupier_id=gl.customer_id and r.occu_category = c.cat_id and r.occupier_id=e.occupier_id and IsCancelled=0 and status='G' and invoicedate<= '$to_date' $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $close_condtion $InvoiceFrequency $cat_group_condition $TaxCategory $undertakingcondition $occupiercondition $ratecondition)as k left join(select voucher_id, if(voucher_date is null, 0, 1) as accepted_value from voucher_transaction where  date(voucher_date)<= '$to_date' )as v on(k.receipt_id=v.voucher_id)) as tmp2 where accepted_value=0  group by occupier_id)as two on(one.occupier_id=two.occupier_id)left join( select m_id,invoice_no,occupier_id from message_history group by invoice_no) as three on (two.InvoiceCode=three.invoice_no)LEFT JOIN ( select * from occupier_ratings) as o_rate on one.rating_id=o_rate.rating_id ");
return $query->result();

	//where coalesce(two1.opening_sum,0)+coalesce(two.opening,0) >0 order by two.cust_code
	}
	/*******************************************************/

	function credit_rows_division_categorywise()
	{
		date_default_timezone_set('Asia/Kolkata');

		$from_date=$this->input->post('from');;
		$to_date = $this->input->post('to');
		$direct=$this->input->post('direct');

		$category=$this->input->post('category_id');
		$divi=$this->input->post('division_id');


		$divicondition="";
		$categorycondition="";


		if($divi != "" )
		$divicondition="and r.occu_division = $divi";
		else
		$divicondition="";
		if($category != "")
		$categorycondition="and r.occu_category='$category'";
		else
		$categorycondition="";



		$query= $this->db->query("select one.customer_code, one.occu_name,
		round(coalesce(two.opening_sum+two.opening),2) as open_bal,
		round(one.salesSum,2) as salesSum,round(one.interest_sum,2) as interest_sum, round(one.chequereturn_sum,2) as chequereturn_sum,
		round(one.receipt_sum,2) as receipt_sum, round(one.debit_sum,2) as debit_sum, round(one.credit_sum,2) as credit_sum,
		round((coalesce(two.opening_sum+two.opening)+one.salesSum+one.interest_sum+one.chequereturn_sum-one.receipt_sum+one.debit_sum-one.credit_sum),2) as close_bal
		from (select r.cust_code as customer_code, occu_name,
		SUM(CASE WHEN VoucherType = 'S' THEN Amount ELSE 0 END) AS salesSum,
		SUM(CASE WHEN l.VoucherType = 'I' THEN Amount ELSE 0 END) AS interest_sum,
		SUM(CASE WHEN l.VoucherType = 'P' THEN Amount ELSE 0 END) AS chequereturn_sum,
		SUM(CASE WHEN l.VoucherType = 'R' THEN Amount ELSE 0 END) AS receipt_sum,
		SUM(CASE WHEN l.VoucherType = 'D' THEN Amount ELSE 0 END) AS debit_sum,
		SUM(CASE WHEN VoucherType = 'N' THEN Amount ELSE 0 END) AS credit_sum
		from bmwregistration r, ledger_transactions l
		where r.ledger_id =  l.OccupierID
		$categorycondition
		$divicondition
		and r.is_closed = 'NO'
		and VoucherDate between '$from_date'
		and '$to_date'
		group by r.cust_code) as one
		LEFT JOIN
		(select r.cust_code, SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS opening_sum ,
		Case when opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END as opening
		from bmwregistration r, ledger_transactions l
		where r.ledger_id = l.OccupierID
		$categorycondition
		$divicondition
		and r.is_closed = 'NO'
		and VoucherDate < '$from_date'
		group by cust_code) as
		two on (one.customer_code=two.cust_code)
		order by one.customer_code  ; " );


		return $query->result();

	}

	function credit_rows_categorywise($category_id)
	{
		date_default_timezone_set('Asia/Kolkata');
		$from = $this->input->post('from');

		$from_date=date("Y-m-d",strtotime($from));
		$query= $this->db->query("select occu_division,occu_category,cust_code,SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS opening_sum , Case when
		opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END as opening
		from bmwregistration, ledger_transactions
		where bmwregistration.ledger_id = ledger_transactions.OccupierID and
		bmwregistration.is_closed = 'NO' and
		bmwregistration.occu_category = '$category_id' and
		VoucherDate <= '$from_date'
		group by cust_code " );

		$data =$query->result();

		foreach ($data as $row) {

			$this->add_credit_record($row->cust_code,$row->opening_sum+$row->opening,$row->occu_division,$row->occu_category);
		}

		$to = $this->input->post('to');
		$to_date=date("Y-m-d",strtotime($to));

		$query= $this->db->query("select  occu_division,occu_category,cust_code,SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS opening_sum , Case when
		opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END as opening
		from bmwregistration, ledger_transactions
		where bmwregistration.ledger_id = ledger_transactions.OccupierID and
		bmwregistration.is_closed = 'NO' and
		bmwregistration.occu_category = '$category_id' and
		VoucherDate <= '$to_date'
		group by cust_code" );

		$data =$query->result();

		foreach ($data as $row) {

			$this->add_credit_record($row->cust_code,$row->opening_sum+$row->opening,$row->occu_division,$row->occu_category);
		}

		$query= $this->db->query("select  occu_division,occu_category,bmwregistration.cust_code as customer_code,occu_name, SUM(CASE WHEN VoucherType = 'S' THEN Amount ELSE 0 END) AS salesSum,SUM(CASE
		WHEN VoucherType = 'I' THEN Amount ELSE 0 END) AS interest_sum,SUM(CASE WHEN VoucherType = 'P' THEN Amount ELSE 0 END) AS chequereturn_sum,SUM(CASE WHEN
		VoucherType = 'R' THEN Amount ELSE 0 END) AS receipt_sum,SUM(CASE WHEN VoucherType = 'D' THEN Amount ELSE 0
		END) AS debit_sum,SUM(CASE WHEN VoucherType = 'N' THEN Amount ELSE 0 END) AS credit_sum, debit_amount,credit_amount
		from bmwregistration, ledger_transactions,temp_opening_balance,temp_closing_balance
		where bmwregistration.ledger_id = ledger_transactions.OccupierID and
		bmwregistration.cust_code = temp_opening_balance.cust_code and
		bmwregistration.occu_category = '$category_id' and
		bmwregistration.is_closed = 'NO' and
		bmwregistration.cust_code = temp_closing_balance.cust_code and
		VoucherDate >= '$from_date' and
		VoucherDate <= '$to_date'
		group by bmwregistration.cust_code" );

		return $query->result();

	}

	function credit_rows_divisionwise($division_id)
	{
		date_default_timezone_set('Asia/Kolkata');
		$from = $this->input->post('from');

		$from_date=date("Y-m-d",strtotime($from));
		$query= $this->db->query("select cust_code,occu_division,occu_category,SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS opening_sum , Case when
		opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END as opening
		from bmwregistration, ledger_transactions
		where bmwregistration.ledger_id = ledger_transactions.OccupierID and
		bmwregistration.is_closed = 'NO' and
		bmwregistration.occu_division = '$division_id' and
		VoucherDate <= '$from_date'
		group by cust_code " );

		$data =$query->result();

		foreach ($data as $row) {

			$this->add_credit_record($row->cust_code,$row->opening_sum+$row->opening,$row->occu_division,$row->occu_category);
		}

		$to = $this->input->post('to');
		$to_date=date("Y-m-d",strtotime($to));

		$query= $this->db->query("select cust_code,occu_division,occu_category,SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS opening_sum , Case when
		opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END as opening
		from bmwregistration, ledger_transactions
		where bmwregistration.ledger_id = ledger_transactions.OccupierID and
		bmwregistration.is_closed = 'NO' and
		bmwregistration.occu_division = '$division_id' and
		VoucherDate <= '$to_date'
		group by cust_code" );

		$data =$query->result();

		foreach ($data as $row) {

			$this->add_credit_record($row->cust_code,$row->opening_sum+$row->opening,$row->occu_division,$row->occu_category);
		}

		$query= $this->db->query("select occu_division,occu_category,bmwregistration.cust_code as customer_code,occu_name, SUM(CASE WHEN VoucherType = 'S' THEN Amount ELSE 0 END) AS salesSum,SUM(CASE
		WHEN VoucherType = 'I' THEN Amount ELSE 0 END) AS interest_sum,SUM(CASE WHEN VoucherType = 'P' THEN Amount ELSE 0 END) AS chequereturn_sum,SUM(CASE WHEN
		VoucherType = 'R' THEN Amount ELSE 0 END) AS receipt_sum,SUM(CASE WHEN VoucherType = 'D' THEN Amount ELSE 0
		END) AS debit_sum,SUM(CASE WHEN VoucherType = 'N' THEN Amount ELSE 0 END) AS credit_sum, debit_amount,credit_amount
		from bmwregistration, ledger_transactions,temp_opening_balance,temp_closing_balance
		where bmwregistration.ledger_id = ledger_transactions.OccupierID and
		bmwregistration.cust_code = temp_opening_balance.cust_code and
		bmwregistration.occu_division = '$division_id' and
		bmwregistration.is_closed = 'NO' and
		bmwregistration.cust_code = temp_closing_balance.cust_code and
		VoucherDate >= '$from_date' and
		VoucherDate <= '$to_date'
		group by bmwregistration.cust_code" );

		return $query->result();

	}

	function credit_rows_data()
	{
		date_default_timezone_set('Asia/Kolkata');
		$from = $this->input->post('from');

		$from_date=date("Y-m-d",strtotime($from));
		$query= $this->db->query("select cust_code,occu_division,occu_category,SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS opening_sum , Case when
		opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END as opening
		from bmwregistration, ledger_transactions
		where bmwregistration.ledger_id = ledger_transactions.OccupierID and
		bmwregistration.is_closed = 'NO' and
		VoucherDate <= '$from_date'
		group by cust_code " );

		$data =$query->result();

		foreach ($data as $row) {

			$this->add_credit_record($row->cust_code,$row->opening_sum+$row->opening,$row->occu_division,$row->occu_category);
		}

		$to = $this->input->post('to');
		$to_date=date("Y-m-d",strtotime($to));

		$query= $this->db->query("select cust_code,occu_division,occu_category,SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS opening_sum , Case when
		opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END as opening
		from bmwregistration, ledger_transactions
		where bmwregistration.ledger_id = ledger_transactions.OccupierID and
		bmwregistration.is_closed = 'NO' and
		VoucherDate <= '$to_date'
		group by cust_code" );

		$data =$query->result();

		foreach ($data as $row) {

			$this->add_credit_record($row->cust_code,$row->opening_sum+$row->opening,$row->occu_division,$row->occu_category);
		}

		$query= $this->db->query("select occu_division,occu_category,bmwregistration.cust_code as customer_code,occu_name, SUM(CASE WHEN VoucherType = 'S' THEN Amount ELSE 0 END) AS salesSum,SUM(CASE
		WHEN VoucherType = 'I' THEN Amount ELSE 0 END) AS interest_sum,SUM(CASE WHEN VoucherType = 'P' THEN Amount ELSE 0 END) AS chequereturn_sum,SUM(CASE WHEN
		VoucherType = 'R' THEN Amount ELSE 0 END) AS receipt_sum,SUM(CASE WHEN VoucherType = 'D' THEN Amount ELSE 0
		END) AS debit_sum,SUM(CASE WHEN VoucherType = 'N' THEN Amount ELSE 0 END) AS credit_sum, debit_amount,credit_amount
		from bmwregistration, ledger_transactions,temp_opening_balance,temp_closing_balance
		where bmwregistration.ledger_id = ledger_transactions.OccupierID and
		bmwregistration.cust_code = temp_opening_balance.cust_code and
		bmwregistration.cust_code = temp_closing_balance.cust_code and
		bmwregistration.is_closed = 'NO' and
		VoucherDate >= '$from_date' and
		VoucherDate <= '$to_date'
		group by bmwregistration.cust_code" );

		return $query->result();

	}

	function get_account_details()
	{
		$this->delete_credit_records();
		$this->delete_debit_records();
		$data=array();
		//
		date_default_timezone_set('Asia/Kolkata');

		$division_id=$this->input->post('division_id');
		$category_id =$this->input->post('category_id');
		$occupier_id=$this->input->post('occupier_id');

		if($occupier_id != '')
		{
			$data =$this->account_details_rows_with_occupier_id();
			return $data;
		}

		if($division_id != '' && $category_id == '')
		{
			$data =$this->account_details_rows_data_division_wise();
		}
		else if($category_id != '' && $division_id == '')
		{
			$data =$this->account_details_rows_data_category_wise();
		}
		else if($category_id != '' && $division_id != '')
		{
			$data =$this->account_details_rows_data_division_category_wise();
		}
		else {
			$data =$this->account_details_rows_data();
		}

		return $data;
	}

	function account_details_rows_with_occupier_id()
	{
		$occupier_id=$this->input->post('occupier_id');

		$this->delete_credit_records();
		$this->delete_debit_records();

		date_default_timezone_set('Asia/Kolkata');
		$from = $this->input->post('from');

		$from_date=date("Y-m-d",strtotime($from));
		$query= $this->db->query("select occu_category,occu_division,cust_code,SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS opening_sum , Case when
		opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END as opening
		from bmwregistration, ledger_transactions
		where bmwregistration.ledger_id = ledger_transactions.OccupierID
		and bmwregistration.occupier_id='$occupier_id' and
		VoucherDate <= '$from_date'
		group by cust_code " );

		$data =$query->result();

		foreach ($data as $row) {

			$this->add_credit_record($row->cust_code,$row->opening_sum+$row->opening,$row->occu_category,$row->occu_division);
		}

		$to = $this->input->post('to');
		$to_date=date("Y-m-d",strtotime($to));

		$query= $this->db->query("select occu_category,occu_division,cust_code,SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS opening_sum , Case when
		opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END as opening
		from bmwregistration, ledger_transactions
		where bmwregistration.ledger_id = ledger_transactions.OccupierID and
		VoucherDate <= '$to_date'
		and bmwregistration.occupier_id='$occupier_id'
		group by cust_code" );

		$data =$query->result();

		foreach ($data as $row) {

			$this->add_debit_record($row->cust_code,$row->opening_sum+$row->opening,$row->occu_category,$row->occu_division);
		}

		$query= $this->db->query("select bmwregistration.occu_category,bmwregistration.occu_division,bmwregistration.cust_code as customer_code,ledger_transactions.VoucherDate as date(voucher_date),occu_name,ledger_transactions.VoucherDate,ledger_transactions.VoucherType as voucher_type,DrCrType,Amount,VoucherNarration, debit_amount,credit_amount,SupBillNo
		from bmwregistration, ledger_transactions,temp_opening_balance,temp_closing_balance,voucher_type_master_data_entity
		where
		bmwregistration.ledger_id =	ledger_transactions.OccupierID and
		voucher_type_master_data_entity.VoucherID = ledger_transactions.trans_id and
		bmwregistration.occupier_id = '$occupier_id' and
		bmwregistration.ledger_id = ledger_transactions.OccupierID and
		bmwregistration.cust_code = temp_opening_balance.cust_code and
		bmwregistration.cust_code = temp_closing_balance.cust_code and
		ledger_transactions.VoucherDate >= '$from_date' and
		ledger_transactions.VoucherDate <= '$to_date'
		order by bmwregistration.cust_code
		" );

		return $query->result();

	}
	////////////////////////////////// Accounts Details Start///////////////////////////////

	function account_details()
	{
		$division_id=$this->input->post('division_id');
		$category_id =$this->input->post('category_id');
		//$occupier_id =$this->input->post('occupier_id');

		$from = $this->input->post('from');
		$from_date=date("Y-m-d",strtotime($from));

		$to = $this->input->post('to');
		$to_date=date("Y-m-d",strtotime($to));

		$divicondition="";
		$categorycondition="";
		$occupiercondition="";

		if($division_id != "" )
		$divicondition="and r.occu_division = $division_id";

		if($category_id != "")
		$categorycondition="and r.occu_category=$category_id ";



		/*if(($occupier_id=='')||($category_id!='')||($division_id!=''))
		{
			if($division_id != "" )
			$divicondition="and r.occu_division = $division_id";

			if($category_id != "")
			$categorycondition="and r.occu_category=$category_id ";
		}
		else {
			$occupiercondition="and r.occupier_id=$occupier_id ";
		}*/

		/*Query for getting data for account details*/


		$query= $this->db->query("select one.cust_code, one.occu_name,(one.opening_sum) as opening_balance,
		two.voucher_type, date(two.voucher_date),two.drcr_type,two.amount, two.narration from (select cust_code, occu_name ,
		SUM(CASE WHEN drcr_type = 'Dr' THEN amount ELSE (-amount) end) AS opening_sum from bmwregistration r, voucher_transaction l,division_data_entity d
		where r.ledger_id = l.occupier_id and r.occu_division=d.div_id  $divicondition  $categorycondition
		and date(l.voucher_date) < '$to_date' group by cust_code) as one LEFT JOIN (select cust_code , date(l.voucher_date) as voucher_date,occu_name,
		l.voucher_type as voucher_type, drcr_type,amount as amount,narration from bmwregistration r,voucher_transaction l,
		division_data_entity d where r.occupier_id = l.occupier_id and r.occu_division=d.div_id $divicondition $categorycondition
		and r.occupier_id = l.occupier_id and date(l.voucher_date) between '$from_date' and '$to_date' ) as two on (one.cust_code=two.cust_code) order by
		one.cust_code,two.voucher_date asc;");



		//	$query= $this->db->query("select one.cust_code, one.occu_name,(one.opening_sum+one.opening) as opening_balance,
		//	two.voucher_type, two.voucher_date,two.drcr_type,two.amount, two.narration from (select cust_code, occu_name ,
		//	SUM(CASE WHEN drcr_type = 'Dr' THEN amount ELSE (-amount) end) AS opening_sum , Case when opening_balance_type ='Dr'
		//	THEN opening_balance ELSE -opening_balance END as opening from bmwregistration r, voucher_transaction l,division_data_entity d
		//	where r.ledger_id = l.occupier_id and r.occu_division=d.div_id  $divicondition  $categorycondition
		//	and date(l.voucher_date) < '$to_date' group by cust_code) as one LEFT JOIN (select cust_code ,l.voucher_date as voucher_date,occu_name,
		//	l.voucher_type as voucher_type, drcr_type,amount as amount,narration from bmwregistration r,voucher_transaction l,
		//	division_data_entity d where r.occupier_id = l.occupier_id and r.occu_division=d.div_id $divicondition $categorycondition
		//	and r.occupier_id = l.occupier_id and date(l.voucher_date) between '$from_date' and '$to_date' ) as two on (one.cust_code=two.cust_code) order by
		//	one.cust_code,two.voucher_date asc;");




		/*	$query= $this->db->query("select er one.cust_code, one.occu_name,(one.opening_sum+one.opening) as opening_balance,
		two.voucher_type, two.voucher_date,two.DrCrType,two.SupBillNo,two.amount,two.VoucherNarration
		from (select cust_code, occu_name ,SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS opening_sum ,
		Case when opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END as opening
		from bmwregistration r, ledger_transactions l,division_data_entity d
		where r.ledger_id = l.OccupierID
		and r.occu_division=d.div_id
		$occupiercondition $divicondition  $categorycondition

		and l.VoucherDate < '$from_date'
		group by cust_code) as one
		LEFT JOIN
		(select cust_code ,l.VoucherDate as voucher_date,occu_name,l.VoucherDate,l.VoucherType as voucher_type,
		DrCrType,Amount as amount,VoucherNarration,SupBillNo
		from bmwregistration r,ledger_transactions l,voucher_type_master_data_entity v,division_data_entity d
		where r.ledger_id = l.OccupierID
		and v.VoucherID = l.trans_id
		and r.occu_division=d.div_id
		$occupiercondition
		$divicondition
		$categorycondition
		and r.ledger_id = l.OccupierID
		and l.VoucherDate between '$from_date' and '$to_date'
		) as two
		on (one.cust_code=two.cust_code)
		order by one.cust_code,two.VoucherDate asc;");

		*/
		/*		$query= $this->db->query("select occu_category,occu_division,cust_code,SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS opening_sum , Case when
		opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END as opening
		from bmwregistration, ledger_transactions
		where bmwregistration.ledger_id = ledger_transactions.OccupierID and
		VoucherDate <= '$from_date' and bmwregistration.occu_division = '$division_id'
		group by cust_code " );

		$data =$query->result();

		foreach ($data as $row) {

		$this->add_credit_record($row->cust_code,$row->opening_sum+$row->opening,$row->occu_category,$row->occu_division);
	}

	$to = $this->input->post('to');
	$to_date=date("Y-m-d",strtotime($to));

	$query= $this->db->query("select occu_category,occu_division,cust_code,SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS opening_sum , Case when
	opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END as opening
	from bmwregistration, ledger_transactions
	where bmwregistration.ledger_id = ledger_transactions.OccupierID and
	VoucherDate <= '$to_date' bmwregistration.occu_division = '$division_id'
	group by cust_code" );

	$data =$query->result();

	foreach ($data as $row) {

	$this->add_debit_record($row->cust_code,$row->opening_sum+$row->opening,$row->occu_category,$row->occu_division);
}

$query= $this->db->query("select bmwregistration.cust_code as customer_code,ledger_transactions.VoucherDate as voucher_date,occu_name,ledger_transactions.VoucherDate,ledger_transactions.VoucherType as voucher_type,DrCrType,Amount,VoucherNarration, debit_amount,credit_amount,SupBillNo
from bmwregistration, ledger_transactions,temp_opening_balance,temp_closing_balance,voucher_type_master_data_entity
where
bmwregistration.ledger_id =	ledger_transactions.OccupierID and
voucher_type_master_data_entity.VoucherID = ledger_transactions.trans_id and
bmwregistration.occu_division = '$division_id' and
bmwregistration.ledger_id = ledger_transactions.OccupierID and
bmwregistration.cust_code = temp_opening_balance.cust_code and
bmwregistration.cust_code = temp_closing_balance.cust_code and
ledger_transactions.VoucherDate >= '$from_date' and
ledger_transactions.VoucherDate <= '$to_date'
order by bmwregistration.cust_code
" );
*/
return $query->result();

}

/////////////////////////////////////Accounts Details End //////////////////////////////////////

function get_records_by_id($id)
{

	$this->db->where('supp_id', $id);
	$query = $this->db->get('supplier_data_entity');

	return $query->result();
}
function add_credit_record($cust_code,$credit_amount,$occu_category,$occu_division)
{
	$data = array(

		'cust_code' => $cust_code,
		'credit_amount' => $credit_amount,
		'occu_category' => $occu_category,
		'occu_division' => $occu_division,
	);
	$this->db->insert('temp_opening_balance', $data);
	return;
}

function add_debit_record($cust_code,$debit_amount,$occu_category,$occu_division)
{
	$data = array(

		'cust_code' => $cust_code,
		'debit_amount' => $debit_amount,
		'occu_category' => $occu_category,
		'occu_division' => $occu_division,

	);
	$this->db->insert('temp_closing_balance', $data);
	return;
}

}
