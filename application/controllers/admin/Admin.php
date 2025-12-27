<?php

class Admin extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_bkk', 'admin');
    }

    public function index()
    {
        $data['menu'] = 'admin';
        $data['admin'] = $this->admin->select('tbl_admin');

        $this->load->view('admin/admin/daftar_admin', $data);
    }

    public function tambah()
    {
        $data['menu'] = 'admin';
        $data['input_data'] = array(
            '',
            '',
            '',
        );

        $this->load->view('admin/admin/tambah_admin', $data);
    }

    public function tambah_proses()
    {
        $data['menu'] = 'admin';

        $username = $this->input->post('username');
        $pass = $this->input->post('password');
        $conf_pass = $this->input->post('konf_password');

        $data['input_data'] = array(
            $username,
            $pass,
            $conf_pass,
        );

        $getData = $this->admin->get_one('tbl_admin', $username, 'username');

        if ($getData == FALSE) {
            if ($pass == $conf_pass) {
                $hasil = array(
                    'username' => $username,
                    'password' => password_hash($pass, PASSWORD_DEFAULT),
                    'status' => 1
                );

                $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Berhasil menambah data
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>');

                $this->admin->insert("tbl_admin", $hasil);
                redirect('admin/daftar_admin');
            } else {
                $this->session->set_flashdata('message_admin', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Password tidak sama
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>');

                $this->load->view('admin/admin/tambah_admin', $data);
            }
        } else {
            $this->session->set_flashdata('message_admin', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            Username sudah ada
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>');

            $this->load->view('admin/admin/tambah_admin', $data);
        }
    }

    public function ubah($id)
    {
        $data['menu'] = 'admin';
        $where = array('id_admin' => $id);
        $data['admin'] = $this->admin->get('tbl_admin', $where);

        $this->load->view('admin/admin/ubah_admin', $data);
    }

    public function ubah_proses()
    {
        $data['menu'] = 'admin';

        $id = $this->input->post('id_admin');
        $username = $this->input->post('username');
        $pass = $this->input->post('password');
        $conf_pass = $this->input->post('konf_password');

        $cekData = $this->admin->check_value('tbl_admin', 'username', $username);
        $getData = $this->admin->get_one('tbl_admin', $id, 'id_admin');

        if ($cekData == TRUE && $getData->username == $username) {
            if ($pass == $conf_pass) {
                $hasil = array(
                    'username' => $username
                );

                if (!empty($pass)) {
                    $hasil['password'] = password_hash($pass, PASSWORD_DEFAULT);
                }

                if ($id == $this->session->id_admin) {
                    $this->session->set_userdata(
                        array(
                            'id_admin' => $id,
                            'username' => $username
                        )
                    );
                }

                $id_admin = array(
                    'id_admin' => $id
                );

                $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Berhasil mengubah data
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>');

                $this->admin->update('tbl_admin', $hasil, $id_admin);
                redirect('admin/daftar_admin');
            } else if ($cekData == FALSE) {
                $hasil = array(
                    'username' => $username,
                    'password' => $pass
                );

                if ($id == $this->session->id_admin) {
                    $this->session->set_userdata(
                        array(
                            'id_admin' => $id,
                            'username' => $username
                        )
                    );
                }

                $id_admin = array(
                    'id_admin' => $id
                );

                $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Berhasil mengubah data
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>');

                $this->admin->update('tbl_admin', $hasil, $id_admin);
                redirect('admin/admin');
            } else {
                $this->session->set_flashdata('message_admin', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Password tidak sama
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>');

                redirect('admin/admin/ubah/' . $id);
            }
        } else {
            $this->session->set_flashdata('message_admin', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            Username sudah ada
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>');

            redirect('admin/admin/ubah/' . $id);
        }
    }

    public function hapus($id)
    {
        $where = array('id_admin' => $id);
        $this->admin->delete('tbl_admin', $where);

        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
        Hapus data berhasil
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>');
        redirect('admin/daftar_admin');
    }

    public function ubah_status($id)
    {
        $stat = $this->admin->get_one('tbl_admin', $id, 'id_admin');

        if ($stat->status == 0) {
            $status = 1;
        } else {
            $status = 0;
        }

        $data = array(
            'status' => $status
        );

        $id = array(
            'id_admin' => $id
        );

        $this->admin->update('tbl_admin', $data, $id);
        redirect('admin/daftar_admin');
    }
}
