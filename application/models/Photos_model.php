<?php

class Photos_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }

    function get_all_photos($params = array())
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
        $this->db->select("photos.id,photos.name,photos.album_id");
        $this->db->from('photos');
        $this->db->join('albums', 'albums.id = photos.album_id');
        return $this->db->get()->result_array();
    }

    function get_all_photos_by_album_id($album_id){
       
        $this->db->select("photos.id,photos.name as name,photos.album_id");
        $this->db->from('photos');
        $this->db->join('albums', 'albums.id = photos.album_id');
        $this->db->where("photos.album_id",$album_id);
        return $this->db->get()->result_array();
    }
}
