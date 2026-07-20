<?= $this->extend('layout/main') ?>

<?= $this->section('page_css') ?>
    <link rel="stylesheet" href="<?= base_url('assets/css/pages/about.css') ?>">
    <style>
        /* Premium Asymmetric Dashboard Profile */
        .profile-dashboard-layout {
            display: grid;
            grid-template-columns: 1fr 1.15fr 0.85fr;
            gap: 2rem;
            margin-bottom: 3.5rem;
        }

        @media (max-width: 992px) {
            .profile-dashboard-layout {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
        }

        .dashboard-panel {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.03);
            border: 1px solid #e2e8f0;
            padding: 2.25rem;
            position: relative;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .dashboard-panel.panel-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, #1e40af 100%);
            color: #ffffff;
            border: none;
            box-shadow: 0 15px 35px rgba(30, 58, 138, 0.15);
        }

        .dashboard-panel.panel-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(rgba(255, 255, 255, 0.05) 1.5px, transparent 1.5px);
            background-size: 16px 16px;
            pointer-events: none;
            border-radius: 20px;
        }

        .panel-badge {
            font-size: 0.65rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0.25rem 0.65rem;
            border-radius: 4px;
            width: fit-content;
            background-color: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            font-family: var(--font-heading);
        }

        .panel-badge.badge-amber {
            background-color: var(--secondary-light);
            color: var(--secondary-color);
        }

        .panel-badge.badge-blue {
            background-color: var(--primary-light);
            color: var(--primary-color);
        }

        .panel-title {
            font-size: 1.35rem;
            font-weight: 800;
            color: #ffffff;
            margin: 0;
            font-family: var(--font-heading);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .panel-title-dark {
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--dark-color);
            margin: 0;
            font-family: var(--font-heading);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .panel-details-list {
            display: flex;
            flex-direction: column;
            gap: 1.15rem;
        }

        .detail-row {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding-bottom: 0.75rem;
        }

        .detail-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .detail-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255, 255, 255, 0.6);
        }

        .detail-value {
            font-size: 0.95rem;
            font-weight: 600;
            color: #ffffff;
        }

        .badge-accreditation-gold {
            background-color: var(--secondary-light);
            color: var(--secondary-color);
            padding: 0.15rem 0.5rem;
            border-radius: 4px;
            font-weight: 800;
            font-size: 0.78rem;
            border: 1px solid rgba(217, 119, 6, 0.2);
            display: inline-block;
        }

        /* Leadership Block styling */
        .leadership-block {
            display: flex;
            flex-direction: column;
            justify-content: center;
            height: 100%;
        }

        .leader-avatar-row {
            display: flex;
            gap: 1rem;
            align-items: flex-start;
        }

        .leader-avatar {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background-color: var(--secondary-light);
            color: var(--secondary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .leader-avatar.avatar-tpk {
            background-color: var(--primary-light);
            color: var(--primary-color);
        }

        .leader-info {
            display: flex;
            flex-direction: column;
            gap: 0.15rem;
        }

        .leader-role {
            font-size: 0.68rem;
            font-weight: 800;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .leader-name {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--dark-color);
            margin: 0 0 0.15rem 0;
        }

        .leader-contact {
            font-size: 0.8rem;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }

        .leader-contact i {
            font-size: 0.75rem;
            color: #94a3b8;
        }

        /* Contact card list */
        .contact-card-list {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
            justify-content: center;
            height: 100%;
        }

        .contact-card-item {
            display: flex;
            gap: 0.85rem;
            align-items: center;
        }

        .contact-item-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background-color: #f1f5f9;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            flex-shrink: 0;
        }

        .contact-item-text {
            display: flex;
            flex-direction: column;
            gap: 0.15rem;
        }

        .contact-label {
            font-size: 0.65rem;
            font-weight: 800;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .contact-value {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--dark-color);
            word-break: break-all;
        }

        /* Stats Cards - Removed Hover Animation */
        .stats-overview-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-top: 1.5rem;
        }

        @media (max-width: 768px) {
            .stats-overview-grid {
                grid-template-columns: 1fr;
                gap: 1.25rem;
            }
        }

        .stat-badge-card {
            background: linear-gradient(135deg, #ffffff 0%, #fafbfc 100%);
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 4px 6px rgba(15, 23, 42, 0.02);
            /* Static without transitions or transform translateY animations */
        }

        .stat-badge-icon {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .stat-badge-number {
            font-size: 2.25rem;
            font-weight: 800;
            color: var(--dark-color);
            line-height: 1;
            margin-bottom: 0.5rem;
            font-family: var(--font-heading);
        }

        .stat-badge-label {
            font-size: 0.85rem;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Styled Responsive Students Table */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
            border: 1px solid #e2e8f0;
            background: #ffffff;
            margin-top: 1.5rem;
        }

        .student-table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
        }

        .student-table th {
            background-color: var(--primary-color);
            color: #ffffff;
            font-family: var(--font-heading);
            font-weight: 700;
            padding: 1rem 1.25rem;
            font-size: 0.95rem;
        }

        .student-table td {
            padding: 1rem 1.25rem;
            font-size: 0.9rem;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text-color);
            font-weight: 500;
        }

        .student-table tr:last-child td {
            border-bottom: none;
            background-color: #f8fafc;
            font-weight: 700;
            color: var(--dark-color);
        }

        .student-table tr:hover td {
            background-color: #f8fafc;
        }

        /* Responsive Mobile Table Card-like view */
        @media (max-width: 600px) {
            .table-responsive {
                border: none;
                box-shadow: none;
                background: transparent;
            }

            .student-table, 
            .student-table thead, 
            .student-table tbody, 
            .student-table th, 
            .student-table td, 
            .student-table tr {
                display: block;
                width: 100%;
                box-sizing: border-box;
            }

            .student-table thead {
                display: none; /* Hide headers on mobile */
            }

            .student-table tr {
                background-color: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 16px;
                padding: 1.15rem;
                margin-bottom: 1.25rem;
                box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
            }

            .student-table tr:last-child {
                border: 2px dashed var(--primary-color);
                background-color: #eff6ff;
            }

            .student-table td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                text-align: right;
                padding: 0.65rem 0.5rem;
                border-bottom: 1px solid #f1f5f9;
                font-size: 0.88rem;
            }

            .student-table td:last-child {
                border-bottom: none;
            }

            .student-table td::before {
                content: attr(data-label);
                font-weight: 800;
                color: var(--dark-color);
                text-align: left;
                text-transform: uppercase;
                font-size: 0.72rem;
                letter-spacing: 0.5px;
            }

            .student-table tr:last-child td::before {
                color: var(--primary-color);
            }
        }
    </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Tentang Sekolah Kami</h1>
            <p>Mengenal lebih dekat lingkungan belajar, profil identitas, dan keadaan SDN CIMUNING III</p>
        </div>
    </section>

    <!-- Detail Deskripsi & Profil Sekolah -->
    <section class="section-padding">
        <div class="container">
            <div class="about-page-grid">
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
                <div class="about-page-image">
                    <img src="<?= $about_img ?>" alt="Gedung SDN CIMUNING III">
                </div>
                <div class="about-page-content">
                    <h2><?= esc($about['title']) ?></h2>
                    <p><?= esc($about['description_1'] ?? 'SD Negeri Cimuning III merupakan lembaga pendidikan dasar yang berkomitmen memberikan pengalaman belajar terbaik bagi seluruh peserta didik.') ?></p>
                    <p><?= esc($about['description_2'] ?? 'Dengan lingkungan belajar yang ramah anak, fasilitas pembelajaran yang terus ditingkatkan, serta tenaga pendidik profesional, kami berupaya menghadirkan pendidikan yang relevan, menyenangkan, dan bermakna.') ?></p>
                    
                    <div class="about-features-list">
                        <?php 
                            $feature_icons = ['graduation-cap', 'users', 'school', 'award'];
                            foreach ($features as $index => $feat): 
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

    <!-- Identitas Sekolah & Statistik (Premium Asymmetric Layout) -->
    <section class="section-padding" style="background-color: #fafbfc; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
        <div class="container">
            
            <div class="section-header" style="text-align: center; margin-bottom: 3.5rem;">
                <h2>Profil & Identitas Sekolah</h2>
                <p>Informasi kelembagaan resmi SDN CIMUNING III Kota Bekasi</p>
            </div>

            <!-- Asymmetric Dashboard Profil -->
            <div class="profile-dashboard-layout">
                <!-- Left Panel: Identitas Inti Lembaga (Navy Card) -->
                <div class="dashboard-panel panel-primary">
                    <div class="panel-badge">Identitas Resmi</div>
                    <h3 class="panel-title"><i class="fa-solid fa-graduation-cap"></i> SDN CIMUNING III</h3>
                    
                    <div class="panel-details-list">
                        <div class="detail-row">
                            <span class="detail-label">NPSN</span>
                            <span class="detail-value">20254028</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Status Akreditasi</span>
                            <span class="detail-value">
                                <span class="badge-accreditation-gold">A (Unggul)</span>
                            </span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Berlaku Hingga</span>
                            <span class="detail-value">28 April 2028</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Kurikulum</span>
                            <span class="detail-value">Kurikulum Merdeka</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Alamat Sekolah</span>
                            <span class="detail-value">Jln. Bawang RT 01/08 Kel. Cimuning</span>
                        </div>
                    </div>
                </div>

                <!-- Middle Panel: Kepemimpinan & TPK (White Card) -->
                <div class="dashboard-panel panel-secondary">
                    <div class="panel-badge badge-amber">Manajemen & Kurikulum</div>
                    <h3 class="panel-title-dark"><i class="fa-solid fa-user-gear"></i> Pengelola Sekolah</h3>

                    <div class="leadership-block">
                        <div class="leader-avatar-row">
                            <div class="leader-avatar"><i class="fa-solid fa-user-tie"></i></div>
                            <div class="leader-info">
                                <span class="leader-role">Kepala Sekolah</span>
                                <h4 class="leader-name">Hendra Ridwan, S.PD, MM</h4>
                            </div>
                        </div>

                        <div class="leader-avatar-row" style="margin-top: 1.25rem; border-top: 1px solid #f1f5f9; padding-top: 1.25rem;">
                            <div class="leader-avatar avatar-tpk" style="background-color: #eff6ff; color: #1e3a8a;"><i class="fa-solid fa-user-gear"></i></div>
                            <div class="leader-info">
                                <span class="leader-role">Operator Sekolah</span>
                                <h4 class="leader-name">FITRI HALIMATUSYADIYAH</h4>
                            </div>
                        </div>

                        <div class="leader-avatar-row" style="margin-top: 1.25rem; border-top: 1px solid #f1f5f9; padding-top: 1.25rem;">
                            <div class="leader-avatar avatar-tpk"><i class="fa-solid fa-user-pen"></i></div>
                            <div class="leader-info">
                                <span class="leader-role">Tim Pengembang Kurikulum (TPK)</span>
                                <h4 class="leader-name">Julia harjanty, S.Pd Gr</h4>
                                <span class="leader-contact"><i class="fa-solid fa-phone"></i> 0895332340939</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Panel: Informasi Kontak & Layanan (White Card) -->
                <div class="dashboard-panel panel-tertiary">
                    <div class="panel-badge badge-blue">Komunikasi & Hubungan</div>
                    <h3 class="panel-title-dark"><i class="fa-solid fa-circle-info"></i> Kontak Resmi</h3>

                    <div class="contact-card-list">
                        <div class="contact-card-item">
                            <div class="contact-item-icon"><i class="fa-solid fa-envelope-open-text"></i></div>
                            <div class="contact-item-text">
                                <span class="contact-label">Email Korespondensi</span>
                                <span class="contact-value">sdncimuning3bekasi@gmail.com</span>
                            </div>
                        </div>
                        <div class="contact-card-item">
                            <div class="contact-item-icon"><i class="fa-solid fa-location-dot"></i></div>
                            <div class="contact-item-text">
                                <span class="contact-label">Kelurahan</span>
                                <span class="contact-value">Cimuning, Mustikajaya</span>
                            </div>
                        </div>
                        <div class="contact-card-item">
                            <div class="contact-item-icon"><i class="fa-solid fa-city"></i></div>
                            <div class="contact-item-text">
                                <span class="contact-label">Kota</span>
                                <span class="contact-value">Bekasi, Jawa Barat</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Overview Grid (Flat styles, no hover effect) -->
            <div class="stats-overview-grid">
                <div class="stat-badge-card">
                    <div class="stat-badge-icon"><i class="fa-solid fa-users"></i></div>
                    <div class="stat-badge-number">850</div>
                    <div class="stat-badge-label">Siswa Aktif</div>
                </div>
                <div class="stat-badge-card">
                    <div class="stat-badge-icon"><i class="fa-solid fa-user-tie"></i></div>
                    <div class="stat-badge-number">36</div>
                    <div class="stat-badge-label">Guru & Security</div>
                </div>
                <div class="stat-badge-card">
                    <div class="stat-badge-icon"><i class="fa-solid fa-school"></i></div>
                    <div class="stat-badge-number">12</div>
                    <div class="stat-badge-label">Ruang Kelas</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Keadaan Siswa Section (Screenshot Table Data) -->
    <section class="section-padding">
        <div class="container">
            <div class="section-header" style="text-align: center; margin-bottom: 3rem;">
                <h2>Statistik Keadaan Siswa</h2>
                <p>Distribusi jumlah siswa per kelas berdasarkan data terbaru di SDN CIMUNING III</p>
            </div>

            <div class="table-responsive">
                <table class="student-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kelas</th>
                            <th>Laki-Laki (L)</th>
                            <th>Perempuan (P)</th>
                            <th>Jumlah Siswa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td data-label="No">1</td>
                            <td data-label="Kelas">Kelas 1</td>
                            <td data-label="Laki-Laki (L)">70</td>
                            <td data-label="Perempuan (P)">58</td>
                            <td data-label="Jumlah Siswa">128</td>
                        </tr>
                        <tr>
                            <td data-label="No">2</td>
                            <td data-label="Kelas">Kelas 2</td>
                            <td data-label="Laki-Laki (L)">83</td>
                            <td data-label="Perempuan (P)">72</td>
                            <td data-label="Jumlah Siswa">155</td>
                        </tr>
                        <tr>
                            <td data-label="No">3</td>
                            <td data-label="Kelas">Kelas 3</td>
                            <td data-label="Laki-Laki (L)">84</td>
                            <td data-label="Perempuan (P)">75</td>
                            <td data-label="Jumlah Siswa">159</td>
                        </tr>
                        <tr>
                            <td data-label="No">4</td>
                            <td data-label="Kelas">Kelas 4</td>
                            <td data-label="Laki-Laki (L)">72</td>
                            <td data-label="Perempuan (P)">66</td>
                            <td data-label="Jumlah Siswa">138</td>
                        </tr>
                        <tr>
                            <td data-label="No">5</td>
                            <td data-label="Kelas">Kelas 5</td>
                            <td data-label="Laki-Laki (L)">75</td>
                            <td data-label="Perempuan (P)">67</td>
                            <td data-label="Jumlah Siswa">142</td>
                        </tr>
                        <tr>
                            <td data-label="No">6</td>
                            <td data-label="Kelas">Kelas 6</td>
                            <td data-label="Laki-Laki (L)">72</td>
                            <td data-label="Perempuan (P)">56</td>
                            <td data-label="Jumlah Siswa">128</td>
                        </tr>
                        <tr>
                            <td data-label="No">-</td>
                            <td data-label="Kelas"><strong>TOTAL</strong></td>
                            <td data-label="Laki-Laki (L)"><strong>456</strong></td>
                            <td data-label="Perempuan (P)"><strong>394</strong></td>
                            <td data-label="Jumlah Siswa"><strong>850</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
<?= $this->endSection() ?>
