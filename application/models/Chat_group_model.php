<?php

class Chat_group_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }

    function get_all_Chats($params = array())
    {
        $this->db->order_by('id', 'desc');
        if (isset($params) && !empty($params)) {
            $this->db->limit($params['limit'], $params['offset']);
        }
        $this->db->select("users.first_name as firstname,users.last_name as lastname, users.photo as photo, groupe.name,groupe_users.id,groupe_users.group_id,groupe_users.user_id");
        $this->db->from('groupe_users');
        $this->db->join('users', 'users.id = groupe_users.user_id');
        $this->db->join('groupe', 'groupe.id = groupe_users.group_id');
        return $this->db->get()->result_array();
    }



}