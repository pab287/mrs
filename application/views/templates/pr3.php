<html>
<head>
<title>Outstanding Cylinders by Customer</title>
<style>
table,th {
border-collapse:collapse;
FONT-SIZE: 12px; FONT-FAMILY: Arial,Helvetica;
}
td {
FONT-SIZE: 12px; FONT-FAMILY: Arial,Helvetica; 
TEXT-ALIGN: top;
 /*http://localhost:8080/mmrs/Add_supplier/ajax_send_email_pdf/149*/
/*border-top: 1px solid #333333;
border-bottom: 1px solid #333333;
border-left: 1px solid #333333;
border-right: 1px solid #333333;*/
/*border-style: solid;*/
}
/*
.tg {
  border-collapse: collapse;
  border-spacing: 0;
}
.tg td {
  font-family: Arial, sans-serif;
  font-size: 14px;
  padding: 10px 5px;
  border-style: solid;
  border-width: 1px;
  overflow: hidden;
  word-break: normal;
}
.tg th {
  font-family: Arial, sans-serif;
  font-size: 14px;
  font-weight: normal;
  padding: 10px 5px;
  border-style: solid;
  border-width: 1px;
  overflow: hidden;
  word-break: normal;
}
.tg .tg-yw4l {
  vertical-align: top;
}
*/

/*#table2 td:nth-child(1){
    width: 100%;
}
#table2 td:nth-child(2){
    width: 100%;
}
#table2 td:nth-child(3){
    color: red;
}*/
</style>
<!-- <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" /> -->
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
<?php
echo "<h2><b>Supplier: </b>".$getMrsDet->supplier."<br></h2>";
    // echo   "<b>Request Date: </b>".$getMrsDet->req_date."<br>";
    echo   "<h2><b>Company: </b>".$getMrsDet->company."<br></h2>";

?>
      <!-- <table cellpadding="2" cellspacing="1" width="100%" bgcolor=""> -->
         <table id="table2"  style="width:100%" border="1" cellpadding="2"  >
           
<!-- 
            <tr>
                  <td colspan="8" bgcolor="#dddddd" align="center"><b>Canvassed Price </b> </td>
            </tr> -->

  <col width="10">
  <col width="10">
  <col width="1">
  <col width="1">
  <col width="10">
  <col width="10">
  <col width="10">
  <col width="10">
  <col width="10">
  <col width="1">
  <col width="100">
  <col width="1">

            <tr>
                  <!-- <td bgcolor="#dddddd"><b>MRS#</b></td> -->
                  <td bgcolor="#dddddd" align="center"><b>Stock code</b></td>
                  <td bgcolor="#dddddd" align="center"><b>Item</b></td>
                  <td bgcolor="#dddddd" align="center"><b>UOM</b></td>
                  <td bgcolor="#dddddd" align="center"><b>QTY</b></td>
                  <!-- <td bgcolor="#dddddd" align="center"><b>Supplier</b></td> -->
                  <td colspan="5" bgcolor="#dddddd" align="center"><b>Canvassed Price</b></td>
                  <!-- <td bgcolor="#dddddd" align="center"><b>Supplier 2</b></td>
                  <td bgcolor="#dddddd" align="center"><b>Supplier 3</b></td>
                  <td bgcolor="#dddddd" align="center"><b>Supplier 4</b></td>
                  <td bgcolor="#dddddd" align="center"><b>Supplier 5</b></td> -->
                  <td bgcolor="#dddddd" align="center"><b>Total Amount</b></td>
                  <td bgcolor="#dddddd" align="center"><b>Purpose</b></td>
                  <td bgcolor="#dddddd" align="center"><b>Requested Date</b></td>
            </tr>
           <!--  <tr>
                  <td rowspan="2">31/01/2007</td>
                  <td rowspan="2">UK07200797513</td>
                  <td rowspan="2">R134AL</td>
                  <td rowspan="2">9002</td>
                  <td rowspan="2">UKT07002252</td>
                  <td>job751</td>
                  <td>UKT07000751</td>
                  <td></td>
                  <td>UK Test</td>
                  <td>8</td>
                  <td rowspan="2">110</td>
                  <td rowspan="2">110</td>
            </tr>
            <tr>
                  <td>31/01/2007</td>
                  <td>31/01/2007</td>
                  <td>31/01/2007</td>
                  <td>31/01/2007</td>
                  <td>31/01/2007</td>
            </tr>           -->
            



 <?php foreach ($item_Detail as $key ){ ?> 
<?php $get_purpsoe= $ci->Mrs_m->get_by_mrsno($key->mrsno); ?>
<?php $getmrsbody = $ci->mrsdetails->get_by_id($key->mrsbody_id); ?>
<?php $getMrsAwardedSuppliers= $ci->itemsupplier_m->get_by_id($key->itemsupplier_id); ?>
<tr>
<!-- <td   rowspan="2" ><?php echo $get_purpsoe->mrsnumber; ?></td>   -->   
<td rowspan="2" align="center"><?php echo $key->code; ?></td>
<td rowspan="2" align="center"><?php echo wordwrap($key->item,15,"<br>\n"); ?></td>     
<td rowspan="2" align="center" ><?php echo $getmrsbody->uom; ?></td>
<td rowspan="2" align="center" ><?php echo $key->qty; ?></td>
<?php 
	if($getMrsAwardedSuppliers->s1isawarded=='1'|| $getMrsAwardedSuppliers->s2isawarded=='1'|| $getMrsAwardedSuppliers->s3isawarded=='1'|| $getMrsAwardedSuppliers->s4isawarded=='1'|| $getMrsAwardedSuppliers->s5isawarded=='1'){
		  if($getMrsAwardedSuppliers->s1isawarded=='1'){
		  echo '<td bgcolor="#ff8b80" align="center" >'.wordwrap($getMrsAwardedSuppliers->s1name,15,"<br>\n").'</td>';
			  $get_total += floatval($getMrsAwardedSuppliers->s1amount)*intval($getMrsAwardedSuppliers->s1qty);
		  }
		  if($getMrsAwardedSuppliers->s2isawarded=='1'){
		  echo '<td bgcolor="#ff8b80" align="center">'.wordwrap($getMrsAwardedSuppliers->s2name,15,"<br>\n").'</td>';
			  $get_total += floatval($getMrsAwardedSuppliers->s2amount)*intval($getMrsAwardedSuppliers->s2qty);
		  }
		  if($getMrsAwardedSuppliers->s3isawarded=='1'){
		  echo '<td bgcolor="#ff8b80" align="center">'.wordwrap($getMrsAwardedSuppliers->s3name,15,"<br>\n").'</td>';
			  $get_total += floatval($getMrsAwardedSuppliers->s3amount)*intval($getMrsAwardedSuppliers->s3qty);
		  }
		  if($getMrsAwardedSuppliers->s4isawarded=='1'){
		  echo '<td bgcolor="#ff8b80" align="center">'.wordwrap($getMrsAwardedSuppliers->s4name,15,"<br>\n").'</td>';
			  $get_total += floatval($getMrsAwardedSuppliers->s4amount)*intval($getMrsAwardedSuppliers->s4qty);
		  }
		  if($getMrsAwardedSuppliers->s5isawarded=='1'){
		  echo '<td bgcolor="#ff8b80" align="center">'.wordwrap($getMrsAwardedSuppliers->s5name,15,"<br>\n").'</td>';
			  $get_total += floatval($getMrsAwardedSuppliers->s5amount)*intval($getMrsAwardedSuppliers->s5qty);
		  }
	}
	if($getMrsAwardedSuppliers->s1isawarded!='1'){
	 echo '<td>'.wordwrap($getMrsAwardedSuppliers->s1name,15,"<br>\n").'</td>';
	}
	if($getMrsAwardedSuppliers->s2isawarded!='1'){
	  echo '<td>'.wordwrap($getMrsAwardedSuppliers->s2name,15,"<br>\n").'</td>';
	}
	if($getMrsAwardedSuppliers->s3isawarded!='1'){
	 echo '<td>'.wordwrap($getMrsAwardedSuppliers->s3name,15,"<br>\n").'</td>';
	}
	if($getMrsAwardedSuppliers->s4isawarded!='1'){
	  echo '<td>'.wordwrap($getMrsAwardedSuppliers->s4name,15,"<br>\n").'</td>';
	}
	if($getMrsAwardedSuppliers->s5isawarded!='1'){                                      
	  echo '<td>'.wordwrap($getMrsAwardedSuppliers->s5name,15,"<br>\n").'</td>';
	}                               
?> 
  <!-- http://localhost:8080/mmrs/Add_supplier/ajax_send_email_pdf/8  <td  rowspan="2" ><?php echo floatval($getMrsAwardedSuppliers->s1amount)*floatval($getMrsAwardedSuppliers->s1qty); ?></td> -->
<?php
	if($getMrsAwardedSuppliers->s1isawarded=='1'||$getMrsAwardedSuppliers->s2isawarded=='1'||$getMrsAwardedSuppliers->s3isawarded=='1'||$getMrsAwardedSuppliers->s4isawarded=='1'||$getMrsAwardedSuppliers->s5isawarded=='1'){
		if($getMrsAwardedSuppliers->s1isawarded=='1'){
			echo '<td  rowspan="2"  align="right">&#x20B1;'. number_format(floatval($getMrsAwardedSuppliers->s1amount)*floatval($getMrsAwardedSuppliers->s1qty), 2, '.', ',').'</td>';
		}
		if($getMrsAwardedSuppliers->s2isawarded=='1'){
			echo '<td  rowspan="2"  align="right">&#x20B1;'. number_format(floatval($getMrsAwardedSuppliers->s2amount)*floatval($getMrsAwardedSuppliers->s2qty), 2, '.', ',') .'</td>';
		}
		if($getMrsAwardedSuppliers->s3isawarded=='1'){
			echo '<td  rowspan="2"  align="right">&#x20B1;'. number_format(floatval($getMrsAwardedSuppliers->s3amount)*floatval($getMrsAwardedSuppliers->s3qty), 2, '.', ',') .'</td>';
		}
		if($getMrsAwardedSuppliers->s4isawarded=='1'){
			echo '<td  rowspan="2"  align="right">&#x20B1;'. number_format(floatval($getMrsAwardedSuppliers->s4amount)*floatval($getMrsAwardedSuppliers->s4qty), 2, '.', ',') .'</td>';
		}
		if($getMrsAwardedSuppliers->s5isawarded=='1'){
			echo '<td  rowspan="2"  align="right">&#x20B1;'. number_format(floatval($getMrsAwardedSuppliers->s5amount)*floatval($getMrsAwardedSuppliers->s5qty), 2, '.', ',') .'</td>';
		}   
	}      
?> 
	<td rowspan="2" align="center"><?php echo $get_purpsoe->purpose_reason; ?></td>
	<td rowspan="2" align="center"><?php echo $get_purpsoe->date_requested; ?></td>
</tr>
<tr><?php
	if($getMrsAwardedSuppliers->s1isawarded=='1'||$getMrsAwardedSuppliers->s2isawarded=='1'||$getMrsAwardedSuppliers->s3isawarded=='1'||$getMrsAwardedSuppliers->s4isawarded=='1'||$getMrsAwardedSuppliers->s5isawarded=='1'){
		if($getMrsAwardedSuppliers->s1isawarded=='1'){
			echo '<td bgcolor="#ff8b80" align="right">&#x20B1;'.number_format($getMrsAwardedSuppliers->s1amount, 2, '.', ',').'</font></td>';
		}
		if($getMrsAwardedSuppliers->s2isawarded=='1'){
			echo '<td bgcolor="#ff8b80" align="right">&#x20B1;'.number_format($getMrsAwardedSuppliers->s2amount, 2, '.', ',').'</font></td>';
		}
		if($getMrsAwardedSuppliers->s3isawarded=='1'){
			echo '<td bgcolor="#ff8b80" align="right">   &#x20B1;'.number_format($getMrsAwardedSuppliers->s3amount, 2, '.', ',').'</font></td>';
		}
		if($getMrsAwardedSuppliers->s4isawarded=='1'){
			echo '<td bgcolor="#ff8b80" align="right">&#x20B1;'.number_format($getMrsAwardedSuppliers->s4amount, 2, '.', ',').'</font> </td>';
		}
		if($getMrsAwardedSuppliers->s5isawarded=='1'){
			echo '<td bgcolor="#ff8b80" align="right">&#x20B1;'.number_format($getMrsAwardedSuppliers->s5amount, 2, '.', ',').'</font></td>';
		}
	} 
	if($getMrsAwardedSuppliers->s1isawarded!='1'){
		echo '<td align="right">&#x20B1;'.number_format($getMrsAwardedSuppliers->s1amount, 2, '.', ',').'</font></td>';
	}
	if($getMrsAwardedSuppliers->s2isawarded!='1'){
		echo '<td align="right">'.number_format($getMrsAwardedSuppliers->s2amount, 2, '.', ',').'</font></td>';
	}
	if($getMrsAwardedSuppliers->s3isawarded!='1'){
		echo '<td align="right">&#x20B1;'.number_format($getMrsAwardedSuppliers->s3amount, 2, '.', ',').'</font></td>';
	}
	if($getMrsAwardedSuppliers->s4isawarded!='1'){
		echo '<td align="right">&#x20B1;'.number_format($getMrsAwardedSuppliers->s4amount, 2, '.', ',').'</font> </td>';
	}
	if($getMrsAwardedSuppliers->s5isawarded!='1'){
		echo '<td align="right">&#x20B1;'.number_format($getMrsAwardedSuppliers->s5amount, 2, '.', ',').'</font></td>';
	} ?> 
</tr> 
<?php } ?>
<tr>
	<td bgcolor="#ffffff"></td>
	<td bgcolor="#ffffff"></td>
	<td bgcolor="#ffffff"></td>
	<td bgcolor="#ffffff"></td>
	<td colspan="4" bgcolor="#ffffff"></td>
	<td bgcolor="#ffffff"><b>Grand Total:</b></td>
	<?php echo ' <td bgcolor="#ffffff" align="right"><b>&#x20B1;'.number_format($get_total, 2, '.', ',').'</b></td>'; ?>
	<td bgcolor="#ffffff"></td>
	<td bgcolor="#ffffff"></td>
</tr>
</table>
<div>
<p>The Highlighted boxes show the awarded supplier and the amount subject to your approval.</p>
<p>Please log in to MRS on webportal then click this link <a href="http://portal.gccph.com/mrs/Pr_head/pr_dt?id=<?php echo $pass_id; ?>&status=ForApproved">portal.gccph.com/web/mrs</a> to edit the PR details.</p>    
</div>
---
<br>
<div><p><a href="http://portal.gccph.com/mrs/Mrsdetails_Email/mrs_request_status_offline/Approved/<?php echo $pass_id; ?>">Approve</a>  this PR.</p></div>
<div><p><a href="http://portal.gccph.com/mrs/Mrsdetails_Email/mrs_request_status_offline/Disapprove/<?php echo $pass_id; ?>">Disapprove</a> this PR.</p></div>
<?php /* <div><p><a href="http://devserver1/mrs/Mrsdetails_Email/mrs_request_status_offline/hold/<?php echo $pass_id; ?>">Hold</a> this PR.</p></div> */ ?>
<center><strong>--THIS IS A SYSTEM GENERATED MESSAGE--</strong></center>
</body>
</html>