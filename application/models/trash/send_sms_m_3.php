<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class send_sms_m_3 extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	function table_list_recipient($username)
	{
		$this->db->from('tbltemp3');
		$this->db->where('user = "'.$username.'"');
		$this->db->order_by('id','asc');
		$query = $this->db->get();
		return $query->result();
	}

	public function remove_contact($id)
	{
		$this->db->where('id', $id);
		$this->db->delete('tbltemp3');
	}

	public function remove_all_contact($user)
	{
		$this->db->where('user', $user);
		$this->db->delete('tbltemp3');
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
		$this->db->from('tblmsgs3');
		$this->db->where('user = "'.$username.'"');
		$this->db->order_by('id','desc');
		$query = $this->db->get();
		return $query->result();
	}

	public function get_recipients($user)
	{
		$this->db->from('tbltemp3');
		$this->db->where('cp_no != ""');
		$this->db->where('user = "'.$user.'"');
		$query = $this->db->get();
		return $query->result();
	}

	public function save_message($data)
	{
		$this->db->insert('tblmsgs3', $data);
		return $this->db->insert_id();
	}

	public function query_status($username)
	{
		$this->db->from('tblmsgs3');
		$this->db->where('status IN ("1", "2", "3", "_")');
		$this->db->where('user = "'.$username.'"');
		$query = $this->db->get();
		return $query->result();
	}

	public function update($where, $data)
	{
		$this->db->update('tblmsgs3', $data, $where);
		return $this->db->affected_rows();
	}

	public function get_message($id)
	{
		$this->db->from('tblmsgs3');
		$this->db->where('id',$id);
		$query = $this->db->get();
		return $query->row();
	}

	public function count_recipients()
	{
		$this->db->from('tbltemp3');
		return $this->db->count_all_results();
	}

    function insert_csv($data) {
        $this->db->insert('tbltemp3', $data);
    }
}