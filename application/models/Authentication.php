<?php

class Authentication extends CI_Model
{
    function __construct()
    {
        parent::__construct();
        if($this->session->has_userdata('authenticated'))
        {
            if($this->session->userdata('authenticated') == '1')
            {
                //echo "You are user";
            }
        }else
        {
            $this->session->set_flashdata('status','Login First');
            redirect(base_url('LoginController/login'));
        }
    }


 
}