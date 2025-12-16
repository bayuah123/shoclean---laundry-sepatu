<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Subcribe extends CI_Controller {

    public function index() {
        $this->load->view('subcribe');
        $this->load->view('header');    
		$this->load->view('source');
    }
}
