<?php
class Ajax_validation extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->is_logged_in();
    }

    function is_logged_in()
    {
        $is_logged_in = $this->session->userdata('is_logged_in');
        if (!isset($is_logged_in) || $is_logged_in != true) {
            echo 'You don\'t have permission to access this page. <a href="../login">Login</a>';
            die();
        }
    }
    function check_category_group_exist()
    {
        $this->load->model('admin/ajax_validation_model');
        $user_count = $this->ajax_validation_model->get_category_group_exist();
        echo json_encode($user_count);
    }



    function check_schema_exist()
    {
        $this->load->model('ajax/ajax_validation_model');
        $user_count = $this->ajax_validation_model->get_schema_exist();
        echo json_encode($user_count);
    }

    function check_division_exist()
    {
        $this->load->model('admin/ajax_validation_model');
        $user_count = $this->ajax_validation_model->get_division_exist();
        echo json_encode($user_count);
    }

    function check_village_exist()
    {
        $this->load->model('admin/ajax_validation_model');
        $user_count = $this->ajax_validation_model->get_village_exist();
        echo json_encode($user_count);
    }

    function check_bag_exist()
    {
        $this->load->model('admin/ajax_validation_model');
        $user_count = $this->ajax_validation_model->get_bag_exist();
        echo json_encode($user_count);
    }

    function check_facility_exist()
    {
        $this->load->model('admin/ajax_validation_model');
        $user_count = $this->ajax_validation_model->get_facility_exist();
        echo json_encode($user_count);
    }

    function check_route_no_exist()
    {
        $this->load->model('admin/ajax_validation_model');
        $user_count = $this->ajax_validation_model->get_route_no_exist();
        echo json_encode($user_count);
    }

    function check_account_name_exist()
    {
        $this->load->model('admin/ajax_validation_model');
        $count = $this->ajax_validation_model->get_account_name_exist();
        echo json_encode($count);
    }

    function check_waste_category_exist()
    {
        $this->load->model('admin/ajax_validation_model');
        $user_count = $this->ajax_validation_model->get_waste_category_exist();
        echo json_encode($user_count);
    }

    function check_corporation_exist()
    {
        $this->load->model('admin/ajax_validation_model');
        $user_count = $this->ajax_validation_model->get_corporation_exist();
        echo json_encode($user_count);
    }

    function check_order_exist()
    {
        $this->load->model('admin/ajax_validation_model');
        $user_count = $this->ajax_validation_model->get_order_exist();
        echo json_encode($user_count);
    }

    function check_unit_exist()
    {
        $this->load->model('admin/ajax_validation_model');
        $user_count = $this->ajax_validation_model->get_unit_exist();
        echo json_encode($user_count);
    }

    function check_company_location_exist()
    {
        $this->load->model('admin/ajax_validation_model');
        $user_count = $this->ajax_validation_model->get_company_locations_exist();
        echo json_encode($user_count);
    }

    function check_barcode_sticker_color_exists()
    {
        $this->load->model('admin/ajax_validation_model');
        $color_count = $this->ajax_validation_model->get_barcode_sticker_color_exists();
        echo json_encode($color_count);
    }


    function get_schema_exist()
    {
        $this->load->model('ajax/Ajax_model');
        $user_count = $this->Ajax_model->get_schema_exist();
        echo json_encode($user_count);
    }

    // barcode_invoice
    function get_bag_price()
    {
        $this->load->model('ajax/Ajax_model');
        $data['bag_records'] = $this->Ajax_model->get_barcode_bag_price();
        foreach ($data['bag_records'] as $row) {
            $bag_value = $row->bag_value;
            $bag_color = $row->color;
            $bag_color_id = $row->color_id;
            $bag_capacity = $row->bag_capacity;
            $bag_size = $row->size_no;
            $barcode_applicable = $row->barcode_applicable;
        }
        $value = array('bag_value' => $bag_value, 'bag_color' => $bag_color, 'bag_color_id' => $bag_color_id, 'bag_capacity' => $bag_capacity, 'bag_size' => $bag_size, 'barcode_applicable' => $barcode_applicable);
        echo json_encode($value);
    }

    // bag_invoice
    function get_bag_invoice_details()
    {
        $this->load->model('ajax/Ajax_model');
        $data['bag_records'] = $this->Ajax_model->get_barcode_bag_price();
        foreach ($data['bag_records'] as $row) {
            $bag_value = $row->bag_value;
            $bag_color = $row->color;
            $bag_color_id = $row->color_id;
            $bag_capacity = $row->bag_capacity;
            $bag_size = $row->size_no;
            $barcode_applicable = $row->barcode_applicable;
            $unitPerKg = $row->bag_packetsize;
            $cgst_percent = $row->cgst_percent;
            $sgst_percent = $row->sgst_percent;
            $igst_percent = $row->igst_percent;
            $total_gst_percent = $row->total_gst_percent;
            $hsn_code = $row->hsn_code;
        }
        $value = array(
            'bag_value' => $bag_value,
            'bag_color' => $bag_color,
            'bag_color_id' => $bag_color_id,
            'bag_capacity' => $bag_capacity,
            'bag_size' => $bag_size,
            'barcode_applicable' => $barcode_applicable,
            'unitPerKg' => $unitPerKg,
            'total_gst_percent' => $total_gst_percent,
            'cgst_percent' => $cgst_percent,
            'sgst_percent' => $sgst_percent,
            'igst_percent' => $igst_percent,
            'hsn_code' => $hsn_code
        );
        echo json_encode($value);
    }

    // bag_invoice
    function get_bag_occupier()
    {
        $this->load->model('ajax/Ajax_model');
        $data['occu_record'] = $this->Ajax_model->get_occupier_details();
        /*foreach ($data['occu_record'] as $row) {
            $occupier_id = $row->occupier_id;
            $value = $row->value;
        }
        $res=array('occupier_id'=>$occupier_id,'value'=>$value);
        echo json_encode($res);
		*/
        $this->load->view('ajax/occu_details', $data);
    }


    function get_billing_schema()
    {
        $this->load->model('ajax/Ajax_model');
        $data['schema_record'] = $this->Ajax_model->get_billing_schema_details();
        if (!empty($data['schema_record']))
            $this->load->view('ajax/billing_schema_details', $data);
        else
            echo 0;
    }



    function get_bs_tool_tip()
    {
        $this->load->model('ajax/Ajax_model');
        $data['bsrecord'] = $this->Ajax_model->get_bs_tool_tip();
        foreach ($data['bsrecord'] as $row) {
            $billing_bedwise = $row->billing_bedwise;
            $bed_rate = $row->bed_rate;
            $billing_freq = $row->billing_freq;
        }
        $value = array('billing_bedwise' => $billing_bedwise, 'bed_rate' => $bed_rate, 'billing_freq' => $billing_freq);
        echo json_encode($value);
    }


    function get_datetime()
    {
        $this->load->model('ajax/Ajax_model');
        $a = $this->Ajax_model->get_datetime();
        echo $a;
    }

    function get_bag_rate()
    {
        $this->load->model('ajax/Ajax_model');
        $rate = $this->Ajax_model->get_bag_rate();
        echo $rate;
    }

    function get_bag_capacity()
    {
        $this->load->model('ajax/Ajax_model');
        $capacity = $this->Ajax_model->get_bag_capacity();
        echo $capacity;
    }

    function get_occu_invoice()
    {
        $this->load->model('ajax/Ajax_model');
        $data['invoice_record'] = $this->Ajax_model->get_invoice_details();
        $this->load->view('ajax/occu_invoice_details', $data);
    }

    function check_hsn_code()
    {
        $this->load->model('ajax/Ajax_model');
        $hsn_code = $this->Ajax_model->check_hsn_code();
        echo $hsn_code;
    }

    function check_rto_reg()
    {
        $this->load->model('ajax/Ajax_model');
        $reg_no = $this->Ajax_model->check_rto_reg();
        echo $reg_no;
    }

    function check_licence_no()
    {
        $this->load->model('ajax/Ajax_model');
        $lic_no = $this->Ajax_model->check_licence_no();
        echo $lic_no;
    }

    function get_parent_details()
    {
        $this->load->model('ajax/Ajax_model');
        $data['parent_records'] = $this->Ajax_model->get_parent_records();
        foreach ($data['parent_records'] as $row) {
            $cust_code = $row->cust_code;
            $reg_till_date = $row->reg_till_date;
            $cust_no = $row->cust_no;
            $occu_regi_date = $row->occu_registration;
        }
        $value = array('cust_code' => $cust_code, 'reg_till_date' => $reg_till_date, 'cust_no' => $cust_no, 'occu_registration' => $occu_regi_date);
        echo json_encode($value);
    }
    /*
    function get_driver_age() {
        $this->load->model('ajax/Ajax_model');
        $today_date = $this->Ajax_model->get_driver_age();
        echo $today_date;
    }
    */
    function get_is_bedded()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->get_is_bedded();
        echo $res;
    }

    function get_is_bedded_occupier()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->get_is_bedded_occupier();
        echo $res;
    }

    function delete_bags()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->delete_bags();
        echo $res;
    }

    function get_color()
    {
        $this->load->model('ajax/Ajax_model');
        $data['color_record'] = $this->Ajax_model->get_color();
        $this->load->view('ajax/color_details', $data);
    }

    function delete_item_details()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->delete_item_details();
        echo $res;
    }

    function delete_record2()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->delete_record2();
        echo $res;
    }

    function delete_direct_expence()
    {
        $id = $this->input->post('post_id');
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->delete_direct_expence($id);
        echo $res;
    }

    function delete_scanning_machine()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->delete_scanning_machine();
        echo $res;
    }

    function delete_material_desc()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->delete_material_desc();
        echo $res;
    }

    function delete_time()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->delete_time();
        echo $res;
    }


    function delete_facility()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->delete_facility();
        echo $res;
    }

    function delete_outward_plant()
    {

        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->delete_outward_plant();
        echo $res;
    }

    function get_max_min_beds()
    {
        $this->load->model('ajax/Ajax_model');
        $data['bed_records'] = $this->Ajax_model->get_bed_records();
        foreach ($data['bed_records'] as $row) {
            $min_beds = $row->min_beds;
            $max_beds = $row->max_beds;
        }
        $value = array('min_beds' => $min_beds, 'max_beds' => $max_beds);
        echo json_encode($value);
    }

    function get_challan_no()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->get_challan_no();
        echo $res;
    }

    function get_po_no()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->get_po_no();
        echo $res;
    }

    function check_expiry_date()
    {
        $date = date('Y-m-d', strtotime($this->input->post('date')));
        $from_date = date('Y-m-d', strtotime($this->input->post('from')));
        $to_date = date('Y-m-d', strtotime($this->input->post('to')));
        if ($date < $from_date)
            echo 1;
        else if ($date > $to_date)
            echo 2;
        else
            echo 0;
    }

    function get_driver_age()
    {
        $today_date = date('Y-m-d');
        $dob_date = date('Y-m-d', strtotime($this->input->post('driver_dob')));

        $date1 = date_create($today_date);
        $date2 = date_create($dob_date);

        $diff = date_diff($date1, $date2);
        $y = $diff->format("%y");
        $m = $diff->format("%m");
        $d = $diff->format("%d");

        if ($y >= 18 && $m >= 0 && $d >= 0) {
            echo 1;
        } else if ($today_date == $dob_date) {
            echo 2;
        } else {
            echo 0;
        }
    }

    function check_reg_foundation_date()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->check_reg_foundation_date();
        echo $res;
    }

    function get_color_code()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->get_color_code();
        echo $res;
    }

    function get_color_prefix()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->get_color_prefix();
        echo $res;
    }

    function delete_supplier_type()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->delete_supplier_type();
        echo $res;
    }

    function get_interest_date()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->get_interest_date();
        echo $res;
    }

    function get_occupier_bags()
    {
        $this->load->model('ajax/Ajax_model');
        $data['bags_records'] = $this->Ajax_model->get_occupier_bags();
        $this->load->view('ajax/occupier_bags', $data);
    }

    function get_supplier_bags()
    {
        $this->load->model('ajax/Ajax_model');
        $data['bags_records'] = $this->Ajax_model->get_supplier_bags();
        $this->load->view('ajax/occupier_bags', $data);
    }

    function get_bag_stock()
    {
        $this->load->model('ajax/Ajax_model');
        $data['bag_records'] = $this->Ajax_model->get_bag_stock();
        $opening_balance = 0;
        $closing_balance = 0;
        foreach ($data['bag_records'] as $row) {
            if ($row->closing_balance == '' || $row->closing_balance == 'NULL')
                $closing_balance = 0;
            else
                $closing_balance = $row->closing_balance;
            $opening_balance = $closing_balance;
            $closing_balance = $closing_balance;
        }
        $value = array('opening_balance' => $opening_balance, 'closing_balance' => $closing_balance);
        echo json_encode($value);
    }

    function discount_details()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->discount_details();
        echo $res;
    }

    function get_occu_bag_qty()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->get_occu_bag_qty();
        echo $res;
    }

    function get_supp_bag_qty()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->get_supp_bag_qty();
        echo $res;
    }

    function financial_details()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->financial_details();
        echo $res;
    }

    function get_occu_details_old_barcode()
    {
        $occupier_id = 0;
        $occu_name = 0;
        $this->load->model('ajax/Ajax_model');
        $data['occu_records'] = $this->Ajax_model->get_occu_details_old_barcode();
        foreach ($data['occu_records'] as $row) {
            $occupier_id = $row->occupier_id;
            $occu_name = $row->occu_name;
        }
        $value = array('occupier_id' => $occupier_id, 'occu_name' => $occu_name);
        echo json_encode($value);
    }

    function get_waste_details_old_barcode()
    {
        $this->load->model('ajax/Ajax_model');
        $data['occu_records'] = $this->Ajax_model->get_waste_details_old_barcode();
        foreach ($data['occu_records'] as $row) {
            $occupier_id = $row->occupier_id;
            $occu_name = $row->occu_name;
            $weight = $row->Weight;
            $new_barcode = $row->new_barcode;
        }
        $value = array('occupier_id' => $occupier_id, 'occu_name' => $occu_name, 'weight' => $weight, 'new_barcode' => $new_barcode);
        echo json_encode($value);
    }


    function get_acc_details()
    {
        $this->load->model('ajax/Ajax_model');
        $data['acc_records'] = $this->Ajax_model->get_acc_details();
        $this->load->view('ajax/get_acc_details', $data);
    }

    function waste_outward_record()
    {
        $barcode = $this->input->post('name');

        $issue_cnt = '';
        $collect_cnt = '';
        $out_cnt = '';
        $occupier_id = '';
        $cust_no = '';
        $cust_code = '';
        $occu_name = '';
        $CollectionID = '';
        $Barcode = '';
        $VehicleID = '';
        $Weight = '';
        $InwardType = '';

        $this->load->model('ajax/Ajax_model');
        $data['waste_records'] = $this->Ajax_model->get_outward_register_records($barcode);

        foreach ($data['waste_records'] as $row) {
            $issue_cnt = $row->issue_cnt;
            $collect_cnt = $row->collect_cnt;
            $out_cnt = $row->out_cnt;
            $occupier_id = $row->occupier_id;
            $cust_no = $row->cust_no;
            $cust_code = $row->cust_code;
            $occu_name = $row->occu_name;
            $CollectionID = $row->CollectionID;
            $Barcode = $row->Barcode;
            $VehicleID = $row->VehicleID;
            $Weight = $row->Weight;
            $InwardType = $row->InwardType;
        }
        $value = array(
            'issue_cnt' => $issue_cnt,
            'collect_cnt' => $collect_cnt,
            'out_cnt' => $out_cnt,
            'occupier_id' => $occupier_id,
            'cust_no' => $cust_no,
            'cust_code' => $cust_code,
            'occu_name' => $occu_name,
            'CollectionID' => $CollectionID,
            'Barcode' => $Barcode,
            'VehicleID' => $VehicleID,
            'Weight' => $Weight,
            'InwardType' => $InwardType
        );
        echo json_encode($value);
    }

    function get_pending_balance()
    {
        $this->load->model('ajax/Ajax_model');
        $balance = $this->Ajax_model->get_pending_balance();
        echo $balance;
    }

    function get_refund_balance()
    {
        $occu_id = $this->input->post('occu_id');
        $this->load->model('accounts/Debit_note');
        $balance = $this->Debit_note->get_security_deposit_charges($occu_id);
        echo $balance;
    }
    function driver_route_detail()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->driver_route_detail();
        echo $res;
    }

    function driver_route_details()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->driver_route_details();
        echo $res;
    }
    function vehicle_route_detail()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->vehicle_route_detail();
        echo $res;
    }
    function vehicle_route_details()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->vehicle_route_details();
        echo $res;
    }

    function get_occu_route_details()
    {

        $this->load->model('ajax/Ajax_model');
        $data['occupier_details'] = $this->Ajax_model->get_occu_route_details();

        foreach ($data['occupier_details'] as $row) {
            $occu_registration = date('d-m-Y', strtotime($row->occu_registration));
            $reg_till_date = date('d-m-Y', strtotime($row->reg_till_date));
            $cust_code = $row->cust_code;
            $occu_ce_act_no = $row->occu_ce_act_no;
            $occu_division = $row->name;
            $occu_category = $row->category_name;
            $occu_builtarea = $row->occu_builtarea;
            $address = $row->occu_add1 . ' ' . $row->occu_add2 . ' ' . $row->occu_add3 . ' ' . $row->occu_add4 . ' ' . $row->occu_pin;
            $occu_area = $row->loc_name;
            $cust_no = $row->cust_no;
            $occu_name = $row->occu_name;
            $route_name = $row->route_name;
            $zonename = $row->zonename;
        }
        $value = array(
            'occu_registration' => $occu_registration,
            'cust_code' => $cust_code,
            'reg_till_date' => $reg_till_date,
            'cust_no' => $cust_no,
            'zonename' => $zonename,
            'occu_ce_act_no' => $occu_ce_act_no,
            'occu_division' => $occu_division,
            'occu_category' => $occu_category,
            'occu_name' => $occu_name,
            'occu_builtarea' => $occu_builtarea,
            'address' => $address,
            'occu_area' => $occu_area,
            'route_name' => $route_name
        );
        echo json_encode($value);
    }

    function get_occupier_parent_details()
    {

        $occu_parent = $this->input->post('occu_parent');

        $this->load->model('occupier/occupier_model');
        $data['occupier_details'] = $this->occupier_model->get_records_by_code($occu_parent);

        foreach ($data['occupier_details'] as $row) {

            //$cust_code = $row->cust_code;
            $occu_registration = date('d-m-Y', strtotime($row->occu_registration));
            $reg_till_date = date('d-m-Y', strtotime($row->reg_till_date));
            //$cust_no = $row->cust_no;

            $occu_ce_act_no = $row->occu_ce_act_no;
            $occu_division = $row->occu_division;
            /*$billing_bedwise = $row->billing_bedwise;
            $bed_rate = $row->bed_rate;
            $billing_freq = $row->billing_freq;*/
            $occu_typofest = $row->occu_typofest;
            $beds = $row->beds_count;
            $zone_id = $row->zone;
            $occu_ward = $row->occu_ward;
            $working_time = $row->working_time;

            //$occu_name= $row->occu_name;
            $occu_builtarea = $row->occu_builtarea;
            $occu_add1 = $row->occu_add1;
            $occu_add2 = $row->occu_add2;
            $occu_add3 = $row->occu_add3;
            $occu_add4 = $row->occu_add4;
            $occu_pin = $row->occu_pin;
            $occu_location_id = $row->occu_location_id;
            $occu_area = $row->occu_area;
            $occu_route_id = $row->occu_route_id;
            $drname = $row->doctor_name;
            $degree_reg_no = $row->degree_reg_no;
            $dr_address = $row->doctor_address;
            $contact_person = $row->contact_person;
            $occu_mobile = $row->occu_mobile;
            $occu_email = $row->occu_email;
            $contact_ph_num = $row->contact_ph_num;
            $ocuu_tel_resi = $row->ocuu_tel_resi;
            $occu_tel_office = $row->occu_tel_office;
            $occu_faxno = $row->occu_faxno;
            $occu_foundation_date = date('d-m-Y', strtotime($row->occu_foundation_date));
            $occu_acti_date = date('d-m-Y', strtotime($row->occu_acti_date));
            $occu_remark = $row->remark;
        }
        $value = array(
            'occu_registration' => $occu_registration,
            'reg_till_date' => $reg_till_date,
            'occu_ce_act_no' => $occu_ce_act_no,
            'occu_division' => $occu_division,
            'occu_typofest' => $occu_typofest,
            'beds' => $beds,
            'zone_id' => $zone_id,
            'occu_ward' => $occu_ward,
            'working_time' => $working_time,
            'occu_builtarea' => $occu_builtarea,
            'occu_add1' => $occu_add1,
            'occu_add2' => $occu_add2,
            'occu_add3' => $occu_add3,
            'occu_add4' => $occu_add4,
            'occu_pin' => $occu_pin,
            'occu_location_id' => $occu_location_id,
            'occu_area' => $occu_area,
            'occu_route_id' => $occu_route_id,
            'drname' => $drname,
            'degree_reg_no' => $degree_reg_no,
            'dr_address' => $dr_address,
            'contact_person' => $contact_person,
            'occu_mobile' => $occu_mobile,
            'occu_email' => $occu_email,
            'contact_ph_num' => $contact_ph_num,
            'ocuu_tel_resi' => $ocuu_tel_resi,
            'occu_tel_office' => $occu_tel_office,
            'occu_faxno' => $occu_faxno,
            'occu_foundation_date' => $occu_foundation_date,
            'occu_acti_date' => $occu_acti_date,
            'occu_remark' => $occu_remark
        );
        echo json_encode($value);
    }

    //for parent occupier
    function check_cat_exists_in_parent_occupier()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->check_cat_exists_in_parent_occupier();
        echo $res;
    }

    //for integrated invoice
    function get_child_occupier()
    {
        $this->load->model('ajax/Ajax_model');
        $data['occupier_record'] = $this->Ajax_model->get_child_occupier();
        if (!empty($data['occupier_record']))
            $this->load->view('ajax/child_occupier_details', $data);
        else
            echo 0;
    }

    function check_barcode_exist()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->check_barcode_exist();
        echo $res;
    }

    function delete_daily_waste()
    {
        $collection_id = $this->input->post("collection_id");
        $this->load->model('ajax/Ajax_model');
        foreach ($collection_id as $val) {
            $res = $this->Ajax_model->delete_daily_waste($val);
        }
        echo $res;
    }

    function get_inward_details_old_barcode()
    {
        $barcode = $this->input->post('barcode');

        $occupier_id = '';
        $occu_name = '';
        $CollectionID = '';
        $Barcode = '';
        $VehicleID = '';
        $Weight = '';

        $this->load->model('ajax/Ajax_model');
        $data['records'] = $this->Ajax_model->get_inward_details_old_barcode($barcode);

        foreach ($data['records'] as $row) {
            $occupier_id = $row->occupier_id;
            $occu_name = $row->occu_name;
            $CollectionID = $row->CollectionID;
            $reg_no = $row->reg_no;
            $Weight = $row->Weight;
        }
        $value = array('occupier_id' => $occupier_id, 'occu_name' => $occu_name, 'CollectionID' => $CollectionID, 'reg_no' => $reg_no, 'Weight' => $Weight);
        echo json_encode($value);
    }

    function check_duplicate_schema()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->check_duplicate_schema();
        echo $res;
    }

    function get_occupier_id()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->get_occupier_id();
        echo $res;
    }

    function get_parent_detail()
    {
        $this->load->model('ajax/Ajax_model');
        $data['records'] = $this->Ajax_model->get_parent_detail();

        foreach ($data['records'] as $row) {
            $area_name = $row->area_name;
            $loc_name = $row->loc_name;
            $route_name = $row->route_name;
        }
        $value = array('loc_name' => $area_name, 'area_name' => $loc_name, 'route_name' => $route_name);
        echo json_encode($value);
    }

    function check_bag_exist_old()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->check_bag_exist_old();
        echo $res;
    }

    function check_occupier_exist_old()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->check_occupier_exist_old();
        echo $res;
    }

    function check_barcode_outward_plant()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->check_barcode_outward_plant();
        echo $res;
    }

    function get_outstanding_balance()
    {
        $account_id = $this->input->post('account_id');
        $from_date1 = date('Y-m-d', strtotime($this->input->post('from_date')));
        $this->load->helper('myopeningbalance');
        $balance = calculate_todays_opening_bal($from_date1, $account_id);
        echo $balance;
    }

    function check_duplicate_barcode() //for re-generste barcode
    {
        $old_barcode = $this->input->post('old_barcode');
        $from_date = date('Y-m-d', strtotime($this->input->post('from_date')));
        $bag_wt = $this->input->post('bag_wt');

        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->check_duplicate_barcode($old_barcode, $from_date, $bag_wt);
        echo $res;
    }
    //////////////////////////////////////////////////////////////////////////////////////////////////////////

    function delete_beds()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->delete_beds();
        echo $res;
    }


    function get_frequency_details()
    {

        $this->load->model('ajax/Ajax_model');
        $data['freq_details'] = $this->Ajax_model->get_frequency_details();
        $this->load->view('ajax/occu_freq_details', $data);
    }

    function check_prefix_exist()
    {
        $this->load->model('admin/ajax_validation_model');
        $user_count = $this->ajax_validation_model->get_prefix_exist();
        echo json_encode($user_count);
    }


    function delete_department()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->delete_department();
        echo $res;
    }

    function get_ledger_accounts()
    {
        $this->load->model('ajax/Ajax_model');
        $data['records'] = $this->Ajax_model->get_ledger_accounts();
        if (!empty($data['records']))
            $this->load->view('ajax/get_ledger_accounts', $data);
        else
            echo 0;
    }
    function delete_proforma_invoice()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->delete_proforma_invoice();
        echo $res;
    }


    function update_proforma_invoice()
    {
        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->update_proforma_invoice();
        echo $res;
    }


    function generate_invoice_from_proforma()
    {
        $this->load->model('ajax/Ajax_model');
        // print_r($_POST['InvoiceID']);
        if (!empty($_POST['InvoiceID'])) {

            for ($i = 0; $i < count($_POST['InvoiceID']); $i++) {
                $id = $_POST['InvoiceID'][$i];

                $res = $this->Ajax_model->generate_invoice_from_proforma($id);
            }
        }
        echo $res;
    }

    function get_division_wise_occu_list()
    {
        $this->load->model('ajax/Ajax_model');
        $data['occu_records1'] = $this->Ajax_model->get_division_wise_occu_list();
        if (!empty($data['occu_records1']))
            $this->load->view('ajax/get_division_wise_occu_list', $data);
        else
            echo 0;
    }




    function get_occu_division_details()
    {

        $occu_division = $this->input->post('occu_division');
        $this->load->model('occupier/occupier_model');
        $data['division_details'] = $this->occupier_model->get_records_by_occu_division_code($occu_division);

        foreach ($data['division_details'] as $row) {
            $occu_area = $row->area_id;
            $occu_location_id = $row->loc_id;
            $zone_id = $row->z_id;
            $occu_ward = $row->ward_id;
            $mpcb_zone_id = $row->mpcb_z_id;
        }
        $value = array(
            'occu_area' => $occu_area,
            'occu_location_id' => $occu_location_id,
            'zone_id' => $zone_id,
            'occu_ward' => $occu_ward,
            'mpcb_zone_id' => $mpcb_zone_id
        );
        echo json_encode($value);
    }

    function get_catetype_by_category_group()
    {
        $value = array();
        $id = $this->input->post('category_gid');

        $this->load->model('category/category_model');
        $data['records'] = $this->category_model->get_records_by_occu_division_code($id);

        $this->load->view('ajax/select_category_type', $data);
    }

    function get_hcf_by_category_type()
    {
        $value = array();
        $id = $this->input->post('category_tid');

        $this->load->model('category/category_model');
        $data['records'] = $this->category_model->get_records_by_cpcb_hcf_type($id);

        $this->load->view('ajax/select_cpcb_hcf_type', $data);
    }

    function get_district_by_taluka()
    {
        $value = array();
        $id = $this->input->post('occu_location_tid');

        $this->load->model('ajax/Ajax_model');
        $data['records'] = $this->Ajax_model->get_records_by_area_data_entity_type($id);

        $this->load->view('ajax/select_area_data_entity_type', $data);
    }

    function get_zone_by_district()
    {
        $value = array();
        $id = $this->input->post('occu_area_id');

        $this->load->model('ajax/Ajax_model');
        $data['records'] = $this->Ajax_model->get_records_by_zone_type($id);

        $this->load->view('ajax/select_zone_type', $data);
    }

    function get_mpcb_zone_by_zone()
    {
        $value = array();
        $id = $this->input->post('zone_zid');

        $this->load->model('ajax/Ajax_model');
        $data['records'] = $this->Ajax_model->get_records_by_mpcb_zone_type($id);

        $this->load->view('ajax/select_mpcb_zone_type', $data);
    }

    function get_ward_by_mpcb_zone()
    {
        $value = array();
        $id = $this->input->post('mpcb_zone_zid');

        $this->load->model('ajax/Ajax_model');
        $data['records'] = $this->Ajax_model->get_records_by_ward_type($id);

        $this->load->view('ajax/select_ward_type', $data);
    }


    ///////////////////////////////////////// General Report->occupier listing -> occupier listing  /////////////////////////////////////////////////////////////////

    function get_mpcb_by_ward()
    {
        $value = array();
        $id = $this->input->post('occu_ward_id');

        $this->load->model('ajax/Ajax_model');
        $data['records'] = $this->Ajax_model->get_records_by_mpcbzone($id);

        $this->load->view('ajax/select_mpcbzone_type', $data);
    }
    function get_zone_by_mpcb()
    {
        $value = array();
        $id = $this->input->post('mpcb_zone_id');

        $this->load->model('ajax/Ajax_model');
        $data['records'] = $this->Ajax_model->get_records_by_zone($id);

        $this->load->view('ajax/select_zone_type', $data);
    }
    function get_district_by_zone()
    {
        $value = array();
        $id = $this->input->post('zone_id');

        $this->load->model('ajax/Ajax_model');
        $data['records'] = $this->Ajax_model->get_records_by_district($id);

        $this->load->view('ajax/select_area_data_entity_type', $data);
    }
    function get_taluka_by_district()
    {
        $value = array();
        $id = $this->input->post('city_id');

        $this->load->model('ajax/Ajax_model');
        $data['records'] = $this->Ajax_model->get_records_by_taluka($id);

        $this->load->view('ajax/select_taluka_type', $data);
    }

    function get_city_by_taluka()
    {
        $value = array();
        $id = $this->input->post('occu_location_lid');

        $this->load->model('ajax/Ajax_model');
        $data['records'] = $this->Ajax_model->get_records_by_city($id);

        $this->load->view('ajax/select_city_type', $data);
    }


    function get_mpcb_bnh_details()
    {

        $occupier_id = $this->input->post('occupier_id');
        $this->load->model('occupier/occupier_model');
        $data['mpcb_bnh_details'] = $this->occupier_model->get_records_by_occupier($occupier_id);
        $certificate_to_date = $this->occupier_model->check_for_certificate_expiry_date($occupier_id);

        foreach ($data['mpcb_bnh_details'] as $row) {

            // if ($row->bnh_date == '0000-00-00' || $row->bnh_date == '1970-01-01' || $row->bnh_date == '') echo '';																																								
            // else echo $bnh_date= date('d-m-Y', strtotime($row->bnh_date)) ;



            $mpcb_auth_no = $row->mpcb_registration_no;
            $mpcb_date = date('d-m-Y', strtotime($row->mpcb_date));
            $mpcb_from_date = date('d-m-Y', strtotime($row->mpcb_fdate));
            $mpcb_valid_upto = date('d-m-Y', strtotime($row->mpcb_valid_upto));
            $mpcb_beds = $row->mpcb_beds;
            $bnh_no = $row->bnh_no;
            $bnh_date = date('d-m-Y', strtotime($row->bnh_date));
            $bnh_from_date = date('d-m-Y', strtotime($row->bnh_fdate));
            $bnh_valid_upto = date('d-m-Y', strtotime($row->bnh_tdate));
            $bnh_beds = $row->bnh_beds;
        }
        $value = array(
            'mpcb_auth_no' => $mpcb_auth_no,
            'mpcb_date' => $mpcb_date,
            'mpcb_from_date' => $mpcb_from_date,
            'mpcb_valid_upto' => $mpcb_valid_upto,
            'mpcb_beds' => $mpcb_beds,
            'bnh_no' => $bnh_no,
            'bnh_date' => $bnh_date,
            'bnh_from_date' => $bnh_from_date,
            'bnh_valid_upto' => $bnh_valid_upto,
            'bnh_beds' => $bnh_beds,
            'certificate_from_date' => date('d-m-Y', strtotime("$certificate_to_date +1 day")),
            'certificate_to_date' => date('d-m-Y', strtotime("$certificate_to_date +1 year")),
        );
        echo json_encode($value);
    }

    function get_uidn_details11()
    {

        $occu_pin = $this->input->post('occu_pin');
        $occu_name = $this->input->post('occu_name');
        $cpcb_hcf_type = $this->input->post('cpcb_hcf_type');
        $mh = 'MH';
        $MBHM = '01935';

        $this->load->model('ajax/Ajax_model');
        $cpcb_hcf = $this->Ajax_model->get_hcu_gov($cpcb_hcf_type);

        $occu_name = substr($occu_name, 0, 5);

        $prifix = $occu_name . $occu_pin . $mh . $cpcb_hcf;
        $this->load->model('ajax/Ajax_model');
        $num = $this->Ajax_model->get_next_code($prifix, 'codestring', 'hcf_cpcb_data', 17) + 1;
        $digit = sprintf("%1$04d", $num);
        // $code = $prifix . $digit;
        // $data['code'] = $code;
        $data['code'] = $prifix . $digit;

        if ($data['code'] == $prifix . '0001') {
            $data['code'] = $prifix . '1951';
        }

        $codestring =  $occu_name . $occu_pin . $mh . $cpcb_hcf . $MBHM;

        $value = array(
            'codestring' => $codestring
        );
        echo json_encode($value);
    }





    function get_uidn_details()
    {
        $occu_pin = $this->input->post('occu_pin');
        $occu_name = $this->input->post('occu_name');
        $cpcb_hcf_type = $this->input->post('cpcb_hcf_type');
        $mh = 'MH';

        $this->load->model('ajax/Ajax_model');
        $cpcb_hcf = $this->Ajax_model->get_hcu_gov($cpcb_hcf_type);

        $occu_name = str_replace(' ', '', $occu_name);
        $occu_name = substr($occu_name, 0, 5);
        // if (strlen($occu_name) < 5) {
        //     $occu_name = sprintf("%1$05d", $occu_name);
        // }
        $prefix1 = $occu_name . $occu_pin . $mh . $cpcb_hcf;
        $num = $this->Ajax_model->get_next_max_code('old_cust_no', 'bmwregistration');
        $new_num = substr($num, 15, 5) + 1;
        $digit1 = sprintf("%1$05d", $new_num);

        if ($digit1 == '00790') {
            $digit1 = '01965';
        }

        $uid = $prefix1 . $digit1;

        $value = array('mbhm_uid' => $uid);
        echo json_encode($value);
    }


    function get_invoice_type_list()
    {
        $value = array();
        $id = $this->input->post('type');
        $ledger_id = $this->input->post('ledger_id');

        $this->load->model('admin/Finance_model');
        $temp['temp'] = $this->Finance_model->get_active_fin_year();
        $data['from_date'] = $temp['temp']->from_date;
        $data['to_date'] = $temp['temp']->to_date;
        $data['InvoiceID'] = $this->input->post('InvoiceID');
        $data['ledger_id'] = $ledger_id;

        $from_date = date('Y-m-d', strtotime($data['from_date']));
        $to_date = date('Y-m-d', strtotime($data['to_date']));

        $this->load->model('accounts/debit_note');
        $data['invoice_list'] = $this->debit_note->invoice_list($id, $from_date, $to_date, $ledger_id);

        $this->load->view('ajax/select_invoice_type_list', $data);
    }
    function get_occupiers_list_by_route()
    {
        $route_master_id = $this->input->post('route_master_id');
        $this->load->model('occupier/Occupier_model');
        $data['occu_record'] = $this->Occupier_model->get_all_occupiers($route_master_id);

        $this->load->view('ajax/occu_details', $data);
    }
    function get_routedetails_by_id_date()
    {
        $value = array();
        $route_master_id = $this->input->post('route_master_id');
        $date = date('Y-m-d', strtotime($this->input->post('collectiondate')));

        $this->load->model('route/Routes_model');
        $data['details'] = $this->Routes_model->get_routedetails_by_id_date($route_master_id, $date);
        if ($data['details']) {
            foreach ($data['details'] as $row) {
                $value = array('machine_no' => $row->machine_no, 'vehicle_id' => $row->vehicle_id, 'driver_id' => $row->driver_id);
            }
            echo json_encode($value);
        } else
            echo 0;
    }

    function get_lati_longi_info()
    {

        $value = array();

        $occupier_id = $this->input->post('occupier_id');
        $this->load->model('occupier/Occupier_model');
        $data['occu_records'] = $this->Occupier_model->get_all_occupiers_record($occupier_id);
        foreach ($data['occu_records'] as $row) {
            $Latitude = $row->latitude;
            $Longitude = $row->longitude;
        }
        $value = array('Latitude' => $Latitude, 'Longitude' => $Longitude);

        echo json_encode($value);
    }


    function get_cust_code_old()
    {
        $occu_division = $this->input->post('occu_division');
        $category_group = $this->input->post('category_group');

        $category_id = $this->input->post('category_id');

        $this->load->model('ajax/Ajax_model');
        $division = $this->Ajax_model->get_occu_division($occu_division);
        $cate_group = $this->Ajax_model->get_category_group($category_group);
        // print_r($cate_group);

        $count = $this->Ajax_model->get_no_of_count($category_group, $occu_division);
        // $new_count = ($count) + 1;
        // $digit1 = sprintf("%1$03d", $new_count);
        $prefix = substr($count, 0, 2);
        $number = substr($count, 2);
        $new_count = (int)$number + 1;

        // $digit1 = sprintf("%1$03d", $new_count);
        $digit1 = sprintf("%03d", $new_count);
        $prefix1 = $cate_group . $digit1 . $division;
        //  print_r($prefix1);

        //     $num = $this->Ajax_model->get_next_max_code('cust_code', 'bmwregistration');
        //    $new_num = substr($num,3,3)+1;
        //    $digit1 = sprintf("%1$03d", $new_num);

        $cust_code = $prefix1;

        $value = array('cust_code' => $cust_code);
        echo json_encode($value);
    }


    function get_cust_code()
    {
        $occu_division = $this->input->post('occu_division');
        $category_group = $this->input->post('category_group');
        $category_id = $this->input->post('category_id');
    
        $this->load->model('ajax/Ajax_model');
    
        $division = $this->Ajax_model->get_occu_division($occu_division);
        $cate_group = $this->Ajax_model->get_category_group($category_group);
    
        $count = $this->Ajax_model->get_no_of_count($category_group, $occu_division);
    
        $prefix = substr($count, 0, 2);
        $number = substr($count, 2);
    
        $new_count = (int)$number + 1;
    
        while (true) {
    
            $digit1 = sprintf("%03d", $new_count);
            $cust_code = $cate_group . $digit1 . $division;
    
            // duplicate check
            $this->db->where('cust_code', $cust_code);
            $query = $this->db->get('bmwregistration');
    
            if ($query->num_rows() == 0) {
                break; // unique code found
            }
    
            $new_count++; // duplicate -> next number
        }
    
        $value = array('cust_code' => $cust_code);
        echo json_encode($value);
    }

    public function get_inv_freq_by_tax_category()
    {
        $taxcategory = $this->input->post('taxcategory');

        $all_options = [
            "YEARLY LETTER" => "YEARLY LETTER",
            "ADV LETTER" => "MONTHLY ADV LETTER",
            "END BILL" => "MONTHLY END BILL",
            "ADV BILL" => "MONTHLY ADV BILL"
        ];

        $visible_options = [];

        if ($taxcategory === "SLAB-1") {
            $visible_options = ["YEARLY LETTER", "ADV LETTER"];
        } elseif ($taxcategory === "NILL TAX FOR GOV" || $taxcategory === "STANDARD TAX") {
            $visible_options = ["YEARLY LETTER", "END BILL", "ADV BILL"];
        }
        $data['all_options'] = $all_options;
        $data['visible_options'] = $visible_options;

        $this->load->view('ajax/inv_freq_details', $data);
    }


    function get_po_details1()
    {

        $value = array();

        $occupier_id = $this->input->post('occupier_id');
        $this->load->model('occupier/Occupier_model');
        $data['occu_records'] = $this->Occupier_model->get_occupier_wise_po_details_records($occupier_id);

        foreach ($data['occu_records'] as $row) {
            $occu_name = $row->occu_name;
            $po_no = $row->po_no;
            $po_date = $row->po_date;
        }
        $value = array('po_no' => $po_no, 'po_date' => $po_date, 'occu_name' => $occu_name);

        echo json_encode($value);
    }



    function get_po_details()
    {

        $occupier_id = $this->input->post('occupier_id');
        $this->load->model('occupier/Occupier_model');
        $data['occu_records'] = $this->Occupier_model->get_occupier_wise_po_details_records($occupier_id);

        foreach ($data['occu_records'] as $row) {

            $occu_name = $row->occu_name;
            $po_no = $row->po_no;
            $po_date = $row->po_date;
        }
        $value = array(
            'occu_name' => $occu_name,
            'po_no' => $po_no,
            'po_date' => $po_date
        );
        echo json_encode($value);
    }

    function check_duplicate_exist()
    {
        $this->load->model('admin/Finance_model');
        $fin_year = $this->Finance_model->get_active_fin_year();

        $from_date = date('Y-m-d', strtotime($fin_year->from_date));
        $to_date = date('Y-m-d', strtotime($fin_year->to_date));

        $this->load->model('ajax/Ajax_model');

        $user_count = $this->Ajax_model->check_duplicate_exist($from_date,$to_date);
        echo json_encode($user_count);
    }

    public function check_fin_year_date()
    {
        $this->load->model('admin/Finance_model');

        $v_date = date('Y-m-d', strtotime($this->input->post('date')));

        $fin_year = $this->Finance_model->get_active_fin_year();

        $from_date = date('Y-m-d', strtotime($fin_year->from_date));
        $to_date = date('Y-m-d', strtotime($fin_year->to_date));

        if ($v_date < $from_date)
            echo 1;
        else if ($v_date > $to_date)
            echo 2;
        else
            echo 0;


    }

    public function get_count_occu_in_routedetails()
    {
        $occupier_id    = $this->input->post('occupier_id');

        $this->load->model('ajax/Ajax_model');
        $res = $this->Ajax_model->get_count_occupier_in_routedetails($occupier_id);
        echo $res;
    }


    /*********************************************************************************************************************/
}
