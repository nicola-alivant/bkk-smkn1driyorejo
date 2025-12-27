<?php
$this->load->view('templates/header');
$this->load->view('templates/toolbar_pelamar');
?>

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
                                        <div class="col-md-2 my-auto text-center">
                                            <img class="mr-5 mb-4" src="<?= base_url() ?>assets/img/upload/perekrut/<?= $row->logo; ?>" style="border-radius: 50%; height: 150px; width: 150px;">
                                        </div>
                                        <div class="col-md-7">
                                            <h5><?= $row->nama_pekerjaan; ?></h5>
                                            <p>Kategori : <?= $row->kategori; ?></p>
                                            <p><?= $row->gaji; ?></p>
                                            <p>Penempatan : <?= $row->penempatan; ?></p>
                                            <p>Tanggal post : <?= date("jS F Y", strtotime($row->tgl_unggah)); ?></p>
                                        </div>
                                        <div class="col-md-3 text-center">
                                            <div class="row">
                                                <?php
                                                if ($lamar == null) { ?>
                                                    <div class="col-md-6 mt-3">
                                                        <a href="<?= base_url('pelamar/pekerjaan/lamar/' . $row->id_pekerjaan); ?>" class="btn btn-primary w-100">Lamar</a>
                                                    </div>
                                                    <div class="col-md-6 mt-3">
                                                        <a href="<?= base_url('pelamar/pekerjaan/lapor/' . $row->id_pekerjaan); ?>" class="btn btn-danger w-100">Laporkan</a>
                                                    </div>
                                                <?php } else if ($jumlah == 0) { ?>
                                                    <div class="col-md-6 mt-3">
                                                        <a href="<?= base_url('pelamar/pekerjaan/lamar/' . $row->id_pekerjaan); ?>" class="btn btn-primary w-100">Lamar</a>
                                                    </div>
                                                    <div class="col-md-6 mt-3">
                                                        <a href="<?= base_url('pelamar/pekerjaan/lapor/' . $row->id_pekerjaan); ?>" class="btn btn-danger w-100">Laporkan</a>
                                                    </div>
                                                    <?php } else {
                                                    if ($lamar->id_pekerjaan == $row->id_pekerjaan && $lamar->cv !== null) { ?>
                                                        <div class="col-md-12 mt-3">
                                                            <button class="btn btn-success w-100" disabled>Sudah Melamar</button>
                                                        </div>
                                                    <?php } else if ($lamar->id_pekerjaan == $row->id_pekerjaan && $lamar->cv === null) { ?>
                                                        <div class="col-md-12 mt-3">
                                                            <button class="btn btn-danger w-100" disabled>Sudah Dilaporkan</button>
                                                        </div>
                                                    <?php } ?>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <?php
                    if ($lamar != null && $lamar->id_pekerjaan == $row->id_pekerjaan && $lamar->cv != null) { ?>
                        <div class="card mb-4" style="border-radius: 1rem;">
                            <div class="card-body">
                                <div class="p-2">
                                    <h5><b>Proposal</b></h5>
                                    <p><?= $lamar->proposal; ?></p>
                                    <a class="btn btn-outline-info mt-3" href="<?= base_url() ?>assets/img/upload/pelamar/<?= $lamar->folder ?>/<?= $lamar->cv ?>" target="_blank">
                                        Download CV
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php } ?>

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