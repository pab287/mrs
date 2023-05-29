<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Mrs extends CI_Controller{
    protected $sessionData;
    private $requestLogTable = 'gccmrs.request_item_log';
    private $prBodyTable = 'gccmrs.pr_body2';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mrs_m','test');
        $this->load->model('Employees_m', 'emp');
        $this->load->model('Uom_m','uom');
        $this->load->model('Canvasedsuppliers_m', 'canvas_model');
        $this->load->model('Inventoryitems_m', 'items');
        $this->load->model('Mrs_detail_m', 'mrsdetails');
        $this->load->model('Section_m', 'tblSection');
        $this->load->model('Users_m','tblUsers');
        $this->load->model('Pr_body_m','prbody_m');

        $this->load->model('Canvassed_m','canvassed');
        $this->load->library('session');

		$this->sessionData = $this->session->userdata('logged_in');
    }

    public function index(){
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
				$this->load->view('Mrs_v');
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
    }

	public function request_item(){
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
				$this->load->view('Mrs_v');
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
	}

    public function ViewMrs(){
		$this->core_layout->setPageIdentifier("request_rs");
       if($this->session->userdata('logged_in')){
            $session_data = $this->session->userdata('logged_in');
            $data['id'] = $session_data['id'];
            $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
            $data['privileges'] = $session_data['privileges'];
            $data['group_id'] = $session_data['group_id'];
            $privileges = $session_data['privileges'];
            $viewpage = FALSE;
            for ($i=0; $i<sizeof($privileges); $i++) {
                if($privileges[$i]->privilege_name == "mrs_view_per_request"){ $viewpage = TRUE; }
            }
            if ($viewpage){
                $this->load->view('templates/header');
                $this->load->view('templates/nav',$data);
                $this->load->view('Mrs_request_v');
                $this->load->view('templates/footer');
            }else{ redirect('dashboard', 'refresh'); }
        }else{
          //If no session, redirect to login page
          redirect('login', 'refresh');
        }
    }

	public function back_topr_canvass(){
		// $data = $this->canvassed->backToPrCanvass();
        return 0;
		// $this->output
        // ->set_content_type('json')
        // ->set_output(json_encode($data));
	}

	public function save_canvassed_modal(){
		$data = $this->canvassed->saveCanvassedModal();

		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
	}

	public function get_canvassed_modal(){
		$data = $this->canvassed->getCanvassedModal();

		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
	}
	public function view_canvassed($state="pending"){
		if($this->sessionData){
			switch($state):
				case "pending":
					$this->core_layout->setPageIdentifier("pending_items");
					break;
				case "canvassed":
					$this->core_layout->setPageIdentifier("canvassed_items");
					break;
				case "awarded":
					$this->core_layout->setPageIdentifier("awarded_items");
					break;
				case "cancelled":
					$this->core_layout->setPageIdentifier("cancelled_items");
					break;
				default:
					$this->core_layout->setPageIdentifier("pending_items");
					break;
			endswitch;

			$session_data = $this->sessionData;

            $data['id'] = $session_data['id'];
            $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
            $data['privileges'] = $session_data['privileges'];
            $data['group_id'] = $session_data['group_id'];
            $privileges = $session_data['privileges'];
            $viewpage = false;
            for ($i=0; $i<sizeof($privileges); $i++) {
                if($privileges[$i]->privilege_name == "mrs_view_cnvass_sheet"){ $viewpage = TRUE; }
            }
            if ($viewpage){
				$cc = array("php", "usd");

				$_data = array();
				$_data["state"]= $state;
				$_data["currencies"] = $this->canvassed->customCurrencies($cc);

                $this->load->view('templates/header');
                $this->load->view('templates/nav',$data);
                $this->load->view('canvass_sheet_v2', $_data);
                $this->load->view('templates/footer');
            } else{
                redirect('dashboard', 'refresh');
            }
        }
        else{
          //If no session, redirect to login page
          redirect('login', 'refresh');
        }
	}

    public function ViewCanvass()
    {

       if($this->session->userdata('logged_in'))
        {
            $session_data = $this->session->userdata('logged_in');
            $data['id'] = $session_data['id'];
            $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
            $data['privileges'] = $session_data['privileges'];
            $data['group_id'] = $session_data['group_id'];
            $privileges = $session_data['privileges'];
            $viewpage = "";
            for ($i=0; $i<sizeof($privileges); $i++) {
                if($privileges[$i]->privilege_name == "mrs_view_cnvass_sheet")
                  {
                    $viewpage = TRUE;
                  }
            }
            if ($viewpage)
            {
                $this->load->view('templates/header');
                $this->load->view('templates/nav',$data);
                $this->load->view('canvass_sheet_v');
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
    }

    public function receiving()
    {

       if($this->session->userdata('logged_in'))
        {
            $session_data = $this->session->userdata('logged_in');
            $data['id'] = $session_data['id'];
            $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
            $data['privileges'] = $session_data['privileges'];
            $data['group_id'] = $session_data['group_id'];
            $privileges = $session_data['privileges'];
            $viewpage = "";
            for ($i=0; $i<sizeof($privileges); $i++) {
                if($privileges[$i]->privilege_name == "receving_view")
                  {
                    $viewpage = TRUE;
                  }
            }
            if ($viewpage)
            {
                $this->load->view('templates/header');
                $this->load->view('templates/nav',$data);
                $this->load->view('Mrs_receiving_v');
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
    }

    public function pending_request_list()
    {

       if($this->session->userdata('logged_in'))
        {
            $session_data = $this->session->userdata('logged_in');
            $data['id'] = $session_data['id'];
            $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
            $data['privileges'] = $session_data['privileges'];
            $data['group_id'] = $session_data['group_id'];
            $privileges = $session_data['privileges'];
            $viewpage = "";
            for ($i=0; $i<sizeof($privileges); $i++) {
                if($privileges[$i]->privilege_name == "pending_list_view")
                  {
                    $viewpage = TRUE;
                  }
            }
            if ($viewpage)
            {
                $this->load->view('templates/header');
                $this->load->view('templates/nav',$data);
                $this->load->view('Mrs_pending_list_v');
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
    }

    public function canvassed_request_list()
    {

       if($this->session->userdata('logged_in'))
        {
            $session_data = $this->session->userdata('logged_in');
            $data['id'] = $session_data['id'];
            $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
            $data['privileges'] = $session_data['privileges'];
            $data['group_id'] = $session_data['group_id'];
            $privileges = $session_data['privileges'];
            $viewpage = "";
            for ($i=0; $i<sizeof($privileges); $i++) {
                if($privileges[$i]->privilege_name == "canvassed_list_view")
                  {
                    $viewpage = TRUE;
                  }
            }
            if ($viewpage)
            {
                $this->load->view('templates/header');
                $this->load->view('templates/nav',$data);
                $this->load->view('Mrs_canvassed_list_v');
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
    }

    public function receiving_dt()
    {

       if($this->session->userdata('logged_in'))
        {
            $session_data = $this->session->userdata('logged_in');
            $data['id'] = $session_data['id'];
            $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
            $data['privileges'] = $session_data['privileges'];
            $data['group_id'] = $session_data['group_id'];
            $privileges = $session_data['privileges'];
            $viewpage = "";
            for ($i=0; $i<sizeof($privileges); $i++) {
                if($privileges[$i]->privilege_name == "receving_view")
                  {
                    $viewpage = TRUE;
                  }
            }
            if ($viewpage)
            {
                $this->load->view('templates/header');
                $this->load->view('templates/nav',$data);
                $this->load->view('receving_dt');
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
    }

    public function ajax_list()
    {
        $list = '';
        $data = array();
        $session_data = $this->session->userdata('logged_in');

        $privileges = $session_data['privileges'];
        $own = false;
        for ($i=0; $i<sizeof($privileges); $i++) {
            if ($privileges[$i]->privilege_name == "view_own_request")
            {
                $own = true;
            }
        }

        if($own==true){
            $list = $this->test->view_own_request($session_data['id']);
        }else{
            $list = $this->test->join_mrs_detail_canvas();
        }


        foreach ($list as $Mrslist) {

            $status;
            //1 - check 2 - approv 3 - cancel 0 - pending
            /*if ($Mrslist->status == 1) {
                $status = "Canvased";
            } elseif ($Mrslist->status == 2) {
                $status = "Pending";//change to pending
            } elseif ($Mrslist->status == 3) {
                $status = "Awarded";
            } else {
                $status = "Pending";
            }*/

            date_default_timezone_set('Asia/Singapore');
            $date=date_create($Mrslist->date_requested);
            $date_reuqested = date_format($date,"m/d/Y");

            $row   = array();
            $emp   = $this->emp->get_by_id($Mrslist->prepared_by);
            $row[] = $Mrslist->domain_code;
            $row[] = $Mrslist->id;

            $row[] = ($emp!=""?$emp->department_id:'');//$Mrslist->department_code;
            //$row[] = $Mrslist->mrscontrolno;
            $row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsnumber.'</span></h4>';// '<button type="button" class="btn btn-success">'.$Mrslist->mrsnumber.'</button>';
            $row[] = $date_reuqested;
            //$row[] = $Mrslist->purpose;
            $row[] = ($emp!=""?$emp->firstname.' '.$emp->lastname:$Mrslist->prepared_by);
            $row[] = '<button type="button" class="btn btn-warning">'.$Mrslist->status.'</button>';

            $session_data = $this->session->userdata('logged_in');
            $privileges = $session_data['privileges'];
            //add html for action
            $btns = '';

            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Mrs_print" && $Mrslist->status == "Approved") {
                    $btns .= '<a class="btn btn-xs btn-success" href="javascript:void()" title="Print" onclick="print_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-print"></i> </a> ';
                }
            }
            $btns .= '<a class="btn btn-xs btn-success" href="javascript:void()" title="Canvass" onclick="award_supplier(' . "'" . $Mrslist->id . "'" . ')">Canvass</a> ';
            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Mrs_edit" ) {
                    $btns .= ' <a class="btn btn-xs btn-primary" href="javascript:void()" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-pencil"></i></a>';
                }
            }

            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Mrs_delete") {
                    $btns .= ' <a class="btn btn-xs btn-danger" href="javascript:void()" title="Delete" onclick="delete_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-trash"></i> </a>';
                }
            }

            $row[] = $btns;
            $row[] = $Mrslist->project;
            $get_section = $this->tblSection->get_by_id($Mrslist->section);
            $row[] = ($get_section!=null?$get_section->desc:$Mrslist->section);
            $row[] = '<a title="View Content" onclick="viewContent('. "'" .$Mrslist->id. "'" .')">View Content</a>';

            $count_supplier = $this->canvas_model->get_datatables_supplier_list($Mrslist->body_id);
            $mrs_status = '';
            if($Mrslist->status=="PENDING" && count($count_supplier)<3){
                $mrs_status = '<h4> <span class="label label-default">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="CANVASSED" && count($count_supplier)>=3){
                 $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="AWARDED" && count($count_supplier)>=3) {
                 $mrs_status = '<h4> <span class="label label-info">'. strtoupper($Mrslist->status).'</span></h4>';
            // }else if($Mrslist->status=="PR For Approval" && count($count_supplier)>=3 ){
            }else if($Mrslist->status=="PR For Approval" || $Mrslist->status=="PO For Approval"){
                 $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
            // }else if($Mrslist->status=="PR APPROVED" && count($count_supplier)>=3){
            }else if($Mrslist->status=="PR APPROVED" || $Mrslist->status=="PO APPROVED" ){
                 $mrs_status = '<h4> <span class="label label-primary">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="APPROVED PR" || $Mrslist->status=="APPROVED PO"){
                 $mrs_status = '<h4> <span class="label label-success">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="PR HOLD"){
                 $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="PR DISAPPROVED"){
                 $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="FINANCE APPROVED"){
              //mrs_status = '<h4> <span class="label label-pending"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                $mrs_status = '<h4> <span class="label label-warning"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="PENDING PO"){
                $mrs_status = '<h4> <span class="label label-primary"><i class="fa fa-gavel" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="APPROVED PO"){
                $mrs_status = '<h4> <span class="label label-success"><i class="fa fa-thumbs-o-up" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="CANCELLED"){
                $mrs_status = '<h4> <span class="label label-default"><i class="fa fa-times" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if(count($count_supplier)<3){
                 $mrs_status = '<h4> <span class="label label-danger"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }

            $row[] = $mrs_status;
            $row[] = '<a title="View Content" onclick="viewSuppliers('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';

            /*$row[] = $Mrslist->prno;
            $row[] = $Mrslist->pono;*/
            $row[] = $Mrslist->itempr;
            $row[] = $Mrslist->itempo;
            $row[] = $Mrslist->category;
            $row[] = $Mrslist->mrscontrolno;


             $view_supp  = $this->canvas_model->get_item_supplier($Mrslist->body_id);
            $get_supp = '';

            foreach ($view_supp as $Mrslist)
            {
                //$row = array();
                //$row[] = $Mrslist->supplier_name;
                //$row[] = $Mrslist->brand;
                //$row[] = $Mrslist->price;
                $supplier_status="<h6> <span class='label label-danger'>Drop</span></h6>";
                if($Mrslist->isAwarded==1){
                    $supplier_status = "<h6> <span class='label label-primary'>Awarded</span></h6>";
                }
                //$row[] = $supplier_status;
                //$data[] = $row;

                $get_supp .= $Mrslist->supplier_name.'- ₱'.$Mrslist->price.'-'.$supplier_status."\n";
             }

             $row[] = $get_supp;

            $row[]  = $Mrslist->s1amount;
            $row[]  = $Mrslist->s2amount;
            $row[]  = $Mrslist->s3amount;
            $row[]  = $Mrslist->s4amount;
            $row[]  = $Mrslist->s5amount;

            $data[] = $row;
        }


        $output = array(
            'own'=>     $own,
            "data" => $data,
            "list " => $list
        );
        //output to json format
        echo json_encode($output);
    }

    public function ajax_list_approved_pr()
    {
        $list = '';
        $data = array();
        $session_data = $this->session->userdata('logged_in');

        $privileges = $session_data['privileges'];

        $list = $this->test->get_approved_pr();


        foreach ($list as $Mrslist) {

            $status;
            //1 - check 2 - approv 3 - cancel 0 - pending
            /*if ($Mrslist->status == 1) {
                $status = "Canvased";
            } elseif ($Mrslist->status == 2) {
                $status = "Pending";//change to pending
            } elseif ($Mrslist->status == 3) {
                $status = "Awarded";
            } else {
                $status = "Pending";
            }*/

            date_default_timezone_set('Asia/Singapore');
            $date=date_create($Mrslist->date_requested);
            $date_reuqested = date_format($date,"m/d/Y");

            $row   = array();
            $emp   = $this->emp->get_by_id($Mrslist->prepared_by);
            $row[] = $Mrslist->domain_code;
            $row[] = $Mrslist->id;

            $row[] = ($emp!=""?$emp->department_id:'');//$Mrslist->department_code;
            //$row[] = $Mrslist->mrscontrolno;
            $row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsnumber.'</span></h4>';// '<button type="button" class="btn btn-success">'.$Mrslist->mrsnumber.'</button>';
            $row[] = $date_reuqested;
            //$row[] = $Mrslist->purpose;
            $row[] = ($emp!=""?$emp->firstname.' '.$emp->lastname:$Mrslist->prepared_by);
            $row[] = '<button type="button" class="btn btn-warning">'.$Mrslist->status.'</button>';

            $session_data = $this->session->userdata('logged_in');
            $privileges = $session_data['privileges'];
            //add html for action
            $btns = '';

            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Mrs_print" && $Mrslist->status == "Approved") {
                    $btns .= '<a class="btn btn-xs btn-success" href="javascript:void()" title="Print" onclick="print_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-print"></i> </a> ';
                }
            }

            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Mrs_edit" ) {
                    $btns .= ' <a class="btn btn-xs btn-primary" href="javascript:void()" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-pencil"></i></a>';
                }
            }

            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Mrs_delete") {
                    $btns .= ' <a class="btn btn-xs btn-danger" href="javascript:void()" title="Delete" onclick="delete_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-trash"></i> </a>';
                }
            }

            $row[] = $btns;
            $row[] = $Mrslist->project;
            $get_section = $this->tblSection->get_by_id($Mrslist->section);
            $row[] = ($get_section!=null?$get_section->desc:$Mrslist->section);
            $row[] = '<a title="View Content" onclick="viewContent('. "'" .$Mrslist->id. "'" .')">View Content</a>';

            $count_supplier = $this->canvas_model->get_datatables_supplier_list($Mrslist->body_id);
            $mrs_status = '';
            if($Mrslist->status=="PENDING" && count($count_supplier)<3){
                $mrs_status = '<h4> <span class="label label-default">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="CANVASSED" && count($count_supplier)>=3){
                 $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="AWARDED" && count($count_supplier)>=3) {
                 $mrs_status = '<h4> <span class="label label-info">'. strtoupper($Mrslist->status).'</span></h4>';
            // }else if($Mrslist->status=="PR For Approval" && count($count_supplier)>=3 ){
            }else if($Mrslist->status=="PR For Approval" || $Mrslist->status=="PO For Approval" ){
                 $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
            // }else if($Mrslist->status=="PR APPROVED" && count($count_supplier)>=3){
            }else if($Mrslist->status=="PR APPROVED" || $Mrslist->status=="PO APPROVED"){
                 $mrs_status = '<h4> <span class="label label-primary">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="APPROVED PR" || $Mrslist->status=="APPROVED PO"){
                 $mrs_status = '<h4> <span class="label label-success">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="PR HOLD"){
                 $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="PR DISAPPROVED"){
                 $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="FINANCE APPROVED"){
                //mrs_status = '<h4> <span class="label label-pending"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                $mrs_status = '<h4> <span class="label label-warning"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="PENDING PO"){
                $mrs_status = '<h4> <span class="label label-primary"><i class="fa fa-gavel" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="APPROVED PO"){
                $mrs_status = '<h4> <span class="label label-success"><i class="fa fa-thumbs-o-up" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="CANCELLED"){
                $mrs_status = '<h4> <span class="label label-default"><i class="fa fa-times" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if(count($count_supplier)<3){
                $mrs_status = '<h4> <span class="label label-danger"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }

            $row[] = $mrs_status;
            $row[] = '<a title="View Content" onclick="viewSuppliers('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';

            $row[] = $Mrslist->itempr;
            $row[] = $Mrslist->itempo;
            $row[] = $Mrslist->category;
            $row[] = $Mrslist->mrscontrolno;

             $view_supp  = $this->canvas_model->get_item_supplier($Mrslist->body_id);
            $get_supp = '';

            foreach ($view_supp as $Mrslist)
            {
                //$row = array();
                //$row[] = $Mrslist->supplier_name;
                //$row[] = $Mrslist->brand;
                //$row[] = $Mrslist->price;
                $supplier_status="<h6> <span class='label label-danger'>Drop</span></h6>";
                if($Mrslist->isAwarded==1){
                    $supplier_status = "<h6> <span class='label label-primary'>Awarded</span></h6>";
                }
                //$row[] = $supplier_status;
                //$data[] = $row;

                $get_supp .= $Mrslist->supplier_name.'- ₱'.$Mrslist->price.'-'.$supplier_status."\n";
             }

             $row[] = $get_supp;

            $data[] = $row;
        }


        $output = array(
            "data" => $data,
            "list " => $list
        );
        //output to json format
        echo json_encode($output);
    }


    public function ajax_list_receiving()
    {
        $list = '';
        $data = array();
        $session_data = $this->session->userdata('logged_in');

            $privileges = $session_data['privileges'];


       $list = $this->test->get_items_for_receving();


        foreach ($list as $Mrslist) {

            $status;
            //1 - check 2 - approv 3 - cancel 0 - pending
            /*if ($Mrslist->status == 1) {
                $status = "Canvased";
            } elseif ($Mrslist->status == 2) {
                $status = "Pending";//change to pending
            } elseif ($Mrslist->status == 3) {
                $status = "Awarded";
            } else {
                $status = "Pending";
            }*/

            date_default_timezone_set('Asia/Singapore');
            $date=date_create($Mrslist->date_requested);
            $date_reuqested = date_format($date,"m/d/Y");

            $row   = array();
            $emp   = $this->emp->get_by_id($Mrslist->prepared_by);
            $row[] = $Mrslist->domain_code;
            $row[] = $Mrslist->id;

            $row[] = ($emp!=""?$emp->department_id:'');//$Mrslist->department_code;
            //$row[] = $Mrslist->mrscontrolno;
            $row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsnumber.'</span></h4>';// '<button type="button" class="btn btn-success">'.$Mrslist->mrsnumber.'</button>';
            $row[] = $date_reuqested;
            //$row[] = $Mrslist->purpose;
            $row[] = ($emp!=""?$emp->firstname.' '.$emp->lastname:$Mrslist->prepared_by);
            $row[] = '<button type="button" class="btn btn-warning">'.$Mrslist->status.'</button>';

            $session_data = $this->session->userdata('logged_in');
            $privileges = $session_data['privileges'];
            //add html for action
            $btns = '';


            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "mrs_receving") {
                    $btns .= ' <a class="btn btn-xs bg-purple" href="javascript:void()" title="Receive" onclick="receive_items(' . "'" . $Mrslist->id . "','".$Mrslist->body_id."'" . ')"><i class="glyphicon glyphicon-hand-right"></i> </a>';
                }
            }

            $row[] = $btns;
            $row[] = $Mrslist->project;
            $get_section = $this->tblSection->get_by_id($Mrslist->section);
            $row[] = ($get_section!=null?$get_section->desc:$Mrslist->section);
            $row[] = '<a title="View Content" onclick="viewContent('. "'" .$Mrslist->id. "'" .')">View Content</a>';

            $count_supplier = $this->canvas_model->get_datatables_supplier_list($Mrslist->body_id);
            $mrs_status = '';
            if($Mrslist->status=="PENDING" && count($count_supplier)<3){
                $mrs_status = '<h4> <span class="label label-default">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="CANVASSED" && count($count_supplier)>=3){
                 $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="AWARDED" && count($count_supplier)>=3) {
                 $mrs_status = '<h4> <span class="label label-info">'. strtoupper($Mrslist->status).'</span></h4>';
            // }else if($Mrslist->status=="PR For Approval" && count($count_supplier)>=3 ){
            }else if($Mrslist->status=="PR For Approval" || $Mrslist->status=="PO For Approval"){
                 $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
            // }else if($Mrslist->status=="PR APPROVED" && count($count_supplier)>=3){
            }else if($Mrslist->status=="PR APPROVED" || $Mrslist->status=="PO APPROVED"){
                 $mrs_status = '<h4> <span class="label label-primary">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="APPROVED PR" || $Mrslist->status=="APPROVED PO"){
                 $mrs_status = '<h4> <span class="label label-success">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="PR HOLD"){
                 $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="PR DISAPPROVED"){
                 $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="FINANCE APPROVED"){
                //mrs_status = '<h4> <span class="label label-pending"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                $mrs_status = '<h4> <span class="label label-warning"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="PENDING PO"){
                $mrs_status = '<h4> <span class="label label-primary"><i class="fa fa-gavel" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="APPROVED PO"){
                $mrs_status = '<h4> <span class="label label-success"><i class="fa fa-thumbs-o-up" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="CANCELLED"){
                $mrs_status = '<h4> <span class="label label-default"><i class="fa fa-times" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="Receive"){
                $mrs_status = '<h4> <span class="label label-success">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if(count($count_supplier)<3){
               $mrs_status = '<h4> <span class="label label-danger"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }

            $row[] = $mrs_status;
            $row[] = '<a title="View Content" onclick="viewSuppliers('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';

            /*$row[] = $Mrslist->prno;
            $row[] = $Mrslist->pono;*/
            $row[] = $Mrslist->itempr;
            $row[] = $Mrslist->itempo;
            $row[] = $Mrslist->category;
            $row[] = $Mrslist->mrscontrolno;

             $view_supp  = $this->canvas_model->get_item_supplier($Mrslist->body_id);
            $get_supp = '';

            foreach ($view_supp as $Mrslist)
            {
                //$row = array();
                //$row[] = $Mrslist->supplier_name;
                //$row[] = $Mrslist->brand;
                //$row[] = $Mrslist->price;
                $supplier_status="<h6> <span class='label label-danger'>Drop</span></h6>";
                if($Mrslist->isAwarded==1){
                    $supplier_status = "<h6> <span class='label label-primary'>Awarded</span></h6>";
                }
                //$row[] = $supplier_status;
                //$data[] = $row;

                $get_supp .= $Mrslist->supplier_name.'- ₱'.$Mrslist->price.'-'.$supplier_status."\n";
             }

             $row[] = $get_supp;

            $data[] = $row;
        }


        $output = array(
            "data" => $data,
            "list " => $list
        );
        //output to json format
        echo json_encode($output);
    }

    public function ajax_list_pending_items()
    {
        $list = '';
        $data = array();
        $session_data = $this->session->userdata('logged_in');
        $privileges = $session_data['privileges'];
        //$list = $this->test->get_items_pending();

        $own = false;
        for ($i=0; $i<sizeof($privileges); $i++) {
            if ($privileges[$i]->privilege_name == "view_own_request")
            {
                $own = true;
            }
        }

        if($own==true){
            $list = $this->test->view_own_request($session_data['id']);
        }else{
            $list = $this->test->get_items_pending();
        }

        foreach ($list as $Mrslist) {
            $status;
            date_default_timezone_set('Asia/Singapore');
            $date=date_create($Mrslist->date_needed2);
            /* $date=date_create($Mrslist->date_requested); */
            $date_reuqested = date_format($date,"m/d/Y");
            $date_reuqested2 = date_format($date,"Y-m-d");
            $row   = array();
            $row2   = array();
            $status = $this->input->post('status');
            if($Mrslist->status=="AWARDED"&&$status=='AWARDED')
            {
                $emp   = $this->emp->get_by_id($Mrslist->prepared_by);
                $get_det = $this->test->get_items_pending_detail($Mrslist->body_id);
                $row[] = $Mrslist->domain_code;
                $row[] = $Mrslist->id;

                $row[] = ($emp!=""?$emp->department_id:'');//$Mrslist->department_code;
                //$row[] = $Mrslist->mrscontrolno;
                //$row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsnumber.'</span></h4>';
                $row[] = '<a class="btn btn-xs btn-success" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')">'.$Mrslist->mrsnumber.'</a>';
                //$row[] = '<a title="View Content" target="_blank" onclick="edit_Mrs('. "'" .$Mrslist->id. "'" .')">'.$Mrslist->mrsnumber.'</a>';
                // '<button type="button" class="btn btn-success">'.$Mrslist->mrsnumber.'</button>';
                $row[] = ($date_reuqested2<date('Y-m-d')&&$Mrslist->itempr==null?'<font color="red">'.$date_reuqested.'</font>':$date_reuqested);

                //$row[] = $Mrslist->purpose;
                $row[] = ($emp!=""?$emp->firstname.' '.$emp->lastname:$Mrslist->prepared_by);

                if($Mrslist->status=="PENDING" ||$Mrslist->status=="Pending"){
                    $row[] = '<button type="button" class="btn" style="background-color:#dab3ff !important; width: 100%; font-size: 12px;">'.$Mrslist->status.'</button>';
                }
                else if($Mrslist->status=="CANCELLED"){
                    $row[] = '<button type="button" class="btn" style="background-color:#e6e6e6 !important; width: 100%; font-size: 12px;">'.$Mrslist->status.'</button>';
                }
                else if($Mrslist->status=="Approved Item"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ff66b3 !important; width: 100%; font-size: 12px;">APPROVED</button>';
                    //$row[] = '<button type="button" class="btn bg-teal">APPROVED ITEM</button>';
                }
                else if($Mrslist->status=="CANVASSED"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ffffb3 !important; width: 100%; font-size: 12px;">'.$Mrslist->status.'</button>';
                    //$row[] = '<button type="button" class="btn btn-info">'.$Mrslist->status.'</button>';
                }
                else if($Mrslist->status=="AWARDED"){
                    $row[] = '<button type="button" class="btn" style="background-color:#b3e0ff !important; width: 100%; font-size: 12px;">'.$Mrslist->status.'</button>';
                   // $row[] = '<button type="button" class="btn btn-success">'.$Mrslist->status.'</button>';
                }
                else if($Mrslist->status=="Partial"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ff9980 !important; width: 100%; font-size: 12px;">PARTIAL</button>';
                    //$row[] = '<button type="button" class="btn">PARTIAL</button>';
                }
                else if($Mrslist->status=="Complete"){
                    $row[] = '<button type="button" class="btn" style="background-color:#99ffff  !important; width: 100%; font-size: 12px;">COMPLETE</button>';
                    //$row[] = '<button type="button" class="btn" style="background:#69ff96">COMPLETE</button>';
                }
                else if($Mrslist->status=="PR For Approval" || $Mrslist->status=="PO For Approval"){
                    $row[] = '<button type="button" class="btn" style="background-color:#99ff99 !important; width: 100%; font-size: 12px;">PO For Approval</button>';
                    //$row[] = '<button type="button" class="btn" style="background:#ff6161">PR For Approval</button>';
                }
                /*else if($Mrslist->status=="Cancelled"){
                    $row[] = '<button type="button" class="btn" style="background:#ff6161">Cancelled</button>';
                }*/
                else if($Mrslist->status=="DONE PO" || $Mrslist->status=="Done PO"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ffdd99 !important; width: 100%; font-size: 12px;">DONE PO</button>';
                    //$row[] = '<button type="button" class="btn btn-success">DONE PO</button>';
                }else if($Mrslist->status=="PR Approved" || $Mrslist->status=="PO Approved"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ff66b3 !important; width: 100%; font-size: 12px;">PO APPROVED</button>';
                    //$row[] = '<button type="button" class="btn btn-success">DONE PO</button>';
                }else if($Mrslist->status=="PR disapprove"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ff471a !important; width: 100%; font-size: 12px;">DONE PO</button>';
                    //$row[] = '<button type="button" class="btn btn-success">DONE PO</button>';
                }else{
                    $row[] =$Mrslist->status;
                }



                $session_data = $this->session->userdata('logged_in');
                $privileges = $session_data['privileges'];
                //add html for action
                $btns = '';

                $row[] = '';//$btns;
                $row[] = $Mrslist->project;
                //$get_section = $this->tblSection->get_by_id($Mrslist->section);
                $row[] = '';//($get_section!=null?$get_section->desc:$Mrslist->section);
                $row[] = '<a title="View Content" onclick="viewContent('. "'" .$Mrslist->id. "'" .')">View Content</a>';

                $count_supplier = $this->canvas_model->get_datatables_supplier_list($Mrslist->body_id);
                $mrs_status = '';

                $row[] = '';//$mrs_status;
                //$row[] = '<a title="View Content" onclick="viewSuppliers('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';
                $row[] = $Mrslist->description;//'<a title="View Content" target="_blank" onclick="award_supplier('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';

                /*$row[] = $Mrslist->prno;
                $row[] = $Mrslist->pono;*/
                $row[] = $Mrslist->itempr;
                $row[] = $Mrslist->itempo;
                $row[] = $Mrslist->category;
                $row[] = $Mrslist->mrscontrolno;

                 $view_supp  = $this->canvas_model->get_item_supplier($Mrslist->body_id);
                $get_supp = '';

                foreach ($view_supp as $Mrslist2)
                {
                    //$row = array();
                    //$row[] = $Mrslist->supplier_name;
                    //$row[] = $Mrslist->brand;
                    //$row[] = $Mrslist->price;
                    $supplier_status="<h6> <span class='label label-danger'>Drop</span></h6>";
                    if($Mrslist2->isAwarded==1)
                    {
                        $supplier_status = "<h6> <span class='label label-primary'>Awarded</span></h6>";
                    }
                    //$row[] = $supplier_status;
                    //$data[] = $row;
                    $get_supp .= $Mrslist2->supplier_name.'- ₱'.$Mrslist2->price.'-'.$supplier_status."\n";
                 }

                $row[] = $get_supp;

                $row[]  = '';//($Mrslist!=null?$Mrslist->s1amount:'');
                $row[]  = '';//($Mrslist->s2amount);
                $row[]  = '';//($Mrslist->s3amount);
                $row[]  = '';//($Mrslist->s4amount);
                $row[]  = '';//($Mrslist->s5amount);
                $row[]  = $get_det;
                $row[]  = $Mrslist->requested_qty;
                $row[]  = $Mrslist->uom;
                $row[]  = $Mrslist->update_po_dt;

                $emp2  = $this->tblUsers->get_by_id($Mrslist->created_by);
                $row[]  = ($emp2!=""?$emp2->firstname.' '.$emp2->lastname:'');
                $row[] = $Mrslist->served_qty;
                $row[] = $Mrslist->rr;
                $data[] = $row;
            }

            if($Mrslist->status=="PENDING"&&$status=='PENDING')
            {
                $emp   = $this->emp->get_by_id($Mrslist->prepared_by);
                $get_det = $this->test->get_items_pending_detail($Mrslist->body_id);
                $row[] = $Mrslist->domain_code;
                $row[] = $Mrslist->id;

                $row[] = ($emp!=""?$emp->department_id:'');//$Mrslist->department_code;
                //$row[] = $Mrslist->mrscontrolno;
                //$row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsnumber.'</span></h4>';
                $row[] = '<a class="btn btn-xs btn-success" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')">'.$Mrslist->mrsnumber.'</a>';
                //$row[] = '<a title="View Content" target="_blank" onclick="edit_Mrs('. "'" .$Mrslist->id. "'" .')">'.$Mrslist->mrsnumber.'</a>';
                // '<button type="button" class="btn btn-success">'.$Mrslist->mrsnumber.'</button>';
                $row[] = ($date_reuqested2<date('Y-m-d')&&$Mrslist->itempr==null?'<font color="red">'.$date_reuqested.'</font>':$date_reuqested);

                //$row[] = $Mrslist->purpose;
                $row[] = ($emp!=""?$emp->firstname.' '.$emp->lastname:$Mrslist->prepared_by);

                if($Mrslist->status=="PENDING" ||$Mrslist->status=="Pending"){
                    $row[] = '<button type="button" class="btn" style="background-color:#dab3ff !important; width: 100%; font-size: 12px;">'.$Mrslist->status.'</button>';
                }
                else if($Mrslist->status=="CANCELLED"){
                    $row[] = '<button type="button" class="btn" style="background-color:#e6e6e6 !important; width: 100%; font-size: 12px;">'.$Mrslist->status.'</button>';
                }
                else if($Mrslist->status=="Approved Item"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ff66b3 !important; width: 100%; font-size: 12px;">APPROVED</button>';
                    //$row[] = '<button type="button" class="btn bg-teal">APPROVED ITEM</button>';
                }
                else if($Mrslist->status=="CANVASSED"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ffffb3 !important; width: 100%; font-size: 12px;">'.$Mrslist->status.'</button>';
                    //$row[] = '<button type="button" class="btn btn-info">'.$Mrslist->status.'</button>';
                }
                else if($Mrslist->status=="AWARDED"){
                    $row[] = '<button type="button" class="btn" style="background-color:#b3e0ff !important; width: 100%; font-size: 12px;">'.$Mrslist->status.'</button>';
                   // $row[] = '<button type="button" class="btn btn-success">'.$Mrslist->status.'</button>';
                }
                else if($Mrslist->status=="Partial"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ff9980 !important; width: 100%; font-size: 12px;">PARTIAL</button>';
                    //$row[] = '<button type="button" class="btn">PARTIAL</button>';
                }
                else if($Mrslist->status=="Complete"){
                    $row[] = '<button type="button" class="btn" style="background-color:#99ffff  !important; width: 100%; font-size: 12px;">COMPLETE</button>';
                    //$row[] = '<button type="button" class="btn" style="background:#69ff96">COMPLETE</button>';
                }
                else if($Mrslist->status=="PR For Approval" || $Mrslist->status=="PO For Approval"){
                    $row[] = '<button type="button" class="btn" style="background-color:#99ff99 !important; width: 100%; font-size: 12px;">PO For Approval</button>';
                    //$row[] = '<button type="button" class="btn" style="background:#ff6161">PR For Approval</button>';
                }
                /*else if($Mrslist->status=="Cancelled"){
                    $row[] = '<button type="button" class="btn" style="background:#ff6161">Cancelled</button>';
                }*/
                else if($Mrslist->status=="DONE PO" || $Mrslist->status=="Done PO"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ffdd99 !important; width: 100%; font-size: 12px;">DONE PO</button>';
                    //$row[] = '<button type="button" class="btn btn-success">DONE PO</button>';
                }else if($Mrslist->status=="PR Approved" || $Mrslist->status=="PO Approved"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ff66b3 !important; width: 100%; font-size: 12px;">PO APPROVED</button>';
                    //$row[] = '<button type="button" class="btn btn-success">DONE PO</button>';
                }else if($Mrslist->status=="PR disapprove"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ff471a !important; width: 100%; font-size: 12px;">DONE PO</button>';
                    //$row[] = '<button type="button" class="btn btn-success">DONE PO</button>';
                }else{
                    $row[] =$Mrslist->status;
                }


                $session_data = $this->session->userdata('logged_in');
                $privileges = $session_data['privileges'];
                //add html for action
                $btns = '';

                $row[] = '';//$btns;
                $row[] = $Mrslist->project;
                //$get_section = $this->tblSection->get_by_id($Mrslist->section);
                $row[] = '';//($get_section!=null?$get_section->desc:$Mrslist->section);
                $row[] = '<a title="View Content" onclick="viewContent('. "'" .$Mrslist->id. "'" .')">View Content</a>';

                $count_supplier = $this->canvas_model->get_datatables_supplier_list($Mrslist->body_id);
                $mrs_status = '';

                $row[] = '';//$mrs_status;
                //$row[] = '<a title="View Content" onclick="viewSuppliers('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';
                $row[] =  $Mrslist->description;//'<a title="View Content" target="_blank" onclick="award_supplier('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';

                /*$row[] = $Mrslist->prno;
                $row[] = $Mrslist->pono;*/
                $row[] = $Mrslist->itempr;
                $row[] = $Mrslist->itempo;
                $row[] = $Mrslist->category;
                $row[] = $Mrslist->mrscontrolno;

                 $view_supp  = $this->canvas_model->get_item_supplier($Mrslist->body_id);
                $get_supp = '';

                foreach ($view_supp as $Mrslist2){
                    $supplier_status="<h6> <span class='label label-danger'>Drop</span></h6>";
                    if($Mrslist2->isAwarded==1)
                    {
                        $supplier_status = "<h6> <span class='label label-primary'>Awarded</span></h6>";
                    }
                    //$row[] = $supplier_status;
                    //$data[] = $row;
                    $get_supp .= $Mrslist2->supplier_name.'- ₱'.$Mrslist2->price.'-'.$supplier_status."\n";
                 }

                $row[] = $get_supp;

                $row[]  = '';//($Mrslist!=null?$Mrslist->s1amount:'');
                $row[]  = '';//($Mrslist->s2amount);
                $row[]  = '';//($Mrslist->s3amount);
                $row[]  = '';//($Mrslist->s4amount);
                $row[]  = '';//($Mrslist->s5amount);
                $row[]  = $get_det;
                $row[]  = $Mrslist->requested_qty;
                $row[]  = $Mrslist->uom;
                $row[]  = $Mrslist->update_po_dt;

                $emp2  = $this->tblUsers->get_by_id($Mrslist->created_by);
                $row[]  = ($emp2!=""?$emp2->firstname.' '.$emp2->lastname:'');
                $row[] = $Mrslist->served_qty;
                $row[] = $Mrslist->rr;
                $data[] = $row;
            }

            if($Mrslist->status=="CANVASSED"&&$status=='CANVASSED')
            {
                $emp   = $this->emp->get_by_id($Mrslist->prepared_by);
                $get_det = $this->test->get_items_pending_detail($Mrslist->body_id);
                $row[] = $Mrslist->domain_code;
                $row[] = $Mrslist->id;

                $row[] = ($emp!=""?$emp->department_id:'');//$Mrslist->department_code;
                //$row[] = $Mrslist->mrscontrolno;
                //$row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsnumber.'</span></h4>';
                $row[] = '<a class="btn btn-xs btn-success" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')">'.$Mrslist->mrsnumber.'</a>';
                //$row[] = '<a title="View Content" target="_blank" onclick="edit_Mrs('. "'" .$Mrslist->id. "'" .')">'.$Mrslist->mrsnumber.'</a>';
                // '<button type="button" class="btn btn-success">'.$Mrslist->mrsnumber.'</button>';
               $row[] = ($date_reuqested2<date('Y-m-d')&&$Mrslist->itempr==null?'<font color="red">'.$date_reuqested.'</font>':$date_reuqested);

                //$row[] = $Mrslist->purpose;
                $row[] = ($emp!=""?$emp->firstname.' '.$emp->lastname:$Mrslist->prepared_by);

                if($Mrslist->status=="PENDING" ||$Mrslist->status=="Pending"){
                    $row[] = '<button type="button" class="btn" style="background-color:#dab3ff !important; width: 100%; font-size: 12px;">'.$Mrslist->status.'</button>';
                }
                else if($Mrslist->status=="CANCELLED"){
                    $row[] = '<button type="button" class="btn" style="background-color:#e6e6e6 !important; width: 100%; font-size: 12px;">'.$Mrslist->status.'</button>';
                }
                else if($Mrslist->status=="Approved Item"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ff66b3 !important; width: 100%; font-size: 12px;">APPROVED</button>';
                    //$row[] = '<button type="button" class="btn bg-teal">APPROVED ITEM</button>';
                }
                else if($Mrslist->status=="CANVASSED"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ffffb3 !important; width: 100%; font-size: 12px;">'.$Mrslist->status.'</button>';
                    //$row[] = '<button type="button" class="btn btn-info">'.$Mrslist->status.'</button>';
                }
                else if($Mrslist->status=="AWARDED"){
                    $row[] = '<button type="button" class="btn" style="background-color:#b3e0ff !important; width: 100%; font-size: 12px;">'.$Mrslist->status.'</button>';
                   // $row[] = '<button type="button" class="btn btn-success">'.$Mrslist->status.'</button>';
                }
                else if($Mrslist->status=="Partial"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ff9980 !important; width: 100%; font-size: 12px;">PARTIAL</button>';
                    //$row[] = '<button type="button" class="btn">PARTIAL</button>';
                }
                else if($Mrslist->status=="Complete"){
                    $row[] = '<button type="button" class="btn" style="background-color:#99ffff  !important; width: 100%; font-size: 12px;">COMPLETE</button>';
                    //$row[] = '<button type="button" class="btn" style="background:#69ff96">COMPLETE</button>';
                }
                else if($Mrslist->status=="PR For Approval" || $Mrslist->status=="PO For Approval"){
                    $row[] = '<button type="button" class="btn" style="background-color:#99ff99 !important; width: 100%; font-size: 12px;">PO For Approval</button>';
                    //$row[] = '<button type="button" class="btn" style="background:#ff6161">PR For Approval</button>';
                }
                /*else if($Mrslist->status=="Cancelled"){
                    $row[] = '<button type="button" class="btn" style="background:#ff6161">Cancelled</button>';
                }*/
                else if($Mrslist->status=="DONE PO" || $Mrslist->status=="Done PO"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ffdd99 !important; width: 100%; font-size: 12px;">DONE PO</button>';
                    //$row[] = '<button type="button" class="btn btn-success">DONE PO</button>';
                }else if($Mrslist->status=="PR Approved" || $Mrslist->status=="PO Approved"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ff66b3 !important; width: 100%; font-size: 12px;">PO APPROVED</button>';
                    //$row[] = '<button type="button" class="btn btn-success">DONE PO</button>';
                }else if($Mrslist->status=="PR disapprove"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ff471a !important; width: 100%; font-size: 12px;">DONE PO</button>';
                    //$row[] = '<button type="button" class="btn btn-success">DONE PO</button>';
                }else{
                    $row[] =$Mrslist->status;
                }



                $session_data = $this->session->userdata('logged_in');
                $privileges = $session_data['privileges'];
                //add html for action
                $btns = '';

                $row[] = '';//$btns;
                $row[] = $Mrslist->project;
                //$get_section = $this->tblSection->get_by_id($Mrslist->section);
                $row[] = '';//($get_section!=null?$get_section->desc:$Mrslist->section);
                $row[] = '<a title="View Content" onclick="viewContent('. "'" .$Mrslist->id. "'" .')">View Content</a>';

                $count_supplier = $this->canvas_model->get_datatables_supplier_list($Mrslist->body_id);
                $mrs_status = '';

                $row[] = '';//$mrs_status;
                //$row[] = '<a title="View Content" onclick="viewSuppliers('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';
                $row[] = $Mrslist->description;//'<a title="View Content" target="_blank" onclick="award_supplier('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';

                /*$row[] = $Mrslist->prno;
                $row[] = $Mrslist->pono;*/
                $row[] = $Mrslist->itempr;
                $row[] = $Mrslist->itempo;
                $row[] = $Mrslist->category;
                $row[] = $Mrslist->mrscontrolno;

                 $view_supp  = $this->canvas_model->get_item_supplier($Mrslist->body_id);
                $get_supp = '';

                foreach ($view_supp as $Mrslist2)
                {
                    //$row = array();
                    //$row[] = $Mrslist->supplier_name;
                    //$row[] = $Mrslist->brand;
                    //$row[] = $Mrslist->price;
                    $supplier_status="<h6> <span class='label label-danger'>Drop</span></h6>";
                    if($Mrslist2->isAwarded==1)
                    {
                        $supplier_status = "<h6> <span class='label label-primary'>Awarded</span></h6>";
                    }
                    //$row[] = $supplier_status;
                    //$data[] = $row;
                    $get_supp .= $Mrslist2->supplier_name.'- ₱'.$Mrslist2->price.'-'.$supplier_status."\n";
                 }

                $row[] = $get_supp;

                $row[]  = '';//($Mrslist!=null?$Mrslist->s1amount:'');
                $row[]  = '';//($Mrslist->s2amount);
                $row[]  = '';//($Mrslist->s3amount);
                $row[]  = '';//($Mrslist->s4amount);
                $row[]  = '';//($Mrslist->s5amount);
                $row[]  = $get_det;
                $row[]  = $Mrslist->requested_qty;
                $row[]  = $Mrslist->uom;
                $row[]  = $Mrslist->update_po_dt;

                $emp2  = $this->tblUsers->get_by_id($Mrslist->created_by);
                $row[]  = ($emp2!=""?$emp2->firstname.' '.$emp2->lastname:'');
                $row[] = $Mrslist->served_qty;
                $row[] = $Mrslist->rr;
                $data[] = $row;
            }

            if($status=='ALL')
            {
                $emp   = $this->emp->get_by_id($Mrslist->prepared_by);
                $get_det = $this->test->get_items_pending_detail($Mrslist->body_id);
                $row[] = $Mrslist->domain_code;
                $row[] = $Mrslist->id;

                $row[] = ($emp!=""?$emp->department_id:'');
                $row[] = '<a class="btn btn-xs btn-success" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')">'.$Mrslist->mrsnumber.'</a>';
                $row[] = ($date_reuqested2<date('Y-m-d')&&$Mrslist->itempr==null?'<font color="red">'.$date_reuqested.'</font>':$date_reuqested);
                $row[] = ($emp!=""?$emp->firstname.' '.$emp->lastname:$Mrslist->prepared_by);

                if($Mrslist->status=="FOR CANVASSING" || $Mrslist->status=="PENDING"){
                    $row[] = '<button type="button" class="btn" style="background-color:#dab3ff !important; width: 100%; font-size: 12px;">'.$Mrslist->status.'</button>';
                }
                else if($Mrslist->status=="CANCELLED" || $Mrslist->status=="Cancelled Item"){
                    $row[] = '<button type="button" class="btn" style="background-color:#e6e6e6 !important; width: 100%; font-size: 12px;">CANCELLED</button>';
                }
                else if($Mrslist->status=="Approved Item"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ff66b3 !important; width: 100%; font-size: 12px;">APPROVED</button>';
                    //$row[] = '<button type="button" class="btn bg-teal">APPROVED ITEM</button>';
                }
                else if($Mrslist->status=="CANVASSED"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ffffb3 !important; width: 100%; font-size: 12px;">'.$Mrslist->status.'</button>';
                    //$row[] = '<button type="button" class="btn btn-info">'.$Mrslist->status.'</button>';
                }
                else if($Mrslist->status=="AWARDED"){
                    $row[] = '<button type="button" class="btn" style="background-color:#b3e0ff !important; width: 100%; font-size: 12px;">'.$Mrslist->status.'</button>';
                   // $row[] = '<button type="button" class="btn btn-success">'.$Mrslist->status.'</button>';
                }
                else if($Mrslist->status=="Partial"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ff9980 !important; width: 100%; font-size: 12px;">PARTIAL</button>';
                    //$row[] = '<button type="button" class="btn">PARTIAL</button>';
                }
                else if($Mrslist->status=="Complete"){
                    $row[] = '<button type="button" class="btn" style="background-color:#99ffff  !important; width: 100%; font-size: 12px;">COMPLETE</button>';
                    //$row[] = '<button type="button" class="btn" style="background:#69ff96">COMPLETE</button>';
                }
                else if($Mrslist->status=="PR For Approval" || $Mrslist->status=="PO For Approval"){
                    $row[] = '<button type="button" class="btn" style="background-color:#99ff99 !important; width: 100%; font-size: 12px;">PO For Approval</button>';
                    //$row[] = '<button type="button" class="btn" style="background:#ff6161">PR For Approval</button>';
                }
                /*else if($Mrslist->status=="Cancelled"){
                    $row[] = '<button type="button" class="btn" style="background:#ff6161">Cancelled</button>';
                }*/
                else if($Mrslist->status=="DONE PO" || $Mrslist->status=="Done PO"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ffdd99 !important; width: 100%; font-size: 12px;">DONE PO</button>';
                    //$row[] = '<button type="button" class="btn btn-success">DONE PO</button>';
                }else if($Mrslist->status=="PR Approved" || $Mrslist->status=="PO Approved"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ff66b3 !important; width: 100%; font-size: 12px;">DONE PO</button>';
                    //$row[] = '<button type="button" class="btn btn-success">DONE PO</button>';
                }else if($Mrslist->status=="PR disapprove"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ff471a !important; width: 100%; font-size: 12px;">PO APPROVED</button>';
                    //$row[] = '<button type="button" class="btn btn-success">DONE PO</button>';
                }else if($Mrslist->status=="Disapproved Item" || $Mrslist->status=="Disapprove Item"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ff471a !important; width: 100%; font-size: 12px;">DISAPPROVED</button>';
                    //$row[] = '<button type="button" class="btn btn-success">DONE PO</button>';
                }else{
                    $row[] =$Mrslist->status;
                }




                $session_data = $this->session->userdata('logged_in');
                $privileges = $session_data['privileges'];
                //add html for action
                $btns = '';

                $row[] = '';//$btns;
                $row[] = $Mrslist->project;//.' -'.$Mrslist->update_po_dt;
                //$get_section = $this->tblSection->get_by_id($Mrslist->section);
                $row[] = '';//($get_section!=null?$get_section->desc:$Mrslist->section);
                $row[] = '<a title="View Content" onclick="viewContent('. "'" .$Mrslist->id. "'" .')">View Content</a>';

                $count_supplier = $this->canvas_model->get_datatables_supplier_list($Mrslist->body_id);
                $mrs_status = '';

                $row[] = '';//$mrs_status;
                //$row[] = '<a title="View Content" onclick="viewSuppliers('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';
                $row[] = $Mrslist->description;// ($Mrslist->status=="PENDING" || $Mrslist->status=="FOR CANVASSING" || $Mrslist->status=="CANVASSED"?'<a title="View Content" target="_blank" onclick="award_supplier('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>': $Mrslist->description);

                /*$row[] = $Mrslist->prno;
                $row[] = $Mrslist->pono;*/
                $row[] = $Mrslist->itempr;
                $row[] = $Mrslist->itempo;
                $row[] = $Mrslist->category;
                $row[] = $Mrslist->mrscontrolno;

                 $view_supp  = $this->canvas_model->get_item_supplier($Mrslist->body_id);
                $get_supp = '';

                foreach ($view_supp as $Mrslist2)
                {
                    //$row = array();
                    //$row[] = $Mrslist->supplier_name;
                    //$row[] = $Mrslist->brand;
                    //$row[] = $Mrslist->price;
                    $supplier_status="<h6> <span class='label label-danger'>Drop</span></h6>";
                    if($Mrslist2->isAwarded==1)
                    {
                        $supplier_status = "<h6> <span class='label label-primary'>Awarded</span></h6>";
                    }
                    //$row[] = $supplier_status;
                    //$data[] = $row;
                    $get_supp .= $Mrslist2->supplier_name.'- ₱'.$Mrslist2->price.'-'.$supplier_status."\n";
                 }

                $row[] = $get_supp;

                $row[]  = '';//($Mrslist!=null?$Mrslist->s1amount:'');
                $row[]  = '';//($Mrslist->s2amount);
                $row[]  = '';//($Mrslist->s3amount);
                $row[]  = '';//($Mrslist->s4amount);
                $row[]  = '';//($Mrslist->s5amount);
                $row[]  = $get_det;
                $row[]  = number_format($Mrslist->requested_qty);
                $row[]  = $Mrslist->uom;
                $row[]  = $Mrslist->update_po_dt;

                $emp2  = $this->tblUsers->get_by_id($Mrslist->created_by);
                $row[]  = ($emp2!=""?$emp2->firstname.' '.$emp2->lastname:'');
                $row[] = number_format($Mrslist->served_qty, 2, '.', ',');
                $row[] = $Mrslist->rr;
                $data[] = $row;

            }

            if($Mrslist->status=="CANCELLED"&&$status=='CANCELLED')
            {
                $emp   = $this->emp->get_by_id($Mrslist->prepared_by);
                $get_det = $this->test->get_items_pending_detail($Mrslist->body_id);
                $row[] = $Mrslist->domain_code;
                $row[] = $Mrslist->id;

                $row[] = ($emp!=""?$emp->department_id:'');//$Mrslist->department_code;
                //$row[] = $Mrslist->mrscontrolno;
                //$row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsnumber.'</span></h4>';
                $row[] = '<a class="btn btn-xs btn-success" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')">'.$Mrslist->mrsnumber.'</a>';
                //$row[] = '<a title="View Content" target="_blank" onclick="edit_Mrs('. "'" .$Mrslist->id. "'" .')">'.$Mrslist->mrsnumber.'</a>';
                // '<button type="button" class="btn btn-success">'.$Mrslist->mrsnumber.'</button>';
               $row[] = ($date_reuqested2<date('Y-m-d')&&$Mrslist->itempr==null?'<font color="red">'.$date_reuqested.'</font>':$date_reuqested);

                //$row[] = $Mrslist->purpose;
                $row[] = ($emp!=""?$emp->firstname.' '.$emp->lastname:$Mrslist->prepared_by);

                if($Mrslist->status=="PENDING" ||$Mrslist->status=="Pending"){
                    $row[] = '<button type="button" class="btn" style="background-color:#dab3ff !important; width: 100%; font-size: 12px;">'.$Mrslist->status.'</button>';
                }
                else if($Mrslist->status=="CANCELLED"){
                    $row[] = '<button type="button" class="btn" style="background-color:#e6e6e6 !important; width: 100%; font-size: 12px;">'.$Mrslist->status.'</button>';
                }
                else if($Mrslist->status=="Approved Item"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ff66b3 !important; width: 100%; font-size: 12px;">APPROVED</button>';
                    //$row[] = '<button type="button" class="btn bg-teal">APPROVED ITEM</button>';
                }
                else if($Mrslist->status=="CANVASSED"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ffffb3 !important; width: 100%; font-size: 12px;">'.$Mrslist->status.'</button>';
                    //$row[] = '<button type="button" class="btn btn-info">'.$Mrslist->status.'</button>';
                }
                else if($Mrslist->status=="AWARDED"){
                    $row[] = '<button type="button" class="btn" style="background-color:#b3e0ff !important; width: 100%; font-size: 12px;">'.$Mrslist->status.'</button>';
                   // $row[] = '<button type="button" class="btn btn-success">'.$Mrslist->status.'</button>';
                }
                else if($Mrslist->status=="Partial"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ff9980 !important; width: 100%; font-size: 12px;">PARTIAL</button>';
                    //$row[] = '<button type="button" class="btn">PARTIAL</button>';
                }
                else if($Mrslist->status=="Complete"){
                    $row[] = '<button type="button" class="btn" style="background-color:#99ffff  !important; width: 100%; font-size: 12px;">COMPLETE</button>';
                    //$row[] = '<button type="button" class="btn" style="background:#69ff96">COMPLETE</button>';
                }
                else if($Mrslist->status=="PR For Approval" || $Mrslist->status=="PO For Approval"){
                    $row[] = '<button type="button" class="btn" style="background-color:#99ff99 !important; width: 100%; font-size: 12px;">PO For Approval</button>';
                    //$row[] = '<button type="button" class="btn" style="background:#ff6161">PR For Approval</button>';
                }
                /*else if($Mrslist->status=="Cancelled"){
                    $row[] = '<button type="button" class="btn" style="background:#ff6161">Cancelled</button>';
                }*/
                else if($Mrslist->status=="DONE PO" || $Mrslist->status=="Done PO"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ffdd99 !important; width: 100%; font-size: 12px;">DONE PO</button>';
                    //$row[] = '<button type="button" class="btn btn-success">DONE PO</button>';
                }else if($Mrslist->status=="PR Approved" || $Mrslist->status=="PO Approved"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ff66b3 !important; width: 100%; font-size: 12px;">PO APPROVED</button>';
                    //$row[] = '<button type="button" class="btn btn-success">DONE PO</button>';
                }else if($Mrslist->status=="PR disapprove"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ff471a !important; width: 100%; font-size: 12px;">DONE PO</button>';
                    //$row[] = '<button type="button" class="btn btn-success">DONE PO</button>';
                }else{
                    $row[] =$Mrslist->status;
                }



                $session_data = $this->session->userdata('logged_in');
                $privileges = $session_data['privileges'];
                //add html for action
                $btns = '';

                $row[] = '';//$btns;
                $row[] = $Mrslist->project;//.' -'.$Mrslist->update_po_dt;
                //$get_section = $this->tblSection->get_by_id($Mrslist->section);
                $row[] = '';//($get_section!=null?$get_section->desc:$Mrslist->section);
                $row[] = '<a title="View Content" onclick="viewContent('. "'" .$Mrslist->id. "'" .')">View Content</a>';

                $count_supplier = $this->canvas_model->get_datatables_supplier_list($Mrslist->body_id);
                $mrs_status = '';

                $row[] = '';//$mrs_status;
                //$row[] = '<a title="View Content" onclick="viewSuppliers('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';
                $row[] =$Mrslist->description;// '<a title="View Content" target="_blank" onclick="award_supplier('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';

                /*$row[] = $Mrslist->prno;
                $row[] = $Mrslist->pono;*/
                $row[] = $Mrslist->itempr;
                $row[] = $Mrslist->itempo;
                $row[] = $Mrslist->category;
                $row[] = $Mrslist->mrscontrolno;

                 $view_supp  = $this->canvas_model->get_item_supplier($Mrslist->body_id);
                $get_supp = '';

                foreach ($view_supp as $Mrslist2)
                {
                    //$row = array();
                    //$row[] = $Mrslist->supplier_name;
                    //$row[] = $Mrslist->brand;
                    //$row[] = $Mrslist->price;
                    $supplier_status="<h6> <span class='label label-danger'>Drop</span></h6>";
                    if($Mrslist2->isAwarded==1)
                    {
                        $supplier_status = "<h6> <span class='label label-primary'>Awarded</span></h6>";
                    }
                    //$row[] = $supplier_status;
                    //$data[] = $row;
                    $get_supp .= $Mrslist2->supplier_name.'- ₱'.$Mrslist2->price.'-'.$supplier_status."\n";
                 }

                $row[] = $get_supp;

                $row[]  = '';//($Mrslist!=null?$Mrslist->s1amount:'');
                $row[]  = '';//($Mrslist->s2amount);
                $row[]  = '';//($Mrslist->s3amount);
                $row[]  = '';//($Mrslist->s4amount);
                $row[]  = '';//($Mrslist->s5amount);
                $row[]  = $get_det;
                $row[]  = $Mrslist->requested_qty;
                $row[]  = $Mrslist->uom;
                $row[]  = $Mrslist->update_po_dt;

                $emp2  = $this->tblUsers->get_by_id($Mrslist->created_by);
                $row[]  = ($emp2!=""?$emp2->firstname.' '.$emp2->lastname:'');
                $row[] = $Mrslist->served_qty;
                $row[] = $Mrslist->rr;
                $data[] = $row;
            }

			$dueDate = date("Y-m-d", strtotime($Mrslist->date_needed));
			$notCancelled = ($Mrslist->status !== "CANCELLED")? true: false;

            if($status=='OVERDUE' && ($dueDate && $dueDate<date("Y-m-d")) && $Mrslist->itempr==null && $notCancelled)
            {
                $emp   = $this->emp->get_by_id($Mrslist->prepared_by);
                $get_det = $this->test->get_items_pending_detail($Mrslist->body_id);
                $row[] = $Mrslist->domain_code;
                $row[] = $Mrslist->id;

                $row[] = ($emp!=""?$emp->department_id:'');
                $row[] = '<a class="btn btn-xs btn-success" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')">'.$Mrslist->mrsnumber.'</a>';
                $row[] = ($date_reuqested2<date('Y-m-d')&&$Mrslist->itempr==null?'<span style="font-weight: bold; color: red;">'.$date_reuqested.'<br><small>overdue</small></span>':$date_reuqested);
                $row[] = ($emp!=""?$emp->firstname.' '.$emp->lastname:$Mrslist->prepared_by);

                if($Mrslist->status=="PENDING" ||$Mrslist->status=="Pending"){
                    $row[] = '<button type="button" class="btn" style="background-color:#dab3ff !important; width: 100%; font-size: 12px;">'.$Mrslist->status.'</button>';
                }
                else if($Mrslist->status=="CANCELLED"){
                    $row[] = '<button type="button" class="btn" style="background-color:#e6e6e6 !important; width: 100%; font-size: 12px;">'.$Mrslist->status.'</button>';
                }
                else if($Mrslist->status=="Approved Item"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ff66b3 !important; width: 100%; font-size: 12px;">APPROVED</button>';
                }
                else if($Mrslist->status=="CANVASSED"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ffffb3 !important; width: 100%; font-size: 12px;">'.$Mrslist->status.'</button>';
                }
                else if($Mrslist->status=="AWARDED"){
                    $row[] = '<button type="button" class="btn" style="background-color:#b3e0ff !important; width: 100%; font-size: 12px;">'.$Mrslist->status.'</button>';
                }
                else if($Mrslist->status=="Partial"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ff9980 !important; width: 100%; font-size: 12px;">PARTIAL</button>';
                }
                else if($Mrslist->status=="Complete"){
                    $row[] = '<button type="button" class="btn" style="background-color:#99ffff  !important; width: 100%; font-size: 12px;">COMPLETE</button>';
                }
                else if($Mrslist->status=="PR For Approval"){
                    $row[] = '<button type="button" class="btn" style="background-color:#99ff99 !important; width: 100%; font-size: 12px;">PR For Approval</button>';
                }
                else if($Mrslist->status=="DONE PO"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ffdd99 !important; width: 100%; font-size: 12px;">DONE PO</button>';
                }else if($Mrslist->status=="PR Approved" || $Mrslist->status=="Po Approved"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ff66b3 !important; width: 100%; font-size: 12px;">PO APPROVED</button>';
                }else if($Mrslist->status=="PR disapprove"){
                    $row[] = '<button type="button" class="btn" style="background-color:#ff471a !important; width: 100%; font-size: 12px;">DONE PO</button>';
                }else{
                    $row[] =$Mrslist->status;
                }



                $session_data = $this->session->userdata('logged_in');
                $privileges = $session_data['privileges'];
                $btns = '';

                $row[] = '';
                $row[] = $Mrslist->project;
                $row[] = '';
                $row[] = '<a title="View Content" onclick="viewContent('. "'" .$Mrslist->id. "'" .')">View Content</a>';

                $count_supplier = $this->canvas_model->get_datatables_supplier_list($Mrslist->body_id);
                $mrs_status = '';

                $row[] = '';
                $row[] = '<a title="View Content" target="_blank" onclick="award_supplier('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';
                $row[] = $Mrslist->itempr;
                $row[] = $Mrslist->itempo;
                $row[] = $Mrslist->category;
                $row[] = $Mrslist->mrscontrolno;

                 $view_supp  = $this->canvas_model->get_item_supplier($Mrslist->body_id);
                $get_supp = '';

                foreach ($view_supp as $Mrslist2)
                {
                    $supplier_status="<h6> <span class='label label-danger'>Drop</span></h6>";
                    if($Mrslist2->isAwarded==1)
                    {
                        $supplier_status = "<h6> <span class='label label-primary'>Awarded</span></h6>";
                    }
                    $get_supp .= $Mrslist2->supplier_name.'- ₱'.$Mrslist2->price.'-'.$supplier_status."\n";
                 }

                $row[] = $get_supp;

                $row[]  = '';
                $row[]  = '';
                $row[]  = '';
                $row[]  = '';
                $row[]  = '';
                $row[]  = $get_det;
                $row[]  = $Mrslist->requested_qty;
                $row[]  = $Mrslist->uom;
                $row[]  = $Mrslist->update_po_dt;

                $emp2  = $this->tblUsers->get_by_id($Mrslist->created_by);
                $row[]  = ($emp2!=""?$emp2->firstname.' '.$emp2->lastname:'');
                $row[] = $Mrslist->served_qty;
                $row[] = $Mrslist->rr;
                $data[] = $row;
            }
        }

        $output = array(
            "data" => $data,
            "list " => $list
        );
        echo json_encode($output);
    }

     public function ajax_list_pending_items2()
    {
        $list = '';
        $data = array();
        $session_data = $this->session->userdata('logged_in');
        $privileges = $session_data['privileges'];
        //$list = $this->test->get_items_pending();

        $own = false;
        for ($i=0; $i<sizeof($privileges); $i++) {
            if ($privileges[$i]->privilege_name == "view_own_request")
            {
                $own = true;
            }
        }

        if($own==true){
            $list = $this->test->view_own_request($session_data['id']);
        }else{
            $list = $this->test->get_items_pending();
        }

        foreach ($list as $Mrslist) {
            $status;
            date_default_timezone_set('Asia/Singapore');
            $date=date_create($Mrslist->date_needed);
            $date_reuqested = date_format($date,"m/d/Y");
            $date_reuqested2 = date_format($date,"Y-m-d");
            $row   = array();
            $row2   = array();
            $status = $this->input->post('status');
            if($Mrslist->status=="AWARDED"&&$status=='AWARDED')
            {
                $emp   = $this->emp->get_by_id($Mrslist->prepared_by);
                $get_det = $this->test->get_items_pending_detail($Mrslist->body_id);
                $row['a'] = $Mrslist->domain_code;
                $row['b'] = $Mrslist->id;

                $row['c'] = ($emp!=""?$emp->department_id:'');//$Mrslist->department_code;
                //$row[] = $Mrslist->mrscontrolno;
                //$row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsnumber.'</span></h4>';
                $row['d'] = '<a class="btn btn-xs btn-success" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')">'.$Mrslist->mrsnumber.'</a>';
                //$row[] = '<a title="View Content" target="_blank" onclick="edit_Mrs('. "'" .$Mrslist->id. "'" .')">'.$Mrslist->mrsnumber.'</a>';
                // '<button type="button" class="btn btn-success">'.$Mrslist->mrsnumber.'</button>';
                $row['e'] = $date_reuqested;
                //$row[] = $Mrslist->purpose;
                $row['f'] = ($emp!=""?$emp->firstname.' '.$emp->lastname:$Mrslist->prepared_by);

                if($Mrslist->status=="PENDING" ){
                    $row['g'] = '<button type="button" class="btn btn-warning">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="CANCELLED"){
                    $row['g'] = '<button type="button" class="btn bg-default">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="Approved Item"){
                    $row['g'] = '<button type="button" class="btn bg-teal">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="CANVASSED"){
                    $row['g'] = '<button type="button" class="btn btn-info">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="AWARDED"){
                    $row['g'] = '<button type="button" class="btn btn-success">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="Warehouse( Partial )"){
                    $row['g'] = '<button type="button" class="btn">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="Warehouse( Complete )"){
                    $row['g'] = '<button type="button" class="btn" style="background:#69ff96">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="Warehouse( Complete )"){
                    $row['g'] = '<button type="button" class="btn" style="background:#69ff96">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="PR For Approval" || $Mrslist->status=="PO For Approval"){
                    $row['g'] = '<button type="button" class="btn" style="background:#ff6161">'.$Mrslist->status.'</button>';
                }



                $session_data = $this->session->userdata('logged_in');
                $privileges = $session_data['privileges'];
                //add html for action
                $btns = '';

                /*for ($i=0; $i<sizeof($privileges); $i++) {
                    if ($privileges[$i]->privilege_name == "Mrs_print" && $Mrslist->status == "Approved") {
                        $btns .= '<a class="btn btn-xs btn-success" href="javascript:void()" title="Print" onclick="print_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-print"></i> </a> ';
                    }
                }
                $btns .= '<a class="btn btn-xs btn-success" href="javascript:void()" title="Canvass" onclick="award_supplier(' . "'" . $Mrslist->body_id . "'" . ')">Canvass</a> ';
                for ($i=0; $i<sizeof($privileges); $i++) {
                    if ($privileges[$i]->privilege_name == "Mrs_edit" ) {
                        $btns .= ' <a class="btn btn-xs btn-primary" href="javascript:void()" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-pencil"></i></a>';
                    }
                }

                for ($i=0; $i<sizeof($privileges); $i++) {
                    if ($privileges[$i]->privilege_name == "Mrs_delete") {
                        $btns .= ' <a class="btn btn-xs btn-danger" href="javascript:void()" title="Delete" onclick="delete_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-trash"></i> </a>';
                    }
                }*/

                $row['h'] = '';//$btns;
                $row['i'] = $Mrslist->project;
                //$get_section = $this->tblSection->get_by_id($Mrslist->section);
                $row['j'] = '';//($get_section!=null?$get_section->desc:$Mrslist->section);
                $row['k'] = '<a title="View Content" onclick="viewContent('. "'" .$Mrslist->id. "'" .')">View Content</a>';

                $count_supplier = $this->canvas_model->get_datatables_supplier_list($Mrslist->body_id);
                $mrs_status = '';
                /*if($Mrslist->status=="PENDING" ){
                    $mrs_status = '<h4> <span class="label label-default">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="CANVASSED" ){
                     $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="AWARDED" ) {
                     $mrs_status = '<h4> <span class="label label-info">'. strtoupper($Mrslist->status).'</span></h4>';
                // }else if($Mrslist->status=="PR For Approval" && count($count_supplier)>=3 ){
                }else if($Mrslist->status=="PR For Approval" ){
                     $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
                // }else if($Mrslist->status=="PR APPROVED" && count($count_supplier)>=3){
                }else if($Mrslist->status=="PR APPROVED" ){
                     $mrs_status = '<h4> <span class="label label-primary">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="APPROVED PR"){
                     $mrs_status = '<h4> <span class="label label-success">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="PR HOLD"){
                     $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="PR DISAPPROVED"){
                     $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="FINANCE APPROVED"){
                    //mrs_status = '<h4> <span class="label label-pending"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                    $mrs_status = '<h4> <span class="label label-warning"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="PENDING PO"){
                    $mrs_status = '<h4> <span class="label label-primary"><i class="fa fa-gavel" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="APPROVED PO"){
                    $mrs_status = '<h4> <span class="label label-success"><i class="fa fa-thumbs-o-up" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="CANCELLED"){
                    $mrs_status = '<h4> <span class="label label-default"><i class="fa fa-times" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }else if(count($count_supplier)<3){
                   $mrs_status = '<h4> <span class="label label-danger"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }*/

                $row['l'] = '';//$mrs_status;
                //$row[] = '<a title="View Content" onclick="viewSuppliers('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';
                $row['m'] = $Mrslist->description;//'<a title="View Content" target="_blank" onclick="award_supplier('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';

                /*$row[] = $Mrslist->prno;
                $row[] = $Mrslist->pono;*/
                $row['n'] = $Mrslist->itempr;
                $row['o'] = $Mrslist->itempo;
                $row['p'] = $Mrslist->category;
                $row['q'] = $Mrslist->mrscontrolno;

                 $view_supp  = $this->canvas_model->get_item_supplier($Mrslist->body_id);
                $get_supp = '';

                foreach ($view_supp as $Mrslist2)
                {
                    //$row = array();
                    //$row[] = $Mrslist->supplier_name;
                    //$row[] = $Mrslist->brand;
                    //$row[] = $Mrslist->price;
                    $supplier_status="<h6> <span class='label label-danger'>Drop</span></h6>";
                    if($Mrslist2->isAwarded==1)
                    {
                        $supplier_status = "<h6> <span class='label label-primary'>Awarded</span></h6>";
                    }
                    //$row[] = $supplier_status;
                    //$data[] = $row;
                    $get_supp .= $Mrslist2->supplier_name.'- ₱'.$Mrslist2->price.'-'.$supplier_status."\n";
                 }

                $row['r'] = $get_supp;

                $row['s']  = '';//($Mrslist!=null?$Mrslist->s1amount:'');
                $row['t']  = '';//($Mrslist->s2amount);
                $row['u']  = '';//($Mrslist->s3amount);
                $row['v']  = '';//($Mrslist->s4amount);
                $row['w']  = '';//($Mrslist->s5amount);
                $row['x']  = $get_det;
                $row['y']  = $Mrslist->requested_qty;
                $row['z']  = $Mrslist->uom;
                $row['aa']  = $Mrslist->update_po_dt;

                $emp2  = $this->tblUsers->get_by_id($Mrslist->created_by);
                $row['ab']  = ($emp2!=""?$emp2->firstname.' '.$emp2->lastname:'');
                $row['ac'] = $Mrslist->served_qty;
                $row['ad'] = $Mrslist->rr;
                $data[] = $row;
            }

            if($Mrslist->status=="PENDING"&&$status=='PENDING')
            {
                $emp   = $this->emp->get_by_id($Mrslist->prepared_by);
                $get_det = $this->test->get_items_pending_detail($Mrslist->body_id);
                $row[] = $Mrslist->domain_code;
                $row[] = $Mrslist->id;

                $row[] = ($emp!=""?$emp->department_id:'');//$Mrslist->department_code;
                //$row[] = $Mrslist->mrscontrolno;
                //$row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsnumber.'</span></h4>';
                $row[] = '<a class="btn btn-xs btn-success" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')">'.$Mrslist->mrsnumber.'</a>';
                //$row[] = '<a title="View Content" target="_blank" onclick="edit_Mrs('. "'" .$Mrslist->id. "'" .')">'.$Mrslist->mrsnumber.'</a>';
                // '<button type="button" class="btn btn-success">'.$Mrslist->mrsnumber.'</button>';
                $row[] = $date_reuqested;
                //$row[] = $Mrslist->purpose;
                $row[] = ($emp!=""?$emp->firstname.' '.$emp->lastname:$Mrslist->prepared_by);

                if($Mrslist->status=="PENDING" ){
                    $row[] = '<button type="button" class="btn btn-warning">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="CANCELLED"){
                    $row[] = '<button type="button" class="btn bg-default">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="Approved Item"){
                    $row[] = '<button type="button" class="btn bg-teal">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="CANVASSED"){
                    $row[] = '<button type="button" class="btn btn-info">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="AWARDED"){
                    $row[] = '<button type="button" class="btn btn-success">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="Warehouse( Partial )"){
                    $row[] = '<button type="button" class="btn">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="Warehouse( Complete )"){
                    $row[] = '<button type="button" class="btn" style="background:#69ff96">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="Warehouse( Complete )"){
                    $row[] = '<button type="button" class="btn" style="background:#69ff96">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="PR For Approval" || $Mrslist->status=="PO For Approval"){
                    $row[] = '<button type="button" class="btn" style="background:#ff6161">'.$Mrslist->status.'</button>';
                }



                $session_data = $this->session->userdata('logged_in');
                $privileges = $session_data['privileges'];
                //add html for action
                $btns = '';

                /*for ($i=0; $i<sizeof($privileges); $i++) {
                    if ($privileges[$i]->privilege_name == "Mrs_print" && $Mrslist->status == "Approved") {
                        $btns .= '<a class="btn btn-xs btn-success" href="javascript:void()" title="Print" onclick="print_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-print"></i> </a> ';
                    }
                }
                $btns .= '<a class="btn btn-xs btn-success" href="javascript:void()" title="Canvass" onclick="award_supplier(' . "'" . $Mrslist->body_id . "'" . ')">Canvass</a> ';
                for ($i=0; $i<sizeof($privileges); $i++) {
                    if ($privileges[$i]->privilege_name == "Mrs_edit" ) {
                        $btns .= ' <a class="btn btn-xs btn-primary" href="javascript:void()" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-pencil"></i></a>';
                    }
                }

                for ($i=0; $i<sizeof($privileges); $i++) {
                    if ($privileges[$i]->privilege_name == "Mrs_delete") {
                        $btns .= ' <a class="btn btn-xs btn-danger" href="javascript:void()" title="Delete" onclick="delete_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-trash"></i> </a>';
                    }
                }*/

                $row[] = '';//$btns;
                $row[] = $Mrslist->project;
                //$get_section = $this->tblSection->get_by_id($Mrslist->section);
                $row[] = '';//($get_section!=null?$get_section->desc:$Mrslist->section);
                $row[] = '<a title="View Content" onclick="viewContent('. "'" .$Mrslist->id. "'" .')">View Content</a>';

                $count_supplier = $this->canvas_model->get_datatables_supplier_list($Mrslist->body_id);
                $mrs_status = '';
                /*if($Mrslist->status=="PENDING" ){
                    $mrs_status = '<h4> <span class="label label-default">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="CANVASSED" ){
                     $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="AWARDED" ) {
                     $mrs_status = '<h4> <span class="label label-info">'. strtoupper($Mrslist->status).'</span></h4>';
                // }else if($Mrslist->status=="PR For Approval" && count($count_supplier)>=3 ){
                }else if($Mrslist->status=="PR For Approval" ){
                     $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
                // }else if($Mrslist->status=="PR APPROVED" && count($count_supplier)>=3){
                }else if($Mrslist->status=="PR APPROVED" ){
                     $mrs_status = '<h4> <span class="label label-primary">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="APPROVED PR"){
                     $mrs_status = '<h4> <span class="label label-success">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="PR HOLD"){
                     $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="PR DISAPPROVED"){
                     $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="FINANCE APPROVED"){
                    //mrs_status = '<h4> <span class="label label-pending"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                    $mrs_status = '<h4> <span class="label label-warning"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="PENDING PO"){
                    $mrs_status = '<h4> <span class="label label-primary"><i class="fa fa-gavel" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="APPROVED PO"){
                    $mrs_status = '<h4> <span class="label label-success"><i class="fa fa-thumbs-o-up" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="CANCELLED"){
                    $mrs_status = '<h4> <span class="label label-default"><i class="fa fa-times" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }else if(count($count_supplier)<3){
                   $mrs_status = '<h4> <span class="label label-danger"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }*/

                $row[] = '';//$mrs_status;
                //$row[] = '<a title="View Content" onclick="viewSuppliers('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';
                $row[] =  $Mrslist->description;//'<a title="View Content" target="_blank" onclick="award_supplier('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';

                /*$row[] = $Mrslist->prno;
                $row[] = $Mrslist->pono;*/
                $row[] = $Mrslist->itempr;
                $row[] = $Mrslist->itempo;
                $row[] = $Mrslist->category;
                $row[] = $Mrslist->mrscontrolno;

                 $view_supp  = $this->canvas_model->get_item_supplier($Mrslist->body_id);
                $get_supp = '';

                foreach ($view_supp as $Mrslist2)
                {
                    //$row = array();
                    //$row[] = $Mrslist->supplier_name;
                    //$row[] = $Mrslist->brand;
                    //$row[] = $Mrslist->price;
                    $supplier_status="<h6> <span class='label label-danger'>Drop</span></h6>";
                    if($Mrslist2->isAwarded==1)
                    {
                        $supplier_status = "<h6> <span class='label label-primary'>Awarded</span></h6>";
                    }
                    //$row[] = $supplier_status;
                    //$data[] = $row;
                    $get_supp .= $Mrslist2->supplier_name.'- ₱'.$Mrslist2->price.'-'.$supplier_status."\n";
                 }

                $row[] = $get_supp;

                $row[]  = '';//($Mrslist!=null?$Mrslist->s1amount:'');
                $row[]  = '';//($Mrslist->s2amount);
                $row[]  = '';//($Mrslist->s3amount);
                $row[]  = '';//($Mrslist->s4amount);
                $row[]  = '';//($Mrslist->s5amount);
                $row[]  = $get_det;
                $row[]  = $Mrslist->requested_qty;
                $row[]  = $Mrslist->uom;
                $row[]  = $Mrslist->update_po_dt;

                $emp2  = $this->tblUsers->get_by_id($Mrslist->created_by);
                $row[]  = ($emp2!=""?$emp2->firstname.' '.$emp2->lastname:'');
                $row[] = $Mrslist->served_qty;
                $row[] = $Mrslist->rr;
                $data[] = $row;
            }

            if($Mrslist->status=="CANVASSED"&&$status=='CANVASSED')
            {
                $emp   = $this->emp->get_by_id($Mrslist->prepared_by);
                $get_det = $this->test->get_items_pending_detail($Mrslist->body_id);
                $row[] = $Mrslist->domain_code;
                $row[] = $Mrslist->id;

                $row[] = ($emp!=""?$emp->department_id:'');//$Mrslist->department_code;
                //$row[] = $Mrslist->mrscontrolno;
                //$row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsnumber.'</span></h4>';
                $row[] = '<a class="btn btn-xs btn-success" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')">'.$Mrslist->mrsnumber.'</a>';
                //$row[] = '<a title="View Content" target="_blank" onclick="edit_Mrs('. "'" .$Mrslist->id. "'" .')">'.$Mrslist->mrsnumber.'</a>';
                // '<button type="button" class="btn btn-success">'.$Mrslist->mrsnumber.'</button>';
                $row[] = $date_reuqested;
                //$row[] = $Mrslist->purpose;
                $row[] = ($emp!=""?$emp->firstname.' '.$emp->lastname:$Mrslist->prepared_by);

                if($Mrslist->status=="PENDING" ){
                    $row[] = '<button type="button" class="btn btn-warning">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="CANCELLED"){
                    $row[] = '<button type="button" class="btn bg-default">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="Approved Item"){
                    $row[] = '<button type="button" class="btn bg-teal">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="CANVASSED"){
                    $row[] = '<button type="button" class="btn btn-info">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="AWARDED"){
                    $row[] = '<button type="button" class="btn btn-success">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="Warehouse( Partial )"){
                    $row[] = '<button type="button" class="btn btn-success">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="Warehouse( Complete )"){
                    $row[] = '<button type="button" class="btn" style="background:#69ff96">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="PR For Approval" || $Mrslist->status=="PO For Approval"){
                    $row[] = '<button type="button" class="btn" style="background:#ff6161">'.$Mrslist->status.'</button>';
                }



                $session_data = $this->session->userdata('logged_in');
                $privileges = $session_data['privileges'];
                //add html for action
                $btns = '';

                /*for ($i=0; $i<sizeof($privileges); $i++) {
                    if ($privileges[$i]->privilege_name == "Mrs_print" && $Mrslist->status == "Approved") {
                        $btns .= '<a class="btn btn-xs btn-success" href="javascript:void()" title="Print" onclick="print_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-print"></i> </a> ';
                    }
                }
                $btns .= '<a class="btn btn-xs btn-success" href="javascript:void()" title="Canvass" onclick="award_supplier(' . "'" . $Mrslist->body_id . "'" . ')">Canvass</a> ';
                for ($i=0; $i<sizeof($privileges); $i++) {
                    if ($privileges[$i]->privilege_name == "Mrs_edit" ) {
                        $btns .= ' <a class="btn btn-xs btn-primary" href="javascript:void()" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-pencil"></i></a>';
                    }
                }

                for ($i=0; $i<sizeof($privileges); $i++) {
                    if ($privileges[$i]->privilege_name == "Mrs_delete") {
                        $btns .= ' <a class="btn btn-xs btn-danger" href="javascript:void()" title="Delete" onclick="delete_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-trash"></i> </a>';
                    }
                }*/

                $row[] = '';//$btns;
                $row[] = $Mrslist->project;
                //$get_section = $this->tblSection->get_by_id($Mrslist->section);
                $row[] = '';//($get_section!=null?$get_section->desc:$Mrslist->section);
                $row[] = '<a title="View Content" onclick="viewContent('. "'" .$Mrslist->id. "'" .')">View Content</a>';

                $count_supplier = $this->canvas_model->get_datatables_supplier_list($Mrslist->body_id);
                $mrs_status = '';
                /*if($Mrslist->status=="PENDING" ){
                    $mrs_status = '<h4> <span class="label label-default">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="CANVASSED" ){
                     $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="AWARDED" ) {
                     $mrs_status = '<h4> <span class="label label-info">'. strtoupper($Mrslist->status).'</span></h4>';
                // }else if($Mrslist->status=="PR For Approval" && count($count_supplier)>=3 ){
                }else if($Mrslist->status=="PR For Approval" ){
                     $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
                // }else if($Mrslist->status=="PR APPROVED" && count($count_supplier)>=3){
                }else if($Mrslist->status=="PR APPROVED" ){
                     $mrs_status = '<h4> <span class="label label-primary">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="APPROVED PR"){
                     $mrs_status = '<h4> <span class="label label-success">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="PR HOLD"){
                     $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="PR DISAPPROVED"){
                     $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="FINANCE APPROVED"){
                    //mrs_status = '<h4> <span class="label label-pending"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                    $mrs_status = '<h4> <span class="label label-warning"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="PENDING PO"){
                    $mrs_status = '<h4> <span class="label label-primary"><i class="fa fa-gavel" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="APPROVED PO"){
                    $mrs_status = '<h4> <span class="label label-success"><i class="fa fa-thumbs-o-up" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="CANCELLED"){
                    $mrs_status = '<h4> <span class="label label-default"><i class="fa fa-times" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }else if(count($count_supplier)<3){
                   $mrs_status = '<h4> <span class="label label-danger"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }*/

                $row[] = '';//$mrs_status;
                //$row[] = '<a title="View Content" onclick="viewSuppliers('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';
                $row[] = $Mrslist->description;//'<a title="View Content" target="_blank" onclick="award_supplier('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';

                /*$row[] = $Mrslist->prno;
                $row[] = $Mrslist->pono;*/
                $row[] = $Mrslist->itempr;
                $row[] = $Mrslist->itempo;
                $row[] = $Mrslist->category;
                $row[] = $Mrslist->mrscontrolno;

                 $view_supp  = $this->canvas_model->get_item_supplier($Mrslist->body_id);
                $get_supp = '';

                foreach ($view_supp as $Mrslist2)
                {
                    //$row = array();
                    //$row[] = $Mrslist->supplier_name;
                    //$row[] = $Mrslist->brand;
                    //$row[] = $Mrslist->price;
                    $supplier_status="<h6> <span class='label label-danger'>Drop</span></h6>";
                    if($Mrslist2->isAwarded==1)
                    {
                        $supplier_status = "<h6> <span class='label label-primary'>Awarded</span></h6>";
                    }
                    //$row[] = $supplier_status;
                    //$data[] = $row;
                    $get_supp .= $Mrslist2->supplier_name.'- ₱'.$Mrslist2->price.'-'.$supplier_status."\n";
                 }

                $row[] = $get_supp;

                $row[]  = '';//($Mrslist!=null?$Mrslist->s1amount:'');
                $row[]  = '';//($Mrslist->s2amount);
                $row[]  = '';//($Mrslist->s3amount);
                $row[]  = '';//($Mrslist->s4amount);
                $row[]  = '';//($Mrslist->s5amount);
                $row[]  = $get_det;
                $row[]  = $Mrslist->requested_qty;
                $row[]  = $Mrslist->uom;
                $row[]  = $Mrslist->update_po_dt;

                $emp2  = $this->tblUsers->get_by_id($Mrslist->created_by);
                $row[]  = ($emp2!=""?$emp2->firstname.' '.$emp2->lastname:'');
                $row[] = $Mrslist->served_qty;
                $row[] = $Mrslist->rr;
                $data[] = $row;
            }

            if($status=='ALL')
            {
                $emp   = $this->emp->get_by_id($Mrslist->prepared_by);
                $get_det = $this->test->get_items_pending_detail($Mrslist->body_id);
                $row['a'] = $Mrslist->domain_code;
                $row['b'] = $Mrslist->id;

                $row['c'] = ($emp!=""?$emp->department_id:'');//$Mrslist->department_code;
                //$row[] = $Mrslist->mrscontrolno;
                //$row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsnumber.'</span></h4>';
                $row['d'] = '<a class="btn btn-xs btn-success" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')">'.$Mrslist->mrsnumber.'</a>';
                //$row[] = '<a title="View Content" target="_blank" onclick="edit_Mrs('. "'" .$Mrslist->id. "'" .')">'.$Mrslist->mrsnumber.'</a>';
                // '<button type="button" class="btn btn-success">'.$Mrslist->mrsnumber.'</button>';
                $row['e'] = $date_reuqested;
                //$row[] = $Mrslist->purpose;
                $row['f'] = ($emp!=""?$emp->firstname.' '.$emp->lastname:$Mrslist->prepared_by);

                if($Mrslist->status=="PENDING" ){
                    $row['g'] = '<button type="button" class="btn btn-warning">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="CANCELLED"){
                    $row['g'] = '<button type="button" class="btn bg-default">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="Approved Item"){
                    $row['g'] = '<button type="button" class="btn bg-teal">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="CANVASSED"){
                    $row['g'] = '<button type="button" class="btn btn-info">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="AWARDED"){
                    $row['g'] = '<button type="button" class="btn btn-success">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="Warehouse( Partial )"){
                    $row['g'] = '<button type="button" class="btn">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="Warehouse( Complete )"){
                    $row['g'] = '<button type="button" class="btn" style="background:#69ff96">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="Warehouse( Complete )"){
                    $row['g'] = '<button type="button" class="btn" style="background:#69ff96">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="PR For Approval" || $Mrslist->status=="PO For Approval"){
                    $row['g'] = '<button type="button" class="btn" style="background:#ff6161">'.$Mrslist->status.'</button>';
                }



                $session_data = $this->session->userdata('logged_in');
                $privileges = $session_data['privileges'];
                //add html for action
                $btns = '';

                /*for ($i=0; $i<sizeof($privileges); $i++) {
                    if ($privileges[$i]->privilege_name == "Mrs_print" && $Mrslist->status == "Approved") {
                        $btns .= '<a class="btn btn-xs btn-success" href="javascript:void()" title="Print" onclick="print_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-print"></i> </a> ';
                    }
                }
                $btns .= '<a class="btn btn-xs btn-success" href="javascript:void()" title="Canvass" onclick="award_supplier(' . "'" . $Mrslist->body_id . "'" . ')">Canvass</a> ';
                for ($i=0; $i<sizeof($privileges); $i++) {
                    if ($privileges[$i]->privilege_name == "Mrs_edit" ) {
                        $btns .= ' <a class="btn btn-xs btn-primary" href="javascript:void()" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-pencil"></i></a>';
                    }
                }

                for ($i=0; $i<sizeof($privileges); $i++) {
                    if ($privileges[$i]->privilege_name == "Mrs_delete") {
                        $btns .= ' <a class="btn btn-xs btn-danger" href="javascript:void()" title="Delete" onclick="delete_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-trash"></i> </a>';
                    }
                }*/

                $row['h'] = '';//$btns;
                $row['i'] = $Mrslist->project;
                //$get_section = $this->tblSection->get_by_id($Mrslist->section);
                $row['j'] = '';//($get_section!=null?$get_section->desc:$Mrslist->section);
                $row['k'] = '<a title="View Content" onclick="viewContent('. "'" .$Mrslist->id. "'" .')">View Content</a>';

                $count_supplier = $this->canvas_model->get_datatables_supplier_list($Mrslist->body_id);
                $mrs_status = '';
                /*if($Mrslist->status=="PENDING" ){
                    $mrs_status = '<h4> <span class="label label-default">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="CANVASSED" ){
                     $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="AWARDED" ) {
                     $mrs_status = '<h4> <span class="label label-info">'. strtoupper($Mrslist->status).'</span></h4>';
                // }else if($Mrslist->status=="PR For Approval" && count($count_supplier)>=3 ){
                }else if($Mrslist->status=="PR For Approval" ){
                     $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
                // }else if($Mrslist->status=="PR APPROVED" && count($count_supplier)>=3){
                }else if($Mrslist->status=="PR APPROVED" ){
                     $mrs_status = '<h4> <span class="label label-primary">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="APPROVED PR"){
                     $mrs_status = '<h4> <span class="label label-success">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="PR HOLD"){
                     $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="PR DISAPPROVED"){
                     $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="FINANCE APPROVED"){
                    //mrs_status = '<h4> <span class="label label-pending"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                    $mrs_status = '<h4> <span class="label label-warning"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="PENDING PO"){
                    $mrs_status = '<h4> <span class="label label-primary"><i class="fa fa-gavel" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="APPROVED PO"){
                    $mrs_status = '<h4> <span class="label label-success"><i class="fa fa-thumbs-o-up" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="CANCELLED"){
                    $mrs_status = '<h4> <span class="label label-default"><i class="fa fa-times" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }else if(count($count_supplier)<3){
                   $mrs_status = '<h4> <span class="label label-danger"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }*/

                $row['l'] = '';//$mrs_status;
                //$row[] = '<a title="View Content" onclick="viewSuppliers('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';
                $row['m'] = $Mrslist->description;//'<a title="View Content" target="_blank" onclick="award_supplier('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';

                /*$row[] = $Mrslist->prno;
                $row[] = $Mrslist->pono;*/
                $row['n'] = $Mrslist->itempr;
                $row['o'] = $Mrslist->itempo;
                $row['p'] = $Mrslist->category;
                $row['q'] = $Mrslist->mrscontrolno;

                 $view_supp  = $this->canvas_model->get_item_supplier($Mrslist->body_id);
                $get_supp = '';

                foreach ($view_supp as $Mrslist2)
                {
                    //$row = array();
                    //$row[] = $Mrslist->supplier_name;
                    //$row[] = $Mrslist->brand;
                    //$row[] = $Mrslist->price;
                    $supplier_status="<h6> <span class='label label-danger'>Drop</span></h6>";
                    if($Mrslist2->isAwarded==1)
                    {
                        $supplier_status = "<h6> <span class='label label-primary'>Awarded</span></h6>";
                    }
                    //$row[] = $supplier_status;
                    //$data[] = $row;
                    $get_supp .= $Mrslist2->supplier_name.'- ₱'.$Mrslist2->price.'-'.$supplier_status."\n";
                 }

                $row['r'] = $get_supp;

                $row['s']  = '';//($Mrslist!=null?$Mrslist->s1amount:'');
                $row['t']  = '';//($Mrslist->s2amount);
                $row['u']  = '';//($Mrslist->s3amount);
                $row['v']  = '';//($Mrslist->s4amount);
                $row['w']  = '';//($Mrslist->s5amount);
                $row['x']  = $get_det;
                $row['y']  = $Mrslist->requested_qty;
                $row['z']  = $Mrslist->uom;
                $row['aa']  = $Mrslist->update_po_dt;

                $emp2  = $this->tblUsers->get_by_id($Mrslist->created_by);
                $row['ab']  = ($emp2!=""?$emp2->firstname.' '.$emp2->lastname:'');
                $row['ac'] = $Mrslist->served_qty;
                $row['ad'] = $Mrslist->rr;
                $data[] = $row;

            }

            if($Mrslist->status=="CANCELLED"&&$status=='CANCELLED')
            {
                $emp   = $this->emp->get_by_id($Mrslist->prepared_by);
                $get_det = $this->test->get_items_pending_detail($Mrslist->body_id);
                $row[] = $Mrslist->domain_code;
                $row[] = $Mrslist->id;

                $row[] = ($emp!=""?$emp->department_id:'');//$Mrslist->department_code;
                //$row[] = $Mrslist->mrscontrolno;
                //$row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsnumber.'</span></h4>';
                $row[] = '<a class="btn btn-xs btn-success" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')">'.$Mrslist->mrsnumber.'</a>';
                //$row[] = '<a title="View Content" target="_blank" onclick="edit_Mrs('. "'" .$Mrslist->id. "'" .')">'.$Mrslist->mrsnumber.'</a>';
                // '<button type="button" class="btn btn-success">'.$Mrslist->mrsnumber.'</button>';
                $row[] = $date_reuqested;
                //$row[] = $Mrslist->purpose;
                $row[] = ($emp!=""?$emp->firstname.' '.$emp->lastname:$Mrslist->prepared_by);

                if($Mrslist->status=="PENDING" ){
                    $row[] = '<button type="button" class="btn btn-warning">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="CANCELLED"){
                   // $row[] = '<button type="button" class="btn bg-default">'.$Mrslist->status.'</button>';
                    $row[] = '<button type="button" class="btn btn-secondary" data-container="body" data-toggle="popover" data-placement="top" data-content="'.$Mrslist->cancelled_reason.'">'.$Mrslist->status.'</button>';


                }
                if($Mrslist->status=="Approved Item"){
                    $row[] = '<button type="button" class="btn bg-teal">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="CANVASSED"){
                    $row[] = '<button type="button" class="btn btn-info">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="AWARDED"){
                    $row[] = '<button type="button" class="btn btn-success">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="Warehouse( Partial )"){
                    $row[] = '<button type="button" class="btn btn-success">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="Warehouse( Complete )"){
                    $row[] = '<button type="button" class="btn" style="background:#69ff96">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="PR For Approval" || $Mrslist->status=="PO For Approval"){
                    $row[] = '<button type="button" class="btn" style="background:#ff6161">'.$Mrslist->status.'</button>';
                }



                $session_data = $this->session->userdata('logged_in');
                $privileges = $session_data['privileges'];
                //add html for action
                $btns = '';

                /*for ($i=0; $i<sizeof($privileges); $i++) {
                    if ($privileges[$i]->privilege_name == "Mrs_print" && $Mrslist->status == "Approved") {
                        $btns .= '<a class="btn btn-xs btn-success" href="javascript:void()" title="Print" onclick="print_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-print"></i> </a> ';
                    }
                }
                $btns .= '<a class="btn btn-xs btn-success" href="javascript:void()" title="Canvass" onclick="award_supplier(' . "'" . $Mrslist->body_id . "'" . ')">Canvass</a> ';
                for ($i=0; $i<sizeof($privileges); $i++) {
                    if ($privileges[$i]->privilege_name == "Mrs_edit" ) {
                        $btns .= ' <a class="btn btn-xs btn-primary" href="javascript:void()" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-pencil"></i></a>';
                    }
                }

                for ($i=0; $i<sizeof($privileges); $i++) {
                    if ($privileges[$i]->privilege_name == "Mrs_delete") {
                        $btns .= ' <a class="btn btn-xs btn-danger" href="javascript:void()" title="Delete" onclick="delete_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-trash"></i> </a>';
                    }
                }*/

                $row[] = '';//$btns;
                $row[] = $Mrslist->project;//.' -'.$Mrslist->update_po_dt;
                //$get_section = $this->tblSection->get_by_id($Mrslist->section);
                $row[] = '';//($get_section!=null?$get_section->desc:$Mrslist->section);
                $row[] = '<a title="View Content" onclick="viewContent('. "'" .$Mrslist->id. "'" .')">View Content</a>';

                $count_supplier = $this->canvas_model->get_datatables_supplier_list($Mrslist->body_id);
                $mrs_status = '';
                /*if($Mrslist->status=="PENDING" ){
                    $mrs_status = '<h4> <span class="label label-default">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="CANVASSED" ){
                     $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="AWARDED" ) {
                     $mrs_status = '<h4> <span class="label label-info">'. strtoupper($Mrslist->status).'</span></h4>';
                // }else if($Mrslist->status=="PR For Approval" && count($count_supplier)>=3 ){
                }else if($Mrslist->status=="PR For Approval" ){
                     $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
                // }else if($Mrslist->status=="PR APPROVED" && count($count_supplier)>=3){
                }else if($Mrslist->status=="PR APPROVED" ){
                     $mrs_status = '<h4> <span class="label label-primary">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="APPROVED PR"){
                     $mrs_status = '<h4> <span class="label label-success">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="PR HOLD"){
                     $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="PR DISAPPROVED"){
                     $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="FINANCE APPROVED"){
                    //mrs_status = '<h4> <span class="label label-pending"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                    $mrs_status = '<h4> <span class="label label-warning"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="PENDING PO"){
                    $mrs_status = '<h4> <span class="label label-primary"><i class="fa fa-gavel" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="APPROVED PO"){
                    $mrs_status = '<h4> <span class="label label-success"><i class="fa fa-thumbs-o-up" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="CANCELLED"){
                    $mrs_status = '<h4> <span class="label label-default"><i class="fa fa-times" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }else if(count($count_supplier)<3){
                   $mrs_status = '<h4> <span class="label label-danger"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }*/

                $row[] = '';//$mrs_status;
                //$row[] = '<a title="View Content" onclick="viewSuppliers('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';
                $row[] =$Mrslist->description;// '<a title="View Content" target="_blank" onclick="award_supplier('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';

                /*$row[] = $Mrslist->prno;
                $row[] = $Mrslist->pono;*/
                $row[] = $Mrslist->itempr;
                $row[] = $Mrslist->itempo;
                $row[] = $Mrslist->category;
                $row[] = $Mrslist->mrscontrolno;

                 $view_supp  = $this->canvas_model->get_item_supplier($Mrslist->body_id);
                $get_supp = '';

                foreach ($view_supp as $Mrslist2)
                {
                    //$row = array();
                    //$row[] = $Mrslist->supplier_name;
                    //$row[] = $Mrslist->brand;
                    //$row[] = $Mrslist->price;
                    $supplier_status="<h6> <span class='label label-danger'>Drop</span></h6>";
                    if($Mrslist2->isAwarded==1)
                    {
                        $supplier_status = "<h6> <span class='label label-primary'>Awarded</span></h6>";
                    }
                    //$row[] = $supplier_status;
                    //$data[] = $row;
                    $get_supp .= $Mrslist2->supplier_name.'- ₱'.$Mrslist2->price.'-'.$supplier_status."\n";
                 }

                $row[] = $get_supp;

                $row[]  = '';//($Mrslist!=null?$Mrslist->s1amount:'');
                $row[]  = '';//($Mrslist->s2amount);
                $row[]  = '';//($Mrslist->s3amount);
                $row[]  = '';//($Mrslist->s4amount);
                $row[]  = '';//($Mrslist->s5amount);
                $row[]  = $get_det;
                $row[]  = $Mrslist->requested_qty;
                $row[]  = $Mrslist->uom;
                $row[]  = $Mrslist->update_po_dt;

                $emp2  = $this->tblUsers->get_by_id($Mrslist->created_by);
                $row[]  = ($emp2!=""?$emp2->firstname.' '.$emp2->lastname:'');
                $row[] = $Mrslist->served_qty;
                $row[] = $Mrslist->rr;
                $data[] = $row;
            }

            if($status=='OVERDUE'&&$Mrslist->date_needed<date("Y-m-d")&&$Mrslist->itempr==null)
            {
                $emp   = $this->emp->get_by_id($Mrslist->prepared_by);
                $get_det = $this->test->get_items_pending_detail($Mrslist->body_id);
                $row[] = $Mrslist->domain_code;
                $row[] = $Mrslist->id;

                $row[] = ($emp!=""?$emp->department_id:'');//$Mrslist->department_code;
                //$row[] = $Mrslist->mrscontrolno;
                //$row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsnumber.'</span></h4>';
                $row[] = '<a class="btn btn-xs btn-success" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')">'.$Mrslist->mrsnumber.'</a>';
                //$row[] = '<a title="View Content" target="_blank" onclick="edit_Mrs('. "'" .$Mrslist->id. "'" .')">'.$Mrslist->mrsnumber.'</a>';
                // '<button type="button" class="btn btn-success">'.$Mrslist->mrsnumber.'</button>';
                $row[] = $date_reuqested;
                //$row[] = $Mrslist->purpose;
                $row[] = ($emp!=""?$emp->firstname.' '.$emp->lastname:$Mrslist->prepared_by);

                if($Mrslist->status=="PENDING" ){
                    $row[] = '<button type="button" class="btn btn-warning">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="CANCELLED"){
                    $row[] = '<button type="button" class="btn bg-default">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="Approved Item"){
                    $row[] = '<button type="button" class="btn bg-teal">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="CANVASSED"){
                    $row[] = '<button type="button" class="btn btn-info">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="AWARDED"){
                    $row[] = '<button type="button" class="btn btn-success">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="Warehouse( Partial )"){
                    $row[] = '<button type="button" class="btn btn-success">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="Warehouse( Complete )"){
                    $row[] = '<button type="button" class="btn" style="background:#69ff96">'.$Mrslist->status.'</button>';
                }
                if($Mrslist->status=="PR For Approval" || $Mrslist->status=="PO For Approval"){
                    $row[] = '<button type="button" class="btn" style="background:#ff6161">'.$Mrslist->status.'</button>';
                }



                $session_data = $this->session->userdata('logged_in');
                $privileges = $session_data['privileges'];
                //add html for action
                $btns = '';

                /*for ($i=0; $i<sizeof($privileges); $i++) {
                    if ($privileges[$i]->privilege_name == "Mrs_print" && $Mrslist->status == "Approved") {
                        $btns .= '<a class="btn btn-xs btn-success" href="javascript:void()" title="Print" onclick="print_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-print"></i> </a> ';
                    }
                }
                $btns .= '<a class="btn btn-xs btn-success" href="javascript:void()" title="Canvass" onclick="award_supplier(' . "'" . $Mrslist->body_id . "'" . ')">Canvass</a> ';
                for ($i=0; $i<sizeof($privileges); $i++) {
                    if ($privileges[$i]->privilege_name == "Mrs_edit" ) {
                        $btns .= ' <a class="btn btn-xs btn-primary" href="javascript:void()" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-pencil"></i></a>';
                    }
                }

                for ($i=0; $i<sizeof($privileges); $i++) {
                    if ($privileges[$i]->privilege_name == "Mrs_delete") {
                        $btns .= ' <a class="btn btn-xs btn-danger" href="javascript:void()" title="Delete" onclick="delete_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-trash"></i> </a>';
                    }
                }*/

                $row[] = '';//$btns;
                $row[] = $Mrslist->project;
                //$get_section = $this->tblSection->get_by_id($Mrslist->section);
                $row[] = '';//($get_section!=null?$get_section->desc:$Mrslist->section);
                $row[] = '<a title="View Content" onclick="viewContent('. "'" .$Mrslist->id. "'" .')">View Content</a>';

                $count_supplier = $this->canvas_model->get_datatables_supplier_list($Mrslist->body_id);
                $mrs_status = '';
                /*if($Mrslist->status=="PENDING" ){
                    $mrs_status = '<h4> <span class="label label-default">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="CANVASSED" ){
                     $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="AWARDED" ) {
                     $mrs_status = '<h4> <span class="label label-info">'. strtoupper($Mrslist->status).'</span></h4>';
                // }else if($Mrslist->status=="PR For Approval" && count($count_supplier)>=3 ){
                }else if($Mrslist->status=="PR For Approval" ){
                     $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
                // }else if($Mrslist->status=="PR APPROVED" && count($count_supplier)>=3){
                }else if($Mrslist->status=="PR APPROVED" ){
                     $mrs_status = '<h4> <span class="label label-primary">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="APPROVED PR"){
                     $mrs_status = '<h4> <span class="label label-success">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="PR HOLD"){
                     $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="PR DISAPPROVED"){
                     $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="FINANCE APPROVED"){
                    //mrs_status = '<h4> <span class="label label-pending"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                    $mrs_status = '<h4> <span class="label label-warning"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="PENDING PO"){
                    $mrs_status = '<h4> <span class="label label-primary"><i class="fa fa-gavel" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="APPROVED PO"){
                    $mrs_status = '<h4> <span class="label label-success"><i class="fa fa-thumbs-o-up" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }else if($Mrslist->status=="CANCELLED"){
                    $mrs_status = '<h4> <span class="label label-default"><i class="fa fa-times" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }else if(count($count_supplier)<3){
                   $mrs_status = '<h4> <span class="label label-danger"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                }*/

                $row[] = '';//$mrs_status;
                //$row[] = '<a title="View Content" onclick="viewSuppliers('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';
                $row[] = '<a title="View Content" target="_blank" onclick="award_supplier('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';

                /*$row[] = $Mrslist->prno;
                $row[] = $Mrslist->pono;*/
                $row[] = $Mrslist->itempr;
                $row[] = $Mrslist->itempo;
                $row[] = $Mrslist->category;
                $row[] = $Mrslist->mrscontrolno;

                 $view_supp  = $this->canvas_model->get_item_supplier($Mrslist->body_id);
                $get_supp = '';

                foreach ($view_supp as $Mrslist2)
                {
                    //$row = array();
                    //$row[] = $Mrslist->supplier_name;
                    //$row[] = $Mrslist->brand;
                    //$row[] = $Mrslist->price;
                    $supplier_status="<h6> <span class='label label-danger'>Drop</span></h6>";
                    if($Mrslist2->isAwarded==1)
                    {
                        $supplier_status = "<h6> <span class='label label-primary'>Awarded</span></h6>";
                    }
                    //$row[] = $supplier_status;
                    //$data[] = $row;
                    $get_supp .= $Mrslist2->supplier_name.'- ₱'.$Mrslist2->price.'-'.$supplier_status."\n";
                 }

                $row[] = $get_supp;

                $row[]  = '';//($Mrslist!=null?$Mrslist->s1amount:'');
                $row[]  = '';//($Mrslist->s2amount);
                $row[]  = '';//($Mrslist->s3amount);
                $row[]  = '';//($Mrslist->s4amount);
                $row[]  = '';//($Mrslist->s5amount);
                $row[]  = $get_det;
                $row[]  = $Mrslist->requested_qty;
                $row[]  = $Mrslist->uom;
                $row[]  = $Mrslist->update_po_dt;

                $emp2  = $this->tblUsers->get_by_id($Mrslist->created_by);
                $row[]  = ($emp2!=""?$emp2->firstname.' '.$emp2->lastname:'');
                $row[] = $Mrslist->served_qty;
                $row[] = $Mrslist->rr;
                $data[] = $row;
            }

            //$data[] = $row2;
        }


        $output = array(
            "data" => $data,
            "list " => $list
        );
        //output to json format
        echo json_encode($output);
    }

    public function ajax_list_canvassed_items()
    {
        $list = '';
        $data = array();
        $session_data = $this->session->userdata('logged_in');
        $privileges = $session_data['privileges'];
        $list = $this->test->get_items_canvassed();
        foreach ($list as $Mrslist) {
            $status;
            date_default_timezone_set('Asia/Singapore');
            $date=date_create($Mrslist->date_requested);
            $date_reuqested = date_format($date,"m/d/Y");
            $row   = array();
            $emp   = $this->emp->get_by_id($Mrslist->prepared_by);
            $row[] = $Mrslist->domain_code;
            $row[] = $Mrslist->id;

            $row[] = ($emp!=""?$emp->department_id:'');//$Mrslist->department_code;
            //$row[] = $Mrslist->mrscontrolno;
            $row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsnumber.'</span></h4>';// '<button type="button" class="btn btn-success">'.$Mrslist->mrsnumber.'</button>';
            $row[] = $date_reuqested;
            //$row[] = $Mrslist->purpose;
            $row[] = ($emp!=""?$emp->firstname.' '.$emp->lastname:$Mrslist->prepared_by);
            $row[] = '<button type="button" class="btn btn-warning">'.$Mrslist->status.'</button>';

            $session_data = $this->session->userdata('logged_in');
            $privileges = $session_data['privileges'];
            //add html for action
            $btns = '';

            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Mrs_print" && $Mrslist->status == "Approved") {
                    $btns .= '<a class="btn btn-xs btn-success" href="javascript:void()" title="Print" onclick="print_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-print"></i> </a> ';
                }
            }

            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Mrs_edit" ) {
                    $btns .= ' <a class="btn btn-xs btn-primary" href="javascript:void()" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-pencil"></i></a>';
                }
            }

            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Mrs_delete") {
                    $btns .= ' <a class="btn btn-xs btn-danger" href="javascript:void()" title="Delete" onclick="delete_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-trash"></i> </a>';
                }
            }

            $row[] = $btns;
            $row[] = $Mrslist->project;
            $get_section = $this->tblSection->get_by_id($Mrslist->section);
            $row[] = ($get_section!=null?$get_section->desc:$Mrslist->section);
            $row[] = '<a title="View Content" onclick="viewContent('. "'" .$Mrslist->id. "'" .')">View Content</a>';

            $count_supplier = $this->canvas_model->get_datatables_supplier_list($Mrslist->body_id);
            $mrs_status = '';
            if($Mrslist->status=="PENDING" ){
                $mrs_status = '<h4> <span class="label label-default">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="CANVASSED" ){
                 $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="AWARDED" ) {
                 $mrs_status = '<h4> <span class="label label-info">'. strtoupper($Mrslist->status).'</span></h4>';
            // }else if($Mrslist->status=="PR For Approval" && count($count_supplier)>=3 ){
            }else if($Mrslist->status=="PR For Approval" || $Mrslist->status=="PO For Approval"){
                 $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
            // }else if($Mrslist->status=="PR APPROVED" && count($count_supplier)>=3){
            }else if($Mrslist->status=="PR APPROVED" || $Mrslist->status=="PO APPROVED"){
                 $mrs_status = '<h4> <span class="label label-primary">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="APPROVED PR" || $Mrslist->status=="PO APPROVED"){
                 $mrs_status = '<h4> <span class="label label-success">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="PR HOLD" || $Mrslist->status=="PO HOLD"){
                 $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="PR DISAPPROVED"){
                 $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="FINANCE APPROVED"){
                //mrs_status = '<h4> <span class="label label-pending"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                $mrs_status = '<h4> <span class="label label-warning"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="PENDING PO"){
                $mrs_status = '<h4> <span class="label label-primary"><i class="fa fa-gavel" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="APPROVED PO"){
                $mrs_status = '<h4> <span class="label label-success"><i class="fa fa-thumbs-o-up" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="CANCELLED"){
                $mrs_status = '<h4> <span class="label label-default"><i class="fa fa-times" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if(count($count_supplier)<3){
                $mrs_status = '<h4> <span class="label label-danger"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }

            $row[] = $mrs_status;
            $row[] = '<a title="View Content" onclick="viewSuppliers('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';

            /*$row[] = $Mrslist->prno;
            $row[] = $Mrslist->pono;*/
            $row[] = $Mrslist->itempr;
            $row[] = $Mrslist->itempo;
            $row[] = $Mrslist->category;
            $row[] = $Mrslist->mrscontrolno;

             $view_supp  = $this->canvas_model->get_item_supplier($Mrslist->body_id);
            $get_supp = '';

            foreach ($view_supp as $Mrslist)
            {
                //$row = array();
                //$row[] = $Mrslist->supplier_name;
                //$row[] = $Mrslist->brand;
                //$row[] = $Mrslist->price;
                $supplier_status="<h6> <span class='label label-danger'>Drop</span></h6>";
                if($Mrslist->isAwarded==1){
                    $supplier_status = "<h6> <span class='label label-primary'>Awarded</span></h6>";
                }
                //$row[] = $supplier_status;
                //$data[] = $row;

                $get_supp .= $Mrslist->supplier_name.'- ₱'.$Mrslist->price.'-'.$supplier_status."\n";
             }

             $row[] = $get_supp;


            $data[] = $row;
        }


        $output = array(
            "data" => $data,
            "list " => $list
        );
        //output to json format
        echo json_encode($output);
    }

    public function ajax_list_awarded_items()
    {
        $list = '';
        $data = array();
        $session_data = $this->session->userdata('logged_in');
        $privileges = $session_data['privileges'];
        $list = $this->test->get_items_awarded();
        foreach ($list as $Mrslist) {
            $status;
            date_default_timezone_set('Asia/Singapore');
            $date=date_create($Mrslist->date_requested);
            $date_reuqested = date_format($date,"m/d/Y");
            $row   = array();
            $emp   = $this->emp->get_by_id($Mrslist->prepared_by);
            $row[] = $Mrslist->domain_code;
            $row[] = $Mrslist->id;

            $row[] = ($emp!=""?$emp->department_id:'');//$Mrslist->department_code;
            //$row[] = $Mrslist->mrscontrolno;
            $row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsnumber.'</span></h4>';// '<button type="button" class="btn btn-success">'.$Mrslist->mrsnumber.'</button>';
            $row[] = $date_reuqested;
            //$row[] = $Mrslist->purpose;
            $row[] = ($emp!=""?$emp->firstname.' '.$emp->lastname:$Mrslist->prepared_by);
            $row[] = '<button type="button" class="btn btn-warning">'.$Mrslist->status.'</button>';

            $session_data = $this->session->userdata('logged_in');
            $privileges = $session_data['privileges'];
            //add html for action
            $btns = '';

            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Mrs_print" && $Mrslist->status == "Approved") {
                    $btns .= '<a class="btn btn-xs btn-success" href="javascript:void()" title="Print" onclick="print_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-print"></i> </a> ';
                }
            }

            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Mrs_edit" ) {
                    $btns .= ' <a class="btn btn-xs btn-primary" href="javascript:void()" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-pencil"></i></a>';
                }
            }

            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Mrs_delete") {
                    $btns .= ' <a class="btn btn-xs btn-danger" href="javascript:void()" title="Delete" onclick="delete_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-trash"></i> </a>';
                }
            }

            $row[] = $btns;
            $row[] = $Mrslist->project;
            $get_section = $this->tblSection->get_by_id($Mrslist->section);
            $row[] = ($get_section!=null?$get_section->desc:$Mrslist->section);
            $row[] = '<a title="View Content" onclick="viewContent('. "'" .$Mrslist->id. "'" .')">View Content</a>';

            $count_supplier = $this->canvas_model->get_datatables_supplier_list($Mrslist->body_id);
            $mrs_status = '';
            if($Mrslist->status=="PENDING" ){
                $mrs_status = '<h4> <span class="label label-default">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="CANVASSED" ){
                 $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="AWARDED" ) {
                 $mrs_status = '<h4> <span class="label label-info">'. strtoupper($Mrslist->status).'</span></h4>';
            // }else if($Mrslist->status=="PR For Approval" && count($count_supplier)>=3 ){
            }else if($Mrslist->status=="PR For Approval" || $Mrslist->status=="PO For Approval"){
                 $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
            // }else if($Mrslist->status=="PR APPROVED" && count($count_supplier)>=3){
            }else if($Mrslist->status=="PR APPROVED" || $Mrslist->status=="PO APPROVED"){
                 $mrs_status = '<h4> <span class="label label-primary">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="APPROVED PR"){
                 $mrs_status = '<h4> <span class="label label-success">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="PR HOLD"){
                 $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="PR DISAPPROVED"){
                 $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="FINANCE APPROVED"){
                //mrs_status = '<h4> <span class="label label-pending"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                $mrs_status = '<h4> <span class="label label-warning"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="PENDING PO"){
                $mrs_status = '<h4> <span class="label label-primary"><i class="fa fa-gavel" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="APPROVED PO"){
                $mrs_status = '<h4> <span class="label label-success"><i class="fa fa-thumbs-o-up" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="CANCELLED"){
                $mrs_status = '<h4> <span class="label label-default"><i class="fa fa-times" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if(count($count_supplier)<3){
                $mrs_status = '<h4> <span class="label label-danger"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }

            $row[] = $mrs_status;
            $row[] = '<a title="View Content" onclick="viewSuppliers('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';

            /*$row[] = $Mrslist->prno;
            $row[] = $Mrslist->pono;*/
            $row[] = $Mrslist->itempr;
            $row[] = $Mrslist->itempo;
            $row[] = $Mrslist->category;
            $row[] = $Mrslist->mrscontrolno;

             $view_supp  = $this->canvas_model->get_item_supplier($Mrslist->body_id);
            $get_supp = '';

            foreach ($view_supp as $Mrslist)
            {
                //$row = array();
                //$row[] = $Mrslist->supplier_name;
                //$row[] = $Mrslist->brand;
                //$row[] = $Mrslist->price;
                $supplier_status="<h6> <span class='label label-danger'>Drop</span></h6>";
                if($Mrslist->isAwarded==1){
                    $supplier_status = "<h6> <span class='label label-primary'>Awarded</span></h6>";
                }
                //$row[] = $supplier_status;
                //$data[] = $row;

                $get_supp .= $Mrslist->supplier_name.'- ₱'.$Mrslist->price.'-'.$supplier_status."\n";
             }

             $row[] = $get_supp;


            $data[] = $row;
        }


        $output = array(
            "data" => $data,
            "list " => $list
        );
        //output to json format
        echo json_encode($output);
    }

    public function ajax_list_pending_pr()
    {
        $list = '';
        $data = array();
        $session_data = $this->session->userdata('logged_in');
        $privileges = $session_data['privileges'];
        $list = $this->test->get_pending_pr();
        foreach ($list as $Mrslist) {
            $status;
            date_default_timezone_set('Asia/Singapore');
            $date=date_create($Mrslist->date_requested);
            $date_reuqested = date_format($date,"m/d/Y");
            $row   = array();
            $emp   = $this->emp->get_by_id($Mrslist->prepared_by);
            $row[] = $Mrslist->domain_code;
            $row[] = $Mrslist->id;

            $row[] = ($emp!=""?$emp->department_id:'');//$Mrslist->department_code;
            //$row[] = $Mrslist->mrscontrolno;
            $row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsnumber.'</span></h4>';// '<button type="button" class="btn btn-success">'.$Mrslist->mrsnumber.'</button>';
            $row[] = $date_reuqested;
            //$row[] = $Mrslist->purpose;
            $row[] = ($emp!=""?$emp->firstname.' '.$emp->lastname:$Mrslist->prepared_by);
            $row[] = '<button type="button" class="btn btn-warning">'.$Mrslist->status.'</button>';

            $session_data = $this->session->userdata('logged_in');
            $privileges = $session_data['privileges'];
            //add html for action
            $btns = '';

            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Mrs_print" && $Mrslist->status == "Approved") {
                    $btns .= '<a class="btn btn-xs btn-success" href="javascript:void()" title="Print" onclick="print_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-print"></i> </a> ';
                }
            }

            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Mrs_edit" ) {
                    $btns .= ' <a class="btn btn-xs btn-primary" href="javascript:void()" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-pencil"></i></a>';
                }
            }

            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Mrs_delete") {
                    $btns .= ' <a class="btn btn-xs btn-danger" href="javascript:void()" title="Delete" onclick="delete_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-trash"></i> </a>';
                }
            }

            $row[] = $btns;
            $row[] = $Mrslist->project;
            $get_section = $this->tblSection->get_by_id($Mrslist->section);
            $row[] = ($get_section!=null?$get_section->desc:$Mrslist->section);
            $row[] = '<a title="View Content" onclick="viewContent('. "'" .$Mrslist->id. "'" .')">View Content</a>';

            $count_supplier = $this->canvas_model->get_datatables_supplier_list($Mrslist->body_id);
            $mrs_status = '';
            if($Mrslist->status=="PENDING" ){
                $mrs_status = '<h4> <span class="label label-default">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="CANVASSED" ){
                 $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="AWARDED" ) {
                 $mrs_status = '<h4> <span class="label label-info">'. strtoupper($Mrslist->status).'</span></h4>';
            // }else if($Mrslist->status=="PR For Approval" && count($count_supplier)>=3 ){
            }else if($Mrslist->status=="PR For Approval" || $Mrslist->status=="PO For Approval"){
                 $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
            // }else if($Mrslist->status=="PR APPROVED" && count($count_supplier)>=3){
            }else if($Mrslist->status=="PR APPROVED" || $Mrslist->status=="PO APPROVED"){
                 $mrs_status = '<h4> <span class="label label-primary">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="APPROVED PR"){
                 $mrs_status = '<h4> <span class="label label-success">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="PR HOLD"){
                 $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="PR DISAPPROVED"){
                 $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="FINANCE APPROVED"){
                //mrs_status = '<h4> <span class="label label-pending"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                $mrs_status = '<h4> <span class="label label-warning"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="PENDING PO"){
                $mrs_status = '<h4> <span class="label label-primary"><i class="fa fa-gavel" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="APPROVED PO"){
                $mrs_status = '<h4> <span class="label label-success"><i class="fa fa-thumbs-o-up" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="CANCELLED"){
                $mrs_status = '<h4> <span class="label label-default"><i class="fa fa-times" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if(count($count_supplier)<3){
              $mrs_status = '<h4> <span class="label label-danger"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }

            $row[] = $mrs_status;
            $row[] = '<a title="View Content" onclick="viewSuppliers('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';

            /*$row[] = $Mrslist->prno;
            $row[] = $Mrslist->pono;*/
            $row[] = $Mrslist->itempr;
            $row[] = $Mrslist->itempo;
            $row[] = $Mrslist->category;
            $row[] = $Mrslist->mrscontrolno;

             $view_supp  = $this->canvas_model->get_item_supplier($Mrslist->body_id);
            $get_supp = '';

            foreach ($view_supp as $Mrslist)
            {
                //$row = array();
                //$row[] = $Mrslist->supplier_name;
                //$row[] = $Mrslist->brand;
                //$row[] = $Mrslist->price;
                $supplier_status="<h6> <span class='label label-danger'>Drop</span></h6>";
                if($Mrslist->isAwarded==1){
                    $supplier_status = "<h6> <span class='label label-primary'>Awarded</span></h6>";
                }
                //$row[] = $supplier_status;
                //$data[] = $row;

                $get_supp .= $Mrslist->supplier_name.'- ₱'.$Mrslist->price.'-'.$supplier_status."\n";
             }

             $row[] = $get_supp;


            $data[] = $row;
        }


        $output = array(
            "data" => $data,
            "list " => $list
        );
        //output to json format
        echo json_encode($output);
    }

    public function ajax_list_hold_pr()
    {
        $list = '';
        $data = array();
        $session_data = $this->session->userdata('logged_in');
        $privileges = $session_data['privileges'];
        $list = $this->test->get_hold_pr();
        foreach ($list as $Mrslist) {
            $status;
            date_default_timezone_set('Asia/Singapore');
            $date=date_create($Mrslist->date_requested);
            $date_reuqested = date_format($date,"m/d/Y");
            $row   = array();
            $emp   = $this->emp->get_by_id($Mrslist->prepared_by);
            $row[] = $Mrslist->domain_code;
            $row[] = $Mrslist->id;

            $row[] = ($emp!=""?$emp->department_id:'');//$Mrslist->department_code;
            //$row[] = $Mrslist->mrscontrolno;
            $row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsnumber.'</span></h4>';// '<button type="button" class="btn btn-success">'.$Mrslist->mrsnumber.'</button>';
            $row[] = $date_reuqested;
            //$row[] = $Mrslist->purpose;
            $row[] = ($emp!=""?$emp->firstname.' '.$emp->lastname:$Mrslist->prepared_by);
            $row[] = '<button type="button" class="btn btn-warning">'.$Mrslist->status.'</button>';

            $session_data = $this->session->userdata('logged_in');
            $privileges = $session_data['privileges'];
            //add html for action
            $btns = '';

            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Mrs_print" && $Mrslist->status == "Approved") {
                    $btns .= '<a class="btn btn-xs btn-success" href="javascript:void()" title="Print" onclick="print_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-print"></i> </a> ';
                }
            }

            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Mrs_edit" ) {
                    $btns .= ' <a class="btn btn-xs btn-primary" href="javascript:void()" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-pencil"></i></a>';
                }
            }

            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Mrs_delete") {
                    $btns .= ' <a class="btn btn-xs btn-danger" href="javascript:void()" title="Delete" onclick="delete_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-trash"></i> </a>';
                }
            }

            $row[] = $btns;
            $row[] = $Mrslist->project;
            $get_section = $this->tblSection->get_by_id($Mrslist->section);
            $row[] = ($get_section!=null?$get_section->desc:$Mrslist->section);
            $row[] = '<a title="View Content" onclick="viewContent('. "'" .$Mrslist->id. "'" .')">View Content</a>';

            $count_supplier = $this->canvas_model->get_datatables_supplier_list($Mrslist->body_id);
            $mrs_status = '';
            if($Mrslist->status=="PENDING" ){
                $mrs_status = '<h4> <span class="label label-default">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="CANVASSED" ){
                 $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="AWARDED" ) {
                 $mrs_status = '<h4> <span class="label label-info">'. strtoupper($Mrslist->status).'</span></h4>';
            // }else if($Mrslist->status=="PR For Approval" && count($count_supplier)>=3 ){
            }else if($Mrslist->status=="PR For Approval" || $Mrslist->status=="PO For Approval"){
                 $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
            // }else if($Mrslist->status=="PR APPROVED" && count($count_supplier)>=3){
            }else if($Mrslist->status=="PR APPROVED" || $Mrslist->status=="PO APPROVED"){
                 $mrs_status = '<h4> <span class="label label-primary">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="APPROVED PR"){
                 $mrs_status = '<h4> <span class="label label-success">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="PR HOLD"){
                 $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="PR DISAPPROVED"){
                 $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="FINANCE APPROVED"){
                //mrs_status = '<h4> <span class="label label-pending"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                $mrs_status = '<h4> <span class="label label-warning"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="PENDING PO"){
                $mrs_status = '<h4> <span class="label label-primary"><i class="fa fa-gavel" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="APPROVED PO"){
                $mrs_status = '<h4> <span class="label label-success"><i class="fa fa-thumbs-o-up" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="CANCELLED"){
                $mrs_status = '<h4> <span class="label label-default"><i class="fa fa-times" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if(count($count_supplier)<3){
               $mrs_status = '<h4> <span class="label label-danger"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }

            $row[] = $mrs_status;
            $row[] = '<a title="View Content" onclick="viewSuppliers('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';

            /*$row[] = $Mrslist->prno;
            $row[] = $Mrslist->pono;*/
            $row[] = $Mrslist->itempr;
            $row[] = $Mrslist->itempo;
            $row[] = $Mrslist->category;
            $row[] = $Mrslist->mrscontrolno;
             $view_supp  = $this->canvas_model->get_item_supplier($Mrslist->body_id);
            $get_supp = '';

            foreach ($view_supp as $Mrslist)
            {
                //$row = array();
                //$row[] = $Mrslist->supplier_name;
                //$row[] = $Mrslist->brand;
                //$row[] = $Mrslist->price;
                $supplier_status="<h6> <span class='label label-danger'>Drop</span></h6>";
                if($Mrslist->isAwarded==1){
                    $supplier_status = "<h6> <span class='label label-primary'>Awarded</span></h6>";
                }
                //$row[] = $supplier_status;
                //$data[] = $row;

                $get_supp .= $Mrslist->supplier_name.'- ₱'.$Mrslist->price.'-'.$supplier_status."\n";
             }

             $row[] = $get_supp;


            $data[] = $row;
        }


        $output = array(
            "data" => $data,
            "list " => $list
        );
        //output to json format
        echo json_encode($output);
    }

    public function ajax_list_received_items()
    {
        $list = '';
        $data = array();
        $session_data = $this->session->userdata('logged_in');
        $privileges = $session_data['privileges'];
        $list = $this->test->get_items_received();
        foreach ($list as $Mrslist) {
            $status;
            date_default_timezone_set('Asia/Singapore');
            $date=date_create($Mrslist->date_requested);
            $date_reuqested = date_format($date,"m/d/Y");
            $row   = array();
            $emp   = $this->emp->get_by_id($Mrslist->prepared_by);
            $row[] = $Mrslist->domain_code;
            $row[] = $Mrslist->id;

            $row[] = ($emp!=""?$emp->department_id:'');//$Mrslist->department_code;
            //$row[] = $Mrslist->mrscontrolno;
            $row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsnumber.'</span></h4>';// '<button type="button" class="btn btn-success">'.$Mrslist->mrsnumber.'</button>';
            $row[] = $date_reuqested;
            //$row[] = $Mrslist->purpose;
            $row[] = ($emp!=""?$emp->firstname.' '.$emp->lastname:$Mrslist->prepared_by);
            $row[] = '<button type="button" class="btn btn-warning">'.$Mrslist->status.'</button>';

            $session_data = $this->session->userdata('logged_in');
            $privileges = $session_data['privileges'];
            //add html for action
            $btns = '';

            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Mrs_print" && $Mrslist->status == "Approved") {
                    $btns .= '<a class="btn btn-xs btn-success" href="javascript:void()" title="Print" onclick="print_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-print"></i> </a> ';
                }
            }

            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Mrs_edit" ) {
                    $btns .= ' <a class="btn btn-xs btn-primary" href="javascript:void()" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-pencil"></i></a>';
                }
            }

            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Mrs_delete") {
                    $btns .= ' <a class="btn btn-xs btn-danger" href="javascript:void()" title="Delete" onclick="delete_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-trash"></i> </a>';
                }
            }

            $row[] = $btns;
            $row[] = $Mrslist->project;
            $get_section = $this->tblSection->get_by_id($Mrslist->section);
            $row[] = ($get_section!=null?$get_section->desc:$Mrslist->section);
            $row[] = '<a title="View Content" onclick="viewContent('. "'" .$Mrslist->id. "'" .')">View Content</a>';

            $count_supplier = $this->canvas_model->get_datatables_supplier_list($Mrslist->body_id);
            $mrs_status = '';
            if($Mrslist->status=="PENDING" ){
                $mrs_status = '<h4> <span class="label label-default">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="CANVASSED" ){
                 $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="AWARDED" ) {
                 $mrs_status = '<h4> <span class="label label-info">'. strtoupper($Mrslist->status).'</span></h4>';
            // }else if($Mrslist->status=="PR For Approval" && count($count_supplier)>=3 ){
            }else if($Mrslist->status=="PR For Approval" || $Mrslist->status=="PO For Approval"){
                 $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
            // }else if($Mrslist->status=="PR APPROVED" && count($count_supplier)>=3){
            }else if($Mrslist->status=="PR APPROVED" || $Mrslist->status=="PO APPROVED"){
                 $mrs_status = '<h4> <span class="label label-primary">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="APPROVED PR"){
                 $mrs_status = '<h4> <span class="label label-success">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="PR HOLD"){
                 $mrs_status = '<h4> <span class="label label-warning">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="PR DISAPPROVED"){
                 $mrs_status = '<h4> <span class="label label-danger">'. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="FINANCE APPROVED"){
                //mrs_status = '<h4> <span class="label label-pending"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
                $mrs_status = '<h4> <span class="label label-warning"><i class="fa fa-star" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="PENDING PO"){
                $mrs_status = '<h4> <span class="label label-primary"><i class="fa fa-gavel" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="APPROVED PO"){
                $mrs_status = '<h4> <span class="label label-success"><i class="fa fa-thumbs-o-up" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="CANCELLED"){
                $mrs_status = '<h4> <span class="label label-default"><i class="fa fa-times" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if(count($count_supplier)<3){
                 $mrs_status = '<h4> <span class="label label-danger"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> '. strtoupper($Mrslist->status).'</span></h4>';
            }else if($Mrslist->status=="Receive"){
                $mrs_status = '<h4> <span class="label label-success">'. strtoupper($Mrslist->status).'</span></h4>';
            }

            $row[] = $mrs_status;
            $row[] = '<a title="View Content" onclick="viewSuppliers('. "'" .$Mrslist->body_id. "'" .')">'.$Mrslist->description.'</a>';

            /*$row[] = $Mrslist->prno;
            $row[] = $Mrslist->pono;*/
            $row[] = $Mrslist->itempr;
            $row[] = $Mrslist->itempo;
            $row[] = $Mrslist->category;
            $row[] = $Mrslist->mrscontrolno;

             $view_supp  = $this->canvas_model->get_item_supplier($Mrslist->body_id);
            $get_supp = '';

            foreach ($view_supp as $Mrslist)
            {
                //$row = array();
                //$row[] = $Mrslist->supplier_name;
                //$row[] = $Mrslist->brand;
                //$row[] = $Mrslist->price;
                $supplier_status="<h6> <span class='label label-danger'>Drop</span></h6>";
                if($Mrslist->isAwarded==1){
                    $supplier_status = "<h6> <span class='label label-primary'>Awarded</span></h6>";
                }
                //$row[] = $supplier_status;
                //$data[] = $row;

                $get_supp .= $Mrslist->supplier_name.'- ₱'.$Mrslist->price.'-'.$supplier_status."\n";
             }

             $row[] = $get_supp;


            $data[] = $row;
        }


        $output = array(
            "data" => $data,
            "list " => $list
        );
        //output to json format
        echo json_encode($output);
    }

    public function join_mrs_detail_canvas()
    {
        $list = $this->test->get_datatables();
        $session_data = $this->session->userdata('logged_in');
        $privileges = $session_data['privileges'];



        $data = array();

        foreach ($list as $Mrslist) {
            $status;
            //1 - check 2 - approv 3 - cancel 0 - pending
            if ($Mrslist->status == 1) {
                $status = "Canvassed";
            } elseif ($Mrslist->status == 2) {
                $status = "Pending";
            } elseif ($Mrslist->status == 3) {
                $status = "Awarded";
            } else {
                $status = "Pending";
            }

            date_default_timezone_set('Asia/Singapore');
            $date=date_create($Mrslist->date_requested);
            $date_reuqested = date_format($date,"m/d/Y");

            $tempSection = $Mrslist->section;
            if(is_numeric($Mrslist->section) && intval($Mrslist->section) > 0){
                $qSection = $this->db->get_where("section", array("id"=>$Mrslist->section));
                if($qSection->num_rows() == 1){
                    $tempSection = $qSection->row()->desc;
                }else{
                    $tempSection = "";
                }
            }

            $row   = array();
            $emp   = $this->emp->get_by_id($Mrslist->prepared_by);
            $row[] = $Mrslist->mrsnumber;
            $row[] = $Mrslist->mrscontrolno;
            $row[] = $date_reuqested;
            $row[] = $Mrslist->project;
            $row[] = $tempSection;
            $row[] = $Mrslist->purpose;
            $row[] = $Mrslist->status;
            //$row[] = $Mrslist->domain_code;
            //$row[] = $Mrslist->id;
            //$row[] = $Mrslist->department_code;
            //$row[] = 'error emp name';//$emp->employee_name;
            //$row[] = $status;
            //add html for action
            $btns = '';

            /*for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Mrs_print") {
                    $btns .= '<a class="btn btn-sm btn-success" href="javascript:void()" title="Print" onclick="print_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-print"></i> </a>';
                }
            }*/

            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Mrs_edit") {
                    $btns .= '<a class="btn btn-sm btn-primary" href="javascript:void()" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-pencil"></i></a>';
                }
            }

            /*for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Mrs_delete") {
                    $btns .= '<a class="btn btn-sm btn-danger" href="javascript:void()" title="Delete" onclick="delete_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-trash"></i> </a>';
                }
            }*/

            $row[] = $btns;
            /*** $row[] = $Mrslist->project;
            $row[] = $Mrslist->section; ***/

            $data[] = $row;
        }


        $output = array(
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    public function print_a_document($id)
    {
        $data['main_content'] = $id;
        $list = $this->MRS->get_by_id($id);
        $data = array();

        foreach ($list as $Mrslist) {
          $row   = array();
            $data[] = $row;
        }

        $output = array(
            "data" => $data
        );

        $this->load->view('view_print_mrs', $data);
    }

    public function mrsList()
    {

        $list = $this->Mrs->join_head_detail_mrs();
        $data = array();
        $no   = $_POST['start'];
        foreach ($list as $Mrslist) {
            $no++;
            $status;

            $row   = array();
            $row[] = $Mrslist->mrsnumber;

            $row[] = $Mrslist->id;
            $row[] = $Mrslist->date_approved;
            $row[] = $Mrslist->itemcode;
            $row[] = $Mrslist->requested_qty;

            $row[] = '<input type="checkbox" name="mrsListing[]" value="' . $Mrslist->id . '">';

            $data[] = $row;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Mrs->count_all(),
            "recordsFiltered" => $this->Mrs->count_filtered(),
            "data" => $data
        );
        //output to json format
        echo json_encode($output);
    }

    public function ajax_edit($id)
    {
        $data = $this->test->get_by_id($id);
        echo json_encode($data);
    }
    public function ajax_edit2($id)
    {
        $data = $this->test->get_by_id_print($id);
        $get_sec = $this->tblSection->get_by_id($data->section);
        echo json_encode(array(
            "data" => $data,
            "section" => $get_sec
        ));
    }

    public function ajax_add()
    {
        $data = array(
            'domain_code' => $this->input->post('domain_code'),
            'department_code' => $this->input->post('department_code'),
            'mrscontrolno' => $this->input->post('mrscontrolno'),
            'mrsnumber' => $this->input->post('mrsnumber'),
            'purpose' => $this->input->post('purpose'),
            'prepared_by' => $this->input->post('prepared_by')
        );

        $insert = $this->Mrs->save($data);
        echo json_encode(array(
            "status" => TRUE
        ));
    }

    public function ajax_update()
    {
        $data = array(
            'domain_code' => $this->input->post('domain_code'),
            'department_code' => $this->input->post('department_code'),
            'mrscontrolno' => $this->input->post('mrscontrolno'),
            'mrsnumber' => $this->input->post('mrsnumber'),
            'prepared_by' => $this->input->post('prepared_by')
        );

        $this->Mrs->update(array(
            'id' => $this->input->post('id')
        ), $data);
        echo json_encode(array(
            "status" => TRUE
        ));
    }

    public function ajax_delete($id)
    {
        $data = array(
            'deleted_reason' => $this->input->post('reason'),
            'deleted_dt' => date("Y-m-d"),
            'deleted_by' =>$session_data['id'],
            'status' => 'DELETED',
        );

        $this->Mrs->update(array(
            'id' => $this->input->post('id')
        ), $data);

        $items = $this->mrsdetails->get_datatables_list_mrshead($id);

        foreach ($items as $key ) {
          $data2 = array(
            'itemStatus' => 'DELETED'
            );

             $this->mrsdetails->update(array(
                'mrshead_id' => $id
            ), $data2);
        }

        echo json_encode(array(
            "status" => TRUE
        ));

        /*$this->test->delete_by_id($id);
        echo json_encode(array(
            "status" => TRUE
        ));*/
    }

    public function ajax_count_new_request()
    {
        $pending = $this->Mrs->NewRequest();

        echo json_encode($pending);
    }

    public function ajax_count_Approved()
    {
        $pending = $this->Mrs->Approved();

        echo json_encode($pending);
    }

    public function ajax_count_Urgent()
    {
        $pending = $this->Mrs->Urgent();

        echo json_encode($pending);
    }

    public function ajax_count_Cancelled()
    {
        $pending = $this->Mrs->Cancelled();

        echo json_encode($pending);
    }

    public function get_items($last_id)
    {
        $list  = $this->mrsdetails->get_by_id_2($last_id);
        $data  = array();

        $session_data = $this->session->userdata('logged_in');
        $privileges = $session_data['privileges'];

        $mrsno = 0;
            foreach ($list as $Mrslist) {
            $row = array();
            $st = array();
            $supplier_ar = array();
            $status = $this->canvas_model->get_item_supplier($Mrslist->id);
            $getStat=null;
            $dt = array();
            $supplierStatus;

                foreach ($status as $stats) {
                    $getStat = $stats->isAwarded;
                    $st[] = $stats->isAwarded;
                    $dt[] = $st;
                }


            //ITEM DETAIL IS ALREADY GETTING INFO IN ASSET DB
            // $uom      = $this->uom->get_by_id($Mrslist->uom);
            $row[]    = $Mrslist->requested_qty;//qty
            //$row[]    = $Mrslist->id;


            $row[]    = $Mrslist->uom;//$itemname->uom;
            $row[]    = $Mrslist->brand;//"assetcode";//$itemname->assetacode;//itemcode
            $row[]    = $Mrslist->description;//"description";//$itemname->assetname;//description
            $row[]    = $Mrslist->specs;//$itemname->specs;//specification


             if(in_array(true,$dt)){
                $supplierStatus="PR - FOR APPROVAL";
                if($Mrslist->itemStatus!='PR - FOR APPROVAL'){
                  $supplierStatus=$Mrslist->itemStatus;
                }
             }else{
                $supplierStatus="PENDING";
             }

            $row[]    = $supplierStatus;//status
            $btn='';

               $btn.='<a class="btn btn-sm btn-primary" href="javascript:void(0);" title="Edit" onclick="edit_mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-pencil"></i></a>';

               for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "recommend") {
                    $btn.='<a class="btn btn-sm btn-info" href="javascript:void(0);"   title="Recommend" onclick="recommend_mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-edit"></i> </a>';
                }
            }


               $btn.='<a class="btn btn-sm btn-danger" href="javascript:void(0);" title="Delete" onclick="delete_mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-trash"></i> </a>';
               $row[] = $btn;
            $row[] = $Mrslist->main_cat.'-'.$Mrslist->sub_cat;
            $row[] = $status;
            $mrsno  = $Mrslist->mrshead_id;
            $data[] = $row;
         }
       // }


        $output = array(
            "recordsTotal" => $this->mrsdetails->count_all(),
            "recordsFiltered" => $this->mrsdetails->count_filtered(),
            "data" => $data,
            "mrsno" => $mrsno,
            "count" => $this->items->count_all()
        );
        //output to json format
        echo json_encode($output);
    }


    public function get_suppliers($last_id)
    {
        $list  = $this->canvas_model->get_item_supplier($last_id);
        $data  = array();

        foreach ($list as $Mrslist)
        {
            $row = array();
            $row[] = $Mrslist->supplier_name;
            $row[] = $Mrslist->brand;
            $row[] = $Mrslist->price;
            $supplier_status="<h4> <span class='label label-danger'>Drop</span></h4>";
            if($Mrslist->isAwarded==1){
                $supplier_status = "<h4> <span class='label label-primary'>Awarded</span></h4>";
            }
            $row[] = $supplier_status;
            $data[] = $row;
         }

        $output = array(
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    public function ajax_cancel_request($id)
    {
        $session_data = $this->session->userdata('logged_in');
        $post = $this->input->post();
        $tempId = 0;
        $employeeId = $this->core_layout->getCurrentEmployeeId();

        if(isset($post["id"]) && $post["id"]){
            $tempId = $post["id"];
            unset($post["id"]);
        }
        if($tempId){
            $cancelData = array('itemStatus' => 'CANCELLED');
            $qTemp = $this->mrsdetails->get_by_id($tempId);
            if($qTemp){
                $updatedItem = $this->mrsdetails->update(array('id' => $qTemp->id), $cancelData);
                if($updatedItem){
                    $ndata = array();
                    $ndata["mrshead_id"] = $qTemp->mrshead_id;
                    $ndata["mrsdetail_id"] = $qTemp->id;
                    $ndata["notification"] = "Request form item named `{$qTemp->description}` has been cancelled.";
                    $ndata["remarks"] = $post['reason'];
                    $ndata["type"] = "cancelled";
                    $ndata["employee_id"] = $employeeId;
                    $this->db->insert($this->requestLogTable, $ndata);
                }
            }
        }else{
            $data = array(
                'status' => 'CANCELLED',
                'cancelled_reason' => $post['reason'],
                'DateCancelled' => date("Y-m-d"),
                'cancelled_by' =>$session_data['id'],
            );
    
            $hasUpdated = $this->test->update(array('id' => $id), $data);
            if($hasUpdated){
                $ndata = array();
                $ndata["mrshead_id"] = $id;
                $ndata["notification"] = "Request form data has been cancelled with remarks `{$data['cancelled_reason']}`";
                $ndata["remarks"] = $data['cancelled_reason'];
                $ndata["type"] = "cancelled";
                $ndata["employee_id"] = $employeeId;
                $this->db->insert($this->requestLogTable, $ndata);
    
                $items = $this->mrsdetails->get_datatables_list_mrshead($id);
                foreach ($items as $key ) {
                    $data2 = array('itemStatus' => 'CANCELLED');    
                    $updatedItem = $this->mrsdetails->update(array('id' => $key->id), $data2);
                    if($updatedItem){
                        $ndata = array();
                        $ndata["mrshead_id"] = $key->mrshead_id;
                        $ndata["mrsdetail_id"] = $key->id;
                        $ndata["notification"] = "Request form item named `{$key->description}` has been cancelled.";
                        $ndata["remarks"] = $data['cancelled_reason'];
                        $ndata["type"] = "cancelled";
                        $ndata["employee_id"] = $employeeId;
                        $this->db->insert($this->requestLogTable, $ndata);
                    }
                }
            }

        }
        

        echo json_encode(array(
            "status" => TRUE,
            "id"=>$id
        ));
    }

    public function ajax_cancel_pr_request()
    {
        $session_data = $this->session->userdata('logged_in');
        $post = $this->input->post();
        $tempId = 0;
        $employeeId = $this->core_layout->getCurrentEmployeeId();

        if(isset($post["id"]) && $post["id"]){
            $tempId = $post["id"];
            unset($post["id"]);
        }
        $output = array();
        
        if($tempId){
            $cancelData = array('itemStatus' => 'Cancelled PO', 'cancel_reason'=>$post["reason"]);
            $qTemp = $this->mrsdetails->get_by_id($tempId);
            if($qTemp){
                $updatedItem = $this->mrsdetails->update(array('id' => $qTemp->id), $cancelData);
                if($updatedItem){
                    $tempPRBody = $this->db->get_where($this->prBodyTable, array("mrsbody_id"=>$qTemp->id, "itemstatus !="=>"Cancelled PO"));
                    if($tempPRBody->num_rows() == 1){
                        $tempRowPR = $tempPRBody->row();
                        $tempWherePR = array("id"=>$tempRowPR->id);
                        $updatedPRItem = $this->db->update($this->prBodyTable, array("itemstatus"=>"Cancelled PO", "remarks"=>$post["reason"]), $tempWherePR);
                        if($updatedPRItem && $this->db->affected_rows() > 0){
                            $this->prbody_m->updatePrStatus($tempRowPR->pr_id);
                        }
                    }

                    $ndata = array();
                    $ndata["mrshead_id"] = $qTemp->mrshead_id;
                    $ndata["mrsdetail_id"] = $qTemp->id;
                    $ndata["notification"] = "Request form item named `{$qTemp->description}` has been cancelled.";
                    $ndata["remarks"] = $post['reason'];
                    $ndata["type"] = "cancelled";
                    $ndata["employee_id"] = $employeeId;
                    $this->db->insert($this->requestLogTable, $ndata);
                    $output["status"] = true;
                }
            }else{
                $output["status"] = false;
            }
        }else{
            $output["status"] = false;
        }
        
        $output["id"] = $tempId;
        echo json_encode($output);
    }

	public function ajax_canvass_list(){
		$data = $this->canvassed->getCanvassedItemList();

		$this->output
		->set_content_type('json')
		->set_output(json_encode($data));
	}

    public function ajax_list_for_cnavass($id)
    {
        $list = '';
        $data = array();
        $session_data = $this->session->userdata('logged_in');
        $privileges = $session_data['privileges'];

        $own = false;
        for ($i=0; $i<sizeof($privileges); $i++) {
            if ($privileges[$i]->privilege_name == "view_own_request")
            {
                $own = true;
            }
        }

        if($id=='ALL' || $id=='OVERDUE'){
            $id2=$id;
            $id="ALL";
            $list = $this->test->for_canvass_items_all2();//($id);
              foreach ($list as $Mrslist) {
            $status;
            date_default_timezone_set('Asia/Singapore');
            $date=date_create($Mrslist->date_requested);
            $date_reuqested = date_format($date,"m/d/Y");
            $row   = array();
            $row2   = array();
            $status = $this->input->post('status');


            if($id2=='OVERDUE'&&$Mrslist->date_needed<date("Y-m-d")&&$Mrslist->itempr==null)
            {
                $row[] = $Mrslist->section;
                            $row[] = $Mrslist->purpose;
                            $row[]  = $Mrslist->requested_qty;
                            $row[]  = $Mrslist->uom;
                            $row[] = $Mrslist->id;
                            $get_item_details = $this->items->search_item2($Mrslist->description);
                            $row[] = '<b>'.$Mrslist->project.'</b><br>'.($get_item_details!=null?$get_item_details->inventorycode:'').'<br>'.$Mrslist->description.'<br>'.($Mrslist->status!="CANVASSED"?'<button type="button" onclick="canvassedthis('.$Mrslist->body_id.')" title="CANVASS" class="btn btn-warning"><i class="fa fa-check fa-lg"></i></button></td>':($Mrslist->status=="CANVASSED"?'<button title="BACK TO PENDING" type="button" onclick="remove_all_suppliers('.$Mrslist->body_id.')" class="btn btn-error"><i class="fa fa-rotate-left fa-lg"></i></button></td> ':''));

                            /*<div class="row">
                                  <div class="column">
                                    <img src="img_nature.jpg" style="width:100%" onclick="openModal();currentSlide(1)" class="hover-shadow cursor">
                                  </div>
                                </div>*/
                            $row[] = $Mrslist->body_id;
                            $row[] = $Mrslist->status;
                            $row[] = $Mrslist->itemid;

                            $awarded='';
                            $supp='';

                            $sheet_color='';
                            if($Mrslist->s1isawarded==1)
                            {
                                $awarded = $Mrslist->s1name;
                                $supp = "<textarea  rows='6' cols='90' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control supp' name='a_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')." id='a_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')." onclick='suppliersFilter('a_supp_'".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."','".$Mrslist->itemid."')' onchange='autosave(".$Mrslist->body_id.','."'a_price_".$Mrslist->itemid.",".$Mrslist->itemid."')>".$Mrslist->s1name."</textarea>";
                                $sheet_color='red';
                            }
                            if($Mrslist->s2isawarded==1)
                            {
                                $awarded = $Mrslist->s2name;
                                 $sheet_color='red';

                            }
                            if($Mrslist->s3isawarded==1)
                            {
                                $awarded = $Mrslist->s3name;
                              //   $sheet_color='red';

                            }
                            if($Mrslist->s4isawarded==1)
                            {
                                $awarded = $Mrslist->s4name;
                               //  $sheet_color='red';

                            }
                            if($Mrslist->s5isawarded==1)
                            {
                                $awarded = $Mrslist->s5name;
                                // $sheet_color='red';

                            }
                            $row[] = $awarded;

                            $row['s1name'] = $Mrslist->s1name;
                            $row['s2name'] = $Mrslist->s2name;
                            $row['s3name'] = $Mrslist->s3name;
                            $row['s4name'] = $Mrslist->s4name;
                            $row['s5name'] = $Mrslist->s5name;

                            $row['s1price'] = $Mrslist->s1amount;
                            $row['s2price'] = $Mrslist->s2amount;
                            $row['s3price'] = $Mrslist->s3amount;
                            $row['s4price'] = $Mrslist->s4amount;
                            $row['s5price'] = $Mrslist->s5amount;

                            if($Mrslist->status=="AWARDED")
                            {
                                // $sheet_color='red';
                            }else if($Mrslist->status=="CANVASSED")
                            {
                                // $sheet_color='#FFB822';
                            }else if($Mrslist->status=="PR For Approval")
                            {
                                // $sheet_color='#34BFA3';
                            }


                            $prev_canvass = "hidden";

                            for ($i=0; $i<sizeof($privileges); $i++) {
                                if ($privileges[$i]->privilege_name == "AWARD_BUTTON")
                                {
                                    $prev_canvass = "";
                                }
                            }

                            $row['s1s'] = "<textarea style='font-size: 9pt;resize: horizontal; max-width: 200px; min-width: 200px;border-color:".($Mrslist->s1isawarded==1?'#ff6870;border-width: thick;':'')." '  rows='6' cols='90' data-toggle='tooltip' title='".$Mrslist->description."'".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control supp' name='a_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' id='a_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' onclick=".'"'.'suppliersFilter('."'"."a_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'a_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'.">".($Mrslist->s1name!=""||$Mrslist->s1name!=null?$Mrslist->s1name.'#'.$Mrslist->s1comment:'')."</textarea>";
                            $row['s2s'] = "<textarea style='font-size: 9pt;resize: horizontal; max-width: 200px; min-width: 200px;border-color:".($Mrslist->s2isawarded==1?'#ff6870;border-width: thick;':'')."' rows='6' cols='90' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control supp' name='b_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' id='b_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' onclick=".'"'.'suppliersFilter('."'"."b_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'b_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'.">".($Mrslist->s2name!=""||$Mrslist->s2name!=null?$Mrslist->s2name.'#'.$Mrslist->s2comment:'')."</textarea>";
                            $row['s3s'] = "<textarea style='font-size: 9pt;resize: horizontal; max-width: 200px; min-width: 200px;border-color:".($Mrslist->s3isawarded==1?'#ff6870;border-width: thick;':'')."' rows='6' cols='90' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control supp' name='c_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' id='c_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' onclick=".'"'.'suppliersFilter('."'"."c_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'c_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'.">".($Mrslist->s3name!=""||$Mrslist->s3name!=null?$Mrslist->s3name.'#'.$Mrslist->s3comment:'')."</textarea>";
                            $row['s4s'] = "<textarea style='font-size: 9pt;resize: horizontal; max-width: 200px; min-width: 200px;border-color:".($Mrslist->s4isawarded==1?'#ff6870;border-width: thick;':'')."' rows='6' cols='90' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control supp' name='d_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' id='d_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' onclick=".'"'.'suppliersFilter('."'"."d_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'d_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'.">".($Mrslist->s4name!=""||$Mrslist->s4name!=null?$Mrslist->s4name.'#'.$Mrslist->s4comment:'')."</textarea>";
                            $row['s5s'] = "<textarea style='font-size: 9pt;resize: horizontal; max-width: 200px; min-width: 200px;border-color:".($Mrslist->s5isawarded==1?'#ff6870;border-width: thick;':'')."' rows='6' cols='90' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control supp' name='e_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' id='e_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' onclick=".'"'.'suppliersFilter('."'"."e_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'e_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'.">".($Mrslist->s5name!=""||$Mrslist->s5name!=null?$Mrslist->s5name.'#'.$Mrslist->s5comment:'')."</textarea>";

                            $row['s1b'] = /*"<input type='text' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control' value='".$Mrslist->s1amount."' name='a_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='a_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'."suppliersFilter("."'"."a_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'a_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." /><button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s1',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'>AWARD</button>".*/"
                    <div class='col-lg-10' style='float:right'>
                            <div class='input-group'>
                                <input type='text' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control formatcur' value='".$Mrslist->s1amount."' name='a_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='a_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'."suppliersFilter("."'"."a_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'a_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." />
                                <div class='input-group-btn'>". "<button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s1',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%' title='Award this Supplier'><i class='fa fa-trophy'></i></button>"
            ."


                                </div>
                            </div>
               ";


                            $row['s2b'] = "
                    <div class='col-lg-10' style='float:right'>
                            <div class='input-group'>
                                <input type='text' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control formatcur' value='".$Mrslist->s2amount."' name='b_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='b_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'."suppliersFilter("."'"."b_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'b_price".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." />
                                <div class='input-group-btn'>". "<button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s2',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'><i class='fa fa-trophy'></i></button>"
            ."


                                </div>
                            </div>
               ";//"<input type='text' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control' value='".$Mrslist->s2amount."' name='b_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='b_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'.'suppliersFilter('."'"."b_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'b_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').") ".'"'." /><button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s2',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'>AWARD</button>";
                            $row['s3b'] = "
                    <div class='col-lg-10' style='float:right'>
                            <div class='input-group'>
                                <input type='text' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control formatcur' value='".$Mrslist->s3amount."' name='c_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='c_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'."suppliersFilter("."'"."c_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'c_price".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." />
                                <div class='input-group-btn'>". "<button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s3',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'><i class='fa fa-trophy'></i></button>"
            ."


                                </div>
                            </div>
               ";//"<input type='text' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control' value='".$Mrslist->s3amount."' name='c_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='c_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'.'suppliersFilter('."'"."c_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'c_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'."  /><button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s3',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'>AWARD</button>";
                            $row['s4b'] = "
                    <div class='col-lg-10' style='float:right'>
                            <div class='input-group'>
                                <input type='text' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control formatcur' value='".$Mrslist->s4amount."' name='d_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='d_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'."suppliersFilter("."'"."d_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'d_price".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." />
                                <div class='input-group-btn'>". "<button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s4',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'><i class='fa fa-trophy'></i></button>"
            ."


                                </div>
                            </div>
               ";//"<input type='text' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control' value='".$Mrslist->s4amount."' name='d_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='d_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'.'suppliersFilter('."'"."d_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'d_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'."  /><button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s4',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'>AWARD</button>";
                            $row['s5b'] = "
                    <div class='col-lg-10' style='float:right'>
                            <div class='input-group'>
                                <input type='text' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control formatcur' value='".$Mrslist->s5amount."' name='e_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='e_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'."suppliersFilter("."'"."e_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'e_price".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." />
                                <div class='input-group-btn'>". "<button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s5',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'><i class='fa fa-trophy'></i></button>"
            ."


                                </div>
                            </div>
               ";//"<input type='text' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control' value='".$Mrslist->s5amount."' name='e_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='e_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'.'suppliersFilter('."'"."e_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'e_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'."  /><button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s5',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'>AWARD</button>";
                            $row['s6b'] = '';//"<input type='text' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control' value='".$Mrslist->s5amount."' name='f_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='f_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")." onclick=".'"'.'suppliersFilter('."'"."f_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".$Mrslist->itemid.")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'f_price_".$Mrslist->itemid."',".$Mrslist->itemid.")".'"'."  /><button type='button' class='btn btn-primary' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s6',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'>AWARD</button>";


                            $data[] = $row;
            }

             if($id2=='ALL')
            {
                $row[] = $Mrslist->section;
                            $row[] = $Mrslist->purpose;
                            $row[]  = $Mrslist->requested_qty;
                            $row[]  = $Mrslist->uom;
                            $row[] = $Mrslist->id;
                            $get_item_details = $this->items->search_item2($Mrslist->description);
                            $row[] = '<b>'.$Mrslist->project.'</b><br>'.($get_item_details!=null?$get_item_details->inventorycode:'').'<br>'.$Mrslist->description.'<br>'.($Mrslist->status!="CANVASSED"?'<button type="button" onclick="canvassedthis('.$Mrslist->body_id.')" title="CANVASS" class="btn btn-warning"><i class="fa fa-check fa-lg"></i></button></td>':($Mrslist->status=="CANVASSED"?'<button title="BACK TO PENDING" type="button" onclick="remove_all_suppliers('.$Mrslist->body_id.')" class="btn btn-error"><i class="fa fa-rotate-left fa-lg"></i></button> </td> ':''));
                            $row[] = $Mrslist->body_id;
                            $row[] = $Mrslist->status;
                            $row[] = $Mrslist->itemid;

                            $awarded='';
                            $supp='';

                            $sheet_color='';
                            if($Mrslist->s1isawarded==1)
                            {
                                $awarded = $Mrslist->s1name;
                                $supp = "<textarea  rows='6' cols='90' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control supp' name='a_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')." id='a_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')." onclick='suppliersFilter('a_supp_'".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."','".$Mrslist->itemid."')' onchange='autosave(".$Mrslist->body_id.','."'a_price_".$Mrslist->itemid.",".$Mrslist->itemid."')>".$Mrslist->s1name."</textarea>";
                                $sheet_color='red';
                            }
                            if($Mrslist->s2isawarded==1)
                            {
                                $awarded = $Mrslist->s2name;
                                 $sheet_color='red';

                            }
                            if($Mrslist->s3isawarded==1)
                            {
                                $awarded = $Mrslist->s3name;
                              //   $sheet_color='red';

                            }
                            if($Mrslist->s4isawarded==1)
                            {
                                $awarded = $Mrslist->s4name;
                               //  $sheet_color='red';

                            }
                            if($Mrslist->s5isawarded==1)
                            {
                                $awarded = $Mrslist->s5name;
                                // $sheet_color='red';

                            }
                            $row[] = $awarded;

                            $row['s1name'] = $Mrslist->s1name;
                            $row['s2name'] = $Mrslist->s2name;
                            $row['s3name'] = $Mrslist->s3name;
                            $row['s4name'] = $Mrslist->s4name;
                            $row['s5name'] = $Mrslist->s5name;

                            $row['s1price'] = $Mrslist->s1amount;
                            $row['s2price'] = $Mrslist->s2amount;
                            $row['s3price'] = $Mrslist->s3amount;
                            $row['s4price'] = $Mrslist->s4amount;
                            $row['s5price'] = $Mrslist->s5amount;

                            if($Mrslist->status=="AWARDED")
                            {
                                // $sheet_color='red';
                            }else if($Mrslist->status=="CANVASSED")
                            {
                                // $sheet_color='#FFB822';
                            }else if($Mrslist->status=="PR For Approval")
                            {
                                // $sheet_color='#34BFA3';
                            }


                            $prev_canvass = "hidden";

                            for ($i=0; $i<sizeof($privileges); $i++) {
                                if ($privileges[$i]->privilege_name == "AWARD_BUTTON")
                                {
                                    $prev_canvass = "";
                                }
                            }
                            $tooltip = $this->mrsdetails->getLastSupplierx($Mrslist->description);

                            if($tooltip!=null)
                            {
                                 $tooltip_awarded='';//$tooltip[0]->s1name;
                                if($tooltip[0]->s1isawarded==1)
                                {
                                    $tooltip_awarded = $tooltip[0]->s1name;
                                }else if($tooltip[0]->s2isawarded==1){
                                    $tooltip_awarded = $tooltip[0]->s2name;
                                }else if($tooltip[0]->s3isawarded==1){
                                    $tooltip_awarded = $tooltip[0]->s3name;
                                }else if($tooltip[0]->s4isawarded==1){
                                    $tooltip_awarded = $tooltip[0]->s4name;
                                }else if($tooltip[0]->s5isawarded==1){
                                    $tooltip_awarded = $tooltip[0]->s5name;
                                }
                            }else
                            {
                                $tooltip_awarded='none';
                            }

                            $row['s1s'] = "<textarea style='font-size: 9pt;resize: horizontal; max-width: 200px; min-width: 200px;border-color:".($Mrslist->s1isawarded==1?'#ff6870;border-width: thick;':'')." '  rows='6' cols='90' data-toggle='tooltip' title=' LAST SUPPLIER: ".$tooltip_awarded."'".($Mrslist->status=='PR For Approval' || $Mrslist->status=='PO For Approval' ?'disabled':'')." class='form-control supp' name='a_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' id='a_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' onclick=".'"'.'suppliersFilter('."'"."a_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'a_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'.">".($Mrslist->s1name!=""||$Mrslist->s1name!=null?$Mrslist->s1name.'#'.$Mrslist->s1comment:'')."</textarea>";
                            $row['s2s'] = "<textarea style='font-size: 9pt;resize: horizontal; max-width: 200px; min-width: 200px;border-color:".($Mrslist->s2isawarded==1?'#ff6870;border-width: thick;':'')."' rows='6' cols='90' data-toggle='tooltip' title='".$tooltip_awarded."'".($Mrslist->status=='PR For Approval' || $Mrslist->status=='PO For Approval' ?'disabled':'')." class='form-control supp' name='b_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' id='b_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' onclick=".'"'.'suppliersFilter('."'"."b_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'b_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'.">".($Mrslist->s2name!=""||$Mrslist->s2name!=null?$Mrslist->s2name.'#'.$Mrslist->s2comment:'')."</textarea>";
                            $row['s3s'] = "<textarea style='font-size: 9pt;resize: horizontal; max-width: 200px; min-width: 200px;border-color:".($Mrslist->s3isawarded==1?'#ff6870;border-width: thick;':'')."' rows='6' cols='90' data-toggle='tooltip' title='".$tooltip_awarded."'".($Mrslist->status=='PR For Approval' || $Mrslist->status=='PO For Approval' ?'disabled':'')." class='form-control supp' name='c_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' id='c_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' onclick=".'"'.'suppliersFilter('."'"."c_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'c_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'.">".($Mrslist->s3name!=""||$Mrslist->s3name!=null?$Mrslist->s3name.'#'.$Mrslist->s3comment:'')."</textarea>";
                            $row['s4s'] = "<textarea style='font-size: 9pt;resize: horizontal; max-width: 200px; min-width: 200px;border-color:".($Mrslist->s4isawarded==1?'#ff6870;border-width: thick;':'')."' rows='6' cols='90' data-toggle='tooltip' title='".$tooltip_awarded."'".($Mrslist->status=='PR For Approval' || $Mrslist->status=='PO For Approval' ?'disabled':'')." class='form-control supp' name='d_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' id='d_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' onclick=".'"'.'suppliersFilter('."'"."d_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'d_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'.">".($Mrslist->s4name!=""||$Mrslist->s4name!=null?$Mrslist->s4name.'#'.$Mrslist->s4comment:'')."</textarea>";
                            $row['s5s'] = "<textarea style='font-size: 9pt;resize: horizontal; max-width: 200px; min-width: 200px;border-color:".($Mrslist->s5isawarded==1?'#ff6870;border-width: thick;':'')."' rows='6' cols='90' data-toggle='tooltip' title='".$tooltip_awarded."'".($Mrslist->status=='PR For Approval' || $Mrslist->status=='PO For Approval' ?'disabled':'')." class='form-control supp' name='e_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' id='e_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' onclick=".'"'.'suppliersFilter('."'"."e_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'e_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'.">".($Mrslist->s5name!=""||$Mrslist->s5name!=null?$Mrslist->s5name.'#'.$Mrslist->s5comment:'')."</textarea>";
                          // $att=  "data-inputmask=".'"'."'alias':". "'numeric','groupSeparator': ',', 'autoGroup': true, 'digits': 2, 'digitsOptional': false, 'prefix': '$ ', 'placeholder': '0'".'"';

                          //  $att2 = "data-inputmask=".'"'."'".'mask'."':"."'".'[111,111,111]'."'".'"'." data-mask";

                            //  <input name="pagibig_no" class="form-control" type="text" data-inputmask="'mask': ['9999-9999-9999']" data-mask="">
                            // <input name="leg_case_date" type="text" class="form-control" data-inputmask="'alias': 'yyyy-mm-dd'" data-mask>
                            $row['s1b'] = /*"<input type='text' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control' value='".$Mrslist->s1amount."' name='a_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='a_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'."suppliersFilter("."'"."a_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'a_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." /><button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s1',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'>AWARD</button>".*/"
                    <div class='col-lg-10' style='float:right'>
                            <div class='input-group'>
                                <input type='text'".($Mrslist->status=='PR For Approval' || $Mrslist->status=='PO For Approval' ?'disabled':'')." class='form-control formatcur' value='".$Mrslist->s1amount."' name='a_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='a_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'."suppliersFilter("."'"."a_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'a_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." />
                                <div class='input-group-btn'>". "<button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s1',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%' title='Award this Supplier'><i class='fa fa-trophy'></i></button>"
            ."


                                </div>
                            </div>
               ";


                            $row['s2b'] = "
                    <div class='col-lg-10' style='float:right'>
                            <div class='input-group'>
                                <input type='text' ".($Mrslist->status=='PR For Approval' || $Mrslist->status=='PO For Approval' ?'disabled':'')." class='form-control formatcur' value='".$Mrslist->s2amount."' name='b_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='b_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'."suppliersFilter("."'"."b_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'b_price".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." />
                                <div class='input-group-btn'>". "<button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s2',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'><i class='fa fa-trophy'></i></button>"
            ."


                                </div>
                            </div>
               ";//"<input type='text' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control' value='".$Mrslist->s2amount."' name='b_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='b_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'.'suppliersFilter('."'"."b_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'b_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').") ".'"'." /><button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s2',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'>AWARD</button>";
                            $row['s3b'] = "
                    <div class='col-lg-10' style='float:right'>
                            <div class='input-group'>
                                <input type='text' ".($Mrslist->status=='PR For Approval' || $Mrslist->status=='PO For Approval' ?'disabled':'')." class='form-control formatcur' value='".$Mrslist->s3amount."' name='c_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='c_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'."suppliersFilter("."'"."c_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'c_price".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." />
                                <div class='input-group-btn'>". "<button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s3',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'><i class='fa fa-trophy'></i></button>"
            ."


                                </div>
                            </div>
               ";//"<input type='text' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control' value='".$Mrslist->s3amount."' name='c_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='c_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'.'suppliersFilter('."'"."c_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'c_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'."  /><button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s3',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'>AWARD</button>";
                            $row['s4b'] = "
                    <div class='col-lg-10' style='float:right'>
                            <div class='input-group'>
                                <input type='text' ".($Mrslist->status=='PR For Approval' || $Mrslist->status=='PO For Approval' ?'disabled':'')." class='form-control formatcur' value='".$Mrslist->s4amount."' name='d_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='d_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'."suppliersFilter("."'"."d_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'d_price".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." />
                                <div class='input-group-btn'>". "<button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s4',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'><i class='fa fa-trophy'></i></button>"
            ."


                                </div>
                            </div>
               ";//"<input type='text' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control' value='".$Mrslist->s4amount."' name='d_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='d_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'.'suppliersFilter('."'"."d_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'d_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'."  /><button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s4',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'>AWARD</button>";
                            $row['s5b'] = "
                    <div class='col-lg-10' style='float:right'>
                            <div class='input-group'>
                                <input type='text' ".($Mrslist->status=='PR For Approval'|| $Mrslist->status=='PO For Approval' ?'disabled':'')." class='form-control formatcur' value='".$Mrslist->s5amount."' name='e_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='e_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'."suppliersFilter("."'"."e_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'e_price".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." />
                                <div class='input-group-btn'>". "<button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s5',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'><i class='fa fa-trophy'></i></button>"
            ."


                                </div>
                            </div>
               ";//"<input type='text' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control' value='".$Mrslist->s5amount."' name='e_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='e_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'.'suppliersFilter('."'"."e_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'e_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'."  /><button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s5',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'>AWARD</button>";
                            $row['s6b'] = '';//"<input type='text' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control' value='".$Mrslist->s5amount."' name='f_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='f_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")." onclick=".'"'.'suppliersFilter('."'"."f_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".$Mrslist->itemid.")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'f_price_".$Mrslist->itemid."',".$Mrslist->itemid.")".'"'."  /><button type='button' class='btn btn-primary' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s6',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'>AWARD</button>";


                            $data[] = $row;
            }

            //}
        }
        }else{
            $list = $this->test->for_canvass_items2();//($id);

              foreach ($list as $Mrslist) {
            $status;
            date_default_timezone_set('Asia/Singapore');
            $date=date_create($Mrslist->date_requested);
            $date_reuqested = date_format($date,"m/d/Y");
            $row   = array();
            $row2   = array();
            $status = $this->input->post('status');


            /*if($id=='OVERDUE'||$id=='ALL'&&$Mrslist->date_needed<date("Y-m-d")&&$Mrslist->itempr==null)
            {*/
                $row[] = $Mrslist->section;
                            $row[] = $Mrslist->purpose;
                            $row[]  = $Mrslist->requested_qty;
                            $row[]  = $Mrslist->uom;
                            $row[] = $Mrslist->id;
                            $get_item_details = $this->items->search_item2($Mrslist->description);
                            $row[] = '<b>'.$Mrslist->project.'</b><br>'.($get_item_details!=null?$get_item_details->inventorycode:'').'<br>'.$Mrslist->description.'<br>'.($Mrslist->status!="CANVASSED"?'<button type="button" onclick="canvassedthis('.$Mrslist->body_id.')" title="CANVASS" class="btn btn-warning"><i class="fa fa-check fa-lg"></i></button></td>':($Mrslist->status=="CANVASSED"?'<button title="BACK TO PENDING" type="button" onclick="remove_all_suppliers('.$Mrslist->body_id.')" class="btn btn-error"><i class="fa fa-rotate-left fa-lg"></i></button></td>  ':''));
                            $row[] = $Mrslist->body_id;
                            $row[] = $Mrslist->status;
                            $row[] = $Mrslist->itemid;

                            $awarded='';
                            $supp='';

                            $sheet_color='';
                            if($Mrslist->s1isawarded==1)
                            {
                                $awarded = $Mrslist->s1name;
                                $supp = "<textarea  rows='6' cols='90' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control supp' name='a_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')." id='a_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')." onclick='suppliersFilter('a_supp_'".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."','".$Mrslist->itemid."')' onchange='autosave(".$Mrslist->body_id.','."'a_price_".$Mrslist->itemid.",".$Mrslist->itemid."')>".$Mrslist->s1name."</textarea>";
                                $sheet_color='red';
                            }
                            if($Mrslist->s2isawarded==1)
                            {
                                $awarded = $Mrslist->s2name;
                                 $sheet_color='red';

                            }
                            if($Mrslist->s3isawarded==1)
                            {
                                $awarded = $Mrslist->s3name;
                              //   $sheet_color='red';

                            }
                            if($Mrslist->s4isawarded==1)
                            {
                                $awarded = $Mrslist->s4name;
                               //  $sheet_color='red';

                            }
                            if($Mrslist->s5isawarded==1)
                            {
                                $awarded = $Mrslist->s5name;
                                // $sheet_color='red';

                            }
                            $row[] = $awarded;

                            $row['s1name'] = $Mrslist->s1name;
                            $row['s2name'] = $Mrslist->s2name;
                            $row['s3name'] = $Mrslist->s3name;
                            $row['s4name'] = $Mrslist->s4name;
                            $row['s5name'] = $Mrslist->s5name;

                            $row['s1price'] = $Mrslist->s1amount;
                            $row['s2price'] = $Mrslist->s2amount;
                            $row['s3price'] = $Mrslist->s3amount;
                            $row['s4price'] = $Mrslist->s4amount;
                            $row['s5price'] = $Mrslist->s5amount;

                            if($Mrslist->status=="AWARDED")
                            {
                                // $sheet_color='red';
                            }else if($Mrslist->status=="CANVASSED")
                            {
                                // $sheet_color='#FFB822';
                            }else if($Mrslist->status=="PR For Approval" || $Mrslist->status=="PO For Approval")
                            {
                                // $sheet_color='#34BFA3';
                            }


                            $prev_canvass = "hidden";

                            for ($i=0; $i<sizeof($privileges); $i++) {
                                if ($privileges[$i]->privilege_name == "AWARD_BUTTON")
                                {
                                    $prev_canvass = "";
                                }
                            }

                            $row['s1s'] = "<textarea style='font-size: 9pt;resize: horizontal; max-width: 200px; min-width: 200px;border-color:".($Mrslist->s1isawarded==1?'#ff6870;border-width: thick;':'')." '  rows='6' cols='90' ".($Mrslist->status=='PR For Approval' || $Mrslist->status=='PO For Approval' ?'disabled':'')." class='form-control supp' name='a_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' id='a_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' onclick=".'"'.'suppliersFilter('."'"."a_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'a_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'.">".($Mrslist->s1name!=""||$Mrslist->s1name!=null?$Mrslist->s1name.'#'.$Mrslist->s1comment:'')."</textarea>";
                            $row['s2s'] = "<textarea style='font-size: 9pt;resize: horizontal; max-width: 200px; min-width: 200px;border-color:".($Mrslist->s2isawarded==1?'#ff6870;border-width: thick;':'')."' rows='6' cols='90' ".($Mrslist->status=='PR For Approval' || $Mrslist->status=='PO For Approval' ?'disabled':'')." class='form-control supp' name='b_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' id='b_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' onclick=".'"'.'suppliersFilter('."'"."b_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'b_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'.">".($Mrslist->s2name!=""||$Mrslist->s2name!=null?$Mrslist->s2name.'#'.$Mrslist->s2comment:'')."</textarea>";
                            $row['s3s'] = "<textarea style='font-size: 9pt;resize: horizontal; max-width: 200px; min-width: 200px;border-color:".($Mrslist->s3isawarded==1?'#ff6870;border-width: thick;':'')."' rows='6' cols='90' ".($Mrslist->status=='PR For Approval' || $Mrslist->status=='PO For Approval' ?'disabled':'')." class='form-control supp' name='c_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' id='c_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' onclick=".'"'.'suppliersFilter('."'"."c_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'c_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'.">".($Mrslist->s3name!=""||$Mrslist->s3name!=null?$Mrslist->s3name.'#'.$Mrslist->s3comment:'')."</textarea>";
                            $row['s4s'] = "<textarea style='font-size: 9pt;resize: horizontal; max-width: 200px; min-width: 200px;border-color:".($Mrslist->s4isawarded==1?'#ff6870;border-width: thick;':'')."' rows='6' cols='90' ".($Mrslist->status=='PR For Approval' || $Mrslist->status=='PO For Approval' ?'disabled':'')." class='form-control supp' name='d_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' id='d_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' onclick=".'"'.'suppliersFilter('."'"."d_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'d_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'.">".($Mrslist->s4name!=""||$Mrslist->s4name!=null?$Mrslist->s4name.'#'.$Mrslist->s4comment:'')."</textarea>";
                            $row['s5s'] = "<textarea style='font-size: 9pt;resize: horizontal; max-width: 200px; min-width: 200px;border-color:".($Mrslist->s5isawarded==1?'#ff6870;border-width: thick;':'')."' rows='6' cols='90' ".($Mrslist->status=='PR For Approval' || $Mrslist->status=='PO For Approval' ?'disabled':'')." class='form-control supp' name='e_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' id='e_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."' onclick=".'"'.'suppliersFilter('."'"."e_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'e_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'.">".($Mrslist->s5name!=""||$Mrslist->s5name!=null?$Mrslist->s5name.'#'.$Mrslist->s5comment:'')."</textarea>";

                            $row['s1b'] = /*"<input type='text' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control' value='".$Mrslist->s1amount."' name='a_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='a_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'."suppliersFilter("."'"."a_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'a_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." /><button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s1',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'>AWARD</button>".*/"
                    <div class='col-lg-10' style='float:right'>
                            <div class='input-group'>
                                <input type='text' ".($Mrslist->status=='PR For Approval' || $Mrslist->status=='PO For Approval' ?'disabled':'')." class='form-control formatcur' value='".$Mrslist->s1amount."' name='a_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='a_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'."suppliersFilter("."'"."a_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'a_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." />
                                <div class='input-group-btn'>". "<button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s1',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%' title='Award this Supplier'><i class='fa fa-trophy'></i></button>"
            ."


                                </div>
                            </div>
               ";


                            $row['s2b'] = "
                    <div class='col-lg-10' style='float:right'>
                            <div class='input-group'>
                                <input type='text' ".($Mrslist->status=='PR For Approval' || $Mrslist->status=='PO For Approval' ?'disabled':'')." class='form-control formatcur' value='".$Mrslist->s2amount."' name='b_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='b_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'."suppliersFilter("."'"."b_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'b_price".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." />
                                <div class='input-group-btn'>". "<button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s2',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'><i class='fa fa-trophy'></i></button>"
            ."


                                </div>
                            </div>
               ";//"<input type='text' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control' value='".$Mrslist->s2amount."' name='b_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='b_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'.'suppliersFilter('."'"."b_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'b_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').") ".'"'." /><button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s2',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'>AWARD</button>";
                            $row['s3b'] = "
                    <div class='col-lg-10' style='float:right'>
                            <div class='input-group'>
                                <input type='text' ".($Mrslist->status=='PR For Approval' || $Mrslist->status=='PO For Approval' ?'disabled':'')." class='form-control formatcur' value='".$Mrslist->s3amount."' name='c_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='c_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'."suppliersFilter("."'"."c_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'c_price".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." />
                                <div class='input-group-btn'>". "<button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s3',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'><i class='fa fa-trophy'></i></button>"
            ."


                                </div>
                            </div>
               ";//"<input type='text' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control' value='".$Mrslist->s3amount."' name='c_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='c_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'.'suppliersFilter('."'"."c_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'c_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'."  /><button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s3',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'>AWARD</button>";
                            $row['s4b'] = "
                    <div class='col-lg-10' style='float:right'>
                            <div class='input-group'>
                                <input type='text' ".($Mrslist->status=='PR For Approval' || $Mrslist->status=='PO For Approval' ?'disabled':'')." class='form-control formatcur' value='".$Mrslist->s4amount."' name='d_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='d_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'."suppliersFilter("."'"."d_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'d_price".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." />
                                <div class='input-group-btn'>". "<button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s4',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'><i class='fa fa-trophy'></i></button>"
            ."


                                </div>
                            </div>
               ";//"<input type='text' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control' value='".$Mrslist->s4amount."' name='d_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='d_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'.'suppliersFilter('."'"."d_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'d_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'."  /><button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s4',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'>AWARD</button>";
                            $row['s5b'] = "
                    <div class='col-lg-10' style='float:right'>
                            <div class='input-group'>
                                <input type='text' ".($Mrslist->status=='PR For Approval' || $Mrslist->status=='PO For Approval'?'disabled':'')." class='form-control formatcur' value='".$Mrslist->s5amount."' name='e_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='e_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'."suppliersFilter("."'"."e_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'e_price".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." />
                                <div class='input-group-btn'>". "<button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s5',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'><i class='fa fa-trophy'></i></button>"
            ."


                                </div>
                            </div>
               ";//"<input type='text' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control' value='".$Mrslist->s5amount."' name='e_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='e_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' onclick=".'"'.'suppliersFilter('."'"."e_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'e_price_".($Mrslist->itemid!=null?$Mrslist->itemid:'null')."',".($Mrslist->itemid!=null?$Mrslist->itemid:'null').")".'"'."  /><button type='button' class='btn btn-primary ".$prev_canvass."' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s5',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'>AWARD</button>";
                            $row['s6b'] = '';//"<input type='text' ".($Mrslist->status=='PR For Approval'?'disabled':'')." class='form-control' value='".$Mrslist->s5amount."' name='f_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")."' id='f_price_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id."_new")." onclick=".'"'.'suppliersFilter('."'"."f_supp_".($Mrslist->itemid!=null?$Mrslist->itemid:$Mrslist->body_id.'_new')."',".$Mrslist->itemid.")".'"'." onchange=".'"'."autosave(".$Mrslist->body_id.','."'f_price_".$Mrslist->itemid."',".$Mrslist->itemid.")".'"'."  /><button type='button' class='btn btn-primary' ".($Mrslist->status=="PR For Approval"?'hidden':"")." onclick=".'"'."awardthis('s6',".$Mrslist->body_id.")".'"'.($Mrslist->itemid!=null?'':'isabled').''." width='70%'>AWARD</button>";


                            $data[] = $row;
            //}

            //}
        }
        }




        $output = array(
            "data" => $data,
            "list " => $list
        );
        //output to json format
        echo json_encode($output);
    }
}
