<?php
defined('BASEPATH') or exit('No direct script access allowed');

class AffectationController extends Application
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Authentication');
    }

    function affectation()
    {
        $this->load->model("Affectation_model");
        $this->data["all_affectation"] = $this->Affectation_model->get_all_affectation();
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/affectation_user_group', $this->data);
    }
    function createaffectation()
    {
        $this->form_validation->set_rules('group_id', 'Group id', 'required');
        $this->form_validation->set_rules('user_id', 'User id', 'required');
        if ($this->form_validation->run()) {
            $params = [
                'group_id' => $this->input->post('group_id'),
                'user_id' => $this->input->post('user_id')
            ];
            $this->load->model('Affectation_model', 'affectation');
            $this->affectation->add_affectation($params);
            redirect(base_url('AffectationController/affectation'));
        } else {
            $this->load->view('admin_pages/layouts/main', $this->data);
            $this->data["_view"] = $this->load->view('admin_pages/Ajouter_Affectation', $this->data);
        }
    }
    function affectation_produit_hotel()
    {
        $this->load->model("Affectation_model");
        $this->data["all_affectation"] = $this->Affectation_model->get_all_affectation_produit_hotel();
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/affectation_produit_hotel', $this->data);
    }
    function createaffectation_produit_hotel()
    {
        $this->form_validation->set_rules('produit_id', 'produit id', 'required');
        $this->form_validation->set_rules('hotel_id', 'hotel id', 'required');
        if ($this->form_validation->run()) {
            $params = [
                'produit_id' => $this->input->post('produit_id'),
                'hotel_id' => $this->input->post('hotel_id')
            ];
            $this->load->model('Affectation_model', 'affectation');
            $this->affectation->add_affectation_produit_hotel($params);
            redirect(base_url('AffectationController/affectation_produit_hotel'));
        } else {
            $this->load->view('admin_pages/layouts/main', $this->data);
            $this->data["_view"] = $this->load->view('admin_pages/Ajouter_Affectation_hotel_produit', $this->data);
        }
    }

}
