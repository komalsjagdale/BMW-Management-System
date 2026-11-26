<?php

class Occupier_model extends CI_Model {

	function __construct() {
            parent::__construct();
           	$this->load->helper('barcodedetails_helper.php');
    }

	function get_occupier_list()
	{
		//$query=$this->db->query("select * from bmwregistration");
		$query=$this->db->query("select b.*,d.name,c.category_name from bmwregistration b,division_data_entity d,category_data_entity c where b.occu_division=d.div_id and c.cat_id=b.occu_category");
		return $query->result();
	}

    function get_occu_records() {
        //$query=$this->db->query("select occupier_id, cust_no, cust_code, occu_name from bmwregistration;");
		$query=$this->db->query("select occupier_id, cust_no, cust_code, occu_name from bmwregistration order by occu_name;");
        return $query->result();
    }

    function get_occu_details() {
        $occupier_id=$this->input->post('occupier_id');
	if($occupier_id=='')
        	$occupier_id=$this->uri->segment('3');
        $query=$this->db->query("select b.*, c.category_name, a.area_name, l.loc_name, d.name, r.route_name, w.ward_name, z.zonename from bmwregistration b, category_master c, area_data_entity a, location_data_entity l, division_data_entity d, ward_data_entity w, zone_master z, routemaster r where b.occu_category = c.cat_id and b.occu_area = a.area_id and b.occu_location_id = l.loc_id and b.occu_division = d.div_id and b.occu_ward = w.ward_id and b.zone = z.z_id and b.occu_route_id = r.route_master_id and b.occupier_id = '$occupier_id' ");
     	return $query->result();
    }

    function find_cust_code($occu_id)
	{
		$query=$this->db->query("select cust_no from bmwregistration where occupier_id=$occu_id ;");
		return $query->row('cust_no');
	}

	function get_cust_code() {
		$query=$this->db->query("select max(cust_no) as rcount from bmwregistration;");
		return $query->row('rcount');
	}

	function get_ledger_records_for_drcr() { // General ledger Accounts Name
		$query=$this->db->query("select gl.*, ag.group_name from general_ledger gl, account_group ag  where gl.group_no=ag.group_no and( group_name='Sundray debitors' or  group_name='Sundray creditors') ");
         return $query->result();
	}

	function get_records_sort_by_order()
	{
		$this->db->order_by("occu_name","asc");
		$query = $this->db->get('bmwregistration');
		return $query->result();
	}

    function get_occupier_records_beds_change()
    {
       $occupier_id=$this->uri->segment('3');
       $query=$this->db->query("select cust_code,occu_name,occupier_id,beds_count as pbeds_cnt,beds_count as beds ,occu_registration  from bmwregistration r where r.occupier_id='$occupier_id' order by cust_code");
        return $query->result();
    }

	function get_category_code()
	{
		$category_id = $this->input->post('category_id');
		$query= $this->db->query("select category_name from category_data_entity where cat_id = '$category_id'" );

		return $query->row('category_name');
	}

	function get_category_dis_records()
	{
		$occupier_id = $this->input->post('occupier_id');
		$query= $this->db->query("select category_name from category_data_entity c,bmwregistration r
		                         where r.occu_category=c.cat_id and r.cust_code='$occupier_id';" );

         return $query->result();
	}

	function get_category_bedwise()//used in schema details for category group
	{
		$cat_id = $this->input->post('sub_category_id');
		$query= $this->db->query("select is_beded from category_master where category_master.cat_id = '$cat_id'" );

		return $query->result();
	}

	function get_category_bedwise_by_name()
	{
		$cat_name = $this->input->post('cat_name');
		$query= $this->db->query("select is_beded from category_data_entity where category_data_entity.category_name = '$cat_name'" );

		return $query->result();
	}

	function get_transpotation_charge()
	{
		$div_id = $this->input->post('div_id');
		$query= $this->db->query("select conveyance from division_data_entity where div_id = '$div_id'" );

		return $query->row('conveyance');
	}

	function get_direct_billing($div_id)
    {

        $query= $this->db->query("select direct_billing from division_data_entity where division_data_entity.div_id = '$div_id'" );
        return $query->row('direct_billing');
    }

	function get_division_change()
	{
		$div_id = $this->input->post('div_id');
		//$query= $this->db->query("select * from billing_schema_view,division_data_entity where division_data_entity.div_id = billing_schema_view.division_id and billing_schema_view.division_id = '$div_id'" );
		$query= $this->db->query("select category_name,billing_schema_id from  billing_schema_view d,category_data_entity c where c.cat_id=d.category_id and d.division_id='$div_id' group by category_name" );

		return $query->result();
	}
    /*billing Rates details for occupier*/

    function get_fincial_year()
    {

    $query= $this->db->query("select to_date,from_date from financial_details where active=1;");
    return $query->result();
    }

    function get_discount_percentage()
       {
              $query= $this->db->query("select discount_rate_one,discount_rate_three from discount order by disc_app_date desc limit 1;");
              return $query->row('discount_rate_one');

       }

    function get_billing_rates_for_occupier()
    {
        $this->load->helper('myinterest');
        $this->load->helper('tax');
        $reg_date = $this->input->post('reg_date');
        $schema_id = $this->input->post('schema_id');
        $discount='';$disc='';
        $fin_year=$this->get_fincial_year();

        $discount=$this->get_discount_percentage();
        if(!empty($discount))
        {
            $disc=($discount/100);
        }
        else {
            $disc=0;
        }

            foreach($fin_year as $row)
            {
             $from_date=$row->from_date;
             $to_date=$row->to_date;
            }

        $query= $this->db->query("select assured_rate_type,direct_billing,cor_sec_period,cor_sec_period_desc,cor_sec_amount,cor_sec_dep_type,billing_freq,
       pespl_sec_period,pespl_sec_period_desc,pespl_sec_dep_amount,pespl_sec_dep_type,bed_rate,monthly_charges,updated_date,datediff('$to_date','$reg_date')+1 as fin_days,'$disc' as discount,
        ((monthly_charges/(datediff('$from_date','$to_date')+1))*(datediff('$reg_date','$to_date')+1)) as fin_charges from billing_schema_view bs, division_data_entity d where bs.division_id=d.div_id and billing_schema_id='$schema_id' and updated_date <='$reg_date' order by updated_date desc limit 1;");
        return $query->result();



    }

	function get_occupier_prev_bal()
	{
		date_default_timezone_set('Asia/Kolkata');

		$occupier_id = $this->input->post('data_id');

		$from_date=date("Y-m-d");

		$query= $this->db->query("select cust_code,SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS opening_sum , Case when
				opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END as opening
				from bmwregistration, voucher_transactions v
				where r.occupier_id = v.OccupierID and
				r.occupier_id = '$occupier_id' and
				VoucherDate < '$from_date' 	" );

		$data =$query->row('opening,opening_sum');
		//return $data;
		return $query->result();
	}



	function get_occupier_bag_descr()
		{
			date_default_timezone_set('Asia/Kolkata');

			$occupier_id = $this->input->post('data_id');

			$query= $this->db->query("select invoice_id
	from bag_sale_header
	where
	occupier_id = '$occupier_id'
	ORDER BY sale_date DESC LIMIT 1
	" );

		$data= $query->row();

		if(empty($data))
		{
			return array();
		}

		$invoice_id =$data->invoice_id;

		$query= $this->db->query("select bags_description
	from bag_sale_header, bag_sale_transaction_data_entity,bag_data_entity
	where bag_sale_header.invoice_id = bag_sale_transaction_data_entity.InvoiceID
	and bag_sale_transaction_data_entity.bag_id = bag_data_entity.bag_id
	and bag_sale_transaction_data_entity.InvoiceID = '$invoice_id'	" );
			return $query->result();

		}


	function get_credit_notes()
	{
		date_default_timezone_set('Asia/Kolkata');

		$from_date=date('Y-m-d',strtotime($this->input->post('from')));
		$to_date=date('Y-m-d',strtotime($this->input->post('to')));

		$query= $this->db->query("select b.cust_no as cust_no
								from bmwregistration b
								order by b.cust_no desc
								limit 1;" );

		if($query->num_rows >= 1)
		{
			return $query->result();
		}
	}

	function get_receipt_register_with_dates()
	{
		$divi=$this->input->post('division_id');
		$category=$this->input->post('category_id');
		$zone_id=$this->input->post('zone_id');
		$city_id=$this->input->post('city_id');
		$bagreceipt=$this->input->post('bagreceipt');

	    	$divicondition=""; $categorycondition=""; $zonecondition='';$citycondition='';

		if($divi != "" )
			$divicondition="and r.occu_division = $divi";

		if($category != "")
			 $categorycondition="and r.occu_category='$category'";

		if($zone_id != "")
			 $zonecondition="and r.zone='$zone_id'";

		if($city_id != "")
			 $citycondition="and r.occu_area='$city_id'";

		$cash=$this->input->post('cash');
		$cheque=$this->input->post('cheque');
		$other=$this->input->post('other');
		$cancel=$this->input->post('cancel');
		$condition="";

		//cash
		if($cash=='YES') {
			$cashcondition='cash';
		}
		else {
			$cashcondition=-1;
		}

		//cheque
		if($cheque=='NO') {
			$chequecondition='cheque';
		}
		else {
			$chequecondition=-1;
		}

		//other
		if($other=='False') {
			$othercondition='other';
			$onlinecondition='online';
		}
		else {
			$othercondition=-1;
			$onlinecondition=-1;
		}
		if($cancel=='1') {
			$cancelcond="";
		}
		else
		{
			$cancelcond="and cancel=0";
		}

		if($cash!='' || $cheque!='' || $other!='')
		{
		  $condition="and receipt_type IN ('$cashcondition','$chequecondition','$othercondition','$onlinecondition')";
		}
		else {
		  $condition="";
		}

		$status ="";

		if($this->input->post('from') == '')
		{
			return;
		}
		$from_date=date('Y-m-d',strtotime($this->input->post('from')));
		$to_date=date('Y-m-d',strtotime($this->input->post('to')));
		$to_date=$to_date." 23:59:59";

		if($bagreceipt=='YES')
			$Bag_condition="";
		else
			$Bag_condition="and v.trans_type not in('Sticker Sale','Bag sale')";

		 $query= $this->db->query("select v.*, d.name as div_name ,is_closed,occu_closure_date,cust_code,occu_name, occu_category from bmwregistration r, division_data_entity d, voucher_transaction v where r.occupier_id=v.occupier_id and v.voucher_date between '$from_date' and '$to_date' and r.occu_division=d.div_id
                     $condition $cancelcond $divicondition $categorycondition $zonecondition $citycondition $Bag_condition and v.voucher_type ='R' and v.drcr_type='cr'  group by voucher_code order by d.name, r.occu_name,v.voucher_date" );

				return $query->result();
	}
	function get_cheque_return()
	{
		if($this->input->post('from') == '')
		{
			return;
		}
		$from_date=date('Y-m-d',strtotime($this->input->post('from')));
		$to_date=date('Y-m-d',strtotime($this->input->post('to')));
		$occupier_id=$this->input->post('occupier_id');
		$divi=$this->input->post('division_id');
		$category_id =$this->input->post('category_id');

		$divicondition="";
		$categorycondition="";
		$occupiercondition="";

		if($divi != "" )
            		$divicondition="and r.occu_division = $divi";
		if($category_id != "")
			 $categorycondition="and r.occu_category=$category_id ";
		if($occupier_id != "")
			$occupiercondition="and r.occupier_id=$occupier_id ";
		$cancel_inv= $this->input->post('cancel_inv');
		$cancelcondition="";
		if($cancel_inv==1)
		    $cancelcondition="";
		else
		    $cancelcondition="and v.cancel=0";

        	$close='No';

		$query= $this->db->query("select is_closed,occu_closure_date,v.*,gl.account_name,cust_code,occu_name from bmwregistration r,general_ledger gl,voucher_transaction v,division_data_entity d
			where v.occupier_id = r.occupier_id and v.account_id=gl.account_id and r.occu_division=d.div_id $divicondition $categorycondition $occupiercondition $cancelcondition
			and v.voucher_date between '$from_date' and '$to_date' and v.drcr_type='dr' and v.voucher_type in('P','PSD')
			and (is_closed='NO' OR (is_closed='YES' AND occu_closure_date>'$from_date')) order by voucher_id,v.voucher_date asc" );

		return $query->result();

	}
	function get_invoice_list_with_dates()
	{
		date_default_timezone_set('Asia/Kolkata');
		$from_date=date('Y-m-d',strtotime($this->input->post('from')));
		$to_date=date('Y-m-d',strtotime($this->input->post('to')));
		$divi=$this->input->post('division');
		$category=$this->input->post('category');
		$zone=$this->input->post('zone');
		$invoice_type = $this->input->post('invoice_type');
		$cancel_inv= $this->input->post('cancel_inv');
		$cancelcondition="";
		if($cancel_inv==1)
		    $cancelcondition="";
		else
		    $cancelcondition="and i.cancel=0";

		$divicondition="";
		$categorycondition="";
		$zonecondition="";
		$invoiceTypeCondition="";

		if($divi != "")
		    $divicondition="and b.occu_division = $divi";

		if($category != "")
		     $categorycondition="and b.occu_category='$category'";

		if($zone!="")
		    $zonecondition="and b.zone='$zone'";

		 if($invoice_type == 1) {	//Registration Invoice
		 	$invoiceTypeCondition=" and i.voucher_type='REG' and i.voucher_code LIKE '%/REG%'";
		 }elseif($invoice_type == 2) {	//Bag Sale Incoice
		 	$invoiceTypeCondition="and i.voucher_type='S' and trans_type='Bag sale'";
		 }elseif($invoice_type == 3) {	//Barcode Invoice
		 	$invoiceTypeCondition="and i.voucher_type='S' and trans_type='Sticker Sale' ";
		 }elseif($invoice_type == 4) {	//Excess At Invoice
		 	$invoiceTypeCondition="and i.voucher_type='S' and i.voucher_code LIKE '%/EX/%'";
		 }elseif($invoice_type == 5) {	//Yearly/Monthly Invoice
		 	$invoiceTypeCondition="and i.voucher_type='S' and i.voucher_code LIKE '%/S/%' and i.narration='invoice generated'";
		 }elseif($invoice_type == 6) {	//COVID Invoice
		 	$invoiceTypeCondition="and i.voucher_code LIKE '%/CD/%'";
		 }


      /* $query= $this->db->query("select one.*, two.InvoiceNo from (select zone,occu_division, occu_category, voucher_code as InvoiceCode, voucher_date as InvoiceDate, cancel as IsCancelled ,cust_code,occu_name,amount as GrandTotal,narration,trans_id, d.name as divname from voucher_transaction i,
        bmwregistration b, division_data_entity d where b.occupier_id=i.occupier_id and b.occu_division=d.div_id and voucher_date >= '$from_date' and voucher_date <= '$to_date' and voucher_type='S' and i.drcr_type='dr' and cancel=0 $divicondition $categorycondition $zonecondition)as one left join(select InvoiceNo,invoice_id from bag_sale_header where sale_date between '$from_date' and '$to_date')as two on(one.trans_id=two.invoice_id) order by InvoiceDate, one.InvoiceCode");
      */
        $query= $this->db->query("select one.*, if(two.InvoiceNo,two.InvoiceNo,three.InvoiceCode) as InvoiceNo from (select zone,occu_division, occu_category, voucher_code as InvoiceCode, voucher_date as InvoiceDate, cancel as IsCancelled ,cust_code,occu_name,amount as GrandTotal,narration,trans_id, d.name as divname from voucher_transaction i,
        bmwregistration b, division_data_entity d where b.occupier_id=i.occupier_id and b.occu_division=d.div_id and date(voucher_date) between '$from_date' and '$to_date' and voucher_type in('S','REG') and i.drcr_type='dr' $invoiceTypeCondition $cancelcondition $divicondition $categorycondition $zonecondition)as one left join(select InvoiceNo,invoice_id from bag_sale_header where sale_date between '$from_date' and '$to_date')as two on(one.trans_id=two.invoice_id) left join(select  InvoiceID, InvoiceCode from barcodeinvmaster where InvoiceDate between '$from_date' and '$to_date')as three on(one.trans_id=three.InvoiceID) order by InvoiceDate, one.InvoiceCode");

		return $query->result();
	}

	function get_debit_notes_with_dates()
	{
		if($this->input->post('from') == '')
		{
			return;
		}

		$from_date=date('Y-m-d',strtotime($this->input->post('from')));
		$to_date=date('Y-m-d',strtotime($this->input->post('to')));

		$occupier_id=$this->input->post('occupier_id');
		$divi=$this->input->post('division_id');
		$category_id =$this->input->post('category_id');
		$zone_id = $this->input->post('zone_id');

		$divicondition="";
		$categorycondition="";
		$occupiercondition="";
		$zone_condition="";

		if($divi != "" )
            $divicondition="and r.occu_division = $divi";
		if($category_id != "")
			 $categorycondition="and r.occu_category=$category_id ";
		if($occupier_id != "")
			$occupiercondition="and r.occupier_id=$occupier_id ";
		if($zone_id!='')
			$zone_condition="and r.zone='$zone_id'";

		$cancel_inv= $this->input->post('cancel_inv');
		$cancelcondition="";
		if($cancel_inv==1)
		    $cancelcondition="";
		else
		    $cancelcondition="and v.cancel=0";
		//and (is_closed='0' OR (is_closed='1' AND occu_closure_date>'$from_date'))
		$query= $this->db->query("select is_closed,occu_closure_date,v.*,gl.account_name,cust_code,occu_name,zone from bmwregistration r,general_ledger gl,voucher_transaction v,division_data_entity d, zone_master z
			where v.occupier_id = r.occupier_id and v.account_id=gl.account_id and r.occu_division=d.div_id and r.zone=z.z_id $divicondition $categorycondition $occupiercondition $zone_condition $cancelcondition
			and v.voucher_date between '$from_date' and '$to_date' and v.drcr_type='dr' and v.voucher_type = 'D' and v.cancel=0  order by voucher_id,v.voucher_date asc" );

		return $query->result();
	}

	function get_credit_notes_with_dates()
	{
		if($this->input->post('from') == '')
		{
			return;
		}

		$from_date=date('Y-m-d',strtotime($this->input->post('from')));
		$to_date=date('Y-m-d',strtotime($this->input->post('to')));

		$occupier_id=$this->input->post('occupier_id');
		$divi=$this->input->post('division_id');
		$category_id =$this->input->post('category_id');
		$zone_id = $this->input->post('zone_id');

		$divicondition="";
		$categorycondition="";
		$occupiercondition="";
		$zone_condition="";

		if($divi != "" )
            		$divicondition="and r.occu_division = $divi";
		if($category_id != "")
			 $categorycondition="and r.occu_category=$category_id ";
		if($occupier_id != "")
			$occupiercondition="and r.occupier_id=$occupier_id ";
		if($zone_id!='')
			$zone_condition="and r.zone='$zone_id'";

		$cancel_inv= $this->input->post('cancel_inv');
		$cancelcondition="";
		if($cancel_inv==1)
		    $cancelcondition="";
		else
		    $cancelcondition="and v.cancel=0";

		$query= $this->db->query("select is_closed,occu_closure_date,v.*,gl.account_name,cust_code,occu_name,zone from bmwregistration r,general_ledger gl,voucher_transaction v,division_data_entity d, zone_master z
			where v.occupier_id = r.occupier_id and v.account_id=gl.account_id and r.occu_division=d.div_id and r.zone=z.z_id $divicondition $categorycondition $occupiercondition $zone_condition $cancelcondition
			and v.voucher_date between '$from_date' and '$to_date' and v.drcr_type='cr' and v.voucher_type = 'C'
			order by voucher_id,v.voucher_date asc" );

		return $query->result();
	}

	function get_security_deposite_with_dates()
	{
		if($this->input->post('from') == '')
		{
			return;
		}

		$from_date=date('Y-m-d',strtotime($this->input->post('from')));
		$to_date=date('Y-m-d',strtotime($this->input->post('to')));

		$occupier_id=$this->input->post('occupier_id');
		$divi=$this->input->post('division_id');
		$category_id =$this->input->post('category_id');
		$divicondition="";
		$categorycondition="";
		$occupiercondition="";

		if($divi != "" )
            $divicondition="and r.occu_division = $divi";
		if($category_id != "")
			 $categorycondition="and r.occu_category=$category_id ";
		if($occupier_id != "")
			$occupiercondition="and r.occupier_id=$occupier_id ";

		$query= $this->db->query("select is_closed,occu_closure_date,v.*, gl.account_name,cust_code,occu_name from bmwregistration r,voucher_transaction v,general_ledger gl,division_data_entity d
			where v.occupier_id = r.occupier_id and v.account_id=gl.account_id and r.occu_division=d.div_id $divicondition $categorycondition $occupiercondition
			and v.voucher_date between '$from_date' and '$to_date' and v.drcr_type='cr' and v.voucher_type = 'SD'
			and (is_closed='NO' OR (is_closed='YES' AND occu_closure_date>'$from_date')) order by voucher_id,v.voucher_date asc" );

		return $query->result();
	}

	function get_occupier_reg_no()
	{
		$query= $this->db->query("select b.cust_no as cust_no
								from bmwregistration b
								order by b.cust_no desc
								limit 1;" );

		if($query->num_rows >= 1)
		{
			return ($query->row('cust_no'));
		}

	}

	function get_occupier_ledger_id($occupier_id)
	{
		$query= $this->db->query("select b.ledger_id as ledger_id
								from bmwregistration b	where b.occupier_id = '$occupier_id'" );
		return $query->row('ledger_id');
	}


	function get_occupier_diplay_name()
	{
		$occupier_id=$this->uri->segment('3');
		$query= $this->db->query("select cust_code,occu_name from bmwregistration b where b.occupier_id = '$occupier_id' " );
		return $query->result();
	}

	// sales b_sticker
	function get_occupier_diplay_name_sales_bstikcer()
	{
		$occupier_id=$this->uri->segment('4');
		$query= $this->db->query("select cust_code,occu_name from bmwregistration b where b.occupier_id = '$occupier_id' " );
		return $query->result();
	}

	function get_occu_diplay_name($occupier_id)
	{
		$query= $this->db->query("select cust_code,occu_name from bmwregistration b where b.occupier_id = '$occupier_id' " );
		return $query->result();
	}

	function get_occupier_diplay_name_address($occupier_id)
	{
		$query= $this->db->query("select cust_code,occu_name,occu_add1,coalesce(occu_add2,'') as occu_add2 ,coalesce(occu_add3,'') as occu_add3,coalesce(occu_add4,'') as occu_add4,occu_pin
								from bmwregistration b	where b.occupier_id = '$occupier_id'" );
		return $query->result();
	}
	function get_occupier_code($prefix)
	{
		$query= $this->db->query("select b.cust_code as cust_code from bmwregistration b where cust_code like '$prefix%' order by b.cust_code desc limit 1" );
		return $cust_code=$query->row('cust_code');
	}

	function get_occupier_summary_count()
	{
		date_default_timezone_set('Asia/Kolkata');
		$from_date=date('Y-m-d',strtotime($this->input->post('from')));

		$query=$this->db->query("select * from category_master order by category_name asc");
	    $cat_id=$query->result();

	 	$total_conditions="";

		 foreach($cat_id as $r):
		 	$c=$r->cat_id;
			$total_conditions=$total_conditions.''."SUM(CASE WHEN c.master_cat_id = '$c' THEN 1 ELSE 0 END) AS count$c,";
		 endforeach;

		$query= $this->db->query("select d.name as divisionname, $total_conditions occu_registration,SUM(r.beds_count) AS beds_count, count(*) as total_count,r.occu_division FROM division_data_entity d, bmwregistration r, category_data_entity c where r.occu_division = d.div_id and c.cat_id = r.occu_category and r.is_closed = 'NO' OR (is_closed='YES' and occu_closure_date>'$from_date' ) and r.occu_registration <='$from_date' group by d.name" );
		//$query= $this->db->query("select d.name as divisionname, SUM(CASE WHEN c.master_cat_id = 1 THEN 1 ELSE 0 END) AS nursery_count, SUM(CASE WHEN c.master_cat_id = 2 THEN 1 ELSE 0 END) AS bloodbank_count, SUM(CASE WHEN c.master_cat_id = 3 THEN 1 ELSE 0 END) AS pathlab_count, SUM(CASE WHEN c.master_cat_id = 4 THEN 1 ELSE 0 END) AS dispensary_count, occu_registration,SUM(r.beds_count) AS beds_count, count(*) as total_count FROM division_data_entity d, bmwregistration r, category_data_entity c where r.occu_division = d.div_id and c.cat_id = r.occu_category and r.is_closed = 'NO' OR (is_closed='YES' and occu_closure_date>'$from_date' ) and r.occu_registration <='$from_date' group by d.name;" );

		return $query->result();

	}

	function get_occupier_summary_count_as_on_date()
	{
		$sel_date=$this->input->post('sel_date');

		$query= $this->db->query("select division_data_entity.name as divisionname,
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
 		group by division_data_entity.name;" );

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

		$query=$this->db->query("select cust_no from bmwregistration where occupier_id='$id';");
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
		$this->db->order_by("cust_code","asc");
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
		$query=$this->db->query("select * from bmwregistration where occupier_id = '$id'");
        	return $query->result();
	}
	function get_records_by_occu_division_code($id)
	{
		$query=$this->db->query("select * from bmwregistration where occupier_id = '$id'");
        	return $query->result();
	}

   function get_print_document($occupier_id)
   {
        $query=$this->db->query("select r.*,category_name,d.name as divName from bmwregistration r, division_data_entity d, category_data_entity c where r.occu_division=d.div_id and r.occu_category=c.cat_id and occupier_id = '$occupier_id'");
        return $query->result();
    }


	function get_image_document($id)
	{

		$query=$this->db->query("select d.occupier_id, d.document_image, image_type from discontinue_history d  where d.occupier_id='$id'");
		return $query->result();
	}

	function get_occu_parent_records()
	{

		$query=$this->db->query("select * from bmwregistration order by occu_name ");
		return $query->result();
	}

	function add_occupier_record()
	{
		$billing_schema_id=$this->input->post('occu_schema_id');
		$beds_count=$this->input->post('beds');
		$today_date = date('Y-m-d');
		$time=strtotime($this->input->post('occu_regi_date'));
		$occu_regi_date = date('Y-m-d',$time);

		$time=strtotime($this->input->post('occu_acti_date'));
		$occu_acti_date = date('Y-m-d',$time);

		$time=strtotime($this->input->post('occu_foundation_date'));
		$occu_foundation_date = date('Y-m-d',$time);

		$this->load->model('occupier/occupier_model');
	 	$temp_cust_code = $this->occupier_model->get_cust_code();
	 	$cust_reg_no = generate_cust_code($temp_cust_code);

		$time=strtotime($this->input->post('mpcb_date'));
		$mpcb_date = date('Y-m-d',$time);

		$time=strtotime($this->input->post('mpcb_valid_upto'));
		$mpcb_valid_upto = date('Y-m-d',$time);

		$cat_id = $this->input->post('category_id');
		$div_id = $this->input->post('occu_division');
		$this->load->model('category/category_model');
		$category_prefix=$this->category_model->get_records_by_id_as_row_code($cat_id);
		$this->load->model('division/Pmc_division_model');
		$division_prefix=$this->Pmc_division_model->get_division_prefix($div_id);
		$prefix=$division_prefix.$category_prefix;

		$this->load->model('occupier/occupier_model');
		$max_code =$this->occupier_model->get_occupier_code($prefix);
		$digit=str_pad(substr($max_code,4)+1,4,'0',STR_PAD_LEFT);
		$next_number=sprintf("%04d",$digit);
     	 	$cust_code=$prefix.$next_number;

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
			'occu_faxno' => $this->input->post('occu_faxno'),
			'occu_location_id' => $this->input->post('occu_location_id'),
			//'cust_code'=> $this->input->post('cust_code'),
			//'cust_no'=> $this->input->post('cust_no'),
			'cust_code'=> $cust_code,
			'cust_no'=> $cust_reg_no,
			'password'=>$this->input->post('cust_code'),
			'occu_pin' => $this->input->post('occu_pin'),
			'occu_division' => $this->input->post('occu_division'),
			'occu_ward' => $this->input->post('occu_ward'),
			'occu_area' => $this->input->post('occu_area'),
			'occu_category' => $this->input->post('category_id'),
			'occu_schema_id' => $this->input->post('occu_schema_id'),
			'occu_typofest' => $this->input->post('occu_typofest'),
			'occu_route_id' => $this->input->post('occu_route_id'),
			'occu_registration'=> $occu_regi_date,
			'occu_acti_date' => $occu_acti_date,
			'occu_ce_act_no' => $this->input->post('occu_ce_act_no'),
			'occu_builtarea' => $this->input->post('occu_builtarea'),
			'beds_count' => $beds_count,
			'is_closed'=>'NO',
			'occu_foundation_date' => $occu_foundation_date,
			'contact_person' => $this->input->post('contact_person'),
			'contact_ph_num' => $this->input->post('contact_ph_num'),
			//'license_no' => $this->input->post('license_no'),
			'zone' => $this->input->post('zone_id'),
			'reg_till_date'=>date('Y-m-d',strtotime($this->input->post('reg_till_date'))),
			'degree_reg_no'=> $this->input->post('dr_reg_no'),
			'doctor_address' => $this->input->post('dr_address'),
			'doctor_name' => $this->input->post('drname'),
			'working_time' => implode(',',$this->input->post('working_time')),
			'parent' => $this->input->post('occu_parent'),
			'remark' => $this->input->post('occu_remark'),
			'mpcb_registration_no'=> $this->input->post('mpcb_auth_no'),
			'mpcb_date' => $mpcb_date,
			'mpcb_valid_upto' => $mpcb_valid_upto,

			'bmw_category'=> $this->input->post('bmw_category'),
			'bmw_waste_qty'=> $this->input->post('bmw_waste_qty'),

			//Marathi add section
			'occu_name_marathi'=>$this->input->post('occu_name_marathi'),
			'occu_add1_marathi'=>$this->input->post('occu_add1_marathi'),
			'occu_add2_marathi'=>$this->input->post('occu_add2_marathi'),
			'occu_add3_marathi'=>$this->input->post('occu_add3_marathi'),
			'occu_add4_marathi'=>$this->input->post('occu_add4_marathi'),
			'occu_pin_marathi'=>$this->input->post('occu_pin_marathi'),
			'occu_area_marathi' => $this->input->post('occu_area_marathi'),
			//
		);
		$this->db->insert('bmwregistration', $data);
		$insert_id=$this->db->insert_id();
        /*
        $password = $this->generatepassword();
        $data_u = array(
            'password' => $password,
        );
        $this->db->where('occupier_id',$insert_id);
        $this->db->update('bmwregistration', $data_u);
		*/
		$grp_no = $this->get_group_number('Customers/Occupiers');
		$registration_amount = $this->get_registration_charges($this->input->post('occu_schema_id'),'reg_fees');
		$security_deposit_amount = $this->get_registration_charges($this->input->post('occu_schema_id'),'security_deposit');
		$tax_applicable = $this->get_registration_charges($this->input->post('occu_schema_id'),'tax_applicable');
	    	$services_tax=0.00;$serv_tax=0.00;$sgst_percentage=0;$cgst_percentage=0;
	    	if($tax_applicable=='Y')
		{
			$this->load->helper('tax');
			$tax=get_tax(3);
			if($tax)
		    {
				 foreach($tax as $r11)
				 {
				 	$services_tax=$r11->gst_percentage;
					$sgst_percentage=$r11->sgst_percentage;
					$cgst_percentage=$r11->cgst_percentage;
				 }
				 $serv_tax=($services_tax/100);
	        }
		}

		$data1 = array(
		'account_name' => $this->input->post('occu_name').' '.$this->input->post('cust_code'),
		'group_no' => $grp_no,
		'customer_id' => $insert_id,
		'opening_bal_type' => 'Dr',
		);
		$this->db->insert('general_ledger', $data1);
		$ledger_id=$this->db->insert_id();

		$data2 = array(
			'occupier_id' => $insert_id,
			'category_id' => $this->input->post('category_id'),
			'division_id' => $this->input->post('occu_division'),
			'billing_schema_id' => $this->input->post('occu_schema_id'),
			'created_date' => date('Y-m-d'),
		);
		$this->db->insert('occupier_div_cat_billing_details', $data2);

		if($beds_count>0)
		{
			$this->load->model('occupier/occupier_beds_model');
			$this->occupier_beds_model->add_record_data($insert_id, $this->input->post('beds'),$occu_regi_date);
		}

		if($registration_amount>0)
		{
			$this->load->helpers('menu');
			$company_code=get_company_code();

			$this->load->helpers('user');
			$fdate_finyr=get_fin_year_from_date();
			$todate_finyr=get_fin_year_to_date();

			$code_prifix=$company_code."/S/".date('y',strtotime($fdate_finyr))."-". date('y',strtotime($todate_finyr))."/"."REG/";
			$this->load->model('accounts/Debit_note');
			$num = ($this->Debit_note->get_account_code_count_in_invoice_master($code_prifix,'S',$fdate_finyr))+1;
			$digit=sprintf("%1$05d",$num);
			$InvoiceCode =$code_prifix.$digit;
			$sgst_amount=0;$cgst_amount=0;$st_value=0;$GrandTotal=$registration_amount;
			if ($registration_amount>0 && $services_tax>0)
			{
				$sgst_amount=$registration_amount*($sgst_percentage)/100;
			 	$cgst_amount=$registration_amount*($cgst_percentage)/100;
				$st_value=$sgst_amount+$cgst_amount;
    			$GrandTotal=round($registration_amount+$st_value);
			}
			$data = array(
				'InvoiceCode' => $InvoiceCode,
				'occupier_id' => $insert_id,
				'InvoiceDate' =>date('Y-m-d'),
				'FromDate' => $occu_regi_date,
				'ToDate' => date('Y-m-d',strtotime($this->input->post('reg_till_date'))),
				'SubTotal' =>$registration_amount ,
				'cgst_percentage'=>$cgst_percentage,
				'cgst_amount'=>$cgst_amount,
				'sgst_percentage'=>$sgst_percentage,
				'sgst_amount'=>$sgst_amount,
				'GrandTotal' =>$GrandTotal,
				'Status' =>'G',
				'invoice_type' =>'R',// regiration	invoice
				'created_by'=> $this->session->userdata('user_id'),
				'created_date'=>date('Y-m-d'),
	        );
			$this->db->insert('invoice_master', $data);
			$invoice_id=$this->db->insert_id();

			$this->load->model('accounts/Debit_note');
		    $registration_account_id = $this->Debit_note->get_account_id_using_name('Registration Charges');
			$occ_ledger_id = $this->Debit_note->get_customer_account_id_for_invoice($insert_id);
		 	//////////////  Registration Dr customer Cr Registration ledger//////////////////
		    // credit entry
		    $data = array(
				'voucher_code' =>$InvoiceCode,
		        'voucher_date' => date('Y-m-d'),
		        'voucher_type' => '',
		        'occupier_id' => $insert_id,
		        'account_id' => $registration_account_id,
		        'amount' => $registration_amount,
		       	'drcr_type' => 'cr',
				'narration' => 'Registartion Charges',
				'collected_by' => $this->session->userdata('user_id'),
				'trans_id' => $invoice_id,
			);
			$this->db->insert('voucher_transaction',$data);

				// debit entry
				$data = array(
					'voucher_code' =>$InvoiceCode,
			        'voucher_date' =>  date('Y-m-d'),
			        'voucher_type' => 'REG',  /// REG stands for registartion charegs generated
			        'occupier_id' => $insert_id,
			        'account_id' =>$occ_ledger_id,
			        'amount' => $registration_amount,
			        'drcr_type' => 'dr',
					'narration' => 'Registartion Charges',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $invoice_id,
				);
				$this->db->insert('voucher_transaction',$data);

				//////////////  CGST Dr customer Cr CGST ledger//////////////////
				$this->load->model('accounts/Debit_note');
		    	$CGST_account_id = $this->Debit_note->get_account_id_using_name('Sales CGST');
				// credit entry
			if($cgst_amount>0)
			{
			  $data = array(
					'voucher_code' =>$InvoiceCode,
			        'voucher_date' => date('Y-m-d'),
			        'voucher_type' => 'Sales GST',  /// GST stands for GST
			        'occupier_id' => $insert_id,
			        'account_id' => $CGST_account_id,
			        'amount' => $cgst_amount,
			       	'drcr_type' => 'cr',
					'narration' => 'Sales CGST',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $invoice_id,
				);
				$this->db->insert('voucher_transaction',$data);


				// debit entry
				$data = array(
					'voucher_code' =>$InvoiceCode,
			        'voucher_date' =>  date('Y-m-d'),
			        'voucher_type' => 'Sales GST',
			        'occupier_id' => $insert_id,
			        'account_id' =>$occ_ledger_id,
			        'amount' => $cgst_amount,
			        'drcr_type' => 'dr',
					'narration' => 'Sales CGST',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $invoice_id,
				);
				$this->db->insert('voucher_transaction',$data);
			}
			if($sgst_amount>0)
			{
				//////////////  SGST Dr customer Cr SGST ledger//////////////////
				$this->load->model('accounts/Debit_note');
		    	$SGST_account_id = $this->Debit_note->get_account_id_using_name('Sales SGST');
				// credit entry
			  $data = array(
					'voucher_code' =>$InvoiceCode,
			        'voucher_date' => date('Y-m-d'),
			        'voucher_type' => 'Sales GST',  /// GST stands for GST
			        'occupier_id' => $insert_id,
			        'account_id' => $SGST_account_id,
			        'amount' => $sgst_amount,
			       	'drcr_type' => 'cr',
					'narration' => 'Sales SGST',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $invoice_id,
				);
				$this->db->insert('voucher_transaction',$data);

				// debit entry
				$data = array(
					'voucher_code' =>$InvoiceCode,
			        'voucher_date' =>  date('Y-m-d'),
			        'voucher_type' => 'Sales GST',
			        'occupier_id' => $insert_id,
			        'account_id' =>$occ_ledger_id,
			        'amount' => $sgst_amount,
			        'drcr_type' => 'dr',
					'narration' => 'Sales SGST',
					'collected_by' => $this->session->userdata('user_id'),
					'trans_id' => $invoice_id,
				);
				$this->db->insert('voucher_transaction',$data);
			}
		}

       	if($insert_id!='')
       	{
			$uid = $this->session->userdata('user_id');
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($uid,1,$page_name[1],'bmwregistration','occupier_id',$insert_id);
		}
        return $insert_id;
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

	function get_group_number($group_name) {
		$query=$this->db->query("select group_no from account_group where group_name like '%$group_name%'");
		return $query->row('group_no');
	}

	function get_registration_charges($schema_id,$column_name)
	{
		$query=$this->db->query("select $column_name as amount from billing_schema_view where billing_schema_id= '$schema_id'");
		return $query->row('amount');
	}

	function check_no_of_beds()
	{
		$cat = $this->input->post('cat');

		$query= $this->db->query("select count(*) as cnt,min_beds,max_beds from category_data_entity where cat_id='$cat'");

		return $query->result();
	}

	function update_record_by_incharge_id($incharge_id,$id)
	{

		$data = array(

			'occu_incharge_id' => $incharge_id
			);
		$this->db->where('occupier_id',$id);
		$this->db->update('bmwregistration', $data);

	}

	function get_incharge_id($incharge_id)
	{
		$this->db->select('occu_incharge_id');
		$this->db->where("occupier_id",$incharge_id);
		$query = $this->db->get('bmwregistration');
		return $query->row();

	}

	function update_record_beds_count($id,$beds,$date)
	{

		$data = array(
			'beds_count' => $beds,
			'beds_updated_date' => $date
			);
		$this->db->where('occupier_id',$id);
		$this->db->update('bmwregistration', $data);

	}

	function update_record_by_id()
	{
		date_default_timezone_set('Asia/Kolkata');
		$id=$this->input->post('id');
		$today_date = date('Y-m-d');
		$time=strtotime($this->input->post('occu_regi_date'));
		$occu_regi_date = date('Y-m-d',$time);
		$time=strtotime($this->input->post('occu_acti_date'));
		$occu_acti_date = date('Y-m-d',$time);
        	$time=strtotime($this->input->post('reg_till_date'));
		$reg_till_date = date('Y-m-d',$time);
		$time=strtotime($this->input->post('occu_closure_date'));
		$occu_closure_date = date('Y-m-d',$time);
		$occu_inti_closure_date = date('Y-m-d',strtotime($this->input->post('occu_inti_closure_date')));
		$time=strtotime($this->input->post('occu_foundation_date'));
		$occu_foundation_date = date('Y-m-d',$time);
		$time=strtotime($this->input->post('date'));
		$occu_beds_change_date = date('Y-m-d',$time);
		$occu_regi_date = $occu_regi_date;
		$occu_registration= $occu_regi_date;
		$occu_acti_date = $occu_acti_date;
		$reg_till_date = $reg_till_date;

		$time=strtotime($this->input->post('mpcb_date'));
		$mpcb_date = date('Y-m-d',$time);
		$mpcb_date = $mpcb_date;

		$time=strtotime($this->input->post('mpcb_valid_upto'));
		$mpcb_valid_upto = date('Y-m-d',$time);
		$mpcb_valid_upto=$mpcb_valid_upto;

		$is_closed=$this->input->post('discontinue_type');
		if($is_closed==0)
		  $is_closed=0;
		else
			$is_closed=1;

		$occu_foundation_date = $occu_foundation_date;
        	$occu_category=$this->input->post('category_id');
		$occu_division=$this->input->post('occu_division');
		$occu_schema_id=$this->input->post('occu_schema_id');



		$image='';$extension='';
		if(!empty($_FILES['doc_img']['name']))
		{
		    	$allowedExts = array("jpg", "png","jpeg","pdf","doc");
				$temp = explode(".", $_FILES["doc_img"]["name"]);
				$file_tmp = $_FILES['doc_img']['tmp_name'];
				$extension = end($temp);
				if (($_FILES["doc_img"]["size"] < 5000000)	&& in_array($extension, $allowedExts)) {
					if ($_FILES["doc_img"]["error"] > 0) {
					    $this->session->set_flashdata('error', 'File not uploaded!!!');
				   	}
					else {
						$image_name = $_FILES['doc_img']['name'];
						//$image = file_get_contents($_FILES['doc_img']['tmp_name']);
						$timestamp1=time();
						move_uploaded_file($file_tmp,"/var/www/html/BMW/uploads/".$timestamp1."_".$file_name);
						$image="/uploads/".$timestamp1."_".$file_name;
					}
		  		}
				else {
					$this->session->set_flashdata('error', 'Invalid File type or Size!!!');
				}
	    }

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
			'occu_faxno' => $this->input->post('occu_faxno'),
			'occu_location_id' => $this->input->post('occu_location_id'),
			'old_cust_no' => $this->input->post('old_cust_no'),
			'occu_pin' => $this->input->post('occu_pin'),
			'occu_division' => $this->input->post('occu_division'),
			'occu_ward' => $this->input->post('occu_ward'),
			'occu_area' => $this->input->post('occu_area'),
			'occu_category' => $this->input->post('category_id'),
			'occu_schema_id' => $this->input->post('occu_schema_id'),
			'occu_typofest' => $this->input->post('occu_typofest'),
			'occu_route_id' => implode(',',$this->input->post('occu_route_id')),
			'occu_registration'=> $occu_regi_date,
		    	'doctor_address' => $this->input->post('dr_address'),
			'occu_acti_date' => $occu_acti_date,
			'occu_closure_date' => date('Y-m-d',strtotime($this->input->post('discontinue_date'))),
			'occu_inti_closure_date' => $occu_inti_closure_date,

			'discontinue_status' => $this->input->post('discontinue_type'), // 0=No, 1=refuse by doctor , 2=Temporary close
			'discontinue_date' => date('Y-m-d',strtotime($this->input->post('discontinue_date'))),

			'occu_ce_act_no' => $this->input->post('occu_ce_act_no'),
			'occu_builtarea' => $this->input->post('occu_builtarea'),
			'occu_foundation_date' => $occu_foundation_date,
			'remark' => $this->input->post('occu_remark'),
			'contact_person' => $this->input->post('contact_person'),
			'contact_ph_num' => $this->input->post('contact_ph_num'),
			'is_closed'=> $is_closed,
			'discontinue_status' => $this->input->post('discontinue_type'),
			'zone' => $zone = $this->input->post('zone_id'),
			'working_time' => implode(',',$this->input->post('working_time')),
			'reg_till_date'=> $reg_till_date,
			'charge_beds' => $this->input->post('charge_beds'),
			'degree_reg_no' => $this->input->post('dr_reg_no'),
			'doctor_name' => $this->input->post('fname'),
			'doctor_address' => $this->input->post('dr_address'),
			'mpcb_registration_no' => $this->input->post('mpcb_auth_no'),
			'mpcb_date'=> $mpcb_date,
			'mpcb_valid_upto'=> $mpcb_valid_upto,

			'bmw_category'=> $this->input->post('bmw_category'),
			'bmw_waste_qty'=> $this->input->post('bmw_waste_qty'),

		);
		$this->db->where('occupier_id',$id);
		$res=$this->db->update(' bmwregistration', $data);
        if($res)
        {
        	$occu_account_name=$this->input->post('occu_name').' '.$this->input->post('cust_code');
		$query=$this->db->query("update general_ledger set account_name='$occu_account_name' where customer_id=$id");

	        $old_division=$this->input->post('old_division');
		$old_category=$this->input->post('old_category');
		$old_billing_schema_id=$this->input->post('old_billing_schema_id');
		if($occu_category!=$old_category || $occu_division!=$old_division || $occu_schema_id!=$old_billing_schema_id)
		{
			$data2 = array(
			'occupier_id' => $id,
			'category_id' => $this->input->post('category_id'),
			'division_id' => $this->input->post('occu_division'),
			'billing_schema_id' => $this->input->post('occu_schema_id'),
			'created_date' => date('Y-m-d'),
			);
			$this->db->insert(' occupier_div_cat_billing_details', $data2);
		}
          	if($this->input->post('discontinue_type')!=0 )
		{
	            $data3 = array(
	                'occupier_id' => $id,
	                'discontinue_status' => $this->input->post('discontinue_type'), // 0=No, 1=refuse by doctor , 2=Temporary close
	                'discontinue_date' => date('Y-m-d',strtotime($this->input->post('discontinue_date'))),
	                'document_image'=> $image,
			'image_type'=> $extension,
	            );
	            $this->db->insert('discontinue_history', $data3);

				 $data4 = array(
                    'occupier_id' => $id,
                    'close_status' => $this->input->post('discontinue'), // 0= No , 1= Yes
                    'close_date' => date('Y-m-d',strtotime($this->input->post('occu_closure_date'))),
                    'document_image'=> $image
                );
                $this->db->insert('occupier_close_history', $data4);

				$this->load->model('accounts/Debit_note');
				$ledger_id = $this->Debit_note->get_customer_account_id($id);
			    $security_deposit_amount = $this->Debit_note->get_security_deposit_charges($ledger_id);
				if($security_deposit_amount>0)
				{
				    $security_account_id = $this->Debit_note->get_account_id_using_name('Security Deposit');
					 // credit entry
					  $data = array(
							'voucher_code' =>'',
					        'voucher_date' => date('Y-m-d'),
					        'voucher_type' => 'SDRG',  /// SDRG stands for Security deposite refund genereted
					        'occupier_id' => $id,
					        'account_id' => $ledger_id,
					        'amount' => $security_deposit_amount,
					       	'drcr_type' => 'cr',
							'narration' => 'Refund Security Deposit',
							'collected_by' => $this->session->userdata('user_id'),
						);
						$this->db->insert('voucher_transaction',$data);
						$insert_id = $this->db->insert_id();

						// debit entry
						$data = array(
							'voucher_code' =>'',
					        'voucher_date' =>  date('Y-m-d'),
					        'voucher_type' => 'SDRG',  /// R stands for Receipt
					        'occupier_id' => $id,
					        'account_id' =>$security_account_id,
					        'amount' => $security_deposit_amount,
					        'drcr_type' => 'dr',
							'narration' => 'Refund Security Deposit',
							'collected_by' => $this->session->userdata('user_id'),
						);
						$this->db->insert('voucher_transaction',$data);
						$insert_id = $this->db->insert_id();
				}
            }
			$uid = $this->session->userdata('user_id');
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($uid,2,$page_name[1],'bmwregistration','occupier_id',$id);
			//$this->load->model('occupier/occupier_beds_model');
			//$this->occupier_beds_model->add_record_data($id, $this->input->post('beds'),$occu_beds_change_date);
			return true;
      }
      else {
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
		$query=$this->db->query("select count(*) as cust_cnt from bmwregistration where cust_no='$cust_no';");
		return $query->result();
	}
	function get_certificate_code_count($code)
	{
		$query=$this->db->query("select count(*) as cust_cnt from certificatehistory where CertificateNo like '$code%';");
		return $query->row('cust_cnt');
	}
	function add_certificate_history($records)
    {
    	$occupier_id=$this->input->post('occupier_id');
		$certi_fdate =date('y-m-d', strtotime($this->input->post('from')));
		$certi_tdate =date('y-m-d', strtotime($this->input->post('to')));

		$query=$this->db->query("select occu_acti_date ,reg_till_date from bmwregistration where occupier_id='$occupier_id'");
		$occu_datails=$query->result();

		foreach($records as $row)
        {
            $beds_count=$row->beds_count;
        }


		$this->load->helpers('user');
		$from_date=get_fin_year_from_date();
		$to_date=get_fin_year_to_date();
		$this->load->helpers('menu');
		$company_code=get_company_code();
		$code_prifix=$company_code."/".date('y',strtotime($from_date))."-". date('y',strtotime($to_date))."/";
		$num = ($this->get_certificate_code_count($code_prifix))+1;
		$digit=sprintf("%1$06d",$num);
		$CertificateNo =$code_prifix.$digit;

        $data= array(
            'CustomerID' => $occupier_id,
            'CertificateFrom' =>$certi_fdate,
            'CertificateTo' => $certi_tdate,
            'CertificateDate' => date('Y-m-d'),
            'Beds'=>$beds_count,
            'CertificateNo' =>$CertificateNo
        );
        $this->db->insert('certificatehistory',$data);
        $insert_id=$this->db->insert_id();
        $uid = $this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,1,$page_name[1],'certificatehistory','CertificateID',$insert_id);

        return $insert_id;
    }
    function add_certificate_history_records($records)
    {
    	$occupier_id=$this->uri->segment('3');

		$query=$this->db->query("select occu_acti_date ,reg_till_date from bmwregistration where occupier_id='$occupier_id'");
		$occu_datails=$query->result();

		foreach($occu_datails as $row1)
        {
            $certi_fdate=$row1->occu_acti_date;
			$certi_tdate=$row1->reg_till_date;
        }

		foreach($records as $row)
        {
            $beds_count=$row->beds_count;
        }

        $data= array(
            'CustomerID' => $occupier_id,
            'CertificateFrom' =>$certi_fdate,
            'CertificateTo' => $certi_tdate,
            'CertificateDate' => date('Y-m-d'),
            'Beds'=>$beds_count
        );
        $this->db->insert('certificatehistory',$data);
        $insert_id=$this->db->insert_id();
        $uid = $this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,1,$page_name[1],'certificatehistory','CertificateID',$insert_id);
    }

    function check_for_certificate_alreay_issued()
    {
        $occupier_id=$this->input->post('occupier_id');
		$from_date=date('Y-m-d',strtotime($this->input->post('certi_fdate')));
		$to_date=date('Y-m-d',strtotime($this->input->post('certi_tdate')));
        //$query=$this->db->query("select count(*) as out_cnt from certificatehistory where CertificateTo between '$from_date' and '$to_date' and CustomerID='$occupier_id';");
		$query=$this->db->query("select count(*) as out_cnt from certificatehistory where ((CertificateFrom between '$from_date' and '$to_date') OR (CertificateTo between '$from_date' and '$to_date') OR (CertificateFrom<'$from_date' and CertificateTo>'$to_date')) and CustomerID='$occupier_id' and Iscancelled=0;");
        return $query->row('out_cnt');
    }

    function check_for_certificate_expiry_date()
    {
        $occupier_id=$this->input->post('occupier_id');
		$query=$this->db->query("select CertificateTo from certificatehistory where CustomerID='$occupier_id' and Iscancelled=0 order by CertificateID desc limit 1");
        return $query->row('CertificateTo');
    }

    function get_certificate_history_records($CertificateID)
    {
       $query=$this->db->query("select r.occupier_id, r.cust_code,r.occu_name ,r.occu_add1,r.occu_add2,r.occu_add3,r.occu_add4,r.occu_pin,r.occu_category,r.cust_no,r.doctor_name,r.bmw_category,r.bmw_waste_qty,
						       c.CertificateID, c.CertificateNo, c.CertificateFrom,c.CertificateTo,c.CertificateDate,c.beds,cd.category_name, d.name as divname, a.area_name from
						       bmwregistration r, certificatehistory c,category_data_entity cd, division_data_entity d, area_data_entity a where r.occu_area=a.area_id and r.occu_division=d.div_id and r.occupier_id=c.CustomerID and CertificateID='$CertificateID' and r.occu_category=cd.cat_id order by CertificateFrom desc limit 1");
        return $query->result();
    }

    function get_occupier_records()
    {
        $query=$this->db->query("select occupier_id,cust_code,occu_name from bmwregistration order by cust_code;");
        return $query->result();
    }

	function get_company_records()
    {
        $query=$this->db->query("select company_id,company_name,company_code, certificate_note,company_header,company_footer from company ;");
        return $query->result();
    }

    function add_notice_records()
    {
        $description=$this->input->post('description');
        $notice_date=$this->input->post('notice_date');
        $occupier=$this->input->post('occupier_id');
        $vals=explode("-",$occupier,2);
        $occupier_id=$vals[0];
        $code=$vals[1];

        $data = array(
            'type' =>'note',
            'user' =>$code,
            'subject'=>'',
            'note'=>$description,
            'send_date' => $notice_date,
            'occu_id' => $occupier_id

        );
        $this->db->insert('feedback', $data);

    }
    //add paymnet tracking records
    function add_payment_records()
    {
        $remark=$this->input->post('remark');
        $visit_date=$this->input->post('visit_date');
        $occupier=$this->input->post('occupier_id');
        $user_id=$this->input->post('user_id');
        $payment_status=$this->input->post('payment_status');


        $data = array(
            'visit_date' =>$visit_date,
            'closure_date' =>'',
            'remark'=>$remark,
            'status'=>$payment_status,
            'customer_id' => $occupier,
            'user_id' => $user_id

        );
        $this->db->insert('payment_tracking', $data);
        $id=$this->db->insert_id();

        if($id!='')
        {
        $payment_tracking_details="Customer ID :$occupier | Visit date:$visit_date | User Id :$user_id | Remarks :$remark";
        $user_se_id=$this->session->userdata('user_id');
        $session_id=$this->session->userdata('session_id');
        $ci = get_instance();
        $ci->load->helper('log');
        add_record($user_se_id,$session_id,'payment_tracking','Payment Tracking',$payment_tracking_details,'Record Added ','');
        }
        return $id;
    }

    function update_payment_records()
    {
        $id=$this->input->post('id');
        $remark=$this->input->post('remark');
        $visit_date=$this->input->post('visit_date');
        $occupier=$this->input->post('occupier_id');
        $user_id=$this->input->post('user_id');
        $payment_status=$this->input->post('payment_status');
        $closure_date=$this->input->post('closed_date');

        $data = array(
            'visit_date' =>$visit_date,
            'closure_date' =>$closure_date,
            'remark'=>$remark,
            'status'=>$payment_status,
            'customer_id' =>$occupier,
            'user_id' => $user_id

        );
        $this->db->where('pid',$id);
        $this->db->update('payment_tracking', $data);


        if($id!='')
        {
        $payment_tracking_details="Customer ID :$occupier | Visit date:$visit_date | User Id :$user_id | Remarks :$remark | Closure Date :$closure_date";
        $user_se_id=$this->session->userdata('user_id');
        $session_id=$this->session->userdata('session_id');
        $ci = get_instance();
        $ci->load->helper('log');
        add_record($user_se_id,$session_id,'payment_tracking','Payment Tracking',$payment_tracking_details,'Record Updated ','');
        }
        return $id;
    }

    function get_payment_tracking_records($id)
    {
        $query=$this->db->query("select  * from payment_tracking where customer_id='$id' order by visit_date desc limit 1;");
        return $query->result();
    }

    function get_field_user()
    {
        $query=$this->db->query("select  * from users u,groups g where u.group_id=g.group_id and group_name='Field' order by user_name;");
        return $query->result();
    }

	function get_last_payment_date()
	{
		$occupier_id = $this->input->post('data_id');

		$query=$this->db->query("select VoucherDate  from voucher_type_master_data_entity where VoucherType ='R' and VoucherCredit='$occupier_id' order by VoucherDate  desc limit 1;");
		return $query->row('VoucherDate');
	}

	function get_records_nursing_home_sort_by_order()
	{
        $query=$this->db->query("select r.cust_code, r.occu_name, r.occupier_id,r.beds_count as pbeds_cnt, c.is_beded from bmwregistration r, category_data_entity cd ,category_master c where r.occu_category = cd.cat_id and c.cat_id=cd.master_cat_id and c.is_beded = '-1' order by cust_code");
		return $query->result();
	}

	function get_all_occupier_list() // in use invoice
	{
		//$query=$this->db->query("select cust_code ,occu_name,occupier_id from bmwregistration  order by cust_code asc;");
		$query=$this->db->query("select cust_code ,occu_name,occupier_id from bmwregistration  order by occu_name asc;");
		return $query->result();
	}


    function update_vehicle_freq()
            {
                $occupier_id = $this->input->post('occupier_id');
                $vehicle_frequency = $this->input->post('vehicle_frequency');

                $data = array(

                    'occupier_id'=>$this->input->post('occupier_id'),
                    'vehicle_frequency'=>$this->input->post('vehicle_frequency'),
                );
                    $this->db->where('occupier_id',$occupier_id);
                    $res=$this->db->update('bmwregistration', $data);
                if($res)
                {

                $uid = $this->session->userdata('user_id');
                $page_name=explode('index.php/', $_SERVER['PHP_SELF']);
                $ci = get_instance();
                $ci->load->helper('log');
                $log_msg=add_log_entry($uid,2,$page_name[1],'bmwregistration','occupier_id',$occupier_id);
                return true;
                }
                else {
                return false;
                }
    }


   function get_occu_id_from_acc_ledger_id($acc_id)
	{

		$query=$this->db->query("select customer_id from general_ledger where account_id=$acc_id and group_no=8");
		return $query->row('customer_id');
	}

	function get_child_data($id)
	{
		$query=$this->db->query("select * from bmwregistration where parent = '$id'");
        return $query->result();
	}


	function get_registered_occupier_record($occu_id)
    {
       $query=$this->db->query("select r.*, a.area_name from bmwregistration r, area_data_entity a  where r.occu_area = a.area_id and occupier_id = '$occu_id' ");
        return $query->result();
    }

     function update_registered_occupier()
     {
        $id = $this->input->post('id');


        $data = array(

            'occu_name_marathi'=>$this->input->post('occu_name_marathi'),
            'occu_add1_marathi'=>$this->input->post('occu_add1_marathi'),
            'occu_add2_marathi'=>$this->input->post('occu_add2_marathi'),
            'occu_add3_marathi'=>$this->input->post('occu_add3_marathi'),
            'occu_add4_marathi'=>$this->input->post('occu_add4_marathi'),
            'occu_pin_marathi'=>$this->input->post('occu_pin_marathi'),
            'occu_area_marathi' => $this->input->post('occu_area_marathi'),
        );
            $this->db->where('occupier_id',$id);
            $res=$this->db->update('bmwregistration', $data);
            if($res)
            {
	            $uid = $this->session->userdata('user_id');
	            $page_name=explode('index.php/', $_SERVER['PHP_SELF']);
	            $ci = get_instance();
	            $ci->load->helper('log');
	            $log_msg=add_log_entry($uid,2,$page_name[1],'bmwregistration','occupier_id',$occupier_id);
	            return true;
            }
            else {
            	return false;
            }
	}

     function add_card_print_details($occu_details)
     {
            $uid = $this->session->userdata('user_id');
	   foreach($occu_details as $r)
	   {
		$occupier_id= $r->occupier_id;
		$div_id= $r->occu_division;


		   $data = array(
		   	 'occupier_id'=>$occupier_id,
		   	 'division_id'=>$div_id,
		   	 'print_date'=>date('Y-m-d'),
		   	 'user_id'=>$uid,
		   );
		   $res=$this->db->insert('card_print_report', $data);
          }

            $page_name=explode('index.php/', $_SERVER['PHP_SELF']);
            $ci = get_instance();
            $ci->load->helper('log');
            $log_msg=add_log_entry($uid,1,$page_name[1],'card_print_report','print_date',date('Y-m-d'));
            return true;

	}
    function get_collection_card_record() // for aurangabad
    {
	$selectedDate = '01-'.$this->input->post('month');
	$division_id = $this->input->post('division_id');

     	$currentMonth =date('m', strtotime($selectedDate));
     	$currentYear =date('Y', strtotime($selectedDate));

       $query=$this->db->query("select * from bmwregistration r, card_print_report a  where r.occupier_id = a.occupier_id and month(a.print_date) = '$currentMonth' and year(a.print_date)='$currentYear' and r.occu_division=$division_id and r.is_closed=0 ");
        return $query->result();
    }

	function get_occupier_working_time_records() {
		$closed = $this->input->post('closed');
		$category = $this->input->post('category_id');
		$catCondition=""; $closedCondition="";

		if($category!='') {
			$catCondition ="occu_category='$category'";
		}

		if($closed!='') {
			$closedCondition="and is_closed =$closed";
		}

		$query=$this->db->query("select * from bmwregistration where $catCondition $closedCondition");
		//$query=$this->db->query("select one.*, two.working_time from (select * from bmwregistration where $catCondition $closedCondition ) as one left join ( select * from working_time ) as two on (one.working_time=two.id);");
        return $query->result();

	}

	function delete_invoice_record($id)
{
		$query1=$this->db->query("delete from invoice_master where InvoiceCode ='$id'  ");
		$query=$this->db->query("delete from voucher_transaction where voucher_code ='$id' ");
		return true;
}

function cancel_invoice_record($id)
{
		$query=$this->db->query("update invoice_master SET IsCancelled =1 where InvoiceCode ='$id' ");
		$query=$this->db->query("update voucher_transaction SET cancel =1 where voucher_code ='$id' ");
		return true;
}



} ?>
