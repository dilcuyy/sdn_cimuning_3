<?= $this->extend('layout/main') ?>

<?= $this->section('page_css') ?>
<style>
    .edit-book-container {
        padding: 0.75rem 0 3.5rem 0;
        background-color: #f8fafc;
        background-image: radial-gradient(circle at 10% 20%, rgba(30, 58, 138, 0.03) 0%, transparent 40%),
                          radial-gradient(circle at 90% 80%, rgba(217, 119, 6, 0.03) 0%, transparent 40%);
        min-height: calc(100vh - var(--navbar-height));
        position: relative;
        box-sizing: border-box;
    }

    .edit-navigation-row {
        display: flex;
        align-items: center;
        margin: 0 auto 0.75rem auto;
        max-width: 800px;
        width: 100%;
        box-sizing: border-box;
    }

    .edit-back-btn {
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

    .edit-back-btn:hover {
        color: var(--primary-color);
        border-color: var(--primary-color);
        background-color: var(--primary-light);
    }

    /* Master Card */
    /* Master Card */
    .edit-workspace-card {
        display: block;
        max-width: 800px;
        margin: 0 auto;
        border-radius: 20px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04), 0 1px 3px rgba(15, 23, 42, 0.02);
        border: 1px solid #e2e8f0;
        width: 100%;
        box-sizing: border-box;
    }

    /* Right Column: Edit Form */
    .workspace-form-body {
        padding: 3.5rem 3rem;
        background: #ffffff;
        display: flex;
        flex-direction: column;
        gap: 2rem;
        box-sizing: border-box;
        text-align: left;
    }

    .form-section-header {
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 1.25rem;
        margin-bottom: 0.5rem;
    }

    .form-section-title h3 {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--dark-color);
        font-family: var(--font-heading);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .edit-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        width: 100%;
        box-sizing: border-box;
    }

    .form-field-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .form-field-group.full-width {
        grid-column: 1 / -1;
    }

    .form-field-label {
        font-size: 0.72rem;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-family: var(--font-heading);
    }

    .form-input-wrapper {
        position: relative;
        width: 100%;
    }

    .form-input-field {
        width: 100%;
        padding: 0.75rem 1rem 0.75rem 2.5rem !important;
        border: 1.5px solid #e2e8f0 !important;
        background-color: #ffffff !important;
        border-radius: 8px !important;
        font-size: 0.85rem !important;
        outline: none !important;
        transition: all 0.2s ease !important;
        color: #0f172a !important;
        font-family: var(--font-body) !important;
        box-sizing: border-box !important;
    }

    .form-input-field:focus {
        border-color: var(--primary-color) !important;
        box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.08) !important;
    }

    .input-icon {
        position: absolute;
        left: 0.9rem;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 0.85rem;
        pointer-events: none;
        transition: color 0.2s ease;
    }

    .form-input-field:focus + .input-icon {
        color: var(--primary-color) !important;
    }

    /* Custom select style for category */
    .custom-select-container {
        position: relative;
        width: 100%;
    }

    .custom-select-trigger {
        position: relative;
        width: 100%;
        padding: 0.75rem 1rem 0.75rem 2.5rem !important;
        border: 1.5px solid #e2e8f0;
        background-color: #ffffff;
        border-radius: 8px;
        font-size: 0.85rem;
        color: #0f172a;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-sizing: border-box;
        transition: all 0.2s ease;
    }

    .custom-select-trigger::after {
        content: '\f078';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        font-size: 0.75rem;
        color: #94a3b8;
        transition: transform 0.2s ease;
    }

    .custom-select-container.active .custom-select-trigger::after {
        transform: rotate(180deg);
    }

    .custom-select-container.active .custom-select-trigger {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.08);
    }

    .custom-select-options {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        z-index: 100;
        margin-top: 0.25rem;
        overflow: hidden;
        box-sizing: border-box;
    }

    .custom-select-options.active {
        display: block;
        animation: dropdownSlideIn 0.2s ease forwards;
    }

    @keyframes dropdownSlideIn {
        from { opacity: 0; transform: translateY(-5px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .custom-select-option {
        padding: 0.75rem 1.25rem;
        cursor: pointer;
        font-size: 0.85rem;
        color: #334155;
        transition: all 0.15s ease;
        text-align: left;
    }

    .custom-select-option:hover {
        background-color: #f1f5f9;
        color: var(--primary-color);
    }

    .custom-select-option.selected {
        background-color: var(--primary-light);
        color: var(--primary-color);
        font-weight: 700;
    }

    /* Drag & Drop Cover Upload Zone */
    .cover-upload-zone {
        border: 2.5px dashed #cbd5e1;
        background-color: #fafbfc;
        border-radius: 10px;
        padding: 1.25rem;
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

    /* Actions Layout */
    .form-actions-row {
        grid-column: 1 / -1;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        margin-top: 0.75rem;
    }

    .btn-submit-action {
        background: linear-gradient(135deg, var(--primary-color) 0%, #3b82f6 100%);
        color: #ffffff !important;
        border: none;
        border-radius: 8px;
        padding: 0.85rem;
        font-size: 0.9rem;
        font-weight: 700;
        font-family: var(--font-heading);
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(26, 86, 219, 0.15);
        transition: all 0.2s ease;
        width: 100%;
        text-align: center;
    }

    .btn-submit-action:hover {
        opacity: 0.95;
        box-shadow: 0 6px 16px rgba(26, 86, 219, 0.25);
        transform: translateY(-1px);
    }

    .btn-submit-action:active {
        transform: translateY(0);
    }

    .form-secondary-actions {
        display: flex;
        gap: 1rem;
        width: 100%;
    }

    .btn-cancel-action {
        flex: 1;
        text-align: center;
        background-color: #ffffff;
        border: 1.5px solid #cbd5e1;
        color: #475569;
        border-radius: 8px;
        padding: 0.8rem 0;
        font-weight: 700;
        font-family: var(--font-heading);
        text-decoration: none;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-cancel-action:hover {
        background-color: #f8fafc;
        border-color: #94a3b8;
        color: #0f172a;
    }

    .btn-delete-action {
        flex: 1;
        background-color: #fef2f2;
        border: 1.5px solid #fee2e2;
        color: #ef4444;
        border-radius: 8px;
        padding: 0.8rem 0;
        font-weight: 700;
        font-family: var(--font-heading);
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
    }

    .btn-delete-action:hover {
        background-color: #fee2e2;
        border-color: #fca5a5;
        color: #dc2626;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.08);
    }

    /* Modal Styling */
    .btn-outline-custom {
        background-color: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        color: #475569 !important;
        transition: all 0.2s ease !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
    }

    .btn-outline-custom:hover {
        background-color: #f8fafc !important;
        border-color: #94a3b8 !important;
        color: #0f172a !important;
    }

    .btn-danger-custom {
        background-color: #ef4444 !important;
        border: 1px solid #ef4444 !important;
        color: #ffffff !important;
        transition: all 0.2s ease !important;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        text-decoration: none;
    }

    .btn-danger-custom:hover {
        background-color: #dc2626 !important;
        border-color: #dc2626 !important;
    }

    /* Responsiveness */
    @media (max-width: 992px) {
        .workspace-form-body {
            padding: 2.5rem 2rem;
        }
    }

    @media (max-width: 768px) {
        .edit-book-container {
            padding: 0.75rem 0 2rem 0;
        }

        .edit-navigation-row {
            margin-bottom: 0.75rem;
        }

        .edit-form-grid {
            grid-template-columns: 1fr;
            gap: 1.25rem;
        }

        .workspace-form-body {
            padding: 2rem 1.25rem;
            gap: 1.5rem;
        }
        
        .form-secondary-actions {
            flex-direction: column;
            gap: 0.75rem;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php 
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
<div class="edit-book-container">
    <div class="container">
        <!-- Navigation Breadcrumbs Row -->
        <div class="edit-navigation-row">
            <a href="<?= base_url('admin/perpustakaan') ?>" class="edit-back-btn">
                <i class="fa-solid fa-chevron-left"></i> Kembali ke Perpustakaan
            </a>
        </div>

        <!-- Unified Workspace Card -->
        <div class="edit-workspace-card">
            <!-- Edit Form -->
            <div class="workspace-form-body">
                <div class="form-section-header">
                    <div class="form-section-title">
                        <h3><i class="fa-solid fa-pen-to-square" style="color: var(--primary-color);"></i> Ubah Informasi Buku</h3>
                    </div>
                </div>

                <form action="<?= base_url('admin/perpustakaan/update/' . $book['id_book']) ?>" method="POST" enctype="multipart/form-data" class="edit-form-grid">
                    <?= csrf_field() ?>

                    <!-- Judul Buku (Full width) -->
                    <div class="form-field-group full-width">
                        <label class="form-field-label">Judul Buku</label>
                        <div class="form-input-wrapper">
                            <input type="text" name="title" class="form-input-field" placeholder="Masukkan judul buku" value="<?= esc($book['title']) ?>" required>
                            <i class="fa-solid fa-book input-icon"></i>
                        </div>
                    </div>

                    <!-- Penulis & Kelas -->
                    <div class="form-field-group">
                        <label class="form-field-label">Penulis / Pengarang</label>
                        <div class="form-input-wrapper">
                            <input type="text" name="author" class="form-input-field" placeholder="Masukkan nama pengarang" value="<?= esc($book['author'] ?? '') ?>" required>
                            <i class="fa-solid fa-user-pen input-icon"></i>
                        </div>
                    </div>

                    <div class="form-field-group">
                        <label class="form-field-label">Peruntukan Kelas</label>
                        <div class="form-input-wrapper">
                            <input type="text" name="grade_class" class="form-input-field" placeholder="Contoh: Kelas 3" value="<?= esc($book['grade_class']) ?>" required>
                            <i class="fa-solid fa-graduation-cap input-icon"></i>
                        </div>
                    </div>

                    <!-- Kategori & Harga -->
                    <div class="form-field-group">
                        <label class="form-field-label">Kategori Buku</label>
                        <div class="custom-select-container">
                            <input type="hidden" name="category" id="edit-category-input" value="<?= esc($book['category']) ?>" required>
                            <div class="custom-select-trigger" id="categoryTrigger">
                                <i class="fa-solid fa-list input-icon" style="margin-right: 0.65rem;"></i>
                                <span id="triggerText"><?= esc($book['category']) ?></span>
                            </div>
                            <div class="custom-select-options" id="categoryOptions">
                                <div class="custom-select-option <?= $book['category'] === 'Buku Materi' ? 'selected' : '' ?>" data-value="Buku Materi">Buku Materi</div>
                                <div class="custom-select-option <?= $book['category'] === 'Kamus' ? 'selected' : '' ?>" data-value="Kamus">Kamus</div>
                                <div class="custom-select-option <?= $book['category'] === 'Novel' ? 'selected' : '' ?>" data-value="Novel">Novel</div>
                                <div class="custom-select-option <?= $book['category'] === 'Buku Cerita' ? 'selected' : '' ?>" data-value="Buku Cerita">Buku Cerita</div>
                            </div>
                        </div>
                    </div>

                    <div class="form-field-group">
                        <label class="form-field-label">Harga Buku (Dasar Denda)</label>
                        <div class="form-input-wrapper">
                            <input type="number" name="price" class="form-input-field" placeholder="Masukkan harga buku" value="<?= esc($book['price']) ?>" min="0" required>
                            <i class="fa-solid fa-rupiah-sign input-icon"></i>
                        </div>
                    </div>

                    <!-- Stok & Sampul -->
                    <div class="form-field-group">
                        <label class="form-field-label">Jumlah Salinan Buku (Stok Qty)</label>
                        <div class="form-input-wrapper">
                            <input type="number" name="qty" class="form-input-field" placeholder="Masukkan jumlah salinan" value="<?= esc($book['qty'] ?? 1) ?>" min="1" required>
                            <i class="fa-solid fa-layer-group input-icon"></i>
                        </div>
                    </div>

                    <div class="form-field-group full-width">
                        <label class="form-field-label">Ganti Sampul Buku (Opsional)</label>
                        <div class="cover-upload-zone" id="cover-dropzone">
                            <i class="fa-solid fa-cloud-arrow-up cloud-icon"></i>
                            <div class="upload-text">
                                <span>Pilih atau seret gambar baru di sini</span>
                                <span class="upload-subtext">Format PNG, JPG, JPEG (Maks. 2MB)</span>
                            </div>
                            <img src="<?= $cover ?>" id="edit-book-cover-preview" style="max-height: 80px; border-radius: 6px; margin-top: 0.5rem; border: 1px solid #cbd5e1; display: block;" alt="Preview Cover">
                            <input type="file" name="cover_image" id="edit-cover-file" accept="image/*" style="display: none;">
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="form-actions-row">
                        <button type="submit" class="btn-submit-action">Simpan Perubahan</button>
                        <div class="form-secondary-actions">
                            <a href="<?= base_url('admin/perpustakaan') ?>" class="btn-cancel-action">Batal</a>
                            <button type="button" id="delete-book-btn" class="btn-delete-action">
                                <i class="fa-solid fa-trash-can"></i> Hapus Buku
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Custom Delete Confirmation Modal -->
<div id="customDeleteModal" class="custom-modal-overlay" style="display: none;">
    <div class="custom-modal-card">
        <div style="width: 60px; height: 60px; border-radius: 50%; background-color: #fee2e2; color: #ef4444; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem; font-size: 1.75rem;">
            <i class="fa-solid fa-trash-can"></i>
        </div>
        <h3 class="custom-modal-title">Hapus Buku</h3>
        <p class="custom-modal-message">Apakah Anda yakin ingin menghapus buku ini? Semua data buku ini akan dihapus secara permanen.</p>
        <div class="custom-modal-buttons">
            <button class="btn btn-outline-custom" id="delete-modal-close-btn" style="border-radius: 8px; padding: 0.6rem 1.25rem; font-weight: 600; font-family: var(--font-heading); cursor: pointer;">Batal</button>
            <a href="<?= base_url('admin/perpustakaan/delete/' . $book['id_book']) ?>" id="delete-modal-confirm-btn" class="btn btn-danger-custom" style="border-radius: 8px; padding: 0.6rem 1.25rem; font-weight: 600; font-family: var(--font-heading); text-decoration: none; display: inline-flex; align-items: center; justify-content: center;">Ya, Hapus</a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('page_js') ?>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const trigger = document.getElementById('categoryTrigger');
        const optionsContainer = document.getElementById('categoryOptions');
        const hiddenInput = document.getElementById('edit-category-input');
        const triggerText = document.getElementById('triggerText');
        const previewCoverImg = document.getElementById('edit-book-cover-preview');

        // Custom select logic for category
        if (trigger && optionsContainer) {
            const selectContainer = trigger.closest('.custom-select-container');

            trigger.addEventListener('click', (e) => {
                e.stopPropagation();
                optionsContainer.classList.toggle('active');
                if (selectContainer) {
                    selectContainer.classList.toggle('active');
                }
            });

            document.querySelectorAll('.custom-select-option').forEach(option => {
                option.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const val = option.getAttribute('data-value');
                    hiddenInput.value = val;
                    triggerText.textContent = val;
                    
                    document.querySelectorAll('.custom-select-option').forEach(o => o.classList.remove('selected'));
                    option.classList.add('selected');
                    
                    optionsContainer.classList.remove('active');
                    if (selectContainer) {
                        selectContainer.classList.remove('active');
                    }
                });
            });

            document.addEventListener('click', () => {
                optionsContainer.classList.remove('active');
                if (selectContainer) {
                    selectContainer.classList.remove('active');
                }
            });
        }

        // Drag & Drop / FileReader logic for Cover Upload
        const dropzone = document.getElementById('cover-dropzone');
        const fileInput = document.getElementById('edit-cover-file');
        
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
                    if (previewCoverImg) {
                        previewCoverImg.src = e.target.result;
                        previewCoverImg.style.display = 'block';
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

        // Custom Delete Book Confirmation Modal Handling
        const deleteBtn = document.getElementById('delete-book-btn');
        const deleteModal = document.getElementById('customDeleteModal');
        const deleteCloseBtn = document.getElementById('delete-modal-close-btn');

        if (deleteBtn && deleteModal) {
            deleteBtn.addEventListener('click', (e) => {
                e.preventDefault();
                deleteModal.style.display = 'flex';
            });

            const hideDeleteModal = () => {
                deleteModal.style.display = 'none';
            };

            if (deleteCloseBtn) deleteCloseBtn.addEventListener('click', hideDeleteModal);
            deleteModal.addEventListener('click', (e) => {
                if (e.target === deleteModal) hideDeleteModal();
            });
        }
    });
</script>
<?= $this->endSection() ?>
