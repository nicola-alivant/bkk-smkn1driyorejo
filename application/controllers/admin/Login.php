<?php

class Login extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_bkk', 'auth');

        if ($this->session->id_admin) {
            redirect('admin');
        } else if ($this->session->id_perusahaan) {
            redirect('perekrut');
        } else if ($this->session->id_pelamar) {
            redirect('pelamar');
        } else if ($this->session->userdata() == null) {
            redirect('admin/login');
        }
    }

    public function index()
    {
        $data['input_data'] = array(
            '',
            ''
        );

        $this->load->view('admin/auth/login', $data);
    }

    public function auth()
    {
        $username = $this->input->post('username');
        $pass = $this->input->post('password');

        $data['input_data'] = array(
            $username,
            $pass
        );

        $data_admin = array(
            'username' => $username,
            'status' => 1
        );

        $auth_admin = $this->auth->get("tbl_admin", $data_admin);

        $get_admin = $this->auth->get_one_multi_params('tbl_admin', $username, 'username', 1, 'status');

        if ($auth_admin == TRUE) {
            if (password_verify($pass, $get_admin->password)) {
                $this->session->set_userdata(
                    array(
                        'id_admin' => $get_admin->id_admin,
                        'username' => $get_admin->username
                    )
                );
                redirect("admin");
            } else {
                $this->session->set_flashdata('message_login', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
        Password salah
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>');
                $this->load->view('admin/auth/login', $data);
            }
        } else if ($auth_admin == TRUE && $get_admin->status == 0) {
            $this->session->set_flashdata('message_login', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Akun dibanned
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>');
            $this->load->view('admin/auth/login', $data);
        } else {
            $this->session->set_flashdata('message_login', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Username atau password salah
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>');
            $this->load->view('admin/auth/login', $data);
        }
    }
}
