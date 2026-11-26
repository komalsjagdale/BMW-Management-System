
<?php foreach($supplier_details as $row){ 
$sid = $row->supp_id;
$s_type = $row->supp_type;
$s_name = $row->supp_name;
$add1 = $row->supp_add1;
$add2 = $row->supp_add2;
$city = $row->supp_city;
$state = $row->supp_state;
$pincode = $row->supp_pincode;
$fax = $row->supp_faxno;
$tele = $row->supp_telephone;
$mobile = $row->supp_mobile;
$website = $row->company_website;
$email = $row->supp_email;
$s_web = $row->supp_website;
$f_name = $row->supp_firstname;
$l_name = $row->supp_lastname;
$c_mobile = $row->contact_person_mobile;
$c_mail = $row->contact_person_email;
} ?>

<section class="content-header">
	  <h1>
	  Supplier Details
	    <small>edit</small>
	  </h1>     
  </section>  

	<section class="content">
	 <div class="row">
		 <div class="col-md-12">		 	 
		 	 <div class="box box-info">

<form class="form-horizontal" action="<?php echo base_url().'index.php/'; ?>supplier/edit_supplier_data" id="question" method="post" name="question" >
	
		<div class="box-body">	
		
					<div class="form-group">
								<label class="col-sm-2 control-label">Company Name:</label>
								<div class="col-sm-2">		  				
		  				<input id="supp_name" name="supp_name" type="text" class="form-control col-sm-2 input-sm" value="<?php echo $s_name ?>" />
		  				</div>
		  			</div>	
		  			<div class="form-group">
		  				<label class="col-sm-2 control-label">Address1:</label>
		  				<div class="col-sm-6">
		  					<input type="text" id="supp_add1" name="supp_add1" class="form-control col-sm-2 input-sm" value="<?php echo $add1;?>" >
		  				</div>
		  			</div>	
		  			<div class="form-group">
		  				<label class="col-sm-2 control-label">Address2:</label>
		  				<div class="col-sm-6">
		  				<input type="text" id="supp_add2" name="supp_add2" class="form-control col-sm-2 input-sm" value="<?php echo $add2;?>" >
		  				</div>
		  			</div>	
	  				<div class="form-group">
		  				<label class="col-sm-2 control-label">City:</label>
		  				<div class="col-sm-2">
		  				<input pattern="[a-zA-Z ]+" id="supp_city" name="supp_city" type="text" class="form-control col-sm-2 input-sm" value="<?php echo $city ?>" />
		  				</div>
		  				<label class="col-sm-2 control-label">State:</label>
		  				<div class="col-sm-2">
		  				<input pattern="[a-zA-Z ]+" id="supp_state" name="supp_state" type="text" class="form-control col-sm-2 input-sm" value="<?php echo $state ?>" />
		  				</div>
		  			</div>	
		  			<div class="form-group">
		  				<label class="col-sm-2 control-label">Pincode:</label>
		  				<div class="col-sm-2">
		  				<input pattern="\d{6}" id="supp_pincode" name="supp_pincode" type="text" class="form-control col-sm-2 input-sm" value="<?php echo $pincode?>" maxlength="6"/>
		  				</div>
		  				<label class="col-sm-2 control-label">Fax No:</label>
		  				<div class="col-sm-2">
		  				<input pattern="\d{6,}" id="supp_faxno" name="supp_faxno" type="text" class="form-control col-sm-2 input-sm" value="<?php echo $fax?>" />
		  			    </div>
		  			</div>    
		  			<div class="form-group">
		  				<label class="col-sm-2 control-label">Telephone No:</label>
		  				<div class="col-sm-2">
		  				<input pattern="\d{8,13}" id="supp_telephone" name="supp_telephone" type="text" class="form-control col-sm-2 input-sm" value="<?php echo $tele?>" maxlength="11"/>
		  				</div>
		  				<label class="col-sm-2 control-label">Mobile No:</label>
		  				<div class="col-sm-2">
		  				<input pattern="\d{10,11}" id="supp_mobile" name="supp_mobile" type="text" class="form-control col-sm-2 input-sm" value="<?php echo $mobile?>" maxlength="10"/>
		  			     </div>
		  			</div>     
		  			<div class="form-group">
		  				<label class="col-sm-2 control-label">Company Website:</label>
		  				<div class="col-sm-2">
		  				<input id="company_website" name="company_website" type="text" pattern="www.+" class="form-control col-sm-2 input-sm" value="<?php echo $website?>" />
		  				</div>
		  				<label class="col-sm-2 control-label">Company Email Id:</label>
		  				<div class="col-sm-2">
		  				<input id="supp_email" name="supp_email" type="email" class="form-control col-sm-2 input-sm" value="<?php echo $email?>" />
		  			     </div>
		  			 </div>    
		  			 <div class="form-group">  
		  				<label class="col-sm-2 control-label">Supplier Website:</label>
		  				<div class="col-sm-2">
		  				 <input id="supp_website" name="supp_website" type="text" pattern="www.+" class="form-control col-sm-2 input-sm" value="<?php echo $s_web?>" />
		  				</div>
		  				<label class="col-sm-2 control-label">Supplier Type:</label>
		  				<div class="col-sm-2">
		  					<select tabindex=20 name="sup_type" id="sup_type" class="form-control col-sm-2 input-sm" >
                            		<option value="" >Select</option>
                            		<?php foreach($record_supplier as $r):?>
		                            	<option <?php if($s_type == $r->supplier_type_id) echo "selected"?> value="<?php echo $r->supplier_type_id ?>"><?php echo $r->supplier_type ?></option>
		                            <?php endforeach; ?>
									
						    </select>
		  				</div>
		  			</div>	
		  			<div class="form-group">
		  				<label class="col-sm-2 control-label">Supplier First Name:</label>
		  				<div class="col-sm-2">
		  				<input pattern="[a-zA-Z]+" id="supp_firstname" name="supp_firstname" type="text" class="form-control col-sm-2 input-sm"value="<?php echo $f_name;?>" />
		  				</div>
		  				<label class="col-sm-2 control-label">Supplier Last Name:</label>
		  				<div class="col-sm-2">
		  				<input pattern="[a-zA-Z]+" id="supp_lastname" name="supp_lastname" type="text" class="form-control col-sm-2 input-sm" value="<?php echo $l_name ;?>" />
		  			    </div>
		  			 </div>   
		  			<div class="form-group">
		  				<label class="col-sm-2 control-label">Supplier Mobile No:</label>
		  				<div class="col-sm-2">
		  				<input pattern="\d{10,11}" id="contact_person_mobile" name="contact_person_mobile" type="text" class="form-control col-sm-2 input-sm" value="<?php echo $c_mobile;?>" maxlength="10"/>
		  				</div>
		  				<label class="col-sm-2 control-label">Supplier Email Id:</label>
		  				<div class="col-sm-2">
		  				<input id="contact_person_email" name="contact_person_email" type="email" class="form-control col-sm-2 input-sm" value="<?php echo $c_mail;?>" />
		  			    </div>
		  			 </div>   
		  			<div class="col-sm-offset-4">
		  				<input name="id" type="hidden" value="<?php echo $sid ?>" />
		  				<input type="submit" id="edit" name="edit" value="Update" class="btn bg-red" />
		  				</div>
  			</div>
	
	</form>
	</div>
	</div>
	</div>
	</section>
	
</div>
<script>
	function delete_area(id) {
	 var x;
		var r=confirm("Are you sure you want to delete record?!");
		if (r==true)
		  {
		  	$.ajax({
             		url: "<?php echo base_url()?>index.php/supplier/delete_supplier",
             		type: "POST",
             		dataType: "json",
             		data: {post_id:id} ,
             		success: function(msg) {
             		 alert("The record is deleted!");
          			// jQuery('body').load("<?php echo site_url('supplier/add_supplier'); ?>");
          			 window.location.href="<?php echo base_url() ?>index.php/supplier/add_supplier";
            	 }
        	});

		  }
		else
		  {
		  x="You pressed Cancel!";
		  }
	};

</script>

<script>
	var intRegex = /[0-9 -()+]+$/;
	var dateRegex = /(\d{1,2}\-\d{1,2}\-\d{4})/gm;
	var phoneNumber = /(^\d{11}$)/;
	var mobileNumber = /(^\d{10}$)/;
	var decimal= /^[-+]?(?:\d+\.?\d*|\.\d+)$/;

	jQuery('#question').submit(function(){

		var failed = false;
		if(jQuery('#supp_name').val() == "")
		{
			alert("Please enter a valid supplier name.");
			failed = true;
		}

		if(!failed&&(jQuery('#supp_add1').val() == ""))
		{
			alert("Please enter a address.");
			failed = true;
		}

		if(failed == true){
			return false;
		}
});

$('#question').validate({
	rules : {

		supp_name : {
				required : true,
		},
		supp_add1 : {
				required : true,
		},
		supp_city : {
				required : true,
				alpha:true,
		},
		supp_state : {
				required : true,
				alpha:true,
		},
		supp_pincode : {
				number : true,
		},
		supp_faxno : {
				required : true,
		},
		supp_email : {
				required : true,
		},
		supp_website : {
				required : true,
		},
		supp_mobile : {
				number : true,
		},
		supp_firstname : {
				required : true,
				alpha:true,
		},
		supp_lastname : {
				required : true,
				alpha:true,
		},
		
	 },
	messages : {
		supp_name : {
				required :  "Please enter Company Name",
		},
		supp_add1 : {
				required :  "Please enter Address",
		},
		supp_city : {
				required :  "Please enter City",
		},
		supp_state : {
				required :  "Please enter State",
		},
		supp_pincode : {
				required :  "Please enter Pincode",
		},
		supp_faxno : {
				required :  "Please enter Fax Number",
		},
		
		supp_email : {
				required :  "Please enter Email",
		},
		supp_website : {
				required :  "Please enter Website",
		},
		supp_mobile : {
				required :  "Please enter Number",
		},
		supp_firstname : {
				required :  "Please Enter Supplier Name",
		},
		supp_lastname : {
				required :  "Please Enter Last Name ",
		},
			
			
					
	},

		highlight : function(element) {
			var id_attr = "#" + $(element).attr("id") + "1";
			$(element).closest('.form-group').removeClass('has-success').addClass('has-error');
			$(id_attr).removeClass('glyphicon glyphicon-ok').addClass('glyphicon glyphicon-remove');
		},
		unhighlight : function(element) {
			var id_attr = "#" + $(element).attr("id") + "1";
			$(element).closest('.form-group').removeClass('has-error').addClass('has-success');
			$(id_attr).removeClass('glyphicon glyphicon-remove').addClass('glyphicon glyphicon-ok');
		},
		errorElement : 'span',
		errorClass : 'help-block',
		errorPlacement : function(error, element) {
			if (element.length) {
				error.insertAfter(element);
			} else {
				error.insertAfter(element);
			}
		}
	});



</script>