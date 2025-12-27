<?php

class Perusahaan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_bkk', 'perusahaan');
    }

    public function index()
    {
        $data['menu'] = 'perusahaan';
        $data['perusahaan'] = $this->perusahaan->search('tbl_perusahaan', 'password', !null, 'id_perusahaan', 'asc');        
        $this->load->view('admin/perusahaan/daftar_perusahaan', $data);
    }

    public function detail($id)
    {
        $data['menu'] = 'perusahaan';
        $where = array('id_perusahaan' => $id);
        $data['perusahaan'] = $this->perusahaan->get('tbl_perusahaan', $where);

        $this->load->view('admin/perusahaan/detail_perusahaan', $data);
    }

    public function hapus($id)
    {
        $get = $this->perusahaan->get_one('tbl_perusahaan', $id, 'id_perusahaan');
        if ($get->logo != "default.jpg") {
            unlink('./assets/img/upload/perekrut/' . $get->logo);
        }

        $where = array('id_perusahaan' => $id);
        $this->perusahaan->delete('tbl_perusahaan', $where);

        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
        Hapus data berhasil
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>');
        redirect('admin/perusahaan');
    }

    public function ubah_status($id)
    {
        $stat = $this->perusahaan->get_one('tbl_perusahaan', $id, 'id_perusahaan');

        if ($stat->status == 0) {
            $status = 1;
        } else {
            $status = 0;
        }

        $data = array(
            'status' => $status
        );

        $id = array(
            'id_perusahaan' => $id
        );

        $this->perusahaan->update('tbl_perusahaan', $data, $id);
        redirect('admin/perusahaan');
    }
}
