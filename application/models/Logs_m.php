<?php
    defined('BASEPATH') OR exit('No direct script access allowed');

    class Logs_m extends CI_Model {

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
                    SELECT 'BOQ / BOM' as tablename, b.boqmcode as dbtable, a.notification as message, a.type as action, DATE_FORMAT(a.created_at, '%b %d, %Y %r') as created_date, a.created_at as temp_date, CONCAT(d.firstname, ' ', d.lastname) as created_by FROM gccmrs.boqm_log as a
                    LEFT JOIN
                        boqm as b ON b.id = a.boqm_id
                    LEFT JOIN 
                        gccmaster.tblusers as c ON c.id = a.employee_id
                    LEFT JOIN
                        gccmaster.tblemployees as d ON d.id = c.emp_id
                UNION ALL
                    SELECT 'Purchase Order' as tablename, d1.prno as dbtable, a1.msg as message, a1.action as action, DATE_FORMAT(a1.created_at, '%b %d, %Y %r') as created_date, a1.created_at as temp_date, CONCAT(c1.firstname, ' ', c1.lastname) as created_by FROM gccmrs.po_logs as a1
                    LEFT JOIN 
                        gccmaster.tblusers as b1 ON b1.id = a1.user_id
                    LEFT JOIN
                        gccmaster.tblemployees as c1 ON c1.id = b1.emp_id
                    LEFT JOIN
                        gccmrs.pr_head as d1 ON d1.id = a1.po_id
                UNION ALL
                    SELECT 'Privilege' as tablename, 'privilege' as dbtable, a2.msg as message, a2.type as action, DATE_FORMAT(a2.created_dt, '%b %d, %Y %r') as created_date, a2.created_dt as temp_date, CONCAT(c2.firstname, ' ', c2.lastname) as created_by FROM gccmrs.privilege_logs as a2
                    LEFT JOIN 
                        gccmaster.tblusers as b2 ON b2.id = a2.created_by
                    LEFT JOIN
                        gccmaster.tblemployees as c2 ON c2.id = b2.emp_id
                UNION ALL
                    SELECT 'Request Item' as tablename, b3.mrsnumber as dbtable, a3.notification as message, a3.type as action,  DATE_FORMAT(a3.created_at, '%b %d, %Y %r') as created_date, a3.created_at as temp_date, CONCAT(c3.firstname, ' ', c3.lastname) as created_by FROM gccmrs.request_item_log as a3
                    LEFT JOIN
                        gccmrs.mrshead as b3 ON b3.id = a3.mrshead_id
                    LEFT JOIN
                        gccmaster.tblemployees as c3 ON c3.id = a3.employee_id
                UNION ALL
                    SELECT a4.module as tablename, 'masterfile' as dbtable, a4.msg as message, a4.type as action, DATE_FORMAT(a4.created_at, '%b %d, %Y %r') as created_date, a4.created_at as temp_date, CONCAT(c4.firstname, ' ', c4.lastname) as created_by FROM gccmrs.masterfile_logs as a4
                    LEFT JOIN 
                        gccmaster.tblusers as b4 ON b4.id = a4.created_by
                    LEFT JOIN
                        gccmaster.tblemployees as c4 ON c4.id = b4.emp_id
                ) as table1 ORDER BY temp_date DESC"
            );

            return $query->result();
        }
    }