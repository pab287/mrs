<?php $stateLabel = "Company List"; ?>
<div class="page-content-wrapper">
	<div class="page-content">
		<div class="page-bar"></div>
		<div class="clearfix"></div>
		<section class="content-header">
		  <h3>Canvass - <?php echo $stateLabel; ?></h3>
		  <ol class="breadcrumb">
			<li><a href="<?php echo site_url("dashboard"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
			<li><a href="javascript:void(0);">Canvass</a></li>
			<li class="active"><?php echo $stateLabel; ?></li>
		  </ol>
		  <div class="content-notification"></div>
		</section>
		<section class="content">
			<div class="row">
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <a class="canvassing-company_list">
                    <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                        <h4 class="widget-thumb-heading">Homeworld Construction Corporation<br><br><span>Asphalt</span></h4>
                        <div class="widget-thumb-wrap">
                            <i class="widget-thumb-icon bg-green fa fa-cubes"></i>
                            <div class="widget-thumb-body">
                                <span class="widget-thumb-subtitle">Pending</span>
                                <span class="widget-thumb-body-stat" data-counter="counterup" data-value="7,644">7,644</span>
                            </div>
                        </div>
                    </div>
                    </a>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <a class="canvassing-company_list">
                    <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                        <h4 class="widget-thumb-heading">Homeworld Construction Corporation <br><br><span>DPWH</span></h4>
                        <div class="widget-thumb-wrap">
                            <i class="widget-thumb-icon bg-green fa fa-cubes"></i>
                            <div class="widget-thumb-body">
                                <span class="widget-thumb-subtitle">Pending</span>
                                <span class="widget-thumb-body-stat" data-counter="counterup" data-value="7,644">7,644</span>
                            </div>
                        </div>
                    </div>
                    </a>
                </div>
            </div>
			<div class="row">
                <?php if(isset($projects) && $projects): ?>
                <?php foreach($projects as $key => $value): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <a class="canvassing-company_list">
                        <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                            <h4 class="widget-thumb-heading"><?php echo $value->desc; ?></h4>
                            <div class="widget-thumb-wrap">
                                <i class="widget-thumb-icon bg-green fa fa-cubes"></i>
                                <div class="widget-thumb-body">
                                    <span class="widget-thumb-subtitle">Pending</span>
                                    <span class="widget-thumb-body-stat" data-counter="counterup" data-value="7,644">7,644</span>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>
    </div>
</div>