<div class="page-content-wrapper">
<div class="page-content">
<div class="page-bar"></div>
<!--START CONTENT HERE -JC -->
<div class="clearfix"></div>
<section class="content-header">
  <h3>Items</h3>
  <ol class="breadcrumb">
	<li><a href="<?php echo site_url("dashboard"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
	<li><a href="javascript:void(0)"> Masterfile</a></li>
	<li class="active">Items</li>
  </ol>
  <div class="content-notification"></div>
</section>
<section class="content">
<div class="row">
<div class="col-md-12">
<!-- BEGIN EXAMPLE TABLE PORTLET-->
<div class="portlet light bordered">
<div class="portlet-body">
<?php
for ($i=0; $i<sizeof($privileges); $i++) { 
  if ($privileges[$i]->privilege_name == "Inventoryitems_add") {                
  echo '<div id="items_toolbar">
    <button class="btn btn-info btn-sm" onclick="add_Inventoryitems()"><i class="glyphicon glyphicon-plus"></i> ADD ITEM</button></a>
  </div>';     
  }
}
?> 
<table id="table_Inventoryitems" class="table table-striped table-bordered table-hover" 
        data-search="true" 
        data-toolbar="#items_toolbar"
        data-pagination="true"
        data-show-export="true"
        data-show-columns="true"
        data-mobile-responsive="true"
        data-sort-name = "item_description"
        data-sort-order = "asc"
        data-check-on-init="true"
        data-page-list="[10, 25, 50, 100, ALL]">
  <thead>
    <tr>
      <th data-field="code" data-width="160" data-sortable = "true">Code</th>
      <th data-field="item" data-sortable="true">Item</th>
      <th data-field="uom" data-width="125" data-sortable="true" data-align="center">Uom</th>
      <th data-field="category" data-width="165" data-sortable="true" data-align="left">Category</th>
      <th data-field="company" data-width="125" data-sortable="true" data-align="left">Company</th>
      <th data-field="action" data-width="125" data-align="center">Action</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td colspan="6" class="text-center">Loading... Please Wait</td>
    </tr>
  </tbody>
</table>
</div>
</div>
<!-- END EXAMPLE TABLE PORTLET-->
</div>
</div>
<!--END CONTENT-->
</section>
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
<div class="modal-body">
<form action="#" id="form_Inventoryitems" class="form-horizontal">
  <input type="hidden" value="" name="id"/>                    
  <input name="id" class="form-control" type="hidden" >
  <div class="form-group">
    <label class="control-label col-md-4">Code *</label>
    <div class="col-md-8">
      <input type="text" class="form-control" id="item_code" name="item_code" data-validation="required" />
    </div>
  </div>
  <div class="form-group">
    <label class="control-label col-md-4">Item Description *</label>
    <div class="col-md-8">
      <input name="item_description" class="form-control" type="text" data-validation="required" />
    </div>
  </div>
  <div class="form-group">
    <label class="control-label col-md-4">Unit *</label>
    <div class="col-md-8">
      <select data-placeholder="Select an option" name="uom" class="form-control select2" id="uom" data-validation="required">
      <option selected disabled>&nbsp;</option>
      <?php foreach($uom as $row){ 
        echo '<option value="'.$row->uom_code.'">'.$row->uom_desc.'</option>'; 
      } ?>
      </select>
    </div>
  </div>
  <div class="form-group">
      <label class="control-label col-md-4">Category</label>
      <div class="col-md-8">
        <select data-placeholder="Select an option" name="item_category" class="form-control select2" id="item_category">
          <option selected disabled>&nbsp;</option>
        </select>
      </div>
    </div>
  <div class="form-group">
    <label class="control-label col-md-4">Company</label>
    <div class="col-md-8">
        <select data-placeholder="Select an option" name="company" class="form-control select2" id="company">
        <option selected disabled>&nbsp;</option>
        <?php foreach($companies as $row) { 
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