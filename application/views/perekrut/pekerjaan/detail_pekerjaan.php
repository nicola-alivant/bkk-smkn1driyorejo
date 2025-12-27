<?php
$this->load->view('templates/header');
$this->load->view('templates/toolbar_perekrut');
?>

<main class="px-3 mb-3" style="background-color: #f8f8f8;">
    <div class="container">
        <div class="row">

            <div class="col-12 mb-5 mx-auto my-auto">
                <?= $this->session->flashdata('message') ?>

                <?php foreach ($pekerjaan as $row) :
                    if ($row->status == 1) {
                        $status = 'Aktif';
                    } else {
                        $status = 'Diblokir';
                    }?>

                    <div class="card mb-4" style="border-radius: 1rem;">
                        <div class="card-body">

                            <div class="row">
                                <div class="col-12 pb-1">
                                    <div class="row p-2">
                                        <div class="col-md-9">
                                            <h5><?= $row->nama_pekerjaan; ?></h5>
                                            <p>Kategori : <?= $row->kategori; ?></p>
                                            <p><?= $row->gaji; ?></p>
                                            <p>Penempatan : <?= $row->penempatan; ?></p>
                                            <p>Status : <?= $status; ?></p>
                                            <p>Tanggal post : <?= date("jS F Y", strtotime($row->tgl_unggah)); ?></p>
                                        </div>
                                        <div class="col-md-3 text-center">
                                            <div class="row">
                                                <div class="col-md-6 mt-3">
                                                    <a class="btn btn-primary w-100" href="<?= base_url('perekrut/pekerjaan/ubah/' . $row->id_pekerjaan) ?>">Ubah</a>
                                                </div>
                                                <div class="col-md-6 mt-3">
                                                    <a class="btn btn-danger w-100" href="<?= base_url('perekrut/pekerjaan/hapus/' . $row->id_pekerjaan) ?>">Hapus</a>
                                                </div>
                                            </div>
                                            <div class="mt-3 text-center">
                                                <a class="btn btn-outline-info w-100" href="<?= base_url('perekrut/pekerjaan/pelamar/' . $row->id_pekerjaan) ?>">Lihat Pelamar</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="card mb-1" style="border-radius: 1rem;">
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
                <?php endforeach; ?>

            </div>

        </div>
    </div>
</main>

<?php
$this->load->view('templates/footer');
?>