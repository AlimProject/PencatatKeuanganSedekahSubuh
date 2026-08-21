<!-- Sidebar -->
<div id="sidebar-wrapper">
    <div class="sidebar-brand text-white d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-3 bg-white p-2 text-success shadow-sm d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                <i class="fa-solid fa-hand-holding-dollar fs-4 text-success"></i>
            </div>
            <div>
                <div class="fw-bold fs-6 lh-sm">SEDEKAH SUBUH</div>
                <small class="text-white-50" style="font-size: 0.75rem;">Sistem Kas Digital</small>
            </div>
        </div>
        <!-- Close button on mobile sidebar -->
        <button class="btn btn-sm btn-link text-white-50 d-lg-none p-0 text-decoration-none" id="sidebarCloseBtn" style="font-size: 1.2rem;">
            <i class="fa-solid fa-xmark fs-4"></i>
        </button>
    </div>

    <div class="sidebar-nav">
        <div class="nav-section-title">Menu Utama</div>
        
        <a href="<?= base_url('dashboard') ?>" class="nav-link <?= ($this->uri->segment(1) == '' || $this->uri->segment(1) == 'dashboard') ? 'active' : '' ?>">
            <i class="fa-solid fa-chart-pie"></i>
            <span>Dashboard</span>
        </a>
        
        <a href="<?= base_url('transaksi') ?>" class="nav-link <?= ($this->uri->segment(1) == 'transaksi') ? 'active' : '' ?>">
            <i class="fa-solid fa-money-bill-transfer"></i>
            <span>Pencatatan Kas</span>
        </a>

        <a href="<?= base_url('laporan') ?>" class="nav-link <?= ($this->uri->segment(1) == 'laporan') ? 'active' : '' ?>">
            <i class="fa-solid fa-file-invoice-dollar"></i>
            <span>Laporan (Format Excel)</span>
        </a>

        <div class="nav-section-title mt-3">Master & Pengaturan</div>

        <a href="<?= base_url('kategori') ?>" class="nav-link <?= ($this->uri->segment(1) == 'kategori') ? 'active' : '' ?>">
            <i class="fa-solid fa-tags"></i>
            <span>Kategori Kas</span>
        </a>

        <a href="<?= base_url('pengaturan') ?>" class="nav-link <?= ($this->uri->segment(1) == 'pengaturan') ? 'active' : '' ?>">
            <i class="fa-solid fa-sliders"></i>
            <span>Pengaturan & Saldo Awal</span>
        </a>
    </div>

    <!-- Quick Info inside Sidebar Bottom -->
    <div class="p-3 mx-3 mt-4 rounded-3 text-white" style="background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.15);">
        <div class="d-flex align-items-center gap-2 mb-1">
            <i class="fa-solid fa-shield-check text-warning"></i>
            <span class="small fw-semibold text-white-50">MULTI DEVICE</span>
        </div>
        <div class="fs-6 fw-bold">Responsif HP & Komputer</div>
        <div class="mt-2 text-white-50" style="font-size: 0.725rem;">
            Otomatis menghitung saldo berjalan tanpa perlu Excel manual.
        </div>
    </div>
</div>
