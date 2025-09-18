<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper(['url', 'form']);
    }

    public function index()
    {
        // Kalau sudah login, langsung arahkan ke dashboard sesuai role
        if ($this->session->userdata('logged_in')) {
            if ($this->session->userdata('role') === 'guru') {
                redirect('guru/dashboard');
            } else {
                redirect('siswa/dashboard');
            }
        }

        $this->load->view('auth/login');
    }

    public function login()
{
    $email    = strtolower(trim($this->input->post('email', TRUE)));
    $password = trim($this->input->post('password', TRUE));

    $user = $this->db->get_where('users', ['email' => $email])->row();

    if ($user && $password === $user->password) {
        $this->session->set_userdata([
            'id'        => $user->id,
            'nama'      => $user->nama,
            'email'     => $user->email,
            'role'      => $user->role,
            'logged_in' => true
        ]);

        if ($user->role === 'guru') {
            redirect('guru/dashboard');
        } else {
            redirect('siswa/dashboard');
        }
    }

    $this->session->set_flashdata('error', 'Email atau Password salah!');
    redirect('auth');
}


    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
