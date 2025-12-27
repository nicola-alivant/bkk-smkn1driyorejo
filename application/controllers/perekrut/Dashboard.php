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
        $config['base_url'] = site_url('perekrut/dashboard/index');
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

        $id = $this->session->id_perusahaan;
        $search = $this->input->post('search');
        if ($this->input->post('submit')) {
            if ($this->input->post('opsi') != 'Semua') {
                $data['opsi'] = $this->input->post('opsi');
                $data['cari'] = $search;
                $data['pekerjaan'] = $this->pekerjaan->multi_search('tbl_pekerjaan', 'id_perusahaan', $id, 'nama_pekerjaan', $search, 'kategori', $data['opsi'], 'nama_pekerjaan', 'asc');
                $data['pagination'] = '';
            } else if ($this->input->post('opsi') == 'Semua' && empty($search)) {
                $data['opsi'] = "Semua";
                $data['cari'] = $search;
                $data['pekerjaan'] = $this->pekerjaan->get_whr('tbl_pekerjaan', 'id_perusahaan', $id, 'nama_pekerjaan', 'asc', $config["per_page"], $data['page']);
    
                $config['total_rows'] = $this->pekerjaan->count_one('tbl_pekerjaan', 'id_perusahaan', $id);
                $choice = $config["total_rows"] / $config["per_page"];
                $config["num_links"] = floor($choice);
                $this->pagination->initialize($config);
                $data['pagination'] = $this->pagination->create_links();
            } else {
                $data['opsi'] = "Semua";
                $data['cari'] = $search;
                $data['pekerjaan'] = $this->pekerjaan->single_search('tbl_pekerjaan', 'id_perusahaan', $id, 'nama_pekerjaan', $search, 'nama_pekerjaan', 'asc');
                $data['pagination'] = '';
            }
        } else {
            $data['opsi'] = "Semua";
            $data['cari'] = $search;
            $data['pekerjaan'] = $this->pekerjaan->get_whr('tbl_pekerjaan', 'id_perusahaan', $id, 'nama_pekerjaan', 'asc', $config["per_page"], $data['page']);

            $config['total_rows'] = $this->pekerjaan->count_one('tbl_pekerjaan', 'id_perusahaan', $id);
            $choice = $config["total_rows"] / $config["per_page"];
            $config["num_links"] = floor($choice);
            $this->pagination->initialize($config);
            $data['pagination'] = $this->pagination->create_links();
        }

        $this->load->view('perekrut/dashboard', $data);
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect();
    }
}
