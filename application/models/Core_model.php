<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Core_model extends CI_Model{
	private $jsList = array(), $cssList = array();
	private $title, $headerTitle, $bodyClass, $pageIdentifier;
	function __construct(){
		parent::__construct();
		$this->load->library('email');
	}
	function addJs($path=null){
		if($path){
			$this->jsList[] = $path;
			return $this;
		}
	}
	function addCss($path=null){
		if($path){
			$this->cssList[] = $path;
			return $this;
		}
	}
	function getStoredJs(){
		$html = "";
		if($this->jsList){
			foreach($this->jsList as $list){
				$filePath = realpath("./assets/{$list}");
				if(file_exists($filePath)){
					$currentUrl = base_url("assets/{$list}");
					$html .= "<script src='{$currentUrl}'></script>";
				}
			}
		}
		return $html;
	}
	function getStoredCss(){
		$html = "";
		if($this->cssList){
			foreach($this->cssList as $list){
				$filePath = realpath("./assets/{$list}");
				if(file_exists($filePath)){
					$currentUrl = base_url("assets/{$list}");
					$html .= "<link href='{$currentUrl}' rel='stylesheet' type='text/css' />";
				}
			}
		}
		return $html;
	}
	function setPageTitle($title=null){
		if($title){
			$this->title = $title;
			return $this;
		}
	}
	function getPageTitle(){
		$html = "";
		if($this->title){ $html .= $this->title; }
		return $html;
	}
	function setHeaderTitle($title=null){
		if($title){
			$this->headerTitle = $title;
			return $this;
		}
	}
	function getHeaderTitle(){
		$html = "";
		if($this->headerTitle){	$html .= $this->headerTitle; }
		return $html;
	}
	function setBodyClass($class=null){
		if($class){
			$this->bodyClass = $class;
			return $this;
		}
	}
	function getBodyClass(){
		$html = "";
		if($this->bodyClass){ $html .= $this->bodyClass; }
		return $html;
	}
	function hasBodyClass(){
		return ($this->bodyClass !== "")? true: false;
	}
	function setPageIdentifier($identifier=null){
		if($identifier){
			$this->pageIdentifier = $identifier;
			return $this;
		}
	}
	function getPageIdentifier(){
		$html = "";
		if($this->pageIdentifier){ $html .= $this->pageIdentifier; }
		return $html;
	}
	function hasPageIdentifier(){
		return ($this->pageIdentifier)? true: false;
	}
	/*** function getSidebarNavigation($includes=array(), $isActive=0){
		$menuItems = array();
		$arrData = $this->acl_model->getAccessControlMenu($includes, $isActive);
		$menuItems["aclMenu"] = $arrData;
		$menuItems["roleResource"] = $this->authenticate->getRoleResource();
		
		$html = $this->load->view("access_control/html/side_nav", $menuItems, true);
		return $html;
	} ***/
	function generateCode($length = 13){
		$str = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
		$genCode = substr(str_shuffle($str), 0, $length);
		return $genCode;
	}
	
	/*** new 090318 ***/
	function getPrivilege(){
		if($this->session->userdata('logged_in')){
			$loggedIn = $this->session->userdata('logged_in');
			$privileges = (isset($loggedIn['privileges']) && $loggedIn['privileges'])? $loggedIn['privileges']: array();
			if($privileges){
				$arrPriv = array();
				foreach($privileges as $priv){
					$arrPriv[] = $priv->privilege_name;
				}
				
				if($arrPriv){ return $arrPriv; }
				else{ return false; }
			}else{	return false; }
		}else{ return false; }
	}
	
	function getUserPrivilege($privilege=null){
		if($privilege){
			$_priv = $this->getPrivilege();
			if($_priv && in_array($privilege, $_priv)){	return true; }
			else{ return false; }
		}else{ return false; }
	}
	/*** new 090318 ***/
	/*** new 102518 ***/
	function updateUserPrivileges($dbmodule=null){
		if($this->session->userdata('logged_in')){
			$loggedIn = $this->session->userdata('logged_in');
			if(isset($loggedIn["id"]) && $loggedIn["id"]){
				$privileges = $this->getPrivilegesById($loggedIn["id"], $dbmodule);
				if($privileges){
					$loggedIn["privileges"] = $privileges;
					$this->session->set_userdata('logged_in', $loggedIn);
				}
			}
		}
	}
	
	function getPrivilegesById($id=null, $dbmodule=null){
	    $this->db->select('a.privilege_id, b.privilege_name');
		$fromDatabase = "gccmaster.tblprivilegeusers a";
		$joinDatabase = "gccmaster.tblprivileges b";
		
		if($dbmodule){
			$fromDatabase = "{$dbmodule}.tblprivilegeusers a";
			$joinDatabase = "{$dbmodule}.tblprivileges b";
		}
		
	    $this->db->from($fromDatabase);
	    $this->db->join($joinDatabase,'b.id = a.privilege_id');
	    $this->db->where('a.user_id',$id);
	    $this->db->order_by('a.privilege_id','asc');
	    $query = $this->db->get();
	    return $query->result();
    }
	
	function getUserLoggedIn(){
		if($this->session->userdata('logged_in')){
			$loggedIn = $this->session->userdata('logged_in');
			if($loggedIn){
				$lastname = (isset($loggedIn["lastname"]) && $loggedIn["lastname"])? $loggedIn["lastname"]: "";
				$firstname = (isset($loggedIn["firstname"]) && $loggedIn["firstname"])? $loggedIn["firstname"]: "";
				$middlename = (isset($loggedIn["middlename"]) && $loggedIn["middlename"])? $loggedIn["middlename"]: "";
				
				$arrData = array();
				$arrData["id"] = $loggedIn["id"];
				$arrData["employee_id"] = $loggedIn["emp_id"];
				$arrData["username"] = $loggedIn["username"];
				$arrData["display_name"] = "{$firstname} {$lastname}";
				$arrData["email"] = $loggedIn["email"];
				$arrData["company"] = $loggedIn["company"];
				$arrData["department"] = $loggedIn["department"];
				$arrData["group_id"] = $loggedIn["group_id"];
				
				return $arrData;
			}else{
				return false;
			}
		}else{
			return false;
		}
	}
	/*** new 102518 ***/
	
	public function send_email($module, $email_title, $content_title, $content, $overrideMailer = array()){
		$email_module = $this->getEmailModule($module);
		if($email_module){
			$sendTo = unserialize($email_module->send_to);
			$sendCc = unserialize($email_module->cc_to);
			$sendBcc = unserialize($email_module->bcc_to);
			
			$sendTo = (isset($overrideMailer["send_to"]) && $overrideMailer["send_to"])? $overrideMailer["send_to"]: $sendTo;
			$sendCc = (isset($overrideMailer["send_cc"]) && $overrideMailer["send_cc"])? $overrideMailer["send_cc"]: $sendCc;
			$sendBcc = (isset($overrideMailer["send_bcc"]) && $overrideMailer["send_bcc"])? $overrideMailer["send_bcc"]: $sendBcc;
			
			$sendToData = ($sendTo && is_array($sendTo))? implode(",", $sendTo): "";
			$ccToData = ($sendCc && is_array($sendCc))?implode(",", $sendCc): "";
			$bccToData = ($sendBcc && is_array($sendBcc))?implode(",", $sendBcc): "";
			
			$emailSender = $this->doMailer($email_title, $overrideMailer);
			
			$sendToData = ($sendToData)? $sendToData: "jp03@gccph.com";
			$emailSender->to($sendToData);
			if($ccToData){
				$emailSender->cc($ccToData);				
			}
			if($bccToData){
				$emailSender->bcc($bccToData);				
			}
			$content_title = ($content_title)? $content_title: "";
			$content = ($content)? $content: "";
			
			if($content_title && $content){
				$emailSender->subject($content_title);
				$emailSender->message($content);
				$sent = $emailSender->send();
				
				if($sent){ return true;	}
				else{ return false; }
			}else{ return false; }
			
		}else{ return false; }
    }
	
	private function doMailer($email_title=null, $overrideMailer=array()){
		$smtpUser = (isset($overrideMailer["email_user"]) && $overrideMailer["email_user"])? $overrideMailer["email_user"]: "gcceforms@gmail.com";
		$smtpPassword = (isset($overrideMailer["email_pass"]) && $overrideMailer["email_pass"])? $overrideMailer["email_pass"]: "Sc0t2366";
		
		$config = Array(
			'protocol' => 'smtp',
			'smtp_host' => 'ssl://smtp.googlemail.com',
			'smtp_port' => 465,
			'smtp_user' => $smtpUser,
			'smtp_pass' => $smtpPassword,
			'smtp_mailtype' => 'html',
			'charset'   => 'utf-8',
			'wordwrap'   => TRUE,
		);
		
		$this->email->initialize($config);
		$this->email->set_newline("\r\n");
		$this->email->set_mailtype("html");
		$this->email->set_newline("\r\n");
		$this->email->from($smtpUser, $email_title);
		
		return $this->email;
	}
	
	private function getEmailModule($module=null){
		if($module){
			$this->db->from("gccmaster.email_template");
			$this->db->where('name',$module);
			$query = $this->db->get();
			if($query->num_rows() == 1){
				$row = $query->row();
				return $row;
			}else{
				return false;
			}
		}else{
			return false;
		}
	}
}