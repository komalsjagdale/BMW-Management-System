	
<section class="content-header">
	  <h1>
	Supplier Master Reports
	    <small> </small>
	  </h1>     
  </section>  

	<section class="content">
	 <div class="row">
		 <div class="col-md-12">		 	 
		 	 <div class="box box-info">				
				<div class="box-body">
					
					<div class="form-group"> 
						<div class="col-sm-offset-5">  
							<table>
								<tr>
									<td>
										<form target="_blank" class="form-horizontal" action="<?php echo base_url().'index.php/'; ?>reports/print_supplier" id="ques1" method="post" name="ques1" >
											<input type="submit" id="print" value="Print" class="btn btn-sm bg-red"/>
										</form>	
									</td>
								<td>&nbsp;</td>
									<td>
										<form class="form-horizontal" action="<?php echo base_url().'index.php/'; ?>export_to_excel/export_supplier" id="ques1" method="post" name="ques1" >
											<input type="submit" id="export" value="Export to excel" class="btn btn-sm bg-red"/>	    
										</form>
									</td>	
								</tr>
							</table>
						</div>
				</div>
					
					
					
					
<!--					
	<div class="col-sm-offset-5">  				
		<a target="blank" href="<?php echo base_url() ?>index.php/reports/print_supplier" class="btn btn-sm bg-red" title="print" id="print" value="Print" ><span class="fa fa-print"></span></a>
		<input type="button" id="print" onclick="<?php echo base_url() ?>index.php/pmc/reports/print_qualification()" value="Print" class="btn bg-red" />
	 </a>
	   <a href="<?php echo base_url() ?>index.php/export_to_excel/export_supplier" class="btn btn-sm bg-red " title="Export" id="export" value="Export to excel" ><span class="fa fa-file-excel-o"></span></a>
		<input type="button" id="export" value="Export to excel" class="btn bg-red" />
	 </a>
	</div>
	-->
	<table id="example" class="table table-bordered table-striped">
				<thead>
					<tr class="colHeaders">
                        <th class="ui-resizable">
                        	 <span class="columnLabel">Sr.No.</span>
            				<div class="resizeHelper ui-resizable-handle ui-resizable-e"></div>
            			</th>
                        <th class="ui-resizable">
                        	 <span class="columnLabel">Name</span>
            				<div class="resizeHelper ui-resizable-handle ui-resizable-e">&nbsp;</div>
            			</th>
                        <th class="ui-resizable">
                        	 <span class="columnLabel">FirstName</span>
            				<div class="resizeHelper ui-resizable-handle ui-resizable-e">&nbsp;</div>
            			</th>
                        <th class="ui-resizable">
                        	 <span class="columnLabel">LastName</span>
            				<div class="resizeHelper ui-resizable-handle ui-resizable-e">&nbsp;</div>
            			</th>
                        <th class="ui-resizable">
                        	 <span class="columnLabel">Type</span>
            				<div class="resizeHelper ui-resizable-handle ui-resizable-e">&nbsp;</div>
            			</th>
                        <th class="ui-resizable">
                        	 <span class="columnLabel">Email</span>
            				<div class="resizeHelper ui-resizable-handle ui-resizable-e">&nbsp;</div>
            			</th>
                        <th class="ui-resizable">
                        	 <span class="columnLabel">TelePhone</span>
            				<div class="resizeHelper ui-resizable-handle ui-resizable-e">&nbsp;</div>
            			</th>
                        <th class="ui-resizable">
                        	 <span class="columnLabel">Mobile</span>
            				<div class="resizeHelper ui-resizable-handle ui-resizable-e">&nbsp;</div>
            			</th>
                        <th class="ui-resizable">
                        	 <span class="columnLabel">Fax NO</span>
            				<div class="resizeHelper ui-resizable-handle ui-resizable-e">&nbsp;</div>
            			</th>
                        <th class="ui-resizable">
                        	 <span class="columnLabel">Address1</span>
            				<div class="resizeHelper ui-resizable-handle ui-resizable-e">&nbsp;</div>
            			</th>
                        <th class="ui-resizable">
                        	 <span class="columnLabel">Address2</span>
            				<div class="resizeHelper ui-resizable-handle ui-resizable-e">&nbsp;</div>
            			</th>
                        <th class="ui-resizable">
                        	 <span class="columnLabel">City</span>
            				<div class="resizeHelper ui-resizable-handle ui-resizable-e">&nbsp;</div>
            			</th>
                        <th class="ui-resizable">
                        	 <span class="columnLabel">State</span>
            				<div class="resizeHelper ui-resizable-handle ui-resizable-e">&nbsp;</div>
            			</th>
                        <th class="ui-resizable">
                        	 <span class="columnLabel">Website</span>
            				<div class="resizeHelper ui-resizable-handle ui-resizable-e">&nbsp;</div>
            			</th>
                        <th class="ui-resizable">
                        	 <span class="columnLabel">Date</span>
            				<div class="resizeHelper ui-resizable-handle ui-resizable-e">&nbsp;</div>
            			</th>
					</tr>
				</thead>
				<?php $counter = 1;
	 			foreach($record_supplier as $row):?>
			   	<tr>
		   			<td ><?php echo  $counter; ?></td>
		   			<td ><?php echo  $row->supp_name; ?></td>
		   			<td ><?php echo  $row->supp_firstname; ?></td>
		   			<td ><?php echo  $row->supp_lastname; ?></td>
		   			<td ><?php if($row->supp_type== '1') echo  "Bag Sale(Plastic Bag)"; else if($row->supp_type== '2') echo  "Sticker"; ?></td>
		   			<td ><?php if($row->supp_email != 'NULL') echo  $row->supp_email; ?></td>
		   			<td ><?php if($row->supp_telephone != 'NULL') echo  $row->supp_telephone; ?></td>
		   			<td ><?php if($row->supp_mobile != 'NULL') echo  $row->supp_mobile; ?></td>
		   			<td ><?php if($row->supp_faxno != 'NULL') echo  $row->supp_faxno; ?></td>
		   			<td ><?php echo  $row->supp_add1; ?></td>
		   			<td ><?php if($row->supp_add2 != 'NULL') echo  $row->supp_add2; ?></td>
		   			<td ><?php if($row->supp_city != 'NULL') echo  $row->supp_city; ?></td>
		   			<td ><?php if($row->supp_state != 'NULL') echo  $row->supp_state; ?></td>
		   			<td ><?php if($row->supp_website != 'NULL') echo  $row->supp_website; ?></td>
		   			<td ><?php
		   				$time= strtotime($row->supp_date);
						$sup_date= date('d-M-Y',$time);
		   				?>
		   			<?php  echo  $sup_date; ?></td>
		   		</tr>
			   	 <?php $counter++;
				  endforeach;?>
		   	</table>
		   </div>
	 </div>
	</div>
</div>
</section>
</div>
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
    
</script>