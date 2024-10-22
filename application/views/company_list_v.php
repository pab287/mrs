<?php
$stateLabel = "Company List";
$companyData = array();
$_temprowCount = 0;
if(isset($company_data) && $company_data){
    foreach ($company_data as $key => $value) {
        $companyData[$value->project] = $value->records;
    }
}
$tempStatus = "Pending";
$tempUrl = "canvassing/item_list";

switch($state){
    case "pending":
    $tempStatus = "For Canvassing";
    $tempUrl = "canvassing/item_list";
    break;

    case "canvassed": 
    $tempStatus = "For Awarding";
    $tempUrl = "canvassing/canvassed_items";
    break;

    case "awarded": 
    $tempStatus = "Awarded Items"; 
    $tempUrl = "canvassing/awarded_items";
    break;

    default: 
    $tempStatus = "Pending";
    break;
}
$tempStateLabel = $stateLabel;
$stateLabel = $stateLabel." - <small>{$tempStatus}</small>";
?>
<div class="page-content-wrapper">
	<div class="page-content">
		<div class="page-bar"></div>
		<div class="clearfix"></div>
		<section class="content-header">
		  <h3>Canvass - <?php echo $stateLabel; ?></h3>
		  <ol class="breadcrumb">
			<li><a href="<?php echo site_url("dashboard"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
			<li><a href="javascript:void(0);">Canvass</a></li>
			<li class="active"><?php echo $tempStateLabel; ?></li>
		  </ol>
		  <div class="content-notification"></div>
		</section>
		<section class="content searchable">
            <div class="row" style="margin-bottom: 20px">
                <div class="col-4 col-md-3 col-md-offset-9">
                    <input type="text" name="generalSearch" id="generalSearch" class="form-control input-md" placeholder="Search Project">
                </div>
            </div>
			<div class="row">
                <?php if($hwc_asphalt > 0): ?>
                    <div id="searchable-column" class="col-lg-3 col-md-4 col-sm-6 col-xs-12 <?=$isAdmin || $has_hwc_asphalt ? '' :'hidden' ?> ASPHALT">
                        <a class="canvassing-company_list" href="<?php echo site_url("{$tempUrl}?project=hwc&section=asphalt"); ?>">
                            <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                                <h4 class="widget-thumb-heading">Homeworld Construction Corporation<br><br><span>Asphalt</span></h4>
                                <div class="widget-thumb-wrap">
                                    <i class="widget-thumb-icon bg-green fa fa-cubes"></i>
                                    <div class="widget-thumb-body">
                                        <span class="widget-thumb-subtitle"><?php echo $tempStatus; ?></span>
                                        <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?php echo $hwc_asphalt; ?>"><?php echo $hwc_asphalt; ?></span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endif; ?>
                <?php if($hwc_dpwh > 0): ?>
                    <div id="searchable-column" class="col-lg-3 col-md-4 col-sm-6 col-xs-12 <?=$isAdmin || $has_hwc_dpwh ? '' :'hidden' ?> DPWH">
                        <a class="canvassing-company_list" href="<?php echo site_url("{$tempUrl}?project=hwc&section=dpwh"); ?>">
                        <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                            <h4 class="widget-thumb-heading">Homeworld Construction Corporation <br><br><span>DPWH</span></h4>
                            <div class="widget-thumb-wrap">
                                <i class="widget-thumb-icon bg-green fa fa-cubes"></i>
                                <div class="widget-thumb-body">
                                    <span class="widget-thumb-subtitle"><?php echo $tempStatus; ?></span>
                                    <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?php echo $hwc_dpwh; ?>"><?php echo $hwc_dpwh; ?></span>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>
                <?php endif; ?>
            </div>

			<div class="row">
                <?php if(isset($projects) && $projects): ?>
                    <div id="searchable-column" class="col-lg-3 col-md-4 col-sm-6 col-xs-12 ALL">
                        <a class="canvassing-company_list" href="<?php echo site_url($tempUrl); ?>">
                        <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                            <h4 class="widget-thumb-heading">All Companies</h4>
                            <div class="widget-thumb-wrap">
                                <i class="widget-thumb-icon bg-green fa fa-cubes"></i>
                                <div class="widget-thumb-body">
                                    <span class="widget-thumb-subtitle"><?php echo $tempStatus; ?></span>
                                    <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?php echo $all_company; ?>"><?php echo $all_company; ?></span>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>
                    <?php foreach($projects as $key => $value): ?>
                    <?php $rowCount = (isset($companyData[$value->code]) && $companyData[$value->code])? intval($companyData[$value->code]): 0; ?>
                        <?php if($rowCount > 0): ?>
                            <div id="searchable-column" class="col-lg-3 col-md-4 col-sm-6 col-xs-12 <?php echo strtoupper($value->desc); ?> <?=$value->code ?>">
                                <a class="canvassing-company_list" href="<?php echo site_url("{$tempUrl}?project={$value->code}"); ?>">
                                <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                                    <h4 class="widget-thumb-heading"><?php echo $value->desc; ?></h4>
                                    <div class="widget-thumb-wrap">
                                        <i class="widget-thumb-icon bg-green fa fa-cubes"></i>
                                        <div class="widget-thumb-body">
                                            <span class="widget-thumb-subtitle"><?php echo $tempStatus; ?></span>
                                            <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?php echo $rowCount; ?>"><?php echo $rowCount; ?></span>
                                        </div>
                                    </div>
                                </div>
                                </a>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <?php $rowCountOthers = (isset($companyData["other"]) && $companyData["other"])? intval($companyData["other"]): 0; ?>
                    <?php if($rowCountOthers > 0): ?>
                        <div id="searchable-column" class="col-lg-3 col-md-4 col-sm-6 col-xs-12 OTHERS">
                            <a class="canvassing-company_list" href="<?php echo site_url("{$tempUrl}?project=other"); ?>">
                            <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                                <h4 class="widget-thumb-heading">Others</h4>
                                <div class="widget-thumb-wrap">
                                    <i class="widget-thumb-icon bg-green fa fa-cubes"></i>
                                    <div class="widget-thumb-body">
                                        <span class="widget-thumb-subtitle"><?php echo $tempStatus; ?></span>
                                        <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?php echo $hwc_asphalt; ?>"><?php echo $rowCountOthers; ?></span>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
                <div class="no-data-found" hidden>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h4 class="widget-thumb-heading" style="color: #364150d9;">
                            <b>No Data Found.</b>
                        </h4>
                    </div>
                </div>
            </div>
        </section>

        <?php if(isset($projects) && $projects): ?>
            <hr style="border-top: 2px solid #3641503d;">
        <?php endif; ?>
        <section class="content">
            <?php if(isset($projects) && $projects): ?>
                <?php foreach($projects as $key => $value): ?>
                    <?php $_temprowCount = (isset($companyData[$value->code]) && $companyData[$value->code])? intval($companyData[$value->code]): 0; ?>
                <?php endforeach; ?>
            <?php endif; ?>
            <?php $_rowCountOthers = (isset($companyData["other"]) && $companyData["other"])? intval($companyData["other"]): 0; ?>
            <?php if($hwc_asphalt == 0 || $hwc_dpwh == 0 || $_temprowCount == 0 || $rowCountOthers == 0): ?>
                <div class="row" style="margin-bottom: 20px">
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <h4 class="widget-thumb-heading" style="color: #364150d9;">
                            <b>No "<?=$tempStatus ?>" Data</b>
                        </h4>
                    </div>
                </div>
            <?php endif; ?>
            <div class="row">
                <?php if($hwc_asphalt == 0): ?>
                    <div id="#" class="col-lg-3 col-md-4 col-sm-6 col-xs-12 <?=$isAdmin || $has_hwc_asphalt ? '' :'hidden' ?>">
                        <a class="canvassing-company_list" href="javascript:void(0)">
                            <div class="widget-thumb text-uppercase margin-bottom-20 bordered" style="background: #3641503d;">
                                <h4 class="widget-thumb-heading" style="color: #ffff !important">Homeworld Construction Corporation<br><br><span style="color: #ffff !important">Asphalt</span></h4>
                                <div class="widget-thumb-wrap">
                                    <i class="widget-thumb-icon bg-green fa fa-cubes" style="background: #32c5d2a6"></i>
                                    <div class="widget-thumb-body">
                                        <span class="widget-thumb-subtitle" style="color: #ffff !important"><?php echo $tempStatus; ?></span>
                                        <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?php echo $hwc_asphalt; ?>" style="color: #ffff !important"><?php echo $hwc_asphalt; ?></span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endif; ?>
                <?php if($hwc_dpwh == 0): ?>
                    <div id="#" class="col-lg-3 col-md-4 col-sm-6 col-xs-12 <?=$isAdmin || $has_hwc_dpwh ? '' :'hidden' ?> DPWH">
                        <a class="canvassing-company_list" href="javascript:void(0)">
                        <div class="widget-thumb text-uppercase margin-bottom-20" style="background: #3641503d;">
                            <h4 class="widget-thumb-heading" style="color: #ffff !important">Homeworld Construction Corporation <br><br><span style="color: #ffff !important">DPWH</span></h4>
                            <div class="widget-thumb-wrap">
                                <i class="widget-thumb-icon bg-green fa fa-cubes" style="background: #32c5d2a6"></i>
                                <div class="widget-thumb-body">
                                    <span class="widget-thumb-subtitle" style="color: #ffff !important"><?php echo $tempStatus; ?></span>
                                    <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?php echo $hwc_dpwh; ?>" style="color: #ffff !important"><?php echo $hwc_dpwh; ?></span>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>
                <?php endif; ?>
                <?php if(isset($projects) && $projects): ?>
                    <?php foreach($projects as $key => $value): ?>
                        <?php $_rowCount = (isset($companyData[$value->code]) && $companyData[$value->code])? intval($companyData[$value->code]): 0; ?>
                        <?php if($_rowCount == 0): ?>
                            <div id="#" class="col-lg-3 col-md-4 col-sm-6 col-xs-12 <?php echo strtoupper($value->desc); ?>">
                                <a class="canvassing-company_list" href="javascript:void(0)">
                                <div id="proj" class="widget-thumb text-uppercase margin-bottom-20 bordered" style="background: #3641503d;">
                                    <h4 class="widget-thumb-heading" style="color: #ffff !important"><?php echo $value->desc; ?></h4>
                                    <div class="widget-thumb-wrap">
                                        <i class="widget-thumb-icon bg-green fa fa-cubes" style="background: #32c5d2a6"></i>
                                        <div class="widget-thumb-body">
                                            <span class="widget-thumb-subtitle" style="color: #ffff !important"><?php echo $tempStatus; ?></span>
                                            <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?php echo $_rowCount; ?>" style="color: #ffff !important"><?php echo $_rowCount; ?></span>
                                        </div>
                                    </div>
                                </div>
                                </a>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <?php if($_rowCountOthers == 0): ?>
                        <div id="#" class="col-lg-3 col-md-4 col-sm-6 col-xs-12 OTHERS">
                            <a class="canvassing-company_list" href="javascript:void(0)">
                            <div id="proj" class="widget-thumb text-uppercase margin-bottom-20 bordered" style="background: #3641503d;">
                                <h4 class="widget-thumb-heading" style="color: #ffff !important">Others</h4>
                                <div class="widget-thumb-wrap">
                                    <i class="widget-thumb-icon bg-green fa fa-cubes" style="background: #32c5d2a6"></i>
                                    <div class="widget-thumb-body">
                                        <span class="widget-thumb-subtitle" style="color: #ffff !important"><?php echo $tempStatus; ?></span>
                                        <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?php echo $_rowCountOthers; ?>" style="color: #ffff !important"><?php echo $_rowCountOthers; ?></span>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </section>
    </div>
</div>

<?php if($hwc_asphalt == 0 || $hwc_dpwh == 0): ?>
    <style>
        #proj{
            min-height: 186px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
        }
        #proj .widget-thumb-heading{
            flex: 0 0 100%;
            max-width: 100%;
            margin: 0;
        }
    </style>
<?php endif; ?>

<script>
    $('#generalSearch').donetyping(function(e){
        if(this.value){
            $(".searchable #searchable-column:not([class*='"+this.value.toUpperCase()+"'])").hide();
            $(".searchable #searchable-column."+this.value.toUpperCase()).show();
        }else{
            $(".searchable #searchable-column").show();
        }
    }, 400);
</script>