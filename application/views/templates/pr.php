<!DOCTYPE html>
<html>
<head>
	<title></title>
    <link rel="stylesheet" href="<?php echo base_url();?>assets/bootstrap/css/bootstrap.min.css">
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
foreach ($item_Detail as $key ) {
if($key->itemstatus=="Pending PR"||$key->itemstatus=="Approved Item")
{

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
    <td class="tg-yw4l" colspan="10" style="border-color: #777;border: 1px solid black;"><b>Purpose 2: </b><?php 
   echo $getmrsbody->itempurpose;  
     ?>   
    </td>
  </tr>

  <tr style="border-color: #777;border: 1px solid black;">
    <td class="tg-yw4l" colspan="5" style="border-color: #777;border: 1px solid black;"><b>Brand: </b><?php 
        
       echo $key->brand;     
     ?>
      </td>
    <td class="tg-yw4l" colspan="5" style="border-color: #777;border: 1px solid black;"><b>Model: </b><?php  echo $key->model;     ?></td>
  </tr>

  <tr style="border-color: #777;border: 1px solid black;">

    <td class="tg-yw4l" colspan="5" style="border-color: #777;border: 1px solid black;"><b>Created by: </b><?php 
        $get_by_mrsno = $ci->Mrs_m->get_by_mrsno($key->mrsno); 
        $get_sec = $ci->Users_m->get_by_id($get_by_mrsno->created_by);  
       echo $get_sec->firstname.' '.$get_sec->lastname;     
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
 
        $getmrshead = $ci->test->get_by_mrsno($key->mrsno);   
        $getuserdata = $ci->tblusers->check_employee($getmrshead->prepared_by);           
       echo (($getuserdata!=""? $getuserdata->firstname.' '.$getuserdata->lastname: $getmrshead->prepared_by));     
     ?>
      </td>
    <td class="tg-yw4l" colspan="5" style="border-color: #777;border: 1px solid black;"><b>Stock Code: </b><?php echo ($key->code!=null? $key->code:'new code'); ?></td>
  </tr> 

  <tr style="border-color: #777;border: 1px solid black;">
    <td class="tg-yw4l" colspan="2" style="border-color: #777;border: 1px solid black;"><b>UOM: </b> <?php echo $getmrsbody->uom; ?></td>
    <td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"><b>QTY: </b> <?php echo $key->qty; ?></td>
    <?php 

         $getMrsAwardedSuppliers= $ci->CanvasedSuppliers_m->get_datatables_supplier_list($key->mrsbody_id);   
         $ct=1;
         foreach($getMrsAwardedSuppliers as $match)
                            {                   
                                    $getSupllierName = $ci->Suppliers_m->get_by_id($match->supplierid);

                                    if($match->isAwarded=='1'){
                                        $approved_supplier=$getSupllierName->supplier_name;
                                        $approved_price = $match->Price;
                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier'.$ct.'</td>';
                                    }else{

                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier'.$ct.'</td>';
                                    } 
                                    
                                   $ct++;
                            }
         if(count($getMrsAwardedSuppliers)==6){
                                          
                                              echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">s7</td>';
                                    }else if(count($getMrsAwardedSuppliers)==5){
                                        echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 6</td>';
                                         echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 7</td>';
                                    }else if(count($getMrsAwardedSuppliers)==4){
                                         
                                           echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 5</td>';
                                            echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 6</td>';
                                             echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 7</td>';
                                    }else if(count($getMrsAwardedSuppliers)==3){
                                         
                                            echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 4</td>';
                                             echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 5</td>';
                                              echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 6</td>';
                                               echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 7</td>';
                                    }else if(count($getMrsAwardedSuppliers)==2){
                                         
                                             echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 3</td>';
                                              echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 4</td>';
                                               echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 5</td>';
                                                echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 6</td>';
                                                 echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 7</td>';
                                    }else if(count($getMrsAwardedSuppliers)==1){
                                         
                                           echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 2</td>';
                                              echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 3</td>';
                                               echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 4</td>';
                                                echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 5</td>';
                                                 echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 6</td>';
                                                 echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">Supplier 7</td>';
                                    }
    ?>
  </tr>
  <tr style="border-color: #777;border: 1px solid black;">
    <td class="tg-yw4l" colspan="3" style="border-color: #777;border: 1px solid black;"></td>
    <?php 

         
         foreach($getMrsAwardedSuppliers as $match)
                            {                   
                                    $getSupllierName = $ci->Suppliers_m->get_by_id($match->supplierid);

                                    if($match->isAwarded=='1'){
                                        $approved_supplier=$getSupllierName->supplier_name;
                                        $approved_price = $match->Price;
                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"><font color="#2e8b57">'.$getSupllierName->supplier_name.'</font></td>';
                                    }else{

                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">'.$getSupllierName->supplier_name.'</td>';
                                    } 
                                    
                                 
                            }
         if(count($getMrsAwardedSuppliers)==6){
                                          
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
                                         
                                             echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                              echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                               echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                                echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                                 echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                    }else if(count($getMrsAwardedSuppliers)==1){
                                         
                                           echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                              echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                               echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                                echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                                 echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                                 echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                    }
    ?>
  </tr>
  <tr style="border-color: #777;border: 1px solid black;">
    <td class="tg-yw4l" colspan="3" style="border-color: #777;border: 1px solid black;"></td>
    <?php 
  
         
         foreach($getMrsAwardedSuppliers as $match)
                            {                   
                                    $getSupllierName = $ci->Suppliers_m->get_by_id($match->supplierid);

                                    if($match->isAwarded=='1'){
                                        $approved_supplier=$getSupllierName->supplier_name;
                                        $approved_price = $match->Price;
                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"><font color="#2e8b57">'.  number_format($match->Price,2).'</font></td>';
                                    }else{

                                    echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;">'.number_format($match->Price,2).'</td>';
                                    } 
                                    
                                 
                            }
         if(count($getMrsAwardedSuppliers)==6){
                                          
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
                                            echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                            echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                            echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                            echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                            echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                    }else if(count($getMrsAwardedSuppliers)==1){

                                           echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                              echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                               echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                                echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                                 echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                                 echo '<td class="tg-yw4l" style="border-color: #777;border: 1px solid black;"></td>';
                                    }
    ?>
  </tr>
</table>
<br>
<?php
}
}
?>

<?php
  echo '<a href="http://222.127.236.182/web/mrs/Mrsdetails_Email/mrs_request_status/APPROVED/'.$id.'">Approved</a> ';
  echo '<a href="http://222.127.236.182/web/mrs/Mrsdetails_Email/mrs_request_status/HOLD/'.$id.'"> Hold</a> ';
  echo '<a href="http://222.127.236.182/web/mrs/Mrsdetails_Email/mrs_request_status/DISAPPROVED/'.$id.'"> Disapproved</a>';

?>
</body>
</html>