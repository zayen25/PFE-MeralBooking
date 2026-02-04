<?php
defined('BASEPATH') or exit('No direct script access allowed');

class UserController extends Application
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Authentication');
    }
    function usersadmin()
    {
        $this->load->model("User_model");
        $this->data["all_users"] = $this->User_model->get_all_users();
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/user/users', $this->data);
    }
    function edituser($id)
    {
        $this->load->model("User_model");
        $this->data["users"] = $this->User_model->get_user_by_id($id);
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/user/Modifier_user', $this->data);
    }
    function updateuser($id)
    {
        $this->form_validation->set_rules('first_name', 'First Name', 'required');
        $this->form_validation->set_rules('last_name', 'Last Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required');
        $this->form_validation->set_rules('phone', 'Phone', 'required');
        $this->form_validation->set_rules('adress', 'Adress', 'required');
        $this->form_validation->set_rules('MR', 'MR', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');
        $this->form_validation->set_rules('photo', 'Photo', 'required');
        if ($this->form_validation->run()) :
            $params = [
                'first_name' => $this->input->post('first_name'),
                'last_name' => $this->input->post('last_name'),
                'email' => $this->input->post('email'),
                'phone' => $this->input->post('phone'),
                'adress' => $this->input->post('adress'),
                'MR' => $this->input->post('MR'),
                'password' => $this->input->post('password'),
                'photo' => $this->input->post('photo')
            ];
            $this->load->model('User_model', 'user');
            $this->user->update_user($id, $params);
            $this->session->set_flashdata('update_user','Utilisateur modifier avec succès');
            redirect(base_url('UserController/usersadmin'));
        else : 
            $this->edituser($id);
        endif;
    }
    function deleteuser($id)
    {
        $this->load->model('User_model', 'user');
        $this->user->delete_user($id);
        $this->session->set_flashdata('delete_user','Utlisateur supprimer avec succès');
        redirect(base_url('UserController/usersadmin'));
    }

}