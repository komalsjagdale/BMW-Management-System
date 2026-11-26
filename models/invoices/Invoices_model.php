<?php
date_default_timezone_set('Asia/Kolkata');
class invoices_model extends CI_Model
{

	function get_finacial_year()
	{
		$query = $this->db->query("select from_date,to_date,descr from financial_details where active=1;");
		return $query->result();
	}

	///////////////////////////////* Registration Invoice Start *//////////////////////////////////////

	function get_registration_occupier_invoice() //In use Registartion invoice
	{
		$inv_date = date('Y-m-d', strtotime($this->input->post('from')));
		$divi = $this->input->post('division_id');
		//$occu_schema_id=$this->input->post('occu_schema_id');
		$category = $this->input->post('category_id');
		$category_group = $this->input->post('category_group');
		$billing_type = $this->input->post('billing_type');
		$undertaking = $this->input->post('undertaking');
		$city_id = $this->input->post('city_id');
		$occu_location_id = $this->input->post('occu_location_id');

		$divicondition = "";
		$categorycondition = "";
		$loccondition = "";
		$citycondition = "";
		$cat_group_condition = "";
		$undertakingcondition = '';
		$InvoiceFrequency = '';

		if ($occu_location_id != "")
			$loccondition = "and r.occu_location_id='$occu_location_id'";
		else
			$loccondition = "";

		if ($city_id != "")
			$citycondition = "and r.occu_area = $city_id and d.tax_invoice='Y'";

		if ($category_group != "")
			$cat_group_condition = "and c.master_cat_id=$category_group";

		if ($undertaking != "")
			$undertakingcondition = "and e.undertaking='$undertaking'";

		if ($billing_type != "")
			$InvoiceFrequency = "and e.InvoiceFrequency='$billing_type'";


		if ($divi != "")
			$divicondition = "and r.occu_division  = $divi";

		if ($category != "")
			$categorycondition = "and r.occu_schema_id = $category";
		$query = $this->db->query("select two.reg_fees,two.tax_applicable,two.discount_applicable,coalesce(five.gen_count,0) as gen_count, one.ledger_id,one.occupier_id,one.occu_area,one.cust_code,one.InvoiceFrequency,one.TaxCategory, one.undertaking, one.occu_name, one.occu_registration, reg_till_date,
          one.occu_schema_id,IFNULL(four.beds,one.beds_count) as beds_count,two.bed_rate,two.monthly_charges as assured_rate,two.per_day,two.assure_wt,two.assured_rate_type,
          one.occu_category, two.billing_bedwise from
          (select ledger_id,cust_code,r.occupier_id,occu_name, occu_registration,reg_till_date,beds_count,occu_category,occu_schema_id,occu_area,InvoiceFrequency,undertaking,TaxCategory from bmwregistration r,category_data_entity c, division_data_entity d, occupier_extra_details e
          where  r.occu_category = c.cat_id  and r.occu_division = d.div_id and r.occupier_id=e.occupier_id and occu_registration >='2025-04-01' $loccondition $divicondition  $categorycondition $citycondition $undertakingcondition $InvoiceFrequency $cat_group_condition and (is_closed=0) order by cust_code) as one
          LEFT JOIN (select b1.updated_date,b1.billing_schema_id,schema_name,monthly_charges,transport,bed_rate,excess_rate,billing_bedwise,assure_wt,per_day,assured_rate_type,tax_applicable,discount_applicable,reg_fees from (select updated_date,billing_schema_id,schema_name,monthly_charges,transport,bed_rate,excess_rate,billing_bedwise,assure_wt,per_day,assured_rate_type,tax_applicable,discount_applicable,reg_fees from billing_schema where updated_date<='$inv_date' and reg_fees>0) as b1 JOIN (select max(updated_date) as last_date, billing_schema_id from billing_schema where reg_fees>0 and updated_date<='$inv_date' group by billing_schema_id ) as b2 on ( b1.updated_date=b2.last_date and b1.billing_schema_id=b2.billing_schema_id)) as two on (one.occu_schema_id=two.billing_schema_id)
          LEFT JOIN (select b1.occu_id,beds from (select occu_id,beds,date from occupier_bed_data_entity where date<='$inv_date') as b1 JOIN (select max(date) as last_date, occu_id from  occupier_bed_data_entity group by occu_id ) as b2 on ( b1.date=b2.last_date and b1.occu_id=b2.occu_id)) as four on (one.occupier_id=four.occu_id) left join
          (select occupier_id, count(*) as gen_count from invoice_master where invoicecode like '%REG%' group by occupier_id) as five on (one.occupier_id=five.occupier_id)
          where two.reg_fees>0 order by one.cust_code");
		return $query->result();
	}

	function get_pi_registration_occupier_invoice() //In use PI Registartion invoice
	{
		$inv_date = date('Y-m-d', strtotime($this->input->post('from')));
		$divi = $this->input->post('division_id');
		//$occu_schema_id=$this->input->post('occu_schema_id');
		$category = $this->input->post('category_id');
		$category_group = $this->input->post('category_group');
		$billing_type = $this->input->post('billing_type');
		$undertaking = $this->input->post('undertaking');
		$city_id = $this->input->post('city_id');
		$occu_location_id = $this->input->post('occu_location_id');


		$divicondition = "";
		$categorycondition = "";
		$loccondition = "";
		$citycondition = "";
		$cat_group_condition = "";
		$undertakingcondition = '';
		$InvoiceFrequency = '';

		if ($occu_location_id != "")
			$loccondition = "and r.occu_location_id='$occu_location_id'";
		else
			$loccondition = "";

		if ($city_id != "")
			$citycondition = "and r.occu_area = $city_id and d.tax_invoice='Y'";

		if ($category_group != "")
			$cat_group_condition = "and c.master_cat_id=$category_group";

		if ($undertaking != "")
			$undertakingcondition = "and e.undertaking='$undertaking'";

		if ($billing_type != "")
			$InvoiceFrequency = "and e.InvoiceFrequency='$billing_type'";


		if ($divi != "")
			$divicondition = "and r.occu_division  = $divi";

		if ($category != "")
			$categorycondition = "and r.occu_schema_id = $category";

		$query = $this->db->query("select two.reg_fees,two.tax_applicable,two.discount_applicable,coalesce(five.gen_count,0) as gen_count, coalesce(six.PI_count,0) as PI_count,one.ledger_id,one.occupier_id,one.occu_area,one.cust_code,one.InvoiceFrequency,one.TaxCategory, one.undertaking, one.occu_name, one.occu_registration, reg_till_date, one.occu_schema_id,IFNULL(four.beds,one.beds_count) as beds_count,two.bed_rate,two.monthly_charges as assured_rate,two.per_day,two.assure_wt,two.assured_rate_type, one.occu_category, two.billing_bedwise from (select ledger_id,cust_code,r.occupier_id,occu_name, occu_registration,reg_till_date,beds_count,occu_category,occu_schema_id,occu_area,InvoiceFrequency,undertaking,TaxCategory from bmwregistration r,category_data_entity c, division_data_entity d, occupier_extra_details e where r.occu_category = c.cat_id and r.occu_division = d.div_id and r.occupier_id=e.occupier_id and occu_registration >='2025-04-01' $loccondition $divicondition  $categorycondition $citycondition $undertakingcondition $InvoiceFrequency $cat_group_condition
		and (is_closed=0) order by cust_code) as one LEFT JOIN (select b1.updated_date,b1.billing_schema_id,schema_name,monthly_charges,transport,bed_rate,excess_rate,billing_bedwise,assure_wt,per_day,assured_rate_type,tax_applicable,discount_applicable,reg_fees from (select updated_date,billing_schema_id,schema_name,monthly_charges,transport,bed_rate,excess_rate,billing_bedwise,assure_wt,per_day,assured_rate_type,tax_applicable,discount_applicable,reg_fees from billing_schema where updated_date<='$inv_date' and reg_fees>0) as b1 JOIN (select max(updated_date) as last_date, billing_schema_id from billing_schema where reg_fees>0 and updated_date<='$inv_date' group by billing_schema_id ) as b2 on ( b1.updated_date=b2.last_date and b1.billing_schema_id=b2.billing_schema_id)) as two on (one.occu_schema_id=two.billing_schema_id) LEFT JOIN (select b1.occu_id,beds from (select occu_id,beds,date from occupier_bed_data_entity where date<='$inv_date')
		as b1 JOIN (select max(date) as last_date, occu_id from occupier_bed_data_entity group by occu_id ) as b2 on ( b1.date=b2.last_date and b1.occu_id=b2.occu_id)) as four on (one.occupier_id=four.occu_id) left join (select occupier_id, count(*) as gen_count from invoice_master where invoicecode like '%REG%' group by occupier_id) as five on (one.occupier_id=five.occupier_id) left join (select occupier_id, count(*) as PI_count from Reg_PI_invoice_master group by occupier_id)as six on(one.occupier_id=six.occupier_id) where two.reg_fees>0 order by one.cust_code ;
		");
		return $query->result();
	}

	function generate_PI_registration_records($value)
	{
		$vals = explode("|", $value, 21);
		$custcode = $vals[0];
		$amount = $vals[1];
		$days = $vals[2];
		$bed_rate = $vals[3];
		$beds_count = $vals[4];
		$st_per = $vals[5];
		$st_value = $vals[6];
		$ass_wt = $vals[7];
		$per_day = $vals[8];
		$occupier_id = $vals[9];
		$sub_total = $vals[10];
		$pending_bal = $vals[11];
		$from_date = $vals[12];
		$charges = $vals[13];
		$sgst_percentage = $vals[14];
		$cgst_percentage = $vals[15];
		$sgst_amount = $vals[16];
		$cgst_amount = $vals[17];
		$discount_per = $vals[18];
		$discount = $vals[19];
		$toDate = $vals[20];

		$invoice_type = 'R';
		$to_date = $this->input->post('todate');

		$invdate = $this->input->post('invoice_date');
		$vtime = $this->input->post('vtime');

		$page = $this->input->post('page');
		$this->load->helper('log_page');
		$page_name = get_page_name($page);

		$this->load->helpers('user');
		$fdate_finyr = get_fin_year_from_date();
		$todate_finyr = get_fin_year_to_date();

		$this->load->helpers('menu');
		$company_code = get_company_code();
		$code_prifix = $company_code . "/P/" . date('y', strtotime($fdate_finyr)) . "-" . date('y', strtotime($todate_finyr)) . "/" . "REG/";
		$this->load->model('accounts/Debit_note');
		$num = ($this->Debit_note->get_account_code_count_in_Reg_PI_invoice_master($code_prifix, 'P', $fdate_finyr)) + 1;
		$digit = sprintf("%1$05d", $num);
		$InvoiceCode = $code_prifix . $digit;

		$registration_amount = $sub_total;
		$sgst_amount = $registration_amount * ($sgst_percentage) / 100;
		$cgst_amount = $registration_amount * ($cgst_percentage) / 100;
		$st_value = $sgst_amount + $cgst_amount;
		$GrandTotal = round($registration_amount + $st_value);

		$data = array(
			'InvoiceCode' => $InvoiceCode,
			'occupier_id' => $occupier_id,
			'InvoiceDate' => date('Y-m-d', strtotime($invdate)),
			'FromDate' => $from_date,
			'ToDate' => $toDate,
			'SubTotal' => $registration_amount,
			'cgst_percentage' => $cgst_percentage,
			'cgst_amount' => $cgst_amount,
			'sgst_percentage' => $sgst_percentage,
			'sgst_amount' => $sgst_amount,
			'GrandTotal' => $GrandTotal,
			'Status' => 'G',
			'invoice_type' => 'R', // regiration	invoice
			'created_by' => $this->session->userdata('user_id'),
			'created_date' => date('Y-m-d'),
		);
		$this->db->insert('Reg_PI_invoice_master', $data);
		$invoice_id = $this->db->insert_id();


		return $value;
	}

	function generate_registration_records($value)
	{
		$vals = explode("|", $value, 21);
		$custcode = $vals[0];
		$amount = $vals[1];
		$days = $vals[2];
		$bed_rate = $vals[3];
		$beds_count = $vals[4];
		$st_per = $vals[5];
		$st_value = $vals[6];
		$ass_wt = $vals[7];
		$per_day = $vals[8];
		$occupier_id = $vals[9];
		$sub_total = $vals[10];
		$pending_bal = $vals[11];
		$from_date = $vals[12];
		$charges = $vals[13];
		$sgst_percentage = $vals[14];
		$cgst_percentage = $vals[15];
		$sgst_amount = $vals[16];
		$cgst_amount = $vals[17];
		$discount_per = $vals[18];
		$discount = $vals[19];
		$toDate = $vals[20];

		$invoice_type = 'R';
		$to_date = $this->input->post('todate');

		$invdate = $this->input->post('invoice_date');
		$vtime = $this->input->post('vtime');

		$page = $this->input->post('page');
		$this->load->helper('log_page');
		$page_name = get_page_name($page);

		$this->load->helpers('user');
		$fdate_finyr = get_fin_year_from_date();
		$todate_finyr = get_fin_year_to_date();

		$this->load->helpers('menu');
		$company_code = get_company_code();
		$code_prifix = $company_code . "/S/" . date('y', strtotime($fdate_finyr)) . "-" . date('y', strtotime($todate_finyr)) . "/" . "REG/";
		$this->load->model('accounts/Debit_note');
		$num = ($this->Debit_note->get_account_code_count_in_invoice_master($code_prifix, 'S', $fdate_finyr)) + 1;
		$digit = sprintf("%1$05d", $num);
		$InvoiceCode = $code_prifix . $digit;

		$registration_amount = $sub_total;
		$sgst_amount = $registration_amount * ($sgst_percentage) / 100;
		$cgst_amount = $registration_amount * ($cgst_percentage) / 100;
		$st_value = $sgst_amount + $cgst_amount;
		$GrandTotal = round($registration_amount + $st_value);

		$data = array(
			'InvoiceCode' => $InvoiceCode,
			'occupier_id' => $occupier_id,
			'InvoiceDate' => date('Y-m-d', strtotime($invdate)),
			'FromDate' => $from_date,
			'ToDate' => $toDate,
			'SubTotal' => $registration_amount,
			'cgst_percentage' => $cgst_percentage,
			'cgst_amount' => $cgst_amount,
			'sgst_percentage' => $sgst_percentage,
			'sgst_amount' => $sgst_amount,
			'GrandTotal' => $GrandTotal,
			'Status' => 'G',
			'invoice_type' => 'R', // regiration	invoice
			'created_by' => $this->session->userdata('user_id'),
			'created_date' => date('Y-m-d'),
		);
		$this->db->insert('invoice_master', $data);
		$invoice_id = $this->db->insert_id();

		$this->load->model('accounts/Debit_note');
		$registration_account_id = $this->Debit_note->get_account_id_using_name('Registration Charges');
		$occ_ledger_id = $this->Debit_note->get_customer_account_id_for_invoice($occupier_id);
		//////////////  Registration Dr customer Cr Registration ledger//////////////////
		// credit entry
		$data = array(
			'voucher_code' => $InvoiceCode,
			'voucher_date' => date('Y-m-d h:i:s', strtotime("$invdate $vtime")),
			'voucher_type' => '',
			'occupier_id' => $occupier_id,
			'account_id' => $registration_account_id,
			'amount' => $registration_amount,
			'drcr_type' => 'cr',
			'narration' => 'Registartion Charges',
			'collected_by' => $this->session->userdata('user_id'),
			'trans_id' => $invoice_id,
			'trans_type' => 'REG',
			'recordCreatedBy' => $this->session->userdata('user_id')
		);
		$this->db->insert('voucher_transaction', $data);

		// debit entry
		$data = array(
			'voucher_code' => $InvoiceCode,
			'voucher_date' => date('Y-m-d h:i:s', strtotime("$invdate $vtime")),
			'voucher_type' => 'REG',  /// REG stands for registartion charegs generated
			'occupier_id' => $occupier_id,
			'account_id' => $occ_ledger_id,
			'amount' => $registration_amount,
			'drcr_type' => 'dr',
			'narration' => 'Registartion Charges',
			'collected_by' => $this->session->userdata('user_id'),
			'trans_id' => $invoice_id,
			'trans_type' => 'REG',
			'recordCreatedBy' => $this->session->userdata('user_id')
		);
		$this->db->insert('voucher_transaction', $data);

		if ($cgst_amount > 0) {
			$data = array(
				'voucher_code' => $InvoiceCode,
				'voucher_date' => date('Y-m-d h:i:s', strtotime("$invdate $vtime")),
				'voucher_type' => 'Sales CGST',  /// GST stands for GST
				'occupier_id' => $occupier_id,
				'account_id' => $CGST_account_id,
				'amount' => $cgst_amount,
				'drcr_type' => 'cr',
				'narration' => 'Sales CGST',
				'collected_by' => $this->session->userdata('user_id'),
				'trans_id' => $invoice_id,
				'trans_type' => 'Sales GST',
				'recordCreatedBy' => $this->session->userdata('user_id')
			);
			$this->db->insert('voucher_transaction', $data);


			// debit entry
			$data = array(
				'voucher_code' => $InvoiceCode,
				'voucher_date' => date('Y-m-d h:i:s', strtotime("$invdate $vtime")),
				'voucher_type' => 'Sales CGST',
				'occupier_id' => $occupier_id,
				'account_id' => $occ_ledger_id,
				'amount' => $cgst_amount,
				'drcr_type' => 'dr',
				'narration' => 'Sales CGST',
				'collected_by' => $this->session->userdata('user_id'),
				'trans_id' => $invoice_id,
				'trans_type' => 'Sales GST',
				'recordCreatedBy' => $this->session->userdata('user_id')
			);
			$this->db->insert('voucher_transaction', $data);
		}
		if ($sgst_amount > 0) {
			//////////////  SGST Dr customer Cr SGST ledger//////////////////
			$this->load->model('accounts/Debit_note');
			$SGST_account_id = $this->Debit_note->get_account_id_using_name('Sales SGST');
			// credit entry
			$data = array(
				'voucher_code' => $InvoiceCode,
				'voucher_date' => date('Y-m-d h:i:s', strtotime("$invdate $vtime")),
				'voucher_type' => 'Sales SGST',  /// GST stands for GST
				'occupier_id' => $occupier_id,
				'account_id' => $SGST_account_id,
				'amount' => $sgst_amount,
				'drcr_type' => 'cr',
				'narration' => 'Sales SGST',
				'collected_by' => $this->session->userdata('user_id'),
				'trans_id' => $invoice_id,
				'trans_type' => 'Sales GST',
				'recordCreatedBy' => $this->session->userdata('user_id')
			);
			$this->db->insert('voucher_transaction', $data);

			// debit entry
			$data = array(
				'voucher_code' => $InvoiceCode,
				'voucher_date' => date('Y-m-d h:i:s', strtotime("$invdate $vtime")),
				'voucher_type' => 'Sales SGST',
				'occupier_id' => $occupier_id,
				'account_id' => $occ_ledger_id,
				'amount' => $sgst_amount,
				'drcr_type' => 'dr',
				'narration' => 'Sales SGST',
				'collected_by' => $this->session->userdata('user_id'),
				'trans_id' => $invoice_id,
				'trans_type' => 'Sales GST',
				'recordCreatedBy' => $this->session->userdata('user_id')
			);
			$this->db->insert('voucher_transaction', $data);
		}

		// $this->load->model('invoices/invoices_model');
		//$this->invoices_model->add_record_invoice_master($occupier_id,$from_date,$to_date,$invdate,$InvoiceCode,$beds_count,$bed_rate,$st_per,$st_value,$per_day,$ass_wt,$sub_total,$amount,'',$pending_bal,$page_name,$charges,$sgst_percentage,$cgst_percentage,$sgst_amount,$cgst_amount,$discount_per,$discount,$invoice_type);

		return $value;
	}
	////////////////////////////////Registration Invoice End//////////////////////////////////////


	////////////////////////////////* Monthly Invoice Start */////////////////////////////////////

	function get_monthly_occupier_invoice($from_date, $to_date) //In use Monthly invoice
	{
		$inv_date = date('Y-m-d', strtotime($this->input->post('from')));
		$divi = $this->input->post('division_id');
		$occu_schema_id = $this->input->post('occu_schema_id');
		$category = $this->input->post('category_id');
		$divicondition = "";
		$categorycondition = "";

		if ($divi != "")
			$divicondition = "and r.occu_division  = $divi";
		else
			$divicondition = "";
		$categorycondition = "";
		if ($category != "")
			$categorycondition = "and r.occu_schema_id = $category";
		else
			$categorycondition = "";

		$query = $this->db->query("select one.IsCancelled,two.reg_fees,two.tax_applicable,two.discount_applicable,coalesce(five.gen_count,0) as gen_count, one.ledger_id,one.occupier_id,one.cust_code,one.occu_name,one.occu_registration,
         one.occu_schema_id,IFNULL(four.beds,one.beds_count) as beds_count,two.bed_rate,two.monthly_charges as assured_rate,two.per_day,two.assure_wt,two.assured_rate_type,
          one.occu_category, two.billing_bedwise from
          (select ledger_id,cust_code,occupier_id,occu_name, occu_registration, IsCancelled
          beds_count,occu_category,occu_schema_id
          from bmwregistration r,category_data_entity c,
          division_data_entity d where
          r.occu_category = c.cat_id
          and r.occu_division = d.div_id
          $divicondition
          $categorycondition
          and (is_closed=0) and occu_registration <= '$inv_date' order by cust_code) as one left join
          (select * from (select reg_fees,updated_date,billing_schema_id,billing_bedwise,schema_name, monthly_charges, per_day, bed_rate,assure_wt,assured_rate_type,tax_applicable,discount_applicable
          from billing_schema where updated_date <= '$inv_date' and billing_freq = 'M'
          order by updated_date desc) temp group by billing_schema_id) as two on
          (one.occu_schema_id=two.billing_schema_id )
          LEFT JOIN (select occu_id, beds from
          (select * from occupier_bed_data_entity where date <= '$to_date' order by date desc)
          temp group by occu_id) as four on (one.occupier_id=four.occu_id) LEFT JOIN
          (select occupier_id, count(*) as gen_count from invoice_master) as five on (one.occupier_id=five.occupier_id)
           order by one.cust_code");
		return $query->result();
	}

	function generate_monthly_records($value)
	{
		$vals = explode("|", $value, 21);
		$custcode = $vals[0];
		$amount = $vals[1];
		$days = $vals[2];
		$bed_rate = $vals[3];
		$beds_count = $vals[4];
		$st_per = $vals[5];
		$st_value = $vals[6];
		$ass_wt = $vals[7];
		$per_day = $vals[8];
		$occupier_id = $vals[9];
		$sub_total = $vals[10];
		$pending_bal = $vals[11];
		$from_date = $vals[12];
		$charges = $vals[13];

		$sgst_percentage = $vals[14];
		$cgst_percentage = $vals[15];
		$sgst_amount = $vals[16];
		$cgst_amount = $vals[17];
		$discount_per = $vals[18];
		$discount = $vals[19];
		$invoice_type = 'M';

		$to_date = $this->input->post('todate');
		$invdate = $this->input->post('invoice_date');
		$page = $this->input->post('page');
		$this->load->helper('log_page');
		$page_name = get_page_name($page);

		/*$this->load->helpers('menu');
		$company_code=get_company_code();

		$code_prifix=$company_code."/INV".date('y',strtotime($from_date))."-". date('y',strtotime($to_date))."/";
		$num = ($this->get_INV_code_count($pr_code))+1;
		$digit=sprintf("%1$05d",$num);
		$InvoiceCode =$code_prifix.$digit;
		*/
		$this->load->helpers('user');
		$from_date = get_fin_year_from_date();
		$to_date = get_fin_year_to_date();
		$this->load->helpers('menu');
		$company_code = get_company_code();
		$code_prifix = $company_code . "/S/" . date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/" . "MON/";
		$this->load->model('accounts/Debit_note');
		$num = ($this->Debit_note->get_account_code_count($code_prifix, 'S')) + 1;
		$digit = sprintf("%1$05d", $num);
		$InvoiceCode = $code_prifix . $digit;

		$query = $this->db->query("select occupier_id,occu_name,'$from_date' as from_date,'$to_date' as to_date,
		'$invdate' as invdate,'$InvoiceCode' as InvoiceCode,'$beds_count' as beds_count,'$days' as no_of_days,'$bed_rate' as bed_rate,'$st_value' as st_value,
		'$sub_total' as sub_total ,'$amount' as amount,'$pending_bal' as pending_bal,'$st_per' as st_per,'$ass_wt' as ass_wt,'$per_day' as per_day
		from bmwregistration r,category_data_entity c,division_data_entity d,billing_schema_view bs where r.occu_category = c.cat_id
		and r.occu_schema_id = bs.billing_schema_id and r.occu_division = d.div_id 	and r.occupier_id='$occupier_id'");

		$temp['records'] = $query->result();
		if (!empty($temp['records'])) {
			foreach ($temp['records'] as $row) {
				$occupier_id = $row->occupier_id;
				$from_date = $row->from_date;
				$to_date = $row->to_date;
				$invdate = $row->invdate;
				$InvoiceCode = $row->InvoiceCode;
				$beds_count = $row->beds_count;
				$st_value = $row->st_value;
				$sub_total = $row->sub_total;
				$amount = $row->amount;
				$pending_bal = $row->pending_bal;
				$st_per = $row->st_per;
				$ass_wt = $row->ass_wt;
				$per_day = $row->per_day;
			}
		}

		$this->load->model('invoices/invoices_model');
		$this->invoices_model->add_record_invoice_master($occupier_id, $from_date, $to_date, $invdate, $InvoiceCode, $beds_count, $bed_rate, $st_per, $st_value, $per_day, $ass_wt, $sub_total, $amount, '', $pending_bal, $page_name, $charges, $sgst_percentage, $cgst_percentage, $sgst_amount, $cgst_amount, $discount_per, $discount, $invoice_type);

		return $value;
	}

	///////////////////////////////////Monthly Invoice End/////////////////////////////////////////



	/* yearly Invoice Start */
	function get_proforma_occupier_invoice($from_date, $to_date) //used yearly invoice
	{
		$inv_date = date('Y-m-d', strtotime($this->input->post('from')));
		$divi = $this->input->post('division_id');
		$occu_schema_id = $this->input->post('occu_schema_id');
		$category = $this->input->post('category_id');
		$category_group = $this->input->post('category_group');
		$billing_type = $this->input->post('billing_type');
		$undertaking = $this->input->post('undertaking');
		$city_id = $this->input->post('city_id');
		$occu_location_id = $this->input->post('occu_location_id');

		$divicondition = "";
		$loccondition = "";
		$categorycondition = "";
		$citycondition = "";
		$divicondition = "";
		$cat_group_condition = "";
		$undertakingcondition = '';
		$InvoiceFrequency = '';
		if ($occu_location_id != "")
			$loccondition = "and r.occu_location_id='$occu_location_id'";
		else
			$loccondition = "";
		if ($divi != "")
			$divicondition = "and r.occu_division  = $divi";

		if ($category != "")
			$categorycondition = "and r.occu_schema_id = $category";

		if ($city_id != "")
			$citycondition = "and r.occu_area = $city_id and d.tax_invoice='Y'";

		if ($category_group != "")
			$cat_group_condition = "and c.master_cat_id=$category_group";

		if ($undertaking != "")
			$undertakingcondition = "and e.undertaking='$undertaking'";

		if ($billing_type != "")
			$InvoiceFrequency = "and e.InvoiceFrequency='$billing_type'";


		$query = $this->db->query("select if(seven.inv_from_date1, if(seven.inv_from_date1 > ent.inv_from_date2, seven.inv_from_date1,ent.inv_from_date2),ent.inv_from_date2)as inv_from_date ,InvoiceCode as icode,InvoiceDate, proforma_gen_count,TaxCategory,one.charge_beds, billing_freq, two.bed_rate_type,two.tax_applicable,two.discount_applicable,coalesce(five.gen_count,0) as gen_count, one.ledger_id,one.occupier_id,one.cust_code,one.occu_name,one.occu_mobile,one.occu_registration,leave_month,leave_days,pan_number,gst_number,
         one.occu_schema_id,IFNULL(four.beds,one.beds_count) as beds_count,two.bed_rate,two.monthly_charges as assured_rate,two.per_day,two.assure_wt,two.assured_rate_type,
          one.occu_category,one.occu_division,one.occu_location_id, two.billing_bedwise,six.InvoiceID, six.InvoiceCode,coalesce(e_history_id,0) as history_id, coalesce(m_id,0) as message_id from
          (select TaxCategory,charge_beds,ledger_id,cust_code, r.occupier_id,occu_name,occu_mobile, occu_registration,leave_month,leave_days,pan_number,gst_number,
          beds_count,occu_category,occu_division,occu_location_id,occu_schema_id,occu_area, d.name as divname
          from bmwregistration r, occupier_extra_details e, category_data_entity c,
          division_data_entity d where
          r.occu_category = c.cat_id
          and r.occu_division = d.div_id and r.occupier_id=e.occupier_id
          $divicondition $loccondition
          $categorycondition $citycondition $cat_group_condition $undertakingcondition $InvoiceFrequency
          and (is_closed=0) and occu_registration <= '$inv_date' order by cust_code) as one
          LEFT JOIN (select b1.updated_date,b1.billing_schema_id,billing_freq, schema_name,monthly_charges,transport,bed_rate,excess_rate, billing_bedwise,assure_wt,per_day,assured_rate_type, tax_applicable, discount_applicable, bed_rate_type from (select bed_rate_type,updated_date,billing_freq,billing_schema_id,schema_name,monthly_charges,transport,bed_rate,excess_rate,billing_bedwise,assure_wt,per_day,assured_rate_type,tax_applicable,discount_applicable from billing_schema where updated_date<='$inv_date') as b1 JOIN (select max(updated_date) as last_date, billing_schema_id from billing_schema where updated_date<='$inv_date' group by billing_schema_id ) as b2 on ( b1.updated_date=b2.last_date and b1.billing_schema_id=b2.billing_schema_id)) as two on (one.occu_schema_id=two.billing_schema_id)
          LEFT JOIN (select b1.occu_id,beds from (select occu_id,beds,date from occupier_bed_data_entity where date<='$to_date') as b1 JOIN (select max(date) as last_date, occu_id from  occupier_bed_data_entity where date<='$to_date' group by occu_id ) as b2 on ( b1.date=b2.last_date and b1.occu_id=b2.occu_id)) as four on (one.occupier_id=four.occu_id)
          LEFT JOIN (select occupier_id, count(*) as gen_count from invoice_master where IsCancelled=0 and (((date(ToDate) between '$from_date' and '$to_date')  OR (date(FromDate) between '$from_date' and '$to_date')) OR ((date(ToDate) >= '$from_date' and status='G') OR (date(FromDate) >= '$from_date' and status='G')) )
 and ((invoice_type like '%Y%') OR (invoice_type like '%M%')) group by invoicecode) as five on (one.occupier_id=five.occupier_id)
 LEFT JOIN (select InvoiceDate,InvoiceID,InvoiceCode,occupier_id, count(*) as proforma_gen_count from proforma_invoice_master where IsCancelled=0 and ((date(ToDate) between '$from_date' and '$to_date')  OR (date(FromDate) between '$from_date' and '$to_date')) group by invoicecode) as six on (one.occupier_id=six.occupier_id) left join(select max(todate)as inv_from_date1, occupier_id from proforma_invoice_master  where iscancelled=0 group by occupier_id) as seven on(one.occupier_id=seven.occupier_id) left join(select max(todate)as inv_from_date2, occupier_id from invoice_master  where iscancelled=0 and invoice_type='Y' group by occupier_id) as ent on(one.occupier_id=ent.occupier_id)
 left join(select e_history_id, occupier_id,invoice_no from email_history group by invoice_no) as eh on (six.InvoiceCode=eh.invoice_no)
 left join( select m_id,invoice_no,occupier_id from message_history group by invoice_no) as mh on (six.InvoiceCode=mh.invoice_no)       
 group by one.occupier_id order by one.occu_area asc, divname asc, one.occu_name asc");

		//and ((date(ToDate) >= '$from_date' and status='G') OR (date(FromDate) >= '$from_date' and status='G'))


		//Original
		//((date(ToDate) between '$from_date' and '$to_date')  OR (date(FromDate) between '$from_date' and '$to_date'))
		return $query->result();
	}


	/* yearly Invoice Start */
	function get_direct_occupier_invoice($from_date, $to_date) //used yearly invoice
	{
		$inv_date = date('Y-m-d', strtotime($this->input->post('from')));
		$divi = $this->input->post('division_id');
		$occu_schema_id = $this->input->post('occu_schema_id');
		$category = $this->input->post('category_id');
		$category_group = $this->input->post('category_group');
		$billing_type = $this->input->post('billing_type');
		$undertaking = $this->input->post('undertaking');
		$city_id = $this->input->post('city_id');
		$divicondition = "";
		$categorycondition = "";
		$citycondition = "";
		$divicondition = "";
		$cat_group_condition = "";
		$undertakingcondition = '';
		$InvoiceFrequency = '';
		if ($divi != "")
			$divicondition = "and r.occu_division  = $divi";

		if ($category != "")
			$categorycondition = "and r.occu_schema_id = $category";

		if ($city_id != "")
			$citycondition = "and r.occu_area = $city_id and d.tax_invoice='Y'";

		if ($category_group != "")
			$cat_group_condition = "and c.master_cat_id=$category_group";

		if ($undertaking != "")
			$undertakingcondition = "and e.undertaking='$undertaking'";

		if ($billing_type != "")
			$InvoiceFrequency = "and e.InvoiceFrequency='$billing_type'";

		$query = $this->db->query("select seven.inv_from_date, TaxCategory,one.charge_beds, billing_freq, two.bed_rate_type,two.tax_applicable,two.discount_applicable,coalesce(five.gen_count,0) as gen_count, one.ledger_id,one.occupier_id,one.cust_code,one.occu_name,one.occu_registration,leave_month,leave_days,pan_number,gst_number,
         one.occu_schema_id,IFNULL(four.beds,one.beds_count) as beds_count,two.bed_rate,two.monthly_charges as assured_rate,two.per_day,two.assure_wt,two.assured_rate_type,
          one.occu_category,one.occu_division, two.billing_bedwise from
          (select TaxCategory,charge_beds,ledger_id,cust_code, r.occupier_id,occu_name, occu_registration,leave_month,leave_days,pan_number,gst_number,
          beds_count,occu_category,occu_division,occu_schema_id,occu_area, d.name as divname
          from bmwregistration r, occupier_extra_details e, category_data_entity c,
          division_data_entity d where
          r.occu_category = c.cat_id
          and r.occu_division = d.div_id and r.occupier_id=e.occupier_id
          $divicondition
           $categorycondition $citycondition $cat_group_condition $undertakingcondition $InvoiceFrequency
          and (is_closed=0) and occu_registration <= '$inv_date' order by cust_code) as one
          LEFT JOIN (select b1.updated_date,b1.billing_schema_id,billing_freq, schema_name,monthly_charges,transport,bed_rate,excess_rate, billing_bedwise,assure_wt,per_day,assured_rate_type, tax_applicable, discount_applicable, bed_rate_type from (select bed_rate_type,updated_date,billing_freq,billing_schema_id,schema_name,monthly_charges,transport,bed_rate,excess_rate,billing_bedwise,assure_wt,per_day,assured_rate_type,tax_applicable,discount_applicable from billing_schema where updated_date<='$inv_date') as b1 JOIN (select max(updated_date) as last_date, billing_schema_id from billing_schema where updated_date<='$inv_date' group by billing_schema_id ) as b2 on ( b1.updated_date=b2.last_date and b1.billing_schema_id=b2.billing_schema_id)) as two on (one.occu_schema_id=two.billing_schema_id)
          LEFT JOIN (select b1.occu_id,beds from (select occu_id,beds,date from occupier_bed_data_entity where date<='$to_date') as b1 JOIN (select max(date) as last_date, occu_id from  occupier_bed_data_entity where date<='$to_date' group by occu_id ) as b2 on ( b1.date=b2.last_date and b1.occu_id=b2.occu_id)) as four on (one.occupier_id=four.occu_id)
          LEFT JOIN (select occupier_id, count(*) as gen_count from invoice_master where IsCancelled=0 and ((date(ToDate) >= '$to_date' and status='G') OR (date(FromDate) >= '$from_date' and status='G'))
 and ((invoice_type like '%Y%') OR (invoice_type like '%M%')) group by invoicecode) as five on (one.occupier_id=five.occupier_id)  left join(select max(todate)as inv_from_date, occupier_id from invoice_master  where iscancelled=0 and invoice_type='Y' group by occupier_id) as seven on(one.occupier_id=seven.occupier_id)
          group by one.occupier_id order by one.occu_area asc, divname asc, one.occu_name asc");

		//and ((date(ToDate) >= '$from_date' and status='G') OR (date(FromDate) >= '$from_date' and status='G'))


		//Original
		//((date(ToDate) between '$from_date' and '$to_date')  OR (date(FromDate) between '$from_date' and '$to_date'))
		return $query->result();
	}
	function get_billing_bedswise($billing_schema_id)
	{
		$query = $this->db->query("select if(billing_bedwise='Y' && bed_rate_type='D','Y','N') as bed_bill_status,billing_bedwise,bed_rate_type from billing_schema where billing_schema_id='$billing_schema_id'");
		return $query->row('bed_bill_status');
	}
	function get_yearly_schema()
	{
		$occu_division = $this->input->post("division_id");
		$occu_schema_id = $this->input->post("occu_schema_id");
		$div_id = $this->input->post('division_id');

		if ($div_id != "")
			$divicondition = "and bs.division_id='$div_id'";
		else
			$divicondition = "";
		$query = $this->db->query("select billing_schema_id,schema_name,billing_bedwise,category_name,billing_schema_code,billing_freq from billing_schema bs, category_data_entity c where c.cat_id=bs.category_id
                                  $divicondition group by billing_schema_id order by billing_schema_code");

		return $query->result();
	}

	function get_transport_schema()
	{
		$occu_division = $this->input->post("division_id");
		$occu_schema_id = $this->input->post("occu_schema_id");
		$div_id = $this->input->post('division_id');

		if ($div_id != "")
			$divicondition = "and bs.division_id='$div_id'";
		else
			$divicondition = "";

		/*	 $query=$this->db->query("select billing_schema_id,schema_name,billing_bedwise,category_name,billing_schema_code,billing_freq from billing_schema bs, category_data_entity c where c.cat_id=bs.category_id and transport > 0
		 						  $divicondition group by billing_schema_id order by schema_name"); 			*/

		$query = $this->db->query("select billing_schema_id,schema_name,billing_bedwise,category_name,billing_schema_code,billing_freq from billing_schema bs, category_data_entity c where c.cat_id=bs.category_id and transport > 0
                                  $divicondition group by billing_schema_id order by category_name");

		return $query->result();
	}

	function get_registration_schema()
	{
		$occu_division = $this->input->post("division_id");
		$occu_schema_id = $this->input->post("occu_schema_id");
		$div_id = $this->input->post('division_id');

		if ($div_id != "")
			$divicondition = "and bs.division_id='$div_id'";
		else
			$divicondition = "";

		$query = $this->db->query("select billing_schema_id,schema_name,billing_bedwise,category_name,billing_schema_code from billing_schema bs, category_data_entity c where c.cat_id=bs.category_id and reg_fees > 0
		 						  $divicondition group by billing_schema_id order by schema_name");

		return $query->result();
	}


	function get_monthly_schema()
	{
		$occu_division = $this->input->post("division_id");
		$occu_schema_id = $this->input->post("occu_schema_id");
		$div_id = $this->input->post('division_id');

		if ($div_id != "")
			$divicondition = "and bs.division_id='$div_id'";
		else
			$divicondition = "";

		/*$query=$this->db->query("select billing_schema_id,schema_name,billing_freq,category_name from billing_schema bs, category_data_entity c
                        where c.cat_id=bs.category_id and (bs.billing_freq like 'F%' or billing_freq like 'R%' )
                        $divicondition  group by billing_schema_id order by schema_name");*/
		$query = $this->db->query("select billing_schema_id,schema_name,billing_bedwise,category_name,billing_schema_code from billing_schema bs,
                                    category_data_entity c where c.cat_id=bs.category_id $divicondition and bs.billing_freq = 'M' group by billing_schema_id order by schema_name");
		//  $query=$this->db->query("select billing_schema_id,division_id,billing_schema_trans_id, billing_schema_code, billing_bedwise, if(billing_bedwise='Y',bed_rate,monthly_charges)as bed_rate,transport, if(billing_freq='F','fin.Yr', if(billing_freq='M', 'monthly', if(billing_freq='Q', 'quarterly',if(billing_freq='H', 'Half Yr',''))))as billing_freq from billing_schema where division_id = '$occu_division' $condition ");
		return $query->result();
	}


	function get_INV_code_count($code)
	{

		$query = $this->db->query("select count(*)as count from voucher_transaction where voucher_code like '$code%' ");
		return $query->row('count');
	}

	function generate_invoice_records($value)
	{
		$vals = explode("|", $value, 21);
		$custcode = $vals[0];
		$amount = $vals[1];
		$days = $vals[2];
		$bed_rate = $vals[3];
		$beds_count = $vals[4];
		$st_per = $vals[5];
		$st_value = $vals[6];
		$ass_wt = $vals[7];
		$per_day = $vals[8];
		$occupier_id = $vals[9];
		$sub_total = $vals[10];
		$pending_bal = $vals[11];
		$f_date = $vals[12];
		$from_date = date('Y-m-d', strtotime($f_date));
		$charges = $vals[13];

		$sgst_percentage = $vals[14];
		$cgst_percentage = $vals[15];
		$sgst_amount = $vals[16];
		$cgst_amount = $vals[17];
		$discount_per = $vals[18];
		$discount = $vals[19];

		$invoice_type = 'Y';
		$t_date = $this->input->post('todate');
		$to_date = date('Y-m-d', strtotime($t_date));
		$invoicedate = $this->input->post('invoice_date');
		$invdate = date('Y-m-d', strtotime($invoicedate));
		$page = $this->input->post('page');
		$this->load->helper('log_page');
		$page_name = get_page_name($page);

		/*$this->load->helpers('menu');
		$company_code=get_company_code();

		$code_prifix=$company_code."/INV".date('y',strtotime($from_date))."-". date('y',strtotime($to_date))."/";
		$num = ($this->get_INV_code_count($pr_code))+1;
		$digit=sprintf("%1$05d",$num);
		$InvoiceCode =$code_prifix.$digit;
		*/

		///////////////////to add month code in monthly invoice////////////////////////////
		$category_id = $this->input->post('category_id');
		$query = $this->db->query("select billing_freq from billing_schema bs, category_data_entity c where c.cat_id=bs.category_id and billing_schema_id='$category_id'");
		$billing_freq = $query->row('billing_freq');
		if ($billing_freq == 'M') {
			// echo $month_code='/'.date('M',strtotime($from_date));
			echo $month_code = "";
		} else {
			echo $month_code = "";
		}
		///////////////////////////////////////////////////////////////////////////////////

		$this->load->helpers('user');
		$from_date_finyr = get_fin_year_from_date();
		$to_date_finyr = get_fin_year_to_date();
		$this->load->helpers('menu');
		$company_code = get_company_code();
		$code_prifix = $company_code . "/S/" . date('y', strtotime($from_date_finyr)) . "-" . date('y', strtotime($to_date_finyr)) . "/";
		$this->load->model('accounts/Debit_note');
		$num = ($this->Debit_note->get_account_code_count_for_yearINV($code_prifix, 'S')) + 1;
		$digit = sprintf("%1$05d", $num);
		//$InvoiceCode =$code_prifix.$digit.$month_code;
		$InvoiceCode = $code_prifix . $digit . $month_code;

		$query = $this->db->query("select occupier_id,occu_name,'$from_date' as from_date,'$to_date' as to_date,
		'$invdate' as invdate,'$InvoiceCode' as InvoiceCode,'$beds_count' as beds_count,charge_beds,'$days' as no_of_days,'$bed_rate' as bed_rate,'$st_value' as st_value,
		'$sub_total' as sub_total ,'$amount' as amount,'$pending_bal' as pending_bal,'$st_per' as st_per,'$ass_wt' as ass_wt,'$per_day' as per_day
		from bmwregistration r,category_data_entity c,division_data_entity d,billing_schema_view bs where r.occu_category = c.cat_id
		and r.occu_schema_id = bs.billing_schema_id and r.occu_division = d.div_id 	and r.occupier_id='$occupier_id'");

		$temp['records'] = $query->result();
		if (!empty($temp['records'])) {
			foreach ($temp['records'] as $row) {
				$occupier_id = $row->occupier_id;
				$from_date = $row->from_date;
				$to_date = $row->to_date;
				$invdate = $row->invdate;
				$InvoiceCode = $row->InvoiceCode;
				//$beds_count=$row->beds_count;
				//$charge_beds=$row->charge_beds;
				//if($charge_beds>=0)
				//	$beds_count=$charge_beds;
				$st_value = $row->st_value;
				$sub_total = $row->sub_total;
				$amount = $row->amount;
				$pending_bal = $row->pending_bal;
				$st_per = $row->st_per;
				$ass_wt = $row->ass_wt;
				$per_day = $row->per_day;
			}
		}

		$this->load->model('invoices/invoices_model');
		$this->invoices_model->add_record_invoice_master($occupier_id, $from_date, $to_date, $invdate, $InvoiceCode, $beds_count, $bed_rate, $st_per, $st_value, $per_day, $ass_wt, $sub_total, $amount, '', $pending_bal, $page_name, $charges, $sgst_percentage, $cgst_percentage, $sgst_amount, $cgst_amount, $discount_per, $discount, $invoice_type);

		return $value;
	}
	function get_po_code_count($inv_code)
	{

		$query = $this->db->query(" select count(*)as rcount from invoice_master where InvoiceCode like '%$inv_code%' ");
		return $query->row('rcount');
	}
	function get_company_records()
	{
		$query = $this->db->query(" select * from company ");
		return $query->result();
	}
	function add_record_invoice_master_from_proforma($occupier_id, $from_date, $to_date, $invdate, $InvoiceCode, $beds_count, $bed_rate, $st_per, $st_value, $per_day, $asswt, $sub_total, $amount, $transport, $pending_bal, $page_name, $charges, $sgst_percentage, $cgst_percentage, $sgst_amount, $cgst_amount, $discount_per, $discount, $invoice_type, $AssuWtAmount, $ExcessAmt, $int_amount, $igst_percentage, $igst_amount)
	{
		$data['company_details'] = $this->get_company_records();
		foreach ($data['company_details'] as $row) {
			$unique_code = $row->state_code . $row->operator_code;
		}

		$amount = round($amount);
		$pending_bal = round($pending_bal);
		$sub_total = round($sub_total);

		$page = $this->input->post('page');
		$uid = $this->session->userdata('user_id');

		//$vtime=$this->input->post('vtime');
		$vtime = date('h:i:s');
		$inv_date = date('Y-m-d', strtotime($invdate));

		if ($inv_date != '1970-01-01' || $inv_date != 'NULL' || $inv_date != '0000-00-00' || $inv_date != '') {
			$data = array(
				//'InvoiceID' => $VoucherNo,
				//'FinancialInvID' => $fininvoiceid,
				'InvoiceCode' => $InvoiceCode,
				'occupier_id' => $occupier_id,
				'InvoiceDate' => $inv_date,
				'FromDate' => $from_date,
				'ToDate' => $to_date,
				'SubTotal' => $sub_total,
				'ServiceTaxPer' => $st_per,
				'ServiceTaxRs' => $st_value,
				'BedStrength' => $beds_count,
				'BedRate' => $bed_rate,
				'AssuWtBedDay' => $per_day,
				'TotalAssuredWeight' => $asswt,
				'TotalWtRecd' => '',
				'ExcessWeightRecd' => '',
				'AssuWtAmount' => $AssuWtAmount,
				'ExcessAmt' => $ExcessAmt,
				'int_amount' => $int_amount,
				'igst_percentage' => $igst_percentage,
				'igst_amount' => $igst_amount,
				'GrandTotal' => $amount,
				'PendingAmount' => $pending_bal,
				'charges' => $charges,
				'status' => 'G',
				'invoice_type' => $invoice_type,
				'cgst_percentage' => $cgst_percentage,
				'cgst_amount' => $cgst_amount,
				'sgst_percentage' => $sgst_percentage,
				'sgst_amount' => $sgst_amount,
				'DiscPer' => $discount_per,
				'DiscRs' => $discount,
				'created_by' => $uid,
				'created_date' => date('Y-m-d'),

			);
			$this->db->insert('invoice_master', $data);
			$insert_id = $this->db->insert_id();


			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 1, $page_name[1], 'invoice_master', 'InvoiceID', $insert_id);

			$this->load->model('accounts/debit_note');
			$occ_ledger_id = $this->debit_note->get_customer_account_id_for_invoice($occupier_id);

			$new_amt = ($sub_total + $AssuWtAmount + $ExcessAmt + $int_amount);
			//Invoice entry Dr to customer & Cr to Item Ledger
			// debit entry
			$data = array(
				'voucher_code' => $InvoiceCode,
				'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
				'voucher_type' => 'S',
				'occupier_id' => $occupier_id,
				'account_id' => $occ_ledger_id,
				'amount' => $new_amt,
				'drcr_type' => 'dr',
				'trans_id' => $insert_id,
				'narration' => 'invoice generated',
				'trans_type' => 'S',
				'recordCreatedBy' => $this->session->userdata('user_id')
			);
			$this->db->insert('voucher_transaction', $data);

			// credit entry
			$this->load->model('accounts/debit_note');
			$account_id1 = $this->debit_note->get_account_id_using_name('BMW Disposal Service');

			$data1 = array(
				'voucher_code' => $InvoiceCode,
				'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
				'voucher_type' => '',
				'occupier_id' => $occupier_id,
				'account_id' => $account_id1,
				'amount' => $new_amt,
				'drcr_type' => 'cr',
				'trans_id' => $insert_id,
				'narration' => 'invoice generated',
				'trans_type' => 'S',
				'recordCreatedBy' => $this->session->userdata('user_id')
			);
			$this->db->insert('voucher_transaction', $data1);

			if ($discount > 0) {
				//Discount entry Cr to customer & Dr to Discount Ledger
				// debit entry
				$this->load->model('accounts/debit_note');
				$discount_account_id = $this->debit_note->get_account_id_using_name('Discount');
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'DIS',
					'occupier_id' => $occupier_id,
					'account_id' => $discount_account_id,
					'amount' => $discount,
					'drcr_type' => 'dr',
					'trans_id' => $insert_id,
					'narration' => 'discount for invoice generated',
					'trans_type' => 'DIS',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);

				// credit entry
				$data1 = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'DIS',
					'occupier_id' => $occupier_id,
					'account_id' => $occ_ledger_id,
					'amount' => $discount,
					'drcr_type' => 'cr',
					'trans_id' => $insert_id,
					'narration' => 'discount for invoice generated',
					'trans_type' => 'DIS',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data1);
			}

			if ($cgst_amount > 0) {
				//////////////  CGST Dr customer Cr CGST ledger//////////////////
				$this->load->model('accounts/Debit_note');
				$CGST_account_id = $this->Debit_note->get_account_id_using_name('Sales CGST');
				// credit entry
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'Sales CGST',  /// GST stands for GST
					'occupier_id' => $occupier_id,
					'account_id' => $CGST_account_id,
					'amount' => $cgst_amount,
					'drcr_type' => 'cr',
					'narration' => 'Sales CGST invoice generated',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $insert_id,
					'trans_type' => 'Sales GST',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);


				// debit entry
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'Sales CGST',
					'occupier_id' => $occupier_id,
					'account_id' => $occ_ledger_id,
					'amount' => $cgst_amount,
					'drcr_type' => 'dr',
					'narration' => 'Sales CGST invoice generated',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $insert_id,
					'trans_type' => 'Sales GST',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);
			}

			if ($sgst_amount > 0) {
				//////////////  SGST Dr customer Cr SGST ledger//////////////////
				$this->load->model('accounts/Debit_note');
				$SGST_account_id = $this->Debit_note->get_account_id_using_name('Sales SGST');
				// credit entry
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'Sales SGST',  /// GST stands for GST
					'occupier_id' => $occupier_id,
					'account_id' => $SGST_account_id,
					'amount' => $sgst_amount,
					'drcr_type' => 'cr',
					'narration' => 'Sales SGST invoice generated',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $insert_id,
					'trans_type' => 'Sales GST',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);

				// debit entry
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'Sales SGST',
					'occupier_id' => $occupier_id,
					'account_id' => $occ_ledger_id,
					'amount' => $sgst_amount,
					'drcr_type' => 'dr',
					'narration' => 'Sales SGST invoice generated',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $insert_id,
					'trans_type' => 'Sales GST',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);
			}
		} //end main if

	}
	function add_record_invoice_master($occupier_id, $from_date, $to_date, $invdate, $InvoiceCode, $beds_count, $bed_rate, $st_per, $st_value, $per_day, $asswt, $sub_total, $amount, $transport, $pending_bal, $page_name, $charges, $sgst_percentage, $cgst_percentage, $sgst_amount, $cgst_amount, $discount_per, $discount, $invoice_type)
	{
		$data['company_details'] = $this->get_company_records();
		foreach ($data['company_details'] as $row) {
			$unique_code = $row->state_code . $row->operator_code;
		}
		if ($unique_code == 'MH04')   // for Aurangabad
		{
			$amount = round($amount);
			$pending_bal = round($pending_bal);
			$sub_total = round($sub_total);
		}

		$page = $this->input->post('page');
		$uid = $this->session->userdata('user_id');

		//$vtime=$this->input->post('vtime');
		$vtime = date('h:i:s');
		$inv_date = date('Y-m-d', strtotime($invdate));

		if ($inv_date != '1970-01-01' || $inv_date != 'NULL' || $inv_date != '0000-00-00' || $inv_date != '') {
			$data = array(
				//'InvoiceID' => $VoucherNo,
				//'FinancialInvID' => $fininvoiceid,
				'InvoiceCode' => $InvoiceCode,
				'occupier_id' => $occupier_id,
				'InvoiceDate' => $inv_date,
				'FromDate' => $from_date,
				'ToDate' => $to_date,
				'SubTotal' => $sub_total,
				'ServiceTaxPer' => $st_per,
				'ServiceTaxRs' => $st_value,
				'BedStrength' => $beds_count,
				'BedRate' => $bed_rate,
				'AssuWtBedDay' => $per_day,
				'TotalAssuredWeight' => $asswt,
				'TotalWtRecd' => '',
				'ExcessWeightRecd' => '',
				'ExcessAmt' => '',
				'GrandTotal' => $amount,
				'PendingAmount' => $pending_bal,
				'charges' => $charges,
				'status' => 'G',
				'invoice_type' => $invoice_type,
				'cgst_percentage' => $cgst_percentage,
				'cgst_amount' => $cgst_amount,
				'sgst_percentage' => $sgst_percentage,
				'sgst_amount' => $sgst_amount,
				'DiscPer' => $discount_per,
				'DiscRs' => $discount,
				'created_by' => $uid,
				'created_date' => date('Y-m-d'),

			);
			$this->db->insert('invoice_master', $data);
			$insert_id = $this->db->insert_id();


			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 1, $page_name[1], 'invoice_master', 'InvoiceID', $insert_id);

			$this->load->model('accounts/debit_note');
			$occ_ledger_id = $this->debit_note->get_customer_account_id_for_invoice($occupier_id);

			//Invoice entry Dr to customer & Cr to Item Ledger
			// debit entry
			$data = array(
				'voucher_code' => $InvoiceCode,
				'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
				'voucher_type' => 'S',
				'occupier_id' => $occupier_id,
				'account_id' => $occ_ledger_id,
				'amount' => $sub_total,
				'drcr_type' => 'dr',
				'trans_id' => $insert_id,
				'narration' => 'invoice generated',
				'trans_type' => 'S',
				'recordCreatedBy' => $this->session->userdata('user_id')
			);
			$this->db->insert('voucher_transaction', $data);

			// credit entry
			$this->load->model('accounts/debit_note');
			$account_id1 = $this->debit_note->get_account_id_using_name('BMW Disposal Service');

			$data1 = array(
				'voucher_code' => $InvoiceCode,
				'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
				'voucher_type' => '',
				'occupier_id' => $occupier_id,
				'account_id' => $account_id1,
				'amount' => $sub_total - $discount,
				'drcr_type' => 'cr',
				'trans_id' => $insert_id,
				'narration' => 'invoice generated',
				'trans_type' => 'S',
				'recordCreatedBy' => $this->session->userdata('user_id')
			);
			$this->db->insert('voucher_transaction', $data1);

			if ($discount > 0) {
				//Discount entry Cr to customer & Dr to Discount Ledger
				// debit entry
				$this->load->model('accounts/debit_note');
				$discount_account_id = $this->debit_note->get_account_id_using_name('Discount');
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'DIS',
					'occupier_id' => $occupier_id,
					'account_id' => $discount_account_id,
					'amount' => $discount,
					'drcr_type' => 'dr',
					'trans_id' => $insert_id,
					'narration' => 'discount for invoice generated',
					'trans_type' => 'DIS',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);

				// credit entry
				$data1 = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'DIS',
					'occupier_id' => $occupier_id,
					'account_id' => $occ_ledger_id,
					'amount' => $discount,
					'drcr_type' => 'cr',
					'trans_id' => $insert_id,
					'narration' => 'discount for invoice generated',
					'trans_type' => 'DIS',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data1);
			}

			if ($cgst_amount > 0) {
				//////////////  CGST Dr customer Cr CGST ledger//////////////////
				$this->load->model('accounts/Debit_note');
				$CGST_account_id = $this->Debit_note->get_account_id_using_name('Sales CGST');
				// credit entry
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'Sales CGST',  /// GST stands for GST
					'occupier_id' => $occupier_id,
					'account_id' => $CGST_account_id,
					'amount' => $cgst_amount,
					'drcr_type' => 'cr',
					'narration' => 'Sales CGST invoice generated',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $insert_id,
					'trans_type' => 'Sales GST',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);


				// debit entry
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'Sales CGST',
					'occupier_id' => $occupier_id,
					'account_id' => $occ_ledger_id,
					'amount' => $cgst_amount,
					'drcr_type' => 'dr',
					'narration' => 'Sales CGST invoice generated',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $insert_id,
					'trans_type' => 'Sales GST',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);
			}

			if ($sgst_amount > 0) {
				//////////////  SGST Dr customer Cr SGST ledger//////////////////
				$this->load->model('accounts/Debit_note');
				$SGST_account_id = $this->Debit_note->get_account_id_using_name('Sales SGST');
				// credit entry
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'Sales SGST',  /// GST stands for GST
					'occupier_id' => $occupier_id,
					'account_id' => $SGST_account_id,
					'amount' => $sgst_amount,
					'drcr_type' => 'cr',
					'narration' => 'Sales SGST invoice generated',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $insert_id,
					'trans_type' => 'Sales GST',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);

				// debit entry
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'Sales SGST',
					'occupier_id' => $occupier_id,
					'account_id' => $occ_ledger_id,
					'amount' => $sgst_amount,
					'drcr_type' => 'dr',
					'narration' => 'Sales SGST invoice generated',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $insert_id,
					'trans_type' => 'Sales GST',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);
			}
		} //end main if

	}
	/* yearly Invoice end */

	/* Print/Email Yearly Invoices For Direct Occupiers Start*/
	function get_direct_occupier_print_invoice1($from_date, $to_date)
	{
		$divi = $this->input->post('division_id');
		$category = $this->input->post('category_id');
		$occupier_id = $this->input->post('occupier_id');
		$zone_id = $this->input->post('zone_id');

		$divicondition = '';
		$categorycondition = '';
		$occupiercondition = '';
		$zonecond = '';
		$parent_condition = '';
		if ($this->session->userdata('company_unique_code') == 'MH02')  // nagpur
			$parent_condition = "and (r.parent=0 or r.parent='')";

		if ($occupier_id != "")
			$occupiercondition = "and r.occupier_id=$occupier_id";

		$corpoation = $this->session->userdata('corporation');
		$company_unique_code = $this->session->userdata('company_unique_code');


		$corpoation = $this->session->userdata('corporation');
		if ($corpoation == 0) {
			$citycondition = "";
		} else {
			$citycondition = "and r.occu_area in($corpoation)";
		}

		if ($divi != "")
			$divicondition = "and r.occu_division = $divi";
		if ($category != "")
			$categorycondition = "and r.occu_category = $category";
		if ($zone_id != "")
			$zonecond = "and r.zone = $zone_id";

		$from_date = date('Y-m-d', strtotime($from_date));
		$to_date = date('Y-m-d', strtotime($to_date));
		//and InvoiceCode like '%S%'
		$query = $this->db->query("select coalesce(e_history_id,0) as history_id, coalesce(m_id,0) as message_id, one.* from (select IsCancelled, cust_code,occu_name, occu_email, occu_mobile, r.bill_print, FromDate,ToDate,InvoiceDate,InvoiceCode,InvoiceID,GrandTotal,r.pan_number, r.gst_number from
		invoice_master i,bmwregistration r where r.occupier_id=i.occupier_id and (date(InvoiceDate)>='$from_date' and date(InvoiceDate)<='$to_date' or date(FromDate)>='$from_date' and date(ToDate)<='$to_date')
		and status='G'  and invoice_type='Y' $parent_condition $divicondition $categorycondition $occupiercondition $zonecond $citycondition group by invoiceid order by occu_name asc) as one left join
        (select e_history_id, occupier_id,invoice_no from email_history group by invoice_no) as two on (one.InvoiceCode=two.invoice_no)
        left join( select m_id,invoice_no,occupier_id from message_history group by invoice_no) as three on (one.InvoiceCode=three.invoice_no) order by occu_name");

		return $query->result();
	}
	function get_direct_occupier_print_invoice($from_date, $to_date)
	{
		$divi = $this->input->post('division_id');
		$category = $this->input->post('category_id');
		$category_group = $this->input->post('category_group');
		$occupier_id = $this->input->post('occupier_id');
		$zone_id = $this->input->post('zone_id');
		$city = $this->input->post('city');
		$occu_location_id = $this->input->post('occu_location_id');
		$mpcb_zone = $this->input->post('mpcb_zone');
		$occu_ward = $this->input->post('occu_ward');
		$billing_type = $this->input->post('billing_type');
		$taxcategory = $this->input->post('taxcategory');

		$divicondition = '';
		$InvoiceFrequency = '';
		$cat_group_condition = "";
		$TaxCategory = "";
		$categorycondition = '';
		$wardcondition = "";
		$mpcbzonecondition = "";
		$loccondition = "";
		$occupiercondition = '';
		$wardcondition = "";
		$zonecond = '';
		$parent_condition = '';
		if ($this->session->userdata('company_unique_code') == 'MH02')  // nagpur
			$parent_condition = "and (r.parent=0 or r.parent='')";

		if ($occupier_id != "")
			$occupiercondition = "and r.occupier_id=$occupier_id";

		$corpoation = $this->session->userdata('corporation');
		$company_unique_code = $this->session->userdata('company_unique_code');


		$corpoation = $this->session->userdata('corporation');
		// if($corpoation==0)
		// {
		// $citycondition ="";
		// }
		// else
		// {
		// $citycondition ="and r.occu_area in($corpoation)";
		// }
		if ($city != "")
			$citycondition = "and r.occu_area = $city ";

		if ($divi != "")
			$divicondition = "and r.occu_division = $divi";
		if ($category != "")
			$categorycondition = "and r.occu_category = $category";
		if ($zone_id != "")
			$zonecond = "and r.zone = $zone_id";
		if ($mpcb_zone != "")
			$mpcbzonecondition = "and r.mpcb_zone='$mpcb_zone'";
		if ($occu_location_id != "")
			$loccondition = "and r.occu_location_id='$occu_location_id'";
		if ($billing_type != "")
			$InvoiceFrequency = "and e.InvoiceFrequency='$billing_type'";

		if ($taxcategory != "")
			$TaxCategory = "and e.TaxCategory='$taxcategory'";
		else
			$TaxCategory = "";
		if ($occu_ward != "")
			$wardcondition = "and d.occu_ward = '$occu_ward'";
		if ($category_group != "")
			$cat_group_condition = "and c.master_cat_id=$category_group";

		$from_date = date('Y-m-d', strtotime($from_date));
		$to_date = date('Y-m-d', strtotime($to_date));
		//and InvoiceCode like '%S%'

		// $query=$this->db->query("select coalesce(e_history_id,0) as history_id, coalesce(m_id,0) as message_id, one.* from (select IsCancelled, cust_code,occu_name, occu_email, occu_mobile, r.bill_print, FromDate,ToDate,InvoiceDate,InvoiceCode,InvoiceID,GrandTotal,r.pan_number, r.gst_number from
		// invoice_master i,bmwregistration r where r.occupier_id=i.occupier_id and (date(InvoiceDate)>='$from_date' and date(InvoiceDate)<='$to_date' or date(FromDate)>='$from_date' and date(ToDate)<='$to_date')
		// and status='G'  and invoice_type='Y' $parent_condition $divicondition $categorycondition $occupiercondition $zonecond $citycondition $mpcbzonecondition $loccondition group by invoiceid order by occu_name asc) as one left join
		// (select e_history_id, occupier_id,invoice_no from email_history group by invoice_no) as two on (one.InvoiceCode=two.invoice_no)
		// left join( select m_id,invoice_no,occupier_id from message_history group by invoice_no) as three on (one.InvoiceCode=three.invoice_no) order by occu_name");

		// $query=$this->db->query("select coalesce(e_history_id,0) as history_id, coalesce(m_id,0) as message_id, one.* from (select IsCancelled, cust_code,occu_name, occu_email, occu_mobile, r.bill_print, FromDate,ToDate,InvoiceDate,InvoiceCode,InvoiceID,GrandTotal,r.pan_number, r.gst_number,d.occu_ward,e.InvoiceFrequency from
		// invoice_master i,bmwregistration r,occupier_extra_details e,division_data_entity d  where r.occupier_id=i.occupier_id and r.occupier_id=e.occupier_id and r.occu_division=d.div_id and (date(InvoiceDate)>='$from_date' and date(InvoiceDate)<='$to_date' or date(FromDate)>='$from_date' and date(ToDate)<='$to_date')
		// and status='G'  and invoice_type='Y' $parent_condition $divicondition $categorycondition $occupiercondition $zonecond $citycondition $mpcbzonecondition $loccondition $wardcondition $InvoiceFrequency group by invoiceid order by occu_name asc) as one left join
		// (select e_history_id, occupier_id,invoice_no from email_history group by invoice_no) as two on (one.InvoiceCode=two.invoice_no)
		// left join( select m_id,invoice_no,occupier_id from message_history group by invoice_no) as three on (one.InvoiceCode=three.invoice_no) order by occu_name");
		$query = $this->db->query("select coalesce(e_history_id,0) as history_id, coalesce(m_id,0) as message_id, one.* from (select IsCancelled, cust_code,occu_name, occu_email, occu_mobile, r.bill_print, FromDate,ToDate,InvoiceDate,InvoiceCode,InvoiceID,GrandTotal,r.pan_number, r.gst_number,d.occu_ward,e.InvoiceFrequency,e.TaxCategory,c.master_cat_id from
		invoice_master i,bmwregistration r,occupier_extra_details e,division_data_entity d,category_data_entity c  where r.occupier_id=i.occupier_id and r.occupier_id=e.occupier_id and r.occu_division=d.div_id and r.occu_category = c.cat_id and (date(InvoiceDate)>='$from_date' and date(InvoiceDate)<='$to_date' or date(FromDate)>='$from_date' and date(ToDate)<='$to_date')
		and status='G'  and invoice_type='Y' $parent_condition $divicondition $categorycondition $occupiercondition $zonecond $citycondition $mpcbzonecondition $loccondition $wardcondition $InvoiceFrequency $cat_group_condition $TaxCategory group by invoiceid order by occu_name asc) as one left join
		(select e_history_id, occupier_id,invoice_no from email_history group by invoice_no) as two on (one.InvoiceCode=two.invoice_no)
		left join( select m_id,invoice_no,occupier_id from message_history group by invoice_no) as three on (one.InvoiceCode=three.invoice_no) order by occu_name");
		return $query->result();
	}


	// function print_bill_for_direct_occ_invoice() {
	// 		$id = implode(",", $_POST['bill_print']);
	// 		$query= $this->db->query("select i.*, beds_count,charge_beds, r.occu_name, r.cust_code,r.occu_add1, r.occu_add2,r.occu_add3,r.occu_add4, r.occu_pin,r.occu_mobile,r.occu_registration,r.pan_number, r.gst_number,doctor_name, occu_category,occu_division,occu_schema_id from invoice_master i,bmwregistration r  where r.occupier_id=i.occupier_id and InvoiceID in ($id) group by InvoiceID order by occu_name ");
	// 	  	return $query->result();
	// }

	function print_bill_for_direct_occ_invoice()
	{
		$this->input->post('type');
		
		if ($this->input->post('print_type') == 1)
			$id = implode(",", $_POST['bill_print']);
		else
			$id = implode(",", $_POST['new_bill_print']);

		// $query = $this->db->query("select i.*, beds_count,charge_beds, r.occu_name, r.cust_code,r.occu_add1,r.occu_location_id, r.occu_add2,r.occu_add3,r.occu_add4, r.occu_pin,r.occu_mobile,r.occu_registration,r.pan_number, r.gst_number,doctor_name, occu_category,occu_division,occu_schema_id,a.area_name,l.loc_name,e.TaxCategory from invoice_master i,bmwregistration r,area_data_entity a,location_data_entity l,occupier_extra_details e where r.occupier_id=i.occupier_id and  r.occu_area=a.area_id and r.occu_location_id=l.loc_id and r.occupier_id=e.occupier_id and InvoiceID in ($id) group by InvoiceID order by occu_name ");
		if ($this->input->post('type') == 'REG') {
			// print_r("select i.*, beds_count,charge_beds, r.occu_name, r.cust_code,r.occu_add1,r.occu_location_id, r.occu_add2,r.occu_add3,r.occu_add4, r.occu_pin,r.occu_mobile,r.occu_registration,r.pan_number, r.gst_number,doctor_name, occu_category,occu_division,occu_schema_id,a.area_name,l.loc_name,e.TaxCategory from invoice_master i,bmwregistration r,area_data_entity a,location_data_entity l,occupier_extra_details e where r.occupier_id=i.occupier_id and  r.occu_area=a.area_id and r.occu_location_id=l.loc_id and r.occupier_id=e.occupier_id and InvoiceID in ($id) group by InvoiceID order by occu_name ");
			$query = $this->db->query("select i.*, beds_count,charge_beds, r.occu_name, r.cust_code,r.occu_add1,r.occu_location_id, r.occu_add2,r.occu_add3,r.occu_add4, r.occu_pin,r.occu_mobile,r.occu_registration,r.pan_number, r.gst_number,doctor_name, occu_category,occu_division,occu_schema_id,a.area_name,l.loc_name,e.TaxCategory from invoice_master i,bmwregistration r,area_data_entity a,location_data_entity l,occupier_extra_details e where r.occupier_id=i.occupier_id and  r.occu_area=a.area_id and r.occu_location_id=l.loc_id and r.occupier_id=e.occupier_id and InvoiceID in ($id) group by InvoiceID order by occu_name ");
		} elseif ($this->input->post('type') == 'PI') {
			print_r("select i.*, beds_count,charge_beds, r.occu_name, r.cust_code,r.occu_add1,r.occu_location_id, r.occu_add2,r.occu_add3,r.occu_add4, r.occu_pin,r.occu_mobile,r.occu_registration,r.pan_number, r.gst_number,doctor_name, occu_category,occu_division,occu_schema_id,a.area_name,l.loc_name,e.TaxCategory from Reg_PI_invoice_master i,bmwregistration r,area_data_entity a,location_data_entity l,occupier_extra_details e where r.occupier_id=i.occupier_id and  r.occu_area=a.area_id and r.occu_location_id=l.loc_id and r.occupier_id=e.occupier_id and InvoiceID in ($id) group by InvoiceID order by occu_name");

			$query = $this->db->query("select i.*, beds_count,charge_beds, r.occu_name, r.cust_code,r.occu_add1,r.occu_location_id, r.occu_add2,r.occu_add3,r.occu_add4, r.occu_pin,r.occu_mobile,r.occu_registration,r.pan_number, r.gst_number,doctor_name, occu_category,occu_division,occu_schema_id,a.area_name,l.loc_name,e.TaxCategory from Reg_PI_invoice_master i,bmwregistration r,area_data_entity a,location_data_entity l,occupier_extra_details e where r.occupier_id=i.occupier_id and  r.occu_area=a.area_id and r.occu_location_id=l.loc_id and r.occupier_id=e.occupier_id and InvoiceID in ($id) group by InvoiceID order by occu_name ");
		}
		else {
			$query = $this->db->query("select i.*, beds_count,charge_beds, r.occu_name, r.cust_code,r.occu_add1,r.occu_location_id, r.occu_add2,r.occu_add3,r.occu_add4, r.occu_pin,r.occu_mobile,r.occu_registration,r.pan_number, r.gst_number,doctor_name, occu_category,occu_division,occu_schema_id,a.area_name,l.loc_name,e.TaxCategory from invoice_master i,bmwregistration r,area_data_entity a,location_data_entity l,occupier_extra_details e where r.occupier_id=i.occupier_id and  r.occu_area=a.area_id and r.occu_location_id=l.loc_id and r.occupier_id=e.occupier_id and InvoiceID in ($id) group by InvoiceID order by occu_name ");
		}
		return $query->result();
	}

	function email_yearly_invoice($id)
	{

		//  $id = "'".implode("','", $_POST['bill_print']). "'";
		$query = $this->db->query("select i.*, b.occupier_id,b.cust_no,b.cust_code,b.occu_name,b.occu_add1,b.occu_add2,b.occu_add3, b.occu_add4,b.occu_pin,b.occu_email,b.occu_mobile, bs.category_id, b.pan_number, b.gst_number from invoice_master i, bmwregistration b, billing_schema bs where i.occupier_id = b.occupier_id and b.occu_schema_id = bs.billing_schema_id and i.InvoiceID in ($id) group by InvoiceCode ");
		return $query->result();
	}

	function email_excess_wt_invoice($id)
	{

		//  $id = "'".implode("','", $_POST['bill_print']). "'";
		$query = $this->db->query("select  i.*, r.*, b.* from invoice_master i,bmwregistration r ,billing_schema b where r.occupier_id=i.occupier_id
		and r.occu_schema_id=b.billing_schema_id and InvoiceID in ($id) group by InvoiceID order by invoiceid desc ");
		return $query->result();
	}

	function email_registration_invoice($id)
	{

		//$id = implode(",", $_POST['bill_print']);
		$query = $this->db->query("select  i.*, r.*, b.* from invoice_master i,bmwregistration r ,billing_schema b where r.occupier_id=i.occupier_id
        and r.occu_schema_id=b.billing_schema_id and InvoiceID in ($id) group by InvoiceID order by invoiceid desc ");
		return $query->result();
	}


	function get_email_configuration()
	{
		$query = $this->db->query("select * from email_configuration;");
		return $query->result();
	}

	function email_invoice_for_direct_occ()
	{
		$query = $this->db->query("select r.gst_number,int_amount,PendingAmount,occupier_id,cust_code,cust_no,occu_name,occu_add1 ,occu_add2,occu_add3,occu_email,
            occu_add4, occu_pin ,ocuu_tel_resi,occu_tel_office ,occu_mobile ,date(FromDate) as FromDate, date(ToDate) as ToDate,
            date(InvoiceDate) as InvoiceDate,InvoiceCode,GrandTotal,AssuWtAmount,AssuredRate,ServiceTaxPer,ServiceTaxRs,Interest,InterestPer,
            TotalAssuredWeight,TotalWtRecd,ExcessWeightRecd,ExcessRate,ExcessAmt,i.Transport,i.BedRate,BedStrength,SubTotal,AssuWtBedDay,
            per_day,category_id,division_id,b.monthly_charges,i.charges,i.prepared_by,cgst_percentage,cgst_amount,sgst_percentage,
            sgst_amount,igst_percentage,igst_amount,r.beds_count,r.contact_person from invoice_master i,bmwregistration r ,billing_schema b
            where r.occupier_id=i.CustomerID and r.occu_schema_id=b.billing_schema_id and InvoiceId='$invoice_id' order by invoiceid desc limit 1");
		return $query->result();
	}




	/* Print/Email Yearly Invoices For Direct Occupiers End*/


	///////////////* Print Monthly Invoices For Direct Occupiers Start*/////////////////

	function get_monthly_occupier_print_invoice($from_date, $to_date)
	{
		$divi = $this->input->post('division_id');
		$category = $this->input->post('category_id');
		$occupier_id = $this->input->post('occupier_id');
		$divicondition = '';
		$categorycondition = '';
		$occupiercondition = '';

		if ($occupier_id != "")
			$occupiercondition = "and r.occupier_id=$occupier_id";
		if ($divi != "")
			$divicondition = "and r.occu_division = $divi";
		if ($category != "")
			$categorycondition = "and r.occu_category = $category";


		$query = $this->db->query("select IsCancelled, cust_code,occu_name,FromDate,ToDate,InvoiceDate,InvoiceCode,InvoiceID,GrandTotal from
		invoice_master i,bmwregistration r where r.occupier_id=i.occupier_id and date(FromDate)>='$from_date' and date(ToDate)<='$to_date'
		and status='G' and InvoiceCode like '%MON%' $divicondition $categorycondition $occupiercondition group by invoiceid order by cust_code");

		return $query->result();
	}

	//////////////////////////Print monthly Invoice End ////////////////////////////////


	///////////////* Print Registration Invoices For Occupiers Start*/////////////////

	function get_registration_occupier_print_invoice($from_date, $to_date)
	{
        $inv_from = date('Y-m-d', strtotime($this -> input -> post('inv_from')));
        $inv_to = date('Y-m-d', strtotime($this -> input -> post('inv_to')));

		$divi = $this->input->post('division_id');
		$category = $this->input->post('category_id');
		$occupier_id = $this->input->post('occupier_id');
		$category_group = $this->input->post('category_group');
		$zone_id = $this->input->post('zone_id');
		$city = $this->input->post('city');
		$occu_location_id = $this->input->post('occu_location_id');
		$mpcb_zone = $this->input->post('mpcb_zone');
		$occu_ward = $this->input->post('occu_ward');
		$billing_type = $this->input->post('billing_type');
		$taxcategory = $this->input->post('taxcategory');

		$divicondition = '';
		$InvoiceFrequency = '';
		$cat_group_condition = "";
		$TaxCategory = "";
		$categorycondition = '';
		$wardcondition = "";
		$mpcbzonecondition = "";
		$loccondition = "";
		$occupiercondition = '';
		$zonecond = '';

		if ($city != "")
			$citycondition = "and r.occu_area = $city ";
		else
			$citycondition = "";

		if ($zone_id != "")
			$zonecond = "and r.zone = $zone_id";
		else
			$zonecond = "";

		if ($mpcb_zone != "")
			$mpcbzonecondition = "and r.mpcb_zone='$mpcb_zone'";
		else
			$mpcbzonecondition = "";

		if ($occu_location_id != "")
			$loccondition = "and r.occu_location_id='$occu_location_id'";
		else
			$loccondition = "";

		if ($billing_type != "")
			$InvoiceFrequency = "and e.InvoiceFrequency='$billing_type'";
		else
			$InvoiceFrequency = "";

		if ($taxcategory != "")
			$TaxCategory = "and e.TaxCategory='$taxcategory'";
		else
			$TaxCategory = "";

		if ($occu_ward != "")
			$wardcondition = "and d.occu_ward = '$occu_ward'";
		else
			$wardcondition = "";

		if ($category_group != "")
			$cat_group_condition = "and c.master_cat_id=$category_group";
		else
			$cat_group_condition = "";

		if ($occupier_id != "")
			$occupiercondition = "and r.occupier_id=$occupier_id";
		else
			$occupiercondition = "";

		if ($divi != "")
			$divicondition = "and r.occu_division = $divi";
		else
			$divicondition = "";
		if ($category != "")
			$categorycondition = "and r.occu_category = $category";
		else
			$categorycondition = "";

		if ($from_date != '' && $to_date != '') {
			$fdatetdate = "and (FromDate>='$from_date' and ToDate<='$to_date' OR InvoiceDate between '$from_date' and '$to_date')";
		} else {
			$fdatetdate = "";
		}
		// $query=$this->db->query("select IsCancelled, cust_code,occu_name,occu_mobile,r.occupier_id, occu_email, FromDate,ToDate,InvoiceDate,InvoiceCode,InvoiceID,GrandTotal from
		// invoice_master i,bmwregistration r where r.occupier_id=i.occupier_id $fdatetdate
		// and status='G' and InvoiceCode like '%REG%' $divicondition $categorycondition $occupiercondition  group by invoiceid order by cust_code");

		// $query = $this->db->query("select coalesce(e_history_id,0) as history_id, coalesce(m_id,0) as message_id, one.* from (select IsCancelled, cust_code,occu_name,occu_mobile,r.occupier_id, occu_email, FromDate,ToDate,InvoiceDate,InvoiceCode,InvoiceID,GrandTotal from
		// invoice_master i,bmwregistration r where r.occupier_id=i.occupier_id $fdatetdate and status='G' and InvoiceCode like '%REG%' $divicondition $categorycondition $occupiercondition  group by invoiceid order by cust_code) as one left join(select e_history_id, occupier_id,invoice_no from email_history group by invoice_no) as two on (one.InvoiceCode=two.invoice_no)
		// left join( select m_id,invoice_no,occupier_id from message_history group by invoice_no) as three on (one.InvoiceCode=three.invoice_no) order by cust_code");

		$query = $this->db->query("select coalesce(e_history_id,0) as history_id, coalesce(m_id,0) as message_id, one.* from (select IsCancelled,Status, cust_code,occu_name,occu_mobile,r.occupier_id,d.occu_ward,e.InvoiceFrequency,e.TaxCategory,c.master_cat_id, occu_email, FromDate,ToDate,InvoiceDate,InvoiceCode,InvoiceID,GrandTotal from invoice_master i,bmwregistration r,occupier_extra_details e,division_data_entity d,category_data_entity c  where r.occupier_id=i.occupier_id and r.occupier_id=e.occupier_id and r.occu_division=d.div_id and r.occu_category = c.cat_id $fdatetdate and InvoiceDate between '$inv_from' and '$inv_to' and status='G' and InvoiceCode like '%REG%' $divicondition $categorycondition $occupiercondition $zonecond $citycondition $mpcbzonecondition $loccondition $wardcondition $InvoiceFrequency $cat_group_condition $TaxCategory group by invoiceid order by cust_code) as one left join(select e_history_id, occupier_id,invoice_no from email_history group by invoice_no) as two on (one.InvoiceCode=two.invoice_no) left join( select m_id,invoice_no,occupier_id from message_history group by invoice_no) as three on (one.InvoiceCode=three.invoice_no) order by cust_code");
		return $query->result();
	}

	function get_pi_registration_occupier_print_invoice($from_date, $to_date)
	{
		$inv_from = date('Y-m-d', strtotime($this -> input -> post('inv_from')));
        $inv_to = date('Y-m-d', strtotime($this -> input -> post('inv_to')));

		$divi = $this->input->post('division_id');
		$category = $this->input->post('category_id');
		$occupier_id = $this->input->post('occupier_id');
		$category_group = $this->input->post('category_group');
		$zone_id = $this->input->post('zone_id');
		$city = $this->input->post('city');
		$occu_location_id = $this->input->post('occu_location_id');
		$mpcb_zone = $this->input->post('mpcb_zone');
		$occu_ward = $this->input->post('occu_ward');
		$billing_type = $this->input->post('billing_type');
		$taxcategory = $this->input->post('taxcategory');

		$divicondition = '';
		$InvoiceFrequency = '';
		$cat_group_condition = "";
		$TaxCategory = "";
		$categorycondition = '';
		$wardcondition = "";
		$mpcbzonecondition = "";
		$loccondition = "";
		$occupiercondition = '';
		$zonecond = '';

		if ($city != "")
			$citycondition = "and r.occu_area = $city ";
		else
			$citycondition = "";

		if ($zone_id != "")
			$zonecond = "and r.zone = $zone_id";
		else
			$zonecond = "";

		if ($mpcb_zone != "")
			$mpcbzonecondition = "and r.mpcb_zone='$mpcb_zone'";
		else
			$mpcbzonecondition = "";

		if ($occu_location_id != "")
			$loccondition = "and r.occu_location_id='$occu_location_id'";
		else
			$loccondition = "";

		if ($billing_type != "")
			$InvoiceFrequency = "and e.InvoiceFrequency='$billing_type'";
		else
			$InvoiceFrequency = "";

		if ($taxcategory != "")
			$TaxCategory = "and e.TaxCategory='$taxcategory'";
		else
			$TaxCategory = "";

		if ($occu_ward != "")
			$wardcondition = "and d.occu_ward = '$occu_ward'";
		else
			$wardcondition = "";

		if ($category_group != "")
			$cat_group_condition = "and c.master_cat_id=$category_group";
		else
			$cat_group_condition = "";

		if ($occupier_id != "")
			$occupiercondition = "and r.occupier_id=$occupier_id";
		else
			$occupiercondition = "";

		if ($divi != "")
			$divicondition = "and r.occu_division = $divi";
		else
			$divicondition = "";
		if ($category != "")
			$categorycondition = "and r.occu_category = $category";
		else
			$categorycondition = "";

		if ($from_date != '' && $to_date != '') {
			$fdatetdate = "and (FromDate>='$from_date' and ToDate<='$to_date' OR InvoiceDate between '$from_date' and '$to_date')";
		} else {
			$fdatetdate = "";
		}

		$query = $this->db->query("select coalesce(e_history_id,0) as history_id, coalesce(m_id,0) as message_id, one.* from (select IsCancelled,Status, cust_code,occu_name,occu_mobile,r.occupier_id,d.occu_ward,e.InvoiceFrequency,e.TaxCategory,c.master_cat_id, occu_email, FromDate,ToDate,InvoiceDate,InvoiceCode,InvoiceID,GrandTotal from Reg_PI_invoice_master i,bmwregistration r,occupier_extra_details e,division_data_entity d,category_data_entity c  where r.occupier_id=i.occupier_id and r.occupier_id=e.occupier_id and r.occu_division=d.div_id and r.occu_category = c.cat_id $fdatetdate and InvoiceDate between '$inv_from' and '$inv_to' and status='G' and InvoiceCode like '%REG%' $divicondition $categorycondition $occupiercondition $zonecond $citycondition $mpcbzonecondition $loccondition $wardcondition $InvoiceFrequency $cat_group_condition $TaxCategory group by invoiceid order by cust_code) as one left join(select e_history_id, occupier_id,invoice_no from email_history group by invoice_no) as two on (one.InvoiceCode=two.invoice_no) left join( select m_id,invoice_no,occupier_id from message_history group by invoice_no) as three on (one.InvoiceCode=three.invoice_no) order by cust_code");
		return $query->result();
	}


	//////////////////////////Print Registration Invoice End ////////////////////////////////

	///////////////* Print Integrated Invoices For Occupiers Start*/////////////////

	function get_integrated_invoice_parent($from_date, $to_date)
	{
		$divi = $this->input->post('division_id');
		$category = $this->input->post('category_id');
		$occupier_id = $this->input->post('occupier_id');
		$divicondition = '';
		$categorycondition = '';
		//$occupiercondition='';
		$parent_cond = '';

		if ($occupier_id != "") {
			$parent_id = get_occu_parent($occupier_id);
			if ($parent_id != '') {
				$parent_cond = "and r.parent = '$parent_id'";
			} else if ($parent_id == 0) {
				$parent_cond = "and r.occupier_id = '$occupier_id'";
			} else {
			}
		}

		if ($divi != "") {
			$divicondition = "and r.occu_division = $divi";
		}

		if ($category != "") {
			$categorycondition = "and r.occu_category = $category";
		}

		if ($from_date != '' && $to_date != '') {
			$fdatetdate = "and FromDate>='$from_date' and ToDate<='$to_date'";
		} else {
			$fdatetdate = "";
		}

		$query = $this->db->query("select cust_code,occu_name,FromDate,ToDate,InvoiceDate,InvoiceCode,InvoiceID,GrandTotal from invoice_master i,bmwregistration r where r.occupier_id=i.occupier_id $fdatetdate
                                and status='G' and InvoiceCode like '%ING%' and parent != 0 $divicondition $categorycondition $parent_cond  group by invoiceid order by cust_code");
		return $query->result();
	}

	function get_occu_parent($id)
	{
		$query = $this->db->query("select parent from bmwregistration where occupier_id = '$id'");
		return $query->row('parent');
	}


	//////////////////////////Print Integrated Invoice End ////////////////////////////////




	function get_schema_reocrds()
	{
		$temp['records1'] = $this->get_finacial_year();

		if (!empty($temp['records1'])) {
			foreach ($temp['records1'] as $row) {

				$frdate = $row->from_date;
				$todate = $row->to_date;
			}
		}

		$div_id = $this->input->post('div_id');
		$exess_wt = $this->input->post('exwt');
		$direct = $this->input->post('direct');
		$billing_yearly = $this->input->post('billing_yearly');
		$billing_yearly1 = $this->input->post('billing_yearly1');
		$transport = $this->input->post('transport');
		$billing_monthly = $this->input->post('billing_monthly');
		$billcondition = "";
		$billing_yearly_dp = $this->input->post('billing_yearly_dp');
		$billing_yearly1_dp = $this->input->post('billing_yearly1_dp');
		if ($div_id != "")
			$divicondition = "and bs.division_id  = '$div_id'";
		else
			$divicondition = "";

		if ($exess_wt != "")
			$excess_wt_condition = "and bs.special_category!='Y'";
		else
			$excess_wt_condition = "";
		if ($billing_yearly != "" && $billing_yearly1 != "") {
			$billcondition = "and (bs.billing_freq='$billing_yearly' or bs.billing_freq='$billing_yearly1') ";
			$categorycondition = "and (bs.category_id=1 or bs.category_id=2 or bs.category_id=3 or bs.category_id=9 or bs.category_id=4 or bs.category_id=5 or bs.category_id=6 or bs.category_id=7 or bs.category_id=8 or bs.category_id=10 or bs.category_id=11 or bs.category_id=12)";
		} else {
			$billcondition = "";
			$categorycondition = "";
		}
		if ($transport != "") {
			$transportcondition = "and d.conveyance='Y'";
		} else {
			$transportcondition = "";
		}
		if ($billing_monthly != "") {
			$billmonthlycondition = "and bs.billing_freq='$billing_monthly'";
		} else {
			$billmonthlycondition = "";
		}
		if ($billing_yearly_dp != "" && $billing_yearly1_dp != "") {
			$billconditiondp = "and (bs.billing_freq='$billing_yearly_dp' or bs.billing_freq='$billing_yearly1_dp') ";
			$categoryconditiondp = "and (bs.category_id=4 )";
		} else {
			$billconditiondp = "";
			$categoryconditiondp = "";
		}

		$todaydate = date('Y-m-d');
		$query = $this->db->query("select billing_schema_id,schema_name from ( select billing_schema_id,schema_name from billing_schema bs ,division_data_entity d where d.div_id = bs.division_id and updated_date<='$todaydate' $divicondition $excess_wt_condition
		$billcondition $categorycondition $transportcondition $billmonthlycondition $billconditiondp $categoryconditiondp order by updated_date desc ) temp group by schema_name
		");
		return $query->result();
	}

	function get_category_change_records()
	{
		$div_id = $this->input->post('division_id');
		$category_yealry = $this->input->post('print_nhbbpl');
		$category_excess = $this->input->post('print_excess');
		if ($div_id != "")
			$divicondition = "and r.occu_division  = '$div_id'";
		else
			$divicondition = "";
		/*if($category_yealry!='')
        {
            $categorycond="and (cat_id=1 or cat_id=2 or cat_id=3)";
        }
        else {
            $categorycond='';
        }
        if($category_excess!='')
        {
            $categorycondexcess="and (cat_id=1 or cat_id=2 or cat_id=3 or cat_id=4)";
        }
        else {
            $categorycondexcess='';
        }*/
		$query = $this->db->query("select category_name,cat_id  from category_data_entity c , bmwregistration r
        where r.occu_category=c.cat_id
        $divicondition
        group by cat_id;");
		return $query->result();
	}

	function get_category_records_for_excess_wt()
	{
		$div_id = $this->input->post('division_id');
		if ($div_id != "") {
			$divicondition = "and r.occu_division  = '$div_id'";
			$query = $this->db->query("select category_name,cat_id  from category_data_entity c , bmwregistration r where r.occu_category=c.cat_id and (cat_id=1 or cat_id=2 or cat_id=3 or cat_id=4) $divicondition group by cat_id; ;");
		} else {
			$divicondition = "";
			$query = $this->db->query("select category_name ,cat_id from category_data_entity where (cat_id=1 or cat_id=2 or cat_id=3 or cat_id=4);");
		}
		return $query->result();
	}

	function get_invoice_code()
	{
		$occu_id = $this->input->post('occu_id');
		//$from_date = $this->input->post('from_date');
		//$to_date= $this->input->post('to_date');
		$query = $this->db->query("SELECT cust_code,InvoiceID,InvoiceCode,date(FromDate) as FromDate, date(ToDate) as ToDate FROM bmwregistration,invoice_master
		where bmwregistration.occupier_id = invoice_master.CustomerID and occupier_id='$occu_id'; ");
		return $query->result();
	}
	function find_invoice_date()
	{
		$invoice_no = $this->input->post('invoice_no');
		$query = $this->db->query("select sale_date from bag_sale_header where invoice_finid='$invoice_no' order by sale_date desc limit 1;");
		return $query->row('sale_date');
	}
	function get_category()
	{
		$div_id = $this->input->post('division_id');
		if ($div_id != "") {
			$divicondition = "and r.occu_division  = '$div_id'";
			//$query=$this->db->query("select category_name,cat_id  from category_data_entity c , bmwregistration r where r.occu_category=c.cat_id and (cat_id=1 or cat_id=2 or cat_id=3 or cat_id=4) $divicondition group by cat_id; ;");
			$query = $this->db->query("select category_name,cat_id  from category_data_entity c , bmwregistration r where r.occu_category=c.cat_id $divicondition group by cat_id");
		} else {
			$divicondition = "";
			// $query=$this->db->query("select category_name ,cat_id from category_data_entity where (cat_id=1 or cat_id=2 or cat_id=3 or cat_id=4);");
			$query = $this->db->query("select category_name ,cat_id from category_data_entity order by category_name");
		}
		return $query->result();
	}
	function get_beds_division()
	{
		$query = $this->db->query("select beds_count,name,div_id from bmwregistration r, division_data_entity d
								where r.occu_division=d.div_id and d.direct_billing='Y'
								and r.beds_count>100 group by div_id;");
		return $query->result();
	}






	function get_yearly_schema_pmc()
	{
		$div_id = $this->input->post('division_id');
		if ($div_id != "")
			$divicondition = "and bs.division_id  = '$div_id'";
		else
			$divicondition = "";

		$query = $this->db->query("select  billing_schema_id,schema_name,billing_freq from billing_schema bs, division_data_entity d
								where d.div_id=bs.division_id
								and (bs.billing_freq like 'F%' or billing_freq like 'R%' )
								and (category_id like '1%' or category_id like '2%' or category_id like '3%' or category_id like '9%' or category_id like '4%' or category_id like '5%' or category_id like '6%' or category_id like '7%' or category_id like '8%' or category_id like '10%' or category_id like '11%' or category_id like '12%')
								and direct_billing='N' $divicondition group by billing_schema_id order by schema_name ;");
		return $query->result();
	}

	function get_selected_yearly_schema_pmc()
	{
		$query = $this->db->query("select billing_schema_id,schema_name,billing_freq from billing_schema bs, division_data_entity d
								where d.div_id=bs.division_id
								and (bs.billing_freq like 'F%' or billing_freq like 'R%' )
								and (category_id like '1%' or category_id like '2%' or category_id like '3%' )
								and direct_billing='N' and div_id='$id'group by billing_schema_id order by name ;");
		return $query->result();
	}


	function get_exccess_weight()
	{
		$div_id = $this->input->post('division_id');
		if ($div_id != "")
			$divicondition = "and bs.division_id  = '$div_id'";
		else
			$divicondition = "";
		$query = $this->db->query("select billing_schema_id,schema_name,billing_freq,category_name from billing_schema_view bs, category_data_entity c, division_data_entity d
								where c.cat_id=bs.category_id and d.div_id=bs.division_id
								and direct_billing='Y' $divicondition and billing_freq='F' group by cat_id order by schema_name");
		return $query->result();
	}

	function get_monthly_billing($frdate)
	{
		$div_id = $this->input->post('division_id');
		if ($div_id != "")
			$divicondition = "and bs.division_id  = '$div_id'";
		else
			$divicondition = "";
		/*	$query=$this->db->query("select er billing_schema_id,schema_name,billing_freq from billing_schema bs, division_data_entity d
								where d.div_id=bs.division_id
								and direct_billing='Y' $divicondition and billing_freq= 'M' and updated_date >='$frdate' group by billing_schema_id order by name");
      */
		$query = $this->db->query("select div_id,billing_freq,billing_schema_id,division_id,updated_date,schema_name from (select div_id,billing_freq,schema_name,billing_schema_id,division_id,updated_date,name from billing_schema bs,division_data_entity d where bs.division_id=d.div_id and d.direct_billing='Y' and billing_freq='M' and updated_date <='$frdate' $divicondition order by updated_date desc ) temp group by schema_name;");

		return $query->result();
	}

	function get_yearly_billing_dp()
	{
		$div_id = $this->input->post('division_id');
		if ($div_id != "")
			$divicondition = "and bs.division_id  = '$div_id'";
		else
			$divicondition = "";
		$query = $this->db->query("select billing_schema_id,schema_name,billing_freq from billing_schema bs, division_data_entity d
								where d.div_id=bs.division_id
								and (bs.billing_freq like 'F%' or billing_freq like 'R%' )
								and category_id =4
								and direct_billing='Y' $divicondition group by billing_schema_id order by name");
		return $query->result();
	}


	function get_exccess_weight_PMC()
	{
		$div_id = $this->input->post('division_id');
		if ($div_id != "")
			$divicondition = "and bs.division_id  = '$div_id'";
		else
			$divicondition = "";

		$query = $this->db->query("select billing_schema_id,schema_name,billing_freq from billing_schema bs, division_data_entity d
								where d.div_id=bs.division_id
								and direct_billing='N' $divicondition and billing_freq not like 'M%' group by billing_schema_id order by schema_name");
		return $query->result();
	}
	function get_special_division($frdate, $to_date)
	{

		//$query=$this->db->query("select name,div_id from billing_schema bs,division_data_entity d where d.div_id=bs.division_id and billing_freq='M' and updated_date >='$frdate' group by div_id;");
		$query = $this->db->query("select div_id,billing_freq,division_id,updated_date,name from (select div_id,billing_freq,division_id,updated_date,name from billing_schema bs,division_data_entity d where bs.division_id=d.div_id and d.direct_billing='Y' and billing_freq='M' and updated_date between '$frdate' and '$to_date' order by updated_date desc ) temp group by division_id;");
		return $query->result();
	}
	function get_special_category($frdate)
	{
		$div_id = $this->input->post('div_id');
		if ($div_id != "")
			$divicondition = "and bs.division_id  = '$div_id'";
		else
			$divicondition = "";
		//$query=$this->db->query("select billing_schema_id,schema_name from billing_schema bs,division_data_entity d where billing_freq='M' and d.div_id=bs.division_id and d.direct_billing='Y' $divicondition and updated_date >='$frdate' group by schema_name;");
		$query = $this->db->query("select div_id,billing_freq,billing_schema_id,division_id,updated_date,name,schema_name from (select schema_name,div_id,billing_freq,billing_schema_id,division_id,updated_date,name from billing_schema bs,division_data_entity d where bs.division_id=d.div_id and d.direct_billing='Y' and billing_freq='M' and updated_date <='$frdate' order by updated_date desc ) temp group by division_id;");
		return $query->result();
	}

	function get_sp_category()
	{
		$temp['records1'] = $this->get_finacial_year();


		if (!empty($temp['records1'])) {
			foreach ($temp['records1'] as $row) {

				$frdate = $row->from_date;
				$todate = $row->to_date;
			}
		}

		$query = $this->db->query("select category_name , cat_id  from billing_schema bs , category_data_entity c where c.cat_id=bs.category_id and billing_freq='M' and updated_date >='$frdate' group by Category_name order by category_name;");
		return $query->result();
	}

	function get_special_cust_code()
	{
		$query = $this->db->query("select div_id,cust_code,occu_name,name,occupier_id from bmwregistration r ,category_data_entity c , division_data_entity d where r.occu_category=c.cat_id and cat_id=6 and r.occu_division=d.div_id group by cust_code;");
		return $query->result();
	}

	function get_cust_code()
	{
		$query = $this->db->query("select cust_code,occu_name,occupier_id from bmwregistration r where r.is_closed='NO' group by cust_code;");
		return $query->result();
	}

	function get_beds_division_pmc()
	{
		$query = $this->db->query("select beds_count,name,div_id from bmwregistration r, division_data_entity d
								where r.occu_division=d.div_id and d.direct_billing='N'
								and r.beds_count>100 group by div_id;");
		return $query->result();
	}

	function get_schema_records()
	{
		$cust_code = $this->input->post('data_id');
		$query = $this->db->query("select billing_schema_trans_id,billing_schema_id, schema_name , updated_date,bed_rate from billing_schema bs, bmwregistration r where r.occu_schema_id =bs.billing_schema_id and r.occupier_id='$cust_code'");
		return $query->result();
	}
	function get_schema()
	{
		$cust_code = $this->input->post('data_id');
		$query = $this->db->query("select billing_schema_trans_id,billing_schema_id, schema_name , updated_date,bed_rate from billing_schema bs, bmwregistration r where r.occu_schema_id =bs.billing_schema_id");
		return $query->result();
	}
	function add_schema_records()
	{
		$occupier_id = $this->input->post('occupier_id');
		$schema_id = $this->input->post('bed_rate');
		/*$data=array(
		'occupier_id'=>$occupier_id,
		'billing_schema_id'=>$schema_id
		);
		$this->db->insert('occu_billingschema',$data);*/

		$query = $this->db->query("INSERT INTO occu_billingschema(bs_id,occupier_id,billing_schema_id) VALUES ('',$occupier_id,$schema_id)
  							ON DUPLICATE KEY update billing_schema_id='$schema_id';
							");
	}

	function get_credit_maxid()
	{
		$query = $this->db->query("select one.VoucherNo+1 as VoucherNo, IF((one.VoucherID > two.trans_id), one.VoucherID+1, two.trans_id+1) as max_condition from (select max(VoucherNo) as VoucherNo, max(VoucherID) as VoucherID from voucher_type_master_data_entity where VoucherType='N') as one LEFT join (select max(trans_id) as trans_id from ledger_transactions) as two on (1=1);");
		$temp['records'] = $query->result();
	}
	function get_ledger_id($occupier_id)
	{
		$query = $this->db->query("select ledger_id from bmwregistration where occupier_id='$occupier_id'");
		return $query->row('ledger_id');
	}
	function get_max_invoicefinid()
	{
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_desc();

		$fin_year = $data['temp']->descr;

		$temp['temp'] = $this->finance_model->get_active_fin_year();

		$from_date = $temp['temp']->from_date;
		$to_date = $temp['temp']->to_date;

		$query = $this->db->query("select coalesce(MAX(FinancialInvID),0)+1 as max_id from  invoice_master where InvoiceDate between '$from_date' and '$to_date'");
		return $query->row('max_id');
	}

	function get_max_voucher_no()
	{
		$this->load->model('admin/finance_model');
		$data['temp'] = $this->finance_model->get_active_fin_desc();

		$fin_year = $data['temp']->descr;

		$temp['temp'] = $this->finance_model->get_active_fin_year();

		$from_date = $temp['temp']->from_date;
		$to_date = $temp['temp']->to_date;

		//$query=$this->db->query("select coalesce(MAX(VoucherNo),0)+1 as max_id from  voucher_type_master_data_entity where VoucherDate between '$from_date' and '$to_date'");
		return $query->row('max_id');
	}

	function add_record_invoice_master_excess_wt(
		$occupier_id,
		$from_date,
		$to_date,
		$invdate,
		$InvoiceCode,
		$beds_count,
		$bed_rate,
		$per_day,
		$assure_wt,
		$excess_wt,
		$c_weight,
		$st_value,
		$excess_rate,
		$excess_amt,
		$interest,
		$amount,
		$pending_bal,
		$page_name,
		$st_per,
		$int_rate,
		$int_period,
		$month_amount,
		$int_amount,
		$sub_total,
		$pono,
		$podate,
		$sgst_percentage,
		$cgst_percentage,
		$sgst_amount,
		$cgst_amount,
		$invoice_type,
		$corona_amount
	) {
		if ($month_amount == '') $month_amount = 0;
		$sub_amount = $excess_amt + $month_amount + $st_value;
		$sub_amount_forledger = $excess_amt + $month_amount;
		$inv_date = date('Y-m-d', strtotime($invdate));
		$uid = $this->session->userdata('user_id');


		$data['company_details'] = $this->get_company_records();
		foreach ($data['company_details'] as $row) {
			$unique_code = $row->state_code . $row->operator_code;
		}
		if ($unique_code == 'MH04')   // for Aurangabad
		{
			$amount = round($amount);
			$pending_bal = round($pending_bal);
			$sub_amount_forledger = round($sub_amount_forledger);
			$sub_amount = round($sub_amount);
			$interest = round($interest);
		}

		$vtime = $this->input->post('vtime');

		if ($inv_date != '1970-01-01' || $inv_date != 'NULL' || $inv_date != '0000-00-00' || $inv_date != '') {


			$data = array(
				//'InvoiceID' => $VoucherNo,
				//'FinancialInvID' => $fininvoiceid,
				'InvoiceCode' => $InvoiceCode,
				'occupier_id' => $occupier_id,
				'InvoiceDate' => $inv_date,
				'FromDate' => $from_date,
				'ToDate' => $to_date,
				'SubTotal' => $sub_total,
				'VatRs' => '',
				'ServiceTaxPer' => $st_per,
				'ServiceTaxRs' => $st_value,
				'BedStrength' => $beds_count,
				'BedRate' => $bed_rate,
				'AssuWtBedDay' => $per_day,
				'TotalAssuredWeight' => $assure_wt,
				'TotalWtRecd' => $c_weight,
				'ExcessWeightRecd' => $excess_wt,
				'ExcessRate' => $excess_rate,
				'ExcessAmt' => $excess_amt,
				'invoice_type' => $invoice_type,
				//'Transport' => '',
				//'Interest' => $interest,
				'Overduedays' => $corona_amount,
				'InterestPer' => $int_rate,
				'int_amount' => $interest,
				'GrandTotal' => $amount,
				'PendingAmount' => $pending_bal,
				'cgst_percentage' => $cgst_percentage,
				'cgst_amount' => $cgst_amount,
				'sgst_percentage' => $sgst_percentage,
				'sgst_amount' => $sgst_amount,
				'created_by' => $uid,
				'created_date' => date('Y-m-d'),
			);
			$this->db->insert('invoice_master', $data);
			$insert_id = $this->db->insert_id();


			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 1, $page_name[1], 'invoice_master', 'InvoiceID', $insert_id);

			$this->load->model('accounts/debit_note');
			$occ_ledger_id = $this->debit_note->get_customer_account_id_for_invoice($occupier_id);

			//Invoice entry Dr to customer & Cr to Item Ledger
			// debit entry
			$data = array(
				'voucher_code' => $InvoiceCode,
				'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
				'voucher_type' => 'S',
				'occupier_id' => $occupier_id,
				'account_id' => $occ_ledger_id,
				'amount' => $sub_amount_forledger,
				'drcr_type' => 'dr',
				'trans_id' => $insert_id,
				'narration' => 'Excess weight invoice generated',
				'trans_type' => 'S',
				'recordCreatedBy' => $this->session->userdata('user_id')
			);
			$this->db->insert('voucher_transaction', $data);

			// credit entry
			$this->load->model('accounts/debit_note');
			$account_id1 = $this->debit_note->get_account_id_using_name('BMW Disposal Service');

			$data1 = array(
				'voucher_code' => $InvoiceCode,
				'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
				'voucher_type' => '',
				'occupier_id' => $occupier_id,
				'account_id' => $account_id1,
				'amount' => $sub_amount_forledger,
				'drcr_type' => 'cr',
				'trans_id' => $insert_id,
				'narration' => 'Excess weight invoice generated',
				'trans_type' => 'S',
				'recordCreatedBy' => $this->session->userdata('user_id')
			);
			$this->db->insert('voucher_transaction', $data1);

			//Interest entry Dr to customer & Cr to Interest Ledger
			if ($int_amount > 0) {
				// debit entry
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'I',
					'occupier_id' => $occupier_id,
					'account_id' => $occ_ledger_id,
					'amount' => $interest,
					'drcr_type' => 'dr',
					'trans_id' => $insert_id,
					'narration' => 'Interest for Excess wt inv generated',
					'trans_type' => 'I',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);

				// credit entry
				$this->load->model('accounts/debit_note');
				$account_id1 = $this->debit_note->get_account_id_using_name('Interest');

				$data1 = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'I',
					'occupier_id' => $occupier_id,
					'account_id' => $account_id1,
					'amount' => $interest,
					'drcr_type' => 'cr',
					'trans_id' => $insert_id,
					'narration' => 'Interest for Excess wt inv generated',
					'trans_type' => 'I',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data1);
			}

			if ($cgst_amount > 0) {
				//////////////  CGST Dr customer Cr CGST ledger//////////////////
				$this->load->model('accounts/Debit_note');
				$CGST_account_id = $this->Debit_note->get_account_id_using_name('Sales CGST');
				// credit entry
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'Sales CGST',  /// GST stands for GST
					'occupier_id' => $occupier_id,
					'account_id' => $CGST_account_id,
					'amount' => $cgst_amount,
					'drcr_type' => 'cr',
					'narration' => 'Sales CGST Ex wt invoice generated',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $insert_id,
					'trans_type' => 'Sales GST',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);


				// debit entry
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'Sales CGST',
					'occupier_id' => $occupier_id,
					'account_id' => $occ_ledger_id,
					'amount' => $cgst_amount,
					'drcr_type' => 'dr',
					'narration' => 'Sales CGST Ex wt invoice generated',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $insert_id,
					'trans_type' => 'Sales GST',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);
			}

			if ($sgst_amount > 0) {
				//////////////  SGST Dr customer Cr SGST ledger//////////////////
				$this->load->model('accounts/Debit_note');
				$SGST_account_id = $this->Debit_note->get_account_id_using_name('Sales SGST');
				// credit entry
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'Sales SGST',  /// GST stands for GST
					'occupier_id' => $occupier_id,
					'account_id' => $SGST_account_id,
					'amount' => $sgst_amount,
					'drcr_type' => 'cr',
					'narration' => 'Sales SGST Ex wt invoice generated',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $insert_id,
					'trans_type' => 'Sales GST',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);

				// debit entry
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'Sales SGST',
					'occupier_id' => $occupier_id,
					'account_id' => $occ_ledger_id,
					'amount' => $sgst_amount,
					'drcr_type' => 'dr',
					'narration' => 'Sales SGST Ex wt invoice generated',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $insert_id,
					'trans_type' => 'Sales GST',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);
			}
		} // main if end
	}

	function generate_invoice_records_excess_wt($value)
	{
		date_default_timezone_set('Asia/Kolkata');
		$t_date = date('Y-m-d', strtotime($this->input->post('todate')));
		$f_date = date('Y-m-d', strtotime($this->input->post('from')));
		$invdate = $this->input->post('invoice_date');
		$page = $this->input->post('page');
		$this->load->helper('log_page');
		$page_name = get_page_name($page);

		$invoice_type = 'EX';

		$vals = explode("|", $value, 25);
		$custcode = $vals[0];
		$amount = $vals[1];
		$days = $vals[2];
		$bed_rate = $vals[3];
		$beds_count = $vals[4];
		$st_per = $vals[5];
		$st_value = $vals[6];
		$int_rate = $vals[7];
		$my_interest = $vals[8];
		$int_period = $vals[9];
		$occupier_id = $vals[10];
		$per_day = $vals[11];
		$asswt = $vals[12];
		$exwt = $vals['13'];
		$excess_rate = $vals['14'];
		$sub_amount = $vals['15'];
		$c_weight = $vals['16'];
		$pending_bal = $vals[17];
		$from_date = $vals[18];
		$int_amount = $vals[19];
		$sgst_percentage = $vals[20];
		$cgst_percentage = $vals[21];
		$sgst_amount = $vals[22];
		$cgst_amount = $vals[23];
		$corona_amount = $vals[24];
		//$assure_wt=$asswt;
		//$excess_wt=$exwt;
		//$excess_amt=$sub_amount;
		//$interest=$my_interest;

		$temp['records1'] = $this->get_finacial_year();


		if (!empty($temp['records1'])) {
			foreach ($temp['records1'] as $row) {
				$frdate = $row->from_date;
			}
			$todate = $row->to_date;
		}
		//$InvoiceCode="PESPL"."/".$custcode."/".date('Y',strtotime($frdate))."-". date('Y',strtotime($todate))."/EX-".date('M',strtotime($from_date));

		$this->load->helpers('user');
		$from_date = get_fin_year_from_date();
		$to_date = get_fin_year_to_date();
		$this->load->helpers('menu');
		$company_code = get_company_code();
		$code_prifix = $company_code . "/S/" . date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/" . "EX/";
		$this->load->model('accounts/Debit_note');
		$num = ($this->Debit_note->get_account_code_count($code_prifix, 'S')) + 1;
		$digit = sprintf("%1$05d", $num);
		$InvoiceCode = $code_prifix . $digit;

		$query = $this->db->query("select occupier_id,cust_code,occu_name,'$from_date' as from_date,'$to_date' as to_date,'$invdate' as invdate,
		'$beds_count' as beds_count,charge_beds,'$bed_rate' as bed_rate,occu_category,occu_division,
		'$c_weight' as c_weight,'$asswt' as asswt,'$exwt' as exwt,'$excess_rate' as excess_rate,'$per_day' as per_day,
		'$days' as no_of_days,'$st_value' as st_value,'$InvoiceCode' as InvoiceCode,'$amount' as amount,'$my_interest' as my_interest,
	     '$sub_amount' as sub_amount,'$pending_bal' as pending_bal,'$st_per' as st_per,'$int_rate' as int_rate,'$int_period' as int_period,'$from_date' as from_date,'$int_amount' as int_amount
	     from bmwregistration r, billing_schema_view bs,
	     category_data_entity c, division_data_entity d
	     where r.occu_schema_id = bs.billing_schema_id
	      and r.occu_category = c.cat_id
	      and r.occu_division = d.div_id
	      and occupier_id='$occupier_id' ;");

		$temp['records'] = $query->result();
		if (!empty($temp['records'])) {
			foreach ($temp['records'] as $row) {
				$occupier_id = $row->occupier_id;
				$from_date = $row->from_date;
				$to_date = $row->to_date;
				$invdate = $row->invdate;
				$InvoiceCode = $row->InvoiceCode;
				$beds_count = $row->beds_count;
				$charge_beds = $row->charge_beds;
				if ($charge_beds >= 0)
					$beds_count = $charge_beds;
				$st_value = $row->st_value;
				$amount = $row->amount;
				$per_day = $row->per_day;
				$assure_wt = $row->asswt;
				$excess_wt = $row->exwt;
				$excess_amt = $row->sub_amount;
				$interest = $row->my_interest;
				$c_weight = $row->c_weight;
				$excess_rate = $row->excess_rate;
				$pending_bal = $row->pending_bal;
				$st_per = $row->st_per;
				$int_period = $row->int_period;
				$int_amount = $row->int_amount;
				$int_rate = $row->int_rate;
				$from_date = $row->from_date;
			}
		}

		$this->load->model('invoices/invoices_model');
		$this->invoices_model->add_record_invoice_master_excess_wt(
			$occupier_id,
			$f_date,
			$t_date,
			$invdate,
			$InvoiceCode,
			$beds_count,
			$bed_rate,
			$per_day,
			$assure_wt,
			$excess_wt,
			$c_weight,
			$st_value,
			$excess_rate,
			$excess_amt,
			$interest,
			$amount,
			$pending_bal,
			$page_name,
			$st_per,
			$int_rate,
			$int_period,
			'',
			$int_amount,
			'',
			'',
			'',
			$sgst_percentage,
			$cgst_percentage,
			$sgst_amount,
			$cgst_amount,
			$invoice_type,
			$corona_amount
		);

		return $value;
	}

	function generate_invoice_records_monthly($value)
	{
		date_default_timezone_set('Asia/Kolkata');
		$to_date = date('Y-m-d', strtotime($this->input->post('todate')));
		//$from_date = date('Y-m-d',strtotime($this->input->post('frdate')));
		$invdate = $this->input->post('invoice_date');
		$page = $this->input->post('page');
		$this->load->helper('log_page');
		$page_name = get_page_name($page);

		$vals = explode("|", $value, 22);
		$custcode = $vals[0];
		$amount = $vals[1];
		$days = $vals[2];
		$bed_rate = $vals[3];
		$beds_count = $vals[4];
		$st_per = $vals[5];
		$st_value = $vals[6];
		$int_rate = $vals[7];
		$my_interest = $vals[8];
		$int_period = $vals[9];
		$occupier_id = $vals[10];
		$per_day = $vals[11];
		$asswt = $vals[12];
		$exwt = $vals['13'];
		$excess_rate = $vals['14'];
		$excess_amount = $vals['15'];
		$c_weight = $vals['16'];
		$pending_bal = $vals[17];
		$month_amount = $vals[18];
		$from_date = $vals[19];
		$int_amount = $vals[20];
		$sub_total = $vals[21];
		$assure_wt = $asswt;
		$excess_wt = $exwt;
		//$excess_amt=$sub_amount;
		$interest = $my_interest;

		$temp['records1'] = $this->get_finacial_year();

		if (!empty($temp['records1'])) {
			foreach ($temp['records1'] as $row) {
				$frdate = $row->from_date;
				$todate = $row->to_date;
			}
		}
		$InvoiceCode = "PESPL" . "/" . $custcode . "/" . date('Y', strtotime($frdate)) . "-" . date('Y', strtotime($todate)) . "/EX-" . date('M', strtotime($from_date));

		$query = $this->db->query("select occupier_id,cust_code,occu_name,'$from_date' as from_date,'$to_date' as to_date,'$invdate' as invdate,
		'$beds_count' as beds_count,'$bed_rate' as bed_rate,occu_category,occu_division,
		'$c_weight' as c_weight,'$asswt' as asswt,'$exwt' as exwt,'$excess_rate' as excess_rate,'$per_day' as per_day,
		'$days' as no_of_days,'$st_value' as st_value,'$InvoiceCode' as InvoiceCode,'$amount' as amount,'$my_interest' as my_interest,
	     '$excess_amount' as excess_amount,'$pending_bal' as pending_bal,'$st_per' as st_per,'$int_rate' as int_rate,'$int_period' as int_period,'$month_amount' as month_amount,
	      '$int_amount' as int_amount ,'$sub_total' as sub_total from bmwregistration r, billing_schema_view bs,
	     category_data_entity c, division_data_entity d
	     where r.occu_schema_id = bs.billing_schema_id
	      and r.occu_category = c.cat_id
	      and r.occu_division = d.div_id
	      and d.direct_billing = 'Y'
	      and occupier_id='$occupier_id' ;");

		$temp['records'] = $query->result();
		if (!empty($temp['records'])) {
			foreach ($temp['records'] as $row) {
				$occupier_id = $row->occupier_id;
				$from_date = $row->from_date;
				$to_date = $row->to_date;
				$invdate = $row->invdate;
				$InvoiceCode = $row->InvoiceCode;
				$beds_count = $row->beds_count;
				$st_value = $row->st_value;
				$amount = $row->amount;
				$per_day = $row->per_day;
				$assure_wt = $row->asswt;
				$excess_wt = $row->exwt;
				$excess_amt = $row->excess_amount;
				$interest = $row->my_interest;
				$c_weight = $row->c_weight;
				$excess_rate = $row->excess_rate;
				$pending_bal = $row->pending_bal;
				$st_per = $row->st_per;
				$int_period = $row->int_period;
				$int_rate = $row->int_rate;
				$month_amount = $row->month_amount;
				$sub_total = $row->sub_total;
			}
		}

		$this->invoices_model->add_record_invoice_master_excess_wt(
			$occupier_id,
			$from_date,
			$to_date,
			$invdate,
			$InvoiceCode,
			$beds_count,
			$bed_rate,
			$per_day,
			$assure_wt,
			$excess_wt,
			$c_weight,
			$st_value,
			$excess_rate,
			$excess_amt,
			$interest,
			$amount,
			$pending_bal,
			$page_name,
			$st_per,
			$int_rate,
			$int_period,
			$month_amount,
			$int_amount,
			$sub_total,
			'',
			'',
			'$podate',
			'$podate'
		);

		return $value;
	}

	function generate_covid_wt_invoice($value)
	{
		date_default_timezone_set('Asia/Kolkata');
		$t_date = date('Y-m-d', strtotime($this->input->post('todate')));
		$f_date = date('Y-m-d', strtotime($this->input->post('from')));
		$invdate = $this->input->post('invoice_date');
		$vtime = $this->input->post('vtime');
		$page = $this->input->post('page');
		$this->load->helper('log_page');
		$page_name = get_page_name($page);

		$invoice_type = 'CD';

		$vals = explode("|", $value, 14);
		$custcode = $vals[0];
		$amount = $vals[1];
		$beds_count = $vals[2];
		$weight = $vals[3];
		$rate = $vals[4];
		$covid_charges = $vals[5];
		$transport_amt = $vals[6];
		$occupier_id = $vals[7];
		$sgst_percentage = $vals[8];
		$cgst_percentage = $vals[9];
		$sgst_amount = $vals[10];
		$cgst_amount = $vals[11];
		$st_per = $vals[12];
		$st_value = $vals[13];

		$sub_total = $covid_charges + $transport_amt;

		$this->load->helpers('user');
		$from_date = get_fin_year_from_date();
		$to_date = get_fin_year_to_date();
		$this->load->helpers('menu');
		$company_code = get_company_code();
		$code_prifix = $company_code . "/S/" . date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/" . "CD/";
		$this->load->model('accounts/Debit_note');
		$num = ($this->Debit_note->get_account_code_count($code_prifix, 'S')) + 1;
		$digit = sprintf("%1$05d", $num);
		$InvoiceCode = $code_prifix . $digit;

		//////////////////////////////////
		$inv_date = date('Y-m-d', strtotime($invdate));
		$uid = $this->session->userdata('user_id');

		if ($inv_date != '1970-01-01' || $inv_date != 'NULL' || $inv_date != '0000-00-00' || $inv_date != '') {

			$data = array(
				'InvoiceCode' => $InvoiceCode,
				'occupier_id' => $occupier_id,
				'InvoiceDate' => $inv_date,
				'FromDate' => $f_date,
				'ToDate' => $t_date,
				'SubTotal' => $sub_total,
				'ServiceTaxPer' => $st_per,
				'ServiceTaxRs' => $st_value,
				'BedStrength' => $beds_count,
				'TotalWtRecd' => $weight,
				'ExcessRate' => $rate,
				'ExcessAmt' => $covid_charges,
				'invoice_type' => $invoice_type,
				'Transport' => $transport_amt,

				'GrandTotal' => $amount,

				'cgst_percentage' => $cgst_percentage,
				'cgst_amount' => $cgst_amount,
				'sgst_percentage' => $sgst_percentage,
				'sgst_amount' => $sgst_amount,
				'created_by' => $uid,
				'created_date' => date('Y-m-d'),
			);
			$this->db->insert('invoice_master', $data);
			$insert_id = $this->db->insert_id();

			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 1, $page_name[1], 'invoice_master', 'InvoiceID', $insert_id);

			$this->load->model('accounts/debit_note');
			$occ_ledger_id = $this->debit_note->get_customer_account_id_for_invoice($occupier_id);

			//Invoice entry Dr to customer & Cr to Item Ledger
			// debit entry
			$data = array(
				'voucher_code' => $InvoiceCode,
				'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
				'voucher_type' => 'S',
				'occupier_id' => $occupier_id,
				'account_id' => $occ_ledger_id,
				'amount' => $sub_total,
				'drcr_type' => 'dr',
				'trans_id' => $insert_id,
				'narration' => 'Covid weight invoice generated',
				'trans_type' => 'S',
				'recordCreatedBy' => $this->session->userdata('user_id')
			);
			$this->db->insert('voucher_transaction', $data);

			// credit entry
			$this->load->model('accounts/debit_note');
			$account_id1 = $this->debit_note->get_account_id_using_name('BMW Disposal Service');

			$data1 = array(
				'voucher_code' => $InvoiceCode,
				'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
				'voucher_type' => '',
				'occupier_id' => $occupier_id,
				'account_id' => $account_id1,
				'amount' => $sub_total,
				'drcr_type' => 'cr',
				'trans_id' => $insert_id,
				'narration' => 'Covid weight invoice generated',
				'trans_type' => 'S',
				'recordCreatedBy' => $this->session->userdata('user_id')
			);
			$this->db->insert('voucher_transaction', $data1);

			if ($cgst_amount > 0) {
				//////////////  CGST Dr customer Cr CGST ledger//////////////////
				$this->load->model('accounts/Debit_note');
				$CGST_account_id = $this->Debit_note->get_account_id_using_name('Sales CGST');
				// credit entry
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'Sales CGST',  /// GST stands for GST
					'occupier_id' => $occupier_id,
					'account_id' => $CGST_account_id,
					'amount' => $cgst_amount,
					'drcr_type' => 'cr',
					'narration' => 'Sales CGST CD wt invoice generated',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $insert_id,
					'trans_type' => 'Sales GST',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);


				// debit entry
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'Sales CGST',
					'occupier_id' => $occupier_id,
					'account_id' => $occ_ledger_id,
					'amount' => $cgst_amount,
					'drcr_type' => 'dr',
					'narration' => 'Sales CGST DC wt invoice generated',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $insert_id,
					'trans_type' => 'Sales GST',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);
			}

			if ($sgst_amount > 0) {
				//////////////  SGST Dr customer Cr SGST ledger//////////////////
				$this->load->model('accounts/Debit_note');
				$SGST_account_id = $this->Debit_note->get_account_id_using_name('Sales SGST');
				// credit entry
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'Sales SGST',  /// GST stands for GST
					'occupier_id' => $occupier_id,
					'account_id' => $SGST_account_id,
					'amount' => $sgst_amount,
					'drcr_type' => 'cr',
					'narration' => 'Sales SGST CD wt invoice generated',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $insert_id,
					'trans_type' => 'Sales GST',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);

				// debit entry
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'Sales SGST',
					'occupier_id' => $occupier_id,
					'account_id' => $occ_ledger_id,
					'amount' => $sgst_amount,
					'drcr_type' => 'dr',
					'narration' => 'Sales SGST CD wt invoice generated',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $insert_id,
					'trans_type' => 'Sales GST',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);
			}
		} // main if end
		return $value;
	}


	function generate_invoice_trasportation_records($value)
	{
		$to_date = $this->input->post('todate');
		//$from_date = $this->input->post('frdate');
		$invdate = $this->input->post('invoice_date');
		$page = $this->input->post('page');
		$this->load->helper('log_page');
		$page_name = get_page_name($page);
		$invoice_type = 'TR';
		$vals = explode("|", $value, 16);
		$custcode = $vals[0];
		$amount = $vals[1];
		$st_per = $vals[2];
		$st_value = $vals[3];
		$bed_rate = $vals[4];
		$beds_count = $vals[5];
		$occupier_id = $vals[6];
		$sub_total = $vals[7];
		$transport = $vals[8];
		$pending_bal = $vals[9];
		$sgst_percentage = $vals[11];
		$cgst_percentage = $vals[12];
		$sgst_amount = $vals[13];
		$cgst_amount = $vals[14];

		$fromdate = $vals[10];
		$todate = $vals[15];
		$from_date = date('Y-m-d', strtotime($fromdate));
		$to_date = date('Y-m-d', strtotime($todate));

		$this->load->helpers('user');
		$f_date = get_fin_year_from_date();
		$t_date = get_fin_year_to_date();
		$this->load->helpers('menu');
		$company_code = get_company_code();
		$code_prifix = $company_code . "/S/" . date('y', strtotime($f_date)) . "-" . date('y', strtotime($t_date)) . "/" . "TR/";
		$this->load->model('accounts/Debit_note');
		$num = ($this->Debit_note->get_account_code_count($code_prifix, 'S')) + 1;
		$digit = sprintf("%1$05d", $num);
		$InvoiceCode = $code_prifix . $digit;

		$query = $this->db->query("select cust_code,occu_name,'$fromdate' as from_date,'$to_date' as to_date,
		'$invdate' as invdate,occupier_id,'$st_value' as st_value,
		'$InvoiceCode' as InvoiceCode,'$amount' as amount,transport,
		 '$bed_rate' as bed_rate ,'$beds_count' as beds_count,
		 '$transport' as transport,'$sub_total' as sub_total,'$pending_bal' as pending_bal,'$st_per' as st_per
			from bmwregistration r,category_data_entity c,
			division_data_entity d,billing_schema_view bs
	 		where r.occu_category = c.cat_id
		  and r.occu_schema_id = bs.billing_schema_id
	      and r.occu_division = d.div_id
	      and occupier_id='$occupier_id' ");

		$temp['records'] = $query->result();
		if (!empty($temp['records'])) {
			foreach ($temp['records'] as $row) {
				$occupier_id = $row->occupier_id;
				$from_date = $from_date;
				$to_date = $to_date;
				$invdate = $row->invdate;
				$InvoiceCode = $row->InvoiceCode;
				$beds_count = $row->beds_count;
				$st_value = $row->st_value;
				$transport = $transport;
				$sub_total = $row->sub_total;
				$amount = $row->amount;
				$pending_bal = $row->pending_bal;
				$st_per = $row->st_per;
			}
		}
		$this->invoices_model->add_record_invoice_master(
			$occupier_id,
			$from_date,
			$to_date,
			$invdate,
			$InvoiceCode,
			$beds_count,
			$bed_rate,
			$st_per,
			$st_value,
			'',
			'',
			$sub_total,
			$amount,
			$transport,
			$pending_bal,
			$page_name,
			'',
			$sgst_percentage,
			$cgst_percentage,
			$sgst_amount,
			$cgst_amount,
			'',
			'',
			$invoice_type
		);
		return $value;
	}


	function get_direct_occupier_excess_weight_invoice($from_date, $to_date, $type)
	{
		$divi = $this->input->post('division_id');
		$occu_schema_id = $this->input->post('occu_schema_id');
		$category = $this->input->post('category_id');
		$divicondition = "";
		$categorycondition = "";

		if ($type == 0) {
			$covidCondition = "SUM(CASE WHEN (CreatedByID=0 OR CreatedByID is null) THEN Weight ELSE 0 END)AS  weight";
			$inv_type = "invoice_type='EX'";
		} else {
			$covidCondition = "sum(CASE WHEN CreatedByID=9 then Weight else 0 end)as weight";
			$inv_type = "invoice_type='CD'";
		}
		if ($divi != "")
			$divicondition = "and r.occu_division  = $divi";
		else
			$divicondition = "";
		$categorycondition = "";
		if ($category != "")
			$categorycondition = "and r.occu_schema_id = $category";
		else
			$categorycondition = "";


		$query = $this->db->query("select three.interest_chargable,three.tax_applicable,three.discount_applicable,three.billing_bedwise,coalesce(five.gen_count,0) as gen_count,one.occupier_id,one.cust_code, one.occu_name,one.occu_schema_id, one.charge_beds,
		 one.occu_registration,one.occu_category,two.weight,IFNULL(four.beds,one.beds_count) as beds_count,
		 three.bed_rate,three.excess_rate, three.assure_wt,three.per_day,three.billing_schema_id from
		 (select cust_code,occupier_id,name,occu_schema_id,category_name,
		 occu_name,occu_registration,occu_category,beds_count,charge_beds
		 from
		 bmwregistration r,division_data_entity d,category_data_entity c
		 where r.occu_category = c.cat_id
		 and r.occu_division = d.div_id
		 and (r.is_closed='NO' OR (r.is_closed='YES' and r.occu_closure_date >'$from_date'))
		 $categorycondition
		 $divicondition
		 group by cust_code) as one
		 LEFT JOIN (select occupier_id, $covidCondition
		 from daily_waste_collection
		 where CollectionDate >= '$from_date'
		 and CollectionDate <= '$to_date'
		 group by occupier_id)
		 as two on (one.occupier_id=two.occupier_id)
		 LEFT JOIN (select b1.updated_date,b1.billing_schema_id,schema_name,monthly_charges,transport,bed_rate,excess_rate,billing_bedwise,assure_wt,per_day,assured_rate_type,tax_applicable,discount_applicable,interest_chargable from (select updated_date,billing_schema_id,schema_name,monthly_charges,transport,bed_rate,excess_rate,billing_bedwise,assure_wt,per_day,assured_rate_type,tax_applicable,discount_applicable,interest_chargable from billing_schema where updated_date<='$to_date') as b1 JOIN (select max(updated_date) as last_date, billing_schema_id from billing_schema where updated_date<='$to_date' group by billing_schema_id ) as b2 on ( b1.updated_date=b2.last_date and b1.billing_schema_id=b2.billing_schema_id)) as three on (one.occu_schema_id=three.billing_schema_id)
         LEFT JOIN (select b1.occu_id,beds from (select occu_id,beds,date from occupier_bed_data_entity where date<='$to_date') as b1 JOIN (select max(date) as last_date, occu_id from  occupier_bed_data_entity where date<='$to_date' group by occu_id ) as b2 on ( b1.date=b2.last_date and b1.occu_id=b2.occu_id)) as four on (one.occupier_id=four.occu_id)
         LEFT JOIN
		  (select occupier_id, count(*) as gen_count from invoice_master where ((date(ToDate) between '$from_date' and '$to_date')
		  OR (date(FromDate) between '$from_date' and '$to_date')) and $inv_type and IsCancelled=0
		  group by occupier_id) as five on (one.occupier_id=five.occupier_id)
		   order by one.cust_code");

		return $query->result();
	}

	function get_direct_occupier_monthy_invoice($from_date, $to_date)
	{

		$divi = $this->input->post('division_id');
		$occu_schema_id = $this->input->post('occu_schema_id');
		$category = $this->input->post('category_id');
		$divicondition = "";
		$categorycondition = "";


		if ($divi != "")
			$divicondition = "and r.occu_division  = $divi";
		else
			$divicondition = "";
		$categorycondition = "";
		if ($category != "")
			$categorycondition = "and r.occu_schema_id = $category";
		else
			$categorycondition = "";


		$query = $this->db->query("select one.IsCancelled, three.bill_red_bags,one.occu_division,if(three.bill_red_bags='N',coalesce(six.rweight,0),0) as diffweight ,six.rweight,coalesce(five.gen_count,0) as gen_count,one.ledger_id,one.occupier_id,one.cust_code, one.occu_name,one.occu_schema_id,
		 one.occu_registration,one.occu_category,two.weight,IFNULL(four.beds,one.beds_count) as beds_count,
		 three.bed_rate as bed_rate,three.excess_rate, three.assure_wt,three.per_day,three.monthly_charges from
		 (select ledger_id,cust_code,occupier_id,name,occu_schema_id,category_name,
		 occu_name,occu_registration,occu_category,occu_division,beds_count,div_id, IsCancelled
		 from
		 bmwregistration r,division_data_entity d,category_data_entity c ,billing_schema bs
		 where r.occu_category = c.cat_id
		 and r.occu_division = d.div_id
		 and r.occu_schema_id=bs.billing_schema_id
		 and bs.billing_freq=0
		 and (r.is_closed='NO' OR (r.is_closed='YES' and r.occu_closure_date >'$from_date'))
		 $categorycondition
		 $divicondition
		 and d.direct_billing = 'Y'
		 group by cust_code) as one
		 LEFT JOIN (select CustomerID,sum(Weight) as weight
		 from daily_waste_collection
		 where CollectionDate >= '$from_date'
		 and CollectionDate <= '$to_date'
		 group by CustomerID)
		 as two on (one.occupier_id=two.CustomerID)
		 left join (select * from (select updated_date,billing_schema_id,
		 schema_name,monthly_charges,
		 transport,bed_rate,excess_rate,
		 assure_wt,per_day,bill_red_bags from billing_schema
		 where updated_date <= '$to_date'
		 and billing_freq=0
		 order by updated_date desc) temp group by billing_schema_id) as three on
		 (one.occu_schema_id=three.billing_schema_id ) LEFT JOIN (select occu_id, beds from
          (select * from occupier_bed_data_entity where date <= '$to_date' order by date desc)
          temp group by occu_id) as four on (one.occupier_id=four.occu_id) LEFT JOIN
		  (select CustomerID, count(*) as gen_count from invoice_master where ((date(ToDate) between '$from_date' and '$to_date')
		  OR (date(FromDate) between '$from_date' and '$to_date')) and InvoiceCode like '%EX%'
		  group by CustomerID) as five on (one.occupier_id=five.CustomerID) left join (select customerid,CollectionDate, sum(weight) as rweight, count(*) as rcount
		from daily_waste_collection
		where CollectionDate between '$from_date' and '$to_date'
		and barcode like '______R%' group by CustomerID) as six on (one.occupier_id=six.customerid)
	  group by one.cust_code order by one.cust_code;");

		return $query->result();
		// used eralier left join (select * from (select coalesce(y.custom_rate,0) as custom_rate, x.occupier_id from (select distinct occupier_id, billing_schema_trans_id, occu_schema_id from bmwregistration r, billing_schema b where r.occu_schema_id=b.billing_schema_id) as x LEFT JOIN (select bed_rate as custom_rate, o.occupier_id from billing_schema b, occu_billingschema o where b.billing_schema_trans_id=o.billing_schema_id) as y on (x.occupier_id=y.occupier_id)) as z) as seven on (seven.occupier_id=one.occupier_id)
	}

	function get_serviec_tax()
	{
		$query = $this->db->query(" select service_tax from service_tax_data_entity order by applicable_date desc;");
		return $query->row('service_tax');
	}


	function get_direct_occupier_transport_invoice($from_date, $to_date)
	{
		$invoice_date = date('Y-m-d', strtotime($this->input->post('from')));
		//$to_date=$this->input->post('to_date');
		$divi = $this->input->post('division_id');
		$category = $this->input->post('category_id');
		$divicondition = "";
		$categorycondition = "";
		$checked_date = date('Y-m-t', strtotime($from_date));

		if ($divi != "")
			$divicondition = "and r.occu_division  = $divi";
		if ($category != "")
			$categorycondition = "and r.occu_schema_id = $category";

		$query = $this->db->query("select two.tax_applicable,coalesce(five.gen_count,0) as gen_count,one.ledger_id,one.occupier_id,one.cust_code,one.occu_name,one.occu_registration, one.occu_schema_id,
		two.transport,two.monthly_charges,two.bed_rate,one.beds_count, one.occu_category
		from (select ledger_id,cust_code,occupier_id,occu_name, occu_registration,occu_category,
		occu_schema_id,beds_count from bmwregistration r,billing_schema_view bs,
		division_data_entity d where r.occu_schema_id = bs.billing_schema_id
		and r.occu_division=d.div_id
		and (r.is_closed='NO' OR (r.is_closed='YES' and r.occu_closure_date >'$from_date'))
		$categorycondition
		$divicondition
		group by occupier_id having max(updated_date)) as one
		LEFT JOIN (select b1.updated_date,b1.billing_schema_id,schema_name,monthly_charges,transport,bed_rate,excess_rate,billing_bedwise,assure_wt,per_day,assured_rate_type,tax_applicable,discount_applicable from (select updated_date,billing_schema_id,schema_name,monthly_charges,transport,bed_rate,excess_rate,billing_bedwise,assure_wt,per_day,assured_rate_type,tax_applicable,discount_applicable from billing_schema where updated_date<='$invoice_date') as b1 JOIN (select max(updated_date) as last_date, billing_schema_id from billing_schema group by billing_schema_id ) as b2 on ( b1.updated_date=b2.last_date and b1.billing_schema_id=b2.billing_schema_id)) as two on (one.occu_schema_id=two.billing_schema_id)
		LEFT JOIN (select occupier_id, count(*) as gen_count from invoice_master where ((date(ToDate) between '$from_date' and '$to_date')
		  OR ('$from_date' between date(FromDate) and date(ToDate))) and InvoiceCode like '%TR%' and invoice_type='TR' and IsCancelled=0
		  group by occupier_id) as five on (one.occupier_id=five.occupier_id)
		   order by one.cust_code;");
		return $query->result();
	}




	//pmc excess weight invoice

	function get_pmc_occupier_excess_weight_invoice($from_date, $to_date)
	{
		$divi = $this->input->post('division_id');
		$category = $this->input->post('category_id');
		$occu_schema_id = $this->input->post('occu_schema_id');
		$divicondition = "";
		if ($divi != "")
			$divicondition = "and r.occu_division = $divi";
		else
			$divicondition = "";
		$categorycondition = "";
		if ($category != "")
			$categorycondition = "and r.occu_schema_id = $category";
		else
			$categorycondition = "";

		/*	$query=$this->db->query("select coalesce(five.gen_count,0) as gen_count,one.ledger_id,one.cust_code,one.occupier_id,one.occu_name,one.occu_registration, coalesce(two.weight,0) as weight,one.excess_rate,one.assure_wt ,one.bed_rate,one.occu_category,one.beds_count,one.per_day from (select ledger_id,cust_code,occupier_id,occu_name,occu_registration,excess_rate,assure_wt ,bed_rate,occu_category,beds_count,per_day from bmwregistration r, billing_schema_view bs, division_data_entity d,category_data_entity c where r.occu_schema_id = bs.billing_schema_id and r.occu_category = c.cat_id and r.occu_division = d.div_id and d.direct_billing = 'N' and r.occu_registration<= '$from_date'
			and (r.is_closed='NO' OR (r.is_closed='YES' and r.occu_closure_date >'$from_date'))
			$divicondition $categorycondition and (cust_code LIKE '%NH00%' or cust_code LIKE '%BB00%' or cust_code LIKE '%PL00%' or cust_code LIKE '%DP00%') group by cust_code) as one LEFT JOIN (select sum(weight) as weight,CustomerID from daily_waste_collection dw, bmwregistration r where r.occupier_id=dw.CustomerID and CollectionDate between '$from_date' and '$to_date' group by dw.CustomerID) as two on (one.occupier_id=two.CustomerID) left join (select CustomerID, count(*) as gen_count from invoice_master where ((date(ToDate) between '$from_date' and '$to_date') OR (date(FromDate) between '$from_date' and '$to_date')) and InvoiceCode like '%EX%' group by CustomerID) as five on (one.occupier_id=five.CustomerID) order by one.cust_code;");
		*/
		$query = $this->db->query("select IFNULL(four.beds,one.beds_count) as beds_count,coalesce(five.gen_count,0) as gen_count,one.ledger_id,one.occupier_id,one.cust_code, one.occu_name,one.occu_schema_id,
		 one.occu_registration,one.occu_category,two.weight,
		 three.bed_rate,three.excess_rate, three.assure_wt,three.per_day from
		 (select ledger_id,cust_code,occupier_id,name,occu_schema_id,category_name,
		 occu_name,occu_registration,occu_category,beds_count
		 from
		 bmwregistration r,division_data_entity d,category_data_entity c
		 where r.occu_category = c.cat_id
		 and r.occu_division = d.div_id
		 and (r.is_closed='NO' OR (r.is_closed='YES' and r.occu_closure_date >'$from_date'))
		 $categorycondition
		 $divicondition
		 and d.direct_billing = 'N'
		 group by cust_code) as one
		 LEFT JOIN (select CustomerID,sum(Weight) as weight
		 from daily_waste_collection
		 where CollectionDate >= '$from_date'
		 and CollectionDate <= '$to_date'
		 group by CustomerID)
		 as two on (one.occupier_id=two.CustomerID)
		 left join (select * from (select updated_date,billing_schema_id,
		 schema_name,monthly_charges,
		 transport,bed_rate,excess_rate,
		 assure_wt,per_day from billing_schema
		 where updated_date <= '$to_date'
		 order by updated_date desc) temp group by billing_schema_id) as three on
		 (one.occu_schema_id=three.billing_schema_id )  LEFT JOIN (select occu_id, beds from
          (select * from occupier_bed_data_entity where date <= '$to_date' order by date desc)
          temp group by occu_id) as four on (one.occupier_id=four.occu_id)  LEFT JOIN
		  (select CustomerID, count(*) as gen_count from invoice_master where ((date(ToDate) between '$from_date' and '$to_date')
		  OR (date(FromDate) between '$from_date' and '$to_date')) and InvoiceCode like '%EX%'
		  group by CustomerID) as five on (one.occupier_id=five.CustomerID)
		   order by one.cust_code;");


		return $query->result();
	}


	function get_occupier_print_excess_wt_invoice($from_date, $to_date, $type)
	{
		$divi = $this->input->post('division_id');
		$category = $this->input->post('category_id');
		$occupier_id = $this->input->post('occupier_id');
		$divicondition = "";
		$categorycondition = "";
		$occupiercondition = '';

		if ($divi != "")
			$divicondition = "and r.occu_division = $divi";

		if ($category != "")
			$categorycondition = "and r.occu_category = $category";

		if ($occupier_id != "")
			$occupiercondition = "and r.occupier_id=$occupier_id";

		if ($type == 0) {
			$covidCondition = "and invoicecode like '%EX%'";
		} else {
			$covidCondition = "and invoicecode like '%CD%'";
		}
		$corpoation = $this->session->userdata('corporation');
		if ($corpoation == 0) {
			$citycondition = "";
		} else {
			$citycondition = "and r.occu_area in($corpoation)";
		}

		$query = $this->db->query("select  coalesce(e_history_id,0) as history_id, coalesce(m_id,0) as message_id, one.* from (select IsCancelled,InvoiceID,cust_code,occu_name, occu_email, occu_mobile, FromDate,ToDate, InvoiceDate,InvoiceCode,GrandTotal from invoice_master i,bmwregistration r where r.occupier_id=i.occupier_id
		  $covidCondition and InvoiceDate>='$from_date' and InvoiceDate<='$to_date' $divicondition $categorycondition	$occupiercondition $citycondition order by cust_code)as one left join
        (select e_history_id, occupier_id,invoice_no from email_history group by invoice_no) as two on (one.InvoiceCode=two.invoice_no)
        left join( select m_id,invoice_no,occupier_id from message_history group by invoice_no) as three on (one.InvoiceCode=three.invoice_no) ;");
		return $query->result();
	}

	function get_direct_occupier_print_transport_invoice()
	{
		$to_date = date('Y-m-d', strtotime($this->input->post('to_date')));
		$from_date = date('Y-m-d', strtotime($this->input->post('from_date')));
		$divi = $this->input->post('division_id');
		$occupier_id = $this->input->post('occupier_id');

		$divicondition = "";
		$occupiercondition = "";
		if ($divi != "")
			$divicondition = "and r.occu_division = $divi";

		if ($occupier_id != "")
			$occupiercondition = "and r.occupier_id=$occupier_id";

		$corpoation = $this->session->userdata('corporation');
		if ($corpoation == 0) {
			$citycondition = "";
		} else {
			$citycondition = "and r.occu_area in($corpoation)";
		}

		$query = $this->db->query("select IsCancelled, InvoiceID,cust_code,occu_name, occu_email, FromDate,ToDate,InvoiceDate,InvoiceCode,GrandTotal from
		invoice_master i,bmwregistration r  where r.occupier_id=i.occupier_id and date(InvoiceDate)>='$from_date'
		and date(InvoiceDate)<='$to_date' and InvoiceCode like '%TR%' $divicondition $occupiercondition $citycondition");

		return $query->result();
	}




	function get_individual_invoice($inv_date)
	{
		$invoice_code = $this->input->post('invoice_id');


		$query = $this->db->query(" select occupier_id,occu_category,cust_code,cust_no,occu_name,date(FromDate) as FromDate, date(ToDate) as ToDate,date(InvoiceDate) as InvoiceDate,
    	 							InvoiceCode,GrandTotal,AssuWtAmount,AssuredRate,ServiceTaxPer,ServiceTaxRs,Interest,InterestPer,TotalAssuredWeight,TotalWtRecd,
    	 							ExcessWeightRecd,ExcessRate,ExcessAmt,BedStrength,SubTotal,AssuWtBedDay,category_id,division_id,
    	 							b.monthly_charges,b.bed_rate,b.per_day,b.assure_wt,b.excess_rate,b.transport
    	 							 from invoice_master i,bmwregistration r ,billing_schema b where r.occupier_id=i.CustomerID and
    	 							r.occu_schema_id=b.billing_schema_id and InvoiceCode='$invoice_code' and b.updated_date <='$inv_date' order by updated_date desc limit 1;");
		$query1 = $query->result();
		if (empty($query1)) {
			$query = $this->db->query("select occupier_id,occu_category,cust_code,cust_no,occu_name,date(FromDate) as FromDate, date(ToDate) as ToDate,date(InvoiceDate) as InvoiceDate,
                                    InvoiceCode,GrandTotal,AssuWtAmount,AssuredRate,ServiceTaxPer,ServiceTaxRs,Interest,InterestPer,TotalAssuredWeight,TotalWtRecd,
                                    ExcessWeightRecd,ExcessRate,ExcessAmt,BedStrength,SubTotal,AssuWtBedDay,BedRate as bed_rate,transport from invoice_master im, bmwregistration r where r.occupier_id = im.customerid and invoicecode='$invoice_code';");
		}

		return $query->result();
	}

	function get_invoice()
	{
		$invoice_code = $this->input->post('invoice_id');
		$query = $this->db->query("select from invoice_master where invoicecode='$invoice_code';");
		return $query->result();
	}
	function get_invoice_code_for_individual_invoice()
	{
		$invoice_code = $this->input->post('invoice_id');
		$query = $this->db->query(" select InvoiceID,InvoiceCode from invoice_master;");

		return $query->result();
	}
	function get_invoice_date($invoice_code)
	{
		$query = $this->db->query("select date(invoicedate) as inv_date from invoice_master where invoicecode='$invoice_code';");
		return $query->row('inv_date');
	}
	function get_invoie_view($occupier_id)
	{
		$query = $this->db->query("select billing_freq,excess_wt,billing_bedwise,occu_category,updated_date from billing_schema bs , bmwregistration r where r.occu_schema_id=bs.billing_schema_id and r.occupier_id='$occupier_id' order by updated_date desc limit 1;");
		return $query->result();
	}
	/* strat of pmc owned model*/
	function get_pmc_owned_schema()
	{

		$query = $this->db->query("select schema_name,billing_schema_id from billing_schema where division_id=32 group by schema_name;");
		return $query->result();
	}

	function get_billing_frequency_on_schema()
	{
		$id = $this->input->post('category_id');
		$query = $this->db->query("select billing_freq from billing_schema where billing_schema_id='$id' order by updated_date desc limit 1");
		return $query->row('billing_freq');
	}


	function get_occu_invoice_records()
	{
		$id = $this->input->post('invoice_id');
		$query = $this->db->query("select  i.InvoiceID, i.FinancialInvID, i.InvoiceCode, i.occupier_id, i.InvoiceDate, i.FromDate, i.ToDate, i.SubTotal,i.GrandTotal from invoice_master i  where InvoiceID = '$id'");
		return $query->result();
	}


	function get_individual_invoices()
	{

		$id = $this->uri->segment('3');
		$query = $this->db->query("select i.*, r.*, b.* from invoice_master i,bmwregistration r ,billing_schema b
			where r.occupier_id=i.occupier_id and r.occu_schema_id=b.billing_schema_id and InvoiceID='$id' order by invoiceid desc limit 1");

		return $query->result();
	}

	function get_occu_invoice_records_by_id()
	{
		$id = $this->uri->segment('3');
		$query = $this->db->query("select i.*, r.*, b.* from invoice_master i,bmwregistration r ,billing_schema b
			where r.occupier_id=i.occupier_id and r.occu_schema_id=b.billing_schema_id and InvoiceID='$id' order by invoiceid desc limit 1");

		return $query->result();
	}

	function update_invoice()
	{
		$invoice_id = $this->input->post('invoice_id');
		$amount = $this->input->post('amount');

		$query = $this->db->query("update invoice_master set GrandTotal='$amount' where InvoiceID='$invoice_id'");

		$query = $this->db->query("update voucher_transaction set amount='$amount' where trans_id='$invoice_id'");

		return $invoice_id;
	}

	//*-----------------------------individual invoice Start------------------------------------------*//

	function get_individual_invoice_details($from_date, $to_date) //used yearly invoice
	{
		$inv_date = date('Y-m-d', strtotime($this->input->post('from')));
		$occupier_id = $this->input->post('occupier_id');

		// $query = $this->db->query("select one.charge_beds,two.bed_rate_type,two.tax_applicable,two.discount_applicable,coalesce(five.gen_count,0) as gen_count, one.ledger_id,one.occupier_id,one.cust_code,one.occu_name,one.occu_registration,
		//   one.occu_schema_id,IFNULL(four.beds,one.beds_count) as beds_count,two.bed_rate,two.monthly_charges as assured_rate,two.per_day,two.assure_wt,two.assured_rate_type,
		//   one.occu_category, one.occu_division, two.billing_bedwise,leave_month,leave_days,billing_schema_id from
		//   (select charge_beds,ledger_id,cust_code,occupier_id,occu_name, occu_registration,
		//   beds_count,occu_category, occu_division, occu_schema_id,leave_month,leave_days
		//   from bmwregistration r,category_data_entity c,
		//   division_data_entity d where r.occupier_id='$occupier_id' and
		//   r.occu_category = c.cat_id
		//   and r.occu_division = d.div_id
		//   and (is_closed=0) and occu_registration <= '$inv_date' order by cust_code) as one
		//   LEFT JOIN (select bed_rate_type,b1.updated_date,b1.billing_schema_id,schema_name,monthly_charges,transport,bed_rate,excess_rate,billing_bedwise,assure_wt,per_day,assured_rate_type,tax_applicable,discount_applicable from (select bed_rate_type,updated_date,billing_schema_id,schema_name,monthly_charges,transport,bed_rate,excess_rate,billing_bedwise,assure_wt,per_day,assured_rate_type,tax_applicable,discount_applicable from billing_schema where updated_date<='$inv_date') as b1 JOIN (select max(updated_date) as last_date, billing_schema_id from billing_schema where updated_date<='$inv_date' group by billing_schema_id ) as b2 on ( b1.updated_date=b2.last_date and b1.billing_schema_id=b2.billing_schema_id)) as two on (one.occu_schema_id=two.billing_schema_id)
		//   LEFT JOIN (select b1.occu_id,beds from (select occu_id,beds,date from occupier_bed_data_entity where date<='$to_date') as b1 JOIN (select max(date) as last_date, occu_id from  occupier_bed_data_entity where date<='$to_date' group by occu_id ) as b2 on ( b1.date=b2.last_date and b1.occu_id=b2.occu_id)) as four on (one.occupier_id=four.occu_id)
		//   LEFT JOIN (select occupier_id, count(*) as gen_count from invoice_master where status='G' and IsCancelled=0 and ((date(ToDate) between '$from_date' and '$to_date')
		//   OR (date(FromDate) between '$from_date' and '$to_date')) and ((invoice_type like '%Y%') OR (invoice_type like '%M%')) group by invoicecode) as five on (one.occupier_id=five.occupier_id)
		//    group by one.occupier_id order by one.cust_code");

		$query = $this->db->query("select one.charge_beds,two.bed_rate_type,two.tax_applicable,two.discount_applicable,coalesce(five.gen_count,0) as gen_count, one.ledger_id,one.occupier_id,one.cust_code,one.occu_name,one.occu_registration,
		   one.occu_schema_id,IFNULL(four.beds,one.beds_count) as beds_count,two.bed_rate,two.monthly_charges as assured_rate,two.per_day,two.assure_wt,two.assured_rate_type,
		   one.occu_category, one.occu_division,one.TaxCategory, two.billing_bedwise,leave_month,leave_days,billing_schema_id from
		   (select charge_beds,ledger_id,cust_code,r.occupier_id,occu_name, occu_registration,
		   beds_count,occu_category, occu_division, occu_schema_id,leave_month,leave_days,e.TaxCategory
		   from bmwregistration r,category_data_entity c,
		   division_data_entity d,occupier_extra_details e where r.occupier_id='$occupier_id' and
		   r.occu_category = c.cat_id
		   and r.occu_division = d.div_id
		 and r.occupier_id=e.occupier_id and occu_registration <= '$inv_date' order by cust_code) as one
		   LEFT JOIN (select bed_rate_type,b1.updated_date,b1.billing_schema_id,schema_name,monthly_charges,transport,bed_rate,excess_rate,billing_bedwise,assure_wt,per_day,assured_rate_type,tax_applicable,discount_applicable from (select bed_rate_type,updated_date,billing_schema_id,schema_name,monthly_charges,transport,bed_rate,excess_rate,billing_bedwise,assure_wt,per_day,assured_rate_type,tax_applicable,discount_applicable from billing_schema where updated_date<='$inv_date') as b1 JOIN (select max(updated_date) as last_date, billing_schema_id from billing_schema where updated_date<='$inv_date' group by billing_schema_id ) as b2 on ( b1.updated_date=b2.last_date and b1.billing_schema_id=b2.billing_schema_id)) as two on (one.occu_schema_id=two.billing_schema_id)
		   LEFT JOIN (select b1.occu_id,beds from (select occu_id,beds,date from occupier_bed_data_entity where date<='$to_date') as b1 JOIN (select max(date) as last_date, occu_id from  occupier_bed_data_entity where date<='$to_date' group by occu_id ) as b2 on ( b1.date=b2.last_date and b1.occu_id=b2.occu_id)) as four on (one.occupier_id=four.occu_id)
		   LEFT JOIN (select occupier_id, count(*) as gen_count from invoice_master where status='G' and IsCancelled=0 and ((date(ToDate) between '$from_date' and '$to_date')
		   OR (date(FromDate) between '$from_date' and '$to_date')) and ((invoice_type like '%Y%') OR (invoice_type like '%M%')) group by invoicecode) as five on (one.occupier_id=five.occupier_id)
			group by one.occupier_id order by one.cust_code");

		return $query->result();
	}

	function get_occupier_billing_bedswise($occupier_id)
	{
		$query = $this->db->query("select billing_bedwise from bmwregistration r,billing_schema b where r.occu_schema_id=billing_schema_id and occupier_id='$occupier_id'");
		return $query->row('billing_bedwise');
	}

	function generate_individual_invoice_records($value)
	{

		$vals = explode("|", $value, 21);
		$custcode = $vals[0];
		$amount = $vals[1];
		$days = $vals[2];
		$bed_rate = $vals[3];
		$beds_count = $vals[4];
		$st_per = $vals[5];
		$st_value = $vals[6];
		$ass_wt = $vals[7];
		$per_day = $vals[8];
		$occupier_id = $vals[9];
		$sub_total = $vals[10];
		$pending_bal = $vals[11];
		$from_date = $vals[12];
		$charges = $vals[13];

		$sgst_percentage = $vals[14];
		$cgst_percentage = $vals[15];
		$sgst_amount = $vals[16];
		$cgst_amount = $vals[17];
		$discount_per = $vals[18];
		$discount = $vals[19];

		$invoice_type = 'Y';
		//$to_date = $this->input->post('todate');
		$invdate = date('Y-m-d', strtotime($this->input->post('invoice_date')));
		$page = $this->input->post('page');
		$this->load->helper('log_page');
		$page_name = get_page_name($page);


		$to_date = date('Y-m-d', strtotime($this->input->post('todate')));
		$from_date = date('Y-m-d', strtotime($this->input->post('from_date')));

		$this->load->helpers('user');
		$from_date_finyr = get_fin_year_from_date();
		$to_date_finyr = get_fin_year_to_date();

		$this->load->helpers('menu');
		$company_code = get_company_code();
		$code_prifix = $company_code . "/S/" . date('y', strtotime($from_date_finyr)) . "-" . date('y', strtotime($to_date_finyr)) . "/";
		$this->load->model('accounts/Debit_note');
		$num = ($this->Debit_note->get_account_code_count_for_yearINV($code_prifix, 'S')) + 1;
		$digit = sprintf("%1$05d", $num);
		$InvoiceCode = $code_prifix . $digit;

		$query = $this->db->query("select occupier_id,occu_name,'$from_date' as from_date,'$to_date' as to_date,
		'$invdate' as invdate,'$InvoiceCode' as InvoiceCode,'$beds_count' as beds_count,'$days' as no_of_days,'$bed_rate' as bed_rate,'$st_value' as st_value,
		'$sub_total' as sub_total ,'$amount' as amount,'$pending_bal' as pending_bal,'$st_per' as st_per,'$ass_wt' as ass_wt,'$per_day' as per_day
		from bmwregistration r,category_data_entity c,division_data_entity d,billing_schema_view bs where r.occu_category = c.cat_id
		and r.occu_schema_id = bs.billing_schema_id and r.occu_division = d.div_id 	and r.occupier_id='$occupier_id'");

		$temp['records'] = $query->result();
		if (!empty($temp['records'])) {
			foreach ($temp['records'] as $row) {
				$occupier_id = $row->occupier_id;
				$from_date = $row->from_date;
				$to_date = $row->to_date;
				$invdate = $row->invdate;
				$InvoiceCode = $row->InvoiceCode;
				$beds_count = $row->beds_count;
				$st_value = $row->st_value;
				$sub_total = $row->sub_total;
				$amount = $row->amount;
				$pending_bal = $row->pending_bal;
				$st_per = $row->st_per;
				$ass_wt = $row->ass_wt;
				$per_day = $row->per_day;
			}
		}

		$this->load->model('invoices/invoices_model');
		$this->invoices_model->add_record_invoice_master($occupier_id, $from_date, $to_date, $invdate, $InvoiceCode, $beds_count, $bed_rate, $st_per, $st_value, $per_day, $ass_wt, $sub_total, $amount, '', $pending_bal, $page_name, $charges, $sgst_percentage, $cgst_percentage, $sgst_amount, $cgst_amount, $discount_per, $discount, $invoice_type);

		return $value;
	}
	function generate_individual_invoice_rec($value)
	{

		// print_r($_POST);
		// exit;

		$invoice_type = 'Y';
		//$to_date = $this->input->post('todate');
		$page = $this->input->post('page');
		$this->load->helper('log_page');
		$page_name = get_page_name($page);
		
		$pending_bal = 0;
		$st_per = '';
		$st_value = '';
		$per_day = 0;
		$ass_wt = 0;
		$discount_per = 0;
		$occupier_id = $this->input->post('occupier_id');
		$beds_count = $this->input->post('beds_count');
		$bed_rate = $this->input->post('bed_rate');
		$days = $this->input->post('no_of_days');
		$charges = $this->input->post('charges');
		$sub_total = $this->input->post('sub_total');
		$discount = $this->input->post('discount');
		$cgst_percentage = $this->input->post('cgst_per');
		$cgst_amount = $this->input->post('cgst_amount');
		$sgst_percentage = $this->input->post('sgst_per');
		$sgst_amount = $this->input->post('sgst_amount');
		$gst_amount = $this->input->post('gst');
		$amount = $this->input->post('net_total');
		$invdate = date('Y-m-d', strtotime($this->input->post('inv_date')));
		// $invdate = date('Y-m-d', strtotime($this->input->post('invoice_date')));

		$to_date = date('Y-m-d', strtotime($this->input->post('t_date')));
		$from_date = date('Y-m-d', strtotime($this->input->post('f_date')));

		$this->load->helpers('user');
		$from_date_finyr = get_fin_year_from_date();
		$to_date_finyr = get_fin_year_to_date();

		$this->load->helpers('menu');
		$company_code = get_company_code();
		$code_prifix = $company_code . "/S/" . date('y', strtotime($from_date_finyr)) . "-" . date('y', strtotime($to_date_finyr)) . "/";
		$this->load->model('accounts/Debit_note');
		$num = ($this->Debit_note->get_account_code_count_for_yearINV($code_prifix, 'S')) + 1;
		$digit = sprintf("%1$05d", $num);
		$InvoiceCode = $code_prifix . $digit;

		$data['company_details'] = $this->get_company_records();
		foreach ($data['company_details'] as $row) {
			$unique_code = $row->state_code . $row->operator_code;
		}
		if ($unique_code == 'MH04')   // for Aurangabad
		{
			$amount = round($amount);
			$pending_bal = round($pending_bal);
			$sub_total = round($sub_total);
		}

		$page = $this->input->post('page');
		$uid = $this->session->userdata('user_id');

		//$vtime=$this->input->post('vtime');
		$vtime = date('h:i:s');
		$inv_date = date('Y-m-d', strtotime($invdate));

		if ($inv_date != '1970-01-01' || $inv_date != 'NULL' || $inv_date != '0000-00-00' || $inv_date != '') {
			$data = array(
				//'InvoiceID' => $VoucherNo,
				//'FinancialInvID' => $fininvoiceid,
				'InvoiceCode' => $InvoiceCode,
				'occupier_id' => $occupier_id,
				'InvoiceDate' => $inv_date,
				'FromDate' => $from_date,
				'ToDate' => $to_date,
				'SubTotal' => $sub_total,
				'ServiceTaxPer' => $st_per,
				'ServiceTaxRs' => $st_value,
				'BedStrength' => $beds_count,
				'BedRate' => $bed_rate,
				'AssuWtBedDay' => $per_day,
				'TotalAssuredWeight' => $ass_wt,
				'TotalWtRecd' => '',
				'ExcessWeightRecd' => '',
				'ExcessAmt' => '',
				'GrandTotal' => $amount,
				'PendingAmount' => $pending_bal,
				'charges' => $charges,
				'status' => 'G',
				'invoice_type' => $invoice_type,
				'cgst_percentage' => $cgst_percentage,
				'cgst_amount' => $cgst_amount,
				'sgst_percentage' => $sgst_percentage,
				'sgst_amount' => $sgst_amount,
				'DiscPer' => $discount_per,
				'DiscRs' => $discount,
				'created_by' => $uid,
				'created_date' => date('Y-m-d'),

			);
			$this->db->insert('invoice_master', $data);
			$insert_id = $this->db->insert_id();


			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 1, $page_name[1], 'invoice_master', 'InvoiceID', $insert_id);

			$this->load->model('accounts/debit_note');
			$occ_ledger_id = $this->debit_note->get_customer_account_id_for_invoice($occupier_id);

			//Invoice entry Dr to customer & Cr to Item Ledger
			// debit entry
			$data = array(
				'voucher_code' => $InvoiceCode,
				'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
				'voucher_type' => 'S',
				'occupier_id' => $occupier_id,
				'account_id' => $occ_ledger_id,
				'amount' => $sub_total,
				'drcr_type' => 'dr',
				'trans_id' => $insert_id,
				'narration' => 'invoice generated',
				'trans_type' => 'S',
				'recordCreatedBy' => $this->session->userdata('user_id')
			);
			$this->db->insert('voucher_transaction', $data);

			// credit entry
			$this->load->model('accounts/debit_note');
			$account_id1 = $this->debit_note->get_account_id_using_name('BMW Disposal Service');
//$final_amount = $sub_total - $discount;
$final_amount = (float)$sub_total - (float)$discount;

			$data1 = array(
				'voucher_code' => $InvoiceCode,
				'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
				'voucher_type' => '',
				'occupier_id' => $occupier_id,
				'account_id' => $account_id1,
				'amount' => $final_amount,
				'drcr_type' => 'cr',
				'trans_id' => $insert_id,
				'narration' => 'invoice generated',
				'trans_type' => 'S',
				'recordCreatedBy' => $this->session->userdata('user_id')
			);
			$this->db->insert('voucher_transaction', $data1);

			if ($discount > 0) {
				//Discount entry Cr to customer & Dr to Discount Ledger
				// debit entry
				$this->load->model('accounts/debit_note');
				$discount_account_id = $this->debit_note->get_account_id_using_name('Discount');
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'DIS',
					'occupier_id' => $occupier_id,
					'account_id' => $discount_account_id,
					'amount' => $discount,
					'drcr_type' => 'dr',
					'trans_id' => $insert_id,
					'narration' => 'discount for invoice generated',
					'trans_type' => 'DIS',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);

				// credit entry
				$data1 = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'DIS',
					'occupier_id' => $occupier_id,
					'account_id' => $occ_ledger_id,
					'amount' => $discount,
					'drcr_type' => 'cr',
					'trans_id' => $insert_id,
					'narration' => 'discount for invoice generated',
					'trans_type' => 'DIS',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data1);
			}

			if ($cgst_amount > 0) {
				//////////////  CGST Dr customer Cr CGST ledger//////////////////
				$this->load->model('accounts/Debit_note');
				$CGST_account_id = $this->Debit_note->get_account_id_using_name('Sales CGST');
				// credit entry
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'Sales CGST',  /// GST stands for GST
					'occupier_id' => $occupier_id,
					'account_id' => $CGST_account_id,
					'amount' => $cgst_amount,
					'drcr_type' => 'cr',
					'narration' => 'Sales CGST invoice generated',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $insert_id,
					'trans_type' => 'Sales GST',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);


				// debit entry
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'Sales CGST',
					'occupier_id' => $occupier_id,
					'account_id' => $occ_ledger_id,
					'amount' => $cgst_amount,
					'drcr_type' => 'dr',
					'narration' => 'Sales CGST invoice generated',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $insert_id,
					'trans_type' => 'Sales GST',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);
			}

			if ($sgst_amount > 0) {
				//////////////  SGST Dr customer Cr SGST ledger//////////////////
				$this->load->model('accounts/Debit_note');
				$SGST_account_id = $this->Debit_note->get_account_id_using_name('Sales SGST');
				// credit entry
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'Sales SGST',  /// GST stands for GST
					'occupier_id' => $occupier_id,
					'account_id' => $SGST_account_id,
					'amount' => $sgst_amount,
					'drcr_type' => 'cr',
					'narration' => 'Sales SGST invoice generated',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $insert_id,
					'trans_type' => 'Sales GST',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);

				// debit entry
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d h:i:s', strtotime("$inv_date $vtime")),
					'voucher_type' => 'Sales SGST',
					'occupier_id' => $occupier_id,
					'account_id' => $occ_ledger_id,
					'amount' => $sgst_amount,
					'drcr_type' => 'dr',
					'narration' => 'Sales SGST invoice generated',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $insert_id,
					'trans_type' => 'Sales GST',
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);
			}
		} //end main if





		return $value;
	}
	function get_invoice_code2($id)
	{
		$query = $this->db->query("select invoice_type from invoice_master where InvoiceID = '$id'");
		return $query->row('invoice_type');
	}

	function print_bill_indi_invoice($id)
	{
		$query = $this->db->query("select i.*, r.*, b.* from invoice_master i,bmwregistration r ,billing_schema b where r.occupier_id=i.occupier_id
            and r.occu_schema_id=b.billing_schema_id and InvoiceID = '$id' group by InvoiceID order by invoiceid desc ");
		return $query->result();
	}



	//*-----------------------------individual invoice End------------------------------------------*//

	//*-----------------------------integrated invoice Start------------------------------------------*//

	function get_parent_occupier()
	{
		// $query=$this->db->query("select occupier_id,parent,occu_name from bmwregistration where occupier_id IN (select parent from bmwregistration )");
		$query = $this->db->query("select  occupier_id,parent,occu_name from bmwregistration where occupier_id IN (select parent from bmwregistration ) order by occu_name;");
		return $query->result();
	}

	function get_integrated_invoice($from_date, $to_date) //used yearly invoice
	{
		$inv_date = date('Y-m-d', strtotime($this->input->post('from')));
		$occu_parent = $this->input->post('occu_parent');
		$total_occupiers = array($occu_parent);

		$query = $this->db->query("select group_concat(occupier_id) as occu_id from bmwregistration where parent='$occu_parent'");
		$occu_list = $query->row('occu_id');

		$query = $this->db->query("select two.tax_applicable,two.discount_applicable,coalesce(five.gen_count,0) as gen_count, one.ledger_id,one.occupier_id,one.cust_code,one.occu_name,one.occu_registration,
        one.occu_schema_id,IFNULL(four.beds,one.beds_count) as beds_count,two.bed_rate,two.monthly_charges as assured_rate,two.per_day,two.assure_wt,two.assured_rate_type,
        one.occu_category, two.billing_bedwise from
        (select ledger_id,cust_code,occupier_id,occu_name, occu_registration,
        beds_count,occu_category,occu_schema_id
        from bmwregistration r,category_data_entity c,
        division_data_entity d where occupier_id IN($occu_parent,$occu_list) and
        r.occu_category = c.cat_id
        and r.occu_division = d.div_id
        and (is_closed=0) and occu_registration <= '$inv_date' order by cust_code) as one
        LEFT JOIN (select b1.updated_date,b1.billing_schema_id,schema_name,monthly_charges,transport,bed_rate,excess_rate,billing_bedwise,assure_wt,per_day,assured_rate_type,tax_applicable,discount_applicable from (select updated_date,billing_schema_id,schema_name,monthly_charges,transport,bed_rate,excess_rate,billing_bedwise,assure_wt,per_day,assured_rate_type,tax_applicable,discount_applicable from billing_schema where updated_date<='$inv_date') as b1 JOIN (select max(updated_date) as last_date, billing_schema_id from billing_schema group by billing_schema_id ) as b2 on ( b1.updated_date=b2.last_date and b1.billing_schema_id=b2.billing_schema_id)) as two on (one.occu_schema_id=two.billing_schema_id)
        LEFT JOIN (select b1.occu_id,beds from (select occu_id,beds,date from occupier_bed_data_entity where date<='$to_date') as b1 JOIN (select max(date) as last_date, occu_id from  occupier_bed_data_entity group by occu_id ) as b2 on ( b1.date=b2.last_date and b1.occu_id=b2.occu_id)) as four on (one.occupier_id=four.occu_id)
        LEFT JOIN (select occupier_id, count(*) as gen_count from invoice_master where ((date(ToDate) between '$from_date' and '$to_date' and status='G')
        OR (date(FromDate) between '$from_date' and '$to_date')) and invoicecode like '%S%' group by invoicecode) as five on (one.occupier_id=five.occupier_id)
        order by one.cust_code");

		return $query->result();
	}

	//*-----------------------------integrated invoice End------------------------------------------*//

	///	Email ----


	function get_email_records($id)
	{
		$query = $this->db->query("select r.occupier_id, e.email_id from bmwregistration r, email_history e where r.occupier_id = e.occupier_id and e.e_history_id in ('$id')");
		return $query->result();
	}

	function get_message_records($id)
	{
		$query = $this->db->query("select r.occupier_id, m.mobile from bmwregistration r, message_history m where r.occupier_id = m.occupier_id and m.m_id in ('$id')");
		return $query->result();
	}

	function put_email_records($occupier_id, $email_id, $inv_no, $email_content, $attachment)
	{
		$created_date = date('Y-m-d H:i:s');
		$data = array(
			'occupier_id' => $occupier_id,
			'email_id' => $email_id,
			'invoice_no' => $inv_no,
			'created_by' => $this->session->userdata('user_id'),
			'created_date' => $created_date,
			'email_content' => $email_content,
			'attachment' => $attachment
		);

		$this->db->insert('email_history', $data);
		$insert_id = $this->db->insert_id();
		return $insert_id;
	}

	function put_mobile_records($mobile, $msg, $occupier_id, $inv_no)
	{
		$created_date = date('Y-m-d H:i:s');
		$data = array(
			'occupier_id' => $occupier_id,
			'invoice_no' => $inv_no,
			'mobile' => $mobile,
			'sms_content' => $msg,
			'created_by' => $this->session->userdata('user_id'),
			'created_date' => $created_date
		);

		$this->db->insert('message_history', $data);
		$insert_id = $this->db->insert_id();
		return $insert_id;
	}

	function get_invoice_template($id)
	{
		$query = $this->db->query("select sms_body from sms_template where id=$id");
		return $query->row('sms_body');
	}


	function generate_proforma_invoice_records($value)
	{
		$vals = explode("|", $value, 21);
		$custcode = $vals[0];
		$amount = $vals[1];
		$days = $vals[2];
		$bed_rate = $vals[3];
		$beds_count = $vals[4];
		$st_per = $vals[5];
		$st_value = $vals[6];
		$ass_wt = $vals[7];
		$per_day = $vals[8];
		$occupier_id = $vals[9];
		$sub_total = $vals[10];
		$pending_bal = $vals[11];
		$f_date = $vals[12];
		$from_date = date('Y-m-d', strtotime($f_date));
		$charges = $vals[13];

		$sgst_percentage = $vals[14];
		$cgst_percentage = $vals[15];
		$sgst_amount = $vals[16];
		$cgst_amount = $vals[17];
		$discount_per = $vals[18];
		$discount = $vals[19];

		$invoice_type = 'Y';
		$t_date = $this->input->post('todate');
		$to_date = date('Y-m-d', strtotime($t_date));
		$invoicedate = $this->input->post('invoice_date');
		$invdate = date('Y-m-d', strtotime($invoicedate));
		$page = $this->input->post('page');
		$this->load->helper('log_page');
		$page_name = get_page_name($page);

		/*$this->load->helpers('menu');
		$company_code=get_company_code();

		$code_prifix=$company_code."/INV".date('y',strtotime($from_date))."-". date('y',strtotime($to_date))."/";
		$num = ($this->get_INV_code_count($pr_code))+1;
		$digit=sprintf("%1$05d",$num);
		$InvoiceCode =$code_prifix.$digit;
		*/


		$this->load->helpers('user');
		$from_date_finyr = get_fin_year_from_date();
		$to_date_finyr = get_fin_year_to_date();
		$this->load->helpers('menu');
		$company_code = get_company_code();
		$code_prifix = $company_code . "/PI/" . date('y', strtotime($from_date_finyr)) . "-" . date('y', strtotime($to_date_finyr)) . "/";
		$this->load->model('accounts/Debit_note');

		$query = $this->db->query("select count(*)+1 as count from proforma_invoice_master where InvoiceCode like '$code_prifix%' and invoice_type='$invoice_type' ");
		$num = $query->row('count');

		$digit = sprintf("%1$05d", $num);
		$InvoiceCode = $code_prifix . $digit;

		$query = $this->db->query("select occupier_id,occu_name,'$from_date' as from_date,'$to_date' as to_date,
		'$invdate' as invdate,'$InvoiceCode' as InvoiceCode,'$beds_count' as beds_count,'$days' as no_of_days,'$bed_rate' as bed_rate,'$st_value' as st_value,
		'$sub_total' as sub_total ,'$amount' as amount,'$pending_bal' as pending_bal,'$st_per' as st_per,'$ass_wt' as ass_wt,'$per_day' as per_day
		from bmwregistration r,category_data_entity c,division_data_entity d,billing_schema_view bs where r.occu_category = c.cat_id
		and r.occu_schema_id = bs.billing_schema_id and r.occu_division = d.div_id 	and r.occupier_id='$occupier_id'");

		$temp['records'] = $query->result();
		if (!empty($temp['records'])) {
			foreach ($temp['records'] as $row) {
				$occupier_id = $row->occupier_id;
				$from_date = $row->from_date;
				$to_date = $row->to_date;
				$invdate = $row->invdate;
				$InvoiceCode = $row->InvoiceCode;
				$beds_count = $row->beds_count;
				$st_value = $row->st_value;
				$sub_total = $row->sub_total;
				$amount = $row->amount;
				$pending_bal = $row->pending_bal;
				$st_per = $row->st_per;
				$ass_wt = $row->ass_wt;
				$per_day = $row->per_day;
			}
		}

		$data['company_details'] = $this->get_company_records();
		foreach ($data['company_details'] as $row) {
			$unique_code = $row->state_code . $row->operator_code;
		}

		$amount = round($amount);
		$pending_bal = round($pending_bal);
		$sub_total = round($sub_total);

		$page = $this->input->post('page');
		$uid = $this->session->userdata('user_id');

		$inv_date = date('Y-m-d', strtotime($invdate));

		if ($inv_date != '1970-01-01' || $inv_date != 'NULL' || $inv_date != '0000-00-00' || $inv_date != '') {
			$data = array(
				'InvoiceCode' => $InvoiceCode,
				'occupier_id' => $occupier_id,
				'InvoiceDate' => $inv_date,
				'FromDate' => $from_date,
				'ToDate' => $to_date,
				'SubTotal' => $sub_total,
				'ServiceTaxPer' => $st_per,
				'ServiceTaxRs' => $st_value,
				'BedStrength' => $beds_count,
				'BedRate' => $bed_rate,
				'AssuWtBedDay' => $per_day,
				'TotalAssuredWeight' => $ass_wt,
				'TotalWtRecd' => '',
				'ExcessWeightRecd' => '',
				'ExcessAmt' => '',
				'GrandTotal' => $amount,
				'PendingAmount' => $pending_bal,
				'charges' => $charges,
				'status' => 'G',
				'invoice_type' => $invoice_type,
				'cgst_percentage' => $cgst_percentage,
				'cgst_amount' => $cgst_amount,
				'sgst_percentage' => $sgst_percentage,
				'sgst_amount' => $sgst_amount,
				'DiscPer' => $discount_per,
				'DiscRs' => $discount,
				'created_by' => $uid,
				'created_date' => date('Y-m-d'),

			);
			$this->db->insert('proforma_invoice_master', $data);
			$insert_id = $this->db->insert_id();


			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 1, $page_name[1], 'proforma_invoice_master', 'InvoiceID', $insert_id);

			return $value;
		}
	}

	function get_proforma_invoice_list1($from, $to, $divi, $category, $occu_id)
	{
		$from = date('Y-m-d', strtotime($from));
		$to = date('Y-m-d', strtotime($to));
		$from_date = date('Y-m-d', strtotime($from_date));
		$to_date = date('Y-m-d', strtotime($to_date));

		$divicondition = "";
		$categorycondition = "";
		$typecondition = '';
		$occuCondition = '';
		if ($divi != "")
			$divicondition = "and b.occu_division  = $divi";

		if ($category != "")
			$categorycondition = "and b.occu_schema_id = $category";
		if ($occu_id != "")
			$occuCondition = "and b.occupier_id = $occu_id";


		$type = $this->input->post('type');
		// if($type!='')
		// {
		// 	$typecondition="and p.accepted=$type";
		// }
		if ($type != '') {
			if ($type == 'G') {
				$typecondition = "AND p.accepted = 1 AND p.Status != 'G'";
			} elseif ($type == '1') {
				$typecondition = "AND p.accepted = 1 AND p.Status = 'G'";
			} elseif ($type == '0') {
				$typecondition = "AND p.accepted = '0'";
			} else {
				$typecondition = "";
			}
		}


		$query = $this->db->query("select p.*, b.occu_name, b.cust_code from proforma_invoice_master p, bmwregistration b where p.occupier_id=b.occupier_id and IsCancelled=0 $typecondition and (date(InvoiceDate)>='$from' and date(InvoiceDate)<='$to' or date(FromDate)>='$from' and date(ToDate)<='$to') $divicondition $categorycondition $occuCondition order by b.occu_name asc,FromDate asc");
		return $query->result();
	}
	function get_proforma_invoice_list($from_date, $to_date)
	{
		$from_date = date('Y-m-d', strtotime($from_date));
		$to_date = date('Y-m-d', strtotime($to_date));
		$date_filter = $this->input->post('date_filter');

		$occu_ward = $this->input->post('occu_ward');

		$inv_date = date('Y-m-d', strtotime($this->input->post('from')));
		$divi = $this->input->post('division_id');
		$occu_schema_id = $this->input->post('occu_schema_id');
		$category_id = $this->input->post('category_id');
		$category_group = $this->input->post('category_group');
		$billing_type = $this->input->post('billing_type');
		$city = $this->input->post('city');
		$occu_id = $this->input->post('occupier_id');
		$occu_location_id = $this->input->post('occu_location_id');
		$zone = $this->input->post('zone');
		$mpcb_zone = $this->input->post('mpcb_zone');

		$cat_group_condition = "";
		$wardcondition = "";
		$zonecondition = "";
		$mpcbzonecondition = "";
		$loccondition = "";
		$divicondition = "";
		$typecondition = '';
		$occuCondition = '';
		$categorycondition = "";
		$citycondition = "";
		$InvoiceFrequency = '';

		if ($occu_ward != "")
			$wardcondition = "and d.occu_ward = '$occu_ward'";

		if ($divi != "")
			$divicondition = "and b.occu_division  = $divi";
		if ($category_id != "")
			$categorycondition = "and b.occu_schema_id = $category_id";
		if ($category_group != "")
			$cat_group_condition = "and c.master_cat_id=$category_group";

		if ($occu_id != "")
			$occuCondition = "and b.occupier_id = $occu_id";

		if ($city != "")
			$citycondition = "and b.occu_area = $city ";

		if ($billing_type != "")
			$InvoiceFrequency = "and e.InvoiceFrequency='$billing_type'";

		if ($zone != "")
			$zonecondition = "and b.zone='$zone'";

		if ($mpcb_zone != "")
			$mpcbzonecondition = "and b.mpcb_zone='$mpcb_zone'";
		if ($occu_location_id != "")
			$loccondition = "and b.occu_location_id='$occu_location_id'";



		$type = $this->input->post('type');
		if ($type != '') {
			if ($type == 'G') {
				$typecondition = "AND p.accepted = 1 AND p.Status != 'G'";
			} elseif ($type == '1') {
				$typecondition = "AND p.accepted = 1 AND p.Status = 'G'";
			} elseif ($type == '0') {
				$typecondition = "AND p.accepted = '0'";
			} else {
				$typecondition = "";
			}
		}

		
		if ($date_filter == 1) {
			$query = $this->db->query("select p.*,c.master_cat_id,d.occu_ward,b.occu_location_id,b.mpcb_zone,b.zone,b.occu_schema_id,b.occupier_id,b.occu_division, b.occu_name, b.cust_code,b.occu_area,e.InvoiceFrequency from proforma_invoice_master p, bmwregistration b, occupier_extra_details e,division_data_entity d,category_data_entity c where p.occupier_id=b.occupier_id and b.occupier_id=e.occupier_id and b.occu_division=d.div_id and b.occu_category = c.cat_id and IsCancelled=0 $typecondition and (date(InvoiceDate)>='$from_date') $divicondition $categorycondition $occuCondition $citycondition $InvoiceFrequency $zonecondition $mpcbzonecondition $loccondition $wardcondition $cat_group_condition order by b.occu_name asc,FromDate asc,InvoiceDate asc");
		} else {
			$query = $this->db->query("select p.*,c.master_cat_id,d.occu_ward,b.occu_location_id,b.mpcb_zone,b.zone,b.occu_schema_id,b.occupier_id,b.occu_division, b.occu_name, b.cust_code,b.occu_area,e.InvoiceFrequency from proforma_invoice_master p, bmwregistration b, occupier_extra_details e,division_data_entity d,category_data_entity c where p.occupier_id=b.occupier_id and b.occupier_id=e.occupier_id and b.occu_division=d.div_id and b.occu_category = c.cat_id and IsCancelled=0 $typecondition and (date(FromDate)>='$from_date' and date(ToDate)<='$to_date') $divicondition $categorycondition $occuCondition $citycondition $InvoiceFrequency $zonecondition $mpcbzonecondition $loccondition $wardcondition $cat_group_condition order by b.occu_name asc,FromDate asc,InvoiceDate asc");

		}
		return $query->result();
	}
	function get_proforma_invoice_by_id()
	{
		//$id = $this->uri->segment("3");
		// $id = implode(",", $_POST['bill_print']);
		// $query = $this->db->query("select p.*, b.occu_name, b.cust_code,b.occu_add1, b.occu_add2, b.occu_add3, b.occu_add4, b.occu_pin,b.occu_mobile,b.occu_registration,b.pan_number, b.gst_number, occu_category, occu_division, occu_schema_id from proforma_invoice_master p, bmwregistration b where p.occupier_id=b.occupier_id and InvoiceID in($id) ");
		// $query = $this->db->query("select p.*, b.occu_name, b.cust_code,b.occu_add1, b.occu_add2, b.occu_add3, b.occu_add4, b.occu_pin,b.occu_mobile,b.occu_registration,b.pan_number, b.gst_number, occu_category, occu_division, occu_schema_id,c.CertificateFrom,c.CertificateTo from proforma_invoice_master p, bmwregistration b,certificatehistory c where p.occupier_id=b.occupier_id and b.occupier_id=c.CustomerID and InvoiceID in($id) group by p.InvoiceID ");


		// 			echo $this->input->post('print_type');
		// exit;

		if ($this->input->post('print_type') == 1)
			$id = implode(",", $_POST['bill_print']);
		else
			$id = implode(",", $_POST['new_bill_print']);

		// $query = $this->db->query("select p.*, b.occu_name, b.cust_code,b.occu_add1, b.occu_add2, b.occu_add3, b.occu_add4, b.occu_pin,b.occu_mobile,b.occu_registration,b.pan_number, b.gst_number, occu_category, occu_division, occu_schema_id,a.area_name,l.loc_name from proforma_invoice_master p, bmwregistration b,area_data_entity a,location_data_entity l where p.occupier_id=b.occupier_id and b.occu_area=a.area_id and b.occu_location_id=l.loc_id and InvoiceID in($id) ");
		$query = $this->db->query("select p.*,e.InvoiceFrequency, b.occu_name, b.cust_code,b.occu_add1, b.occu_add2, b.occu_add3, b.occu_add4, b.occu_pin,b.occu_mobile,b.occu_registration,b.pan_number, b.gst_number, occu_category, occu_division, occu_schema_id,a.area_name,l.loc_name from proforma_invoice_master p, bmwregistration b,area_data_entity a,location_data_entity l, occupier_extra_details e where p.occupier_id=b.occupier_id and b.occu_area=a.area_id and b.occu_location_id=l.loc_id and b.occupier_id=e.occupier_id and InvoiceID in($id) ");
		return $query->result();
	}


	function get_certificate_records()
	{
		if ($this->input->post('print_type') == 1)
			$id = implode(",", $_POST['bill_print']);
		else
			$id = implode(",", $_POST['new_bill_print']);

		$query = $this->db->query("select c.Iscancelled,c.CertificateID,p.FromDate,p.ToDate,DATEDIFF(p.ToDate, p.FromDate) AS days_between,p.occupier_id,p.InvoiceID,r.occupier_id,c.CustomerID,c.CertificateFrom, c.CertificateTo from bmwregistration r,proforma_invoice_master p, certificatehistory c where r.occupier_id=p.occupier_id and r.occupier_id = c.CustomerID and InvoiceID in($id) and c.Iscancelled=0 order by CertificateID desc limit 1;");
		return $query->result();
	}
	function get_covid_parameters()
	{
		$query = $this->db->query("select * from covid_19_parameters having max(effective_date)");
		return $query->result();
	}
	function get_invoice_list_jalna()
	{
		$today = date('Y-m-d');
		$from_date = date('Y-m-01', strtotime("$today -1 month"));
		$to_date = date('Y-m-t', strtotime("$today -1 month"));
		//$citycondition ="and r.occu_area in(3)";

		$query = $this->db->query("select one.* from (select IsCancelled, cust_code,occu_name, occu_email, occu_mobile,FromDate,ToDate,InvoiceDate,InvoiceCode, InvoiceID,GrandTotal from invoice_master i,bmwregistration r  where r.occupier_id=i.occupier_id and FromDate='$from_date' and ToDate='$to_date' and status='G' and InvoiceCode like '%S%' and invoice_type='Y' and (r.parent=0 or r.parent='') and r.occu_area in(3) and occu_email!='' group by invoiceid order by occu_name asc) as one order by occu_name");
		return $query->result();
	}
	function get_invoice_list_parbhani()
	{
		$today = date('Y-m-d');
		$from_date = date('Y-m-01', strtotime("$today -1 month"));
		$to_date = date('Y-m-t', strtotime("$today -1 month"));
		//$citycondition ="and r.occu_area in(3)";

		$query = $this->db->query("select one.* from (select IsCancelled, cust_code,occu_name, occu_email, occu_mobile,FromDate,ToDate,InvoiceDate,InvoiceCode, InvoiceID,GrandTotal from invoice_master i,bmwregistration r  where r.occupier_id=i.occupier_id and FromDate='$from_date' and ToDate='$to_date' and status='G' and InvoiceCode like '%S%' and invoice_type='Y' and (r.parent=0 or r.parent='') and r.occu_area in(1) and occu_email!='' group by invoiceid order by occu_name asc) as one order by occu_name");
		return $query->result();
	}
	function get_invoice_list_hingoli()
	{
		$today = date('Y-m-d');
		$from_date = date('Y-m-01', strtotime("$today -1 month"));
		$to_date = date('Y-m-t', strtotime("$today -1 month"));
		//$citycondition ="and r.occu_area in(3)";

		$query = $this->db->query("select one.* from (select IsCancelled, cust_code,occu_name, occu_email, occu_mobile,FromDate,ToDate,InvoiceDate,InvoiceCode, InvoiceID,GrandTotal from invoice_master i,bmwregistration r  where r.occupier_id=i.occupier_id and FromDate='$from_date' and ToDate='$to_date' and status='G' and InvoiceCode like '%S%' and invoice_type='Y' and (r.parent=0 or r.parent='') and r.occu_area in(2) and occu_email!='' group by invoiceid order by occu_name asc) as one order by occu_name");
		return $query->result();
	}
	function get_invoice_list_buldhana()
	{
		$today = date('Y-m-d');
		$from_date = date('Y-m-01', strtotime("$today -1 month"));
		$to_date = date('Y-m-t', strtotime("$today -1 month"));
		//$citycondition ="and r.occu_area in(3)";

		$query = $this->db->query("select one.* from (select IsCancelled, cust_code,occu_name, occu_email, occu_mobile,FromDate,ToDate,InvoiceDate,InvoiceCode, InvoiceID,GrandTotal from invoice_master i,bmwregistration r  where r.occupier_id=i.occupier_id and FromDate='$from_date' and ToDate='$to_date' and status='G' and InvoiceCode like '%S%' and invoice_type='Y' and (r.parent=0 or r.parent='') and r.occu_area in(4) and occu_email!='' group by invoiceid order by occu_name asc) as one order by occu_name");
		return $query->result();
	}



	function check_emailsent_count($invoice_code)
	{
		$query = $this->db->query("select count(*)as rcount from email_history where invoice_no='$invoice_code'");
		return $query->row('rcount');
	}


	function get_direct_occupier_invoice_records($from_date, $to_date) //used yearly invoice

	{
					
		$inv_date = date('Y-m-d', strtotime($this->input->post('invoice_date')));
			$divi = $this->input->post('division_id');
			$occu_schema_id = $this->input->post('occu_schema_id');
			$category = $this->input->post('category_id');
			$category_group = $this->input->post('category_group');
			$billing_type = $this->input->post('billing_type');
			$undertaking = $this->input->post('undertaking');
			$city_id = $this->input->post('city_id');
			$divicondition = "";
			$categorycondition = "";
			$citycondition = "";
			$divicondition = "";
			$cat_group_condition = "";
			$undertakingcondition = '';
			$InvoiceFrequency = '';
			if ($divi != "")
				$divicondition = "and r.occu_division  = $divi";
	
			if ($category != "")
				$categorycondition = "and r.occu_schema_id = $category";
	
			if ($city_id != "")
				$citycondition = "and r.occu_area = $city_id and d.tax_invoice='Y'";
	
			if ($category_group != "")
				$cat_group_condition = "and c.master_cat_id=$category_group";
	
			if ($undertaking != "")
				$undertakingcondition = "and e.undertaking='$undertaking'";
	
			if ($billing_type != "")
				$InvoiceFrequency = "and e.InvoiceFrequency='$billing_type'";
	
	


// 		$query = $this->db->query("select TaxCategory,one.charge_beds, billing_freq, two.bed_rate_type,two.tax_applicable,two.discount_applicable,coalesce(five.gen_count,0) as gen_count, one.ledger_id,one.occupier_id,one.cust_code,one.occu_name,one.occu_registration,leave_month,leave_days,pan_number,gst_number,
// 		  one.occu_schema_id,IFNULL(four.beds,one.beds_count) as beds_count,two.bed_rate,two.monthly_charges as assured_rate,two.per_day,two.assure_wt,two.assured_rate_type,
// 		   one.occu_category,one.occu_division, two.billing_bedwise from
// 		   (select TaxCategory,charge_beds,ledger_id,cust_code, r.occupier_id,occu_name, occu_registration,leave_month,leave_days,pan_number,gst_number,
// 		   beds_count,occu_category,occu_division,occu_schema_id,occu_area, d.name as divname
// 		   from bmwregistration r, occupier_extra_details e, category_data_entity c,
// 		   division_data_entity d where
// 		   r.occu_category = c.cat_id
// 		   and r.occu_division = d.div_id and r.occupier_id=e.occupier_id
// 		   order by cust_code) as one
// 		   LEFT JOIN (select b1.updated_date,b1.billing_schema_id,billing_freq, schema_name,monthly_charges,transport,bed_rate,excess_rate, billing_bedwise,assure_wt,per_day,assured_rate_type, tax_applicable, discount_applicable, bed_rate_type from (select bed_rate_type,updated_date,billing_freq,billing_schema_id,schema_name,monthly_charges,transport,bed_rate,excess_rate,billing_bedwise,assure_wt,per_day,assured_rate_type,tax_applicable,discount_applicable from billing_schema ) as b1 JOIN (select max(updated_date) as last_date, billing_schema_id from billing_schema group by billing_schema_id ) as b2 on ( b1.updated_date=b2.last_date and b1.billing_schema_id=b2.billing_schema_id)) as two on (one.occu_schema_id=two.billing_schema_id)
// 		   LEFT JOIN (select b1.occu_id,beds from (select occu_id,beds,date from occupier_bed_data_entity) as b1 JOIN (select max(date) as last_date, occu_id from  occupier_bed_data_entity group by occu_id ) as b2 on ( b1.date=b2.last_date and b1.occu_id=b2.occu_id)) as four on (one.occupier_id=four.occu_id)
// 		   LEFT JOIN (select occupier_id, count(*) as gen_count from invoice_master where IsCancelled=0 
//  group by invoicecode) as five on (one.occupier_id=five.occupier_id)
// 		   group by one.occupier_id order by one.occu_area asc, divname asc, one.occu_name asc");


$query = $this->db->query("select seven.inv_from_date, TaxCategory,one.charge_beds, billing_freq, two.bed_rate_type,two.tax_applicable,two.discount_applicable,coalesce(five.gen_count,0) as gen_count, one.ledger_id,one.occupier_id,one.cust_code,one.occu_name,one.occu_registration,leave_month,leave_days,pan_number,gst_number,
one.occu_schema_id,IFNULL(four.beds,one.beds_count) as beds_count,two.bed_rate,two.monthly_charges as assured_rate,two.per_day,two.assure_wt,two.assured_rate_type,
 one.occu_category,one.occu_division, two.billing_bedwise from
 (select TaxCategory,charge_beds,ledger_id,cust_code, r.occupier_id,occu_name, occu_registration,leave_month,leave_days,pan_number,gst_number,
 beds_count,occu_category,occu_division,occu_schema_id,occu_area, d.name as divname
 from bmwregistration r, occupier_extra_details e, category_data_entity c,
 division_data_entity d where
 r.occu_category = c.cat_id
 and r.occu_division = d.div_id and r.occupier_id=e.occupier_id
 $divicondition
  $categorycondition $citycondition $cat_group_condition $undertakingcondition $InvoiceFrequency
 and (is_closed=0) and occu_registration <= '$inv_date' order by cust_code) as one
 LEFT JOIN (select b1.updated_date,b1.billing_schema_id,billing_freq, schema_name,monthly_charges,transport,bed_rate,excess_rate, billing_bedwise,assure_wt,per_day,assured_rate_type, tax_applicable, discount_applicable, bed_rate_type from (select bed_rate_type,updated_date,billing_freq,billing_schema_id,schema_name,monthly_charges,transport,bed_rate,excess_rate,billing_bedwise,assure_wt,per_day,assured_rate_type,tax_applicable,discount_applicable from billing_schema where updated_date<='$inv_date') as b1 JOIN (select max(updated_date) as last_date, billing_schema_id from billing_schema where updated_date<='$inv_date' group by billing_schema_id ) as b2 on ( b1.updated_date=b2.last_date and b1.billing_schema_id=b2.billing_schema_id)) as two on (one.occu_schema_id=two.billing_schema_id)
 LEFT JOIN (select b1.occu_id,beds from (select occu_id,beds,date from occupier_bed_data_entity where date<='$to_date') as b1 JOIN (select max(date) as last_date, occu_id from  occupier_bed_data_entity where date<='$to_date' group by occu_id ) as b2 on ( b1.date=b2.last_date and b1.occu_id=b2.occu_id)) as four on (one.occupier_id=four.occu_id)
 LEFT JOIN (select occupier_id, count(*) as gen_count from invoice_master where IsCancelled=0 and ((date(ToDate) >= '$to_date' and status='G') OR (date(FromDate) >= '$from_date' and status='G'))
and ((invoice_type like '%Y%') OR (invoice_type like '%M%')) group by invoicecode) as five on (one.occupier_id=five.occupier_id)  left join(select max(todate)as inv_from_date, occupier_id from invoice_master  where iscancelled=0 and invoice_type='Y' group by occupier_id) as seven on(one.occupier_id=seven.occupier_id)
 group by one.occupier_id order by one.occu_area asc, divname asc, one.occu_name asc");


		//and ((date(ToDate) >= '$from_date' and status='G') OR (date(FromDate) >= '$from_date' and status='G'))


		//Original
		//((date(ToDate) between '$from_date' and '$to_date')  OR (date(FromDate) between '$from_date' and '$to_date'))
		return $query->result();
	}



	function get_proforma_occupier_invoice_records($from_date, $to_date) //used yearly invoice
	{
		$inv_date = date('Y-m-d', strtotime($this->input->post('from')));
		$divi = $this->input->post('division_id');
		$occu_schema_id = $this->input->post('occu_schema_id');
		$category = $this->input->post('category_id');
		$category_group = $this->input->post('category_group');
		$billing_type = $this->input->post('billing_type');
		$undertaking = $this->input->post('undertaking');
		$city_id = $this->input->post('city_id');
		$divicondition = "";
		$categorycondition = "";
		$citycondition = "";
		$divicondition = "";
		$cat_group_condition = "";
		$undertakingcondition = '';
		$InvoiceFrequency = '';
		if ($divi != "")
			$divicondition = "and r.occu_division  = $divi";

		if ($category != "")
			$categorycondition = "and r.occu_schema_id = $category";

		if ($city_id != "")
			$citycondition = "and r.occu_area = $city_id and d.tax_invoice='Y'";

		if ($category_group != "")
			$cat_group_condition = "and c.master_cat_id=$category_group";

		if ($undertaking != "")
			$undertakingcondition = "and e.undertaking='$undertaking'";

		if ($billing_type != "")
			$InvoiceFrequency = "and e.InvoiceFrequency='$billing_type'";

		$query = $this->db->query("select proforma_gen_count,TaxCategory,one.charge_beds, billing_freq, two.bed_rate_type,two.tax_applicable,two.discount_applicable,coalesce(five.gen_count,0) as gen_count, one.ledger_id,one.occupier_id,one.cust_code,one.occu_name,one.occu_registration,leave_month,leave_days,pan_number,gst_number,
		 one.occu_schema_id,IFNULL(four.beds,one.beds_count) as beds_count,two.bed_rate,two.monthly_charges as assured_rate,two.per_day,two.assure_wt,two.assured_rate_type,one.occu_category,one.occu_division, two.billing_bedwise from
		 (select TaxCategory,charge_beds,ledger_id,cust_code, r.occupier_id,occu_name, occu_registration,leave_month,leave_days,pan_number,gst_number,
		 beds_count,occu_category,occu_division,occu_schema_id,occu_area, d.name as divname from bmwregistration r, occupier_extra_details e, category_data_entity c, division_data_entity d where r.occu_category = c.cat_id and r.occu_division = d.div_id and r.occupier_id=e.occupier_id and (is_closed=0) order by cust_code) as one LEFT JOIN (select b1.updated_date,b1.billing_schema_id,billing_freq, schema_name,monthly_charges,transport,bed_rate,excess_rate, billing_bedwise,assure_wt,per_day,assured_rate_type, tax_applicable, discount_applicable, bed_rate_type from (select          bed_rate_type,updated_date,billing_freq,billing_schema_id,schema_name,monthly_charges,transport,bed_rate,excess_rate,billing_bedwise,assure_wt,per_day,assured_rate_type,tax_applicable,discount_applicable from billing_schema ) as b1 JOIN (select max(updated_date) as last_date, billing_schema_id from billing_schema group by billing_schema_id ) as b2 on ( b1.updated_date=b2.last_date and b1.billing_schema_id=b2.billing_schema_id)) as two on (one.occu_schema_id=two.billing_schema_id)LEFT JOIN (select b1.occu_id,beds from (select occu_id,beds,date from occupier_bed_data_entity where date<='$to_date') as b1 JOIN (select max(date) as last_date, occu_id from  occupier_bed_data_entity group by occu_id ) as b2 on ( b1.date=b2.last_date and b1.occu_id=b2.occu_id)) as four on (one.occupier_id=four.occu_id)LEFT JOIN (select occupier_id, count(*) as gen_count from invoice_master where IsCancelled=0 and ((invoice_type like '%Y%') OR (invoice_type like '%M%')) group by invoicecode) as five on (one.occupier_id=five.occupier_id)
		  LEFT JOIN (select occupier_id, count(*) as proforma_gen_count from proforma_invoice_master where IsCancelled=0 group by invoicecode) as six on (one.occupier_id=six.occupier_id)group by one.occupier_id order by one.occu_area asc, divname asc, one.occu_name asc");

		return $query->result();
	}


	function get_po_details()
	{


		if ($this->input->post('print_type') == 1)
			$id = implode(",", $_POST['bill_print']);
		else
			$id = implode(",", $_POST['new_bill_print']);

		// $query = $this->db->query("select p.*, b.occu_name, b.cust_code,b.occu_add1, b.occu_add2, b.occu_add3, b.occu_add4, b.occu_pin,b.occu_mobile,b.occu_registration,b.pan_number, b.gst_number, occu_category, occu_division, occu_schema_id from proforma_invoice_master p, bmwregistration b where p.occupier_id=b.occupier_id and InvoiceID in($id) ");
		$query = $this->db->query("select p.*, b.occu_name, b.cust_code,b.occu_add1, b.occu_add2, b.occu_add3, b.occu_add4, b.occu_pin,b.occu_mobile,b.occu_registration,b.pan_number, b.gst_number, occu_category, occu_division, occu_schema_id,a.area_name,l.loc_name,pd.po_no,pd.po_date from proforma_invoice_master p, bmwregistration b,area_data_entity a,location_data_entity l,occupier_po_details pd where p.occupier_id=b.occupier_id and b.occu_area=a.area_id and b.occu_location_id=l.loc_id and p.occupier_id=pd.occupier_id and InvoiceID in($id) ");

		return $query->result();
	}

	function get_po_details_records()
	{

		if ($this->input->post('print_type') == 1)
			$id = implode(",", $_POST['bill_print']);
		else
			$id = implode(",", $_POST['new_bill_print']);

		$query = $this->db->query("select i.*, beds_count,charge_beds, r.occu_name, r.cust_code,r.occu_add1,r.occu_location_id, r.occu_add2,r.occu_add3,r.occu_add4, r.occu_pin,r.occu_mobile,r.occu_registration,r.pan_number, r.gst_number,doctor_name, occu_category,occu_division,occu_schema_id,a.area_name,l.loc_name,pd.po_no,pd.po_date from invoice_master i,bmwregistration r,area_data_entity a,location_data_entity l,occupier_po_details pd where r.occupier_id=i.occupier_id and  r.occu_area=a.area_id and r.occu_location_id=l.loc_id and i.occupier_id=pd.occupier_id and InvoiceID in ($id) group by InvoiceID order by occu_name ");

		return $query->result();
	}

	function print_email_bill_for_direct_occ_invoice()
	{
		$this->input->post('type');
		
		if ($this->input->post('print_type') == 1)
			$id = implode(",", $_POST['bill_print']);
		else
			$id = implode(",", $_POST['new_bill_print']);

			// print_r("select i.*, beds_count,charge_beds, r.occu_name, r.cust_code,r.occu_add1,r.occu_location_id, r.occu_add2,r.occu_add3,r.occu_add4, r.occu_pin,r.occu_mobile,r.occu_registration,r.pan_number, r.gst_number,doctor_name, occu_category,occu_division,occu_schema_id,a.area_name,l.loc_name,e.TaxCategory from invoice_master i,bmwregistration r,area_data_entity a,location_data_entity l,occupier_extra_details e where r.occupier_id=i.occupier_id and  r.occu_area=a.area_id and r.occu_location_id=l.loc_id and r.occupier_id=e.occupier_id and InvoiceID in ($id) group by InvoiceID order by occu_name ");
		$query = $this->db->query("select i.*, beds_count,charge_beds, r.occu_name, r.cust_code,r.occu_add1,r.occu_location_id, r.occu_add2,r.occu_add3,r.occu_add4, r.occu_pin,r.occu_mobile,r.occu_registration,r.pan_number, r.gst_number,doctor_name, occu_category,occu_division,occu_schema_id,a.area_name,l.loc_name,e.TaxCategory from invoice_master i,bmwregistration r,area_data_entity a,location_data_entity l,occupier_extra_details e where r.occupier_id=i.occupier_id and  r.occu_area=a.area_id and r.occu_location_id=l.loc_id and r.occupier_id=e.occupier_id and InvoiceID in ($id) group by InvoiceID order by occu_name ");
		// if ($this->input->post('type') == 'REG') {
		// 	$query = $this->db->query("select i.*, beds_count,charge_beds, r.occu_name, r.cust_code,r.occu_add1,r.occu_location_id, r.occu_add2,r.occu_add3,r.occu_add4, r.occu_pin,r.occu_mobile,r.occu_registration,r.pan_number, r.gst_number,doctor_name, occu_category,occu_division,occu_schema_id,a.area_name,l.loc_name,e.TaxCategory from invoice_master i,bmwregistration r,area_data_entity a,location_data_entity l,occupier_extra_details e where r.occupier_id=i.occupier_id and  r.occu_area=a.area_id and r.occu_location_id=l.loc_id and r.occupier_id=e.occupier_id and InvoiceID in ($id) group by InvoiceID order by occu_name ");
		// } elseif ($this->input->post('type') == 'PI') {
		// 	print_r("select i.*, beds_count,charge_beds, r.occu_name, r.cust_code,r.occu_add1,r.occu_location_id, r.occu_add2,r.occu_add3,r.occu_add4, r.occu_pin,r.occu_mobile,r.occu_registration,r.pan_number, r.gst_number,doctor_name, occu_category,occu_division,occu_schema_id,a.area_name,l.loc_name,e.TaxCategory from Reg_PI_invoice_master i,bmwregistration r,area_data_entity a,location_data_entity l,occupier_extra_details e where r.occupier_id=i.occupier_id and  r.occu_area=a.area_id and r.occu_location_id=l.loc_id and r.occupier_id=e.occupier_id and InvoiceID in ($id) group by InvoiceID order by occu_name");

		// 	$query = $this->db->query("select i.*, beds_count,charge_beds, r.occu_name, r.cust_code,r.occu_add1,r.occu_location_id, r.occu_add2,r.occu_add3,r.occu_add4, r.occu_pin,r.occu_mobile,r.occu_registration,r.pan_number, r.gst_number,doctor_name, occu_category,occu_division,occu_schema_id,a.area_name,l.loc_name,e.TaxCategory from Reg_PI_invoice_master i,bmwregistration r,area_data_entity a,location_data_entity l,occupier_extra_details e where r.occupier_id=i.occupier_id and  r.occu_area=a.area_id and r.occu_location_id=l.loc_id and r.occupier_id=e.occupier_id and InvoiceID in ($id) group by InvoiceID order by occu_name ");
		// }
		// else {
		// 	$query = $this->db->query("select i.*, beds_count,charge_beds, r.occu_name, r.cust_code,r.occu_add1,r.occu_location_id, r.occu_add2,r.occu_add3,r.occu_add4, r.occu_pin,r.occu_mobile,r.occu_registration,r.pan_number, r.gst_number,doctor_name, occu_category,occu_division,occu_schema_id,a.area_name,l.loc_name,e.TaxCategory from invoice_master i,bmwregistration r,area_data_entity a,location_data_entity l,occupier_extra_details e where r.occupier_id=i.occupier_id and  r.occu_area=a.area_id and r.occu_location_id=l.loc_id and r.occupier_id=e.occupier_id and InvoiceID in ($id) group by InvoiceID order by occu_name ");
		// }
		return $query->result();
	}


	function get_invoices_for_occupier_records()
	{
		$id = $this->uri->segment('3');

		$query = $this->db->query("select * from invoice_master where InvoiceID='$id' ");		
		return $query->result();
	}
	function update_invoices_for_occupier1($id)
	{
		$new_invoice_no = $this->input->post('invoice_no');

		$data = array(

			'FromDate' => date('Y-m-d', strtotime($this->input->post('FromDate') ?? '')),
			'ToDate' => date('Y-m-d', strtotime($this->input->post('ToDate') ?? '')),
			'InvoiceCode' => $new_invoice_no,

		);

		$this->db->where('InvoiceID', $id);
		$updated = $this->db->update('invoice_master', $data);

	
		$query = $this->db->query("update voucher_transaction SET voucher_code ='$new_invoice_no' where trans_id ='$id' ");

		if ($updated) {
			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 2, $page_name[1], 'invoice_master', 'InvoiceID', $id);
		}

		return $updated;
	}





	function update_invoices_for_occupier($id)
	{
		$new_invoice_no = $this->input->post('invoice_no');
		$cgst_percentage = $this->input->post('cgst_per');
		$cgst_amount = $this->input->post('cgst_amount');
		$sgst_percentage = $this->input->post('sgst_per');
		$sgst_amount = $this->input->post('sgst_amount');
		$igst_amount = $this->input->post('igst_amount');
		$sub_total = $this->input->post('subtotal');
		$grand_total = $this->input->post('grandtotal');
		$uid = $this->session->userdata('user_id');
		$old_invoice_no = $this->input->post('old_invoice_no');
		$voucher_date = $this->input->post('invoice_date');
		$cgst_per = $this->input->post('cgst_per');
		$sgst_per = $this->input->post('sgst_per');
		$igst_per = $this->input->post('igst_per');

		$this->load->model('admin/finance_model');
		$temp = $this->finance_model->get_active_fin_year();
		$from = date('Y-m-d', strtotime($temp->from_date));
		$to   = date('Y-m-d', strtotime($temp->to_date));
		$inv_date = date('Y-m-d', strtotime($voucher_date));
		
		
		if ($inv_date >= $from && $inv_date <= $to) {		
		

		$data = array(

			'FromDate' => date('Y-m-d', strtotime($this->input->post('FromDate') ?? '')),
			'ToDate' => date('Y-m-d', strtotime($this->input->post('ToDate') ?? '')),
			'InvoiceCode' => $new_invoice_no,
			'cgst_percentage' => $cgst_per,
			'sgst_percentage' => $sgst_per,
			'igst_percentage' => $igst_per,
			'cgst_amount' => $cgst_amount,
			'sgst_amount' => $sgst_amount,
			'igst_amount' => $igst_amount,
			'SubTotal' => $sub_total,
			'GrandTotal' => $grand_total,
			'created_by' => $uid,
			'created_date' => date('Y-m-d'),

		);

		$this->db->where('InvoiceID', $id);
		$updated = $this->db->update('invoice_master', $data);

	
		// $query = $this->db->query("update voucher_transaction SET voucher_code ='$new_invoice_no' where trans_id ='$id' ");

		
			// debit entry
			$data1 = array(
				'voucher_code' => $new_invoice_no,
				'amount' => $sub_total,
			);
			$this->db->where('voucher_code', $old_invoice_no);
			$this->db->where('trans_type', 'S');
			$this->db->where('narration', 'invoice generated');
			$this->db->where('trans_id', $id);
			$this->db->update('voucher_transaction', $data1);
			// echo $this->db->last_query();
			if ($igst_amount >= 0) {
				
				$data2 = array(
					'voucher_code' => $new_invoice_no,
					'amount' => $igst_amount,
				);
				$this->db->where('voucher_code', $old_invoice_no);
				$this->db->where('trans_type', 'Sales GST');
				$this->db->where('narration', 'Sales IGST invoice generated');	
				$this->db->where('trans_id', $id);
				$this->db->update('voucher_transaction', $data2);
	
				}

			if ($cgst_amount >= 0) {
				
				$data3 = array(
					'voucher_code' => $new_invoice_no,
					'amount' => $cgst_amount,
				);
				$this->db->where('voucher_code', $old_invoice_no);
				$this->db->where('trans_type', 'Sales GST');
				$this->db->where('narration', 'Sales CGST invoice generated');	
				$this->db->where('trans_id', $id);
				$this->db->update('voucher_transaction', $data3);
	
				}
			if ($sgst_amount >= 0) {
				$data4 = array(
					'voucher_code' => $new_invoice_no,
					'amount' => $sgst_amount,
				);
				$this->db->where('voucher_code', $old_invoice_no);
				$this->db->where('trans_type', 'Sales GST');
				$this->db->where('narration', 'Sales SGST invoice generated');	
				$this->db->where('trans_id', $id);
				$this->db->update('voucher_transaction', $data4);
			}

		}
			else {
				$data = array(
					'FromDate' => date('Y-m-d', strtotime($this->input->post('FromDate') ?? '')),
					'ToDate' => date('Y-m-d', strtotime($this->input->post('ToDate') ?? '')),
					'created_date' => date('Y-m-d'),
				);
		
				$this->db->where('InvoiceID', $id);
				$updated = $this->db->update('invoice_master', $data);						
			}

		if ($updated) {
			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 2, $page_name[1], 'invoice_master', 'InvoiceID', $id);
		}

		return $updated;
	}
	function update_invoices_for_reg_occupier($id)
	{	
		 $new_invoice_no = $this->input->post('invoice_no');
		$cgst_percentage = $this->input->post('cgst_per');
		$cgst_amount = $this->input->post('cgst_amount');
		$sgst_percentage = $this->input->post('sgst_per');
		$sgst_amount = $this->input->post('sgst_amount');
		$igst_amount = $this->input->post('igst_amount');
		$sub_total = $this->input->post('subtotal');
		$grand_total = $this->input->post('grandtotal');
		$uid = $this->session->userdata('user_id');
		$old_invoice_no = $this->input->post('old_invoice_no');
		$voucher_date = $this->input->post('invoice_date');
		$cgst_per = $this->input->post('cgst_per');
		$sgst_per = $this->input->post('sgst_per');
		$igst_per = $this->input->post('igst_per');

		$this->load->model('admin/finance_model');
		$temp = $this->finance_model->get_active_fin_year();
		$from = date('Y-m-d', strtotime($temp->from_date));
		$to   = date('Y-m-d', strtotime($temp->to_date));
		$inv_date = date('Y-m-d', strtotime($voucher_date));
		

		
		if ($inv_date >= $from && $inv_date <= $to) {		
		

		$data = array(

			'FromDate' => date('Y-m-d', strtotime($this->input->post('FromDate') ?? '')),
			'ToDate' => date('Y-m-d', strtotime($this->input->post('ToDate') ?? '')),
			 'InvoiceCode' => $new_invoice_no,
			'cgst_percentage' => $cgst_per,
			'sgst_percentage' => $sgst_per,
			'igst_percentage' => $igst_per,
			'cgst_amount' => $cgst_amount,
			'sgst_amount' => $sgst_amount,
			'igst_amount' => $igst_amount,
			'SubTotal' => $sub_total,
			'GrandTotal' => $grand_total,
			'created_by' => $uid,
			'created_date' => date('Y-m-d'),

		);

		$this->db->where('InvoiceID', $id);
		$updated = $this->db->update('invoice_master', $data);

		
		// debit entry
			$data1 = array(
				'voucher_code' => $new_invoice_no,
				'amount' => $sub_total,
			);
			$this->db->where('voucher_code', $old_invoice_no);
			 $this->db->where('trans_type', 'REG');
			 $this->db->where('narration', 'Registartion Charges');
			$this->db->where('trans_id', $id);
		
			 $this->db->update('voucher_transaction', $data1);
		//   $this->db->last_query();
		 
			if ($igst_amount >= 0) {
				
				$data2 = array(
					 'voucher_code' => $new_invoice_no,
					'amount' => $igst_amount,
				);
				$this->db->where('voucher_code', $old_invoice_no);
				 $this->db->where('trans_type', 'Sales GST');
				 $this->db->where('narration', 'Sales IGST');	
				$this->db->where('trans_id', $id);
				$this->db->update('voucher_transaction', $data2);
	
				}

			if ($cgst_amount >= 0) {
				
				$data3 = array(
					'voucher_code' => $new_invoice_no,
					'amount' => $cgst_amount,
				);
				$this->db->where('voucher_code', $old_invoice_no);
				 $this->db->where('trans_type', 'Sales GST');
				 $this->db->where('narration', 'Sales CGST');	
				$this->db->where('trans_id', $id);
				$this->db->update('voucher_transaction', $data3);
	
				}
			if ($sgst_amount >= 0) {
				$data4 = array(
					'voucher_code' => $new_invoice_no,
					'amount' => $sgst_amount,
				);
				$this->db->where('voucher_code', $old_invoice_no);
				 $this->db->where('trans_type', 'Sales GST');
				 $this->db->where('narration', 'Sales SGST');	
				$this->db->where('trans_id', $id);
				$this->db->update('voucher_transaction', $data4);
			}

		}
			else {
				$data = array(
					'FromDate' => date('Y-m-d', strtotime($this->input->post('FromDate') ?? '')),
					'ToDate' => date('Y-m-d', strtotime($this->input->post('ToDate') ?? '')),
					'created_date' => date('Y-m-d'),
				);
		
				$this->db->where('InvoiceID', $id);
				$updated = $this->db->update('invoice_master', $data);						
			}

		if ($updated) {
			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 2, $page_name[1], 'invoice_master', 'InvoiceID', $id);
		}

		return $updated;
	}

/* ///////////////////////////////////////////////////////////////////////////// */
}
