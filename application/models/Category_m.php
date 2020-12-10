
<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Category_m extends CI_Model {
	var $table = 'gccmrs.itemcategory';
	public function __construct(){
		parent::__construct();
		$this->load->database();
    }

    function getSelect2Category(){
		$arrData = array();
		$data = array();
		$get = $this->input->get();
		
		$this->db->from($this->table);
		if(isset($get["term"]) && $get["term"]){
			$this->db->like("code", $get["term"], "both");
			$this->db->like("description", $get["term"], "both");
		}
		$this->db->order_by("description", "ASC");
		$query = $this->db->get();

		if($query->num_rows() > 0){
			foreach($query->result() as $rs){
				$row = array();
				$row["id"] = $rs->description;
				$row["text"] = $rs->description;
				$row["category_id"] = $rs->id;
				$data[] = $row;
			}
		}
		
		$arrData["results"] = $data;
		return $arrData;
	}
}