
<div class="page-content-wrapper">
                    <div class="page-content">
                        <div class="page-bar">
                           
                        </div>
                        <!--START CONTENT HERE -JC -->

                          <div class="clearfix"> </div>
                        <br>

                        
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
          <h1> Item Masterfile<small></small> </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Masterfile</a></li>
            <li><a href="#">Item</a></li>
          </ol>
        </section>


        <!-- Main content -->
        <section class="content">

          <!-- Default box -->
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Item List</h3>
            </div>
            <div class="box-body table-responsive">
              <div class="box box-success collapsed-box">
                <div class="box-header with-border">
                  <h3 class="box-title">Query Builder</h3>
                  <div class="box-tools pull-right">
                    <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i></button>
                  </div><!-- /.box-tools -->
                </div><!-- /.box-header -->
                <div class="box-body" style="display: none;">
                  <div id="builder"></div>
                  <div class="btn-group" style="width:100%">
                    <input type="button" class="btn btn-warning reset" value="Reset" />
                    <input type="button" class="btn btn-primary parse-sql" value="Run" />
                  </div>
                  <textarea class="form-control sql-parsed" rows="1" id="sql-parsed" name="sql-parsed"></textarea>
                </div><!-- /.box-body -->
              </div>
             
             
              <!--- Start of custom details-->
              
		     <?php
		      for ($i=0; $i<sizeof($privileges); $i++) { 
		        if ($privileges[$i]->privilege_name == "Inventoryitems_add") 
		         {                
					echo '<div id="toolbar">
		              <button class="btn btn-info" onclick="add_Inventoryitems()"><i class="glyphicon glyphicon-plus"></i> Add Item</button></a>
		           </div>';     
		         }
		     	}
		    ?> 
           
             <!--- <button class="btn btn-primary" id="btnPrint" onclick="printlist()"><i class="glyphicon glyphicon-print"></i> Print List</button>-->
 
                <table id="table_Inventoryitems" class="table table-striped table-bordered table-hover" 
                        data-search="true" 
                        data-pagination="true"
                        data-show-export="true"
                        data-show-columns="true"
                        data-mobile-responsive="true"
                        data-sort-name = "item_description"
                        data-sort-order = "asc"
                        data-check-on-init="true"
                        data-filter-control = "true"
                        data-page-list="[10, 25, 50, 100, ALL]">
                  <thead>
                    <tr>
					  <th data-field="cat"  data-sortable = "true">Category</th>
             <th data-field="inventorycode"  data-sortable = "true">Sub-Category</th>
<th data-field="barcode"  data-sortable = "true">Item Code</th>
<th data-field="item_description"  data-sortable = "true">Item Description</th>
<th data-field="uom"  data-sortable = "true">Uom</th>
<th data-field="non_stock"  data-sortable = "true">Non Stock</th>
                      <th data-field="action" style="width:125px;">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                  </tbody>
                </table>
             <?php
		      for ($i=0; $i<sizeof($privileges); $i++) { 
		        if ($privileges[$i]->privilege_name == "Inventoryitems_add") 
		         {                
					echo '<div id="toolbar">
		              <button class="btn btn-success" onclick="add_Inventoryitems()"><i class="glyphicon glyphicon-plus"></i> Add Item</button></a>
		           </div>';     
		         }
		     	}
		    ?> 
           
              </div>

              <!-- JAVASCRIPT -->
              <script src="<?php echo base_url();?>assets/plugins/jQuery/jQuery-2.1.4.min.js"></script>
              <script src="<?php echo base_url();?>assets/plugins/bootstrap-table-develop/dist/bootstrap-table.js"></script>
              <script src="<?php echo base_url();?>assets/plugins/bootstrap-table-develop/dist/extensions/mobile/bootstrap-table-mobile.js"></script>
              <script src="<?php echo base_url();?>assets/plugins/bootstrap-table-develop/dist/extensions/export/bootstrap-table-export.js"></script>
              <script src="<?php echo base_url();?>assets/plugins/bootstrap-table-develop/dist/extensions/export/tableExport.js"></script>
              <script src="<?php echo base_url();?>assets/plugins/bootstrap-table-develop/dist/extensions/filter-control/bootstrap-table-filter-control.js"></script>
                <link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/select2/select2.min.css">
              <script src="<?php echo base_url();?>assets/plugins/select2/select2.min.js"></script>
              <script type="text/javascript">
	              <?Php $this->load->view('Inventoryitems_js');?>	
         	 </script>
         	 
         	<!-- MODAL FORM -->
<div class="modal fade" id="modal_form_Inventoryitems" role="dialog">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h3 class="modal-title">Item</h3>
        </div>
        <div class="modal-body form">
            <form action="#" id="form_Inventoryitems" class="form-horizontal">

                  <input type="hidden" value="" name="id"/>                    
                  <input name="id" placeholder="Enter Idinventoryite" class="form-control" type="hidden" >
              <!-- <div class="form-group">
                <label class="control-label col-md-3">Inventorycode</label>
                <div class="col-md-6">
                  <input name="inventorycode" placeholder="Enter Inventorycode" class="form-control" type="text" >
                </div>
              </div>

              <div class="form-group">
                <label class="control-label col-md-3">Barcode</label>
                <div class="col-md-6">
                  <input name="barcode" placeholder="Enter Barcode" class="form-control" type="text" >
                </div>
              </div> -->

              <div class="form-group">
                <label class="control-label col-md-3">Item Description</label>
                <div class="col-md-6">
                  <input name="item_description" placeholder="Enter Item Descripti" class="form-control" type="text" >
                </div>
              </div>

              <div class="form-group">
                <label class="control-label col-md-3">Uom</label>
                <div class="col-md-6">
                  <select style="width: 95%" data-placeholder="choose unit of measure..." name="uom" class="form-control" id="uom">
                    <option selected disabled id="uom_def">Select Unit of Measure</option>
                    <?php foreach($uom as $row) 
                    { 
                       echo '<option value="'.$row->uom_code.'">'.$row->uom_desc.'</option>'; 
                    } ?>
                  </select>
                </div>
              </div>

              <!-- <div class="form-group">
                <label class="control-label col-md-3">Non Stock</label>
                <div class="col-md-6">
                  <input name="non_stock" placeholder="Enter Non Stock" class="form-control" type="text" >
                </div>
              </div>

              <div class="form-group">
                <label class="control-label col-md-3">Stock Level</label>
                <div class="col-md-6">
                  <input name="stock_level" placeholder="Enter Stock Level" class="form-control" type="text" >
                </div>
              </div> -->

              <div class="form-group">
                <label class="control-label col-md-3">Item Category</label>
                <div class="col-md-6">
                  <select style="width: 95%"  data-placeholder="Select..." name="items_cat" class="form-control" id="cat">
                    <option selected disabled>Select Category</option>
                    <?php foreach($subcat as $row) 
                    { 
                        $reference=str_pad($row->refno, 4, "0", STR_PAD_LEFT);
                       echo '<option value="'.$row->item_cat.'-'.$reference.'">'.$row->item_cat.'-'.$reference.'|'.$row->description.'</option>'; 
                    } ?>
                  </select>
                </div>
              </div>
           </form>
                    </div>
                    <div class="modal-footer">
                      <button type="button" id="btnSave" onclick="save_Inventoryitems()" class="btn btn-primary">Save</button>
                      <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    </div>
                  </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->         	 
</div>
        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->
      </div><!-- /.content-wrapper -->
      </div><!-- /.content-wrapper -->
      