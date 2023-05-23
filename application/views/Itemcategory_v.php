<div class="page-content-wrapper">
  <div class="page-content">
    <div class="page-bar"></div>
    <!--START CONTENT HERE -JC -->
    <div class="clearfix"></div>
    <section class="content-header">
      <h3>Category</h3>
      <ol class="breadcrumb">
      <li><a href="<?php echo site_url("dashboard"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
      <li><a href="javascript:void(0)"> Masterfile</a></li>
      <li class="active">Category</li>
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
          if ($privileges[$i]->privilege_name == "Itemcategory_add") {          
          echo '<div id="items_toolbar">
              <button class="btn btn-info btn-sm" onclick="add_Itemcategory()">
                <i class="glyphicon glyphicon-plus"></i> ADD CATEGORY
              </button>
            </div>';
          }
        }
      ?> 
      <table id="table_Itemcategory" class="table table-striped table-bordered table-hover" 
        data-toolbar="#items_toolbar" 
        data-search="true" 
        data-pagination="true"
        data-show-export="true"
        data-show-columns="true"
        data-mobile-responsive="true"
        data-sort-name = "description"
        data-sort-order = "asc"
        data-check-on-init="true"
        data-page-list="[10, 25, 50, 100, ALL]">
        <thead>
          <tr>
            <th data-field="code" data-width="150" data-sortable="true">Code</th>
            <th data-field="description"  data-sortable="true">Description</th>
            <th data-field="action" data-align="center" data-width="112">Action</th>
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
    </div>
    </section>
  </div>
</div>
<script><?php echo $this->load->view("Itemcategory_js",null, true); ?></script>
<!-- MODAL FORM -->
<div class="modal fade" id="modal_form_Itemcategory" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h3 class="modal-title">Item Category</h3>
      </div>
      <div class="modal-body">
        <form action="#" id="form_Itemcategory" class="form-horizontal">
          <input type="hidden" value="" name="id"/> 
          <div class="form-group">
          <label class="control-label col-md-4">Code *</label>
          <div class="col-md-8">
          <input name="code" placeholder="Enter Ccode" class="form-control" type="text" />
          </div>
          </div>
          <div class="form-group">
          <label class="control-label col-md-4">Description *</label>
          <div class="col-md-8">
          <input name="description" placeholder="Enter Description" class="form-control" type="text" />
          </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" id="btnSave" onclick="save_Itemcategory()" class="btn btn-primary">Save</button>
        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div>