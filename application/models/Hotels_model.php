<?php

class Hotels_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }

    function get_all_Hotles($params = array())
    {
        $this->db->order_by('id', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        return $this->db->get('hotels')->result_array();
    }
    function get_descriptionhotels_slug($slug)
    {
        $this->db->where('hotels.slug',$slug);
        $this->db->select("produits.price as price,produits.description as description,disponibilite.id,disponibilite.datedebut as debut,disponibilite.datefin as fin,disponibilite.nuites as nuites,disponibilite.nb_personne as nb_personne,disponibilite.consommation as consommation,disponibilite.affectation_id,disponibilite.slug,hotels.id,hotels.name as name,hotels.photo as photo,hotels.slug,affectation.id,affectation.produit_id,affectation.hotel_id");
        $this->db->from('affectation');
        $this->db->join('hotels', 'affectation.hotel_id =hotels.id');
        $this->db->join('disponibilite', 'affectation.id =disponibilite.affectation_id');
        $this->db->join('produits', 'affectation.produit_id =produits.id');
        return $this->db->get()->row_array();
    }
    function add_hotel($params)
    {
        $this->db->insert('hotels',$params);
        return $this->db->insert_id();
    }
    function get_hotel_by_id($id){
       
        $this->db->select("*");
        $this->db->from('hotels');
        $this->db->where("hotels.id",$id);
        return $this->db->get()->result_array();
    }
    function update_hotel($id,$params)
    {
        $this->db->where('id',$id);
        return $this->db->update('hotels',$params);
    }
    function delete_hotel($id)
    {
        return $this->db->delete('hotels', ['id' => $id]);
    }



}