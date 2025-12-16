<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Langganan extends CI_Controller {

    public function index() {
        $this->load->view('langganan');
        $this->load->view('header');    
		$this->load->view('source');
    }

    function logout(){
		$this->session->sess_destroy();
		$this->load->view('header');
		$this->load->view('notifications/logout_success');
		$this->load->view('source');
	}
}
