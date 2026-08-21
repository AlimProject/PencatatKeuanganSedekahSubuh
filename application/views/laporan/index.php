<!-- Filter & Action Bar -->
<div class="card card-custom p-3 p-md-4 mb-3 mb-md-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div style="min-width: 0;">
            <h5 class="fw-bold text-dark mb-0 fs-6 fs-md-5 text-truncate">
                <i class="fa-solid fa-file-excel text-success me-1"></i> Laporan Celengan Sedekah Shubuh
            </h5>
            <small class="text-muted d-block text-truncate" style="font-size: 0.72rem;">Buku kas ledger dengan saldo berjalan otomatis</small>
        </div>
        <div class="d-flex gap-1 gap-sm-2 flex-wrap w-100 w-sm-auto justify-content-between justify-content-sm-end">
            <a href="<?= base_url('laporan/cetak?' . http_build_query($_GET)) ?>" target="_blank" class="btn btn-outline-dark btn-sm px-2 px-md-3 rounded-pill fw-semibold shadow-sm flex-fill flex-sm-grow-0" style="font-size: 0.78rem;">
                <i class="fa-solid fa-print me-1"></i> Cetak / PDF
            </a>
            <a href="<?= base_url('laporan/export_excel?' . http_build_query($_GET)) ?>" class="btn btn-excel btn-sm px-2 px-md-3 rounded-pill fw-semibold shadow-sm flex-fill flex-sm-grow-0" style="font-size: 0.78rem;">
                <i class="fa-solid fa-file-excel me-1"></i> Unduh Excel
            </a>
            <button type="button" class="btn btn-success btn-sm px-2 px-md-3 rounded-pill fw-semibold shadow-sm flex-fill flex-sm-grow-0" data-bs-toggle="modal" data-bs-target="#modalTambahTransaksi" style="font-size: 0.78rem;">
                <i class="fa-solid fa-plus me-1"></i> + Input Kas
            </button>
        </div>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="<?= base_url('laporan') ?>" class="row g-2 pt-2 border-top">
        <div class="col-6 col-md-4">
            <label class="form-label small fw-semibold text-muted" style="font-size: 0.72rem;">Periode Bulan</label>
            <select name="bulan_periode" class="form-select form-select-sm">
                <option value="">Semua Bulan</option>
                <?php foreach ($periodes as $p): ?>
                    <option value="<?= $p->bulan_periode ?>" <?= ($bulan_periode == $p->bulan_periode) ? 'selected' : '' ?>>
                        <?= $p->bulan_periode ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-6 col-md-4">
            <label class="form-label small fw-semibold text-muted" style="font-size: 0.72rem;">Kategori Kas</label>
            <select name="id_kategori" class="form-select form-select-sm">
                <option value="">Semua Kategori</option>
                <?php foreach ($kategori_list as $kat): ?>
                    <option value="<?= $kat->id_kategori ?>" <?= ($id_kategori == $kat->id_kategori) ? 'selected' : '' ?>>
                        <?= $kat->nama_kategori ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-8 col-md-3">
            <label class="form-label small fw-semibold text-muted" style="font-size: 0.72rem;">Cari Keterangan</label>
            <input type="text" name="keyword" class="form-control form-control-sm" placeholder="Ketik kata kunci..." value="<?= htmlspecialchars($keyword ?? '') ?>">
        </div>

        <div class="col-4 col-md-1 d-flex align-items-end gap-1">
            <button type="submit" class="btn btn-sm btn-primary w-100 fw-semibold" title="Terapkan Filter" style="height: 31px;">
                <i class="fa-solid fa-filter"></i>
            </button>
            <a href="<?= base_url('laporan') ?>" class="btn btn-sm btn-outline-secondary d-flex align-items-center justify-content-center" title="Reset Filter" style="height: 31px; width: 36px;">
                <i class="fa-solid fa-rotate-left"></i>
            </a>
        </div>
    </form>
</div>

<!-- Mode Tampilan Switcher (Sangat Membantu di Layar HP) -->
<div class="d-flex justify-content-between align-items-center mb-2 px-1">
    <span class="small fw-bold text-secondary text-uppercase" style="font-size: 0.75rem;">
        <i class="fa-solid fa-sliders me-1 text-success"></i> Model Tampilan:
    </span>
    <ul class="nav nav-pills nav-fill bg-white p-1 rounded-pill border shadow-sm" id="pills-tab" role="tablist" style="font-size: 0.75rem;">
        <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-pill px-3 py-1 fw-bold" id="pills-excel-tab" data-bs-toggle="pill" data-bs-target="#pills-excel" type="button" role="tab" aria-selected="true">
                <i class="fa-solid fa-table me-1"></i> Lembar Excel
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill px-3 py-1 fw-bold" id="pills-card-tab" data-bs-toggle="pill" data-bs-target="#pills-card" type="button" role="tab" aria-selected="false">
                <i class="fa-solid fa-layer-group me-1"></i> Kartu Mobile
            </button>
        </li>
    </ul>
</div>

<!-- Tab Content Container -->
<div class="tab-content" id="pills-tabContent">
    
    <!-- ========================================== -->
    <!-- TAB 1: TAMPILAN LEMBAR EXCEL ASLI          -->
    <!-- ========================================== -->
    <div class="tab-pane fade show active" id="pills-excel" role="tabpanel" aria-labelledby="pills-excel-tab">
        <div class="card card-custom p-2 p-sm-3 p-md-4 mb-3 mb-md-4 shadow-sm border">
            <div class="text-center mb-3">
                <h5 class="fw-bold text-dark text-uppercase mb-1 fs-6 fs-md-5">
                    <?= $pengaturan->nama_aplikasi ?>
                </h5>
                <div class="text-muted fw-semibold small" style="font-size: 0.72rem;">
                    <?= $pengaturan->nama_masjid ?> | <?= $pengaturan->alamat ?>
                </div>
                <?php if (!empty($bulan_periode)): ?>
                    <div class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 mt-2 px-3 py-1" style="font-size: 0.72rem;">
                        Periode: <?= $bulan_periode ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Mobile Scroll Hint -->
            <div class="mobile-scroll-hint">
                <i class="fa-solid fa-arrows-left-right me-1"></i> Geser tabel ke kanan untuk melihat rincian Saldo
            </div>

            <!-- The Excel Style Table Container -->
            <div class="table-excel-wrapper">
                <table class="table-excel">
                    <thead>
                        <tr>
                            <th style="width: 15%;" class="text-uppercase">BULAN</th>
                            <th style="width: 43%;" class="text-uppercase">KETERANGAN</th>
                            <th style="width: 14%;" class="text-uppercase">PEMASUKAN</th>
                            <th style="width: 14%;" class="text-uppercase">PENGELUARAN</th>
                            <th style="width: 14%;" class="text-uppercase">SALDO</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Saldo Awal Row -->
                        <?php if (empty($bulan_periode) && empty($keyword) && empty($id_kategori)): ?>
                            <tr style="background-color: #f8fafc; font-style: italic;">
                                <td class="text-center fw-bold text-muted" style="border-right: 2px solid #333;">-</td>
                                <td class="fw-semibold text-secondary">
                                    <i class="fa-solid fa-flag me-1 text-primary"></i> <?= $pengaturan->keterangan_saldo_awal ? $pengaturan->keterangan_saldo_awal : 'SALDO AWAL KAS' ?>
                                </td>
                                <td class="text-end">-</td>
                                <td class="text-end">-</td>
                                <td class="text-end fw-bold text-dark"><?= format_rupiah($laporan['saldo_awal']) ?></td>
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

                                        <td class="text-dark fw-medium">
                                            <?= $item->keterangan ?>
                                        </td>

                                        <td class="text-end fw-semibold text-dark" style="white-space: nowrap;">
                                            <?= ($item->pemasukan > 0) ? format_rupiah($item->pemasukan) : '' ?>
                                        </td>

                                        <td class="text-end fw-semibold text-dark" style="white-space: nowrap;">
                                            <?= ($item->pengeluaran > 0) ? format_rupiah($item->pengeluaran) : '' ?>
                                        </td>

                                        <td class="text-end fw-bold text-dark" style="white-space: nowrap;">
                                            <?= format_rupiah($item->saldo_berjalan) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endforeach; ?>

                            <!-- Grand Total Baris Bawah -->
                            <tr class="grandtotal-row">
                                <td colspan="2" class="text-center text-uppercase fw-bold" style="letter-spacing: 0.03em; padding: 10px;">
                                    TOTAL KESELURUHAN & SALDO AKHIR
                                </td>
                                <td class="text-end fw-bold" style="padding: 10px; white-space: nowrap;">
                                    <?= format_rupiah($laporan['grand_pemasukan']) ?>
                                </td>
                                <td class="text-end fw-bold" style="padding: 10px; white-space: nowrap;">
                                    <?= format_rupiah($laporan['grand_pengeluaran']) ?>
                                </td>
                                <td class="text-end fw-extrabold text-success" style="font-size: 1rem; padding: 10px; white-space: nowrap;">
                                    <?= format_rupiah($laporan['grand_saldo_akhir']) ?>
                                </td>
                            </tr>

                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-inbox fs-2 mb-2 d-block opacity-50"></i>
                                    Tidak ada data transaksi pada periode yang dipilih.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- TAB 2: TAMPILAN KARTU BULANAN (MOBILE)     -->
    <!-- ========================================== -->
    <div class="tab-pane fade" id="pills-card" role="tabpanel" aria-labelledby="pills-card-tab">
        <?php if (!empty($laporan['groups'])): ?>
            <?php foreach ($laporan['groups'] as $periode_nama => $group): ?>
                <div class="card card-custom mb-3 border">
                    <!-- Month Header Banner -->
                    <div class="p-3 bg-success bg-opacity-10 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-success px-2 py-1 text-white fw-bold fs-6">
                                <?= strtoupper($periode_nama) ?>
                            </span>
                            <span class="small text-muted fw-semibold">(<?= count($group['items']) ?> Transaksi)</span>
                        </div>
                        <div class="text-end">
                            <span class="small text-muted d-block" style="font-size: 0.7rem;">Saldo Akhir Bulan:</span>
                            <span class="fw-extrabold text-success fs-6"><?= format_rupiah($group['saldo_akhir']) ?></span>
                        </div>
                    </div>

                    <!-- Items inside Month -->
                    <div class="p-2 p-sm-3">
                        <?php foreach ($group['items'] as $item): ?>
                            <div class="ledger-card-item">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                    <div style="min-width: 0;">
                                        <div class="fw-bold text-dark small text-truncate"><?= $item->keterangan ?></div>
                                        <div class="d-flex align-items-center gap-1 mt-1 flex-wrap">
                                            <span class="text-muted" style="font-size: 0.7rem;">
                                                <i class="fa-regular fa-calendar me-1"></i><?= tanggal_indonesia($item->tanggal) ?>
                                            </span>
                                            <?php if (!empty($item->nama_kategori)): ?>
                                                <span class="badge bg-<?= !empty($item->warna_badge) ? $item->warna_badge : 'secondary' ?> bg-opacity-10 text-<?= !empty($item->warna_badge) ? $item->warna_badge : 'secondary' ?> border border-<?= !empty($item->warna_badge) ? $item->warna_badge : 'secondary' ?> border-opacity-25" style="font-size: 0.65rem;">
                                                    <?= $item->nama_kategori ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="text-end" style="white-space: nowrap;">
                                        <div class="fw-bold fs-6 <?= ($item->jenis == 'pemasukan') ? 'text-success' : 'text-danger' ?>">
                                            <?= ($item->jenis == 'pemasukan') ? '+' : '-' ?> <?= format_rupiah($item->nominal) ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center text-muted" style="font-size: 0.72rem;">
                                    <span>Saldo Berjalan:</span>
                                    <span class="badge bg-light text-dark border fw-bold"><?= format_rupiah($item->saldo_berjalan) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Month Subtotal Footer -->
                    <div class="p-2 px-3 bg-light border-top d-flex justify-content-between align-items-center small" style="font-size: 0.75rem;">
                        <span class="text-success fw-bold"><i class="fa-solid fa-arrow-down me-1"></i> Masuk: <?= format_rupiah($group['total_pemasukan']) ?></span>
                        <span class="text-danger fw-bold"><i class="fa-solid fa-arrow-up me-1"></i> Keluar: <?= format_rupiah($group['total_pengeluaran']) ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="card card-custom p-4 text-center text-muted">
                <i class="fa-solid fa-inbox fs-2 mb-2 d-block opacity-50"></i>
                Tidak ada data transaksi.
            </div>
        <?php endif; ?>
    </div>

</div>

<!-- Summary Box Bawah (Responsive Columns) -->
<div class="row g-2 g-md-3 mt-1 mb-4">
    <div class="col-12 col-sm-4">
        <div class="card card-custom p-3 bg-light border h-100">
            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Total Pemasukan</small>
            <h5 class="fw-bold text-success mt-1 mb-0 fs-6 fs-md-5"><?= format_rupiah($laporan['grand_pemasukan']) ?></h5>
        </div>
    </div>
    <div class="col-12 col-sm-4">
        <div class="card card-custom p-3 bg-light border h-100">
            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Total Pengeluaran</small>
            <h5 class="fw-bold text-danger mt-1 mb-0 fs-6 fs-md-5"><?= format_rupiah($laporan['grand_pengeluaran']) ?></h5>
        </div>
    </div>
    <div class="col-12 col-sm-4">
        <div class="card card-custom p-3 bg-success bg-opacity-10 border border-success border-opacity-25 h-100">
            <small class="text-success text-uppercase fw-bold" style="font-size: 0.7rem;">Saldo Akhir Terkini</small>
            <h5 class="fw-bold text-success mt-1 mb-0 fs-6 fs-md-5"><?= format_rupiah($laporan['grand_saldo_akhir']) ?></h5>
        </div>
    </div>
</div>
