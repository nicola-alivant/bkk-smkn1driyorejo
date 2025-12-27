<?php

class Dashboard extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_bkk', 'pekerjaan');
    }

    public function index()
    {
        $config['base_url'] = site_url('pelamar/dashboard/index');
        $config['per_page'] = 10;
        $config["uri_segment"] = 4;

        $config['next_link']        = 'Next';
        $config['prev_link']        = 'Prev';
        $config['full_tag_open']    = '<br><div class="pagging text-center"><nav><ul class="pagination justify-content-left">';
        $config['full_tag_close']   = '</ul></nav></div>';
        $config['num_tag_open']     = '<li class="page-item"><span class="page-link">';
        $config['num_tag_close']    = '</span></li>';
        $config['cur_tag_open']     = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close']    = '<span class="sr-only"></span></span></li>';
        $config['next_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['next_tagl_close']  = '<span aria-hidden="true">&raquo;</span></span></li>';
        $config['prev_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['prev_tagl_close']  = '</span></li>';

        $data['page'] = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;

        $search = $this->input->post('search');
        if ($this->input->post('submit')) {
            if ($this->input->post('opsi') != 'Semua') {
                $data['opsi'] = $this->input->post('opsi');
                $data['cari'] = $search;
                $data['pekerjaan'] = $this->pekerjaan->multi_search('daftar_pekerjaan', 'status', !0, 'nama_pekerjaan', $search, 'kategori', $data['opsi'], 'tgl_unggah', 'desc');
            } else if ($this->input->post('opsi') == 'Semua' && empty($search)) {
                $data['opsi'] = "Semua";
                $data['cari'] = $search;
                $data['pekerjaan'] = $this->pekerjaan->get_whr('daftar_pekerjaan', 'status', !0, 'tgl_unggah', 'desc', $config["per_page"], $data['page']);
    
                $config['total_rows'] = $this->pekerjaan->count_one('daftar_pekerjaan', 'status', !0);
                $choice = $config["total_rows"] / $config["per_page"];
                $config["num_links"] = floor($choice);
                $this->pagination->initialize($config);
                $data['pagination'] = $this->pagination->create_links();
            } else {
                $data['opsi'] = "Semua";
                $data['cari'] = $search;
                $data['pekerjaan'] = $this->pekerjaan->single_search('daftar_pekerjaan', 'status', !0, 'nama_pekerjaan', $search, 'tgl_unggah', 'desc');
            }
        } else {
            $data['opsi'] = "Semua";
            $data['cari'] = $search;
            $data['pekerjaan'] = $this->pekerjaan->get_whr('daftar_pekerjaan', 'status', !0, 'tgl_unggah', 'desc', $config["per_page"], $data['page']);

            $config['total_rows'] = $this->pekerjaan->count_one('daftar_pekerjaan', 'status', !0);
            $choice = $config["total_rows"] / $config["per_page"];
            $config["num_links"] = floor($choice);
            $this->pagination->initialize($config);
            $data['pagination'] = $this->pagination->create_links();
        }

        $this->load->view('pelamar/dashboard', $data);
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect();
    }
}
