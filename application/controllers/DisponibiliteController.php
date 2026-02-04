<?php
defined('BASEPATH') or exit('No direct script access allowed');

class DisponibiliteController extends Application
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Authentication');
    }

    function Disponibilite()
    {
        $this->load->model("Disponibilite_model");
        $this->data["all_disponibilite"] = $this->Disponibilite_model->get_all_disponibilite();
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/disponibilite/disponibilite', $this->data);
    }
    function createdisponibilite()
    {
        $this->form_validation->set_rules('datedebut', 'Date Debut', 'required');
        $this->form_validation->set_rules('datefin', 'Date Fin', 'required');
        $this->form_validation->set_rules('nuites', 'Nuites', 'required');
        $this->form_validation->set_rules('nb_personne', 'Nombre de Personne', 'required');
        $this->form_validation->set_rules('consommation', 'Consommation', 'required');
        if($this->form_validation->run())
        {
            $params = [
                'datedebut' => $this->input->post('datedebut'),
                'datefin' => $this->input->post('datefin'), 
                'nuites' => $this->input->post('nuites'), 
                'nb_personne' => $this->input->post('nb_personne'), 
                'consommation' => $this->input->post('consommation'), 
                'affectation_id' => $this->input->post('affectation_id'), 

            ];
           $this->load->model('Disponibilite_model', 'disponibilite');
           $this->disponibilite->add_disponibilite($params);
           $this->session->set_flashdata('create_disponibilite','Disponibilite ajouter avec succès');
           redirect(base_url('DisponibiliteController/Disponibilite'));
        }
        else
        {
            $this->load->view('admin_pages/layouts/main', $this->data);
            $this->data["_view"] = $this->load->view('admin_pages/disponibilite/Ajouter_disponibilite', $this->data);
        } 

    }
    function editdisponibilite($id)
    {
        $this->load->model("Disponibilite_model");
        $this->data["disponibilites"] = $this->Disponibilite_model->get_disponibilite_by_id($id);
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/disponibilite/Modifier_diponibilite', $this->data);
    }
    function updatedisponibilite($id)
    {
        $this->form_validation->set_rules('datedebut', 'Date Debut', 'required');
        $this->form_validation->set_rules('datefin', 'Date Fin', 'required');
        $this->form_validation->set_rules('nuites', 'Nuites', 'required');
        $this->form_validation->set_rules('nb_personne', 'Nombre de Personne', 'required');
        $this->form_validation->set_rules('consommation', 'Consommation', 'required');
        if ($this->form_validation->run()) :
            $params = [
                'datedebut' => $this->input->post('datedebut'),
                'datefin' => $this->input->post('datefin'), 
                'nuites' => $this->input->post('nuites'), 
                'nb_personne' => $this->input->post('nb_personne'), 
                'consommation' => $this->input->post('consommation'), 
                'affectation_id' => $this->input->post('affectation_id'), 

            ];
            $this->load->model('Disponibilite_model', 'disponibilite');
            $this->disponibilite->update_disponibilite($id,$params);
            $this->session->set_flashdata('update_disponibilite','Disponibilite modifier avec succès');
            redirect(base_url('DisponibiliteController/Disponibilite'));
        else : 
            $this->editdisponibilite($id);
        endif;
    }
    function deletedisponibilie($id)
    {
        $this->load->model('Disponibilite_model', 'disponibilite');
        $this->disponibilite->delete_disponibilite($id);
        $this->session->set_flashdata('delete_disponibilie','Disponibilite supprimer avec succès');
        redirect(base_url('DisponibiliteController/Disponibilite'));

    }
 
}
