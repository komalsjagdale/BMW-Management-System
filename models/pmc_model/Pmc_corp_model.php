<?php

class Pmc_corp_model extends CI_Model {


	function get_corp_records()
	{
		$this->db->order_by('corp_name','asc');
		$query = $this->db->get('corporation_data_entity');
		return $query->result();
	}

    function get_orders($id)
    {
        $this->db->where('corp_id',$id);
        $this->db->order_by('order_date','asc');
        $query = $this->db->get('Orders');
        return $query->result();
    }

	function add_corp_records()
	{
		$corp_name = $this->input->post('corp_name');
        $corp_addr = $this->input->post('corp_addr');
        $cont_person = $this->input->post('cont_person');
        $phone_number = $this->input->post('phone_number');
        $email = $this->input->post('email');

		$data = array(

			'corp_name' => $corp_name,
			'corp_address' => $corp_addr,
			'contact_person' => $cont_person,
			'email' => $email,
			'phone_number' => $phone_number,
		);
		$this->db->insert('corporation_data_entity', $data);
        $insert_id=$this->db->insert_id();



        $corp_details="corp_name:$corp_name | corp address: $corp_addr | contact person:$cont_person | email:$email | phone number:$phone_number";


		$user_se_id=$this->session->userdata('user_id');
		$session_id=$this->session->userdata('session_id');
		$ci = get_instance();
		$ci->load->helper('log');
	    add_record($user_se_id,$session_id,'corporation_data_entity,Orders','Corporation Details',"corporation details :".$corp_details,'Record Added ','');

        return $insert_id;
	}

    function update_corp_records()
    {
        $id = $this->input->post('corporation');
        $corp_name = $this->input->post('corp_name');
        $corp_addr = $this->input->post('corp_addr');
        $cont_person = $this->input->post('cont_person');
        $phone_number = $this->input->post('phone_number');
        $email = $this->input->post('email');



        $data = array(
            'corp_name' => $corp_name,
            'corp_address' => $corp_addr,
            'contact_person' => $cont_person,
            'email' => $email,
            'phone_number' => $phone_number,
        );
        $this->db->where('corp_id',$id);
        $res=$this->db->update('corporation_data_entity', $data);

        $corp_details="corp_name:$corp_name | corp address: $corp_addr | contact person:$cont_person | email:$email | phone number:$phone_number | order no:$order_no | order date:$order_date";
        if($res)
        {
        $user_se_id=$this->session->userdata('user_id');
        $session_id=$this->session->userdata('session_id');
        $ci = get_instance();
        $ci->load->helper('log');
        add_record($user_se_id,$session_id,'corporation_data_entity,Orders','Corporation Details',"corporation details :".$corp_details,'Records Updated ','');
        return true;
        }
        else {
        return false;
        }
    }


    function get_corp_details($id)
    {
        $query=$this->db->query("select corp_name,c.corp_id,contact_person,corp_address,email,phone_number from corporation_data_entity c where corp_id='$id';");
        return $query->result();
    }

    function get_order_details($id)
    {
        $query=$this->db->query("select order_no,order_date,o_id,corp_id from Orders o where o_id='$id';");
        return $query->result();
    }

	function delete_corp_records($id)
    {
        $query=$this->db->query("select corp_name,c.corp_id,contact_person,corp_address,email,phone_number from corporation_data_entity c where c.corp_id='$id';");
        $data['temp']=$query->result();
        foreach($data['temp'] as $r)
        {
            $cname=$r->corp_name;$contact_person=$r->contact_person;
            $corp_address=$r->corp_address;$email=$r->email;$phone_number=$r->phone_number;


        }
           $order_details="$cname | $contact_person | $corp_address | $email | $phone_number ";

        $query=$this->db->query("delete from corporation_data_entity where corp_id=$id;");

        if($query)
        {
            $user_se_id=$this->session->userdata('user_id');
            $session_id=$this->session->userdata('session_id');
            $ci = get_instance();
            $ci->load->helper('log');

            add_record($user_se_id,$session_id,'corporation_data_entity','Corporation Details',"Corporation details :".$order_details,'Records Deleted','');

            return true;
        }

        else {
            return false;
        }

}

    function add_order_records()
    {
        $corp_id = $this->input->post('corporation');
        $order_no = $this->input->post('order_no');
        $order_date = $this->input->post('order_date');

        $data = array(

            'order_no' => $order_no,
            'order_date' => $order_date,
            'corp_id' => $corp_id,

        );
        $this->db->insert('Orders', $data);

        $order_details="order no:$order_no | order date:$order_date | Corporation:$corp_id";

        $user_se_id=$this->session->userdata('user_id');
        $session_id=$this->session->userdata('session_id');
        $ci = get_instance();
        $ci->load->helper('log');
        add_record($user_se_id,$session_id,'Orders','Order Details',"Order details :".$order_details,'Records Added','');

    }

    function update_order_records()
    {
        $order_id = $this->input->post('orders');
        $order_no = $this->input->post('order_no');
        $order_date = $this->input->post('order_date');


        $data = array(

            'order_no' => $order_no,
            'order_date' => $order_date,
        );
        $this->db->where('o_id',$order_id);
        $this->db->update('Orders', $data);

        $order_details="order no:$order_no | order date:$order_date";

        $user_se_id=$this->session->userdata('user_id');
        $session_id=$this->session->userdata('session_id');
        $ci = get_instance();
        $ci->load->helper('log');
        add_record($user_se_id,$session_id,'Orders','Order Details',"Order details :".$order_details,'Records Updated','');
        return $order_id;
    }


	function delete_order_records($id)
    {
        $query=$this->db->query("select o_id,order_no,order_date,corp_id from Orders o where o_id='$id';");
        $data['temp']=$query->result();
        foreach($data['temp'] as $r)
        {
            $order_no=$r->order_no;$order_date=$r->order_date;$corp_id=$r->corp_id;

        }
           $order_details="$order_no | $order_date | $corp_id";


        $query=$this->db->query("delete from Orders where o_id=$id;");

        if($query)
        {
            $user_se_id=$this->session->userdata('user_id');
            $session_id=$this->session->userdata('session_id');
            $ci = get_instance();
            $ci->load->helper('log');

            add_record($user_se_id,$session_id,'Orders','Order Details',"Order details :".$order_details,'Records Deleted','');

            return true;
        }

        else {
            return false;
        }
}

    function get_unit_records()
    {
        $this->db->order_by('p_name','asc');
        $query = $this->db->get('plants_master');
        return $query->result();
    }

    function get_unit_details($id)
    {
    	$id=$this->uri->segment('4');
        $this->db->where('p_id',$id);
        $query = $this->db->get('plants_master');
        return $query->result();
    }

    function get_selected_corp_records($id)
    {
    	$id=$this->uri->segment('3');
        $query=$this->db->query(" er select one.corp_id,two.corp_id as c_id,one.corp_name,two.p_id from (select corp_id,corp_name from corporation_data_entity) as one
        left join (select p_id,corp_id from plants where p_id='$id') as two on(one.corp_id=two.corp_id)");
        return $query->result();
    }
    function add_units_records()
    {
        $unit_desc = $this->input->post('unit_desc');
        $mpcb_no = $this->input->post('mpcb_no');
        $mpcb_date = $this->input->post('mpcb_date');
        $mpcb_exdate = $this->input->post('mpcb_exdate');
        $corporations='';

        $data = array(

            'p_name' => $unit_desc,
            'mpcb_number' => $mpcb_no,
            'mpcb_date' => $mpcb_date,
            'mpcb_expirydate' => $mpcb_exdate

        );
        $this->db->insert('plants_master',$data);
        $insert_id=$this->db->insert_id();

        $data['rec']=$this->input->post('corporation');
        foreach ($data['rec'] as $key => $value) {
            $corporations .= $value . ',';
        $data = array(
            'p_id' =>$insert_id,
            'corp_id' => $value,
        );
        $this->db->insert('plants', $data);

        }
        $insert_id=$this->db->insert_id();
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,1,$page_name[1],'plant_master','color_id',$insert_id);		   
        return $flag;
		
		
        $user_se_id=$this->session->userdata('user_id');
        $session_id=$this->session->userdata('session_id');
        $ci = get_instance();
        $ci->load->helper('log');
        add_record($user_se_id,$session_id,'plant_master,plants','Units Descriptions',"unit details:$unit_desc | mpcb no: $mpcb_no | mpcb date: $mpcb_date | expiry date : $mpcb_exdate | corporation: $corporations ",'Record Added','');

        return $insert_id;
    }

    function update_unit_records()
    {
        $id = $this->input->post('plant_id');
        $unit_desc = $this->input->post('unit_desc');
        $mpcb_no = $this->input->post('mpcb_no');
        $mpcb_date = $this->input->post('mpcb_date');
        $mpcb_exdate = $this->input->post('mpcb_exdate');
        $corporations='';


        $data = array(

            'p_name' => $unit_desc,
            'mpcb_number' => $mpcb_no,
            'mpcb_date' => $mpcb_date,
            'mpcb_expirydate' => $mpcb_exdate

        );
        $this->db->where('p_id',$id);
        $res=$this->db->update('plants_master', $data);
        if($res)
        {
        $data['rec']=$this->input->post('corporation');
        $query=$this->db->query("delete from plants where p_id='$id';");
        foreach ($data['rec'] as $key => $value)
        {

        $corporations .= $value . ',';
        $data = array(
            'p_id' =>$id,
            'corp_id' => $value,
        );
        $this->db->insert('plants', $data);

        }

        $user_se_id=$this->session->userdata('user_id');
        $session_id=$this->session->userdata('session_id');
        $ci = get_instance();
        $ci->load->helper('log');
        add_record($user_se_id,$session_id,'plant_master,plants','Units Descriptions',"unit details:$unit_desc | mpcb no: $mpcb_no | mpcb date: $mpcb_date | expiry date : $mpcb_exdate | corporation: $corporations ",'Record Updated','');
        return true;
        }
        else {
            return false;
        }
      }

    function delete_plants_records($id)
    {
        $corp_id='';
        $query=$this->db->query("select p_name,mpcb_number,mpcb_date,mpcb_expirydate,p.corp_id from plants_master pm, plants p where p.p_id=pm.p_id and p.p_id='$id' group by corp_id;");
        $data['temp']=$query->result();
        foreach($data['temp'] as $r)
        {
            $p_name=$r->p_name;$mpcb_no=$r->mpcb_number;
            $mpcb_date=$r->mpcb_date;$expiry_date=$r->mpcb_expirydate;
            $corp_id .= $r->corp_id . ',';

        }
           $unit_details="$p_name | $mpcb_no | $mpcb_date | $expiry_date | $corp_id";


        $query=$this->db->query("delete from plants where p_id=$id;");
        $query1=$this->db->query("delete from plants_master where p_id=$id;");

        if($query && $query1)
        {
            $user_se_id=$this->session->userdata('user_id');
            $session_id=$this->session->userdata('session_id');
            $ci = get_instance();
            $ci->load->helper('log');

            add_record($user_se_id,$session_id,'plants,plants_master','Units Descriptions',"Unit details :".$unit_details,'Records Deleted','');

            return true;
        }

        else {
            return false;
        }
        }

        function get_company_location_records()
        {
                $this->db->order_by('loc_name','asc');
                $query = $this->db->get('company_location');
                return $query->result();
        }

        function get_company_location_details($id)
        {
        	    $id=$this->uri->segment('3');
                $this->db->where('loc_id',$id);
                $query = $this->db->get('company_location');
                return $query->result();
         }

        function add_comp_location_records()
        {
        $loc_name = $this->input->post('loc_name');
        $head_office = $this->input->post('head_office');
        $unit_id = $this->input->post('unit_id');
        $address = $this->input->post('address');
        $cont_person = $this->input->post('contact_person');
        $phone_number = $this->input->post('phone_no');
        $email = $this->input->post('email');
        $mobile_no = $this->input->post('moblie_no');

        if($head_office=='Yes')
            $unit_cond=Null;
        else
            $unit_cond=$unit_id;

        $data = array(
            'ishead_office' => $head_office,
            'loc_name' => $loc_name,
            'address' => $address,
            'contact_person' => $cont_person,
            'email' =>$email,
            'mobile'=>$mobile_no,
            'phone_number' => $phone_number,
            'p_id'=>$unit_cond
        );
        $this->db->insert('company_location', $data);
        $insert_id=$this->db->insert_id();

		$insert_id=$this->db->insert_id();
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,1,$page_name[1],'company_location','loc_id',$insert_id);		   
        return $insert_id;
    }

    function update_comp_location_records()
        {
        $id = $this->input->post('loc_id');
        $loc_name = $this->input->post('loc_name');
        $head_office = $this->input->post('head_office');
        $unit_id = $this->input->post('unit_id');
        $address = $this->input->post('address');
        $cont_person = $this->input->post('contact_person');
        $phone_number = $this->input->post('phone_no');
        $email = $this->input->post('email');
        $mobile_no = $this->input->post('moblie_no');

        if($head_office=='Yes')
            $unit_cond=Null;
        else
            $unit_cond=$unit_id;

        $data = array(
            'ishead_office' => $head_office,
            'loc_name' => $loc_name,
            'address' => $address,
            'contact_person' => $cont_person,
            'email' =>$email,
            'mobile'=>$mobile_no,
            'phone_number' => $phone_number,
            'p_id'=>$unit_cond
        );
        $this->db->where('loc_id',$id);
        $this->db->update('company_location', $data);
		echo $id;
		exit;

        if($id)
        {
      //  $company_details="company location:$loc_name | Head Office: $head_office | address: $address | contact person:$cont_person | email:$email | phone number:$phone_number | mobile:$mobile_no ";
        
        $insert_id=$this->db->insert_id();
		$uid = $this->session->userdata('user_id');		
		$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
		$ci = get_instance();
		$ci->load->helper('log');
		$log_msg=add_log_entry($uid,2,$page_name[1],'company_location','loc_id',$id);		   
        
        return 1;
        }
        else {
        return 0;
        }
    }

        function delete_company_locations_records($id)
    {
        $query=$this->db->query("select * from company_location where loc_id='$id';");
        $data['temp']=$query->result();
        foreach($data['temp'] as $r)
        {
            $loc_name=$r->loc_name;$head_office=$r->ishead_office;$address=$r->address;
            $contact_person=$r->contact_person;$phone_number=$r->phone_number;$mobile=$r->mobile;
            $email=$r->email;$plant_id=$r->p_id;

        }
        //   $company_details="$loc_name | $head_office | $address | $contact_person | $phone_number | $mobile | $email | $plant_id";


        $query=$this->db->query("delete from company_location where loc_id=$id;");

        if($query)
        {
        	
			$uid = $this->session->userdata('user_id');		
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($uid,3,$page_name[1],'company_location','loc_id',$id);
			
             return true;
        }

        else {
            return false;
        }
}
}