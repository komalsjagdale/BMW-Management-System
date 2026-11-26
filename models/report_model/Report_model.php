<?php  date_default_timezone_set('Asia/Kolkata');

class Report_model extends CI_Model {

function get_collection_vs_billing_details()
{
        $from=$this->input->post('from');
        $from_date=date('Y-m-01',strtotime($from));
        $to=date('Y-m-t',strtotime($from));
        $divi=$this->input->post('division_id');
        $category=$this->input->post('category');
        $direct=$this->input->post('direct');
        $divicondition="";
        $categorycondition="";

         if($divi != "" )
            $divicondition="and r.occu_division = $divi";
        elseif(($direct == 2)&&($divi == ""))
            $divicondition="and d.direct_billing='N'";
        elseif(($direct == 1)&&($divi == ""))
            $divicondition="and d.direct_billing='Y'";
        else
            $divicondition="";

        if($category != "")
             $categorycondition="and r.occu_category='$category'";
        else
         $categorycondition="";

$query=$this->db->query("select one.name,one.category_name,one.invoicecode,one.invoicedate,one.fromdate,one.todate,two.c_weight,one.assure_wt,one.excess_wt,one.excess_amt,one.y_billing,one.interest ,one.total
from (select d.name as name,c.category_name,c.cat_id,invoicecode,invoicedate,fromdate,todate,sum(TotalAssuredWeight) as assure_wt,sum(ExcessWeightRecd) as excess_wt,sum(ExcessAmt) as excess_amt,sum(subtotal) as y_billing,sum(Interest) as interest ,sum(GrandTotal) as total from
invoice_master m, bmwregistration r, division_data_entity d,category_data_entity c
where r.occupier_id=m.CustomerID and r.occu_division=d.div_id and c.cat_id=r.occu_category $divicondition $categorycondition and (date(fromdate) between '$from_date' and '$to' or date(todate) between '$from_date' and '$to') group by div_id,c.cat_id ) as one
left join (select r.occu_category, sum(weight) as c_weight from daily_waste_collection d, bmwregistration r where r.occupier_id=d.customerid and collectiondate between '$from_date' and '$to' group by r.occu_category ) as two on (one.cat_id=two.occu_category) order by one.name,one.category_name;") ;

 return $query->result();
}

	function get_list_of_defaulters()
	{
        $from_date=$this->input->post('from');
        //$from_date=date('Y-m-01',strtotime($from));
        //$to=date('Y-m-t',strtotime($from));
        $to_date=$this->input->post('to');
        $divi=$this->input->post('division_id');
        $category=$this->input->post('category');
        $direct=$this->input->post('direct');
        $waste_types=$this->input->post('waste_types');

         if($divi != "" )
            $divicondition="and r.occu_division = $divi";
        elseif(($direct == 2)&&($divi == ""))
            $divicondition="and e.direct_billing='N'";
        elseif(($direct == 1)&&($divi == ""))
            $divicondition="and e.direct_billing='Y'";
        else
            $divicondition="";

        if($category != "")
             $categorycondition="and r.occu_category='$category'";
        else
         $categorycondition="";

         if($waste_types=='NWNP')
         $wastecond="";
         elseif($waste_types=='NWNP')

            $wastecond="";

           $query=$this->db->query(" select '$waste_types' as waste_types,IF(coalesce(four.beds,0)=0,coalesce(zero.beds_count,0),coalesce(four.beds,0)) as beds_count, zero.occu_registration,zero.cust_code,
            zero.occu_name, coalesce(one.rcount,0) as red_count,coalesce(two.wcount,0) as white_count,coalesce(three.ycount,0) as yellow_count from (select cust_code, occu_name, occupier_id,occu_registration,
            beds_count from bmwregistration r,division_data_entity e where r.occu_division=e.div_id and occupier_id>0 $divicondition $categorycondition) as zero LEFT JOIN (select count(*) as rcount,occupier_id from (select occupier_id,count(*)
            as rcount from daily_waste_collection d where CollectionDate between '$from_date' and '$to_date' and substr(Barcode,7,1)='R' group by collectiondate,occupier_id) temp group by occupier_id) as one
            on (zero.occupier_id=one.occupier_id) LEFT JOIN (select count(*) as wcount,occupier_id from (select occupier_id,count(*) as wcount from daily_waste_collection where CollectionDate between
            '$from_date' and '$to_date' and substr(Barcode,7,1)='W' group by collectiondate,occupier_id) temp group by occupier_id) as two on (zero.occupier_id=two.occupier_id) LEFT JOIN (select count(*) as
            ycount,occupier_id from (select occupier_id,count(*) as ycount from daily_waste_collection where CollectionDate between '$from_date' and '$to_date' and (substr(Barcode,7,1)='Y' or substr(Barcode,7,1)='S')
            group by collectiondate,occupier_id) temp group by occupier_id)as three on (zero.occupier_id=three.occupier_id) LEFT JOIN (select occu_id,beds from (select occu_id,beds from occupier_bed_data_entity b where
            date<='$from_date' order by date desc ) temp group by occu_id)as four on (zero.occupier_id=four.occu_id) order by zero.cust_code;");

	/*     $query=$this->db->query("select '$waste_types' as waste_types,IF(coalesce(four.beds,0)=0,coalesce(zero.beds_count,0),coalesce(four.beds,0)) as beds_count,
             zero.occu_registration,zero.cust_code, zero.occu_name,
             coalesce(one.rcount,0) as red_count,coalesce(two.wcount,0) as white_count,coalesce(three.ycount,0) as yellow_count
              from (select cust_code, occu_name, occupier_id,occu_registration,beds_count from bmwregistration r,division_data_entity e where r.occu_division=e.div_id and occupier_id>0 $divicondition $categorycondition) as zero
              LEFT JOIN (select count(*) as rcount,CustomerID from (select CustomerID,count(*) as rcount
              from daily_waste_collection d where CollectionDate between '$from_date' and '$to_date' and substr(Barcode,7,1)='R' group by collectiondate,CustomerID) temp group by CustomerID) as one on (zero.occupier_id=one.CustomerID)
              LEFT JOIN (select count(*) as wcount,CustomerID from (select CustomerID,count(*) as wcount
              from daily_waste_collection where CollectionDate between '$from_date' and '$to_date'
              and substr(Barcode,7,1)='W' group by collectiondate,CustomerID) temp group by CustomerID) as two on (zero.occupier_id=two.CustomerID)
              LEFT JOIN (select count(*) as ycount,CustomerID from (select CustomerID,count(*) as ycount
              from daily_waste_collection where CollectionDate between '$from_date' and '$to_date'
              and (substr(Barcode,7,1)='Y' or substr(Barcode,7,1)='S') group by collectiondate,CustomerID) temp group by CustomerID)as three on (zero.occupier_id=three.CustomerID)
              LEFT JOIN (select occu_id,beds from (select occu_id,beds from occupier_bed_data_entity b where date<='$from_date' order by date desc ) temp group by occu_id)as four on (zero.occupier_id=four.occu_id) order by zero.cust_code;
            ");
	*/
	 return $query->result();

	}

function get_payment_defaulters()
{
        $from_date=$this->input->post('from');
        //$from_date=date('Y-m-01',strtotime($from));
        //$to=date('Y-m-t',strtotime($from));
       // $to_date=$this->input->post('to');
        $divi=$this->input->post('division_id');
        $category=$this->input->post('category');
        $direct=$this->input->post('direct');
        $ward=$this->input->post('occu_ward');
        $location_types=$this->input->post('location_types');
         if($divi != "" )
            $divicondition="and r.occu_division = $divi";
        elseif(($direct == 2)&&($divi == ""))
            $divicondition="and e.direct_billing='N'";
        elseif(($direct == 1)&&($divi == ""))
            $divicondition="and e.direct_billing='Y'";
        else
            $divicondition="";

        if($category != "")
             $categorycondition="and r.occu_category='$category'";
        else
         $categorycondition="";

         if($ward != "")
             $wardcond="and r.occu_ward='$ward'";
        else
         $wardcond="";
        if($location_types=='W')
           $loccond="four.ward_name";
        else
           $loccond="five.loc_name";

         $query=$this->db->query("select zero.direct_billing,four.ward_name,five.loc_name,zero.name,zero.occu_add1,zero.occu_add2,zero.occu_add3,zero.occu_add4,zero.occu_email,zero.occu_tel_office,zero.contact_person,zero.occu_registration,zero.cust_code, zero.occu_name,
           	receipt_date,two.collectiondate as c_date,three.sale_date as sale_date
             from (select direct_billing,occu_location_id,occu_ward,occu_add1,occu_add2,occu_add3,occu_add4,occu_email,occu_tel_office,r.contact_person,cust_code, occu_name, occupier_id,occu_registration,ledger_id,e.name from bmwregistration r,division_data_entity e where r.occu_division=e.div_id
             $divicondition $categorycondition $wardcond) as zero

             LEFT JOIN (select collectiondate,occupier_id from (select collectiondate,occupier_id from daily_waste_collection where CollectionDate <='$from_date' order by CollectionDate desc) temp group by occupier_id ) as two on (zero.occupier_id=two.occupier_id)
             LEFT JOIN (select sale_date,occupier_id from (select sale_date,occupier_id from bag_sale_header where sale_date<='$from_date' order by sale_date desc ) temp group by occupier_id ) as three on (zero.occupier_id=three.occupier_id)
             LEFT JOIN (select ward_name,ward_id from ward_data_entity w group by ward_id) as four on (zero.occu_ward=four.ward_id)
             LEFT JOIN (select loc_name,loc_id from location_data_entity l group by loc_id) as five on (zero.occu_location_id=five.loc_id)

             order by $loccond,zero.cust_code ;
            ");
        return $query->result();
            }

            function get_invoice_status()
            {
           $from_date=date('Y-m-d');
         $divi=$this->input->post('division_id');
        $category=$this->input->post('category');
        $direct=$this->input->post('direct');
        $occupier=$this->input->post('occupier_id');


         if($divi != "" )
            $divicondition="and r.occu_division = $divi";
        elseif(($direct == 2)&&($divi == ""))
            $divicondition="and e.direct_billing='N'";
        elseif(($direct == 1)&&($divi == ""))
            $divicondition="and e.direct_billing='Y'";
        else
            $divicondition="";

        if($category != "")
             $categorycondition="and r.occu_category='$category'";
        else
         $categorycondition="";

         if($occupier != "")
             $occupiercond="and r.occupier_id='$occupier'";
        else
             $occupiercond="";

            $query=$this->db->query("select three.depo_amount,two.beds_count,zero.occu_mobile,two.invoice_amt,two.fromdate,two.todate,two.invoicecode,one.receipt_amt,zero.name,zero.category_name,zero.ocuu_tel_resi,zero.occu_tel_office,zero.contact_person,zero.occu_registration,zero.cust_code, zero.occu_name,
             one.VoucherDate as receipt_date,two.fromdate,two.todate
             from (select occu_mobile,ocuu_tel_resi,occu_tel_office,r.contact_person,cust_code, occu_name, occupier_id,occu_registration,ledger_id,e.name,c.category_name from bmwregistration r,division_data_entity e,category_data_entity c where r.occu_division=e.div_id
             and r.occu_category=c.cat_id $divicondition $categorycondition $occupiercond) as zero
             LEFT JOIN (select VoucherDate ,ledgerid,receipt_amt from (select l.VoucherDate ,l.occupierid as ledgerid,Amount as receipt_amt from ledger_transactions l where VoucherDate <='$from_date' and VoucherType='R' order by VoucherDate desc) temp group by ledgerid )as one on (zero.ledger_id=one.ledgerid)
             LEFT JOIN (select beds_count,invoice_amt,occupier_id,fromdate,todate,invoicecode from (select BedStrength as beds_count,GrandTotal as invoice_amt,occupier_id,fromdate,todate,invoicecode from invoice_master where date(invoicedate) <='$from_date' order by invoicedate desc) temp group by occupier_id ) as two on (zero.occupier_id=two.occupier_id)
             LEFT JOIN (select coalesce(VoucherAmt,0) as depo_amount,VoucherCredit,VoucherDate as dep_date from security_deposite_ledger_with_pespl ) as three on (zero.occupier_id=three.VoucherCredit)
             order by zero.cust_code;
            ");
        return $query->result();

            }
    function get_holiday($from_date,$to_date)
    {
        $query=$this->db->query("select dayofweek(holiday_date) as holiday_date from holiday_master where holiday_date between '$from_date' and '$to_date'");
        return $query->result();
    }

///////////////////////////////////////////////////////////////////////////////////////

	function get_qualification() {
		$supp_id=$this->uri->segment('4');
		$query= $this->db->query("SELECT * FROM qualification  ORDER BY qual_name");
		//$query = $this->db->get('qualification');
		return $query->result();
	}

	function get_medical() {
		$query = $this->db->get('certification_data_entity');
		return $query->result();
	}
	function get_category_group() {
		$query = $this->db->get('category_master');
		return $query->result();
	}
	function get_nursuing(){

		$query = $this->db->query("select * from type_establishment_data_entry ORDER BY est_type");
		return $query->result();
	}

	function get_company_details_print(){

		$query = $this->db->query("select * from company ");
		return $query->result();
	}

	function get_location() {
		//$this->db->join('corporation_data_entity','location_data_entity.corp_id = corporation_data_entity.corp_id');
		//$query = $this->db->query("select * from location_data_entity,corporation_data_entity where location_data_entity.corp_id = corporation_data_entity.corp_id ORDER BY loc_name");
		$query = $this->db->query("select * from location_data_entity ORDER BY loc_name");
		return $query->result();
	}

	function get_ward() {
		//$this->db->join('corporation_data_entity','ward_data_entity.corp_id = corporation_data_entity.corp_id');
		//$query = $this->db->query("SELECT * FROM ward_data_entity,corporation_data_entity
		//WHERE ward_data_entity.corp_id = corporation_data_entity.corp_id ORDER BY ward_name");
		$query = $this->db->query("SELECT * FROM ward_data_entity");
		return $query->result();
	}

	function get_bags() {
		//$this->db->join('corporation_data_entity','bag_data_entity.corp_id = corporation_data_entity.corp_id');
		$this->db->order_by('bag_size','asc');
		$query = $this->db->get('bag_data_entity');
		return $query->result();
	}

    function get_bags_records() {
			$query=$this->db->query("select one.*, two.color_code from (select * from bag_data_entity)as one left join(select color_code, color_id from bag_color_master)as two on(one.color_id=two.color_id) order by color_code ");
			return $query->result();
		}



	function get_supplier() {
		// $this->db->join('corporation_data_entity','supplier_data_entity.corp_id = corporation_data_entity.corp_id');
		$this->db->order_by('supp_name','asc');
		$query = $this->db->get('supplier_data_entity');
		return $query->result();
	}

	function get_category() {
		//$query = $this->db->get('category_data_entity');
		// $query = $this->db->query("select cd.category_name,cd.cat_prefix,cm.category_name as cname from category_data_entity cd,category_master cm where cd.master_cat_id=cm.cat_id");
		$query = $this->db->query("SELECT one.category_name AS category_group_name,two.category_name AS category_type_name,three.hcf_type_name,three.hcf_type,two.cat_id,two.cat_code,two.cat_prefix,three.sno FROM category_master AS one LEFT JOIN category_data_entity AS two ON one.cat_id = two.master_cat_id LEFT JOIN cpcb_hcf_type AS three ON three.sno = two.hcf_type");

		return $query->result();
	}

	function get_subcategory_schema() {
		$query = $this->db->get('sub_category_master');
		return $query->result();
	}

	function get_incinerator() {
		$query = $this->db->query('select * from incinerator');
		return $query->result();
	}

	function get_shredder() {
		$query = $this->db->query('select * from shredder');
		return $query->result();
	}

	function get_autoclave(){
		$query = $this->db->query('select * from autoclave');
		return $query->result();
	}
	function get_zone() {
		$query = $this->db->query('select * from zone_master');
		return $query->result();
	}

	function get_records_sort_by_order()
	{
		$this->db->order_by('category_name','asc');
		$query = $this->db->get('category_data_entity');
		return $query->result();
	}

	function get_division() {
		//$this->db->join('corporation_data_entity','division_data_entity.corp_id = corporation_data_entity.corp_id');
		$query = $this->db->query("select * from division_data_entity ORDER BY name");
		return $query->result();
	}

		function get_discon_occupier() {
	    $this->db->join('corporation_data_entity','bmwregistration.occu_corp_id = corporation_data_entity.corp_id');
		$this->db->where('is_closed' ,'YES');
		$query = $this->db->get('bmwregistration');
		return $query->result();
	}

	function get_occupier_result_discontinu()
	{
		$name=$this->input->post('occupier_id');
		$city_flag=$this->input->post('city_flag');
		$occu_ward=$this->input->post('occu_ward');
		$zone=$this->input->post('zone');
		$mpcb_zone=$this->input->post('mpcb_zone');
		$occu_area=$this->input->post('city');
		$occu_location_id=$this->input->post('occu_location_id');
		$divi=$this->input->post('division');
		$category=$this->input->post('category');
		$billing_type=$this->input->post('billing_type');
		$taxcategory=$this->input->post('taxcategory');
		$category_group=$this->input->post('category_group');
		$undertaking = $this->input->post('undertaking');

		$InvoiceFrequency='';$cat_group_condition="";$TaxCategory = "";$undertakingcondition = "";
		$namecondition='';$wardcondition=""; $zonecondition=""; $mpcbzonecondition=""; $citycondition=""; $loccondition=""; $divicondition=""; $categorycondition="";

		$from_date=date('Y-m-d',strtotime($this->input->post('from')));
		$to_date=date('Y-m-d',strtotime($this->input->post('to')));

		if ($undertaking != "") 
				$undertakingcondition = "and ed.undertaking='$undertaking'";	
		else
		$undertakingcondition="";

		if($billing_type != "" )
		$InvoiceFrequency="and e.InvoiceFrequency='$billing_type'";
		else
			$InvoiceFrequency = "";

		if($taxcategory != "" )
			$TaxCategory="and e.TaxCategory='$taxcategory'";
		else
			$TaxCategory = "";
		if($category_group != "" )
			$cat_group_condition="and c.master_cat_id=$category_group";
			else
			$cat_group_condition = "";

		if($divi != "" )
			$divicondition="and r.occu_division = $divi";
		else
			$divicondition="";
		if($category != "")
			 $categorycondition="and r.occu_category='$category'";
		else
			 $categorycondition="";
		if($occu_area != "")
			$citycondition="and r.occu_area='$occu_area'";
		else
			$citycondition="";
		if($zone != "")
			$zonecondition="and r.zone='$zone'";
		else
			$zonecondition="";
		if($mpcb_zone != "")
			$mpcbzonecondition="and r.mpcb_zone='$mpcb_zone'";
		else
			$mpcbzonecondition="";
		if($occu_ward != "")
			 $wardcondition="and d.occu_ward = '$occu_ward'";
		else
			$wardcondition="";
		if($occu_location_id != "")
			$loccondition="and occu_location_id='$occu_location_id'";
		else
		$loccondition="";
		if($name!='')
			 $namecondition="and occupier_id='$name'";

		if($city_flag==1)
		{
			//  $query=$this->db->query("select r.*, b.monthly_charges, d.name, a.area_name from bmwregistration r, division_data_entity d, area_data_entity a,  billing_schema_view b where r.occu_schema_id=b.billing_schema_id and r.occu_division=d.div_id and r.occu_area=a.area_id  and discontinue_date between '$from_date' and '$to_date' and is_closed='1' $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition  group by occupier_id order by name;");
			$query=$this->db->query("select r.*, b.monthly_charges, d.name, a.area_name,e.InvoiceFrequency,e.TaxCategory,c.master_cat_id,ed.undertaking from bmwregistration r, division_data_entity d, area_data_entity a,  billing_schema_view b,occupier_extra_details e,category_data_entity c,occupier_extra_details ed where r.occu_schema_id=b.billing_schema_id and r.occu_division=d.div_id and r.occu_area=a.area_id  and r.occupier_id=e.occupier_id and r.occu_category = c.cat_id and r.occupier_id=ed.occupier_id and discontinue_date between '$from_date' and '$to_date' and is_closed='1' $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $InvoiceFrequency $cat_group_condition $TaxCategory $undertakingcondition group by occupier_id order by name;");

			}
		else
		{
			// $query=$this->db->query("select * from bmwregistration where discontinue_date between '$from_date' and '$to_date' and is_closed='1' $divicondition $categorycondition $namecondition order by cust_code;");
			//  $query=$this->db->query("select r.*, b.monthly_charges, d.name from bmwregistration r, division_data_entity d,  billing_schema_view b where r.occu_schema_id=b.billing_schema_id and r.occu_division=d.div_id  and discontinue_date between '$from_date' and '$to_date' and is_closed='1' $namecondition $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition  group by occupier_id order by d.name,cust_code;");
			$query=$this->db->query("select r.*, b.monthly_charges, d.name,e.InvoiceFrequency,e.TaxCategory,c.master_cat_id,ed.undertaking from bmwregistration r, division_data_entity d,  billing_schema_view b,occupier_extra_details e,category_data_entity c,occupier_extra_details ed  where r.occu_schema_id=b.billing_schema_id and r.occu_division=d.div_id and r.occupier_id=e.occupier_id and r.occu_category = c.cat_id and r.occupier_id=ed.occupier_id and discontinue_date between '$from_date' and '$to_date' and is_closed='1' $namecondition $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $InvoiceFrequency $cat_group_condition $TaxCategory $undertakingcondition group by occupier_id order by d.name,cust_code;");
			}

	     return $query->result();
	}

	function get_occupier_result() {

		$corpo=$this->input->post('corpo');
		$direct=$this->input->post('direct');
		$divi=$this->input->post('division');
		$category=$this->input->post('category');
		if($category=="")
		{
			if($direct=="2")
			{
			 $query=$this->db->query("SELECT * FROM bmwregistration ,corporation_data_entity
				Where occu_corp_id='$corpo'
				and (is_closed!='YES' OR is_closed is NULL)
				AND occu_division = '$divi'
				AND bmwregistration.occu_corp_id =corporation_data_entity.corp_id
				AND (cust_code LIKE '%BB00%'
				OR cust_code LIKE '%DP00%'
				OR cust_code LIKE '%NH00%'
				OR cust_code LIKE '%PL00%'
				OR cust_code LIKE '%DN00%'
				OR cust_code LIKE '%OT00%'
				OR cust_code LIKE '%PD00%'
				OR cust_code LIKE '%PN00%'
				OR cust_code LIKE '%SC00%'
				OR cust_code LIKE '%S300%'
				OR cust_code LIKE '%RI00%' )
				");
				    return $query->result();
		    }
			else
			{
			$query=$this->db->query("SELECT * FROM bmwregistration ,corporation_data_entity
				Where occu_corp_id='$corpo'
				and (is_closed!='YES' OR is_closed is NULL)
				AND occu_division = '$divi'
				AND bmwregistration.occu_corp_id =corporation_data_entity.corp_id
				AND (cust_code LIKE '%BB05%'
				OR cust_code LIKE '%DP05%'
				OR cust_code LIKE '%NH05%'
				OR cust_code LIKE '%PL05%'
				OR cust_code LIKE '%DN05%'
				OR cust_code LIKE '%OT05%'
				OR cust_code LIKE '%PD05%'
				OR cust_code LIKE '%PN05%'
				OR cust_code LIKE '%SC05%'
				OR cust_code LIKE '%S305%'
				OR cust_code LIKE '%RI05%' )
				");
				       return $query->result();
			}
			}
	else{
			if($direct=="2")
			{
			 $query=$this->db->query("SELECT * FROM bmwregistration ,corporation_data_entity
				Where occu_corp_id='$corpo'
				and (is_closed!='YES' OR is_closed is NULL)
				AND occu_division = '$divi'
				AND occu_category = '$category'
				AND bmwregistration.occu_corp_id =corporation_data_entity.corp_id
				AND (cust_code LIKE '%BB00%'
				OR cust_code LIKE '%DP00%'
				OR cust_code LIKE '%NH00%'
				OR cust_code LIKE '%PL00%'
				OR cust_code LIKE '%DN00%'
				OR cust_code LIKE '%OT00%'
				OR cust_code LIKE '%PD00%'
				OR cust_code LIKE '%PN00%'
				OR cust_code LIKE '%SC00%'
				OR cust_code LIKE '%S300%'
				OR cust_code LIKE '%RI00%' )
				");
				    return $query->result();
		    }
			else
			{
			$query=$this->db->query("SELECT * FROM bmwregistration ,corporation_data_entity
				Where occu_corp_id='$corpo'
				AND occu_division = '$divi'
				AND occu_category = '$category'
				and (is_closed!='YES' OR is_closed is NULL)
				AND bmwregistration.occu_corp_id =corporation_data_entity.corp_id
				AND (cust_code LIKE '%BB05%'
				OR cust_code LIKE '%DP05%'
				OR cust_code LIKE '%NH05%'
				OR cust_code LIKE '%PL05%'
				OR cust_code LIKE '%DN05%'
				OR cust_code LIKE '%OT05%'
				OR cust_code LIKE '%PD05%'
				OR cust_code LIKE '%PN05%'
				OR cust_code LIKE '%SC05%'
				OR cust_code LIKE '%S305%'
				OR cust_code LIKE '%RI05%' )
				");
				       return $query->result();
			}
	   }
	}

	// Barcode Area

	function get_barcode()
	{
		//$this->db->join('bmwregistration','barcode_sticker_sale_header.occu_id = bmwregistration.occupier_id');
		//$query = $this->db->get('barcode_sticker_sale_header');

		$query=$this->db->query("SELECT * FROM barcode_sticker_sale_header,bmwregistration ,barcode_sticker_sale_transaction
					where barcode_sticker_sale_header.invoice_id = barcode_sticker_sale_transaction.invoice_id
					AND barcode_sticker_sale_header.occu_id = bmwregistration.occupier_id
					ORDER BY barcode_sticker_sale_header.invoice_id ASC LIMIT 500");
		return $query->result();
	}

	function get_barcode_list()
	{
	    $barcode=$this->input->post('barcode');
		$query=$this->db->query("SELECT * FROM barcode_sticker_sale_header,bmwregistration,barcode_sticker_sale_transaction
					where barcode_sticker_sale_header.occu_id ='$barcode'
					AND barcode_sticker_sale_header.invoice_id = barcode_sticker_sale_transaction.invoice_id
					AND barcode_sticker_sale_header.occu_id = bmwregistration.occupier_id
					ORDER BY barcode_sticker_sale_header.invoice_id ASC LIMIT 500");
		return $query->result();
	}

	function get_details_occupier() {
	    $this->db->join('corporation_data_entity','bmwregistration.occu_corp_id = corporation_data_entity.corp_id');
		$this->db->join('type_establishment_data_entry','bmwregistration.occu_typofest = type_establishment_data_entry.estid');
	 	$this->db->join('ward_data_entity','bmwregistration.occu_ward = ward_data_entity.ward_id');

		$query = $this->db->get('bmwregistration');
		return $query->result();
	}

	function report_for_occupier_id()
	{
		$occupier_id= $this->input->post('occupier_id');
		 $query = $this->db->query("select * from bmwregistration
			where bmwregistration.occupier_id = '$occupier_id'
			");
		  return $query->result();

	}

	function get_details_occupier_reg_datewise() {

		date_default_timezone_set('Asia/Kolkata');
		//$direct=$this->input->post('direct');
		//$cust_code=$this->input->post('cust_code');
		//$occu_schema=$this->input->post('occu_schema_id');
		$bedsfrom=$this->input->post('beds_count_from');
        $bedsto=$this->input->post('beds_count_to');
        $from_date=date('Y-m-d',strtotime($this->input->post('from')));
        $to_date=date('Y-m-d',strtotime($this->input->post('to')));
        $discontinue_status=$this->input->post('discontinue_status');
		$occu_ward=$this->input->post('occu_ward');
		$zone=$this->input->post('zone');
		$mpcb_zone=$this->input->post('mpcb_zone');
		$occu_area=$this->input->post('city');
		$occu_location_id=$this->input->post('occu_location_id');
		$divi=$this->input->post('division');
		$category=$this->input->post('category');
        $bedcondition = "";$wardcondition=""; $zonecondition=""; $mpcbzonecondition=""; $citycondition=""; $loccondition=""; $divicondition=""; $categorycondition="";
        $discontinue_condition = "";

		if($divi != "" )
		$divicondition="and r.occu_division = $divi";
	else
		$divicondition="";
	if($category != "")
		 $categorycondition="and r.occu_category='$category'";
	else
		 $categorycondition="";
	if($occu_area != "")
		$citycondition="and r.occu_area='$occu_area'";
	else
		$citycondition="";
	if($zone != "")
		$zonecondition="and r.zone='$zone'";
	else
		$zonecondition="";
	if($mpcb_zone != "")
		$mpcbzonecondition="and r.mpcb_zone='$mpcb_zone'";
	else
		$mpcbzonecondition="";
	if($occu_ward != "")
		 $wardcondition="and d.occu_ward = '$occu_ward'";
	else
		$wardcondition="";
	if($occu_location_id != "")
		$loccondition="and occu_location_id='$occu_location_id'";
	else
	$loccondition="";
        if(($bedsto==0)||($bedsfrom > $bedsto)) {
            $bedcondition = "";
        }
        else {
            $bedcondition="and r.beds_count between $bedsfrom and $bedsto";
        }

        if($discontinue_status != "")
            $discontinue_condition = "and r.discontinue_status='$discontinue_status'";
        else
            $discontinue_condition="";
           
        $query=$this->db->query("select nine.mpcb_zone_name,three.ward_name,six.area_name,ten.satelite_station, ten.undertaking,ten.TaxCategory,ten.InvoiceFrequency,eleven.rating_name ,  one.occu_closure_date, one.is_closed,one.occupier_id, one.occu_division,one.category_name, one.name, one.occu_name,one.discontinue_status, one.doctor_name,one.occu_add1,one.occu_add2, one.occu_add3,one.occu_add4, one.occu_pin,one.contact_ph_num, one.occu_mobile,one.occu_mobile1,
            one.cust_code, one.occu_registration, IFNULL(two.beds, one.beds_count) as beds_count from (select occupier_id,occu_division,category_name, d.name, occu_area, r.zone, occu_route_id, occu_typofest, r.mpcb_zone,  r.occu_ward,
            r.occu_name, contact_person, r.cust_code, r.occu_registration, r.beds_count, occu_closure_date, is_closed, discontinue_status, doctor_name,occu_add1,occu_add2,occu_add3,occu_add4,occu_pin,contact_ph_num,occu_mobile,occu_mobile1
            from bmwregistration r,division_data_entity d, category_data_entity c where occu_division=d.div_id and r.occu_category=c.cat_id
			$loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition
			$bedcondition
			$discontinue_condition
			and r.occu_registration >='$from_date'
			and r.occu_registration <='$to_date')
			as one LEFT JOIN (select occu_id, beds from (select * from occupier_bed_data_entity
			where date<='$to_date'
			order by date desc) temp group by occu_id) as two on (one.occupier_id=two.occu_id) 
			LEFT JOIN (select * from ward_data_entity) as three on (one.occu_ward=three.ward_id)
			LEFT JOIN (select * from zone_master) as five on (one.zone=five.z_id)
			LEFT JOIN (select * from area_data_entity) as six on(one.occu_area= six.area_id)
			left join (select * from routemaster) as seven on (one.occu_route_id = seven.route_master_id)
			left join (select * from type_establishment_data_entry) as eight on (one.occu_typofest = eight.estid)
			left join (select * from mpcb_zone) as nine on (one.mpcb_zone = nine.mpcb_z_id)
			left join (select * from occupier_extra_details) as ten on (one.occupier_id = ten.occupier_id)
			left join (select * from occupier_ratings) as eleven on (ten.rating_id = eleven.rating_id) group by one.cust_code order by one.occu_registration,one.name,one.occu_name");

			return $query->result();
	}

	function get_occupier_details_list() {

		$corpo=$this->input->post('corpo');
		$divi=$this->input->post('division');
		$category=$this->input->post('category');
		$occu_schema=$this->input->post('occu_schema_id');
		$from=date('Y-m-d',strtotime($this->input->post('from')));
		$to=date('Y-m-d',strtotime($this->input->post('to')));
		$billing_type=$this->input->post('billing_type');
		$category_group=$this->input->post('category_group');
		$cpcb_register = $this->input->post('cpcb_register');

		$sort=$this->input->post('sorto');
		$occu_ward=$this->input->post('occu_ward');
		$occu_location_id=$this->input->post('occu_location_id');
		$doc_id=$this->input->post('doc_id');
		$medical_id=$this->input->post('medical_id');
		$close_occupier=$this->input->post('close_occupier');
		$discontinue_status = $this->input->post('discontinue_status');
		$vehicle_frequency = $this->input->post('vehicle_frequency');
		$undertaking = $this->input->post('undertaking');
		// $occu_route_id = implode(',',$this->input->post('occu_route_id'));
		$occu_route_id = $this->input->post('occu_route_id');
		$zone=$this->input->post('zone');
		$mpcb_zone=$this->input->post('mpcb_zone');
		$occu_area=$this->input->post('city');
		$arrange = $this->input->post('sorto');
		$bill_print = $this->input->post('bill_print');
		$company_unique_code = $this->session->userdata('company_unique_code');
	        $include_child=$this->input->post('include_child');

		$divicondition="";
		$categorycondition="";
		$wardcondition=""; $loccondition="";$undertakingcondition = "";
		$doccondition="";
		$medcondition="";
		$schemacondition="";
		$occ_condition='';
		$arrangecond = ""; $bill_print_condition="";$InvoiceFrequency='';$cat_group_condition="";
		$discontinue_condition=""; $orderBy=''; $child_condition="";$vehiclefrequencycondition="";$undertakingcondition = "";$occurouteidcondition="";
		
		if($cpcb_register != "")
			if ($cpcb_register==0)
				$cpcb_register_condition="and h.registered<='$cpcb_register'";
			else
				$cpcb_register_condition="and h.registered='$cpcb_register'";
		else
		$cpcb_register_condition = "";
		
		if($include_child!=1)
		{
			$child_condition="and parent=0";
		}
		
		if($billing_type != "" )
		$InvoiceFrequency="and ed.InvoiceFrequency='$billing_type'";
		else
			$InvoiceFrequency = "";
			if($category_group != "" )
			$cat_group_condition="and c.master_cat_id=$category_group";
			else
			$cat_group_condition = "";

		if($divi != "" )
			$divicondition="and r.occu_division = $divi";
		else
			$divicondition="";

		if($category != "")
			 $categorycondition="and r.occu_category='$category'";
		else
			 $categorycondition="";

		if($occu_ward != "")
			 $wardcondition="and d.occu_ward = '$occu_ward'";
			else
			$wardcondition="";
		if($occu_location_id != "")
			$loccondition="and occu_location_id='$occu_location_id'";
		else
		$loccondition="";
		if($doc_id != "")
			$doccondition="";
		if($medical_id != "")
			$medcondition="";

		if($zone != "")
			$zonecondition="and r.zone='$zone'";
		else
			$zonecondition="";
			if($mpcb_zone != "")
			$mpcbzonecondition="and r.mpcb_zone='$mpcb_zone'";
		else
			$mpcbzonecondition="";

		if($discontinue_status != "")
			$discontinue_condition = "and r.discontinue_status='$discontinue_status'";
		else
			$discontinue_condition="";

		if($vehicle_frequency != "")
			$vehiclefrequencycondition="and r.vehicle_frequency='$vehicle_frequency'";
		else
			$vehiclefrequencycondition="";
					
		if ($undertaking != "") 
				$undertakingcondition = "and ed.undertaking='$undertaking'";	
		else
		$undertakingcondition="";

		if($occu_route_id != "")
		$occurouteidcondition="and find_in_set($occu_route_id, r.occu_route_id) ";
	else
		$occurouteidcondition="";

		if($occu_area != "")
			$citycondition="and r.occu_area='$occu_area'";
		else
			$citycondition="";
		if($bill_print != "")
			$bill_print_condition="and r.bill_print='$bill_print'";
		
		if($company_unique_code=='MH02') // nagpur
		{ $orderBy="one.cust_code"; }
		else
		{ $orderBy="one.occu_name"; }
		           

// $query = $this->db->query("select if(one.billing_bedwise='Y',one.bed_rate,monthly_charges)as bed_rate, one.billing_bedwise,
//         if(billing_freq='F','Yearly', if(billing_freq='M', 'monthly', if(billing_freq='Q', 'quarterly',if(billing_freq='H', 'Half Yr',''))))as billing_freq,one.mpcb_zone,one.remark,one.mpcb_registration_no,one.mpcb_date,one.mpcb_valid_upto,one.occu_email,one.occu_mobile,one.dr_birth_date,one.dr_mobile,one.occu_mobile1,one.occu_email1,one.occu_tel_office,one.ocuu_tel_resi,one.occu_pin,one.occu_add1,one.occu_add2,one.occu_add3,one.occu_add4,one.contact_person,one.reg_till_date,one.old_cust_no,one.name,one.zone,one.leave_days,one.leave_month,one.occu_area, one.discontinue_status, one.occupier_id, one.category_name, one.cust_code, one.working_time, one.occu_name, one.occu_registration,one.bill_print, one.is_closed, one.occu_closure_date, one.degree_reg_no, one.doctor_address, one.password, one.cust_no, one.vehicle_frequency, six.area_name,gst_number,pan_number, bnh_no, bnh_fdate, bnh_tdate, bnh_beds,IFNULL(four.beds,one.beds_count) as beds_counts, one.beds_count,charge_beds, three.loc_name, five.zonename, eight.est_type, nine.mpcb_zone_name,two.ward_name,six.area_name,one.satelite_station,one.undertaking,one.TaxCategory,one.InvoiceFrequency,eleven.rating_name,one.is_covid,one.master_cat_id,one.occu_route_id,seven.route_name,one.bill_print,one.occu_name_marathi,one.occu_add1_marathi,one.occu_add2_marathi,one.occu_add3_marathi,one.occu_add4_marathi,one.occu_pin_marathi,one.occu_area_marathi,one.occu_acti_date,one.dr_designation,one.mpcb_fdate,one.mpcb_beds,one.bnh_date,one.doctor_name,one.contact_ph_num,one.occu_schema_id,one.latitude,one.longitude,one.spcb_no,one.codestring,one.registered,one.city,one.hcf_type as htype,one.occu_category,one.certi_id as medical_ass,four.general_other_bed,four.maternity,four.icu_nicu_bed,four.special_beds,one.cat_group  
// from (select dr_birth_date,dr_mobile,r.occu_mobile1,r.occu_email1,satelite_station,undertaking,InvoiceFrequency,TaxCategory,rating_id,occu_email,occu_mobile,ocuu_tel_resi,occu_tel_office,occu_pin,contact_person,d.occu_ward, occu_location_id, d.name,c.master_cat_id, c.category_name, cust_code, r.occupier_id, occu_registration, degree_reg_no, doctor_address, beds_count,charge_beds,is_closed, occu_incharge_id,gst_number,pan_number,occu_name,occu_closure_date,working_time,occu_area,discontinue_status, occu_route_id, occu_typofest,old_cust_no,password,cust_no,reg_till_date,occu_add1,occu_add2,occu_add3,occu_add4,vehicle_frequency,r.remark,
// mpcb_registration_no,r.bill_print,r.mpcb_date,r.mpcb_valid_upto, bnh_no, bnh_fdate, bnh_tdate, bnh_beds,r.zone,r.mpcb_zone,bs.billing_freq,bs.bed_rate,bs.monthly_charges,bs.billing_bedwise,bs.billing_schema_trans_id,r.occu_name_marathi,r.occu_add1_marathi,r.occu_add2_marathi,r.occu_add3_marathi,r.occu_add4_marathi,r.occu_pin_marathi,r.occu_area_marathi,r.occu_acti_date,r.dr_designation,r.mpcb_fdate,r.mpcb_beds,r.bnh_date,r.doctor_name,r.contact_ph_num,r.occu_schema_id,
// h.latitude,r.leave_days,r.leave_month,r.is_covid,h.longitude,h.spcb_no,h.codestring,h.registered,h.city,t.hcf_type,r.occu_category,i.certi_id,cm.category_name as cat_group 
// from bmwregistration r,billing_schema_view bs, division_data_entity d,category_data_entity c , occupier_extra_details ed,hcf_cpcb_data h,cpcb_hcf_type t,occupier_incharge_certi_data_entity i,category_master cm where bs.billing_schema_id = r.occu_schema_id and r.occu_category=c.cat_id and r.occu_division=d.div_id and r.occupier_id=ed.occupier_id and r.occupier_id=h.occupier_id and c.hcf_type=t.sno and r.occupier_id=i.occupier_id and c.master_cat_id=cm.cat_id $divicondition $categorycondition $wardcondition $loccondition $zonecondition $mpcbzonecondition $citycondition $child_condition
// $cpcb_register_condition $bill_print_condition $undertakingcondition $InvoiceFrequency $cat_group_condition and occu_registration between '$from' and '$to' $discontinue_condition $vehiclefrequencycondition $occurouteidcondition
// ) as one inner join(select max(billing_schema_trans_id) as billing_schema_trans_id from billing_schema_view group by billing_schema_code having max(updated_date) ) as two1 on(one.billing_schema_trans_id=two1.billing_schema_trans_id)
// LEFT JOIN (select * from ward_data_entity) as two on (one.occu_ward=two.ward_id)
// LEFT JOIN (select * from location_data_entity l) as three on (one.occu_location_id=three.loc_id)
// LEFT JOIN (select occu_id, beds,general_other_bed,maternity,icu_nicu_bed,special_beds from (select * from occupier_bed_data_entity where date between '$from' and '$to' order by date desc) temp group by occu_id) as four on (one.occupier_id=four.occu_id)
// LEFT JOIN (select * from zone_master) as five on (one.zone=five.z_id)
// LEFT JOIN (select * from area_data_entity) as six on(one.occu_area= six.area_id)
// left join (select * from routemaster) as seven on (one.occu_route_id = seven.route_master_id)
// left join (select * from type_establishment_data_entry) as eight on (one.occu_typofest = eight.estid)
// left join (select * from mpcb_zone) as nine on (one.mpcb_zone = nine.mpcb_z_id)
// left join (select * from occupier_ratings) as eleven on (one.rating_id = eleven.rating_id)
// order by $orderBy,one.name,one.category_name");


$query = $this->db->query("select if(one.billing_bedwise='Y',one.bed_rate,monthly_charges)as bed_rate, one.billing_bedwise,
        if(billing_freq='F','Yearly', if(billing_freq='M', 'monthly', if(billing_freq='Q', 'quarterly',if(billing_freq='H', 'Half Yr',''))))as billing_freq,one.mpcb_zone,one.remark,one.mpcb_registration_no,one.mpcb_date,one.mpcb_valid_upto,one.occu_email,one.occu_mobile,one.dr_birth_date,one.dr_mobile,one.occu_mobile1,one.occu_email1,one.occu_tel_office,one.ocuu_tel_resi,one.occu_pin,one.occu_add1,one.occu_add2,one.occu_add3,one.occu_add4,one.contact_person,one.reg_till_date,one.old_cust_no,one.mbhm_5digit_no,one.name,one.zone,one.leave_days,one.leave_month,one.occu_area, one.discontinue_status, one.occupier_id, one.category_name, one.cust_code, one.working_time, one.occu_name, one.occu_registration,one.bill_print, one.is_closed, one.occu_closure_date, one.degree_reg_no, one.doctor_address, one.password, one.cust_no, one.vehicle_frequency, six.area_name,gst_number,pan_number, bnh_no, bnh_fdate, bnh_tdate, bnh_beds,IFNULL(four.beds,one.beds_count) as beds_counts, one.beds_count,charge_beds, three.loc_name, five.zonename, eight.est_type, nine.mpcb_zone_name,two.ward_name,six.area_name,one.satelite_station,one.undertaking,one.TaxCategory,one.InvoiceFrequency,eleven.rating_name,one.is_covid,one.master_cat_id,one.occu_route_id,seven.route_name,one.bill_print,one.occu_name_marathi,one.occu_add1_marathi,one.occu_add2_marathi,one.occu_add3_marathi,one.occu_add4_marathi,one.occu_pin_marathi,one.occu_area_marathi,one.occu_acti_date,one.dr_designation,one.mpcb_fdate,one.mpcb_beds,one.bnh_date,one.doctor_name,one.contact_ph_num,one.occu_schema_id,one.latitude,one.longitude,one.spcb_no,one.codestring,one.registered,one.city,one.hcf_type as htype,one.occu_category,twelve.certi_id as medical_ass,four.general_other_bed,four.maternity,four.icu_nicu_bed,four.special_beds,one.cat_group  
from (select dr_birth_date,dr_mobile,r.occu_mobile1,r.occu_email1,satelite_station,undertaking,InvoiceFrequency,TaxCategory,rating_id,occu_email,occu_mobile,ocuu_tel_resi,occu_tel_office,occu_pin,contact_person,d.occu_ward, occu_location_id, d.name,c.master_cat_id, c.category_name, cust_code, r.occupier_id, occu_registration, degree_reg_no, doctor_address, beds_count,charge_beds,is_closed, occu_incharge_id,gst_number,pan_number,occu_name,occu_closure_date,working_time,occu_area,discontinue_status, occu_route_id, occu_typofest,old_cust_no,password,cust_no,reg_till_date,occu_add1,occu_add2,occu_add3,occu_add4,vehicle_frequency,r.remark,
mpcb_registration_no,r.bill_print,r.mpcb_date,r.mpcb_valid_upto, bnh_no, bnh_fdate, bnh_tdate, bnh_beds,r.zone,r.mpcb_zone,bs.billing_freq,bs.bed_rate,bs.monthly_charges,bs.billing_bedwise,bs.billing_schema_trans_id,r.occu_name_marathi,r.occu_add1_marathi,r.occu_add2_marathi,r.occu_add3_marathi,r.occu_add4_marathi,r.occu_pin_marathi,r.occu_area_marathi,r.occu_acti_date,r.dr_designation,r.mpcb_fdate,r.mpcb_beds,r.bnh_date,r.doctor_name,r.contact_ph_num,r.occu_schema_id,
h.latitude,r.leave_days,r.leave_month,r.mbhm_5digit_no,r.is_covid,h.longitude,h.spcb_no,h.codestring,h.registered,h.city,t.hcf_type,r.occu_category,cm.category_name as cat_group 
from bmwregistration r,billing_schema_view bs, division_data_entity d,category_data_entity c , occupier_extra_details ed,hcf_cpcb_data h,cpcb_hcf_type t, category_master cm where bs.billing_schema_id = r.occu_schema_id and r.occu_category=c.cat_id and r.occu_division=d.div_id and r.occupier_id=ed.occupier_id and r.occupier_id=h.occupier_id and c.hcf_type=t.sno and c.master_cat_id=cm.cat_id $divicondition $categorycondition $wardcondition $loccondition $zonecondition $mpcbzonecondition $citycondition $child_condition
$cpcb_register_condition $bill_print_condition $undertakingcondition $InvoiceFrequency $cat_group_condition and occu_registration between '$from' and '$to' $discontinue_condition $vehiclefrequencycondition $occurouteidcondition
) as one inner join(select max(billing_schema_trans_id) as billing_schema_trans_id from billing_schema_view group by billing_schema_code having max(updated_date) ) as two1 on(one.billing_schema_trans_id=two1.billing_schema_trans_id)
LEFT JOIN (select * from ward_data_entity) as two on (one.occu_ward=two.ward_id)
LEFT JOIN (select * from location_data_entity l) as three on (one.occu_location_id=three.loc_id)
LEFT JOIN (select occu_id, beds,general_other_bed,maternity,icu_nicu_bed,special_beds from (select * from occupier_bed_data_entity where date between '$from' and '$to' order by date desc) temp group by occu_id) as four on (one.occupier_id=four.occu_id)
LEFT JOIN (select * from zone_master) as five on (one.zone=five.z_id)
LEFT JOIN (select * from area_data_entity) as six on(one.occu_area= six.area_id)
left join (select * from routemaster) as seven on (one.occu_route_id = seven.route_master_id)
left join (select * from type_establishment_data_entry) as eight on (one.occu_typofest = eight.estid)
left join (select * from mpcb_zone) as nine on (one.mpcb_zone = nine.mpcb_z_id)
left join (select * from occupier_ratings) as eleven on (one.rating_id = eleven.rating_id)
left join (select * from occupier_incharge_certi_data_entity) as twelve on (one.occupier_id = twelve.occupier_id)
order by $orderBy,one.name,one.category_name");
//log_message("debug","Get occupier list: ".$this->db->last_query());


return $query->result();

}


	function get_stock_statement()
	{
		$query = $this->db->get('bagstockreport');
		return $query->result();
	}

	function get_sale_statement()
	{
		$this->db->join('bag_sale_header','bag_sale_transaction_data_entity.invoice_id = bag_sale_header.invoice_id');
		$this->db->join('bmwregistration','bag_sale_header.occupier_id = bmwregistration.occupier_id');
		$query = $this->db->get('bag_sale_transaction_data_entity');
		return $query->result();
	}

	function get_sale_statement_result()
	{
		date_default_timezone_set('Asia/Kolkata');
		$corpo=$this->input->post('corpo');
		$direct=$this->input->post('direct');
		$divi=$this->input->post('division');
		$category=$this->input->post('category');
		$from=$this->input->post('from');
		$to=$this->input->post('to');

		if($category=="0")
		{
				if($direct=="2")
				{
				 $query=$this->db->query("SELECT * FROM bag_sale_transaction_data_entity,bmwregistration ,corporation_data_entity,category_data_entity,ward_data_entity,bag_sale_header
					Where occu_corp_id='$corpo'
					AND occu_division = '$divi'
					AND bag_sale_transaction_data_entity.invoice_id = bag_sale_header.invoice_id
					AND bag_sale_header.occupier_id = bmwregistration.occupier_id
					AND bag_sale_header.sale_date BETWEEN '$from' AND '$to'
					AND (cust_code LIKE '%BB00%'
					OR cust_code LIKE '%DP00%'
					OR cust_code LIKE '%NH00%'
					OR cust_code LIKE '%PL00%'
					OR cust_code LIKE '%DN00%'
					OR cust_code LIKE '%OT00%'
					OR cust_code LIKE '%PD00%'
					OR cust_code LIKE '%PN00%' )

					");
					    return $query->result();
			    }
				else
				{
				$query=$this->db->query("SELECT * FROM bag_sale_transaction_data_entity,bmwregistration ,corporation_data_entity,category_data_entity,ward_data_entity,bag_sale_header
					Where occu_corp_id='$corpo'
					AND occu_division = '$divi'
					AND bag_sale_transaction_data_entity.invoice_id = bag_sale_header.invoice_id
					AND bag_sale_header.occupier_id = bmwregistration.occupier_id
					AND bag_sale_header.sale_date BETWEEN '$from' AND '$to'
					AND (cust_code LIKE '%BB05%'
					OR cust_code LIKE '%DP05%'
					OR cust_code LIKE '%NH05%'
					OR cust_code LIKE '%PL05%'
					OR cust_code LIKE '%DN05%'
					OR cust_code LIKE '%OT05%'
					OR cust_code LIKE '%PD05%'
					OR cust_code LIKE '%PN05%' )

					");
					       return $query->result();
				}
			}
	else{
			if($direct=="2")
			{
			 $query=$this->db->query("SELECT * FROM bag_sale_transaction_data_entity,bmwregistration ,corporation_data_entity,category_data_entity,ward_data_entity,bag_sale_header
					Where occu_corp_id='$corpo'
					AND occu_division = '$divi'
					AND bag_sale_transaction_data_entity.invoice_id = bag_sale_header.invoice_id
					AND bag_sale_header.occupier_id = bmwregistration.occupier_id
					AND bag_sale_header.sale_date BETWEEN '$from' AND '$to'
					AND (cust_code LIKE '%BB00%'
					OR cust_code LIKE '%DP00%'
					OR cust_code LIKE '%NH00%'
					OR cust_code LIKE '%PL00%'
					OR cust_code LIKE '%DN00%'
					OR cust_code LIKE '%OT00%'
					OR cust_code LIKE '%PD00%'
					OR cust_code LIKE '%PN00%' )

				");
				    return $query->result();
		    }
			else
			{
			$query=$this->db->query("SELECT * FROM bag_sale_transaction_data_entity,bmwregistration ,corporation_data_entity,category_data_entity,ward_data_entity,bag_sale_header
					Where occu_corp_id='$corpo'
					AND occu_division = '$divi'
					AND bag_sale_transaction_data_entity.invoice_id = bag_sale_header.invoice_id
					AND bag_sale_header.occupier_id = bmwregistration.occupier_id
					AND sbag_sale_header.sale_date BETWEEN '$from' AND '$to'
					AND (cust_code LIKE '%BB05%'
					OR cust_code LIKE '%DP05%'
					OR cust_code LIKE '%NH05%'
					OR cust_code LIKE '%PL05%'
					OR cust_code LIKE '%DN05%'
					OR cust_code LIKE '%OT05%'
					OR cust_code LIKE '%PD05%'
					OR cust_code LIKE '%PN05%' )

				");
				       return $query->result();
			}
	   }

	}

	function get_stock_statement_result()
	{
		$from=$this->input->post('from');
		$to=$this->input->post('to');

		$query=$this->db->query("select * from bmwregistration where occu_regi_date BETWEEN '$from' AND '$to'");

		return $query->result();
	}
	//Occupier Connected List

	function get_connected_occupier() {
	    $this->db->join('corporation_data_entity','bmwregistration.occu_corp_id = corporation_data_entity.corp_id');
		$this->db->where('occu_closure_date',NULL);
		$query = $this->db->get('bmwregistration');
		return $query->result();
	}
	//new
	function get_occupier_list() {

		$corpo=$this->input->post('corpo');
		$divi=$this->input->post('division');
		$category=$this->input->post('category');
		$occu_schema=$this->input->post('occu_schema_id');
		$from=date('Y-m-d',strtotime($this->input->post('from')));
		$sort=$this->input->post('sorto');
		$occu_ward=$this->input->post('occu_ward');
		$occu_location_id=$this->input->post('occu_location_id');
		$doc_id=$this->input->post('doc_id');
		$medical_id=$this->input->post('medical_id');
		$close_occupier=$this->input->post('close_occupier');
		$discontinue_status = $this->input->post('discontinue_status');
		$zone=$this->input->post('zone');
		$mpcb_zone=$this->input->post('mpcb_zone');
		$occu_area=$this->input->post('city');
		$arrange = $this->input->post('sorto');
		$bill_print = $this->input->post('bill_print');
		$undertaking = $this->input->post('undertaking');
		// $occu_route_id = implode(',',$this->input->post('occu_route_id'));
		$occu_route_id = $this->input->post('occu_route_id');

		$vehicle_frequency = $this->input->post('vehicle_frequency');

			$divicondition="";
			$categorycondition="";
			$wardcondition="";
			$loccondition="";
			$doccondition="";
			$medcondition="";
			$schemacondition="";
			$occ_condition='';
			$discontinue_condition=""; $orderBy=''; 
			$corpoation= $this->session->userdata('corporation');
			$company_unique_code= $this->session->userdata('company_unique_code');
	
			
			$corpoation= $this->session->userdata('corporation');
			$citycondition ="and r.occu_area in($corpoation)"; 
	
			if($divi != "" )
		$divicondition="and r.occu_division = $divi";
	else
		$divicondition="";

	if($category != "")
		 $categorycondition="and r.occu_category='$category'";
	else
		 $categorycondition="";

	if($occu_ward != "")
		 $wardcondition="and d.occu_ward = '$occu_ward'";
		else
		$wardcondition="";
	if($occu_location_id != "")
		$loccondition="and occu_location_id='$occu_location_id'";
	else
	$loccondition="";
	if($doc_id != "")
		$doccondition="";
	if($medical_id != "")
		$medcondition="";

	if($zone != "")
		$zonecondition="and r.zone='$zone'";
	else
		$zonecondition="";
		if($mpcb_zone != "")
		$mpcbzonecondition="and r.mpcb_zone='$mpcb_zone'";
	else
		$mpcbzonecondition="";

	if($discontinue_status != "")
		$discontinue_condition = "and r.discontinue_status='$discontinue_status'";
	else
		$discontinue_condition="";

	if($occu_area != "")
		$citycondition="and r.occu_area='$occu_area'";
	else
		$citycondition="";

		if ($undertaking != "") 
				$undertakingcondition = "and ed.undertaking='$undertaking'";	
		else
		$undertakingcondition="";

		if($vehicle_frequency != "")
		$vehiclefrequencycondition="and r.vehicle_frequency='$vehicle_frequency'";
	else
		$vehiclefrequencycondition="";
		if($occu_route_id != "")
		$occurouteidcondition="and find_in_set($occu_route_id, r.occu_route_id) ";
	else
		$occurouteidcondition="";



		// $query=$this->db->query("select one.occu_route_id,one.mpcb_zone,one.remark,one.mpcb_registration_no,one.mpcb_date,one.mpcb_valid_upto,one.occu_email,one.occu_mobile,one.occu_tel_office,one.ocuu_tel_resi, one.occu_pin,one.occu_add1,one.occu_add2,one.occu_add3,one.occu_add4,one.contact_person,one.reg_till_date,one.old_cust_no,one.name,one.zone,one.occu_area, one.discontinue_status, one.occupier_id, one.category_name, one.cust_code, one.working_time, one.occu_name, one.occu_registration, one.is_closed, one.occu_closure_date, one.degree_reg_no, one.doctor_address, one.password, one.cust_no, one.vehicle_frequency, six.area_name,gst_number,pan_number, bnh_no, bnh_fdate, bnh_tdate, bnh_beds,IFNULL(four.beds,one.beds_count) as beds_counts, one.beds_count,charge_beds, three.loc_name, five.zonename, seven.route_name, eight.est_type, nine.mpcb_zone_name,two.ward_name,six.area_name,one.satelite_station,one.undertaking,eleven.rating_name 
		// from (select satelite_station,undertaking,rating_id,occu_email,occu_mobile,ocuu_tel_resi,occu_tel_office,occu_pin,contact_person,d.occu_ward, occu_location_id, d.name, category_name, cust_code, r.occupier_id, occu_registration, degree_reg_no, doctor_address, beds_count,charge_beds,is_closed, occu_incharge_id,gst_number,pan_number,occu_name,occu_closure_date,working_time,occu_area,discontinue_status, occu_route_id, occu_typofest,old_cust_no,password,cust_no,reg_till_date,occu_add1,occu_add2,occu_add3,occu_add4,vehicle_frequency,r.remark,
		// mpcb_registration_no,r.mpcb_date,r.mpcb_valid_upto, bnh_no, bnh_fdate, bnh_tdate, bnh_beds,r.zone,r.mpcb_zone from bmwregistration r, division_data_entity d,category_data_entity c,occupier_extra_details ed where r.occu_category=c.cat_id and r.occu_division=d.div_id and r.occupier_id=ed.occupier_id
		// $divicondition
		// $categorycondition
		// $wardcondition
		// $loccondition
		// $zonecondition
		// $mpcbzonecondition
		// $citycondition
		// $vehiclefrequencycondition
		// $occurouteidcondition
		// $undertakingcondition
		// and occu_registration <='$from'
		// $discontinue_condition
		// ) as one
		// LEFT JOIN (select * from ward_data_entity) as two on (one.occu_ward=two.ward_id)
		// LEFT JOIN (select * from location_data_entity l) as three on (one.occu_location_id=three.loc_id)
		// LEFT JOIN (select occu_id, beds from (select * from occupier_bed_data_entity where date<='$from'  order by date desc) temp group by occu_id) as four on (one.occupier_id=four.occu_id)
		// LEFT JOIN (select * from zone_master) as five on (one.zone=five.z_id)
		// LEFT JOIN (select * from area_data_entity) as six on(one.occu_area= six.area_id)
		// left join (select * from routemaster) as seven on (one.occu_route_id = seven.route_master_id)
		// left join (select * from type_establishment_data_entry) as eight on (one.occu_typofest = eight.estid)
		// left join (select * from mpcb_zone) as nine on (one.mpcb_zone = nine.mpcb_z_id)
		// left join (select * from occupier_ratings) as eleven on (one.rating_id = eleven.rating_id)
		// order by one.name,one.category_name");

		$query=$this->db->query("select if(one.billing_bedwise='Y',one.bed_rate,monthly_charges)as bed_rate, 
        if(billing_freq='F','Yearly', if(billing_freq='M', 'monthly', if(billing_freq='Q', 'quarterly',if(billing_freq='H', 'Half Yr',''))))as billing_freq,  TaxCategory , InvoiceFrequency, one.occu_route_id,one.mpcb_zone,one.remark,one.mpcb_registration_no,one.mpcb_date,one.mpcb_valid_upto,one.occu_email,one.occu_mobile,one.occu_tel_office,one.ocuu_tel_resi, one.occu_pin,one.occu_add1,one.occu_add2,one.occu_add3,one.occu_name_marathi,one.occu_add1_marathi,one.occu_add2_marathi,one.occu_add3_marathi,one.occu_add4_marathi,one.occu_pin_marathi,one.occu_area_marathi,one.occu_add4,one.dr_birth_date,one.contact_person,one.reg_till_date,one.old_cust_no,one.name,one.zone,one.occu_area, one.discontinue_status, one.occupier_id, one.category_name, one.cust_code, one.working_time, one.occu_name, one.occu_registration, one.is_closed, one.occu_closure_date, one.degree_reg_no, one.doctor_address, one.password, one.cust_no, one.vehicle_frequency,one.leave_days,one.leave_month, six.area_name,gst_number,pan_number, bnh_no, bnh_fdate, bnh_tdate, bnh_beds,IFNULL(four.beds,one.beds_count) as beds_counts,one.is_covid,one.bill_print, one.beds_count,charge_beds, three.loc_name, five.zonename, seven.route_name, eight.est_type, nine.mpcb_zone_name,two.ward_name,six.area_name,one.satelite_station,one.undertaking,eleven.rating_name,h.latitude,h.longitude,h.spcb_no,h.hcf_type,h.codestring,h.city 
		from (select ed.dr_birth_date,TaxCategory , InvoiceFrequency,satelite_station, undertaking,rating_id,occu_email,occu_mobile,ocuu_tel_resi,occu_tel_office,occu_pin,contact_person,d.occu_ward, occu_location_id, d.name, category_name, cust_code, r.occupier_id, occu_registration, degree_reg_no, doctor_address, beds_count,charge_beds,is_closed, occu_incharge_id,gst_number,pan_number,occu_name,occu_closure_date,working_time,occu_area,discontinue_status, occu_route_id, occu_typofest,old_cust_no,password,cust_no,reg_till_date,occu_add1,occu_add2,occu_add3,occu_add4,vehicle_frequency,r.remark,
		mpcb_registration_no,r.occu_name_marathi,r.occu_add1_marathi,r.occu_add2_marathi,r.occu_add3_marathi,r.occu_add4_marathi,r.occu_pin_marathi,r.occu_area_marathi,r.bill_print,r.is_covid,r.leave_days,r.leave_month,r.mpcb_date,r.mpcb_valid_upto, bnh_no, bnh_fdate, bnh_tdate, bnh_beds,r.zone,r.mpcb_zone,bs.billing_freq,bs.bed_rate,bs.monthly_charges,bs.billing_bedwise,bs.billing_schema_trans_id from bmwregistration r, billing_schema_view bs, division_data_entity d,category_data_entity c,occupier_extra_details ed where bs.billing_schema_id = r.occu_schema_id and r.occu_category=c.cat_id and r.occu_division=d.div_id and r.occupier_id=ed.occupier_id
		$divicondition
		$categorycondition
		$wardcondition
		$loccondition
		$zonecondition
		$mpcbzonecondition
		$citycondition
		$vehiclefrequencycondition
		$occurouteidcondition
		$undertakingcondition
		and occu_registration <='$from'
		$discontinue_condition
		) as one  inner join(select max(billing_schema_trans_id) as billing_schema_trans_id from billing_schema_view group by billing_schema_code having max(updated_date) ) as two1 on(one.billing_schema_trans_id=two1.billing_schema_trans_id)
		LEFT JOIN (select * from ward_data_entity) as two on (one.occu_ward=two.ward_id)
		LEFT JOIN (select * from location_data_entity l) as three on (one.occu_location_id=three.loc_id)
		LEFT JOIN (select occu_id, beds from (select * from occupier_bed_data_entity where date<='$from'  order by date desc) temp group by occu_id) as four on (one.occupier_id=four.occu_id)
		LEFT JOIN (select * from zone_master) as five on (one.zone=five.z_id)
		LEFT JOIN (select * from area_data_entity) as six on(one.occu_area= six.area_id)
		left join (select route_master_id, route_name from routemaster) as seven on (one.occu_route_id=seven.route_master_id)
		left join (select est_type,estid from type_establishment_data_entry) as eight on (one.occu_typofest = eight.estid)
		left join (select mpcb_zone_name, mpcb_z_id from mpcb_zone) as nine on (one.mpcb_zone = nine.mpcb_z_id)
		left join (select * from occupier_ratings) as eleven on (one.rating_id = eleven.rating_id)
		left join (select * from hcf_cpcb_data) as h on (one.occupier_id = h.occupier_id)
		order by one.name,one.category_name");



		return $query->result();
		
		}
		

	
//old
	function get_occupier_list_old() 
	{
		$corpo=$this->input->post('corpo');
		$direct=$this->input->post('direct');
		$divi=$this->input->post('division');
		$category=$this->input->post('category');
		$occu_schema=$this->input->post('occu_schema_id');
		//$from=date('Y-m-d',strtotime($from));
		$from = date('Y-m-d',strtotime($this->input->post('from')));
		$sort=$this->input->post('sorto');
		$occu_ward=$this->input->post('occu_ward');
		$occu_location_id=$this->input->post('occu_location_id');
		$zone=$this->input->post('zone');
		$mpcb_zone=$this->input->post('mpcb_zone');
		$occu_area=$this->input->post('city');
		$doc_id=$this->input->post('doc_id');
		$medical_id=$this->input->post('medical_id');
		$close_occupier=$this->input->post('close_occupier');
		$discontinue_status=$this->input->post('discontinue_status');

		$divicondition=""; $categorycondition=""; $wardcondition=""; $loccondition=""; $zonecondition="";$mpcbzonecondition="";
		$citycondition=""; $doccondition=""; $medcondition=""; $schemacondition=""; $discontinue_condition="";

		//$close_condition='';
		/* for close occupier
		if($close_occupier=='0')
		{
			$close_condition="and is_closed='0'";
		}
		elseif ($close_occupier=='1') {
			//$occ_condition="and is_closed='$close_occupier' and occu_closure_date>'$from'";
			$close_condition="";
		}
		*/
		$corpoation= $this->session->userdata('corporation');
		$company_unique_code= $this->session->userdata('company_unique_code');

		
		$corpoation= $this->session->userdata('corporation');
		$citycondition ="and r.occu_area in($corpoation)"; 

		
		if($divi != "")
			$divicondition="and r.occu_division = $divi";
else
$divicondition="";
		if($category != "")
			 $categorycondition="and r.occu_category='$category'";
else
$categorycondition="";
		if($occu_ward != "")
			 $wardcondition="and d.occu_ward = '$occu_ward'";
		else
		$wardcondition="";
		if($occu_location_id != "")
			$loccondition="and r.occu_location_id='$occu_location_id'";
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



   	        if($occu_area != "")
			$citycondition="and r.occu_area='$occu_area'";
		else if($occu_area== "" && $corpoation==0)
			$citycondition="and r.occu_area in($corpoation)";
else
$citycondition="";
		if($discontinue_status != "")
			$discontinue_condition = "and r.discontinue_status='$discontinue_status'";
			$discontinue_condition ="";
		if($doc_id != "")
			$doccondition="";
		if($medical_id != "")
			$medcondition="";


			//  $query=$this->db->query("select one.old_cust_no,one.name,one.zone,one.occu_area, one.discontinue_status, one.occupier_id, one.occu_division, one.category_name, one.cust_code, occu_add1,occu_add2,occu_add3,occu_add4,occu_pin,occu_name_marathi, occu_add1_marathi , occu_add2_marathi, occu_add3_marathi,occu_add4_marathi, occu_pin_marathi,occu_area_marathi,
			//  one.working_time, one.occu_name, one.occu_registration,one.is_closed,one.occu_closure_date, one.degree_reg_no, one.doctor_address, one.password, one.cust_no,
			//  IFNULL(four.beds,one.beds_count) as beds_count, three.loc_name, five.zonename, seven.route_name, eight.est_type from
			//  (select occu_ward as occupier_ward, occu_location_id, d.name, category_name, cust_code, occupier_id, occu_registration, degree_reg_no, doctor_address, beds_count,is_closed, occu_incharge_id,
			//  occu_name,occu_closure_date,working_time,zone,occu_area,discontinue_status, occu_route_id, occu_typofest,old_cust_no,password,cust_no,occu_add1,occu_add2,occu_add3,occu_add4,occu_pin, occu_name_marathi, occu_add1_marathi , occu_add2_marathi, occu_add3_marathi,occu_add4_marathi, occu_pin_marathi,occu_area_marathi, occu_division from
			//  bmwregistration r, division_data_entity d,category_data_entity c where r.occu_category=c.cat_id and r.occu_division=d.div_id
			//  $divicondition
			//  $categorycondition
			//  $wardcondition
			//  $loccondition
			//  $zonecondition
			//  $citycondition
			//  and occu_registration <='$from'
			//  $discontinue_condition
			//  ) as one LEFT JOIN
			//  (select ward_id, ward_name from ward_data_entity) as two on (one.occu_ward=two.ward_id) LEFT JOIN
			//  (select loc_id,loc_name from location_data_entity l) as three on (one.occu_location_id=three.loc_id)
			//  LEFT JOIN (select occu_id, beds from (select * from occupier_bed_data_entity where date<='$from' order by date desc limit 1) temp ) as four on (one.occupier_id=four.occu_id)
			//  LEFT JOIN (select z_id,zonename from zone_master) as five on (one.zone=five.z_id)
			//  LEFT JOIN (select area_id,area_name from area_data_entity) as six on(one.occu_area= six.area_id)
            //     left join (select * from routemaster) as seven on (one.occu_route_id = seven.route_master_id)
            //     left join (select * from type_establishment_data_entry) as eight on (one.occu_typofest = eight.estid)
			//  order by one.occu_name;");

			$query=$this->db->query("select one.vehicle_frequency,one.old_cust_no,one.name,one.zone,one.mpcb_zone,one.occu_area, one.discontinue_status, one.occupier_id, one.occu_division, one.category_name, one.cust_code, occu_add1,occu_add2,occu_add3,occu_add4,occu_pin,occu_name_marathi, occu_add1_marathi , occu_add2_marathi, occu_add3_marathi,occu_add4_marathi, occu_pin_marathi,occu_area_marathi, one.working_time, one.occu_name, one.occu_registration,one.is_closed,one.occu_closure_date, one.degree_reg_no, one.doctor_address, one.password, one.cust_no, IFNULL(four.beds,one.beds_count) as beds_count, three.loc_name, five.zonename,seven.route_name, eight.est_type, nine.mpcb_zone_name,two.ward_name,six.area_name,ten.satelite_station,ten.undertaking,eleven.rating_name from(select d.occu_ward as occupier_ward, occu_location_id, d.name, category_name, cust_code, occupier_id, occu_registration, degree_reg_no, doctor_address, beds_count,is_closed, occu_incharge_id,r.vehicle_frequency, occu_name,occu_closure_date,working_time,occu_area,discontinue_status, occu_route_id, occu_typofest,old_cust_no,password,cust_no,occu_add1,occu_add2,occu_add3,occu_add4,occu_pin, occu_name_marathi, occu_add1_marathi , occu_add2_marathi, occu_add3_marathi,occu_add4_marathi, occu_pin_marathi,occu_area_marathi, occu_division,r.zone,r.mpcb_zone from bmwregistration r, division_data_entity d,category_data_entity c where r.occu_category=c.cat_id and r.occu_division=d.div_id 
			$divicondition
			$categorycondition
			$wardcondition
			$loccondition
			$zonecondition
			$mpcbzonecondition
			$citycondition
			and occu_registration <='$from'
			$discontinue_condition
) as one
LEFT JOIN (select * from ward_data_entity) as two on (one.occupier_ward=two.ward_id)
LEFT JOIN (select * from location_data_entity l) as three on (one.occu_location_id=three.loc_id)
LEFT JOIN (select occu_id, beds from (select * from occupier_bed_data_entity where date<='$from' order by date desc limit 1) temp ) as four on (one.occupier_id=four.occu_id)
LEFT JOIN (select * from zone_master) as five on (one.zone=five.z_id)
LEFT JOIN (select * from area_data_entity) as six on(one.occu_area= six.area_id)
left join (select * from routemaster) as seven on (one.occu_route_id = seven.route_master_id)
left join (select * from type_establishment_data_entry) as eight on (one.occu_typofest = eight.estid)
left join (select * from mpcb_zone) as nine on (one.mpcb_zone = nine.mpcb_z_id)
left join (select * from occupier_extra_details) as ten on (one.occupier_id = ten.occupier_id)
left join (select * from occupier_ratings) as eleven on (ten.rating_id = eleven.rating_id)
order by one.occu_name");
	           return $query->result();
		//one.occu_name,one.name,one.category_name

	   } 

	//reminders birthday
	function get_birthday_record() {

		$query=$this->db->query("SELECT *
				FROM bmwregistration ,occupier_incharge_data_entity
				WHERE bmwregistration.occu_incharge_id =occupier_incharge_data_entity.incharge_id
				and (is_closed!='YES' OR is_closed is NULL)
				AND incharge_dob!='1900-1-1'
				AND incharge_anniversery!='1900-1-1'
				");

				return $query->result();
	}

	//

	function get_security_deposit_with_pespl() {
/* select 0 as expect_amount, one.cust_code,one.occu_name,coalesce(two.VoucherAmt,0) as deposit_amount from (select ledger_id,cust_code,occu_name, occu_division from bmwregistration r, division_data_entity d where r.occu_division=d.div_id and d.direct_billing='Y') as one LEFT JOIN (select VoucherAmt, VoucherCredit from directoccupdeposit) as two on (one.ledger_id=two.VoucherCredit) order by one.cust_code;");
*/

		$query=$this->db->query("select one.cust_code,one.occu_name,one.occu_acti_date,
		DAY(LAST_DAY(one.occu_acti_date)) as nodays,one.beds_count,coalesce(two.VoucherAmt,0) as deposit_amount,
		 coalesce(three.cor_sec_period,0) as cor_sec_period,
		  coalesce(three.cor_sec_amount,0) as cor_sec_amount,
		   coalesce(three.pespl_sec_dep_amount,0) as pespl_sec_dep_amount,
		    coalesce(three.pespl_sec_period,0) as pespl_sec_period,
		     coalesce(monthly_charges,0) as monthly_charges,
		     coalesce(per_day,0) as per_day, coalesce(bed_rate,0) as bed_rate
		     from (select ledger_id,cust_code,occu_acti_date,occu_name, occu_division, occu_schema_id, beds_count
		     from bmwregistration r, division_data_entity d
		     where r.occu_division=d.div_id
		     and d.direct_billing='Y') as one LEFT JOIN
		     (select VoucherAmt, VoucherDate, VoucherCredit
		     from directoccupdeposit) as two on
		     (one.ledger_id=two.VoucherCredit) LEFT JOIN
		     (select * from (select updated_date,billing_schema_id, schema_name, cor_sec_period,
		      cor_sec_amount, pespl_sec_dep_amount, pespl_sec_period,
		       monthly_charges, per_day, bed_rate
		       from billing_schema
		       order by updated_date desc) temp
		       order by billing_schema_id, updated_date desc) as three on
		       (one.occu_schema_id=three.billing_schema_id
		       and three.updated_date < one.occu_acti_date)
		       group by one.cust_code
		       order by one.cust_code;");


		return $query->result();
	}
	/*for bmw from deposit query*/
	function get_security_deposit_with_pespl_individual($occupier_id,$from,$to) {
/* select 0 as expect_amount, one.cust_code,one.occu_name,coalesce(two.VoucherAmt,0) as deposit_amount from (select ledger_id,cust_code,occu_name, occu_division from bmwregistration r, division_data_entity d where r.occu_division=d.div_id and d.direct_billing='Y') as one LEFT JOIN (select VoucherAmt, VoucherCredit from directoccupdeposit) as two on (one.ledger_id=two.VoucherCredit) order by one.cust_code;");
*/

		$query=$this->db->query("select one.cust_code,one.occu_name,one.occu_acti_date,
		DAY(LAST_DAY(one.occu_acti_date)) as nodays,one.beds_count,coalesce(two.VoucherAmt,0) as deposit_amount,
		 coalesce(three.cor_sec_period,0) as cor_sec_period,
		  coalesce(three.cor_sec_amount,0) as cor_sec_amount,
		   coalesce(three.pespl_sec_dep_amount,0) as pespl_sec_dep_amount,
		    coalesce(three.pespl_sec_period,0) as pespl_sec_period,
		     coalesce(monthly_charges,0) as monthly_charges,
		     coalesce(per_day,0) as per_day, coalesce(bed_rate,0) as bed_rate
		     from (select ledger_id,cust_code,occu_acti_date,occu_name, occu_division, occu_schema_id, beds_count
		     from bmwregistration r, division_data_entity d
		     where r.occu_division=d.div_id
		     and r.occupier_id='$occupier_id') as one LEFT JOIN
		     (select VoucherAmt, VoucherDate, VoucherCredit
		     from directoccupdeposit
		     where VoucherDate between '$from' and '$to'
		     ) as two on
		     (one.ledger_id=two.VoucherCredit) LEFT JOIN
		     (select * from (select updated_date,billing_schema_id, schema_name, cor_sec_period,
		      cor_sec_amount, pespl_sec_dep_amount, pespl_sec_period,
		       monthly_charges, per_day, bed_rate
		       from billing_schema
		       order by updated_date desc) temp
		       order by billing_schema_id, updated_date desc) as three on
		       (one.occu_schema_id=three.billing_schema_id
		       and three.updated_date < one.occu_acti_date)
		       group by one.cust_code
		       order by one.cust_code;");


		return $query->result();
	}

	//Yearly Advance Billing reminder

	function advance_billing_reminder()
	{
		$query=$this->db->query(" select * from (select occupier_id,cust_code,occu_name,occu_registration,GrandTotal,monthly_charges,FromDate,ToDate
		from bmwregistration,billing_schema_view,invoice_master
		where bmwregistration.occu_schema_id = billing_schema_view.billing_schema_id
		and bmwregistration.occupier_id = invoice_master.CustomerID and (invoicecode not like '%EX%' or invoicecode not like '%TR%')
		and (is_closed!='YES' OR is_closed is NULL)  order by invoicedate desc ) temp group by occupier_id ");

		return $query->result();
	}

	//ajax of list occupier
	function get_division_change()
	{

			{
				$query= $this->db->query("select * from division_data_entity order by name asc" );
			}


		return $query->result();
		}
	function get_direct_division()
		{
		$direct=$this->input->post('direct');
	$query= $this->db->query("select * from division_data_entity where direct_billing='Y' order by name asc" );

		return $query->result();
		}

	function get_all_division()
	{
	$direct=$this->input->post('direct');
	$query=$this->db->query("select * from division_data_entity order by name asc");
	return $qurey->result();
	}




	function get_category_change()
	{
		$div_id = $this->input->post('div_id');
		$query= $this->db->query("select distinct category_name,cat_id from category_data_entity c,bmwregistration r  where r.occu_category=c.cat_id and r.occu_division='$div_id';" );

		return $query->result();
	}

	//billing break-wise


	function get_billing_records()
	{
		$divi=$this->input->post('division_id');
		$occu_ward=$this->input->post('occu_ward');
		$occu_schema=$this->input->post('occu_schema_id');
		$category=$this->input->post('category');
		$from=$this->input->post('from');
		$divicondition="";
		$schemacondition="";
		$wardcondition="";
		$categorycondition="";

		if($divi != "" )
		 $divicondition="and br.occu_division = $divi";
		else
			$divicondition="";

		if($category != "")
			 $categorycondition="and br.occu_category='$category'";
		else
			 $categorycondition="";
		if($occu_schema != "")
			 $schemacondition="and billing_schema_id='$occu_schema'";
		if($occu_ward != "")
			 $wardcondition="and occu_ward = '$occu_ward'";

		$query=$this->db->query("select one.cust_code,one.ledger_id,one.occupier_id,one.occu_tel_office,one.ocuu_tel_resi,one.occu_mobile,
		 one.contact_person,one.VoucherDate,one.occu_name,one.occu_add1,one.occu_add2,one.occu_add3,one.occu_add4,one.occu_pin,
		 one.Amount, two.VoucherDate as Vdate, two.Amount as billamt,two.SupBillNo from
		 (select occupier_id,cust_code,ledger_id,occu_name,occu_add1,occu_add2,occu_add3,occu_add4,occu_pin,contact_person,occu_tel_office,ocuu_tel_resi,occu_mobile,
		 contact_ph_num,VoucherDate,Amount from
		 (select * from ledger_transactions l where VoucherType= 'R'
		 and VoucherDate<='$from' order by VoucherDate desc) temp,
		 category_data_entity c, bmwregistration br
		 where br.ledger_id=temp.OccupierID
		 and br.occu_category = c.cat_id
		 $categorycondition
		 $schemacondition
		 $divicondition
		 group by OccupierID) as one
		 INNER JOIN (select l.VoucherDate,Amount, SupBillNo, occupierid
		 from ledger_transactions l, voucher_type_master_data_entity v
		 where (l.VoucherType='S' OR l.VoucherType='I' OR l.VoucherType='D')
		 and l.trans_id=v.VoucherID and l.VoucherDate <='$from')
		 as two on (one.ledger_id=two.occupierid )
		 order by one.cust_code, two.VoucherDate desc;

		");
				    return $query->result();
	}

	function get_billing_records_match()
	{
		$divi=$this->input->post('division_id');
		$occu_ward=$this->input->post('occu_ward');
		$occu_schema=$this->input->post('occu_schema_id');
		$from=$this->input->post('from');
		$category=$this->input->post('category');
		$divicondition="";
		$schemacondition="";
		$wardcondition="";
		if($divi != "" )
		 $divicondition="and br.occu_division = $divi";
		else
			$divicondition="";

		if($category != "")
			 $categorycondition="and br.occu_category='$category'";
		else
			 $categorycondition="";
		if($occu_ward != "")
			 $wardcondition="and occu_ward = '$occu_ward'";

		$query=$this->db->query("select  l.VoucherDate, Amount, SupBillNo, occupierid
	   from ledger_transactions l, voucher_type_master_data_entity v where l.occupierid=4488
	   and l.VoucherDate > '$from' and l.VoucherType='S'and l.trans_id=v.VoucherID");
	   return $query->result();
	}
	function get_certificate_renewal_list()
	{
		$occupier_id=$this->input->post('occupier');
		$from=$this->input->post('from');

		if($occupier_id != "" )
		 $condition="and b.occupier_id = $occupier_id";
		else
			$condition="";
		if(!$from)
		{
			$from= date('Y-m-d');
		}
		$query=$this->db->query("select  IFNULL(two.beds,one.beds) as beds,one.occupier_id,one.cust_code,one.occu_registration,one.occu_name,one.CertificateFrom,one.CertificateTo,one.CertificateDate from (select occupier_id,cust_code,occu_registration,occu_name,CertificateFrom,CertificateTo,CertificateDate,beds from
		(select occupier_id,cust_code,occu_registration,occu_name,CertificateFrom,CertificateTo,CertificateDate,beds from
								  bmwregistration b ,certificatehistory c where b.occupier_id = c.CustomerID and c.CertificateTo <= '$from' $condition order by CertificateFrom desc ) temp group by occupier_id) as one
								  LEFT JOIN (select occu_id, beds from
          (select * from occupier_bed_data_entity where date <= '$from' order by date desc)
          temp group by occu_id) as two on (one.occupier_id=two.occu_id)

                                  ;");
	   return $query->result();
	}

	function get_invoice_summary($interest)
    {
        $from=$this->input->post('billing_month');
        $from_date=date('Y-m-01',strtotime($from));
        $to=date('Y-m-t',strtotime($from));
        $divi=$this->input->post('division');
        $category=$this->input->post('category');
        $direct=$this->input->post('direct');
        $invoice_type=$this->input->post('invoice_type');
        $inv_month=date('m',strtotime($from));
        $divicondition="";
        $categorycondition="";

         if($divi != "" )
            $divicondition="and r.occu_division = $divi";
        elseif(($direct == 2)&&($divi == ""))
            $divicondition="and d.direct_billing='N'";
        elseif(($direct == 1)&&($divi == ""))
            $divicondition="and d.direct_billing='Y'";
        else
            $divicondition="";

        $datecondition="and (date(fromdate) between '$from_date' and '$to' or date(todate) between '$from_date' and '$to')";
            if($invoice_type == "M" )
            {  if($interest=='YES')
            $invoicecond="and m.invoicecode like '%EX%' $datecondition and (ExcessWeightRecd > 0 or Interest > 0 )";
                else
            $invoicecond="and m.invoicecode like '%EX%' $datecondition and ExcessWeightRecd > 0 ";
            }
            elseif($invoice_type == "Y")
            $invoicecond="and (m.invoicecode like 'PCMC/__________________' or m.invoicecode like 'PESPL/__________________') $datecondition";
        elseif($invoice_type == 'T')
            $invoicecond="and m.invoicecode like '%TR%' $datecondition";
        elseif($invoice_type == 'DE')
            $invoicecond=" $datecondition and r.occu_registration not between '$from_date' and '$to' and (m.invoicecode like 'PMC/______________________' or invoicecode like 'PESPL/______________________')";
        else
            $invoicecond="and r.occu_registration between '$from_date' and '$to' and (m.invoicecode like 'PCMC/______________________' or invoicecode like 'PESPL/______________________')";

        if($category != "")
             $categorycondition="and r.occu_category='$category'";
        else
         $categorycondition="";

		$query=$this->db->query("select category_name,name,invoicecode,invoicedate,transport,r.cust_code,r.occu_name,BedStrength as beds_count,TotalWtRecd as c_weight,TotalAssuredWeight as assure_wt,ExcessWeightRecd as excess_wt,ExcessAmt as excess_amt,subtotal ,Interest as interest ,GrandTotal as total from
		invoice_master m, bmwregistration r, division_data_entity d,category_data_entity c
		where r.occupier_id=m.CustomerID and r.occu_division=d.div_id and c.cat_id=r.occu_category
		$divicondition $categorycondition $invoicecond
		 order by cust_code;");

		 return $query->result();
    }
function get_div_cat_name()
{
	if($this->input->post('pmc_division')== "direct" )
		{
			$condition=" where direct_billing='Y'";
		}
		else {
		$condition="where direct_billing='N'";

		}

	$query=$this->db->query(" select name, category_name,div_id from division_data_entity, category_data_entity $condition order by name,category_name asc;");
	 return $query->result();
}
	function get_division_category_wise_outstanding()
	{
		$from=$this->input->post('from');

		if($this->input->post('pmc_division')== "direct" )
		{
			$condition="and d.direct_billing='Y'";
		}
		else {
		$condition="and d.direct_billing='N'";

		}

		$query=$this->db->query("select numone.occu_division,numone.occu_category,numone.name, numone.category_name, numone.Nos, (numone.opensum+numtwo.opening) as outstanding from (select two.name, one.occu_division, three.category_name, one.occu_category,
								 count(*) as Nos, sum(opening_sum) as opensum from (select r.ledger_id, r.occu_division, r.occu_category, SUM(CASE WHEN DrCrType = 'DR' THEN Amount
		 						 ELSE (-Amount) end) AS opening_sum from bmwregistration r, ledger_transactions l, division_data_entity d, category_data_entity c where
	 							 r.ledger_id = l.OccupierID and r.occu_division=d.div_id and r.occu_category=cat_id and VoucherDate <= '$from' $condition group by r.ledger_id order by
	 							 r.ledger_id) as one LEFT JOIN (select div_id, name from division_data_entity) as two on (one.occu_division=two.div_id) LEFT JOIN
 								 (select cat_id, category_name from category_data_entity) as three on (one.occu_category=three.cat_id) where opening_sum > 0
 								 group by occu_division, occu_category) as numone LEFT JOIN (select r.occu_division, r.occu_category, Case when opening_balance_type ='DR' THEN
 								 coalesce(opening_balance,0) ELSE -coalesce(opening_balance,0) END as opening from bmwregistration r group by r.occu_division, r.occu_category) as numtwo
 								 on (numone.occu_division=numtwo.occu_division and numone.occu_category=numtwo.occu_category) order by numone.name,numone.category_name;");

 	   return $query->result();
	}

    function get_counter_accounts_details()
    {
        date_default_timezone_set('Asia/Kolkata');

        $from_date=$this->input->post('from');
        $to_date = $this->input->post('to');
        $direct=$this->input->post('direct');
        $category=$this->input->post('category_id');
        $divi=$this->input->post('division_id');
		$occupier=$this->input->post('occupier_id');

        $divicondition="";
        $categorycondition="";


        if($divi != "" )
            $divicondition="and r.occu_division = $divi";
        elseif(($direct == 2)&&($divi == ""))
            $divicondition="and d.direct_billing='N'";
        elseif(($direct == 1)&&($divi == ""))
            $divicondition="and d.direct_billing='Y'";
        else
            $divicondition="";
        if($category != "")
             $categorycondition="and r.occu_category='$category'";
        else
         $categorycondition="";
          if($occupier != "")
             $occupiercondition="and r.occupier_id='$occupier'";
        else
         $occupiercondition="";

	if($this->input->post('summary')=="details")
	{
		    $query= $this->db->query("select zero.cust_code,one.customer_code,one.is_closed, zero.occu_name,
		    one.occu_closure_date, round(coalesce(two1.opening_sum,0)+coalesce(two.opening,0),2) as open_bal,
		    round(coalesce(three.salesSum,0),2) as salesSum, round(coalesce(one.interest_sum,0),2) as interest_sum,
		    round(coalesce(one.chequereturn_sum,0),2) as chequereturn_sum,
		    round(coalesce(one.receipt_sum,0),2) as receipt_sum, round(coalesce(one.debit_sum,0),2) as debit_sum,
		    round(coalesce(one.credit_sum,0),2) as credit_sum,
		    round((coalesce(four.closing_sum,0)+coalesce(two.opening,0)),2) as close_bal
		    from (select cust_code,occupier_id,occu_name,direct_billing from bmwregistration r,division_data_entity d
		    where r.occu_division=d.div_id and occupier_id > 0
		    $categorycondition
		    $divicondition
		    $occupiercondition
		    ) as zero
		    LEFT JOIN
		    (select r.cust_code as customer_code, occu_name, is_closed,
		    occu_closure_date, SUM(CASE WHEN l.VoucherType = 'I' THEN Amount ELSE 0 END) AS interest_sum, SUM(CASE WHEN l.VoucherType = 'P' THEN Amount ELSE 0 END) AS chequereturn_sum,
		    SUM(CASE WHEN l.VoucherType = 'R' THEN Amount ELSE 0 END) AS receipt_sum,
		    SUM(CASE WHEN l.VoucherType = 'D' THEN Amount ELSE 0 END) AS debit_sum,
		    SUM(CASE WHEN l.VoucherType = 'N' THEN Amount ELSE 0 END) AS credit_sum
		    from bmwregistration r, ledger_transactions l,division_data_entity d,voucher_type_master_data_entity v where r.ledger_id = l.OccupierID
		    and v.voucherid=l.trans_id and l.VoucherDate between '$from_date' and '$to_date'
		    and r.occu_division=d.div_id and Cancelled=0
		    $divicondition
		    $categorycondition
		    $occupiercondition group by r.cust_code) as one on (zero.cust_code=one.customer_code)
		    LEFT JOIN
		    (select r.cust_code, SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end)
		    AS opening_sum from bmwregistration r, ledger_transactions l,voucher_type_master_data_entity v
		    where r.ledger_id = l.OccupierID and v.voucherid=l.trans_id and l.VoucherDate < '$from_date' and Cancelled=0 group by cust_code)
		    as two1 on (zero.cust_code=two1.cust_code)
		    LEFT JOIN
		    (select r.cust_code, Case when opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END
		    as opening from bmwregistration r
		    order by r.cust_code)
		    as two on (zero.cust_code=two.cust_code)
		    LEFT JOIN
		    (select r.cust_code as customer_code, SUM(CASE WHEN l.VoucherType = 'S'
		    THEN Amount ELSE 0 END) AS salesSum from bmwregistration r, ledger_transactions l,voucher_type_master_data_entity v,
		    invoice_master m where r.ledger_id = l.OccupierID and v.VoucherID=l.trans_id and v.InvoiceCode=m.InvoiceID and
		    date(m.FromDate) between '$from_date' and '$to_date' and l.VoucherType='S' and l.DrCrType='DR' and Cancelled=0 group by r.cust_code)
		    as three on (zero.cust_code=three.customer_code) LEFT JOIN
		    (select r.cust_code, SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS closing_sum
		    from bmwregistration r, ledger_transactions l
		    where r.ledger_id = l.OccupierID
		    and date(VoucherDate) <= '$to_date' group by cust_code) as four on (zero.cust_code=four.cust_code) order by zero.cust_code;" );


        }
        else
        {
	         $query= $this->db->query("select zero.cust_code,one.customer_code,one.is_closed, zero.occu_name,
		    one.occu_closure_date, round(coalesce(sum(two1.opening_sum),0)+coalesce(sum(two.opening),0),2) as open_bal,
		    round(coalesce(sum(three.salesSum),0),2) as salesSum, round(coalesce(sum(one.interest_sum),0),2) as interest_sum,
		    round(coalesce(sum(one.chequereturn_sum),0),2) as chequereturn_sum,
		    round(coalesce(sum(one.receipt_sum),0),2) as receipt_sum, round(coalesce(sum(one.debit_sum),0),2) as debit_sum,
		    round(coalesce(sum(one.credit_sum),0),2) as credit_sum,
		    round((coalesce(sum(four.closing_sum),0)+coalesce(sum(two.opening),0)),2) as close_bal
		    from (select cust_code,occupier_id,occu_name,direct_billing from bmwregistration r,division_data_entity d
		    where r.occu_division=d.div_id and occupier_id > 0) as zero
		    LEFT JOIN
		    (select r.cust_code as customer_code, occu_name, is_closed,
		    occu_closure_date, SUM(CASE WHEN l.VoucherType = 'I' THEN Amount ELSE 0 END) AS interest_sum, SUM(CASE WHEN l.VoucherType = 'P' THEN Amount ELSE 0 END) AS chequereturn_sum,
		    SUM(CASE WHEN l.VoucherType = 'R' THEN Amount ELSE 0 END) AS receipt_sum,
		    SUM(CASE WHEN l.VoucherType = 'D' THEN Amount ELSE 0 END) AS debit_sum,
		    SUM(CASE WHEN l.VoucherType = 'N' THEN Amount ELSE 0 END) AS credit_sum
		    from bmwregistration r, ledger_transactions l,division_data_entity d,voucher_type_master_data_entity v where r.ledger_id = l.OccupierID
		    and v.voucherid=l.trans_id and l.VoucherDate between '$from_date' and '$to_date'
		    and r.occu_division=d.div_id and Cancelled=0
		    group by r.cust_code) as one on (zero.cust_code=one.customer_code)
		    LEFT JOIN
		    (select r.cust_code, SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end)
		    AS opening_sum from bmwregistration r, ledger_transactions l,voucher_type_master_data_entity v
		    where r.ledger_id = l.OccupierID and v.voucherid=l.trans_id and l.VoucherDate < '$from_date' and Cancelled=0 group by cust_code)
		    as two1 on (zero.cust_code=two1.cust_code)
		    LEFT JOIN
		    (select r.cust_code, Case when opening_balance_type ='DR' THEN opening_balance ELSE -opening_balance END
		    as opening from bmwregistration r
		    order by r.cust_code)
		    as two on (zero.cust_code=two.cust_code)
		    LEFT JOIN
		    (select r.cust_code as customer_code, SUM(CASE WHEN l.VoucherType = 'S'
		    THEN Amount ELSE 0 END) AS salesSum from bmwregistration r, ledger_transactions l,voucher_type_master_data_entity v,
		    invoice_master m where r.ledger_id = l.OccupierID and v.VoucherID=l.trans_id and v.InvoiceCode=m.InvoiceID and
		    date(m.FromDate) between '$from_date' and '$to_date' and l.VoucherType='S' and l.DrCrType='DR' and Cancelled=0 group by r.cust_code)
		    as three on (zero.cust_code=three.customer_code) LEFT JOIN
		    (select r.cust_code, SUM(CASE WHEN DrCrType = 'DR' THEN Amount ELSE (-Amount) end) AS closing_sum
		    from bmwregistration r, ledger_transactions l
		    where r.ledger_id = l.OccupierID
		    and date(VoucherDate) <= '$to_date' group by cust_code) as four on (zero.cust_code=four.cust_code) order by zero.cust_code;" );


        }
        return $query->result();

    }

  function get_year_wise_dp_breaking($from_date,$to_date)
  {

        //$from_date=$this->input->post('from');
        //$to_date = $this->input->post('to');
        $direct=$this->input->post('direct');
        $category=$this->input->post('category_id');
        $divi=$this->input->post('division_id');

        $divicondition="";
        $categorycondition="";


        if($divi != "" )
            $divicondition="and r.occu_division = $divi";
        elseif(($direct == 2)&&($divi == ""))
            $divicondition="and d.direct_billing='N'";
        elseif(($direct == 1)&&($divi == ""))
            $divicondition="and d.direct_billing='Y'";
        else
            $divicondition="";


         $query=$this->db->query("select invoicecode,invoicedate,r.cust_code,r.occu_name,GrandTotal as total from
        invoice_master m, bmwregistration r, division_data_entity d
        where r.occupier_id=m.CustomerID and r.occu_division=d.div_id and r.occu_category=4
        and date(invoicedate) between '$from_date' and '$to_date'
        and (m.invoicecode like 'PMC/______________________' or invoicecode like 'PESPL/______________________')
        $divicondition order by cust_code;");

         return $query->result();

  }
    function get_fee_collection_statement($from,$to,$category_id)
    {
        if($category_id != "")
             $categorycondition="and r.occu_category='$category_id'";
        else
         $categorycondition="";

        $query=$this->db->query("select cash_amount,cheque_amount,total,tr_date,challan_no from transaction_master where tr_date between '$from' and '$to' and isdelete='NO' order by tr_date;");
        return $query->result();

   }

    function get_payment_records($from)
    {

        $query=$this->db->query("select cust_code,occu_name,visit_date,pt.remark,user_name from bmwregistration r,
        payment_tracking pt,users u where r.occupier_id=pt.customer_id and pt.user_id=u.user_id and status='Yes' and visit_date >='$from'");
        return $query->result();
    }

    function get_annual_summary_records($fromdate,$todate)
    {
        $from=date('Y-m-01', strtotime($fromdate));
        $to=date('Y-m-t',strtotime($todate));
       /* $query=$this->db->query("select  * from (select SUM(IF(l.VoucherType ='R',l.Amount,0)) AS receipt_amt,SUM(IF(l.VoucherType ='P',l.Amount,0)) AS chequer_amount,MONTHNAME(l.VoucherDate) as rmon,l.VoucherDate,YEAR(l.Voucherdate) as year from voucher_type_master_data_entity v,ledger_transactions l,bmwregistration r
        where r.ledger_id=l.OccupierID and v.voucherid=l.trans_id and substr(r.cust_code,4,1)='0' and Cancelled=0 and l.VoucherDate between '$from' and '$to' group by MONTHNAME(l.VoucherDate),YEAR(l.Voucherdate) order by l.Voucherdate) as one left join(select sum(PaidAmount) as paid_amt,sum(DeductAmount) as deduct_amt,SNo,SNoDate,MONTHNAME(VoucherDate) as pmon,YEAR(VoucherDate) as pyear, from PaymentToPassco where
        VoucherDate between '$from' and '$to' group by MONTHNAME(VoucherDate),YEAR(Voucherdate) order by VoucherDate) as two on(one.rmon=two.pmon and one.year=two.pyear)
        left join (select sum(VoucherAmt) as deposit_amt,MONTHNAME(VoucherDate) as dmon,YEAR(VoucherDate) as dyear from security_deposite_ledger_with_pespl s,bmwregistration r where r.ledger_id=s.VoucherCredit and substr(r.cust_code,4,1)='0' and VoucherDate between '$from' and '$to' group by MONTHNAME(VoucherDate),YEAR(Voucherdate) order by Voucherdate ) as four on(one.rmon=four.dmon and one.year=four.dyear) group by MONTHNAME(one.VoucherDate),YEAR(one.Voucherdate) order by one.voucherdate; ");
         */
        // for pmc testing purpose
        $query=$this->db->query("select * from (select SUM(IF(VoucherType ='R',VoucherAmt,0)) AS receipt_amt,SUM(IF(VoucherType ='P',VoucherAmt,0)) AS chequer_amount,MONTHNAME(VoucherDate) as rmon,VoucherDate,YEAR(Voucherdate) as year from vouchermasterpmc v
        where Cancelled=0 and VoucherDate between '$from' and '$to' group by MONTHNAME(VoucherDate),YEAR(Voucherdate) order by Voucherdate) as one left join(select sum(PaidAmount) as paid_amt,sum(DeductAmount) as deduct_amt,SNo,SNoDate,MONTHNAME(VoucherDate) as pmon,YEAR(VoucherDate) as pyear,InvoiceDate from PaymentToPassco where
        VoucherDate between '$from' and '$to' group by MONTHNAME(VoucherDate),YEAR(Voucherdate) order by VoucherDate) as two on(one.rmon=two.pmon and one.year=two.pyear)
        left join (select sum(VoucherAmt) as deposit_amt,MONTHNAME(VoucherDate) as dmon,YEAR(VoucherDate) as dyear from SecurityDepositPMC s where VoucherDate between '$from' and '$to' group by MONTHNAME(VoucherDate),YEAR(Voucherdate) order by Voucherdate ) as four on(one.rmon=four.dmon and one.year=four.dyear) group by MONTHNAME(one.VoucherDate),YEAR(one.Voucherdate) order by one.voucherdate; ");
        return $query->result();
    }

    function get_pmc_payment_records($fromdate,$todate)
    {
        $from=date('Y-m-01', strtotime($fromdate));
            $to=date('Y-m-t',strtotime($todate));

         $query=$this->db->query("select InvoiceNo,MONTHNAME(InvoiceFrom) as bill_month,year(InvoiceFrom) as year, NetTotal from pespl_to_pmc_header where InvoiceFrom >='$from' and InvoiceTo <='$to' group by InvoiceNo order by InvoiceFrom");
         return $query->result();

       /* $query=$this->db->query("select * from (select SUM(IF(l.VoucherType ='D',l.Amount,0)) AS debit_amt,SUM(IF(l.VoucherType ='P',l.Amount,0)) AS chequer_amount,SUM(IF(l.VoucherType ='N',l.Amount,0)) AS credit_amount,MONTHNAME(l.VoucherDate) as rmon,l.VoucherDate,YEAR(l.Voucherdate) as year from voucher_type_master_data_entity v,ledger_transactions l,bmwregistration r
        where r.ledger_id=l.OccupierID and v.voucherid=l.trans_id and substr(r.cust_code,4,1)='0' and Cancelled=0 and l.VoucherDate between '$from' and '$to' group by MONTHNAME(l.VoucherDate),YEAR(l.Voucherdate) order by l.Voucherdate) as one left join(select sum(PaidAmount) as paid_amt,sum(DeductAmount) as deduct_amt,SNo,SNoDate,MONTHNAME(VoucherDate) as pmon from PaymentToPassco where
        VoucherDate between '$from' and '$to' group by MONTHNAME(VoucherDate),YEAR(Voucherdate) order by VoucherDate) as two on(one.rmon=two.pmon)
        left join (select sum(VoucherAmt) as deposit_amt,MONTHNAME(VoucherDate) as dmon from security_deposite_ledger_with_pespl s,bmwregistration r where r.ledger_id=s.VoucherCredit and substr(r.cust_code,4,1)='0' and VoucherDate between '$from' and '$to' group by MONTHNAME(VoucherDate),YEAR(Voucherdate) order by Voucherdate ) as four on(one.rmon=four.dmon) group by MONTHNAME(one.VoucherDate),YEAR(one.Voucherdate) order by one.voucherdate; ");
        return $query->result();*/
    }

    // get certificate records
     function get_certificate_records($from, $to, $occu_id)
     {
     	$from_date = date('Y-m-d', strtotime($from));
     	$to_date = date('Y-m-d', strtotime($to));
	$occu_condition='';
	if($occu_id!='')
		$occu_condition="and r.occupier_id=$occu_id";
		// $query=$this->db->query("select * from (select oc_code, oc_date,oc_driver,oc_received,cust_code,occu_name,CertificateID,CertificateFrom,Iscancelled,CertificateTo,(CertificateDate),Beds,occupier_id,UpdatedByID,r.is_covid, c.CertificateNo, discontinue_status, if(mpcb_valid_upto='1970-01-01','0',mpcb_valid_upto)as mpcb_valid_upto, if(bnh_tdate='1970-01-01','0',bnh_tdate)as bnh_tdate from bmwregistration r , certificatehistory c where r.occupier_id=c.CustomerID and CertificateDate between '$from_date' and '$to_date' $occu_condition order by CertificateDate desc) temp ");
         $query=$this->db->query("select * from (select oc_code, oc_date,oc_driver,oc_received,cust_code,occu_name,CertificateID,CertificateFrom,Iscancelled,CertificateTo,(CertificateDate),Beds,occupier_id,UpdatedByID,r.is_covid, c.CertificateNo, discontinue_status, if(mpcb_valid_upto='1970-01-01','0',mpcb_valid_upto)as mpcb_valid_upto, if(bnh_tdate='1970-01-01','0',bnh_tdate)as bnh_tdate from bmwregistration r , certificatehistory c where r.occupier_id=c.CustomerID and CertificateDate between '$from_date' and '$to_date' $occu_condition order by CertificateDate desc) temp order by CertificateDate desc");
         return $query->result();

     }
     // get certificate formate records
     function get_certi_format_rec($from, $to, $occu_id)
     {
     	$from_date = date('Y-m-d', strtotime($from));
     	$to_date = date('Y-m-d', strtotime($to));
	$occu_condition='';
	if($occu_id!='')
		$occu_condition="and r.occupier_id=$occu_id";
		// $query=$this->db->query("select * from (select oc_code, oc_date,oc_driver,oc_received,cust_code,occu_name,CertificateID,CertificateFrom,Iscancelled,CertificateTo,(CertificateDate),Beds,occupier_id,UpdatedByID,r.is_covid, c.CertificateNo, discontinue_status, if(mpcb_valid_upto='1970-01-01','0',mpcb_valid_upto)as mpcb_valid_upto, if(bnh_tdate='1970-01-01','0',bnh_tdate)as bnh_tdate from bmwregistration r , certificatehistory c where r.occupier_id=c.CustomerID and CertificateDate between '$from_date' and '$to_date' $occu_condition order by CertificateDate desc) temp ");
         $query=$this->db->query("select * from (select c.m_registration_no, c.m_beds, c.m_date, c.m_fdate, c.m_valid_upto, c.b_no, c.b_date, c.b_fdate, c.b_tdate, c.b_beds,oc_code, oc_date,driver_date,oc_driver,oc_received,cust_code,occu_name,occu_name_marathi,bnh_no,mpcb_registration_no, CertificateID,CertificateFrom,Iscancelled,CertificateTo,(CertificateDate),Beds,bnh_beds,occupier_id,UpdatedByID,r.is_covid, c.CertificateNo, discontinue_status,if(mpcb_date='1970-01-01','0',mpcb_date)as mpcb_date, if(mpcb_valid_upto='1970-01-01','0',mpcb_valid_upto)as mpcb_valid_upto, if(bnh_tdate='1970-01-01','0',bnh_tdate)as bnh_tdate,if(bnh_date='1970-01-01','0',bnh_date)as bnh_date from bmwregistration r , certificatehistory c where r.occupier_id=c.CustomerID and CertificateDate between '$from_date' and '$to_date' $occu_condition order by CertificateDate desc) temp order by CertificateDate desc");
        
		 return $query->result();

     }
     function certificate_renewal_reminder($from, $to)
     {
     	$from_date = date('Y-m-d', strtotime($from));
     	$to_date = date('Y-m-d', strtotime($to));

         $query=$this->db->query("select * from (select CertificateID,CustomerID,CertificateFrom,max(CertificateTo)as CertificateTo from certificatehistory group by customerID)as one where CertificateTo <= '$to_date'; ");
         return $query->result();

     }

     function get_barcode_sticker() {

		//$query = $this->db->query("select * from bag_data_entity bd,bag_price_data_entity bp where bd.bag_id=bp.bag_id and is_sticker='Y'");
		$query = $this->db->query("select * from bag_data_entity where is_sticker='Y'");
		return $query->result();
	}

     function get_recent_barcode() {

		$query = $this->db->query("select b.*,bd.bags_description,br.occu_name from barcodedtls b,bag_data_entity bd,bmwregistration br where b.bag_id=bd.bag_id and br.occupier_id=b.CustomerID  group by CustomerID,bag_id order by BarcodeID desc");
		return $query->result();
	}

	function get_list() {

		$corpo=$this->input->post('corpo');
		$direct=$this->input->post('direct');
		$divi=$this->input->post('division');
		$category=$this->input->post('category');
		$occu_schema=$this->input->post('occu_schema_id');
	//	$from=date('Y-m-d',strtotime($from));
		$from = date('Y-m-d',strtotime($this->input->post('from')));
		$sort=$this->input->post('sorto');
		$occu_ward=$this->input->post('occu_ward');
		$occu_location_id=$this->input->post('occu_location_id');
		$zone=$this->input->post('zone');
		$occu_area=$this->input->post('city');
		$doc_id=$this->input->post('doc_id');
		$medical_id=$this->input->post('medical_id');
		$close_occupier=$this->input->post('close_occupier');
		$id = $this->input->post('occupier_id');
	//	$parent = $this->input->post('parent');

		$divicondition="";
		$categorycondition="";
		$wardcondition="";
		$loccondition="";
		$zonecondition="";
		$citycondition="";
		$doccondition="";
		$medcondition="";
		$schemacondition="";
		$close_condition='';
	//	$parent_condition = '';

		///for close occupier
		if($close_occupier=='0')
		{
			$close_condition="and is_closed='0'";
		}
		elseif ($close_occupier=='1') {
			//$occ_condition="and is_closed='$close_occupier' and occu_closure_date>'$from'";
			$close_condition="";
		}
		////
		if($divi != "")
			$divicondition="and r.occu_division = $divi";
		elseif(($direct == 2)&&($divi == ""))
			$divicondition="and d.direct_billing='N'";
		elseif(($direct == 1)&&($divi == ""))
			$divicondition="and d.direct_billing='Y'";
		else
			$divicondition="";

		if($category != "")
			 $categorycondition="and r.occu_category='$category'";
		else
			 $categorycondition="";

	/*	if($parent != 0)
			$parent_condition = "and parent='$parent'";
		else
			$parent_condition ="";
	*/

		if($occu_ward != "")
			 $wardcondition="and occu_ward = '$occu_ward'";
		else
			$wardcondition="";
		if($occu_location_id != "")
			$loccondition="and r.occu_location_id='$occu_location_id'";
		else
			$loccondition="";

		if($zone != "")
			$zonecondition="and r.zone='$zone'";
		else
			$zonecondition="";

		if($occu_area != "")
			$citycondition="and r.occu_area='$occu_area'";
		else
			$citycondition="";

		if($doc_id != "")
			$doccondition="";
		if($medical_id != "")
			$medcondition="";


			 $query=$this->db->query("select one.name,one.zone,one.occu_area,one.occupier_id, one.category_name, one.parent, one.cust_code,one.working_time, one.occu_name, one.occu_registration,one.is_closed,one.occu_closure_date,
			IFNULL(four.beds,one.beds_count) as beds_count from (select occu_ward, parent, occu_location_id, d.name, category_name, cust_code, occupier_id, occu_registration, beds_count,is_closed,
			occu_incharge_id, occu_name,occu_closure_date,working_time,zone,occu_area from bmwregistration r, division_data_entity d,category_data_entity c
			where r.occu_category=c.cat_id and r.occu_division=d.div_id
			$divicondition
			$categorycondition
			$wardcondition
			$loccondition
			$zonecondition
			$citycondition

			and parent > 0 and occu_registration <='$from'
			$close_condition
			) as one LEFT JOIN
			(select ward_id, ward_name from ward_data_entity) as two on (one.occu_ward=two.ward_id) LEFT JOIN
			(select loc_id,loc_name from location_data_entity l) as three on (one.occu_location_id=three.loc_id)
			LEFT JOIN (select occu_id, beds from (select * from occupier_bed_data_entity where date<='$from' order by date desc) temp group by occu_id) as four on (one.occupier_id=four.occu_id)
			LEFT JOIN (select z_id,zonename from zone_master) as five on (one.zone=five.z_id)
			LEFT JOIN (select area_id,area_name from area_data_entity) as six on(one.occu_area= six.area_id)
			order by one.name,one.category_name, one.occu_name;
			");

			return $query->result();




	//	$query=$this->db->query(" select * from bmwregistration where parent != 0;");

	/*	$query = $this->db->query("select * from bmwregistration r, category_data_entity c, division_data_entity d where parent != 0 and r.occu_division = d.div_id  and r.occu_category = c.cat_id $divicondition
			$categorycondition
			$wardcondition
			$loccondition
			$zonecondition
			$citycondition;");
	*/


	}



////////////////////////	Mixed parent and child

    function get_only_child() {
	 	//	$query = $this->db->query("select occupier_id,occu_name from bmwregistration where parent != 0 group by occu_name;");
            $query = $this->db->query("select  r.occupier_id, r.occu_name , r.occu_registration , r.beds_count, r.working_time, r.cust_code, c.category_name, d.name from bmwregistration r, category_data_entity c,
            division_data_entity d where r.occu_category=c.cat_id and r.occu_division=d.div_id and parent!=0; ");
            return $query->result();

	//	$query=$this->db->query(" select * from bmwregistration where parent != 0;");

	}


	function get_parent_record() {
		$corpo=$this->input->post('corpo');
		$direct=$this->input->post('direct');
		$divi=$this->input->post('division');
		$category=$this->input->post('category');
		$occu_schema=$this->input->post('occu_schema_id');
	//	$from=date('Y-m-d',strtotime($from));
		$from = date('Y-m-d',strtotime($this->input->post('from')));
		$sort=$this->input->post('sorto');
		$occu_ward=$this->input->post('occu_ward');
		$occu_location_id=$this->input->post('occu_location_id');
		$zone=$this->input->post('zone');
		$occu_area=$this->input->post('city');
		$doc_id=$this->input->post('doc_id');
		$medical_id=$this->input->post('medical_id');
		$close_occupier=$this->input->post('close_occupier');
		$parent = $this->input->post('parent');
    	$id=$this->input->post('occupier_id');

   		$divicondition="";
   		$categorycondition="";
   		$zonecondition="";
		$wardcondition="";
		$loccondition="";
		$close_condition="";
		$citycondition="";
        //$parent = $this->get_parent($id);
        //$query = $this->db->query("select occu_name from bmwregistration where occupier_id = '$parent'");

        //Division
        if($divi != "")
			$divicondition="and r.occu_division = $divi";
		elseif(($direct == 2)&&($divi == ""))
			$divicondition="and d.direct_billing='N'";
		elseif(($direct == 1)&&($divi == ""))
			$divicondition="and d.direct_billing='Y'";
		else
			$divicondition="";

		//Category
		if($category != "")
			 $categorycondition="and r.occu_category='$category'";
		else
			 $categorycondition="";

		//Zone
		if($zone != "")
			$zonecondition="and r.zone='$zone'";
		else
			$zonecondition="";

		//Ward
		if($occu_ward != "")
			 $wardcondition="and occu_ward = '$occu_ward'";
		else
			$wardcondition="";

		//Area
		if($occu_location_id != "")
			$loccondition="and r.occu_location_id='$occu_location_id'";
		else
			$loccondition="";

		//Close Occupier
		if($close_occupier=='0')
		{
			$close_condition="and is_closed='0'";
		}
		elseif ($close_occupier=='1') {
			//$occ_condition="and is_closed='$close_occupier' and occu_closure_date>'$from'";
			$close_condition="";
		}

		//City
		if($occu_area != "")
			$citycondition="and r.occu_area='$occu_area'";
		else
			$citycondition="";

        $query = $this->db->query("select r.occupier_id, r.occu_name , r.occu_registration , r.beds_count, r.working_time, r.cust_code, c.category_name, d.name  from bmwregistration r, category_data_entity c, division_data_entity d
            where r.occu_category=c.cat_id and r.occu_division=d.div_id and parent ='$id'
            $divicondition
            $categorycondition
            $zonecondition
            $wardcondition
            $loccondition
            $close_condition
            $citycondition
            ");

            return $query->result();
    }



	function get_parent($id) {
		$query=$this->db->query("select parent from bmwregistration where occupier_id = '$id'");
		return $query->row('parent');
	}


	function get_parent_only(){
		$query=$this->db->query("select occu_name, occupier_id, parent from bmwregistration where parent = 0");
		return $query->result();

	}

	function get_barcode_invoice_list($from, $to) {
		/*	original =>
		 * $query=$this->db->query("select biv.*, b.occu_name from barcodeinvmaster biv, bmwregistration b where biv.occupier_id = b.occupier_id");
		*/
			$from_date = date('Y-m-d', strtotime($from));
			$to_date = date('Y-m-d', strtotime($to));

			$query=$this->db->query("select biv.*, b.occu_name from barcodeinvmaster biv, bmwregistration b where biv.occupier_id = b.occupier_id and biv.InvoiceDate between '$from_date' and '$to_date'");
			return $query->result();
		}

	function get_occu_frequency() {
        $freq=$this->input->post('vehicle_frequency');

        $freqcondition="";

        if($freq != "")
             $freqcondition="where vehicle_frequency='$freq'";
        else
             $freqcondition="";


        $query=$this->db->query("select occupier_id,cust_code,occu_name,vehicle_frequency,occu_pin,occu_add1,occu_add2,occu_add3,occu_add4 from bmwregistration $freqcondition");
        return $query->result();

	}

function get_invoice_renewal_details() {

        $corpo=$this->input->post('corpo');
        $direct=$this->input->post('direct');
        $divi=$this->input->post('division');
        $category=$this->input->post('category');
        $occu_schema=$this->input->post('occu_schema_id');
        $sort=$this->input->post('sorto');
        $occu_ward=$this->input->post('occu_ward');
        $occu_location_id=$this->input->post('occu_location_id');
        $doc_id=$this->input->post('doc_id');
        $medical_id=$this->input->post('medical_id');
        $close_occupier=$this->input->post('close_occupier');
        $zone=$this->input->post('zone');
        $occu_area=$this->input->post('city');
        $arrange = $this->input->post('sorto');

        $from=date('Y-m-d',strtotime($this->input->post('from')));

        $divicondition="";
        $categorycondition="";
        $wardcondition="";
        $loccondition="";
        $doccondition="";
        $medcondition="";
        $schemacondition="";
        $occ_condition='';
        $arrangecond = "";
        $discontinue_condition="";


        if($divi != "" )
            $divicondition="and r.occu_division = $divi";
        elseif(($direct == 2)&&($divi == ""))
            $divicondition="and d.direct_billing='N'";
        elseif(($direct == 1)&&($divi == ""))
            $divicondition="and d.direct_billing='Y'";
        else
            $divicondition="";


        if($category != "")
             $categorycondition="and r.occu_category='$category'";
        else
             $categorycondition="";

        if($occu_ward != "")
             $wardcondition="and occu_ward = '$occu_ward'";

        if($occu_location_id != "")
            $loccondition="and occu_location_id='$occu_location_id'";

        if($zone != "")
            $zonecondition="and r.zone='$zone'";
        else
            $zonecondition="";


        if($occu_area != "")
            $citycondition="and r.occu_area='$occu_area'";
        else
            $citycondition="";

        $query=$this->db->query("select * from (select occupier_id,todate from invoice_master where todate<='$from' and invoice_type='Y') as b1 JOIN (select max(todate) as last_date, occupier_id from invoice_master where todate<='$from' and invoice_type ='Y' group by occupier_id ) as b2 on (b1.todate=b2.last_date and b1.occupier_id=b2.occupier_id ) inner join (select cust_code,occu_name,occu_registration,contact_person,contact_ph_num,reg_till_date,occu_add1,occu_add2,occu_add3,occu_add4,occu_pin,occu_tel_office,ocuu_tel_resi,occu_mobile,occu_email,occu_mobile1,occu_email1,c.category_name,d.name,occupier_id,beds_count,is_closed from bmwregistration r , category_data_entity c,division_data_entity d where c.cat_id=r.occu_category and r.occu_division=d.div_id and is_closed=0 $divicondition $categorycondition $citycondition $zonecondition $loccondition $wardcondition) as two on(b2.occupier_id=two.occupier_id) order by cust_code");
        return $query->result();

    }
	function get_online_payment_report()
	{
		$from_date=$this->input->post('from');
		$to_date=$this->input->post('to');
		$from_date = date('Y-m-d', strtotime($from_date));
		$to_date = date('Y-m-d', strtotime($to_date));

		$occu_id=$this->input->post('occupier_id');
		$occupiercondition='';
		if($occu_id != "")
        $occupiercondition="and gl.customer_id = '$occu_id'";
		$query=$this->db->query("select v.account_id, v.voucher_id,v.voucher_date,v.narration,v.receipt_type,v.cheque_no,v.amount,cheque_date,gl.account_id,gl.account_name, voucher_code from voucher_transaction v, general_ledger gl where gl.account_id=v.account_id and v.voucher_type='R' and  v.receipt_type='Online' and date(voucher_date) between '$from_date' and '$to_date' $occupiercondition order by voucher_date desc");
		return $query->result();
	}


	function get_online_payment_failure() {
	    $from_date=$this->input->post('from');
        $to_date=$this->input->post('to');
        $from_date = date('Y-m-d', strtotime($from_date));
        $to_date = date('Y-m-d', strtotime($to_date));

        $occu_id=$this->input->post('occupier_id');
        $occupiercondition='';
        if($occu_id != "")
        $occupiercondition="and gl.customer_id = '$occu_id'";
       // $query=$this->db->query("select v.account_id, v.voucher_id,v.voucher_date,v.narration,v.receipt_type,v.cheque_no,v.amount,cheque_date,gl.account_id,gl.account_name, voucher_code from voucher_transaction v, general_ledger gl where gl.account_id=v.account_id and v.voucher_type='R' and  v.receipt_type='Online' and date(voucher_date) between '$from_date' and '$to_date' $occupiercondition order by voucher_date desc");

        $query=$this->db->query("select r.occu_name, r.cust_code, p.order_status,v.account_id, v.voucher_id,v.voucher_date,v.narration,v.receipt_type,v.cheque_no,v.amount,cheque_date,gl.account_id,gl.account_name, voucher_code from voucher_transaction v, general_ledger gl, bmwregistration r, occupier_online_payment p where gl.account_id=v.account_id and v.voucher_type='R' and v.occupier_id=r.occupier_id and r.occupier_id=p.occupier_id and v.receipt_type='Online' and p.order_status!='Success' and date(voucher_date) between '$from_date' and '$to_date' $occupiercondition order by voucher_date desc");
        return $query->result();
	}

	function get_occupier_invoice_due_report()  // for thane
	{
		$from_date=$this->input->post('from');
        $to_date=$this->input->post('to');
        $from_date = date('Y-m-d', strtotime($from_date));
        $to_date = date('Y-m-d', strtotime($to_date));

        $occu_id=$this->input->post('occupier_id');
        $occupiercondition='';
        if($occu_id != "")
        $occupiercondition="and b.occupier_id = '$occu_id'";

        $zone_id=$this->input->post('zone_id');
        $zonecondition='';
        if($zone_id != "")
        $zonecondition="and z.z_id = '$zone_id'";
		$query=$this->db->query("select z.zonename, b.occupier_id,occu_name,cust_code, cust_no, occu_mobile,occu_email,occu_tel_office,reg_till_date,ocuu_tel_resi,GrandTotal,InvoiceCode  from bmwregistration b, invoice_master m, voucher_transaction v, zone_master z where b.occupier_id=m.occupier_id and m.InvoiceCode=v.voucher_code and b.zone=z.z_id and v.narration='invoice generated' and voucher_type='S' and (date(InvoiceDate)>='$from_date' and date(InvoiceDate)<='$to_date' or date(FromDate)>='$from_date' and date(ToDate)<='$to_date') $occupiercondition $zonecondition order by b.occu_name asc");
        return $query->result();
	}

	function get_occupier_waste_report()  // for thane
	{
		$from_date=$this->input->post('from');
        $to_date=$this->input->post('to');
        $from_date = date('Y-m-d', strtotime($from_date));
        $to_date = date('Y-m-d', strtotime($to_date));

        $occu_id=$this->input->post('occupier_id');
        $occupiercondition='';
        if($occu_id != "")
        $occupiercondition="and b.occupier_id = '$occu_id'";

        $zone_id=$this->input->post('zone_id');
        $zonecondition='';
        if($zone_id != "")
        $zonecondition="and z.z_id = '$zone_id'";
		$query=$this->db->query("select z.zonename, b.occupier_id, b.occu_name, b.cust_code, v.reg_no, concat(dr.driver_firstname,' ',dr.driver_lastname) as driver_name, sum(d.Weight)as total_weight, d.CollectionDate from daily_waste_collection d, bmwregistration b, route_details r, vehicle_data_entity v, driver_data_entity dr, zone_master z where d.occupier_id=b.occupier_id and d.VehicleID=v.vehicle_id and v.vehicle_id=r.vehicle_id and r.driver_id= dr.driver_id and b.zone=z.z_id and CollectionDate between '$from_date' and '$to_date' $occupiercondition $zonecondition group by d.CollectionDate, d.occupier_id, d.VehicleID order by CollectionDate asc,occu_name asc");
        return $query->result();
	}


	function view_city_wise_outstanding_dashboard($from, $to)
         {
	     	$from_date = date('Y-m-d', strtotime($from));
	     	$to_date = date('Y-m-d', strtotime($to));

		$condition="select occu_name, is_closed, occu_closure_date,cust_code,occupier_id,account_id,d.area_name as name,area_id from bmwregistration r,area_data_entity d,general_ledger gl where r.occu_area=d.area_id and gl.customer_id=r.occupier_id group by gl.account_id";

	$query=$this->db->query("select count(*),zero.area_id,zero.name as area_name,round(coalesce(sum(two1.opening_sum),0)+coalesce (sum(two.opening),0),2) as open_bal, round(coalesce(sum(one.sales_sum),0),2) as salesSum, round(coalesce(sum(one.cash_sum),0),2)/2 as cashSum, round(coalesce(sum(one.cheque_sum),0),2) as chequeSum, round(coalesce(sum(one.other_sum),0),2) as otherSum,round(coalesce(sum(one.tds_sum),0),2) as TDSSum, round(coalesce(sum(one.credit_sum),0),2) as DiscountSum,round((coalesce(sum(one.sales_sum),0)+coalesce(sum(one.interest_sum),0)+coalesce(sum(one.chequereturn_sum),0) +coalesce (sum(one.debit_sum),0)+coalesce(sum(two1.opening_sum),0)+coalesce(sum(two.opening),0)-coalesce(sum(one.receipt_sum),0)-coalesce(sum(one.credit_sum),0)-coalesce(sum(one.tds_sum),0)),2) as close_bal from ($condition) as zero LEFT JOIN (select l.voucher_date, l.cheque_no, l.voucher_code, SUM(CASE WHEN l.receipt_type = 'cash' THEN amount ELSE 0 END) AS cash_sum, SUM(CASE WHEN l.receipt_type = 'cheque' THEN amount ELSE 0 END) AS cheque_sum, SUM(CASE WHEN l.receipt_type in('Online','other') THEN amount ELSE 0 END) AS other_sum,SUM(CASE WHEN l.voucher_type = 'I' THEN amount ELSE 0 END) AS interest_sum, SUM(CASE WHEN l.voucher_type = 'P' THEN amount ELSE 0 END) AS chequereturn_sum, SUM(CASE WHEN l.voucher_type in('R','SD') THEN amount ELSE 0 END) AS receipt_sum, SUM(CASE WHEN l.voucher_type = 'D' THEN amount ELSE 0 END) AS debit_sum, SUM(CASE WHEN l.voucher_type = 'C' THEN amount ELSE 0 END) AS credit_sum,SUM(CASE WHEN l.voucher_type = 'T' THEN amount ELSE 0 END) AS tds_sum, SUM(CASE WHEN l.voucher_type in('S','Item Sale','REG','SDG','Sales GST') THEN amount ELSE 0 END) AS sales_sum,l.account_id from voucher_transaction l where l.voucher_date between '$from_date' and '$to_date' and cancel=0 group by l.account_id) as one on (zero.account_id=one.account_id) LEFT JOIN (select SUM(CASE WHEN drcr_type = 'Dr' THEN amount ELSE (-amount) end) AS opening_sum,account_id from voucher_transaction l where l.voucher_date < '$from_date' and cancel=0 group by l.account_id) as two1 on (zero.account_id=two1.account_id) LEFT JOIN (select SUM(Case when gl.opening_bal_type ='Dr' THEN gl.opening_balance ELSE -gl.opening_balance END) as opening,account_id from general_ledger gl group by gl.account_id)as two on (zero.account_id=two.account_id) group by zero.name order by zero.name, zero.occu_name, zero.cust_code;");
         return $query->result();
     }

     	 function view_city_wise_outstanding_report($from, $to)
         {
	     	$from_date = date('Y-m-d', strtotime($from));
	     	$to_date = date('Y-m-d', strtotime($to));
	     	
	     	$from_date2 = date('Y-m-d', strtotime("$from -1 day"));
		$division = $this->input->post('division');
	     	$zone = $this->input->post('zone');
	     	$city = $this->input->post('city');
		$bagsales=$this->input->post('bagsales');
	     	$zonecondition='';  $divicondition=''; $citycondition='';

		if($zone != "")
			$zonecondition="and zone='$zone'";
		if($division != "" )
			$divicondition="and occu_division='$division'";
		if($city != "")
			$citycondition="and occu_area='$city'";

		$condition="$divicondition $zonecondition $citycondition";
     	     	$close_condtion="and is_closed=0";
		
		$salessum="0";$Bag_condition='';
		if($bagsales=='YES') // bmw service
		{
			$salessum="l.voucher_type in('S','Item Sale','REG','SDG','Sales GST')";
			$Bag_condition="and l.trans_type not in('Sticker Sale','Bag sale')";
			//$Bag_condition="and l.trans_type !='T'";
		}
		else if($bagsales=='NO')  // bags and stickers
		{
			$salessum="l.voucher_type in('S') and l.trans_type not in('Sticker Sale','Bag sale')";
			$Bag_condition="and l.trans_type in('Sticker Sale','Bag sale')";
		}
	$query=$this->db->query("select count(*),zero.occu_division,zero.name as area_name, zero.area_name as city_name, round(coalesce(sum(two1.opening_sum),0)+coalesce (sum(two.opening),0),2) as open_bal, round(coalesce(sum(ten.sales_sum),0),2) as salesSum, round(coalesce(sum(ten.GST_sum),0),2) as salesGSTSum, round(coalesce(sum(one.cash_sum),0),2) as cashSum, round(coalesce(sum(one.cheque_sum),0),2) as chequeSum, round(coalesce(sum(one.other_sum),0),2) as otherSum,round(coalesce(sum(one.tds_sum),0),2) as TDSSum, round(coalesce(sum(one.GSTtds_sum),0),2) as GSTtdsSum, round(coalesce(sum(nine.credit_sum),0),2) as DiscountSum,round((coalesce(sum(ten.sales_sum),0) +coalesce(sum(ten.GST_sum),0)+ coalesce(sum(two1.opening_sum),0)+coalesce(sum(two.opening),0)-coalesce(sum(one.cash_sum+one.cheque_sum+one.other_sum),0)-coalesce(sum(nine.credit_sum),0)-coalesce(sum(one.tds_sum),0)-coalesce(sum(one.GSTtds_sum),0)),2) as close_bal from (select d.name, a.area_name,a.area_id, z.zonename,occu_division from bmwregistration b, division_data_entity d, zone_master z, area_data_entity a where b.occu_division=d.div_id and b.zone=z.z_id and b.occu_area=a.area_id $close_condtion $condition group by occu_division) as zero LEFT JOIN (select occu_division, SUM(CASE WHEN l.receipt_type = 'cash' and trans_type='R' THEN amount ELSE 0 END) AS cash_sum, SUM(CASE WHEN l.receipt_type = 'cheque'  and trans_type='R' THEN amount ELSE 0 END) AS cheque_sum, SUM(CASE WHEN l.receipt_type in('Online','other') and trans_type='R' THEN amount ELSE 0 END) AS other_sum,SUM(CASE WHEN l.voucher_type = 'I' THEN amount ELSE 0 END) AS interest_sum, SUM(CASE WHEN l.voucher_type = 'P' THEN amount ELSE 0 END) AS chequereturn_sum, SUM(CASE WHEN l.voucher_type in('R','SD') THEN amount ELSE 0 END) AS receipt_sum, SUM(CASE WHEN l.voucher_type = 'D' THEN amount ELSE 0 END) AS debit_sum, SUM(CASE WHEN l.voucher_type = 'C' THEN amount ELSE 0 END) AS credit_sum,SUM(CASE WHEN l.voucher_type = 'T' THEN amount ELSE 0 END) AS tds_sum,SUM(CASE WHEN l.voucher_type = 'GT' THEN amount ELSE 0 END) AS GSTtds_sum,  l.account_id from voucher_transaction l, bmwregistration b where l.occupier_id=b.occupier_id and date(l.voucher_date) between '$from_date' and '$to_date' and cancel=0  and drcr_type='dr' $Bag_condition group by occu_division) as one on (zero.occu_division=one.occu_division) LEFT JOIN (select occu_division, SUM(CASE WHEN l.voucher_type = 'C' THEN amount ELSE 0 END) AS credit_sum,l.account_id from voucher_transaction l, bmwregistration b where l.occupier_id=b.occupier_id and date(l.voucher_date) between '$from_date' and '$to_date' and cancel=0  and drcr_type='cr' group by occu_division) as nine on(zero.occu_division=nine.occu_division) LEFT JOIN (select occu_division,SUM(CASE WHEN $salessum THEN amount ELSE 0 END) AS sales_sum,SUM(CASE WHEN l.trans_type='Sales GST' THEN amount ELSE 0 END) AS GST_sum from voucher_transaction l, bmwregistration b where l.occupier_id=b.occupier_id and date(l.voucher_date) between '$from_date2' and '$to_date' and cancel=0  and drcr_type='dr' $Bag_condition group by occu_division)as ten on(zero.occu_division=ten.occu_division) LEFT JOIN 

(select occu_division,SUM(CASE WHEN drcr_type = 'dr' THEN amount ELSE (-amount) end) AS opening_sum from voucher_transaction l, bmwregistration b, general_ledger gl where b.occupier_id=gl.customer_id and l.account_id=gl.account_id and date(l.voucher_date) < '$from_date' and cancel=0 $close_condtion $Bag_condition group by occu_division) as two1 on (zero.occu_division=two1.occu_division) LEFT JOIN (select occu_division, SUM(Case when gl.opening_bal_type ='Dr' THEN gl.opening_balance ELSE -gl.opening_balance END) as opening,account_id from general_ledger gl, bmwregistration b where gl.customer_id=b.occupier_id $close_condtion group by occu_division)as two on (zero.occu_division=two.occu_division) group by zero.name order by city_name, area_name ");
         return $query->result();

     }

     function get_messenger_deta($from,$to) {
     	$from_date = date('Y-m-d', strtotime($from));
	    $to_date = date('Y-m-d', strtotime($to));

         $query=$this->db->query("select m.*, u.FirstName, u.LastName from messenger m, users u where m.userid=u.user_id and  message_date between '$from_date' and '$to_date'");
         return $query->result();
     }
/***********************************************************************************************/

     /////Monthwise Occupier and account details

     function get_monthwise_occupiers_counts()
     {
     	// $division = $this->input->post('division');
     	// $zone = $this->input->post('zone');
     	// $city = $this->input->post('city');
		 $occu_ward=$this->input->post('occu_ward');
		 $zone=$this->input->post('zone');
		 $mpcb_zone=$this->input->post('mpcb_zone');
		 $occu_area=$this->input->post('city');
		 $occu_location_id=$this->input->post('occu_location_id');
		 $divi=$this->input->post('division');
		 $category=$this->input->post('category');
     	$selectedDate = '01-'.$this->input->post('month');

     	$currentMonthDate =date('Y-m-d', strtotime($selectedDate));
     	$currentMonthlastDate =date('Y-m-t', strtotime($selectedDate));
     	$currentMonth =date('m', strtotime($selectedDate));
     	$currentYear =date('Y', strtotime($selectedDate));
     	$privious_month_date =date('Y-m-d', strtotime("$currentMonthDate -1 month"));
     	$privious_month =date('m', strtotime("$selectedDate -1 month"));
     	$priviousYear =date('Y', strtotime("$selectedDate -1 month"));

	// $zonecondition='';  $divicondition=''; $citycondition='';
	$wardcondition=""; $zonecondition=""; $mpcbzonecondition=""; $citycondition=""; $loccondition=""; $divicondition=""; $categorycondition="";
	// if($zone != "")
	// $zonecondition="and b.zone='$zone'";
	// if($division != "" )
	// $divicondition="and occu_division='$division'";
	// if($city != "")
	// $citycondition="and occu_area='$city'";
	if($category != "")
	$categorycondition="and b.occu_category='$category'";
else
	$categorycondition="";
if($occu_area != "")
   $citycondition="and b.occu_area='$occu_area'";
else
   $citycondition="";
if($zone != "")
   $zonecondition="and b.zone='$zone'";
else
   $zonecondition="";
if($mpcb_zone != "")
   $mpcbzonecondition="and b.mpcb_zone='$mpcb_zone'";
else
   $mpcbzonecondition="";
if($occu_ward != "")
	$wardcondition="and d.occu_ward = '$occu_ward'";
else
   $wardcondition="";
if($occu_location_id != "")
   $loccondition="and occu_location_id='$occu_location_id'";
else
$loccondition="";
if($divi != "" )
   $divicondition="and b.occu_division = $divi";
else
   $divicondition="";

        // $condition="$divicondition $zonecondition $citycondition";
		$condition="$loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition";
	// $query=$this->db->query("select zero.*, one.active_count, if(two.closed_count,two.closed_count,0)as closed_count, if(three.newJoin_count,three.newJoin_count,0)as newJoin_count, four.totalBill_count, five.prevMnt_occu from (select d.occu_ward,b.occu_area,b.mpcb_zone,b.occu_location_id,b.zone,d.name, a.area_name, z.zonename,occu_division from bmwregistration b, division_data_entity d, zone_master z, area_data_entity a where b.occu_division=d.div_id and b.zone=z.z_id and b.occu_area=a.area_id $condition group by occu_division)as zero left join (select count(*)as active_count,occu_division from bmwregistration b where is_closed=0 and occu_registration <='$currentMonthlastDate' $condition group by occu_division)as one on(zero.occu_division=one.occu_division) left join(select count(*)as closed_count,occu_division from bmwregistration b where is_closed>0 and month(discontinue_date)='$currentMonth' and year(discontinue_date)='$currentYear' $condition group by occu_division)as two on(two.occu_division=zero.occu_division) left join(select count(*)as newJoin_count,occu_division from bmwregistration b where month(occu_registration)='$currentMonth' and year(occu_registration)='$currentYear' $condition group by occu_division)as three on(zero.occu_division=three.occu_division) left join (select count(*)as totalBill_count,occu_division from voucher_transaction v , bmwregistration b where v.occupier_id=b.occupier_id and month(voucher_date)='$currentMonth' and year(voucher_date)='$currentYear' and v.drcr_type='dr' and voucher_type in('S','REG') and trans_type not in('Sticker Sale','Bag sale') and cancel=0 $condition group by occu_division)as four on(zero.occu_division=four.occu_division) left join (select count(*)as prevMnt_occu,occu_division from bmwregistration b where occu_registration <'$currentMonthDate' and (discontinue_date>'$currentMonthDate' OR discontinue_date is null  OR discontinue_date='1970-01-01') $condition group by occu_division)as five on(zero.occu_division=five.occu_division) order by zero.name");
    $query=$this->db->query("select zero.*, one.active_count, if(two.closed_count,two.closed_count,0)as closed_count, if(three.newJoin_count,three.newJoin_count,0)as newJoin_count, four.totalBill_count, five.prevMnt_occu from (select d.occu_ward,b.occu_area,b.mpcb_zone,b.occu_location_id,b.zone,d.name, a.area_name, z.zonename,occu_division from bmwregistration b, division_data_entity d, zone_master z, area_data_entity a where b.occu_division=d.div_id and b.zone=z.z_id and b.occu_area=a.area_id $condition group by occu_division)as zero left join (select count(*)as active_count,occu_division from bmwregistration b,division_data_entity d where is_closed=0 and occu_registration <='$currentMonthlastDate' $condition group by occu_division)as one on(zero.occu_division=one.occu_division) left join(select count(*)as closed_count,occu_division from bmwregistration b,division_data_entity d where is_closed>0 and month(discontinue_date)='$currentMonth' and year(discontinue_date)='$currentYear' $condition group by occu_division)as two on(two.occu_division=zero.occu_division) left join(select count(*)as newJoin_count,occu_division from bmwregistration b, division_data_entity d where month(occu_registration)='$currentMonth' and year(occu_registration)='$currentYear' $condition group by occu_division)as three on(zero.occu_division=three.occu_division) left join (select count(*)as totalBill_count,occu_division from voucher_transaction v , bmwregistration b, division_data_entity d where v.occupier_id=b.occupier_id and month(voucher_date)='$currentMonth' and year(voucher_date)='$currentYear' and v.drcr_type='dr' and voucher_type in('S','REG') and trans_type not in('Sticker Sale','Bag sale') and cancel=0 $condition group by occu_division)as four on(zero.occu_division=four.occu_division) left join (select count(*)as prevMnt_occu,occu_division from bmwregistration b, division_data_entity d where occu_registration <'$currentMonthDate' and (discontinue_date>'$currentMonthDate' OR discontinue_date is null  OR discontinue_date='1970-01-01') $condition group by occu_division)as five on(zero.occu_division=five.occu_division) order by zero.name"); 
	return $query->result();
     }

     function get_occupier_id_by_cust_no($cust_no)
     {
       $query=$this->db->query(" select occupier_id from bmwregistration where cust_no = '$cust_no' ");
       return $query->row('occupier_id');
     }

     function add_direct_inward_barcode_data()
     {
       $this->load->helper('menu_helper');
       $barcode = $this->input->post('barcode');
       $sno = $this->input->post('sno');
       $machineid=""; $covid_status ="";

       $cdate = date('Y-m-d',strtotime($this->input->post('collectiondate')));
       $bcode = substr($barcode,4,4);
       // $occu_id = get_occupier_id($bcode);
       $occu_id = $this->get_occupier_id_by_cust_no($bcode);
       $mid= $this->input->post('machineid');
       $insert_id=0;

       $sql = $this->db->query("select id from scanning_machine_master where scanning_machine ='$mid' ");
       $temp['records']=$sql->result();
       foreach($temp['records'] as $row)
       {
         $machineid = $row->id;
       }

       $query = $this->db->query("select * from daily_waste_collection where barcode='$barcode' ");
   		 if($query->num_rows() >= 1)
   		 {
   			$insert_id = 1;
   			return $insert_id;
   		 }

      if($this->input->post('covid_status')==1)
      {
        $covid_status = 9;
      }
      elseif($this->input->post('covid_status')==0)
      {
        $covid_status = 0;
      }

	if (strpos($barcode,'Y') !== false) {
                    $inward_type="Y";
        }
        elseif (strpos($barcode,'R') !== false) {
            $inward_type="R";
        }
        elseif (strpos($barcode,'W') !== false) {
            $inward_type="W";
        }
        elseif (strpos($barcode,'B') !== false) {
            $inward_type="B";
        }

       $data = array(
         'Barcode' =>  $this->input->post('barcode'),
         'Weight' =>  $this->input->post('weight'),
         'occupier_id' =>$occu_id,
         'CollectionDate' => $cdate,
         'CollectionTime' =>  $this->input->post('collectiontime'),
         'NoOfBags' =>  $this->input->post('noOfBags'),
         'MachineNo' =>  $machineid,
         'InwardType' => $inward_type,
         'VehicleID' => $this->input->post('vehicle_id'),
         'CreatedByID' => $covid_status
       );

       $this->db->insert('daily_waste_collection', $data);

       $query = $this->db->query(" delete from direct_inward where Barcode='$barcode' and  machine_id='$mid' and collectiondate ='$cdate' ");
       return $insert_id;
     }

     function get_monthwise_account()
     {
		$occu_ward=$this->input->post('occu_ward');
		$zone=$this->input->post('zone');
		$mpcb_zone=$this->input->post('mpcb_zone');
		$occu_area=$this->input->post('city');
		$occu_location_id=$this->input->post('occu_location_id');
		$divi=$this->input->post('division');
		$category=$this->input->post('category');
       $selectedDate = '01-'.$this->input->post('month');

       $currentMonthDate =date('Y-m-d', strtotime($selectedDate));
       $currentMonth =date('m', strtotime($selectedDate));
       $currentYear =date('Y', strtotime($selectedDate));
       $privious_month_date =date('Y-m-d', strtotime("$currentMonthDate -1 month"));
       $privious_month =date('m', strtotime("$selectedDate -1 month"));
       $priviousYear =date('Y', strtotime("$selectedDate -1 month"));

	   $wardcondition=""; $zonecondition=""; $mpcbzonecondition=""; $citycondition=""; $loccondition=""; $divicondition=""; $categorycondition="";
      
	   if($category != "")
	   $categorycondition="and r.occu_category='$category'";
  else
	   $categorycondition="";
  if($occu_area != "")
	  $citycondition="and r.occu_area='$occu_area'";
  else
	  $citycondition="";
  if($zone != "")
	  $zonecondition="and r.zone='$zone'";
  else
	  $zonecondition="";
  if($mpcb_zone != "")
	  $mpcbzonecondition="and r.mpcb_zone='$mpcb_zone'";
  else
	  $mpcbzonecondition="";
  if($occu_ward != "")
	   $wardcondition="and d.occu_ward = '$occu_ward'";
  else
	  $wardcondition="";
  if($occu_location_id != "")
	  $loccondition="and occu_location_id='$occu_location_id'";
  else
  $loccondition="";
  if($divi != "" )
	  $divicondition="and r.occu_division = $divi";
  else
	  $divicondition="";

       $condition="$loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition";
	
	
	$query=$this->db->query("select zero.*, coalesce(zero.opening,0)as opening_balance, z1.
	closed_count, z2.newJoin_count, round(coalesce(one.sales_sum,0),2) as salesSum, round(coalesce(two.sales_sum,0),2) as last_salesSum,
	round(coalesce(one.receipt_sum,0),2) as receipt_sum, round(coalesce(two.receipt_sum,0),2) as last_receipt_sum,
	coalesce(five.lastMonthopening_sum,0) as lastMonthopening_sum, round(coalesce(one.tds_sum/2,0),2) as TDSSum,
	round(coalesce(one.credit_sum,0),2) as DiscountSum, round(coalesce(two.tds_sum/2,0),2) as last_TDSSum,
	round(coalesce(two.credit_sum,0),2) as last_DiscountSum, round((coalesce(three.lastMonthADD_sum,0)+ coalesce(five.lastMonthopening_sum,0) -coalesce (three.lastMonthreceipt_sum,0)),2) as lastMonthClosing,
	round((coalesce(four.ADD_sum,0)+coalesce(six.opening_sum,0)+coalesce(zero.opening,0) -coalesce (four.receipt_sum,0)),2) as ThisMonthClosing
	from (select d.name,r.occu_area,r.zone,r.mpcb_zone, r.occu_location_id,d.occu_ward,a.area_name, z.zonename,occu_division, sum(Case when gl.opening_bal_type ='Dr' THEN gl.opening_balance ELSE -gl.opening_balance END)as opening
	from bmwregistration r,area_data_entity a, division_data_entity d, zone_master z, general_ledger gl where r.occupier_id=gl.customer_id
	and r.occu_area=a.area_id and r.occu_division=d.div_id and r.zone=z.z_id $condition group by occu_division) as zero
	LEFT JOIN (select count(*)as closed_count,occu_division from bmwregistration r, division_data_entity d where is_closed>0 and
	month(discontinue_date)='$currentMonth' and year(discontinue_date)='$currentYear' $condition group by occu_division)as z1 on(zero.occu_division=z1.occu_division)
	left join(select count(*)as newJoin_count,occu_division from bmwregistration r, division_data_entity d where month(occu_registration)='$currentMonth'
	and year(occu_registration)='$currentYear' $condition group by occu_division)as z2 on(zero.occu_division=z2.occu_division)
	left join (select l.voucher_date, l.cheque_no, l.voucher_code, SUM(CASE WHEN l.voucher_type = 'C' THEN amount ELSE 0 END) AS credit_sum,
	SUM(CASE WHEN l.voucher_type = 'T' THEN amount ELSE 0 END) AS tds_sum,
	SUM(CASE WHEN l.voucher_type in('S','Item Sale','REG','SDG','Sales GST') THEN amount ELSE 0 END) AS sales_sum,
	SUM(CASE WHEN l.voucher_type in('R','SD') THEN amount ELSE 0 END) AS receipt_sum, occu_division from voucher_transaction l,
	bmwregistration r, division_data_entity d where l.occupier_id=r.occupier_id and month(voucher_date)='$currentMonth' and year(voucher_date)='$currentYear'
	and cancel=0 $condition group by occu_division) as one on (one.occu_division=zero.occu_division)
	left join (select SUM(CASE WHEN l.voucher_type = 'C' THEN amount ELSE 0 END) AS credit_sum,
	SUM(CASE WHEN l.voucher_type = 'T' THEN amount ELSE 0 END) AS tds_sum,
	SUM(CASE WHEN l.voucher_type in('S','Item Sale','REG','SDG','Sales GST') THEN amount ELSE 0 END) AS sales_sum,
	SUM(CASE WHEN l.voucher_type in('R','SD') THEN amount ELSE 0 END) AS receipt_sum, occu_division
	from voucher_transaction l, bmwregistration r, division_data_entity d where l.occupier_id=r.occupier_id and month(voucher_date)='$privious_month'
	and year(voucher_date)='$priviousYear' and cancel=0 $condition group by occu_division)as two on(two.occu_division=zero.occu_division)
	left join (select occu_division, SUM(CASE WHEN l.voucher_type in('S','Item Sale','REG','SDG','Sales GST','I','P','D') THEN amount ELSE 0 END) AS lastMonthADD_sum,
	SUM(CASE WHEN l.voucher_type in('R','SD','C','T') THEN amount ELSE 0 END) AS lastMonthreceipt_sum from voucher_transaction l,
	bmwregistration r, division_data_entity d where l.occupier_id=r.occupier_id and month(voucher_date)='$privious_month' and year(voucher_date)='$priviousYear'
	and cancel=0 $condition group by occu_division)as three on(zero.occu_division=three.occu_division) left join (select occu_division,
	SUM(CASE WHEN l.voucher_type in('S','Item Sale','REG','SDG','Sales GST','I','P','D') THEN amount ELSE 0 END) AS ADD_sum,
	SUM(CASE WHEN l.voucher_type in('R','SD','C','T') THEN amount ELSE 0 END) AS receipt_sum from voucher_transaction l,
	bmwregistration r, division_data_entity d where l.occupier_id=r.occupier_id and month(voucher_date)='$currentMonth' and year(voucher_date)='$currentYear'
	and cancel=0 $condition group by occu_division)as four on(zero.occu_division=four.occu_division) left join (select occu_division,
	SUM(CASE WHEN l.drcr_type = 'dr' THEN amount ELSE (-amount) end) AS lastMonthopening_sum from voucher_transaction l,
	bmwregistration r, division_data_entity d where l.occupier_id=r.occupier_id and  l.voucher_date < '$privious_month_date'
	and cancel=0 $condition group by occu_division)as five on(zero.occu_division=five.occu_division) left join (select occu_division, SUM(CASE WHEN l.drcr_type = 'dr' THEN amount ELSE (-amount) end) AS opening_sum from voucher_transaction l, bmwregistration r, division_data_entity d where l.occupier_id=r.occupier_id and l.voucher_date < '$currentMonthDate' and cancel=0 $condition group by occu_division)as six on(zero.occu_division=six.occu_division) order by zero.zonename");
	
	return $query->result();
     }

     function get_direct_inward_barcode($from,$to)
     {
       $from_date = date('Y-m-d',strtotime($from));
       $to_date = date('Y-m-d',strtotime($to));
       $machine = $this->input->post('machine_id');
       $status = $this->input->post('status');

       $dateCondition=''; $machineCondition='';  $statusCondition='';

       if($from_date!='' && $to_date!='')
       {
         $dateCondition="and d.collectiondate between '$from_date' and '$to_date' ";
       }
       if($machine!='')
       {
         $machineCondition ="and d.machine_id='$machine' ";
       }
     
       if($status==1)
       {
         $statusCondition ="and d.weight>0 ";
       }
       else if($status==2)
       {
         $statusCondition ="and substring(d.barcode,10,6)='000000' ";
       }
       else if($status==3)
       {
         $statusCondition ="and substring(d.barcode,10,6)='X00000'";
       }
    //    $query=$this->db->query("select sno,latitude,longitude,collectiontime,weight,machine_id,processed,regenerate_dup_barcode,one.barcode,two.barcode as bcnt,two.collectiondate, occupier_id,occu_name, cust_code,  one.collectiondate, vehicle_id, one.driver_name from (select d.regenerate_dup_barcode,d.latitude,d.longitude,d.sno,d.collectiontime,d.weight,d.machine_id,concat(dd.driver_firstname,' ',dd.driver_lastname) as driver_name, processed,barcode,b.occupier_id, b.occu_name, b.cust_code,  collectiondate, vehicle_id from direct_inward d, route_details r, bmwregistration b, driver_data_entity dd where d.machine_id=r.machine_no $dateCondition $machineCondition $statusCondition and r.route_date = d.collectiondate and b.cust_no=substring(d.barcode,5,4) and dd.driver_id=r.driver_id ) as one LEFT JOIN (select barcode, collectiondate from daily_waste_collection) as two on (one.barcode=two.barcode)");
	$query=$this->db->query("select sno,latitude,longitude,collectiontime,weight,machine_id,processed,regenerate_dup_barcode,one.barcode,two.barcode as bcnt,two.collectiondate, occupier_id,occu_name, cust_code,  one.collectiondate, vehicle_id, one.driver_name from (select d.regenerate_dup_barcode,d.latitude,d.longitude,d.sno,d.collectiontime,d.weight,d.machine_id,concat(dd.driver_firstname,' ',dd.driver_lastname) as driver_name, processed,barcode,b.occupier_id, b.occu_name, b.cust_code,  collectiondate, vehicle_id from direct_inward d, route_details r, bmwregistration b, driver_data_entity dd where  r.route_date = d.collectiondate  $dateCondition $machineCondition $statusCondition and b.cust_no=substring(d.barcode,5,4) and dd.driver_id=r.driver_id ) as one LEFT JOIN (select barcode, collectiondate from daily_waste_collection) as two on (one.barcode=two.barcode)");
      
	
	   return $query->result();       
     }

     function get_machine_id()
     {
       $query=$this->db->query("select distinct(macid) as machine_id from app_registration");
       return $query->result();
     }


     /////Monthwise Occupier and account details

     function get_occupier_sale_receipt_details()
     {
       $division = $this->input->post('division_id');
       $city = $this->input->post('city_id');
       $occupier_id = $this->input->post('occupier_id');       
       $closed =$this->input->post('closed');
       $divicondition=''; $citycondition='';$occupiercondition=''; $closed_condition='';
       $from=date('Y-m-01',strtotime("from"));
       if($division != "" )
       $divicondition="and occu_division='$division'";
       if($city != "")
       $citycondition="and occu_area='$city'";
       if($occupier_id != "")
       $occupiercondition="and occupier_id='$occupier_id'";
       if($closed == "1")
       $closed_condition="and occupier_id='$occupier_id'";
       if($closed == "0")
       	$closed_condition="and is_closed='0'";
       	else 
       	$closed_condition="and (discontinue_date>'$from' OR discontinue_date is null OR discontinue_date='1970-01-01')";

       $condition="$divicondition $citycondition";
       $query=$this->db->query("select b.*, gl.account_id,d.name from bmwregistration b, general_ledger gl,division_data_entity d where b.occupier_id=gl.customer_id  and b.occu_division=d.div_id $divicondition $citycondition $occupiercondition $closed_condition order by d.name, b.occu_name");
       return $query->result();
     }

     function get_doctors_login_report($from,$to)
     {
       $division = $this->input->post('division_id');
       $city = $this->input->post('city');

       $divicondition=''; $citycondition='';
       $from_date = date('Y-m-d',strtotime($from));
       $to_date = date('Y-m-d',strtotime($to));

       if($division != "" )
       $divicondition="and occu_division='$division'";
       if($city != "")
       $citycondition="and occu_area='$city'";

       $condition="$divicondition $citycondition";
       $query=$this->db->query("select b.cust_code, occu_name, d.login_date from doctor_login_details d, bmwregistration b where b.occupier_id=d.occupier_id and date(login_date)>='$from_date' and date(login_date)<='$to_date' $divicondition $citycondition order by b.occu_name");
       
       return $query->result();
     }






function view_occupier_list() 
{

//  $query=$this->db->query("select if(billing_bedwise='Y',bed_rate,monthly_charges)as bed_rate,if(billing_freq='F','fin.Yr', if(billing_freq='M', 'monthly', if(billing_freq='Q', 'quarterly',if(billing_freq='H', 'Half Yr',''))))as billing_freq,one.occu_schema_id,one.vehicle_frequency,one.old_cust_no,one.name,one.zone,one.mpcb_zone,one.occu_area, one.discontinue_status, one.occupier_id, one.occu_division, one.category_name, one.cust_code, occu_add1,occu_add2,occu_add3,occu_add4,occu_pin,occu_name_marathi, occu_add1_marathi , occu_add2_marathi, occu_add3_marathi,occu_add4_marathi, occu_pin_marathi,occu_area_marathi, one.working_time, one.occu_name, one.occu_registration,one.is_closed,one.occu_closure_date, one.degree_reg_no, one.doctor_address, one.password, one.cust_no, IFNULL(four.beds,one.beds_count) as beds_count, three.loc_name, five.zonename,seven.route_name, eight.est_type, nine.mpcb_zone_name,two.ward_name,six.area_name,ten.satelite_station,ten.undertaking,eleven.rating_name from(select d.occu_ward as occupier_ward, occu_location_id, d.name, category_name, cust_code, occupier_id, occu_registration, degree_reg_no, doctor_address, beds_count,is_closed, occu_incharge_id,r.vehicle_frequency, occu_name,occu_closure_date,working_time,occu_area,discontinue_status, occu_route_id, occu_typofest,old_cust_no,password,cust_no,occu_add1,occu_add2,occu_add3,occu_add4,occu_pin, occu_name_marathi, occu_add1_marathi , occu_add2_marathi, occu_add3_marathi,occu_add4_marathi, occu_pin_marathi,occu_area_marathi, occu_division,r.occu_schema_id,r.zone,r.mpcb_zone from bmwregistration r, division_data_entity d,category_data_entity c where r.occu_category=c.cat_id and r.occu_division=d.div_id 
//  ) as one
//  LEFT JOIN (select * from ward_data_entity) as two on (one.occupier_ward=two.ward_id)
//  LEFT JOIN (select * from location_data_entity l) as three on (one.occu_location_id=three.loc_id)
//  LEFT JOIN (select occu_id, beds from (select * from occupier_bed_data_entity order by date desc limit 1) temp ) as four on (one.occupier_id=four.occu_id)
//  LEFT JOIN (select * from zone_master) as five on (one.zone=five.z_id)
//  LEFT JOIN (select * from area_data_entity) as six on(one.occu_area= six.area_id)
//  left join (select * from routemaster) as seven on (one.occu_route_id = seven.route_master_id)
//  left join (select * from type_establishment_data_entry) as eight on (one.occu_typofest = eight.estid)
//  left join (select * from mpcb_zone) as nine on (one.mpcb_zone = nine.mpcb_z_id)
//  left join (select * from occupier_extra_details) as ten on (one.occupier_id = ten.occupier_id)
//  left join (select * from occupier_ratings) as eleven on (ten.rating_id = eleven.rating_id)
//  left join (select * from billing_schema_view)as bs on (bs.billing_schema_id = one.occu_schema_id)
//  order by one.occu_name");
$query=$this->db->query("select if(one.billing_bedwise='Y',one.bed_rate,monthly_charges)as bed_rate, 
if(billing_freq='F','Yearly', if(billing_freq='M', 'monthly', if(billing_freq='Q', 'quarterly',if(billing_freq='H', 'Half Yr',''))))as billing_freq, one.occu_schema_id,one.vehicle_frequency,one.old_cust_no,one.name,one.zone,one.mpcb_zone,one.occu_area, one.discontinue_status, one.occupier_id, one.occu_division, one.category_name, one.cust_code, occu_add1,occu_add2,occu_add3,occu_add4,occu_pin,occu_name_marathi, occu_add1_marathi , occu_add2_marathi, occu_add3_marathi,occu_add4_marathi, occu_pin_marathi,occu_area_marathi, one.working_time, one.occu_name, one.occu_registration,one.is_closed,one.occu_closure_date, one.degree_reg_no, one.doctor_address, one.password, one.cust_no, IFNULL(four.beds,one.beds_count) as beds_count, three.loc_name, five.zonename,seven.route_name, eight.est_type, nine.mpcb_zone_name,two.ward_name,six.area_name,ten.satelite_station,ten.undertaking,ten.TaxCategory,ten.InvoiceFrequency,eleven.rating_name from(select d.occu_ward as occupier_ward, occu_location_id, d.name, category_name, cust_code, occupier_id, occu_registration, degree_reg_no, doctor_address, beds_count,is_closed, occu_incharge_id,r.vehicle_frequency, occu_name,occu_closure_date,working_time,occu_area,discontinue_status, occu_route_id, occu_typofest,old_cust_no,password,cust_no,occu_add1,occu_add2,occu_add3,occu_add4,occu_pin, occu_name_marathi, occu_add1_marathi , occu_add2_marathi, occu_add3_marathi,occu_add4_marathi, occu_pin_marathi,occu_area_marathi, occu_division,r.occu_schema_id,r.zone,r.mpcb_zone,bs.billing_freq,bs.bed_rate,bs.monthly_charges,bs.billing_bedwise,bs.billing_schema_trans_id from bmwregistration r, billing_schema_view bs, division_data_entity d,category_data_entity c where bs.billing_schema_id = r.occu_schema_id and r.occu_category=c.cat_id and r.occu_division=d.div_id 
) as one  inner join(select max(billing_schema_trans_id) as billing_schema_trans_id from billing_schema_view group by billing_schema_code having max(updated_date) ) as two1 on(one.billing_schema_trans_id=two1.billing_schema_trans_id)
LEFT JOIN (select * from ward_data_entity) as two on (one.occupier_ward=two.ward_id)
LEFT JOIN (select * from location_data_entity l) as three on (one.occu_location_id=three.loc_id)
LEFT JOIN (select occu_id, beds from (select * from occupier_bed_data_entity order by date desc limit 1) temp ) as four on (one.occupier_id=four.occu_id)
LEFT JOIN (select * from zone_master) as five on (one.zone=five.z_id)
LEFT JOIN (select * from area_data_entity) as six on(one.occu_area= six.area_id)
left join (select * from routemaster) as seven on (one.occu_route_id = seven.route_master_id)
left join (select * from type_establishment_data_entry) as eight on (one.occu_typofest = eight.estid)
left join (select * from mpcb_zone) as nine on (one.mpcb_zone = nine.mpcb_z_id)
left join (select * from occupier_extra_details) as ten on (one.occupier_id = ten.occupier_id)
left join (select * from occupier_ratings) as eleven on (ten.rating_id = eleven.rating_id)
order by one.occu_name");
				return $query->result();
 
		}
 
function view_occupier_details_list() {	
	   
	$query=$this->db->query("select if(one.billing_bedwise='Y',one.bed_rate,monthly_charges)as bed_rate, 
	if(billing_freq='F','Yearly', if(billing_freq='M', 'monthly', if(billing_freq='Q', 'quarterly',if(billing_freq='H', 'Half Yr',''))))as billing_freq, one.mpcb_zone,one.remark,one.mpcb_registration_no,one.mpcb_date,one.mpcb_valid_upto,one.occu_email,one.occu_mobile,one.occu_tel_office,one.ocuu_tel_resi, one.occu_pin,one.occu_add1,one.occu_add2,one.occu_add3,one.occu_add4,one.contact_person,one.reg_till_date,one.old_cust_no,one.name,one.zone,one.occu_area, one.discontinue_status, one.occupier_id, one.category_name, one.cust_code, one.working_time, one.occu_name, one.occu_registration, one.is_closed, one.occu_closure_date, one.degree_reg_no, one.doctor_address, one.password, one.cust_no, one.vehicle_frequency, six.area_name,gst_number,pan_number, bnh_no, bnh_fdate, bnh_tdate, bnh_beds,IFNULL(four.beds,one.beds_count) as beds_counts, one.beds_count,charge_beds, three.loc_name, five.zonename, seven.route_name, eight.est_type, nine.mpcb_zone_name,two.ward_name,six.area_name,ten.satelite_station,ten.undertaking,ten.TaxCategory,ten.InvoiceFrequency,eleven.rating_name 
	from (select occu_email,occu_mobile,ocuu_tel_resi,occu_tel_office,occu_pin,contact_person,d.occu_ward, occu_location_id, d.name, category_name, cust_code, occupier_id, occu_registration, degree_reg_no, doctor_address, beds_count,charge_beds,is_closed, occu_incharge_id,gst_number,pan_number,occu_name,occu_closure_date,working_time,occu_area,discontinue_status, occu_route_id, occu_typofest,old_cust_no,password,cust_no,reg_till_date,occu_add1,occu_add2,occu_add3,occu_add4,vehicle_frequency,r.remark,
	mpcb_registration_no,r.mpcb_date,r.mpcb_valid_upto, bnh_no, bnh_fdate, bnh_tdate, bnh_beds,r.zone,r.mpcb_zone,bs.billing_freq,bs.bed_rate,bs.monthly_charges,bs.billing_bedwise,bs.billing_schema_trans_id from bmwregistration r,billing_schema_view bs, division_data_entity d,category_data_entity c  where bs.billing_schema_id = r.occu_schema_id and r.occu_category=c.cat_id and r.occu_division=d.div_id
	) as one inner join(select max(billing_schema_trans_id) as billing_schema_trans_id from billing_schema_view group by billing_schema_code having max(updated_date) ) as two1 on(one.billing_schema_trans_id=two1.billing_schema_trans_id)
	LEFT JOIN (select * from ward_data_entity) as two on (one.occu_ward=two.ward_id)
	LEFT JOIN (select * from location_data_entity l) as three on (one.occu_location_id=three.loc_id)
	LEFT JOIN (select occu_id, beds from (select * from occupier_bed_data_entity order by date desc) temp group by occu_id) as four on (one.occupier_id=four.occu_id)
	LEFT JOIN (select * from zone_master) as five on (one.zone=five.z_id)
	LEFT JOIN (select * from area_data_entity) as six on(one.occu_area= six.area_id)
	left join (select * from routemaster) as seven on (one.occu_route_id = seven.route_master_id)
	left join (select * from type_establishment_data_entry) as eight on (one.occu_typofest = eight.estid)
	left join (select * from mpcb_zone) as nine on (one.mpcb_zone = nine.mpcb_z_id)
	left join (select * from occupier_extra_details) as ten on (one.occupier_id = ten.occupier_id)
	left join (select * from occupier_ratings) as eleven on (ten.rating_id = eleven.rating_id)
	order by one.name,one.category_name");
	log_message('debug',"Occupier list excel query:".$this->db->last_query());
	return $query->result();
	
	}
	
	////////////////////// oc report ////////////////////////
	function get_oc_records($from, $to, $driver_id,$oc_received)
	{
		$from_date = date('Y-m-d', strtotime($from));
		$to_date = date('Y-m-d', strtotime($to));
		$occu_ward=$this->input->post('occu_ward');
		$zone=$this->input->post('zone');
		$mpcb_zone=$this->input->post('mpcb_zone');
		$occu_area=$this->input->post('city');
		$occu_location_id=$this->input->post('occu_location_id');
		$divi=$this->input->post('division');
		$category=$this->input->post('category');
		$billing_type=$this->input->post('billing_type');
		$taxcategory=$this->input->post('taxcategory');
		$category_group=$this->input->post('category_group');
		$undertaking = $this->input->post('undertaking');
		$pending_days    = $this->input->post('pending_days');
$pending_condition = "";
		  $InvoiceFrequency='';$cat_group_condition="";$TaxCategory = "";$undertakingcondition = "";

   $driver_condition='';    $driver_condition='';
   $wardcondition=""; $zonecondition=""; $mpcbzonecondition=""; $citycondition=""; $loccondition=""; $divicondition=""; $categorycondition="";
   

   if ($pending_days != "" && is_numeric($pending_days)) {
    $pending_condition = " AND DATEDIFF(CURDATE(), ch.CertificateDate) > $pending_days ";
} else {
    $pending_condition = "";
}

 
   if($driver_id!='')
	   $driver_condition="and oc_driver=$driver_id";
	if($oc_received!='')
	   $oc_received_condition="and oc_received=$oc_received";

	   if ($undertaking != "") 
	   $undertakingcondition = "and ed.undertaking='$undertaking'";	
else
$undertakingcondition="";

if($billing_type != "" )
$InvoiceFrequency="and e.InvoiceFrequency='$billing_type'";
else
   $InvoiceFrequency = "";

if($taxcategory != "" )
   $TaxCategory="and e.TaxCategory='$taxcategory'";
else
   $TaxCategory = "";
if($category_group != "" )
   $cat_group_condition="and c.master_cat_id=$category_group";
   else
   $cat_group_condition = "";


	   if($category != "")
	   $categorycondition="and b.occu_category='$category'";
  else
	   $categorycondition="";
  if($occu_area != "")
	  $citycondition="and b.occu_area='$occu_area'";
  else
	  $citycondition="";
  if($zone != "")
	  $zonecondition="and b.zone='$zone'";
  else
	  $zonecondition="";
  if($mpcb_zone != "")
	  $mpcbzonecondition="and b.mpcb_zone='$mpcb_zone'";
  else
	  $mpcbzonecondition="";
  if($occu_ward != "")
	   $wardcondition="and b.occu_ward = '$occu_ward'";
  else
	  $wardcondition="";
  if($occu_location_id != "")
	  $loccondition="and occu_location_id='$occu_location_id'";
  else
  $loccondition="";
		  if($divi != "" )
	  $divicondition="and b.occu_division = $divi";
  else
	  $divicondition="";
		

		$query=$this->db->query("select ch.*,b.*,d.div_id,e.InvoiceFrequency,e.TaxCategory,c.master_cat_id,ed.undertaking from bmwregistration b,certificatehistory ch,division_data_entity d,occupier_extra_details e,category_data_entity c,occupier_extra_details ed where b.occupier_id=ch.CustomerId and  b.occu_division=d.div_id and b.occupier_id=e.occupier_id and b.occu_category = c.cat_id
		and b.occupier_id=ed.occupier_id and ch.CertificateDate between '$from_date' and '$to_date' and ch.Iscancelled=0 $driver_condition  $oc_received_condition $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition $InvoiceFrequency $cat_group_condition $TaxCategory $undertakingcondition $pending_condition order by ch.CertificateDate desc");
		return $query->result();

	}


function get_cbwtf($from, $to) {

        $data['from']=$this->input->post('from');
        $data['to']=$this->input->post('to');
        $from_date = date('Y-m-d', strtotime($this -> input -> post('from')));
        $to_date = date('Y-m-d', strtotime($this -> input -> post('to')));

        $query=$this->db->query("select InvoiceId as FinancialInvID,InvoiceCode as FinInvoice_Code,InvoiceCode,InvoiceDate, FromDate, ToDate,SubTotal,ExcessAmt,Transport,Interest as interest,GrandTotal,cgst_amount,sgst_amount,igst_amount, r.occu_name, r.cust_code,r.gst_number, cgst_percentage, sgst_percentage, igst_percentage,iscancelled,charges, 0 as covid_amount from bmwregistration r, invoice_master m where r.occupier_id = m.occupier_id and InvoiceDate between '$from_date' and '$to_date' order by InvoiceDate");
        return $query->result();
     }
 	 function get_gstn_b2b_records($from, $to) {

        $data['from']=$this->input->post('from');
        $data['to']=$this->input->post('to');
        $from_date = date('Y-m-d', strtotime($this -> input -> post('from')));
        $to_date = date('Y-m-d', strtotime($this -> input -> post('to')));

		// print_r("select e.TaxCategory,r.gst_number, r.occu_name,r.rate,InvoiceCode,InvoiceDate, InvoiceId as FinancialInvID,InvoiceCode as FinInvoice_Code, FromDate, ToDate,SubTotal,ExcessAmt,Transport,Interest as interest,GrandTotal,cgst_amount,sgst_amount,igst_amount, r.cust_code, cgst_percentage, sgst_percentage, igst_percentage,iscancelled,charges, 0 as covid_amount from bmwregistration r, invoice_master m,occupier_extra_details e where r.occupier_id = m.occupier_id and r.occupier_id=e.occupier_id and InvoiceDate between '$from_date' and '$to_date' and (r.gst_number IS NOT NULL and gst_number !='') order by InvoiceDate");
		$query=$this->db->query("select e.TaxCategory,r.gst_number, r.occu_name,r.rate,invoice_type,InvoiceCode,InvoiceDate, InvoiceId as FinancialInvID,InvoiceCode as FinInvoice_Code, FromDate, ToDate,SubTotal,ExcessAmt,Transport,Interest as interest,GrandTotal,cgst_amount,sgst_amount,igst_amount, r.cust_code, cgst_percentage, sgst_percentage, igst_percentage,iscancelled,charges, 0 as covid_amount from bmwregistration r, invoice_master m,occupier_extra_details e where r.occupier_id = m.occupier_id and r.occupier_id=e.occupier_id and InvoiceDate between '$from_date' and '$to_date' and (r.gst_number IS NOT NULL and gst_number !='') order by InvoiceDate");
        return $query->result();
     }

	 function get_first_invoice_monthly_summary_rec($from, $to) {

        $data['from']=$this->input->post('from');
        $data['to']=$this->input->post('to');
        $from_date = date('Y-m-d', strtotime($this -> input -> post('from')));
        $to_date = date('Y-m-d', strtotime($this -> input -> post('to')));

		$query=$this->db->query("select InvoiceId,invoice_type,InvoiceCode, FromDate, ToDate, r.cust_code,iscancelled from bmwregistration r, invoice_master m,occupier_extra_details e where r.occupier_id = m.occupier_id and r.occupier_id=e.occupier_id and InvoiceDate between '$from_date' and '$to_date' and invoice_type='Y ' order by InvoiceId asc limit 1");        
		return $query->result();
     }
	 function get_last_invoice_monthly_summary_rec($from, $to) {

        $data['from']=$this->input->post('from');
        $data['to']=$this->input->post('to');
        $from_date = date('Y-m-d', strtotime($this -> input -> post('from')));
        $to_date = date('Y-m-d', strtotime($this -> input -> post('to')));

		$query=$this->db->query("select InvoiceId,invoice_type,InvoiceCode, FromDate, ToDate, r.cust_code,iscancelled from bmwregistration r, invoice_master m,occupier_extra_details e where r.occupier_id = m.occupier_id and r.occupier_id=e.occupier_id and InvoiceDate between '$from_date' and '$to_date' and invoice_type='Y ' order by InvoiceId desc limit 1");
        return $query->result();
     }
	 function get_first_invoice_reg_summary_rec($from, $to) {

        $data['from']=$this->input->post('from');
        $data['to']=$this->input->post('to');
        $from_date = date('Y-m-d', strtotime($this -> input -> post('from')));
        $to_date = date('Y-m-d', strtotime($this -> input -> post('to')));

		$query=$this->db->query("select InvoiceId,invoice_type,InvoiceCode, FromDate, ToDate, r.cust_code,iscancelled from bmwregistration r, invoice_master m,occupier_extra_details e where r.occupier_id = m.occupier_id and r.occupier_id=e.occupier_id and InvoiceDate between '$from_date' and '$to_date' and invoice_type='R' order by InvoiceId asc limit 1");
        return $query->result();
     }
	 function get_last_invoice_reg_summary_rec($from, $to) {

        $data['from']=$this->input->post('from');
        $data['to']=$this->input->post('to');
        $from_date = date('Y-m-d', strtotime($this -> input -> post('from')));
        $to_date = date('Y-m-d', strtotime($this -> input -> post('to')));

		$query=$this->db->query("select InvoiceId,invoice_type,InvoiceCode, FromDate, ToDate, r.cust_code,iscancelled from bmwregistration r, invoice_master m,occupier_extra_details e where r.occupier_id = m.occupier_id and r.occupier_id=e.occupier_id and InvoiceDate between '$from_date' and '$to_date' and invoice_type='R' order by InvoiceId desc limit 1");
        return $query->result();
     }



	 function get_gstn_b2c_records($from, $to) {

        $data['from']=$this->input->post('from');
        $data['to']=$this->input->post('to');
        $from_date = date('Y-m-d', strtotime($this -> input -> post('from')));
        $to_date = date('Y-m-d', strtotime($this -> input -> post('to')));
		// $query=$this->db->query("select r.gst_number, r.occu_name,r.rate,InvoiceCode,InvoiceDate, InvoiceId as FinancialInvID,InvoiceCode as FinInvoice_Code, FromDate, ToDate,SubTotal,ExcessAmt,Transport,Interest as interest,GrandTotal,cgst_amount,sgst_amount,igst_amount, r.cust_code, cgst_percentage, sgst_percentage, igst_percentage,iscancelled,charges, 0 as covid_amount from bmwregistration r, invoice_master m where r.occupier_id = m.occupier_id and InvoiceDate between '$from_date' and '$to_date' and (r.gst_number IS NULL or r.gst_number='') order by InvoiceDate");
		$query=$this->db->query("select r.gst_number, r.occu_name,r.rate,invoice_type,InvoiceCode,InvoiceDate, InvoiceId as FinancialInvID,InvoiceCode as FinInvoice_Code, FromDate, ToDate,SubTotal,ExcessAmt,Transport,Interest as interest,GrandTotal,cgst_amount,sgst_amount,igst_amount, r.cust_code, cgst_percentage, sgst_percentage, igst_percentage,iscancelled,charges, 0 as covid_amount, coalesce(AssuWtAmount,0)as AssuWtAmount from bmwregistration r, invoice_master m where r.occupier_id = m.occupier_id and InvoiceDate between '$from_date' and '$to_date' and (r.gst_number IS NULL or r.gst_number='') order by InvoiceDate");

		return $query->result();
     }
	 function get_gstn_summary_b2c_records($from, $to) {

        $data['from']=$this->input->post('from');
        $data['to']=$this->input->post('to');
        $from_date = date('Y-m-d', strtotime($this -> input -> post('from')));
        $to_date = date('Y-m-d', strtotime($this -> input -> post('to')));

		if ($from_date >= '2025-09-22') {
			$tax_rate = 5.00;
		} else {
			$tax_rate = 12.00;
		}
// $query=$this->db->query("select COALESCE(cgst_percentage, 0) + COALESCE(sgst_percentage, 0) + COALESCE(igst_percentage, 0) AS sum_ApplicableTaxRate, SUM(COALESCE(cgst_amount,0) + COALESCE(sgst_amount,0) + COALESCE(igst_amount,0)) AS sum_TaxableValue,sum(SubTotal) as subtotal from bmwregistration r, invoice_master m where r.occupier_id = m.occupier_id and InvoiceDate between '$from_date' and '$to_date' AND (COALESCE(cgst_percentage, 0) + COALESCE(sgst_percentage, 0) + COALESCE(igst_percentage, 0)) = 12.00 and (r.gst_number IS NULL or r.gst_number='') order by InvoiceDate");
$query = $this->db->query(" select InvoiceDate, COALESCE(cgst_percentage, 0) + COALESCE(sgst_percentage, 0) + COALESCE(igst_percentage, 0) AS sum_ApplicableTaxRate, SUM(COALESCE(cgst_amount,0) + COALESCE(sgst_amount,0) + COALESCE(igst_amount,0)) AS sum_TaxableValue,sum(SubTotal) as subtotal from bmwregistration r, invoice_master m where r.occupier_id = m.occupier_id and InvoiceDate between '$from_date' and '$to_date' AND (COALESCE(cgst_percentage, 0) + COALESCE(sgst_percentage, 0) + COALESCE(igst_percentage, 0)) = $tax_rate and (r.gst_number IS NULL or r.gst_number='') order by InvoiceDate");
return $query->result();
     }

	 function get_gstn_summary_b2c_records1($from, $to) {

        $data['from']=$this->input->post('from');
        $data['to']=$this->input->post('to');
        $from_date = date('Y-m-d', strtotime($this -> input -> post('from')));
        $to_date = date('Y-m-d', strtotime($this -> input -> post('to')));
 $query=$this->db->query("select InvoiceDate,COALESCE(cgst_percentage, 0) + COALESCE(sgst_percentage, 0) + COALESCE(igst_percentage, 0) AS sum_ApplicableTaxRate, SUM(COALESCE(cgst_amount,0) + COALESCE(sgst_amount,0) + COALESCE(igst_amount,0)) AS sum_TaxableValue,sum(SubTotal) as subtotal from bmwregistration r, invoice_master m where r.occupier_id = m.occupier_id and InvoiceDate between '$from_date' and '$to_date' AND (COALESCE(cgst_percentage, 0) + COALESCE(sgst_percentage, 0) + COALESCE(igst_percentage, 0))= 0.00 and (r.gst_number IS NULL or r.gst_number='') order by InvoiceDate");
return $query->result();
     }
	 function get_gstn_summary_b2c_records2($from, $to) {

        $data['from']=$this->input->post('from');
        $data['to']=$this->input->post('to');
        $from_date = date('Y-m-d', strtotime($this -> input -> post('from')));
        $to_date = date('Y-m-d', strtotime($this -> input -> post('to')));
// echo "select InvoiceDate,COALESCE(cgst_percentage, 0) + COALESCE(sgst_percentage, 0) + COALESCE(igst_percentage, 0) AS sum_ApplicableTaxRate, SUM(COALESCE(cgst_amount,0) + COALESCE(sgst_amount,0) + COALESCE(igst_amount,0)) AS sum_TaxableValue,sum(SubTotal) as subtotal from bmwregistration r, invoice_master m where r.occupier_id = m.occupier_id and InvoiceDate between '$from_date' and '$to_date' AND (COALESCE(cgst_percentage, 0) + COALESCE(sgst_percentage, 0) + COALESCE(igst_percentage, 0)) = 18.00 and (r.gst_number IS NULL or r.gst_number='') order by InvoiceDate";
 $query=$this->db->query("select InvoiceDate,COALESCE(cgst_percentage, 0) + COALESCE(sgst_percentage, 0) + COALESCE(igst_percentage, 0) AS sum_ApplicableTaxRate, SUM(COALESCE(cgst_amount,0) + COALESCE(sgst_amount,0) + COALESCE(igst_amount,0)) AS sum_TaxableValue,sum(SubTotal) as subtotal from bmwregistration r, invoice_master m where r.occupier_id = m.occupier_id and InvoiceDate between '$from_date' and '$to_date' AND (COALESCE(cgst_percentage, 0) + COALESCE(sgst_percentage, 0) + COALESCE(igst_percentage, 0)) = 18.00 and (r.gst_number IS NULL or r.gst_number='') order by InvoiceDate");
return $query->result();
     }
	 function get_gstn_hsn_records($from, $to) {

        $data['from']=$this->input->post('from');
        $data['to']=$this->input->post('to');
        $from_date = date('Y-m-d', strtotime($this -> input -> post('from')));
        $to_date = date('Y-m-d', strtotime($this -> input -> post('to')));


		// $query=$this->db->query("select * from gst_master where type_of_item in(3,6,7,5,8,9) and effective_date < '$from_date' order by gst_percentage");
		// $query=$this->db->query("select one.* from (select * from gst_master where type_of_item in(3,6,7,5,8,9) and effective_date < '$from_date')as one join(select max(effective_date)as effective_date, gst_master_id from gst_master where type_of_item in(3,6,7,5,8,9) and effective_date < '$from_date' group by type_of_item)as two on (one.effective_date=two.effective_date) group by type_of_item;");
				
		$query = $this->db->query(" select one.* from (select * from gst_master where type_of_item in (3,6,7,5,8,9) and effective_date < '$from_date')as one 
		join(select type_of_item, max(effective_date) as effective_date,gst_master_id from gst_master where type_of_item in(3,6,7,5,8,9) and effective_date < '$from_date' group by type_of_item )as two on one.type_of_item = two.type_of_item and one.effective_date = two.effective_date order by one.gst_percentage asc; ");

        return $query->result();
     }

	

	 function get_bi_records($from, $to, $driver_id,$bi_received)
	 {
		 $from_date = date('Y-m-d', strtotime($from));
		 $to_date = date('Y-m-d', strtotime($to));
		 $occu_ward=$this->input->post('occu_ward');
		 $zone=$this->input->post('zone');
		 $mpcb_zone=$this->input->post('mpcb_zone');
		 $occu_area=$this->input->post('city');
		 $occu_location_id=$this->input->post('occu_location_id');
		 $divi=$this->input->post('division');
		 $category=$this->input->post('category');
		 $pending_days    = $this->input->post('pending_days');
		 $packing_dispatch=$this->input->post('packing_dispatch');
		 $pending_condition = "";  $packing_dispatch_con='';
	$driver_condition='';    $driver_condition='';
	$wardcondition=""; $zonecondition=""; $mpcbzonecondition=""; $citycondition=""; $loccondition=""; $divicondition=""; $categorycondition="";
	


	if ($pending_days != "" && is_numeric($pending_days)) {
		$pending_condition = " AND DATEDIFF(CURDATE(), driver_date) > $pending_days ";
	} else {
		$pending_condition = "";
	}
	
	if($driver_id!='')
		$driver_condition="and bi_driver=$driver_id";
	 if($bi_received!='')
		$bi_received_condition="and bi_received=$bi_received";
 
		if($category != "")
		$categorycondition="and b.occu_category='$category'";
   else
		$categorycondition="";
   if($occu_area != "")
	   $citycondition="and b.occu_area='$occu_area'";
   else
	   $citycondition="";
   if($zone != "")
	   $zonecondition="and b.zone='$zone'";
   else
	   $zonecondition="";
   if($mpcb_zone != "")
	   $mpcbzonecondition="and b.mpcb_zone='$mpcb_zone'";
   else
	   $mpcbzonecondition="";
   if($occu_ward != "")
		$wardcondition="and b.occu_ward = '$occu_ward'";
   else
	   $wardcondition="";
   if($occu_location_id != "")
	   $loccondition="and occu_location_id='$occu_location_id'";
   else
   $loccondition="";
		   if($divi != "" )
	   $divicondition="and b.occu_division = $divi";
   else
	   $divicondition="";

   			if($packing_dispatch != "")
		$packing_dispatch_con="where three.date_type ='$packing_dispatch'";
   else
		$packing_dispatch_con="";
	//    $query=$this->db->query("SELECT bsh.*, two.* FROM (select * from bag_sale_header where sale_date between '$from_date' and '$to_date' $driver_condition  $bi_received_condition $pending_condition and IsCancelled=0) AS bsh
	//     JOIN (select b.*,d.div_id from bmwregistration b,division_data_entity d where b.occu_division=d.div_id $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition) AS two ON bsh.occupier_id = two.occupier_id order by bsh.sale_date desc");		 
		
    //   $query=$this->db->query("select one.*, three.* from (SELECT bsh.*, two.* FROM (select invoice_id,invoice_finid,InvoiceNo,sale_date,occupier_id as occu_id,city_id,SubTotal,sale_vat_pecentage,sale_vat_amount,cgst_percentage,cgst_amount,sgst_percentage,sgst_amount,igst_percentage,igst_amount,sale_totalvalue,PaidAmt,ReceiptTo,remark as narration,IsCancelled,po_no,po_date,cheque_no,cheque_date,cash_date,collected_by,created_by,created_date,bi_date,bi_code,bi_received,bi_remark,bi_driver,driver_date from bag_sale_header where sale_date between '$from_date' and '$to_date' $driver_condition  $bi_received_condition 
    //     $pending_condition and IsCancelled=0) AS bsh JOIN (select b.*,d.div_id from bmwregistration b,division_data_entity d where b.occu_division=d.div_id $loccondition $wardcondition 
    //     $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition) AS two ON bsh.occu_id = two.occupier_id 
    //     order by bsh.sale_date desc) as one left join (select dispatch_id,InvoiceId,bi_driver as driver,inward_date,date_type,packing_date,dispatch_date,remark as Remark,bag_packing,bag_dispatch from bag_dispatch_details group by InvoiceId)as three on one.invoice_id=three.InvoiceId");

		if($packing_dispatch != "")
		{
      $query=$this->db->query("select one.*, three.* from (SELECT bsh.*, two.* FROM (select invoice_id,invoice_finid,InvoiceNo,sale_date,occupier_id as occu_id,city_id,SubTotal,sale_vat_pecentage,sale_vat_amount,cgst_percentage,cgst_amount,sgst_percentage,sgst_amount,igst_percentage,igst_amount,sale_totalvalue,PaidAmt,ReceiptTo,remark as narration,IsCancelled,po_no,po_date,cheque_no,cheque_date,cash_date,collected_by,created_by,created_date,bi_date,bi_code,bi_received,bi_remark,bi_driver,driver_date from bag_sale_header where sale_date between '$from_date' and '$to_date' $driver_condition  $bi_received_condition 
        $pending_condition and IsCancelled=0) AS bsh JOIN (select b.*,d.div_id from bmwregistration b,division_data_entity d where b.occu_division=d.div_id $loccondition $wardcondition 
        $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition) AS two ON bsh.occu_id = two.occupier_id 
        order by bsh.sale_date desc) as one left join (select dispatch_id,InvoiceId,bi_driver as driver,inward_date,date_type,packing_date,dispatch_date,remark as Remark,bag_packing,bag_dispatch from bag_dispatch_details )as three on one.invoice_id=three.InvoiceId $packing_dispatch_con");

		}else{
			      $query=$this->db->query("select one.*, three.* from (SELECT bsh.*, two.* FROM (select invoice_id,invoice_finid,InvoiceNo,sale_date,occupier_id as occu_id,city_id,SubTotal,sale_vat_pecentage,sale_vat_amount,cgst_percentage,cgst_amount,sgst_percentage,sgst_amount,igst_percentage,igst_amount,sale_totalvalue,PaidAmt,ReceiptTo,remark as narration,IsCancelled,po_no,po_date,cheque_no,cheque_date,cash_date,collected_by,created_by,created_date,bi_date,bi_code,bi_received,bi_remark,bi_driver,driver_date from bag_sale_header where sale_date between '$from_date' and '$to_date' $driver_condition  $bi_received_condition 
        $pending_condition and IsCancelled=0) AS bsh JOIN (select b.*,d.div_id from bmwregistration b,division_data_entity d where b.occu_division=d.div_id $loccondition $wardcondition 
        $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition) AS two ON bsh.occu_id = two.occupier_id 
        order by bsh.sale_date desc) as one left join (select dispatch_id,InvoiceId,bi_driver as driver,inward_date,date_type,packing_date,dispatch_date,remark as Remark,bag_packing,bag_dispatch from bag_dispatch_details group by InvoiceId)as three on one.invoice_id=three.InvoiceId");

 		}

		return $query->result();
 
	 }
 
	 function get_bs_records($from, $to, $driver_id,$bs_received)
	 {
		 $from_date = date('Y-m-d', strtotime($from));
		 $to_date = date('Y-m-d', strtotime($to));
		 $occu_ward=$this->input->post('occu_ward');
		 $zone=$this->input->post('zone');
		 $mpcb_zone=$this->input->post('mpcb_zone');
		 $occu_area=$this->input->post('city');
		 $occu_location_id=$this->input->post('occu_location_id');
		 $divi=$this->input->post('division');
		 $category=$this->input->post('category');
		 $pending_days    = $this->input->post('pending_days');
		 $pending_condition = "";
	$driver_condition='';    $driver_condition='';
	$wardcondition=""; $zonecondition=""; $mpcbzonecondition=""; $citycondition=""; $loccondition=""; $divicondition=""; $categorycondition="";
	
	if ($pending_days != "" && is_numeric($pending_days)) {
		$pending_condition = " AND DATEDIFF(CURDATE(), driver_date) > $pending_days ";
	} else {
		$pending_condition = "";
	}
	if($driver_id!='')
		$driver_condition="and bs_driver=$driver_id";
	 if($bs_received!='')
		$bs_received_condition="and bs_received=$bs_received";
 
		if($category != "")
		$categorycondition="and b.occu_category='$category'";
   else
		$categorycondition="";
   if($occu_area != "")
	   $citycondition="and b.occu_area='$occu_area'";
   else
	   $citycondition="";
   if($zone != "")
	   $zonecondition="and b.zone='$zone'";
   else
	   $zonecondition="";
   if($mpcb_zone != "")
	   $mpcbzonecondition="and b.mpcb_zone='$mpcb_zone'";
   else
	   $mpcbzonecondition="";
   if($occu_ward != "")
		$wardcondition="and b.occu_ward = '$occu_ward'";
   else
	   $wardcondition="";
   if($occu_location_id != "")
	   $loccondition="and occu_location_id='$occu_location_id'";
   else
   $loccondition="";
		   if($divi != "" )
	   $divicondition="and b.occu_division = $divi";
   else
	   $divicondition="";

	   $query=$this->db->query("SELECT biv.*, two.* FROM (select * from barcodeinvmaster where InvoiceDate between '$from_date' and '$to_date' $driver_condition  $bs_received_condition $pending_condition ) AS biv
	    JOIN (select b.*,d.div_id from bmwregistration b,division_data_entity d where b.occu_division=d.div_id $loccondition $wardcondition $mpcbzonecondition $zonecondition $citycondition $divicondition $categorycondition) AS two ON biv.occupier_id = two.occupier_id order by biv.InvoiceDate desc");		 
		 return $query->result();
 
	 }

	 function get_mpcb_bnh_records() {

		$divi=$this->input->post('division');
		$category=$this->input->post('category');
		$from=date('Y-m-d',strtotime($this->input->post('from')));
		$to=date('Y-m-d',strtotime($this->input->post('to')));
		$category_group=$this->input->post('category_group');
		$occu_ward=$this->input->post('occu_ward');
		$occu_location_id=$this->input->post('occu_location_id');
		$zone=$this->input->post('zone');
		$mpcb_zone=$this->input->post('mpcb_zone');
		$occu_area=$this->input->post('city');

		$divicondition="";
		$categorycondition="";
		$wardcondition=""; $loccondition="";$cat_group_condition="";
		
		

			if($category_group != "" )
			$cat_group_condition="and cd.master_cat_id=$category_group";
			else
			$cat_group_condition = "";

		if($divi != "" )
			$divicondition="and r.occu_division = $divi";
		else
			$divicondition="";

		if($category != "")
			 $categorycondition="and r.occu_category='$category'";
		else
			 $categorycondition="";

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

		if($occu_area != "")
			$citycondition="and r.occu_area='$occu_area'";
		else
			$citycondition="";
		


			// echo "select r.occu_registration,r.occu_name,r.cust_code,c.CustomerID,c.m_registration_no,c.m_date,c.m_fdate,c.m_valid_upto,c.m_beds,c.b_no,c.b_date,c.b_fdate,c.b_tdate,c.b_beds,c.CertificateDate from bmwregistration r, certificatehistory c,category_data_entity cd, division_data_entity d where r.occupier_id=c.CustomerID and r.occu_category=cd.cat_id and r.occu_division=d.div_id and c.CertificateDate  between '$from' and '$to'  $mpcbzonecondition $divicondition $categorycondition $zonecondition $wardcondition $loccondition $cat_group_condition $citycondition order by c.CertificateDate desc";
			$query=$this->db->query("select r.occu_registration,r.occu_name,r.cust_code,c.CustomerID,c.m_registration_no,c.m_date,c.m_fdate,c.m_valid_upto,c.m_beds,c.b_no,c.b_date,c.b_fdate,c.b_tdate,c.b_beds,c.CertificateDate from bmwregistration r, certificatehistory c,category_data_entity cd, division_data_entity d where r.occupier_id=c.CustomerID and r.occu_category=cd.cat_id and r.occu_division=d.div_id and c.CertificateDate  between '$from' and '$to'  $mpcbzonecondition $divicondition $categorycondition $zonecondition $wardcondition $loccondition $cat_group_condition $citycondition order by c.CertificateDate desc");

		
		// $query=$this->db->query("select CustomerID,m_registration_no,m_date,m_fdate,m_valid_upto,m_beds,b_no,b_date,b_fdate,b_tdate,b_beds,CertificateDate from certificatehistory order by CertificateDate desc;");
		return $query->result();
		
		}
		function get_schema_records() {
			$divi=$this->input->post('division');
			$category=$this->input->post('category');
			$from=date('Y-m-d',strtotime($this->input->post('from')));
			$to=date('Y-m-d',strtotime($this->input->post('to')));
			$category_group=$this->input->post('category_group');
			$occu_ward=$this->input->post('occu_ward');
			$occu_location_id=$this->input->post('occu_location_id');
			$zone=$this->input->post('zone');
			$mpcb_zone=$this->input->post('mpcb_zone');
			$occu_area=$this->input->post('city');
	
			$divicondition="";
			$categorycondition="";
			$wardcondition=""; $loccondition="";$cat_group_condition="";
			
			
	
				if($category_group != "" )
				$cat_group_condition="and c.master_cat_id='$category_group'";
				else
				$cat_group_condition = "";
	
			if($divi != "" )
				$divicondition="and occu_division = '$divi'";
			else
				$divicondition="";
	
			if($category != "")
				 $categorycondition="and occu_category='$category'";
			else
				 $categorycondition="";
	
			if($occu_ward != "")
				 $wardcondition="and d.occu_ward = '$occu_ward'";
				else
				$wardcondition="";
			if($occu_location_id != "")
				$loccondition="and occu_location_id='$occu_location_id'";
			else
			$loccondition="";
	
			if($zone != "")
				$zonecondition="and zone='$zone'";
			else
				$zonecondition="";
				if($mpcb_zone != "")
				$mpcbzonecondition="and mpcb_zone='$mpcb_zone'";
			else
				$mpcbzonecondition="";
	
			if($occu_area != "")
				$citycondition="and occu_area='$occu_area'";
			else
				$citycondition="";
			
	// echo "select * from (select occupier_id,occu_registration,occu_name,cust_code,occu_area,mpcb_zone,zone,occu_location_id,occu_category,occu_division from bmwregistration where occu_registration between '$from' and '$to' $divicondition $categorycondition $loccondition $zonecondition $mpcbzonecondition $citycondition)as r left join ( select * from occupier_div_cat_billing_details order by created_date desc ) as occ on r.occupier_id=occ.occupier_id left join ( select * from ( select monthly_charges,billing_bedwise,billing_schema_code,billing_schema_id,d.occu_ward,d.name,d.div_id,c.cat_id,c.category_name,c.master_cat_id,if(billing_bedwise='Y',bed_rate,monthly_charges)as bed_rate,transport, if(billing_freq='F','Yearly', if(billing_freq='M', 'monthly', if(billing_freq='Q', 'quarterly',if(billing_freq='H', 'Half Yr',''))))as billing_freq,billing_schema_trans_id AS schema_trans_id from billing_schema_view bs,division_data_entity d,category_data_entity c where bs.division_id=d.div_id and bs.category_id=c.cat_id $cat_group_condition $wardcondition) as one inner join(select max(billing_schema_trans_id) as billing_schema_trans_id from billing_schema_view group by billing_schema_code ) as two on(one.schema_trans_id=two.billing_schema_trans_id)) as schema_data ON occ.billing_schema_id = schema_data.billing_schema_id order by occ.created_date desc";
				$query=$this->db->query("select * from (select occupier_id,occu_registration,occu_name,cust_code,occu_area,mpcb_zone,zone,occu_location_id,occu_category,occu_division from bmwregistration where occu_registration between '$from' and '$to' $divicondition $categorycondition $loccondition $zonecondition $mpcbzonecondition $citycondition)as r left join ( select * from occupier_div_cat_billing_details order by created_date desc ) as occ on r.occupier_id=occ.occupier_id left join ( select * from ( select monthly_charges,billing_bedwise,billing_schema_code,billing_schema_id,d.occu_ward,d.name,d.div_id,c.cat_id,c.category_name,c.master_cat_id,if(billing_bedwise='Y',bed_rate,monthly_charges)as bed_rate,transport, if(billing_freq='F','Yearly', if(billing_freq='M', 'monthly', if(billing_freq='Q', 'quarterly',if(billing_freq='H', 'Half Yr',''))))as billing_freq,billing_schema_trans_id AS schema_trans_id from billing_schema_view bs,division_data_entity d,category_data_entity c where bs.division_id=d.div_id and bs.category_id=c.cat_id $cat_group_condition $wardcondition) as one inner join(select max(billing_schema_trans_id) as billing_schema_trans_id from billing_schema_view group by billing_schema_code ) as two on(one.schema_trans_id=two.billing_schema_trans_id)) as schema_data ON occ.billing_schema_id = schema_data.billing_schema_id order by occ.created_date desc");
					
			// $query=$this->db->query("select * from ( select * from occupier_div_cat_billing_details where occupier_id = '$id' order by created_date desc ) as occ 
			// left join ( select * from ( select monthly_charges,billing_bedwise,billing_schema_code,billing_schema_id,d.name,d.div_id,c.cat_id,c.category_name,if(billing_bedwise='Y',bed_rate,monthly_charges)as bed_rate,transport, if(billing_freq='F','Yearly', if(billing_freq='M', 'monthly', if(billing_freq='Q', 'quarterly',if(billing_freq='H', 'Half Yr',''))))as billing_freq,billing_schema_trans_id AS schema_trans_id from billing_schema_view bs,division_data_entity d,category_data_entity c where bs.division_id=d.div_id and bs.category_id=c.cat_id) as one inner join(select max(billing_schema_trans_id) as billing_schema_trans_id from billing_schema_view group by billing_schema_code ) as two on(one.schema_trans_id=two.billing_schema_trans_id)) as schema_data ON occ.billing_schema_id = schema_data.billing_schema_id  order by occ.created_date desc");
			return $query->result();
			
			}
		


	function update_regenerate_bar_flag($sno_id)
	{
		$query = $this->db->query("update direct_inward set regenerate_dup_barcode=1 where sno='$sno_id' and regenerate_dup_barcode=0 ");

		return true;
	}
/*******************************  End CI model  **************************************************/
}
?>


