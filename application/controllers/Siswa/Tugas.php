<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tugas extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->database();

        // Cek login & role
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'siswa') {
            redirect('auth');
        }
    }

    // Halaman daftar tugas
    public function index()
    {
        // Ambil semua soal
        $this->db->order_by('created_at', 'DESC');
        $soal = $this->db->get('soal')->result();

        // Data untuk view konten
        $dataKonten = [
            'judul' => 'Daftar Tugas',
            'soal'  => $soal
        ];

        // Render view konten ke string
        $konten = $this->load->view('siswa/tugas', $dataKonten, TRUE);

        // Kirim ke layout
        $page = [
            'judul'  => 'Tugas Siswa',
            'nama'   => $this->session->userdata('nama'),
            'konten' => $konten
        ];
        $this->load->view('siswa/dashboard', $page);
    }

    // Halaman latihan soal (opsional, jika beda dari index)
    public function soal()
    {
        $this->db->order_by('created_at', 'DESC');
        $soal = $this->db->get('soal')->result();

        $dataKonten = [
            'judul' => "Latihan Soal",
            'soal'  => $soal
        ];

        $konten = $this->load->view('siswa/soal', $dataKonten, TRUE);

        $page = [
            'judul'  => $dataKonten['judul'],
            'nama'   => $this->session->userdata('nama'),
            'konten' => $konten
        ];
        $this->load->view('siswa/dashboard', $page);
    }

    // Proses pengiriman jawaban
    public function jawab_soal()
{
    $jawaban = $this->input->post('jawaban'); // array: soal_id => a/b/c/d

    if (!$jawaban) {
        $this->session->set_flashdata('error', 'Anda belum mengisi jawaban.');
        redirect('siswa/tugas');
    }

    $skor = 0;
    $materi_id = null;

    foreach ($jawaban as $soal_id => $pilihan) {
        $soal = $this->db->get_where('soal', ['id' => $soal_id])->row();

        if ($soal) {
            $materi_id = $soal->materi_id;

            // Bentuk nama opsi (misal: 'a' -> 'opsi_a')
            $opsi_terpilih = "opsi_" . strtolower($pilihan);

            // Cek apakah opsi terpilih sama dengan jawaban_benar di DB
            if ($opsi_terpilih == strtolower($soal->jawaban_benar)) {
                $skor += 10; // contoh: 10 poin per jawaban benar
            }
        }
    }

    // Simpan nilai
    $dataNilai = [
        'siswa_id'  => $this->session->userdata('id'),
        'materi_id' => $materi_id,
        'skor'      => $skor,
    ];
    $this->db->insert('nilai', $dataNilai);

    $this->session->set_flashdata('success', "Jawaban berhasil dikirim. Skor Anda: $skor");
    redirect('siswa/nilai');
}

}
