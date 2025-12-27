<?php
$this->load->view('templates/header');
$this->load->view('templates/toolbar_perekrut');
?>

<main class="px-3 mb-3" style="background-color: #f8f8f8;">
    <div class="container mb-5">
        <div class="row">

            <?= $this->session->flashdata('message') ?>

            <?php foreach ($alumni as $row) : ?>
                <div class="col-md-3">

                    <div class="card mb-4" style="border-radius: 1rem;">
                        <div class="card-body text-center">

                            <img class="mb-3" src="<?= base_url(); ?>assets/img/upload/pelamar/<?= $row->folder; ?>/<?= $row->foto; ?>" style="border-radius: 50%; height: 150px; width: 150px; margin-bottom: auto;">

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

                            <?php if (!empty($row->keterangan_pekerjaan)) : ?>
                                <div class="keterangan mb-4">
                                    <?php if ($row->pekerjaan == 'Melanjutkan Studi') {
                                        echo '<h5><b>Keterangan</b></h5>';
                                    } else if ($row->pekerjaan == 'Wirausaha') { 
                                        echo '<h5><b>Alamat Usaha</b></h5>';
                                    } else if ($row->pekerjaan == 'Sudah Bekerja') { 
                                        echo '<h5><b>Posisi dan Tempat Bekerja</b></h5>';
                                    }
                                        ?>                                
                                <p><?= $row->keterangan_pekerjaan; ?></p>
                            </div>
                            <?php endif; ?>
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