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
                    <h1 class="m-0"><?= $title ?></h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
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
                            <form action="<?= base_url('tabelpenjualan') ?>" method="GET">
                                <div class="row">
                                    <div class="col-3">
                                        <label>Date range:</label>
                                        <div class="form-group ml-3">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">
                                                        <i class="far fa-calendar-alt"></i>
                                                    </span>
                                                </div>
                                                <input type="text" class="form-control float-right" id="reservation" name="daterange" value="<?= date('m/d/Y', strtotime($dateFrom)) . " - " .  date("m/d/Y", strtotime($dateTo)) ?>">
                                            </div>
                                            <!-- /.input group -->
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <label for="">Kota:</label>
                                        <select name="ct" id="select2bs41" class="form-control select2bs41">
                                            <option value="0">Semua</option>
                                            <?php foreach ($citys as $city) : ?>
                                                <option value="<?= $city['id_city'] ?>" <?= $ct == $city['id_city'] ? 'selected' : '' ?>><?= $city['nama_city'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label for="">&nbsp;</label>
                                        <button type="submit" class="btn btn-primary">Filter</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <?php
                        $totalPrice = 0;
                        foreach ($items as $item) {
                            if ($item['harga_produk'] > 1000) {
                                $totalPrice += $item['harga_produk'] * $item['qty_produk'];
                            }
                        }

                        $totalQty = "";
                        foreach ($itemTotals as $itemTotal) {
                            if ($itemTotal['nama_produk'] != 'BANNER') {
                                $totalQty .= $itemTotal['qty_produk'] . " " . $itemTotal['name_satuan'] . ", ";
                            }
                        }
                        ?>
                        <div class="card-body">
                            <table id="table" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Produk</th>
                                        <th>Jumlah</th>
                                        <th>Prosentase</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    foreach ($items as $item): ?>
                                        <?php if ($item['harga_produk'] > 1000): ?>
                                            <?php
                                            $prosentaseRp = ($item['qty_produk'] * $item['harga_produk']) / $totalPrice * 100;

                                            $itemSjs = $this->MDetailSuratJalan->getSoldItemsSjByDate($ct, $dateFrom, $dateTo, $item['id_produk']);
                                            ?>
                                            <tr>
                                                <td><?= $no++; ?></td>
                                                <td><?= $item['nama_produk'] ?></td>
                                                <td><?= $item['qty_produk'] . " " . $item['name_satuan'] ?></td>
                                                <td><?= number_format($prosentaseRp, 2, '.', ',') ?>%</td>
                                                <td>
                                                    <a href="#" class="btn btn-info" data-toggle="modal" data-target="#detail-modal<?= $item['id_produk'] ?>"><i class="fas fa-eye"></i></a>
                                                </td>
                                            </tr>
                                            <!-- Detail Modal -->
                                            <div class="modal fade" id="detail-modal<?= $item['id_produk'] ?>">
                                                <div class="modal-dialog modal-xl">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">Detail Penjualan Item <?= $item['nama_produk'] ?></h4>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <?php
                                                                $totalQtyModal = 0;
                                                                foreach ($itemSjs as $itemSj): ?>
                                                                    <?php
                                                                    $sj = $this->MSuratJalan->getById($itemSj['id_surat_jalan']);
                                                                    $qtyItem = $this->MDetailSuratJalan->getByIdProdukAndSj($item['id_produk'], $sj['id_surat_jalan']);
                                                                    $totalQtyModal += $qtyItem['qty_produk'];
                                                                    ?>
                                                                    <div class="col-lg-3 col-6">
                                                                        <div class="small-box bg-light">
                                                                            <div class="inner">
                                                                                <h5><?= $sj['no_surat_jalan'] ?></h5>
                                                                                <p><?= $sj['nama'] ?></p>
                                                                                <p><?= date('d F Y', strtotime($sj['dalivery_date'])) ?></p>
                                                                                <p>Total Qty: <?= $qtyItem['qty_produk'] ?></p>
                                                                            </div>
                                                                            <a href="<?= base_url('surat-jalan/') . $sj['id_surat_jalan'] ?>" class="small-box-footer" target="_blank">Buka SJ <i class="fas fa-arrow-circle-right"></i></a>
                                                                        </div>
                                                                    </div>
                                                                <?php endforeach; ?>
                                                                <div class="col-lg-12 col-12">
                                                                    <div class="small-box bg-light">
                                                                        <div class="inner">
                                                                            <p>Total Qty: <?= $totalQtyModal ?></p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="2">Total</th>
                                        <th><?= $totalQty ?></th>
                                        <th>100%</th>
                                        <th></th>
                                    </tr>
                                </tfoot>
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