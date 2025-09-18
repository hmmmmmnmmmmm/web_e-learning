<?php
defined('BASEPATH') OR exit('No direct script access allowed');
#[\AllowDynamicProperties]

class Landingpage extends CI_Controller {

    public function index()
    {
        $data['judul'] = 'E-Learning';
        $this->load->view('LandingPage/landingpage', $data);
    }
}
