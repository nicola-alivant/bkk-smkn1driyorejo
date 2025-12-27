<?php
$this->load->view('templates/header');
$this->load->view('templates/toolbar_perekrut');
?>

<main class="px-3 mb-3" style="background-color: #f8f8f8;">
    <div class="container">
        <div class="row">

            <div class="col-12 mb-5 mx-auto my-auto">
                <div class="card" style="border-radius: 1rem;">
                    <div class="card-body">

                        <div class="row">
                            <div class="col-12 pb-3">
                                <?= $this->session->flashdata('message') ?>
                                <div class="d-flex mt-0">
                                    <h5 class="mt-auto ms-1">Jumlah Pekerjaan : <?= count($pekerjaan); ?></h5>

                                    <a href="<?= base_url('perekrut/pekerjaan') ?>" class="btn btn-primary ms-auto">
                                        <span>Tambah Pekerjaan</span>
                                    </a>
                                </div><br>

                                <form action="<?= base_url('perekrut/dashboard') ?>" method="post">
                                    <div class="row pb-1">
                                        <div class="col-md-5">
                                            <div class="form-group d-flex">
                                                <input class="form-control" type="text" placeholder="Cari Pekerjaan" name="search" value="<?= $cari; ?>">
                                            </div><br>
                                        </div>

                                        <div class="col-md-5">
                                            <select name="opsi" id="opsi" class="form-control">
                                                <option <?php if ($opsi == 'Semua') echo 'selected'; ?> value="Semua">Semua Jurusan</option>
                                                <option <?php if ($opsi == 'Umum') echo 'selected'; ?>>Umum</option>
                                                <option <?php if ($opsi == 'Teknik Instalasi Tenaga Listrik') echo 'selected'; ?>>Teknik Instalasi Tenaga Listrik</option>
                                                <option <?php if ($opsi == 'Teknik Elektronika Industri') echo 'selected'; ?>>Teknik Elektronika Industri</option>
                                                <option <?php if ($opsi == 'Teknik Pemesinan') echo 'selected'; ?>>Teknik Pemesinan</option>
                                                <option <?php if ($opsi == 'Analisis Pengujian Laboratorium') echo 'selected'; ?>>Analisis Pengujian Laboratorium</option>
                                                <option <?php if ($opsi == 'Multimedia / DKV') echo 'selected'; ?>>Multimedia</option>
                                            </select><br>
                                        </div>

                                        <div class="col-md-2">
                                            <input type="submit" name="submit" class="btn btn-outline-info w-100 my-auto" value="Cari">
                                        </div>
                                    </div>
                                </form>

                                <div class="row">
                                    <?php
                                    if ($pekerjaan == null) { ?>
                                        <div class="col-sm-12 text-center mt-4">
                                            <p>Tidak ada data</p>
                                        </div>
                                        <?php } else {
                                        foreach ($pekerjaan as $row) : ?>
                                            <div class="col-sm-6 mt-4">
                                                <a href="<?= base_url('perekrut/pekerjaan/detail/' . $row->id_pekerjaan) ?>" style="text-decoration: none; color: #000000;">
                                                    <div class="card">
                                                        <div class="card-body my-0">
                                                            <h5 class="card-title"><?= $row->nama_pekerjaan; ?></h5>
                                                            <p class="card-text">Jurusan : <?= $row->kategori; ?></p>
                                                            <p class="card-text"><?= $row->gaji; ?></p>
                                                            <p class="card-text text-secondary" style="font-size: 14px;">Di Post <?= date("jS F Y", strtotime($row->tgl_unggah)); ?></p>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                    <?php
                                        endforeach;
                                    } ?>
                                </div>
                            </div>

                        </div>
                        <div class="row mb-3">
                            <div class="col-5"></div>

                            <div class="col-3">
                                <?= $pagination; ?>
                            </div>

                            <div class="col-4"></div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
</main>

<?php
$this->load->view('templates/footer');
?>