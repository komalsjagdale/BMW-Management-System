<?php $page_name = basename($_SERVER['PHP_SELF']); ?>
<?php $this->load->helper('menu');
$this->load->helper('myopeningbalance'); ?>

<section class="content-header">
	<h1> Generate Certificate
		<small> </small>
	</h1>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="box box-info">
				<form class="form-horizontal" action="<?php echo base_url() . 'index.php/'; ?>occupier/get_certificate_renewal_list" id="question" method="post">
					<div class="box-body">
						<div class="form-group">
							<label class="col-sm-1 control-label">As on:</label>
							<div class="col-sm-2">
								<div class="input-group date datepicker1">
									<input type="text" class="form-control input-sm datepicker1" id="to" name="to" value="<?php echo date('d-m-Y', strtotime($to)); ?>" required autocomplete="off">
									<div class="input-group-addon"><i class="fa fa-calendar"></i></div>
								</div>
							</div>
							<label class="col-sm-1 control-label"> RO/Ward</label>
							<div class="col-sm-2">
								<select id="occu_ward" name="occu_ward" onchange="get_mpcbzone_type_info()" class="form-control col-sm-2 input-sm select2">
									<option value="">Select RO/Ward</option>
									<?php if (!empty($ward_records)) : ?>
										<?php foreach ($ward_records as $r): ?>
											<option <?php if ($r->ward_id == $occu_ward): ?> selected <?php endif; ?> value="<?php echo  $r->ward_id; ?>"><?php echo  $r->ward_name; ?></option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
							</div>
							<label class="col-sm-1 control-label"> MPCB Zone</label>
							<div class="col-sm-2">
								<select name="mpcb_zone" id="mpcb_zone" onchange="get_zone_type_info()" class="form-control col-sm-2 input-sm select2" tabindex="5">
									<option value="">Select MPCB Zone</option>
									<?php foreach ($mpcb_zone_list as $s): ?>
										<option <?php if ($s->mpcb_z_id == $mpcb_zone): ?> selected <?php endif; ?> value="<?php echo $s->mpcb_z_id ?>"><?php echo $s->mpcb_zone_name; ?></option>
									<?php endforeach; ?>
								</select>

							</div>
							<label class="col-sm-1 control-label"> Zone</label>
							<div class="col-sm-2">
								<select name="zone" id="zone" onchange="get_district_type_info()" class="form-control col-sm-2 input-sm select2">
									<option value="">Select Zone</option>
									<?php foreach ($zone_records as $r): ?>
										<option <?php if ($r->z_id == $zone): ?> selected <?php endif; ?> value="<?php echo $r->z_id; ?>"><?php echo $r->zonename; ?></option>
									<?php endforeach; ?>
								</select>

						</div>
						<div class="form-group">

							</div>
							<label class="col-sm-1 control-label">District</label>
							<div class="col-sm-2">
								<select id="city" name="city" onchange="get_taluka_type_info()" class="form-control col-sm-2 input-sm select2">
									<option value="">Select District</option>
									<?php if (!empty($city_records)) : ?>
										<?php foreach ($city_records as $r): ?>
											<option <?php if ($r->area_id == $city): ?> selected <?php endif; ?> value="<?php echo  $r->area_id; ?>"><?php echo  $r->area_name; ?></option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
							</div>
							<label class="col-sm-1 control-label"> Taluka/Area</label>
							<div class="col-sm-2">
								<select id="occu_location_id" name="occu_location_id" onchange="get_city_type_info()" class="form-control col-sm-2 input-sm select2">
									<option value="">Select Taluka/Area</option>
									<?php if (!empty($location_records)) : ?>
										<?php foreach ($location_records as $r): ?>
											<option <?php if ($r->loc_id == $occu_location_id): ?> selected <?php endif; ?> value="<?php echo  $r->loc_id; ?>"><?php echo  $r->loc_name; ?></option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
							</div>
							<label class="col-sm-1 control-label">City/Division</label>
							<div class="col-sm-2">
								<select name="division" id="division" class="form-control col-sm-2 input-sm select2">
									<option value="">Select City/Division</option>
									<?php foreach ($pmc_divison_records as $row): ?>
										<option <?php if ($row->div_id == $division_id): ?> selected <?php endif; ?> value="<?php echo  $row->div_id; ?>"><?php echo  $row->name; ?></option>
									<?php endforeach; ?>
								</select>
							</div>
							<label class="col-sm-1 control-label">Category Group </label>
							<div class="col-sm-2">
								<select class="form-control form-control-sm" id="category_group" name="category_group" tabindex="12">
									<option value="">---Select---</option>
									<?php foreach ($category_groups as $s): ?>
										<option <?php if ($s->cat_id == $category_group) echo 'selected'; ?> value="<?php echo $s->cat_id ?>"><?php echo $s->category_name; ?></option>
									<?php endforeach; ?>
								</select>
								</select>
							</div>
						</div>

				

						<div class="form-group">
						<label class="col-sm-1 control-label"> Category Type</label>
							<div class="col-sm-2">
								<select name="category" id="category" class="form-control col-sm-2 input-sm select2">
									<option value="">Select Categories </option>
									<?php foreach ($category_records as $r): ?>
										<option <?php if ($r->cat_id == $category): ?> selected <?php endif; ?> value="<?php echo $r->cat_id; ?>"><?php echo $r->category_name; ?></option>
									<?php endforeach; ?>
								</select>
							</div>
							<label class="col-sm-1 control-label">Invoice Frequency </label>
							<div class="col-sm-2">

								<select name="billing_type" id="billing_type" class="form-control col-sm-2 input-sm">
									<option value="">Select Invoice Frequency</option>
									<option <?php if (($btype) == 'YEARLY LETTER') echo 'selected'; ?> value="YEARLY LETTER">YEARLY LETTER</option>
									<option <?php if (($btype) == 'ADV LETTER') echo 'selected'; ?> value="ADV LETTER">MONTHLY ADV LETTER</option>
									<option <?php if (($btype) == 'END BILL') echo 'selected'; ?> value="END BILL">MONTHLY END BILL</option>
									<option <?php if (($btype) == 'ADV BILL') echo 'selected'; ?> value="ADV BILL">MONTHLY ADV BILL</option>
								</select>

							</div>
							<label class="control-label col-sm-1">Undertaking:</label>
														<div class="col-md-2">
															<select name="undertaking" id="undertaking" class="form-control col-sm-2 input-sm select2">
																<option value="">---Select---</option>
																<option <?php if ($undertaking == 'Government') echo "selected"; ?> value="Government">Government</option>
																<option <?php if ($undertaking == 'Private') echo "selected"; ?> value="Private">Private</option>
																<option <?php if ($undertaking == 'other') echo "selected"; ?> value="other"> Other</option>
																<option <?php if ($undertaking == 'Trust') echo "selected"; ?> value="Trust"> Trust</option>
															</select>
														</div>

							<div class="col-md-2">
								<table>
									<tr>
										<td>
											<input type="submit" id="view" value="Show" class="btn btn-sm bg-red" />
				</form>
				</td>
				<td>&nbsp;</td>
				<td>
					<form class="form-horizontal" action="<?php echo base_url() . 'index.php/'; ?>occupier/export_cerificate_renewal" id="ques1" method="post" name="ques1">
						<input type="submit" id="export" value="Export to excel" class="btn btn-sm bg-red" />
						<input type="hidden" name="to" value="<?php echo $to; ?>" />
						<input type="hidden" name="occu_ward" value="<?php echo $occu_ward; ?>" />
						<input type="hidden" name="mpcb_zone" value="<?php echo $mpcb_zone; ?>" />
						<input type="hidden" name="zone" value="<?php echo $zone; ?>" />
						<input type="hidden" name="city" value="<?php echo $city; ?>" />
						<input type="hidden" name="occu_location_id" value="<?php echo $occu_location_id; ?>" />
						<input type="hidden" name="division" value="<?php echo $division_id; ?>" />						
						<input type="hidden" name="category_group" value="<?php echo $category_group; ?>" />
						<input type="hidden" name="category" value="<?php echo $category; ?>" />
						<input type="hidden" name="billing_type" value="<?php echo $btype; ?>" />
						<input type="hidden" name="undertaking" value="<?php echo  $undertaking; ?>" />

					</form>

				</tr>
				</table>
			</div>
		</div>

		<div style="height: 500px; overflow: auto;">
			<form action="<?php echo base_url() . 'index.php/'; ?>occupier/generate_occupier_certificate" id="generate_form" method="post" name="generate_form">
				<table id="example" class="table table-bordered table-striped" width="100%" style="table-layout: fixed;font-size:11px;font-weight:bold;">
					<caption>View Renewal List</caption>
					<thead>
						<tr>
							<th style="width: 60px;">Sr.No</th>
							<th style="width: 60px;" title="Select All"><input type="checkbox" id="selectall" name="selectall" value="select_all"></th>
							<th style="width: 100px;">Occupier Code</th>
							<th style="width: 150px;">MBHM Unique Registratation No.</th>
							<th style="width: 150px;">Occupier Name</th>
							<th style="width: 100px;">City/Division</th>
							<th style="width: 150px;">Contact Person</th>
							<th style="width: 90px;">Mobile No</th>
							<th style="width: 80px;">Outward No.</th>
							<th style="width: 130px;">Certificate Issue Date </th>
							<th style="width: 130px;">Certificate Validity From Date</th>
							<th style="width: 130px;">Certificate Validity To Date</th>
							<th style="width: 130px;">BNH Issue Date</th>
							<th style="width: 130px;">BNH Expiry Date</th>
							<th style="width: 80px;">BNH Registered Bed</th>
							<th style="width: 130px;">MPCB Issue Date</th>
							<th style="width: 130px;">MPCB Expiry Date</th>
							<th style="width: 80px;">MPCB Registered Bed</th>
							<!-- <th>Certificate Expiry</th> -->
							<th style="width: 80px;">Outstanding Balance</th>

						</tr>
					</thead>
					<tbody>
						<?php
						$total = 0;
						if (!empty($records)) {
							$opening_bal = 0;
							$sales_amount = 0;
							$opening_amount = 0;
							$closing_amount = 0;
							$i = 1;
							$interest_amount = 0;
							$total = 0;
							$tds_total = 0;
							$chequereturn_bal = 0;
							$debit_total = 0;
							$credit_total = 0;
							$receipt_total = 0;
							foreach ($records as $row) {
								$this->load->helper('myopeningbalance');
								$opening_bal = calculate_opening_bal_with_type($to, $row->account_id, 3);
								//if($opening_bal<=0)
								//{
						?>
								<tr>
									<td><?php echo $i; ?></td>
									<td align=""><input type="checkbox" id="check_box" class="case" name="cust_codes[]" data_total="" value="<?php echo $row->account_id ?>"></td>
									<td class="width92px"><?php echo $row->cust_code; ?></td>
									<td class="width92px"><?php echo $row->old_cust_no; ?></td>
									<td class="width92px"><?php echo $row->occu_name;  ?></td>
									<td class="width92px"><?php echo $row->name;  ?></td>
									<td class="width92px"><?php echo $row->contact_person; ?></td>
									<td class="width92px"><?php echo $row->occu_mobile; ?></td>
									<td class="width92px"><?php echo $row->CertificateNo; ?></td>
									<td class="width92px"><?php echo date('d-m-Y', strtotime($row->CertificateDate)); ?></td>
									<td style="width92px"><?php echo date('d-m-Y', strtotime($row->CertificateFrom)); ?></td>
									<td class="width92px"><?php echo date('d-m-Y', strtotime($row->CertificateTo)); ?></td>

									<td class="width92px"><?php echo date('d-m-Y', strtotime($row->bnh_date)); ?></td>
									<td class="width92px"><?php echo date('d-m-Y', strtotime($row->bnh_tdate)); ?></td>
									<td class="width92px"><?php echo $row->bnh_beds; ?></td>
									<td class="width92px"><?php echo date('d-m-Y', strtotime($row->mpcb_date)); ?></td>
									<td class="width92px"><?php echo date('d-m-Y', strtotime($row->mpcb_valid_upto)); ?></td>

									<td class="width92px"><?php echo $row->mpcb_beds; ?></td>

									<!-- <td class="width92px"><?php echo date('d-m-Y', strtotime($row->CertificateTo)); ?></td> -->
									<td class="width92px"><?php if ($opening_bal < 0) echo $opening_bal * -1;
															else echo 0; ?> Cr</td>

								</tr>
							<?php $i++;
								//}

							} ?>
						<?php } ?>
					</tbody>
				</table>
				<label class="control-label col-sm-3"> Certificate Issue Date <span class="text-red"> * </span>:</label>
				<div class="col-md-2">
					<div class="input-group date datepicker1">
						<input type="text" class="form-control input-sm datepicker1" id="certi_issue_date" required name="certi_issue_date" value="<?php echo  date('d-m-Y') ?>" tabindex="3">
						<div class="input-group-addon"><i class="fa fa-calendar"></i></div>
					</div>
				</div>

			</form>
			<div class="col-sm-offset-6">
				<form>
					<!-- <label class="control-label col-sm-3"> Certificate Issue Date <span class="text-red"> * </span>:</label>
							<div class="col-md-2">
								<div class="input-group date datepicker1">
									<input type="text" class="form-control input-sm datepicker1" id="certi_issue_date" required name="certi_issue_date" value="<?php echo  date('d-m-Y') ?>" tabindex="3">
									<div class="input-group-addon"><i class="fa fa-calendar"></i></div>
								</div>
							</div> -->


					<input type="button" value="Generate" id="generate" class="btn bg-red" onclick="select_date();" />
				</form>
			</div>
		</div>
	</div>
	</div>
	</div>
	</div>
</section>

</div>
<script>
	//Date picker
	$('.datepicker1').datepicker({
		format: "dd-mm-yyyy",
		autoclose: true
	});

	$("#selectall").click(function() {
		$(".case").prop('checked', $(this).prop('checked'));
		$('#c_b :checked').each(function() {});
		// if all checkbox are selected, check the selectall checkbox
		// and viceversa
		$(".case").click(function() {
			if ($(".case").length == $(".case:checked").length) {
				$("#selectall").prop('checked', true);

			} else {
				$("#selectall").removeAttr("checked");

			}
		});
	});

	function select_date() {
		document.getElementById('generate_form').submit();
	}



	///////////////////////////////////////////For RO/Ward //////////////////////////////////////////////////////////////////////////

	function get_mpcbzone_type_info() {
		var occu_ward_id = document.getElementById("occu_ward").value;

		// alert (occu_ward_id);
		$.ajax({
			type: "POST",
			url: "<?php echo base_url() ?>index.php/Ajax_validation/get_mpcb_by_ward",
			data: {
				occu_ward_id: occu_ward_id
			},
			success: function(msg) {
				// alert(msg);
				document.getElementById("mpcb_zone").innerHTML = msg;
			}
		});
	}
	///////////////////////////////////////////For MPCB Zone //////////////////////////////////////////////////////////////////////////

	function get_zone_type_info() {
		var mpcb_zone_id = document.getElementById("mpcb_zone").value;

		// alert (mpcb_zone_id);
		$.ajax({
			type: "POST",
			url: "<?php echo base_url() ?>index.php/Ajax_validation/get_zone_by_mpcb",
			data: {
				mpcb_zone_id: mpcb_zone_id
			},
			success: function(msg) {
				// alert(msg);
				document.getElementById("zone").innerHTML = msg;
			}
		});
	}
	///////////////////////////////////////////For  Zone //////////////////////////////////////////////////////////////////////////

	function get_district_type_info() {
		var zone_id = document.getElementById("zone").value;

		// alert (zone_id);
		$.ajax({
			type: "POST",
			url: "<?php echo base_url() ?>index.php/Ajax_validation/get_district_by_zone",
			data: {
				zone_id: zone_id
			},
			success: function(msg) {
				// alert(msg);
				document.getElementById("city").innerHTML = msg;
			}
		});
	}

	///////////////////////////////////////////For  district //////////////////////////////////////////////////////////////////////////

	function get_taluka_type_info() {
		var city_id = document.getElementById("city").value;

		// alert (city_id);
		$.ajax({
			type: "POST",
			url: "<?php echo base_url() ?>index.php/Ajax_validation/get_taluka_by_district",
			data: {
				city_id: city_id
			},
			success: function(msg) {
				// alert(msg);
				document.getElementById("occu_location_id").innerHTML = msg;
			}
		});
	}
	///////////////////////////////////////////For Taluka //////////////////////////////////////////////////////////////////////////

	function get_city_type_info() {
		var occu_location_lid = document.getElementById("occu_location_id").value;

		// alert (occu_location_lid);
		$.ajax({
			type: "POST",
			url: "<?php echo base_url() ?>index.php/Ajax_validation/get_city_by_taluka",
			data: {
				occu_location_lid: occu_location_lid
			},
			success: function(msg) {
				// alert(msg);
				document.getElementById("division").innerHTML = msg;
			}
		});
	}
</script>