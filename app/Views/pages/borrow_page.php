<?= $this->extend('layout/main') ?>

<?= $this->section('page_css') ?>
<style>
    .borrow-container {
        padding: 1.5rem 0 3rem 0;
        background: radial-gradient(circle at top right, #f8fafc 0%, #eff6ff 100%);
        min-height: calc(100vh - var(--navbar-height));
        display: flex;
        align-items: flex-start;
        position: relative;
        overflow: hidden;
    }

    .borrow-container::before {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        background-image: radial-gradient(rgba(59, 130, 246, 0.04) 1.5px, transparent 1.5px);
        background-size: 24px 24px;
        pointer-events: none;
    }

    .borrow-card {
        background-color: #ffffff;
        border-radius: 24px;
        box-shadow: 0 30px 60px rgba(15, 23, 42, 0.08);
        max-width: 1200px;
        width: 100%;
        margin: 2rem auto;
        border: 1px solid #e2e8f0;
        overflow: visible;
        position: relative;
        z-index: 5;
    }

    /* Premium Overlapping Hero Header */
    .borrow-hero {
        min-height: 160px;
        height: auto;
        background: linear-gradient(135deg, var(--primary-color) 0%, #3b82f6 100%);
        position: relative;
        border-radius: 23px 23px 0 0;
        padding: 1.25rem 2.5rem 2.5rem 2.5rem;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
    }

    .school-badge {
        background-color: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        color: #ffffff;
        font-size: 0.65rem;
        font-weight: 800;
        padding: 0.25rem 0.65rem;
        border-radius: 4px;
        width: fit-content;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 0.5rem;
        font-family: var(--font-heading);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .hero-text {
        text-align: left;
    }

    .hero-text h2 {
        font-size: 1.6rem;
        font-weight: 800;
        color: #ffffff;
        font-family: var(--font-heading);
        margin: 0;
        letter-spacing: -0.5px;
    }

    .hero-text p {
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.85);
        margin: 0.35rem 0 0 0;
        font-weight: 500;
    }

    /* Two-column layout within 1 Card */
    .borrow-card-body {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 2rem;
        padding: 2.5rem;
    }

    .borrow-body-left {
        display: flex;
        flex-direction: column;
        gap: 2rem;
        justify-content: flex-start;
    }

    .borrow-body-right {
        display: flex;
        flex-direction: column;
        margin-top: -65px;
    }

    /* 3D Overlapping Showcase Block */
    .book-overlapping-showcase {
        margin-top: -60px;
        display: flex;
        gap: 1.5rem;
        align-items: flex-start;
        position: relative;
        z-index: 10;
    }

    .overlapping-cover {
        position: relative;
        flex-shrink: 0;
        width: 125px;
        height: 175px;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.25), 0 1px 4px rgba(15, 23, 42, 0.1);
        background-color: #f1f5f9;
        border: 3.5px solid #ffffff;
        transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .book-cover-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .book-badge {
        position: absolute;
        padding: 0.2rem 0.45rem;
        border-radius: 4px;
        font-size: 0.6rem;
        font-weight: 800;
        color: #ffffff;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        text-transform: uppercase;
        font-family: var(--font-heading);
    }

    .category-badge {
        top: 6px;
        left: 6px;
        background-color: var(--primary-color);
    }

    .grade-badge {
        bottom: 6px;
        right: 6px;
        background-color: var(--secondary-color);
    }

    .book-quick-details {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
        text-align: left;
        padding-bottom: 0.25rem;
        flex-grow: 1;
        margin-top: 2.75rem;
    }

    .book-author-pill {
        font-size: 0.72rem;
        font-weight: 800;
        color: var(--primary-color);
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        width: fit-content;
    }

    .overlapping-book-title {
        font-size: 1.3rem;
        font-weight: 850;
        color: var(--dark-color);
        font-family: var(--font-heading);
        margin: 0;
        line-height: 1.25;
        letter-spacing: -0.2px;
    }

    .metadata-row {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 0.2rem;
    }

    .meta-pill {
        background-color: #f1f5f9;
        padding: 0.3rem 0.65rem;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        color: #475569;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }

    .meta-pill.price-pill {
        background-color: #fef2f2;
        color: #ef4444;
    }

    .meta-pill.status-pill {
        background-color: #ecfdf5;
        color: #047857;
    }

    .meta-pill strong {
        font-weight: 800;
    }

    /* Section Badge Title */
    .section-badge-title {
        font-size: 0.95rem;
        font-weight: 800;
        color: var(--dark-color);
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin-bottom: 1.75rem;
        font-family: var(--font-heading);
        display: block;
    }

    /* Rules List Styling */
    .rules-list-container {
        display: flex;
        flex-direction: column;
        gap: 1.15rem;
        margin-top: 1rem;
        text-align: left;
    }

    .rules-list-item {
        display: flex;
        gap: 0.85rem;
        align-items: flex-start;
        padding: 0.25rem 0;
        background-color: transparent;
        border: none;
        border-radius: 0;
    }

    .rule-icon-circle {
        width: auto;
        height: auto;
        background-color: transparent !important;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
        margin-top: 0.15rem;
    }

    .rules-list-item:nth-child(1) .rule-icon-circle {
        color: var(--primary-color);
    }

    .rules-list-item:nth-child(2) .rule-icon-circle {
        color: #10b981;
    }

    .rules-list-item:nth-child(3) .rule-icon-circle {
        color: #d97706;
    }

    .rules-list-item:nth-child(4) .rule-icon-circle {
        color: #ef4444;
    }

    .rule-item-content {
        display: flex;
        flex-direction: column;
        gap: 0.2rem;
        text-align: left;
    }

    .rule-item-title {
        font-size: 0.85rem;
        font-weight: 800;
        color: var(--dark-color);
        font-family: var(--font-heading);
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .rule-item-desc {
        font-size: 0.82rem;
        color: #64748b;
        line-height: 1.45;
        margin: 0;
    }

    .rule-item-desc strong {
        color: var(--dark-color);
        font-weight: 700;
    }

    /* Form Fields Panel */
    .borrow-form-section {
        background-color: #fafbfc;
        border: 1px solid #f1f5f9;
        border-radius: 16px;
        padding: 3rem 1.75rem 1.75rem 1.75rem;
        text-align: left;
        height: 100%;
        box-sizing: border-box;
    }

    .borrow-form {
        display: flex;
        flex-direction: column;
        gap: 1.15rem;
    }

    .form-row-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .borrow-input-group {
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
        position: relative;
    }

    .borrow-input-label {
        font-size: 0.78rem;
        font-weight: 800;
        color: var(--dark-color);
        font-family: var(--font-heading);
        text-align: left;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .borrow-input-wrapper {
        position: relative;
        width: 100%;
    }

    .borrow-input {
        width: 100%;
        padding: 0.7rem 1.15rem 0.7rem 2.25rem !important;
        border: 1.5px solid #e2e8f0 !important;
        background-color: #ffffff !important;
        border-radius: 8px !important;
        font-size: 0.85rem !important;
        outline: none !important;
        transition: all 0.2s ease !important;
        color: #0f172a !important;
        font-family: 'Inter', sans-serif !important;
        box-sizing: border-box !important;
    }

    .borrow-input::placeholder {
        color: #94a3b8;
    }

    .borrow-input:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.08) !important;
    }

    .borrow-input-icon {
        position: absolute;
        left: 0.85rem;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 0.85rem;
        pointer-events: none;
        transition: all 0.2s ease;
    }

    .borrow-input:focus + .borrow-input-icon {
        color: #3b82f6 !important;
    }

    .readonly-input {
        background-color: #f1f5f9 !important;
        color: #475569 !important;
        border-color: #e2e8f0 !important;
        cursor: not-allowed !important;
        font-weight: 600;
    }

    /* Duration Quick Select Pills */
    .duration-selection-wrapper {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .pills-container {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .duration-pill-btn {
        background-color: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 50px;
        padding: 0.45rem 1rem;
        font-size: 0.78rem;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-family: var(--font-heading);
    }

    .duration-pill-btn:hover {
        border-color: var(--primary-color);
        color: var(--primary-color);
        background-color: var(--primary-light);
    }

    .duration-pill-btn.active {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        color: #ffffff;
        box-shadow: 0 6px 15px rgba(30, 58, 138, 0.15);
    }

    /* Action buttons footer layout */
    .form-action-wrapper {
        display: flex;
        justify-content: flex-end;
        margin-top: 0.5rem;
    }

    .borrow-submit-btn {
        background: linear-gradient(135deg, var(--primary-color) 0%, #3b82f6 100%);
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 0.85rem 2rem;
        font-size: 0.9rem;
        font-weight: 700;
        font-family: var(--font-heading);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.6rem;
        box-shadow: 0 4px 12px rgba(26, 86, 219, 0.15);
        transition: all 0.2s ease;
        width: 100%;
    }

    .borrow-submit-btn:hover {
        opacity: 0.95;
        box-shadow: 0 8px 20px rgba(26, 86, 219, 0.25);
        transform: translateY(-2px);
    }

    .borrow-submit-btn:active {
        transform: translateY(1px);
    }

    /* Responsive Design Adjustments */
    @media (max-width: 992px) {
        .borrow-container {
            padding: 1.5rem 0;
        }

        .borrow-card {
            border-radius: 16px;
            margin: 1rem auto;
            max-width: 100%;
        }

        .borrow-body-right {
            margin-top: 0;
        }

        .borrow-hero {
            height: auto;
            min-height: 170px;
            padding: 2rem 1.5rem 4rem 1.5rem;
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        .hero-text h2 {
            font-size: 1.35rem;
        }

        .borrow-card-body {
            grid-template-columns: 1fr;
            padding: 1.5rem;
            gap: 2rem;
        }

        .book-overlapping-showcase {
            flex-direction: column;
            align-items: center;
            text-align: center;
            margin-top: -65px;
            gap: 1.25rem;
        }

        .overlapping-cover {
            width: 120px;
            height: 168px;
        }

        .book-quick-details {
            align-items: center;
            margin-top: 0;
        }

        .overlapping-book-title {
            font-size: 1.25rem;
        }

        .metadata-row {
            justify-content: center;
        }

        /* Rules widgets removed in favor of responsive vertical rules list */

        .borrow-form-section {
            padding: 1.5rem;
        }

        .form-row-grid {
            grid-template-columns: 1fr;
            gap: 1.25rem;
        }

        .form-action-wrapper {
            justify-content: center;
        }

        .borrow-submit-btn {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .pills-container {
            justify-content: center;
        }
        
        .duration-pill-btn {
            width: 100%;
            justify-content: center;
        }
    }

    .borrow-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
        color: #475569;
        font-weight: 700;
        font-size: 0.88rem;
        font-family: var(--font-heading);
        transition: all 0.2s ease;
        padding: 0.5rem 1rem;
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
    }
    .borrow-back-btn:hover {
        color: var(--primary-color) !important;
        border-color: var(--primary-color);
        background-color: var(--primary-light);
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
    $cover = $default_covers[$book['id_book'] % count($default_covers)];
    if (!empty($book['cover_image'])) {
        if (file_exists(FCPATH . $book['cover_image'])) {
            $cover = base_url($book['cover_image']);
        } elseif (file_exists(FCPATH . 'assets/uploads/' . $book['cover_image'])) {
            $cover = base_url('assets/uploads/' . $book['cover_image']);
        }
    }
?>
<div class="borrow-container">
    <div class="container">
        <!-- Navigation Back Button Row -->
        <div style="margin-bottom: 1.25rem; text-align: left; width: 100%;">
            <a href="<?= base_url('perpustakaan') ?>" class="borrow-back-btn">
                <i class="fa-solid fa-chevron-left"></i> Kembali ke Perpustakaan
            </a>
        </div>
        <div class="borrow-card">
            <!-- Header Section (Premium Hero Banner) -->
            <div class="borrow-hero">
                <div class="hero-text">
                    <div class="school-badge">PERPUSTAKAAN DIGITAL</div>
                    <h2>Formulir Peminjaman Buku</h2>
                    <p>SDN CIMUNING III &bull; Ajukan peminjaman secara mandiri dan cepat</p>
                </div>
            </div>

            <!-- Two-Column Grid Content inside 1 Card -->
            <div class="borrow-card-body">
                
                <!-- Left Column: Book Details & Rules -->
                <div class="borrow-body-left">
                    <!-- Overlapping Showcase Section (3D Overlay Book Info) -->
                    <div class="book-overlapping-showcase">
                        <div class="overlapping-cover">
                            <img src="<?= $cover ?>" alt="<?= esc($book['title']) ?>" class="book-cover-img">
                            <span class="book-badge category-badge"><?= esc($book['category']) ?></span>
                            <span class="book-badge grade-badge"><?= esc($book['grade_class']) ?></span>
                        </div>
                        <div class="book-quick-details">
                            <span class="book-author-pill"><i class="fa-solid fa-pen-nib"></i> <?= esc($book['author'] ?? 'Anonim') ?></span>
                            <h3 class="overlapping-book-title"><?= esc($book['title']) ?></h3>
                            <div class="metadata-row">
                                <div class="meta-pill"><i class="fa-solid fa-tag"></i> Register: <strong><?= esc($book_code) ?></strong></div>
                                <div class="meta-pill price-pill"><i class="fa-solid fa-rupiah-sign"></i> Ganti Rugi: <strong>Rp<?= number_format($book['price'], 0, ',', '.') ?></strong></div>
                                <div class="meta-pill status-pill"><i class="fa-solid fa-circle-check"></i> Tersedia</div>
                            </div>
                        </div>
                    </div>

                    <!-- Rules List Section -->
                    <div class="rules-list-container">
                        <div class="rules-list-item">
                            <div class="rule-icon-circle"><i class="fa-solid fa-book-open"></i></div>
                            <div class="rule-item-content">
                                <span class="rule-item-title">Batas Buku</span>
                                <p class="rule-item-desc">Maksimal meminjam <strong>3 buku</strong> secara bersamaan.</p>
                            </div>
                        </div>
                        <div class="rules-list-item">
                            <div class="rule-icon-circle"><i class="fa-solid fa-calendar-check"></i></div>
                            <div class="rule-item-content">
                                <span class="rule-item-title">Batas Waktu</span>
                                <p class="rule-item-desc">Masa pinjam maksimal selama <strong>7 hari</strong> kalender.</p>
                            </div>
                        </div>
                        <div class="rules-list-item">
                            <div class="rule-icon-circle"><i class="fa-solid fa-triangle-exclamation"></i></div>
                            <div class="rule-item-content">
                                <span class="rule-item-title">Denda Telat</span>
                                <p class="rule-item-desc">Keterlambatan didenda flat sebesar <strong>Rp10.000</strong>.</p>
                            </div>
                        </div>
                        <div class="rules-list-item">
                            <div class="rule-icon-circle"><i class="fa-solid fa-hand-holding-heart"></i></div>
                            <div class="rule-item-content">
                                <span class="rule-item-title">Tanggung Jawab</span>
                                <p class="rule-item-desc">Buku hilang/rusak <strong>wajib diganti</strong> sesuai harga. Terlambat > 7 hari otomatis dianggap Hilang/Rusak.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Borrow Form -->
                <div class="borrow-body-right">
                    <div class="borrow-form-section">
                        <div class="section-badge-title">Formulir Peminjaman & Periode</div>
                        <form action="<?= base_url('perpustakaan/borrow-request') ?>" method="POST" class="borrow-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="book_id" value="<?= esc($book['id_book']) ?>">

                            <!-- Field: Student Name (Readonly) -->
                            <div class="borrow-input-group">
                                <label class="borrow-input-label">Nama Lengkap Siswa</label>
                                <div class="borrow-input-wrapper">
                                    <input type="text" class="borrow-input readonly-input" value="<?= esc(session()->get('name') ?? '') ?>" readonly required>
                                    <i class="fa-solid fa-user borrow-input-icon"></i>
                                </div>
                            </div>

                            <!-- Field: Student Class (Readonly) -->
                            <div class="borrow-input-group">
                                <label class="borrow-input-label">Kelas Siswa</label>
                                <div class="borrow-input-wrapper">
                                    <input type="text" class="borrow-input readonly-input" value="<?= esc(session()->get('class') ?? '') ?>" readonly required>
                                    <i class="fa-solid fa-graduation-cap borrow-input-icon"></i>
                                </div>
                            </div>

                            <!-- Dates Grid Row -->
                            <div class="form-row-grid">
                                <!-- Field: Borrow Date (Selectable) -->
                                <div class="borrow-input-group">
                                    <label class="borrow-input-label">Mulai Pinjam</label>
                                    <div class="borrow-input-wrapper">
                                        <input type="text" name="borrow_date" class="borrow-input datepicker" id="borrow_date_picker" value="<?= date('Y-m-d') ?>" readonly required style="background-color: #ffffff !important; cursor: pointer !important;">
                                        <i class="fa-solid fa-calendar-days borrow-input-icon"></i>
                                    </div>
                                </div>

                                <!-- Field: Return Date -->
                                <div class="borrow-input-group">
                                    <label class="borrow-input-label">Batas Kembali</label>
                                    <div class="borrow-input-wrapper">
                                        <input type="text" name="return_date" class="borrow-input datepicker" id="return_date_picker" value="" placeholder="Pilih batas kembali" readonly required style="background-color: #ffffff !important; cursor: pointer !important;">
                                        <i class="fa-solid fa-calendar-check borrow-input-icon"></i>
                                    </div>
                                </div>
                            </div>



                            <!-- Submit Button -->
                            <div class="form-action-wrapper">
                                <button type="submit" class="borrow-submit-btn">
                                    <span>Kirim Permintaan Pinjam</span> <i class="fa-solid fa-paper-plane"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('page_js') ?>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Enforce 0-7 days duration dynamically in Flatpickr calendar
        if (typeof flatpickr !== 'undefined') {
            const borrowInput = document.getElementById('borrow_date_picker');
            const returnInput = document.getElementById('return_date_picker');
            
            if (borrowInput && returnInput) {
                let borrowDateVal = new Date();
                
                const returnPickr = flatpickr(returnInput, {
                    dateFormat: "Y-m-d",
                    disableMobile: true,
                    minDate: borrowDateVal,
                    maxDate: new Date(borrowDateVal.getTime() + 7 * 24 * 60 * 60 * 1000),
                    position: "above"
                });

                const borrowPickr = flatpickr(borrowInput, {
                    dateFormat: "Y-m-d",
                    disableMobile: true,
                    minDate: "today",
                    defaultDate: "today",
                    position: "above",
                    onChange: function(selectedDates, dateStr, instance) {
                        if (selectedDates.length > 0) {
                            const newBorrowDate = selectedDates[0];
                            // Update minDate and maxDate of return picker
                            returnPickr.set('minDate', newBorrowDate);
                            returnPickr.set('maxDate', new Date(newBorrowDate.getTime() + 7 * 24 * 60 * 60 * 1000));
                            
                            if (returnInput.value) {
                                const currentReturnDate = new Date(returnInput.value);
                                if (currentReturnDate < newBorrowDate || currentReturnDate > new Date(newBorrowDate.getTime() + 7 * 24 * 60 * 60 * 1000)) {
                                    returnPickr.clear();
                                }
                            }
                        }
                    }
                });
            }
        }

        // Form Submit Validation Protection
        const borrowForm = document.querySelector('.borrow-form');
        if (borrowForm) {
            borrowForm.addEventListener('submit', (e) => {
                const borrowDateVal = document.getElementById('borrow_date_picker')?.value;
                const returnDateVal = document.getElementById('return_date_picker')?.value;
                
                if (!borrowDateVal || !returnDateVal) {
                    e.preventDefault();
                    if (window.showCustomAlert) {
                        window.showCustomAlert("Harap lengkapi semua tanggal (Tanggal Mulai Pinjam dan Batas Kembali) sebelum mengirim permintaan.", "warning", "Formulir Belum Lengkap");
                    } else {
                        alert("Harap lengkapi semua tanggal (Tanggal Mulai Pinjam dan Batas Kembali) sebelum mengirim permintaan.");
                    }
                }
            });
        }

        // Show PHP validation/business logic error using the Custom Modal Alert
        <?php if (session()->getFlashdata('error')): ?>
            if (window.showCustomAlert) {
                window.showCustomAlert("<?= esc(session()->getFlashdata('error')) ?>", "error", "Gagal Peminjaman");
            } else {
                alert("<?= esc(session()->getFlashdata('error')) ?>");
            }
        <?php endif; ?>
    });
</script>
<?= $this->endSection() ?>
