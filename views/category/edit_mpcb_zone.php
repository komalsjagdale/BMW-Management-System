<section class="content-header">
	  <h1>
	MPCB Zone Details
	    <small>edit </small>
	  </h1>     
  </section>  

	<section class="content">
	 <div class="row">
		 <div class="col-md-12">		 	 
		 	 <div class="box box-info">
<form class="form-horizontal" action="<?php echo base_url().'index.php/'; ?>category/update_mpcb_zone_details" id="question" method="post" name="question" >

	<?php foreach($mpcb_zone_details as $row):?>	
			
			<div class="box-body">	
			<div class="form-group">
			<label class="col-sm-2 control-label"> Zone:</label>
			<div class="col-sm-4">
			<select required name="zone_id" id="zone_id" class='form-control' tabindex="1">
			<option value="">---Select---</option>
				<?php foreach($zone_list as $r):?>
					<option <?php if($row->zone_id==$r->z_id) echo 'selected'; ?> value="<?php echo $r->z_id?>" ><?php echo $r->zonename?></option>
				 <?php endforeach;?>
			</select>
        		</div>
      		</div>
 	 			
	 	 	 		<div class="form-group">
						<label class="col-sm-2 control-label">MPCB Zone<span class="text-red"> * </span> :</label>
						<div class="col-sm-4">
		  				<input id="mpcb_zone_name" name="mpcb_zone_name" type="text" tabindex="2" class="form-control col-sm-2 input-sm" value="<?php echo $row->mpcb_zone_name;?>" required/>
		  				</div>
		  			</div>	
					<div class="form-group">
						<label class="col-sm-2 control-label"> RO/Ward:</label>
						<div class="col-sm-4">
						  <select  name="occu_ward" id="occu_ward" class="form-control select2" tabindex="3">
							<option value="">---Select---</option>
							<?php foreach($ward_records as $s):?>
							<option <?php if($row->ward_id==$s->ward_id) echo 'selected'; ?> value="<?php echo $s->ward_id?>" ><?php echo $s->ward_name?></option>
							<?php endforeach;?>
					    	  </select>
						</div>
							
					</div>			  			
		  			<div class="col-sm-offset-2">
		  					<input type="hidden" name="mpcbzone" value="<?php echo $row->mpcb_z_id; ?>"/>		  				
		  					<input type="submit" id="save1" name="save" value="Update" class="btn bg-red" tabindex="4"/>
		  			</div>
  			</div>
		</form>
	
	<?php endforeach;?>
 </div>
	</div>
	</div>
     </section>

</div>

<script>
$('#question').validate({
	rules : {

		mpcb_zone_name : {
				required : true,
				alphanum:true,
		},
		
	 },
	messages : {
		
		mpcb_zone_name : {
				required :  "Please enter Zone Name",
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
