<?php
$this->load->view('templates/header');
$this->load->view('templates/toolbar_admin', ['menu', $menu]);
?>

<main class="px-3 my-3" style="background-color: #f8f8f8;">
    <div class="container">
        <div class="row">

            <div class="col-12 col-md-8 col-lg-6 col-xl-5 mb-5 mx-auto my-auto">
                <div class="card" style="border-radius: 1rem;">
                    <div class="card-body">

                        <div class="row">
                            <div class="col-12">
                                <?= $this->session->flashdata('message_admin') ?>

                                <h3 class="mb-3 text-center">Ubah Admin</h3>
                                <?php foreach ($admin as $adm) : ?>
                                    <form id="form" action="<?= base_url('admin/admin/ubah_proses') ?>" method="post">
                                        <div class="row">
                                            <input class="form-control" name="id_admin" type="hidden" value="<?= $adm->id_admin; ?>">

                                            <div class="form-group col-md-12 mb-4">                                                
                                                <input class="form-control" type="text" placeholder="Username" name="username" value="<?= $adm->username; ?>" required>
                                            </div><br>

                                            <div class="form-group col-md-12 mb-4">                                                
                                                <div class="d-flex">
                                                    <input class="form-control" type="password" placeholder="Password" id="password" name="password">
                                                    <i style="margin-left: -24px;" class="bi bi-eye-slash my-auto" id="icPassword"></i>
                                                </div>
                                            </div><br>

                                            <div class="form-group col-md-12 mb-4">                                                
                                                <div class="d-flex">
                                                    <input class="form-control" type="password" placeholder="Konfirmasi Password" id="konf_password" name="konf_password">
                                                    <i style="margin-left: -24px;" class="bi bi-eye-slash my-auto" id="icKonfPassword"></i>
                                                </div>
                                            </div><br>
                                        </div>

                                        <div class="form-group d-grid gap-2">
                                            <button name="submit" class="btn btn-success btn-lg btn-block"><span class="fs-5">Submit</span></button>
                                        </div><br>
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
</script>

<?php
$this->load->view('templates/footer');
?>