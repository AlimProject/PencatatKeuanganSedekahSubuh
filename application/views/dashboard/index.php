<!-- Banner Ringkasan Kas (Responsive Grid) -->
<div class="row g-2 g-sm-3 mb-3 mb-md-4">
    <!-- Card Saldo Saat Ini -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-custom stat-card-gradient-1 text-white p-3 p-xl-4 h-100 position-relative overflow-hidden">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="text-white-50 fw-semibold small text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.05em;">Saldo Kas Saat Ini</span>
                    <h4 class="currency-value mt-1 mt-md-2 mb-0 text-white"><?= format_rupiah($ringkasan['saldo_sekarang']) ?></h4>
                </div>
                <div class="p-2 p-md-3 bg-white bg-opacity-25 rounded-circle text-white d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                    <i class="fa-solid fa-wallet fs-5"></i>
                </div>
            </div>
            <div class="mt-2 mt-md-3 pt-2 border-top border-white border-opacity-25 d-flex align-items-center justify-content-between text-white-50" style="font-size: 0.75rem;">
                <span><i class="fa-solid fa-clock-rotate-left me-1"></i> Saldo Awal:</span>
                <span class="text-white fw-bold"><?= format_rupiah($ringkasan['saldo_awal']) ?></span>
            </div>
        </div>
    </div>

    <!-- Card Total Pemasukan -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-custom stat-card-gradient-2 text-white p-3 p-xl-4 h-100 position-relative overflow-hidden">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="text-white-50 fw-semibold small text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.05em;">Total Pemasukan</span>
                    <h4 class="currency-value mt-1 mt-md-2 mb-0 text-white"><?= format_rupiah($ringkasan['total_pemasukan']) ?></h4>
                </div>
                <div class="p-2 p-md-3 bg-white bg-opacity-25 rounded-circle text-white d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                    <i class="fa-solid fa-arrow-down-long fs-5"></i>
                </div>
            </div>
            <div class="mt-2 mt-md-3 pt-2 border-top border-white border-opacity-25 d-flex align-items-center justify-content-between text-white-50" style="font-size: 0.75rem;">
                <span><i class="fa-solid fa-calendar-day me-1"></i> Bulan Ini:</span>
                <span class="text-white fw-bold"><?= format_rupiah($ringkasan['pemasukan_bulan_ini']) ?></span>
            </div>
        </div>
    </div>

    <!-- Card Total Pengeluaran -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-custom stat-card-gradient-3 text-white p-3 p-xl-4 h-100 position-relative overflow-hidden">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="text-white-50 fw-semibold small text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.05em;">Total Pengeluaran</span>
                    <h4 class="currency-value mt-1 mt-md-2 mb-0 text-white"><?= format_rupiah($ringkasan['total_pengeluaran']) ?></h4>
                </div>
                <div class="p-2 p-md-3 bg-white bg-opacity-25 rounded-circle text-white d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                    <i class="fa-solid fa-arrow-up-long fs-5"></i>
                </div>
            </div>
            <div class="mt-2 mt-md-3 pt-2 border-top border-white border-opacity-25 d-flex align-items-center justify-content-between text-white-50" style="font-size: 0.75rem;">
                <span><i class="fa-solid fa-calendar-day me-1"></i> Bulan Ini:</span>
                <span class="text-white fw-bold"><?= format_rupiah($ringkasan['pengeluaran_bulan_ini']) ?></span>
            </div>
        </div>
    </div>

    <!-- Card Total Transaksi -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-custom stat-card-gradient-4 text-white p-3 p-xl-4 h-100 position-relative overflow-hidden">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="text-white-50 fw-semibold small text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.05em;">Total Transaksi</span>
                    <h4 class="currency-value mt-1 mt-md-2 mb-0 text-white"><?= $ringkasan['total_transaksi'] ?> <small class="fs-6 fw-normal">Data</small></h4>
                </div>
                <div class="p-2 p-md-3 bg-white bg-opacity-25 rounded-circle text-white d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                    <i class="fa-solid fa-receipt fs-5"></i>
                </div>
            </div>
            <div class="mt-2 mt-md-3 pt-2 border-top border-white border-opacity-25 d-flex align-items-center justify-content-between text-white-50" style="font-size: 0.75rem;">
                <span><i class="fa-solid fa-shield-halved me-1"></i> Status:</span>
                <span class="badge bg-white text-dark fw-bold">Otomatis Terkalkulasi</span>
            </div>
        </div>
    </div>
</div>

<!-- Row Visualisasi Grafik & Kategori -->
<div class="row g-2 g-sm-3 mb-3 mb-md-4">
    <!-- Grafik Tren Bulanan -->
    <div class="col-12 col-lg-8">
        <div class="card card-custom p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold text-dark mb-0 fs-6">Grafik Pemasukan vs Pengeluaran</h6>
                    <small class="text-muted" style="font-size: 0.75rem;">Perbandingan arus kas per bulan</small>
                </div>
                <a href="<?= base_url('laporan') ?>" class="btn btn-sm btn-outline-success rounded-pill px-2 px-md-3" style="font-size: 0.75rem;">
                    Buku Kas <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div style="position: relative; height: 260px;">
                <canvas id="chartTrenBulanan"></canvas>
            </div>
        </div>
    </div>

    <!-- Alokasi Pengeluaran per Kategori -->
    <div class="col-12 col-lg-4">
        <div class="card card-custom p-3 p-md-4 h-100">
            <div class="mb-3">
                <h6 class="fw-bold text-dark mb-0 fs-6">Alokasi Kas Keluar</h6>
                <small class="text-muted" style="font-size: 0.75rem;">Berdasarkan kategori kegiatan</small>
            </div>
            
            <div class="d-flex flex-column gap-2 gap-md-3 overflow-auto" style="max-height: 260px;">
                <?php if (!empty($ringkasan['kategori_pengeluaran'])): ?>
                    <?php 
                    $maxNominal = 0;
                    foreach ($ringkasan['kategori_pengeluaran'] as $kat) {
                        if ($kat->total_nominal > $maxNominal) $maxNominal = $kat->total_nominal;
                    }
                    ?>
                    <?php foreach ($ringkasan['kategori_pengeluaran'] as $kat): ?>
                        <?php 
                        $percentage = $maxNominal > 0 ? round(($kat->total_nominal / $ringkasan['total_pengeluaran']) * 100, 1) : 0;
                        ?>
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small fw-semibold text-dark text-truncate" style="max-width: 160px;" title="<?= $kat->nama_kategori ? $kat->nama_kategori : 'Umum' ?>">
                                    <?= $kat->nama_kategori ? $kat->nama_kategori : 'Umum / Lainnya' ?>
                                </span>
                                <span class="small fw-bold text-danger"><?= format_rupiah($kat->total_nominal) ?></span>
                            </div>
                            <div class="progress" style="height: 5px;">
                                <div class="progress-bar bg-<?= !empty($kat->warna_badge) ? $kat->warna_badge : 'danger' ?>" role="progressbar" style="width: <?= $percentage ?>%;" aria-valuenow="<?= $percentage ?>" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="text-end text-muted" style="font-size: 0.68rem;"><?= $percentage ?>% dari total pengeluaran</div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center text-muted py-4">
                        <i class="fa-solid fa-inbox fs-3 mb-2 d-block opacity-50"></i>
                        Belum ada data pengeluaran.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Transaksi Terbaru Table / Responsive Container -->
<div class="card card-custom p-3 p-md-4 mb-3 mb-md-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h6 class="fw-bold text-dark mb-0 fs-6">10 Transaksi Terakhir</h6>
            <small class="text-muted" style="font-size: 0.75rem;">Aktivitas arus kas celengan terbaru</small>
        </div>
        <div class="d-flex gap-1 gap-md-2">
            <a href="<?= base_url('transaksi') ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-2 px-md-3" style="font-size: 0.75rem;">
                <i class="fa-solid fa-list me-1"></i> Semua
            </a>
            <a href="<?= base_url('laporan') ?>" class="btn btn-sm btn-success rounded-pill px-2 px-md-3" style="font-size: 0.75rem;">
                <i class="fa-solid fa-table me-1"></i> Excel
            </a>
        </div>
    </div>

    <!-- Scroll Hint on Small Screens -->
    <div class="mobile-scroll-hint">
        <i class="fa-solid fa-arrows-left-right me-1"></i> Geser tabel ke kanan untuk melihat rincian
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="min-width: 540px;">
            <thead class="table-light">
                <tr class="small text-muted text-uppercase" style="font-size: 0.75rem;">
                    <th class="ps-2">Tanggal</th>
                    <th>Periode</th>
                    <th>Keterangan</th>
                    <th>Kategori</th>
                    <th class="text-center">Jenis</th>
                    <th class="text-end pe-2">Nominal</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($recent_transaksi)): ?>
                    <?php foreach ($recent_transaksi as $rt): ?>
                        <tr>
                            <td class="ps-2 fw-medium text-secondary small" style="white-space: nowrap;">
                                <?= tanggal_indonesia($rt->tanggal) ?>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border" style="font-size: 0.72rem;"><?= $rt->bulan_periode ?></span>
                            </td>
                            <td class="fw-semibold text-dark small">
                                <?= $rt->keterangan ?>
                            </td>
                            <td>
                                <span class="badge bg-<?= !empty($rt->warna_badge) ? $rt->warna_badge : 'secondary' ?> bg-opacity-10 text-<?= !empty($rt->warna_badge) ? $rt->warna_badge : 'secondary' ?> border border-<?= !empty($rt->warna_badge) ? $rt->warna_badge : 'secondary' ?> border-opacity-25 badge-custom" style="font-size: 0.7rem;">
                                    <?= !empty($rt->nama_kategori) ? $rt->nama_kategori : 'Umum' ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <?php if ($rt->jenis == 'pemasukan'): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" style="font-size: 0.7rem;">
                                        <i class="fa-solid fa-arrow-down me-1"></i> Masuk
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1" style="font-size: 0.7rem;">
                                        <i class="fa-solid fa-arrow-up me-1"></i> Keluar
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-2 fw-bold small <?= ($rt->jenis == 'pemasukan') ? 'text-success' : 'text-danger' ?>" style="white-space: nowrap;">
                                <?= ($rt->jenis == 'pemasukan') ? '+' : '-' ?> <?= format_rupiah($rt->nominal) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada transaksi.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('chartTrenBulanan');
        if (ctx) {
            const chartData = <?= json_encode($chart) ?>;
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: chartData.labels,
                    datasets: [
                        {
                            label: 'Pemasukan (Rp)',
                            data: chartData.pemasukan,
                            backgroundColor: 'rgba(16, 185, 129, 0.85)',
                            borderColor: '#059669',
                            borderWidth: 1,
                            borderRadius: 4
                        },
                        {
                            label: 'Pengeluaran (Rp)',
                            data: chartData.pengeluaran,
                            backgroundColor: 'rgba(239, 68, 68, 0.85)',
                            borderColor: '#dc2626',
                            borderWidth: 1,
                            borderRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                boxWidth: 12,
                                font: {
                                    family: "'Plus Jakarta Sans', sans-serif",
                                    size: 11,
                                    weight: 600
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed.y !== null) {
                                        label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(context.parsed.y);
                                    }
                                    return label;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            ticks: {
                                font: {
                                    size: 10
                                }
                            }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                font: {
                                    size: 10
                                },
                                callback: function(value) {
                                    return 'Rp ' + (value / 1000000).toLocaleString('id-ID') + ' jt';
                                }
                            }
                        }
                    }
                }
            });
        }
    });
</script>
