<?php
$privNames = array();
if($privileges){
foreach($privileges as $priv){ $privNames[] = $priv->privilege_name; }
}
?>
<div class="page-content-wrapper">
<div class="page-content">
<div class="page-bar"></div>
<!--START CONTENT HERE -JC -->
<div class="clearfix"></div>
<section class="content-header">
  <h3>Suppliers</h3>
  <ol class="breadcrumb">
	<li><a href="<?php echo site_url("dashboard"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
	<li><a href="javascript:void(0)"> Masterfile</a></li>
	<li class="active">Suppliers</li>
  </ol>
  <div class="content-notification"></div>
</section>
<section class="content">
<div class="row">
<div class="col-md-12">
<!-- BEGIN EXAMPLE TABLE PORTLET-->
<div class="portlet light bordered">
<div class="portlet-body">
<?php if(in_array("Suppliers_add", $privNames)): ?>
<div id="supplier_toolbar">
<button class="btn btn-info btn-sm" onclick="add_Suppliers()"><i class="glyphicon glyphicon-plus"></i> ADD SUPPLIER</button></a>
</div>
<?php endif; ?>
<table id="table_Suppliers" class="table table-striped table-bordered table-hover"
data-toolbar="#supplier_toolbar"
data-search="true" 
data-pagination="true"
data-show-export="true"
data-show-columns="true"
data-mobile-responsive="true"
data-sort-name = "id"
data-sort-order = "desc"
data-check-on-init="true"
data-page-list="[10, 25, 50, 100, ALL]">
<thead>
<tr>
<th data-field="supplier_name" data-width="360">Supplier Name</th>
<th data-field="category">Category</th>
<th data-field="class">Class</th>
<th data-field="contactperson">Contact Person</th>
<th data-field="telno">Telephone No</th>
<th data-field="fax">Fax</th>
<th data-field="mobileno">Mobile No</th>
<th data-field="city">City</th>
<th data-field="address">Address</th>
<th data-field="email">Email</th>
<th data-field="action" data-align="center" data-halign="center" data-width="110">Action</th>
</tr>
</thead>
<tbody>
  <tr>
    <td colspan="11" class="text-center">Loading... Please Wait</td>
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
<div class="modal fade" id="modal_form_Suppliers" role="dialog">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
<h3 class="modal-title">Supplier</h3>
</div>
<form action="javascript:void(0);" id="form_Suppliers" class="form-horizontal">
<div class="modal-body">
<input type="hidden" value="" name="id"/> 
<div class="form-group">
<label class="control-label col-md-4">Supplier Name *</label>
<div class="col-md-8">
<input name="supplier_name" placeholder="Enter Supplier Name" class="form-control" type="text" data-validation="required" />
</div>
</div>
<div class="form-group">
<label class="control-label col-md-4">Category</label>
<div class="col-md-8">
<input name="category" placeholder="Enter Category" class="form-control" type="text" >
</div>
</div>
<div class="form-group">
<label class="control-label col-md-4">Class</label>
<div class="col-md-8">
<input name="class" placeholder="Enter Class" class="form-control" type="text" >
</div>
</div>
<div class="form-group">
<label class="control-label col-md-4">Contact Person</label>
<div class="col-md-8">
<input name="contactperson" placeholder="Enter Contactperson" class="form-control" type="text" >
</div>
</div>
<div class="form-group">
<label class="control-label col-md-4">Telephone no</label>
<div class="col-md-8">
<input name="telno" placeholder="Enter Telno" class="form-control" type="text" >
</div>
</div>

<div class="form-group">
<label class="control-label col-md-4">Mobile no</label>
<div class="col-md-8">
<input name="mobileno" placeholder="Enter Mobileno" class="form-control" type="text" >
</div>
</div>

<div class="form-group">
<label class="control-label col-md-4">Fax</label>
<div class="col-md-8">
<input name="fax" placeholder="Enter Fax" class="form-control" type="text" >
</div>
</div>

<div class="form-group">
<label class="control-label col-md-4">Email</label>
<div class="col-md-8">
<input name="email" placeholder="Enter Email" class="form-control" type="text" >
</div>
</div>

<div class="form-group">
<label class="control-label col-md-4">City</label>
<div class="col-md-8">
<input name="city" placeholder="Enter City" class="form-control" type="text" >
</div>
</div>

<div class="form-group">
<label class="control-label col-md-4">Address</label>
<div class="col-md-8">
<textarea name="address" placeholder="Enter Address" class="form-control" rows="7" style="resize: none;"></textarea>
</div>
</div>
</div>
<div class="modal-footer">
<button type="submit" id="btnSave" class="btn btn-success">Save</button>
<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
</div>
</form>
</div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->
</div>
<script type="text/javascript">
<?Php $this->load->view('Suppliers_js');?>  
</script>