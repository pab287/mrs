<?php
    defined('BASEPATH') OR exit('No direct script access allowed');

    class Telegram_m extends CI_Model {

        private $privilegeNames = array();
        private $sessionId = 0;

        public function __construct(){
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

        public function get_all_items(){
            $this->db->from('telegram_config');
            $this->db->where('is_archived', 0);

            $query = $this->db->get();
            return $query->result();
        }

        public function save(){
            $result = array();
            $post = $this->input->post();
            $userId = $this->core_layout->getUserId();

            $data = array(
                'module' => ucwords($post['module']),
                'chat_id' => $post['chat_id'],
                'telegram_token_id' => $post['telegram_token_id'],
                'created_by' => $userId,
            );

            $query = $this->db->insert('gccmrs.telegram_config', $data);
            if($query){
                $result['state'] = true;
                $result['msg'] = 'New Telegram Configuration Successfully Added!';
            }else{
                $result['state'] = false;
                $result['msg'] = 'Failed to add new telegram configuration';
            }

            return $result;
        }

        public function archive(){
            $result = array();
            $post = $this->input->post();

            $userId = $this->core_layout->getUserId();

            $data = array(
                'is_archived' => 1,
                'archived_by' => $userId,
            );
            $this->db->where('id', $post['id']);
            $query = $this->db->update('gccmrs.telegram_config', $data);
            if($query){
                $result['state'] = true;
                $result['msg'] = 'Successfully archived configuration';
            }else{
                $result['state'] = false;
                $result['msg'] = 'Failed to archive configuration';
            }

            return $result;
        }

        public function getConfig($id){
            $this->db->where('id', $id);
            $this->db->from("gccmrs.telegram_config");

            $query = $this->db->get();
            return $query->row();
        }

        public function update(){
            $result = array();
            $post = $this->input->post();

            $data = array(
                'module' => $post['module'],
                'chat_id' => $post['chat_id'],
                'telegram_token_id' => $post['telegram_token_id'],
            );

            $this->db->where('id', $post['id']);
            $query = $this->db->update('gccmrs.telegram_config', $data);

            if($query){
                $result['state'] = true;
                $result['msg'] = 'Telegram Configuration Successfully Updated!';
            }else{
                $result['state'] = false;
                $result['msg'] = 'Failed to update telegram configuration';
            }

            return $result;
        }
    }