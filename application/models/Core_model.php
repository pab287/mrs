<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Core_model extends CI_Model{
	private $jsList = array(), $cssList = array();
	private $title, $headerTitle, $bodyClass, $pageIdentifier;

	private $userdata = array();
	private $current_data_time = null;

	function __construct(){
		parent::__construct();
		if ($this->session->userdata("logged_in")) {
			$this->userdata = $this->session->userdata("logged_in");
		}

		$this->current_data_time = new DateTime(null, new DateTimeZone('Asia/Manila'));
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
					$html .= "<script src='{$currentUrl}'></script>\n\t";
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
					$html .= "<link href='{$currentUrl}' rel='stylesheet' type='text/css' />\n\t";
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

	function getCurrentSession()
	{
		if (!$this->userdata) return false;
		return $this->userdata;
	}

	function getUserLoggedIn()
	{
		if (!$this->userdata) return false;

		$loggedIn = $this->userdata;
		if ($loggedIn) {

			$lastname = (isset($loggedIn["lastname"]) && $loggedIn["lastname"]) ? $loggedIn["lastname"] : "";
			$firstname = (isset($loggedIn["firstname"]) && $loggedIn["firstname"]) ? $loggedIn["firstname"] : "";
			$middlename = (isset($loggedIn["middlename"]) && $loggedIn["middlename"]) ? $loggedIn["middlename"] : "";

			$currentUserData = (object)$this->getUserData($loggedIn["id"]);
			$currentRoleId = (isset($currentUserData->role_id) && $currentUserData->role_id) ? $currentUserData->role_id : 0;
			$currentDisplayName = (isset($currentUserData->display_name_1) && $currentUserData->display_name_1) ? $currentUserData->display_name_1 : "{$firstname} {$lastname}";

			$roleId = (isset($loggedIn["role_id"]) && $loggedIn["role_id"]) ? $loggedIn["role_id"] : $currentRoleId;
			$groupId = (isset($loggedIn["group_id"]) && $loggedIn["group_id"]) ? $loggedIn["group_id"] : 0;

			$arrData = array();
			$arrData["id"] = $loggedIn["id"];
			$arrData["employee_id"] = $loggedIn["emp_id"];
			$arrData["username"] = $loggedIn["username"];
			$arrData["display_name"] = $currentDisplayName;
			$arrData["email"] = $loggedIn["email"];
			$arrData["company"] = (isset($loggedIn["company"]) && $loggedIn["company"])? $loggedIn["company"]: null;
			$arrData["department"] = (isset($loggedIn["department"]) && $loggedIn["department"])? $loggedIn["department"]: null;
			$arrData["group_id"] = $groupId;
			$arrData["role_id"] = $roleId;

			return $arrData;
		}
	}

	public function getUserId(){
		$userData = $this->userdata;
		if (isset($userData["id"]) && $userData["id"]) {
			return $userData["id"];
		} else {
			return false;
		}
	}

	public function getCurrentEmployeeId(){
		$userData = $this->userdata;
		if (isset($userData["emp_id"]) && $userData["emp_id"]) {
			return $userData["emp_id"];
		} else {
			return false;
		}
	}

	/*** new function User Data ***/
	public function getUserData($id = null){
		if (!$this->userdata) return false;

		$session = $this->userdata;
		$userId = ($id) ? $id : $session["id"];
		if ($userId) {
			$arrData = array();
			$tableEmployees = "gccmaster.tblemployees a";
			$tableUsers = "gccmaster.tblusers b";

			$this->db->select("a.id, a.biometricno, a.idno, a.lastname, a.firstname, a.middlename, a.suffix, a.employee_status, b.role_id, b.group_id, b.email, b.username, b.reset_pin, b.is_suspended");
			$this->db->from($tableEmployees);
			$this->db->join($tableUsers, "b.emp_id = a.id", "left");
			$this->db->where("b.id", $userId);
			$query = $this->db->get();
			if ($query->num_rows() == 1) {
				$row = $query->row_array();
				$tempData = $this->getEmployeeCompanyData($row["id"]);
				$data = $this->getDisplayName($row);
				if ($data) {
					foreach ($data as $key => $value) {
						$row[$key] = $value;
					}
				}

				if($tempData){
					$row["company_id"] = $tempData->company_id;
					$row["department_id"] = $tempData->department_id;
					$row["position"] = $tempData->position;
				}

				return $row;
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	public function getEmployeeData($id = null){
		if (!$this->userdata) return false;

		$session = $this->userdata;
		$employeeId = ($id) ? $id : $session["emp_id"];
		if ($employeeId) {
			$arrData = array();
			$tableEmployees = "gccmaster.tblemployees a";
			$tableUsers = "gccmaster.tblusers b";

			$this->db->select("a.id, a.biometricno, a.idno, a.lastname, a.firstname, a.middlename, a.suffix, a.employee_status, b.role_id, b.group_id, b.email, b.username, b.reset_pin, b.is_suspended");
			$this->db->from($tableEmployees);
			$this->db->join($tableUsers, "b.emp_id = a.id", "left");
			$this->db->where("a.id", $employeeId);
			$query = $this->db->get();
			if ($query->num_rows() == 1) {
				$row = $query->row_array();
				$tempData = $this->getEmployeeCompanyData($employeeId);
				$data = $this->getDisplayName($row);
				if ($data) {
					foreach ($data as $key => $value) {
						$row[$key] = $value;
					}
				}

				if($tempData){
					$row["company_id"] = $tempData->company_id;
					$row["department_id"] = $tempData->department_id;
					$row["position"] = $tempData->position;
				}

				return $row;
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	public function getEmployeeCompanyData($employee_id=null){
		$arrData = array();
		if($employee_id){
			$sqlSelect = "a.*, IFNULL(b.id, 0) as temp_company_id, b.code as company_code, b.description as company_description, ";
			$sqlSelect .= "IFNULL(c.id, 0) as temp_department_id, c.code as department_code, c.description department_description, ";
			$sqlSelect .= "IFNULL(d.id, 0) as temp_position_id, d.name as position_name";
			$this->db->select($sqlSelect);
			$this->db->from("gccmaster.tblemployees a");
			$this->db->join("gcchris.tblcompanies b", "b.id = a.company_id", "LEFT");
			$this->db->join("gcchris.tbldepartments c", "c.id = a.department_id", "LEFT");
			$this->db->join("gcchris.tblposition d", "d.id = a.position", "LEFT");
			$this->db->where("a.id", $employee_id);
			$query = $this->db->get();

			if($query->num_rows() == 1){
				$row = $query->row();
				if($row->temp_company_id){
					$row->company_id = $row->company_code;
				}
				if($row->temp_department_id){
					$row->department_id = $row->department_code;
				}
				if($row->temp_position_id){
					$row->position = $row->position_name;
				}
				$arrData = $row;
			}
		}

		return $arrData;
	}

	public function getDisplayName($arrData = array())
	{
		if ($arrData) {
			$lastname = $arrData["lastname"];
			$firstname = $arrData["firstname"];
			$middlename = strtoupper($arrData["middlename"]);
			$suffix = strtoupper($arrData["suffix"]);

			$nSuffix = "";
			$nMiddleName = "";

			if ($suffix !== "" && ($suffix !== "N/A" && $suffix !== "NONE")) {
				$nSuffix = $suffix;
			}
			if ($middlename !== "" && ($middlename !== "N/A" && $middlename !== "NONE")) {
				$nMiddleName = $middlename;
			}

			$displayName1 = "";
			$displayName2 = "";

			$nMiddleName = trim($nMiddleName);
			$nMiddleName = substr($nMiddleName, 0, 1);
			$nMiddleName = ($nMiddleName) ? "{$nMiddleName}." : "";
			if ($nMiddleName && $nSuffix) {
				$displayName1 = "{$lastname}, {$firstname} {$nMiddleName} {$nSuffix}";
				$displayName2 = "{$firstname} {$nMiddleName} {$lastname} {$nSuffix}";
			} else if ($nSuffix) {
				$displayName1 = "{$lastname}, {$firstname} {$nSuffix}";
				$displayName2 = "{$firstname} {$lastname} {$nSuffix}";
			} else if ($nMiddleName) {
				$displayName1 = "{$lastname}, {$firstname} {$nMiddleName}";
				$displayName2 = "{$firstname} {$nMiddleName} {$lastname}";
			} else {
				$displayName1 = "{$lastname}, {$firstname}";
				$displayName2 = "{$firstname} {$lastname}";
			}

			$displayName1 = strtoupper($displayName1);
			$displayName2 = strtoupper($displayName2);

			$data = array();
			$data["display_name_0"] = $displayName1;
			$data["display_name_1"] = $displayName2;

			return $data;
		} else {
			return false;
		}
	}

	/*** new 102518 ***/

	public function send_email($module, $email_title, $content_title, $content, $overrideMailer = array()){
		$email_module = $this->getEmailModule($module);
		if($email_module){
			// original source code
			// $sendTo = unserialize($email_module->send_to);
			// $sendCc = unserialize($email_module->cc_to);
			// $sendBcc = unserialize($email_module->bcc_to);

			// $sendTo = (isset($overrideMailer["send_to"]) && $overrideMailer["send_to"])? $overrideMailer["send_to"]: $sendTo;
			// $sendCc = (isset($overrideMailer["send_cc"]) && $overrideMailer["send_cc"])? $overrideMailer["send_cc"]: $sendCc;
			// $sendBcc = (isset($overrideMailer["send_bcc"]) && $overrideMailer["send_bcc"])? $overrideMailer["send_bcc"]: $sendBcc;

			// $sendToData = ($sendTo && is_array($sendTo))? implode(",", $sendTo): "";
			// $ccToData = ($sendCc && is_array($sendCc))?implode(",", $sendCc): "";
			// $bccToData = ($sendBcc && is_array($sendBcc))?implode(",", $sendBcc): "";

			// $emailSender = $this->doMailer($email_title, $overrideMailer);

			// $sendToData = ($sendToData)? $sendToData: "jp03@gccph.com";
			// $emailSender->to($sendToData);
			// if($ccToData){
			// 	$emailSender->cc($ccToData);
			// }
			// if($bccToData){
			// 	$emailSender->bcc($bccToData);
			// }
			// $content_title = ($content_title)? $content_title: "";
			// $content = ($content)? $content: "";

			// if($content_title && $content){
			// 	$emailSender->subject($content_title);
			// 	$emailSender->message($content);
			// 	$sent = @$emailSender->send();

			// 	if($sent){ return true;	}
			// 	else{ return false; }
			// }else{ return false; }
			// original source code

			// temp
			return true;
			// temp

		}else{ return false; }
    }

	private function doMailer($email_title=null, $overrideMailer=array()){
		$serverName = $_SERVER['SERVER_NAME'];
        $serverName = strtolower($serverName);
		$email_title = ($serverName == "localhost" || $serverName == "dev.gccph.com")? $email_title." [ DEVELOPMENT SERVER ] ": $email_title;
		
		$smtpUser = (isset($overrideMailer["email_user"]) && $overrideMailer["email_user"])? $overrideMailer["email_user"]: "gcceforms@gmail.com";
		$smtpPassword = (isset($overrideMailer["email_pass"]) && $overrideMailer["email_pass"])? $overrideMailer["email_pass"]: "Sc0t2366";

		$config = Array(
            'protocol' => 'smtp',
            'smtp_host' => 'smtp.googlemail.com',
            'smtp_port' => 587, /*** 465 ***/
            'smtp_crypto' => 'tls', /*** ssl ***/
            'smtp_user' => $smtpUser,
            'smtp_pass' => $smtpPassword,
            'smtp_mailtype' => 'html',
            'charset' => 'utf-8',
            'wordwrap' => TRUE,
        );

		if(isset($overrideMailer["config"]) && $overrideMailer["config"]){
            foreach ($overrideMailer["config"] as $key => $value) {
                $config[$key] = $value;
            }
		}

        if ($this->email->initialize($config)) {
            $this->email->set_newline("\r\n");
            $this->email->set_mailtype("html");
            $this->email->from($smtpUser, $email_title);

            return $this->email;
        } else {
            return false;
		}

		return $this->email;
	}

	private function getEmailModule($module=null){
		if($module){
			$this->db->from("gccmaster.email_template");
			$this->db->where('name',$module);
			$this->db->where('send_email', 1);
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

	function getTimeAgo($timestamp){
		$time_ago = strtotime($timestamp);
        $current_time = time();
        $time_difference = $current_time - $time_ago;
        $seconds = $time_difference;

        $minutes = round($seconds / 60); // value 60 is seconds
        $hours = round($seconds / 3600); //value 3600 is 60 minutes * 60 sec
        $days = round($seconds / 86400); //86400 = 24 * 60 * 60;
        $weeks = round($seconds / 604800); // 7*24*60*60;
        $months = round($seconds / 2629440); //((365+365+365+365+366)/5/12)*24*60*60
        $years = round($seconds / 31553280); //(365+365+365+365+366)/5 * 24 * 60 * 60

        if ($seconds <= 60) {
            return "Just Now";
        } else if ($minutes <= 60) {
            if ($minutes == 1) {
                return "one minute ago";
            } else {
                return "$minutes minutes ago";
            }
        } else if ($hours <= 24) {
            if ($hours == 1) {
                return "an hour ago";
            } else {
                return "$hours hrs ago";
            }
        } else if ($days <= 7) {
            if ($days == 1) {
                return "yesterday";
            } else {
                return "$days days ago";
            }
        } else if ($weeks <= 4.3) {
            if ($weeks == 1) {
                return "a week ago";
            } else {
                return "$weeks weeks ago";
            }
        } else if ($months <= 12) {
            if ($months == 1) {
                return "a month ago";
            } else {
                return "$months months ago";
            }
        } else {
            if ($years == 1) {
                return "one year ago";
            } else {
                return "$years years ago";
            }
        }
    }

	function po_logs($id, $msg, $type, $action){
		$userId = $this->getUserId();
		
		$data = array(
			'po_id' => $id,
			'type' => $type,
			'msg' => $msg,
			'user_id' => $userId,
			'action' => $action,
		);

		$query = $this->db->insert('gccmrs.po_logs', $data);
		if($query){
			return true;
		}else{
			return false;
		}
	}
}