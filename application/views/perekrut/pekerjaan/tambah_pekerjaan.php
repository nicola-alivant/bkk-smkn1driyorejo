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
                                <h3 class="mb-3 text-center">Tambah Pekerjaan</h3>
                                <form action="<?= base_url('perekrut/pekerjaan/tambah_proses') ?>" method="POST">
                                    <div class="row">
                                        <div class="form-group col-md-6 mb-4">
                                            <label for="pekerjaan">Nama Pekerjaan</label>
                                            <input class="form-control" type="text" id="pekerjaan" name="nama_pekerjaan" required>
                                        </div><br>

                                        <div class="form-group col-md-6 mb-4">
                                            <label for="jurusan">Jurusan</label>
                                            <select name="spesialis" id="jurusan" class="form-control" required>
                                                <option>Umum</option>
                                                <option>Teknik Instalasi Tenaga Listrik</option>
                                                <option>Teknik Elektronika Industri</option>
                                                <option>Teknik Pemesinan</option>
                                                <option>Analisis Pengujian Laboratorium</option>
                                                <option>Multimedia / DKV</option>
                                            </select>
                                        </div><br>

                                        <div class="form-group col-md-6 mb-4">
                                            <label for="penempatan">Penempatan</label>
                                            <input class="form-control" type="text" id="penempatan" name="penempatan" required>
                                        </div><br>

                                        <div class="form-group col-md-6 mb-4">
                                            <label for="gaji">Gaji Yang Ditawarkan</label>
                                            <select name="gaji" id="gaji" class="form-control">
                                                <option>< 2 Juta</option>
                                                <option>2 Juta - 4 Juta</option>
                                                <option>4 Juta - 6 Juta</option>
                                                <option>> 6 Juta</option>
                                            </select>
                                        </div><br>

                                        <div class="form-group col-md-12 mb-4">
                                            <label for="deskripsi">Deskripsi</label>
                                            <textarea class="form-control" type="text" id="deskripsi" name="deskripsi" rows="4" required></textarea>
                                        </div><br>

                                        <div class="form-group col-md-12 mb-4">
                                            <label for="kualifikasi">Kualifikasi</label>
                                            <textarea class="form-control" type="text" id="kualifikasi" name="kualifikasi" rows="4" required></textarea>
                                        </div><br>

                                        <div class="form-group col-md-12 mb-4">
                                            <label for="benefit">Benefit</label>
                                            <textarea class="form-control" type="text" id="benefit" name="benefit" rows="4" required></textarea>
                                        </div><br>
                                    </div>

                                    <div class="form-group d-grid gap-2">
                                        <button name="submit" class="btn btn-primary btn-lg btn-block"><span class="fs-5">Submit</span></button>
                                    </div><br>

                                </form>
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