<?php

class Alumni extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_bkk', 'alumni');
    }

    public function index()
    {
        $search = $this->input->post('search');
        if ($this->input->post('submit')) {
            if ($this->input->post('opsi') != 'Semua') {
                $data['opsi'] = $this->input->post('opsi');
                $data['cari'] = $search;
                $data['alumni'] = $this->alumni->multi_search('tbl_pelamar', 'status', !0, 'nama', $search, 'jurusan', $data['opsi'], 'id_pelamar', 'desc');
            } else {
                $data['opsi'] = "Semua";
                $data['cari'] = $search;
                $data['alumni'] = $this->alumni->single_search('tbl_pelamar', 'status', !0, 'nama', $search, 'id_pelamar', 'desc');
            }
        } else {
            $data['opsi'] = "Semua";
            $data['cari'] = $search;
            $data['alumni'] = $this->alumni->get_whr('tbl_pelamar', 'status', !0, 'id_pelamar', 'desc');
        }

        $this->load->view('perekrut/alumni/daftar_alumni', $data);
    }

    public function detail_alumni($id_alumni)
    {
        $data['alumni'] = $this->alumni->get_whr('tbl_pelamar', 'id_pelamar', $id_alumni, 'nama', 'asc');

        $this->load->view('perekrut/alumni/detail_alumni', $data);
    }
}
