<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <?php if ($this->session->flashdata('success')) : ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Alert!</strong> <?= $this->session->flashdata('success') ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('failed')) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Alert!</strong> <?= $this->session->flashdata('failed') ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Pembayaran Transit</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Pembayaran</a></li>
                        <li class="breadcrumb-item active">Transit</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <a href="<?= base_url('all-payment') ?>" class="btn btn-primary float-right">
                                Lihat Semua Pembayaran
                            </a>
                            <a href="#" data-toggle="modal" data-target="#addModal" class="btn btn-outline-success float-right mr-3">
                                Tambah Transit Manual
                            </a>
                            <a href="#" data-toggle="modal" data-target="#csvModal" class="btn btn-outline-dark float-right mr-3">
                                Import CSV Mutasi
                            </a>
                        </div>
                        <div class="card-body">
                            <table id="table" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nominal</th>
                                        <th>Tanggal</th>
                                        <th>Remark</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    foreach ($payment as $data) : ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= number_format($data['amount_payment'], 0, '.', ',') ?></td>
                                            <td><?= date("d M Y", strtotime($data['date_payment'])) ?></td>
                                            <td><?= $data['remark_payment'] ?></td>
                                            <td>
                                                <a class="btn btn-primary" data-toggle="modal" data-target="#modal-edit<?= $data['id_payment'] ?>" title="Edit"><i class="fas fa-pen"></i></a>
                                                <a href="<?= base_url('remove-payment/') . $data['id_payment'] ?>" class="btn btn-danger" title="Abaikan"><i class="fas fa-remove-format"></i></a>
                                                <?php if (in_array($this->session->userdata('id_distributor'), [1, 7, 10, 13, 14, 15, 16, 17, 18, 19, 23])): ?>
                                                    <a href="<?= base_url('delete-payment/') . $data['id_payment'] ?>" class="btn btn-danger" title="Delete Permanen"><i class="fas fa-trash"></i> Permanently Delete</a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <div class="modal fade" id="modal-edit<?= $data['id_payment'] ?>">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h4 class="modal-title">Assign Invoice</h4>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form action="<?= base_url('update-payment/') . $data['id_payment'] ?>" method="POST">
                                                            <div class="form-group">
                                                                <label for="">Invoice</label>
                                                                <select class="form-control select2bs4" name="id_invoice" style="width: 100%;" id="select2bs4<?= $data['id_payment'] ?>">
                                                                    <option value="0">--- PLEASE SELECT INVOICE ---</option>
                                                                    <?php foreach ($invoice as $dataInv) : ?>
                                                                        <option value="<?= $dataInv['id_invoice'] ?>"><?= $dataInv['no_invoice'] . " - " . $dataInv['nama'] . " - " . $dataInv['nama_city'] . "-" . $dataInv['store_owner'] ?></option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="">Potongan</label>
                                                                <select class="form-control select2bs4" name="potongan" style="width: 100%;" id="select2bs4<?= $data['potongan'] ?>">
                                                                    <option value="0">--- PILIH JENIS POTONGAN ---</option>
                                                                    <option value="2000">COD + Transfer</option>
                                                                    <option value="1000">Bayar Sebelum 30 Hari</option>
                                                                </select>
                                                            </div>
                                                            <?php if ($this->session->userdata('level_user') == 'superadmin' || $this->session->userdata('level_user') == 'finance') : ?>
                                                                <div class="form-group">
                                                                    <label for="">Adjustment</label>
                                                                    <input type="number" name="adjustment" id="" class="form-control" value="0">
                                                                </div>
                                                            <?php endif; ?>
                                                            <button class="btn btn-primary float-right">Simpan</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
    <div class="p-3">
        <h5>Title</h5>
        <p>Sidebar content</p>
    </div>
</aside>
<!-- /.control-sidebar -->


<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tambah Data Pembayaran Transit</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('insert-transit') ?>" method="POST">
                    <div class="form-group">
                        <label for="">Nominal</label>
                        <input type="number" name="amount_payment" id="amount_payment" class="form-control" onkeyup="formatMoney(this)">
                    </div>
                    <div class="form-group">
                        <label for="">Tanggal</label>
                        <input type="date" name="date_payment" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="">Remark</label>
                        <textarea name="remark_payment" id="" cols="30" rows="3" class="form-control"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="">Sumber Rekening</label>
                        <select name="source" id="" class="form-select select2bs4">
                            <?php if ($this->session->userdata('id_distributor') == 9): ?>
                                <option value="<?= 'mojokerto' ?>"><?= 'Top Mortar Mojokerto' ?></option>
                            <?php endif; ?>
                            <option value="<?= $distributor['source_account'] ?>"><?= $distributor['nama_rekening'] ?></option>
                        </select>
                    </div>
                    <button class="btn btn-primary float-right">Simpan</button>
                </form>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="csvModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tambah Data Pembayaran Transit</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('payment/import') ?>" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="">File CSV Mutasi</label>
                        <input type="file" name="csv_mutasi" id="csv_mutasi" class="form-control-file" accept=".csv,text/csv">
                    </div>
                    <div class="form-group">
                        <label for="">BANK</label>
                        <select name="bank" id="" class="form-select select2bs4">
                            <option value="BCA">BCA</option>
                        </select>
                    </div>
                    <button class="btn btn-primary float-right">Simpan</button>
                </form>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<script>
    // $(document).ready(function() {
    //     $("#amount_payment").autoNumeric(
    //         'init', {
    //             aSep: ',',
    //             mDec: '0',
    //             vMax: '99999999999999999999999999'
    //         }
    //     );
    // });
</script>