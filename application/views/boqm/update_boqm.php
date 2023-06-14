<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar"></div>
        <div class="clearfix"></div>
        <section class="content-header">
            <h3>BOQ / BOM</h3>
            <ol class="breadcrumb">
                <li>
                    <a href="<?php echo site_url("dashboard"); ?>">
                        <i class="fa fa-dashboard"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)"> Masterfile</a>
                </li>
                <li class="active">BOQ / BOM - UPDATE</li>
            </ol>
            <div class="content-notification"></div>
        </section>
        <section class="content">
            <div class="row">
                <div id="col-left_pane" class="col-9 col-md-9">
                    <div class="portlet light portlet-fit bordered">
                        <div class="portlet-title">
                            <div class="caption">
                                <span class="caption-subject bold font-dark uppercase"> UPDATE BOQ / BOM</span>
                            </div>
                            <div class="tools">
                                <a href="javascript:;" class="collapse" data-original-title="" title=""></a>
                            </div>
                        </div>
                        <div class="portlet-body">
                            <form id="form-request_item_form" method="post" role="form" action="<?php echo site_url("boqm/update_boq/").$id; ?>">
                                <input type="hidden" name="boqm_id" value="<?=$id ?>">
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-6 col-md-6">
                                            <div class="form-group">
                                                <label>Project Site *</label>
                                                <input id="project_site" name="project_site" value="<?=$boqm->project_site ?>" type="text" class="form-control" autocomplete="off" data-validation="required" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4 col-md-4">
                                            <div class="form-group">
                                                <label>Company *</label>
                                                <select id="company" name="company" class="form-control select2" data-validation="required"></select>
                                            </div>
                                        </div>
                                        <div class="col-4 col-md-4">
                                            <div class="form-group">
                                                <label>Project *</label>
                                                <select id="section" name="section" class="form-control select2" data-validation="required"></select>
                                            </div>
                                        </div>
                                        <!-- <div class="col-4 col-md-4">
                                            <div class="form-group">
                                                <label>Delivery Location *</label>
                                                <select id="delivery_location" name="delivery_location" class="form-control select2" data-validation="required"></select>
                                            </div>
                                        </div> -->
                                        <div class="col-4 col-md-4">
                                            <div class="form-group">
                                                <label>Requested By *</label>
                                                <select id="requested_by" name="prepared_by" class="form-control select2" data-validation="required"></select>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="row">
                                        <div class="col-4 col-md-4">
                                            <div class="form-group">
                                                <label>Requested By *</label>
                                                <select id="requested_by" name="prepared_by" class="form-control select2" data-validation="required"></select>
                                            </div>
                                        </div>
                                    </div> -->
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="portlet light portlet-fit bordered">
                        <div class="portlet-title tabbable-line">
                            <div class="caption">
                                <span class="caption-subject bold font-dark uppercase"> Request</span>
                            </div>
                            <ul class="nav nav-tabs">
                                <li class="active">
                                    <a href="#tab_item-list" class="active" data-toggle="tab" aria-expanded="true">Item List <span id="items_" class="glyphicon glyphicon-exclamation-sign text-danger hidden" aria-hidden="true"></span></a>
                                </li>
                                <li>
                                    <a href="#tab_item-delivery" onclick="deliveryDtTable()" data-toggle="tab" aria-expanded="true">Delivery Location <span id="delivery_" class="glyphicon glyphicon-exclamation-sign text-danger hidden" aria-hidden="true"></span></a>
                                </li>
                                <li class="">
                                    <a href="#tab_item-user" onclick="userDtTable()" data-toggle="tab" aria-expanded="false">User List <span id="users_" class="glyphicon glyphicon-exclamation-sign text-danger hidden" aria-hidden="true"></span></a>
                                </li>
                            </ul>
                        </div>
                        <div class="portlet-body">
                            <div class="tab-content">
                                <div class="tab-pane active" id="tab_item-list">
                                    <table id="table-request_item" class="table table-bordered table-striped mt-2" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>Item</th>
                                                <th>Max Quantity</th>
                                                <th>PO'ED Quantity</th>
                                                <th>Unit</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                                <div class="tab-pane" id="tab_item-delivery">
                                    <table id="table-delivery_item" class="table table-bordered table-striped mt-2" style="width: 100%;">
                                    <!-- <colgroup>
                                    <col width="15%">
                                    <col width="*">
                                    </colgroup> -->
                                        <thead>
                                            <tr>
                                                <th>MRS #</th>
                                                <th>Item</th>
                                                <th>Delivery Location</th>
                                                <th>Status</th>
                                                <th>Date Needed</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                                <div class="tab-pane" id="tab_item-user">
                                    <table id="table-request_user" class="table table-bordered table-striped mt-2" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th width="70%" class="sorting_disabled">Name</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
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
                                    <label class="col-md-6 control-label"><strong>Status :</strong></label>
                                    <div class="col-md-6 text-right">
                                        <p style="margin: 0;"><strong class="label" :class="status == 'ongoing' ? 'label-warning' : ' label-success'">{{ status }}</strong></p>
                                    </div>
                                </div>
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
                                <button type="button" class="btn btn-lg btn-success" onclick="requestItemSubmit()">Update</button>
                                <button type="button" class="btn btn-lg btn-danger" onclick="window.top.close()">Close</button>
                            </div>
                        </div>
                    </div>

                    <template v-if="log_count > 0">
                        <div class="portlet light portlet-fit bordered">
                            <div class="portlet-title">
                                <div class="caption">
                                    <span class="caption-subject bold font-dark uppercase">Activity Log</span>
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div id="tempLogs" class="temp-feed">
                                    <div class="scroller" style="min-height: 100px; max-height: 336px;" data-always-visible="1" data-rail-visible="0" data-start="bottom">
                                        <ul class="feeds">
                                            <li v-for="(item, index) in logs">
                                                <div class="col1">
                                                    <div class="cont">
                                                        <div class="cont-col1">
                                                            <div class="label label-sm label-success">
                                                                <i class="fa fa-bell-o"></i>
                                                            </div>
                                                        </div>
                                                        <div class="cont-col2">
                                                            <div class="desc">{{ item.notification }}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div style="float:right; margin-right: 5px">
                                                    <div class="date"><small style="color: #bd4848; font-weight: 600;">{{item.logged_time}}</small></div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </section>
    </div>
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
            <div class="modal-body"></div>
        </div>
    </div>
</div>

<style>
    .user-name{
        width: 80% !important
    }
    #archive-user-warning{
        display: block !important
    }
    .sweet-alert h2{
        margin-top: 0 !important;
        margin-bottom: 0 !important;
    }
    .sweet-alert .lead{
        margin-bottom: 15px !important
    }
    .feeds li .col1>.cont{
        margin-right: 5px !important;
    }
    .feeds li .col1>.cont>.cont-col2>.desc{
        margin-right: 5px;
    }
</style>

<script>
    var tempModalWindow = $("#modalTempContent");
    var _tempData = {};
    var _tempBoqm = {};
    var boqmId, _status, tempProject;
    
    <?php if(isset($_data) && $_data): ?>
        _tempData = <?php echo json_encode($_data); ?>;
    <?php endif; ?>

    <?php if(isset($id) && $id): ?>
        boqmId = <?php echo $id; ?>;
    <?php endif; ?>

    <?php if(isset($boqm) && $boqm): ?>
        _tempBoqm = <?php echo json_encode($boqm); ?>;
        _status = '<?=($boqm->status == 0) ? 'ongoing' : 'completed'; ?>';

        tempProject = '<?=$boqm->company ?>';
    <?php endif; ?>

    var vmRightPane = new Vue({
        el: "#col-right_pane",
        data: { right_pane: _tempData, status : _status, logs: {}, log_count: 0 },
    });

    var dtTable = function(){
        tempTable = $("#table-request_item").DataTable({
            dom: '<"#toolbar-request_item.dt_request-item toolbar">frtlip',
            serverSide: true,
            processing: true,
            ajax: {
                url: "<?php echo site_url("boqm/request_item_listing/"); ?>" + boqmId,
                type: "post",
                global: false,
            },
            columns: [
                { className : "details-control", width: "5%" },
                { data: "item", width: "*" },
                { data: "qty", width: "15%", className: "text-center" },
                { data: 'purchased_qty', width: "15%", className: "text-center" },
                { data: "unit", width: "10%", className: "text-center" },
                { data: null, width: "8%", className: "text-center" },
            ],
            columnDefs: [{
                targets: 0,
                orderable: false,
                defaultContent: "",
                width: "5%"
            },{
                data: "item",
                targets: 1,
                defaultContent: "",
                render: function(data, type, row){
                    var tempItemCode = (typeof row.itemcode !== "undefined" && row.itemcode)? row.itemcode: "No stock code";
                    var html = "";
                    html += "<div class='custom-content'>";
                    html += "<p style='margin-bottom: 0;'>"+data+"</p>";
                    html += "<p style='margin-bottom: 0; font-weight: 700'>Item Code: "+tempItemCode+"</p>";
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

    var userDtTable = function(){
        userTable = $("#table-request_user").DataTable({
            dom: '<"#toolbar-request_user.dt_request-item toolbar">frtlip',
            serverSide: true,
            processing: true,
            retrieve: true,
            autowidth: false,
            ajax: {
                url: "<?php echo site_url("boqm/request_user_listing/"); ?>" + boqmId,
                type: "post",
                global: false,
            },
            columns: [
                // { className : "details-control", width: "3%", orderable: false },
                { data: "name", width: "70%", className: 'user-name' },
                { data: null, width: "8%", className: "text-center" },
            ],
            columnDefs: [
                {
                    defaultContent: "",
                    targets: 0,
                },
                {
                defaultContent: "",
                targets: -1,
                orderable: false,
                width: "10%",
                render: function(data, type, row){
                    var html = "";
                    html += "<button class='btn btn-success btn-sm' onclick='confirmRemoveUser("+row.id+")'><i class='fa fa-trash'></i></button>";
                    return html;
                }
            }],
            drawCallback: function(){
                var toolbar = jQuery("#toolbar-request_user");
                toolbar.empty().append("<div class='toolbar-actions'><button type='button' class='btn btn-primary' onClick='modalAddUser()'><i class='fa fa-plus'></i> Add User</button></div>");
            }
        });
    }

    var deliveryDtTable = function(){
        userTable = $("#table-delivery_item").DataTable({
            dom: '<"#toolbar-request_delivery.dt_request-item toolbar">frtlip',
            serverSide: true,
            processing: true,
            retrieve: true,
            autowidth: false,
            order: [[4, 'desc']],
            ajax: {
                url: "<?php echo site_url("boqm/request_delivery_listing/"); ?>" + boqmId,
                type: "post",
                global: false,
            },
            columns: [
                { data: "mrsnumber", width: "10%", className: 'text-center' },
                { data: "item",  width: "40%" },
                { data: "delivery_location",  width: "20%", className: "text-center" },
                { data: "status",  width: "15%", className: "text-center" },
                { data: "urgency_date", className: "text-center"}
            ],
            columnDefs: [
                {
                    targets : 1,
                    render: function(data, type, row){
                        var tempItemCode = (typeof row.itemcode !== "undefined" && row.itemcode)? row.itemcode: "No stock code";
                        var html = "";
                        html += "<div class='custom-content'>";
                        html += "<p style='margin-bottom: 0;'>"+data+"</p>";
                        html += "<p style='margin-bottom: 0; font-weight: 700'>Item Code: "+tempItemCode+"</p>";
                        html += "<p style='margin-bottom: 0; font-size: 12px'>Date Created: "+row.date_needed+"</p>";
                        html += "<p style='margin-bottom: 0; font-size: 12px'>Date Needed: "+moment(row.urgency_date).format('MMMM DD, YYYY')+"</p>";
                        html += "</div>";
                        return html;
                    }
                },
                {
                    targets: 3,
                    render: function(data){
                        var rqsClass = '';

                        if(data == 'Done PO' || data == 'Complete' || data == 'COMPLETED'){
                            rqsClass = 'label-primary';
                        }else if(data == 'PENDING' || data == 'FOR VERIFICATION' || data == 'IN PROGRESS'){
                            rqsClass = 'bg-orange bg-font-orange';
                        }else if(data == 'CANCELLED' || data == 'Disapproved PO'){
                            rqsClass = 'label-danger';
                        }else if(data == 'FOR CANVASSING' || data == 'Recanvass'){
                            rqsClass = 'label-warning';
                        }else if(data == 'ONHAND' || data == 'CANVASSED' || data == 'AWARDED'){
                            rqsClass = 'label-success';
                        }else if(data == 'NO STOCK'){
                            rqsClass = 'label-danger';
                        }else if(data == 'PO For Approval'){
                            rqsClass = 'bg-green-jungle';
                        }else if(data == 'Approved PO'){
                            rqsClass = 'label-info';
                        }else{
                            rqsClass = 'bg-dark';
                        }

                        return '<span class="label label-sm label-custom_status '+rqsClass+'">' + data + '</span>';
                    }
                },
                {
                    targets: 4,
                    visible: false,
                    searchable: false,
                }
            ]
        });
    }

    function confirmRemoveItem(id){
        swal({
            title: '<div class="sa-icon sa-warning" id="archive-user-warning"><span class="sa-body pulseWarningIns"></span><span class="sa-dot pulseWarningIns"></span></div> Are you sure?',
            text: "You are about to archive a requested item",
            type: 'input',
            inputType: 'text',
            html: true,
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Yes, Archive it!",
            cancelButtonText: "Cancel",
            inputPlaceholder: "Reason for archiving item",
            closeOnConfirm: false,
            closeOnCancel: true,
            allowOutsideClick: false
        }, function(reason){
            if (reason === false) return false;
  
            if (reason === "") {
                swal.showInputError("You need to write something!");
                return false
            }

            $.ajax({
                url: "<?=site_url('boqm/archive_requested_item/') ?>" + id,
                type: "POST",
                data: {
                    reason: reason 
                },
                dataType: 'json',
                success: function(response){
                    if(response.state){
                        swal("Archived Requested Item", response.msg, "success");
                        getActivityLog();
                        tempTable.ajax.reload();
                    }else{
                        swal("Archived Requested Item", response.msg, "danger");
                    }
                }
            });

        });
    }
    
    function confirmRemoveUser(id){
        swal({
            title: '<div class="sa-icon sa-warning" id="archive-user-warning"><span class="sa-body pulseWarningIns"></span><span class="sa-dot pulseWarningIns"></span></div> Are you sure?',
            text: "You are about to archive a requested user",
            type: 'input',
            inputType: 'text',
            html: true,
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Yes, Archive it!",
            cancelButtonText: "Cancel",
            inputPlaceholder: "Reason for archiving user",
            closeOnConfirm: false,
            closeOnCancel: true,
            allowOutsideClick: false
        }, function(reason){
            if (reason === false) return false;
  
            if (reason === "") {
                swal.showInputError("You need to write something!");
                return false
            }

            $.ajax({
                url: "<?=site_url('boqm/archive_requested_user/') ?>" + id,
                type: "POST",
                data: {
                    reason: reason 
                },
                dataType: 'json',
                success: function(response){
                    getActivityLog();
                    if(response.state){
                        swal("Archived Requested User", response.msg, "success");
                        userTable.ajax.reload();
                    }else{
                        swal("Archived Requested User", response.msg, "danger");
                    }
                }
            });

        });
    }

    var modalAddUser = function(){
        $("#if-exists").addClass('hidden');

        $.ajax({
            url: "<?php echo site_url('boqm/get_modal_request_user/'); ?>" + boqmId,
            dataType: "json",
            success: function(json){
                if(json.response){
                    var modalContent = tempModalWindow.find(".modal-content");
                    modalContent.empty().html(json.html);
                    tempModalWindow.modal("show");
                    validateAddRequestUser();

                    var tempSelect2 = modalContent.find(".form-control.select2");
                    if(typeof tempSelect2 !== "undefined"){
                        var temp_select = tempSelect2.select2({ width: "100%", dropdownParent: tempModalWindow, placeholder: "Select an option" });
                    }
                    var user = modalContent.find("#user");

                    if(typeof user !== "undefined"){
                        user.select2({
                            width: "100%", 
                            dropdownParent: tempModalWindow, 
                            placeholder: "Select an option",
                            ajax: {
                                global: false,
                                url: "<?php echo site_url('boqm/get_select2_users'); ?>",
                                dataType: "json",
                                delay: 250,
                                processResults: function (data) {
                                    return data;
                                }
                            }
                        }).on("select2:select", function(e){
                            var data = e.params.data;
                            
                            $.ajax({
                                url: '<?=site_url('boqm/check_requested_user') ?>',
                                data: {
                                    id: boqmId,
                                    user_id: data.id
                                },
                                dataType: 'json',
                                success: function(response){
                                    if(response.state === false){
                                        if(typeof data.id !== "undefined" && data.id){
                                            tempModalWindow.find("#user_name").val(data.text);
                                        }
                                        new Option(data.id, data.id, true, true);

                                        $("#form-add_request_user button[type=submit]").prop('disabled', false);
                                        $("#if-exists").addClass('hidden');
                                    }else{
                                        $("#form-add_request_user button[type=submit]").prop('disabled', true);
                                        $("#if-exists").removeClass('hidden');
                                    }
                                }
                            });
                        });
                    }
                }
            }
        });
    }

    var validateAddRequestUser = function(){
        var isContinue = false;
        $("#form-add_request_user button[type=submit]").click(function() {
            var btn = $(this).attr('id');
            if(btn === 'continue'){
                isContinue = true;
            }else{
                isContinue = false;
            }
            // $("#users_").removeClass('hidden');
        });

        $.validate({
            form: "#form-add_request_user",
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
                    if (json.state) {
                        toastr.success(
                        json.msg,
                        "New User",
                        5000
                        );
                        currentForm.reset();

                        if(isContinue === false){
                            tempModalWindow.modal("hide");
                        }else{
                            $("#user").trigger('change').val('');
                        }
                        
                        userTable.ajax.reload();
                    } else {
                        toastr.error(json.msg,"New User",5000);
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

    var modalAdditem = function(){
        $.ajax({
            url: "<?php echo site_url('boqm/get_modal_request/'); ?>" + boqmId,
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

                    var itemName = modalContent.find("#item_name");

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

                            $.ajax({
                                url: "<?=site_url('boqm/check_requested_item') ?>",
                                data: {
                                    id: boqmId,
                                    itemCode: data.itemcode
                                },
                                dataType: 'json',
                                success: function(response){
                                    if(response.state === false){
                                        if(typeof data.itemcode !== "undefined" && data.itemcode){
                                            tempModalWindow.find("#itemcode").val(data.itemcode);
                                        }
                                        if(typeof data.item_id !== "undefined" && data.item_id){
                                            tempModalWindow.find("#item_id").val(data.item_id);
                                        }
                                        if(typeof data.unit !== "undefined" && data.unit){
                                            tempModalWindow.find("#unit").val(data.unit);
                                        }
                                        $("#form-add_request_item button[type=submit]").prop('disabled', false);
                                        $("#if-item-exists").addClass('hidden');
                                    }else{
                                        $("#form-add_request_item button[type=submit]").prop('disabled', true);
                                        $("#if-item-exists").removeClass('hidden');
                                    }
                                }
                            });
                        });
                    }
                }
            }
        });
    }

    var validateAddRequestItem = function(){
        var isContinue = false;
        $("#form-add_request_item button[type=submit]").click(function() {
            var btn = $(this).attr('id');
            if(btn === 'continue'){
                isContinue = true;
            }else{
                isContinue = false;
            }
            // $("#items_").addClass('hidden');
        });
        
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
                    if (json.state) {
                        toastr.success(json.msg,"New Request Item",5000);
                        currentForm.reset();

                        if(isContinue === false){
                            tempModalWindow.modal("hide");
                        }else{
                            $("#item_name").trigger('change').val('');
                        }

                        tempTable.ajax.reload();
                    } else {
                        toastr.error(json.msg,"New Request Item",5000);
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

    var requestItemSubmit = function(){
        $("#form-request_item_form").submit();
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
            var requestUserCount = userTable.data().count();
            if(requestItemCount > 0 && requestUserCount > 0){
                $("#items_").addClass('hidden');
                $("#users_").addClass('hidden');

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
                    if (json.state) {
                        toastr.success(json.msg,"Update BOQ / BOM",5000);

                        setTimeout(() => {
                            location.reload();
                        }, 5000);
                    } else {
                        toastr.error(json.msg,"Update BOQ / BOM",5000);
                    }

                    $(currentForm)
                        .find(".btn-submit")
                        .removeClass(
                        "m-btn--custom m-loader m-loader--light m-loader--right"
                        );
                    }
                });
            }else{
                if(requestItemCount == 0 && requestUserCount == 0){
                    toastr.warning("Please add some item(s) on the request item section!", "New Request Item Form", 5000);
                    $("#items_").removeClass('hidden');
                    $("#users_").removeClass('hidden');
                }else if(requestItemCount == 0){
                    toastr.warning("Please add some item(s) on the request item section!", "New Request Item Form", 5000);
                    $("#items_").removeClass('hidden');
                    $("#users_").addClass('hidden');
                }else if(requestUserCount == 0){
                    toastr.warning("Please add some user(s) on the request user section!", "New Request Item Form", 5000);
                    $("#items_").addClass('hidden');
                    $("#users_").removeClass('hidden');
                }
            }
            return false;
            }
        });
    }

    var editCurrentItem = function(id){
        if(id){
            $.ajax({
                url: "<?php echo site_url('boqm/get_modal_request_item_update'); ?>" + "/" + id,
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

                                        var tempName = tempRow.itemcode + " | " + tempRow.item;
                                        var tempItem = new Option(tempName, tempRow.item, true, true);
                                        modalContent.find("#item_name").empty().html(tempItem);

                                        var category = modalContent.find("#category");
                                        var itemName = modalContent.find("#item_name");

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
                                                    if (json.state) {
                                                        tempTable.ajax.reload();
                                                        tempModalWindow.modal("hide");
                                                        toastr.success(
                                                            json.msg, 
                                                            "New Request Item Form", 
                                                            { timeOut: 5000 }
                                                        );
                                                        getActivityLog();
                                                    } else {
                                                        toastr.error(
                                                            json.msg,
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

    $(document).ready( function(){
        var select2Project = $("select#company").select2({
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

        if(_tempBoqm && _tempBoqm.company){
            var tempComp = new Option(_tempBoqm.company, _tempBoqm.company, false, true);
            $("#company").html(tempComp);

            if(_tempBoqm.company == 'other'){
                var parentDiv = $("#company").parent("div");
                var tempTextArea = parentDiv.find("textarea#other_project");
                if(tempProject == "other" && tempTextArea.length == 0){
                    parentDiv.append("<textarea id='other_project' name='other_project' class='form-control temp-other_control' style='resize: vertical;' rows='5' data-validation='required'>"+_tempBoqm.other_project+"</textarea>");
                }else{
                    tempTextArea.remove();
                }
            }
        }

        if(_tempBoqm && _tempBoqm.section){
            var SectionIsOthers = (_tempBoqm.section == 'other') ? _tempBoqm.section : _tempBoqm.desc;
            var tempSection = new Option(SectionIsOthers, _tempBoqm.section, false, true);
            $("#section").html(tempSection);

            if(SectionIsOthers == 'other'){
                var parentDiv = $('#section').parent("div");
                var tempTextArea = parentDiv.find("textarea#other_section");
                var tempSubArea = parentDiv.find("#sub_section");
                parentDiv.append("<textarea id='other_section' name='other_section' class='form-control temp-other_control' style='resize: vertical;' rows='5' data-validation='required'>"+_tempBoqm.other_section+"</textarea>");
            }else if(SectionIsOthers != 'other' && $.isArray(_tempBoqm.other_section)){
                var parentDiv = $('#section').parent("div");

                var tempTextArea = parentDiv.find("textarea#other_section");
                var tempSubArea = parentDiv.find("#sub_section");

                parentDiv.append('<select id="sub_section" name="other_section[]" class="form-control" multiple="" tabindex="-1" aria-hidden="true" required></select>');
                
                $("#sub_section").select2({
                    width: "100%",
                    placeholder: "Select an option",
                    ajax: {
                        url: "<?php echo site_url("section/get_parent_section_data"); ?>",
                        global: false,
                        dataType: "json",
                        delay: "250",
                        data: function (params) {
                            params.parent_id = _tempBoqm.section;
                            return params;
                        }
                    }
                });

                $.each(_tempBoqm.other_section, function(index, value){
                    var _others = new Option(value.desc, value.id, true, true);
                    $("#sub_section").append(_others);
                });

            }
        }

        if(_tempBoqm && _tempBoqm.delivery_location){
            var tempDelivery = new Option(_tempBoqm.delivery_location, _tempBoqm.delivery_location, false, true);
            $("#delivery_location").html(tempDelivery);

            if(_tempBoqm.delivery_location == 'other'){
                var parentDiv = $('#delivery_location').parent("div");
                var tempTextArea = parentDiv.find("textarea#other_location");
                var _temp_others = _tempBoqm.other_location ? _tempBoqm.other_location : '';
                parentDiv.append("<textarea id='other_location' name='other_location' class='form-control temp-other_control' style='resize: vertical;' rows='5' data-validation='required'>"+_temp_others+"</textarea>");
            }
        }

        if(_tempBoqm && _tempBoqm.prepared_by){
            var tempDelivery = new Option(_tempBoqm.employeeName, _tempBoqm.prepared_by, false, true);
            $("#requested_by").html(tempDelivery);
        }

        dtTable();
        userDtTable();
        validateAddRequestForm();
        getActivityLog();
        deliveryDtTable();
    });

    var getActivityLog = function(){
        var currentId = _tempBoqm.boqm_id;
        if(typeof currentId !== "undefined" && currentId){
            $.ajax({
                url: "<?php echo site_url("boqm/get_activity_log"); ?>"+"/"+currentId,
                dataType: "json",
                success: function(json){
                    if(json.response){
                        vmRightPane.log_count = json.count;
                        vmRightPane.logs = Object.assign({}, json.rows);
                        setTimeout(function(){
                            App.initSlimScroll();
                            App.initComponents();
                        }, 1500);
                    }else{
                        vmRightPane.log_count = 0;
                        vmRightPane.logs = {};
                    }
                }
            });
        }
    }

    function format ( d ) {
        const requestItem = d.rsq_item;
        const requisitionSlip = d.rsq_slip;
        var rsClass = '';
        var rqsClass = '';

        var _html = "";
        _html += '<div class="row" style="margin-left: 0 !important; margin-right: 0 !important;">';
            _html += '<div class="portlet light portlet-fit bordered" style="margin-bottom: 15px !important">';
                _html += '<div class="portlet-title">';
                    _html += '<b>RS #<b/>';
                _html += '</div>';
                _html += '<div class="portlet-body">';
                    if(requestItem.length > 0){
                        $.each(requestItem, function(index, value){
                            if(value.status == 'Done PO' || value.status == 'Complete' || value.status == 'COMPLETED'){
                                rsClass = 'label-primary';
                            }else if(value.status == 'PENDING' || value.status == 'FOR VERIFICATION' || value.status == 'IN PROGRESS'){
                                rsClass = 'bg-orange bg-font-orange';
                            }else if(value.status == 'CANCELLED' || value.status == 'Disapproved PO'){
                                rsClass = 'label-danger';
                            }else if(value.status == 'FOR CANVASSING' || value.status == 'Recanvass'){
                                rsClass = 'label-warning';
                            }else if(value.status == 'ONHAND' || value.status == 'CANVASSED' || value.status == 'AWARDED'){
                                rsClass = 'label-success';
                            }else if(value.status == 'NO STOCK'){
                                rsClass = 'label-danger';
                            }else if(value.status == 'PO For Approval'){
                                rsClass = 'bg-green-jungle';
                            }else if(value.status == 'Approved PO'){
                                rsClass = 'label-info';
                            }else{
                                rsClass = 'bg-dark';
                            }
                            var _style = requestItem.length > 1 ? '10px' : '0' ;
                            _html += '<div style="margin-bottom: ' + _style + '"><a href="<?=site_url('/mrsdetails/request_item/'); ?>'+value.id+'">'+value.mrsnumber+  '</a>' + ' <span class="label label-sm label-custom_status '+rsClass+'">' + value.status + '</span></div>';
                        });
                    }else{
                        _html += 'No RS # Found.';
                    }
                _html += '</div>';
            _html += '</div>';

            _html += '<div class="portlet light portlet-fit bordered">';
                _html += '<div class="portlet-title">';
                    _html += '<b>REQUISITION SLIP #<b/>';
                _html += '</div>';
                _html += '<div class="portlet-body">';
                    if(requisitionSlip.length > 0){
                        $.each(requisitionSlip, function(index, value){
                            if(value.status == 'Done PO' || value.status == 'Complete' || value.status == 'COMPLETED'){
                                rqsClass = 'label-primary';
                            }else if(value.status == 'PENDING' || value.status == 'FOR VERIFICATION' || value.status == 'IN PROGRESS'){
                                rqsClass = 'bg-orange bg-font-orange';
                            }else if(value.status == 'CANCELLED' || value.status == 'Disapproved PO'){
                                rqsClass = 'label-danger';
                            }else if(value.status == 'FOR CANVASSING' || value.status == 'Recanvass'){
                                rqsClass = 'label-warning';
                            }else if(value.status == 'ONHAND' || value.status == 'CANVASSED' || value.status == 'AWARDED'){
                                rqsClass = 'label-success';
                            }else if(value.status == 'NO STOCK'){
                                rqsClass = 'label-danger';
                            }else if(value.status == 'PO For Approval'){
                                rqsClass = 'bg-green-jungle';
                            }else if(value.status == 'Approved PO'){
                                rqsClass = 'label-info';
                            }else{
                                rqsClass = 'bg-dark';
                            }
                            
                            var _style = requisitionSlip.length > 1 ? '10px' : '0' ;
                            _html += '<div style="margin-bottom: ' + _style + '"><a href="<?=site_url('/mrsdetails/request_item/'); ?>'+value.id+'">'+value.mrscontrolno+'</a>' + ' <span class="label label-sm label-custom_status '+rqsClass+'">' + value.status + '</span></div>';
                        });
                    }else{
                        _html += 'No REQUISITION SLIP # Found.';
                    }
                _html += '</div>';
            _html += '</div>';
        _html += '</div>';


        return _html;
    }
</script>

