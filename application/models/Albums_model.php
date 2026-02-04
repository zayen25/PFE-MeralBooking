<?php

class Albums_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }

    function get_all_Albums($params = array())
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
        $this->db->select("albums.slug,albums.id,albums.title,albums.event_id");
        $this->db->from('albums');
        return $this->db->get()->result_array();
    }
    function get_album_slug($slug)
    {
        $this->db->where('albums.slug', $slug);
        $this->db->select("albums.slug,albums.id,albums.title,albums.event_id");
        $this->db->from('albums');
        return $this->db->get()->result_array();
        
    }
    function add_album($params)
    {
        $this->db->insert('albums',$params);
        return $this->db->insert_id();
    }
    function get_album_by_id($id){
       
        $this->db->select("albums.slug,albums.id,albums.title,albums.event_id");
        $this->db->from('albums');
        $this->db->where("albums.id",$id);
        return $this->db->get()->result_array();
    }
    function update_album($id,$params)
    {
        $this->db->where('id',$id);
        return $this->db->update('albums',$params);
    }
    function delete_album($id)
    {
        return $this->db->delete('albums', ['id' => $id]);
    }
    function get_all_photo($params = array())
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
        $this->db->select("*");
        $this->db->from('photos');
        return $this->db->get()->result_array();
    }
    function add_photo($params)
    {
        $this->db->insert('photos',$params);
        return $this->db->insert_id();
    }
    function get_photo_by_id($id){
       
        $this->db->select("*");
        $this->db->from('photos');
        $this->db->where("photos.id",$id);
        return $this->db->get()->result_array();
    }
    function update_photo($id,$params)
    {
        $this->db->where('id',$id);
        return $this->db->update('photos',$params);
    }
    function delete_photo($id)
    {
        return $this->db->delete('photos', ['id' => $id]);
    }
    
}
