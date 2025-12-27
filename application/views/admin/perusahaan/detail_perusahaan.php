<?php
$this->load->view('templates/header');
$this->load->view('templates/toolbar_admin', ['menu', $menu]);
?>

<main class="px-3 mb-3" style="background-color: #f8f8f8;">
    <div class="container mb-5">
        <div class="row">

            <?php foreach ($perusahaan as $row) : ?>
                <div class="col-md-3">

                    <div class="card mb-4" style="border-radius: 1rem;">
                        <div class="card-body text-center">

                            <img src="<?= base_url(); ?>assets/img/upload/perekrut/<?= $row->logo; ?>" style="border-radius: 50%; height: 150px; width: 150px; margin-bottom: auto;">
                            <div onclick="javasript: return confirm('Anda yakin ingin menghapus data ini?')"><?= anchor('admin/perusahaan/hapus/' . $row->id_perusahaan, '<div class="btn btn-danger m-4 w-50">Hapus</div>') ?></div>

                        </div>
                    </div>

                </div>

                <div class="col-md-9">
                    <div class="card pb-1" style="border-radius: 1rem;">
                        <div class="card-body p-4">
                            <?= $this->session->flashdata('message_profil') ?>
                            <div class="nama mb-4">
                                <h5><b>Nama Perusahaan</b></h5>
                                <p><?= $row->perusahaan; ?></p>
                            </div>

                            <div class="email mb-4">
                                <h5><b>Email Perusahaan</b></h5>
                                <p><?= $row->email; ?></p>
                            </div>

                            <div class="npwp mb-4">
                                <h5><b>NPWP Perusahaan</b></h5>
                                <p><?= $row->npwp; ?></p>
                            </div>

                            <div class="bidang mb-4">
                                <h5><b>Bidang</b></h5>
                                <p><?= $row->bidang; ?></p>
                            </div>

                            <div class="alamat mb-4">
                                <h5><b>Alamat</b></h5>
                                <p><?= $row->alamat; ?></p>
                            </div>

                            <div class="deskripsi mb-4">
                                <h5><b>Deskripsi Perusahaan</b></h5>
                                <p><?= $row->deskripsi; ?></p>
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