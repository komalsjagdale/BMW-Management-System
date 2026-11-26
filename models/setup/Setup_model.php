<?php

	class Setup_model extends CI_Model {



	function delete_record()
	{
		$table_name= $this->input->post('table');
		$attribute= $this->input->post('key_name');
		$id= $this->input->post('post_id');
		$query= $this->db->query("delete from $table_name where $attribute='$id' ");
		if($query)
		{
			return true;
		}
		else {
		    return false;
		}

	}

	function delete_record2() {
		$table_name= $this->input->post('table');
		$attribute= $this->input->post('key_name');
		$id= $this->input->post('post_id');

		$id2= $this->input->post('post_id2');
		$table_name2= $this->input->post('table2');
		$attribute2= $this->input->post('key_name2');

		//$query1= $this->db->query("delete from $table_name2 where $attribute2='$id2' ");
		$query= $this->db->query("delete from $table_name where $attribute='$id' ");

		return true;
	}

    function delete_record3() {

        $id= $this->input->post('post_id');
        $table_name= $this->input->post('table');
        $attribute= $this->input->post('key_name');

        $id2= $this->input->post('post_id2');
        $table_name2= $this->input->post('table2');
        $attribute2= $this->input->post('key_name2');

        $id3= $this->input->post('post_id3');
        $table_name3= $this->input->post('table3');
        $attribute3= $this->input->post('key_name3');

        $query = $this->db->query("delete from $table_name where $attribute='$id' ");
        $query1 = $this->db->query("delete from $table_name2 where $attribute2='$id2' ");
        $query2 = $this->db->query("delete from $table_name3 where $attribute3='$id3' ");

        return true;
    }



	function delete_record_outward() {
		$table_name= $this->input->post('table');
		$attribute= $this->input->post('key_name');
		$id= $this->input->post('post_id');

		$id2= $this->input->post('post_id2');
		$table_name2= $this->input->post('table2');
		$attribute2= $this->input->post('key_name2');

		$query1= $this->db->query("delete from $table_name2 where $attribute2='$id2' ");
		$query= $this->db->query("delete from $table_name where $attribute='$id' ");

		return true;
	}


	function delete_record5() {

		$id= $this->input->post('post_id');
		$table_name= $this->input->post('table');
		$attribute= $this->input->post('key_name');

		$id2= $this->input->post('post_id2');
		$table_name2= $this->input->post('table2');
		$attribute2= $this->input->post('key_name2');

		$id3= $this->input->post('post_id3');
		$table_name3= $this->input->post('table3');
		$attribute3= $this->input->post('key_name3');

		$id4= $this->input->post('post_id4');
		$table_name4 = $this->input->post('table4');
		$attribute4= $this->input->post('key_name4');

		$id5 = $this->input->post('post_id5');
		$table_name5 = $this->input->post('table5');
		$attribute5 = $this->input->post('key_name5');

		$query =  $this->db->query("delete from $table_name where $attribute='$id' ");
		$query2 = $this->db->query("delete from $table_name2 where $attribute2='$id2' ");
		$query3 = $this->db->query("delete from $table_name3 where $attribute3='$id3' ");
		$query4 = $this->db->query("delete from $table_name4 where $attribute4='$id4' ");
		$query5 = $this->db->query("delete from $table_name5 where $attribute5='$id5' ");

		return true;
	}


	function update_record() {
		$table_name= $this->input->post('table1');
		$column= $this->input->post('column');
		$attribute= $this->input->post('key_name1');
		$id= $this->input->post('post_id1');
		$value= $this->input->post('value');
		$query= $this->db->query("update $table_name set $column='$value' where $attribute='$id' ");
		return true;
	}

	function update_mulrecord() {
		$id= $this->input->post('id');
		$table_name= $this->input->post('dbtable');
		$attribute= $this->input->post('key');
		$column= $this->input->post('c_name');
		$value= $this->input->post('c_value');
		$query= $this->db->query("update $table_name set $column='$value' where $attribute='$id' ");
		return true;
	}

	function reject_record() {
		$approved_by=$this->session->userdata('user_id');
		$table_name= $this->input->post('table');
		$attribute= $this->input->post('key_name');
		$id= $this->input->post('post_id');
		$page_id= $this->input->post('page_id');
		$page_url= $this->input->post('page_url');
		$reason= $this->input->post('reason');

		$value= $this->input->post('status_value');
		$query= $this->db->query("update $table_name set status=$value where $attribute=$id");
		$query1= $this->db->query("update budget_receipt_entry set status='c' where voucher_id='$id' and table_name='$table_name' ");
		$data = array(
		 	 'page_id'  => $page_id,
		 	 'page_url' => $page_url,
			 'record_id'  => $id,
		 	 'approved_by'  => $approved_by,
		 	 'status' => 'rejected',
		 	 'cancel_remark' =>$reason,
		 	 'level' => $value,
		 	 'approved_date'  => date('Y-m-d:h:i:s')
		);
		$this->db->insert('approval_history', $data);
		return true;
	}
	function approve_record()
	{
		$approved_by=$this->session->userdata('user_id');
		$table_name= $this->input->post('table');
		$attribute= $this->input->post('key_name');
		$id= $this->input->post('post_id');
		$page_id= $this->input->post('page_id');
		$page_url= $this->input->post('page_url');

		$this->load->model('Setup_model');
		$status = $this->Setup_model->get_status_level($table_name,$attribute,$id);

		$value= $this->input->post('status_value');
		$query= $this->db->query("update $table_name set status=$value where $attribute=$id ");

		$this->Setup_model->add_approval_history($page_id, $id, $approved_by, $status, $page_url);

		return $id;
	}

	function cancel_record() {
		$id= $this->input->post('post_id1');
		$table_name= $this->input->post('table1');
		$attribute= $this->input->post('key_name1');
		$column= $this->input->post('column');
		$value= $this->input->post('value');

		$query= $this->db->query("update $table_name set $column='$value' where $attribute='$id' ");

		$uid = $this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,3,$page_name[1],$table_name,$attribute,$id);
	}

	function cancel_voucher_record() {
		$id= $this->input->post('post_id1');
		$table_name= $this->input->post('table1');
		$attribute= $this->input->post('key_name1');
		$column= $this->input->post('column');
		$value= $this->input->post('value');
		$occupier_id= $this->input->post('occupier_id');
		$voucher_date= date('Y-m-d', strtotime($this->input->post('voucher_date')));
		$voucher_code= $this->input->post('voucher_code');

		$query= $this->db->query("update $table_name set $column='$value' where voucher_code='$voucher_code' and occupier_id='$occupier_id' and date(voucher_date)='$voucher_date'");

		$uid = $this->session->userdata('user_id');
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,3,$page_name[1],$table_name,$voucher_code,$voucher_code);
	}

	function delete_bag_stock()
	{
            $trans_id= $this->input->post('trans_id');
            $stocktypeCode= $this->input->post('typecode');
	    $query3= $this->db->query("delete from bagsstock where TransID = '$trans_id' and StockTypeCode='$stocktypeCode'");
	    return true;
	}
    function cancel_delete_barcode()
    {
        $id= $this->input->post('invoice_id');
        $narration= $this->input->post('narration');
        $barcode_type= $this->input->post('barcode_type');

        $query0= $this->db->query("select ID from barcodemaster where InvoiceID = '$id' and barcode_type='$barcode_type' ");
        $ID = $query0->row('ID');

        if($query0)
        {
        	$query1= $this->db->query("update voucher_transaction set cancel=1 where trans_id=$id and narration like '$narration%' ");

	    $uid = $this->session->userdata('user_id');
	    $page_name=explode('index.php/', $_SERVER['PHP_SELF']);
	    $ci = get_instance();
	    $ci->load->helper('log');
	    $log_msg=add_log_entry($uid,3,$page_name[1],'voucher_transaction','trans_id',$id);
	    $log_msg=add_log_entry($uid,3,$page_name[1],'barcodemaster','ID',$ID);

	    $query2= $this->db->query("delete from barcodemaster where ID = '$ID'");
            $query3= $this->db->query("delete from barcodedtls where ID = '$ID'");
            $query3= $this->db->query("delete from bagsstock where TransID = '$id' and StockTypeCode=2");
            return true;
        }
     }
     function cancel_delete_bag_purchase()
     {
        $id= $this->input->post('invoice_id');
        $narration= $this->input->post('narration');

	$query1= $this->db->query("update voucher_transaction set cancel=1 where trans_id=$id and trans_type like '$narration%' ");

	$query1= $this->db->query("select group_concat(purchase_trans_id)as trans_id from bag_purchase_transaction where purchase_id=$id ");
	$trID = $query1->row('trans_id');

	$query3= $this->db->query("delete from bagsstock where TransID in($trID) and StockTypeCode=1");

	    $uid = $this->session->userdata('user_id');
	    $page_name=explode('index.php/', $_SERVER['PHP_SELF']);
	    $ci = get_instance();
	    $ci->load->helper('log');
	    $log_msg=add_log_entry($uid,3,$page_name[1],'voucher_transaction','trans_id',$id);
	    return true;

       }

	function get_department_list()
	{
		$query=$this->db->query("select dept_name,dept_id from department_master order by dept_name");
		return $query->result();
	}

    function cancel_record2() {
        $table_name= $this->input->post('table');
        $attribute= $this->input->post('key_name');
        $id= $this->input->post('post_id');
		$cancel= $this->input->post('cancel');

        $table_name2= $this->input->post('table2');
        $attribute2= $this->input->post('key_name2');
		$cancel2= $this->input->post('cancel2');

        $query1= $this->db->query("update $table_name set $cancel=1 where $attribute='$id' ");
        $query2= $this->db->query("update $table_name2 set $cancel2=1 where $attribute2='$id' ");

        return true;
    }

	function get_config_records()
	{
		$query=$this->db->query("select * from email_configuration");
		return $query->result();

	}

	function get_email_config_records_by_id($id)
	{
	    //$query=$this->db->query("select * from email_configuration where econfig_id=''");
	    $query=$this->db->query("select * from email_configuration ");
	    return $query->result();

	}

	function get_sms_template($id)
	{
		$query=$this->db->query("select sms_body from sms_template where id='$id'");
		return $query->row('sms_body');
	}
	function get_sms_template_id($id)
	{
		$query=$this->db->query("select template_id from sms_template where id='$id'");
		return $query->row('template_id');
	}

	function get_sms_config_records()
	{
		$query=$this->db->query("select * from sms_configuration");
		return $query->result();
	}
}
?>
