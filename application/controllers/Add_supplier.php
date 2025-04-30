<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Add_supplier extends CI_Controller
{
    protected $requestLogTable = 'gccmrs.request_item_log';
    
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Awards_model', 'awards');
        $this->load->library('session');
        $this->load->model('Mrs_m','mrs');
        $this->load->model('Inventoryitems_m', 'tblInventoryitems');
        $this->load->model('Mrs_detail_m', 'mrsdetails');
        $this->load->model('Add_supplier_m', 'tblAddSupplier');
        $this->load->model('itemsupplier_m', 'tblItemSupplier');
        $this->load->model('Pr_body_m', 'tblPr');
        $this->load->model('Pr_head_m', 'pr_head');
        $this->load->model('Suppliers_m', 'tblSuppliers');
		$this->load->model('Canvassed_m', 'canvassed');

    }
    
    public function index()
    {
        if($this->session->userdata('logged_in'))
        {
            $session_data = $this->session->userdata('logged_in');
            $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
            $data['id'] = $session_data['id'];
            $data['privileges'] = $session_data['privileges'];
            $data['userid'] = $session_data['id'];
            $data['group_id'] = $session_data['group_id'];
            $privileges = $session_data['privileges'];
            $viewpage = "";
            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "view_add_supplier") {
                    $viewpage = TRUE;
                }
            }
            if ($viewpage) {
                $this->load->view('templates/header');
                $this->load->view('templates/nav',$data);
                $this->load->view('add_supplier_v');
                $this->load->view('templates/footer');
            } else if ($viewpage == "") {
                redirect('dashboard', 'refresh');   
            }
        }
        else
        {
          //If no session, redirect to login page
          redirect('login', 'refresh');
        }   
    }       
    
    public function ajax_list()
    {
        $list = $this->awards->getListofCanvased();
        $data = array();
        $no   = $_POST['start'];
        foreach ($list as $Mrslist) {
            $no++;
            $status;
            $row    = array();
            $row[]  = $Mrslist->crcontrolnumber;
            $row[]  = $Mrslist->particulars;
            $row[]  = $Mrslist->date_of_transaction;
            $status = $Mrslist->isCanvased;
            
            if ($status == 0) {
                $status = "Pending";
            } elseif ($status == 1) {
                $status = "Awarded";
            } else {
                
                $status = "Hold";
            }
            
            $row[] = $status;
            //add html for action
            $row[] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-pencil"></i></a>
                  <a class="btn btn-sm btn-danger" href="javascript:void(0)" title="Delete" onclick="delete_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-trash"></i> </a>
                ';
            
            $data[] = $row;
        } 
        
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->awards->count_all(),
            "recordsFiltered" => $this->awards->count_filtered(),
            "data" => $data
        );
        //output to json format
        echo json_encode($output);
    }

    public function getItem()
    {
        $get_by_mrsdetail = $this->tblAddSupplier->get_by_mrsdetail($this->input->post('id'));

         $output = array(
            "data" => $get_by_mrsdetail,
        );
        //output to json format
        echo json_encode($output);
    }

    public function awardsupplier(){
        $field = '';
		
        $post = $this->input->post();
		$remarks = (isset($post["remarks"]) && $post["remarks"])? $post["remarks"]: "";
		$amount = (isset($post["amount"]))? str_replace(",","",$post["amount"]): 0;
		$brand = (isset($post["brand"]))? $post["brand"]: NULL;
		$currency = (isset($post["currency"]))? $post["currency"]: "php";
		
		$sIndex = (isset($post["supplierno"]))? $post["supplierno"]: "s1";
		$mrsId = (isset($post["id"]) && $post["id"])? $post["id"]: 0;
		$selectedIndex = (isset($post["selected_index"]) && $post["selected_index"])? $post["selected_index"]: 0;
        
        $updatedItemData = false;
        $alteredTemp = array();

        if(isset($post["altered_data"]) && $post["altered_data"]){
            $alteredTemp = $post["altered_data"];
            if(isset($alteredTemp) && $alteredTemp){
                $arlteredData = array();
                $alteredData["uom"] = $alteredTemp["uom"];
                $alteredData["requested_qty"] = str_replace(",", "", $alteredTemp["qty"]);
                $alteredData["edited_qty"] = 0;
                $alteredUpdate = $this->db->update("gccmrs.mrsdetails", $alteredData, array("id"=>$post["id"]));
                if($alteredUpdate && $this->db->affected_rows() == 1){
                    $updatedItemData = true;
                }
            }
        }

        if($this->input->post('supplierno')=='s1'){
            $field = 's1isawarded';
        }
        if($this->input->post('supplierno')=='s2'){
            $field = 's2isawarded';
        }
        if($this->input->post('supplierno')=='s3'){
            $field = 's3isawarded';
        }
        if($this->input->post('supplierno')=='s4'){
            $field = 's4isawarded';    
        }
        if($this->input->post('supplierno')=='s5'){
            $field = 's5isawarded';
        }

		$data_awarded = array();
        for($ii = 1; $ii<=5; $ii++){
            $data_awarded["s{$ii}isawarded"] = 0;
        }
		
		$update_awarded = $this->tblItemSupplier->update(array('mrsdetailid' => $this->input->post('id')), $data_awarded);  

		$data = array(
			$field => 1,  
			"status" => "AWARDED",
			"prno" => NULL,
			"{$sIndex}amount"=>floatval($amount),
			"{$sIndex}brand"=>$brand,
			"{$sIndex}currency"=>$currency,
			"{$sIndex}comment"=>$remarks,
        );
        
        if($alteredTemp["qty"] && $alteredTemp["uom"] && $updatedItemData){
            $data["{$sIndex}qty"] = str_replace(",", "", $alteredTemp["qty"]);
            $data["{$sIndex}uom"] = $alteredTemp["uom"];
        }

		$update = $this->tblItemSupplier->update(array('mrsdetailid' => $this->input->post('id')), $data);
		$arrSelected = $this->setSupplierMetaSelectedBrand($mrsId, $amount, $currency, $brand, $sIndex, $selectedIndex);

        if($this->check_item_if_po($mrsId) > 0){
            $this->db->update('pr_body2', array('itemstatus' => 'Cancelled PO'), array('mrsbody_id' => $mrsId));
        
            $this->db->select('pr_id');
            $this->db->from('pr_body2');
            $this->db->where('mrsbody_id', $mrsId);
            $q = $this->db->get()->row();
        
            $this->db->update('pr_head', array('pr_status' => 'Cancelled PO'), array('id' => $q->pr_id));
        }
		
		$data = array(
			'itemStatus' => 'AWARDED',
			'itempr' => NULL,
		);
		$update = $this->mrsdetails->update(array('id' => $this->input->post('id')), $data); 
		echo json_encode(array(
			"status" => TRUE,
			"id" => $this->input->post('id'),
			"isupdate"=>$update,
			"selected_brand"=>$arrSelected,
		));
    }

    public function awardMultiple(){
        $arr = array();
        // $_temp = array();
        // $oldTemp = array();
        $post = $this->input->post();
		$remarks = (isset($post["remarks"]) && $post["remarks"])? $post["remarks"]: "";
		$amount = (isset($post["amount"]))? str_replace(",","",$post["amount"]): 0;
		$brand = (isset($post["brand"]))? $post["brand"]: NULL;
		$currency = (isset($post["currency"]))? $post["currency"]: "php";
		
		$sIndex = (isset($post["supplierno"]))? $post["supplierno"]: "s1";
		$mrsId = (isset($post["id"]) && $post["id"])? $post["id"]: 0;
		$selectedIndex = (isset($post["selected_index"]) && $post["selected_index"])? $post["selected_index"]: 0;

        $userData = $this->session->userdata('logged_in');
        $supplierInArray = false;
        $editedSupplier = array();

        if(isset($userData['multipleSupplier'][$post['id']])){
            foreach($userData['multipleSupplier'][$post['id']] as $row){
                if(in_array($post['supplierno'], $row)){
                    $supplierInArray = true;
                }
            }

            if($supplierInArray){
                $_post = $post;
                $oldTemp = $userData['multipleSupplier'][$post['id']][$post['supplierno']];
    
                $replaced = array_replace($oldTemp, $_post);
                $userData['multipleSupplier'][$post['id']][$post['supplierno']] = $replaced;
                $this->session->set_userdata('logged_in', $userData);
            }else{
                $_temp[$post['supplierno']] = $post;
                $oldTemp = $userData['multipleSupplier'][$post['id']];

                $mergeSupplier = array_merge($oldTemp, $_temp);
                $userData['multipleSupplier'][$post['id']] = $mergeSupplier;
                $this->session->set_userdata('logged_in', $userData);
            }
        }else{
            $arr[$post['id']][$post['supplierno']] = $post;
            $userData['multipleSupplier'] = $arr;
            $this->session->set_userdata('logged_in', $userData);
        }

        if(isset($userData['multipleSupplier'][$post['id']]) && $userData['multipleSupplier'][$post['id']]){
            echo json_encode(array(
                "status" => TRUE,
                "id" => $this->input->post('id')
            ));
        }
    }

    public function addMultiple(){
        $post = $this->input->post();
        $userId = $this->core_layout->getUserId();
        $total_qty = array();
        $mrsdetails_id = array();

        if(isset($post) && $post){
            if(count($post['row'] > 1)){
                $num = count($post['row']);

                $mrsdetail_requested_qty = $this->db->get_where("gccmrs.mrsdetails", array("mrshead_id" => $post['id'], 'id' => $post['body_id'], 'itemStatus' => 'CANVASSED'))->row();
                foreach($post['row'] as $row){
                    array_push($total_qty, $row['altered_data']['qty']);
                }

                $_total = array_sum($total_qty);
                $_requested = (float) $mrsdetail_requested_qty->requested_qty;

                if($_total > $_requested){
                    echo json_encode(array(
                        "status" => FALSE,
                        'msg' => 'Quantity must not be greater than the requested Quantity'
                    ));
                }else{
                    if($num > 1){
                        $mrsdetails = $this->db->get_where('gccmrs.mrsdetails', array("id" => $post['body_id']))->row();
                        $details_duplicate = array(
                            'mrshead_id' => $mrsdetails->mrshead_id,
                            'itemcode' => $mrsdetails->itemcode,
                            'item_id' => $mrsdetails->item_id,
                            'uom' => $mrsdetails->uom,
                            'requested_qty' => $mrsdetails->requested_qty,
                            'served_qty' => $mrsdetails->served_qty,
                            'edited_qty' => $mrsdetails->edited_qty,
                            'specs' => $mrsdetails->specs,
                            'requirements' => $mrsdetails->requirements,
                            'budgeted' => $mrsdetails->budgeted,
                            'rfqnumber' => $mrsdetails->rfqnumber,
                            'mrs_number' => $mrsdetails->mrs_number,
                            'canvas_number' => $mrsdetails->canvas_number,
                            'description' => $mrsdetails->description,
                            'purchase_order_no' => $mrsdetails->purchase_order_no,
                            'itemStatus' => $mrsdetails->itemStatus,
                            'brand' => $mrsdetails->brand,
                            'main_cat' => $mrsdetails->main_cat,
                            'sub_cat' => $mrsdetails->sub_cat,
                            'purpose' => $mrsdetails->purpose,
                            'date_needed' => $mrsdetails->date_needed,
                            'stock_code' => $mrsdetails->stock_code,
                            'itempr' => $mrsdetails->itempr,
                            'itempo' => $mrsdetails->itempo,
                            'urgent' => $mrsdetails->urgent,
                            'urgent_type' => $mrsdetails->urgent_type,
                            'category' => $mrsdetails->category,
                            'itempurpose' => $mrsdetails->itempurpose,
                            'model' => $mrsdetails->model,
                            'receive_dt' => $mrsdetails->receive_dt,
                            'receive_by' => $mrsdetails->receive_by,
                            'receive_remarks' => $mrsdetails->receive_remarks,
                            'approved_date' => $mrsdetails->approved_date,
                            'update_po_dt' => $mrsdetails->update_po_dt,
                            'update_po_by' => $mrsdetails->update_po_by,
                            'pr_date' => $mrsdetails->pr_date,
                            'rr' => $mrsdetails->rr,
                            'cancel_reason' => $mrsdetails->cancel_reason,
                        );

                        $itemsupplier = $this->db->get_where("gccmrs.itemsupplier", array("mrsdetailid" => $post['body_id']))->row();
                        $itemMeta = $this->db->get_where("gccmrs.itemsupplier_meta", array("meta_id" => $itemsupplier->id))->result_array();
                        array_push($mrsdetails_id, $post['body_id']);

                        for($i = 1; $i <= $num - 1; $i++){
                            $q = $this->db->insert('gccmrs.mrsdetails', $details_duplicate);
                            if($q){
                                $detailsId = $this->db->insert_id();
                                array_push($mrsdetails_id, $detailsId);
                                $itemsupplier_duplicate = array(
                                    "mrsdetailid" => $detailsId,
                                    "prno" => $itemsupplier->prno,
                                    "status" => $itemsupplier->status,
                                    "s1item" => $itemsupplier->s1item,
                                    "s1qty" => $itemsupplier->s1qty,
                                    "s1uom" => $itemsupplier->s1uom,
                                    "s1name" => $itemsupplier->s1name,
                                    "s1id" => $itemsupplier->s1id,
                                    "s1amount" => $itemsupplier->s1amount,
                                    "s1specs" => $itemsupplier->s1specs,
                                    "s1term" => $itemsupplier->s1term,
                                    "s1method" => $itemsupplier->s1method,
                                    "s1isawarded" => $itemsupplier->s1isawarded,
                                    "s1remarks" => $itemsupplier->s1remarks,
                                    "s2item" => $itemsupplier->s2item,
                                    "s2qty" => $itemsupplier->s2qty,
                                    "s2uom" => $itemsupplier->s2uom,
                                    "s2name" => $itemsupplier->s2name,
                                    "s2id" => $itemsupplier->s2id,
                                    "s2amount" => $itemsupplier->s2amount,
                                    "s2specs" => $itemsupplier->s2specs,
                                    "s2term" => $itemsupplier->s2term,
                                    "s2method" => $itemsupplier->s2method,
                                    "s2remarks" => $itemsupplier->s2remarks,
                                    "s3item" => $itemsupplier->s3item,
                                    "s3qty" => $itemsupplier->s3qty,
                                    "s3uom" => $itemsupplier->s3uom,
                                    "s3name" => $itemsupplier->s3name,
                                    "s3id" => $itemsupplier->s3id,
                                    "s3amount" => $itemsupplier->s3amount,
                                    "s3specs" => $itemsupplier->s3specs,
                                    "s3term" => $itemsupplier->s3term,
                                    "s3method" => $itemsupplier->s3method,
                                    "s3isawarded" => $itemsupplier->s3isawarded,
                                    "s3remarks" => $itemsupplier->s3remarks,
                                    "s4item" => $itemsupplier->s4item,
                                    "s4qty" => $itemsupplier->s4qty,
                                    "s4uom" => $itemsupplier->s4uom,
                                    "s4name" => $itemsupplier->s4name,
                                    "s4id" => $itemsupplier->s4id,
                                    "s4amount" => $itemsupplier->s4amount,
                                    "s4specs" => $itemsupplier->s4specs,
                                    "s4term" => $itemsupplier->s4term,
                                    "s4method" => $itemsupplier->s4method,
                                    "s4isawarded" => $itemsupplier->s4isawarded,
                                    "s4remarks" => $itemsupplier->s4remarks,
                                    "s5item" => $itemsupplier->s5item,
                                    "s5qty" => $itemsupplier->s5qty,
                                    "s5uom" => $itemsupplier->s5uom,
                                    "s5name" => $itemsupplier->s5name,
                                    "s5id" => $itemsupplier->s5id,
                                    "s5amount" => $itemsupplier->s5amount,
                                    "s5specs" => $itemsupplier->s5specs,
                                    "s5term" => $itemsupplier->s5term,
                                    "s5method" => $itemsupplier->s5method,
                                    "s5remarks" => $itemsupplier->s5remarks,
                                    "s1brand" => $itemsupplier->s1brand,
                                    "s2brand" => $itemsupplier->s2brand,
                                    "s3brand" => $itemsupplier->s3brand,
                                    "s4brand" => $itemsupplier->s4brand,
                                    "s5brand" => $itemsupplier->s5brand,
                                    "s1comment" => $itemsupplier->s1comment,
                                    "s2comment" => $itemsupplier->s2comment,
                                    "s3comment" => $itemsupplier->s3comment,
                                    "s4comment" => $itemsupplier->s4comment,
                                    "s5comment" => $itemsupplier->s5comment,
                                    "s1currency" => $itemsupplier->s1currency,
                                    "s2currency" => $itemsupplier->s2currency,
                                    "s3currency" => $itemsupplier->s3currency,
                                    "s4currency" => $itemsupplier->s4currency,
                                    "s5currency" => $itemsupplier->s5currency,
                                    "created_by" => $userId,
                                );
        
                                $itemSupplier = $this->db->insert("gccmrs.itemsupplier", $itemsupplier_duplicate);
                                if($itemSupplier){
                                    $itemId = $this->db->insert_id();
                                    foreach($itemMeta as $items){
                                        unset($items['id']);
                                        $items['meta_id'] = $itemId;
                                        $this->db->insert("itemsupplier_meta", $items);
                                    }
                                }
                            }
                        }
                    }

                    // $this->db->where('mrshead_id', $post['id']);
                    // $this->db->where('itemStatus', 'CANVASSED');
                    // $this->db->where_in('id', $mrsdetails_id);
                    // $this->db->from("gccmrs.mrsdetails");
                    // $mrsdetail = $this->db->get()->result();
                    // $mrsdetail = $this->db->get_where("gccmrs.mrsdetails", array("mrshead_id" => $post['id'], 'itemStatus' => 'CANVASSED'))->result();
                    $count = 0;
                    foreach($post['row'] as $key => $_temp){
                        $_id = $count++;
                        $remarks = (isset($_temp["remarks"]) && $_temp["remarks"])? $_temp["remarks"]: "";
                        $amount = (isset($_temp["amount"]))? str_replace(",","",$_temp["amount"]): 0;
                        $brand = (isset($_temp["brand"]))? $_temp["brand"]: NULL;
                        $currency = (isset($_temp["currency"]))? $_temp["currency"]: "php";
                        $sIndex = (isset($_temp["supplierno"]))? $_temp["supplierno"]: "s1";
                        $selectedIndex = (isset($_temp["selected_index"]) && $_temp["selected_index"])? $_temp["selected_index"]: 0;
                        $mrsId = (isset($mrsdetails_id[$_id]) && $mrsdetails_id[$_id])? $mrsdetails_id[$_id]: 0;

                        $alteredTemp = array();
                        $updatedItemData = true;

                        if(isset($_temp["altered_data"]) && $_temp["altered_data"]){
                            $alteredTemp = $_temp["altered_data"];
                            if(isset($alteredTemp) && $alteredTemp){
                                $alteredData = array();
                                $alteredData["uom"] = $alteredTemp["uom"];
                                $alteredData["requested_qty"] = str_replace(",", "", $alteredTemp["qty"]);
                                $alteredData["edited_qty"] = 0;
                                $alteredData['is_cloned'] = 1;
        
                                $alteredUpdate = $this->db->update("gccmrs.mrsdetails", $alteredData, array("id"=>$mrsId));
                                if($alteredUpdate && $this->db->affected_rows() == 1){
                                    $updatedItemData = true;
                                }
                            }
                        }

                        if($_temp['supplierno']=='s1'){
                            $field = 's1isawarded';
                        }
                        if($_temp['supplierno']=='s2'){
                            $field = 's2isawarded';
                        }
                        if($_temp['supplierno']=='s3'){
                            $field = 's3isawarded';
                        }
                        if($_temp['supplierno']=='s4'){
                            $field = 's4isawarded';    
                        }
                        if($_temp['supplierno']=='s5'){
                            $field = 's5isawarded';
                        }

                        $data_awarded = array();
                        for($ii = 1; $ii<=5; $ii++){
                            $data_awarded["s{$ii}isawarded"] = 0;
                        }

                        $update_awarded = $this->tblItemSupplier->update(array('mrsdetailid' => $mrsId), $data_awarded);  
                        $data = array(
                            $field => 1,  
                            "status" => "AWARDED",
                            "prno" => NULL,
                            "{$sIndex}amount"=>floatval($amount),
                            "{$sIndex}brand"=>$brand,
                            "{$sIndex}currency"=>$currency,
                            "{$sIndex}comment"=>$remarks,
                        );

                        if($alteredTemp["qty"] && $alteredTemp["uom"] && $updatedItemData){
                            $data["{$sIndex}qty"] = str_replace(",", "", $alteredTemp["qty"]);
                            $data["{$sIndex}uom"] = $alteredTemp["uom"];
                        }

                        $update = $this->tblItemSupplier->update(array('mrsdetailid' => $mrsId), $data);
                        $arrSelected = $this->setSupplierMetaSelectedBrand($mrsId, $amount, $currency, $brand, $sIndex, $selectedIndex);

                        if($this->check_item_if_po($mrsId) > 0){
                            $this->db->update('pr_body2', array('itemstatus' => 'Cancelled PO'), array('mrsbody_id' => $mrsId));
                        
                            $this->db->select('pr_id');
                            $this->db->from('pr_body2');
                            $this->db->where('mrsbody_id', $mrsId);
                            $q = $this->db->get()->row();
                        
                            $this->db->update('pr_head', array('pr_status' => 'Cancelled PO'), array('id' => $q->pr_id));
                        }

                        $data = array(
                            'itemStatus' => 'AWARDED',
                            'itempr' => NULL,
                        );
        
                        // $update = $this->mrsdetails->update(array('id' => $mrsId), $data); 
                        $update = $this->db->update("gccmrs.mrsdetails", $data, array("id"=>$mrsId)); 
                    }

                    $employeeId = $this->core_layout->getCurrentEmployeeId();
                    $ndata = array();
                    $ndata["mrshead_id"] = $post['id'];
                    $ndata["notification"] = "Requested Item with item name `{$mrsdetail_requested_qty->description}` has been multiple awarded!";
                    $ndata["type"] = "Awarded";
                    $ndata["employee_id"] = $employeeId;
                    $this->db->insert($this->requestLogTable, $ndata);

                    echo json_encode(array(
                        "status" => TRUE,
                    ));
                }
            }else{
                echo json_encode(array(
                    "status" => FALSE,
                    'msg' => 'Please select additional supplier to proceed awarding of multiple supplier'
                ));
            }
        }

        // if(isset($post) && $post){
        //     if(count($post['row']) > 1){
        //         $num = count($post['row']);
    
        //         $mrsdetail_requested_qty = $this->db->get_where("gccmrs.mrsdetails", array("mrshead_id" => $post['id'], 'itemStatus' => 'CANVASSED'))->row();
        //         foreach($post['row'] as $row){
        //             array_push($total_qty, $row['altered_data']['qty']);
        //         }
    
        //         $_total = array_sum($total_qty);
        //         $_requested = (float) $mrsdetail_requested_qty->requested_qty;
    
        //         if($_total > $_requested){
        //             echo json_encode(array(
        //                 "status" => FALSE,
        //                 'msg' => 'Quantity must not be greater than the requested Quantity'
        //             ));
        //         }else{
        //             if($num > 1){   
        //                 $mrsdetails = $this->db->get_where('gccmrs.mrsdetails', array("id" => $post['row']["s{$num}"]['id']))->row();
        //                 $details_duplicate = array(
        //                     'mrshead_id' => $mrsdetails->mrshead_id,
        //                     'itemcode' => $mrsdetails->itemcode,
        //                     'item_id' => $mrsdetails->item_id,
        //                     'uom' => $mrsdetails->uom,
        //                     'requested_qty' => $mrsdetails->requested_qty,
        //                     'served_qty' => $mrsdetails->served_qty,
        //                     'edited_qty' => $mrsdetails->edited_qty,
        //                     'specs' => $mrsdetails->specs,
        //                     'requirements' => $mrsdetails->requirements,
        //                     'budgeted' => $mrsdetails->budgeted,
        //                     'rfqnumber' => $mrsdetails->rfqnumber,
        //                     'mrs_number' => $mrsdetails->mrs_number,
        //                     'canvas_number' => $mrsdetails->canvas_number,
        //                     'description' => $mrsdetails->description,
        //                     'purchase_order_no' => $mrsdetails->purchase_order_no,
        //                     'itemStatus' => $mrsdetails->itemStatus,
        //                     'brand' => $mrsdetails->brand,
        //                     'main_cat' => $mrsdetails->main_cat,
        //                     'sub_cat' => $mrsdetails->sub_cat,
        //                     'purpose' => $mrsdetails->purpose,
        //                     'date_needed' => $mrsdetails->date_needed,
        //                     'stock_code' => $mrsdetails->stock_code,
        //                     'itempr' => $mrsdetails->itempr,
        //                     'itempo' => $mrsdetails->itempo,
        //                     'urgent' => $mrsdetails->urgent,
        //                     'urgent_type' => $mrsdetails->urgent_type,
        //                     'category' => $mrsdetails->category,
        //                     'itempurpose' => $mrsdetails->itempurpose,
        //                     'model' => $mrsdetails->model,
        //                     'receive_dt' => $mrsdetails->receive_dt,
        //                     'receive_by' => $mrsdetails->receive_by,
        //                     'receive_remarks' => $mrsdetails->receive_remarks,
        //                     'approved_date' => $mrsdetails->approved_date,
        //                     'update_po_dt' => $mrsdetails->update_po_dt,
        //                     'update_po_by' => $mrsdetails->update_po_by,
        //                     'pr_date' => $mrsdetails->pr_date,
        //                     'rr' => $mrsdetails->rr,
        //                     'cancel_reason' => $mrsdetails->cancel_reason,
        //                 );
                        
        //                 $itemsupplier = $this->db->get_where("gccmrs.itemsupplier", array("mrsdetailid" => $post['row']["s{$num}"]['id']))->row();
        //                 $itemMeta = $this->db->get_where("gccmrs.itemsupplier_meta", array("meta_id" => $itemsupplier->id))->result_array();
        
        //                 for($i = 1; $i <= $num - 1; $i++){
        //                     $q = $this->db->insert('gccmrs.mrsdetails', $details_duplicate);
        //                     if($q){
        //                         $detailsId = $this->db->insert_id();
        //                         $itemsupplier_duplicate = array(
        //                             "mrsdetailid" => $detailsId,
        //                             "prno" => $itemsupplier->prno,
        //                             "status" => $itemsupplier->status,
        //                             "s1item" => $itemsupplier->s1item,
        //                             "s1qty" => $itemsupplier->s1qty,
        //                             "s1uom" => $itemsupplier->s1uom,
        //                             "s1name" => $itemsupplier->s1name,
        //                             "s1id" => $itemsupplier->s1id,
        //                             "s1amount" => $itemsupplier->s1amount,
        //                             "s1specs" => $itemsupplier->s1specs,
        //                             "s1term" => $itemsupplier->s1term,
        //                             "s1method" => $itemsupplier->s1method,
        //                             "s1isawarded" => $itemsupplier->s1isawarded,
        //                             "s1remarks" => $itemsupplier->s1remarks,
        //                             "s2item" => $itemsupplier->s2item,
        //                             "s2qty" => $itemsupplier->s2qty,
        //                             "s2uom" => $itemsupplier->s2uom,
        //                             "s2name" => $itemsupplier->s2name,
        //                             "s2id" => $itemsupplier->s2id,
        //                             "s2amount" => $itemsupplier->s2amount,
        //                             "s2specs" => $itemsupplier->s2specs,
        //                             "s2term" => $itemsupplier->s2term,
        //                             "s2method" => $itemsupplier->s2method,
        //                             "s2remarks" => $itemsupplier->s2remarks,
        //                             "s3item" => $itemsupplier->s3item,
        //                             "s3qty" => $itemsupplier->s3qty,
        //                             "s3uom" => $itemsupplier->s3uom,
        //                             "s3name" => $itemsupplier->s3name,
        //                             "s3id" => $itemsupplier->s3id,
        //                             "s3amount" => $itemsupplier->s3amount,
        //                             "s3specs" => $itemsupplier->s3specs,
        //                             "s3term" => $itemsupplier->s3term,
        //                             "s3method" => $itemsupplier->s3method,
        //                             "s3isawarded" => $itemsupplier->s3isawarded,
        //                             "s3remarks" => $itemsupplier->s3remarks,
        //                             "s4item" => $itemsupplier->s4item,
        //                             "s4qty" => $itemsupplier->s4qty,
        //                             "s4uom" => $itemsupplier->s4uom,
        //                             "s4name" => $itemsupplier->s4name,
        //                             "s4id" => $itemsupplier->s4id,
        //                             "s4amount" => $itemsupplier->s4amount,
        //                             "s4specs" => $itemsupplier->s4specs,
        //                             "s4term" => $itemsupplier->s4term,
        //                             "s4method" => $itemsupplier->s4method,
        //                             "s4isawarded" => $itemsupplier->s4isawarded,
        //                             "s4remarks" => $itemsupplier->s4remarks,
        //                             "s5item" => $itemsupplier->s5item,
        //                             "s5qty" => $itemsupplier->s5qty,
        //                             "s5uom" => $itemsupplier->s5uom,
        //                             "s5name" => $itemsupplier->s5name,
        //                             "s5id" => $itemsupplier->s5id,
        //                             "s5amount" => $itemsupplier->s5amount,
        //                             "s5specs" => $itemsupplier->s5specs,
        //                             "s5term" => $itemsupplier->s5term,
        //                             "s5method" => $itemsupplier->s5method,
        //                             "s5remarks" => $itemsupplier->s5remarks,
        //                             "s1brand" => $itemsupplier->s1brand,
        //                             "s2brand" => $itemsupplier->s2brand,
        //                             "s3brand" => $itemsupplier->s3brand,
        //                             "s4brand" => $itemsupplier->s4brand,
        //                             "s5brand" => $itemsupplier->s5brand,
        //                             "s1comment" => $itemsupplier->s1comment,
        //                             "s2comment" => $itemsupplier->s2comment,
        //                             "s3comment" => $itemsupplier->s3comment,
        //                             "s4comment" => $itemsupplier->s4comment,
        //                             "s5comment" => $itemsupplier->s5comment,
        //                             "s1currency" => $itemsupplier->s1currency,
        //                             "s2currency" => $itemsupplier->s2currency,
        //                             "s3currency" => $itemsupplier->s3currency,
        //                             "s4currency" => $itemsupplier->s4currency,
        //                             "s5currency" => $itemsupplier->s5currency,
        //                             "created_by" => $userId,
        //                         );
        
        //                         $itemSupplier = $this->db->insert("gccmrs.itemsupplier", $itemsupplier_duplicate);
        //                         if($itemSupplier){
        //                             $itemId = $this->db->insert_id();
        //                             foreach($itemMeta as $items){
        //                                 unset($items['id']);
        //                                 $items['meta_id'] = $itemId;
        //                                 $this->db->insert("itemsupplier_meta", $items);
        //                             }
        //                         }
        //                     }
        //                 }
        //             }
                    
        //             $mrsdetail = $this->db->get_where("gccmrs.mrsdetails", array("mrshead_id" => $post['id'], 'itemStatus' => 'CANVASSED'))->result();
        //             $count = 0;
        //             foreach($mrsdetail as $key => $detail){
        //                 $count = $key + 1;
        //                 // $_temp = $post['row']["s{$count}"];
                        
        //                 $mrsId = (isset($detail->id) && $detail->id)? $detail->id: 0;
        //                 foreach($post['row'] as $_temp){
        //                     $remarks = (isset($_temp["remarks"]) && $_temp["remarks"])? $_temp["remarks"]: "";
        //                     $amount = (isset($_temp["amount"]))? str_replace(",","",$_temp["amount"]): 0;
        //                     $brand = (isset($_temp["brand"]))? $_temp["brand"]: NULL;
        //                     $currency = (isset($_temp["currency"]))? $_temp["currency"]: "php";
                            
        //                     $sIndex = (isset($_temp["supplierno"]))? $_temp["supplierno"]: "s1";
        //                     $selectedIndex = (isset($_temp["selected_index"]) && $_temp["selected_index"])? $_temp["selected_index"]: 0;

        //                     // var_dump($mrsId);
                            
        //                     $alteredTemp = array();
        //                     $updatedItemData = true;
                            
        //                     if(isset($_temp["altered_data"]) && $_temp["altered_data"]){
        //                         $alteredTemp = $_temp["altered_data"];
        //                         if(isset($alteredTemp) && $alteredTemp){
        //                             $alteredData = array();
        //                             $alteredData["uom"] = $alteredTemp["uom"];
        //                             $alteredData["requested_qty"] = str_replace(",", "", $alteredTemp["qty"]);
        //                             $alteredData["edited_qty"] = 0;
        //                             $alteredData['is_cloned'] = 1;
            
        //                             $alteredUpdate = $this->db->update("gccmrs.mrsdetails", $alteredData, array("id"=>$mrsId));
        //                             if($alteredUpdate && $this->db->affected_rows() == 1){
        //                                 $updatedItemData = true;
        //                             }
        //                         }
        //                     }
            
        //                     if($_temp['supplierno']=='s1'){
        //                         $field = 's1isawarded';
        //                     }
        //                     if($_temp['supplierno']=='s2'){
        //                         $field = 's2isawarded';
        //                     }
        //                     if($_temp['supplierno']=='s3'){
        //                         $field = 's3isawarded';
        //                     }
        //                     if($_temp['supplierno']=='s4'){
        //                         $field = 's4isawarded';    
        //                     }
        //                     if($_temp['supplierno']=='s5'){
        //                         $field = 's5isawarded';
        //                     }
            
        //                     $data_awarded = array();
        //                     for($ii = 1; $ii<=5; $ii++){
        //                         $data_awarded["s{$ii}isawarded"] = 0;
        //                     }
            
        //                     $update_awarded = $this->tblItemSupplier->update(array('mrsdetailid' => $mrsId), $data_awarded);  
        //                     $data = array(
        //                         $field => 1,  
        //                         "status" => "AWARDED",
        //                         "prno" => NULL,
        //                         "{$sIndex}amount"=>floatval($amount),
        //                         "{$sIndex}brand"=>$brand,
        //                         "{$sIndex}currency"=>$currency,
        //                         "{$sIndex}comment"=>$remarks,
        //                     );
            
        //                     if($alteredTemp["qty"] && $alteredTemp["uom"] && $updatedItemData){
        //                         $data["{$sIndex}qty"] = str_replace(",", "", $alteredTemp["qty"]);
        //                         $data["{$sIndex}uom"] = $alteredTemp["uom"];
        //                     }
            
        //                     $update = $this->tblItemSupplier->update(array('mrsdetailid' => $mrsId), $data);
        //                     $arrSelected = $this->setSupplierMetaSelectedBrand($mrsId, $amount, $currency, $brand, $sIndex, $selectedIndex);
            
        //                     if($this->check_item_if_po($mrsId) > 0){
        //                         $this->db->update('pr_body2', array('itemstatus' => 'Cancelled PO'), array('mrsbody_id' => $mrsId));
                            
        //                         $this->db->select('pr_id');
        //                         $this->db->from('pr_body2');
        //                         $this->db->where('mrsbody_id', $mrsId);
        //                         $q = $this->db->get()->row();
                            
        //                         $this->db->update('pr_head', array('pr_status' => 'Cancelled PO'), array('id' => $q->pr_id));
        //                     }
            
        //                     $data = array(
        //                         'itemStatus' => 'AWARDED',
        //                         'itempr' => NULL,
        //                     );
            
        //                     $update = $this->mrsdetails->update(array('id' => $mrsId), $data); 
        //                 }
        
        //             }
        //             echo json_encode(array(
        //                 "status" => TRUE,
        //             ));
        //         }
        //     }else{
        //         echo json_encode(array(
        //             "status" => FALSE,
        //             'msg' => 'Please select additional supplier to proceed awarding of multiple supplier'
        //         ));
        //     }
        // }
    }
	
	private function updateAwardedAmount($id=null, $sAmount=0, $sIndex="s1", $selectedIndex=0){
		if($id){
			$this->db->from("gccmrs.itemsupplier a");
			$this->db->join("gccmrs.itemsupplier_meta b", "b.meta_id = a.id");
			$this->db->where("a.mrsdetailid", $id);
			$this->db->where("b.meta_field", "{$sIndex}amount");
			$query = $this->db->get();
			
			if($query->num_rows() == 1){
				$row = $query->row();
				$metaValue = unserialize($row->meta_value);
				$newMetaValue = array();
				if(isset($metaValue[$selectedIndex], $sAmount) && ($metaValue[$selectedIndex] !== $sAmount)){
					$metaValue[$selectedIndex] = $sAmount;
					$newMetaValue = $metaValue;
				}
				
				if(count($newMetaValue) > 0 && $newMetaValue){
					$newMetaData = serialize($newMetaValue);
					$updated = $this->db->update("gccmrs.itemsupplier_meta", array("meta_value"=>$newMetaData), array("id"=>$row->id));
					if($updated){
						return true;
					}else{
						return false;
					}
				}else{
					return false;
				}
			}else{
				return false;
			}
		}else{
			return false;
		}
	}
	
	private function updateAwardedCurrency($id=null, $currency="php", $sIndex="s1", $selectedIndex=0){
		if($id){
			$this->db->from("gccmrs.itemsupplier a");
			$this->db->join("gccmrs.itemsupplier_meta b", "b.meta_id = a.id");
			$this->db->where("a.mrsdetailid", $id);
			$this->db->where("b.meta_field", "{$sIndex}currency");
			$query = $this->db->get();
			
			if($query->num_rows() == 1){
				$row = $query->row();
				$metaValue = unserialize($row->meta_value);
				$newMetaValue = array();
				if(isset($metaValue[$selectedIndex], $currency) && ($metaValue[$selectedIndex] !== $currency)){
					$metaValue[$selectedIndex] = $currency;
					$newMetaValue = $metaValue;
				}
				
				if(count($newMetaValue) > 0 && $newMetaValue){
					$newMetaData = serialize($newMetaValue);
					$updated = $this->db->update("gccmrs.itemsupplier_meta", array("meta_value"=>$newMetaData), array("id"=>$row->id));
					if($updated){
						return true;
					}else{
						return false;
					}
				}else{
					return false;
				}
			}else{
				return false;
			}
		}else{
			return false;
		}
	}
	
	private function setSupplierMetaSelectedBrand($id=null, $sAmount=1200.50, $currency="php", $brand=null, $sIndex="s1", $index=0){
		$selectedBrand = array();
		$querySupplier = $this->db->get_where("gccmrs.itemsupplier", array("mrsdetailid"=>$id, "status"=>"AWARDED"));
		if($querySupplier->num_rows() == 1){
			$row = $querySupplier->row_array();
			$supplierId = $row["id"];
			$selectedData = array();
			$metaSupplier = $this->db->get_where("gccmrs.itemsupplier_meta", array("meta_id"=>$supplierId));
			if($metaSupplier->num_rows() > 0){
				
				foreach($metaSupplier->result_array() as $rs){
					if($rs["meta_field"] == "{$sIndex}brand"){
						$arrBrand = unserialize($rs["meta_value"]);
                        $selectedBrand["awarded"]["brand"] = ($arrBrand[$index] !== $brand)? $brand: $arrBrand[$index];
                        if(count($arrBrand) == 1){
                            $arrBrand[$index] = ($brand)? $brand: "";
                            $this->db->update("gccmrs.itemsupplier_meta", array("meta_value"=>serialize($arrBrand)), array("id"=>$rs["id"]));
                        }

                        unset($arrBrand[$index]);
						$selectedBrand["list"]["brand"] = $arrBrand;
					}
					if($rs["meta_field"] == "{$sIndex}currency"){
						$arrCurrency = unserialize($rs["meta_value"]);
                        $selectedBrand["awarded"]["currency"] = ($arrCurrency[$index] !== $currency)? $currency: $arrCurrency[$index];
                        
                        if(count($arrCurrency) == 1){
                            $arrCurrency[$index] = ($currency)? $currency: "";
                            $this->db->update("gccmrs.itemsupplier_meta", array("meta_value"=>serialize($arrCurrency)), array("id"=>$rs["id"]));
                        }

                        unset($arrCurrency[$index]);
						$selectedBrand["list"]["currency"] = $arrCurrency;
					}
					if($rs["meta_field"] == "{$sIndex}amount"){
						$arrAmount = unserialize($rs["meta_value"]);
						$_amount = $arrAmount[$index];
						$_amount = str_replace(",","", $_amount);
						$_amount = floatval($_amount);
						
						$_camount = str_replace(",","", $sAmount);
						$_camount = floatval($_camount);
						
						$nAmount = ($_amount == $_camount)? $_amount: $_camount;
						$tempAmount = number_format($nAmount, 2, ".",",");
                        $selectedBrand["awarded"]["amount"] = $tempAmount;
                        
                        if(count($arrAmount) == 1){
                            $arrAmount[$index] = ($tempAmount)? $tempAmount: 0;
                            $this->db->update("gccmrs.itemsupplier_meta", array("meta_value"=>serialize($arrAmount)), array("id"=>$rs["id"]));
                        }

                        unset($arrAmount[$index]);
						$selectedBrand["list"]["amount"] = $arrAmount;
					}
				}
			}
			
			$this->db->where("meta_id", $supplierId);
			$this->db->like("meta_field", "selected_brand");
			$this->db->from("gccmrs.itemsupplier_meta");
			$emptySelected = $this->db->get();
			if($emptySelected->num_rows() > 0){
				foreach($emptySelected->result_array() as $rs){
					$where = array();
					$where["meta_id"] = $rs["meta_id"];
					$where["meta_field"] = $rs["meta_field"];
					$data = array();
					$data["meta_value"] = serialize(array());
					
					$this->db->update("gccmrs.itemsupplier_meta", $data, $where);
				}
			}
			
			$selectedMeta = $this->db->get_where("gccmrs.itemsupplier_meta", array("meta_id"=>$supplierId, "meta_field"=>"{$sIndex}selected_brand"));
			if($selectedMeta->num_rows() == 1){
				$sRow = $selectedMeta->row_array();
				$where = array("id"=>$sRow["id"]);
				$data = array("meta_value"=>serialize($selectedBrand));
				$updated = $this->db->update("gccmrs.itemsupplier_meta", $data, $where);
				if($updated){
					$this->updateAwardedAmount($id, $sAmount, $sIndex, $index);
					$this->updateAwardedCurrency($id, $currency, $sIndex, $index);
					return true;
				}else{
					return false;
				}
			}else{
				$data = array();
				$data["meta_id"] = $supplierId;
				$data["meta_field"] = "{$sIndex}selected_brand";
				$data["meta_value"] = serialize($selectedBrand);
				
				$saved = $this->db->insert("gccmrs.itemsupplier_meta", $data);
				if($saved){
					return true;
				}else{
					return false;
				}
			}
		}else{
			return false;
		}
	}
	
    public function cancelaward()
    {
        $data = array(
                $this->input->post('field') => 0,         
        );
        $data2 = array(
                'itemStatus' => 'CANVASSED',         
        );
        
            $update = $this->tblItemSupplier->update(array('mrsdetailid' => $this->input->post('id')), $data);  
            $this->mrsdetails->update(array('id' => $this->input->post('mrsdetailid')), $data2);  
            echo json_encode(array(
            "status" => TRUE,
            "id" => $this->input->post('id')
        ));
    }
    
    // supplier and project/company
    public function get_suppliers(){
		$post = $this->input->post();
		$resultset = array();
		if($post){
			$list = array();
			if(isset($post["supplier"], $post["project"]) && ($post["supplier"] && $post["project"])){
				$list = $this->getSupplierAndProject($post["supplier"], $post["project"]);
			}
			
			if($list){
				$resultset["data"] = $list;
				$resultset["response"] = true;
			}else{
				$resultset["data"] = array();
				$resultset["response"] = false;				
			}
		}else{
			$resultset["data"] = array();
			$resultset["response"] = false;
		}
		
		echo json_encode($resultset);
	}
	
	protected function getSupplierAndProject($supplier, $project){
		$list = $this->tblItemSupplier->search_by_supplier_project($supplier, $project);
		if($list){
			$supplier = trim($supplier);
				$data = array();
				foreach ($list as $Mrslist){
					$row = array();
					$ss1 = preg_replace('/\s*$^\s*/m', "\n", $Mrslist->s1name);
					$ss2 = preg_replace('/\s*$^\s*/m', "\n", $Mrslist->s2name);
					$ss3 = preg_replace('/\s*$^\s*/m', "\n", $Mrslist->s3name);
					$ss4 = preg_replace('/\s*$^\s*/m', "\n", $Mrslist->s4name);
					$ss5 = preg_replace('/\s*$^\s*/m', "\n", $Mrslist->s5name);
                    
                    $tempDescription = "";
                    $tempDescription .= "<div class='custom-content'>";
                    $tempDescription .= "<p>{$Mrslist->item_description}</p>";
                    $tempDescription .= "<p>RS No: {$Mrslist->mrscontrolno}</p>";
                    $tempDescription .= "</div>";

					if(trim($ss1)==$supplier && $Mrslist->prno==null && $Mrslist->s1isawarded==1 && $project==$Mrslist->project){
						$get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s1item);
						$row["sc"]  = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");
						
						/*** $total = floatval($Mrslist->s1qty) * floatval($Mrslist->s1amount); ***/
						$total = floatval($Mrslist->requested_qty) * floatval($Mrslist->s1amount);
						
						$detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
                        $head = $this->mrs->get_by_id($detail->mrshead_id);
						/*** $row["desc"] = $Mrslist->s1item; ***/
						$row["desc"] = $tempDescription;
                        $row["section"] = $head->section_description;
                        $tempLocation = $head->delivery_location;
                        if($tempLocation == "other" && $head->other_location){
                            $tempLocation = $head->other_location;
                        }
						$row["loc"] = $tempLocation;
						/*** $row["qty"] = $Mrslist->s1qty; ***/

						$row["qty"] = $Mrslist->requested_qty;
						$row["qty"] = floatval($row["qty"]);
						
						/*** $row["uom"] = $Mrslist->s1uom; ***/
						$row["uom"] = $Mrslist->requested_uom;
						$row["pr"] = $Mrslist->s1amount;
						
						$currency = $this->canvassed->customCurrencies($Mrslist->s1currency, false);
						$currency = ($currency)? $currency: "&#8369;";
						
						$npr = floatval($row["pr"]);
						$prAmount = number_format($npr, 2, ".",",");
						$ttAmount = number_format($total, 2, ".", ",");
						
						$row["pr"] = $currency."".$prAmount;
						$row["tt"] = $currency."".$ttAmount;
						
						$row["action"] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s1'". ')"><i class="glyphicon glyphicon-check"></i></a>';
						$row["ck"]  = $Mrslist->id.'#s1#'.$Mrslist->mrsdetailid;
						$row["mid"]  = $Mrslist->mrsdetailid;
						
						$data[] = $row;
					}
					
					if(trim($ss2)==$supplier && $Mrslist->prno==null && $Mrslist->s2isawarded==1 && $project==$Mrslist->project){
						$get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s2item);
						$row["sc"]  = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");
						
						/* $total = floatval($Mrslist->s2qty) * floatval($Mrslist->s2amount); */
						$total = floatval($Mrslist->requested_qty) * floatval($Mrslist->s2amount);
						
						$detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
						$head = $this->mrs->get_by_id($detail->mrshead_id);
						/*** $row["desc"] = $Mrslist->s2item; ***/
                        $row["desc"] = $tempDescription;
                        $row["section"] = $head->section_description;
						$tempLocation = $head->delivery_location;
                        if($tempLocation == "other" && $head->other_location){
                            $tempLocation = $head->other_location;
                        }
						$row["loc"] = $tempLocation;
						/*** $row["qty"] = $Mrslist->s2qty; ***/
						
						$row["qty"] = $Mrslist->requested_qty;
						$row["qty"] = floatval($row["qty"]);
						
						/*** $row["uom"] = $Mrslist->s2uom; ***/
						$row["uom"] = $Mrslist->requested_uom;
						$row["pr"] = $Mrslist->s2amount;
						
						$currency = $this->canvassed->customCurrencies($Mrslist->s2currency, false);
						$currency = ($currency)? $currency: "&#8369;";
						
						$npr = floatval($row["pr"]);
						$prAmount = number_format($npr, 2, ".",",");
						$ttAmount = number_format($total, 2, ".", ",");
						
						$row["pr"] = $currency."".$prAmount;
						$row["tt"] = $currency."".$ttAmount;
						
						$row["action"] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s1'". ')"><i class="glyphicon glyphicon-check"></i></a>';
						$row["ck"]  = $Mrslist->id.'#s2#'.$Mrslist->mrsdetailid;
						$row["mid"]  = $Mrslist->mrsdetailid;
						
						$data[] = $row;
					}
					
					if(trim($ss3)==$supplier && $Mrslist->prno==null && $Mrslist->s3isawarded==1 && $project==$Mrslist->project){
						$get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s3item);
						$row["sc"]  = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");
						
						/* $total = floatval($Mrslist->s3qty) * floatval($Mrslist->s3amount); */
						$total = floatval($Mrslist->requested_qty) * floatval($Mrslist->s3amount);
						
						$detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
						$head = $this->mrs->get_by_id($detail->mrshead_id);
						/*** $row["desc"] = $Mrslist->s3item; ***/
                        $row["desc"] = $tempDescription;
                        $row["section"] = $head->section_description;
						$tempLocation = $head->delivery_location;
                        if($tempLocation == "other" && $head->other_location){
                            $tempLocation = $head->other_location;
                        }
						$row["loc"] = $tempLocation;
						/*** $row["qty"] = $Mrslist->s3qty; ***/
						
						$row["qty"] = $Mrslist->requested_qty;
						$row["qty"] = floatval($row["qty"]);
						
						/*** $row["uom"] = $Mrslist->s3uom; ***/
						$row["uom"] = $Mrslist->requested_uom;
						$row["pr"] = $Mrslist->s3amount;
						
						$currency = $this->canvassed->customCurrencies($Mrslist->s3currency, false);
						$currency = ($currency)? $currency: "&#8369;";
						
						$npr = floatval($row["pr"]);
						$prAmount = number_format($npr, 2, ".",",");
						$ttAmount = number_format($total, 2, ".", ",");
						
						$row["pr"] = $currency."".$prAmount;
						$row["tt"] = $currency."".$ttAmount;
						
						$row["action"] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s1'". ')"><i class="glyphicon glyphicon-check"></i></a>';
						$row["ck"]  = $Mrslist->id.'#s3#'.$Mrslist->mrsdetailid;
						$row["mid"]  = $Mrslist->mrsdetailid;
						
						$data[] = $row;
					}
					
					if(trim($ss4)==$supplier && $Mrslist->prno==null && $Mrslist->s4isawarded==1 && $project==$Mrslist->project){
						$get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s4item);
						$row["sc"]  = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");
						
						/*** $total = floatval($Mrslist->s4qty) * floatval($Mrslist->s4amount); ***/
						$total = floatval($Mrslist->requested_qty) * floatval($Mrslist->s4amount);
						
						$detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
						$head = $this->mrs->get_by_id($detail->mrshead_id);
						/*** $row["desc"] = $Mrslist->s4item; ***/
                        $row["desc"] = $tempDescription;
                        $row["section"] = $head->section_description;
						$tempLocation = $head->delivery_location;
                        if($tempLocation == "other" && $head->other_location){
                            $tempLocation = $head->other_location;
                        }
						$row["loc"] = $tempLocation;
						/*** $row["qty"] = $Mrslist->s4qty; ***/
						
						$row["qty"] = $Mrslist->requested_qty;
						$row["qty"] = floatval($row["qty"]);
						
						/*** $row["uom"] = $Mrslist->s4uom; ***/
						$row["uom"] = $Mrslist->requested_uom;
						$row["pr"] = $Mrslist->s4amount;
						
						$currency = $this->canvassed->customCurrencies($Mrslist->s4currency, false);
						$currency = ($currency)? $currency: "&#8369;";
						
						$npr = floatval($row["pr"]);
						$prAmount = number_format($npr, 2, ".",",");
						$ttAmount = number_format($total, 2, ".", ",");
						
						$row["pr"] = $currency."".$prAmount;
						$row["tt"] = $currency."".$ttAmount;
						
						$row["action"] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s1'". ')"><i class="glyphicon glyphicon-check"></i></a>';
						$row["ck"]  = $Mrslist->id.'#s4#'.$Mrslist->mrsdetailid;
						$row["mid"]  = $Mrslist->mrsdetailid;
						
						$data[] = $row;
					}
					
					if(trim($ss5)==$supplier && $Mrslist->prno==null && $Mrslist->s5isawarded==1 && $project==$Mrslist->project){
						$get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s5item);
						$row["sc"]  = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");
						
						/*** $total = floatval($Mrslist->s5qty) * floatval($Mrslist->s5amount); ***/
						$total = floatval($Mrslist->requested_qty) * floatval($Mrslist->s5amount);
						
						$detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
						$head = $this->mrs->get_by_id($detail->mrshead_id);
						/*** $row["desc"] = $Mrslist->s5item; ***/
                        $row["desc"] = $tempDescription;
                        $row["section"] = $head->section_description;
						$tempLocation = $head->delivery_location;
                        if($tempLocation == "other" && $head->other_location){
                            $tempLocation = $head->other_location;
                        }
						$row["loc"] = $tempLocation;
						/*** $row["qty"] = $Mrslist->s5qty; ***/
						
						$row["qty"] = $Mrslist->requested_qty;
						$row["qty"] = floatval($row["qty"]);
						
						/*** $row["uom"] = $Mrslist->s5uom; ***/
						$row["uom"] = $Mrslist->requested_uom;
						$row["pr"] = $Mrslist->s5amount;
						
						$currency = $this->canvassed->customCurrencies($Mrslist->s5currency, false);
						$currency = ($currency)? $currency: "&#8369;";
						
						$npr = floatval($row["pr"]);
						$prAmount = number_format($npr, 2, ".",",");
						$ttAmount = number_format($total, 2, ".", ",");
						
						$row["pr"] = $currency."".$prAmount;
						$row["tt"] = $currency."".$ttAmount;
						
						$row["action"] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s1'". ')"><i class="glyphicon glyphicon-check"></i></a>';
						$row["ck"]  = $Mrslist->id.'#s5#'.$Mrslist->mrsdetailid;
						$row["mid"]  = $Mrslist->mrsdetailid;
						
						$data[] = $row;
					}
				}
				if($data){ return $data;
				}else{ return false; }
			}else{
				return false;
			}
	}
	
	protected function getSupplierList($supplier){
		$list = $this->tblItemSupplier->search_by_supplier1($supplier);
        if($list){
			$data = array();
			foreach ($list as $Mrslist){
				$row    = array();
				$ss1 = preg_replace('/\s*$^\s*/m', "\n", $Mrslist->s1name);
				$ss2 = preg_replace('/\s*$^\s*/m', "\n", $Mrslist->s2name);
				$ss3 = preg_replace('/\s*$^\s*/m', "\n", $Mrslist->s3name);
				$ss4 = preg_replace('/\s*$^\s*/m', "\n", $Mrslist->s4name);
				$ss5 = preg_replace('/\s*$^\s*/m', "\n", $Mrslist->s5name);
				if(trim($ss1)==$supplier && $Mrslist->prno==null && $Mrslist->s1isawarded==1)
				{
					$get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s1item);
					$total = floatval($Mrslist->s1qty) * floatval($Mrslist->s1amount);
					$detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
					$head = $this->mrs->get_by_id($detail->mrshead_id);
					$row["sc"] = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");
					$row["desc"] = $Mrslist->s1item;
					$row["loc"] = $head->delivery_location;
					$row["qty"] = $Mrslist->s1qty;
					$row["uom"] = $Mrslist->s1uom;
					$row["pr"] = $Mrslist->s1amount;
					$row["tt"] = $total;
					$row["action"] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s1'". ')"><i class="glyphicon glyphicon-check"></i></a>';
					$row["ck"] = $Mrslist->id.'#s1#'.$Mrslist->mrsdetailid;
					$row["mid"] = $Mrslist->mrsdetailid;
					 
				$data[] = $row;
				}
				if(trim($ss2)==$supplier && $Mrslist->prno==null && $Mrslist->s2isawarded==1)
				{
					$get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s2item);
					$total = floatval($Mrslist->s2qty) * floatval($Mrslist->s2amount);
					$detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
					$head = $this->mrs->get_by_id($detail->mrshead_id);
					$row["sc"] = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");
					$row["desc"] = $Mrslist->s2item;
					$row["loc"] = $head->delivery_location;
					$row["qty"] = $Mrslist->s2qty;
					$row["uom"] = $Mrslist->s2uom;
					$row["pr"] = $Mrslist->s2amount;
					$row["tt"] = $total;
					$row["action"] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s2'". ')"><i class="glyphicon glyphicon-check"></i></a>';
					$row["ck"] = $Mrslist->id.'#s2#'.$Mrslist->mrsdetailid;
					$row["mid"] = $Mrslist->mrsdetailid;
					 
				$data[] = $row;
				}
				if(trim($ss3)==$supplier && $Mrslist->prno==null && $Mrslist->s3isawarded==1)
				{
					$get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s3item);
					$total = floatval($Mrslist->s3qty) * floatval($Mrslist->s3amount);
					$detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
					$head = $this->mrs->get_by_id($detail->mrshead_id);
					$row["sc"] = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");
					$row["desc"] = $Mrslist->s3item;
					$row["loc"] = $head->delivery_location;
					$row["qty"] = $Mrslist->s3qty;
					$row["uom"] = $Mrslist->s3uom;
					$row["pr"] = $Mrslist->s3amount;
					$row["tt"] = $total;
					$row["action"] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s3'". ')"><i class="glyphicon glyphicon-check"></i></a>';
					$row["ck"] = $Mrslist->id.'#s3#'.$Mrslist->mrsdetailid;
					$row["mid"] = $Mrslist->mrsdetailid;
					 
				$data[] = $row;
				}
				if(trim($ss4)==$supplier && $Mrslist->prno==null && $Mrslist->s4isawarded==1)
				{
					$get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s4item);
					$total = floatval($Mrslist->s4qty) * floatval($Mrslist->s4amount);
					$detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
					$head = $this->mrs->get_by_id($detail->mrshead_id);
					$row["sc"] = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");
					$row["desc"] = $Mrslist->s4item;
					$row["loc"] = $head->delivery_location;
					$row["qty"] = $Mrslist->s4qty;
					$row["uom"] = $Mrslist->s4uom;
					$row["pr"] = $Mrslist->s4amount;
					$row["tt"] = $total;
					$row["action"] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s4'". ')"><i class="glyphicon glyphicon-check"></i></a>';
					$row["ck"] = $Mrslist->id.'#s4#'.$Mrslist->mrsdetailid;
					$row["mid"] = $Mrslist->mrsdetailid;
					 
				$data[] = $row;
				}
				if(trim($ss5)==$supplier && $Mrslist->prno==null && $Mrslist->s5isawarded==1)
				{
					$get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s5item);
					$total = floatval($Mrslist->s5qty) * floatval($Mrslist->s5amount);
					$detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
					$head = $this->mrs->get_by_id($detail->mrshead_id);
					$row["sc"] = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");  
					$row["desc"] = $Mrslist->s5item;
					$row["loc"] = $head->delivery_location;
					$row["qty"] = $Mrslist->s5qty;
					$row["uom"] = $Mrslist->s5uom;
					$row["pr"] = $Mrslist->s5amount;
					$row["tt"] = $total;
					$row["action"] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s5'". ')"><i class="glyphicon glyphicon-check"></i></a>';
					$row["ck"] = $Mrslist->id.'#s5#'.$Mrslist->mrsdetailid;
					$row["mid"] = $Mrslist->mrsdetailid;
					 
				$data[] = $row;
				}
			}
			if($data){ return $data; }
			else{ return false; }
		}else{
			return false;
		}
	}
	
	protected function getProjectList($project){
		$list = $this->tblItemSupplier->search_by_supplier2($project);
		if($list){
			$data = array();
			foreach ($list as $Mrslist){
				$row = array();
				if($Mrslist->prno==null && $Mrslist->s1isawarded==1 && $Mrslist->status == "AWARDED"){
					$get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s1item);
					$total = floatval($Mrslist->s1qty) * floatval($Mrslist->s1amount);
					$detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
					$head = $this->mrs->get_by_id($detail->mrshead_id);
					$row["sc"] = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");
					$row["desc"] = $Mrslist->s1item;
					$row["loc"] = $head->delivery_location;
					$row["qty"] = $Mrslist->s1qty;
					$row["uom"] = $Mrslist->s1uom;
					$row["pr"] = $Mrslist->s1amount;
					$row["tt"] = $total;
					$row["action"] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s1'". ')"><i class="glyphicon glyphicon-check"></i></a>';
					$row["ck"] = $Mrslist->id.'#s1#'.$Mrslist->mrsdetailid;
					$row["mid"] = $Mrslist->mrsdetailid;
					 
					$data[] = $row;
				}
				if($Mrslist->prno==null && $Mrslist->s2isawarded==1 && $Mrslist->status == "AWARDED"){
					$get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s2item);
					$total = floatval($Mrslist->s2qty) * floatval($Mrslist->s2amount);
					$detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
					$head = $this->mrs->get_by_id($detail->mrshead_id);
					$row["sc"] = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");
					$row["desc"] = $Mrslist->s2item;
					$row["loc"] = $head->delivery_location;
					$row["qty"] = $Mrslist->s2qty;
					$row["uom"] = $Mrslist->s2uom;
					$row["pr"] = $Mrslist->s2amount;
					$row["tt"] = $total;
					$row["action"] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s2'". ')"><i class="glyphicon glyphicon-check"></i></a>';
					$row["ck"] = $Mrslist->id.'#s2#'.$Mrslist->mrsdetailid;
					$row["mid"] = $Mrslist->mrsdetailid;
					 
					$data[] = $row;
				}
				if($Mrslist->prno==null && $Mrslist->s3isawarded==1 && $Mrslist->status == "AWARDED"){
					$get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s3item);
					$total = floatval($Mrslist->s3qty) * floatval($Mrslist->s3amount);
					$detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
					$head = $this->mrs->get_by_id($detail->mrshead_id);
					$row["sc"] = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");
					$row["desc"] = $Mrslist->s3item;
					$row["loc"] = $head->delivery_location;
					$row["qty"] = $Mrslist->s3qty;
					$row["uom"] = $Mrslist->s3uom;
					$row["pr"] = $Mrslist->s3amount;
					$row["tt"] = $total;
					$row["action"] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s3'". ')"><i class="glyphicon glyphicon-check"></i></a>';
					$row["ck"] = $Mrslist->id.'#s3#'.$Mrslist->mrsdetailid;
					$row["mid"] = $Mrslist->mrsdetailid;
					 
					$data[] = $row;
				}
				if($Mrslist->prno==null && $Mrslist->s4isawarded==1 && $Mrslist->status == "AWARDED"){
					$get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s4item);
					$total = floatval($Mrslist->s4qty) * floatval($Mrslist->s4amount);
					$detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
					$head = $this->mrs->get_by_id($detail->mrshead_id);
					$row["sc"] = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");
					$row["desc"] = $Mrslist->s4item;
					$row["loc"] = $head->delivery_location;
					$row["qty"] = $Mrslist->s4qty;
					$row["uom"] = $Mrslist->s4uom;
					$row["pr"] = $Mrslist->s4amount;
					$row["tt"] = $total;
					$row["action"] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s4'". ')"><i class="glyphicon glyphicon-check"></i></a>';
					$row["ck"] = $Mrslist->id.'#s4#'.$Mrslist->mrsdetailid;
					$row["mid"] = $Mrslist->mrsdetailid;
					 
				$data[] = $row;
				}
				if($Mrslist->prno==null && $Mrslist->s5isawarded==1 && $Mrslist->status == "AWARDED"){
					$get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s5item);
					$total = floatval($Mrslist->s5qty) * floatval($Mrslist->s5amount);
					$detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
					$head = $this->mrs->get_by_id($detail->mrshead_id);
					$row["sc"] = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");  
					$row["desc"] = $Mrslist->s5item;
					$row["loc"] = $head->delivery_location;
					$row["qty"] = $Mrslist->s5qty;
					$row["uom"] = $Mrslist->s5uom;
					$row["pr"] = $Mrslist->s5amount;
					$row["tt"] = $total;
					$row["action"] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s5'". ')"><i class="glyphicon glyphicon-check"></i></a>';
					$row["ck"] = $Mrslist->id.'#s5#'.$Mrslist->mrsdetailid;
					$row["mid"] = $Mrslist->mrsdetailid;
					 
				$data[] = $row;
				}
			}
			if($data){ return $data; }
			else{ return false; }			
		}else{
			return false;
		}
	}
	
    public function get_suppliers___old(){
        $list = $this->tblItemSupplier->search_by_supplier($this->input->post('supplier'),$this->input->post('project'));
        $data = array();
        foreach ($list as $Mrslist)
        {
            $row    = array();
            $ss1 = preg_replace('/\s*$^\s*/m', "\n", $Mrslist->s1name);
            $ss2 = preg_replace('/\s*$^\s*/m', "\n", $Mrslist->s2name);
            $ss3 = preg_replace('/\s*$^\s*/m', "\n", $Mrslist->s3name);
            $ss4 = preg_replace('/\s*$^\s*/m', "\n", $Mrslist->s4name);
            $ss5 = preg_replace('/\s*$^\s*/m', "\n", $Mrslist->s5name);
            if(trim($ss1)==$this->input->post('supplier')&&$Mrslist->prno==null&&$Mrslist->s1isawarded==1&&$this->input->post('project')==$Mrslist->project)
            {
                $get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s1item);
                $row[]  = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");
                $total = floatval($Mrslist->s1qty) * floatval($Mrslist->s1amount);
                $detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
                $head = $this->mrs->get_by_id($detail->mrshead_id);
                $row[]  = $Mrslist->s1item;
                $row[]  = $head->delivery_location;
                $row[]  = $Mrslist->s1qty;
                $row[]  = $Mrslist->s1uom;
                $row[]  = $Mrslist->s1amount;
                $row[]  = $total;
                $row[] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s1'". ')"><i class="glyphicon glyphicon-check"></i></a>';
                $row[]  = $Mrslist->id.'#s1#'.$Mrslist->mrsdetailid;
                $row[]  = $Mrslist->mrsdetailid;
                 
            $data[] = $row;
            }
            if(trim($ss2)==$this->input->post('supplier')&&$Mrslist->prno==null&&$Mrslist->s2isawarded==1&&$this->input->post('project')==$Mrslist->project)
            {
                $get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s2item);
                $row[]  = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");
                $total = floatval($Mrslist->s2qty) * floatval($Mrslist->s2amount);
                $detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
                $head = $this->mrs->get_by_id($detail->mrshead_id);
                $row[]  = $Mrslist->s2item;
                $row[]  = $head->delivery_location;
                $row[]  = $Mrslist->s2qty;
                $row[]  = $Mrslist->s2uom;
                $row[]  = $Mrslist->s2amount;
                $row[]  = $total;
                $row[] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s2'". ')"><i class="glyphicon glyphicon-check"></i></a>';
                $row[]  = $Mrslist->id.'#s2#'.$Mrslist->mrsdetailid;
                $row[]  = $Mrslist->mrsdetailid;
                 
            $data[] = $row;
            }
            if(trim($ss3)==$this->input->post('supplier')&&$Mrslist->prno==null&&$Mrslist->s3isawarded==1&&$this->input->post('project')==$Mrslist->project)
            {
                $get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s3item);
                $row[]  = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");
                $total = floatval($Mrslist->s3qty) * floatval($Mrslist->s3amount);
                $detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
                $head = $this->mrs->get_by_id($detail->mrshead_id);
                $row[]  = $Mrslist->s3item;
                $row[]  = $head->delivery_location;
                $row[]  = $Mrslist->s3qty;
                $row[]  = $Mrslist->s3uom;
                $row[]  = $Mrslist->s3amount;
                $row[]  = $total;
                $row[] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s3'". ')"><i class="glyphicon glyphicon-check"></i></a>';
                $row[]  = $Mrslist->id.'#s3#'.$Mrslist->mrsdetailid;
                $row[]  = $Mrslist->mrsdetailid;
                 
            $data[] = $row;
            }
            if(trim($ss4)==$this->input->post('supplier')&&$Mrslist->prno==null&&$Mrslist->s4isawarded==1&&$this->input->post('project')==$Mrslist->project)
            {
                $get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s4item);
                $row[]  = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");
                $total = floatval($Mrslist->s4qty) * floatval($Mrslist->s4amount);
                $detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
                $head = $this->mrs->get_by_id($detail->mrshead_id);
                $row[]  = $Mrslist->s4item;
                $row[]  = $head->delivery_location;
                $row[]  = $Mrslist->s4qty;
                $row[]  = $Mrslist->s4uom;
                $row[]  = $Mrslist->s4amount;
                $row[]  = $total;
                $row[] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s4'". ')"><i class="glyphicon glyphicon-check"></i></a>';
                $row[]  = $Mrslist->id.'#s4#'.$Mrslist->mrsdetailid;
                $row[]  = $Mrslist->mrsdetailid;
                 
            $data[] = $row;
            }
            if(trim($ss5)==$this->input->post('supplier')&&$Mrslist->prno==null&&$Mrslist->s5isawarded==1&&$this->input->post('project')==$Mrslist->project)
            {
                $get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s5item);
                $row[]  = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");  
                $total = floatval($Mrslist->s5qty) * floatval($Mrslist->s5amount);
                $detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
                $head = $this->mrs->get_by_id($detail->mrshead_id);
                $row[]  = $Mrslist->s5item;
                $row[]  = $head->delivery_location;
                $row[]  = $Mrslist->s5qty;
                $row[]  = $Mrslist->s5uom;
                $row[]  = $Mrslist->s5amount;
                $row[]  = $total;
                $row[] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s5'". ')"><i class="glyphicon glyphicon-check"></i></a>';
                $row[]  = $Mrslist->id.'#s5#'.$Mrslist->mrsdetailid;
                $row[]  = $Mrslist->mrsdetailid;
                 
            $data[] = $row;
            }
        }
        $output = array(
            "data" => $data,
            "sup" => $this->input->post('supplier'),
            "list"=>$list ,
            "project" => $this->input->post('project'),
        );
        //output to json format
        echo json_encode($output);
    }

    //supplier only
    public function get_suppliers2()
    {
        $list = $this->tblItemSupplier->search_by_supplier1($this->input->post('supplier'));
        $data = array();
        foreach ($list as $Mrslist)
        {
            $row    = array();
            $ss1 = preg_replace('/\s*$^\s*/m', "\n", $Mrslist->s1name);
            $ss2 = preg_replace('/\s*$^\s*/m', "\n", $Mrslist->s2name);
            $ss3 = preg_replace('/\s*$^\s*/m', "\n", $Mrslist->s3name);
            $ss4 = preg_replace('/\s*$^\s*/m', "\n", $Mrslist->s4name);
            $ss5 = preg_replace('/\s*$^\s*/m', "\n", $Mrslist->s5name);
            if(trim($ss1)==$this->input->post('supplier')&&$Mrslist->prno==null&&$Mrslist->s1isawarded==1)
            {
                $get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s1item);
                $row[]  = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");
                $total = floatval($Mrslist->s1qty) * floatval($Mrslist->s1amount);
                $detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
                $head = $this->mrs->get_by_id($detail->mrshead_id);
                $row[]  = $Mrslist->s1item;
                $row[]  = $head->delivery_location;
                $row[]  = $Mrslist->s1qty;
                $row[]  = $Mrslist->s1uom;
                $row[]  = $Mrslist->s1amount;
                $row[]  = $total;
                $row[] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s1'". ')"><i class="glyphicon glyphicon-check"></i></a>';
                $row[]  = $Mrslist->id.'#s1#'.$Mrslist->mrsdetailid;
                $row[]  = $Mrslist->mrsdetailid;
                 
            $data[] = $row;
            }
            if(trim($ss2)==$this->input->post('supplier')&&$Mrslist->prno==null&&$Mrslist->s2isawarded==1)
            {
                $get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s2item);
                $row[]  = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");
                $total = floatval($Mrslist->s2qty) * floatval($Mrslist->s2amount);
                $detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
                $head = $this->mrs->get_by_id($detail->mrshead_id);
                $row[]  = $Mrslist->s2item;
                $row[]  = $head->delivery_location;
                $row[]  = $Mrslist->s2qty;
                $row[]  = $Mrslist->s2uom;
                $row[]  = $Mrslist->s2amount;
                $row[]  = $total;
                $row[] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s2'". ')"><i class="glyphicon glyphicon-check"></i></a>';
                $row[]  = $Mrslist->id.'#s2#'.$Mrslist->mrsdetailid;
                $row[]  = $Mrslist->mrsdetailid;
                 
            $data[] = $row;
            }
            if(trim($ss3)==$this->input->post('supplier')&&$Mrslist->prno==null&&$Mrslist->s3isawarded==1)
            {
                $get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s3item);
                $row[]  = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");
                $total = floatval($Mrslist->s3qty) * floatval($Mrslist->s3amount);
                $detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
                $head = $this->mrs->get_by_id($detail->mrshead_id);
                $row[]  = $Mrslist->s3item;
                $row[]  = $head->delivery_location;
                $row[]  = $Mrslist->s3qty;
                $row[]  = $Mrslist->s3uom;
                $row[]  = $Mrslist->s3amount;
                $row[]  = $total;
                $row[] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s3'". ')"><i class="glyphicon glyphicon-check"></i></a>';
                $row[]  = $Mrslist->id.'#s3#'.$Mrslist->mrsdetailid;
                $row[]  = $Mrslist->mrsdetailid;
                 
            $data[] = $row;
            }
            if(trim($ss4)==$this->input->post('supplier')&&$Mrslist->prno==null&&$Mrslist->s4isawarded==1)
            {
                $get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s4item);
                $row[]  = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");
                $total = floatval($Mrslist->s4qty) * floatval($Mrslist->s4amount);
                $detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
                $head = $this->mrs->get_by_id($detail->mrshead_id);
                $row[]  = $Mrslist->s4item;
                $row[]  = $head->delivery_location;
                $row[]  = $Mrslist->s4qty;
                $row[]  = $Mrslist->s4uom;
                $row[]  = $Mrslist->s4amount;
                $row[]  = $total;
                $row[] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s4'". ')"><i class="glyphicon glyphicon-check"></i></a>';
                $row[]  = $Mrslist->id.'#s4#'.$Mrslist->mrsdetailid;
                $row[]  = $Mrslist->mrsdetailid;
                 
            $data[] = $row;
            }
            if(trim($ss5)==$this->input->post('supplier')&&$Mrslist->prno==null&&$Mrslist->s5isawarded==1)
            {
                $get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s5item);
                $row[]  = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");  
                $total = floatval($Mrslist->s5qty) * floatval($Mrslist->s5amount);
                $detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
                $head = $this->mrs->get_by_id($detail->mrshead_id);
                $row[]  = $Mrslist->s5item;
                $row[]  = $head->delivery_location;
                $row[]  = $Mrslist->s5qty;
                $row[]  = $Mrslist->s5uom;
                $row[]  = $Mrslist->s5amount;
                $row[]  = $total;
                $row[] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s5'". ')"><i class="glyphicon glyphicon-check"></i></a>';
                $row[]  = $Mrslist->id.'#s5#'.$Mrslist->mrsdetailid;
                $row[]  = $Mrslist->mrsdetailid;
                 
            $data[] = $row;
            }
        }
        $output = array(
            "data" => $data,
            "sup" => $this->input->post('supplier'),
            "list"=>$list ,
            "project" => $this->input->post('project'),
        );
        //output to json format
        echo json_encode($output);
    }

    //company/project only
    public function get_suppliers3()
    {
        $list = $this->tblItemSupplier->search_by_supplier2($this->input->post('project'));
        $data = array();
        foreach ($list as $Mrslist)
        {
            $row    = array();
            //$ss1 = preg_replace('/\s*$^\s*/m', "\n", $Mrslist->s1name);
            //$ss2 = preg_replace('/\s*$^\s*/m', "\n", $Mrslist->s2name);
            //$ss3 = preg_replace('/\s*$^\s*/m', "\n", $Mrslist->s3name);
            //$ss4 = preg_replace('/\s*$^\s*/m', "\n", $Mrslist->s4name);
            //$ss5 = preg_replace('/\s*$^\s*/m', "\n", $Mrslist->s5name);
            /*if(trim($ss1)==$this->input->post('supplier')&&$Mrslist->prno==null&&$Mrslist->s1isawarded==1&&$this->input->post('project')==$Mrslist->project)
            {*/
                $get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->description);
                $row[]  = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");
                //$total = floatval($Mrslist->s1qty) * floatval($Mrslist->s1amount);
                $detail = $this->mrsdetails->get_by_id($Mrslist->id);
                $head = $this->mrs->get_by_id($detail->mrshead_id);
                //$row[]  = $Mrslist->s1item;
                $row[]  = $Mrslist->delivery_location;
                $row[]  = $Mrslist->delivery_location;
                $row[]  = $Mrslist->requested_qty;
                $row[]  =  $Mrslist->uom;
                $row[]  = '';//$total;
                $row[]  = '';// '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s1'". ')"><i class="glyphicon glyphicon-check"></i></a>';
                $row[]  = $Mrslist->id.'#s1#'.$Mrslist->id;
                $row[]  = $Mrslist->id;                 
                $data[] = $row;
            //}
            /*if(trim($ss2)==$this->input->post('supplier')&&$Mrslist->prno==null&&$Mrslist->s2isawarded==1&&$this->input->post('project')==$Mrslist->project)
            {
                $get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s2item);
                $row[]  = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");
                $total = floatval($Mrslist->s2qty) * floatval($Mrslist->s2amount);
                $detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
                $head = $this->mrs->get_by_id($detail->mrshead_id);
                $row[]  = $Mrslist->s2item;
                $row[]  = $head->delivery_location;
                $row[]  = $Mrslist->s2qty;
                $row[]  = $Mrslist->s2uom;
                $row[]  = $Mrslist->s2amount;
                $row[]  = $total;
                $row[] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s2'". ')"><i class="glyphicon glyphicon-check"></i></a>';
                $row[]  = $Mrslist->id.'#s2#'.$Mrslist->mrsdetailid;
                $row[]  = $Mrslist->mrsdetailid;
                 
            $data[] = $row;
            }
            if(trim($ss3)==$this->input->post('supplier')&&$Mrslist->prno==null&&$Mrslist->s3isawarded==1&&$this->input->post('project')==$Mrslist->project)
            {
                $get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s3item);
                $row[]  = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");
                $total = floatval($Mrslist->s3qty) * floatval($Mrslist->s3amount);
                $detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
                $head = $this->mrs->get_by_id($detail->mrshead_id);
                $row[]  = $Mrslist->s3item;
                $row[]  = $head->delivery_location;
                $row[]  = $Mrslist->s3qty;
                $row[]  = $Mrslist->s3uom;
                $row[]  = $Mrslist->s3amount;
                $row[]  = $total;
                $row[] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s3'". ')"><i class="glyphicon glyphicon-check"></i></a>';
                $row[]  = $Mrslist->id.'#s3#'.$Mrslist->mrsdetailid;
                $row[]  = $Mrslist->mrsdetailid;
                 
            $data[] = $row;
            }
            if(trim($ss4)==$this->input->post('supplier')&&$Mrslist->prno==null&&$Mrslist->s4isawarded==1&&$this->input->post('project')==$Mrslist->project)
            {
                $get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s4item);
                $row[]  = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");
                $total = floatval($Mrslist->s4qty) * floatval($Mrslist->s4amount);
                $detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
                $head = $this->mrs->get_by_id($detail->mrshead_id);
                $row[]  = $Mrslist->s4item;
                $row[]  = $head->delivery_location;
                $row[]  = $Mrslist->s4qty;
                $row[]  = $Mrslist->s4uom;
                $row[]  = $Mrslist->s4amount;
                $row[]  = $total;
                $row[] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s4'". ')"><i class="glyphicon glyphicon-check"></i></a>';
                $row[]  = $Mrslist->id.'#s4#'.$Mrslist->mrsdetailid;
                $row[]  = $Mrslist->mrsdetailid;
                 
            $data[] = $row;
            }
            if(trim($ss5)==$this->input->post('supplier')&&$Mrslist->prno==null&&$Mrslist->s5isawarded==1&&$this->input->post('project')==$Mrslist->project)
            {
                $get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s5item);
                $row[]  = ($get_item_detail!=null?$get_item_detail->inventorycode:"No Stockcode");  
                $total = floatval($Mrslist->s5qty) * floatval($Mrslist->s5amount);
                $detail = $this->mrsdetails->get_by_id($Mrslist->mrsdetailid);
                $head = $this->mrs->get_by_id($detail->mrshead_id);
                $row[]  = $Mrslist->s5item;
                $row[]  = $head->delivery_location;
                $row[]  = $Mrslist->s5qty;
                $row[]  = $Mrslist->s5uom;
                $row[]  = $Mrslist->s5amount;
                $row[]  = $total;
                $row[] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="select_item(' . "'" . $Mrslist->id . "','s5'". ')"><i class="glyphicon glyphicon-check"></i></a>';
                $row[]  = $Mrslist->id.'#s5#'.$Mrslist->mrsdetailid;
                $row[]  = $Mrslist->mrsdetailid;
                 
            $data[] = $row;
            }*/
        }
        $output = array(
            "data" => $data,
            "sup" => $this->input->post('supplier'),
            "list"=>$list ,
            "project" => $this->input->post('project'),
        );
        //output to json format
        echo json_encode($output);
    }

    public function ajax_edit($id)
    {
        $data = $this->tblItemSupplier->get_by_id($id);
        echo json_encode($data);
    }

    public function ajax_add(){
		$supplierData = $this->tblSuppliers->addSupplierPr();
		echo json_encode($supplierData);
	}
    public function ajax_add_old()
    {
        $currDate  = date("Y-m-d H:i:s");
        $session_data = $this->session->userdata('logged_in'); 
        $a = new DateTime('Apr 21, 2017');
        $timestamp = $a->getTimestamp(); // Unix timestamp
        $formatted_date = $a->format('Y-m-d'); // 2003-10-16
        $sup  = $this->tblSuppliers->get_by_name($this->input->post('supplier122'));
        $data = array(
            'supplier' => $this->input->post('supplier122'),
            'company' => $this->input->post('company'),
            'supplier_id' => $this->input->post('supplier_id'),
            //'delivery' => 'no delivery in masterfile',
            'term' => $sup->terms,//'no term in masterfile',
            //'address' => $sup->address,
            //'contact_person' => $sup->contact_person,
            'created_dt' => $currDate ,
            'created_by' => $session_data['id'],
            'pr_status' => 'PO For Approval' ,
        );        
        $insert = $this->pr_head->save($data);
        $prno = "PR".date("y-").str_pad($insert, 5, "0", STR_PAD_LEFT);
        $arr = $this->input->post('arr');
        $arrs = explode(",", $arr);
        foreach ($arrs as $key)
        {            
            $sp = explode("#", $key);
            $get_item = $this->tblItemSupplier->get_by_id($sp[0]);
            $get_mrs_b_detail = $this->mrsdetails->get_by_id($get_item->mrsdetailid);
            $get_mrs_h_detail = $this->mrs->get_by_id($get_mrs_b_detail->mrshead_id);        
            //$get_item_detail = $this->tblInventoryitems->search_item2($Mrslist->s3item);
            //print_r($get_mrs_b_detail); 
            $item;
            $price;
            $uom;
            $qty;
            $item_detail;
            if($sp[1]=='s1')
            {
                $item = $get_item->s1item;
                $price = $get_item->s1amount;
                $uom = $get_item->s1uom;
                $qty = $get_item->s1qty;   
                $item_detail=$this->tblInventoryitems->search_item2($get_item->s1item);
            }
            if($sp[1]=='s2')
            {
                $item = $get_item->s2item;
                $price = $get_item->s2amount;
                $uom = $get_item->s2uom;
                $qty = $get_item->s2qty; 
                $item_detail=$this->tblInventoryitems->search_item2($get_item->s2item);     
            }
            if($sp[1]=='s3')
            {
                $item = $get_item->s3item;
                $price = $get_item->s3amount;
                $uom = $get_item->s3uom;
                $qty = $get_item->s3qty;      
                $item_detail=$this->tblInventoryitems->search_item2($get_item->s3item);
            }
            if($sp[1]=='s4')
            {
                $item = $get_item->s4item;
                $price = $get_item->s4amount;
                $uom = $get_item->s4uom;
                $qty = $get_item->s4qty;    
                $item_detail=$this->tblInventoryitems->search_item2($get_item->s4item);  
            }
            if($sp[1]=='s5')   
            {
                $item = $get_item->s5item;
                $price = $get_item->s5amount;
                $uom = $get_item->s5uom;
                $qty = $get_item->s5qty;  
                $item_detail=$this->tblInventoryitems->search_item2($get_item->s5item);    
            }
            $data2 = array(
                'pr_id' => $insert,
                'mrsno' => $get_mrs_h_detail->mrsnumber,
                'rsno' => $get_mrs_h_detail->mrscontrolno,
                'code' => ($item_detail!=null?$item_detail->inventorycode:'No Stockcode'),
                'item' => $item,
                'price' => $price,
                'uom' => $uom,
                'qty' => $qty,
                'mrsbody_id' => $sp[2],
                'itemstatus' => 'PO For Approval',
                'pr_status' => '' ,
                'itempr' => $prno,
                'itemsupplier_id' => $sp[0],
            );
            $this->tblPr->save2($data2);

            $data4 = array(
                'itempr' => $prno,
                'itemStatus' => 'PO For Approval',
            );
            $update = $this->mrsdetails->update(array('id' => $get_item->mrsdetailid), $data4); 

            //update itemsupplier
            $data5 = array(
                'prno' => $prno,
                'status' => 'PO For Approval',
            );
            $this->tblItemSupplier->update(array('id' => $sp[0]), $data5);  

        }

        $data3 = array(
            'prno' => $prno,
        );
        
        $update = $this->pr_head->update(array('id' => $insert), $data3);
         // $email = $this->ajax_send_email($insert);
        /*$get_email_status;

        try {
               $email = $this->ajax_send_email($insert);
               //$get_email_status = true;         
        } catch (Exception $e) {
            //echo 'Caught exception: ',  $e->getMessage(), "\n";
            $get_email_status =  $e->getMessage();
        }*/

        echo json_encode(array(
            "status" => TRUE,
            "pr_head_id" => $arr,
            //"supplier" => $sup,
            "ss" => $this->input->post('supplier122'),
            "co" => $this->input->post('company'),
            'item' =>$item_detail,
            "id" => $insert,
           // "email" => $get_email_status,
        ));

    }
	
	public function ajax_send_email(){
		$mail = $this->tblSuppliers->sendEmailPendingPr();
		echo json_encode($mail);
	}
	
	public function test_email($id=null, $pr=null){
		$resultset = array();
		if($id && $pr){
			$data["id"] = $id;
			$data["pr_no"] = $pr;
			$mail = $this->tblSuppliers->sendEmailPendingPrTesting($data);
			$resultset["data"] = $mail;
			$resultset["response"] = true;
		}else{
			$resultset["response"] = false;	
		}
		
		echo json_encode($resultset);
	}
    
    function test_send_email(){
		$module = "mrs_pr_new_resend";
		$email_title = "test sending email";
		$content_title = "test content title";
		$content = "test content message";

		$overrideMailer = array();
		$overrideMailer["email_user"] = "mprocurement01@gmail.com";
        $overrideMailer["email_pass"] = "user#!234";
        
        $overrideMailer["send_to"] = array("june1987paul@gmail.com");
        $overrideMailer["send_cc"] = array("julie.tolosa516@gmail.com");
        $overrideMailer["send_bcc"] = array("jp01@gccph.com");

		/*** $tempConfig = array();
		$tempConfig["protocol"] = "smtp";
		$tempConfig["smtp_host"] = "smtp.googlemail.com";
		$tempConfig["smtp_port"] = 587;

		$overrideMailer["config"] = $tempConfig; ***/
		
		$sent = $this->core_layout->send_email($module, $email_title, $content_title, $content, $overrideMailer);
		if ($sent) {
			echo "sent";
		}
		else{
			echo "failed!";
			print($this->email->print_debugger());
		}
    }
    
    public function ajax_send_email_old($id)
    {       
        $getMrsDet = $this->pr_head->get_by_id($id); 
        $getMrsDetails = $this->tblPr->get_approved_pr($id);
        //$getMrsDetails = $this->mrsdetails->get_datatables_list_mrshead($id);
        $datas['mrshead'] = $this->mrs->get_by_id($id);
        $datas['pass_id'] = $id;
        $datas['item_Detail'] = $getMrsDetails;
        $datas['getMrsDet'] = $getMrsDet;
        $datas['item_Detail1'] = $this->load->model('Mrs_detail_m');
        $datas['item_Detail1'] = $this->load->model('Mrs_detail_m');
        $datas['id'] = $id;
        
        $prno = "PR".date("y-").str_pad($id, 5, "0", STR_PAD_LEFT);
        $data = array(
            'prno' => $prno,
        );        
        $this->pr_head->update(array('id' => $id), $data);

        $this->mrs->update(array('id' => $id), $data);

        $get_mrs_ids = $this->tblPr->get_by_pr_id($id);
        
        foreach ($get_mrs_ids as $key) {
            $data2 = array(
            'itempr' =>  $prno
            ); 
            //$this->mrsdetails->update(array('id' => $key->mrsbody_id), $data2);
            $this->mrs->update(array('mrsnumber' => $key->mrsno), $data);
        }

        $config = Array(
           'protocol' => 'smtp',
           'smtp_host' => 'ssl://smtp.googlemail.com',  
           'smtp_port' => 465, 
           'smtp_user' => 'procureaide@gmail.com',
           'smtp_pass' => 'user!234',
           'mailtype'  => 'html', 
           'charset'   => 'iso-8859-1',//'utf-8',//
            'wordwrap' => TRUE
        );   

        $this->load->library('email', $config);
        $this->email->set_newline("\r\n");
        $this->email->from("procureaide@gccph.com", "Procurement System");
        $this->email->to("julie.tolosa516@gmail.com");
        $this->email->cc('procureaide@gmail.com,qmsassistant@gccph.com,julie.tolosa516@gmail.com,');

        if($getMrsDet->company=="GCC"||$getMrsDet->company=="MT AGG"||$getMrsDet->company=="Money Mill"||$getMrsDet->company=="7 11"||$getMrsDet->company=="Bago Crusher")
        {
            //$this->email->cc('amsartorio@gccph.com,jclucasan@gccph.com,procureaide@gmail.com');
            //$this->email->cc('jc0cjp@gmail.com');
        }
        if($getMrsDet->company=="Crossscap"||$getMrsDet->company=="HWC"||$getMrsDet->company=="Wegaplas")
        {
            //$this->email->cc('ccdelapaz@gccph.com,jclucasan@gccph.com,procureaide@gmail.com');
            //$this->email->cc('jc0cjp@gmail.com');
        }
        if($getMrsDet->company=="Proxima"||$getMrsDet->company=="VOP"||$getMrsDet->company=="TCD"||$getMrsDet->company=="One Comm"||$getMrsDet->company=="Lizares"||$getMrsDet->company=="Lacatan"||$getMrsDet->company=="Claparols")
        {
            //$this->email->cc('proxfin@gccph.com,jclucasan@gccph.com,procureaide@gmail.com');
            //$this->email->cc('jc0cjp@gmail.com');
        }

        $message = '';

        $sup  = $this->tblSuppliers->get_by_id($getMrsDet->supplier);
        //$message.="<b>Supplier: </b>".$getMrsDet->supplier."<br>";//$sup->supplier_name."<br>";
        //$message.="<b>Address: </b>".$getMrsDet->address."<br>";
        //$message.="<b>Contact No: </b>".$getMrsDet->contact_person."<br>";
        //$message.="Delivery: ".$getMrsDet->delivery."<br>";
       // $message.="<b>Term: </b>".$getMrsDet->term."<br>";
        //$message.="<b>Request Date: </b>".$getMrsDet->req_date."<br>";
        //$message.="<b>Company: </b>".$getMrsDet->company."<br>";
       // $message.="<b>PR Status: </b>".($getMrsDet->pr_status=="PR For Approval"?"PR For Approval":$getMrsDet->pr_status)."<br>";

       
        $this->email->subject("PR No:".$prno);
        $message.=$this->input->post('content');
        $message.= $this->load->view('templates/pr3',$datas,TRUE);
        $this->email->message($message);

             $at = '';
                  $bt = '';
                 $g = $this->input->post('attachment');
            //print_r($g);
                // $new_att = (explode("*", $this->input->post('attachment')));
                    $x=0;
                            if($g!=null){
                            //    $x=1;
                                    foreach ($g as $key) {
                                      //  $cf = $this->clean($key);
                                    //  echo '<br>';
                                     // print($key[0]);
                                    //   $new_att = explode("*", $key);
                                       //print_r($new_att[0]);
                                     //  $att1 = str_replace(" ","",$key[0]);
                                     // print_r($key);
                                       $this->email->attach(base_url().'server/php/files/'.$key);
                                     // print_r($key);
                // $new_att = (explode("*", $this->input->post('attachment')));
                                       $this->email->attach(base_url().'server/php/files/download (1) - Copy.jpg');
                                       // $this->email->attach(base_url().'server/php/files/test.pdf');
                                    // $at = $this->email->attach(base_url().'server/php/files/download(18).jpg');
                                     // $this->email->attach(base_url().'server/php/files/download (19).jpg');
                                     // $this->email->attach(base_url().'server/php/files/test (10).pdf');
                            /*  foreach ($val as $keys ) {
                                //   $fet = trim($keys," ");
                                 //   echo $keys;
                                   // $bt = trim($keys," ");
                                $att2 =  $keys.'*';
                                $new_att2 = (explode("*", $att2));
                               // print_r($new_att2[0]);
                                  $at = $this->email->attach(base_url().'server/php/files/'.$new_att2[0]);
                              }*/
                              //$x++;
                        }
                            }
            //$this->email->attach(base_url().'server/php/files/borrowing(2).csv',base_url().'server/php/files/crosscap.csv');
           //include 'application/libraries/dompdf/src/Dompdf.php';
                //    $pdf = new Dompdf('letter','portrait');
                    // to test on windows xampp
                

           //$this->pdf->load_view('mypdf');
           // $pdf->load_view('templates/pr2',$datas,TRUE);
           // $pdf->render();

           // $pdf->stream("welcome.pdf");

        //Load the library
        /*$this->load->library('html2pdf');
        
        //Set folder to save PDF to
        $this->html2pdf->folder('./assets/pdfs/');
        
        //Set the filename to save/download as
        $this->html2pdf->filename('test.pdf');
        
        //Set the paper defaults
        $this->html2pdf->paper('a4', 'portrait');
        
        $data = array(
            'title' => 'PDF Created',
            'message' => 'Hello World!'
        );
        
        //Load html view
        $this->html2pdf->html($this->load->view('templates/pr2',$datas,TRUE));
        
        if($path = $this->html2pdf->create('download')) {
            //PDF was successfully saved or downloaded
            //echo 'PDF saved '.$path;

            
        }*/
            

            $aa= $this->email->send(); 

                
                echo json_encode(array(
                "status" => TRUE,
               // "new_at" => $new_at,
              //  "imageas" => $this->input->post('attachment'),
                "loc" =>base_url().'server/php/files/download(18).jpg',
             "at" =>$at
            ));
       
                    

                   
                       // $aa = $this->email->send();
                        /*if($aa == true)
                        {
                            throw new Exception(false);

                            return true;
                        }else{


                            return false;
                        }
                        //echo $aa;*/
                  
                



    }

    public function clean($string) {
       $string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.

       return preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.
    }


    public function ajax_send_email_pdf($id)
    {       
        $getMrsDet = $this->pr_head->get_by_id($id); 
        $getMrsDetails = $this->tblPr->get_approved_pr($id);
        //$getMrsDetails = $this->mrsdetails->get_datatables_list_mrshead($id);
        $datas['mrshead'] = $this->mrs->get_by_id($id);
        $datas['pass_id'] = $id;
        $datas['item_Detail'] = $getMrsDetails;
        $datas['getMrsDet'] = $getMrsDet;
        $datas['item_Detail1'] = $this->load->model('Mrs_detail_m');
        $datas['item_Detail1'] = $this->load->model('Mrs_detail_m');
        $datas['id'] = $id;
        
        $prno = "PR".date("y-").str_pad($id, 5, "0", STR_PAD_LEFT);
        $data = array(
            'prno' => $prno,
        );        
        $this->pr_head->update(array('id' => $id), $data);

        $this->mrs->update(array('id' => $id), $data);

        $get_mrs_ids = $this->tblPr->get_by_pr_id($id);
        
        foreach ($get_mrs_ids as $key) {
            $data2 = array(
            'itempr' =>  $prno
            ); 
            //$this->mrsdetails->update(array('id' => $key->mrsbody_id), $data2);
            $this->mrs->update(array('mrsnumber' => $key->mrsno), $data);
        }

        // original source code
    //     $config = Array(
    //        'protocol' => 'smtp',
    //        'smtp_host' => 'ssl://smtp.googlemail.com',  
    //        'smtp_port' => 465, 
    //        'smtp_user' => 'procureaide@gmail.com',
    //        'smtp_pass' => 'user!234',
    //        'mailtype'  => 'html', 
    //        'charset'   => 'utf-8',//'iso-8859-1'
    //     );   

    //     $this->load->library('email', $config);
    //     $this->email->set_newline("\r\n");
    //     $this->email->from("procureaide@gccph.com", "Procurement System");
    //     $this->email->to("julie.tolosa516@gmail.com");
    //     //$this->email->cc('julie.tolosa516@gmail.com');
    //     $this->email->cc('procureaide@gmail.com,julie.tolosa516@gmail.com,');

    //     if($getMrsDet->company=="GCC"||$getMrsDet->company=="MT AGG"||$getMrsDet->company=="Money Mill"||$getMrsDet->company=="7 11"||$getMrsDet->company=="Bago Crusher")
    //     {
    //         //$this->email->cc('amsartorio@gccph.com,jclucasan@gccph.com,procureaide@gmail.com');
    //         //$this->email->cc('jc0cjp@gmail.com');
    //     }
    //     if($getMrsDet->company=="Crossscap"||$getMrsDet->company=="HWC"||$getMrsDet->company=="Wegaplas")
    //     {
    //         //$this->email->cc('ccdelapaz@gccph.com,jclucasan@gccph.com,procureaide@gmail.com');
    //         //$this->email->cc('jc0cjp@gmail.com');
    //     }
    //     if($getMrsDet->company=="Proxima"||$getMrsDet->company=="VOP"||$getMrsDet->company=="TCD"||$getMrsDet->company=="One Comm"||$getMrsDet->company=="Lizares"||$getMrsDet->company=="Lacatan"||$getMrsDet->company=="Claparols")
    //     {
    //         //$this->email->cc('proxfin@gccph.com,jclucasan@gccph.com,procureaide@gmail.com');
    //         //$this->email->cc('jc0cjp@gmail.com');
    //     }

    //     $message = '';

    //     // $sup  = $this->tblSuppliers->get_by_id($getMrsDet->supplier);
    //      $message.="<b>Supplier: </b>".$getMrsDet->supplier."<br>";//$sup->supplier_name."<br>";
    //     // $message.="<b>Address: </b>".$getMrsDet->address."<br>";
    //     // $message.="<b>Contact No: </b>".$getMrsDet->contact_person."<br>";
    //     // //$message.="Delivery: ".$getMrsDet->delivery."<br>";
    //     // $message.="<b>Term: </b>".$getMrsDet->term."<br>";
    //      $message.="<b>Request Date: </b>".$getMrsDet->req_date."<br>";
    //     // $message.="<b>PR Status: </b>".$getMrsDet->pr_status."<br>";
    //     //$message.="<b>Company: </b>".$getMrsDet->company."<br>";

       
    //     // $this->email->subject("PR No:".$prno);
    //     // $message.=$this->input->post('content');
    //     // $message.= $this->load->view('templates/pr2',$datas,TRUE);
    //     // $this->email->message($message);

    //          /* $at = '';
    //               $bt = '';
    //              $g = $this->input->post('attachment');
    //                 $x=0;
    //                         if($g!=null){
    //                             $x=1;
    //                                 foreach ($g as $key=>$val) {
    //                           foreach ($val as $keys ) {
    //                                 $fet = trim($keys," ");
    //                                 $bt = trim($keys," ");
    //                              $at = $this->email->attach(base_url().'server/php/files/'.$fet);
    //                           }
    //                     }
    //                         }*/

    //        //include 'application/libraries/dompdf/src/Dompdf.php';
    //             //    $pdf = new Dompdf('letter','portrait');
    //                 // to test on windows xampp
                

    //        //$this->pdf->load_view('mypdf');
    //        // $pdf->load_view('templates/pr2',$datas,TRUE);
    //        // $pdf->render();

    //        // $pdf->stream("welcome.pdf");

    //     //Load the library
    //  //   $this->load->library('html2pdf');
        
    //     //Set folder to save PDF to
    //    // $this->html2pdf->folder('./assets/pdfs/');
        
    //     //Set the filename to save/download as
    //    // $this->html2pdf->filename('test.pdf');
        
    //     //Set the paper defaults
    //    // $this->html2pdf->paper('a4', 'portrait');

    //     include 'application/libraries/mpdf/mpdf.php';
    //     $mpdf = new mPDF();
    //     $mpdf->WriteHTML($this->load->view('templates/pr3',$datas,TRUE));
    //     $mpdf->Output($prno.'.pdf','D');
       
    //     /*$data = array(
    //         'title' => 'PDF Created',
    //         'message' => 'Hello World!'
    //     );
        
    //     $this->html2pdf->html($this->load->view('templates/pr3',$datas,TRUE));
        
    //     if($path = $this->html2pdf->create('download')) {
          
            
    //     }*/
    // original source code
            echo json_encode(array(
                "status" => TRUE,
            ));
       // $aa= $this->email->send();


    }
	
	public function pr_template_test($id){
		$resultset = array();
		
        $getMrsDet = $this->pr_head->get_by_id($id); 
        $getMrsDetails = $this->tblPr->resend_pr($id);
        
        if($getMrsDetails){
            $datas = array();
            $datas['mrshead'] = $this->mrs->get_by_id($id);
            $datas['pass_id'] = $id;
            $datas['item_Detail'] = $getMrsDetails;
            $datas['getMrsDet'] = $getMrsDet;
            $datas['item_Detail1'] = $this->load->model('Mrs_detail_m');
            $datas['item_Detail1'] = $this->load->model('Mrs_detail_m');
            $datas['id'] = $id;
			
            $this->load->view('templates/pr_template_updated', $datas);	
        }
	}
	
	public function resend_email($id){
		$resultset = array();
		
        $getMrsDet = $this->pr_head->get_by_id($id); 
        $getMrsDetails = $this->tblPr->resend_pr($id);
        
        if($getMrsDetails){
            // original source code
            // $datas = array();
            // $datas['mrshead'] = $this->mrs->get_by_id($id);
            // $datas['pass_id'] = $id;
            // $datas['item_Detail'] = $getMrsDetails;
            // $datas['getMrsDet'] = $getMrsDet;
            // $datas['item_Detail1'] = $this->load->model('Mrs_detail_m');
            // $datas['item_Detail1'] = $this->load->model('Mrs_detail_m');
            // $datas['id'] = $id;

            // $prno = "PR".date("y-").str_pad($id, 5, "0", STR_PAD_LEFT);
            // $data = array('prno'=>$prno);

            // $this->pr_head->update(array('id' => $id), $data);
            // $this->mrs->update(array('id' => $id), $data);

            // $get_mrs_ids = $this->tblPr->get_by_pr_id($id);

            // foreach ($get_mrs_ids as $key) {
            //     $data2 = array('itempr'=>$prno);
            //     $this->mrs->update(array('mrsnumber' => $key->mrsno), $data);
            // }

            // $sections = array();
			// $projectData = $this->tblSuppliers->getPurchaseRequestProjectSection($id);
			// if($projectData){
			// 	foreach ($projectData as $key => $value) {
			// 		if(isset($value->section) && $value->section){
			// 			$sections[] = strtoupper($value->section);
			// 		}
			// 	}
			// }

			// $hasSection = false;
            // if(in_array("DPWH", $sections) || in_array("ASPHALT PLANT", $sections) || in_array("CONCRETE BATCHING PLANT", $sections)){ $hasSection = true; }
            
            // $module = "mrs_pr_new_resend";
			
			// $email_title = "RE: Procurement System | {$prno}";
			// $content_title = "{$prno} for Approval";

            // $content = "";
            // $content.= $this->load->view('templates/pr_template_updated', $datas, TRUE);

            // $overrideMailer = array();
            // $overrideMailer["email_user"] = "procureaide@gmail.com";
            // $overrideMailer["email_pass"] = "user!234";

            // if(isset($getMrsDet->company) && strtoupper($getMrsDet->company) == "HWC" && $hasSection == true){
            //     $module = "mrs_pr_asphalt_dpwh_new_resend";
            //     /*** $overrideMailer["send_to"] = array("cmdumancas@gmail.com");
            //     $overrideMailer["send_cc"] = array("busysanalyst@gccph.com", "esa@gccph.com", "mbedang@gccph.com", "canvasser03@gccph.com");
            //     $overrideMailer["send_bcc"] = array("jp01@gccph.com", "qmsassistant@gccph.com");
            //     /*** $module = "mrs_pr_asphalt_dpwh_new_resend"; ***/
            //     /*** $overrideMailer["send_to"] = array("jp01@gccph.com");
            //     $overrideMailer["send_cc"] = array("jp03@gccph.com"); ***/
            // }

            // $sent_mail = $this->core_layout->send_email($module, $email_title, $content_title, $content, $overrideMailer);
            // if($sent_mail){
            //     $resultset["response"] = true;
            // }else{
            //     $resultset["response"] = false;
            // }
            // original source code

            // temp
            $resultset["response"] = true;
            // temp
        }else{
            $resultset["response"] = false;
        }
        
		
		echo json_encode($resultset);
    }
	
    public function resend_email_old121818($id){       
        $getMrsDet = $this->pr_head->get_by_id($id); 
        $getMrsDetails = $this->tblPr->resend_pr($id);
        $datas['mrshead'] = $this->mrs->get_by_id($id);
        $datas['pass_id'] = $id;
        $datas['item_Detail'] = $getMrsDetails;
        $datas['getMrsDet'] = $getMrsDet;
        $datas['item_Detail1'] = $this->load->model('Mrs_detail_m');
        $datas['item_Detail1'] = $this->load->model('Mrs_detail_m');
        $datas['id'] = $id;
        
        $prno = "PR".date("y-").str_pad($id, 5, "0", STR_PAD_LEFT);
        $data = array('prno'=>$prno);
		
        $this->pr_head->update(array('id' => $id), $data);
        $this->mrs->update(array('id' => $id), $data);
		
        $get_mrs_ids = $this->tblPr->get_by_pr_id($id);
        
        foreach ($get_mrs_ids as $key) {
            $data2 = array('itempr'=>$prno);
            $this->mrs->update(array('mrsnumber' => $key->mrsno), $data);
        }
		
        $config = Array(
           'protocol' => 'smtp',
           'smtp_host' => 'ssl://smtp.googlemail.com',  
           'smtp_port' => 465, 
           'smtp_user' => 'procureaide@gmail.com',
           'smtp_pass' => 'user!234',
           'mailtype'  => 'html', 
           'charset'   => 'utf-8',//'iso-8859-1'
        );   

        $this->load->library('email', $config);
        $this->email->set_newline("\r\n");
        $this->email->from("procureaide@gccph.com", "Procurement System");
		
		$this->email->to("cmdumangcas@gmail.com");
		$this->email->cc("busysanalyst@gccph.com, qmsassistant@gccph.com");
		/* $this->email->to("busysanalyst@gccph.com");
		$this->email->cc('jp01@gccph.com, julie.tolosa516@gmail.com, qmsassistant@gccph.com, jonalieemaquilan@gmail.com'); */
			
		/* $this->email->to("june1987paul@gmail.com");
		$this->email->cc('jp01@gccph.com'); */
		/* $this->email->to("0judy.mathew@g2xmail.top"); */
        /* $this->email->to("julie.tolosa516@gmail.com");
        $this->email->cc("qmsassistant@gccph.com,julie.tolosa516@gmail.com,procureaide@gmail.com"); */

        $message = '';

        $sup  = $this->tblSuppliers->get_by_id($getMrsDet->supplier);
		$this->email->subject("RE: PR No:".$prno);
		$message.=$this->input->post('content');
		$message.= $this->load->view('templates/pr_template_updated',$datas, TRUE);
		$this->email->message($message);
		$aa= $this->email->send();
		
		echo json_encode(array(
            "status" => TRUE,
        ));
    }

    public function print_pr($id)
    {       
        $datas['id'] = $id;
        $this->load->view('templates/header');
        //$this->load->view('templates/nav',$data);
        $this->load->view('print_pr',$datas);
        //$this->load->view('templates/footer');       
    }


    function mypdf(){
      //  include 'application/libraries/cezpdf/Cezpdf.php';
      //      $pdf = new Cezpdf('letter','portrait');

    $this->load->library('Cpdf');

    $this->pdf->load_view('mypdf');
    $this->pdf->render();

    $this->pdf->stream("welcome.pdf");
   }
   
   function test_pr3($id=null){
			$getMrsDet = $this->pr_head->get_by_id($id); 
			$getMrsDetails = $this->tblPr->get_approved_pr($id);
			
			$ndata = array();
			$ndata['id'] = $id;
			$ndata['pass_id'] = $id;
			$ndata['item_Detail'] = $getMrsDetails;
			$ndata['getMrsDet'] = $getMrsDet;
			$message = "";
			$message .= $this->load->view("templates/pr_template_updated", $ndata, true);
			echo $message;
   }
   
   function test(){
	   $supplier = "ANTONIO CO";
	   $project = "";
	   
	   $dd = $this->tblItemSupplier->search_by_supplier($supplier,$project);
	   if($dd){
		   echo "<pre>";
		   var_dump($dd);
	   }
   }

   function testnow(){
   	$this->load->view("templates/pr_template_updated");
   }

   function test_pr($id=null){
       $data = $this->tblSuppliers->getPurchaseRequestProjectSection($id);
       echo "<pre>";
       var_dump($data);
       echo "</pre>"; 
   }

   function test_template($id=null, $prno=null){
        if($id && $prno){
            $result = $this->tblSuppliers->getPrItems($id, $prno);
            echo json_encode($result);
        }
   }

   function check_item_if_po($id){
    $this->db->from('pr_body2');
    $this->db->where('mrsbody_id', $id);
    $query = $this->db->get();

    return $query->num_rows();
   }

   function testx($id = 10434){
        $this->db->select('pr_id');
        $this->db->from('pr_body2');
        $this->db->where('mrsbody_id', $id);
        $q = $this->db->get()->row();

        var_dump($q->pr_id);
   }
}