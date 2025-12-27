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
                                        <div class="col-md-3 my-auto text-center">
                                            <img class="mr-5 mb-4" src="<?= base_url() ?>assets/img/upload/perekrut/<?= $row->logo; ?>" style="border-radius: 50%; height: 150px; width: 150px;">
                                        </div>
                                        <div class="col-md-9">
                                            <h5><?= $row->nama_pekerjaan; ?></h5>
                                            <p>Kategori : <?= $row->kategori; ?></p>
                                            <p><?= $row->gaji; ?></p>
                                            <p>Penempatan : <?= $row->penempatan; ?></p>
                                            <p>Tanggal post : <?= $row->tgl_unggah; ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="card mb-4" style="border-radius: 1rem;">
                        <div class="card-body">
                            <div class="p-2">
                                <h5 class="text-center mb-4">Silahkan masukan proposal semenarik mungkin</h5>
                                <form action="<?= base_url('pelamar/pekerjaan/lamar_proses/' . $row->id_pekerjaan) ?>" method="POST" enctype="multipart/form-data">

                                    <?= $this->session->flashdata('message_lamar') ?>

                                    <div class="form-group col-md-12 mb-4">
                                        <textarea class="form-control" placeholder="Proposal" name="proposal" required><?= $input_data[0]; ?></textarea>
                                    </div>

                                    <div class="form-group col-md-12 d-flex mb-4">
                                        <input class="form-control" type="text" placeholder="CV" id="cv" name="cv" disabled>
                                        <input id="cv_file" type="file" name="cv_file" hidden />
                                        <input class="btn btn-secondary btn-sm" style="margin-left: -24px;" id='cv_button' type='button' value='Upload' />
                                    </div>

                                    <div class="form-group d-grid gap-2 mt-4">
                                        <button name="submit" class="btn btn-success btn-lg btn-block mt-0">Kirim</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>
</main>

<script>
    function setup() {
        document.getElementById('cv_button').addEventListener('click', openDialog);

        function openDialog() {
            document.getElementById('cv_file').click();
        }
        document.getElementById('cv_file').addEventListener('change', changeInput);

        function changeInput() {
            var input = document.getElementById("cv_file");
            var file = input.value.split("\\");
            var fileName = file[file.length - 1];

            document.getElementById('cv').value = fileName;
        }
    }
</script>

<?php
$this->load->view('templates/footer');
?>