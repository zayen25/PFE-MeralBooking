<?php
defined('BASEPATH') or exit('No direct script access allowed');

class GroupeController extends Application
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Authentication');
    }
    function groups()
    {
        $this->load->model("Groupe_model");
        $this->data["all_groupes"] = $this->Groupe_model->get_all_groupe();
        $this->data["_view"] = $this->load->view('groups', $this->data, true);
        $this->load->view('layouts/main', $this->data);
    }
    function chat($id)
    {
        $this->load->model("Groupe_model");
        $this->data["groupes"] = $this->Groupe_model->get_discussion($id);
        $this->data["membres"] = $this->Groupe_model->get_member_groupe($id);
        $this->data["groupe_name"] = $this->Groupe_model->get_groupe_name($id);
        $this->data["_view"] = $this->load->view('chats-group', $this->data, true);
        $this->load->view('layouts/main', $this->data);
    }
    function sendmessage($id)
    {
        $this->load->model('Groupe_model', 'group');
        $result = $this->group->get_groupe_id_chat($id);
        if ($result != FALSE) 
        {
            echo
            $auth_group = [
                'id' => $result->id,
            ];
            $this->session->set_userdata('authenticated', '1');
            $this->session->set_userdata('auth_group', $auth_group);
            $params = [
                'message' => $this->input->post('message'),
                'sender_id' => $this->session->userdata('auth_user')['id'],
                'group_id' => $this->session->userdata('auth_group')['id']

            ];
            $this->load->model("Groupe_model");
            $this->Groupe_model->add_message($params);
            redirect(base_url('GroupeController/chat/' . $id));
        }
    }
    function creategroup()
    {
        $this->form_validation->set_rules('name', 'Groupe Name', 'required');
        if ($this->form_validation->run()) {
            $params = [
                'name' => $this->input->post('name'),
                'user_id' => $this->session->userdata('auth_user')['id'],

            ];
            $data = [
                'user_id' => $this->session->userdata('auth_user')['id']
            ];
            $this->load->model('Groupe_model', 'group');
            $this->group->add_group($params);
            $this->group->add_user_groupe($data);
            $this->session->set_flashdata('create_groupe', 'Groupe ajouter avec succès');
            redirect(base_url('GroupeController/groups'));
        } else {
            $this->data["_view"] = $this->load->view('create-group', $this->data, true);
            $this->load->view('layouts/main', $this->data);
        }
    }

    function add_user_in_groupe($id)
    {
        $data = [
            'user_id' => $this->input->post('user_id'),
        ];
        $this->load->model('Groupe_model', 'group');
        $this->group->add_user_groupe($data);
        redirect(base_url('GroupeController/listuser/' . $id));
    }
    function groupsadmin()
    {
        $this->load->model("Groupe_model");
        $this->data["all_groupes"] = $this->Groupe_model->get_all_groupe();
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/groupe/groupes', $this->data);
    }
    function ajoutergroupsadmin()
    {
        $this->form_validation->set_rules('name', 'Groupe Name', 'required');
        if ($this->form_validation->run()) {
            $params = [
                'name' => $this->input->post('name'),

            ];
            $this->load->model('Groupe_model', 'group');
            $this->group->add_group($params);
            $this->session->set_flashdata('create_groupe', 'Groupe ajouter avec succès');
            redirect(base_url('GroupeController/groupsadmin'));
        } else {
            $this->load->view('admin_pages/layouts/main', $this->data);
            $this->data["_view"] = $this->load->view('admin_pages/groupe/Ajouter_groupe', $this->data);
        }
    }
    function editgroupe($id)
    {
        $this->load->model("Groupe_model");
        $this->data["groups"] = $this->Groupe_model->get_groupe_by_id($id);
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/groupe/Modifier_groupe', $this->data);
    }
    function updategroupe($id)
    {
        $this->form_validation->set_rules('name', 'Groupe Name', 'required');
        $this->form_validation->set_rules('slug', 'slug', 'required');
        if ($this->form_validation->run()) :
            $params = [
                'name' => $this->input->post('name'),
                'slug' => $this->input->post('slug')
            ];
            $this->load->model('Groupe_model', 'groupe');
            $this->groupe->update_groupe($id, $params);
            $this->session->set_flashdata('update_groupe', 'Groupe modifier avec succès');
            redirect(base_url('GroupeController/groupsadmin'));
        else :
            $this->editgroupe($id);
        endif;
    }
    function deletegroupe($id)
    {
        $this->load->model('Groupe_model', 'groupe');
        $this->groupe->delete_groupe($id);
        $this->session->set_flashdata('delete_groupe', 'Groupe supprimer avec succès');
        redirect(base_url('GroupeController/groupsadmin'));
    }

    function listuser($id)
    {
        $this->load->model('Groupe_model', 'groupe');
        $this->data["users"] = $this->groupe->get_user_by_id($id);
        $this->data["_view"] = $this->load->view('list-user', $this->data, true);
        $this->load->view('layouts/main', $this->data);
    }
}
