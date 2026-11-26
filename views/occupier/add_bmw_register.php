

<section class="content-header">
	<h1>
		Occupier Registration
		<small>add new</small>
	</h1>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="box box-info">
				<form class="form-horizontal" method="post" action="<?php echo base_url() . 'index.php/'; ?>Occupier/add_occupier" id="addbmw">
					<div class="box-body">
						<div class="form-group col-md-12">
							<label class="control-label col-sm-1">Occupier Code:</label>
							<div class="col-md-2">
								<input type="text" value="" id="cust_code" name="cust_code" class="form-control input-sm" tabindex="1" readonly/>
							</div>


							<label class="control-label col-sm-1"> Registration Date <span class="text-red"> * </span>:</label>
							<div class="col-md-2">
								<div class="input-group date datepicker1">
									<input type="text" class="form-control input-sm datepicker1" id="occu_regi_date" name="occu_regi_date" value="<?php echo  date('d-m-Y') ?>" tabindex="3">
									<div class="input-group-addon"><i class="fa fa-calendar"></i></div>
								</div>
							</div>
							<label class="control-label col-sm-1">Activation Date :</label>
							<div class="col-md-2">
								<div class="input-group date datepicker1">
									<input type="text" class="form-control input-sm datepicker1" id="occu_acti_date" name="occu_acti_date" value="<?php echo  date('d-m-Y') ?>" onclick="validate_date();" tabindex="2">
									<div class="input-group-addon"><i class="fa fa-calendar"></i></div>
								</div>
							</div>

							<?php $end = date('d-m-Y', strtotime('+1 years')); ?>
							<label class="control-label col-sm-1">Registration Till Date<span class="text-red"> * </span>:</label>
							<div class="col-md-2">
								<div class="input-group date datepicker1">
									<input type="text" class="form-control input-sm datepicker1" id="reg_till_date" name="reg_till_date" value="<?php echo $end; ?>" tabindex="4">
									<div class="input-group-addon"><i class="fa fa-calendar"></i></div>
								</div>
							</div>

						</div>
						<div class="form-group col-md-12">
							<label class="control-label col-sm-1">Reg No:</label>
							<div class="col-md-2">
								<input type="text" name="cust_no" id="cust_no" class="form-control" value="<?php echo $cust_no ?>" tabindex="5" readonly />
							</div>
							<label class="control-label col-sm-1"> Category Group<span class="text-red"> * </span>:</label>
							<div class="col-md-2">
								<select class="form-control form-control-sm" id="category_group" name="category_group" onchange="get_HCF_info(); get_cust_code(); " tabindex="12" required>
									<option value="">---Select---</option>
									<?php foreach ($category_groups as $s): ?>
										<option value="<?php echo $s->cat_id ?>"><?php echo $s->category_name; ?></option>
									<?php endforeach; ?>
								</select>
							</div>
							<label class="control-label col-sm-1">HCU Gov<span class="text-red"> * </span>:</label>
							<div class="col-md-2">
								<select class='form-control' id="cpcb_hcf_type" name="cpcb_hcf_type" onchange="get_cate_type_info(); get_uid_info(); "tabindex="13" required>
									<option value=''>---Select---</option>
									<?php foreach ($cpcb_hcf_type as $t): ?>
										<option value="<?php echo $t->hcf_type ?>"><?php echo $t->hcf_type . ' ' . $t->hcf_type_name; ?></option>
										<!-- <option <?php if ($r->hcf_type == $row->hcf_type) echo 'selected' ?> value="<?php echo $r->hcf_type ?>"><?php echo $r->hcf_type . ' ' . $r->hcf_type_name; ?></option> -->
										<?php endforeach; ?>
								</select>
							</div>
							<label class="control-label col-sm-1">Category Type<span class="text-red"> * </span>:</label>
							<div class="col-md-2">
								<select name="category_id" id="category_id"  class="form-control form-control-sm" tabindex="14" required>
									<option value="">---Select---</option>
									<?php foreach ($category_records as $r): ?>
										<option value="<?php echo $r->cat_id ?>"><?php echo $r->category_type_name ?></option>
									<?php endforeach; ?>
								</select>
							</div>

							
						</div>




				

						<!--<label class="control-label col-sm-1">Multiple Category:</label>
					<div class="col-md-2">
						<select  name="multiple_category" id="multiple_category" class="form-control" onchange="visible();">
							<option value="">---Select---</option>
							<option value="1">Yes</option>
							<option value="0">No</option>
						</select>
					</div>
					-->


						<div class="form-group">
							
							<label class="control-label col-sm-1">MBHM 5 Digit Code :</label>
							<div class="col-md-2">
								<input type="text" class="form-control input-sm" id="mbhm_5digit_no" name="mbhm_5digit_no" tabindex="17">
							</div>
							<label class="control-label col-sm-1">MPCB Uid</label>
							<div class="col-md-2">
								<input type="text" class="form-control input-sm" id="codestring" name="codestring" tabindex="18">
							</div>
							<label class="control-label col-sm-1">GST NO:</label>
								<div class="col-sm-2">
									<input type="text" id="gst_number" name="gst_number" class="form-control input-sm" tabindex="19" />
								</div>

								<label class="control-label col-sm-1">PAN NO:</label>
								<div class="col-sm-2">
									<input type="text" id="pan_number" value="" name="pan_number" class="form-control input-sm" tabindex="20" />
								</div>
						</div>
						<div class="form-group">
							<label class="control-label col-sm-1">MBHM Uid :</label>
							<div class="col-md-2">
								<input type="text" class="form-control input-sm" id="mbhm_uid" name="mbhm_uid" tabindex="21">
							</div>
							<label class="control-label col-sm-1">Spcb No :</label>
							<div class="col-md-2">
								<input type="text" class="form-control input-sm" id="spcb_no" name="spcb_no" tabindex="17">
							</div>

						</div>
						<!-- <div class="form-group">
						<label class="control-label col-sm-1">GST NO:</label>
								<div class="col-sm-2">
									<input type="text" id="gst_number" name="gst_number" class="form-control input-sm" tabindex="19" />
								</div>

								<label class="control-label col-sm-1">PAN NO:</label>
								<div class="col-sm-2">
									<input type="text" id="pan_number" value="" name="pan_number" class="form-control input-sm" tabindex="20" />
								</div>
						</div> -->

					</div>

					<div class="box box-info">
						<div class="box-body">
							<div class="form-group col-md-12">
								<label class="control-label col-sm-1">Occupier Name<span class="text-red"> * </span>:</label>
								<div class="col-md-5">
									<input type="text" id="occu_name" name="occu_name" onchange="get_uid_info()" class="form-control input-sm" value="" required tabindex="21" />
								</div>
								<!--
					<label class="control-label col-sm-1">Built-Up-Area(sq.ft):</label>
					<div class="col-md-2">
						<input type="text" id="occu_builtarea"  name="occu_builtarea" class="form-control input-sm" />
					</div>
					-->
								<label class="control-label col-sm-1">Address1:</label>
								<div class="col-md-2">
									<input type="text" id="occu_add1" name="occu_add1" class="form-control input-sm" value=""  tabindex="22" />
								</div>
								<label class="control-label col-sm-1">Address2 :</label>
								<div class="col-md-2">
									<input type="text" id="occu_add2" name="occu_add2" class="form-control input-sm" value="" tabindex="23" />
								</div>
								
							</div>

							<div class="form-group col-md-12">
							<label class="control-label col-sm-1">Address3 <span class="text-red"> * </span>:</label>
								<div class="col-md-2">
									<input type="text" id="occu_add3" name="occu_add3" class="form-control input-sm" value="" tabindex="24" required/>
								</div>
								<!-- <label class="control-label col-sm-1">Address4 :</label>
								<div class="col-md-2">
									<input type="text" id="occu_add4" name="occu_add4" class="form-control input-sm" value="" tabindex="34" />
								</div> -->
								<label class="control-label col-sm-1">Pincode:</label>
								<div class="col-md-2">
									<input type="text" id="occu_pin" name="occu_pin" onkeypress="return isNumber(event);" onchange="get_uid_info()" class="form-control input-sm" value="" pattern="\d{6,6}" maxlength="6" tabindex="25" />
								</div>
								<label class="control-label col-sm-1">City/Division<span class="text-red">* </span>:</label>
								<div class="col-md-2">
									<select name="occu_division" id="occu_division" required class="form-control select2" tabindex="6" onchange="get_division_info(); get_cust_code();">
										<option value="">---Select---</option>
										<?php foreach ($pmc_divison_records as $r): ?>
											<option value="<?php echo $r->div_id ?>"><?php echo $r->name ?></option>
										<?php endforeach; ?>
									</select>
								</div>
								<label class="control-label col-sm-1">Taluka/Area<span class="text-red"> * </span>:</label>
								<div class="col-md-2">
									<select name="occu_location_id" id="occu_location_id" required class="form-control " tabindex="7">
										<option value="">---Select---</option>
										<?php foreach ($location_records as $r): ?>
											<option value="<?php echo $r->loc_id ?>"><?php echo $r->loc_name ?></option>
										<?php endforeach; ?>

									</select>
								</div>

							</div>
							<div class="form-group col-md-12">

								<label class="control-label col-sm-1">District<span class="text-red"> * </span>:</label>
								<div class="col-md-2">
									<select name="occu_area" id="occu_area" required class="form-control " tabindex="8">
										<option value="">---Select---</option>
										<?php if (!empty($area_records)) : ?>
											<?php foreach ($area_records as $r): ?>
												<option value="<?php echo $r->area_id ?>"><?php echo $r->area_name ?></option>
											<?php endforeach; ?>
										<?php endif; ?>
									</select>
								</div>
								<label class="control-label col-sm-1">Zone<span class="text-red"> * </span>:</label>
								<div class="col-md-2">
									<select name="zone_id" id="zone_id" required class="form-control" tabindex="9">
										<option value="">---Select---</option>
										<?php foreach ($zone_list as $r): ?>
											<option value="<?php echo $r->z_id ?>"><?php echo $r->zonename; ?></option>
										<?php endforeach; ?>
									</select>
								</div>
								<label class="control-label col-sm-1"> MPCB Zone<span class="text-red"> * </span>:</label>
								<div class="col-md-2">
									<select name="mpcb_zone_id" id="mpcb_zone_id" class="form-control" tabindex="10" required>
										<option value="">---Select---</option>
										<?php foreach ($mpcb_zone_list as $s): ?>
											<option value="<?php echo $s->mpcb_z_id ?>"><?php echo $s->mpcb_zone_name; ?></option>
										<?php endforeach; ?>
									</select>
								</div>

								<label class="control-label col-sm-1">RO/Ward<span class="text-red"> * </span>:</label>
								<div class="col-md-2">
									<select name="occu_ward" id="occu_ward" class="form-control" tabindex="11" required>
										<option value="">---Select---</option>
										<?php foreach ($ward_records as $r): ?>
											<option value="<?php echo $r->ward_id ?>"><?php echo $r->ward_name ?></option>
										<?php endforeach; ?>
									</select>
								</div>
							</div>
							<div class="form-group col-md-12">
								<label class="control-label col-sm-1">Route<span class="text-red"> * </span>:</label>
								<div class="col-md-5">
									<select name="occu_route_id[]" id="occu_route_id" class="form-control select2" multiple  tabindex="26" required>
										<option value="">---Select---</option>
										<?php foreach ($routes_records as $r): ?>
											<option value="<?php echo $r->route_master_id ?>"><?php echo $r->route_name ?></option>
										<?php endforeach; ?>
									</select>
								</div>
								
					
								<label class="control-label col-sm-1">Latitude :</label>
							<div class="col-md-2">
								<input type="text" name="latitude" id="latitude" class="form-control input-sm" tabindex="26" >
							</div>
							<label class="control-label col-sm-1">Longitude :</label>
							<div class="col-md-2">
								<input type="text" name="longitude" id="longitude" class="form-control input-sm" tabindex="26" >
							</div>
							</div>
							<label class="control-label col-sm-1">Village/Area:</label>
						<div class="col-md-2">
							<select  name="city" id="city"   class="form-control select2" tabindex="28"  >
						     	<option value="">---Select---</option>
						     	 <?php foreach($pmc_village_records as $r):?>
								<option value="<?php echo $r->city_name?>" ><?php echo $r->city_name?></option>
							 	<?php endforeach;?>
						    </select>
							</div>

							<!--<div id="a_parent" class="form-group col-md-12" style="display: none">
					<label class="control-label col-sm-1">Area:</label>
					<div class="col-md-2">
						<input type="text" id="a_area"  name="a_area" class="form-control input-sm" value="" readonly=""/>
					</div>

					<label class="control-label col-sm-1">City:</label>
					<div class="col-md-2">
						<input type="text" id="a_city"  name="a_city" class="form-control input-sm" value="" readonly=""/>
					</div>
					<label class="control-label col-sm-1">Route:</label>
					<div class="col-md-2">
						<input type="text" id="a_route"  name="a_route" class="form-control input-sm" value="" readonly=""/>
					</div>
				</div>-->

						</div>
						<div class="box box-info">
							<div class="box-body">

								<div class="form-group col-md-12">
									<label class="control-label col-sm-1">Billing Schema<span class="text-red"> * </span>:</label>
									<div class="col-md-2">
										<select name="occu_schema_id" id="occu_schema_id" class="form-control select2" tabindex="27">
											<option value="">---Select---</option>

										</select>
									</div>
									<label class="control-label col-sm-1">Billing Bedwise:</label>
									<div class="col-md-2">
										<input type="text" id="billing_bedwise" name="billing_bedwise" class="form-control input-sm" readonly="" tabindex="28" />
									</div>
									<label class="control-label col-sm-1">Rate:</label>
									<div class="col-md-2">
										<input type="text" id="bed_rate" name="bed_rate" class="form-control input-sm" readonly="" tabindex="29" />
									</div>
									<label class="control-label col-sm-1">Billing Freq:</label>
									<div class="col-md-2">
										<input type="text" id="billing_freq" name="billing_freq" class="form-control input-sm" tabindex="30" readonly="" />
									</div>

								</div>
							</div>


							<div class="box box-info">
								<div class="box-body">
									<div class="form-group col-md-12">
										<table class="table table-bordered table-hover" id="tab_logic2" width="100px">
											<thead>
												<tr class="headings">
													<th width="15%">General/ Other Bed</th>
													<th width="15%">Maternity</th>
													<th width="15%">Icu/Nicu bed</th>
													<th width="15%">Special Beds</th>
													<th width="15%">Total Beds</th>
													<th width="15%">Chargeable Beds</th>


												</tr>
											</thead>
											<tbody>
												<tr>
													<td>
														<input type="number" id="general_bed" name="general_bed" class="form-control input-sm" tabindex="31" onblur="calculate_bed_amount()" />
													</td>
													<td>
														<input type="number" id="maternity" name="maternity" class="form-control input-sm" tabindex="32" onblur="calculate_bed_amount()" />

													</td>
													<td>
														<input type="number" id="icu_bed" name="icu_bed" class="form-control input-sm" tabindex="33" onblur="calculate_bed_amount()" />
													</td>
													<td>
														<input type="number" id="special_beds" name="special_beds" class="form-control input-sm" tabindex="34" onblur="calculate_bed_amount()" />
													</td>
													<td>
														<input type="number" id="beds" name="beds" class="form-control input-sm" tabindex="35" />
													</td>
													<td>
														<input type="number" id="chargeable_beds" name="chargeable_beds" class="form-control input-sm" tabindex="36" />

													</td>

												</tr>
											</tbody>
										</table>
									</div>
									<div class="form-group col-md-12">
													<table class="table table-bordered table-hover" id="mpcb" width="100px">
														<thead>
															<tr class="headings">
																<th width="15%">MPCB Auth No</th>
																<th width="15%">MPCB Issue Date</th>
																<th width="15%"> From Date</th>
																<th width="15%">Valid Till Date</th>
																<th width="15%">Beds</th>
															</tr>
														</thead>
														<tbody>
															<tr>
																<td>
																	<input type="text" id="mpcb_auth_no" name="mpcb_auth_no" class="form-control input-sm" value="" tabindex="37" />
																</td>
																<td>
																	<div class="input-group date datepicker1">
																		<input type="text" class="form-control input-sm datepicker1" id="mpcb_date" name="mpcb_date" value="" tabindex="38">
																		<div class="input-group-addon"><i class="fa fa-calendar"></i></div>
																	</div>
																</td>
																<td>
																	<div class="input-group date datepicker1">
																		<input type="text" class="form-control input-sm datepicker1" id="mpcb_from_date" name="mpcb_from_date" value="" tabindex="39">
																		<div class="input-group-addon"><i class="fa fa-calendar"></i></div>
																	</div>
																</td>
																<td>
																	<div class="input-group date datepicker1">
																		<input type="text" class="form-control input-sm datepicker1" id="mpcb_valid_upto" name="mpcb_valid_upto" value="" tabindex="40">
																		<div class="input-group-addon"><i class="fa fa-calendar"></i></div>
																	</div>
																</td>
																<td>
																	<input type="number" id="mpcb_beds" name="mpcb_beds" class="form-control input-sm" value="" tabindex="41" />
																</td>
															</tr>
														</tbody>
													</table>
												</div>
												<div class="form-group col-md-12">
													<table class="table table-bordered table-hover" id="bnh" width="100px">
														<thead>
															<tr class="headings">
																<th width="15%">BNH Reg No</th>
																<th width="15%">BNH Issue Date </th>
																<th width="15%">BNH From Date</th>
																<th width="15%">Valid Till Date</th>
																<th width="15%">BNH Beds</th>
															</tr>
														</thead>
														<tbody>
															<tr>
																<td>
																	<input type="text" id="bnh_no" name="bnh_no" class="form-control input-sm" value="Not Applicable" tabindex="42" />
																</td>
																<td>
																	<div class="input-group date datepicker1">
																		<input type="text" class="form-control input-sm datepicker1" id="bnh_date" name="bnh_date" value="" tabindex="43">
																		<div class="input-group-addon"><i class="fa fa-calendar"></i></div>
																	</div>
																</td>
																<td>
																	<div class="input-group date datepicker1">
																		<input type="text" class="form-control input-sm datepicker1" id="bnh_from_date" name="bnh_from_date" value="" tabindex="44">
																		<div class="input-group-addon"><i class="fa fa-calendar"></i></div>
																	</div>
																</td>
																<td>
																	<div class="input-group date datepicker1">
																		<input type="text" class="form-control input-sm datepicker1" id="bnh_valid_upto" name="bnh_valid_upto" value="" tabindex="45">
																		<div class="input-group-addon"><i class="fa fa-calendar"></i></div>
																	</div>
																</td>
																<td>
																	<input type="number" id="bnh_beds" name="bnh_beds" class="form-control input-sm" value="" tabindex="46" />
																</td>
															</tr>
														</tbody>
													</table>
												</div>


								</div>





								<div class="box box-info">
									<div class="box-body">
										<div class="form-group col-md-12">
											<table class="table table-bordered table-hover" id="dr" width="100px">
												<thead>
													<tr class="headings">
														<th width="15%">Dr Name <span class="text-red"> * </span></th>
														<th width="15%">Designation</th>
														<th width="15%"> Qualification</th>
														<th width="15%">Medical Asscociation</th>
														<th width="15%">Residential Addr</th>

													</tr>
												</thead>
												<tbody>
													<tr>
														<td>
															<input type="text" id="drname" name="drname" class="form-control input-sm" tabindex="47" required/>
														</td>
														<td>
															<input type="text" id="dr_designation" name="dr_designation" class="form-control input-sm"  tabindex="48" placeholder="Doctor Designation" />

														</td>
														<td>
															<select class='form-control select2' id="qual" name="qual[]" multiple="multiple" class="small_textbar" tabindex="49">
																<?php if (!empty($qualification_records)) : ?>
																	<?php foreach ($qualification_records as $r): ?>
																		<option value="<?php echo $r->qual_id ?>"><?php echo $r->qual_name; ?></option>
																	<?php endforeach; ?>
																<?php endif; ?>
															</select>
														</td>
														<td>
															<select class='form-control select2' id="assoc" name="assoc[]" multiple="multiple" tabindex="50">
																<?php foreach ($medical_records as $r): ?>
																	<option value="<?php echo $r->document_id ?>"><?php echo $r->name; ?></option>
																<?php endforeach; ?>
															</select>
														</td>
														<td>
															<textarea id="dr_address" name="dr_address" class="form-control input-sm" tabindex="51"> </textarea>
														</td>
													</tr>
												</tbody>
											</table>
										</div>

										<div class="form-group col-md-12">
											<table class="table table-bordered table-hover" id="dr1" width="100px">
												<thead>
													<tr class="headings">
														<th width="15%">Degree Reg No</th>
														<th width="15%">Dr. Birth Date</th>
														<th width="15%">Mobile No</th>
														<th width="15%">Whatsapp No</th>
														<th width="15%">Email</th>

													</tr>
												</thead>
												<tbody>
													<tr>
														<td>
															<input type="text" id="dr_reg_no" name="dr_reg_no" class="form-control input-sm" value="" tabindex="52" />
														</td>
														<td>
															<div class="input-group date datepicker1">
																<input type="text" class="form-control input-sm datepicker1" id="dr_birth_date" name="dr_birth_date" value="<?php echo  date('d-m-Y') ?>" onclick="validate_date();" tabindex="53">
																<div class="input-group-addon"><i class="fa fa-calendar"></i></div>
															</div>
														</td>
														<td>
															<input type="text" id="occu_mobile" name="occu_mobile" class="form-control input-sm" maxlength="10" minlength="10" tabindex="54" />
														</td>
														<td>
															<input type="text" id="occu_mobile1" name="occu_mobile1" class="form-control input-sm" maxlength="10" minlength="10" tabindex="55" />
														</td>
														<td>
															<input type="email" id="occu_email" name="occu_email" class="form-control input-sm" multiple="multiple" tabindex="56" />
														</td>

													</tr>
												</tbody>
											</table>
										</div>

									</div>



									<div class="box box-info">
										<div class="box-body">
											<div class="form-group col-md-12">
												<table class="table table-bordered table-hover" id="tab_logic1" width="100px">
													<thead>
														<tr class="headings">
															<th width="5%">Sr</th>
															<th width="15%">Contact Person</th>
															<th width="15%">Birth Date</th>
															<th width="15%">Mobile No</th>
															<th width="15%">Whatsapp No</th>
															<th width="15%">Email</th>
															<th width="15%">Type</th>

															<!-- <th width="40%">Category</th>
								<th width="60%">Billing Schema</th> -->
														</tr>
													</thead>
													<tbody>
														<tr id='addr0'>
															<td>1</td>
															<td>
																<input type="text" id="contact_person0" name="contact_person[]" class="form-control input-sm" value="" tabindex="57" />
															</td>
															<td>
																<div class="input-group date datepicker1">
																	<input type="text" class="form-control input-sm datepicker1" id="cp_birth_date0" name="cp_birth_date[]" value="<?php echo  date('d-m-Y') ?>" onclick="validate_date();" tabindex="58">
																	<div class="input-group-addon"><i class="fa fa-calendar"></i></div>
																</div>
															</td>
															<td>
																<input type="text" id="cp_mobile0" name="cp_mobile[]" class="form-control input-sm" maxlength="10" minlength="10" tabindex="59" />
															</td>
															<td>
																<input type="text" id="cp_mobile10" name="cp_mobile1[]" class="form-control input-sm" maxlength="10" minlength="10" tabindex="60" />
															</td>
															<td>
																<input type="email" id="cp_email0" name="cp_email[]" class="form-control input-sm" multiple="multiple" tabindex="61" />
															</td>
															<td>
																<select name="cp_type[]" id="cp_type0" class="form-control select2" tabindex="62">
																	<option value="">---Select---</option>
																	<option value="Doctor">Doctor</option>
																	<option value="Waste manager">Waste Manager</option>
																	<option value="Account manager">Account Manager</option>
																	<option value="Contact Person">Contact Person</option>

																</select>
															</td>
															<td>
																<a id="add_row1" title="Add" class="btn btn-sm bg-green"><span class="fa fa-plus"></span></a>
																<a id='delete_row1' title="Delete" class="btn btn-sm bg-red"><span class="fa fa-trash"></span></a>
															</td>
														</tr>
														<tr id='addr1'></tr>
													</tbody>
												</table>
											</div>
										</div>


												<!-- <div class="form-group col-md-12">
												<label class="control-label col-sm-1">Notes:</label>
												<div class="col-md-5">
													<textarea class="form-control" name="occu_remark" id="occu_remark" tabindex="66"></textarea>
												</div>
											</div> -->


											<div class="box box-info">
												<div class="box-body">
													<div class="form-group col-md-12">
														<label class="control-label col-sm-1">HCF Rating <span class="text-red"> * </span>:</label>
														<div class="col-md-2">
															<select name="rating_id" id="rating_id" class="form-control" tabindex="63" required>
																<option value="">---Select---</option>
																<?php foreach ($occu_ratings as $r): ?>
																	<option value="<?php echo $r->rating_id ?>"><?php echo $r->rating_name; ?></option>
																<?php endforeach; ?>
															</select>
														</div>
														<label class="control-label col-sm-1"> Satelite Station:</label>
														<div class="col-md-2">
															<input type="text" name="satelite_station" id="satelite_station" class="form-control input-sm" tabindex="64"  />
														</div>
														<!--
					<label class="control-label col-sm-1">CE Act No :</label>
					<div class="col-md-2">
						<input type="text" id="occu_ce_act_no"  name="occu_ce_act_no" class="form-control input-sm" />
					</div>
					-->
														<label class="col-sm-1 control-label">Vehicle Frequency :</label>
														<div class="col-md-2">
															<select name="vehicle_frequency" id="vehicle_frequency" class="form-control" tabindex="65">
																<option value="">Select</option>
																<option value="1">Alternate</option>
																<option value="2">Self Deposit </option>
																<option value="3"> Phone Calls</option>
															</select>
														</div>
														<label class="control-label col-sm-1">Tax Category <span class="text-red"> * </span>:</label>
														<div class="col-md-2">
															<select name="taxcategory" id="taxcategory" class="form-control " onchange="get_inv_frequency()" tabindex="68"  required>
																<option value="">---Select---</option>
																<option value="SLAB-1">SLAB-1</option>
																<option value="NILL TAX FOR GOV">NILLTAX FOR GOV</option>
																<option value="STANDARD TAX"> STANDARD TAX</option>

															</select>
														</div>

													</div>



													<div class="form-group col-md-12">

														<!-- <label class="control-label col-sm-1">DP/NH Type<span class="text-red"> * </span>:</label>
														<div class="col-md-2">
															<select name="occu_typofest" id="occu_typofest" class="form-control" tabindex="18">
																<option value="">---Select---</option>
																<?php foreach ($pmc_type_of_estb_records as $r): ?>
																	<option value="<?php echo $r->estid ?>"><?php echo $r->est_type ?></option>
																<?php endforeach; ?>
															</select>
														</div> -->

														<label class="control-label col-sm-1">Leave Days :</label>
														<div class="col-md-2">
															<input type="text" name="leave_days" id="leave_days" value="<?php echo 0 ?>" class="form-control input-sm" tabindex="66" />
														</div>
														<label class="control-label col-sm-1">Leave Month</label>
														<div class="col-md-2">
															<div class="input-group date datepicker2">
																<input type="text" class="form-control input-sm datepicker2" id="leave_month" name="leave_month" value="" tabindex="67">
																<div class="input-group-addon"><i class="fa fa-calendar"></i></div>
															</div>
														</div>
														<label class="control-label col-sm-1">Undertaking:</label>
														<div class="col-md-2">
															<select name="undertaking" id="undertaking" class="form-control " tabindex="68">
																<option value="">---Select---</option>
																<option value="Government">Government</option>
																<option value="Private">Private</option>
																<option value="other"> Other</option>
																<option value="Trust"> Trust</option>

															</select>
														</div>
														

														<label class="col-sm-1 control-label">Invoice Frequency <span class="text-red"> * </span>:</label>
														<div class="col-md-2">
															<select name="invoice_frequency" id="invoice_frequency" class="form-control" tabindex="65" required>
																<option value="">Select</option>
																<option value="YEARLY LETTER"> YEARLY LETTER</option>
																<option value="ADV LETTER">MONTHLY ADV LETTER</option>
																<option value="END BILL">MONTHLY END BILL </option>
																<option value="ADV BILL">MONTHLY ADV BILL</option>
															</select>
														</div>


													</div>
													<div class="form-group col-md-12">

														<label class="control-label col-sm-1">Occupier Parent<span class="text-red"> * </span>:</label>
														<div class="col-md-2">
															<select name="occu_parent" id="occu_parent" class="form-control select2" tabindex="69">
																<option value="0">Self</option>
																<?php foreach ($occu_parent as $r): ?>
																	<option value="<?php echo $r->occupier_id ?>"><?php echo $r->occu_name ?></option>
																<?php endforeach; ?>
															</select>
														</div>
														<label class="control-label col-sm-1">Working Time<span class="text-red"> *</span> :</label>
														<div class="col-md-2">
															<select name="working_time[]" id="working_time" class="form-control select2" multiple tabindex="70">
																<option value="">---Select---</option>
																<?php foreach ($time as $r): ?>
																	<option value="<?php echo $r->id ?>"><?php echo $r->working_time ?></option>
																<?php endforeach; ?>
															</select>
														</div>
														<label class="control-label col-sm-1">Certificate Type :</label>
														<div class="col-md-2">
															<select name="is_covid" id="is_covid" class="form-control " tabindex="71">
																<option value="1">Covid</option>
																<option selected value="0">Regular/Standared</option>
																<option value="2">Provisional</option>
															</select>
														</div>
														<label class="control-label col-sm-1">Bill Print :</label>
														<div class="col-md-2">
															<select name="bill_print" id="bill_print" class="form-control " tabindex="72">
																<option value="1">NO</option>
																<option value="0">Yes</option>

															</select>
														</div>

													</div>

													<div class="form-group col-md-12">
														<label class="control-label col-sm-1">Notes:</label>
														<div class="col-md-5">
															<textarea class="form-control" name="occu_remark" id="occu_remark" tabindex="73"></textarea>
														</div>
													</div>
												</div>



												<!-- 
	<div class="box box-info">
				<div class="box-body">
				<div class="form-group col-md-12">
							<label class="control-label col-sm-1">MPCB Number:</label>
					<div class="col-md-2">
						<input type="text" id="mpcb_no"  name="mpcb_no" class="form-control input-sm" value=""  />
					</div>
					<label class="control-label col-sm-1">BMW Category:</label>
					<div class="col-md-2">
						<input type="text" id="bmw_category"  name="bmw_category" class="form-control input-sm" value=""  />
					</div>
					<label class="control-label col-sm-1">Waste Quantity:</label>
					<div class="col-md-2">
						<input type="text" id="bmw_waste_qty"  name="bmw_waste_qty" class="form-control input-sm" value=""  />
					</div> 
				</div>			
				<div class="form-group col-md-12">

					<label class="control-label col-sm-1">Foundation Date :</label>
					<div class="col-md-2">
						<div class="input-group date datepicker1">
									<input type="text" class="form-control input-sm datepicker1" id="occu_foundation_date" name="occu_foundation_date" value="<?php echo  date('d-m-Y') ?>" onchange="validate_date();">
										<div class="input-group-addon"><i class="fa fa-calendar"></i></div>
						</div>
					</div>
				</div>
				</div>
				</div> -->


												<div class="box box-info">
													<!--	Occupier Marathi add start--->
													<center style="padding-top:2px;"><b>Add Occupier name and address in local language</b></center>
													<div class="box-body">

														<div class="form-group col-md-12">
															<label class="control-label col-sm-1">Occupier Name <span class="text-red"> * </span>:</label>
															<div class="col-md-5">
																<input type="text" name="occu_name_marathi" id="occu_name_marathi" required class="form-control input-sm" tabindex="74" />
															</div>

															<label class="control-label col-sm-1">Address1:</label>
															<div class="col-md-5">
																<input type="text" name="occu_add1_marathi" id="occu_add1_marathi"  class="form-control input-sm" tabindex="75" />
															</div>
														</div>

														<div class="form-group col-md-12">
															<label class="control-label col-sm-1">Address2:</label>
															<div class="col-md-2">
																<input type="text" name="occu_add2_marathi" id="occu_add2_marathi" class="form-control input-sm" tabindex="76" />
															</div>
															<label class="control-label col-sm-1">Address3:</label>
															<div class="col-md-2">
																<input type="text" name="occu_add3_marathi" id="occu_add3_marathi" class="form-control input-sm" tabindex="77" />
															</div>
															<label class="control-label col-sm-1">Address4:</label>
															<div class="col-md-2">
																<input type="text" name="occu_add4_marathi" id="occu_add4_marathi" class="form-control input-sm" tabindex="78" />
															</div>
															<label class="control-label col-sm-1">Pincode <span class="text-red"> * </span>:</label>
															<div class="col-md-2">
																<input type="text" name="occu_pin_marathi" id="occu_pin_marathi" class="form-control input-sm" maxlength="6" tabindex="79" />
															</div>
														</div>

														<div class="form-group col-md-12">
															<label class="control-label col-sm-1">City :</label>
															<div class="col-md-2">
																<input type="text" name="occu_area_marathi" id="occu_area_marathi"  class="form-control input-sm" tabindex="80" />
															</div>
														</div>



														<!--	Occupier Marathi add end	--->
														<div class="form-group col-md-12">
															<label class="control-label col-sm-1"></label>
															<div class="col-md-2">
																<input type="hidden" class="form-control input-sm datepicker1" id="date" name="date" value="<?php echo  date('d-m-Y') ?>" tabindex="81">
															</div>
														</div>

														<div class="form-group">
															<div class="col-md-2 col-md-offset-6">
																<button tabindex="82" type="submit" id="add" name="submit" class="btn bg-red" onclick="add_route_detail_alert()" >Submit </button>

															</div>
														</div>

													</div>
												</div>


											</div>


				</form>
			</div>
		</div>
	</div>
	</div>
</section>
</div>


<script>
	//Initialize Select2 Elements
	$(".select2").select2();

	//Date picker
	$('.datepicker1').datepicker({
		format: "dd-mm-yyyy",
		autoclose: true
	});

	$('.datepicker2').datepicker({
		format: "MM-yyyy",
		autoclose: true
	});

	$(function() {
		/* $('#category_id').change(function() {
			if ($('#occu_division').val() != '') {
				var age = {
					category_id: $('#category_id').val(),
					div_id: $('#occu_division').val()
				};
				$.ajax({
					url: "<?php echo site_url('Occupier/get_occupier_code'); ?>",
					type: 'POST',
					data: age,
					success: function(msg) {

						$('#cust_code').val(msg);
					}
				});
			}
		}); /// end of occu_schema_id onchnage fuctn

		$('#occu_division').change(function() {
			if ($('#category_id').val() != '') {
				var age = {
					category_id: $('#category_id').val(),
					div_id: $('#occu_division').val()
				};
				$.ajax({
					url: "<?php echo site_url('Occupier/get_occupier_code'); ?>",
					type: 'POST',
					data: age,
					success: function(msg) {

						$('#cust_code').val(msg);
					}
				});
			}
		});
*/

		$('#category_group').change(function() {

			var occu_division = document.getElementById("occu_division").value;
			var category_group = document.getElementById("category_group").value;

			/*-------------------------To check category is already exists for selected parent (start)-------------------------------*/

			var occu_parent = document.getElementById("occu_parent").value;
			var occu_name = document.getElementById("occu_name").value;

			/*if(occu_parent!='' || occu_parent!=0)
{
	$.ajax({
		url: "<?php echo site_url('Ajax_validation/check_cat_exists_in_parent_occupier'); ?>",
		type: 'POST',
		data: {occu_division:occu_division, category_id:category_id,occu_parent:occu_parent,occu_name:occu_name},
		success: function(msg)
		{
			if(msg==1)
				{
					alert('Category already exists for selected parent occupier');
					$('#occu_schema_id').html('');
					$('#category_id').html('');
				}
		}
	});
}*/
			/*-------------------------To check category is already exists for selected parent (end)-------------------------------*/

			$.ajax({
				url: "<?php echo site_url('Ajax_validation/get_billing_schema'); ?>",
				type: 'POST',
				data: {
					occu_division: occu_division,
					occu_schema_id: category_group

				},
				success: function(msg) {
					if (msg == 0) {
						alert('Please Create Billing Schema For selected Division & category');
						$('#occu_schema_id').html('');
					} else {
						$("#occu_schema_id").html(msg);
					}
				}
			});
		});

		$('#occu_schema_id').change(function() {
			var occu_schema_id = document.getElementById("occu_schema_id").value;
			//alert(occu_schema_id);
			var occu_division = document.getElementById("occu_division").value;
			var category_id = document.getElementById("category_id").value;

			$.ajax({
				url: "<?php echo site_url('Ajax_validation/get_bs_tool_tip'); ?>",
				type: 'POST',
				dataType: "json",
				data: {
					occu_schema_id: occu_schema_id
				},
				success: function(res) {
					//alert(res);
					$('#billing_bedwise').val(res.billing_bedwise);
					$('#bed_rate').val(res.bed_rate);
					$('#billing_freq').val(res.billing_freq);
				}
			});
		});


		$("input[type=text]").change(function() {
			$(this).val($(this).val().toUpperCase());
		});
	});


	$('#beds').change(function() {

		var cat = $('#category_id').val();
		var beds = $('#beds').val();
		$.ajax({
			url: "<?php echo site_url('occupier/check_no_of_beds'); ?>",
			type: 'POST',
			data: {
				cat: cat,
				beds: beds
			},
			dataType: "json",
			success: function(res) {
				var cnt = parseInt(res.cnt);
				var min = parseInt(res.min);
				var max = parseInt(res.max);

				if (min == null) {
					min = 0;
				}
				if (max == null) {
					max = 0;
				}
				if (beds < min || beds > max) {
					alert("Please Enter value between " + min + " and " + max);
					$('#beds').val("");
				}

			}
		});
	});
</script>

<script>
	$('#addbmw').validate({

		rules: {

			beds: { // no of Beds
				required: true,
				number: true,
			},

			occu_builtarea: { // Bult up Area
				//required: true,
				number: true,
			},

			occu_division: { // division
				required: true,
			},

			occu_schema_id: {
				required: true,
			},
			category_id: {
				required: true,
			},

			occu_typofest: { // dp/hn type
				required: true,
			},

			beds: { // beds
				required: true,
				number: true,
			},

			zone_id: { // zone
				required: true,
			},

			occu_ward: { // ward
				//required: true,
			},

			occu_name: { // Occupier Name
				required: true,
			},

			occu_name_marathi: { // Occupier Name in marathi
				required: true,
			},


			occu_add1: { // address
				// required: true,
			},

			occu_add1_marathi: { // address
				// required: true,
			},

			occu_area_marathi: { // address
				// required: true,
			},

			occu_pin: { // pincode
				// required: true,
				number: true,
				minlength: 6
			},

			occu_location_id: { // location
				required: true,
			},

			occu_area: { // area
				required: true,
			},

			occu_route_id: { // route
				required: true,
			},

			occu_mobile: { // Mobile No
				//required: true,
				//number : true,
			},

			drname: { // dr.name
				//required: true,
			},

			/*dr_reg_no : { // Degree Reg No:
				required: true,
			},

			dr_address : { // doc address
				required: true,
			},*/

			contact_person: { // contact person
				//required: true,
			},

			working_time: {
				required: true,
			},


		},

		messages: {

			supp_name: {
				required: "Please enter Supplier's Name",
			},

			beds: {
				required: "Please enter No of Beds",
			},

			occu_builtarea: { // Built Up Area
				//required : "Please enter Built Up Area",
			},

			occu_division: { // division
				required: "Please select Division",
			},

			occu_schema_id: { // category
				required: "Please select Billing Schema",
			},
			category_id: { // category
				required: "Please select Category",
			},

			occu_typofest: { // dp/hn type
				required: "Please select DP/NH Type",
			},

			beds: { // beds
				required: "Please enter no. of Beds",
			},

			zone_id: { // zone
				required: "Please select Zone",
			},

			occu_ward: { // ward
				//required : "Please select Ward",
			},


			occu_name: { // Occupier Name
				required: "Please enter Occupier Name",
			},

			occu_name_marathi: { // Occupier Name
				required: "Please enter Occupier Name in marathi",
			},


			occu_add1: { // address
				// required: "Please enter Address",
			},

			occu_add1_marathi: { // address
				required: "Please enter Address in marathi",
			},

			occu_area_marathi: { // address
				// required: "Please enter Pincode in marathi",
			},

			occu_pin: { // pincode
				required: "Please enter Pincode",
			},

			occu_location_id: { // location
				required: "Please select Area (Location)",
			},

			occu_area: { // area
				required: "Please select City",
			},


			occu_route_id: { // route
				required : "Please select Route",
			},

			occu_mobile: { // Mobile No
				required: "Please Enter Mobile Number",
			},

			drname: { // dr.name
				//required : "Please enter Dr's Name",
			},

			/*dr_reg_no : { // Degree Reg No:
				required : "Please enter Degree Reg Number",
			},

			dr_address : { // doc address
				required : "Please enter Doctor's Address",
			},*/

			contact_person: { // contact person
				//required : "Please enter Contact Person's Name",
			},

			working_time: { // for working time
				required: "Please enter Working Time"
			},

		},

		highlight: function(element) {
			var id_attr = "#" + $(element).attr("id") + "1";
			$(element).closest('.form-group').removeClass('has-success').addClass('has-error');
			$(id_attr).removeClass('glyphicon glyphicon-ok').addClass('glyphicon glyphicon-remove');
		},
		unhighlight: function(element) {
			var id_attr = "#" + $(element).attr("id") + "1";
			$(element).closest('.form-group').removeClass('has-error').addClass('has-success');
			$(id_attr).removeClass('glyphicon glyphicon-remove').addClass('glyphicon glyphicon-ok');
		},
		errorElement: 'span',
		errorClass: 'help-block',
		errorPlacement: function(error, element) {
			if (element.length) {
				error.insertAfter(element);
			} else {
				error.insertAfter(element);
			}
		}
	});


	function validate_date() {
		/*$('#question1').submit(function() { */


		if ($('#occu_foundation_date').val() > $('#occu_regi_date').val()) {
			alert("Foundation Date must be less than Registration Date!")
			return false;
		}
		if ($('#occu_regi_date').val() > $('#occu_acti_date').val()) {
			alert("Activation Date must be greater than Registration Date!")
			return false;
		}

		/* 	if($('#date').val() !=""&& $('#occu_regi_date').val() > $('#date').val())
			{
				alert("Bed change Date must be greater than Registration Date!")
				return false;
			}
		*/

	}
</script>

<script>
	/*
function xyz() {
$('#occu_parent').change(function(){
var parent=document.getElementById('occu_parent').value;
	if(parent!=0) {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url('Ajax_validation/get_parent_details'); ?>',
/*              data: { parent: parent },
			dataType: 'json',
			success: function(response) {
				//alert(response);
				$( '#cust_code' ).val(response.cust_code);
				$( '#reg_till_date' ).val(response.reg_till_date);
				$( '#cust_no' ).val(response.cust_no);
				$( '#occu_regi_date' ).val(response.occu_regi_date);
			},


		});
	}
	else {
		$( '#cust_code' ).val('');
		$( '#reg_till_date' ).val('');
		$( '#cust_no' ).val('');
		$( '#occu_regi_date' ).val('');
	}
});
}

*/


	$('#category_id').change(function() {

		var category_id = document.getElementById("category_id").value;

		$.ajax({
			url: "<?php echo site_url('Ajax_validation/get_is_bedded_occupier'); ?>",
			type: 'POST',
			data: {
				category_id: category_id
			},
			dataType: "json",
			success: function(res) {
				if (res == 0) {
					//alert("0");
					//document.getElementById("beds").readOnly = true;
					document.getElementById("beds").value = 0;
				} else if (res == -1) {
					//alert("-1");
					document.getElementById("beds").readOnly = false;
					//document.getElementById("beds").value = '';
				} else {

				}
			}
		});

	});

	function isNumber(evt) {

		evt = (evt) ? evt : window.event;
		var charCode = (evt.which) ? evt.which : evt.keyCode;

		if (charCode > 31 && (charCode < 48 || charCode > 57)) {
			return false;
		}
		return true;
	}

	///////////////////////////////////////////For Occupier Parent //////////////////////////////////////////////////////////////////////////

	$('#occu_parent').change(function() {

		var occu_parent = document.getElementById("occu_parent").value;

		$.ajax({
			url: "<?php echo site_url('Ajax_validation/get_occupier_parent_details'); ?>",
			type: 'POST',
			dataType: "json",
			data: {
				occu_parent: occu_parent
			},
			success: function(res) {
				//alert(res);
				// $('#cust_code').val(res.cust_code);
				$('#occu_regi_date').val(res.occu_registration);
				$('#reg_till_date').val(res.reg_till_date);
				// $('#cust_no').val(res.cust_no);
				$('#occu_ce_act_no').val(res.occu_ce_act_no);
				$('#occu_division').val(res.occu_division);
				/*$('#billing_bedwise').val(res.billing_bedwise);
				$('#bed_rate').val(res.bed_rate);
				$('#billing_freq').val(res.billing_freq);*/
				$('#occu_typofest').val(res.occu_typofest);
				//$('#beds').val(res.beds);
				$('#beds').val(0);
				$('#zone_id').val(res.zone_id);
				$('#occu_ward').val(res.occu_ward);
				$('#working_time').val(res.working_time);
				//$('#occu_name').val(res.occu_name);
				$('#occu_builtarea').val(res.occu_builtarea);
				$('#occu_add1').val(res.occu_add1);
				$('#occu_add2').val(res.occu_add2);
				$('#occu_add3').val(res.occu_add3);
				$('#occu_add4').val(res.occu_add4);
				$('#occu_pin').val(res.occu_pin);
				$('#occu_location_id').val(res.occu_location_id);
				$('#occu_area').val(res.occu_area);
				$('#occu_route_id').val(res.occu_route_id);
				$('#drname').val(res.drname);
				$('#dr_reg_no').val(res.degree_reg_no);
				$('#dr_address').val(res.dr_address);
				$('#contact_person').val(res.contact_person);
				$('#occu_mobile').val(res.occu_mobile);
				$('#occu_email').val(res.occu_email);
				$('#contact_ph_num').val(res.contact_ph_num);
				$('#ocuu_tel_resi').val(res.ocuu_tel_resi);
				$('#occu_tel_office').val(res.occu_tel_office);
				$('#dr_designation').val(res.dr_designation);
				$('#occu_foundation_date').val(res.occu_foundation_date);
				$('#occu_acti_date').val(res.occu_acti_date);
				$('#occu_remark').val(res.occu_remark);
			}
		});



		/*-------------------------To check category is already exists for selected parent (start)-------------------------------*/
		var occu_division = document.getElementById("occu_division").value;
		var category_id = document.getElementById("category_id").value;
		var occu_parent = document.getElementById("occu_parent").value;
		var occu_name = document.getElementById("occu_name").value;

		if (occu_parent != '' || occu_parent != 0) {
			$.ajax({
				url: "<?php echo site_url('Ajax_validation/check_cat_exists_in_parent_occupier'); ?>",
				type: 'POST',
				data: {
					occu_division: occu_division,
					category_id: category_id,
					occu_parent: occu_parent,
					occu_name: occu_name
				},
				success: function(msg) {
					if (msg == 1) {
						alert('Category already exists for selected parent occupier');
						$('#occu_schema_id').html('');
						$('#category_id').html('');
					}
				}
			});
		}
		/*-------------------------To check category is already exists for selected parent (end)-------------------------------*/

	});
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	///////////////////////////////////////////////////Contact Person/////////////////////////////////////////////////////////////////////////////
	$(document).ready(function() {
		var i = 1;

		$('.datepicker1').datepicker({
			format: 'dd-mm-yyyy',
			autoclose: true,
			todayHighlight: true
		});



		$("#add_row1").click(function() {

			$('#addr' + i).html("<td>" + (i + 1) + "</td><td><input type='text' name='contact_person[]' id='contact_person" + i + "' tabindex='62' class='form-control form-control-sm' placeholder='' ></td><td><div class=input-group date datepicker1><input type='text' name='cp_birth_date[]' id='cp_birth_date" + i + "' tabindex='62' class='form-control input-sm' value='<?php echo date('d-m-Y'); ?>'><div class='input-group-addon'><i class='fa fa-calendar'></i></div></div></td><td><input type='text' name='cp_mobile[]' id='cp_mobile" + i + "' tabindex='62' class='form-control form-control-sm' placeholder=''></td><td><input type='text' name='cp_mobile1[]' id='cp_mobile1" + i + "' tabindex='62' class='form-control form-control-sm' placeholder='' ></td><td><input type='text' name='cp_email[]' id='cp_email" + i + "' tabindex='62' class='form-control form-control-sm' placeholder='' ></td><td><select  name='cp_type[]' id='cp_type" + i + "' tabindex='62' class='form-control'><option value=''>Select</option><option value='Doctor'>Doctor</option><option value='Waste manager'>Waste Manager</option><option value='Account manager'>Account Manager</option><option value='Contact Person'>Contact Person</option></select></td><td></td>");


			$('#tab_logic1').append('<tr id="addr' + (i + 1) + '"></tr>');
			i++;


		});

		$("#delete_row1").click(function() {
			if (i > 1) {
				$("#addr" + (i - 1)).html('');
				i--;
			}
		});
	});



	$("#tab_logic1").on('click', '.remove', function() {
		$(this).closest('tr').remove();
	});


	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////






	function visible() {

		var abc = document.getElementById("multiple_category").value;
		if (abc == 1) {
			document.getElementById("tab_logic").style.display = "block";
		}

	}




	function multiple_billing_schema() {

		var multiple_category_id = document.getElementById("multiple_category_id").value;
		var occu_division = document.getElementById("occu_division").value;

		$.ajax({
			url: "<?php echo site_url('Ajax_validation/get_billing_schema'); ?>",
			type: 'POST',
			data: {
				occu_division: occu_division,
				occu_schema_id: multiple_category_id
			},
			success: function(msg) {
				if (msg == 0) {
					alert('Please Create Billing Schema For selected Division & category');
					$('#multiple_occu_schema_id').html('');
				} else {
					$("#multiple_occu_schema_id").html(msg);
				}
			}
		});
	}

	function multiple_billing_schema0(id) {

		var multiple_category_id = document.getElementById("multiple_category_id" + id).value;
		var occu_division = document.getElementById("occu_division").value;

		$.ajax({
			url: "<?php echo site_url('Ajax_validation/get_billing_schema'); ?>",
			type: 'POST',
			data: {
				occu_division: occu_division,
				occu_schema_id: multiple_category_id
			},
			success: function(msg) {
				if (msg == 0) {
					alert('Please Create Billing Schema For selected Division & category');
					$('#multiple_occu_schema_id' + id).html('');
				} else {
					$("#multiple_occu_schema_id" + id).html(msg);
				}
			}
		});
	}

	$('#occu_parent').change(function() {

		var occu_parent = document.getElementById("occu_parent").value;
		//document.getElementById("a_parent").style.display = "block";
		$.ajax({
			url: "<?php echo site_url('Ajax_validation/get_parent_detail'); ?>",
			type: 'POST',
			data: {
				occu_parent: occu_parent
			},
			dataType: 'json',
			success: function(res) {
				$("#a_area").val(res.area_name);
				$("#a_city").val(res.loc_name);
				$("#a_route").val(res.route_name);
			}
		});
	});


	///////////////////////////////////////////For City/Division //////////////////////////////////////////////////////////////////////////

	//   $('#occu_division').change(function() {
	function get_division_info() {
		var occu_division = document.getElementById("occu_division").value;
		// alert(occu_division);

		$.ajax({
			url: "<?php echo site_url('Ajax_validation/get_occu_division_details'); ?>",
			type: 'POST',
			dataType: "json",
			data: {
				occu_division: occu_division
			},
			success: function(res) {
				// alert(res);
				// console.log(res);
				$('#occu_location_id').val(res.occu_location_id);
				$('#occu_area').val(res.occu_area);
				$('#zone_id').val(res.zone_id);
				$('#mpcb_zone_id').val(res.mpcb_zone_id);
				$('#occu_ward').val(res.occu_ward);

			}
		});




	}
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


	///////////////////////////////////////////For Category Group //////////////////////////////////////////////////////////////////////////

	function get_HCF_info() {
		var category_gid = document.getElementById("category_group").value;

		// alert (category_gid);
		$.ajax({
			type: "POST",
			url: "<?php echo base_url() ?>index.php/Ajax_validation/get_catetype_by_category_group",
			data: {
				category_gid: category_gid
			},
			success: function(msg) {
				// alert(msg);
				document.getElementById("cpcb_hcf_type").innerHTML = msg;
			}
		});
	}

	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

	///////////////////////////////////////////For Category Type //////////////////////////////////////////////////////////////////////////

	function get_cate_type_info() {
		var category_tid = document.getElementById("cpcb_hcf_type").value;

		// alert (category_tid);
		$.ajax({
			type: "POST",
			url: "<?php echo base_url() ?>index.php/Ajax_validation/get_hcf_by_category_type",
			data: {
				category_tid: category_tid
			},
			success: function(msg) {
				// alert(msg);
				document.getElementById("category_id").innerHTML = msg;
			}
		});
	}

	function calculate_bed_amount() {
		var general_bed = parseFloat(document.getElementById("general_bed").value) || 0;
		var maternity = parseFloat(document.getElementById("maternity").value) || 0;
		var icu_bed = parseFloat(document.getElementById("icu_bed").value) || 0;
		var special_beds = parseFloat(document.getElementById("special_beds").value) || 0;

		
		var total_beds = general_bed + icu_bed + maternity + special_beds;
		document.getElementById("beds").value = total_beds;
		document.getElementById("chargeable_beds").value = total_beds;
	}

	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	///////////////////////////////////////////For pincode //////////////////////////////////////////////////////////////////////////

		function get_uid_info1() {
		var occu_pin = document.getElementById("occu_pin").value;
		var occu_name = document.getElementById("occu_name").value;
		var cpcb_hcf_type = document.getElementById("cpcb_hcf_type").value;

		// alert(occu_pin);
		// alert(occu_name);
		// alert(cpcb_hcf_type);
		
		$.ajax({
			url: "<?php echo site_url('Ajax_validation/get_uidn_details'); ?>",
			type: 'POST',
			dataType: "json",
			data: {
				occu_pin: occu_pin,
				occu_name: occu_name,
				cpcb_hcf_type: cpcb_hcf_type
			},
			success: function(res) {
				// alert(res);
				// console.log(res);
				$('#mbhm_uid').val(res.mbhm_uid);
			}
		});
	}
	function get_uid_info() {
    var occu_pin = document.getElementById("occu_pin").value.trim();
    var occu_name = document.getElementById("occu_name").value.trim();
    var cpcb_hcf_type = document.getElementById("cpcb_hcf_type").value.trim();

    if (occu_pin !== "" && occu_name !== "" && cpcb_hcf_type !== "") {
        if (occu_pin.length === 6 && occu_name.length > 5) {

            $.ajax({
                url: "<?php echo site_url('Ajax_validation/get_uidn_details'); ?>",
                type: 'POST',
                dataType: "json",
                data: {
                    occu_pin: occu_pin,
                    occu_name: occu_name,
                    cpcb_hcf_type: cpcb_hcf_type
                },
				success: function(res) {
				// alert(res);
				// console.log(res);
				$('#mbhm_uid').val(res.mbhm_uid);
			}
              
            });
        } else {
            alert("Pincode must be exactly 6 digits and Occupier Name must be atleast five letters.");
        }
    } 
}

		///////////////////////////////////////////For Tax cat //////////////////////////////////////////////////////////////////////////

		function get_inv_frequency() {
		var taxcategory = document.getElementById("taxcategory").value;
		var invoice_frequency = document.getElementById("invoice_frequency").value;

		// alert (taxcategory);
		$.ajax({
			type: "POST",
			url: "<?php echo base_url() ?>index.php/Ajax_validation/get_inv_freq_by_tax_category",
			data: {
				taxcategory: taxcategory
			},
			success: function(msg) {
				// alert(msg);
				document.getElementById("invoice_frequency").innerHTML = msg;
			}
		});
	}

//////////////////////////////////////////////////  Cust code 	////////////////////////////////
function get_cust_code() {
	var occu_division = document.getElementById("occu_division").value;
	// alert(occu_division);
	var category_group = document.getElementById("category_group").value;
	// alert(category_group);
	// var category_id = document.getElementById("category_id").value;
	// alert(category_id);

       $.ajax({
                url: "<?php echo site_url('Ajax_validation/get_cust_code'); ?>",
                type: 'POST',
                dataType: "json",
                data: {
                    occu_division: occu_division,
                    category_group: category_group
                },
				success: function(res) {
				//  alert(res.cust_code);
				//  console.log(res); 
				$('#cust_code').val(res.cust_code);
			}
              
            });
        } 
//////////////////////////////////////////////////  Alert msg add route in route details 	////////////////////////////////


function add_route_detail_alert() {
    alert("Please add a route in Route Details for this Occupier.");
    return true;
}

////////////////////////////////////////////////////////////////////////////////////////////////
</script>
