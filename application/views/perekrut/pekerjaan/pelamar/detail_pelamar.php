<?php
$this->load->view('templates/header');
$this->load->view('templates/toolbar_perekrut');
?>

<main class="px-3 mb-3" style="background-color: #f8f8f8;">
    <div class="container mb-5">
        <div class="row">

            <?= $this->session->flashdata('message') ?>

            <?php foreach ($pekerjaan as $row) : ?>
                <div class="col-md-3">

                    <div class="card mb-4" style="border-radius: 1rem;">
                        <div class="card-body text-center">
                        
                            <img class="mb-3" src="<?= base_url(); ?>assets/img/upload/pelamar/<?= $row->folder; ?>/<?= $row->foto; ?>" style="border-radius: 50%; height: 150px; width: 150px; margin-bottom: auto;">

                            <div class="row mx-1 my-1">
                                <div class="col-md-6 mb-3">
                                    <a href="<?= base_url() ?>assets/img/upload/pelamar/<?= $row->folder; ?>/<?= $row->cv ?>" target="_blank" class="btn btn-primary w-100">CV</a>
                                </div>

                                <div class="col-md-6">
                                    <?php if ($row->ijazah != 'default.png') : ?>
                                        <a href="<?= base_url() ?>assets/img/upload/pelamar/<?= $row->folder; ?>/<?= $row->ijazah ?>" target="_blank" class="btn btn-outline-primary w-100">Ijazah</a>
                                    <?php endif; ?>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                <div class="col-md-9">
                    <div class="card pb-1" style="border-radius: 1rem;">
                        <div class="card-body p-4">
                            <?= $this->session->flashdata('message_profil') ?>
                            <div class="nama mb-4">
                                <h5><b>Nama</b></h5>
                                <p><?= $row->nama; ?></p>
                            </div>

                            <div class="email mb-4">
                                <h5><b>Email</b></h5>
                                <p><?= $row->email; ?></p>
                            </div>

                            <div class="alamat mb-4">
                                <h5><b>Alamat</b></h5>
                                <p><?= $row->alamat; ?></p>
                            </div>

                            <div class="notelp mb-4">
                                <h5><b>Nomer Telpon</b></h5>
                                <p><?= $row->notelp; ?></p>
                            </div>

                            <div class="jurusan mb-4">
                                <h5><b>Jurusan</b></h5>
                                <p><?= $row->jurusan; ?></p>
                            </div>

                            <div class="thn_lulus mb-4">
                                <h5><b>Tahun Lulus</b></h5>
                                <p><?= $row->thn_lulus; ?></p>
                            </div>

                            <div class="pekerjaan mb-4">
                                <h5><b>Pekerjaan saat ini</b></h5>
                                <p><?= $row->pekerjaan; ?></p>
                            </div>

                            <div class="proposal mb-4">
                                <h5><b>Proposal</b></h5>
                                <p><?= $row->proposal; ?></p>
                            </div>

                            <div class="tgl_melamar mb-4">
                                <h5><b>Melamar Pada</b></h5>
                                <p><?= date("jS F Y", strtotime($row->tgl_melamar)); ?></p>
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