<?= $this->extend('layout/main') ?>

<?= $this->section('page_css') ?>
<style>
    .dashboard-container {
        padding: 3.5rem 0;
        background-color: #fafbfc;
        min-height: calc(100vh - var(--navbar-height));
    }

    /* Clean Modern Split Dashboard Layout */
    .custom-dashboard-layout {
        display: grid;
        grid-template-columns: 1fr 1.8fr;
        gap: 4rem;
        align-items: start;
        margin-top: 1rem;
    }

    .dashboard-sidebar {
        text-align: left;
        min-width: 0;
    }

    .sidebar-brand-badge {
        display: inline-block;
        background-color: #eff6ff;
        color: #1d4ed8;
        font-size: 0.65rem;
        font-weight: 800;
        padding: 0.35rem 0.75rem;
        border-radius: 6px;
        letter-spacing: 1px;
        font-family: var(--font-heading);
        margin-bottom: 1rem;
    }

    .sidebar-main-title {
        font-family: var(--font-heading);
        font-size: 2.75rem;
        font-weight: 900;
        line-height: 1.05;
        margin: 0 0 0.75rem 0;
        letter-spacing: -0.04em;
        background: linear-gradient(135deg, #0f172a 0%, #2563eb 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .sidebar-subtitle {
        color: #64748b;
        font-size: 0.95rem;
        line-height: 1.5;
        margin: 0 0 2.5rem 0;
        font-weight: 500;
    }

    /* Vertical Stats Feed */
    .vertical-stats-container {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .vertical-stat-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.25rem 0;
        border-bottom: 1px solid #e2e8f0;
    }

    .vertical-stat-row:last-child {
        border-bottom: none;
    }

    .vertical-stat-info {
        display: flex;
        align-items: center;
        gap: 0.85rem;
    }

    .vertical-stat-indicator {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .bg-blue-dot { background-color: #3b82f6; }
    .bg-indigo-dot { background-color: #6366f1; }
    .bg-green-dot { background-color: #10b981; }
    .bg-amber-dot { background-color: #f59e0b; }
    .bg-red-dot { background-color: #ef4444; }

    .vertical-stat-name {
        font-size: 0.9rem;
        font-weight: 600;
        color: #475569;
    }

    .vertical-stat-value {
        font-family: var(--font-heading);
        font-size: 1.75rem;
        font-weight: 850;
        color: var(--dark-color);
        letter-spacing: -0.03em;
        line-height: 1;
    }

    /* Right Side: Details Stacked Sections */
    .dashboard-main-content {
        display: flex;
        flex-direction: column;
        gap: 2rem;
        min-width: 0;
    }

    .details-section {
        background: #ffffff;
        border-radius: 24px;
        padding: 2.25rem;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.015);
        text-align: left;
    }

    .details-section-header {
        margin-bottom: 1.75rem;
        border-bottom: 1px solid #f8fafc;
        padding-bottom: 1rem;
    }

    .details-section-header h3 {
        font-family: var(--font-heading);
        font-size: 1.2rem;
        font-weight: 850;
        color: var(--dark-color);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.65rem;
        letter-spacing: -0.02em;
    }

    .details-section-header p {
        font-size: 0.82rem;
        color: #64748b;
        margin: 0.35rem 0 0 0;
        font-weight: 500;
        line-height: 1.4;
    }

    .chart-canvas-wrapper {
        position: relative;
        width: 100%;
        overflow: hidden;
    }

    .chart-canvas-wrapper canvas {
        max-width: 100% !important;
        height: auto !important;
    }

    .chart-canvas-wrapper.bar-wrapper {
        height: 260px;
    }

    /* Reset List Minimalist styling */
    .reset-list-container {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .reset-list-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.15rem 0;
        border-bottom: 1px solid #f1f5f9;
        gap: 1.25rem;
    }

    .reset-list-item:last-child {
        border-bottom: none;
    }

    .reset-user-details {
        display: flex;
        align-items: center;
        gap: 1rem;
        min-width: 0;
    }

    .reset-user-avatar {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background-color: #fef2f2;
        color: #dc2626;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 850;
        font-size: 0.95rem;
        font-family: var(--font-heading);
        flex-shrink: 0;
        border: 1px solid #fee2e2;
    }

    .reset-user-info {
        display: flex;
        flex-direction: column;
        gap: 0.15rem;
        min-width: 0;
        text-align: left;
    }

    .reset-user-name {
        font-weight: 750;
        color: #0f172a;
        font-size: 0.92rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .reset-user-meta {
        font-size: 0.78rem;
        color: #64748b;
        font-weight: 500;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .btn-reset-minimal {
        background-color: #0f172a;
        color: #ffffff !important;
        border: none;
        border-radius: 8px;
        padding: 0.55rem 1.15rem;
        font-size: 0.78rem;
        font-weight: 700;
        font-family: var(--font-heading);
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease;
        white-space: nowrap;
    }

    .btn-reset-minimal:hover {
        background-color: #e11d48;
    }

    /* Responsive styling for split layout */
    @media (max-width: 992px) {
        .custom-dashboard-layout {
            grid-template-columns: 1fr;
            gap: 2.5rem;
        }
        .dashboard-sidebar {
            position: static;
        }
        .sidebar-subtitle {
            margin-bottom: 1.5rem;
        }
        .vertical-stats-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.25rem;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            padding: 1.5rem 0;
        }
        .vertical-stat-row {
            flex-direction: column;
            align-items: flex-start;
            padding: 0;
            border-bottom: none;
            gap: 0.5rem;
        }
        .vertical-stat-value {
            font-size: 2rem;
        }
    }

    @media (max-width: 768px) {
        .vertical-stats-container {
            grid-template-columns: repeat(2, 1fr);
        }
        .details-section {
            padding: 1.75rem;
        }
    }

    @media (max-width: 576px) {
        .vertical-stats-container {
            grid-template-columns: 1fr;
            gap: 1rem;
            padding: 1rem 0;
        }
        .vertical-stat-row {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 0.75rem;
        }
        .vertical-stat-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
        .vertical-stat-value {
            font-size: 1.5rem;
        }
        .reset-list-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.85rem;
        }
        .btn-reset-minimal {
            width: 100%;
            text-align: center;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="dashboard-container">
    <div class="container">
        
        <!-- Split Dashboard Layout -->
        <div class="custom-dashboard-layout">
            <!-- Left Side: Editorial Executive Summary -->
            <div class="dashboard-sidebar">
                <div class="dashboard-sidebar-header">
                    <span class="sidebar-brand-badge">SISTEM PERPUSTAKAAN</span>
                    <h1 class="sidebar-main-title">Panel Kontrol</h1>
                    <p class="sidebar-subtitle">Analisis metrik utama perpustakaan SDN Cimuning 3 hari ini.</p>
                </div>

                <!-- Vertical Stats List -->
                <div class="vertical-stats-container">
                    <!-- Stat 1: Total Judul -->
                    <div class="vertical-stat-row">
                        <div class="vertical-stat-info">
                            <span class="vertical-stat-indicator bg-blue-dot"></span>
                            <span class="vertical-stat-name">Total Judul Buku</span>
                        </div>
                        <span class="vertical-stat-value"><?= number_format($total_books) ?></span>
                    </div>

                    <!-- Stat 2: Siswa Terdaftar -->
                    <div class="vertical-stat-row">
                        <div class="vertical-stat-info">
                            <span class="vertical-stat-indicator bg-indigo-dot"></span>
                            <span class="vertical-stat-name">Siswa Terdaftar</span>
                        </div>
                        <span class="vertical-stat-value"><?= number_format($total_students) ?></span>
                    </div>

                    <!-- Stat 3: Sedang Dipinjam -->
                    <div class="vertical-stat-row">
                        <div class="vertical-stat-info">
                            <span class="vertical-stat-indicator bg-green-dot"></span>
                            <span class="vertical-stat-name">Sedang Dipinjam</span>
                        </div>
                        <span class="vertical-stat-value"><?= number_format($total_borrowed) ?></span>
                    </div>

                    <!-- Stat 4: Overdue -->
                    <div class="vertical-stat-row">
                        <div class="vertical-stat-info">
                            <span class="vertical-stat-indicator bg-amber-dot"></span>
                            <span class="vertical-stat-name">Keterlambatan</span>
                        </div>
                        <span class="vertical-stat-value"><?= number_format($total_late) ?></span>
                    </div>

                    <!-- Stat 5: Buku Hilang -->
                    <div class="vertical-stat-row">
                        <div class="vertical-stat-info">
                            <span class="vertical-stat-indicator bg-red-dot"></span>
                            <span class="vertical-stat-name">Buku Hilang</span>
                        </div>
                        <span class="vertical-stat-value"><?= number_format($total_lost) ?></span>
                    </div>
                </div>
            </div>

            <!-- Right Side: Content Panels Stack -->
            <div class="dashboard-main-content">
                
                <!-- Section 1: Popular Books -->
                <div class="details-section">
                    <div class="details-section-header">
                        <h3><i class="fa-solid fa-chart-line" style="color: #3b82f6; font-size: 1rem;"></i> Buku Paling Populer</h3>
                        <p>Statistik 5 buku yang paling sering dipinjam oleh siswa saat ini.</p>
                    </div>
                    <?php if (!empty($top_borrowed)): ?>
                        <div class="chart-canvas-wrapper bar-wrapper">
                            <canvas id="topBorrowedChart"></canvas>
                        </div>
                    <?php else: ?>
                        <div class="chart-empty-state">
                            <div style="font-size: 2rem; color: #94a3b8; margin-bottom: 0.5rem;"><i class="fa-solid fa-chart-simple"></i></div>
                            <h5>Belum Ada Data Peminjaman</h5>
                            <p>Visualisasi buku terpopuler akan otomatis muncul saat siswa mengajukan peminjaman buku.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Section 2: Forgot Password Reset Queue -->
                <div class="details-section">
                    <div class="details-section-header">
                        <h3><i class="fa-solid fa-key" style="color: #e11d48; font-size: 1rem;"></i> Laporan Lupa Password</h3>
                        <p>Daftar siswa yang mengirimkan laporan lupa password untuk diperbarui oleh Admin.</p>
                    </div>
                    <div style="width: 100%;">
                        <?php if (!empty($password_resets)): ?>
                            <div class="reset-list-container">
                                <?php foreach ($password_resets as $req): ?>
                                    <div class="reset-list-item">
                                        <div class="reset-user-details">
                                            <div class="reset-user-avatar">
                                                <?= strtoupper(substr($req['student_name'] ?? 'U', 0, 1)) ?>
                                            </div>
                                            <div class="reset-user-info">
                                                <span class="reset-user-name"><?= esc($req['student_name']) ?></span>
                                                <span class="reset-user-meta">Kelas <?= esc($req['student_class']) ?> • <?= date('d M Y H:i', strtotime($req['created_at'])) ?></span>
                                            </div>
                                        </div>
                                        <button class="btn-reset-minimal btn-reset-pw" 
                                                data-id="<?= $req['id_reset'] ?>"
                                                data-name="<?= esc($req['student_name'], 'attr') ?>">
                                            Reset Password
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div style="text-align: center; color: #94a3b8; padding: 3rem 1rem;">
                                <div style="font-size: 2rem; margin-bottom: 0.5rem; color: #cbd5e1;"><i class="fa-solid fa-circle-check"></i></div>
                                <h5 style="color: #64748b; font-weight: 700; margin-bottom: 0.25rem;">Semua Aman</h5>
                                <p style="font-size: 0.8rem; color: #94a3b8; margin: 0;">Tidak ada laporan lupa password pending dari siswa.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>

        <!-- Reset Password Modal -->
        <div id="resetPasswordModal" class="custom-modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(15,23,42,0.15); align-items: center; justify-content: center;">
            <div class="custom-modal-card" style="background: #ffffff; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.06); width: 100%; max-width: 420px; overflow: hidden; position: relative; border: 1px solid #e2e8f0; padding: 2rem; box-sizing: border-box;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h4 style="font-family: var(--font-heading); font-size: 1.25rem; font-weight: 800; color: var(--dark-color); margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fa-solid fa-key" style="color: #e11d48;"></i> Reset Password
                    </h4>
                    <button type="button" class="close-reset-modal-btn" style="background: none; border: none; font-size: 1.25rem; color: #94a3b8; cursor: pointer;"><i class="fa-solid fa-xmark"></i></button>
                </div>
                
                <form id="reset-password-form" action="<?= base_url('admin/reset-password') ?>" method="POST" style="display: flex; flex-direction: column; gap: 1rem;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_reset" id="reset-id-input">
                    
                    <div style="display: flex; flex-direction: column; gap: 0.35rem; text-align: left;">
                        <span style="font-size: 0.75rem; font-weight: 700; color: #64748b;">Nama Siswa:</span>
                        <span id="reset-student-name" style="font-size: 0.95rem; font-weight: 800; color: var(--dark-color);">-</span>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 0.35rem; text-align: left; position: relative;">
                        <label for="new-password-input" style="font-size: 0.75rem; font-weight: 700; color: #64748b;">Password Baru:</label>
                        <div style="position: relative; width: 100%;">
                            <input type="password" name="password" id="new-password-input" minlength="6" placeholder="Minimal 6 karakter" required 
                                   style="width: 100%; padding: 0.75rem 2.5rem 0.75rem 1rem; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 0.9rem; box-sizing: border-box; outline: none;">
                            <i class="fa-solid fa-eye password-toggle-icon" style="position: absolute; right: 1rem; top: 50%; transform: translateY(-50%); color: #94a3b8; cursor: pointer;"></i>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; border-radius: 10px; font-weight: 600; padding: 0.8rem; margin-top: 0.5rem; background: linear-gradient(135deg, #e11d48 0%, #be123c 100%); border: none; color: white; cursor: pointer;">Simpan Password Baru</button>
                </form>
            </div>
        </div>

    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('page_js') ?>
<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1. Chart: Top Borrowed Books (Horizontal Bar)
    <?php if (!empty($top_borrowed)): ?>
        const ctxTop = document.getElementById('topBorrowedChart').getContext('2d');
        const gradTop = ctxTop.createLinearGradient(0, 0, 500, 0);
        gradTop.addColorStop(0, '#60a5fa');
        gradTop.addColorStop(1, '#1e3a8a');
        
        new Chart(ctxTop, {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_column($top_borrowed, 'book_title')) ?>,
                datasets: [{
                    label: 'Jumlah Dipinjam',
                    data: <?= json_encode(array_column($top_borrowed, 'borrow_count')) ?>,
                    backgroundColor: gradTop,
                    hoverBackgroundColor: '#2563eb',
                    borderRadius: 8,
                    borderSkipped: false,
                    barThickness: 16
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleFont: { family: 'Outfit', size: 12, weight: 'bold' },
                        bodyFont: { family: 'Inter', size: 11 },
                        padding: 10,
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            label: function(context) { return `Dipinjam: ${context.parsed.x} kali`; }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: '#f1f5f9' },
                        ticks: { font: { family: 'Inter', size: 11 }, color: '#64748b', stepSize: 1 }
                    },
                    y: {
                        grid: { display: false },
                        ticks: {
                            font: { family: 'Outfit', size: 11, weight: '600' },
                            color: '#334155',
                            callback: function(value) {
                                const label = this.getLabelForValue(value);
                                return label.length > 25 ? label.substr(0, 25) + '...' : label;
                            }
                        }
                    }
                }
            }
        });
    <?php endif; ?>




    // 4. Handle Password Reset Modal and AJAX submission
    const resetModal = document.getElementById('resetPasswordModal');
    const resetForm = document.getElementById('reset-password-form');
    const resetIdInput = document.getElementById('reset-id-input');
    const resetStudentName = document.getElementById('reset-student-name');
    const closeResetModalBtn = document.querySelector('.close-reset-modal-btn');

    // Attach click listener for "Reset" (Ubah Password) buttons
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('.btn-reset-pw');
        if (btn) {
            const idReset = btn.getAttribute('data-id');
            const studentName = btn.getAttribute('data-name');
            
            if (resetIdInput && resetStudentName && resetModal) {
                resetIdInput.value = idReset;
                resetStudentName.textContent = studentName;
                resetModal.style.display = 'flex';
            }
        }
    });

    if (closeResetModalBtn && resetModal) {
        closeResetModalBtn.addEventListener('click', () => {
            resetModal.style.display = 'none';
            if (resetForm) resetForm.reset();
        });
    }

    if (resetModal) {
        resetModal.addEventListener('click', (e) => {
            if (e.target === resetModal) {
                resetModal.style.display = 'none';
                if (resetForm) resetForm.reset();
            }
        });
    }

    if (resetForm) {
        resetForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = resetForm.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;

            const formData = new FormData(resetForm);
            fetch(resetForm.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (submitBtn) submitBtn.disabled = false;
                if (data.status === 'success') {
                    showToast(data.message, 'success', 'Berhasil');
                    resetModal.style.display = 'none';
                    resetForm.reset();
                    // Reload page to update queue
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    showToast(data.message, 'error', 'Gagal');
                }
            })
            .catch(err => {
                if (submitBtn) submitBtn.disabled = false;
                console.error(err);
                showToast('Terjadi kesalahan jaringan!', 'error', 'Gagal');
            });
        });
    }
});
</script>
<?= $this->endSection() ?>
