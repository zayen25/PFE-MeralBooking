<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ReservationController extends Application
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Authentication');
    }
    function reservation()
    {
        $this->load->model("Reservation_model");
        $this->data["all_Reservation"] = $this->Reservation_model->get_all_Reservation();
        $this->data["_view"] = $this->load->view('reservation', $this->data, true);
        $this->load->view('layouts/main', $this->data);
    }

    function detailsreservation()
    {
        $this->data["_view"] = $this->load->view('details-reservation', $this->data, true);
        $this->load->view('layouts/main', $this->data);
    }
    function createdetailreservation()
    {
        $this->form_validation->set_rules('first_name', 'First_name', 'required');
        $this->form_validation->set_rules('last_name', 'Last_name', 'required');
        $this->form_validation->set_rules('age', 'Age', 'required');
        $this->form_validation->set_rules('cin', 'Cin', 'required');
        if($this->form_validation->run())
        {
            $this->load->model('Reservation_model', 'reservation');
            $result = $this->reservation->get_last_reservationid();
            if($result != FALSE){
                echo 
                $reservation_detailreservation = [
                    'id' => $result->id,
                ];
                $this->session->set_userdata('auth_reservation', $reservation_detailreservation);
            }
            $params = [
                'first_name' => $this->input->post('first_name'),
                'last_name' => $this->input->post('last_name'),
                'age' => $this->input->post('age'),
                'cin' => $this->input->post('cin'),
                'reservation_id' => $this->session->userdata('auth_reservation')['id']
            ];

           $this->load->model('Reservation_model', 'reservation');
           $this->reservation->add_detailreservation($params);
           $this->session->set_flashdata('create_reservation','Réservation ajouter avec succès');
           redirect(base_url('ProduitController/produit'));
        }
        else
        {
            $this->data["_view"] = $this->load->view('details-reservation', $this->data, true);
            $this->load->view('layouts/main', $this->data);
        }  
    }
    function createreservation($slug)
    {
        $date = [
            'date_reservation' => $this->input->post('date_reservation'),
            'hotel_id' => $this->input->post('hotel_id'),
            'user_id' => $this->session->userdata('auth_user')['id']
        ];
        $this->load->model('Reservation_model', 'reservation');
        $this->reservation->add_reservation($date);
        redirect(base_url('ProduitController/detailproduit/'.$slug));

    }
    function reservationadmin()
    {
        $this->load->model("Reservation_model");
        $this->data["all_Reservation"] = $this->Reservation_model->get_all_Reservation();
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/reservation/reservation', $this->data);
    }
    function detailsreservationadmin()
    {
        $this->load->model("Reservation_model");
        $this->data["all_detailsReservation"] = $this->Reservation_model->get_all_detailsReservation();
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/detail_reservation/details_reservation', $this->data);
    }
    function editreservation($id)
    {
        $this->load->model("Reservation_model");
        $this->data["reservations"] = $this->Reservation_model->get_reservation_by_id($id);
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/reservation/Modifier_réservation', $this->data);
    }
    function updatereservation($id)
    {
        $this->form_validation->set_rules('date_reservation', 'Date Reservation', 'required');
        $this->form_validation->set_rules('disponibilite_id', 'Disponibilite', 'required');
        $this->form_validation->set_rules('user_id', 'User id', 'required');
        if ($this->form_validation->run()) :
            $params = [
                'date_reservation' => $this->input->post('date_reservation'),
                'disponibilite_id' => $this->input->post('disponibilite_id'),
                'user_id' => $this->input->post('user_id')
            ];
            $this->load->model('Reservation_model', 'reservation');
            $this->reservation->update_reservation($id,$params);
            redirect(base_url('ReservationController/reservationadmin'));
        else : 
            $this->editreservation($id);
        endif;
    }
    function deletereservation($id)
    {
        $this->load->model('Reservation_model', 'reservation');
        $this->reservation->delete_reservation($id);
        $this->session->set_flashdata('delete_reservation','Details de réservation supprimer avec succès');
        redirect(base_url('ReservationController/reservationadmin'));
    }
    function editdetailreservation($id)
    {
        $this->load->model("Reservation_model");
        $this->data["detail_reservations"] = $this->Reservation_model->get_detail_reservation_by_id($id);
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/detail_reservation/Modifier_detailréservation', $this->data);
    }
    function updatedetailreservation($id)
    {
        $this->form_validation->set_rules('first_name', 'First_name', 'required');
        $this->form_validation->set_rules('last_name', 'Last_name', 'required');
        $this->form_validation->set_rules('age', 'Age', 'required');
        $this->form_validation->set_rules('cin', 'Cin', 'required');
        if ($this->form_validation->run()) :
            $params = [
                'first_name' => $this->input->post('first_name'),
                'last_name' => $this->input->post('last_name'),
                'age' => $this->input->post('age'),
                'cin' => $this->input->post('cin')
            ];
            $this->load->model('Reservation_model', 'detailreservation');
            $this->detailreservation->update_detail_reservation($id,$params);
            $this->session->set_flashdata('update_detailreservation','Details de réservation modifier avec succès');
            redirect(base_url('ReservationController/detailsreservationadmin'));
        else : 
            $this->editdetailreservation($id);
        endif;
    }
    function deletedetailreservation($id)
    {
        $this->load->model('Reservation_model', 'reservation');
        $this->reservation->delete_detailreservation($id);
        $this->session->set_flashdata('delete_detailreservation','Details de réservation supprimer avec succès');
        redirect(base_url('ReservationController/detailsreservationadmin'));
    }

}