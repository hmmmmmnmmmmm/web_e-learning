<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Nilai extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->database();

        // cek login role siswa
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'siswa') {
            redirect('auth');
        }
    }

    public function index()
    {
        $siswa_id = $this->session->userdata('id');

        // ambil nilai siswa
        $this->db->where('siswa_id', $siswa_id);
        $this->db->order_by('created_at', 'DESC');
        $nilai = $this->db->get('nilai')->result();

        // konten view nilai
        $dataKonten = [
            'judul' => 'Hasil Nilai',
            'nilai' => $nilai
        ];
        $konten = $this->load->view('siswa/nilai', $dataKonten, TRUE);

        // load ke dashboard layout
        $page = [
            'judul'  => 'Nilai Siswa',
            'nama'   => $this->session->userdata('nama'),
            'konten' => $konten
        ];
        $this->load->view('siswa/dashboard', $page);
    }
}
