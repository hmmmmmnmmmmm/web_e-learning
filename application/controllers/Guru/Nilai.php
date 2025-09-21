<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Nilai extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('pagination');

        // Cek login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    public function index()
    {
        // Hitung total data untuk pagination
        $this->db->from('nilai n');
        $this->db->join('users u', 'u.id = n.siswa_id');
        $this->db->join('materi m', 'm.id = n.materi_id', 'left');
        $total_rows = $this->db->count_all_results();

        // Konfigurasi pagination
        $config['base_url'] = site_url('nilai/index');
        $config['total_rows'] = $total_rows;
        $config['per_page'] = 5;
        $config['uri_segment'] = 3;

        // Styling pagination Bootstrap 5
        $config['full_tag_open'] = '<nav><ul class="pagination justify-content-center">';
        $config['full_tag_close'] = '</ul></nav>';
        $config['first_link'] = 'First';
        $config['last_link'] = 'Last';
        $config['first_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['first_tag_close'] = '</span></li>';
        $config['last_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['last_tag_close'] = '</span></li>';
        $config['next_link'] = '&raquo;';
        $config['next_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['next_tag_close'] = '</span></li>';
        $config['prev_link'] = '&laquo;';
        $config['prev_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['prev_tag_close'] = '</span></li>';
        $config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close'] = '</span></li>';
        $config['num_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['num_tag_close'] = '</span></li>';

        $this->pagination->initialize($config);

        $offset = $this->uri->segment(3, 0);
        $this->db->select('n.*, u.nama as nama_siswa, m.judul as nama_materi');
        $this->db->from('nilai n');
        $this->db->join('users u', 'u.id = n.siswa_id');
        $this->db->join('materi m', 'm.id = n.materi_id', 'left');
        $this->db->order_by('n.created_at', 'DESC');
        $this->db->limit($config['per_page'], $offset);
        $query = $this->db->get();

        $data['nilai'] = $query->result();
        $data['pagination'] = $this->pagination->create_links();

        $data['judul'] = "Daftar Nilai";
        $data['nama']  = $this->session->userdata('nama');

        $this->load->view('guru/nilai', $data);
    }
}
