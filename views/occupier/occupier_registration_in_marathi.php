<section class="content-header">
	  <h1>
	  Occupier In Marathi
	    <small>Edit</small>
	  </h1>
</section>
<?php date_default_timezone_set('Asia/Kolkata'); $page_name=basename($_SERVER['PHP_SELF']);?>

	<section class="content">
	 <div class="row">
		 <div class="col-md-12">
		 	 <div class="box box-info">
	 	 	    <div class="box-body">
		 	 		<form  action="<?php echo base_url().'index.php/'; ?>occupier/view_occu_registration_marathi" id="ques1" method="post" name="ques1" >
						<div class="form-group col-md-12">
							<div class="form-group">								
								<label class="col-sm-2 control-label">Occupier :</label>
								<div class="col-sm-6">
									<select name="occupier_id" id="occupier_id"  class="form-control col-sm-2 input-sm select2" required>
										<option value="">---Select---</option>
			     		     			<?php foreach($occupier_records as $r):?>
			     		     			<option <?php if($occupier_id==$r->occupier_id):?> selected <?php endif;?> value="<?php echo $r->occupier_id?>" ><?php echo $r->cust_code.'-'.$r->occu_name?></option>
								 		<?php endforeach;?>
								 		
			    					</select>
								</div>
							</div>  
								
							<div class="col-md-2">
								<a href="<?php echo base_url().'index.php/'; ?>occupier/occupier_registration_marathi"><button  type="submit" name="submit" value="Clear" class="btn bg-red" tabindex="6">Go</button></a>
							</div>
						</div>
				    </form>

		 	 		<?php if(!empty($records)) :
						foreach($records as $row):
					?>
                	
					<form enctype="multipart/form-data" action="<?php echo base_url().'index.php/'; ?>occupier/edit_registered_occu_data" id="addbmw" method="post" name="addbmw" >
						<div class="box-body">
							<div class="form-group col-md-12">
								<label class="control-label col-sm-1">Occupier Name <span class="text-red"> * </span>:</label>
								<div class="col-md-5">
									<input type="text" name="occu_name" id="occu_name" readonly value="<?php echo $row->occu_name;?>" required  class="form-control input-sm" tabindex="25"/>
								</div>
							
								<label class="control-label col-sm-1">Address1 <span class="text-red"> * </span>:</label>
								<div class="col-md-5">
									<input type="text" name="occu_add1" id="occu_add1" readonly value="<?php if($row->occu_add1 != 'NULL') echo $row->occu_add1;?>" minlength="2" required class="form-control input-sm" tabindex="26"/>
								</div>
							</div>
							
							<div class="form-group col-md-12">
								<label class="control-label col-sm-1">Address2:</label>
								<div class="col-md-2">
									<input type="text" name="occu_add2" id="occu_add2" readonly value="<?php if($row->occu_add2 != 'NULL') echo $row->occu_add2;?>"  minlength="2" class="form-control input-sm" tabindex="27"/>
								</div>
								<label class="control-label col-sm-1">Address3:</label>
								<div class="col-md-2">
									<input type="text" name="occu_add3" id="occu_add3" readonly value="<?php if($row->occu_add3 != 'NULL') echo $row->occu_add3;?>"  minlength="2" class="form-control input-sm" tabindex="28"/>
								</div>
								<label class="control-label col-sm-1">Address4:</label>
								<div class="col-md-2">
									<input type="text" name="occu_add4" id="occu_add4" readonly value="<?php if($row->occu_add4 == '0') {echo "";} else {echo $row->occu_add4;}?>"  minlength="2" class="form-control input-sm" tabindex="29"/>
								</div>
								<label class="control-label col-sm-1">Pincode <span class="text-red"> * </span>:</label>
								<div class="col-md-2">
									<input type="text" name="occu_pin" id="occu_pin" value="<?php if($row->occu_pin != '0') echo $row->occu_pin;?>" readonly required class="form-control input-sm" maxlength="6" tabindex="30"/>
								</div>
							</div>
							
							<div class="form-group col-md-12">
								<label class="control-label col-sm-1">City <span class="text-red"> * </span>:</label>
								<div class="col-md-2">
									<!--<select  name="occu_area" id="occu_area"   class="form-control select2" tabindex="32">
										<option value="">---Select---</option>
								     	<?php if(!empty($area_records)) : ?>
							    		<?php foreach($area_records as $r):?>
										<option <?php if($row->occu_area==$r->area_id):?> selected <?php endif;?> value="<?php echo $r->area_id?>" ><?php echo $r->area_name?></option>
										<?php endforeach;?>
										<?php endif; ?>
								    </select>-->
								    <input type="text" name="occu_area" id="occu_area" class="form-control input-sm" readonly value="<?php echo $row->area_name;?>" />
								</div>
							</div>
						</div>
				</div>
				
					<div class="box box-info">
						<div class="box-body">
							<div class="form-group col-md-12">
									<label class="control-label col-sm-1">Occupier Name <span class="text-red"> * </span>:</label>
									<div class="col-md-5">
										<input type="text" name="occu_name_marathi" id="occu_name_marathi" value="<?php if($row->occu_name_marathi=='') echo $row->occu_name; else echo $row->occu_name_marathi; ?>"  required  class="form-control input-sm" tabindex="1"/>
									</div>
								
									<label class="control-label col-sm-1">Address1 <span class="text-red"> * </span>:</label>
									<div class="col-md-5">
										<input type="text" name="occu_add1_marathi" id="occu_add1_marathi" value="<?php if($row->occu_add1_marathi=='') echo $row->occu_add1; else echo $row->occu_add1_marathi; ?>"  required class="form-control input-sm" tabindex="2"/>
									</div>
							</div>
						
				
						<div class="form-group col-md-12">
								<label class="control-label col-sm-1">Address2:</label>
								<div class="col-md-2">
									<input type="text" name="occu_add2_marathi" id="occu_add2_marathi" value="<?php if($row->occu_add2_marathi=='') echo $row->occu_add2; else echo $row->occu_add2_marathi; ?>" class="form-control input-sm" tabindex="3"/>
								</div>
								<label class="control-label col-sm-1">Address3:</label>
								<div class="col-md-2">
									<input type="text" name="occu_add3_marathi" id="occu_add3_marathi" value="<?php if($row->occu_add3_marathi=='') echo $row->occu_add3; else echo $row->occu_add3_marathi; ?>" class="form-control input-sm" tabindex="4"/>
								</div>
								<label class="control-label col-sm-1">Address4:</label>
								<div class="col-md-2">
									<input type="text" name="occu_add4_marathi" id="occu_add4_marathi" value="<?php if($row->occu_add4_marathi=='') { echo $row->occu_add4; } else { echo $row->occu_add4_marathi; } ?>" class="form-control input-sm" tabindex="5"/>
								</div>
								<label class="control-label col-sm-1">Pincode <span class="text-red"> * </span>:</label>
								<div class="col-md-2">
									<input type="text" name="occu_pin_marathi" id="occu_pin_marathi" value="<?php if($row->occu_pin_marathi=='') echo $row->occu_pin; else echo $row->occu_pin_marathi; ?>" class="form-control input-sm" maxlength="6" tabindex="6"/>
								</div>
						</div>
						
						<div class="form-group col-md-12">
							<label class="control-label col-sm-1">City <span class="text-red"> * </span>:</label>
							<div class="col-md-2">
								<input type="text" name="occu_area_marathi" id="occu_area_marathi" value="<?php if($row->occu_area_marathi=='') echo $row->area_name; else echo $row->occu_area_marathi; ?>" required class="form-control input-sm" tabindex="7"/>
							</div>
						</div>
					</div>
				
				
					<div class="form-group col-md-12" align="right">
						<div class="col-md-12">
							<table width="50%" border=0>
							    <tr>
				                    <td>
			                            <input name="id" type="hidden" value="<?php echo $row->occupier_id; ?>" />
			                            <button tabindex="7" id="edit"  type="submit" class="btn bg-red">Save</button>
				                    </td>
				               </form>
				               </tr>
			    			</table>
						</div>
					</div>
				<?php endforeach; ?>
				<?php endif; ?>
 				<input type="hidden" id="beds_count" >
			</div>
		</div>
</section>
</div>




<script type="text/javascript">
//Date picker
   	 $('.datepicker1').datepicker({
    	format:"dd-mm-yyyy",
      	autoclose: true
    });

	

     




	$('#addbmw').validate({

		    rules : {

			occu_name_marathi : { 
				required: true,
				alpha:true,
			},

			occu_add1_marathi : { 
				required: true,
				alpha:true,
			},

			occu_add2_marathi : { 
				required: true,
				alpha:true,
			},
			
			occu_add3_marathi : { 
				required: true,
				alpha:true,
			},
			
			occu_add4_marathi : { 
				required: true,
				alpha:true,
			},
			
			occu_pin_marathi : { 
				required: true,
				alpha:true,
			},
			
			occu_area_marathi : { 
				required: true,
				alpha:true,
			},
		},

			messages : {

			occu_name_marathi : { 
				required : "Please enter Occupier Name",
			},

			occu_add1_marathi : { // address
				required : "Please enter Address",
			},
			
			occu_add2_marathi : { // address
				required : "Please enter Address",
			},
			
			occu_add3_marathi : { // address
				required : "Please enter Address",
			},
			
			occu_add4_marathi : { // address
				required : "Please enter Address",
			},

			occu_pin_marathi : { // pincode
				required : "Please enter Pincode",
			},

			occu_area_marathi : { // area
				required : "Please enter Area",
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


    function cheque_call11() {

	 	var check = document.getElementById('discontinue').value;

	 	if(check==0)
	 	{
	 		document.getElementById('chqno11').style.display="none";
	 		document.getElementById('chqno22').style.display="none";
	 		document.getElementById('upload_img').style.display="none";
	 	}
	 	else
	 	{
	 		document.getElementById('chqno11').style.display="block";
	 		document.getElementById('chqno22').style.display="block";
	 		document.getElementById('upload_img').style.display="block";
	 	}

	 }

	 function cheque_call112() {

	 	var check = document.getElementById('discontinue_type').value;

	 	if(check==0)
	 	{
	 		document.getElementById('chqno111').style.display="none";
	 		document.getElementById('upload_img').style.display="none";
	 		document.getElementById('check_close').style.display="none";

	 	}

	 	else
	 	{
	 		document.getElementById('chqno111').style.display="block";
	 		document.getElementById('upload_img').style.display="block";
	 		document.getElementById('check_close').style.display="block";

	 	}

	 }

	 $('#category_id').change(function(){

        var category_id = document.getElementById("category_id").value;

        $.ajax({
          url: "<?php echo site_url('Ajax_validation/get_is_bedded'); ?>",
          type: 'POST',
          data: {category_id:category_id},
          dataType: "json",
          success: function(res) {
              alert(res);
            if(res == 0) {
               //alert("0");
               //document.getElementById("beds").disabled = true;
               document.getElementById("beds").value = 0;
            }
            else if(res == -1) {
               //alert("-1");
               document.getElementById("beds").readOnly = false;
            }
            else {

            }
          }
        });
    });


    $('#occu_foundation_date').change(function(){

        var occu_foundation_date = document.getElementById("occu_foundation_date").value;
        var occu_regi_date = document.getElementById("occu_regi_date").value;

        $.ajax({
          url: "<?php echo site_url('Ajax_validation/check_reg_foundation_date'); ?>",
          type: 'POST',
          data: {occu_foundation_date:occu_foundation_date, occu_regi_date:occu_regi_date},
          dataType: "json",
          success: function(res) {
            if(res < 0) {
                alert("Foundation Date must be less than Registration Date!");
                document.getElementById("occu_foundation_date").value = '';
                return false;
            }
          }
        });
    });



    $(document).ready(function() {
        //alert("hi");
        var discontinue_type = document.getElementById("discontinue_type").value;

        if(discontinue_type == 0) {
            document.getElementById("discontinue_date").disabled = true;
            document.getElementById("occu_closure_date").disabled = true;
            document.getElementById("occu_inti_closure_date").disabled = true;
        }
        else {
            document.getElementById("discontinue_date").disabled = false;
            document.getElementById("occu_closure_date").disabled = false;
            document.getElementById("occu_inti_closure_date").disabled = false;
        }
    });

    $('#discontinue_type').change(function(){

        var discontinue_type = document.getElementById("discontinue_type").value;

        if(discontinue_type == 0) {
            document.getElementById("discontinue_date").disabled = true;
            document.getElementById("occu_closure_date").disabled = true;
            document.getElementById("occu_inti_closure_date").disabled = true;
        }
        else if(discontinue_type == 1 || discontinue_type == 2) {
            document.getElementById("discontinue_date").disabled = false;
            document.getElementById("occu_closure_date").disabled = false;
            document.getElementById("occu_inti_closure_date").disabled = false;
        }
        else {
            document.getElementById("discontinue_date").disabled = false;
            document.getElementById("occu_closure_date").disabled = false;
            document.getElementById("occu_inti_closure_date").disabled = false;
        }
    });

    function isNumber(evt) {

    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;

    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        return false;
    }
    return true;
  });
  
  $('#discontinue_status').change(function(){
      
      var discontinue_status =document.getElementById('discontinue_status').value;
      if($discontinue_status == 3){
          document.getElementById("edit").disabled = true;
      } else {
          document.getElementById("edit").disabled = false;
      }
  });
  
/*  
  function Button1_onclick() 
    {
        var x=document.getElementById("occu_name_marathi");
        var y=document.getElementById("occu_add1_marathi");
        x.value=""; y.value="";
        x.focus(); y.focus();
    }
*/
</script>

 <script type="text/javascript" src="http://www.google.com/jsapi"></script>

 <script type="text/javascript" >
 	google.load("elements", "1", {
            packages: "transliteration"
          });
      function onLoad() {
        var options = {
            sourceLanguage:
                google.elements.transliteration.LanguageCode.ENGLISH,
            destinationLanguage:
                google.elements.transliteration.LanguageCode.MARATHI,
            shortcutKey: 'ctrl+g',
            transliterationEnabled: true
        };
        var control =
            new google.elements.transliteration.TransliterationControl(options);
        control.makeTransliteratable(['occu_name_marathi']);
        control.makeTransliteratable(['occu_add1_marathi']);
        control.makeTransliteratable(['occu_add2_marathi']);
        control.makeTransliteratable(['occu_add3_marathi']);
        control.makeTransliteratable(['occu_add4_marathi']);
        control.makeTransliteratable(['occu_pin_marathi']);
        control.makeTransliteratable(['occu_area_marathi']);
      }
      google.setOnLoadCallback(onLoad);
 </script>