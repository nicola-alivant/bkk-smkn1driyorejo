<?php

class Login extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_bkk', 'auth');

        if ($this->session->id_perusahaan) {
            redirect('perekrut');
        } else if ($this->session->id_pelamar) {
            redirect('pelamar');
        } else if ($this->session->username) {
            redirect('admin');
        } else if ($this->session->userdata() == null) {
            redirect('perekrut/login');
        }
    }

    public function index()
    {
        $data['input_data'] = array(
            '',
            ''
        );

        $this->load->view('perekrut/auth/login', $data);
    }

    public function auth()
    {
        $email = $this->input->post('email');
        $pass = $this->input->post('password');

        $data['input_data'] = array(
            $email,
            $pass
        );

        $data_perusahaan = array(
            'email' => $email,
            'status' => 1
        );

        $auth_perusahaan = $this->auth->get("tbl_perusahaan", $data_perusahaan);

        $get_perusahaan = $this->auth->get_one_multi_params('tbl_perusahaan', $email, 'email', 1, 'status');

        if ($auth_perusahaan == TRUE) {
            if (password_verify($pass, $get_perusahaan->password)) {
                $this->session->set_userdata(
                    array(
                        'id_perusahaan' => $get_perusahaan->id_perusahaan,
                        'nama' => $get_perusahaan->perusahaan,
                        'logo' => $get_perusahaan->logo
                    )
                );
                redirect("perekrut");
            } else {
                $this->session->set_flashdata('message_login', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Password salah
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>');
                $this->load->view('perekrut/auth/login', $data);
            }
        } else if ($auth_perusahaan == TRUE && $get_perusahaan->status == 0) {
            $this->session->set_flashdata('message_login', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Akun dibanned
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>');
            $this->load->view('perekrut/auth/login', $data);
        } else {
            $this->session->set_flashdata('message_login', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Email salah
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>');
            $this->load->view('perekrut/auth/login', $data);
        }
    }
}
