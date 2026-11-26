<section class="content-header">
	  <h1>
	  Supplier Details
	    <small> New add</small>
	  </h1>     
  </section>  

	<section class="content">
	 <div class="row">
		 <div class="col-md-12">		 	 
		 	 <div class="box box-info">

<form class="form-horizontal" action="<?php echo base_url().'index.php/'; ?>supplier/add_supplier_data" id="question" method="post" name="question" >
		<div class="box-body">			 	 			
	 	 	 		<div class="form-group">
						<label class="col-sm-2 control-label">Company Name:</label>
						<div class="col-sm-2">		  				
		  				<input id="supp_name" name="supp_name" type="text" class="form-control col-sm-2 input-sm" placeholder="Company Name" required/>
		  				</div>
	  				</div>
		  			<div class="form-group">
		  				<label class="col-sm-2 control-label">Address1:</label>
		  				<div class="col-sm-4">
		  				<input type="text" id="supp_add1" name="supp_add1"  class="form-control col-sm-2 input-sm" style="min-width: 400px;min-height: 30px;" placeholder="Supplier Address" >
		  				</div>
		  			</div>
		  			<div class="form-group">
		  				<label class="col-sm-2 control-label">Address2:</label>
		  				<div class="col-sm-4">
		  				<input type="text" id="supp_add2" name="supp_add2" class="form-control col-sm-2 input-sm" style="min-width: 400px;min-height: 30px;">
		  			    </div>
	  		       </div>
	  				<div class="form-group">
		  				<label class="col-sm-2 control-label">City:</label>
		  			  	<div class="col-sm-2">	
		  				<input pattern="[a-zA-Z ]+" id="supp_city" name="supp_city" type="text" class="form-control col-sm-2 input-sm"/>
		  				</div>
		  				<label class="col-sm-2 control-label">State:</label>
		  				 <div class="col-sm-2">
		  				<input pattern="[a-zA-Z ]+" id="supp_state" name="supp_state" type="text" class="form-control col-sm-2 input-sm"/>
		  				</div>
		  			</div>
		  			<div class="form-group">
		  				<label class="col-sm-2 control-label">Pincode:</label>
		  				 <div class="col-sm-2">
		  				<input pattern="\d{6}" id="supp_pincode" name="supp_pincode" type="text" class="form-control col-sm-2 input-sm" maxlength="6"/>
		  				</div>
		  				<label class="col-sm-2 control-label">Fax No:</label>
		  				<div class="col-sm-2">
		  				<input pattern="\d{6,}" id="supp_faxno" name="supp_faxno" type="text" class="form-control col-sm-2 input-sm" />
		  			    </div>
	  			   </div>   
		  			<div class="form-group">
		  				<label class="col-sm-2 control-label">Telephone No:</label>
		  				<div class="col-sm-2">
		  				<input pattern="\d{8,13}" id="supp_telephone" name="supp_telephone" type="text" multiple="multiple" class="form-control col-sm-2 input-sm" maxlength="10"/>
		  				</div>
		  				<label class="col-sm-2 control-label">Mobile No:</label>
                          <div class="col-sm-2">
		  				<input pattern="\d{10,11}" id="supp_mobile" name="supp_mobile" type="text"  multiple="multiple" class="form-control col-sm-2 input-sm" maxlength="10"/>
		  				</div>
		  			</div>
		  			<div class="form-group">
		  				<label class="col-sm-2 control-label">Company Website:</label>
		  				<div class="col-sm-2">
		  				<input id="company_website" name="company_website" type="text" pattern="www.+" class="form-control col-sm-2 input-sm" />
		  				</div>
		  				<label class="col-sm-2 control-label">Company Email Id:</label>
		  				<div class="col-sm-2">
		  				<input id="supp_email" name="supp_email" type="email" multiple="multiple" class="form-control col-sm-2 input-sm" />
		  			       </div>
		  			 </div>      
		  			<div class="form-group">
		  				<label class="col-sm-2 control-label">Supplier Website:</label>
                         <div class="col-sm-2">
		  				 <input id="supp_website" name="supp_website" type="text" pattern="www.+" class="form-control col-sm-2 input-sm" />
		  				 </div>		  				
		  				<label class="col-sm-2 control-label">Supplier Type:</label>
		  				<div class="col-sm-2">
		  					<select tabindex=20 name="sup_type" id="sup_type" class="form-control col-sm-2 input-sm" >
                            		<option value="">Select</option>
                            		<?php foreach($record_supplier as $r):?>
		                            	<option  value="<?php echo $r->supplier_type_id ?>"><?php echo $r->supplier_type ?></option>
		                            <?php endforeach; ?>
								<!--	<option value="1">Bag Sale(Plastic Bag)</option>
									<option value="2">Sticker</option> -->
						    </select>
		  				</div>
		  			</div>
		  			<div class="form-group">
		  				<label class="col-sm-2 control-label">Supplier First Name:</label>
		  				<div class="col-sm-2">
		  				<input pattern="[a-zA-Z]+" id="supp_firstname" name="supp_firstname" type="text" class="form-control col-sm-2 input-sm" placeholder="Contact Person First Name"/>
		  				</div>
		  				<label class="col-sm-2 control-label">Supplier Last Name:</label>
		  				<div class="col-sm-2">
		  				<input pattern="[a-zA-Z]+" id="supp_lastname" name="supp_lastname" type="text" class="form-control col-sm-2 input-sm" placeholder="Contact Person Last Name"/>
		  				</div>
		  			</div>	
		  			
		  			<div class="form-group">
		  				<label class="col-sm-2 control-label">Supplier Mobile No:</label>
		  				<div class="col-sm-2">
		  				<input pattern="\d{10,11}" id="contact_person_mobile" multiple="multiple" name="contact_person_mobile" type="text" class="form-control col-sm-2 input-sm" placeholder="Mobile No" maxlength="10"/>
		  				</div>
		  				<label class="col-sm-2 control-label">Supplier Email Id:</label>
		  				<div class="col-sm-2">
		  				<input id="contact_person_email" name="contact_person_email" multiple="multiple" type="email" class="form-control col-sm-2 input-sm" placeholder="Email Id"/>
		  				</div>
		  			</div>
		  			<div class="col-sm-offset-4">	
		  				<input type="submit" id="add" value="ADD" class="btn bg-red"/>
		  			</div>
	  			</div>
	</form>
	</div>
	</div>
	</div>
	</section>
	<!--<div id="content_rightside">
		  <?php if(!empty($supplier_records)) :?>
    	 <?php foreach($supplier_records as $row):?>
    		<form action="<?php echo base_url().'index.php/'; ?>pmc/supplier/edit_supplier" id="<?php echo "form".$row->supp_id; ?>" method="post" name="<?php echo "form".$row->supp_id; ?>" >
				<?php if($su_id == $row->supp_id):?>
				<label class="list_lable" style="background-color:#538ED5;color:#FFFFFF ;"><a href="javascript:document.<?php echo "form".$row->supp_id; ?>.submit();"><?php echo $row->supp_name; ?></a></label>
				<?php else :?>
				<label class="list_lable"><a href="javascript:document.<?php echo "form".$row->supp_id; ?>.submit();"><?php echo $row->supp_name; ?></a></label>
				<?php endif;?>
				<input type="hidden" name="sup" value="<?php echo $row->supp_id; ?>"/>
			</form>
		<?php endforeach;?>
		<?php else: ?>
       	<label class="list_lable"> No record found!</label>
      	<?php endif; ?>
	</div>-->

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

          			 jQuery('body').load("<?php echo site_url('supplier/add_supplier'); ?>");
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
/*	var intRegex = /[0-9 -()+]+$/;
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
*/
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
				alphanum:true,
		},
		supp_state : {
				required : true,
				alphanum:true,
		},
		supp_pincode : {
				required : true,
				number : true,
		},
		supp_email : {
				required : true,
		},
		supp_website : {
				required : true,
		},
		supp_mobile : {
				required : true,
		},
		sup_type : {
				required : true,
		},
		supp_firstname : {
				required : true,
				alphanum:true,
		},
		supp_lastname : {
				required : true,
				alphanum:true,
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
		supp_email : {
				required :  "Please enter Email",
		},
		supp_website : {
				required :  "Please enter Website",
		},
		supp_mobile : {
				required :  "Please enter Number",
		},
		sup_type : {
				required :  "Please Select Supplier Type",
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