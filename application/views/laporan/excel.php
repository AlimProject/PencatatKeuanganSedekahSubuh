<?php
// Template View untuk Export Excel (.xls)
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?= $pengaturan->nama_aplikasi ?></title>
    <style>
        .table-excel {
            border-collapse: collapse;
            width: 100%;
        }
        .table-excel th {
            background-color: #f2f2f2;
            border: 1px solid #000000;
            padding: 8px;
            font-weight: bold;
            text-align: center;
        }
        .table-excel td {
            border: 1px solid #000000;
            padding: 6px 8px;
            vertical-align: middle;
        }
        .month-cell {
            background-color: #c6e0b4 !important;
            font-weight: bold;
            text-align: center;
        }
        .income-row {
            background-color: #e2efda !important;
        }
        .grandtotal-row {
            background-color: #c6e0b4 !important;
            font-weight: bold;
        }
        .text-end {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .num-cell {
            text-align: right;
            mso-number-format: "\#\,\#\#0";
        }
    </style>
</head>
<body>
    <table style="margin-bottom: 15px;">
        <tr>
            <th colspan="5" style="font-size: 14pt; text-align: center; font-weight: bold;">
                <?= strtoupper($pengaturan->nama_aplikasi) ?>
            </th>
        </tr>
        <tr>
            <th colspan="5" style="font-size: 11pt; text-align: center;">
                <?= $pengaturan->nama_masjid ?> - <?= $pengaturan->alamat ?>
            </th>
        </tr>
    </table>

    <table class="table-excel">
        <thead>
            <tr>
                <th style="background-color: #f2f2f2;">BULAN</th>
                <th style="background-color: #f2f2f2;">KETERANGAN</th>
                <th style="background-color: #f2f2f2;">PEMASUKAN</th>
                <th style="background-color: #f2f2f2;">PENGELUARAN</th>
                <th style="background-color: #f2f2f2;">SALDO</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($bulan_periode)): ?>
                <tr>
                    <td class="text-center">-</td>
                    <td><?= $pengaturan->keterangan_saldo_awal ? $pengaturan->keterangan_saldo_awal : 'SALDO AWAL KAS' ?></td>
                    <td class="text-center">-</td>
                    <td class="text-center">-</td>
                    <td class="num-cell" style="font-weight: bold;"><?= $laporan['saldo_awal'] ?></td>
                </tr>
            <?php endif; ?>

            <?php if (!empty($laporan['groups'])): ?>
                <?php foreach ($laporan['groups'] as $periode_nama => $group): ?>
                    <?php 
                    $rowCount = count($group['items']);
                    $firstRow = true;
                    ?>
                    <?php foreach ($group['items'] as $item): ?>
                        <tr class="<?= ($item->jenis == 'pemasukan') ? 'income-row' : '' ?>">
                            <?php if ($firstRow): ?>
                                <td rowspan="<?= $rowCount ?>" class="month-cell" style="background-color: #c6e0b4;">
                                    <?= strtoupper($periode_nama) ?>
                                </td>
                                <?php $firstRow = false; ?>
                            <?php endif; ?>

                            <td><?= $item->keterangan ?></td>
                            <td class="num-cell"><?= ($item->pemasukan > 0) ? $item->pemasukan : '' ?></td>
                            <td class="num-cell"><?= ($item->pengeluaran > 0) ? $item->pengeluaran : '' ?></td>
                            <td class="num-cell" style="font-weight: bold;"><?= $item->saldo_berjalan ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endforeach; ?>

                <tr class="grandtotal-row" style="background-color: #c6e0b4; font-weight: bold;">
                    <td colspan="2" class="text-center">TOTAL KESELURUHAN & SALDO AKHIR</td>
                    <td class="num-cell"><?= $laporan['grand_pemasukan'] ?></td>
                    <td class="num-cell"><?= $laporan['grand_pengeluaran'] ?></td>
                    <td class="num-cell"><?= $laporan['grand_saldo_akhir'] ?></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
