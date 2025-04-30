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
                <li class="active">BOQ / BOM</li>
            </ol>
            <div class="content-notification"></div>
        </section>
        <section class="content">
            <div class="row">
                <div class="col-md-12">
                    <div class="portlet light bordered">
                        <div class="portlet-body">
                            <?php
                                for ($i=0; $i<sizeof($privileges); $i++) { 
                                    if ($privileges[$i]->privilege_name == "boqm_add") {                
                                    echo '<div id="items_toolbar">
                                        <button class="btn btn-info btn-sm" onclick="add_boqm()"><i class="glyphicon glyphicon-plus"></i> ADD BOQ / BOM</button></a>
                                    </div>';     
                                    }
                                }
                            ?>
                            <table id="table_Inventoryitems" class="table table-striped table-bordered table-hover" 
                                    data-search="true" 
                                    data-toolbar="#items_toolbar"
                                    data-pagination="true"
                                    data-show-export="true"
                                    data-show-columns="true"
                                    data-mobile-responsive="true"
                                    data-sort-name ="boqmcode"
                                    data-sort-order = "desc"
                                    data-check-on-init="true"
                                    data-page-list="[10, 25, 50, 100, ALL]">
                                <thead>
                                    <tr>
                                    <th data-field="boqmcode" data-width="120" data-sortable="true">Code</th>
                                    <th data-field="project_site" data-width="350" data-sortable="true">Project Site</th>
                                    <th data-field="company" data-width="125" data-sortable="true">Company</th>
                                    <th data-field="section" data-width="165" data-sortable="true" data-align="left">Project</th>
                                    <!-- <th data-field="delivery_location" data-width="200" data-sortable="true" data-align="left">Delivery Location</th> -->
                                    <th data-field="action" data-width="100" data-align="center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="6" class="text-center">Loading... Please Wait</td>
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

<div class="modal fade" id="boqm_archive" tabindex="-1" role="dialog" data-backdrop="static" data-keboard="false">
    <div class="modal-dialog" role="document">
        <div id="modalTempContainer" class="modal-content">
            <form id="archiveBoqm" method="POST" action="<?=site_url('boqm/archive_boqm') ?>">
            <input type="hidden" id="id" name="id">
                <div class="modal-header">
                    <h4 class="modal-title" id="exampleModalLabel">Archive BOQ / BOM</h4>
                </div>
                <div class="modal-body">
                    <div class="box-body">
                        <p>Are you sure you want to remove this item?</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btnRemoveBoqm">Yes</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* .page-list{
        display: inline-block !important;
    } */
</style>

<script>
    $(document).ready(function() {
        boqmList();

        $("#archiveBoqm").submit( function(e){
            e.preventDefault();
            var data = $(this).serialize();
            $.ajax({
                url: $(this).attr('action'),
                data: data,
                type: "POST",
                dataType: 'json',
                success: function(response){
                    if(response.state){
                        $("#boqm_archive").modal('hide');
                        toastr.success(response.msg, "Archive BOQ / BOM",5000);
                        boqmList();
                    }else{
                        toastr.error(response.msg, "Archive BOQ / BOM",5000);
                    }
                }
            });
        });
    });

    function boqmList(){
        $.ajax({
            url : "<?php echo site_url('boqm/list_all_items')?>",
            type: "POST",
            dataType: "JSON",
            success: function(data){
                var a = new Array();
                for (x = 0; x < data.data.length; x++) {
                a[x] = {
                    "boqmcode": data.data[x][0],
                    "project_site": data.data[x][1],
                    "company": data.data[x][2],
                    "section": data.data[x][3],
                    "delivery_location": data.data[x][4],
                    "action": data.data[x][5], 
                };
                }
                $('#table_Inventoryitems').bootstrapTable({ data: a });
                $('#table_Inventoryitems').bootstrapTable('load',a);
            }, error: function (jqXHR, textStatus, errorThrown){
                alert('Error get data from ajax');
            }
        });
    } 
    
    function add_boqm(){
        var url = '<?=site_url('boqm/new_boqm') ?>';
        window.open(url, '_blank');
    }

    function edit_boqm(id){
        var url = '<?=site_url('boqm/update_boqm/'); ?>' + id;
        window.open(url, '_blank');
    }

    function delete_boqm(id){
        $("#boqm_archive").modal();
        $("#archiveBoqm #id").val(id);
    }
</script>