<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Canvassing extends CI_Controller {
	protected $sessionData;
	
	function __construct(){
		parent::__construct();
		$this->load->model("canvassed_m", "canvassed");
		$this->load->model("project_m", "adm_project");
		
		$this->sessionData = $this->session->userdata('logged_in');
		$this->core_layout->addJs("js/vue.min.js");
		$this->core_layout->addJs("js/knockout.js");
	}
	
	function company_list(){
		$this->core_layout->setPageIdentifier("canvassing-company_list");
		$session_data = $this->sessionData;
			
		$data['id'] = $session_data['id'];
		$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
		$data['privileges'] = $session_data['privileges'];
		$data['group_id'] = $session_data['group_id'];
		
		$ndata = array();
		$projects = $this->adm_project->get_all_project();
		if($projects){
			$ndata["projects"] = $projects;
		}

		$this->load->view('templates/header');
		$this->load->view('templates/nav',$data);
		$this->load->view('company_list_v', $ndata);
		$this->load->view('templates/footer');
	}

	function item_list(){
		$this->core_layout->setPageIdentifier("pending_items");
		$session_data = $this->sessionData;
			
		$data['id'] = $session_data['id'];
		$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
		$data['privileges'] = $session_data['privileges'];
		$data['group_id'] = $session_data['group_id'];
		
		$this->load->view('templates/header');
		$this->load->view('templates/nav',$data);
		$this->load->view('canvass_sheet_v');
		$this->load->view('templates/footer');
	}
	
	function canvassed_items(){
		$this->core_layout->setPageIdentifier("canvassed_items");
		$session_data = $this->sessionData;
			
		$data['id'] = $session_data['id'];
		$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
		$data['privileges'] = $session_data['privileges'];
		$data['group_id'] = $session_data['group_id'];
		
		$this->load->view('templates/header');
		$this->load->view('templates/nav',$data);
		$this->load->view('canvassed_items_v');
		$this->load->view('templates/footer');
	}
	
	function awarded_items(){
		$this->core_layout->setPageIdentifier("awarded_items");
		$session_data = $this->sessionData;
			
		$data['id'] = $session_data['id'];
		$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
		$data['privileges'] = $session_data['privileges'];
		$data['group_id'] = $session_data['group_id'];
		
		$this->load->view('templates/header');
		$this->load->view('templates/nav',$data);
		$this->load->view('awarded_items_v');
		$this->load->view('templates/footer');
	}
	
	function get_canvassing_data(){
		$post = $this->input->post();
		$state = (isset($post["status"]) && $post["status"])? $post["status"]: "pending";
		$rsno = (isset($post["adv_rs"]) && $post["adv_rs"])? $post["adv_rs"]: "";
		$project = (isset($post["adv_company"]) && $post["adv_company"])? $post["adv_company"]: "";
		
		$resultset = array();
		$sqlSelect = "a.description, FORMAT(IF(a.edited_qty = 0, a.requested_qty, a.edited_qty), 2) as requested_qty, a.uom, a.id as body_id, b.mrscontrolno, b.id, b.project, b.purpose, b.purpose_reason, c.id as itemid, ";
		$sqlSelect .= "c.s1name, c.s2name, c.s3name, c.s4name, c.s5name, ";
		$sqlSelect .= "c.s1comment, c.s2comment, c.s3comment, c.s4comment, c.s5comment, ";
		$sqlSelect .= "c.s1remarks, c.s2remarks, c.s3remarks, c.s4remarks, c.s5remarks, ";
		$sqlSelect .= "c.s1isawarded, c.s2isawarded, c.s3isawarded, c.s4isawarded, c.s5isawarded, ";
		$sqlSelect .= "d.inventorycode";
		$this->db
			->select($sqlSelect)
			->from("mrsdetails a")
			->join("mrshead b", "b.id = a.mrshead_id", "left")
			->join("itemsupplier c", "c.mrsdetailid = a.id", "left")
			->join("inventoryitems d", "d.item_description LIKE CONCAT('%', a.description, '%')", "left")
			->where("a.itemStatus", $state)
			->group_by("a.id, b.id, c.id")
			->order_by("b.date_encoded", "DESC");
		
		if($rsno && $project){
			$this->db->where("b.mrscontrolno", $rsno);
			$this->db->like("b.project", $project, "both");
		}else if($rsno){
			$this->db->where("b.mrscontrolno", $rsno);
		}else if($project){
			$this->db->like("b.project", $project, "both");
		}
		
		$query = $this->db->get();
		if($query->num_rows() > 0){
			$result = $query->result_array();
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
		$cc = array("php", "usd");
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
}