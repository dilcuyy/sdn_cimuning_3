<?= $this->extend('layout/main') ?>

<?= $this->section('page_css') ?>
    <link rel="stylesheet" href="<?= base_url('assets/css/pages/library.css?v=' . filemtime(FCPATH . 'assets/css/pages/library.css')) ?>">
    <style>
        @media (min-width: 1200px) {
            .container {
                max-width: 1480px !important;
            }
        }
        
        .admin-page-title-banner {
            background: linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.7)), url('<?= base_url('assets/picture/carousel_bg_perpustakaan.png') ?>') center/cover;
            color: white;
            padding: 6rem 0 5rem;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        .admin-page-title-banner h1 {
            font-family: var(--font-heading);
            font-size: 3rem;
            font-weight: 800;
            color: white !important;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 8px rgba(15, 23, 42, 0.5);
        }
        .admin-page-title-banner p {
            font-size: 1.1rem;
            color: white !important;
            opacity: 0.95;
            text-shadow: 0 1px 4px rgba(15, 23, 42, 0.5);
            line-height: 1.6;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        .proof-img-thumb {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 6px;
            border: 1.5px solid #e2e8f0;
            cursor: pointer;
            transition: border-color 0.2s ease;
        }
        .proof-img-thumb:hover {
            border-color: var(--primary-color);
        }
        
        /* Modernized Admin Table Styling */
        .admin-table-responsive {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.01);
        }

        .admin-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .admin-table th {
            background-color: #fafbfc;
            color: #475569;
            font-family: var(--font-heading);
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 1.15rem 1rem;
            border-bottom: 2px solid #e2e8f0;
        }

        .admin-table td {
            padding: 1.15rem 1rem;
            font-size: 0.88rem;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            transition: background-color 0.2s;
        }

        .admin-borrow-row:hover td {
            background-color: #f8fafc;
        }

        .admin-borrow-row:last-child td {
            border-bottom: none;
        }

        /* Improved Badge styles */
        .admin-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.25rem 0.65rem;
            border-radius: 50px;
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .admin-badge-borrowed {
            background-color: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
        }

        .admin-badge-returned {
            background-color: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }

        .admin-badge-lost {
            background-color: #fff1f2;
            color: #e11d48;
            border: 1px solid #fecdd3;
        }

        .admin-badge-pending {
            background-color: #fffbeb;
            color: #d97706;
            border: 1px solid #fde68a;
        }

        /* ─── Pengembalian Mendatang — Card Grid ─── */
        .due-cards-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
        }

        .due-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .due-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 12px rgba(15,23,42,0.06);
        }

        /* Urgency accent strip at top */
        .due-card-overdue  { border-top: 3px solid #ef4444; }
        .due-card-today    { border-top: 3px solid #f59e0b; }
        .due-card-upcoming { border-top: 3px solid #3b82f6; }

        .due-card-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 0.5rem;
        }

        .due-card-book-title {
            font-size: 0.88rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.3;
            flex: 1;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .due-card-urgency-badge {
            flex-shrink: 0;
            font-size: 0.65rem;
            font-weight: 800;
            padding: 0.2rem 0.55rem;
            border-radius: 50px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .urgency-overdue  { background-color:#fee2e2; color:#ef4444; border:1px solid #fca5a5; }
        .urgency-today    { background-color:#fffbeb; color:#d97706; border:1px solid #fde68a; }
        .urgency-upcoming { background-color:#eff6ff; color:#2563eb; border:1px solid #93c5fd; }

        .due-card-student {
            font-size: 0.75rem;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }

        .due-card-deadline {
            font-size: 0.73rem;
            color: #94a3b8;
            display: flex;
            align-items: center;
            gap: 0.3rem;
            margin-top: auto;
        }

        .due-card-action {
            margin-top: 0.25rem;
        }

        .due-card-btn-return {
            width: 100%;
            padding: 0.45rem 0.75rem;
            border: 1.5px solid #e2e8f0;
            background: #f8fafc;
            color: #334155;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 700;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            display: block;
            transition: background-color 0.15s, border-color 0.15s;
        }

        .due-card-btn-return:hover {
            background-color: #f1f5f9;
            border-color: #cbd5e1;
        }

        .due-card-btn-verify {
            width: 100%;
            padding: 0.45rem 0.75rem;
            background: #10b981;
            color: #ffffff !important;
            border: none;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 700;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            display: block;
        }

        .due-card-btn-verify:hover {
            background-color: #059669;
        }

        .due-card-btn-waiting {
            width: 100%;
            padding: 0.4rem 0.75rem;
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            border-radius: 8px;
            font-size: 0.72rem;
            font-weight: 700;
            text-align: center;
            display: block;
        }

        @media (max-width: 1200px) {
            .due-cards-grid { grid-template-columns: repeat(3, 1fr); }
        }
        @media (max-width: 768px) {
            .due-cards-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 480px) {
            .due-cards-grid { grid-template-columns: 1fr; }
        }

        /* Overhauled Premium Blacklist Panel - Horizontal Simple Tiles */
        .blacklist-registry-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.015);
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .blacklist-simple-tile {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.85rem 1.25rem;
            gap: 1.5rem;
            transition: border-color 0.15s ease;
            flex-shrink: 0;
        }

        .due-item {
            flex-shrink: 0;
        }

        .blacklist-simple-tile:hover {
            border-color: #cbd5e1;
        }

        .blacklist-tile-left {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex: 1.2;
        }

        .blacklist-avatar-small {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background-color: #f8fafc;
            color: #475569;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.9rem;
            border: 1.5px solid #cbd5e1;
            flex-shrink: 0;
        }

        .blacklist-student-summary {
            display: flex;
            flex-direction: column;
            text-align: left;
            gap: 0.1rem;
        }

        .blacklist-student-name-main {
            font-size: 0.95rem;
            font-weight: 800;
            color: #0f172a;
        }

        .blacklist-student-class-sub {
            font-size: 0.75rem;
            color: #64748b;
        }

        .blacklist-tile-center {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 0.25rem;
            flex: 1;
            text-align: left;
        }

        .blacklist-viol-text {
            font-size: 0.82rem;
            font-weight: 700;
            color: #ef4444;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }

        .blacklist-badge-proof-inline {
            font-size: 0.7rem;
            font-weight: 700;
            color: #059669;
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            padding: 0.1rem 0.4rem;
            border-radius: 4px;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }

        .blacklist-tile-right {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            min-width: 150px;
        }

        /* Simple Resolve Action Buttons */
        .blacklist-btn-resolve-simple {
            background-color: #10b981;
            color: #ffffff !important;
            border: none;
            border-radius: 8px;
            font-size: 0.78rem;
            font-weight: 800;
            padding: 0.5rem 1rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            cursor: pointer;
            transition: background-color 0.15s;
            box-sizing: border-box;
            width: 100%;
        }

        .blacklist-btn-resolve-simple:hover {
            background-color: #059669;
        }

        .blacklist-status-waiting-pill {
            background-color: #f8fafc;
            color: #64748b;
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-size: 0.78rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            width: 100%;
        }

        @media (max-width: 768px) {
            .blacklist-simple-tile {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.75rem;
                padding: 1rem;
            }
            .blacklist-tile-right {
                width: 100%;
                justify-content: flex-start;
                min-width: unset;
                margin-top: 0.25rem;
            }
        }

        /* Detail Modal Styles */
        .detail-modal-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.25rem;
            margin-top: 1.25rem;
        }
        .detail-group {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
            text-align: left;
        }
        .detail-label {
            font-size: 0.72rem;
            color: #64748b;
            text-transform: uppercase;
            font-weight: 700;
        }
        .detail-val {
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--dark-color);
        }
        .detail-section-title {
            grid-column: 1 / -1;
            font-size: 0.85rem;
            font-weight: 800;
            color: var(--primary-color);
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 0.35rem;
            margin-top: 0.5rem;
            font-family: var(--font-heading);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-align: left;
        }
        .detail-proof-box {
            grid-column: 1 / -1;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1rem;
            display: flex;
            gap: 1rem;
            align-items: center;
            text-align: left;
        }
        .detail-proof-img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
            border: 1.5px solid #cbd5e1;
            cursor: pointer;
            transition: opacity 0.2s;
        }
        .detail-proof-img:hover {
            opacity: 0.9;
        }
        .detail-proof-info {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }
        
        /* Mobile responsive card list view for admin loans table */
        @media (max-width: 768px) {
            .admin-table-responsive {
                background: transparent !important;
                border: none !important;
                box-shadow: none !important;
                overflow: visible !important;
            }
            
            #admin-borrow-table {
                min-width: 0 !important;
                width: 100% !important;
                display: block !important;
            }
            
            #admin-borrow-table thead {
                display: none !important;
            }
            
            #admin-borrow-table tbody {
                display: block !important;
                width: 100% !important;
            }
            
            #admin-borrow-table tr.admin-borrow-row {
                display: grid !important;
                grid-template-columns: 1fr auto;
                grid-template-rows: auto auto auto;
                gap: 0.5rem 0.75rem;
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                margin-bottom: 0.75rem;
                padding: 0.85rem 1rem;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
                align-items: center;
            }
            
            #admin-borrow-table td {
                display: block !important;
                padding: 0 !important;
                border: none !important;
                text-align: left;
                width: auto !important;
            }
            
            /* Cell 1: Siswa & Kelas (Top-Left) */
            #admin-borrow-table td:nth-child(1) {
                grid-column: 1;
                grid-row: 1;
                justify-self: start;
            }
            
            /* Cell 4: Status (Top-Right) */
            #admin-borrow-table td:nth-child(4) {
                grid-column: 2;
                grid-row: 1;
                justify-self: end;
            }
            
            /* Cell 2: Buku (Middle-Full Width) */
            #admin-borrow-table td:nth-child(2) {
                grid-column: 1 / span 2;
                grid-row: 2;
                padding: 0.35rem 0 !important;
                border-top: 1px dashed #e2e8f0 !important;
                border-bottom: 1px dashed #e2e8f0 !important;
            }
            
            /* Cell 3: Tanggal Pinjam (Bottom-Left) */
            #admin-borrow-table td:nth-child(3) {
                grid-column: 1;
                grid-row: 3;
                justify-self: start;
                align-self: center;
            }
            
            /* Cell 5: Aksi (Bottom-Right) */
            #admin-borrow-table td:nth-child(5) {
                grid-column: 2;
                grid-row: 3;
                justify-self: end;
                align-self: center;
            }
            
            /* Modify action button style to be compact on mobile */
            #admin-borrow-table td:nth-child(5) a {
                padding: 0.35rem 0.65rem !important;
                font-size: 0.72rem !important;
                margin: 0 !important;
                display: inline-flex !important;
                width: auto !important;
            }
            
            /* No labels needed in grid view since layout makes it clear */
            #admin-borrow-table td::before {
                display: none !important;
            }
            
            /* Empty state row styling */
            #admin-borrow-table tr#admin-borrow-empty-row {
                display: block !important;
                background: #ffffff;
                border: 1px dashed #e2e8f0;
                border-radius: 12px;
                padding: 2rem 1rem;
                text-align: center;
            }
            
            #admin-borrow-table tr#admin-borrow-empty-row td {
                display: block !important;
                border: none !important;
                text-align: center;
                padding: 0 !important;
                width: 100% !important;
            }
        }

        /* Custom thin scrollbar for lists */
        .due-list::-webkit-scrollbar {
            width: 4px;
        }
        .due-list::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.02);
            border-radius: 8px;
        }
        .due-list::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 8px;
        }
        .due-list::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        @keyframes floatArrow {
            0%, 100% { transform: translate(-50%, 0); }
            50% { transform: translate(-50%, 5px); }
        }
    </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <!-- Admin Page Header -->
    <section class="admin-page-title-banner">
        <div class="container">
            <h1>Kelola Peminjaman & Sanksi</h1>
            <p>Monitor transaksi peminjaman siswa, verifikasi bukti pembayaran denda, dan kelola sanksi blacklist.</p>
        </div>
    </section>

    <!-- Admin Management Section -->
    <section class="container" style="margin-top: 3rem; margin-bottom: 4rem;">



        <div class="admin-management-section" style="background-color: #ffffff; padding: 2rem; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.02); border: 1px solid var(--border-color);">
            
            <h4 style="margin-bottom: 1rem; color: var(--dark-color); display: flex; align-items: center; gap: 0.5rem; font-family: var(--font-heading); font-weight: 800; font-size: 1.25rem;">
                <i class="fa-solid fa-clock-rotate-left" style="color: var(--primary-color);"></i> Transaksi Peminjaman Siswa
            </h4>
            
            <!-- Status Filter Tabs -->
            <div class="admin-table-filters" style="display: flex; gap: 0.5rem; margin-bottom: 1.25rem; flex-wrap: wrap;">
                <button class="admin-filter-btn active" data-status="all">Semua</button>
                <button class="admin-filter-btn" data-status="Pending">Menunggu Persetujuan</button>
                <button class="admin-filter-btn" data-status="Borrowed">Sedang Dipinjam</button>
                <button class="admin-filter-btn" data-status="Returned">Dikembalikan</button>
            </div>

            <div class="admin-table-responsive">
                <table class="admin-table" id="admin-borrow-table" style="min-width: 900px; width: 100%;">
                    <thead>
                        <tr>
                            <th style="min-width: 180px; text-align: left;">Siswa & Kelas</th>
                            <th style="min-width: 220px; text-align: left;">Buku</th>
                            <th style="min-width: 150px; text-align: left;">Tanggal Pinjam</th>
                            <th style="min-width: 130px; text-align: center;">Status</th>
                            <th style="min-width: 130px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="admin-borrow-tbody">
                    <?php if (!empty($borrow_list)): ?>
                        <?php foreach ($borrow_list as $borrow): ?>
                            <tr class="admin-borrow-row" data-status="<?= esc($borrow['status']) ?>">
                                <td style="vertical-align: middle;">
                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                        <div style="width: 36px; height: 36px; border-radius: 50%; background-color: var(--primary-light); color: var(--primary-color); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.95rem; flex-shrink: 0;">
                                            <?= strtoupper(substr($borrow['student_name'], 0, 1)) ?>
                                        </div>
                                        <div style="display: flex; flex-direction: column;">
                                            <strong style="color: var(--dark-color); font-size: 0.92rem;"><?= esc($borrow['student_name']) ?></strong>
                                            <span style="font-size: 0.78rem; color: #64748b; font-weight: 600;"><?= esc($borrow['student_class']) ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Buku" style="vertical-align: middle;">
                                    <strong style="color: var(--dark-color); font-size: 0.92rem;"><?= esc($borrow['book_title']) ?></strong>
                                </td>
                                <td data-label="Tanggal Pinjam" style="vertical-align: middle;">
                                    <div style="font-size: 0.85rem; color: var(--dark-color); font-weight: 600;">
                                        <i class="fa-regular fa-calendar" style="color: var(--primary-color); margin-right: 0.35rem;"></i>
                                        <?= date('d M Y', strtotime($borrow['borrow_date'])) ?>
                                    </div>
                                </td>
                                <td data-label="Status" style="text-align: center; vertical-align: middle;">
                                    <span class="admin-badge admin-badge-<?= strtolower($borrow['status']) ?>">
                                        <?= $borrow['status'] === 'Borrowed' ? 'Dipinjam' : ($borrow['status'] === 'Returned' ? 'Kembali' : ($borrow['status'] === 'Lost' ? 'Buku Hilang' : $borrow['status'])) ?>
                                    </span>
                                </td>
                                <td style="text-align: center; vertical-align: middle;">
                                    <a href="<?= base_url('admin/peminjaman/detail/' . $borrow['id_borrowing']) ?>" class="btn btn-primary" style="padding: 0.45rem 0.85rem; font-size: 0.75rem; border-radius: 6px; white-space: nowrap; margin: 0; display: inline-flex; align-items: center; gap: 0.35rem; cursor: pointer; border: none; font-weight: 700; font-family: var(--font-heading); text-decoration: none; color: white;">
                                        <i class="fa-solid fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr id="admin-borrow-empty-row">
                            <td colspan="5" style="text-align: center; color: var(--text-color); padding: 2rem 0;">Belum ada data transaksi peminjaman.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>



            <!-- Admin Table Pagination Container -->
            <div class="admin-table-pagination" id="admin-borrow-pagination" style="display: flex; justify-content: center; gap: 0.5rem; margin-top: 1.5rem; margin-bottom: 1rem;">
            </div>

            <div class="admin-forms-grid" style="display: flex; flex-direction: column; gap: 2rem; margin-top: 2rem;">
                
                <!-- Pengembalian Mendatang — Card Grid -->
                <div style="background-color: var(--light-bg); padding: 1.5rem; border-radius: 12px; border: 1px solid var(--border-color);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
                        <h4 style="margin: 0; color: var(--dark-color); display: flex; align-items: center; gap: 0.5rem; font-family: var(--font-heading); font-weight: 700;">
                            <i class="fa-solid fa-clock-rotate-left" style="color: #ef4444;"></i> Pengembalian Mendatang
                        </h4>
                        <?php if (!empty($due_soon_list)): ?>
                            <span style="background-color: #fef2f2; color: #ef4444; border: 1px solid #fecaca; padding: 0.2rem 0.7rem; border-radius: 50px; font-size: 0.75rem; font-weight: 800;">
                                <?= count($due_soon_list) ?> Peminjaman
                            </span>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($due_soon_list)): ?>
                        <div class="due-cards-grid">
                            <?php foreach ($due_soon_list as $item): ?>
                                <?php
                                    $days = $item['remaining_days'];
                                    if ($days < 0) {
                                        $card_class    = 'due-card-overdue';
                                        $badge_class   = 'urgency-overdue';
                                        $status_text   = 'Terlambat ' . abs($days) . ' hr';
                                    } elseif ($days === 0) {
                                        $card_class    = 'due-card-today';
                                        $badge_class   = 'urgency-today';
                                        $status_text   = 'Hari Ini!';
                                    } else {
                                        $card_class    = 'due-card-upcoming';
                                        $badge_class   = 'urgency-upcoming';
                                        $status_text   = $days . ' hari lagi';
                                    }
                                ?>
                                <div class="due-card <?= $card_class ?>">
                                    <!-- Top: title + badge -->
                                    <div class="due-card-top">
                                        <span class="due-card-book-title"><?= esc($item['book_title']) ?></span>
                                        <span class="due-card-urgency-badge <?= $badge_class ?>"><?= $status_text ?></span>
                                    </div>

                                    <!-- Student -->
                                    <div class="due-card-student">
                                        <i class="fa-solid fa-user-graduate" style="color:#94a3b8;"></i>
                                        <span><?= esc($item['student_name']) ?> &bull; Kelas <?= esc($item['student_class']) ?></span>
                                    </div>

                                    <!-- Deadline -->
                                    <div class="due-card-deadline">
                                        <i class="fa-regular fa-calendar-xmark"></i>
                                        Batas: <?= date('d M Y', strtotime($item['return_date'])) ?>
                                    </div>

                                    <!-- Action -->
                                    <div class="due-card-action">
                                        <?php if ($days < 0): ?>
                                            <?php if (!empty($item['payment_proof'])): ?>
                                                <a href="<?= base_url('admin/perpustakaan/verify-payment/' . $item['id_borrowing']) ?>" class="due-card-btn-verify">
                                                    <i class="fa-solid fa-check"></i> Verifikasi Bukti
                                                </a>
                                            <?php else: ?>
                                                <span class="due-card-btn-waiting">
                                                    <i class="fa-solid fa-triangle-exclamation"></i> Menunggu Bukti
                                                </span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <a href="<?= base_url('admin/perpustakaan/update-status/' . $item['id_borrowing'] . '/Returned') ?>" class="due-card-btn-return">
                                                <i class="fa-solid fa-rotate-left"></i> Tandai Kembali
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 3rem 1rem; text-align: center; background-color: #ffffff; border: 1px dashed var(--border-color); border-radius: 8px;">
                            <div style="width: 56px; height: 56px; border-radius: 50%; background-color: rgba(16,185,129,0.08); color: var(--secondary-color); display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; font-size: 1.5rem;">
                                <i class="fa-solid fa-circle-check"></i>
                            </div>
                            <h5 style="font-size: 0.95rem; font-weight: 700; color: var(--dark-color); margin-bottom: 0.25rem;">Semua Aman!</h5>
                            <p style="font-size: 0.82rem; color: var(--text-color); margin: 0; max-width: 250px; line-height: 1.4;">Tidak ada peminjaman aktif yang mendekati batas pengembalian (&lt; 3 hari).</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Column 2: Daftar Blacklist Siswa (Sanksi Overhaul) -->
                <div class="blacklist-registry-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.25rem;">
                        <h4 style="margin: 0; color: #ef4444; display: flex; align-items: center; gap: 0.5rem; font-family: var(--font-heading); font-weight: 700;">
                            <i class="fa-solid fa-ban"></i> Daftar Siswa Ditangguhkan
                        </h4>
                        <span style="background-color: #fef2f2; color: #ef4444; border: 1px solid #fee2e2; padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.78rem; font-weight: 800; display: inline-flex; align-items: center; gap: 0.25rem;">
                            <i class="fa-solid fa-user-slash"></i> <?= count($blacklist_list) ?> Siswa Suspended
                        </span>
                    </div>
                    
                    <?php if (!empty($blacklist_list)): ?>
                        <div class="due-list" style="display: flex; flex-direction: column; gap: 0.75rem; max-height: 420px; overflow-y: auto; padding-right: 0.25rem;">
                            <?php foreach ($blacklist_list as $student): ?>
                                <?php
                                    $db = \Config\Database::connect();
                                    $stud_overdues = $db->table('borrowings')
                                                        ->select('borrowings.*, books.title as book_title')
                                                        ->join('books', 'books.id_book = borrowings.id_book')
                                                        ->where('student_name', $student['name'])
                                                        ->whereIn('status', ['Borrowed', 'Lost'])
                                                        ->where('return_date <', date('Y-m-d'))
                                                        ->get()
                                                        ->getResultArray();
                                    
                                    // Check if student has uploaded proofs for all overdue loans
                                    $all_have_proof = true;
                                    $has_proof_count = 0;
                                    if (empty($stud_overdues)) {
                                        $all_have_proof = true;
                                    } else {
                                        foreach ($stud_overdues as $od) {
                                            if (empty($od['payment_proof'])) {
                                                $all_have_proof = false;
                                            } else {
                                                $has_proof_count++;
                                            }
                                        }
                                    }
                                ?>
                                <div class="blacklist-simple-tile">
                                    <!-- Left: Profile info -->
                                    <div class="blacklist-tile-left">
                                        <div class="blacklist-avatar-small">
                                            <?= strtoupper(substr($student['name'], 0, 1)) ?>
                                        </div>
                                        <div class="blacklist-student-summary">
                                            <span class="blacklist-student-name-main"><?= esc($student['name']) ?></span>
                                            <span class="blacklist-student-class-sub">Kelas <?= esc($student['class'] ?? 'Siswa') ?> &bull; <?= esc($student['email']) ?></span>
                                        </div>
                                    </div>
                                    
                                    <!-- Center: Overdue summary text -->
                                    <div class="blacklist-tile-center">
                                        <span class="blacklist-viol-text">
                                            <i class="fa-solid fa-triangle-exclamation"></i> 
                                            <?= count($stud_overdues) ?> Buku Terlambat / Hilang
                                        </span>
                                        <?php if ($has_proof_count > 0): ?>
                                            <span class="blacklist-badge-proof-inline">
                                                <i class="fa-solid fa-file-invoice-dollar"></i> <?= $has_proof_count ?> Bukti Pembayaran Terunggah
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <!-- Right: Quick actions -->
                                    <div class="blacklist-tile-right">
                                        <?php if ($all_have_proof): ?>
                                            <a href="<?= base_url('admin/perpustakaan/clear-blacklist/' . $student['id_admin']) ?>" class="blacklist-btn-resolve-simple">
                                                <i class="fa-solid fa-user-check"></i> Pulihkan Akun
                                            </a>
                                        <?php else: ?>
                                            <span class="blacklist-status-waiting-pill">
                                                <i class="fa-solid fa-circle-notch fa-spin"></i> Menunggu Bukti
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-due-container" style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 3rem 1rem; text-align: center; background-color: #ffffff; border: 1px dashed var(--border-color); border-radius: 8px; flex-grow: 1;">
                            <div class="empty-due-icon" style="width: 56px; height: 56px; border-radius: 50%; background-color: rgba(16, 185, 129, 0.08); color: var(--secondary-color); display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; font-size: 1.5rem;">
                                <i class="fa-solid fa-circle-check"></i>
                            </div>
                            <h5 style="font-size: 0.95rem; font-weight: 700; color: var(--dark-color); margin-bottom: 0.25rem;">Tidak Ada Blacklist</h5>
                            <p style="font-size: 0.82rem; color: var(--text-color); margin: 0; max-width: 250px; line-height: 1.4;">Semua siswa memiliki reputasi baik dan mematuhi batas peminjaman.</p>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </section>
<?= $this->endSection() ?>

<?= $this->section('page_js') ?>
    <script src="<?= base_url('assets/js/pages/library.js') ?>"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const dueList = document.querySelector('.due-list');
            const scrollIndicator = document.querySelector('.scroll-indicator');
            if (dueList && scrollIndicator) {
                // Check if the content is actually scrollable
                const isScrollable = dueList.scrollHeight > dueList.clientHeight;
                if (!isScrollable) {
                    scrollIndicator.style.display = 'none';
                }
                
                dueList.addEventListener('scroll', () => {
                    // Hide the indicator if scrolled near the bottom (within 10px)
                    const isAtBottom = dueList.scrollHeight - dueList.scrollTop <= dueList.clientHeight + 10;
                    if (isAtBottom) {
                        scrollIndicator.style.opacity = '0';
                    } else {
                        scrollIndicator.style.opacity = '0.85';
                    }
                });
            }
        });
    </script>
<?= $this->endSection() ?>
