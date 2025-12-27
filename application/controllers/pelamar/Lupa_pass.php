<?php

class Lupa_pass extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_bkk', 'auth');
    }

    public function index()
    {
        $data['input_data'] = array(
            '',
            '',
            ''
        );

        $this->load->view('pelamar/auth/lupa_pass', $data);
    }

    public function lupa_pass()
    {
        $nik = $this->input->post('nik');
        $pass = $this->input->post('password');
        $konf_pass = $this->input->post('konf_password');

        $data['input_data'] = array(
            $nik,
            $pass,
            $konf_pass
        );

        $get_nik = $this->auth->get_one('tbl_pelamar', $nik, 'nik');

        if ($get_nik == TRUE) {
            if ($pass == $konf_pass) {
                $hasil_pelamar = array(
                    'password' => password_hash($pass, PASSWORD_DEFAULT)
                );

                $nik_array = array(
                    'nik' => $nik
                );

                $this->auth->update('tbl_pelamar', $hasil_pelamar, $nik_array);

                $this->session->set_flashdata('message_login', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Ubah password berhasil, silahkan login
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>');
                redirect('pelamar/login');
            } else {
                $this->session->set_flashdata('message_lupa', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Password tidak sama dengan konfirmasi password
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>');

                $this->load->view('pelamar/auth/lupa_pass', $data);
            }
        } else {
            $this->session->set_flashdata('message_lupa', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            NIK tidak ada
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>');

            $this->load->view('pelamar/auth/lupa_pass', $data);
        }
    }
}
