
   <link rel="stylesheet" href="<?php echo base_url();?>assets/bootstrap/css/bootstrap.min.css">   
    <link rel="stylesheet" href="<?php echo base_url();?>assets/font-awesome-4.5.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?php echo base_url();?>assets/ionicons-2.0.1/css/ionicons.min.css">   
  <style>
    
    body{
    font-size:10px; 
   font-style:italic;
    }
    .tb{
font-size:10px; 

    }
  
  </style>

 <!-- =============================================== -->


                     <div class="container-fluid">
                     

                         
  <div class="container">
    <div class="col-md-6 col-md-offset-3">
      <h1 class="text-center" style="font-size:12px">GC&amp;C Inc</h1>
      <p class="text-center" style="font-size:10px">Carlos Hilado Ave., Circumferential Road, Brgy. Bata, Bacolod City, Negros Occidental</p>
      <p class="text-center" style="font-size:10px">Tel. Nos. (034) 441-2409 to 11 * Fax No.(034) 441-0693</p>
      <p class="text-center" style="font-size:12px"><strong>Material Requisition</strong></p>
    </div>
  </div>
  <hr>
</div>
<div class="container">
  <div class="col-xs-6">MRS #:<?php echo $mrsnumber; ?></div>
  <div class="col-xs-6">MRS Control #:<?php echo $mrscontrolno; ?></div>
</div>
<div class="container">
  <div class="col-xs-6">Date Requested:<?php echo $date_requested; ?></div>
  <div class="col-xs-6">Date Needed:<?php echo $date_needed; ?></div>
</div>
<div class="container">
  <div class="col-xs-6">Date Prepared:<?php echo $date_prepared; ?></div>
  <div class="col-xs-6">Prepared By:<?php echo $prepared_by; ?></div>
</div>
<div class="container">
  <div class="col-xs-6">Urgent:<?php echo $isUrgent; ?></div>
  <div class="col-xs-6">Budgeted:<?php echo $isBudgeted; ?></div>
</div>
<div class="container">
  <div class="col-xs-6">Purpose:<?php echo $purpose; ?></div>
</div>
<div class="container">
  <div class="col-xs-6">Remarks:<?php echo $remarks; ?></div>
</div>
<div class="container">
  <div class="row text-center">
    <div class="col-md-6 col-md-offset-3">
       <table id="table" class="table table-striped table-condensed table-bordered tb" cellspacing="0" width="100%" >
               <thead>
                  <tr>
                     <th>Quantity </th>
                     <th>Unit of Measure </th>
                     <th>Item Code </th>
                     <th>Description </th>
                     <th>Specification </th>
                     <th>Status </th>
                  </tr>
               </thead>               
            <?php foreach($data2 as $row)
            {        
              print '<tr><td>'.  $row->requested_qty.'</td>
               <td>'.$row->code.'</td>
               <td>'.$row->barcode."|".$row->item_description.'</td>
               <td>'.$row->description.'</td>
               <td>'.$row->specs.'</td>
               <td>'.$row->itemStatus.'</td></tr>';
            }?>
            </table>
     </div>
  </div>

  <hr>
</div>
   
  
 <script src="<?php echo base_url();?>assets/plugins/jQuery/jQuery-2.1.4.min.js"></script>

    <script src="<?php echo base_url();?>assets/bootstrap/js/bootstrap.min.js"></script> 
            <script type="text/javascript">

              $(document).ready(function() {
                window.print();
              });


            </script>
