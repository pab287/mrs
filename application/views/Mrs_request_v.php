<div class="page-content-wrapper">
<div class="page-content">
<div class="page-bar"></div>
<!--START CONTENT HERE -JC -->
<div class="clearfix"> </div>
<section class="content-header">
  <h3>Request - Requisition Slip</h3>
  <ol class="breadcrumb">
	<li><a href="<?php echo site_url("dashboard"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
	<li class="active">Request - Requisition Slip</li>
  </ol>
  <div class="content-notification"></div>
</section>
<section class="content">
	<div class="row">
		<div class="col-md-12">
		<!-- BEGIN EXAMPLE TABLE PORTLET-->
		<div class="portlet light bordered">
		<div id="toolbar-rs">
		<div class="btn-group">
		<?php
		for ($i=0; $i<sizeof($privileges); $i++) { if ($privileges[$i]->privilege_name == "Mrs_add") { ?>
      <button class="btn btn-info" id="MrsBtn" onclick="redirectNewRequest()"><i class="glyphicon glyphicon-plus"></i> Add Request</button>
    <?php }} ?>
		</div>
		</div>
		<div class="portlet-body">
		<table id="table" class="table" data-page-size="10" data-search="true" data-show-export="true" 
		data-pagination="true" data-filter-control="true" data-id-field="mrsnumber" data-unique-id="id"
		data-page-list="[10, 20, 30, 50, ALL]"  data-sort-order="desc" data-toolbar="#toolbar-rs">
		<thead>
		<tr>                                          
		<th data-field="mrs" data-filter-control="input" data-width="120">MRS #</th>
		<th data-field="rs" data-filter-control="input" data-width="120">RS #</th>
		<th data-field="dr" data-sortable="true" data-filter-control="datepicker" data-align="center" data-filter-datepicker-options='{"autoclose":true, "clearBtn": true, "todayHighlight": true, "orientation": "top"}' data-width="160">Date Requested</th>
		<th data-field="project" data-filter-control="input" data-width="180">Company </th>
		<th data-field="sec" data-filter-control="input" data-width="180">Project </th>
		<th data-field="pur" data-filter-control="input">Purpose</th>
		<th data-field="action" data-width="90" data-align="center">Action</th>
		</tr>
		</thead>
		<tbody>
		</tbody>
		</table>
		</div>
		</div>
		<!-- END EXAMPLE TABLE PORTLET-->
		</div>
	</div>
</section>

<!--END CONTENT-->

</div>
</div>

   <script type="text/javascript">
          var save_method;
          //for save method string
          var getId;
          var table;
          $(document).ready(function() {
            role();
            //join_mrs_detail_canvas

                  var getUrlParameter = function getUrlParameter(sParam) {
            var sPageURL = decodeURIComponent(window.location.search.substring(1)),
                sURLVariables = sPageURL.split('&'),
                sParameterName,
                i;
            for (i = 0; i < sURLVariables.length; i++) {
              sParameterName = sURLVariables[i].split('=');
              if (sParameterName[0] === sParam) {
                return sParameterName[1] === undefined ? true : sParameterName[1];
              }
            }
          };

          tech = getUrlParameter('status');


                           
          mrs_list();


                
       
      }//END OF READY
                           );
          function add_Mrs() {
            // save_method = 'add';
            // $('#form')[0].reset(); // reset form on modals
            //  $('#modal_form').modal('show'); // show bootstrap modal
            //  $('.modal-title').text('New Material Request'); // Set Title to Bootstrap modal title
          }


          function canvas_report(id) {
            $.ajax({
              url: "<?php echo site_url('Mrsdetails/ajax_editMRS/')?>/" + id,
              type: "GET",
              dataType: "JSON",
              success: function(data) {
                console.log(data);
                // var aa= 5;
                window.location.replace("<?php echo site_url('Mrsdetails?id=')?>" + data.id);
              }
              ,
              error: function(jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
              }
            }
                  );
          }

          var redirectNewRequest = function(){
            tempWindow = window.open("<?php echo site_url('mrsdetails/rework'); ?>", "_blank");
          }

          function edit_Mrs(id) {
            save_method = 'update';
           // $('#form')[0].reset();
            $.ajax({
              url: "<?php echo site_url('Mrsdetails/ajax_editMRS')?>"+"/"+id,
              type: "GET",
              dataType: "JSON",
              success: function(data) {
                /*** location = "<?php echo site_url('Mrsdetails')?>?id="+data.id; ***/
                if(data.id){ tempWindow = window.open("<?php echo site_url('mrsdetails/request_item'); ?>"+"/"+data.id, "_blank"); }
              }, error: function(jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
              }
            });
          }

          function save() {
            var url;
            if (save_method == 'add') {
              url = "<?php echo site_url('Mrs/ajax_add')?>";
            }
            else {
              url = "<?php echo site_url('Mrs/ajax_update')?>";
            }
            // ajax adding data to database
            $.ajax({
              url: url,
              type: "POST",
              data: $('#form').serialize(),
              dataType: "JSON",
              success: function(data) {
                //if success close modal and reload ajax table
                $('#modal_form').modal('hide');
              }
              ,
              error: function(jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
              }
            }
                  );
          }

          function delete_Mrs(id) {
            if (confirm('Are you sure delete this data?')) {
              // ajax delete data to database
              $.ajax({
                url: "<?php echo site_url('Mrs/ajax_delete')?>/" + id,
                type: "GET",
                dataType: "JSON",
                success: function(data) {
                  //if success reload ajax table
                  //$('#modal_form').modal('hide');
                  window.location.replace("<?php echo site_url('Mrs')?>");
                }
                ,
                error: function(jqXHR, textStatus, errorThrown) {
                  alert('Error adding / update data');
                }
              });
            }
          }

          function print_Mrs(id) {
            var win = window.open("<?php echo site_url('Mrsdetails/print_a_document')?>/"+id, '_blank');
            win.focus();
          }

          function role() {
            var role = "<?= $this->session->userdata('role_id') ?>";
          
            if (role == 1 || role == 2) {
              $("#MrsBtn").addClass("hidden");
            }
          }


        function mrs_list ()
        {
           $.ajax({
              url: "<?php echo site_url('Mrs/join_mrs_detail_canvas')?>/",
              type: "POST",
              /*data:{
                status:tech
              },*/
              dataType: "JSON",
              success: function(data) {
         //  $('#table').bootstrapTable('destroy');
                //if success close modal and reload ajax table
               // console.log(data.data);
                var a = new Array();
                //console.log(data);
     /*           var b = [];
                var row;

                              var c;
               c = [{
                          field: 'p1',
                          title: 'Supplierx',
                        }, {
                          field: 'p2',
                          title: 'Brand',
                        }, {
                          field: 'p3',
                          title: 'Price'
                        }];
*/
//console.log(data.data[120][27].firstname);
                for (x = 0; x < data.data.length; x++) {
                 // row = {};
                  a[x] = {
                   "mrs": data.data[x][0],
                    "rs": data.data[x][1],
                    "dr": data.data[x][2],
                    "project": data.data[x][3],
                    "sec": data.data[x][4],
                    "pur": data.data[x][5],
                    "action": data.data[x][6],
                  };
       
                    //b.push({field:data.data[x][8],title:'project'});
               /*     row['p1'] = data.data[x][8];
                    row['p2'] = data.data[x][9];
                    row['p3'] = data.data[x][3];
                    b.push(row);
*/


                }

//$('#table').on('post-body.bs.table', function() {
                          /*  $('.pulsate-regularx').pulsate({
                color: "#bf1c56"});*/
                       //   });

                 $('#table').bootstrapTable({
                                      data: a,

                 });     
 //$('[data-toggle="popover"]').popover();
              }
              ,
              error: function(jqXHR, textStatus, errorThrown) {
                alert('Error adding Items / update data');
              }
            });
        }

        function numberWithCommas(x)
        {
            return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }

        function formatThousandsWithRounding(n, dp){
  var w = n.toFixed(dp), k = w|0, b = n < 0 ? 1 : 0,
      u = Math.abs(w-k), d = (''+u.toFixed(dp)).substr(2, dp),
      s = ''+k, i = s.length, r = '';
  while ( (i-=3) > b ) { r = ',' + s.substr(i, 3) + r; }
  return s.substr(0, i + 3) + r + (d ? '.'+d: '');
};
          function viewContent (id) {

            $("#modalViewContent").modal('show');
            $.ajax({
             url: "<?php echo site_url('Mrs/get_items')?>/" + id,
             type: "POST",
             dataType: "JSON",
             success: function(data) {
             $('#viewContenttbl').bootstrapTable('destroy');
                 var a = new Array();
                 for (x = 0; x < data.data.length; x++) {
                     a[x] = {
                         "qty": data.data[x][0],
                         "uom": data.data[x][1],
                         "item_code": data.data[x][2],
                         "desc": data.data[x][3],
                         "spec": data.data[x][4],
                         "status": data.data[x][5],
                         "id": data.data[x][8],
                     };
       
                 }

                           $('#viewContenttbl').bootstrapTable({
                     data: a,
                    detailView: true,
                    onExpandRow: function (index, row, $detail)
                    {               
                      //console.log(row.id);
                       $detail.html('<table></table>').find('table').bootstrapTable({
                        columns: [{
                          field: 'supplier_name',
                          title: 'Supplier',
                          filter: {
                              type: "input"
                          }
                        }, {
                          field: 'brand',
                          title: 'Brand',
                          filter: {
                              type: "input"
                          }
                        }, {
                          field: 'price',
                          title: 'Price',
                          filter: {
                              type: "input"
                          }
                        }],
                        data: row.id,
                        filter: true                     
                      });
                    }
                 });
                 $('#viewContenttbl').bootstrapTable('hideColumn', 'id');
             },
             error: function(jqXHR, textStatus, errorThrown) {
                 alert('Error get data from ajax');
             }
         });
          }


          /* function viewSuppliers  (id) {
              $("#modalViewSupplier").modal('show');     
                  $.ajax({
                   url: "<?php echo site_url('Mrs/get_suppliers')?>/" + id,
                   type: "POST",
                   dataType: "JSON",
                   success: function(data) {
                   $('#viewSuppliertbl').bootstrapTable('destroy');
                       var a = new Array();
                       for (x = 0; x < data.data.length; x++) {
                           a[x] = {
                               "sup": data.data[x][0],
                               "br": data.data[x][1],
                               "price": data.data[x][2],
                               "awarded": data.data[x][3],
                           };
                       }
                       $('#viewSuppliertbl').bootstrapTable({
                           data: a
                       });
                       $('#viewSuppliertbl').bootstrapTable('hideColumn', 'id');
                   },
                   error: function(jqXHR, textStatus, errorThrown) {
                       alert('Error get data from ajax');
                   }
               });
           }*/

           function receive_items(id,body_id) {
             location = "<?php echo site_url('Mrs/receiving_dt')?>?id="+id+"&mrshead="+body_id;
           }

           function award_supplier(id) {
              //window.open("<?php echo site_url('Add_supplier')?>?id="+id,"_blank");
              var getUrlParameter = function getUrlParameter(sParam) {
            var sPageURL = decodeURIComponent(window.location.search.substring(1)),
                sURLVariables = sPageURL.split('&'),
                sParameterName,
                i;
            for (i = 0; i < sURLVariables.length; i++) {
              sParameterName = sURLVariables[i].split('=');
              if (sParameterName[0] === sParam) {
                return sParameterName[1] === undefined ? true : sParameterName[1];
              }
            }
          };
              location = "<?php echo site_url('Add_supplier')?>?id="+id+"&status="+getUrlParameter('status');
           }

        </script>
