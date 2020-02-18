<div class="page-content-wrapper">
    <div class="page-content">
    <div class="page-bar"></div>
    <div class="clearfix"></div>
    <section class="content-header">
        <h3>Request Item - <small>View</small></h3>
        <ol class="breadcrumb">
            <li><a href="<?php echo site_url("dashboard"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li><a href="<?php echo site_url("request"); ?>">Request Item - Listing</a></li>
            <li class="active">Request Item - View</li>
        </ol>
        <div class="content-notification"></div>
        </section>
        <section class="content">
            <div class="row">
                <div id="col-left_pane" class="col-9 col-md-9">
                    <div class="portlet light portlet-fit bordered">
                        <div class="portlet-title">
                            <div class="caption">
                                <span class="caption-subject bold font-dark uppercase"> Request Form</span>
                            </div>
                            <div class="tools">
                                <a href="javascript:;" class="collapse" data-original-title="" title=""></a>
                            </div>
                        </div>
                        <div class="portlet-body">
                            <form id="form-request_item_form" method="post" role="form" action="<?php echo site_url("mrsdetails/set_new_request_form"); ?>">
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-4 col-md-4">
                                            <div class="form-group">
                                                <label>Requested By *</label>
                                                <select id="requested_by" name="prepared_by" class="form-control select2" data-validation="required"></select>
                                            </div>
                                        </div>
                                        <div class="col-2 col-md-2">
                                            <div class="form-group">
                                                <label>RS Number *</label>
                                                <input type="text" name="mrscontrolno" class="form-control" autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="col-2 col-md-2">
                                            <div class="form-group">
                                                <label>RS Date *</label>
                                                <div class="input-group date dt_ndd_rsd">
                                                    <span class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </span>
                                                    <input id="date_needed" type="text" class="form-control" data-validation="required" autocomplete="off" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-4 col-md-4">
                                            <div class="form-group">
                                                <label>Purpose *</label>
                                                <select id="purpose_item" class="form-control select2" name="purpose" data-validation="required"></select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        
                                        <div class="col-12 col-md-12">
                                            <div class="form-group">
                                                <label>Purpose Remarks *</label>
                                                <input id="other_purpose" name="purpose_reason"  type="text" class="form-control" autocomplete="off" data-validation="required" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4 col-md-4">
                                            <div class="form-group">
                                                <label>Project *</label>
                                                <select id="project" name="project" class="form-control select2" data-validation="required"></select>
                                            </div>
                                        </div>
                                        <div class="col-4 col-md-4">
                                            <div class="form-group">
                                                <label>Section *</label>
                                                <select id="section" name="section" class="form-control select2" data-validation="required"></select>
                                            </div>
                                        </div>
                                        <div class="col-4 col-md-4">
                                            <div class="form-group">
                                                <label>Delivery Location *</label>
                                                <select id="delivery_location" name="delivery_location" class="form-control select2" data-validation="required"></select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="portlet light portlet-fit bordered">
                        <div class="portlet-title">
                            <div class="caption">
                                <span class="caption-subject bold font-dark uppercase"> Request Items</span>
                            </div>
                        </div>
                        <div class="portlet-body">
                            <table id="table-request_item" class="table table-bordered table-striped" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>Description</th>
                                        <th>Category</th>
                                        <th>Urgency</th>
                                        <th>Date Needed</th>
                                        <th>Quantity</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
                <div id="col-right_pane" class="col-3 col-md-3">
                <div class="portlet light portlet-fit bordered">
                        <div class="portlet-title">
                            <div class="caption">
                                <span class="caption-subject bold font-dark uppercase"> Action</span>
                            </div>
                        </div>
                        <div class="portlet-body">
                            <template v-if="right_pane.employee_name">
                            <div class="form-group row">
                                <label class="col-md-6 control-label"><strong>Created By :</strong></label>
                                <div class="col-md-6 text-right"><p style="margin: 0;">{{right_pane.employee_name}}</p></div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 control-label"><strong>Created Date :</strong></label>
                                <div class="col-md-6 text-right"><p style="margin: 0;"><?php echo date("F d, Y"); ?></p></div>
                            </div>
                            </template>
                        </div>
                        <div class="portlet-footer">
                            <div class="form-actions text-right">
                                <button type="button" class="btn btn-lg btn-success" onclick="requestItemSubmit()">Save</button>
                                <button type="button" class="btn btn-lg btn-danger">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <div class="modal fade" id="modalTempContent" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div id="modalTempContainer" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Temp Title</h5>
                    <button type="button" class="close modalClose" aria-label="Close" data-dismiss="modal">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">test</div>
            </div>
        </div>
    </div>
</div>