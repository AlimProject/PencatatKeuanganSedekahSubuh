<div class="row g-3 g-md-4">
    <!-- Form Tambah Kategori -->
    <div class="col-12 col-lg-4">
        <div class="card card-custom p-3 p-md-4">
            <h6 class="fw-bold text-dark mb-3 fs-6">
                <i class="fa-solid fa-plus-circle text-success me-1"></i> Tambah Kategori Baru
            </h6>

            <form action="<?= base_url('kategori/tambah') ?>" method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted" style="font-size: 0.75rem;">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="nama_kategori" placeholder="Contoh: Honor Pengajar" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted" style="font-size: 0.75rem;">Jenis Transaksi <span class="text-danger">*</span></label>
                    <select name="jenis" class="form-select" required>
                        <option value="pengeluaran">Pengeluaran (Kas Keluar)</option>
                        <option value="pemasukan">Pemasukan (Kas Masuk)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted" style="font-size: 0.75rem;">Warna Label / Badge</label>
                    <select name="warna_badge" class="form-select">
                        <option value="success">Hijau (Success)</option>
                        <option value="primary">Biru (Primary)</option>
                        <option value="warning">Kuning / Orange (Warning)</option>
                        <option value="danger">Merah (Danger)</option>
                        <option value="info">Biru Muda (Info)</option>
                        <option value="dark">Abu Gelap (Dark)</option>
                        <option value="secondary">Abu-abu (Secondary)</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success w-100 rounded-pill fw-bold py-2 shadow-sm" style="font-size: 0.85rem;">
                    <i class="fa-solid fa-save me-1"></i> Simpan Kategori
                </button>
            </form>
        </div>
    </div>

    <!-- Tabel Daftar Kategori -->
    <div class="col-12 col-lg-8">
        <div class="card card-custom p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-dark mb-0 fs-6">Daftar Kategori Kas</h6>
                <span class="badge bg-light text-dark border" style="font-size: 0.72rem;"><?= count($kategori) ?> Kategori</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="small text-muted text-uppercase" style="font-size: 0.75rem;">
                            <th style="width: 40px;" class="text-center">No</th>
                            <th>Nama Kategori</th>
                            <th class="text-center">Jenis</th>
                            <th class="text-center">Tampilan Badge</th>
                            <th class="text-center" style="width: 80px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($kategori)): ?>
                            <?php $no = 1; foreach ($kategori as $k): ?>
                                <tr>
                                    <td class="text-center text-muted small"><?= $no++ ?></td>
                                    <td class="fw-semibold text-dark small"><?= $k->nama_kategori ?></td>
                                    <td class="text-center">
                                        <?php if ($k->jenis == 'pemasukan'): ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" style="font-size: 0.7rem;">
                                                Pemasukan
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1" style="font-size: 0.7rem;">
                                                Pengeluaran
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-<?= !empty($k->warna_badge) ? $k->warna_badge : 'secondary' ?> badge-custom" style="font-size: 0.7rem;">
                                            <?= $k->nama_kategori ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-primary" onclick="editKategori(<?= $k->id_kategori ?>)" title="Edit Kategori">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-danger" onclick="konfirmasiHapusKategori(<?= $k->id_kategori ?>, '<?= htmlspecialchars(addslashes($k->nama_kategori)) ?>')" title="Hapus">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada kategori.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL EDIT KATEGORI                        -->
<!-- ========================================== -->
<div class="modal fade" id="modalEditKategori" tabindex="-1" aria-labelledby="modalEditKategoriLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <form id="formEditKategori" action="" method="POST" class="modal-content border-0 shadow-lg" style="border-radius: 1.25rem;">
            <div class="modal-header bg-primary text-white px-3 px-md-4 py-3" style="border-radius: 1.25rem 1.25rem 0 0;">
                <h6 class="modal-title fw-bold fs-5" id="modalEditKategoriLabel">
                    <i class="fa-solid fa-pen-to-square me-2"></i> Edit Kategori Kas
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-3 p-md-4">
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary" style="font-size: 0.75rem;">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="nama_kategori" id="edit_nama_kategori" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary" style="font-size: 0.75rem;">Jenis Transaksi <span class="text-danger">*</span></label>
                    <select name="jenis" id="edit_jenis" class="form-select" required>
                        <option value="pengeluaran">Pengeluaran (Kas Keluar)</option>
                        <option value="pemasukan">Pemasukan (Kas Masuk)</option>
                    </select>
                </div>

                <div class="mb-0">
                    <label class="form-label small fw-semibold text-secondary" style="font-size: 0.75rem;">Warna Label / Badge</label>
                    <select name="warna_badge" id="edit_warna_badge" class="form-select">
                        <option value="success">Hijau (Success)</option>
                        <option value="primary">Biru (Primary)</option>
                        <option value="warning">Kuning / Orange (Warning)</option>
                        <option value="danger">Merah (Danger)</option>
                        <option value="info">Biru Muda (Info)</option>
                        <option value="dark">Abu Gelap (Dark)</option>
                        <option value="secondary">Abu-abu (Secondary)</option>
                    </select>
                </div>
            </div>

            <div class="modal-footer bg-light px-3 px-md-4 py-3" style="border-radius: 0 0 1.25rem 1.25rem;">
                <div class="d-flex w-100 gap-2">
                    <button type="button" class="btn btn-secondary flex-fill rounded-pill py-2" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary flex-fill rounded-pill fw-bold py-2 shadow-sm">
                        <i class="fa-solid fa-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function editKategori(id) {
        fetch('<?= base_url('kategori/get_json/') ?>' + id)
            .then(res => res.json())
            .then(data => {
                document.getElementById('formEditKategori').action = '<?= base_url('kategori/update/') ?>' + id;
                document.getElementById('edit_nama_kategori').value = data.nama_kategori;
                document.getElementById('edit_jenis').value = data.jenis;
                document.getElementById('edit_warna_badge').value = data.warna_badge || 'success';

                const modal = new bootstrap.Modal(document.getElementById('modalEditKategori'));
                modal.show();
            });
    }

    function konfirmasiHapusKategori(id, nama) {
        Swal.fire({
            title: 'Hapus Kategori?',
            text: `Yakin ingin menghapus kategori: "${nama}"?`,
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
                window.location.href = '<?= base_url('kategori/hapus/') ?>' + id;
            }
        });
    }
</script>
