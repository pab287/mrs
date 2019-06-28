
<div class="page-content-wrapper">
                    <div class="page-content">
                        <div class="page-bar">
                           
                        </div>
                        <!--START CONTENT HERE -JC -->

                          <div class="clearfix"> </div>
                        <br>

                         <div class="row">
                            <div class="col-md-12">
                                <!-- BEGIN EXAMPLE TABLE PORTLET-->
                                <div class="portlet light bordered">
                                    <div class="portlet-title">
                                        <div class="caption font-dark">
                                            <i class="icon-settings font-dark"></i>
                                            <span class="caption-subject bold uppercase">Items Master File</span>
                                        </div>
                                        <div class="tools"> </div>
                                    </div>
                                    <div class="col-md-6">
                                                    <div class="btn-group">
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
                                                    </div>
                                                </div>
                                    <div class="portlet-body">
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
                      <th data-field="code"  data-sortable = "true">Code</th>
                      <th data-field="item"  data-sortable = "true">Item</th>
                      <th data-field="uom"  data-sortable = "true">Uom</th>
                      <th data-field="action" style="width:125px;">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                  </tbody>
                </table>
                                    </div>
                                </div>
                                <!-- END EXAMPLE TABLE PORTLET-->
                            </div>
                        </div>
                        <!--END CONTENT-->
                        
                    </div>
                </div>
  <script type="text/javascript">
                <?Php $this->load->view('items_js');?>  
           </script>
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
                <label class="control-label col-md-3">Code</label>
                <div class="col-md-6">
                  <!-- <select style="width: 95%"  data-placeholder="Select..." name="items_cat" class="form-control" id="cat">
                    <option selected disabled>Select Category</option>
                    <?php foreach($subcat as $row) 
                    { 
                        $reference=str_pad($row->refno, 4, "0", STR_PAD_LEFT);
                       echo '<option value="'.$row->item_cat.'-'.$reference.'">'.$row->item_cat.'-'.$reference.'|'.$row->description.'</option>'; 
                    } ?>
                  </select> -->
                  <input type="text" class="form-control" id="item_code" name="item_code">
                </div>
              </div>

              <div class="form-group">
                <label class="control-label col-md-3">Company</label>
                <div class="col-md-6">
                  <select style="width: 95%" data-placeholder="choose unit of measure..." name="company" class="form-control" id="company">
                    <option selected disabled id="uom_def">Company</option>
                    <?php foreach($companies as $row) 
                    { 
                       echo '<option value="'.$row->code.'">'.$row->code.'</option>'; 
                    } ?>
                  </select>
                </div>
              </div>
           </form>
                    </div>
                    <div class="modal-footer">
                      <button type="button" id="btnSave" onclick="save_Inventoryitems()" class="btn btn-success">Save</button>
                      <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                  </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->            
</div>