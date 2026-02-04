<?php

class User_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }
    function loginUser($data)
    {
        $this->db->select('*');
        $this->db->where('MR',$data['MR']);
        $this->db->where('password',$data['password']);
        $this->db->from('users');
        $this->db->limit(1);
        $query = $this->db->get();
        if($query->num_rows() == 1){
            return $query->row();
        }else{

            return false;
        }
    }
    function get_all_users()
    {
        $this->db->order_by('id', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        return $this->db->get('users')->result_array();

    }
    function get_user_by_id($id){
       
        $this->db->select("*");
        $this->db->from('users');
        $this->db->where("users.id",$id);
        return $this->db->get()->result_array();
    }
    function update_user($id,$params)
    {
        $this->db->where('id',$id);
        return $this->db->update('users',$params);
    }
    function delete_user($id)
    {
        return $this->db->delete('users', ['id' => $id]);
    }









}