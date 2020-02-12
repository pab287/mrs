<div class="page-content-wrapper">
    <div class="page-content">
    <div class="page-bar"></div>
    <div class="clearfix"></div>
    <section class="content-header">
        <h3>Purchase Request - <small>Add New</small></h3>
        <ol class="breadcrumb">
            <li><a href="<?php echo site_url("dashboard"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li class="active">Purchase Request - Add New</li>
        </ol>
        <div class="content-notification"></div>
        </section>
        <section class="content">
            <div class="row">
                <div class="col-9 col-md-9">
                    <div class="portlet light portlet-fit bordered">
                        <div class="portlet-title">
                            <div class="caption">
                                <span class="caption-subject bold font-dark uppercase"> Request Form</span>
                            </div>
                        </div>
                        <div class="portlet-body">
                            <form role="form">
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-4 col-md-4">
                                            <div class="form-group">
                                                <label>Requested By *</label>
                                                <select id="requested_by" name="employee" class="form-control select2" data-validation="required"></select>
                                            </div>
                                        </div>
                                        <div class="col-2 col-md-2">
                                            <div class="form-group">
                                                <label>RS Number *</label>
                                                <input type="text" class="form-control" />
                                            </div>
                                        </div>
                                        <div class="col-2 col-md-2">
                                            <div class="form-group">
                                                <label>RS Date *</label>
                                                <div class="input-group date dt_ndd_rsd">
                                                    <span class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </span>
                                                    <input id="date_needed" type="text" class="form-control" data-validation="required" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-4 col-md-4">
                                            <div class="form-group">
                                                <label>Purpose *</label>
                                                <select id="purpose_item" class="form-control select2" name="purpose_item" data-validation="required"></select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        
                                        <div class="col-12 col-md-12">
                                            <div class="form-group">
                                                <label>Purpose Remarks *</label>
                                                <input id="other_purpose" name="other_purpose"  type="text" class="form-control" data-validation="required" />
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
                            <table class="table">
                                <thead>
                                    <th>Description</th>
                                    <th>Quantity</th>
                                    <th>Served</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-3 col-md-3">
                <div class="portlet light portlet-fit bordered">
                        <div class="portlet-title">
                            <div class="caption">
                                <span class="caption-subject bold font-dark uppercase"> Action</span>
                            </div>
                        </div>
                        <div class="portlet-body">
                            <div class="form-group row">
                                <label class="col-md-6 control-label"><strong>MRS No :</strong></label>
                                <div class="col-md-6 text-right">---</div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 control-label"><strong>Created By :</strong></label>
                                <div class="col-md-6 text-right">---</div>
                            </div>
                        </div>
                        <div class="portlet-footer">
                            <div class="form-actions text-right">
                                <button type="submit" class="btn btn-lg btn-success">Save</button>
                                <button type="button" class="btn btn-lg btn-danger">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
<script>
    var tempProject;
    jQuery(document).ready(function(){
        setTimeout(function(){
            var select2RequestedBy = $("select#requested_by").select2({
                width: "100%",
                placeholder: "Select an option",
                ajax: {
                    url: "<?php echo site_url('mrsdetails/get_select2_employee'); ?>",
                    dataType: "json",
                    delay: 250,
                    processResults: function (data) {
                        return data;
                    }
                }
            });

            var select2Purpose = $("select#purpose_item").select2({
                width: "100%",
                placeholder: "Select an option",
                ajax: {
                    url: "<?php echo site_url('mrsdetails/get_select2_purpose'); ?>",
                    dataType: "json",
                    delay: 250,
                    processResults: function (data) {
                        return data;
                    }
                }
            });

            var select2Project = $("select#project").select2({
                width: "100%",
                placeholder: "Select an option",
                ajax: {
                    url: "<?php echo site_url('mrsdetails/get_select2_project'); ?>",
                    dataType: "json",
                    delay: 250,
                    processResults: function (data) {
                        return data;
                    }
                }
            }).on('select2:select', function (e) {
                var data = e.params.data;
                if(typeof data.id !== "undefined"){
                    tempProject = data.id;
                }
            });

            var select2Section = $("select#section").select2({
                width: "100%",
                placeholder: "Select an option",
                ajax: {
                    url: "<?php echo site_url('mrsdetails/get_select2_section'); ?>",
                    dataType: "json",
                    delay: 250,
                    data: function (params) {
                        var query = Object.assign({}, params);
                        if(typeof tempProject !== "undefined"){
                            query = Object.assign({}, params, { project: tempProject });
                        }
                        return query;
                    }, processResults: function (data) {
                        return data;
                    }
                }
            });

            var select2Delivery = $("select#delivery_location").select2({
                width: "100%",
                placeholder: "Select an option",
                ajax: {
                    url: "<?php echo site_url('mrsdetails/get_select2_delivery'); ?>",
                    dataType: "json",
                    delay: 250,
                    processResults: function (data) {
                        return data;
                    }
                }
            });

        }, 200);

        $(".dt_ndd_rsd").datetimepicker({
            format: "MMM DD, YYYY",
            locale: "en",
            allowInputToggle: true,
        });
        var new_date1 = moment(moment(), "MMM DD, YYYY").add('days', 7);
        var new_date2 = moment(moment(), "MMM DD, YYYY");

        $("#date_needed").val( new_date2.format("MMM DD, YYYY"));
    });
</script>
</div>