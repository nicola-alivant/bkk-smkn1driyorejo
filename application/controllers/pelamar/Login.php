<?php

class Login extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_bkk', 'auth');

        if ($this->session->id_pelamar) {
            redirect('pelamar');
        } else if ($this->session->id_perusahaan) {
            redirect('perekrut');
        } else if ($this->session->username) {
            redirect('admin');
        } else if ($this->session->userdata() == null) {
            redirect('pelamar/login');
        }
    }

    public function index()
    {
        $data['input_data'] = array(
            '',
            ''
        );

        $this->load->view('pelamar/auth/login', $data);
    }

    public function auth()
    {
        $nik = $this->input->post('nik');
        $pass = $this->input->post('password');

        $data['input_data'] = array(
            $nik,
            $pass
        );

        $data_pelamar = array(
            'nik' => $nik,
            'status' => 1
        );

        $auth_pelamar = $this->auth->get("tbl_pelamar", $data_pelamar);

        $get_pelamar = $this->auth->get_one('tbl_pelamar', $nik, 'nik');

        if ($auth_pelamar == TRUE) {
            if (password_verify($pass, $get_pelamar->password)) {
                $this->session->set_userdata(
                    array(
                        'id_pelamar' => $get_pelamar->id_pelamar,
                        'nama' => $get_pelamar->nama,
                        'foto' => $get_pelamar->foto
                    )
                );
                redirect("pelamar");
            } else {
                $this->session->set_flashdata('message_login', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            Password salah
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>');
                $this->load->view('pelamar/auth/login', $data);
            }
        } else if ($auth_pelamar == TRUE && $get_pelamar->status == 0) {
            $this->session->set_flashdata('message_login', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Akun dibanned
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>');
            $this->load->view('pelamar/auth/login', $data);
        } else {
            $this->session->set_flashdata('message_login', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                NIK atau password salah
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>');
            $this->load->view('pelamar/auth/login', $data);
        }
    }
}
