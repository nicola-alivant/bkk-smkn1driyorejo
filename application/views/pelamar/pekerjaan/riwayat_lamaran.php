<?php
$this->load->view('templates/header');
$this->load->view('templates/toolbar_pelamar');
?>

<main class="px-3 mb-3" style="background-color: #f8f8f8;">
    <div class="container">
        <div class="row">

            <div class="col-12 mb-5 mx-auto my-auto">
                <div class="card" style="border-radius: 1rem;">
                    <div class="card-body">

                        <div class="row">
                            <div class="col-12 pb-2">
                                <h5 class="mt-auto mb-1 ms-1">Jumlah Melamar : <?= count($pekerjaan); ?></h5>

                                <div class="row">
                                    <?php
                                    if ($pekerjaan == null) { ?>
                                        <div class="col-sm-12 text-center mt-4">
                                            <p>Tidak ada data</p>
                                        </div>
                                        <?php } else {
                                        foreach ($pekerjaan as $row) :
                                            if ($row->proposal != null) { ?>
                                                <div class="col-sm-6 mt-4">
                                                    <a href="<?= base_url('pelamar/pekerjaan/detail/' . $row->id_pekerjaan) ?>" style="text-decoration: none; color: #000000;">
                                                        <div class="card">
                                                            <div class="card-body my-0">
                                                                <div class="row">
                                                                    <div class="col-md-4 my-auto text-center">
                                                                        <img class="mb-4" src="<?= base_url() ?>assets/img/upload/perekrut/<?= $row->logo; ?>" style="border-radius: 50%; height: 150px; width: 150px; margin-bottom: auto;">
                                                                    </div>
                                                                    <div class="col-md-8 my-auto mx-auto">
                                                                        <h5 class="card-title"><?= $row->nama_pekerjaan; ?></h5>
                                                                        <p class="card-text">Jurusan : <?= $row->kategori; ?></p>
                                                                        <p class="card-text"><?= $row->gaji; ?></p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                    <?php
                                            }
                                        endforeach;
                                    } ?>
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