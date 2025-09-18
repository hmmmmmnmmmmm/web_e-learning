<?php
defined('BASEPATH') OR exit('No direct script access allowed');
#[\AllowDynamicProperties]

class Home extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->database();

        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    public function index()
    {
        $data = [
            'judul' => 'Dashboard Siswa',
            'siswa' => $this->db->get('siswa')->result()
        ];
        $this->load->view('LandingPage/home', $data);
    }

    public function tambah()
    {
        if ($this->input->post()) {
            $data = [
                'nama' => $this->input->post('nama'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'kelas' => $this->input->post('kelas'),
                'nis' => $this->input->post('nis'),
                'no_telp' => $this->input->post('no_telp'),
                'email' => $this->input->post('email'),
            ];
            $this->db->insert('siswa', $data);
            redirect('home');
        }
    }

    public function edit($id)
    {
        if ($this->input->post()) {
            $data = [
                'nama' => $this->input->post('nama'),
                'kelas' => $this->input->post('kelas'),
                'nis' => $this->input->post('nis'),
                'no_telp' => $this->input->post('no_telp'),
                'email' => $this->input->post('email'),
            ];

            // jika password diisi → update
            if (!empty($this->input->post('password'))) {
                $data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
            }

            $this->db->where('id_siswa', $id)->update('siswa', $data);
            redirect('home');
        }
    }

    public function hapus($id)
    {
        $this->db->delete('siswa', ['id_siswa' => $id]);
        redirect('home');
    }
}
