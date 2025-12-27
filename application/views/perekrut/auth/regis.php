<?php
$this->load->view('templates/header');
$this->load->view('templates/toolbar_login');
?>

<style>
    a {
        color: #0d6efd !important;
        text-decoration: none !important;
    }

    a:hover {
        color: #78aefe !important;
        text-decoration: none !important;
    }
</style>

<main class="my-auto px-4" style="background-color: #f8f8f8;">
    <div class="container">
        <div class="row">

            <div class="col-12 col-md-10 col-lg-8 col-xl-7 mb-5 mx-auto">
                <div class="card" style="border-radius: 1rem;">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">

                                <h3 class="mb-3 text-center">Registrasi Mitra Kerja</h3>
                                <?= $this->session->flashdata('message_regis') ?>
                                <form id="form" action="<?= base_url('perekrut/regis/regis') ?>" method="post" enctype="multipart/form-data">

                                    <div class="row">
                                        <div class="form-group col-md-6 mb-4">
                                            <label for="nama">Nama Perusahaan</label>
                                            <input class="form-control" type="text" id="nama" name="nama_perusahaan" value="<?= $input_data[0]; ?>" required>
                                        </div><br>

                                        <div class="form-group col-md-6 mb-4">
                                            <label for="alamat">Alamat Perusahaan</label>
                                            <input class="form-control" type="text" id="alamat" name="alamat" value="<?= $input_data[1]; ?>" required>
                                        </div><br>

                                        <div class="form-group col-md-6 mb-4">
                                            <label for="bidang">Bidang Perusahaan</label>
                                            <input class="form-control" type="text" name="bidang_perusahaan" value="<?= $input_data[2]; ?>" required>
                                        </div><br>

                                        <div class="form-group col-md-12 mb-4">
                                            <label for="email">Email</label>
                                            <input class="form-control" type="email" id="email" name="email" value="<?= $input_data[3]; ?>" required>
                                        </div><br>

                                        <div class="form-group col-md-12 mb-4">
                                            <label for="npwp">NPWP Perusahaan</label>
                                            <input class="form-control" type="number" id="npwp" name="npwp" min="0" value="<?= $input_data[4]; ?>" required>
                                        </div><br>

                                        <div class="form-group col-md-12 mb-4 d-flex">
                                            <input class="form-control" type="text" placeholder="Logo Perusahaan" id="logo" name="logo" disabled>
                                            <input id='logo_file' type='file' name='logo_file' hidden />
                                            <input class="btn btn-secondary btn-sm text-light float-md-end" id='buttonid' type='button' value='Upload' />
                                        </div><br>

                                        <div class="form-group col-md-12 mb-4">
                                            <label for="deskripsi">Deskripsi Perusahaan</label>
                                            <textarea class="form-control" type="text" id="deskripsi" name="deskripsi" rows="4" required><?= $input_data[5]; ?></textarea>
                                        </div><br>

                                        <div class="form-group col-md-6 mb-4">
                                            <label for="password">Password</label>
                                            <div class="d-flex">
                                                <input class="form-control" type="password" id="password" name="password" value="<?= $input_data[6]; ?>" required>
                                                <i class="bi bi-eye-slash m-auto " style="margin-left: -24px !important;" id="icPassword"></i>
                                            </div>
                                        </div><br>

                                        <div class="form-group col-md-6 mb-4">
                                            <label for="konf_password">Konfirmasi Password</label>
                                            <div class="d-flex">
                                                <input class="form-control" type="password" id="konf_password" name="konf_password" value="<?= $input_data[7]; ?>" required>
                                                <i class="bi bi-eye-slash m-auto " style="margin-left: -24px !important;" id="icKonfPassword"></i>
                                            </div>
                                        </div><br>
                                    </div>

                                    <div class="form-group d-grid gap-2">
                                        <button name="submit" class="btn btn-primary btn-lg btn-block"><span class="fs-5">Registrasi</span></button>
                                    </div><br>

                                    <p style="text-align:center;">Sudah punya akun? <a href="<?= base_url('perekrut/login') ?>" Login</a></p>
                                </form>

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
        document.getElementById('buttonid').addEventListener('click', openDialog);

        function openDialog() {
            document.getElementById('logo_file').click();
        }
        document.getElementById('logo_file').addEventListener('change', changeInput);

        function changeInput() {
            var input = document.getElementById("logo_file");
            var file = input.value.split("\\");
            var fileName = file[file.length - 1];

            document.getElementById('logo').value = fileName;
        }
    }
</script>

<?php
$this->load->view('templates/footer');
?>