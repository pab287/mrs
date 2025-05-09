<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Request_item_m extends CI_Model {
	private $privilegeNames = array();
	private $sessionId = 0;
	private $mrsdetailsTable = "gccmrs.mrsdetails";
	private $mrsheadTable = "gccmrs.mrshead";
	private $sectionTable = "gccmrs.section";
	private $conversationTable = "gccmrs.conversation";
	private $requestLogTable = 'gccmrs.request_item_log';
	private $boqmTable = 'gccmrs.boqm';
	private $boqmUsersTable = 'gccmrs.boqm_users';

	function __construct(){
		parent::__construct();

		$session_data = $this->session->userdata('logged_in');
		if($session_data){
			$this->sessionId = $session_data["id"];
			$privileges = $session_data['privileges'];
			if($privileges){
				foreach($privileges as $priv){ $this->privilegeNames[] = $priv->privilege_name; }
			}
		}
	}

	function getRequestItem($status = null){
		$get = $this->input->get();
		$limit = (isset($get["limit"]) && $get["limit"])? $get["limit"]: 10;
		$offset = (isset($get["offset"]) && $get["offset"])? $get["offset"]: 0;
		$filter = (isset($get["advanced_filter"]) && $get["advanced_filter"])? $get["advanced_filter"]: array();
		$filter = (isset($get["search"]) && $get["search"])? array("all"=>$get["search"]): $filter;
		$sort = (isset($get["sort"]) && $get["sort"])? $get["sort"]: "id";
		$order = (isset($get["order"]) && $get["order"])? $get["order"]: "DESC";

		$resultset = array();

		$allPost = array();
		$allPostCount = 0;
		$allPostNoFilterCount = 0;
		
		$status = str_replace("%20", " ", $status);

		if($filter){
			$allPost = $this->get_all_searched_post($limit, $offset, $filter, $sort, $order, $status);
			$allPostCount = $this->get_all_searched_count($filter, $status);
			$allPostNoFilterCount = $this->get_all_searched_count($filter, $status);
		}else{
			$allPost = $this->get_all_post($limit, $offset, $sort, $order, $status);
			$allPostCount = $this->get_all_post_count($status);
			$allPostNoFilterCount = $this->get_all_post_count($status);
		}

		if(count($allPost) > 0){
			$resultset["rows"] = $allPost;
			$resultset["total"] = $allPostCount;
			$resultset["totalNotFiltered"] = $allPostNoFilterCount;
		}else{
			$resultset["rows"] = array();
			$resultset["total"] = 0;
			$resultset["totalNotFiltered"] = 0;
		}

		$resultset["search_filter"] = $filter;
		return $resultset;
	}

	function get_all_post($limit=10, $offset=0, $sort="id", $order="DESC", $status = null){
		$cdate = date('Y-m-d');
		// $employeeId = $this->core_layout->getCurrentEmployeeId();
		$userId = $this->core_layout->getUserId();
		$sortOrder = array(
			"id"=>"b.id",
			"mrscontrolno"=>"h.mrscontrolno",
			"mrsnumber"=>"h.mrsnumber",
			"description"=>"b.description",
			"uom"=>"b.uom",
			"project_desc"=>"x.desc",
			"category"=>"b.category",
		);

		$tempSorting = (isset($sortOrder[$sort]) && $sortOrder[$sort])? $sortOrder[$sort]: "h.id";
		$sqlSelect = "b.served_qty, b.rr, h.cancelled_reason, b.date_needed, b.description, b.update_po_dt, IF(b.edited_qty = 0, b.requested_qty, b.edited_qty) as requested_qty, b.uom, b.itemStatus as status, ";
		$sqlSelect .= "b.itempr, b.itempo, b.category, b.id as body_id, CONCAT(prep1.lastname, ', ',prep1.firstname, ' ', prep1.middlename) AS created_by, ";
		$sqlSelect .= "x.desc as project_desc, h.domain_code, h.pono, i.prno, h.mrsnumber, ";
		$sqlSelect .= "CONCAT(prep0.lastname, ', ',prep0.firstname, ' ', prep0.middlename) AS prepared_by, h.id, h.date_requested, ";
		$sqlSelect .= "h.mrscontrolno, h.date_needed as requested_date, i.s1amount, i.s2amount, i.s3amount, i.s4amount, i.s5amount, ";
		$sqlSelect .= "i.s1name, i.s2name, i.s3name, i.s4name, i.s5name, ";
		$sqlSelect .= "i.s1isawarded, i.s2isawarded, i.s3isawarded, i.s4isawarded, i.s5isawarded, ";
		$sqlSelect .= "IFNULL(IF(h.section = 'other section', IFNULL(h.section, h.other_section), IF(h.section > 0, s.desc, h.section)), h.section) as section";

		$this->db->select($sqlSelect);
		$this->db->from('mrsdetails b');
		$this->db->join('mrshead h', 'b.mrshead_id = h.id', "LEFT");
		$this->db->join('itemsupplier i', 'b.id = i.mrsdetailid', "LEFT");
		$this->db->join('project x', 'x.code = h.project', "LEFT");
		$this->db->join('gccmaster.tblemployees prep0', 'prep0.id = h.prepared_by', "LEFT");
		$this->db->join('gccmaster.tblusers user1', 'user1.id = h.created_by', "LEFT");
		$this->db->join('gccmaster.tblemployees prep1', 'prep1.id = user1.emp_id', "LEFT");
		$this->db->join('section s', 's.id = h.section', "LEFT");
		// $this->db->join('boqm boqm', 'boqm.id = h.boqm_id', "LEFT");
		// $this->db->join('boqm_users bs', 'bs.boqm_id = boqm.id', "LEFT");

		if ($status) {
			if ($status != 'OVERDUE') {
				$this->db->where('b.itemStatus', $status);
			} else {
				$this->db->where('b.itemStatus !=', 'CANCELLED');
				$this->db->where('b.date_needed <', $cdate);
				$this->db->where('b.itempr', NULL);
			}
		}

		if(in_array("view_own_request", $this->privilegeNames)){
			$this->db->where("h.created_by", $this->sessionId);
			// $this->db->or_where('bs.user_id', $userId);
		}

		$this->db->limit($limit, $offset);
		/*** $this->db->order_by('h.mrscontrolno','desc'); ***/
		$this->db->order_by($tempSorting, $order);
		// $this->db->group_by(array('b.itemcode', 'b.itemStatus'));
		if ($status && $status != 'CANCELLED') {
			$this->db->group_by(array('b.itemcode', 'b.itemStatus'));
		}

		$query = $this->db->get();
		if($query->num_rows() > 0){ return $query->result(); }
		else{ return array(); }
	}

	function get_all_searched_count($filter = array(), $status = null){
		// $employeeId = $this->core_layout->getCurrentEmployeeId();
		$userId = $this->core_layout->getUserId();
		$resultTotal = 0;
		$cdate = date('Y-m-d');

		if($filter){
			if(isset($filter["all"]) && $filter["all"]){
				$tempSearch = $filter["all"];
				$arrLikeFields = array("h.mrsnumber", "h.mrscontrolno", "h.pono", "i.prno", "b.description", "b.itemStatus", "b.rr", "x.code", "s1.desc", "r1.lastname", "r1.firstname", "e1.lastname", "e1.firstname");
				$this->db->select("b.id");
				$this->db->from('mrsdetails b');
				$this->db->join('mrshead h', 'b.mrshead_id = h.id', 'left');
				$this->db->join('itemsupplier i', 'b.id = i.mrsdetailid', 'left');
				$this->db->join('project x', 'x.code = h.project', 'left');
				$this->db->join('section s1', 's1.id = h.section AND s1.parent_id = 0', 'left');
				$this->db->join('gccmaster.tblemployees r1', 'r1.id = h.prepared_by', 'left');
				$this->db->join('gccmaster.tblemployees e1', 'e1.id = h.encoded_by', 'left');
				// $this->db->join('boqm boqm', 'boqm.id = h.boqm_id', "LEFT");
				// $this->db->join('boqm_users bs', 'bs.boqm_id = boqm.id', "LEFT");

				if ($status) {
					if ($status != 'OVERDUE') {
						$this->db->where('b.itemStatus', $status);
					} else {
						$this->db->where('b.itemStatus !=', 'CANCELLED');
						$this->db->where('b.date_needed <', $cdate);
						$this->db->where('b.itempr', NULL);
					}
				}

				if(in_array("view_own_request", $this->privilegeNames)){
					$this->db->where("h.created_by", $this->sessionId);
					// $this->db->or_where('bs.user_id', $userId);
				}
				
				$this->db->group_by(array('b.itemcode', 'itemStatus'));
				$this->db->group_start();
				foreach ($arrLikeFields as $key => $value) {
					if($key == 0){ $this->db->like($value, $tempSearch, "both"); }
					else{ $this->db->or_like($value, $tempSearch, "both"); }
				}
				$this->db->group_end();
				$query = $this->db->get();

				$resultTotal = $query->num_rows();
			}else{
				$arrFields = array();
				foreach($filter as $key => $value){
					if(($key == "mrsnumber" || $key == "mrscontrolno" || $key == "pono" || $key == "prno") && $value){ $arrFields["h.{$key}"] = $value; }
					if(($key == "description" || $key == "itemStatus" ||$key == "rr" || $key == 'category') && $value){ $arrFields["b.{$key}"] = $value; }
					if($key == "project" && $value){ $arrFields["x.code"] = $value; }
				}

				if($arrFields){
					$arrLikeDescription = "";
					if(isset($arrFields["b.description"]) && $arrFields["b.description"]){
						$arrLikeDescription = $arrFields["b.description"];
						unset($arrFields["b.description"]);
					}

					$this->db->select("b.id");
					$this->db->from('mrsdetails b');
					$this->db->join('mrshead h', 'b.mrshead_id = h.id', 'left');
					$this->db->join('itemsupplier i', 'b.id = i.mrsdetailid', 'left');
					$this->db->join('project x', 'x.code = h.project', 'left');
					$this->db->join('boqm boqm', 'boqm.id = h.boqm_id', "LEFT");
					// $this->db->join('boqm_users bs', 'bs.boqm_id = boqm.id', "LEFT");
					if(in_array("view_own_request", $this->privilegeNames)){
						$this->db->where("h.created_by", $this->sessionId);
						// $this->db->or_where('bs.user_id', $userId);
					}

					if ($status && $status != 'CANCELLED') {
						$this->db->group_by(array('b.itemcode', 'b.itemStatus'));
					}

					$this->db->where($arrFields);
					if($arrLikeDescription){ $this->db->like("b.description", $arrLikeDescription); }
					$query = $this->db->get();

					$resultTotal = $query->num_rows();
				}
			}

		}

		return $resultTotal;
	}

	function get_all_searched_post($limit=10, $offset=0, $filter = array(), $sort="id", $order="DESC", $status = null){
		// $employeeId = $this->core_layout->getCurrentEmployeeId();
		$userId = $this->core_layout->getUserId();
		$cdate = date('Y-m-d');

		$searchFilterIds = $this->search_filter($filter);
		$sortOrder = array(
			"id"=>"b.id",
			"mrscontrolno"=>"h.mrscontrolno",
			"mrsnumber"=>"h.mrsnumber",
			"description"=>"b.description",
			"uom"=>"b.uom",
			"project_desc"=>"x.desc",
			"category"=>"b.category",
		);
		$tempSorting = (isset($sortOrder[$sort]) && $sortOrder[$sort])? $sortOrder[$sort]: "h.id";
		if($searchFilterIds){
			$sqlSelect = "b.served_qty, b.rr, h.cancelled_reason, b.date_needed, b.description, b.update_po_dt, IF(b.edited_qty = 0, b.requested_qty, b.edited_qty) as requested_qty, b.uom, b.itemStatus as status, ";
			$sqlSelect .= "b.itempr, b.itempo, b.category, b.id as body_id, CONCAT(prep1.lastname, ', ',prep1.firstname, ' ', prep1.middlename) AS created_by, ";
			$sqlSelect .= "x.desc as project_desc, h.domain_code, h.pono, i.prno, h.mrsnumber, ";
			$sqlSelect .= "CONCAT(prep0.lastname, ', ',prep0.firstname, ' ', prep0.middlename) AS prepared_by, h.id, h.date_requested, ";
			$sqlSelect .= "h.mrscontrolno, h.date_needed as requested_date, i.s1amount, i.s2amount, i.s3amount, i.s4amount, i.s5amount, ";
			$sqlSelect .= "i.s1name, i.s2name, i.s3name, i.s4name, i.s5name, ";
			$sqlSelect .= "i.s1isawarded, i.s2isawarded, i.s3isawarded, i.s4isawarded, i.s5isawarded, ";
			$sqlSelect .= "IFNULL(IF(h.section = 'other section', IFNULL(h.section, h.other_section), IF(h.section > 0, s.desc, h.section)), h.section) as section";

			$this->db->select($sqlSelect);
			$this->db->from('mrsdetails b');
			$this->db->join('mrshead h', 'b.mrshead_id = h.id', 'left');
			$this->db->join('itemsupplier i', 'b.id = i.mrsdetailid', 'left');
			$this->db->join('project x', 'x.code = h.project', 'left');
			$this->db->join('gccmaster.tblemployees prep0', 'prep0.id = h.prepared_by', 'left');
			$this->db->join('gccmaster.tblusers user1', 'user1.id = h.created_by', 'left');
			$this->db->join('gccmaster.tblemployees prep1', 'prep1.id = user1.emp_id', 'left');
			$this->db->join('section s', 's.id = h.section', "LEFT");
			// $this->db->join('boqm boqm', 'boqm.id = h.boqm_id', "LEFT");
			// $this->db->join('boqm_users bs', 'bs.boqm_id = boqm.id', "LEFT");
			$this->db->where_in("b.id", $searchFilterIds);

			if ($status) {
				if ($status != 'OVERDUE') {
					$this->db->where('b.itemStatus', $status);
				} else {
					$this->db->where('b.itemStatus !=', 'CANCELLED');
					$this->db->where('b.date_needed <', $cdate);
					$this->db->where('b.itempr', NULL);
				}
			}

			if(in_array("view_own_request", $this->privilegeNames)){
				$this->db->where("h.created_by", $this->sessionId);
				// $this->db->or_where('bs.user_id', $userId);
			}

			if ($status && $status != 'CANCELLED') {
				$this->db->group_by(array('b.itemcode', 'b.itemStatus'));
			}

			$this->db->limit($limit, $offset);
			$this->db->order_by($tempSorting, $order);

			$query = $this->db->get();
			if($query->num_rows() > 0){
				return $query->result();
			}else{
				return array();
			}
		}else{
			return array();
		}
	}

	function search_filter($filter=array()){
		$ids = array();

		if($filter){
			$arrFields = array();
			if(isset($filter["all"]) && $filter["all"]){
				$tempSearch = $filter["all"];
				$arrLikeFields = array("h.mrsnumber", "h.mrscontrolno", "h.pono", "i.prno", "b.description", "b.itemStatus", "b.rr", "x.code", "s1.desc", "r1.lastname", "r1.firstname", "e1.lastname", "e1.firstname");
				$this->db->select("b.id");
				$this->db->from('mrsdetails b');
				$this->db->join('mrshead h', 'b.mrshead_id = h.id', 'left');
				$this->db->join('itemsupplier i', 'b.id = i.mrsdetailid', 'left');
				$this->db->join('project x', 'x.code = h.project', 'left');
				$this->db->join('section s1', 's1.id = h.section AND s1.parent_id = 0', 'left');
				$this->db->join('gccmaster.tblemployees r1', 'r1.id = h.prepared_by', 'left');
				$this->db->join('gccmaster.tblemployees e1', 'e1.id = h.created_by', 'left');

				if(in_array("view_own_request", $this->privilegeNames)){
					$this->db->where("h.created_by", $this->sessionId);
				}
				
				$this->db->group_start();
				foreach ($arrLikeFields as $key => $value) {
					if($key == 0){ $this->db->like($value, $tempSearch, "both"); }
					else{ $this->db->or_like($value, $tempSearch, "both"); }
				}
				$this->db->group_end();
				$query = $this->db->get();

				if($query->num_rows() > 0){
					foreach($query->result() as $rs){
						$ids[] = $rs->id;
					}
				}
			}else{
				foreach($filter as $key => $value){
					if(($key == "mrsnumber" || $key == "mrscontrolno" || $key == "pono" || $key == "prno") && $value){ $arrFields["h.{$key}"] = $value; }
					if(($key == "description" || $key == "itemStatus" || $key == "rr" || $key == 'category') && $value){ $arrFields["b.{$key}"] = $value; }
					if($key == "project" && $value){ $arrFields["x.code"] = $value; }
					if($key == "section" && $value && is_numeric($value)){ $arrFields["h.section"] = $value; }
					if($key == "other_section" && $value && is_numeric($value)){ $arrFields["h.other_section"] = $value; }
				}

				if($arrFields){
					$arrLikeDescription = "";
					if(isset($arrFields["b.description"]) && $arrFields["b.description"]){
						$arrLikeDescription = $arrFields["b.description"];
						unset($arrFields["b.description"]);
					}

					$this->db->select("b.id");
					$this->db->from('mrsdetails b');
					$this->db->join('mrshead h', 'b.mrshead_id = h.id', 'left');
					$this->db->join('itemsupplier i', 'b.id = i.mrsdetailid', 'left');
					$this->db->join('project x', 'x.code = h.project', 'left');

					if(in_array("view_own_request", $this->privilegeNames)){
						$this->db->where("h.created_by", $this->sessionId);
					}

					$this->db->where($arrFields);
					if($arrLikeDescription){ $this->db->like("b.description", $arrLikeDescription); }
					$query = $this->db->get();

					if($query->num_rows() > 0){
						foreach($query->result() as $rs){
							$ids[] = $rs->id;
						}
					}
				}
			}
		}

		return $ids;
	}

	function get_all_post_count($status = null){
		// $employeeId = $this->core_layout->getCurrentEmployeeId();
		$userId = $this->core_layout->getUserId();
		$cdate = date('Y-m-d');

		$this->db->from('mrsdetails b');
		$this->db->join('mrshead h', 'b.mrshead_id = h.id', "LEFT");
		$this->db->join('itemsupplier i', 'b.id = i.mrsdetailid', "LEFT");
		$this->db->join('project x', 'x.code = h.project', "LEFT");
		// $this->db->join('boqm boqm', 'boqm.id = h.boqm_id', "LEFT");
		// $this->db->join('boqm_users bs', 'bs.boqm_id = boqm.id', "LEFT");

		if ($status) {
			if ($status != 'OVERDUE') {
				$this->db->where('b.itemStatus', $status);
			} else {
				$this->db->where('b.itemStatus !=', 'CANCELLED');
				$this->db->where('b.date_needed <', $cdate);
				$this->db->where('b.itempr', NULL);
			}
		}

		if(in_array("view_own_request", $this->privilegeNames)){
			$this->db->where("h.created_by", $this->sessionId);
			// $this->db->or_where('bs.user_id', $userId);
		}

		if ($status && $status != 'CANCELLED') {
			$this->db->group_by(array('b.itemcode', 'b.itemStatus'));
		}

		$query = $this->db->get();
		return $query->num_rows();
	}

	function get_all_post_backup_20230423($limit=10, $offset=0, $sort="id", $order="DESC"){
		$sortOrder = array(
			"id"=>"b.id",
			"mrscontrolno"=>"h.mrscontrolno",
			"mrsnumber"=>"h.mrsnumber",
			"description"=>"b.description",
			"uom"=>"b.uom",
			"project_desc"=>"x.desc",
			"category"=>"b.category",
		);

		$tempSorting = (isset($sortOrder[$sort]) && $sortOrder[$sort])? $sortOrder[$sort]: "h.id";
		$sqlSelect = "b.served_qty, b.rr, h.cancelled_reason, b.date_needed, b.description, b.update_po_dt, IF(b.edited_qty = 0, b.requested_qty, b.edited_qty) as requested_qty, b.uom, b.itemStatus as status, ";
		$sqlSelect .= "b.itempr, b.itempo, b.category, b.id as body_id, CONCAT(prep1.lastname, ', ',prep1.firstname, ' ', prep1.middlename) AS created_by, ";
		$sqlSelect .= "x.desc as project_desc, h.domain_code, h.pono, i.prno, h.mrsnumber, ";
		$sqlSelect .= "CONCAT(prep0.lastname, ', ',prep0.firstname, ' ', prep0.middlename) AS prepared_by, h.id, h.date_requested, ";
		$sqlSelect .= "h.mrscontrolno, h.date_needed as requested_date, i.s1amount, i.s2amount, i.s3amount, i.s4amount, i.s5amount, ";
		$sqlSelect .= "i.s1name, i.s2name, i.s3name, i.s4name, i.s5name, ";
		$sqlSelect .= "i.s1isawarded, i.s2isawarded, i.s3isawarded, i.s4isawarded, i.s5isawarded, ";
		$sqlSelect .= "IFNULL(IF(h.section = 'other section', IFNULL(h.section, h.other_section), IF(h.section > 0, s.desc, h.section)), h.section) as section";

		$this->db->select($sqlSelect);
		$this->db->from('mrsdetails b');
		$this->db->join('mrshead h', 'b.mrshead_id = h.id');
		$this->db->join('itemsupplier i', 'b.id = i.mrsdetailid');
		$this->db->join('project x', 'x.code = h.project');
		$this->db->join('gccmaster.tblemployees prep0', 'prep0.id = h.prepared_by');
		$this->db->join('gccmaster.tblusers user1', 'user1.id = h.created_by');
		$this->db->join('gccmaster.tblemployees prep1', 'prep1.id = user1.emp_id');
		$this->db->join('section s', 's.id = h.section', "LEFT");
		if(in_array("view_own_request", $this->privilegeNames)){
			$this->db->where("h.created_by", $this->sessionId);
		}
		$this->db->limit($limit, $offset);
		/*** $this->db->order_by('h.mrscontrolno','desc'); ***/
		$this->db->order_by($tempSorting, $order);

		$query = $this->db->get();
		if($query->num_rows() > 0){ return $query->result(); }
		else{ return array(); }
	}

	function get_all_searched_count_backup_20230423($filter = array()){
		$resultTotal = 0;

		if($filter){
			if(isset($filter["all"]) && $filter["all"]){
				$tempSearch = $filter["all"];
				$arrLikeFields = array("h.mrsnumber", "h.mrscontrolno", "h.pono", "i.prno", "b.description", "b.itemStatus", "b.rr", "x.code", "s1.desc", "r1.lastname", "r1.firstname", "e1.lastname", "e1.firstname");
				$this->db->select("b.id");
				$this->db->from('mrsdetails b');
				$this->db->join('mrshead h', 'b.mrshead_id = h.id', 'left');
				$this->db->join('itemsupplier i', 'b.id = i.mrsdetailid', 'left');
				$this->db->join('project x', 'x.code = h.project', 'left');
				$this->db->join('section s1', 's1.id = h.section AND s1.parent_id = 0', 'left');
				$this->db->join('gccmaster.tblemployees r1', 'r1.id = h.prepared_by', 'left');
				$this->db->join('gccmaster.tblemployees e1', 'e1.id = h.encoded_by', 'left');

				if(in_array("view_own_request", $this->privilegeNames)){
					$this->db->where("h.created_by", $this->sessionId);
				}
				
				$this->db->group_start();
				foreach ($arrLikeFields as $key => $value) {
					if($key == 0){ $this->db->like($value, $tempSearch, "both"); }
					else{ $this->db->or_like($value, $tempSearch, "both"); }
				}
				$this->db->group_end();
				$query = $this->db->get();

				$resultTotal = $query->num_rows();
			}else{
				$arrFields = array();
				foreach($filter as $key => $value){
					if(($key == "mrsnumber" || $key == "mrscontrolno" || $key == "pono" || $key == "prno") && $value){ $arrFields["h.{$key}"] = $value; }
					if(($key == "description" || $key == "itemStatus" ||$key == "rr") && $value){ $arrFields["b.{$key}"] = $value; }
					if($key == "project" && $value){ $arrFields["x.code"] = $value; }
				}

				if($arrFields){
					$arrLikeDescription = "";
					if(isset($arrFields["b.description"]) && $arrFields["b.description"]){
						$arrLikeDescription = $arrFields["b.description"];
						unset($arrFields["b.description"]);
					}

					$this->db->select("b.id");
					$this->db->from('mrsdetails b');
					$this->db->join('mrshead h', 'b.mrshead_id = h.id', 'left');
					$this->db->join('itemsupplier i', 'b.id = i.mrsdetailid', 'left');
					$this->db->join('project x', 'x.code = h.project');
					if(in_array("view_own_request", $this->privilegeNames)){
						$this->db->where("h.created_by", $this->sessionId);
					}
					$this->db->where($arrFields);
					if($arrLikeDescription){ $this->db->like("b.description", $arrLikeDescription); }
					$query = $this->db->get();

					$resultTotal = $query->num_rows();
				}
			}

		}

		return $resultTotal;
	}

	function get_all_searched_post_backup_20230423($limit=10, $offset=0, $filter = array(), $sort="id", $order="DESC"){
		$searchFilterIds = $this->search_filter($filter);
		$sortOrder = array(
			"id"=>"b.id",
			"mrscontrolno"=>"h.mrscontrolno",
			"mrsnumber"=>"h.mrsnumber",
			"description"=>"b.description",
			"uom"=>"b.uom",
			"project_desc"=>"x.desc",
			"category"=>"b.category",
		);
		$tempSorting = (isset($sortOrder[$sort]) && $sortOrder[$sort])? $sortOrder[$sort]: "h.id";
		if($searchFilterIds){
			$sqlSelect = "b.served_qty, b.rr, h.cancelled_reason, b.date_needed, b.description, b.update_po_dt, IF(b.edited_qty = 0, b.requested_qty, b.edited_qty) as requested_qty, b.uom, b.itemStatus as status, ";
			$sqlSelect .= "b.itempr, b.itempo, b.category, b.id as body_id, CONCAT(prep1.lastname, ', ',prep1.firstname, ' ', prep1.middlename) AS created_by, ";
			$sqlSelect .= "x.desc as project_desc, h.domain_code, h.pono, i.prno, h.mrsnumber, ";
			$sqlSelect .= "CONCAT(prep0.lastname, ', ',prep0.firstname, ' ', prep0.middlename) AS prepared_by, h.id, h.date_requested, ";
			$sqlSelect .= "h.mrscontrolno, h.date_needed as requested_date, i.s1amount, i.s2amount, i.s3amount, i.s4amount, i.s5amount, ";
			$sqlSelect .= "i.s1name, i.s2name, i.s3name, i.s4name, i.s5name, ";
			$sqlSelect .= "i.s1isawarded, i.s2isawarded, i.s3isawarded, i.s4isawarded, i.s5isawarded, ";
			$sqlSelect .= "IFNULL(IF(h.section = 'other section', IFNULL(h.section, h.other_section), IF(h.section > 0, s.desc, h.section)), h.section) as section";

			$this->db->select($sqlSelect);
			$this->db->from('mrsdetails b');
			$this->db->join('mrshead h', 'b.mrshead_id = h.id', 'left');
			$this->db->join('itemsupplier i', 'b.id = i.mrsdetailid', 'left');
			$this->db->join('project x', 'x.code = h.project', 'left');
			$this->db->join('gccmaster.tblemployees prep0', 'prep0.id = h.prepared_by', 'left');
			$this->db->join('gccmaster.tblusers user1', 'user1.id = h.created_by', 'left');
			$this->db->join('gccmaster.tblemployees prep1', 'prep1.id = user1.emp_id', 'left');
			$this->db->join('section s', 's.id = h.section', "LEFT");
			$this->db->where_in("b.id", $searchFilterIds);

			if(in_array("view_own_request", $this->privilegeNames)){
				$this->db->where("h.created_by", $this->sessionId);
			}

			$this->db->limit($limit, $offset);
			$this->db->order_by($tempSorting, $order);

			$query = $this->db->get();
			if($query->num_rows() > 0){
				return $query->result();
			}else{
				return array();
			}
		}else{
			return array();
		}
	}

	function get_all_post_count_backup_20230423(){
		$this->db->from('mrsdetails b');
		$this->db->join('mrshead h', 'b.mrshead_id = h.id');
		$this->db->join('itemsupplier i', 'b.id = i.mrsdetailid');
		$this->db->join('project x', 'x.code = h.project');
		if(in_array("view_own_request", $this->privilegeNames)){
			$this->db->where("h.created_by", $this->sessionId);
		}
		$query = $this->db->get();

		return $query->num_rows();
	}

	function getModalSearchItemRequest(){
		$resultset = array();
		$options = $this->getSearchFilterOptions();
		$html = $this->load->view("request_item/modal/seach_request_content", $options, true);
		$resultset["html"] = $html;

		return $resultset;
	}

	function getSearchFilterOptions(){
		$resultset = array();
		$projectx = array();
		$categoryx = array();
		$itemStatus = array("FOR VERIFICATION", "ONHAND", "NO STOCK", "FOR CANVASSING", "CANCELLED", 
		"CANVASSED", "AWARDED", "Done PO", "Complete", "PO For Approval", "Approved PO", "Dispproved PO", "Cancelled PO");

		$projects = $this->db->get("project");
		if($projects->num_rows() > 0){
			foreach($projects->result() as $rs){
				$projectx[$rs->code] = $rs->desc;
			}
		}

		$category = $this->db->order_by('description', 'asc')->get('itemcategory');
		if ($category->num_rows() > 0) {
			foreach ($category->result() as $rs) {
				$categoryx[$rs->description] = $rs->description;
			}
		}

		$resultset["project"] = $projectx;
		$resultset["item_status"] = $itemStatus;
		$resultset['category'] = $categoryx;

		return $resultset;
	}

	function requestItemCount($status="pending"){
		$userId = $this->core_layout->getUserId();

		$this->db->from("{$this->mrsdetailsTable} a");
		$status = ($status == "pending")? "FOR CANVASSING": $status;
		$this->db->where("a.itemStatus", $status);

		if(in_array('admin_canvassing', $this->privilegeNames) === false){
			$this->db->join("{$this->mrsheadTable} b", 'b.id = a.mrshead_id', 'LEFT');
    		// $this->db->join("{$this->boqmUsersTable} d", "d.boqm_id = b.boqm_id", 'LEFT');

			$this->db->where('b.created_by', $this->sessionId);
			// $this->db->or_where('d.user_id', $userId);
			// $this->db->where('d.user_id !=', null);
		}

		$query = $this->db->get();

		return $query->num_rows();
	}

	function requestItemPerProject($status="pending", $project=null, $section=null){
		$userId = $this->core_layout->getUserId();

		$status = ($status == "pending")? "FOR CANVASSING": $status;
		$this->db->select("b.project, COUNT(*) as records");
		$this->db->from("{$this->mrsdetailsTable} a");
		$this->db->join("{$this->mrsheadTable} b", "b.id = a.mrshead_id");
		if($section){
			$this->db->join("{$this->sectionTable} c", "c.id = b.section OR c.code LIKE CONCAT('%', b.section, '%')", "LEFT");
		}
		if(in_array('admin_canvassing', $this->privilegeNames) === false){
    		$this->db->join("{$this->boqmUsersTable} d", "d.boqm_id = b.boqm_id", 'LEFT');
		}

		$this->db->where("a.itemStatus", $status);
		if($project){ $this->db->where("b.project", $project); }
		if($section){
			$this->db->group_start();
			$this->db->where("c.id", $section);
			$this->db->or_like("c.code", $section, "both");
			$this->db->group_end();
		}

		if(in_array('admin_canvassing', $this->privilegeNames) === false){
			$this->db->where('b.created_by', $this->sessionId);
			$this->db->or_where('d.user_id', $userId);
		}

		$this->db->group_by("b.project");

		$query = $this->db->get();
		if($query->num_rows() > 0){
			return $query;
		}else{
			return false;
		}
	}

	function setRequestItemComment($id=null, $mrsdetail_id=null){
		$resultset = array();
		$post = $this->input->post();
		if($id){
			if(isset($post["comment"]) && $post["comment"]){
				$employeeId = $this->core_layout->getCurrentEmployeeId();
				$data = array();
				$data["mrshead_id"] = $id;
				if($mrsdetail_id){
					$data["mrsdetail_id"] = $mrsdetail_id;
				}
				$data["message"] = $post["comment"];
				$data["created_by"] = $employeeId;

				$added = $this->db->insert($this->conversationTable, $data);
				if($added){
					$commentCount = $this->getCommentCount($id, $mrsdetail_id);
					$data = $this->getRequestItemComments($id, $mrsdetail_id);
					$tempData = array();
					$tempData["rows"] = $data;
					$tempData["count"] = count($data);
					$tempData["comment_count"] = intval($commentCount);
					$resultset["response"] = true;
					$resultset["data"] = $tempData;
				}
				else{ $resultset["response"] = false; }
			}else{
				$resultset["response"] = false;
			}
		}else{
			$resultset["response"] = false;
		}

		return $resultset;
	}

	function getCurrentRequestItemComments($id=null, $mrsdetail_id=null){
		$resultset = array();
		$data = $this->getRequestItemComments($id, $mrsdetail_id);
		if($data){
			$commentCount = $this->getCommentCount($id, $mrsdetail_id);
			$tempData = array();
			$tempData["rows"] = $data;
			$tempData["count"] = count($data);
			$tempData["comment_count"] = intval($commentCount);
			$resultset["response"] = true;
			$resultset["data"] = $tempData;
		}else{
			$resultset["response"] = false;
		}

		return $resultset;
	}

	function getRequestItemComments($id=null, $mrsdetail_id=null){
		$arrData = array();
		if($id){
			$employeeId = $this->core_layout->getCurrentEmployeeId();

			$this->db->order_by("id", "ASC");
			$tempWhere = array();
			$tempWhere["mrshead_id"] = $id;
			if($mrsdetail_id){ $tempWhere["mrsdetails_id"] = $mrsdetail_id; }

			$this->db->where('status >', 0);
			$query = $this->db->get_where($this->conversationTable, $tempWhere);
			if($query->num_rows() > 0){
				foreach($query->result() as $rs){
					$rs->has_item = false;
					$rs->item_name = "";
					// if($rs->mrsdetail_id){
					if($rs->mrsdetails_id){
						// $qTemp = $this->db->get_where($this->mrsdetailsTable, array("id"=>$rs->mrsdetail_id));
						$qTemp = $this->db->get_where($this->mrsdetailsTable, array("id"=>$rs->mrsdetails_id));
						if($qTemp->num_rows() > 0){
							$rs->has_item = true;
							$rs->item_name = $qTemp->row()->description;
						}
					}
					$rs->has_action = (($rs->created_by == $employeeId) && (date("Y-m-d") == date("Y-m-d", strtotime($rs->created_at))))? true: false;
					$rs->created_at = date("F d, Y H:i A", strtotime($rs->created_at));
					$empData = $this->core_layout->getEmployeeData($rs->created_by);
					if($empData){
						$tempData = (object)$empData;
						$rs->created_name = ($tempData->display_name_1)? $tempData->display_name_1: "No employee name";
					}else{
						$rs->created_name = "No employee name";
					}
					$rs->temp_seen = ($rs->seen !== null || $employeeId == $rs->created_by)? true: false;
					$arrData[] = $rs;
				}
			}
		}

		return $arrData;
	}

	function getCommentCount($mrsid=null, $mrsdetail_id=null){
		$recordCount = 0;
		if($mrsid){
			$employeeId = $this->core_layout->getCurrentEmployeeId();

			$this->db->from($this->conversationTable);
			$this->db->where("mrshead_id", $mrsid);
			// if($mrsdetail_id){ $this->db->where("mrsdetail_id", $mrsdetail_id); }
			$this->db->where("created_by !=", $employeeId);
			$query = $this->db->get();
			if($query->num_rows() > 0){
				foreach ($query->result() as $key => $value) {
					$ids = unserialize($value->seen);
					if(is_array($ids)){
						if(!in_array($employeeId, $ids)){$recordCount++; }
					}else{
						$recordCount++;
					}
				}
			}
		}

		return $recordCount;
	}

	function updateRequestItemCommentSeen($id=null, $mrsdetail_id=null){
		$resultset = array();
		if($id){
			$recordCount = 0;
			$employeeId = $this->core_layout->getCurrentEmployeeId();

			$this->db->from($this->conversationTable);
			$this->db->where("mrshead_id", $id);
			if($mrsdetail_id){ $this->db->where("mrsdetail_id", $mrsdetail_id); }
			$this->db->where("created_by !=", $employeeId);
			$query = $this->db->get();
			if($query->num_rows() > 0){
				foreach ($query->result() as $key => $value) {
					$ids = array();
					$ids = unserialize($value->seen);
					if(is_array($ids)){
						if(!in_array($employeeId, $ids)){
							$ids[] = $employeeId;
						}
					}else{
						$ids[] = $employeeId;
					}

					$updated = $this->db->update($this->conversationTable, array("seen"=>serialize($ids)), array("id"=>$value->id));
					$affectedRows = $this->db->affected_rows();
					if($updated && $affectedRows == 1){
						$recordCount++;
					}
				}
			}

			if($recordCount > 0){
				$commentCount = $this->getCommentCount($id, $mrsdetail_id);
				$data = $this->getRequestItemComments($id, $mrsdetail_id);

				$tempData = array();
				$tempData["rows"] = $data;
				$tempData["count"] = count($data);
				$tempData["comment_count"] = intval($commentCount);

				$resultset["response"] = true;
				$resultset["data"] = $tempData;
			}else{
				$resultset["response"] = false;
			}
		}else{
			$resultset["false"] = false;
		}

		return $resultset;
	}

	function removeCurrentRequestItemComment(){
		$resultset = array();
		$post = $this->input->post();
		if(isset($post["id"]) && $post["id"]){
			$updated = $this->db->update($this->conversationTable, array("status"=>"0"), $post);
			if($updated){
				$tempData = array();
				$query = $this->db->get_where($this->conversationTable, $post);
				if($query->num_rows() == 1){
					$row = $query->row();
					// $commentCount = $this->getCommentCount($row->mrshead_id, $row->mrsdetail_id);
					// $data = $this->getRequestItemComments($row->mrshead_id, $row->mrsdetail_id);
					$commentCount = $this->getCommentCount($row->mrshead_id);
					$data = $this->getRequestItemComments($row->mrshead_id);

					$tempData["rows"] = $data;
					$tempData["count"] = count($data);
					$tempData["comment_count"] = intval($commentCount);
				}

				$resultset["response"] = true;
				$resultset["data"] = $tempData;
			}else{
				$resultset["response"] = false;
			}
		}else{
			$resultset["response"] = false;
		}

		return $resultset;
	}

	public function dashboardUnseenCommentSummary(){
		$resultset = array();
		$arrData = array();
		$employeeId = $this->core_layout->getCurrentEmployeeId();
		$tempComments = $this->dashboardUnseenMessages($employeeId);
		$this->db->select("mrshead_id, count(*) as message_count, created_by, created_at, CONCAT(mrshead_id, '_', created_by) as temp_id");
		$this->db->from("gccmrs.conversation");
		$this->db->where("seen", null);
		$this->db->where("created_by !=", $employeeId);
		$this->db->group_by("1");
		$this->db->having("count(*) >= ", "1");
		$this->db->order_by("id", "ASC");
		$query = $this->db->get();

		if($query->num_rows() > 0){
			foreach($query->result() as $key => $rs){
				$rs->message_count = intval($rs->message_count);
				$empData = $this->core_layout->getEmployeeData($rs->created_by);
				if($empData){
					$tempData = (object)$empData;
					$rs->created_name = ($tempData->display_name_1)? $tempData->display_name_1: "No employee name";
				}else{
					$rs->created_name = "No employee name";
				}
				if(isset($tempComments[$rs->temp_id]["current_message"]) && $tempComments[$rs->temp_id]["current_message"]){
					$rs->current_message = $tempComments[$rs->temp_id]["current_message"];
				}else{
					$rs->current_message = "";
				}
				$arrData[$key] = $rs;
			}
		}

		$unseenComments = $this->getUnseenComments($employeeId);
		if($unseenComments){
			foreach($unseenComments as $rs){
				$arrData[] = (object) $rs;
			}
		}

		if($arrData){
			$dates = array();
			foreach($arrData as $key => $row){
				$dates[$key] = $row->created_at;
			}

			array_multisort($dates, SORT_DESC, $arrData);
		}

		$resultset["data"] = $arrData;
		$resultset["count"] = count($arrData);


		return $resultset;
	}

	private function dashboardUnseenMessages($employeeId=null){
		$arrData = array();
		if($employeeId){
			$this->db->select("*, CONCAT(mrshead_id, '_', created_by) as temp_id");
			$this->db->from("gccmrs.conversation");
			$this->db->where("seen", null);
			$this->db->where("created_by !=", $employeeId);
			$this->db->order_by("id", "ASC");
			$query = $this->db->get();

			if($query->num_rows() > 0){
				foreach($query->result() as $rs){
					$arrData[$rs->temp_id]["current_message"] = $rs->message;
				}
			}
		}

		return $arrData;
	}

	private function getUnseenComments($employeeId=null){
		$arrData = array();
		if($employeeId){
			$this->db->select("*, CONCAT(mrshead_id, '_', created_by) as temp_id");
			$this->db->from("gccmrs.conversation");
			$this->db->where("seen !=", null);
			$this->db->where("created_by !=", $employeeId);
			$this->db->order_by("id", "ASC");
			$query = $this->db->get();

			if($query->num_rows() > 0){
				foreach($query->result() as $rs){
					$arrids = unserialize($rs->seen);
					if(is_array($arrids) && !in_array($employeeId, $arrids)){
						$arrData[$rs->temp_id]["mrshead_id"] = $rs->mrshead_id;
						if(isset($arrData[$rs->temp_id]["message_count"]) && $arrData[$rs->temp_id]["message_count"]){
							$arrData[$rs->temp_id]["message_count"] += 1;
						}else{
							$arrData[$rs->temp_id]["message_count"] = 1;
						}
						$arrData[$rs->temp_id]["created_by"] = $rs->created_by;
						$arrData[$rs->temp_id]["created_at"] = $rs->created_at;
						$empData = $this->core_layout->getEmployeeData($rs->created_by);
						if($empData){
							$tempData = (object)$empData;
							$arrData[$rs->temp_id]["created_name"] = ($tempData->display_name_1)? $tempData->display_name_1: "No employee name";
						}else{
							$arrData[$rs->temp_id]["created_name"] = "No employee name";
						}
						$arrData[$rs->temp_id]["current_message"] = $rs->message;
						$arrData[$rs->temp_id]["temp_id"] = $rs->temp_id;
					}
				}
			}
		}

		return $arrData;
	}

	function updateCurrentRequestItemStatus($id=null){
		$resultset = array();
		if($id){
			$request = $this->db->get_where("mrshead", array("id"=>$id));
			if($request->num_rows() == 1){
				$tempRow = $request->row();
				$tempStatus = $tempRow->status;
				$requestItems = $this->db->get_where("mrsdetails", array("mrshead_id"=>$tempRow->id));
				if($requestItems->num_rows() > 0){
					$tempState = "FOR VERIFICATION";
					$tempArrStatus = array();
					$xTempStatus = array();
					$forVerificationCount = 0;
					$cancelledCount = 0;
					$inProgressCount = 0;

					$inProgressState = array("for_canvassing", "canvassed", "awarded", "pr_for_approval", "approved_pr");
					foreach($requestItems->result() as $kk => $vv){
						$arrStatex = strtolower(str_replace(" ","_", $vv->itemStatus));
						if($arrStatex){
							if(in_array($arrStatex, $inProgressState)){ $inProgressCount++; }
							else if($arrStatex == "for_verification" || $arrStatex == "no_stock"){ $forVerificationCount++; }
							else if($arrStatex == "cancelled"){ $cancelledCount++; }
						}
					}

					if($inProgressCount == 0 && $forVerificationCount == 0 && ($cancelledCount >= 0 && $cancelledCount !== $requestItems->num_rows())){
						$tempState = "COMPLETED";
					}else if($inProgressCount > 0 && $forVerificationCount == 0 && ($cancelledCount >= 0 && $cancelledCount !== $requestItems->num_rows())){
						$tempState = "IN PROGRESS";
					}else if($inProgressCount == 0 && $forVerificationCount == 0 && ($cancelledCount >= 0 && $cancelledCount == $requestItems->num_rows())){
						$tempState = "CANCELLED";
					}else{
						$tempState = "FOR VERIFICATION";
					}

					/*** foreach($requestItems->result() as $kk => $vv){
						if(!in_array($vv->itemStatus, $xTempStatus)){
							$xTempStatus[] = $vv->itemStatus;
							$tempArrStatus[$vv->itemStatus] = 1;
						}else{
							$tempArrStatus[$vv->itemStatus] += 1;
						}
					}
					$maxValue = max($tempArrStatus);
					$maxKey = array_keys($tempArrStatus, $maxValue);

					if(count($maxKey) == 1){
						$tempState = implode(",", $maxKey);
					}else if(count($maxKey) > 1){
						$xTempCount = array();
						$nTemp = array("FOR VERIFICATION", "FOR CANVASSING");
						foreach($maxKey as $kkx => $vvx){
							$vvx = ($vvx !== "PENDING")? $vvx: "FOR VERIFICATION";
							if(in_array($vvx, $nTemp)){
								$tempKey = array_keys($nTemp, $vvx);
								$xTempCount[] = $tempKey;
							}
						}
						if(count($xTempCount) > 0 && $xTempCount){
							$xMaxValue = max($xTempCount);
							$xxx = intval($xMaxValue[0]);
							if($nTemp[$xxx]){
								$tempState = $nTemp[$xxx];
							}
						}
					} ***/

					if($tempState){
						if(strtolower($tempState) !== strtolower($tempStatus)){
							$updated = $this->db->update("mrshead", array("status"=>$tempState), array("id"=>$id));
							if($updated && $this->db->affected_rows() == 1){
								$resultset["response"] = true;
								$resultset["data"] = $tempState;
							}else{
								$resultset["response"] = false;
							}
						}else{
							$resultset["response"] = false;
						}
					}else{
						$resultset["response"] = false;
					}
				}else{
					$resultset["response"] = false;
				}
			}else{
				$resultset["response"] = false;
			}
		}else{
			$resultset["response"] = false;
		}
		return $resultset;
	}

	function generateImageUploads($id=null){
		$resultset = array();
		if($id){
			$query = $this->db->get_where("mrsdetails", array("mrshead_id"=>$id));
			if($query->num_rows() > 0){
				$tempData = array();
				foreach($query->result() as $kk => $vv){
					$this->db->select("id, filename");
					$qAttachment = $this->db->get_where("tblattachments", array("mrsdetail_id"=>$vv->id));
					if($qAttachment->num_rows() > 0){
						foreach($qAttachment->result() as $xx => $ii){
							$tempFile = realpath("uploads/files/images/attachments/{$ii->filename}");
							if(file_exists($tempFile)){
								$tempFilex = explode("/", $ii->filename);
								$ii->description = $tempFilex[1];
								$ii->filename = base_url("uploads/files/images/attachments/".$ii->filename);
								$ii->thumbnail = base_url("uploads/files/images/attachments/".$tempFilex[0]."/thumbnails/".$tempFilex[1]);
								$tempData[$vv->id]["label"] = $vv->description;
								$tempData[$vv->id]["data"][] = $ii;
							}
						}
					}
				}

				if(count($tempData) > 0 && $tempData){
					$resultset["response"] = true;
					$resultset["count"] = count($tempData);
					$resultset["rows"] = $tempData;
				}else{
					$resultset["response"] = false;
				}
			}else{
				$resultset["response"] = false;
			}
		}else{
			$resultset["response"] = false;
		}

		return $resultset;
	}

	function removeUploadedImage($id=null){
		$resultset = array();
		if($id){
			$tempQuery = $this->db->get_where("tblattachments", array("id"=>$id));
			if($tempQuery->num_rows() == 1){
				$tempRow = $tempQuery->row();
				$tempFile = explode("/", $tempRow->filename);
				$tempPath = "uploads/files/images/attachments";
				$thumbnail = $tempPath."/".$tempFile[0]."/thumbnails/".$tempFile[1];
				$imageFile = $tempPath."/".$tempRow->filename;

				$removed = $this->db->delete("tblattachments", array("id"=>$id));
				if($removed){
					if(file_exists(realpath($thumbnail)) && file_exists(realpath($imageFile))){
						unlink(realpath($thumbnail));
						unlink(realpath($imageFile));
						$session = $this->core_layout->getCurrentSession();
						$tempFilename = $tempFile[1];
						$ndata = array();
						$ndata["mrshead_id"] = $tempRow->mrshead_id;
						$ndata["mrsdetail_id"] = $tempRow->mrsdetail_id;
						$ndata["notification"] = "Attachment filename `{$tempFilename}` has been removed.";
						$ndata["type"] = "removed";
						$ndata["employee_id"] = $session["emp_id"];

						$this->db->insert($this->requestLogTable, $ndata);
					}
					$resultset["response"] = true;
				}else{
					$resultset["response"] = false;
				}
			}else{
				$resultset["response"] = false;
			}
		}else{
			$resultset["response"] = false;
		}

		return $resultset;
	}

	function getActivityLog($id=null){
		$resultset = array();
		if($id){
			$tempDate = date('Y-m-d', strtotime('-7 days last sunday'));
			$this->db->order_by("created_at", "DESC");
			$query = $this->db->get_where("request_item_log", array("mrshead_id"=>$id, "created_at >="=>$tempDate));
			if($query->num_rows() > 0){
				$tempRs = array();
				foreach($query->result() as $kk => $vv){
					// $vv->logged_time = $this->core_layout->getTimeAgo($vv->created_at);
					$vv->logged_time = date('M d, Y h:i A', strtotime($vv->created_at));
					$tempRs[$kk] = $vv;
				}
				$resultset["response"] = true;
				$resultset["count"] = $query->num_rows();
				$resultset["rows"] = $tempRs;
			}else{
				$resultset["response"] = false;
			}
		}else{
			$resultset["response"] = false;
		}
		return $resultset;
	}

	function hasProject($status="pending", $project=null, $section=null){
		$userId = $this->core_layout->getUserId();

		$this->db->from("{$this->mrsdetailsTable} a");
		$this->db->join("{$this->mrsheadTable} b", "b.id = a.mrshead_id", 'LEFT');
		if($section){
			$this->db->join("{$this->sectionTable} c", "c.id = b.section", "LEFT");
		}
		$this->db->join("{$this->boqmUsersTable} d", "d.boqm_id = b.boqm_id", 'LEFT');

		if($project){ 
			$this->db->where("b.project", $project); 
		}

		if($section){
			$this->db->group_start();
			$this->db->where("c.id", $section);
			$this->db->or_like("c.code", $section, "both");
			$this->db->group_end();
		}

		$this->db->group_start();
		$this->db->where('d.user_id !=', null);
		$this->db->where('d.user_id !=', 0);
		$this->db->or_where('d.user_id', $userId);
		$this->db->or_where('b.created_by', $this->sessionId);
		$this->db->group_end();

		$this->db->where('d.is_archived', 0);

		$this->db->group_by("b.project");
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return true;
		}else{
			return false;
		}
	}
}