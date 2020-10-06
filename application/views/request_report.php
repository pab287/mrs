<div class="page-content-wrapper">
	<div class="page-content">
        <div class="page-bar"></div>
        <div class="clearfix"></div>
        <section class="content-header">
        <h3>Request Item - Reports</h3>
        <ol class="breadcrumb">
            <li><a href="<?php echo site_url("dashboard"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li class="active">Reports</li>
        </ol>
        </section>
        <section class="content">
            <div class="row">
                <div class="col-md-12">
                    <div class="portlet light bordered">
                        <table id="tbl_request-reports" class="display cell-border table-stripped" width="100%"></table>
                    </div>
                </div>
            </div>
        </section>
	</div>
    <script>
        var _tblRequestReport = $("#tbl_request-reports");
        var dtRequestTable = function(){
            if(typeof _tblRequestReport !== "undefined"){
                var dtRequestReport = _tblRequestReport.DataTable({
                    dom: '<"toolbar">frtlip',
                    serverSide: false,
                    processing: false,
                    columns: [
                        { title: "MRS NO", width: "8%", },
                        { title: "RS NO", width: "8%" },
                        { title: "ITEM NAME", width: "*" },
                        { title: "QTY", width: "5%" },
                        { title: "UNIT", width: "5%" },
                        { title: "COMPANY", width: "15%" },
                        { title: "CATEGORY", width: "15%" },
                        { title: "RS DATE", width: "10%" },
                        { title: "STATUS", width: "10%" },
                    ],
                    order: [[0, "desc"]],
                });
            }
        }

        jQuery(document).ready(function(){
            dtRequestTable();
        });
    </script>
</div>