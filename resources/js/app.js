import './bootstrap';
import Quill from 'quill';
import 'quill/dist/quill.snow.css';
import { createIcons, icons } from 'lucide';
import Chart from 'chart.js/auto';

function initRichEditors() {
    document.querySelectorAll('textarea.summernote-editor').forEach((textarea) => {
        if (textarea.dataset.quillInitialized === '1') return;
        textarea.dataset.quillInitialized = '1';

        const wrapper = document.createElement('div');
        wrapper.className = 'bg-white rounded-xl border border-slate-300 overflow-hidden';

        const editorEl = document.createElement('div');
        editorEl.style.minHeight = '200px';
        editorEl.innerHTML = textarea.value || '';

        textarea.style.display = 'none';
        textarea.parentNode.insertBefore(wrapper, textarea.nextSibling);
        wrapper.appendChild(editorEl);

        const quill = new Quill(editorEl, {
            theme: 'snow',
            modules: {
                toolbar: [
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    ['link', 'image'],
                    ['clean'],
                ],
            },
        });

        const form = textarea.closest('form');
        if (form) {
            form.addEventListener('submit', () => {
                textarea.value = quill.root.innerHTML;
            });
        }
    });
}

function initLucideIcons() {
    createIcons({ icons });
}

function initCharts() {
    document.querySelectorAll('canvas[data-chart-config]').forEach((canvas) => {
        if (canvas.dataset.chartInitialized === '1') {
            return;
        }
        try {
            const config = JSON.parse(canvas.dataset.chartConfig || '{}');
            new Chart(canvas, config);
            canvas.dataset.chartInitialized = '1';
        } catch (err) {
            console.error('Chart initialization error:', err);
        }
    });
}

function initMobileMenu() {
    const toggleBtn = document.getElementById('mobile-nav-toggle');
    const mobileMenu = document.getElementById('mobile-nav-menu');
    if (!toggleBtn || !mobileMenu) return;

    toggleBtn.addEventListener('click', () => {
        const isHidden = mobileMenu.classList.toggle('hidden');
        toggleBtn.setAttribute('aria-expanded', String(!isHidden));
    });
}

function initAdminSidebar() {
    const toggleBtn = document.getElementById('admin-sidebar-toggle');
    const sidebar = document.getElementById('admin-sidebar');
    const backdrop = document.getElementById('admin-sidebar-backdrop');
    if (!toggleBtn || !sidebar) return;

    const closeSidebar = () => {
        sidebar.classList.add('-translate-x-full');
        if (backdrop) backdrop.classList.add('hidden');
    };

    toggleBtn.addEventListener('click', () => {
        const closed = sidebar.classList.toggle('-translate-x-full');
        if (backdrop) backdrop.classList.toggle('hidden', closed);
    });

    if (backdrop) {
        backdrop.addEventListener('click', closeSidebar);
    }
}

function initVoteModal() {
    const modal = document.getElementById('vote-confirm-modal');
    if (!modal) return;

    const candidateIdInput = document.getElementById('modal-candidate-id');
    const orderBadge = document.getElementById('modal-candidate-order');
    const namesHeading = document.getElementById('modal-candidate-names');
    const taglineText = document.getElementById('modal-candidate-tagline');
    const cancelBtns = modal.querySelectorAll('[data-close-vote-modal]');

    document.querySelectorAll('[data-open-vote-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (candidateIdInput) candidateIdInput.value = btn.dataset.candidateId || '';
            if (orderBadge) orderBadge.textContent = btn.dataset.candidateOrder || '';
            if (namesHeading) namesHeading.textContent = btn.dataset.candidateNames || '';
            if (taglineText) taglineText.textContent = btn.dataset.candidateTagline || '';
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        });
    });

    const close = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    };

    cancelBtns.forEach((btn) => btn.addEventListener('click', close));
    modal.addEventListener('click', (e) => {
        if (e.target === modal) close();
    });
}

function initModals() {
    document.querySelectorAll('[data-modal-open]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const target = document.getElementById(trigger.dataset.modalOpen);
            if (!target) return;
            target.classList.remove('hidden');
            target.classList.add('flex');
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = document.getElementById(btn.dataset.modalClose);
            if (!target) return;
            target.classList.add('hidden');
            target.classList.remove('flex');
        });
    });
}

function initCountdowns() {
    document.querySelectorAll('[data-countdown-target]').forEach((el) => {
        const targetTime = new Date(el.dataset.countdownTarget).getTime();
        if (Number.isNaN(targetTime)) return;

        const update = () => {
            const diff = targetTime - Date.now();
            if (diff <= 0) {
                el.textContent = 'Waktu berakhir';
                return;
            }
            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
            const mins = Math.floor((diff / (1000 * 60)) % 60);
            const secs = Math.floor((diff / 1000) % 60);
            el.textContent = `${days}h ${hours}j ${mins}m ${secs}d`;
        };
        update();
        setInterval(update, 1000);
    });
}

function initScrollReveal() {
    const items = document.querySelectorAll('[data-reveal]');
    if (!items.length || !('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
    );

    items.forEach((el) => observer.observe(el));
}

function initGalleryLightbox() {
    const modal = document.getElementById('gallery-lightbox');
    const singleItems = Array.from(document.querySelectorAll('[data-gallery-item]'));
    const albumButtons = Array.from(document.querySelectorAll('[data-gallery-album]'));
    if (!modal || (!singleItems.length && !albumButtons.length)) return;

    const imgEl = document.getElementById('lightbox-img');
    const titleEl = document.getElementById('lightbox-title');
    const metaEl = document.getElementById('lightbox-meta');
    const captionEl = document.getElementById('lightbox-caption');
    const counterEl = document.getElementById('lightbox-counter');
    const prevBtn = document.getElementById('lightbox-prev');
    const nextBtn = document.getElementById('lightbox-next');
    const closeBtn = document.getElementById('lightbox-close');

    let activePhotos = [];
    let currentIndex = 0;
    let touchStartX = 0;

    const renderSlide = (index) => {
        if (!activePhotos.length) return;
        currentIndex = (index + activePhotos.length) % activePhotos.length;
        const photo = activePhotos[currentIndex];
        imgEl.src = photo.image || '';
        imgEl.alt = photo.title || '';
        titleEl.textContent = photo.title || '';
        metaEl.textContent = [photo.category, photo.date].filter(Boolean).join(' · ');
        captionEl.textContent = photo.caption || '';
        counterEl.textContent = `${currentIndex + 1} / ${activePhotos.length}`;
    };

    const openWithPhotos = (photos, startIndex = 0) => {
        activePhotos = photos;
        renderSlide(startIndex);
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    };

    const close = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    };

    singleItems.forEach((el, idx) => {
        el.addEventListener('click', () => {
            const photos = singleItems.map((item) => ({
                image: item.dataset.image || '',
                title: item.dataset.title || '',
                category: item.dataset.category || '',
                date: item.dataset.date || '',
                caption: item.dataset.caption || '',
            }));
            openWithPhotos(photos, idx);
        });
    });

    albumButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            try {
                const photos = JSON.parse(btn.dataset.galleryAlbum || '[]');
                if (photos.length) openWithPhotos(photos, 0);
            } catch (e) {
                console.error('Album parse error:', e);
            }
        });
    });

    prevBtn?.addEventListener('click', () => renderSlide(currentIndex - 1));
    nextBtn?.addEventListener('click', () => renderSlide(currentIndex + 1));
    closeBtn?.addEventListener('click', close);

    modal.addEventListener('click', (e) => {
        if (e.target === modal) close();
    });

    modal.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });

    modal.addEventListener('touchend', (e) => {
        const diff = e.changedTouches[0].screenX - touchStartX;
        if (Math.abs(diff) > 40) {
            renderSlide(diff < 0 ? currentIndex + 1 : currentIndex - 1);
        }
    }, { passive: true });

    document.addEventListener('keydown', (e) => {
        if (modal.classList.contains('hidden')) return;
        if (e.key === 'Escape') close();
        if (e.key === 'ArrowLeft') renderSlide(currentIndex - 1);
        if (e.key === 'ArrowRight') renderSlide(currentIndex + 1);
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initLucideIcons();
    initCharts();
    initRichEditors();
    initScrollReveal();
    initGalleryLightbox();
    initMobileMenu();
    initAdminSidebar();
    initVoteModal();
    initModals();
    initCountdowns();
});
