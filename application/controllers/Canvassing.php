<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Canvassing extends CI_Controller {
	protected $sessionData;
	
	function __construct(){
		parent::__construct();
		$this->load->model("canvassed_m", "canvassed");
		$this->load->model("request_item_m", "adm_request");
		$this->load->model("project_m", "adm_project");
		
		$this->sessionData = $this->session->userdata('logged_in');
		$this->core_layout->addJs("js/vue.min.js");
		$this->core_layout->addJs("js/knockout.js");

		$this->output->delete_cache();
	}
	
	function company_list($state="pending"){
		$session_data = $this->sessionData;
		$tempIdentifier = "pending_items";
		if($state == "pending"){
			$tempIdentifier = "pending_items";
		}else if($state == "canvassed"){
			$tempIdentifier = "canvassed_items";
		}else if($state == "awarded"){
			$tempIdentifier = "awarded_items";
		}

		$this->core_layout->setPageIdentifier($tempIdentifier);
			
		$data['id'] = $session_data['id'];
		$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
		$data['privileges'] = $session_data['privileges'];
		$data['group_id'] = $session_data['group_id'];
		
		$ndata = array();
		$projects = $this->adm_project->get_all_project();
		if($projects){
			$ndata["projects"] = $projects;
		}

		$hwcAsphalt = $this->adm_request->requestItemPerProject($state, "hwc", "asphalt");
		$companyData = $this->adm_request->requestItemPerProject($state);
		$allCompanyCount = $this->adm_request->requestItemCount($state);


		$hwcDpwh = $this->adm_request->requestItemPerProject($state, "hwc", "dpwh");
		$ndata["hwc_asphalt"] = ($hwcAsphalt && $hwcAsphalt->num_rows() == 1)? intval($hwcAsphalt->row()->records): 0; 
		$ndata['has_hwc_asphalt'] = $this->adm_request->hasProject($state, 'hwc', 'asphalt');
		$ndata["hwc_dpwh"] = ($hwcDpwh && $hwcDpwh->num_rows() == 1)? intval($hwcDpwh->row()->records): 0;
		$ndata['has_hwc_dpwh'] = $this->adm_request->hasProject($state, "hwc", "dpwh");
		$ndata["all_company"] = (isset($allCompanyCount) && $allCompanyCount)? intval($allCompanyCount): 0;
		$ndata["company_data"] = ($companyData && $companyData->num_rows() > 0)? $companyData->result(): array();
		$ndata["state"] = $state;
		$ndata['isAdmin'] = false;

		for ($i=0; $i<sizeof($session_data['privileges']); $i++) {
			if($session_data['privileges'][$i]->privilege_name == "admin_canvassing"){
				$ndata['isAdmin'] = true;
			}
		}

		$this->load->view('templates/header');
		$this->load->view('templates/nav',$data);
		$this->load->view('company_list_v', $ndata);
		$this->load->view('templates/footer');
	}

	function item_list(){
		$result = array();
		$this->core_layout->setPageIdentifier("pending_items");
		$this->core_layout->addCss("plugins/lightbox2/dist/css/lightbox.min.css");
		$this->core_layout->addJs("plugins/lightbox2/dist/js/lightbox.min.js");
		
		$session_data = $this->sessionData;
			
		$data['id'] = $session_data['id'];
		$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
		$data['privileges'] = $session_data['privileges'];
		$data['group_id'] = $session_data['group_id'];
		
		$getData = $this->input->get();

		$this->load->view('templates/header');
		$this->load->view('templates/nav',$data);
		$this->load->view('canvass_sheet_v', $getData);
		$this->load->view('templates/footer');
	}
	
	function canvassed_items(){
		$this->core_layout->setPageIdentifier("canvassed_items");
		$session_data = $this->sessionData;

		if(isset($session_data['multipleSupplier']) && $session_data['multipleSupplier']){
			$session_data['multipleSupplier'] = [];
			$this->session->set_userdata('logged_in', $session_data);
		}
			
		$data['id'] = $session_data['id'];
		$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
		$data['privileges'] = $session_data['privileges'];
		$data['group_id'] = $session_data['group_id'];
		
		$getData = $this->input->get();

		$this->load->view('templates/header');
		$this->load->view('templates/nav',$data);
		$this->load->view('canvassed_items_v', $getData);
		$this->load->view('templates/footer');
	}
	
	function awarded_items(){
		$this->core_layout->setPageIdentifier("awarded_items");
		$session_data = $this->sessionData;
			
		$data['id'] = $session_data['id'];
		$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
		$data['privileges'] = $session_data['privileges'];
		$data['group_id'] = $session_data['group_id'];
		
		$getData = $this->input->get();

		$this->load->view('templates/header');
		$this->load->view('templates/nav',$data);
		$this->load->view('awarded_items_v', $getData);
		$this->load->view('templates/footer');
	}
	
	function get_canvassing_data(){
		$userId = $this->core_layout->getUserId();
		$post = $this->input->post();
		$session_data = $this->sessionData;
		$state = (isset($post["status"]) && $post["status"])? $post["status"]: "pending";
		$state = ($state == "pending")? "FOR CANVASSING": $state;
		$isAdmin = 0;
		$hasSupplier = false;
		$result = array();
		$arrData = array();
		
		$project = (isset($post["adv_company"]) && $post["adv_company"])? $post["adv_company"]: "";
		$section = (isset($post["adv_section"]) && $post["adv_section"])? $post["adv_section"]: "";
		$sort = (isset($post["adv_sort"]) && $post["adv_sort"])? $post["adv_sort"]: "DESC";
		$tempFilter = (isset($post["filter"]) && $post["filter"])? $post["filter"]: array();
		
		$project = (isset($tempFilter["company"]) && $tempFilter["company"])? $tempFilter["company"]: $project;
		$section = (isset($tempFilter["section"]) && $tempFilter["section"])? $tempFilter["section"]: $section;
		$rsno = (isset($tempFilter["rs_number"]) && $tempFilter["rs_number"])? $tempFilter["rs_number"]: "";
		$stock_code = (isset($tempFilter["stock_code"]) && $tempFilter["stock_code"])? $tempFilter["stock_code"]: "";
		$description = (isset($tempFilter["description"]) && $tempFilter["description"])? $tempFilter["description"]: "";
		$category = (isset($tempFilter["category"]) && $tempFilter["category"])? $tempFilter["category"]: "";
		$supplier = (isset($tempFilter["supplier"]) && $tempFilter["supplier"])? $tempFilter["supplier"]: "";
		$purpose_reason = (isset($tempFilter["purpose_reason"]) && $tempFilter["purpose_reason"])? $tempFilter["purpose_reason"]: "";
		
		for ($i=0; $i<sizeof($session_data['privileges']); $i++) {
			if($session_data['privileges'][$i]->privilege_name == "admin_canvassing"){
				$isAdmin = 1;
			}
		}
		
		$resultset = array();
		$sqlSelect = "a.description, FORMAT(IF(a.edited_qty = 0, a.requested_qty, a.edited_qty), 2) as requested_qty, a.uom, ";
		$sqlSelect .= "a.id as body_id, b.mrscontrolno, b.id, b.project, b.purpose, b.purpose_reason, b.date_encoded, c.id as itemid, a.category, a.is_cloned, ";
		$sqlSelect .= "c.s1name, c.s2name, c.s3name, c.s4name, c.s5name, ";
		$sqlSelect .= "c.s1comment, c.s2comment, c.s3comment, c.s4comment, c.s5comment, ";
		$sqlSelect .= "c.s1remarks, c.s2remarks, c.s3remarks, c.s4remarks, c.s5remarks, ";
		$sqlSelect .= "c.s1isawarded, c.s2isawarded, c.s3isawarded, c.s4isawarded, c.s5isawarded, ";
		$sqlSelect .= "d.inventorycode, e.desc as section_description, b.section, f.desc as project_description, COUNT(g.id) as image_count, ";
		$sqlSelect .= "{$isAdmin} as isAdmin";
		
		$this->db->select($sqlSelect);
		$this->db->from("mrsdetails a");
		$this->db->join("mrshead b", "b.id = a.mrshead_id", 'LEFT');
		$this->db->join("itemsupplier c", "c.mrsdetailid = a.id", "left");
		/*** $this->db->join("inventoryitems d", "d.item_description LIKE CONCAT('%', a.description, '%')", "left") ***/
		$this->db->join("inventoryitems d", "d.item_description = a.description", "left");
		$this->db->join("section e", "e.id = b.section OR e.code LIKE CONCAT('%', b.section, '%')", "left");
		$this->db->join("project f", "f.code = b.project", "left");
		$this->db->join("tblattachments g", "g.mrsdetail_id = a.id", "left");
	
		if($isAdmin == 0){
			$this->db->join("boqm h", "h.id = b.boqm_id", "left");
			$this->db->join("boqm_users i", "i.boqm_id = h.id", "left");
		}
	
		$this->db->where("a.itemStatus", $state);
	
		if($rsno && $project){
			$this->db->where("b.mrscontrolno", $rsno);
			$this->db->like("b.project", $project, "both");
		}
		else if($rsno){ $this->db->where("b.mrscontrolno", $rsno); }
		else if($project){ $this->db->like("b.project", $project, "both"); }
	
		if($stock_code){ $this->db->like("d.inventorycode", $stock_code, "both"); }
		if($description){ $this->db->like("a.description", $description, "both"); }
		if($category){ $this->db->where("a.category", $category); }
		if($purpose_reason){ $this->db->like("b.purpose_reason", $purpose_reason, "both"); }
	
		if($section){
			$this->db->group_start();
			$this->db->where("e.id", $section);
			$this->db->or_like("e.code", $section, "both");
			$this->db->group_end();
		}
	
		if($supplier){
			$this->db->group_start();
			$this->db->like("c.s1name", $supplier, "both");
			$this->db->or_like("c.s2name", $supplier, "both");
			$this->db->or_like("c.s3name", $supplier, "both");
			$this->db->or_like("c.s4name", $supplier, "both");
			$this->db->or_like("c.s5name", $supplier, "both");
			$this->db->group_end();
		}
	
		if($isAdmin == 0){
			$this->db->group_start();
			$this->db->where('b.created_by', $session_data["id"]);
			$this->db->or_where('i.user_id', $userId);
			$this->db->group_end();
		}
	
		/*** $this->db->group_by("a.id, b.id, c.id"); ***/
		$this->db->group_by("a.id, b.id");
		$this->db->order_by("a.id, b.date_encoded", $sort);
		
		$query = $this->db->get();
		if($query->num_rows() > 0){
			foreach($query->result() as $key => $rs){
				if(isset($session_data['multipleSupplier'][$rs->body_id]) && $session_data['multipleSupplier'][$rs->body_id]){
					$rs->multipleSupplier = json_encode($session_data['multipleSupplier'][$rs->body_id]);
				}

				$arrData[$key] = $rs;
			}

			foreach ($arrData as $k => $v) {
                $result[] = $v;
            }

			// $result = $query->result_array();
			$resultset["data"] = $result;
			$resultset["resultsTotal"] = $query->num_rows();
		}else{
			$resultset["data"] = array();
			$resultset["resultsTotal"] = 0;
		}
		
		$this->output
		->set_content_type('json')
		->set_output(json_encode($resultset));
	}
	
	function get_all_canvassed_item($jsonData=false){
		$cc = array("php", "usd", "eur");
		$arrCurrency = $this->canvassed->customCurrencies($cc);
		
		$data = array();
		$query = $this->db->get("itemsupplier_meta");
		if($query->num_rows() > 0){
			foreach($query->result() as $rs){
				$data[$rs->meta_id][$rs->meta_field] = unserialize($rs->meta_value);
			}
		}
		$ndata = array();
		if($data){
			foreach($data as $key => $value){
				for($i=1; $i<=5; $i++){
					$columnCanvass = "";
					$brand = (isset($value["s{$i}brand"]) && $value["s{$i}brand"])? $value["s{$i}brand"]: array();
					$amount = (isset($value["s{$i}amount"]) && $value["s{$i}amount"])? $value["s{$i}amount"]: array();
					$currency = (isset($value["s{$i}currency"]) && $value["s{$i}currency"])? $value["s{$i}currency"]: array();
					
					if($brand && $amount){
						foreach($brand as $ii => $vv){
							$cbrand = ($vv)? $vv: "";
							$camount = ($amount[$ii])? $amount[$ii] : "0.00";
							$ccurrency = (isset($currency[$ii]) && $currency[$ii])? $currency[$ii]: "php";
							$_ncurr = $arrCurrency[$ccurrency];
							
							if($cbrand || $camount){
								if($cbrand){
									$columnCanvass .= "<p class='brand-list'><small>{$cbrand} - <strong>{$_ncurr}{$camount}</strong></small></p>";									
								}else{
									$columnCanvass .= "<p class='brand-list'><small><strong>{$_ncurr}{$camount}</strong></small></p>";									
								}
							}
						}						
					}
					$ndata["canvass{$key}{$i}"] = $columnCanvass;
				}
			}
		}
		
		if($jsonData){
			$this->output
				->set_content_type('json')
				->set_output(json_encode($ndata));
		}else{
			return $ndata;			
		}
	}

	function get_pending_items(){
		$project = "hwc";
		$section = "asphalt";
		$data = $this->adm_request->pendingRequestItemPerProject($project, $section);
		if($data){
			echo "<pre>";
			var_dump($data);
			echo "</pre>";
		}
	}

	function test_getProject(){
		$data = $this->adm_request->hasProject('pending', "hwc", "asphalt");
		$this->output
			->set_content_type('json')
			->set_output(json_encode($data));
	}
}