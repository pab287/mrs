<div class="page-content-wrapper">
<div class="page-content">
<div class="page-bar"></div>
<!--START CONTENT HERE -JC -->
<div class="clearfix"></div>
<section class="content-header">
  <h3>Unit of Measure</h3>
  <ol class="breadcrumb">
	<li><a href="<?php echo site_url("dashboard"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
	<li><a href="javascript:void(0)"> Masterfile</a></li>
	<li class="active">Unit of Measure</li>
  </ol>
  <div class="content-notification"></div>
</section>
<section class="content">
<div class="row">
<!-- <div class="col-md-8"> -->
<div class="col-md-12">
<!-- BEGIN EXAMPLE TABLE PORTLET-->
<div class="portlet light bordered">
<div class="portlet-body">
<?php
  for ($i=0; $i<sizeof($privileges); $i++) { 
    if ($privileges[$i]->privilege_name == "Uom_add"){                
      echo '<div id="unit_toolbar">
      <button class="btn btn-info btn-sm" onclick="add_Uom()"><i class="glyphicon glyphicon-plus"></i> ADD UNIT</button></a>
      </div>';     
    }
  }
?> 
<table id="table_Uom" class="table table-striped table-bordered table-hover"
data-toolbar="#unit_toolbar"
data-search="true" 
data-pagination="true"
data-show-export="true"
data-show-columns="true"
data-mobile-responsive="true"
data-sort-name = "desc"
data-sort-order = "asc"
data-check-on-init="true"
data-page-list="[10, 25, 50, 100, ALL]">
<thead>
<tr>
<th data-field="code" data-width="160" data-sortable="true">Code</th>
<th data-field="desc" data-sortable="true">Description</th>
<th data-field="action" data-width="125" data-align="center">Action</th>
</tr>
</thead>
<tbody>
  <tr>
    <td colspan="3" class="text-center">Loading... Please Wait</td>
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
<?Php $this->load->view('Uom_js'); ?> 
</script>
<div class="modal fade" id="modal_form_Uom" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h3 class="modal-title">Unit Of Measure</h3>
      </div>
      <div class="modal-body">
      <form id="form_Uom" class="form-horizontal">
        <input type="hidden" value="" name="id" id="id"/> 
        <div class="form-group">
          <label class="control-label col-md-4">Code *</label>
          <div class="col-md-8">
            <input name="code"  id="code" placeholder="Enter Code" class="form-control" type="text" data-validation="required" />
          </div>
        </div>
        <div class="form-group">
          <label class="control-label col-md-4">Description *</label>
          <div class="col-md-8">
            <input name="desc" id="desc" placeholder="Enter Desc" class="form-control" type="text" data-validation="required" />
          </div>
        </div>
      </form>
      </div>
      <div class="modal-footer">
        <button type="button" id="btnSave" onclick="save_Uom()" class="btn btn-success">Save</button>
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div>