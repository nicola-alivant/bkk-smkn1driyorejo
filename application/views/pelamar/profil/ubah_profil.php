<?php
$this->load->view('templates/header');
$this->load->view('templates/toolbar_pelamar');
?>

<main class="my-auto px-4">
    <div class="container">
        <div class="row">

            <div class="col-12 col-md-10 col-lg-8 col-xl-7 mb-5 mx-auto">
                <div class="card" style="border-radius: 1rem;">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">

                                <h3 class="mb-3 text-center">Ubah Profil</h3>
                                <?= $this->session->flashdata('message_regis') ?>
                                <?php foreach ($pelamar as $row) : ?>
                                    <form id="form" action="<?= base_url('pelamar/profil/ubah_proses') ?>" method="post" enctype="multipart/form-data">

                                        <input type="text" name="nik_hidden" value="<?= $row->nik ?>" hidden>

                                        <div class="row">
                                            <div class="form-group col-md-6 mb-4">
                                                <label for="nama">Nama</label>
                                                <input class="form-control" type="text" id="nama" name="nama_pelamar" value="<?= $row->nama ?>" required>
                                            </div><br>

                                            <div class="form-group col-md-6 mb-4">
                                                <label for="nik">NIK</label>
                                                <input class="form-control" type="number" id="nik" name="nik" value="<?= $row->nik ?>" disabled>
                                            </div><br>

                                            <div class="form-group col-md-6 mb-4">
                                                <label for="notelp">Nomor Telepon</label>
                                                <input class="form-control" type="number" id="notelp" name="notelp" min="1" value="<?= $row->notelp ?>" required>
                                            </div><br>

                                            <div class="form-group col-md-6 mb-4">
                                                <label for="thn_lulus">Tahun Lulus</label>
                                                <input class="form-control" type="number" id="thn_lulus" name="thn_lulus" min="1" value="<?= $row->thn_lulus ?>" required>
                                            </div><br>

                                            <div class="form-group col-md-6 mb-4">
                                                <label for="jurusan">Jurusan</label>
                                                <select name="jurusan" id="jurusan" class="form-control">
                                                    <option <?php if ($row->jurusan == 'Teknik Instalasi Tenaga Listrik') echo 'selected'; ?>>Teknik Instalasi Tenaga Listrik</option>
                                                    <option <?php if ($row->jurusan == 'Teknik Elektronika Industri') echo 'selected'; ?>>Teknik Elektronika Industri</option>
                                                    <option <?php if ($row->jurusan == 'Teknik Pemesinan') echo 'selected'; ?>>Teknik Pemesinan</option>
                                                    <option <?php if ($row->jurusan == 'Analisis Pengujian Laboratorium') echo 'selected'; ?>>Analisis Pengujian Laboratorium</option>
                                                    <option <?php if ($row->jurusan == 'Multimedia / DKV') echo 'selected'; ?>>Multimedia / DKV</option>
                                                </select>
                                            </div><br>

                                            <div class="form-group col-md-6 mb-4">
                                                <label for="pekerjaan">Pekerjaan</label>
                                                <select onchange="showKeterangan(this)" name="pekerjaan" id="pekerjaan" class="form-control">
                                                    <option <?php if ($row->pekerjaan == 'Belum Bekerja') echo 'selected'; ?>>Belum Bekerja</option>
                                                    <option <?php if ($row->pekerjaan == 'Sudah Bekerja') echo 'selected'; ?>>Sudah Bekerja</option>
                                                    <option <?php if ($row->pekerjaan == 'Wirausaha') echo 'selected'; ?>>Wirausaha</option>
                                                    <option <?php if ($row->pekerjaan == 'Melanjutkan Studi') echo 'selected'; ?>>Melanjutkan Studi</option>
                                                </select>
                                            </div><br>

                                            <div class="form-group col-md-12 mb-4" id="field_keterangan" style="display: none;">
                                                <label for="keterangan" id="label_keterangan">Keterangan</label>
                                                <input class="form-control" type="text" id="keterangan" name="keterangan" value="<?= $row->keterangan_pekerjaan ?>">
                                                <p class="mb-2 text-secondary" id="note_keterangan" style="display: none;">*Note: nama posisi - tempat bekerja</p>
                                            </div><br>

                                            <div class="form-group col-md-12 mb-4">
                                                <label for="alamat">Alamat Domisili</label>
                                                <input class="form-control" type="text" id="alamat" name="alamat" value="<?= $row->alamat ?>" required>
                                            </div><br>

                                            <div class="form-group col-md-12 mb-4 d-flex">
                                                <input class="form-control" type="text" placeholder="Pas Foto" id="foto" name="foto" disabled>
                                                <input id='foto_file' type='file' name='foto_file' hidden />
                                                <input class="btn btn-secondary btn-sm text-light float-md-end" id='foto_button' type='button' value='Upload' />
                                            </div><br>

                                            <div class="form-group col-md-12 mb-4 d-flex">
                                                <input class="form-control" type="text" placeholder="Ijazah" id="ijazah" name="ijazah" disabled>
                                                <input id='ijazah_file' type='file' name='ijazah_file' hidden />
                                                <input class="btn btn-secondary btn-sm text-light float-md-end" id='ijazah_button' type='button' value='Upload' />
                                            </div><br>

                                            <div class="form-group col-md-6 mb-4">
                                                <label for="password">Password</label>
                                                <div class="d-flex">
                                                    <input class="form-control" type="password" id="password" name="password">
                                                    <i style="margin-left: -24px !important;" class="bi bi-eye-slash my-auto" id="icPassword"></i>
                                                </div>
                                            </div><br>

                                            <div class="form-group col-md-6 mb-4">
                                                <label for="konf_password">Konfirmasi Password</label>
                                                <div class="d-flex">
                                                    <input class="form-control" type="password" id="konf_password" name="konf_password">
                                                    <i style="margin-left: -24px !important;" class="bi bi-eye-slash my-auto" id="icKonfPassword"></i>
                                                </div>
                                            </div><br>
                                        </div>

                                        <div class="form-group d-grid gap-2">
                                            <button name="submit" class="btn btn-primary btn-lg btn-block"><span class="fs-5">Submit</span></button>
                                        </div>
                                    </form>
                                <?php endforeach; ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

<script>
    const icPassword = document.querySelector("#icPassword");
    const icKonfPassword = document.querySelector("#icKonfPassword");
    const password = document.querySelector("#password");
    const konf_password = document.querySelector("#konf_password");

    icPassword.addEventListener("click", function() {
        // toggle the type attribute
        const type = password.getAttribute("type") === "password" ? "text" : "password";
        password.setAttribute("type", type);

        // toggle the icon
        this.classList.toggle("bi-eye");
    });

    icKonfPassword.addEventListener("click", function() {
        // toggle the type attribute
        const type = konf_password.getAttribute("type") === "password" ? "text" : "password";
        konf_password.setAttribute("type", type);

        // toggle the icon
        this.classList.toggle("bi-eye");
    });

    function setup() {
        document.getElementById('ijazah_button').addEventListener('click', openDialogIjazah);

        function openDialogIjazah() {
            document.getElementById('ijazah_file').click();
        }
        document.getElementById('ijazah_file').addEventListener('change', changeInputIjazah);

        function changeInputIjazah() {
            var input = document.getElementById("ijazah_file");
            var file = input.value.split("\\");
            var fileName = file[file.length - 1];

            document.getElementById('ijazah').value = fileName;
        }

        document.getElementById('foto_button').addEventListener('click', openDialogFoto);

        function openDialogFoto() {
            document.getElementById('foto_file').click();
        }
        document.getElementById('foto_file').addEventListener('change', changeInputFoto);

        function changeInputFoto() {
            var input = document.getElementById("foto_file");
            var file = input.value.split("\\");
            var fileName = file[file.length - 1];

            document.getElementById('foto').value = fileName;
        }
    }

    function showKeterangan(select) {
        field_keterangan = document.getElementById('field_keterangan');
        label_keterangan = document.getElementById('label_keterangan');
        note_keterangan = document.getElementById('note_keterangan');

        if (select.options[select.selectedIndex].value == "Belum Bekerja") {
            field_keterangan.style.display = 'none';
            note_keterangan.style.display = 'none';
        } else if (select.options[select.selectedIndex].value == "Sudah Bekerja") {
            field_keterangan.style.display = 'block';
            note_keterangan.style.display = 'block';
            label_keterangan.innerHTML = 'Posisi dan Tempat Bekerja';
        } else if (select.options[select.selectedIndex].value == "Wirausaha") {
            field_keterangan.style.display = 'block';
            note_keterangan.style.display = 'none';
            label_keterangan.innerHTML = 'Alamat Usaha';
        } else if (select.options[select.selectedIndex].value == "Melanjutkan Studi") {
            field_keterangan.style.display = 'block';
            note_keterangan.style.display = 'none';
            label_keterangan.innerHTML = 'Nama Kampus';
        }
    }
</script>

<?php
$this->load->view('templates/footer');
?>