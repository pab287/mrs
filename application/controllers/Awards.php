<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Awards extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Awards_model', 'awards');
        $this->load->library('session');
        $this->load->model('Mrs_m','mrs');
        $this->load->model('Mrs_detail_m', 'mrsdetails');
        $this->load->model('Canvasedsuppliers_m', 'canvased');
    }
    
    public function index()
    {
        if($this->session->userdata('logged_in'))
        {
            $session_data = $this->session->userdata('logged_in');
            $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
            $data['id'] = $session_data['id'];
            $data['privileges'] = $session_data['privileges'];
            $data['userid'] = $session_data['id'];
            $data['group_id'] = $session_data['group_id'];
            $privileges = $session_data['privileges'];
            $viewpage = "";
            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "Award_view") {
                    $viewpage = TRUE;
                }
            }
            if ($viewpage) {
                $this->load->view('templates/header');
                $this->load->view('templates/nav',$data);
                $this->load->view('Award_v');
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
        $list = $this->awards->getListofCanvased();
        $data = array();
        $no   = $_POST['start'];
        foreach ($list as $Mrslist) {
            $no++;
            $status;
            $row    = array();
            $row[]  = $Mrslist->crcontrolnumber;
            $row[]  = $Mrslist->particulars;
            $row[]  = $Mrslist->date_of_transaction;
            $status = $Mrslist->isCanvased;
            
            if ($status == 0) {
                $status = "For Canvassing";
            } elseif ($status == 1) {
                $status = "Awarded";
            } else {
                
                $status = "Hold";
            }
            
            $row[] = $status;
            //add html for action
            $row[] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="edit_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-pencil"></i></a>
                  <a class="btn btn-sm btn-danger" href="javascript:void(0)" title="Delete" onclick="delete_Mrs(' . "'" . $Mrslist->id . "'" . ')"><i class="glyphicon glyphicon-trash"></i> </a>
                ';
            
            $data[] = $row;
        } 
        
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->awards->count_all(),
            "recordsFiltered" => $this->awards->count_filtered(),
            "data" => $data
        );
        //output to json format
        echo json_encode($output);
    }
    
    public function count_approved(){
        $count_approved = $this->mrs->Approved();
        echo json_encode($count_approved);  
    }

    public function count_pending(){
        $count_pending = $this->mrs->Pending();
        echo json_encode($count_pending);  
    }

    public function count_isurgent(){
        $count_isurgent = $this->mrs->Urgent();
        echo json_encode($count_isurgent);  
    }

    public function count_isbudgeted(){
        $count_isbudgeted = $this->mrs->Budgeted();
        echo json_encode($count_isbudgeted);  
    }

    public function count_hold(){
        $count_isbudgeted = $this->mrs->Hold();
        echo json_encode($count_isbudgeted);  
    }

    public function count_cancel(){
        $count_cancel = $this->mrs->Cancel();
        echo json_encode($count_cancel);  
    }

    public function count_award(){
        $count_award = $this->mrsdetails->Award();
        echo json_encode($count_award);  
    }

    public function count_tobecanvased(){
        //canvasedsuppliers
        $count_canvased = $this->canvased->Canvased();
        echo json_encode($count_canvased);  
    }

    public function delete_by_supplier($id)
    {
            $this->canvased->delete_by_supplier($id);
            echo json_encode(array("status" => TRUE));
    }
    
}