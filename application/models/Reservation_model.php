<?php

class Reservation_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }


    function get_all_Reservation($params = array())
    {
        $this->db->order_by('id', 'desc');
        if (isset($params) && !empty($params)) {
            $this->db->limit($params['limit'], $params['offset']);
        }
        $this->db->select("*");
        $this->db->from('reservation');
        return $this->db->get()->result_array();
    }
    function get_all_detailsReservation($params = array())
    {
        $this->db->order_by('id', 'desc');
        if (isset($params) && !empty($params)) {
            $this->db->limit($params['limit'], $params['offset']);
        }
        $this->db->select("*");
        $this->db->from('detail_reservation');
        return $this->db->get()->result_array();
    }
    function add_detailreservation($params)
    {
        $this->db->insert('detail_reservation',$params);
        return $this->db->insert_id();
    }
    function add_reservation($date)
    {
        $this->db->insert('reservation',$date);
        return $this->db->insert_id();
    }
    function get_last_reservationid()
    {
        $this->db->select("MAX(reservation.id) as id");
        $this->db->from('reservation');
        $this->db->limit(1);
        $query = $this->db->get();
        if($query->num_rows() == 1){
            return $query->row();
        }else{

            return false;
        }
    }
    function get_reservation_by_id($id){
       
        $this->db->select("*");
        $this->db->from('reservation');
        $this->db->where("reservation.id",$id);
        return $this->db->get()->result_array();
    }
    function update_reservation($id,$params)
    {
        $this->db->where('id',$id);
        return $this->db->update('reservation',$params);
    }
    function get_detail_reservation_by_id($id){
       
        $this->db->select("*");
        $this->db->from('detail_reservation');
        $this->db->where("detail_reservation.id",$id);
        return $this->db->get()->result_array();
    }
    function update_detail_reservation($id,$params)
    {
        $this->db->where('id',$id);
        return $this->db->update('detail_reservation',$params);
    }
    function delete_reservation($id)
    {
        return $this->db->delete('reservation', ['id' => $id]);
    }
    function delete_detailreservation($id)
    {
        return $this->db->delete('detail_reservation', ['id' => $id]);
    }






}