<?php

class Produit_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }

    function get_all_produit($params = array())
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
        $this->db->from('produits');
        return $this->db->get()->result_array();
    }

    function get_all_hotels_by_produit_id($produit_id){
       
        $this->db->select("hotels.id,hotels.name as name,hotels.photo,affectation.id,affectation.hotel_id,affectation.produit_id");
        $this->db->from('affectation');
        $this->db->join('hotels', 'affectation.hotel_id = hotels.id');
        $this->db->join('produits', 'produits.id = affectation.produit_id');
        $this->db->where("affectation.produit_id",$produit_id);
        return $this->db->get()->result_array();
    }
    function get_produit_slug($slug)
    {
        $this->db->where('produits.slug',$slug);
        $this->db->select("disponibilite.id,disponibilite.datedebut as debut,disponibilite.datefin as fin,disponibilite.nuites as nuites,disponibilite.nb_personne as nb_personne,disponibilite.consommation as consommation,disponibilite.affectation_id,affectation.id,affectation.produit_id,affectation.hotel_id,produits.id,produits.name,produits.description,produits.price,produits.photo as photo,produits.created_at,produits.updated_at,produits.categorie_id,produits.visible,produits.slug");
        $this->db->from('produits');
        $this->db->join('affectation', 'affectation.produit_id = produits.id');
        $this->db->join('disponibilite', 'disponibilite.affectation_id = affectation.id');
        return $this->db->get()->row_array();
    }
    function add_produit($params)
    {
        $this->db->insert('produits',$params);
        return $this->db->insert_id();
    }
    function get_produit_by_id($id){
       
        $this->db->select("produits.id as id,produits.name as name,produits.description as description,produits.price as price,produits.photo as photo,produits.created_at as created_at,produits.updated_at,produits.categorie_id,produits.visible,produits.slug");
        $this->db->from('produits');
        $this->db->where("produits.id",$id);
        return $this->db->get()->result_array();
    }
    function update_produit($id,$params)
    {
        $this->db->where('id',$id);
        return $this->db->update('produits',$params);
    }
    function delete_produit($id)
    {
        return $this->db->delete('produits', ['id' => $id]);
    }
}
