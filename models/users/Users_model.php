<?php

    class Users_model extends CI_Model {
        
        function validate_occupier_credentials() {
            $cust_code =$this->input->post('cust_code');
            $pass =$this->input->post('password');      
            $query= $this->db->query("select * from validate_occupier where cust_no='$cust_code' and password='$pass'");
            return $query->result();
        }
        
        function transport_receipt_list() {
            $id = $this->uri->segment('3');
            $query =$this -> db -> query ("select v.*, account_name from voucher_transaction v,general_ledger l where v.account_id=l.account_id and voucher_type='R' and v.occupier_id = '$id' group by voucher_code");
            return $query -> result();
        }
        
        function get_direct_occupier_print_invoice() {
            $id = $this->uri->segment('3');
            $query=$this->db->query("select cust_code,occu_name,FromDate,ToDate,InvoiceDate,InvoiceCode,InvoiceID,GrandTotal from       
            invoice_master i,bmwregistration r where r.occupier_id=i.occupier_id and status='G' and InvoiceCode like '%S%' and r.occupier_id = '$id' group by invoiceid order by cust_code");     
            return $query->result();
        }   
    
    
    
}?>