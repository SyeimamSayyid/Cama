<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Culinary_model');
    }

    public function index() {
        $data['culinaries'] = $this->Culinary_model->get_all_approved();
        $this->load->view('home', $data);
    }
}
