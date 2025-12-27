<?php

class Riwayat extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_bkk', 'riwayat');
    }

    public function index()
    {
        $id_pelamar = $this->session->id_pelamar;
        $data['pekerjaan'] = $this->riwayat->single_search('daftar_pelamar', 'id_pelamar', $id_pelamar, 'proposal', !null, 'nama_pekerjaan', 'asc');

        $this->load->view('pelamar/pekerjaan/riwayat_lamaran', $data);
    }
}
