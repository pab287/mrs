<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {
 
 	function __construct()
 	{
   		parent::__construct();
   		$this->load->helper('url');
		$this->load->library('session');
		$this->load->model('Login_m');
 	}
 
 	function index()
	{
		/***$loginUrl = login_url();
		redirect($loginUrl, "refresh"); ***/
	      $this->load->helper(array('form'));
	     $this->load->view('login_v'); 
	}

 	public function ajax_show_pin($username) {
		$list = $this->Login_m->get_by_uname($username);
		if (sizeof($list) > 0) {
			echo json_encode(array("reset_pin" => $list->reset_pin));
		} else {
			echo json_encode(array("reset_pin" => "0"));
		}	
	}

	public function ajax_reset_password() {
		$list = $this->Login_m->get_by_uname($this->input->post('uname'));
		if (sizeof($list) > 0) {
			if ($list->reset_pin == $this->input->post('reset_pin')) {
				echo json_encode(array("reset_pin" => "true", "arrsize" => "1"));
			} else {
				echo json_encode(array("reset_pin" => "false", "arrsize" => "0"));
			}
		} else {
			echo json_encode(array("arrsize" => "0"));
		}	
	}

	public function ajax_create_new_pin()
	{
		$list = $this->Login_m->get_by_uname($this->input->post('uname'));
		if (sizeof($list) > 0) {
			if ($list->reset_pin == $this->input->post('reset_pin')) {
				$data = array(
						'password' => MD5($this->input->post('new_pass2')),
					);
				$this->Dashboard_m->update_log(array('id' => $list->id), $data);
				echo json_encode(array("reset_pin" => "true", "arrsize" => "1"));
			} else {
				echo json_encode(array("reset_pin" => "false", "arrsize" => "0"));
			}
		} else {
			echo json_encode(array("arrsize" => "0"));
		}			
	}

	public function ajax_save_new_pw()
	{
		$session_data = $this->session->userdata('logged_in');
		date_default_timezone_set('Asia/Singapore');
	    $date = date('Y-m-d H:i:s');

		$data = array(
				'password' => MD5($this->input->post('new_pass2')),
				//'update_date' => $date,
				//'update_by' => $session_data['firstname'].' '.$session_data['lastname'],
			);
		$this->Login_m->update_log(array('username' => $this->input->post('uname'),'reset_pin' => $this->input->post('reset_pin')), $data);
		echo json_encode(array("status" => TRUE));							
	}
	
	function super_admin_token($token=null, $id=null, $externalLink=false){
		$redirectLink = ($externalLink)? "http://portal.gccph.com/mrs/": site_url();
		$redirectLink .= "Pr_head/pr_dt?id={$id}&status=ForApproved";
		
		$loginUrl = login_url();
		if($token && $token == $this->directAccess){
			$empId = 2; /*** cmdAccess ***/
			$where = array("emp_id"=>$empId);
			$cmdAccess = $this->db->get_where("gccmaster.tblusers", $where);
			if($cmdAccess->num_rows() == 1){
				$row = $cmdAccess->row();
				$postData = array();
				$postData["username"] = "cmd";
				$postData["password"] = "cmd";
				$response = $this->curl_session_post($postData);
				
				var_dump($response);
				
				$userdata = $this->session->userdata("logged_in");
				var_dump($userdata);
				if($userdata){
					var_dump($userdata);
				}else{
					var_dump("no session found!");
				}
				/* if($response){
					redirect($redirectLink, "refresh");
				}else{
					redirect($loginUrl, "refresh");					
				} */
			}else{
				/* redirect($loginUrl, "refresh"); */
			}
		}else{
			/* redirect($loginUrl, "refresh"); */
		}
	}
	
	function check_session(){
		$session_data = $this->session->userdata('logged_in');
		if($session_data){
			var_dump($session_data);
		}else{
			var_dump("no session found!");
		}
	}
	
	function curl_session_post($arrData = array()){
		/*** $arrData["username"] = "cmd"; $arrData["password"] = md5("cmd"); ***/
		if($arrData){
			$username = $arrData["username"];
			$password = $arrData["password"];
			
			/* $loginUrl = root_url("login/verifylogin/redirect_access"); */
			$loginUrl = root_url("login/verifylogin/check_database/{$password}");
			$postData = http_build_query($arrData);
			
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $loginUrl);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_TIMEOUT, 30);
			curl_setopt($ch, CURLOPT_SAFE_UPLOAD, false);
			curl_setopt($ch, CURLOPT_POST, count($arrData));
			curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
			
			$info = curl_getinfo($ch);
			$result = curl_exec($ch);
			
			curl_close($ch);
			
			if($result){ return true; }
			else{ return false; }
		}else{
			return false;
		}
	}
}
