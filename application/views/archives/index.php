<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar"></div>
        <div class="clearfix"></div>
        <section class="content-header">
            <h3>Archive</h3>
            <ol class="breadcrumb">
                <li>
                    <a href="<?php echo site_url("dashboard"); ?>">
                        <i class="fa fa-dashboard"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)"> Masterfile</a>
                </li>
                <li class="active">Archive</li>
            </ol>
            <div class="content-notification"></div>
        </section>
        <section class="content">
            <div class="row">
                <div class="col-md-12">
                    <div class="portlet light bordered">
                        <div class="portlet-body">
                            <table id="table" class="table table-striped table-bordered table-hover" 
                                    data-search="true" 
                                    data-toolbar="#items_toolbar"
                                    data-pagination="true"
                                    data-show-columns="true"
                                    data-mobile-responsive="true"
                                    data-sort-name ="created_date"
                                    data-sort-order = "desc"
                                    data-check-on-init="true"
                                    data-page-list="[10, 25, 50, 100, ALL]">
                                <thead>
                                    <tr>
                                        <th data-field="tablename" data-width="120" data-sortable="true">Module</th>
                                        <th data-field="item" data-width="350" data-sortable="true">Item</th>
                                        <th data-field="archived_by" data-width="125" data-sortable="true">Archived By</th>
                                        <th data-field="action" data-width="165" data-sortable="true" data-align="center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="4" class="text-center">Loading... Please Wait</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<div class="modal fade" id="boqm_restore" tabindex="-1" role="dialog" data-backdrop="static" data-keboard="false">
    <div class="modal-dialog" role="document">
        <div id="modalTempContainer" class="modal-content">
            <form id="restoreItem" method="POST" action="<?=site_url('archives/restore') ?>">
            <input type="hidden" id="id" name="id">
            <input type="hidden" id="table_name" name="table">
                <div class="modal-header">
                    <h4 class="modal-title" id="exampleModalLabel">Restore Archived Item</h4>
                </div>
                <div class="modal-body">
                    <div class="box-body">
                        <p>Are you sure you want to restore this item?</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btnRestore">Yes</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready( function(){
        logsList();

        $("#restoreItem").submit( function(e){
            e.preventDefault();
            var data = $(this).serialize();
            $.ajax({
                url: $(this).attr('action'),
                data: data,
                type: "POST",
                dataType: 'json',
                success: function(response){
                    if(response.state){
                        $("#boqm_restore").modal('hide');
                        toastr.success(response.msg, "Restore Archive",5000);
                        logsList();
                    }else{
                        toastr.error(response.msg, "Restore Archive",5000);
                    }
                }
            });
        });
    });

    function logsList(){
        $.ajax({
            url : "<?php echo site_url('archives/get_table')?>",
            type: "POST",
            dataType: "JSON",
            success: function(data){
                var a = new Array();
                for (x = 0; x < data.data.length; x++) {
                    a[x] = {
                        "tablename": data.data[x][0],
                        "item": data.data[x][1],
                        "archived_by": data.data[x][2],
                        "action": data.data[x][3]
                    };
                }
                $('#table').bootstrapTable({ data: a });
                $('#table').bootstrapTable('load',a);
            }, error: function (jqXHR, textStatus, errorThrown){
                alert('Error get data from ajax');
            }
        });
    } 

    function restore(id, table){
        $("#boqm_restore").modal();

        $("#id").val(id);
        $("#table_name").val(table);
    }
</script>