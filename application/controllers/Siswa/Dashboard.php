<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');

        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'siswa') {
            redirect('auth');
        }
    }

    public function index()
    {
        // render konten
        $konten = $this->load->view('siswa/home', [
            'nama' => $this->session->userdata('nama')
        ], TRUE);

        // inject ke layout
        $page = [
            'judul'  => 'Dashboard Siswa',
            'nama'   => $this->session->userdata('nama'),
            'email'  => $this->session->userdata('email'),
            'konten' => $konten
        ];
        $this->load->view('siswa/dashboard', $page);
    }
}                              
