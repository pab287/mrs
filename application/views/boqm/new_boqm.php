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
                <li class="active">BOQ / BOM - NEW</li>
            </ol>
            <div class="content-notification"></div>
        </section>
        <section class="content">
            <div class="row">
                <div id="col-left_pane" class="col-9 col-md-9">
                    <div class="portlet light portlet-fit bordered">
                        <div class="portlet-title">
                            <div class="caption">
                                <span class="caption-subject bold font-dark uppercase"> Add New BOQ / BOM</span>
                            </div>
                            <div class="tools">
                                <a href="javascript:;" class="collapse" data-original-title="" title=""></a>
                            </div>
                        </div>
                        <div class="portlet-body">
                            <form id="form-request_item_form" method="post" role="form" action="<?php echo site_url("boqm/set_new_boqm"); ?>">
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-6 col-md-6">
                                            <div class="form-group">
                                                <label>Project Site *</label>
                                                <input id="project_site" name="project_site"  type="text" class="form-control" autocomplete="off" data-validation="required" />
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
                                    <a href="#tab_item-list" class="active" data-toggle="tab" aria-expanded="true">Item List <span id="items_" class="glyphicon glyphicon-exclamation-sign text-danger hidden" aria-hidden="true" title="Please select atleast 1 item" tooltip="Please select atleast 1 item"></span></a>
                                </li>
                                <li class="">
                                    <a href="#tab_item-user" onclick="userDtTable()" data-toggle="tab" aria-expanded="false">User List <span id="users_" class="glyphicon glyphicon-exclamation-sign text-danger hidden" aria-hidden="true" title="Please select atleast 1 user" tooltip="Please select atleast 1 user"></span></a>
                                </li>
                            </ul>
                        </div>
                        <div class="portlet-body">
                            <div class="tab-content">
                                <div class="tab-pane active" id="tab_item-list">
                                    <table id="table-request_item" class="table table-bordered table-striped mt-2" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>Item</th>
                                                <th>Max Quantity</th>
                                                <th>Unit</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                                <div class="tab-pane" id="tab_item-user">
                                    <table id="table-request_user" class="table table-bordered table-striped mt-2" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th width="70%">Name</th>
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
                                <button type="button" class="btn btn-lg btn-danger" onclick="window.top.close()">Close</button>
                            </div>
                        </div>
                    </div>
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
</style>

<script>
    var tempModalWindow = $("#modalTempContent");
    var _tempData = {};
    <?php if(isset($_data) && $_data): ?>
        _tempData = <?php echo json_encode($_data); ?>;
    <?php endif; ?>

    var vmRightPane = new Vue({
        el: "#col-right_pane",
        data: { right_pane: _tempData },
    });

    var dtTable = function(){
        tempTable = $("#table-request_item").DataTable({
            dom: '<"#toolbar-request_item.dt_request-item toolbar">frtlip',
            serverSide: true,
            processing: true,
            ajax: {
                url: "<?php echo site_url("boqm/temp_request_item_listing"); ?>",
                type: "post",
                global: false,
            },
            columns: [
                { data: "item", width: "*" },
                { data: "qty", width: "10%", className: "text-center" },
                { data: "unit", width: "10%", className: "text-center" },
                { data: null, width: "8%", className: "text-center" },
            ],
            columnDefs: [{
                data: "item",
                targets: 0,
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
    }
    var userDtTable = function(){
        userTable = $("#table-request_user").DataTable({
            dom: '<"#toolbar-request_user.dt_request-item toolbar">frtlip',
            serverSide: true,
            processing: true,
            retrieve: true,
            autowidth: false,
            ajax: {
                url: "<?php echo site_url("boqm/temp_request_user_listing"); ?>",
                type: "post",
                global: false,
            },
            columns: [
                // { className : "details-control", width: "3%", orderable: false },
                { data: "name", width: "70%", className: 'user-name' },
                { data: null, width: "8%", className: "text-center" },
            ],
            columnDefs: [{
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
                            toastr.success(json.msg,"New BOQ / BOM",5000);
                            setTimeout(() => {
                                window.location.href = "<?php echo site_url("boqm/index"); ?>";
                            }, 5000);
                        } else {
                            toastr.error(json.msg,"New BOQ / BOM",5000);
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
                $("#requestItemSubmit").prop('disabled', false);
            }
            return false;
            }, onError: function(){
                $("#requestItemSubmit").prop('disabled', false);
            }
        });
    }

    // var validateAddRequestItem = function(){
    //     alert('asdas');
    //     $.validate({
    //         form: "#form-add_request_item",
    //         lang: "en",
    //         scrollToTopOnError : false,
    //         onSuccess: function (form) {
    //         var currentForm = form[0];
    //         var formUrl = currentForm.action;
    //         var formData = $(currentForm).serialize();

    //         var requestItemCount = tempTable.data().count();
    //         // $.ajax({
    //         //     url: formUrl,
    //         //     type: "post",
    //         //     dataType: "json",
    //         //     data: formData,
    //         //     beforeSend: function () {
    //         //     $(currentForm)
    //         //         .find(".btn-submit")
    //         //         .addClass("m-btn--custom m-loader m-loader--light m-loader--right");
    //         //     },
    //         //     success: function (json) {
    //         //     if (json.response) {
    //         //         toastr.success(
    //         //         json.toastr_msg,
    //         //         "New Request Item",
    //         //         5000
    //         //         );
    //         //         currentForm.reset();
    //         //         tempModalWindow.modal("hide");
    //         //         tempTable.ajax.reload();
    //         //     } else {
    //         //         toastr.error(
    //         //         json.toastr_msg,
    //         //         "New Request Item",
    //         //         5000
    //         //         );
    //         //     }

    //         //     $(currentForm)
    //         //         .find(".btn-submit")
    //         //         .removeClass(
    //         //         "m-btn--custom m-loader m-loader--light m-loader--right"
    //         //         );
    //         //     }
    //         // });
    //         return false;
    //         }
    //     });
    // }

    var requestItemSubmit = function(){
        $("#requestItemSubmit").prop('disabled', true);
        $("#form-request_item_form").submit();
    }

    var modalAdditem = function(){
        $.ajax({
            url: "<?php echo site_url('boqm/get_modal_request'); ?>",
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
                                url: "<?=site_url('boqm/check_requested_temp_item') ?>",
                                data: {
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
                            // if(typeof data.itemcode !== "undefined" && data.itemcode){
                            //     tempModalWindow.find("#itemcode").val(data.itemcode);
                            // }
                            // if(typeof data.item_id !== "undefined" && data.item_id){
                            //     tempModalWindow.find("#item_id").val(data.item_id);
                            // }
                            // if(typeof data.unit !== "undefined" && data.unit){
                            //     tempModalWindow.find("#unit").val(data.unit);
                            // }
                            // tempModalWindow.find("#category").empty();
                            // if((typeof data.category_id !== "undefined" && data.category_id !== 0) 
                            // && (typeof data.category_desc !== "undefined" && data.category_desc)){
                            //     var tempCat = new Option(data.category_desc, data.category_desc, true, true);
                            //     tempModalWindow.find("#category").html(tempCat);
                            //     tempModalWindow.find("#category_id").val(data.category_id);
                            // }
                        });
                    }
                }
            }
        });
    }

    var editCurrentItem = function(id){
        if(id){
            $.ajax({
                url: "<?php echo site_url('boqm/get_modal_request_temp_update'); ?>" + "/" + id,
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
                                        console.log(tempRow);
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
                                                console.log(data);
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

    var confirmRemoveItem = function(id){
        if(id){
            $.ajax({
                url: "<?php echo site_url('boqm/confirm_temp_item_removal'); ?>"+"/"+id+"/true",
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

    var modalAddUser = function(){
        $.ajax({
            url: "<?php echo site_url('boqm/get_modal_request_user'); ?>",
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
                            // if(typeof data.id !== "undefined" && data.id){
                            //     tempModalWindow.find("#user_name").val(data.text);
                            // }
                            // new Option(data.id, data.id, true, true);

                            $.ajax({
                                url: '<?=site_url('boqm/check_requested_temp_user') ?>',
                                data: {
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

    var confirmRemoveUser = function(id){
        if(id){
            $.ajax({
                url: "<?php echo site_url('boqm/confirm_temp_user_removal'); ?>"+"/"+id+"/true",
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

    var validateAddRequestItem = function(){
        var isContinue = false;
        $("#form-add_request_item button[type=submit]").click(function() {
            var btn = $(this).attr('id');
            if(btn === 'continue'){
                isContinue = true;
            }else{
                isContinue = false;
            }
            $("#items_").addClass('hidden');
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

    var validateAddRequestUser = function(){
        var isContinue = false;
        $("#form-add_request_user button[type=submit]").click(function() {
            var btn = $(this).attr('id');
            if(btn === 'continue'){
                isContinue = true;
            }else{
                isContinue = false;
            }
            $("#users_").addClass('hidden');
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
                        toastr.error(
                        json.msg,
                        "New User",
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

    function removeRequestItem(){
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
                    if(json.state){
                        toastr.info(json.msg, "Remove Requested Item", 5000);
                        tempModalWindow.modal("hide");
                        tempTable.ajax.reload();
                    }else{
                        toastr.error(json.msg, "Remove Requested Item", 5000);
                    }
                }
            })
        }
    }

    function removeRequestUser(){
        var removeForm = $("#formRemoveRequestUser");
        if(typeof removeForm !== "undefined"){
            var actionUrl = removeForm.attr("action");
            var formData = removeForm.serialize();

            $.ajax({
                url: actionUrl,
                type: "post",
                dataType: "json",
                data: formData,
                success: function(json){
                    if(json.state){
                        toastr.info(json.msg, "Remove User", 5000);
                        tempModalWindow.modal("hide");
                        userTable.ajax.reload();
                    }else{
                        toastr.error(json.msg, "Remove User", 5000);
                    }
                }
            })
        }
    }
    
    jQuery(document).ready(function(){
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

        dtTable();
        userDtTable();
        validateAddRequestForm();
    });
</script>