<!DOCTYPE html>
<html>
    <head>    
        <meta charset="utf-8" />
        <title>MRS V 1.0</title>
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />
        <meta content="Preview page of Metronic Admin Theme #1 for statistics, charts, recent events and reports" name="description" />
        <meta content="" name="author" />
        <!-- BEGIN GLOBAL MANDATORY STYLES -->
        <!-- <link href="http://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700&subset=all" rel="stylesheet" type="text/css" /> -->
        <link href="<?php echo base_url();?>assets/global/plugins/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>assets/global/plugins/simple-line-icons/simple-line-icons.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>assets/global/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>assets/global/plugins/bootstrap-switch/css/bootstrap-switch.min.css" rel="stylesheet" type="text/css" />
        <!-- END GLOBAL MANDATORY STYLES -->
        <!-- BEGIN PAGE LEVEL PLUGINS -->
        <link href="<?php echo base_url();?>assets/global/plugins/bootstrap-datetimepicker-mrs/css/bootstrap-datetimepicker.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>assets/global/plugins/morris/morris.css" rel="stylesheet" type="text/css" />

        <link href="<?php echo base_url();?>assets/global/plugins/select2/css/select2.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>assets/global/plugins/select2/css/select2-bootstrap.min.css" rel="stylesheet" type="text/css" />

        <link href="<?php echo base_url();?>assets/global/plugins/datatables/datatables.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>assets/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css" rel="stylesheet" type="text/css" />
        <!-- <link href="<?php echo base_url();?>assets/global/plugins/fullcalendar/fullcalendar.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>assets/global/plugins/jqvmap/jqvmap/jqvmap.css" rel="stylesheet" type="text/css" /> -->
        <!-- END PAGE LEVEL PLUGINS -->
        <!-- BEGIN THEME GLOBAL STYLES -->
        <link href="<?php echo base_url();?>assets/global/plugins/ladda/ladda-themeless.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>assets/pages/css/profile.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>assets/global/css/components.min.css" rel="stylesheet" id="style_components" type="text/css" />
        <link href="<?php echo base_url();?>assets/global/css/plugins.min.css" rel="stylesheet" type="text/css" />
        <!-- END THEME GLOBAL STYLES -->
        <!-- BEGIN THEME LAYOUT STYLES -->
        <link href="<?php echo base_url();?>assets/layouts/layout/css/layout.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>assets/layouts/layout/css/themes/darkblue.min.css" rel="stylesheet" type="text/css" id="style_color" />
        <link href="<?php echo base_url();?>assets/layouts/layout/css/custom.min.css" rel="stylesheet" type="text/css" />


        <link rel="stylesheet" href="<?php echo base_url();?>assets/global/plugins/bootstrap-table-develop/dist/bootstrap-table.css">
        <link href="<?php echo base_url();?>assets/global/plugins/bootstrap-toastr/toastr.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>assets/global/plugins/bootstrap-sweetalert/sweetalert.css" rel="stylesheet" type="text/css" />

        <link href="<?php echo base_url();?>assets/global/plugins/cubeportfolio/css/cubeportfolio.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>assets/pages/css/portfolio.min.css" rel="stylesheet" type="text/css" />

        <!-- END THEME LAYOUT STYLES -->
        <link rel="shortcut icon" href="<?php echo base_url("assets/favicon.ico"); ?>" />
        <link href="<?php echo base_url();?>assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.css" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="<?php echo base_url();?>assets/global/plugins/autocomplete/jquery-ui.min.css">
		<?php echo $this->core_layout->getStoredCss(); ?>
        <link rel="stylesheet" href="<?php echo base_url("assets/global/css/custom.css"); ?>" type="text/css">
		
		<!-- page loader -->
		<link href="<?php echo base_url("assets/pageloader/css/pageloader.css"); ?>" rel="stylesheet" type="text/css" />
		<!-- page loader -->
        <script src="<?php echo base_url("assets/global/plugins/jquery.min.js"); ?>" type="text/javascript"></script>
        <script src="<?php echo base_url("assets/global/plugins/bootstrap-switch/js/bootstrap-switch.min.js"); ?>" type="text/javascript"></script>
        <script src="<?php echo base_url("assets/global/plugins/autocomplete/jquery-ui.min.js");?>"></script>
        <script src="<?php echo base_url("assets/js/jquery.form-validator.min.js"); ?>"></script>
        <script src="<?php echo base_url("assets/js/vue.min.js"); ?>"></script>
		<?php echo $this->core_layout->getStoredJs(); ?>
		
        <script src="<?php echo base_url("assets/js/custom.js"); ?>"></script>
		<!-- page loader -->
		<script src="<?php echo base_url("assets/pageloader/js/pageloader.js");?>" type="text/javascript"></script>
		<!-- page loader -->
        <!-- <script src="<?php echo base_url();?>assets/global/plugins/input-mask/jquery.inputmask.extensions.js"></script>
        <script src="<?php echo base_url();?>assets/global/plugins/input-mask/jquery.inputmask.numeric.extensions.js"></script> -->
		<!--   <link href="<?php echo base_url();?>assets/global/plugins/typeahead/typeahead.css" rel="stylesheet" type="text/css" />
		<script src="<?php echo base_url();?>assets/global/plugins/typeahead/typeahead.bundle.min.js" type="text/javascript"></script> -->

        <link rel="stylesheet" href="<?php echo base_url("assets/global/css/bootstrap-dialog.min.css"); ?>" type="text/css">
        <script>
            ;(function($){
                $.fn.extend({
                    donetyping: function(callback,timeout){
                    timeout = timeout || 1e3;
                    var timeoutReference,
                        doneTyping = function(el){
                            if (!timeoutReference) return;
                            timeoutReference = null;
                            callback.call(el);
                        };
                    return this.each(function(i,el){
                        var $el = $(el);
                        $el.is(':input') && $el.on('keyup keypress paste',function(e){
                        if (e.type=='keyup' && !([8,46].includes(e.keyCode))){return;}
                        if (timeoutReference) clearTimeout(timeoutReference);
                        timeoutReference = setTimeout(function(){
                            doneTyping(el);
                        }, timeout);
                        }).on('blur',function(){
                        doneTyping(el);
                        });
                    });
                    }
                });
            })(jQuery);
        </script>
    </head>

    <style>
        .bootstrap-dialog .modal-dialog {
            margin-top: 20vh !important
        }
    </style>
    <!-- END HEAD -->  
    <!-- <body class="page-header-fixed page-sidebar-closed-hide-logo page-content-white"> -->
	<?php $hasPageIdentifier = $this->core_layout->hasPageIdentifier(); ?>
	<?php $pageIdentifier = ($hasPageIdentifier == true)? $this->core_layout->getPageIdentifier(): "empty"; ?>
    <body class="page-header-fixed page-sidebar-closed-hide-logo page-container-bg-solid page-content-white page-sidebar-closed" style="text-transform: uppercase;color:black" data-identifier="<?php echo $pageIdentifier; ?>">

