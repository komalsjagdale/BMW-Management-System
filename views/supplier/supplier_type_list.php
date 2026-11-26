    <section class="content-header">
      <h1>
      Supplier Type 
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
                	<th>Sr No.</th>
	                  <th>Supplier Type</th>
	                  <th>Description</th>
	                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
               	<?php $i=1; foreach($record_supplier as $row) { ?>
                    <tr>
                    	<td><?php echo $i ?></td>
                     	<td><?php echo $row->supplier_type; ?></td>
                    	<td><?php echo $row->remark; ?></td> 
                    	
	                	  <td>
		                  		<a href="<?php echo base_url() . 'index.php/Supplier/edit_supplier_type/'.$row->supplier_type_id; ?>" title="Edit" class="btn btn-sm bg-red"><span class="fa fa-edit"></span></a>
		                  		<a title="Delete" class="btn btn-sm bg-red" href="javascript:delete_supplier_type('<?php echo $row->supplier_type_id ?>')"><span class="fa fa-trash"></span></a>
		                  </td>
	                </tr> 
	                  <?php $i++; } ?> 
                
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
    
    function delete_supplier_type(id)
        {   
        	//alert("hi");     	
	    	var r= confirm("Are you sure you want to delete?");
	    		if(r == true)
		      	{
		      		$.ajax({
	             		url: "<?php echo base_url()?>index.php/Ajax_validation/delete_supplier_type",
	             		type: "POST",
	             		dataType: "json",
	             		data: {supplier_type_id:id} ,
	             		success: function(res) {
            	 			if(res == 1) {
                                alert("Record deleted");    							 
                                location.reload();                        		  
                        	}
                            else {
                          	    alert("The record is not deleted!");
                            }
                         },
                    });
		      		return true;
		      	}
	            else
		        return false;
	       		    
        }
</script>