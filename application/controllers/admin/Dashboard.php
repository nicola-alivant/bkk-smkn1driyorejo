<?php

class Dashboard extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_bkk');
    }

    public function index()
    {
        $data['menu'] = 'home';
        $data['admin'] = $this->model_bkk->count('tbl_admin');
        $data['perusahaan'] = $this->model_bkk->count('tbl_perusahaan');
        $data['pekerjaan'] = $this->model_bkk->count('tbl_pekerjaan');
        $data['pelamar'] = $this->model_bkk->count('tbl_pelamar');

        $this->load->view('admin/dashboard', $data);
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('admin/login');
    }
}
