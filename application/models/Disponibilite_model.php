<?php

class Disponibilite_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }

    function get_all_disponibilite()
    {
        $this->db->select("*");
        $this->db->from('disponibilite');
        return $this->db->get()->result_array();
    }
    function add_disponibilite($params)
    {
        $this->db->insert('disponibilite',$params);
        return $this->db->insert_id();
    }
    function get_disponibilite_by_id($id){
       
        $this->db->select("*");
        $this->db->from('disponibilite');
        $this->db->where("disponibilite.id",$id);
        return $this->db->get()->result_array();
    }
    function update_disponibilite($id,$params)
    {
        $this->db->where('id',$id);
        return $this->db->update('disponibilite',$params);
    }
    function delete_disponibilite($id)
    {
        return $this->db->delete('disponibilite', ['id' => $id]);
    }

}