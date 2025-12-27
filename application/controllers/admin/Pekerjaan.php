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
        $data['menu'] = 'pekerjaan';
        $data['pekerjaan'] = $this->pekerjaan->select('tbl_pekerjaan');

        $this->load->view('admin/pekerjaan/daftar_pekerjaan', $data);
    }

    public function tambah()
    {
        $data['menu'] = 'pekerjaan';

        $data['input_pekerjaan'] = array(
            '',
            '',
            '',
            '',
            '',
            '',
            ''
        );

        $this->load->view('admin/pekerjaan/tambah_pekerjaan', $data);
    }

    public function tambah_proses()
    {
        $data['menu'] = 'pekerjaan';

        // Pekerjaan
        $nama_pekerjaan = $this->input->post('nama_pekerjaan');
        $spesialis = $this->input->post('spesialis');
        $penempatan = $this->input->post('penempatan');
        $gaji = $this->input->post('gaji');
        $deskripsi_pekerjaan = $this->input->post('deskripsi_pekerjaan');
        $kualifikasi = $this->input->post('kualifikasi');
        $benefit = $this->input->post('benefit');
        $tgl = date('Y-m-d');

        $data['input_pekerjaan'] = array(
            $nama_pekerjaan,
            $spesialis,
            $penempatan,
            $gaji,
            $deskripsi_pekerjaan,
            $kualifikasi,
            $benefit
        );

        // Perusahaan jika ada
        $email_ya = $this->input->post('email_ya');

        // Perusahaan jika tidak ada        
        $perusahaan = $this->input->post('nama_perusahaan');
        $alamat = $this->input->post('alamat');
        $bidang = $this->input->post('bidang_perusahaan');
        $deskripsi_perusahaan = $this->input->post('deskripsi_perusahaan');
        $email_tidak = $this->input->post('email_tidak');

        $get_perusahaan_lama = $this->pekerjaan->get_one_multi_params('tbl_perusahaan', $email_ya, 'email', 2, 'status');

        if ($get_perusahaan_lama != null) {
            $data_pekerjaan = array(
                'id_perusahaan' => $get_perusahaan_lama->id_perusahaan,
                'kategori' => $spesialis,
                'nama_pekerjaan' => $nama_pekerjaan,
                'penempatan' => $penempatan,
                'deskripsi' => $deskripsi_pekerjaan,
                'kualifikasi' => $kualifikasi,
                'keuntungan' => $benefit,
                'gaji' => $gaji,
                'tgl_unggah' => $tgl,
            );

            $this->pekerjaan->insert("tbl_pekerjaan", $data_pekerjaan);

            $this->session->set_flashdata('message_pekerjaan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Tambah data berhasil
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>');
            redirect('admin/pekerjaan');
        } else if (!empty($email_tidak)) {
            $get_nama = $this->pekerjaan->get_one('tbl_perusahaan', $perusahaan, 'perusahaan');
            $get_email = $this->pekerjaan->get_one('tbl_perusahaan', $email_tidak, 'email');

            if ($get_nama == FALSE) {
                $this->session->set_flashdata('message_pekerjaan', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Nama perusahaan sudah ada
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>');
                $this->load->view('admin/pekerjaan/tambah', $data);
            } else if ($get_email == FALSE) {
                $this->session->set_flashdata('message_pekerjaan', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Email sudah ada
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>');
                $this->load->view('admin/pekerjaan/tambah', $data);
            } else {
                $data_perusahaan = array(
                    'perusahaan' => $perusahaan,
                    'alamat' => $alamat,
                    'bidang' => $bidang,
                    'deskripsi' => $deskripsi_perusahaan,
                    'email' => $email_tidak,
                    'status' => 2
                );

                $is_success = $this->pekerjaan->insert("tbl_perusahaan", $data_perusahaan);

                if ($is_success) {
                    $get_perusahaan_baru = $this->pekerjaan->get_one_multi_params('tbl_perusahaan', $email_tidak, 'email', 2, 'status');

                    $data_pekerjaan = array(
                        'id_perusahaan' => $get_perusahaan_baru->id_perusahaan,
                        'kategori' => $spesialis,
                        'nama_pekerjaan' => $nama_pekerjaan,
                        'penempatan' => $penempatan,
                        'deskripsi' => $deskripsi_pekerjaan,
                        'kualifikasi' => $kualifikasi,
                        'keuntungan' => $benefit,
                        'gaji' => $gaji,
                        'tgl_unggah' => $tgl,
                    );

                    $this->pekerjaan->insert("tbl_pekerjaan", $data_pekerjaan);

                    $this->session->set_flashdata('message_pekerjaan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Tambah data berhasil
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>');
                    redirect('admin/pekerjaan');
                }
            }
        } else {
            $this->session->set_flashdata('message_pekerjaan', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Email tidak terdaftar
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>');
            redirect('admin/pekerjaan/tambah');
        }
    }

    public function detail($id)
    {
        $data['menu'] = 'pekerjaan';
        $where = array('id_pekerjaan' => $id);
        $data['pekerjaan'] = $this->pekerjaan->get('daftar_pekerjaan', $where);

        $this->load->view('admin/pekerjaan/detail_pekerjaan', $data);
    }

    public function hapus($id)
    {
        $where = array('id_pekerjaan' => $id);
        $this->pekerjaan->delete('tbl_pekerjaan', $where);
        $this->pekerjaan->delete('tbl_pekerjaandetail', $where);

        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
        Hapus data berhasil
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>');
        redirect('admin/pekerjaan');
    }

    public function ubah_status($id)
    {
        $stat = $this->pekerjaan->get_one('tbl_pekerjaan', $id, 'id_pekerjaan');

        if ($stat->status == 0) {
            $status = 1;
        } else {
            $status = 0;
        }

        $data = array(
            'status' => $status
        );

        $id = array(
            'id_pekerjaan' => $id
        );

        $this->pekerjaan->update('tbl_pekerjaan', $data, $id);
        redirect('admin/pekerjaan');
    }
}
