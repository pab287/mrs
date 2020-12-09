<!DOCTYPE html>
<?php
$ci =&get_instance();
$ci->load->model("canvassed_m", "canvassed");
$totalCurrency = "";
$updatedQtyItems = array();
?>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width; initial-scale=1.0; maximum-scale=1.0;" />
    <meta name="viewport" content="width=600, initial-scale = 2.3, user-scalable=no">
    <!--[if !mso]><!-- -->
    <link href='https://fonts.googleapis.com/css?family=Work+Sans:300,400,500,600,700' rel="stylesheet">
    <link href='https://fonts.googleapis.com/css?family=Quicksand:300,400,700' rel="stylesheet">
    <!-- <![endif]-->
    <title>MRS V1.0</title>
    <style type="text/css">
        body {
            width: 100%;
            background-color: #ffffff;
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
            mso-margin-top-alt: 0px;
            mso-margin-bottom-alt: 0px;
            mso-padding-alt: 0px 0px 0px 0px;
        }

        p,
        h1,
        h2,
        h3,
        h4 {
            margin-top: 0;
            margin-bottom: 0;
            padding-top: 0;
            padding-bottom: 0;
        }

        span.preheader {
            display: none;
            font-size: 1px;
        }

        html {
            width: 100%;
        }

        table {
            font-size: 14px;
            border: 0;
        }
		
        /* ----------- responsivity ----------- */

        @media only screen and (max-width: 640px) {
            /*------ top header ------ */
            .main-header {
                font-size: 20px !important;
            }
            .main-section-header {
                font-size: 28px !important;
            }
            .show {
                display: block !important;
            }
            .hide {
                display: none !important;
            }
            .align-center {
                text-align: center !important;
            }
            .no-bg {
                background: none !important;
            }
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
            .container980 {
                width: 440px !important;
            }
            .container580 {
                width: 400px !important;
            }
            .main-button {
                width: 220px !important;
            }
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
            .main-header {
                font-size: 18px !important;
            }
            .main-section-header {
                font-size: 26px !important;
            }
            /* ====== divider ====== */
            .divider img {
                width: 280px !important;
            }
            /*-------- container --------*/
            .container980 {
                width: 280px !important;
            }
            .container980 {
                width: 280px !important;
            }
            .container580 {
                width: 260px !important;
            }
            /*-------- secions ----------*/
            .section-img img {
                width: 280px !important;
                height: auto !important;
            }
        }
    </style>
    <!-- [if gte mso 9]>
		<style type=”text/css”>
			body {
				font-family: arial, sans-serif!important;
			}
        </style>
    <![endif]-->
</head>
<body class="respond" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
    <!-- header -->
    <table border="0" width="100%" cellpadding="0" cellspacing="0" bgcolor="ffffff">
        <tr>
            <td align="center">
                <table border="0" align="center" width="980" cellpadding="0" cellspacing="0" class="container980">

                    <tr>
                        <td height="25" style="font-size: 25px; line-height: 25px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td align="center">
                            <table border="0" align="center" width="980" cellpadding="0" cellspacing="0" class="container980">
								<tr>
                                    <td align="center" height="70" style="height:70px; font-family: 'Work Sans', Calibri, sans-serif;">
                                    <h1>GC&amp;C - MRS</h1>
                                    <h2 style="margin-top: 15px;">Purchase Request</h2>
                                    <?php $serverName = $_SERVER['SERVER_NAME']; ?>
                                    <?php if($serverName == "localhost" || $serverName == "dev.gccph.com"): ?>
                                    <h4 style="font-family: Quicksand, Calibri, sans-serif; margin-top: 15px; color:#343434; text-transform: uppercase;">Please disregard, this is a test sending email template</h4>
                                    <?php endif; ?>
                                    </td>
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
    <!-- end header -->
    <!--  50% image -->
    <table border="0" width="100%" cellpadding="0" cellspacing="0" bgcolor="ffffff">
        <tr>
            <td align="center">
                <table border="0" align="center" width="980" cellpadding="0" cellspacing="0" class="container980">
					<tbody>
						<tr>
							<td width="670" v-align="top" style="vertical-align: text-top;">
								<table border="0" align="center" width="670" cellpadding="0" cellspacing="0" class="container670">
									<tbody>
									<tr>
										<th width="180" align="right" style="color: #333333; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; font-weight: 600; mso-line-height-rule: exactly; line-height: 23px; padding-right: 20px; text-align: right;">SUPPLIER: </th>
										<td width="490" align="left" style="color: #333333; font-size: 16px; font-family: 'Work Sans', Calibri, sans-serif; line-height: 24px; font-weight: bold;"><?php echo ($mrs_detail->supplier_name)? $mrs_detail->supplier_name: "---"; ?></td>
									</tr>
									<tr>
										<th width="180" align="right" style="color: #333333; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; font-weight: 600; mso-line-height-rule: exactly; line-height: 23px; padding-right: 20px; vertical-align: text-top; text-align: right;">SUPPLIER ADDRESS: </th>
										<td width="490" align="left" style="color: #333333; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; line-height: 24px; font-weight: bold;"><?php echo ($mrs_detail->delivery)? strtoupper($mrs_detail->delivery): strtoupper("No Assigned Address"); ?></td>
									</tr>
									<tr>
										<th width="180" align="right" style="color: #333333; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; font-weight: 600; mso-line-height-rule: exactly; line-height: 23px; padding-right: 20px; text-align: right;">COMPANY: </th>
										<td width="490" align="left" style="color: #333333; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; line-height: 24px; font-weight: bold;"><?php echo ($mrs_detail->company)? strtoupper($mrs_detail->company): "---"; ?></td>
									</tr>
									</tbody>
								</table>
							</td>
							<td width="310" v-align="top" style="vertical-align: text-top;">
								<table border="0" align="center" width="310" cellpadding="0" cellspacing="0" class="container310">
									<tbody>
										<tr>
											<th width="120" align="right" style="color: #333333; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; font-weight: 600; mso-line-height-rule: exactly; line-height: 23px; padding-right: 20px; text-align: right;">PR #: </th>
											<td width="190" align="left" style="color: #333333; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; line-height: 24px; font-weight: bold;"><?php echo ($mrs_detail->prno)? $mrs_detail->prno: "---"; ?></td>
										</tr>
										<tr> 
											<th width="120" align="right" style="color: #333333; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; font-weight: 600; mso-line-height-rule: exactly; line-height: 23px; padding-right: 20px; text-align: right;">PR STATUS: </th>
											<td width="190" align="left" style="color: #333333; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; line-height: 24px; font-weight: bold;"><?php echo ($mrs_detail->pr_status)? strtoupper($mrs_detail->pr_status): "PENDING PR"; ?></td>
										</tr>
									</tbody>
								</table>
							</td>
						</tr>
					</tbody>
				</table>
            </td>
        </tr>
        <tr>
            <td height="40" style="font-size: 40px; line-height: 40px;">&nbsp;</td>
        </tr>
    </table>
    <!-- end section -->
    <!--  50% image -->
    <table border="0" width="100%" cellpadding="0" cellspacing="0" bgcolor="ffffff">
		<tbody>
        <tr>
            <td align="center">
				<?php $totalAmount = 0; ?>
                <table border="0" align="center" width="980" cellpadding="0" cellspacing="0" class="container980 pr-items_content">
                   <thead>
					<tr>
						<th colspan="6" style="border: 1px solid #CCCCCC; padding: 8px;"><p style="color: #333333; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; font-weight: 600; mso-line-height-rule: exactly; line-height: 23px; text-align: center;">PR ITEMS</p></th>
					</tr>
					<tr>
						<th width="350" align="left" style="color: #333333; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; font-weight: 600; mso-line-height-rule: exactly; line-height: 23px; text-align: left; border: 1px solid #CCCCCC; padding: 8px;">ITEM DESCRIPTION</th>
						<th width="210" align="center" style="color: #333333; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; font-weight: 600; mso-line-height-rule: exactly; line-height: 23px; text-align: center; border: 1px solid #CCCCCC; padding: 8px;">ITEM STATUS</th>
						<th width="70" align="center" style="color: #333333; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; font-weight: 600; mso-line-height-rule: exactly; line-height: 23px; text-align: center; border: 1px solid #CCCCCC; padding: 8px;">QTY</th>
						<th width="70" align="center" style="color: #333333; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; font-weight: 600; mso-line-height-rule: exactly; line-height: 23px; text-align: center; border: 1px solid #CCCCCC; padding: 8px;">UOM</th>
						<th width="140" align="center" style="color: #333333; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; font-weight: 600; mso-line-height-rule: exactly; line-height: 23px; text-align: right; border: 1px solid #CCCCCC; padding: 8px;">PRICE</th>
						<th width="140" align="center" style="color: #333333; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; font-weight: 600; mso-line-height-rule: exactly; line-height: 23px; text-align: right; border: 1px solid #CCCCCC; padding: 8px;">TOTAL</th>
					</tr>
                   </thead>
				   <tbody>
					<?php if(isset($item_detail) && $item_detail): ?>
					<?php foreach($item_detail as $key => $value): ?>
					<?php
					/*** $ccx = $ci->canvassed->getCurrencyAwarded($value->itemsupplier_id);
					$xxcurr = ($ccx)? $ccx: "php";
					$nscurrency = $ci->canvassed->customCurrencies($xxcurr, false);
					$nscurrency = ($nscurrency)? $nscurrency: "&#8369;";
					$totalCurrency = $nscurrency; ***/
					$total = 0;
					?>
					<?php $rowRemarks = $mrs_data->getRemarksByBodyId($value->id, $update_code); ?>
					<?php $rowUpdatedQty = $mrs_data->getUpdatedQuantityByBodyId($value->id, $update_code); ?>
					<?php if($rowUpdatedQty): ?>
					<?php  $rowx["stockcode"] = (isset($value->code) && $value->code)? $value->code: "NO STOCK CODE"; ?>
					<?php  $rowx["item_description"] = (isset($value->item_description) && $value->item_description)? $value->item_description: "---"; ?>
					<?php  $rowx["previous_qty"] = (isset($rowUpdatedQty->current_qty) && $rowUpdatedQty->current_qty)? $rowUpdatedQty->current_qty: 0; ?>
					<?php  $rowx["current_qty"] = (isset($rowUpdatedQty->edited_qty) && $rowUpdatedQty->edited_qty)? $rowUpdatedQty->edited_qty: 0; ?>
					<?php $updatedQtyItems[] = $rowx; ?>
					<?php endif; ?>
					
					<?php $qty = (isset($value->qty) && $value->qty)? number_format($value->qty, 2, ".", ""): 0; ?>
					<?php $price = (isset($value->price) && $value->price)? floatval($value->price): 0; ?>
					<?php $total = $qty * $price; ?>
					<?php if($value->itemstatus !== "Cancelled Item"): ?>
					<?php $totalAmount = floatval($totalAmount) + floatval($total); ?>
					<?php endif; ?>

					<?php $color = "#333333"; ?>
					<?php $borderColor = "#CCCCCC"; ?>
					<?php $backgroundColor = "transparent"; ?>
					<?php $lineThrough = ""; ?>
				   
					<?php if($value->itemstatus == "Recanvass Item"): ?>
					<?php
						$borderColor="#CCCCCC";
						$backgroundColor = "#E5E5FF";
					?>
					<?php endif; ?>
					<?php if($value->itemstatus == "Cancelled Item"): ?>
					<?php
						$borderColor = "#CCCCCC";
						$backgroundColor = "#FFE5E5";
						$lineThrough = " text-decoration: line-through;";
					?>
					<?php endif; ?>
					<tr>
						<td width="350" align="left" style="color: <?php echo $color; ?>; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; line-height: 18px; border: 1px solid <?php echo $borderColor; ?>; padding: 8px; vertical-align: top; background-color: <?php echo $backgroundColor; ?>;">
							<p><?php echo (isset($value->code) && $value->code)? $value->code: "NO STOCK CODE"; ?></p>
							<p><?php echo (isset($value->item_description) && $value->item_description)? $value->item_description: "---"; ?></p>
						</td>
						<td width="210" align="left" style="color: <?php echo $color; ?>; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; line-height: 18px; border: 1px solid <?php echo $borderColor; ?>; padding: 8px; vertical-align: top; background-color: <?php echo $backgroundColor; ?>;">
							<p style="text-align: center; margin-bottom: 15px;"><?php echo (isset($value->itemstatus) && $value->itemstatus)? strtoupper($value->itemstatus): strtoupper("Pending Item"); ?></p>
							<?php if(isset($rowRemarks) && $rowRemarks): ?>
								<p><strong>Remarks: </strong><?php echo (isset($rowRemarks) && $rowRemarks)? strtoupper($rowRemarks): "---"; ?></p>
							<?php endif; ?>
						</td>
						<td width="70" align="center" style="color: <?php echo $color; ?>; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; line-height: 18px; border: 1px solid <?php echo $borderColor; ?>; padding: 8px; vertical-align: top; background-color: <?php echo $backgroundColor; ?>;"><?php echo $qty; ?></td>
						<td width="70" align="center" style="color: <?php echo $color; ?>; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; line-height: 18px; border: 1px solid <?php echo $borderColor; ?>; padding: 8px; vertical-align: top; background-color: <?php echo $backgroundColor; ?>;"><?php echo (isset($value->item_unit) && $value->item_unit)? strtoupper($value->item_unit): "---"; ?></td>
						<td width="140" align="right" style="color: <?php echo $color; ?>; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; line-height: 18px; border: 1px solid <?php echo $borderColor; ?>; padding: 8px; text-align: right; vertical-align: top; background-color: <?php echo $backgroundColor; ?>;"><?php echo number_format($price, 2, ".", ","); ?></td>
						<td width="140" align="right" style="color: <?php echo $color; ?>; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; line-height: 18px; border: 1px solid <?php echo $borderColor; ?>; padding: 8px; text-align: right; vertical-align: top; background-color: <?php echo $backgroundColor; ?>;<?php echo $lineThrough; ?>"><?php echo number_format($total, 2, ".",","); ?></td>
					</tr>
					<?php endforeach; ?>
					<?php endif; ?>
                   </tbody>
				   <tfoot>
						<tr>
							<th colspan="5" align="right" style="font-family: 'Work Sans', Calibri, sans-serif; text-align: right; line-height: 24px; border: 1px solid #CCCCCC; padding: 8px;">TOTAL AMOUNT</th>
							<td align="right" style="color: #333333; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; line-height: 24px; border: 1px solid #CCCCCC; padding: 8px;"><?php echo number_format($totalAmount, 2, ".",","); ?></td>
						</tr>
				   </tfoot>
                </table>
            </td>
        </tr>
		<tr>
            <td height="40" style="font-size: 40px; line-height: 40px;">&nbsp;</td>
        </tr>
		<?php if(isset($updatedQtyItems) && $updatedQtyItems): ?>
		<?php
			$countUpdated = 0;
			foreach($updatedQtyItems as $item){
				if($item["previous_qty"] !== $item["current_qty"]){ $countUpdated++; }
			}
		?>
		<?php if($countUpdated > 0): ?>
		<tr>
            <td align="center">
				<p>Here are the items with updated <strong>Quantity</strong>.</p>
			</td>
		</tr>
		<tr>
            <td height="20" style="font-size: 20px; line-height: 20px;">&nbsp;</td>
        </tr>
		<tr>
            <td align="center">
				<table border="0" align="center" width="980" cellpadding="0" cellspacing="0">
					<thead>
						<tr>
							<th align="left" style="border: 1px solid #CCCCCC; padding: 8px;">Stock Code</th>
							<th align="left" style="border: 1px solid #CCCCCC; padding: 8px;">Item Description</th>
							<th align="center" style="border: 1px solid #CCCCCC; padding: 8px;">Previous Qty</th>
							<th align="center" style="border: 1px solid #CCCCCC; padding: 8px;">Current Qty</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach($updatedQtyItems as $items): ?>
						<?php if($items["previous_qty"] !== $items["current_qty"]): ?>
						<tr>
							<td style="border: 1px solid #CCCCCC; padding: 8px;" align="left"><?php echo $items["stockcode"]; ?></td>
							<td style="border: 1px solid #CCCCCC; padding: 8px;" align="left"><?php echo $items["item_description"]; ?></td>
							<td style="border: 1px solid #CCCCCC; padding: 8px;" align="center"><?php echo $items["previous_qty"]; ?></td>
							<td style="border: 1px solid #CCCCCC; padding: 8px;" align="center"><?php echo $items["current_qty"]; ?></td>
						</tr>
						<?php endif; ?>
						<?php endforeach; ?>
					</tbody>
				</table>
			</td>
        </tr>
		<?php endif; ?>
		<?php endif; ?>
		</tbody>
		<tfoot>
			<tr>
				<td height="40" style="font-size: 40px; line-height: 40px;">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="7" style="text-align: center; font-size: 20px; font-family: 'Work Sans', Calibri, sans-serif; font-weight: bold; line-height: 40px;"> --THIS IS A SYSTEM GENERATED MESSAGE-- </td>
			</tr>
			<tr>
				<td height="40" style="font-size: 40px; line-height: 40px;">&nbsp;</td>
			</tr>
		</tfoot>
    </table>
    <!-- end section -->
    <!-- footer ====== -->
    <table border="0" width="100%" cellpadding="0" cellspacing="0" bgcolor="ffffff" style="border-top: 1px solid #e0e0e0;">
        <tr>
            <td height="25" style="font-size: 25px; line-height: 25px;">&nbsp;</td>
        </tr>
        <tr>
            <td align="center">
                <table border="0" align="center" width="980" cellpadding="0" cellspacing="0" class="container980">
                    <tr>
                        <td>
                            <table border="0" align="left" cellpadding="0" cellspacing="0" style="border-collapse:collapse; mso-table-lspace:0pt; mso-table-rspace:0pt;"
                                class="container980">
                                <tr>
                                    <td align="left" style="color: #aaaaaa; font-size: 14px; font-family: 'Work Sans', Calibri, sans-serif; line-height: 24px;">
                                        <div style="line-height: 24px;">
                                            <span style="color: #333333;">GC&amp;C - MRS</span>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                            <table border="0" align="left" width="5" cellpadding="0" cellspacing="0" style="border-collapse:collapse; mso-table-lspace:0pt; mso-table-rspace:0pt;"
                                class="container980">
                                <tr>
                                    <td height="20" width="5" style="font-size: 20px; line-height: 20px;">&nbsp;</td>
                                </tr>
                            </table>
                            <table border="0" align="right" cellpadding="0" cellspacing="0" style="border-collapse:collapse; mso-table-lspace:0pt; mso-table-rspace:0pt;"
                                class="container980">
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
            <td height="25" style="font-size: 25px; line-height: 25px;">&nbsp;</td>
        </tr>
    </table>
    <!-- end footer ====== -->
</body>
</html>