<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar"></div>
        <div class="clearfix"></div>
        <section class="content-header">
            <h3>Logs</h3>
            <ol class="breadcrumb">
                <li>
                    <a href="<?php echo site_url("dashboard"); ?>">
                        <i class="fa fa-dashboard"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)"> Masterfile</a>
                </li>
                <li class="active">Logs</li>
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
                                    data-check-on-init="true"
                                    data-page-list="[10, 25, 50, 100, ALL]">
                                <thead>
                                    <tr>
                                        <th data-field="tablename" data-width="120" data-sortable="true">Module</th>
                                        <th data-field="message" data-width="350" data-sortable="true">Message</th>
                                        <th data-field="action" data-width="125" data-sortable="true">Action</th>
                                        <th data-field="created_by" data-width="125" data-sortable="true">User</th>
                                        <th data-field="created_date" data-width="165" data-sortable="true" data-align="left">Created Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="5" class="text-center">Loading... Please Wait</td>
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

<script>
    $(document).ready( function(){
        logsList();
    });

    function logsList(){
        $.ajax({
            url : "<?php echo site_url('logs/get_table')?>",
            type: "POST",
            dataType: "JSON",
            success: function(data){
                var a = new Array();
                for (x = 0; x < data.data.length; x++) {
                    a[x] = {
                        "tablename": data.data[x][0],
                        "message": data.data[x][1],
                        "action": data.data[x][2],
                        "created_by": data.data[x][3],
                        "created_date": data.data[x][4]
                    };
                }
                $('#table').bootstrapTable({ data: a });
                $('#table').bootstrapTable('load',a);
            }, error: function (jqXHR, textStatus, errorThrown){
                alert('Error get data from ajax');
            }
        });
    } 
</script>