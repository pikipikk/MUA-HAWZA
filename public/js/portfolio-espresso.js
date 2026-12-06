document.addEventListener('DOMContentLoaded', function () {
    const filterButtons = document.querySelectorAll('#portfolioFilter .nav-link');
    const galleryItems = document.querySelectorAll('#portfolioGrid .portfolio-item');
    const searchInput = document.getElementById('portfolioSearch');
    const emptyNotice = document.getElementById('emptyFilterNotice');
    const resetBtn = document.getElementById('resetFilterBtn');

    let activeCategory = 'all';

    function applyFilters() {
        const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
        let visibleCount = 0;

        galleryItems.forEach((item) => {
            const cat = item.getAttribute('data-category') || '';
            const searchBlob = item.getAttribute('data-search') || '';
            const matchCategory = activeCategory === 'all' || cat === activeCategory;
            const matchKeyword = keyword === '' || searchBlob.includes(keyword);

            if (matchCategory && matchKeyword) {
                item.classList.remove('d-none');
                visibleCount++;
            } else {
                item.classList.add('d-none');
            }
        });

        if (emptyNotice) {
            emptyNotice.classList.toggle('d-none', visibleCount > 0);
        }
    }

    filterButtons.forEach((btn) => {
        btn.addEventListener('click', function () {
            filterButtons.forEach((b) => b.classList.remove('active'));
            this.classList.add('active');
            activeCategory = this.getAttribute('data-filter') || 'all';
            applyFilters();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            activeCategory = 'all';
            if (searchInput) searchInput.value = '';
            filterButtons.forEach((b) => {
                b.classList.toggle('active', b.getAttribute('data-filter') === 'all');
            });
            applyFilters();
        });
    }

    // Drag-to-scroll & panah pada rak geser atas
    const swipeTrack = document.getElementById('swipeTrack');
    const swipePrev = document.getElementById('swipePrev');
    const swipeNext = document.getElementById('swipeNext');

    if (swipeTrack) {
        let isDown = false;
        let hasDragged = false;
        let startX = 0;
        let scrollLeft = 0;

        swipeTrack.addEventListener('mousedown', (e) => {
            isDown = true;
            hasDragged = false;
            swipeTrack.classList.add('is-dragging');
            startX = e.pageX - swipeTrack.offsetLeft;
            scrollLeft = swipeTrack.scrollLeft;
        });

        window.addEventListener('mouseup', () => {
            if (!isDown) return;
            isDown = false;
            swipeTrack.classList.remove('is-dragging');
            setTimeout(() => {
                hasDragged = false;
            }, 60);
        });

        swipeTrack.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - swipeTrack.offsetLeft;
            const walk = (x - startX) * 1.4;
            if (Math.abs(walk) > 6) hasDragged = true;
            swipeTrack.scrollLeft = scrollLeft - walk;
        });

        swipeTrack.addEventListener('click', (e) => {
            if (hasDragged) {
                e.preventDefault();
                e.stopPropagation();
            }
        }, true);

        if (swipePrev) {
            swipePrev.addEventListener('click', () => {
                swipeTrack.scrollBy({ left: -280, behavior: 'smooth' });
            });
        }

        if (swipeNext) {
            swipeNext.addEventListener('click', () => {
                swipeTrack.scrollBy({ left: 280, behavior: 'smooth' });
            });
        }
    }

    // Modal preview & navigasi prev/next antar look
    const modalEl = document.getElementById('portfolioModal');
    const modalImg = document.getElementById('modalPortfolioImg');
    const modalCat = document.getElementById('modalPortfolioCat');
    const modalTitle = document.getElementById('modalPortfolioTitle');
    const modalDesc = document.getElementById('modalPortfolioDesc');
    const modalPrevBtn = document.getElementById('modalPrevBtn');
    const modalNextBtn = document.getElementById('modalNextBtn');

    const triggers = Array.from(document.querySelectorAll('#portfolioGrid .portfolio-trigger'));
    let currentIndex = 0;

    function fillModalFromTrigger(el) {
        if (!el) return;
        const title = el.getAttribute('data-title') || '';
        const category = el.getAttribute('data-category') || '';
        const description = el.getAttribute('data-description') || '';
        const image = el.getAttribute('data-image') || '';

        if (modalTitle) modalTitle.textContent = title;
        if (modalCat) modalCat.textContent = category;
        if (modalDesc) modalDesc.textContent = description;
        if (modalImg) {
            modalImg.src = image;
            modalImg.alt = title;
        }
    }

    if (modalEl) {
        modalEl.addEventListener('show.bs.modal', function (event) {
            const trigger = event.relatedTarget;
            if (!trigger) return;

            const idx = triggers.indexOf(trigger);
            if (idx !== -1) {
                currentIndex = idx;
            }
            fillModalFromTrigger(trigger);
        });
    }

    if (modalPrevBtn) {
        modalPrevBtn.addEventListener('click', function () {
            if (!triggers.length) return;
            currentIndex = (currentIndex - 1 + triggers.length) % triggers.length;
            fillModalFromTrigger(triggers[currentIndex]);
        });
    }

    if (modalNextBtn) {
        modalNextBtn.addEventListener('click', function () {
            if (!triggers.length) return;
            currentIndex = (currentIndex + 1) % triggers.length;
            fillModalFromTrigger(triggers[currentIndex]);
        });
    }
});