<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar"></div>
        <div class="clearfix"></div>
        <section class="content-header">
            <h3>Telegram</h3>
            <ol class="breadcrumb">
                <li>
                    <a href="<?php echo site_url("dashboard"); ?>">
                        <i class="fa fa-dashboard"></i> Dashboard
                    </a>
                </li>
                <li class="active">Telegram Configuration</li>
            </ol>
            <div class="content-notification"></div>
        </section>
        <section class="content">
            <div class="row">
                <div class="col-md-12">
                    <div class="portlet light bordered">
                        <div class="portlet-body">
                            <div id="items_toolbar">
                                <button class="btn btn-info btn-sm" onclick="add_telegram()"><i class="glyphicon glyphicon-plus"></i> ADD TELEGRAM</button></a>
                            </div>
                            <table id="table_telegram" class="table table-striped table-bordered table-hover" 
                                    data-search="true" 
                                    data-toolbar="#items_toolbar"
                                    data-pagination="true"
                                    data-show-export="true"
                                    data-show-columns="true"
                                    data-mobile-responsive="true"
                                    data-sort-name ="created_at"
                                    data-sort-order = "desc"
                                    data-check-on-init="true"
                                    data-page-list="[10, 25, 50, 100, ALL]">
                                <thead>
                                    <tr>
                                        <th data-field="module" data-width="120" data-sortable="true">Module</th>
                                        <th data-field="chat_id" data-width="350" data-sortable="true">Telegram Chat ID</th>
                                        <th data-field="telegram_token_id" data-width="125" data-sortable="true">Telegram Bot Token</th>
                                        <th data-field="created_at" data-width="165" data-sortable="true" data-align="left">Created At</th>
                                        <th data-field="action" data-width="100" data-align="center">Action</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<div class="modal fade" id="modal_form" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h3 class="modal-title">Telegram Configuration</h3>
            </div>
            <div class="modal-body form">
                <form id="telegram-form" method="POST" role="form" action="<?=site_url('telegram_config/add') ?>" class="form-horizontal">
                    <div class="form-body">
                        <div class="form-group">
                            <label class="control-label col-md-3">Module</label>
                            <div class="col-md-9">
                            <input name="module" placeholder="" class="form-control" type="text" data-validation="required">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3">Telegram Chat Id</label>
                            <div class="col-md-9">
                                <input name="chat_id" placeholder="" class="form-control" type="text" data-validation="required">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3">Telegram Bot Token</label>
                            <div class="col-md-9">
                                <input name="telegram_token_id" placeholder="" class="form-control" type="text" data-validation="required">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" id="btnSave" onclick="save()" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_edit_form" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h3 class="modal-title">Telegram Configuration</h3>
            </div>
            <div id="update-form" class="modal-body">
                <form id="telegram-update-form" method="POST" role="form" action="<?=site_url('telegram_config/update') ?>" class="form-horizontal">
                    <input type="hidden" name="id" :value="row.id">
                    <div class="form-body">
                        <div class="form-group">
                            <label class="control-label col-md-3">Module</label>
                            <div class="col-md-9">
                            <input name="module" :value="row.module" placeholder="" class="form-control" type="text" data-validation="required">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3">Telegram Chat Id</label>
                            <div class="col-md-9">
                                <input name="chat_id" :value="row.chat_id" placeholder="" class="form-control" type="text" data-validation="required">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3">Telegram Bot Token</label>
                            <div class="col-md-9">
                                <input name="telegram_token_id" :value="row.telegram_token_id" placeholder="" class="form-control" type="text" data-validation="required">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" id="btnSave" onclick="update()" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready( function(){
        telegramConfig();
        validateAddForm();
        validateUpdateForm();
    });

    function telegramConfig(){
        $.ajax({
            url : "<?php echo site_url('telegram_config/list_all_items')?>",
            type: "POST",
            dataType: "JSON",
            success: function(data){
                var a = new Array();
                for (x = 0; x < data.data.length; x++) {
                    a[x] = {
                        "module": data.data[x][0],
                        "chat_id": data.data[x][1],
                        "telegram_token_id": data.data[x][2],
                        "created_at": data.data[x][3],
                        "action": data.data[x][4], 
                    };
                }
                $('#table_telegram').bootstrapTable({ data: a });
                $('#table_telegram').bootstrapTable('load',a);
            }, error: function (jqXHR, textStatus, errorThrown){
                alert('Error get data from ajax');
            }
        });
    }

    function add_telegram(){
        $('#modal_form').modal({backdrop:'static',keyboard: true});
    }

    function edit_config(id){
        $('#modal_edit_form').modal({backdrop:'static',keyboard: true});

        $.ajax({
            url: "<?=site_url('telegram_config/get_config/') ?>" + id,
            type: "GET",
            dataType: "json",
            success: function(response){
                vmData.row = Object.assign({}, response);
            }
        });
    }

    function save(){
        $("#telegram-form").submit();
    }

    function update(){
        $("#telegram-update-form").submit();
    }

    var validateAddForm = function(){
        $.validate({
            form: "#telegram-form",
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
                        $(currentForm).find(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                    },
                    success: function(response){
                        if(response.state){
                            toastr.success(response.msg,"New Telegram Configuration",5000);
                            $("#modal_form").modal("hide");
                            telegramConfig();
                        }else{
                            toastr.warning(response.msg,"New Telegram BConfigurationot",5000);
                        }

                        $(currentForm).find(".btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");

                    }
                });

                return false;
            }
        });
    }

    var validateUpdateForm = function(){
        $.validate({
            form: "#telegram-update-form",
            lang: "en",
            scrollToTopOnError : false,
            onSuccess: function (form) {
                var currentForm = form[0];
                var formUrl = currentForm.action;
                var formData = $(currentForm).serialize();

                console.log(formData);

                $.ajax({
                    url: formUrl,
                    type: "post",
                    dataType: "json",
                    data: formData,
                    beforeSend: function () {
                        $(currentForm).find(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                    },
                    success: function(response){
                        if(response.state){
                            toastr.success(response.msg,"New Telegram Configuration",5000);
                            $("#modal_edit_form").modal("hide");
                            telegramConfig();
                        }else{
                            toastr.warning(response.msg,"New Telegram BConfigurationot",5000);
                        }

                        $(currentForm).find(".btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");

                    }
                });

                return false;
            }
        });
    }

    function archive_config(id){

        // swal({
        //     title: 'Are you sure?',
        //     text: "You are about to archive a requested item",
        //     type: 'warning',
        //     html: false,
            // showCancelButton: true,
            // confirmButtonColor: "#DD6B55",
            // confirmButtonText: "Yes, Archive it!",
            // cancelButtonText: "Cancel",
            // inputPlaceholder: "Reason for archiving item",
            // closeOnConfirm: false,
            // closeOnCancel: true,
            // allowOutsideClick: false
        // }, function(isConfirm){
        //     console.log(isConfirm);
        // });

        swal({
            title: "Are you sure?",
            text: "You are about to archive a requested item",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Yes, Archive it!",
            cancelButtonText: "Cancel",
            inputPlaceholder: "Reason for archiving item",
            closeOnConfirm: true,
            closeOnCancel: true,
            allowOutsideClick: false
        }, function(isConfirm){
            if (isConfirm) {
                $.ajax({
                    url: '<?=site_url('telegram_config/archive') ?>',
                    type: "POST",
                    dataType: "json",
                    data: {
                        id: id
                    },
                    success: function(response){
                        if(response.state){
                            toastr.success(response.msg,"Archive Telegram Configuration",5000);
                            $("#modal_form").modal("hide");
                            telegramConfig();
                        }else{
                            toastr.warning(response.msg,"New Telegram Configuration",5000);
                        }
                    }
                });
            }
        });
        
    }
    
    var vmData = new Vue({
        el: "#update-form",
        data: { row : {} }
    });
</script>