<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ProduitController extends Application
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Authentication');
    }
    function produit()
    {
        $this->load->model("Produit_model");
        $this->data["all_produit"] = $this->Produit_model->get_all_produit();
        $this->data["_view"] = $this->load->view('produit', $this->data, true);
        $this->load->view('layouts/main', $this->data);
    }
    function detailproduit($slug)
    {
        $this->load->model("Produit_model");
        $this->data["produits"] = $this->Produit_model->get_produit_slug($slug);
        $this->load->model("Produit_model");
        $this->data["hotels"] = $this->Produit_model->get_all_hotels_by_produit_id($this->data["produits"]["id"]);
        $this->data["_view"] = $this->load->view('details-produit', $this->data, true);
        $this->load->view('layouts/main', $this->data);
    }

    function produitadmin()
    {
        $this->load->model("Produit_model");
        $this->data["all_produit"] = $this->Produit_model->get_all_produit();
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/produit/produits', $this->data);
    }
    function createproduit()
    {
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('price', 'Price', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');
        if ($this->form_validation->run()) {
            $ori_filename = $_FILES['photo']['name'];
            $new_name = time()."  ".$ori_filename;
            $config = [
                'upload_path' => './assets/images/product',
                'allowed_types' => 'gif|jpg|png',
                'file_name' => $new_name,
            ];
            $this->load->library('upload', $config);
            if (!$this->upload->do_upload('photo')) {
                $imageError = array('imageError' => $this->upload->display_errors());
                $this->load->view('admin_pages/layouts/main', $this->data);
                $this->data["_view"] = $this->load->view('admin_pages/produit/Ajouter_produit', $imageError);
            } else {
                $prod_filename = $this->upload->data('file_name');
                $params = [
                    'name' => $this->input->post('name'),
                    'description' => $this->input->post('description'),
                    'price' => $this->input->post('price'),
                    'photo' => $prod_filename
                ];
                $this->load->model('Produit_model', 'produit');
                $this->produit->add_produit($params);
                $this->session->set_flashdata('create_produit','Produit ajouter avec succès');
                redirect(base_url('ProduitController/produitadmin'));
            }
        } else {
            $this->load->view('admin_pages/layouts/main', $this->data);
            $this->data["_view"] = $this->load->view('admin_pages/produit/Ajouter_produit', $this->data);
        }
    }
    function editproduit($id)
    {
        $this->load->model("Produit_model");
        $this->data["produits"] = $this->Produit_model->get_produit_by_id($id);
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/produit/Modifier_produit', $this->data);

    }
    function updateproduit($id)
    {
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('price', 'Price', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');
        if ($this->form_validation->run()) :
            $params = [
                'name' => $this->input->post('name'),
                'price' => $this->input->post('price'),
                'description' => $this->input->post('description'),
                'photo' => $this->input->post('photo'),
                'slug' => $this->input->post('slug'),
            ];
            $this->load->model('Produit_model', 'produit');
            $this->produit->update_produit($id, $params);
            $this->session->set_flashdata('update_produit','Produit modifier avec succès');
            redirect(base_url('ProduitController/produitadmin'));
        else : 
            $this->editproduit($id);
        endif;
    }
    function deleteproduit($id)
    {
        $this->load->model('Produit_model', 'produit');
        $this->produit->delete_produit($id);
        $this->session->set_flashdata('delete_produit','Produit supprimer avec succès');
        redirect(base_url('ProduitController/produitadmin'));

    }
}
