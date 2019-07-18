<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Example extends CI_Controller {
	protected $sessionData;
	function __construct(){
		parent::__construct();
		$this->load->library('session');
		$this->sessionData = $this->session->userdata('logged_in');
		$this->core_layout->addJs("js/vue.min.js");
		$this->core_layout->addJs("js/knockout.js");
	}
	
	public function index(){
	    //Load the library
	    $this->load->library('html2pdf');
	    
	    //Set folder to save PDF to
	    $this->html2pdf->folder('./assets/pdfs/');
	    
	    //Set the filename to save/download as
	    $this->html2pdf->filename('test.pdf');
	    
	    //Set the paper defaults
	    $this->html2pdf->paper('a4', 'portrait');
	    
	    $data = array(
	    	'title' => 'PDF Created',
	    	'message' => 'Hello World!'
	    );
	    
	    //Load html view
	    $this->html2pdf->html($this->load->view('pdf', $data, true));
	    
	    if($path = $this->html2pdf->create('download')) {
	    	//PDF was successfully saved or downloaded
	    	echo 'PDF saved '.$path;
	    }
    }
    
	public function mail_pdf(){
		//Load the library
	    $this->load->library('html2pdf');
	    
	    $this->html2pdf->folder('./assets/pdfs/');
	    $this->html2pdf->filename('email_test.pdf');
	    $this->html2pdf->paper('a4', 'portrait');
	    
	    $data = array(
	    	'title' => 'PDF Created',
	    	'message' => 'Hello World!'
	    );
	    //Load html view
	    $this->html2pdf->html($this->load->view('pdf', $data, true));
	    
	    //Check that the PDF was created before we send it
	    if($path = $this->html2pdf->create('save')) {

	    	$config = Array(
	           'protocol' => 'smtp',
	           'smtp_host' => 'ssl://mail.gccph.com',  
	           'smtp_port' => 465, 
	           'smtp_user' => 'jclucasan@gccph.com',
	           'smtp_pass' => 'admin123!',
	           'mailtype'  => 'html', 
	           'charset'   => 'utf-8',//'iso-8859-1'
	        );   

        	$this->load->library('email', $config);
	    	
			//$this->load->library('email');

			$this->email->from('jclucasan@gccph.com', 'Your Name');
			$this->email->to('jclucasan@gmail.com'); 
			
			$this->email->subject('Email PDF Test');
			$this->email->message('Testing the email a freshly created PDF');	

			$this->email->attach($path);

			$this->email->send();
			
			echo $this->email->print_debugger();					
	    }
    }
	
	private function get_procedure($state="pending"){
		if($state){
			$getCanvassedItems = "CALL get_canvassed_items('{$state}')";
			$query = $this->db->query($getCanvassedItems);
			if($query->num_rows() > 0){ return $query->result(); }
			else{ return false; }
		}else{ return false; }
	}
	
	function canvass_testing2($state="pending"){
		$session_data = $this->sessionData;
			
		$data['id'] = $session_data['id'];
		$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
		$data['privileges'] = $session_data['privileges'];
		$data['group_id'] = $session_data['group_id'];
		
		$_state = array();
		$_state["state"] = $state;
		/* $_state["rs_items"] = $this->get_procedure($state); */
		$_state["all_canvassed"] = $this->get_all_canvassed_item();
		$this->load->view('templates/header');
		$this->load->view('templates/nav',$data);
		$this->load->view('canvass_sheet_v4', $_state);
		$this->load->view('templates/footer');
	}
	
	function test_canvassing_data(){
		$post = $this->input->post();
		$state = (isset($post["state"]) && $post["state"])? $post["state"]: "pending";
		$resultset = array();
		$sqlSelect = "a.description, a.requested_qty, a.uom, a.id as body_id, b.mrscontrolno, b.id, b.project, b.purpose, b.purpose_reason, c.id as itemid, ";
		$sqlSelect .= "c.s1name, c.s2name, c.s3name, c.s4name, c.s5name, ";
		$sqlSelect .= "c.s1comment, c.s2comment, c.s3comment, c.s4comment, c.s5comment, ";
		$sqlSelect .= "c.s1remarks, c.s2remarks, c.s3remarks, c.s4remarks, c.s5remarks, ";
		$sqlSelect .= "d.inventorycode";
		$this->db
			->select($sqlSelect)
			->from("mrsdetails a")
			->join("mrshead b", "b.id = a.mrshead_id", "left")
			->join("itemsupplier c", "c.mrsdetailid = a.id", "left")
			->join("inventoryitems d", "d.item_description LIKE CONCAT('%', a.description, '%')", "left")
			->where("itemStatus", $state)
			->group_by("a.id, b.id, c.id")
			->order_by("b.date_encoded", "DESC");
		
		$query = $this->db->get();
		if($query->num_rows() > 0){
			$result = $query->result_array();
			$resultset["data"] = $result;
			$resultset["resultsTotal"] = $query->num_rows();
		}else{
			$resultset["data"] = array();
		}
		
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($resultset));
	}
	
	function get_all_canvassed_item($jsonData=false){
		$this->load->model("canvassed_m", "canvassed");
		
		$cc = array("php", "usd");
		$arrCurrency = $this->canvassed->customCurrencies($cc);
		
		$data = array();
		$query = $this->db->get("itemsupplier_meta");
		if($query->num_rows() > 0){
			foreach($query->result() as $rs){
				$data[$rs->meta_id][$rs->meta_field] = unserialize($rs->meta_value);
			}
		}
		$ndata = array();
		if($data){
			foreach($data as $key => $value){
				for($i=1; $i<=5; $i++){
					$columnCanvass = "";
					$brand = (isset($value["s{$i}brand"]) && $value["s{$i}brand"])? $value["s{$i}brand"]: array();
					$amount = (isset($value["s{$i}amount"]) && $value["s{$i}amount"])? $value["s{$i}amount"]: array();
					$currency = (isset($value["s{$i}currency"]) && $value["s{$i}currency"])? $value["s{$i}currency"]: array();
					
					if($brand && $amount){
						foreach($brand as $ii => $vv){
							$cbrand = ($vv)? $vv: "";
							/* $camount = ($amount[$ii])? number_format(floatval($amount[$ii]), 2, ".", ",") : "0.00"; */
							$camount = ($amount[$ii])? $amount[$ii] : "0.00";
							$ccurrency = (isset($currency[$ii]) && $currency[$ii])? $currency[$ii]: "php";
							$_ncurr = $arrCurrency[$ccurrency];
							
							$rowCanvass = "{$cbrand} {$camount}";
							if($cbrand || $camount){
								if($cbrand){
									$columnCanvass .= "<p class='brand-list'><small>{$cbrand} - <strong>{$_ncurr}{$camount}</strong></small></p>";									
								}else{
									$columnCanvass .= "<p class='brand-list'><small><strong>{$_ncurr}{$camount}</strong></small></p>";									
								}
							}
						}						
					}
					$ndata["canvass{$key}{$i}"] = $columnCanvass;
				}
			}
		}
		
		if($jsonData){
			$this->output
				->set_content_type('json')
				->set_output(json_encode($ndata));
		}else{
			return $ndata;			
		}
	}
	
	function get_all_canvassed(){
		$sqlSelect = "a.id as id, b1.meta_value as s1brand, b2.meta_value as s2brand, b3.meta_value as s3brand, b4.meta_value as s4brand, b5.meta_value as s5brand, ";
		$sqlSelect .= "a1.meta_value as s1amount, a2.meta_value as s2amount, a3.meta_value as s3amount, a4.meta_value as s4amount, a5.meta_value as s5amount";
		$this->db->select($sqlSelect)
			->from("itemsupplier a")
			->join("itemsupplier_meta b1", "b1.meta_id = a.id and b1.meta_field = 's1brand'", "left")
			->join("itemsupplier_meta b2", "b2.meta_id = a.id and b2.meta_field = 's2brand'", "left")
			->join("itemsupplier_meta b3", "b3.meta_id = a.id and b3.meta_field = 's3brand'", "left")
			->join("itemsupplier_meta b4", "b4.meta_id = a.id and b4.meta_field = 's4brand'", "left")
			->join("itemsupplier_meta b5", "b5.meta_id = a.id and b5.meta_field = 's5brand'", "left")
			->join("itemsupplier_meta a1", "a1.meta_id = a.id and a1.meta_field = 's1amount'", "left")
			->join("itemsupplier_meta a2", "a2.meta_id = a.id and a2.meta_field = 's2amount'", "left")
			->join("itemsupplier_meta a3", "a3.meta_id = a.id and a3.meta_field = 's3amount'", "left")
			->join("itemsupplier_meta a4", "a4.meta_id = a.id and a4.meta_field = 's4amount'", "left")
			->join("itemsupplier_meta a5", "a5.meta_id = a.id and a5.meta_field = 's5amount'", "left");
		$query = $this->db->get();
		if($query->num_rows() > 0 ){
			echo "<pre>";
			var_dump($query->result());
			echo "</pre>";
		}
	}
	
	function canvass_testing($state="pending"){
		$session_data = $this->sessionData;
			
		$data['id'] = $session_data['id'];
		$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
		$data['privileges'] = $session_data['privileges'];
		$data['group_id'] = $session_data['group_id'];
		
		$_state = array("state"=>$state);
		$this->load->view('templates/header');
		$this->load->view('templates/nav',$data);
		$this->load->view('canvass_sheet_v3', $_state);
		$this->load->view('templates/footer');
	}
	
	function request_items(){
		$this->core_layout->setPageIdentifier("request_item");
		if($this->session->userdata('logged_in')){
			$session_data = $this->session->userdata('logged_in');
			$data['id'] = $session_data['id'];
			$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
			$data['privileges'] = $session_data['privileges'];
			$data['group_id'] = $session_data['group_id'];
			$privileges = $session_data['privileges'];
			$viewpage = "";
			for ($i=0; $i<sizeof($privileges); $i++) {
				if($privileges[$i]->privilege_name == "Mrs_view")
				  {
					$viewpage = TRUE;
				  }
			}
			if ($viewpage)
			{
				$this->load->view('templates/header');
				$this->load->view('templates/nav',$data);
				$this->load->view('request_items');
				$this->load->view('templates/footer');
			} else if ($viewpage == "") {
				redirect('dashboard', 'refresh');   
			}
		}
		else{
		  //If no session, redirect to login page
		  redirect('login', 'refresh');
		}
	}
	
	function get_request_items(){
		$resultset = array();
		
		$this->db->select('h.created_by, b.served_qty, b.rr, h.cancelled_reason, b.date_needed, b.description, b.update_po_dt, b.requested_qty, b.uom, b.itemStatus as status, b.itempr, b.itempo, b.category, b.id as body_id, h.project, h.section, h.domain_code, h.pono, h.prno, h.mrsnumber, h.prepared_by, h.id, h.date_requested, h.mrscontrolno, h.date_needed as date_needed2, i.s1amount, i.s2amount, i.s3amount, i.s4amount, i.s5amount');
		$this->db->from('mrsdetails b');
		$this->db->join('mrshead h', 'b.mrshead_id = h.id');	
		$this->db->join('itemsupplier i', 'b.id = i.mrsdetailid', 'left');
		$this->db->order_by('h.mrscontrolno','desc');	
		$query = $this->db->get();
		
		if($query->num_rows() > 0){
			$resultset["total"] = $query->num_rows();
			$resultset["totalNotFiltered"] = $query->num_rows();
			$resultset["rows"] = $query->result_array();
		}else{
			$resultset["total"] = 0;
			$resultset["totalNotFiltered"] = 0;
			$resultset["rows"] = array();
		}
		
		echo json_encode($resultset);
	}
	
	function test_email(){
		$email_title = "<webportalserver Test>";
		$smtpUser = "gcceforms@gmail.com";
		$smtpPass = "Sc0t2366";
		
		$content_title = "test content title";
		$content = "test content data";
		
		$config = array(
			'protocol' => 'smtp',
			'smtp_host' => 'smtp.gmail.com',
			'smtp_port' => 465,
			'smtp_user' => $smtpUser,
			'smtp_pass' => $smtpPass,
			'smtp_timeout' => 30,
			'smtp_mailtype' => 'html',
			'charset'   => 'utf-8',
			'wordwrap'   => TRUE,
		);
		
		$this->email->initialize($config);
		$this->email->set_newline("\r\n");
		$this->email->set_mailtype("html");
		$this->email->set_newline("\r\n");
		$this->email->from($smtpUser, $email_title);
		$this->email->to("jp01@gccph.com");
		
		$this->email->subject($content_title);
		$this->email->message($content);
		if($this->email->send()){
			echo "email has been sent!";
		}else{
			$this->email->print_debugger(array('headers'));
		}
		
	}
}