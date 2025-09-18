<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');

        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'guru') {
            redirect('auth');
        }
    }

    public function index()
    {
        $data = [
            'judul' => 'Dashboard Guru',
            'nama'  => $this->session->userdata('nama'),
            'email' => $this->session->userdata('email')
        ];
        $this->load->view('guru/dashboard', $data);
    }
}
