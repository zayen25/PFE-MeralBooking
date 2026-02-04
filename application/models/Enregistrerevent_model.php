<?php

class Enregistrerevent_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }

    function get_all_register_event()
    {
        $this->db->select("*");
        $this->db->from('event_register');
        return $this->db->get()->result_array();
    }

}