<?php
    defined('BASEPATH') OR exit('No direct script access allowed');

    class Archive_m extends CI_Model {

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

        public function getDatatable(){
            $query = $this->db->query(
                "SELECT * FROM (
                    SELECT 'BOQ / BOM' as tablename, a.boqmcode as dbtable, a.boqmcode as row_name, a.id as tableId, CONCAT(c.firstname, ' ', c.lastname) as archived_by, a.is_archived as is_archived, 'no item name' as itemname, 'boqm' as boqm_table FROM gccmrs.boqm as a
                    LEFT JOIN 
                        gccmaster.tblusers as b ON b.id = a.archived_by
                    LEFT JOIN
                        gccmaster.tblemployees as c ON c.id = b.emp_id
                UNION ALL
                    SELECT 'BOQ / BOM Items' as tablename, b1.boqmcode as dbtable, a1.itemcode as row_name, a1.id as tableId, CONCAT(d1.firstname, ' ', d1.lastname) as archived_by, a1.is_archived as is_archived, a1.item as itemname, 'boqm_item' as boqm_table FROM gccmrs.boqm_item as a1
                    LEFT JOIN
                        gccmrs.boqm as b1 ON b1.id = a1.boqm_id
                    LEFT JOIN 
                        gccmaster.tblusers as c1 ON c1.id = a1.archived_by
                    LEFT JOIN
                        gccmaster.tblemployees as d1 ON d1.id = c1.emp_id
                UNION ALL
                    SELECT 'BOQ / BOM Users' as tablename, b2.boqmcode as dbtable, CONCAT(f2.firstname, ' ', f2.lastname) as row_name, a2.id as tableId, CONCAT(d2.firstname, ' ', d2.lastname) as archived_by, a2.is_archived as is_archived, 'no item name' as itemname, 'boqm_users' as boqm_table FROM gccmrs.boqm_users as a2
                    LEFT JOIN
                        gccmrs.boqm as b2 ON b2.id = a2.boqm_id
                    LEFT JOIN 
                        gccmaster.tblusers as c2 ON c2.id = a2.archived_by
                    LEFT JOIN
                        gccmaster.tblemployees as d2 ON d2.id = c2.emp_id
                    LEFT JOIN 
                        gccmaster.tblusers as e2 ON e2.id = a2.user_id
                    LEFT JOIN
                        gccmaster.tblemployees as f2 ON f2.id = e2.emp_id
                ) as table1 WHERE is_archived = 1"
            );

            return $query->result();
        }

        public function restore(){
            $userId = $this->core_layout->getUserId();
            $result = array();
            $post = $this->input->post();
            $ndata = array();

            if($post['table'] == 'boqm_users' || $post['table'] == 'boqm_item'){
                $boqm_id = $this->getBoqId($post['id'], $post['table'])->boqm_id;
            }else{
                $boqm_id = $post['id'];
            }

            $data = array(
                'is_archived' => 0,
                'archived_by' => 0
            );

            $this->db->where('id', $post['id']);
            $query = $this->db->update($post['table'], $data);

            if($query){
                $ndata["boqm_id"] = $boqm_id;
                $ndata["notification"] = "Archived Successfully Restored";
                $ndata["employee_id"] = $userId;
                $ndata["type"] = 'restore';
                $this->db->insert('boqm_log', $ndata);

                $result['state'] = true;
                $result['msg'] = 'Item Successfully Restored!';
            }else{
                $ndata["boqm_id"] = $boqm_id;
                $ndata["notification"] = "Archived failed to Restore";
                $ndata["employee_id"] = $userId;
                $ndata["type"] = 'restore';
                $this->db->insert('boqm_log', $ndata);

                $result['state'] = false;
                $result['msg'] = 'Item failed to Restore';
            }

            return $result;
        }

        public function getBoqId($id, $table){
            $this->db->select('boqm_id');
            $this->db->where('id', $id);
            $this->db->from($table);
            $query = $this->db->get();

            return $query->row();
        }
    }