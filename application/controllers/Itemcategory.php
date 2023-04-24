
<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Itemcategory extends CI_Controller {
	protected $itemsCategoryTable = 'gccmrs.itemcategory';
	public function __construct(){
		parent::__construct();
		$this->load->model('Itemcategory_m','tblItemcategory');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
	}
 
	public function index(){
		if($this->session->userdata('logged_in')){
			$this->core_layout->setPageIdentifier("mf_category");
	      	$session_data = $this->session->userdata('logged_in');
	     	$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
	      	$data['privileges'] = $session_data['privileges'];
	      	$data['group_id'] = $session_data['group_id'];
 	      	$privileges = $session_data['privileges'];
	      	$viewpage = "";
	      	for ($i=0; $i<sizeof($privileges); $i++) {
	      		if ($privileges[$i]->privilege_name == "Itemcategory_view") {
			    	$viewpage = TRUE;
				}
		    }
		    if ($viewpage) {
		    	$this->load->view('templates/header');
			  	$this->load->view('templates/nav', $data);	
			  	$this->load->view('Itemcategory_v');
			  	$this->load->view('templates/footer');
		    } else if ($viewpage == "") {
		    	redirect(site_url('dashboard'), 'refresh');	
		    }
	    }else{
	      redirect(site_url('login'), 'refresh');
	    }
	}
	
	public function ajax_list() {
		$session_data = $this->session->userdata('logged_in');
		$list = $this->tblItemcategory->get_datatables();
		$data = array();
		foreach ($list as $myList) {
			$row = array();
			$row[] = $myList->code;
			$row[] = $myList->description;
			$privileges = $session_data['privileges'];
			$button = '';
		    for ($i=0; $i<sizeof($privileges); $i++) { 
               if ($privileges[$i]->privilege_name == "Itemcategory_edit") {
					$button = $button.'<a class="btn btn-sm btn-primary" title="Edit" onclick="edit_Itemcategory('."'".$myList->id."'".')"><i class="glyphicon glyphicon-pencil"></i></a>';
			   } else if ($privileges[$i]->privilege_name == "Itemcategory_delete"){
				 	$button = $button.'<a class="btn btn-sm btn-danger" title="Delete" onclick="delete_Itemcategory('."'".$myList->id."'".')"><i class="glyphicon glyphicon-trash"></i></a>';	  
			   }
			}
			
			$row[] = $button;
			$data[] = $row;
		}
		
		$output = array("data"=>$data);
		echo json_encode($output);
	}

	public function ajax_edit($id)
	{
		$data = $this->tblItemcategory->get_by_id($id);
		echo json_encode($data);
	}

	public function ajax_add()
	{	
		$data = array(
		'code' => $this->input->post('code'),
		'description' => $this->input->post('description'),);
		$insert = $this->tblItemcategory->save($data);
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_update()
	{
		$data = array(
		'code' => $this->input->post('code'),
		'description' => $this->input->post('description'),);
		$this->tblItemcategory->update(array('id' => $this->input->post('id')), $data);
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_delete($id)
	{
		$this->tblItemcategory->delete_by_id($id);
		echo json_encode(array("status" => TRUE));
	}

	public function get_select2_items(){
		$arrData = array();
		$data = array();
		$get = $this->input->get();
		
		$this->db->select("id, description as text");
		$this->db->from($this->itemsCategoryTable);
		if(isset($get["term"]) && $get["term"]){
			$this->db->group_start();
			$this->db->like("description", $get["term"], "both");
			$this->db->group_end();
		}else{
			$this->db->limit(20);
		}
		$this->db->order_by("description", "ASC");
		$query = $this->db->get();

		if($query->num_rows() > 0){
			$data = $query->result();
		}
		
		$arrData["results"] = $data;
		echo json_encode($arrData);
	}
}
