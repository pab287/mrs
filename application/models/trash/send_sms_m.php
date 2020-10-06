<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class send_sms_m extends CI_Model {

	var $table = 'tblpersons';
	var $table2 = 'tblmsgs';

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function get_voters_with_cp()
	{
		$this->db->from($this->table);
		$this->db->where('cp_no != ""');
		$query = $this->db->get();
		return $query->result();
	}

	public function get_voters_with_cp_managers()
	{
		$this->db->from($this->table);
		$this->db->where('cp_no != ""');
		$this->db->where('group_id = 2');
		$query = $this->db->get();
		return $query->result();
	}

	public function get_voters_with_cp_programmers()
	{
		$this->db->from($this->table);
		$this->db->where('cp_no != ""');
		$this->db->where('group_id = 3');
		$query = $this->db->get();
		return $query->result();
	}

	public function save($data)
	{
		$this->db->insert($this->table2, $data);
		return $this->db->insert_id();
	}

	public function update($where, $data)
	{
		$this->db->update($this->table2, $data, $where);
		return $this->db->affected_rows();
	}

	public function query_status($username)
	{
		$this->db->from($this->table2);
		$this->db->where('status IN ("1", "2", "3", "_")');
		$this->db->where('user = "'.$username.'"');
		$query = $this->db->get();
		return $query->result();
	}

	function table_list($username)
	{
		$this->db->from($this->table2);
		$this->db->where('user = "'.$username.'"');
		$this->db->order_by('id','desc');
		$query = $this->db->get();
		return $query->result();
	}

	function table_list_temp($username)
	{
		$this->db->from('tbltemp');
		$this->db->where('user = "'.$username.'"');
		$this->db->order_by('id','asc');
		$query = $this->db->get();
		return $query->result();
	}

	function get_addressbook() {     
        $query = $this->db->get('tbltemp'); // 'employees' <------- db table name
        if ($query->num_rows() > 0) {
            return $query->result_array();
        } else {
            return FALSE;
        }
    }
     
    function insert_csv($data) {
        $this->db->insert('tbltemp', $data);
    }

    public function delete_temp($user)
	{
		$this->db->where('user', $user);
		$this->db->delete('tbltemp');
	}

	public function get_recipients($user)
	{
		$this->db->from('tbltemp');
		$this->db->where('cp_no != ""');
		$this->db->where('user = "'.$user.'"');
		$query = $this->db->get();
		return $query->result();
	}

	public function remove_contact($id)
	{
		$this->db->where('id', $id);
		$this->db->delete('tbltemp');
	}

}