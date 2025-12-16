<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {
    function __construct(){
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('data_user');
    }

    public function index()
    {
        $user_id = $this->session->userdata('user_id');
        $data['user'] = $this->data_user->get_data_by_id($user_id);

        $this->load->view('header');
        $this->load->view('navigation');
        $this->load->view('profile', $data);
        $this->load->view('source');
    }

    public function update_profile() {
        $user_id = $this->session->userdata('user_id');

        $this->form_validation->set_rules('namauser', 'Nama User', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required');
        $this->form_validation->set_rules('notel', 'No Telephone', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');

        if ($this->form_validation->run() == FALSE) {
            $this->index();
        } else {
            $data = array(
                'namauser' => $this->input->post('namauser'),
                'alamat' => $this->input->post('alamat'),
                'notel' => $this->input->post('notel'),
                'email' => $this->input->post('email')
            );

            $this->data_user->update_data($user_id, $data, 'user');
            $this->session->set_flashdata('message', 'Profil berhasil diperbarui!');
            redirect('profile');
        }
    }
}

