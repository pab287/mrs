<!DOCTYPE html>
<html lang="en">
<?php
$ci =&get_instance();
$ci->load->model('mrs_detail_m');
$ci->load->model('users_m');
$ci->load->model('mrs_m');
$ci->load->model('canvasedsuppliers_m');
$ci->load->model('suppliers_m');
$ci->load->model('section_m');
$ci->load->model('pr_body_m');
$ci->load->model('itemsupplier_m');
$ci->load->model('pr_head_m');
$ci->load->model('canvassed_m', 'ccc');

$get_pr_head = $ci->pr_head_m->get_by_id($id);  
$get_total = 0;
$directAccess = "e61a999de57725d7ce368a91ed87a7bd";
?>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<meta name="viewport" content="width=device-width; initial-scale=1.0; maximum-scale=1.0;" />
<meta name="viewport" content="width=600,initial-scale = 2.3,user-scalable=no">
<!--[if !mso]><!-- -->
<link href='https://fonts.googleapis.com/css?family=Work+Sans:300,400,500,600,700' rel="stylesheet">
<link href='https://fonts.googleapis.com/css?family=Quicksand:300,400,700' rel="stylesheet">
<!-- <![endif]-->
<title>MRS - Purchase Request</title>
<style>
html { width: 100%; }
body{
	font-family: Arial,Helvetica;
	font-size: 12px;
	width: 100%;
	background-color: #ffffff;
	margin: 0;
	padding: 0;
	-webkit-font-smoothing: antialiased;
	mso-margin-top-alt: 0px;
	mso-margin-bottom-alt: 0px;
	mso-padding-alt: 0px 0px 0px 0px;
}
table tr td, table tr th{ color: #000000 !important; }
table#table-pr_pending, th, td{ font-size: 12px; }
table#table-pr_pending, th { border-collapse:collapse; }
table #table-pr_pending td { text-align: top; }
table#table-pr_pending tbody tr.awarded-row { font-weight: 600; }
/*** table#table-pr_pending tbody tr td{ padding: 5px; } ***/
table#table-pr_pending tbody tr td:first-child{ text-align: left; }
table#table-pr_pending tbody tr td:last-child{ text-align: right; }
td.item_description p { margin: 0px 5px 5px; }
tr.odd-row { background-color: #E7E7E7; }
.custom-container { padding: 10px 5px; }
.custom-container.bottom { padding: 0px 5px; }

/* ----------- responsivity ----------- */
@media only screen and (max-width: 640px) {
	/*------ top header ------ */
	.main-header { font-size: 20px !important; }
	.main-section-header { font-size: 28px !important; }
	.show { display: block !important; }
	.hide { display: none !important; }
	.align-center { text-align: center !important; }
	.no-bg { background: none !important; }
	/*----- main image -------*/
	.main-image img {
		width: 440px !important;
		height: auto !important;
	}
	/* ====== divider ====== */
	.divider img {
		width: 440px !important;
	}
	/*-------- container --------*/
	.container1280 { width: 440px !important; }
	.main-button { width: 220px !important; }
	/*-------- secions ----------*/
	.section-img img {
		width: 320px !important;
		height: auto !important;
	}
	.team-img img {
		width: 100% !important;
		height: auto !important;
	}
}

@media only screen and (max-width: 479px) {
	/*------ top header ------ */
	.main-header { font-size: 18px !important; }
	.main-section-header { font-size: 26px !important; }
	/* ====== divider ====== */
	.divider img { width: 280px !important; }
	/*-------- container --------*/
	.container1280 { width: 280px !important; }
	/*-------- secions ----------*/
	.section-img img {
		width: 280px !important;
		height: auto !important;
	}
}
</style>
</head>
<body>
<table id="table-gcc_mrs" border="0" width="100%" cellpadding="0" cellspacing="0" bgcolor="ffffff">
	<tr>
		<td align="center">
			<table border="0" align="center" width="1280" cellpadding="0" cellspacing="0" class="container1280">

				<tr>
					<td height="25" style="font-size: 25px; line-height: 25px;">&nbsp;</td>
				</tr>
				<tr>
					<td align="center">
						<table border="0" align="center" width="1280" cellpadding="0" cellspacing="0" class="container1280">
							<tr>
								<td align="center" height="70" style="height:70px; font-family: 'Work Sans', Calibri, sans-serif;"><h1>GC&amp;C - MRS</h1><h2 style="margin-top: 15px;">Purchase Request</h2></td>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td height="25" style="font-size: 25px; line-height: 25px;">&nbsp;</td>
				</tr>
			</table>
		</td>
	</tr>
</table>
<table border="0" width="100%" cellpadding="0" cellspacing="0" bgcolor="ffffff">
	<tr>
		<td align="center">
			<table border="0" align="center" width="1280" cellpadding="0" cellspacing="0" class="container1280">
				<thead>
				<tr>
					<th width="120" align="right" style="color: #333333; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; font-weight: 600; mso-line-height-rule: exactly; line-height: 23px; padding-right: 20px; text-align: right;">PR No: </th>
					<td width="1160" align="left" style="color: #333333; font-size: 16px; font-family: 'Work Sans', Calibri, sans-serif; line-height: 24px; font-weight: bold;"><?php echo (isset($getMrsDet->prno) && $getMrsDet->prno)? $getMrsDet->prno: "---"; ?></td>
				</tr>
				<tr>
					<th width="120" align="right" style="color: #333333; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; font-weight: 600; mso-line-height-rule: exactly; line-height: 23px; padding-right: 20px; text-align: right;">Supplier: </th>
					<td width="1160" align="left" style="color: #333333; font-size: 16px; font-family: 'Work Sans', Calibri, sans-serif; line-height: 24px; font-weight: bold;"><?php echo ($getMrsDet->supplier)? $getMrsDet->supplier: "---"; ?></td>
				</tr>
				<tr>
					<th width="120" align="right" style="color: #333333; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; font-weight: 600; mso-line-height-rule: exactly; line-height: 23px; padding-right: 20px; text-align: right;">Company: </th>
					<td width="1160" align="left" style="color: #333333; font-size: 16px; font-family: 'Work Sans', Calibri, sans-serif; line-height: 24px; font-weight: bold;"><?php echo ($getMrsDet->company)? $getMrsDet->company: "---"; ?></td>
				</tr>
				</thead>
			</table>
		</td>
	</tr>
	<tr>
		<td height="25" style="font-size: 25px; line-height: 25px;">&nbsp;</td>
	</tr>
</table>
<table border="0" width="100%" cellpadding="0" cellspacing="0" bgcolor="ffffff">
	<tr>
		<td align="center">
			<!-- table id="table-pr_pending" width="1280" border="1" cellpadding="2" -->
			<table id="table-pr_pending" align="center" width="1280" cellpadding="0" cellspacing="0" border="1" class="container1280">
			<thead>
			<tr>
				  <td bgcolor="#DDDDDD" align="left" style="padding: 5px; text-align: left;"><strong>ITEM DESCRIPTION</strong></td>
				  <td colspan="5" bgcolor="#DDDDDD" align="center" style="padding: 5px; text-align: center;"><strong>CANVASSED PRICE</strong></td>
				  <td width="50" bgcolor="#DDDDDD" align="center" style="padding: 5px; text-align: center;"><strong>QTY</strong></td>
				  <td width="50" bgcolor="#DDDDDD" align="center" style="padding: 5px; text-align: center;"><strong>UOM</strong></td>
				  <td bgcolor="#DDDDDD" align="right" style="padding: 5px; text-align: right;"><strong>TOTAL AMOUNT</strong></td>
			</tr>
			</thead>
			<tbody>
			<?php $tempRows = array(); ?>
			<?php foreach ($item_Detail as $index => $key){
				$_getMrsAwardedSuppliers = $ci->itemsupplier_m->get_by_id($key->itemsupplier_id);
				$_getMrsAwardedSuppliers = (array) $_getMrsAwardedSuppliers;
				$colcount = 0;
				$supplierCount = 0;
				for($i=1; $i<=5; $i++){
					$colname = $_getMrsAwardedSuppliers["s{$i}name"];
					if($colname == ""){
						$colcount++;
					}else{
						$supplierCount++;
					}
				}

				$tempRows["empty_columns"][$index] = $colcount;
				$tempRows["supplier_count"][$index] = $supplierCount;
			}
			?> 
			<?php foreach ($item_Detail as $index => $key){ ?> 
			<?php
				$tempWidth0 = 546;
				$tempWordWrap = 55;
				$tempSupplierCounter = $tempRows["supplier_count"][$index];
				switch ($tempSupplierCounter) {
					case 1:	$tempWidth0 = 546; $tempWordWrap=55; break;
					case 2:	$tempWidth0 = 290; $tempWordWrap=45; break;
					case 3:	$tempWidth0 = 182; $tempWordWrap=35; break;
					case 4:	$tempWidth0 = 162; $tempWordWrap=25; break;
					case 5:	$tempWidth0 = 162; $tempWordWrap=15; break;
					default: $tempWidth0 = 546; break;
				}
				$columnWidth = " width='{$tempWidth0}' ";
			?>
			<?php $get_section = $ci->mrs_m->get_by_mrsno($key->mrsno); ?>
			<?php $get_purpose = $ci->mrs_m->get_by_mrsno($key->mrsno); ?>
			<?php $getmrsbody = $ci->mrsdetails->get_by_id($key->mrsbody_id); ?>
			<?php $getMrsAwardedSuppliers= $ci->itemsupplier_m->get_by_id($key->itemsupplier_id); ?>
			<?php $getSupplierMeta = $ci->ccc->getItemSupplierMeta($key->itemsupplier_id); ?>
			<tr class="<?php echo ($index % 2)? "even-row ":"odd-row"; ?>" style="<?php echo ($index % 2)? "":"background-color: #E7E7E7;"; ?>" bgcolor="<?php echo ($index % 2)? "":"#E7E7E7"; ?>">
			<td class="item_description" rowspan="2" align="left" style="vertical-align: top;">
			<div class="custom-container" style="padding: 10px 5px;">
<<<<<<< HEAD
				<p><strong><?php echo strtoupper($key->code); ?></strong></p>
				<p style="padding-bottom: 5px;"><strong><?php echo strtoupper(wordwrap(html_entity_decode($key->item_description), 15, "\n")); ?></strong></p>
				<p style="padding-top: 5px;">SECTION</p>
				<p><strong><?php echo ($get_section->section)? strtoupper($get_section->section): strtoupper("other section"); ?></strong></p>
=======
				<p><strong>RS <?php echo strtoupper($key->rsno); ?> - <?php echo strtoupper($key->code); ?></strong></p>
				<?php 
					$item_description = "";
					if($key->item_description){
						$item_description = preg_replace("/[^a-zA-Z0-9\s]/", "", $key->item_description);
					}
				?>

				<p style="padding-bottom: 5px;"><strong><?php echo strtoupper(wordwrap(htmlentities($item_description), $tempWordWrap, "\n")); ?></strong></p>
				<p style="padding-top: 5px;">PROJECT</p>
				<p><strong><?php echo ($get_section->section)? strtoupper($get_section->section): strtoupper("others"); ?></strong></p>
>>>>>>> dbfed16f7d3ace753e464cc81519f03952c978e6
				<p style="padding-top: 5px;">PURPOSE</p>
				<?php if(strtolower($get_purpose->purpose) !== "others"): ?>
				<p><strong><?php echo ($get_purpose->purpose)? strtoupper($get_purpose->purpose): ""; ?></strong></p>
<<<<<<< HEAD
				<p><strong><?php echo ($get_purpose->purpose_reason)? strtoupper(html_entity_decode($get_purpose->purpose_reason)): ""; ?></strong></p>
=======
				<?php endif; ?>
				<?php 
					$purpose_reason = "";
					if($get_purpose->purpose_reason){
						$purpose_reason = preg_replace("/[^a-zA-Z0-9\s]/", "", $get_purpose->purpose_reason);
					}
				?>
				<p><strong><?php echo ($purpose_reason)? strtoupper($purpose_reason): ""; ?></strong></p>
>>>>>>> dbfed16f7d3ace753e464cc81519f03952c978e6
			</div>
			</td> 
			<?php 
				if($getMrsAwardedSuppliers->s1isawarded=='1'|| $getMrsAwardedSuppliers->s2isawarded=='1'|| $getMrsAwardedSuppliers->s3isawarded=='1'|| $getMrsAwardedSuppliers->s4isawarded=='1'|| $getMrsAwardedSuppliers->s5isawarded=='1'){
					  if($getMrsAwardedSuppliers->s1isawarded=='1'){
					  echo '<td '.$columnWidth.' bgcolor="#ff8b80" align="center"><div class="custom-container" style="padding: 10px 5px;">'.wordwrap($getMrsAwardedSuppliers->s1name, $tempWordWrap,"<br>\n").'</div></td>';
						  $get_total += floatval($getMrsAwardedSuppliers->s1amount)*intval($getMrsAwardedSuppliers->s1qty);
					  }
					  if($getMrsAwardedSuppliers->s2isawarded=='1'){
					  echo '<td '.$columnWidth.' bgcolor="#ff8b80" align="center"><div class="custom-container" style="padding: 10px 5px;">'.wordwrap($getMrsAwardedSuppliers->s2name, $tempWordWrap,"<br>\n").'</div></td>';
						  $get_total += floatval($getMrsAwardedSuppliers->s2amount)*intval($getMrsAwardedSuppliers->s2qty);
					  }
					  if($getMrsAwardedSuppliers->s3isawarded=='1'){
					  echo '<td '.$columnWidth.' bgcolor="#ff8b80" align="center"><div class="custom-container" style="padding: 10px 5px;">'.wordwrap($getMrsAwardedSuppliers->s3name, $tempWordWrap,"<br>\n").'</div></td>';
						  $get_total += floatval($getMrsAwardedSuppliers->s3amount)*intval($getMrsAwardedSuppliers->s3qty);
					  }
					  if($getMrsAwardedSuppliers->s4isawarded=='1'){
					  echo '<td '.$columnWidth.' bgcolor="#ff8b80" align="center"><div class="custom-container" style="padding: 10px 5px;">'.wordwrap($getMrsAwardedSuppliers->s4name, $tempWordWrap,"<br>\n").'</div></td>';
						  $get_total += floatval($getMrsAwardedSuppliers->s4amount)*intval($getMrsAwardedSuppliers->s4qty);
					  }
					  if($getMrsAwardedSuppliers->s5isawarded=='1'){
					  echo '<td '.$columnWidth.' bgcolor="#ff8b80" align="center"><div class="custom-container" style="padding: 10px 5px;">'.wordwrap($getMrsAwardedSuppliers->s5name, $tempWordWrap,"<br>\n").'</div></td>';
						  $get_total += floatval($getMrsAwardedSuppliers->s5amount)*intval($getMrsAwardedSuppliers->s5qty);
					  }
				}
				if($getMrsAwardedSuppliers->s1isawarded!='1'){
					if($getMrsAwardedSuppliers->s1name){
						echo '<td '.$columnWidth.' align="center"><div class="custom-container" style="padding: 10px 5px;">'.wordwrap($getMrsAwardedSuppliers->s1name, $tempWordWrap,"<br>\n").'</div></td>';
					}else{
						echo '<td bgcolor="#808080">&nbsp;</td>';
					}
				}
				if($getMrsAwardedSuppliers->s2isawarded!='1'){
					if($getMrsAwardedSuppliers->s2name){
						echo '<td '.$columnWidth.' align="center"><div class="custom-container" style="padding: 10px 5px;">'.wordwrap($getMrsAwardedSuppliers->s2name, $tempWordWrap,"<br>\n").'</div></td>';
					}else{
						echo '<td bgcolor="#808080">&nbsp;</td>';
					}
				}
				if($getMrsAwardedSuppliers->s3isawarded!='1'){
					if($getMrsAwardedSuppliers->s3name){
						echo '<td '.$columnWidth.' align="center"><div class="custom-container" style="padding: 10px 5px;">'.wordwrap($getMrsAwardedSuppliers->s3name, $tempWordWrap,"<br>\n").'</div></td>';
					}else{
						echo '<td bgcolor="#808080">&nbsp;</td>';
					}
				}
				if($getMrsAwardedSuppliers->s4isawarded!='1'){
					if($getMrsAwardedSuppliers->s4name){
						echo '<td '.$columnWidth.' align="center"><div class="custom-container" style="padding: 10px 5px;">'.wordwrap($getMrsAwardedSuppliers->s4name, $tempWordWrap,"<br>\n").'</div></td>';
					}else{
						echo '<td bgcolor="#808080">&nbsp;</td>';
					}
				}
				if($getMrsAwardedSuppliers->s5isawarded!='1'){                                      
					if($getMrsAwardedSuppliers->s5name){
						echo '<td '.$columnWidth.' align="center"><div class="custom-container" style="padding: 10px 5px;">'.wordwrap($getMrsAwardedSuppliers->s5name, $tempWordWrap,"<br>\n").'</div></td>';
					}else{
						echo '<td bgcolor="#808080">&nbsp;</td>';
					}
				}                               
			?>
			<td width="50" rowspan="2" align="center" style="text-align: center; padding: 5px;"><?php echo ($key->qty)? $key->qty: "0"; ?></td>
			<td width="50" rowspan="2" align="center" style="text-align: center; padding: 5px;"><?php echo (isset($key->item_unit) && $key->item_unit)? $key->item_unit: "---"; ?></td>
			<?php
				if($getMrsAwardedSuppliers->s1isawarded=='1'||$getMrsAwardedSuppliers->s2isawarded=='1'||$getMrsAwardedSuppliers->s3isawarded=='1'||$getMrsAwardedSuppliers->s4isawarded=='1'||$getMrsAwardedSuppliers->s5isawarded=='1'){
					if($getMrsAwardedSuppliers->s1isawarded=='1'){
						$cxc = ($getMrsAwardedSuppliers->s1currency)? $getMrsAwardedSuppliers->s1currency: "php";
						$s1currency = $ci->ccc->customCurrencies($cxc, false);
						$ns1currency = ($s1currency)? $s1currency: "&#x20B1;";
						$get_currency = $ns1currency;
						
						echo '<td width="182" rowspan="2" align="right" style="text-align: right; padding: 5px;">'.$ns1currency.''. number_format(floatval($getMrsAwardedSuppliers->s1amount)*floatval($getMrsAwardedSuppliers->s1qty), 2, '.', ',').'</td>';
					}
					if($getMrsAwardedSuppliers->s2isawarded=='1'){
						$cxc = ($getMrsAwardedSuppliers->s2currency)? $getMrsAwardedSuppliers->s2currency: "php";
						$s2currency = $ci->ccc->customCurrencies($cxc, false);
						$ns2currency = ($s2currency)? $s2currency: "&#x20B1;";
						$get_currency = $ns2currency;
						
						echo '<td width="182" rowspan="2" align="right" style="text-align: right; padding: 5px;">'.$ns2currency.''. number_format(floatval($getMrsAwardedSuppliers->s2amount)*floatval($getMrsAwardedSuppliers->s2qty), 2, '.', ',') .'</td>';
					}
					if($getMrsAwardedSuppliers->s3isawarded=='1'){
						$cxc = ($getMrsAwardedSuppliers->s3currency)? $getMrsAwardedSuppliers->s3currency: "php";
						$s3currency = $ci->ccc->customCurrencies($cxc, false);
						$ns3currency = ($s3currency)? $s3currency: "&#x20B1;";
						$get_currency = $ns3currency;
						
						echo '<td width="182" rowspan="2" align="right" style="text-align: right; padding: 5px;">'.$ns3currency.''. number_format(floatval($getMrsAwardedSuppliers->s3amount)*floatval($getMrsAwardedSuppliers->s3qty), 2, '.', ',') .'</td>';
					}
					if($getMrsAwardedSuppliers->s4isawarded=='1'){
						$cxc = ($getMrsAwardedSuppliers->s4currency)? $getMrsAwardedSuppliers->s4currency: "php";
						$s4currency = $ci->ccc->customCurrencies($cxc, false);
						$ns4currency = ($s4currency)? $s4currency: "&#x20B1;";
						$get_currency = $ns4currency;
						
						echo '<td width="182" rowspan="2" align="right" style="text-align: right; padding: 5px;">'.$ns4currency.''. number_format(floatval($getMrsAwardedSuppliers->s4amount)*floatval($getMrsAwardedSuppliers->s4qty), 2, '.', ',') .'</td>';
					}
					if($getMrsAwardedSuppliers->s5isawarded=='1'){
						$cxc = ($getMrsAwardedSuppliers->s5currency)? $getMrsAwardedSuppliers->s5currency: "php";
						$s5currency = $ci->ccc->customCurrencies($cxc, false);
						$ns5currency = ($s5currency)? $s5currency: "&#x20B1;";
						$get_currency = $ns5currency;
						
						echo '<td width="182" rowspan="2" align="right" style="text-align: right; padding: 5px;">'.$ns5currency.''. number_format(floatval($getMrsAwardedSuppliers->s5amount)*floatval($getMrsAwardedSuppliers->s5qty), 2, '.', ',') .'</td>';
					}   
				}      
			?> 
			</tr>
			<tr class="<?php echo ($index % 2)? "even-row ":"odd-row"; ?>" style="<?php echo ($index % 2)? "":"background-color: #E7E7E7;"; ?>" bgcolor="<?php echo ($index % 2)? "":"#E7E7E7"; ?>">
			<?php
				if($getMrsAwardedSuppliers->s1isawarded=='1'||$getMrsAwardedSuppliers->s2isawarded=='1'||$getMrsAwardedSuppliers->s3isawarded=='1'||$getMrsAwardedSuppliers->s4isawarded=='1'||$getMrsAwardedSuppliers->s5isawarded=='1'){
					if($getMrsAwardedSuppliers->s1isawarded=='1'){
						$sAmount = number_format($getMrsAwardedSuppliers->s1amount, 2, '.', ',');
						
						$html = "";
						$html .= "<td width='100' bgcolor='#ff8b80' align='right' style='vertical-align: top;'>";
						/*** $html .= "<p align='right' style='text-align: right; padding: 5px; margin: 0px;'>&#x20B1; {$sAmount}</p>"; ***/
						$_brands = (isset($getSupplierMeta['s1brand']) && $getSupplierMeta['s1brand'])? $getSupplierMeta['s1brand']: array();
						$_amounts = (isset($getSupplierMeta['s1amount']) && $getSupplierMeta['s1amount'])? $getSupplierMeta['s1amount']: array();
						$_currencies = (isset($getSupplierMeta['s1currency']) && $getSupplierMeta['s1currency'])? $getSupplierMeta['s1currency']: array();
						
						if($_brands && $_amounts):
							/*** $html .= "<p align='left' style='text-align: left; font-weight: 600; padding: 5px; margin: 0px;'>Brands</p>"; ***/
							$html .= "<table id='brands' style='width: 100%'><tbody>";
							$awardedBrand = (isset($getSupplierMeta['s1selected_brand']) && $getSupplierMeta['s1selected_brand'])? $getSupplierMeta['s1selected_brand']: array();
							if($awardedBrand){
								$_awarded = $awardedBrand["awarded"];
								$_list = $awardedBrand["list"];
								if($_awarded){
									$curr = (isset($_awarded["currency"]) && $_awarded["currency"])? $_awarded["currency"]: "php";
									$nscurrency = $ci->ccc->customCurrencies($curr, false);
									$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
									
									$html .= "<!--[if mso]>";
									$html .= "<tr class='awarded-row'><td style='padding: 5px; background-color: #F0C1BD;'>";
									if(isset($_awarded['brand']) && $_awarded['brand']):
									$html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$_awarded['brand']}</p>";
									endif;
									$html .= "<p style='text-align: right; margin:0px;'>{$_nscurrency}{$_awarded['amount']}</p>";
									$html .= "</td></tr>";
									$html .= "<![endif]-->";
									$html .= "<!--[if !mso]><!---->";
									$html .= "<tr class='awarded-row'><td style='padding: 5px; background-color: #F0C1BD;'>";
									if(isset($_awarded['brand']) && $_awarded['brand']):
									$html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$_awarded['brand']}</p>";
									endif;
									$html .= "<p style='text-align: right; margin:0px;'>{$_nscurrency}{$_awarded['amount']}</p>";
									$html .= "</td></tr>";
									$html .= "<!-- <![endif]-->";
								}
								if($_list){
									foreach($_list["brand"] as $ii => $vv){
										$vBrand = ($vv)? $vv: "";
										if(count($_list["brand"]) > 0){ $vBrand = ($vv)? $vv: "No Brand"; }
										$vAmount = (isset($_list['amount'][$ii]) && $_list['amount'][$ii])? $_list['amount'][$ii]: "0.00";
										
										$curr = (isset($_list["currency"][$ii]) && $_list["currency"][$ii])? $_list["currency"][$ii]: "php";
										$nscurrency = $ci->ccc->customCurrencies($curr, false);
										$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
										
										$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
										if($vBrand): $html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$vBrand}</p>"; endif;
										$html .= "<p style='text-align: right; padding:5px 0px !important; margin: 0px;'>{$_nscurrency}{$vAmount}</p>";
										$html .= "</div></td></tr>";
									}
								}
							}else{
								foreach($_brands as $ii => $vv){
									$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
									$vBrand = ($vv)? $vv: "";
									if(count($_brands) > 1){ $vBrand = ($vv)? $vv: "No Brand"; }
									$vAmount = (isset($_amounts[$ii]) && $_amounts[$ii])? $_amounts[$ii]: "0.00";
									
									$curr = (isset($_currencies[$ii]) && $_currencies[$ii])? $_currencies[$ii]: "php";
									$nscurrency = $ci->ccc->customCurrencies($curr, false);
									$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
									
									$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
									if($vBrand): $html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$vBrand}</p>"; endif;
									$html .= "<p style='text-align: right; padding:5px 0px !important; margin: 0px;'>{$_nscurrency}{$vAmount}</p>";
									$html .= "</div></td></tr>";
								}
							}
							
							$html .= "</tbody></table>";
						endif;
						if($getMrsAwardedSuppliers->s1comment !== ""){
							$s1Comment = strtoupper($getMrsAwardedSuppliers->s1comment);
							$html .= "<div style='margin: 2.5px; text-align: left'>";
							$html .= "<p style='margin: 0; padding: 0; line-height: 16px;'><small><i>{$s1Comment}</i></small></p></div>";
						}
						$html .= "</td>";
						
						echo $html;
					}
					if($getMrsAwardedSuppliers->s2isawarded=='1'){
						$sAmount = number_format($getMrsAwardedSuppliers->s2amount, 2, '.', ',');
						
						$html = "";
						$html .= "<td width='100' bgcolor='#ff8b80' align='right' style='vertical-align: top;'>";
						/*** $html .= "<p align='right' style='text-align: right; padding: 5px; margin: 0px;'>&#x20B1; {$sAmount}</p>"; ***/
						$_brands = (isset($getSupplierMeta['s2brand']) && $getSupplierMeta['s2brand'])? $getSupplierMeta['s2brand']: array();
						$_amounts = (isset($getSupplierMeta['s2amount']) && $getSupplierMeta['s2amount'])? $getSupplierMeta['s2amount']: array();
						$_currencies = (isset($getSupplierMeta['s2currency']) && $getSupplierMeta['s2currency'])? $getSupplierMeta['s2currency']: array();
						
						if($_brands && $_amounts){
							/*** $html .= "<p align='left' style='text-align: left; font-weight: 600; padding: 5px; margin: 0px;'>Brands</p>"; ***/
							$html .= "<table id='brands' style='width: 100%'><tbody>";
							$awardedBrand = (isset($getSupplierMeta['s2selected_brand']) && $getSupplierMeta['s2selected_brand'])? $getSupplierMeta['s2selected_brand']: array();
							if($awardedBrand){
								$_awarded = $awardedBrand["awarded"];
								$_list = $awardedBrand["list"];
								if($_awarded){
									$curr = (isset($_awarded["currency"]) && $_awarded["currency"])? $_awarded["currency"]: "php";
									$nscurrency = $ci->ccc->customCurrencies($curr, false);
									$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
									
									$html .= "<!--[if mso]>";
									$html .= "<tr class='awarded-row'><td style='padding: 5px; background-color: #F0C1BD;'>";
									if(isset($_awarded['brand']) && $_awarded['brand']):
									$html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$_awarded['brand']}</p>";
									endif;
									$html .= "<p style='text-align: right; margin:0px;'>{$_nscurrency}{$_awarded['amount']}</p>";
									$html .= "</td></tr>";
									$html .= "<![endif]-->";
									$html .= "<!--[if !mso]><!---->";
									$html .= "<tr class='awarded-row'><td style='padding: 5px; background-color: #F0C1BD;'>";
									if(isset($_awarded['brand']) && $_awarded['brand']):
									$html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$_awarded['brand']}</p>";
									endif;
									$html .= "<p style='text-align: right; margin:0px;'>{$_nscurrency}{$_awarded['amount']}</p>";
									$html .= "</td></tr>";
									$html .= "<!-- <![endif]-->";
								}
								if($_list){
									foreach($_list["brand"] as $ii => $vv){
										$vBrand = ($vv)? $vv: "";
										if(count($_list["brand"]) > 0){ $vBrand = ($vv)? $vv: "No Brand"; }
										$vAmount = (isset($_list['amount'][$ii]) && $_list['amount'][$ii])? $_list['amount'][$ii]: "0.00";
										
										$curr = (isset($_list["currency"][$ii]) && $_list["currency"][$ii])? $_list["currency"][$ii]: "php";
										$nscurrency = $ci->ccc->customCurrencies($curr, false);
										$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
										
										$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
										if($vBrand): $html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$vBrand}</p>"; endif;
										$html .= "<p style='text-align: right; padding:5px 0px !important; margin: 0px;'>{$_nscurrency}{$vAmount}</p>";
										$html .= "</div></td></tr>";
									}
								}
							}else{
								foreach($_brands as $ii => $vv){
									$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
									$vBrand = ($vv)? $vv: "";
									if(count($_brands) > 1){ $vBrand = ($vv)? $vv: "No Brand"; }
									$vAmount = (isset($_amounts[$ii]) && $_amounts[$ii])? $_amounts[$ii]: "0.00";
									
									$curr = (isset($_currencies[$ii]) && $_currencies[$ii])? $_currencies[$ii]: "php";
									$nscurrency = $ci->ccc->customCurrencies($curr, false);
									$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
									
									$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
									if($vBrand): $html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$vBrand}</p>"; endif;
									$html .= "<p style='text-align: right; padding:5px 0px !important; margin: 0px;'>{$_nscurrency}{$vAmount}</p>";
									$html .= "</div></td></tr>";
								}
							}
							
							$html .= "</tbody></table>";
						}

						if($getMrsAwardedSuppliers->s2comment !== ""){
							$s2Comment = strtoupper($getMrsAwardedSuppliers->s2comment);
							$html .= "<div style='margin: 2.5px; text-align: left'>";
							$html .= "<p style='margin: 0; padding: 0; line-height: 16px;'><small><i>{$s2Comment}</i></small></p></div>";
						}

						$html .= "</td>";
						
						echo $html;
					}
					if($getMrsAwardedSuppliers->s3isawarded=='1'){
						$sAmount = number_format($getMrsAwardedSuppliers->s3amount, 2, '.', ',');
						
						$html = "";
						$html .= "<td width='100' bgcolor='#ff8b80' align='right' style='vertical-align: top;'>";
						/*** $html .= "<p align='right' style='text-align: right; padding: 5px; margin: 0px;'>&#x20B1; {$sAmount}</p>"; ***/
						$_brands = (isset($getSupplierMeta['s3brand']) && $getSupplierMeta['s3brand'])? $getSupplierMeta['s3brand']: array();
						$_amounts = (isset($getSupplierMeta['s3amount']) && $getSupplierMeta['s3amount'])? $getSupplierMeta['s3amount']: array();
						$_currencies = (isset($getSupplierMeta['s3currency']) && $getSupplierMeta['s3currency'])? $getSupplierMeta['s3currency']: array();
						
						if($_brands && $_amounts){
							/*** $html .= "<p align='left' style='text-align: left; font-weight: 600; padding: 5px; margin: 0px;'>Brands</p>"; ***/
							$html .= "<table id='brands' style='width: 100%'><tbody>";
							$awardedBrand = (isset($getSupplierMeta['s3selected_brand']) && $getSupplierMeta['s3selected_brand'])? $getSupplierMeta['s3selected_brand']: array();
							if($awardedBrand){
								$_awarded = $awardedBrand["awarded"];
								$_list = $awardedBrand["list"];
								if($_awarded){
									$curr = (isset($_awarded["currency"]) && $_awarded["currency"])? $_awarded["currency"]: "php";
									$nscurrency = $ci->ccc->customCurrencies($curr, false);
									$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
									
									$html .= "<!--[if mso]>";
									$html .= "<tr class='awarded-row'><td style='padding: 5px; background-color: #F0C1BD;'>";
									if(isset($_awarded['brand']) && $_awarded['brand']):
									$html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$_awarded['brand']}</p>";
									endif;
									$html .= "<p style='text-align: right; margin:0px;'>{$_nscurrency}{$_awarded['amount']}</p>";
									$html .= "</td></tr>";
									$html .= "<![endif]-->";
									$html .= "<!--[if !mso]><!---->";
									$html .= "<tr class='awarded-row'><td style='padding: 5px; background-color: #F0C1BD;'>";
									if(isset($_awarded['brand']) && $_awarded['brand']):
									$html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$_awarded['brand']}</p>";
									endif;
									$html .= "<p style='text-align: right; margin:0px;'>{$_nscurrency}{$_awarded['amount']}</p>";
									$html .= "</td></tr>";
									$html .= "<!-- <![endif]-->";
								}
								if($_list){
									foreach($_list["brand"] as $ii => $vv){
										$vBrand = ($vv)? $vv: "";
										if(count($_list["brand"]) > 0){ $vBrand = ($vv)? $vv: "No Brand"; }
										$vAmount = (isset($_list['amount'][$ii]) && $_list['amount'][$ii])? $_list['amount'][$ii]: "0.00";
										
										$curr = (isset($_list["currency"][$ii]) && $_list["currency"][$ii])? $_list["currency"][$ii]: "php";
										$nscurrency = $ci->ccc->customCurrencies($curr, false);
										$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
										
										$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
										if($vBrand): $html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$vBrand}</p>"; endif;
										$html .= "<p style='text-align: right; padding:5px 0px !important; margin: 0px;'>{$_nscurrency}{$vAmount}</p>";
										$html .= "</div></td></tr>";
									}
								}
							}else{
								foreach($_brands as $ii => $vv){
									$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
									$vBrand = ($vv)? $vv: "";
									if(count($_brands) > 1){ $vBrand = ($vv)? $vv: "No Brand"; }
									$vAmount = (isset($_amounts[$ii]) && $_amounts[$ii])? $_amounts[$ii]: "0.00";
									
									$curr = (isset($_currencies[$ii]) && $_currencies[$ii])? $_currencies[$ii]: "php";
									$nscurrency = $ci->ccc->customCurrencies($curr, false);
									$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
									
									$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
									if($vBrand): $html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$vBrand}</p>"; endif;
									$html .= "<p style='text-align: right; padding:5px 0px !important; margin: 0px;'>{$_nscurrency}{$vAmount}</p>";
									$html .= "</div></td></tr>";
								}
							}
							
							if($getMrsAwardedSuppliers->s3comment !== ""){
								$s3Comment = strtoupper($getMrsAwardedSuppliers->s3comment);
								$html .= "<div style='margin: 2.5px; text-align: left'>";
								$html .= "<p style='margin: 0; padding: 0; line-height: 16px;'><small><i>{$s3Comment}</i></small></p></div>";
							}

							$html .= "</tbody></table>";
						}
						$html .= "</td>";
						
						echo $html;
					}
					if($getMrsAwardedSuppliers->s4isawarded=='1'){
						$sAmount = number_format($getMrsAwardedSuppliers->s4amount, 2, '.', ',');
						
						$html = "";
						$html .= "<td width='100' bgcolor='#ff8b80' align='right' style='vertical-align: top;'>";
						/*** $html .= "<p align='right' style='text-align: right; padding: 5px; margin: 0px;'>&#x20B1; {$sAmount}</p>"; ***/
						$_brands = (isset($getSupplierMeta['s4brand']) && $getSupplierMeta['s4brand'])? $getSupplierMeta['s4brand']: array();
						$_amounts = (isset($getSupplierMeta['s4amount']) && $getSupplierMeta['s4amount'])? $getSupplierMeta['s4amount']: array();
						$_currencies = (isset($getSupplierMeta['s4currency']) && $getSupplierMeta['s4currency'])? $getSupplierMeta['s4currency']: array();
						
						if($_brands && $_amounts){
							/*** $html .= "<p align='left' style='text-align: left; font-weight: 600; padding: 5px; margin: 0px;'>Brands</p>"; ***/
							$html .= "<table id='brands' style='width: 100%'><tbody>";
							$awardedBrand = (isset($getSupplierMeta['s4selected_brand']) && $getSupplierMeta['s4selected_brand'])? $getSupplierMeta['s4selected_brand']: array();
							if($awardedBrand){
								$_awarded = $awardedBrand["awarded"];
								$_list = $awardedBrand["list"];
								if($_awarded){
									$curr = (isset($_awarded["currency"]) && $_awarded["currency"])? $_awarded["currency"]: "php";
									$nscurrency = $ci->ccc->customCurrencies($curr, false);
									$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
									
									$html .= "<!--[if mso]>";
									$html .= "<tr class='awarded-row'><td style='padding: 5px; background-color: #F0C1BD;'>";
									if(isset($_awarded['brand']) && $_awarded['brand']):
									$html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$_awarded['brand']}</p>";
									endif;
									$html .= "<p style='text-align: right; margin:0px;'>{$_nscurrency}{$_awarded['amount']}</p>";
									$html .= "</td></tr>";
									$html .= "<![endif]-->";
									$html .= "<!--[if !mso]><!---->";
									$html .= "<tr class='awarded-row'><td style='padding: 5px; background-color: #F0C1BD;'>";
									if(isset($_awarded['brand']) && $_awarded['brand']):
									$html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$_awarded['brand']}</p>";
									endif;
									$html .= "<p style='text-align: right; margin:0px;'>{$_nscurrency}{$_awarded['amount']}</p>";
									$html .= "</td></tr>";
									$html .= "<!-- <![endif]-->";
								}
								if($_list){
									foreach($_list["brand"] as $ii => $vv){
										$vBrand = ($vv)? $vv: "";
										if(count($_list["brand"]) > 0){ $vBrand = ($vv)? $vv: "No Brand"; }
										$vAmount = (isset($_list['amount'][$ii]) && $_list['amount'][$ii])? $_list['amount'][$ii]: "0.00";
										
										$curr = (isset($_list["currency"][$ii]) && $_list["currency"][$ii])? $_list["currency"][$ii]: "php";
										$nscurrency = $ci->ccc->customCurrencies($curr, false);
										$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
										
										$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
										if($vBrand): $html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$vBrand}</p>"; endif;
										$html .= "<p style='text-align: right; padding:5px 0px !important; margin: 0px;'>{$_nscurrency}{$vAmount}</p>";
										$html .= "</div></td></tr>";
									}
								}
							}else{
								foreach($_brands as $ii => $vv){
									$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
									$vBrand = ($vv)? $vv: "";
									if(count($_brands) > 1){ $vBrand = ($vv)? $vv: "No Brand"; }
									$vAmount = (isset($_amounts[$ii]) && $_amounts[$ii])? $_amounts[$ii]: "0.00";
									
									$curr = (isset($_currencies[$ii]) && $_currencies[$ii])? $_currencies[$ii]: "php";
									$nscurrency = $ci->ccc->customCurrencies($curr, false);
									$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
									
									$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
									if($vBrand): $html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$vBrand}</p>"; endif;
									$html .= "<p style='text-align: right; padding:5px 0px !important; margin: 0px;'>{$_nscurrency}{$vAmount}</p>";
									$html .= "</div></td></tr>";
								}
							}
							
							$html .= "</tbody></table>";
						}

						if($getMrsAwardedSuppliers->s4comment !== ""){
							$s4Comment = strtoupper($getMrsAwardedSuppliers->s4comment);
							$html .= "<div style='margin: 2.5px; text-align: left'>";
							$html .= "<p style='margin: 0; padding: 0; line-height: 16px;'><small><i>{$s4Comment}</i></small></p></div>";
						}

						$html .= "</td>";
						
						echo $html;
					}
					if($getMrsAwardedSuppliers->s5isawarded=='1'){
						$sAmount = number_format($getMrsAwardedSuppliers->s5amount, 2, '.', ',');
						
						$html = "";
						$html .= "<td width='100' bgcolor='#ff8b80' align='right' style='vertical-align: top;'>";
						/*** $html .= "<p align='right' style='text-align: right; padding: 5px; margin: 0px;'>&#x20B1; {$sAmount}</p>"; ***/
						$_brands = (isset($getSupplierMeta['s5brand']) && $getSupplierMeta['s5brand'])? $getSupplierMeta['s5brand']: array();
						$_amounts = (isset($getSupplierMeta['s5amount']) && $getSupplierMeta['s5amount'])? $getSupplierMeta['s5amount']: array();
						$_currencies = (isset($getSupplierMeta['s5currency']) && $getSupplierMeta['s5currency'])? $getSupplierMeta['s5currency']: array();
						
						if($_brands && $_amounts){
							/*** $html .= "<p align='left' style='text-align: left; font-weight: 600; padding: 5px; margin: 0px;'>Brands</p>"; ***/
							$html .= "<table id='brands' style='width: 100%'><tbody>";
							$awardedBrand = (isset($getSupplierMeta['s5selected_brand']) && $getSupplierMeta['s5selected_brand'])? $getSupplierMeta['s5selected_brand']: array();
							if($awardedBrand){
								$_awarded = $awardedBrand["awarded"];
								$_list = $awardedBrand["list"];
								if($_awarded){
									$curr = (isset($_awarded["currency"]) && $_awarded["currency"])? $_awarded["currency"]: "php";
									$nscurrency = $ci->ccc->customCurrencies($curr, false);
									$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
									
									$html .= "<!--[if mso]>";
									$html .= "<tr class='awarded-row'><td style='padding: 5px; background-color: #F0C1BD;'>";
									if(isset($_awarded['brand']) && $_awarded['brand']):
									$html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$_awarded['brand']}</p>";
									endif;
									$html .= "<p style='text-align: right; margin:0px;'>{$_nscurrency}{$_awarded['amount']}</p>";
									$html .= "</td></tr>";
									$html .= "<![endif]-->";
									$html .= "<!--[if !mso]><!---->";
									$html .= "<tr class='awarded-row'><td style='padding: 5px; background-color: #F0C1BD;'>";
									if(isset($_awarded['brand']) && $_awarded['brand']):
									$html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$_awarded['brand']}</p>";
									endif;
									$html .= "<p style='text-align: right; margin:0px;'>{$_nscurrency}{$_awarded['amount']}</p>";
									$html .= "</td></tr>";
									$html .= "<!-- <![endif]-->";
								}
								if($_list){
									foreach($_list["brand"] as $ii => $vv){
										$vBrand = ($vv)? $vv: "";
										if(count($_list["brand"]) > 0){ $vBrand = ($vv)? $vv: "No Brand"; }
										$vAmount = (isset($_list['amount'][$ii]) && $_list['amount'][$ii])? $_list['amount'][$ii]: "0.00";
										
										$curr = (isset($_list["currency"][$ii]) && $_list["currency"][$ii])? $_list["currency"][$ii]: "php";
										$nscurrency = $ci->ccc->customCurrencies($curr, false);
										$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
										
										$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
										if($vBrand): $html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$vBrand}</p>"; endif;
										$html .= "<p style='text-align: right; padding:5px 0px !important; margin: 0px;'>{$_nscurrency}{$vAmount}</p>";
										$html .= "</div></td></tr>";
									}
								}
							}else{
								foreach($_brands as $ii => $vv){
									$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
									$vBrand = ($vv)? $vv: "";
									if(count($_brands) > 1){ $vBrand = ($vv)? $vv: "No Brand"; }
									$vAmount = (isset($_amounts[$ii]) && $_amounts[$ii])? $_amounts[$ii]: "0.00";
									
									$curr = (isset($_currencies[$ii]) && $_currencies[$ii])? $_currencies[$ii]: "php";
									$nscurrency = $ci->ccc->customCurrencies($curr, false);
									$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
									
									$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
									if($vBrand): $html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$vBrand}</p>"; endif;
									$html .= "<p style='text-align: right; padding:5px 0px !important; margin: 0px;'>{$_nscurrency}{$vAmount}</p>";
									$html .= "</div></td></tr>";
								}
							}
							
							$html .= "</tbody></table>";
						}

						if($getMrsAwardedSuppliers->s5comment !== ""){
							$s5Comment = strtoupper($getMrsAwardedSuppliers->s5comment);
							$html .= "<div style='margin: 2.5px; text-align: left'>";
							$html .= "<p style='margin: 0; padding: 0; line-height: 16px;'><small><i>{$s5Comment}</i></small></p></div>";
						}

						$html .= "</td>";
						
						echo $html;
					}
				} 
				if($getMrsAwardedSuppliers->s1isawarded!='1'){
					$sAmount = number_format($getMrsAwardedSuppliers->s1amount, 2, '.', ',');
						
					$html = "";
					$tempWidth = ($getMrsAwardedSuppliers->s1name)? " width='100' ": "";
					$tempColor = ($getMrsAwardedSuppliers->s1name)? "": " bgcolor='#808080' ";
					$html .= "<td {$tempWidth} {$tempColor} align='right' style='vertical-align: top;'>";
					/*** $html .= "<p align='right' style='text-align: right; padding: 5px; margin: 0px;'>&#x20B1; {$sAmount}</p>"; ***/
					$_brands = (isset($getSupplierMeta['s1brand']) && $getSupplierMeta['s1brand'])? $getSupplierMeta['s1brand']: array();
					$_amounts = (isset($getSupplierMeta['s1amount']) && $getSupplierMeta['s1amount'])? $getSupplierMeta['s1amount']: array();
					$_currencies = (isset($getSupplierMeta['s1currency']) && $getSupplierMeta['s1currency'])? $getSupplierMeta['s1currency']: array();
					
					if($_brands && $_amounts){
						/*** $html .= "<p align='left' style='text-align: left; font-weight: 600; padding: 5px; margin: 0px;'>Brands</p>"; ***/
						$html .= "<table id='brands' style='width: 100%'><tbody>";
						$awardedBrand = (isset($getSupplierMeta['s1selected_brand']) && $getSupplierMeta['s1selected_brand'])? $getSupplierMeta['s1selected_brand']: array();
						if($awardedBrand){
							$_awarded = $awardedBrand["awarded"];
							$_list = $awardedBrand["list"];
							if($_awarded){
								$curr = (isset($_awarded["currency"]) && $_awarded["currency"])? $_awarded["currency"]: "php";
								$nscurrency = $ci->ccc->customCurrencies($curr, false);
								$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
								
								$html .= "<!--[if mso]>";
								$html .= "<tr class='awarded-row'><td style='padding: 5px; background-color: #F0C1BD;'>";
								if(isset($_awarded['brand']) && $_awarded['brand']):
								$html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$_awarded['brand']}</p>";
								endif;
								$html .= "<p style='text-align: right; margin:0px;'>{$_nscurrency}{$_awarded['amount']}</p>";
								$html .= "</td></tr>";
								$html .= "<![endif]-->";
								$html .= "<!--[if !mso]><!---->";
								$html .= "<tr class='awarded-row'><td style='padding: 5px; background-color: #F0C1BD;'>";
								if(isset($_awarded['brand']) && $_awarded['brand']):
								$html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$_awarded['brand']}</p>";
								endif;
								$html .= "<p style='text-align: right; margin:0px;'>{$_nscurrency}{$_awarded['amount']}</p>";
								$html .= "</td></tr>";
								$html .= "<!-- <![endif]-->";
							}
							if($_list){
								foreach($_list["brand"] as $ii => $vv){
									$vBrand = ($vv)? $vv: "";
									if(count($_list["brand"]) > 0){ $vBrand = ($vv)? $vv: "No Brand"; }
									$vAmount = (isset($_list['amount'][$ii]) && $_list['amount'][$ii])? $_list['amount'][$ii]: "0.00";
									
									$curr = (isset($_list["currency"][$ii]) && $_list["currency"][$ii])? $_list["currency"][$ii]: "php";
									$nscurrency = $ci->ccc->customCurrencies($curr, false);
									$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
									
									$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
									if($vBrand): $html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$vBrand}</p>"; endif;
									$html .= "<p style='text-align: right; padding:5px 0px !important; margin: 0px;'>{$_nscurrency}{$vAmount}</p>";
									$html .= "</div></td></tr>";
								}
							}
						}else{
							foreach($_brands as $ii => $vv){
								$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
								$vBrand = ($vv)? $vv: "";
								if(count($_brands) > 1){ $vBrand = ($vv)? $vv: "No Brand"; }
								$vAmount = (isset($_amounts[$ii]) && $_amounts[$ii])? $_amounts[$ii]: "0.00";
								
								$curr = (isset($_currencies[$ii]) && $_currencies[$ii])? $_currencies[$ii]: "php";
								$nscurrency = $ci->ccc->customCurrencies($curr, false);
								$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
								
								$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
								if($vBrand): $html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$vBrand}</p>"; endif;
								$html .= "<p style='text-align: right; padding:5px 0px !important; margin: 0px;'>{$_nscurrency}{$vAmount}</p>";
								$html .= "</div></td></tr>";
							}
						}
						
						$html .= "</tbody></table>";
					}

					if($getMrsAwardedSuppliers->s1comment !== ""){
						$s1Comment = strtoupper($getMrsAwardedSuppliers->s1comment);
						$html .= "<div style='margin: 2.5px; text-align: left'>";
						$html .= "<p style='margin: 0; padding: 0; line-height: 16px;'><small><i>{$s1Comment}</i></small></p></div>";
					}

					$html .= "</td>";
					
					echo $html;
				}
				if($getMrsAwardedSuppliers->s2isawarded!='1'){
					$sAmount = number_format($getMrsAwardedSuppliers->s2amount, 2, '.', ',');
						
						$html = "";
						$tempWidth = ($getMrsAwardedSuppliers->s2name)? " width='100' ": "";
						$tempColor = ($getMrsAwardedSuppliers->s2name)? "": " bgcolor='#808080' ";
						$html .= "<td {$tempWidth} {$tempColor} align='right' style='vertical-align: top;'>";
						/*** $html .= "<p align='right' style='text-align: right; padding: 5px; margin: 0px;'>&#x20B1; {$sAmount}</p>"; ***/
						$_brands = (isset($getSupplierMeta['s2brand']) && $getSupplierMeta['s2brand'])? $getSupplierMeta['s2brand']: array();
						$_amounts = (isset($getSupplierMeta['s2amount']) && $getSupplierMeta['s2amount'])? $getSupplierMeta['s2amount']: array();
						$_currencies = (isset($getSupplierMeta['s2currency']) && $getSupplierMeta['s2currency'])? $getSupplierMeta['s2currency']: array();
						
						if($_brands && $_amounts){
							/*** $html .= "<p align='left' style='text-align: left; font-weight: 600; padding: 5px; margin: 0px;'>Brands</p>"; ***/
							$html .= "<table id='brands' style='width: 100%'><tbody>";
							$awardedBrand = (isset($getSupplierMeta['s2selected_brand']) && $getSupplierMeta['s2selected_brand'])? $getSupplierMeta['s2selected_brand']: array();
							if($awardedBrand){
								$_awarded = $awardedBrand["awarded"];
								$_list = $awardedBrand["list"];
								if($_awarded){
									$curr = (isset($_awarded["currency"]) && $_awarded["currency"])? $_awarded["currency"]: "php";
									$nscurrency = $ci->ccc->customCurrencies($curr, false);
									$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
									
									$html .= "<!--[if mso]>";
									$html .= "<tr class='awarded-row'><td style='padding: 5px; background-color: #F0C1BD;'>";
									if(isset($_awarded['brand']) && $_awarded['brand']):
									$html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$_awarded['brand']}</p>";
									endif;
									$html .= "<p style='text-align: right; margin:0px;'>{$_nscurrency}{$_awarded['amount']}</p>";
									$html .= "</td></tr>";
									$html .= "<![endif]-->";
									$html .= "<!--[if !mso]><!---->";
									$html .= "<tr class='awarded-row'><td style='padding: 5px; background-color: #F0C1BD;'>";
									if(isset($_awarded['brand']) && $_awarded['brand']):
									$html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$_awarded['brand']}</p>";
									endif;
									$html .= "<p style='text-align: right; margin:0px;'>{$_nscurrency}{$_awarded['amount']}</p>";
									$html .= "</td></tr>";
									$html .= "<!-- <![endif]-->";
								}
								if($_list){
									foreach($_list["brand"] as $ii => $vv){
										$vBrand = ($vv)? $vv: "";
										if(count($_list["brand"]) > 0){ $vBrand = ($vv)? $vv: "No Brand"; }
										$vAmount = (isset($_list['amount'][$ii]) && $_list['amount'][$ii])? $_list['amount'][$ii]: "0.00";
										
										$curr = (isset($_list["currency"][$ii]) && $_list["currency"][$ii])? $_list["currency"][$ii]: "php";
										$nscurrency = $ci->ccc->customCurrencies($curr, false);
										$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
										
										$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
										if($vBrand): $html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$vBrand}</p>"; endif;
										$html .= "<p style='text-align: right; padding:5px 0px !important; margin: 0px;'>{$_nscurrency}{$vAmount}</p>";
										$html .= "</div></td></tr>";
									}
								}
							}else{
								foreach($_brands as $ii => $vv){
									$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
									$vBrand = ($vv)? $vv: "";
									if(count($_brands) > 1){ $vBrand = ($vv)? $vv: "No Brand"; }
									$vAmount = (isset($_amounts[$ii]) && $_amounts[$ii])? $_amounts[$ii]: "0.00";
									
									$curr = (isset($_currencies[$ii]) && $_currencies[$ii])? $_currencies[$ii]: "php";
									$nscurrency = $ci->ccc->customCurrencies($curr, false);
									$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
									
									$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
									if($vBrand): $html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$vBrand}</p>"; endif;
									$html .= "<p style='text-align: right; padding:5px 0px !important; margin: 0px;'>{$_nscurrency}{$vAmount}</p>";
									$html .= "</div></td></tr>";
								}
							}
							
							$html .= "</tbody></table>";
						}

						if($getMrsAwardedSuppliers->s2comment !== ""){
							$s2Comment = strtoupper($getMrsAwardedSuppliers->s2comment);
							$html .= "<div style='margin: 2.5px; text-align: left'>";
							$html .= "<p style='margin: 0; padding: 0; line-height: 16px;'><small><i>{$s2Comment}</i></small></p></div>";
						}

						$html .= "</td>";
						
						echo $html;
				}
				if($getMrsAwardedSuppliers->s3isawarded!='1'){
					$sAmount = number_format($getMrsAwardedSuppliers->s3amount, 2, '.', ',');
						
						$html = "";
						$tempWidth = ($getMrsAwardedSuppliers->s3name)? " width='100' ": "";
						$tempColor = ($getMrsAwardedSuppliers->s3name)? "": " bgcolor='#808080' ";
						$html .= "<td {$tempWidth} {$tempColor} align='right' style='vertical-align: top;'>";
						/*** $html .= "<p align='right' style='text-align: right; padding: 5px; margin: 0px;'>&#x20B1; {$sAmount}</p>"; ***/
						$_brands = (isset($getSupplierMeta['s3brand']) && $getSupplierMeta['s3brand'])? $getSupplierMeta['s3brand']: array();
						$_amounts = (isset($getSupplierMeta['s3amount']) && $getSupplierMeta['s3amount'])? $getSupplierMeta['s3amount']: array();
						$_currencies = (isset($getSupplierMeta['s3currency']) && $getSupplierMeta['s3currency'])? $getSupplierMeta['s3currency']: array();
						
						if($_brands && $_amounts){
							/*** $html .= "<p align='left' style='text-align: left; font-weight: 600; padding: 5px; margin: 0px;'>Brands</p>"; ***/
							$html .= "<table id='brands' style='width: 100%'><tbody>";
							$awardedBrand = (isset($getSupplierMeta['s3selected_brand']) && $getSupplierMeta['s3selected_brand'])? $getSupplierMeta['s3selected_brand']: array();
							if($awardedBrand){
								$_awarded = $awardedBrand["awarded"];
								$_list = $awardedBrand["list"];
								if($_awarded){
									$curr = (isset($_awarded["currency"]) && $_awarded["currency"])? $_awarded["currency"]: "php";
									$nscurrency = $ci->ccc->customCurrencies($curr, false);
									$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
									
									$html .= "<!--[if mso]>";
									$html .= "<tr class='awarded-row'><td style='padding: 5px; background-color: #F0C1BD;'>";
									if(isset($_awarded['brand']) && $_awarded['brand']):
									$html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$_awarded['brand']}</p>";
									endif;
									$html .= "<p style='text-align: right; margin:0px;'>{$_nscurrency}{$_awarded['amount']}</p>";
									$html .= "</td></tr>";
									$html .= "<![endif]-->";
									$html .= "<!--[if !mso]><!---->";
									$html .= "<tr class='awarded-row'><td style='padding: 5px; background-color: #F0C1BD;'>";
									if(isset($_awarded['brand']) && $_awarded['brand']):
									$html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$_awarded['brand']}</p>";
									endif;
									$html .= "<p style='text-align: right; margin:0px;'>{$_nscurrency}{$_awarded['amount']}</p>";
									$html .= "</td></tr>";
									$html .= "<!-- <![endif]-->";
								}
								if($_list){
									foreach($_list["brand"] as $ii => $vv){
										$vBrand = ($vv)? $vv: "";
										if(count($_list["brand"]) > 0){ $vBrand = ($vv)? $vv: "No Brand"; }
										$vAmount = (isset($_list['amount'][$ii]) && $_list['amount'][$ii])? $_list['amount'][$ii]: "0.00";
										
										$curr = (isset($_list["currency"][$ii]) && $_list["currency"][$ii])? $_list["currency"][$ii]: "php";
										$nscurrency = $ci->ccc->customCurrencies($curr, false);
										$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
										
										$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
										if($vBrand): $html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$vBrand}</p>"; endif;
										$html .= "<p style='text-align: right; padding:5px 0px !important; margin: 0px;'>{$_nscurrency}{$vAmount}</p>";
										$html .= "</div></td></tr>";
									}
								}
							}else{
								foreach($_brands as $ii => $vv){
									$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
									$vBrand = ($vv)? $vv: "";
									if(count($_brands) > 1){ $vBrand = ($vv)? $vv: "No Brand"; }
									$vAmount = (isset($_amounts[$ii]) && $_amounts[$ii])? $_amounts[$ii]: "0.00";
									
									$curr = (isset($_currencies[$ii]) && $_currencies[$ii])? $_currencies[$ii]: "php";
									$nscurrency = $ci->ccc->customCurrencies($curr, false);
									$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
										
									$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
									if($vBrand): $html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$vBrand}</p>"; endif;
									$html .= "<p style='text-align: right; padding:5px 0px !important; margin: 0px;'>{$_nscurrency}{$vAmount}</p>";
									$html .= "</div></td></tr>";
								}
							}
							
							$html .= "</tbody></table>";
						}

						if($getMrsAwardedSuppliers->s3comment !== ""){
							$s3Comment = strtoupper($getMrsAwardedSuppliers->s3comment);
<<<<<<< HEAD
							$html .= "<div style='margin: 2.5px; text-align: left'><p>REMARKS:</p>";
=======
							$html .= "<div style='margin: 2.5px; text-align: left'>";
>>>>>>> dbfed16f7d3ace753e464cc81519f03952c978e6
							$html .= "<p style='margin: 0; padding: 0; line-height: 16px;'><small><i>{$s3Comment}</i></small></p></div>";
						}

						$html .= "</td>";
						
						echo $html;
				}
				if($getMrsAwardedSuppliers->s4isawarded!='1'){
					$sAmount = number_format($getMrsAwardedSuppliers->s4amount, 2, '.', ',');
						
						$html = "";
						$tempWidth = ($getMrsAwardedSuppliers->s4name)? " width='100' ": "";
						$tempColor = ($getMrsAwardedSuppliers->s4name)? "": " bgcolor='#808080' ";
						$html .= "<td {$tempWidth} {$tempColor} align='right' style='vertical-align: top;'>";
						/*** $html .= "<p align='right' style='text-align: right; padding: 5px; margin: 0px;'>&#x20B1; {$sAmount}</p>"; ***/
						$_brands = (isset($getSupplierMeta['s4brand']) && $getSupplierMeta['s4brand'])? $getSupplierMeta['s4brand']: array();
						$_amounts = (isset($getSupplierMeta['s4amount']) && $getSupplierMeta['s4amount'])? $getSupplierMeta['s4amount']: array();
						$_currencies = (isset($getSupplierMeta['s4currency']) && $getSupplierMeta['s4currency'])? $getSupplierMeta['s4currency']: array();
						
						if($_brands && $_amounts){
							/*** $html .= "<p align='left' style='text-align: left; font-weight: 600; padding: 5px; margin: 0px;'>Brands</p>"; ***/
							$html .= "<table id='brands' style='width: 100%'><tbody>";
							$awardedBrand = (isset($getSupplierMeta['s4selected_brand']) && $getSupplierMeta['s4selected_brand'])? $getSupplierMeta['s4selected_brand']: array();
							if($awardedBrand){
								$_awarded = $awardedBrand["awarded"];
								$_list = $awardedBrand["list"];
								if($_awarded){
									$curr = (isset($_awarded["currency"]) && $_awarded["currency"])? $_awarded["currency"]: "php";
									$nscurrency = $ci->ccc->customCurrencies($curr, false);
									$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
									
									$html .= "<!--[if mso]>";
									$html .= "<tr class='awarded-row'><td style='padding: 5px; background-color: #F0C1BD;'>";
									if(isset($_awarded['brand']) && $_awarded['brand']):
									$html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$_awarded['brand']}</p>";
									endif;
									$html .= "<p style='text-align: right; margin:0px;'>{$_nscurrency}{$_awarded['amount']}</p>";
									$html .= "</td></tr>";
									$html .= "<![endif]-->";
									$html .= "<!--[if !mso]><!---->";
									$html .= "<tr class='awarded-row'><td style='padding: 5px; background-color: #F0C1BD;'>";
									if(isset($_awarded['brand']) && $_awarded['brand']):
									$html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$_awarded['brand']}</p>";
									endif;
									$html .= "<p style='text-align: right; margin:0px;'>{$_nscurrency}{$_awarded['amount']}</p>";
									$html .= "</td></tr>";
									$html .= "<!-- <![endif]-->";
								}
								if($_list){
									foreach($_list["brand"] as $ii => $vv){
										$vBrand = ($vv)? $vv: "";
										if(count($_list["brand"]) > 0){ $vBrand = ($vv)? $vv: "No Brand"; }
										$vAmount = (isset($_list['amount'][$ii]) && $_list['amount'][$ii])? $_list['amount'][$ii]: "0.00";
										
										$curr = (isset($_list["currency"][$ii]) && $_list["currency"][$ii])? $_list["currency"][$ii]: "php";
										$nscurrency = $ci->ccc->customCurrencies($curr, false);
										$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
										
										$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
										if($vBrand): $html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$vBrand}</p>"; endif;
										$html .= "<p style='text-align: right; padding:5px 0px !important; margin: 0px;'>{$_nscurrency}{$vAmount}</p>";
										$html .= "</div></td></tr>";
									}
								}
							}else{
								foreach($_brands as $ii => $vv){
									$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
									$vBrand = ($vv)? $vv: "";
									if(count($_brands) > 1){ $vBrand = ($vv)? $vv: "No Brand"; }
									$vAmount = (isset($_amounts[$ii]) && $_amounts[$ii])? $_amounts[$ii]: "0.00";
									
									$curr = (isset($_currencies[$ii]) && $_currencies[$ii])? $_currencies[$ii]: "php";
									$nscurrency = $ci->ccc->customCurrencies($curr, false);
									$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
									
									$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
									if($vBrand): $html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$vBrand}</p>"; endif;
									$html .= "<p style='text-align: right; padding:5px 0px !important; margin: 0px;'>{$_nscurrency}{$vAmount}</p>";
									$html .= "</div></td></tr>";
								}
							}
							
							$html .= "</tbody></table>";
						}

						if($getMrsAwardedSuppliers->s4comment !== ""){
							$s4Comment = strtoupper($getMrsAwardedSuppliers->s4comment);
							$html .= "<div style='margin: 2.5px; text-align: left'>";
							$html .= "<p style='margin: 0; padding: 0; line-height: 16px;'><small><i>{$s4Comment}</i></small></p></div>";
						}

						$html .= "</td>";
						
						echo $html;
				}
				if($getMrsAwardedSuppliers->s5isawarded!='1'){
					$sAmount = number_format($getMrsAwardedSuppliers->s5amount, 2, '.', ',');
						
						$html = "";
						$tempWidth = ($getMrsAwardedSuppliers->s5name)? " width='100' ": "";
						$tempColor = ($getMrsAwardedSuppliers->s5name)? "": " bgcolor='#808080' ";
						$html .= "<td {$tempWidth} {$tempColor} align='right' style='vertical-align: top;'>";
						/*** $html .= "<p align='right' style='text-align: right; padding: 5px; margin: 0px;'>&#x20B1; {$sAmount}</p>"; ***/
						$_brands = (isset($getSupplierMeta['s5brand']) && $getSupplierMeta['s5brand'])? $getSupplierMeta['s5brand']: array();
						$_amounts = (isset($getSupplierMeta['s5amount']) && $getSupplierMeta['s5amount'])? $getSupplierMeta['s5amount']: array();
						$_currencies = (isset($getSupplierMeta['s5currency']) && $getSupplierMeta['s5currency'])? $getSupplierMeta['s5currency']: array();
						
						if($_brands && $_amounts){
							/*** $html .= "<p align='left' style='text-align: left; font-weight: 600; padding: 5px; margin: 0px;'>Brands</p>"; ***/
							$html .= "<table id='brands' style='width: 100%'><tbody>";
							$awardedBrand = (isset($getSupplierMeta['s5selected_brand']) && $getSupplierMeta['s5selected_brand'])? $getSupplierMeta['s5selected_brand']: array();
							if($awardedBrand){
								$_awarded = $awardedBrand["awarded"];
								$_list = $awardedBrand["list"];
								if($_awarded){
									$curr = (isset($_awarded["currency"]) && $_awarded["currency"])? $_awarded["currency"]: "php";
									$nscurrency = $ci->ccc->customCurrencies($curr, false);
									$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
									
									$html .= "<!--[if mso]>";
									$html .= "<tr class='awarded-row'><td style='padding: 5px; background-color: #F0C1BD;'>";
									if(isset($_awarded['brand']) && $_awarded['brand']):
									$html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$_awarded['brand']}</p>";
									endif;
									$html .= "<p style='text-align: right; margin:0px;'>{$_nscurrency}{$_awarded['amount']}</p>";
									$html .= "</td></tr>";
									$html .= "<![endif]-->";
									$html .= "<!--[if !mso]><!---->";
									$html .= "<tr class='awarded-row'><td style='padding: 5px; background-color: #F0C1BD;'>";
									if(isset($_awarded['brand']) && $_awarded['brand']):
									$html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$_awarded['brand']}</p>";
									endif;
									$html .= "<p style='text-align: right; margin:0px;'>{$_nscurrency}{$_awarded['amount']}</p>";
									$html .= "</td></tr>";
									$html .= "<!-- <![endif]-->";
								}
								if($_list){
									foreach($_list["brand"] as $ii => $vv){
										$vBrand = ($vv)? $vv: "";
										if(count($_list["brand"]) > 0){ $vBrand = ($vv)? $vv: "No Brand"; }
										$vAmount = (isset($_list['amount'][$ii]) && $_list['amount'][$ii])? $_list['amount'][$ii]: "0.00";
										
										$curr = (isset($_list["currency"][$ii]) && $_list["currency"][$ii])? $_list["currency"][$ii]: "php";
										$nscurrency = $ci->ccc->customCurrencies($curr, false);
										$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
										
										$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
										if($vBrand): $html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$vBrand}</p>"; endif;
										$html .= "<p style='text-align: right; padding:5px 0px !important; margin: 0px;'>{$_nscurrency}{$vAmount}</p>";
										$html .= "</div></td></tr>";
									}
								}
							}else{
								foreach($_brands as $ii => $vv){
									$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
									$vBrand = ($vv)? $vv: "";
									if(count($_brands) > 1){ $vBrand = ($vv)? $vv: "No Brand"; }
									$vAmount = (isset($_amounts[$ii]) && $_amounts[$ii])? $_amounts[$ii]: "0.00";
									
									$curr = (isset($_currencies[$ii]) && $_currencies[$ii])? $_currencies[$ii]: "php";
									$nscurrency = $ci->ccc->customCurrencies($curr, false);
									$_nscurrency = ($nscurrency)? $nscurrency: "&#x20B1;";
									
									$html .= "<tr><td><div class='custom-container bottom' style='padding: 0px 5px;'>";
									if($vBrand): $html .= "<p style='text-align: left; margin:0px 0px 5px 0px;'>{$vBrand}</p>"; endif;
									$html .= "<p style='text-align: right; padding:5px 0px !important; margin: 0px;'>{$_nscurrency}{$vAmount}</p>";
									$html .= "</div></td></tr>";
								}
							}
							
							$html .= "</tbody></table>";
						}

						if($getMrsAwardedSuppliers->s5comment !== ""){
							$s5Comment = strtoupper($getMrsAwardedSuppliers->s5comment);
							$html .= "<div style='margin: 2.5px; text-align: left'>";
							$html .= "<p style='margin: 0; padding: 0; line-height: 16px;'><small><i>{$s5Comment}</i></small></p></div>";
						}

						$html .= "</td>";
						
						echo $html;
				} ?> 
			</tr> 
			<?php } ?>
			</tbody>
			<tfoot>
				<tr>
					<td colspan="6" bgcolor="#E7E7E7" align="right" style="text-align: right; padding: 5px;"><b>GRAND TOTAL</b></td>
					<td colspan="3" bgcolor="#E7E7E7" align="right" style="text-align: right; padding: 5px;"><b><?php echo ($get_currency)? $get_currency: "&#x20B1;"; ?><?php echo number_format($get_total, 2, '.', ','); ?></b></td>
				</tr>
			</tfoot>
			</table>
		</td>
	</tr>
</table>
<table border="0" width="100%" cellpadding="0" cellspacing="0" bgcolor="#ffffff">
	<tr>
		<td align="center">
			<table border="0" align="center" width="1280" cellpadding="0" cellspacing="0" class="container1280">
				<tr>
					<td height="25" style="font-size: 25px; line-height: 25px;">&nbsp;</td>
				</tr>
				<?php if(isset($getMrsDet->remarks) && $getMrsDet->remarks): ?>
				<tr>
					<td align="center">
						<p style="font-family: 'Work Sans', Calibri, sans-serif; font-size:14px; text-transform: uppercase; font-weight: 600;">Note: </p>
						<p style="font-family: 'Work Sans', Calibri, sans-serif; font-size:14px; text-transform: uppercase;"><?php echo $getMrsDet->remarks; ?></p>
					</td>
				</tr>
				<tr>
					<td align="center" height="25" style="font-size: 25px; line-height: 25px;">&nbsp;</td>
				</tr>
				<tr>
					<td align="center" height="25" style="font-size: 12px; line-height: 25px; border-top: 1px dashed #2c2c2c;">&nbsp;</td>
				</tr>
				<?php endif; ?>
				<tr>
					<td align="center">
						<table border="0" align="center" width="1280" cellpadding="0" cellspacing="0" class="container1280">
							<tr>
								<td align="center" height="70" style="height:70px; font-family: 'Work Sans', Calibri, sans-serif; font-size:14px;">
									<p>The Highlighted boxes show the awarded supplier and the amount subject to your approval.</p>
									<!--[if mso]>
									  <v:roundrect xmlns:v="urn:schemas-microsoft-com:vml" xmlns:w="urn:schemas-microsoft-com:office:word" href="<?php echo root_url("login/verifylogin/super_admin_prtoken_mrs_approval/{$directAccess}/cmd/Approved/{$pass_id}"); ?>" style="height:26px;v-text-anchor:middle;width:100px;" arcsize="5%" strokecolor="#008000" fillcolor="#008000">
										<w:anchorlock/>
										<center style="color:#ffffff;font-family:Helvetica, Arial,sans-serif;font-size:12px;">Approve All</center>
									  </v:roundrect>
									<![endif]-->
									<!--[if !mso]> <!---->
									<a href="<?php echo root_url("login/verifylogin/super_admin_prtoken_mrs_approval/{$directAccess}/cmd/Approved/{$pass_id}"); ?>" style="background-color:#008000;border:1px solid #008000;border-radius:3px;color:#ffffff;display:inline-block;font-family:sans-serif;font-size:12px;line-height:26px;text-align:center;text-decoration:none;width:100px;-webkit-text-size-adjust:none;mso-hide:all;">Approve All</a>
									<!-- <![endif]-->
									<!--[if mso]>
									  <v:roundrect xmlns:v="urn:schemas-microsoft-com:vml" xmlns:w="urn:schemas-microsoft-com:office:word" href="<?php echo root_url("login/verifylogin/super_admin_prtoken_mrs_approval/{$directAccess}/cmd/Disapproved/{$pass_id}"); ?>" style="height:26px;v-text-anchor:middle;width:100px;" arcsize="5%" strokecolor="#FF0000" fillcolor="#FF0000">
										<w:anchorlock/>
										<center style="color:#ffffff;font-family:Helvetica, Arial,sans-serif;font-size:12px;">Disapprove All</center>
									  </v:roundrect>
									<![endif]-->
									<!--[if !mso]> <!---->
									<a href="<?php echo root_url("login/verifylogin/super_admin_prtoken_mrs_approval/{$directAccess}/cmd/Disapproved/{$pass_id}"); ?>" style="background-color:#FF0000;border:1px solid #FF0000;border-radius:3px;color:#ffffff;display:inline-block;font-family:sans-serif;font-size:12px;line-height:26px;text-align:center;text-decoration:none;width:100px;-webkit-text-size-adjust:none;mso-hide:all;">Disapprove All</a>
									<!-- <![endif]-->
								</td>
							</tr>
							<tr>
								<td align="center" height="70" style="height:70px; font-family: 'Work Sans', Calibri, sans-serif; font-size:14px;">
									<p style="padding-top: 15px;">To be able to edit the items or selectively approve/disapprove the requests, make sure you are logged in to MRS then click this link:</p>
									<p><a href="<?php echo root_url("login/verifylogin/super_admin_prtoken_mrs/{$directAccess}/cmd/{$pass_id}"); ?>"><?php echo root_url("login/verifylogin/super_admin_prtoken_mrs/{$directAccess}/cmd/{$pass_id}"); ?></a></p>
									<?php /***
										<p><a href="<?php echo site_url();?>Pr_head/pr_dt?id=<?php echo $pass_id; ?>&status=ForApproved"><?php echo site_url()."Pr_head/pr_dt?id=".$pass_id."&status=ForApproved"; ?></a></p>
										<p>Please log in to MRS on webportal then click this link <a href="http://portal.gccph.com/mrs/Pr_head/pr_dt?id=<?php echo $pass_id; ?>&status=ForApproved">portal.gccph.com/web/mrs</a> to edit the PR details.</p>
									***/ ?>
								</td>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td height="25" style="font-size: 25px; line-height: 25px;">&nbsp;</td>
				</tr>
				<tr>
					<td height="25" style="font-size: 25px; line-height: 25px;">&nbsp;</td>
				</tr>
				<tr>
					<td align="center">
						<center><h3>--THIS IS A SYSTEM GENERATED MESSAGE--</h3></center>					
					</td>
				</tr>
				<tr>
					<td height="25" style="font-size: 25px; line-height: 25px;">&nbsp;</td>
				</tr>
				<tr>
					<td height="25" style="font-size: 25px; line-height: 25px;">&nbsp;</td>
				</tr>
			</table>
		</td>
	</tr>
</table>
<table border="0" width="100%" cellpadding="0" cellspacing="0" bgcolor="#ffffff" style="border-top: 1px solid #e0e0e0;">
	<tr>
		<td height="10" style="font-size: 10px; line-height: 10px;">&nbsp;</td>
	</tr>
	<tr>
		<td align="center">
			<table border="0" align="center" width="1280" cellpadding="0" cellspacing="0" class="container1280">
				<tr>
					<td>
						<table border="0" align="left" cellpadding="0" cellspacing="0" style="border-collapse:collapse; mso-table-lspace:0pt; mso-table-rspace:0pt;"
							class="container1280">
							<tr>
								<td align="left" style="color: #aaaaaa; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; line-height: 24px;">
									<div style="line-height: 24px;">
										<span style="color: #333333;">GC&amp;C - MRS</span>
									</div>
								</td>
							</tr>
						</table>
						<table border="0" align="left" width="5" cellpadding="0" cellspacing="0" style="border-collapse:collapse; mso-table-lspace:0pt; mso-table-rspace:0pt;"
							class="container1280">
							<tr>
								<td height="20" width="5" style="font-size: 20px; line-height: 20px;">&nbsp;</td>
							</tr>
						</table>
						<table border="0" align="right" cellpadding="0" cellspacing="0" style="border-collapse:collapse; mso-table-lspace:0pt; mso-table-rspace:0pt;"
							class="container1280">
							<tr>
								<td align="center">
									<table align="center" border="0" cellpadding="0" cellspacing="0">
										<tr>
											<td align="center">&nbsp;</td>
										</tr>
									</table>
								</td>
							</tr>

						</table>
					</td>
				</tr>
			</table>
		</td>
	</tr>
	<tr>
		<td height="10" style="font-size: 10px; line-height: 10px;">&nbsp;</td>
	</tr>
</table>
</body>
</html>