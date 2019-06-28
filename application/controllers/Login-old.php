<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class login extends CI_Controller {
 
 function __construct()
 {
   parent::__construct();
 }
 
 function index()
 {
   $this->load->helper(array('form'));
   $this->load->view('login_v');
 }
 
}
