/* =========================================================================
   GALLERY PAGE JAVASCRIPT - SDN PADURENAN 1
   ========================================================================= */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Gallery Filtering Logic
    const filterButtons = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    if (filterButtons.length > 0 && galleryItems.length > 0) {
        filterButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                // Remove active class from all buttons and add to clicked
                filterButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                
                const filterValue = btn.getAttribute('data-filter');
                
                galleryItems.forEach(item => {
                    const category = item.getAttribute('data-category');
                    if (filterValue === 'all' || category === filterValue) {
                        item.style.display = 'block';
                        // Trigger fade in animation
                        item.style.animation = 'fadeIn 0.5s ease forwards';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    }

    // 2. Lightbox Modal Logic
    const lightbox = document.getElementById('lightbox-modal');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxCaption = document.getElementById('lightbox-caption');
    const lightboxClose = document.getElementById('lightbox-close');
    
    if (lightbox && lightboxImg && lightboxClose) {
        galleryItems.forEach(item => {
            item.addEventListener('click', (e) => {
                // Ignore click if it was triggered by an edit button
                if (e.target.closest('.edit-image-btn') || e.target.closest('.edit-text-btn')) {
                    return;
                }
                
                const img = item.querySelector('img');
                const title = item.querySelector('.gallery-item-overlay h3')?.textContent || item.querySelector('.gallery-card-info h4')?.textContent || '';
                
                if (img) {
                    lightboxImg.src = img.src;
                    if (lightboxCaption) {
                        lightboxCaption.textContent = title;
                    }
                    lightbox.classList.add('active');
                    document.body.style.overflow = 'hidden'; // Prevents background scroll
                }
            });
        });
        
        // Close Lightbox
        const closeLightbox = () => {
            lightbox.classList.remove('active');
            document.body.style.overflow = '';
            setTimeout(() => {
                lightboxImg.src = '';
            }, 300);
        };
        
        lightboxClose.addEventListener('click', closeLightbox);
        
        // Close on clicking overlay outside image
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) {
                closeLightbox();
            }
        });
        
        // Close on Esc key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && lightbox.classList.contains('active')) {
                closeLightbox();
            }
        });
    }
});

// Add simple CSS animation dynamically
const style = document.createElement('style');
style.innerHTML = `
@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}
`;
document.head.appendChild(style);
