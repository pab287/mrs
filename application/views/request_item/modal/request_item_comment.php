<div class="modal-header">
    <button type="button" class="close modalClose" aria-label="Close" data-dismiss="modal">
        <span aria-hidden="true">×</span>
    </button>
    <h4 class="modal-title">Conversation - <small>Request Item</small></h4>
</div>
<div class="modal-body">
    <div id="item-comment-section">
        <div class="scroller" style="height: 310px; max-height: 310px;" data-always-visible="1" data-rail-visible1="1">
            <div class="mt-comments">
                <template v-if="count > 0">
                    <div class="mt-comment" v-for="(row, index) in rows">
                        <div class="mt-comment-img">
                            <img src="<?php echo base_url("assets/images/defaultAvatar.png"); ?>" width="50" height="50">
                        </div>
                        <div class="mt-comment-body">
                            <div class="mt-comment-info">
                                <span class="mt-comment-author">{{row.created_name}}</span>
                                <span class="mt-comment-date">{{row.created_at}}</span>
                            </div>
                            <template v-if="row.status == 1">
                                <div class="mt-comment-text">{{row.message}}</div>
                                <div class="mt-comment-details">
                                    <span class="mt-comment-status">&nbsp;</span>
                                    <ul class="mt-comment-actions mt-comment-actions_float" v-if="row.has_action === true">
                                        <li><button type="button" class="btn btn-sm btn-circle btn-icon-only btn-outline red" v-bind:data-id="row.id" v-on:click="remove_item_comment(row.id)"><i class="fa fa-trash"></i></button></li>
                                    </ul>
                                </div>
                            </template>
                            <template v-else>
                                <div class="mt-comment-text">
                                    <div class="alert alert-danger">
                                    This comment has been <strong>Removed!</strong></div>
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
                <input id="item-comment" class="form-control" type="text" placeholder="Type a message here" maxlength="90" v-bind:data-id="mrs_head" v-bind:data-detail_id="mrs_detail" />
            </div>
            <div class="btn-cont">
                <span class="arrow"></span>
                <a href="javascript:void(0);" class="btn blue icn-only setCurrentItemComment" v-bind:data-id="mrs_head" v-bind:data-detail_id="mrs_detail">
                    <i class="fa fa-check icon-white"></i>
                </a>
            </div>
        </div>
    </div>
</div>