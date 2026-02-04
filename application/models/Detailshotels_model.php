<?php

class Detailshotels_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }

    function get_all_detailshotels()
    {
        $this->db->select("disponibilite.id,disponibilite.datedebut as debut,disponibilite.datefin as fin,disponibilite.nuites as nuites,disponibilite.nb_personne as nb_personne,disponibilite.consommation as consommation,disponibilite.affectation_id,disponibilite.slug,produits.id,produits.name as name,produits.description as description,produits.price as price,produits.photo as photo,produits.created_at as created_at,produits.updated_at as updated_at,produits.categorie_id,produits.visible,produits.disponibilite_id");
        $this->db->from('produits');
        $this->db->join('disponibilite', 'disponibilite.id = produits.disponibilite_id');
        return $this->db->get()->result_array();
    }

}