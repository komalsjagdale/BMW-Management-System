<?php
date_default_timezone_set('Asia/Kolkata');

class Accounts extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->is_logged_in();
  }
  function is_logged_in()
  {
    $is_logged_in = $this->session->userdata('is_logged_in');
    if(!isset($is_logged_in) || $is_logged_in != true)
    {
      echo 'You don\'t have permission to access this page. <a href="../login">Login</a>';
      die();

    }
  }
  ///////////////////////////////Receipt Start////////////////////////////////////
  function receipt_pmc_occupier(){ // in use
    $data['title'] = "Receipt From PMC Occupier";
    $this->load->model('division/pmc_division_model');
    $data['division_records'] =$this->pmc_division_model->get_records();
    $data['ledger_id']=$this->input->post('occupier_id');
    $d1=date('Y-m-d');
    $this->load->helper('myopeningbalance');
    $data['opening_bal']=round(calculate_opening_bal_with_type($d1,$data['ledger_id'],3));

    $this->load->model('accounts/debit_note');
    $data['bank_records'] =$this->debit_note->get_bank_records();
    $data['cash_records'] =$this->debit_note->get_cash_records();
    $data['sandray_ledger_records'] =$this->debit_note->get_gen_ledger_records();
    $this->load->model('vehicle/vehicle_model');
    $data['driver_records']=$this->vehicle_model->get_driver_records();
    $this->load->model('bags/Bags_master_model');
    $data['user_records']=$this->Bags_master_model->get_user_details();

    $this->load->model('company/company_model');
    $data['logo_details']= $this->company_model->get_company_records();
    foreach($data['logo_details'] as $row)
    {
      $data['unique_code']=$row->state_code.$row->operator_code;
    }

    $this->load->model('admin/Finance_model');
    $temp['temp'] =$this->Finance_model->get_active_fin_year();
    $data['from_date'] =$temp['temp']->from_date;   
    $data['to_date'] =$temp['temp']->to_date;
    $data['invoiceid'] =$this->input->post('invoiceid');
    $data['InvoiceID'] =$this->input->post('InvoiceID');

    $from_date = date('Y-m-d',strtotime($data['from_date']));
    $to_date = date('Y-m-d',strtotime($data['to_date']));
    $id = $this->input->post('invoice');

    $this->load->model('accounts/debit_note');
    $data['tax_invoice']=$this->debit_note->tax_invoice_list($from_date,$to_date);
    $data['profoma_invoice']=$this->debit_note->profoma_invoice_list($from_date,$to_date);
    // $data['invoice_list']=$this->debit_note->invoice_list($id,$from_date,$to_date);



    $data['main_content']='accounts/receipt_pmc_occupier';
    $this->load->view('includes/template',$data);
  }

  function add_receipt_pmc_occupier()
  { // in use
    // print_r($_POST);
    // exit;

    $data['title'] = "Receipt From PMC Occupier";
    $this->load->model('accounts/debit_note');
    $id=$this->debit_note->put_receipt_pmc();
    if($id!='')
    {
      $this->session->set_flashdata('success', 'Record Successfully Saved');
      redirect('accounts/view_pmc_receipt_list');
    }
  }

  function view_pmc_receipt_list() // in use
  {
    $data['header']=$this->input->post('header');
    $this->load->model('division/pmc_division_model');
    $data['division_records'] =$this->pmc_division_model->get_records();

    // $data['bagreceipt']=$this->input->post('bagreceipt');
    if (isset($_POST['go'])) {
       
      $bagreceipt = $_POST['bagreceipt'];
  } else {
      
      $bagreceipt = 'NO';
  }
  $data['bagreceipt'] = $bagreceipt;

    $data['division_id']=$this->input->post('division_id');
    if($this->uri->segment(3))
    {
      $data['division_id']=$this->uri->segment(3);
      $data['from']=$this->uri->segment(4);
      $data['to']=$this->uri->segment(5);

    }
    else if($this->input->post('from'))
    {
      $data['from']=$this->input->post('from');
      $data['to']=$this->input->post('to');

    }
    else {
      $data['from']=date('Y-m-d');
      $data['to']=date('Y-m-d');
    }

    /*$data['from_email'] ="";
    $this->load->model('setup/setup_model');
    $data['email_records']=$this->setup_model->get_config_records(); */
 
   
    $this->load->model('accounts/debit_note');
    $data['receipt']=$this->debit_note->transport_receipt_list($data['from'],$data['to'],$data['bagreceipt']);

    $data['main_content']='accounts/receipt_pmc_occupier_list.php';
    $this->load->view('includes/template',$data);
  }

  function edit_pmc_receipt() // in use
  {
    $data['title'] = "Receipt From PMC Occupier";
    $this->load->model('accounts/debit_note');
    $data['receipt_records']=$this->debit_note->receipt_records_pmc();

    $data['taxinvoice_record']=$this->debit_note->tax_invoice_record();
    $data['profomainvoice_record']=$this->debit_note->profoma_invoice_record();


    $this->load->model('vehicle/vehicle_model');
    $data['driver_records']=$this->vehicle_model->get_driver_records();
    $this->load->model('bags/Bags_master_model');
    $data['user_records']=$this->Bags_master_model->get_user_details();

    $data['main_content']='accounts/edit_pmc_occupier_receipt';
    $this->load->view('includes/template',$data);
  }

  function get_edit_pmc_receipt_data() // in use
  {
    $data['title'] = "Receipt From PMC Occupier";
    $data['voucher_id']=$this->input->post('voucher_id');
    $data['occupier'] = $this->input->post('occupier');
    $data['division_id']=$this->uri->segment(4);
    $data['from']=$this->uri->segment(5);
    $data['to']=$this->uri->segment(6);
    $this->load->model('accounts/debit_note');
    $data['receipt_records']=$this->debit_note->receipt_records_pmc();
    $data['taxinvoice_record']=$this->debit_note->tax_invoice_record();
    $data['profomainvoice_record']=$this->debit_note->profoma_invoice_record();

    $this->load->model('vehicle/vehicle_model');
    $data['driver_records']=$this->vehicle_model->get_driver_records();
    $this->load->model('bags/Bags_master_model');
    $data['user_records']=$this->Bags_master_model->get_user_details();

    $invoice_type=$this->input->post('invoice');
    $voucher_id=$this->input->post('voucher_id');
    $this->load->model('accounts/debit_note');

    // $data['taxinvoice_record']=$this->debit_note->taxinvoice_record();
  // print_r($data['taxinvoice_record']);
  // exit;
//   echo("dhgjh");
// exit;

    // $data['profomainvoice_record']=$this->debit_note->profomainvoice_record();


    $data['main_content']='accounts/edit_pmc_occupier_receipt';
    $this->load->view('includes/template',$data);
  }

  function update_pmc_receipt_data()
  { // in use
    $division_id=trim($this->input->post('division_id'));
    $from=trim($this->input->post('from'));
    $to=trim($this->input->post('to'));

    $this->load->model('accounts/debit_note');
    $id= $this->debit_note->update_receipt();
    if($id) {
      $this->session->set_flashdata('success', 'Data Updated successfully');
    }
    else {
      $this->session->set_flashdata('error', 'Record Not Updated !! Duplicate Entry ');
    }
    redirect("accounts/view_pmc_receipt_list/".$division_id.'/'.$from.'/'.$to);
  }

  function print_pmc_receipt() // in use
  {
    $data['header']=$this->input->post('header');

    $this->load->model('company/company_model');
    $data['logo_details']= $this->company_model->get_company_records();
    $this->load->model('report_model/report_model');
    $data['print_company_name']=$this->report_model->get_company_details_print();
    $this->load->model('accounts/debit_note');
    $data['receipt']=$this->debit_note->transport_receipt_records();
    $this->load->view('accounts/print/print_pmc_receipt',$data);
  }

  function print_debitCredit_note() // in use
  {
    $data['header']=$this->input->post('header');
    $this->load->model('company/company_model');
    $data['logo_details']= $this->company_model->get_company_records();
    $this->load->model('report_model/report_model');
    $data['print_company_name']=$this->report_model->get_company_details_print();
    $this->load->model('accounts/debit_note');
    $data['receipt']=$this->debit_note->transport_receipt_records();
    $this->load->view('accounts/print/print_debitCredit_note',$data);
  }
  //////////////////////////Receipt End//////////////////////////////////////


  //////////////////////////Cheque Return from pmc occupier start//////////////

  function cheque_return_from_occupier_pmc() { // in use
    $data['title'] = "Cheque Return From Occupier";
    $this->load->model('accounts/debit_note');
    $data['sandray_ledger_records'] =$this->debit_note->get_gen_ledger_records();
    $data['cheque_records'] =array();
    $data['main_content']='accounts/cheque_return_fromoccupier_pmc';
    $this->load->view('includes/template',$data);
  }

  function get_cheque_return_of_occupier() // in use ajax for cheque return to occu page
  {
    $id = $this->input->post('name');
    $this->load->model('accounts/debit_note');
    $data['cheque_records']=$this->debit_note->get_cheque_records($id);
    $this->load->view('ajax/select_cheque_return', $data);
  }
  function get_cheque_details() //  in use ajax for cheque return to occu page
  {
    $voucher_code = $this->input->post('voucher_code');
    $this->load->model('accounts/debit_note');
    $data['cheque_records']=$this->debit_note->get_cheque_details($voucher_code);

    $this->load->view('ajax/select_cheque_details.php', $data);
  }
  function cheque_return_from_occupier_data_pmc() { // in use
    $data['title'] = "Cheque Return From Occupier";
    $data['occupier_id']="";
    $this->load->model('accounts/debit_note');
    $id=$this->debit_note->put_cheque_return();
    if($id!=''){
      $this->session->set_flashdata('success', 'Record Successfully Saved');
      redirect('accounts/view_cheque_return_from_occupier_list');
    }
  }
  function view_cheque_return_from_occupier_list() //in use
  {
    if($this->input->post('from'))
    {
      $data['from']=$this->input->post('from');
      $data['to']=$this->input->post('to');

    }
    else {
      $data['from']=date('Y-m-d');
      $data['to']=date('Y-m-d');
    }
    $this->load->model('accounts/debit_note');
    $data['receipt']=$this->debit_note->cheque_return_records_list($data['from'],$data['to']);
    $data['main_content']='accounts/cheque_return_from_occupier_list';
    $this->load->view('includes/template',$data);
  }
  function get_edit_cheque_return()// in use
  {
    $data['title'] = "Cheque Return From Occupier";
    $this->load->model('accounts/debit_note');
    $data['cheque_return']=$this->debit_note->cheque_return_records();
    $data['main_content']='accounts/edit_cheque_return_from_occupier';
    $this->load->view('includes/template',$data);
  }
  function update_cheque_return() //in use
  {
    $this->load->model('accounts/debit_note');
    $id= $this->debit_note->update_cheque_return_occupier();
    if($id) {
      $this->session->set_flashdata('success', 'Data Updated successfully');
      redirect('accounts/view_cheque_return_from_occupier_list');
    }
    else {
      $this->session->set_flashdata('error', 'Record Not Updated !! Duplicate Entry ');
      redirect('accounts/view_cheque_return_from_occupier_list');
    }
  }
  ///////////////////////////Cheque Return from pmc occupier End/////////////


  /////////////////////////Direct Occupier Deposit start////////////////////

  function show_direct_occupier_deposit()//in use , used in add_bmw_registration
  {
    $data['title'] = "Direct Occupier Deposit";
    $this->load->model('accounts/debit_note');
    $data['bank_records'] =$this->debit_note->get_bank_records();
    $data['cash_records'] =$this->debit_note->get_cash_records();
    $data['sandray_ledger_records'] =$this->debit_note->get_gen_ledger_records_for_security_deposit();
    $data['main_content']='accounts/add_direct_occupier_deposit';
    $this->load->view('includes/template',$data);
  }
  function view_direct_occupier_deposit_list() //in use
  {

    if($this->input->post('from'))
    {
      $data['from']=$this->input->post('from');
      $data['to']=$this->input->post('to');

    }
    else {
      $data['from']=date('Y-m-d');
      $data['to']=date('Y-m-d');
    }
    $this->load->model('accounts/debit_note');
    $data['receipt']=$this->debit_note->direct_occupier_deposit_list($data['from'],$data['to']);
    $data['main_content']='accounts/view_direct_occupier_deposit_list';
    $this->load->view('includes/template',$data);
  }
  function add_direct_occupier_deposit(){  //in use
    $data['title'] = "Direct Occupier Deposit";
    $this->load->model('accounts/debit_note');
    $insert_id=$this->debit_note->add_direct_deposit_records();
    if($insert_id!=''){
      $this->session->set_flashdata('success', 'Record Successfully Saved');
      redirect('accounts/view_direct_occupier_deposit_list');
    }
  }
  function edit_direct_occupier_deposit() // in use
  {
    $data['title'] = "Direct Occupier Deposit";
    $this->load->model('accounts/debit_note');
    $data['deposit_records']=$this->debit_note->direct_occupier_deposit();
    $data['main_content']='accounts/edit_direct_occupier_deposit';
    $this->load->view('includes/template',$data);
  }
  function update_direct_occupier_deposit() // in use
  {
    $this->load->model('accounts/debit_note');
    $id= $this->debit_note->update_occupier_deposit();
    if($id) {
      $this->session->set_flashdata('success', 'Data Updated successfully');
      redirect('accounts/view_direct_occupier_deposit_list');
    }
    else {
      $this->session->set_flashdata('error', 'Record Not Updated !! Duplicate Entry ');
      redirect('accounts/edit_direct_occupier_deposit');
    }
  }

  /////////////////////Direct Occupier Deposit End//////////////////////////

  //////////////////////////////Cheque Return From Security Deposit Start///////////////////
  function cheque_return_security_deposit() // in use
  {
    $data['title'] = "Cheque Return OF Security Deposit";
    $this->load->model('accounts/debit_note');
    $data['sandray_ledger_records'] =$this->debit_note->get_gen_ledger_records();
    $data['main_content']='accounts/cheque_return_of_secu_deposit';
    $this->load->view('includes/template',$data);
  }

  function get_cheque_return_of_secu_deposit() // in use
  {
    $id = $this->input->post('name');
    $this->load->model('accounts/debit_note');
    $data['secu_cheque_records']=$this->debit_note->get_cheque_secu_deposit_records($id);
    $this->load->view('ajax/select_secu_deposit_cheque_return', $data);
  }

  function get_cheque_return_security_deposit() //in use
  {
    $data['title'] = "Cheque Return OF Security Deposit";
    $data['occupier_id']="";
    $this->load->model('accounts/debit_note');
    $id=$this->debit_note->add_secu_deposit_cheque_return();
    if($id!='')
    {
      $this->session->set_flashdata('success', 'Record Successfully Saved');
      redirect('accounts/view_cheque_return_security_deposit_list');
    }
  }

  function view_cheque_return_security_deposit_list() //in use
  {

    if($this->input->post('from'))
    {
      $data['from']=$this->input->post('from');
      $data['to']=$this->input->post('to');

    }
    else {
      $data['from']=date('Y-m-d');
      $data['to']=date('Y-m-d');
    }
    $this->load->model('accounts/debit_note');
    $data['cheque_return_records']=$this->debit_note->cheque_return_secu_deposit_list($data['from'],$data['to']);
    $data['main_content']='accounts/cheque_return_of_secu_deposit_list';
    $this->load->view('includes/template',$data);
  }
  function get_edit_cheque_return_secu_depo()
  {
    $data['title'] = "Cheque Return OF Security Deposit";
    $this->load->model('accounts/debit_note');
    $data['cheque_return_sd']=$this->debit_note->cheque_return_secu_deposit_edit();
    $data['main_content']='accounts/edit_cheque_return_security_deposite';
    $this->load->view('includes/template',$data);
  }
  function update_cheque_return_sec_deposit() // in use
  {
    $this->load->model('accounts/debit_note');
    $voucher_id =$this->debit_note->update_secu_deposit_cheque_return();
    if($id) {
      $this->session->set_flashdata('success', 'Data Updated successfully');
      redirect('accounts/view_cheque_return_security_deposit_list');
    }
    else {
      $this->session->set_flashdata('error', 'Record Not Updated !! Duplicate Entry ');
      redirect('accounts/get_edit_cheque_return_secu_depo');
    }
  }

  function cancel_cheque_return_sec_depo(){
    $this->load->model('accounts/debit_note');
    $receipt_id=$this->input->post('cancel_id');
    $data=$this->pespl_sec_deposit_model->cancel_cheque_return_sec_depo($receipt_id);
    $this->output->set_output(json_encode($data));
  }

  /////////////////////////Cheque Return From Security Deposit End///////////////////

  ////////////////////////////// Refund deposit start ////////////////////////////////////

  function show_refund_deposit() // in use
  {
    $data['title'] = "Refund Security Deposit";
    $this->load->model('bags/Bags_master_model');
    $data['user_records']=$this->Bags_master_model->get_user_details();
    $this->load->model('accounts/debit_note');
    $data['bank_records'] =$this->debit_note->get_bank_records();
    $data['cash_records'] =$this->debit_note->get_cash_records();
    $data['sandray_ledger_records'] =$this->debit_note->get_gen_ledger_records();
    $data['main_content']='accounts/add_refund_deposit';
    $this->load->view('includes/template',$data);
  }

  function add_refund_deposit() // in use
  {
    $data['title'] = "Refund Security Deposit";
    $data['log_id']='';
    $this->load->model('accounts/debit_note');
    $id=$this->debit_note->add_refund_deposit_record();
    if($id!='')
    $this->session->set_flashdata('success', 'Record Successfully Saved');
    redirect('accounts/view_refund_deposit_list');
  }

  function view_refund_deposit_list() // in use
  {

    if($this->input->post('from'))
    {
      $data['from']=$this->input->post('from');
      $data['to']=$this->input->post('to');

    }
    else {
      $data['from']=date('Y-m-d');
      $data['to']=date('Y-m-d');
    }
    $this->load->model('accounts/debit_note');
    $data['refund_records']= $this->debit_note->get_refund_records_list($data['from'],$data['to']);

    $data['main_content']='accounts/refund_security_deposit_list';
    $this->load->view('includes/template',$data);
  }

  function get_edit_refund_deposit() // in use
  {
    $data['title'] = "Refund Security Deposit";
    $this->load->model('bags/Bags_master_model');
    $data['user_records']=$this->Bags_master_model->get_user_details();
    $this->load->model('accounts/debit_note');
    $data['refund_records']= $this->debit_note->get_refund_records_edit();
    $data['main_content']='accounts/edit_refund_deposit';
    $this->load->view('includes/template',$data);
  }

  function update_refund_deposit()
  {
    $data['title'] = "Refund Security Deposit";
    $this->load->model('accounts/debit_note');
    $id=$this->debit_note->update_refund_deposit_record();
    echo $id;
    $this->session->set_flashdata('success', 'Record Successfully Saved');
    redirect('Accounts/view_refund_deposit_list');
  }

  function cancel_refund_deposit()
  {
    $id = $this->input->post('cancel_id');
    $this->load->model('accounts/debit_note');
    $data=$this->debit_note->cancel_record($id);
    $this->output->set_output(json_encode($data));
  }

  function search_refund_deposit_code()
  {
    $code=$this->input->post('name');
    $name='';
    $this->load->model('accounts/debit_note');
    $data['occupier_records']= $this->debit_note->get_records($code,$name);
    $this->load->view('ajax/result_refund_deposit',$data);
  }

  function search_refund_deposit_name()
  {
    $name=$this->input->post('name');
    $code='';
    $this->load->model('accounts/debit_note');
    $data['occupier_records']= $this->debit_note->get_records($code,$name);
    $this->load->view('ajax/result_refund_deposit',$data);

  }

  /////////////////////////////////End Of Refund Deposit ///////////////////////////////

  /////////////////////////////////// Debit Note Start////////////////////////////////////////
  function debit_note(){ //in use
    $data['title'] = "Debit Note";
    $this->load->model('accounts/debit_note');
    //$data['sandray_drcr_records'] =$this->debit_note->get_ledger_records_for_drcr();
    $data['sandray_drcr_records']=$this->debit_note->get_gen_ledger_records();
    $data['credit_records'] =$this->debit_note->get_ledger_records_credit();
    $data['main_content']='accounts/debit_note';
    $this->load->view('includes/template',$data);
  }

  function get_debit(){  //in use
    $data['title'] = "Debit Note";
    $this->load->model('accounts/debit_note');
    $id=$this->debit_note->put_debit();
    if($id!='')
    $this->session->set_flashdata('success', 'Record Successfully Saved');
    redirect('accounts/view_debit_note_list');
  }

  function view_debit_note_list(){ //in use
    $data['title'] = "Debit Note";
    if($this->input->post('from'))
    {
      $data['from']=$this->input->post('from');
      $data['to']=$this->input->post('to');

    }
    else {
      $data['from']=date('Y-m-d');
      $data['to']=date('Y-m-d');
    }
    $this->load->model('accounts/debit_note');
    $data['debit_note']=$this->debit_note->get_debit_note_records($data['from'],$data['to']);
    $data['main_content']='accounts/debit_note_list';
    $this->load->view('includes/template',$data);
  }

  function get_edit_debit_note() //in use
  {
    $data['title'] = "Debit Note";
    $this->load->model('accounts/debit_note');
    $data['debit_note_edit']=$this->debit_note->get_debit_note_records_by_id();
    $data['main_content']='accounts/edit_debit_note';
    $this->load->view('includes/template',$data);
  }
  function update_debit_note() //in use
  {
    $this->load->model('accounts/debit_note');
    $id= $this->debit_note->update_debit_note();
    if($id) {
      $this->session->set_flashdata('success', 'Data Updated successfully');
      redirect('accounts/view_debit_note_list');
    }
    else {
      $this->session->set_flashdata('error', 'Record Not Updated !! Duplicate Entry ');
      redirect('accounts/get_edit_debit_note');
    }
  }

  /////////////////////////////////// Debit Note End////////////////////////////////////////

  /////////////////////////////////// Credit Note Start////////////////////////////////////////

  function credit_note(){ //in use
    $data['title'] = "Credit Note";
    $this->load->model('accounts/debit_note');
    //$data['sandray_drcr_records'] =$this->debit_note->get_ledger_records_for_drcr();
    $data['sandray_drcr_records']=$this->debit_note->get_gen_ledger_records();
    $data['credit_records'] =$this->debit_note->get_ledger_records_credit();
    $data['main_content']='accounts/credit_note';
    $this->load->view('includes/template',$data);
  }

  function get_credit(){ //in use
    $data['title'] = "Credit Note";
    $this->load->model('accounts/debit_note');
    $id=$this->debit_note->put_credit();
    if($id!='')
    $this->session->set_flashdata('success', 'Record Successfully Saved');
    redirect('accounts/view_credit_note_list');

  }
 function get_credit1(){ //in use
    $data['title'] = "Credit Note";
    $this->load->model('accounts/debit_note');
    $id=$this->debit_note->put_credit_temp1();
    //if($id!='')
   // $this->session->set_flashdata('success', 'Record Successfully Saved');
    //redirect('accounts/view_credit_note_list');

  }
  function view_credit_note_list(){ //in use
    $data['title'] = "Credit Note";
    if($this->input->post('from'))
    {
      $data['from']=$this->input->post('from');
      $data['to']=$this->input->post('to');

    }
    else {
      $data['from']=date('Y-m-d');
      $data['to']=date('Y-m-d');
    }
    $this->load->model('accounts/debit_note');
    $data['credit_note']=$this->debit_note->get_credit_note_records($data['from'],$data['to']);
    $data['main_content']='accounts/credit_note_list';
    $this->load->view('includes/template',$data);
  }

  function get_edit_credit_note() //in use
  {
    $data['title'] = "Credit Note";
    $this->load->model('accounts/debit_note');
    $data['credit_note_edit']=$this->debit_note->get_credit_note_records_by_id();
    $data['main_content']='accounts/edit_credit_note';
    $this->load->view('includes/template',$data);
  }
  function update_credit_note() //in use
  {
    $this->load->model('accounts/debit_note');
    $id= $this->debit_note->update_credit_note();
    if($id) {
      $this->session->set_flashdata('success', 'Data Updated successfully');
      redirect('accounts/view_credit_note_list');
    }
    else {
      $this->session->set_flashdata('error', 'Record Not Updated !! Duplicate Entry ');
      redirect('accounts/get_edit_credit_note');
    }
  }

  /////////////////////////////////// Credit Note End////////////////////////////////////////

  /////////////////////////////////// Payment Voucher Start////////////////////////////////////////

  function view_payment_voucher_add(){
    $this->load->model('accounts/debit_note');
    $data['bank_records'] =$this->debit_note->get_bank_records();
    $data['cash_records'] =$this->debit_note->get_cash_records();
    $data['sandry_drcr_records'] =$this->debit_note->get_account_id_for_sundry_creditors();
    $data['main_content'] = 'accounts/payment_voucher_add.php';
    $this->load->view('includes/template',$data);
  }

  function view_payment_voucher_list(){
    $this->load->model('accounts/debit_note');
    if($this->input->post('from'))
    {
      $data['from']=$this->input->post('from');
      $data['to']=$this->input->post('to');

    }
    else {
      $data['from']=date('Y-m-d');
      $data['to']=date('Y-m-d');
    }
    $data['payment_list'] =$this->debit_note->payment_voucher_records_list($data['from'],$data['to'],'PAY');
    $data['main_content'] = 'accounts/payment_voucher_list.php';
    $this->load->view('includes/template',$data);
  }

  function view_payment_voucher_edit(){
    $this->load->model('accounts/debit_note');
    $data['payment_edit'] =$this->debit_note->payment_voucher_records_edit();
    $data['main_content'] = 'accounts/payment_voucher_edit.php';
    $this->load->view('includes/template',$data);
  }

  function add_payment_voucher(){
    $data['title'] = "Payment Voucher";
    $this->load->model('accounts/debit_note');
    $id=$this->debit_note->add_payment_records();
    if($id!=''){
      $this->session->set_flashdata('success', 'Record Successfully Saved');
      redirect('accounts/view_payment_voucher_list');
    }
  }

  function update_payment_voucher() //in use
  {
    $this->load->model('accounts/debit_note');
    $id= $this->debit_note->update_payment_records();
    if($id) {
      $this->session->set_flashdata('success', 'Data Updated successfully');
      redirect('accounts/view_payment_voucher_list');
    }
    else {
      $this->session->set_flashdata('error', 'Record Not Updated !! Duplicate Entry ');
      redirect('accounts/view_payment_voucher_edit');
    }
  }
  function print_payment_receipt() // in use
  {
    $data['header']=$this->input->post('header');

    $this->load->model('company/company_model');
    $data['logo_details']= $this->company_model->get_company_records();
    $this->load->model('report_model/report_model');
    $data['print_company_name']=$this->report_model->get_company_details_print();
    $this->load->model('accounts/debit_note');
    $data['receipt']=$this->debit_note->payment_receipt_records();
    $this->load->view('accounts/print/print_payment_receipt',$data);

  }
  /////////////////////////////////// Payment Voucher End////////////////////////////////////////


  /////////////////////////////////// Company Expence Voucher Start///////////////////////////////

  function view_expense_voucher_add(){
    $this->load->model('accounts/debit_note');
    $data['bank_records'] =$this->debit_note->get_bank_records();
    $data['cash_records'] =$this->debit_note->get_cash_records();
    $data['sandry_drcr_records'] =$this->debit_note->get_account_id_for_sundry_expense();
    $data['main_content'] = 'accounts/expense_voucher_add.php';
    $this->load->view('includes/template',$data);
  }

  function view_expense_voucher_list(){
    $this->load->model('accounts/debit_note');
    if($this->input->post('from'))
    {
      $data['from']=$this->input->post('from');
      $data['to']=$this->input->post('to');

    }
    else {
      $data['from']=date('Y-m-d');
      $data['to']=date('Y-m-d');
    }
    $data['payment_list'] =$this->debit_note->expense_voucher_records_list($data['from'],$data['to']);
    $data['main_content'] = 'accounts/expense_voucher_list.php';
    $this->load->view('includes/template',$data);
  }

  function view_expense_voucher_edit(){
    $this->load->model('accounts/debit_note');
    $data['payment_edit'] =$this->debit_note->expense_voucher_records_edit();
    $data['main_content'] = 'accounts/expense_voucher_edit.php';
    $this->load->view('includes/template',$data);
  }

  function add_expense_voucher()
  {
    $data['title'] = "Payment Voucher";
    $this->load->model('accounts/debit_note');
    $id=$this->debit_note->add_expense_records();
    if($id!=''){
      $this->session->set_flashdata('success', 'Record Successfully Saved');
      redirect('accounts/view_expense_voucher_list');
    }
  }

  function update_expense_voucher() //in use
  {
    $this->load->model('accounts/debit_note');
    $id= $this->debit_note->update_expense_records();
    if($id) {
      $this->session->set_flashdata('success', 'Data Updated successfully');
      redirect('accounts/view_expense_voucher_list');
    }
    else {
      $this->session->set_flashdata('error', 'Record Not Updated !! Duplicate Entry ');
      redirect('accounts/view_expense_voucher_edit');
    }
  }

  /////////////////////////////////// Company Expence Voucher End////////////////////////////////////////

  /////////////////////////////////// Registration Receipt Start////////////////////////////////////////

  function view_registration_charges_add(){ //in use
    $this->load->model('accounts/debit_note');
    $data['bank_records'] =$this->debit_note->get_bank_records();
    $data['cash_records'] =$this->debit_note->get_cash_records();
    $data['sandray_ledger_records'] =$this->debit_note->get_gen_ledger_records();
    $data['main_content'] = 'accounts/registration_receipt_add.php';
    $this->load->view('includes/template',$data);
  }

  function view_registration_charges_list(){  //in use
    $this->load->model('accounts/debit_note');
    $data['reg_rec_list'] =$this->debit_note->registration_receipt_list();
    $data['main_content'] = 'accounts/registration_receipt_list.php';
    $this->load->view('includes/template',$data);
  }

  function view_registration_charges_edit(){  //in use
    $this->load->model('accounts/debit_note');
    $data['reg_rec_edit'] =$this->debit_note->registration_receipt_edit();
    $data['main_content'] = 'accounts/registration_receipt_edit.php';
    $this->load->view('includes/template',$data);
  }

  function add_registration_charges(){  //in use
    $data['title'] = "Registration Receipt";
    $this->load->model('accounts/debit_note');
    $id=$this->debit_note->add_registration_records();
    if($id!=''){
      $this->session->set_flashdata('success', 'Record Successfully Saved');
      redirect('accounts/view_registration_charges_list');
    }
  }

  function update_registration_charges() //in use
  {
    $this->load->model('accounts/debit_note');
    $id= $this->debit_note->update_registration_records();
    if($id) {
      $this->session->set_flashdata('success', 'Data Updated successfully');
      redirect('accounts/view_registration_charges_list');
    }
    else {
      $this->session->set_flashdata('error', 'Record Not Updated !! Duplicate Entry ');
      redirect('accounts/view_registration_charges_edit');
    }
  }

  /////////////////////////////////// Registration Receipt End////////////////////////////////////////

  //////////////////////////////// Account group starts ////////////////////////////////

  function view_account_group_form(){
    $this->load->model('accounts/debit_note');
    $data['parent_records'] = $this->debit_note->get_account_group_parent();
    $data['section_records'] = $this->debit_note->get_account_section();
    $data['main_content'] = 'accounts/account_group_addition.php';
    $this->load->view('includes/template',$data);
  }

  function account_group_list(){
    $this->load->model('accounts/debit_note');
    $data['account_records'] = $this->debit_note->get_account_group_list();
    $data['main_content'] = 'accounts/list_account_group_addition.php';
    $this->load->view('includes/template',$data);
  }

  function add_account_group_records() {
    $this->load->model('accounts/debit_note');
    $flag=$this->debit_note->add_account_group_addition();
    if($flag == 0)
    {
      $this->session->set_flashdata('success','Record Successfully Saved');
      redirect('Accounts/account_group_list');
    }
    else
    {
      $this->session->set_flashdata('error','Account Name Already Exist');
      redirect('Accounts/account_group_list');
    }
  }

  function edit_account_group_form(){
    $this->load->model('accounts/debit_note');
    $data['parent_records'] = $this->debit_note->get_account_group_parent();
    $data['section_records'] = $this->debit_note->get_account_section();
    $data['acc_grp_records'] = $this->debit_note->get_account_group_list_by_id();
    $data['main_content'] = 'accounts/edit_account_group_addition.php';
    $this->load->view('includes/template',$data);
  }

  function update_account_grp_records() {
    $this->load->model('accounts/debit_note');
    $insert_id= $this->debit_note->update_account_group();
    if($insert_id) {
      $this->session->set_flashdata('success', 'Data Updated successfully');
      redirect('Accounts/account_group_list');
    }
    else {
      $this->session->set_flashdata('error', 'Record Not Updated !! Duplicate Entry ');
      redirect('Accounts/account_group_list');
    }
  }

  function delete_group()
  {
    $id = $this->input->post('post_id');
    $this->load->model('accounts/debit_note');
    $res=$this->debit_note->delete_group_record($id);
    echo $res;
  }
  //////////////////////////////// Account group end ////////////////////////////////

  ///////////////////////////// General Ledger Account starts ////////////////////////////

  function view_general_ledger_account_form() {
    $this->load->model('accounts/debit_note');
    $data['account_records'] = $this->debit_note->get_account_group();
    $data['customer_records'] = $this->debit_note->get_customer_record();
    $data['supplier_records'] = $this->debit_note->get_supplier_record();
    $data['main_content'] = 'accounts/general_ledger_account.php';
    $this->load->view('includes/template',$data);
  }

  function edit_general_ledger_account_form() {
    $this->load->model('accounts/debit_note');
    $data['account_records'] = $this->debit_note->get_account_group();
    $data['gen_ledger_records'] = $this->debit_note->get_general_ledger_list_by_id();
    //	$data['opening_balance'] = $this->debit_note->get_opening_balance_by_id();
    $data['main_content'] = 'accounts/general_ledger_account_edit.php';
    $this->load->view('includes/template',$data);
  }

  function list_general_ledger_account_form() {
    $this->load->model('accounts/debit_note');
    $data['ledger_records'] = $this->debit_note->get_general_ledger_list();
    $data['main_content'] = 'accounts/general_ledger_account_list.php';
    $this->load->view('includes/template',$data);
  }

  function add_general_ledger_records() {
    $user_id = $this->input->post('ac_name');
    $acc_type= $this->input->post('account_type');
    if($acc_type=='OTHER') {
      $account_name= $this->input->post('ac_name');
      $user_id='';
    }
    else if($acc_type=='CUS') {
      $user_id = $this->input->post('acc_type');
      //	$this->load->helper('finance_helper.php');
      //	$account_name = get_name_record($acc_type,$user_id);
      $account_name= $this->input->post('CUS');
      $customer_id= $this->input->post('CUS');
    }
    else if ($acc_type=='SUPP') {
      $user_id = $this->input->post('acc_type');
      $account_name= $this->input->post('SUPP');
    }
    $this->load->model('accounts/debit_note');
    $insert_id=$this->debit_note->add_general_leadger();

    if($flag == 0)
    {
      $this->session->set_flashdata('success','Record Successfully Saved');
      redirect('Accounts/list_general_ledger_account_form');
    }
    else
    {
      $this->session->set_flashdata('error','Ward No/Name Already Exist');
      redirect('Accounts/list_general_ledger_account_form');
    }
  }

  function update_general_ledger_records() {
    $this->load->model('accounts/debit_note');
    $insert_id= $this->debit_note->update_general_ledger();
    if($insert_id) {
      $this->session->set_flashdata('success', 'Data Updated successfully');
      redirect('Accounts/list_general_ledger_account_form');
    }
    else {
      $this->session->set_flashdata('error', 'Record Not Updated !! Duplicate Entry ');
      redirect('Accounts/list_general_ledger_account_form');
    }
  }

  function delete_ledger_record() {
    $id = $this->input->post('account_id');
    $this->load->model('accounts/debit_note');
    $res=$this->Bags_master_model->delete_ledger($id);
    echo $res;
  }

  ////////////////////////////////General Ledger Account ends ////////////////////////////////////

  function view_account_to_account_transfer_add(){
    $data['title'] = "Account To Account Transfer";
    $this->load->model('accounts/debit_note');
    $data['bank_records'] =$this->debit_note->get_bank_records();
    $data['cash_records'] =$this->debit_note->get_cash_records();
    $data['account_records'] = $this->debit_note->get_account_group_list();

    $data['main_content'] = 'accounts/account_to_account_transfer_add.php';
    $this->load->view('includes/template',$data);
  }

  function add_account_transfer()
  {
    $this->load->model('accounts/debit_note');
    $id=$this->debit_note->add_account_transfer_data();
    if($id!='')
    {
      $this->session->set_flashdata('success', 'Record Successfully Saved');
      redirect('accounts/view_account_to_account_transfer_list');
    }
    else
    {
      $this->session->set_flashdata('error','Record Not Saved');
      redirect('Accounts/view_account_to_account_transfer_list');
    }
  }

  function view_account_to_account_transfer_list()
  {
    $this->load->model('accounts/debit_note');
    if($this->input->post('from'))
    {
      $data['from']=$this->input->post('from');
      $data['to']=$this->input->post('to');
    }
    else {
      $data['from']=date('Y-m-d');
      $data['to']=date('Y-m-d');
    }
    $data['payment_list'] =$this->debit_note->payment_voucher_records_list($data['from'],$data['to'],'ATA');
    $data['main_content'] = 'accounts/account_to_account_transfer_list.php';
    $this->load->view('includes/template',$data);
  }

  ///Employee advance

  function view_employee_advance_voucher()
  {
    $data['title'] = "Employee Advance Voucher";

    $this->load->model('accounts/debit_note');
    $data['bank_records'] =$this->debit_note->get_bank_records();
    $data['cash_records'] =$this->debit_note->get_cash_records();
    $data['sandry_drcr_records'] =$this->debit_note->get_account_id_for_employee_expense();

    $data['main_content'] = 'accounts/employee_advance_voucher_add.php';
    $this->load->view('includes/template',$data);
  }

  function add_employee_advance_voucher()
  {
    $data['title'] = "Payment Voucher";
    $this->load->model('accounts/debit_note');
    $id=$this->debit_note->add_employee_adv_data();
    if($id!='')
    {
      $this->session->set_flashdata('success', 'Record Successfully Saved');
      redirect('accounts/view_employee_advance_voucher');
    }
  }

  function view_my_ledger_details()
  {
  	$data['title'] = "My-Ledger Details";
  	$data['from']=date('d-m-Y');
  	$data['to']=date('d-m-Y');
    $data['user_id']="";
    $data['occupier_id'] ="";
    $data['user_name'] ="";

  	$this->load->model('report_model/report_model');
  	$data['company_records']=$this->report_model->get_company_details_print();
  	$data['ledger_type'] ='3';
  	$data['type'] = '';
  	$data['occu_detail'] = '';
  	$data['period']='';
  	$this->load->model('accounts/debit_note');
  	$data['account_records'] = $this->debit_note->get_account_group_list();

    $this->load->model('occupier/ledger_transaction_model');
		$data['user_records'] = $this->ledger_transaction_model->get_user_data();

  	$this->load->model('occupier/occupier_model');
  	$data['occupier_records']=$this->occupier_model->get_records();
  	$this->load->model('occupier/ledger_transaction_model');
  	$data['ledger_transaction_records'] ="";
  	$this->load->model('admin/finance_model');
  	$data['temp'] =$this->finance_model->get_active_fin_year_descr();
  	$data['from']=$data['temp']->from_date;

  	$data['main_content'] = 'reports/account/view_my_ledger_details';
  	$this->load->view('includes/template', $data);
  }

  function get_my_ledger_details()
  {
	$admin = $this->session->userdata('group_id');
	$data['title'] = "My-Ledger Details";

  	$data['from']=date('d-m-Y',strtotime($this->input->post('from')));;
  	$data['to']=date('d-m-Y',strtotime($this->input->post('to')));

        //$data['type'] = $this->input->post('type');
  	//$data['ledger_type'] = $this->input->post('ledger_type');
  	//$data['occupier_id']=$this->input->post('occupier_id');
  	//$data['period']=$this->input->post('period');
        $data['user_name'] =$this->input->post('user_name');

  	$this->load->model('report_model/report_model');
  	$data['company_records']=$this->report_model->get_company_details_print();

    	$this->load->model('occupier/ledger_transaction_model');
	// $data['user_records'] = $this->ledger_transaction_model->get_userNaccountId();
        $data['user_records'] = $this->ledger_transaction_model->get_user_data();

  	//$this->load->model('occupier/occupier_model');
  	//$data['occupier_detail'] =  $this->occupier_model->get_occupier_all_details($data['occupier_id']);

  	/*foreach($data['occupier_detail'] as $row)
  	{
      		$from = $row->occu_registration;
  		$data['beds'] = $row->beds_count;
  		$data['closed'] = $row->is_closed;
  		$data['closed_date'] = $row->occu_closure_date;
  		if($row->occu_closure_date=='0000-00-00')
  		{
  			$data['closed_date']='NA';
  		}
  		else {
  			$data['closed_date']=$row->occu_closure_date;
  		}
  		$data['beds_updated_date']=$row->beds_updated_date;

  	}*/
  	
  	//$this->load->model('occupier/occupier_model');
  	//$data['occupier_records']=$this->occupier_model->get_records();

  	/*$this->load->model('occupier/occupier_model');
  	$ledger_id = $this->occupier_model->get_ledger_id_by_id_as_row($data['occupier_id']);

  	$this->load->model('accounts/debit_note');
  	$data['sandray_ledger_records'] =$this->debit_note->get_gen_ledger_records();
  	$data['occu_detail']=$this->debit_note->get_acc_details2();
  	$data['account_records'] = $this->debit_note->get_account_group_list(); */

        if($admin==1)
        {
     	      $data['user_id']="";

            $this->load->model('occupier/ledger_transaction_model');
            $data['ledger_transaction_records'] =$this->ledger_transaction_model->get_records_for_user_with_interest_debit($data['from'],$data['to'],$data['user_name']);
	}
	else
	{
		$this->load->model('occupier/occupier_model');
		$data['user_id']=  $this->occupier_model->get_account_id_for_user();

		$this->load->model('occupier/ledger_transaction_model');
		$data['ledger_transaction_records'] =$this->ledger_transaction_model->get_records_for_user_with_interest_debit($data['from'],$data['to'],$data['user_id']);
	}


  	$data['main_content'] = 'reports/account/view_my_ledger_details';
  	$this->load->view('includes/template', $data);
  }

  function print_my_ledger_details()
  {
    $admin = $this->session->userdata('group_id');
    $data['title'] = "My-Ledger Details";

  	$data['from']=date('d-m-Y',strtotime($this->input->post('from')));;
  	$data['to']=date('d-m-Y',strtotime($this->input->post('to')));

    $data['type'] = $this->input->post('type');
  	$data['ledger_type'] = $this->input->post('ledger_type');
  	$data['occupier_id']=$this->input->post('occupier_id');
  	$data['period']=$this->input->post('period');
    $data['user_name'] =$this->input->post('user_name');

    $this->load->model('report_model/report_model');
		$data['print_company_name']=$this->report_model->get_company_details_print();

  	$this->load->model('report_model/report_model');
  	$data['company_records']=$this->report_model->get_company_details_print();

    $this->load->model('occupier/ledger_transaction_model');
		// $data['user_records'] = $this->ledger_transaction_model->get_userNaccountId();
    $data['user_records'] = $this->ledger_transaction_model->get_user_data();

  	$this->load->model('occupier/occupier_model');
  	$data['occupier_detail'] =  $this->occupier_model->get_occupier_all_details($data['occupier_id']);

  	foreach($data['occupier_detail'] as $row)
  	{
      $from = $row->occu_registration;
  		$data['beds'] = $row->beds_count;
  		$data['closed'] = $row->is_closed;
  		$data['closed_date'] = $row->occu_closure_date;
  		if($row->occu_closure_date=='0000-00-00')
  		{
  			$data['closed_date']='NA';
  		}
  		else {
  			$data['closed_date']=$row->occu_closure_date;
  		}
  		$data['beds_updated_date']=$row->beds_updated_date;

  	}
  	if($this->input->post('from')=="")
  	{
  		$data['from']=$from;
  	}
  	else
  	{
  		$data['from']=$this->input->post('from');
  	}

  	if($this->input->post('to')=="")
  	{
  		$data['to']=date('Y-m-d');
  	}
  	else
  	{
  		$data['to']=$this->input->post('to');
  	}

  	$this->load->model('occupier/occupier_model');
  	$data['occupier_records']=$this->occupier_model->get_records();

  	$this->load->model('occupier/occupier_model');
  	$ledger_id = $this->occupier_model->get_ledger_id_by_id_as_row($data['occupier_id']);

  	$this->load->model('accounts/debit_note');
  	$data['sandray_ledger_records'] =$this->debit_note->get_gen_ledger_records();
  	$data['occu_detail']=$this->debit_note->get_acc_details2();
  	$data['account_records'] = $this->debit_note->get_account_group_list();

    if($admin==1)
    {
      $data['user_id']="";

      $this->load->model('occupier/ledger_transaction_model');
      $data['ledger_transaction_records'] =$this->ledger_transaction_model->get_records_for_user_with_interest_debit($data['from'],$data['to'],$data['user_name']);
    }
    else
    {
      $this->load->model('occupier/occupier_model');
    	$data['user_id']=  $this->occupier_model->get_account_id_for_user();

      $this->load->model('occupier/ledger_transaction_model');
    	$data['ledger_transaction_records'] =$this->ledger_transaction_model->get_records_for_user_with_interest_debit($data['from'],$data['to'],$data['user_id']);
    }
  	$this->load->view('prints/print_my_ledger_details', $data);
  }

  function export_my_ledger_details()
  {
    $admin = $this->session->userdata('group_id');
    $data['title'] = "My-Ledger Details";

  	$data['from']=date('d-m-Y',strtotime($this->input->post('from')));;
  	$data['to']=date('d-m-Y',strtotime($this->input->post('to')));

    $data['type'] = $this->input->post('type');
  	$data['ledger_type'] = $this->input->post('ledger_type');
  	$data['occupier_id']=$this->input->post('occupier_id');
  	$data['period']=$this->input->post('period');
    $data['user_name'] =$this->input->post('user_name');

    $this->load->model('report_model/report_model');
		$data['print_company_name']=$this->report_model->get_company_details_print();

  	$this->load->model('report_model/report_model');
  	$data['company_records']=$this->report_model->get_company_details_print();

    $this->load->model('occupier/ledger_transaction_model');
		// $data['user_records'] = $this->ledger_transaction_model->get_userNaccountId();
    $data['user_records'] = $this->ledger_transaction_model->get_user_data();

  	$this->load->model('occupier/occupier_model');
  	$data['occupier_detail'] =  $this->occupier_model->get_occupier_all_details($data['occupier_id']);

  	foreach($data['occupier_detail'] as $row)
  	{
      $from = $row->occu_registration;
  		$data['beds'] = $row->beds_count;
  		$data['closed'] = $row->is_closed;
  		$data['closed_date'] = $row->occu_closure_date;
  		if($row->occu_closure_date=='0000-00-00')
  		{
  			$data['closed_date']='NA';
  		}
  		else {
  			$data['closed_date']=$row->occu_closure_date;
  		}
  		$data['beds_updated_date']=$row->beds_updated_date;

  	}
  	if($this->input->post('from')=="")
  	{
  		$data['from']=$from;
  	}
  	else
  	{
  		$data['from']=$this->input->post('from');
  	}

  	if($this->input->post('to')=="")
  	{
  		$data['to']=date('Y-m-d');
  	}
  	else
  	{
  		$data['to']=$this->input->post('to');
  	}

  	$this->load->model('occupier/occupier_model');
  	$data['occupier_records']=$this->occupier_model->get_records();

  	$this->load->model('occupier/occupier_model');
  	$ledger_id = $this->occupier_model->get_ledger_id_by_id_as_row($data['occupier_id']);

  	$this->load->model('accounts/debit_note');
  	$data['sandray_ledger_records'] =$this->debit_note->get_gen_ledger_records();
  	$data['occu_detail']=$this->debit_note->get_acc_details2();
  	$data['account_records'] = $this->debit_note->get_account_group_list();

    if($admin==1)
    {
      $data['user_id']="";

      $this->load->model('occupier/ledger_transaction_model');
      $data['ledger_transaction_records'] =$this->ledger_transaction_model->get_records_for_user_with_interest_debit($data['from'],$data['to'],$data['user_name']);
    }
    else
    {
      $this->load->model('occupier/occupier_model');
    	$data['user_id']=  $this->occupier_model->get_account_id_for_user();

      $this->load->model('occupier/ledger_transaction_model');
    	$data['ledger_transaction_records'] =$this->ledger_transaction_model->get_records_for_user_with_interest_debit($data['from'],$data['to'],$data['user_id']);
    }
  	$this->load->view('excel_reports/export_my_ledger_details', $data);
  }


  function remove_invoice_from_receipt()
  {
    $type = $this->input->post('post_id');
    $code = $this->input->post('code');

    $this->load->model('accounts/debit_note');
    $res=$this->debit_note->remove_invoice_from_receipt($type,$code);
    echo $res;
  }


  function export_pmc_receipt_list() // in use
  {
    $data['header']=$this->input->post('header');

    $this->load->model('division/pmc_division_model');
    $data['division_records'] =$this->pmc_division_model->get_records();

	$this->load->model('report_model/report_model');
	$data['print_company_name']=$this->report_model->get_company_details_print();
    // $data['bagreceipt']=$this->input->post('bagreceipt');
    if (isset($_POST['go'])) {
       
      $bagreceipt = $_POST['bagreceipt'];
  } else {
      
      $bagreceipt = 'NO';
  }
  $data['bagreceipt'] = $bagreceipt;

    $data['division_id']=$this->input->post('division_id');
    if($this->uri->segment(3))
    {
      $data['division_id']=$this->uri->segment(3);
      $data['from']=$this->uri->segment(4);
      $data['to']=$this->uri->segment(5);

    }
    else if($this->input->post('from'))
    {
      $data['from']=$this->input->post('from');
      $data['to']=$this->input->post('to');

    }
    else {
      $data['from']=date('Y-m-d');
      $data['to']=date('Y-m-d');
    }

    /*$data['from_email'] ="";
    $this->load->model('setup/setup_model');
    $data['email_records']=$this->setup_model->get_config_records(); */
 
   
    $this->load->model('accounts/debit_note');
    $data['receipt']=$this->debit_note->transport_receipt_list($data['from'],$data['to'],$data['bagreceipt']);

    $this->load->view('excel_reports/export_pmc_receipt_list', $data);

  }

    /////////////////////////////////// journal voucher Start////////////////////////////////////////

    function journal_voucher(){ //in use
      $data['title'] = "Journal Voucher";
      $this->load->model('accounts/debit_note');
      //$data['sandray_drcr_records'] =$this->debit_note->get_ledger_records_for_drcr();
      $data['sandray_drcr_records']=$this->debit_note->get_gen_ledger_records();
      $data['credit_record'] =$this->debit_note->get_ledger_record_credit();
      $data['main_content']='accounts/journal_voucher';
      $this->load->view('includes/template',$data);
    }
  
    function get_journal_voucher(){ //in use
      $data['title'] = "Journal Voucher";
      $this->load->model('accounts/debit_note');
      $id=$this->debit_note->add_journal_voucher();
      if($id!='')
      $this->session->set_flashdata('success', 'Record Successfully Saved');
      redirect('accounts/view_journal_voucher_list');
  
    }
    function view_journal_voucher_list(){ //in use
      $data['title'] = "Journal Voucher";
      if($this->input->post('from'))
      {
        $data['from']=$this->input->post('from');
        $data['to']=$this->input->post('to');
  
      }
      else {
        $data['from']=date('Y-m-d');
        $data['to']=date('Y-m-d');
      }
      $this->load->model('accounts/debit_note');
      $data['journal_voucher']=$this->debit_note->get_journal_voucher_records($data['from'],$data['to']);
      $data['main_content']='accounts/journal_voucher_list';
      $this->load->view('includes/template',$data);
    }
  
    function get_edit_journal_voucher() //in use
    {
      $data['title'] = "Journal Voucher";
      $this->load->model('accounts/debit_note');
      $data['journal_voucher_edit']=$this->debit_note->get_journal_voucher_records_by_id();
      $data['main_content']='accounts/edit_journal_voucher';
      $this->load->view('includes/template',$data);
    }
    function update_journal_voucher() //in use
    {
      $this->load->model('accounts/debit_note');
      $id= $this->debit_note->update_journal_voucher();
      if($id) {
        $this->session->set_flashdata('success', 'Data Updated successfully');
        redirect('accounts/view_journal_voucher_list');
      }
      else {
        $this->session->set_flashdata('error', 'Record Not Updated !! Duplicate Entry ');
        redirect('accounts/get_edit_journal_voucher');
      }
    }
  
    /////////////////////////////////// journal voucher End////////////////////////////////////////
  
  /************************ end CI Controller  ****************************************************/
}
?>
