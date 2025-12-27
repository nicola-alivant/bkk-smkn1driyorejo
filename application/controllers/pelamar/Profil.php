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
        $id = $this->session->id_pelamar;

        $data['pelamar'] = $this->profil->get_whr('tbl_pelamar', 'id_pelamar', $id, 'nama', 'asc');

        $this->load->view('pelamar/profil/profil', $data);
    }

    public function ubah()
    {
        $id = $this->session->id_pelamar;

        $data['pelamar'] = $this->profil->get_whr('tbl_pelamar', 'id_pelamar', $id, 'nama', 'asc');

        $this->load->view('pelamar/profil/ubah_profil', $data);
    }

    public function ubah_proses()
    {
        $id = $this->session->id_pelamar;

        $input_data['pelamar'] = $this->profil->get_whr('tbl_pelamar', 'id_pelamar', $id, 'nama', 'asc');

        $nama = $this->input->post('nama_pelamar');
        $nik_hidden = $this->input->post('nik_hidden');
        $notelp = $this->input->post('notelp');
        $thn_lulus = $this->input->post('thn_lulus');
        $jurusan = $this->input->post('jurusan');
        $pekerjaan = $this->input->post('pekerjaan');
        $keterangan = $this->input->post('keterangan');
        $alamat = $this->input->post('alamat');
        $pass = $this->input->post('password');
        $konf_pass = $this->input->post('konf_password');

        $get_nik = $this->profil->get_one_multi_params('tbl_pelamar', $nik_hidden, 'nik', 1, 'status');
        $get_id = $this->profil->get_one('tbl_pelamar', $id, 'id_pelamar');

        if ($get_nik == FALSE || $get_id->nik == $nik_hidden) {
            if ($pass == $konf_pass) {
                $get = $this->profil->get_one('tbl_pelamar', $id, 'id_pelamar');
                $tmp_foto = $_FILES['foto_file']['tmp_name'];
                $tmp_ijazah = $_FILES['ijazah_file']['tmp_name'];

                $extension_foto = pathinfo($_FILES["foto_file"]["name"], PATHINFO_EXTENSION);
                $extension_ijazah = pathinfo($_FILES["ijazah_file"]["name"], PATHINFO_EXTENSION);
                $req_foto = array(
                    "png",
                    "jpg",
                    "jpeg"
                );

                $req_ijazah = array(
                    "png",
                    "jpg",
                    "jpeg",
                    "pdf"
                );

                if (!in_array($extension_foto, $req_foto) && !empty($tmp_foto)) {
                    $this->session->set_flashdata('message_regis', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                File foto yang di upload harus png, jpg, atau jpeg
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>');
                    $this->load->view('pelamar/profil/ubah_profil', $input_data);
                } else {
                    if (!in_array($extension_ijazah, $req_ijazah) && !empty($tmp_ijazah)) {
                        $this->session->set_flashdata('message_regis', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    File ijazah yang di upload harus png, jpg, jpeg, atau pdf
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>');
                        $this->load->view('pelamar/profil/ubah_profil', $input_data);
                    } else {
                        if (!empty($tmp_foto)) {
                            $foto_file = $get->id_pelamar . '_' . time() . '_' . 'ft' . '_' . $_FILES['foto_file']['name'];
                            move_uploaded_file($tmp_foto, './assets/img/upload/pelamar/' . $get->folder . '/' . $foto_file);
                            unlink('./assets/img/upload/pelamar/' . $get->folder . '/' . $get->foto);
                        } else {
                            $foto_file = $get->foto;
                        }

                        if (!empty($tmp_ijazah)) {
                            $ijazah_file = $get->id_pelamar . '_' . time() . '_' . 'ijz' . '_' . $_FILES['ijazah_file']['name'];
                            move_uploaded_file($tmp_ijazah, './assets/img/upload/pelamar/' . $get->folder . '/' . $ijazah_file);
                            unlink('./assets/img/upload/pelamar/' . $get->folder . '/' . $get->ijazah);
                        } else {
                            $ijazah_file = $get->ijazah;
                        }

                        $this->session->set_userdata(
                            array(
                                'nama' => $nama,
                                'foto' => $foto_file
                            )
                        );

                        $data = array(
                            'nama' => $nama,
                            'alamat' => $alamat,
                            'notelp' => $notelp,
                            'thn_lulus' => $thn_lulus,
                            'jurusan' => $jurusan,
                            'pekerjaan' => $pekerjaan,
                            'keterangan_pekerjaan' => $keterangan,
                            'nik' => $nik_hidden,
                            'foto' => $foto_file,
                            'ijazah' => $ijazah_file,
                        );

                        if (!empty($pass)) {
                            $data['password'] = password_hash($pass, PASSWORD_DEFAULT);
                        }

                        $id_pelamar_array = array(
                            'id_pelamar' => $id
                        );

                        $this->profil->update('tbl_pelamar', $data, $id_pelamar_array);

                        $this->session->set_flashdata('message_profil', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        Berhasil mengubah profil
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>');
                        redirect('pelamar/profil');
                    }
                }
            } else {
                $this->session->set_flashdata('message_regis', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Password tidak sama dengan konfirmasi password
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>');
                $this->load->view('pelamar/profil/ubah_profil', $input_data);
            }
        } else if ($get_nik == TRUE) {
            $this->session->set_flashdata('message_regis', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            NIK sudah ada
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>');
            $this->load->view('pelamar/profil/ubah_profil', $input_data);
        }
    }
}
