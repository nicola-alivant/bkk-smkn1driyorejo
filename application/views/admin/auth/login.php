<?php
$this->load->view('templates/header');
$this->load->view('templates/toolbar_login');
?>

<main class="my-auto px-4" style="background-color: #f8f8f8;">
    <div class="container">
        <div class="row">

            <div class="col-12 col-md-8 col-lg-6 col-xl-5 mb-5 mx-auto">
                <div class="card" style="border-radius: 1rem;">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">

                                <h3 class="mb-3 text-center">Login Admin</h3>
                                <?= $this->session->flashdata('message_login') ?>
                                <form action="<?= base_url('admin/login/auth') ?>" method="post">
                                    <div class="form-group col-md-12">
                                        <label for="username">Username</label>
                                        <input class="form-control" type="text" id="username" name="username" value="<?= $input_data[0]; ?>" required>
                                    </div><br>

                                    <div class="form-group col-md-12">
                                        <label for="password">Password</label>
                                        <div class="d-flex">
                                            <input class="form-control" type="password" id="password" id="password" name="password" value="<?= $input_data[1]; ?>" required>
                                            <i class="bi bi-eye-slash my-auto " style="margin-left: -24px !important;" id="icPassword"></i>
                                        </div>
                                    </div><br>

                                    <div class="form-group d-grid gap-2">
                                        <button name="submit" class="btn btn-primary btn-lg btn-block"><span class="fs-5">Login</span></button>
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

<script>
    const icPassword = document.querySelector("#icPassword");
    const password = document.querySelector("#password");

    icPassword.addEventListener("click", function() {
        // toggle the type attribute
        const type = password.getAttribute("type") === "password" ? "text" : "password";
        password.setAttribute("type", type);

        // toggle the icon
        this.classList.toggle("bi-eye");
    });
</script>

<?php
$this->load->view('templates/footer');
?>