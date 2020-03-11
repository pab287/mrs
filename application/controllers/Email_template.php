<?php
class Email_template extends CI_Controller{
	function __construct(){
		parent::__construct();
		$this->load->library('session');
	}
	function index(){
		if($this->session->userdata('logged_in'))
        {
			$this->core_layout->setPageIdentifier("email_template");
            $session_data = $this->session->userdata('logged_in');
            $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
            $data['id'] = $session_data['id'];
            $data['privileges'] = $session_data['privileges'];
            $data['userid'] = $session_data['id'];
            $data['group_id'] = $session_data['group_id'];
            $privileges = $session_data['privileges'];
            $viewpage = "";
            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "view_pr") {
                    $viewpage = TRUE;
                }
            }
			
			$this->load->view('templates/header');
			$this->load->view('templates/nav',$data);
			$this->load->view('templates/email/index');
			$this->load->view('templates/footer');
        }
        else
        {
          redirect('login', 'refresh');
        } 
	}
	
	function test($curl=false){
		if($curl){
			echo "this is a test receiver !";
		}else{
			var_dump("test asdf 123");
		}
    }
    
    function test_send_email(){
        $module = "test_send_email";
        $email_title = "test sending email";
        $content_title = "test";
        $content = "test content message";
        
        $sent = $this->core_layout->send_email($module, $email_title, $content_title, $content);
        if($sent){
            echo "sent";
        }else{
            echo "failed";
        }
    }
}