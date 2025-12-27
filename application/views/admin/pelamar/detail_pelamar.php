<?php
$this->load->view('templates/header');
$this->load->view('templates/toolbar_admin', ['menu', $menu]);
?>

<main class="px-3 mb-3" style="background-color: #f8f8f8;">
    <div class="container mb-5">
        <div class="row">

            <?php foreach ($pelamar as $row) : ?>
                <div class="col-md-3">

                    <div class="card mb-4" style="border-radius: 1rem;">
                        <div class="card-body text-center">

                            <img src="<?= base_url(); ?>assets/img/upload/pelamar/<?= $row->folder; ?>/<?= $row->foto; ?>" style="border-radius: 50%; height: 150px; width: 150px; margin-bottom: auto;">
                            <div onclick="javasript: return confirm('Anda yakin ingin menghapus data ini?')"><?= anchor('admin/pelamar/hapus/' . $row->id_pelamar, '<div class="btn btn-danger m-4 w-50">Hapus</div>') ?></div>

                        </div>
                    </div>

                </div>

                <div class="col-md-9">
                    <div class="card pb-1" style="border-radius: 1rem;">
                        <div class="card-body p-4">
                            <?= $this->session->flashdata('message_profil') ?>
                            <div class="nama mb-4">
                                <h5><b>Nama Alumni</b></h5>
                                <p><?= $row->nama; ?></p>
                            </div>

                            <div class="alamat mb-4">
                                <h5><b>Alamat</b></h5>
                                <p><?= $row->alamat; ?></p>
                            </div>

                            <div class="email mb-4">
                                <h5><b>Email</b></h5>
                                <p><?= $row->email; ?></p>
                            </div>

                            <div class="notelp mb-4">
                                <h5><b>Nomer Telpon</b></h5>
                                <p><?= $row->notelp; ?></p>
                            </div>

                            <div class="thn_lulus mb-4">
                                <h5><b>Tahun Lulus</b></h5>
                                <p><?= $row->thn_lulus; ?></p>
                            </div>

                            <div class="pekerjaan mb-4">
                                <h5><b>Pekerjaan saat ini</b></h5>
                                <p><?= $row->pekerjaan; ?></p>
                            </div>

                            <div class="ijazah mb-4">
                                <?php if ($row->ijazah != 'default.png') : ?>
                                    <a href="<?= base_url() ?>assets/img/upload/pelamar/<?= $row->folder; ?>/<?= $row->ijazah; ?>" target="_blank" class="btn-outline-info btn">
                                        Ijazah
                                    </a>
                                <?php endif; ?>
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