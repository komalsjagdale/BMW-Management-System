<?php

class Occupier_model extends CI_Model
{

	function __construct()
	{
		parent::__construct();
		$this->load->helper('barcodedetails_helper.php');
	}
	function get_next_code($prifix, $column, $table, $sublen)
	{
		$query = $this->db->query("select max(substr($column,$sublen))as count from $table where $column like '%$prifix%'");
		return $query->row('count');
	}
	function get_next_oc_code($code_prifix)
	{
		// $query = $this->db->query("select count(*) as count from certificatehistory where oc_code like '%$code_prifix%'");
		$query = $this->db->query("SELECT MAX(RIGHT(oc_code, 4)) AS max_no FROM certificatehistory WHERE oc_code LIKE '%$code_prifix%'");
		return $query->row('max_no');
	}


	function get_occupier_list()
	{
		//$query=$this->db->query("select * from bmwregistration");
		$query = $this->db->query("select b.*,d.name,c.category_name from bmwregistration b,division_data_entity d,category_data_entity c where b.occu_division=d.div_id and c.cat_id=b.occu_category");
		return $query->result();
	}
	function get_occupier_list_dashboard()
	{
		//$query=$this->db->query("select * from bmwregistration");
		$query = $this->db->query("select b.*,d.name,c.category_name from bmwregistration b,division_data_entity d,category_data_entity c where b.occu_division=d.div_id and c.cat_id=b.occu_category limit 10");
		return $query->result();
	}

	function get_occu_records()
	{
		//$query=$this->db->query("select occupier_id, cust_no, cust_code, occu_name from bmwregistration;");
		$query = $this->db->query("select occupier_id, cust_no, cust_code, occu_name,is_closed,discontinue_status from bmwregistration order by occu_name;");
		return $query->result();
	}

	function get_occu_details()
	{
		$occupier_id = $this->input->post('occupier_id');
		if ($occupier_id == '')
			$occupier_id = $this->uri->segment('3');
		$query = $this->db->query("select b.*, c.category_name, a.area_name, l.loc_name, d.name, r.route_name, w.ward_name, z.zonename from bmwregistration b, category_master c, area_data_entity a, location_data_entity l, division_data_entity d, ward_data_entity w, zone_master z, routemaster r where b.occu_category = c.cat_id and b.occu_area = a.area_id and b.occu_location_id = l.loc_id and b.occu_division = d.div_id and b.occu_ward = w.ward_id and b.zone = z.z_id and b.occu_route_id = r.route_master_id and b.occupier_id = '$occupier_id' ");
		return $query->result();
	}

	function find_cust_code($occu_id)
	{
		$query = $this->db->query("select cust_no from bmwregistration where occupier_id=$occu_id ;");
		return $query->row('cust_no');
	}

	function get_cust_code()
	{
		$query = $this->db->query("select max(cust_no) as rcount from bmwregistration;");
		return $query->row('rcount');
	}

	function get_ledger_records_for_drcr()
	{ // General ledger Accounts Name
		$query = $this->db->query("select gl.*, ag.group_name from general_ledger gl, account_group ag  where gl.group_no=ag.group_no and( group_name='Sundray debitors' or  group_name='Sundray creditors') ");
		return $query->result();
	}

	function get_records_sort_by_order()
	{
		$this->db->order_by("occu_name", "asc");
		$query = $this->db->get('bmwregistration');
		return $query->result();
	}

	function get_occupier_records_beds_change()
	{
		$occupier_id = $this->uri->segment('3');
		$query = $this->db->query("select cust_code,occu_name,occupier_id,beds_count as pbeds_cnt,beds_count as beds ,occu_registration  from bmwregistration r where r.occupier_id='$occupier_id' order by cust_code");
		return $query->result();
	}

	function get_category_code()
	{
		$category_id = $this->input->post('category_id');
		$query = $this->db->query("select category_name from category_data_entity where cat_id = '$category_id'");

		return $query->row('category_name');
	}

	function get_category_dis_records()
	{
		$occupier_id = $this->input->post('occupier_id');
		$query = $this->db->query("select category_name from category_data_entity c,bmwregistration r
		                         where r.occu_category=c.cat_id and r.cust_code='$occupier_id';");

		return $query->result();
	}

	function get_category_bedwise() //used in schema details for category group
	{
		$cat_id = $this->input->post('sub_category_id');
		$query = $this->db->query("select is_beded from category_master where category_master.cat_id = '$cat_id'");

		return $query->result();
	}

	function get_category_bedwise_by_name()
	{
		$cat_name = $this->input->post('cat_name');
		$query = $this->db->query("select is_beded from category_data_entity where category_data_entity.category_name = '$cat_name'");

		return $query->result();
	}

	function get_transpotation_charge()
	{
		$div_id = $this->input->post('div_id');
		$query = $this->db->query("select conveyance from division_data_entity where div_id = '$div_id'");

		return $query->row('conveyance');
	}

	function get_direct_billing($div_id)
	{

		$query = $this->db->query("select direct_billing from division_data_entity where division_data_entity.div_id = '$div_id'");
		return $query->row('direct_billing');
	}

	function get_division_change()
	{
		$div_id = $this->input->post('div_id');
		//$query= $this->db->query("select * from billing_schema_view,division_data_entity where division_data_entity.div_id = billing_schema_view.division_id and billing_schema_view.division_id = '$div_id'" );
		$query = $this->db->query("select category_name,billing_schema_id from  billing_schema_view d,category_data_entity c where c.cat_id=d.category_id and d.division_id='$div_id' group by category_name");

		return $query->result();
	}
	/*billing Rates details for occupier*/

	function get_fincial_year()
	{

		$query = $this->db->query("select to_date,from_date from financial_details where active=1;");
		return $query->result();
	}

	function get_discount_percentage()
	{
		$query = $this->db->query("select discount_rate_one,discount_rate_three from discount order by disc_app_date desc limit 1;");
		return $query->row('discount_rate_one');
	}

	function get_billing_rates_for_occupier()
	{
		$this->load->helper('myinterest');
		$this->load->helper('tax');
		$reg_date = $this->input->post('reg_date');
		$schema_id = $this->input->post('schema_id');
		$discount = '';
		$disc = '';
		$fin_year = $this->get_fincial_year();

		$discount = $this->get_discount_percentage();
		if (!empty($discount)) {
			$disc = ($discount / 100);
		} else {
			$disc = 0;
		}

		foreach ($fin_year as $row) {
			$from_date = $row->from_date;
			$to_date = $row->to_date;
		}

		$query = $this->db->query("select assured_rate_type,direct_billing,cor_sec_period,cor_sec_period_desc,cor_sec_amount,cor_sec_dep_type,billing_freq,
       pespl_sec_period,pespl_sec_period_desc,pespl_sec_dep_amount,pespl_sec_dep_type,bed_rate,monthly_charges,updated_date,datediff('$to_date','$reg_date')+1 as fin_days,'$disc' as discount,
        ((monthly_charges/(datediff('$from_date','$to_date')+1))*(datediff('$reg_date','$to_date')+1)) as fin_charges from billing_schema_view bs, division_data_entity d where bs.division_id=d.div_id and billing_schema_id='$schema_id' and updated_date <='$reg_date' order by updated_date desc limit 1;");
		return $query->result();
	}

	function get_occupier_prev_bal()
	{
		date_default_timezone_set('Asia/Kolkata');

		$occupier_id = $this->input->post('data_id');

		$from_date = date("Y-m-d");

		$query = $this->db->query("select cust_code,SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS opening_sum , Case when
				opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END as opening
				from bmwregistration, voucher_transactions v
				where r.occupier_id = v.OccupierID and
				r.occupier_id = '$occupier_id' and
				VoucherDate < '$from_date' 	");

		$data = $query->row('opening,opening_sum');
		//return $data;
		return $query->result();
	}



	function get_occupier_bag_descr()
	{
		date_default_timezone_set('Asia/Kolkata');

		$occupier_id = $this->input->post('data_id');

		$query = $this->db->query("select invoice_id
	from bag_sale_header
	where
	occupier_id = '$occupier_id'
	ORDER BY sale_date DESC LIMIT 1
	");

		$data = $query->row();

		if (empty($data)) {
			return array();
		}

		$invoice_id = $data->invoice_id;

		$query = $this->db->query("select bags_description
	from bag_sale_header, bag_sale_transaction_data_entity,bag_data_entity
	where bag_sale_header.invoice_id = bag_sale_transaction_data_entity.InvoiceID
	and bag_sale_transaction_data_entity.bag_id = bag_data_entity.bag_id
	and bag_sale_transaction_data_entity.InvoiceID = '$invoice_id'	");
		return $query->result();
	}


	function get_credit_notes()
	{
		date_default_timezone_set('Asia/Kolkata');

		$from_date = date('Y-m-d', strtotime($this->input->post('from')));
		$to_date = date('Y-m-d', strtotime($this->input->post('to')));

		$query = $this->db->query("select b.cust_no as cust_no
								from bmwregistration b
								order by b.cust_no desc
								limit 1;");

		if ($query->num_rows >= 1) {
			return $query->result();
		}
	}

	function get_receipt_register_with_dates()
	{		$ledger_type = $this->input->post('ledger_type');
		$covid_receipt = $this->input->post('covid_receipt');

		$divi = $this->input->post('division_id');
		$category = $this->input->post('category_id');
		$zone_id=$this->input->post('zone_id');
		$city_id = $this->input->post('city_id');
		$category_group=$this->input->post('category_group');

		$occupier_id = $this->input->post('occupier_id');
		$date_filter = $this->input->post('date_filter');
		$mpcb_zone = $this->input->post('mpcb_zone');
		$occu_ward = $this->input->post('occu_ward');
		$city = $this->input->post('occu_location_id');

		$area = $this->input->post('occu_area');
		$undertaking = $this->input->post('undertaking');

		$divicondition="";
		$categorycondition="";
		$wardcondition=""; $undertakingcondition = ""; $cat_group_condition="";

		$area_condition = "";
		$mpcbzonecondition = "";
		$city_con = "";
		$zonecondition = '';
		$citycondition = '';
		$occucondition = '';

		if ($city != '') {
			$city_con = "and r.occu_location_id='$city'";
		}
		if ($mpcb_zone != "") {
			$mpcbzonecondition = "and r.mpcb_zone='$mpcb_zone'";
		}
		if ($occu_ward != "") {
			$wardcondition = "and d.occu_ward = '$occu_ward'";
		}
		if ($undertaking != "") 
		$undertakingcondition = "and ed.undertaking='$undertaking'";	
else
$undertakingcondition="";
if($category_group != "" )
$cat_group_condition="and c.master_cat_id=$category_group";
else
$cat_group_condition = "";

		if ($divi != "")
			$divicondition = "and r.occu_division = $divi";

		if ($category != "")
			$categorycondition = "and r.occu_category='$category'";

		if ($zone_id != "")
			$zonecondition = "and r.zone='$zone_id'";

		if ($city_id != '') {
			$area_condition = "and r.occu_area='$city_id'";
		}
		if ($occupier_id != "")
			$occucondition = "and r.occupier_id = $occupier_id";

		$cash = $this->input->post('cash');
		$cheque = $this->input->post('cheque');
		$other = $this->input->post('other');
		$cancel = $this->input->post('cancel');
		$condition = "";

		//cash
		if ($cash == 'YES') {
			$cashcondition = 'cash';
		} else {
			$cashcondition = -1;
		}

		//cheque
		if ($cheque == 'NO') {
			$chequecondition = 'cheque';
		} else {
			$chequecondition = -1;
		}

		//other
		if ($other == 'False') {
			$othercondition = 'other';
			$onlinecondition = 'online';
		} else {
			$othercondition = -1;
			$onlinecondition = -1;
		}
		if ($cancel == '1') {
			$cancelcond = "";
		} else {
			$cancelcond = "and cancel=0";
		}

		if ($cash != '' || $cheque != '' || $other != '') {
			$condition = "and receipt_type IN ('$cashcondition','$chequecondition','$othercondition','$onlinecondition')";
		} else {
			$condition = "";
		}

		$status = "";

		if ($this->input->post('from') == '') {
			return;
		}
		$from_date = date('Y-m-d', strtotime($this->input->post('from')));
		$to_date = date('Y-m-d', strtotime($this->input->post('to')));
		$to_date = $to_date . " 23:59:59";
		if ($ledger_type == "3") //both
		{
			if ($covid_receipt == "1") // include covid receipt
				$Bag_condition = "";
			if ($covid_receipt == "2") // exclude covid receipt
				$Bag_condition = "and v.trans_type not in('CDR')";
			if ($covid_receipt == "3") // only covid receipt
				$Bag_condition = "and v.trans_type in('CDR')";
		} elseif ($ledger_type == "2") //bag & sticker
			$Bag_condition = "and v.trans_type in('Sticker Sale','Bag sale')";
		elseif ($ledger_type == "1") //service
		{
			if ($covid_receipt == "1") // include covid receipt
				$Bag_condition = "and v.trans_type not in('Sticker Sale','Bag sale')";
			if ($covid_receipt == "2") // exclude covid receipt
				$Bag_condition = "and v.trans_type not in('Sticker Sale','Bag sale','CDR')";
			if ($covid_receipt == "3") // only covid receipt
				$Bag_condition = "and v.trans_type in('CDR')";
		}

		if ($date_filter == 1)
			$date_condition = "and date(v.voucher_date) between '$from_date' and '$to_date'";
		else
			$date_condition = "and date(v.cheque_clearing_date) between '$from_date' and '$to_date'";

		// $query = $this->db->query("select one.*, two.online_collection from (select v.*, d.name as div_name,d.occu_ward ,is_closed,occu_closure_date,cust_code,occu_name, occu_category,occu_area from bmwregistration r, division_data_entity d, voucher_transaction v where r.occupier_id=v.occupier_id $date_condition and r.occu_division=d.div_id
        //              $condition $cancelcond $divicondition $categorycondition $zonecondition $area_condition $Bag_condition $occucondition $mpcbzonecondition $wardcondition $city_con and v.voucher_type in ('R','SD') and v.drcr_type='cr'  group by voucher_code order by d.name, r.occu_name,v.voucher_date)as one left join (select area_id, concat(FirstName,LastName) online_collection  from area_data_entity a, users u where a.supervisor=u.user_id)as two on (one.occu_area=two.area_id)");

		$query = $this->db->query("select one.*, two.online_collection from (select v.*,c.master_cat_id, ed.undertaking, d.name as div_name,d.occu_ward ,is_closed,occu_closure_date,cust_code,occu_name, occu_category,occu_area from bmwregistration r, division_data_entity d, voucher_transaction v, occupier_extra_details ed,category_data_entity c where r.occupier_id=v.occupier_id $date_condition and r.occu_division=d.div_id and r.occupier_id=ed.occupier_id and r.occu_category=c.cat_id 
		             $condition $cancelcond $divicondition $categorycondition $zonecondition $area_condition $Bag_condition $occucondition $mpcbzonecondition $wardcondition $city_con $undertakingcondition $cat_group_condition and v.voucher_type in ('R','SD') and v.drcr_type='cr'  group by voucher_code order by d.name, r.occu_name,v.voucher_date)as one left join (select area_id, concat(FirstName,LastName) online_collection  from area_data_entity a, users u where a.supervisor=u.user_id)as two on (one.occu_area=two.area_id)");

		return $query->result();
	}
	function get_cheque_return()
	{
		if ($this->input->post('from') == '') {
			return;
		}
		$from_date = date('Y-m-d', strtotime($this->input->post('from')));
		$to_date = date('Y-m-d', strtotime($this->input->post('to')));
		$occupier_id = $this->input->post('occupier_id');
		$category_id = $this->input->post('category_id');
		$occu_ward = $this->input->post('occu_ward');
		$zone = $this->input->post('zone');
		$mpcb_zone = $this->input->post('mpcb_zone');
		$occu_area = $this->input->post('city');
		$occu_location_id = $this->input->post('occu_location_id');
		$divi = $this->input->post('division');

		$wardcondition = "";
		$zonecondition = "";
		$mpcbzonecondition = "";
		$citycondition = "";
		$loccondition = "";
		$divicondition = "";
		$categorycondition = "";
		$occupiercondition = "";

		if ($divi != "")
			$divicondition = "and r.occu_division = $divi";
		else
			$divicondition = "";

		if ($occu_area != "")
			$citycondition = "and r.occu_area='$occu_area'";
		else
			$citycondition = "";
		if ($zone != "")
			$zonecondition = "and r.zone='$zone'";
		else
			$zonecondition = "";
		if ($mpcb_zone != "")
			$mpcbzonecondition = "and r.mpcb_zone='$mpcb_zone'";
		else
			$mpcbzonecondition = "";
		if ($occu_ward != "")
			$wardcondition = "and d.occu_ward = '$occu_ward'";
		else
			$wardcondition = "";
		if ($occu_location_id != "")
			$loccondition = "and occu_location_id='$occu_location_id'";
		else
			$loccondition = "";

		if ($category_id != "")
			$categorycondition = "and r.occu_category=$category_id ";
		if ($occupier_id != "")
			$occupiercondition = "and r.occupier_id=$occupier_id ";
		$cancel_inv = $this->input->post('cancel_inv');
		$cancelcondition = "";
		if ($cancel_inv == 1)
			$cancelcondition = "";
		else
			$cancelcondition = "and v.cancel=0";

		$close = 'No';

		$query = $this->db->query("select d.occu_ward,r.occu_area,r.zone,r.mpcb_zone, r.occu_location_id,is_closed,occu_closure_date,v.*,gl.account_name,cust_code,occu_name from bmwregistration r,general_ledger gl,voucher_transaction v,division_data_entity d
			where v.occupier_id = r.occupier_id and v.account_id=gl.account_id and r.occu_division=d.div_id $occupiercondition $cancelcondition
			$loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition
			and date(v.voucher_date) between '$from_date' and '$to_date' and v.drcr_type='dr' and v.voucher_type in('P','PSD')
			and (is_closed='NO' OR (is_closed='YES' AND occu_closure_date>'$from_date')) order by voucher_id,v.voucher_date asc");

		return $query->result();
	}
	function get_invoice_list_with_dates()
	{
		date_default_timezone_set('Asia/Kolkata');
		$from_date = date('Y-m-d', strtotime($this->input->post('from')));
		$to_date = date('Y-m-d', strtotime($this->input->post('to')));
		$invoice_type = $this->input->post('invoice_type');
		$cancel_inv = $this->input->post('cancel_inv');
		$billing_type=$this->input->post('billing_type');
		$category_group=$this->input->post('category_group');
		$taxcategory=$this->input->post('taxcategory');

		$occu_ward = $this->input->post('occu_ward');
		$zone = $this->input->post('zone');
		$mpcb_zone = $this->input->post('mpcb_zone');
		$occu_area = $this->input->post('city');
		$occu_location_id = $this->input->post('occu_location_id');
		$divi = $this->input->post('division');
		$category = $this->input->post('category');
		$undertaking = $this->input->post('undertaking');
		$occupier_id=$this->input->post('occupier_id');
		$rating_id=$this->input->post('rating_id');

		$undertakingcondition = "";$occupiercondition="";$ratecondition="";$InvoiceFrequency='';$cat_group_condition="";$TaxCategory = "";
		$cancelcondition = ""; $wardcondition = ""; $zonecondition = ""; $mpcbzonecondition = ""; $citycondition = ""; $loccondition = ""; $divicondition = ""; $categorycondition = "";
		if ($undertaking != "") 
		$undertakingcondition = "and e.undertaking='$undertaking'";	
else
$undertakingcondition="";
		if($occupier_id != "")
  $occupiercondition="and b.occupier_id='$occupier_id'";
else
  $occupiercondition="";
if($rating_id != "")
  $ratecondition="and o_rate.rating_id='$rating_id'";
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
	
		if ($category != "")
			$categorycondition = "and b.occu_category='$category'";
		else
			$categorycondition = "";
		if ($occu_area != "")
			$citycondition = "and b.occu_area='$occu_area'";
		else
			$citycondition = "";
		if ($zone != "")
			$zonecondition = "and b.zone='$zone'";
		else
			$zonecondition = "";
		if ($mpcb_zone != "")
			$mpcbzonecondition = "and b.mpcb_zone='$mpcb_zone'";
		else
			$mpcbzonecondition = "";
		if ($occu_ward != "")
			$wardcondition = "and d.occu_ward = '$occu_ward'";
		else
			$wardcondition = "";
		if ($occu_location_id != "")
			$loccondition = "and occu_location_id='$occu_location_id'";
		else
			$loccondition = "";
		if ($divi != "")
			$divicondition = "and b.occu_division = $divi";
		else
			$divicondition = "";

		if ($cancel_inv == 1)
			$cancelcondition = "";
		else if ($cancel_inv == 2)
			$cancelcondition = "and i.cancel=0";
		else if ($cancel_inv == 3)
			$cancelcondition = "and i.cancel!=0";

		$invoiceTypeCondition = "";

		if ($invoice_type == 1) {	//Registration Invoice
			$invoiceTypeCondition = "and i.voucher_code LIKE '%/REG%' and i.narration='Registartion Charges'";
		} elseif ($invoice_type == 2) {	//Bag Sale Incoice
			$invoiceTypeCondition = "and i.voucher_type='S' and trans_type='Bag sale'";
		} elseif ($invoice_type == 3) {	//Barcode Invoice
			$invoiceTypeCondition = "and i.voucher_type='S' and trans_type='Sticker Sale' ";
		} elseif ($invoice_type == 4) {	//Excess At Invoice
			$invoiceTypeCondition = "and i.voucher_type='S' and i.voucher_code LIKE '%/EX/%'";
		} elseif ($invoice_type == 5) {	//Yearly/Monthly Invoice
			//and i.voucher_code LIKE '%/S/%'
			$invoiceTypeCondition = "and i.voucher_type='S'  and i.narration='invoice generated'";
		} elseif ($invoice_type == 6) {	//COVID Invoice
			$invoiceTypeCondition = "and i.voucher_code LIKE '%/CD/%'";
		}

	// 	if ($invoice_type == 3 || $invoice_type == 2) {
	// 		$query = $this->db->query("select five.zonename, four.cgst,one.*, (CASE
    //      WHEN trans_type='Bag sale' THEN SubTotal
    //      WHEN trans_type='Sticker Sale' THEN Total
    //      ELSE amount
    //   END) as GrandTotal,
	// if(two.InvoiceNo,two.InvoiceNo,three.InvoiceCode) as InvoiceNo from (select occu_division, occu_category, voucher_code as InvoiceCode, voucher_date as InvoiceDate, cancel as IsCancelled ,cust_code,occu_name,gst_number,pan_number, amount,trans_type, narration,trans_id, d.name as divname, voucher_date as fromdate, voucher_date as todate,occu_add1,coalesce(occu_add2,'') as occu_add2 ,coalesce(occu_add3,'') as occu_add3,coalesce(occu_add4,'') as occu_add4,occu_pin, b.occu_area,b.mpcb_zone,b.occu_location_id,b.zone from voucher_transaction i,
    //     bmwregistration b, division_data_entity d where b.occupier_id=i.occupier_id and b.occu_division=d.div_id and voucher_date between '$from_date' and '$to_date 23:59:59' and i.drcr_type='dr' $invoiceTypeCondition $cancelcondition $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition)as one left join(select InvoiceNo,invoice_id,sale_totalvalue,SubTotal from bag_sale_header where sale_date between '$from_date' and '$to_date')as two on(one.trans_id=two.invoice_id) left join(select  InvoiceID, InvoiceCode,Total,net_total from barcodeinvmaster where InvoiceDate between '$from_date' and '$to_date')as three on(one.trans_id=three.InvoiceID) left join (select amount as cgst, trans_id, voucher_code from voucher_transaction where drcr_type='dr' and (voucher_type='Sales CGST' OR voucher_type='Sales GST') and voucher_date between '$from_date' and '$to_date 23:59:59')as four on(one.trans_id=four.trans_id) left join(select * from zone_master)as five on(one.zone=five.z_id) group by trans_id order by InvoiceDate, one.InvoiceCode ");
	// 	} 
	// 	else {
	// 		$query = $this->db->query("select five.zonename, four.cgst,one.*, (CASE
    //      WHEN trans_type='Bag sale' THEN sale_totalvalue
    //      WHEN trans_type='Sticker Sale' THEN net_total
    //      ELSE amount1
    //   END) as GrandTotal,
	// if(two.InvoiceNo,two.InvoiceNo,three.InvoiceCode) as InvoiceNo from (select occu_division, occu_category, voucher_code as InvoiceCode, voucher_date as InvoiceDate, cancel as IsCancelled ,cust_code,occu_name,gst_number,pan_number, sum(amount) as amount1,trans_type, narration,trans_id, d.name as divname, m.fromdate, m.todate,occu_add1,coalesce(occu_add2,'') as occu_add2 ,coalesce(occu_add3,'') as occu_add3,coalesce(occu_add4,'') as occu_add4,occu_pin,b.occu_area,b.mpcb_zone,b.occu_location_id, b.zone from voucher_transaction i,
    //     bmwregistration b, division_data_entity d, invoice_master m where b.occupier_id=i.occupier_id and b.occu_division=d.div_id and m.InvoiceCode=i.voucher_code and voucher_date between '$from_date' and '$to_date 23:59:59' and i.drcr_type='dr' $invoiceTypeCondition $cancelcondition $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition group by voucher_code)as one left join(select InvoiceNo,invoice_id,sale_totalvalue from bag_sale_header where sale_date between '$from_date' and '$to_date')as two on(one.trans_id=two.invoice_id) left join(select  InvoiceID, InvoiceCode,net_total from barcodeinvmaster where InvoiceDate between '$from_date' and '$to_date')as three on(one.trans_id=three.InvoiceID) left join (select amount as cgst, voucher_code from voucher_transaction where drcr_type='dr' and voucher_type='Sales CGST' and voucher_date between '$from_date' and '$to_date 23:59:59')as four on(one.InvoiceCode=four.voucher_code) left join(select * from zone_master)as five on(one.zone=five.z_id) order by InvoiceDate, one.InvoiceCode ");
	// 	}

	if ($invoice_type == 3 || $invoice_type == 2) {
		$query = $this->db->query("select five.zonename, four.cgst,one.*, (CASE
		WHEN trans_type='Bag sale' THEN SubTotal
		WHEN trans_type='Sticker Sale' THEN Total
		ELSE amount
	END) as GrandTotal,
	if(two.InvoiceNo,two.InvoiceNo,three.InvoiceCode) as InvoiceNo from (select occu_division, occu_category, voucher_code as InvoiceCode, voucher_date as InvoiceDate, cancel as IsCancelled ,cust_code,occu_name,gst_number,pan_number, amount,trans_type, narration,trans_id, d.name as divname, voucher_date as fromdate, voucher_date as todate,occu_add1,coalesce(occu_add2,'') as occu_add2 ,coalesce(occu_add3,'') as occu_add3,coalesce(occu_add4,'') as occu_add4,occu_pin, b.occu_area,b.mpcb_zone,b.occu_location_id,b.zone,c.master_cat_id,e.InvoiceFrequency,e.TaxCategory,e.undertaking from voucher_transaction i,
	bmwregistration b, division_data_entity d,category_data_entity c,occupier_extra_details e,occupier_ratings o_rate where b.occupier_id=i.occupier_id and b.occu_division=d.div_id and b.occu_category = c.cat_id and b.occupier_id=e.occupier_id and e.rating_id = o_rate.rating_id and voucher_date between '$from_date' and '$to_date 23:59:59' and i.drcr_type='dr' $invoiceTypeCondition $cancelcondition $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $InvoiceFrequency $cat_group_condition $TaxCategory $undertakingcondition $occupiercondition $ratecondition)as one left join(select InvoiceNo,invoice_id,sale_totalvalue,SubTotal from bag_sale_header where sale_date between '$from_date' and '$to_date')as two on(one.trans_id=two.invoice_id) left join(select  InvoiceID, InvoiceCode,Total,net_total from barcodeinvmaster where InvoiceDate between '$from_date' and '$to_date')as three on(one.trans_id=three.InvoiceID) left join (select amount as cgst, trans_id, voucher_code from voucher_transaction where drcr_type='dr' and (voucher_type='Sales CGST' OR voucher_type='Sales GST') and voucher_date between '$from_date' and '$to_date 23:59:59')as four on(one.trans_id=four.trans_id) left join(select * from zone_master)as five on(one.zone=five.z_id) group by trans_id order by InvoiceDate, one.InvoiceCode ");
	}

	else {

		$query = $this->db->query("select five.zonename, four.cgst,one.*, (CASE
		WHEN trans_type='Bag sale' THEN sale_totalvalue
		WHEN trans_type='Sticker Sale' THEN net_total
		ELSE amount1
	 END) as GrandTotal,
   if(two.InvoiceNo,two.InvoiceNo,three.InvoiceCode) as InvoiceNo from (select occu_division, occu_category, voucher_code as InvoiceCode, voucher_date as InvoiceDate, cancel as IsCancelled ,cust_code,occu_name,gst_number,pan_number, sum(amount) as amount1,trans_type, narration,trans_id, d.name as divname, m.fromdate, m.todate,occu_add1,coalesce(occu_add2,'') as occu_add2 ,coalesce(occu_add3,'') as occu_add3,coalesce(occu_add4,'') as occu_add4,occu_pin,b.occu_area,b.mpcb_zone,b.occu_location_id, b.zone,c.master_cat_id,e.InvoiceFrequency,e.TaxCategory from voucher_transaction i,
	   bmwregistration b, division_data_entity d,category_data_entity c,occupier_extra_details e, invoice_master m,occupier_ratings o_rate where b.occupier_id=i.occupier_id and b.occu_division=d.div_id and b.occu_category = c.cat_id and b.occupier_id=e.occupier_id and m.InvoiceCode=i.voucher_code and e.rating_id = o_rate.rating_id and voucher_date between '$from_date' and '$to_date 23:59:59' and i.drcr_type='dr' $invoiceTypeCondition $cancelcondition $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $InvoiceFrequency $cat_group_condition $TaxCategory $undertakingcondition $occupiercondition $ratecondition group by voucher_code)as one left join(select InvoiceNo,invoice_id,sale_totalvalue from bag_sale_header where sale_date between '$from_date' and '$to_date')as two on(one.trans_id=two.invoice_id) left join(select  InvoiceID, InvoiceCode,net_total from barcodeinvmaster where InvoiceDate between '$from_date' and '$to_date')as three on(one.trans_id=three.InvoiceID) left join (select amount as cgst, voucher_code from voucher_transaction where drcr_type='dr' and voucher_type='Sales CGST' and voucher_date between '$from_date' and '$to_date 23:59:59')as four on(one.InvoiceCode=four.voucher_code) left join(select * from zone_master)as five on(one.zone=five.z_id) order by InvoiceDate, one.InvoiceCode ");
	  
	}

		return $query->result();
	}

	function get_debit_notes_with_dates()
	{
		if ($this->input->post('from') == '') {
			return;
		}

		$from_date = date('Y-m-d', strtotime($this->input->post('from')));
		$to_date = date('Y-m-d', strtotime($this->input->post('to')));
		$occu_ward = $this->input->post('occu_ward');
		$zone = $this->input->post('zone');
		$mpcb_zone = $this->input->post('mpcb_zone');
		$occu_area = $this->input->post('city');
		$occu_location_id = $this->input->post('occu_location_id');
		$divi = $this->input->post('division');
		$category = $this->input->post('category');

		$occupier_id = $this->input->post('occupier_id');
		// $divi=$this->input->post('division_id');
		// $category_id =$this->input->post('category_id');
		// $zone_id = $this->input->post('zone_id');

		// $divicondition="";
		// $categorycondition="";
		$occupiercondition = "";
		// $zone_condition="";

		$wardcondition = "";
		$zonecondition = "";
		$mpcbzonecondition = "";
		$citycondition = "";
		$loccondition = "";
		$divicondition = "";
		$categorycondition = "";

		if ($category != "")
			$categorycondition = "and r.occu_category='$category'";
		else
			$categorycondition = "";

		if ($occu_area != "")
			$citycondition = "and r.occu_area='$occu_area'";
		else
			$citycondition = "";
		if ($zone != "")
			$zonecondition = "and r.zone='$zone'";
		else
			$zonecondition = "";
		if ($mpcb_zone != "")
			$mpcbzonecondition = "and r.mpcb_zone='$mpcb_zone'";
		else
			$mpcbzonecondition = "";
		if ($occu_ward != "")
			$wardcondition = "and d.occu_ward = '$occu_ward'";
		else
			$wardcondition = "";
		if ($occu_location_id != "")
			$loccondition = "and occu_location_id='$occu_location_id'";
		else
			$loccondition = "";
		if ($divi != "")
			$divicondition = "and r.occu_division = $divi";
		else
			$divicondition = "";
		// if($divi != "" )
		//     $divicondition="and r.occu_division = $divi";
		// if($category_id != "")
		// 	 $categorycondition="and r.occu_category=$category_id ";
		if ($occupier_id != "")
			$occupiercondition = "and r.occupier_id=$occupier_id ";
		// if($zone_id!='')
		// 	$zone_condition="and r.zone='$zone_id'";

		$cancel_inv = $this->input->post('cancel_inv');
		$cancelcondition = "";
		if ($cancel_inv == 1)
			$cancelcondition = "";
		else
			$cancelcondition = "and v.cancel=0";
		//and (is_closed='0' OR (is_closed='1' AND occu_closure_date>'$from_date'))
		$query = $this->db->query("select d.occu_ward,r.occu_area,r.zone,r.mpcb_zone, r.occu_location_id,is_closed,occu_closure_date,v.*,gl.account_name,cust_code,occu_name,r.zone,d.name, a.area_name from bmwregistration r,general_ledger gl,voucher_transaction v,division_data_entity d, zone_master z, area_data_entity a
			where v.occupier_id = r.occupier_id and v.account_id=gl.account_id and r.occu_division=d.div_id and a.area_id=r.occu_area and r.zone=z.z_id $occupiercondition $cancelcondition$divicondition
			$categorycondition
			$wardcondition
			$loccondition
			$zonecondition
			$mpcbzonecondition
			$citycondition
			
			and date(v.voucher_date) between '$from_date' and '$to_date' and v.drcr_type='dr' and v.voucher_type = 'D' and v.cancel=0  order by voucher_id,v.voucher_date asc");

		return $query->result();
	}

	function get_credit_notes_with_dates()
	{
		if ($this->input->post('from') == '') {
			return;
		}

		$from_date = date('Y-m-d', strtotime($this->input->post('from')));
		$to_date = date('Y-m-d', strtotime($this->input->post('to'))) . ' 23:59:59';
		$occu_ward = $this->input->post('occu_ward');
		$zone = $this->input->post('zone');
		$mpcb_zone = $this->input->post('mpcb_zone');
		$occu_area = $this->input->post('city');
		$occu_location_id = $this->input->post('occu_location_id');
		$divi = $this->input->post('division');
		$category = $this->input->post('category');

		$occupier_id = $this->input->post('occupier_id');
		// $divi=$this->input->post('division_id');
		// $category_id =$this->input->post('category_id');
		// $zone_id = $this->input->post('zone_id');

		// $divicondition="";
		// $categorycondition="";
		$occupiercondition = "";
		$wardcondition = "";
		$zonecondition = "";
		$mpcbzonecondition = "";
		$citycondition = "";
		$loccondition = "";
		$divicondition = "";
		$categorycondition = "";

		// $zone_condition="";

		// if($divi != "" )
		//     		$divicondition="and r.occu_division = $divi";
		// if($category_id != "")
		// 	 $categorycondition="and r.occu_category=$category_id ";
		if ($occupier_id != "")
			$occupiercondition = "and r.occupier_id=$occupier_id ";
		// if($zone_id!='')
		// 	$zone_condition="and r.zone='$zone_id'";

		if ($category != "")
			$categorycondition = "and r.occu_category='$category'";
		else
			$categorycondition = "";
		if ($occu_area != "")
			$citycondition = "and r.occu_area='$occu_area'";
		else
			$citycondition = "";
		if ($zone != "")
			$zonecondition = "and r.zone='$zone'";
		else
			$zonecondition = "";
		if ($mpcb_zone != "")
			$mpcbzonecondition = "and r.mpcb_zone='$mpcb_zone'";
		else
			$mpcbzonecondition = "";
		if ($occu_ward != "")
			$wardcondition = "and d.occu_ward = '$occu_ward'";
		else
			$wardcondition = "";
		if ($occu_location_id != "")
			$loccondition = "and occu_location_id='$occu_location_id'";
		else
			$loccondition = "";
		if ($divi != "")
			$divicondition = "and r.occu_division = $divi";
		else
			$divicondition = "";

		$cancel_inv = $this->input->post('cancel_inv');
		$cancelcondition = "";
		if ($cancel_inv == 1)
			$cancelcondition = "";
		else
			$cancelcondition = "and v.cancel=0";

		$query = $this->db->query("select one.*, two.amount as credit_CGST_amt, three.amount as credit_SGST_amt from (select is_closed,occu_closure_date,v.*,gl.account_name,cust_code,occu_name,r.zone,r.occu_area,r.mpcb_zone, r.occu_location_id,d.occu_ward,d.name, a.area_name from bmwregistration r,general_ledger gl,voucher_transaction v,division_data_entity d, zone_master z, area_data_entity a
			where v.occupier_id = r.occupier_id and v.account_id=gl.account_id and r.occu_division=d.div_id and a.area_id=r.occu_area and r.zone=z.z_id  $occupiercondition $cancelcondition $divicondition
			$categorycondition
			$wardcondition
			$loccondition
			$zonecondition
			$mpcbzonecondition
			$citycondition
			and date(v.voucher_date) between '$from_date' and '$to_date' and v.drcr_type='cr' and v.voucher_type = 'C'
			order by voucher_id,v.voucher_date asc)as one left join(select voucher_code, amount from voucher_transaction where voucher_type='Credit CGST' and drcr_type='cr' and date(voucher_date) between '$from_date' and '$to_date')as two on(one.voucher_code=two.voucher_code) left join(select voucher_code, amount from voucher_transaction where voucher_type='Credit SGST' and drcr_type='cr' and date(voucher_date) between '$from_date' and '$to_date')as three on(one.voucher_code=three.voucher_code)  order by voucher_id,voucher_date asc");

		return $query->result();
	}

	function get_security_deposite_with_dates()
	{
		if ($this->input->post('from') == '') {
			return;
		}

		$from_date = date('Y-m-d', strtotime($this->input->post('from')));
		$to_date = date('Y-m-d', strtotime($this->input->post('to')));
		$occu_ward = $this->input->post('occu_ward');
		$zone = $this->input->post('zone');
		$mpcb_zone = $this->input->post('mpcb_zone');
		$occu_area = $this->input->post('city');
		$occu_location_id = $this->input->post('occu_location_id');
		$divi = $this->input->post('division');
		$category = $this->input->post('category');

		$occupier_id = $this->input->post('occupier_id');
		$occupiercondition = "";
		$wardcondition = "";
		$zonecondition = "";
		$mpcbzonecondition = "";
		$citycondition = "";
		$loccondition = "";
		$divicondition = "";
		$categorycondition = "";
		if ($category != "")
			$categorycondition = "and r.occu_category='$category'";
		else
			$categorycondition = "";
		if ($occu_area != "")
			$citycondition = "and r.occu_area='$occu_area'";
		else
			$citycondition = "";
		if ($zone != "")
			$zonecondition = "and r.zone='$zone'";
		else
			$zonecondition = "";
		if ($mpcb_zone != "")
			$mpcbzonecondition = "and r.mpcb_zone='$mpcb_zone'";
		else
			$mpcbzonecondition = "";
		if ($occu_ward != "")
			$wardcondition = "and d.occu_ward = '$occu_ward'";
		else
			$wardcondition = "";
		if ($occu_location_id != "")
			$loccondition = "and occu_location_id='$occu_location_id'";
		else
			$loccondition = "";
		if ($divi != "")
			$divicondition = "and r.occu_division = $divi";
		else
			$divicondition = "";
		if ($occupier_id != "")
			$occupiercondition = "and r.occupier_id=$occupier_id ";

		$query = $this->db->query("select r.occu_area,r.zone,r.mpcb_zone, r.occu_location_id,d.occu_ward,is_closed,occu_closure_date,v.*, gl.account_name,cust_code,occu_name from bmwregistration r,voucher_transaction v,general_ledger gl,division_data_entity d
			where v.occupier_id = r.occupier_id and v.account_id=gl.account_id and r.occu_division=d.div_id  $occupiercondition $categorycondition $citycondition $zonecondition $mpcbzonecondition $divicondition $loccondition $wardcondition
			and date(v.voucher_date) between '$from_date' and '$to_date' and v.drcr_type='cr' and v.voucher_type = 'SD'
			and (is_closed='NO' OR (is_closed='YES' AND occu_closure_date>'$from_date')) order by voucher_id,v.voucher_date asc");

		return $query->result();
	}

	function get_occupier_reg_no()
	{
		$query = $this->db->query("select b.cust_no as cust_no
								from bmwregistration b
								order by b.cust_no desc
								limit 1;");

		if ($query->num_rows >= 1) {
			return ($query->row('cust_no'));
		}
	}

	function get_occupier_ledger_id($occupier_id)
	{
		$query = $this->db->query("select b.ledger_id as ledger_id
								from bmwregistration b	where b.occupier_id = '$occupier_id'");
		return $query->row('ledger_id');
	}


	function get_occupier_diplay_name()
	{
		$occupier_id = $this->uri->segment('3');
		$query = $this->db->query("select cust_code,occu_name from bmwregistration b where b.occupier_id = '$occupier_id' ");
		return $query->result();
	}

	// sales b_sticker
	function get_occupier_diplay_name_sales_bstikcer()
	{
		$occupier_id = $this->uri->segment('4');
		$query = $this->db->query("select cust_code,occu_name from bmwregistration b where b.occupier_id = '$occupier_id' ");
		return $query->result();
	}

	function get_occu_diplay_name($occupier_id)
	{
		$query = $this->db->query("select cust_code,occu_name from bmwregistration b where b.occupier_id = '$occupier_id' ");
		return $query->result();
	}

	function get_occupier_diplay_name_address($occupier_id)
	{
		$query = $this->db->query("select cust_code,occu_name,occu_add1,coalesce(occu_add2,'') as occu_add2 ,coalesce(occu_add3,'') as occu_add3,coalesce(occu_add4,'') as occu_add4,occu_pin from bmwregistration b where b.occupier_id = '$occupier_id'");
		return $query->result();
	}
	function get_occupier_code($prefix)
	{
		if ($this->session->userdata('company_unique_code') == 'MH08') //for latur
		{
			$query = $this->db->query("select b.cust_code as cust_code from bmwregistration b where cust_code like '$prefix%' and occupier_id>1484 order by b.cust_code desc limit 1");
		} else {
			$query = $this->db->query("select b.cust_code as cust_code from bmwregistration b where cust_code like '$prefix%' order by b.cust_code desc limit 1");
		}
		return $cust_code = $query->row('cust_code');
	}

	function get_occupier_summary_count()
	{
		date_default_timezone_set('Asia/Kolkata');
		$from_date = date('Y-m-d', strtotime($this->input->post('from')));
		$divi=$this->input->post('division');
		$occu_ward=$this->input->post('occu_ward');
		$occu_location_id=$this->input->post('occu_location_id');
		$undertaking = $this->input->post('undertaking');
		$zone=$this->input->post('zone');
		$mpcb_zone=$this->input->post('mpcb_zone');
		$occu_area=$this->input->post('city');

		$citycondition=""; $divicondition=""; $wardcondition=""; $loccondition="";$undertakingcondition = ""; $mpcbzonecondition = ""; $zonecondition = "";

		if($occu_area != "" )
		$citycondition="and r.occu_area = $occu_area ";

		if($divi != "" )
		$divicondition="and r.occu_division = $divi";
	else
		$divicondition="";
		if($occu_ward != "")
			 $wardcondition="and d.occu_ward = '$occu_ward'";
			else
			$wardcondition="";
		if($occu_location_id != "")
			$loccondition="and occu_location_id='$occu_location_id'";
		else
		$loccondition="";

		if($zone != "")
			$zonecondition="and r.zone='$zone'";
		else
			$zonecondition="";
			if($mpcb_zone != "")
			$mpcbzonecondition="and r.mpcb_zone='$mpcb_zone'";
		else
			$mpcbzonecondition="";
			if ($undertaking != "") 
			$undertakingcondition = "and e.undertaking='$undertaking'";	
	else
	$undertakingcondition="";

		$query = $this->db->query("select * from category_master order by category_name asc");
		$cat_id = $query->result();

		$total_conditions1 = ""; $total_conditions2 = ""; 

		// foreach ($cat_id as $r):
		// 	$c = $r->cat_id;
		// 	if($c==18)
		// 	{
		// 		$total_conditions1 = $total_conditions1 . '' . "SUM(CASE WHEN c.master_cat_id = '$c' and e.undertaking!='Government' and beds_count<50 THEN beds_count ELSE 0 END) AS count1$c, SUM(CASE WHEN c.master_cat_id = '$c' and e.undertaking!='Government' and beds_count between '51'  and '500' THEN beds_count ELSE 0 END) AS count2$c,SUM(CASE WHEN c.master_cat_id = '$c' and e.undertaking!='Government' and beds_count>500 THEN beds_count ELSE 0 END) AS count3$c,";
		// 		$total_conditions2 = $total_conditions2 . '' . "SUM(CASE WHEN c.master_cat_id = '$c' and e.undertaking='Government' and beds_count<50 THEN beds_count ELSE 0 END) AS count1gov$c, SUM(CASE WHEN c.master_cat_id = '$c' and e.undertaking='Government' and beds_count between '51'  and '500' THEN beds_count ELSE 0 END) AS count2gov$c,SUM(CASE WHEN c.master_cat_id = '$c' and e.undertaking='Government' and beds_count>500 THEN beds_count ELSE 0 END) AS count3gov$c,";
		// 	}
		// 	else
		// 	{
		// 		$total_conditions1 = $total_conditions1 . '' . "SUM(CASE WHEN c.master_cat_id = '$c' and beds_count<50 THEN beds_count ELSE 0 END) AS count1$c, SUM(CASE WHEN c.master_cat_id = '$c' and beds_count between '51'  and '500' THEN beds_count ELSE 0 END) AS count2$c,SUM(CASE WHEN c.master_cat_id = '$c' and beds_count>500 THEN beds_count ELSE 0 END) AS count3$c,";
		// 		// $total_conditions2 = '';
		// 	}
		// endforeach;

		foreach ($cat_id as $r):
			$c = $r->cat_id;
			if($c==18)
			{
				$total_conditions1 = $total_conditions1 . '' . "SUM(CASE WHEN c.master_cat_id = '$c' and e.undertaking!='Government' and beds_count between '0'  and '49' THEN beds_count ELSE 0 END) AS count1$c, SUM(CASE WHEN c.master_cat_id = '$c' and e.undertaking!='Government' and beds_count between '50'  and '500' THEN beds_count ELSE 0 END) AS count2$c,SUM(CASE WHEN c.master_cat_id = '$c' and e.undertaking!='Government' and beds_count>500 THEN beds_count ELSE 0 END) AS count3$c,";
				$total_conditions2 = $total_conditions2 . '' . "SUM(CASE WHEN c.master_cat_id = '$c' and e.undertaking='Government' and beds_count between '0'  and '49' THEN beds_count ELSE 0 END) AS count1gov$c, SUM(CASE WHEN c.master_cat_id = '$c' and e.undertaking='Government' and beds_count between '50'  and '500' THEN beds_count ELSE 0 END) AS count2gov$c,SUM(CASE WHEN c.master_cat_id = '$c' and e.undertaking='Government' and beds_count>500 THEN beds_count ELSE 0 END) AS count3gov$c,";
			}
			else
			{
				$total_conditions1 = $total_conditions1 . '' . "SUM(CASE WHEN c.master_cat_id = '$c' and beds_count between '0'  and '49' THEN beds_count ELSE 0 END) AS count1$c, SUM(CASE WHEN c.master_cat_id = '$c' and beds_count between '50'  and '500' THEN beds_count ELSE 0 END) AS count2$c,SUM(CASE WHEN c.master_cat_id = '$c' and beds_count>500 THEN beds_count ELSE 0 END) AS count3$c,";
				// $total_conditions2 = '';
			}
		endforeach;

		$query = $this->db->query("select d.name as divisionname, $total_conditions1 $total_conditions2 occu_registration,r.occu_closure_date,r.is_closed,SUM(r.beds_count) AS beds_count, count(*) as total_count,r.occu_division,r.mpcb_zone,r.zone,occu_location_id,d.occu_ward,e.undertaking FROM division_data_entity d, bmwregistration r, category_data_entity c,occupier_extra_details e where r.occu_division = d.div_id and c.cat_id = r.occu_category and r.occupier_id=e.occupier_id
		$citycondition $divicondition $wardcondition $loccondition $undertakingcondition $mpcbzonecondition $zonecondition and (r.is_closed = '0' OR (r.is_closed >= '1' and occu_closure_date>'$from_date')) and r.occu_registration <='$from_date' group by d.name");
	
		return $query->result();
	}

	function get_occupier_summary_count_as_on_date()
	{
		$sel_date = $this->input->post('sel_date');

		$query = $this->db->query("select division_data_entity.name as divisionname,
		 SUM(CASE WHEN bmwregistration.occu_category = 1 THEN 1 ELSE 0 END) AS nursery_count,
		 SUM(CASE WHEN bmwregistration.occu_category = 2 THEN 1 ELSE 0 END) AS bloodbank_count,
		 SUM(CASE WHEN bmwregistration.occu_category = 3 THEN 1 ELSE 0 END) AS pathlab_count,
		 SUM(CASE WHEN bmwregistration.occu_category = 4 THEN 1 ELSE 0 END) AS dispensary_count,
		 SUM(CASE WHEN bmwregistration.occu_category = 5 THEN 1 ELSE 0 END) AS dentist_count,
		 SUM(CASE WHEN bmwregistration.occu_category >= 6 THEN 1 ELSE 0 END) AS other_count,
		 SUM(bmwregistration.beds_count) AS beds_count,
		 count(*) as total_count
		 FROM division_data_entity, bmwregistration
		 where bmwregistration.occu_division = division_data_entity.div_id and
 	    bmwregistration.is_closed = 'NO'
 	    and bmwregistration.occu_registration <= '$sel_date'
 		group by division_data_entity.name;");

		return $query->result();
	}

	function get_name_records()
	{
		$this->db->select('occu_name,occupier_id')->from('bmwregistration')->order_by("occu_name", "asc");
		$query = $this->db->get();
		return $query->result();
	}

	function get_records_by_id_as_row($id)
	{

		$this->db->where('occupier_id', $id);
		$query = $this->db->get('bmwregistration');

		return $query->row('occu_name');
	}

	function get_ledger_id_by_id_as_row($id)
	{
		$this->db->where('occupier_id', $id);
		$query = $this->db->get('bmwregistration');
		return $query->row('ledger_id');
	}

	function get_occupier_code_as_row($id)
	{
		$this->db->where('occupier_id', $id);
		$query = $this->db->get('bmwregistration');
		return $query->row('cust_code');
	}

	function get_occupier_cust_no_as_row($id)
	{

		$query = $this->db->query("select cust_no from bmwregistration where occupier_id='$id';");
		return $query->row('cust_no');
	}

	function get_occupier_id_from_code_as_row($id)
	{

		$this->db->where('cust_code', $id);
		$query = $this->db->get('bmwregistration');
		return $query->row('occupier_id');
	}

	function get_occupier_name($id)
	{

		$this->db->where('occupier_id', $id);
		$query = $this->db->get('bmwregistration');

		return $query->row('occu_name');
	}

	function get_records()
	{
		$this->db->order_by("cust_code", "asc");
		$query = $this->db->get('bmwregistration');
		return $query->result();
	}


	function get_records_by_id($id)
	{

		$this->db->where('occupier_id', $id);
		$query = $this->db->get('bmwregistration');

		return $query->result();
	}

	function get_records_by_code($id)
	{
		// $query=$this->db->query("select one.*, two.latitude, two.longitude, two.spcb_no, two.hcf_type, two.codestring, two.registered, hcfkey from (select * from bmwregistration where occupier_id = '$id')as one left join(select * from hcf_cpcb_data where occupier_id = '$id')as two on(1=1)");
		// $query=$this->db->query("select one.*, two.latitude, two.longitude, two.spcb_no, two.hcf_type, two.codestring,two.category_group,two.registered,hcfkey,three.general_other_bed, three.maternity,three.icu_nicu_bed,three.special_beds from (select * from bmwregistration where occupier_id = '$id')as one 
		// left join (select * from hcf_cpcb_data where occupier_id = '$id')as two on one.occupier_id=two.occupier_id
		// left join (select * from occupier_bed_data_entity where occu_id = '$id')as three on two.occupier_id=three.occu_id");
		// $query=$this->db->query("select five.category_group, five.hcf_type, one.*, two.latitude, two.longitude, two.spcb_no, two.hcf_type, two.codestring,two.registered,hcfkey,three.general_other_bed, three.maternity,three.icu_nicu_bed,three.special_beds,four.dr_birth_date,four.undertaking,four.satelite_station,four.rating_id from (select * from bmwregistration where occupier_id = '$id')as one  left join (select * from hcf_cpcb_data where occupier_id = '$id')as two on(one.occupier_id=two.occupier_id) left join (select * from occupier_bed_data_entity where occu_id = '$id')as three on(one.occupier_id=three.occu_id) left join (select * from occupier_extra_details where occupier_id = '$id')as four on(one.occupier_id=four.occupier_id) left join(select cat_id, master_cat_id as category_group, t.hcf_type from category_data_entity c, cpcb_hcf_type t where c.hcf_type=t.sno)as five on(one.occu_category=five.cat_id)group by one.occupier_id");
		// $query = $this->db->query("select six.certi_id as medical_ass, five.category_group, five.hcf_type as htype, one.*, two.latitude, two.longitude, two.spcb_no, two.hcf_type, two.city, two.codestring,two.registered,hcfkey,three.general_other_bed, three.maternity,three.icu_nicu_bed,three.special_beds,four.dr_birth_date,four.undertaking,four.satelite_station,four.rating_id,four.TaxCategory,four.InvoiceFrequency from (select * from bmwregistration where occupier_id = '$id')as one  left join (select * from hcf_cpcb_data where occupier_id = '$id')as two on(one.occupier_id=two.occupier_id) left join (select * from occupier_bed_data_entity where occu_id = '$id')as three on(one.occupier_id=three.occu_id) left join (select * from occupier_extra_details where occupier_id = '$id')as four on(one.occupier_id=four.occupier_id) left join(select cat_id, master_cat_id as category_group, t.hcf_type from category_data_entity c, cpcb_hcf_type t where c.hcf_type=t.sno)as five on(one.occu_category=five.cat_id) left join(select * from occupier_incharge_certi_data_entity where occupier_id = '$id') as six on(one.occupier_id=six.occupier_id)group by one.occupier_id");
		$query = $this->db->query("select six.certi_id as medical_ass, five.category_group, five.hcf_type as htype, one.*, two.latitude, two.longitude, two.spcb_no, two.hcf_type, two.city, two.codestring,two.registered,hcfkey,three.general_other_bed, three.maternity,three.icu_nicu_bed,three.special_beds,four.dr_birth_date,four.undertaking,four.satelite_station,four.rating_id,four.TaxCategory,four.InvoiceFrequency from (select * from bmwregistration where occupier_id = '$id')as one  left join (select * from hcf_cpcb_data where occupier_id = '$id')as two on(one.occupier_id=two.occupier_id) left join (select * from occupier_bed_data_entity where occu_id = '$id' order by beds_id desc limit 1)as three on(one.occupier_id=three.occu_id) left join (select * from occupier_extra_details where occupier_id = '$id')as four on(one.occupier_id=four.occupier_id) left join(select cat_id, master_cat_id as category_group, t.hcf_type from category_data_entity c, cpcb_hcf_type t where c.hcf_type=t.sno)as five on(one.occu_category=five.cat_id) left join(select * from occupier_incharge_certi_data_entity where occupier_id = '$id') as six on(one.occupier_id=six.occupier_id)group by one.occupier_id");

		return $query->result();
	}
	function get_records_by_occu_division_code($id)
	{
		// $query=$this->db->query("select one.ward_id, two.mpcb_z_id, three.z_id, four.area_id, five.loc_id, six.div_id FROM ward_data_entity AS one 
		// join (select * from mpcb_zone)as two on one.ward_id = two.ward_id 
		// join (select * from zone_master)as three on (three.mpcb_z_id=two.mpcb_z_id)
		// join (select * from area_data_entity)as four on (four.corp_id=three.z_id)
		// join (select * from location_data_entity)as five on (five.area_id=four.area_id)
		// join (select * from division_data_entity where div_id='$id')as six on (six.loc_id=five.loc_id) order by six.div_id desc");
		$query = $this->db->query("select one.div_id,two.loc_id,three.area_id,four.z_id,five.mpcb_z_id,six.ward_id 
from(select * from division_data_entity where div_id='$id' order by name asc)as one 
left join (select * from location_data_entity)as two on (one.loc_id=two.loc_id)
left join (select * from area_data_entity)as three on (one.corp_id = three.area_id)
left join (select * from zone_master)as four on (one.zone = four.z_id)
left join (select * from mpcb_zone)as five on (one.mpcb_zone = five.mpcb_z_id)
left join (select * from ward_data_entity)as six on (one.occu_ward = six.ward_id) ");

		return $query->result();
	}

	function get_print_document($occupier_id)
	{
		$query = $this->db->query("select r.*,category_name,d.name as divName from bmwregistration r, division_data_entity d, category_data_entity c where r.occu_division=d.div_id and r.occu_category=c.cat_id and occupier_id = '$occupier_id'");
		return $query->result();
	}


	function get_image_document($id)
	{

		$query = $this->db->query("select d.occupier_id, d.document_image, image_type from discontinue_history d  where d.occupier_id='$id'");
		return $query->result();
	}

	function get_occu_parent_records()
	{

		$query = $this->db->query("select * from bmwregistration order by occu_name ");
		return $query->result();
	}
	function check_account_name_duplicate($name)
	{
		$query = $this->db->query("select count(*) as ncnt from general_ledger where group_no=8 and account_name='$name' ");
		return $query->row('ncnt');
	}
	function add_occupier_record()
	{
		
		 $account_name = $this->input->post('occu_name') . ' ' . $this->input->post('cust_code');

		  $acc_name_cnt = $this->check_account_name_duplicate($account_name);

		if ($acc_name_cnt == 0) {
			$billing_schema_id = $this->input->post('occu_schema_id');
			$beds_count = $this->input->post('beds');
			$charge_beds = $this->input->post('chargeable_beds');
			$today_date = date('Y-m-d');
			$time = strtotime($this->input->post('occu_regi_date'));
			$occu_regi_date = date('Y-m-d', $time);

			// $time=strtotime($this->input->post('birth_date'));
			// $birth_date = date('Y-m-d',$time);

			$time = strtotime($this->input->post('occu_acti_date'));
			$occu_acti_date = date('Y-m-d', $time);

			$time = strtotime($this->input->post('occu_foundation_date') ?? '');
			$occu_foundation_date = date('Y-m-d', $time);

			$this->load->model('occupier/occupier_model');
			$temp_cust_code = $this->occupier_model->get_cust_code();
			$cust_reg_no = generate_cust_code($temp_cust_code);

			$time = strtotime($this->input->post('mpcb_date'));
			$mpcb_date = date('Y-m-d', $time);

			$time = strtotime($this->input->post('mpcb_valid_upto') ?? '');
			$mpcb_valid_upto = date('Y-m-d', $time);

			$time = strtotime($this->input->post('mpcb_from_date') ?? '');
			$mpcb_fdate = date('Y-m-d', $time);

			$cat_id = $this->input->post('category_id');
			$div_id = $this->input->post('occu_division');
			$this->load->model('category/category_model');
			$category_prefix = $this->category_model->get_records_by_id_as_row_code($cat_id);
			// if($this->input->post('cust_code')=='')
			// {
			// 	$this->load->model('division/Pmc_division_model');
			// 	$division_prefix=$this->Pmc_division_model->get_division_prefix($div_id);
			// 	$prefix=$division_prefix.$category_prefix;
			// 	$x=strlen($prefix??'');
			// 	if($x<=4)
			// 	{

			//      	 	$cust_code=$prefix.'0001';
			// 	}
			// 	else
			// 	{
			// 		$this->load->model('occupier/occupier_model');
			// 		$max_code =$this->occupier_model->get_occupier_code($prefix);
			// 		$digit=str_pad(substr($max_code,4)+1,4,'0',STR_PAD_LEFT);
			// 		$next_number=sprintf("%04d",$digit);
			//      	 	$cust_code=$prefix.$next_number;
			//  	 	}
			//  	}
			//  	else
			//  	{
			//  		$cust_code = $this->input->post('cust_code');
			//  	}  
			$route_ids = $this->input->post('occu_route_id');
			$route_ids = is_array($route_ids) ? $route_ids : [];

			$working_time = $this->input->post('working_time');
			$working_time = is_array($working_time) ? $working_time : [];
			
			$data = array(
				'occu_name' => $this->input->post('occu_name'),
				'occu_email' => $this->input->post('occu_email'),
				'occu_email1' => $this->input->post('occu_email1'),
				'occu_tel_office' => $this->input->post('occu_tel_office'),
				'ocuu_tel_resi' => $this->input->post('ocuu_tel_resi'),
				'occu_mobile' => $this->input->post('occu_mobile'),
				'occu_mobile1' => $this->input->post('occu_mobile1'),
				'occu_add1' => $this->input->post('occu_add1'),
				'occu_add2' => $this->input->post('occu_add2'),
				'occu_add3' => $this->input->post('occu_add3'),
				'occu_add4' => ' ',
				'dr_designation' => $this->input->post('dr_designation'),
				'occu_location_id' => $this->input->post('occu_location_id'),
				//'cust_code'=> $this->input->post('cust_code'),
				//'cust_no'=> $this->input->post('cust_no'),
				// 'cust_code'=> $cust_code,
				'cust_code' => $this->input->post('cust_code'),

				'cust_no' => $cust_reg_no,
				'password' => $this->input->post('cust_code'),
				'occu_pin' => $this->input->post('occu_pin'),
				'occu_division' => $this->input->post('occu_division'),
				'occu_ward' => $this->input->post('occu_ward'),
				'occu_area' => $this->input->post('occu_area'),
				'occu_category' => $this->input->post('category_id'),
				'occu_schema_id' => $this->input->post('occu_schema_id'),
				'occu_typofest' => 2,
				'occu_route_id' => implode(',', $route_ids),
				'working_time'  => implode(',', $working_time),
				'occu_registration' => $occu_regi_date,
				'occu_acti_date' => $occu_acti_date,
				'occu_ce_act_no' => $this->input->post('occu_ce_act_no'),
				'occu_builtarea' => $this->input->post('occu_builtarea'),
				'beds_count' => $beds_count,
				'charge_beds' => $charge_beds,
				'is_closed' => '0',
				'occu_foundation_date' => $occu_foundation_date,
				// 'contact_person' => $this->input->post('contact_person'),
				'contact_ph_num' => $this->input->post('contact_ph_num'),
				//'license_no' => $this->input->post('license_no'),
				'zone' => $this->input->post('zone_id'),
				'mpcb_zone' => $this->input->post('mpcb_zone_id'),
				'reg_till_date' => date('Y-m-d', strtotime($this->input->post('reg_till_date') ?? '')),
				'degree_reg_no' => $this->input->post('dr_reg_no'),
				'doctor_address' => $this->input->post('dr_address'),
				'doctor_name' => $this->input->post('drname'),
				'parent' => $this->input->post('occu_parent'),
				'remark' => $this->input->post('occu_remark'),

				'mpcb_registration_no' => $this->input->post('mpcb_auth_no'),
				'mpcb_date' => $mpcb_date,
				'mpcb_fdate' => $mpcb_fdate,
				'mpcb_valid_upto' => $mpcb_valid_upto,
				'mpcb_beds' => $this->input->post('mpcb_beds'),
				'bnh_no' => $this->input->post('bnh_no'),
				'bnh_date' => date('Y-m-d', strtotime($this->input->post('bnh_date') ?? '')),
				'bnh_fdate' => date('Y-m-d', strtotime($this->input->post('bnh_from_date') ?? '')),
				'bnh_tdate' => date('Y-m-d', strtotime($this->input->post('bnh_valid_upto') ?? '')),
				'bnh_beds' => $this->input->post('bnh_beds'),

				'bmw_category' => $this->input->post('bmw_category'),
				'bmw_waste_qty' => $this->input->post('bmw_waste_qty'),
				'is_covid' => $this->input->post('is_covid'),
				'bill_print' => $this->input->post('bill_print'),
				'gst_number' => $this->input->post('gst_number'),
				'pan_number' => $this->input->post('pan_number'),
				'leave_month' => date('Y-m-01', strtotime($this->input->post('leave_month'))),
				//'latitude' => $this->input->post('latitude'),
				//'longitude' => $this->input->post('longitude'),
				//'mpcb_no' => $this->input->post('mpcb_no'),
				//Marathi add section
				'occu_name_marathi' => $this->input->post('occu_name_marathi'),
				'occu_add1_marathi' => $this->input->post('occu_add1_marathi'),
				'occu_add2_marathi' => $this->input->post('occu_add2_marathi'),
				'occu_add3_marathi' => $this->input->post('occu_add3_marathi'),
				'occu_add4_marathi' => $this->input->post('occu_add4_marathi'),
				'occu_pin_marathi' => $this->input->post('occu_pin_marathi'),
				'occu_area_marathi' => $this->input->post('occu_area_marathi'),
				'vehicle_frequency' => $this->input->post('vehicle_frequency'),
				'old_cust_no' => $this->input->post('mbhm_uid'),
				'mbhm_5digit_no' => $this->input->post('mbhm_5digit_no'),

			);
			$this->db->insert('bmwregistration', $data);
			// echo $this->db->last_query();
			// exit;

			$insert_id = $this->db->insert_id();
			/*
			$password = $this->generatepassword();
			$data_u = array(
			    'password' => $password,
			);
			$this->db->where('occupier_id',$insert_id);
			$this->db->update('bmwregistration', $data_u);
			*/
			//$sms= $this->send_registration_date_message($insert_id);
			if ($insert_id != '') {


			$grp_no = $this->get_group_number('Customers/Occupiers');
			$registration_amount = $this->get_registration_charges($this->input->post('occu_schema_id'), 'reg_fees');
			$security_deposit_amount = $this->get_registration_charges($this->input->post('occu_schema_id'), 'security_deposit');
			$tax_applicable = $this->get_registration_charges($this->input->post('occu_schema_id'), 'tax_applicable');
			$services_tax = 0.00;
			$serv_tax = 0.00;
			$sgst_percentage = 0;
			$cgst_percentage = 0;
			if ($tax_applicable == 'Y') {
				$this->load->helper('tax');
				$tax = get_tax(5,$today_date);
				if ($tax) {
					foreach ($tax as $r11) {
						$services_tax = $r11->gst_percentage;
						$sgst_percentage = $r11->sgst_percentage;
						$cgst_percentage = $r11->cgst_percentage;
					}
					$serv_tax = ($services_tax / 100);
				}
			}

			$data1 = array(
				'account_name' => $this->input->post('occu_name') . ' ' . $this->input->post('cust_code'),
				'group_no' => $grp_no,
				'customer_id' => $insert_id,
				'opening_bal_type' => 'Dr',
			);
			$this->db->insert('general_ledger', $data1);
			$ledger_id = $this->db->insert_id();

			$data2 = array(
				'occupier_id' => $insert_id,
				'category_id' => $this->input->post('category_id'),
				'division_id' => $this->input->post('occu_division'),
				'billing_schema_id' => $this->input->post('occu_schema_id'),
				'created_date' => date('Y-m-d'),
			);
			$this->db->insert('occupier_div_cat_billing_details', $data2);

			$data3 = array(
				'occupier_id' => $insert_id,
				'latitude' => $this->input->post('latitude'),
				'longitude' => $this->input->post('longitude'),
				'spcb_no' =>  $this->input->post('spcb_no'),
				'hcf_type' =>  $this->input->post('cpcb_hcf_type'),
				'codestring' =>  $this->input->post('codestring'),
				'city' =>  $this->input->post('occu_add3'),	
			);
			$this->db->insert('hcf_cpcb_data', $data3);

			$contact_person = $this->input->post('contact_person');

			$contact_person = is_array($contact_person)
			    ? $contact_person
			    : [];

			$cp_birth_date = $this->input->post('cp_birth_date') ?? [];
			$cp_type       = $this->input->post('cp_type') ?? [];
			$cp_email      = $this->input->post('cp_email') ?? [];
			$cp_mobile     = $this->input->post('cp_mobile') ?? [];
			$cp_mobile1    = $this->input->post('cp_mobile1') ?? [];

			for ($i = 0; $i < count($contact_person); $i++) {

			    $data4 = [
				'occupier_id'   => $insert_id,
				'birth_date'    => !empty($cp_birth_date[$i])
				    ? date('Y-m-d', strtotime($cp_birth_date[$i]))
				    : null,
				'occu_type'     => $cp_type[$i] ?? '',
				'occu_email'    => $cp_email[$i] ?? '',
				'occu_mobile'   => $cp_mobile[$i] ?? '',
				'occu_mobile1'  => $cp_mobile1[$i] ?? '',
				'contact_person'=> $contact_person[$i] ?? ''
			    ];

			    $this->db->insert('occupier_incharge_data_entity', $data4);
		         }

			$data5 = array(
				'occupier_id' => $insert_id,
				'rating_id' => $this->input->post('rating_id'),
				'satelite_station' => $this->input->post('satelite_station'),
				// 'category_group' => $this->input->post('category_group'),
				'undertaking' => $this->input->post('undertaking'),
				'dr_birth_date' => date('Y-m-d', strtotime($this->input->post('dr_birth_date') ?? '')),
				'TaxCategory' => $this->input->post('taxcategory'),
				'InvoiceFrequency' => $this->input->post('invoice_frequency'),

			);
			$this->db->insert('occupier_extra_details', $data5);

			// $data6 = array(
			// 	'hce_id' => $insert_id,
			// 	'route_master_id' => implode(',', $this->input->post('occu_route_id')),
			// 	'type' => 'HCE',
			// 	'address' => $this->input->post('occu_add1'),
			// 	'arrival_time' => date('H:i:s'),
			// 	'waiting_time' => '10',
			// 	'departure_time' => date('H:i:s'),
			// 	'travel_time' => '15',
			// 	'stop_name' => $this->input->post('occu_name'),

			// );
			// $this->db->insert('routedetails', $data6);

			$time_now = date('H:i:s');
			for ($i = 0; $i < count($_POST['occu_route_id']); $i++) {
				
				$route_ids = $_POST['occu_route_id'][$i];
				// $route_master_id = implode(',', $route_ids);
				// $route_master_id = is_array($route_ids)? implode(',', $route_ids): $route_ids;

				$data6 = array(
					'hce_id' =>  $insert_id,
					'route_master_id' => $route_ids,
				'type' => 'HCE',
				'address' => $this->input->post('occu_add1'),
				'arrival_time' => date('H:i:s'),
				'waiting_time' => '10',
				'departure_time' => date('H:i:s'),
				'travel_time' => '15',
				'stop_name' => $this->input->post('occu_name'),
		);
				$this->db->insert('routedetails', $data6);
			}

			$hcfID = $this->db->insert_id();

			if ($beds_count > 0) {
				$this->load->model('occupier/occupier_beds_model');
				$this->occupier_beds_model->add_record_data($insert_id, $this->input->post('beds'), $occu_regi_date, $this->input->post('general_bed'), $this->input->post('maternity'), $this->input->post('icu_bed'), $this->input->post('special_beds'), $this->input->post('chargeable_beds'));
			}

			/*if ($registration_amount > 0) {
				$this->load->helpers('menu');
				$company_code = get_company_code();

				$this->load->helpers('user');
				$fdate_finyr = get_fin_year_from_date();
				$todate_finyr = get_fin_year_to_date();

				$code_prifix = $company_code . "/S/" . date('y', strtotime($fdate_finyr)) . "-" . date('y', strtotime($todate_finyr)) . "/" . "REG/";
				$this->load->model('accounts/Debit_note');
				$num = ($this->Debit_note->get_account_code_count_in_invoice_master($code_prifix, 'S', $fdate_finyr)) + 1;
				$digit = sprintf("%1$05d", $num);
				$InvoiceCode = $code_prifix . $digit;
				$sgst_amount = 0;
				$cgst_amount = 0;
				$st_value = 0;
				$GrandTotal = $registration_amount;
				if ($registration_amount > 0 && $services_tax > 0) {
					$sgst_amount = $registration_amount * ($sgst_percentage) / 100;
					$cgst_amount = $registration_amount * ($cgst_percentage) / 100;
					$st_value = $sgst_amount + $cgst_amount;
					$GrandTotal = round($registration_amount + $st_value);
				}
				$data = array(
					'InvoiceCode' => $InvoiceCode,
					'occupier_id' => $insert_id,
					'InvoiceDate' => date('Y-m-d'),
					'FromDate' => $occu_regi_date,
					'ToDate' => date('Y-m-d', strtotime($this->input->post('reg_till_date'))),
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
				$occ_ledger_id = $this->Debit_note->get_customer_account_id_for_invoice($insert_id);
				//////////////  Registration Dr customer Cr Registration ledger//////////////////
				// credit entry
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d'),
					'voucher_type' => '',
					'occupier_id' => $insert_id,
					'account_id' => $registration_account_id,
					'amount' => $registration_amount,
					'drcr_type' => 'cr',
					'narration' => 'Registartion Charges',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $invoice_id,
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);

				// debit entry
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' =>  date('Y-m-d'),
					'voucher_type' => 'REG',  /// REG stands for registartion charegs generated
					'occupier_id' => $insert_id,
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

				//////////////  CGST Dr customer Cr CGST ledger//////////////////
				$this->load->model('accounts/Debit_note');
				$CGST_account_id = $this->Debit_note->get_account_id_using_name('Sales CGST');
				// credit entry
				if ($cgst_amount > 0) {
					$data = array(
						'voucher_code' => $InvoiceCode,
						'voucher_date' => date('Y-m-d'),
						'voucher_type' => 'Sales GST',  /// GST stands for GST
						'occupier_id' => $insert_id,
						'account_id' => $CGST_account_id,
						'amount' => $cgst_amount,
						'drcr_type' => 'cr',
						'narration' => 'Sales CGST',
						'collected_by' => $this->session->userdata('user_id'),
						'trans_id' => $invoice_id,
						'trans_type' => 'REG',
						'recordCreatedBy' => $this->session->userdata('user_id')
					);
					$this->db->insert('voucher_transaction', $data);


					// debit entry
					$data = array(
						'voucher_code' => $InvoiceCode,
						'voucher_date' =>  date('Y-m-d'),
						'voucher_type' => 'Sales GST',
						'occupier_id' => $insert_id,
						'account_id' => $occ_ledger_id,
						'amount' => $cgst_amount,
						'drcr_type' => 'dr',
						'narration' => 'Sales CGST',
						'collected_by' => $this->session->userdata('user_id'),
						'trans_id' => $invoice_id,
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
						'voucher_date' => date('Y-m-d'),
						'voucher_type' => 'Sales GST',  /// GST stands for GST
						'occupier_id' => $insert_id,
						'account_id' => $SGST_account_id,
						'amount' => $sgst_amount,
						'drcr_type' => 'cr',
						'narration' => 'Sales SGST',
						'collected_by' => $this->session->userdata('user_id'),
						'trans_id' => $invoice_id,
						'recordCreatedBy' => $this->session->userdata('user_id')
					);
					$this->db->insert('voucher_transaction', $data);

					// debit entry
					$data = array(
						'voucher_code' => $InvoiceCode,
						'voucher_date' =>  date('Y-m-d'),
						'voucher_type' => 'Sales GST',
						'occupier_id' => $insert_id,
						'account_id' => $occ_ledger_id,
						'amount' => $sgst_amount,
						'drcr_type' => 'dr',
						'narration' => 'Sales SGST',
						'collected_by' => $this->session->userdata('user_id'),
						'trans_id' => $invoice_id,
						'recordCreatedBy' => $this->session->userdata('user_id')
					);
					$this->db->insert('voucher_transaction', $data);
				}
			}*/

			if ($insert_id != '') {
				$uid = $this->session->userdata('user_id');
				$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
				$ci = get_instance();
				$ci->load->helper('log');
				$log_msg = add_log_entry($uid, 1, $page_name[1], 'bmwregistration', 'occupier_id', $insert_id);
			}
			return $insert_id;
		}
		}  //end if of (acc_name_cnt=0)
		return 0;
	}

	function direct_add_occupier_record()
	{
		$account_name = $this->input->post('occu_name') . ' ' . $this->input->post('cust_code');
		$acc_name_cnt = $this->check_account_name_duplicate($account_name);
		if ($acc_name_cnt == 0) {
			//$billing_schema_id=$this->input->post('occu_schema_id');
			$beds_count = $this->input->post('beds');
			$today_date = date('Y-m-d');
			$time = strtotime($this->input->post('occu_regi_date'));
			$occu_regi_date = date('Y-m-d', $time);

			$time = strtotime($this->input->post('occu_acti_date'));
			$occu_acti_date = date('Y-m-d', $time);

			$time = strtotime($this->input->post('occu_foundation_date')?? '');
			$occu_foundation_date = date('Y-m-d', $time);

			$this->load->model('occupier/occupier_model');
			$temp_cust_code = $this->occupier_model->get_cust_code();
			$cust_reg_no = generate_cust_code($temp_cust_code);

			$time = strtotime($this->input->post('mpcb_date'));
			$mpcb_date = date('Y-m-d', $time);

			$time = strtotime($this->input->post('mpcb_valid_upto'));
			$mpcb_valid_upto = date('Y-m-d', $time);

			$time = strtotime($this->input->post('mpcb_from_date'));
			$mpcb_fdate = date('Y-m-d', $time);

			$cat_id = $this->input->post('category_id');
			$div_id = $this->input->post('occu_division');
			$this->load->model('category/category_model');
			$category_prefix = $this->category_model->get_records_by_id_as_row_code($cat_id);
			$this->load->model('division/Pmc_division_model');
			$division_prefix = $this->Pmc_division_model->get_division_prefix($div_id);
			$prefix = $division_prefix . $category_prefix;

			$this->load->model('occupier/occupier_model');
			$max_code = $this->occupier_model->get_occupier_code($prefix);
			$digit = str_pad(substr($max_code, 4) + 1, 4, '0', STR_PAD_LEFT);
			$next_number = sprintf("%04d", $digit);
			$cust_code = $prefix . $next_number;

			$data = array(
				'occu_name' => $this->input->post('occu_name'),
				'occu_email' => $this->input->post('occu_email'),
				'occu_email1' => $this->input->post('occu_email1'),
				'occu_tel_office' => $this->input->post('occu_tel_office'),
				'ocuu_tel_resi' => $this->input->post('ocuu_tel_resi'),
				'occu_mobile' => $this->input->post('occu_mobile'),
				'occu_mobile1' => $this->input->post('occu_mobile1'),
				'occu_add1' => $this->input->post('occu_add1'),
				'occu_add2' => $this->input->post('occu_add2'),
				'occu_add3' => $this->input->post('occu_add3'),
				'occu_add4' => $this->input->post('occu_add4'),
				'dr_designation' => $this->input->post('dr_designation'),
				'occu_location_id' => $this->input->post('occu_location_id'),
				'cust_code' => $cust_code,
				'cust_no' => $cust_reg_no,
				'password' => $this->input->post('cust_code'),
				'occu_pin' => $this->input->post('occu_pin'),
				'occu_division' => $this->input->post('occu_division'),
				'occu_ward' => 1,
				'occu_area' => $this->input->post('occu_area'),
				'occu_category' => $this->input->post('category_id'),
				'occu_schema_id' => 0,
				'occu_typofest' => $this->input->post('occu_typofest'),
				'occu_route_id' => implode(',', $this->input->post('occu_route_id')),
				'occu_registration' => $occu_regi_date,
				'occu_acti_date' => $occu_acti_date,

				'beds_count' => $beds_count,
				'is_closed' => 'NO',

				'contact_person' => $this->input->post('contact_person'),
				'contact_ph_num' => $this->input->post('contact_ph_num'),
				//'license_no' => $this->input->post('license_no'),
				'zone' => $this->input->post('zone_id'),
				// 'mpcb_zone' => $this->input->post('mpcb_zone_id'),
				'reg_till_date' => date('Y-m-d', strtotime($this->input->post('reg_till_date'))),
				'degree_reg_no' => $this->input->post('dr_reg_no'),
				'doctor_address' => $this->input->post('dr_address'),
				'doctor_name' => $this->input->post('drname'),
				'working_time' => implode(',', $this->input->post('working_time')),
				'parent' => 0,
				'remark' => $this->input->post('occu_remark'),

				'mpcb_registration_no' => $this->input->post('mpcb_auth_no'),
				'mpcb_date' => $mpcb_date,
				'mpcb_fdate' => $mpcb_fdate,
				'mpcb_valid_upto' => $mpcb_valid_upto,
				'mpcb_fdate' => $mpcb_fdate,
				'bnh_no' => $this->input->post('bnh_no'),
				'bnh_date' => date('Y-m-d', strtotime($this->input->post('bnh_date'))),
				'bnh_fdate' => date('Y-m-d', strtotime($this->input->post('bnh_from_date'))),
				'bnh_tdate' => date('Y-m-d', strtotime($this->input->post('bnh_valid_upto'))),
				'bnh_beds' => $this->input->post('bnh_beds'),

				'is_covid' => 2,
				'gst_number' => $this->input->post('gst_number'),
				'pan_number' => $this->input->post('pan_number'),

				//
			);
			$this->db->insert('bmwregistration', $data);
			$insert_id = $this->db->insert_id();


			$grp_no = $this->get_group_number('Customers/Occupiers');
			$registration_amount = $this->get_registration_charges($this->input->post('occu_schema_id'), 'reg_fees');
			$security_deposit_amount = $this->get_registration_charges($this->input->post('occu_schema_id'), 'security_deposit');
			$tax_applicable = $this->get_registration_charges($this->input->post('occu_schema_id'), 'tax_applicable');
			$services_tax = 0.00;
			$serv_tax = 0.00;
			$sgst_percentage = 0;
			$cgst_percentage = 0;
			if ($tax_applicable == 'Y') {
				$this->load->helper('tax');
				$tax = get_tax(3,$today_date);
				if ($tax) {
					foreach ($tax as $r11) {
						$services_tax = $r11->gst_percentage;
						$sgst_percentage = $r11->sgst_percentage;
						$cgst_percentage = $r11->cgst_percentage;
					}
					$serv_tax = ($services_tax / 100);
				}
			}

			$data1 = array(
				'account_name' => $this->input->post('occu_name') . ' ' . $this->input->post('cust_code'),
				'group_no' => $grp_no,
				'customer_id' => $insert_id,
				'opening_bal_type' => 'Dr',
			);
			$this->db->insert('general_ledger', $data1);
			$ledger_id = $this->db->insert_id();

			$data2 = array(
				'occupier_id' => $insert_id,
				'category_id' => $this->input->post('category_id'),
				'division_id' => $this->input->post('occu_division'),
				'billing_schema_id' => $this->input->post('occu_schema_id'),
				'created_date' => date('Y-m-d'),
			);
			$this->db->insert('occupier_div_cat_billing_details', $data2);

			if ($beds_count > 0) {
				$this->load->model('occupier/occupier_beds_model');
				$this->occupier_beds_model->add_record_data($insert_id, $this->input->post('beds'), $occu_regi_date);
			}

			if ($registration_amount > 0) {
				$this->load->helpers('menu');
				$company_code = get_company_code();

				$this->load->helpers('user');
				$fdate_finyr = get_fin_year_from_date();
				$todate_finyr = get_fin_year_to_date();

				$code_prifix = $company_code . "/S/" . date('y', strtotime($fdate_finyr)) . "-" . date('y', strtotime($todate_finyr)) . "/" . "REG/";
				$this->load->model('accounts/Debit_note');
				$num = ($this->Debit_note->get_account_code_count_in_invoice_master($code_prifix, 'S', $fdate_finyr)) + 1;
				$digit = sprintf("%1$05d", $num);
				$InvoiceCode = $code_prifix . $digit;
				$sgst_amount = 0;
				$cgst_amount = 0;
				$st_value = 0;
				$GrandTotal = $registration_amount;
				if ($registration_amount > 0 && $services_tax > 0) {
					$sgst_amount = $registration_amount * ($sgst_percentage) / 100;
					$cgst_amount = $registration_amount * ($cgst_percentage) / 100;
					$st_value = $sgst_amount + $cgst_amount;
					$GrandTotal = round($registration_amount + $st_value);
				}
				$data = array(
					'InvoiceCode' => $InvoiceCode,
					'occupier_id' => $insert_id,
					'InvoiceDate' => date('Y-m-d'),
					'FromDate' => $occu_regi_date,
					'ToDate' => date('Y-m-d', strtotime($this->input->post('reg_till_date'))),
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
				$occ_ledger_id = $this->Debit_note->get_customer_account_id_for_invoice($insert_id);
				//////////////  Registration Dr customer Cr Registration ledger//////////////////
				// credit entry
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' => date('Y-m-d'),
					'voucher_type' => '',
					'occupier_id' => $insert_id,
					'account_id' => $registration_account_id,
					'amount' => $registration_amount,
					'drcr_type' => 'cr',
					'narration' => 'Registartion Charges',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $invoice_id,
					'recordCreatedBy' => $this->session->userdata('user_id')
				);
				$this->db->insert('voucher_transaction', $data);

				// debit entry
				$data = array(
					'voucher_code' => $InvoiceCode,
					'voucher_date' =>  date('Y-m-d'),
					'voucher_type' => 'REG',  /// REG stands for registartion charegs generated
					'occupier_id' => $insert_id,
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

				//////////////  CGST Dr customer Cr CGST ledger//////////////////
				$this->load->model('accounts/Debit_note');
				$CGST_account_id = $this->Debit_note->get_account_id_using_name('Sales CGST');
				// credit entry
				if ($cgst_amount > 0) {
					$data = array(
						'voucher_code' => $InvoiceCode,
						'voucher_date' => date('Y-m-d'),
						'voucher_type' => 'Sales GST',  /// GST stands for GST
						'occupier_id' => $insert_id,
						'account_id' => $CGST_account_id,
						'amount' => $cgst_amount,
						'drcr_type' => 'cr',
						'narration' => 'Sales CGST',
						'collected_by' => $this->session->userdata('user_id'),
						'trans_id' => $invoice_id,
						'trans_type' => 'REG',
						'recordCreatedBy' => $this->session->userdata('user_id')
					);
					$this->db->insert('voucher_transaction', $data);


					// debit entry
					$data = array(
						'voucher_code' => $InvoiceCode,
						'voucher_date' =>  date('Y-m-d'),
						'voucher_type' => 'Sales GST',
						'occupier_id' => $insert_id,
						'account_id' => $occ_ledger_id,
						'amount' => $cgst_amount,
						'drcr_type' => 'dr',
						'narration' => 'Sales CGST',
						'collected_by' => $this->session->userdata('user_id'),
						'trans_id' => $invoice_id,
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
						'voucher_date' => date('Y-m-d'),
						'voucher_type' => 'Sales GST',  /// GST stands for GST
						'occupier_id' => $insert_id,
						'account_id' => $SGST_account_id,
						'amount' => $sgst_amount,
						'drcr_type' => 'cr',
						'narration' => 'Sales SGST',
						'collected_by' => $this->session->userdata('user_id'),
						'trans_id' => $invoice_id,
						'recordCreatedBy' => $this->session->userdata('user_id')
					);
					$this->db->insert('voucher_transaction', $data);

					// debit entry
					$data = array(
						'voucher_code' => $InvoiceCode,
						'voucher_date' =>  date('Y-m-d'),
						'voucher_type' => 'Sales GST',
						'occupier_id' => $insert_id,
						'account_id' => $occ_ledger_id,
						'amount' => $sgst_amount,
						'drcr_type' => 'dr',
						'narration' => 'Sales SGST',
						'collected_by' => $this->session->userdata('user_id'),
						'trans_id' => $invoice_id,
						'recordCreatedBy' => $this->session->userdata('user_id')
					);
					$this->db->insert('voucher_transaction', $data);
				}
			}

			if ($insert_id != '') {
				$uid = $this->session->userdata('user_id');
				$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
				$ci = get_instance();
				$ci->load->helper('log');
				$log_msg = add_log_entry($uid, 1, $page_name[1], 'bmwregistration', 'occupier_id', $insert_id);
			}
			return $insert_id;
		}  //end if of (acc_name_cnt=0)
		return 0;
	}
	/*
    function generatepassword() {
        $characters = '012345abcdefABCDEF@';
        $charactersLength = strlen($characters);
        $randomString = '';
        $length = 8;

        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }
*/

	function get_group_number($group_name)
	{
		$query = $this->db->query("select group_no from account_group where group_name like '%$group_name%'");
		return $query->row('group_no');
	}

	function get_registration_charges($schema_id, $column_name)
	{
		$query = $this->db->query("select $column_name as amount from billing_schema_view where billing_schema_id= '$schema_id'");
		return $query->row('amount');
	}

	function check_no_of_beds()
	{
		$cat = $this->input->post('cat');

		$query = $this->db->query("select count(*) as cnt,min_beds,max_beds from category_data_entity where cat_id='$cat'");

		return $query->result();
	}

	function update_record_by_incharge_id($incharge_id, $id)
	{

		$data = array(

			'occu_incharge_id' => $incharge_id
		);
		$this->db->where('occupier_id', $id);
		$this->db->update('bmwregistration', $data);
	}

	function get_incharge_id($incharge_id)
	{
		$this->db->select('occu_incharge_id');
		$this->db->where("occupier_id", $incharge_id);
		$query = $this->db->get('bmwregistration');
		return $query->row();
	}

	function update_record_beds_count($id, $beds, $date, $chargeable_beds)
	{

		$data = array(
			'beds_count' => $beds,
			'charge_beds' => $chargeable_beds,
			'beds_updated_date' => $date
		);
		$this->db->where('occupier_id', $id);
		$this->db->update('bmwregistration', $data);
	}

	function update_record_by_id()
	{
		date_default_timezone_set('Asia/Kolkata');
		$id = $this->input->post('id');
		$today_date = date('Y-m-d');
		$schema_date = date('Y-m-d', strtotime($this->input->post('schema_date') ?? ''));
		$time = strtotime($this->input->post('occu_regi_date'));
		$occu_regi_date = date('Y-m-d', $time);
		$time = strtotime($this->input->post('occu_acti_date'));
		$occu_acti_date = date('Y-m-d', $time);
		$time = strtotime($this->input->post('reg_till_date'));
		$reg_till_date = date('Y-m-d', $time);
		$time = strtotime($this->input->post('occu_closure_date') ?? '');
		$occu_closure_date = date('Y-m-d', $time);
		$occu_inti_closure_date = date('Y-m-d', strtotime($this->input->post('occu_inti_closure_date') ?? ''));
		$time = strtotime($this->input->post('occu_foundation_date') ?? '');
		$occu_foundation_date = date('Y-m-d', $time);
		$time = strtotime($this->input->post('date') ?? '');
		$occu_beds_change_date = date('Y-m-d', $time);
		$occu_regi_date = $occu_regi_date;
		$occu_registration = $occu_regi_date;
		$occu_acti_date = $occu_acti_date;
		$reg_till_date = $reg_till_date;

		$time = strtotime($this->input->post('mpcb_date') ?? '');
		$mpcb_date = date('Y-m-d', $time);
		$mpcb_date = $mpcb_date;

		$time = strtotime($this->input->post('mpcb_valid_upto') ?? '');
		$mpcb_valid_upto = date('Y-m-d', $time);
		$mpcb_valid_upto = $mpcb_valid_upto;

		$is_closed = $this->input->post('discontinue_type');
		if ($is_closed == 0)
			$is_closed = 0;
		else
			$is_closed = 1;

		$occu_foundation_date = $occu_foundation_date;
		$occu_category = $this->input->post('category_id');
		$occu_division = $this->input->post('occu_division');
		$occu_schema_id = $this->input->post('occu_schema_id');
		$discontinue_type = $this->input->post('discontinue_type');
			$route_ids = $this->input->post('occu_route_id');
			$route_ids = is_array($route_ids) ? $route_ids : [];

			$working_time = $this->input->post('working_time');
			$working_time = is_array($working_time) ? $working_time : [];

		$image = '';$file_name='';
		$extension = '';
		if (!empty($_FILES['doc_img']['name'])) {
			$allowedExts = array("jpg", "png", "jpeg", "pdf", "doc");
			$temp = explode(".", $_FILES["doc_img"]["name"]);
			$file_tmp = $_FILES['doc_img']['tmp_name'];
			$extension = end($temp);
			if (($_FILES["doc_img"]["size"] < 5000000)	&& in_array($extension, $allowedExts)) {
				if ($_FILES["doc_img"]["error"] > 0) {
					$this->session->set_flashdata('error', 'File not uploaded!!!');
				} else {
					$image_name = $_FILES['doc_img']['name'];
					//$image = file_get_contents($_FILES['doc_img']['tmp_name']);
					$timestamp1 = time();
					move_uploaded_file($file_tmp, "/var/www/html/BMW/uploads/" . $timestamp1 . "_" . $file_name);
					$image = "/uploads/" . $timestamp1 . "_" . $file_name;
				}
			} else {
				$this->session->set_flashdata('error', 'Invalid File type or Size!!!');
			}
		}

		$data = array(
			'cust_code' => $this->input->post('cust_code'),
			'occu_name' => $this->input->post('occu_name'),
			'occu_email' => $this->input->post('occu_email'),
			'occu_email1' => $this->input->post('occu_email1'),
			'occu_tel_office' => $this->input->post('occu_tel_office'),
			'ocuu_tel_resi' => $this->input->post('ocuu_tel_resi'),
			'occu_mobile' => $this->input->post('occu_mobile'),
			'occu_mobile1' => $this->input->post('occu_mobile1'),
			'occu_add1' => $this->input->post('occu_add1'),
			'occu_add2' => $this->input->post('occu_add2'),
			'occu_add3' => $this->input->post('occu_add3'),
			'occu_add4' => ' ',
			'dr_designation' => $this->input->post('dr_designation'),
			'occu_location_id' => $this->input->post('occu_location_id'),
			// 'old_cust_no' => $this->input->post('old_cust_no'),
			'old_cust_no' => $this->input->post('mbhm_uid'),
			'mbhm_5digit_no' => $this->input->post('mbhm_5digit_no'),
			'occu_pin' => $this->input->post('occu_pin'),
			'occu_division' => $this->input->post('occu_division'),
			'occu_ward' => $this->input->post('occu_ward'),
			'occu_area' => $this->input->post('occu_area'),
			'occu_category' => $this->input->post('category_id'),
			'occu_schema_id' => $this->input->post('occu_schema_id'),
			'occu_typofest' => 2,
			//'occu_route_id' => implode(',', $this->input->post('occu_route_id')),
			//'working_time' => implode(',', $this->input->post('working_time')),
			'occu_route_id' => implode(',', $route_ids),
			'working_time'  => implode(',', $working_time),

			'occu_registration' => $occu_regi_date,
			'doctor_address' => $this->input->post('dr_address'),
			'occu_acti_date' => $occu_acti_date,
			'occu_closure_date' => date('Y-m-d', strtotime($this->input->post('discontinue_date') ?? '')),
			'occu_inti_closure_date' => $occu_inti_closure_date,

			'discontinue_status' => $this->input->post('discontinue_type'), // 0=No, 1=refuse by doctor , 2=Temporary close
			'discontinue_date' => date('Y-m-d', strtotime($this->input->post('discontinue_date') ?? '')),

			'occu_ce_act_no' => $this->input->post('occu_ce_act_no'),
			'occu_builtarea' => $this->input->post('occu_builtarea'),
			'occu_foundation_date' => $occu_foundation_date,
			'remark' => $this->input->post('occu_remark'),
			'contact_person' => $_POST['contact_person'][0],
			'contact_ph_num' => $_POST['cp_mobile'][0],
			'is_closed' => $is_closed,
			'zone' => $this->input->post('zone_id'),
			'reg_till_date' => $reg_till_date,
			'charge_beds' => $this->input->post('chargeable_beds'),
			// 'beds_count' => $this->input->post('beds'),
			'degree_reg_no' => $this->input->post('dr_reg_no'),
			'doctor_name' => $this->input->post('fname'),
			'mpcb_registration_no' => $this->input->post('mpcb_auth_no'),
			'mpcb_date' => $mpcb_date,
			'mpcb_valid_upto' => $mpcb_valid_upto,
			'mpcb_fdate' => date('Y-m-d', strtotime($this->input->post('mpcb_from_date') ?? '')),
			'bnh_no' => $this->input->post('bnh_no'),
			'bnh_date' => date('Y-m-d', strtotime($this->input->post('bnh_date') ?? '')),
			'bnh_fdate' => date('Y-m-d', strtotime($this->input->post('bnh_from_date') ?? '')),
			'bnh_tdate' => date('Y-m-d', strtotime($this->input->post('bnh_valid_upto'))),
			'bnh_beds' => $this->input->post('bnh_beds'),

			'is_covid' => $this->input->post('is_covid'),
			'bill_print' => $this->input->post('bill_print'),
			'gst_number' => $this->input->post('gst_number'),
			'pan_number' => $this->input->post('pan_number'),
			'leave_days' => $this->input->post('leave_days'),
			'leave_month' => date('Y-m-01', strtotime($this->input->post('leave_month'))),


			'mpcb_beds' => $this->input->post('mpcb_beds'),
			'mpcb_zone' => $this->input->post('mpcb_zone_id'),
			'vehicle_frequency' => $this->input->post('vehicle_frequency'),

			'occu_name_marathi' => $this->input->post('occu_name_marathi'),
			'occu_add1_marathi' => $this->input->post('occu_add1_marathi'),
			'occu_add2_marathi' => $this->input->post('occu_add2_marathi'),
			'occu_add3_marathi' => $this->input->post('occu_add3_marathi'),
			'occu_add4_marathi' => $this->input->post('occu_add4_marathi'),
			'occu_pin_marathi' => $this->input->post('occu_pin_marathi'),
			'occu_area_marathi' => $this->input->post('occu_area_marathi'),

			//'mpcb_no' => $this->input->post('mpcb_no'),

			'bmw_category' => $this->input->post('bmw_category'),
			'bmw_waste_qty' => $this->input->post('bmw_waste_qty'),
			'parent' => $this->input->post('occu_parent'),
		);
		$this->db->where('occupier_id', $id);
		$res = $this->db->update(' bmwregistration', $data);


		if ($res) {
			$query = $this->db->query("select count(*)as tcnt from hcf_cpcb_data where occupier_id='$id'");
			$tcnt = $query->row('tcnt');
			if ($tcnt == 0) {
				$data = array(
					'occupier_id' => $id,
					'latitude' => $this->input->post('latitude'),
					'longitude' => $this->input->post('longitude'),
					'spcb_no' =>  $this->input->post('spcb_no'),
					'hcf_type' =>  $this->input->post('cpcb_hcf_type'),
					'codestring' =>  $this->input->post('codestring'),
					'city' =>  $this->input->post('occu_add3'),	

				);
				$this->db->insert('hcf_cpcb_data', $data);
			} else {
				$lat = $this->input->post('latitude');
				$longitude = $this->input->post('longitude');
				$spcb_no = $this->input->post('spcb_no');
				$hcf_type = $this->input->post('cpcb_hcf_type');
				$codestring = $this->input->post('codestring');
				$city = $this->input->post('occu_add3');
				$query = $this->db->query("update hcf_cpcb_data set city='$city', latitude='$lat', longitude='$longitude', spcb_no='$spcb_no', hcf_type='$hcf_type', codestring='$codestring'  where occupier_id='$id'");
			}

			$occu_account_name = $this->input->post('occu_name') . ' ' . $this->input->post('cust_code');
			$query = $this->db->query("update general_ledger set account_name='$occu_account_name' where customer_id=$id");


			$data3 = array(
				'occupier_id' => $id,
				'discontinue_status' => $this->input->post('discontinue_type'), // 0=No, 1=refuse by doctor , 2=Temporary close
				'discontinue_date' => date('Y-m-d', strtotime($this->input->post('discontinue_date') ?? '')),
				'document_image' => $image,
				'image_type' => $extension,
			);
			$this->db->insert('discontinue_history', $data3);


			$this->db->query("delete from occupier_extra_details where occupier_id=$id");
			$data5 = array(
				'occupier_id' => $id,
				'rating_id' => $this->input->post('rating_id'),
				'satelite_station' => $this->input->post('satelite_station'),
				// 'category_group' => $this->input->post('category_group'),
				'undertaking' => $this->input->post('undertaking'),
				'dr_birth_date' => date('Y-m-d', strtotime($this->input->post('dr_birth_date') ?? '')),
				'TaxCategory' => $this->input->post('taxcategory'),
				'InvoiceFrequency' => $this->input->post('invoice_frequency'),

			);
			$this->db->insert('occupier_extra_details', $data5);


			$this->db->query("delete from occupier_incharge_data_entity where occupier_id=$id");
			for ($i = 0; $i < count($_POST['contact_person']); $i++) {
				$data7 = array(
					'occupier_id' => $id,
					'birth_date' => date('Y-m-d', strtotime($_POST['cp_birth_date'][$i])),
					'occu_type'  => $_POST['cp_type'][$i],
					'occu_email'  => $_POST['cp_email'][$i],
					'occu_mobile'  => $_POST['cp_mobile'][$i],
					'occu_mobile1'  => $_POST['cp_mobile1'][$i],
					'contact_person'  => $_POST['contact_person'][$i],
				);
				$this->db->insert('occupier_incharge_data_entity', $data7);
			}




			$old_division = $this->input->post('old_division');
			$old_category = $this->input->post('old_category');
			$old_billing_schema_id = $this->input->post('old_billing_schema_id');
			if ($occu_category != $old_category || $occu_division != $old_division || $occu_schema_id != $old_billing_schema_id) {
				$data2 = array(
					'occupier_id' => $id,
					'category_id' => $this->input->post('category_id'),
					'division_id' => $this->input->post('occu_division'),
					'billing_schema_id' => $this->input->post('occu_schema_id'),
					'schema_date' => $schema_date,
					'created_date' => date('Y-m-d'),
				);
				$this->db->insert('occupier_div_cat_billing_details', $data2);
			}
			if ($this->input->post('discontinue_type') != 0) {
				$data4 = array(
					'occupier_id' => $id,
					'close_status' => $this->input->post('discontinue'), // 0= No , 1= Yes
					'close_date' => date('Y-m-d', strtotime($this->input->post('occu_closure_date') ?? '')),
					'document_image' => $image
				);
				$this->db->insert('occupier_close_history', $data4);

				$this->load->model('accounts/Debit_note');
				$ledger_id = $this->Debit_note->get_customer_account_id($id);
				$security_deposit_amount = $this->Debit_note->get_security_deposit_charges($ledger_id);
				if ($security_deposit_amount > 0) {
					$security_account_id = $this->Debit_note->get_account_id_using_name('Security Deposit');
					// credit entry
					if ($this->input->post('discontinue_type') == 3) //permanent closed
					{
						$data = array(
							'voucher_code' => '',
							'voucher_date' => date('Y-m-d'),
							'voucher_type' => 'SDRG',  /// SDRG stands for Security deposite refund genereted
							'occupier_id' => $id,
							'account_id' => $ledger_id,
							'amount' => $security_deposit_amount,
							'drcr_type' => 'cr',
							'narration' => 'Refund Security Deposit',
							'collected_by' => $this->session->userdata('user_id'),
							'recordCreatedBy' => $this->session->userdata('user_id')
						);
						$this->db->insert('voucher_transaction', $data);
						$insert_id = $this->db->insert_id();

						// debit entry
						$data = array(
							'voucher_code' => '',
							'voucher_date' =>  date('Y-m-d'),
							'voucher_type' => 'SDRG',  /// R stands for Receipt
							'occupier_id' => $id,
							'account_id' => $security_account_id,
							'amount' => $security_deposit_amount,
							'drcr_type' => 'dr',
							'narration' => 'Refund Security Deposit',
							'collected_by' => $this->session->userdata('user_id'),
							'recordCreatedBy' => $this->session->userdata('user_id')
						);
						$this->db->insert('voucher_transaction', $data);
						$insert_id = $this->db->insert_id();
					}
				}
			}

			if ($discontinue_type != 0) {
				$this->db->query("delete from routedetails where hce_id=$id");

			}
	    else{
					$route_id=implode(',', $this->input->post('occu_route_id'));
					$this->db->query("delete from routedetails where hce_id=$id and route_master_id not in($route_id)");

								for ($i = 0; $i < count($_POST['occu_route_id']); $i++) {
									$route_ids = $_POST['occu_route_id'][$i];
									$query=$this->db->query("select count(*)as t_cnt from routedetails where hce_id=$id and route_master_id = $route_ids");
									$r_cnt =$query->row('t_cnt');
									if($r_cnt ==0){
									$data8 = array(
										'hce_id' =>  $id,
										'route_master_id' => $route_ids,
										'type' => 'HCE',
										'address' => $this->input->post('occu_add1'),
										'arrival_time' => date('H:i:s'),
										'waiting_time' => '10',
										'departure_time' => date('H:i:s'),
										'travel_time' => '15',
										'stop_name' => $this->input->post('occu_name'),
									);
									$this->db->insert('routedetails', $data8);
								}
							}  //end of for
				}

				$uid = $this->session->userdata('user_id');
				$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
				$ci = get_instance();
				$ci->load->helper('log');
				$log_msg = add_log_entry($uid, 2, $page_name[1], 'bmwregistration', 'occupier_id', $id);
				//$this->load->model('occupier/occupier_beds_model');
				//$this->occupier_beds_model->add_record_data($id, $this->input->post('beds'),$occu_beds_change_date);
				return true;
			} else {
				return false;
			}
	}

	function get_occupier_all_details($id)
	{
		$this->db->select('*');
		$this->db->where('occupier_id', $id);
		$query = $this->db->get('bmwregistration');

		return $query->result();
	}

	function get_cust_no($cust_no)
	{
		$query = $this->db->query("select count(*) as cust_cnt from bmwregistration where cust_no='$cust_no';");
		return $query->result();
	}
	function get_certificate_code_count($code)
	{
		$query = $this->db->query("select count(*) as cust_cnt from certificatehistory where CertificateNo like '$code%';");
		return $query->row('cust_cnt');
	}
	function add_certificate_history($records)
	{
		$certi_issue_date = date('Y-m-d', strtotime($this->input->post('certi_issue_date')));

		// echo($certi_issue_date);
		// exit;
		$occupier_id = $this->input->post('occupier_id');
		$covid_flag = $this->input->post('covid_flag');
		$certi_fdate = date('y-m-d', strtotime($this->input->post('from')));
		$certi_tdate = date('y-m-d', strtotime($this->input->post('to')));

		$query = $this->db->query("select occu_acti_date ,reg_till_date from bmwregistration where occupier_id='$occupier_id'");
		$occu_datails = $query->result();

		foreach ($records as $row) {
			$beds_count = $row->beds_count;
		}


		$this->load->helpers('user');
		$from_date = get_fin_year_from_date();
		$to_date = get_fin_year_to_date();
		$this->load->helpers('menu');

		//$company_code=get_company_code();
		$company_code = 'MBHM';
		$code_prifix = $company_code . "/" . date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/";
	    
		$num = ($this->get_certificate_code_count($code_prifix)) + 1;
		$digit = sprintf("%1$06d", $num);
		$CertificateNo = $code_prifix . $digit;
		// print_r($CertificateNo);
		// exit;
		$data = array(
			'CustomerID' => $occupier_id,
			'CertificateFrom' => $certi_fdate,
			'CertificateTo' => $certi_tdate,
			// 'CertificateDate' => date('Y-m-d'),
			'CertificateDate' => $certi_issue_date,

			'Beds' => $beds_count,
			'CertificateNo' => $CertificateNo,
			'CreatedByID' => $this->session->userdata('user_id'),
			'CreatedDateByID' => date('Y-m-d h:i:s'),
			'UpdatedByID' => $covid_flag,
			'm_registration_no' => $this->input->post('mpcb_auth_no'),
			'm_date' => date('Y-m-d', strtotime($this->input->post('mpcb_date') ?? '')),
			'm_fdate' => date('Y-m-d', strtotime($this->input->post('mpcb_from_date') ?? '')),
			'm_valid_upto' => date('Y-m-d', strtotime($this->input->post('mpcb_valid_upto') ?? '')),
			'm_beds' => $this->input->post('mpcb_beds'),
			'b_no' => $this->input->post('bnh_no'),
			'b_date' => date('Y-m-d', strtotime($this->input->post('bnh_date') ?? '')),
			'b_fdate' => date('Y-m-d', strtotime($this->input->post('bnh_from_date') ?? '')),
			'b_tdate' => date('Y-m-d', strtotime($this->input->post('bnh_valid_upto') ?? '')),
			'b_beds' => $this->input->post('bnh_beds'),

		);
		$this->db->insert('certificatehistory', $data);
		$insert_id = $this->db->insert_id();

		$data = array(

			'mpcb_registration_no' => $this->input->post('mpcb_auth_no'),
			'mpcb_date' => date('Y-m-d', strtotime($this->input->post('mpcb_date') ?? '')),
			'mpcb_fdate' => date('Y-m-d', strtotime($this->input->post('mpcb_from_date') ?? '')),
			'mpcb_valid_upto' => date('Y-m-d', strtotime($this->input->post('mpcb_valid_upto') ?? '')),
			'mpcb_beds' => $this->input->post('mpcb_beds'),
			'bnh_no' => $this->input->post('bnh_no'),
			'bnh_date' => date('Y-m-d', strtotime($this->input->post('bnh_date') ?? '')),
			'bnh_fdate' => date('Y-m-d', strtotime($this->input->post('bnh_from_date') ?? '')),
			'bnh_tdate' => date('Y-m-d', strtotime($this->input->post('bnh_valid_upto') ?? '')),
			'bnh_beds' => $this->input->post('bnh_beds'),


		);
		$this->db->where('occupier_id', $occupier_id);
		$this->db->update('bmwregistration', $data);



		$uid = $this->session->userdata('user_id');
		$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg = add_log_entry($uid, 1, $page_name[1], 'certificatehistory', 'CertificateID', $insert_id);

		return $insert_id;
	}
	function add_certificate_history_records($records)
	{
		$occupier_id = $this->uri->segment('3');

		$query = $this->db->query("select occu_acti_date ,reg_till_date from bmwregistration where occupier_id='$occupier_id'");
		$occu_datails = $query->result();

		foreach ($occu_datails as $row1) {
			$certi_fdate = $row1->occu_acti_date;
			$certi_tdate = $row1->reg_till_date;
		}

		foreach ($records as $row) {
			$beds_count = $row->beds_count;
		}

		$data = array(
			'CustomerID' => $occupier_id,
			'CertificateFrom' => $certi_fdate,
			'CertificateTo' => $certi_tdate,
			'CertificateDate' => date('Y-m-d'),
			'Beds' => $beds_count
		);
		$this->db->insert('certificatehistory', $data);
		$insert_id = $this->db->insert_id();
		$uid = $this->session->userdata('user_id');
		$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg = add_log_entry($uid, 1, $page_name[1], 'certificatehistory', 'CertificateID', $insert_id);
	}
	function generate_auto_certificate($from_date, $to_date, $occu_id)
	{
		$certi_issue_date = date('Y-m-d', strtotime($this->input->post('certi_issue_date')));
		// echo($certi_issue_date );
		// exit;

		$today = date('Y-m-d');
		$query = $this->db->query("select beds_count,occu_registration,bnh_date,bnh_fdate,bnh_beds,bnh_tdate,mpcb_valid_upto,mpcb_fdate,mpcb_beds,mpcb_date,mpcb_registration_no from bmwregistration where occupier_id='$occu_id'");
		$records = $query->result();
		foreach ($records as $row) {
			$beds_count = $row->beds_count;
			$occu_registration = $row->occu_registration;

			$mpcb_beds = $row->mpcb_beds;
			$mpcb_date = $row->mpcb_date;
			$mpcb_registration_no = $row->mpcb_registration_no;
			$mpcb_fdate = $row->mpcb_fdate;
			$mpcb_valid_upto = $row->mpcb_valid_upto;
			$bnh_beds = $row->bnh_beds;
			$bnh_tdate = $row->bnh_tdate;
			$bnh_fdate = $row->bnh_fdate;
			$bnh_date = $row->bnh_date;
			$bnh_no = $row->bnh_no;
		}
		if ($occu_registration < $from_date) {
			$month = '';
			$cfrom = '';
			$cto = '';
			$query = $this->db->query("select CertificateFrom, CertificateTo from certificatehistory where 	CustomerID='$occu_id' and Iscancelled=0 order by CertificateID desc limit 1");
			$records1 = $query->result();
			foreach ($records1 as $r) {
				$month = date('m', strtotime($r->CertificateTo));
				$cfrom = date('m-d', strtotime($r->CertificateFrom));
				$cto = date('m-d', strtotime($r->CertificateTo));
			}

			//if($month=='03' || $month=='09')
			//{
			$fromYear = date('Y', strtotime($from_date));
			$toYear = date('Y', strtotime($to_date));
			$FromdateFinal = date('Y-m-d', strtotime("$r->CertificateFrom +1 year"));
			$TodateFinal = date('Y-m-d', strtotime("$r->CertificateTo + 1 year"));

			$this->load->helpers('user');
			$from_date = get_fin_year_from_date();
			$to_date = get_fin_year_to_date();
			$this->load->helpers('menu');

			//$company_code=get_company_code();
			$company_code = 'MBHM';
			$code_prifix = $company_code . "/" . date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/";
			$num = ($this->get_certificate_code_count($code_prifix)) + 1;
			$digit = sprintf("%1$06d", $num);
			$CertificateNo = $code_prifix . $digit;
		// print_r($CertificateNo);
		// exit;

			$data = array(
				'CustomerID' => $occu_id,
				'CertificateFrom' => $FromdateFinal,
				'CertificateTo' => $TodateFinal,
				// 'CertificateDate' => date('Y-m-d'),
				'CertificateDate' => $certi_issue_date,

				'Beds' => $beds_count,
				'CertificateNo' => $CertificateNo,
				'CreatedByID' => $this->session->userdata('user_id'),
				'CreatedDateByID' => date('Y-m-d h:i:s'),
	
				'm_registration_no' => $mpcb_registration_no,
				'm_date' => $mpcb_date,
				'm_fdate' => $mpcb_fdate,
				'm_valid_upto' => $mpcb_valid_upto,
				'm_beds' => $mpcb_beds,
				'b_no' => $bnh_no,
				'b_date' => $bnh_date,
				'b_fdate' => $bnh_fdate,
				'b_tdate' => $bnh_tdate,
				'b_beds' => $bnh_beds

			);
			$this->db->insert('certificatehistory', $data);
			$insert_id = $this->db->insert_id();
			
			return $insert_id;
			//}
			// else
			//      return 0;
		} else
			return 0;
	}

	function check_for_certificate_alreay_issued()
	{
		$occupier_id = $this->input->post('occupier_id');
		$from_date = date('Y-m-d', strtotime($this->input->post('certi_fdate')));
		$to_date = date('Y-m-d', strtotime($this->input->post('certi_tdate')));
		//$query=$this->db->query("select count(*) as out_cnt from certificatehistory where CertificateTo between '$from_date' and '$to_date' and CustomerID='$occupier_id';");
		$query = $this->db->query("select count(*) as out_cnt from certificatehistory where ((CertificateFrom between '$from_date' and '$to_date') OR (CertificateTo between '$from_date' and '$to_date') OR (CertificateFrom<'$from_date' and CertificateTo>'$to_date')) and CustomerID='$occupier_id' and Iscancelled=0;");
		return $query->row('out_cnt');
	}

	function check_for_certificate_expiry_date($occupier_id)
	{
		//$occupier_id=$this->input->post('occupier_id');
		$query = $this->db->query("select CertificateTo from certificatehistory where CustomerID='$occupier_id' and Iscancelled=0 order by CertificateID desc limit 1");
		return $query->row('CertificateTo');
	}

	function get_certificate_history_records($CertificateID)
	{
		// $query=$this->db->query("select r.old_cust_no,r.occupier_id, mpcb_registration_no,mpcb_date,mpcb_fdate,mpcb_valid_upto, bnh_no, bnh_date, bnh_fdate, bnh_tdate,bnh_beds,r.cust_code, r.occu_name ,occu_registration, reg_till_date,r.occu_add1, r.occu_add2,r.occu_add3, r.occu_add4,r.occu_pin, r.occu_category,r.cust_no, r.doctor_name,dr_designation,r.bmw_category,r.bmw_waste_qty,  c.CertificateID, c.CertificateNo, c.CertificateID,c.CertificateFrom,c.CertificateTo,c.CertificateDate,c.beds, c.UpdatedByID, cd.category_name, d.name as divname,l.loc_name, a.area_name,hd.codestring,r.is_covid,cm.cat_id, cm.category_name as category_group_name from bmwregistration r, certificatehistory c,category_data_entity cd, division_data_entity d, area_data_entity a, hcf_cpcb_data hd, category_master cm, location_data_entity l where r.occu_area=a.area_id and r.occu_division=d.div_id and r.occupier_id=c.CustomerID and r.occupier_id = hd.occupier_id and cd.master_cat_id = cm.cat_id and r.occu_location_id = l.loc_id and CertificateID='$CertificateID' and r.occu_category=cd.cat_id order by CertificateFrom desc limit 1");
		// $query = $this->db->query("select r.old_cust_no,r.occupier_id, mpcb_registration_no,mpcb_date,mpcb_fdate,mpcb_valid_upto, bnh_no, bnh_date, bnh_fdate, bnh_tdate,bnh_beds,m_registration_no,m_date,m_fdate,m_valid_upto, m_beds,b_no, b_date, b_fdate, b_tdate,b_beds,r.cust_code, r.occu_name ,occu_registration, reg_till_date,r.occu_add1, r.occu_add2,r.occu_add3, r.occu_add4,r.occu_pin, r.occu_category,r.cust_no, r.doctor_name,dr_designation,r.bmw_category,r.bmw_waste_qty,  c.CertificateID, c.CertificateNo, c.CertificateID,c.CertificateFrom,c.CertificateTo,c.CertificateDate,c.beds, c.UpdatedByID, cd.category_name, d.name as divname,l.loc_name, a.area_name,hd.codestring,r.is_covid,cm.cat_id, cm.category_name as category_group_name from bmwregistration r, certificatehistory c,category_data_entity cd, division_data_entity d, area_data_entity a, hcf_cpcb_data hd, category_master cm, location_data_entity l where r.occu_area=a.area_id and r.occu_division=d.div_id and r.occupier_id=c.CustomerID and r.occupier_id = hd.occupier_id and cd.master_cat_id = cm.cat_id and r.occu_location_id = l.loc_id and CertificateID='$CertificateID' and r.occu_category=cd.cat_id order by CertificateFrom desc limit 1");
		$query = $this->db->query("select r.charge_beds,r.old_cust_no,r.occupier_id, mpcb_registration_no,mpcb_date,mpcb_fdate,mpcb_valid_upto, bnh_no, bnh_date, bnh_fdate, bnh_tdate,m_registration_no,m_date,m_fdate,m_valid_upto,b_no, b_date, b_fdate, b_tdate,r.cust_code, r.occu_name ,occu_registration, reg_till_date,r.occu_add1, r.occu_add2,r.occu_add3, r.occu_add4,r.occu_pin, r.occu_category,r.cust_no, r.doctor_name,dr_designation,r.bmw_category,r.bmw_waste_qty,  c.CertificateID, c.CertificateNo, c.CertificateID,c.CertificateFrom,c.CertificateTo,c.CertificateDate,c.beds, c.UpdatedByID, cd.category_name, d.name as divname,l.loc_name, a.area_name,hd.codestring,r.is_covid,cm.cat_id, cm.category_name as category_group_name,bnh_beds,mpcb_beds,b_beds,m_beds from bmwregistration r, certificatehistory c,category_data_entity cd, division_data_entity d, area_data_entity a, hcf_cpcb_data hd, category_master cm, location_data_entity l where r.occu_area=a.area_id and r.occu_division=d.div_id and r.occupier_id=c.CustomerID and r.occupier_id = hd.occupier_id and cd.master_cat_id = cm.cat_id and r.occu_location_id = l.loc_id and CertificateID='$CertificateID' and r.occu_category=cd.cat_id order by CertificateFrom desc limit 1");

		return $query->result();
	}
	function get_certificate_contract_history_records($CertificateID)
	{
		// $query=$this->db->query("select l.loc_name,hd.codestring,hd.spcb_no,ed.satelite_station,ed.undertaking,r.occu_name,r.contact_person, r.occupier_id, mpcb_registration_no,mpcb_date,mpcb_fdate,mpcb_valid_upto, bnh_no, bnh_date, bnh_fdate, bnh_tdate,bnh_beds,mpcb_beds,r.cust_code, r.occu_name ,occu_registration, reg_till_date,r.occu_add1, r.occu_add2,r.occu_add3, r.occu_add4,r.occu_pin, r.occu_category,r.cust_no, r.doctor_name,dr_designation,r.bmw_category,r.bmw_waste_qty,  c.CertificateID, c.CertificateNo, c.CertificateID,c.CertificateFrom,c.CertificateTo,c.CertificateDate,c.beds, c.UpdatedByID, cd.category_name, d.name as divname, a.area_name,r.is_covid from bmwregistration r, certificatehistory c,category_data_entity cd, division_data_entity d, area_data_entity a, occupier_extra_details ed, hcf_cpcb_data hd, location_data_entity l where r.occupier_id=ed.occupier_id and r.occu_area=a.area_id and r.occu_division=d.div_id and r.occupier_id=c.CustomerID and CertificateID='$CertificateID' and r.occu_category=cd.cat_id and r.occupier_id=hd.occupier_id and r.occu_location_id=l.loc_id order by CertificateFrom desc limit 1");

		//    $query=$this->db->query("select ct.hcf_type_name,cm.category_name as category_group_name,l.loc_name,hd.codestring,hd.spcb_no,ed.satelite_station,ed.undertaking,r.occu_name,r.contact_person, r.occupier_id, mpcb_registration_no,mpcb_date,mpcb_fdate,mpcb_valid_upto, bnh_no, bnh_date, bnh_fdate, bnh_tdate,bnh_beds,mpcb_beds,r.cust_code, r.occu_name ,occu_registration, reg_till_date,r.occu_add1, r.occu_add2,r.occu_add3, r.occu_add4,r.occu_pin, r.occu_category,r.cust_no, r.doctor_name,dr_designation,r.bmw_category,r.bmw_waste_qty,  c.CertificateID, c.CertificateNo, c.CertificateID,c.CertificateFrom,c.CertificateTo,c.CertificateDate,c.beds, c.UpdatedByID, cd.category_name, d.name as divname, a.area_name,r.is_covid from bmwregistration r, certificatehistory c,category_data_entity cd, division_data_entity d, area_data_entity a, occupier_extra_details ed, hcf_cpcb_data hd, location_data_entity l, category_master cm, cpcb_hcf_type ct where r.occupier_id=ed.occupier_id and r.occu_area=a.area_id and r.occu_division=d.div_id and r.occupier_id=c.CustomerID and CertificateID='$CertificateID' and r.occu_category=cd.cat_id and r.occupier_id=hd.occupier_id and r.occu_location_id=l.loc_id and cd.master_cat_id=cm.cat_id and cd.hcf_type=ct.sno order by CertificateFrom desc limit 1");
		$query = $this->db->query("SELECT if(bs.billing_bedwise='Y',bs.bed_rate,monthly_charges)as bed_rate, 
        if(billing_freq='F','Yearly', if(billing_freq='M', 'monthly', if(billing_freq='Q', 'quarterly',if(billing_freq='H', 'Half Yr',''))))as billing_freq,ct.hcf_type_name,cm.category_name as category_group_name,l.loc_name,hd.codestring,hd.spcb_no,ed.satelite_station,ed.undertaking,r.old_cust_no,r.occu_name,r.contact_person, r.occupier_id, mpcb_registration_no,mpcb_date,mpcb_fdate,mpcb_valid_upto, bnh_no, bnh_date, bnh_fdate, bnh_tdate,r.cust_code, r.occu_name ,occu_registration, reg_till_date,r.occu_add1, r.occu_add2,r.occu_add3, r.occu_add4,r.occu_pin, r.occu_category,r.cust_no, r.doctor_name,dr_designation,r.bmw_category,r.bmw_waste_qty,  c.CertificateID, c.CertificateNo, c.CertificateID,c.CertificateFrom,c.CertificateTo,c.CertificateDate,c.b_beds,c.m_beds,c.beds,bnh_beds,mpcb_beds, c.UpdatedByID, cd.category_name, d.name as divname, a.area_name,r.is_covid,bs.monthly_charges,bs.billing_bedwise,bs.billing_schema_trans_id,charge_beds
FROM  bmwregistration r
join billing_schema_view bs on  bs.billing_schema_id = r.occu_schema_id
JOIN occupier_extra_details ed ON r.occupier_id = ed.occupier_id
JOIN area_data_entity a ON r.occu_area = a.area_id
JOIN division_data_entity d ON r.occu_division = d.div_id
JOIN certificatehistory c ON r.occupier_id = c.CustomerID
JOIN category_data_entity cd ON r.occu_category = cd.cat_id
JOIN hcf_cpcb_data hd ON r.occupier_id = hd.occupier_id
JOIN location_data_entity l ON r.occu_location_id = l.loc_id
JOIN category_master cm ON cd.master_cat_id = cm.cat_id
JOIN cpcb_hcf_type ct ON cd.hcf_type = ct.sno
inner JOIN (SELECT MAX(billing_schema_trans_id) AS billing_schema_trans_id FROM billing_schema_view GROUP BY billing_schema_code 
HAVING MAX(updated_date)) AS two1 ON bs.billing_schema_trans_id = two1.billing_schema_trans_id
WHERE c.CertificateID = '$CertificateID' ORDER BY  c.CertificateFrom DESC LIMIT 1");
		return $query->result();
	}


	function get_occupier_records()
	{
		$query = $this->db->query("select occupier_id,cust_code,occu_name from bmwregistration order by cust_code;");
		return $query->result();
	}

	function get_company_records()
	{
		$query = $this->db->query("select company_id,company_name,company_code, certificate_note,company_header,company_footer from company ;");
		return $query->result();
	}

	function add_notice_records()
	{
		$description = $this->input->post('description');
		$notice_date = $this->input->post('notice_date');
		$occupier = $this->input->post('occupier_id');
		$vals = explode("-", $occupier, 2);
		$occupier_id = $vals[0];
		$code = $vals[1];

		$data = array(
			'type' => 'note',
			'user' => $code,
			'subject' => '',
			'note' => $description,
			'send_date' => $notice_date,
			'occu_id' => $occupier_id

		);
		$this->db->insert('feedback', $data);
	}
	//add paymnet tracking records
	function add_payment_records()
	{
		$remark = $this->input->post('remark');
		$visit_date = $this->input->post('visit_date');
		$occupier = $this->input->post('occupier_id');
		$user_id = $this->input->post('user_id');
		$payment_status = $this->input->post('payment_status');


		$data = array(
			'visit_date' => $visit_date,
			'closure_date' => '',
			'remark' => $remark,
			'status' => $payment_status,
			'customer_id' => $occupier,
			'user_id' => $user_id

		);
		$this->db->insert('payment_tracking', $data);
		$id = $this->db->insert_id();

		if ($id != '') {
			$payment_tracking_details = "Customer ID :$occupier | Visit date:$visit_date | User Id :$user_id | Remarks :$remark";
			$user_se_id = $this->session->userdata('user_id');
			$session_id = $this->session->userdata('session_id');
			$ci = get_instance();
			$ci->load->helper('log');
			add_record($user_se_id, $session_id, 'payment_tracking', 'Payment Tracking', $payment_tracking_details, 'Record Added ', '');
		}
		return $id;
	}

	function update_payment_records()
	{
		$id = $this->input->post('id');
		$remark = $this->input->post('remark');
		$visit_date = $this->input->post('visit_date');
		$occupier = $this->input->post('occupier_id');
		$user_id = $this->input->post('user_id');
		$payment_status = $this->input->post('payment_status');
		$closure_date = $this->input->post('closed_date');

		$data = array(
			'visit_date' => $visit_date,
			'closure_date' => $closure_date,
			'remark' => $remark,
			'status' => $payment_status,
			'customer_id' => $occupier,
			'user_id' => $user_id

		);
		$this->db->where('pid', $id);
		$this->db->update('payment_tracking', $data);


		if ($id != '') {
			$payment_tracking_details = "Customer ID :$occupier | Visit date:$visit_date | User Id :$user_id | Remarks :$remark | Closure Date :$closure_date";
			$user_se_id = $this->session->userdata('user_id');
			$session_id = $this->session->userdata('session_id');
			$ci = get_instance();
			$ci->load->helper('log');
			add_record($user_se_id, $session_id, 'payment_tracking', 'Payment Tracking', $payment_tracking_details, 'Record Updated ', '');
		}
		return $id;
	}

	function get_payment_tracking_records($id)
	{
		$query = $this->db->query("select  * from payment_tracking where customer_id='$id' order by visit_date desc limit 1;");
		return $query->result();
	}

	function get_field_user()
	{
		$query = $this->db->query("select  * from users u,groups g where u.group_id=g.group_id and group_name='Field' order by user_name;");
		return $query->result();
	}

	function get_last_payment_date()
	{
		$occupier_id = $this->input->post('data_id');

		$query = $this->db->query("select VoucherDate  from voucher_type_master_data_entity where VoucherType ='R' and VoucherCredit='$occupier_id' order by VoucherDate  desc limit 1;");
		return $query->row('VoucherDate');
	}

	function get_records_nursing_home_sort_by_order()
	{
		$query = $this->db->query("select r.cust_code, r.occu_name, r.occupier_id,r.beds_count as pbeds_cnt, c.is_beded from bmwregistration r, category_data_entity cd ,category_master c where r.occu_category = cd.cat_id and c.cat_id=cd.master_cat_id and c.is_beded = '-1' order by cust_code");
		return $query->result();
	}

	function get_all_occupier_list() // in use invoice
	{
		//$query=$this->db->query("select cust_code ,occu_name,occupier_id from bmwregistration  order by cust_code asc;");
		$query = $this->db->query("select cust_code ,occu_name,occupier_id from bmwregistration  order by occu_name asc;");
		return $query->result();
	}


	function update_vehicle_freq()
	{
		$occupier_id = $this->input->post('occupier_id');
		$vehicle_frequency = $this->input->post('vehicle_frequency');

		$data = array(

			'occupier_id' => $this->input->post('occupier_id'),
			'vehicle_frequency' => $this->input->post('vehicle_frequency'),
		);
		$this->db->where('occupier_id', $occupier_id);
		$res = $this->db->update('bmwregistration', $data);
		if ($res) {

			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 2, $page_name[1], 'bmwregistration', 'occupier_id', $occupier_id);
			return true;
		} else {
			return false;
		}
	}


	function get_occu_id_from_acc_ledger_id($acc_id)
	{

		$query = $this->db->query("select customer_id from general_ledger where account_id=$acc_id and group_no=8");
		return $query->row('customer_id');
	}

	function get_child_data($id)
	{
		$query = $this->db->query("select b.* , c.category_name from bmwregistration b, category_data_entity c  where b.occu_category=c.cat_id  and parent = '$id'");
		return $query->result();
	}


	function get_registered_occupier_record($occu_id)
	{
		$query = $this->db->query("select r.*, a.area_name from bmwregistration r, area_data_entity a  where r.occu_area = a.area_id and occupier_id = '$occu_id' ");
		return $query->result();
	}

	function update_registered_occupier()
	{
		$id = $this->input->post('id');


		$data = array(

			'occu_name_marathi' => $this->input->post('occu_name_marathi'),
			'occu_add1_marathi' => $this->input->post('occu_add1_marathi'),
			'occu_add2_marathi' => $this->input->post('occu_add2_marathi'),
			'occu_add3_marathi' => $this->input->post('occu_add3_marathi'),
			'occu_add4_marathi' => $this->input->post('occu_add4_marathi'),
			'occu_pin_marathi' => $this->input->post('occu_pin_marathi'),
			'occu_area_marathi' => $this->input->post('occu_area_marathi'),
		);
		$this->db->where('occupier_id', $id);
		$res = $this->db->update('bmwregistration', $data);
		if ($res) {
			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 2, $page_name[1], 'bmwregistration', 'occupier_id', $occupier_id);
			return true;
		} else {
			return false;
		}
	}

	function add_card_print_details($occu_details)
	{
		$uid = $this->session->userdata('user_id');
		foreach ($occu_details as $r) {
			$occupier_id = $r->occupier_id;
			$div_id = $r->occu_division;


			$data = array(
				'occupier_id' => $occupier_id,
				'division_id' => $div_id,
				'print_date' => date('Y-m-d'),
				'user_id' => $uid,
			);
			$res = $this->db->insert('card_print_report', $data);
		}

		$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg = add_log_entry($uid, 1, $page_name[1], 'card_print_report', 'print_date', date('Y-m-d'));
		return true;
	}
	function get_collection_card_record() // for aurangabad
	{
		$selectedDate = '01-' . $this->input->post('month');
		$occu_ward = $this->input->post('occu_ward');
		$zone = $this->input->post('zone');
		$mpcb_zone = $this->input->post('mpcb_zone');
		$occu_area = $this->input->post('city');
		$occu_location_id = $this->input->post('occu_location_id');
		$divi = $this->input->post('division');
		$category = $this->input->post('category');
		$currentMonth = date('m', strtotime($selectedDate));
		$currentYear = date('Y', strtotime($selectedDate));

		$wardcondition = "";
		$zonecondition = "";
		$mpcbzonecondition = "";
		$citycondition = "";
		$loccondition = "";
		$divicondition = "";
		$categorycondition = "";

		if ($category != "")
			$categorycondition = "and r.occu_category='$category'";
		else
			$categorycondition = "";
		if ($occu_area != "")
			$citycondition = "and r.occu_area='$occu_area'";
		else
			$citycondition = "";
		if ($zone != "")
			$zonecondition = "and r.zone='$zone'";
		else
			$zonecondition = "";
		if ($mpcb_zone != "")
			$mpcbzonecondition = "and r.mpcb_zone='$mpcb_zone'";
		else
			$mpcbzonecondition = "";
		if ($occu_ward != "")
			$wardcondition = "and d.occu_ward = '$occu_ward'";
		else
			$wardcondition = "";
		if ($occu_location_id != "")
			$loccondition = "and occu_location_id='$occu_location_id'";
		else
			$loccondition = "";
		if ($divi != "")
			$divicondition = "and r.occu_division = $divi";
		else
			$divicondition = "";

		//    $query=$this->db->query("select * from bmwregistration r, card_print_report a  where r.occupier_id = a.occupier_id and month(a.print_date) = '$currentMonth' and year(a.print_date)='$currentYear' and r.occu_division='$division_id' and r.is_closed=0 group by print_date,a.occupier_id");
		$query = $this->db->query("select * from bmwregistration r, card_print_report a, division_data_entity d  where r.occupier_id = a.occupier_id and r.occu_division=d.div_id and month(a.print_date) = '$currentMonth' and year(a.print_date)='$currentYear' and r.occu_division='$division_id' and r.is_closed=0 $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition group by print_date,a.occupier_id");
		return $query->result();
	}

	function get_occupier_working_time_records()
	{
		$closed = $this->input->post('closed');
		$category = $this->input->post('category_id');
		$catCondition = "";
		$closedCondition = "";

		if ($category != '') {
			$catCondition = "occu_category='$category'";
		}

		if ($closed != '') {
			$closedCondition = "and is_closed =$closed";
		}

		$query = $this->db->query("select * from bmwregistration where $catCondition $closedCondition");
		//$query=$this->db->query("select one.*, two.working_time from (select * from bmwregistration where $catCondition $closedCondition ) as one left join ( select * from working_time ) as two on (one.working_time=two.id);");
		return $query->result();
	}

	function delete_invoice_record($id)
	{
		$query1 = $this->db->query("delete from invoice_master where InvoiceCode ='$id'  ");
		$query = $this->db->query("delete from voucher_transaction where voucher_code ='$id' ");
		return true;
	}

	function cancel_invoice_record($id)
	{
		$query = $this->db->query("update invoice_master SET IsCancelled =1 where InvoiceCode ='$id' ");
		$query = $this->db->query("update voucher_transaction SET cancel =1 where voucher_code ='$id' ");
		return true;
	}

	function get_account_id_for_user()
	{
		$employee_id = $this->session->userdata('user_id');
		$query = $this->db->query(" select account_id from general_ledger where employee_id = $employee_id ");
		return $query->row('account_id');
	}

	function get_certificate_renewal_list()
	{
		$to_date = date('Y-m-d', strtotime($this->input->post('to')));
		if ($to_date == '1970-01-01' || $to_date == '')
			$to_date = date('Y-m-d');
		$occu_ward = $this->input->post('occu_ward');
		$zone = $this->input->post('zone');
		$mpcb_zone = $this->input->post('mpcb_zone');
		$occu_area = $this->input->post('city');
		$occu_location_id = $this->input->post('occu_location_id');
		$divi = $this->input->post('division');
		$category = $this->input->post('category');
		$billing_type=$this->input->post('billing_type');
		$category_group=$this->input->post('category_group');
		$undertaking = $this->input->post('undertaking');

		$InvoiceFrequency='';$cat_group_condition="";$undertakingcondition = "";
		$wardcondition = "";
		$zonecondition = "";
		$mpcbzonecondition = "";
		$citycondition = "";
		$loccondition = "";
		$divicondition = "";
		$categorycondition = "";
		if ($undertaking != "") 
		$undertakingcondition = "and ed.undertaking='$undertaking'";	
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

		if ($category != "")
			$categorycondition = "and b.occu_category='$category'";
		else
			$categorycondition = "";
		if ($occu_area != "")
			$citycondition = "and b.occu_area='$occu_area'";
		else
			$citycondition = "";
		if ($zone != "")
			$zonecondition = "and b.zone='$zone'";
		else
			$zonecondition = "";
		if ($mpcb_zone != "")
			$mpcbzonecondition = "and b.mpcb_zone='$mpcb_zone'";
		else
			$mpcbzonecondition = "";
		if ($occu_ward != "")
			$wardcondition = "and b.occu_ward = '$occu_ward'";
		else
			$wardcondition = "";
		if ($occu_location_id != "")
			$loccondition = "and occu_location_id='$occu_location_id'";
		else
			$loccondition = "";
		if ($divi != "")
			$divicondition = "and b.occu_division = $divi";
		else
			$divicondition = "";
		// $query=$this->db->query("select occupier_id, cust_code, occu_name, occu_mobile, contact_person, d.name, CustomerId,max(CertificateTo) as CertificateTo, CertificateFrom,account_id from certificatehistory c, bmwregistration b, division_data_entity d, general_ledger gl where c.CustomerId=b.occupier_id and b.occu_division=d.div_id and b.occupier_id=gl.customer_id and b.is_closed=0  $categorycondition $zone_condition  $divicondition $citycondition group by customerID having max(CertificateTo)<='$to_date' order by CertificateFrom desc");
		//$query=$this->db->query("select * from (select mpcb_beds,bnh_beds,bnh_tdate,bnh_date,mpcb_date,mpcb_fdate,mpcb_valid_upto,c.CertificateNo, occupier_id, old_cust_no, cust_code, occu_name, occu_mobile, contact_person, d.name, CustomerId,max(CertificateTo) as CertificateTo, max(CertificateFrom)as ,CertificateDate,account_id from certificatehistory c, bmwregistration b, division_data_entity d, general_ledger gl where c.CustomerId=b.occupier_id and b.occu_division=d.div_id and b.occupier_id=gl.customer_id and gl.group_no=8 and b.is_closed=0 $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition group by customerID order by CertificateFrom desc)as one where CertificateTo<='$to_date' ");

		// $query = $this->db->query("select one.*, two.*, three.CertificateNo, three.CertificateFrom, three.CertificateDate from (select max(CertificateTo)as CertificateTo, CustomerId from certificatehistory group by customerID)as one join(select occupier_id, old_cust_no, cust_code, occu_name, occu_mobile, contact_person, d.name, account_id, mpcb_beds,bnh_beds, bnh_tdate, bnh_date, mpcb_date, mpcb_fdate, mpcb_valid_upto from bmwregistration b, division_data_entity d, general_ledger gl where b.occu_division=d.div_id and b.occupier_id=gl.customer_id and b.is_closed=0 $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition)as two on(one.CustomerId=two.occupier_id) join(select * from certificatehistory)as three on(one.CertificateTo=three.CertificateTo and one.CustomerId=three.CustomerId) where one.CertificateTo<='$to_date'");
		// $query = $this->db->query("select one.*, two.*, three.CertificateNo, three.CertificateFrom, three.CertificateDate from (select max(CertificateTo)as CertificateTo, CustomerId from certificatehistory group by customerID)as one join(select b.occupier_id, old_cust_no, cust_code, occu_name, occu_mobile, contact_person, d.name, account_id, mpcb_beds,bnh_beds, bnh_tdate, bnh_date, mpcb_date, mpcb_fdate, mpcb_valid_upto,e.InvoiceFrequency,c.master_cat_id from bmwregistration b, division_data_entity d, general_ledger gl,occupier_extra_details e,category_data_entity c where b.occu_division=d.div_id and b.occupier_id=gl.customer_id and b.occupier_id=e.occupier_id and b.occu_category = c.cat_id
		// and b.is_closed=0 $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $InvoiceFrequency $cat_group_condition)as two on(one.CustomerId=two.occupier_id) join(select * from certificatehistory)as three on(one.CertificateTo=three.CertificateTo and one.CustomerId=three.CustomerId) where one.CertificateTo<='$to_date'");
		// $query = $this->db->query("select one.*, two.*, three.CertificateNo, three.CertificateFrom, three.CertificateDate from (select max(CertificateTo)as CertificateTo, CustomerId from certificatehistory where Iscancelled=0 group by customerID)as one join(select b.occupier_id, old_cust_no, cust_code, occu_name, occu_mobile, contact_person, d.name, account_id, mpcb_beds,bnh_beds, bnh_tdate, bnh_date, mpcb_date, mpcb_fdate, mpcb_valid_upto,e.InvoiceFrequency,c.master_cat_id from bmwregistration b, division_data_entity d, general_ledger gl,occupier_extra_details e,category_data_entity c where b.occu_division=d.div_id and b.occupier_id=gl.customer_id and b.occupier_id=e.occupier_id and b.occu_category = c.cat_id
		// and b.is_closed=0 $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $InvoiceFrequency $cat_group_condition group by occupier_id)as two on(one.CustomerId=two.occupier_id) join(select * from certificatehistory)as three on(one.CertificateTo=three.CertificateTo and one.CustomerId=three.CustomerId) where one.CertificateTo<='$to_date' group by customerID");         // in use old

		$query = $this->db->query("select one.*, two.*, three.CertificateNo, three.CertificateFrom, three.CertificateDate from (select max(CertificateTo)as CertificateTo, CustomerId from certificatehistory where Iscancelled=0 group by customerID)as one join(select b.occupier_id, old_cust_no, cust_code, occu_name, occu_mobile, contact_person, d.name, account_id, mpcb_beds,bnh_beds, bnh_tdate, bnh_date, mpcb_date, mpcb_fdate, mpcb_valid_upto,e.InvoiceFrequency,ed.undertaking,c.master_cat_id from bmwregistration b, division_data_entity d, general_ledger gl,occupier_extra_details e,occupier_extra_details ed,category_data_entity c where b.occu_division=d.div_id and b.occupier_id=gl.customer_id and b.occupier_id=e.occupier_id and b.occupier_id=ed.occupier_id and b.occu_category = c.cat_id
		and b.is_closed=0 $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $InvoiceFrequency $undertakingcondition $cat_group_condition group by occupier_id)as two on(one.CustomerId=two.occupier_id) join(select * from certificatehistory)as three on(one.CertificateTo=three.CertificateTo and one.CustomerId=three.CustomerId) where one.CertificateTo<='$to_date' group by customerID");
		// $query = $this->db->query("select one., two., three.CertificateNo, three.CertificateFrom, three.CertificateDate from (select max(CertificateTo)as CertificateTo, CustomerId from certificatehistory where Iscancelled=0 group by customerID)as one join(select occupier_id, old_cust_no, cust_code, occu_name, occu_mobile, contact_person, d.name, account_id, mpcb_beds,bnh_beds, bnh_tdate, bnh_date, mpcb_date, mpcb_fdate, mpcb_valid_upto from bmwregistration b, division_data_entity d, general_ledger gl where b.occu_division=d.div_id and b.occupier_id=gl.customer_id and b.is_closed=0 $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition group by occupier_id)as two on(one.CustomerId=two.occupier_id) join(select * from certificatehistory )as three on(one.CertificateTo=three.CertificateTo and one.CustomerId=three.CustomerId) where one.CertificateTo<='$to_date' group by customerID");
		return $query->result();
	}


	function send_registration_date_message($occupier_id)
	{
		$data['records'] = $this->get_records_by_id($occupier_id);

		foreach ($data['records'] as $row) {
			$occupier_id = $row->occupier_id;
			$email = $row->occu_email;
			$occu_mobile = $row->occu_mobile;
			$occu_registration = date('d-M-Y', strtotime($row->occu_registration));
			$cust_code = $row->cust_code;
			$occu_name = $row->occu_name;
			$occu_area = $row->occu_area;
			$address = $row->occu_add1 . $row->occu_add2 . "<br>" . $row->occu_add3 . $row->occu_add4 . " - " . $row->occu_pin;

			////////////// SMS //////////////////
			$this->load->model('pmc_model/Pmc_area_model');
			$data['area_details'] = $this->Pmc_area_model->get_area_wise_supervisor($occu_area);
			foreach ($data['area_details'] as $r) {
				$area_name = $r->area_name;
				$supervisor_id = $r->supervisor;
				$supervisor_name = $r->username;
				$supervisor_mobile = $r->mobile_no;
				$email_send = $r->email_send;

				if ($email_send == 1) {
					$this->load->model('invoices/invoices_model');
					$sms_msg = $this->invoices_model->get_invoice_template(5);
					$this->load->model('setup/setup_model');
					$template_id = $this->setup_model->get_sms_template_id(5);

					$sms_msg = str_replace("#occupiercode", "$cust_code", "$sms_msg");
					$sms_msg = str_replace("#occupiername", "$occu_name", "$sms_msg");
					//$sms_msg=str_replace("#area_name","$area_name","$sms_msg");
					$sms_msg = str_replace("#activationDate", "$occu_registration", "$sms_msg");
					$phonenum = $supervisor_mobile;
					$message = $sms_msg;
					$email = $this->send_registration_email($message, $area_name, $occupier_id);
					//$debug = true;
					$result = $this->SMSSend($phonenum, $message, $debug, $occupier_id, $template_id);
					$result = 1;
					if ($result)
						return 1;
				}
			}
		}   //end foreach record
		//echo 1;
	}

	function SMSSend($phone, $msg, $debug = true, $occu_id, $template_id)
	{
		global $user, $password, $senderid, $smsurl;

		$this->load->model('setup/setup_model');
		$data['config1'] = $this->setup_model->get_sms_config_records();
		$user = '';
		$password = '';
		$senderid = '';
		$smsurl = '';
		$direct_use_url = '';
		foreach ($data['config1'] as $key) {
			$user = $key->user_id;
			$senderid = $key->senderid;
			$APIkey = $key->apikey;
			$password = $key->password;
			$smsurl   = $key->smsurl;
			$direct_use_url = $key->direct_use_url;
		}
		//$phone="9403169940";  //aurangabad
		//$phone="7020434286";  //sonam

		$url = '&priority=1';
		$url .= '&dnd=1';
		$url .= '&unicode=1';

		$smsurl = str_replace("#to", "$phone", "$smsurl");
		$smsurl = str_replace("#msg", rawurlencode($msg), "$smsurl");
		$smsurl = str_replace("#templateid", $template_id, "$smsurl");
		if ($direct_use_url == 1)
			$urltouse =  $smsurl;
		else
			$urltouse =  $smsurl . $url;

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $urltouse);

		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		$response = curl_exec($ch);

		curl_close($ch);
		$this->load->model('invoices/invoices_model');
		$cnt = $this->invoices_model->put_mobile_records($phone, $msg, $occu_id, 'New Registration');


		return ($response);
	}


	function send_registration_email($sms_msg, $area_name, $occupier_id)
	{
		$from_email = '';
		$this->load->model('setup/setup_model');
		$data['config'] = $this->setup_model->get_email_config_records_by_id($from_email);
		$port = '';
		$username = '';
		$password = '';
		$host = '';
		foreach ($data['config'] as $key) {
			$port = $key->smtp_port;
			$username = $key->user_name;
			$password = $key->password;
			$host     = $key->smtp_host_name;
			$smtp_secure = $key->smtp_secure;
		}

		$company_email = '';
		$this->load->model('company/Company_model');
		$data['company'] = $this->Company_model->get_company_records();
		foreach ($data['company'] as $row) {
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
			//$to_email = "sonamphade11@gmail.com";
			$company_gst_no = $row->gst_number;
			$company_pan_no = $row->pan_number;
			$company_address = $row->company_add1 . ' ' . $row->company_add2;
			$unique_code = $row->state_code . $row->operator_code;
		}

		$email_subject = "New Registration";

		$message = "Dear Sir/Madam,";
		$message .= "<br>";
		$message .= "<br>";
		$message .= $sms_msg;
		$message .= "<br>";
		$message .= "<br>";
		$message .= "<br>";
		$message .= "Warm Regards,<br><br>";
		$message .= "<b>" . $company_name . "</b>";
		$message .= "<br>";
		$message .= "<b>" . $company_address . "</b>";
		$message .= "<br>";

		$config = array(
			'protocol' => 'smtp',
			'smtp_host' => $host,
			'smtp_port' => $port,
			'smtp_timeout' => '20',
			'smtp_user' => $username,
			'smtp_pass' => $password,
			'smtp_crypto' => $smtp_secure,
			'mailtype'  => 'html',
			'charset'   => 'iso-8859-1'
		);
		$this->load->library('email');
		$this->email->clear(TRUE);
		$this->email->initialize($config);
		$this->email->set_newline("\r\n");
		$this->email->from($company_email, $company_name);
		$this->email->to("$company_email");

		$this->email->subject("$email_subject");
		$this->email->message("$message");
		$sent = $this->email->send();
		$attachment = '';
		if ($sent) {
			//echo 'done';
			$this->load->model('invoices/invoices_model');
			$hid = $this->invoices_model->put_email_records($occupier_id, $company_email, 'New registration email', $sms_msg, $attachment);
		}
	}



	function get_occu_password_records()
	{
		$city_id = $this->input->post('city_id');
		$division_id = $this->input->post('division_id');
		$city_condition = "";
		$division_condition = "";

		if ($city_id != "") {
			$city_condition = "and occu_area='$city_id' ";
		}

		if ($division_id != "") {
			$division_condition = "and occu_division='$division_id' ";
		}

		$query = $this->db->query(" select cust_code, occu_name, password, occu_email, occu_registration, occupier_id ,cust_no from bmwregistration where is_closed =0 $city_condition  $division_condition  order by occupier_id  ");
		return $query->result();
	}


	function block_occupier_data($id)
	{
		$data = array(
			'occupier_id' => $id,
			'block_date' => date('Y-m-d'),
			'block' => '1',
			'created_by' => $this->session->userdata('user_id')
		);

		$this->db->insert('occupier_block_app_data', $data);
		$res = $this->db->insert_id();

		if ($res) {
			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 1, 'Occupier Password', 'occupier_block_app_data', 'occu_block_id', $res);
			return true;
		} else {
			return false;
		}
	}

	function unblock_occupier_data($id)
	{
		$this->db->where('occupier_id', $id);
		$res = $this->db->delete('occupier_block_app_data');

		if ($res) {
			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 3, 'Occupier Password', 'occupier_block_app_data', 'occupier_id', $id);
			return true;
		} else {
			return false;
		}
	}

	function generate_hcfkey()
	{
		$occu_id = $this->input->post('occu_id');
		$occu_email='';	$tel='';	
		$query1=$this->db->query("select cpcb_lic_no, company_email, substr(company_telephone,1,10)as company_telephone  from company");
		$cpcb_lic_no =  $query1->row('cpcb_lic_no');
		$company_email =  $query1->row('company_email');
		$company_telephone =  $query1->row('company_telephone');
		
		$query=$this->db->query("select occu_tel_office, t.route_name,occu_route_id,cust_code, occu_name, occu_email,contact_person, occu_mobile,coalesce(occu_mobile1,b.occu_mobile) as occu_mobile1, beds_count, occu_add1 , occu_add2, occu_add3, occu_pin, h.city as city, h.* from bmwregistration b, division_data_entity d, hcf_cpcb_data h, routemaster t where b.occu_division=d.div_id and b.occupier_id=h.occupier_id and b.occu_route_id=t.route_master_id and b.occupier_id = $occu_id");
		$res1= $query->result();
		
		$occu_address='';
		foreach($res1 as $k)
		{
			$occu_name =$k->occu_name;
			$cust_code =$k->cust_code;
			$occu_email =$k->occu_email;
			$occu_mobile =$k->occu_mobile;
			$occu_add1 =$k->occu_add1;
			$occu_add2 =$k->occu_add2;
			$occu_add3 =$k->occu_add3;
			$occu_pin= $k->occu_pin;
			//$city=  $k->city; 
			$city=  $k->occu_add3; 
			$beds_count=  $k->beds_count;
			$contact_person=  $k->contact_person;
			$occu_address = substr($occu_add1,100);
			$latitude= $k->latitude;
			$longitude= $k->longitude;
			$spcb_no= $k->spcb_no;
			$hcf_type=$k->hcf_type;
			$codestring= $k->codestring;
			$routeid=$k->occu_route_id;
			$routenm=$k->route_name;
			$vals = explode(",", $routeid);
			$routeid = $vals[0];
			$tel=$k->occu_mobile1;
		
		if($tel=='' || $tel==' ' || $tel==NULL)
		$tel=$company_telephone;
		if($occu_email=='' || $occu_email==' ' || $occu_email==NULL)
		$occu_email=$company_email;
		if($occu_mobile=='' || $occu_mobile==' ' || $occu_mobile==NULL)
		$occu_mobile=$company_telephone;
		if($occu_add2=='' || $occu_add2==' ' || $occu_add2==NULL)
		$occu_add2='-';
		if($occu_add3=='' || $occu_add3==' ' || $occu_add3==NULL)
		$occu_add3='-';
		
		if($spcb_no=='')
			$spcb_no= $this->input->post('spcb_no');
		if($codestring=='')
			$codestring= $this->input->post('codestring');
	
		// API Endpoint URL
		$baseurl="https://biowaste.in";
		$apiUrl = $baseurl."/hcf";
		$cipher = "aes-128-cbc";
		
		// Data to be posted
		$data = array(
			"licno"=> $cpcb_lic_no,
			"hcfcod"=> $spcb_no,  
			"hcfnm"=> $occu_name, 
			"hcftyp"=> $hcf_type,  
			"addra"=> $occu_add1,
			"addrb"=> $occu_add2,
			"addrc"=> $occu_add3,
			"cty"=> $city,
			"pnc"=> $occu_pin,
			"cntprsn"=> $contact_person,
			"phn"=> $tel,
			"mob"=> $occu_mobile,
			"eml"=> $occu_email,
			"nobd"=> $beds_count,  
			"ltt"=> $latitude,
			"lgt"=> $longitude,
			"bluscl"=> "0", // company master
			"andrapp"=> "0",  // company master
			"routeid"=> "$routeid",
			"routenm"=> "$routenm",
		);
		//print_r($data);	
			
		$tdata=array(
			"licno"=> "$cpcb_lic_no",
			"api_name"=> "hcf"
		);		
		$filename = "/var/www/html/BMW/HCF_registrations.txt";
		$file = fopen( $filename, "a" );
		fwrite( $file, $cust_code."\n" );	
		//print_r($data);
		
		///////////////
		$encUrl = $baseurl."/generate_token";
		//$token='';
		/*$tokenquery="select token_name, token_value from tokens where date(token_timestamp)=date(now()) and token_type='hcf' and occupier_id='$occu_id'";
		$query=$this->db->query($tokenquery);
		$tresult= $query->result();
		
		if(!$tresult)
		{
			foreach($tresult as $t)
			{
			$token=$t->token_value;
			$token_name=$t->token_name;
			}
		}
		else
		{*/
		
			$jsontData = json_encode($tdata);
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $encUrl);
			curl_setopt($ch, CURLOPT_POST, 1);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $jsontData);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			$tresponse = curl_exec($ch);
			
			if ($tresponse) {
				$tanswer=json_decode($tresponse,true);
				$token=$tanswer['token'];
				$token_name=$tanswer['token_name'];
				
				$query = $this->db->query("replace into tokens (token_type,token_name,token_value,token_timestamp, occupier_id) values ('hcf','$token_name','$token',now(), $occu_id)");		
			}
		//}
		if($token)
		{
			$iv_size = openssl_cipher_iv_length($cipher);
			$iv = bin2hex(openssl_random_pseudo_bytes($iv_size/2));
			$jsonData = json_encode($data);
			
			$ciphertext = openssl_encrypt($jsonData, $cipher, $token, OPENSSL_RAW_DATA, $iv); //0 = padding and base64, 1= only padding, 2= only base64
			$encrypted_data = base64_encode($iv . $ciphertext);
			
			$sendData=array(
				"encrypted_data"=> "$encrypted_data",
				"token_name"=> "$token_name"
			);
			$jsonData = json_encode($sendData);			
		
			/////////////////////
			// Convert data to JSON		
			// Initialize curl
			$ch = curl_init();
			// Set curl options
			curl_setopt($ch, CURLOPT_URL, $apiUrl);
			curl_setopt($ch, CURLOPT_POST, 1);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			// Execute the curl request
			$response = curl_exec($ch);
			// Check for curl errors
			if(curl_errno($ch)){
				$error_msg = curl_error($ch);
				// Handle the error as needed
				echo "Curl Error: " . $error_msg."\n";
			}
			// Close curl
			curl_close($ch);
			// Handle the API response
			if ($response) 
			{
				// Process the response as needed
				//echo $response."\n";
				$answer = json_decode($response); 
				
				//fwrite( $file, print_r($_POST)."\n" );
				fwrite( $file, $response."\n" );
				$size = strlen($response);
				if ( $size < 100 )
				{ 
					if(is_array($answer))
						$error_result=$answer->data;
					else 
						$error_result=$response;
					
					if($error_result=='HCF Code already exists')
					{
						echo 'HCF Code already exists';
					}
					else
					{
						$query = $this->db->query("update hcf_cpcb_data set registered=-2 where occupier_id='$occu_id'");
						echo $error_result;
					}
				}
				else
				{
					 $registered=1;
					 foreach ($answer as $object) {
						 $tmno=$object->tmno;
						 $dtno=$object->dtno;
						 $cbwtfid=$object->cbwtfid;
						 $hcfid=$object->hcfid;
						 $hcfkey=$object->hcfkey;
						 $id=$object->_id;
					}
				 
					$data1 = array(
						'latitude' => $latitude,
						'longitude' => $longitude,
						'spcb_no' => $spcb_no,
						'hcf_type' => $hcf_type,
						'codestring' => $codestring,
						'registered'=> 1,
						'tmno'=> $tmno,
						'dtno'=> $dtno,
						'cbwtfid'=> $cbwtfid,
						'hcfid'=> $hcfid,
						'hcfkey'=> $hcfkey
						//'id'=> $id
					);
					$this->db->where('occupier_id',$occu_id);
					$this->db->update('hcf_cpcb_data', $data1);
					echo 'Sucessfully registered with CPCB';
				}
				 
			} 
			else {
				// Handle the case when no response is received
				echo "No response from API";
			}
		} // close token
		fclose( $file );
		}
	}


	function get_occu_ratings()
	{
		$query = $this->db->query("select * from occupier_ratings order by rating_id asc");
		return $query->result();
	}

	function get_contact_person_records($id)
	{
		$query = $this->db->query("select * from occupier_incharge_data_entity where occupier_id= '$id' ");
		return $query->result();
	}

	function get_records_sort_by_add_oc()
	{
		$query = $this->db->query("select * from certificatehistory order by CertificateID ASC");
		return $query->result();
	}

	function get_records_by_id_as_row_oc()
	{
		$id = $this->uri->segment('3');
		$this->db->where('CertificateID', $id);
		$query = $this->db->get('certificatehistory');
		return $query->result();
	}





	function update_oc_records($id)
	{
		// $prifix='OC/'.date('y').'/';
		// $this->load->model('occupier/occupier_model');
		// $num = $this->occupier_model->get_next_code($prifix, 'oc_code', 'certificatehistory', 7) + 1;
		// $digit = sprintf("%1$04d", $num);
		// if ($digit == '0023')
		// 	$digit = '0893';
		// $code = $prifix . $digit;

		$this->load->helpers('user');
		$from_date = get_fin_year_from_date();
		$to_date = get_fin_year_to_date();		
		$code_prifix = 'OC/'. date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/";
		$this->load->model('occupier/occupier_model');
		$num = $this->occupier_model->get_next_oc_code($code_prifix)+1;	
		$digit=sprintf("%1$04d",$num);
		$code =$code_prifix.$digit;

		// $data = $this->input->post('oc_code');
		$oc_received = $this->input->post('oc_received');
		$oc_date = date('Y-m-d', strtotime($this->input->post('oc_date') ?? ''));

		if ($oc_received == 1) {
			$condition = $code;
			$condition1 = $oc_date;
		} else {
			$condition = null;
			$condition1 = null;
		}

		$data = array(
			'driver_date' => date('Y-m-d', strtotime($this->input->post('driver_date') ?? '')),
			'oc_driver' => $this->input->post('driver_id'),
			'oc_received' => $this->input->post('oc_received'),
			// 'oc_date' => date('Y-m-d',strtotime($this->input->post('oc_date')??'')),	
			'oc_date' => $condition1,
			'oc_code' => $condition,
			'oc_remark' => $this->input->post('oc_remark')

		);

		$this->db->where('CertificateID', $id);
		$insert_id = $this->db->update('certificatehistory', $data);

		if ($insert_id) {
			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 2, $page_name[1], 'certificatehistory', 'CertificateID', $id);
		}

		return $insert_id;
	}

	function get_all_occupiers($route_master_id) // in use route
	{
		// $route_master_id = $this->uri->segment('3');
		$route_master_id = $this->input->post('route_master_id');
		$collectiondate = date('Y-m-d',strtotime($this->input->post('collectiondate')));
		// $query=$this->db->query("select cust_code ,occu_name,occupier_id from bmwregistration  order by occu_name asc;");
		$query = $this->db->query("select * from (select b.*,r.route_name,name, r.route_master_id, concat(occu_name,' ',cust_code)as value from routemaster r,bmwregistration b,division_data_entity d where r.route_master_id = b.occu_route_id and b.occu_division=d.div_id and find_in_set('$route_master_id', b.occu_route_id)order by b.occu_name) UNION ALL (select b.*,r.route_name,name, r.route_master_id, concat(occu_name,' ',cust_code)as value from routemaster r,bmwregistration b,division_data_entity d, occupier_route_details rr where  r.route_master_id = b.occu_route_id and b.occupier_id = rr.occupier_id and b.occu_division=d.div_id and pickup_date='$collectiondate' order by b.occu_name);");
		

		
		return $query->result();
	}
	function get_all_occupiers_details($route_master_id) // in use route
	{
		// $route_master_id = $this->uri->segment('3');
		$route_master_id = $this->input->post('route_master_id');
		$collectiondate = date('Y-m-d',strtotime($this->input->post('collectiondate')));
		// $query=$this->db->query("select cust_code ,occu_name,occupier_id from bmwregistration  order by occu_name asc;");
		// $query = $this->db->query("select * from (select b.*,r.route_name,name, r.route_master_id, concat(occu_name,' ',cust_code)as value from routemaster r,bmwregistration b,division_data_entity d where r.route_master_id = b.occu_route_id and b.occu_division=d.div_id and find_in_set('$route_master_id', b.occu_route_id)order by b.occu_name) UNION ALL (select b.*,r.route_name,name, r.route_master_id, concat(occu_name,' ',cust_code)as value from routemaster r,bmwregistration b,division_data_entity d, occupier_route_details rr where  r.route_master_id = b.occu_route_id and b.occupier_id = rr.occupier_id and b.occu_division=d.div_id and pickup_date='$collectiondate' order by b.occu_name);");
		
			$query = $this->db->query("select b.*,r.route_name,name, r.route_master_id, concat(occu_name,' ',cust_code)as value from routemaster r,bmwregistration b,division_data_entity d where r.route_master_id = b.occu_route_id and b.occu_division=d.div_id and find_in_set('$route_master_id', b.occu_route_id)order by b.occu_name;");

		
		return $query->result();
	}

	function get_records_by_occupier($id)
	{
		$query = $this->db->query("select * from bmwregistration where occupier_id='$id' ");

		return $query->result();
	}

	function get_records_by_occu_pin_code($id)
	{
		// 	$query = $this->db->query("select one.div_id,two.loc_id,three.area_id,four.z_id,five.mpcb_z_id,six.ward_id 
		// from(select * from division_data_entity where div_id='$id' order by name asc)as one 
		// left join (select * from location_data_entity)as two on (one.loc_id=two.loc_id)
		// left join (select * from area_data_entity)as three on (one.corp_id = three.area_id)
		// left join (select * from zone_master)as four on (one.zone = four.z_id)
		// left join (select * from mpcb_zone)as five on (one.mpcb_zone = five.mpcb_z_id)
		// left join (select * from ward_data_entity)as six on (one.occu_ward = six.ward_id) ");
		$query = $this->db->query("select * from bmwregistration");

		return $query->result();
	}

	function get_latest_certificate_details($occupier_id)
	{
		//$occupier_id=$this->input->post('occupier_id');
		$query = $this->db->query("select * from certificatehistory where CustomerID='$occupier_id' and Iscancelled=0 order by CertificateID desc limit 1");
		return $query->result();
	}

	function get_all_occupiers_record($occupier_id)
	{
		$query = $this->db->query("select r.occupier_id,hd.latitude,hd.longitude from bmwregistration r, hcf_cpcb_data hd where r.occupier_id = hd.occupier_id and  r.occupier_id='$occupier_id'");
		return $query->result();
	}
	function get_occupier_certificate_records_old()

	{
		$id = $this->uri->segment('3');
		$this->db->where('CertificateID', $id);
		$query = $this->db->get('certificatehistory');
		return $query->result();
	}

	function get_occupier_certificate_records()
	{
		$id = $this->uri->segment('3');

		$query = $this->db->query("select r.charge_beds,r.old_cust_no,r.occupier_id, mpcb_registration_no,mpcb_date,mpcb_fdate,mpcb_valid_upto, bnh_no, bnh_date, bnh_fdate, bnh_tdate,m_registration_no,m_date,m_fdate,m_valid_upto,b_no, b_date, b_fdate, b_tdate,r.cust_code, r.occu_name ,occu_registration, reg_till_date,r.occu_add1, r.occu_add2,r.occu_add3, r.occu_add4,r.occu_pin, r.occu_category,r.cust_no, r.doctor_name,dr_designation,r.bmw_category,r.bmw_waste_qty,  c.CertificateID, c.CertificateNo, c.CertificateID,c.CertificateFrom,c.CertificateTo,c.CertificateDate,c.CustomerID,c.CertificateFrom,c.CertificateTo,c.CertificateDate,c.beds, c.UpdatedByID, cd.category_name, d.name as divname,l.loc_name, a.area_name,hd.codestring,r.is_covid,cm.cat_id, cm.category_name as category_group_name,bnh_beds,mpcb_beds,b_beds,m_beds from bmwregistration r, certificatehistory c,category_data_entity cd, division_data_entity d, area_data_entity a, hcf_cpcb_data hd, category_master cm, location_data_entity l where r.occu_area=a.area_id and r.occu_division=d.div_id and r.occupier_id=c.CustomerID and r.occupier_id = hd.occupier_id and cd.master_cat_id = cm.cat_id and r.occu_location_id = l.loc_id and CertificateID='$id' and r.occu_category=cd.cat_id order by CertificateFrom desc limit 1");		
		return $query->result();
	}

	function update_occupier_certificate($id)
	{

		$occupier_id= $this->input->post('occupier_id');

		$data = array(
			//'CustomerID' => $occupier_id,

			'CertificateFrom' => date('Y-m-d', strtotime($this->input->post('CertificateFrom') ?? '')),
			'CertificateTo' => date('Y-m-d', strtotime($this->input->post('CertificateTo') ?? '')),
			// 'Beds' => $this->input->post('Beds'),
			'CertificateDate' => date('Y-m-d', strtotime($this->input->post('CertificateDate') ?? '')),
			'm_registration_no' => $this->input->post('mpcb_auth_no'),
			'm_date' => date('Y-m-d', strtotime($this->input->post('mpcb_date') ?? '')),
			'm_fdate' => date('Y-m-d', strtotime($this->input->post('mpcb_from_date') ?? '')),
			'm_valid_upto' => date('Y-m-d', strtotime($this->input->post('mpcb_valid_upto') ?? '')),
			'm_beds' => $this->input->post('mpcb_beds'),
			'b_no' => $this->input->post('bnh_no'),
			'b_date' => date('Y-m-d', strtotime($this->input->post('bnh_date') ?? '')),
			'b_fdate' => date('Y-m-d', strtotime($this->input->post('bnh_from_date') ?? '')),
			'b_tdate' => date('Y-m-d', strtotime($this->input->post('bnh_valid_upto') ?? '')),
			'b_beds' => $this->input->post('bnh_beds'),

		);

		$this->db->where('CertificateID', $id);
		$insert_id = $this->db->update('certificatehistory', $data);


		$this->load->model('admin/Finance_model');

        $f_date = date('Y-m-d', strtotime($this->input->post('CertificateFrom')));
        $t_date = date('Y-m-d', strtotime($this->input->post('CertificateTo')));

        $fin_year = $this->Finance_model->get_active_fin_year();

        $from_date = date('Y-m-d', strtotime($fin_year->from_date));
        $to_date = date('Y-m-d', strtotime($fin_year->to_date));

		if ($f_date <= $from_date && $t_date >= $to_date)

            {
				$data = array(

					'mpcb_registration_no' => $this->input->post('mpcb_auth_no'),
					'mpcb_date' => date('Y-m-d', strtotime($this->input->post('mpcb_date') ?? '')),
					'mpcb_fdate' => date('Y-m-d', strtotime($this->input->post('mpcb_from_date') ?? '')),
					'mpcb_valid_upto' => date('Y-m-d', strtotime($this->input->post('mpcb_valid_upto') ?? '')),
					'mpcb_beds' => $this->input->post('mpcb_beds'),
					'bnh_no' => $this->input->post('bnh_no'),
					'bnh_date' => date('Y-m-d', strtotime($this->input->post('bnh_date') ?? '')),
					'bnh_fdate' => date('Y-m-d', strtotime($this->input->post('bnh_from_date') ?? '')),
					'bnh_tdate' => date('Y-m-d', strtotime($this->input->post('bnh_valid_upto') ?? '')),
					'bnh_beds' => $this->input->post('bnh_beds'),
		
		
				);
				$this->db->where('occupier_id', $occupier_id);
				$this->db->update('bmwregistration', $data);
		
		



			}







		if ($insert_id) {
			$user_se_id = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($user_se_id, 2, $page_name[1], 'certificatehistory', 'CertificateID', $id);
		}

		return $insert_id;
	}
	function add_po_details_record()
	{

		$data = array(
			'po_no' => $this->input->post('po_no'),
			'po_date' => date('Y-m-d', strtotime($this->input->post('po_date'))),
			'occupier_id' => $this->input->post('occupier_id'),
			'created_by' => $this->session->userdata('user_id'),
			'created_date' => date('Y-m-d'),
		);
		$this->db->insert('occupier_po_details', $data);

		$insert_id = $this->db->insert_id();
		$uid = $this->session->userdata('user_id');
		$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg = add_log_entry($uid, 1, $page_name[1], 'occupier_po_details', 'sr_no', $insert_id);
		return $insert_id;
	}
	function get_occupier_wise_po_details()
	{
		// if($from_date == '')
		// {
		// 	return;
		// }

		// $from_date=date('Y-m-d',strtotime($from_date));
		// $to_date=date('Y-m-d',strtotime($to_date));

		$occuCondition='';
		
		$query = $this->db->query("select p.*,r.cust_code,r.occu_name from occupier_po_details p, bmwregistration r where p.occupier_id = r.occupier_id order by po_date desc; ");
		return $query->result();
	}
	function get_occupier_wise_po_details_records($occupier_id)
	{
		// if($from_date == '')
		// {
		// 	return;
		// }

		// $from_date=date('Y-m-d',strtotime($from_date));
		// $to_date=date('Y-m-d',strtotime($to_date));

		$occuCondition='';
		
		$query = $this->db->query("select p.*,r.cust_code,r.occu_name from occupier_po_details p, bmwregistration r where p.occupier_id = r.occupier_id and p.occupier_id=$occupier_id order by po_date desc; ");
		return $query->result();
	}

	function delete_po_details_record($id)
	{
		$this->db->where('sr_no', $id);
		$res=$this->db->delete('occupier_po_details');
		if($res){
		$user_se_id=$this->session->userdata('session_id');			
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($user_se_id,3,$page_name[1],'occupier_po_details','sr_no',$id);
		return true;
		}	
		else {
		return false;	
		}
	}

	function get_po_details_by_id()
	{
		$sr_no = $this->uri->segment('3');
		$query = $this->db->query("select  * from occupier_po_details where sr_no='$sr_no'");
		return $query->result();
	}
	function update_po_details()
	{
		$id = $this->input->post('sr_no');
		// $data = array('po_no' => $this->input->post('po_no'), 'po_date' => $this->input->post('po_date'));
		$po_date = date('Y-m-d', strtotime($this->input->post('po_date')));

		$data = array(			
			'po_date' => $po_date,
			'po_no' => $this->input->post('po_no'),
			'occupier_id' => $this->input->post('occupier_id'),

		);

		$this->db->where('sr_no', $id);
		$insert_id = $this->db->update('occupier_po_details', $data);
		if ($id) {
			$uid = $this->session->userdata('user_id');
			$page_name = explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg = add_log_entry($uid, 2, $page_name[1], 'occupier_po_details', 'sr_no', $id);
			return true;
		} else {
			return false;
		}
	}



	function get_schema_records($id) {

	$created_date = date('Y-m-d');
	// $query=$this->db->query("select d.*,b.billing_schema_code,b.billing_schema_trans_id,b.billing_schema_id,if(billing_bedwise='Y',bed_rate,monthly_charges)as bed_rate, if(billing_freq='F','Yearly', if(billing_freq='M', 'monthly', if(billing_freq='Q', 'quarterly',if(billing_freq='H', 'Half Yr',''))))as billing_freq from (select * from occupier_div_cat_billing_details where occupier_id = '$id' order by created_date) as d left join (select * from billing_schema)as b on d.billing_schema_id=b.billing_schema_trans_id;");
	$query=$this->db->query("select * from ( select * from occupier_div_cat_billing_details where occupier_id = '$id' order by created_date desc ) as occ 
    left join ( select * from ( select monthly_charges,billing_bedwise,billing_schema_code,billing_schema_id,d.name,d.div_id,c.cat_id,c.category_name,if(billing_bedwise='Y',bed_rate,monthly_charges)as bed_rate,transport, if(billing_freq='F','Yearly', if(billing_freq='M', 'monthly', if(billing_freq='Q', 'quarterly',if(billing_freq='H', 'Half Yr',''))))as billing_freq,billing_schema_trans_id AS schema_trans_id from billing_schema_view bs,division_data_entity d,category_data_entity c where bs.division_id=d.div_id and bs.category_id=c.cat_id) as one inner join(select max(billing_schema_trans_id) as billing_schema_trans_id from billing_schema_view group by billing_schema_code ) as two on(one.schema_trans_id=two.billing_schema_trans_id)) as schema_data ON occ.billing_schema_id = schema_data.billing_schema_id  order by occ.created_date desc");
	return $query->result();
	
    }
	function get_schema_date($id) {

		$created_date = date('Y-m-d');
		$query=$this->db->query("select * from ( select * from occupier_div_cat_billing_details where occupier_id = '$id' order by created_date desc ) as occ 
		left join ( select * from ( select monthly_charges,billing_bedwise,billing_schema_code,billing_schema_id,d.name,d.div_id,c.cat_id,c.category_name,if(billing_bedwise='Y',bed_rate,monthly_charges)as bed_rate,transport, if(billing_freq='F','Yearly', if(billing_freq='M', 'monthly', if(billing_freq='Q', 'quarterly',if(billing_freq='H', 'Half Yr',''))))as billing_freq,billing_schema_trans_id AS schema_trans_id from billing_schema_view bs,division_data_entity d,category_data_entity c where bs.division_id=d.div_id and bs.category_id=c.cat_id) as one inner join(select max(billing_schema_trans_id) as billing_schema_trans_id from billing_schema_view group by billing_schema_code ) as two on(one.schema_trans_id=two.billing_schema_trans_id)) as schema_data ON occ.billing_schema_id = schema_data.billing_schema_id  order by occ.created_date desc limit 1");
		return $query->result();
		
		}
	
	function get_mpcb_bnh_records($id) {

		$query=$this->db->query("select CustomerID,m_registration_no,m_date,m_fdate,m_valid_upto,m_beds,b_no,b_date,b_fdate,b_tdate,b_beds,CertificateDate from certificatehistory where CustomerID='$id' order by CertificateDate desc;");
		return $query->result();
		
		}

		function get_occupier_summary_count_new()
		{
			date_default_timezone_set('Asia/Kolkata');
			$from_date = date('Y-m-d', strtotime($this->input->post('from')));
			$divi=$this->input->post('division');
			$occu_ward=$this->input->post('occu_ward');
			$occu_location_id=$this->input->post('occu_location_id');
			$undertaking = $this->input->post('undertaking');
			$zone=$this->input->post('zone');
			$mpcb_zone=$this->input->post('mpcb_zone');
			$occu_area=$this->input->post('city');
	
			$citycondition=""; $divicondition=""; $wardcondition=""; $loccondition="";$undertakingcondition = ""; $mpcbzonecondition = ""; $zonecondition = "";
	
			if($occu_area != "" )
			$citycondition="and r.occu_area = $occu_area ";
	
			if($divi != "" )
			$divicondition="and r.occu_division = $divi";
		else
			$divicondition="";
			if($occu_ward != "")
				 $wardcondition="and d.occu_ward = '$occu_ward'";
				else
				$wardcondition="";
			if($occu_location_id != "")
				$loccondition="and occu_location_id='$occu_location_id'";
			else
			$loccondition="";
	
			if($zone != "")
				$zonecondition="and r.zone='$zone'";
			else
				$zonecondition="";
				if($mpcb_zone != "")
				$mpcbzonecondition="and r.mpcb_zone='$mpcb_zone'";
			else
				$mpcbzonecondition="";
				if ($undertaking != "") 
				$undertakingcondition = "and e.undertaking='$undertaking'";	
		else
		$undertakingcondition="";
	
			$query = $this->db->query("select * from category_master order by category_name asc");
			$cat_id = $query->result();
	
			$total_conditions1 = ""; $total_conditions2 = ""; 
	
			foreach ($cat_id as $r):
				$c = $r->cat_id;
				if($c==18)
				{
					$total_conditions1 = $total_conditions1 . '' ."
SUM(CASE WHEN c.master_cat_id = '$c' AND e.undertaking='Private' AND beds_count <= 50 THEN beds_count ELSE 0 END) AS count1_private_$c,
COUNT(CASE WHEN c.master_cat_id = '$c' AND e.undertaking='Private' AND beds_count <= 50 THEN 1 END) AS occupier1_private_$c,

SUM(CASE WHEN c.master_cat_id = '$c' AND e.undertaking='Private' AND beds_count BETWEEN 51 AND 500 THEN beds_count ELSE 0 END) AS count2_private_$c,
COUNT(CASE WHEN c.master_cat_id = '$c' AND e.undertaking='Private' AND beds_count BETWEEN 51 AND 500 THEN 1 END) AS occupier2_private_$c,

SUM(CASE WHEN c.master_cat_id = '$c' AND e.undertaking='Private' AND beds_count >= 500 THEN beds_count ELSE 0 END) AS count3_private_$c,
COUNT(CASE WHEN c.master_cat_id = '$c' AND e.undertaking='Private' AND beds_count >= 500 THEN 1 END) AS occupier3_private_$c,
";
					
$total_conditions2 = $total_conditions2 . '' ."
SUM(CASE WHEN c.master_cat_id = '$c' AND e.undertaking='Government' AND beds_count <= 50 THEN beds_count ELSE 0 END) AS count1_gov_$c,
COUNT(CASE WHEN c.master_cat_id = '$c' AND e.undertaking='Government' AND beds_count <= 50 THEN 1 END) AS occupier1_gov_$c,

SUM(CASE WHEN c.master_cat_id = '$c' AND e.undertaking='Government' AND beds_count BETWEEN 51 AND 500 THEN beds_count ELSE 0 END) AS count2_gov_$c,
COUNT(CASE WHEN c.master_cat_id = '$c' AND e.undertaking='Government' AND beds_count BETWEEN 51 AND 500 THEN 1 END) AS occupier2_gov_$c,

SUM(CASE WHEN c.master_cat_id = '$c' AND e.undertaking='Government' AND beds_count >= 500 THEN beds_count ELSE 0 END) AS count3_gov_$c,
COUNT(CASE WHEN c.master_cat_id = '$c' AND e.undertaking='Government' AND beds_count >= 500 THEN 1 END) AS occupier3_gov_$c,
";	
				}else if($c==23)
				{
					$total_conditions1 = $total_conditions1 . '' ."
SUM(CASE WHEN c.master_cat_id = '$c' AND e.undertaking='Private' AND beds_count <= 50 THEN beds_count ELSE 0 END) AS count1_private_$c,
COUNT(CASE WHEN c.master_cat_id = '$c' AND e.undertaking='Private' AND beds_count <= 50 THEN 1 END) AS occupier1_private_$c,

SUM(CASE WHEN c.master_cat_id = '$c' AND e.undertaking='Private' AND beds_count BETWEEN 51 AND 500 THEN beds_count ELSE 0 END) AS count2_private_$c,
COUNT(CASE WHEN c.master_cat_id = '$c' AND e.undertaking='Private' AND beds_count BETWEEN 51 AND 500 THEN 1 END) AS occupier2_private_$c,

SUM(CASE WHEN c.master_cat_id = '$c' AND e.undertaking='Private' AND beds_count >= 500 THEN beds_count ELSE 0 END) AS count3_private_$c,
COUNT(CASE WHEN c.master_cat_id = '$c' AND e.undertaking='Private' AND beds_count >= 500 THEN 1 END) AS occupier3_private_$c,
";
					
$total_conditions2 = $total_conditions2 . '' ."
SUM(CASE WHEN c.master_cat_id = '$c' AND e.undertaking='Government' AND beds_count <= 50 THEN beds_count ELSE 0 END) AS count1gov_$c,
COUNT(CASE WHEN c.master_cat_id = '$c' AND e.undertaking='Government' AND beds_count <= 50 THEN 1 END) AS occupier1_gov_$c,

SUM(CASE WHEN c.master_cat_id = '$c' AND e.undertaking='Government' AND beds_count BETWEEN 51 AND 500 THEN beds_count ELSE 0 END) AS count2gov_$c,
COUNT(CASE WHEN c.master_cat_id = '$c' AND e.undertaking='Government' AND beds_count BETWEEN 51 AND 500 THEN 1 END) AS occupier2_gov_$c,

SUM(CASE WHEN c.master_cat_id = '$c' AND e.undertaking='Government' AND beds_count >= 500 THEN beds_count ELSE 0 END) AS count3gov_$c,
COUNT(CASE WHEN c.master_cat_id = '$c' AND e.undertaking='Government' AND beds_count >= 500 THEN 1 END) AS occupier3_gov_$c,
";					}
				else
				{					
					   $total_conditions1 = $total_conditions1 . '' . "
					   SUM(CASE WHEN c.master_cat_id = '$c' THEN beds_count ELSE 0 END) AS count_$c,
					   COUNT(CASE WHEN c.master_cat_id = '$c' THEN 1 END) AS occupier_$c,
					   ";			
					   
					   // $total_conditions2 = '';
				}
			endforeach;
		
	
			$query = $this->db->query("select d.name as divisionname, $total_conditions1 $total_conditions2 occu_registration,r.occu_closure_date,r.is_closed,SUM(r.beds_count) AS beds_count, count(*) as total_count,r.occu_division,r.mpcb_zone,r.zone,occu_location_id,d.occu_ward,e.undertaking,cm.category_name FROM division_data_entity d, bmwregistration r, category_data_entity c,category_master cm,occupier_extra_details e where r.occu_division = d.div_id and c.cat_id = r.occu_category and c.master_cat_id=cm.cat_id and r.occupier_id=e.occupier_id
			$citycondition $divicondition $wardcondition $loccondition $undertakingcondition $mpcbzonecondition $zonecondition and (r.is_closed = '0' OR (r.is_closed >= '1' and occu_closure_date>'$from_date')) and r.occu_registration <='$from_date' group by d.name");

			return $query->result();
		}
	
	/***************************  End Ci Model  **************************************************/


}





