<?php
defined('BASEPATH') or exit('No direct script access allowed');

class LoginController extends Application
{

    function __construct()
    {
        parent::__construct();
    }
    function login()
    {
        $this->form_validation->set_rules('MR', 'Code Meral', 'required');
        $this->form_validation->set_rules('password', 'Password', 'trim|required');
        if($this->form_validation->run() == FALSE)
        {
            $this->data["_view"] = $this->load->view('form-login', $this->data);
        }
        else
        {
            $data = [
                'MR' => $this->input->post('MR'),
                'password' => $this->input->post('password')

            ];
            $this->load->model('User_model', 'user');
            $result = $this->user->loginUser($data);
            if($result != FALSE){
                echo 
                $auth_userdetails = [
                    'first_name' => $result->first_name,
                    'last_name' => $result->last_name,
                    'email' => $result->email,
                    'photo' => $result->photo,
                    'id' => $result->id,
                ];
                $this->session->set_userdata('authenticated','1');
                $this->session->set_userdata('auth_user', $auth_userdetails);
                if($data['MR'] == 'AA001' && $data['password'] == 'admin' )
                {
                    $this->session->set_flashdata('status','You are logged successfully');
                    redirect(base_url('home/admin'));
                }
                else
                {
                    $this->session->set_flashdata('status','You are logged successfully');
                    redirect(base_url('EventController/events'));  
                }
            }
            else{
                $this->session->set_flashdata('status','Invalid MR or Password');
                redirect(base_url('LoginController/login'));
            }
        } 
    }
    function logout()
    {
        session_destroy();
        redirect(base_url('LoginController/login'));
    }

}
