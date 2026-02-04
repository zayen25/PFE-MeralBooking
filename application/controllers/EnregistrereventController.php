<?php
defined('BASEPATH') or exit('No direct script access allowed');

class EnregistrereventController extends Application
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Authentication');
    }

    function Enregistrerevent()
    {
        $this->load->model("Enregistrerevent_model");
        $this->data["all_register"] = $this->Enregistrerevent_model->get_all_register_event();
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/event_register/event-register', $this->data);
    }
 
}
