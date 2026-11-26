<?php date_default_timezone_set('Asia/Kolkata');

class Invoice extends CI_Controller
{
		function __construct() {
             parent::__construct();
           	 $this->is_logged_in();
    	}

		function is_logged_in()	{
			$is_logged_in = $this->session->userdata('is_logged_in');
			if(!isset($is_logged_in) || $is_logged_in != true)
			{
				echo 'You don\'t have permission to access this page. <a href="../login">Login</a>';
				die();
			}
		}

		/* yearly Invoice Start */
	    function show_occupier_yearly_invoice()
	    {
			$data['title'] = "Yearly Invoices";
			$this->load->model('admin/Finance_model');
			$data['finance_records'] =$this->Finance_model->get_records();
			$data['category_id']="";
			$data['billing']="";

			$this->load->model('admin/Finance_model');
			$temp['temp'] =$this->Finance_model->get_active_fin_year();
			//$data['from_date'] =$temp['temp']->from_date;
			//$data['to_date'] =$temp['temp']->to_date;
			$data['from_date'] =date('Y-m-01');
			$data['to_date'] =date('Y-m-t');
			
			$data['category_group']="";
			$data['undertaking']="";
			$data['btype']="";
			
			$this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();
			
			$this->load->model('pmc_model/pmc_area_model');
			$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();

			//$this->load->model('invoices/Invoices_model');
			//$data['category_records']=$this->Invoices_model->get_yearly_schema();

			$this->load->model('category/category_model');
			$data['category_groups']=$this->category_model->get_records_category_master();
		
			$this->load->model('category/Schema_view_model');
			$data['schema_records']=array();
			$data['division_id'] ="";
			$data['category_id'] ="";
			$data['occu_schema_id'] ="";
			$data['city_id'] ="";
			$data['from'] =date('Y-m-d');

			$data['financial_details_id'] ="";
			$data['billing_on_beds'] ="";

			$data['main_content'] = 'invoices/generate_invoice/occupier_yearly_invoice';
			$this->load->view('includes/template', $data);
		}
		function get_occupier_yearly_invoice() {

			$data['title'] = "Yearly Invoices";
			$this->load->model('admin/Finance_model');
			$data['finance_records'] =$this->Finance_model->get_records();

			$this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();
			$this->load->model('pmc_model/pmc_area_model');
			$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
			$this->load->model('invoices/Invoices_model');
			//$data['category_records']=$this->Invoices_model->get_yearly_schema();
			
			$this->load->model('category/category_model');
			$data['category_groups']=$this->category_model->get_records_category_master();
			$data['division_id'] =$this->input->post('division_id');
			$data['billing'] =$this->input->post('billing');
			$data['category_id'] =$this->input->post('category_id');
			$data['city_id'] =$this->input->post('city_id');
			//$data['city_id'] =$this->input->post('occu_schema_id');
			$data['from'] =$this->input->post('from');
			$data['from_date']=$this->input->post('from_date');
			$data['to_date']=$this->input->post('to_date');
			
			$data['category_group']=$this->input->post('category_group');
			$data['undertaking']=$this->input->post('undertaking');
			$data['btype']=$this->input->post('billing_type');
			$from_date = date('Y-m-d',strtotime($this->input->post('from_date')));
			$to_date = date('Y-m-d',strtotime($this->input->post('to_date')));

			$data['records']=$this->Invoices_model->get_direct_occupier_invoice($from_date,$to_date);
			$data['billing_on_beds'] = $this->Invoices_model->get_billing_bedswise($data['category_id']);
			$data['main_content'] = 'invoices/generate_invoice/occupier_yearly_invoice';
			$this->load->view('includes/template', $data);
		}

		function export_occupier_yearly_invoice()
		{
			$this->load->model('admin/Finance_model');
			$data['finance_records'] =$this->Finance_model->get_records();

			$this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();
			$this->load->model('pmc_model/pmc_area_model');
			$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
			$this->load->model('invoices/Invoices_model');
			//$data['category_records']=$this->Invoices_model->get_yearly_schema();
			
			$this->load->model('category/category_model');
			$data['category_groups']=$this->category_model->get_records_category_master();
			$data['division_id'] =$this->input->post('division_id');
			$data['billing'] =$this->input->post('billing');
			$data['category_id'] =$this->input->post('category_id');
			$data['city_id'] =$this->input->post('city_id');
			//$data['city_id'] =$this->input->post('occu_schema_id');
			$data['from'] =$this->input->post('from');
			$data['from_date']=$this->input->post('from_date');
			$data['to_date']=$this->input->post('to_date');
			
			$data['category_group']=$this->input->post('category_group');
			$data['undertaking']=$this->input->post('undertaking');
			$data['btype']=$this->input->post('billing_type');
			$from_date = date('Y-m-d',strtotime($this->input->post('from_date')));
			$to_date = date('Y-m-d',strtotime($this->input->post('to_date')));

			$data['records']=$this->Invoices_model->get_direct_occupier_invoice($from_date,$to_date);
			$data['billing_on_beds'] = $this->Invoices_model->get_billing_bedswise($data['category_id']);
			$this->load->view('excel_reports/export_occupier_yearly_invoice.php', $data);
		}
	






        function get_billing_dates()
		{
			$billing = $this->input->post('billing');
			$from_date = $this->input->post('from_date');
			$to_date = $this->input->post('to_date');

			$this->load->model('admin/Finance_model');
			$temp['temp'] =$this->Finance_model->get_active_fin_year();


			if($billing=='F')
			{
				$from_date=$temp['temp']->from_date;
				$to_date=$temp['temp']->to_date;
			}

			if($billing=='M')
			{
				$from_date = $this->input->post('from_date');
				$to_date= date("Y-m-t", strtotime($from_date));
			}

			if($billing=='Q')
			{
				$from_date = $this->input->post('from_date');
				$to_date= date('Y-m-d', strtotime("+3 months", strtotime($from_date)));
			}

			if($billing=='H')
			{
				$from_date = $this->input->post('from_date');
				$to_date= date('Y-m-d', strtotime("+6 months", strtotime($from_date)));
			}

			$from_date=date('01-m-Y', strtotime($from_date));
			$to_date=date('t-m-Y', strtotime($to_date));

			//$effectiveDate = date('Y-m-d', strtotime("+3 months", strtotime($effectiveDate)));
			$value=array('from_date'=>$from_date,'to_date'=>$to_date);
			echo json_encode($value);
		}

		function generate_invoice()
		{
			$this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();

			$this->load->model('invoices/Invoices_model');
			$data['category_records']=$this->Invoices_model->get_yearly_schema();
			$this->load->model('category/category_model');
			$data['category_groups']=$this->category_model->get_records_category_master();
			$this->load->model('pmc_model/pmc_area_model');
			$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();

			$grand_total=0;
			$cnt=0;
		    	$count = count($_POST['cust_codes']);
			$data['billing_schema_id'] =$this->input->post('occu_schema_id');
			// echo $data['from'] =$this->input->post('invoice_date');
			$data['from_date']=$this->input->post('from_date');
			$data['to_date']=$this->input->post('to_date');	
			$data['division_id'] =$this->input->post('division_id');
			$data['category_id'] =$this->input->post('category_id');

			$data['city_id'] =$this->input->post('city_id');
		 $data['from'] =$this->input->post('from');
			$data['category_group']=$this->input->post('category_group');
			$data['undertaking']=$this->input->post('undertaking');
			$data['btype']=$this->input->post('billing_type');

			$this->load->model('invoices/Invoices_model');
			$data['billing_on_beds'] = $this->Invoices_model->get_billing_bedswise($data['category_id']);


			//$data['to_date'] = $this->input->post('todate');
			//$data['from_date'] = $this->input->post('frdate');
			$data['rec'] = $this->input->post('cust_codes');
			$page= $this->input->post('page');
			foreach ($data['rec'] as $key => $value)
			{
				$this->load->model('invoices/Invoices_model');
				$insert_id=$this->Invoices_model->generate_invoice_records($value);
				$vals=explode("|",$value,21);
				$amount=$vals[1];
				$grand_total=$grand_total+$amount;
				$cnt++;
			}
			$this->session->set_flashdata('success','Record Successfully Saved...'.' '.$cnt.' '.'invoice generated with total amount'.' '.$grand_total);
			// redirect('invoice/show_occupier_yearly_invoice');
			$data['main_content'] = 'invoices/generate_invoice/occupier_yearly_invoice';
			$this->load->view('includes/template', $data);

	
		}
		/* yearly Invoice End */



		//*--------------------------------individual invoice Start------------------------------------*/

		function show_occupier_individual_invoice()
	    {
			$data['title'] = "Yearly Invoices";
			$this->load->model('admin/Finance_model');
			$data['finance_records'] =$this->Finance_model->get_records();
			$data['occupier_id']="";
			$data['billing']="";
			$data['division_id']="";
			$data['category_id']="";

			$this->load->model('admin/Finance_model');
			$temp['temp'] =$this->Finance_model->get_active_fin_year();
			$data['from_date'] =$temp['temp']->from_date;
			$data['to_date'] =$temp['temp']->to_date;

			$this->load->model('occupier/occupier_model');
			$data['occu_records']=$this->occupier_model->get_occu_records();

			$this->load->model('category/Schema_view_model');
			$data['schema_records']=array();
			$data['from'] =date('Y-m-d');

			$data['financial_details_id'] ="";
			$data['billing_on_beds'] ="";

			$data['main_content'] = 'invoices/generate_invoice/individual_occupier_invoice';
			$this->load->view('includes/template', $data);
		}

		function get_occupier_individual_invoice() {

			$data['title'] = "Yearly Invoices";
			$this->load->model('admin/Finance_model');
			$data['finance_records'] =$this->Finance_model->get_records();

			$this->load->model('occupier/occupier_model');
			$data['occu_records']=$this->occupier_model->get_occu_records();

			$data['billing'] =$this->input->post('billing');
			$this->load->model('division/Pmc_division_model');
			$data['from'] =$this->input->post('from');
			if($data['from']=='' || $data['from']=='1970-01-01')
			{
				$data['from'] =date('Y-m-d');
			}
			$data['from_date']=$this->input->post('from_date');
			$data['to_date']=$this->input->post('to_date');

			if($data['from_date']=='' || $data['from_date']=='1970-01-01')
			{					
			$this->load->model('admin/Finance_model');
			$temp['temp'] =$this->Finance_model->get_active_fin_year();
			$data['from_date'] =$temp['temp']->from_date;
			$data['to_date'] =$temp['temp']->to_date;
			}

			$data['occupier_id'] =$this->input->post('occupier_id');

			$from_date = date('Y-m-d',strtotime($data['from_date']));
			$to_date = date('Y-m-d',strtotime($data['to_date']));

			$this->load->model('invoices/Invoices_model');
			$data['records']=$this->Invoices_model->get_individual_invoice_details($from_date,$to_date);
			$data['billing_on_beds'] = $this->Invoices_model->get_occupier_billing_bedswise($data['occupier_id']);
			$data['main_content'] = 'invoices/generate_invoice/individual_occupier_invoice';
			$this->load->view('includes/template', $data);
		}

        function generate_individual_invoice_old()	{
			$grand_total=0;
			$cnt=0;
		    $count = count($_POST['cust_codes']);
			$data['to_date'] = $this->input->post('to_date');
			$data['from_date'] = $this->input->post('frdate');
			$data['rec'] = $this->input->post('cust_codes');
			$page= $this->input->post('page');
			foreach ($data['rec'] as $key => $value) {
			$this->load->model('invoices/Invoices_model');
			$insert_id=$this->Invoices_model->generate_individual_invoice_records($value);
			$vals=explode("|",$value,21);
			print_r($vals);
			$amount=$vals[1];
			$grand_total=$grand_total+$amount;
			$cnt++;
			}
			$this->session->set_flashdata('success','Record Successfully Saved...'.' '.$cnt.' '.'invoice generated with total amount'.' '.$grand_total);
			redirect('invoice/show_occupier_individual_invoice');
		}
		function generate_individual_invoice()	{

			// 	print_r($_POST);
			// exit;
			
				$grand_total=0;
				$cnt=0;
				// $count = count($_POST['cust_codes']);
				 $data['to_date'] = $this->input->post('todate');
				 $data['from_date'] = $this->input->post('frdate');
				$value = $this->input->post('cust_codes');
				$page= $this->input->post('page');				
				$this->load->model('invoices/Invoices_model');
				$insert_id=$this->Invoices_model->generate_individual_invoice_rec($value);
				$vals=explode("|",$value,21);
				// foreach ($data['rec'] as $key => $value) {
				// 	print_r($_POST);
				// 	 exit;		
				// 	 	$this->load->model('invoices/Invoices_model');
				// $insert_id=$this->Invoices_model->generate_individual_invoice_records($value);
				// $vals=explode("|",$value,21);
				// $amount=$vals[1];
				// $grand_total=$grand_total+$amount;
				// $cnt++;
				// }
				// $this->session->set_flashdata('success','Record Successfully Saved...'.' '.$cnt.' '.'invoice generated with total amount'.' '.$grand_total);
				$this->session->set_flashdata('success','Record Successfully Saved...');
	
				redirect('invoice/show_occupier_individual_invoice');
			}
	
        //*--------------------------------individual invoice end------------------------------------*/


        //*--------------------------------integrated invoice start------------------------------------*/
	    function show_occupier_integrated_invoice()
	    {
			$data['title'] = "Yearly Invoices";
			$this->load->model('admin/Finance_model');
			$data['finance_records'] =$this->Finance_model->get_records();
			$data['category_id']="";
			$data['billing']="";

			$this->load->model('admin/Finance_model');
			$temp['temp'] =$this->Finance_model->get_active_fin_year();
			$data['from_date'] =$temp['temp']->from_date;
			$data['to_date'] =$temp['temp']->to_date;

			$this->load->model('invoices/Invoices_model');
			$data['category_records']=$this->Invoices_model->get_yearly_schema();

			$this->load->model('category/Schema_view_model');
			$data['schema_records']=array();
			$data['division_id'] ="";
			$data['category_id'] ="";
			$data['occu_schema_id'] ="";
			$data['from'] =date('Y-m-d');

			$data['financial_details_id'] ="";
			$data['billing_on_beds'] ="";

			$data['occupier_record'] =array();
			$data['parent_id'] ="";
			$this->load->model('invoices/Invoices_model');
			$data['parent_occupier']=$this->Invoices_model->get_parent_occupier();

			$data['main_content'] = 'invoices/generate_invoice/occupier_integrated_invoice';
			$this->load->view('includes/template', $data);
		}

		function get_occupier_integrated_invoice() {

			$data['title'] = "Yearly Invoices";
			$this->load->model('admin/Finance_model');
			$data['finance_records'] =$this->Finance_model->get_records();

			$this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();

			$this->load->model('invoices/Invoices_model');
			$data['category_records']=$this->Invoices_model->get_yearly_schema();

			$data['division_id'] =$this->input->post('division_id');
			$data['billing'] =$this->input->post('billing');
			$this->load->model('division/Pmc_division_model');
			$data['division_id'] =$this->input->post('division_id');
			$data['category_id'] =$this->input->post('category_id');
			$data['billing_schema_id'] =$this->input->post('occu_schema_id');
			$data['from'] =$this->input->post('from');
			$data['from_date']=$this->input->post('from_date');
			$data['to_date']=$this->input->post('to_date');

			$from_date = date('Y-m-d',strtotime($this->input->post('from_date')));
			$to_date = date('Y-m-d',strtotime($this->input->post('to_date')));

			$data['parent_id'] =$this->input->post('occu_parent');
			$this->load->model('invoices/Invoices_model');
			$data['parent_occupier']=$this->Invoices_model->get_parent_occupier();

			$this->load->model('ajax/Ajax_model');
			$data['occupier_record'] = $this->Ajax_model->get_child_occupier();

			$data['records']=$this->Invoices_model->get_integrated_invoice_parent($from_date,$to_date);
			$data['billing_on_beds'] = $this->Invoices_model->get_billing_bedswise($data['category_id']);
			$data['main_content'] = 'invoices/generate_invoice/occupier_integrated_invoice';
			$this->load->view('includes/template', $data);
		}
		//*--------------------------------integrated invoice end------------------------------------*/


//////////////////////////////////////////* Registration Invoice Start *//////////////////////////////////////////////
	    function show_occupier_registration_invoice() {
			$data['title'] = "Registration Invoices";

			$this->load->model('admin/Finance_model');
			$data['finance_records'] =$this->Finance_model->get_records();
			$data['category_id']="";
			$data['billing']="";

			$this->load->model('admin/Finance_model');
			$temp['temp'] =$this->Finance_model->get_active_fin_year();
			$data['from_date'] =$temp['temp']->from_date;
			$data['to_date'] =$temp['temp']->to_date;
			$data['type']="";

			$data['category_group']="";
			$data['undertaking']="";
			$data['btype']="";
			$data['city_id'] ="";
			$data['occu_location_id']="";
			$this->load->model('pmc_model/pmc_location_model');
			$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();

			$this->load->model('pmc_model/pmc_area_model');
			$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();

			$this->load->model('category/category_model');
			$data['category_groups']=$this->category_model->get_records_category_master();

			$this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();

			$this->load->model('invoices/Invoices_model');
			$data['category_records']=$this->Invoices_model->get_yearly_schema();

			$this->load->model('category/Schema_view_model');
			$data['schema_records']=array();
			$data['division_id'] ="";
			$data['category_id'] ="";
			$data['occu_schema_id'] ="";
			$data['from'] =date('Y-m-d');

			$data['financial_details_id'] ="";
			$data['billing_on_beds'] ="";

			$data['main_content'] = 'invoices/generate_invoice/occupier_registration_invoice';
			$this->load->view('includes/template', $data);
		}
		function get_occupier_registration_invoice() {

			$data['title'] = "Registration Invoices";
			$this->load->model('admin/Finance_model');
			$data['finance_records'] =$this->Finance_model->get_records();

			$this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();

			$this->load->model('invoices/Invoices_model');
			$data['category_records']=$this->Invoices_model->get_registration_schema();
			$data['occu_location_id']=$this->input->post('occu_location_id');
			$this->load->model('pmc_model/pmc_location_model');
			$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
			$data['type'] =$this->input->post('type');

			$data['division_id'] =$this->input->post('division_id');
			$data['billing'] =$this->input->post('billing');
			$this->load->model('division/Pmc_division_model');
			$data['division_id'] =$this->input->post('division_id');
			$data['category_id'] =$this->input->post('category_id');
			$data['billing_schema_id'] =$this->input->post('occu_schema_id');
			$data['from'] =$this->input->post('from');
			//$data['from_date']=$this->input->post('from_date');
			//$data['to_date']=$this->input->post('to_date');

			//$from_date = date('Y-m-d',strtotime($this->input->post('from_date')));
			//$to_date = date('Y-m-d',strtotime($this->input->post('to_date')));
			
			$data['city_id'] =$this->input->post('city_id');
			$data['category_group']=$this->input->post('category_group');
			$data['undertaking']=$this->input->post('undertaking');
			$data['btype']=$this->input->post('billing_type');
			$this->load->model('pmc_model/pmc_area_model');
			$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();

			$this->load->model('category/category_model');
			$data['category_groups']=$this->category_model->get_records_category_master();
			$type =$this->input->post('type');

			if($type == 'PI') {
				$this->load->model('invoices/Invoices_model');
				$data['records']=$this->Invoices_model->get_pi_registration_occupier_invoice();
			} else {
				$data['records']=$this->Invoices_model->get_registration_occupier_invoice();
			}
			// $data['records']=$this->Invoices_model->get_registration_occupier_invoice();

			$data['billing_on_beds'] = $this->Invoices_model->get_billing_bedswise($data['category_id']);
			$data['main_content'] = 'invoices/generate_invoice/occupier_registration_invoice';
			$this->load->view('includes/template', $data);
		}


		function generate_reg_invoice()	{
			$grand_total=0;
			$cnt=0;
		    $count = count($_POST['cust_codes']);
			$data['to_date'] = $this->input->post('todate');
			$data['from_date'] = $this->input->post('frdate');
			$data['division_id'] =$this->input->post('division_id');
			$data['billing'] =$this->input->post('billing');
			$data['category_id'] =$this->input->post('category_id');
			$data['from'] =$this->input->post('from');
			$data['city_id'] =$this->input->post('city_id');
			$data['category_group']=$this->input->post('category_group');
			$data['undertaking']=$this->input->post('undertaking');
			$data['btype']=$this->input->post('billing_type');

			$this->load->model('pmc_model/pmc_area_model');
			$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();

			$this->load->model('category/category_model');
			$data['category_groups']=$this->category_model->get_records_category_master();
			$this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();

			$this->load->model('invoices/Invoices_model');
			$data['category_records']=$this->Invoices_model->get_registration_schema();

			$data['rec'] = $this->input->post('cust_codes');
			$page= $this->input->post('page');
			$type =$this->input->post('type');

			foreach ($data['rec'] as $key => $value) {
			// $this->load->model('invoices/Invoices_model');
			// $insert_id=$this->Invoices_model->generate_registration_records($value);

			if($type == 'PI') {
				$this->load->model('invoices/Invoices_model');
				$insert_id = $this->Invoices_model->generate_PI_registration_records($value);
			} else {
				$insert_id = $this->Invoices_model->generate_registration_records($value);
			}


			$vals=explode("|",$value,21);
			$amount=$vals[1];
			$grand_total=$grand_total+$amount;
			$cnt++;
			}
			$this->session->set_flashdata('success','Record Successfully Saved...'.' '.$cnt.' '.'invoice generated with total amount'.' '.$grand_total);
			redirect('invoice/show_occupier_registration_invoice');
		}


////////////////////////////////////* Registration Invoice End *///////////////////////////////////////


////////////////////////////////////* Monthly Invoice Start *////////////////////////////////////////

	    function show_occupier_monthly_invoice() {
			$data['title'] = "Monthly Invoices";

			$this->load->model('admin/Finance_model');
			$data['finance_records'] =$this->Finance_model->get_records();
			$data['category_id']="";
			$data['billing']="";

			$this->load->model('admin/Finance_model');
			$temp['temp'] =$this->Finance_model->get_active_fin_year();
			$data['from_date'] =$temp['temp']->from_date;
			$data['to_date'] =$temp['temp']->to_date;

			$this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();

			$this->load->model('invoices/Invoices_model');
			$data['category_records']=$this->Invoices_model->get_monthly_schema();

			$this->load->model('category/Schema_view_model');
			$data['schema_records']=array();
			$data['division_id'] ="";
			$data['category_id'] ="";
			$data['occu_schema_id'] ="";
			$data['from'] =date('Y-m-d');

			$data['financial_details_id'] ="";
			$data['billing_on_beds'] ="";

			$data['main_content'] = 'invoices/generate_invoice/occupier_monthly_invoice';
			$this->load->view('includes/template', $data);
		}
		function get_occupier_monthly_invoice() {

			$data['title'] = "Monthly Invoices";
			$this->load->model('admin/Finance_model');
			$data['finance_records'] =$this->Finance_model->get_records();

			$this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();

			$this->load->model('invoices/Invoices_model');
			$data['category_records']=$this->Invoices_model->get_yearly_schema();

			$data['division_id'] =$this->input->post('division_id');
			$data['billing'] =$this->input->post('billing');
			$this->load->model('division/Pmc_division_model');
			$data['division_id'] =$this->input->post('division_id');
			$data['category_id'] =$this->input->post('category_id');
			$data['billing_schema_id'] =$this->input->post('occu_schema_id');
			$data['from'] =$this->input->post('from');
			$data['from_date']=$this->input->post('from_date');
			$data['to_date']=$this->input->post('to_date');

			$from_date = date('Y-m-d',strtotime($this->input->post('from_date')));
			$to_date = date('Y-m-d',strtotime($this->input->post('to_date')));

			$data['records']=$this->Invoices_model->get_monthly_occupier_invoice($from_date,$to_date);
			$data['billing_on_beds'] = $this->Invoices_model->get_billing_bedswise($data['category_id']);
			$data['main_content'] = 'invoices/generate_invoice/occupier_monthly_invoice';
			$this->load->view('includes/template', $data);
		}


		function generate_monthly_invoice()	{
			$grand_total=0;
			$cnt=0;
		    $count = count($_POST['cust_codes']);
			$data['to_date'] = $this->input->post('todate');
			$data['from_date'] = $this->input->post('frdate');
			$data['rec'] = $this->input->post('cust_codes');
			$page= $this->input->post('page');
			foreach ($data['rec'] as $key => $value) {
			$this->load->model('invoices/Invoices_model');
			$insert_id=$this->Invoices_model->generate_monthly_records($value);
			$vals=explode("|",$value,21);
			$amount=$vals[1];
			$grand_total=$grand_total+$amount;
			$cnt++;
			}
			$this->session->set_flashdata('success','Record Successfully Saved...'.' '.$cnt.' '.'invoice generated with total amount'.' '.$grand_total);
			redirect('invoice/show_occupier_monthly_invoice');
		}
/////////////////////////////////////////////* Monthly Invoice End *///////////////////////////////////////////////

		/* excess wt Invoice Start */
		function show_occupier_excess_wt_invoice() {
			$data['title'] = "Excess Weight Invoices";
			$this->load->model('admin/Month_model');
			$data['month_records'] =$this->Month_model->get_records();

			$this->load->model('admin/Finance_model');
			$data['temp'] =$this->Finance_model->get_active_fin_year_descr();
			$data['fin_year']=$data['temp']->active_year;

			$this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();

			$this->load->model('invoices/Invoices_model');
			//$data['category_records']=$this->Invoices_model->get_exccess_weight();
			$data['category_records']=$this->Invoices_model->get_yearly_schema();
			$data['division_id'] ="";
			$data['category_id'] ="";
			$data['category_name'] ="";
			$data['from'] =date('d-m-Y');
			$data['financial_details_id'] ="";
			$data['month_id'] =date('m-Y',strtotime("-1 month"));
	        $data['from_date']='';
	        $data['to_date']='';
			$data['main_content'] = 'invoices/generate_invoice/excess_weight_invoice';
			$this->load->view('includes/template', $data);
		}

		function get_occupier_excess_wt_invoice()
		{
			$data['title'] = "Excess Weight Invoices";
			$data['occupier_id'] =$this->input->post('occupier_id');

			$this->load->model('admin/Month_model');
			$data['month_records'] =$this->Month_model->get_records();

			//$arr = explode("-", $this->input->post('month_id'), 2);
		        //$month = $arr[0];
		        //$year = $arr[1];
		        $month= date('m',strtotime($this->input->post('month_id')));
		        $year= date('Y',strtotime($this->input->post('month_id')));
			$this->load->library('mydate');
		        $this->mydate->days_in_month($month, $year);
			//$from_date = date('d-m-Y',strtotime('01-'.$month.'-'.$year));
			//echo $no_of_days=$this->mydate->days_in_month($month, $year);
			//$no_of_days=cal_days_in_month(CAL_GREGORIAN,(date("m", strtotime($month))),$year);
			//$to_date=date('d-m-Y',strtotime($no_of_days.'-'.$month.'-'.$year));
			//

	                $this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();

			$this->load->model('invoices/Invoices_model');
			//$data['category_records']=$this->Invoices_model->get_exccess_weight();
			$data['category_records']=$this->Invoices_model->get_yearly_schema();
			$data['division_id'] =$this->input->post('division_id');
			$data['category_id'] =$this->input->post('category_id');
			$data['billing_schema_id'] =$this->input->post('occu_schema_id');
			$data['from'] =$this->input->post('from');
			$data['month_id'] =$this->input->post('month_id');
			$occupier_id =$this->input->post('occupier_id');

			$date=$this->input->post('month_id');
			$from_date1="01-".$date;
			$to_date1=date('t-m-Y',strtotime($from_date1));
			$from_date = date('Y-m-d',strtotime($from_date1));
			$to_date = date('Y-m-d',strtotime($to_date1));
			$data['from_date']=$from_date;
			$data['to_date']=$to_date;

			$this->load->model('invoices/Invoices_model');
			$data['records']=$this->Invoices_model->get_direct_occupier_excess_weight_invoice($data['from_date'],$data['to_date'],0);
			$data['main_content'] = 'invoices/generate_invoice/excess_weight_invoice';
			$this->load->view('includes/template', $data);
		}

		function get_date_change() {
			$date=$this->input->post('month_id');
			$from="01-".$date;
			$todate=date('t-m-Y',strtotime($from));
			$this->output->set_output(json_encode($todate));
			//$this->load->view('ajax/select_date', $data);
		}

		function generate_invoice_excess_wt()
		{
			$grand_total=0;
			$cnt=0;
			$count = count($_POST['cust_codes']);
			$data['to_date'] = $this->input->post('todate');
			$data['from_date'] = $this->input->post('frdate');
			$data['rec'] = $this->input->post('cust_codes');
			$data['from'] = $this->input->post('from');
			foreach ($data['rec'] as $key => $value) {
			$this->load->model('invoices/Invoices_model');
			$insert_id=$this->Invoices_model->generate_invoice_records_excess_wt($value);
			$vals=explode("|",$value,21);
			$amount=$vals[1];
			$grand_total=$grand_total+$amount;
			$cnt++;
			}
			$this->session->set_flashdata('success','Record Successfully Saved...'.' '.$cnt.' '.'invoice generated with total amount'.' '.$grand_total);
			redirect('invoice/show_occupier_excess_wt_invoice');
			//$this->show_direct_occupier_excess_wt_invoice();
		}
		/* excess wt Invoice End */


		/*  transportation Invoice Start */
		function show_occupier_transport_invoice() {
			$data['title'] = "Transportation Charges Invoices";

			$this->load->model('admin/Finance_model');
			$data['finance_records'] =$this->Finance_model->get_records();

			$this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();

			$this->load->model('category/Schema_view_model');
			$data['schema_records']=array();
			$this->load->model('invoices/Invoices_model');
			$data['category_records']=$this->Invoices_model->get_transport_schema();

			$this->load->model('admin/Finance_model');
			$data['temp'] =$this->Finance_model->get_active_fin_year_descr();

	       		$to_date=date('d-m-Y',strtotime($data['temp']->to_date));
			$data['f_date'] =date('d-m-Y');
			$data['t_date'] =date('t-m-Y');
			$data['from'] =date('d-m-Y');

			$data['division_id'] ="";
			$data['category_id'] ="";
			$data['occu_schema_id'] ="";
			$data['main_content'] = 'invoices/generate_invoice/transporatation_invoice';
			$this->load->view('includes/template', $data);
		}
		function get_direct_occupier_transport_invoice()
		{
			$data['title'] = "Transportation Charges Invoices";

			$this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();
			$data['division_id'] =$this->input->post('division_id');

			$this->load->model('invoices/Invoices_model');
			$data['category_records']=$this->Invoices_model->get_transport_schema();

			$this->load->model('division/Pmc_division_model');
			$data['schema_records']=$this->Pmc_division_model->get_division_change();

			$data['billing_schema_id'] =$this->input->post('occu_schema_id');
			$data['division_id'] =$this->input->post('division_id');
			$data['category_id'] =$this->input->post('category_id');
			$data['from'] =$this->input->post('from');
			$data['f_date']=$this->input->post('f_date');
			$data['t_date']=$this->input->post('t_date');

			$from_date=date('Y-m-d',strtotime($data['f_date']));
			$to_date=date('Y-m-d',strtotime($data['t_date']));

			$this->load->model('invoices/Invoices_model');
			$data['records']=$this->Invoices_model->get_direct_occupier_transport_invoice($from_date,$to_date);

			$data['main_content'] = 'invoices/generate_invoice/transporatation_invoice';
			$this->load->view('includes/template', $data);
		}
		function generate_invoice_trasportation() {

			$grand_total=0;
			$cnt=0;
			$data['to_date'] = $this->input->post('todate');
			$data['from_date'] = $this->input->post('frdate');
			$data['rec'] = $this->input->post('cust_codes');
			$data['from'] = $this->input->post('from');
			$page= $this->input->post('page');

			foreach ($data['rec'] as $key => $value)

			{
				$this->load->model('invoices/invoices_model');
				$insert_id=$this->invoices_model->generate_invoice_trasportation_records($value);
				$vals=explode("|",$value,15);
				$amount=$vals[1];
				$grand_total=$grand_total+$amount;
				$cnt++;
			}

		    $this->session->set_flashdata('success','Record Successfully Saved...'.' '.$cnt.' '.'invoice generated with total amount'.' '.$grand_total);

	    	redirect('invoice/show_occupier_transport_invoice');
		}
		/*  transportation Invoice End */

		/* COVID invoices */
		function show_occupier_covid_invoice() {
			$data['title'] = "Excess Weight Invoices";
			$this->load->model('admin/Month_model');
			$data['month_records'] =$this->Month_model->get_records();

			$this->load->model('admin/Finance_model');
			$data['temp'] =$this->Finance_model->get_active_fin_year_descr();
			$data['fin_year']=$data['temp']->active_year;

			$this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();

			$this->load->model('invoices/Invoices_model');
			$data['covid_details']=$this->Invoices_model->get_covid_parameters();
			foreach($data['covid_details'] as $r)
			{
				$data['covid_charges']=$r->bmw_rate;
				$data['covid_transport_rate']=$r->transport_rate;
			}

			$this->load->model('invoices/Invoices_model');
			$data['category_records']=$this->Invoices_model->get_yearly_schema();
			$data['division_id'] ="";
			$data['category_id'] ="";
			$data['category_name'] ="";
			$data['from'] =date('d-m-Y');
			$data['financial_details_id'] ="";
			$data['month_id'] =date('m-Y',strtotime("-1 month"));
			$data['from_date']=date('01-m-Y');
			$data['to_date']=date('t-m-Y');
			$data['main_content'] = 'invoices/generate_invoice/covid_weight_invoice';
			$this->load->view('includes/template', $data);
		}

		function get_occupier_covid_wt_invoice()
		{
			$data['title'] = "Excess Weight Invoices";
			$data['occupier_id'] =$this->input->post('occupier_id');

			$this->load->model('admin/Month_model');
			$data['month_records'] =$this->Month_model->get_records();

		        $month= date('m',strtotime($this->input->post('month_id')));
		        $year= date('Y',strtotime($this->input->post('month_id')));
			$this->load->library('mydate');
		        $this->mydate->days_in_month($month, $year);


			$this->load->model('invoices/Invoices_model');
			$data['covid_details']=$this->Invoices_model->get_covid_parameters();
			foreach($data['covid_details'] as $r)
			{
				$data['covid_charges']=$r->bmw_rate;
				$data['transport'] =$this->input->post('transport');
				$data['covid_transport_rate']=$r->transport_rate;
				if($data['transport']!=$data['covid_transport_rate'])
					$data['covid_transport_rate']=$data['transport'];
			}

	                $this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();

			$this->load->model('invoices/Invoices_model');
			//$data['category_records']=$this->Invoices_model->get_exccess_weight();
			$data['category_records']=$this->Invoices_model->get_yearly_schema();
			$data['division_id'] =$this->input->post('division_id');
			$data['category_id'] =$this->input->post('category_id');
			$data['billing_schema_id'] =$this->input->post('occu_schema_id');
			$data['from'] =$this->input->post('from');
			//$data['month_id'] =$this->input->post('month_id');
			$occupier_id =$this->input->post('occupier_id');

			//$date=$this->input->post('month_id');
			//$from_date1="01-".$date;
			//$to_date1=date('t-m-Y',strtotime($from_date1));
			$from_date = date('Y-m-d',strtotime($this->input->post('from_date')));
			$to_date = date('Y-m-d',strtotime($this->input->post('to_date')));
			$data['from_date']= date('d-m-Y',strtotime($from_date));
			$data['to_date']= date('d-m-Y',strtotime($to_date));

			$this->load->model('invoices/Invoices_model');
			$data['records']=$this->Invoices_model->get_direct_occupier_excess_weight_invoice($from_date,$to_date,1);
			$data['main_content'] = 'invoices/generate_invoice/covid_weight_invoice';
			$this->load->view('includes/template', $data);
		}
		function generate_invoice_covid_wt()
		{
			$grand_total=0;
			$cnt=0;
			$count = count($_POST['cust_codes']);
			$data['to_date'] = $this->input->post('todate');
			$data['from_date'] = $this->input->post('frdate');
			$data['rec'] = $this->input->post('cust_codes');
			$data['from'] = $this->input->post('from');
			foreach ($data['rec'] as $key => $value) {
			$this->load->model('invoices/Invoices_model');
			$insert_id=$this->Invoices_model->generate_covid_wt_invoice($value);
			$vals=explode("|",$value,21);
			$amount=$vals[1];
			$grand_total=$grand_total+$amount;
			$cnt++;
			}
			$this->session->set_flashdata('success','Record Successfully Saved...'.' '.$cnt.' '.'invoice generated with total amount'.' '.$grand_total);
			redirect('invoice/show_occupier_covid_invoice');
			//$this->show_direct_occupier_excess_wt_invoice();
		}


		// Print/Email Covid wt invoice
		function show_print_covid_invoice()	{
			$data['title'] = "Print Excess Weight Invoice";
			$data['division_id'] ="";
			$data['category_id'] ="";
			$data['occupier_id'] ="";
           		$data['header'] ="";
			$data['month_id'] =date('M-Y',strtotime("-1 month"));
			$data['from'] ="";

			$this->load->model('occupier/Occupier_model');
			$data['occupier_records']=$this->Occupier_model->get_all_occupier_list();

			$this->load->model('division/Pmc_division_model');
           		$data['pmc_divison_records']=$this->Pmc_division_model->get_records();

		        $this->load->model('invoices/Invoices_model');
	   	        $data['category_records']=$this->Invoices_model->get_category();

			$data['main_content'] = 'invoices/view_generated_invoice/covid_wt_invoice.php';
			$this->load->view('includes/template', $data);
		}

		function get_print_covid_wt_invoice() {

			$month_id =$this->input->post('month_id');
			$data['month_id']=$this->input->post('month_id');

			$data['title'] = "Print Excess Weight Invoice";
			$data['occupier_id'] =$this->input->post('occupier_id');
			$data['division_id'] =$this->input->post('division_id');
			$data['category_id'] =$this->input->post('category_id');
            		$data['header']=$this->input->post('header');
			$month_id =$this->input->post('month_id');
			$temp = '01'.'-'.$month_id;

			$this->load->model('occupier/Occupier_model');
			$data['occupier_records']=$this->Occupier_model->get_all_occupier_list();

			$this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();

			$this->load->model('invoices/Invoices_model');
	        	$data['category_records']=$this->Invoices_model->get_category_records_for_excess_wt();

			$from_date = date('Y-m-01',strtotime($temp));
			$to_date=date('Y-m-t',strtotime($from_date));

			$this->load->model('invoices/Invoices_model');
			$data['records']=$this->Invoices_model->get_occupier_print_excess_wt_invoice($from_date,$to_date,1);
			$data['sms_msg']=$this->Invoices_model->get_invoice_template(2);
			$data['main_content'] = 'invoices/view_generated_invoice/covid_wt_invoice.php';
			$this->load->view('includes/template', $data);
		}

		function print_covid_wt_invoice()
		{
		    $data['header']=$this->input->post('header');

			$this->load->model('bags/Bag_sale_transaction_data_entity_model');
			$data['company_record']=$this->Bag_sale_transaction_data_entity_model->get_company_details();

			$this->load->model('company/company_model');
			$data['logo_details']= $this->company_model->get_company_records();

			$this->load->model('invoices/Invoices_model');
			if(!empty($_POST['bill_print']))
			{
			  $data['bill_records']=$this->Invoices_model->print_bill_for_direct_occ_invoice();
			}
			$this->load->view('invoices/print_invoice/print_covid_wt_invoice.php', $data);
		}
		/* end covid invoices */


		/* Print/Email Yearly Invoices For Direct Occupiers Start*/

		function show_print_direct_occupier_invoice() {
			$data['title'] = "Print Yearly Invoice";

			$this->load->model('admin/Finance_model');
			$data['finance_records'] =$this->Finance_model->get_records();
			$this->load->model('category/category_model');
			$data['category_groups']=$this->category_model->get_records_category_master();
	
			$this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();

			$this->load->model('invoices/Invoices_model');
			$data['category_records']=$this->Invoices_model->get_category();

		        $this->load->model('category/category_model');
		        $data['zone_list']=$this->category_model->get_zone_list();

			$this->load->model('occupier/Occupier_model');
			$data['occupier_records']=$this->Occupier_model->get_all_occupier_list();

			$this->load->model('setup/setup_model');
			$data['email_records']=$this->setup_model->get_config_records();

			$this->load->model('category/Schema_view_model');
			//$data['schema_records']=$this->Schema_view_model->get_records();
			$data['schema_records']=array();
			$data['division_id'] ="";
			$data['occupier_id'] ="";
			$data['category_id'] ="";
			$data['category_group'] ="";
            		$data['zone'] ="";
            		$data['from_email'] ="";
			$data['occu_schema_id'] ="";
			$data['month_id'] ="";
			$data['financial_details_id'] = "";
			$data['from'] = date('01-m-Y');
			$data['to'] = date('d-m-Y');
			$data['taxcategory']="";

			$data['occu_ward']="";
			$data['occu_location_id']="";	
			$data['mpcb_zone']="";
			$data['city']="";
			$data['btype']="";
            		$data['header']="yes";
			$data['excesswt']="0";
			$data['pendingAmt']="1";
			$data['main_content'] = 'invoices/view_generated_invoice/yearly_invoice.php';
			$this->load->view('includes/template', $data);
		}

	    function get_print_direct_occupier_invoice() {
			$data['title'] = "Print Yearly Invoice";
			$data['division_id'] =$this->input->post('division_id');
			$data['category_id'] =$this->input->post('category_id');
			$data['category_group'] =$this->input->post('category_group');
			$data['occupier_id'] =$this->input->post('occupier_id');
			$data['from_email'] =$this->input->post('from_email');
            		$data['zone'] = $this->input->post('zone_id');
        		$data['month_id']=$this->input->post('month_id');
           		$data['header']=$this->input->post('print_header');
			$data['excesswt']=$this->input->post('print_excess_wt');
			$data['pendingAmt']=$this->input->post('print_pending_amt');
			$data['financial_details_id'] =$this->input->post('financial_details_id');
			$data['from'] = $this->input->post('from');
			$data['to'] = $this->input->post('to');
			$data['btype']=$this->input->post('billing_type');
			$data['taxcategory']=$this->input->post('taxcategory');

			$data['occu_ward']=$this->input->post('occu_ward');
			$data['mpcb_zone']=$this->input->post('mpcb_zone');
			$data['city']=$this->input->post('city');
			$data['occu_location_id']=$this->input->post('occu_location_id');
			$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list']=$this->pmc_location_model->get_mpcb_zone_list();

		$this->load->model('category/category_model');
		$data['category_groups']=$this->category_model->get_records_category_master();


			$this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();

			$this->load->model('invoices/Invoices_model');
			$data['category_records']=$this->Invoices_model->get_category();
			$data['sms_msg']=$this->Invoices_model->get_invoice_template(1);
		        $this->load->model('category/category_model');
		        $data['zone_list']=$this->category_model->get_zone_list();

			$this->load->model('occupier/Occupier_model');
			$data['occupier_records']=$this->Occupier_model->get_all_occupier_list();

			$this->load->model('setup/setup_model');
			$data['email_records']=$this->setup_model->get_config_records();

			$this->load->model('admin/Finance_model');
			$data['finance_records'] =$this->Finance_model->get_records();
			$temp['rec'] =$this->Finance_model->get_dates_of_fin_year($data['financial_details_id']);

			$from_date = '';$to_date = '';

			/*foreach($temp['rec'] as $row) {
				$from_date=$row->from_date;
				$to_date=$row->to_date;
			}
			$this->load->model('invoices/Invoices_model');
			$data['records']=$this->Invoices_model->get_direct_occupier_print_invoice($from_date,$to_date);*/

			$this->load->model('invoices/Invoices_model');
			$data['records']=$this->Invoices_model->get_direct_occupier_print_invoice($data['from'],$data['to']);

			$data['main_content'] = 'invoices/view_generated_invoice/yearly_invoice.php';
			$this->load->view('includes/template', $data);
		}

	function print_yearly_invoice()
	{
		// echo $this->input->post('print_type');
		// exit;
		$data['print_type'] =$this->input->post('print_type');
		$data['category_id'] =$this->input->post('category_id');
		$data['division'] =$this->input->post('division');
		$data['financial_id'] =$this->input->post('financial_details_id');
    		$data['header']=$this->input->post('header');
    		$data['excesswt']=$this->input->post('excesswt');
		$data['pendingAmt']=$this->input->post('pendingAmt');
		$this->load->model('admin/Finance_model');
		$temp['rec'] =$this->Finance_model->get_dates_of_fin_year($data['financial_id']);

		$data['from_date'] = '';$data['to_date'] = '';

		foreach($temp['rec'] as $row) {
			$data['from_date'] =$row->from_date;
			$data['to_date'] =$row->to_date;
		}
		$this->load->model('bags/Bag_sale_transaction_data_entity_model');
		$data['company_record']=$this->Bag_sale_transaction_data_entity_model->get_company_details();

		$this->load->model('company/company_model');
    		$data['logo_details']= $this->company_model->get_company_records();

		//$heading_letter = $this->input->post('heading_letter');
	        $data['heading_letter'] =$data['header'];

		    // If heading is 'with', load logo details
		    if ($heading_letter === 'yes') {
			$this->load->model('company/company_model');
			$data['logo_details'] = $this->company_model->get_company_records();
		    }
		foreach($data['logo_details'] as $row)
		{
			$unique_code=$row->state_code.$row->operator_code;
		}

		if ($data['print_type'] == 2) {

			$this->load->model('invoices/Invoices_model');
			$data['po_details'] =$this->Invoices_model->get_po_details_records();

			if(!empty($_POST['new_bill_print'])) {
			  $data['bill_records']=$this->Invoices_model->print_email_bill_for_direct_occ_invoice();
			//   print_r($data['bill_records']);

			}
			$this->load->view('invoices/print_invoice/new_print_yearly_invoice', $data);
		} 
		else
		{
			$this->load->model('invoices/Invoices_model');
			if(!empty($_POST['bill_print'])) 
			{
			  $data['bill_records']=$this->Invoices_model->print_bill_for_direct_occ_invoice();

			}
			if ($data['excesswt'] == 'yes') {

				$this->load->view('invoices/print_invoice/print_yearly_and_excesswt_invoice', $data);
			} else {

				$this->load->view('invoices/print_invoice/print_yearly_invoice_chandrapur', $data);
			}
	      }
	}


////////////////////////////////////Print Monthly Invoice Start////////////////////////////////////

	function show_print_monthly_occupier_invoice() {
			$data['title'] = "Print Monthly Invoice";

			$this->load->model('admin/Finance_model');
			$data['finance_records'] =$this->Finance_model->get_records();

			$this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();

			$this->load->model('invoices/Invoices_model');
			$data['category_records']=$this->Invoices_model->get_category();

			$this->load->model('occupier/Occupier_model');
			$data['occupier_records']=$this->Occupier_model->get_all_occupier_list();

			$this->load->model('category/Schema_view_model');
			//$data['schema_records']=$this->Schema_view_model->get_records();
			$data['schema_records']=array();
			$data['division_id'] ="";
			$data['occupier_id'] ="";
			$data['category_id'] ="";
			$data['occu_schema_id'] ="";
			$data['month_id'] ="";
			$data['from'] ="";
			$data['financial_details_id'] ="";

			$data['main_content'] = 'invoices/view_generated_invoice/monthly_invoice.php';
			$this->load->view('includes/template', $data);
		}

	    function get_print_monthly_occupier_invoice() {
			$data['title'] = "Print Monthly Invoice";
			$data['division_id'] =$this->input->post('division_id');
			$data['category_id'] =$this->input->post('category_id');
			$data['occupier_id'] =$this->input->post('occupier_id');
	        $data['month_id']=$this->input->post('month_id');
			$data['financial_details_id'] =$this->input->post('financial_details_id');

			$this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();

			$this->load->model('invoices/Invoices_model');
			$data['category_records']=$this->Invoices_model->get_category();

			$this->load->model('occupier/Occupier_model');
			$data['occupier_records']=$this->Occupier_model->get_all_occupier_list();

			$this->load->model('admin/Finance_model');
			$data['finance_records'] =$this->Finance_model->get_records();
			$temp['rec'] =$this->Finance_model->get_dates_of_fin_year($data['financial_details_id']);

			$from_date = '';$to_date = '';

			foreach($temp['rec'] as $row) {
				$from_date=$row->from_date;
				$to_date=$row->to_date;
			}
			$this->load->model('invoices/Invoices_model');
			$data['records']=$this->Invoices_model->get_monthly_occupier_print_invoice($from_date,$to_date);

			$data['main_content'] = 'invoices/view_generated_invoice/monthly_invoice.php';
			$this->load->view('includes/template', $data);
		}

		function print_monthly_invoice() {
			$data['category_id'] =$this->input->post('category_id');
			$data['division'] =$this->input->post('division');
			$data['financial_id'] =$this->input->post('financial_details_id');

			$this->load->model('bags/Bag_sale_transaction_data_entity_model');
			$data['company_record']=$this->Bag_sale_transaction_data_entity_model->get_company_details();

			$this->load->model('invoices/Invoices_model');
			if(!empty($_POST['bill_print'])) {
			  $data['bill_records']=$this->Invoices_model->print_bill_for_direct_occ_invoice();
			}
			$this->load->view('invoices/print_invoice/print_monthly_invoice', $data);
		}

		function email_monthly_invoice() {

			// download fpdf class (http://fpdf.org)
			require('fpdf/fpdf.php');
			// fpdf object
			$pdf = new FPDF();

			// generate a simple PDF
			$pdf->AddPage();
			$pdf->SetFont("Arial","B",14);
			$pdf->Cell(40,10, "this is a pdf example");

			// a random hash will be necessary to send mixed content
			$separator = md5(time());

			// carriage return type (we use a PHP end of line constant)
			$eol = PHP_EOL;

			// attachment name
			$filename = "example.pdf";

			// encode data (puts attachment in proper format)
			$pdfdoc = $pdf->Output("", "S");
			$attachment = chunk_split(base64_encode($pdfdoc));

			// email stuff (change data below)
			$config = Array(
				'protocol' => 'smtp',
			    'smtp_host' => 'ssl://smtp.googlemail.com',
			    'smtp_port' => 465,
			    'smtp_user' => 'finance@srtmun.ac.in',
			    'smtp_pass' => 'accountsrtmun@2017',
			    'mailtype'  => 'html',
			    'charset'   => 'iso-8859-1'
			);
			$this->load->library('email');
			$this->email->clear(TRUE);
			$this->email->initialize($config);
			$this->email->set_newline("\r\n");

			$this->email->from('eshan.kulkarni15@gmail.com');
			$this->email->to("eshan.kulkarni15@gmail.com");
			$subject = "send email with pdf attachment";


			// main header (multipart mandatory)
			$headers  = "From: ".$from.$eol;
			$headers .= "MIME-Version: 1.0".$eol;
			$headers .= "Content-Type: multipart/mixed; boundary=\"".$separator."\"".$eol.$eol;
			$headers .= "Content-Transfer-Encoding: 7bit".$eol;
			$headers .= "This is a MIME encoded message.".$eol.$eol;

			// message
			$headers .= "--".$separator.$eol;
			$headers .= "Content-Type: text/html; charset=\"iso-8859-1\"".$eol;
			$headers .= "Content-Transfer-Encoding: 8bit".$eol.$eol;
			$headers .= $message.$eol.$eol;

			// attachment
			$headers .= "--".$separator.$eol;
			$headers .= "Content-Type: application/octet-stream; name=\"".$filename."\"".$eol;
			$headers .= "Content-Transfer-Encoding: base64".$eol;
			$headers .= "Content-Disposition: attachment".$eol.$eol;
			$headers .= $attachment.$eol.$eol;
			$headers .= "--".$separator."--";

			// send message
			mail($to, $subject, "", $headers);
		}


/////////////////////////////////////Print Monthly Invoice End////////////////////////////////////////


////////////////////////////////////Print Registration Invoice Start////////////////////////////////////

	function show_print_registration_occupier_invoice() { 	// print registration
			$data['title'] = "Print Monthly Invoice";

			$data['inv_from'] =date('d-m-Y');
			$data['inv_to']=date('d-m-Y');
			$this->load->model('admin/Finance_model');
			$data['finance_records'] =$this->Finance_model->get_records();

			$this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();

			$this->load->model('invoices/Invoices_model');
			$data['category_records']=$this->Invoices_model->get_category();

			$this->load->model('occupier/Occupier_model');
			$data['occupier_records']=$this->Occupier_model->get_all_occupier_list();

			$this->load->model('category/Schema_view_model');
			//$data['schema_records']=$this->Schema_view_model->get_records();
			$data['schema_records']=array();
			$data['division_id'] ="";
			$data['occupier_id'] ="";
			$data['category_id'] ="";
			$data['occu_schema_id'] ="";
			$data['month_id'] ="";
			$data['from'] ="";
			$data['financial_details_id'] ="";
            $data['header']="";
			$data['sms_template']="";
			$data['occu_ward']="";
			$data['mpcb_zone']="";
			$data['zone'] ="";
			$data['city']="";
			$data['occu_location_id']="";	
			$data['taxcategory']="";
			$data['category_group'] ="";
            $data['from_email'] ="";
			$data['btype']="";
			$data['type']="";


			$this->load->model('setup/setup_model');
			$data['email_records']=$this->setup_model->get_config_records();
			$this->load->model('category/category_model');
			$data['zone_list']=$this->category_model->get_zone_list();
			$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list']=$this->pmc_location_model->get_mpcb_zone_list();

		$this->load->model('category/category_model');
		$data['category_groups']=$this->category_model->get_records_category_master();
		$this->load->model('invoices/Invoices_model');
		$data['sms_msg']=$this->Invoices_model->get_invoice_template(1);


			$this->load->model('company/company_model');
			$data['sms_details']=$this->company_model->get_sms_records();
		
			$data['main_content'] = 'invoices/view_generated_invoice/registration_invoice.php';
			$this->load->view('includes/template', $data);
		}

	    function get_print_registration_occupier_invoice() {	// print registration
			$data['title'] = "Print Monthly Invoice";

			$data['inv_from'] = $this->input->post('inv_from');
				 $data['inv_to'] = $this->input->post('inv_to');
			$data['division_id'] =$this->input->post('division_id');
			$data['category_id'] =$this->input->post('category_id');
			$data['occupier_id'] =$this->input->post('occupier_id');
	        $data['month_id']=$this->input->post('month_id');
            $data['header']=$this->input->post('header');
			$data['financial_details_id'] =$this->input->post('financial_details_id');
			$data['sms_template']=$this->input->post('sms_template');
			$data['from_email'] =$this->input->post('from_email');
			$data['zone'] = $this->input->post('zone_id');
			$data['category_group'] =$this->input->post('category_group');
			$data['type'] =$this->input->post('type');
			$data['btype']=$this->input->post('billing_type');
			$data['taxcategory']=$this->input->post('taxcategory');

			$data['occu_ward']=$this->input->post('occu_ward');
			$data['mpcb_zone']=$this->input->post('mpcb_zone');
			$data['city']=$this->input->post('city');
			$data['occu_location_id']=$this->input->post('occu_location_id');
			$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_location_model');
		$data['mpcb_zone_list']=$this->pmc_location_model->get_mpcb_zone_list();

		$this->load->model('category/category_model');
		$data['category_groups']=$this->category_model->get_records_category_master();


			$this->load->model('company/company_model');
			$data['sms_details']=$this->company_model->get_sms_records();
	
			$this->load->model('invoices/Invoices_model');
			$data['sms_msg']=$this->Invoices_model->get_invoice_template(1);
	
			$this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();
			$this->load->model('category/category_model');
			$data['zone_list']=$this->category_model->get_zone_list();

			$this->load->model('invoices/Invoices_model');
			$data['category_records']=$this->Invoices_model->get_category();
			$this->load->model('setup/setup_model');
			$data['email_records']=$this->setup_model->get_config_records();

			$this->load->model('occupier/Occupier_model');
			$data['occupier_records']=$this->Occupier_model->get_all_occupier_list();

			$this->load->model('admin/Finance_model');
			$data['finance_records'] =$this->Finance_model->get_records();
			$temp['rec'] =$this->Finance_model->get_dates_of_fin_year($data['financial_details_id']);

			$from_date = '';$to_date = '';

			foreach($temp['rec'] as $row) {
				$from_date=$row->from_date;
				$to_date=$row->to_date;
			}

			$type =$this->input->post('type');

			if($type == 'PI') {
				$this->load->model('invoices/Invoices_model');
				$data['records']=$this->Invoices_model->get_pi_registration_occupier_print_invoice($from_date,$to_date);
			} else {
				$data['records']=$this->Invoices_model->get_registration_occupier_print_invoice($from_date,$to_date);
			}

			// $this->load->model('invoices/Invoices_model');
			// $data['records']=$this->Invoices_model->get_registration_occupier_print_invoice($from_date,$to_date);

			$data['main_content'] = 'invoices/view_generated_invoice/registration_invoice.php';
			$this->load->view('includes/template', $data);
		}

		function print_registration_invoice_old() { 	// print registration
			$data['category_id'] =$this->input->post('category_id');
			$data['division'] =$this->input->post('division');
			$data['financial_id'] =$this->input->post('financial_details_id');
            $data['header']=$this->input->post('header');

			$this->load->model('bags/Bag_sale_transaction_data_entity_model');
			$data['company_record']=$this->Bag_sale_transaction_data_entity_model->get_company_details();

            $this->load->model('company/company_model');
            $data['logo_details']= $this->company_model->get_company_records();

			$this->load->model('invoices/Invoices_model');
			if(!empty($_POST['bill_print'])) {
			  $data['bill_records']=$this->Invoices_model->print_bill_for_direct_occ_invoice();
			}
			$this->load->view('invoices/print_invoice/print_registration_invoice.php', $data);
		}
		function print_registration_invoice() { 	// print registration
			$data['print_type'] =$this->input->post('print_type');

			$data['category_id'] =$this->input->post('category_id');
			$data['division'] =$this->input->post('division');
			$data['financial_id'] =$this->input->post('financial_details_id');
            $data['header']=$this->input->post('header');
			$data['type'] =$this->input->post('type');
			$this->load->model('bags/Bag_sale_transaction_data_entity_model');
			$data['company_record']=$this->Bag_sale_transaction_data_entity_model->get_company_details();

            $this->load->model('company/company_model');
            $data['logo_details']= $this->company_model->get_company_records();

			$data['heading_letter'] =$data['header'];

		    // If heading is 'with', load logo details
		    if ($heading_letter === 'yes') {
			$this->load->model('company/company_model');
			$data['logo_details'] = $this->company_model->get_company_records();
		    }
		foreach($data['logo_details'] as $row)
		{
			$unique_code=$row->state_code.$row->operator_code;
		}


			if ($data['print_type'] == 2) {

				$this->load->model('invoices/Invoices_model');
				$data['po_details'] =$this->Invoices_model->get_po_details_records();
	
				if(!empty($_POST['new_bill_print'])) {
				  $data['bill_records']=$this->Invoices_model->print_bill_for_direct_occ_invoice();
				}
				$this->load->view('invoices/print_invoice/new_print_registration_invoice', $data);
			} 
			else
			{
				$this->load->model('invoices/Invoices_model');
				if(!empty($_POST['bill_print'])) {
					$data['bill_records']=$this->Invoices_model->print_bill_for_direct_occ_invoice();
				  }
				  $this->load->view('invoices/print_invoice/print_registration_invoice.php', $data);
	  
			  }



		}
		function email_registration_invoice() {

			// download fpdf class (http://fpdf.org)
			require('fpdf/fpdf.php');
			// fpdf object
			$pdf = new FPDF();

			// generate a simple PDF
			$pdf->AddPage();
			$pdf->SetFont("Arial","B",14);
			$pdf->Cell(40,10, "this is a pdf example");

			// a random hash will be necessary to send mixed content
			$separator = md5(time());

			// carriage return type (we use a PHP end of line constant)
			$eol = PHP_EOL;

			// attachment name
			$filename = "example.pdf";

			// encode data (puts attachment in proper format)
			$pdfdoc = $pdf->Output("", "S");
			$attachment = chunk_split(base64_encode($pdfdoc));

			// email stuff (change data below)
			$config = Array(
				'protocol' => 'smtp',
			    'smtp_host' => 'ssl://smtp.googlemail.com',
			    'smtp_port' => 465,
			    'smtp_user' => 'finance@srtmun.ac.in',
			    'smtp_pass' => 'accountsrtmun@2017',
			    'mailtype'  => 'html',
			    'charset'   => 'iso-8859-1'
			);
			$this->load->library('email');
			$this->email->clear(TRUE);
			$this->email->initialize($config);
			$this->email->set_newline("\r\n");

			$this->email->from('eshan.kulkarni15@gmail.com');
			$this->email->to("eshan.kulkarni15@gmail.com");
			$subject = "send email with pdf attachment";


			// main header (multipart mandatory)
			$headers  = "From: ".$from.$eol;
			$headers .= "MIME-Version: 1.0".$eol;
			$headers .= "Content-Type: multipart/mixed; boundary=\"".$separator."\"".$eol.$eol;
			$headers .= "Content-Transfer-Encoding: 7bit".$eol;
			$headers .= "This is a MIME encoded message.".$eol.$eol;

			// message
			$headers .= "--".$separator.$eol;
			$headers .= "Content-Type: text/html; charset=\"iso-8859-1\"".$eol;
			$headers .= "Content-Transfer-Encoding: 8bit".$eol.$eol;
			$headers .= $message.$eol.$eol;

			// attachment
			$headers .= "--".$separator.$eol;
			$headers .= "Content-Type: application/octet-stream; name=\"".$filename."\"".$eol;
			$headers .= "Content-Transfer-Encoding: base64".$eol;
			$headers .= "Content-Disposition: attachment".$eol.$eol;
			$headers .= $attachment.$eol.$eol;
			$headers .= "--".$separator."--";

			// send message
			mail($to, $subject, "", $headers);
		}

/////////////////////////////////////Print Registration Invoice End////////////////////////////////////////


		// Print/Email excess wt invoice
		function show_print_direct_occupier_excess_wt_invoice()	{
			$data['title'] = "Print Excess Weight Invoice";
			$data['division_id'] ="";
			$data['category_id'] ="";
			$data['occupier_id'] ="";
           		$data['header'] ="";
            		$data['print_pending']='';
			$data['month_id'] =date('M-Y',strtotime("-1 month"));
			$data['from'] ="";

			$this->load->model('occupier/Occupier_model');
			$data['occupier_records']=$this->Occupier_model->get_all_occupier_list();

			$this->load->model('division/Pmc_division_model');
           		$data['pmc_divison_records']=$this->Pmc_division_model->get_records();

		        $this->load->model('invoices/Invoices_model');
	   	        $data['category_records']=$this->Invoices_model->get_category();

			$data['main_content'] = 'invoices/view_generated_invoice/excess_wt_invoice.php';
			$this->load->view('includes/template', $data);
		}

		function get_print_direct_occupier_excess_wt_invoice() {

			$month_id =$this->input->post('month_id');
			$data['month_id']=$this->input->post('month_id');

			$data['title'] = "Print Excess Weight Invoice";
			$data['occupier_id'] =$this->input->post('occupier_id');
			$data['division_id'] =$this->input->post('division_id');
			$data['category_id'] =$this->input->post('category_id');
            		$data['header']=$this->input->post('header');
            		$data['print_pending']=$this->input->post('print_pending_val');
			$month_id =$this->input->post('month_id');
			$temp = '01'.'-'.$month_id;

			$this->load->model('occupier/Occupier_model');
			$data['occupier_records']=$this->Occupier_model->get_all_occupier_list();

			$this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();

			$this->load->model('invoices/Invoices_model');
	        $data['category_records']=$this->Invoices_model->get_category_records_for_excess_wt();

			$from_date = date('Y-m-01',strtotime($temp));
			$to_date=date('Y-m-t',strtotime($from_date));

			$this->load->model('invoices/Invoices_model');
			$data['records']=$this->Invoices_model->get_occupier_print_excess_wt_invoice($from_date,$to_date,0);
			$data['sms_msg']=$this->Invoices_model->get_invoice_template(2);
			$data['main_content'] = 'invoices/view_generated_invoice/excess_wt_invoice.php';
			$this->load->view('includes/template', $data);
		}

		function print_excess_wt_invoice()
		{
		    $data['header']=$this->input->post('header');
		    $data['print_pending']=$this->input->post('print_pending_val');

			$this->load->model('bags/Bag_sale_transaction_data_entity_model');
			$data['company_record']=$this->Bag_sale_transaction_data_entity_model->get_company_details();

			$this->load->model('company/company_model');
			$data['logo_details']= $this->company_model->get_company_records();

			$this->load->model('invoices/Invoices_model');
			if(!empty($_POST['bill_print']))
			{
			  $data['bill_records']=$this->Invoices_model->print_bill_for_direct_occ_invoice();
			}
			$this->load->view('invoices/print_invoice/print_excess_wt_invoice.php', $data);
		}

		//Print/Email end


		//print transportation
		function show_print_direct_occupier_transportation_charges_invoice() {
			$data['title'] = "Print Transportation Charges Invoice";
			$data['from_date'] =date('d-m-Y');
			$data['to_date'] =date('d-m-Y');
			$data['inv_from_date'] =date('d-m-Y');
			$data['inv_to_date'] =date('d-m-Y');
			$data['division_id'] ="";
			$data['category_id'] ="";
			$data['occupier_id'] ="";
			$data['from'] =date('d-m-Y');
			$data['financial_details_id'] ="";
	        $data['invoice_date']='';
            $data['header']="";

			$this->load->model('admin/Finance_model');
			$data['finance_records'] =$this->Finance_model->get_records();

			$this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();

			$this->load->model('category/Category_model');
			$data['category_records']=$this->Category_model->get_records_sort_by_order();

			$this->load->model('occupier/Occupier_model');
			$data['occupier_records']=$this->Occupier_model->get_all_occupier_list();

			$data['main_content'] = 'invoices/view_generated_invoice/transportation_charges_invoice.php';
			$this->load->view('includes/template', $data);
		}

		function get_print_occupier_transportation_charges_invoice()
		{
			$data['title'] = "Print Transportation Charges Invoice";
			$data['division_id'] =$this->input->post('division_id');
			$data['category'] =$this->input->post('category');
			$data['occupier_id'] =$this->input->post('occupier_id');
			$data['from_date'] =$this->input->post('from_date');
			$data['to_date'] =$this->input->post('to_date');
			$data['from'] =$this->input->post('from');
	        $data['invoice_date'] =$this->input->post('invoice_date');
            $data['header']=$this->input->post('header');

			$this->load->model('admin/Finance_model');
			$data['finance_records'] =$this->Finance_model->get_records();

			$this->load->model('division/Pmc_division_model');
			$data['pmc_divison_records']=$this->Pmc_division_model->get_records();

			$this->load->model('category/Category_model');
			$data['category_records']=$this->Category_model->get_records_sort_by_order();

			$this->load->model('occupier/Occupier_model');
			$data['occupier_records']=$this->Occupier_model->get_all_occupier_list();

			$this->load->model('invoices/Invoices_model');
			$data['records']=$this->Invoices_model->get_direct_occupier_print_transport_invoice();

			$data['main_content'] = 'invoices/view_generated_invoice/transportation_charges_invoice.php';
			$this->load->view('includes/template', $data);
		}
		function print_transport_charge_invoice()
		{
		    $data['header']=$this->input->post('header');
		    $this->load->model('bags/Bag_sale_transaction_data_entity_model');
			$data['company_record']=$this->Bag_sale_transaction_data_entity_model->get_company_details();

            $this->load->model('company/company_model');
            $data['logo_details']= $this->company_model->get_company_records();

			$this->load->model('invoices/Invoices_model');
			if(!empty($_POST['bill_print']))
			{
			  $data['bill_records']=$this->Invoices_model->print_bill_for_direct_occ_invoice();
			}
			$this->load->view('invoices/print_invoice/print_transport_invoice.php', $data);
		}
		//print transportation end

		function days_in_month($month, $year) {
			// calculate number of days in a month
			return $month == 2 ? ($year % 4 ? 28 : ($year % 100 ? 29 : ($year % 400 ? 28 : 29))) : (($month - 1) % 7 % 2 ? 30 : 31);
		}

		function search_bycode_occupier_id_for_bag_sale() { // ajax
			$name = $this->input->post('name');
			$this->load->model('bags/Bags_master_model');
			$data['occupier_records']=$this->Bags_master_model->get_records_code($name);
			$this->load->view('ajax/result_schema_detail_occupier_id',$data);
		}
		function search_byname_occupier_id_for_bag_sale() { // ajax
			$name = $this->input->post('name');
			$this->load->model('bags/Bags_master_model');
			$data['occupier_records']=$this->Bags_master_model->get_records_name($name);
			$this->load->view('ajax/result_schema_detail_occupier_id',$data);
		}
		function get_bed_rate() { // ajax
 			$this->load->model('invoices/Invoices_model');
			$data['records']=$this->Invoices_model->get_schema_records();
			$this->load->view('ajax/select_billing_schema', $data);
		}

		//individual invoices
		function show_individual_invoice() {
			$data['title'] = "Individual Invoices";
			$data['occupier_id'] ="";
			$data['invoice_records']=array();

			$data['invoice_record']=array();
			$this->load->model('occupier/Occupier_model');
			$data['occupier_records']=$this->Occupier_model->get_all_occupier_list();

			$data['main_content'] = 'invoices/view_individual_invoice';
			$this->load->view('includes/template', $data);
		}

		function get_individual_invoice()
		{
			$data['title'] = "Individual Invoices";

      $data['occupier_id'] = $this->input->post('occupier_id');
			$data['invoice_id'] = $this->input->post('invoice_id');
      $this->load->model('occupier/Occupier_model');
			$data['occupier_records']=$this->Occupier_model->get_all_occupier_list();

			//$this->load->model('invoices/Invoices_model');
			//$data['invoice_records']=$this->Invoices_model->get_occu_invoice_records();

			$this->load->model('ajax/Ajax_model');
		  $data['invoice_records'] = $this->Ajax_model->get_invoice_details();

			$data['main_content'] = 'invoices/view_individual_invoice';
			$this->load->view('includes/template', $data);
		}

		function edit_individual_invoice() {
			$data['title'] = "Individual Invoices";
			$id = $this->input->post('invoice_id');
			$data['occupier_id'] = $this->input->post('occupier_id');
			$this->load->model('occupier/Occupier_model');
			$data['occupier_records']=$this->Occupier_model->get_all_occupier_list();

			$this->load->model('invoices/Invoices_model');
			$data['invoice']=$this->Invoices_model->get_occu_invoice_records_by_id();

			$data['main_content'] = 'invoices/edit_individual_invoice';
			$this->load->view('includes/template', $data);
		}

		function update_individual_invoice(){
		$this->load->model('invoices/Invoices_model');
		$id= $this->Invoices_model->update_invoice();
		if($id) {
			$this->session->set_flashdata('success', 'Data Updated successfully');
			redirect('invoice/show_individual_invoice');
		}
		else {
			$this->session->set_flashdata('error', 'Record Not Updated !! Duplicate Entry ');
			redirect('invoice/edit_individual_invoice');
		}
	}

	function print_individual_invoice() 
	{
	    $id=$this->uri->segment('3');
	    $data['header']=1;
            $this->load->model('invoices/Invoices_model');
            $code = $this->Invoices_model->get_invoice_code2($id);

	   $this->load->model('company/company_model');
	   $data['logo_details']= $this->company_model->get_company_records();
	   foreach($data['logo_details'] as $row)
	   {
		$unique_code=$row->state_code.$row->operator_code;
	   }
           
	$this->load->model('bags/Bag_sale_transaction_data_entity_model');
	$data['company_record']=$this->Bag_sale_transaction_data_entity_model->get_company_details();

            if($code == 'R') {
                $this->load->model('invoices/Invoices_model');
                $data['bill_records']=$this->Invoices_model->print_bill_indi_invoice($id);
                $this->load->view('invoices/print_invoice/print_registration_invoice', $data);
            }
            else if($code == 'TR') {
                $this->load->model('invoices/Invoices_model');
				$data['bill_records']=$this->Invoices_model->print_bill_indi_invoice($id);
				$this->load->view('invoices/print_invoice/print_transport_invoice.php', $data);
		            }
            else if($code == 'EX') {
                $this->load->model('invoices/Invoices_model');
				$data['bill_records']=$this->Invoices_model->print_bill_indi_invoice($id);
				$this->load->view('invoices/print_invoice/print_excess_wt_invoice.php', $data);
				}
	     else if($code == 'Y') 
	     {
			$this->load->model('invoices/Invoices_model');
		        $data['bill_records']=$this->Invoices_model->print_bill_indi_invoice($id);

			if($unique_code=='MH01')  // thane
				$this->load->view('invoices/print_invoice/print_yearly_invoice.php', $data);
			else if($unique_code=='MH02')  // nagpur
				$this->load->view('invoices/print_invoice/print_yearly_invoice_with_letterhead.php', $data);
			else if($unique_code=='MH04')  // aurangabad
				$this->load->view('invoices/print_invoice/print_yearly_invoice_aes.php', $data); // for Aug
			else if($unique_code=='MH05')  // beed
				$this->load->view('invoices/print_invoice/print_yearly_invoice_beed.php', $data); // for Aug
			else
				$this->load->view('invoices/print_invoice/print_yearly_invoice_aes', $data);
               
	     }
	     else if($code == 'S'){
				$this->load->model('invoices/Invoices_model');
				$data['bill_records']=$this->Invoices_model->print_bill_indi_invoice($id);
				$this->load->view('invoices/print_invoice/print_yearly_invoice.php', $data);
		}
            else {

            }



        }


        /*
        function get_invoice_code2($id) {
            $this->load->model('invoices/Invoices_model');
            $data['invoice_records']=$this->Invoices_model->get_invoice_code2($id);
        }
        */

		function print_probag_invoice()	{
			$insert_id = $this->input->post('insert_id');
			//print_r($insert_id);
			$this->load->model('bags/Bag_sale_proheader_model');
			$data['records']=$this->Bag_sale_proheader_model->get_bag_invoice_details($insert_id);

			$this->load->model('bags/Bag_sale_protransaction_data_entity_model');
			$data['trans_records']=$this->Bag_sale_protransaction_data_entity_model->get_bag_invoice_transaction_details($insert_id);

			$this->load->view('admin/print_probag_invoice',$data);
		}

		function get_schema_change_pmc(){
			$data['trans_recors']=get_selected_yearly_schema_pmc();
		}

		function get_schema_change_monthly() { // ajax
			$this->load->model('invoices/Invoices_model');
			//$data['schema_records']=$this->Invoices_model->get_schema_reocrds();
			$data['schema_records']=$this->Invoices_model->get_monthly_schema();
			//$data['schema_records']=$this->Invoices_model->get_exccess_weight();
			$this->load->view('ajax/select_schema', $data);
		}

        function get_schema_change_yearly() { // ajax
            $this->load->model('invoices/Invoices_model');
            $data['schema_records']=$this->Invoices_model->get_yearly_schema();
            $this->load->view('ajax/select_schema', $data);
        }

		function get_transport_schema_change() { // ajax
            $this->load->model('invoices/Invoices_model');
            $data['schema_records']=$this->Invoices_model->get_transport_schema();
            $this->load->view('ajax/select_schema', $data);
        }

		function get_registration_schema_change() { // ajax
            $this->load->model('invoices/Invoices_model');
            $data['schema_records']=$this->Invoices_model->get_registration_schema();
            $this->load->view('ajax/select_schema', $data);
        }

    	function get_category_change() { // ajax
	        $this->load->model('invoices/Invoices_model');
	        $data['records']=$this->Invoices_model->get_category_change_records();
	        $this->load->view('ajax/select_category', $data);
    	}

		function get_occupier_change() { // ajax
			$this->load->model('invoices/Invoices_model');
			$data['invoice_records']=$this->Invoices_model->get_invoice_code();
			$this->load->view('ajax/select_invoice_code', $data);
		}

		function find_invoice_date() { // ajax
			$this->load->model('invoices/Invoices_model');
			$invoice_date=$this->Invoices_model->find_invoice_date();
			$this->output->set_output(json_encode($invoice_date));
		}

		function print_barcode()
		{
			$this->load->model('company/company_model');
    			$data['logo_details']= $this->company_model->get_company_records();
			foreach($data['logo_details'] as $row)
			{
				$data['unique_code']=$row->state_code.$row->operator_code;
			}
			if($data['unique_code']=='MH01')  // thane
			{
				$this->print_barcode1();
			}
			else
			{				
				$insert_id1 = $this->input->post('insert_id1');
				$bag_color=$this->input->post('bag_color');
				$barcode_type=$this->input->post('barcode_type');
				$insert_id=trim($insert_id1);
				$reprint = $this->input->post('reprint');
				$this->load->model('company/Company_model');
				$data['company']=$this->Company_model->get_company_records();
				$company_name ='';

				foreach($data['company'] as $row) {

					$company_name = $row->company_name;
				}
				//below code uses php to create barcodes.
				if($bag_color!=NULL)
				{
				   $this->load->model('bags/Bag_sale_header_model');
				   $data['trans_records']=$this->Bag_sale_header_model->get_bag_invoice_print_barcode_details($insert_id,$bag_color,$barcode_type);
				}
				else {
				   $this->load->model('bags/Bag_sale_header_model');
				   $data['trans_records']=$this->Bag_sale_header_model->get_bag_invoice_transaction_details($insert_id);
				}

				$this->load->view('barcode/print/print_bag_barcode', $data);
				//above code uses php to create barcodes.
				if($reprint=='Y') {
				    $remark="8";
				}
				else {
					$remark="7";
				}
			}   ///   end else of unique code
		}


		function print_barcode1()
		{
			error_reporting(0);
			$insert_id1 = $this->input->post('insert_id1');
			$bag_color=$this->input->post('bag_color');
			$insert_id=trim($insert_id1);
	        	$reprint = $this->input->post('reprint');
			$barcode_type=$this->input->post('barcode_type');
			$this->load->model('company/Company_model');
			$data['company']=$this->Company_model->get_company_records();
			$company_name ='';

			foreach($data['company'] as $row) {

				$company_name = $row->company_name;
			}
			//below code uses php to create barcodes.
			/*
			if($bag_color!=NULL)
			{
			   $this->load->model('bags/Bag_sale_header_model');
			   $data['trans_records']=$this->Bag_sale_header_model->get_bag_invoice_print_barcode_details($insert_id,$bag_color);
			}
			else {
			   $this->load->model('bags/Bag_sale_header_model');
			   $data['trans_records']=$this->Bag_sale_header_model->get_bag_invoice_transaction_details($insert_id);
			}

			$this->load->view('barcode/print/print_bag_barcode', $data);
			*/
			//above code uses php to create barcodes.
			if($reprint=='Y') {
			    $remark="8";
			}

			else {
				$remark="7";
			}

			/// code for create PDF
			$html='';$j=1;	 $i=0;    $dir_code='temp';
	    		$this->load->model('bags/Bag_sale_header_model');
		        $data['trans_records']=$this->Bag_sale_header_model->get_bag_invoice_print_barcode_details($insert_id,$bag_color,$barcode_type);

	    		 $count=count($data['trans_records']);

	    		foreach($data['trans_records'] as $row1)
			{
		    		$barcode=$row1->barcode;
		    		$dir_code=$row1->InvoiceID.'_'.$row1->bag_id;

				    if($j==1)
				    {
					if(!file_exists('/var/www/html/BMW/barcode_images/'.$dir_code))
					{
					    $path=mkdir('/var/www/html/BMW/barcode_images/'.$dir_code);
					}
				    }
		    		$j=0;

		    		$url="http://localhost/BMW/public/images/barcode/image.php?filetype=PNG&dpi=72&scale=1&rotation=0&font_family=calibrib.ttf&font_size=13&text=".$barcode."&thickness=40&start=NULL&code=BCGcode128";
		    		exec("/usr/bin/curl \"$url\" -o /var/www/html/BMW/barcode_images/\"$dir_code\"/\"$barcode\".png");

	    		}  //end foreach


	    $i=0;


	    $html="<style>@page {
        margin-top: 0.1cm;
        margin-bottom: 0cm;
        margin-left: 0.3cm;
        margin-right: 0cm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8px;
          }
          table tr td {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8px;
            letter-spacing: 0.1px;
            line-height: 0px;
            font-weight:bold;
		padding-left: 20px;
          }
        </style>";
	   $name='';
	    foreach($data['trans_records'] as $row):
		    $dir_code=$row->InvoiceID.'_'.$row->bag_id;
		    $barcode=$row->barcode;
		    $name=$row->occu_name;
		    $occuName=substr($row->occu_name,0,30);


		    $html.="<table height='100px'>";
		    $html.="<tr><td >".$company_name." </td></tr>";
		    $html.="<tr><td >".$occuName."</td></tr>";
		    $html.="<tr><td align=center>
		    		<img src='".base_url()."barcode_images/".$dir_code.'/'.$barcode.".png' />
			</td></tr>";

		    $html.= "<tr><td style='padding-left:35px'>".$row->color.' '.sprintf('%0.0f',$row->bag_capacity) ."KG</td></tr>";
		    $html.="<tr><td >  </td></tr>";

		    $html.="</table>";

		    if($i==$count)
			$j=1;
			else
			$html.="<div style='page-break-before: always'></div>";
			//	     echo $html;
            		endforeach;
	            $filename=$name.$dir_code.".pdf";

		    include_once APPPATH.'/third_party/mpdf/mpdf.php';
	            $mpdf=new mPDF('c');
	            $mpdf->WriteHTML($html);
		    $mpdf->Output($filename, 'D');
	            //exec('/bin/rm  /var/www/html/BMW/barcode_images/'.$dir_code.' -rf');
		}
		function print_barcode_500()
		{
			error_reporting(0);
			$insert_id1 = $this->uri->segment('4');
			$bag_color=$this->uri->segment('5');
			$insert_id=trim($insert_id1);
	        	//$reprint = $this->input->post('reprint');
			$barcode_type=$this->uri->segment('3');
			$start_val=$this->uri->segment('6');
			$end_val=$this->uri->segment('7');
			$limit= "limit ".$start_val.",".$end_val;
			$this->load->model('company/Company_model');
			$data['company']=$this->Company_model->get_company_records();
			$company_name ='';

			foreach($data['company'] as $row) {

				$company_name = $row->company_name;
			}
			
			if($reprint=='Y') {
			    $remark="8";
			}

			else {
				$remark="7";
			}

			/// code for create PDF
			$html='';$j=1;	 $i=0;    $dir_code='temp';
	    		$this->load->model('bags/Bag_sale_header_model');
		        $data['trans_records']=$this->Bag_sale_header_model->get_bag_invoice_print_barcode_details_500($insert_id,$bag_color,$barcode_type,$limit);

	    		 $count=count($data['trans_records']);

	    		foreach($data['trans_records'] as $row1)
			{
		    		$barcode=$row1->barcode;
		    		$dir_code=$row1->InvoiceID.'_'.$row1->bag_id;

				    if($j==1)
				    {
					if(!file_exists('/var/www/html/BMW/barcode_images/'.$dir_code))
					{
					    $path=mkdir('/var/www/html/BMW/barcode_images/'.$dir_code);
					}
				    }
		    		$j=0;

		    		$url="http://localhost/BMW/public/images/barcode/image.php?filetype=PNG&dpi=72&scale=1&rotation=0&font_family=calibrib.ttf&font_size=13&text=".$barcode."&thickness=40&start=NULL&code=BCGcode128";
		    		exec("/usr/bin/curl \"$url\" -o /var/www/html/BMW/barcode_images/\"$dir_code\"/\"$barcode\".png");

	    		}  //end foreach


	    $i=0;


	    $html="<style>@page {
        margin-top: 0.1cm;
        margin-bottom: 0cm;
        margin-left: 0.3cm;
        margin-right: 0cm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8px;
          }
          table tr td {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8px;
            letter-spacing: 0.1px;
            line-height: 0px;
            font-weight:bold;
		padding-left: 20px;
          }
        </style>";
	   $name='';
	    foreach($data['trans_records'] as $row):
		    $dir_code=$row->InvoiceID.'_'.$row->bag_id;
		    $barcode=$row->barcode;
		    $name=$row->occu_name;
		    $occuName=substr($row->occu_name,0,30);


		    $html.="<table height='100px'>";
		    $html.="<tr><td >".$company_name." </td></tr>";
		    $html.="<tr><td >".$occuName."</td></tr>";
		    $html.="<tr><td align=center>
		    		<img src='".base_url()."barcode_images/".$dir_code.'/'.$barcode.".png' />
			</td></tr>";

		    $html.= "<tr><td style='padding-left:35px'>".$row->color.' '.sprintf('%0.0f',$row->bag_capacity) ."KG</td></tr>";
		    $html.="<tr><td >  </td></tr>";

		    $html.="</table>";

		    if($i==$count)
			$j=1;
			else
			$html.="<div style='page-break-before: always'></div>";
			//	     echo $html;
            		endforeach;
	            $filename=$name.$dir_code.".pdf";

		    include_once APPPATH.'/third_party/mpdf/mpdf.php';
	            $mpdf=new mPDF('c');
	            $mpdf->WriteHTML($html);
		    $mpdf->Output($filename, 'D');
	            //exec('/bin/rm  /var/www/html/BMW/barcode_images/'.$dir_code.' -rf');
		}
		//for SAGA Board
		function print_test() {
			$this->load->library('m_pdf');
			echo $html='sonam';
	               //$this->m_pdf->pdf->WriteHTML($html);
	               $this->m_pdf->pdf->WriteHTML($html);
		}

		function get_billing_frequency() // use in yearly invoices
		{
			$this->load->model('invoices/Invoices_model');
			$freq_records=$this->Invoices_model->get_billing_frequency_on_schema();
			$value=array('billing_freq'=>$freq_records);
			echo json_encode($value);
		}


        ////////////////////////////////////Print integrated Invoice Start////////////////////////////////////

    function view_print_integrated_invoice() {

            $data['title'] = "Print Integrated Invoice";

            $this->load->model('admin/Finance_model');
            $data['finance_records'] =$this->Finance_model->get_records();

            $this->load->model('division/Pmc_division_model');
            $data['pmc_divison_records']=$this->Pmc_division_model->get_records();

            $this->load->model('invoices/Invoices_model');
            $data['category_records']=$this->Invoices_model->get_category();

            $this->load->model('occupier/Occupier_model');
            $data['occupier_records']=$this->Occupier_model->get_all_occupier_list();

            //$this->load->model('category/Schema_view_model');
            //$data['schema_records']=$this->Schema_view_model->get_records();
            $data['schema_records']=array();
            $data['division_id'] ="";
            $data['occupier_id'] ="";
            $data['category_id'] ="";
            $data['occu_schema_id'] ="";
            $data['month_id'] ="";
            $data['from'] ="";
            $data['financial_details_id'] ="";

            $data['main_content'] = 'invoices/view_generated_invoice/integrated_invoice';
            $this->load->view('includes/template', $data);
        }

        function get_print_integrated_invoice() {
            $data['title'] = "Print Integrated Invoice";
            $data['division_id'] =$this->input->post('division_id');
            $data['category_id'] =$this->input->post('category_id');
            $data['occupier_id'] =$this->input->post('occupier_id');
            $data['month_id']=$this->input->post('month_id');
            $data['financial_details_id'] =$this->input->post('financial_details_id');

            $this->load->model('division/Pmc_division_model');
            $data['pmc_divison_records']=$this->Pmc_division_model->get_records();

            $this->load->model('invoices/Invoices_model');
            $data['category_records']=$this->Invoices_model->get_category();

            $this->load->model('occupier/Occupier_model');
            $data['occupier_records']=$this->Occupier_model->get_all_occupier_list();

            $this->load->model('admin/Finance_model');
            $data['finance_records'] =$this->Finance_model->get_records();
            $temp['rec'] =$this->Finance_model->get_dates_of_fin_year($data['financial_details_id']);

            $from_date = '';$to_date = '';

            foreach($temp['rec'] as $row) {
                $from_date=$row->from_date;
                $to_date=$row->to_date;
            }
            $this->load->model('invoices/Invoices_model');
            //$data['records']=$this->Invoices_model->get_monthly_occupier_print_invoice($from_date,$to_date);
            $data['records']=$this->Invoices_model->get_integrated_invoice_parent($from_date,$to_date);

            $data['main_content'] = 'invoices/view_generated_invoice/integrated_invoice.php';
            $this->load->view('includes/template', $data);
        }

        function print_integrated_invoice() {
            $data['category_id'] =$this->input->post('category_id');
            $data['division'] =$this->input->post('division');
            $data['financial_id'] =$this->input->post('financial_details_id');

            $this->load->model('bags/Bag_sale_transaction_data_entity_model');
            $data['company_record']=$this->Bag_sale_transaction_data_entity_model->get_company_details();

            $this->load->model('invoices/Invoices_model');
            if(!empty($_POST['bill_print'])) {
                $data['bill_records']=$this->Invoices_model->print_bill_for_direct_occ_invoice();
                //$data['bill_records']=$this->Invoices_model->print_bill_integrated_invoice();
            }
            $this->load->view('invoices/print_invoice/print_integrated_invoice', $data);
        }
/////////////////////////////////////Print integrated Invoice End////////////////////////////////////////

////////	EMAIL & MESSAGE

		function get_email_monthly_detail()
		{
			$occupier_id = $this->input->post('occupier_id');
			$email_id = $this->input->post('email_id');
			$user_id = $this->input->post('user_id');

			foreach ($occupier_id as $value) {
				$this->load->model('invoices/invoices_model');
				$data['records']=$this->invoices_model->get_email_records($value);
					foreach($data['records'] as $rec) {
						$occupier_id = $rec->occupier_id;
						$email_id = $rec->email_id;
						$this->load->model('invoices/invoices_model');
						$insert_id = $this->invoices_model->put_email_records($occupier_id, $email_id,$user_id);
					}
			}
			echo 0;
		}

		function get_message_monthly_details()
		{

			$occupier_id = $this->input->post('occupier_id');
			$mobile = $this->input->post('mobile');
			$user_id = $this->input->post('user_id');

			foreach($occupier_id as $value)	{
				$this->load->model('invoices/invoices_model');
				$data['records']=$this->invoices_model->get_message_records($value);
					foreach($data['records'] as $rec) {
						$occupier_id= $rec->occupier_id;
						$mobile = $rec->mobile;
						$this->load->model('invoices/invoices_model');
						$insert_id = $this->invoices_model->put_mobile_records($occupier_id,$mobile,$user_id);
					}
			}
				echo 0;
		}




	//////////// Proforma Invoice///////////////
	    function show_occupier_proforma_invoice()
	    {
		$data['title'] = "Proforma Invoices";
		$this->load->model('admin/Finance_model');
		$data['finance_records'] =$this->Finance_model->get_records();
		$data['occupier_id']="";
		$data['division_id'] ="";
		$data['billing']="";
		$data['category_group']="";
		$data['undertaking']="";
		$data['btype']="";
		$data['sms_template']="";
		$data['category_id'] ="";
		$data['city_id'] ="";
		$data['occu_location_id']="";
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
	
		$this->load->model('admin/Finance_model');
		$temp['temp'] =$this->Finance_model->get_active_fin_year();
		$data['from_date'] =$temp['temp']->from_date;
		$data['to_date'] =$temp['temp']->to_date;

		$this->load->model('division/Pmc_division_model');
		$data['pmc_divison_records']=$this->Pmc_division_model->get_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('invoices/Invoices_model');
		$data['category_records']=$this->Invoices_model->get_yearly_schema();
		$data['schema_records']=array();
		$this->load->model('company/company_model');
		$data['sms_details']=$this->company_model->get_sms_records();

		$this->load->model('invoices/Invoices_model');
		$data['sms_msg']=$this->Invoices_model->get_invoice_template(1);

		$this->load->model('occupier/occupier_model');
		$data['occu_records']=$this->occupier_model->get_occu_records();

		$this->load->model('category/category_model');
		$data['category_groups']=$this->category_model->get_records_category_master();
		$this->load->model('category/Schema_view_model');
		$data['schema_records']=array();
		$data['from'] =date('Y-m-d');

		$data['financial_details_id'] ="";
		$data['billing_on_beds'] ="";

		$data['main_content'] = 'invoices/generate_invoice/occupier_proforma_invoice';
		$this->load->view('includes/template', $data);
	}
	function get_occupier_proforma_invoice()
	 {
		$data['title'] = "Proforma Invoices";
		$this->load->model('admin/Finance_model');
		$data['finance_records'] =$this->Finance_model->get_records();

		$this->load->model('division/Pmc_division_model');
		$data['pmc_divison_records']=$this->Pmc_division_model->get_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('invoices/Invoices_model');
		$data['category_records']=$this->Invoices_model->get_yearly_schema();
		$this->load->model('company/company_model');
		$data['sms_details']=$this->company_model->get_sms_records();

		$this->load->model('invoices/Invoices_model');
		$data['sms_msg']=$this->Invoices_model->get_invoice_template(1);
		$data['occu_location_id']=$this->input->post('occu_location_id');
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
	
		$this->load->model('category/category_model');
		$data['category_groups']=$this->category_model->get_records_category_master();
		$data['division_id'] =$this->input->post('division_id');
		$data['billing'] =$this->input->post('billing');
		$data['category_id'] =$this->input->post('category_id');
		$data['city_id'] =$this->input->post('city_id');
		$data['sms_template']=$this->input->post('sms_template');

		$data['category_group']=$this->input->post('category_group');
		$data['undertaking']=$this->input->post('undertaking');
		$data['btype']=$this->input->post('billing_type');
		
		//$data['city_id'] =$this->input->post('occu_schema_id');
		$data['from'] =$this->input->post('from');
		$data['from_date']=$this->input->post('from_date');
		$data['to_date']=$this->input->post('to_date');

		$from_date = date('Y-m-d',strtotime($this->input->post('from_date')));
		$to_date = date('Y-m-d',strtotime($this->input->post('to_date')));


		if ($data['from'] == '' || $data['from'] == '01-01-1970') 
		{
			
			$this->load->model('admin/Finance_model');
			$temp['temp'] =$this->Finance_model->get_active_fin_year();
			$data['from'] =$temp['temp']->from_date;
		}
		if($data['to_date']=='' && $data['from_date']=='')
		{
			$this->load->model('admin/Finance_model');
			$temp['temp'] =$this->Finance_model->get_active_fin_year();
			$data['from_date'] =$temp['temp']->from_date;
			$data['to_date'] =date('d-m-Y');
		}


		$data['records']=$this->Invoices_model->get_proforma_occupier_invoice($from_date,$to_date);
		// log_message('error',$this->db->last_query());
		// print_r($data['records']);
		$data['billing_on_beds'] = $this->Invoices_model->get_billing_bedswise($data['category_id']);
		$data['main_content'] = 'invoices/generate_invoice/occupier_proforma_invoice.php';
		$this->load->view('includes/template', $data);
	}
	function generate_proforma_invoice1()
	{
		$grand_total=0;
		$cnt=0;
	    	$count = count($_POST['cust_codes']);
		$data['to_date'] = $this->input->post('todate');
		$data['from_date'] = $this->input->post('frdate');
		$data['rec'] = $this->input->post('cust_codes');
		$page= $this->input->post('page');
		foreach ($data['rec'] as $key => $value)
		{
			$this->load->model('invoices/Invoices_model');
			$insert_id=$this->Invoices_model->generate_proforma_invoice_records($value);
			$vals=explode("|",$value,21);
			$amount=$vals[1];
			$grand_total=$grand_total+$amount;
			$cnt++;
		}
		$this->session->set_flashdata('success','Record Successfully Saved...'.' '.$cnt.' '.'invoice generated with total amount'.' '.$grand_total);
		redirect('invoice/show_occupier_proforma_invoice');
	}


	function generate_proforma_invoice()
	{
		$data['division_id'] =$this->input->post('division_id');
		$data['billing'] =$this->input->post('billing');
		$data['category_id'] =$this->input->post('category_id');
	 $data['city_id'] =$this->input->post('city_id');
		$data['sms_template']=$this->input->post('sms_template');

		$data['category_group']=$this->input->post('category_group');
		$data['undertaking']=$this->input->post('undertaking');
		 $data['btype']=$this->input->post('billing_type');
		 $data['from'] =$this->input->post('from');
		 $data['from_date']=$this->input->post('from_date');
		// echo $data['to_date']=$this->input->post('to_date');
		 $data['to_date'] = $this->input->post('todate');

		 $data['occu_location_id']=$this->input->post('occu_location_id');
		 $this->load->model('pmc_model/pmc_location_model');
		 $data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
 

		$this->load->model('division/Pmc_division_model');
		$data['pmc_divison_records']=$this->Pmc_division_model->get_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('invoices/Invoices_model');
		$data['category_records']=$this->Invoices_model->get_yearly_schema();
		$this->load->model('company/company_model');
		$data['sms_details']=$this->company_model->get_sms_records();

		$this->load->model('invoices/Invoices_model');
		$data['sms_msg']=$this->Invoices_model->get_invoice_template(1);
		$data['billing_on_beds'] = $this->Invoices_model->get_billing_bedswise($data['category_id']);

		$this->load->model('category/category_model');
		$data['category_groups']=$this->category_model->get_records_category_master();
		$grand_total=0;
		$cnt=0;
	    	$count = count($_POST['cust_codes']);
		// $data['from_date'] = $this->input->post('frdate');
		$data['rec'] = $this->input->post('cust_codes');
		$page= $this->input->post('page');
		foreach ($data['rec'] as $key => $value)
		{
			$this->load->model('invoices/Invoices_model');
			$insert_id=$this->Invoices_model->generate_proforma_invoice_records($value);
			$vals=explode("|",$value,21);
			$amount=$vals[1];
			$grand_total=$grand_total+$amount;
			$cnt++;
		}
		// $data['success_message'] = 'Record Successfully Saved... ' . $cnt . ' invoice generated with total amount ' . $grand_total;
		$this->session->set_flashdata('success','Record Successfully Saved...'.' '.$cnt.' '.'invoice generated with total amount'.' '.$grand_total);

		$data['main_content'] = 'invoices/generate_invoice/occupier_proforma_invoice.php';
		$this->load->view('includes/template', $data);
	}





	function list_occupier_proforma_invoice1()
	{
		$data['to'] = $this->input->post('to');
		$data['from'] = $this->input->post('from');
		$data['division_id'] =$this->input->post('division_id');
		$data['category_id'] =$this->input->post('category_id');
		$data['type'] =$this->input->post('type');
		$data['occupier_id'] =$this->input->post('occupier_id');
		$data['occu_ward']=$this->input->post('occu_ward');
		$data['zone']=$this->input->post('zone');
		$data['mpcb_zone']=$this->input->post('mpcb_zone');
		$data['city']=$this->input->post('city');
		$data['occu_location_id']=$this->input->post('occu_location_id');
		$data['btype']=$this->input->post('billing_type');
		if($this->input->post('print_header')!='')
	        $data['header']=$this->input->post('print_header');
	        else
	        $data['header']='yes';
	        if($this->input->post('pendingAmt')!='')
		$data['pendingAmt']=$this->input->post('pendingAmt');
		else
		$data['pendingAmt']=1;

		if($data['to']=='' && $data['from']=='')
		{
			$this->load->model('admin/Finance_model');
			$temp['temp'] =$this->Finance_model->get_active_fin_year();
			$data['from'] =$temp['temp']->from_date;
			//$data['to'] =$temp['temp']->to_date;
			$data['to'] =date('d-m-Y');
		}
		
		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] =$this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list']=$this->pmc_location_model->get_mpcb_zone_list();



		$this->load->model('division/Pmc_division_model');
		$data['pmc_divison_records']=$this->Pmc_division_model->get_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('category/category_model');
		$data['category_records']=$this->category_model->get_records();

		$this->load->model('invoices/Invoices_model');
		$data['schema_records']=$this->Invoices_model->get_yearly_schema();
		$this->load->model('occupier/Occupier_model');
		$data['occupier_records']=$this->Occupier_model->get_all_occupier_list();
		$this->load->model('invoices/Invoices_model');
		$data['records'] =$this->Invoices_model->get_proforma_invoice_list($data['division_id'],$data['category_id'],$data['occupier_id']);
		$data['main_content'] = 'invoices/view_generated_invoice/proforma_invoice_list.php';
		$this->load->view('includes/template', $data);
	}
	function list_occupier_proforma_invoice()
	{
		$data['from'] = $this->input->post('from');
		$data['from_date'] = $this->input->post('from_date');
		$data['to_date'] = $this->input->post('to_date');
		$data['date_filter']=$this->input->post('date_filter');

		$data['division_id'] =$this->input->post('division_id');
		$data['category_id'] =$this->input->post('category_id');
		$data['category_group'] =$this->input->post('category_group');
		$data['type'] =$this->input->post('type');
		$data['occupier_id'] =$this->input->post('occupier_id');
		$data['occu_ward']=$this->input->post('occu_ward');
		$data['zone']=$this->input->post('zone');
		$data['mpcb_zone']=$this->input->post('mpcb_zone');
		$data['city']=$this->input->post('city');
		$data['occu_location_id']=$this->input->post('occu_location_id');
		$data['btype']=$this->input->post('billing_type');
		if($this->input->post('print_header')!='')
	        $data['header']=$this->input->post('print_header');
	        else
	        $data['header']='yes';
	        if($this->input->post('pendingAmt')!='')
		$data['pendingAmt']=$this->input->post('pendingAmt');
		else
		$data['pendingAmt']=1;

		if($data['from']=='')
		{
			$this->load->model('admin/Finance_model');
			$temp['temp'] =$this->Finance_model->get_active_fin_year();
			$data['from'] =$temp['temp']->from_date;
		}
		if($data['to_date']=='' && $data['from_date']=='')
		{
			$this->load->model('admin/Finance_model');
			$temp['temp'] =$this->Finance_model->get_active_fin_year();
			$data['from_date'] =$temp['temp']->from_date;
			$data['to_date'] =date('d-m-Y');
		}

		$this->load->model('category/category_model');
		$data['category_groups']=$this->category_model->get_records_category_master();

		$this->load->model('pmc_model/pmc_ward_model');
		$data['ward_records'] =$this->pmc_ward_model->get_records_sort_by_order();
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();

		$this->load->model('pmc_model/pmc_location_model');
		$data['zone_records'] =$this->pmc_location_model->get_zone_records();
		$data['mpcb_zone_list']=$this->pmc_location_model->get_mpcb_zone_list();

		$from = date('Y-m-d',strtotime($this->input->post('from')));
		$to = date('Y-m-d',strtotime($this->input->post('to')));
		$from_date = date('Y-m-d',strtotime($this->input->post('from_date')));
		$to_date = date('Y-m-d',strtotime($this->input->post('to_date')));
		$this->load->model('division/Pmc_division_model');
		$data['pmc_divison_records']=$this->Pmc_division_model->get_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('category/category_model');
		$data['category_records']=$this->category_model->get_records();

		$this->load->model('invoices/Invoices_model');
		$data['schema_records']=$this->Invoices_model->get_yearly_schema();
		$this->load->model('occupier/Occupier_model');
		$data['occupier_records']=$this->Occupier_model->get_all_occupier_list();
		$this->load->model('invoices/Invoices_model');
		$data['records'] =$this->Invoices_model->get_proforma_invoice_list($from_date,$to_date);
		$data['main_content'] = 'invoices/view_generated_invoice/proforma_invoice_list.php';
		$this->load->view('includes/template', $data);
	}
	// function print_proforma_invoice()
	// {
		
	// 	$this->load->model('bags/Bag_sale_transaction_data_entity_model');
    // 		$data['company_record']=$this->Bag_sale_transaction_data_entity_model->get_company_details();

	// 	$this->load->model('invoices/Invoices_model');
	// 	$data['bill_records'] =$this->Invoices_model->get_proforma_invoice_by_id();

	// 	$this->load->view('invoices/print_invoice/print_proforma_invoice.php', $data);
	// }

	function print_proforma_invoice()
	{
		//$heading_letter = $this->input->post('heading_letter');
		$data['print_type'] =$this->input->post('print_type');

		$this->load->model('bags/Bag_sale_transaction_data_entity_model');
		$data['company_record']=$this->Bag_sale_transaction_data_entity_model->get_company_details();

		$this->load->model('company/company_model');
		$data['logo_details']= $this->company_model->get_company_records();
		$data['header']=$this->input->post('header');
		$data['pendingAmt']=$this->input->post('pendingAmt');
		
		$data['heading_letter'] = $data['header'];

		// If heading is 'with', load logo details
		/*if ($heading_letter === 'yes') {
		$this->load->model('company/company_model');
			$data['logo_details'] = $this->company_model->get_company_records();
		}

		foreach($data['logo_details'] as $row)
		{
			$unique_code=$row->state_code.$row->operator_code;
		}*/
		
		$this->load->model('invoices/Invoices_model');
		$data['po_details'] =$this->Invoices_model->get_po_details();

		$data['certificate_records1'] =$this->Invoices_model->get_certificate_records();

		if ($data['print_type'] == 2) 
		{
			$this->load->model('invoices/Invoices_model');
			if(!empty($_POST['new_bill_print'])) 
			{
				$data['bill_records'] =$this->Invoices_model->get_proforma_invoice_by_id();
			}
				$this->load->view('invoices/print_invoice/new_print_proforma_invoice', $data);
		} 
		else
		{
			$this->load->model('invoices/Invoices_model');
			if(!empty($_POST['bill_print'])) {
			$data['bill_records'] =$this->Invoices_model->get_proforma_invoice_by_id();
			}
			$this->load->view('invoices/print_invoice/print_proforma_invoice.php', $data);
		}
	}

        function export_proforma_invoice()
	{
		$data['to'] = $this->input->post('to');
		$data['from'] = $this->input->post('from');
		$data['to_date'] = $this->input->post('to_date');
		$data['from_date'] = $this->input->post('from_date');
		$data['date_filter']=$this->input->post('date_filter');

		$data['division_id'] =$this->input->post('division_id');
		$data['category_id'] =$this->input->post('category_id');
		$data['category_group'] =$this->input->post('category_group');
		$data['type'] =$this->input->post('type');
		$data['occupier_id'] =$this->input->post('occupier_id');
		$data['occu_ward']=$this->input->post('occu_ward');
		$data['zone']=$this->input->post('zone');
		$data['mpcb_zone']=$this->input->post('mpcb_zone');
		$data['city']=$this->input->post('city');
		$data['occu_location_id']=$this->input->post('occu_location_id');
		$data['btype']=$this->input->post('billing_type');
		if($this->input->post('print_header')!='')
	        $data['header']=$this->input->post('print_header');
	        else
	        $data['header']='yes';
	        if($this->input->post('pendingAmt')!='')
		$data['pendingAmt']=$this->input->post('pendingAmt');
		else
		$data['pendingAmt']=1;

		if($data['from']=='')
		{
			$this->load->model('admin/Finance_model');
			$temp['temp'] =$this->Finance_model->get_active_fin_year();
			$data['from'] =$temp['temp']->from_date;
			
		}
		

		if($data['to_date']=='' && $data['from_date']=='')
		{
			$this->load->model('admin/Finance_model');
			$temp['temp'] =$this->Finance_model->get_active_fin_year();
			$data['from_date'] =$temp['temp']->from_date;
			//$data['to'] =$temp['temp']->to_date;
			$data['to_date'] =date('d-m-Y');
		}
		$from = date('Y-m-d',strtotime($this->input->post('from')));
		$to = date('Y-m-d',strtotime($this->input->post('to')));
		$from_date = date('Y-m-d',strtotime($this->input->post('from_date')));
		$to_date = date('Y-m-d',strtotime($this->input->post('to_date')));


		$this->load->model('invoices/Invoices_model');
		$data['records'] =$this->Invoices_model->get_proforma_invoice_list($from_date,$to_date);

		$this->load->view('excel_reports/export_proforma_invoice.php', $data);
	}
       
///Delete/Cancel Occupier Invoice

function view_occupier_invoice_deleteCancel()
{
	$data['title'] = "Delete/Cancel Invoices";
	$data['to'] =date('d-m-Y');
	$data['from'] =date('d-m-Y');
	$data['division_id']="";
	$data['category']="";
	$data['zone']="";
	$data['invoice_type']="5";
	$data['cancel_inv'] = $this->input->post('cancel_inv');
	$this->load->model('report_model/report_model');
	$data['pmc_divison_records']=$this->report_model->get_division_change();

	$this->load->model('category/category_model');
	$data['category_records']=$this->category_model->get_records_sort_by_order();

	$this->load->model('pmc_model/pmc_location_model');
	$data['zone_records'] =$this->pmc_location_model->get_zone_records();

	$this->load->model('occupier/occupier_model');
	//$data['records']=$this->occupier_model->get_invoice_list_with_dates();
$data['records']='';
	$data['main_content'] = 'invoices/view_occupier_invoice_deleteCancel';
	$this->load->view('includes/template', $data);
}

function get_occupier_invoice_deleteCancel()
{
	$data['title'] = "Delete/Cancel Invoices";

	$data['from'] =date('d-m-Y',strtotime($this->input->post('from')));
	$data['to'] =date('d-m-Y',strtotime($this->input->post('to')));
	$data['division_id'] = $this->input->post('division');
	$data['category'] = $this->input->post('category');
	$data['zone'] = $this->input->post('zone');
	$data['invoice_type']= $this->input->post('invoice_type');
	$data['cancel_inv'] = $this->input->post('cancel_inv');
	$this->load->model('report_model/report_model');
	$data['pmc_divison_records']=$this->report_model->get_division_change();

	$this->load->model('category/category_model');
	$data['category_records']=$this->category_model->get_records_sort_by_order();

	$this->load->model('pmc_model/pmc_location_model');
	$data['zone_records'] =$this->pmc_location_model->get_zone_records();

	$this->load->model('occupier/occupier_model');
	$data['records']=$this->occupier_model->get_invoice_list_with_dates();

	$data['main_content'] = 'invoices/view_occupier_invoice_deleteCancel';
	$this->load->view('includes/template', $data);
}

function delete_occupier_invoice()
  {
      $id = $this->input->post('post_id');
      $this->load->model('occupier/occupier_model');
      foreach($id as $val)
      {
          $msg=$this->occupier_model->delete_invoice_record($val);
      }
      echo json_encode($msg);
  }

	function cancel_occupier_invoice()
    {
        $id = $this->input->post('post_id');
        $this->load->model('occupier/occupier_model');
        foreach($id as $val)
        {
            $msg=$this->occupier_model->cancel_invoice_record($val);
        }
        echo json_encode($msg);
    }



	function export_occupier_proforma_invoice()
	{
		$this->load->model('admin/Finance_model');
		$data['finance_records'] =$this->Finance_model->get_records();

		$this->load->model('division/Pmc_division_model');
		$data['pmc_divison_records']=$this->Pmc_division_model->get_records();
		$this->load->model('pmc_model/pmc_area_model');
		$data['city_records'] =$this->pmc_area_model->get_records_sort_by_order();
		$this->load->model('invoices/Invoices_model');
		$data['category_records']=$this->Invoices_model->get_yearly_schema();
		$this->load->model('company/company_model');
		$data['sms_details']=$this->company_model->get_sms_records();

		$this->load->model('invoices/Invoices_model');
		$data['sms_msg']=$this->Invoices_model->get_invoice_template(1);
		$data['occu_location_id']=$this->input->post('occu_location_id');
		$this->load->model('pmc_model/pmc_location_model');
		$data['location_records'] =$this->pmc_location_model->get_records_sort_by_order();
	
		$this->load->model('category/category_model');
		$data['category_groups']=$this->category_model->get_records_category_master();
		$data['division_id'] =$this->input->post('division_id');
		$data['billing'] =$this->input->post('billing');
		$data['category_id'] =$this->input->post('category_id');
		$data['city_id'] =$this->input->post('city_id');
		$data['sms_template']=$this->input->post('sms_template');

		$data['category_group']=$this->input->post('category_group');
		$data['undertaking']=$this->input->post('undertaking');
		$data['btype']=$this->input->post('billing_type');
		
		//$data['city_id'] =$this->input->post('occu_schema_id');
		$data['from'] =$this->input->post('from');
		$data['from_date']=$this->input->post('from_date');
		$data['to_date']=$this->input->post('to_date');

		$from_date = date('Y-m-d',strtotime($this->input->post('from_date')));
		$to_date = date('Y-m-d',strtotime($this->input->post('to_date')));

		$data['records']=$this->Invoices_model->get_proforma_occupier_invoice($from_date,$to_date);
		// log_message('error',$this->db->last_query());
		// print_r($data['records']);
		$data['billing_on_beds'] = $this->Invoices_model->get_billing_bedswise($data['category_id']);



		$this->load->view('excel_reports/export_occupier_proforma_invoice.php', $data);
	}

	function edit_invoices_for_occupier() 
	{
		$data['title'] = "Edit Occupier Receipt";

		$data['InvoiceID']=$this->uri->segment('3');
		$id=$this->input->post('InvoiceID');
		
		$this->load->model('admin/finance_model');
        $data['temp'] =$this->finance_model->get_active_fin_year_descr();
        $data['from']=$data['temp']->from_date;
		$data['to']=$data['temp']->to_date;

		$this->load->model('invoices/Invoices_model');
		$data['receipt_details']=$this->Invoices_model->get_invoices_for_occupier_records($id);

		$data['main_content'] = 'invoices/view_generated_invoice/edit_invoices_for_occupier.php';

		$this->load->view('includes/template', $data);

	}
	function update_invoices_for_occupier()
	{		$id=$this->input->post('InvoiceID');

        $data['log_id'] ='';
		$this->load->model('invoices/Invoices_model');
		$data=$this->Invoices_model->update_invoices_for_occupier($id);

		$this->session->set_flashdata('success','Record Successfully Saved');
		redirect('invoice/show_print_direct_occupier_invoice');
	}
//////////.  registration invoices //////
	function edit_invoices_for_reg_occupier() 
	{
		$data['title'] = "Edit Occupier Receipt";

		$data['InvoiceID']=$this->uri->segment('3');
		$id=$this->input->post('InvoiceID');
		
		$this->load->model('admin/finance_model');
        $data['temp'] =$this->finance_model->get_active_fin_year_descr();
        $data['from']=$data['temp']->from_date;
		$data['to']=$data['temp']->to_date;

		$this->load->model('invoices/Invoices_model');
		$data['receipt_details']=$this->Invoices_model->get_invoices_for_occupier_records($id);

		$data['main_content'] = 'invoices/view_generated_invoice/edit_invoices_for_reg_occupier.php';

		$this->load->view('includes/template', $data);

	}
	function update_invoices_for_reg_occupier()
	{		$id=$this->input->post('InvoiceID');

        $data['log_id'] ='';
		$this->load->model('invoices/Invoices_model');
		$data=$this->Invoices_model->update_invoices_for_reg_occupier($id);

		$this->session->set_flashdata('success','Record Successfully Saved');
		redirect('invoice/show_print_registration_occupier_invoice');
	}


////
} //Main () end
?>
