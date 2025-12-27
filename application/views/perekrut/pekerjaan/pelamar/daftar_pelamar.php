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
                            <div class="col-12 pb-2">
                                <h5 class="mt-auto ms-1">Pelamar</h5>

                                <div class="row table-responsive-sm p-3">
                                    <table class="table align-items-center" id="tbl_pelamar">
                                        <thead>
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nomor</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nama</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tahun Lulus</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tanggal Melamar</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Detail</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php
                                            $no = 1;
                                            foreach ($pelamar as $row) : ?>

                                                <tr style="border-bottom: 1px solid lightgrey;">
                                                    <td><?= $no++; ?></td>
                                                    <td><?= $row->nama ?></td>
                                                    <td><?= $row->thn_lulus ?></td>
                                                    <td><?= date("jS F Y", strtotime($row->tgl_melamar)); ?></td>

                                                    <td><a href="<?= base_url('perekrut/pekerjaan/detail_pelamar/' . $row->id_pelamar . '/' . $row->id_pekerjaan) ?>" class="btn-info btn btn-m"><i class="bi bi-info-lg text-light"></i></a></td>
                                </div>
                                </td>
                                </tr>


                            <?php
                                            endforeach; ?>
                            </tbody>
                            </table>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
</main>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('#tbl_pelamar').DataTable();
    });
</script>

<?php
$this->load->view('templates/footer');
?>