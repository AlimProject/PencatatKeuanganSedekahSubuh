        </div> <!-- End container-fluid -->

        <!-- Footer Bar (Desktop) -->
        <footer class="mt-auto py-3 px-4 bg-white border-top text-muted small d-none d-md-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                &copy; <?= date('Y') ?> <strong><?= isset($pengaturan->nama_aplikasi) ? $pengaturan->nama_aplikasi : 'Sedekah Subuh' ?></strong>. Sistem Kas Terintegrasi.
            </div>
            <div>
                <span class="badge bg-light text-success border"><i class="fa-solid fa-check-circle me-1"></i> Running Balance Active</span>
            </div>
        </footer>
    </div> <!-- End Page Content -->
</div> <!-- End Wrapper -->

<!-- ========================================== -->
<!-- MOBILE BOTTOM NAVIGATION BAR (PWA STYLE)   -->
<!-- ========================================== -->
<div class="bottom-nav-bar d-lg-none">
    <a href="<?= base_url('dashboard') ?>" class="bottom-nav-item <?= ($this->uri->segment(1) == '' || $this->uri->segment(1) == 'dashboard') ? 'active' : '' ?>">
        <i class="fa-solid fa-house-chimney"></i>
        <span>Dashboard</span>
    </a>
    
    <a href="<?= base_url('transaksi') ?>" class="bottom-nav-item <?= ($this->uri->segment(1) == 'transaksi') ? 'active' : '' ?>">
        <i class="fa-solid fa-receipt"></i>
        <span>Kas Masuk/Keluar</span>
    </a>

    <!-- Central Floating Action Button -->
    <a href="javascript:void(0)" class="bottom-nav-item bottom-fab-btn" data-bs-toggle="modal" data-bs-target="#modalTambahTransaksi" title="Input Kas Cepat">
        <i class="fa-solid fa-plus"></i>
    </a>

    <a href="<?= base_url('laporan') ?>" class="bottom-nav-item <?= ($this->uri->segment(1) == 'laporan') ? 'active' : '' ?>">
        <i class="fa-solid fa-table-cells"></i>
        <span>Laporan Excel</span>
    </a>

    <a href="javascript:void(0)" class="bottom-nav-item" id="bottomNavMenuToggle">
        <i class="fa-solid fa-bars"></i>
        <span>Menu</span>
    </a>
</div>

<!-- ========================================== -->
<!-- MODAL GLOBAL: TAMBAH TRANSAKSI BARU       -->
<!-- ========================================== -->
<div class="modal fade" id="modalTambahTransaksi" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <form action="<?= base_url('transaksi/tambah') ?>" method="POST" class="modal-content border-0 shadow-lg" style="border-radius: 1.25rem;">
            <div class="modal-header bg-success text-white px-3 px-md-4 py-3" style="border-radius: 1.25rem 1.25rem 0 0;">
                <h6 class="modal-title fw-bold fs-5" id="modalTambahLabel">
                    <i class="fa-solid fa-plus-circle me-2"></i> Input Transaksi Baru
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-3 p-md-4">
                <!-- Jenis Transaksi (Tab / Toggle) -->
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small">JENIS TRANSAKSI <span class="text-danger">*</span></label>
                    <div class="d-flex gap-2">
                        <input type="radio" class="btn-check" name="jenis" id="modal_jenis_in" value="pemasukan" autocomplete="off" onchange="toggleKategoriDropdown('pemasukan')">
                        <label class="btn btn-outline-success flex-fill fw-bold py-2 text-center" for="modal_jenis_in" style="font-size: 0.825rem;">
                            <i class="fa-solid fa-arrow-down-left me-1"></i> PEMASUKAN
                        </label>

                        <input type="radio" class="btn-check" name="jenis" id="modal_jenis_out" value="pengeluaran" autocomplete="off" checked onchange="toggleKategoriDropdown('pengeluaran')">
                        <label class="btn btn-outline-danger flex-fill fw-bold py-2 text-center" for="modal_jenis_out" style="font-size: 0.825rem;">
                            <i class="fa-solid fa-arrow-up-right me-1"></i> PENGELUARAN
                        </label>
                    </div>
                </div>

                <!-- Tanggal Transaksi -->
                <div class="row g-2 mb-3">
                    <div class="col-12 col-sm-6">
                        <label class="form-label fw-semibold text-secondary small">TANGGAL <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="tanggal" id="modal_input_tanggal" value="<?= date('Y-m-d') ?>" required onchange="autoFillPeriode(this.value)">
                    </div>
                    <div class="col-12 col-sm-6">
                        <label class="form-label fw-semibold text-secondary small">PERIODE BULAN</label>
                        <input type="text" class="form-control bg-light" name="bulan_periode" id="modal_input_periode" placeholder="Contoh: AGUSTUS '26">
                    </div>
                </div>

                <!-- Kategori -->
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small">KATEGORI TRANSAKSI</label>
                    <select class="form-select" name="id_kategori" id="modal_select_kategori">
                        <option value="">-- Pilih Kategori --</option>
                        <?php if (isset($kategori_list)): ?>
                            <?php foreach ($kategori_list as $kat): ?>
                                <option value="<?= $kat->id_kategori ?>" data-jenis="<?= $kat->jenis ?>">
                                    [<?= strtoupper($kat->jenis) ?>] <?= $kat->nama_kategori ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <!-- Keterangan Transaksi -->
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small">KETERANGAN TRANSAKSI <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="keterangan" placeholder="Contoh: SUPPORT BERAS DHUAFA" required style="text-transform: uppercase;">
                </div>

                <!-- Nominal Rupiah (inputmode numeric for mobile keyboards) -->
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small">JUMLAH NOMINAL (RP) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-success text-white fw-bold">Rp</span>
                        <input type="text" class="form-control fs-5 fw-bold text-dark rupiah-input" name="nominal" id="modal_input_nominal" placeholder="0" inputmode="numeric" required autocomplete="off">
                    </div>
                    <small class="text-muted" style="font-size: 0.75rem;">Ketik angka saja, titik pemisah ribuan terisi otomatis.</small>
                </div>

                <!-- Catatan Tambahan -->
                <div class="mb-0">
                    <label class="form-label fw-semibold text-secondary small">CATATAN TAMBAHAN (OPSIONAL)</label>
                    <textarea class="form-control" name="catatan" rows="2" placeholder="Nomor nota, keterangan penerima, dll."></textarea>
                </div>
            </div>

            <div class="modal-footer bg-light px-3 px-md-4 py-3" style="border-radius: 0 0 1.25rem 1.25rem;">
                <div class="d-flex w-100 gap-2">
                    <button type="button" class="btn btn-secondary flex-fill rounded-pill py-2" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success flex-fill rounded-pill fw-bold py-2 shadow-sm">
                        <i class="fa-solid fa-save me-1"></i> Simpan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Sidebar & Backdrop toggle for mobile
    const sidebar = document.getElementById('sidebar-wrapper');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const bottomNavMenuToggle = document.getElementById('bottomNavMenuToggle');
    const sidebarCloseBtn = document.getElementById('sidebarCloseBtn');

    function openSidebar() {
        if (sidebar) sidebar.classList.add('toggled');
        if (sidebarOverlay) sidebarOverlay.classList.add('show');
    }

    function closeSidebar() {
        if (sidebar) sidebar.classList.remove('toggled');
        if (sidebarOverlay) sidebarOverlay.classList.remove('show');
    }

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            if (sidebar.classList.contains('toggled')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });
    }

    if (bottomNavMenuToggle) {
        bottomNavMenuToggle.addEventListener('click', function() {
            if (sidebar.classList.contains('toggled')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', closeSidebar);
    }

    if (sidebarCloseBtn) {
        sidebarCloseBtn.addEventListener('click', closeSidebar);
    }

    // Auto Periode Bulan from Date
    function autoFillPeriode(dateStr) {
        if (!dateStr) return;
        const months = ['JANUARI', 'FEBRUARI', 'MARET', 'APRIL', 'MEI', 'JUNI', 'JULI', 'AGUSTUS', 'SEPTEMBER', 'OKTOBER', 'NOVEMBER', 'DESEMBER'];
        const d = new Date(dateStr);
        if (!isNaN(d.getTime())) {
            const m = months[d.getMonth()];
            const y = d.getFullYear().toString().substr(-2);
            const periodField = document.getElementById('modal_input_periode');
            if (periodField) {
                periodField.value = `${m} '${y}`;
            }
        }
    }

    // Toggle Kategori dropdown filter by Jenis
    function toggleKategoriDropdown(selectedJenis) {
        const select = document.getElementById('modal_select_kategori');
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

    // Auto Format Rupiah Input
    document.querySelectorAll('.rupiah-input').forEach(function(input) {
        input.addEventListener('keyup', function(e) {
            this.value = formatRupiah(this.value);
        });
    });

    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return prefix == undefined ? rupiah : (rupiah ? 'Rp ' + rupiah : '');
    }

    // Initial Trigger for modal
    const todayDate = document.getElementById('modal_input_tanggal');
    if (todayDate && todayDate.value) {
        autoFillPeriode(todayDate.value);
    }
    toggleKategoriDropdown('pengeluaran');

    // SweetAlert Flash Notifications
    <?php if ($this->session->flashdata('success')): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '<?= addslashes($this->session->flashdata('success')) ?>',
            timer: 2500,
            showConfirmButton: false,
            customClass: {
                popup: 'rounded-4'
            }
        });
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        Swal.fire({
            icon: 'error',
            title: 'Perhatian!',
            text: '<?= addslashes($this->session->flashdata('error')) ?>',
            customClass: {
                popup: 'rounded-4'
            }
        });
    <?php endif; ?>
</script>
</body>
</html>
