<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Mrsdetails extends CI_Controller{
    public function __construct(){
        parent::__construct();
        $this->load->model('Mrs_m', 'mrs_m');
        $this->load->model('Mrs_detail_m', 'mrsdetails');
        $this->load->model('referencenumber_m', 'refno');
        $this->load->model('Canvasedsuppliers_m', 'canvas_model');
        $this->load->model('Inventoryitems_m', 'InventoryitemsTbl');
        $this->load->model('Project_m', 'tblProject');
        $this->load->model('Section_m', 'tblSection');
        $this->load->model('Uom_m', 'uom');
        $this->load->model('Inventoryitems_m', 'items');
        $this->load->model('Suppliers_m', 'Suppliers');
        $this->load->model('Employees_m', 'emp'); //Items is the name of Items_model
        $this->load->model('Company_m', 'company');
        $this->load->model('Quotation_m', 'tblQuotation');
        $this->load->model('Delivery_location_m', 'tblLocation');
        $this->load->model('Purpose_m', 'tblPurpose');
        $this->load->model('itemsupplier_m', 'tblItemSupplier');
        $this->load->model('Pr_head_m', 'tblPrhead');
        $this->load->model('Pr_body_m', 'tblPrbody');
        $this->load->model('Category_m', 'tblCategory');
        $getGeneratedMrsNo="";
        $this->load->library('session');
    }

    public function index(){
        if($this->session->userdata('logged_in'))
        {
            $session_data = $this->session->userdata('logged_in');
            $data['id'] = $session_data['id'];
            $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
            $data['privileges'] = $session_data['privileges'];
            $data['group_id'] = $session_data['group_id'];
            $data['emp_id'] = $session_data['emp_id'];
            $privileges = $session_data['privileges'];
            $privileges = $session_data['privileges'];
            $viewpage = "";
            $canCancelRequest = false;
            $canAddUpdateRequest = false;
            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "MrsDetail_view") {
                    $viewpage = TRUE;
                }
                if ($privileges[$i]->privilege_name == "cancel_request_item") {
                    $canCancelRequest = true;
                }
                if (strtolower($privileges[$i]->privilege_name) == "mrs_add" || strtolower($privileges[$i]->privilege_name) == "mrsdetail_add") {
                    $canAddUpdateRequest = true;
                }
            }
            if ($viewpage) {
                $passParam['itemcode'] = $this->items->get_by_uom();
                $passParam['uom'] = $this->uom->get_uom();
                //$passParam['catmain'] = $this->InventoryitemsTbl->get_categories();
                //$passParam['subcat'] = $this->InventoryitemsTbl->get_sub_categories();
                $passParam['employee'] = $this->emp->get_employee();
                $passParam['suppliers'] = $this->Suppliers->get_datatables();
                $passParam['location'] = $this->tblLocation->get_datatables();
                $passParam['project'] = $this->tblProject->get_datatables();
                $passParam['section'] = $this->tblSection->get_datatables(true);
                $passParam['purpose'] = $this->tblPurpose->get_datatables();
                $passParam["allow_cancel"] = false;
                $passParam["allow_action"] = false;

                $get = $this->input->get();
                if(isset($get["id"]) && $get["id"]){
                    $qHead = $this->db->get_where("gccmrs.mrshead", array("id"=>$get["id"]));
                    if($qHead->num_rows() == 1){
                        $tempRow = $qHead->row();

                        if(($tempRow->prepared_by == $session_data["id"] || $tempRow->prepared_by == $session_data["emp_id"])
                        || ($tempRow->created_by == $session_data["id"]  || $tempRow->created_by == $session_data["emp_id"])
                        || $canCancelRequest == true){
                            $passParam["allow_cancel"] = true;
                        }
                        if(($tempRow->prepared_by == $session_data["id"] || $tempRow->prepared_by == $session_data["emp_id"])
                        || ($tempRow->created_by == $session_data["id"]  || $tempRow->created_by == $session_data["emp_id"])
                        || $canAddUpdateRequest == true){
                            $passParam["allow_action"] = true;
                        }
                    }
                }
                if($get["id"] == "0"){ $passParam["allow_action"] = true; }
                
                $this->load->view('templates/header');
                $this->load->view('templates/nav',$data);
                //$this->load->view('Mrs_details_v', $passParam);
                $this->load->view('new_mrs_add_v', $passParam);
                $this->load->view('templates/footer');
            } else if ($viewpage == "") {
                redirect('dashboard', 'refresh');
            }
        }
        else
        {
          //If no session, redirect to login page
         redirect(uri_string(), 'refresh');

        //  echo $_SERVER["REQUEST_URI"];
          //uri_string();
          //current_url
        }
    }

    public function new_request_item(){
        if($this->session->userdata('logged_in')){
            $this->mrsdetails->resetTempRequestItem();
            $session_data = $this->session->userdata('logged_in');
            $data = array();
            $data['id'] = $session_data['id'];
            $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
            $data['privileges'] = $session_data['privileges'];
            $data['group_id'] = $session_data['group_id'];
            $data['emp_id'] = $session_data['emp_id'];

            $arrData = array();
            $employeeData = $this->core_layout->getEmployeeData();
            $tempData["employee_name"] = (isset($employeeData["display_name_1"]) && $employeeData["display_name_1"])? $employeeData["display_name_1"]: "No Assigned Name";
            if($tempData){
                $arrData["_data"] = $tempData;
            }

            $privileges = array();
            $privileges = $session_data['privileges'];
            $viewpage = false;

            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "MrsDetail_view") {
                    $viewpage = TRUE;
                }
            }

            if ($viewpage == true) {
                $this->load->view('templates/header');
                $this->load->view('templates/nav', $data);
                $this->load->view('add_request_item', $arrData);
                $this->load->view('templates/footer');
            } else {
                redirect('dashboard', 'refresh');
            }
        }
        else{
         redirect(uri_string(), 'refresh');
        }
    }

    function request_item($id=null){
        if($this->session->userdata('logged_in')){
            if($id){
                $this->core_layout->addCss("plugins/jQueryFileUpload/css/jquery.fileupload.css");
                $this->core_layout->addCss("plugins/lightbox2/dist/css/lightbox.min.css");

                $this->core_layout->addJs("plugins/lightbox2/dist/js/lightbox.min.js");
                $this->core_layout->addJs("plugins/jQueryFileUpload/js/vendor/jquery.ui.widget.js");
                /*** $this->core_layout->addJs("plugins/jQueryFileUpload/js/templates/tmpl.min.js");
                $this->core_layout->addJs("plugins/jQueryFileUpload/js/templates/load-image.all.min.js");
                $this->core_layout->addJs("plugins/jQueryFileUpload/js/templates/canvas-to-blob.min.js");
                $this->core_layout->addJs("plugins/jQueryFileUpload/js/templates/jquery.blueimp-gallery.min.js"); ***/
                $this->core_layout->addJs("plugins/jQueryFileUpload/js/jquery.iframe-transport.js");
                $this->core_layout->addJs("plugins/jQueryFileUpload/js/jquery.fileupload.js");
                $this->core_layout->addJs("plugins/jQueryFileUpload/js/jquery.fileupload-process.js");
                $this->core_layout->addJs("plugins/jQueryFileUpload/js/jquery.fileupload-image.js");
                $this->core_layout->addJs("plugins/jQueryFileUpload/js/jquery.fileupload-ui.js");
                $this->core_layout->addJs("js/maskMoney/jquery.maskMoney.min.js");

                $ndata = $this->mrsdetails->getCurrentRequestFormData($id);
                $session_data = $this->session->userdata('logged_in');

                $privileges = $session_data['privileges'];
                $canCancelRequest = false;
                $privNames = array();
                foreach ($privileges as $key => $value) {
                    $privNames[] = $value->privilege_name;
                }

                if(in_array("request_item_verification", $privNames)){
                    $ndata->allow_verification = true;
                }else{
                    $ndata->allow_verification = false;
                }
                if(in_array("warehouse_verification", $privNames)){
                    $ndata->warehouse_allow_verification = true;
                }else{
                    $ndata->warehouse_allow_verification = false;
                }
                if(in_array("cancel_request_item", $privNames)){
                    $ndata->allow_cancel_request = true;
                }else{
                    $ndata->allow_cancel_request = false;
                }

                $data = array();
                $data['id'] = $session_data['id'];
                $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
                $data['privileges'] = $session_data['privileges'];
                $data['group_id'] = $session_data['group_id'];
                $data['emp_id'] = $session_data['emp_id'];

                $privileges = array();
                $privileges = $session_data['privileges'];
                $viewpage = false;

                for ($i=0; $i<sizeof($privileges); $i++) {
                    if ($privileges[$i]->privilege_name == "MrsDetail_view") {
                        $viewpage = TRUE;
                    }
                }

                if ($viewpage == true) {
                    $this->load->view('templates/header');
                    $this->load->view('templates/nav', $data);
                    $this->load->view('view_request_item', array("data"=>$ndata));
                    $this->load->view('templates/footer');
                } else {
                    redirect(site_url('dashboard'), 'refresh');
                }
            }else{
                redirect(site_url("request"), 'refresh');
            }

        }
        else{
         redirect(uri_string(), 'refresh');
        }
    }

    function set_verified_request_item(){
        $data = $this->mrsdetails->setVerifiedRequestItem();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function get_modal_request_verification($id=null){
        $data = $this->mrsdetails->getModalRequestVerification($id);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function request_item_attachments(){
        $data = $this->mrsdetails->requestItemAttachments();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function upload_request_item_attachments(){
        $data = $this->mrsdetails->uploadRequestItemAttachments();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function modal_attachment_image($id=null){
        $data = $this->mrsdetails->modalAttachmentImage($id);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function modal_attachment_multiple_image($id=null){
        $data = $this->mrsdetails->modalAttachmentMultipleImage($id);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function get_modal_onhand_request($id=null){
        $data = $this->mrsdetails->getModalOnhandRequest($id);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function get_modal_no_stock_request($id=null){
        $data = $this->mrsdetails->getModalNoStockRequest($id);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function set_onhand_request_item(){
        $data = $this->mrsdetails->setOnhandRequestItem();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function set_nostock_request_item(){
        $data = $this->mrsdetails->setNoStockRequestItem();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function modal_temp_update_request_item(){
        $data = $this->mrsdetails->modalTempUpdateRequestItem();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function modal_update_request_item(){
        $data = $this->mrsdetails->modalUpdateRequestItem();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function get_modal_request_update($mrsid=null){
        $data = $this->mrsdetails->getModalRequestUpdate($mrsid);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }
    function get_modal_request_temp_update($tempId=null){
        $data = $this->mrsdetails->getModalRequestTempUpdate($tempId);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function update_request_form_data(){
        $data = $this->mrsdetails->updateRequestFormData();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function update_request_item_data(){
        $data = $this->mrsdetails->updateRequestItemData();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function update_request_item_qty(){
        $data = $this->mrsdetails->updateRequestItemQty();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function remove_temp_request_item(){
        $data = $this->mrsdetails->removeTempRequestItem();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function remove_request_item(){
        $data = $this->mrsdetails->removeRequestItem();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function confirm_temp_item_removal($id=null, $isTemp=false){
        $data = $this->mrsdetails->confirmTempItemRemoval($id, $isTemp);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function request_item_log(){
        $data = $this->mrsdetails->requestItemlogs();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function request_item_listing(){
        $data = $this->mrsdetails->requestItemListing();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function request_item_image_listing(){
        $data = $this->mrsdetails->requestItemImageListing();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function temp_request_item_listing(){
        $data = $this->mrsdetails->tempRequestItemListing();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function temp_add_request_item(){
        $data = $this->mrsdetails->tempAddRequestItem();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function add_request_item(){
        $data = $this->mrsdetails->addRequestItem();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function set_new_request_form(){
        $data = $this->mrsdetails->setNewRequestForm();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function get_modal_request($id=null){
        $data = $this->mrsdetails->getModalRequest($id);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function add_modal_request(){
        $data = $this->mrsdetails->addModalRequest();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function get_select2_employee(){
        $data = $this->emp->getSelect2Employee();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function get_select2_purpose(){
        $data = $this->tblPurpose->getSelect2Purpose();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function get_select2_project(){
        $data = $this->tblProject->getSelect2Project();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function get_select2_section(){
        $data = $this->tblSection->getSelect2Section();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function get_select2_delivery(){
        $data = $this->tblLocation->getSelect2DeliveryLocation();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function get_select2_category(){
        $data = $this->tblCategory->getSelect2Category();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function get_rs_canvass_image($id=null){
        $data = $this->mrsdetails->getRsCanvassImage($id);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

	public function get_modal_search_content(){
        $resultset = array();
        $post = $this->input->post();

		$data = array();
        $data["company"] = $this->tblProject->get_datatables();
        $data["post"] = $post;

        if(isset($post["project"]) && $post["project"]){
            $arrSections = array();
            $tempSections = $this->db->get_where("section", array("company"=>$post["project"]));
            if($tempSections->num_rows() > 0){
                $data["section"] = $tempSections->result();
            }
        }

        $supplier = $this->Suppliers->get_datatables();
        $data["suppliers"] = (isset($supplier) && $supplier)? $supplier: array();

		$html = $this->load->view("canvass_sheet/modal_content/advance_search/content", $data, true);
		$resultset["html"] = $html;

		echo json_encode($resultset);
	}

	public function rs_form(){
		if($this->session->userdata('logged_in')){
            $session_data = $this->session->userdata('logged_in');
            $data['id'] = $session_data['id'];
            $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
            $data['privileges'] = $session_data['privileges'];
            $data['group_id'] = $session_data['group_id'];
            $data['emp_id'] = $session_data['emp_id'];

			$mrsDetail_view = $this->core_layout->getUserPrivilege("MrsDetail_view");
			$viewpage = ($mrsDetail_view)? true: false;

            if ($viewpage) {
                $passParam['itemcode'] = $this->items->get_by_uom();
                $passParam['uom'] = $this->uom->get_uom();
                $passParam['employee'] = $this->emp->get_employee();
                $passParam['suppliers'] = $this->Suppliers->get_datatables();
                $passParam['location'] = $this->tblLocation->get_datatables();
                $passParam['project'] = $this->tblProject->get_datatables();
                $passParam['section'] = $this->tblSection->get_datatables();
                $passParam['purpose'] = $this->tblPurpose->get_datatables();
                $this->load->view('templates/header');
                $this->load->view('templates/nav',$data);
                $this->load->view('rs_form', $passParam);
                $this->load->view('templates/footer');
            }else{
                redirect('dashboard', 'refresh');
            }
        }else{
         redirect(uri_string(), 'refresh');
        }
	}

    public function ajax_list_uom()
    {

        $data1 = $this->uom->get_uom();
        $data  = array();
        foreach ($data1 as $Item_list) {
            $row    = array();
            $row[]  = $Item_list->uom_code;
            $row[]  = $Item_list->id;
            $data[] = $row;
        }
        echo json_encode($data);
    }

    public function ajax_list_item(){
        $data1 = $this->items->get_items();
        $data  = array();
        foreach ($data1 as $Item_list) {
            $row    = array();
            $row[]  = $Item_list->inventorycode;
            $row[]  = $Item_list->idinventoryitems;
            $row[]  = $Item_list->item_description;
            $data[] = $row;
        }
        echo json_encode($data);
    }

    public function ajax_list($last_id){
        $data  = array();
        $list  = $this->mrsdetails->get_by_id_2($last_id);
        $session_data = $this->session->userdata('logged_in');
        $privileges = $session_data['privileges'];
        $mrsno = 0;
        $canCancelRequest = false;
        for ($i=0; $i<sizeof($privileges); $i++) {
            if ($privileges[$i]->privilege_name == "cancel_request_item"){ $canCancelRequest = true; }
        }
		foreach ($list as $Mrslist) {
            $allowCancel = false;
            $row = array();
            $st = array();
            $dt = array();
            $status = $this->canvas_model->get_datatables_supplier_canvased($Mrslist->id);
            $getStat=null;
            $supplierStatus;

            $qHead = $this->db->get_where("gccmrs.mrshead", array("id"=>$Mrslist->mrshead_id));
            if($qHead->num_rows() == 1){
                $tempRow = $qHead->row();
                if(($tempRow->prepared_by == $session_data["id"] || $tempRow->prepared_by == $session_data["emp_id"])
                || ($tempRow->created_by == $session_data["id"] || $tempRow->created_by == $session_data["emp_id"])
                || $canCancelRequest == true){
                    $allowCancel = true;
                }
            }

			foreach ($status as $stats) {
				$getStat = $stats->isAwarded;
				$st[] = $stats->isAwarded;
				$dt[] = $st;
            }

            $requestedQty = ($Mrslist->edited_qty)? $Mrslist->edited_qty: $Mrslist->requested_qty;
            $tempQty = explode(".", $requestedQty);
            if(count($tempQty) == 2){
                $requestedQty = number_format($requestedQty, 2, ".", ",");
            }else{
                $requestedQty = number_format($requestedQty, 0, "", ",");
            }

            /*** $row[]    = $Mrslist->requested_qty; ***/
            $row[] = $requestedQty;
            $row[] = $Mrslist->uom;
            $row[] = $Mrslist->brand;
            $row[] = $Mrslist->description;
            $row[] = $Mrslist->specs;

			if(in_array(true,$dt)){
				$supplierStatus="PR - FOR APPROVAL";
				if($Mrslist->itemStatus !== 'PR - FOR APPROVAL'){
				  $supplierStatus=$Mrslist->itemStatus;
				}
			}else{
				$supplierStatus="PENDING";
			}

            $tempState = "<span class='badge badge-default custom-badge'>{$Mrslist->itemStatus}</span>";
            $row[] = $tempState;
            $btn='';

			for ($i=0; $i<sizeof($privileges); $i++) {
				if ($privileges[$i]->privilege_name == "edit_item_detail"&&$Mrslist->itemStatus == "PENDING") {
					$btn.='<a class="btn btn-sm btn-primary" href="javascript:void(0);" title="Edit" onclick="edit_mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-pencil"></i></a>';
				}
			}

			for ($i=0; $i<sizeof($privileges); $i++) {
				if($privileges[$i]->privilege_name == "delete_item_detail") {
					$btn.='<a class="btn btn-sm btn-danger" href="javascript:void(0);" title="Delete" onclick="delete_mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-trash"></i></a>';
				}
			}

			if(($Mrslist->itemStatus == "PENDING"|| $Mrslist->itemStatus == "CANVASSED") && $allowCancel == true) {
				$btn.='<a class="btn btn-sm btn-warning" href="javascript:void(0);" title="Cancel" onclick="cancel_mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-ban-circle"></i></a>';
			}
			if ($Mrslist->itemStatus == "Cancelled") {
				$btn.='<a class="btn btn-sm btn-warning" href="javascript:void(0);" title="Delete" disabled ><i class="glyphicon glyphicon-ban-circle"></i></a>';
			}

            $btn = ($btn)? $btn: "<i class='fa fa fa-lock fa-lg font-red'></i>";

			$row[] = $btn;
			$row[] = $Mrslist->main_cat.'-'.$Mrslist->sub_cat;
			$row[] = $Mrslist->served_qty;
			$data[] = $row;
			$mrsno = $Mrslist->mrshead_id;
		}

        $output = array(
            "recordsTotal" => $this->mrsdetails->count_all(),
            "recordsFiltered" => $this->mrsdetails->count_filtered(),
            "data" => $data,
            "mrsno" => $mrsno,
            "count" => $this->items->count_all()
        );

        echo json_encode($output);
    }

    public function print_a_document($id)
    {

        $list = $this->mrs_m->get_by_id_print($id);
        $data = array();
        $uom_arr = array();
        //$list1  = $this->mrsdetails->get_datatables_list_mrshead_print($id);
        $list1  = $this->mrsdetails->get_by_id_2($id);
        $data['mrsnumber'] =   $list->mrsnumber;
        $data['mrscontrolno'] =   $list->mrscontrolno;
        $data['date_requested'] =   $list->date_requested;
        $data['date_needed'] =   $list->date_needed;
        $data['date_prepared'] =   $list->date_prepared;
        //$getEmp = $this->emp->get_by_id($list->prepared_by);
        $data['prepared_by'] =  strtoupper($list->firstname.' '.$list->lastname);
        $data['isUrgent'] =   $list->isUrgent;
        $data['isBudgeted'] =   $list->isBudgeted;
        $data['purpose'] =   $list->purpose;
        $data['remarks'] =   $list->Remarks;
        $data['uom']  = $this->uom->get_uom();
        $data['data2']=$list1;
        $this->load->view('templates/header');
        $this->load->view('view_print_rr',$data);
    }

    public function pdf($id)
    {
        $this->load->helper('pdf_helper');

        $list = $this->mrs_m->get_by_id_print($id);
        $data = array();
        $uom_arr = array();
        $list1  = $this->mrsdetails->get_datatables_list_mrshead_print($id);

        $data['mrsnumber'] =   $list->mrsnumber;
        $data['mrscontrolno'] =   $list->mrscontrolno;
        $data['date_requested'] =   $list->date_requested;
        $data['date_needed'] =   $list->date_needed;
        $data['date_prepared'] =   $list->date_prepared;
        $data['prepared_by'] =   $list->employee_name;
        $data['isUrgent'] =   $list->isUrgent;
        $data['isBudgeted'] =   $list->isBudgeted;
        $data['purpose'] =   $list->purpose;
        $data['remarks'] =   $list->Remarks;

        $data['uom']  = $this->uom->get_uom();
        $data['data2']=$list1;

            $this->load->view('view_print_mrs',$data );
    }

    /*public function ajax_edit($id)
    {
        $data = $this->mrsdetails->get_by_id($id);
        $items = $this->items->get_items($data->itemcode);
        $str = null;
        $item=null;

        foreach ($items as $item) {
            $str=substr($item->stockCode,0,3);
        }

        $output = array(
            "data" => $data,
            "itemcode" => $str,
            "item"=>$data->itemcode
        );
       echo json_encode($output);
    }*/
    public function get_mrsdetails_id($id)
    {
       $data = $this->mrsdetails->get_by_id($id);
        echo json_encode($data);
    }
    //MUST QUERY IN MRSDETAILS
    public function ajax_edit($id)
    {
        //$data = $this->mrsdetails->get_by_id_in_assetdb($id);
        //$items = $this->items->get_items($data->itemcode);
        $mrsdetails = $this->mrsdetails->get_by_id($id);
        $str = null;
        $item=null;

       /* foreach ($items as $item) {
            $str=substr($item->stockCode,0,3);
        }
*/  
        $output = array(
            "data" => $mrsdetails,
            //"itemcode" => $str,
            //"item"=>$data->itemcode
        );
       echo json_encode($output);
    }

    public function ajax_recommend($id)
    {
      $data = $this->mrsdetails->get_by_id($id);
      echo json_encode($data);
    }

    public function getEmployeeDetail($id)
    {
        $data = $this->emp->get_by_id($id);
        echo json_encode($data);
    }

    public function ajax_editMRS($id)
    {
        $data = $this->mrs_m->get_by_id($id);
        echo json_encode($data);
    }

    public function getLastSupplier($id)
    {
        $data = $this->tblItemSupplier->getLastSupplier($id);
        echo json_encode($data);
    }

    public function search_asset()
    {
        $term = $this->input->post('term', TRUE);
        $cat = $this->input->post('cat', TRUE);
        $subcat = $this->input->post('subcat', TRUE);
        $this->InventoryitemsTbl->search_uom($term,$cat,$subcat);
    }

    public function search_uom()
    {
        $term = $this->input->post('term', TRUE);
        $this->uom->search_uom($term);
    }

    public function ajax_updateMRSold()
    {
        $data = array(
            'mrsnumber' => $this->input->post('itemcode'),
            'mrscontrolno' => $this->input->post('description'),
            '' => $this->input->post('requested_qty'),
            'uom' => $this->input->post('uom'),
            'specs' => $this->input->post('specs')
        );

        $this->MRS->update(array(
            'id' => $this->input->post('id')
        ), $data);
        echo json_encode(array(
            "status" => TRUE
        ));
    }

    public function ajax_receive($id)
    {
        $session_data = $this->session->userdata('logged_in');
        $curr_date = date("Y-m-d");
        $data = array(
            'served_qty' => $this->input->post('served_qty'),
            'itemStatus' => "Receive",
            'receive_remarks' => $this->input->post('remarks'),
            'receive_by' => $session_data['firstname'].' '.$session_data['lastname'],
            'receive_dt' => $curr_date,
            'rr' => $this->input->post('rr'),
        );
        $this->mrsdetails->update(array('id' => $id), $data);
        echo json_encode(array(
            "status" => TRUE
        ));
    }

    public function checkitem($id, $li, $checker)
    {

        $data = array(
            'status' => 1,
            'checked_by' => $checker
        );

        $this->MRS->update(array(
            'id' => $li
        ), $data);
        echo json_encode(array(
            "status" => TRUE
        ));
    }

    function generateReferenceNumber()
    {
        $refid = 1;
        $data1 = $this->refno->get_values($refid);
        $data  = array();
        $nv;
        $dr;
        $getrefno = '';

        if($data1==null)
        {
                    $last_month_of_the_day = date('l jS F', strtotime("next month last day + 1 day"));
                    $newDateReset = date("Y-m-d", strtotime($last_month_of_the_day));
                    $today = date("Y-m-");
                    $newValue = str_pad(1, 4, "0", STR_PAD_LEFT);
                    //$newunique = $today . $newValue;
                    $newunique =$newValue;
                    $data = array(
                        'NextValue' => 1,
                        'DateReset' => $newDateReset,
                        'CurrentValue' => $newunique
                    );
                    $insert = $this->refno->save($data);
                    return ($newunique);
        }
        else
        {
            foreach ($data1 as $Item_list) {
            $row    = array();
            $row[]  = $Item_list->NextValue;
            $row[]  = $Item_list->DateReset;
            $nv     = $Item_list->NextValue;
            $dr     = $Item_list->DateReset;
            $data[] = $row;
            }

            date_default_timezone_set('Asia/Singapore');
            $today       = date("y-m-");
            $currentDate = date("y-m-d");
            $currentDate2 = date("Y-m-d");
            $last_saturday_this_month = date('l jS F', strtotime("next month last day + 1 day"));

            $x = $nv; //value from db
            $x++;

            if ($currentDate2 == $dr)
            {
                $newCounter              = 1;
                $newValue                = str_pad($newCounter, 4, "0", STR_PAD_LEFT);
                //$newunique               = $today . $newValue;
                $newunique               = $newValue;
                $new_saturday_this_month = date('l jS F', strtotime("next month last day + 1 day"));
                $newDateReset            = date("Y-m-d", strtotime($last_saturday_this_month));
                $getrefno                = $newunique;
                $NewEntry                = array(
                    'NextValue' => $newCounter,
                    'CurrentValue' => $newunique,
                    'DateReset' => $newDateReset
                );
                $this->refno->update(array('id' => "1"), $NewEntry);
            }
            else{
                    $v = str_pad($x, 4, "0", STR_PAD_LEFT);
                    //$unique = $today . $v;
                    $unique = $v;
                    //$DateReset = date("Y-m-d", strtotime($last_saturday_this_month));
                    $updateEntry = array(
                            'NextValue' => $x,
                            'CurrentValue' => $unique
                    );
                    $getrefno = $unique;
                    $this->refno->update(array('id' => '1'), $updateEntry);
            }

            return ($getrefno);
        }
    }

    public function approveitem($id, $li, $approver)
    {

        $currDate  = date("Y-m-d");
        $mrsnumber = $this->generateReferenceNumber();
        $data      = array(
            'status' => 2,
            'approved_by' => $approver,
            'date_approved' => $currDate,
            'mrsnumber' => $mrsnumber
        );


        $this->MRS->update(array('id' => $li), $data);
        $this->ajax_updateMrsNoDetail($mrsnumber, $li);
        echo json_encode(array(
            "status" => TRUE
        ));
    }

    public function ajax_updateMrsNoDetail($mrsnumber, $mrsheadid)
    {
        $data = array(
            'mrs_number' => $mrsnumber
        );

        $this->MRSDET->update(array(
            'mrshead_id' => $mrsheadid
        ), $data);
    }

    public function cancelitem($id, $li, $canceller)
    {

        $currDate = date("Y-m-d");
        $data = array(
            'status' => 3,
            'cancelled_by' => $canceller,
            'DateCancelled' => $currDate
        );

        $this->MRS->update(array(
            'id' => $li
        ), $data);

        echo json_encode(array(
            "status" => TRUE,
            "next month" => $this->generateReferenceNumber()
        ));
    }

    public function cancel_mrs($id,$reason)
    {

        $currDate = date("Y-m-d");
        $data = array(
            'itemStatus' => "CANCELLED",
            "cancel_reason" => $reason,
        );

        $this->mrsdetails->update(array(
            'id' => $id
        ), $data);

        echo json_encode(array(
            "status" => TRUE,
        ));
    }

    public function ajax_add_mrs(){

	}

    public function ajax_addMRS()
    {
        date_default_timezone_set('Asia/Singapore');
        $currDate  = date("Y-m-d H:i:s");
        $isUrgent = $this->input->post('isUrgent');
        $urgent;
        $budgeted;
        $isBudgeted = $this->input->post('isBudgeted');
        $insert = '';
        $session_data = $this->session->userdata('logged_in');
        $project = $this->input->post('project');
        if($this->input->post('other_project')!=null){
            $project = $this->input->post('other_project');
        }

        $tempOtherSection = "";
        $section = $this->input->post('sectionx');
        if($section == "other section"){
            $tempOtherSection = $this->input->post('other_section');
        }

        /*** if($this->input->post('other_section')!=null){
            $section = $this->input->post('other_section');
        } ***/

        $purpose = $this->input->post('purpose_item');
        if($this->input->post('other_purpose')!=null){
            $purpose = $this->input->post('other_purpose');
        }

        $otherSection = $this->input->post('sub_section');
        if(is_array($otherSection) && count($otherSection) > 0){
            $otherSection = serialize($otherSection);
        }
        if($tempOtherSection){
            $otherSection = $tempOtherSection;
        }

        $urgent = ($isUrgent == "1")? 1: 0;
        $budgeted = ($isBudgeted)? 1: 0;

        $utype = '';
        $dneeded = '';

        /*if($this->input->post('urgent')=='Last Item'){
            $utype = 'Last Item';
        }else if($this->input->post('urgent')=='Safety'){
            $utype = 'Safety';
        }else if($this->input->post('urgent')=='Stop Operation'){
             $utype = 'Stop Operation';
        }else{
            $utype = 'Not Urgent';
        }

        if($this->input->post('urgent')=='safety' || $this->input->post('urgent')=='Stop Operation'){
            $dneeded =  date("Y-m-d H:i:s");
        }else if($this->input->post('urgent')=='Last Item'){
            $dneeded  = date('Y-m-d', strtotime($currDate. ' + 2 days'));
        }*/

        $urgentType = $this->input->post('urgent');
        $urgentDate = $this->input->post('urgency_date');
        $dneeded = $this->input->post('date_needed');

        $utype = ($urgentType)? $urgentType: 'Not Urgent';
        $urgentDate = $urgentDate? date("Y-m-d", strtotime($urgentDate)): "0000-00-00";

        /*** $tempUrgentType = strtolower($urgentType);
        if($tempUrgentType == 'safety' || $tempUrgentType =='stop operation'){
            $urgentDate =  date("Y-m-d", strtotime("+1 day"));
        }else if($tempUrgentType == 'last item'){
            $urgentDate  = date('Y-m-d', strtotime('+ 2 days'));
        } ***/
        
        $del_location = $this->input->post('deliverylocation');
        $otherLocation = $this->input->post('del_input');

        $mrsnumber = $this->generateReferenceNumber();

        $date = date_create($this->input->post('date_requested'));
        $date_reuqested = date_format($date,"Y-m-d");
        $getEmpDomain = $this->emp->get_by_id($this->input->post('emp_val'));
        //$getEmpCompany = $this->company->get_by_id($getEmpDomain->company_id);

        $requisitor = $this->input->post('emp_val');

        if($requisitor=="other"){
            $requisitor = $this->input->post('other_employee');
        }

        $date_encoded = date_format($date,"M d, Y");

        $get_rs = $this->mrsdetails->get_by_rs($this->input->post('mrs_controlno'));
        $mrscontrolno = $this->input->post('mrs_controlno');
        if($this->input->post('mrs_controlno')==null){
            $mrscontrolno = 'no data';
        }
        $data = array(
            'mrsnumber' => 'MRS'.$mrsnumber,
            'date_requested' => $currDate ,
            'mrscontrolno' => $mrscontrolno,
            'date_needed' => $dneeded,
            'date_encoded' => $currDate,
            'department_code' => $this->input->post('dep_code'),
            'domain_code' => ($getEmpDomain!="")? $getEmpDomain->company_id: 'N/A',
            'prepared_by' => $requisitor,
            'recommend_by' => $this->input->post('recommendedby'),
            'isUrgent' => $urgent,
            'isBudgeted' => $budgeted,
            'date_recommend ' => $this->input->post('date_recommended'),
            'DateCancelled' => $this->input->post('date_cancelled'),
            'encoded_by' => $session_data['id'],
            'status' => "PENDING",
            'purpose' => $this->input->post('purpose_item'),
            'purpose_reason' => $this->input->post('other_purpose'),
            'project' => $project,
            'section' =>  $section,
            'Remarks' => $this->input->post('remarks'),
            'email_of_log_user' => $session_data['email'],
            'delivery_location' => $del_location,
            'urgent_type' => $utype,
            'urgency_date' => $urgentDate,
            'created_dt' => $currDate ,
            'created_by' => $session_data['id']
        );

        $data["other_section"] = ($otherSection)? $otherSection: "";
        $data["other_location"] = ($otherLocation)? $otherLocation: "";

        $getGeneratedMrsNo = $mrsnumber;
        if($get_rs==null){
            $insert = $this->mrs_m->save($data);
        }

        echo json_encode(array(
            "status" => TRUE,
            "datas" => $data,
            "rs_stat" => $get_rs,
            "section" => $this->input->post('sectionx'),
            "lastInsertedId" => ($insert!=''?$insert:''),
            "mrs_number"=>$mrsnumber,
            //"2days" => $dneededx,
        ));
    }

    public function ajax_updateMRS(){
        $session_data = $this->session->userdata('logged_in');
        $isUrgent = $this->input->post('isUrgent');
        $urgent;
        $budgeted;
        date_default_timezone_set('Asia/Singapore');
        $currDate  = date("Y-m-d H:i:s");
        $isBudgeted = $this->input->post('isBudgeted');

        $project = $this->input->post('project');
        if($this->input->post('other_project')!=null){
            $project = $this->input->post('other_project');
        }

        $tempOtherSection = "";
        $section = $this->input->post('sectionx');
        if($section == "other section"){
            $tempOtherSection = $this->input->post('other_section');
        }
        /*** if($this->input->post('other_section')!=null){
            $section = $this->input->post('other_section');
        } ***/

        $otherSection = $this->input->post('sub_section');
        if(is_array($otherSection)){
            $otherSection = serialize($otherSection);
        }

        if($tempOtherSection){
            $otherSection = $tempOtherSection;
        }

        $urgent = ($isUrgent == "1")? 1: 0;
        $budgeted = ($isBudgeted)? 1: 0;

        $utype = '';
        $dneeded = '';

        /*** if($this->input->post('urgent')=='Last Item'){
            $utype = 'Last Item';
        }else if($this->input->post('urgent')=='Safety'){
            $utype = 'Safety';
        }else if($this->input->post('urgent')=='Stop Operation'){
             $utype = 'Stop Operation';
        }else{
            $utype = 'Not Urgent';
        }

        if($this->input->post('urgent')=='Safety' || $this->input->post('urgent')=='Stop Operation'){
            $dneeded =  date("Y-m-d H:i:s");
        }else if($this->input->post('urgent')=='Last Item'){
            $dneeded  = date('Y-m-d', strtotime($currDate. ' + 2 days'));
        }else{
            $dneeded = $this->input->post('date_needed');
        } ***/

        $urgentType = $this->input->post('urgent');
        $urgentDate = $this->input->post('urgency_date');
        $dneeded = $this->input->post('date_needed');

        $utype = ($urgentType)? $urgentType: 'Not Urgent';
        $urgentDate = $urgentDate? date("Y-m-d", strtotime($urgentDate)): "0000-00-00";
        
        /*** $tempUrgentType = strtolower($urgentType);
        if($tempUrgentType == 'safety' || $tempUrgentType =='stop operation'){
            $urgentDate =  date("Y-m-d", strtotime("+1 day"));
        }else if($tempUrgentType == 'last item'){
            $urgentDate  = date('Y-m-d', strtotime('+ 2 days'));
        } ***/

        $requisitor = $this->input->post('emp_val');

        if($requisitor=="other"){ $requisitor = $this->input->post('other_employee'); }
        $otherLocation = $this->input->post('del_input');

        $purpose = $this->input->post('purpose_item');
        if($this->input->post('other_purpose')!=null){
            $purpose = $this->input->post('other_purpose');
        }

        $date=date_create($this->input->post('date_requested'));
        $date_reuqested = date_format($date,"Y-m-d");
        $getEmpDomain = $this->emp->get_by_id($this->input->post('emp_val'));
        $date_encoded = date_format($date,"M d, Y");
        $data = array(
            'mrscontrolno' => $this->input->post('mrs_controlno'),
            'date_encoded' => $currDate,
            'department_code' => $this->input->post('dep_code'),
            'domain_code' => ($getEmpDomain!=""?$getEmpDomain->company_id:'N/A'),
            'prepared_by' => $requisitor,
            'recommend_by' => $this->input->post('recommendedby'),
            'isUrgent' => $urgent,
            'isBudgeted' => $budgeted,
            'urgent_type' => $utype,
            'urgency_date' => $urgentDate,
            'date_needed' => $dneeded,
            'date_recommend ' => $this->input->post('date_recommended'),
            'DateCancelled' => $this->input->post('date_cancelled'),
            'encoded_by' => $this->input->post('encoded_by'),
            'project' => $project,
            'section' => $section,
            'purpose' => $this->input->post('purpose_item'),
            'purpose_reason' => $this->input->post('other_purpose'),
            'delivery_location' => $this->input->post('deliverylocation'),
            'Remarks' => $this->input->post('remarks'),
            'pono' => $this->input->post('ponum'),
            'edited_dt' => $currDate ,
            'edited_by' => $session_data['id']
        );

        $data["other_section"] = ($otherSection)? $otherSection: "";
        $data["other_location"] = ($otherLocation)? $otherLocation: "";

        $this->mrs_m->update(array('id' => $this->input->post('mrsheadid')), $data);
        echo json_encode(array(
            "status" => TRUE,
            "section" => $section,
            "lastInsertedId" => $this->input->post('mrsheadid'),
            "urgent" => $utype,
        ));
    }

    public function ajax_addMRSDetails(){
        $dateNeeded = $this->input->post('date_needed2');
        $a = new DateTime($dateNeeded);
        $timestamp = $a->getTimestamp();
        $formatted_date = $a->format('Y-m-d');
        $currDate  = date("Y-m-d");
        /*** $dneeded = ''; ***/
        $cd;
        if($this->input->post('urgency_type_f') == 'Safety' || $this->input->post('urgency_type_f') == 'Stop Operation'){
            $cd=1; /*** $dneeded =  date("Y-m-d H:i:s"); ***/
        }else if($this->input->post('urgency_type_f')=='Last Item'){
            $cd=2; /*** $dneeded = date('Y-m-d', strtotime($currDate. ' + 2 days')); ***/
        }else{
            $cd=3; /*** $dneeded = $formatted_date; ***/
        }
        $urgent = $this->input->post('urgency_f');
        $urgencyType = $this->input->post('urgency_type_f');
        $utype = ($urgencyType)? $urgencyType: 'Not Urgent';

        /*** if($urgent=="Urgent"){ $urgent = $this->input->post('urgency_type_f'); }
        else{ $urgent = 'Regular'; } ***/

        $dneededx  = date('Y-m-d', strtotime($currDate. ' + 2 days'));
        $tempQty = $this->input->post('quantity_f');
        $tempQty = str_replace(",", "", $tempQty);

        $data = array(
            'requested_qty' => $tempQty,
            'uom' => $this->input->post('uom_f'),
            'description' => $this->input->post('item_f'),
            'specs' => $this->input->post('specs'),
            'date_needed'=>$dateNeeded,
            'urgent'=>$urgent,
            'itempurpose'=>$this->input->post('purpose2'),
            'itemStatus' => "PENDING",
            'urgent_type' => $utype,
            'category' => $this->input->post('category_f'),
            'mrshead_id' => $this->input->post('last_id'),
        );

        $insert = $this->mrsdetails->save($data);
        echo json_encode(array(
            "status" => TRUE,
            "datas" => $data,
            "lastInsertedId" => $insert,
            "2days" =>$dneededx,
            "3days" =>$cd,
            "urgent" => $this->input->post('urgency_type_f'),
        ));
    }

    public function itemaddsupplier()
    {
        $get_item = $this->mrsdetails->get_by_id($this->input->post('id'));
        $amount1 = str_replace(",", "", $this->input->post('s1amount'));
        $amount2 = str_replace(",", "", $this->input->post('s2amount'));
        $amount3 = str_replace(",", "", $this->input->post('s3amount'));
        $amount4 = str_replace(",", "", $this->input->post('s4amount'));
        $amount5 = str_replace(",", "", $this->input->post('s5amount'));

        $sup_nam1 = (explode("#",$this->input->post('s1name')));
        $sup_nam2 = (explode("#",$this->input->post('s2name')));
        $sup_nam3 = (explode("#",$this->input->post('s3name')));
        $sup_nam4 = (explode("#",$this->input->post('s4name')));
        $sup_nam5 = (explode("#",$this->input->post('s5name')));
            $data = array(
                'mrsdetailid' => $this->input->post('id'),
                's1item' => $get_item->description,
                's1qty' =>  $get_item->requested_qty,
                's1uom' =>  $get_item->uom,
                's2item' => $get_item->description,
                's2qty' =>  $get_item->requested_qty,
                's2uom' =>  $get_item->uom,
                's3item' => $get_item->description,
                's3qty' =>  $get_item->requested_qty,
                's3uom' =>  $get_item->uom,
                's4item' => $get_item->description,
                's4qty' =>  $get_item->requested_qty,
                's4uom' =>  $get_item->uom,
                's5item' => $get_item->description,
                's5qty' =>  $get_item->requested_qty,
                's5uom' =>  $get_item->uom,

                's1name' => ($sup_nam1!=null?$sup_nam1[0]:'NULL'),//$sup_nam1[0],//$this->input->post('s1name'),
                //'s1id' =>  $this->input->post('last_id'),
                's1amount' =>  $amount1,
                's1specs' => $this->input->post('s1specs'),
                's1term' =>  $this->input->post('s1terms'),
                //'s1method' =>  $this->input->post('s1method'),
                's1remarks' => $this->input->post('s1remarks'),
                's1brand' => $this->input->post('s1brand'),

                's2name' => $sup_nam2[0],//($sup_nam2!=null?$sup_nam2[0]:'NULLx'),//$sup_nam2[0],//$this->input->post('s2name'),
                //'s2id' =>  $this->input->post('last_id'),
                's2amount' =>  $amount2,
                's2specs' => $this->input->post('s2specs'),
                's2term' =>  $this->input->post('s2terms'),
                //'s2method' =>  $this->input->post('s2method'),
                's2remarks' => $this->input->post('s2remarks'),
                's2brand' => $this->input->post('s2brand'),
                's3name' => ($sup_nam3!=null?$sup_nam3[0]:'NULL'),//$sup_nam3[0],//$this->input->post('s3name'),
                //'s3id' =>  $this->input->post('last_id'),
                's3amount' =>  $amount3,
                's3specs' => $this->input->post('s3specs'),
                's3term' =>  $this->input->post('s3terms'),
                //'s3method' =>  $this->input->post('s3method'),
                's3remarks' => $this->input->post('s3remarks'),
                's3brand' => $this->input->post('s3brand'),
                's4name' => ($sup_nam4!=null?$sup_nam4[0]:'NULL'),//$sup_nam4[0],//$this->input->post('s4name'),
                //'s4id' =>  $this->input->post('last_id'),
                's4amount' =>  $amount4,
                's4specs' => $this->input->post('s4specs'),
                's4term' =>  $this->input->post('s4terms'),
                //'s4method' =>  $this->input->post('s4method'),
                's4remarks' => $this->input->post('s4remarks'),
                's4brand' => $this->input->post('s4brand'),
                's5name' =>($sup_nam5!=null?$sup_nam5[0]:'NULL'),// $sup_nam5[0],//$this->input->post('s5name'),
                //'s5id' =>  $this->input->post('last_id'),
                's5amount' =>  $amount5,
                's5specs' => $this->input->post('s5specs'),
                's5term' =>  $this->input->post('s5terms'),
                //'s5method' =>  $this->input->post('s5method'),
                's5remarks' => $this->input->post('s5remarks'),
                's5brand' => $this->input->post('s5brand'),
                's1comment' => (sizeof($sup_nam1)==2?$sup_nam1[1]:''),
                's2comment' => (sizeof($sup_nam2)==2?$sup_nam2[1]:''),
                's3comment' => (sizeof($sup_nam3)==2?$sup_nam3[1]:''),
                's4comment' => (sizeof($sup_nam4)==2?$sup_nam4[1]:''),
                's5comment' => (sizeof($sup_nam5)==2?$sup_nam5[1]:''),
            );
            $insert = $this->tblItemSupplier->save($data);

            //update mrsdetails
            //manual change to canvassed
            /*$data = array(
                'itemStatus' => 'CANVASSED'
            );
            $update = $this->mrsdetails->update(array('id' => $this->input->post('id')), $data);*/
            echo json_encode(array(
            "status" => TRUE,
            "data" => $data,
            "amount1"=> $this->input->post('s1amount'),
            "last_id" => $insert,
            "sup2"=>$sup_nam2[0]
        ));
    }

    public function itemupdatesupplier()
    {

        $amount1 = str_replace(",", "", $this->input->post('s1amount'));
        $amount2 = str_replace(",", "", $this->input->post('s2amount'));
        $amount3 = str_replace(",", "", $this->input->post('s3amount'));
        $amount4 = str_replace(",", "", $this->input->post('s4amount'));
        $amount5 = str_replace(",", "", $this->input->post('s5amount'));

        $sup_nam1 = (explode("#",$this->input->post('s1name')));
        $sup_nam2 = (explode("#",$this->input->post('s2name')));
        $sup_nam3 = (explode("#",$this->input->post('s3name')));
        $sup_nam4 = (explode("#",$this->input->post('s4name')));
        $sup_nam5 = (explode("#",$this->input->post('s5name')));

            $data = array(
                's1name' =>$sup_nam1[0],// ($sup_nam1!=null?preg_replace('/[ \t]+/', ' ', preg_replace('/\s*$^\s*/m', "\n", $sup_nam1[0])):null),//$this->input->post('s1name'),
                //'s1id' =>  $this->input->post('last_id'),
                's1amount' =>  $amount1,
                's1specs' => $this->input->post('s1specs'),
                's1term' =>  $this->input->post('s1terms'),
                //'s1method' =>  $this->input->post('s1method'),
                's1remarks' => $this->input->post('s1remarks'),
                's1brand' => $this->input->post('s1brand'),

                's2name' => $sup_nam2[0],// ($sup_nam2!=null?preg_replace('/[ \t]+/', ' ', preg_replace('/\s*$^\s*/m', "\n", $sup_nam2[0])):null),//$this->input->post('s2name'),
                //'s2id' =>  $this->input->post('last_id'),
                's2amount' =>  $amount2,
                's2specs' => $this->input->post('s2specs'),
                's2term' =>  $this->input->post('s2terms'),
                //'s2method' =>  $this->input->post('s2method'),
                's2remarks' => $this->input->post('s2remarks'),
                's2brand' => $this->input->post('s2brand'),
                's3name' => $sup_nam3[0],// ($sup_nam3!=null?preg_replace('/[ \t]+/', ' ', preg_replace('/\s*$^\s*/m', "\n", $sup_nam3[0])):null),//$this->input->post('s3name'),
                //'s3id' =>  $this->input->post('last_id'),
                's3amount' =>  $amount3,
                's3specs' => $this->input->post('s3specs'),
                's3term' =>  $this->input->post('s3terms'),
                //'s3method' =>  $this->input->post('s3method'),
                's3remarks' => $this->input->post('s3remarks'),
                's3brand' => $this->input->post('s3brand'),
                's4name' =>  $sup_nam4[0],//($sup_nam4!=null?preg_replace('/[ \t]+/', ' ', preg_replace('/\s*$^\s*/m', "\n", $sup_nam4[0])):null),//$this->input->post('s4name'),
                //'s4id' =>  $this->input->post('last_id'),
                's4amount' =>  $amount4,
                's4specs' => $this->input->post('s4specs'),
                's4term' =>  $this->input->post('s4terms'),
                //'s4method' =>  $this->input->post('s4method'),
                's4remarks' => $this->input->post('s4remarks'),
                's4brand' => $this->input->post('s4brand'),
                's5name' =>  $sup_nam5[0],//($sup_nam5!=null?preg_replace('/[ \t]+/', ' ', preg_replace('/\s*$^\s*/m', "\n", $sup_nam5[0])):null),//$this->input->post('s5name'),
                //'s5id' =>  $this->input->post('last_id'),
                's5amount' =>  $amount5,
                's5specs' => $this->input->post('s5specs'),
                's5term' =>  $this->input->post('s5terms'),
                //'s5method' =>  $this->input->post('s5method'),
                's5remarks' => $this->input->post('s5remarks'),
                's5brand' => $this->input->post('s5brand'),
                's1comment' => (sizeof($sup_nam1)==2?$sup_nam1[1]:''),// ($sup_nam1!=null?($sup_nam1[1]!=null?$sup_nam1[1]:''):''),
                's2comment' => (sizeof($sup_nam2)==2?$sup_nam2[1]:''),//($sup_nam2!=null?($sup_nam2[1]!=null?$sup_nam2[1]:''):''),
                's3comment' => (sizeof($sup_nam3)==2?$sup_nam3[1]:''),//($sup_nam3!=null?($sup_nam3[1]!=null?$sup_nam3[1]:''):''),
                's4comment' => (sizeof($sup_nam4)==2?$sup_nam4[1]:''),//($sup_nam4!=null?($sup_nam4[1]!=null?$sup_nam4[1]:''):''),
                's5comment' => (sizeof($sup_nam5)==2?$sup_nam5[1]:''),//($sup_nam5!=null?($sup_nam5[1]!=null?$sup_nam5[1]:''):''),
            );
            $update = $this->tblItemSupplier->update(array('mrsdetailid' => $this->input->post('id')), $data);
            echo json_encode(array(
            "status" => TRUE,
            "id" => $this->input->post('id'),
            "amount1"=>$this->input->post('s1amount')
        ));
    }


    public function update_to_canvassed()
    {
        $data = array(
            'itemStatus' => 'CANVASSED'
        );
        $data_awarded = array(
               's1isawarded' => 0,
               's2isawarded' => 0,
               's3isawarded' => 0,
               's4isawarded' => 0,
               's5isawarded' => 0,
          );
        $this->mrsdetails->update(array('id' => $this->input->post('id')), $data);
        $this->tblItemSupplier->update(array('mrsdetailid' => $this->input->post('id')), $data_awarded);
        echo json_encode(array(
            "status" => TRUE,
        ));
    }

    public function cancelpr($id)
    {
        $get_pr_detail = $this->tblPrbody->get_pr_id($id);

        foreach ($get_pr_detail as $key)
        {
            //$get_pr_body_det = $this->tblPrbody->get_itemsupplier_id($key->itemsupplier_id);
            $data1 = array(
                'status' => 'Cancelled PO',
                'prno' => ''
            );
            $update = $this->tblItemSupplier->update(array('id' => $key->itemsupplier_id), $data1);

            $data2 = array(
                'itemStatus' => 'Cancelled PO',
                'itempr' => ''
            );
            $update = $this->mrsdetails->update(array('id' => $key->mrsbody_id), $data2);
        }

         $data3 = array(
                'pr_status' => 'Cancelled PO',
            );
            $update = $this->tblPrhead->update(array('id' => $id), $data3);

          echo json_encode(array(
            "status" => TRUE,
        ));
    }

    public function add_item_to_tbl($id)
    {

        $a = new DateTime($this->input->post('date_needed'));
        $timestamp = $a->getTimestamp(); // Unix timestamp
        $formatted_date = $a->format('Y-m-d'); // 2003-10-16
        $currDate  = date("Y-m-d");
        $get_item = $this->InventoryitemsTbl->get_by_id($id);
        $dneeded = '';
        if($this->input->post('urgent')=='Safety' || $this->input->post('urgent')=='Stop Operation'){
            $dneeded =  date("Y-m-d H:i:s");
        }else if($this->input->post('urgent')=='Last Item'){
            $dneeded  = date('Y-m-d', strtotime($currDate. ' + 2 days'));
        }else{
            $dneeded = $formatted_date;
        }
        $data = array(
            'requested_qty' => $this->input->post('requested_qty'),
            'uom' => $get_item->uom,
            //'brand' => $this->input->post('brand'),
            'description' => $get_item->item_description,
            'specs' => $this->input->post('specs'),
            'purpose' => $this->input->post('purpose_item'),
            'category' => $this->input->post('item_cat'),
            'date_needed'=>$dneeded,
            'urgent'=>$this->input->post('urgent'),
            'itemStatus' => "FOR CANVASSING",
            'itempurpose'=>$this->input->post('purpose2'),
            //'model'=>$this->input->post('model'),
            //'itempr' => "pending",
            //'itempo' => "pending",
            'stock_code' => $get_item->inventorycode,
            'mrshead_id' => $this->input->post('last_id'),
        );
        $insert = $this->mrsdetails->save($data);
        echo json_encode(array(
            "status" => TRUE,
            "datas" => $data,
            "lastInsertedId" => $insert,
            "item" => $get_item
        ));
    }

    public function update_item_to_tbl($id)
    {

        $a = new DateTime($this->input->post('date_needed'));
        $timestamp = $a->getTimestamp(); // Unix timestamp
        $formatted_date = $a->format('Y-m-d'); // 2003-10-16
        $currDate  = date("Y-m-d");
        $get_item = $this->InventoryitemsTbl->get_by_id($id);
        $dneeded = '';
        if($this->input->post('urgent')=='Safety' || $this->input->post('urgent')=='Stop Operation'){
            $dneeded =  date("Y-m-d H:i:s");
        }else if($this->input->post('urgent')=='Last Item'){
            $dneeded  = date('Y-m-d', strtotime($currDate. ' + 2 days'));
        }else{
            $dneeded = $formatted_date;
        }
        $data = array(
            'requested_qty' => $this->input->post('requested_qty'),
            'uom' => $get_item->uom,
            'itempo' => $this->input->post('ponum'),
            //'brand' => $this->input->post('brand'),
            'description' => $get_item->item_description,
            'specs' => $this->input->post('specs'),
            'purpose' => $this->input->post('purpose_item'),
            'category' => $this->input->post('item_cat'),
            'date_needed'=>$dneeded,
            'urgent'=>$this->input->post('urgent'),
            'itemStatus' => "FOR CANVASSING",
            'itempurpose'=>$this->input->post('purpose2'),
            //'model'=>$this->input->post('model'),
            //'itempr' => "pending",
            //'itempo' => "pending",
            'stock_code' => $get_item->inventorycode,
            'mrshead_id' => $this->input->post('last_id'),
        );
       // $insert = $this->mrsdetails->save($data);
       $update = $this->mrsdetails->update(array(
            'id' => $this->input->post('id')
        ), $data);
        
        echo json_encode(array(
            "status" => TRUE,
            "datas" => $data,
            "lastInsertedId" => $update,
            "item" => $get_item
        ));
    }

    public function ajax_item_pono()
    {
        $currDate  = date("Y-m-d");
        $session_data = $this->session->userdata('logged_in');
        $data = array(
            'update_po_dt' => $currDate,
            'update_po_by' => $session_data['firstname'].' '.$session_data['lastname'],
            'itempo' => $this->input->post('pono'),
        );
       $update = $this->mrsdetails->update(array('id' => $this->input->post('mrsdetailid')), $data);
        echo json_encode(array(
            "status" => TRUE,
        ));
    }

    public function ajax_update(){
        $a = new DateTime($this->input->post('date_needed2'));
        $timestamp = $a->getTimestamp(); // Unix timestamp
        $formatted_date = $a->format('Y-m-d'); // 2003-10-16
        $currDate  = date("Y-m-d");
        $dneeded = '';

        /*** if($this->input->post('urgent')=='Safety' || $this->input->post('urgent')=='Stop Operation'){
            $dneeded =  date("Y-m-d H:i:s");
        }else if($this->input->post('urgent')=='Last Item'){
            $dneeded  = date('Y-m-d', strtotime($currDate. ' + 2 days'));
        }else{
            $dneeded = $formatted_date;
        }
        $urgent = $this->input->post('urgency_f');
        if($urgent=="Urgent"){
            $urgent = $this->input->post('urgency_type_f');
        } ***/

        $urgent = $this->input->post('urgency_f');
        $urgencyType = $this->input->post('urgency_type_f');
        $utype = ($urgencyType)? $urgencyType: 'Not Urgent';

        $tempQty = $this->input->post('quantity_f');
        $tempQty = str_replace(",", "", $tempQty);

        $data = array(
            'requested_qty' => $tempQty,
            'uom' => $this->input->post('uom_f'),
            'description' => $this->input->post('item_f'),
            'specs' => $this->input->post('specs'),
            'date_needed'=>$dateNeeded,
            'urgent'=>$urgent,
            'urgent_type'=>$utype,
            'itempurpose'=>$this->input->post('purpose2'),
            'category' => $this->input->post('category_f'),
            'mrshead_id' => $this->input->post('last_id'),
        );
        $this->mrsdetails->update(array(
            'id' => $this->input->post('id_item')
        ), $data);
        echo json_encode(array(
            "status" => TRUE
        ));
    }

    public function ajax_delete($id)
    {
        $this->mrsdetails->delete_by_id($id);
        echo json_encode(array(
            "status" => TRUE
        ));
    }

    public function ajax_awardSupplier($cancasedid)//,$supplierid,$mrsdetailid)
    {
         $list  = $this->canvas_model->get_datatables_supplier_list_id($cancasedid);
         $data  = array();
            foreach ($list as $Mrslist)
            {
                $getSupllierName = $this->Suppliers->get_by_id($Mrslist->supplierid);
                $getItemName = $this->items->get_by_id($Mrslist->itemcode);
                $row       = array();
                $row[]     = $Mrslist->id;
                $row[]     = $Mrslist->supplierid;
                $row[]     = $Mrslist->mrsdetailid;
                $row[]     = $Mrslist->mrsheadid;
                $data[] = $row;
            }
            $output = array(
                "data" => $data
            );
            echo json_encode($output);
    }

    public function ajax_editSupplier($id)//,$supplierid,$mrsdetailid)
    {
        $data = $this->canvas_model->get_by_id($id);
        echo json_encode($data);
    }

    public function ajax_updateawardSupplier($datas = array())
    {
        //1 is Awarded 2 is not
       $Inputdata = array(
            'isAwarded' => 1
        );
       $Inputdata2 = array(
            'isAwarded' => 2
        );

        $mrsdetails = array(
            //'itemStatus' => 'CANVASED'
            //'itemStatus' => 'PR - FOR APPROVAL'
            'itemStatus' => 'AWARDED'
        );

       //$mrs = array('status'=>'CANVASED');
      // $mrs = array('status'=>'PR - FOR APPROVAL');
       $mrs = array('status'=>'AWARDED');

         $data  = array();
        $id_string = explode(",", $datas);
        //print_r($datas);
        $this->canvas_model->update(array('id' => $id_string[0],'supplierid' => $id_string[1],'mrsdetailid' => $id_string[2]), $Inputdata);
        //usleep(5000000);
        $this->canvas_model->update(array('isAwarded'=>NULL,'mrsdetailid' => $id_string[2]), $Inputdata2);

        $this->mrs_m->update(array('id' => $id_string[3]), $mrs);

        $this->mrsdetails->update(array('id' => $id_string[2]), $mrsdetails);

        echo json_encode(array(
            "status" => TRUE,
            "data" => $data,
            "array 0"=>$id_string[0],
            "array 1"=>$id_string[1],
            "array 2"=>$id_string[2]
        ));
    }

    public function ajax_cancelupdateawardSupplier($datas = array())
    {
        $Inputdata = array(
            'isAwarded' => NULL
        );
         $mrsdetails = array(
            'itemStatus' => 'CANCELLED'
        );
        $data  = array();
        $id_string = explode(",", $datas);
        $this->canvas_model->update(array('id' => $id_string[0],'supplierid' => $id_string[1],'mrsdetailid' => $id_string[2]), $Inputdata);
        $this->mrsdetails->update(array('id' => $id_string[2]), $mrsdetails);
         echo json_encode(array(
            "status" => TRUE,
            "data" => $data,
            "array 0"=>$id_string[0],
            "array 1"=>$id_string[1],
            "array 2"=>$id_string[2]
        ));
    }

    public function addSupplier()
    {
        $data = array(
            'supplierid' => $this->input->post('suppliers'),
            'price' => $this->input->post('price'),
            'itemcode' => $this->input->post('mrsdetailsid_item_code'),
            'mrsdetailid' => $this->input->post('mrsdetailsidCx'),
            'mrsheadid' => $this->input->post('mrsheadidSupp'),
            'method' => $this->input->post('method_canvas'),
            'delivery' => $this->input->post('delivery'),
            'brand' => $this->input->post('supp_brand'),
            'remarks' => $this->input->post('supp_rem'),
            'model' => $this->input->post('model'),
        );
        $insert = $this->canvas_model->save($data);
        $this->UpdateStatus($this->input->post('mrsdetailsidCx'));
        echo json_encode(array(
            "status" => TRUE,
            "itemcode" => $this->input->post('itemcode'),
            "mrsdetailid"=>$this->input->post('mrsdetailsidCx')
        ));
    }

    public function updateSupplier()
    {
        $data = array(
            'supplierid' => $this->input->post('suppliers'),
            'price' => $this->input->post('price'),
            'itemcode' => $this->input->post('mrsdetailsid_item_code'),
            'mrsdetailid' => $this->input->post('mrsdetailsidCx'),
            'mrsheadid' => $this->input->post('mrsheadidSupp'),
            'method' => $this->input->post('method_canvas'),
            'delivery' => $this->input->post('delivery'),
            'brand' => $this->input->post('supp_brand'),
            'remarks' => $this->input->post('supp_rem'),
            'model' => $this->input->post('model'),
        );
        $this->canvas_model->update(array('id' => $this->input->post('canvassed_id')), $data);
        $this->UpdateStatus($this->input->post('mrsdetailsidCx'));
        echo json_encode(array(
            "status" => TRUE,
            "itemcode" => $this->input->post('itemcode'),
            "mrsdetailid"=>$this->input->post('mrsdetailsidCx')
        ));
    }

    public function UpdateStatus($id){
        $get_data = $this->mrsdetails->get_by_id($id);
        if($get_data->itemStatus=='FOR CANVASSING'){
            $mrsdetails = array('itemStatus' => 'CANVASSED');
            $this->mrsdetails->update(array('id' => $id), $mrsdetails);
        }
    }

    public function supplier_list($last_id)
    {
            $list          = $this->canvas_model->get_datatables_supplier_list($last_id);
            //$list          = $this->canvas_model->get_datatables_supplier_list_quotation($last_id);
            $data          = array();
            $mrsno         = 0;
            $isAwardedSupp = "";
            $suppId=0;
            $mrsdetailid=0;
            $rowID=0;
            $getItemName="";
            $getItemUOM="";
            $getUOM="";
            $getQTY="";
            $getDescription="";
            $getSpecification="";
            $dataDetail = $this->mrsdetails->get_by_id($last_id);
            //$getItemUOM = $this->uom->get_by_id($dataDetail->uom);//error
           // $getPurpose = $this->mrs_m->get_by_id($dataDetail->mrshead_id);
            $session_data = $this->session->userdata('logged_in');
            $privileges = $session_data['privileges'];




            $asset = array();
            $nh=array();
              $q2=array();
            $mrsheads="mrsheads";
            foreach ($list as $Mrslist)
            {
                $getSupllierName = $this->Suppliers->get_by_id($Mrslist->supplierid);
                $getItemNameDescription = $this->items->get_by_asset($Mrslist->itemcode);
                $asset[] =       $getItemNameDescription;
                $asset[] = $Mrslist->itemcode;
                $row       = array();
                $row[]     = $getSupllierName->supplier_name;
                $row[]     = $Mrslist->id;
                $rowID= $Mrslist->id;
               $getItemName=$getItemNameDescription->assetname;
               $getItemUOM=$getItemNameDescription->uom;
                $row[]     = $Mrslist->terms;
                $row[]     = $Mrslist->delivery;
                $row[]     = $Mrslist->specification;
                $row[]     = $Mrslist->specification;

                $row[]     = $Mrslist->Price;
                //echo $Mrslist->mrsheadid.' mrsheaddid this';
                $mrsheads = $Mrslist->mrsheadid;
                $awardedSupplier;
                $classA="";
                $classB="";
                if($Mrslist->isAwarded==1){
                    $awardedSupplier="AWARDED";
                    $classA="hidden";
                    $classB="";
                }else{
                        $awardedSupplier="---";
                        $classA="";
                        $classB="hidden";
                }

                $row[]  = $awardedSupplier;

                 if($last_id!=null){
                $suppId = $Mrslist->supplierid;
                }
                if($last_id!=null){
                    $mrsdetailid = $Mrslist->mrsdetailid;
                }

                $btn = '';
                for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "cancel_uncancel_supplier") {
                    $btn.='<a class="btn btn-sm btn-warning '.$classA.'" href="javascript:void(0);"   title="Award Supplier" onclick="award_supplier(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-tag"></i> </a>  <a class="btn btn-sm btn-danger '.$classB.'" href="javascript:void(0);"   title="Cancel Award" onclick="cancel_award_supplier(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-tag"></i> </a>';
                    }
                }
                $btn.='
                <a class="btn btn-sm btn-danger" href="javascript:void(0);"   title="Cancel Award" onclick="delete_supplier(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-trash"></i> </a>

                <a class="btn btn-sm btn-primary" href="javascript:void(0);"   title="Edit Award" onclick="edit_supplier(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-pencil"></i> </a>';

                $row[] = $btn;
                  //   $row[] = $Mrslist->quotation;
                $q1 = array();
                $new_quotes="<a href='<?php echo base_url('server/php/files/')?>/".$Mrslist->quotation."'>".$Mrslist->quotation."</a>";
            //    echo $new_quotes;
                     $t1 = explode("*",  urldecode($Mrslist->quotation));
                     $q1[]=$t1;
                     $nq="";
                        $hold='<a href="<?php echo base_url("server/php/files/")?>/"';
                       /* for ($i=0; $i<count($t1)-1; $i++)
                        {
                            $hold+=$t1[$i];
                            echo $t1[$i];
                        } */
                        foreach ($t1 as $q ) {
                            $q2[]="<a href='<?php echo base_url('server/php/files/')?>".$q."'>".$q."</a>";
                          /*  $nq.='<a href="<?php echo base_url("server/php/files/")?>"'.$q.'">'.$q.'</a>';*/
                          //  $nq.="<a href='".base_url()."server/php/files/".$q."''>".$q."</a> ";

                            $nq.="<a href='".base_url()."server/php/files/".$q."' download='".$q."'>".$q."</a> ";

                           //print "<img id='dynamic1' vspace='15' src=".site_url()."uploads/".$ids.".jpg>";
                         //   $hold=$hold.$q.'>'.$q.'</a>';
                            //echo $q;
                         $nh[] = $q;
                        }

                      $row[] =$t1;
                      $row[]= rtrim($nq, ',');//$nq;
                      $row[]     = $Mrslist->brand;
                $row[]     = $Mrslist->remarks;
                $row[]     = $Mrslist->model;

                $data[] = $row;
            }

                $output = array(
                    "data" => $data,
                    "Awarded" => $isAwardedSupp,
                    "supplierId" =>$suppId,
                    "mrsdetailid"=>$mrsdetailid,
                    "rowID"=>$rowID,
                    "itemName"=>$getItemName,
                    "uom"=> $getItemUOM,//$getItemUOM->uom_code .' | '.$getItemUOM->uom_desc,
                    "detail"=>$dataDetail,
                    "mrsheadid"=>$mrsheads,//ERROR OCCUR BECAUSE LINE 693 HAS NO DATA AT ALL
                    "last_id"=> $last_id,
                    "list"=>$list,
                    "asset"=>$asset,
                    //"hold"=>$hold,
                    "quotation"=>$q2
                );
            //output to json format
            echo json_encode($output);
    }

    public function view_all_canvased_item()
    {

        $list  = $this->canvas_model->view_all_canvased_items();
        $data = array();
        foreach ($list as $Mrslist)
        {
            $status;
            $getSupllierName = $this->Suppliers->get_by_id($Mrslist->supplierid);
            $itemname = $this->items->get_by_id($Mrslist->itemcode);
            $prepared_by =   $this->emp->get_by_id($Mrslist->prepared_by);

            $emp   = $this->emp->get_by_id($Mrslist->prepared_by);
            $row   = array();
            $row[] = $Mrslist->mrsnumber;
            $row[] = $Mrslist->headId;
            $row[] = $Mrslist->description;
            $row[] = $Mrslist->price;
            $row[] = $getSupllierName->supplier_name;
            $row[] = $Mrslist->itemStatus;
            $row[] = $Mrslist->purpose;
            $row[] =  $emp->lastname.','.$emp->firstname.' '.$emp->middlename;//$prepared_by->employee_name;
            $row[] = $Mrslist->domain_code;
            $row[] ='<a class="btn btn-sm btn-primary" href="javascript:void()" title="Edit" onclick="view_canvased_items('."'".$Mrslist->DetailID."'".')"><i class="glyphicon glyphicon-pencil"></i></a>';

            $data[] = $row;
        }

        $output = array(
            "data" => $data
        );
        //output to json format
        echo json_encode($output);
    }

    public function view_all_canvased_items_param($status)
    {

        $list  = $this->canvas_model->view_all_canvased_items_param($status);

        $data = array();

        foreach ($list as $Mrslist)
        {

            $status;
            $getSupllierName = $this->Suppliers->get_by_id($Mrslist->supplierid);
            $itemname = $this->items->get_by_id($Mrslist->itemcode);
            $prepared_by =   $this->emp->get_by_id($Mrslist->prepared_by);
            $row   = array();
            $row[] = $Mrslist->mrsnumber;
            $row[] = $Mrslist->headId;
            $row[] = 'erro description';//$itemname->description;
            $row[] = $Mrslist->price;
            $row[] = $getSupllierName->supplier_name;
            $row[] = $Mrslist->itemStatus;
            $row[] = $Mrslist->purpose;
            $row[] = 'error emp name';//$prepared_by->employee_name;
            $row[] = $Mrslist->domain_code;
            $row[] ='<a class="btn btn-sm btn-primary" href="javascript:void()" title="Edit" onclick="view_canvased_items('."'".$Mrslist->DetailID."'".')"><i class="glyphicon glyphicon-pencil"></i></a>';

            $data[] = $row;
        }

        $output = array(
            "data" => $data
        );
        //output to json format
      //redirect('Awards',$output);
        echo json_encode($output);
    }

    public function approvedSupplier($id)
    {
       $Inputdata = array(
            'isApproved' => 1
       );

        $this->canvas_model->update(array('id' => $id), $Inputdata);
        $mrsIDddetail=$this->canvas_model->get_datatables_supplier_list_id($id);
        $getMrsDetailID;

        foreach ($mrsIDddetail as $Mrslist)
        {
            $getMrsDetailID = $Mrslist->mrsdetailid;
        }

         echo json_encode(array(
            "status" => TRUE,
            "data" => $Inputdata,
            "id"=>$id,
            "mrsdetailid"=>$getMrsDetailID
        ));
    }


    public function approveItemStatus($data,$id,$mrsnumber)
    {
       $Inputdata = array(
            'itemStatus' => $data
        );
       $mrs = array(
            'status' => $data
        );

        $this->mrsdetails->update(array('id' => $id), $Inputdata);
        $this->mrs_m->update(array('id' => $mrsnumber), $mrs);
         /*$getMrsDet = $this->mrsdetails->get_by_id($id);
         $getMrsAwardedSuppliers= $this->canvas_model->get_datatables_supplier_list($getMrsDet->id);
         $getMrsDetItem = $this->items->get_by_id($getMrsDet->itemcode);
         $getMrsDetUom = $this->uom->get_by_id($getMrsDet->uom);
         $getMrsPreparedBy=$this->mrs_m->get_by_id($getMrsDet->mrshead_id);
         $getPreparedBy = $this->emp->get_by_id($getMrsPreparedBy->prepared_by);
            $config = Array(
                'protocol' => 'smtp',
                'smtp_host' => 'ssl://smtp.googlemail.com',//http://222.127.236.179/ ssl://smtp.googlemail.com mail.gccph.com
                'smtp_port' => 465,//25 465
                'smtp_user' => 'procureaide@gmail.com',//jc0cjp@gmail.com procureaide@gccph.com
                'smtp_pass' => 'user!234',
               // 'smtp_crypto'=>'tls',
                'mailtype'  => 'html',
                'charset'   => 'iso-8859-1'//Content-Type: text/html; charset=iso-8859-1\r\n
            );


                $this->load->library('email', $config);
                $this->email->set_newline("\r\n");

                $this->email->from("procureaide@gmail.com", "Procurement System");
                // Receiver email address.for single email
                $this->email->to("jclucasan@gccph.com");
                $this->email->cc('procureaide@gccph.com');
                //send multiple email
                //$this->email->to(abc@gmail.com,xyz@gmail.com,jkl@gmail.com);
                // Subject of email

                $message = "Item: ".$getMrsDetItem->inventorycode."|".$getMrsDetItem->item_description."\r\n";
                $message .= "Description: ".$getMrsDet->description."\r\n";
                $message .= "Unit: ".$getMrsDetUom->code."\r\n";
                $message .= "Specification: ".$getMrsDet->specs."\r\n";
                $message .= "Purpose: "."\r\n";
                $message .= "Status: ".$getMrsDet->itemStatus."\r\n";
                $message .= "Prepared By: ".$getPreparedBy->employee_name."\r\n";
                $message .="<html><body><table  border='0' cellpadding='0' cellspacing='0' height='100%' width='100%'>
                <thead>
                <tr>
                  <th>Supplier</th>
                  <th>Terms</th>
                  <th>Delivery</th>
                  <th>Specification</th>
                  <th>Price</th>
                  <th>Status</th>
                </tr></thead><tbody>";

                $getStatus;
                 foreach($getMrsAwardedSuppliers as $match){

                        $getSupllierName = $this->Suppliers->get_by_id($match->supplierid);
                            if($match->isAwarded=="1"){
                                $getStatus="Awarded";
                                $approved_supplier="Awarded";
                            }else{
                                $approved_supplier="-----";
                            }

                        $message.="<tr>";
                        $message.="<td>".$getSupllierName->category." | ".$getSupllierName->supplier_name."</td>";
                        $message.="<td>".$match->terms."</td>";
                        $message.="<td>".$match->delivery."</td>";
                        $message.="<td>".$match->specification."</td>";
                        $message.="<td>".$match->Price."</td>";
                        $message.="<td>".$approved_supplier."</td>";
                        $message.="</tr>";
                }
                $message.="</tbody></table></body></html>";

                $message.="This email is generated as CMD Change the status of Item\n";
                $getMrsNumber = $this->mrs_m->get_by_id($getMrsDet->mrshead_id);
                $this->email->subject("Purchase Requisition No:".$getMrsNumber->mrsnumber." <".$getMrsDet->itemStatus.">");
                $this->email->message(nl2br($message));
                $this->email->send();
                $aa= $this->email->print_debugger();
                $result = $this->email->send();*/

                 echo json_encode(array(
                    "status" => TRUE
                   // "data" => $Inputdata,
                   // "mail"=> $aa,
                    //"result"=>$result
                ));
    }

    public function send_email($id)
    {
         $getMrsDet = $this->mrs_m->get_by_id($id);
         //$getMrsDetItem = $this->items->get_by_id($getMrsDet->itemcode);
         //$getMrsDetUom = $this->uom->get_by_id($getMrsDet->uom);


         $getMrsDetails = $this->mrsdetails->get_datatables_list_mrshead($id);

         $config = Array(
            'protocol' => 'smtp',
            'smtp_host' => 'ssl://smtp.googlemail.com',
            'smtp_port' => 465,
            'smtp_user' => 'procureaide@gmail.com',
            'smtp_pass' => 'user!234',
            'mailtype'  => 'html',
            'charset'   => 'utf-8',//'iso-8859-1'
         );



                $rec = (explode(",",$this->input->post('recepient')));
                $img[] = $this->input->post('images');
                $r='';
                foreach ($rec as $key ) {
                    $r.=$key.',';
                }



                // original source code
                // $this->load->library('email', $config);
                // $this->email->set_newline("\r\n");
                // $this->email->from("procureaide@gccph.com", "Procurement System");
                // $this->email->to($r);
                // $this->email->cc('procureaide@gmail.com');
                // $message = '';
                // $message .='<table class="table table-striped table-bordered" style="border-color: #666;border: 1px solid black;" cellpadding="10"><thead><tr><th>Description</th>
                // <th>Quantity</th><th>UOM</th><th>Supplier1</th><th>Supplier2</th><th>Supplier3</th><th>Supplier4</th><th>Awarded</th></tr></thead>';


                // foreach ($getMrsDetails as $val)
                // {
                //     $getMrs=$this->mrs_m->get_by_id($val->mrshead_id);
                //     $getPreparedBy = $this->emp->get_by_id($getMrs->prepared_by);


                //     $getMrsAwardedSuppliers= $this->canvas_model->get_datatables_supplier_list($val->id);
                //             $message.='<tr style="background: #eee;">';
                //             $message.='<td>'/*.$getSupllierName->category.' | '*/.$val->description.'</td>';
                //             $message.='<td>'.$val->requested_qty.'</td>';
                //             $message.='<td>'.$val->uom.'</td>';
                //             $approved_supplier ='';
                //             $approved_price ='';
                //             $currency = '₱';
                //             foreach($getMrsAwardedSuppliers as $match)
                //             {
                //                     $getSupllierName = $this->Suppliers->get_by_id($match->supplierid);

                //                     if($match->isAwarded=='1'){
                //                         $approved_supplier=$getSupllierName->supplier_name;
                //                     $message.='<td bgcolor="green">'.$getSupllierName->supplier_name.' - Php'.$match->Price.'</td>';
                //                     }else{

                //                     $message.='<td>'.$getSupllierName->supplier_name.' - Php'.$match->Price.'</td>';
                //                     }
                //                     $approved_price = $match->Price;

                //             }
                //                  if(count($getMrsAwardedSuppliers)==3){

                //                               $message.='<td></td>';
                //                     }else if(count($getMrsAwardedSuppliers)==2){
                //                         $message.='<td></td>';
                //                             $message.='<td></td>';
                //                     }else if(count($getMrsAwardedSuppliers)==1){

                //                             $message.='<td></td>';
                //                              $message.='<td></td>';
                //                               $message.='<td></td>';
                //                     }

                //                     $message.='<td>'.$approved_supplier.'</td>';
                //              $message.='</tr>';


                // }

                //  $message.='</table><br><hr>';

                //     //http://222.127.236.182/web/mrs/
                // $message.="This email is generated as CMD Change the status of Item\n";
                // //$message.='<a href="http://222.127.236.182/web/mrs/Mrsdetails_Email/mrs_request_status/PR_FOR_APPROVED/'.$id.'">Click Link to Approved</a> ';
                // //$message.='<a href="http://222.127.236.182/web/mrs/Mrsdetails_Email/mrs_request_status/PR_FOR_APPROVED/'.$id.'">Click Link to Approved</a> ';
                // //$message.='<a href="http://222.127.236.182/web/mrs/Mrsdetails_Email/mrs_request_status/PR_FOR_APPROVED/'.$id.'">Click Link to Approved</a> ';
                // $message.='<a href="http://222.127.236.182/web/mrs/Mrsdetails_Email/mrs_request_status/PR_FOR_APPROVED/'.$id.'">Click Link to Approved</a> ';
                // $message.='<a href="http://222.127.236.182/web/mrs/Mrsdetails_Email/mrs_request_status/Hold/'.$id.'">Click Link to Hold</a> ';
                // $message.='<a href="http://222.127.236.182/web/mrs/Mrsdetails_Email/mrs_request_status/Disapproved/'.$id.'">Click Link to Disapproved</a>';
                // //$getMrsNumber = $this->mrs_m->get_by_id($getMrsDet->mrshead_id);
                // $this->email->subject("PR No:".$getMrs->mrscontrolno." <".$getMrsDet->status.">");

                // $message.=$this->input->post('content');
                // $this->email->message(nl2br($message));

                //   $at = '';
                //   $bt = '';
                //  $g = $this->input->post('attachment');
                //     $x=0;
                //             if($g!=null){
                //                 $x=1;
                //                     foreach ($g as $key=>$val) {
                //               foreach ($val as $keys ) {
                //                     $fet = trim($keys," ");
                //                     $bt = trim($keys," ");
                //                  $at = $this->email->attach(base_url().'server/php/files/'.$fet);
                //               }
                //         }
                //             }





                // $aa= $this->email->send();
                //  $this->email->print_debugger();
                // original source code

                // temp
                $x=0;
                $bt = '';
                $aa = '';
                // temp
                 echo json_encode(array(
                    "debugger" => $aa,
                    "rec" =>$r,
                    "attachment"=>$x,
                    "content"=> $this->input->post('content'),
                    "bt"=>$bt,
                    "arr" =>base_url().'server/php/files/chartofa (15).csv'
                ));
    }

    public function approved_by_finance($id)
    {
        $data = array(
           // 'mrsnumber' => $mrsnumber,
            'status' =>  'Approved By Finance'
        );

        $this->mrs_m->update(array('id' => $id), $data);

        $data2 = array(
           // 'mrsnumber' => $mrsnumber,
            'itemStatus' =>  'Approved By Finance'
        );

        $this->mrsdetails->update(array('mrshead_id' => $id), $data2);
        $this->send_email_to_purchaser($id);
        /*echo json_encode(array(
                    "Status" => true,
                ));*/
    }

    public function send_email_to_purchaser($id)
    {
         $getMrsDet = $this->mrs_m->get_by_id($id);
         //$getMrsDetItem = $this->items->get_by_id($getMrsDet->itemcode);
         //$getMrsDetUom = $this->uom->get_by_id($getMrsDet->uom);


         $getMrsDetails = $this->mrsdetails->get_datatables_list_mrshead($id);

         $config = Array(
            'protocol' => 'smtp',
            'smtp_host' => 'ssl://smtp.googlemail.com',
            'smtp_port' => 465,
            'smtp_user' => 'procureaide@gmail.com',
            'smtp_pass' => 'user!234',
            'mailtype'  => 'html',
            'charset'   => 'iso-8859-1'
         );
                $rec = (explode(",",$this->input->post('recepient')));
                $img[] = $this->input->post('images');
                $r='';
                foreach ($rec as $key ) {
                    $r.=$key.',';
                }



                // original source code
            //     $this->load->library('email', $config);
            //     $this->email->set_newline("\r\n");
            //     $this->email->from("procureaide@gccph.com", "Procurement System");
            //     //purchsers email
            //     $this->email->to($getMrsDet->email_of_log_user);
            //     $message = '';
            //     $message .='<table class="table table-striped table-bordered" style="border-color: #666;border: 1px solid black;" cellpadding="10"><thead><tr><th>Description</th>
            //     <th>Quantity</th><th>UOM</th><th>Supplier1</th><th>Supplier2</th><th>Supplier3</th><th>Supplier4</th><th>Awarded</th></tr></thead>';


            //     foreach ($getMrsDetails as $val)
            //     {
            //         $getMrs=$this->mrs_m->get_by_id($val->mrshead_id);
            //         $getPreparedBy = $this->emp->get_by_id($getMrs->prepared_by);


            //         $getMrsAwardedSuppliers= $this->canvas_model->get_datatables_supplier_list($val->id);
            //                 $message.='<tr style="background: #eee;">';
            //                 $message.='<td>'/*.$getSupllierName->category.' | '*/.$val->description.'</td>';
            //                 $message.='<td>'.$val->requested_qty.'</td>';
            //                 $message.='<td>'.$val->uom.'</td>';
            //                 $approved_supplier ='';
            //                 $approved_price ='';
            //                 $currency = '₱';
            //                 foreach($getMrsAwardedSuppliers as $match)
            //                 {
            //                         $getSupllierName = $this->Suppliers->get_by_id($match->supplierid);

            //                         if($match->isAwarded=='1'){
            //                             $approved_supplier=$getSupllierName->supplier_name;
            //                         $message.='<td bgcolor="green">'.$getSupllierName->supplier_name.' - Php'.$match->Price.'</td>';
            //                         }else{

            //                         $message.='<td>'.$getSupllierName->supplier_name.' - Php'.$match->Price.'</td>';
            //                         }
            //                         $approved_price = $match->Price;

            //                 }
            //                      if(count($getMrsAwardedSuppliers)==3){

            //                                   $message.='<td></td>';
            //                         }else if(count($getMrsAwardedSuppliers)==2){
            //                             $message.='<td></td>';
            //                                 $message.='<td></td>';
            //                         }else if(count($getMrsAwardedSuppliers)==1){

            //                                 $message.='<td></td>';
            //                                  $message.='<td></td>';
            //                                   $message.='<td></td>';
            //                         }

            //                         $message.='<td>'.$approved_supplier.'</td>';
            //                  $message.='</tr>';


            //     }

            //      $message.='</table><br><hr>';


            //     $message.="This email is generated as CMD Change the status of Item\n";
            //    /* $message.='<a href="'.base_url().'Mrsdetails_Email/mrs_request_status/Aprove_PR/'.$id.'">Click Link to Approved</a> ';
            //     $message.='<a href="'.base_url().'Mrsdetails_Email/mrs_request_status/Hold/'.$id.'">Click Link to Hold</a> ';
            //     $message.='<a href="'.base_url().'Mrsdetails_Email/mrs_request_status/Disapproved/'.$id.'">Click Link to Disapproved</a>';*/
            //     //$getMrsNumber = $this->mrs_m->get_by_id($getMrsDet->mrshead_id);
            //     $this->email->subject("PR No:".$getMrs->mrscontrolno." <".$getMrsDet->status.">");

            //     $message.=$this->input->post('content');
            //     $this->email->message(nl2br($message));

            //       $at = '';
            //       $bt = '';
            //      $g = $this->input->post('attachment');
            //         $x=0;
            //                 if($g!=null){
            //                     $x=1;
            //                         foreach ($g as $key=>$val) {
            //                   foreach ($val as $keys ) {
            //                         $fet = trim($keys," ");
            //                         $bt = trim($keys," ");
            //                      $at = $this->email->attach(base_url().'server/php/files/'.$fet);
            //                   }
            //             }
            //                 }





            //     $aa= $this->email->send();
            //      $this->email->print_debugger();
                // original source code

                // temp
                $x=0;
                $bt = '';
                $aa = '';
                // temp

                 echo json_encode(array(
                    "debugger" => $aa,
                    "rec" =>$r,
                    "attachment"=>$x,
                    "content"=> $this->input->post('content'),
                    "bt"=>$bt,
                    "arr" =>base_url().'server/php/files/chartofa (15).csv'
                ));
    }

    public function approved_by_purchaser($id)
    {
        $data = array(
           // 'mrsnumber' => $mrsnumber,
            'status' =>  'PO For Approval'
        );

        $this->mrs_m->update(array('id' => $id), $data);

        $data2 = array(
           // 'mrsnumber' => $mrsnumber,
            'itemStatus' =>  'PO For Approval'
        );

        $this->mrsdetails->update(array('mrshead_id' => $id), $data2);
        $this->send_email_by_purchaser($id);
        echo json_encode(array(
                    "Status" => true,
                ));
    }


    public function approved_by_head($id)
    {
        $data = array(
           // 'mrsnumber' => $mrsnumber,
            'status' =>  'Approved by Head'
        );

        $this->mrs_m->update(array('id' => $id), $data);

        $data2 = array(
           // 'mrsnumber' => $mrsnumber,
            'itemStatus' =>  'Approved by Head'
        );

        $this->mrsdetails->update(array('mrshead_id' => $id), $data2);
        echo json_encode(array(
                    "Status" => true,
                ));
    }

    public function send_email_by_purchaser($id)
    {
         $getMrsDet = $this->mrs_m->get_by_id($id);
         //$getMrsDetItem = $this->items->get_by_id($getMrsDet->itemcode);
         //$getMrsDetUom = $this->uom->get_by_id($getMrsDet->uom);


         $getMrsDetails = $this->mrsdetails->get_datatables_list_mrshead($id);

         $config = Array(
            'protocol' => 'smtp',
            'smtp_host' => 'ssl://smtp.googlemail.com',
            'smtp_port' => 465,
            'smtp_user' => 'procureaide@gmail.com',
            'smtp_pass' => 'user!234',
            'mailtype'  => 'html',
            'charset'   => 'iso-8859-1'
         );
                $rec = (explode(",",$this->input->post('recepient')));
                $img[] = $this->input->post('images');
                $r='';
                foreach ($rec as $key ) {
                    $r.=$key.',';
                }



                // original source code
                // $this->load->library('email', $config);
                // $this->email->set_newline("\r\n");
                // $this->email->from("procureaide@gccph.com", "Procurement System");
                // //purchsers email
                // $this->email->to($getMrsDet->email_of_log_user);
                // $message = '';
                // $message .='<table class="table table-striped table-bordered" style="border-color: #666;border: 1px solid black;" cellpadding="10"><thead><tr><th>Description</th>
                // <th>Quantity</th><th>UOM</th><th>Supplier1</th><th>Supplier2</th><th>Supplier3</th><th>Supplier4</th><th>Awarded</th></tr></thead>';


                // foreach ($getMrsDetails as $val)
                // {
                //     $getMrs=$this->mrs_m->get_by_id($val->mrshead_id);
                //     $getPreparedBy = $this->emp->get_by_id($getMrs->prepared_by);


                //     $getMrsAwardedSuppliers= $this->canvas_model->get_datatables_supplier_list($val->id);
                //             $message.='<tr style="background: #eee;">';
                //             $message.='<td>'/*.$getSupllierName->category.' | '*/.$val->description.'</td>';
                //             $message.='<td>'.$val->requested_qty.'</td>';
                //             $message.='<td>'.$val->uom.'</td>';
                //             $approved_supplier ='';
                //             $approved_price ='';
                //             $currency = '₱';
                //             foreach($getMrsAwardedSuppliers as $match)
                //             {
                //                     $getSupllierName = $this->Suppliers->get_by_id($match->supplierid);

                //                     if($match->isAwarded=='1'){
                //                         $approved_supplier=$getSupllierName->supplier_name;
                //                     $message.='<td bgcolor="green">'.$getSupllierName->supplier_name.' - Php'.$match->Price.'</td>';
                //                     }else{

                //                     $message.='<td>'.$getSupllierName->supplier_name.' - Php'.$match->Price.'</td>';
                //                     }
                //                     $approved_price = $match->Price;

                //             }
                //                  if(count($getMrsAwardedSuppliers)==3){

                //                               $message.='<td></td>';
                //                     }else if(count($getMrsAwardedSuppliers)==2){
                //                         $message.='<td></td>';
                //                             $message.='<td></td>';
                //                     }else if(count($getMrsAwardedSuppliers)==1){

                //                             $message.='<td></td>';
                //                              $message.='<td></td>';
                //                               $message.='<td></td>';
                //                     }

                //                     $message.='<td>'.$approved_supplier.'</td>';
                //              $message.='</tr>';


                // }

                //  $message.='</table><br><hr>';


                // $message.="This email is generated as CMD Change the status of Item\n";
                // $message.='<a href="'.base_url().'Mrsdetails_Email/mrs_cmd_approved_po/PO_Approved/'.$id.'">Click Link to Approved</a> ';
                // /*$message.='<a href="'.base_url().'Mrsdetails_Email/mrs_request_status/Hold/'.$id.'">Click Link to Hold</a> ';
                // $message.='<a href="'.base_url().'Mrsdetails_Email/mrs_request_status/Disapproved/'.$id.'">Click Link to Disapproved</a>';*/
                // //$getMrsNumber = $this->mrs_m->get_by_id($getMrsDet->mrshead_id);
                // $this->email->subject("PR No:".$getMrs->mrscontrolno." <".$getMrsDet->status.">");

                // $message.=$this->input->post('content');
                // $this->email->message(nl2br($message));

                //   $at = '';
                //   $bt = '';
                //  $g = $this->input->post('attachment');
                //     $x=0;
                //             if($g!=null){
                //                 $x=1;
                //                     foreach ($g as $key=>$val) {
                //               foreach ($val as $keys ) {
                //                     $fet = trim($keys," ");
                //                     $bt = trim($keys," ");
                //                  $at = $this->email->attach(base_url().'server/php/files/'.$fet);
                //               }
                //         }
                //             }





                // $aa= $this->email->send();
                //  $this->email->print_debugger();
                    // original source code

                /* echo json_encode(array(
                    "debugger" => $aa,
                    "rec" =>$r,
                    "attachment"=>$x,
                    "content"=> $this->input->post('content'),
                    "bt"=>$bt,
                    "arr" =>base_url().'server/php/files/chartofa (15).csv'
                ));*/
    }

    public function get_section_by_project2(){
		$post = $this->input->post();
		$resultset = array();
		if(isset($post["code"]) && $post["code"]){
			$data = $this->tblSection->get_by_project($post["code"]);
			if($data){
				$resultset["data"] = $data;
				$resultset["response"] = true;
			}else{
				$resultset["response"] = false;
			}
		}else{
			$resultset["response"] = false;
		}

		echo json_encode($resultset);
	}

    public function get_section_by_project($id, $filtered=false, $parentId=0)
    {
        $a = str_replace("%20"," ",$id);
        $data = $this->tblSection->get_by_project($a, $filtered, $parentId);
        echo json_encode($data);
    }

    public function get_approved_pr(){
        $count_approved = $this->mrsdetails->get_approved_pr();
        echo json_encode($count_approved);
    }

    public function get_receiving_items(){
        $count_approved = $this->mrsdetails->get_receiving_items();
        echo json_encode($count_approved);
    }

    public function get_pending_items(){
        $count_approved = $this->mrsdetails->get_pending_items();
        echo json_encode($count_approved);
    }

    public function get_canvassed_items(){
        $count_approved = $this->mrsdetails->get_canvassed_items();
        echo json_encode($count_approved);
    }

    public function get_awarded_items(){
        $count_approved = $this->mrsdetails->get_awarded_items();
        echo json_encode($count_approved);
    }

    public function get_pending_pr_items(){
        $count_approved = $this->mrsdetails->get_pending_pr();
        echo json_encode($count_approved);
    }

    public function get_hold_pr(){
        $count_approved = $this->mrsdetails->get_hold_pr();
        echo json_encode($count_approved);
    }

    public function get_received_items(){
        $count_approved = $this->mrsdetails->get_received_items();
        echo json_encode($count_approved);
    }

    public function get_hold_items(){
        $count_approved = $this->mrsdetails->get_hold_items();
        echo json_encode($count_approved);
    }

    public function get_disapproved_items(){
        $count_approved = $this->mrsdetails->get_disapproved_items();
        echo json_encode($count_approved);
    }

    public function ajax_upload_image()
    {
        $session_data = $this->session->userdata('logged_in');
        $currDate  = date("Y-m-d H:i:s");
        $uploads = $this->input->post('docus');
        if($uploads!=null)
        {
            foreach ($uploads as $key) {
                $extension = explode(".", $key);
                    $ss = end($extension);
                $docu = array(
                    'desc' => $key,
                    'dateupload' => date('Y-m-d'),
                    'mrsdetailid' => $this->input->post('mrsdetailid'),
                );
                $this->tblQuotation->save($docu);
            }
        }
        echo json_encode(array("status" => TRUE,/*"uploads"=>$this->get_extension($uploads)*/));
    }

    public function ajax_list_docu($id){
        $data = array();
        $list = $this->tblQuotation->get_by_mrsdetailid($id);
        foreach ($list as $Mrslist) {
            $row = array();
            if($this->get_file_extension($Mrslist->desc)=="jpg" || $this->get_file_extension($Mrslist->desc)=="jpeg" || $this->get_file_extension($Mrslist->desc)=="png"){
                $row[] = "<a href='".base_url()."server/php/files/".$Mrslist->desc."' download='".base_url()."server/php/files/".$Mrslist->desc."' >".$Mrslist->desc."</a><img src='".base_url()."/server/php/files/".$Mrslist->desc."' width='25' height='25' style='margin-left: 15px;' />";
            }else{
                $row[] = "<a href='".base_url()."server/php/files/".$Mrslist->desc."' target='blank'> ".$Mrslist->desc."</a>";
            }
            $row[] = '<a class="btn btn-sm btn-danger" href="javascript:void(0)" title="Edit" onclick="delete_docu(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-trash"></i></a>';
            $data[] = $row;
        }

        $output = array(
            "data" => $data
        );
        echo json_encode($output);
    }

    public function ajax_delete_docu($id)
    {
        $this->tblQuotation->delete_by_id($id);
        echo json_encode(array(
            "status" => TRUE
        ));
    }

    function get_file_extension($file_name) {
        return substr(strrchr($file_name,'.'),1);
    }

    public function remove_all_suppliers($id)
    {
        $data = array(
            'itemStatus' => 'FOR CANVASSING',
        );

        $this->mrsdetails->update(array(
            'id' => $id
        ), $data);

        //$this->tblItemSupplier->delete_by_mrsdetailid($id);
        echo json_encode(array(
            "status" => TRUE
        ));

    }

    public function test_section_render($id=null){
        $sqlSelect = "a.*, IFNULL(IF(a.section = 'other section', IFNULL(a.section, a.other_section), IF(a.section > 0, a.section, b.desc)), a.section) as section";
		$this->db->select($sqlSelect);
		$this->db->from("mrshead a");
		$this->db->join("section b", "b.id = a.section", "LEFT");
		$this->db->where('a.id', $id);
		$query = $this->db->get();
        $tempData = $query->row();
        echo "<pre>";
        var_dump($tempData);
    }

    public function get_parent_section(){
        $data = $this->mrs_m->getParentSection();
        echo json_encode($data);
    }

    public function get_parent_sub_section_data(){
        $data = $this->mrs_m->getParentSubSectionData();
        echo json_encode($data);
    }

    function test_telegram(){
        $data = $this->mrsdetails->sendTelegram(4197);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }
}
