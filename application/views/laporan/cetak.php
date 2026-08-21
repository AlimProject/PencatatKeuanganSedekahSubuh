<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Celengan Sedekah Shubuh</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11pt;
            color: #000;
            margin: 20px;
            background-color: #fff;
        }

        .header-kop {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .header-kop h2 {
            margin: 0 0 5px 0;
            font-size: 15pt;
            letter-spacing: 0.5px;
        }

        .header-kop h3 {
            margin: 0 0 5px 0;
            font-size: 13pt;
            font-weight: normal;
        }

        .header-kop p {
            margin: 0;
            font-size: 9.5pt;
            color: #444;
        }

        .table-excel {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .table-excel th, .table-excel td {
            border: 1px solid #333;
            padding: 5px 8px;
            font-size: 9.5pt;
            vertical-align: middle;
        }

        .table-excel thead th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
        }

        .month-cell {
            background-color: #c6e0b4 !important;
            font-weight: bold;
            text-align: center;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .income-row {
            background-color: #e2efda !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .grandtotal-row {
            background-color: #c6e0b4 !important;
            font-weight: bold;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .text-end {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .signature-section {
            margin-top: 35px;
            width: 100%;
            display: flex;
            justify-content: space-between;
        }

        .signature-box {
            width: 45%;
            text-align: center;
            font-size: 10pt;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                margin: 10mm 15mm;
            }
        }
    </style>
</head>
<body>

    <div class="no-print" style="margin-bottom: 20px; padding: 10px; background: #e8f5e9; border: 1px solid #c8e6c9; border-radius: 6px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <strong>Mode Cetak Laporan</strong> - Anda dapat langsung mencetak atau menyimpannya sebagai PDF.
        </div>
        <div>
            <button onclick="window.print()" style="padding: 6px 16px; background: #2e7d32; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">
                🖨️ Cetak Sekarang
            </button>
            <button onclick="window.close()" style="padding: 6px 14px; background: #757575; color: #fff; border: none; border-radius: 4px; cursor: pointer;">
                Tutup
            </button>
        </div>
    </div>

    <div class="header-kop">
        <h2><?= strtoupper($pengaturan->nama_aplikasi) ?></h2>
        <h3><?= $pengaturan->nama_masjid ?></h3>
        <p><?= $pengaturan->alamat ?></p>
        <?php if (!empty($bulan_periode)): ?>
            <p style="margin-top: 5px; font-weight: bold;">Periode: <?= $bulan_periode ?></p>
        <?php endif; ?>
    </div>

    <table class="table-excel">
        <thead>
            <tr>
                <th style="width: 15%;">BULAN</th>
                <th style="width: 43%;">KETERANGAN</th>
                <th style="width: 14%;">PEMASUKAN</th>
                <th style="width: 14%;">PENGELUARAN</th>
                <th style="width: 14%;">SALDO</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($bulan_periode)): ?>
                <tr>
                    <td class="text-center">-</td>
                    <td><em><?= $pengaturan->keterangan_saldo_awal ? $pengaturan->keterangan_saldo_awal : 'SALDO AWAL KAS' ?></em></td>
                    <td class="text-end">-</td>
                    <td class="text-end">-</td>
                    <td class="text-end"><strong><?= format_rupiah($laporan['saldo_awal']) ?></strong></td>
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
                                <td rowspan="<?= $rowCount ?>" class="month-cell">
                                    <?= strtoupper($periode_nama) ?>
                                </td>
                                <?php $firstRow = false; ?>
                            <?php endif; ?>

                            <td><?= $item->keterangan ?></td>
                            <td class="text-end"><?= ($item->pemasukan > 0) ? format_rupiah($item->pemasukan) : '' ?></td>
                            <td class="text-end"><?= ($item->pengeluaran > 0) ? format_rupiah($item->pengeluaran) : '' ?></td>
                            <td class="text-end"><strong><?= format_rupiah($item->saldo_berjalan) ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endforeach; ?>

                <tr class="grandtotal-row">
                    <td colspan="2" class="text-center">TOTAL KESELURUHAN & SALDO AKHIR</td>
                    <td class="text-end"><?= format_rupiah($laporan['grand_pemasukan']) ?></td>
                    <td class="text-end"><?= format_rupiah($laporan['grand_pengeluaran']) ?></td>
                    <td class="text-end"><strong><?= format_rupiah($laporan['grand_saldo_akhir']) ?></strong></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <table style="width: 100%; border: none; margin-top: 30px;">
        <tr>
            <td style="width: 50%; text-align: center; border: none;">
                Mengetahui,<br>
                <strong>Ketua DKM / Majelis Ta'lim</strong>
                <br><br><br><br>
                ( .................................................. )
            </td>
            <td style="width: 50%; text-align: center; border: none;">
                Dicatat Oleh,<br>
                <strong>Bendahara Kas Sedekah Subuh</strong>
                <br><br><br><br>
                ( .................................................. )
            </td>
        </tr>
    </table>

</body>
</html>
