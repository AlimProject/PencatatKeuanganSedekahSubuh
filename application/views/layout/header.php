<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#064e3b">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Sedekah Subuh">
    <meta name="mobile-web-app-capable" content="yes">
    
    <title><?= isset($title) ? $title . ' - ' : '' ?><?= isset($pengaturan->nama_aplikasi) ? $pengaturan->nama_aplikasi : 'Sistem Keuangan Sedekah Subuh' ?></title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <style>
        :root {
            --brand-primary: #047857;
            --brand-primary-dark: #064e3b;
            --brand-primary-light: #10b981;
            --brand-surface: #f0fdf4;
            --brand-accent: #059669;
            --excel-green: #27ae60;
            --excel-header: #c6e0b4;
            --excel-sub: #e2efda;
            --bg-body: #f8fafc;
            --card-shadow: 0 4px 20px -2px rgba(16, 185, 129, 0.08), 0 2px 6px -1px rgba(0, 0, 0, 0.04);
            --safe-bottom: env(safe-area-inset-bottom, 0px);
        }

        * {
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        html, body {
            max-width: 100vw;
            overflow-x: hidden !important;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: #1e293b;
            min-height: 100vh;
        }

        #wrapper {
            display: flex;
            width: 100%;
            max-width: 100vw;
            overflow-x: hidden;
            min-height: 100vh;
        }

        #page-content-wrapper {
            width: 100%;
            min-width: 0 !important; /* Prevents flex children from expanding wrapper beyond screen */
            max-width: 100%;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        #sidebar-wrapper {
            min-height: 100vh;
            width: 270px;
            min-width: 270px;
            background: linear-gradient(180deg, #064e3b 0%, #065f46 100%);
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1050;
        }

        .sidebar-brand {
            padding: 1.25rem 1.15rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-nav {
            padding: 0.75rem 0.5rem;
        }

        .sidebar-nav .nav-link {
            color: rgba(255, 255, 255, 0.82);
            font-weight: 500;
            font-size: 0.9rem;
            padding: 0.7rem 0.85rem;
            border-radius: 0.65rem;
            margin-bottom: 0.3rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.2s ease-in-out;
        }

        .sidebar-nav .nav-link i {
            font-size: 1.05rem;
            width: 22px;
            text-align: center;
        }

        .sidebar-nav .nav-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.15);
            transform: translateX(3px);
        }

        .sidebar-nav .nav-link.active {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.22);
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .nav-section-title {
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: rgba(255, 255, 255, 0.5);
            padding: 0.65rem 0.85rem 0.2rem;
            font-weight: 700;
        }

        /* Sidebar Backdrop for Mobile */
        .sidebar-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.55);
            backdrop-filter: blur(3px);
            -webkit-backdrop-filter: blur(3px);
            z-index: 1040;
            transition: opacity 0.3s ease;
        }

        .sidebar-backdrop.show {
            display: block;
        }

        /* Top Navbar */
        .top-navbar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.65rem 1rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
            position: sticky;
            top: 0;
            z-index: 1020;
            width: 100%;
        }

        /* Cards & Components */
        .card-custom {
            background: #ffffff;
            border-radius: 0.85rem;
            border: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: var(--card-shadow);
            transition: transform 0.2s, box-shadow 0.2s;
            max-width: 100%;
            overflow: hidden;
        }

        .stat-card-gradient-1 {
            background: linear-gradient(135deg, #047857 0%, #065f46 100%);
            color: white;
        }

        .stat-card-gradient-2 {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            color: white;
        }

        .stat-card-gradient-3 {
            background: linear-gradient(135deg, #e11d48 0%, #be123c 100%);
            color: white;
        }

        .stat-card-gradient-4 {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            color: white;
        }

        /* Responsive Currency Typography */
        .currency-value {
            font-size: clamp(1.15rem, 4vw, 1.6rem);
            font-weight: 800;
            line-height: 1.25;
            word-break: break-word;
        }

        /* Excel-Style Table */
        .table-excel-wrapper {
            position: relative;
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border-radius: 0.5rem;
            border: 1px solid #cbd5e1;
        }

        .table-excel {
            border-collapse: collapse;
            width: 100%;
            min-width: 650px;
            background: #ffffff;
            margin-bottom: 0;
        }

        .table-excel th, .table-excel td {
            border: 1px solid #7f7f7f;
            padding: 6px 9px;
            font-size: 0.86rem;
            vertical-align: middle;
        }

        .table-excel thead th {
            background-color: #f2f2f2;
            color: #000000;
            text-align: center;
            font-weight: 700;
            letter-spacing: 0.02em;
            border-bottom: 2px solid #333333;
        }

        .table-excel .month-cell {
            background-color: #c6e0b4 !important;
            font-weight: 700;
            text-align: center;
            color: #1b4332;
            vertical-align: middle;
            border-right: 2px solid #333333;
        }

        .table-excel .income-row {
            background-color: #e2efda;
            font-weight: 600;
        }

        .table-excel .grandtotal-row {
            background-color: #c6e0b4;
            font-weight: 800;
            font-size: 0.92rem;
            border-top: 2px double #000000;
            border-bottom: 2px double #000000;
        }

        .badge-custom {
            padding: 0.3rem 0.55rem;
            border-radius: 0.45rem;
            font-size: 0.725rem;
            font-weight: 600;
        }

        .btn-excel {
            background-color: #107c41;
            color: white;
            font-weight: 600;
            border-radius: 0.5rem;
        }
        .btn-excel:hover {
            background-color: #0b582e;
            color: white;
        }

        /* Mobile Ledger Card Item (Ultra Slick on Mobile) */
        .ledger-card-item {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            padding: 0.75rem 0.9rem;
            margin-bottom: 0.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
            transition: all 0.2s;
        }

        .ledger-card-item:active {
            background: #f8fafc;
        }

        /* Mobile Bottom Navigation Bar (PWA Style) */
        .bottom-nav-bar {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: calc(60px + var(--safe-bottom));
            padding-bottom: var(--safe-bottom);
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-top: 1px solid #e2e8f0;
            box-shadow: 0 -3px 15px rgba(0, 0, 0, 0.05);
            z-index: 1030;
            justify-content: space-around;
            align-items: center;
        }

        .bottom-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #64748b;
            text-decoration: none;
            font-size: 0.65rem;
            font-weight: 600;
            padding: 3px 6px;
            border-radius: 8px;
            transition: all 0.2s;
            flex: 1;
            text-align: center;
        }

        .bottom-nav-item i {
            font-size: 1.15rem;
            margin-bottom: 2px;
        }

        .bottom-nav-item.active {
            color: var(--brand-primary);
        }

        .bottom-nav-item:hover, .bottom-nav-item:focus {
            color: var(--brand-primary-dark);
        }

        .bottom-fab-btn {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #10b981 0%, #047857 100%);
            color: #ffffff !important;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(4, 120, 87, 0.4);
            margin-top: -20px;
            border: 3px solid #ffffff;
            transition: transform 0.2s;
        }

        .bottom-fab-btn:active {
            transform: scale(0.92);
        }

        .bottom-fab-btn i {
            font-size: 1.3rem;
            margin-bottom: 0 !important;
        }

        /* Mobile Scroll Hint Banner */
        .mobile-scroll-hint {
            display: none;
            background: #ecfdf5;
            color: #065f46;
            border: 1px dashed #6ee7b7;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 8px;
        }

        /* Media Queries for Multi-Device */
        @media (max-width: 991.98px) {
            #sidebar-wrapper {
                margin-left: -270px;
                position: fixed;
                top: 0;
                bottom: 0;
                height: 100vh;
            }
            #sidebar-wrapper.toggled {
                margin-left: 0;
            }
            .bottom-nav-bar {
                display: flex;
            }
            .main-content-body {
                padding-bottom: 80px !important;
            }
            .mobile-scroll-hint {
                display: block;
            }
        }

        /* Modal Scrolling & Backdrop Lock */
        body.modal-open {
            overflow: hidden !important;
            padding-right: 0 !important;
        }

        .modal {
            overscroll-behavior: contain;
        }

        .modal-dialog-scrollable {
            max-height: calc(100% - 2rem);
        }

        .modal-dialog-scrollable .modal-content {
            max-height: 100%;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .modal-dialog-scrollable .modal-header,
        .modal-dialog-scrollable .modal-footer {
            flex-shrink: 0;
        }

        .modal-dialog-scrollable .modal-body {
            overflow-y: auto !important;
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
            flex: 1 1 auto;
        }

        /* Modal Body Scrollbar Styling */
        .modal-body::-webkit-scrollbar {
            width: 6px;
        }
        .modal-body::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 8px;
        }
        .modal-body::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 8px;
        }
        .modal-body::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        @media (max-width: 575.98px) {
            .modal-dialog-scrollable {
                max-height: calc(100% - 1.5rem);
                margin: 0.75rem auto;
            }
            .top-navbar {
                padding: 0.5rem 0.75rem;
            }
            .top-navbar .btn-nav-text {
                display: none;
            }
            .top-navbar .btn {
                padding: 0.35rem 0.55rem;
                font-size: 0.8rem;
            }
            .card-custom {
                border-radius: 0.65rem;
            }
        }
    </style>
</head>
<body>
<div id="wrapper">
    <!-- Mobile Sidebar Backdrop Overlay -->
    <div id="sidebarOverlay" class="sidebar-backdrop"></div>

    <!-- Sidebar -->
    <?php $this->load->view('layout/sidebar'); ?>
    
    <!-- Page Content -->
    <div id="page-content-wrapper">
        <!-- Top Navbar -->
        <nav class="top-navbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2" style="min-width: 0; flex: 1;">
                <button class="btn btn-light d-lg-none shadow-sm rounded-circle p-0 d-flex align-items-center justify-content-center" id="sidebarToggle" style="width: 36px; height: 36px; min-width: 36px;">
                    <i class="fa-solid fa-bars text-success fs-6"></i>
                </button>
                <div style="min-width: 0; flex: 1;">
                    <h6 class="mb-0 fw-bold text-dark text-truncate" style="font-size: 0.95rem;"><?= isset($title) ? $title : 'Dashboard' ?></h6>
                    <small class="text-muted d-block text-truncate" style="font-size: 0.7rem;">
                        <i class="fa-solid fa-mosque me-1 text-success"></i> <?= isset($pengaturan->nama_masjid) ? $pengaturan->nama_masjid : 'Celengan Sedekah Subuh' ?>
                    </small>
                </div>
            </div>
            
            <div class="d-flex align-items-center gap-1 gap-sm-2 ms-2">
                <a href="<?= base_url('laporan') ?>" class="btn btn-outline-success btn-sm rounded-pill px-2 px-md-3 shadow-sm" title="Laporan Excel">
                    <i class="fa-solid fa-table me-md-1"></i> <span class="btn-nav-text">Laporan Excel</span>
                </a>
                <button type="button" class="btn btn-success btn-sm rounded-pill px-2 px-md-3 shadow-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahTransaksi" title="Input Transaksi">
                    <i class="fa-solid fa-plus-circle me-md-1"></i> <span class="btn-nav-text">Input Kas</span>
                </button>
            </div>
        </nav>

        <!-- Main Content Body -->
        <div class="container-fluid p-2 p-sm-3 p-md-4 flex-grow-1 main-content-body" style="max-width: 100%;">
