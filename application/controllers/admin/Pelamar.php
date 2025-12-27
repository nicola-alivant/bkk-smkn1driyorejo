<?php

class Pelamar extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_bkk', 'pelamar');
    }

    public function index()
    {
        $data['menu'] = 'pelamar';
        $data['pelamar'] = $this->pelamar->select('tbl_pelamar');

        $this->load->view('admin/pelamar/daftar_pelamar', $data);
    }

    public function detail($id)
    {
        $data['menu'] = 'pelamar';
        $where = array('id_pelamar' => $id);
        $data['pelamar'] = $this->pelamar->get('tbl_pelamar', $where);

        $this->load->view('admin/pelamar/detail_pelamar', $data);
    }

    public function hapus($id)
    {
        $get = $this->pelamar->get_one('tbl_pelamar', $id, 'id_pelamar');
        $path = './assets/img/upload/pelamar/' . $get->folder;
        $this->load->helper("file");
        delete_files($path, true);
        rmdir($path);        

        $where = array('id_pelamar' => $id);
        $this->pelamar->delete('tbl_pelamar', $where);

        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
        Hapus data berhasil
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>');
        redirect('admin/pelamar');
    }

    public function ubah_status($id)
    {
        $stat = $this->pelamar->get_one('tbl_pelamar', $id, 'id_pelamar');

        if ($stat->status == 0) {
            $status = 1;
        } else {
            $status = 0;
        }

        $data = array(
            'status' => $status
        );

        $id = array(
            'id_pelamar' => $id
        );

        $this->pelamar->update('tbl_pelamar', $data, $id);
        redirect('admin/pelamar');
    }

    public function tambah()
    {
        $data['menu'] = 'pelamar';
        $data['input_data'] = array(
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            ''
        );

        $this->load->view('admin/pelamar/tambah_alumnus', $data);
    }

    public function tambah_proses()
    {
        $data['menu'] = 'pelamar';

        $nama = $this->input->post('nama');
        $nik = $this->input->post('nik');
        $notelp = $this->input->post('notelp');
        $thn_lulus = $this->input->post('tahun');
        $jurusan = $this->input->post('jurusan');
        $pekerjaan = $this->input->post('pekerjaan');
        $keterangan = $this->input->post('keterangan');
        $alamat = $this->input->post('alamat');
        $pass = $this->input->post('password');
        $konf_pass = $this->input->post('konf_password');

        $data['input_data'] = array(
            $nama,
            $nik,
            $notelp,
            $thn_lulus,
            $jurusan,
            $pekerjaan,
            $keterangan,
            $alamat,
            $pass,
            $konf_pass
        );

        $get_nik_pelamar = $this->pelamar->get_one('tbl_pelamar', $nik, 'nik');
        if ($get_nik_pelamar == FALSE) {
            if ($pass == $konf_pass) {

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

                if (empty($tmp_foto)) {
                    $this->session->set_flashdata('message_regis', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Foto tidak boleh kosong
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>');
                    $this->load->view('admin/pelamar/tambah_alumnus', $data);
                } else if (!in_array($extension_foto, $req_foto)) {
                    $this->session->set_flashdata('message_regis', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                File foto yang di upload harus png, jpg, atau jpeg
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>');
                    $this->load->view('admin/pelamar/tambah_alumnus', $data);
                } else {
                    if (!in_array($extension_ijazah, $req_ijazah) && !empty($tmp_ijazah)) {
                        $this->session->set_flashdata('message_regis', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    File ijazah yang di upload harus png, jpg, jpeg, atau pdf
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>');
                        $this->load->view('admin/pelamar/tambah_alumnus', $data);
                    } else {
                        $data_input = array(
                            'nama' => $nama,
                            'alamat' => $alamat,
                            'notelp' => $notelp,
                            'thn_lulus' => $thn_lulus,
                            'jurusan' => $jurusan,
                            'pekerjaan' => $pekerjaan,
                            'keterangan_pekerjaan' => $keterangan,
                            'nik' => $nik,
                            'password' => password_hash($pass, PASSWORD_DEFAULT)
                        );

                        $this->pelamar->insert("tbl_pelamar", $data_input);

                        $this->session->set_flashdata('insert', TRUE);
                        if ($this->session->flashdata('insert') === TRUE) {
                            $get_pelamar = $this->pelamar->get_one_ordered('tbl_pelamar', 'id_pelamar', 'desc');
                            $id_pelamar = $get_pelamar->id_pelamar;

                            $tmp_nama = $get_pelamar->nama;
                            $folder = $id_pelamar . '_' . str_replace(' ', '-', $tmp_nama);

                            if (!is_dir('./assets/img/upload/pelamar/' . $folder)) {
                                mkdir('./assets/img/upload/pelamar/' . $folder, 0777, TRUE);
                            }

                            $foto_file = $id_pelamar . '_' . time() . '_' . 'ft' . '_' . $_FILES['foto_file']['name'];
                            move_uploaded_file($tmp_foto, './assets/img/upload/pelamar/' . $folder . '/' . $foto_file);

                            if (!empty($tmp_ijazah)) {
                                $ijazah_file = $id_pelamar . '_' . time() . '_' . 'ijz' . '_' . $_FILES['ijazah_file']['name'];
                                move_uploaded_file($tmp_ijazah, './assets/img/upload/pelamar/' . $folder . '/' . $ijazah_file);
                            } else {
                                $ijazah_file = "default.png";
                            }

                            $hasil_pelamar = array(
                                'foto' => $foto_file,
                                'ijazah' => $ijazah_file,
                                'folder' => $folder
                            );

                            $id_pelamar_array = array(
                                'id_pelamar' => $id_pelamar
                            );

                            $this->pelamar->update('tbl_pelamar', $hasil_pelamar, $id_pelamar_array);

                            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        Tambah data berhasil
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>');
                            redirect('admin/pelamar');
                        }
                    }
                }
            } else {
                $this->session->set_flashdata('message_regis', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Password tidak sama dengan konfirmasi password
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>');
                $this->load->view('admin/pelamar/tambah_alumnus', $data);
            }
        } else {
            $this->session->set_flashdata('message_regis', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            NIK sudah ada
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>');
            $this->load->view('admin/pelamar/tambah_alumnus', $data);
        }
    }
}
