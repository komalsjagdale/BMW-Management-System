<section class="content-header">
	  <h1>
	MPCB Zone Details
	    <small> add</small>
	  </h1>     
  </section>  

	<section class="content">
	 <div class="row">
		 <div class="col-md-12">		 	 
		 	 <div class="box box-info">
			<form class="form-horizontal" action="<?php echo base_url().'index.php/'; ?>category/add_mpcb_zone_data" id="question" method="post" name="question" >
				<div class="box-body">	
				<div class="form-group">
					 <label class="control-label col-sm-2">Zone:</label>
						<div class="col-md-4">
							<select  name="zone_id" id="zone_id"  class="form-control" tabindex="1" >
							<option value="">---Select---</option> 	
							<?php foreach($zone_list as $r):?>
								<option  value="<?php echo $r->z_id?>" ><?php echo $r->zonename;?></option>
							 	<?php endforeach;?>
						    </select>
						</div>
						</div>    			
	 	 	 		<div class="form-group">
						<label class="col-sm-2 control-label">MPCB Zone <span class="text-red"> * </span>:</label>
						<div class="col-sm-4">
		  				<input id="mpcb_zone_name" name="mpcb_zone_name" onblur="" type="text" tabindex="2" class="form-control col-sm-2 input-sm" placeholder="Eg.MPCB Zone1,MPCB Zone2,etc." required/>
		  				</div>
		  			</div>	

					  <div class="form-group">
					  <label class="control-label col-sm-2"> RO/Ward:</label>
					  <div class="col-md-4">
									<select name="occu_ward" id="occu_ward" class="form-control" tabindex="3" >
										<option value="">---Select---</option>
										<?php foreach ($ward_records as $r): ?>
											<option value="<?php echo $r->ward_id ?>"><?php echo $r->ward_name ?></option>
										<?php endforeach; ?>
									</select>
								</div>
		  			</div>	

		  			<!--<tr>
		  				<td colspan="2"><label id="user_exits" style="color: red;"></label>
		  			</tr>-->
		  			
		  			
		  			<div class="col-sm-offset-2">
		  				
		  				<input type="submit"  value="ADD" class="btn bg-red" tabindex="4"/>
		  			</div>
	</div>
	</form>
	</div>
	</div>
	</div>
	</section>
	
</div>
<!-- <script>
function check_category_exist()
{
       $.ajax
       ({
			url: "<?php echo site_url('pmc/ajax_validation/check_category_exist'); ?>",
			type: 'POST',
			dataType: "json",
			data: {category_name: $('#category_name').val()  },
			success: function(msg) {
				//alert(msg);
				if(msg !=0)
				{
					$('#user_exits').html("Category Name Already Exits");
					$('#category_name').val('');
				}
				else
				{
					$('#user_exits').html("");
				}
		}
		});
}
function delete_area(id) {
	 var x;
	var r=confirm("Are you sure you want to delete record?!");
		if (r==true)
		  {
		  	$.ajax({
             		url: "<?php echo base_url()?>index.php/category/delete_category",
             		type: "POST",
             		dataType: "json",
             		data: {post_id:id} ,
             		success: function(msg) {

          			 jQuery('body').load("<?php echo site_url('category/add_category'); ?>");
            	 }
        	});

		  }
		else
		  {
		  x="You pressed Cancel!";
		  }
	};
</script> -->
<script>
	var intRegex = /[0-9 -()+]+$/;
	var dateRegex = /(\d{1,2}\-\d{1,2}\-\d{4})/gm;
	var phoneNumber = /(^\d{11}$)/;
	var mobileNumber = /(^\d{10}$)/;
	var decimal= /^[-+]?(?:\d+\.?\d*|\.\d+)$/;

// 	jQuery('#question').submit(function(){

// 		var failed = false;
// 		if(jQuery('#category_name').val() == "")
// 		{
// 			alert("Please enter a valid category name.");
// 			failed = true;
// 		}

// 		if(!failed&&(jQuery('#prefix').val() == "" ))
// 		{
// 			alert("Please enter a prefix of category.");
// 			failed = true;
// 		}

// if(failed == true){
// 			return false;
// 		}
// });

$('#question').validate({
	rules : {

		
		mpcb_zone_name : {
				required : true,
				alphanum:true,
		},
		
		
	 },
	messages : {
		
		mpcb_zone_name : {
				required :  "Please enter MPCB Zone Name",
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
