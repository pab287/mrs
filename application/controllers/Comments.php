<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Comments extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		
		$this->load->model('Comments_model','con');	
		$this->load->model('Users_m','users');		
		$this->load->library('session');
		$this->load->helper(array('form', 'url'));
		$this->load->database();
		//award_view_comment


	}

	public function index()
	{
		if($this->session->userdata('logged_in'))
        {
            $session_data = $this->session->userdata('logged_in');
            $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
            $data['privileges'] = $session_data['privileges'];
            $data['userid'] = trim($session_data['id'],"'");
            $data['group_id'] = $session_data['group_id'];
            $privileges = $session_data['privileges'];
            $viewpage = "";
            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Comment_view") {
                    $viewpage = TRUE;
                }
            }
            if ($viewpage) {
                $this->load->view('templates/header');
                $this->load->view('templates/nav',$data);
                $this->load->view('templates/footer');
            } else if ($viewpage == "") {
                redirect('dashboard', 'refresh');   
            }
        }
        else
        {
          //If no session, redirect to login page
          redirect('login', 'refresh');
        } 
		//Comment_view
	}

	public function ajax_add_comment()
	{	

			date_default_timezone_set('Asia/Singapore');
	    	$date = date('Y-m-d H:i:s');
			//$newDateTime = date('Y-m-d h:i:s', strtotime($date));
	    	//$date = date('Y-m-d g:i:s', strtotime($currentDateTime));
	    	$session_data = $this->session->userdata('logged_in');
			$data = array(
				'message' => $this->input->post('message'),
				'date' => $date,
				'user'=>$session_data['id'],
				'mrsid'=>$this->input->post('mrsdetails_id')
			);
			
			$insert = $this->con->save($data);
			echo json_encode(array("status" => TRUE,"mrsid"=>$this->input->post('mrsdetails_id')));
	}

	public function ajax_view_comment($id)
	{	

	  $list = $this->con->get_conversation($id); 
      $data = array();
      
      foreach($list as $myList) {
        
        $row = array();
		$getUsername = $this->users->get_by_id($myList->user);
        $row[]=$getUsername->firstname.' '.$getUsername->lastname;
		$row[]=$myList->message;
		date_default_timezone_set('Asia/Singapore');
		$datecr8 = date_create($myList->date);
		date_default_timezone_set('Asia/Singapore');
		//date('Y-m-d g:i:s', strtotime($datecr8));//
		$mydate =  date('Y-m-d h:i:s A', strtotime($myList->date));// date_create($myList->date);
	    $date = $mydate;//date_format($mydate, 'Y-m-d g:i:s A');

		$row[]=$date;
       // print_r($myList);
        $data[] = $row;
      }
      
          $output = array(
        "data" => $data,);
      //output to json format
      echo json_encode($output);
	}
}
