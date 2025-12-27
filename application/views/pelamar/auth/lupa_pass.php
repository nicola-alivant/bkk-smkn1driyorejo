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

            <div class="col-12 col-md-8 col-lg-6 col-xl-5 mb-5 mx-auto">
                <div class="card" style="border-radius: 1rem;">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">

                                <h3 class="mb-3 text-center">Lupa Password</h3>
                                <?= $this->session->flashdata('message_lupa') ?>

                                <form action="<?= base_url('pelamar/lupa_pass/lupa_pass') ?>" method="post">

                                    <div class="form-group">
                                        <label for="nik">NIK</label>
                                        <input class="form-control" type="number" id="nik" name="email" value="<?= $input_data[0]; ?>" required>
                                    </div><br>

                                    <div class="form-group">
                                        <label for="password">Password</label>
                                        <div class="d-flex">
                                            <input class="form-control" type="password" id="password" name="password" value="<?= $input_data[1]; ?>" required>
                                            <i class="bi bi-eye-slash my-auto " style="margin-left: -24px !important;" id="icPassword"></i>
                                        </div>
                                    </div><br>

                                    <div class="form-group">
                                        <label for="konf_password">Konfirmasi Password</label>
                                        <div class="d-flex">
                                            <input class="form-control" type="password" id="konf_password" name="konf_password" value="<?= $input_data[2]; ?>" required>
                                            <i class="bi bi-eye-slash my-auto " style="margin-left: -24px !important;" id="icKonfPassword"></i>
                                        </div>
                                    </div><br>

                                    <div class="form-group d-grid gap-2">
                                        <button name="submit" class="btn btn-primary btn-lg btn-block"><span class="fs-5">Submit</span></button>
                                    </div><br>

                                    <p style="text-align:center;">Sudah Mengingat Password Lama? <a href="<?= base_url('pelamar/login') ?>">Login</a></p>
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
</script>

<?php
$this->load->view('templates/footer');
?>