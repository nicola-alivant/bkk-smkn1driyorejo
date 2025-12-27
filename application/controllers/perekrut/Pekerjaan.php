<?php

class Pekerjaan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_bkk', 'pekerjaan');
    }

    public function index()
    {
        $this->load->view('perekrut/pekerjaan/tambah_pekerjaan');
    }

    public function tambah_proses()
    {
        $nama_pekerjaan = $this->input->post('nama_pekerjaan');
        $spesialis = $this->input->post('spesialis');
        $penempatan = $this->input->post('penempatan');
        $gaji = $this->input->post('gaji');
        $deskripsi = $this->input->post('deskripsi');
        $kualifikasi = $this->input->post('kualifikasi');
        $benefit = $this->input->post('benefit');

        $id_perusahaan = $this->session->id_perusahaan;
        $tgl = date('Y-m-d');

        $data_input = array(
            'id_perusahaan' => $id_perusahaan,
            'kategori' => $spesialis,
            'nama_pekerjaan' => $nama_pekerjaan,
            'penempatan' => $penempatan,
            'deskripsi' => $deskripsi,
            'kualifikasi' => $kualifikasi,
            'keuntungan' => $benefit,
            'gaji' => $gaji,
            'tgl_unggah' => $tgl,
        );

        $this->pekerjaan->insert("tbl_pekerjaan", $data_input);

        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Tambah data berhasil
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>');
          redirect('perekrut');
    }

    public function detail($id)
    {       
        $data['pekerjaan'] = $this->pekerjaan->get_whr('tbl_pekerjaan', 'id_pekerjaan', $id, 'nama_pekerjaan', 'asc');

        $this->load->view('perekrut/pekerjaan/detail_pekerjaan', $data);        
    }

    public function hapus($id)
    {       
        $where = array('id_pekerjaan' => $id);
        $this->pekerjaan->delete('tbl_pekerjaan', $where);
        $this->pekerjaan->delete('tbl_pekerjaandetail', $where);
        $this->pekerjaan->delete('tbl_pekerjaan', $where);

        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Hapus data berhasil
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>');
        redirect('perekrut');
    }

    public function pelamar($id)
    {       
        // $data['pelamar'] = $this->pekerjaan->get_whr('daftar_pelamar', 'id_pekerjaan', $id, 'nama', 'asc');
        $data['pelamar'] = $this->pekerjaan->single_search('daftar_pelamar', 'id_pekerjaan', $id, 'proposal', null, 'nama', 'asc');
        $this->load->view('perekrut/pekerjaan/pelamar/daftar_pelamar', $data);
    }

    public function detail_pelamar($id_pelamar, $id_pekerjaan)
    {
        // $data['pelamar'] = $this->pekerjaan->get_whr('tbl_pelamar', 'id_pelamar', $id_pelamar, 'nama', 'asc');
        $data['pekerjaan'] = $this->pekerjaan->single_search('daftar_pelamar', 'id_pelamar', $id_pelamar, 'id_pekerjaan', $id_pekerjaan, 'nama', 'asc');

        $this->load->view('perekrut/pekerjaan/pelamar/detail_pelamar', $data);
    }

    public function ubah($id)
    {       
        $data['pekerjaan'] = $this->pekerjaan->get_whr('tbl_pekerjaan', 'id_pekerjaan', $id, 'nama_pekerjaan', 'asc');        

        $this->load->view('perekrut/pekerjaan/ubah_pekerjaan', $data);
    }

    public function ubah_proses()
    {
        $id_pekerjaan = $this->input->post('id_pekerjaan');
        $nama_pekerjaan = $this->input->post('nama_pekerjaan');
        $spesialis = $this->input->post('spesialis');
        $penempatan = $this->input->post('penempatan');
        $gaji = $this->input->post('gaji');
        $deskripsi = $this->input->post('deskripsi');
        $kualifikasi = $this->input->post('kualifikasi');
        $benefit = $this->input->post('benefit');

        $data = array(
            'kategori' => $spesialis,
            'nama_pekerjaan' => $nama_pekerjaan,
            'penempatan' => $penempatan,
            'deskripsi' => $deskripsi,
            'kualifikasi' => $kualifikasi,
            'keuntungan' => $benefit,
            'gaji' => $gaji
        );

        $id_pekerjaan_array = array(
            'id_pekerjaan' => $id_pekerjaan
        );

        $this->pekerjaan->update("tbl_pekerjaan", $data, $id_pekerjaan_array);

        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Ubah data berhasil
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>');
          redirect('perekrut');
    }
}
