<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Soal extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');

        // cek login guru
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'guru') {
            redirect('auth');
        }
    }

    public function index()
    {
        $guru_id = $this->session->userdata('id');

        // ambil semua soal milik guru login
        $this->db->select('soal.*, materi.judul as materi_judul');
        $this->db->from('soal');
        $this->db->join('materi', 'materi.id = soal.materi_id', 'left');
        $this->db->where('soal.guru_id', $guru_id);
        $this->db->order_by('soal.created_at', 'DESC');
        $soal = $this->db->get()->result();

        // ambil semua materi untuk dropdown
        $this->db->where('guru_id', $guru_id);
        $materi = $this->db->get('materi')->result();

        $data = [
            'nama'   => $this->session->userdata('nama'),
            'soal'   => $soal,
            'materi' => $materi
        ];

        $this->load->view('guru/soal', $data);
    }

    public function simpan()
    {
        $guru_id        = $this->session->userdata('id');
        $materi_id      = $this->input->post('materi_id');
        $pertanyaan     = $this->input->post('pertanyaan');
        $jawaban_benar  = $this->input->post('jawaban_benar');
        $opsi_a         = $this->input->post('opsi_a');
        $opsi_b         = $this->input->post('opsi_b');
        $opsi_c         = $this->input->post('opsi_c');
        $opsi_d         = $this->input->post('opsi_d');

        $this->db->insert('soal', [
            'guru_id'       => $guru_id,
            'materi_id'     => $materi_id,
            'pertanyaan'    => $pertanyaan,
            'jawaban_benar' => $jawaban_benar,
            'opsi_a'        => $opsi_a,
            'opsi_b'        => $opsi_b,
            'opsi_c'        => $opsi_c,
            'opsi_d'        => $opsi_d
        ]);

        redirect('guru/soal');
    }

    public function edit($id)
    {
        $guru_id = $this->session->userdata('id');
        $soal = $this->db->get_where('soal', ['id' => $id, 'guru_id' => $guru_id])->row();

        if (!$soal) show_404();

        if ($this->input->post()) {
            $data = [
                'materi_id'     => $this->input->post('materi_id'),
                'pertanyaan'    => $this->input->post('pertanyaan'),
                'jawaban_benar' => $this->input->post('jawaban_benar'),
                'opsi_a'        => $this->input->post('opsi_a'),
                'opsi_b'        => $this->input->post('opsi_b'),
                'opsi_c'        => $this->input->post('opsi_c'),
                'opsi_d'        => $this->input->post('opsi_d')
            ];
            $this->db->update('soal', $data, ['id' => $id, 'guru_id' => $guru_id]);

            redirect('guru/soal');
        }

        // ambil materi untuk dropdown
        $this->db->where('guru_id', $guru_id);
        $materi = $this->db->get('materi')->result();

        $data = [
            'judul'  => "Edit Soal",
            'nama'   => $this->session->userdata('nama'),
            'soal'   => $soal,
            'materi' => $materi
        ];

        $this->load->view('guru/soal_edit', $data);
    }

    public function hapus($id)
    {
        $guru_id = $this->session->userdata('id');
        $soal = $this->db->get_where('soal', ['id' => $id, 'guru_id' => $guru_id])->row();

        if ($soal) {
            $this->db->delete('soal', ['id' => $id, 'guru_id' => $guru_id]);
            redirect('guru/soal');
        } else {
            show_404();
        }
    }
}
