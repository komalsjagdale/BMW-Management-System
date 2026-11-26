<?php
    date_default_timezone_set('Asia/Kolkata');
class monthly_inv_model extends CI_Model {
function get_pmc_inv_code($from_date,$to_date,$type)
{
    $query=$this->db->query("select InvoiceNo from pespl_to_pmc_header where InvType='$type' and (date(InvoiceFrom) between '$from_date' and '$to_date' or date(InvoiceTo) between '$from_date' and '$to_date') order by invoicedate desc");
    return $query->result();
}

function get_invoice_no($code,$from_date,$to_date,$type)
   {
        $query=$this->db->query("select InvoiceNo,InvoiceId from pespl_to_pmc_header where (date(InvoiceFrom) between '$from_date' and '$to_date' or date(InvoiceTo) between '$from_date' and '$to_date') and InvType='$type' and InvoiceNo like '%$code%' limit 10");
        return $query->result();
   }

function get_pmc_yearly_records($from_date,$to_date)
{

  $query=$this->db->query("select count(*) as cat_cnt,sum(GrandTotal) as amount,occu_category,charges as subtotal,sum(BedStrength) as beds_count, BedRate as bed_rate from invoice_master im, bmwregistration r
        where im.CustomerID=r.occupier_id and date(FromDate) between '$from_date' and '$to_date' and occu_registration not between '$from_date' and '$to_date' and (invoicecode like 'PMC/__________________' or invoicecode like 'PMC/______________________') and pespl_in_code='G'
        group by occu_category order by cust_code");

  /*  $query=$this->db->query("select one.cat_cnt,one.amount,one.occu_category,one.subtotal,one.beds_count, one.bed_rate,two.gen_count
        from (select count(*) as cat_cnt,sum(GrandTotal) as amount,occu_category,subtotal,sum(BedStrength) as beds_count, BedRate as bed_rate from invoice_master im, bmwregistration r
        where im.CustomerID=r.occupier_id and date(FromDate) between '$from_date' and '$to_date' and invoicecode like 'PMC/__________________'
        group by occu_category order by cust_code ) as one left join
        (select count(*) as gen_count from pespl_to_pmc_header where ((date(InvoiceFrom) between '$from_date' and '$to_date')
         OR (date(InvoiceTo) between '$from_date' and '$to_date')) and (InvType='Y' or InvType='E')
         ) as two on (1=1);");

/*    $query=$this->db->query("select one.occupier_id,one.occu_category,one.occu_acti_date,two.invdate,one.amount from (select occupier_id,occu_acti_date,GrandTotal as amount,occu_category,subtotal,BedStrength as beds_count,BedRate as bed_rate from invoice_master i, bmwregistration r where i.CustomerID = r.occupier_id and date(FromDate) between '$from_date' and '$to_date' and invoicecode like 'PMC/__________________') as one join (select max(date(InvoiceDate)) as invdate from pespl_to_pmc_header where date(InvoiceFrom) between '$from_date' and '$to_date') as two on (one.occu_acti_date > two.invdate);");
*/
        return $query->result();
}
function get_edit_pmc_yearly_records($id,$type)
{
 $query=$this->db->query("select excess_wt,ph.InvoiceId as invoiceid,InvoiceNo as invcode,date(InvoiceDate) as invdate,CategoryId as occu_category,Description,Quantity,Rate,Amount as amount,date(invoicefrom) as from_date ,date(invoiceto) as to_date,SubTotal as subtotal,interest,bed_count,CustcodeFrom,CustcodeTo
						 from pespl_to_pmc_details pd,pespl_to_pmc_header ph where
    					 ph.InvoiceID=pd.InvoiceID and ph.InvoiceNo='$id' and InvType='$type'");
    return $query->result();

}
function get_pmc_yearly_records_new_registered($from_date,$to_date)
{

  $query=$this->db->query("select sum(GrandTotal) as amount,occu_category,subtotal,sum(BedStrength) as beds_count, BedRate as bed_rate from invoice_master im, bmwregistration r
        where im.CustomerID=r.occupier_id and date(FromDate) between '$from_date' and '$to_date' and occu_registration between '$from_date' and '$to_date' and invoicecode like 'PMC/__________________' and pespl_in_code='G'
        group by cust_code order by cust_code");

  /*  $query=$this->db->query("select one.cat_cnt,one.amount,one.occu_category,one.subtotal,one.beds_count, one.bed_rate,two.gen_count
        from (select count(*) as cat_cnt,sum(GrandTotal) as amount,occu_category,subtotal,sum(BedStrength) as beds_count, BedRate as bed_rate from invoice_master im, bmwregistration r
        where im.CustomerID=r.occupier_id and date(FromDate) between '$from_date' and '$to_date' and invoicecode like 'PMC/__________________'
        group by occu_category order by cust_code ) as one left join
        (select count(*) as gen_count from pespl_to_pmc_header where ((date(InvoiceFrom) between '$from_date' and '$to_date')
         OR (date(InvoiceTo) between '$from_date' and '$to_date')) and (InvType='Y' or InvType='E')
         ) as two on (1=1);");

/*    $query=$this->db->query("select one.occupier_id,one.occu_category,one.occu_acti_date,two.invdate,one.amount from (select occupier_id,occu_acti_date,GrandTotal as amount,occu_category,subtotal,BedStrength as beds_count,BedRate as bed_rate from invoice_master i, bmwregistration r where i.CustomerID = r.occupier_id and date(FromDate) between '$from_date' and '$to_date' and invoicecode like 'PMC/__________________') as one join (select max(date(InvoiceDate)) as invdate from pespl_to_pmc_header where date(InvoiceFrom) between '$from_date' and '$to_date') as two on (one.occu_acti_date > two.invdate);");
*/
        return $query->result();
}

function get_pmc_excess_records($month)
{

$month=$this->input->post('month');
$from_date =date('Y-m-01',strtotime($month));
$to_date =date('Y-m-t',strtotime($month));

        $query=$this->db->query("select count(*) as cat_cnt,sum(GrandTotal) as amount,occu_category,subtotal,sum(BedStrength) as beds_count, BedRate as bed_rate,sum(ExcessWeightRecd) as excess_wt,ExcessRate as excess_rate,sum(ExcessAmt) as excess_amount,sum(Interest) as interest from invoice_master im, bmwregistration r
        where im.CustomerID=r.occupier_id and date(FromDate) between '$from_date' and '$to_date' and invoicecode like 'PMC/%EX%' and ExcessWeightRecd>0 and pespl_in_code='G'
        group by occu_category order by cust_code;");

        return $query->result();
}

function get_pmc_interest_records($month)
{

$month=$this->input->post('month');
$from_date =date('Y-m-01',strtotime($month));
$to_date =date('Y-m-t',strtotime($month));

        $query=$this->db->query("select count(*) as cat_cnt,sum(GrandTotal) as amount,occu_category,subtotal,sum(BedStrength) as beds_count, BedRate as bed_rate,sum(ExcessWeightRecd) as excess_wt,ExcessRate as excess_rate,sum(ExcessAmt) as excess_amount,sum(Interest) as interest from invoice_master im, bmwregistration r
        where im.CustomerID=r.occupier_id and date(FromDate) between '$from_date' and '$to_date' and invoicecode like 'PMC/%EX%' and pespl_in_code='G' and Interest >0
        group by occu_category order by cust_code;");

        return $query->result();
}

function get_new_registration_records($month)
{

$month=$this->input->post('month');
$from_date =date('Y-m-01',strtotime($month));
$to_date =date('Y-m-t',strtotime($month));

        $query=$this->db->query("select count(*) as cat_cnt,sum(GrandTotal) as amount,occu_category,charges as subtotal,sum(BedStrength) as beds_count, BedRate as bed_rate,sum(ExcessWeightRecd) as excess_wt,ExcessRate as excess_rate,sum(ExcessAmt) as excess_amount,sum(Interest) as interest from invoice_master im, bmwregistration r
        where im.CustomerID=r.occupier_id and date(FromDate) between '$from_date' and '$to_date' and occu_registration between '$from_date' and '$to_date' and (invoicecode like 'PMC/__________________' or invoicecode like 'PMC/______________________') and pespl_in_code='G'
        group by occu_category order by cust_code;");

        return $query->result();
}

function get_invoice_code($from_date,$to_date)
{
    $query=$this->db->query("select coalesce(max(InvoiceFID),0)+1 as invoiceno from pespl_to_pmc_header where (InvType='Y' or InvType='E' or InvType='I')  and (date(InvoiceFrom) between '$from_date' and '$to_date' or date(InvoiceTo) between '$from_date' and '$to_date')");
    return $query->row('invoiceno');
}
function get_invoice_number()
{
    $query=$this->db->query('select max(InvoiceID)+1 as invoiceno from pespl_to_pmc_header;');
    return $query->row('invoiceno');
}
function get_category_name($id)
{
$query=$this->db->query("select category_name from category_data_entity where cat_id='$id' ");
    return $query->row('category_name');
}
function add_pmc_yearly_records()
{
$invoiceid=$this->monthly_inv_model->get_invoice_number();
$from_date=$this->input->post('from_date');
$to_date=$this->input->post('to_date');
$invoice_code=$this->input->post('invoice_no');
$subtotal=$this->input->post('sub_total');
$total=$this->input->post('rounded_total');
$inv_date=$this->input->post('invoice_date');
$invoice_finid=$this->input->post('invoice_finid');

 $this->load->model('pmc/invoices/monthly_inv_model');
  $data['yearly_records']=$this->monthly_inv_model->get_pmc_yearly_records($from_date,$to_date);

 foreach ($data['yearly_records'] as $row) {

              $category_name=$this->monthly_inv_model->get_category_name($row->occu_category);
            if($row->occu_category=='1')
            {
                $quantity=$row->beds_count;
                $rate=$row->bed_rate;
            }
            else {
            	$quantity=$row->cat_cnt;
            	$rate=$row->subtotal;
            }

            $data = array(

                                'InvoiceID' => $invoiceid,
                                'CategoryId' => $row->occu_category,
                                'Description' => $category_name,
                                'Quantity' => $row->cat_cnt,
                                'Rate' => $rate,
                                'Amount'=>$row->amount,
                                'bed_count'=>$row->beds_count

                            );
                    $this->db->insert('pespl_to_pmc_details', $data);
             }

        $data = array(

                                'InvoiceID' => $invoiceid,
                                'InvoiceFID' => $invoice_finid,
                                'InvoiceNo' => $invoice_code,
                                'InvoiceDate' =>$inv_date,
                                'InvoiceFrom' => $from_date,
                                'InvoiceTo'=>$to_date,
                                'SubTotal' => $subtotal,
                                'NetTotal' => $total,
                                'InvType' => 'Y'



                            );
                    $this->db->insert('pespl_to_pmc_header', $data);
   $whichinvoice='PMC/__________________';
$whichinvoice_dp='PMC/______________________';
$this->monthly_inv_model->update_pespl_inv_code_yearly($invoice_code,$from_date,$to_date,$whichinvoice,$whichinvoice_dp);

$inv_rec="Invoice No:$invoiceid | Invoice Code:$invoice_code | Invoice Date:$inv_date | Invoice Amount:$subtotal";

        $user_se_id=$this->session->userdata('user_id');
        $session_id=$this->session->userdata('session_id');
        $ci = get_instance();
        $ci->load->helper('log');
        add_record($user_se_id,$session_id,'pespl_to_pmc_header,pespl_to_pmc_details','Complete Yearly Invoice Of PMC Occupier',$inv_rec,'Pespl To Pmc Invoice is Generated ','');

return $invoiceid;
}

function add_excess_monthly_records()
{
    $month=$this->input->post('month');
    $invoiceid=$this->monthly_inv_model->get_invoice_number();
    $from_date =date('Y-m-01',strtotime($month));
    $to_date =date('Y-m-t',strtotime($month));
    $invoice_code=$this->input->post('invoice_no');
    $subtotal=$this->input->post('sub_total');
    $total=$this->input->post('rounded_total');
    $inv_date=$this->input->post('invoice_date');
    $invoice_finid=$this->input->post('invoice_finid');

 $this->load->model('pmc/invoices/monthly_inv_model');
 $data['yearly_records']=$this->monthly_inv_model->get_new_registration_records($month);


// for new registration
 foreach ($data['yearly_records'] as $row) {

              $category_name=$this->monthly_inv_model->get_category_name($row->occu_category);
              if($row->occu_category=='1')
            {
                $rate=$row->bed_rate;
            }
            else {
                $rate=$row->subtotal;
            }

            $data = array(

                                'InvoiceID' => $invoiceid,
                                'CategoryId' => $row->occu_category,
                                'Description' => $category_name,
                                'bed_count'=>$row->beds_count,
                                'Quantity' => $row->cat_cnt,
                                'Rate' => $rate,
                                'interest'=>'',
                                'Amount'=>$row->amount

                            );
                    $this->db->insert('pespl_to_pmc_details', $data);
             }
$whichinvoice='PMC/__________________';
$this->monthly_inv_model->update_pespl_inv_code_new_reg($invoice_code,$from_date,$to_date,$whichinvoice);
// for excess weight
$this->load->model('pmc/invoices/monthly_inv_model');
$data['excess_records']=$this->monthly_inv_model->get_pmc_excess_records($month);
 foreach ($data['excess_records'] as $r1) {

              $category_name=$this->monthly_inv_model->get_category_name($r1->occu_category);

            $data = array(

                                'InvoiceID' => $invoiceid,
                                'CategoryId' => $r1->occu_category,
                                'Description' => $category_name,
                                'Quantity'=>$r1->cat_cnt,
                                'excess_wt' => $r1->excess_wt,
                                'Rate' => $r1->excess_rate,
                                'interest'=>'',
                                'Amount'=>$r1->excess_amount

                            );
                    $this->db->insert('pespl_to_pmc_details', $data);
             }
//for interest
$this->load->model('pmc/invoices/monthly_inv_model');
$data['interest_records']=$this->monthly_inv_model->get_pmc_interest_records($month);
 foreach ($data['interest_records'] as $r2) {

              $category_name=$this->monthly_inv_model->get_category_name($r2->occu_category);

            $data = array(

                                'InvoiceID' => $invoiceid,
                                'CategoryId' => $r2->occu_category,
                                'Description' => $category_name,
                                'Quantity' => $r2->cat_cnt,
                                'Rate' => '',
                                'interest'=>$r2->interest,
                                'Amount'=>''

                            );
                    $this->db->insert('pespl_to_pmc_details', $data);
             }

        $data = array(

                                'InvoiceID' => $invoiceid,
                                'InvoiceFID' => $invoice_finid,
                                'InvoiceNo' => $invoice_code,
                                'InvoiceDate' =>$inv_date,
                                'InvoiceFrom' => $from_date,
                                'InvoiceTo'=>$to_date,
                                'SubTotal' => $subtotal,
                                'NetTotal' => $total,
                                'InvType' => 'E'


                            );
                    $this->db->insert('pespl_to_pmc_header', $data);
                    $whichinvoice='PMC/%EX%';
$this->monthly_inv_model->update_pespl_inv_code($invoice_code,$from_date,$to_date,$whichinvoice);

$inv_rec="Invoice No:$invoiceid | Invoice Code:$invoice_code | Invoice Date:$inv_date | Invoice Amount:$subtotal";

        $user_se_id=$this->session->userdata('user_id');
        $session_id=$this->session->userdata('session_id');
        $ci = get_instance();
        $ci->load->helper('log');
        add_record($user_se_id,$session_id,'pespl_to_pmc_header,pespl_to_pmc_details','Monthly Invoice Of PMC Occupier (Prorata+Excess wt+Interest)',
                    $inv_rec,'Pespl To Pmc Invoice is Generated ','');


return $invoiceid;
}

function update_pespl_inv_code($inv_code,$from_date,$to_date,$whichinvoice)
{
    $query=$this->db->query("update invoice_master im set pespl_in_code='$inv_code' where ((date(ToDate) between '$from_date' and '$to_date')
          OR (date(FromDate) between '$from_date' and '$to_date')) and InvoiceCode like '$whichinvoice' and pespl_in_code='G'");

}
function update_pespl_inv_code_yearly($inv_code,$from_date,$to_date,$whichinvoice,$whichinvoice_dp)
{
    $query=$this->db->query("update invoice_master im, bmwregistration r set pespl_in_code='$inv_code' where r.occupier_id=im.CustomerId and occu_registration not between '$from_date' and '$to_date' and ((date(ToDate) between '$from_date' and '$to_date')
          OR (date(FromDate) between '$from_date' and '$to_date')) and (InvoiceCode like '$whichinvoice' or InvoiceCode like '$whichinvoice_dp') and pespl_in_code='G'");

}
function update_pespl_inv_code_new_reg($inv_code,$from_date,$to_date,$whichinvoice)
{

     $query=$this->db->query("update invoice_master i,bmwregistration r  set pespl_in_code='$inv_code' where r.occupier_id=i.CustomerId and r.occu_registration between '$from_date' and '$to_date' and ((date(ToDate) between '$from_date' and '$to_date')
          OR (date(FromDate) between '$from_date' and '$to_date')) and InvoiceCode like '$whichinvoice' and pespl_in_code='G'");
}
function get_pmc_yearly_records_print($id)
{
    $query=$this->db->query("select ph.InvoiceId as invoiceid,InvoiceNo as invcode,date(InvoiceDate) as invdate,CategoryId,Description,Quantity,Rate,Amount as amount,date(invoicefrom) as from_date ,date(invoiceto) as to_date,SubTotal as subtotal,interest,bed_count,excess_wt from pespl_to_pmc_details pd,pespl_to_pmc_header ph where
    ph.InvoiceID=pd.InvoiceID and ph.InvoiceId='$id'");
    return $query->result();
}

function get_print_annexure($id,$category)
{

    $query=$this->db->query("select c.category_name as cat_name,d.name as div_name,occupier_id,cust_code,occu_name,date(FromDate) as from_date, date(ToDate) as to_date,
            date(InvoiceDate) as invoice_date,InvoiceCode,GrandTotal as total,Interest,InterestPer,
            ExcessWeightRecd as excess_wt,ExcessRate as excess_rate,ExcessAmt,i.BedRate as bed_rate,i.BedStrength,SubTotal,i.charges,subtotal,occu_category from
            invoice_master i,bmwregistration r ,division_data_entity d,category_data_entity c
            where r.occupier_id=i.CustomerID and r.occu_division=d.div_id and r.occu_category=c.cat_id
            and pespl_in_code='$id' and r.occu_category='$category' order by cust_code ");

            return $query->result();
}
function get_print_excess_annexure($id,$category)
{

list($category_id, $cond) =explode("-",$category);

        if($cond=='n' )
         $condition="and invoicecode like 'PMC/__________________'";
        else
          $condition='';
        if($cond=='e')
         $excondition="and invoicecode like 'PMC/%EX%' and ExcessWeightRecd >0 ";
        else
         $excondition='';
         if($cond=='i')
        $incondition="and interest >0";
        else
        $incondition='';
    $query=$this->db->query("select '$cond' as type, c.category_name as cat_name,d.name as div_name,occupier_id,cust_code,occu_name,date(FromDate) as from_date, date(ToDate) as to_date,
            date(InvoiceDate) as invoice_date,InvoiceCode,GrandTotal as total,Interest,InterestPer,
            ExcessWeightRecd as excess_wt,ExcessRate as excess_rate,ExcessAmt,i.BedRate as bed_rate,i.BedStrength,SubTotal,i.charges,subtotal,occu_category from
            invoice_master i,bmwregistration r ,division_data_entity d,category_data_entity c
            where r.occupier_id=i.CustomerID and r.occu_division=d.div_id and r.occu_category=c.cat_id
            and pespl_in_code='$id' and r.occu_category='$category_id' $condition $excondition $incondition order by cust_code ");

            return $query->result();
}

// pmc owned invoiceing starts

function get_edit_monthly_records()
{
    $query=$this->db->query("");
}

    function get_pmc_owned_hces_records($from_date,$to_date)
    {

  $query=$this->db->query("select count(*) as cat_cnt,sum(GrandTotal) as amount,occu_category,charges as subtotal,sum(BedCount) as beds_count, BedRate as bed_rate from pmc_owned_invoice_master im, bmwregistration r
        where im.CustomerID=r.occupier_id and date(FromDate) between '$from_date' and '$to_date' and occu_registration not between '$from_date' and '$to_date' and invoicecode like 'POHCE/__________________' and pespl_in_code='G'
        group by occu_category order by cust_code");

        return $query->result();
    }

    function add_pmc_own_yr_records()
    {
        $invoiceid=$this->monthly_inv_model->get_invoice_number();
        $from_date=$this->input->post('from_date');
        $to_date=$this->input->post('to_date');
        $invoice_code=$this->input->post('invoice_no');
        $subtotal=$this->input->post('sub_total');
        $total=$this->input->post('rounded_total');
        $inv_date=$this->input->post('invoice_date');
        $invoice_finid=$this->input->post('invoice_finid');

         $this->load->model('pmc/invoices/monthly_inv_model');
          $data['records']=$this->monthly_inv_model->get_pmc_owned_hces_records($from_date,$to_date);

         foreach ($data['records'] as $row) {

                      $category_name=$this->monthly_inv_model->get_category_name($row->occu_category);
                    if($row->occu_category=='1')
                    {
                        $quantity=$row->beds_count;
                        $rate=$row->bed_rate;
                    }
                    else {
                        $quantity=$row->cat_cnt;
                        $rate=$row->subtotal;
                    }

                    $data = array(

                                        'InvoiceID' => $invoiceid,
                                        'CategoryId' => $row->occu_category,
                                        'Description' => $category_name,
                                        'Quantity' => $row->cat_cnt,
                                        'Rate' => $rate,
                                        'Amount'=>$row->amount,
                                        'bed_count'=>$row->beds_count

                                    );
                            $this->db->insert('pespl_to_pmc_details', $data);
                     }

                $data = array(

                                        'InvoiceID' => $invoiceid,
                                        'InvoiceFID' => $invoice_finid,
                                        'InvoiceNo' => $invoice_code,
                                        'InvoiceDate' =>$inv_date,
                                        'InvoiceFrom' => $from_date,
                                        'InvoiceTo'=>$to_date,
                                        'SubTotal' => $subtotal,
                                        'NetTotal' => $total,
                                        'InvType' => 'Y'



                                    );
                            $this->db->insert('pespl_to_pmc_header', $data);
        $whichinvoice='POHCE/__________________';
        $this->monthly_inv_model->update_pmc_owned_inv_code($invoice_code,$from_date,$to_date,$whichinvoice);

        $inv_rec="Invoice No:$invoiceid | Invoice Code:$invoice_code | Invoice Date:$inv_date | Invoice Amount:$subtotal";

        $user_se_id=$this->session->userdata('user_id');
        $session_id=$this->session->userdata('session_id');
        $ci = get_instance();
        $ci->load->helper('log');
        add_record($user_se_id,$session_id,'pespl_to_pmc_header,pespl_to_pmc_details','Complete Yearly Invoice Of PMC OWNED HCEs',$inv_rec,'Pespl To Pmc Invoice is Generated ','');


        return $invoiceid;
    }

    function update_pmc_owned_inv_code($inv_code,$from_date,$to_date,$whichinvoice)
    {

     $query=$this->db->query("update pmc_owned_invoice_master i,bmwregistration r  set pespl_in_code='$inv_code' where r.occupier_id=i.CustomerId and r.occu_registration not between '$from_date' and '$to_date' and ((date(ToDate) between '$from_date' and '$to_date')
          OR (date(FromDate) between '$from_date' and '$to_date')) and InvoiceCode like '$whichinvoice' and pespl_in_code='G'");
    }

    function update_pmc_owned_inv_code_new_reg($inv_code,$from_date,$to_date,$whichinvoice)
    {
     $query=$this->db->query("update pmc_owned_invoice_master i,bmwregistration r  set pespl_in_code='$inv_code' where r.occupier_id=i.CustomerId and r.occu_registration between '$from_date' and '$to_date' and ((date(ToDate) between '$from_date' and '$to_date')
          OR (date(FromDate) between '$from_date' and '$to_date')) and InvoiceCode like '$whichinvoice' and pespl_in_code='G'");
    }

    function get_pmc_owned_annexure($id,$category)
    {

    $query=$this->db->query("select c.category_name as cat_name,d.name as div_name,occupier_id,cust_code,occu_name,date(FromDate) as from_date, date(ToDate) as to_date,
            date(InvoiceDate) as invoice_date,InvoiceCode,GrandTotal as total,Interest,ExcessWt as excess_wt,ExcessRate as excess_rate,ExcessAmount ,i.BedRate as bed_rate,i.BedCount,SubTotal,i.charges,subtotal,occu_category from
            pmc_owned_invoice_master i,bmwregistration r ,division_data_entity d,category_data_entity c
            where r.occupier_id=i.CustomerID and r.occu_division=d.div_id and r.occu_category=c.cat_id
            and pespl_in_code='$id' and r.occu_category='$category' order by cust_code ");

            return $query->result();
    }

    function get_print_omc_owned_excess_annexure($id,$category)
    {

list($category_id, $cond) =explode("-",$category);

        if($cond=='n' )
         $condition="and invoicecode like 'POHCE/__________________'";
        else
          $condition='';
        if($cond=='e')
         $excondition="and invoicecode like 'POHCE/%EX%'";
        else
         $excondition='';
         if($cond=='i')
        $incondition="and interest >0";
        else
        $incondition='';
    $query=$this->db->query("select '$cond' as type, c.category_name as cat_name,d.name as div_name,occupier_id,cust_code,occu_name,date(FromDate) as from_date, date(ToDate) as to_date,
            date(InvoiceDate) as invoice_date,InvoiceCode,GrandTotal as total,Interest,
            ExcessWt as excess_wt,ExcessRate as excess_rate,ExcessAmount,i.BedRate as bed_rate,i.BedCount,SubTotal,i.charges,subtotal,occu_category from
            pmc_owned_invoice_master i,bmwregistration r ,division_data_entity d,category_data_entity c
            where r.occupier_id=i.CustomerID and r.occu_division=d.div_id and r.occu_category=c.cat_id
            and pespl_in_code='$id' and r.occu_category='$category_id' $condition $excondition $incondition order by cust_code ");

            return $query->result();
    }

    function get_pmc_owned_invoice_code($from_date,$to_date)
    {
    $query=$this->db->query("select coalesce(max(InvoiceFID),0)+1 as invoiceno from pespl_to_pmc_header where (InvType='PY' or InvType='PE' or InvType='PI') and (date(InvoiceFrom) between '$from_date' and '$to_date' or date(InvoiceTo) between '$from_date' and '$to_date') ");
    return $query->row('invoiceno');
    }

    function get_pmc_owned_excess_records($month)
    {

        $month=$this->input->post('month');
        $from_date =date('Y-m-01',strtotime($month));
        $to_date =date('Y-m-t',strtotime($month));

        $query=$this->db->query("select count(*) as cat_cnt,sum(GrandTotal) as amount,occu_category,subtotal,sum(BedCount) as beds_count, BedRate as bed_rate,sum(ExcessWt) as excess_wt,ExcessRate as excess_rate,sum(ExcessAmount) as excess_amount,sum(Interest) as interest from pmc_owned_invoice_master im, bmwregistration r
        where im.CustomerID=r.occupier_id and date(FromDate) between '$from_date' and '$to_date' and invoicecode like 'POHCE/%EX%' and pespl_in_code='G'
        group by occu_category order by cust_code;");

        return $query->result();
    }

function get_pmc_owned_interest_records($month)
    {

        $month=$this->input->post('month');
        $from_date =date('Y-m-01',strtotime($month));
        $to_date =date('Y-m-t',strtotime($month));

        $query=$this->db->query("select count(*) as cat_cnt,sum(GrandTotal) as amount,occu_category,subtotal,sum(BedCount) as beds_count, BedRate as bed_rate,sum(ExcessWt) as excess_wt,ExcessRate as excess_rate,sum(ExcessAmount) as excess_amount,sum(Interest) as interest from pmc_owned_invoice_master im, bmwregistration r
        where im.CustomerID=r.occupier_id and date(FromDate) between '$from_date' and '$to_date' and invoicecode like 'POHCE/%EX%' and pespl_in_code='G' and Interest >0
        group by occu_category order by cust_code;");

        return $query->result();
    }

function get_pmc_owned_new_registration_records($month)
    {

    $month=$this->input->post('month');
    $from_date =date('Y-m-01',strtotime($month));
    $to_date =date('Y-m-t',strtotime($month));

        $query=$this->db->query("select count(*) as cat_cnt,sum(GrandTotal) as amount,occu_category,charges as subtotal,sum(BedCount) as beds_count, BedRate as bed_rate,sum(ExcessWt) as excess_wt,ExcessRate as excess_rate,sum(ExcessAmount) as excess_amount,sum(Interest) as interest from pmc_owned_invoice_master im, bmwregistration r
        where im.CustomerID=r.occupier_id and date(FromDate) between '$from_date' and '$to_date' and occu_registration between '$from_date' and '$to_date' and invoicecode like 'POHCE/__________________' and pespl_in_code='G'
        group by occu_category order by cust_code;");

        return $query->result();
    }

    function add_pmc_owned_excess_records()
    {
    $month=$this->input->post('month');
    $invoiceid=$this->monthly_inv_model->get_invoice_number();
    $from_date =date('Y-m-01',strtotime($month));
    $to_date =date('Y-m-t',strtotime($month));
    $invoice_code=$this->input->post('invoice_no');
    $subtotal=$this->input->post('sub_total');
    $total=$this->input->post('rounded_total');
    $inv_date=$this->input->post('invoice_date');
    $invoice_finid=$this->input->post('invoice_finid');

     $this->load->model('pmc/invoices/monthly_inv_model');
     $data['yearly_records']=$this->monthly_inv_model->get_pmc_owned_new_registration_records($month);


// for new registration
 foreach ($data['yearly_records'] as $row) {

              $category_name=$this->monthly_inv_model->get_category_name($row->occu_category);
              if($row->occu_category=='1')
            {
                $rate=$row->bed_rate;
            }
            else {
                $rate=$row->subtotal;
            }

            $data = array(

                                'InvoiceID' => $invoiceid,
                                'CategoryId' => $row->occu_category,
                                'Description' => $category_name,
                                'bed_count'=>$row->beds_count,
                                'Quantity' => $row->cat_cnt,
                                'Rate' => $rate,
                                'interest'=>'',
                                'Amount'=>$row->amount

                            );
                    $this->db->insert('pespl_to_pmc_details', $data);
             }
    $whichinvoice='POHCE/__________________';
    $this->monthly_inv_model->update_pmc_owned_inv_code_new_reg($invoice_code,$from_date,$to_date,$whichinvoice);
    // for excess weight
    $this->load->model('pmc/invoices/monthly_inv_model');
    $data['excess_records']=$this->monthly_inv_model->get_pmc_owned_excess_records($month);
 foreach ($data['excess_records'] as $r1) {

              $category_name=$this->monthly_inv_model->get_category_name($r1->occu_category);

            $data = array(

                                'InvoiceID' => $invoiceid,
                                'CategoryId' => $r1->occu_category,
                                'Description' => $category_name,
                                'Quantity'=>$r1->cat_cnt,
                                'excess_wt' => $r1->excess_wt,
                                'Rate' => $r1->excess_rate,
                                'interest'=>'',
                                'Amount'=>$r1->excess_amount

                            );
                    $this->db->insert('pespl_to_pmc_details', $data);
             }
//for interest
$this->load->model('pmc/invoices/monthly_inv_model');
$data['interest_records']=$this->monthly_inv_model->get_pmc_owned_interest_records($month);
 foreach ($data['interest_records'] as $r2) {

              $category_name=$this->monthly_inv_model->get_category_name($r2->occu_category);

            $data = array(

                                'InvoiceID' => $invoiceid,
                                'CategoryId' => $r2->occu_category,
                                'Description' => $category_name,
                                'Quantity' => $r2->cat_cnt,
                                'Rate' => '',
                                'interest'=>$r2->interest,
                                'Amount'=>''

                            );
                    $this->db->insert('pespl_to_pmc_details', $data);
             }

        $data = array(

                                'InvoiceID' => $invoiceid,
                                'InvoiceFID' => $invoice_finid,
                                'InvoiceNo' => $invoice_code,
                                'InvoiceDate' =>$inv_date,
                                'InvoiceFrom' => $from_date,
                                'InvoiceTo'=>$to_date,
                                'SubTotal' => $subtotal,
                                'NetTotal' => $total,
                                'InvType' => 'PE'


                            );
                    $this->db->insert('pespl_to_pmc_header', $data);
                    $whichinvoice='POHCE/%EX%';
                 $this->monthly_inv_model->update_pmc_owned_inv_code($invoice_code,$from_date,$to_date,$whichinvoice);

               $inv_rec="Invoice No:$invoiceid | Invoice Code:$invoice_code | Invoice Date:$inv_date | Invoice Amount:$subtotal";

                $user_se_id=$this->session->userdata('user_id');
                $session_id=$this->session->userdata('session_id');
                $ci = get_instance();
                $ci->load->helper('log');
                add_record($user_se_id,$session_id,'pespl_to_pmc_header,pespl_to_pmc_details','PMC Owned Monthly Invoice(Prorata+Excess wt+Interest)',$inv_rec,'Pespl To Pmc Invoice is Generated ','');

                        return $invoiceid;
    }

    function get_hcu_deposit_records($month)
    {

//$month=$this->input->post('month');
$from_date =date('Y-m-01',strtotime($month));
$to_date =date('Y-m-t',strtotime($month));

        $query=$this->db->query("select cust_code,pespl_sec_period,r.occu_category,VoucherID,VchFinID,VoucherDate,VoucherAmt as amount,Beds as beds_count,BedRate,MonthCharge as charges,DepPeriod from security_deposite_ledger_with_pespl s, bmwregistration r,billing_schema bs where r.occu_schema_id=bs.billing_schema_id and r.occupier_id=s.VoucherCredit and inv_code='D' and VoucherDate between '$from_date' and '$to_date' and r.occu_division=1 and (r.occu_category=1 or r.occu_category=2 or r.occu_category=3) group by VoucherID;");

        return $query->result();

    }

    function add_pmc_deposit_records()
    {
    $data['month']=$this->input->post('month');
    $month=$this->input->post('month');
    $invoiceid=$this->monthly_inv_model->get_invoice_number();
    $from_date =date('Y-m-01',strtotime($month));
    $to_date =date('Y-m-t',strtotime($month));
    $invoice_code=$this->input->post('invoice_no');
    $subtotal=$this->input->post('sub_total');
    $total=$this->input->post('rounded_total');
    $inv_date=$this->input->post('invoice_date');
    $invoice_finid=$this->input->post('invoice_finid');

     $start_ncode=$this->input->post('nursing_home');
     $end_ncode=$this->input->post('nursing_home_to');

     $start_bcode=$this->input->post('blood_bank');
     $end_bcode=$this->input->post('blood_bank_to');

     $start_pcode=$this->input->post('path_lab');
     $end_pcode=$this->input->post('path_lab_to');

     if($start_ncode==$end_ncode)
                $end_ncode='';

     if($start_bcode==$end_bcode)
                $end_bcode='';

     if($start_pcode==$end_pcode)
                $end_pcode='';

    $this->load->model('pmc/invoices/monthly_inv_model');
    $data['records']=$this->monthly_inv_model->get_hcu_deposit_records($data['month']);


                $subtotal=0;$round_total=0;
                $namount=0;$beds_count=0;$bed_rate=0;$ncat_cnt=0;
                $bamount=0;$brate=0;$bcat_cnt=0;
                $pamount=0;$pcount=0;$prate=0;$pcat_cnt=0;
                if(!empty($data['records'])):
                foreach($data['records'] as $r1):
                $m_amount=0;
                    if($r1->occu_category==1) {
                        $nstart_code=$r1->cust_code;
                        $estart_code=$r1->cust_code;
                        $namount=$namount+$r1->amount;
                        $beds_count=$beds_count+$r1->beds_count;
                        $bed_rate=$r1->BedRate;
                        $ncat_cnt++;
                         }
                    if($r1->occu_category==2){
                        $bamount=$bamount+$r1->amount;
                        $bcharges=$r1->charges;
                        $bcat_cnt++;

                        }
                    if($r1->occu_category==3){
                        $pamount=$pamount+$r1->amount;
                        $pcharges=$r1->charges;
                        $pcat_cnt++;

                        }
                    endforeach;
                endif;
                        if($ncat_cnt>0)
                        {
                                $data = array(
                                'InvoiceID' => $invoiceid,
                                'CategoryId' => 1,
                                'Description' => 'NURSING HOME',
                                'Quantity' => $ncat_cnt,
                                'Rate' =>$bed_rate ,
                                'interest'=>'',
                                'bed_count'=>$beds_count,
                                'Amount'=>$namount,
                                'CustcodeFrom'=>$start_ncode,
                                'CustcodeTo'=>$end_ncode
                           );
                    $this->db->insert('pespl_to_pmc_details', $data);
                        }

                        if($bcat_cnt>0)
                        {
                                $data = array(
                                'InvoiceID' => $invoiceid,
                                'CategoryId' => 2,
                                'Description' => 'BLOOD BANK',
                                'Quantity' => $bcat_cnt,
                                'Rate' => $bcharges,
                                'interest'=>'',
                                'Amount'=>$bamount,
                                'CustcodeFrom'=>$start_bcode,
                                'CustcodeTo'=>$end_bcode

                           );
                    $this->db->insert('pespl_to_pmc_details', $data);
                        }

                        if($pcat_cnt>0)
                        {
                                $data = array(
                                'InvoiceID' => $invoiceid,
                                'CategoryId' => 3,
                                'Description' => 'PATHOLOGICAL LAB',
                                'Quantity' => $pcat_cnt,
                                'Rate' => $pcharges,
                                'interest'=>'',
                                'Amount'=>$pamount,
                                'CustcodeFrom'=>$start_pcode,
                                'CustcodeTo'=>$end_pcode
                           );
                    $this->db->insert('pespl_to_pmc_details', $data);
                        }


            $data = array(

                                'InvoiceID' => $invoiceid,
                                'InvoiceFID' => $invoice_finid,
                                'InvoiceNo' => $invoice_code,
                                'InvoiceDate' =>$inv_date,
                                'InvoiceFrom' => $from_date,
                                'InvoiceTo'=>$to_date,
                                'SubTotal' => $subtotal,
                                'NetTotal' => $total,
                                'InvType' => 'D'


                            );
        $this->db->insert('pespl_to_pmc_header', $data);
$this->monthly_inv_model->update_pmc_deposit_inv_code($invoice_code,$from_date,$to_date);
     return $invoiceid;

     }

    function update_pmc_deposit_inv_code($invoice_code,$from_date,$to_date)
    {
        $this->db->query("update security_deposite_ledger_with_pespl s,bmwregistration r set inv_code='$invoice_code' where r.occupier_id=s.VoucherCredit and VoucherDate between '$from_date' and '$to_date' and r.occu_division=1;");
    }


    function get_pmc_deposit_annexure($id,$category)
    {

    $query=$this->db->query("select Beds,BedRate,MonthCharge bed_rate,c.category_name as cat_name,d.name as div_name,occupier_id,cust_code,occu_name,date(VoucherDate) as from_date,
            VoucherAmt as amount,occu_category,occu_registration from
            security_deposite_ledger_with_pespl s ,bmwregistration r ,division_data_entity d,category_data_entity c
            where r.occupier_id=s.VoucherCredit and r.occu_division=d.div_id and r.occu_category=c.cat_id
            and inv_code='$id' and r.occu_category='$category' order by cust_code ");

            return $query->result();
    }
    function pmc_deposit($id)
    {
       $query=$this->db->query("select InvoiceDate,InvoiceFrom,InvoiceTo from pespl_to_pmc_header where invoiceno='$id';");
       return $query->result();
    }
 }



?>
