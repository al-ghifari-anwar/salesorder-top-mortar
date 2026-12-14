<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendingan Kiriman</title>
</head>

<body>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
        }

        .border {
            border: 1px solid black;
            border-collapse: collapse;
        }

        .border-r {
            border-right: 1px solid black;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            padding: 5px;
        }

        table {
            width: 100%;
        }

        .column {
            float: left;
            width: 50%;
        }

        /* Clear floats after the columns */
        .row:after {
            content: "";
            display: table;
            clear: both;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .text-left {
            text-align: left;
        }

        .text-up {
            vertical-align: top;
        }

        .text-bot {
            vertical-align: bottom;
        }

        .page {
            height: 50%;
        }

        .text-green {
            color: green;
        }

        .bg-green {
            background-color: greenyellow;
        }
    </style>
    <h3 class="text-center"><?= $this->session->userdata('full_name') ?></h3>
    <h3 class="text-center"><?= date('d F Y') . ' - ' . date('H:i:s') ?></h3>
    <h1 class="text-center">Pendingan Kiriman</h1>
    <table class="border">
        <tr class="border">
            <th style="border-bottom: 1px solid black;" class="border">No.</th>
            <th style="border-bottom: 1px solid black;" class="border">Produk</th>
            <?php foreach ($citys as $city): ?>
                <?php if (!str_contains($city['nama_city'], 'MMI') && !str_contains($city['nama_city'], 'DISSINDO') && !str_contains($city['nama_city'], 'X') && !str_contains($city['nama_city'], 'TRIAL')): ?>
                    <?php
                    $produkCity = $this->MDetailSuratJalan->getNotClosingItemsByDatePerItem(date('Y-m-d'), $city['id_city'], $produk['nama_produk']);
                    ?>
                    <?php if ($produkCity && $produkCity['qty_produk'] > 0): ?>
                        <th style="border-bottom: 1px solid black;" class="border"><?= $city['nama_city'] ?></th>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endforeach; ?>
            <th style="border-bottom: 1px solid black;" class="border">Total</th>
        </tr>
        <?php
        $no = 1;
        foreach ($produks as $produk): ?>
            <tr class="border">
                <td class="text-center border"><?= $no++; ?></td>
                <td class="border"><?= $produk['nama_produk'] ?></td>
                <?php foreach ($citys as $city): ?>
                    <?php if (!str_contains($city['nama_city'], 'MMI') && !str_contains($city['nama_city'], 'DISSINDO') && !str_contains($city['nama_city'], 'X') && !str_contains($city['nama_city'], 'TRIAL')): ?>
                        <?php
                        $produkCity = $this->MDetailSuratJalan->getNotClosingItemsByDatePerItem(date('Y-m-d'), $city['id_city'], $produk['nama_produk']);

                        // if ($city['nama_city'] === 'Jogjakarta 2') {
                        //     echo json_encode($produkCity);
                        //     die;
                        // }
                        $textColor = '';
                        if ($produkCity) {
                            if ($produkCity['qty_produk'] > 0) {
                                $textColor = 'bg-green';
                            }
                        }
                        ?>
                        <?php if ($produkCity && $produkCity['qty_produk'] > 0): ?>
                            <td class="text-center border <?= $textColor ?>"><?= $produkCity ? $produkCity['qty_produk'] : 0 ?></td>
                        <?php endif; ?>
                    <?php endif; ?>
                <?php endforeach; ?>
                <td class="border"><?= $produk['qty_produk'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>