<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Inventoryitems extends CI_Controller {
	private $inventoryItemTable = "gccmrs.inventoryitems";
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Inventoryitems_m','tblInventoryitems');
		$this->load->model('Sub_cat_m','tblSubcat');
		$this->load->model('Uom_m','tblUom');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
	}
 

public function index()
	{
		if($this->session->userdata('logged_in'))
	    {
			$this->core_layout->setPageIdentifier("mf_items");
	      	$session_data = $this->session->userdata('logged_in');
	     	$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
	      	$data['privileges'] = $session_data['privileges'];
	      	$data['group_id'] = $session_data['group_id'];
	      	$data['id'] = $session_data['id'];
 	      	$privileges = $session_data['privileges'];
	      	$viewpage = "";
	      	for ($i=0; $i<sizeof($privileges); $i++) {
	      		if ($privileges[$i]->privilege_name == "Inventoryitems_view") {
			    	$viewpage = TRUE;
				}
		    }
		    if ($viewpage) {
		    	$datas['subcat'] = $this->tblSubcat->get_datatables();
		    	$datas['uom'] = $this->tblUom->get_datatables();
		    	$datas['companies'] = $this->tblUom->get_company();
		    	$this->load->view('templates/header');
			  	$this->load->view('templates/nav', $data);	
			  	//$this->load->view('Inventoryitems_v',$datas);
			  	$this->load->view('items_v',$datas);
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

	public function logout()
	{
		$this->session->unset_userdata('logged_in');
		session_destroy();
		redirect('login', 'refresh');
	}

	
	public function ajax_list_old() 
	{
		$session_data = $this->session->userdata('logged_in');
		$list = $this->tblInventoryitems->get_datatables();
		$data = array();
		foreach ($list as $myList)
		{
			$row = array();
			$row[] = $myList->stockCode;
			$getCat;
			if($myList->cat==""){
			$getCat="";
			}else{
				$getCat=$myList->cat."-";
			$row[] = $getCat.''.$myList->barcode;//BARCODE OR ITEMCODE
			$row[] = $myList->description;
			$row[] = $myList->uom;
			$row[] = $myList->unitprice;//$myList->non_stock;
			//$row[] = $myList->cat.'-'.$myList->subcat;
			$privileges = $session_data['privileges'];
			$button = '';

		    for ($i=0; $i<sizeof($privileges); $i++) { 
               if ($privileges[$i]->privilege_name == "Inventoryitems_edit") 
               {
					 $button = $button.'<a class="btn btn-sm btn-primary" title="Edit" onclick="edit_Inventoryitems('."'".$myList->id."'".')"><i class="glyphicon glyphicon-pencil"></i></a>';		
			   } else if ($privileges[$i]->privilege_name == "Inventoryitems_delete"){
				 	$button = $button.'<a class="btn btn-sm btn-danger" title="Delete" onclick="delete_Inventoryitems('."'".$myList->id."'".')"><i class="glyphicon glyphicon-trash"></i></a>';	  
			   }
			}			
			$row[] = $button;
			$row[] = substr($myList->stockCode,0,3);
			$data[] = $row;
		}
		$row[] = $button;
		$output = array(
		 	"data" => $data,
		);
		//output to json format
		echo json_encode($output);
	}
	}	


	public function ajax_list() 
	{
		$list = $this->tblInventoryitems->get_datatables();
		$data = array();
		
		foreach($list as $myList)
		{				  
			$row[] = $myList->inventorycode;
			$row[] = $myList->barcode;
			$row[] = $myList->item_description;
			$row[] = $myList->uom;
			$row[] = $myList->non_stock;
			$row[] = $myList->item_category;
			
			$row[] = '<a class="btn btn-sm btn-primary" title="Edit" onclick="edit_Inventoryitems('."'".$myList->id."'".')"><i class="glyphicon glyphicon-pencil"></i></a>
			<a class="btn btn-sm btn-danger" title="Delete" onclick="delete_Inventoryitems('."'".$myList->id."'".')"><i class="glyphicon glyphicon-trash"></i></a>';		  
			$data[] = $row;
		}
		
		$output = array(
						"data" => $data,
				);
		//output to json format
		echo json_encode($output);
	}

	public function list_all_items() 
	{
		$session_data = $this->session->userdata('logged_in');
		$list = $this->tblInventoryitems->get_all_items();
		$data = array();
		foreach ($list as $myList)
		{
			$row = array();
			$row[] = $myList->uom;		
			$row[] = $myList->item_description;
			$row[] = $myList->inventorycode;
			$row[] = $myList->company;
			$privileges = $session_data['privileges'];
			$button = '';
		    for ($i=0; $i<sizeof($privileges); $i++)
		    { 
               if ($privileges[$i]->privilege_name == "Inventoryitems_edit") 
               {
				 $button = $button.'<a class="btn btn-sm btn-primary" title="Edit" onclick="edit_Inventoryitems('."'".$myList->id."'".')"><i class="glyphicon glyphicon-pencil"></i></a>';		
			   } else if ($privileges[$i]->privilege_name == "Inventoryitems_delete"){
				 	$button = $button.'<a class="btn btn-sm btn-danger" title="Delete" onclick="delete_Inventoryitems('."'".$myList->id."'".')"><i class="glyphicon glyphicon-trash"></i></a>';	  
			   }
			}			
			$row[] = $button;
			//$row[] = substr($myList->stockCode,0,3);
			$data[] = $row;
		}
		$row[] = $button;
		$output = array(
		 	"data" => $data,
		);
		//output to json format
		echo json_encode($output);
	}

	public function ajax_list_querybuilder() 
	{
		$query = $this->input->post('query');
		$list = $this->tblInventoryitems->get_query_builder_result($query);	
		$data = array();
		$no = "";
		
		foreach($list as $myList) {
			$no++;
				  
			$row[] = $myList->inventorycode;
			$row[] = $myList->barcode;
			$row[] = $myList->item_description;
			$row[] = $myList->uom;
			$row[] = $myList->non_stock;
			$row[] = $myList->item_category;
			
			$row[] = '<a class="btn btn-sm btn-primary" title="Edit" onclick="edit_Inventoryitems('."'".$myList->id."'".')"><i class="glyphicon glyphicon-pencil"></i></a>
			<a class="btn btn-sm btn-danger" title="Delete" onclick="delete_Inventoryitems('."'".$myList->id."'".')"><i class="glyphicon glyphicon-trash"></i></a>';		  
			$data[] = $row;
		}
		
		$output = array(
						"data" => $data,
				);
		//output to json format
		echo json_encode($output);
	}

	public function ajax_edit($id)
	{
		$data = $this->tblInventoryitems->get_by_id($id);
		echo json_encode($data);
	}

	public function count_items(){
        $count_items = $this->tblInventoryitems->Items();
        echo json_encode($count_items);  
    }

	public function ajax_add()
	{	

		$refno = $this->generateReferenceNumber($this->input->post('items_cat'));
		
		$v=str_pad($refno, 2, "0", STR_PAD_LEFT);
			$data = array(
			'inventorycode' => $this->input->post('item_code'),
			'item_description' => $this->input->post('item_description'),
			'uom' => $this->input->post('uom'),
			);
			$insert = $this->tblInventoryitems->save($data);

			$getItem = $this->tblInventoryitems->get_by_grp(substr($this->input->post('inventorycode'), 0,3));
			//echo substr($this->input->post('inventorycode'), 0,3);
			$Itemdata = array();
			$ic=null;
			$iid=null;
				foreach($getItem as $i) {
					$row = array();
					$row[] = substr($i->stockCode, 0,3);
					$row[] = $i->id;
					$ic=$i->stockCode;
					$iid=$i->id;

					$Itemdata[] = $row;
				}
			echo json_encode(array("status" => TRUE,"inventorycode"=>$getItem,"item_ID"=>$getItem,"itemData"=>$Itemdata));
	}

	function generateReferenceNumber($item_cat)
    {        
        $x=1;     
        $data = $this->tblInventoryitems->get_subcat($item_cat);  
        $arr2 = [$data];
      
      	 $catHighval;
      	 $catval = array();
      	foreach($data as $sc) {
			$catval[] = $sc->subcat;
			$catHighval= max($catval);
	   	}
		$arr = end($data);
		$count=count($arr);

        if(empty($data) ){        	
        	//echo"null";
			return ($x);
        }else{
        	//echo "not null";
        	$y = $catHighval+$x;
        	$v=str_pad($y, 2, "0", STR_PAD_LEFT);
        	//echo $v;
        	return ($v);
        }
    }

	public function ajax_update()
	{
		$refno = $this->generateReferenceNumber($this->input->post('items_cat'));

		$a = $this->input->post('items_cat');
		
		$v=str_pad($refno, 2, "0", STR_PAD_LEFT);			
		$data = array();
			/*$data = array(
			'description' => $this->input->post('item_description'),
			'uom' => $this->input->post('uom'),
			'unitprice' => $this->input->post('non_stock'),
			'image' => $this->input->post('stock_level')
			);
		*/

		// if($a==null){
		// 		$data = array(
		// 		'description' => $this->input->post('item_description'),
		// 		'uom' => $this->input->post('uom'),
		// 		'unitprice' => $this->input->post('non_stock'),
		// 		'image' => $this->input->post('stock_level')
		// 		);
		// }else{
		// 	$data = array(
		// 	'stockCode' => $this->input->post('items_cat'),
		// 	'barcode' => $v,
		// 	'description' => $this->input->post('item_description'),
		// 	'uom' => $this->input->post('uom'),
		// 	'unitprice' => $this->input->post('non_stock'),
		// 	'image' => $this->input->post('stock_level'),
		// 	'subcat'=>$v,
		// 	'cat' => $this->input->post('items_cat'),
		// 	);
		// }

		$data = array(
			'item_description' => $this->input->post('item_description'),
			'uom' => $this->input->post('uom'),
			'inventorycode' => $this->input->post('item_code'),
			'company' => $this->input->post('company'),
			);
			$this->tblInventoryitems->update(array('id' => $this->input->post('id')), $data);
			echo json_encode(array("status" => TRUE));
	}


	public function ajax_delete($id)
	{
			$this->tblInventoryitems->delete_by_id($id);
			echo json_encode(array("status" => TRUE));
	}

	public function get_data_by_grp($id)
    {
        $data = $this->tblInventoryitems->get_by_grp($id);
        echo json_encode($data);
    }
    
    /*public function searchitem($item) 
	{
		$i = str_replace("%20"," ",$item);
		$list = $this->tblInventoryitems->search_item($i);	
		$data = array();		
		foreach($list as $myList) {		
			$row = array();		  
			$row[] = $myList->item_description;
			$row[] = $myList->uom;			
			$row[] = '<a class="btn btn-sm btn-success" title="Select" id="id_'.$myList->id.'" onclick="get_item('."'".$myList->id."','".$myList->inventorycode."'".')">ADD</a>';		
			$row[] = $myList->inventorycode;			  
			$data[] = $row;
		}		
		$output = array(
			"data" => $data,
		);
		echo json_encode($output);
	}*/

	public function searchitem()
    {
        $term = $this->input->post('term', TRUE);
        $this->tblInventoryitems->search_item($term);
    }

    public function searchitem2()
    {
        $list = $this->tblInventoryitems->get_datatables2();
        echo json_encode($list);
	}
	
	public function get_current_select2($id=null){
		$data = $this->tblInventoryitems->getCurrentSelect2($id);
		echo json_encode($data);
	}

	public function get_item_select2_data(){
		$data = $this->tblInventoryitems->getItemSelect2Data();
        $this->output
			->set_content_type('json')
			->set_output(json_encode($data));
	}
}
