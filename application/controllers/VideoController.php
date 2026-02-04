    <?php
defined('BASEPATH') or exit('No direct script access allowed');

class VideoController extends Application
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Authentication');

    }

    function videos()
    {
        $this->load->model("Video_model");
        $this->data["all_video"] = $this->Video_model->get_all_Videos();
        $this->form_validation->set_rules('video', 'Video', 'required');
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');
        $this->form_validation->set_rules('url', 'Url', 'required');
        if($this->form_validation->run())
        {
            $params = [
                'video' => $this->input->post('video'),
                'title' => $this->input->post('title'),
                'description' => $this->input->post('description'),
                'url' => $this->input->post('url')
            ];
           $this->load->model('Video_model', 'video');
           $this->video->add_video($params);
           redirect(base_url('VideoController/videos'));
        }
        else
        {
            $this->data["_view"] = $this->load->view('videos', $this->data, true);
            $this->load->view('layouts/main', $this->data);
        }
    }
    function videoswatch($slug)
    {
        $this->load->model("Video_model");
        $this->data["video"] = $this->Video_model->get_video_slug($slug);
        $this->data["_view"] = $this->load->view('video-watch', $this->data, true);
        $this->load->view('layouts/main', $this->data);
    }
    function videoadmin()
    {
        $this->load->model("Video_model");
        $this->data["all_video"] = $this->Video_model->get_all_Videos();
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/video/videos', $this->data);
    }
    function createvideo()
    {
        $this->form_validation->set_rules('title', 'Titre', 'required');
        $this->form_validation->set_rules('event_id', 'événement id', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');
        $this->form_validation->set_rules('url', 'URL', 'required');
        if ($this->form_validation->run()) {
            $params = [
                'title' => $this->input->post('title'),
                'event_id' => $this->input->post('event_id'),
                'description' => $this->input->post('description'),
                'url' => $this->input->post('url')
            ];
            $this->load->model('Video_model', 'video');
            $this->video->add_video($params);
            $this->session->set_flashdata('create_video','le vidéo Ajouter avec succès');
            redirect(base_url('VideoController/videoadmin'));
        } else {
            $this->load->view('admin_pages/layouts/main', $this->data);
            $this->data["_view"] = $this->load->view('admin_pages/video/Ajouter_video', $this->data);
        }
    }
    function editvideo($id)
    {
        $this->load->model("Video_model");
        $this->data["videos"] = $this->Video_model->get_video_by_id($id);
        $this->load->view('admin_pages/layouts/main', $this->data);
        $this->data["_view"] = $this->load->view('admin_pages/video/Modifier_video', $this->data);
    }
    function updatevideo($id)
    {
        $this->form_validation->set_rules('title', 'Titre', 'required');
        $this->form_validation->set_rules('event_id', 'événement id', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');
        $this->form_validation->set_rules('url', 'URL', 'required');
        if ($this->form_validation->run()) :
            $params = [
                'title' => $this->input->post('title'),
                'event_id' => $this->input->post('event_id'),
                'description' => $this->input->post('description'),
                'url' => $this->input->post('url')
            ];
            $this->load->model('Video_model', 'video');
            $this->video->update_video($id,$params);
            $this->session->set_flashdata('update_video','le vidéo Modifier avec succès');
            redirect(base_url('VideoController/videoadmin'));
        else : 
            $this->editvideo($id);
        endif;
    }
    function deletevideo($id)
    {
        $this->load->model('Video_model', 'video');
        $this->video->delete_video($id);
        $this->session->set_flashdata('delete_video','le vidéo supprimer avec succès');
        redirect(base_url('VideoController/videoadmin'));

    }



}
