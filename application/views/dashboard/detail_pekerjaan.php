<?php
$this->load->view('templates/header');
?>

<body class="d-flex h-100" style="background-color: #F8F8F8;" onload="setup()">

    <div class="d-flex w-100 h-100 mx-auto flex-column">
        <header class="mb-4 ps-3 pe-3 pt-2 pb-2">
            <nav class="navbar nav-masthead navbar-expand-lg navbar-light" style="background-color: #f8f8f8;width: 100%;">
                <div class="container-fluid">
                    <a class="navbar-brand" href="<?= base_url() ?>">BKK SMKN 1 Driyorejo</a>
                </div>
            </nav>
        </header>

        <main class="px-3 mb-3" style="background-color: #f8f8f8;">
            <div class="container">
                <div class="row">

                    <div class="col-12 mb-5 mx-auto my-auto">
                        <?= $this->session->flashdata('message_pekerjaan') ?>

                        <?php foreach ($pekerjaan as $row) : ?>

                            <div class="card mb-4" style="border-radius: 1rem;">

                                <div class="card-body">
                                    <div class="row">

                                        <div class="col-12 pb-1">
                                            <div class="row p-2">
                                                <div class="col-md-3 my-auto text-center">
                                                    <img class="mr-5 mb-4" src="<?= base_url() ?>assets/img/upload/perekrut/<?= $row->logo; ?>" style="border-radius: 50%; height: 150px; width: 150px;">
                                                </div>
                                                <div class="col-md-9">
                                                    <h5><?= $row->nama_pekerjaan; ?></h5>
                                                    <p>Kategori : <?= $row->kategori; ?></p>
                                                    <p><?= $row->gaji; ?></p>
                                                    <p>Penempatan : <?= $row->penempatan; ?></p>
                                                    <p>Tanggal post : <?= date("jS F Y", strtotime($row->tgl_unggah)); ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="card mb-4" style="border-radius: 1rem;">
                                <div class="card-body">
                                    <div class="p-2">
                                        <div class="deskripsi">
                                            <h5><b>Deskripsi</b></h5>
                                            <p><?= $row->deskripsi; ?></p>
                                        </div>

                                        <div class="kualifikasi mt-5">
                                            <h5><b>Kualifikasi</b></h5>
                                            <p><?= $row->kualifikasi; ?></p>
                                        </div>

                                        <div class="benefit mt-5">
                                            <h5><b>Benefit</b></h5>
                                            <p><?= $row->keuntungan; ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card" style="border-radius: 1rem;">
                                <div class="card-body">
                                    <div class="p-2">
                                        <h3>Tentang Perusahaan</h3>
                                        <div class="nama mt-4">
                                            <h5><b>Nama Perusahaan</b></h5>
                                            <p><?= $row->perusahaan; ?></p>
                                        </div>

                                        <div class="email mt-5">
                                            <h5><b>Email Perusahaan</b></h5>
                                            <p><?= $row->email; ?></p>
                                        </div>

                                        <div class="bidang mt-5">
                                            <h5><b>Bidang Perusahaan</b></h5>
                                            <p><?= $row->bidang; ?></p>
                                        </div>

                                        <div class="deskripsi mt-5">
                                            <h5><b>Deskripsi Perusahaan</b></h5>
                                            <p><?= $row->deskripsi_perusahaan; ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>

                    </div>
                </div>
        </main>

        <?php
        $this->load->view('templates/footer');
        ?>