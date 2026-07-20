<?= $this->extend('layout/main') ?>

<?= $this->section('page_css') ?>
    <link rel="stylesheet" href="<?= base_url('assets/css/pages/library.css?v=' . filemtime(FCPATH . 'assets/css/pages/library.css')) ?>">
    <style>
        /* CSS for simplified Add Book Form */
        .admin-add-book-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 1.75rem 2rem;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.02);
            text-align: left;
        }

        .admin-management-container {
            margin-top: 3rem !important;
            margin-bottom: 2rem !important;
        }

        .admin-management-container + #katalog {
            padding-top: 1rem !important;
        }

        .form-column {
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
        }

        .form-grid-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.85rem;
        }

        @media (max-width: 576px) {
            .form-grid-row {
                grid-template-columns: 1fr;
                gap: 0.85rem;
            }
        }

        .smart-input-group {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
            position: relative;
            text-align: left;
        }

        .smart-input-label {
            font-size: 0.7rem;
            font-weight: 800;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-family: var(--font-heading);
        }

        .smart-input-wrapper {
            position: relative;
            width: 100%;
        }

        .smart-input {
            width: 100%;
            padding: 0.6rem 0.85rem 0.6rem 2rem !important;
            border: 1.5px solid #e2e8f0 !important;
            background-color: #ffffff !important;
            border-radius: 8px !important;
            font-size: 0.82rem !important;
            color: var(--dark-color) !important;
            outline: none !important;
            transition: all 0.2s ease !important;
            box-sizing: border-box !important;
            font-family: var(--font-body) !important;
        }

        .smart-input:focus {
            border-color: var(--primary-color) !important;
            box-shadow: 0 0 0 3px rgba(26, 86, 219, 0.08) !important;
        }

        .smart-input-icon {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.8rem;
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .smart-input:focus + .smart-input-icon {
            color: var(--primary-color);
        }

        .cover-upload-zone {
            border: 2.5px dashed #cbd5e1;
            background-color: #fafbfc;
            border-radius: 10px;
            padding: 1rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.35rem;
            box-sizing: border-box;
            width: 100%;
        }

        .cover-upload-zone:hover {
            border-color: var(--primary-color);
            background-color: #f8fafc;
        }

        .cover-upload-zone.dragover {
            border-color: #10b981;
            background-color: #ecfdf5;
        }

        .cover-upload-zone .cloud-icon {
            font-size: 1.5rem;
            color: #94a3b8;
            transition: color 0.2s ease;
        }

        .cover-upload-zone:hover .cloud-icon {
            color: var(--primary-color);
        }

        .upload-text {
            display: flex;
            flex-direction: column;
            gap: 0.1rem;
        }

        .upload-text span:first-child {
            font-size: 0.78rem;
            font-weight: 700;
            color: #334155;
        }

        .upload-text .upload-subtext {
            font-size: 0.65rem;
            color: #64748b;
        }

        .submit-btn-premium {
            background: linear-gradient(135deg, var(--primary-color) 0%, #3b82f6 100%);
            color: #ffffff !important;
            border: none;
            border-radius: 8px;
            padding: 0.7rem 1.5rem;
            font-size: 0.85rem;
            font-weight: 700;
            font-family: var(--font-heading);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            box-shadow: 0 4px 12px rgba(26, 86, 219, 0.15);
            transition: all 0.2s ease;
            width: 100%;
            box-sizing: border-box;
        }

        .submit-btn-premium:hover {
            opacity: 0.95;
            box-shadow: 0 6px 16px rgba(26, 86, 219, 0.25);
            transform: translateY(-1px);
        }

        .submit-btn-premium:active {
            transform: translateY(0);
        }
    </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <!-- Library Header -->
    <section class="library-header">
        <div class="container">
            <h1>Cari buku disini!</h1>
            <p>Membaca adalah jendela dunia, mari bertualang dengan buku</p>
            <div class="library-header-actions">
                <a href="#katalog" class="btn btn-primary">Pinjam Buku</a>
            </div>
        </div>
    </section>

    <!-- Admin Management Section (Simplified Directly Visible Form Card) -->
    <?php if (!empty($isAdmin)): ?>
        <section class="container admin-management-container">
            <div class="admin-add-book-card">
                <h4 style="margin-bottom: 0.25rem; color: var(--dark-color); display: flex; align-items: center; gap: 0.5rem; font-family: var(--font-heading); font-weight: 800; font-size: 1.25rem;">
                    <i class="fa-solid fa-circle-plus" style="color: var(--primary-color);"></i> Tambah Buku Baru ke Katalog
                </h4>
                <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 1.5rem; font-weight: 500;">Tambahkan buku pelajaran, novel, kamus, atau buku cerita baru ke e-perpustakaan.</p>
                
                <form action="<?= base_url('admin/perpustakaan/add-book') ?>" method="POST" enctype="multipart/form-data" class="form-column">
                    <?= csrf_field() ?>
                    
                    <!-- Row 1: Title & Author -->
                    <div class="form-grid-row">
                        <div class="smart-input-group">
                            <span class="smart-input-label">Judul Buku</span>
                            <div class="smart-input-wrapper">
                                <input type="text" name="title" class="smart-input" placeholder="Masukkan judul buku lengkap" required>
                                <i class="fa-solid fa-book smart-input-icon"></i>
                            </div>
                        </div>
                        <div class="smart-input-group">
                            <span class="smart-input-label">Penulis / Pengarang</span>
                            <div class="smart-input-wrapper">
                                <input type="text" name="author" class="smart-input" placeholder="Nama penulis atau pengarang" required>
                                <i class="fa-solid fa-user-pen smart-input-icon"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Row 2: Category & Grade Class -->
                    <div class="form-grid-row">
                        <div class="smart-input-group">
                            <span class="smart-input-label">Kategori Buku</span>
                            <div class="custom-select-container" style="width: 100%;">
                                <input type="hidden" name="category" id="admin-category-select-input" value="Buku Materi" required>
                                <div class="custom-select-trigger" style="font-size: 0.82rem; padding: 0.6rem 0.85rem; border-radius: 8px; border-width: 1.5px; border-color: #e2e8f0; text-align: left;">Buku Materi</div>
                                <div class="custom-select-options" style="max-height: 150px; width: 100%;">
                                    <div class="custom-select-option selected" data-value="Buku Materi" style="font-size: 0.82rem; padding: 0.5rem 0.75rem;">Buku Materi</div>
                                    <div class="custom-select-option" data-value="Kamus" style="font-size: 0.82rem; padding: 0.5rem 0.75rem;">Kamus</div>
                                    <div class="custom-select-option" data-value="Novel" style="font-size: 0.82rem; padding: 0.5rem 0.75rem;">Novel</div>
                                    <div class="custom-select-option" data-value="Buku Cerita" style="font-size: 0.82rem; padding: 0.5rem 0.75rem;">Buku Cerita</div>
                                </div>
                            </div>
                        </div>
                        <div class="smart-input-group">
                            <span class="smart-input-label">Peruntukan Kelas</span>
                            <div class="smart-input-wrapper">
                                <input type="text" name="grade_class" class="smart-input" placeholder="Contoh: Kelas 3, Kelas 6, Semua" required>
                                <i class="fa-solid fa-graduation-cap smart-input-icon"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Row 3: Price & Qty -->
                    <div class="form-grid-row">
                        <div class="smart-input-group">
                            <span class="smart-input-label">Nilai Buku / Harga (Rp)</span>
                            <div class="smart-input-wrapper">
                                <input type="number" name="price" class="smart-input" placeholder="Harga buku untuk ganti rugi" min="0" required>
                                <i class="fa-solid fa-rupiah-sign smart-input-icon"></i>
                            </div>
                        </div>
                        <div class="smart-input-group">
                            <span class="smart-input-label">Jumlah Inventaris (Qty)</span>
                            <div class="smart-input-wrapper">
                                <input type="number" name="qty" class="smart-input" placeholder="Jumlah salinan fisik buku" min="1" value="1" required>
                                <i class="fa-solid fa-layer-group smart-input-icon"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Row 4: Drag & Drop Media Cover -->
                    <div class="smart-input-group">
                        <span class="smart-input-label">Sampul Gambar (Cover)</span>
                        <div class="cover-upload-zone" id="cover-dropzone">
                            <i class="fa-solid fa-cloud-arrow-up cloud-icon"></i>
                            <div class="upload-text">
                                <span>Seret & lepas berkas cover disini</span>
                                <span class="upload-subtext">atau klik untuk memilih berkas gambar (JPG, PNG, maks. 2MB)</span>
                            </div>
                            <img src="" id="add-book-cover-preview" style="display: none; max-height: 80px; border-radius: 6px; margin-top: 0.5rem; border: 1px solid #cbd5e1;" alt="Preview Cover">
                            <input type="file" name="cover_image" id="add-cover-file" accept="image/*" style="display: none;">
                        </div>
                    </div>

                    <button type="submit" class="submit-btn-premium" style="margin-top: 0.5rem;">
                        <i class="fa-solid fa-circle-check"></i> Tambahkan ke e-Perpustakaan
                    </button>
                </form>
            </div>
        </section>
    <?php endif; ?>

    <!-- Library Catalog Controls & Grid -->
    <section class="section-padding" id="katalog">
        <div class="container">
            <!-- Controls (Tabs + Search) -->
            <div class="library-controls-bar">
                <div class="library-tabs">
                    <button class="lib-tab-btn active" data-category="Buku Materi">Buku Materi</button>
                    <button class="lib-tab-btn" data-category="Kamus">Kamus</button>
                    <button class="lib-tab-btn" data-category="Novel">Novel</button>
                    <button class="lib-tab-btn" data-category="Buku Cerita">Buku Cerita</button>
                </div>
                
                <div class="library-search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="library-search" placeholder="Cari judul buku atau penulis...">
                </div>
            </div>

            <!-- Class Filter (Only for Buku Materi) -->
            <div class="library-class-filter-container show" id="class-filter-container">
                <div class="class-filter-title"><i class="fa-solid fa-filter"></i> Pilih Kelas :</div>
                <div class="class-filter-pills">
                    <button class="class-pill active" data-class="all">Semua Kelas</button>
                    <button class="class-pill" data-class="Kelas 1">Kelas 1</button>
                    <button class="class-pill" data-class="Kelas 2">Kelas 2</button>
                    <button class="class-pill" data-class="Kelas 3">Kelas 3</button>
                    <button class="class-pill" data-class="Kelas 4">Kelas 4</button>
                    <button class="class-pill" data-class="Kelas 5">Kelas 5</button>
                    <button class="class-pill" data-class="Kelas 6">Kelas 6</button>
                    <button class="class-pill" data-class="Lainnya">Lainnya</button>
                </div>
            </div>

            <!-- Books Grid (Populated dynamically via List Virtualization in library.js) -->
            <div class="library-books-grid" id="books-grid-container">
            </div>

            <!-- Virtualization Data Seed -->
            <?php 
                $default_covers = [
                    'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?q=80&w=400',
                    'https://images.unsplash.com/photo-1532012197267-da84d127e765?q=80&w=400',
                    'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?q=80&w=400',
                    'https://images.unsplash.com/photo-1512820790803-83ca734da794?q=80&w=400'
                ];
                $books_with_covers = [];
                foreach ($books as $index => $book) {
                    $cover = $default_covers[$index % count($default_covers)];
                    $cover_path = $book['cover_image'] ?? '';
                    if (!empty($cover_path)) {
                        if (strpos($cover_path, 'http') === 0) {
                            $cover = $cover_path;
                        } elseif (strpos($cover_path, 'assets/') === 0) {
                            $cover = base_url($cover_path);
                        } else {
                            $cover = base_url('assets/uploads/' . $cover_path);
                        }
                    }
                    $book['computed_cover'] = $cover;
                    $book['book_code'] = 'B-' . str_pad($book['id_book'], 3, '0', STR_PAD_LEFT);
                    $books_with_covers[] = $book;
                }
            ?>
            <script>
                window.allBooksData = <?= json_encode($books_with_covers) ?>;
                window.isLoggedIn = <?= session()->get('isLoggedIn') ? 'true' : 'false' ?>;
                window.sessionRole = '<?= esc(session()->get('role') ?? '') ?>';
                window.isAdmin = <?= !empty($isAdmin) ? 'true' : 'false' ?>;
                window.siteBaseUrl = '<?= base_url() ?>';
            </script>
            
            <!-- Pagination (Visual Placeholder) -->
            <div class="library-pagination">
                <div class="page-num active">1</div>
                <div class="page-num">2</div>
                <div class="page-num"><i class="fa-solid fa-chevron-right"></i></div>
            </div>
        </div>
    </section>

    <!-- Custom Delete Confirmation Modal -->
    <div id="delete-confirm-modal" class="lib-modal" style="display: none; align-items: center; justify-content: center;">
        <div class="lib-modal-content" style="padding: 2.5rem; border-radius: 20px; max-width: 400px; text-align: center;">
            <span class="lib-modal-close" id="close-delete-modal">&times;</span>
            <div style="color: #ef4444; font-size: 3rem; margin-bottom: 1rem;">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <h3 style="margin-bottom: 0.5rem; font-family: var(--font-heading); font-weight: 700; color: var(--dark-color);">Hapus Buku</h3>
            <p style="font-size: 0.9rem; color: #text-color; margin-bottom: 1.5rem;">Apakah Anda yakin ingin menghapus buku <strong id="delete-book-title"></strong>? Tindakan ini tidak dapat dibatalkan.</p>
            <div style="display: flex; gap: 0.75rem; justify-content: center;">
                <button id="cancel-delete-btn" class="btn" style="background-color: #f1f5f9 !important; border: 1px solid #e2e8f0 !important; color: #475569 !important; padding: 0.6rem 1.25rem; font-weight: 600; border-radius: 8px; cursor: pointer;">Batal</button>
                <a id="confirm-delete-link" href="#" class="btn btn-danger" style="background-color: #ef4444; border-color: #ef4444; color: #ffffff; padding: 0.6rem 1.25rem; font-weight: 600; border-radius: 8px; text-decoration: none;">Hapus</a>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>

<?= $this->section('page_js') ?>
    <script src="<?= base_url('assets/js/pages/library.js') ?>?v=<?= time() ?>"></script>
    <?php if (!empty($isAdmin)): ?>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Drag and Drop & FileReader Logics
            const dropzone = document.getElementById('cover-dropzone');
            const fileInput = document.getElementById('add-cover-file');
            const previewImg = document.getElementById('add-book-cover-preview');
            
            if (dropzone && fileInput) {
                dropzone.addEventListener('click', () => fileInput.click());
                
                dropzone.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    dropzone.classList.add('dragover');
                });
                
                dropzone.addEventListener('dragleave', () => {
                    dropzone.classList.remove('dragover');
                });
                
                dropzone.addEventListener('drop', (e) => {
                    e.preventDefault();
                    dropzone.classList.remove('dragover');
                    
                    if (e.dataTransfer.files.length) {
                        fileInput.files = e.dataTransfer.files;
                        handleCoverSelect(e.dataTransfer.files[0]);
                    }
                });
                
                fileInput.addEventListener('change', (e) => {
                    if (e.target.files.length) {
                        handleCoverSelect(e.target.files[0]);
                    }
                });
            }
            
            function handleCoverSelect(file) {
                if (file && file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        if (previewImg) {
                            previewImg.src = e.target.result;
                            previewImg.style.display = 'block';
                        }
                    };
                    reader.readAsDataURL(file);
                    
                    // Update dropzone UI
                    const uploadText = dropzone.querySelector('.upload-text span:first-child');
                    const uploadSub = dropzone.querySelector('.upload-subtext');
                    const cloudIcon = dropzone.querySelector('.cloud-icon');
                    if (uploadText) uploadText.textContent = file.name;
                    if (uploadSub) uploadSub.textContent = `Ukuran: ${(file.size / 1024 / 1024).toFixed(2)} MB - Siap`;
                    if (cloudIcon) {
                        cloudIcon.className = 'fa-solid fa-circle-check';
                        cloudIcon.style.color = '#10b981';
                    }
                }
            }
        });
    </script>
    <?php endif; ?>
<?= $this->endSection() ?>
