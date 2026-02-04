<?php
defined('BASEPATH') or exit('No direct script access allowed');

class HotelController extends Application
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Authentication');
    }

    function hotels()
    {
        $this->load->model("Hotels_model");
        $this->data["all_hotels"] = $this->Hotels_model->get_all_Hotles();
        $this->data["_view"] = $this->load->view('hotels', $this->data, true);
        $this->load->view('layouts/main', $this->data);
    }
    function createhotel()
    {
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('photo', 'Photo', 'required');
        if ($this->form_validation->run()) {
            $params = [
                'name' => $this->input->post('name'),
                'photo' => $this->input->post('photo')
            ];
            $this->load->model('Hotels_model', 'hotel');
            $this->hotel->add_hotel($params);
            redirect(base_url('HotelController/hotels'));
        } else {
            $this->data["_view"] = $this->load->view('create-hotel', $this->data, true);
            $this->load->view('layouts/main', $this->data);
        }
    }
    function hotelsadmin()
    {
        $this->load->model("Hotels_model");
        $this->data["all_hotels"] = $this->Hotels_model->get_all_Hotles();
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/hotel/hotels', $this->data);
    }
    function createhoteladmin()
    {
        $this->form_validation->set_rules('name', 'Hotel Name', 'required');
        if ($this->form_validation->run()) {
            $ori_filename = $_FILES['photo']['name'];
            $new_name = time() . "  " . $ori_filename;
            $config = [
                'upload_path' => './assets/images/hotels',
                'allowed_types' => 'gif|jpg|png',
                'file_name' => $new_name,
            ];
            $this->load->library('upload', $config);
            if (!$this->upload->do_upload('photo')) {
                $imageError = array('imageError' => $this->upload->display_errors());
                $this->load->view('admin_pages/layouts/main', $this->data);
                $this->data["_view"] = $this->load->view('admin_pages/hotel/Ajouter_hotel', $imageError);
            } else {
                $prod_filename = $this->upload->data('file_name');
                $params = [
                    'name' => $this->input->post('name'),
                    'photo' => $prod_filename
                ];
                $this->load->model('Hotels_model', 'hotel');
                $this->hotel->add_hotel($params);
                $this->session->set_flashdata('create_hotel', 'Hotel ajouter avec succès');
                redirect(base_url('HotelController/hotelsadmin'));
            }
        } else {
            $this->load->view('admin_pages/layouts/main', $this->data);
            $this->data["_view"] = $this->load->view('admin_pages/hotel/Ajouter_hotel', $this->data);
        }
    }
    function edithotel($id)
    {
        $this->load->model("Hotels_model");
        $this->data["hotels"] = $this->Hotels_model->get_hotel_by_id($id);
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/hotel/Modifier_hotel', $this->data);
    }
    function updatehotel($id)
    {
        $this->form_validation->set_rules('name', 'Hotel Name', 'required');
        $this->form_validation->set_rules('photo', 'Photo', 'required');
        if ($this->form_validation->run()) :
            $params = [
                'name' => $this->input->post('name'),
                'photo' => $this->input->post('photo')
            ];
            $this->load->model('Hotels_model', 'hotel');
            $this->hotel->update_hotel($id, $params);
            $this->session->set_flashdata('update_hotel', 'Hotel modifier avec succès');
            redirect(base_url('HotelController/hotelsadmin'));
        else :
            $this->edithotel($id);
        endif;
    }
    function deletehotel($id)
    {
        $this->load->model('Hotels_model', 'hotel');
        $this->hotel->delete_hotel($id);
        $this->session->set_flashdata('delete_hotel', 'Hotel supprimer avec succès');
        redirect(base_url('HotelController/hotelsadmin'));
    }
}
