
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
                                            <span class="caption-subject bold uppercase">Section</span>
                                        </div>
                                        <div class="tools"> </div>
                                    </div>
                                    <div class="col-md-6">
                                                    <div class="btn-group">
            <?php
          for ($i=0; $i<sizeof($privileges); $i++) { 
            if ($privileges[$i]->privilege_name == "Section_add") 
             {                
          echo '<div id="toolbar">
                  <button class="btn btn-success" onclick="add_Section()"><i class="glyphicon glyphicon-plus"></i> Add Section</button></a>
               </div>';     
             }
          }
        ?> 
                                                    </div>
                                                </div>
                                    <div class="portlet-body">
                                   <table id="table_Section" class="table table-striped table-bordered table-hover" 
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
                      <th data-field="code"  data-sortable = "true">Code</th>
                      <th data-field="desc"  data-sortable = "true">Desc</th>
                      <th data-field="comp"  data-sortable = "true">Company</th>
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
                <?Php $this->load->view('Section_js');?>  
           </script>
      <div class="modal fade" id="modal_form_Section" role="dialog">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                  <h3 class="modal-title">Section</h3>
                </div>
                <div class="modal-body form">
                  <form action="#" id="form_Section" class="form-horizontal">
                    <input type="hidden" value="" name="id"/> 
                    <div class="form-group">
  <label class="control-label col-md-3">Code</label>
  <div class="col-md-6">
    <input name="code" placeholder="Enter Code" class="form-control" type="text" >
  </div>
</div>

<div class="form-group">
  <label class="control-label col-md-3">Desc</label>
  <div class="col-md-6">
    <input name="desc" placeholder="Enter Desc" class="form-control" type="text" >
  </div>
</div>

<div class="form-group">
  <label class="control-label col-md-3">Company</label>
  <div class="col-md-6">
    <select name="company" class="form-control" id="company" style="width:100%">
                                                    <option selected disabled>Select Project</option>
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