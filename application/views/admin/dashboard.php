<?php
$this->load->view('templates/header');
$this->load->view('templates/toolbar_admin', ['menu', $menu]);
?>

<main class="px-3 my-3" style="background-color: #f8f8f8;">
    <div class="container">
        <div class="row">

            <div class="col-10 mb-5 mx-auto">
                <div class="card" style="border-radius: 1rem;">
                    <div class="card-body">

                        <div class="row">
                            <div class="col-12 pb-3">

                                <div class="row">

                                    <div class="col-sm-6 mt-4">
                                        <div class="card">
                                            <div class="card-body my-0">
                                                <h5 class="card-title">Jumlah Admin</h5>
                                                <p class="card-text float-end"><?= $admin; ?></p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 mt-4">
                                        <div class="card">
                                            <div class="card-body my-0">
                                                <h5 class="card-title">Jumlah Mitra Kerja</h5>
                                                <p class="card-text float-end"><?= $perusahaan; ?></p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 mt-4">
                                        <div class="card">
                                            <div class="card-body my-0">
                                                <h5 class="card-title">Jumlah Pekerjaan</h5>
                                                <p class="card-text float-end"><?= $pekerjaan; ?></p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 mt-4">
                                        <div class="card">
                                            <div class="card-body my-0">
                                                <h5 class="card-title">Jumlah Alumni</h5>
                                                <p class="card-text float-end"><?= $pelamar; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

<?php
$this->load->view('templates/footer');
?>