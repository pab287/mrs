<!DOCTYPE html>
<html>
<head>
  <title></title>
    <link href="<?php echo base_url();?>assets/global/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
<style type="text/css">
.tg  {border-collapse:collapse;border-spacing:0;}
.tg td{font-family:Arial, sans-serif;font-size:14px;padding:10px 5px;border-style:solid;border-width:1px;overflow:hidden;word-break:normal;}
.tg th{font-family:Arial, sans-serif;font-size:14px;font-weight:normal;padding:10px 5px;border-style:solid;border-width:1px;overflow:hidden;word-break:normal;}
.tg .tg-yw4l{vertical-align:top}
</style>

</head>
<body>
<?php
$ci =&get_instance();
$ci->load->model('Mrs_detail_m');
$ci->load->model('Users_m');
$ci->load->model('Mrs_m');
$ci->load->model('CanvasedSuppliers_m');
$ci->load->model('Suppliers_m');
$ci->load->model('Section_m');
$ci->load->model('Pr_body_m');
$ci->load->model('itemsupplier_m');
$ci->load->model('Pr_head_m');
$get_pr_head = $ci->Pr_head_m->get_by_id($id);  
$get_total = 0;
?>

                        <!--START CONTENT HERE -JC -->
<!--  <h2 class="page-header">
            <center>
               <i class="fa fa-globe"></i> <?php echo $get_pr_head->company;  ?>.
               <p style="font-size:12px;">Carlos Hilado.,Circumferential Road,Brgy.Bata,Bacolod City<br> Tel. Nos.:(034)441-2409 to 11 * Fax No.:(034)441-0693</p>
            </center>
         </h2> -->

        <!--  <h3 style="float:left">Purchase Request</h3> -->
                             <div class="row">

<!--  <div class="col-xs-6">
      <?php         
         $get_supplier =   $ci->Suppliers_m->search_supplier2($get_pr_head->supplier);  
         echo '<strong>Supplier :'.$get_pr_head->supplier /*$get_supplier->supplier_name*/.'</strong> <br> ';
         echo '<strong>TEL :'.$get_supplier->telno.'</strong> <br> ';
         echo '<strong>ATTN :'.$get_supplier->contactperson.'</strong> <br> ';
         echo '<strong>FAX :'.$get_supplier->fax.'</strong> <br> ';
      ?>      
</div> -->

<?php
foreach ($item_Detail as $key ){
?>

<table class="tg" style="border-color: #777;border: 1px solid black;">
  <tr style="border-color: #777;border: 1px solid black;">
    <th class="tg-031e" colspan="10" style="border-color: #777;border: 1px solid black;"><b>Item: </b><?php echo $key->item; ?></th>
  </tr>

 

  <tr style="border-color: #777;border: 1px solid black;">
    <td class="tg-yw4l" colspan="10" style="border-color: #777;border: 1px solid black;"><b>Status: </b><?php 
    $getmrsbody = $ci->mrsdetails->get_by_id($key->mrsbody_id);           
   echo $getmrsbody->purpose.' ('.$getmrsbody->urgent.')';
     ?>   
    </td>
  </tr>

   <tr style="border-color: #777;border: 1px solid black;">
    <td class="tg-yw4l" colspan="10" style="border-color: #777;border: 1px solid black;"><b>Purpose: </b><?php 
   //echo $getmrsbody->itempurpose;  
   echo $mrshead->purpose_reason;
     ?>   
    </td>
  </tr>

  <!-- <tr style="border-color: #777;border: 1px solid black;">
    <td class="tg-yw4l" colspan="5" style="border-color: #777;border: 1px solid black;"><b>Brand: </b><?php 
        
       echo $key->brand;     
     ?>
      </td>
    <td class="tg-yw4l" colspan="5" style="border-color: #777;border: 1px solid black;"><b>Model: </b><?php  echo $key->model;     ?></td>
  </tr> -->

  <tr style="border-color: #777;border: 1px solid black;">

    <td class="tg-yw4l" colspan="5" style="border-color: #777;border: 1px solid black;"><b>Created by: </b><?php 
        $get_by_mrsno = $ci->Mrs_m->get_by_mrsno($key->mrsno); 
        $get_sec = $ci->Users_m->get_by_id($get_by_mrsno->created_by);  
       echo ($get_sec!=null?$get_sec->firstname.' '.$get_sec->lastname:'');     
     ?>
      </td>
    <td class="tg-yw4l" colspan="5" style="border-color: #777;border: 1px solid black;"><b>Created Date: </b><?php  echo $get_by_mrsno->created_dt;     ?></td>
  </tr>

  <tr style="border-color: #777;border: 1px solid black;">
    <td class="tg-yw4l" colspan="5" style="border-color: #777;border: 1px solid black;"><b>Last Edited by: </b><?php 
        
        $get_sec2 = $ci->Users_m->get_by_id($get_by_mrsno->edited_by);  
       echo ($get_sec2 !=null?$get_sec2->firstname.' '.$get_sec2->lastname:'');        
     ?>
      </td>
    <td class="tg-yw4l" colspan="5" style="border-color: #777;border: 1px solid black;"><b>Last Edited Date: </b><?php  echo $get_by_mrsno->edited_dt;     ?></td>
  </tr>

  <tr style="border-color: #777;border: 1px solid black;">

    <td class="tg-yw4l" colspan="5" style="border-color: #777;border: 1px solid black;"><b>Company: </b><?php 
           
       echo $get_by_mrsno->project;     
     ?>
      </td>
    <td class="tg-yw4l" colspan="5" style="border-color: #777;border: 1px solid black;"><b>User: </b><?php 
        $get_sec = $ci->Section_m->get_by_id($get_by_mrsno->section);  
        echo($get_sec!=null?$get_sec->desc:$get_by_mrsno->section);  

       ?></td>
  </tr>

  <tr style="border-color: #777;border: 1px solid black;">
    <td class="tg-yw4l" colspan="5" style="border-color: #777;border: 1px solid black;"><b>Requested by: </b><?php 
 
        $getmrshead = $ci->Mrs_m->get_by_mrsno($key->mrsno);   
        $getuserdata = $ci->Users_m->check_employee($getmrshead->prepared_by);           
      echo (($getuserdata!=""? $getuserdata->firstname.' '.$getuserdata->lastname: $getmrshead->prepared_by));     
     ?>
      </td>
    <td class="tg-yw4l" colspan="5" style="border-color: #777;border: 1px solid black;"><b>Stock Code: </b><?php echo ($key->code!=null? $key->code:'new code'); ?></td>
  </tr> 

  <tr style="border-color: #777;border: 1px solid black;">
    <td class="tg-yw4l" colspan="2" style="border-color: #777;border: 1px solid black;"><b>UOM: </b> <?php echo $getmrsbody->uom; ?></td>
    <td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"><b>QTY: </b> <?php echo $key->qty; ?></td>
    <?php 

         //$getMrsAwardedSuppliers= $ci->CanvasedSuppliers_m->get_datatables_supplier_list($key->mrsbody_id);   
         //$getMrsAwardedSuppliers= $ci->Pr_body_m->get_awarded_items($key->mrsbody_id); 
         $getMrsAwardedSuppliers= $ci->itemsupplier_m->get_by_id($key->itemsupplier_id); 
         $ct=1;
        /* foreach($getMrsAwardedSuppliers   as $match)
                            {  */                 
                                   // $getSupllierName = $ci->Suppliers_m->get_by_id($match->supplierid);

                                    
                                    if($getMrsAwardedSuppliers->s1isawarded=='1'){
                                      //  $approved_supplier=$getSupllierName->supplier_name;
                                        $approved_price = $getMrsAwardedSuppliers->s1amount;
                                        $get_total += floatval($getMrsAwardedSuppliers->s1amount)*intval($getMrsAwardedSuppliers->s1qty);
                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier1</td>';
                                    }else{
                                    echo '<td class="tg-yw4l" style="border-color: black;border: 1px solid black;">Supplier1</td>';
                                    }
                                    if($getMrsAwardedSuppliers->s2isawarded=='1'){
                                       // $approved_supplier=$getSupllierName->supplier_name;
                                        $approved_price = $getMrsAwardedSuppliers->s2amount;
                                        $get_total += floatval($getMrsAwardedSuppliers->s2amount)*intval($getMrsAwardedSuppliers->s2qty);
                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier2</td>';
                                    }else{
                                    echo '<td class="tg-yw4l" style="border-color: black;border: 1px solid black;">Supplier2</td>';
                                    }
                                    if($getMrsAwardedSuppliers->s3isawarded=='1'){
                                       // $approved_supplier=$getSupllierName->supplier_name;
                                        $approved_price = $getMrsAwardedSuppliers->s3amount;
                                        $get_total += floatval($getMrsAwardedSuppliers->s3amount)*intval($getMrsAwardedSuppliers->s3qty);
                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier3</td>';
                                    }else{
                                    echo '<td class="tg-yw4l" style="border-color: black;border: 1px solid black;">Supplier3</td>';
                                    }
                                    if($getMrsAwardedSuppliers->s4isawarded=='1'){
                                        //$approved_supplier=$getSupllierName->supplier_name;
                                        $approved_price = $getMrsAwardedSuppliers->s4amount;
                                        $get_total += floatval($getMrsAwardedSuppliers->s4amount)*intval($getMrsAwardedSuppliers->s4qty);
                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier4</td>';
                                    }else{
                                    echo '<td class="tg-yw4l" style="border-color: black;border: 1px solid black;">Supplier4</td>';
                                    }
                                    if($getMrsAwardedSuppliers->s5isawarded=='1'){
                                       // $approved_supplier=$getSupllierName->supplier_name;
                                        $approved_price = $getMrsAwardedSuppliers->s4amount;
                                        $get_total += floatval($getMrsAwardedSuppliers->s4amount)*intval($getMrsAwardedSuppliers->s5qty);
                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier5</td>';
                                    }else{
                                    echo '<td class="tg-yw4l" style="border-color: black;border: 1px solid black;">Supplier5</td>';
                                    }/*else{

                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier'.$ct.'</td>';
                                    } */
                                    
                                   $ct++;
                           // }
         /*if(count($getMrsAwardedSuppliers)==6){
                                          
                                              echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">s7</td>';
                                    }else if(count($getMrsAwardedSuppliers)==5){
                                        echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 6</td>';
                                         echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 7</td>';
                                    }else*/ /*if(count($getMrsAwardedSuppliers)==4){
                                         
                                           echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 5</td>';
                                            echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 6</td>';
                                             echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 7</td>';
                                    }else if(count($getMrsAwardedSuppliers)==3){
                                         
                                            echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 4</td>';
                                             echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 5</td>';
                                              echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 6</td>';
                                               echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 7</td>';
                                    }else if(count($getMrsAwardedSuppliers)==2){*/
                                         
                                          /*   echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 1</td>';
                                              echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 2</td>';
                                               echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 3</td>';
                                                echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 4</td>';
                                                 echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 5</td>';*/
                                    /*}else if(count($getMrsAwardedSuppliers)==1){
                                         
                                           echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 2</td>';
                                              echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 3</td>';
                                               echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 4</td>';
                                                echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 5</td>';
                                                 echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 6</td>';
                                                 echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 7</td>';
                                    }*/
    ?>
  </tr>
  <tr style="border-color: #777;border: 1px solid black;">
    <td class="tg-yw4l" colspan="3" style="border-color: #777;border: 1px solid black;"></td>
    <?php 

         
        /* foreach($getMrsAwardedSuppliers as $match)
                            {   */                
                                   // $getSupllierName = $ci->Suppliers_m->get_by_id($key->supplierid);

                                    /*if($match->isAwarded=='1'){
                                        $approved_supplier=$getSupllierName->supplier_name;
                                        $approved_price = $match->Price;
                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"><font color="#2e8b57">'.$getSupllierName->supplier_name.'</font></td>';
                                    }else{

                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">'.$getSupllierName->supplier_name.'</td>';
                                    } */
                                    
                                 if($getMrsAwardedSuppliers->s1isawarded=='1'){
                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"><font color="#2e8b57">'.$getMrsAwardedSuppliers->s1name.'</font></td>';
                                    }else{
                                      echo '<td class="tg-yw4l" style="border-color: #fffff;border: 1px solid black;"><font color="black">'.$getMrsAwardedSuppliers->s1name.'</font></td>';
                                    }
                                    if($getMrsAwardedSuppliers->s2isawarded=='1'){
                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"><font color="#2e8b57">'.$getMrsAwardedSuppliers->s2name.'</font></td>';
                                    }else{
                                      echo '<td class="tg-yw4l" style="border-color: #fffff;border: 1px solid black;"><font color="black">'.$getMrsAwardedSuppliers->s2name.'</font></td>';
                                    }
                                    if($getMrsAwardedSuppliers->s3isawarded=='1'){
                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"><font color="#2e8b57">'.$getMrsAwardedSuppliers->s3name.'</font></td>';
                                    }else{
                                      echo '<td class="tg-yw4l" style="border-color: #fffff;border: 1px solid black;"><font color="black">'.$getMrsAwardedSuppliers->s3name.'</font></td>';
                                    }
                                    if($getMrsAwardedSuppliers->s4isawarded=='1'){
                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"><font color="#2e8b57">'.$getMrsAwardedSuppliers->s4name.'</font></td>';
                                    }else{
                                      echo '<td class="tg-yw4l" style="border-color: #fffff;border: 1px solid black;"><font color="black">'.$getMrsAwardedSuppliers->s4name.'</font></td>';
                                    }
                                    if($getMrsAwardedSuppliers->s5isawarded=='1'){
                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"><font color="#2e8b57">'.$getMrsAwardedSuppliers->s5name.'</font></td>';
                                    }else{
                                      echo '<td class="tg-yw4l" style="border-color: #fffff;border: 1px solid black;"><font color="black">'.$getMrsAwardedSuppliers->s5name.'</font></td>';
                                    }
                           // }
         /*if(count($getMrsAwardedSuppliers)==6){
                                          
                                              echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                    }else if(count($getMrsAwardedSuppliers)==5){
                                        echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                         echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                    }else if(count($getMrsAwardedSuppliers)==4){
                                         
                                           echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                            echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                             echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                    }else if(count($getMrsAwardedSuppliers)==3){
                                         
                                            echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                             echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                              echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                               echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                    }else if(count($getMrsAwardedSuppliers)==2){
                                         */
                                            /* echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                              echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                               echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                                echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                                 echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';*/
                                  /*  }else if(count($getMrsAwardedSuppliers)==1){
                                         
                                           echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                              echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                               echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                                echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                                 echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                                 echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                    }*/
    ?>
  </tr>
  <tr style="border-color: #777;border: 1px solid black;">
    <td class="tg-yw4l" colspan="3" style="border-color: #777;border: 1px solid black;"></td>
    <?php 
  
         
       /*  foreach($getMrsAwardedSuppliers as $match)
                            {  */                 
                                    //$getSupllierName = $ci->Suppliers_m->get_by_id($key->supplierid);

                                  /*  if($match->isAwarded=='1'){
                                        $approved_supplier=$getSupllierName->supplier_name;
                                        $approved_price = $match->Price;
                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"><font color="#2e8b57">'.  number_format($match->Price,2).'</font></td>';
                                    }else{

                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">'.number_format($match->Price,2).'</td>';
                                    } */
                                    if($getMrsAwardedSuppliers->s1isawarded=='1'){
                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"><font color="#2e8b57">'.$getMrsAwardedSuppliers->s1amount.' <strong>(Total: '.floatval($getMrsAwardedSuppliers->s1amount)*floatval($getMrsAwardedSuppliers->s1qty).')</strong></font></td>';
                                    }else{
                                      echo '<td class="tg-yw4l" style="border-color: #fffff;border: 1px solid black;"><font color="black">'.$getMrsAwardedSuppliers->s1amount.'</font> <strong>(Total: '.floatval($getMrsAwardedSuppliers->s1amount)*floatval($getMrsAwardedSuppliers->s1qty).')</strong></td>';
                                    }
                                    if($getMrsAwardedSuppliers->s2isawarded=='1'){
                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"><font color="#2e8b57">'.$getMrsAwardedSuppliers->s2amount.'<strong>(Total: '.floatval($getMrsAwardedSuppliers->s2amount)*floatval($getMrsAwardedSuppliers->s2qty).')</strong></font> </td>';
                                    }else{
                                      echo '<td class="tg-yw4l" style="border-color: #fffff;border: 1px solid black;"><font color="black">'.$getMrsAwardedSuppliers->s2amount.'</font> <strong>(Total: '.floatval($getMrsAwardedSuppliers->s2amount)*floatval($getMrsAwardedSuppliers->s2qty).')</strong></td>';
                                    }
                                    if($getMrsAwardedSuppliers->s3isawarded=='1'){
                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"><font color="#2e8b57">'.$getMrsAwardedSuppliers->s3amount.' <strong>(Total: '.floatval($getMrsAwardedSuppliers->s3amount)*floatval($getMrsAwardedSuppliers->s3qty).')</strong></font></td>';
                                    }else{
                                      echo '<td class="tg-yw4l" style="border-color: #fffff;border: 1px solid black;"><font color="black">'.$getMrsAwardedSuppliers->s3amount.'</font> <strong>(Total: '.floatval($getMrsAwardedSuppliers->s3amount)*floatval($getMrsAwardedSuppliers->s3qty).')</strong></td>';
                                    }
                                    if($getMrsAwardedSuppliers->s4isawarded=='1'){
                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"><font color="#2e8b57">'.$getMrsAwardedSuppliers->s4amount.'<strong>(Total: '.floatval($getMrsAwardedSuppliers->s4amount)*floatval($getMrsAwardedSuppliers->s4qty).')</strong></font> </td>';
                                    }else{  
                                      echo '<td class="tg-yw4l" style="border-color: #fffff;border: 1px solid black;"><font color="black">'.$getMrsAwardedSuppliers->s4amount.'</font> <strong>(Total: '.floatval($getMrsAwardedSuppliers->s4amount)*floatval($getMrsAwardedSuppliers->s4qty).')</strong></td>';
                                    }
                                    if($getMrsAwardedSuppliers->s5isawarded=='1'){
                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"><font color="#2e8b57">'.$getMrsAwardedSuppliers->s5amount.' <strong>(Total: '.floatval($getMrsAwardedSuppliers->s5amount)*floatval($getMrsAwardedSuppliers->s5qty).')</strong></font></td>';
                                    }else{
                                      echo '<td class="tg-yw4l" style="border-color: #fffff;border: 1px solid black;"><font color="black">'.$getMrsAwardedSuppliers->s5amount.'</font> <strong>(Total: '.floatval($getMrsAwardedSuppliers->s5amount)*floatval($getMrsAwardedSuppliers->s5qty).')</strong></td>';
                                    }
                                 
                           // }
         /*if(count($getMrsAwardedSuppliers)==6){
                                          
                                              echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                    }else if(count($getMrsAwardedSuppliers)==5){
                                        echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                         echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                    }else if(count($getMrsAwardedSuppliers)==4){
                                         
                                           echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                            echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                             echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                    }else if(count($getMrsAwardedSuppliers)==3){
                                         
                                            echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                             echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                              echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                               echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                    }else if(count($getMrsAwardedSuppliers)==2){    */                                     
                                           /* echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                            echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                            echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                            echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                            echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';*/
                                    /*}else if(count($getMrsAwardedSuppliers)==1){

                                           echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                              echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                               echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                                echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                                 echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                                 echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                    }*/
    ?>
  </tr>
</table>
<br>
<br>
<br>
<br>
<?php
}
?>
<strong><h2>Grand Total: <?php echo number_format($get_total, 2, '.', ','); ?></h2></strong>
</body>
</html>