<div id="page-content_block" class="page-content-wrapper">
    <div class="page-content">
    <div class="page-bar"></div>
    <div class="clearfix"></div>
    <section class="content-header">
        <h3>Request Item - <small>View</small></h3>
        <ol class="breadcrumb">
            <li><a href="<?php echo site_url("dashboard"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li><a href="<?php echo site_url("request"); ?>">Request Item - Listing</a></li>
            <li class="active">Request Item - View</li>
        </ol>
        <div class="content-notification"></div>
        </section>
        <section class="content">
            <div class="row">
                <div id="col-left_pane" class="col-9 col-md-9">
                    <div class="portlet light portlet-fit bordered">
                        <div class="portlet-title">
                            <div class="caption">
                                <span class="caption-subject bold font-dark uppercase"> Request Form</span>
                            </div>
                            <div class="tools">
                                <a href="javascript:;" class="collapse" data-original-title="" title=""></a>
                            </div>
                        </div>
                        <div class="portlet-body">
                            <form id="form-request_item_form" method="post" role="form" action="<?php echo site_url("mrsdetails/update_request_form_data"); ?>">
                                <input type="hidden" v-if="item.is_editable == true" name="id" v-model="item.id" />
                                <input type="hidden" v-if="item.is_editable == true" name="temp_urgent" v-model="item.urgent_type" />
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-4 col-md-4">
                                            <div class="form-group">
                                                <label>Requested By *</label>
                                                <template v-if="item.is_editable == true">
                                                    <select id="requested_by" name="prepared_by" class="form-control select2" data-validation="required"></select>
                                                </template>
                                                <template v-else>
                                                   <p class="form-control" disabled>{{item.prepared_by_name}}</p>
                                                </template>
                                            </div>
                                        </div>
                                        <div class="col-2 col-md-2">
                                            <div class="form-group">
                                                <label>RS Number *</label>
                                                <template v-if="item.is_editable == true">
                                                <input type="text" name="mrscontrolno" class="form-control" autocomplete="off" v-model="item.mrscontrolno" />
                                                </template>
                                                <template v-else>
                                                <p class="form-control" disabled>{{item.mrscontrolno}}</p>
                                                </template>
                                            </div>
                                        </div>
                                        <div class="col-2 col-md-2">
                                            <div class="form-group">
                                                <label>RS Date *</label>
                                                <template v-if="item.is_editable == true">
                                                <div class="input-group date dt_ndd_rsd">
                                                    <span class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </span>
                                                    <input id="date_needed" type="text" class="form-control" data-validation="required" autocomplete="off" v-model="item.date_needed" />
                                                </div>
                                                </template>
                                                <template v-else>
                                                <div class="input-group">
                                                    <span class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </span>
                                                    <p class="form-control" disabled>{{item.date_needed}}</p>
                                                </div>
                                                </template>
                                            </div>
                                        </div>
                                        <div class="col-4 col-md-4">
                                            <div class="form-group">
                                                <label>Purpose *</label>
                                                <template v-if="item.is_editable == true">
                                                <select id="purpose_item" class="form-control select2" name="purpose" data-validation="required"></select>
                                                </template>
                                                <template v-else>
                                                <p class="form-control" disabled>{{item.purpose}}</p>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 col-md-12">
                                            <div class="form-group">
                                                <label>Purpose Remarks *</label>
                                                <template v-if="item.is_editable == true">
                                                <input id="other_purpose" name="purpose_reason" type="text" class="form-control" autocomplete="off" v-model="item.purpose_reason" data-validation="required" />
                                                </template>
                                                <template v-else>
                                                <p class="form-control" disabled>{{item.purpose_reason}}</p>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <!-- <div class="col-4 col-md-4">
                                            <div class="form-group">
                                                <label>Urgency *</label>
                                                <template v-if="item.is_editable == true">
                                                <select id="isUrgent" class="form-control select2" name="isUrgent" data-validation="required" v-model="item.isUrgent">
                                                    <option value="">&nbsp;</option>
                                                    <option value="0">Regular</option>
                                                    <option value="1">Urgent</option>
                                                </select>
                                                </template>
                                                <template v-else>
                                                <p class="form-control" disabled>{{item.isUrgent === '1'? 'Urgent': 'Regular'}}</p>
                                                </template>
                                            </div>
                                        </div> -->
                                        <!-- <div id="urgency_type-content">
                                            <template v-if="item.isUrgent == '1'">
                                            <div class="col-4 col-md-4">
                                                <div class="form-group">
                                                    <label>Urgency Type *</label>
                                                    <template v-if="item.is_editable == true">
                                                    <select id="urgent_type" class="form-control select2" name="urgent_type" data-validation="required" v-model="item.urgent_type">
                                                        <option>&nbsp;</option>
                                                        <option v-for="(item, index) in urgency_option" :value="item.id">{{item.text}}</option>
                                                    </select>
                                                    </template>
                                                    <template v-else>
                                                        <p class="form-control" disabled>{{item.urgent_type === 'Safety'? 'Safety Related': item.urgent_type}}</p>
                                                    </template>
                                                </div>
                                            </div>
                                            </template>
                                        </div> -->
                                        <div class="col-2 col-md-2">
                                            <div class="form-group">
                                                <label>Date Needed *</label>
                                                <template v-if="item.is_editable == true">
                                                    <div class="input-group date dt_rsneeded">
                                                        <span class="input-group-addon">
                                                            <i class="fa fa-calendar"></i>
                                                        </span>
                                                        <input id="urgency_date" name="urgency_date" type="text" class="form-control" data-validation="required" autocomplete="off" v-bind:disabled="item.isUrgent === '1'? true: false" v-model="item.urgency_date" />
                                                    </div>
                                                </template>
                                                <template v-else>
                                                    <p class="form-control" disabled>{{item.urgency_date? item.urgency_date: ''}}</p>
                                                </template>
                                            </div>
                                        </div>

                                        <div class="col-2 col-md-2">
                                            <div class="form-group">
                                                <label>RS Date Received *</label>
                                                <template v-if="item.is_editable == true">
                                                    <div class="input-group date dt_received">
                                                        <span class="input-group-addon">
                                                            <i class="fa fa-calendar"></i>
                                                        </span>
                                                        <input id="date_received" name="date_received" type="text" class="form-control" data-validation="required" autocomplete="off" v-model="item.date_received" />
                                                    </div>
                                                </template>
                                                <template v-else>
                                                    <p class="form-control" disabled>{{item.date_received? item.date_received: ''}}</p>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="row">
                                        <div class="col-4 col-md-4">
                                            <div class="form-group">
                                                <label>BOQ / BOM <small class="text-danger">( <strong>Optional</strong> )</small></label>
                                                <template v-if="item.is_editable == true">
                                                    <select id="boqm" name="boqm_id" class="form-control select2" :disabled="item.boqm_id != 0">
                                                        <option value="">Select an Option</option>
                                                    </select>
                                                </template>
                                                <template v-else>
                                                    <p class="form-control" disabled>{{item.project_site}}</p>
                                                </template>
                                                <small><strong><span class="text-danger">Note: </span> For BOQ / BOM</strong></small>
                                            </div>
                                        </div>
                                    </div> -->
                                    <div class="row">
                                        <div class="col-4 col-md-4">
                                            <div class="form-group">
                                                <label>Company *</label>
                                                <template v-if="item.is_editable == true">
                                                    <select id="project" name="project" class="form-control select2" data-validation="required" :disabled="item.boqm_id != 0"></select>
                                                </template>
                                                <template v-else>
                                                    <p class="form-control" disabled>{{item.project_description}}</p>
                                                </template>
                                            </div>
                                        </div>
                                        <div class="col-4 col-md-4">
                                            <div class="form-group">
                                                <label>Project *</label>
                                                <template v-if="item.is_editable == true">
                                                    <select id="section" name="section" class="form-control select2" data-validation="required" :disabled="item.boqm_id != 0"></select>
                                                </template>
                                                <template v-else>
                                                    <p class="form-control" v-if="item.section > 0" disabled>{{item.section_description}}</p>
                                                    <p class="form-control" v-else-if="item.section == 'other'" disabled style="margin-bottom: 1.5px;">{{item.section}}</p>
                                                    <p class="form-control" v-else disabled>{{item.section}}</p>
                                                    <template v-if="item.section == 'other' && item.other_section !== ''">
                                                        <p class="form-control" disabled>{{item.other_section}}</p>
                                                    </template>
                                                    <template v-if="item.other_section_count > 0">
                                                        <p class="form-control" disabled>
                                                            <span v-for="(item, index) in item.other_section_description" class="label label-success">{{item}}</span>
                                                        </p>
                                                    </template>
                                                </template>
                                            </div>
                                        </div>
                                        <div class="col-4 col-md-4">
                                            <div class="form-group">
                                                <label>Delivery Location *</label>
                                                <template v-if="item.is_editable == true">
                                                    <select id="delivery_location" name="delivery_location" class="form-control select2" data-validation="required" :disabled="item.boqm_id != 0"></select>
                                                </template>
                                                <template v-else>
                                                    <p class="form-control" disabled>{{item.delivery_location}}</p>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="portlet light portlet-fit bordered">
                        <div class="portlet-title tabbable-line">
                            <div class="caption">
                                <span class="caption-subject bold font-dark uppercase"> Request Items</span>
                            </div>
                            <ul class="nav nav-tabs">
                                <li class="active">
                                    <a href="#tab_item-list" class="active" data-toggle="tab">Item List</a>
                                </li>
                                <li>
                                    <a href="#tab_image-upload" data-toggle="tab">Images</a>
                                </li>
                                <li id="comment_counter">
                                    <a href="#tab_conversation" data-toggle="tab" @click="seenCommentTrigger">
                                        Conversation
                                        <span v-if="counter > 0" class="badge badge-danger" v-text="counter">0</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="portlet-body">
                            <div class="tab-content">
                            <div class="tab-pane active" id="tab_item-list">
                                <table id="table-request_item" class="table table-bordered table-striped" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>Description</th>
                                            <th>Status</th>
                                            <th>Date Needed</th>
                                            <th>Quantity</th>
                                            <th>Unit</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                            <div class="tab-pane" id="tab_image-upload">
                                <div id="page-content_block-images">
                                    <div class="row justify-content-center">
                                        <div class="col-md-12">
                                            <table id="table-item_images" class="table table-bordered table-striped" style="width: 100%;"></table>
                                            <!-- template v-if="count > 0">
                                                <div class="portlet box blue" v-for="(item, index) in rows">
                                                    <div class="portlet-title">
                                                        <div class="caption">{{item.label}}</div>
                                                    </div>
                                                    <div class="portlet-body">
                                                        <div class="row">
                                                            <div class="col-md-1 text-center" v-for="(itemx, indexx) in item.data">
                                                                <a :href="itemx.filename" :data-lightbox="'image-'+index" :data-title="itemx.description">
                                                                    <img :src="itemx.thumbnail" width="60" height="50" />
                                                                </a>
                                                                <p class="text-center">
                                                                    <button type="button" class="btn btn-danger btn-xs" @click="removeUploadedImage(itemx.id)">Delete <i class="fa fa-trash"></i></button>
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>
                                            <template v-else>
                                                <div class="note note-warning">
                                                    <h4 class="block">Image Uploads</h4>
                                                    <p>No available image, upload some image on the item list.</p>
                                                </div>
                                            </template -->
                                        </div>
                                    </div>
                                </div>
                                <!-- table id="table-request_item_attachment" class="table table-bordered" width="100%"></table -->
                                <!-- table id="table-request_item_log" class="table table-bordered table-striped" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>Log Notification</th>
                                            <th>User</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                </table -->
                            </div>
                            <div class="tab-pane" id="tab_conversation">
                                <div id="comment-section">
                                    <div id="convScroller" class="scroller" style="height: 310px; max-height: 310px;" data-always-visible="1" data-rail-visible1="1" data-start="bottom">
                                        <div class="mt-comments">
                                            <template v-if="count > 0">
                                                <div class="mt-comment" v-for="(row, index) in rows" :class="row.temp_seen === false ? 'bg-default':''">
                                                    <div class="mt-comment-img">
                                                        <img src="<?php echo base_url("assets/images/defaultAvatar.png"); ?>" width="50" height="50">
                                                    </div>
                                                    <div class="mt-comment-body">
                                                        <div class="mt-comment-info">
                                                            <span class="mt-comment-author">{{row.created_name}}</span>
                                                            <span class="mt-comment-date">{{row.created_at}}</span>
                                                        </div>
                                                        <template v-if="row.status == 0">
                                                            <div class="mt-comment-text">
                                                                <div class="alert alert-danger">
                                                                This comment has been <strong>Removed!</strong></div>
                                                                </div>
                                                        </template>
                                                        <template v-else-if="row.status == 1">
                                                            <div class="mt-comment-text">{{row.message}}</div>
                                                            <div class="mt-comment-details">
                                                                <span class="mt-comment-status">&nbsp;</span>
                                                                <ul class="mt-comment-actions mt-comment-actions_float" v-if="row.has_action === true">
                                                                    <li><button type="button" class="btn btn-sm btn-circle btn-icon-only btn-outline red" v-bind:data-id="row.id" v-on:click="remove_comment(row.id)"><i class="fa fa-trash"></i></button></li>
                                                                </ul>
                                                            </div>
                                                        </template>
                                                        <template v-else>
                                                            <div class="mt-comment-text">
                                                            <template v-if="row.has_item === true">
                                                                <h5 class="bold">{{row.item_name}}</h5>
                                                            </template>
                                                            {{row.message}}
                                                            </div>
                                                            <div class="mt-comment-details">
                                                                <template v-if="row.status == 2">
                                                                    <span class="mt-comment-status">
                                                                        <span class="badge badge-info">Edited</span>
                                                                    </span>
                                                                </template>
                                                                <template v-else-if="row.status == 3">
                                                                    <span class="mt-comment-status">
                                                                        <span class="badge temp--badge badge-danger">No Stock</span>
                                                                    </span>
                                                                </template>
                                                                <template v-else-if="row.status == 4">
                                                                    <span class="mt-comment-status">
                                                                        <span class="badge temp--badge badge-success">On Hand</span>
                                                                    </span>
                                                                </template>
                                                                <ul class="mt-comment-actions mt-comment-actions_float" v-if="row.has_action === true">
                                                                    <li><button type="button" class="btn btn-sm btn-circle btn-icon-only btn-outline red" v-bind:data-id="row.id" v-on:click="remove_comment(row.id)"><i class="fa fa-trash"></i></button></li>
                                                                </ul>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </div>
                                            </template>
                                            <template v-else>
                                                <div class="mt-comment">
                                                    <div class="mt-comment-body">
                                                        <div class="mt-comment-text">No comment(s) found!</div>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                    <div class="chat-form">
                                        <div class="input-cont">
                                            <input id="request_item-comment" class="form-control" type="text" placeholder="Type a message here" maxlength="90" v-bind:data-id="mrs_head" />
                                        </div>
                                        <div class="btn-cont">
                                            <span class="arrow"></span>
                                            <a href="javascript:void(0);" class="btn blue icn-only setCurrentRequestItemComment" v-bind:data-id="mrs_head">
                                                <i class="fa fa-check icon-white"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="col-right_pane" class="col-3 col-md-3">
                    <div class="portlet light portlet-fit bordered">
                        <div class="portlet-title">
                            <div class="caption">
                                <span class="caption-subject bold font-dark uppercase">Other Information</span>
                            </div>
                        </div>
                        <div class="portlet-body">
                            <template v-if="right_pane.mrsnumber">
                            <div class="form-group row" style="margin-bottom: 0px;">
                                <label class="col-md-6 control-label"><strong>MRS No</strong></label>
                                <div class="col-md-6 text-right"><p style="margin: 0; font-weight: bold; font-size: 20px; color: #364150;">{{right_pane.mrsnumber}}</p></div>
                            </div>
                            <!-- div class="form-group row">
                                <label class="col-md-6 control-label"><strong>Requisition Slip No</strong></label>
                                <div class="col-md-6 text-right"><p style="margin: 0; font-weight: bold; font-size: 20px; color: #364150;">{{right_pane.mrscontrolno}}</p></div>
                            </div-->
                            <div class="form-group row">
                                <label class="col-md-6 control-label"><strong>Status</strong></label>
                                <div class="col-md-6 text-right">
                                <h4 v-bind:class="getStatusClass()" class="bold">{{right_pane.status}}</h4>
                                </div>
                            </div>
                            </template>
                            <template v-if="right_pane.created_by_name">
                            <div class="form-group row">
                                <label class="col-md-6 control-label"><strong>Created By</strong></label>
                                <div class="col-md-6 text-right">
                                <p style="margin: 0;"><strong>{{right_pane.created_by_name}}</strong></p>
                                <p v-if="right_pane.created_dt" style="margin: 0;"><small>{{right_pane.created_dt}}</small></p>
                                </div>
                            </div>
                            </template>
                        </div>
                        <div class="portlet-footer">
                            <div class="form-actions text-right">
                            <template v-if="right_pane.is_editable == true && right_pane.allow_cancel_request == true">
                                <button type="button" class="btn btn-lg btn-warning" data-toggle="modal" data-target="#modal_cancel_request" onclick="cancelAllRequest()"><i class="fa fa-ban"></i> Cancel</button>
                            </template>
                            <template v-if="right_pane.is_editable == true">
                                <button type="button" id="requestItemSubmit" class="btn btn-lg btn-success" onclick="requestItemSubmit()">Save</button>
                            </template>
                                <button type="button" class="btn btn-lg btn-danger" onclick="backToRequestListing()">Back</button>
                            </div>
                        </div>
                    </div>
                    <template v-if="log_count > 0">
                    <div class="portlet light portlet-fit bordered">
                        <div class="portlet-title">
                            <div class="caption">
                                <span class="caption-subject bold font-dark uppercase">Activity Log</span>
                            </div>
                        </div>
                        <div class="portlet-body">
                            <div id="tempLogs" class="temp-feed">
                                    <div class="scroller" style="min-height: 100px; max-height: 336px;" data-always-visible="1" data-rail-visible="0" data-start="bottom">
                                        <ul class="feeds">
                                            <li v-for="(item, index) in logs">
                                                <div class="col1">
                                                    <div class="cont" style="margin-right: 0 !important">
                                                        <div class="cont-col1">
                                                            <div class="label label-sm label-success">
                                                                <i class="fa fa-bell-o"></i>
                                                            </div>
                                                        </div>
                                                        <div class="cont-col2">
                                                            <div class="desc">{{item.notification}}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div style="float:right; margin-right: 5px">
                                                    <div class="date"><small style="color: #bd4848; font-weight: 600;">{{item.logged_time}}</small></div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                            </div>
                        </div>
                    </div>
                    </template>
                </div>
            </div>
        </section>
    </div>
    <div class="modal fade" id="modalTempContent" tabindex="-1" role="dialog" data-backdrop="static" data-keboard="false">
        <div class="modal-dialog" role="document">
            <div id="modalTempContainer" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Temp Title</h5>
                    <button type="button" class="close modalClose" aria-label="Close" data-dismiss="modal">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">test</div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalTempContentLg" tabindex="-1" role="dialog" data-backdrop="static" data-keboard="false">
        <div class="modal-dialog modal-lg" role="document">
            <div id="modalTempContainer" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Temp Title</h5>
                    <button type="button" class="close modalClose" aria-label="Close" data-dismiss="modal">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">test</div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalUpdateRequestItem" tabindex="-1" role="dialog" data-backdrop="static" data-keboard="false">
        <div class="modal-dialog" role="document">
            <div id="modalUpdateRequestItemContainer" class="modal-content">
                <?php echo $this->load->view("request_item/modal/update_request_item", null, true); ?>
            </div>
        </div>
    </div>
    <!-- div class="modal fade" id="modalRequestItemComment" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-lg" role="document">
            <div id="modalRequestItemCommentContainer" class="modal-content">
                <?php echo $this->load->view("request_item/modal/request_item_comment", null, true); ?>
            </div>
        </div>
    </div -->
    <div class="modal fade" id="modalVerifyRequestItem" tabindex="-1" role="dialog" data-backdrop="static" data-keboard="true">
        <div class="modal-dialog" role="document">
            <div id="modalVerifyRequestItemContainer" class="modal-content">
                <?php echo $this->load->view("request_item/modal/verify_request_item", null, true); ?>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal_remove_comment" role="dialog" data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h3 class="modal-title">Remove Current Comment</h3>
            </div>
            <form action="<?php echo site_url("request/remove_current_request_item_comment"); ?>" method="post" id="form_remove_comment">
            <input id="comment_id" name="id" type="hidden" value="0" />
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group">
                    <p>Are you sure you want to remove this comment?</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button id="btnRemoveComment" type="submit" class="btn btn-primary">Yes</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
            </div>
            </form>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
    <div class="modal fade" id="modal_cancel_request" role="dialog" data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h3 class="modal-title">Cancel Request</h3>
                </div>
                <div class="modal-body form">
                    <form id="form_cancel_all_request" class="form-horizontal" method="post" action="<?php echo site_url("mrs/ajax_cancel_request"); ?>">
                    <input type="hidden" name="id" v-model="row.id" v-if="row.id > 0" />
                    <div class="form-body">
                        <template v-if="row.id > 0">
                        <div class="note note-warning">
                            <h4 class="block bold">{{row.description}}</h4>
                            <p>Are you sure you want to cancel this item?</p>
                        </div>
                        </template>
                        <div class="form-group">
                        <label class="col-md-12">Please indicate the  reason for cancelling this Request.</label>
                        </div>
                        <div class="form-group">
                        <div class="col-md-12">
                            <textarea name="reason" id="reason" class="form-control" rows="6"></textarea>
                            <div name="last_edited_remarks_v"></div>
                        </div>
                        </div>
                    </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="cancelRequest()" class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
    <div class="modal fade" id="modal_cancel_pr_request" role="dialog" data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h3 class="modal-title">Cancel Purchase Request</h3>
                </div>
                <div class="modal-body form">
                    <form id="form_cancel_pr_request" class="form-horizontal" method="post" action="<?php echo site_url("mrs/ajax_cancel_pr_request"); ?>">
                    <input type="hidden" name="id" v-model="row.id" v-if="row.id > 0" />
                    <div class="form-body">
                        <template v-if="row.id > 0">
                        <div class="note note-warning">
                            <h4 class="block bold">{{row.description}}</h4>
                            <p>Are you sure you want to cancel this purhcase request item?</p>
                        </div>
                        </template>
                        <div class="form-group">
                        <label class="col-md-12">Please indicate the  reason for cancelling this Request.</label>
                        </div>
                        <div class="form-group">
                        <div class="col-md-12">
                            <textarea name="reason" id="reason" class="form-control" rows="6"></textarea>
                            <div name="last_edited_remarks_v"></div>
                        </div>
                        </div>
                    </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="cancelPrRequest()" class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
<!-- script src="<?php echo base_url('node_modules/socket.io-client/dist/socket.io.js'); ?>"></script -->
<script>
var verifyRequestItemModalWindow = $("#modalVerifyRequestItem");
var editRequestItemModalWindow = $("#modalUpdateRequestItem");

var tempModalWindow = $("#modalTempContent");
var tempModalWindowLg = $("#modalTempContentLg");
var _requestItemVerification = false;
var _warehouseRequestItemVerification = false;
var _tempRegular = "";

var _tempData = {};
var tempTable, tempLogTable, tempProject, imagesTable;
var hasOtherSection = false, isTextarea = false, hasBoqm = 0;

<?php if(isset($data) && $data): ?>
_tempData = <?php echo json_encode($data); ?>;
_requestItemVerification = (_tempData.allow_verification == true)? true: false;
_warehouseRequestItemVerification = (_tempData.warehouse_allow_verification == true)? true: false;
<?php endif; ?>

lightbox.option({
    resizeDuration: 200,
    wrapAround: true,
    showImageNumberLabel: true,
});

var leftColumnPane = $("#col-left_pane");

/*** var socket = io.connect('http://'+window.location.hostname+':6996'); ***/
var _tempItems = [
    { id: "Safety", text: "Safety Related" }, 
    { id: "Stop Operation", text: "Stop Operation" },
    { id: "Last Item", text: "Last Item" },
];

var vmData = new Vue({
    el: "#form-request_item_form",
    data: { item: _tempData, urgency_option: _tempItems },
    mounted: function(){
        var item = this._data.item;
        tempProject = item.project;
        tempDeliveryLocation = item.delivery_location;
        hasOtherSection = item.has_other_section;
        isTextarea = item.is_textarea;

        var sectionId = item.section;
        var sectionDescription = item.section;
        var otherSection;
        var otherProject = item.other_project;
        var otherLocation = item.other_location;

        if(typeof item.section !== "undefined" && item.section == "other" && (typeof item.other_section !== "undefined" && item.other_section)){
            sectionDescription = "other";
            otherSection = item.other_section;
        }else if(typeof item.section !== "undefined" && item.section == "other" && (typeof item.other_section !== "undefined" && item.other_section == null)){
            sectionDescription = "other";
            otherSection = "other";
        }else if(typeof item.section !== "undefined" && ($.isNumeric(item.section) == true && item.section > 0)){
            sectionDescription = item.section_description;
        }else if(typeof item.section !== "undefined" && ($.isNumeric(item.section) == false && item.section !== "other")){
            sectionId = "other";
            sectionDescription = "other";
            otherSection = item.other_section;
        }

        var _project = (item.project == 'other' && item.description == null) ? item.project : item.project_description;

        var requestedByOption = new Option(item.prepared_by_name, item.prepared_by, true, true);
        var purposeOption = new Option(item.purpose, item.purpose, true, true);
        var projectOption = new Option(_project, item.project, true, true);
        var sectionOption = new Option(sectionDescription, sectionId, true, true);
        var deliveryOption = new Option(item.delivery_location, item.delivery_location, true, true);

        var boqmOption = item.boqm_id != 0 ? new Option(item.project_site, item.boqm_id, true, true) : new Option('Select an Option', '', true, true);

        var _tempRequest = leftColumnPane.find("select#requested_by").empty().html(requestedByOption);
        var _tempPurpose = leftColumnPane.find("select#purpose_item").empty().html(purposeOption);
        var _tempProject = leftColumnPane.find("select#project").empty().html(projectOption);
        var _tempSection = leftColumnPane.find("select#section").empty().html(sectionOption);
        var _tempLocation = leftColumnPane.find("select#delivery_location").empty().html(deliveryOption);
        var _tempBoqm = leftColumnPane.find("select#boqm").empty().html(boqmOption);

        var parentDivSection = $(_tempSection).parent("div");
        var tempTextAreaSection = parentDivSection.find("textarea#other_section");
        var tempSelectSubSection = parentDivSection.find("select#sub_section");
        if(hasOtherSection){
            if(isTextarea){
                var isDisable = item.boqm_id != 0 ? 'disabled' : '';
                parentDivSection.append("<textarea id='other_section' name='other_section' class='form-control temp-other_control' style='resize: vertical; min-height: 120px;' rows='5' data-validation='required' "+isDisable+">"+otherSection+"</textarea>");
            }else{
                tempTextAreaSection.remove();
                $.ajax({
                    url: "<?php echo site_url("section/get_parent_section_by_id"); ?>"+"/"+sectionId,
                    dataType: "json",
                    success: function(json){
                        if(json.response){
                            if(typeof tempSelectSubSection !== "undefined" && tempSelectSubSection.length == 0){
                                var isDisable = item.boqm_id != 0 ? 'disabled' : '';
                                parentDivSection.append("<select id='sub_section' name='other_section[]' class='form-control' multiple data-validation='required' "+isDisable+" />");
                            }
                            parentDivSection.find("select#sub_section").select2({
                                containerCssClass: "font-control temp-other_control",
                                width: "100%",
                                placeholder: "Select an option",
                                ajax: {
                                    url: "<?php echo site_url("section/get_parent_section_data"); ?>",
                                    global: false,
                                    dataType: "json",
                                    delay: "250",
                                    data: function (params) {
                                        params.parent_id = sectionId;
                                        return params;
                                    }
                                }
                            });
                            if(item.arr_sub_section == true){
                                var subId = item.other_section;
                                var subDesc = item.other_section_description;
                                var _tempSubSection = leftColumnPane.find("select#sub_section");
                                _tempSubSection.empty();
                                $.each(subId, function(i, v){
                                    var subSectionOption = new Option(subDesc[i], v, true, true);
                                    _tempSubSection.append(subSectionOption);
                                });
                                _tempSubSection.trigger("change");
                            }

                        }else{
                            parentDivSection.find("select#sub_section")
                            .empty()
                            .select2()
                            .select2("destroy")
                            .remove();
                        }
                    }
                });
            }
        }

        var parentDivProject = $(_tempProject).parent("div");
        var tempTextAreaProject = parentDivProject.find("textarea#other_project");
        if(tempProject == "other" && tempTextAreaProject.length == 0){
            var isDisable = item.boqm_id != 0 ? 'disabled' : '';
            parentDivProject.append("<textarea id='other_project' name='other_project' class='form-control temp-other_control' style='resize: vertical; min-height: 120px;' rows='5' data-validation='required' "+isDisable+">"+otherProject+"</textarea>");
        }else{
            tempTextAreaProject.remove();
        }

        var parentDivLocation = $(_tempLocation).parent("div");
        var tempTextAreaLocation = parentDivLocation.find("textarea#other_location");
        if(tempDeliveryLocation == "other" && tempTextAreaLocation.length == 0){
            var isDisable = item.boqm_id != 0 ? 'disabled' : '';
            parentDivLocation.append("<textarea id='other_location' name='other_location' class='form-control temp-other_control' style='resize: vertical; min-height: 120px;' rows='5' data-validation='required' "+isDisable+">"+otherLocation+"</textarea>");
        }else{
            tempTextAreaLocation.remove();
        }
        setTimeout(function(){
            if(item.isUrgent == "0" || item.isUrgent == null){
                var rsNeeded = $(".dt_rsneeded");
                if(typeof rsNeeded !== "undefined"){
                    var d = new Date();
                    var y = d.getFullYear();
                    var m = d.getMonth()+1;
                    var t = d.getDate();

                    var datesArray = [];
                    for(var i=0; i<=6; i++){
                        var tempDate = new Date(y, m - 1, t+i);
                        datesArray.push(tempDate);
                    }
                    var tempMinDate = moment(new Date(y, m - 1, t+7));

                    rsNeeded.find("#urgency_date").prop("disabled", false);
                    rsNeeded.datetimepicker({
                        format: "MMM DD, YYYY",
                        locale: "en",
                        allowInputToggle: true,
                        // minDate: tempMinDate,
                        disabledDates: datesArray,
                    });
                    rsNeeded.find("#urgency_date").val(item.urgency_date);
                }
            }

            var rsReceived = $(".dt_received");
            rsReceived.find("#date_received").prop("disabled", false);
            rsReceived.datetimepicker({
                format: "MMM DD, YYYY",
                locale: "en",
                allowInputToggle: true,
                maxDate: moment().add(7, 'days')
            });
            rsNeeded.find("#date_received").val(item.date_received);
        }, 500);
    }
});
var vmRightPane = new Vue({
    el: "#col-right_pane",
    data: { right_pane: _tempData, log_count: 0, logs: {} },
    methods: {
        getStatusClass: function(){
            var tempState = "text-warning";
            var data = this.right_pane;
            if(typeof data.status !== "undefined"){
                var tempx = data.status;
                tempx = tempx.toLowerCase();

                switch (tempx) {
                    case "for verification" || "pending":
                    tempState = "text-warning";
                    break;
                    case "in progress":
                    tempState = "font-purple-sharp";
                    break;
                    case "completed":
                    tempState = "text-success";
                    break;
                    default:
                    tempState = "text-warning";
                    break;
                }
            }

            return tempState;
        }
    }
});

var backToRequestListing = function(){
    window.location.href = "<?php echo site_url('request/index'); ?>";
}

var dtImagesTable = function(){
    imagesTable = $("#table-item_images").DataTable({
        dom: 'frtlip',
        serverSide: true,
        processing: true,
        ordering: false,
        ajax: {
            url: "<?php echo site_url("mrsdetails/request_item_image_listing"); ?>",
            type: "post",
            global: false,
            data: function(d){
                d.id = _tempData.id;
                return d;
            }
        }, columns: [
            { title: "image", data: "image_thumbnail", width: "1%", className: "text-center", 
                render: function(data, type, row){
                    return `<a href="`+row.image_filename+`" data-lightbox="image-7904" data-title="`+row.image_title+`">
                    <img src="`+data+`" width="35" height="35" />
                    </a>`;
                }
            },
            { title: "filename", data: "image_title", width: "20%", 
                render: function(data, type, row){
                    return `<div class="custom-content">
                    <p>`+data+`</p>
                    </div>`;
                }
            },
            { title: "item name", data: "item_name", width: "61%",
                render: function(data, type, row){
                    var tempStockCode = (row.itemcode)? row.itemcode: "NO STOCK CODE";
                    return `<div class="custom-content">
                    <p>`+data+`</p>
                    <p>`+tempStockCode+`</p>
                    </div>`;
                }
            },
            { title: "Uploaded By", data: "uploaded_by", width: "15%",
                render: function(data, type, row){
                    return `<div class="custom-content">
                    <p>`+data+`</p>
                    <p>`+row.uploaded_at+`</p>
                    </div>`;
                }
            },
            { title: "action", width: "2%", className: "text-center",
                render: function(data, type, row){ 
                    return "<button class='btn btn-sm red' onclick='removeUploadedImage("+row.id+")'><i class='fa fa-trash'></i></button>";
                }
            },
        ],
    });
}

var dtTable = function(){
    tempTable = $("#table-request_item").DataTable({
    dom: '<"#toolbar-request_item.dt_request-item toolbar">frtlip',
    serverSide: true,
    processing: true,
    ordering: false,
    ajax: {
        url: "<?php echo site_url("mrsdetails/request_item_listing"); ?>",
        type: "post",
        data: function(d){
            d.id = _tempData.id;
            return d;
        }
    },
    columns: [
        { className : "details-control", width: "5%" },
        { data: "item_name", width: "50%" },
        { data: "item_status", width: "10%", className: "text-center" },
        { data: "needed_date", width: "15%", className: "text-center" },
        { data: "qty", width: "10%", className: "text-center", orderable: false },
        { data: "unit", width: "5%", className: "text-center" },
        { width: "5%", className: "text-center" },
    ],
    columnDefs: [{
        targets: 0,
        orderable: false,
        defaultContent: "",
    },{
        data: "item_name",
        targets: 1,
        orderable: false, 
        defaultContent: "",
        render: function(data, type, row){
            var tempItemCode = (typeof row.itemcode !== "undefined" && row.itemcode)? row.itemcode: "No stock code";
            var html = "";
            html += "<div class='custom-content'>";
            html += "<p>"+data+"</p>";
            html += "<p>"+tempItemCode+"</p>";
            html += "</div>";
            return html;
        }
    },{
        data: "item_status",
        targets: 2,
        orderable: false, 
        defaultContent: "",
        render: function(data, type, row){
            var tempClass = "badge temp--badge badge-warning";
            data = data.toLowerCase();
            switch(data){
                case "onhand": tempClass = "badge temp--badge badge-success"; break;
                case "no stock": tempClass = "badge temp--badge badge-danger"; break;
                case "for canvassing": tempClass = "badge temp--badge badge-primary"; break;
                case "pending": tempClass = "badge temp--badge badge-warning"; break;
                case "cancelled": tempClass = "badge temp--badge badge-danger"; break;
                case "done po": tempClass = "badge temp--badge badge-success"; break;
                default: tempClass = "badge temp--badge badge-warning"; break;
            }
            var html = "";
            html += "<span class='"+tempClass+"'>"+data+"</span>";
            return html;
        }
    },{
        defaultContent: "",
        targets: -1,
        orderable: false,
        render: function(data, type, row){
            var rowStatus = row.item_status;
            var isEditable = _tempData.is_editable;
            var tempStatus = _tempData.status;
            var tempId = _tempData.id;

            tempId = (typeof _tempData.id !== "undefined" && _tempData.id)? _tempData.id: 0;
            var html = "";
            var _tempButton = "";
            html += "<div class='btn-group'>";
            html += "<a class='btn btn-success btn-sm dropdown-toggle' data-toggle='dropdown' href='javascript:void(0);'>";
            html += "<span class='drop-text'>Action</span>";
            html += "<i class='fa fa-angle-down'></i></a>";
            html += "<ul class='dropdown-menu'>";
            /*** _tempButton += "<li><a href='javascript:void(0);' onclick='getCurrentItemComments("+tempId+","+row.id+")'><i class='fa fa-comments-o'></i> Comment</a></li>"; ***/
            /*** if(typeof tempStatus !== "undefined" && (tempStatus !== "FOR VERIFICATION" || tempStatus !== "PENDING")){
                _tempButton += "<li><a href='javascript:void(0);' onclick='updateModalTrigger("+row.id+")'><i class='fa fa-edit'></i> Update</a></li>";
            } ***/
            if(typeof tempStatus !== "undefined" && (tempStatus !== "CANCELLED" || tempStatus == "Done PO") && 
            typeof rowStatus !== "undefined" && (rowStatus !== "CANCELLED" || rowStatus == "Done PO") && 
            typeof isEditable !== "undefined" && isEditable == true){
                _tempButton += "<li><a href='javascript:void(0);' onclick='attachmentImageTrigger("+row.id+")'><i class='fa fa-file-image-o'></i> Attach Image</a></li>";
            }
            // if(typeof tempStatus !== "undefined" && (tempStatus !== "CANCELLED" || tempStatus !== "Done PO") && 
            // typeof rowStatus !== "undefined" && (rowStatus !== "CANCELLED" || rowStatus == "PR For Approval" || rowStatus == "PO For Approval" ) && 
            // typeof isEditable !== "undefined" && isEditable == true){
            //     _tempButton += "<li><a href='javascript:void(0);' onclick='cancelPrItemModalTrigger("+row.id+")'><i class='fa fa-ban'></i> Cancel PO</a></li>";
            // }
            if (typeof rowStatus !== 'undefined' && (rowStatus.toUpperCase() == 'PR FOR APPROVAL' || rowStatus.toUpperCase() == "PO FOR APPROVAL") && typeof isEditable !== "undefined" && isEditable == true) {
                _tempButton += "<li><a href='javascript:void(0);' onclick='cancelPrItemModalTrigger("+row.id+")'><i class='fa fa-ban'></i> Cancel PO</a></li>";
            }

            if(typeof tempStatus !== "undefined" && (tempStatus == "FOR VERIFICATION" || tempStatus == "PENDING" || tempStatus == 'IN PROGRESS')){
                if(typeof isEditable !== "undefined" && isEditable == true){
                    /* user and requestor section */
                    _tempButton += "<li><a href='javascript:void(0);' onclick='updateModalTrigger("+row.id+")'><i class='fa fa-edit'></i> Edit</a></li>";
                    _tempButton += "<li><a href='javascript:void(0);' onclick='cancelModalTrigger("+row.id+")'><i class='fa fa-ban'></i> Cancel</a></li>";
                }
                if(_warehouseRequestItemVerification && (typeof rowStatus !== "undefined" && (rowStatus == "FOR VERIFICATION" || rowStatus == "PENDING" || rowStatus == 'IN PROGRESS'))){
                    /* validator section */
                    _tempButton += "<li><a href='javascript:void(0);' onclick='onHandModalTrigger("+row.id+")'><i class='fa fa-thumbs-o-up'></i> On-hand</a></li>";
                    _tempButton += "<li><a href='javascript:void(0);' onclick='noStockModalTrigger("+row.id+")'><i class='fa fa-thumbs-o-down'></i> No Stock</a></li>";
                }
                if(_requestItemVerification && (typeof rowStatus !== "undefined" && rowStatus == "NO STOCK")){
                    _tempButton += "<li><a href='javascript:void(0);' onclick='verifyModalTrigger("+row.id+")'><i class='fa fa-edit'></i> For Canvassing</a></li>";
                }
                if(_requestItemVerification && (typeof rowStatus !== "undefined" && (rowStatus == "FOR VERIFICATION"|| rowStatus == "PENDING" || rowStatus == 'IN PROGRESS'))){
                    _tempButton += "<li class='divider'></li>";
                    _tempButton += "<li><a href='javascript:void(0);' onclick='confirmRemoveItem("+row.id+")'><i class='fa fa-trash'></i> Remove</a></li>";
                }
            }
            if(_tempButton){
                html += _tempButton;
            }
            html += "</ul>";
            html += "</div>";

            if(_tempButton == "" && (rowStatus !== "FOR VERIFICATION" || rowStatus !== "PENDING" || rowStatus !== "NO STOCK")){ html = "---"; }
            else if(rowStatus == "CANCELLED" || rowStatus == "Done PO" || rowStatus == 'Received'){ html = '<span class="fa fa-lock" style="font-size:20px !important"></span>'; }
            return html;
        }
    }],
        drawCallback: function(){
            var isEditable = _tempData.is_editable;
            var tempStatus = _tempData.status;
            if((typeof isEditable !== "undefined" && isEditable == true) && (typeof tempStatus !== "undefined" && (tempStatus == "FOR VERIFICATION" || tempStatus == "PENDING" || tempStatus == 'IN PROGRESS'))){
                var tempId = (typeof _tempData.id !== "undefined")? _tempData.id: 0;
                var toolbar = jQuery("#toolbar-request_item");
                toolbar.empty().append("<div class='toolbar-actions'><button type='button' class='btn btn-primary' onClick='modalAdditem("+tempId+")'><i class='fa fa-plus'></i> Add Item</button></div>");
            }
        }
    });

    var detailRows = [];
    $('#table-request_item tbody').on( 'click', 'tr td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = tempTable.row( tr );
        var idx = $.inArray( tr.attr('id'), detailRows );
        if ( row.child.isShown() ) {
            tr.removeClass( 'details' );
            row.child.hide();
            detailRows.splice( idx, 1 );
        }else{
            tr.addClass( 'details' );
            row.child( format( row.data() ) ).show();
            if ( idx === -1 ) {
                detailRows.push( tr.attr('id') );
            }
        }
    });

    tempTable.on( 'draw', function () {
        $.each( detailRows, function ( i, id ) {
            $('#'+id+' td.details-control').trigger('click');
        } );
    });
}

var dtAttachmentTable = function(){
    var _tempColumns = [
        { data: "filename", width: "*", title: "Filename" },
        { data: null, width: "5%", title: "Action", className: "text-center" }
    ];
    var _tempColumnDefs = [
        { defaultContent: "", orderable: false },
        {
            targets: 0, 
            data: "filename",
            render: function(data, type, row){
                var html = "";
                html += "<div class='custom-content'>";
                html += "<p>"+data+"</p>";
                html += "<p>"+row.description+"</p>";
                html += "</div>";
                return html;
            }
        },
        { targets: -1, defaultContent: "", orderable: false, 
        render: function(data, type, row){
                return "<button type='button' class='btn btn-sm btn-danger'><i class='fa fa-trash'></i></button>";
            }
        }  
    ];

    var tempStatus = _tempData.status;
    var isEditable = _tempData.is_editable;

    if((_requestItemVerification == true && isEditable == false) && (typeof tempStatus !== "undefined" && (tempStatus == "PENDING" || tempStatus == "FOR VERIFICATION"))){
        _tempColumns = [
            { data: "filename", width: "100%", title: "Filename" }
        ];
        _tempColumnDefs = [{
                targets: 0, 
                data: "filename",
                render: function(data, type, row){
                    var html = "";
                    html += "<div class='custom-content'>";
                    html += "<p>"+data+"</p>";
                    html += "<p>"+row.description+"</p>";
                    html += "</div>";
                    return html;
                }
            },{ defaultContent: "", orderable: false }  
        ];
    }else if(typeof tempStatus !== "undefined" && (tempStatus !== "PENDING" || tempStatus !== "FOR VERIFICATION")){
        _tempColumns = [
            { data: "filename", width: "100%", title: "Filename" }
        ];
        _tempColumnDefs = [{
                targets: 0, 
                data: "filename",
                render: function(data, type, row){
                    var html = "";
                    html += "<div class='custom-content'>";
                    html += "<p>"+data+"</p>";
                    html += "<p>"+row.description+"</p>";
                    html += "</div>";
                    return html;
                }
            },{ 
                defaultContent: "", 
                orderable: false
            }  
        ];
    }

    attachmentTable = $("#table-request_item_attachment").DataTable({
        dom: "ftp",
        serverSide: true,
        processing: true,
        ordering: false,
        ajax: {
            url: "<?php echo site_url("mrsdetails/request_item_attachments"); ?>",
            type: "post",
            data: function(d){
                d.id = _tempData.id;
                return d;
            }
        },
        columns: _tempColumns,
        columnDefs: _tempColumnDefs,
        scrollY: '35vh',
        scrollCollapse: true,
        paging: false
    });
}

var dtLogTable = function(){
    tempLogTable = $("#table-request_item_log").DataTable({
        dom: 'frtlip',
        serverSide: true,
        processing: true,
        ordering: false,
        ajax: {
            url: "<?php echo site_url("mrsdetails/request_item_log"); ?>",
            type: "post",
            data: function(d){
                d.id = _tempData.id;
                return d;
            }
        },
        columns: [
            { data: "notification", width: "60%" },
            { data: "employee_name", width: "25%" },
            { data: "created_at", width: "15%", className: "text-center" },
        ],
        columnDefs: [
          { defaultContent: "", orderable: false }  
        ]
    });
}

function format ( d ) {
    var _html = "";
    _html += "<div class='row'>";
    _html += "<div class='col-2 col-md-2'><div class='form-group'><label><strong>Category</strong></label><p><small>"+d.category+"</small></p></div></div>";
    _html += "<div class='col-2 col-md-2'><div class='form-group'><label><strong>Urgency</strong></label><p><small>"+d.urgency+"</small></p></div></div>";
    if(typeof d.urgency !== "undefined" && d.urgency == "Urgent"){
    _html += "<div class='col-2 col-md-2'><div class='form-group'><label><strong>Urgency Type</strong></label><p><small>"+d.urgency_type+"</small></p></div></div>";
    _html += "<div class='col-8 col-md-6'><div class='form-group'><label><strong>Specification</strong></label><p><small>"+d.specs+"</small></p></div></div>";
    }else{
    _html += "<div class='col-8 col-md-8'><div class='form-group'><label><strong>Specification</strong></label><p><small>"+d.specs+"</small></p></div></div>";
    }
    _html += "</div>";
    return _html;
}

var attachmentImageTrigger = function(id){
    if(id){
        $.ajax({
            url: "<?php echo site_url('mrsdetails/modal_attachment_image'); ?>"+"/"+id,
            dataType: "json",
            success: function(json){
                if(json.response){
                    var modalTempContent = tempModalWindow.find(".modal-content");
                    if(typeof modalTempContent !== "undefined"){
                        modalTempContent.empty().append(json.html);
                        fileUploadAttachmentImage(json.id, json.mrshead_id, json.url);
                        tempModalWindow.modal("show");
                    }
                }
            }
        });
    }
}

var confirmRemoveItem = function(id){
    if(id){
        $.ajax({
            url: "<?php echo site_url('mrsdetails/confirm_temp_item_removal'); ?>"+"/"+id,
            dataType: "json",
            success: function(json){
                if(json.response){
                    var modalTempContent = tempModalWindow.find(".modal-content");
                    if(typeof modalTempContent !== "undefined"){
                        modalTempContent.empty().append(json.html);
                        tempModalWindow.modal("show");
                    }
                }
            }
        });
    }
}

var onHandModalTrigger = function(id){
    if(id){
        $.ajax({
            url: "<?php echo site_url('mrsdetails/get_modal_onhand_request'); ?>"+"/"+id,
            dataType: "json",
            success: function(json){
                if(json.response){
                    var modalTempContent = tempModalWindow.find(".modal-content");
                    if(typeof modalTempContent !== "undefined"){
                        modalTempContent.empty().append(json.html);
                        tempModalWindow.modal("show");
                    }
                }
            }
        });
    }
}

var noStockModalTrigger = function(id){
    if(id){
        $.ajax({
            url: "<?php echo site_url('mrsdetails/get_modal_no_stock_request'); ?>"+"/"+id,
            dataType: "json",
            success: function(json){
                if(json.response){
                    var modalTempContent = tempModalWindow.find(".modal-content");
                    if(typeof modalTempContent !== "undefined"){
                        modalTempContent.empty().append(json.html);
                        tempModalWindow.modal("show");
                    }
                }
            }
        });
    }
}

var verifyModalTrigger = function(mrsid){
    $.ajax({
        url: "<?php echo site_url("mrsdetails/get_modal_request_verification"); ?>"+"/"+mrsid,
        dataType: "json",
        success: function(json){
            if(json.response){
                var tempJsonData = json.data;
                var tempComments = json.comments;
                vmVerifyRequestItem.items = Object.assign({}, tempJsonData);

                if(tempComments.response){
                    vmVerifyRequestItem.conversation = Object.assign({}, tempComments.data);
                }
                verifyRequestItemModalWindow.modal("show");
            }
        }
    });
}

var conversationModalTrigger = function(mrsid){
    $.ajax({
        url: "<?php echo site_url("mrsdetails/get_modal_request_conversation"); ?>"+"/"+mrsid,
        dataType: "json",
        success: function(json){
            if(json.response){

            }
        }
    });
}

var cancelPrItemModalTrigger = function(mrsid){
    $.ajax({
        url: "<?php echo site_url("mrsdetails/get_modal_request_update"); ?>"+"/"+mrsid,
        dataType: "json",
        success: function(json){
            if(json.response){
                vmTempCancelPrRequest.row = Object.assign({}, json.data);
                $("#modal_cancel_pr_request").modal("show");
            }
        }
    });
}

var cancelModalTrigger = function(mrsid){
    $.ajax({
        url: "<?php echo site_url("mrsdetails/get_modal_request_update"); ?>"+"/"+mrsid,
        dataType: "json",
        success: function(json){
            if(json.response){
                vmTempCancelRequest.row = Object.assign({}, json.data);
                $("#modal_cancel_request").modal("show");
            }
        }
    });
}

var updateModalTrigger = function(mrsid){
    $.ajax({
        url: "<?php echo site_url("mrsdetails/get_modal_request_update"); ?>"+"/"+mrsid,
        dataType: "json",
        success: function(json){
            if(json.response){
                var tempJsonData = json.data;
                _tempRegular = (tempJsonData.urgent == "Regular")? tempJsonData.date_needed: "";
                
                vmUpdateRequestItem.items = Object.assign({}, tempJsonData);
                /*** update_search_item(editRequestItemModalWindow);
                addItemModalDate(tempJsonData.date_needed, editRequestItemModalWindow); ***/
                
                var modalContent = editRequestItemModalWindow.find(".modal-content");
                var tempText0 = (tempJsonData.itemcode)? tempJsonData.itemcode+ " | "+tempJsonData.description : tempJsonData.description;
                var tempItem0 = new Option(tempText0, tempJsonData.description, true, true);
                modalContent.find("#description").empty().html(tempItem0);

                var tempText1 = tempJsonData.category;
                var tempItem1 = new Option(tempText1, tempJsonData.category, true, true);
                modalContent.find("#category").empty().html(tempItem1);
                
                if(typeof modalContent !== "undefined" && typeof tempJsonData.date_needed !== "undefined"){
                    var category = modalContent.find("#category");
                    var itemName = modalContent.find("#description");

                    if(typeof category !== "undefined"){
                        category.select2({
                            width: "100%", 
                            dropdownParent: editRequestItemModalWindow, 
                            placeholder: "Select an option",
                            ajax: {
                                global: false,
                                url: "<?php echo site_url('mrsdetails/get_select2_category'); ?>",
                                dataType: "json",
                                delay: 250,
                                processResults: function (data) {
                                    return data;
                                }
                            }
                        }).on("select2:select", function(e){
                            var data = e.params.data;
                            if(typeof data.category_id !== "undefined"){
                                vmUpdateRequestItem.items = Object.assign({}, vmUpdateRequestItem.items,  { category_id: data.category_id });
                            }
                        });
                    }
                    if(typeof itemName !== "undefined"){
                        itemName.select2({
                            width: "100%", 
                            dropdownParent: editRequestItemModalWindow, 
                            placeholder: "Select an option",
                            ajax: {
                                global: false,
                                url: "<?php echo site_url('inventoryitems/get_select2_items'); ?>",
                                dataType: "json",
                                delay: 250,
                                processResults: function (data) {
                                    return data;
                                }
                            }
                        }).on("select2:select", function(e){
                            var currentSelect2 = $(e.target);
                            var data = e.params.data;
                            var tempX = new Option(data.text, data.id, true, true);
                            currentSelect2.empty();
                            setTimeout(() => {
                                currentSelect2.html(tempX);                            
                            }, 200);

                            if(typeof data.itemcode !== "undefined" && data.itemcode){
                                editRequestItemModalWindow.find("#itemcode").val(data.itemcode);
                            }
                            if(typeof data.item_id !== "undefined" && data.item_id){
                                editRequestItemModalWindow.find("#item_id").val(data.item_id);
                            }
                            if(typeof data.unit !== "undefined" && data.unit){
                                editRequestItemModalWindow.find("#unit").val(data.unit);
                            }
                            editRequestItemModalWindow.find("#category").empty();
                            if((typeof data.category_id !== "undefined" && data.category_id !== 0) 
                            && (typeof data.category_desc !== "undefined" && data.category_desc)){
                                var tempCat = new Option(data.category_desc, data.category_desc, true, true);
                                editRequestItemModalWindow.find("#category").html(tempCat);
                                editRequestItemModalWindow.find("#category_id").val(data.category_id);
                            }
                        });
                    }

                    /*** var tempSelect2 = modalContent.find(".form-control.select2");
                    if(typeof tempSelect2 !== "undefined"){
                        var temp_select = tempSelect2.select2({ width: "100%", dropdownParent: editRequestItemModalWindow, placeholder: "Select an option" });
                        var urgency = modalContent.find("#urgent");
                        var urgencyType = modalContent.find("#urgent_type");
                        var neededDate = modalContent.find("#date_needed");
                        if(typeof urgency !== "undefined"){
                            urgency.on('select2:select', function (e) {
                                var data = e.params.data;
                                if(typeof data.id !== "undefined"){
                                    var tempUrgency = data.id;
                                    var tempUrgencyType = modalContent.find("#urgent_type");
                                    if(tempUrgency == "Urgent"){
                                        if(typeof tempUrgencyType !== "undefined"){
                                            tempUrgencyType.prop("disabled", false);
                                        }
                                        if(typeof neededDate !== "undefined"){
                                            vmUpdateRequestItem.items = Object.assign({}, vmUpdateRequestItem.items, { date_needed: "" });
                                            neededDate.prop("disabled", true);
                                        }
                                    }else{
                                        if(typeof tempUrgencyType !== "undefined"){
                                            tempUrgencyType.val("").trigger("change");
                                            tempUrgencyType.prop("disabled", true);
                                        }
                                        if(typeof neededDate !== "undefined"){
                                            vmUpdateRequestItem.items = Object.assign({}, vmUpdateRequestItem.items, { date_needed: _tempRegular });
                                            neededDate.prop("disabled", false);
                                        }
                                    }
                                    $(e.target).valid();
                                }

                                setTimeout(function(){
                                    var tempDateNeeded = neededDate.val();
                                    var xtemp = moment(tempDateNeeded).format("MMM DD, YYYY");
                                    var xtempIsValid = moment(xtemp).isValid();
                                    if(xtempIsValid){
                                        neededDate.val(xtemp);
                                    }
                                }, 100);
                            });
                        }
                        if(typeof urgencyType !== "undefined"){
                            urgencyType.on('select2:select', function (e) {
                                $(e.target).valid();
                            });
                        }

                        temp_select.on('select2:select', function (e){
                            var tempName = $(e.target).attr("name");
                            var tempValue = $(e.target).val();

                            if(typeof tempName !== "undefined" && typeof tempValue !== "undefined"){
                                var tempDatax = { [tempName]: tempValue };
                                vmUpdateRequestItem.items = Object.assign({}, vmUpdateRequestItem.items, tempDatax);
                            }
                        });

                        setTimeout(function(){
                            var _dateNeeded = modalContent.find("#date_needed");
                            var isUrgent = tempJsonData.urgent;

                            if(typeof _dateNeeded !=="undefined"){
                                if(typeof isUrgent != "undefined" && isUrgent == "Urgent"){
                                    _dateNeeded.val("");
                                    _dateNeeded.prop("disabled", true);
                                }else{
                                    _dateNeeded.prop("disabled", false);
                                }
                            }
                            temp_select.trigger("change");
                        }, 200);
                    } ***/
                }
                inputFieldDoneTypingScript();
                validateUpdateRequestItem();
                editRequestItemModalWindow.modal("show");
            }
        }
    });
}

var modalAdditem = function($id=null){
    $.ajax({
        url: "<?php echo site_url('mrsdetails/get_modal_request'); ?>"+"/"+$id,
        dataType: "json",
        success: function(json){
            if(json.response){
                var modalContent = tempModalWindow.find(".modal-content");
                modalContent.empty().html(json.html);
                tempModalWindow.modal("show");
                validateAddRequestItem();
                /*** search_item();
                addItemModalDate(); ***/

                var tempSelect2 = modalContent.find(".form-control.select2");
                if(typeof tempSelect2 !== "undefined"){
                    var temp_select = tempSelect2.select2({ width: "100%", dropdownParent: tempModalWindow, placeholder: "Select an option" });
                }

                var category = modalContent.find("#category");
                var urgency = modalContent.find("#urgency");
                var urgencyType = modalContent.find("#urgency_type");
                var itemName = modalContent.find("#item_name");

                if(typeof urgency !== "undefined"){
                    urgency.on('select2:select', function (e) {
                        var data = e.params.data;
                        if(typeof data.id !== "undefined"){
                            var tempUrgency = data.id;
                            var tempUrgencyType = modalContent.find("#urgency_type");
                            var neededDate = modalContent.find("#needed_date");
                            if(tempUrgency == "Urgent"){
                                if(typeof tempUrgencyType !== "undefined"){
                                    tempUrgencyType.prop("disabled", false);
                                }
                                if(typeof neededDate !== "undefined"){
                                    neededDate.val("");
                                    neededDate.prop("disabled", true);
                                }
                            }else{
                                if(typeof tempUrgencyType !== "undefined"){
                                    tempUrgencyType.val("").trigger("change");
                                    tempUrgencyType.prop("disabled", true);
                                }
                                if(typeof neededDate !== "undefined"){
                                    neededDate.prop("disabled", false);
                                }
                            }
                            $(e.target).valid();
                        }
                    });
                }
                if(typeof urgencyType !== "undefined"){
                    urgencyType.on('select2:select', function (e) {
                        $(e.target).valid();
                    });
                }

                if(typeof category !== "undefined"){
                        category.select2({
                            width: "100%", 
                            dropdownParent: tempModalWindow, 
                            placeholder: "Select an option",
                            ajax: {
                                global: false,
                                url: "<?php echo site_url('mrsdetails/get_select2_category'); ?>",
                                dataType: "json",
                                delay: 250,
                                processResults: function (data) {
                                    return data;
                                }
                            }
                        }).on("select2:select", function(e){
                            var data = e.params.data;
                            if(typeof data.category_id !== "undefined"){
                                var tempCategoryId = modalContent.find("#category_id");
                                tempCategoryId.val(data.category_id);
                            }
                        });
                    }
                    if(typeof itemName !== "undefined"){
                        itemName.select2({
                            width: "100%", 
                            dropdownParent: tempModalWindow, 
                            placeholder: "Select an option",
                            ajax: {
                                global: false,
                                url: "<?php echo site_url('inventoryitems/get_select2_items'); ?>",
                                dataType: "json",
                                delay: 250,
                                processResults: function (data) {
                                    return data;
                                }
                            }
                        }).on("select2:select", function(e){
                            var data = e.params.data;
                            if(typeof data.itemcode !== "undefined" && data.itemcode){
                                tempModalWindow.find("#itemcode").val(data.itemcode);
                            }
                            if(typeof data.item_id !== "undefined" && data.item_id){
                                tempModalWindow.find("#item_id").val(data.item_id);
                            }
                            if(typeof data.unit !== "undefined" && data.unit){
                                tempModalWindow.find("#unit").val(data.unit);
                            }
                            tempModalWindow.find("#category").empty();
                            if((typeof data.category_id !== "undefined" && data.category_id !== 0) 
                            && (typeof data.category_desc !== "undefined" && data.category_desc)){
                                var tempCat = new Option(data.category_desc, data.category_desc, true, true);
                                tempModalWindow.find("#category").html(tempCat);
                                tempModalWindow.find("#category_id").val(data.category_id);
                            }
                        });
                    }
            }
        }
    });
}

var search_item = function(){
	$("#item_name").autocomplete({
        source: function(request, response) {
		 $.ajax({
			 url: "<?php echo site_url('Inventoryitems/searchitem'); ?>",
			 type: "POST",
			 data: request,
			 global: false,
			 dataType: "json",
			 success: function(data) {
				 var resp = $.map(data, function(obj) {
                     return {
                         label: obj.item_description,
                         value: obj.item_description,
                         unit: obj.uom,
                         item_code: obj.inventorycode,
                     }
				 });
				 response(resp.slice(0, 100));
			 }
		 });
        }, select: function (event, ui) {
            var uom = ui.item.unit;
            var itemCode = ui.item.item_code;
            itemCode = (itemCode)? itemCode: "";
            
            var tempUom = tempModalWindow.find("#unit");
            var tempItemCode = tempModalWindow.find("#itemcode");

            if(typeof tempItemCode !== "undefined"){
                tempItemCode.val(itemCode);
            }
            if(typeof tempUom !== "undefined"){
                tempUom.val(uom);
                tempUom.valid();
            }
        },
        appendTo: "#tempSearchList",
        minLength: 2,
        scroll:true
	});
}

var update_search_item = function(modalWindow=null){
    var modalWindowObject = (modalWindow)? modalWindow: tempModalWindow;
    var tempSearchField = (modalWindow)? modalWindow.find("#description"): tempModalWindow.find("#description");
    if(typeof tempSearchField !== "undefined"){
	    tempSearchField.autocomplete({
            source: function(request, response) {
            $.ajax({
                url: "<?php echo site_url('Inventoryitems/searchitem'); ?>",
                type: "POST",
                data: request,
                global: false,
                dataType: "json",
                success: function(data) {
                    var resp = $.map(data, function(obj) {
                        return {
                            label: obj.item_description,
                            value: obj.item_description,
                            unit: obj.uom,
                            item_code: obj.inventorycode,
                        }
                    });
                    response(resp.slice(0, 100));
                }
            });
            }, select: function (event, ui) {
                var description = ui.item.value;
                var uom = ui.item.unit;
                var itemCode = ui.item.item_code;
                itemCode = (itemCode)? itemCode: "";
                
                var tempUom = modalWindowObject.find("#uom");
                var tempItemCode = modalWindowObject.find("#itemcode");

                if(typeof tempItemCode !== "undefined"){
                    tempItemCode.val(itemCode);
                }
                if(typeof tempUom !== "undefined"){
                    tempUom.val(uom);
                    tempUom.valid();
                }

                vmUpdateRequestItem.items = Object.assign({}, vmUpdateRequestItem.items, { description: description, uom: uom, itemcode: itemCode });
            },
            appendTo: "#tempSearchList",
            minLength: 2,
            scroll:true
        });
    }
}

var validateUpdateRequestForm = function(){
    $.validate({
        form: "#form-request_item_form",
        lang: "en",
        scrollToTopOnError : false,
        onSuccess: function (form) {
        var currentForm = form[0];
        var formUrl = currentForm.action;
        var formData = $(currentForm).serialize();
        
        var requestItemCount = tempTable.data().count();
        if(requestItemCount > 0){
            $.ajax({
                url: formUrl,
                type: "post",
                dataType: "json",
                data: formData,
                beforeSend: function () {
                $(currentForm)
                    .find(".btn-submit")
                    .addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                },
                success: function (json) {
                if (json.response) {
                    tempLogTable.ajax.reload();
                    toastr.success(
                    json.toastr_msg,
                    "Request Item Form - Update",
                    5000
                    );
                    vmData.item = Object.assign({}, json.data);
                    $("#requestItemSubmit").prop('disabled', false);
                    // location.reload(); //added for reloading of page
                } else {
                    toastr.error(
                    json.toastr_msg,
                    "Request Item Form - Update",
                    5000
                    );
                    $("#requestItemSubmit").prop('disabled', false);
                }
                getActivityLog();
                $(currentForm)
                    .find(".btn-submit")
                    .removeClass(
                    "m-btn--custom m-loader m-loader--light m-loader--right"
                    );
                }
            });
        }else{
            toastr.warning("Please add some item(s) on the request item section!", "New Request Item Form", 5000);
        }
        return false;
        }, onError: function(e){
            $("#requestItemSubmit").prop('disabled', false);
        }
    });
}
var validateUpdateRequestItem = function(){
    $.validate({
        form: "#form-update_request_item",
        lang: "en",
        scrollToTopOnError : false,
        onSuccess: function (form) {
        var currentForm = form[0];
        var formUrl = currentForm.action;
        var formData = $(currentForm).serialize();
        
            $.ajax({
                url: formUrl,
                type: "post",
                dataType: "json",
                data: formData,
                beforeSend: function () {
                $(currentForm)
                    .find(".btn-submit")
                    .addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                },
                success: function (json) {
                if (json.response) {
                    tempTable.ajax.reload();
                    tempLogTable.ajax.reload();
                    editRequestItemModalWindow.modal("hide");
                    toastr.success(
                    json.toastr_msg,
                    "Request Item - Update",
                    5000
                    );
                } else {
                    toastr.error(
                    json.toastr_msg,
                    "Request Item - Update",
                    5000
                    );
                }

                $(currentForm)
                    .find(".btn-submit")
                    .removeClass(
                    "m-btn--custom m-loader m-loader--light m-loader--right"
                    );
                }
            });

            return false;
        }
    });
}

var validateAddRequestItem = function(){
    $.validate({
        form: "#form-add_request_item",
        lang: "en",
        scrollToTopOnError : false,
        onSuccess: function (form) {
        var currentForm = form[0];
        var formUrl = currentForm.action;
        var formData = $(currentForm).serialize();

        $.ajax({
            url: formUrl,
            type: "post",
            dataType: "json",
            data: formData,
            beforeSend: function () {
            $(currentForm)
                .find(".btn-submit")
                .addClass("m-btn--custom m-loader m-loader--light m-loader--right");
            },
            success: function (json) {
            if (json.response) {
                toastr.success(
                json.toastr_msg,
                "New Request Item",
                5000
                );
                currentForm.reset();
                tempModalWindow.modal("hide");
                tempTable.ajax.reload();
            } else {
                toastr.error(
                json.toastr_msg,
                "New Request Item",
                5000
                );
            }

            $(currentForm)
                .find(".btn-submit")
                .removeClass(
                "m-btn--custom m-loader m-loader--light m-loader--right"
                );
            }
        });
        return false;
        }
    });
}

var validateVerifyRequestItem = function(){
    $.validate({
        form: "#form-verify_request_item",
        lang: "en",
        scrollToTopOnError : false,
        onSuccess: function (form) {
        var currentForm = form[0];
        var formUrl = currentForm.action;
        var formData = $(currentForm).serialize();

        $.ajax({
            url: formUrl,
            type: "post",
            dataType: "json",
            data: formData,
            beforeSend: function () {
            $(currentForm)
                .find(".btn-submit")
                .addClass("m-btn--custom m-loader m-loader--light m-loader--right");
            },
            success: function (json) {
                if (json.response) {
                    toastr.success(
                    json.toastr_msg,
                    "Update Request Item",
                    5000
                    );
                    currentForm.reset();
                    verifyRequestItemModalWindow.modal("hide");
                    tempTable.ajax.reload();
                    tempLogTable.ajax.reload();
                } else {
                    toastr.error(
                    json.toastr_msg,
                    "Update Request Item",
                    5000
                    );
                }

                $(currentForm)
                    .find(".btn-submit")
                    .removeClass(
                    "m-btn--custom m-loader m-loader--light m-loader--right"
                    );
            }
        });
        return false;
        }
    });
}

var addItemModalDate = function(currentDate=null, modalWindow=null){
    var tempDatePicker = (modalWindow)? modalWindow.find(".dt_ndd"): tempModalWindow.find(".dt_ndd");
    if(typeof tempDatePicker !== "undefined"){
        var d = new Date();
        var y = d.getFullYear();
        var m = d.getMonth()+1;
        var t = d.getDate();
        var datesArray = [];
        for(var i=0; i<=6; i++){
            var nDate = new Date(y, m - 1, t+i);
            var tempDate = moment(nDate).format("YYYY-MM-DD");
            datesArray.push(tempDate);
        }

        var tempMinDate = moment(new Date(y, m - 1, t+7));
        if(currentDate && currentDate !== "0000-00-00"){
            var _tempMinDatex = moment(currentDate);
            if(_tempMinDatex.isValid()){
                tempMinDate = _tempMinDatex;
                var nDatex = new Date();
                var _tempMinDate = moment(nDatex);
                var _currentDate = moment(currentDate);
                
                var _diffDays = _tempMinDate.diff(_currentDate, "days");
                for(x=0; x<=_diffDays; x++){
                    var nDate = moment(currentDate).add(x, "days");
                    var tempDate = moment(nDate).format("YYYY-MM-DD");
                    datesArray.push(tempDate);
                }
            }
        }

        tempDatePicker.datetimepicker({
            format: "MMM DD, YYYY",
            locale: "en",
            minDate: tempMinDate,
            allowInputToggle: true,
            disabledDates: datesArray
        }).on("dp.change", function(e){
	        var tempDatez = e.date._d;
            if(typeof tempDatez !== "undefined" && (tempDatez && tempDatez !== "0000-00-00")){
                tempDatez = moment(tempDatez).format("MMM DD, YYYY");
                var tempDateValid = moment(tempDatez).isValid();
                if(typeof tempDatez !== "undefined" && tempDateValid == true){
                    vmUpdateRequestItem.items = Object.assign({}, vmUpdateRequestItem.items, { date_needed: tempDatez } );
                }
            }

        });
    }
}

var triggerSelect2Dropdown = function(){
    setTimeout(function(){
        var select2RequestedBy = $("select#requested_by").select2({
            width: "100%",
            placeholder: "Select an option",
            ajax: {
                url: "<?php echo site_url('mrsdetails/get_select2_employee'); ?>",
                dataType: "json",
                delay: 250,
                processResults: function (data) {
                    return data;
                }
            }
        });

        var select2Purpose = $("select#purpose_item").select2({
            width: "100%",
            placeholder: "Select an option",
            ajax: {
                url: "<?php echo site_url('mrsdetails/get_select2_purpose'); ?>",
                dataType: "json",
                delay: 250,
                processResults: function (data) {
                    return data;
                }
            }
        });

        var select2Project = $("select#project").select2({
            width: "100%",
            placeholder: "Select an option",
            ajax: {
                url: "<?php echo site_url('mrsdetails/get_select2_project'); ?>",
                dataType: "json",
                delay: 250,
                processResults: function (data) {
                    return data;
                }
            }
        }).on('select2:select', function (e) {
            var data = e.params.data;
            if(typeof data.id !== "undefined"){
                var tempSection = leftColumnPane.find("select#section");
                if(typeof tempSection !== "undefined"){
                    tempSection
                    .val("")
                    .trigger("change");

                    var parentDivSection = $(tempSection).parent("div");

                    var tempTextAreaSection = parentDivSection.find("textarea#other_section");
                    var tempSelectSubSection = parentDivSection.find("select#sub_section");
                    if(typeof tempTextAreaSection !== "undefined"){ tempTextAreaSection.remove(); }
                    if(typeof tempSelectSubSection !== "undefined"){
                        tempSelectSubSection.empty()
                        .select2()
                        .select2("destroy")
                        .remove();
                    }
                }

                tempProject = data.id;
                var parentDiv = $(e.target).parent("div");
                var tempTextArea = parentDiv.find("textarea#other_project");
                if(tempProject == "other" && tempTextArea.length == 0){
                    parentDiv.append("<textarea id='other_project' name='other_project' class='form-control temp-other_control' style='resize: vertical; min-height: 120px;' rows='5' data-validation='required'></textarea>");
                }else{
                    tempTextArea.remove();
                }
            }
        });

        var select2Section = $("select#section").select2({
            width: "100%",
            placeholder: "Select an option",
            ajax: {
                url: "<?php echo site_url('mrsdetails/get_select2_section'); ?>",
                dataType: "json",
                delay: 250,
                data: function (params) {
                    var query = Object.assign({}, params);
                    if(typeof tempProject !== "undefined"){
                        query = Object.assign({}, params, { project: tempProject });
                    }
                    return query;
                }, processResults: function (data) {
                    return data;
                }
            }
        }).on('select2:select', function (e) {
            var data = e.params.data;
            var tempSectionId = e.target.value;
            var parentDiv = $(e.target).parent("div");
            var tempTextArea = parentDiv.find("textarea#other_section");
            var tempSubSection = parentDiv.find("select#sub_section");
            if($.isNumeric(tempSectionId) && tempSectionId !== "other"){
                if(typeof tempTextArea !== "undefined" && tempTextArea.length > 0){ tempTextArea.remove(); }
                $.ajax({
                    url: "<?php echo site_url("section/get_parent_section_by_id"); ?>"+"/"+tempSectionId,
                    dataType: "json",
                    success: function(json){
                        if(json.response){
                            if(typeof tempSubSection !== "undefined" && tempSubSection.length == 0){
                                parentDiv.append("<select id='sub_section' name='other_section[]' class='form-control' multiple data-validation='required' />");
                            }
                            $("#sub_section").select2({
                                containerCssClass: "font-control temp-other_control",
                                width: "100%",
                                placeholder: "Select an option",
                                ajax: {
                                    url: "<?php echo site_url("section/get_parent_section_data"); ?>",
                                    global: false,
                                    dataType: "json",
                                    delay: "250",
                                    data: function (params) {
                                        params.parent_id = tempSectionId;
                                        return params;
                                    }
                                }
                            });
                            $("#sub_section").val("").trigger("change");
                        }else{
                            parentDiv.find("select#sub_section")
                            .empty()
                            .select2()
                            .select2("destroy")
                            .remove();
                        }
                    }
                });
            }else{
                if(typeof tempSubSection !== "undefined" && tempSubSection.length == 1){
                    parentDiv.find("select#sub_section")
                        .empty()
                        .select2()
                        .select2("destroy")
                        .remove();
                }
                if(tempTextArea.length == 0){
                    parentDiv.append("<textarea id='other_section' name='other_section' class='form-control temp-other_control' style='resize: vertical;' rows='5' data-validation='required'></textarea>");
                }
            }
        });

        var select2Delivery = $("select#delivery_location").select2({
            width: "100%",
            placeholder: "Select an option",
            ajax: {
                url: "<?php echo site_url('mrsdetails/get_select2_delivery'); ?>",
                dataType: "json",
                delay: 250,
                processResults: function (data) {
                    return data;
                }
            }
        }).on('select2:select', function (e) {
            var data = e.params.data;
            if(typeof data.id !== "undefined"){
                var tempSection = data.id;
                var parentDiv = $(e.target).parent("div");
                var tempTextArea = parentDiv.find("textarea#other_section");
                if(tempSection == "other" && tempTextArea.length == 0){
                    parentDiv.append("<textarea id='other_location' name='other_location' class='form-control temp-other_control' style='resize: vertical; min-height: 120px;' rows='5' data-validation='required'></textarea>");
                }else{
                    tempTextArea.remove();
                }
            }
        });

        var select2Urgent = $("select#isUrgent").select2({
            width: "100%",
            placeholder: "Select an option",
        }).on('select2:select', function (e) {
            var data = e.params.data;
            if(typeof data.id !== "undefined"){
                tempUrgency = data.id;
                var urgencyContent = $("#urgency_type-content");
                var rsNeeded = $(".dt_rsneeded");
                if(typeof urgencyContent !== "undefined"){
                    var tempHtml = `<div class="col-4 col-md-4">
                                        <div class="form-group">
                                            <label>Urgency Type *</label>
                                            <select id="urgent_type" class="form-control select2" name="urgent_type" data-validation="required">
                                                <option>&nbsp;</option>
                                            </select>
                                        </div>
                                    </div>`;
                    tempUrgencyType = urgencyContent.find("select#urgent_type");
                    if(tempUrgency == "1" && tempUrgencyType.length == 0){
                        urgencyContent.empty().html(tempHtml);
                        urgencyContent.find("select#urgent_type").select2({
                            width: "100%",
                            placeholder: "Select an option",
                            data: _tempItems,
                        });
                        rsNeeded.find("#urgency_date").val("").prop("disabled", true);
                    }else{
                        urgencyContent.empty();
                        var d = new Date();
                        var y = d.getFullYear();
                        var m = d.getMonth()+1;
                        var t = d.getDate();

                        var datesArray = [];
                        for(var i=0; i<=6; i++){
                            var tempDate = new Date(y, m - 1, t+i);
                            datesArray.push(tempDate);
                        }
                        var tempMinDate = moment(new Date(y, m - 1, t+7));

                        rsNeeded.find("#urgency_date").prop("disabled", false);
                        rsNeeded.datetimepicker({
                            format: "MMM DD, YYYY",
                            locale: "en",
                            allowInputToggle: true,
                            minDate: tempMinDate,
                            disabledDates: datesArray,
                        });
                    }
                }
            }
        });

        var select2UrgentType = $("select#urgent_type").select2({
            width: "100%",
            placeholder: "Select an option",
        });

        var select2Boqm = $("select#boqm").select2({
            width: "100%",
            placeholder: "Select an option",
            allowClear: true,
            ajax: {
                global: false,
                url: "<?php echo site_url('boqm/get_select2_boqm'); ?>",
                dataType: "json",
                delay: 250,
                processResults: function (data) {
                    return data;
                }
            }
        }).on('select2:select', function(e){
            var data = e.params.data;

            tempProject = data.code;

            if(typeof data != 'undefined'){
                isBoqm = data.id;

                // company
                var isProjectOther_desc = (data.company_desc == null && data.company == 'other') ? 'other' : data.company_desc;
                var isProjectOther_code = (data.code == null && data.company == 'other') ? 'other' : data.code;
                const company = new Option(isProjectOther_desc, isProjectOther_code, true, true);
                $("#project").html(company);

                if(data.company == 'other' && data.code == null && data.company_desc == null){
                    var parentDiv = $("#project").parent("div");
                    project_tempTextArea = parentDiv.find("textarea#other_project");
                    if(data.company == "other" && project_tempTextArea.length == 0){
                        parentDiv.append("<textarea id='other_project' name='other_project' class='form-control temp-other_control' style='resize: vertical;' rows='5' data-validation='required'>"+data.other_project+"</textarea>");
                    }else{
                        project_tempTextArea.remove();
                    }
                }else{
                    var parentDiv = $("#project").parent("div");
                    project_tempTextArea = parentDiv.find("textarea#other_project");
                    project_tempTextArea.remove();
                }
                // company

                // section
                var SectionIsOthers = (data.section == 'other') ? data.section : data.section_desc;
                const project = new Option(SectionIsOthers, data.section, true, true);
                $("#section").html(project);


                if(SectionIsOthers == 'other'){
                    var parentDiv = $('#section').parent("div");
                    var tempTextArea = parentDiv.find("textarea#other_section");
                    var tempSubArea = parentDiv.find("#sub_section");
                    
                    if(tempTextArea.length == 0){
                        parentDiv.append("<textarea id='other_section' name='other_section' class='form-control temp-other_control' style='resize: vertical;' rows='5' data-validation='required'>"+data.other_section+"</textarea>");
                    }else{
                        tempTextArea.remove();
                    }

                    tempSubArea.empty().select2().select2("destroy").remove();

                }else if(SectionIsOthers != 'other' && $.isArray(data.other_section)){
                    var parentDiv = $('#section').parent("div");
                    var tempTextArea = parentDiv.find("textarea#other_section");
                    var tempSubArea = parentDiv.find("#sub_section");

                    if(tempSubArea.length == 0){
                        parentDiv.append('<select id="sub_section" name="other_section[]" class="form-control" multiple="" tabindex="-1" aria-hidden="true" required></select>');
                    }else{
                        tempSubArea.empty().select2().select2("destroy").remove();
                    }
                    
                    $("#sub_section").select2({
                        width: "100%",
                        placeholder: "Select an option",
                        ajax: {
                            url: "<?php echo site_url("section/get_parent_section_data"); ?>",
                            global: false,
                            dataType: "json",
                            delay: "250",
                            data: function (params) {
                                params.parent_id = data.section;
                                return params;
                            }
                        }
                    });

                    $.each(data.other_section, function(index, value){
                        var _others = new Option(value.desc, value.id, true, true);
                        $("#sub_section").append(_others);
                    });

                    tempTextArea.remove();
                }else{
                    var parentDiv = $('#section').parent("div");
                    var tempTextArea = parentDiv.find("textarea#other_section");
                    var tempSubArea = parentDiv.find("#sub_section");

                    tempTextArea.remove();
                    tempSubArea.empty().select2().select2("destroy").remove();
                }
                // section

                // delivery location
                const delivery_location = new Option(data.delivery_location, data.delivery_location, true, true);
                $("#delivery_location").html(delivery_location);

                if(data.delivery_location == 'other'){
                    var parentDiv = $('#delivery_location').parent("div");
                    location_tempTextArea = parentDiv.find("textarea#other_location");
                    if(data.delivery_location == "other" && location_tempTextArea.length == 0){
                        parentDiv.append("<textarea id='other_location' name='other_location' class='form-control temp-other_control' style='resize: vertical;' rows='5' data-validation='required'>"+data.other_location+"</textarea>");
                    }else{
                        location_tempTextArea.remove();
                    }
                }else{
                    $("textarea#other_location").remove();
                }
                // delivery location
            }
        }).on('select2:unselect', function(e){
            tempProject = '';
            isBoqm = 0;
            $("select#boqm").val('').trigger('change');
            $("#project").val('').trigger('change');
            $("#section").val('').trigger('change');
            $("#delivery_location").val('').trigger('change');

            
            $("#other_project").remove();
            $("#other_section").remove();
            $("#sub_section").empty().select2().select2("destroy").remove();
            $("#other_location").remove();
        });
    }, 200);
}

var requestItemSubmit = function(){
    $("#requestItemSubmit").prop('disabled', true);
    $("#form-request_item_form").submit();
}

var vmUpdateRequestItem = new Vue({
    el: "#form-update_request_item",
    data: { items: {}},
    methods: {
        renderSelect2Data: function($el){
            var currentRow = this.items;
            var currentElement = $(this.$el);
            var tempItem;
            if($el == "description"){
                var tempText = (currentRow.itemcode)? currentRow.itemcode+ " | "+currentRow.description : currentRow.description;
                tempItem = new Option(tempText, currentRow.description, true, true);
                currentElement.find("#"+$el).empty();
            }else if($el == "category"){
                var tempText = currentRow.category;
                tempItem = new Option(tempText, currentRow.category, true, true);
                currentElement.find("#"+$el).empty();
            }
            if(tempItem){
                setTimeout(() => {
                    currentElement.find("#"+$el).html(tempItem);
                }, 800);
            }
        }
    }
});

var vmVerifyRequestItem = new Vue({
    el: "#form-verify_request_item",
    data: { items: {}, conversation: {}}
});


var inputFieldDoneTypingScript = function(){
    if(typeof editRequestItemModalWindow !== "undefined"){
        var typingTimer;                //timer identifier
        var doneTypingInterval = 500;  //time in ms, 5 second for example
        var $input = editRequestItemModalWindow.find("input, textarea");

        //on keyup, start the countdown
        $input.on('keyup', function () {
            var _self = $(this);
            clearTimeout(typingTimer);
            typingTimer = setTimeout(function(){
                var _fieldName = _self.attr("name"); 
                var _fieldValue = _self.val();
                vmUpdateRequestItem.items = Object.assign({}, vmUpdateRequestItem.items, { [_fieldName]: _fieldValue });
            }, doneTypingInterval);
        });

        //on keydown, clear the countdown 
        $input.on('keydown', function () {
            clearTimeout(typingTimer);
        });
    }
}

var removeRequestFormItem = function(){
    var removeForm = $("#formRemoveRequestItem");
    if(typeof removeForm !== "undefined"){
        var actionUrl = removeForm.attr("action");
        var formData = removeForm.serialize();

        $.ajax({
            url: actionUrl,
            type: "post",
            dataType: "json",
            data: formData,
            success: function(json){
                if(json.response){
                    toastr.info(json.toastr_msg, "Remove Request Item", 5000);
                    tempModalWindow.modal("hide");
                    tempTable.ajax.reload();
                }else{
                    toastr.error(json.toastr_msg, "Remove Request Item", 5000);
                }
            }
        })
    }
}

var onHandRequestItem = function(){
    var onHandForm = $("#formOnhandRequestItem");
    if(typeof onHandForm !== "undefined"){
        var actionUrl = onHandForm.attr("action");
        var formData = onHandForm.serialize();

        $.ajax({
            url: actionUrl,
            type: "post",
            dataType: "json",
            data: formData,
            success: function(json){
                if(json.response){
                    toastr.info(json.toastr_msg, "On-hand Request Item", 5000);
                    tempModalWindow.modal("hide");
                    tempTable.ajax.reload();
                }else{
                    toastr.error(json.toastr_msg, "On-hand Request Item", 5000);
                }
            }
        })
    }
}

var noStockRequestItem = function(){
    var tempForm = $("#formNoStockRequestItem");
    if(typeof tempForm !== "undefined"){
        var actionUrl = tempForm.attr("action");
        var formData = tempForm.serialize();

        $.ajax({
            url: actionUrl,
            type: "post",
            dataType: "json",
            data: formData,
            success: function(json){
                if(json.response){
                    toastr.info(json.toastr_msg, "No stock Request Item", 5000);
                    tempModalWindow.modal("hide");
                    tempTable.ajax.reload();
                }else{
                    toastr.error(json.toastr_msg, "On-hand Request Item", 5000);
                }
            }
        })
    }
}

var fileUploadAttachmentImage = function (id, mrshead_id, tempUrl) {
    if(id && mrshead_id && tempUrl){
        var url = tempUrl;
        var modalContent = tempModalWindow.find(".modal-content");
        if(typeof modalContent !== "undefined"){
            modalContent.find("#fileupload")
                .fileupload({
                    url: url,
                    dataType: "json",
                    formData: { id: id, mrshead_id: mrshead_id },
                    done: function (e, data) {
                        var result = data.result;
                        if (result.response) {
                            var avatarImage = result.added_image;
                            var tempImage = result.temp_image;
                            tempLogTable.ajax.reload();
                            imagesTable.ajax.reload();
                            getActivityLog();
                            toastr.success(result.toastr_msg, "Upload Image", 5000);
                            tempModalWindow.modal("hide");
                        } else {
                            toastr.error(result.toastr_msg, "Upload Image", 5000);
                        }
                    },
                    completed: function(){
                        generateImageUploads();
                    },
                    progressall: function (e, data) {
                        modalContent.find("#progress").removeClass("hidden");
                        var progress = parseInt((data.loaded / data.total) * 100, 10);
                        var progressTotal = 0;

                        var steps = setInterval(function () {
                            progressTotal += 10;
                            modalContent.find("#progress .progress-bar").css("width", progressTotal + "%");
                            if (progressTotal == 100) {
                                clearInterval(steps);
                                progressTotal = 0;
                                setTimeout(function () {
                                    modalContent.find("#progress .progress-bar").css("width", progressTotal + "%");
                                }, 1500);
                            }
                        }, 10);

                        if (progress == 100) {
                            setTimeout(function () {
                                $("#progress").addClass("hidden");
                            }, 1000);
                        }
                    }
                })
                .prop("disabled", !$.support.fileInput)
                .parent()
                .addClass($.support.fileInput ? undefined : "disabled");
        }

    }else{
        return false;
    }
};

var vmItemComments = new Vue({
	el: "#item-comment-section",
	data: { rows: {}, count: 0, comment_count: 0, mrs_head: 0, mrs_detail: 0 },
	methods: {
		remove_item_comment: function(id){
			var tempForm = $("#modal_remove_comment");
			if(typeof tempForm !== "undefined"){
				tempForm.find("input#comment_id").val(id);
				tempForm.modal("show");
			}
		}
	}
});

var vmComments = new Vue({
	el: "#comment-section",
	data: { rows: {}, count: 0, comment_count: 0, mrs_head: 0 },
	methods: {
		remove_comment: function(id){
			var tempForm = $("#modal_remove_comment");
			if(typeof tempForm !== "undefined"){
				tempForm.find("input#comment_id").val(id);
				tempForm.modal("show");
			}
		}
	}
});

var vmCommentCounter = new Vue({
	el: "#comment_counter",
	data: { counter: 0 },
    methods: {
        seenCommentTrigger: function(){
            var _this = this;
            if(_this.counter > 0){
                var _tempUrl = "<?php echo site_url("request/update_request_item_comment_seen"); ?>"+"/"+_tempData.id;
                $.ajax({
                    url: _tempUrl,
                    dataType: "json",
                    global: false,
                    success: function(json){
                        if(json.response){
                            var tempData = json.data;
                            _this.counter = tempData.comment_count;
                        }
                    }
                });
            }
        }
    }
});

var vmTempCancelRequest = new Vue({
    el: "#form_cancel_all_request",
    data: { row: {} }
});

var vmTempCancelPrRequest = new Vue({
    el: "#form_cancel_pr_request",
    data: { row: {} }
});

var cancelAllRequest = function(){
    vmTempCancelRequest.row = Object.assign({});
}

var cancelRequest = function(){
    var tempForm = $("#form_cancel_all_request");
    if(typeof tempForm !== "undefined"){
        var tempUrl = tempForm.attr("action");
        var tempType = tempForm.attr("method");
        tempUrl += "/"+ _tempData.id;
        $.ajax({
            url: tempUrl,
            type: tempType,
            data: tempForm.serialize(),
            dataType: "json",
            success: function(json){
                if(json.status){
                    window.location.reload();
                }
            }
        });
    }
}

var cancelPrRequest = function(){
    var tempForm = $("#form_cancel_pr_request");
    if(typeof tempForm !== "undefined"){
        var tempUrl = tempForm.attr("action");
        var tempType = tempForm.attr("method");
        $.ajax({
            url: tempUrl,
            type: tempType,
            data: tempForm.serialize(),
            dataType: "json",
            success: function(json){
                if(json.status){
                    window.location.reload();
                }
            }
        });
    }
}

jQuery(document).on("click", ".setCurrentItemComment", function(){
    var _self = $(this);
    var _dataId = _self.data("id");
    var _dataMrsdetail = _self.data("detail_id");
	setItemComment(_dataId, _dataMrsdetail);
});

jQuery(document).on("click", ".setCurrentRequestItemComment", function(){
    var _self = $(this);
    var _dataId = _self.data("id");
	setRequestItemComment(_dataId);
});

$('#item-comment').on("keydown", function( event ) {
    var _self = $(this);
    var _dataId = _self.data("id");
    var _dataMrsdetail = _self.data("detail_id");
  if ( event.which == 13 ) {
   event.preventDefault();
   setItemComment(_dataId, _dataMrsdetail);
  };
}).donetyping(function(callback){
    var _self = $(this);
    var _dataId = _self.data("id");
    var _dataMrsdetail = _self.data("detail_id");
    var _tempUrl = "<?php echo site_url("request/update_request_item_comment_seen"); ?>"+"/"+_dataId;
    if(typeof _dataMrsdetail !== "undefined" && _dataMrsdetail !== "0"){
        _tempUrl += "/" + _dataMrsdetail;
    }

	$.ajax({
		url: _tempUrl,
		dataType: "json",
		global: false,
		success: function(json){
			if(json.response){
				var tempData = json.data;
				vmItemComments.rows = Object.assign({}, tempData.rows);
				vmItemComments.count = tempData.count;
			}
		}
	});
});

$('#request_item-comment').on("keydown", function( event ) {
    var _self = $(this);
    var _dataId = _self.data("id");
  if ( event.which == 13 ) {
   event.preventDefault();
   setRequestItemComment(_dataId);
  };
}).donetyping(function(callback){
    var _self = $(this);
    var _dataId = _self.data("id");
    var _tempUrl = "<?php echo site_url("request/update_request_item_comment_seen"); ?>"+"/"+_dataId;

	$.ajax({
		url: _tempUrl,
		dataType: "json",
		global: false,
		success: function(json){
			if(json.response){
				var tempData = json.data;
				vmComments.rows = Object.assign({}, tempData.rows);
				vmComments.count = tempData.count;
				vmCommentCounter.counter = tempData.comment_count;
			}
		}
	});
});

var setItemComment = function($id=0, $mrsdetail_id=0){
	var _tempComment = $("#item-comment");
	var _tempCommentValue = $("#item-comment").val();
    var tempUrl = "<?php echo site_url("request/set_request_item_comment"); ?>"+"/"+$id;
    if($mrsdetail_id){ tempUrl += "/" + $mrsdetail_id; }
	$.ajax({
		url: tempUrl,
		type: "post",
		dataType: "json",
		global: false,
		data: { comment: _tempCommentValue },
		success: function(json){
			if(json.response){
				var tempData = json.data;
				vmItemComments.rows = Object.assign({}, tempData.rows);
				vmItemComments.count = tempData.count;
				_tempComment.val("");
			}
		}
	});
}

var setRequestItemComment = function($id=0){
	var _tempComment = $("#request_item-comment");
	var _tempCommentValue = $("#request_item-comment").val();
    var tempUrl = "<?php echo site_url("request/set_request_item_comment"); ?>"+"/"+$id;
	$.ajax({
		url: tempUrl,
		type: "post",
		dataType: "json",
		global: false,
		data: { comment: _tempCommentValue },
		success: function(json){
			if(json.response){
				var tempData = json.data;
				vmComments.rows = Object.assign({}, tempData.rows);
				vmComments.count = tempData.count;
				vmCommentCounter.counter = tempData.comment_count;
                _tempComment.val("");

                // socket.emit('update_dashboard', { reload: true });
                // socket.emit('update_global_conversation', { reload: true });
			}
		}
	});
}

function getCurrentComments($id, is_global=true){
	$.ajax({
        url: "<?php echo site_url("request/get_request_item_comments"); ?>" + "/" + $id,
        global: is_global,
		dataType: "json",
		success: function(json){
            vmComments.mrs_head = $id;
			if(json.response){
				var tempData = json.data;
				vmComments.rows = Object.assign({}, tempData.rows);
				vmComments.count = tempData.count;
				vmCommentCounter.counter = tempData.comment_count;
			}
		}
	});
}

function getCurrentItemComments($id=0, $mrsdetail_id=0){
	$.ajax({
		url: "<?php echo site_url("request/get_request_item_comments"); ?>" + "/" + $id + "/" + $mrsdetail_id,
		dataType: "json",
		success: function(json){
                vmItemComments.mrs_head = $id;
                vmItemComments.mrs_detail = $mrsdetail_id;
			if(json.response){
				var tempData = json.data;
				vmItemComments.rows = Object.assign({}, tempData.rows);
				vmItemComments.count = tempData.count;
			}
            $("#modalRequestItemComment").modal("show");
		}
	});
}

jQuery(document).submit("#form_remove_comment", function(e){
	e.preventDefault();
	var form = $("#form_remove_comment");
	var _url = form.attr("action");
	var _type = form.attr("method");
	$.ajax({
		url: _url,
		type: _type,
		data: form.serialize(),
		success: function(json){
			if(json.response){
				var tempData = json.data;
				vmComments.rows = Object.assign({}, tempData.rows);
				vmComments.count = tempData.count;
				vmCommentCounter.counter = tempData.comment_count;

				vmItemComments.rows = Object.assign({}, tempData.rows);
				vmItemComments.count = tempData.count;
				var tempForm = $("#modal_remove_comment");
				// if(typeof tempForm !== "undefined"){ $("#modal_remove_comment").modal("hide"); }
                $("#modal_remove_comment").modal("hide");
			}
		}
	});
});

jQuery(document).ready(function(){
    $(".dt_ndd_rsd").datetimepicker({
        format: "MMM DD, YYYY",
        locale: "en",
        allowInputToggle: true,
    });

    dtTable();
    dtLogTable();
    dtImagesTable();
    dtAttachmentTable();
    triggerSelect2Dropdown();
    validateUpdateRequestForm();
    validateVerifyRequestItem();

    setTimeout(function(){
        $("table tbody tr > td:first-child").removeAttr("tabindex");
    }, 500);
    App.setGlobalImgPath("../../../assets/global/img/");
    updateRequestStatus();
    generateImageUploads();
    getActivityLog();
    getCurrentComments(_tempData.id, false);
});

var updateRequestStatus = function(){
    var currentId = _tempData.id;
    if(typeof currentId !== "undefined" && currentId){
        $.ajax({
            url: "<?php echo site_url("request/update_current_request_item_status"); ?>"+"/"+currentId,
            dataType: "json",
            beforeSend: function(){
                App.blockUI({
                    target: "#page-content_block",
                    boxed: !0,
                    message: "Loading data, please wait..."
                });
            }, success: function(json){
                if(json.response){
                    window.location.reload();
                }
                App.unblockUI("#page-content_block");
            }
        });
    }
}

var vmUploadImage = new Vue({
    el: "#tab_image-upload",
    data: { count: 0, rows: {} },
    methods: {
        removeUploadedImage: function(id){
            $.ajax({
                url: "<?php echo site_url("request/remove_uploaded_image"); ?>"+"/"+id,
                dataType: "json",
                beforeSend: function(){
                    App.blockUI({
                        target: "#page-content_block-images",
                        boxed: !0,
                        message: "Loading data, please wait..."
                    });
                }, success: function(json){
                    if(json.response){
                        generateImageUploads();
                    }
                }
            });
        }
    }
});

var removeUploadedImage = function(id){
    $.ajax({
        url: "<?php echo site_url("request/remove_uploaded_image"); ?>"+"/"+id,
        dataType: "json",
        global: false,
        success: function(json){
            if(json.response){
                imagesTable.ajax.reload();
                getActivityLog();
            }
        }
    });
}
var generateImageUploads = function(){
    var currentId = _tempData.id;
    if(typeof currentId !== "undefined" && currentId){
        $.ajax({
            url: "<?php echo site_url("request/generate_image_uploads"); ?>"+"/"+currentId,
            dataType: "json",
            beforeSend: function(){
                App.blockUI({
                    target: "#page-content_block-images",
                    boxed: !0,
                    message: "Loading data, please wait..."
                });
            }, success: function(json){
                if(json.response){
                    vmUploadImage.count = json.count;
                    vmUploadImage.rows = Object.assign({}, json.rows);
                }else{
                    vmUploadImage.count = 0;
                    vmUploadImage.rows = {};
                }
                App.unblockUI("#page-content_block-images");
            }
        });
    }
}

var getActivityLog = function(){
    var currentId = _tempData.id;
    if(typeof currentId !== "undefined" && currentId){
        $.ajax({
            url: "<?php echo site_url("request/get_activity_log"); ?>"+"/"+currentId,
            dataType: "json",
            success: function(json){
                if(json.response){
                    vmRightPane.log_count = json.count;
                    vmRightPane.logs = Object.assign({}, json.rows);
                    setTimeout(function(){
                        App.initSlimScroll();
                        App.initComponents();
                    }, 1500);
                }else{
                    vmRightPane.log_count = 0;
                    vmRightPane.logs = {};
                }
            }
        });
    }
}

/*** socket.on( 'update_global_conversation' , function( data ) {
    console.log(data);
    if(data.reload == true){
        getCurrentComments(_tempData.id, false);
    }
}); ***/
</script>
<style>
.custom-content { padding: 5px; }
.custom-content p:first-child { font-weight: bold; }
.custom-content p { margin: 0; font-size: 12px; line-height: 16px; }
.custom-content.canvass-detail { text-align: right; }
.custom-content.request-description p:nth-child(3) { margin-top: 5px; color: #606c7d; font-weight: bold; }
.custom-content.request-description p:nth-child(4) { margin-top: 5px; color: #606c7d; font-weight: bold; }
input.select2-search__field {
    text-transform: uppercase;
}
.feeds li .col1>.cont>.cont-col2>.desc{
    margin-right: 5px;
}
</style>
</div>