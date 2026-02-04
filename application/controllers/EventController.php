<?php
defined('BASEPATH') or exit('No direct script access allowed');

class EventController extends Application
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Authentication');
    }

    function events()
    {
        $this->load->model("Event_model");
        $this->data["all_event"] = $this->Event_model->get_all_Events();
        $this->data["_view"] = $this->load->view('events', $this->data, true);
        $this->load->view('layouts/main', $this->data);
    }
    function detailsevent($slug)
    {
        $this->load->model("Event_model");
        $this->data["events"] = $this->Event_model->get_event_slug($slug);
        $params["where"] = array("albums.event_id" => $this->data["events"]["id"]);
        $this->load->model("Albums_model");
        $this->data["all_albums"] = $this->Albums_model->get_all_Albums($params);
        $this->load->model("Photos_model");
        foreach ($this->data["all_albums"] as $key => $album) {
            $params["where"] = array("album_id" => $album["id"]);
            $this->data["all_albums"][$key]["childs"] = $this->Photos_model->get_all_photos($params);
        }
        $params["where"] = array("videos.event_id" => $this->data["events"]["id"]);
        $this->load->model("Video_model");
        $this->data["all_Video"] = $this->Video_model->get_all_Videos($params);
        $this->data["_view"] = $this->load->view('details-evenement', $this->data, true);
        $this->load->view('layouts/main', $this->data);
    }
    function eventsadmin()
    {
        $this->load->model("Event_model");
        $this->data["all_event"] = $this->Event_model->get_all_Events();
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/event/evenement', $this->data);
    }
    function createevent()
    {
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');
        $this->form_validation->set_rules('datedebut', 'Datedebut', 'required');
        $this->form_validation->set_rules('datefin', 'Datefin', 'required');
        $this->form_validation->set_rules('initprice', 'Initprice', 'required');
        $this->form_validation->set_rules('initstart', 'Initstart', 'required');
        $this->form_validation->set_rules('initend', 'Initend', 'required');
        $this->form_validation->set_rules('lateprice', 'Lateprice', 'required');
        $this->form_validation->set_rules('latestart', 'Latestart', 'required');
        $this->form_validation->set_rules('lateend', 'Lateend', 'required');
        $this->form_validation->set_rules('lieu', 'Lieu', 'required');
        if ($this->form_validation->run()) {
            $ori_filename = $_FILES['photo']['name'];
            $new_name = time() . "  " . $ori_filename;
            $config = [
                'upload_path' => './assets/images/events',
                'allowed_types' => 'gif|jpg|png',
                'file_name' => $new_name
            ];
            $this->load->library('upload', $config);
            if (!$this->upload->do_upload('photo')) {
                $imageError = array('imageError' => $this->upload->display_errors());
                $this->load->view('admin_pages/layouts/main', $this->data);
                $this->data["_view"] = $this->load->view('admin_pages/event/Ajouter_event', $imageError);
            } else {
                $prod_filename = $this->upload->data('file_name');
                $params = [
                    'title' => $this->input->post('title'),
                    'description' => $this->input->post('description'),
                    'datedebut' => $this->input->post('datedebut'),
                    'datefin' => $this->input->post('datefin'),
                    'initprice' => $this->input->post('initprice'),
                    'initstart' => $this->input->post('initstart'),
                    'initend' => $this->input->post('initend'),
                    'lateprice' => $this->input->post('lateprice'),
                    'latestart' => $this->input->post('latestart'),
                    'lateend' => $this->input->post('lateend'),
                    'lieu' => $this->input->post('lieu'),
                    'photo' => $prod_filename
                ];
                $this->load->model('Event_model', 'event');
                $this->event->add_event($params);
                $this->session->set_flashdata('create_event', 'Evenement ajouter avec succès');
                redirect(base_url('EventController/eventsadmin'));
            }
        } else {
            $this->load->view('admin_pages/layouts/main', $this->data);
            $this->data["_view"] = $this->load->view('admin_pages/event/Ajouter_event', $this->data);
        }
    }
    function editevent($id)
    {
        $this->load->model("Event_model");
        $this->data["events"] = $this->Event_model->get_event_by_id($id);
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/event/Modifier_event', $this->data);
    }
    function updateevent($id)
    {
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');
        $this->form_validation->set_rules('datedebut', 'Datedebut', 'required');
        $this->form_validation->set_rules('datefin', 'Datefin', 'required');
        $this->form_validation->set_rules('initprice', 'Initprice', 'required');
        $this->form_validation->set_rules('initstart', 'Initstart', 'required');
        $this->form_validation->set_rules('initend', 'Initend', 'required');
        $this->form_validation->set_rules('lateprice', 'Lateprice', 'required');
        $this->form_validation->set_rules('latestart', 'Latestart', 'required');
        $this->form_validation->set_rules('lateend', 'Lateend', 'required');
        $this->form_validation->set_rules('lieu', 'Lieu', 'required');
        $this->form_validation->set_rules('slug', 'Slug', 'required');
        if ($this->form_validation->run()) :
            $params = [
                'title' => $this->input->post('title'),
                'description' => $this->input->post('description'),
                'datedebut' => $this->input->post('datedebut'),
                'datefin' => $this->input->post('datefin'),
                'initprice' => $this->input->post('initprice'),
                'initstart' => $this->input->post('initstart'),
                'initend' => $this->input->post('initend'),
                'lateprice' => $this->input->post('lateprice'),
                'latestart' => $this->input->post('latestart'),
                'lateend' => $this->input->post('lateend'),
                'lieu' => $this->input->post('lieu'),
                'photo' => $this->input->post('photo'),
                'slug' => $this->input->post('slug')
            ];
            $this->load->model('Event_model', 'event');
            $this->event->update_event($id, $params);
            $this->session->set_flashdata('update_event', 'Evenement modifier avec succès');
            redirect(base_url('EventController/eventsadmin'));
        else :
            $this->editevent($id);
        endif;
    }
    function deleteevent($id)
    {
        $this->load->model('Event_model', 'event');
        $this->event->delete_event($id);
        $this->session->set_flashdata('delete_event', 'Evenement supprimer avec succès');
        redirect(base_url('EventController/eventsadmin'));
    }
    function Enregistrerdansevent($slug)
    {
        $this->load->model('Event_model', 'event');
        $result = $this->event->get_eventid($slug);
        if($result != FALSE){
            echo 
            $event_eventdetails = [
                'id' => $result->id,
                'initprice' => $result->initprice,
                'initend' => $result->initend,
                'lateprice' => $result->lateprice,
            ];
            $this->session->set_userdata('auth_event', $event_eventdetails);
        }
        $params = [
            'user_id' => $this->session->userdata('auth_user')['id'],
            'price' => $this->session->userdata('auth_event')['initprice'],
            'event_id' => $this->session->userdata('auth_event')['id'],
        ];
        $this->load->model('Event_model', 'event');
        $this->event->Enregistrer_event($params);
        $this->session->set_flashdata('Enregistrer_event', 'Enregistrer dans un événement avec succès');
        redirect(base_url('EventController/detailsevent/'.$slug));
    }
}
