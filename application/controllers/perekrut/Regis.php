<?php

class Regis extends CI_Controller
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
            '',
            '',
            '',
            '',
            '',
            '',
        );

        $this->load->view('perekrut/auth/regis', $data);
    }

    public function regis()
    {
        $perusahaan = $this->input->post('nama_perusahaan');
        $alamat = $this->input->post('alamat');
        $bidang = $this->input->post('bidang_perusahaan');
        $deskripsi = $this->input->post('deskripsi');
        $email = $this->input->post('email');
        $npwp = $this->input->post('npwp');
        $pass = $this->input->post('password');
        $konf_pass = $this->input->post('konf_password');

        $data['input_data'] = array(
            $perusahaan,
            $alamat,
            $bidang,
            $email,
            $npwp,
            $deskripsi,
            $pass,
            $konf_pass
        );

        $get_nama = $this->auth->get_one('tbl_perusahaan', $perusahaan, 'perusahaan');
        $get_email_perekrut = $this->auth->get_one('tbl_perusahaan', $email, 'email');
        if ($get_email_perekrut == FALSE) {
            if ($get_nama == FALSE) {
                if ($pass == $konf_pass) {
                    $tmp_logo = $_FILES['logo_file']['tmp_name'];
                    $extension_file = pathinfo($_FILES["logo_file"]["name"], PATHINFO_EXTENSION);
                    $extension_req = array(
                        "png",
                        "jpg",
                        "jpeg"
                    );
                    if (empty($tmp_logo)) {
                        $this->session->set_flashdata('message_regis', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Logo tidak boleh kosong
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>');
                        $this->load->view('perekrut/auth/regis', $data);
                    } else if (!in_array($extension_file, $extension_req)) {
                        $this->session->set_flashdata('message_regis', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        File yang di upload harus png, jpg, atau jpeg
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>');
                        $this->load->view('perekrut/auth/regis', $data);
                    } else {

                        if ($get_email_perekrut->status == 2) {
                            if (!empty($tmp_logo)) {
                                $logo_file = $get_email_perekrut->id_perusahaan . '_' . time() . '_' . $_FILES['logo_file']['name'];
                                move_uploaded_file($tmp_logo, './assets/img/upload/perekrut/' . $logo_file);                                
                                unlink('./assets/img/upload/perekrut/' . $get_email_perekrut->logo);                                
                            } else {
                                $logo_file = $get_email_perekrut->logo;
                            }

                            $data_input = array(
                                'perusahaan' => $perusahaan,
                                'alamat' => $alamat,
                                'bidang' => $bidang,
                                'deskripsi' => $deskripsi,
                                'email' => $email,
                                'npwp' => $npwp,
                                'password' => password_hash($pass, PASSWORD_DEFAULT),
                                'status' => 1
                            );

                            $id_perusahaan_array = array(
                                'id_perusahaan' => $get_email_perekrut->id
                            );
    
                            $this->auth->update('tbl_perusahaan', $data_input, $id_perusahaan_array);
                        } else {
                            $data_input = array(
                                'perusahaan' => $perusahaan,
                                'alamat' => $alamat,
                                'bidang' => $bidang,
                                'deskripsi' => $deskripsi,
                                'email' => $email,
                                'password' => password_hash($pass, PASSWORD_DEFAULT)
                            );

                            $this->auth->insert("tbl_perusahaan", $data_input);

                            $this->session->set_flashdata('insert', TRUE);
                            if ($this->session->flashdata('insert') === TRUE) {
                                $get_perusahaan = $this->auth->get_one_ordered('tbl_perusahaan', 'id_perusahaan', 'desc');
                                $id_perusahaan = $get_perusahaan->id_perusahaan;

                                $logo_file = $id_perusahaan . '_' . time() . '_' . $_FILES['logo_file']['name'];
                                move_uploaded_file($tmp_logo, './assets/img/upload/perekrut/' . $logo_file);

                                $hasil_perusahaan = array(
                                    'logo' => $logo_file
                                );

                                $id_perusahaan_array = array(
                                    'id_perusahaan' => $id_perusahaan
                                );

                                $this->auth->update('tbl_perusahaan', $hasil_perusahaan, $id_perusahaan_array);

                                $this->session->set_flashdata('message_login', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Registrasi berhasil, silahkan login
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>');
                                redirect('perekrut/login');
                            }
                        }
                    }
                } else {
                    $this->session->set_flashdata('message_regis', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Password tidak sama dengan konfirmasi password
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>');
                    $this->load->view('perekrut/auth/regis', $data);
                }
            } else {
                $this->session->set_flashdata('message_regis', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Nama perusahaan sudah ada
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>');
                $this->load->view('perekrut/auth/regis', $data);
            }
        } else {
            $this->session->set_flashdata('message_regis', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            Email sudah ada
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>');
            $this->load->view('perekrut/auth/regis', $data);
        }
    }
}
