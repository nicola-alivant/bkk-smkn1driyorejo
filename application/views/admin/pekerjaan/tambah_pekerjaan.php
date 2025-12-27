<?php
$this->load->view('templates/header');
$this->load->view('templates/toolbar_admin', ['menu', $menu]);
?>

<main class="px-3 mb-3" style="background-color: #f8f8f8;">
    <div class="container">
        <div class="row">

            <div class="col-12 col-md-10 col-lg-8 col-xl-7 mb-5 mx-auto my-auto">
                <div class="card" style="border-radius: 1rem;">
                    <div class="card-body">

                        <div class="row">
                            <div class="col-12">
                                <?= $this->session->flashdata('message_pekerjaan') ?>
                                <form action="<?= base_url('admin/pekerjaan/tambah_proses') ?>" method="POST">
                                    <h3 class="mb-3 text-center">Pekerjaan</h3>

                                    <div class="row">
                                        <div class="form-group col-md-6 mb-4">
                                            <label for="pekerjaan">Nama Pekerjaan</label>
                                            <input class="form-control" type="text" id="pekerjaan" name="nama_pekerjaan" value="<?= $input_pekerjaan[0]; ?>" required>
                                        </div><br>

                                        <div class="form-group col-md-6 mb-4">
                                            <label for="jurusan">Jurusan</label>
                                            <select name="spesialis" id="jurusan" class="form-control" required>
                                                    <option <?php if ($input_pekerjaan[1] == 'Umum') echo 'selected'; ?>>Umum</option>
                                                    <option <?php if ($input_pekerjaan[1] == 'Teknik Instalasi Tenaga Listrik') echo 'selected'; ?>>Teknik Instalasi Tenaga Listrik</option>
                                                    <option <?php if ($input_pekerjaan[1] == 'Teknik Elektronika Industri') echo 'selected'; ?>>Teknik Elektronika Industri</option>
                                                    <option <?php if ($input_pekerjaan[1] == 'Teknik Pemesinan') echo 'selected'; ?>>Teknik Pemesinan</option>
                                                    <option <?php if ($input_pekerjaan[1] == 'Analisis Pengujian Laboratorium') echo 'selected'; ?>>Analisis Pengujian Laboratorium</option>
                                                    <option <?php if ($input_pekerjaan[1] == 'Multimedia / DKV') echo 'selected'; ?>>Multimedia / DKV</option>
                                            </select>
                                        </div><br>

                                        <div class="form-group col-md-6 mb-4">
                                            <label for="penempatan">Penempatan</label>
                                            <input class="form-control" type="text" id="penempatan" name="penempatan" value="<?= $input_pekerjaan[2]; ?>" required>
                                        </div><br>

                                        <div class="form-group col-md-6 mb-4">
                                            <label for="gaji">Gaji Yang Ditawarkan</label>
                                            <select name="gaji" id="gaji" class="form-control">
                                                <option>< 2 Juta</option>
                                                <option>2 Juta - 4 Juta</option>
                                                <option>4 Juta - 6 Juta</option>
                                                <option>> 6 Juta</option>
                                            </select>
                                        </div><br>

                                        <div class="form-group col-md-12 mb-4">
                                            <label for="deskripsi_pekerjaan">Deskripsi Pekerjaan</label>
                                            <textarea class="form-control" type="text" id="deskripsi_pekerjaan" name="deskripsi_pekerjaan" rows="4" required><?= $input_pekerjaan[4]; ?></textarea>
                                        </div><br>

                                        <div class="form-group col-md-12 mb-4">
                                            <label for="kualifikasi">Kualifikasi</label>
                                            <textarea class="form-control" type="text" id="kualifikasi" name="kualifikasi" rows="4" required><?= $input_pekerjaan[5]; ?></textarea>
                                        </div><br>

                                        <div class="form-group col-md-12 mb-4">
                                            <label for="benefit">Benefit</label>
                                            <textarea class="form-control" type="text" id="benefit" name="benefit" rows="4" required><?= $input_pekerjaan[6]; ?></textarea>
                                        </div><br>
                                    </div>

                                    <hr><br>
                                    <h3 class="mb-3 text-center">Perusahaan</h3>

                                    <p class="text-secondary">Apakah profil perusahaan yang akan anda masukan, sebelumnya pernah dimasukan juga?</p>
                                    <div class="radio">
                                        <input type="radio" onclick="checkEmail()" name="check" id="ya" checked />
                                        <label for="ya">Pernah</label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" onclick="checkEmail()" name="check" id="tidak" />
                                        <label for="tidak">Tidak pernah</label>
                                        <br><br>
                                    </div>

                                    <div id="form_ya">
                                        <div class="row">
                                            <div class="form-group col-md-12 mb-4">
                                                <label for="email_ya">Email</label>
                                                <input class="form-control" type="email" id="email_ya" name="email_ya">
                                            </div><br>
                                        </div>
                                    </div>

                                    <div id="form_tidak" style="display: none">
                                        <div class="row">
                                            <div class="form-group col-md-6 mb-4">
                                                <label for="nama">Nama Perusahaan</label>
                                                <input class="form-control" type="text" id="nama" name="nama_perusahaan">
                                            </div><br>

                                            <div class="form-group col-md-6 mb-4">
                                                <label for="alamat">Alamat</label>
                                                <input class="form-control" type="text" id="alamat" name="alamat">
                                            </div><br>

                                            <div class="form-group col-md-6 mb-4">
                                                <label for="bidang">Bidang</label>
                                                <input class="form-control" type="text" id="bidang" name="bidang_perusahaan">
                                            </div><br>

                                            <div class="form-group col-md-6 mb-4">
                                                <label for="email_tidak">Email</label>
                                                <input class="form-control" type="email" id="email_tidak" name="email_tidak">
                                            </div><br>

                                            <div class="form-group col-md-12 mb-4 d-flex">
                                                <input class="form-control" type="text" placeholder="Logo Perusahaan" id="logo" name="logo" disabled>
                                                <input id='logo_file' type='file' name='logo_file' hidden />
                                                <input class="btn btn-secondary btn-sm text-light float-md-end" id='buttonid' type='button' value='Upload' />
                                            </div><br>

                                            <div class="form-group col-md-12 mb-4">
                                                <label for="deskripsi_perusahaan">Deskripsi perusahaan</label>
                                                <textarea class="form-control" type="text" id="deskripsi_perusahaan" name="deskripsi_perusahaan" rows="4"></textarea>
                                            </div><br>
                                        </div>
                                    </div>

                                    <div class="form-group d-grid gap-2">
                                        <button name="submit" class="btn btn-primary btn-lg btn-block"><span class="fs-5">Submit</span></button>
                                    </div><br>

                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

<script type="text/javascript">
    function checkEmail() {
        if (document.getElementById('ya').checked) {
            document.getElementById('form_ya').style.display = 'block';
            document.getElementById('form_tidak').style.display = 'none';
        } else {
            document.getElementById('form_ya').style.display = 'none';
            document.getElementById('form_tidak').style.display = 'block';
        }
    }
</script>

<?php
$this->load->view('templates/footer');
?>