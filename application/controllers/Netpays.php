<?php
	defined('BASEPATH') OR exit('No direct script access allowed');

	class Netpays extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->library('session');
		$this->load->model('Netpays_m','tblNetpays');
		$this->load->helper('url');
		$this->load->library('csvimport');	
		$this->load->database();
	}

	public function Index()
	{
		if($this->session->userdata('logged_in'))
	    {
	      	$session_data = $this->session->userdata('logged_in');
	     	$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
	      	$data['privileges'] = $session_data['privileges'];
	      	$data['group_id'] = $session_data['group_id'];
	      	$data['id'] = $session_data['id'];
 	      	$privileges = $session_data['privileges'];
	      	$viewpage = "";
	      	for ($i=0; $i<sizeof($privileges); $i++) {
	      		if ($privileges[$i]->privilege_name == "netpays_view") {
			    	$viewpage = TRUE;
				}
		    }
		    if ($viewpage) {
		    	$this->load->view('templates/header');
			  	$this->load->view('templates/nav1', $data);	
			  	$this->load->view('netpay_v');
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
	
	public function ajax_list_querybuilder() 
	{
		$query = $this->input->post('query');
		$list = $this->tblNetpays->get_query_builder_result($query);	
		$data = array();
		$no = "";
		
		foreach($list as $myList) {
			$no++;	  
			$row[] = $myList->lastname;
			$row[] = $myList->firstname;
			$row[] = $myList->middlename;
			$row[] = $myList->suffix;
			$row[] = $myList->email;
			$row[] = $myList->position;
			$row[] = $myList->is_active;		
			$row[] = '<a class="btn btn-sm btn-primary" title="Edit" onclick="edit_Tblemployees('."'".$myList->id."'".')"><i class="glyphicon glyphicon-pencil"></i></a>
			<a class="btn btn-sm btn-danger" title="Delete" onclick="delete_Tblemployees('."'".$myList->id."'".')"><i class="glyphicon glyphicon-trash"></i></a>';		  
			$data[] = $row;
		}
		
		$output = array(
						"data" => $data,
				);
		//output to json format
		echo json_encode($output);
	}

	public function ajax_list() 
	{
	    $session_data = $this->session->userdata('logged_in');
		$list = $this->tblNetpays->get_datatables();
		$data = array();
		foreach ($list as $myList)
		{
			$row = array();
			$row['creditor'] = $myList->class_name;
			$row['amount'] = $myList->class_name;
			$row['remarks'] = $myList->class_name;
			$button = '';
			$privileges = $session_data['privileges'];

		    for ($i=0; $i<sizeof($privileges); $i++) { 
               if ($privileges[$i]->privilege_name == "creditors_class_edit") 
               {
					 $button = $button.'<a class="btn btn-sm btn-primary" title="Edit" onclick="edit_class('."'".$myList->id."'".')"><i class="glyphicon glyphicon-pencil"></i></a>';	
			   } else if ($privileges[$i]->privilege_name == "creditors_class_delete"){
				 	$button = $button.'<a class="btn btn-sm btn-danger" title="Delete" onclick="delete_class('."'".$myList->id."'".')"><i class="glyphicon glyphicon-trash"></i></a>';	  
			   }
			}
			
			$row['action'] = $button;
			$data[] = $row;
		}

			$output = array("data" => $data,);
		//output to json format
		echo json_encode($output);
	}

	public function ajax_edit($id)
	{
		$data = $this->tblNetpays->get_by_id($id);
		echo json_encode($data);
	}

	public function ajax_add()
	{	
			$data = array(
			'class_name' => $this->input->post('class'));
			$insert = $this->tblNetpays->save($data);
			echo json_encode(array("status" => TRUE));
	}

	public function ajax_update()
	{
			$data = array(
			'class_name' => $this->input->post('class'));
			$this->tblNetpays->update(array('id' => $this->input->post('id')), $data);
			echo json_encode(array("status" => TRUE));
	}

	public function ajax_delete($id)
	{
			$this->tblNetpays->delete_by_id($id);
			echo json_encode(array("status" => TRUE));
	}
	
	public function importnetpays()
	{
		$currDate  = date("Y-m-d H:i:s");
		$session_data = $this->session->userdata('logged_in');
        $data['addressbook'] = $this->tblNetpays->get_addressbook();
        $data['error'] = '';    //initialize image upload error array to empty
 
        $config['upload_path'] = './uploads/';
        $config['allowed_types'] = 'csv';
        $config['max_size'] = '1000';
 
        $this->load->library('upload', $config); 
 
        // If upload failed, display error
        if (!$this->upload->do_upload()) {
            $data['error'] = $this->upload->display_errors();
 
            $this->load->view('csvindex', $data);
        } else {
            $file_data = $this->upload->data();
            $file_path =  './uploads/'.$file_data['file_name'];
 
            if ($this->csvimport->get_array($file_path)) {
                $csv_array = $this->csvimport->get_array($file_path);
                foreach ($csv_array as $row) {
                    $insert_data = array(
                        'creditor_id'=>$row['creditor_id'],
                        'year'=>$row['year'],
                        'month'=>$row['month'],
                        'amount'=>$row['amount'],
                        'remarks'=>$row['remarks'],
                        'createdby'=>$session_data['id'],
                        'createdt'=>$currDate,
                    );
                    $this->tblNetpays->insert_csv($insert_data);
                }
                $this->session->set_flashdata('success', 'Csv Data Imported Succesfully');
                redirect(base_url().'Netpays?id=ok');
            } else 
                $data['error'] = "Error occured";
                $this->load->view('csvindex', $data);
            } 
    } 
}
