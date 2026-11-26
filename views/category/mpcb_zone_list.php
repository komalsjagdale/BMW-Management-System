    <section class="content-header">
      	<h1>
      	MPCB Zone Details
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
                    <th>Zone</th>                  
                    <th>MPCB Zone </th> 
                    <th>RO/Ward  </th>                                   	                                                    	                  
	                  <th>Action</th>
	                 
                </tr>
                </thead>
                <tbody>
                	<?php $counter = 1;
	 			foreach($mpcb_zone_records as $row):?>
			   	<tr>
		   			<td ><?php echo  $counter; ?></td>
             <td ><?php echo  $row->zonename ?></td>
		   			<td ><?php echo  $row->mpcb_zone_name ?></td>
             <td ><?php echo  $row->ward_name ?></td>
	   				   			
		   			<td>
		   			<a href="<?php echo base_url() . 'index.php/category/edit_mpcb_zone_details/'.$row->mpcb_z_id; ?>" title="Edit" class="btn btn-sm bg-red"><span class="fa fa-edit"></span></a>
		   			<a title="Delete" class="btn btn-sm bg-red"  href="javascript:delete_area(<?php echo $row->mpcb_z_id;?>)"><span class="fa fa-trash"></span></a>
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
             		url: "<?php echo base_url()?>index.php/Category/delete_mpcb_zone",
             		type: "POST",
             		dataType: "json",
             		data: {post_id:id} ,
             		success: function(msg) {
            	 		if(msg==1)
                        {
                      		alert("The record is deleted!");
                			 window.location.href="<?php echo $_SERVER['PHP_SELF']?>";        
                        }
                        else
                        {
                          alert("The record is not deleted!");
                        }
                     },
                     error: function(xhr, textStatus, errorThrown)
                     {
                        alert('Cannot deleted mater records ');
                            }
                        });
          }
		else
		  {
		  x="You pressed Cancel!";
		  }
	};
</script>
