<?php

date_default_timezone_set('Asia/Kolkata');
class pespl_sec_deposit_model extends CI_Model {

	function get_max_voucherfinid($from_date,$to_date)
	{
		$query=$this->db->query("select coalesce(MAX(VoucherNo),0)+1 as max_id from  security_deposite_ledger_with_pespl where VoucherDate between '$from_date' and '$to_date'");
		return $query->row('max_id');
	}
	function get_records()
	{
		$query=$this->db->query("select * from security_deposite_ledger_with_pespl,bmwregistration where bmwregistration.occupier_id = security_deposite_ledger_with_pespl.VoucherCredit ");
		return $query->result();
	}
	function get_records_sort_by_order()
	{
		$query=$this->db->query("SELECT * FROM bmwregistration,division_data_entity ,security_deposite_ledger_with_pespl
		where bmwregistration.occu_division = division_data_entity.div_id and direct_billing= 'Y'
		and bmwregistration.ledger_id = security_deposite_ledger_with_pespl.VoucherCredit
		order by occu_name asc");
		return $query->result();
	}
	function get_records_sort_by_order_pmc()
	{
		$query=$this->db->query("SELECT * FROM bmwregistration,division_data_entity ,security_deposite_ledger_with_pespl
		where bmwregistration.occu_division = division_data_entity.div_id and direct_billing= 'N'
		and bmwregistration.ledger_id = security_deposite_ledger_with_pespl.VoucherCredit
		order by occu_name asc");
		return $query->result();
	}
	function get_records_by_id($occupier_id)
	{
		$id = $ledger_id;
		$this->db->join('bmwregistration','bmwregistration.ledger_id = security_deposite_ledger_with_pespl.VoucherCredit');
		$this->db->where('bmwregistration.ledger_id', $occupier_id);
		$query = $this->db->get('security_deposite_ledger_with_pespl');
		return $query->result();
	}
	function get_records_by_voucherid()
	{
		 $id=$voucher_id=$this->uri->segment('4');

		$this->db->join('bmwregistration','bmwregistration.ledger_id = security_deposite_ledger_with_pespl.VoucherCredit');
		$this->db->where('security_deposite_ledger_with_pespl.VoucherID', $id);
		$query = $this->db->get('security_deposite_ledger_with_pespl');
		return $query->result();
	}
	function delete_record($id)
	{
		$this->db->where('VoucherID', $id);
		$this->db->delete('refunddeposit');
	}
	function get_max_id($from_date,$to_date)
	{
		$query=$this->db->query("select VoucherID,VchFinID from(select max(VoucherID+1) as VoucherID from security_deposite_ledger_with_pespl) as one LEFT JOIN (select coalesce(max(VchFinId),0)+1 as VchFinID from security_deposite_ledger_with_pespl where VoucherDate between '$from_date' and '$to_date') as two on(1=1);");
		return $query->result();
	}
    function get_schema_charges($occupier_id)
    {
        $query=$this->db->query("select monthly_charges from billing_schema bs,bmwregistration r where r.occu_schema_id=bs.billing_schema_id and r.occupier_id='$occupier_id' group by occupier_id ");
        return $query->row('monthly_charges');
    }
	function update_record()
	{
		// VoucherCredit is 1 for cash and 7 for cheque
		// convert occupier id to ledger id
		$voucherid = $this->input->post('voucher_id');
        $payment_mode=$this->input->post('payment_mode');
        $occupier_id=$this->input->post('occupier_id');
        $page=$this->input->post('page_name');
		$today_date = date('Y-m-d');
		$data = array(

			'VoucherDebit' => $this->input->post('payment_mode'),
			'VoucherAmt' => $this->input->post('amount'),
			'VoucherNarration' => $this->input->post('remark'),
			'VoucherDate' => $this->input->post('receipt_date'),
			'DepPeriod' =>$this->input->post('DepPeriod'),
            'PeriodIn' =>$this->input->post('PeriodIn'),
            'cheque_no' =>$this->input->post('chqno'),
            'cheque_date' =>$this->input->post('chqdate'),
		);
		$this->db->where('VoucherID',$voucherid);
		$this->db->update('security_deposite_ledger_with_pespl', $data);

        if ($payment_mode == 1)
            $payment_type = 'Cash';
        if ($payment_mode == 7)
            $payment_type = 'Cheque';
		$receipt_details = " VoucherID:".$voucherid." | Payment mode:".$payment_type." | Amount:".$this->input->post('amount').
						   " | Remark:".$this->input->post('remark').
						   " | DepPeriod:".$this->input->post('DepPeriod')." | PeriodIn:".$this->input->post('PeriodIn').
                           " | Date:".$this->input->post('receipt_date');

		$user_se_id=$this->session->userdata('user_id');
		$session_id=$this->session->userdata('session_id');
		$ci = get_instance();
        $ci -> load -> helper('log_page');
        $page_name = get_page_name($page);
		$ci->load->helper('log');
	    add_record($user_se_id,$session_id,'security_deposite_ledger_with_pespl',$page_name,$receipt_details,'2',$occupier_id);

		return $voucherid;
	}

	function add_record_direct_occupier_deposit($icode,$voucherfinid,$voucherid)
	{
		// VoucherCredit is 1 for cash and 7 for cheque

		// convert occupier id to ledger id
		//$voucherid = $this->input->post('receipt_no');
		//$voucherfinid = $this->input->post('fin_id');
		//$icode = $this->input->post('code');
		//$voucherfinid = $this->pespl_sec_deposit_model->get_max_voucherfinid('$from_date','$to_date');
        $occupier_id=$this->input->post('occupier_id');
        $payment_mode=$this->input->post('payment_mode');

        $this->load->model('pmc/occupier/occupier_model');
        $ledger_id= $this->occupier_model->get_ledger_id_by_id_as_row($occupier_id);
        $monthly_charges='';
		$today_date = date('Y-m-d');
		$data = array(
		    'VoucherID'=>$voucherid,
		    'VchFinID'=>$voucherfinid,
		    'VoucherNo'=>$icode,
		    'VoucherDate'=>date('Y-m-d',strtotime($this->input->post('receipt_date'))),
			'VoucherType' => $this->input->post('payment_mode'),
			'VoucherCredit'=>$ledger_id,
			'VoucherAmt' => $this->input->post('amount'),
			'VoucherNarration' => $this->input->post('remark'),
			'Beds' =>$this->input->post('Beds'),
			'BedRate' =>$this->input->post('BedRateMonthCharge'),
			'MonthCharge' =>$monthly_charges,
			'DepPeriod' =>$this->input->post('DepPeriod'),
			'PeriodIn' =>$this->input->post('PeriodIn'),
			'cheque_no' =>$this->input->post('chqno'),
			'cheque_date' =>date('Y-m-d',strtotime($this->input->post('chqdate')))
		);
		$this->db->insert('security_deposite_ledger_with_pespl',$data);
        if ($payment_mode == 1)
            $payment_type = 'Cash';
        if ($payment_mode == 7)
            $payment_type = 'Cheque';
		$receipt_details = " VoucherID:".$voucherid."| VoucherNo:".$icode." | VoucherType:".$this->input->post('payment_mode')." | VoucherAmt:".$this->input->post('amount').
						   " | VoucherNarration:".$this->input->post('remark')." | Beds:".$this->input->post('Beds').
					       " | BedRate:".$this->input->post('BedRateMonthCharge').
                           " | DepPeriod:".$this->input->post('DepPeriod')." | PeriodIn:".$this->input->post('PeriodIn').
                           " | Date:".$this->input->post('receipt_date');

		$user_se_id=$this->session->userdata('user_id');
		$session_id=$this->session->userdata('session_id');
		$ci = get_instance();
		$ci->load->helper('log');
	    add_record($user_se_id,$session_id,'security_deposite_ledger_with_pespl','Direct Occupier Deposits',$receipt_details,'1',$occupier_id);
		return $voucherid;
		
	}
	function add_record_pmc_deposit($icode,$voucherfinid,$voucherid)
	{
		// VoucherCredit is 1 for cash and 7 for cheque

		// convert occupier id to ledger id
		//$voucherid = $this->input->post('receipt_no');
		//$voucherfinid = $this->pespl_sec_depositVoucherType_model->get_max_voucherfinid($from_date,$to_date);
        //$monthly_charges=$this->pespl_sec_deposit_model->get_schema_charges($this->input->post('occupier_id'));
        $occupier_id=$this->input->post('occupier_id');
		$this->load->model('pmc/occupier/occupier_model');
        $ledger_id= $this->occupier_model->get_ledger_id_by_id_as_row($occupier_id);
        $payment_mode=$this->input->post('payment_mode');
		$monthly_charges='';
		$today_date = date('Y-m-d');
		
		$data = array(
		    'VoucherID'=>$voucherid,
		    'VchFinID'=>$voucherfinid,
		    'VoucherNo'=>$icode,
		    'VoucherDate'=>date('Y-m-d', strtotime($this->input->post('receipt_date'))),
			'VoucherType' => $this->input->post('payment_mode'),
			'VoucherCredit'=>$ledger_id,			
			'VoucherAmt' => $this->input->post('amount'),
			'VoucherNarration' => $this->input->post('remark'),
			'Beds' =>$this->input->post('Beds'),
			'MonthCharge' =>$monthly_charges,
			'BedRate' =>$this->input->post('BedRateMonthCharge'),
			'DepPeriod' =>$this->input->post('DepPeriod'),
			'PeriodIn' =>$this->input->post('PeriodIn'),
			'cheque_no' =>$this->input->post('chqno'),
            'cheque_date' => date('Y-m-d', strtotime($this->input->post('chqdate'))),
		);
		$this->db->insert('security_deposite_ledger_with_pespl',$data);

        if ($payment_mode == 1)
            $payment_type = 'Cash';
        if ($payment_mode == 7)
            $payment_type = 'Cheque';
		$receipt_details = " VoucherID:".$voucherid."| VoucherNo:".$icode." | payment_mode:".$VoucherType." | Amount:".$this->input->post('amount').
						   " | Remark:".$this->input->post('remark')." | Beds:".$this->input->post('Beds').
					       " | BedRate:".$this->input->post('BedRateMonthCharge').
					       " | DepPeriod:".$this->input->post('DepPeriod')." | PeriodIn:".$this->input->post('PeriodIn').
                           " | Date:".$this->input->post('receipt_date');


		$user_se_id=$this->session->userdata('user_id');
		$session_id=$this->session->userdata('session_id');
		$ci = get_instance();
		$ci->load->helper('log');
	    add_record($user_se_id,$session_id,'security_deposite_ledger_with_pespl','Pmc Security Deposits',$receipt_details,'1',$occupier_id);
		return $voucherid;
	}

	function add_record()
	{
		// VoucherCredit is 1 for cash and 7 for cheque
		// convert occupier id to ledger id



		$voucherid = $this->input->post('VoucherID');
		$today_date = date('Y-m-d');
		$data = array(
            'VoucherDate' => $this->input->post('cash'),
			'VoucherDebit' => $this->input->post('cash'),
			'VoucherAmt' => $this->input->post('VoucherAmt'),
			'VoucherNarration' => $this->input->post('VoucherNarration'),
			'Beds' =>$this->input->post('Beds'),
			'BedRateMonthCharge' =>$this->input->post('BedRateMonthCharge'),
			'DepPeriod' =>$this->input->post('DepPeriod'),
			'PeriodIn' =>$this->input->post('PeriodIn')
		);
		$this->db->insert('refunddeposit', $data);

		$receipt_details = "VoucherNo:".$icode." | VoucherDebit:".$this->input->post('payment_mode')." | VoucherAmt:".$this->input->post('amount').
						   " | VoucherNarration:".$this->input->post('remark')." | Beds:".$this->input->post('Beds').
					       " | BedRateMonthCharge:".$this->input->post('BedRateMonthCharge')." | VoucherID:".$voucherid;

		$user_se_id=$this->session->userdata('user_id');
		$session_id=$this->session->userdata('session_id');
		$ci = get_instance();
		$ci->load->helper('log');
	    add_record($user_se_id,$session_id,'refunddeposit','PMC Security deposit',$receipt_details,'1','');
		return;
	}

    /* add cheque return entry of security deposit */
    function get_max_voucherid()
    {
        $query=$this->db->query("select max(voucherid)+1 as voucherid from security_deposite_ledger_with_pespl p ;");
        return $query->row('voucherid');
    }
    function get_voucher_no()
    {
    $this->load->helper('myinterest');
    $finyear=get_fincial_year();
    foreach($finyear as $row)
    {
        $from_date=$row->from_date;
        $to_date=$row->to_date;
    }
    // P cheque return
    $query=$this->db->query("select coalesce(max(VchFinID),0)+1 as vchfinid from security_deposite_ledger_with_pespl where VoucherDate between '$from_date' and '$to_date' and VoucherType='P';");
    return $query->row('vchfinid');
    }

    function add_secu_deposit_cheque_return()
    {
        $occupier_id=$this->input->post('occupier_id');
        $this->load->model('pmc/occupier/occupier_model');
        $ledger_id= $this->occupier_model->get_ledger_id_by_id_as_row($occupier_id);

        $voucherid=$this->pespl_sec_deposit_model->get_max_voucherid();
        $voucherfinid=$this->input->post('voucher_no');
        $today_date = date('Y-m-d');
        $data = array(
            'VoucherID'=>$voucherid,
            'VchFinID'=>$voucherfinid,
            'VoucherNo'=>$voucherfinid,
            'VoucherType'=>'P',
            'VoucherDate'=>$this->input->post('voucher_date'),
            'VoucherCredit'=>$ledger_id,
            'VoucherAmt' => $this->input->post('amount'),
            'VoucherNarration' => $this->input->post('remark'),

        );
        $this->db->insert('security_deposite_ledger_with_pespl',$data);

        $receipt_details = "VoucherID:".$voucherid." | VoucherNo:".$voucherfinid." | Amount:".$this->input->post('amount')." | Date:".$this->input->post('voucher_date').
                           " | VoucherNarration:".$this->input->post('remark');


        $user_se_id=$this->session->userdata('user_id');
        $session_id=$this->session->userdata('session_id');
        $ci = get_instance();
        $ci->load->helper('log');
        add_record($user_se_id,$session_id,'security_deposite_ledger_with_pespl','CHEQUE RETURN OF SECURITY DEPOSIT',$receipt_details,'1',$occupier_id);

        return $voucherid;


    }

    function search_cheque_return_secu_depo_byname($name)
    {
        $this->load->helper('myinterest');
        $finyear=get_fincial_year();
        foreach($finyear as $row)
        {
            $from_date=$row->from_date;
            $to_date=$row->to_date;
        }

        $user_se_id=$this->session->userdata('user_id');
        $this->load->helper('myaccess');
        $division=get_group_division($user_se_id);
        if($division!='')
        {
        $divcond="and d.direct_billing='$division'";
        }
        else {
            $divcond='';
        }

        if($name!='')
            $namecond="and r.occu_name like '$name%'";
        else
            $namecond="";


    // P cheque return
   $query=$this->db->query("select voucherNarration,  VoucherID,VchFinID,VoucherNo,cust_code,occu_name,occupier_id,IsCancel from security_deposite_ledger_with_pespl s, bmwregistration r , division_data_entity d where r.ledger_id=s.VoucherCredit and r.occu_division=d.div_id and VoucherDate order by voucherNarration");
        return $query->result();

    }

    function search_cheque_return_secu_depo_bycode($code)
    {
        $this->load->helper('myinterest');
        $finyear=get_fincial_year();
        foreach($finyear as $row)
        {
            $from_date=$row->from_date;
            $to_date=$row->to_date;
        }

        $user_se_id=$this->session->userdata('user_id');
        $this->load->helper('myaccess');
        $division=get_group_division($user_se_id);
        if($division!='')
        {
        $divcond="and d.direct_billing='$division'";
        }
        else {
            $divcond='';
        }

        if($code!='')
            $namecond="and r.cust_code like '$code%'";
        else
            $namecond="";


    // P cheque return
   $query=$this->db->query("select VoucherID,VchFinID,VoucherNo,cust_code,occu_name,occupier_id,IsCancel
                            from security_deposite_ledger_with_pespl s, bmwregistration r , division_data_entity d
                            where r.ledger_id=s.VoucherCredit and r.occu_division=d.div_id and VoucherDate between '$from_date' and '$to_date'
                            and VoucherType='P' $namecond $divcond;");
        return $query->result();

    }

    function get_cheque_return_secu_depo_records($voucherid)
    {

    $query=$this->db->query("select VoucherID,VoucherDate,VoucherAmt,VoucherNarration,VchFinID,VoucherNo,cust_code,occu_name,occupier_id,IsCancel
                            from security_deposite_ledger_with_pespl s, bmwregistration r
                            where r.ledger_id=s.VoucherCredit and s.VoucherId='$voucherid'");
        return $query->result();

    }

        function update_cheque_return()
        {
        $id=$this->input->post('voucher_id');
        $remark=$this->input->post('remark');
        $Vdate=$this->input->post('date');
        $amount=$this->input->post('amount');
        $occupier_id=$this->input->post('occupier_id');

        $data=array
        (
            'VoucherNarration'=>$remark,
            'VoucherDate'=>$Vdate,
            'VoucherAmt'=>$amount

        );
        $this->db->where('VoucherID',$id);
        $this->db->update('security_deposite_ledger_with_pespl', $data);

        $receipt_details = "VoucherID:".$id." | Date:".$Vdate." | Amount:".$amount." | Remark:".$remark;
        //$page = $this->input->post('page');
        $user_se_id=$this->session->userdata('user_id');
        $session_id=$this->session->userdata('session_id');
        //$this->load->helper('log_page');
        //$page_name=get_page_name($page);
        $ci = get_instance();
        $ci->load->helper('log');
        add_record($user_se_id,$session_id,'security_deposite_ledger_with_pespl','CHEQUE RETURN OF SECURITY DEPOSIT',$receipt_details,'2 ',$occupier_id);

        return $id;
    }

    function cancel_cheque_return_sec_depo($receipt_id)
    {
        $cancel_reason = $this->input->post('remark');
        $amount = $this->input->post('amount');
        $voucher_date= $this->input->post('receipt_date');
        $page= $this->input->post('page');
        $occupier_id= $this->input->post('occupier_id');
        $data = array(
                'IsCancel' => "1",
                'VoucherDate'=>$voucher_date,
                'VoucherNarration' =>$cancel_reason
            );

        $this->db->where('VoucherID', $receipt_id);
        $query= $this->db->update('security_deposite_ledger_with_pespl', $data);

        $receipt_details = "VoucherID:$receipt_id | Date:$voucher_date | Amount:$amount | Remark: | $cancel_reason";

        $user_se_id=$this->session->userdata('user_id');
        $session_id=$this->session->userdata('session_id');
        $ci = get_instance();
        $ci->load->helper('log');
        add_record($user_se_id,$session_id,'security_deposite_ledger_with_pespl','CHEQUE RETURN OF SECURITY DEPOSIT',$receipt_details,'4',$occupier_id);

        if($query)
            return true;
        else
            return FALSE;
    }

    function get_cheque_return_of_security_deposit($occupier_id)
    {
        if($occupier_id!='')
                $cond="and r.occupier_id='$occupier_id'";
            else
                $cond='';

        $query=$this->db->query("select VoucherDate,VoucherAmt,VoucherID,VoucherNarration from security_deposite_ledger_with_pespl s,bmwregistration r where r.ledger_id=s.VoucherCredit and VoucherDebit=7 $cond order by VoucherDate desc limit 10");
        return $query->result();
    }

    function get_cheque_return_of_security_deposit_amt($id)
        {
            $query=$this->db->query("select VoucherAmt from security_deposite_ledger_with_pespl where VoucherID='$id'");
            return $query->row('VoucherAmt');
        }
}
?>