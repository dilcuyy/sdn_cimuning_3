<?= $this->extend('layout/main') ?>

<?= $this->section('page_css') ?>
    <link rel="stylesheet" href="<?= base_url('assets/css/pages/gallery.css?v=' . filemtime(FCPATH . 'assets/css/pages/gallery.css')) ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Galeri Sekolah</h1>
            <p>Dokumentasi aktivitas pembelajaran, sarana prasarana, dan momen berharga sekolah</p>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="section-padding">
        <div class="container">
            <!-- Filters -->
            <div class="gallery-filters">
                <button class="filter-btn active" data-filter="all">Semua</button>
                <button class="filter-btn" data-filter="Gedung">Gedung</button>
                <button class="filter-btn" data-filter="Kegiatan">Kegiatan</button>
            </div>

            <!-- Grid -->
            <div class="gallery-main-grid">
                <?php 
                    $default_photos = [
                        'https://images.unsplash.com/photo-1546410531-bb4caa6b424d?q=80&w=600',
                        'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?q=80&w=600',
                        'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?q=80&w=600',
                        'https://images.unsplash.com/photo-1577896851231-70ef18881754?q=80&w=600',
                        'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=600',
                        'https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=600'
                    ];
                    foreach ($gallery as $index => $item): 
                        $photo = $default_photos[$index % count($default_photos)];
                        if (!empty($item['image_path'])) {
                            if (file_exists(FCPATH . $item['image_path'])) {
                                $photo = base_url($item['image_path']);
                            } elseif (file_exists(FCPATH . 'assets/uploads/' . $item['image_path'])) {
                                $photo = base_url('assets/uploads/' . $item['image_path']);
                            }
                        }
                ?>
                    <div class="gallery-item" data-category="<?= esc($item['category']) ?>">
                        <img src="<?= $photo ?>" alt="<?= esc($item['title']) ?>">
                        <div class="gallery-item-overlay">
                            <div class="zoom-icon">
                                <i class="fa-solid fa-magnifying-glass-plus"></i>
                            </div>
                            <h3><?= esc($item['title']) ?></h3>
                            <p><?= esc($item['category']) ?></p>
                        </div>
                    </div>

                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Lightbox Modal -->
    <div class="lightbox-modal" id="lightbox-modal">
        <div class="lightbox-content-wrapper">
            <button class="lightbox-close" id="lightbox-close" aria-label="Close lightbox">&times;</button>
            <img class="lightbox-img" id="lightbox-img" src="" alt="Zoomed view">
            <div class="lightbox-caption" id="lightbox-caption"></div>
        </div>
    </div>
<?= $this->endSection() ?>

<?= $this->section('page_js') ?>
    <script src="<?= base_url('assets/js/pages/gallery.js') ?>"></script>
<?= $this->endSection() ?>
