<?= $this->extend('layout/main') ?>

<?= $this->section('page_css') ?>
    <link rel="stylesheet" href="<?= base_url('assets/css/pages/home.css?v=' . filemtime(FCPATH . 'assets/css/pages/home.css')) ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <!-- 1. Hero Section -->
    <?php 
        $hero_bg = base_url('assets/picture/carousel_bg.png');
        if (!empty($hero['bg_image'])) {
            if (file_exists(FCPATH . $hero['bg_image'])) {
                $hero_bg = base_url($hero['bg_image']);
            } elseif (file_exists(FCPATH . 'assets/uploads/' . $hero['bg_image'])) {
                $hero_bg = base_url('assets/uploads/' . $hero['bg_image']);
            }
        }
    ?>
    <section class="hero-wrapper">
        <div class="hero-bg" style="background-image: url('<?= $hero_bg ?>');">
        </div>
        <div class="container">
            <div class="hero-content">
                <h1>
                    <?php 
                        $title_text = esc($hero['title']);
                        if (strpos($title_text, 'Selamat Datang di') !== false) {
                            echo 'Selamat Datang di <br><span class="hero-title-main">SDN CIMUNING III</span>';
                        } else {
                            echo $title_text;
                        }
                    ?>
                </h1>
                <p><?= esc($hero['subtitle']) ?></p>
                <?php 
                    $prefix = !empty($isAdmin) ? 'admin/' : '';
                    $cta1_url = $hero['cta1_link'];
                    $cta2_url = $hero['cta2_link'];
                    
                    if (strpos($cta1_url, 'http') === false && strpos($cta1_url, '#') !== 0) {
                        $cta1_url = ltrim($cta1_url, '/');
                        $cta1_url = base_url($prefix . $cta1_url);
                    }
                    if (strpos($cta2_url, 'http') === false && strpos($cta2_url, '#') !== 0) {
                        $cta2_url = ltrim($cta2_url, '/');
                        $cta2_url = base_url($prefix . $cta2_url);
                    }
                ?>
                <div class="hero-actions">
                    <a href="<?= $cta1_url ?>" class="btn btn-primary"><?= !empty($isAdmin) ? esc($hero['cta1_text']) : 'Pelajari Lebih Lanjut' ?></a>
                    <?php if (!session()->get('isLoggedIn') || !empty($isAdmin)): ?>
                        <a href="<?= $cta2_url ?>" class="btn btn-secondary"><?= !empty($isAdmin) ? esc($hero['cta2_text']) : 'Daftar Sekarang' ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Tentang Kami Section (Summary) -->
    <?php 
        $about_img = 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?q=80&w=800';
        if (!empty($about['image_path'])) {
            if (file_exists(FCPATH . $about['image_path'])) {
                $about_img = base_url($about['image_path']);
            } elseif (file_exists(FCPATH . 'assets/uploads/' . $about['image_path'])) {
                $about_img = base_url('assets/uploads/' . $about['image_path']);
            }
        }
    ?>
    <section class="section-padding" id="tentang">
        <div class="container">
            <div class="section-header">
                <h2>Tentang <span class="title-underline">Sekolah</span> Kami</h2>
            </div>
            <div class="about-summary-grid">
                <div class="about-summary-img-wrapper">
                    <img src="<?= $about_img ?>" alt="Foto Gedung Sekolah">
                </div>
                <div class="about-summary-text">
                    <h2><?= esc($about['title']) ?></h2>
                    <p class="desc-1"><?= esc($about['description_1']) ?></p>
                    <?php if (!empty($about['description_2'])): ?>
                        <p><?= esc($about['description_2']) ?></p>
                    <?php endif; ?>
                    
                    <div class="about-features-list">
                        <?php 
                            $feature_icons = ['graduation-cap', 'users', 'school', 'award'];
                            foreach ($features as $index => $feat): 
                                $icon = $feat['icon'] ?? $feature_icons[$index % count($feature_icons)];
                        ?>
                            <div class="feature-item">
                                <div class="feature-icon-circle">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                                <div class="feature-item-content">
                                    <h4><?= esc($feat['title']) ?></h4>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- 4. Statistics Banner -->
    <section class="stats-banner">
        <div class="container">
            <div class="stats-grid">
                <?php 
                    $stat_icons = ['user-graduate', 'chalkboard-user', 'door-open', 'trophy'];
                    foreach ($statistics as $index => $stat): 
                        $icon = $stat['icon'] ?? $stat_icons[$index % count($stat_icons)];
                ?>
                    <div class="stat-card">
                        <h3><?= esc($stat['value']) ?></h3>
                        <p><?= esc($stat['label']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 5. Perpustakaan Section Preview -->
    <section class="section-padding">
        <div class="container">
            <div class="section-header">
                <h2><span class="title-underline">Perpustakaan</span></h2>
                <p>E-Perpustakaan SDN Cimuning 3 menyediakan ribuan buku materi pembelajaran digital untuk menunjang keaktifan belajar mandiri.</p>
            </div>
            
            <div class="center-btn-wrapper">
                <a href="<?= base_url($prefix . 'perpustakaan') ?>" class="btn btn-primary">Ke Perpustakaan</a>
            </div>
        </div>
    </section>

    <!-- 6. Gallery Section Preview -->
    <section class="section-padding" style="background-color: var(--light-bg); border-top: 1px solid var(--border-color);">
        <div class="container">
            <div class="section-header">
                <h2>Galeri Sekolah</h2>
                <p>Dokumentasi berbagai kegiatan belajar mengajar, sarana prasarana, serta prestasi sekolah SDN Cimuning 3.</p>
            </div>
            
            <div class="gallery-preview-grid">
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
                    <div class="gallery-card">
                        <img src="<?= $photo ?>" alt="<?= esc($item['title']) ?>">
                        <div class="gallery-card-overlay">
                            <div class="gallery-card-info">
                                <h4><?= esc($item['title']) ?></h4>
                                <p><?= esc($item['category']) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <?php if (!empty($isAdmin)): ?>
                <div class="center-btn-wrapper">
                    <a href="<?= base_url($prefix . 'galeri') ?>" class="btn btn-primary">Lihat Semua Galeri</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?= $this->endSection() ?>
