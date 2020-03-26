
<div class="page-content-wrapper">
<div class="page-content">
<div class="page-bar"></div>
<!--START CONTENT HERE -JC -->
<div class="clearfix"></div>
<section class="content-header">
  <h3>Project</h3>
  <ol class="breadcrumb">
	<li><a href="<?php echo site_url("dashboard"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
	<li><a href="javascript:void(0)"> Masterfile</a></li>
	<li class="active">Projects</li>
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
    if ($privileges[$i]->privilege_name == "Section_add") {                
      echo '<div id="project_toolbar">
      <button class="btn btn-info btn-sm" onclick="add_Section()"><i class="glyphicon glyphicon-plus"></i> ADD PROJECT</button></a>
      </div>';     
    }
  }
  ?> 
  <table id="table_Section" class="table table-striped table-bordered table-hover"
    data-toolbar="#project_toolbar" 
    data-search="true" 
    data-pagination="true"
    data-show-export="true"
    data-show-columns="true"
    data-mobile-responsive="true"
    data-sort-name = "desc"
    data-sort-order = "asc"
    data-page-list="[10, 25, 50, 100, ALL]">
    <thead>
    <tr>
    <th data-field="code" data-width="160" data-sortable="true">Code</th>
    <th data-field="desc" data-sortable="true">Description</th>
    <th data-field="comp" data-width="180" data-sortable="true">Company</th>
    <th data-field="action" data-width="125" data-align="center">Action</th>
    </tr>
    </thead>
    <tbody></tbody>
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
<?Php $this->load->view('Section_js');?>  
</script>
<div class="modal fade" id="modal_form_Section" role="dialog">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
<h3 class="modal-title">Project</h3>
</div>
<div class="modal-body">
<form id="form_Section" class="form-horizontal">
<input type="hidden" value="" name="id"/> 
<div class="form-group">
<label class="control-label col-md-4">Code *</label>
<div class="col-md-8">
<input name="code" class="form-control" type="text" data-validation="required" />
</div>
</div>
<div class="form-group">
<label class="control-label col-md-4">Description</label>
<div class="col-md-8">
<input name="desc" class="form-control" type="text" />
</div>
</div>
<div class="form-group">
  <label class="control-label col-md-4">Company *</label>
  <div class="col-md-8">
    <select name="company" class="form-control select2" id="company" data-validation="required">
      <option selected disabled>&nbsp;</option>
      <?php foreach($project as $row) { echo '<option value="'.$row->code.'">'.$row->desc.'</option>'; } ?>
    </select>
  </div>
</div>
</form>
</div>
<div class="modal-footer">
<button type="button" id="btnSave" onclick="save_Section()" class="btn btn-primary">Save</button>
<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
</div>
</div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->
</div>