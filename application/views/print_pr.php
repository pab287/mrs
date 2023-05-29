<?php

$ci =&get_instance();
$ci->load->model('Mrs_detail_m');
$ci->load->model('Users_m');
$ci->load->model('Mrs_m');
$ci->load->model('CanvasedSuppliers_m');
$ci->load->model('Suppliers_m');

$ci->load->model('Pr_head_m');
$ci->load->model('Pr_body_m');


?>
<?php
$get_pr_head = $ci->Pr_head_m->get_by_id2($id);  
?>
<style>
table .test {
    font-size: 12px;
    word-wrap: break-word !important;
}

table .test2{
    font-size: 12px;
    word-wrap: break-word !important;
    font-weight: bold;
}

.doubleUnderline {
    text-decoration:underline;
    border-bottom: 1px solid #000;
}

.table td, .table th {
    font-size: 12px !important;
}


.table1 {
    border: 1px solid black !important;
}

</style>
<div class="page-content-wrapper">
                    <div class="page-content">
                        <div class="page-bar">
                           
                        </div>
                        <!--START CONTENT HERE -JC -->

            <center>
              <?php
                if($get_pr_head->company=="GCC")
                {
                  $logo = 'gcc.png';
                }else if($get_pr_head->company=="VOP")
                {
                  $logo = 'vop.png';
                }else if($get_pr_head->company=="HWC")
                {
                  $logo = 'hw.png';
                }else if($get_pr_head->company=="Wegaplas")
                {
                  $logo = 'wega.png';
                }else if($get_pr_head->company=="Crossscap")
                {
                  $logo = 'cc.png';
                }else if($get_pr_head->company=="MT AGG")
                {
                  $logo = 'mtag.png';
                }else if($get_pr_head->company=="Proxima")
                {
                  $logo = 'proxima.png';
                }else if($get_pr_head->company=="Money Mill")
                {
                  $logo = 'mm.png';
                }else if($get_pr_head->company == 'One Comm'){
                  $logo = 'onecom.png';
                }else{
                  $logo = 'default.jpg';
                }
              ?>
              <img src="<?php echo base_url("assets/images/company/{$logo}"); ?>" style="float: left;width: 120px;">
            <!--   <font size="5px" ></font> -->
               <p style="font-size:12px;">Carlos Hilado.,Circumferential Road,Brgy.Bata,Bacolod City<br> Tel. Nos.:(034)441-2409 to 11 * Fax No.:(034)441-0693</p>
            </center>
        <hr  style="display: block;
    height: 1px;
    background: transparent;
    width: 100%;
    border: none;
    border-top: solid 1px #aaa;"> 


 <center><h3>Purchase Order</h3></center>
                             <div class="row">

     <div class="col-xs-6">

      <table style="width:100%">
 
 

      <?php         
         $get_supplier =   $ci->Suppliers_m->search_supplier2($get_pr_head->supplier);  
/*         echo 'Supplier :'.$get_pr_head->supplier .'<br> ';
         echo 'TEL :'.($get_supplier!=null?$get_supplier->telno:'').' <br> ';
         echo 'ATTN :'.($get_supplier!=null?$get_supplier->contactperson:'').' <br> ';
         echo 'FAX :'.($get_supplier!=null?$get_supplier->fax:'').' <br> ';*/


          echo '<tr class="test">'.
   ' <td align="left">Supplier:</td>'.
   ' <td align="left">'.$get_pr_head->supplier.'</td>'.
'  </tr>';

        echo '<tr class="test">'.
   ' <td align="left">TEL:</td>'.
   ' <td align="left">'.($get_supplier!=null?$get_supplier->telno:'').'</td>'.
'  </tr>';


        echo '<tr class="test">'.
   ' <td align="left">ATTN:</td>'.
   ' <td align="left">'.($get_supplier!=null?$get_supplier->contactperson:'').'</td>'.
'  </tr>';

        echo '<tr class="test">'.
   ' <td align="left">FAX:</td>'.
   ' <td align="left">'.($get_supplier!=null?$get_supplier->fax:'').'</td>'.
'  </tr>';



      ?>
      
</table>
      </div>
      <!-- /.col -->

      <div class="col-xs-6">
         <table style="width:50%;float: left !important;">
      <?php 
     /*    echo 'No : <strong>'.$get_pr_head->prno.'</strong><br> ';
         echo 'Date :'.$get_pr_head->req_date.' <br> ';
*/
         $prno =   $ci->Mrs_m->get_by_prno($get_pr_head->prno); 
         $pr = array();
        foreach ($prno as $key ) {
            $pr[] = $key->mrscontrolno; 
        }


        // echo 'Ref :'. substr($pr, 0, -1).' <br> ';

         //echo 'Purchaser : <br> ';
        /* echo 'Terms :'.$get_pr_head->term.' <br> ';
         echo 'Project Code: <br> ';
*/

                   echo '<tr class="test">'.
   ' <td>No:</td>'.
   ' <td align="left">'.$get_pr_head->prno.'</td>'.
'  </tr>';

        echo '<tr class="test">'.
   ' <td>Date:</td>'.
   ' <td align="left">'.$get_pr_head->created_dt.'</td>'.
'  </tr>';


        echo '<tr class="test">'.
   ' <td>Ref:</td>'.
   ' <td align="left">'.implode(", ", $pr).'</td>'.
'  </tr>';

    echo '<tr class="test">'.
   ' <td>Terms:</td>'.
   ' <td align="left">'.$get_pr_head->term.'</td>'.
'  </tr>';

  echo '<tr class="test">'.
   ' <td>Project Code:</td>'.
   ' <td align="left">'.$get_pr_head->company.'</td>'.
'  </tr>';

      ?>
      </table>
      </div>
   </div>

   <br>
<!--  <hr  style="height:1px;border:none;color:#333;background-color:#333;">  -->
         <div class="row">
                                <div class="col-xs-12">
                                    <table class="table table- table-condensed table1" style="width:100%;font-size: 12px !important" border="5" id="table">
                                        <thead>
                                            <tr>
                  <th class="table1">STOCK CODE </th>
                  <th class="table1">DESCRIPTION</th>
                  <th class="table1">LOCATION </th>
                  <th class="table1">QTY </th>
                  <th class="table1">UOM </th>
                  <th class="table1">U.PRICE </th>
                  <th class="table1">AMOUNT </th>
               </tr>
              </thead>
              <tbody class="">
                  <?php
                  $get_purposes = "";
                  $get_sec = "";
                  $get_proj = "";
                  $get_subsec = "";
          $get_pr_body = $ci->Pr_body_m->get_approved_pr($id);  
            $total = 0;
            $cnt =1;
            $tempPurpose = array();
            foreach ($get_pr_body as $key ) {
              $tempStatus = strtolower($key->itemstatus);
              if($tempStatus !== "recanvassed po" && $tempStatus !== "cancelled pr" || $tempStatus !== "recanvassed po" && $tempStatus !== "cancelled po"):
                $get_mrs = $ci->Mrs_m->get_by_mrsno($key->mrsno);
                $total+=floatval($key->qty)*floatval($key->price);
                echo '<tr class="noBorder"  style="font-size: 10px !important"> <td class="table1">'.$key->code.'</td>
                  <td class="table1">'.$key->item.'</td>
                  <td class="table1">'.$get_mrs->delivery_location.'</td>
                  <td class="table1">'.$key->qty.'</td>
                  <td class="table1">'.$key->uom.'</td>
                  <td class="table1">'.$key->price.'</td>
                  <td class="table1">'.number_format(floatval($key->qty)*floatval($key->price), 2, '.', ',').'</td>
                </tr>';
                $get_purposes.="<br>".$cnt.") ".$get_mrs->purpose_reason." </br>";
                $get_sec.="<br>".$cnt.") ".$get_mrs->section." </br>";
                $get_proj.="<br>".$cnt.") ".$get_mrs->project." </br>";
                $get_subsec.="<br>".$cnt.") ".$get_mrs->purpose_reason." </br>";

                $tempPurpose[$get_mrs->id]["item_count"][] = $cnt;
                $tempPurpose[$get_mrs->id]["purpose"][] = $get_mrs->purpose_reason;
                $tempPurpose[$get_mrs->id]["section"][] = $get_mrs->section;
                $tempPurpose[$get_mrs->id]["project"][] = $get_mrs->project;
                $tempPurpose[$get_mrs->id]["sub_section"][] = $get_mrs->other_section;
                $cnt++;
              endif;
            }

              ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                      <div style="min-width: 700px;display: none"></div>
                        <!--END CONTENT-->
                               <p><?php 

  function convert_number_to_words($number) 
  {
   $hyphen      = '-';
   $conjunction = ' ';
   $separator   = ' ';
   $negative    = 'negative ';
   $decimal     = ' and ';
   $dictionary  = array(
    0                   => 'Zero',
    1                   => 'One',
    2                   => 'Two',
    3                   => 'Three',
    4                   => 'Four',
    5                   => 'Five',
    6                   => 'Six',
    7                   => 'Seven',
    8                   => 'Eight',
    9                   => 'Nine',
    10                  => 'Ten',
    11                  => 'Eleven',
    12                  => 'Twelve',
    13                  => 'Thirteen',
    14                  => 'Fourteen',
    15                  => 'Fifteen',
    16                  => 'Sixteen',
    17                  => 'Seventeen',
    18                  => 'Eighteen',
    19                  => 'Nineteen',
    20                  => 'Twenty',
    30                  => 'Thirty',
    40                  => 'Fourty',
    50                  => 'Fifty',
    60                  => 'Sixty',
    70                  => 'Seventy',
    80                  => 'Eighty',
    90                  => 'Ninety',
    100                 => 'Hundred',
    1000                => 'Thousand',
    1000000             => 'Million',
    1000000000          => 'Billion',
    1000000000000       => 'Trillion',
    1000000000000000    => 'Quadrillion',
    1000000000000000000 => 'Quintillion'
   );
  
   if (!is_numeric($number)) {
    return false;
   }
  
   if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
    // overflow
    trigger_error(
     'convert_number_to_words only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
     E_USER_WARNING
    );
    return false;
   }
  
   if ($number < 0) {
    return $negative . convert_number_to_words(abs($number));
   }
  
   $string = $fraction = null;
  
   if (strpos($number, '.') !== false) {
    list($number, $fraction) = explode('.', $number);
   }
  
   switch (true) {
    case $number < 21:
     $string = $dictionary[$number];
     break;
    case $number < 100:
     $tens   = ((int) ($number / 10)) * 10;
     $units  = $number % 10;
     $string = $dictionary[$tens];
     if ($units) {
      $string .= $hyphen . $dictionary[$units];
     }
     break;
    case $number < 1000:
     $hundreds  = $number / 100;
     $remainder = $number % 100;
     $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
     if ($remainder) {
      $string .= $conjunction . convert_number_to_words($remainder);
     }
     break;
    default:
     $baseUnit = pow(1000, floor(log($number, 1000)));
     $numBaseUnits = (int) ($number / $baseUnit);
     $remainder = $number % $baseUnit;
     $string = convert_number_to_words($numBaseUnits) . ' ' . $dictionary[$baseUnit];
     if ($remainder) {
      $string .= $remainder < 100 ? $conjunction : $separator;
      $string .= convert_number_to_words($remainder);
     }
     break;
   }
  
   if (null !== $fraction && is_numeric($fraction)) {
    $string .= $decimal;
    $words = array();
    foreach (str_split((string) $fraction) as $number) {
     $words[] = $dictionary[$number];
    }
    $string .= implode(' ', $words);
   }
  
   return $string;
  }

echo '<u style="font-size: 12px !important">'.strtoupper(convert_number_to_words($total));
 ?> PHILIPPINE PESOS ONLY </u>
 </p>
    <div class="row">
      <div class="col-md-6 pull-left">
        <div class="row">
        <div class="col-sm-12 col-md-12 invoice-col" style="font-size: 12px !important">
           Delivery Term :<?php echo  $get_pr_head->delivery; ?> <br> 
           Purpose: <br>
          <?php
            if(count($tempPurpose) > 0 && $tempPurpose):
              foreach ($tempPurpose as $key => $value) {
                $tempItemCount = $value["item_count"];
                $_tempPurpose = array_unique($value["purpose"]);
                $_tempSection = array_unique($value["section"]);
                $_tempProject = array_unique($value["project"]);
                $_tempSub = array_unique($value["sub_section"]);
                echo "<strong>Item/s ".implode(",", $tempItemCount)."</strong>";

                foreach ($_tempPurpose as $kk => $vv) {
                  $tempSubx = array(); 
                  $tempSubSection = @unserialize($_tempSub[$kk]);
                  if(is_array($tempSubSection) && count($tempSubSection) > 0){
                    $this->db->from("gccmrs.section");
                    $this->db->where("parent_id !=", 0);
                    $this->db->where_in("id", $tempSubSection);
                    $querySub = $this->db->get();
                    if($querySub->num_rows() > 0){
                      foreach ($querySub->result() as $ii => $xx) {
                        $tempDesc = trim($xx->desc);
                        if(!in_array($tempDesc, $tempSubx)){
                          $tempSubx[] = $tempDesc;
                        }
                      }
                    }
                  }else{
                    if(isset($_tempSub[$kk]) && $_tempSub[$kk]){
                      $tempDescx = trim($_tempSub[$kk]);
                      if(!in_array($tempDescx, $tempSubx)){
                        $tempSubx[] = $tempDescx; 
                      }
                    }
                  }
                  echo " - ".$vv." / ".$_tempSection[$kk];
                  echo "<br>";
                  if($tempSubx && count($tempSubx) > 0){
                    foreach ($tempSubx as $k1 => $v1) {
                      echo "[ ".$v1." ]&nbsp;";
                    }
                    echo "<br>";
                  }
                }
                echo "<br>";
              }
            endif;
          ?>
        </div>
        </div>
      </div>
      <div class="col-md-6 pull-right">
        <div class="row">
         <div class="col-sm-12 col-md-12 invoice-col">
        <table style="width:100%; font-size: 12px !important">
          <!--  SUB TOTAL : PESO  -->
          <?php $sub_total = floatval($total)/floatval(1.12); ?>
          <?php echo '<tr class="test2">'.
            '<td>SUB TOTAL:</td>'.
            '<td align="left">PESO '.number_format($sub_total, 2, '.', ',').'</td>'.'</tr>'; ?>
          <?php echo '<tr class="test2">'.
            '<td>VAT 12.00% (INCLU):  </td>'.
            '<td align="left"><u>PESO '.number_format(floatval($sub_total)*floatval(0.12), 2, '.', ',').'</u></td>'.'</tr>';
         ?>
         <?php echo '<tr class="test2">'.
          '<td>NET AMOUNT: </td>'.
          '<td align="left"><span class="doubleUnderline">PESO '.number_format($total, 2, '.', ',').'</span></td>'.
          '</tr>';
         ?>
       </table>
        </div>
        </div>
      </div>
   </div>
<br>
<br>
  <div class="col-md-3">
    <u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u>
    <br>
      <label class="col-md-1 text-center" style="font-size: 12px !important">Authorized Signature</label>
      </div>
                    </div>
                </div>
