<?php
$this->load->view('templates/header');
$this->load->view('templates/toolbar_admin', ['menu', $menu]);
?>

<main class="px-3 my-3" style="background-color: #f8f8f8;">
    <div class="container">
        <div class="row">

            <div class="col-12 mb-5">
                <div class="card" style="border-radius: 1rem;">
                    <div class="card-body">

                        <div class="row">
                            <?= $this->session->flashdata('message') ?>
                            <div class="col-12 p-3">

                                <a href="<?= base_url('admin/pelamar/tambah') ?>" class="btn btn-success mb-4">
                                    <span>Tambah Alumni</span>
                                </a>

                                <div class="row table-responsive-sm">
                                    <table class="table align-items-center" id="tbl_pelamar">
                                        <thead>
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nomor</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nama Alumni</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Pekerjaan Saat Ini</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tahun Lulus</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Action</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php
                                            $no = 1;
                                            foreach ($pelamar as $row) :
                                                if ($row->status == 1) {
                                                    $status = 'Aktif';
                                                    $warna = 'text-info';
                                                } else {
                                                    $status = 'Banned';
                                                    $warna = 'text-warning';
                                                } ?>

                                                <tr style="border-bottom: 1px solid lightgrey;">
                                                    <td><?= $no++; ?></td>
                                                    <td><?= $row->nama ?></td>
                                                    <td><?= $row->pekerjaan ?></td>
                                                    <td><?= $row->thn_lulus ?></td>

                                                    <td>
                                                        <div class="d-flex gap-2">
                                                            <a href="<?= base_url('admin/pelamar/detail/' . $row->id_pelamar) ?>" class="btn-info btn btn-m"><i class="bi bi-info-lg text-light"></i></a>
                                                            <?php if ($row->id_pelamar == $this->session->id_pelamar) : ?>
                                                                <div class="btn btn-danger btn-m opacity-5" disabled><i class="bi bi-trash"></i></div>

                                                    <td>
                                                        <div class='" <?= $warna; ?> " opacity-5' disabled><?= $status; ?></div>
                                                    </td>
                                                <?php else : ?>
                                                    <div onclick="javasript: return confirm('Anda yakin ingin menghapus data ini?')"><?= anchor('admin/pelamar/hapus/' . $row->id_pelamar, '<div class="btn btn-danger btn-m"><i class="bi bi-trash"></i></div>') ?></div>
                                                    <td><?= anchor('admin/pelamar/ubah_status/' . $row->id_pelamar, '<div class="' . $warna . '">' . $status . '</div>') ?></td>
                                                <?php endif; ?>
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
    </div>
</main>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.bootstrap5.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        var table = $('#tbl_pelamar').DataTable({
            lengthChange: false,
            buttons: [
                'excel'
            ]
        });

        table.buttons().container()
            .appendTo('#tbl_pelamar_wrapper .col-md-6:eq(0)');
    });
</script>

<?php
$this->load->view('templates/footer');
?>