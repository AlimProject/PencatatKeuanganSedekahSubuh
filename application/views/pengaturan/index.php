<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card card-custom p-3 p-md-5">
            <div class="d-flex align-items-center gap-3 mb-3 mb-md-4 pb-3 border-bottom">
                <div class="p-2 p-md-3 bg-success bg-opacity-10 text-success rounded-circle">
                    <i class="fa-solid fa-sliders fs-4"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-dark mb-0 fs-6 fs-md-5">Pengaturan Kas & Saldo Awal</h5>
                    <small class="text-muted" style="font-size: 0.75rem;">Konfigurasi informasi lembaga & saldo awal celengan</small>
                </div>
            </div>

            <form action="<?= base_url('pengaturan/update') ?>" method="POST">
                <div class="row g-3 mb-4">
                    <div class="col-12">
                        <label class="form-label fw-semibold text-secondary small" style="font-size: 0.75rem;">JUDUL LAPORAN (HEADER EXCEL) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nama_aplikasi" value="<?= htmlspecialchars($pengaturan->nama_aplikasi) ?>" required style="text-transform: uppercase;">
                        <small class="text-muted" style="font-size: 0.72rem;">Judul ini akan tercantum di bagian paling atas tabel Excel dan cetak PDF.</small>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label fw-semibold text-secondary small" style="font-size: 0.75rem;">NAMA MASJID / MAJELIS / DKM <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nama_masjid" value="<?= htmlspecialchars($pengaturan->nama_masjid) ?>" required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label fw-semibold text-secondary small" style="font-size: 0.75rem;">ALAMAT / KETERANGAN LOKASI</label>
                        <input type="text" class="form-control" name="alamat" value="<?= htmlspecialchars($pengaturan->alamat) ?>">
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label fw-semibold text-secondary small" style="font-size: 0.75rem;">NOMINAL SALDO AWAL (RP) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-success text-white fw-bold">Rp</span>
                            <input type="text" class="form-control fs-5 fw-bold text-dark rupiah-input" name="saldo_awal" value="<?= number_format($pengaturan->saldo_awal, 0, ',', '.') ?>" inputmode="numeric" required>
                        </div>
                        <small class="text-muted" style="font-size: 0.72rem;">Saldo kas sebelum periode transaksi pertama dimulai.</small>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label fw-semibold text-secondary small" style="font-size: 0.75rem;">KETERANGAN SALDO AWAL</label>
                        <input type="text" class="form-control" name="keterangan_saldo_awal" value="<?= htmlspecialchars($pengaturan->keterangan_saldo_awal ?? '') ?>" placeholder="Contoh: Saldo Awal Sebelum Januari 2026">
                    </div>
                </div>

                <div class="p-3 bg-light rounded-3 border mb-4">
                    <div class="d-flex align-items-center gap-2 text-primary fw-bold small mb-1" style="font-size: 0.78rem;">
                        <i class="fa-solid fa-circle-info"></i> Informasi Rumus Saldo Berjalan
                    </div>
                    <p class="small text-muted mb-0" style="font-size: 0.75rem;">
                        Sistem menghitung <strong>Saldo Akhir</strong> secara otomatis: <br>
                        <code>Saldo Berjalan = Saldo Awal + Total Pemasukan - Total Pengeluaran</code>.
                    </p>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success px-4 py-2 rounded-pill fw-bold shadow-sm w-100 w-sm-auto">
                        <i class="fa-solid fa-save me-1"></i> Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
