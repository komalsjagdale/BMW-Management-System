    <section class="content-header">
      	<h1>
      	Supplier
        <small>List</small>
      	</h1>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table id="example" class="table table-bordered table-striped">
                <thead>
                <tr class="headings">                	  
	                  <th>Sr.No.</th>
	                  <th>Company Name</th>
	                  <th>Contact Person</th>
	                  <th>Email</th>	                  
	                  <th>Mobile</th>	                  
	                  <th>Address</th>	                  
	                  <th>Action</th>	                 
                </tr>
                </thead>
                <tbody>
                <?php $counter = 1;
	 			foreach($record_supplier as $row):?>
			   	<tr>
		   			<td><?php echo  $counter; ?></td>
		   			<td><?php echo  $row->supp_name; ?></td>
		   			<td><?php echo  $row->supp_firstname.' '.$row->supp_lastname; ?></td>
		   			<td ><?php if($row->supp_email != 'NULL') echo  $row->supp_email; ?></td>		   			
		   			<td ><?php if($row->supp_mobile != 'NULL') echo  $row->supp_mobile; ?></td>		   			
		   			<td ><?php echo  $row->supp_add1.','.$row->supp_add2.','.$row->supp_city; ?></td>
		   			
		   			<td>
		   				<a href="<?php echo base_url() . 'index.php/supplier/edit_supplier/'.$row->supp_id; ?>" title="Edit" class="btn btn-xs bg-red"><span class="fa fa-edit"></span></a>
		   				<a title="Delete" id="delete" class="btn btn-xs bg-red delete" href="javascript:delete_area(<?php echo $row->supp_id;?>)"><span class="fa fa-trash"></span></a>		   			
		   			</td>
		   		</tr>
			   	 <?php $counter++;
				  endforeach;?>
		               
                </tbody>
              </table>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
 
<!-- page script -->
<script>
var asInitVals = new Array();
    $(document).ready(function () {
        var oTable = $('#example').dataTable({
            "oLanguage": {
                "sSearch": "Search all columns:"
            },
            "aoColumnDefs": [
                {
                    'bSortable': true,
                    'aTargets': [0]
                } //disables sorting for column one
    ],
            'iDisplayLength': 10,
            "sPaginationType": "full_numbers",
        });
        $("tfoot input").keyup(function () {
            /* Filter on the column based on the index of this element's parent <th> */
            oTable.fnFilter(this.value, $("tfoot th").index($(this).parent()));
        });
        $("tfoot input").each(function (i) {
            asInitVals[i] = this.value;
        });
        $("tfoot input").focus(function () {
            if (this.className == "search_init") {
                this.className = "";
                this.value = "";
            }
        });
        $("tfoot input").blur(function (i) {
            if (this.value == "") {
                this.className = "search_init";
                this.value = asInitVals[$("tfoot input").index(this)];
            }
        });
    });
    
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
          			window.location.href="<?php echo $_SERVER['PHP_SELF']?>";    
            	 }
        	});


		  }
		else
		  {
		  x="You pressed Cancel!";
		  }
	};
</script>
