<?php

class Profil extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_bkk', 'profil');
    }

    public function index()
    {
        $id = $this->session->id_perusahaan;
        $data['perusahaan'] = $this->profil->get_whr('tbl_perusahaan', 'id_perusahaan', $id, 'perusahaan', 'asc');

        $this->load->view('perekrut/profil/profil', $data);
    }

    public function ubah()
    {
        $id = $this->session->id_perusahaan;
        $data['perusahaan'] = $this->profil->get_whr('tbl_perusahaan', 'id_perusahaan', $id, 'perusahaan', 'asc');

        $this->load->view('perekrut/profil/ubah_profil', $data);
    }

    public function ubah_proses()
    {
        $id = $this->session->id_perusahaan;
        $input_data['menu'] = 'profil';
        $input_data['perusahaan'] = $this->profil->get_whr('tbl_perusahaan', 'id_perusahaan', $id, 'perusahaan', 'asc');

        $perusahaan = $this->input->post('nama_perusahaan');
        $alamat = $this->input->post('alamat');
        $bidang = $this->input->post('bidang_perusahaan');
        $deskripsi = $this->input->post('deskripsi');
        $email = $this->input->post('email');
        $npwp = $this->input->post('npwp');
        $pass = $this->input->post('password');
        $konf_pass = $this->input->post('konf_password');

        $get_nama = $this->profil->get_one('tbl_perusahaan', $perusahaan, 'perusahaan');
        $get_email = $this->profil->get_one_multi_params('tbl_perusahaan', $email, 'email', 1, 'status');
        $get_id = $this->profil->get_one('tbl_perusahaan', $id, 'id_perusahaan');

        if ($get_nama == FALSE || $get_id->perusahaan == $perusahaan) {
            if ($get_email == FALSE || $get_id->email == $email) {
                if ($pass == $konf_pass) {

                    $get = $this->profil->get_one('tbl_perusahaan', $id, 'id_perusahaan');
                    $tmp = $_FILES['logo_file']['tmp_name'];
                    $extension_file = pathinfo($_FILES["logo_file"]["name"], PATHINFO_EXTENSION);
                    $extension_logo = array(
                        "png",
                        "jpg",
                        "jpeg"
                    );
                    if (!in_array($extension_file, $extension_logo) && !empty($tmp)) {
                        $this->session->set_flashdata('message_ubah', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        File yang di upload harus png, jpg, atau jpeg
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>');
                        $this->load->view('perekrut/profil/ubah_profil', $input_data);
                    } else {
                        if (!empty($tmp)) {
                            $logo_file = $get->id_perusahaan . '_' . time() . '_' . $_FILES['logo_file']['name'];
                            move_uploaded_file($tmp, './assets/img/upload/perekrut/' . $logo_file);
                            unlink('./assets/img/upload/perekrut/' . $get->logo);
                        } else {
                            $logo_file = $get->logo;
                        }

                        $this->session->set_userdata(
                            array(
                                'nama' => $perusahaan,
                                'logo' => $logo_file
                            )
                        );

                        $data = array(
                            'perusahaan' => $perusahaan,
                            'alamat' => $alamat,
                            'bidang' => $bidang,
                            'deskripsi' => $deskripsi,
                            'email' => $email,
                            'npwp' => $npwp,
                            'logo' => $logo_file,
                        );

                        if (!empty($pass)) {
                            $data['password'] = password_hash($pass, PASSWORD_DEFAULT);
                        }

                        $id_perusahaan_array = array(
                            'id_perusahaan' => $id
                        );

                        $this->profil->update('tbl_perusahaan', $data, $id_perusahaan_array);

                        $this->session->set_flashdata('message_profil', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Berhasil mengubah profil
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>');
                        redirect('perekrut/profil');
                    }
                } else {
                    $this->session->set_flashdata('message_ubah', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Password tidak sama dengan konfirmasi password
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>');
                    $this->load->view('perekrut/profil/ubah_profil', $input_data);
                }
            } else {
                $this->session->set_flashdata('message_ubah', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Email sudah ada
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>');
                $this->load->view('perekrut/profil/ubah_profil', $input_data);
            }
        } else {
            $this->session->set_flashdata('message_ubah', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Nama perusahaan sudah ada
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>');
            $this->load->view('perekrut/profil/ubah_profil', $input_data);
        }
    }
}
