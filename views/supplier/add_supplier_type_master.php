<section class="content-header">
	  <h1>
	   Supplier Type
	    <small>add</small>
	  </h1>     
  </section>        
  <section class="content">
	<div class="row">
		<div class="col-md-12">
         		<div class="box box-info">
         			<form class="form-horizontal" method="post" action="<?php echo base_url() . 'index.php/'; ?>Supplier/add_supplier_type" id="supp_type">
         				<div class="box-body">         				
	         				<div class="form-group">
								<label  class="col-sm-2 control-label">Supplier Type</label>
								<div class="col-sm-6">
									<input type="text" class="form-control col-sm-2 input-sm" id="supp_type" name="supp_type" placeholder="Supplier Type">
	               				</div>
							</div>
							<div class="form-group">						
								<label  class="col-sm-2 control-label">Description</label>
								<div class="col-sm-6">
				 					<textarea rows="2" class="form-control" id="desc" name="desc" placeholder="Description"> </textarea>
			        			</div>
	         			</div>	
	         				
         				<div class="col-sm-offset-4">								
								<button type="submit" name="add" class="btn bg-red ">Submit</button>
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

$('#supp_type').validate({
	rules : {

		supp_type : {
			required : true,

		},

		supp_code : {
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
		
		supp_code : {
			required : "Please enter Item Code",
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