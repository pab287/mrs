<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Request extends CI_Controller{
	protected $sessionData;
    public function __construct(){
        parent::__construct();
		$this->load->model("request_item_m", "request_item");
	}
	
	function reports(){
		if($this->session->userdata('logged_in')){
			$this->core_layout->addJs("js/vue.min.js");
			$this->core_layout->setPageIdentifier("request_item_report");

			$session_data = $this->session->userdata('logged_in');
			$data['id'] = $session_data['id'];
			$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
			$data['privileges'] = $session_data['privileges'];
			$data['group_id'] = $session_data['group_id'];
			$privileges = $session_data['privileges'];
			$viewpage = false;
			for ($i=0; $i<sizeof($privileges); $i++) {
				if($privileges[$i]->privilege_name == "Mrs_view"){
					$viewpage = true;
				}
			}

			if ($viewpage){
				$this->load->view('templates/header');
				$this->load->view('templates/nav', $data);
				$this->load->view('request_report');
				$this->load->view('templates/footer');
			} else {
				redirect('dashboard', 'refresh');
			}
		}else{
			redirect('login', 'refresh');
		}
	}

	function index(){
		$this->core_layout->addJs("js/vue.min.js");
		$this->core_layout->addJs("js/jspdf.min.js");
		$this->core_layout->addJs("js/jspdf.plugin.autotable.js");
		$this->core_layout->setPageIdentifier("request_item");

		if($this->session->userdata('logged_in')){
			$session_data = $this->session->userdata('logged_in');
			$data['id'] = $session_data['id'];
			$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
			$data['privileges'] = $session_data['privileges'];
			$data['group_id'] = $session_data['group_id'];
			$privileges = $session_data['privileges'];
			$viewpage = false;
			for ($i=0; $i<sizeof($privileges); $i++) {
				if($privileges[$i]->privilege_name == "Mrs_view"){
					$viewpage = true;
				}
			}

			if ($viewpage){
				$this->load->view('templates/header');
				$this->load->view('templates/nav', $data);
				$this->load->view('Mrs_v');
				$this->load->view('templates/footer');
			} else {
				redirect('dashboard', 'refresh');
			}
		}else{
			redirect('login', 'refresh');
		}
	}

	function get_item_request($status = null){
		$data = $this->request_item->getRequestItem($status);

		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
	}

	function get_modal_search_item_request(){
		$data = $this->request_item->getModalSearchItemRequest();

		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
	}

	function get_request_item_comments($id=null, $mrsdetail_id=null){
		$data = $this->request_item->getCurrentRequestItemComments($id, $mrsdetail_id);

		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
	}

	function set_request_item_comment($id=null, $mrsdetail_id=null){
		$data = $this->request_item->setRequestItemComment($id, $mrsdetail_id);

		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
	}

	function update_request_item_comment_seen($id=null, $mrsdetail_id=null){
		$data = $this->request_item->updateRequestItemCommentSeen($id, $mrsdetail_id);

		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
	}
	function remove_current_request_item_comment(){
		$data = $this->request_item->removeCurrentRequestItemComment();

		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
	}

	function dashboard_unseen_comments_summary(){
		$data = $this->request_item->dashboardUnseenCommentSummary();

		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
	}

	function update_current_request_item_status($id=null){
		$data = $this->request_item->updateCurrentRequestItemStatus($id);

		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
	}

	function generate_image_uploads($id=null){
		$data = $this->request_item->generateImageUploads($id);

		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
	}

	function remove_uploaded_image($id=null){
		$data = $this->request_item->removeUploadedImage($id);

		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
	}

	function get_activity_log($id=null){
		$data = $this->request_item->getActivityLog($id);

		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
	}

	function optimize_request_item(){
		$data = $this->request_item->getRequestedItem();

		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
	}
}