<?php

class Pekerjaan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_bkk', 'pekerjaan');
    }

    public function detail($id)
    {
        $id_pelamar = $this->session->id_pelamar;
        $data['pekerjaan'] = $this->pekerjaan->get_whr('daftar_pekerjaan', 'id_pekerjaan', $id, 'nama_pekerjaan', 'asc');
        $data['lamar'] = $this->pekerjaan->get_one_multi_params('daftar_pelamar', $id_pelamar, 'id_pelamar', $id, 'id_pekerjaan');

        $data['jumlah'] = $this->pekerjaan->count_two('daftar_pelamar', 'id_pekerjaan', $id, 'id_pelamar', $id_pelamar);

        $this->load->view('pelamar/pekerjaan/detail_pekerjaan', $data);
    }

    public function lapor($id)
    {
        $get_pelamar = $this->pekerjaan->get_one('tbl_pekerjaan', $id, 'id_pekerjaan');
        $lapor = $get_pelamar->report + 1;

        $id_pelamar = $this->session->id_pelamar;

        $data_pelamar = array(
            'id_pekerjaan' => $id,
            'id_pelamar' => $id_pelamar
        );

        $id_pelamar = $this->session->id_pelamar;

        $data_pekerjaan = array(
            'report' => $lapor,
        );

        $id_pekerjaan_array = array(
            'id_pekerjaan' => $id
        );

        $this->pekerjaan->insert("tbl_pekerjaandetail", $data_pelamar);
        $this->pekerjaan->update("tbl_pekerjaan", $data_pekerjaan, $id_pekerjaan_array);

        $this->session->set_flashdata('message_pekerjaan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Berhasil melaporkan pekerjaan
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>');
        redirect('pelamar/pekerjaan/detail/' . $id);
    }

    public function lamar($id)
    {
        $id_pelamar = $this->session->id_pelamar;
        $get = $this->pekerjaan->get_one_multi_params('tbl_pekerjaandetail', $id_pelamar, 'id_pelamar', $id, 'id_pekerjaan');
        if ($get != null) {
            redirect('pelamar/pekerjaan/detail/' . $id);
        } else {
            $data['pekerjaan'] = $this->pekerjaan->get_whr('daftar_pekerjaan', 'id_pekerjaan', $id, 'nama_pekerjaan', 'asc');
            $data['input_data'] = array('');

            $this->load->view('pelamar/pekerjaan/lamar_pekerjaan', $data);
        }
    }

    public function lamar_proses($id)
    {
        $id_pelamar = $this->session->id_pelamar;

        $get = $this->pekerjaan->get_one('tbl_pelamar', $id_pelamar, 'id_pelamar');

        $proposal = $this->input->post('proposal');
        $tgl = date('Y-m-d');

        $tmp_cv = $_FILES['cv_file']['tmp_name'];
        if (!empty($tmp_cv)) {
            $cv_file = $id_pelamar . '_' . time() . '_' . $_FILES['cv_file']['name'];
            move_uploaded_file($tmp_cv, './assets/img/upload/pelamar/' . $get->folder . '/' . $cv_file);

            $data_input = array(
                'id_pekerjaan' => $id,
                'id_pelamar' => $id_pelamar,
                'proposal' => $proposal,
                'cv' => $cv_file,
                'tgl_melamar' => $tgl,
            );

            $this->pekerjaan->insert("tbl_pekerjaandetail", $data_input);

            $this->session->set_flashdata('message_pekerjaan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Berhasil melamar
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>');
            redirect('pelamar/pekerjaan/detail/' . $id);
        } else {
            $this->session->set_flashdata('message_lamar', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
          CV tidak boleh kosong
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>');
            $data['pekerjaan'] = $this->pekerjaan->get_whr('daftar_pekerjaan', 'id_pekerjaan', $id, 'nama_pekerjaan', 'asc');
            $data['input_data'] = array($proposal);

            $this->load->view('pelamar/pekerjaan/lamar_pekerjaan', $data);
        }
    }
}
