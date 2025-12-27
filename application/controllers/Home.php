<?php

class Home extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_bkk', 'home');

        if ($this->session->id_pelamar) {
            redirect('pelamar/dashboard');
        } else if ($this->session->id_perusahaan) {
            redirect('perekrut/dashboard');
        } else if ($this->session->userdata() == null) {
            redirect('home');
        }
    }

    public function index()
    {
        $data['jml_mitra'] = $this->home->count('tbl_perusahaan');
        $data['jml_alumni'] = $this->home->count('tbl_pelamar');
        $data['jml_pekerjaan'] = $this->home->count('tbl_pekerjaan');

        $data['mitra'] = $this->home->get_limit('tbl_perusahaan', 'status', 1, 'perusahaan', 'desc', 5);
        $data['alumni'] = $this->home->get_limit('tbl_pelamar', 'status', 1, 'id_pelamar', 'desc', 4);
        $data['pekerjaan'] = $this->home->single_search('daftar_pekerjaan', 'status', 1, 'tgl_unggah', '-' . date('m') . '-', 'tgl_unggah', 'desc', 8);

        $this->load->view('dashboard/home', $data);
    }
}
