<?php

class pmc_beds extends CI_Model
{

    function get_pmc_bed_records($from)
    {

        $category = $this->input->post('category_id');
        $divi = $this->input->post('division_id');
        $zone_id = $this->input->post('zone_id');
        $city_id = $this->input->post('city_id');
        $category_group = $this->input->post('category_group');
        $mpcb_zone = $this->input->post('mpcb_zone');
        $occu_ward = $this->input->post('occu_ward');
        $city = $this->input->post('occu_location_id');
        $undertaking = $this->input->post('undertaking');

        $divicondition = "";$wardcondition = "";$undertakingcondition = "";$cat_group_condition = "";
        $area_condition = "";$mpcbzonecondition = "";$city_con = "";$zonecondition = '';$categorycond = "";

        if ($divi != "")
            $divicondition = "and r.occu_division = $divi";
        else
            $divicondition = "";

        if ($zone_id != "")
            $zonecondition = "and r.zone='$zone_id'";
        else
            $zonecondition = "";

        if ($city_id != '')
            $area_condition = "and r.occu_area='$city_id'";
        else
            $area_condition = "";

        if ($city != '')
            $city_con = "and r.occu_location_id='$city'";
        else
            $city_con = "";

        if ($mpcb_zone != "")
            $mpcbzonecondition = "and r.mpcb_zone='$mpcb_zone'";
        else
            $mpcbzonecondition = "";

        if ($occu_ward != "")
            $wardcondition = "and d.occu_ward = '$occu_ward'";
        else
            $wardcondition = "";

        if ($undertaking != "")
            $undertakingcondition = "and ed.undertaking='$undertaking'";
        else
            $undertakingcondition = "";

        if ($category_group != "")
            $cat_group_condition = "and c.master_cat_id=$category_group";
        else
            $cat_group_condition = "";

        if ($category != "")
            $categorycond = "and r.occu_category='$category'";
        else
            $categorycond = "";


        // $query = $this->db->query("select count(*) hosp_count,sum(beds_count) as total_beds,SUM(IF(beds_count <=10,beds_count,0)) AS onebcount,sum(if(beds_count>0 && beds_count <=10,1,0)) as onecount,SUM(IF((beds_count>10 && beds_count<=50),beds_count,0)) AS twobcount,sum((beds_count>10&& beds_count<=50)) as twocount,SUM(IF(beds_count>50&& beds_count <=100, beds_count,0)) AS threebcount,sum(beds_count> 50 && beds_count <=100 ) as threecount,SUM(IF(beds_count >100,beds_count,0)) AS fourbcount,sum(beds_count>100) as fourcount,sum(is_closed='YES') as closed_count,sum(is_closed='NO') as open_count
        //     from bmwregistration r where occu_registration <='$from' and r.is_closed='NO' and beds_count >0  $categorycond ");

        $query = $this->db->query("select count(*) hosp_count,sum(beds_count) as total_beds,SUM(IF(beds_count <=10,beds_count,0)) AS onebcount,sum(if(beds_count>0 && beds_count <=10,1,0)) as onecount,SUM(IF((beds_count>10 && beds_count<=50),beds_count,0)) AS twobcount,sum((beds_count>10&& beds_count<=50)) as twocount,SUM(IF(beds_count>50&& beds_count <=100, beds_count,0)) AS threebcount,sum(beds_count> 50 && beds_count <=100 ) as threecount,SUM(IF(beds_count >100,beds_count,0)) AS fourbcount,sum(beds_count>100) as fourcount,sum(is_closed='YES') as closed_count,sum(is_closed='NO') as open_count from bmwregistration r, division_data_entity d, occupier_extra_details ed,category_data_entity c where r.occu_division=d.div_id and r.occupier_id=ed.occupier_id and r.occu_category=c.cat_id and occu_registration <='$from' and r.is_closed='NO' and beds_count >0 
        $zonecondition $city_con $area_condition $mpcbzonecondition $divicondition $wardcondition $undertakingcondition $cat_group_condition $categorycond ");

        return $query->result();
    }

    function get_pmc_beds_details_records($from)
    {
        $category = $this->input->post('category_id');
        $divi = $this->input->post('division_id');
        $zone_id = $this->input->post('zone_id');
        $city_id = $this->input->post('city_id');
        $category_group = $this->input->post('category_group');
        $mpcb_zone = $this->input->post('mpcb_zone');
        $occu_ward = $this->input->post('occu_ward');
        $city = $this->input->post('occu_location_id');
        $undertaking = $this->input->post('undertaking');

        $divicondition = "";$wardcondition = "";$undertakingcondition = "";$cat_group_condition = "";
        $area_condition = "";$mpcbzonecondition = "";$city_con = "";$zonecondition = '';$categorycond = "";

        if ($divi != "")
            $divicondition = "and r.occu_division = $divi";
        else
            $divicondition = "";

        if ($zone_id != "")
            $zonecondition = "and r.zone='$zone_id'";
        else
            $zonecondition = "";

        if ($city_id != '')
            $area_condition = "and r.occu_area='$city_id'";
        else
            $area_condition = "";

        if ($city != '')
            $city_con = "and r.occu_location_id='$city'";
        else
            $city_con = "";

        if ($mpcb_zone != "")
            $mpcbzonecondition = "and r.mpcb_zone='$mpcb_zone'";
        else
            $mpcbzonecondition = "";

        if ($occu_ward != "")
            $wardcondition = "and d.occu_ward = '$occu_ward'";
        else
            $wardcondition = "";

        if ($undertaking != "")
            $undertakingcondition = "and ed.undertaking='$undertaking'";
        else
            $undertakingcondition = "";

        if ($category_group != "")
            $cat_group_condition = "and c.master_cat_id=$category_group";
        else
            $cat_group_condition = "";

        if ($category != "")
            $categorycond = "and r.occu_category='$category'";
        else
            $categorycond = "";

        $query = $this->db->query("select * from area_data_entity");
        $area_id = $query->result();

        $total_conditions = "";

        $bedcnt = 0;
        $cnt = 0;

        foreach ($area_id as $r):
            $c = $r->area_id;
            $total_conditions = $total_conditions . '' . "SUM(IF((occu_area =$c),beds_count,0)) AS pbeds_count$c,sum(if((occu_area=$c),1,0)) as pcount$c,";
            $cnt++;
        endforeach;


        $query1 = $this->db->query("select r.occu_category, 3 as cnt,category_name,count(*) hosp_count,sum(is_closed=1) as closed_count,sum(is_closed=0) as open_count,SUM(IF((occu_area =4),beds_count,0)) AS pbeds_count4,sum(if((occu_area=4),1,0)) as pcount4,SUM(IF((occu_area =5),beds_count,0)) AS pbeds_count5,sum(if((occu_area=5),1,0)) as pcount5,SUM(IF((occu_area =6),beds_count,0)) AS pbeds_count6,sum(if((occu_area=6),1,0)) as pcount6, sum(beds_count) as tbeds_count,count(*) as tcount from bmwregistration r,category_data_entity c, division_data_entity d, occupier_extra_details ed where r.occu_category=c.cat_id and r.occu_division=d.div_id and r.occupier_id=ed.occupier_id and r.occu_registration <='$from' 
        $zonecondition $city_con $area_condition $mpcbzonecondition $divicondition $wardcondition $undertakingcondition $cat_group_condition $categorycond group by r.occu_category");
        
        // $query1 = $this->db->query("select r.occu_category, $cnt as cnt,category_name,count(*) hosp_count,sum(is_closed=1) as closed_count,sum(is_closed=0) as open_count,$total_conditions sum(beds_count) as tbeds_count,count(*) as tcount from bmwregistration r,category_data_entity c where r.occu_category=c.cat_id and r.occu_registration <='$from' $categorycond group by r.occu_category;");
       
       //old     //$query=$this->db->query("select category_name,count(*) hosp_count,sum(is_closed=1) as closed_count,sum(is_closed=0) as open_count,SUM(IF((occu_area =1),beds_count,0)) AS pbeds_count,sum(if((occu_area=1),1,0)) as pcount,SUM(IF((occu_area =2),beds_count,0)) AS obeds_count,sum(if(occu_area=2,1,0)) as ocount,SUM(IF((occu_area =3),beds_count,0)) AS cbeds_count,sum(if(occu_area=3,1,0)) as ccount,SUM(IF((occu_area =4),beds_count,0)) AS gbeds_count,sum(if((occu_area=4),1,0)) as gcount,sum(beds_count) as tbeds_count,count(*) as tcount from bmwregistration r,category_data_entity c where r.occu_category=c.cat_id and r.occu_registration <='$from' $categorycond group by r.occu_category;");
        return $query1->result();
    }


    function get_pmc_beds_details_total_records($from)
    {
        $category = $this->input->post('category_id');


        if ($category == '') {
            $categorycond = "";
        } else {
            $categorycond = " and r.occu_category='$category'";
        }

        $query = $this->db->query("select * from area_data_entity");
        $area_id = $query->result();

        $total_conditions = "";

        $bedcnt = 0;
        $cnt = 0;

        foreach ($area_id as $r):
            $c = $r->area_id;
            $total_conditions = $total_conditions . '' . "SUM(IF((occu_area =$c),beds_count,0)) AS pbeds_count$c,sum(if((occu_area=$c),1,0)) as pcount$c,";
            $cnt++;
        endforeach;


        $query1 = $this->db->query("select $cnt as cnt,category_name,count(*) hosp_count,sum(is_closed=1) as closed_count,sum(is_closed=0) as open_count,$total_conditions sum(beds_count) as tbeds_count,count(*) as tcount from bmwregistration r,category_data_entity c where r.occu_category=c.cat_id and r.occu_registration <='$from' $categorycond ;");
        //$query=$this->db->query("select category_name,count(*) hosp_count,sum(is_closed=1) as closed_count,sum(is_closed=0) as open_count,SUM(IF((occu_area =1),beds_count,0)) AS pbeds_count,sum(if((occu_area=1),1,0)) as pcount,SUM(IF((occu_area =2),beds_count,0)) AS obeds_count,sum(if(occu_area=2,1,0)) as ocount,SUM(IF((occu_area =3),beds_count,0)) AS cbeds_count,sum(if(occu_area=3,1,0)) as ccount,SUM(IF((occu_area =4),beds_count,0)) AS gbeds_count,sum(if((occu_area=4),1,0)) as gcount,sum(beds_count) as tbeds_count,count(*) as tcount from bmwregistration r,category_data_entity c where r.occu_category=c.cat_id and r.occu_registration <='$from' $categorycond group by r.occu_category;");
        return $query1->result();
    }

    function total_pmc_beds_details_records($from)
    {
        $category = $this->input->post('category_id');

        if ($category == '') {
            $categorycond = "";
        } else {
            $categorycond = " and r.occu_category='$category'";
        }

        $query = $this->db->query("select sum(beds_count) as tbeds_count,count(*) as tcount from bmwregistration r,category_data_entity c where r.occu_category=c.cat_id and r.occu_registration <='$from' $categorycond ");
        //$query=$this->db->query("select category_name,count(*) hosp_count,sum(is_closed=1) as closed_count,sum(is_closed=0) as open_count,SUM(IF((occu_area =1),beds_count,0)) AS pbeds_count,sum(if((occu_area=1),1,0)) as pcount,SUM(IF((occu_area =2),beds_count,0)) AS obeds_count,sum(if(occu_area=2,1,0)) as ocount,SUM(IF((occu_area =3),beds_count,0)) AS cbeds_count,sum(if(occu_area=3,1,0)) as ccount,SUM(IF((occu_area =4),beds_count,0)) AS gbeds_count,sum(if((occu_area=4),1,0)) as gcount,sum(beds_count) as tbeds_count,count(*) as tcount from bmwregistration r,category_data_entity c where r.occu_category=c.cat_id and r.occu_registration <='$from' $categorycond group by r.occu_category;");
        return $query->result();
    }

    function get_pmc_occupier_bed_details()
    {
        $query1 = $this->db->query("select * from area_data_entity");
        $area_id = $query1->result();

        $total_conditions = "";

        $bedcnt = 0;
        $cnt = 0;

        foreach ($area_id as $r):
            $c = $r->area_id;
            $total_conditions = $total_conditions . '' . "sum(occu_area=$c) as pcount$c,SUM(IF(occu_area =$c,beds_count,0)) AS pbeds_count$c,";
            $cnt++;
        endforeach;

        $query = $this->db->query("select $cnt as cnt, $total_conditions sum(beds_count) as tbeds_count,count(*) as tcount from bmwregistration where beds_count>0 and is_closed='0'");
        // $query=$CI->db->query("select SUM(IF(occu_area =1,beds_count,0)) AS pbeds_count,sum(occu_area=1) as pcount,SUM(IF(occu_area =2,beds_count,0)) AS obeds_count,sum(occu_area=2) as ocount,SUM(IF(occu_area =3,beds_count,0)) AS cbeds_count,sum(occu_area=3) as ccount,SUM(IF(occu_area =4,beds_count,0)) AS gbeds_count,sum(occu_area=4) as gcount,SUM(IF(occu_area =5,beds_count,0)) AS otbeds_count,sum(occu_area=5) as otcount,sum(beds_count) as tbeds_count,count(*) as tcount from bmwregistration where cust_code like '%NH00%' $bedcond $closecond ;");

        return $query->result();
    }

    function get_dis_pmc_occupier_bed_details()
    {
        $query1 = $this->db->query("select * from area_data_entity");
        $area_id = $query1->result();

        $total_conditions = "";

        $bedcnt = 0;
        $cnt = 0;

        foreach ($area_id as $r):
            $c = $r->area_id;
            $total_conditions = $total_conditions . '' . "sum(occu_area=$c) as pcount$c,SUM(IF(occu_area =$c,beds_count,0)) AS pbeds_count$c,";
            $cnt++;
        endforeach;

        $query = $this->db->query("select $cnt as cnt, $total_conditions sum(beds_count) as tbeds_count,count(*) as tcount from bmwregistration where cust_code like '%NH%' and is_closed='1'");
        // $query=$CI->db->query("select SUM(IF(occu_area =1,beds_count,0)) AS pbeds_count,sum(occu_area=1) as pcount,SUM(IF(occu_area =2,beds_count,0)) AS obeds_count,sum(occu_area=2) as ocount,SUM(IF(occu_area =3,beds_count,0)) AS cbeds_count,sum(occu_area=3) as ccount,SUM(IF(occu_area =4,beds_count,0)) AS gbeds_count,sum(occu_area=4) as gcount,SUM(IF(occu_area =5,beds_count,0)) AS otbeds_count,sum(occu_area=5) as otcount,sum(beds_count) as tbeds_count,count(*) as tcount from bmwregistration where cust_code like '%NH00%' $bedcond $closecond ;");

        return $query->result();
    }
}
