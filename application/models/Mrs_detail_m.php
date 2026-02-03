<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Mrs_detail_m extends CI_Model {
	private $table = 'gccmrs.mrsdetails';
	private $tempTable = 'gccmrs.request_item_temp';
	private $requestLogTable = 'gccmrs.request_item_log';
	private $mrsHeadTable = 'gccmrs.mrshead';
	private $mrsSectionTable = 'gccmrs.section';
	private $mrsProjectTable = 'gccmrs.project';
	private $attachmentTable = 'gccmrs.tblattachments';
	private $conversationTable = 'gccmrs.conversation';
	private $boqmTable = 'gccmrs.boqm';

	private $column = array('mrshead_id', 'itemcode', 'uom', 'requested_qty',
		'served_qty', 'budgeted', 'rfqnumber', 'mrs_number',
		'canvas_number', 'description');

	private $order = array('id' => 'id');

	public function __construct(){
		parent::__construct();
		$this->load->model('referencenumber_m', 'refno');
		$this->load->model('upload_model', 'file_upload');
		$this->load->model('request_item_m', 'adm_request_item');
		$this->load->model('boqm_m', 'boqm');
		$this->load->database();
	}

	function updateRequestFormData(){
		$resultset = array();
		$post = $this->input->post();
		if(isset($post) && $post){
			$id = $post["id"];
			$tempUrgent = $post["temp_urgent"];
			unset($post["id"], $post["temp_urgent"]);
			$employeeId = $this->core_layout->getCurrentEmployeeId();
			$otherSection = (isset($post["other_section"]) && $post["other_section"])? $post["other_section"]: array();
			$post['boqm_id'] = (isset($post['boqm_id']) && $post['boqm_id'] != '') ? $post['boqm_id'] : '0';
			$post['isUrgent'] = (isset($post['isUrgent']) && $post['isUrgent']) ? 1 : NULL;
			if(is_array($otherSection) && count($otherSection) > 0){
				$post["other_section"] = serialize($post["other_section"]);
			}
			if(isset($post["isUrgent"]) && $post["isUrgent"] == "0"){
				$post["urgent_type"] = "Not Urgent";
			}
			if(isset($post["urgency_date"]) && $post["urgency_date"]){
				$post["urgency_date"] = date("Y-m-d", strtotime($post["urgency_date"]));
			}

			if (isset($post['date_received']) && $post['date_received']) {
				$post['date_received'] = $post['date_received'];
			}

			if(isset($post["urgent_type"]) && $tempUrgent !== $post["urgent_type"]){
				switch(strtolower($post["urgent_type"])){
					case "safety":
					case "stop operation":
						$post["urgency_date"] = date("Y-m-d"); break;
					case "last item":
						$post["urgency_date"] = date("Y-m-d", strtotime("+2 days")); break;
				}
			}

			$update = $this->db->update($this->mrsHeadTable, $post, array("id"=>$id));
			$affectedRows = $this->db->affected_rows();
			if($affectedRows == 1){
				$ndata = array();
				$ndata["mrshead_id"] = $id;
				$ndata["notification"] = "Request form data has been updated.";
				$ndata["type"] = "update";
				$ndata["employee_id"] = $employeeId;
				$this->db->insert($this->requestLogTable, $ndata);

				$resultset["response"] = true;
				$resultset["toastr_msg"] = "Request form data has been updated.";
				$resultset["data"] = $this->getCurrentRequestFormData($id);
			}else{
				$resultset["response"] = false;
				$resultset["toastr_msg"] = "Failed to update request form data, nothing to update!";
			}
		}else{
			$resultset["response"] = false;
			$resultset["toastr_msg"] = "No data found!";
		}
		return $resultset;
	}

	function modalTempUpdateRequestItem(){
		$resultset = array();
		$post = $this->input->post();
		if(isset($post) && $post){
			$row = array();
			$where = array();
			$where["id"] = $post["id"];
			unset($post["id"]);
			$employeeId = $this->core_layout->getCurrentEmployeeId();

			/*** $dateNeeded = (isset($post["date_needed"]) && $post["date_needed"])? date("Y-m-d", strtotime($post["date_needed"])): date("Y-m-d");
			if(isset($post["urgent"]) && $post["urgent"] == "Urgent"){
				$dateNeeded = date("Y-m-d");
			}
			if(isset($post["urgent"]) && $post["urgent"] == "Regular"){
				$post["urgent_type"] = "Not Urgent";
			}
			$post["date_needed"] = $dateNeeded;

			$query = $this->db->get_where($this->tempTable, $where);
			if($query->num_rows() == 1){
				$row = $query->row();
			} ***/

			$update = $this->db->update($this->tempTable, $post, $where);
			$affectedRows = $this->db->affected_rows();
			if($update && $affectedRows == 1){
				/*** if(isset($row) && count($row) > 0){
					$ndata = array();
					$ndata["mrshead_id"] = $row->mrshead_id;
					$ndata["mrsdetail_id"] = $row->id;
					$ndata["notification"] = "Request item `{$post["description"]}` has been updated.";
					$ndata["current_qty"] = $row->requested_qty;
					$ndata["updated_qty"] = $post["requested_qty"];
					$ndata["unit"] = $post["uom"];
					$ndata["type"] = "update";
					$ndata["employee_id"] = $employeeId;
					$this->db->insert($this->requestLogTable, $ndata);
				} ***/

				$resultset["response"] = true;
				$resultset["toastr_msg"] = "Request item data has been updated.";
			}else{
				$resultset["response"] = false;
				$resultset["toastr_msg"] = "No changes has been made!";
			}
		}else{
			$resultset["response"] = false;
			$resultset["toastr_msg"] = "No post data found!";
		}

		return $resultset;
	}

	function modalUpdateRequestItem(){
		$resultset = array();
		$post = $this->input->post();
		if(isset($post) && $post){
			$row = array();
			$where = array();
			$where["id"] = $post["id"];
			unset($post["id"]);
			$employeeId = $this->core_layout->getCurrentEmployeeId();

			$dateNeeded = (isset($post["date_needed"]) && $post["date_needed"])? date("Y-m-d", strtotime($post["date_needed"])): date("Y-m-d");
			if(isset($post["urgent"]) && $post["urgent"] == "Urgent"){
				$dateNeeded = date("Y-m-d");
			}
			if(isset($post["urgent"]) && $post["urgent"] == "Regular"){
				$post["urgent_type"] = "Not Urgent";
			}
			$post["date_needed"] = $dateNeeded;

			$query = $this->db->get_where($this->table, $where);
			if($query->num_rows() == 1){
				$row = $query->row();
			}
			unset($post['category_id']);

			$update = $this->db->update($this->table, $post, $where);
			$affectedRows = $this->db->affected_rows();
			if($update && $affectedRows == 1){
				if(isset($row) && $row){
					$ndata = array();
					$ndata["mrshead_id"] = $row->mrshead_id;
					$ndata["mrsdetail_id"] = $row->id;
					$ndata["notification"] = "Request item `{$post["description"]}` has been updated.";
					$ndata["current_qty"] = $row->requested_qty;
					$ndata["updated_qty"] = $post["requested_qty"];
					$ndata["unit"] = $post["uom"];
					$ndata["type"] = "update";
					$ndata["employee_id"] = $employeeId;
					$this->db->insert($this->requestLogTable, $ndata);
				}

				$resultset["response"] = true;
				$resultset["toastr_msg"] = "Request item data has been updated.";
			}else{
				$resultset["response"] = false;
				$resultset["toastr_msg"] = "No changes has been made!";
			}
		}else{
			$resultset["response"] = false;
			$resultset["toastr_msg"] = "No post data found!";
		}

		return $resultset;
	}

	function getModalRequestUpdate($mrsid=null){
		$resultset = array();
		if($mrsid){
			$query = $this->db->get_where($this->table, array("id"=>$mrsid));
			if($query->num_rows() == 1){
				$row = $query->row();
				$qq = $this->db->get_where($this->mrsHeadTable, array("id"=>$row->mrshead_id));
				if($qq->num_rows() == 1){
					$tempRow = $qq->row();
					if(!$row->date_needed && $tempRow->urgency_date){
						$row->date_needed = $tempRow->urgency_date;
					}
					if(!$row->urgent_type && $tempRow->urgent_type){
						$row->urgent_type = $tempRow->urgent_type;
					}
					if(!$row->urgent){
						$row->urgent = ($tempRow->isUrgent !== "0")? "Urgent": "Regular";
					}
				}
				$resultset["response"] = true;
				$resultset["data"] = $row;
			}else{
				$resultset["response"] = false;
			}

		}else{
			$resultset["response"] = false;
		}

		return $resultset;
	}

	function getModalRequestTempUpdate($tempId=null){
		$resultset = array();
		if($tempId){
			$query = $this->db->get_where($this->tempTable, array("id"=>$tempId));
			if($query->num_rows() == 1){
				$row = $query->row();
				$tempHtml = $this->load->view("request_item/modal/update_temp_request_item", null, true);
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

	function getCurrentRequestFormData($id=null){
		$arrData = array();
		if($id){
			$currentId = $this->core_layout->getCurrentEmployeeId();
			$this->db->select("a.*, b.desc as section_description, c.desc as project_description, d.desc as other_section_description, e.project_site");
			$this->db->from("{$this->mrsHeadTable} a");
			$this->db->join("{$this->mrsSectionTable} b", "b.id = a.section", "LEFT");
			$this->db->join("{$this->mrsProjectTable} c", "c.code = a.project", "LEFT");
			$this->db->join("{$this->mrsSectionTable} d", "d.id = a.other_section", "LEFT");
			$this->db->join("{$this->boqmTable} e", "e.id = a.boqm_id", "LEFT");
			$this->db->where("a.id", $id);
			$query = $this->db->get();
			if($query->num_rows() == 1){
				$rowData = $query->row();
				$rowData->has_other_section = false;
				$rowData->is_textarea = false;
				$tempPreparedName = $this->core_layout->getEmployeeData($rowData->prepared_by);
				$tempCreatedName = $this->core_layout->getUserData($rowData->created_by);
				$rowData->prepared_by_name = (isset($tempPreparedName["display_name_1"]) && $tempPreparedName["display_name_1"])? $tempPreparedName["display_name_1"]: "No Assigned Name";
				$rowData->created_by_name = (isset($tempCreatedName["display_name_1"]) && $tempCreatedName["display_name_1"])? $tempCreatedName["display_name_1"]: "No Assigned Name";
				$rowData->is_editable = false;
				if($rowData->prepared_by == $currentId || $rowData->created_by == $currentId || $currentId == 1){
					if($rowData->status !== "CANCELLED" || $rowData->status !== "Done PO"){
						$rowData->is_editable = true;
					}
				}
				if($rowData->status == "CANCELLED" || $rowData->status == "COMPLETED" || $rowData->status == "Done PO"){
					$rowData->is_editable = false;
				}

				$rowData->section = strtolower($rowData->section);
				$rowData->created_dt = Date("F d, Y", strtotime($rowData->created_dt));
				$rowData->urgency_date = ($rowData->urgency_date && $rowData->urgency_date !== "0000-00-00")? Date("M d, Y", strtotime($rowData->urgency_date)): "";

				$rowData->arr_sub_section = false;
				$tempSubSection = @unserialize($rowData->other_section);
				if($tempSubSection == true && is_array($tempSubSection)){
					$rowData->arr_sub_section = true;
					$this->db->from($this->mrsSectionTable);
					$this->db->where_in("id", $tempSubSection);
					$qSection = $this->db->get();
					if($qSection->num_rows() > 0){
						$tempSectionId = array();
						$tempSectionDesc = array();
						foreach($qSection->result() as $kk => $vv){
							$tempSectionId[$kk] = $vv->id;
							$tempSectionDesc[$kk] = $vv->desc;
						}
						$rowData->other_section = $tempSectionId;
						$rowData->other_section_description = $tempSectionDesc;
						$rowData->other_section_count = count($tempSectionDesc);
					}
				}
				if($rowData->section == "other section" || $rowData->section == "other"){
					$rowData->has_other_section = true;
					$rowData->is_textarea = true;
				}else{
					$querySubSection = $this->db->get_where($this->mrsSectionTable, array("parent_id"=>$rowData->section));
					if($querySubSection->num_rows() > 0){
						$rowData->has_other_section = true;
						$rowData->is_textarea = false;
					}else{
						$rowData->has_other_section = false;
					}
				}
				$arrData = $rowData;
			}
		}

		return $arrData;
	}

	function removeTempRequestItem(){
		$resultset = array();
		$post = $this->input->post();
		if(isset($post["id"]) && $post["id"]){
			$temp = $this->db->delete($this->tempTable, $post);
			if($temp){
				$resultset["response"] = true;
				$resultset["toastr_msg"] = "Request item has been removed.";
			}else{
				$resultset["response"] = false;
				$resultset["toastr_msg"] = "Failed to remove request item!";
			}
		}else{
			$resultset["response"] = false;
			$resultset["toastr_msg"] = "No post data!";
		}
		return $resultset;
	}

	function removeRequestItem(){
		$resultset = array();
		$post = $this->input->post();
		if(isset($post["id"]) && $post["id"]){
			$temp = $this->db->delete($this->table, $post);
			if($temp){
				$resultset["response"] = true;
				$resultset["toastr_msg"] = "Request item has been removed.";
			}else{
				$resultset["response"] = false;
				$resultset["toastr_msg"] = "Failed to remove request item!";
			}
		}else{
			$resultset["response"] = false;
			$resultset["toastr_msg"] = "No post data!";
		}
		return $resultset;
	}

	function resetTempRequestItem(){
		$employeeId = $this->core_layout->getUserId();
		if($employeeId){
			$removed = $this->db->delete($this->tempTable, array("user_id"=>$employeeId));
			if($removed){
				return true;
			}else{
				return false;
			}
		}else{
			return false;
		}
	}

	function modalAttachmentImage($id=null){
		$resultset = array();
		if($id){
			$qTemp = $this->db->get_where($this->table, array("id"=>$id));
			if($qTemp->num_rows() == 1){
				$row = $qTemp->row();
				$html = $this->load->view("request_item/modal/attachment_content", null, true);
				$resultset["response"] = true;
				$resultset["id"] = $row->id;
				$resultset["mrshead_id"] = $row->mrshead_id;
				$resultset["url"] = site_url("mrsdetails/upload_request_item_attachments");
				$resultset["html"] = $html;
			}else{
				$resultset["response"] = false;
			}
		}else{
			$resultset["response"] = false;
		}

		return $resultset;
	}

	function modalAttachmentMultipleImage($id=null){
		$resultset = array();
		if($id){
			$html = $this->load->view("request_item/modal/multiple_attachment_content", null, true);
			$resultset["response"] = true;
			$resultset["id"] = $id;
			$resultset["url"] = site_url("mrsdetails/upload_request_item_multiple_attachments");
			$resultset["html"] = $html;
		}else{
			$resultset["response"] = false;
		}

		return $resultset;
	}

	function uploadRequestItemAttachments(){
		$resultset = array();
		$post = $this->input->post();

		if (isset($post["id"], $post["mrshead_id"]) && $post["id"] && $post["mrshead_id"]) {
			$tempWhere = array();
			$tempWhere["id"] = $post["id"];

			$row = array();
			$query = $this->db->get_where($this->table, $tempWhere);
			if($query->num_rows() == 1){
				$row = $query->row();
			}

			$imagesPath = "./uploads/files/images/attachments/request_item_{$post["id"]}";

			$createFilePath = false;

			if (!file_exists($imagesPath)) {
				$mkdir = mkdir($imagesPath, 0777, true);
				if ($mkdir) {
					$createFilePath = true;
				}
			} else {
				$createFilePath = true;
			}

			if ($createFilePath == false) {
				$resultset["response"] = false;
				$resultset["toastr_msg"] = "Failed to create directory folder for the uploaded file!";
				$resultset["toastr_state"] = "warning";
			} else {
				$config = array();
				$config['upload_path'] = $imagesPath;
				$config['allowed_types'] = 'jpg|jpeg|png|PNG|JPG|JPEG';
				$config['max_size'] = 100000;
				$config['create_thumbnail'] = true;

				$session = $this->core_layout->getCurrentSession();
				$data = $this->file_upload->uploadFile($config);
				if ($data["response"] == true) {
					$files = $data["files"][0];
					$filename = $files["file_name"];
					if ($filename) {
						$arrData = array();
						$arrData["mrsdetail_id"] = $post["id"];
						$arrData["mrshead_id"] = $post["mrshead_id"];
						$arrData["filename"] = "request_item_{$post["id"]}/{$filename}";
						$arrData["uploaded_by"] = $session["emp_id"];

						$added = $this->db->insert($this->attachmentTable, $arrData);
						if ($added) {
							if(isset($row) && $row){
								$ndata = array();
								$ndata["mrshead_id"] = $row->mrshead_id;
								$ndata["mrsdetail_id"] = $row->id;
								$ndata["notification"] = "Attachment filename `{$filename}` has been added.";
								$ndata["type"] = "added";
								$ndata["employee_id"] = $session["emp_id"];

								$this->db->insert($this->requestLogTable, $ndata);
							}
							$resultset["response"] = true;
							$resultset["added_image"] = base_url("uploads/files/images/attachments/request_item_{$post["id"]}/{$filename}");
							$resultset["render_image"] = "request_item_{$post["id"]}/" . $filename;
							$resultset["toastr_msg"] = "Upload image successful.";
							$resultset["toastr_state"] = "success";
						} else {
							$resultset["response"] = false;
							$resultset["toastr_msg"] = "Error adding request item attachment image!";
							$resultset["toastr_state"] = "error";
						}
					} else {
						$resultset["response"] = false;
						$resultset["toastr_msg"] = "Image upload to specific path failed!";
						$resultset["toastr_state"] = "error";
					}
				} else {
					$resultset["response"] = false;
					$resultset["toastr_msg"] = "Image upload failed!";
					$resultset["toastr_state"] = "error";
				}
			}

		} else {
			$resultset["response"] = false;
			$resultset["toastr_msg"] = "Employee data not found!";
			$resultset["toastr_state"] = "error";
		}

		return $resultset;
	}

	function confirmTempItemRemoval($id=null, $isTemp=false){
		$resultset = array();

		if($id){
			$tempUrl = (isset($isTemp) && $isTemp == true)? site_url("mrsdetails/remove_temp_request_item/{$id}"): site_url("mrsdetails/remove_request_item/{$id}");
			$html = $this->load->view("request_item/modal/confirmation_content", array("data_id"=>$id, "form_url"=>$tempUrl), true);
			$resultset["response"] = true;
			$resultset["html"] = $html;
		}else{
			$resultset["response"] = false;
		}

		return $resultset;
	}

	function requestItemlogs(){
		$post = $this->input->post();
		$employeeId = $this->core_layout->getCurrentEmployeeId();
		if($post){
			$id = (isset($post["id"]) && $post["id"])? $post["id"]: 0;
			$orderx = (isset($post["order"]) && $post["order"])? $post["order"]: false;
			$columns = array("notification", "created_at", "type", "employee_id", "id", "mrshead_id");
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
			$dtTemp->setTable($this->requestLogTable);
			$dtTemp->setParameterFields($columns);

			$parameters = array();
            $parameters["mrshead_id"] = $id;
			$dtTemp->setWhereParameters($parameters);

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
					$empData = $this->core_layout->getEmployeeData($pst->employee_id);
					$displayName = (isset($empData["display_name_1"]) && $empData["display_name_1"])? $empData["display_name_1"]: "No Assigned Name";
					$nestedData = array();
					$nestedData['id'] = $pst->id;
					$nestedData['notification'] = $pst->notification;
					$nestedData['employee_name'] = $displayName;
					$nestedData['created_at'] = Date("F d, Y H:i:s", strtotime($pst->created_at));
					$nestedData['type'] = $pst->type;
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

	function requestItemAttachments(){
		$post = $this->input->post();
		$employeeId = $this->core_layout->getCurrentEmployeeId();
		if($post){
			$id = (isset($post["id"]) && $post["id"])? $post["id"]: 0;
			$orderx = (isset($post["order"]) && $post["order"])? $post["order"]: false;
			$columns = array("a.filename", "b.description", "a.id", "a.uploaded_by", "a.uploaded_at");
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
			$dtTemp->setTable($this->attachmentTable);
			$dtTemp->setTableAlias("a");
			$dtTemp->setParameterFields($columns);

			$joinTable = array();
			$joinTable["table"][$this->table] = "b";
			$joinTable["fields"][] = "b.id=a.mrsdetail_id";
			$joinTable["field_loc"][] = "LEFT";

			$dtTemp->setJoinTable($joinTable);
			$dtTemp->setWhereInField("a.id");

			$parameters = array();
            $parameters["b.mrshead_id"] = $id;
			$dtTemp->setWhereParameters($parameters);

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
					$empData = $this->core_layout->getEmployeeData($pst->uploaded_by);
					$displayName = (isset($empData["display_name_1"]) && $empData["display_name_1"])? $empData["display_name_1"]: "No Assigned Name";
					$tempfileName = explode("/", $pst->filename);
					$filename = "No upload uploaded file";
					if(isset($pst->filename) && $pst->filename && count($tempfileName) == 2){
						$tempImage = realpath("./uploads/files/images/attachments/{$tempfileName[0]}/thumbnails/{$tempfileName[1]}");
						$tempUrlImage = base_url("assets/images/no-image.jpg");
						if(file_exists($tempImage)){
							$tempUrlImage = base_url("uploads/files/images/attachments/{$tempfileName[0]}/thumbnails/{$tempfileName[1]}");
						}
						$filename = $tempfileName[1];
					}

					$nestedData = array();
					$nestedData['id'] = $pst->id;
					$nestedData['filename'] = $filename;
					$nestedData['description'] = $pst->description;
					$nestedData['thumbnail_image'] = $tempUrlImage;
					$nestedData['uploaded_by'] = $displayName;
					$nestedData['uploaded_at'] = Date("F d, Y H:i:s", strtotime($pst->uploaded_at));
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

	function requestItemListing(){
		$post = $this->input->post();
		$employeeId = $this->core_layout->getCurrentEmployeeId();
		if($post){
			$id = (isset($post["id"]) && $post["id"])? $post["id"]: 0;
			$orderx = (isset($post["order"]) && $post["order"])? $post["order"]: false;
			$columns = array("description", "category", "urgent", "urgent_type", "date_needed", "requested_qty", "id", "itemcode", "itemStatus", "uom", "specs");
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
			$dtTemp->setTable($this->table);
			$dtTemp->setParameterFields($columns);

			$parameters = array();
            $parameters["mrshead_id"] = $id;
			$dtTemp->setWhereParameters($parameters);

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
					$nestedData['item_name'] = $pst->description;
					$nestedData['category'] = $pst->category;
					$nestedData['urgency'] = $pst->urgent;
					$nestedData['needed_date'] = Date("F d, Y", strtotime($pst->date_needed));
					$nestedData['qty'] = number_format($pst->requested_qty, 2, ".", ",");
					$nestedData['item_status'] = $pst->itemStatus;
					$nestedData['unit'] = $pst->uom;
					$nestedData['specs'] = $pst->specs;
					$nestedData['urgency_type'] = $pst->urgent_type;
					$nestedData['itemcode'] = $pst->itemcode;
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

	function requestItemImageListing(){
		$post = $this->input->post();
		$employeeId = $this->core_layout->getCurrentEmployeeId();
		if($post){
			$id = (isset($post["id"]) && $post["id"])? $post["id"]: 0;
			$orderx = (isset($post["order"]) && $post["order"])? $post["order"]: false;
			$columns = array("a.filename", "c.description", "a.id", "a.uploaded_by", "a.uploaded_at", "c.itemcode");
			$dir = "DESC";
			$order = "c.id, a.id";
			if($orderx){
				$dir = $orderx[0]["dir"];
				$order = $columns[$orderx[0]["column"]];
			}

			$draw = (isset($post['draw']) && $post['draw'])? $post['draw']: 0;
			$start = (isset($post["start"]) && $post["start"])? $post["start"]: 0;
			$limit = (isset($post["length"]) && $post["length"])? $post["length"]: 0;
			$searchValue = (isset($post["search"]["value"]) && $post["search"]["value"])? $post["search"]["value"]: "";
			$dtTemp = $this->dt_model->dataTable();
			$dtTemp->setTable($this->attachmentTable);
			$dtTemp->setTableAlias("a");
			$dtTemp->setParameterFields($columns);

			$joinTable = array();
			$joinTable["table"][$this->mrsHeadTable] = "b";
			$joinTable["table"][$this->table] = "c";
			$joinTable["fields"][] = "b.id=a.mrshead_id";
			$joinTable["fields"][] = "c.id=a.mrsdetail_id";
			$joinTable["field_loc"][] = "";
			$joinTable["field_loc"][] = "";

			$dtTemp->setJoinTable($joinTable);
			$dtTemp->setWhereInField("a.id");

			$parameters = array();
            $parameters["a.mrshead_id"] = $id;
			$dtTemp->setWhereParameters($parameters);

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
					$tempFile = realpath("uploads/files/images/attachments/{$pst->filename}");
					$pst->image_title = "No image preview";
					$pst->temp_filename = base_url("assets/images/no-image.jpg");
					$pst->temp_thumbnail = base_url("assets/images/no-image.jpg");

					if(file_exists($tempFile)){
						$tempFilex = explode("/", $pst->filename);
						$pst->image_title = $tempFilex[1];
						$pst->temp_filename = base_url("uploads/files/images/attachments/".$pst->filename);
						$pst->temp_thumbnail = base_url("uploads/files/images/attachments/".$tempFilex[0]."/thumbnails/".$tempFilex[1]);
					}

					$empData = $this->core_layout->getEmployeeData($pst->uploaded_by);
					$displayName = (isset($empData["display_name_1"]) && $empData["display_name_1"])? $empData["display_name_1"]: "No Assigned Name";

					$nestedData['id'] = $pst->id;
					$nestedData['item_name'] = $pst->description;
					$nestedData['itemcode'] = $pst->itemcode;
					$nestedData['image_thumbnail'] = $pst->temp_thumbnail;
					$nestedData['image_filename'] = $pst->temp_filename;
					$nestedData['image_title'] = $pst->image_title;
					$nestedData['uploaded_by'] = $displayName;
					$nestedData['uploaded_at'] = date("F d, Y h:i A", strtotime($pst->uploaded_at));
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

	function tempRequestItemListing(){
		$post = $this->input->post();
		$employeeId = $this->core_layout->getUserId();
		if($post){
			$orderx = (isset($post["order"]) && $post["order"])? $post["order"]: false;
			$columns = array("item_name", "qty", "unit", "category", "id", "user_id", "itemcode", 'specification');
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
			$dtTemp->setTable($this->tempTable);
			$dtTemp->setParameterFields($columns);

			$parameters = array();
            $parameters["user_id"] = $employeeId;
			$dtTemp->setWhereParameters($parameters);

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
					$nestedData['item_name'] = $pst->item_name;
					$nestedData['itemcode'] = $pst->itemcode;
					$nestedData['qty'] = $pst->qty;
					$nestedData['unit'] = $pst->unit;
					$nestedData['category'] = $pst->category;
					$nestedData['specification'] = $pst->specification;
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

	function getModalNoStockRequest($id=null){
		$resultset = array();
		if($id){
			$query = $this->db->get_where($this->table, array("id"=>$id));
			if($query->num_rows() == 1){
				$row = $query->row();
				$url = site_url("mrsdetails/set_nostock_request_item");
				$html = $this->load->view("request_item/modal/nostock_request_item", array("form_url"=>$url, "id"=>$id, "data"=>$row), true);

				$resultset["response"] = true;
				$resultset["html"] = $html;
			}else{
				$resultset["response"] = false;
			}
		}else{
			$resultset["response"] = false;
		}
		return $resultset;
	}

	function getModalOnhandRequest($id=null){
		$resultset = array();
		if($id){
			$query = $this->db->get_where($this->table, array("id"=>$id));
			if($query->num_rows() == 1){
				$row = $query->row();
				$url = site_url("mrsdetails/set_onhand_request_item");
				$html = $this->load->view("request_item/modal/onhand_request_item", array("form_url"=>$url, "id"=>$id, "data"=>$row), true);

				$resultset["response"] = true;
				$resultset["html"] = $html;
			}else{
				$resultset["response"] = false;
			}
		}else{
			$resultset["response"] = false;
		}
		return $resultset;
	}

	function getModalRequestVerification($id=null){
		$resultset = array();
		if($id){
			$query = $this->db->get_where($this->table, array("id"=>$id));
			if($query->num_rows() == 1){
				$row = $query->row();
				$comments = $this->adm_request_item->getCurrentRequestItemComments($row->mrshead_id, $row->id);
				$row->date_needed = ($row->date_needed && $row->date_needed !== "0000-00-00")? date("M d, Y", strtotime($row->date_needed)): "";
				$resultset["response"] = true;
				$resultset["data"] = $row;
				$resultset["comments"] = $comments;
			}else{
				$resultset["response"] = false;
			}
		}else{
			$resultset["response"] = false;
		}
		return $resultset;
	}

	function setVerifiedRequestItem(){
		$resultset = array();
		$post = $this->input->post();
		if(isset($post) && $post){
			$employeeId = $this->core_layout->getCurrentEmployeeId();

			$where = array();
			$where["id"] = $post["id"];

			$query = $this->db->get_where($this->table, $where);
			if($query->num_rows() == 1){
				$row = $query->row();

				$currentQty = $post["current_qty"];
				$requestedQty = (isset($post["requested_qty"]) && $post["requested_qty"])? $post["requested_qty"]: $post["current_qty"];
				$remarks = $post["remarks"];

				$data = array();
				$data["requested_qty"] = $requestedQty;
				$data["itemStatus"] = "FOR CANVASSING";

				$updated = $this->db->update($this->table, $data, $where);
				$affectedRow = $this->db->affected_rows();
				// if($updated && count($affectedRow) == 1){
				if($updated && $affectedRow == 1){
					$logData = array();
					$logData["mrshead_id"] = $row->mrshead_id;
					$logData["mrsdetail_id"] = $row->id;
					$logData["current_qty"] = $currentQty;
					$logData["unit"] = $row->uom;
					$logData["updated_qty"] = $requestedQty;
					$logData["remarks"] = $remarks;
					$logData["type"] = "update";
					$logData["employee_id"] = $employeeId;
					$logData["notification"] = "Request Item `{$row->description}` quantity has been update from [ {$currentQty} to {$requestedQty} ] quantity. `Remarks: {$remarks}`";
					$this->db->insert($this->requestLogTable, $logData);
					$resultset["response"] = true;
					$resultset["toastr_msg"] = "Request item has been updated.";
					$resultset["data"] = $post;
				}else{
					$resultset["response"] = false;
					$resultset["toastr_msg"] = "Failed to update request item, no changes has been made!";
				}
			}else{
				$resultset["response"] = false;
				$resultset["toastr_msg"] = "Request item not found!";
			}
		}else{
			$resultset["response"] = false;
			$resultset["toastr_msg"] = "No post data found!";
		}

		return $resultset;
	}

	function setOnhandRequestItem(){
		$resultset = array();

		$post = $this->input->post();
		if(isset($post) && $post){
			$employeeId = $this->core_layout->getCurrentEmployeeId();
			$tempRemarks = $post["remarks"];
			unset($post["remarks"]);

			$data = array();
			$data["itemStatus"] = "ONHAND";

			$updated = $this->db->update($this->table, $data, $post);
			$affectedRow = $this->db->affected_rows();
			if($updated && $affectedRow == 1){
				$qTempLogs = $this->db->get_where($this->table, $post);
				if($qTempLogs->num_rows() == 1){
					$row = $qTempLogs->row();
					$tempQty = number_format($row->requested_qty, 2, ".", ",");
					$logData = array();
					$logData["mrshead_id"] = $row->mrshead_id;
					$logData["mrsdetail_id"] = $row->id;
					$logData["current_qty"] = $row->requested_qty;
					$logData["unit"] = $row->uom;
					$logData["remarks"] = $tempRemarks;
					$logData["type"] = "update";
					$logData["employee_id"] = $employeeId;
					$logData["notification"] = "Request Item `{$row->description}` verification from warehouse with quantity of {$tempQty} has been set to on hand!";
					$this->db->insert($this->requestLogTable, $logData);
				}
				// $this->db->select("id as mrsdetail_id, mrshead_id");
				$this->db->select("mrshead_id");
				$qTemp = $this->db->get_where($this->table, $post);
				if($qTemp->num_rows() == 1){
					$tempRow = $qTemp->row();
					$tempRow->mrsdetails_id = $post['id'];
					$tempRow->message = $tempRemarks;
					$tempRow->status = 4;
					$tempRow->created_by = $employeeId;
					$this->db->insert($this->conversationTable, $tempRow);
				}
				$resultset["response"] = true;
				$resultset["toastr_msg"] = "Request item has been set to Onhand.";
			}else{
				$resultset["response"] = false;
				$resultset["toastr_msg"] = "Failed to update the status of request item!";
			}
		}else{
			$resultset["response"] = false;
			$resultset["toastr_msg"] = "No post data found!";
		}

		return $resultset;
	}

	function setNoStockRequestItem(){
		$resultset = array();

		$post = $this->input->post();
		if(isset($post) && $post){
			$employeeId = $this->core_layout->getCurrentEmployeeId();
			$tempRemarks = $post["remarks"];
			unset($post["remarks"]);

			$data = array();
			$data["itemStatus"] = "NO STOCK";

			$updated = $this->db->update($this->table, $data, $post);
			$affectedRow = $this->db->affected_rows();
			if($updated && $affectedRow == 1){
				$qTempLogs = $this->db->get_where($this->table, $post);
				if($qTempLogs->num_rows() == 1){
					$row = $qTempLogs->row();
					$tempQty = number_format($row->requested_qty, 2, ".", ",");
					$logData = array();
					$logData["mrshead_id"] = $row->mrshead_id;
					$logData["mrsdetail_id"] = $row->id;
					$logData["current_qty"] = $row->requested_qty;
					$logData["unit"] = $row->uom;
					$logData["remarks"] = $tempRemarks;
					$logData["type"] = "update";
					$logData["employee_id"] = $employeeId;
					$logData["notification"] = "Request Item `{$row->description}` verification from warehouse with quantity of {$tempQty} has been set to no stock!";
					$this->db->insert($this->requestLogTable, $logData);
				}
				// $this->db->select("id as mrsdetail_id, mrshead_id");
				$this->db->select("mrshead_id");
				$qTemp = $this->db->get_where($this->table, $post);
				if($qTemp->num_rows() == 1){
					$tempRow = $qTemp->row();
					$tempRow->mrsdetails_id = $post['id'];
					$tempRow->message = $tempRemarks;
					$tempRow->status = 3;
					$tempRow->created_by = $employeeId;
					$this->db->insert($this->conversationTable, $tempRow);
				}
				$resultset["response"] = true;
				$resultset["toastr_msg"] = "Request item has been set to no stock.";
			}else{
				$resultset["response"] = false;
				$resultset["toastr_msg"] = "Failed to update the status of request item!";
			}
		}else{
			$resultset["response"] = false;
			$resultset["toastr_msg"] = "No post data found!";
		}

		return $resultset;
	}

	function tempAddRequestItem(){
		$resultset = array();

		$post = $this->input->post();
		if(isset($post) && $post){
			$employeeId = $this->core_layout->getUserId();
			/*** $neededDate = (isset($post["needed_date"]) && $post["needed_date"])? $post["needed_date"]: Date("Y-m-d");
			if(isset($post["urgency"]) && $post["urgency"] == "Urgent"){
				$neededDate = Date("Y-m-d");
			}

			$post["needed_date"] = date("Y-m-d", strtotime($neededDate)); ***/
			$post["user_id"] = $employeeId;

			$inserted = $this->db->insert($this->tempTable, $post);
			if($inserted){
				$resultset["response"] = true;
				$resultset["toastr_msg"] = "Request item has been added.";
			}else{
				$resultset["response"] = false;
				$resultset["toastr_msg"] = "Failed to add request item!";
			}
		}else{
			$resultset["response"] = false;
			$resultset["toastr_msg"] = "No post data found!";
		}

		return $resultset;
	}

	function addRequestItem(){
		$resultset = array();

		$post = $this->input->post();
		if(isset($post) && $post){
			$employeeId = $this->core_layout->getCurrentEmployeeId();
			$qTemp = $this->db->get_where($this->mrsHeadTable, array("id"=>$post["mrshead_id"]));
			if($qTemp->num_rows() == 1){
				$tempRow = $qTemp->row();
				$arrData = array();
				$arrData["mrshead_id"] = $post["mrshead_id"];
				$arrData["description"] = $post["item_name"];
				$arrData["requested_qty"] = $post["qty"];
				$arrData["uom"] = $post["unit"];
				$arrData["item_id"] = $post["item_id"];
				$arrData["itemcode"] = $post["itemcode"];
				$arrData["category"] = $post["category"];
				$arrData["urgent"] = (isset($tempRow->isUrgent) && $tempRow->isUrgent == "1")? "Urgent": "Regular";
				$arrData["urgent_type"] = (isset($tempRow->urgent_type) && $tempRow->urgent_type)? $tempRow->urgent_type: "Not Urgent";
				$arrData["date_needed"] = (isset($tempRow->urgency_date) && $tempRow->urgency_date !== "0000-00-00")? $tempRow->urgency_date: Date("Y-m-d");
				$arrData["itemStatus"] = "FOR VERIFICATION"; // -> original source code
				// $arrData["itemStatus"] = "FOR CANVASSING";
				$arrData["specs"] = $post["specification"];

				$inserted = $this->db->insert($this->table, $arrData);
				if($inserted){
					$lastId = $this->db->insert_id();
					$ndata = array();
					$ndata["mrshead_id"] = $post["mrshead_id"];
					$ndata["mrsdetail_id"] = $lastId;
					$ndata["notification"] = "Request item `{$post["item_name"]}` has been added.";
					$ndata["current_qty"] = $post["qty"];
					$ndata["unit"] = $post["unit"];
					$ndata["type"] = "added";
					$ndata["employee_id"] = $employeeId;

					$this->db->insert($this->requestLogTable, $ndata);

					$resultset["response"] = true;
					$resultset["toastr_msg"] = "Request item has been added.";
				}else{
					$resultset["response"] = false;
					$resultset["toastr_msg"] = "Failed to add request item!";
				}
			}else{
				$resultset["response"] = false;
				$resultset["toastr_msg"] = "Request item data not found!";
			}
		}else{
			$resultset["response"] = false;
			$resultset["toastr_msg"] = "No post data found!";
		}

		return $resultset;
	}

	function setNewRequestForm(){
		$resultset = array();

		$post = $this->input->post();
		if(isset($post) && $post){
			$rsNumber = (isset($post["mrscontrolno"]) && $post["mrscontrolno"])? $post["mrscontrolno"]: 0;
			$post['boqm_id'] = (isset($post['boqm_id']) && $post['boqm_id'] != '') ? $post['boqm_id'] : 0;
			// $post['isUrgent'] = $post['isUrgent'] == 0 ? 0 : 1;
			$post['isUrgent'] = (isset($post['isUrgent']) && $post['isUrgent']) ? 1 : NULL;

			$mrsNoExist = $this->checkMrsControlNoExist($rsNumber);
			if($mrsNoExist == false){
				$loggedId = $this->core_layout->getUserId();
				$mrsno = $this->generateReferenceNumber();
				$currentDate = date("Y-m-d H:i:s");

				$post["mrsnumber"] = "MRS".$mrsno;
				$post["created_by"] = ($loggedId)? $loggedId: 0;
				$post["date_encoded"] = $currentDate;
				$post["date_requested"] = date("Y-m-d", strtotime($currentDate));
				$post["created_dt"] = date("Y-m-d", strtotime($currentDate));
				$post["date_needed"] = (isset($post["date_needed"]) && $post["date_needed"])? Date("M d, Y", strtotime($post["date_needed"])): Date("M d, Y");
				$post["section"] = (isset($post["section"]) && $post["section"] !== "other")? $post["section"]: "other section";
				
				$post["urgent_type"] = (isset($post["urgent_type"]) && $post["urgent_type"])? $post["urgent_type"]: "Not Urgent";
				$post['date_received'] =(isset($post['date_received']) && $post['date_received']) ? $post['date_received'] : null;
				$tempDate = (isset($post["urgency_date"]) && $post["urgency_date"])? $post["urgency_date"]: "0000-00-00";
				$tempUrgency = $post["urgent_type"];
				switch($tempUrgency){
					case "Safety":
					case "Stop Operation": $tempDate = date("Y-m-d"); break;
					case "Last Item": $tempDate = date("Y-m-d", strtotime("+2 days")); break;
					default: $tempDate = (isset($post["urgency_date"]) && $post["urgency_date"])? $post["urgency_date"]: "0000-00-00";
				}
				$post["urgency_date"] = date("Y-m-d", strtotime($tempDate));

				$post["status"] = "FOR VERIFICATION"; // -> original source code
				// $post["status"] = "FOR CANVASSING";

				$otherSection = (isset($post["other_section"]) && $post["other_section"])? $post["other_section"]: array();
				if(is_array($otherSection) && count($otherSection) > 0){
					$post["other_section"] = serialize($post["other_section"]);
				}

				$employeeData = $this->core_layout->getEmployeeData($post["prepared_by"]);
				if(isset($employeeData["company_id"]) && $employeeData["company_id"]){
					$post["domain_code"] = $employeeData["company_id"];
					$post["email_of_log_user"] = (isset($employeeData["email"]) && $employeeData["email"])? $employeeData["email"]: "NO EMAIL ADDRESS";
				}

				$inserted = $this->db->insert($this->mrsHeadTable, $post);
				if($inserted){
					$tempId = $this->db->insert_id();
					$this->insertTempRequestItems($tempId, $loggedId);

					$this->sendTelegram($tempId);

					$employeeId = $this->core_layout->getCurrentEmployeeId();
					$ndata = array();
					$ndata["mrshead_id"] = $tempId;
                    $ndata["notification"] = "Requested item Successfully saved!";
                    $ndata["type"] = "save";
                    $ndata["employee_id"] = $employeeId;
					$this->db->insert($this->requestLogTable, $ndata);

					$resultset["response"] = true;
					$resultset["created_id"] = $tempId;
				}else{
					$resultset["response"] = false;
					$resultset["toastr_msg"] = "Failed to save request item";
				}
			}else{
				$resultset["response"] = false;
				$resultset["toastr_msg"] = "RS Number already in use!";
			}
		}else{
			$resultset["response"] = false;
			$resultset["toastr_msg"] = "No post data found!";
		}

		return $resultset;
	}

	function checkMrsControlNoExist($rsno=null){
		if($rsno){
			$query = $this->db->get_where($this->mrsHeadTable, array("mrscontrolno"=>$rsno));
			if($query->num_rows() > 0){
				return true;
			}else{
				return false;
			}
		}else{
			return false;
		}
	}

	function insertTempRequestItems($id=null, $loggedId=null){
		if($id && $loggedId){
			$qTemp = $this->db->get_where($this->mrsHeadTable, array("id"=>$id));
			if($qTemp->num_rows() == 1){
				$tempRow = $qTemp->row();
				$query = $this->db->get_where($this->tempTable, array("user_id"=>$loggedId));
				if($query->num_rows() > 0){
					foreach ($query->result() as $key => $value) {
						$rowData = array();
						$rowData["mrshead_id"] = $id;
						$rowData["description"] = $value->item_name;
						$rowData["itemcode"] = $value->itemcode;
						$rowData["item_id"] = $value->item_id;
						$rowData["requested_qty"] = $value->qty;
						$rowData["uom"] = $value->unit;
						$rowData["category"] = $value->category;
						$rowData["urgent"] = (isset($tempRow->isUrgent) && $tempRow->isUrgent == "1")? "Urgent": "Regular";
						if(isset($tempRow->urgent_type) && $tempRow->urgent_type){
							$rowData["urgent_type"] = $tempRow->urgent_type;
						}
						if(isset($tempRow->urgency_date) && $tempRow->urgency_date){
							$rowData["date_needed"] = Date("Y-m-d", strtotime($tempRow->urgency_date));
						}
						$rowData["specs"] = $value->specification;
						$rowData["itemStatus"] = "FOR VERIFICATION"; // -> original source code
						// $rowData["itemStatus"] = "FOR CANVASSING";
	
						$data = $this->db->insert($this->table, $rowData);
					}
				}
			}
		}
	}

	function getModalRequest($id=null){
		$resultset = array();
		$url = ($id && $id !== 0)? site_url("mrsdetails/add_request_item"): site_url("mrsdetails/temp_add_request_item");
		$html = $this->load->view("request_item/modal/add_request_item", array("form_url"=>$url, "id"=>$id), true);

		$resultset["response"] = true;
		$resultset["html"] = $html;
		return $resultset;
	}

	function get_datatables()
	{
		$this->db->from($this->table);
		$query = $this->db->get();
		return $query->result();
	}

	function get_datatables_list($id)
	{
		$this->db->from($this->table);
		$this->db->where('id',$id);
		$query = $this->db->get();
		return $query->result();
	}

	function get_datatables_list_mrshead($id)
	{
		$this->db->from($this->table);
		$this->db->where('mrshead_id', $id);
		$this->db->where('itemStatus !=', 'Done PO');
		$query = $this->db->get();
		return $query->result();
	}

	function get_datatables_list_mrshead_print($id)
	{
		$this->db->select('d.requested_qty,d.description,d.specs,d.itemStatus,u.code,i.barcode,i.item_description');
		$this->db->from('mrsdetails d');
		$this->db->join('uom u', 'd.uom = u.id', 'left');
		$this->db->join('inventoryitems i', 'i.id = d.itemcode', 'left');
		$this->db->where('mrshead_id',$id);
		$query = $this->db->get();
		return $query->result();
	}


	function get_by_id_in_assetdb($id)
	{
		$this->db->select('d.*,d.id as mrsdetails_id,a.*,a.id as assetid, d.specs as mrs_specs,a.specs as asset_specs');
		$this->db->from('mrsdetails d');
		$this->db->join('gccasset.assets a', 'd.itemcode = a.assetacode', 'left');
		$this->db->where('d.id',$id);
		$query = $this->db->get();
		return $query->row();
	}


	function count_filtered()
	{
		$this->db->from($this->table);
		$query = $this->db->get();
		return $query->num_rows();
	}

	function count_filtered_by_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('id',$id);
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all()
	{
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}

	public function count_all_by_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('id',$id);
		return $this->db->count_all_results();
	}

	public function get_by_id($id)
	{
		$this->db->from('mrsdetails');
		$this->db->where('id',$id);
		$query = $this->db->get();
		return $query->row();
	}

	public function get_by_rs($id)
	{
		$this->db->from('mrshead');
		$this->db->where('mrscontrolno',$id);
		$query = $this->db->get();
		return $query->row();
	}

	public function get_by_id_2($id)
	{
		$this->db->from('mrsdetails');
		$this->db->where('mrshead_id',$id);
		$query = $this->db->get();
		return $query->result();


		/*$this->db->select('if(c.isAwarded=1, (m.requested_qty,m.uom,m.description,m.specs,s.supplier_name),'."'".') ');
		$this->db->from('mrsdetails m');
		$this->db->join('canvasedsuppliers c', 'm.id = c.mrsdetailid', 'left');
		$this->db->join('suppliers s', 'c.supplierid = s.id', 'left');
		$this->db->where('m.mrshead_id',$id);
		$query = $this->db->get();
		return $query->result();*/
	}

	public function save($data)
	{
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}

	public function update($where, $data, $status = null)
	{
		$query = $this->db->update($this->table, $data, $where);

		if($query){
			if(!isset($where['itemStatus'])){
				$ndata = array();
				$userId = $this->core_layout->getUserId();
	
				$headId = $this->db->get_where($this->table, $where)->row();
				$rs = $this->db->get_where($this->mrsHeadTable, array('id' => $headId->mrshead_id))->row();
	
				if($status == null && empty($status)){
					$ndata['module'] = 'Canvass';
					$ndata['type'] = 'update';
		
					$ndata['msg'] = "Successfully updated requested item to `$data[itemStatus]` with RS # `$rs->mrscontrolno`";
					$ndata['created_by'] = $userId;
		
					$this->db->insert('gccmrs.masterfile_logs', $ndata);
				}
			}
		}
		return $this->db->affected_rows();
	}

	public function delete_by_id($id)
	{
		$this->db->where('id', $id);
		$this->db->delete($this->table);
	}

	public function Hold()
	{
		$this->db->from($this->table);
		$this->db->where('itemStatus',"hold");
		return $this->db->count_all_results();
	}

	public function Cancel()
	{
		$this->db->from($this->table);
		$this->db->where('itemStatus',"cancel");
		return $this->db->count_all_results();
	}

	public function Award()
	{
		$this->db->from($this->table);
		$this->db->where('itemStatus',"approved");
		return $this->db->count_all_results();
	}

	public function get_approved_pr()
	{
		/*$this->db->from($this->table);
		$this->db->where('itemStatus','PR APPROVED');
		$this->db->where('itempo',null);*/

		/*$this->db->from('pr_head');
		$this->db->where('pr_status','PR APPROVED');
		return $this->db->count_all_results();*/

		$this->db->select('b.*,b.id as body_id,h.*,h.id as head_id');
		$this->db->from('pr_body b');
		$this->db->join('pr_head h', 'b.pr_id = h.id');
		$this->db->where('h.pr_status','PR APPROVED');
		$this->db->where('b.itemstatus','Approved');
		return $this->db->count_all_results();
	}

	public function get_receiving_items()
	{
		$this->db->from($this->table);
		$this->db->where('itemStatus','PR APPROVED');
		$this->db->where('itempo !=',null);
		return $this->db->count_all_results();
	}

	public function get_pending_items(){
		// $this->db->from('mrsdetails b');
		// $this->db->join('mrshead h', 'b.mrshead_id = h.id');
		// $this->db->join('itemsupplier i', 'b.id = i.mrsdetailid', 'left');

		// $this->db->group_start();
		// 	$this->db->where('b.itemStatus','PENDING');
		// 	$this->db->or_where('b.itemStatus','FOR CANVASSING');
		// $this->db->group_end();

		// $this->db->group_by("b.id, h.id");
		$this->db->from('mrsdetails');
		$this->db->where('itemStatus', 'FOR CANVASSING');
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function get_canvassed_items()
	{
		$hasPrivilege = $this->core_layout->getUserPrivilege("mrs_view_cnvass_sheet");
		$this->db->from('mrsdetails b');		
		$this->db->join('mrshead h', 'b.mrshead_id = h.id');	
		$this->db->join('itemsupplier i', 'b.id = i.mrsdetailid', 'left');
		$this->db->where('itemStatus','CANVASSED');
		if($hasPrivilege == false){
			$this->db->group_start();
			$this->db->where("h.prepared_by", $this->core_layout->getCurrentEmployeeId());
			$this->db->or_where("h.created_by", $this->core_layout->getUserId());
			$this->db->group_end();
		}
		$this->db->group_by("b.id, h.id");
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function get_awarded_items()
	{
		$this->db->from('mrsdetails b');
		$this->db->join('mrshead h', 'b.mrshead_id = h.id');
		$this->db->join('itemsupplier i', 'b.id = i.mrsdetailid', 'left');
		$this->db->where('itemStatus','AWARDED');
		$this->db->group_by("b.id, h.id");
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function get_cancelled_items()
	{
		$this->db->from($this->table);
		$this->db->where('itemStatus','CANCELLED');
		return $this->db->count_all_results();
	}

	public function get_pending_pr()
	{
		/*$this->db->from($this->table);
		$this->db->where('itemStatus','PENDING PR');*/
		/*$this->db->from('pr_head');
		$this->db->where('pr_status','Pending PR');		
		return $this->db->count_all_results();*/

		$this->db->select('b.*,b.id as body_id,h.*,h.id as head_id');
		$this->db->from('pr_body b');
		$this->db->join('pr_head h', 'b.pr_id = h.id');
		$this->db->where('h.pr_status','PO For Approval');
		$query = $this->db->get();
		//return $query->result();
		return $this->db->count_all_results();
	}

	public function get_hold_pr()
	{
		//$this->db->from($this->table);
		$this->db->from('pr_head');
		$this->db->where('pr_status','PR HOLD');
		return $this->db->count_all_results();
	}

	public function get_pending_pr2()
	{
		$this->db->from('pr_head');
		$this->db->where('pr_status','PO For Approval');
		return $this->db->count_all_results();
	}

	public function get_approved_pr2()
	{
		$this->db->from('pr_head');
		$this->db->group_start();
		$this->db->where('pr_status','Approved PR');
		$this->db->or_where('pr_status','Approved PO');
		$this->db->group_end();
		return $this->db->count_all_results();
	}

	public function get_done_po()
	{
		$this->db->from('pr_head');
		$this->db->where('pr_status','Done PO');
		return $this->db->count_all_results();
	}

	public function get_received_items()
	{
		$this->db->from($this->table);
		$this->db->where('itemStatus','Receive');
		return $this->db->count_all_results();
	}

	public function get_hold_items()
	{
		$this->db->from('gccmrs.pr_body');
		$this->db->where('itemstatus','Hold');
		return $this->db->count_all_results();
	}

	public function get_disapproved_items()
	{
		$this->db->from('gccmrs.pr_body');
		$this->db->where('itemstatus','Disapproved');
		return $this->db->count_all_results();
	}

	public function get_overdue_items()
	{
		$cdate = date("Y-m-d");

		$this->db->from($this->table);
		$this->db->where('itemStatus !=',"CANCELLED");
		$this->db->where('date_needed <', $cdate);
		$this->db->where('itempr', NULL);
		$query = $this->db->get();

		return $query->num_rows();
	}

	public function getLastSupplierx($supplier)
	{
		/*$this->db->limit(1);
		$this->db->from('itemsupplier');
		$this->db->like('s1item',$supplier);
		$this->db->or_like('s2item',$supplier);
		$this->db->or_like('s3item',$supplier);
		$this->db->or_like('s4item',$supplier);
		$this->db->or_like('s5item',$supplier);
		$this->db->order_by('id','desc');
		$query = $this->db->get();
		return $query->result();*/
 //$query = $this->db->query("CALL dashboard1(".'"'.$period.'","'.$domain.'"'.")");
		$res = preg_replace("/[^a-zA-Z]/", " ", $supplier);
		$query = $this->db->query("CALL getSuggested('".$res."')");
		$res = $query->result();
		$query->next_result();
		$query->free_result();
	 return $res;
		/*SELECT * FROM `itemsupplier` where s1item like "%BATTERY CHARGER%" or s2item like "%BATTERY CHARGER%"or s3item like "%BATTERY CHARGER%"or s4item like "%BATTERY CHARGER%"or s5item like "%BATTERY CHARGER%" order by id desc limit 1*/
	}

	function generateReferenceNumber(){
        $refid = 1;
        $data1 = $this->refno->get_values($refid);
        $data  = array();
        $nv;
        $dr;
        $getrefno = '';

        if($data1==null){
			$last_month_of_the_day = date('l jS F', strtotime("next month last day + 1 day"));
			$newDateReset = date("Y-m-d", strtotime($last_month_of_the_day));
			$today = date("Y-m-");
			$newValue = str_pad(1, 4, "0", STR_PAD_LEFT);
			$newunique =$newValue;
			$data = array(
				'NextValue' => 1,
				'DateReset' => $newDateReset,
				'CurrentValue' => $newunique
			);
			$insert = $this->refno->save($data);
			return $newunique;
        }else{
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

            $x = $nv;
            $x++;

            if ($currentDate2 == $dr){
                $newCounter              = 1;
                $newValue                = str_pad($newCounter, 4, "0", STR_PAD_LEFT);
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
                    $unique = $v;
                    $updateEntry = array(
                            'NextValue' => $x,
                            'CurrentValue' => $unique
                    );
                    $getrefno = $unique;
                    $this->refno->update(array('id' => '1'), $updateEntry);
            }

            return $getrefno;
        }
	}
	
	public function getRsCanvassImage($id=null){
		$resultset = array();
		if($id){
			$images = array();
			$temp = $this->db->get_where($this->attachmentTable, array("mrsdetail_id"=>$id));
			if($temp->num_rows() > 0){
				foreach($temp->result() as $kk => $vv){
					$tempImage = explode("/", $vv->filename);
					if(count($tempImage) == 2){
						$tempThumbnail = $tempImage[0]."/thumbnails/".$tempImage[1];
						$tempPath = "./uploads/files/images/attachments/{$vv->filename}";
						if(file_exists($tempPath)){
							$tempRow = array();
							$tempRow["image"] = base_url("uploads/files/images/attachments/{$vv->filename}");
							$tempRow["thumbnail"] = base_url("uploads/files/images/attachments/{$tempThumbnail}");
							$tempRow["description"] = $tempImage[1];
							$tempRow["set_id"] = $vv->mrsdetail_id;
							$images[] = $tempRow;
						}
					}
				}
			}
			if($images && count($images) > 0){
				$resultset["response"] = true;
				$resultset["images"] = $images;
			}else{
				$resultset["response"] = false;
			}
		}else{
			$resultset["response"] = false;
		}
		return $resultset;
	}

	public function getMrsHead($id){
		$result = array();

		$this->db->select("a.*, CONCAT(c.lastname, ', ',c.firstname, ' ', c.middlename) AS created_by, CONCAT(d.lastname, ', ', d.firstname, ' ', d.middlename) AS prepared_by");
		$this->db->join('gccmaster.tblusers b', 'b.id = a.created_by', 'LEFT');
		$this->db->join('gccmaster.tblemployees c', 'c.id = b.emp_id', 'LEFT');
		$this->db->join('gccmaster.tblemployees d', 'd.id = a.prepared_by', 'LEFT');
		$this->db->from($this->mrsHeadTable.' a');
		$this->db->where('a.id', $id);
		$query = $this->db->get();

		if($query->num_rows() > 0){
			$result = $query->row();
		}

		return $result;
	}

	public function getMrsDetails($id){
		$result = array();

		$this->db->where('mrshead_id', $id);
		$this->db->from($this->table);
		$query = $this->db->get();

		if($query->num_rows() > 0){
			$result = $query->result();
		}

		return $result;
	}

	public function sendTelegram($id){
		$mrshead = $this->getMrsHead($id);
		$mrsdetails = $this->getMrsDetails($id);
		$count = 1;
		if($mrshead && $mrsdetails){
			$telegram_msg = '';
			$telegram_msg .= '<b>RS #</b>: '.strtoupper($mrshead->mrscontrolno).chr(10);
			$telegram_msg .= '<b>RS Date</b>: '.strtoupper($mrshead->date_needed).chr(10);
			$telegram_msg .= '<b>Purpose: </b>'.strtoupper($mrshead->purpose).chr(10);
			$telegram_msg .= '<b>Reason: </b>'.strtoupper($mrshead->purpose_reason).chr(10);
			if($mrshead->isUrgent == 1){
				$telegram_msg .= '<b>Urgency: </b>'.'URGENT'.chr(10);
				$telegram_msg .= '<b>Urgency Type: </b>'.strtoupper($mrshead->urgent_type).chr(10);
			}else{
				$telegram_msg .= '<b>Urgency: </b>'.'REGULAR'.chr(10);
			}
			$telegram_msg .= '<b>Date Needed: </b>'.strtoupper(date('M d, Y', strtotime($mrshead->urgency_date))).chr(10);
			
			if($mrshead->boqm_id != 0){
				$telegram_msg .= '<b>BOQ / BOM Project Site: </b>'.strtoupper($this->boqm->getBoqmSite($mrshead->boqm_id)).chr(10);
			}
	
			$telegram_msg .= '<b>Company: </b>'.strtoupper($mrshead->project).chr(10);
			if($mrshead->other_project){
				$telegram_msg .= '<b>Other Project: </b>'.strtoupper($mrshead->other_project).chr(10);
			}
	
			if(is_numeric($mrshead->section)){
				$telegram_msg .= '<b>Project: </b>'. strtoupper($this->getSection($mrshead->section)->desc).chr(10);
			}else{
				$telegram_msg .= '<b>Project: </b> OTHER PROJECT'.chr(10);
			}
			if($mrshead->other_section && $mrshead->other_section != ''){

				if(@unserialize($mrshead->other_section)){
					$_other_sections = '';
					$_sections = @unserialize($mrshead->other_section);
					$_section_count = count($_sections);
					$tempcount = 1;
					foreach($_sections as $section){
						$_temps = $tempcount++;
						$_tempcount = $_section_count > 1 && $_temps++ != $_section_count ? '; ' : '';
						$_other_sections .= strtoupper($this->getSection($section)->desc).$_tempcount;
					}
					$telegram_msg .= '<b>Other Project: </b>'.$_other_sections.chr(10);
				}else{
					$telegram_msg .= '<b>Other Project: </b>'.strtoupper($mrshead->other_section).chr(10);
				}
			}
	
			$telegram_msg .= '<b>Delivery Location: </b>'.strtoupper($mrshead->delivery_location).chr(10);
			if($mrshead->other_location){
				$telegram_msg .= '<b>Other Location: </b>'.strtoupper($mrshead->other_location).chr(10);
			}
	
			$telegram_msg .= '<b>Date Created: </b>'.strtoupper(date('M d, Y', strtotime($mrshead->created_dt))).chr(10);
	
			$telegram_msg .= '<b>Requested By: </b>'.strtoupper($mrshead->prepared_by).chr(10);
			$telegram_msg .= '<b>Created By: </b>'.strtoupper($mrshead->created_by).chr(10);
	
			$telegram_msg .= ' '.chr(10);
	
			$telegram_msg .= '<b>Requested Item(s)</b>'.chr(10);
			foreach($mrsdetails as $row){
				$telegram_msg .= '<b>Itemcode: </b>'.strtoupper($row->itemcode).chr(10);
				$telegram_msg .= '<b>Item: </b>'.strtoupper($row->description).chr(10);
				$telegram_msg .= '<b>UOM: </b>'.strtoupper($row->uom).chr(10);
	
				if($mrshead->boqm_id == 0){
					$telegram_msg .= '<b>Requested Quantity: </b>'.strtoupper($row->requested_qty).chr(10);
				}else{
					$qty = $this->getSelect2BoqmItem($mrshead->boqm_id, $row->item_id);
					$telegram_msg .= '<b>Requested Quantity: </b>'.$qty->purchased_qty.'/'.$qty->requested_qty.'/'.$qty->balance_qty.chr(10);
				}
				$count++;
	
				if($count > 1){
					$telegram_msg .= ' '.chr(10);
				}
			}
	
			if($this->telegram_config_if_exist('Request Item', 'count') > 0){
				$this->telegram($telegram_msg);
			}
	
			return true;
		}else{
			return false;
		}
	
	}

	public function telegram_config_if_exist($module, $data){
		$this->db->where("module",$module);
		$this->db->where('is_archived', 0);
		$telegram_details = $this->db->get("gccmrs.telegram_config");
		$details = $telegram_details->row();
		$count = $telegram_details->num_rows();
		if($data == 'count'){
			return $count;
		}else{
			return $details;
		}
	}

	public function telegram($msg){
		try {
			$data = $this->telegram_config_if_exist('Request Item', 'data');
			if($data){
				$telegrambot=$data->telegram_token_id;
				$telegramchatid= $data->chat_id;
				$url='https://api.telegram.org/bot'.$telegrambot.'/sendMessage';$data=array('chat_id'=>$telegramchatid,'text'=>$msg,'parse_mode'=>'html');
				$options=array('http'=>array('method'=>'POST','header'=>"Content-Type:application/x-www-form-urlencoded\r\n",'content'=>http_build_query($data),'ignore_errors'=>true),);
				$context=stream_context_create($options);
				$result=file_get_contents($url,false,$context);
				return $result;
			}else{
				return false;
			}
			
		} catch (Exception $e) {
			return false;
		}
	}

	public function telegram_personnel($id, $msg){
		$telegram_data = $this->telegram_config_if_exist('Request Item', 'data');

		$telegramchatid= $id;
		$url='https://api.telegram.org/bot'.$telegram_data->telegram_token_id.'/sendMessage';$data=array('chat_id'=>$telegramchatid,'text'=>$msg,'parse_mode'=>'html');
		$options=array('http'=>array('method'=>'POST','header'=>"Content-Type:application/x-www-form-urlencoded\r\n",'content'=>http_build_query($data),'ignore_errors'=>true),);
		$context=stream_context_create($options);
		$result=file_get_contents($url,false,$context);
		return $result;
	}

	public function getTelegramId($id){
		return -880743313;
	}

	public function sendTelegramToPersonnel($id, $telegram_msg){
		$emp_chat_id = $this->getTelegramId(1);
		$this->telegram_personnel($emp_chat_id, $telegram_msg);
	}

	public function getSection($id){
		$this->db->select('desc');
		$this->db->from('gccmrs.section');
		$this->db->where('id', $id);
		$query = $this->db->get();

		// return $query->row()->desc;
		return $query->row();
	}

	public function getSelect2BoqmItem($id, $item_id){
		$result = array();
		$select = 'MAX(b.item_id) as max_id, a.qty, FORMAT(a.qty, 0) as max_qty,
			IF(b.itemStatus = "Done PO", IFNULL(a.qty - SUM(b.requested_qty), a.qty), FORMAT(a.qty, 2)) as balance_qty, IF(b.itemStatus = "Done PO", IFNULL(FORMAT(SUM(b.requested_qty),2), 0), 0) as purchased_qty, FORMAT(b.requested_qty, 2) as requested_qty';

		$this->db->select($select);
		$this->db->where('a.boqm_id', $id);
		$this->db->where('a.item_id', $item_id);
		$this->db->group_by('a.item_id');

		$this->db->from('boqm_item a');
		$this->db->join('mrshead c', 'c.boqm_id = a.boqm_id', 'LEFT');
		$this->db->join('mrsdetails b', "b.mrshead_id = c.id AND b.item_id = a.item_id", 'LEFT');
		$query = $this->db->get();

		return $query->row();
	}

	public function get_for_verification_items() {
		$this->db->from($this->table);
		$this->db->where('itemStatus','FOR VERIFICATION');
		return $this->db->count_all_results();
	}
}
