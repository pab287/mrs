<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Project_m extends CI_Model {

	var $table = 'project';
	var $column = array('id','department_desc','department_code');
	var $order = array('id' => 'department_desc');

	private $privilegeNames = array();
	private $sessionId = 0;

	public function __construct()
	{
		parent::__construct();
		$this->load->database();

		$session_data = $this->session->userdata('logged_in');
		if($session_data){
			$this->sessionId = $session_data["id"];
			$privileges = $session_data['privileges'];
			if($privileges){
				foreach($privileges as $priv){ $this->privilegeNames[] = $priv->privilege_name; }
			}
		}
	}

	private function _get_datatables_query()
	{
		
		$this->db->from($this->table);

		$i = 0;
	
		foreach ($this->column as $item) 
		{
			if($_POST['search']['value'])
				($i===0) ? $this->db->like($item, $_POST['search']['value']) : $this->db->or_like($item, $_POST['search']['value']);
			$column[$i] = $item;
			$i++;
		}
		
		if(isset($_POST['order']))
		{
			$this->db->order_by($column[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
		} 
		else if(isset($this->order))
		{
			$order = $this->order;
			$this->db->order_by(key($order), $order[key($order)]);
		}
	}

	function get_datatables()
	{
		$query = $this->db->query('SELECT * FROM project ORDER BY id ASC'); //$this->db->get();
		return $query->result();
	}

	function getSelect2Project(){
		$arrData = array();
		$data = array();
		$get = $this->input->get();

		$this->db->select("*");
		$this->db->from($this->table." as a");
		if(isset($get["term"]) && $get["term"]){
			$this->db->like("a.desc", $get["term"], "both");
		}
		$this->db->order_by("a.id", "ASC");
		$query = $this->db->get();

		if($query->num_rows() > 0){
			foreach($query->result() as $rs){
				$row = array();
				$row["id"] = $rs->code;
				$row["text"] = $rs->desc;
				$data[] = $row;
			}
		}
		$data[] = array("id"=>"other", "text"=>"other");
		
		$arrData["results"] = $data;
		return $arrData;
	}

	function count_filtered()
	{
		$this->_get_datatables_query();
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all()
	{
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}

	public function get_by_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('id',$id);
		$query = $this->db->get();

		return $query->row();
	}

	public function save($data)
	{
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}

	public function update($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}

	public function delete_by_id($id)
	{
		$this->db->where('id', $id);
		$this->db->delete($this->table);
	}

	function get_query_builder_result($qry)
	{
		$this->db->from($this->table);
		$this->db->where($qry);
		$this->db->order_by('id','asc');
		$query = $this->db->get();
		return $query->result();
	}

	function count_filtered_qb($qry)
	{
		$this->_get_datatables_query_qb();
		$this->db->where($qry);
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all_qb($qry)
	{
		$this->db->from($this->table);
		$this->db->where($qry);
		return $this->db->count_all_results();
	}

	public function get_all_project(){
		$userId = $this->core_layout->getUserId();
		$this->db->from($this->table.' a');
		
		if(in_array('admin_canvassing', $this->privilegeNames) === false){
			$this->db->join('mrshead b', 'b.project = a.code', 'LEFT');
			$this->db->join('boqm_users c', 'c.boqm_id = b.boqm_id AND c.is_archived = 0', 'LEFT');

			$this->db->where('b.created_by', $this->sessionId);
			$this->db->or_where('c.user_id', $userId);

			$this->db->group_by('a.id');
		}
		
		$this->db->order_by("desc", "ASC");
		$query = $this->db->get();
		
		if($query->num_rows() > 0){
			return $query->result();
		}else{
			return false;
		}
	}
}