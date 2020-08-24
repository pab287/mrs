
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->library('session');
		$this->load->model('Dashboard_m');
		$this->load->model('Mrs_detail_m');
		$this->core_layout->setPageIdentifier("dashboard");
		$this->core_layout->addJs("plugins/counterup/jquery.counterup.min.js");
		$this->core_layout->addJs("plugins/counterup/jquery.waypoints.min.js");
	}

	public function index()
	{
		if($this->session->userdata('logged_in'))
	    {
	      $session_data = $this->session->userdata('logged_in');
	      $data['id'] = $session_data['id'];
	      $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
	      $data['privileges'] = $session_data['privileges'];
		  $data['group_id'] = $session_data['group_id'];
		  $privileges = $session_data['privileges'];
		  $data = $this->update_privileges($data);
	      $this->load->view('templates/header');
		  $this->load->view('templates/nav', $data);
		  $this->load->view('dashboard_v');
		  $this->load->view('templates/footer');

	    }
	    else
	    {
	      //If no session, redirect to login page
	      //redirect('Login', 'refresh');
	    	redirect("http://".$_SERVER["HTTP_HOST"]."/mrs/login", 'refresh');
	    }
	}

	private function update_privileges($data)
	{
		$new_privileges = $this->Dashboard_m->get_privileges_by_id($data['id']);
		$old_privilege_ids = array();

		for ($i=0; $i<sizeof($data['privileges']); $i++) { 
			$old_privilege_ids[] = $data['privileges'][$i]->privilege_name;
		}

		foreach ($new_privileges as $new_privilege)
		{
			if(!in_array($new_privilege->privilege_name, $old_privilege_ids))
			{
				$data['privileges'][] = $new_privilege;
			}
		}

		$old_userdata = $this->session->userdata('logged_in');

		$old_userdata['privileges'] = $data['privileges'];

		$this->session->set_userdata("logged_in", $old_userdata);
		// var_dump($old_userdata);

		return $old_userdata;
	}

	public function logout()
	{
		$this->session->unset_userdata('logged_in');
		session_destroy();
		redirect('login', 'refresh');
	}

	public function ajax_change_pw($id)
	{
		$user = $this->Dashboard_m->get_by_id($id);
		if (MD5($this->input->post('oldpw')) == $user->password) {
			$session_data = $this->session->userdata('logged_in');
			//date_default_timezone_set('Asia/Singapore');
		    //$date = date('Y-m-d H:i:s');
			$data = array(
					'password' => MD5($this->input->post('newpw')),
					//'added_by' => $session_data['username'],
					//'added_date' => $date,
				);
			$this->Dashboard_m->update(array('id' => $id), $data);
			echo json_encode(array("status" => "true"));			
		} else {
			echo json_encode(array("status" => "false"));
		}	
	}

	public function ajax_change_pin($id)
	{
		$user = $this->Dashboard_m->get_by_id($id);
		if ($this->input->post('oldpin') == $user->reset_pin) {
			$session_data = $this->session->userdata('logged_in');
			//date_default_timezone_set('Asia/Singapore');
		    //$date = date('Y-m-d H:i:s');
			$data = array(
					'reset_pin' => $this->input->post('pin'),
					//'added_by' => $session_data['username'],
					//'added_date' => $date,
				);
			$this->Dashboard_m->update(array('id' => $id), $data);
			echo json_encode(array("status" => "true"));			
		} else {
			echo json_encode(array("status" => "false"));
		}	
	}

	

	

	public function ajax_check_pin($id) 
	{
		$user = $this->Dashboard_m->get_by_id($id);
		if ($user->reset_pin == "0") {
			echo json_encode(array("status" => "true"));			
		} else {
			echo json_encode(array("status" => "false"));
		}
	}

	public function ajax_create_new_pin()
	{
		$id = $this->input->post('id');
		$data = array(
				'reset_pin' => $this->input->post('pin_no'),
			);
		$this->Dashboard_m->update(array('id' => $id), $data);
		echo json_encode(array("status" => "true"));			
	}

	function get_current_record_count(){
		$data = $this->Dashboard_m->getCurrentRecordCount();
		echo json_encode($data);
	}
}
