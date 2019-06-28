<style type="text/css">
 td.details-control {
    background: url('http://i.imgur.com/SD7Dz.png') no-repeat center center;
    cursor: pointer;
}
tr.shown td.details-control {
    background: url('http://i.imgur.com/SD7Dz.png') no-repeat center center;
} 

.table td, .table th {
    font-size: 12px !important;
}
</style>
<div class="page-content-wrapper">
<div class="page-content">
<div class="page-bar"></div>
<!--START CONTENT HERE -JC -->
<div class="clearfix"> </div>
<section class="content-header">
  <h3>Request - Items</h3>
  <ol class="breadcrumb">
	<li><a href="<?php echo site_url("dashboard"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
	<li class="active">Request - Items</li>
  </ol>
  <div class="content-notification"></div>
</section>
<section class="content">
	<div class="row">
		<div class="col-md-12">
		<!-- BEGIN EXAMPLE TABLE PORTLET-->
		<div class="portlet light bordered">
			<div id="toolbar-rs_item">
				<div class="btn-group">
				<?php for ($i=0; $i<sizeof($privileges); $i++) { if ($privileges[$i]->privilege_name == "Mrs_add"){
					echo '<a href="'.site_url().'Mrsdetails?id=0"> <button class="btn btn-info" id="MrsBtn"><i class="glyphicon glyphicon-plus"></i> Add Request</button></a>';     
				} } ?>
				</div>
			</div>
			<div class="portlet-body">
				<table id="table" class="table" data-page-size="10" data-search="true" data-show-export="true" data-toolbar="#toolbar-rs_item" 
				data-pagination="true" data-filter-control="true" data-id-field="mrsnumber" data-unique-id="id"
				data-page-list="[10, 20, 30, 50, ALL]"  data-sort-order="desc" >
				<thead>
				<tr>
				<th data-field="cat" data-filter-control="input">Category</th>
				<th data-field="date_req" data-sortable="true" data-filter-control="datepicker" data-filter-datepicker-options='{"autoclose":true, "clearBtn": true, "todayHighlight": true, "orientation": "top"}'>RS Date</th>
				<th data-field="prep_by" data-filter-control="input">Requested By</th>
				<th data-field="encoded_by" data-filter-control="input">Encoded By</th>
				<th data-field="docuno" data-filter-control="input" style="width:10%">MRS No</th>
				<th data-field="rfn" data-filter-control="input" style="width:20%">RS No</th>
				<th data-field="project" data-filter-control="select">Project</th>
				<th data-field="purpose" data-filter-control="input">Status</th>
				<th data-field="served" data-filter-control="input">Served</th>
				<th data-field="rr" data-filter-control="input">Reference</th>
				<!-- <th data-field="code" data-filter-control="select">Code</th> -->
				<th data-field="qty" data-filter-control="select">QTY</th>
				<th data-field="uom" data-filter-control="select">UOM</th>
				<th data-field="item" data-filter-control="input" style="width:100%">Item</th>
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
          var iTableCounter=1;
var oInnerTable;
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


                           
          mrs_list(tech);
//mrs_list2 ();
//new_datatable();
                
       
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

          function edit_Mrs(id) {
            save_method = 'update';
           // $('#form')[0].reset();
            $.ajax({
              url: "<?php echo site_url('Mrsdetails/ajax_editMRS/')?>/" + id,
              type: "GET",
              dataType: "JSON",
              success: function(data) {
                //window.open("<?php echo site_url('Mrsdetails?id=')?>" + data.id,"_blank");  
                location = "<?php echo site_url('Mrsdetails')?>?id="+data.id;           
              }
              ,
              error: function(jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
              }
            }
                  );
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


        function mrs_list (tech)
        {
           $.ajax({
              url: "<?php echo site_url('Mrs/ajax_list_pending_items')?>",
              type: "POST",
              data:{
                status:tech
              },
              dataType: "JSON",
              success: function(data) {
                var a = new Array();
                for (x = 0; x < data.data.length; x++) {
                  a[x] = {
                   "company": data.data[x][0],
                    "id": data.data[x][1],
                    "project": data.data[x][8],
                    "section": data.data[x][9],
                    "docuno": data.data[x][3],
                    "date_req": data.data[x][4],
                    "purpose": data.data[x][6],
                    "prep_by": data.data[x][5],
                   "stat": data.data[x][11],
                    "action": data.data[x][7],
                   "pr": data.data[x][14],
                   "po": data.data[x][13],
                  "vc": data.data[x][12],
                    "item": '<div class="pulsate-regularx" style="padding:5px;">'+data.data[x][12]+'</div>',
                    "cat": data.data[x][15],
                   "rfn": data.data[x][16],
                    "sp": data.data[x][17],
                    "pricea": data.data[x][18],
                    "priceb": data.data[x][19],
                    "pricec": data.data[x][20],
                    "priced": data.data[x][21],
                    "pricee": data.data[x][22],
                    "info":data.data[x][23],
                    "qty":data.data[x][24],
                    "uom":data.data[x][25],
                    "encoded_by":data.data[x][27],
                    "served":data.data[x][28],
                    "rr":data.data[x][29],
                  };
                }

                $('#table').on('post-body.bs.table', function() {
                          /*  $('.pulsate-regularx').pulsate({
                    color: "#bf1c56"});*/
                });

                 $('#table').bootstrapTable({
                     data: a,
                    detailView: true,
                    onExpandRow: function (index, row, $detail)
                    {           
                    var supplier;
                    var price;
                    if(row.info[0].s1isawarded==1)
                    {
                      supplier = 's1name';
                      price = numberWithCommas('s1amount');
                    }
                    if(row.info[0].s2isawarded==1)
                    {
                      supplier = 's2name';
                      price = numberWithCommas('s2amount');
                    }
                    if(row.info[0].s3isawarded==1)
                    {
                      supplier = 's3name';
                      price = numberWithCommas('s3amount');
                    }
                    if(row.info[0].s4isawarded==1)
                    {
                      supplier = 's4name';
                      price = numberWithCommas('s4amount');
                    }
                    if(row.info[0].s5isawarded==1)
                    {
                      supplier = 's5name';
                      price = numberWithCommas('s5amount');
                    }
                    
                       $detail.html('<table></table>').find('table').bootstrapTable({
                        columns: [{
                          field: 's1amount',
                          title: 'Price A'
                        }, {
                          field: 's2amount',
                          title: 'Price B',
                        }, {
                          field: 's3amount',
                          title: 'Price C',
                        }, {
                          field: 's4amount',
                          title: 'Price D',
                        }, {
                          field: 's5amount',
                          title: 'Price E',
                        }
                        , {
                          field: supplier,
                          title: 'Supplier',
                        }, {
                          field: price,
                          title: 'Price',
                        }, {
                          field: 'itempr',
                          title: 'PR NO',
                        }, {
                          field: 'prdt',
                          title: 'PR Date',
                        }, {
                          field: 'itempo',
                          title: 'PO NO',
                        }, {
                          field: 'update_po_dt',
                          title: 'PO Date',
                        }, {
                          field: '',
                          title: 'Remarks',
                        }],
                        data: row.info,
                        filter: true                     
                      });
                    }

                 });     
                $('[data-toggle="popover"]').popover();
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


function format ( table_id ) {
    return '<table class="table table-striped" id="opiniondt_'+table_id+'">'+
    '<thead><tr><th>References</th><th>Section</th><th>Statute Titles</th><th>References</th><th>Section</th><th>Statute Titles</th><th>References</th><th>Section</th><th>Statute Titles</th><th>References</th><th>Section</th><th>Statute Titles</th></tr></thead>'+
    '<tr>'+
      '<td>Price A</td>'+
      '<td>Price B</td>'+
      '<td>Price C</td>'+
      '<td>Price D</td>'+
      '<td>Price E</td>'+
      '<td>Supplier</td>'+
      '<td>Price</td>'+
      '<td>PR No</td>'+
      '<td>PR Date</td>'+
      '<td>PO No</td>'+
      '<td>PO Date</td>'+
      '<td>Remarks</td>'+
    '</tr>'+
    '</table>';
  }

  function new_datatable() {

    var opinions = [{
      "id":47,
      "name":"1",
    "fileName":"null",
    "disposition":"null",
    "summary":"null",
    "title":"Marr. of Eusticej",
    "opinionDate":"2015-12-10",
    "opinionDate1":"2015-12-10",
    "opinionDate2":"2015-12-10",
  "opinionDate3":"2015-12-10",
  "opinionDate4":"2015-12-10",
  "opinionDate5":"2015-12-10",
  "opinionDate6":"2015-12-10",
  "opinionDate7":"2015-12-10"
},{
      "id":48,
      "name":"2",
    "fileName":"null",
    "disposition":"null",
    "summary":"null",
    "title":"Marr. of Eusticec",
    "opinionDate":"2015-12-10",
    "opinionDate1":"2015-12-10",
    "opinionDate2":"2015-12-10",
  "opinionDate3":"2015-12-10",
  "opinionDate4":"2015-12-10",
  "opinionDate5":"2015-12-10",
  "opinionDate6":"2015-12-10",
  "opinionDate7":"2015-12-10"
},{
      "id":49,
      "name":"3",
    "fileName":"null",
    "disposition":"null",
    "summary":"null",
    "title":"Marr. of Eustice3",
    "opinionDate":"2015-12-10",
    "opinionDate1":"2015-12-10",
    "opinionDate2":"2015-12-10",
  "opinionDate3":"2015-12-10",
  "opinionDate4":"2015-12-10",
  "opinionDate5":"2015-12-10",
  "opinionDate6":"2015-12-10",
  "opinionDate7":"2015-12-10"
},
  
  ];
var sections = [
{
  "code":"code of civil procedure",
  "sectionNumber":
  {
    "position":-1,
    "sectionNumber":"177.5"
  },
  "refCount":2,
  "section":
  {
    "part":"Chapter",
    "partNumber":"4",
    "title":"Incidental Powers and Duties of Judicial Officers",
    "codeRange":
    {
      "sNumber":{"position":168,"sectionNumber":"177"},
      "eNumber":{"position":171,"sectionNumber":"179"}
    },
    "depth":3
  }
},

{
  "code":"code of civil procedure","sectionNumber":
  {"position":-1,"sectionNumber":"580"},
  "refCount":16,"section":
  {
    "part":"Chapter","partNumber":"1","title":"Judgment in General","codeRange":
    {
      "sNumber":{"position":862,"sectionNumber":"577"},
      "eNumber":{"position":879,"sectionNumber":"582.5"}
    },
    "depth":3
  }
}

];

    //TableHtml = $('#opiniondt').html();
  
    var table = $('#opiniondt').DataTable( {
      paging:    false,
      searching: true, 
      info:      false, 
      rowId: 'id', 
      data: opinions, 
      columns:[ 
        {   className:      'details-control',
            orderable:      false,
            data:           null,
        defaultContent: '' },
        { data:'opinionDate'},
        { data:'opinionDate'},
        { data:'title'}, 
        { data:'name'}, 
        { data:'name'}, 
        { data:'name'}, 
        { data:'name'}, 
        { data:'name'}, 
        { data:'name'}, 
        { data:'name'}, 
        { data:'name'}, 
        { data:'name'}, 
        { data:'name'}, 
        { data:'name'}
      ],
      order: [[1, 'asc']]
    } );
    /* Add event listener for opening and closing details
     * Note that the indicator for showing which row is open is not controlled by DataTables,
     * rather it is done here
     */
     $('#opiniondt tbody').on('click', 'td.details-control', function () {
         var tr = $(this).closest('tr');
         var row = table.row( tr );   
         
         if ( row.child.isShown() ) {
             //  This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
         }
         else {
            // Open this row
            row.child( format(iTableCounter) ).show();
           tr.addClass('shown');
            // try datatable stuff
            oInnerTable = $('#opiniondt_' + iTableCounter).dataTable({
                data: sections, 
                autoWidth: true, 
                deferRender: true, 
                info: false, 
                lengthChange: false, 
                ordering: false, 
                paging: false, 
                scrollX: false, 
                scrollY: false, 
                searching: true, 
                columns:[ 
                   { data:'refCount' },
                   { data:'section.codeRange.sNumber.sectionNumber' }, 
                   { data:'section.title' },
                   { data:'refCount' },
                   { data:'section.codeRange.sNumber.sectionNumber' }, 
                   { data:'section.title' },
                   { data:'refCount' },
                   { data:'section.codeRange.sNumber.sectionNumber' }, 
                   { data:'section.title' },
                   { data:'refCount' },
                   { data:'section.codeRange.sNumber.sectionNumber' }, 
                   { data:'section.title' },
                 ]
            });
            iTableCounter = iTableCounter + 1;
        }
     });
  }

  function mrs_list2 ()
        {

          var sections = [
{
  "code":"code of civil procedure",
  "sectionNumber":
  {
    "position":-1,
    "sectionNumber":"177.5"
  },
  "refCount":2,
  "section":
  {
    "part":"Chapter",
    "partNumber":"4",
    "title":"Incidental Powers and Duties of Judicial Officers",
    "codeRange":
    {
      "sNumber":{"position":168,"sectionNumber":"177"},
      "eNumber":{"position":171,"sectionNumber":"179"}
    },
    "depth":3
  }
},

{
  "code":"code of civil procedure","sectionNumber":
  {"position":-1,"sectionNumber":"580"},
  "refCount":16,"section":
  {
    "part":"Chapter","partNumber":"1","title":"Judgment in General","codeRange":
    {
      "sNumber":{"position":862,"sectionNumber":"577"},
      "eNumber":{"position":879,"sectionNumber":"582.5"}
    },
    "depth":3
  }
}

];



           $.ajax({
              url: "<?php echo site_url('Mrs/ajax_list_pending_items')?>/",
              type: "POST",
              data:{
                status:'ALL'
              },
              dataType: "JSON",
              success: function(data) {


                var tabledt = $('#opiniondt').DataTable( {
             /* initComplete: function () {
            this.api().columns().every( function () {
           
                var column = this;
                var select = $('<select id="xyz"><option value=""></option></select>')
                    .appendTo( $(column.footer()).empty() )
                    .on( 'change', function () {
                        var val = $.fn.dataTable.util.escapeRegex(
                            $(this).val()
                        );
 
                        column
                            .search( val ? '^'+val+'$' : '', true, false )
                            .draw();
                    } );
 
                column.data().unique().sort().each( function ( d, j ) {
                    select.append( '<option value="'+d+'">'+d+'</option>' )
                } );
            } );
        },*/

                  paging:    true,
                  searching: true, 
                  info:      true, 
                  rowId: 'id', 
                  data: data.data, 
                  columns:[ 
                    {   className:      'details-control',
                        orderable:      false,
                        data:           null,
                    defaultContent: '' },
                    {
                      data:"15",
                      orderable: false
                    },
                    { data:"4"},
                    { data:"5"}, 
                    { data:"27"}, 
                    { data:"3"}, 
                    { data:"16"}, 
                    { data:"8"}, 
                    { data:"6"}, 
                    { data:"28"}, 
                    { data:"29"}, 
                    { data:"2"}, 
                    { data:"24"}, 
                    { data:"25"}, 
                    { data:"12"}
                  ],
                  order: [[1, 'asc']]
                } );

                $('#opiniondt').columnFilter({
  sPlaceHolder: "head:before",
  aoColumns: [
      { type: "" },
      { type: "select" },  
      { type: "select" },        
      { type: "select" },  
      { type: "select" },  
      { type: "select" },  
      { type: "select" },  
      { type: "select" },  
      { type: "select" },  
      { type: "select" },  
      { type: "select" },  
      { type: "select" },  
      { type: "select" },  
      { type: "select" },  
      { type: "select" }
  ]
});

$('#opiniondt tbody').on('click', 'td.details-control', function () {
         var tr = $(this).closest('tr');
         var row = tabledt.row( tr );   
         
         if ( row.child.isShown() ) {
             //  This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
         }
         else {
            // Open this row
            row.child( format(iTableCounter) ).show();
           tr.addClass('shown');
            // try datatable stuff
            oInnerTable = $('#opiniondt_' + iTableCounter).dataTable({
                data: sections, 
                autoWidth: true, 
                deferRender: true, 
                info: false, 
                lengthChange: false, 
                ordering: false, 
                paging: false, 
                scrollX: false, 
                scrollY: false, 
                searching: true, 
                columns:[ 
                   { data:'refCount' },
                   { data:'section.codeRange.sNumber.sectionNumber' }, 
                   { data:'section.title' },
                   { data:'refCount' },
                   { data:'section.codeRange.sNumber.sectionNumber' }, 
                   { data:'section.title' },
                   { data:'refCount' },
                   { data:'section.codeRange.sNumber.sectionNumber' }, 
                   { data:'section.title' },
                   { data:'refCount' },
                   { data:'section.codeRange.sNumber.sectionNumber' }, 
                   { data:'section.title' },
                 ]
            });
            iTableCounter = iTableCounter + 1;

      /*       $('#opiniondt thead tr').clone(true).appendTo( '#opiniondt thead' );


              $('#opiniondt thead tr:eq(1) th').each( function (i) {
        var title = $(this).text();
        $(this).html( '<input type="text" placeholder="Search '+title+'" />' );
 
        $( 'input', this ).on( 'keyup change', function () {
            if ( table.column(i).search() !== this.value ) {
                table
                    .column(i)
                    .search( this.value )
                    .draw();
            }
        } );
    } );


$('#opiniondt').DataTable( {
        orderCellsTop: true,
        fixedHeader: true
    } );
*/

/* $('#opiniondt tfoot th').each( function (i) {
        var title = $('#opiniondt thead th').eq( $(this).index() ).text();
        $(this).html( '<input type="text" placeholder="Search '+title+'" data-index="'+i+'" />' );
    } );
  


    $( tabledt.table().container() ).on( 'keyup', 'tfoot input', function () {
        tabledt
            .column( $(this).data('index') )
            .search( this.value )
            .draw();
    } );*/


/*    tabledt.columns( '.select-filter' ).every( function () {
    var that = this;
 
    var select = $('<select />')
        .appendTo(
            this.footer()
        )
        .on( 'change', function () {
            that
                .search( $(this).val() )
                .draw();
        } );
 
    this
        .cache( 'search' )
        .sort()
        .unique()
        .each( function ( d ) {
            select.append( $('<option value="'+d+'">'+d+'</option>') );
        } );
} );*/

/*          var isStatusColumn = (($(this).text() == 'Status') ? true : false);
var select = $('<select><option value=""></option></select>')
              .appendTo( $(this).empty() )
              .on( 'change', function () {
                  var val = $(this).val();
          
                  tabledt.column( i )
                      .search( val ? '^'+$(this).val()+'$' : val, true, false )
                      .draw();
              } );

              var statusItems = [];
        
        tabledt.column( i ).nodes().to$().each( function(d, j){
          var thisStatus = $(j).attr("data-filter");
          if($.inArray(thisStatus, statusItems) === -1) statusItems.push(thisStatus);
        } );
        
        statusItems.sort();
                
        $.each( statusItems, function(i, item){
            select.append( '<option value="'+item+'">'+item+'</option>' );
        });
*/



/*
 $('#opiniondt tfoot tr').each( function () {
        var title = $(this).text();
        $(this).html( '<input type="text" placeholder="Search '+title+'" />' );
    } );

    tabledt.columns().every( function () {
        var that = this;
 
        $( 'input', this.footer() ).on( 'keyup change', function () {
            if ( that.search() !== this.value ) {
                that
                    .search( this.value )
                    .draw();
            }
        } );
    } );
*/

        }
     });
                /*var a = new Array();
                for (x = 0; x < data.data.length; x++) {
                  a[x] = {
                   "company": data.data[x][0],
                    "id": data.data[x][1],
                    "project": data.data[x][8],
                    "section": data.data[x][9],
                    "docuno": data.data[x][3],
                    "date_req": data.data[x][4],
                    "purpose": data.data[x][6],
                    "prep_by": data.data[x][5],
                   "stat": data.data[x][11],
                    "action": data.data[x][7],
                   "pr": data.data[x][14],
                   "po": data.data[x][13],
                  "vc": data.data[x][12],
                    "item": '<div class="pulsate-regularx" style="padding:5px;">'+data.data[x][12]+'</div>',
                    "cat": data.data[x][15],
                   "rfn": data.data[x][16],
                    "sp": data.data[x][17],
                    "pricea": data.data[x][18],
                    "priceb": data.data[x][19],
                    "pricec": data.data[x][20],
                    "priced": data.data[x][21],
                    "pricee": data.data[x][22],
                    "info":data.data[x][23],
                    "qty":data.data[x][24],
                    "uom":data.data[x][25],
                    "encoded_by":data.data[x][27],
                    "served":data.data[x][28],
                    "rr":data.data[x][29],
                  };
                }*/

                /*$('#table').on('post-body.bs.table', function() {
                            $('.pulsate-regularx').pulsate({
                    color: "#bf1c56"});
                });*/

            /*     $('#table').bootstrapTable({
                     data: a,
                    detailView: true,
                    onExpandRow: function (index, row, $detail)
                    {           
                    var supplier;
                    var price;
                    if(row.info[0].s1isawarded==1)
                    {
                      supplier = 's1name';
                      price = numberWithCommas('s1amount');
                    }
                    if(row.info[0].s2isawarded==1)
                    {
                      supplier = 's2name';
                      price = numberWithCommas('s2amount');
                    }
                    if(row.info[0].s3isawarded==1)
                    {
                      supplier = 's3name';
                      price = numberWithCommas('s3amount');
                    }
                    if(row.info[0].s4isawarded==1)
                    {
                      supplier = 's4name';
                      price = numberWithCommas('s4amount');
                    }
                    if(row.info[0].s5isawarded==1)
                    {
                      supplier = 's5name';
                      price = numberWithCommas('s5amount');
                    }
                    price2 = price;
                       $detail.html('<table></table>').find('table').bootstrapTable({
                        columns: [{
                          field: 's1amount',
                          title: 'Price A'
                        }, {
                          field: 's2amount',
                          title: 'Price B',
                        }, {
                          field: 's3amount',
                          title: 'Price C',
                        }, {
                          field: 's4amount',
                          title: 'Price D',
                        }, {
                          field: 's5amount',
                          title: 'Price E',
                        }
                        , {
                          field: supplier,
                          title: 'Supplier',
                        }, {
                          field: price2,
                          title: 'Price',
                        }, {
                          field: 'itempr',
                          title: 'PR NO',
                        }, {
                          field: 'prdt',
                          title: 'PR Date',
                        }, {
                          field: 'itempo',
                          title: 'PO NO',
                        }, {
                          field: 'update_po_dt',
                          title: 'PO Date',
                        }, {
                          field: '',
                          title: 'Remarks',
                        }],
                        data: row.info,
                        filter: true                     
                      });
                    }

                 }); */    
                $('[data-toggle="popover"]').popover();
              }
              ,
              error: function(jqXHR, textStatus, errorThrown) {
                alert('Error adding Items / update data');
              }
          });
        }
        </script>
