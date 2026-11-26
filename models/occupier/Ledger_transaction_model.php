<?php

date_default_timezone_set('Asia/Kolkata');

class Ledger_transaction_model extends CI_Model {


function calculate_interest($from_date,$occupier_id)
{

	$query=$this->db->query("select one.cust_code, (one.opening_sum+one.opening-two.paid_amt) as taxable_value,
	 (one.opening_sum+one.opening-two.paid_amt)*0.1 as interest from
	 (select cust_code,SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS opening_sum ,
	  Case when  opening_balance_type ='DR'
	  THEN opening_balance ELSE -opening_balance END as opening
	  from bmwregistration r, ledger_transactions l
	  where r.ledger_id = l.OccupierID
	  and   r.is_closed = 'NO'
	  and VoucherDate <= LAST_DAY(DATE_SUB('$from_date', INTERVAL 2 MONTH))
	  and r.occupier_id='$occupier_id') as one LEFT JOIN
	  (select cust_code,sum(Amount) as paid_amt
	  from  bmwregistration r, ledger_transactions l
	  where r.ledger_id = l.OccupierID and
	  r.is_closed = 'NO'
	  and VoucherDate between DATE_ADD(LAST_DAY(DATE_SUB('$from_date', INTERVAL 2 MONTH)), INTERVAL 1 DAY)
	  and LAST_DAY(DATE_SUB('$from_date', INTERVAL 1 MONTH))
	  and r.occupier_id='$occupier_id'
	  and DrCrType='CR' group by cust_code) as two on
	  (one.cust_code = two.cust_code);");
	  return $query->result();
}

	function get_records($occupier_id)
	{

// voucherType != 'I' and

		$query = $this->db->query("select VoucherType,VoucherDate,OccupierID,Amount,DrCrType,opening_balance,opening_balance_type

from ledger_transactions,bmwregistration
where OccupierID = '$occupier_id' and
bmwregistration.ledger_id =	ledger_transactions.OccupierID and
voucherDate <= '2013-2-20'
order by  VoucherDate asc");
		return $query->result();
	}

	/************************For Interest Debit entries ********************/

	function get_cheque_return_records()
	{
		$from = $this->input->post('from');
		$to = $this->input->post('to');

		$time = strtotime( $this->input->post('to'));
		$myDate = date( 'y-m-d', $time );

		$time = strtotime($this->input->post('from'));
		$fromDate = date( 'y-m-d', $time );

		$query = $this->db->query("select ledger_transactions.VoucherDate,Amount,cust_code,occu_name,VoucherNarration
		from ledger_transactions,bmwregistration,voucher_type_master_data_entity
		where
		bmwregistration.ledger_id =	ledger_transactions.OccupierID and
		voucher_type_master_data_entity.VoucherID = ledger_transactions.trans_id and
		ledger_transactions.VoucherDate >= '$fromDate' and
		ledger_transactions.VoucherDate <= '$myDate' and
		ledger_transactions.DrCrType like '%DR%' and
		ledger_transactions.VoucherType like '%P%'
		order by ledger_transactions.VoucherDate asc");
		return $query->result();
	}


	function get_records_with_dates_with_interest_debit_credit_with_dates($occupier_id,$from)
	{
		date_default_timezone_set('Asia/Kolkata');
		$to = date('Y-m-d');

		$time = strtotime( $to);
		$myDate = date( 'y-m-d', $time );

		$time = strtotime($from);
		$fromDate = date( 'y-m-d', $time );

		$query = $this->db->query("select cust_code,ledger_transactions.VoucherType,ledger_transactions.VoucherDate,SupBillNo,OccupierID,Amount,DrCrType,opening_balance,opening_balance_type,VoucherNarration
		from ledger_transactions,bmwregistration,voucher_type_master_data_entity
		where  OccupierID = '$occupier_id' and
		bmwregistration.ledger_id =	ledger_transactions.OccupierID and
		voucher_type_master_data_entity.VoucherID = ledger_transactions.trans_id and
		ledger_transactions.VoucherDate >= '$fromDate' and
		ledger_transactions.VoucherDate <= '$myDate'
		order by ledger_transactions.VoucherDate asc ");

		return $query->result();
	}

	function get_records_with_dates_with_interest_debit_credit($occupier_id)
	{
		$from = $this->input->post('from');
		$to = $this->input->post('to');

		$time = strtotime( $this->input->post('to'));
		$myDate = date( 'y-m-d', $time );

		$time = strtotime($this->input->post('from'));
		$fromDate = date( 'y-m-d', $time );

		if($this->input->post('to') == '')
		{
			return;
		}

		$query = $this->db->query("select ledger_transactions.VoucherType,ledger_transactions.VoucherDate,SupBillNo,OccupierID,Amount,DrCrType,opening_balance,opening_balance_type,VoucherNarration
		from ledger_transactions,bmwregistration,voucher_type_master_data_entity
		where  OccupierID = '$occupier_id' and
		bmwregistration.ledger_id =	ledger_transactions.OccupierID and
		voucher_type_master_data_entity.VoucherID = ledger_transactions.trans_id and
		ledger_transactions.VoucherDate >= '$fromDate' and
		ledger_transactions.VoucherDate <= '$myDate'
		order by ledger_transactions.VoucherDate asc ");

		return $query->result();
	}

	function get_records_with_dates_with_interest_debit($occupier_id,$from_date,$to_date,$ledger_type,$account_type)
	{
		if($from_date == '')
		{
			return;
		}

		$from_date=date('Y-m-d',strtotime($from_date));
		$to_date=date('Y-m-d',strtotime($to_date));
		//$occupier_id=$this->input->post('occupier_id');
		//$ledger_type=$this->input->post('ledger_type');
		$condition="";$con="";

		if($ledger_type== "3") //both
			$condition=" ";
		elseif($ledger_type== "2") //bag & sticker
			$condition="and v.trans_type in('Sticker Sale','Bag sale')";
		elseif($ledger_type== "1") //service
			$condition="and v.trans_type not in('Sticker Sale','Bag sale')";
		elseif($ledger_type== "4") //clubled service
			$condition="and v.trans_type not in('Sticker Sale','Bag sale')";
        	$close='No';


			if($ledger_type== "3") //both
			$con=" ";
		elseif($ledger_type== "2") //bag & sticker
			$con="and trans_type in('Sticker Sale','Bag sale')";
		elseif($ledger_type== "1") //service
			$con="and trans_type not in('Sticker Sale','Bag sale')";
		elseif($ledger_type== "4") //clubled service
			$con="and trans_type not in('Sticker Sale','Bag sale')";


		if($account_type==8) //customer/occupier (this is for gst included in sales amount)13-10-2022
		{
			if($ledger_type== "3")
			{
				$query= $this->db->query("select one.*, if(two.InvoiceNo,two.InvoiceNo,three.InvoiceCode) as InvoiceNo from(select v.*,g. account_name,g.customer_id,g.opening_balance from general_ledger g,voucher_transaction v where g.account_id=$occupier_id and v.account_id=g.account_id and date(v.voucher_date) between '$from_date' and '$to_date' and v.cancel=0  and v.amount>0 $condition order by v.voucher_date, voucher_id)as one left join(select InvoiceNo,invoice_id from bag_sale_header where sale_date between '$from_date' and '$to_date')as two on(one.trans_id=two.invoice_id) left join(select  InvoiceID, InvoiceCode from barcodeinvmaster where InvoiceDate between '$from_date' and '$to_date')as three on(one.trans_id=three.InvoiceID) order by voucher_date" );
			}
			elseif($ledger_type== "4")
			{
				//  $query= $this->db->query("select one.*, if(two.InvoiceNo,two.InvoiceNo,three.InvoiceCode) as InvoiceNo from(select v.voucher_code,voucher_date,voucher_type, sum(v.amount)as amount,v.drcr_type, v.narration,v.account_id,v.timestamp, v.trans_id,g. account_name,g.customer_id,g.opening_balance from general_ledger g,voucher_transaction v where g.account_id=$occupier_id and v.account_id=g.account_id and date(v.voucher_date) between '$from_date' and '$to_date' and v.cancel=0  and v.amount>0 $condition group by voucher_code order by v.voucher_date, voucher_id)as one left join(select InvoiceNo,invoice_id from bag_sale_header where sale_date between '$from_date' and '$to_date')as two on(one.trans_id=two.invoice_id) left join(select  InvoiceID, InvoiceCode from barcodeinvmaster where InvoiceDate between '$from_date' and '$to_date')as three on(one.trans_id=three.InvoiceID) order by voucher_date" );
				$query= $this->db->query("select one.*, if(two.InvoiceNo,two.InvoiceNo,three.InvoiceCode) as InvoiceNo from(select v.voucher_code,voucher_date,voucher_type, round(sum(v.amount))as amount, round(sum(v.amount))as clubedTotal,v.drcr_type, v.narration,v.account_id,v.timestamp, v.trans_id,g. account_name,g.customer_id,g.opening_balance from general_ledger g,voucher_transaction v where g.account_id=$occupier_id and v.account_id=g.account_id and date(v.voucher_date) between '$from_date' and '$to_date' and v.cancel=0  and v.amount>0 $condition group by voucher_code order by v.voucher_date, voucher_id)as one left join(select InvoiceNo,invoice_id from bag_sale_header where sale_date between '$from_date' and '$to_date')as two on(one.trans_id=two.invoice_id) left join(select  InvoiceID, InvoiceCode from barcodeinvmaster where InvoiceDate between '$from_date' and '$to_date')as three on(one.trans_id=three.InvoiceID) order by voucher_date" );

			} 
			else
			{
				$query= $this->db->query("select one.*, if(two.InvoiceNo,two.InvoiceNo,three.InvoiceCode) as InvoiceNo from(select v.voucher_code,voucher_date,voucher_type, (v.amount) AS amount,v.drcr_type, v.narration,v.account_id,v.timestamp, v.trans_id, g. account_name,g.customer_id,g.opening_balance from general_ledger g,voucher_transaction v where g.account_id=$occupier_id and v.account_id=g.account_id and date(v.voucher_date) between '$from_date' and '$to_date' and v.cancel=0 $condition  order by v.voucher_date, voucher_id)as one left join(select InvoiceNo,invoice_id from bag_sale_header where sale_date between '$from_date' and '$to_date')as two on(one.trans_id=two.invoice_id) left join(select  InvoiceID, InvoiceCode from barcodeinvmaster where InvoiceDate between '$from_date' and '$to_date')as three on(one.trans_id=three.InvoiceID) order by voucher_date, voucher_code" );

				//  $query= $this->db->query("select (CASE WHEN voucher_type in( 'S','REG','SDG','J') THEN four.clubedTotal ELSE (0) end)as clubedTotal, one.*, if(two.InvoiceNo,two.InvoiceNo,three.InvoiceCode) as InvoiceNo from(select v.voucher_code,voucher_date,voucher_type, (v.amount) AS amount,v.drcr_type, v.narration,v.account_id,v.timestamp, v.trans_id, g. account_name,g.customer_id,g.opening_balance from general_ledger g,voucher_transaction v where g.account_id=$occupier_id and v.account_id=g.account_id and date(v.voucher_date) between '$from_date' and '$to_date' and v.cancel=0 $condition  order by v.voucher_date, voucher_id)as one left join(select InvoiceNo,invoice_id from bag_sale_header where sale_date between '$from_date' and '$to_date')as two on(one.trans_id=two.invoice_id) left join(select  InvoiceID, InvoiceCode from barcodeinvmaster where InvoiceDate between '$from_date' and '$to_date')as three on(one.trans_id=three.InvoiceID) left join(select round(sum(amount))as clubedTotal, voucher_code,trans_type from voucher_transaction where account_id=$occupier_id and cancel=0 $con group by voucher_code)as four on(one.voucher_code=four.voucher_code) order by voucher_date, voucher_code" );
			}

		}
		else {
			$query= $this->db->query("select one.*, if(two.InvoiceNo,two.InvoiceNo,three.InvoiceCode) as InvoiceNo from(select v.*,g. account_name,g.customer_id,g.opening_balance from general_ledger g,voucher_transaction v where g.account_id=$occupier_id and v.account_id=g.account_id and date(v.voucher_date) between '$from_date' and '$to_date' and v.cancel=0 $condition order by v.voucher_date, voucher_id)as one left join(select InvoiceNo,invoice_id from bag_sale_header where sale_date between '$from_date' and '$to_date')as two on(one.trans_id=two.invoice_id) left join(select  InvoiceID, InvoiceCode from barcodeinvmaster where InvoiceDate between '$from_date' and '$to_date')as three on(one.trans_id=three.InvoiceID) order by voucher_date" );
		}
		return $query->result();

	}

	function get_records_with_dates_debit_with_interest_debit($occupier_id)
	{
		$from = $this->input->post('from');
		$to = $this->input->post('to');

		$time = strtotime( $this->input->post('to'));
		$myDate = date( 'y-m-d', $time );

		$time = strtotime($this->input->post('from'));
		$fromDate = date( 'y-m-d', $time );

		$query = $this->db->query("select VoucherType,VoucherDate,OccupierID,Amount,DrCrType,DATE(VoucherDate+21) as 'from_date'
from ledger_transactions
where OccupierID = '$occupier_id' and

voucherDate >= '$fromDate' and
voucherDate <= '$myDate' and
DrCrType like '%DR%'
order by VoucherDate asc");
		return $query->result();
	}

	function get_records_with_dates_sum_debit($occupier_id)
	{
		$from = $this->input->post('from');
		$to = $this->input->post('to');

		if($this->input->post('to') == '')
		{
			return;
		}

		$time = strtotime( $this->input->post('to'));
		$myDate = date( 'y-m-d', $time );

		$time = strtotime($this->input->post('from'));
		$fromDate = date( 'y-m-d', $time );

		$query = $this->db->query("select sum(Amount) as amount
		from ledger_transactions
		where OccupierID = '$occupier_id' and
		voucherDate < '$fromDate' and
		DrCrType like '%DR%';
");
		return $query->row('amount');
	}

/*(
	VoucherDate >= '2012-04-01' and
	VoucherDate <= '2013-03-31' and
	VoucherType != 'I'
)*/
	function get_records_with_dates_sum_credit($occupier_id)
	{
		$from = $this->input->post('from');
		$to = $this->input->post('to');

		$time = strtotime( $this->input->post('to'));
		$myDate = date( 'y-m-d', $time );

		$time = strtotime($this->input->post('from'));
		$fromDate = date( 'y-m-d', $time );

		if($this->input->post('to') == '')
		{
			return;
		}

		$query = $this->db->query("select sum(Amount) as amount
	from ledger_transactions
	where OccupierID = '$occupier_id' and
	voucherDate < '$fromDate' and
	DrCrType like '%CR%';");
		return $query->row('amount');
	}

	function get_records_with_dates_credit_with_interest_debit($occupier_id)
	{
		$from = $this->input->post('from');
		$to = $this->input->post('to');

		$time = strtotime( $this->input->post('to'));
		$myDate = date( 'y-m-d', $time );

		$time = strtotime($this->input->post('from'));
		$fromDate = date( 'y-m-d', $time );

		if($this->input->post('to') == '')
		{
			return;
		}

		$query = $this->db->query("select VoucherType,VoucherDate,OccupierID,Amount,DrCrType
	from ledger_transactions
	where OccupierID = '$occupier_id' and
	voucherDate >= '$fromDate' and
	voucherDate <= '$myDate'  and
	DrCrType like '%CR%'
	order by VoucherDate asc");
		return $query->result();
	}

	/***********************************************************************/

	function get_records_with_dates($occupier_id, $month)
	{
		$from = $this->input->post('from');
		$to = $this->input->post('to');

		$time = strtotime( $this->input->post('to'));
		$myDate = date( 'y-m-d', $time );

		$query = $this->db->query("select SupBillNo,VoucherNarration,l.VoucherType,l.VoucherDate,OccupierID,Amount,DrCrType,opening_balance,opening_balance_type
from ledger_transactions l,bmwregistration r,voucher_type_master_data_entity v
where OccupierID = '$occupier_id' and
r.ledger_id =	l.OccupierID and
v.voucherid=l.trans_id and
l.voucherDate <= '$myDate'
order by VoucherDate asc ");
		return $query->result();
	}

	function get_records_with_dates_debit($occupier_id)
	{
		$from = $this->input->post('from');
		$to = $this->input->post('to');

		$time = strtotime( $this->input->post('to'));
		$myDate = date( 'y-m-d', $time );

		$time = strtotime($this->input->post('from'));
		$fromDate = date( 'y-m-d', $time );

		$query = $this->db->query("select VoucherType,VoucherDate,OccupierID,Amount,DrCrType,DATE(VoucherDate+21) as 'from_date'
from ledger_transactions
where OccupierID = '$occupier_id' and

voucherDate >= '$fromDate' and
voucherDate <= '$myDate' and
DrCrType like '%DR%'
order by VoucherDate asc");
		return $query->result();
	}

	function get_records_with_dates_credit($occupier_id)
	{
		$from = $this->input->post('from');
		$to = $this->input->post('to');

		$time = strtotime( $this->input->post('to'));
		$myDate = date( 'y-m-d', $time );

		$time = strtotime($this->input->post('from'));
		$fromDate = date( 'y-m-d', $time );

		$query = $this->db->query("select VoucherType,VoucherDate,OccupierID,Amount,DrCrType
from ledger_transactions
where OccupierID = '$occupier_id' and
voucherDate >= '$fromDate' and
voucherDate <= '$myDate' and
DrCrType like '%CR%'
order by VoucherDate asc");
		return $query->result();
	}

	function get_records_by_id($id)
	{

		$this->db->where('supp_id', $id);
		$query = $this->db->get('supplier_data_entity');

		return $query->result();
	}

	function add_record()
	{
		$today_date = date('Y-m-d');
		$data = array(

			'supp_name' => $this->input->post('supp_name'),
			'supp_lastname' => $this->input->post('supp_lastname'),
			'supp_firstname' => $this->input->post('supp_firstname'),
			'supp_email' => $this->input->post('supp_email'),
			'supp_telephone' => $this->input->post('supp_telephone'),
			'supp_mobile' => $this->input->post('supp_mobile'),
			'supp_faxno' => $this->input->post('supp_faxno'),
			'supp_add1' => $this->input->post('supp_add1'),
			'supp_add2' => $this->input->post('supp_add2'),
			'supp_city' => $this->input->post('supp_city'),
			'supp_state' => $this->input->post('supp_state'),
			'supp_website' => $this->input->post('supp_website'),
			'supp_date' => $today_date,
			'supp_createdBy' => $this->session->userdata('user_id')

		);
		$this->db->insert('supplier_data_entity', $data);
		return;
	}

	function update_record_by_id()
	{
		$id=$this->input->post('id');

		$data = array(

			'supp_name' => $this->input->post('supp_name'),
			'supp_lastname' => $this->input->post('supp_lastname'),
			'supp_firstname' => $this->input->post('supp_firstname'),
			'supp_email' => $this->input->post('supp_email'),
			'supp_telephone' => $this->input->post('supp_telephone'),
			'supp_mobile' => $this->input->post('supp_mobile'),
			'supp_faxno' => $this->input->post('supp_faxno'),
			'supp_add1' => $this->input->post('supp_add1'),
			'supp_add2' => $this->input->post('supp_add2'),
			'supp_city' => $this->input->post('supp_city'),
			'supp_state' => $this->input->post('supp_state'),
			'supp_website' => $this->input->post('supp_website'),
		);
		$this->db->where('supp_id',$id);
		$this->db->update('supplier_data_entity', $data);


	}
	function get_bagsale_ledger_record($occu_ledger_id,$from,$to)
	{
		$query = $this->db->query("select * from bag_sale_ledger_transaction l,bag_sale_header b where b.occupier_id=l.occu_ledger_id and occu_ledger_id=$occu_ledger_id and date(voucher_date) between '$from' and '$to' ");
		return $query->result();
	}

	function get_first_sale_date($occupier_id)
	{
		$query=$this->db->query("select sale_date from bag_sale_header where occupier_id='$occupier_id' limit 1");
		return $query->row('sale_date');

	}

	function get_account_statement($occu_id,$from,$to)
        {
		if($this->input->post('from') == '')
		{
			return;
		}

		$from_date=date('Y-m-d',strtotime($from));
		$to_date=date('Y-m-d',strtotime($to));
		$occupier_id=$this->input->post('occupier_id');
		$ledger_type=$this->input->post('ledger_type');
		$condition="";

		$this->load->helper('myopeningbalance.php');
		$acc_id=get_accountid_by_occupierid($occupier_id);
		if($ledger_type== "4") //covid
			$condition="and v.trans_type='S' and narration='Covid weight invoice generated' ";
		elseif($ledger_type== "2") //bag & sticker
			$condition="and v.trans_type in('Sticker Sale','Bag sale')";
		elseif($ledger_type== "1") //service
			$condition="and v.trans_type not in('Sticker Sale','Bag sale') and narration!='Covid weight invoice generated'";
        	$close='No';
		$query=$this->db->query("select one.*, if(two.InvoiceNo,two.InvoiceNo,three.InvoiceCode) as InvoiceNo, four.FromDate,four.ToDate from(select v.*,g. account_name,g.customer_id,g.opening_balance from general_ledger g,voucher_transaction v where g.account_id=$acc_id and v.account_id=g.account_id and date(v.voucher_date) between '$from_date' and '$to_date' and v.cancel=0 and voucher_type in('S') $condition order by v.voucher_date, voucher_id)as one left join(select InvoiceNo,invoice_id from bag_sale_header where sale_date between '$from_date' and '$to_date')as two on(one.trans_id=two.invoice_id) left join(select  InvoiceID, InvoiceCode from barcodeinvmaster where InvoiceDate between '$from_date' and '$to_date')as three on(one.trans_id=three.InvoiceID) left join(select * from invoice_master)as four on(one.voucher_code=four.InvoiceCode)");
		return $query->result();
	}

	function get_records_for_user_with_interest_debit($from_date,$to_date,$account_id)
	{
		$from_date=date('Y-m-d',strtotime($from_date));
		$to_date=date('Y-m-d',strtotime($to_date));

		$query= $this->db->query(" select * from voucher_transaction where date(voucher_date) between '$from_date' and '$to_date' and cancel=0 and account_id=$account_id order by voucher_date");
		return $query->result();
	}

	function get_userNaccountId()
	{
		$query = $this->db->query("select concat(FirstName,' ',LastName) as user_name,g.account_id  from users u, general_ledger g  where u.user_id = g.employee_id and u.status=0 order by u.user_name;");
		return $query->result();
	}

	function get_user_data()
	{
		$query = $this->db->query("select concat(FirstName,' ',LastName) as user_name,g.account_id  from users u, general_ledger g  where u.user_id = g.employee_id order by u.user_name;");
		return $query->result();
	}



	function get_proforma_invoice_details($from_date,$to_date,$occupier_id)
	{
		if($from_date == '')
		{
			return;
		}

		$from_date=date('Y-m-d',strtotime($from_date));
		$to_date=date('Y-m-d',strtotime($to_date));

		$occuCondition='';
		
		// $query = $this->db->query("select p.*,g.account_id,g.account_name,g.customer_id from proforma_invoice_master p, general_ledger g where p.occupier_id = g.customer_id and g.account_id='$occupier_id' and date(p.InvoiceDate) between '$from_date' and '$to_date' and p.IsCancelled=0 and p.status='G' order by InvoiceDate ");
		$query = $this->db->query("select tmp.*,if(vdate is null, 0, 1) as accepted  from (select one.*,two.vdate from (select p.*,g.account_id,g.account_name,g.customer_id from proforma_invoice_master p,  general_ledger g where p.occupier_id = g.customer_id and g.account_id='$occupier_id' and date(p.InvoiceDate) between '$from_date' and '$to_date' and p.IsCancelled=0 and p.status='G' order by InvoiceDate )as one  left join (select voucher_id,date(voucher_date)as vdate from voucher_transaction where date(voucher_date) <= '$to_date'  )as two on one.receipt_id=two.voucher_id)as tmp ");
		return $query->result();
	}
/******************************** End CI Model   ***********************************************/
}
