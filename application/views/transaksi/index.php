<!-- Header Action & Filters -->
<div class="card card-custom p-3 p-md-4 mb-3 mb-md-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div style="min-width: 0;">
            <h5 class="fw-bold text-dark mb-0 fs-6 fs-md-5 text-truncate">Pencatatan Kas Masuk & Keluar</h5>
            <small class="text-muted d-block text-truncate" style="font-size: 0.72rem;">Kelola seluruh riwayat transaksi celengan</small>
        </div>
        <div class="d-flex gap-2 w-100 w-sm-auto justify-content-between justify-content-sm-end">
            <button type="button" class="btn btn-outline-success flex-fill flex-sm-grow-0 px-3 rounded-pill fw-semibold" style="font-size: 0.8rem;" onclick="bukaModalJenis('pemasukan')">
                <i class="fa-solid fa-plus-circle me-1"></i> + Pemasukan
            </button>
            <button type="button" class="btn btn-danger flex-fill flex-sm-grow-0 px-3 rounded-pill fw-semibold shadow-sm" style="font-size: 0.8rem;" onclick="bukaModalJenis('pengeluaran')">
                <i class="fa-solid fa-minus-circle me-1"></i> + Pengeluaran
            </button>
        </div>
    </div>

    <!-- Filter Form (Responsive Grid) -->
    <form method="GET" action="<?= base_url('transaksi') ?>" class="row g-2 pt-2 border-top">
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold text-muted" style="font-size: 0.72rem;">Periode Bulan</label>
            <select name="bulan_periode" class="form-select form-select-sm">
                <option value="">Semua Periode</option>
                <?php foreach ($periodes as $p): ?>
                    <option value="<?= $p->bulan_periode ?>" <?= (isset($filters['bulan_periode']) && $filters['bulan_periode'] == $p->bulan_periode) ? 'selected' : '' ?>>
                        <?= $p->bulan_periode ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold text-muted" style="font-size: 0.72rem;">Jenis Kas</label>
            <select name="jenis" class="form-select form-select-sm">
                <option value="">Semua Jenis</option>
                <option value="pemasukan" <?= (isset($filters['jenis']) && $filters['jenis'] == 'pemasukan') ? 'selected' : '' ?>>Pemasukan</option>
                <option value="pengeluaran" <?= (isset($filters['jenis']) && $filters['jenis'] == 'pengeluaran') ? 'selected' : '' ?>>Pengeluaran</option>
            </select>
        </div>

        <div class="col-12 col-md-3">
            <label class="form-label small fw-semibold text-muted" style="font-size: 0.72rem;">Kategori</label>
            <select name="id_kategori" class="form-select form-select-sm">
                <option value="">Semua Kategori</option>
                <?php foreach ($kategori_list as $kat): ?>
                    <option value="<?= $kat->id_kategori ?>" <?= (isset($filters['id_kategori']) && $filters['id_kategori'] == $kat->id_kategori) ? 'selected' : '' ?>>
                        <?= $kat->nama_kategori ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-8 col-md-3">
            <label class="form-label small fw-semibold text-muted" style="font-size: 0.72rem;">Cari Keterangan</label>
            <input type="text" name="keyword" class="form-control form-control-sm" placeholder="Ketik kata kunci..." value="<?= isset($filters['keyword']) ? htmlspecialchars($filters['keyword']) : '' ?>">
        </div>

        <div class="col-4 col-md-1 d-flex align-items-end gap-1">
            <button type="submit" class="btn btn-sm btn-primary w-100 fw-semibold" title="Terapkan Filter" style="height: 31px;">
                <i class="fa-solid fa-filter"></i>
            </button>
            <a href="<?= base_url('transaksi') ?>" class="btn btn-sm btn-outline-secondary d-flex align-items-center justify-content-center" title="Reset Filter" style="height: 31px; width: 36px;">
                <i class="fa-solid fa-rotate-left"></i>
            </a>
        </div>
    </form>
</div>

<!-- View Switcher Tabs -->
<div class="d-flex justify-content-between align-items-center mb-2 px-1">
    <span class="small fw-bold text-secondary text-uppercase" style="font-size: 0.75rem;">
        <i class="fa-solid fa-receipt me-1 text-success"></i> <?= count($transaksi) ?> Data Transaksi
    </span>
    <ul class="nav nav-pills nav-fill bg-white p-1 rounded-pill border shadow-sm" id="tx-tab" role="tablist" style="font-size: 0.75rem;">
        <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-pill px-3 py-1 fw-bold" id="tx-card-tab" data-bs-toggle="pill" data-bs-target="#tx-card-view" type="button" role="tab">
                <i class="fa-solid fa-grip me-1"></i> Kartu
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill px-3 py-1 fw-bold" id="tx-table-tab" data-bs-toggle="pill" data-bs-target="#tx-table-view" type="button" role="tab">
                <i class="fa-solid fa-table me-1"></i> Tabel
            </button>
        </li>
    </ul>
</div>

<!-- Tab Content for Transaksi -->
<div class="tab-content" id="txTabContent">

    <!-- ========================================== -->
    <!-- VIEW 1: DAFTAR KARTU (MOBILE OPTIMIZED)    -->
    <!-- ========================================== -->
    <div class="tab-pane fade show active" id="tx-card-view" role="tabpanel">
        <?php if (!empty($transaksi)): ?>
            <div class="row g-2 mb-4">
                <?php foreach ($transaksi as $tx): ?>
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="card card-custom p-3 h-100 border position-relative">
                            <!-- Top: Date, Period, Category -->
                            <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-1">
                                <div class="d-flex align-items-center gap-1">
                                    <span class="badge bg-light text-dark border" style="font-size: 0.7rem;">
                                        <i class="fa-regular fa-calendar me-1 text-muted"></i><?= tanggal_indonesia($tx->tanggal) ?>
                                    </span>
                                    <span class="badge bg-light text-muted border" style="font-size: 0.68rem;"><?= $tx->bulan_periode ?></span>
                                </div>
                                <div>
                                    <span class="badge bg-<?= !empty($tx->warna_badge) ? $tx->warna_badge : 'secondary' ?> bg-opacity-10 text-<?= !empty($tx->warna_badge) ? $tx->warna_badge : 'secondary' ?> border border-<?= !empty($tx->warna_badge) ? $tx->warna_badge : 'secondary' ?> border-opacity-25" style="font-size: 0.68rem;">
                                        <?= !empty($tx->nama_kategori) ? $tx->nama_kategori : 'Umum' ?>
                                    </span>
                                </div>
                            </div>

                            <!-- Middle: Description -->
                            <div class="fw-bold text-dark mb-2" style="font-size: 0.88rem;">
                                <?= $tx->keterangan ?>
                                <?php if (!empty($tx->catatan)): ?>
                                    <div class="text-muted fw-normal mt-1" style="font-size: 0.72rem;">
                                        <i class="fa-solid fa-circle-info me-1"></i><?= $tx->catatan ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Bottom: Amount & Actions -->
                            <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="small text-muted d-block" style="font-size: 0.68rem;">
                                        <?= ($tx->jenis == 'pemasukan') ? 'Kas Masuk' : 'Kas Keluar' ?>
                                    </span>
                                    <span class="fw-extrabold fs-6 <?= ($tx->jenis == 'pemasukan') ? 'text-success' : 'text-danger' ?>">
                                        <?= ($tx->jenis == 'pemasukan') ? '+' : '-' ?> <?= format_rupiah($tx->nominal) ?>
                                    </span>
                                </div>
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-primary px-2" onclick="editTransaksi(<?= $tx->id_transaksi ?>)" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger px-2" onclick="konfirmasiHapus(<?= $tx->id_transaksi ?>, '<?= htmlspecialchars(addslashes($tx->keterangan)) ?>')" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="card card-custom p-4 text-center text-muted mb-4">
                <i class="fa-solid fa-magnifying-glass fs-2 mb-2 d-block opacity-50"></i>
                Tidak ada transaksi ditemukan sesuai filter.
            </div>
        <?php endif; ?>
    </div>

    <!-- ========================================== -->
    <!-- VIEW 2: TABEL LENGKAP                      -->
    <!-- ========================================== -->
    <div class="tab-pane fade" id="tx-table-view" role="tabpanel">
        <div class="card card-custom p-2 p-md-3 mb-4">
            <div class="mobile-scroll-hint">
                <i class="fa-solid fa-arrows-left-right me-1"></i> Geser tabel untuk melihat aksi & rincian
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="min-width: 620px;">
                    <thead class="table-light">
                        <tr class="small text-muted text-uppercase" style="font-size: 0.72rem;">
                            <th style="width: 40px;" class="text-center">No</th>
                            <th>Tanggal</th>
                            <th>Periode</th>
                            <th>Keterangan</th>
                            <th>Kategori</th>
                            <th class="text-center">Jenis</th>
                            <th class="text-end">Nominal</th>
                            <th class="text-center" style="width: 80px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($transaksi)): ?>
                            <?php $no = 1; foreach ($transaksi as $tx): ?>
                                <tr>
                                    <td class="text-center text-muted small"><?= $no++ ?></td>
                                    <td class="fw-medium text-secondary small" style="white-space: nowrap;">
                                        <?= tanggal_indonesia($tx->tanggal) ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border" style="font-size: 0.7rem;"><?= $tx->bulan_periode ?></span>
                                    </td>
                                    <td class="fw-semibold text-dark small">
                                        <?= $tx->keterangan ?>
                                        <?php if (!empty($tx->catatan)): ?>
                                            <br><small class="text-muted fw-normal"><i class="fa-solid fa-circle-info me-1"></i><?= $tx->catatan ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= !empty($tx->warna_badge) ? $tx->warna_badge : 'secondary' ?> bg-opacity-10 text-<?= !empty($tx->warna_badge) ? $tx->warna_badge : 'secondary' ?> border border-<?= !empty($tx->warna_badge) ? $tx->warna_badge : 'secondary' ?> border-opacity-25 badge-custom" style="font-size: 0.68rem;">
                                            <?= !empty($tx->nama_kategori) ? $tx->nama_kategori : 'Umum' ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($tx->jenis == 'pemasukan'): ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" style="font-size: 0.68rem;">
                                                <i class="fa-solid fa-arrow-down me-1"></i> Masuk
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1" style="font-size: 0.68rem;">
                                                <i class="fa-solid fa-arrow-up me-1"></i> Keluar
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end fw-bold small <?= ($tx->jenis == 'pemasukan') ? 'text-success' : 'text-danger' ?>" style="white-space: nowrap;">
                                        <?= ($tx->jenis == 'pemasukan') ? '+' : '-' ?> <?= format_rupiah($tx->nominal) ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-primary" onclick="editTransaksi(<?= $tx->id_transaksi ?>)" title="Edit">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-danger" onclick="konfirmasiHapus(<?= $tx->id_transaksi ?>, '<?= htmlspecialchars(addslashes($tx->keterangan)) ?>')" title="Hapus">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- ========================================== -->
<!-- MODAL EDIT TRANSAKSI                      -->
<!-- ========================================== -->
<div class="modal fade" id="modalEditTransaksi" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <form id="formEditTransaksi" action="" method="POST" class="modal-content border-0 shadow-lg" style="border-radius: 1.25rem;">
            <div class="modal-header bg-primary text-white px-3 px-md-4 py-3" style="border-radius: 1.25rem 1.25rem 0 0;">
                <h6 class="modal-title fw-bold fs-5" id="modalEditLabel">
                    <i class="fa-solid fa-pen-to-square me-2"></i> Edit Transaksi
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-3 p-md-4">
                <!-- Jenis Transaksi -->
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small" style="font-size: 0.75rem;">JENIS TRANSAKSI <span class="text-danger">*</span></label>
                    <div class="d-flex gap-2">
                        <input type="radio" class="btn-check" name="jenis" id="edit_jenis_in" value="pemasukan" autocomplete="off" onchange="toggleKategoriEdit('pemasukan')">
                        <label class="btn btn-outline-success flex-fill fw-bold py-2 text-center" for="edit_jenis_in" style="font-size: 0.8rem;">
                            <i class="fa-solid fa-arrow-down-left me-1"></i> PEMASUKAN
                        </label>

                        <input type="radio" class="btn-check" name="jenis" id="edit_jenis_out" value="pengeluaran" autocomplete="off" onchange="toggleKategoriEdit('pengeluaran')">
                        <label class="btn btn-outline-danger flex-fill fw-bold py-2 text-center" for="edit_jenis_out" style="font-size: 0.8rem;">
                            <i class="fa-solid fa-arrow-up-right me-1"></i> PENGELUARAN
                        </label>
                    </div>
                </div>

                <!-- Tanggal Transaksi -->
                <div class="row g-2 mb-3">
                    <div class="col-12 col-sm-6">
                        <label class="form-label fw-semibold text-secondary small" style="font-size: 0.75rem;">TANGGAL <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="tanggal" id="edit_tanggal" required onchange="autoFillPeriodeEdit(this.value)">
                    </div>
                    <div class="col-12 col-sm-6">
                        <label class="form-label fw-semibold text-secondary small" style="font-size: 0.75rem;">PERIODE BULAN</label>
                        <input type="text" class="form-control bg-light" name="bulan_periode" id="edit_bulan_periode">
                    </div>
                </div>

                <!-- Kategori -->
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small" style="font-size: 0.75rem;">KATEGORI TRANSAKSI</label>
                    <select class="form-select" name="id_kategori" id="edit_id_kategori">
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($kategori_list as $kat): ?>
                            <option value="<?= $kat->id_kategori ?>" data-jenis="<?= $kat->jenis ?>">
                                [<?= strtoupper($kat->jenis) ?>] <?= $kat->nama_kategori ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Keterangan Transaksi -->
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small" style="font-size: 0.75rem;">KETERANGAN TRANSAKSI <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="keterangan" id="edit_keterangan" required style="text-transform: uppercase;">
                </div>

                <!-- Nominal Rupiah (inputmode numeric) -->
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small" style="font-size: 0.75rem;">JUMLAH NOMINAL (RP) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-primary text-white fw-bold">Rp</span>
                        <input type="text" class="form-control fs-5 fw-bold text-dark rupiah-input" name="nominal" id="edit_nominal" inputmode="numeric" required autocomplete="off">
                    </div>
                </div>

                <!-- Catatan Tambahan -->
                <div class="mb-0">
                    <label class="form-label fw-semibold text-secondary small" style="font-size: 0.75rem;">CATATAN TAMBAHAN (OPSIONAL)</label>
                    <textarea class="form-control" name="catatan" id="edit_catatan" rows="2"></textarea>
                </div>
            </div>

            <div class="modal-footer bg-light px-3 px-md-4 py-3" style="border-radius: 0 0 1.25rem 1.25rem;">
                <div class="d-flex w-100 gap-2">
                    <button type="button" class="btn btn-secondary flex-fill rounded-pill py-2" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary flex-fill rounded-pill fw-bold py-2 shadow-sm">
                        <i class="fa-solid fa-save me-1"></i> Simpan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function bukaModalJenis(jenis) {
        if (jenis === 'pemasukan') {
            document.getElementById('modal_jenis_in').checked = true;
        } else {
            document.getElementById('modal_jenis_out').checked = true;
        }
        toggleKategoriDropdown(jenis);
        const modal = new bootstrap.Modal(document.getElementById('modalTambahTransaksi'));
        modal.show();
    }

    function editTransaksi(id) {
        fetch('<?= base_url('transaksi/get_json/') ?>' + id)
            .then(res => res.json())
            .then(data => {
                document.getElementById('formEditTransaksi').action = '<?= base_url('transaksi/update/') ?>' + id;
                document.getElementById('edit_tanggal').value = data.tanggal;
                document.getElementById('edit_bulan_periode').value = data.bulan_periode;
                document.getElementById('edit_keterangan').value = data.keterangan;
                document.getElementById('edit_nominal').value = formatRupiah(parseInt(data.nominal).toString());
                document.getElementById('edit_catatan').value = data.catatan || '';

                if (data.jenis === 'pemasukan') {
                    document.getElementById('edit_jenis_in').checked = true;
                } else {
                    document.getElementById('edit_jenis_out').checked = true;
                }

                toggleKategoriEdit(data.jenis);
                document.getElementById('edit_id_kategori').value = data.id_kategori || '';

                const modalEdit = new bootstrap.Modal(document.getElementById('modalEditTransaksi'));
                modalEdit.show();
            });
    }

    function toggleKategoriEdit(selectedJenis) {
        const select = document.getElementById('edit_id_kategori');
        if (!select) return;
        const options = select.querySelectorAll('option');
        options.forEach(opt => {
            if (!opt.value) {
                opt.style.display = 'block';
                return;
            }
            const optJenis = opt.getAttribute('data-jenis');
            if (optJenis === selectedJenis) {
                opt.style.display = 'block';
            } else {
                opt.style.display = 'none';
            }
        });
    }

    function autoFillPeriodeEdit(dateStr) {
        if (!dateStr) return;
        const months = ['JANUARI', 'FEBRUARI', 'MARET', 'APRIL', 'MEI', 'JUNI', 'JULI', 'AGUSTUS', 'SEPTEMBER', 'OKTOBER', 'NOVEMBER', 'DESEMBER'];
        const d = new Date(dateStr);
        if (!isNaN(d.getTime())) {
            const m = months[d.getMonth()];
            const y = d.getFullYear().toString().substr(-2);
            document.getElementById('edit_bulan_periode').value = `${m} '${y}`;
        }
    }

    function konfirmasiHapus(id, ket) {
        Swal.fire({
            title: 'Hapus Transaksi?',
            text: `Yakin ingin menghapus: "${ket}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-4'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= base_url('transaksi/hapus/') ?>' + id;
            }
        });
    }
</script>
