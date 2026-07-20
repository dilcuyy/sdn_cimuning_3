<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?> | <?= esc($profile['school_name'] ?? 'SDN Cimuning 3') ?></title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="<?= base_url('favicon.ico?v=2') ?>" type="image/x-icon">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Global CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css?v=' . filemtime(FCPATH . 'assets/css/style.css')) ?>">
    <!-- Flatpickr CSS for custom calendar picker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <!-- Page Specific CSS -->
    <?= $this->renderSection('page_css') ?>
    <script>
        const SITE_BASE_URL = '<?= base_url() ?>';
    </script>
</head>
<body>

    <!-- Global Skeleton Loading Screen -->
    <div id="global-skeleton-loader">
        <div class="skeleton-header">
            <div class="skeleton-logo skeleton-pulse"></div>
            <div class="skeleton-nav-items">
                <div class="skeleton-nav-item skeleton-pulse"></div>
                <div class="skeleton-nav-item skeleton-pulse"></div>
                <div class="skeleton-nav-item skeleton-pulse"></div>
                <div class="skeleton-nav-item skeleton-pulse"></div>
                <div class="skeleton-nav-item skeleton-pulse"></div>
            </div>
        </div>
        <div class="skeleton-body-content">
            <div class="skeleton-banner skeleton-pulse"></div>
            <div class="container" style="margin-top: 3rem;">
                <div class="skeleton-title skeleton-pulse" style="width: 40%; height: 2.5rem; margin-bottom: 1.5rem;"></div>
                <div class="skeleton-text skeleton-pulse" style="width: 85%; height: 1.25rem; margin-bottom: 1rem;"></div>
                <div class="skeleton-text skeleton-pulse" style="width: 60%; height: 1.25rem; margin-bottom: 3rem;"></div>
                
                <div class="skeleton-cards-grid">
                    <div class="skeleton-card-item">
                        <div class="skeleton-card-img skeleton-pulse"></div>
                        <div class="skeleton-card-title skeleton-pulse" style="margin-top: 0.5rem;"></div>
                    </div>
                    <div class="skeleton-card-item">
                        <div class="skeleton-card-img skeleton-pulse"></div>
                        <div class="skeleton-card-title skeleton-pulse" style="margin-top: 0.5rem;"></div>
                    </div>
                    <div class="skeleton-card-item">
                        <div class="skeleton-card-img skeleton-pulse"></div>
                        <div class="skeleton-card-title skeleton-pulse" style="margin-top: 0.5rem;"></div>
                    </div>
                    <div class="skeleton-card-item">
                        <div class="skeleton-card-img skeleton-pulse"></div>
                        <div class="skeleton-card-title skeleton-pulse" style="margin-top: 0.5rem;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navbar Header -->
    <header class="navbar-header" id="navbar-header">
        <div class="container navbar-container">
            <a href="<?= base_url() ?>" class="logo-brand">
                <?php if (!empty($profile['logo_path']) && file_exists(FCPATH . 'assets/uploads/' . $profile['logo_path'])): ?>
                    <img src="<?= base_url('assets/uploads/' . $profile['logo_path']) ?>" alt="Logo">
                <?php elseif (file_exists(FCPATH . 'assets/picture/logo.png')): ?>
                    <img src="<?= base_url('assets/picture/logo.png') ?>" alt="Logo" style="height: 45px; width: auto;">
                <?php else: ?>
                    <div style="background-color: var(--primary-color); color: var(--white); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                <?php endif; ?>
                <span class="brand-text"><?= esc(strtoupper($profile['school_name'] ?? 'SDN Cimuning 3')) ?></span>
            </a>
            
            <?php 
                $session = session();
                $isLoggedIn = $session->get('isLoggedIn');
                $prefix = !empty($isAdmin) ? 'admin/' : '';
                
                $notification_count = 0;
                $active_loans = [];
                $late_count = 0;
                $not_late_count = 0;
                if ($isLoggedIn && $session->get('role') === 'user') {
                    $db = \Config\Database::connect();
                    $active_loans = $db->table('borrowings')
                                       ->select('borrowings.*, books.title as book_title')
                                       ->join('books', 'books.id_book = borrowings.id_book')
                                       ->where('borrowings.student_name', $session->get('name'))
                                       ->whereIn('borrowings.status', ['Pending', 'Borrowed'])
                                       ->orderBy('borrowings.id_borrowing', 'DESC')
                                       ->get()
                                       ->getResultArray();
                    $notification_count = count($active_loans);
                    
                    $today = strtotime(date('Y-m-d'));
                    foreach ($active_loans as $loan) {
                        if ($loan['status'] === 'Borrowed') {
                            $return_time = strtotime($loan['return_date']);
                            $diff_seconds = $today - $return_time;
                            $late_days = floor($diff_seconds / (60 * 60 * 24));
                            if ($late_days > 0) {
                                $late_count++;
                            } else {
                                $not_late_count++;
                            }
                        } else {
                            $not_late_count++;
                        }
                    }
                }

                if ($isLoggedIn) {
                    $logout_url = '#';
                    $logout_text = 'Logout (' . esc($session->get('name')) . ')';
                    $logout_confirm = 'id="nav-logout-btn"';
                } else {
                    $logout_url = '#';
                    $logout_text = 'Login';
                    $logout_confirm = 'id="nav-login-btn"';
                }
            ?>

            <!-- Navbar Action Wrapper (contains mobile actions) -->
            <div class="navbar-action-wrapper" style="display: flex; align-items: center; height: 100%; gap: 1rem; z-index: 1050; position: relative;">
                
                <!-- Mobile Toggle -->
                <button class="mobile-toggle" id="mobile-toggle" aria-label="Toggle Menu" style="margin-left: 0;">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
            <!-- Nav Menu -->
            <nav class="nav-menu" id="nav-menu">
                <a href="<?= base_url($prefix) ?>" class="nav-link <?= strpos($title, 'Home') !== false ? 'active' : '' ?>">Home</a>
                <a href="<?= base_url($prefix . 'tentang') ?>" class="nav-link <?= strpos($title, 'Tentang') !== false ? 'active' : '' ?>">Tentang</a>
                <a href="<?= base_url($prefix . 'galeri') ?>" class="nav-link <?= strpos($title, 'Galeri') !== false ? 'active' : '' ?>">Galeri</a>
                <a href="<?= base_url($prefix . 'perpustakaan') ?>" class="nav-link <?= strpos($title, 'Perpustakaan') !== false ? 'active' : '' ?>">Perpustakaan</a>
                
                <?php if ($isLoggedIn && in_array($session->get('role'), ['admin', 'superadmin'])): ?>
                    <a href="<?= base_url('admin/dashboard') ?>" class="nav-link <?= strpos($title, 'Panel Kontrol') !== false ? 'active' : '' ?>">Panel Kontrol</a>
                    <a href="<?= base_url('admin/peminjaman') ?>" class="nav-link <?= strpos($title, 'Peminjaman') !== false && strpos($title, 'Saya') === false ? 'active' : '' ?>">Peminjaman</a>
                <?php endif; ?>
                
                <?php if ($isLoggedIn && $session->get('role') === 'user'): ?>
                    <a href="<?= base_url('perpustakaan/peminjaman') ?>" class="nav-link <?= strpos($title, 'Peminjaman Saya') !== false ? 'active' : '' ?>" style="position: relative;">
                        Peminjaman Saya
                        <?php if ($notification_count > 0): ?>
                            <?php 
                                $badge_bg_color = ($late_count > $not_late_count) ? '#ef4444' : '#2563eb';
                            ?>
                            <span class="nav-notification-badge" style="position: absolute; top: -2px; right: -12px; background-color: <?= $badge_bg_color ?>; color: white; border-radius: 50%; width: 17px; height: 17px; font-size: 0.65rem; font-weight: 800; display: flex; align-items: center; justify-content: center; border: 1.5px solid white; box-shadow: 0 1px 3px rgba(0,0,0,0.2); transition: background-color 0.3s ease;"><?= $notification_count ?></span>
                        <?php endif; ?>
                    </a>
                <?php endif; ?>
                
                <?php if ($isLoggedIn): ?>
                    <div style="display: inline-flex; align-items: center; gap: 0.75rem; margin-left: 0.5rem;" class="nav-user-container">
                        <span class="nav-user-name" style="color: var(--dark-color); font-weight: 700; font-size: 0.92rem; display: inline-flex; align-items: center; gap: 0.4rem; white-space: nowrap;">
                            <i class="fa-solid fa-user" style="color: var(--primary-color); font-size: 0.85rem;"></i> 
                            <?= esc($session->get('name')) ?>
                        </span>
                        <a href="#" id="nav-logout-btn" class="btn nav-btn-logout-icon" style="display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 50%; padding: 0; min-width: auto; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border: none; box-shadow: 0 4px 10px rgba(239, 68, 68, 0.15); color: white;" title="Keluar">
                            <i class="fa-solid fa-arrow-right-from-bracket" style="font-size: 0.88rem;"></i>
                        </a>
                    </div>
                <?php else: ?>
                    <a href="#" id="nav-login-btn" class="btn btn-primary nav-btn" style="margin-left: 0.5rem;">Login</a>
                <?php endif; ?>
            </nav>

        </div>
    </header>

    <!-- Toast Notifications Container -->
    <div id="toast-container" class="toast-container"></div>

    <!-- Global Flash Alerts Triggers -->
    <?php if (session()->getFlashdata('success')): ?>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("<?= esc(session()->getFlashdata('success'), 'js') ?>", 'success', 'Berhasil');
            });
        </script>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("<?= esc(session()->getFlashdata('error'), 'js') ?>", 'error', 'Gagal');
            });
        </script>
    <?php endif; ?>


    <!-- Main Content -->
    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="footer-section">
        <div class="container footer-grid">
            <!-- Col 1: About -->
            <div class="footer-col footer-about">
                <h3><?= esc($profile['school_name'] ?? 'SDN Cimuning 3') ?></h3>
                <p>Sekolah ini telah terakreditasi <?= esc($profile['accreditation'] ?? 'A') ?> dengan nomor SK Akreditasi <?= esc($profile['accreditation_number'] ?? '582/BAN-SM/SK/2023') ?> pada tahun 2023.</p>
                <div class="social-links">
                    <a href="<?= esc($profile['facebook_url']) ?>" class="social-icon" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="<?= esc($profile['twitter_url']) ?>" class="social-icon" aria-label="Twitter"><i class="fa-brands fa-twitter"></i></a>
                    <a href="<?= esc($profile['instagram_url']) ?>" class="social-icon" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="<?= esc($profile['youtube_url']) ?>" class="social-icon" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>
            
            <!-- Col 2: Quick Links -->
            <div class="footer-col">
                <h3>Link Cepat</h3>
                <ul class="footer-links">
                    <li><a href="<?= base_url() ?>">Home</a></li>
                    <li><a href="<?= base_url('tentang') ?>">Tentang</a></li>
                    <li><a href="<?= base_url('galeri') ?>">Galeri</a></li>
                    <li><a href="<?= base_url('perpustakaan') ?>">Perpustakaan</a></li>
                </ul>
            </div>
            
            <!-- Col 3: Contact Info -->
            <div class="footer-col">
                <h3>Kontak Kami</h3>
                <ul class="footer-contact">
                    <li>
                        <i class="fa-solid fa-location-dot"></i>
                        <span><?= esc($profile['address'] ?? '-') ?></span>
                    </li>
                    <li>
                        <i class="fa-solid fa-phone"></i>
                        <span><?= esc($profile['phone'] ?? '-') ?></span>
                    </li>
                    <li>
                        <i class="fa-solid fa-envelope"></i>
                        <span><?= esc($profile['email'] ?? '-') ?></span>
                    </li>
                    <li>
                        <i class="fa-solid fa-globe"></i>
                        <span>sdncimuning3.sch.id</span>
                    </li>
                </ul>
            </div>
            
            <!-- Col 4: Newsletter -->
            <div class="footer-col">
                <h3>Newsletter</h3>
                <p>Dapatkan info terbaru tentang sekolah dan program pendidikan kami.</p>
                <form id="newsletter-form" class="newsletter-form">
                    <input type="email" placeholder="Email Anda" required>
                    <button type="submit" aria-label="Subscribe"><i class="fa-solid fa-chevron-right"></i></button>
                </form>
            </div>
        </div>
        
        <!-- Bottom Footer -->
        <div class="container footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= esc($profile['school_name'] ?? 'SDN Cimuning 3') ?>. All rights reserved. Created with professionalism.</p>
        </div>
    </footer>

    <!-- Custom Modals Container -->
    
    <!-- 1. Custom Logout Confirmation Modal -->
    <div id="customLogoutModal" class="custom-modal-overlay" style="display: none;">
        <div class="custom-modal-card">
            <h3 class="custom-modal-title">Konfirmasi Logout</h3>
            <p class="custom-modal-message">Apakah Anda yakin ingin keluar dari akun Anda?</p>
            <div class="custom-modal-buttons">
                <button class="btn btn-outline" id="logout-cancel-btn">Batal</button>
                <a href="<?= base_url('logout') ?>" class="btn btn-primary" id="logout-confirm-btn" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);">Keluar</a>
            </div>
        </div>
    </div>

    <!-- 3. Custom Alert / Notification Modal -->
    <div id="customNotifyModal" class="custom-modal-overlay" style="display: none;">
        <div class="custom-modal-card">
            <span class="custom-modal-close" id="notify-close-btn">&times;</span>
            <div id="notify-icon-box" style="width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem; font-size: 1.75rem;">
                <i id="notify-icon" class="fa-solid fa-circle-check"></i>
            </div>
            <h3 class="custom-modal-title" id="notify-title" style="margin-bottom: 0.75rem;">Pemberitahuan</h3>
            <p class="custom-modal-message" id="notify-message" style="margin-bottom: 1.5rem; line-height: 1.5; font-size: 0.95rem;"></p>
            <div class="custom-modal-buttons" style="justify-content: center;">
                <button class="btn btn-primary" id="notify-ok-btn" style="min-width: 120px; border-radius: 10px;">OK</button>
            </div>
        </div>
    </div>

    <!-- 2. Custom Authentication Modal -->
    <div id="customAuthModal" class="custom-modal-overlay" style="display: none;">
        <div class="custom-modal-card auth-modal-card">
            <span class="custom-modal-close" id="auth-close-btn">&times;</span>
            
            <!-- Alert message area inside modal -->
            <div id="auth-modal-alert" style="display: none; padding: 0.8rem 1.15rem; border-radius: 10px; margin-top: 1.25rem; margin-bottom: 2.25rem; font-size: 0.88rem; font-weight: 600; text-align: left; box-sizing: border-box; width: 100%;"></div>

            <!-- Screen 1: Role Selection -->
            <div id="auth-screen-role" class="auth-modal-screen">
                <h3 class="auth-modal-header" style="font-family: var(--font-heading); font-size: 1.5rem; font-weight: 700; margin-bottom: 1.5rem; text-align: center;">Masuk Sebagai</h3>
                <div class="auth-role-buttons" style="display: flex; flex-direction: column; gap: 1rem; width: 100%;">
                    <button class="btn btn-primary" id="role-admin-btn" style="width: 100%; border-radius: 10px; font-weight: 600; padding: 0.85rem;"><i class="fa-solid fa-user-shield" style="margin-right: 0.5rem;"></i> Masuk Sebagai Admin</button>
                    <button class="btn btn-secondary" id="role-siswa-btn" style="width: 100%; border-radius: 10px; font-weight: 600; padding: 0.85rem; background: linear-gradient(135deg, #10b981 0%, #059669 100%); box-shadow: 0 4px 12px rgba(16, 185, 129, 0.12);"><i class="fa-solid fa-user-graduate" style="margin-right: 0.5rem;"></i> Masuk Sebagai Siswa</button>
                </div>
            </div>

            <!-- Screen 2: Admin Login -->
            <div id="auth-screen-admin-login" class="auth-modal-screen" style="display: none;">
                <h3 class="auth-modal-header" style="font-family: var(--font-heading); font-size: 1.5rem; font-weight: 700; margin-bottom: 1.5rem; text-align: center;">Admin Sign In</h3>
                <form action="<?= base_url('login/admin') ?>" method="POST" style="width: 100%;">
                    <div class="auth-form-group" style="margin-bottom: 1.25rem;">
                        <input type="email" name="email" class="auth-form-input" placeholder="Masukkan email" required>
                        <i class="fa-solid fa-envelope auth-input-icon"></i>
                    </div>
                    <div class="auth-form-group" style="margin-bottom: 1.25rem;">
                        <input type="password" name="password" class="auth-form-input password-input" placeholder="Password" required>
                        <i class="fa-solid fa-lock auth-input-icon"></i>
                        <i class="fa-solid fa-eye password-toggle-icon"></i>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%; border-radius: 10px; font-weight: 600; padding: 0.85rem; margin-top: 1.25rem; margin-bottom: 1rem; cursor: pointer; color: #ffffff;">Sign In</button>
                </form>
            </div>

            <!-- Screen 3: Siswa Login -->
            <div id="auth-screen-siswa-login" class="auth-modal-screen" style="display: none;">
                <h3 class="auth-modal-header" style="font-family: var(--font-heading); font-size: 1.5rem; font-weight: 700; margin-bottom: 1.5rem; text-align: center;">Siswa Sign In</h3>
                <form action="<?= base_url('login/user') ?>" method="POST" style="width: 100%;">
                    <div class="auth-form-group" style="margin-bottom: 1.25rem;">
                        <input type="email" name="email" class="auth-form-input" placeholder="Masukkan email" required>
                        <i class="fa-solid fa-envelope auth-input-icon"></i>
                    </div>
                    <div class="auth-form-group" style="margin-bottom: 1.25rem;">
                        <input type="password" name="password" class="auth-form-input password-input" placeholder="Password" required>
                        <i class="fa-solid fa-lock auth-input-icon"></i>
                        <i class="fa-solid fa-eye password-toggle-icon"></i>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%; border-radius: 10px; font-weight: 600; padding: 0.85rem; margin-top: 1.25rem; margin-bottom: 1rem; cursor: pointer; color: #ffffff;">Sign In</button>
                </form>
                <div class="auth-modal-footer" style="text-align: center; margin-top: 1rem; display: flex; flex-direction: column; gap: 0.5rem; align-items: center;">
                    <p style="font-size: 0.85rem; color: #64748b;">Belum punya akun? <a href="#" id="go-to-signup-btn" style="color: #1a56db; font-weight: 700; text-decoration: none;">Sign Up</a></p>
                    <p style="font-size: 0.85rem; margin: 0;"><a href="#" id="go-to-forgot-btn" style="color: #64748b; text-decoration: none; font-weight: 600;">Lupa Password?</a></p>
                </div>
            </div>

            <!-- Screen 4: Siswa Sign Up -->
            <div id="auth-screen-siswa-signup" class="auth-modal-screen" style="display: none;">
                <h3 class="auth-modal-header" style="font-family: var(--font-heading); font-size: 1.5rem; font-weight: 700; margin-bottom: 1.5rem; text-align: center;">Siswa Sign Up</h3>
                <form action="<?= base_url('register') ?>" method="POST" style="width: 100%;">
                    <input type="hidden" name="role" value="user">
                    <div class="auth-form-group" style="margin-bottom: 1.25rem;">
                        <input type="text" name="name" class="auth-form-input" placeholder="Masukkan Nama Lengkap" required>
                        <i class="fa-solid fa-id-card auth-input-icon"></i>
                    </div>
                    <div class="auth-form-group" style="margin-bottom: 1.25rem;">
                        <input type="text" name="class" class="auth-form-input" placeholder="Masukkan Kelas (Contoh: 3-A)" required>
                        <i class="fa-solid fa-graduation-cap auth-input-icon"></i>
                    </div>
                    <div class="auth-form-group" style="margin-bottom: 1.25rem;">
                        <input type="email" name="email" class="auth-form-input" placeholder="Masukkan Email" required>
                        <i class="fa-solid fa-envelope auth-input-icon"></i>
                    </div>
                    <div class="auth-form-group" style="margin-bottom: 1.25rem;">
                        <input type="password" name="password" class="auth-form-input password-input" placeholder="Password" required>
                        <i class="fa-solid fa-lock auth-input-icon"></i>
                        <i class="fa-solid fa-eye password-toggle-icon"></i>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%; border-radius: 10px; font-weight: 600; padding: 0.85rem; margin-top: 1.25rem; margin-bottom: 1rem; cursor: pointer; color: #ffffff;">Sign Up</button>
                </form>
                <div class="auth-modal-footer" style="text-align: center; margin-top: 1rem;">
                    <p style="font-size: 0.85rem; color: #64748b;">Sudah punya akun? <a href="#" id="go-to-signin-btn" style="color: #1a56db; font-weight: 700; text-decoration: none;">Sign In</a></p>
                </div>
            </div>

            <!-- Screen 5: Siswa Forgot Password -->
            <div id="auth-screen-siswa-forgot" class="auth-modal-screen" style="display: none;">
                <h3 class="auth-modal-header" style="font-family: var(--font-heading); font-size: 1.5rem; font-weight: 700; margin-bottom: 1rem; text-align: center;">Lupa Password</h3>
                <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 1.25rem; text-align: center; line-height: 1.4;">Masukkan email Anda di bawah ini untuk mengirimkan laporan lupa password kepada Admin agar dapat diperbarui.</p>
                <form id="siswa-forgot-form" action="<?= base_url('forgot-password') ?>" method="POST" style="width: 100%;">
                    <?= csrf_field() ?>
                    <div class="auth-form-group" style="margin-bottom: 1.25rem;">
                        <input type="email" name="email" class="auth-form-input" placeholder="Masukkan email terdaftar" required>
                        <i class="fa-solid fa-envelope auth-input-icon"></i>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%; border-radius: 10px; font-weight: 600; padding: 0.85rem; margin-top: 0.5rem; margin-bottom: 1rem; cursor: pointer; color: #ffffff;">Kirim Laporan</button>
                </form>
                <div class="auth-modal-footer" style="text-align: center; margin-top: 1rem;">
                    <p style="font-size: 0.85rem; margin: 0;"><a href="#" id="forgot-back-btn" style="color: #1a56db; font-weight: 700; text-decoration: none;">Kembali ke Sign In</a></p>
                </div>
            </div>

        </div>
    </div>

    <!-- Hidden element to pass session flashdata triggers to JavaScript -->
    <div id="auth-session-data" 
         data-error="<?= esc(session()->getFlashdata('auth_error') ?? '') ?>" 
         data-success="<?= esc(session()->getFlashdata('auth_success') ?? '') ?>" 
         data-tab="<?= esc(session()->getFlashdata('auth_tab') ?? '') ?>"
         style="display: none;">
    </div>



    <!-- Flatpickr JS for custom calendar picker -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <!-- Global JS -->
    <script src="<?= base_url('assets/js/main.js') ?>?v=<?= time() ?>"></script>
    <!-- Page Specific JS -->
    <?= $this->renderSection('page_js') ?>
</body>
</html>
