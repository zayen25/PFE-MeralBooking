<?php
defined('BASEPATH') or exit('No direct script access allowed');

class AlbumController extends Application
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Authentication');
    }

    function albums()
    {
        $this->load->model("Albums_model");
        $this->data["all_albums"] = $this->Albums_model->get_all_Albums();
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/album/albums', $this->data);
    }
    function detailalbum($slug)
    {
        $this->load->model("Albums_model");
        $this->data["album"] = $this->Albums_model->get_album_slug($slug);
        $this->load->model("Photos_model");
        $this->data["photo"] = $this->Photos_model->get_all_photos_by_album_id($this->data["album"]["id"]);
        $this->data["_view"] = $this->load->view('photos', $this->data, true);
        $this->load->view('layouts/main', $this->data);
    }
    function createalbum()
    {
        $this->form_validation->set_rules('title', 'Titre', 'required');
        $this->form_validation->set_rules('event_id', 'evenement id', 'required');
        if ($this->form_validation->run()) {
            $params = [
                'title' => $this->input->post('title'),
                'event_id' => $this->input->post('event_id')
            ];
            $this->load->model('Albums_model', 'album');
            $this->album->add_album($params);
            $this->session->set_flashdata('create_album', 'Album ajouter avec succès');
            redirect(base_url('AlbumController/albums'));
        } else {
            $this->load->view('admin_pages/layouts/main', $this->data);
            $this->data["_view"] = $this->load->view('admin_pages/album/Ajouter_album', $this->data);
        }
    }
    function editalbum($id)
    {
        $this->load->model("Albums_model");
        $this->data["albums"] = $this->Albums_model->get_album_by_id($id);
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/album/Modifier_album', $this->data);
    }
    function updatealbum($id)
    {
        $this->form_validation->set_rules('title', 'Titre', 'required');
        $this->form_validation->set_rules('event_id', 'evenement id', 'required');
        if ($this->form_validation->run()) :
            $params = [
                'title' => $this->input->post('title'),
                'event_id' => $this->input->post('event_id')
            ];
            $this->load->model('Albums_model', 'album');
            $this->album->update_album($id, $params);
            $this->session->set_flashdata('update_album', 'Album modifier avec succès');
            redirect(base_url('AlbumController/albums'));
        else :
            $this->editalbum($id);
        endif;
    }
    function deletealbum($id)
    {
        $this->load->model('Albums_model', 'album');
        $this->album->delete_album($id);
        $this->session->set_flashdata('delete_album', 'Album supprimer avec succès');
        redirect(base_url('AlbumController/albums'));
    }
    function photo()
    {
        $this->load->model("Albums_model");
        $this->data["all_photo"] = $this->Albums_model->get_all_photo();
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/photo/photo', $this->data);
    }
    function createphoto()
    {
        $this->form_validation->set_rules('album_id', 'ALbum ID', 'required');
        if ($this->form_validation->run()) {
            $ori_filename = $_FILES['name']['name'];
            $new_name = time() . "  " . $ori_filename;
            $config = [
                'upload_path' => './assets/images/album',
                'allowed_types' => 'gif|jpg|png',
                'file_name' => $new_name,
            ];
            $this->load->library('upload', $config);
            if (!$this->upload->do_upload('name')) {
                $imageError = array('imageError' => $this->upload->display_errors());
                $this->load->view('admin_pages/layouts/main', $this->data);
                $this->data["_view"] = $this->load->view('admin_pages/photo/Ajouter_photo', $imageError);
            } else {
                $prod_filename = $this->upload->data('file_name');
                $params = [
                    'name' => $prod_filename,
                    'album_id' => $this->input->post('album_id')
                ];
                $this->load->model('Albums_model', 'photo');
                $this->photo->add_photo($params);
                $this->session->set_flashdata('create_photo', 'Photo Ajouter avec succès');
                redirect(base_url('AlbumController/photo'));
            }
        } else {
            $this->load->view('admin_pages/layouts/main', $this->data);
            $this->data["_view"] = $this->load->view('admin_pages/photo/Ajouter_photo', $this->data);
        }
    }
    function editphoto($id)
    {
        $this->load->model("Albums_model");
        $this->data["photos"] = $this->Albums_model->get_photo_by_id($id);
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/photo/Modifier_photo', $this->data);
    }
    function updatephoto($id)
    {
        $this->form_validation->set_rules('album_id', 'Album id', 'required');
        if ($this->form_validation->run()) :
            $config = [
                'upload_path' => './assets/images/album',
                'allowed_types' => 'gif|jpg|png'
            ];
            $this->load->library('upload', $config);
            $params = [
                'name' => $this->input->post('name'),
                'album_id' => $this->input->post('album_id')
            ];
            $this->load->model('Albums_model', 'photo');
            $this->photo->update_photo($id, $params);
            $this->session->set_flashdata('update_photo', 'Photo modifier avec succès');
            redirect(base_url('AlbumController/photo'));
        else :
            $this->editphoto($id);
        endif;
    }


    function deletephoto($id)
    {
        $this->load->model('Albums_model', 'photo');
        $this->photo->delete_photo($id);
        $this->session->set_flashdata('delete_photo', 'Photo supprimer avec succès');
        redirect(base_url('AlbumController/photo'));
    }
}
