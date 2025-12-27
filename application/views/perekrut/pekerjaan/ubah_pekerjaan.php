<?php
$this->load->view('templates/header');
$this->load->view('templates/toolbar_perekrut');
?>

<main class="px-3 mb-3" style="background-color: #f8f8f8;">
    <div class="container">
        <div class="row">

            <div class="col-12 col-md-10 col-lg-8 col-xl-7 mb-5 mx-auto my-auto">
                <div class="card" style="border-radius: 1rem;">
                    <div class="card-body">

                        <div class="row">
                            <div class="col-12">
                                <h3 class="mb-3 text-center">Ubah Pekerjaan</h3>

                                <?php foreach ($pekerjaan as $row) : ?>
                                    <form action="<?= base_url('perekrut/pekerjaan/ubah_proses') ?>" method="POST">
                                        <div class="row">
                                            <input class="form-control" type="text" name="id_pekerjaan" value="<?= $row->id_pekerjaan ?>" hidden>

                                            <div class="form-group col-md-6 mb-4">
                                                <label for="pekerjaan">Nama Pekerjaan</label>
                                                <input class="form-control" type="text" id="pekerjaan" name="nama_pekerjaan" value="<?= $row->nama_pekerjaan ?>" required>
                                            </div><br>

                                            <div class="form-group col-md-6 mb-4 ">
                                                <label for="jurusan">Jurusan</label>
                                                <select name="spesialis" id="jurusan" class="form-control" required>
                                                    <option <?php if ($row->kategori == "Umum") echo "selected"; ?>>Umum</option>
                                                    <option <?php if ($row->kategori == "Teknik Instalasi Tenaga Listrik") echo "selected"; ?>>Teknik Instalasi Tenaga Listrik</option>
                                                    <option <?php if ($row->kategori == "Teknik Elektronika Industri") echo "selected"; ?>>Teknik Elektronika Industri</option>
                                                    <option <?php if ($row->kategori == "Teknik Pemesinan") echo "selected"; ?>>Teknik Pemesinan</option>
                                                    <option <?php if ($row->kategori == "Analisis Pengujian Laboratorium") echo "selected"; ?>>Analisis Pengujian Laboratorium</option>
                                                    <option <?php if ($row->kategori == "Multimedia / DKV") echo "selected"; ?>>Multimedia / DKV</option>
                                                </select>
                                            </div><br>

                                            <div class="form-group col-md-6 mb-4">
                                                <label for="penempatan">Penempatan</label>
                                                <input class="form-control" type="text" id="penempatan" name="penempatan" value="<?= $row->penempatan ?>" required>
                                            </div><br>

                                            <div class="form-group col-md-6 mb-4">
                                                <label for="gaji">Gaji Yang Ditawarkan</label>
                                                <select name="gaji" id="gaji" class="form-control">
                                                    <option <?php if ($row->gaji == "< 2 Juta") echo "selected"; ?>>< 2 Juta</option>
                                                    <option <?php if ($row->gaji == "2 Juta - 4 Juta") echo "selected"; ?>>2 Juta - 4 Juta</option>
                                                    <option <?php if ($row->gaji == "4 Juta - 6 Juta") echo "selected"; ?>>4 Juta - 6 Juta</option>
                                                    <option <?php if ($row->gaji == "> 6 Juta") echo "selected"; ?>>> 6 Juta</option>
                                                </select>
                                            </div><br>

                                            <div class="form-group col-md-12 mb-4">
                                                <label for="deskripsi">Deskripsi</label>
                                                <textarea class="form-control" type="text" id="deskripsi" name="deskripsi" required><?= $row->deskripsi ?></textarea>
                                            </div><br>

                                            <div class="form-group col-md-12 mb-4">
                                                <label for="kualifikasi">Kualifikasi</label>
                                                <textarea class="form-control" type="text" id="kualifikasi" name="kualifikasi" required><?= $row->kualifikasi ?></textarea>
                                            </div><br>

                                            <div class="form-group col-md-12 mb-4">
                                                <label for="benefit">Benefit</label>
                                                <textarea class="form-control" type="text" id="benefit" name="benefit" required><?= $row->keuntungan ?></textarea>
                                            </div><br>
                                        </div>

                                        <div class="form-group d-grid gap-2">
                                            <button name="submit" class="btn btn-primary btn-lg btn-block"><span class="fs-5">Submit</span></button>
                                        </div><br>
                                    </form>
                                <?php endforeach; ?>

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