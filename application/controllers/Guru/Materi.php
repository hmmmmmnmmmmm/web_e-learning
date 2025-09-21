<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Materi extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');

        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'guru') {
            redirect('auth');
        }
    }

    public function index($kategori = 'narasi')
    {
        $guru_id = $this->session->userdata('id');

        $this->db->where('guru_id', $guru_id);
        $this->db->where('kategori', $kategori);
        $this->db->order_by('created_at', 'DESC');
        $materi = $this->db->get('materi')->result();

        $data = [
            'nama'     => $this->session->userdata('nama'),
            'judul'    => "Materi $kategori",
            'kategori' => $kategori,
            'materi'   => $materi
        ];

        $this->load->view('guru/materi', $data);
    }

    public function tambah()
    {
        if ($this->input->post()) {
            $kategori = $this->input->post('kategori'); 

            $data = [
                'guru_id'   => $this->session->userdata('id'),
                'judul'     => $this->input->post('judul'),
                'isi'       => $this->input->post('isi'),
                'kategori'  => $kategori
            ];
            $this->db->insert('materi', $data);

            redirect('guru/materi/index/'.$kategori);
        }

        $data = [
            'nama'     => $this->session->userdata('nama'),
            'judul'    => "Tambah Materi",
        ];

        $this->load->view('guru/tambah', $data);
    }

    public function edit($id)
    {
        $materi = $this->db->get_where('materi', ['id' => $id])->row();

        if ($this->input->post()) {
            $kategori = $this->input->post('kategori') ?? $materi->kategori;

            $data = [
                'judul'     => $this->input->post('judul'),
                'isi'       => $this->input->post('isi'),
                'kategori'  => $kategori
            ];
            $this->db->update('materi', $data, ['id' => $id]);

            redirect('guru/materi/index/'.$kategori);
        }

        $data = [
            'nama'   => $this->session->userdata('nama'),
            'judul'  => "Edit Materi",
            'materi' => $materi
        ];

        $this->load->view('guru/edit', $data);
    }

    public function hapus($id)
    {
        $materi = $this->db->get_where('materi', ['id' => $id])->row();
        if ($materi) {
            $this->db->delete('materi', ['id' => $id]);
            redirect('guru/materi/index/'.$materi->kategori);
        } else {
            show_404();
        }
    }
}
