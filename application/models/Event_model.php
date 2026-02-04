<?php

class Event_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }
    function get_all_Events($params = array())
    {
        $this->db->order_by('id', 'desc');
        if (isset($params) && !empty($params) &&  isset($params['limit']) && isset($params['offset'])) {
            $this->db->limit($params['limit'], $params['offset']);
        }
        if (isset($params) && !empty($params) &&  isset($params['limit'])) {
            $this->db->limit($params['limit']);
        }
        if (isset($params) && !empty($params) && isset($params['where'])) {
            $this->db->where($params['where']);
        }
        if (isset($params) && !empty($params) && isset($params['wherein']) && isset($params['whereinfield'])) {
            $this->db->where_in($params['whereinfield'], $params['wherein']);
        }
        if (isset($params) && !empty($params) && isset($params['strwhere'])) {
            $this->db->where($params['strwhere']);
        }
        return $this->db->get('event')->result_array();
    }
    function get_event_slug($slug)
    {
        $this->db->where('event.slug',$slug);
        $this->db->select("*");
        $this->db->from('event');
        return $this->db->get()->row_array();
    }
    function add_event($params)
    {
        $this->db->insert('event',$params);
        return $this->db->insert_id();
    }
    function get_event_by_id($id){
       
        $this->db->select("*");
        $this->db->from('event');
        $this->db->where("event.id",$id);
        return $this->db->get()->result_array();
    }
    function update_event($id,$params)
    {
        $this->db->where('id',$id);
        return $this->db->update('event',$params);
    }
    function delete_event($id)
    {
        return $this->db->delete('event', ['id' => $id]);
    }
    function get_eventid($slug)
    {
        $this->db->select('*');
        $this->db->where('event.slug',$slug);
        $this->db->from('event');
        $this->db->limit(1);
        $query = $this->db->get();
        if($query->num_rows() == 1){
            return $query->row();
        }else{

            return false;
        }
    }
    function Enregistrer_event($params)
    {
        $this->db->insert('event_register',$params);
        return $this->db->insert_id();
    }


}