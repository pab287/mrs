<div class="page-content-wrapper">
    <div class="page-content">
    <div class="page-bar"></div>
    <div class="clearfix"></div>
    <section class="content-header">
        <h3>Request Item - <small>New</small></h3>
        <ol class="breadcrumb">
            <li><a href="<?php echo site_url("dashboard"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li><a href="<?php echo site_url("request"); ?>">Request Item - Listing</a></li>
            <li class="active">Request Item - New</li>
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
                                        <!-- <div class="col-4 col-md-4">
                                            <div class="form-group">
                                                <label>Urgency *</label>
                                                <select id="isUrgent" class="form-control select2" name="isUrgent" data-validation="required">
                                                    <option value="">&nbsp;</option>
                                                    <option value="0">Regular</option>
                                                    <option value="1">Urgent</option>
                                                </select>
                                            </div>
                                        </div> -->
                                        <div id="urgency_type-content"></div>
                                        <div class="col-2 col-md-2">
                                            <div class="form-group">
                                                <label>Date Needed *</label>
                                                <div class="input-group date dt_rsneeded">
                                                    <span class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </span>
                                                    <input id="urgency_date" name="urgency_date" type="text" class="form-control" data-validation="required" autocomplete="off" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-2 col-md-2">
                                            <div class="form-group">
                                                <label>RS Date Received *</label>
                                                <div class="input-group date dt_rsreceived">
                                                    <span class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </span>
                                                    <input id="date_received" name="date_received" type="text" class="form-control" data-validation="required" autocomplete="off" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="row">
                                        <div class="col-4 col-md-4">
                                            <div class="form-group">
                                                <label>BOQ / BOM <small class="text-danger">( <strong>Optional</strong> )</small></label>
                                                <select id="boqm" name="boqm_id" class="form-control select2">
                                                    <option value="">Select an Option</option>
                                                </select>
                                                <small><strong><span class="text-danger">Note: </span> Select only for Applicable Projects</strong></small>
                                            </div>
                                        </div>
                                    </div> -->
                                    <div class="row">
                                        <div class="col-4 col-md-4">
                                            <div class="form-group">
                                                <label>Company *</label>
                                                <select id="project" name="project" class="form-control select2" data-validation="required"></select>
                                            </div>
                                        </div>
                                        <div class="col-4 col-md-4">
                                            <div class="form-group">
                                                <label>Project *</label>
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
                                        <th></th>
                                        <th>Description</th>
                                        <th>Category</th>
                                        <th>Quantity</th>
                                        <th>Unit</th>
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
                                <span class="caption-subject bold font-dark uppercase">Other Information</span>
                            </div>
                        </div>
                        <div class="portlet-body">
                            <template v-if="right_pane.employee_name">
                            <div class="form-group row">
                                <label class="col-md-6 control-label"><strong>Created By :</strong></label>
                                <div class="col-md-6 text-right">
                                    <p style="margin: 0;"><strong>{{right_pane.employee_name}}</strong></p>
                                    <p style="margin: 0;"><small><?php echo date("F d, Y"); ?></small></p>
                                </div>
                            </div>
                            </template>
                        </div>
                        <div class="portlet-footer">
                            <div class="form-actions text-right">
                                <button type="button" id="requestItemSubmit" class="btn btn-lg btn-success" onclick="requestItemSubmit()">Save</button>
                                <button type="button" class="btn btn-lg btn-danger" onclick="close_window()">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <div class="modal fade" id="modalTempContent" tabindex="-1" role="dialog" data-backdrop="static" data-keboard="false">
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
<script>
    var tempModalWindow = $("#modalTempContent");
    var tempProject, tempTable, isBoqm = 0, location_tempTextArea, project_tempTextArea;
    var _tempData = {};
    <?php if(isset($_data) && $_data): ?>
        _tempData = <?php echo json_encode($_data); ?>;
    <?php endif; ?>

    var dtTable = function(){
        tempTable = $("#table-request_item").DataTable({
            dom: '<"#toolbar-request_item.dt_request-item toolbar">frtlip',
            serverSide: true,
            processing: true,
            ajax: {
                url: "<?php echo site_url("mrsdetails/temp_request_item_listing"); ?>",
                type: "post",
                global: false,
            },
            columns: [
                { className : "details-control", width: "5%", orderable: false },
                { data: "item_name", width: "*" },
                { data: "category", width: "15%" },
                { data: "qty", width: "10%", className: "text-center", orderable: false },
                { data: "unit", width: "10%", className: "text-center" },
                { data: null, width: "8%", className: "text-center" },
            ],
            columnDefs: [{
                targets: 0,
                orderable: false,
                defaultContent: "",
            },{
                data: "item_name",
                targets: 1,
                orderable: false,
                defaultContent: "",
                render: function(data, type, row){
                    var tempItemCode = (typeof row.itemcode !== "undefined" && row.itemcode)? row.itemcode: "No stock code";
                    var html = "";
                    html += "<div class='custom-content'>";
                    html += "<p>"+data+"</p>";
                    html += "<p>"+tempItemCode+"</p>";
                    html += "</div>";
                    return html;
                }
            },{
                defaultContent: "",
                targets: -1,
                orderable: false,
                render: function(data, type, row){
                    var html = "";
                    html += "<button class='btn btn-primary btn-sm' onclick='editCurrentItem("+row.id+")'><i class='fa fa-pencil'></i></button>";
                    html += "<button class='btn btn-success btn-sm' onclick='confirmRemoveItem("+row.id+")'><i class='fa fa-trash'></i></button>";
                    return html;
                }
            }],
            drawCallback: function(){
                var toolbar = jQuery("#toolbar-request_item");
                toolbar.empty().append("<div class='toolbar-actions'><button type='button' class='btn btn-primary' onClick='modalAdditem()'><i class='fa fa-plus'></i> Add Item</button></div>");
            }
        });

        var detailRows = [];
        $('#table-request_item tbody').on( 'click', 'tr td.details-control', function () {
            var tr = $(this).closest('tr');
            var row = tempTable.row( tr );
            var idx = $.inArray( tr.attr('id'), detailRows );
            if ( row.child.isShown() ) {
                tr.removeClass( 'details' );
                row.child.hide();
                detailRows.splice( idx, 1 );
            }else{
                tr.addClass( 'details' );
                row.child( format( row.data() ) ).show();
                if ( idx === -1 ) {
                    detailRows.push( tr.attr('id') );
                }
            }
        });
        
        tempTable.on( 'draw', function () {
            $.each( detailRows, function ( i, id ) {
                $('#'+id+' td.details-control').trigger('click');
            } );
        });
    }

    function format ( d ) {
        var _html = "";
        _html += "<div class='row'>";
        _html += "<div class='col-2 col-md-2'><div class='form-group'><label><strong>Category</strong></label><p><small>"+d.category+"</small></p></div></div>";
        _html += "<div class='col-8 col-md-8'><div class='form-group'><label><strong>Specification</strong></label><p><small>"+d.specification+"</small></p></div></div>";
        _html += "</div>";
        return _html;
    }

    jQuery(document).ready(function(){
        setTimeout(function(){
            var select2RequestedBy = $("select#requested_by").select2({
                width: "100%",
                placeholder: "Select an option",
                ajax: {
                    url: "<?php echo site_url('mrsdetails/get_select2_employee'); ?>",
                    dataType: "json",
                    delay: 250,
                    global: false,
                    processResults: function (data) {
                        return data;
                    }
                }
            });

            var select2Urgent = $("select#isUrgent").select2({
                width: "100%",
                placeholder: "Select an option",
            }).on('select2:select', function (e) {
                var data = e.params.data;
                if(typeof data.id !== "undefined"){
                    tempUrgency = data.id;
                    var urgencyContent = $("#urgency_type-content");
                    var rsNeeded = $(".dt_rsneeded");
                    if(typeof urgencyContent !== "undefined"){
                        var tempHtml = `<div class="col-4 col-md-4">
                                            <div class="form-group">
                                                <label>Urgency Type *</label>
                                                <select id="urgent_type" class="form-control select2" name="urgent_type" data-validation="required">
                                                    <option>&nbsp;</option>
                                                </select>
                                            </div>
                                        </div>`;
                        tempUrgencyType = urgencyContent.find("select#urgent_type");
                        if(tempUrgency == "1" && tempUrgencyType.length == 0){
                            urgencyContent.empty().html(tempHtml);
                            urgencyContent.find("select#urgent_type").select2({
                                width: "100%",
                                placeholder: "Select an option",
                                data: _tempItems,
                            });
                            rsNeeded.find("#urgency_date").val("").prop("disabled", true);
                        }else{
                            urgencyContent.empty();
                            var d = new Date();
                            var y = d.getFullYear();
                            var m = d.getMonth()+1;
                            var t = d.getDate();

                            var datesArray = [];
                            for(var i=0; i<=6; i++){
                                var tempDate = new Date(y, m - 1, t+i);
                                datesArray.push(tempDate);
                            }
                            var tempMinDate = moment(new Date(y, m - 1, t+7));

                            rsNeeded.find("#urgency_date").prop("disabled", false);
                            rsNeeded.datetimepicker({
                                format: "MMM DD, YYYY",
                                locale: "en",
                                allowInputToggle: true,
                                minDate: tempMinDate,
                                disabledDates: datesArray,
                            });
                        }
                    }
                }
            });

            var select2Purpose = $("select#purpose_item").select2({
                width: "100%",
                placeholder: "Select an option",
                ajax: {
                    url: "<?php echo site_url('mrsdetails/get_select2_purpose'); ?>",
                    global: false,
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
                    global: false,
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
                    var parentDiv = $(e.target).parent("div");
                    var tempTextArea = parentDiv.find("textarea#other_project");
                    if(tempProject == "other" && tempTextArea.length == 0){
                        parentDiv.append("<textarea id='other_project' name='other_project' class='form-control temp-other_control' style='resize: vertical;' rows='5' data-validation='required'></textarea>");
                    }else{
                        tempTextArea.remove();
                    }
                }
            });

            var select2Section = $("select#section").select2({
                width: "100%",
                placeholder: "Select an option",
                ajax: {
                    url: "<?php echo site_url('mrsdetails/get_select2_section'); ?>",
                    global: false,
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
            }).on('select2:select', function (e) {
                var data = e.params.data;
                var tempSectionId = e.target.value;
                var parentDiv = $(e.target).parent("div");
                var tempTextArea = parentDiv.find("textarea#other_section");
                var tempSubSection = parentDiv.find("select#sub_section");
                if($.isNumeric(tempSectionId) && tempSectionId !== "other section"){
                    if(typeof tempTextArea !== "undefined" && tempTextArea.length > 0){ tempTextArea.remove(); }
                    $.ajax({
                        url: "<?php echo site_url("section/get_parent_section_by_id"); ?>"+"/"+tempSectionId,
                        global: false,
                        dataType: "json",
                        success: function(json){
                            if(json.response){
                                if(typeof tempSubSection !== "undefined" && tempSubSection.length == 0){
                                    parentDiv.append("<select id='sub_section' name='other_section[]' class='form-control' multiple />");
                                }
                                $("#sub_section").select2({
                                    width: "100%",
                                    placeholder: "Select an option",
                                    ajax: {
                                        url: "<?php echo site_url("section/get_parent_section_data"); ?>",
                                        global: false,
                                        dataType: "json",
                                        delay: "250",
                                        data: function (params) {
                                            params.parent_id = tempSectionId;
                                            return params;
                                        }
                                    }
                                });
                                $("#sub_section").val("").trigger("change");
                            }else{
                                parentDiv.find("select#sub_section")
                                .empty()
                                .select2()
                                .select2("destroy")
                                .remove();
                            }
                        }
                    });
                }else{
                    if(typeof tempSubSection !== "undefined" && tempSubSection.length == 1){
                        parentDiv.find("select#sub_section")
                            .empty()
                            .select2()
                            .select2("destroy")
                            .remove();
                    }
                    if(tempTextArea.length == 0){
                        parentDiv.append("<textarea id='other_section' name='other_section' class='form-control temp-other_control' style='resize: vertical;' rows='5' data-validation='required'></textarea>");
                    }else{
                        tempTextArea.remove();
                    }
                }
            });

            var select2Delivery = $("select#delivery_location").select2({
                width: "100%",
                placeholder: "Select an option",
                ajax: {
                    global: false,
                    url: "<?php echo site_url('mrsdetails/get_select2_delivery'); ?>",
                    dataType: "json",
                    delay: 250,
                    processResults: function (data) {
                        return data;
                    }
                }
            }).on('select2:select', function (e) {
                var data = e.params.data;
                if(typeof data.id !== "undefined"){
                    var tempSection = data.id;
                    var parentDiv = $(e.target).parent("div");
                    var tempTextArea = parentDiv.find("textarea#other_location");
                    if(tempSection == "other" && tempTextArea.length == 0){
                        parentDiv.append("<textarea id='other_location' name='other_location' class='form-control temp-other_control' style='resize: vertical;' rows='5' data-validation='required'></textarea>");
                    }else{
                        tempTextArea.remove();
                    }
                }
            });

            var select2Boqm = $("select#boqm").select2({
                width: "100%",
                placeholder: "Select an option",
                allowClear: true,
                ajax: {
                    global: false,
                    url: "<?php echo site_url('boqm/get_select2_boqm'); ?>",
                    dataType: "json",
                    delay: 250,
                    processResults: function (data) {
                        return data;
                    }
                }
            }).on('select2:select', function(e){
                var data = e.params.data;

                tempProject = data.code;

                if(typeof data != 'undefined'){
                    isBoqm = data.id;

                    // company
                    var isProjectOther_desc = (data.company_desc == null && data.company == 'other') ? 'other' : data.company_desc;
                    var isProjectOther_code = (data.code == null && data.company == 'other') ? 'other' : data.code;
                    const company = new Option(isProjectOther_desc, isProjectOther_code, true, true);
                    $("#project").html(company);

                    if(data.company == 'other' && data.code == null && data.company_desc == null){
                        var parentDiv = $("#project").parent("div");
                        project_tempTextArea = parentDiv.find("textarea#other_project");
                        if(data.company == "other" && project_tempTextArea.length == 0){
                            parentDiv.append("<textarea id='other_project' name='other_project' class='form-control temp-other_control' style='resize: vertical;' rows='5' data-validation='required'>"+data.other_project+"</textarea>");
                        }else{
                            project_tempTextArea.remove();
                        }
                    }else{
                        var parentDiv = $("#project").parent("div");
                        project_tempTextArea = parentDiv.find("textarea#other_project");
                        project_tempTextArea.remove();
                    }
                    // company

                    // section
                    var SectionIsOthers = (data.section == 'other') ? data.section : data.section_desc;
                    const project = new Option(SectionIsOthers, data.section, true, true);
                    $("#section").html(project);


                    if(SectionIsOthers == 'other'){
                        var parentDiv = $('#section').parent("div");
                        var tempTextArea = parentDiv.find("textarea#other_section");
                        var tempSubArea = parentDiv.find("#sub_section");
                        
                        if(tempTextArea.length == 0){
                            parentDiv.append("<textarea id='other_section' name='other_section' class='form-control temp-other_control' style='resize: vertical;' rows='5' data-validation='required'>"+data.other_section+"</textarea>");
                        }else{
                            tempTextArea.remove();
                        }

                        tempSubArea.empty().select2().select2("destroy").remove();

                    }else if(SectionIsOthers != 'other' && $.isArray(data.other_section)){
                        var parentDiv = $('#section').parent("div");
                        var tempTextArea = parentDiv.find("textarea#other_section");
                        var tempSubArea = parentDiv.find("#sub_section");

                        if(tempSubArea.length == 0){
                            parentDiv.append('<select id="sub_section" name="other_section[]" class="form-control" multiple="" tabindex="-1" aria-hidden="true" required></select>');
                        }else{
                            tempSubArea.empty().select2().select2("destroy").remove();
                        }
                        
                        $("#sub_section").select2({
                            width: "100%",
                            placeholder: "Select an option",
                            ajax: {
                                url: "<?php echo site_url("section/get_parent_section_data"); ?>",
                                global: false,
                                dataType: "json",
                                delay: "250",
                                data: function (params) {
                                    params.parent_id = data.section;
                                    return params;
                                }
                            }
                        });

                        $.each(data.other_section, function(index, value){
                            var _others = new Option(value.desc, value.id, true, true);
                            $("#sub_section").append(_others);
                        });

                        tempTextArea.remove();
                    }else{
                        var parentDiv = $('#section').parent("div");
                        var tempTextArea = parentDiv.find("textarea#other_section");
                        var tempSubArea = parentDiv.find("#sub_section");

                        tempTextArea.remove();
                        tempSubArea.empty().select2().select2("destroy").remove();
                    }
                    // section

                    // delivery location
                    // const delivery_location = new Option(data.delivery_location, data.delivery_location, true, true);
                    // $("#delivery_location").html(delivery_location);

                    // if(data.delivery_location == 'other'){
                    //     var parentDiv = $('#delivery_location').parent("div");
                    //     location_tempTextArea = parentDiv.find("textarea#other_location");
                    //     if(data.delivery_location == "other" && location_tempTextArea.length == 0){
                    //         parentDiv.append("<textarea id='other_location' name='other_location' class='form-control temp-other_control' style='resize: vertical;' rows='5' data-validation='required'>"+data.other_location+"</textarea>");
                    //     }else{
                    //         location_tempTextArea.remove();
                    //     }
                    // }else{
                    //     $("textarea#other_location").remove();
                    // }
                    // delivery location
                }
            }).on('select2:unselect', function(e){
                tempProject = '';
                isBoqm = 0;
                $("select#boqm").val('').trigger('change');
                $("#project").val('').trigger('change');
                $("#section").val('').trigger('change');
                $("#delivery_location").val('').trigger('change');

                
                $("#other_project").remove();
                $("#other_section").remove();
                $("#sub_section").empty().select2().select2("destroy").remove();
                $("#other_location").remove();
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
        dtTable();
        validateAddRequestForm();

        var rsNeeded = $(".dt_rsneeded");
        var d = new Date();
        var y = d.getFullYear();
        var m = d.getMonth()+1;
        var t = d.getDate();

        var datesArray = [];
        for(var i=0; i<=6; i++){
            var tempDate = new Date(y, m - 1, t+i);
            datesArray.push(tempDate);
        }
        var tempMinDate = moment(new Date(y, m - 1, t+7));

        rsNeeded.find("#urgency_date").prop("disabled", false);
        rsNeeded.datetimepicker({
            format: "MMM DD, YYYY",
            locale: "en",
            allowInputToggle: true,
            minDate: tempMinDate,
            disabledDates: datesArray,
        });

        var rsReceived = $(".dt_rsreceived");
        rsReceived.find("#date_received").prop("disabled", false);
        rsReceived.datetimepicker({
            format: "MMM DD, YYYY",
            locale: "en",
            allowInputToggle: true,
            maxDate: moment().add(7, 'days'),
        });
    });

    var modalAdditem = function(){
        $.ajax({
            url: "<?php echo site_url('mrsdetails/get_modal_request'); ?>",
            dataType: "json",
            success: function(json){
                if(json.response){
                    var modalContent = tempModalWindow.find(".modal-content");
                    modalContent.empty().html(json.html);
                    tempModalWindow.modal("show");
                    validateAddRequestItem();
                    /*** search_item(); ***/
                    /*** addItemModalDate(); ***/
                    var tempSelect2 = modalContent.find(".form-control.select2");
                    if(typeof tempSelect2 !== "undefined"){
                        var temp_select = tempSelect2.select2({ width: "100%", dropdownParent: tempModalWindow, placeholder: "Select an option" });
                    }
                    var category = modalContent.find("#category");
                    var urgency = modalContent.find("#urgency");
                    var urgencyType = modalContent.find("#urgent_type");
                    var itemName = modalContent.find("#item_name");

                    if(typeof urgency !== "undefined"){
                        urgency.on('select2:select', function (e) {
                            var data = e.params.data;
                            if(typeof data.id !== "undefined"){
                                var tempUrgency = data.id;
                                var tempUrgencyType = modalContent.find("#urgent_type");
                                var neededDate = modalContent.find("#needed_date");
                                if(tempUrgency == "Urgent"){
                                    if(typeof tempUrgencyType !== "undefined"){
                                        tempUrgencyType.prop("disabled", false);
                                    }
                                    if(typeof neededDate !== "undefined"){
                                        neededDate.val("");
                                        neededDate.prop("disabled", true);
                                    }
                                }else{
                                    if(typeof tempUrgencyType !== "undefined"){
                                        tempUrgencyType.val("").trigger("change");
                                        tempUrgencyType.prop("disabled", true);
                                    }
                                    if(typeof neededDate !== "undefined"){
                                        neededDate.prop("disabled", false);
                                    }
                                }
                                $(e.target).valid();
                            }
                        });
                    }
                    if(typeof urgencyType !== "undefined"){
                        urgencyType.on('select2:select', function (e) {
                            $(e.target).valid();
                        });
                    }
                    if(typeof category !== "undefined"){
                        category.select2({
                            width: "100%", 
                            dropdownParent: tempModalWindow, 
                            placeholder: "Select an option",
                            ajax: {
                                global: false,
                                url: "<?php echo site_url('mrsdetails/get_select2_category'); ?>",
                                dataType: "json",
                                delay: 250,
                                processResults: function (data) {
                                    return data;
                                }
                            }
                        }).on("select2:select", function(e){
                            var data = e.params.data;
                            if(typeof data.category_id !== "undefined"){
                                var tempCategoryId = modalContent.find("#category_id");
                                tempCategoryId.val(data.category_id);
                            }
                        });
                    }
                    if(typeof itemName !== "undefined"){
                        var url = isBoqm != 0 ? "<?=site_url('boqm/boqm_get_select2_items/') ?>" + isBoqm : "<?=site_url('inventoryitems/get_select2_items'); ?>";
                        var hasBoqm = isBoqm != 0 ? true : false;
                        let availableQty = 0;

                        itemName.select2({
                            width: "100%", 
                            dropdownParent: tempModalWindow, 
                            placeholder: "Select an option",
                            ajax: {
                                global: false,
                                url: url,
                                dataType: "json",
                                delay: 250,
                                processResults: function (data) {
                                    return data;
                                }
                            }
                        }).on("select2:select", function(e){
                            var data = e.params.data;
                            if(typeof data.itemcode !== "undefined" && data.itemcode){
                                tempModalWindow.find("#itemcode").val(data.itemcode);
                            }
                            if(typeof data.item_id !== "undefined" && data.item_id){
                                tempModalWindow.find("#item_id").val(data.item_id);
                            }
                            if(typeof data.unit !== "undefined" && data.unit){
                                tempModalWindow.find("#unit").val(data.unit);
                            }
                            tempModalWindow.find("#category").empty();
                            if((typeof data.category_id !== "undefined" && data.category_id !== 0) 
                            && (typeof data.category_desc !== "undefined" && data.category_desc)){
                                var tempCat = new Option(data.category_desc, data.category_desc, true, true);
                                tempModalWindow.find("#category").html(tempCat);
                                tempModalWindow.find("#category_id").val(data.category_id);
                            }
                            
                            if(hasBoqm){
                                availableQty = data.balance_qty;

                                modalContent.find('#for-balance').removeClass('hidden');
                                modalContent.find('#purchasedQty').text(data.purchased_qty);
                                modalContent.find('#maxQty').text(data.max_qty);
                                
                                var _qty = modalContent.find('#qty');
                                _qty.keyup( function(){
                                    var _curr_qty = $(this).val();

                                    if(_curr_qty != '' && _curr_qty != 0){
                                        modalContent.find('#currentQty').text(_curr_qty);
                                    }else{
                                        modalContent.find('#currentQty').text(0);
                                    }

                                    if(parseInt(_curr_qty) > parseInt(availableQty)){
                                        $("#qty-warning").removeClass('hidden');
                                        // modalContent.find('.btnSaveRequestItem').prop('disabled', true);
                                    }else if(parseInt(_curr_qty) == 0){
                                        modalContent.find('.btnSaveRequestItem').prop('disabled', true);
                                    }else{
                                        modalContent.find('.btnSaveRequestItem').prop('disabled', false);
                                        $("#qty-warning").addClass('hidden');
                                    }
                                });
                            }else{
                                modalContent.find('#for-balance').addClass('hidden');
                                modalContent.find('#balanceQty').text('');
                                modalContent.find('.btnSaveRequestItem').prop('disabled', false);
                            }
                        });
                    }
                }
            }
        });
    }

var search_item = function(){
	$("#item_name").autocomplete({
        source: function(request, response) {
        $.ajax({
            url: "<?php echo site_url('Inventoryitems/searchitem'); ?>",
            type: "POST",
            data: request,
            global: false,
            dataType: "json",
            success: function(data) {
                var resp = $.map(data, function(obj) {
                    return {
                        label: obj.item_description,
                        value: obj.item_description,
                        unit: obj.uom,
                        item_code: obj.inventorycode,
                    }
                });
                response(resp.slice(0, 100));
            }
        });
        }, select: function (event, ui) {
            var uom = ui.item.unit;
            var itemCode = ui.item.item_code;
            itemCode = (itemCode)? itemCode: "";

            var tempUom = tempModalWindow.find("#unit");
            var tempItemCode = tempModalWindow.find("#itemcode");

            if(typeof tempItemCode !== "undefined"){
                tempItemCode.val(itemCode);
            }
            if(typeof tempUom !== "undefined"){
                tempUom.val(uom);
                tempUom.valid();
            }
        },
        appendTo: "#tempSearchList",
        minLength: 2,
        scroll:true
	});
}

var validateAddRequestItem = function(){
    $.validate({
        form: "#form-add_request_item",
        lang: "en",
        scrollToTopOnError : false,
        onSuccess: function (form) {
        var currentForm = form[0];
        var formUrl = currentForm.action;
        var formData = $(currentForm).serialize();

        $.ajax({
            url: formUrl,
            type: "post",
            dataType: "json",
            data: formData,
            beforeSend: function () {
            $(currentForm)
                .find(".btn-submit")
                .addClass("m-btn--custom m-loader m-loader--light m-loader--right");
            },
            success: function (json) {
            if (json.response) {
                toastr.success(
                json.toastr_msg,
                "New Request Item",
                5000
                );
                currentForm.reset();
                tempModalWindow.modal("hide");
                tempTable.ajax.reload();
            } else {
                toastr.error(
                json.toastr_msg,
                "New Request Item",
                5000
                );
            }

            $(currentForm)
                .find(".btn-submit")
                .removeClass(
                "m-btn--custom m-loader m-loader--light m-loader--right"
                );
            }
        });
        return false;
        }
    });
}

var validateAddRequestForm = function(){
    $.validate({
        form: "#form-request_item_form",
        lang: "en",
        scrollToTopOnError : false,
        onSuccess: function (form) {
            var currentForm = form[0];
            var formUrl = currentForm.action;
            var formData = $(currentForm).serialize();

            var requestItemCount = tempTable.data().count();
            if(requestItemCount > 0){
                $.ajax({
                    url: formUrl,
                    type: "post",
                    dataType: "json",
                    data: formData,
                    beforeSend: function () {
                    $(currentForm)
                        .find(".btn-submit")
                        .addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                    },
                    success: function (json) {
                    if (json.response) {
                        window.location.href = "<?php echo site_url("mrsdetails/request_item"); ?>"+"/"+json.created_id;
                    } else {
                        toastr.error(
                        json.toastr_msg,
                        "New Request Item Form",
                        5000
                        );
                    }
                    $("#requestItemSubmit").prop('disabled', false);
                    $(currentForm)
                        .find(".btn-submit")
                        .removeClass(
                        "m-btn--custom m-loader m-loader--light m-loader--right"
                        );
                    }
                });
            }else{
                $("#requestItemSubmit").attr('disabled', false);
                toastr.warning("Please add some item(s) on the request item section!", "New Request Item Form", 5000);
            }
            return false;
        }, onError: function(e){
            $("#requestItemSubmit").prop('disabled', false);
        }
    });
}

var addItemModalDate = function(){
    var d = new Date();
	var y = d.getFullYear();
	var m = d.getMonth()+1;
    var t = d.getDate();

    var datesArray = [];
    for(var i=0; i<=6; i++){
        var tempDate = new Date(y, m - 1, t+i);
        datesArray.push(tempDate);
    }
    var tempMinDate = moment(new Date(y, m - 1, t+7));

	$(".dt_ndd").datetimepicker({
		   format: "MMM DD, YYYY",
		   locale: "en",
		   minDate : tempMinDate,
		   allowInputToggle: true,
		   disabledDates: datesArray
    });
}
var requestItemSubmit = function(){
    $("#requestItemSubmit").prop('disabled', true);
    $("#form-request_item_form").submit();
}

var vmRightPane = new Vue({
    el: "#col-right_pane",
    data: { right_pane: _tempData },
});

var confirmRemoveItem = function(id){
    if(id){
        $.ajax({
            url: "<?php echo site_url('mrsdetails/confirm_temp_item_removal'); ?>"+"/"+id+"/true",
            dataType: "json",
            success: function(json){
                if(json.response){
                    var modalTempContent = tempModalWindow.find(".modal-content");
                    if(typeof modalTempContent !== "undefined"){
                        modalTempContent.empty().append(json.html);
                        tempModalWindow.modal("show");
                    }
                }
            }
        });
    }
}

var editCurrentItem = function(id){
    if(id){
        $.ajax({
            url: "<?php echo site_url('mrsdetails/get_modal_request_temp_update'); ?>" + "/" + id,
            dataType: "json",
            success: function(json){
                if(json.response){
                    var modalTempContent = tempModalWindow.find(".modal-content");
                    if(typeof modalTempContent !== "undefined"){
                        modalTempContent.empty().append(json.html);

                        var tempVm = new Vue({
                            el: "#form-update_request_item",
                            data: { items: {}},
                            methods: {
                                setSelect2Data: function(){
                                    var _this = this;
                                    var currentElement = _this.$el;
                                    var modalContent = $(currentElement);
                                    var tempModalWindow = modalContent.closest("div#modalTempContent");
                                    var tempRow = _this.items;
                                    var tempName = tempRow.itemcode + " | " + tempRow.item_name;
                                    var tempItem = new Option(tempName, tempRow.item_name, true, true);
                                    modalContent.find("#item_name").empty().html(tempItem);

                                    var tempItemCat = new Option(tempRow.category, tempRow.category, true, true);
                                    modalContent.find("#category").empty().html(tempItemCat);

                                    var category = modalContent.find("#category");
                                    var itemName = modalContent.find("#item_name");

                                    if(typeof category !== "undefined"){
                                        category.select2({
                                            width: "100%", 
                                            dropdownParent: tempModalWindow, 
                                            placeholder: "Select an option",
                                            ajax: {
                                                global: false,
                                                url: "<?php echo site_url('mrsdetails/get_select2_category'); ?>",
                                                dataType: "json",
                                                delay: 250,
                                                processResults: function (data) {
                                                    return data;
                                                }
                                            }
                                        }).on("select2:select", function(e){
                                            var data = e.params.data;
                                            if(typeof data.category_id !== "undefined"){
                                                var tempCategoryId = modalContent.find("#category_id");
                                                tempCategoryId.val(data.category_id);
                                            }
                                        });
                                    }
                                    if(typeof itemName !== "undefined"){
                                        itemName.select2({
                                            width: "100%", 
                                            dropdownParent: tempModalWindow, 
                                            placeholder: "Select an option",
                                            ajax: {
                                                global: false,
                                                url: "<?php echo site_url('inventoryitems/get_select2_items'); ?>",
                                                dataType: "json",
                                                delay: 250,
                                                processResults: function (data) {
                                                    return data;
                                                }
                                            }
                                        }).on("select2:select", function(e){
                                            var data = e.params.data;
                                            if(typeof data.itemcode !== "undefined" && data.itemcode){
                                                modalContent.find("#itemcode").val(data.itemcode);
                                            }
                                            if(typeof data.item_id !== "undefined" && data.item_id){
                                                modalContent.find("#item_id").val(data.item_id);
                                            }
                                            if(typeof data.unit !== "undefined" && data.unit){
                                                modalContent.find("#unit").val(data.unit);
                                            }
                                            modalContent.find("#category").empty();
                                            if((typeof data.category_id !== "undefined" && data.category_id !== 0) 
                                            && (typeof data.category_desc !== "undefined" && data.category_desc)){
                                                var tempCat = new Option(data.category_desc, data.category_desc, true, true);
                                                modalContent.find("#category").html(tempCat);
                                                modalContent.find("#category_id").val(data.category_id);
                                            }
                                        });
                                    }

                                    _this.validateFields();
                                }, validateFields: function(){
                                    var _this = this;
                                    var currentElement = _this.$el;
                                    var modalContent = $(currentElement);
                                    var tempModalWindow = modalContent.closest("div#modalTempContent");

                                    $.validate({
                                        form: currentElement,
                                        lang: "en",
                                        scrollToTopOnError : false,
                                        onSuccess: function (form) {
                                        var currentForm = form[0];
                                        var formUrl = currentForm.action;
                                        var formData = $(currentForm).serialize();

                                        var requestItemCount = tempTable.data().count();
                                        if(requestItemCount > 0){
                                            $.ajax({
                                                url: formUrl,
                                                type: "post",
                                                dataType: "json",
                                                data: formData,
                                                beforeSend: function () {
                                                    $(currentForm)
                                                        .find(".btn-submit")
                                                        .addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                                                },
                                                success: function (json) {
                                                if (json.response) {
                                                    tempTable.ajax.reload();
                                                    tempModalWindow.modal("hide");
                                                    toastr.success(
                                                        json.toastr_msg, 
                                                        "New Request Item Form", 
                                                        { timeOut: 5000 }
                                                    );
                                                } else {
                                                    toastr.error(
                                                        json.toastr_msg,
                                                        "New Request Item Form",
                                                        { timeOut: 5000 }
                                                    );
                                                }

                                                $(currentForm)
                                                    .find(".btn-submit")
                                                    .removeClass(
                                                    "m-btn--custom m-loader m-loader--light m-loader--right"
                                                    );
                                                }
                                            });
                                        }else{
                                            toastr.warning("Please add some item(s) on the request item section!", "New Request Item Form", 5000);
                                        }
                                        return false;
                                        }
                                    });
                                }
                            }
                        });

                        tempVm.items = Object.assign({}, json.data);
                        tempVm.setSelect2Data();
                        tempModalWindow.modal("show");
                    }
                }
            }
        });
    }
}

var removeRequestFormItem = function(){
    var removeForm = $("#formRemoveRequestItem");
    if(typeof removeForm !== "undefined"){
        var actionUrl = removeForm.attr("action");
        var formData = removeForm.serialize();

        $.ajax({
            url: actionUrl,
            type: "post",
            dataType: "json",
            data: formData,
            success: function(json){
                if(json.response){
                    toastr.info(json.toastr_msg, "Remove Request Item", 5000);
                    tempModalWindow.modal("hide");
                    tempTable.ajax.reload();
                }else{
                    toastr.error(json.toastr_msg, "Remove Request Item", 5000);
                }
            }
        })
    }
}

var _tempItems = [
    { id: "Safety", text: "Safety Related" }, 
    { id: "Stop Operation", text: "Stop Operation" },
    { id: "Last Item", text: "Last Item" },
];

function close_window() {
    if(close()){
        close();
    }else{
        window.location.href = '<?=site_url('mrs/viewmrs') ?>';
    }
}
</script>
<style>
.custom-content { padding: 5px; }
.custom-content p:first-child { font-weight: bold; }
.custom-content p { margin: 0; font-size: 12px; line-height: 16px; }
input.select2-search__field, form#form-request_item_form input.form-control, 
form#form-request_item_form textarea.form-control,
#modalTempContent form input.form-control, 
#modalTempContent form textarea.form-control {
    text-transform: uppercase;
}
</style>
</div>