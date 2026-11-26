<?php foreach ($record_supplier as $row) {
		
	$s_id = $row->supplier_type_id;
	$s_type = $row->supplier_type;
	$s_desc = $row->remark;

} ?>


<section class="content-header">
	  <h1>
	   Supplier Type
	    <small>edit</small>
	  </h1>     
  </section>        
  <section class="content">
	<div class="row">
		<div class="col-md-12">
         		<div class="box box-info">
         			<form class="form-horizontal" method="post" action="<?php echo base_url() . 'index.php/'; ?>Supplier/update_supplier_type" id="edit_supp_type">
         				<div class="box-body">        
         					
         					<div class="form-group"> 
         							<div class="col-sm-2">
										<input type="hidden" class="form-control col-sm-2 input-sm" id="supp_id" name="supp_id" readonly value="<?php echo $s_id; ?>"/>
									</div>
         					</div>
         					
         					<div class="form-group">
								<label  class="col-sm-2 control-label">Supplier Type</label>
								<div class="col-sm-6">
									<input type="text" class="form-control col-sm-2 input-sm" id="supp_type" name="supp_type" value="<?php echo $s_type; ?>">
	               				</div>
							</div>
							
	         				<div class="form-group">						
								<label  class="col-sm-2 control-label">Description</label>
								<div class="col-sm-6">
				 					<textarea rows="2" class="form-control col-sm-2 input-sm" id="desc" name="desc" ><?php echo $s_desc; ?></textarea>
			        			</div>
	         			</div>	
	         				
         				<div class="col-sm-offset-4">								
								<button type="submit" name="add" class="btn bg-red ">Update</button>
								<button type="reset" class="btn bg-red ">Reset</button>
						</div>
						</div> <!-- End box -->
         			</form> <!-- End form -->          		
        	</div> <!-- End box-info -->
   		</div> <!-- End col -->	
   		</div> <!-- End Row -->	
  </section> <!-- End Section -->	
  </div>
  <!-- /.content-wrapper -->

<script>

$('#edit_supp_type').validate({
	rules : {

		supp_type : {
			required : true,

		},

		
		desc : {
			required : true,	
		},	
	},
	messages : {

		supp_type : {
			required : "Please enter Supplier Type",
		},
		
		
		
		desc : {
			required : "Please enter Description",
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