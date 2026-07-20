<?= $this->extend('layout/main') ?>

<?= $this->section('page_css') ?>
<style>
    .detail-container {
        padding: 3rem 0;
        background: radial-gradient(circle at top right, #f8fafc 0%, #eff6ff 100%);
        min-height: calc(100vh - var(--navbar-height));
        position: relative;
        box-sizing: border-box;
    }

    .detail-container::before {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        background-image: radial-gradient(rgba(59, 130, 246, 0.02) 1.5px, transparent 1.5px);
        background-size: 24px 24px;
        pointer-events: none;
    }

    .detail-wrapper-box {
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    /* Back Button Perfect Alignment */
    .back-btn-wrapper {
        margin-bottom: 1.5rem;
        display: flex;
        justify-content: flex-start;
    }

    .borrow-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        text-decoration: none;
        color: #475569;
        font-weight: 700;
        font-size: 0.88rem;
        font-family: var(--font-heading);
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        padding: 0.6rem 1.25rem;
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 2px 5px rgba(15, 23, 42, 0.02);
    }

    .borrow-back-btn:hover {
        color: var(--primary-color) !important;
        border-color: var(--primary-color);
    }

    /* Premium Detail Card */
    .detail-card {
        background-color: #ffffff;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(15, 23, 42, 0.05);
        border: 1px solid #e2e8f0;
        overflow: hidden;
        position: relative;
        z-index: 5;
    }

    .detail-hero {
        background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
        padding: 2rem 2.5rem;
        color: #ffffff;
        position: relative;
        text-align: left;
    }

    .school-badge {
        background-color: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        color: #ffffff;
        font-size: 0.65rem;
        font-weight: 800;
        padding: 0.25rem 0.75rem;
        border-radius: 6px;
        width: fit-content;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 0.75rem;
        font-family: var(--font-heading);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .detail-hero h2 {
        font-size: 1.75rem;
        font-weight: 850;
        color: #ffffff !important;
        font-family: var(--font-heading);
        margin: 0;
        letter-spacing: -0.02em;
        line-height: 1.2;
    }

    .detail-hero p {
        font-size: 0.88rem;
        color: rgba(255, 255, 255, 0.85);
        margin: 0.5rem 0 0 0;
        font-weight: 500;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 2rem;
        padding: 2.5rem;
    }

    @media (max-width: 992px) {
        .detail-grid {
            grid-template-columns: 1fr;
            padding: 1.5rem;
            gap: 1.5rem;
        }
    }

    /* Sub-panels */
    .detail-panel {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 1.5rem;
        text-align: left;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.01);
    }

    .detail-panel:last-child {
        margin-bottom: 0;
    }

    .detail-panel-title {
        font-size: 0.85rem;
        font-weight: 800;
        color: var(--primary-color);
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin-bottom: 1.25rem;
        font-family: var(--font-heading);
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .detail-row-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.65rem 0;
        border-bottom: 1px solid #f8fafc;
    }

    .detail-row-item:last-child {
        border-bottom: none;
    }

    .detail-row-label {
        font-size: 0.85rem;
        color: #64748b;
        font-weight: 600;
    }

    .detail-row-value {
        font-size: 0.9rem;
        font-weight: 750;
        color: var(--dark-color);
        text-align: right;
        max-width: 60%;
    }

    /* Book Info specific */
    .book-detail-wrapper {
        display: flex;
        gap: 1.25rem;
        align-items: center;
        margin-bottom: 1.25rem;
        background: #f8fafc;
        padding: 1rem;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }

    .book-detail-cover {
        width: 65px;
        height: 90px;
        border-radius: 8px;
        object-fit: cover;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
        border: 2px solid #ffffff;
        background-color: #f1f5f9;
        flex-shrink: 0;
    }

    .book-detail-meta {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
        text-align: left;
    }

    .book-detail-title {
        font-size: 1.05rem;
        font-weight: 850;
        color: var(--dark-color);
        font-family: var(--font-heading);
        margin: 0;
        line-height: 1.3;
    }

    .book-detail-author {
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--primary-color);
    }

    /* Badges */
    .admin-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.3rem 0.75rem;
        border-radius: 50px;
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        width: fit-content;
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

    /* Action Control Bar */
    .action-control-bar {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 1rem;
        padding: 1.5rem 2.5rem;
        background-color: #fafbfc;
        border-top: 1px solid #e2e8f0;
        flex-wrap: wrap;
    }

    @media (max-width: 768px) {
        .action-control-bar {
            padding: 1.25rem 1.5rem;
            justify-content: center;
            flex-direction: column;
            gap: 0.75rem;
        }
        
        .action-control-bar .btn, 
        .action-control-bar a,
        .action-control-bar button {
            width: 100% !important;
            text-align: center;
            justify-content: center;
            box-sizing: border-box;
        }
    }

    .btn-action-premium {
        border-radius: 10px;
        padding: 0.75rem 1.5rem;
        font-size: 0.85rem;
        font-weight: 800;
        font-family: var(--font-heading);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        text-decoration: none;
        transition: all 0.2s ease;
        border: none;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    .btn-approve {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        color: #ffffff !important;
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.2);
    }

    .btn-approve:hover {
        opacity: 0.95;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.3);
    }

    .btn-reject {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: #ffffff !important;
        box-shadow: 0 4px 15px rgba(220, 38, 38, 0.2);
    }

    .btn-reject:hover {
        opacity: 0.95;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(220, 38, 38, 0.3);
    }

    .btn-secondary-custom {
        background-color: #ffffff;
        color: #475569 !important;
        border: 1px solid #cbd5e1;
    }

    .btn-secondary-custom:hover {
        background-color: #f8fafc;
        border-color: #94a3b8;
        transform: translateY(-1px);
    }

    /* Verification Status Banner */
    .status-text-banner {
        width: 100%;
        padding: 0.85rem 1.25rem;
        border-radius: 12px;
        font-size: 0.82rem;
        font-weight: 750;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-sizing: border-box;
        text-align: left;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
    // Dynamic cover image resolution
    $default_covers = [
        'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?q=80&w=400',
        'https://images.unsplash.com/photo-1532012197267-da84d127e765?q=80&w=400',
        'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?q=80&w=400',
        'https://images.unsplash.com/photo-1512820790803-83ca734da794?q=80&w=400'
    ];
    $cover = $default_covers[$borrow['id_book'] % count($default_covers)];
    if (!empty($borrow['book_cover'])) {
        if (file_exists(FCPATH . $borrow['book_cover'])) {
            $cover = base_url($borrow['book_cover']);
        } elseif (file_exists(FCPATH . 'assets/uploads/' . $borrow['book_cover'])) {
            $cover = base_url('assets/uploads/' . $borrow['book_cover']);
        }
    }
?>
<div class="detail-container">
    <div class="detail-wrapper-box">
        
        <!-- Navigation Back Button Row -->
        <div class="back-btn-wrapper">
            <a href="<?= base_url('admin/peminjaman') ?>" class="borrow-back-btn">
                <i class="fa-solid fa-chevron-left"></i> Kembali ke Kelola Peminjaman
            </a>
        </div>

        <div class="detail-card">
            <!-- Hero Header Section -->
            <div class="detail-hero">
                <div class="school-badge">ADMINISTRASI PERPUSTAKAAN</div>
                <h2>Rincian Transaksi Peminjaman</h2>
                <p>ID Transaksi: <strong>#TRX-<?= esc($borrow['id_borrowing']) ?></strong> &bull; Kelola jadwal, verifikasi denda, dan permohonan peminjaman buku.</p>
            </div>

            <!-- Content Grid Layout -->
            <div class="detail-grid">
                
                <!-- Left Column: Student & Book Information -->
                <div>
                    <!-- Student Panel -->
                    <div class="detail-panel">
                        <div class="detail-panel-title">
                            <i class="fa-solid fa-user-graduate"></i> Informasi Peminjam
                        </div>
                        <div class="detail-row-item">
                            <span class="detail-row-label">Nama Siswa</span>
                            <span class="detail-row-value"><?= esc($borrow['student_name']) ?></span>
                        </div>
                        <div class="detail-row-item">
                            <span class="detail-row-label">Kelas</span>
                            <span class="detail-row-value"><?= esc($borrow['student_class']) ?></span>
                        </div>
                    </div>

                    <!-- Book Panel -->
                    <div class="detail-panel" style="margin-bottom: 0;">
                        <div class="detail-panel-title">
                            <i class="fa-solid fa-book"></i> Informasi Buku
                        </div>
                        
                        <div class="book-detail-wrapper">
                            <img src="<?= $cover ?>" alt="<?= esc($borrow['book_title']) ?>" class="book-detail-cover">
                            <div class="book-detail-meta">
                                <h4 class="book-detail-title"><?= esc($borrow['book_title']) ?></h4>
                                <span class="book-detail-author">Karya: <?= esc($borrow['book_author'] ?? 'Anonim') ?></span>
                                <div style="display: flex; gap: 0.35rem; margin-top: 0.25rem;">
                                    <span style="font-size: 0.65rem; padding: 0.1rem 0.35rem; background-color: #eff6ff; color: var(--primary-color); border-radius: 4px; font-weight: 700;"><?= esc($borrow['book_category'] ?? 'Katalog') ?></span>
                                    <span style="font-size: 0.65rem; padding: 0.1rem 0.35rem; background-color: #f1f5f9; color: #475569; border-radius: 4px; font-weight: 700;">ID: B-<?= str_pad($borrow['id_book'], 3, '0', STR_PAD_LEFT) ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="detail-row-item">
                            <span class="detail-row-label">Harga Buku (Ganti Rugi)</span>
                            <span class="detail-row-value" style="color: #ef4444;">Rp<?= number_format($borrow['book_price'], 0, ',', '.') ?></span>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Status, Fines & Payments -->
                <div>
                    <!-- Status & Schedule Panel -->
                    <div class="detail-panel">
                        <div class="detail-panel-title">
                            <i class="fa-solid fa-clock"></i> Status & Jadwal Peminjaman
                        </div>
                        <div class="detail-row-item">
                            <span class="detail-row-label">Status</span>
                            <span class="detail-row-value">
                                <span class="admin-badge admin-badge-<?= strtolower($borrow['status']) ?>">
                                    <?= $borrow['status'] === 'Borrowed' ? 'Dipinjam' : ($borrow['status'] === 'Returned' ? 'Kembali' : ($borrow['status'] === 'Lost' ? 'Buku Hilang' : $borrow['status'])) ?>
                                </span>
                            </span>
                        </div>
                        <div class="detail-row-item">
                            <span class="detail-row-label">Tanggal Mulai Pinjam</span>
                            <span class="detail-row-value"><?= date('d M Y', strtotime($borrow['borrow_date'])) ?></span>
                        </div>
                        <div class="detail-row-item">
                            <span class="detail-row-label">Batas Kembali</span>
                            <span class="detail-row-value"><?= date('d M Y', strtotime($borrow['return_date'])) ?></span>
                        </div>
                        <?php if ($borrow['status'] === 'Returned' && !empty($borrow['returned_date'])): ?>
                            <div class="detail-row-item">
                                <span class="detail-row-label">Tanggal Dikembalikan</span>
                                <span class="detail-row-value" style="color: #059669;"><?= date('d M Y', strtotime($borrow['returned_date'])) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Fines & Sanksi Panel -->
                    <?php 
                        $showFineSection = ($borrow['late_days'] > 0 || $borrow['status'] === 'Returned' || $borrow['status'] === 'Lost');
                    ?>
                    <?php if ($showFineSection || !empty($borrow['payment_proof']) || !empty($processed_by)): ?>
                        <div class="detail-panel" style="margin-bottom: 0; <?= $showFineSection ? 'border: 1px solid #fee2e2; background-color: #fffafb;' : '' ?>">
                            <div class="detail-panel-title" style="border-bottom-color: <?= $showFineSection ? '#fee2e2' : '#f1f5f9' ?>; color: <?= $showFineSection ? '#ef4444' : 'var(--primary-color)' ?>;">
                                <i class="fa-solid <?= $showFineSection ? 'fa-triangle-exclamation' : 'fa-receipt' ?>"></i> Sanksi & Pembayaran Denda
                            </div>
                            
                            <?php if ($showFineSection): ?>
                                <div class="detail-row-item">
                                    <span class="detail-row-label">Keterlambatan</span>
                                    <span class="detail-row-value" style="color: #ef4444;"><?= esc($borrow['late_days']) ?> Hari</span>
                                </div>
                                <div class="detail-row-item">
                                    <span class="detail-row-label">Jumlah Denda</span>
                                    <span class="detail-row-value" style="color: #ef4444; font-weight: 800;">
                                        Rp<?= number_format($borrow['calculated_fine'], 0, ',', '.') ?>
                                        <?= $borrow['status'] === 'Returned' && $borrow['calculated_fine'] > 0 ? ' [Lunas]' : '' ?>
                                    </span>
                                </div>
                            <?php endif; ?>

                            <!-- Payment Proof Image section -->
                            <?php if (!empty($borrow['payment_proof'])): ?>
                                <div style="display: flex; align-items: center; gap: 1rem; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 10px; margin-top: 1rem; background-color: #ffffff; text-align: left;">
                                    <a href="<?= base_url($borrow['payment_proof']) ?>" target="_blank" title="Klik untuk memperbesar gambar" style="flex-shrink: 0; display: block; line-height: 0; position: relative; border-radius: 8px; overflow: hidden;">
                                        <img src="<?= base_url($borrow['payment_proof']) ?>" alt="Bukti" style="width: 50px; height: 50px; object-fit: cover; transition: transform 0.2s ease;">
                                    </a>
                                    <div style="display: flex; flex-direction: column; gap: 0.15rem;">
                                        <span style="font-size: 0.75rem; color: #64748b; font-weight: 600;">Pembayaran via Transfer</span>
                                        <span style="font-size: 0.8rem; font-weight: 800; color: <?= (int)$borrow['is_verified'] === 1 ? '#059669' : '#d97706' ?>;">
                                            <?= (int)$borrow['is_verified'] === 1 ? '<i class="fa-solid fa-circle-check"></i> Terverifikasi' : '<i class="fa-regular fa-clock"></i> Menunggu Verifikasi' ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Officer Log -->
                            <?php if (!empty($processed_by)): ?>
                                <div style="margin-top: 0.85rem; padding-top: 0.65rem; border-top: 1px dashed #e2e8f0; font-size: 0.75rem; color: #64748b; display: flex; align-items: center; gap: 0.35rem;">
                                    <i class="fa-solid fa-user-shield"></i>
                                    <span>Petugas Pengolah: <strong><?= esc($processed_by) ?></strong></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

            </div>

            <!-- Card Control Footer Actions Bar -->
            <div class="action-control-bar">
                <?php
                    $isLate = $borrow['late_days'] > 0;
                ?>
                <?php if ($borrow['status'] === 'Borrowed' || $borrow['status'] === 'Lost'): ?>
                    <?php if ($isLate): ?>
                        <?php if ($borrow['payment_proof']): ?>
                            <a href="<?= base_url('admin/perpustakaan/verify-payment/' . $borrow['id_borrowing']) ?>" class="btn-action-premium btn-approve">
                                <i class="fa-solid fa-circle-check"></i> Verifikasi Pembayaran Denda
                            </a>
                        <?php else: ?>
                            <div class="status-text-banner" style="color: #dc2626; background-color: #fef2f2; border: 1px solid #fee2e2;">
                                <i class="fa-solid fa-circle-exclamation"></i> Menunggu siswa mengunggah bukti pembayaran denda keterlambatan / ganti rugi buku.
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="<?= base_url('admin/perpustakaan/update-status/' . $borrow['id_borrowing'] . '/Returned') ?>" class="btn-action-premium btn-secondary-custom">
                            <i class="fa-solid fa-arrow-rotate-left"></i> Kembalikan Buku
                        </a>
                    <?php endif; ?>
                <?php elseif ($borrow['status'] === 'Pending'): ?>
                    <a href="<?= base_url('admin/perpustakaan/update-status/' . $borrow['id_borrowing'] . '/Borrowed') ?>" class="btn-action-premium btn-approve">
                        <i class="fa-solid fa-check"></i> Setujui Peminjaman
                    </a>
                    <a href="<?= base_url('admin/perpustakaan/update-status/' . $borrow['id_borrowing'] . '/Returned') ?>" class="btn-action-premium btn-reject">
                        <i class="fa-solid fa-xmark"></i> Tolak Permintaan
                    </a>
                <?php else: ?>
                    <div class="status-text-banner" style="color: #059669; background-color: #ecfdf5; border: 1px solid #a7f3d0; margin-right: auto;">
                        <i class="fa-solid fa-circle-check"></i> Transaksi telah selesai. Buku telah dikembalikan dalam kondisi baik.
                    </div>
                <?php endif; ?>
                
                <a href="<?= base_url('admin/peminjaman') ?>" class="btn-action-premium btn-secondary-custom">Tutup</a>
            </div>
        </div>

    </div>
</div>
<?= $this->endSection() ?>
