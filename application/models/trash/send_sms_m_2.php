<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class send_sms_m_2 extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function get_groups()
	{
		$this->db->from('tblgroups');
		$query = $this->db->get();
		return $query->result();
	}

	public function save_group($data)
	{
		$this->db->insert('tbltemp2', $data);
		return $this->db->insert_id();
	}

	function table_list_recipient($username)
	{
		$this->db->from('tbltemp2');
		$this->db->where('user = "'.$username.'"');
		$this->db->order_by('id','asc');
		$query = $this->db->get();
		return $query->result();
	}

	public function remove_contact($id)
	{
		$this->db->where('id', $id);
		$this->db->delete('tbltemp2');
	}

	public function remove_all_contact($user)
	{
		$this->db->where('user', $user);
		$this->db->delete('tbltemp2');
	}

	public function save_contact($data)
	{
		$this->db->insert('tbltemp2', $data);
		return $this->db->insert_id();
	}

	public function get_template($id)
	{
		$this->db->from('tbltemplates');
		$this->db->where('id',$id);
		$query = $this->db->get();
		return $query->row();
	}

	function table_list_outbox($username)
	{
		$this->db->from('tblmsgs2');
		$this->db->where('user = "'.$username.'"');
		$this->db->order_by('id','desc');
		$query = $this->db->get();
		return $query->result();
	}

	public function get_recipients($user)
	{
		$this->db->from('tbltemp2');
		$this->db->where('cp_no != ""');
		$this->db->where('user = "'.$user.'"');
		$query = $this->db->get();
		return $query->result();
	}

	public function save_message($data)
	{
		$this->db->insert('tblmsgs2', $data);
		return $this->db->insert_id();
	}

	public function query_status($username)
	{
		$this->db->from('tblmsgs2');
		$this->db->where('status IN ("1", "2", "3", "_")');
		$this->db->where('user = "'.$username.'"');
		$query = $this->db->get();
		return $query->result();
	}

	public function update($where, $data)
	{
		$this->db->update('tblmsgs2', $data, $where);
		return $this->db->affected_rows();
	}

	public function get_message($id)
	{
		$this->db->from('tblmsgs2');
		$this->db->where('id',$id);
		$query = $this->db->get();
		return $query->row();
	}

	public function count_recipients()
	{
		$this->db->from('tbltemp2');
		return $this->db->count_all_results();
	}























	public function get_datatables_recipients($user)
	{
		$this->db->from('tbltemp2');
		$this->db->where('cp_no != ""');
		$this->db->where('user = "'.$user.'"');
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

	

}