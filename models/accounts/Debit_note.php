<?php date_default_timezone_set('Asia/Kolkata');

class Debit_note extends CI_Model
{

  function get_debit_maxid()
  {
    //$query = $this -> db -> query("select one.VoucherNo+1 as VoucherNo, IF((one.VoucherID > two.trans_id), one.VoucherID+1, two.trans_id+1) as max_condition from (select max(VoucherNo) as VoucherNo, max(VoucherID) as VoucherID from voucher_type_master_data_entity where VoucherType='D') as one LEFT join (select max(trans_id) as trans_id from ledger_transactions) as two on (1=1);");
    $query = $this->db->query("select coalesce(max(one.VoucherNo),0)+1 as VoucherNo, IF((one.VoucherID > two.trans_id), one.VoucherID+1, two.trans_id+1) as max_condition from (select max(VoucherNo) as VoucherNo, max(VoucherID) as VoucherID from voucher_type_master_data_entity where VoucherType='D') as one LEFT join (select max(tfvoucherrans_id) as trans_id from ledger_transactions) as two on (1=1)");
    return $query->result();
  }

  ///////////////////////////////////Receipt From Occupier Start////////////////////////////////

  function get_supplier_account_id($supp_id)
  { // from voucher transaction
    $query = $this->db->query("select account_id from general_ledger where supplier_id = '$supp_id'");
    return $query->row('account_id');
  }

  function get_customer_account_id($customer_id)
  {
    $query = $this->db->query("select account_id from general_ledger where customer_id = '$customer_id'");
    return $query->row('account_id');
  }

  function get_employee_account_id($user_id)
  {
    $query = $this->db->query("select account_id from general_ledger where employee_id = '$user_id'");
    return $query->row('account_id');
  }

  function get_customer_account_id_for_invoice($customer_id)
  {
    $query = $this->db->query("select parent from bmwregistration where occupier_id='$customer_id'");
    $parent = $query->row('parent');

    if ($parent == 0) {
      $query = $this->db->query("select account_id from general_ledger where customer_id = '$customer_id'");
      return $query->row('account_id');
    } else {
      $query = $this->db->query("select account_id from general_ledger where customer_id = '$parent'");
      return $query->row('account_id');
    }
  }
  function get_customer_id_using_accountid($account_id)
  {
    $query = $this->db->query("select if(customer_id ,customer_id, supplier_id) as customer_id from general_ledger where account_id = '$account_id'");
    return $query->row('customer_id');
  }

  function get_account_id_using_name($name)
  { // from general ledger Accounts Name (TDS, security deposite)
    $query = $this->db->query("select account_id from general_ledger where account_name like '%$name%' and group_no!=8 ");
    return $query->row('account_id');
  }

  function get_gen_ledger_records()
  { // General ledger Accounts Name (Customers)
    $corpoation = $this->session->userdata('corporation');
    if ($corpoation == 0)
      $area_condition = '';
    else $area_condition = "and occu_area in($corpoation)";
    $query = $this->db->query("select gl.*, ag.group_name from general_ledger gl, account_group ag, bmwregistration b where gl.group_no=ag.group_no and gl.customer_id=b.occupier_id and group_name='Customers/Occupiers' $area_condition order by account_name; ");
    return $query->result();
  }

  function get_gen_ledger_records2()
  { // General ledger Accounts Name (Supplier)
    $query = $this->db->query("select gl.*, ag.group_name from general_ledger gl, account_group ag  where gl.group_no=ag.group_no and group_name='Vendors/Suppliers'; ");
    return $query->result();
  }

  function get_gen_ledger_records_for_security_deposit()
  { // Security deposit Occupier
    //	 $query=$this->db->query("select gl.*, ag.group_name from general_ledger gl, account_group ag,bmwregistration b  where gl.group_no=ag.group_no and b.occupier_id=gl.customer_id  and group_name='Customers/Occupiers' and b.is_closed=0");
    $query = $this->db->query("select gl.*, ag.group_name from general_ledger gl, account_group ag,bmwregistration b  where gl.group_no=ag.group_no and b.occupier_id=gl.customer_id  and group_name='Customers/Occupiers' and b.is_closed=0 order by account_name");
    return $query->result();
  }

  function get_acc_details2()
  {
    $occupier_id = $this->input->post('occupier_id');
    $query = $this->db->query("select account_name as value from general_ledger where account_id='$occupier_id'");
    return $query->row('value');
  }

  function get_acc_details1($occupier_id)
  {
    //$occupier_id = $this->input->post('occupier_id');
    $query = $this->db->query("select account_name as value from general_ledger where account_id='$occupier_id'");
    return $query->row('value');
  }
  function get_cheque_records($id)
  { // For Cheque Return Records
    $account_id = $this->input->post('name');
    $query = $this->db->query("select v.account_id, v.voucher_id,date(v.voucher_date),v.narration,v.receipt_type,v.cheque_no,v.amount,cheque_date,gl.account_id,gl.account_name, voucher_code from voucher_transaction v, general_ledger gl where gl.account_id=v.account_id and v.receipt_type='cheque' and v.account_id='$account_id' and voucher_type in('R','SD')");
    return $query->result();
  }
  function get_cheque_details($voucher_code)
  { // For Cheque Return Records
    $query = $this->db->query(" select cheque_no,v.amount,v.account_id,voucher_type, g.account_name from voucher_transaction v, general_ledger g where v.account_id=g.account_id and voucher_code='$voucher_code' and drcr_type='dr' and receipt_type='cheque' and voucher_type!='T'");
    return $query->result();
  }
  function get_security_deposit_charges($occu_account_id)
  {
    $query = $this->db->query("select sum(amount)as paid_amount from voucher_transaction where account_id=$occu_account_id and voucher_type='SD'");
    return $query->row('paid_amount');
  }
  function get_cheque_secu_deposit_records($id)
  { // For Cheque Return Records
    $account_id = $this->input->post('name');
    $query = $this->db->query(" select v.account_id, v.voucher_id,date(v.voucher_date),v.narration,v.receipt_type,v.cheque_no,v.amount,gl.account_id,gl.account_name from voucher_transaction v, general_ledger gl where gl.account_id=v.account_id and v.receipt_type='cheque' and v.account_id='$account_id' and voucher_type='SD'");
    return $query->result();
  }

  function receipt_records_pmc()
  {
    $id = $this->uri->segment(3);

    $query = $this->db->query("select  seven.occu_acc_id, one.*, two.* , three.amount as tds_amount, four.amount as GSTtds_amt, five.amount as bc_charges ,six.amount as sd_charges  from (select v.*, account_name from voucher_transaction v,general_ledger l where v.account_id=l.account_id and drcr_type='cr' and  voucher_id='$id')as one left join
    (select account_name as cracc_name,voucher_code as cvoucher_code from voucher_transaction v,general_ledger l where v.account_id=l.account_id and drcr_type='dr')as two on(one.voucher_code=two.cvoucher_code) left join (select voucher_code,amount from voucher_transaction where voucher_type='T')as three on(one.voucher_code=three.voucher_code) left join (select voucher_code,amount from voucher_transaction where voucher_type='GT')as four on(one.voucher_code=four.voucher_code) left join (select voucher_code,amount from voucher_transaction where voucher_type='BC')as five on(one.voucher_code=five.voucher_code) left join (select voucher_code,amount from voucher_transaction where voucher_type='SD')as six on(one.voucher_code=six.voucher_code) left join (select account_id as occu_acc_id, customer_id from general_ledger where group_no=8)as seven on(one.occupier_id=seven.customer_id) limit 1;");
    //$query = $this -> db -> query("select er v.*, b.cust_code,b.occu_name from voucher_transaction v,bmwregistration b where v.occupier_id=b.occupier_id  and Voucher_id='$id' ");^M
    return $query->result();
  }

  function tax_invoice_record()
  {
    $id = $this->uri->segment(3);
    // $query = $this->db->query("select v.voucher_id ,i.InvoiceCode,i.InvoiceDate,i.GrandTotal from voucher_transaction v, invoice_master i where v.voucher_id=i.receipt_id and  v.voucher_id='$id' order by InvoiceDate desc limit 1 ");
    $query = $this->db->query("select v.voucher_id ,i.InvoiceCode,i.InvoiceDate,i.GrandTotal from voucher_transaction v, invoice_master i where v.voucher_id=i.receipt_id and  v.voucher_id='$id' order by InvoiceDate desc  ");

    return $query->result();
  }
  function profoma_invoice_record()
  {
    $id = $this->uri->segment(3);
    // $query = $this->db->query("select v.voucher_id ,p.InvoiceCode,p.InvoiceDate,p.GrandTotal from voucher_transaction v, proforma_invoice_master p where v.voucher_id=p.receipt_id and  v.voucher_id='$id' order by InvoiceDate desc limit 1 ");
    $query = $this->db->query("select v.voucher_id ,p.InvoiceCode,p.InvoiceDate,p.GrandTotal from voucher_transaction v, proforma_invoice_master p where v.voucher_id=p.receipt_id and  v.voucher_id='$id' order by InvoiceDate desc  ");

    return $query->result();
  }
  function get_account_code_count($code, $voucher_type)
  {
    $l1 = strlen($code);
    $query = $this->db->query("select coalesce(MAX(SUBSTR(voucher_code,$l1+1,5)),0)as count from voucher_transaction where voucher_code like '$code%' and voucher_type='$voucher_type' ");
    return $query->row('count');
  }
  function get_account_code_count_for_yearINV($code, $voucher_type)
  {
    //$query = $this->db->query("select coalesce(MAX(SUBSTR(InvoiceCode,14,5)),0)as count from invoice_master where invoicecode like '$code%' and invoice_type='Y' ");
    $query = $this->db->query("select coalesce(MAX(SUBSTR(InvoiceCode,14,5)*1),0)as count from invoice_master where invoicecode like '$code%' and invoice_type='Y' ");
    return $query->row('count');
  }
  function get_account_code_count_in_invoice_master($code, $voucher_type, $fdate_finyr)
  {
    $l1 = strlen($code);
    $query = $this->db->query("select coalesce(MAX(SUBSTR(InvoiceCode,$l1+1,5)),0)as count from invoice_master where InvoiceCode like '$code%' and InvoiceDate>='$fdate_finyr' ");
    return $query->row('count');
  }
  function get_account_code_count_in_Reg_PI_invoice_master($code, $voucher_type, $fdate_finyr)
  {
    $l1 = strlen($code);
    $query = $this->db->query("select coalesce(MAX(SUBSTR(InvoiceCode,$l1+1,5)),0)as count from Reg_PI_invoice_master where InvoiceCode like '$code%' and InvoiceDate>='$fdate_finyr' ");
    return $query->row('count');
  }

  function get_max_account_code()
  {
    $query = $this->db->query("select max(voucher_code)+1 ac code from voucher_transaction where voucher_type='R'");
    return $query->row('code');
  }
  function put_receipt_pmc() //in use
  {
    $this->load->helpers('user');
    $from_date = get_fin_year_from_date();
    $to_date = get_fin_year_to_date();
    $this->load->helpers('menu');
    $company_code = get_company_code();
    $code_prifix = $company_code . "/R/" . date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/";
    $this->load->model('accounts/Debit_note');
    $num = ($this->Debit_note->get_account_code_count($code_prifix, 'R')) + 1;
    $digit = sprintf("%1$05d", $num);
    // COVID or General receipt start
    $trans_type = "";
    if ($this->input->post('covid_receipt') != "") {
      $trans_type = $this->input->post('covid_receipt'); //COVID Receipt
    } else {
      $trans_type = "R";
    }
    // COVID or General receipt end

    $AccountCode = $code_prifix . $digit;
    //$AccountCode = $this->get_max_account_code();
    $tds = $this->input->post('tds');
    $gst_tds = $this->input->post('gst_tds');
    $back_charges = $this->input->post('back_charges');
    $deposit = $this->input->post('deposit');
    /// debit entry
    $ledger_id = $this->input->post('ledger_id');
    if ($ledger_id != '') {
      $occupier_id = $this->get_customer_id_using_accountid($ledger_id);
      $this->load->model('accounts/debit_note');
      $occ_ledger_id = $this->debit_note->get_customer_account_id_for_invoice($occupier_id);

      $account_id = $this->input->post('account_id');
      if ($account_id != '') {
        $account_id = $this->input->post('account_id');
      } else {
        $account_id = $this->input->post('account_id_cash');
      }

      $this->load->model('accounts/Debit_note');
      $tds_account_id = $this->Debit_note->get_account_id_using_name('TDS');
      $vdate = $this->input->post('v_date');
      $vtime = $this->input->post('vtime');



      // receipt entry Cr to customer dr to bank/cash
      $data = array(
        'voucher_code' => $AccountCode,
        'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
        'voucher_type' => 'R',  /// R stands for Receipt
        'occupier_id' => $occupier_id,
        'account_id' => $occ_ledger_id,
        'amount' => $this->input->post('amount'),
        'drcr_type' => 'cr',
        'receipt_type' => $this->input->post('payment_mode'),
        'cheque_no' => $this->input->post('cheque_no'),
        'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
        'cheque_clearing_date' => date('Y-m-d', strtotime($this->input->post('cheque_clearing_date'))),
        'narration' => $this->input->post('remark'),
        'collected_by' => $this->input->post('users'),
        //'trans_type'=>'R'
        'trans_type' => $trans_type,
        'manual_receipt_no' => $this->input->post('receipt_no'),
        'invoice_type' => $this->input->post('invoice'),
        // 'trans_id' => $this->input->post('InvoiceID'),

        'recordCreatedBy' => $this->session->userdata('user_id')
      );
      $this->db->insert('voucher_transaction', $data);
      $insert_id1 = $this->db->insert_id();


      // credit entry
      $data = array(
        'voucher_code' => $AccountCode,
        'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
        'voucher_type' => 'R',  /// R stands for Receipt
        'occupier_id' => $occupier_id,
        'account_id' => $account_id,
        'amount' => $this->input->post('amount'),
        'drcr_type' => 'dr',
        'receipt_type' => $this->input->post('payment_mode'),
        'cheque_no' => $this->input->post('cheque_no'),
        'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
        'cheque_clearing_date' => date('Y-m-d', strtotime($this->input->post('cheque_clearing_date'))),
        'narration' => $this->input->post('remark'),
        'collected_by' => $this->input->post('users'),
        //'trans_type'=>'R'
        'trans_type' => $trans_type,
        'manual_receipt_no' => $this->input->post('receipt_no'),
        'invoice_type' => $this->input->post('invoice'),
        // 'trans_id' => $this->input->post('InvoiceID'),

        'recordCreatedBy' => $this->session->userdata('user_id')
      );
      $this->db->insert('voucher_transaction', $data);
      $insert_id = $this->db->insert_id();


      /////////////////////////////// TDS entry ////////////////////////////////////////
      if ($tds > 0) {
        $data = array(
          'voucher_code' => $AccountCode,
          'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
          'voucher_type' => 'T',  /// T stands for TDS
          'occupier_id' => $occupier_id,
          'account_id' => $occ_ledger_id,
          'amount' => $this->input->post('tds'),
          'drcr_type' => 'cr',
          'receipt_type' => $this->input->post('payment_mode'),
          'cheque_no' => $this->input->post('cheque_no'),
          'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
          'cheque_clearing_date' => date('Y-m-d', strtotime($this->input->post('cheque_clearing_date'))),
          'narration' => $this->input->post('remark'),
          'collected_by' => $this->input->post('users'),
          'trans_type' => 'T',
          'manual_receipt_no' => $this->input->post('receipt_no'),
          'invoice_type' => $this->input->post('invoice'),
          // 'trans_id' => $this->input->post('InvoiceID'),

          'recordCreatedBy' => $this->session->userdata('user_id')
        );
        $this->db->insert('voucher_transaction', $data);
        $insert_id = $this->db->insert_id();

        // credit entry
        $data = array(
          'voucher_code' => $AccountCode,
          'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
          'voucher_type' => 'T',  /// T stands for TDS
          'occupier_id' => $occupier_id,
          'account_id' => $tds_account_id,
          'amount' => $this->input->post('tds'),
          'drcr_type' => 'dr',
          'receipt_type' => $this->input->post('payment_mode'),
          'cheque_no' => $this->input->post('cheque_no'),
          'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
          'cheque_clearing_date' => date('Y-m-d', strtotime($this->input->post('cheque_clearing_date'))),
          'narration' => $this->input->post('remark'),
          'collected_by' => $this->input->post('users'),
          'trans_type' => 'T',
          'manual_receipt_no' => $this->input->post('receipt_no'),
          'invoice_type' => $this->input->post('invoice'),
          // 'trans_id' => $this->input->post('InvoiceID'),
          // 'trans_id' => implode(',',$this->input->post('InvoiceID')),

          'recordCreatedBy' => $this->session->userdata('user_id')
        );
        $this->db->insert('voucher_transaction', $data);
        $insert_id = $this->db->insert_id();
      }
      /////////////////////////////// GST TDS entry ////////////////////////////////////////
      if ($gst_tds > 0) {
        $data = array(
          'voucher_code' => $AccountCode,
          'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
          'voucher_type' => 'GT',  /// T stands for gst TDS
          'occupier_id' => $occupier_id,
          'account_id' => $occ_ledger_id,
          'amount' => $this->input->post('gst_tds'),
          'drcr_type' => 'cr',
          'receipt_type' => $this->input->post('payment_mode'),

          'cheque_no' => $this->input->post('cheque_no'),
          'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
          'cheque_clearing_date' => date('Y-m-d', strtotime($this->input->post('cheque_clearing_date'))),
          'narration' => $this->input->post('remark'),
          'collected_by' => $this->input->post('users'),
          'trans_type' => 'GT',
          'manual_receipt_no' => $this->input->post('receipt_no'),
          'invoice_type' => $this->input->post('invoice'),
          // 'trans_id' => $this->input->post('InvoiceID'),

          'recordCreatedBy' => $this->session->userdata('user_id')
        );
        $this->db->insert('voucher_transaction', $data);
        $insert_id = $this->db->insert_id();

        // credit entry
        $data = array(
          'voucher_code' => $AccountCode,
          'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
          'voucher_type' => 'GT',  /// T stands for TDS
          'occupier_id' => $occupier_id,
          'account_id' => '3434',
          'amount' => $this->input->post('gst_tds'),
          'drcr_type' => 'dr',
          'receipt_type' => $this->input->post('payment_mode'),
          'cheque_no' => $this->input->post('cheque_no'),
          'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
          'cheque_clearing_date' => date('Y-m-d', strtotime($this->input->post('cheque_clearing_date'))),
          'narration' => $this->input->post('remark'),
          'collected_by' => $this->input->post('users'),
          'trans_type' => 'GT',
          'manual_receipt_no' => $this->input->post('receipt_no'),
          'invoice_type' => $this->input->post('invoice'),
          // 'trans_id' => $this->input->post('InvoiceID'),

          'recordCreatedBy' => $this->session->userdata('user_id')
        );
        $this->db->insert('voucher_transaction', $data);
        $insert_id = $this->db->insert_id();
      }
      /////////////////////////////// bank charges entry ////////////////////////////////////////
      if ($back_charges > 0) {
        $data = array(
          'voucher_code' => $AccountCode,
          'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
          'voucher_type' => 'BC',  /// // bc bank chares
          'occupier_id' => $occupier_id,
          'account_id' => $occ_ledger_id,
          'amount' => $this->input->post('back_charges'),
          'drcr_type' => 'cr',
          'receipt_type' => $this->input->post('payment_mode'),

          'cheque_no' => $this->input->post('cheque_no'),
          'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
          'cheque_clearing_date' => date('Y-m-d', strtotime($this->input->post('cheque_clearing_date'))),
          'narration' => $this->input->post('remark'),
          'collected_by' => $this->input->post('users'),
          'trans_type' => 'BC',
          'manual_receipt_no' => $this->input->post('receipt_no'),
          'invoice_type' => $this->input->post('invoice'),
          // 'trans_id' => $this->input->post('InvoiceID'),

          'recordCreatedBy' => $this->session->userdata('user_id')
        );
        $this->db->insert('voucher_transaction', $data);
        $insert_id = $this->db->insert_id();

        // credit entry
        $data = array(
          'voucher_code' => $AccountCode,
          'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
          'voucher_type' => 'BC',  // bc bank chares
          'occupier_id' => $occupier_id,
          'account_id' => '14751',
          'amount' => $this->input->post('back_charges'),
          'drcr_type' => 'dr',
          'receipt_type' => $this->input->post('payment_mode'),
          'cheque_no' => $this->input->post('cheque_no'),
          'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
          'cheque_clearing_date' => date('Y-m-d', strtotime($this->input->post('cheque_clearing_date'))),
          'narration' => $this->input->post('remark'),
          'collected_by' => $this->input->post('users'),
          'trans_type' => 'BC',
          'manual_receipt_no' => $this->input->post('receipt_no'),
          'invoice_type' => $this->input->post('invoice'),
          // 'trans_id' => $this->input->post('InvoiceID'),

          'recordCreatedBy' => $this->session->userdata('user_id')
        );
        $this->db->insert('voucher_transaction', $data);
        $insert_id = $this->db->insert_id();
      }
      /////////////////////////////// deposit entry ////////////////////////////////////////
      if ($deposit > 0) {
        $data = array(
          'voucher_code' => $AccountCode,
          'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
          'voucher_type' => 'SD',  /// // sd deposite cut by client
          'occupier_id' => $occupier_id,
          'account_id' => $occ_ledger_id,
          'amount' => $this->input->post('deposit'),
          'drcr_type' => 'cr',
          'receipt_type' => $this->input->post('payment_mode'),
          'cheque_no' => $this->input->post('cheque_no'),
          'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
          'cheque_clearing_date' => date('Y-m-d', strtotime($this->input->post('cheque_clearing_date'))),
          'narration' => $this->input->post('remark'),
          'collected_by' => $this->input->post('users'),
          'trans_type' => 'SD',
          'manual_receipt_no' => $this->input->post('receipt_no'),
          'invoice_type' => $this->input->post('invoice'),
          // 'trans_id' => $this->input->post('InvoiceID'),

          'recordCreatedBy' => $this->session->userdata('user_id')
        );
        $this->db->insert('voucher_transaction', $data);
        $insert_id = $this->db->insert_id();

        // credit entry
        $data = array(
          'voucher_code' => $AccountCode,
          'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
          'voucher_type' => 'SD',  // sd deposite cut by client
          'occupier_id' => $occupier_id,
          'account_id' => '5',
          'amount' => $this->input->post('deposit'),
          'drcr_type' => 'dr',
          'receipt_type' => $this->input->post('payment_mode'),
          'cheque_no' => $this->input->post('cheque_no'),
          'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
          'cheque_clearing_date' => date('Y-m-d', strtotime($this->input->post('cheque_clearing_date'))),
          'narration' => $this->input->post('remark'),
          'collected_by' => $this->input->post('users'),
          'trans_type' => 'SD',
          'manual_receipt_no' => $this->input->post('receipt_no'),
          'invoice_type' => $this->input->post('invoice'),
          // 'trans_id' => $this->input->post('InvoiceID'),

          'recordCreatedBy' => $this->session->userdata('user_id')
        );
        $this->db->insert('voucher_transaction', $data);
        $insert_id = $this->db->insert_id();
      }
      // $InvoiceID = $this->input->post('InvoiceID');
      $invoice_type = $this->input->post('invoice');
      $pi_accepted = $this->input->post('pi_accepted');
$invoiceIDs = $this->input->post('InvoiceID');

if (!empty($invoiceIDs) && is_array($invoiceIDs)) {

    if ($invoice_type == 0) {

      for ($i = 0; $i < count($invoiceIDs); $i++) {
        $InvoiceID = $invoiceIDs[$i];

            $data = array(
                'accepted' => 1,
                'receipt_id' => $insert_id1,
                'accepted_date' => date('Y-m-d'),
                'accepted_by' => $this->session->userdata('user_id')
            );

            $this->db->where('InvoiceID', $InvoiceID);
            $this->db->update('proforma_invoice_master', $data);
        }

    } elseif ($invoice_type == 1) {

      for ($i = 0; $i < count($invoiceIDs); $i++) {
        $InvoiceID = $invoiceIDs[$i];

            $data = array(
                'receipt_id' => $insert_id1
            );

            $this->db->where('InvoiceID', $InvoiceID);
            $this->db->update('invoice_master', $data);
        }
    }
}

     

      if ($insert_id) {
        $user_se_id = $this->session->userdata('session_id');
        $uid = $this->session->userdata('user_id');
        $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
        $ci = get_instance();
        $ci->load->helper('log');
        $log_msg = add_log_entry($uid, 1, $page_name[1], 'voucher_transaction', 'voucher_id', $insert_id);
        return $insert_id;
      }
    } else
      return '';
  }

  function transport_receipt_list($from, $to, $bagreceipt)
  {

    $from_date = date('Y-m-d', strtotime($from));
    $to_date = date('Y-m-d', strtotime($to));
    $division_id = $this->input->post('division_id');
    $corpoation = $this->session->userdata('corporation');
    $company_unique_code = $this->session->userdata('company_unique_code');
    // $bagreceipt = $this->input->post('bagreceipt');
    $citycondition = '';
    $divcondition = '';
    $Bag_condition = "";

    if ($division_id != '')
      $divcondition = "and r.occu_division=$division_id";
    if ($bagreceipt == 'NO')
      $Bag_condition = "and v.trans_type not in('Sticker Sale','Bag sale')";
    //in use

    $query = $this->db->query("select coalesce(e_history_id,0) as history_id, coalesce(m_id,0) as message_id, one.* from(select v.*, account_name,occu_email,occu_email1,occu_mobile,occu_mobile1 from voucher_transaction v,general_ledger l, bmwregistration r where v.account_id=l.account_id and v.occupier_id=r.occupier_id and voucher_type='R' and v.drcr_type='cr' and date(v.voucher_date) between '$from_date' and '$to_date' $divcondition $citycondition $Bag_condition)as one left join
    (select e_history_id,invoice_no from email_history group by invoice_no) as two on (one.voucher_code=two.invoice_no)
    left join( select m_id,invoice_no from message_history group by invoice_no) as three on (one.voucher_code=three.invoice_no) order by date(voucher_date), voucher_code desc");
    return $query->result();
  }

  function transport_receipt_records()
  {  //in use
    $id = $this->uri->segment(3);
    $query = $this->db->query("select v.*,b.* from voucher_transaction v,bmwregistration b where v.occupier_id=b.occupier_id and voucher_id='$id' ");
    return $query->result();
  }

  function update_receipt()
  {  //in use
    $id = $this->input->post('voucher_id');
    $v_date = $this->input->post('v_date');
    $voucher_code = $this->input->post('receipt_no');
    $tds = $this->input->post('tds');
    $gst_tds = $this->input->post('gst_tds');
    $back_charges = $this->input->post('back_charges');
    $deposit = $this->input->post('deposit');
    $amount = $this->input->post('amount');
    $occupier_id = $this->input->post('occupier_id');
    $occ_ledger_id = $this->input->post('account_id');

    $receipt_type = $this->input->post('payment_mode');
    $cheque_no = $this->input->post('cheque_no');
    $cheque_date = date('Y-m-d', strtotime($this->input->post('cheque_date')));
    $cheque_clearing_date = date('Y-m-d', strtotime($this->input->post('cheque_clearing_date')));
    $narration = $this->input->post('remark');
    $manual_receipt_no = $this->input->post('manual_receipt_no');

    $data = array(
      'voucher_date' => date('Y-m-d h:i:s', strtotime("$v_date")),
      'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
      'cheque_clearing_date' => date('Y-m-d', strtotime($this->input->post('cheque_clearing_date'))),
      'collected_by' => $this->input->post('users'),
      'narration' => $this->input->post('remark'),
      'manual_receipt_no' => $this->input->post('manual_receipt_no'),
      'amount' => $this->input->post('amount'),


    );
    
    $this->db->where('voucher_code', $voucher_code);
    $this->db->update('voucher_transaction', $data);

    
    $invoice_type = $this->input->post('invoice');

    // if ($invoice_type == 0) {
    //   $invoiceIDs = $this->input->post('InvoiceID');
    //   for ($i = 0; $i < count($invoiceIDs); $i++) {
    //     $InvoiceID = $invoiceIDs[$i];

    //     $data = array(
    //       'accepted'   => 1,
    //       'receipt_id' => $id,
    //       'accepted_date' => date('Y-m-d'),
    //       'accepted_by' => $this->session->userdata('user_id')

    //     );

    //     $this->db->where('InvoiceID', $InvoiceID);
    //     $this->db->update('proforma_invoice_master', $data);
    //   }
    //  } elseif ($invoice_type == 1) {
    //   $invoiceIDs = $this->input->post('InvoiceID');
    //   for ($i = 0; $i < count($invoiceIDs); $i++) {
    //     $InvoiceID = $invoiceIDs[$i];
    //     $data = array(
    //       'receipt_id' => $id,
    //     );

    //     $this->db->where('InvoiceID', $InvoiceID);
    //     $this->db->update('invoice_master', $data);
    //   }
    // }
$invoiceIDs = $this->input->post('InvoiceID');

if (!empty($invoiceIDs) && is_array($invoiceIDs)) {

    if ($invoice_type == 0) {

      for ($i = 0; $i < count($invoiceIDs); $i++) {
        $InvoiceID = $invoiceIDs[$i];

            $data = array(
                'accepted' => 1,
                'receipt_id' => $id,
                'accepted_date' => date('Y-m-d'),
                'accepted_by' => $this->session->userdata('user_id')
            );

            $this->db->where('InvoiceID', $InvoiceID);
            $this->db->update('proforma_invoice_master', $data);
        }

    } elseif ($invoice_type == 1) {

      for ($i = 0; $i < count($invoiceIDs); $i++) {
        $InvoiceID = $invoiceIDs[$i];

            $data = array(
                'receipt_id' => $id
            );

            $this->db->where('InvoiceID', $InvoiceID);
            $this->db->update('invoice_master', $data);
        }
    }
}

// No else required


    /*
    if($amount>0)
    {
	    $query = $this-> db->query("update voucher_transaction set amount='$amount' where voucher_code='$voucher_code' and voucher_type='R' ");

	    $query = $this-> db->query("update voucher_transaction set amount='$amount' where voucher_code='$voucher_code' and voucher_type='' and drcr_type='dr'  ");
   } */

    if ($tds >= 0) {
      $query = $this->db->query("select count(*)as tcnt from voucher_transaction where voucher_code='$voucher_code' and voucher_type='T'");
      $tds_cnt = $query->row('tcnt');
      if ($tds_cnt > 0) {
        // $query = $this->db->query("update voucher_transaction set amount='$tds' where voucher_code='$voucher_code' and voucher_type='T' ");
        if ($tds == 0) {

          $this->db->query("delete from voucher_transaction where voucher_code='$voucher_code' and voucher_type='T'");
  
      } else {
  
        $query = $this->db->query("update voucher_transaction set amount='$tds' where voucher_code='$voucher_code' and voucher_type='T' ");
      }
     
      } else {
        $data = array(
          'voucher_code' => $voucher_code,
          'voucher_date' => date('Y-m-d h:i:s', strtotime("$v_date")),
          'voucher_type' => 'T',  /// T stands for TDS
          'occupier_id' => $occupier_id,
          'account_id' => $occ_ledger_id,
          'amount' => $tds,
          'drcr_type' => 'cr',
          'receipt_type' => $this->input->post('payment_mode'),
          'cheque_no' => $this->input->post('cheque_no'),
          'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
          'cheque_clearing_date' => date('Y-m-d', strtotime($this->input->post('cheque_clearing_date'))),
          'narration' => $this->input->post('remark'),
          'collected_by' => $this->input->post('users'),
          'trans_type' => 'T',
          'manual_receipt_no' => $this->input->post('manual_receipt_no'),
          'recordCreatedBy' => $this->session->userdata('user_id')
        );
        $this->db->insert('voucher_transaction', $data);
        $insert_id = $this->db->insert_id();

        // credit entry
        $data = array(
          'voucher_code' => $voucher_code,
          'voucher_date' => date('Y-m-d h:i:s', strtotime("$v_date")),
          'voucher_type' => 'T',  /// T stands for TDS
          'occupier_id' => $occupier_id,
          'account_id' => 9,
          'amount' => $tds,
          'drcr_type' => 'dr',
          'receipt_type' => $this->input->post('payment_mode'),
          'cheque_no' => $this->input->post('cheque_no'),
          'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
          'cheque_clearing_date' => date('Y-m-d', strtotime($this->input->post('cheque_clearing_date'))),
          'narration' => $this->input->post('remark'),
          'collected_by' => $this->input->post('users'),
          'trans_type' => 'T',
          'manual_receipt_no' => $this->input->post('manual_receipt_no'),
          'invoice_type' => $this->input->post('invoice'),
          // 'trans_id' => $this->input->post('InvoiceID'),
          // 'trans_id' => implode(',',$this->input->post('InvoiceID')),

          'recordCreatedBy' => $this->session->userdata('user_id')
        );
        $this->db->insert('voucher_transaction', $data);
        $insert_id = $this->db->insert_id();
      }
    }



    if ($gst_tds > 0) {
      $query = $this->db->query("select count(*)as tcnt from voucher_transaction where voucher_code='$voucher_code' and voucher_type='GT'");
      $Gtds_cnt = $query->row('tcnt');
      if ($Gtds_cnt > 0) {
        $query = $this->db->query("update voucher_transaction set amount='$gst_tds' where voucher_code='$voucher_code' and voucher_type='GT' ");
      } else {
        $data = array(
          'voucher_code' => $voucher_code,
          'voucher_date' => date('Y-m-d h:i:s', strtotime("$v_date")),
          'voucher_type' => 'GT',  /// T stands for TDS
          'occupier_id' => $occupier_id,
          'account_id' => $occ_ledger_id,
          'amount' => $gst_tds,
          'drcr_type' => 'cr',
          'receipt_type' => $this->input->post('payment_mode'),
          'cheque_no' => $this->input->post('cheque_no'),
          'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
          'cheque_clearing_date' => date('Y-m-d', strtotime($this->input->post('cheque_clearing_date'))),
          'narration' => $this->input->post('remark'),
          'collected_by' => $this->input->post('users'),
          'trans_type' => 'GT',
          'manual_receipt_no' => $this->input->post('manual_receipt_no'),
          'recordCreatedBy' => $this->session->userdata('user_id')
        );
        $this->db->insert('voucher_transaction', $data);
        $insert_id = $this->db->insert_id();

        // credit entry
        $data = array(
          'voucher_code' => $voucher_code,
          'voucher_date' => date('Y-m-d h:i:s', strtotime("$v_date")),
          'voucher_type' => 'GT',  /// T stands for TDS
          'occupier_id' => $occupier_id,
          'account_id' => 14752,
          'amount' => $gst_tds,
          'drcr_type' => 'dr',
          'receipt_type' => $this->input->post('payment_mode'),
          'cheque_no' => $this->input->post('cheque_no'),
          'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
          'cheque_clearing_date' => date('Y-m-d', strtotime($this->input->post('cheque_clearing_date'))),
          'narration' => $this->input->post('remark'),
          'collected_by' => $this->input->post('users'),
          'trans_type' => 'GT',
          'manual_receipt_no' => $this->input->post('manual_receipt_no'),
          'recordCreatedBy' => $this->session->userdata('user_id')
        );
        $this->db->insert('voucher_transaction', $data);
        $insert_id = $this->db->insert_id();
      }
    }
    if ($back_charges > 0) {
      $query = $this->db->query("select count(*)as tcnt from voucher_transaction where voucher_code='$voucher_code' and voucher_type='BC'");
      $btds_cnt = $query->row('tcnt');
      if ($btds_cnt > 0) {
        $query = $this->db->query("update voucher_transaction set amount='$back_charges' where voucher_code='$voucher_code' and voucher_type='BC' ");
      } else {
        $data = array(
          'voucher_code' => $voucher_code,
          'voucher_date' => date('Y-m-d h:i:s', strtotime("$v_date")),
          'voucher_type' => 'BC',  /// T stands for TDS
          'occupier_id' => $occupier_id,
          'account_id' => $occ_ledger_id,
          'amount' => $back_charges,
          'drcr_type' => 'cr',
          'receipt_type' => $this->input->post('payment_mode'),
          'cheque_no' => $this->input->post('cheque_no'),
          'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
          'cheque_clearing_date' => date('Y-m-d', strtotime($this->input->post('cheque_clearing_date'))),
          'narration' => $this->input->post('remark'),
          'collected_by' => $this->input->post('users'),
          'trans_type' => 'BC',
          'manual_receipt_no' => $this->input->post('manual_receipt_no'),
          'recordCreatedBy' => $this->session->userdata('user_id')
        );
        $this->db->insert('voucher_transaction', $data);
        $insert_id = $this->db->insert_id();

        // credit entry
        $data = array(
          'voucher_code' => $voucher_code,
          'voucher_date' => date('Y-m-d h:i:s', strtotime("$v_date")),
          'voucher_type' => 'BC',  /// T stands for TDS
          'occupier_id' => $occupier_id,
          'account_id' => 14751,
          'amount' => $back_charges,
          'drcr_type' => 'dr',
          'receipt_type' => $this->input->post('payment_mode'),
          'cheque_no' => $this->input->post('cheque_no'),
          'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
          'cheque_clearing_date' => date('Y-m-d', strtotime($this->input->post('cheque_clearing_date'))),
          'narration' => $this->input->post('remark'),
          'collected_by' => $this->input->post('users'),
          'trans_type' => 'BC',
          'manual_receipt_no' => $this->input->post('manual_receipt_no'),
          'recordCreatedBy' => $this->session->userdata('user_id')
        );
        $this->db->insert('voucher_transaction', $data);
        $insert_id = $this->db->insert_id();
      }
    }
    /////////////////////////////// deposit entry ////////////////////////////////////////
    if ($deposit > 0) {
      $query = $this->db->query("select count(*)as tcnt from voucher_transaction where voucher_code='$voucher_code' and voucher_type='SD'");
      $btds_cnt = $query->row('tcnt');
      if ($btds_cnt > 0) {
        $query = $this->db->query("update voucher_transaction set amount='$deposit' where voucher_code='$voucher_code' and voucher_type='SD' ");
      } else {
        $data = array(
          'voucher_code' => $voucher_code,
          'voucher_date' => date('Y-m-d h:i:s', strtotime("$v_date")),
          'voucher_type' => 'SD',  /// // sd deposite cut by client
          'occupier_id' => $occupier_id,
          'account_id' => $occ_ledger_id,
          'amount' => $this->input->post('deposit'),
          'drcr_type' => 'cr',
          'receipt_type' => $this->input->post('payment_mode'),
          'cheque_no' => $this->input->post('cheque_no'),
          'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
          'cheque_clearing_date' => date('Y-m-d', strtotime($this->input->post('cheque_clearing_date'))),
          'narration' => $this->input->post('remark'),
          'collected_by' => $this->input->post('users'),
          'trans_type' => 'SD',
          'manual_receipt_no' => $this->input->post('manual_receipt_no'),
          'invoice_type' => $this->input->post('invoice'),
          'recordCreatedBy' => $this->session->userdata('user_id')
        );
        $this->db->insert('voucher_transaction', $data);
        $insert_id = $this->db->insert_id();

        // credit entry
        $data = array(
          'voucher_code' => $voucher_code,
          'voucher_date' => date('Y-m-d h:i:s', strtotime("$v_date")),
          'voucher_type' => 'SD',  // sd deposite cut by client
          'occupier_id' => $occupier_id,
          'account_id' => '5',
          'amount' => $this->input->post('deposit'),
          'drcr_type' => 'dr',
          'receipt_type' => $this->input->post('payment_mode'),
          'cheque_no' => $this->input->post('cheque_no'),
          'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
          'cheque_clearing_date' => date('Y-m-d', strtotime($this->input->post('cheque_clearing_date'))),
          'narration' => $this->input->post('remark'),
          'collected_by' => $this->input->post('users'),
          'trans_type' => 'SD',
          'manual_receipt_no' => $this->input->post('manual_receipt_no'),
          'recordCreatedBy' => $this->session->userdata('user_id')
        );
        $this->db->insert('voucher_transaction', $data);
        $insert_id = $this->db->insert_id();
      }
    }
    if ($id) {
      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 2, $page_name[1], 'voucher_transaction', 'voucher_id', $id);
      return $id;
    }
  }

  ///////////////////////////////////Receipt From Occupier End////////////////////////////////

  //////////////////////////////////Cheque Return from occupier Start/////////////////////////////

  function put_cheque_return()
  {
    $this->load->helpers('user');
    $from_date = get_fin_year_from_date();
    $to_date = get_fin_year_to_date();
    $this->load->helpers('menu');
    $company_code = get_company_code();
    $code_prifix = $company_code . "/P/" . date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/";
    $this->load->model('accounts/Debit_note');
    $num = ($this->Debit_note->get_account_code_count($code_prifix, 'P')) + 1;
    $digit = sprintf("%1$05d", $num);
    $AccountCode = $code_prifix . $digit;

    $ledger_id = $this->input->post('ledger_id');
    $occupier_id = $this->get_customer_id_using_accountid($ledger_id);
    //$account_id2=$this -> input -> post('account_id');

    $vdate = $this->input->post('v_date');
    $vtime = $this->input->post('vtime');
    $total_amount = $this->input->post('total_amount');
    if ($total_amount > 0) {

      $vdate = $this->input->post('v_date');
      $vtime = $this->input->post('vtime');
      for ($i = 0; $i < count($_POST['bank_account_id']); $i++) {
        $amount = $_POST['amount'][$i];
        $bank_account_id = $_POST['bank_account_id'][$i];
        $bank_account_name = $_POST['bank_account_name'][$i];
        $cheque_no = $_POST['cheque_no'][$i];

        if ($bank_account_name != 'TDS') {
          //cheque return Dr to customer & Cr to Bank book
          $data = array(
            'voucher_code' => $AccountCode,
            'voucher_type' => 'P', // P stands for Cheque return From occupier
            'drcr_type' => 'dr',
            'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
            'receipt_type' => 'cheque',
            'cheque_no' => $cheque_no,
            'amount' => $total_amount,
            'narration' => 'Cheque return' . ' - ' . $this->input->post('remark'),
            'occupier_id' => $occupier_id,
            'account_id' => $ledger_id,
            'trans_type' => 'P',
            'recordCreatedBy' => $this->session->userdata('user_id')
          );
          $this->db->insert('voucher_transaction', $data);
          $insert_id = $this->db->insert_id();

          // credit entry
          $data = array(
            'voucher_code' => $AccountCode,
            'voucher_type' => '', // P stands for Cheque return From occupier
            'drcr_type' => 'cr',
            'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
            'receipt_type' => 'cheque',
            'cheque_no' => $cheque_no,
            'amount' => $total_amount,
            'narration' => 'Cheque return' . ' - ' . $this->input->post('remark'),
            'occupier_id' => $occupier_id,
            'account_id' => $bank_account_id,
            'trans_type' => 'P',
            'recordCreatedBy' => $this->session->userdata('user_id')
          );
          $this->db->insert('voucher_transaction', $data);
        } else {
          //cheque return Dr to customer & Cr to TDS
          $data = array(
            'voucher_code' => $AccountCode,
            'voucher_type' => 'P', // P stands for Cheque return From occupier
            'drcr_type' => 'dr',
            'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
            'receipt_type' => 'cheque',
            'cheque_no' => $cheque_no,
            'amount' => $amount,
            'narration' => 'Cheque return' . ' -' . $this->input->post('remark'),
            'occupier_id' => $occupier_id,
            'account_id' => $ledger_id,
            'trans_type' => 'P',
            'recordCreatedBy' => $this->session->userdata('user_id')
          );
          $this->db->insert('voucher_transaction', $data);
          $insert_id = $this->db->insert_id();

          // credit entry
          $data = array(
            'voucher_code' => $AccountCode,
            'voucher_type' => '', // P stands for Cheque return From occupier
            'drcr_type' => 'cr',
            'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
            'receipt_type' => 'cheque',
            'cheque_no' => $cheque_no,
            'amount' => $amount,
            'narration' => 'Cheque return' . ' - ' . $this->input->post('remark'),
            'occupier_id' => $occupier_id,
            'account_id' => $bank_account_id,
            'trans_type' => 'P',
            'recordCreatedBy' => $this->session->userdata('user_id')
          );
          $this->db->insert('voucher_transaction', $data);
        }
      }
    }
    $uid = $this->session->userdata('user_id');
    $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
    $ci = get_instance();
    $ci->load->helper('log');
    $log_msg = add_log_entry($uid, 1, $page_name[1], 'voucher_transaction', 'voucher_code', $AccountCode);
    return 1;
  }

  function cheque_return_records_list($from, $to)
  {
    $from_date = date('Y-m-d', strtotime($from));
    $to_date = date('Y-m-d', strtotime($to));
    $query = $this->db->query("select v.*, account_name from voucher_transaction v,general_ledger l where v.account_id=l.account_id and voucher_type='P' and date(v.voucher_date) between '$from_date' and '$to_date'");
    //   $query = $this -> db -> query("select v.*, b.cust_code,b.occu_name from voucher_transaction v,bmwregistration b where v.occupier_id=b.occupier_id and voucher_type='P' group by voucher_code ");
    return $query->result();
  }

  function cheque_return_records()
  {
    $id = $this->uri->segment(3);
    $query = $this->db->query("select * from (select v.*, account_name from voucher_transaction v,general_ledger l where v.account_id=l.account_id and drcr_type='dr' and  voucher_id='$id')as one left join  (select account_name as cracc_name,voucher_code as cvoucher_code from voucher_transaction v,general_ledger l where v.account_id=l.account_id and drcr_type='cr')as two on(one.voucher_code=two.cvoucher_code)");

    //$query = $this -> db -> query("select v.*, b.cust_code,b.occu_name from voucher_transaction v,bmwregistration b where v.occupier_id=b.occupier_id and voucher_id='$id'  group by voucher_code ");
    return $query->result();
  }

  function update_cheque_return_occupier()
  { //in use
    $id = $this->input->post('voucher_id');
    $voucher_code = $this->input->post('receipt_no');
    $data = array(
      'voucher_date' => date('Y-m-d', strtotime($this->input->post('v_date'))),
      'narration' => $this->input->post('remark'),
    );
    $this->db->where('voucher_code', $voucher_code);
    $this->db->update('voucher_transaction', $data);
    if ($id) {
      $uid = $this->session->userdata('user_id');
      $user_se_id = $this->session->userdata('session_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 2, $page_name[1], 'voucher_transaction', 'voucher_id', $id);
      return $id;
    }
  }

  //////////////////////////////////Cheque Return from occupier End/////////////////////////////


  ///////////////////////////////////Direct Occupier Deposit Start////////////////////////////////

  function add_direct_deposit_records()
  {  //in use

    $this->load->helpers('user');
    $from_date = get_fin_year_from_date();
    $to_date = get_fin_year_to_date();
    $this->load->helpers('menu');
    $company_code = get_company_code();
    $code_prifix = $company_code . "/SD/" . date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/";
    $this->load->model('accounts/Debit_note');
    $num = ($this->Debit_note->get_account_code_count($code_prifix, 'SD')) + 1;
    $digit = sprintf("%1$05d", $num);
    $AccountCode = $code_prifix . $digit;

    /// debit entry
    $ledger_id = $this->input->post('ledger_id');
    $occupier_id = $this->get_customer_id_using_accountid($ledger_id);
    $this->load->model('accounts/debit_note');
    $occ_ledger_id = $this->debit_note->get_customer_account_id_for_invoice($occupier_id);

    $account_id = $this->input->post('account_id');
    if ($account_id != '') {
      $account_id = $this->input->post('account_id');
    } else {
      $account_id = $this->input->post('account_id_cash');
    }


    $vdate = $this->input->post('v_date');
    $vtime = $this->input->post('vtime');

    /// Security deposit charges generated//////////////////
    $this->load->model('accounts/Debit_note');
    $security_account_id = $this->Debit_note->get_account_id_using_name('Security Deposit');
    // credit entry
    $data = array(
      'voucher_code' => '',
      'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
      'voucher_type' => '',
      'occupier_id' => $occupier_id,
      'account_id' => $security_account_id,
      'amount' => $this->input->post('amount'),
      'drcr_type' => 'cr',
      'narration' => 'Security Deposit',
      'collected_by' => $this->session->userdata('user_id'),
      'trans_type' => 'SDG',
      'recordCreatedBy' => $this->session->userdata('user_id')
    );
    $this->db->insert('voucher_transaction', $data);

    // debit to customer
    // debit entry
    $data = array(
      'voucher_code' => '',
      'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
      'voucher_type' => 'SDG',  /// SDG stands for security deposite generated
      'occupier_id' => $occupier_id,
      'account_id' => $occ_ledger_id,
      'amount' => $this->input->post('amount'),
      'drcr_type' => 'dr',
      'narration' => 'Security Deposit',
      'collected_by' => $this->session->userdata('user_id'),
      'trans_type' => 'SDG',
      'recordCreatedBy' => $this->session->userdata('user_id')
    );
    $this->db->insert('voucher_transaction', $data);

    /// Security deposit paid //////////////////
    /// credit entry  credit to customer and debit to Security Deposit account
    $data = array(
      'voucher_code' => $AccountCode,
      'voucher_type' => 'SD',  /// SD stands for Security Deposit
      'drcr_type' => 'cr',
      'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
      'amount' => $this->input->post('amount'),
      'receipt_type' => $this->input->post('payment_mode'),
      'cheque_no' => $this->input->post('chqno'),
      'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
      'cheque_clearing_date' => date('Y-m-d', strtotime($this->input->post('cheque_clearing_date'))),
      'narration' => $this->input->post('remark'),
      'occupier_id' => $occupier_id,
      'account_id' => $occ_ledger_id,
      'trans_type' => 'SD',
      'recordCreatedBy' => $this->session->userdata('user_id')
    );
    $this->db->insert('voucher_transaction', $data);
    $insert_id = $this->db->insert_id();

    // debit entry
    $data = array(
      'voucher_code' => $AccountCode,
      'voucher_type' => '',  /// SD = Security Deposit
      'drcr_type' => 'dr',
      'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
      'amount' => $this->input->post('amount'),
      'receipt_type' => $this->input->post('payment_mode'),
      'cheque_no' => $this->input->post('chqno'),
      'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
      'narration' => $this->input->post('remark'),
      'occupier_id' => $occupier_id,
      'account_id' => $account_id,
      'trans_type' => 'SD',
      'recordCreatedBy' => $this->session->userdata('user_id')
    );
    $this->db->insert('voucher_transaction', $data);
    $insert_id = $this->db->insert_id();
    if ($insert_id) {
      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 1, $page_name[1], 'voucher_transaction', 'voucher_id', $insert_id);
      return $insert_id;
    }
  }

  function direct_occupier_deposit_list($from, $to)
  {  //in use
    /*   $query = $this -> db -> query("select  * from (select v.*, account_name from voucher_transaction v,general_ledger l where v.account_id=l.account_id and voucher_type='SD' )as one left join (select account_name as cracc_name,voucher_code as cvoucher_code from voucher_transaction v,general_ledger l where v.account_id=l.account_id and voucher_type='SD')as two on(one.voucher_code=two.cvoucher_code)");
  */
    $from_date = date('Y-m-d', strtotime($from));
    $to_date = date('Y-m-d', strtotime($to));

    $query = $this->db->query("select v.*, account_name from voucher_transaction v,general_ledger l where v.account_id=l.account_id and voucher_type='SD' and date(v.voucher_date) between '$from_date' and '$to_date'");
    return $query->result();
  }

  function direct_occupier_deposit()
  {  //in use
    $id = $this->uri->segment(3);
    $query = $this->db->query("select * from (select v.*, account_name from voucher_transaction v,general_ledger l where v.account_id=l.account_id and drcr_type='cr' and  voucher_id='$id')as one left join
  (select account_name as cracc_name,voucher_code as cvoucher_code from voucher_transaction v,general_ledger l where v.account_id=l.account_id and drcr_type='dr')as two on(one.voucher_code=two.cvoucher_code);");
    //   $query = $this -> db -> query(" select  v.*, b.cust_code,b.occu_name from voucher_transaction v,bmwregistration b where v.occupier_id=b.occupier_id and voucher_id='$id' ");
    return $query->result();
  }

  function update_occupier_deposit()
  {  //in use
    $id = $this->input->post('voucher_id');
    $voucher_code = $this->input->post('receipt_no');
    $data = array(
      'voucher_date' => date('Y-m-d', strtotime($this->input->post('v_date'))),
      'amount' => $this->input->post('amount'),
      'receipt_type' => $this->input->post('payment_mode'),
      'cheque_no' => $this->input->post('chqno'),
      'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
      'narration' => $this->input->post('remark'),
    );
    $this->db->where('voucher_code', $voucher_code);
    $this->db->update('voucher_transaction', $data);
    if ($id) {
      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 2, $page_name[1], 'voucher_transaction', 'voucher_id', $id);
      return $id;
    }
  }

  ///////////////////////////////////Direct Occupier Deposit End////////////////////////////////

  /////////////////////////////////Cheque Return Of security deposit///////////////////////////

  function add_secu_deposit_cheque_return()
  {
    $this->load->helpers('user');
    $from_date = get_fin_year_from_date();
    $to_date = get_fin_year_to_date();
    $this->load->helpers('menu');
    $company_code = get_company_code();
    $code_prifix = $company_code . "/PSD/" . date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/";
    $this->load->model('accounts/Debit_note');
    $num = ($this->Debit_note->get_account_code_count($code_prifix, 'PSD')) + 1;
    $digit = sprintf("%1$05d", $num);
    $AccountCode = $code_prifix . $digit;

    /// debit entry
    $ledger_id = $this->input->post('ledger_id');
    $occupier_id = $this->get_customer_id_using_accountid($ledger_id);
    $account_id2 = $this->input->post('account_id');


    $vdate = $this->input->post('v_date');
    $vtime = $this->input->post('vtime');

    $data = array(
      'voucher_code' => $AccountCode,
      'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
      'voucher_type' => 'PSD',  /// PSD stands for Security Deposit Cheque Return
      'cheque_no' => $this->input->post('cheque_id'),
      'amount' => $this->input->post('amount'),
      'drcr_type' => 'dr',
      'receipt_type' => $this->input->post('payment_mode'),
      'narration' => $this->input->post('remark'),
      'occupier_id' => $occupier_id,
      'account_id' => $ledger_id,
      'trans_type' => 'PSD',
      'recordCreatedBy' => $this->session->userdata('user_id')
    );
    $this->db->insert('voucher_transaction', $data);
    $insert_id = $this->db->insert_id();

    // credit entry
    $data = array(
      'voucher_code' => $AccountCode,
      'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
      'voucher_type' => '',  /// PSD stands for Security Deposit Cheque Return
      'cheque_no' => $this->input->post('cheque_id'),
      'amount' => $this->input->post('amount'),
      'drcr_type' => 'cr',
      'receipt_type' => $this->input->post('payment_mode'),
      'narration' => $this->input->post('remark'),
      'occupier_id' => $occupier_id,
      'account_id' => $ledger_id,
      'trans_type' => 'PSD',
      'recordCreatedBy' => $this->session->userdata('user_id')
    );
    $this->db->insert('voucher_transaction', $data);
    $insert_id = $this->db->insert_id();
    if ($insert_id) {
      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 1, $page_name[1], 'voucher_transaction', 'voucher_id', $insert_id);
      return $insert_id;
    }
  }

  function cheque_return_secu_deposit_list($from, $to)
  {
    $from_date = date('Y-m-d', strtotime($from));
    $to_date = date('Y-m-d', strtotime($to));

    /*	$query=$this->db->query("select v.*, b.cust_code,b.occu_name from voucher_transaction v,bmwregistration b where v.occupier_id=b.occupier_id and voucher_type='PSD' group by voucher_code");
  */
    $query = $this->db->query("select v.*, b.cust_code,b.occu_name from voucher_transaction v,bmwregistration b where v.occupier_id=b.occupier_id and voucher_type='PSD' and date(v.voucher_date) between '$from_date' and '$to_date'");
    return $query->result();
  }

  function  cheque_return_secu_deposit_edit()
  {
    $id = $this->uri->segment(3);
    $query = $this->db->query("select v.*, b.cust_code,b.occu_name from voucher_transaction v,bmwregistration b where v.occupier_id=b.occupier_id and voucher_id='$id' ");
    return $query->result();
  }

  function update_secu_deposit_cheque_return()
  {
    $id = $this->input->post('voucher_id');
    $voucher_code = $this->input->post('receipt_no');
    $data = array(
      'voucher_date' => date('Y-m-d', strtotime($this->input->post('v_date'))),
      'amount' => $this->input->post('amount'),
      'receipt_type' => $this->input->post('payment_mode'),
      'narration' => $this->input->post('remark'),
    );
    $this->db->where('voucher_code', $voucher_code);
    $this->db->update('voucher_transaction', $data);
    if ($id) {
      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 2, $page_name[1], 'voucher_transaction', 'voucher_id', $id);
      return $id;
    }
  }
  ///////////////////////////////Cheque Return of security Deposit//////////////////////////


  ///////////////////////////////////////////Refund deposit Start//////////////////////////////////////


  function add_refund_deposit_record()  //in use
  {
    $this->load->helpers('user');
    $from_date = get_fin_year_from_date();
    $to_date = get_fin_year_to_date();
    $this->load->helpers('menu');
    $company_code = get_company_code();
    $code_prifix = $company_code . "/RSD/" . date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/";
    $this->load->model('accounts/Debit_note');
    $num = ($this->Debit_note->get_account_code_count($code_prifix, 'RSD')) + 1;
    $digit = sprintf("%1$05d", $num);
    $AccountCode = $code_prifix . $digit;

    /// debit entry
    $ledger_id = $this->input->post('ledger_id');
    $occupier_id = $this->get_customer_id_using_accountid($ledger_id);

    $account_id = $this->input->post('account_id');
    if ($account_id != '') {
      $account_id = $this->input->post('account_id');
    } else {
      $account_id = $this->input->post('account_id_cash');
    }


    $vdate = $this->input->post('v_date');
    $vtime = $this->input->post('vtime');

    $data = array(
      'voucher_code' => $AccountCode,
      'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
      'amount' => $this->input->post('amount'),
      'receipt_type' => $this->input->post('payment_mode'),
      'cheque_no' => $this->input->post('chqno'),
      'voucher_type' => 'RSD',
      'drcr_type' => 'dr',
      'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
      'narration' => $this->input->post('remark'),
      'occupier_id' => $occupier_id,
      'account_id' => $ledger_id,
      'trans_type' => 'RSD',
      'recordCreatedBy' => $this->session->userdata('user_id')
    );
    $this->db->insert('voucher_transaction', $data);
    $insert_id = $this->db->insert_id();

    /// credit entry
    $data = array(
      'voucher_code' => '',
      'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
      'amount' => $this->input->post('amount'),
      'receipt_type' => $this->input->post('payment_mode'),
      'cheque_no' => $this->input->post('chqno'),
      'voucher_type' => '',
      'drcr_type' => 'cr',
      'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
      'narration' => $this->input->post('remark'),
      'occupier_id' => $occupier_id,
      'account_id' => $account_id,
      'trans_type' => 'RSD',
      'recordCreatedBy' => $this->session->userdata('user_id')
    );

    $this->db->insert('voucher_transaction', $data);
    $insert_id = $this->db->insert_id();
    if ($insert_id) {
      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 1, $page_name[1], 'voucher_transaction', 'voucher_id', $insert_id);
      return $insert_id;
    }
  }

  function get_refund_records_list($from, $to) //in use
  {
    /*	$query = $this -> db -> query("select  * from (select v.*, account_name from voucher_transaction v,general_ledger l where v.account_id=l.account_id and voucher_type='RSD' )as one left join (select account_name as cracc_name,voucher_code as cvoucher_code from voucher_transaction v,general_ledger l where v.account_id=l.account_id and voucher_type='RSD')as two on(one.voucher_code=two.cvoucher_code) ");
  */
    $from_date = date('Y-m-d', strtotime($from));
    $to_date = date('Y-m-d', strtotime($to));
    $query = $this->db->query("select v.*, account_name from voucher_transaction v,general_ledger l where v.account_id=l.account_id and voucher_type='RSD' and date(v.voucher_date) between '$from_date' and '$to_date'");
    return $query->result();
  }

  function get_refund_records_edit() //in use
  {
    $id = $this->uri->segment(3);
    $query = $this->db->query("select * from (select v.*, account_name from voucher_transaction v,general_ledger l where v.account_id=l.account_id and drcr_type='dr' and  voucher_id='$id')as one left join  (select account_name as cracc_name,voucher_code as cvoucher_code from voucher_transaction v,general_ledger l where v.account_id=l.account_id and drcr_type='cr')as two on(one.voucher_code=two.cvoucher_code); ");
    return $query->result();
  }

  function update_refund_deposit_record() // in use
  {
    $id = $this->input->post('voucher_id');
    $voucher_code = $this->input->post('receipt_no');
    $data = array(
      'voucher_date' => date('Y-m-d', strtotime($this->input->post('v_date'))),
      'amount' => $this->input->post('amount'),
      'receipt_type' => $this->input->post('payment_mode'),
      'cheque_no' => $this->input->post('chqno'),
      'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
      'narration' => $this->input->post('remark'),

    );
    $this->db->where('voucher_code', $voucher_code);
    $this->db->update('voucher_transaction', $data);
    if ($id) {
      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 2, $page_name[1], 'voucher_transaction', 'voucher_id', $id);
      return $id;
    }
  }

  ///////////////////////////////////Refund Deposit End////////////////////////////////



  //////////////////////////////////////Debit Note Start/////////////////////////////

  function put_debit()
  {  //in use
    $this->load->helpers('user');
    $from_date = get_fin_year_from_date();
    $to_date = get_fin_year_to_date();
    $this->load->helpers('menu');
    $company_code = get_company_code();
    $code_prifix = $company_code . "/D/" . date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/";
    $this->load->model('accounts/Debit_note');
    $num = ($this->Debit_note->get_account_code_count($code_prifix, 'D')) + 1;
    $digit = sprintf("%1$05d", $num);
    $AccountCode = $code_prifix . $digit;

    /// debit entry
    $ledger_id = $this->input->post('ledger_id');
    $occupier_id = $this->get_customer_id_using_accountid($ledger_id);
    $account_id2 = $this->input->post('account_id');
    $vdate = $this->input->post('v_date');
    $vtime = $this->input->post('vtime');
    $data = array(
      'voucher_code' => $AccountCode,
      'voucher_type' => 'D', // D stands for Debit note
      'drcr_type' => 'dr',
      'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
      'amount' => $this->input->post('amount'),
      'narration' => $this->input->post('remark'),
      'occupier_id' => $occupier_id,
      'account_id' => $ledger_id,
      'trans_type' => 'D',
      'recordCreatedBy' => $this->session->userdata('user_id')
    );

    $this->db->insert('voucher_transaction', $data);
    $insert_id = $this->db->insert_id();

    /// credit entry
    $data = array(
      'voucher_code' => $AccountCode,
      'voucher_type' => '', // D stands for Debit note
      'drcr_type' => 'cr',
      'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
      'amount' => $this->input->post('amount'),
      'narration' => $this->input->post('remark'),
      'occupier_id' => $occupier_id,
      'account_id' => $this->input->post('credit_account'),
      'trans_type' => 'D',
      'recordCreatedBy' => $this->session->userdata('user_id')
    );

    $this->db->insert('voucher_transaction', $data);
    $insert_id = $this->db->insert_id();
    if ($insert_id) {
      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 1, $page_name[1], 'voucher_transaction', 'voucher_id', $insert_id);
      return $insert_id;
    }
  }

  function get_ledger_records_for_drcr()
  { // General ledger Accounts Name
    $query = $this->db->query("select gl.*, ag.group_name from general_ledger gl, account_group ag  where gl.group_no=ag.group_no and( group_name='Customers/Occupiers' or  group_name='Vendors/Suppliers') ");
    return $query->result();
  }

  function get_ledger_records_credit()
  { // For Credit Side
    //	$query=$this->db->query("select account_id,account_name from general_ledger g , account_group ag where ag.group_no=g.group_no and ag.group_name='Sales And Services'");
    $query = $this->db->query("select account_id,account_name from general_ledger g , account_group ag where ag.group_no=g.group_no and ag.group_name='Sales And Services' order by account_name");
    return $query->result();
  }
  function get_ledger_record_credit()  // for journal voucher 
  { // For Credit Side
    //	$query=$this->db->query("select account_id,account_name from general_ledger g , account_group ag where ag.group_no=g.group_no and ag.group_name='Sales And Services'");
    $query = $this->db->query("select g.*,ag.* from general_ledger g , account_group ag where ag.group_no=g.group_no and ag.group_no NOT IN (7, 8) order by group_name ");
    return $query->result();
  }
  function get_debit_note_records($from, $to)
  {  //in use
    /*  $query = $this -> db -> query("select v.*,account_name  from voucher_transaction v, general_ledger l where v.account_id=l.account_id and v.voucher_type='D' group by voucher_code;");
  */
    $from_date = date('Y-m-d', strtotime($from));
    $to_date = date('Y-m-d', strtotime($to));
    $query = $this->db->query("select v.*,account_name  from voucher_transaction v, general_ledger l where v.account_id=l.account_id and v.voucher_type='D' and date(v.voucher_date) between '$from_date' and '$to_date';");
    return $query->result();
  }

  function get_debit_note_records_by_id()
  {  //in use

    $id = $this->uri->segment(3);
    $query = $this->db->query("select * from (select v.*, account_name from voucher_transaction v,general_ledger l where v.account_id=l.account_id and drcr_type='dr' and  voucher_id='$id')as one left join
  (select account_name as cracc_name,voucher_code as cvoucher_code from voucher_transaction v,general_ledger l where v.account_id=l.account_id and drcr_type='cr')as two on(one.voucher_code=two.cvoucher_code);");
    //$query = $this -> db -> query("select v.*, account_name from voucher_transaction v,general_ledger l where v.account_id=l.account_id and voucher_id='$id' ");
    return $query->result();
  }

  function update_debit_note()
  {  //in use
    $id = $this->input->post('voucher_id');
    $voucher_code = $this->input->post('receipt_no');
    $data = array(

      'voucher_date' => date('Y-m-d', strtotime($this->input->post('v_date'))),
      'amount' => $this->input->post('amount'),
      //'receipt_type' => '',
      'narration' => $this->input->post('remark'),
    );
    $this->db->where('voucher_code', $voucher_code);
    $this->db->update('voucher_transaction', $data);
    if ($id) {
      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 2, $page_name[1], 'voucher_transaction', 'voucher_id', $id);
      return $id;
    }
  }

  //////////////////////////////////////Debit Note End//////////////////////////////////

  //////////////////////////////////////Credit Note Start/////////////////////////////////

  function put_credit()
  { //in use
    $this->load->helpers('user');
    $from_date = get_fin_year_from_date();
    $to_date = get_fin_year_to_date();
    $this->load->helpers('menu');
    $company_code = get_company_code();
    $code_prifix = $company_code . "/C/" . date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/";
    $this->load->model('accounts/Debit_note');
    $num = ($this->Debit_note->get_account_code_count($code_prifix, 'C')) + 1;
    $digit = sprintf("%1$05d", $num);
    $AccountCode = $code_prifix . $digit;

    /// debit entry
    $ledger_id = $this->input->post('ledger_id');
    $account_id2 = $this->input->post('account_id');
    $occupier_id = $this->get_customer_id_using_accountid($account_id2);
    $vdate = $this->input->post('v_date');
    $vtime = $this->input->post('vtime');


    $data = array(
      'voucher_code' => $AccountCode,
      'voucher_type' => 'C', // C stands for Debit note
      'drcr_type' => 'cr',
      'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
      'amount' => $this->input->post('amount'),
      'narration' => $this->input->post('remark'),
      'occupier_id' => $occupier_id,
      'account_id' => $account_id2,
      'trans_type' => 'C',
      'recordCreatedBy' => $this->session->userdata('user_id')
    );
    $this->db->insert('voucher_transaction', $data);
    $insert_id = $this->db->insert_id();

    /// credit entry
    $data = array(
      'voucher_code' => $AccountCode,
      'voucher_type' => '', // D stands for Debit note
      'drcr_type' => 'dr',
      'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
      'amount' => $this->input->post('amount'),
      'narration' => $this->input->post('remark'),
      'occupier_id' => $occupier_id,
      'account_id' => $ledger_id,
      'trans_type' => 'C',
      'recordCreatedBy' => $this->session->userdata('user_id')

    );
    $this->db->insert('voucher_transaction', $data);
    $insert_id = $this->db->insert_id();


    if ($this->input->post('camount') > 0) {
      $CGST_account_id = $this->get_account_id_using_name('Sales CGST');
      $data = array(
        'voucher_code' => $AccountCode,
        'voucher_type' => 'Credit CGST ', // C stands for credit note
        'drcr_type' => 'cr',
        'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
        'amount' => $this->input->post('camount'),
        'narration' => $this->input->post('remark'),
        'occupier_id' => $occupier_id,
        'account_id' => $account_id2,
        'trans_type' => 'Credit CGST',
        'recordCreatedBy' => $this->session->userdata('user_id')
      );
      $this->db->insert('voucher_transaction', $data);
      $insert_id = $this->db->insert_id();

      /// credit entry
      $data = array(
        'voucher_code' => $AccountCode,
        'voucher_type' => 'Credit CGST', // D stands for Debit note
        'drcr_type' => 'dr',
        'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
        'amount' => $this->input->post('camount'),
        'narration' => $this->input->post('remark'),
        'occupier_id' => $occupier_id,
        'account_id' => $CGST_account_id,
        'trans_type' => 'Credit CGST',
        'recordCreatedBy' => $this->session->userdata('user_id')

      );
      $this->db->insert('voucher_transaction', $data);
    }
    if ($this->input->post('samount') > 0) {
      $sGST_account_id = $this->get_account_id_using_name('Sales SGST');
      $data = array(
        'voucher_code' => $AccountCode,
        'voucher_type' => 'Credit SGST ', // C stands for credit note
        'drcr_type' => 'cr',
        'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
        'amount' => $this->input->post('samount'),
        'narration' => $this->input->post('remark'),
        'occupier_id' => $occupier_id,
        'account_id' => $account_id2,
        'trans_type' => 'Credit SGST',
        'recordCreatedBy' => $this->session->userdata('user_id')
      );
      $this->db->insert('voucher_transaction', $data);
      $insert_id = $this->db->insert_id();

      /// credit entry
      $data = array(
        'voucher_code' => $AccountCode,
        'voucher_type' => 'Credit SGST', // D stands for Debit note
        'drcr_type' => 'dr',
        'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
        'amount' => $this->input->post('samount'),
        'narration' => $this->input->post('remark'),
        'occupier_id' => $occupier_id,
        'account_id' => $sGST_account_id,
        'trans_type' => 'Credit SGST',
        'recordCreatedBy' => $this->session->userdata('user_id')

      );
      $this->db->insert('voucher_transaction', $data);
    }
    if ($insert_id) {
      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 1, $page_name[1], 'voucher_transaction', 'voucher_id', $insert_id);
      return $insert_id;
    }
  }

  function get_new_occu_list()
  {
    $query = $this->db->query("select b.occupier_id, n.amount, g.account_id from new_table n, bmwregistration b, general_ledger g where n.occuid=b.cust_code and b.occupier_id=g.customer_id");
    return $query->result();
  }

  function put_credit_temp1()
  { //in use
    $this->load->helpers('user');
    $from_date = get_fin_year_from_date();
    $to_date = get_fin_year_to_date();
    $this->load->helpers('menu');
    $company_code = get_company_code();
    $code_prifix = $company_code . "/C/" . date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/";


    $data['res1'] = $this->get_new_occu_list();
    print_r($data['res1']);

    foreach ($data['res1'] as $k) {
      $this->load->model('accounts/Debit_note');
      $num = ($this->Debit_note->get_account_code_count($code_prifix, 'C')) + 1;
      $digit = sprintf("%1$05d", $num);
      echo  $AccountCode = $code_prifix . $digit;

      /// debit entry
      $ledger_id = 39;
      $account_id2 = $k->account_id;
      $occupier_id = $k->occupier_id;
      $amount = $k->amount;
      //$occupier_id=$this->get_customer_id_using_accountid($account_id2);
      $vdate = date('Y-m-d');
      $vtime = date('h:i:s');


      $data = array(
        'voucher_code' => $AccountCode,
        'voucher_type' => 'C', // C stands for Debit note
        'drcr_type' => 'cr',
        'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
        'amount' => $amount,
        'narration' => 'Discount',
        'occupier_id' => $occupier_id,
        'account_id' => $account_id2,
        'trans_type' => 'C',
        //'recordCreatedBy'=>$this->session->userdata('user_id')
      );
      $this->db->insert('voucher_transaction', $data);
      $insert_id = $this->db->insert_id();

      /// credit entry
      $data = array(
        'voucher_code' => $AccountCode,
        'voucher_type' => '', // D stands for Debit note
        'drcr_type' => 'dr',
        'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
        'amount' => $amount,
        'narration' => 'Discount',
        'occupier_id' => $occupier_id,
        'account_id' => $ledger_id,
        'trans_type' => 'C',
        //'recordCreatedBy'=>$this->session->userdata('user_id')

      );
      $this->db->insert('voucher_transaction', $data);
      $insert_id = $this->db->insert_id();
    }
    return $insert_id;
  }


  function get_credit_note_records($from, $to)
  { //in use
    /*original
  *   $query = $this -> db -> query("select v.*,account_name  from voucher_transaction v, general_ledger l where v.account_id=l.account_id and v.voucher_type='C' group by voucher_code;");
  */

    //$query = $this -> db -> query("select v.*, b.cust_code,b.occu_name from voucher_transaction v,bmwregistration b where v.occupier_id=b.occupier_id  and v.voucher_type='C' group by voucher_code ");
    $from_date = date('Y-m-d', strtotime($from));
    $to_date = date('Y-m-d', strtotime($to));
    $query = $this->db->query("select v.*,account_name  from voucher_transaction v, general_ledger l where v.account_id=l.account_id and v.voucher_type='C' and date(v.voucher_date) between '$from_date' and '$to_date';");
    return $query->result();
  }

  function get_credit_note_records_by_id()
  { //in use
    $id = $this->uri->segment(3);
    $query = $this->db->query("select * from (select v.*, account_name from voucher_transaction v,general_ledger l where v.account_id=l.account_id and drcr_type='cr' and  voucher_id='$id')as one left join
  (select account_name as cracc_name,voucher_code as cvoucher_code from voucher_transaction v,general_ledger l where v.account_id=l.account_id and drcr_type='dr')as two on(one.voucher_code=two.cvoucher_code);");
    //	$query = $this -> db-> query("select  v.*, account_name from voucher_transaction v,general_ledger l where v.account_id=l.account_id and voucher_id='$id' ;");
    //$query = $this -> db -> query("select er v.*, b.cust_code,b.occu_name from voucher_transaction v,bmwregistration b where v.occupier_id=b.occupier_id and voucher_id=$id ");
    return $query->result();
  }

  function update_credit_note()
  { //in use
    $id = $this->input->post('voucher_id');
    $voucher_code = $this->input->post('receipt_no');
    $data = array(
      'voucher_date' => date('Y-m-d', strtotime($this->input->post('v_date'))),
      //'occupier_id' => $this -> input -> post('occupier_id'),
      'amount' => $this->input->post('amount'),
      //'receipt_type' => '',
      'narration' => $this->input->post('remark'),

    );
    $this->db->where('voucher_code', $voucher_code);
    $this->db->update('voucher_transaction', $data);
    if ($id) {
      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 2, $page_name[1], 'voucher_transaction', 'voucher_id', $id);
      return $id;
    }
  }

  ///////////////////////////////////////Credit note End////////////////////////////////////////

  ///////////////////////////////////////Payment Voucher Start////////////////////////////////////////

  function add_payment_records()
  {
    $this->load->helpers('user');
    $from_date = get_fin_year_from_date();
    $to_date = get_fin_year_to_date();
    $this->load->helpers('menu');
    $company_code = get_company_code();
    $code_prifix = $company_code . "/PAY/" . date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/";
    $this->load->model('accounts/Debit_note');
    $num = ($this->Debit_note->get_account_code_count($code_prifix, 'PAY')) + 1;
    $digit = sprintf("%1$05d", $num);
    $AccountCode = $code_prifix . $digit;

    /// debit entry
    $ledger_id = $this->input->post('ledger_id');
    $occupier_id = '';
    $account_id2 = $this->input->post('account_id');
    if ($account_id2 != '') {
      $account_id2 = $this->input->post('account_id');
    } else {
      $account_id2 = $this->input->post('account_id_cash');
    }
    $vdate = $this->input->post('v_date');
    $vtime = $this->input->post('vtime');

    $data = array(
      'voucher_code' => $AccountCode,
      'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
      'voucher_type' => 'PAY',  /// PAY stands for PAYMENT
      'amount' => $this->input->post('amount'),
      'drcr_type' => 'dr',
      'receipt_type' => $this->input->post('payment_mode'),
      'cheque_no' => $this->input->post('cheque_no'),
      'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
      'narration' => $this->input->post('remark'),
      'collected_by' => $this->input->post('users'),
      'account_id' => $ledger_id,
      'trans_type' => 'PAY',
      'recordCreatedBy' => $this->session->userdata('user_id')
    );
    $this->db->insert('voucher_transaction', $data);
    $insert_id = $this->db->insert_id();

    // credit entry
    $data = array(
      'voucher_code' => $AccountCode,
      'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
      'voucher_type' => '',  /// PAY stands for PAYMENT
      'amount' => $this->input->post('amount'),
      'drcr_type' => 'cr',
      'receipt_type' => $this->input->post('payment_mode'),
      'cheque_no' => $this->input->post('cheque_no'),
      'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
      'narration' => $this->input->post('remark'),
      'collected_by' => $this->input->post('users'),
      'account_id' => $account_id2,
      'trans_type' => 'PAY',
      'recordCreatedBy' => $this->session->userdata('user_id')
    );
    $this->db->insert('voucher_transaction', $data);
    $insert_id = $this->db->insert_id();
    if ($insert_id) {
      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 1, $page_name[1], 'voucher_transaction', 'voucher_id', $insert_id);
      return $insert_id;
    }
  }

  function payment_voucher_records_list($from, $to, $Vtype)
  {
    $from_date = date('Y-m-d', strtotime($from));
    $to_date = date('Y-m-d', strtotime($to));

    $query = $this->db->query("select v.*, gl. account_id,gl.supplier_id,gl.account_name from voucher_transaction v, general_ledger gl where v.account_id=gl.account_id and voucher_type='$Vtype' and date(v.voucher_date) between '$from_date' and '$to_date' group by voucher_code ");
    return $query->result();
  }

  function payment_voucher_records_edit()
  {
    $id = $this->uri->segment(3);
    $query = $this->db->query("select * from (select v.*, account_name from voucher_transaction v,general_ledger l where v.account_id=l.account_id and drcr_type='dr' and  voucher_id='$id')as one left join
  (select account_name as cracc_name,voucher_code as cvoucher_code from voucher_transaction v,general_ledger l where v.account_id=l.account_id and drcr_type='cr')as two on(one.voucher_code=two.cvoucher_code);");
    //	$query = $this ->db -> query("select v.*,gl.account_id,gl.supplier_id,gl.account_name from voucher_transaction v,general_ledger gl where v.account_id=gl.account_id and voucher_id='$id' and v.voucher_type='PAY' group by voucher_code ;");
    return $query->result();
  }

  function update_payment_records()
  { //in use
    $id = $this->input->post('voucher_id');
    $voucher_code = $this->input->post('receipt_no');
    $data = array(
      'voucher_date' => date('Y-m-d', strtotime($this->input->post('v_date'))),
      'amount' => $this->input->post('amount'),
      'narration' => $this->input->post('remark'),
    );
    $this->db->where('voucher_code', $voucher_code);
    $this->db->update('voucher_transaction', $data);
    if ($id) {
      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 2, $page_name[1], 'voucher_transaction', 'voucher_id', $id);
      return $id;
    }
  }

  function get_account_id_for_sundry_creditors()
  {
    //$query=$this->db->query("select account_id,account_name from account_group ag , general_ledger g where ag.group_no=g.group_no and group_name like '%Sundray creditors%';");
    $query = $this->db->query("select account_id,account_name from account_group ag , general_ledger g where ag.group_no=g.group_no and group_name = 'Vendors/Suppliers' order by account_name;");

    return $query->result();
  }

  ///////////////////////////////////////Payment Voucher End////////////////////////////////////////

  ///////////////////////////////////////Expence Voucher Start////////////////////////////////////////

  function add_expense_records()
  {
    $this->load->helpers('user');
    $from_date = get_fin_year_from_date();
    $to_date = get_fin_year_to_date();
    $this->load->helpers('menu');
    $company_code = get_company_code();
    $code_prifix = $company_code . "/EXP/" . date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/";
    $this->load->model('accounts/Debit_note');
    $num = ($this->Debit_note->get_account_code_count($code_prifix, 'PAY')) + 1;
    $digit = sprintf("%1$05d", $num);
    $AccountCode = $code_prifix . $digit;

    /// debit entry
    $ledger_id = $this->input->post('ledger_id');
    //$occupier_id=$this->get_customer_id_using_accountid($ledger_id);
    $occupier_id = '';
    $account_id2 = $this->input->post('account_id');
    if ($account_id2 != '') {
      $account_id2 = $this->input->post('account_id');
    } else {
      $account_id2 = $this->input->post('account_id_cash');
    }
    $vdate = $this->input->post('v_date');
    $vtime = $this->input->post('vtime');

    $data = array(
      'voucher_code' => $AccountCode,
      'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
      'voucher_type' => 'EXP',  /// EXP stands for expense
      'amount' => $this->input->post('amount'),
      'drcr_type' => 'dr',
      'receipt_type' => $this->input->post('payment_mode'),
      'cheque_no' => $this->input->post('cheque_no'),
      'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
      'narration' => $this->input->post('remark'),
      'collected_by' => $this->input->post('users'),
      'account_id' => $ledger_id,
      'trans_type' => 'EXP',
      'recordCreatedBy' => $this->session->userdata('user_id')
    );
    $this->db->insert('voucher_transaction', $data);
    $insert_id = $this->db->insert_id();

    // credit entry
    $data = array(
      'voucher_code' => $AccountCode,
      'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
      'voucher_type' => '',  /// EXP stands for expense
      'amount' => $this->input->post('amount'),
      'drcr_type' => 'cr',
      'receipt_type' => $this->input->post('payment_mode'),
      'cheque_no' => $this->input->post('cheque_no'),
      'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
      'narration' => $this->input->post('remark'),
      'collected_by' => $this->input->post('users'),
      'account_id' => $account_id2,
      'trans_type' => 'EXP',
      'recordCreatedBy' => $this->session->userdata('user_id')
    );
    $this->db->insert('voucher_transaction', $data);
    $insert_id = $this->db->insert_id();
    if ($insert_id) {
      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 1, $page_name[1], 'voucher_transaction', 'voucher_id', $insert_id);
      return $insert_id;
    }
  }

  function expense_voucher_records_list($from, $to)
  {
    $from_date = date('Y-m-d', strtotime($from));
    $to_date = date('Y-m-d', strtotime($to));

    $query = $this->db->query("select v.*, gl. account_id,gl.supplier_id,gl.account_name from voucher_transaction v, general_ledger gl where v.account_id=gl.account_id and voucher_type='EXP' and date(v.voucher_date) between '$from_date' and '$to_date' ;  ");
    return $query->result();
  }

  function expense_voucher_records_edit()
  {
    $id = $this->uri->segment(3);
    $query = $this->db->query("select * from (select v.*, account_name from voucher_transaction v,general_ledger l where v.account_id=l.account_id and drcr_type='dr' and  voucher_id='$id')as one left join
  (select account_name as cracc_name,voucher_code as cvoucher_code from voucher_transaction v,general_ledger l where v.account_id=l.account_id and drcr_type='cr')as two on(one.voucher_code=two.cvoucher_code);");

    return $query->result();
  }

  function update_expense_records()
  {   //in use
    $id = $this->input->post('voucher_id');
    $voucher_code = $this->input->post('receipt_no');
    $data = array(
      'voucher_date' => date('Y-m-d', strtotime($this->input->post('v_date'))),
      'amount' => $this->input->post('amount'),
      'narration' => $this->input->post('remark'),
    );
    $this->db->where('voucher_code', $voucher_code);
    $this->db->update('voucher_transaction', $data);
    if ($id) {
      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 2, $page_name[1], 'voucher_transaction', 'voucher_id', $id);
      return $id;
    }
  }

  function get_account_id_for_sundry_expense()
  {
    $query = $this->db->query("select account_id,account_name from account_group ag , general_ledger g where ag.group_no=g.group_no and group_name = 'Sundry Expense' order by account_name;");
    return $query->result();
  }

  function get_account_id_for_employee_expense()
  {
    $query = $this->db->query("select account_id, concat(FirstName,' ',LastName) as account_name from general_ledger g, users u where g.employee_id=u.user_id ");
    return $query->result();
  }
  ///////////////////////////////////////expence Voucher End////////////////////////////////////////

  ///////////////////////////////////Registration Receipt Start ///////////////////////////////////

  function add_registration_records() //in use
  {
    $this->load->helpers('user');
    $from_date = get_fin_year_from_date();
    $to_date = get_fin_year_to_date();
    $this->load->helpers('menu');
    $company_code = get_company_code();
    $code_prifix = $company_code . "/REG/" . date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/";
    $this->load->model('accounts/Debit_note');
    $num = ($this->Debit_note->get_account_code_count($code_prifix, 'REG')) + 1;
    $digit = sprintf("%1$05d", $num);
    $AccountCode = $code_prifix . $digit;

    /// debit entry
    $ledger_id = $this->input->post('ledger_id');
    $occupier_id = $this->get_customer_id_using_accountid($ledger_id);

    $account_id = $this->input->post('account_id');
    if ($account_id != '') {
      $account_id = $this->input->post('account_id');
    } else {
      $account_id = $this->input->post('account_id_cash');
    }
    $vdate = $this->input->post('v_date');
    $vtime = $this->input->post('vtime');

    $data = array(
      'voucher_code' => $AccountCode,
      'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
      'voucher_type' => 'REG',  /// REG stands for Registration Receipt
      'occupier_id' => $occupier_id,
      'account_id' => $ledger_id,
      'amount' => $this->input->post('amount'),
      'drcr_type' => 'cr',
      'receipt_type' => $this->input->post('payment_mode'),
      'cheque_no' => $this->input->post('cheque_no'),
      'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
      'narration' => $this->input->post('remark'),
      'trans_type' => 'REG',
      'recordCreatedBy' => $this->session->userdata('user_id')
    );
    $this->db->insert('voucher_transaction', $data);
    $insert_id = $this->db->insert_id();

    // credit entry
    $data = array(
      'voucher_code' => $AccountCode,
      'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
      'voucher_type' => '',  /// R stands for Receipt
      'occupier_id' => $occupier_id,
      'account_id' => $account_id,
      'amount' => $this->input->post('amount'),
      'drcr_type' => 'dr',
      'receipt_type' => $this->input->post('payment_mode'),
      'cheque_no' => $this->input->post('cheque_no'),
      'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
      'narration' => $this->input->post('remark'),
      'trans_type' => 'REG',
      'recordCreatedBy' => $this->session->userdata('user_id')

    );
    $this->db->insert('voucher_transaction', $data);
    $insert_id = $this->db->insert_id();
    if ($insert_id) {
      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 1, $page_name[1], 'voucher_transaction', 'voucher_id', $insert_id);
      return $insert_id;
    }
  }

  function registration_receipt_list()
  {  //in use
    $query = $this->db->query("select v.*,account_name  from voucher_transaction v, general_ledger l where v.account_id=l.account_id and v.voucher_type='REG' group by voucher_code");

    //      $query = $this -> db -> query(" select v.*, b.cust_code,b.occu_name from voucher_transaction v,bmwregistration b where v.occupier_id=b.occupier_id and v.voucher_type='REG' group by voucher_code");
    return $query->result();
  }

  function registration_receipt_edit()
  {  //in use
    $id = $this->uri->segment(3);
    $query = $this->db->query(" select * from (select v.*, account_name from voucher_transaction v,general_ledger l where v.account_id=l.account_id and drcr_type='cr' and  voucher_id='$id')as one left join
  (select account_name as cracc_name,voucher_code as cvoucher_code from voucher_transaction v,general_ledger l where v.account_id=l.account_id and drcr_type='dr')as two on(one.voucher_code=two.cvoucher_code); ");
    return $query->result();
  }

  function update_registration_records()
  {  //in use
    $id = $this->input->post('voucher_id');
    $voucher_code = $this->input->post('receipt_no');
    $data = array(
      'voucher_date' => date('Y-m-d', strtotime($this->input->post('v_date'))),
      'amount' => $this->input->post('amount'),
      'receipt_type' => $this->input->post('payment_mode'),
      'cheque_no' => $this->input->post('cheque_no'),
      'cheque_date' => date('Y-m-d', strtotime($this->input->post('cheque_date'))),
      'narration' => $this->input->post('remark'),

    );
    $this->db->where('voucher_code', $voucher_code);
    $this->db->update('voucher_transaction', $data);
    if ($id) {
      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 2, $page_name[1], 'voucher_transaction', 'voucher_id', $id);
      return $id;
    }
  }


  ///////////////////////////////////Registration Receipt End ///////////////////////////////////////

  ////////////////////////////////// Accounts Group Start ///////////////////////////////////
  function get_account_group_list()
  {
    //	$query = $this->db->query("select one.*, two.group_name as parent from (select * from account_group where parent_group!=0 order by group_code)as one left join (select * from account_group)as two on(one.parent_group=two.group_no) ");
    $query = $this->db->query("select  one.*, two.group_name as parent from (select * from account_group where parent_group!=0 order by group_code)as one left join (select * from account_group)as two on(one.parent_group=two.group_no) order by group_name;");
    return $query->result();
  }

  function get_account_group_list_by_id()
  {
    $g_no = $this->uri->segment('3');
    $query = $this->db->query("select  * from account_group where group_no='$g_no'");
    return $query->result();
  }

  function get_pandl_value($sno)
  {
    $query = $this->db->query("select pandl from account_group where group_no='$sno'");
    return $query->row('pandl');
  }

  function add_account_group_addition()
  {
    $parent_group = $this->input->post('p_group');
    $sno = $this->input->post('sec_in_account');
    $PandL = $this->get_pandl_value($sno);
    $account_grp = $this->input->post('ac_group');

    $flag = 0;
    $query = $this->db->query("select * from account_group where group_name = '$account_grp'");

    if ($query->num_rows() >= 1) {
      $flag = 1;
      return $flag;
    }

    if ($parent_group == 0) {
      $parent_group = $this->input->post('sec_in_account');
    } else {
      $parent_group = $this->input->post('p_group');
    }
    $data = array(
      'group_name' => $this->input->post('ac_group'),
      'pandl' => $PandL,
      'sno' => $sno,
      'parent_group' => $parent_group,
      'isdeleteable' => 'Y'
    );
    $this->db->insert('account_group', $data);
    $insert_id = $this->db->insert_id();
    if ($insert_id) {
      $num = $insert_id % 100000;
      $digit = sprintf("%1$08d", $num);
      $group_code = '' . $digit;
      $this->db->query("update account_group set group_code = '$group_code' where group_no = $insert_id");

      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 1, $page_name[1], 'account_group', 'group_no', $insert_id);
      return $flag;
    }
  }

  function update_account_group()
  {
    $parent_group = $this->input->post('p_group');
    $sno = $this->input->post('sec_in_account');
    $PandL = $this->get_pandl_value($sno);
    if ($parent_group == 0) {
      $parent_group = $this->input->post('sec_in_account');
    } else {
      $parent_group = $this->input->post('p_group');
    }
    $g_id = $this->input->post('ag_id');

    $data = array(
      'group_name' => $this->input->post('ac_group'),
      'pandl' => $PandL,
      'sno' => $sno,
      'parent_group' => $parent_group,
    );
    $this->db->where('group_no', $g_id);
    $this->db->update('account_group', $data);
    $insert_id = $g_id;
    if ($insert_id) {
      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 2, $page_name[1], 'account_group', 'group_no', $insert_id);
      return $insert_id;
    }
  }

  function get_account_group_parent()
  {
    $query = $this->db->query("select * from account_group where parent_group!=0 ");
    return $query->result();
  }

  function get_account_section()
  {
    $query = $this->db->query("select * from account_group where parent_group=0 ");
    return $query->result();
  }

  function get_acc_group_record($id)
  {
    $query = $this->db->query("select group_name from account_group where group_no='$id'");
    return $query->row('group_name');
  }


  function delete_group_record($id)
  {
    $group = "group_no :" . $this->get_acc_group_record($id);
    $this->db->where('group_no', $id);
    $res = $this->db->delete('account_group');
    if ($res) {
      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 3, $page_name[1], 'account_group', 'group_no', $id);

      return true;
    } else {
      return false;
    }
  }

  ///////////////////////////////// Accounts Group End //////////////////////////////////

  /*------------------------------ General ledger Starts -----------------------------*/
  function get_account_group()
  {
    //	$query = $this->db->query("select * from account_group where parent_group!=0");
    $query = $this->db->query(" select * from account_group where parent_group!=0 order by group_name asc;");
    return $query->result();
  }

  function get_general_ledger_list()
  { //general ledger list
    $query = $this->db->query("select a.*,g.group_name from general_ledger a,account_group g where a.group_no = g.group_no order by account_id ");
    return $query->result();
  }
  function get_ledger_list()
  {
    //$to_date=$this->input->post('to_date');
    //$from_date=$this->input->post('from_date');
    $query = $this->db->query("select * from ledger_master l,transactions_type t where t.trans_id=l.ledger_type ");
    return $query->result();
  }

  function get_general_ledger_list_by_id()
  { //general ledger for edit
    $gn_led = $this->uri->segment('3');
    $query = $this->db->query("select  * from general_ledger where account_id='$gn_led'");
    return $query->result();
  }

  function get_opening_balance_by_id()
  {
    $gn_led = $this->uri->segment('3');
    $query = $this->db->query("select * from  voucher_transaction t where t.account_id='$gn_led'");
    return $query->result();
  }

  function get_gl_code_count($group_no)
  {
    $query = $this->db->query("select count(*)+1 as tcount from general_ledger where group_no='$group_no' ");
    return $query->row('tcount');
  }

  function get_customer_record()
  { //in use
    $query = $this->db->query("select occupier_id,occu_name from bmwregistration");
    return $query->result();
  }

  function get_supplier_record()
  { // in use
    $query = $this->db->query("select supp_id,supp_name from supplier_data_entity");
    return $query->result();
  }

  function get_bank_records()
  { // in use
    $query = $this->db->query("select account_id,account_name from general_ledger where group_no=5 ");
    return $query->result();
  }

  function get_cash_records()
  { // in use
    $query = $this->db->query("select account_id,account_name from general_ledger where group_no=6 ");
    return $query->result();
  }

  function add_general_leadger()
  { //in use
    $account_type = $this->input->post('account_type');
    $ac_group = $this->input->post('ac_group');
    $gl_code = $this->get_gl_code_count($ac_group);

    if ($account_type == 'CUS') {

      $ac_name = $this->input->post('CUS');
      $acc = explode(',', $ac_name);
      $name = $acc[0];
      $id = $acc[1];
      $s_id = "";
    } else if ($account_type == 'SUPP') {
      $sp_name = $this->input->post('SUPP');
      $acc_sp = explode(',', $sp_name);
      $name = $acc_sp[0];
      $s_id = $acc_sp[1];
      $id = "";
    }
    if ($account_type == 'OTHER') {
      $name = $this->input->post('ac_name');
    }

    $flag = 0;
    $query = $this->db->query("select * from general_ledger where account_name = '$name'");

    if ($query->num_rows() >= 1) {
      $flag = 1;
      return $flag;
    }

    $data = array(
      'gl_code' => $gl_code,
      //	'acc_type_id' => $user_id,
      'customer_id' => $id,
      'supplier_id' => $s_id,
      'account_name' => $name,
      'group_no' => $ac_group,
      'opening_balance' => $this->input->post('opening_bal'),
      'opening_bal_type' => $this->input->post('dr_cr_type'),
      'isdeleteable' => 'Y'
    );
    $this->db->insert('general_ledger', $data);
    $insert_id = $this->db->insert_id();
    if ($insert_id) {

      $num = $insert_id % 100000;
      $yr = date('Y/m');
      $digit = sprintf("%1$06d", $num);
      $ledger_code = $yr . '/' . $digit;
      $this->db->query("update general_ledger set gl_code = '$ledger_code' where account_id = $insert_id");

      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 1, $page_name[1], 'general_ledger', 'account_id', $insert_id);
      return $flag;
    }
  }

  function update_general_ledger()
  {  //in use
    $account_id = $this->input->post('account_id');

    $data = array(
      'opening_balance' => $this->input->post('opening_bal'),
      'opening_bal_type' => $this->input->post('dr_cr_type'),

    );
    $this->db->where('account_id', $account_id);
    $this->db->update('general_ledger', $data);
    if ($account_id) {
      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 2, $page_name[1], 'general_ledger', 'account_id', $account_id);
      return $account_id;
    }
  }


  /*	function update_general_ledger_re() {
$ac_code=$this->input->post('ac_code');
$ledger_id=$this->input->post('ledger_id');

$data = array(
'account_name' => $this->input->post('ac_name'),
'group_no' => $this->input->post('ac_group'),
'isdeleteable' => 'Y'
);
$this->db->where('account_id',$ac_code);
$this->db->update('general_ledger', $data);
$insert_id = $ac_code;
if($insert_id) {
if($ledger_id!='') {

$data2 = array(
'amount' => $this->input->post('Opening_bal'),
'center_id' => $this->input->post('cost_center'),
'drcrtype'=> $this->input->post('dr_cr_type'),
);
$this->db->where('ledger_id',$ledger_id);
$this->db->update('voucher_transaction;', $data2);
}
else {
$data1 = array(
'ledger_date' => date('Y-m-d'),
'narration' => '',
'ledger_type' => 11,
'amount' => $this->input->post('Opening_bal')
);
$this->db->insert('ledger_master', $data1);
$insert_id2 = $this->db->insert_id();
$data2 = array(
'ledger_id' =>$insert_id2,
'account_id'=>$insert_id,
'amount' => $this->input->post('Opening_bal'),
'center_id' => $this->input->post('cost_center'),
'drcrtype'=> $this->input->post('dr_cr_type'),
);
$this->db->insert('voucher_transaction;', $data2);

$num=$insert_id % 100000;
$yr = date('Y/m');
$digit=sprintf("%1$06d",$num);
$ledger_code= $yr.'/'.$digit;
$this->db->query("update ledger_master set ledger_code = '$ledger_code' where ledger_id = $insert_id2");
}
$user_se_id=$this->session->userdata('session_id');
$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
$ci = get_instance();
$ci->load->helper('log');
$log_msg=add_log_entry($user_se_id,2,$page_name[1],'general_ledger','account_id',$insert_id);
return $insert_id;
}
}  */


  function delete_ledger($id)
  {
    $bag_details = "Bag Description:" . $this->get_bag_details($id);

    $this->db->where('account_id', $id);
    $this->db->delete('general_ledger');

    $user_se_id = $this->session->userdata('session_id');
    $uid = $this->session->userdata('user_id');
    $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
    $ci = get_instance();
    $ci->load->helper('log');
    $log_msg = add_log_entry($uid, 2, $page_name[1], 'general_ledger', 'account_id', $insert_id);
  }

  /*--------------------------- General leadger Ends ---------------------------------*/

  //for edit receipt direct
  function get_occupier_prev_bal_accounts()
  {
    $occupier_id = $this->input->post('data_id');
    $from_date = date("Y-m-d");
    $query = $this->db->query("select cust_code,SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS opening_sum , Case when
  opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END as opening from bmwregistration, ledger_transactions
  where bmwregistration.ledger_id = ledger_transactions.OccupierID and bmwregistration.occupier_id = '$occupier_id' and VoucherDate < '$from_date' ");
    $data = $query->row('opening,opening_sum');
    return $data;
  }
  function get_max_transaction_id()
  {
    $query = $this->db->query("Select MAX(trans_id) as max_trans_id from ledger_transactions");
    return $query->row('max_trans_id');
  }

  function get_max_transaction_id_voucher()
  {
    $query = $this->db->query("Select MAX(VoucherID) as max_voucher_id from voucher_type_master_data_entity");
    return $query->row('max_voucher_id');
  }


  function get_ledger_id($cust_code)
  {
    $query = $this->db->query("select ledger_id from bmwregistration where cust_code='$cust_code'");
    return $query->row('ledger_id');
  }

  function get_challan_number($from, $to)
  {
    $query = $this->db->query("select coalesce(max(challan_no),0)+1 as challan_no from transaction_master where tr_date between '$from' and '$to';");
    return $query->row('challan_no');
  }

  function add_denomation()
  {
    $from = $this->input->post('from');
    $challan = $this->input->post('challan_no');
    $t_cnt = $this->input->post('t_cnt');
    $t_amt = $this->input->post('t_amt');
    $f_cnt = $this->input->post('f_cnt');
    $f_amt = $this->input->post('f_amt');
    $h_cnt = $this->input->post('h_cnt');
    $h_amt = $this->input->post('h_amt');
    $fi_cnt = $this->input->post('fi_cnt');
    $fi_amt = $this->input->post('fi_amt');
    $tw_cnt = $this->input->post('tw_cnt');
    $tw_amt = $this->input->post('tw_amt');
    $ten_cnt = $this->input->post('ten_cnt');
    $ten_amt = $this->input->post('ten_amt');
    $five_cnt = $this->input->post('five_cnt');
    $five_amt = $this->input->post('five_amt');
    $two_cnt = $this->input->post('two_cnt');
    $two_amt = $this->input->post('two_amt');
    $one_cnt = $this->input->post('one_cnt');
    $one_amt = $this->input->post('one_amt');

    // coins

    $fivec_cnt = $this->input->post('fivec_cnt');
    $fivec_amt = $this->input->post('fivec_amt');
    $twoc_cnt = $this->input->post('twoc_cnt');
    $twoc_amt = $this->input->post('twoc_amt');
    $onec_cnt = $this->input->post('onec_cnt');
    $onec_amt = $this->input->post('onec_amt');
    $paise_cnt = $this->input->post('paise_cnt');
    $paise_amt = $this->input->post('paise_amt');

    // total

    $cash_total = $this->input->post('cash_total');
    $cheque_total = $this->input->post('cheque_total');

    $total = $this->input->post('net_total');

    $data = array('tr_date' => $from, 'challan_no' => $challan, 'cash_amount' => $cash_total, 'cheque_amount' => $cheque_total, 'total' => $total);

    $this->db->insert('transaction_master', $data);
    $insert_id = $this->db->insert_id();

    // Notes

    $data = array('tm_id' => $insert_id, 'type' => 'N', 'denomations' => '1000', 'deno_count' => $t_cnt, 'amount' => $t_amt);
    $this->db->insert('transaction_header', $data);

    $data = array('tm_id' => $insert_id, 'type' => 'N', 'denomations' => '500', 'deno_count' => $f_cnt, 'amount' => $f_amt);
    $this->db->insert('transaction_header', $data);

    $data = array('tm_id' => $insert_id, 'type' => 'N', 'denomations' => '100', 'deno_count' => $h_cnt, 'amount' => $h_amt);
    $this->db->insert('transaction_header', $data);

    $data = array('tm_id' => $insert_id, 'type' => 'N', 'denomations' => '50', 'deno_count' => $fi_cnt, 'amount' => $fi_amt);
    $this->db->insert('transaction_header', $data);

    $data = array('tm_id' => $insert_id, 'type' => 'N', 'denomations' => '20', 'deno_count' => $tw_cnt, 'amount' => $tw_amt);
    $this->db->insert('transaction_header', $data);

    $data = array('tm_id' => $insert_id, 'type' => 'N', 'denomations' => '10', 'deno_count' => $ten_cnt, 'amount' => $ten_amt);
    $this->db->insert('transaction_header', $data);

    $data = array('tm_id' => $insert_id, 'type' => 'N', 'denomations' => '5', 'deno_count' => $five_cnt, 'amount' => $five_amt);
    $this->db->insert('transaction_header', $data);

    $data = array('tm_id' => $insert_id, 'type' => 'N', 'denomations' => '2', 'deno_count' => $two_cnt, 'amount' => $two_amt);
    $this->db->insert('transaction_header', $data);

    $data = array('tm_id' => $insert_id, 'type' => 'N', 'denomations' => '1', 'deno_count' => $one_cnt, 'amount' => $one_amt);
    $this->db->insert('transaction_header', $data);

    //coins

    $data = array('tm_id' => $insert_id, 'type' => 'C', 'denomations' => '5', 'deno_count' => $fivec_cnt, 'amount' => $fivec_amt);
    $this->db->insert('transaction_header', $data);

    $data = array('tm_id' => $insert_id, 'type' => 'C', 'denomations' => '2', 'deno_count' => $twoc_cnt, 'amount' => $twoc_amt);
    $this->db->insert('transaction_header', $data);

    $data = array('tm_id' => $insert_id, 'type' => 'C', 'denomations' => '1', 'deno_count' => $onec_cnt, 'amount' => $onec_amt);
    $this->db->insert('transaction_header', $data);

    $data = array('tm_id' => $insert_id, 'type' => 'C', 'denomations' => '0.50', 'deno_count' => $paise_cnt, 'amount' => $paise_amt);
    $this->db->insert('transaction_header', $data);

    return $insert_id;
  }



  function get_all_trans_records()
  {
    $query = $this->db->query("select tm_id,tr_date,total from transaction_master where isdelete='NO';");
    return $query->result();
  }

  function get_selected_transactions($id)
  {
    $query = $this->db->query("select tm.tm_id,denomations,deno_count,type,amount,tr_date,challan_no,cash_amount,cheque_amount,total
  from transaction_header th, transaction_master tm where tm.tm_id=th.tm_id and tm.tm_id='$id' and isdelete='NO' ;");
    return $query->result();
  }

  function delete_denomations_records($id)
  {
    $query = $this->db->query("update transaction_master set isdelete='Yes' where tm_id='$id'");
    if ($query)
      return true;
    else
      return false;
  }

  function get_occupier_invoice_records($id)
  {
    $query = $this->db->query("select invoiceid,invoicecode,date(fromdate) as fromdate,date(todate) as todate,date(invoicedate) as invoicedate,grandtotal from invoice_master where CustomerID='$id'order by invoicedate desc limit 10;");
    return $query->result();
  }

  function get_invoice_amount_records($id)
  {
    $query = $this->db->query("select invoiceid,invoicecode,date(fromdate) as fromdate,date(todate) as todate,date(invoicedate) as invoicedate,grandtotal from invoice_master where invoiceid='$id';");
    return $query->result();
  }


  function get_receipt_details($id)
  {
    $query = $this->db->query("select v.*, cust_code, occu_name, occu_mobile,occu_mobile1, occu_email, occu_email1, occu_add1, occu_add2, occu_add3, occu_add4, occu_pin,receipt_type,cheque_no, cheque_date from bmwregistration r, voucher_transaction v where v.occupier_id=r.occupier_id and voucher_type='R' and voucher_id='$id'");
    return $query->result();
  }

  function payment_receipt_records()
  {  //in use
    $id = $this->uri->segment(3);
    $query = $this->db->query("select v.*, s.* from voucher_transaction v, general_ledger g, supplier_data_entity s where v.account_id=g.account_id and g.supplier_id=s.supp_id and v.voucher_id=$id");
    return $query->result();
  }


  function add_account_transfer_data()
  {
    $this->load->helpers('user');
    $from_date = get_fin_year_from_date();
    $to_date = get_fin_year_to_date();
    $this->load->helpers('menu');
    $company_code = get_company_code();
    $code_prifix = $company_code . "/ATA/" . date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/";
    $this->load->model('accounts/Debit_note');
    $num = ($this->Debit_note->get_account_code_count($code_prifix, 'ATA')) + 1;
    $digit = sprintf("%1$05d", $num);
    $AccountCode = $code_prifix . $digit;

    $vdate = $this->input->post('v_date');
    $vtime = $this->input->post('vtime');
    $from_account = $this->input->post('fromAccount');
    $to_account = $this->input->post('toAccount');
    if ($this->input->post('amount') > 0) {
      $data = array(
        'voucher_code' => $AccountCode,
        'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
        'voucher_type' => 'ATA',  /// PAY stands for PAYMENT
        'amount' => $this->input->post('amount'),
        'drcr_type' => 'cr',
        'narration' => $this->input->post('remark'),
        'account_id' => $from_account,
        'collected_by' => $this->input->post('users'),
        'trans_type' => 'ATA',
        'recordCreatedBy' => $this->session->userdata('user_id')
      );
      $this->db->insert('voucher_transaction', $data);
      $insert_id = $this->db->insert_id();

      // credit entry
      $data = array(
        'voucher_code' => $AccountCode,
        'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
        'voucher_type' => 'ATA',  /// PAY stands for PAYMENT
        'amount' => $this->input->post('amount'),
        'drcr_type' => 'dr',
        'narration' => $this->input->post('remark'),
        'account_id' => $to_account,
        'collected_by' => $this->input->post('users'),
        'trans_type' => 'ATA',
        'recordCreatedBy' => $this->session->userdata('user_id')
      );
      $this->db->insert('voucher_transaction', $data);
      $insert_id = $this->db->insert_id();
      if ($insert_id) {
        $user_se_id = $this->session->userdata('session_id');
        $uid = $this->session->userdata('user_id');
        $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
        $ci = get_instance();
        $ci->load->helper('log');
        $log_msg = add_log_entry($uid, 1, $page_name[1], 'voucher_transaction', 'voucher_id', $insert_id);
        return $insert_id;
      }
    }
    return '';
  }

  function get_direct_receipt($from, $to, $division_id, $user)
  {

    $corpoation = $this->session->userdata('corporation');
    // $user = $this->input->post('user_name');
    // $division_id = $this->input->post('division_id');

    $from_date = date('Y-m-d', strtotime($from));
    $to_date = date('Y-m-d', strtotime($to));
    $to_date = $to_date . " 23:59:59";


    $userCondition = '';
    $divisionCondition = "";

    if ($corpoation == 0)
      $corpoation = "";
    else
      $corpoation = "and r.occu_area in($corpoation)";

    if ($user != '')
      $userCondition = " and userid ='$user' ";

    if ($division_id != "")
      $divisionCondition = " and r.occu_division='$division_id' ";

    $query = $this->db->query("select r.occupier_id as occu_id, d.occupier_id, r.occu_name, r.cust_code, d.payment, d.payment_type, d.chqnumber, d.chqdate, d.bank, d.recordtime, d.userid, d.updatetime, d.sno from direct_receipt d, invoice_master i, bmwregistration r where d.occupier_id=i.invoiceid and i.occupier_id=r.occupier_id and d.status=0 and d.recordtime between '$from_date' and '$to_date'  $userCondition $corpoation $divisionCondition order by d.occupier_id desc,d.updatetime desc");
    return $query->result();
  }

  function get_occupier_id_using_invoice_id($inv_id)
  {
    $query = $this->db->query("select occupier_id from invoice_master where InvoiceID = $inv_id ");
    return $query->row('occupier_id');
  }

  function get_ledger_id_using_occu_id($occupier_id)
  {
    $query = $this->db->query("select ledger_id  from bmwregistration where occupier_id = $occupier_id ");
    return $query->row('ledger_id');
  }

  function add_direct_receipt_data()
  {
    $inv_id = $this->input->post('invoice_id');
    $receipt = $this->input->post('receipt_type');
    $sno = $this->input->post('sno');
    $receipt_type = '';
    $chq_no = '';
    $chq_date = '';
    $account = '';
    ///

    $this->load->helpers('user');
    $from_date = get_fin_year_from_date();
    $to_date = get_fin_year_to_date();
    $this->load->helpers('menu');
    $company_code = get_company_code();
    $code_prifix = $company_code . "/R/" . date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/";
    $this->load->model('accounts/Debit_note');
    $num = ($this->Debit_note->get_account_code_count($code_prifix, 'R')) + 1;
    $digit = sprintf("%1$05d", $num);
    $AccountCode = $code_prifix . $digit;

    if ($this->input->post('receipt_type') == 'cash') {
      $account = 3;
    } else {
      $account = 4;
    }

    ////
    if ($receipt == 0) {
      $receipt_type = 'Cheque';
      $chq_no = $this->input->post('chequeno');
      $chq_date = date('Y-m-d', strtotime($this->input->post('chequedate')));
      $chq_clearance_date = date('Y-m-d', strtotime($this->input->post('cheque_clearance_date')));
    } else {
      $receipt_type = 'Cash';
      $chq_clearance_date = "";
    }


    $occupier_id = $this->input->post('occu_id');
    $occ_ledger_id = $this->get_customer_account_id($occupier_id);

    // $this->load->model('accounts/debit_note');
    //$occ_ledger_id = $this->debit_note->get_customer_account_id_for_invoice($occupier_id);

    //credit entry
    $data = array(
      'voucher_code' => $AccountCode,
      'voucher_date' => date('Y-m-d H:i:s', strtotime($this->input->post('collectiondatetime'))),
      'amount' => $this->input->post('amount'),
      'collected_by' => $this->input->post('userid'),
      'receipt_type'  => $receipt_type,
      'cheque_no' => $chq_no,
      'cheque_date' => $chq_date,
      'narration' => $this->input->post('remark'),
      'drcr_type' => 'cr',
      'account_id' => $occ_ledger_id,
      'occupier_id ' => $occupier_id,
      'trans_type' => 'R',
      'voucher_type' => 'R',  /// R stands for Receipt
      'cheque_clearing_date' => $chq_clearance_date,
      'recordCreatedBy' => $this->session->userdata('user_id')
    );
    $this->db->insert('voucher_transaction', $data);
    $insert_id = $this->db->insert_id();

    // debit entry
    $data = array(
      'voucher_code' => $AccountCode,
      'voucher_date' => date('Y-m-d H:i:s', strtotime($this->input->post('collectiondatetime'))),
      'amount' => $this->input->post('amount'),
      'collected_by' => $this->input->post('userid'),
      'receipt_type'  => $receipt_type,
      'cheque_no' => $chq_no,
      'cheque_date' => $chq_date,
      'narration' => $this->input->post('remark'),
      'drcr_type' => 'dr',
      'account_id' => $account,
      'occupier_id ' => $occupier_id,
      'trans_type' => 'R',
      'voucher_type' => '',  /// R stands for Receipt
      'cheque_clearing_date' => $chq_clearance_date,
      'recordCreatedBy' => $this->session->userdata('user_id')
    );
    $this->db->insert('voucher_transaction', $data);
    $insert_id = $this->db->insert_id();

    $query = $this->db->query(" update direct_receipt set status=1 where occupier_id ='$inv_id' and sno='$sno' ");

    if ($insert_id) {
      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 1, $page_name[1], 'voucher_transaction', 'voucher_id', $insert_id);
      return $insert_id;
    }
  }

  function delete_direct_receipt_data($id)
  {
    $inv_id = $id;
    $query = $this->db->query("update direct_receipt set status=2 where occupier_id='$inv_id' ");
    //return $query->result();

    if ($query)
      return true;
    else
      return FALSE;
  }


  function get_username($uid)
  {
    $query = $this->db->query("select user_name from users where user_id ='$uid' ");
    return $query->row('user_name');
  }


  function get_expenses_records($uid)
  {
    $user = $this->get_username($uid);
    if ($uid == '')
      $condition = "";
    else
      $condition = "and userid='$user'";

    $from = date('Y-m-d', strtotime($this->input->post('from')));
    $to = date('Y-m-d', strtotime($this->input->post('to')));

    $query = $this->db->query(" select * from direct_expense where trans_date between '$from' and '$to' and cancel=0 and status=0 $condition order by trans_date ");
    return $query->result();
  }

  function delete_inward_barcode_data($sno, $id, $machine, $collection)
  {
    $sno = $sno;

    $barcode = $id;
    $cdate = date('Y-m-d', strtotime($collection));

    $query3 = $this->db->query("delete from direct_inward where sno='$sno' and barcode='$barcode' and machine_id='$machine' and collectiondate='$cdate' ");
    $query4 = $this->db->query("delete from daily_waste_collection where CreatedByID='$sno' and Barcode='$barcode' and machineno='$machine' and CollectionDate='$cdate' ");

    return true;
  }


  function add_dir_expenses_data()
  {
    $inv_id = $this->input->post('invoice_id');
    $receipt = $this->input->post('receipt_type');
    $sno = $this->input->post('sno');
    $receipt_type = '';
    $chq_no = '';
    $chq_date = '';
    $account = '';

    $this->load->helpers('user');
    $from_date = get_fin_year_from_date();
    $to_date = get_fin_year_to_date();
    $this->load->helpers('menu');
    $company_code = get_company_code();
    $code_prifix = $company_code . "/EMP/" . date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/";

    $this->load->model('accounts/Debit_note');
    $num = ($this->Debit_note->get_account_code_count($code_prifix, 'EMPEXP')) + 1;
    $digit = sprintf("%1$05d", $num);
    $AccountCode = $code_prifix . $digit;
    $emp_ledger_id = $this->get_employee_account_id($this->input->post('userid'));

    //credit entry
    $data = array(
      'voucher_code' => $AccountCode,
      'voucher_date' => $this->input->post('trans_date'),
      'amount' => $this->input->post('amount'),
      'collected_by' => $this->input->post('userid'),
      'narration' => $this->input->post('narration'),
      'drcr_type' => 'cr',
      'account_id' => $emp_ledger_id,
      'trans_type' => 'EXP',
      'voucher_type' => 'EMPEXP',
      'recordCreatedBy' => $this->session->userdata('user_id')
    );
    $this->db->insert('voucher_transaction', $data);
    $insert_id = $this->db->insert_id();


    // debit entry
    $data = array(
      'voucher_code' => $AccountCode,
      'voucher_date' => $this->input->post('trans_date'),
      'amount' => $this->input->post('amount'),
      'collected_by' => $this->input->post('userid'),
      'receipt_type'  => $receipt_type,
      'narration' => $this->input->post('narration'),
      'drcr_type' => 'dr',
      'account_id' => '2638',
      'trans_type' => 'EXP',
      'voucher_type' => 'EMPEXP',
      'recordCreatedBy' => $this->session->userdata('user_id')
    );
    $this->db->insert('voucher_transaction', $data);
    $insert_id = $this->db->insert_id();

    $query = $this->db->query(" update direct_expense set status=1 where sno='$sno' ");

    if ($insert_id) {
      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 1, $page_name[1], 'voucher_transaction', 'voucher_id', $insert_id);
      return $insert_id;
    }
  }

  //Employee Advance voucher_id
  function add_employee_adv_data()
  {
    $this->load->helpers('user');
    $from_date = get_fin_year_from_date();
    $to_date = get_fin_year_to_date();
    $this->load->helpers('menu');
    $company_code = get_company_code();
    $code_prifix = $company_code . "/PAY/" . date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/";
    $this->load->model('accounts/Debit_note');
    $num = ($this->Debit_note->get_account_code_count($code_prifix, 'EMPPAY')) + 1;
    $digit = sprintf("%1$05d", $num);
    $AccountCode = $code_prifix . $digit;

    /// debit entry
    $ledger_id = $this->input->post('ledger_id');
    $occupier_id = '';
    $account_id2 = $this->input->post('account_id');

    if ($account_id2 != '') {
      $account_id2 = $this->input->post('account_id');
    } else {
      $account_id2 = $this->input->post('account_id_cash');
    }

    if ($this->input->post('payment_mode') == 'cheque') {
      $cheque_no = $this->input->post('cheque_no');
      $cheque_date = date('Y-m-d', strtotime($this->input->post('cheque_date')));
    } else {
      $cheque_no = '';
      $cheque_date = '';
    }

    $vdate = $this->input->post('v_date');

    $data = array(
      'voucher_code' => $AccountCode,
      'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate")),
      'voucher_type' => 'EMPPAY',  /// EXP stands for expense
      'amount' => $this->input->post('amount'),
      'drcr_type' => 'dr',
      'receipt_type' => $this->input->post('payment_mode'),
      'cheque_no' => $cheque_no,
      'cheque_date' => $cheque_date,
      'narration' => $this->input->post('remark'),
      'collected_by' => $this->input->post('users'),
      'account_id' => $ledger_id,
      'trans_type' => 'EXP',
      'recordCreatedBy' => $this->session->userdata('user_id')
    );
    $this->db->insert('voucher_transaction', $data);
    $insert_id = $this->db->insert_id();

    // credit entry
    $data = array(
      'voucher_code' => $AccountCode,
      'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate")),
      'amount' => $this->input->post('amount'),
      'drcr_type' => 'cr',
      'receipt_type' => $this->input->post('payment_mode'),
      'cheque_no' => $cheque_no,
      'cheque_date' => $cheque_date,
      'narration' => $this->input->post('remark'),
      'collected_by' => $this->input->post('users'),
      'account_id' => $account_id2,
      'trans_type' => 'EXP',
      'recordCreatedBy' => $this->session->userdata('user_id')
    );
    $this->db->insert('voucher_transaction', $data);
    $insert_id = $this->db->insert_id();

    if ($insert_id) {
      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 1, $page_name[1], 'voucher_transaction', 'voucher_id', $insert_id);
      return $insert_id;
    }
  }

  function tax_invoice_list($from_date, $to_date) //used RECEIPT FROM OCCUPIER (tax / proforma)
  {
    // $to_date=$this->input->post('to_date');
    // $from_date=$this->input->post('from_date');

    $query = $this->db->query("select invoiceid,invoicecode,date(InvoiceDate) as InvoiceDate ,grandtotal from invoice_master where date(InvoiceDate) between '$from_date' and '$to_date' order by InvoiceDate desc ");

    return $query->result();
  }

  function profoma_invoice_list($from_date, $to_date) //used RECEIPT FROM OCCUPIER (tax / proforma)
  {
    $query = $this->db->query("select InvoiceID,InvoiceCode,date(InvoiceDate) as InvoiceDate ,GrandTotal from proforma_invoice_master where date(InvoiceDate) between '$from_date' and '$to_date' order by InvoiceDate desc ");
    return $query->result();
  }

  function invoice_list($id, $from_date, $to_date, $ledger_id) //used RECEIPT FROM OCCUPIER (tax / proforma)
  {
    // $ledger_id =$this->input->post('ledger_id');

    if ($id == 1) {
      // $query = $this->db->query("select InvoiceID,InvoiceCode,date(InvoiceDate) as InvoiceDate ,GrandTotal from invoice_master where date(InvoiceDate) between '$from_date' and '$to_date' order by InvoiceDate desc ");
      // $query = $this->db->query("select InvoiceID,InvoiceCode,date(InvoiceDate) as InvoiceDate ,GrandTotal,gl.account_id,gl.account_name from invoice_master im,general_ledger gl where im.occupier_id=gl.customer_id and date(InvoiceDate) between '$from_date' and '$to_date' and gl.account_id='$ledger_id' and IsCancelled=0 order by im.InvoiceDate desc ");
      $query = $this->db->query("select InvoiceID,InvoiceCode,date(InvoiceDate) as InvoiceDate, fromdate, todate ,GrandTotal,gl.account_id,gl.account_name from invoice_master im,general_ledger gl where im.occupier_id=gl.customer_id and gl.account_id='$ledger_id' and IsCancelled=0 and receipt_id =0 order by im.InvoiceDate desc ");
    } elseif ($id == 0) {
      // $query = $this->db->query("select InvoiceID,InvoiceCode,date(InvoiceDate) as InvoiceDate ,GrandTotal from proforma_invoice_master where date(InvoiceDate) between '$from_date' and '$to_date' order by InvoiceDate desc ");
      // $query = $this->db->query("select InvoiceID,InvoiceCode,date(InvoiceDate) as InvoiceDate ,GrandTotal,gl.account_id,gl.account_name from proforma_invoice_master pm,general_ledger gl where pm.occupier_id=gl.customer_id and date(InvoiceDate) between '$from_date' and '$to_date' and gl.account_id='$ledger_id' and pm.IsCancelled=0 and pm.accepted=0 order by pm.InvoiceDate desc ");
      $query = $this->db->query("select InvoiceID,InvoiceCode,date(InvoiceDate) as InvoiceDate, fromdate, todate ,GrandTotal,gl.account_id,gl.account_name from proforma_invoice_master pm,general_ledger gl where pm.occupier_id=gl.customer_id and gl.account_id='$ledger_id' and pm.IsCancelled=0 and pm.accepted=0 order by pm.InvoiceDate  ");
    }
    return $query->result();
  }


  function taxinvoice_record() //used RECEIPT FROM OCCUPIER (tax / proforma)
  {
    $invoice_type = $this->input->post('invoice');

    if ($invoice_type == '1') {
      $query = $this->db->query("SELECT im.InvoiceID, im.InvoiceCode, im.InvoiceDate, im.GrandTotal,im.receipt_id,vt.voucher_id FROM invoice_master im, voucher_transaction vt where im.receipt_id = vt.voucher_id and im.receipt_id='533275'");
    } else if ($invoice_type == '0') {
      $query = $this->db->query("select pm.InvoiceID,pm.InvoiceCode,pm.InvoiceDate,pm.GrandTotal,pm.receipt_id,vt.voucher_id from proforma_invoice_master pm, voucher_transaction vt where 
      pm.receipt_id = vt.voucher_id and pm.receipt_id='533273'");
    }


    return $query->result();
  }

  function profomainvoice_record() //used RECEIPT FROM OCCUPIER (tax / proforma)
  {
    $query = $this->db->query("select * from proforma_invoice_master limit 1");
    return $query->result();
  }

  function remove_invoice_from_receipt($type, $code)
  {
    $inv_type = $type;
    $inv_code = $code;


    if ($inv_type == 0) {
      $query = $this->db->query("update proforma_invoice_master set receipt_id=0 ,accepted=0 where InvoiceCode='$inv_code' ");
    }

    if ($inv_type == 1) {
      $query = $this->db->query("update invoice_master set receipt_id=0 where InvoiceCode='$inv_code' ");
    }
    return true;
    //  return $query->result();

    // if ($query)
    //   return true;
    // else
    //   return FALSE;
  }

  //////////////////////////////////////journal voucher Start/////////////////////////////////

  function add_journal_voucher()
  { //in use

    $this->load->helpers('user');
    $from_date = get_fin_year_from_date();
    $to_date = get_fin_year_to_date();
    $this->load->helpers('menu');
    $company_code = get_company_code();
    $code_prifix = $company_code . "/J/" . date('y', strtotime($from_date)) . "-" . date('y', strtotime($to_date)) . "/";
    $this->load->model('accounts/Debit_note');
    $num = ($this->Debit_note->get_account_code_count($code_prifix, 'J')) + 1;
    $digit = sprintf("%1$05d", $num);
    $AccountCode = $code_prifix . $digit;
    /// debit entry
    // $ledger_id = $this->input->post('ledger_id');
    // $account_id2 = $this->input->post('account_id');
    // $occupier_id = $this->get_customer_id_using_accountid($account_id2);
    $voucher_type = '';
    $occupier_id = NULL;
    $vdate = $this->input->post('v_date');
    $vtime = $this->input->post('vtime');
    $ledger_id   = $this->input->post('ledger_id');
    $account_id2 = $this->input->post('account_id');

    
    $exists = $this->db->query(" select * from general_ledger where account_id = '$ledger_id' and group_no = 8");
    if ($exists->num_rows() > 0) {
        $occupier_id = $this->get_customer_id_using_accountid($ledger_id);
        $voucher_type = 'J';
    } else {
      $exists2 = $this->db->query(" select * from general_ledger where account_id = '$account_id2' and group_no = 8");
        
        if ($exists2->num_rows() > 0) {
            $occupier_id = $this->get_customer_id_using_accountid($account_id2);
            $voucher_type = 'J';
        } else {
            $occupier_id = NULL;
            $voucher_type = '';
        }
    }
    

    $data = array(
      'voucher_code' => $AccountCode,
      // 'voucher_type' => 'J', // J stands for Debit note
      'voucher_type' => $voucher_type,
      'drcr_type' => 'cr',
      'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
      'amount' => $this->input->post('amount'),
      'narration' => $this->input->post('remark'),
      'occupier_id' => $occupier_id,
      'account_id' => $account_id2,
      'trans_type' => 'J',
      'recordCreatedBy' => $this->session->userdata('user_id')
    );
    $this->db->insert('voucher_transaction', $data);
    $insert_id = $this->db->insert_id();

    /// credit entry
    $data = array(
      'voucher_code' => $AccountCode,
      // 'voucher_type' => 'J', // D stands for Debit note
      'voucher_type' => $voucher_type,
      'drcr_type' => 'dr',
      'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
      'amount' => $this->input->post('amount'),
      'narration' => $this->input->post('remark'),
      'occupier_id' => $occupier_id,
      'account_id' => $ledger_id,
      'trans_type' => 'J',
      'recordCreatedBy' => $this->session->userdata('user_id')

    );
    $this->db->insert('voucher_transaction', $data);
    $insert_id = $this->db->insert_id();


    if ($this->input->post('camount') > 0) {
      $CGST_account_id = $this->get_account_id_using_name('Sales CGST');
      $data = array(
        'voucher_code' => $AccountCode,
        'voucher_type' => 'Credit CGST ', // C stands for credit note
        'drcr_type' => 'cr',
        'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
        'amount' => $this->input->post('camount'),
        'narration' => $this->input->post('remark'),
        'occupier_id' => $occupier_id,
        'account_id' => $account_id2,
        'trans_type' => 'Credit CGST',
        'recordCreatedBy' => $this->session->userdata('user_id')
      );
      $this->db->insert('voucher_transaction', $data);
      $insert_id = $this->db->insert_id();

      /// credit entry
      $data = array(
        'voucher_code' => $AccountCode,
        'voucher_type' => 'Credit CGST', // D stands for Debit note
        'drcr_type' => 'dr',
        'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
        'amount' => $this->input->post('camount'),
        'narration' => $this->input->post('remark'),
        'occupier_id' => $occupier_id,
        'account_id' => $CGST_account_id,
        'trans_type' => 'Credit CGST',
        'recordCreatedBy' => $this->session->userdata('user_id')

      );
      $this->db->insert('voucher_transaction', $data);
    }
    if ($this->input->post('samount') > 0) {
      $sGST_account_id = $this->get_account_id_using_name('Sales SGST');
      $data = array(
        'voucher_code' => $AccountCode,
        'voucher_type' => 'Credit SGST ', // C stands for credit note
        'drcr_type' => 'cr',
        'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
        'amount' => $this->input->post('samount'),
        'narration' => $this->input->post('remark'),
        'occupier_id' => $occupier_id,
        'account_id' => $account_id2,
        'trans_type' => 'Credit SGST',
        'recordCreatedBy' => $this->session->userdata('user_id')
      );
      $this->db->insert('voucher_transaction', $data);
      $insert_id = $this->db->insert_id();

      /// credit entry
      $data = array(
        'voucher_code' => $AccountCode,
        'voucher_type' => 'Credit SGST', // D stands for Debit note
        'drcr_type' => 'dr',
        'voucher_date' => date('Y-m-d h:i:s', strtotime("$vdate $vtime")),
        'amount' => $this->input->post('samount'),
        'narration' => $this->input->post('remark'),
        'occupier_id' => $occupier_id,
        'account_id' => $sGST_account_id,
        'trans_type' => 'Credit SGST',
        'recordCreatedBy' => $this->session->userdata('user_id')

      );
      $this->db->insert('voucher_transaction', $data);
    }
    if ($insert_id) {
      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 1, $page_name[1], 'voucher_transaction', 'voucher_id', $insert_id);
      return $insert_id;
    }
  }
  function get_journal_voucher_records($from, $to)
  {
    $from_date = date('Y-m-d', strtotime($from));
    $to_date = date('Y-m-d', strtotime($to));
    $query = $this->db->query("select v.*,account_name  from voucher_transaction v, general_ledger l where v.account_id=l.account_id and v.trans_type='J' and date(v.voucher_date) between '$from_date' and '$to_date' and v.drcr_type = 'cr'");
    return $query->result();
  }

  function get_journal_voucher_records_by_id()
  {
    $id = $this->uri->segment(3);
    //   $query = $this->db->query("select * from (select v.*, account_name from voucher_transaction v,general_ledger l where v.account_id=l.account_id and drcr_type='cr' and  voucher_id='$id')as one left join
    // (select account_name as cracc_name,voucher_code as cvoucher_code from voucher_transaction v,general_ledger l where v.account_id=l.account_id and drcr_type='dr')as two on(one.voucher_code=two.cvoucher_code);");
    $query = $this->db->query("select * from (select v.*, account_name from voucher_transaction v,general_ledger l where v.account_id=l.account_id and drcr_type='cr' and  voucher_id='$id')as one left join
  (select account_name as cracc_name,voucher_code as cvoucher_code from voucher_transaction v,general_ledger l where v.account_id=l.account_id and drcr_type='dr')as two on(one.voucher_code=two.cvoucher_code) group by one.voucher_id;");

    return $query->result();
  }

  function update_journal_voucher()
  { //in use
    $id = $this->input->post('voucher_id');
    $voucher_code = $this->input->post('receipt_no');
    $data = array(
      'voucher_date' => date('Y-m-d', strtotime($this->input->post('v_date'))),
      //'occupier_id' => $this -> input -> post('occupier_id'),
      'amount' => $this->input->post('amount'),
      //'receipt_type' => '',
      'narration' => $this->input->post('remark'),

    );
    $this->db->where('voucher_code', $voucher_code);
    $this->db->update('voucher_transaction', $data);
    if ($id) {
      $user_se_id = $this->session->userdata('session_id');
      $uid = $this->session->userdata('user_id');
      $page_name = explode('index.php/', $_SERVER['PHP_SELF']);
      $ci = get_instance();
      $ci->load->helper('log');
      $log_msg = add_log_entry($uid, 2, $page_name[1], 'voucher_transaction', 'voucher_id', $id);
      return $id;
    }
  }

  /*********************************  End CI Model **************************************************/
}
