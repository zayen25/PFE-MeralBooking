<?php

class Video_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }
    /*function get_all_Videos($params = array())
    {
        $this->db->order_by('id', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        return $this->db->get('videos')->result_array();
    }*/
    function get_all_Videos($params = array())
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
        $this->db->select("videos.slug,videos.id,videos.event_id,videos.title,videos.url,videos.description");
        $this->db->from('videos');
        return $this->db->get()->result_array();
    }
    function get_video_slug($slug)
    {
        $this->db->where('videos.slug',$slug);
        $this->db->select("event.title as name,event.datedebut as datedebut,event.datefin as datefin,event.lieu as lieu,event.description as description,videos.id,videos.title,videos.url,videos.description,videos.slug");
        $this->db->from('videos');
        $this->db->join('event', 'event.id = videos.event_id');
        return $this->db->get()->row_array();
    }
    function add_video($params)
    {
        $this->db->insert('videos',$params);
        return $this->db->insert_id();
    }
    function get_video_by_id($id){
       
        $this->db->select("*");
        $this->db->from('videos');
        $this->db->where("videos.id",$id);
        return $this->db->get()->result_array();
    }
    function update_video($id,$params)
    {
        $this->db->where('id',$id);
        return $this->db->update('videos',$params);
    }
    function delete_video($id)
    {
        return $this->db->delete('videos', ['id' => $id]);
    }



}