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

                                <h3 class="mb-3 text-center">Login Mitra Kerja</h3>
                                <?= $this->session->flashdata('message_login') ?>
                                <form action="<?= base_url('perekrut/login/auth') ?>" method="post">
                                    <div class="form-group col-md-12">
                                        <input class="form-control" type="email" placeholder="Email" name="email" value="<?= $input_data[0]; ?>" required>
                                    </div><br>

                                    <div class="form-group col-md-12">
                                        <input class="form-control" type="password" id="password" placeholder="Password" name="password" value="<?= $input_data[1]; ?>" required>
                                    </div><br>

                                    <div class="form-group row">
                                        <div class="col d-flex gap-1">
                                            <input type="checkbox" onclick="showPassword()" id="check" class="my-auto">
                                            <label for="check">Tampilkan password</label>
                                        </div>

                                        <div class="col">
                                            <a class="float-end" href="<?= base_url('perekrut/lupa_pass') ?>">Lupa Password?</a>
                                        </div>
                                    </div><br>

                                    <div class="form-group d-grid gap-2">
                                        <button name="submit" class="btn btn-primary btn-lg btn-block"><span class="fs-5">Login</span></button>
                                    </div><br>

                                    <p style="text-align:center;">Belum punya akun? <a href="<?= base_url('perekrut/regis') ?>">Registrasi</a></p>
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
    function showPassword() {
        var pass = document.getElementById("password");
        if (pass.type === "password") {
            pass.type = "text";
        } else {
            pass.type = "password";
        }
    }
</script>

<?php
$this->load->view('templates/footer');
?>