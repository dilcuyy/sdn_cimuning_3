/* =========================================================================
   GLOBAL JAVASCRIPT - SDN PADURENAN 1
   ========================================================================= */

const skeletonStartTime = Date.now();
window.addEventListener('load', () => {
    const loader = document.getElementById('global-skeleton-loader');
    if (loader) {
        const elapsedTime = Date.now() - skeletonStartTime;
        const minDisplayTime = 400; // 400ms min display time for visual elegance
        const delay = Math.max(0, minDisplayTime - elapsedTime);

        setTimeout(() => {
            loader.style.transition = 'opacity 0.4s cubic-bezier(0.4, 0, 0.2, 1), visibility 0.4s';
            loader.style.opacity = '0';
            loader.style.visibility = 'hidden';
            setTimeout(() => {
                loader.style.display = 'none';
            }, 400);
        }, delay);
    }
});

// Expose Toast system globally at load-time to prevent race conditions on page load
const showToast = (message, type = 'success', title = '') => {
    const container = document.getElementById('toast-container');
    if (!container) return;

    if (!title) {
        if (type === 'success') title = 'Sukses';
        else if (type === 'error') title = 'Gagal';
        else if (type === 'warning') title = 'Peringatan';
        else title = 'Pemberitahuan';
    }

    const card = document.createElement('div');
    card.className = `toast-card toast-${type}`;
    
    let iconClass = 'fa-solid fa-circle-check';
    if (type === 'error') iconClass = 'fa-solid fa-circle-xmark';
    else if (type === 'warning') iconClass = 'fa-solid fa-triangle-exclamation';
    else if (type === 'info') iconClass = 'fa-solid fa-circle-info';

    card.innerHTML = `
        <div class="toast-accent-bar"></div>
        <div class="toast-icon-wrapper">
            <i class="${iconClass}"></i>
        </div>
        <div class="toast-content">
            <span class="toast-title">${title}</span>
            <span class="toast-desc">${message}</span>
        </div>
        <button class="toast-close-btn" aria-label="Close Toast">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <div class="toast-progress">
            <div class="toast-progress-bar"></div>
        </div>
    `;

    container.appendChild(card);

    card.offsetHeight;
    card.classList.add('show');

    const progressBar = card.querySelector('.toast-progress-bar');
    const duration = 4000;
    let startTime = null;
    let animFrame;

    function animateProgress(timestamp) {
        if (!startTime) startTime = timestamp;
        const elapsed = timestamp - startTime;
        const progress = Math.max(0, 1 - (elapsed / duration));
        progressBar.style.transform = `scaleX(${progress})`;

        if (elapsed < duration) {
            animFrame = requestAnimationFrame(animateProgress);
        } else {
            dismissToast();
        }
    }

    animFrame = requestAnimationFrame(animateProgress);

    function dismissToast() {
        cancelAnimationFrame(animFrame);
        card.classList.remove('show');
        card.classList.add('hide');
        setTimeout(() => {
            card.remove();
        }, 450);
    }

    card.querySelector('.toast-close-btn').addEventListener('click', dismissToast);
};

window.showToast = showToast;
window.showCustomAlert = (message, type = 'success', title = 'Pemberitahuan') => {
    showToast(message, type, title);
};

document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile Menu Toggle
    const mobileToggle = document.getElementById('mobile-toggle');
    const navMenu = document.getElementById('nav-menu');
    
    if (mobileToggle && navMenu) {
        mobileToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            
            // Toggle hamburger icon animation
            const spans = mobileToggle.querySelectorAll('span');
            spans[0].style.transform = navMenu.classList.contains('active') ? 'rotate(45deg) translate(6px, 6px)' : 'none';
            spans[1].style.opacity = navMenu.classList.contains('active') ? '0' : '1';
            spans[2].style.transform = navMenu.classList.contains('active') ? 'rotate(-45deg) translate(5px, -5px)' : 'none';
        });
    }

    // 2. Navbar Shrink on Scroll
    const navbar = document.getElementById('navbar-header');
    
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }

    // Toast Notification System is loaded globally at top level

    // 3. Functional Newsletter AJAX Form
    const newsletterForm = document.getElementById('newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const emailInput = newsletterForm.querySelector('input[type="email"]');
            const email = emailInput.value.trim();
            const submitBtn = newsletterForm.querySelector('button[type="submit"]');
            
            if (email) {
                // Disable button and show loading state
                const originalBtnHtml = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

                const formData = new FormData();
                formData.append('email', email);

                fetch(SITE_BASE_URL + 'subscribe', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        showCustomAlert(data.message, 'success', 'Berhasil Berlangganan');
                        emailInput.value = '';
                    } else {
                        showCustomAlert(data.message, 'error', 'Gagal Berlangganan');
                    }
                })
                .catch(err => {
                    console.error(err);
                    showCustomAlert('Terjadi kesalahan koneksi. Silakan coba lagi nanti.', 'error', 'Error');
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnHtml;
                });
            }
        });
    }

    // 4. Admin CMS Inline Editing (Text & Images)
    const editTexts = document.querySelectorAll('.edit-text-btn');
    const editImages = document.querySelectorAll('.edit-image-btn');

    if (editTexts.length > 0 || editImages.length > 0) {
        // Create dynamic modal dialog for text editing
        const cmsModal = document.createElement('div');
        cmsModal.id = 'cmsTextModal';
        cmsModal.style.cssText = `
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            align-items: center;
            justify-content: center;
        `;
        cmsModal.innerHTML = `
            <div style="background-color: #ffffff; padding: 2.5rem; border-radius: 8px; width: 90%; max-width: 500px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); position: relative; font-family: sans-serif;">
                <span id="cmsCloseBtn" style="position: absolute; top: 1rem; right: 1.25rem; font-size: 1.5rem; font-weight: bold; cursor: pointer; color: #64748b;">&times;</span>
                <h3 style="margin: 0 0 0.5rem 0; color: #1e293b; font-size: 1.25rem;" id="cmsModalTitle">Ubah Konten</h3>
                <p style="font-size: 0.85rem; color: #64748b; margin: 0 0 1.5rem 0;" id="cmsModalLabel">Edit isi kolom teks</p>
                <div style="margin-bottom: 1.5rem;">
                    <textarea id="cmsModalInput" style="width: 100%; min-height: 120px; padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 4px; font-family: inherit; font-size: 0.95rem; resize: vertical; outline: none; box-sizing: border-box;"></textarea>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 0.75rem;">
                    <button id="cmsCancelBtn" style="padding: 0.6rem 1.25rem; background-color: #f1f5f9; color: #475569; border: none; border-radius: 4px; font-weight: 600; cursor: pointer; font-size: 0.85rem;">Batal</button>
                    <button id="cmsSaveBtn" style="padding: 0.6rem 1.25rem; background-color: #1a56df; color: #ffffff; border: none; border-radius: 4px; font-weight: 600; cursor: pointer; font-size: 0.85rem;">Simpan Perubahan</button>
                </div>
            </div>
        `;
        document.body.appendChild(cmsModal);

        const cmsClose = document.getElementById('cmsCloseBtn');
        const cmsCancel = document.getElementById('cmsCancelBtn');
        const cmsSave = document.getElementById('cmsSaveBtn');
        const cmsInput = document.getElementById('cmsModalInput');
        const cmsTitle = document.getElementById('cmsModalTitle');
        const cmsLabel = document.getElementById('cmsModalLabel');

        let currentActiveBtn = null;

        const hideCmsModal = () => {
            cmsModal.style.display = 'none';
            cmsInput.value = '';
            currentActiveBtn = null;
        };

        if (cmsClose) cmsClose.addEventListener('click', hideCmsModal);
        if (cmsCancel) cmsCancel.addEventListener('click', hideCmsModal);
        cmsModal.addEventListener('click', (e) => {
            if (e.target === cmsModal) hideCmsModal();
        });

        // Trigger Text Editing
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('.edit-text-btn');
            if (btn) {
                e.preventDefault();
                currentActiveBtn = btn;
                const label = btn.getAttribute('data-label') || 'Edit Konten';
                const parent = btn.parentElement;
                
                // Get text node contents, ignoring other tags (like the button itself)
                let textVal = '';
                Array.from(parent.childNodes).forEach(node => {
                    if (node.nodeType === Node.TEXT_NODE) {
                        textVal += node.textContent;
                    }
                });
                textVal = textVal.trim().replace(/^"|"$/g, ''); // strip quotes

                cmsTitle.textContent = 'Ubah ' + label;
                cmsLabel.textContent = 'Silakan masukkan perubahan untuk data ini.';
                cmsInput.value = textVal;
                cmsModal.style.display = 'flex';
                cmsInput.focus();
            }
        });

        // Save Text Changes
        cmsSave.addEventListener('click', () => {
            if (!currentActiveBtn) return;
            const table = currentActiveBtn.getAttribute('data-table');
            const id = currentActiveBtn.getAttribute('data-id');
            const field = currentActiveBtn.getAttribute('data-field');
            const val = cmsInput.value.trim();

            if (!val) {
                alert('Teks tidak boleh kosong!');
                return;
            }

            cmsSave.disabled = true;
            cmsSave.textContent = 'Menyimpan...';

            const formData = new FormData();
            formData.append('table', table);
            formData.append('id', id);
            formData.append('field', field);
            formData.append('value', val);

            fetch(SITE_BASE_URL + 'admin/update-content', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    location.reload(); // Refresh to show changes
                } else {
                    alert('Gagal memperbarui data: ' + data.message);
                }
            })
            .catch(err => {
                console.error(err);
                alert('Terjadi kesalahan koneksi saat menyimpan.');
            })
            .finally(() => {
                cmsSave.disabled = false;
                cmsSave.textContent = 'Simpan Perubahan';
                hideCmsModal();
            });
        });

        // Trigger Image Upload / Editing
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('.edit-image-btn');
            if (btn) {
                e.preventDefault();
                
                // Create temporary file input
                const fileInput = document.createElement('input');
                fileInput.type = 'file';
                fileInput.accept = 'image/*';
                
                fileInput.addEventListener('change', () => {
                    if (fileInput.files.length === 0) return;
                    
                    const file = fileInput.files[0];
                    const table = btn.getAttribute('data-table');
                    const id = btn.getAttribute('data-id');
                    const field = btn.getAttribute('data-field');
                    
                    const formData = new FormData();
                    formData.append('table', table);
                    formData.append('id', id);
                    formData.append('field', field);
                    formData.append('image', file);
                    
                    // Show a loading spinner on button
                    const originalHtml = btn.innerHTML;
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
                    
                    fetch(SITE_BASE_URL + 'admin/update-image', {
                        method: 'POST',
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'success') {
                            alert('Gambar berhasil diperbarui!');
                            location.reload(); // Reload page to update UI
                        } else {
                            alert('Gagal mengunggah gambar: ' + data.message);
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        alert('Terjadi kesalahan koneksi saat mengunggah.');
                    })
                    .finally(() => {
                        btn.disabled = false;
                        btn.innerHTML = originalHtml;
                    });
                });
                
                fileInput.click();
            }
        });
    }

    // =========================================================================
    // CUSTOM LOGOUT & AUTH MODALS CONTROLLER
    // =========================================================================

    const logoutModal = document.getElementById('customLogoutModal');
    const navLogoutBtn = document.getElementById('nav-logout-btn');
    const logoutCancelBtn = document.getElementById('logout-cancel-btn');

    if (logoutModal) {
        if (navLogoutBtn) {
            navLogoutBtn.addEventListener('click', (e) => {
                e.preventDefault();
                logoutModal.style.display = 'flex';
            });
        }
        if (logoutCancelBtn) {
            logoutCancelBtn.addEventListener('click', () => {
                logoutModal.style.display = 'none';
            });
        }
        logoutModal.addEventListener('click', (e) => {
            if (e.target === logoutModal) {
                logoutModal.style.display = 'none';
            }
        });
    }

    const authModal = document.getElementById('customAuthModal');
    const navLoginBtn = document.getElementById('nav-login-btn');
    const authCloseBtn = document.getElementById('auth-close-btn');

    const authScreens = {
        role: document.getElementById('auth-screen-role'),
        admin: document.getElementById('auth-screen-admin-login'),
        siswa: document.getElementById('auth-screen-siswa-login'),
        signup: document.getElementById('auth-screen-siswa-signup'),
        forgot: document.getElementById('auth-screen-siswa-forgot')
    };

    const showAlert = (message, type) => {
        const alertEl = document.getElementById('auth-modal-alert');
        if (alertEl) {
            alertEl.style.display = 'block';
            alertEl.style.textAlign = 'left';
            alertEl.style.padding = '0.8rem 1.15rem';
            alertEl.style.borderRadius = '10px';
            alertEl.style.fontSize = '0.88rem';
            alertEl.style.lineHeight = '1.4';
            
            if (type === 'error') {
                alertEl.style.backgroundColor = '#fef2f2';
                alertEl.style.color = '#991b1b';
                alertEl.style.border = '1px solid #fee2e2';
                alertEl.innerHTML = '<i class="fa-solid fa-circle-exclamation" style="margin-right: 0.6rem; color: #ef4444; font-size: 1rem; vertical-align: middle;"></i> <span style="vertical-align: middle;">' + message + '</span>';
            } else if (type === 'success') {
                alertEl.style.backgroundColor = '#f0fdf4';
                alertEl.style.color = '#166534';
                alertEl.style.border = '1px solid #dcfce7';
                alertEl.innerHTML = '<i class="fa-solid fa-circle-check" style="margin-right: 0.6rem; color: #22c55e; font-size: 1rem; vertical-align: middle;"></i> <span style="vertical-align: middle;">' + message + '</span>';
            }
        }
    };

    const hideAlert = () => {
        const alertEl = document.getElementById('auth-modal-alert');
        if (alertEl) {
            alertEl.style.display = 'none';
            alertEl.textContent = '';
        }
    };

    const showAuthScreen = (screenName) => {
        Object.keys(authScreens).forEach(key => {
            if (authScreens[key]) {
                authScreens[key].style.display = key === screenName ? 'block' : 'none';
            }
        });
    };

    const openAuthModal = (startScreen = 'role') => {
        if (authModal) {
            hideAlert();
            showAuthScreen(startScreen);
            authModal.style.display = 'flex';
        }
    };

    const closeAuthModal = () => {
        if (authModal) {
            authModal.style.display = 'none';
        }
    };

    // Expose functions globally so other pages can trigger them
    window.openAuthModal = openAuthModal;
    window.closeAuthModal = closeAuthModal;
    window.openLogoutModal = () => {
        if (logoutModal) logoutModal.style.display = 'flex';
    };

    if (authModal) {
        if (navLoginBtn) {
            navLoginBtn.addEventListener('click', (e) => {
                e.preventDefault();
                openAuthModal('role');
            });
        }
        if (authCloseBtn) {
            authCloseBtn.addEventListener('click', closeAuthModal);
        }
        authModal.addEventListener('click', (e) => {
            if (e.target === authModal) {
                closeAuthModal();
            }
        });

        // Screen transitions
        const roleAdminBtn = document.getElementById('role-admin-btn');
        const roleSiswaBtn = document.getElementById('role-siswa-btn');
        const goToSignupBtn = document.getElementById('go-to-signup-btn');
        const goToSigninBtn = document.getElementById('go-to-signin-btn');
        const backToRoleBtns = document.querySelectorAll('.btn-back-to-role');
        const goToForgotBtn = document.getElementById('go-to-forgot-btn');
        const forgotBackBtn = document.getElementById('forgot-back-btn');

        if (roleAdminBtn) {
            roleAdminBtn.addEventListener('click', () => showAuthScreen('admin'));
        }
        if (roleSiswaBtn) {
            roleSiswaBtn.addEventListener('click', () => showAuthScreen('siswa'));
        }
        if (goToSignupBtn) {
            goToSignupBtn.addEventListener('click', (e) => {
                e.preventDefault();
                showAuthScreen('signup');
            });
        }
        if (goToSigninBtn) {
            goToSigninBtn.addEventListener('click', (e) => {
                e.preventDefault();
                showAuthScreen('siswa');
            });
        }
        if (goToForgotBtn) {
            goToForgotBtn.addEventListener('click', (e) => {
                e.preventDefault();
                hideAlert();
                showAuthScreen('forgot');
            });
        }
        if (forgotBackBtn) {
            forgotBackBtn.addEventListener('click', (e) => {
                e.preventDefault();
                hideAlert();
                showAuthScreen('siswa');
            });
        }
        backToRoleBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                showAuthScreen('role');
            });
        });

        const forgotForm = document.getElementById('siswa-forgot-form');
        if (forgotForm) {
            forgotForm.addEventListener('submit', (e) => {
                e.preventDefault();
                hideAlert();
                
                const formData = new FormData(forgotForm);
                fetch(forgotForm.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        showAlert(data.message, 'success');
                        forgotForm.reset();
                    } else {
                        showAlert(data.message, 'error');
                    }
                })
                .catch(err => {
                    console.error(err);
                    showAlert('Terjadi kesalahan koneksi!', 'error');
                });
            });
        }
    }

    // 5. Toggle Password Visibility
    document.addEventListener('click', (e) => {
        const toggle = e.target.closest('.password-toggle-icon');
        if (toggle) {
            const input = toggle.parentElement.querySelector('input');
            if (input) {
                if (input.type === 'password') {
                    input.type = 'text';
                    toggle.classList.remove('fa-eye');
                    toggle.classList.add('fa-eye-slash');
                } else {
                    input.type = 'password';
                    toggle.classList.remove('fa-eye-slash');
                    toggle.classList.add('fa-eye');
                }
            }
        }
    });

    // Parse session flashdata auto-triggers
    const sessionData = document.getElementById('auth-session-data');
    if (sessionData) {
        const err = sessionData.getAttribute('data-error');
        const succ = sessionData.getAttribute('data-success');
        const tab = sessionData.getAttribute('data-tab');

        if (err || succ) {
            openAuthModal(tab || 'role');
            if (err) {
                showAlert(err, 'error');
            } else if (succ) {
                showAlert(succ, 'success');
            }
        }
    }
    // 6. Notification Bell Popover Toggle
    const bellBtn = document.getElementById('notification-bell-btn');
    const popover = document.getElementById('notification-popover');
    if (bellBtn && popover) {
        bellBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            popover.style.display = popover.style.display === 'block' ? 'none' : 'block';
        });
        document.addEventListener('click', (e) => {
            if (!popover.contains(e.target) && e.target !== bellBtn) {
                popover.style.display = 'none';
            }
        });
    }


});

