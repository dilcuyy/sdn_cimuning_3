/* =========================================================================
   LIBRARY PAGE JAVASCRIPT - SDN PADURENAN 1
   ========================================================================= */

document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('library-search');
    const tabButtons = document.querySelectorAll('.lib-tab-btn');
    const classFilterContainer = document.getElementById('class-filter-container');
    const classPills = document.querySelectorAll('.class-pill');
    // State variables for books catalog
    let currentCategory = 'Buku Materi';
    let currentClass = 'all';
    let searchQuery = '';
    let currentPage = 1;
    const itemsPerPage = 12;

    // Pre-calculate lowercase properties for all books to boost performance
    if (window.allBooksData && Array.isArray(window.allBooksData)) {
        window.allBooksData.forEach(book => {
            book.title_lower = (book.title || '').toLowerCase();
            book.author_lower = (book.author || '').toLowerCase();
            book.category_lower = (book.category || '').toLowerCase();
            book.grade_class_lower = (book.grade_class || '').toLowerCase();
        });
    }

    // Function to filter and paginate books catalog dynamically
    function filterBooks() {
        const gridContainer = document.getElementById('books-grid-container');
        if (!gridContainer) return;

        const booksData = window.allBooksData || [];

        // 1. First round: check category, search, and class matches
        let matchingBooks = booksData.filter(book => {
            const matchesSearch = book.title_lower.includes(searchQuery) || book.author_lower.includes(searchQuery);
            const matchesCategory = currentCategory === 'all' || book.category_lower === currentCategory.toLowerCase();
            
            // Class filter check (only applicable for "Buku Materi")
            let matchesClass = true;
            if (currentCategory.toLowerCase() === 'buku materi' && currentClass !== 'all') {
                if (currentClass.toLowerCase() === 'lainnya') {
                    matchesClass = !book.grade_class_lower.includes('kelas 1') && 
                                   !book.grade_class_lower.includes('kelas 2') && 
                                   !book.grade_class_lower.includes('kelas 3') && 
                                   !book.grade_class_lower.includes('kelas 4') && 
                                   !book.grade_class_lower.includes('kelas 5') && 
                                   !book.grade_class_lower.includes('kelas 6');
                } else {
                    matchesClass = book.grade_class_lower.includes(currentClass.toLowerCase());
                }
            }
            
            return matchesSearch && matchesCategory && matchesClass;
        });

        // 2. Paginate matching books
        const totalPages = Math.ceil(matchingBooks.length / itemsPerPage);
        if (currentPage > totalPages) currentPage = Math.max(1, totalPages);

        const startIndex = (currentPage - 1) * itemsPerPage;
        const endIndex = startIndex + itemsPerPage;
        const pageBooks = matchingBooks.slice(startIndex, endIndex);

        // 3. Render matching books
        gridContainer.innerHTML = '';
        if (matchingBooks.length === 0) {
            gridContainer.innerHTML = `
                <div style="grid-column: 1 / -1; text-align: center; padding: 3.5rem 1rem; color: var(--text-color); opacity: 0.8;">
                    <i class="fa-solid fa-book-open" style="font-size: 2.5rem; margin-bottom: 0.75rem; color: var(--primary-color);"></i>
                    <p style="font-size: 1.05rem; font-weight: 700; margin-bottom: 0.25rem;">Tidak ada buku ditemukan</p>
                    <p style="font-size: 0.85rem; opacity: 0.8;">Coba cari dengan kata kunci lain atau ubah filter kategori/kelas.</p>
                </div>
            `;
            renderPagination(0);
            return;
        }

        let html = '';
        pageBooks.forEach(book => {
            const isAvailable = (parseInt(book.available_qty) || 0) > 0;
            const coverUrl = book.computed_cover || (window.siteBaseUrl + 'assets/picture/book_back_to_school.png');

            html += `
            <div class="lib-book-card" 
                 data-category="${book.category || ''}" 
                 data-book-title="${book.title || ''}" 
                 data-book-author="${book.author || ''}" 
                 data-grade-class="${book.grade_class || ''}"
                 data-role="${window.sessionRole || ''}">
                
                <div class="lib-cover-wrapper">
                    <img src="${coverUrl}" alt="${book.title || 'Buku'}" loading="lazy">
                    <div class="lib-book-badge">${book.category || ''}</div>
                    ${!isAvailable ? `
                        <div class="lib-borrowed-badge">
                            <i class="fa-solid fa-ban"></i> Dipinjam
                        </div>
                    ` : ''}
                    <div class="lib-book-overlay">
                        <div class="lib-book-overlay-title">${book.title || ''}</div>
                        <div class="lib-book-overlay-grade">${book.grade_class || ''}</div>
                    </div>
                </div>
                
                <div class="lib-book-info">
                    <div>
                        <h4 class="lib-book-title">${book.title || ''}</h4>
                        <p class="lib-book-author">Penulis: ${book.author || ''}</p>
                    </div>
                    
                    <div class="lib-book-meta">
                        <span class="lib-book-grade">${book.grade_class || ''}</span>
                        <span class="lib-book-status ${isAvailable ? 'status-available' : 'status-unavailable'}">
                            ${isAvailable ? `Sisa: ${book.available_qty} Buku` : 'Habis'}
                        </span>
                    </div>
                </div>
                
                <div class="lib-book-actions">
                    ${window.isAdmin ? `
                        <a href="${window.siteBaseUrl}admin/perpustakaan/edit/${book.id_book}" class="btn btn-primary" style="display: flex; align-items: center; justify-content: center; gap: 0.25rem;">
                            <i class="fa-solid fa-pen"></i> Edit
                        </a>
                        <a href="${window.siteBaseUrl}admin/perpustakaan/delete/${book.id_book}" class="btn btn-danger btn-delete-book" 
                           style="background-color: #ef4444; border-color: #ef4444; color: #ffffff; display: flex; align-items: center; justify-content: center; gap: 0.25rem;"
                           data-book-id="${book.id_book}"
                           data-book-title="${book.title.replace(/"/g, '&quot;')}">
                            <i class="fa-solid fa-trash"></i> Hapus
                        </a>
                    ` : `
                        ${isAvailable ? `
                            <a href="#" class="btn btn-secondary btn-pinjam" data-book-id="${book.id_book}" data-logged-in="${window.isLoggedIn}">Pinjam Buku</a>
                        ` : `
                            <button class="btn btn-secondary" disabled style="background-color: #cbd5e1; border-color: #cbd5e1; color: #64748b; cursor: not-allowed; width: 100%;">Habis</button>
                        `}
                    `}
                </div>
            </div>
            `;
        });
        gridContainer.innerHTML = html;

        // 3. Render pagination controls
        renderPagination(totalPages);
    }

    // Render pagination buttons dynamically
    function renderPagination(totalPages) {
        const paginationContainer = document.querySelector('.library-pagination');
        if (!paginationContainer) return;

        paginationContainer.innerHTML = '';
        if (totalPages <= 1) return;

        const rangeSize = 5;
        const startPage = Math.floor((currentPage - 1) / rangeSize) * rangeSize + 1;
        const endPage = Math.min(totalPages, startPage + rangeSize - 1);

        // Prev Page Button
        if (currentPage > 1) {
            const prevBtn = document.createElement('div');
            prevBtn.className = 'page-num';
            prevBtn.innerHTML = '<i class="fa-solid fa-chevron-left"></i>';
            prevBtn.title = "Halaman Sebelumnya";
            prevBtn.addEventListener('click', () => {
                currentPage--;
                filterBooks();
                document.getElementById('katalog')?.scrollIntoView({ behavior: 'smooth' });
            });
            paginationContainer.appendChild(prevBtn);
        }
        
        // Left "..."
        if (startPage > 1) {
            const firstEllipsis = document.createElement('div');
            firstEllipsis.className = 'page-num ellipsis-btn';
            firstEllipsis.textContent = '...';
            firstEllipsis.title = "Ke Halaman Pertama (1)";
            firstEllipsis.addEventListener('click', () => {
                currentPage = 1;
                filterBooks();
                document.getElementById('katalog')?.scrollIntoView({ behavior: 'smooth' });
            });
            paginationContainer.appendChild(firstEllipsis);
        }

        // Page numbers
        for (let i = startPage; i <= endPage; i++) {
            const pageBtn = document.createElement('div');
            pageBtn.className = `page-num ${i === currentPage ? 'active' : ''}`;
            pageBtn.textContent = i;
            pageBtn.addEventListener('click', () => {
                currentPage = i;
                filterBooks();
                document.getElementById('katalog')?.scrollIntoView({ behavior: 'smooth' });
            });
            paginationContainer.appendChild(pageBtn);
        }
        
        // Right "..."
        if (endPage < totalPages) {
            const lastEllipsis = document.createElement('div');
            lastEllipsis.className = 'page-num ellipsis-btn';
            lastEllipsis.textContent = '...';
            lastEllipsis.title = `Ke Halaman Terakhir (${totalPages})`;
            lastEllipsis.addEventListener('click', () => {
                currentPage = totalPages;
                filterBooks();
                document.getElementById('katalog')?.scrollIntoView({ behavior: 'smooth' });
            });
            paginationContainer.appendChild(lastEllipsis);
        }

        // Next Page Button
        if (currentPage < totalPages) {
            const nextBtn = document.createElement('div');
            nextBtn.className = 'page-num';
            nextBtn.innerHTML = '<i class="fa-solid fa-chevron-right"></i>';
            nextBtn.title = "Halaman Selanjutnya";
            nextBtn.addEventListener('click', () => {
                currentPage++;
                filterBooks();
                document.getElementById('katalog')?.scrollIntoView({ behavior: 'smooth' });
            });
            paginationContainer.appendChild(nextBtn);
        }
    }

    // 1. Search input event listener (Debounced for 150ms to boost performance)
    let searchTimeout;
    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                searchQuery = e.target.value.toLowerCase().trim();
                currentPage = 1; // Reset to page 1
                filterBooks();
            }, 150);
        });
    }

    // 1.5. Class filter pill event listeners
    if (classPills.length > 0) {
        classPills.forEach(pill => {
            pill.addEventListener('click', () => {
                classPills.forEach(p => p.classList.remove('active'));
                pill.classList.add('active');
                
                currentClass = pill.getAttribute('data-class') || 'all';
                currentPage = 1; // Reset to page 1
                filterBooks();
            });
        });
    }

    // 2. Tab button event listeners
    if (tabButtons.length > 0) {
        tabButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                tabButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                
                currentCategory = btn.getAttribute('data-category') || 'all';
                currentPage = 1; // Reset to page 1
                
                // Toggle visibility of class filter
                if (currentCategory.toLowerCase() === 'buku materi') {
                    if (classFilterContainer) classFilterContainer.classList.add('show');
                } else {
                    if (classFilterContainer) classFilterContainer.classList.remove('show');
                    // Reset class filter selection back to default "all"
                    currentClass = 'all';
                    if (classPills.length > 0) {
                        classPills.forEach(pill => {
                            if (pill.getAttribute('data-class') === 'all') {
                                pill.classList.add('active');
                            } else {
                                pill.classList.remove('active');
                            }
                        });
                    }
                }
                
                filterBooks();
            });
        });
    }

    // Initial catalog render
    filterBooks();

    // 3. Logic for Book Borrowing Redirect / Auth Trigger & Custom Delete Modal
    document.addEventListener('click', (e) => {
        // Prevent edit buttons from triggering other behaviors
        if (e.target.closest('.edit-image-btn') || e.target.closest('.edit-text-btn') || e.target.closest('.admin-edit-pencil-btn')) {
            return;
        }

        // Custom Delete Confirmation Modal Trigger
        const deleteBtn = e.target.closest('.btn-delete-book');
        if (deleteBtn) {
            e.preventDefault();
            const bookId = deleteBtn.getAttribute('data-book-id');
            const bookTitle = deleteBtn.getAttribute('data-book-title');
            
            const deleteModal = document.getElementById('delete-confirm-modal');
            const deleteTitleEl = document.getElementById('delete-book-title');
            const confirmDeleteLink = document.getElementById('confirm-delete-link');
            
            if (deleteModal && deleteTitleEl && confirmDeleteLink) {
                deleteTitleEl.textContent = bookTitle;
                confirmDeleteLink.href = deleteBtn.getAttribute('href');
                deleteModal.style.display = 'flex';
            }
            return;
        }

        // Borrowing Trigger
        const btnPinjam = e.target.closest('.btn-pinjam');
        if (btnPinjam) {
            e.preventDefault();

            // Intercept admin role clicking on book card to prevent borrowing
            if (window.sessionRole === 'admin' || window.sessionRole === 'superadmin' || window.isAdmin === true) {
                if (window.showCustomAlert) {
                    window.showCustomAlert('Akun Admin tidak dapat meminjam buku.', 'error', 'Peminjaman Dilarang');
                } else {
                    alert('Akun Admin tidak dapat meminjam buku.');
                }
                return;
            }

            // Authorization check
            const isLoggedIn = btnPinjam.getAttribute('data-logged-in') === 'true';
            if (!isLoggedIn) {
                if (window.openAuthModal) {
                    window.openAuthModal('siswa');
                    // Show message inside the modal alert box
                    setTimeout(() => {
                        const alertEl = document.getElementById('auth-modal-alert');
                        if (alertEl) {
                            alertEl.textContent = 'Silakan masuk (login) terlebih dahulu untuk meminjam buku.';
                            alertEl.style.display = 'block';
                            alertEl.style.backgroundColor = '#fde8e8';
                            alertEl.style.color = '#e74c3c';
                            alertEl.style.border = '1px solid #f8b4b4';
                        }
                    }, 50);
                } else {
                    alert('Silakan masuk (login) terlebih dahulu untuk meminjam buku.');
                }
                return;
            }

            const bookId = btnPinjam.getAttribute('data-book-id');
            window.location.href = SITE_BASE_URL + 'perpustakaan/pinjam/' + bookId;
        }
    });

    // Event listeners to close the delete modal
    const closeDeleteModal = document.getElementById('close-delete-modal');
    const cancelDeleteBtn = document.getElementById('cancel-delete-btn');
    const deleteModal = document.getElementById('delete-confirm-modal');
    
    if (closeDeleteModal) {
        closeDeleteModal.addEventListener('click', () => {
            if (deleteModal) deleteModal.style.display = 'none';
        });
    }
    if (cancelDeleteBtn) {
        cancelDeleteBtn.addEventListener('click', () => {
            if (deleteModal) deleteModal.style.display = 'none';
        });
    }
    window.addEventListener('click', (e) => {
        if (e.target === deleteModal) {
            if (deleteModal) deleteModal.style.display = 'none';
        }
    });

    // 4. Admin Borrowing Transactions Table pagination & filtering
    const adminBorrowTable = document.getElementById('admin-borrow-table');
    if (adminBorrowTable) {
        const adminRows = document.querySelectorAll('.admin-borrow-row');
        const adminFilterBtns = document.querySelectorAll('.admin-filter-btn');
        const adminEmptyRow = document.getElementById('admin-borrow-empty-row');
        const adminPagination = document.getElementById('admin-borrow-pagination');

        let adminCurrentPage = 1;
        let adminCurrentStatus = 'all';
        const adminItemsPerPage = 5;

        function filterAdminTable() {
            let matchingRows = [];

            adminRows.forEach(row => {
                const rowStatus = row.getAttribute('data-status') || '';
                const matchesStatus = adminCurrentStatus === 'all' || rowStatus.toLowerCase() === adminCurrentStatus.toLowerCase();

                if (matchesStatus) {
                    matchingRows.push(row);
                } else {
                    row.style.display = 'none';
                }
            });

            const totalPages = Math.ceil(matchingRows.length / adminItemsPerPage);
            if (adminCurrentPage > totalPages) adminCurrentPage = Math.max(1, totalPages);

            const startIndex = (adminCurrentPage - 1) * adminItemsPerPage;
            const endIndex = startIndex + adminItemsPerPage;

            matchingRows.forEach((row, index) => {
                if (index >= startIndex && index < endIndex) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });

            // Toggle empty table state
            if (adminEmptyRow) {
                adminEmptyRow.style.display = matchingRows.length === 0 ? '' : 'none';
            }

            // Render admin table pagination buttons
            renderAdminPagination(totalPages);
        }

        function renderAdminPagination(totalPages) {
            if (!adminPagination) return;
            adminPagination.innerHTML = '';
            
            if (totalPages <= 1) return;

            const rangeSize = 5;
            const startPage = Math.floor((adminCurrentPage - 1) / rangeSize) * rangeSize + 1;
            const endPage = Math.min(totalPages, startPage + rangeSize - 1);

            // Prev Button
            if (adminCurrentPage > 1) {
                const prevBtn = document.createElement('div');
                prevBtn.className = 'page-num';
                prevBtn.innerHTML = '<i class="fa-solid fa-chevron-left"></i>';
                prevBtn.title = "Halaman Sebelumnya";
                prevBtn.addEventListener('click', () => {
                    adminCurrentPage--;
                    filterAdminTable();
                });
                adminPagination.appendChild(prevBtn);
            }

            // Left "..."
            if (startPage > 1) {
                const firstEllipsis = document.createElement('div');
                firstEllipsis.className = 'page-num ellipsis-btn';
                firstEllipsis.textContent = '...';
                firstEllipsis.title = "Ke Halaman Pertama (1)";
                firstEllipsis.addEventListener('click', () => {
                    adminCurrentPage = 1;
                    filterAdminTable();
                });
                adminPagination.appendChild(firstEllipsis);
            }

            // Numbers
            for (let i = startPage; i <= endPage; i++) {
                const pageBtn = document.createElement('div');
                pageBtn.className = `page-num ${i === adminCurrentPage ? 'active' : ''}`;
                pageBtn.textContent = i;
                pageBtn.addEventListener('click', () => {
                    adminCurrentPage = i;
                    filterAdminTable();
                });
                adminPagination.appendChild(pageBtn);
            }

            // Right "..."
            if (endPage < totalPages) {
                const lastEllipsis = document.createElement('div');
                lastEllipsis.className = 'page-num ellipsis-btn';
                lastEllipsis.textContent = '...';
                lastEllipsis.title = `Ke Halaman Terakhir (${totalPages})`;
                lastEllipsis.addEventListener('click', () => {
                    adminCurrentPage = totalPages;
                    filterAdminTable();
                });
                adminPagination.appendChild(lastEllipsis);
            }

            // Next Button
            if (adminCurrentPage < totalPages) {
                const nextBtn = document.createElement('div');
                nextBtn.className = 'page-num';
                nextBtn.innerHTML = '<i class="fa-solid fa-chevron-right"></i>';
                nextBtn.title = "Halaman Selanjutnya";
                nextBtn.addEventListener('click', () => {
                    adminCurrentPage++;
                    filterAdminTable();
                });
                adminPagination.appendChild(nextBtn);
            }
        }

        // Add filter tab event listeners
        adminFilterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                adminFilterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                adminCurrentStatus = btn.getAttribute('data-status') || 'all';
                adminCurrentPage = 1;
                filterAdminTable();
            });
        });

        // Run initial load
        filterAdminTable();
    }

    // Custom select dropdowns logic
    const customSelects = document.querySelectorAll('.custom-select-container');
    customSelects.forEach(container => {
        const trigger = container.querySelector('.custom-select-trigger');
        const optionsContainer = container.querySelector('.custom-select-options');
        const options = container.querySelectorAll('.custom-select-option');
        const hiddenInput = container.querySelector('input[type="hidden"]');

        // Toggle dropdown open state
        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            
            // Close other custom selects first
            customSelects.forEach(c => {
                if (c !== container) c.classList.remove('active');
            });
            
            container.classList.toggle('active');
        });

        // Click options
        options.forEach(opt => {
            opt.addEventListener('click', (e) => {
                e.stopPropagation();
                
                const val = opt.getAttribute('data-value');
                const text = opt.textContent;

                // Update text & input
                trigger.textContent = text;
                hiddenInput.value = val;

                // Highlight selected
                options.forEach(o => o.classList.remove('selected'));
                opt.classList.add('selected');

                // Close dropdown
                container.classList.remove('active');
            });
        });
    });

    // Close dropdowns on document click
    document.addEventListener('click', () => {
        customSelects.forEach(c => c.classList.remove('active'));
    });

    // Initialize Flatpickr for admin date pickers
    if (typeof flatpickr !== 'undefined') {
        const adminBorrowInput = document.querySelector('form[action*="add-borrow"] input[name="borrow_date"]');
        const adminReturnInput = document.querySelector('form[action*="add-borrow"] input[name="return_date"]');

        if (adminBorrowInput && adminReturnInput) {
            const adminBorrowPicker = flatpickr(adminBorrowInput, {
                dateFormat: "Y-m-d",
                disableMobile: true,
                minDate: "today",
                onChange: function(selectedDates, dateStr, instance) {
                    if (selectedDates[0]) {
                        // Calculate min return date (0 days) and max return date (14 days later)
                        const minReturn = new Date(selectedDates[0]);
                        const maxReturn = new Date(selectedDates[0]);
                        maxReturn.setDate(maxReturn.getDate() + 14);
                        
                        const defaultReturn = new Date(selectedDates[0]);
                        defaultReturn.setDate(defaultReturn.getDate() + 7);

                        adminReturnPicker.set('minDate', minReturn);
                        adminReturnPicker.set('maxDate', maxReturn);
                        
                        const currentReturnDate = adminReturnPicker.selectedDates[0];
                        if (!currentReturnDate || currentReturnDate < minReturn || currentReturnDate > maxReturn) {
                            adminReturnPicker.setDate(defaultReturn);
                        }
                    }
                }
            });

            // Calculate initial min and max return dates based on current borrow date value
            const initialBorrowDate = adminBorrowPicker.selectedDates[0] || new Date();
            const initialMinReturn = new Date(initialBorrowDate);
            const initialMaxReturn = new Date(initialBorrowDate);
            initialMaxReturn.setDate(initialMaxReturn.getDate() + 14);

            const adminReturnPicker = flatpickr(adminReturnInput, {
                dateFormat: "Y-m-d",
                disableMobile: true,
                minDate: initialMinReturn,
                maxDate: initialMaxReturn
            });
        } else {
            flatpickr(".admin-datepicker", {
                dateFormat: "Y-m-d",
                disableMobile: true
            });
        }
    }
});


// Add simple CSS animation dynamically
const libStyle = document.createElement('style');
libStyle.innerHTML = `
@keyframes fadeInBook {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
`;
document.head.appendChild(libStyle);
