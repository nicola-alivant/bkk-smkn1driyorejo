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

        $this->load->view('perekrut/auth/lupa_pass', $data);
    }

    public function lupa_pass_proses()
    {
        $email = $this->input->post('email');
        $pass = $this->input->post('password');
        $konf_pass = $this->input->post('konf_password');

        $data['input_data'] = array(
            $email,
            $pass,
            $konf_pass
        );

        $get_email = $this->auth->get_one('tbl_perusahaan', $email, 'email', 1, 'status');

        if ($get_email == TRUE) {
            if ($pass == $konf_pass) {
                $hasil_perusahaan = array(
                    'password' => password_hash($pass, PASSWORD_DEFAULT)
                );

                $email_array = array(
                    'email' => $email
                );

                $this->auth->update('tbl_perusahaan', $hasil_perusahaan, $email_array);

                $this->session->set_flashdata('message_login', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Ubah password berhasil, silahkan login
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>');
                redirect('perekrut/login');
            } else {
                $this->session->set_flashdata('message_lupa', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Password tidak sama dengan konfirmasi password
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>');

                $this->load->view('perekrut/auth/lupa_pass', $data);
            }
        } else {
            $this->session->set_flashdata('message_lupa', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            Email tidak terdaftar
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>');

            $this->load->view('perekrut/auth/lupa_pass', $data);
        }
    }
}
