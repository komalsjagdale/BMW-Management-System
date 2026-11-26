<?php

class refund_deposit_model extends CI_Model {

///////////////////////////////////////////Refund deposit Start//////////////////////////////////////

function get_supplier_account_id($supp_id) { // from voucher transaction
		$query=$this->db->query("select account_id from general_ledger where supplier_id = '$supp_id'");
        return $query->result();
	}
	
	function get_customer_id_using_accountid($account_id)
	{
		$query=$this->db->query("select customer_id from general_ledger where account_id = '$account_id'");
        return $query->row('customer_id');
	}
	
	function get_account_id_using_name($name) { // from general ledger
		$query=$this->db->query("select account_id from general_ledger where account_name like '%$name%' ");
        return $query->row('account_id');
	}
	
	function get_gen_ledger_records() { // General ledger Accounts Name
		$query=$this->db->query("select gl.*, ag.group_name from general_ledger gl, account_group ag  where gl.group_no=ag.group_no and group_name='Sundray debitors'; ");
         return $query->result();
	}

	function get_bank_records(){ // in use
		$query = $this->db->query("select account_id,account_name from general_ledger where group_no=5 ");
		return $query->result();
	}
	
	function get_cash_records(){ // in use
		$query = $this->db->query("select account_id,account_name from general_ledger where group_no=6 ");
		return $query->result();
	}
	
	function add_refund_deposit_record()  //in use
	{
		$this->load->helpers('user');
		$from_date=get_fin_year_from_date();  	
		$to_date=get_fin_year_to_date();  
		$this->load->helpers('menu');
		$company_code=get_company_code();	
		$code_prifix=$company_code."/RSD/".date('y',strtotime($from_date))."-". date('y',strtotime($to_date))."/";
		$this->load->model('accounts/Debit_note');
		$num = ($this->Debit_note->get_account_code_count($code_prifix,'RSD'))+1;
		$digit=sprintf("%1$05d",$num);
		$AccountCode =$code_prifix.$digit;
		
		/// debit entry		
		$ledger_id=$this -> input -> post('ledger_id');
		$occupier_id=$this->get_customer_id_using_accountid($ledger_id);
		
		$account_id=$this -> input -> post('account_id');
		if($account_id!='')
		{
		$account_id=$this -> input -> post('account_id');
		}
		else{
		$account_id=$this -> input -> post('account_id_cash');
		}	
		$data = array(
			'voucher_code' =>$AccountCode,
	        'voucher_date' => date('Y-m-d',strtotime($this->input->post('v_date'))),
	        'amount' => 0,
			'receipt_type' => $this -> input -> post('payment_mode'),
			'cheque_no'=> $this->input->post('chqno'),
			'voucher_type'=> 'RSD',
			'drcr_type'=> 'dr',
	      	'cheque_date' =>date('Y-m-d',strtotime($this->input->post('cheque_date'))),
			'narration' => $this -> input -> post('remark'),
			'occupier_id' => $occupier_id,
		    'account_id' => $ledger_id,		
		);
		$this->db->insert('voucher_transaction',$data);
		$insert_id = $this->db->insert_id();
		
		/// credit entry
		$data = array(
			'voucher_code' =>'',
	        'voucher_date' => date('Y-m-d',strtotime($this->input->post('v_date'))),
	        'amount' => 0,
			'receipt_type' => $this -> input -> post('payment_mode'),
			'cheque_no'=> $this->input->post('chqno'),
			'voucher_type'=> '',
			'drcr_type'=> 'cr',
	      	'cheque_date' =>date('Y-m-d',strtotime($this->input->post('cheque_date'))),
			'narration' => $this -> input -> post('remark'),
			'occupier_id' => $occupier_id,
	        'account_id' =>$account_id,	
		);
		
		$this->db->insert('voucher_transaction',$data);
		$insert_id = $this->db->insert_id();
		if($insert_id) {
        	$user_se_id=$this->session->userdata('session_id');			
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($user_se_id,1,$page_name[1],'voucher_transaction','voucher_id',$insert_id);		   
	        return $insert_id;
		}
	}
	
	function get_refund_records_list() //in use
	{
		$query = $this -> db -> query("select  * from (select v.*, account_name from voucher_transaction v,general_ledger l where v.account_id=l.account_id and voucher_type='RSD' )as one left join (select account_name as cracc_name,voucher_code as cvoucher_code from voucher_transaction v,general_ledger l where v.account_id=l.account_id and voucher_type='RSD')as two on(one.voucher_code=two.cvoucher_code) ");
		return $query->result();
	}
	
	function get_refund_records_edit() //in use
	{
		$id=$this->uri->segment(3);
		$query = $this -> db -> query("select * from (select v.*, account_name from voucher_transaction v,general_ledger l where v.account_id=l.account_id and drcr_type='dr' and  voucher_id='$id')as one left join  (select account_name as cracc_name,voucher_code as cvoucher_code from voucher_transaction v,general_ledger l where v.account_id=l.account_id and drcr_type='cr')as two on(one.voucher_code=two.cvoucher_code); ");
		return $query->result();
	}
	
	function update_refund_deposit_record() // in use
	{
	$id=$this->input->post('voucher_id');
	$voucher_code=$this->input->post('receipt_no');
	$data = array(
		'voucher_date' => date('Y-m-d',strtotime($this->input->post('v_date'))),
        'amount' => $this -> input -> post('amount'),
		'receipt_type' => $this -> input -> post('payment_mode'),
		'cheque_no'=> $this->input->post('chqno'),
      	'cheque_date' =>date('Y-m-d',strtotime($this->input->post('cheque_date'))),
		'narration' => $this -> input -> post('remark'),
		
		);
		$this->db->where('voucher_code',$voucher_code);
		$this->db->update('voucher_transaction', $data);
		if($id) {
        	$user_se_id=$this->session->userdata('session_id');			
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($user_se_id,2,$page_name[1],'voucher_transaction','voucher_id',$id);		   
	        return $id;
		}
	
	}
	
///////////////////////////////////Refund Deposit End////////////////////////////////




	function cancel_record($id)
	{
		$cancel_reason = $this->input->post('remark');
        $voucher_date= $this->input->post('receipt_date');
        $amount= $this->input->post('amount');
        $occupier_id=$this->input->post('occupier_id');
        $data = array(
                'Cancelled' => "1",
                'VoucherDate'=>$voucher_date,
                'VoucherNarration' =>$cancel_reason
            );

        $this->db->where('VoucherID', $id);
        $query= $this->db->update('refunddeposit', $data);


        $receipt_details = "VoucherID:$id | Date:$voucher_date | Amount:$amount | Remark: $cancel_reason";

        $user_se_id=$this->session->userdata('user_id');
        $session_id=$this->session->userdata('session_id');
        $ci = get_instance();
        $ci->load->helper('log');
        add_record($user_se_id,$session_id,'refunddeposit','Refund Security Deposit',$receipt_details,'4',$occupier_id);


        if($query)
            return true;
        else
            return FALSE;
	}

	function get_max_id()
	{
		$query=$this->db->query("select max(VoucherID)+1 as max_id from refunddeposit");

		return $query->row('max_id');
	}

	


/////////////////////////////////////////////////////////////////////////////////////////////////////////	
}
?>
