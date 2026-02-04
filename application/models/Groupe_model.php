<?php

class Groupe_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }
    function get_all_groupe($params = array())
    {
        $this->db->order_by('id', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        return $this->db->get('groupe')->result_array();
    }
    function get_groupe_id($id)
    {
        $this->db->where('groupe.id',$id);
        $this->db->select("discussion.id,discussion.group_id,discussion.sender_id,discussion.message as message,discussion.date as date,users.id,users.first_name as firstname,users.last_name as lastname,users.photo as photo, groupe.id,groupe.name as groupename,groupe_users.id,groupe_users.group_id,groupe_users.user_id");
        $this->db->from('groupe_users');
        $this->db->join('groupe', 'groupe_users.group_id =groupe.id');
        $this->db->join('users', 'users.id =groupe_users.user_id');
        $this->db->join('discussion', 'discussion.group_id =groupe.id');
        return $this->db->get()->result_array();
    }
    function get_discussion($id)
    {
        $this->db->where('groupe.id',$id);
        $this->db->select("groupe.id,users.id,users.first_name as firstname,users.last_name as lastname,users.photo as photo,discussion.id,discussion.group_id,discussion.sender_id,discussion.message,discussion.date,discussion.deleted");
        $this->db->from('discussion');
        $this->db->join('users', 'users.id = discussion.sender_id');
        $this->db->join('groupe', 'discussion.group_id =groupe.id');
        return $this->db->get()->result_array();
    }
    function get_member_groupe($id)
    {
        $this->db->where('groupe.id',$id);
        $this->db->select("groupe_users.user_id,users.first_name as first_name,users.last_name as last_name,users.photo as photo");
        $this->db->from('groupe_users');
        $this->db->join('users', 'groupe_users.user_id = users.id');
        $this->db->join('groupe', 'groupe_users.group_id =groupe.id');
        return $this->db->get()->result_array();
    }
    function get_groupe_name($id)
    {
        $this->db->select("groupe.id,groupe.name as name");
        $this->db->from('groupe');
        $this->db->where("groupe.id",$id);
        return $this->db->get()->row_array();
    }
    function get_groupe_by_user_id($id)
    {
        $this->db->select('groupe.name as name,groupe_users.user_id');
        $this->db->from('groupe_users');
        $this->db->where("groupe_users.id",$id);
        $this->db->join('groupe', 'groupe_users.group_id = groupe.id');
        return $this->db->get()->result_array();
    }
    function add_group($params)
    {
        $this->db->insert('groupe',$params);
        return $this->db->insert_id();
    }
    function get_groupe_by_id($id){
       
        $this->db->select("*");
        $this->db->from('groupe');
        $this->db->where("groupe.id",$id);
        return $this->db->get()->result_array();
    }
    function update_groupe($id,$params)
    {
        $this->db->where('id',$id);
        return $this->db->update('groupe',$params);
    }
    function delete_groupe($id)
    {
        return $this->db->delete('groupe', ['id' => $id]);
    }
    function get_user_by_id($id)
    {
        $this->db->select("*");
        $this->db->from('users');
        $this->db->where("users.id >",$id);
        return $this->db->get()->result_array();

    }
    function add_user_groupe($data)
    {
        $this->db->insert('groupe_users',$data);
        return $this->db->insert_id();
    }
    function get_last_id()
    {
        $this->db->select("MAX(groupe.id) as id");
        $this->db->from('groupe');
        $this->db->limit(1);
        $query = $this->db->get();
        if($query->num_rows() == 1){
            return $query->row();
        }else{

            return false;
        }
    }
    function add_message($params)
    {
        $this->db->insert('discussion',$params);
        return $this->db->insert_id();
    }
    function get_groupe_id_chat($id)
    {
        $this->db->select('*');
        $this->db->from('groupe');
        $this->db->where("groupe.id",$id);
        $this->db->limit(1);
        $query = $this->db->get();
        if($query->num_rows() == 1){
            return $query->row();
        }else{

            return false;
        }
    }





}