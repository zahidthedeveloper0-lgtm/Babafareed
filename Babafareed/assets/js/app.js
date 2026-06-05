// ============================================================
// Baba Fareed Restaurant — Main JavaScript
// ============================================================

'use strict';

// ---- Navbar scroll effect ----
window.addEventListener('scroll', () => {
    const nav = document.getElementById('mainNav');
    if (nav) {
        nav.classList.toggle('scrolled', window.scrollY > 50);
    }

    const btn = document.getElementById('backToTop');
    if (btn) btn.classList.toggle('visible', window.scrollY > 400);
});

// ---- Back to top ----
const backToTopBtn = document.getElementById('backToTop');
if (backToTopBtn) {
    backToTopBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
}

// ---- Cart Management ----
const Cart = {
    get() {
        try { return JSON.parse(localStorage.getItem('bf_cart') || '[]'); }
        catch { return []; }
    },
    save(cart) {
        localStorage.setItem('bf_cart', JSON.stringify(cart));
        this.updateBadge();
    },
    count() {
        return this.get().reduce((s, i) => s + i.qty, 0);
    },
    total() {
        return this.get().reduce((s, i) => s + (i.price * i.qty), 0);
    },
    updateBadge() {
        const badge = document.getElementById('cart-badge');
        if (!badge) return;
        const count = this.count();
        badge.textContent = count;
        badge.classList.toggle('d-none', count === 0);
    }
};

// Init badge on page load
document.addEventListener('DOMContentLoaded', () => Cart.updateBadge());

// ---- Add to Cart (AJAX POST) ----
function addToCart(btn, itemId, itemName, price) {
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Adding...';
    btn.disabled = true;
    btn.classList.add('added');

    const formData = new FormData();
    formData.append('action', 'add');
    formData.append('item_id', itemId);
    formData.append('item_name', itemName);
    formData.append('price', price);
    formData.append('qty', 1);

    fetch(window.SITE_URL + '/cart.php', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const badge = document.getElementById('cart-badge');
            if (badge) {
                badge.textContent = data.cart_count;
                badge.classList.remove('d-none');
            }
            btn.innerHTML = '<i class="fas fa-check me-1"></i>Added!';
            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.disabled = false;
                btn.classList.remove('added');
            }, 1500);
            showToast(itemName + ' added to cart! 🛍️', 'success');
        } else {
            if (data.redirect) {
                window.location.href = data.redirect;
            } else {
                btn.innerHTML = originalText;
                btn.disabled = false;
                btn.classList.remove('added');
                showToast('Please login to add items to cart.', 'warning');
            }
        }
    })
    .catch(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
        btn.classList.remove('added');
        showToast('Something went wrong. Please try again.', 'danger');
    });
}

// ---- Menu Search / Filter ----
function initMenuFilter() {
    const searchInput = document.getElementById('menuSearch');
    const filterTabs  = document.querySelectorAll('.filter-tab');
    const menuItems   = document.querySelectorAll('.menu-item-card');

    let activeCategory = 'all';
    let searchQuery    = '';

    function filterItems() {
        let visible = 0;
        menuItems.forEach(card => {
            const cat  = card.dataset.category || '';
            const name = (card.dataset.name || '').toLowerCase();
            const desc = (card.dataset.desc || '').toLowerCase();

            const catMatch   = activeCategory === 'all' || cat === activeCategory;
            const queryMatch = !searchQuery || name.includes(searchQuery) || desc.includes(searchQuery);

            if (catMatch && queryMatch) {
                card.closest('.menu-col')?.classList.remove('d-none');
                visible++;
            } else {
                card.closest('.menu-col')?.classList.add('d-none');
            }
        });

        const noResults = document.getElementById('noResults');
        if (noResults) noResults.classList.toggle('d-none', visible > 0);
    }

    filterTabs.forEach(tab => {
        tab.addEventListener('click', e => {
            e.preventDefault();
            filterTabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            activeCategory = tab.dataset.cat;
            filterItems();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', () => {
            searchQuery = searchInput.value.trim().toLowerCase();
            filterItems();
        });
    }
}

// ---- Cart Page: Quantity Controls ----
function initCartPage() {
    document.querySelectorAll('.qty-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const input = this.closest('.qty-control').querySelector('.qty-input');
            let val = parseInt(input.value) || 1;
            if (this.dataset.action === 'inc') val = Math.min(val + 1, 99);
            if (this.dataset.action === 'dec') val = Math.max(val - 1, 1);
            input.value = val;
            input.dispatchEvent(new Event('change'));
        });
    });

    document.querySelectorAll('.qty-input').forEach(input => {
        input.addEventListener('change', function () {
            const row = this.closest('tr');
            const price = parseFloat(row.dataset.price || 0);
            const qty   = parseInt(this.value) || 1;
            const subtotal = row.querySelector('.row-subtotal');
            if (subtotal) subtotal.textContent = 'Rs. ' + (price * qty).toLocaleString();
            updateCartTotal();
        });
    });
}

function updateCartTotal() {
    let total = 0;
    document.querySelectorAll('tr[data-price]').forEach(row => {
        const price = parseFloat(row.dataset.price || 0);
        const qty   = parseInt(row.querySelector('.qty-input')?.value || 1);
        total += price * qty;
    });
    const totalEl = document.getElementById('cartTotal');
    if (totalEl) totalEl.textContent = 'Rs. ' + total.toLocaleString();
}

// ---- Toast Notification ----
function showToast(message, type = 'success') {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.style.cssText = 'position:fixed;top:5rem;right:1rem;z-index:9999;display:flex;flex-direction:column;gap:.5rem;max-width:320px;';
        document.body.appendChild(container);
    }

    const colors = { success: '#065f46', danger: '#991b1b', warning: '#92400e', info: '#1e40af' };
    const bg     = { success: '#d1fae5', danger: '#fee2e2', warning: '#fef3c7', info: '#dbeafe' };
    const icons  = { success: '✅', danger: '❌', warning: '⚠️', info: 'ℹ️' };

    const toast = document.createElement('div');
    toast.style.cssText = `background:${bg[type]||bg.info};color:${colors[type]||colors.info};border-radius:10px;padding:.75rem 1rem;font-weight:500;font-size:.875rem;box-shadow:0 4px 15px rgba(0,0,0,.1);animation:fadeIn .3s ease;display:flex;align-items:center;gap:.5rem;`;
    toast.innerHTML = `<span>${icons[type]||'ℹ️'}</span><span>${message}</span>`;
    container.appendChild(toast);
    setTimeout(() => toast.remove(), 3500);
}

// ---- Image Preview on Upload ----
function initImagePreview() {
    document.querySelectorAll('input[type="file"][data-preview]').forEach(input => {
        input.addEventListener('change', function () {
            const preview = document.getElementById(this.dataset.preview);
            if (preview && this.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    preview.src = e.target.result;
                    preview.classList.remove('d-none');
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });
}

// ---- Delete Confirm ----
function confirmDelete(msg) {
    return confirm(msg || 'Are you sure you want to delete this item? This cannot be undone.');
}

// ---- Smooth section reveal on scroll ----
function initScrollReveal() {
    const observer = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.classList.add('fade-in');
                observer.unobserve(e.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
}

// ---- Homepage slider scroll helper ----
function scrollCarousel(direction, btn) {
    const wrap = btn?.closest('.home-slider');
    const el = wrap?.querySelector('.home-slider-track');
    if (!el) return;
    const step = Math.round(el.clientWidth * 0.85);
    el.scrollBy({ left: direction * step, behavior: 'smooth' });
}

// ---- Counter Animation ----
function animateCounter(el) {
    const target = parseInt(el.dataset.target || el.textContent);
    const duration = 1500;
    const step = target / (duration / 16);
    let current = 0;
    const timer = setInterval(() => {
        current = Math.min(current + step, target);
        el.textContent = Math.round(current).toLocaleString() + (el.dataset.suffix || '');
        if (current >= target) clearInterval(timer);
    }, 16);
}

// ---- Init on DOM ready ----
document.addEventListener('DOMContentLoaded', () => {
    // Set global site URL for AJAX calls
    window.SITE_URL = document.querySelector('meta[name="site-url"]')?.content || '';

    initMenuFilter();
    initCartPage();
    initImagePreview();
    initScrollReveal();

    // Animate counters
    document.querySelectorAll('[data-counter]').forEach(el => {
        const obs = new IntersectionObserver(entries => {
            if (entries[0].isIntersecting) { animateCounter(el); obs.disconnect(); }
        });
        obs.observe(el);
    });
});
