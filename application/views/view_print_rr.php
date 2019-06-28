
        <!-- Main content -->
        <section class="invoice">
          <!-- title row -->
          <div class="row">
            <div class="col-xs-12">
              <h2 class="page-header">
                <i class="fa fa-globe"></i> GC&C, Inc.
                 <!-- <small class="pull-right">RECEIVING REPORT Date: </small> -->
               <p style="font-size:12px;">Carlos Hilado.,Circumferential Road,Brgy.Bata,Bacolod City<br> Tel. Nos.:(034)441-2409 to 11 * Fax No.:(034)441-0693</p>
              </h2>
          
            </div><!-- /.col -->
          </div>
          <!-- info row -->
          <!-- <div class="row invoice-info">
            <div class="col-sm-4 invoice-col">
             
              <address>
               <strong><div class="col-xs-6">MRS #:<?php echo $mrsnumber; ?></div><br>
              <div class="col-xs-6">MRS Control #:<?php echo $mrscontrolno; ?></div>
              </address>
            </div>
            <div class="col-sm-6 invoice-col">             
              <address>
               <div class="col-xs-6">Date Requested #:<?php echo $mrsnumber; ?></div><br>
              <div class="col-xs-6">Date Needed #:<?php echo $mrscontrolno; ?></div>
              </address>

            </div>
            <div class="col-sm-4 invoice-col">
             
              <address>
                <strong>Project: </strong><div class="col-xs-6">MRS #:<?php echo $mrsnumber; ?></div><br>
                <div class="col-xs-6">MRS Control #:<?php echo $mrscontrolno; ?></div>
              </address>
            </div>
          </div> --><!-- /.row -->

         <!--  <div class="row in-line">
            <address><div class="col-md-4">MRS #:<?php echo $mrsnumber; ?><br> MRS Control #:<?php echo $mrscontrolno; ?></div>
            <div class="col-md-4">Date Requested #:<?php echo $mrsnumber; ?> <br>Date Needed #:<?php echo $mrscontrolno; ?></div>
            <div class="col-md-4">Project #:<?php echo $mrsnumber; ?> <br> MRS Control #:<?php echo $mrscontrolno; ?></div>
         </address>
             </div> -->

             <div class="row invoice-info">
            <div class="col-sm-4 invoice-col">
             
              <address>
               <strong>MRS #:</strong> <?php echo $mrsnumber; ?><br> 
                  <strong>Prepared By #:</strong> <?php echo $prepared_by; ?></strong> 
              </address>
            </div><!-- /.col -->
            <div class="col-sm-4 invoice-col">
             
              <address>
                <strong>Date Requested #:</strong> <?php echo $mrsnumber; ?><br>
                 <strong>Date Needed #:</strong><?php echo $mrscontrolno; ?>
              </address>

            </div><!-- /.col -->
            <div class="col-sm-4 invoice-col">
             
              <address>
                <strong>Project #:</strong><?php echo $mrsnumber; ?>
                         <br>
                         <strong> MRS Control #:</strong><?php echo $mrscontrolno; ?>
              </address>
            </div>
          </div>

          
          <div class="row">
            <div class="col-xs-12 table-responsive">
             <strong> REQUEST  DETAIL</strong>
              <table id="table" class="table table-striped table-condensed table-bordered tb" cellspacing="0" width="100%" >
               <thead>
                  <tr>
                     <th>Quantity </th>
                     <th>Unit of Measure </th>
                     <th>Description </th>
                     <th>Specification </th>
                     <th>Status </th>
                  </tr>
               </thead>
               
             <?php foreach($data2 as $row) {
        
              print '<tr><td>'.  $row->requested_qty.'</td>
              <td>'.  $row->uom.'</td>
               <td>'.  $row->description.'</td>
               <td>'.  $row->specs.'</td>
               <td>'.  $row->itemStatus.'</td></tr>';
            }?>
                 
       
          
            </table>
            </div><!-- /.col -->
          </div><!-- /.row -->

          <div class="row">
            <!-- accepted payments column -->
            <div class="col-xs-6">
              
            </div><!-- /.col -->
            <div class="col-xs-6">
             
              <div class="table-responsive">
                
              </div>
            </div><!-- /.col -->
          </div><!-- /.row -->

          <!-- this row will not appear when printing -->
          <div class="row no-print">
            <div class="col-xs-12">
             
            </div>
          </div>
        </section><!-- /.content -->
        <div class="clearfix"></div>
      </div><!-- /.content-wrapper -->
    

      <!-- Control Sidebar -->
      
      <!-- Add the sidebar's background. This div must be placed
           immediately after the control sidebar -->
      <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->

    <!-- jQuery 2.1.4 -->
   
  </body>
</html>
