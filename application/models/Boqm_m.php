<?php
    defined('BASEPATH') OR exit('No direct script access allowed');

    class Boqm_m extends CI_Model {

        private $privilegeNames = array();
        private $sessionId = 0;

        public function __construct(){
            parent::__construct();
            $this->load->database();

            $session_data = $this->session->userdata('logged_in');
            if($session_data){
                $this->sessionId = $session_data["id"];
                $privileges = $session_data['privileges'];
                if($privileges){
                    foreach($privileges as $priv){ $this->privilegeNames[] = $priv->privilege_name; }
                }
            }
        }

        public function setNewBoqm(){
            $result = array();
            $post = $this->input->post();
            $userId = $this->core_layout->getUserId();
            $code = $this->getLastCode();

            if(isset($post['other_project'])){
                $other_project = $post['other_project'];
            }else{
                $other_project = null;
            }

            if(isset($post['other_section'])){
                $other_section = (is_array($post['other_section'])) ? serialize($post['other_section']) : $post['other_section'];
            }else{
                $other_section = null;
            }

            if(isset($post['other_location'])){
                $other_location = $post['other_location'];
            }else{
                $other_location = null;
            }
            
            $data = array(
                'boqmcode' => $code,
                'project_site' => $post['project_site'],
                'company' => $post['company'],
                'section' => $post['section'],
                // 'delivery_location' => $post['delivery_location'],
                'prepared_by' => $post['prepared_by'],
                'added_by' => $userId,
                'other_project' => $other_project,
                'other_section' => $other_section,
                'other_location' => $other_project,
            );
            
            $query = $this->db->insert('boqm', $data);
            if($query){
                $id = $this->db->insert_id();

                $_items = array();
                $items = $this->db->where('created_by', $userId)->get('boqm_item_temp')->result();
                
                foreach($items as $item){
                    $_temp = array(
                        'boqm_id' => $id,
                        'item_id' => $item->item_id,
                        'itemcode' => $item->itemcode,
                        'item' => $item->item,
                        'unit' => $item->unit,
                        'qty' => $item->qty,
                        'created_by' => $userId,
                    );

                    $_items[] = $_temp;
                }

                $_item = $this->db->insert_batch('boqm_item', $_items);
                if($_items){
                    $this->db->where('created_by', $userId);
                    $this->db->delete('boqm_item_temp');
                }

                $_users = array();
                $users = $this->db->where('created_by', $userId)->get('boqm_users_temp')->result();
                
                foreach($users as $user){
                    $_temp = array(
                        'boqm_id' => $id,
                        'user_id' => $user->user_id,
                        'created_by' => $userId,
                    );

                    $_users[] = $_temp;
                }

                $_user = $this->db->insert_batch('boqm_users', $_users);
                if($_user){
                    $this->db->where('created_by', $userId);
                    $this->db->delete('boqm_users_temp');
                }

                $result['state'] = true;
                $result['msg'] = 'Successfully Added BOQ / BOM';
            }else{
                $result['state'] = false;
                $result['msg'] = 'failed to add BOQ / BOM';
            }

            return $result;
        }

        function getModalRequest($id=null){
            $resultset = array();
            $url = ($id && $id !== 0)? site_url("boqm/add_requested_item"): site_url("boqm/temp_add_request_item");
            $html = $this->load->view("boqm/modals/add_request_item", array("form_url"=>$url, "id"=>$id), true);
    
            $resultset["response"] = true;
            $resultset["html"] = $html;
            return $resultset;
        }

        function getModalRequestUser($id=null){
            $resultset = array();
            $url = ($id && $id !== 0)? site_url("boqm/add_requested_user"): site_url("boqm/temp_add_request_user");
            $html = $this->load->view("boqm/modals/add_request_user", array("form_url"=>$url, "id"=>$id), true);
    
            $resultset["response"] = true;
            $resultset["html"] = $html;
            return $resultset;
        }

        function tempRequestItemListing(){
            $resultset = array();
            $post = $this->input->post();

            $order_val = array(array("column"=>"1", "dir"=>"desc"));
            $search = (isset($post["search"]['value']) && $post["search"]['value'])? $post["search"]['value']: false;
            $limit = (isset($post["length"]) && $post["length"])? $post["length"]: 10;
            $offset = (isset($post["start"]) && $post["start"])? $post["start"]: 0;
            $sortBy =  (isset($post["columns"]) && $post["columns"])? $post["columns"]: 1;
            $sortOrder = (isset($post["order"]) && $post["order"])? $post["order"]: $order_val;

            $rowData = $this->get_all_temp_items($limit, $offset, $sortBy, $sortOrder, $search);
            $rowCount = $this->get_all_temp_items_count($search);

            $resultset["recordsTotal"] = $rowCount;
            $resultset["recordsFiltered"] = $rowCount;
            $resultset["data"] = $rowData;

            return $resultset;
        }

        function get_all_temp_items($limit, $offset, $sortBy, $sortOrder, $search = null){
            $result = array();
            $filterFields = array('item', 'unit', 'qty');
            $employeeId = $this->core_layout->getUserId();

            $this->db->from('boqm_item_temp');

            if($search){
                foreach($filterFields as $key => $field){
                    if($key == 0){
                        $this->db->like($field, $search, "both");
                    }else{
                        $this->db->or_like($field, $search, "both");
                    }
                }
            }

            $this->db->where('created_by', $employeeId);

            if($limit != -1){
                $this->db->limit($limit, $offset);
            }
            $i = $sortOrder[0]['column'];
            $this->db->order_by($sortBy[$i]['data'], $sortOrder[0]['dir']);

            $query = $this->db->get();

            return $query->result();
        }

        function get_all_temp_items_count($search = null){
            $result = array();
            $filterFields = array('item', 'unit', 'qty');
            $employeeId = $this->core_layout->getUserId();

            $this->db->from('boqm_item_temp');
            $this->db->where('created_by', $employeeId);

            if($search){
                foreach($filterFields as $key => $field){
                    if($key == 0){
                        $this->db->like($field, $search, "both");
                    }else{
                        $this->db->or_like($field, $search, "both");
                    }
                }
            }
            $query = $this->db->get();
            
            return $query->num_rows();
        }

        function temp_add_item(){
            $result = array();
            $post = $this->input->post();
            $userId = $this->core_layout->getUserId();

            $data = array(
                'item_id' => $post['item_id'],
                'item' => $post['item_name'],
                'itemcode' => $post['itemcode'],
                'unit' => $post['unit'],
                'qty' => $post['qty'],
                'created_by' => $userId
            );

            $query = $this->db->insert('boqm_item_temp', $data);
            if($query){
                $result['state'] = true;
                $result['msg'] = 'Request Item added!';
            }else{
                $result['state'] = false;
                $result['msg'] = 'Failed to add requested item';
            }

            return $result;
        }

        function updateTempItem(){
            $result = array();
            $post = $this->input->post();
            
            $data = array(
                'itemcode' => $post['itemcode'],
                'item_id' => $post['item_id'],
                'item' => $post['item_name'],
                'unit' => $post['unit'],
                'qty' => $post['qty'],
            );

            $this->db->where("id", $post['id']);
            $query = $this->db->update('boqm_item_temp', $data);

            if($query){
                $result['state'] = true;
                $result['msg'] = 'Requested Item Succesfully Updated!';
            }else{
                $result['state'] = false;
                $result['msg'] = 'Failed to update requested item/';
            }

            return $result;
        }

        function tempItemRemoval($id, $isTemp){
            $resultset = array();

            if($id){
                $tempUrl = (isset($isTemp) && $isTemp == true)? site_url("boqm/remove_temp_request_item/{$id}"): site_url("boqm/remove_request_item/{$id}");
                $html = $this->load->view("boqm/modals/confirmation_content_item", array("data_id"=>$id, "form_url"=>$tempUrl), true);
                $resultset["response"] = true;
                $resultset["html"] = $html;
            }else{
                $resultset["response"] = false;
            }

            return $resultset;
        }

        function tempItemRemove($id){
            if($id){
                $result = array();
                $this->db->where('id', $id);
                $query = $this->db->delete('boqm_item_temp');

                if($query){
                    $result['state'] = true;
                    $result['msg'] = 'Successfully Removed Requested Item!';
                }else{
                    $result['state'] = false;
                    $result['msg'] = 'Failed to remove requested item.';
                }

                return $result;
            }
        }

        function temp_add_user(){
            $result = array();
            $post = $this->input->post();
            $userId = $this->core_layout->getUserId();

            $data = array(
                'user_id' => $post['user'],
                'name' => $post['user_name'],
                'created_by' => $userId
            );

            $query = $this->db->insert('boqm_users_temp', $data);
            if($query){
                $result['state'] = true;
                $result['msg'] = 'User Successfully added!';
            }else{
                $result['state'] = false;
                $result['msg'] = 'Failed to user';
            }

            return $result;
        }

        function tempUserRemoval($id, $isTemp){
            $resultset = array();

            if($id){
                $tempUrl = (isset($isTemp) && $isTemp == true)? site_url("boqm/remove_temp_request_user/{$id}"): site_url("boqm/remove_request_user/{$id}");
                $html = $this->load->view("boqm/modals/confirmation_content_user", array("data_id"=>$id, "form_url"=>$tempUrl), true);
                $resultset["response"] = true;
                $resultset["html"] = $html;
            }else{
                $resultset["response"] = false;
            }

            return $resultset;
        }

        function tempUserRemove($id){
            if($id){
                $result = array();
                $this->db->where('id', $id);
                $query = $this->db->delete('boqm_users_temp');

                if($query){
                    $result['state'] = true;
                    $result['msg'] = 'Successfully Removed User!';
                }else{
                    $result['state'] = false;
                    $result['msg'] = 'Failed to remove user.';
                }

                return $result;
            }
        }

        function tempRequestItemListing_v2(){
            $post = $this->input->post();
            $employeeId = $this->core_layout->getUserId();
            if($post){
                $orderx = (isset($post["order"]) && $post["order"])? $post["order"]: false;
                $columns = array("name", "id", "created_by");
                $dir = "DESC";
                $order = "id";
                if($orderx){
                    $dir = $orderx[0]["dir"];
                    $order = $columns[$orderx[0]["column"]];
                }
    
                $draw = (isset($post['draw']) && $post['draw'])? $post['draw']: 0;
                $start = (isset($post["start"]) && $post["start"])? $post["start"]: 0;
                $limit = (isset($post["length"]) && $post["length"])? $post["length"]: 0;
                $searchValue = (isset($post["search"]["value"]) && $post["search"]["value"])? $post["search"]["value"]: "";
                $dtTemp = $this->dt_model->dataTable();
                $dtTemp->setTable("boqm_users_temp");
                $dtTemp->setParameterFields($columns);
    
                $parameters = array();
    
                $totalData = $dtTemp->dtAllPostsCount();
                $totalFiltered = $totalData;
    
                if(empty($searchValue)){
                    $posts = $dtTemp->dtAllPosts($limit, $start, $order, $dir);
                }else {
                    $posts = $dtTemp->dtSearch($limit, $start, $searchValue, $order, $dir);
                    $totalFiltered = $dtTemp->dtPostSearchCount($searchValue);
                }
    
                $data = array();
                if(!empty($posts)){
                    foreach ($posts as $pst){
                        $nestedData['id'] = $pst->id;
                        $nestedData['name'] = $pst->name;
                        $nestedData['created_by'] = $pst->created_by;
                        $data[] = $nestedData;
                    }
                }
                $json_data = array(
                        "draw" => intval($draw),
                        "recordsTotal" => intval($totalData),
                        "recordsFiltered" => intval($totalFiltered),
                        "data"            => $data,
                        "user_id"=>$employeeId,
                        );
    
                return $json_data;
            }else{
                return array(
                    "draw"=>1,
                    "recordsTotal"=>0,
                    "recordsFiltered"=>0,
                    "data"=>array(),
                    "user_id"=>$employeeId,
                    );
            }
        }
        
        function resetTempRequestItem(){
            $employeeId = $this->core_layout->getUserId();
            if($employeeId){
                $removed = $this->db->delete('boqm_item_temp', array("created_by"=>$employeeId));
                if($removed){
                    return true;
                }else{
                    return false;
                }
            }else{
                return false;
            }
        }

        function resetTempRequestUser(){
            $employeeId = $this->core_layout->getUserId();
            if($employeeId){
                $removed = $this->db->delete('boqm_users_temp', array("created_by"=>$employeeId));
                if($removed){
                    return true;
                }else{
                    return false;
                }
            }else{
                return false;
            }
        }

        function tempRequestUserListing(){
            $resultset = array();
            $post = $this->input->post();

            $order_val = array(array("column"=>"1", "dir"=>"desc"));
            $search = (isset($post["search"]['value']) && $post["search"]['value'])? $post["search"]['value']: false;
            $limit = (isset($post["length"]) && $post["length"])? $post["length"]: 10;
            $offset = (isset($post["start"]) && $post["start"])? $post["start"]: 0;
            $sortBy =  (isset($post["columns"]) && $post["columns"])? $post["columns"]: 1;
            $sortOrder = (isset($post["order"]) && $post["order"])? $post["order"]: $order_val;

            $rowData = $this->get_all_temp_users($limit, $offset, $sortBy, $sortOrder, $search);
            $rowCount = $this->get_all_temp_users_count($search);

            $dtTemp = $this->dt_model->dataTable();

            $resultset["recordsTotal"] = $rowCount;
            $resultset["recordsFiltered"] = $rowCount;
            $resultset["data"] = $rowData;

            return $resultset;
        }

        function get_all_temp_users($limit, $offset, $sortBy, $sortOrder, $search = null){
            $result = array();
            $filterFields = array('name');
            $employeeId = $this->core_layout->getUserId();

            $this->db->from('boqm_users_temp');
            $this->db->where('created_by', $employeeId);

            if($search){
                foreach($filterFields as $key => $field){
                    if($key == 0){
                        $this->db->like($field, $search, "both");
                    }else{
                        $this->db->or_like($field, $search, "both");
                    }
                }
            }

            if($limit != -1){
                $this->db->limit($limit, $offset);
            }
            $i = $sortOrder[0]['column'];
            $this->db->order_by($sortBy[$i]['data'], $sortOrder[0]['dir']);

            $query = $this->db->get();

            return $query->result();
        }

        function get_all_temp_users_count($search = null){
            $result = array();
            $filterFields = array('name');
            $employeeId = $this->core_layout->getUserId();

            $this->db->from('boqm_users_temp');
            $this->db->where('created_by', $employeeId);

            if($search){
                foreach($filterFields as $key => $field){
                    if($key == 0){
                        $this->db->like($field, $search, "both");
                    }else{
                        $this->db->or_like($field, $search, "both");
                    }
                }
            }
            $query = $this->db->get();
            
            return $query->num_rows();
        }

        function get_users(){
            $arrData = array();
            $data = array();
            $get = $this->input->get();
    
            $this->db->select("id, lastname, firstname, middlename, suffix, department_id");
            $this->db->from("gccmaster.tblemployees");
            $this->db->where("employee_status", "Active");
            if(isset($get["term"]) && $get["term"]){
                $this->db->group_start();
                $this->db->like("lastname", $get["term"], "both");
                $this->db->or_like("firstname", $get["term"], "both");
                $this->db->or_like("middlename", $get["term"], "both");
                $this->db->or_like("suffix", $get["term"], "both");
                $this->db->group_end();
            }
            $this->db->order_by("firstname", "ASC");
            $this->db->order_by("middlename", "ASC");
            $this->db->order_by("lastname", "ASC");
            $this->db->order_by("suffix", "ASC");
            
            $query = $this->db->get();
            if($query->num_rows() > 0){
                $arrNames = array();
                foreach ($query->result() as $key => $value) {
                    $tempRs = (array) $value;
                    $fullname = $this->core_layout->getDisplayName($tempRs);
                    $tempFullname = (object) $fullname;
                    $employeeName = ($tempFullname->display_name_1)? $tempFullname->display_name_1: "No Assigned Name";

                    if(is_numeric($value->department_id)){
                        $_tempDp = $this->getDepartment($value->department_id);
                    }else{
                        $_tempDp = $value->department_id;
                    }
                    $row = array();
                    
                    if($this->getUserId($value->id)){
                        $userId = $this->getUserId($value->id);
                        $row["id"] = $userId->id;
                        $row["text"] = $employeeName.' | '.$_tempDp;
                        if(!in_array($employeeName, $arrNames)){
                            $data[] = $row;
                        }
                    }
                }
            }
    
            $arrData["results"] = $data;
            return $arrData;
        }

        function getDepartment($id){
            $this->db->select('description');
            $this->db->where('id', $id);
            $query = $this->db->get('gcchris.tbldepartments')->row();

            return $query->description;
        }

        function getUserId($id = null){
            if($id && $id != 0){
                $this->db->select('id');
                $this->db->from('gccmaster.tblusers');
                $this->db->where('emp_id', $id);
                $this->db->where('is_suspended', '0');
                $query = $this->db->get()->row();

                return $query;
            }
        }

        function getModalRequestTempUpdate($tempId = null){
            $resultset = array();
            if($tempId){
                $query = $this->db->get_where("boqm_item_temp", array("id"=>$tempId));
                if($query->num_rows() == 1){
                    $row = $query->row();
                    $tempHtml = $this->load->view("boqm/modals/update_temp_request_item", null, true);
                    $resultset["response"] = true;
                    $resultset["html"] = $tempHtml;
                    $resultset["data"] = $row;
                }else{
                    $resultset["response"] = false;
                }

            }else{
                $resultset["response"] = false;
            }

            return $resultset;
        }

        function getLastCode(){
            $code = 0000;
            $this->db->select('boqmcode');
            $this->db->from('boqm');
            $this->db->order_by('id', 'desc');
            $get = $this->db->get()->row();

            $data = '';
            if(isset($get) && $get->boqmcode != ''){
                $_code = explode('BOQM', $get->boqmcode);
                $data = 'BOQM'.str_pad($_code[1] + 1, 4, 0, STR_PAD_LEFT);
            }else{
                $data = 'BOQM0001';
            }
            return $data;
        }

        function get_all_items(){
            $userId = $this->core_layout->getUserId();

            $this->db->select("a.*, b.desc");
            $this->db->from('gccmrs.boqm a');
            $this->db->join('gccmrs.section b', 'b.id = a.section', 'LEFT');
            $this->db->join('gccmrs.boqm_users c', 'c.boqm_id = a.id', 'LEFT');
            $this->db->where('a.is_archived', 0);

            if(in_array("view_boqm_own_request", $this->privilegeNames) || in_array("view boqm own request", $this->privilegeNames)){
                $this->db->where("a.added_by", $this->sessionId);
                $this->db->or_where('c.user_id', $userId);
            }

            $this->db->order_by('a.id','asc');
            $this->db->group_by('a.id');
            $query = $this->db->get();
            return $query->result();
        }

        function archive_boqm(){
            $result = array();
            $post = $this->input->post();
            $userId = $this->core_layout->getUserId();
            $employeeId = $this->core_layout->getCurrentEmployeeId();

            $data = array(
                'is_archived' => 1,
                'archived_by' => $userId
            );

            $q = $this->db->get_where('boqm', array('id' => $post['id']));
			if($q->num_rows() == 1){
				$row = $q->row();
			}

            $this->db->where('id', $post['id']);
            $query = $this->db->update("boqm", $data);
            if($query){
                if(isset($row) && count($row) > 0){
                    $ndata = array();
                    $ndata["boqm_id"] = $post['id'];
                    $ndata["notification"] = "BOQ / BOM `{$row->project_site}` has been archived.";
                    $ndata["employee_id"] = $userId;
                    $ndata["type"] = 'update';
                    $this->db->insert('boqm_log', $ndata);
                }

                $result['state'] = true;
                $result['msg'] = 'BOQ / BOQM Successfully Archived!';
            }else{
                $result['state'] = false;
                $result['msg'] = 'BOQ / BOQM failed to archive!';
            }

            return $result;

        }

        function requestItemListing($id){
            $resultset = array();
            $post = $this->input->post();

            $order_val = array(array("column"=>"1", "dir"=>"desc"));
            $search = (isset($post["search"]['value']) && $post["search"]['value'])? $post["search"]['value']: false;
            $limit = (isset($post["length"]) && $post["length"])? $post["length"]: 10;
            $offset = (isset($post["start"]) && $post["start"])? $post["start"]: 0;
            $sortBy =  (isset($post["columns"]) && $post["columns"])? $post["columns"]: 1;
            $sortOrder = (isset($post["order"]) && $post["order"])? $post["order"]: $order_val;

            $rowData = $this->get_all_dt_items($limit, $offset, $sortBy, $sortOrder, $search, $id);
            $rowCount = $this->get_all_dt_items_count($search, $id);

            $resultset["recordsTotal"] = $rowCount;
            $resultset["recordsFiltered"] = $rowCount;
            $resultset["data"] = $rowData;

            return $resultset;
        }

        function get_all_dt_items($limit, $offset, $sortBy, $sortOrder, $search = null, $id){
            $result = array();
            $arrData = array();
            $filterFields = array('item', 'unit', 'qty');

            $this->db->select('a.*, FORMAT(a.qty, 0) as qty, IFNULL(FORMAT(SUM(c.requested_qty), 0), 0) as purchased_qty');
            $this->db->from('boqm_item a');
            $this->db->join('mrshead b', 'b.boqm_id = a.boqm_id', 'left');
            $this->db->join('mrsdetails c', "c.mrshead_id = b.id AND c.itemStatus = 'Done PO' AND c.item_id = a.item_id", 'left');
            $this->db->where('a.is_archived', 0);

            if($search){
                foreach($filterFields as $key => $field){
                    if($key == 0){
                        $this->db->like($field, $search, "both");
                    }else{
                        $this->db->or_like($field, $search, "both");
                    }
                }
            }

            if($limit != -1){
                $this->db->limit($limit, $offset);
            }
            $i = $sortOrder[0]['column'];
            $this->db->order_by($sortBy[$i]['data'], $sortOrder[0]['dir']);

            $this->db->where("a.boqm_id", $id);
            $this->db->group_by('a.item_id');
            $query = $this->db->get();

            if($query->num_rows() > 0){
                foreach($query->result() as $key => $rs){
                    $rs->rsq_item = $this->getRequestItem($rs->boqm_id, $rs->item_id);
                    $rs->rsq_slip = $this->getRequestSlip($rs->boqm_id, $rs->item_id);
                    $arrData[$key] = $rs;
                }

                foreach ($arrData as $k => $v) {
                    $result[] = $v;
                }
            }

            return $result;
        }

        function get_all_dt_items_count($search = null, $id){
            $result = array();
            $filterFields = array('item', 'unit', 'qty');

            $this->db->select('a.*, FORMAT(a.qty, 0) as qty, IFNULL(FORMAT(SUM(c.requested_qty), 0), 0) as purchased_qty');
            $this->db->from('boqm_item a');
            $this->db->join('mrshead b', 'b.boqm_id = a.boqm_id', 'left');
            $this->db->join('mrsdetails c', "c.mrshead_id = b.id AND c.itemStatus = 'Done PO' AND c.item_id = a.item_id", 'left');
            $this->db->where('a.is_archived', 0);

            if($search){
                foreach($filterFields as $key => $field){
                    if($key == 0){
                        $this->db->like($field, $search, "both");
                    }else{
                        $this->db->or_like($field, $search, "both");
                    }
                }
            }
            $this->db->where("a.boqm_id", $id);
            $this->db->group_by('a.item_id');
            $query = $this->db->get();
            
            return $query->num_rows();
        }

        function requestUserListing($id){
            $resultset = array();
            $post = $this->input->post();

            $order_val = array(array("column"=>"1", "dir"=>"desc"));
            $search = (isset($post["search"]['value']) && $post["search"]['value'])? $post["search"]['value']: false;
            $limit = (isset($post["length"]) && $post["length"])? $post["length"]: 10;
            $offset = (isset($post["start"]) && $post["start"])? $post["start"]: 0;
            $sortBy =  (isset($post["columns"]) && $post["columns"])? $post["columns"]: 1;
            $sortOrder = (isset($post["order"]) && $post["order"])? $post["order"]: $order_val;

            $rowData = $this->get_all_dt_users($limit, $offset, $sortBy, $sortOrder, $search, $id);
            $rowCount = $this->get_all_dt_users_count($search, $id);

            $resultset["recordsTotal"] = $rowCount;
            $resultset["recordsFiltered"] = $rowCount;
            $resultset["data"] = $rowData;

            return $resultset;
        }

        function get_all_dt_users($limit, $offset, $sortBy, $sortOrder, $search = null, $id){
            $data = array();
            $arrData = array();

            $filterFields = array('firstname', 'middlename', 'suffix', 'lastname');
            
            $select = 'a.id as requested, b.id, c.firstname, c.middlename, c.lastname, c.suffix, CONCAT(c.firstname, " ", c.lastname) as name';

            $this->db->select($select);
            $this->db->from('gccmrs.boqm_users a');
            $this->db->join('gccmaster.tblusers b', 'b.id = a.user_id');
            $this->db->join('gccmaster.tblemployees c', 'c.id = b.emp_id');
            $this->db->where('a.boqm_id', $id);
            $this->db->where('a.is_archived', 0);
            
            if($limit != -1){
                $this->db->limit($limit, $offset);
            }

            if($search){
                foreach($filterFields as $key => $field){
                    if($key == 0){
                        $this->db->like($field, $search, "both");
                    }else{
                        $this->db->or_like($field, $search, "both");
                    }
                }
            }
            
            $i = $sortOrder[0]['column'];
            $this->db->order_by($sortBy[$i]['data'], $sortOrder[0]['dir']);
            $this->db->group_by('b.id');
            $query = $this->db->get();

            $arrNames = array();
            foreach($query->result() as $key => $value){
                $tempRs = (array) $value;
                $fullname = $this->core_layout->getDisplayName($tempRs);
                $tempFullname = (object) $fullname;
                $employeeName = ($tempFullname->display_name_1)? $tempFullname->display_name_1: "No Assigned Name";

                $row = array();
                $row['id'] = $value->requested;
                $row["name"] = $employeeName;
                if(!in_array($employeeName, $arrNames)){
                    $data[] = $row;
                }
            }

            return $data;
        }

        function get_all_dt_users_count($search = null, $id){
            $data = array();
            $arrData = array();

            $filterFields = array('firstname', 'middlename', 'suffix', 'lastname');
            
            $select = 'b.id, c.firstname, c.middlename, c.lastname, c.suffix, CONCAT(c.firstname, " ", c.lastname) as name';

            $this->db->select($select);
            $this->db->from('gccmrs.boqm_users a');
            $this->db->join('gccmaster.tblusers b', 'b.id = a.user_id');
            $this->db->join('gccmaster.tblemployees c', 'c.id = b.emp_id');
            $this->db->where('a.boqm_id', $id);
            $this->db->where('a.is_archived', 0);
            
            if($search){
                foreach($filterFields as $key => $field){
                    if($key == 0){
                        $this->db->like($field, $search, "both");
                    }else{
                        $this->db->or_like($field, $search, "both");
                    }
                }
            }
            $this->db->group_by('b.id');
            $query = $this->db->get();
            return $query->num_rows();
        }

        function getBoqm($id){
            $select = "a.*, a.id as boqm_id, b.code, c.id, c.desc, d.location, e.firstname, e.middlename, e.lastname, e.suffix";
            $this->db->select($select);
            $this->db->from('boqm as a');
            $this->db->join('gccmrs.project as b', 'b.code = a.company', 'LEFT');
            $this->db->join('gccmrs.section as c', 'c.id = a.section', 'LEFT');
            $this->db->join('gccmrs.delivery_location as d', 'd.location = a.delivery_location', 'LEFT');
            $this->db->join('gccmaster.tblemployees as e', 'e.id = a.prepared_by', 'LEFT');
            $this->db->where('a.id', $id);
            $query = $this->db->get();

            foreach($query->result() as $rs){
                $emp = array(
                    'firstname' => $rs->firstname,
                    'middlename' => $rs->middlename,
                    'lastname' => $rs->lastname,
                    'suffix' => $rs->suffix,
                );
                $fullname = $this->core_layout->getDisplayName($emp);
                $tempFullname = (object) $fullname;
                $employeeName = ($tempFullname->display_name_1)? $tempFullname->display_name_1: "No Assigned Name";
                $rs->boqm_id = $rs->boqm_id;
                $rs->employeeName = $employeeName;
                $rs->other_section = @unserialize($rs->other_section) ? $this->getSection(@unserialize($rs->other_section)) : $rs->other_section;
            }

            return $query->result();
        }

        function archiveRequestedItem($id){
            $result = array();
            $post = $this->input->post();
            $userId = $this->core_layout->getUserId();
            $employeeId = $this->core_layout->getCurrentEmployeeId();

            $data = array(
                'reason' => $post['reason'],
                'is_archived' => 1,
                'archived_by' => $userId
            );

            $q = $this->db->get_where('boqm_item', array('id' => $id));
			if($q->num_rows() == 1){
				$row = $q->row();
			}

            $this->db->where('id', $id);
            $query = $this->db->update('boqm_item', $data);

            if($query){
                if(isset($row) && count($row) > 0){
                    $ndata = array();
                    $ndata['boqm_id'] = $row->boqm_id;
                    $ndata['notification'] = "Requested Item `{$row->item}` has been archived.";
                    $ndata['current_qty'] = $row->qty;
                    $ndata['unit'] = $row->unit;
                    $ndata['remarks'] = $post['reason'];
                    $ndata['employee_id'] = $userId;
                    $ndata['type'] = 'archive';
                    $this->db->insert('boqm_log', $ndata);
                }

                $result['state'] = true;
                $result['msg'] = 'Requested item Successfully archived!';
            }else{
                $result['state'] = false;
                $result['msg'] = 'failed to archive requested item';
            }

            return $result;
        }

        function archiveRequestedUser($id){
            $result = array();
            $post = $this->input->post();
            $userId = $this->core_layout->getUserId();
            $employeeId = $this->core_layout->getCurrentEmployeeId();

            $data = array(
                'reason' => $post['reason'],
                'is_archived' => 1,
                'archived_by' => $userId
            );

            $q = $this->db->get_where('boqm_users', array('id' => $id));
			if($q->num_rows() == 1){
				$row = $q->row();
			}

            $this->db->where('id', $id);
            $query = $this->db->update('boqm_users', $data);

            if($query){
                if(isset($row) && count($row) > 0){
                    $ndata = array();
                    $empName = (object) $this->getUserEmpName($row->user_id);
                    $ndata['boqm_id'] = $row->boqm_id;
                    $ndata['notification'] = "Requested User `{$empName->name}` has been archived.";
                    $ndata['user_id'] = $id;
                    $ndata['remarks'] = $post['reason'];
                    $ndata['employee_id'] = $userId;
                    $ndata['type'] = 'archive';
                    $this->db->insert('boqm_log', $ndata);
                }

                $result['state'] = true;
                $result['msg'] = 'Requested user Successfully archived!';
            }else{
                $result['state'] = false;
                $result['msg'] = 'failed to archive requested user';
            }

            return $result;
        }

        function checkRequestedUser(){
            $result = array();
            $get = $this->input->get();

            $this->db->where("boqm_id", $get['id']);
            $this->db->where("user_id", $get['user_id']);
            $query = $this->db->from('boqm_users')->get();

            if($query->num_rows() > 0){
                $result['state'] = true;
            }else{
                $result['state'] = false;
            }

            return $result;
        }

        function checkRequestedItem(){
            $result = array();
            $get = $this->input->get();

            $this->db->where("boqm_id", $get['id']);
            $this->db->where("itemcode", $get['itemCode']);
            $query = $this->db->from('boqm_item')->get();

            if($query->num_rows() > 0){
                $result['state'] = true;
            }else{
                $result['state'] = false;
            }

            return $result;
        }

        function addRequestedUser(){
            $result = array();
            $post = $this->input->post();

            $userId = $this->core_layout->getUserId();

            $data = array(
                'boqm_id' => $post['boqm_id'],
                'user_id' => $post['user'],
                'created_by' => $userId
            );

            $query = $this->db->insert('boqm_users', $data);

            if($query){
                $result['state'] = true;
                $result['msg'] = 'Requested User Successfully Added!';
            }else{
                $result['state'] = false;
                $result['msg'] = 'Failed to add requested user';
            }

            return $result;
        }

        function addRequestedItem(){
            $result = array();
            $post = $this->input->post();
            $userId = $this->core_layout->getUserId();

            $data = array(
                'boqm_id' => $post['boqm_id'],
                'itemcode' => $post['itemcode'],
                'item_id' => $post['item_id'],
                'item' => $post['item_name'],
                'unit' => $post['unit'],
                'qty' => $post['qty'],
                'created_by' => $userId,
            );

            $query = $this->db->insert('boqm_item', $data);
            
            if($query){
                $result['state'] = true;
                $result['msg'] = 'Requested item Successfully Added!';
            }else{
                $result['state'] = false;
                $result['msg'] = 'Failed to add requested item';
            }

            return $result;
        }

        function updateBoqm($id){
            $result = array();
            $post = $this->input->post();
            $userId = $this->core_layout->getUserId();
            $employeeId = $this->core_layout->getCurrentEmployeeId();
            $date = date('Y-m-d H:i:s');

            if(isset($post['other_project'])){
                $other_project = $post['other_project'];
            }else{
                $other_project = null;
            }

            if(isset($post['other_section'])){
                $other_section = (is_array($post['other_section'])) ? serialize($post['other_section']) : $post['other_section'];
            }else{
                $other_section = null;
            }

            if(isset($post['other_location'])){
                $other_location = $post['other_location'];
            }else{
                $other_location = null;
            }
            
            $data = array(
                'project_site' => $post['project_site'],
                'company' => $post['company'],
                'section' => $post['section'],
                'delivery_location' => $post['delivery_location'],
                'updated_by' => $userId,
                'updated_at' => $date,
                'other_project' => $other_project,
                'other_section' => $other_section,
                'other_location' => $other_location,
            );
            
            $this->db->where('id', $id);
            $query = $this->db->update('boqm', $data);
            $affectedRows = $this->db->affected_rows();

            if($query && $affectedRows == 1){
                $ndata = array();
                $ndata["boqm_id"] = $id;
                $ndata["notification"] = "BOQ / BOM has been updated.";
                $ndata["employee_id"] = $userId;
                $ndata["type"] = 'update';
                $this->db->insert('boqm_log', $ndata);

                $result['state'] = true;
                $result['msg'] = 'BOQ / BOM Successfully Updated!';
            }else{
                $result['state'] = false;
                $result['msg'] = 'Failed to update BOQ / BOM';
            }

            return $result;
        }

        function getModalRequestItemUpdate($tempId = null){
            $resultset = array();
            if($tempId){
                $query = $this->db->get_where("boqm_item", array("id"=>$tempId));
                if($query->num_rows() == 1){
                    $row = $query->row();
                    $tempHtml = $this->load->view("boqm/modals/update_request_item", null, true);
                    $resultset["response"] = true;
                    $resultset["html"] = $tempHtml;
                    $resultset["data"] = $row;
                }else{
                    $resultset["response"] = false;
                }

            }else{
                $resultset["response"] = false;
            }

            return $resultset;
        }

        function updateRequestItem(){
            $result = array();
            $post = $this->input->post();
            $employeeId = $this->core_layout->getCurrentEmployeeId();
            $userId = $this->core_layout->getUserId();
            
            $data = array(
                'itemcode' => $post['itemcode'],
                'item_id' => $post['item_id'],
                'item' => $post['item_name'],
                'unit' => $post['unit'],
                'qty' => $post['qty'],
            );

            $q = $this->db->get_where('boqm_item', array('id' => $post['id']));
			if($q->num_rows() == 1){
				$row = $q->row();
			}

            $this->db->where("id", $post['id']);
            $query = $this->db->update('boqm_item', $data);
            $affectedRows = $this->db->affected_rows();

            if($query && $affectedRows == 1){
                if(isset($row) && count($row) > 0){
                    $ndata = array();
                    $ndata['boqm_id'] = $row->boqm_id;
                    $ndata['notification'] = "Requested Item `{$row->item}` has been updated.";
                    $ndata['current_qty'] = $row->qty;
                    $ndata['updated_qty'] = $post['qty'];
                    $ndata['unit'] = $row->unit;
                    $ndata['employee_id'] = $userId;
                    $ndata['type'] = 'update';
                    $this->db->insert('boqm_log', $ndata);
                }

                $result['state'] = true;
                $result['msg'] = 'Requested Item Succesfully Updated!';
            }else{
                $result['state'] = false;
                $result['msg'] = 'Failed to update requested item/';
            }

            return $result;
        }

        function getSelect2Boqm(){
            $result = array();
            $arrData = array();
            $data = array();
            $get = $this->input->get();

            $filterFields = array('a.boqmcode', 'a.project_site');
            $select = "a.id, CONCAT(a.boqmcode, ' | ', a.project_site) as text, a.company, a.section, a.delivery_location, b.desc as company_desc, b.code, c.desc as section_desc, other_project, other_section, other_location";

            $this->db->select($select);
            $this->db->join('project b', 'b.code = a.company', 'LEFT');
            $this->db->join('section c', 'c.id = a.section', 'LEFT');
            $this->db->join('delivery_location d', 'd.location = a.delivery_location', 'LEFT');
            $this->db->where("is_archived", 0);

            if(isset($get['q']) && $get){
                foreach($filterFields as $key => $field){
                    if($key == 0){
                        $this->db->like($field, $get['q'], "both");
                    }else{
                        $this->db->or_like($field, $get['q'], "both");
                    }
                }
            }

            $this->db->order_by('boqmcode', 'asc');
            $query = $this->db->get('boqm a');

            $row = array();
            if($query->num_rows() > 0){
                foreach($query->result() as $key => $rs){
                    $rs->id = $rs->id;
                    $rs->text = $rs->text;
                    $rs->other_section = @unserialize($rs->other_section) ? $this->getSection(@unserialize($rs->other_section)) : $rs->other_section;
    
                    $arrData[$key] = $rs;
                }
                foreach ($arrData as $k => $v) {
                    $row[] = $v;
                }
            }

            $result['results'] = $row;
            return $result;
        }

        function getSelect2BoqmItem($id){
            $result = array();
            
            $get = $this->input->get();

            $searchFilter = 'itemcode, item';
            $select = 'MAX(b.item_id) as max_id, a.item as id, a.unit, 
                        CONCAT(a.itemcode, " | ", a.item) as text, a.itemcode, a.item_id, a.qty, FORMAT(a.qty, 0) as max_qty,
                        IFNULL(a.qty - SUM(b.requested_qty), a.qty) as balance_qty, IFNULL(FORMAT(SUM(b.requested_qty),0), 0) as purchased_qty, b.itemStatus';

            $this->db->select($select);
            $this->db->where('a.boqm_id', $id);
            $this->db->group_by('a.item_id');
            // $this->db->where("b.itemStatus", 'DONE PO');

            if(isset($get['term']) && $get['term'] != ''){
                $this->db->like($searchFilter, $get['term'], 'both');
            }
            
            $this->db->from('boqm_item a');
            $this->db->join('mrshead c', 'c.boqm_id = a.boqm_id', 'LEFT');
            $this->db->join('mrsdetails b', "b.mrshead_id = c.id AND b.itemStatus = 'Done PO' AND b.item_id = a.item_id", 'LEFT');
            $query = $this->db->get();
            
            $result['results'] = $query->result();
            return $result;
        }

        function getSection($arr){
            $select = 'id, desc';
            $this->db->select($select);
            $this->db->where_in('id', $arr);
            $this->db->from('section');
            $query = $this->db->get();

            return $query->result();
        }

        function getBoqmLogs($id){
            $resultSet = array();
            if($id){
                $tempDate = date('Y-m-d', strtotime('-7 days last sunday'));
			    $this->db->order_by("created_at", "DESC");
                $query = $this->db->get_where("boqm_log", array("boqm_id"=>$id, "created_at >="=>$tempDate));
                if($query->num_rows() > 0){
                    $tempRs = array();
                    foreach($query->result() as $kk => $vv){
                        // $vv->logged_time = $this->core_layout->getTimeAgo($vv->created_at);
                        $vv->logged_time = date('M d, Y h:i A', strtotime($vv->created_at));
                        $tempRs[$kk] = $vv;
                    }
                    $resultSet["response"] = true;
                    $resultSet["count"] = $query->num_rows();
                    $resultSet["rows"] = $tempRs;
                }else{
                    $resultSet["response"] = false;
                }
            }else{
                $resultSet["response"] = false;
            }

            return $resultSet;
        }

        function getUserEmpName($id){
            $data = array();
            $arrNames = array();
            $tableEmployees = "gccmaster.tblemployees a";
			$tableUsers = "gccmaster.tblusers b";

			$this->db->select("a.lastname, a.firstname, a.middlename, a.suffix");
			$this->db->from($tableEmployees);
			$this->db->join($tableUsers, "b.emp_id = a.id", "left");
			$this->db->where("b.id", $id);
            $query = $this->db->get();
            if ($query->num_rows() == 1) {
                
                foreach($query->result() as $key => $value){
                    $tempRs = (array) $value;
                    $fullname = $this->core_layout->getDisplayName($tempRs);
                    $tempFullname = (object) $fullname;
                    $employeeName = ($tempFullname->display_name_1)? $tempFullname->display_name_1: "No Assigned Name";
    
                    $row = array();
                    $row["name"] = $employeeName;
                    if(!in_array($employeeName, $arrNames)){
                        $data[] = $row;
                    }
                }
                return $data[0];
			} else {
				return false;
			}
        }

        function getRequestItem($id, $item){
            $sqlSelect = "b.served_qty, b.rr, h.cancelled_reason, b.date_needed, b.description, b.update_po_dt, IF(b.edited_qty = 0, b.requested_qty, b.edited_qty) as requested_qty, b.uom, b.itemStatus as status, ";
            $sqlSelect .= "b.itempr, b.itempo, b.category, b.id as body_id, CONCAT(prep1.lastname, ', ',prep1.firstname, ' ', prep1.middlename) AS created_by, ";
            $sqlSelect .= "x.desc as project_desc, h.domain_code, h.pono, i.prno, h.mrsnumber, ";
            $sqlSelect .= "CONCAT(prep0.lastname, ', ',prep0.firstname, ' ', prep0.middlename) AS prepared_by, h.id, h.date_requested, ";
            $sqlSelect .= "h.mrscontrolno, h.date_needed as requested_date, i.s1amount, i.s2amount, i.s3amount, i.s4amount, i.s5amount, ";
            $sqlSelect .= "i.s1name, i.s2name, i.s3name, i.s4name, i.s5name, ";
            $sqlSelect .= "i.s1isawarded, i.s2isawarded, i.s3isawarded, i.s4isawarded, i.s5isawarded, ";
            $sqlSelect .= "IFNULL(IF(h.section = 'other section', IFNULL(h.section, h.other_section), IF(h.section > 0, s.desc, h.section)), h.section) as section";$this->db->select($sqlSelect);

            $this->db->from('mrsdetails b');
            $this->db->join('mrshead h', 'b.mrshead_id = h.id', "LEFT");
            $this->db->join('itemsupplier i', 'b.id = i.mrsdetailid', "LEFT");
            $this->db->join('project x', 'x.code = h.project', "LEFT");
            $this->db->join('gccmaster.tblemployees prep0', 'prep0.id = h.prepared_by', "LEFT");
            $this->db->join('gccmaster.tblusers user1', 'user1.id = h.created_by', "LEFT");
            $this->db->join('gccmaster.tblemployees prep1', 'prep1.id = user1.emp_id', "LEFT");
            $this->db->join('section s', 's.id = h.section', "LEFT");
            $this->db->join('boqm boqm', 'boqm.id = h.boqm_id', "LEFT");
            $this->db->join('boqm_users bs', 'bs.boqm_id = boqm.id', "LEFT");

            $this->db->where('h.boqm_id', $id);
            $this->db->where('b.item_id', $item);
            $this->db->order_by('h.created_dt', 'desc');
            $query = $this->db->get();

            if($query->num_rows() > 0){ return $query->result(); }
		    else{ return array(); }
        }

        function getRequestSlip($id, $item){
            $arrdata = array();
            $result = array();
            $this->db->select('a.id, a.mrsnumber, a.mrscontrolno, DATE_FORMAT(a.date_requested, "%m/%d/%Y") as date_requested, a.project, a.purpose, a.status, a.section');
            $this->db->from('mrshead a');
            $this->db->join('gccmrs.mrsdetails b', "b.mrshead_id = a.id");

            $this->db->where('a.boqm_id', $id);
            $this->db->where('b.item_id', $item);
            $this->db->order_by('a.created_dt', 'desc');
            $query = $this->db->get();

            if($query->num_rows() > 0){
                foreach($query->result() as $key => $rs){

                    if(is_numeric($rs->section) && intval($rs->section) > 0){
                        $qSection = $this->db->get_where("section", array("id"=>$rs->section));
                        if($qSection->num_rows() == 1){
                            $tempSection = $qSection->row()->desc;
                        }else{
                            $tempSection = "";
                        }
                    }else{
                        $tempSection = "";
                    }

                    $rs->section = $tempSection;
                    $arrData[$key] = $rs;
                }

                foreach ($arrData as $k => $v) {
                    $result[] = $v;
                }
            }

            return $result;
        }

        function checkRequestedTempUser(){
            $employeeId = $this->core_layout->getUserId();
            $result = array();
            $get = $this->input->get();

            $this->db->where("user_id", $get['user_id']);
            $this->db->where("created_by", $employeeId);
            $query = $this->db->from('boqm_users_temp')->get();

            if($query->num_rows() > 0){
                $result['state'] = true;
            }else{
                $result['state'] = false;
            }

            return $result;
        }

        function checkRequestedTempItem(){
            $employeeId = $this->core_layout->getUserId();
            $result = array();
            $get = $this->input->get();

            $this->db->where("itemcode", $get['itemCode']);
            $this->db->where("created_by", $employeeId);
            $query = $this->db->from('boqm_item_temp')->get();

            if($query->num_rows() > 0){
                $result['state'] = true;
            }else{
                $result['state'] = false;
            }

            return $result;
        }

        function getBoqmSite($id){
            $this->db->select('project_site');
            $this->db->from('gccmrs.boqm');
            $this->db->where('id', $id);
            $query = $this->db->get();
            return $query->row()->project_site;
        }

        function requestDeliveryListing($id){
            $resultset = array();
            $post = $this->input->post();

            $order_val = array(array("column"=>"1", "dir"=>"desc"));
            $search = (isset($post["search"]['value']) && $post["search"]['value'])? $post["search"]['value']: false;
            $limit = (isset($post["length"]) && $post["length"])? $post["length"]: 10;
            $offset = (isset($post["start"]) && $post["start"])? $post["start"]: 0;
            $sortBy =  (isset($post["columns"]) && $post["columns"])? $post["columns"]: 1;
            $sortOrder = (isset($post["order"]) && $post["order"])? $post["order"]: $order_val;

            $rowData = $this->get_all_dt_delivery($limit, $offset, $sortBy, $sortOrder, $search, $id);
            $rowCount = $this->get_all_dt_delivery_count($search, $id);

            $resultset["recordsTotal"] = $rowCount;
            $resultset["recordsFiltered"] = $rowCount;
            $resultset["data"] = $rowData;

            return $resultset;
        }

        function get_all_dt_delivery($limit, $offset, $sortBy, $sortOrder, $search = null, $id){
            $data = array();
            $arrData = array();
            $filterFields = array('mrsnumber', 'item', 'delivery_location', 'other_location', 'status');

            $this->db->select('a.*, b.mrsnumber, b.delivery_location, b.status, b.date_needed, b.urgency_date');
            $this->db->from('boqm_item a');
            $this->db->join('mrshead b', 'b.boqm_id = a.boqm_id');
            $this->db->join('mrsdetails c', "c.mrshead_id = b.id AND c.item_id = a.item_id", 'left');
            $this->db->where('a.boqm_id', $id);
            
            if($limit != -1){
                $this->db->limit($limit, $offset);
            }

            if($search){
                foreach($filterFields as $key => $field){
                    if($key == 0){
                        $this->db->like($field, $search, "both");
                    }else{
                        $this->db->or_like($field, $search, "both");
                    }
                }
            }
            
            $i = $sortOrder[0]['column'];
            $this->db->order_by($sortBy[$i]['data'], $sortOrder[0]['dir']);
            $this->db->group_by('b.id');
            $query = $this->db->get();

            return $query->result();
        }

        function get_all_dt_delivery_count($search = null, $id){
            $data = array();
            // $arrData = array();

            $filterFields = array('mrsnumber', 'item', 'delivery_location', 'other_location', 'status');
            
            $this->db->select('a.*, b.mrsnumber, b.delivery_location, b.status, b.date_needed, b.urgency_date');
            $this->db->from('boqm_item a');
            $this->db->join('mrshead b', 'b.boqm_id = a.boqm_id');
            $this->db->join('mrsdetails c', "c.mrshead_id = b.id AND c.item_id = a.item_id", 'left');
            $this->db->where('a.boqm_id', $id);
            
            if($search){
                foreach($filterFields as $key => $field){
                    if($key == 0){
                        $this->db->like($field, $search, "both");
                    }else{
                        $this->db->or_like($field, $search, "both");
                    }
                }
            }
            $this->db->group_by('b.id');
            $query = $this->db->get();
            return $query->num_rows();
        }
    }