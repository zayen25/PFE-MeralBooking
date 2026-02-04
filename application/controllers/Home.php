<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends Application
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Authentication');
    }
    function admin()
    {
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/admin', $this->data);
    }

}
