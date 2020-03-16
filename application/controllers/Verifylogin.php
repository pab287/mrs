<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class VerifyLogin extends CI_Controller {

 function __construct()
 {
   parent::__construct();
   $this->load->model('Login_m','',TRUE);
   $this->load->library('session');
 }

 function index()
 {
   //This method will have the credentials validation
   $this->load->library('form_validation');

   $this->form_validation->set_rules('username', 'Username', 'trim|required|prep_for_form');
   $this->form_validation->set_rules('password', 'Password', 'trim|required|callback_check_database|prep_for_form');

   if($this->form_validation->run() == FALSE)
   {
     //Field validation failed.  User redirected to login page
     $this->load->view('login_v');
   }
   else
   {
     /*$result = $this->Login_m->login($username, $password);
     foreach($result as $row)
     {
       if ($row->is_logged_in == 1) {
         $this->form_validation->set_message('check_database', 'This username is already logged in from another device.');
         return false;
       } else if ($row->is_suspended == 1) {
         $this->form_validation->set_message('check_database', 'This username is suspended.');
         return false;
       } else {*/
         //Go to private area
         redirect('Dashboard', 'refresh');
       /*}
     }*/
   }
 }

 function check_database($password, $isMD5=false)
 {
   //Field validation succeeded.  Validate against database
   $username = $this->input->post('username');
   //query the database
   $result = $this->Login_m->login($username, $password, $isMD5);
   if($result)
   {
     $id = $result['0']->id;
     $privileges = $this->Login_m->get_privileges_by_id($id);
     $sess_array = array();
     foreach($result as $row)
     {
       if ($row->is_suspended == 1) {
         $this->form_validation->set_message('check_database', 'This user account is suspended.');
         return false;
       } else {
         $sess_array = array(
           'id' => $row->id,//tbluser_id
           'emp_id'=>$row->emp_id,
           'username' => $row->username,
           'firstname' => $row->firstname,
           'lastname' => $row->lastname,
           'privileges' => $privileges,
           'group_id' => $row->group_id,
           'email' => $row->email
         );
         $this->session->set_userdata('logged_in', $sess_array);
         return TRUE;
       }
     }
   }
   else
   {
     $this->form_validation->set_message('check_database', 'Invalid username or password');
     return false;
   }
 }

 function redirect_portal(){
  if($this->session->userdata('logged_in')){
    $session_data = $this->session->userdata('logged_in');
    $data['id'] = $session_data['id'];
    $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
    $data['privileges'] = $session_data['privileges'];
    $data['group_id'] = $session_data['group_id'];
    $data = $this->update_privileges($data);
    
    redirect("http://".$_SERVER["HTTP_HOST"]."/portal", 'refresh');
  }else{
    redirect("http://".$_SERVER["HTTP_HOST"]."/login", 'refresh');
  }
 }

 private function update_privileges($data=array()){
  $new_privileges = $this->Login_m->get_privileges_by_id($data['id']);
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
  return $old_userdata;
}
}