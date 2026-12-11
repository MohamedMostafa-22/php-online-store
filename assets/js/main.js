/* ============================================================
   ShopZone - Main JavaScript
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

    // ── Navbar Scroll Effect ──────────────────────────────────
    const navbar = document.querySelector('.navbar-custom');
    if (navbar) {
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 20);
        });
    }

    // ── Password Toggle ───────────────────────────────────────
    document.querySelectorAll('.toggle-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const input = this.closest('.password-toggle').querySelector('input');
            const isText = input.type === 'text';
            input.type = isText ? 'password' : 'text';
            this.innerHTML = isText
                ? '<i class="bi bi-eye"></i>'
                : '<i class="bi bi-eye-slash"></i>';
        });
    });

    // ── Cart Quantity Controls ────────────────────────────────
    document.querySelectorAll('.qty-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const action = this.dataset.action;
            const input  = this.closest('.qty-control').querySelector('.qty-input');
            let val = parseInt(input.value) || 1;
            const max = parseInt(input.dataset.max) || 999;

            if (action === 'increase' && val < max) val++;
            if (action === 'decrease' && val > 1) val--;

            input.value = val;
        });
    });

    // ── Auto-dismiss Alerts ───────────────────────────────────
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) bsAlert.close();
        }, 5000);
    });

    // ── Fade-up Animation on Scroll ───────────────────────────
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.product-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity .5s ease, transform .5s ease';
        observer.observe(card);
    });

    // ── Add to Cart AJAX ──────────────────────────────────────
    document.querySelectorAll('.btn-add-cart').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const productId = this.dataset.product;
            const quantity  = parseInt(this.closest('.product-card, .product-detail-card')
                ?.querySelector('.qty-input')?.value) || 1;

            const originalHtml = this.innerHTML;
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Adding...';
            this.disabled = true;

            fetch(SITE_URL + '/ajax/cart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=add&product_id=${productId}&quantity=${quantity}`
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    this.innerHTML = '<i class="bi bi-check-lg me-1"></i> Added!';
                    this.classList.remove('btn-primary');
                    this.classList.add('btn-success');

                    // Update cart badge
                    const badge = document.querySelector('.cart-badge');
                    if (badge) {
                        badge.textContent = data.cart_count;
                        badge.style.display = 'flex';
                    } else {
                        const cartBtn = document.querySelector('.btn-cart');
                        if (cartBtn) {
                            cartBtn.insertAdjacentHTML('beforeend',
                                `<span class="cart-badge">${data.cart_count}</span>`);
                        }
                    }

                    setTimeout(() => {
                        this.innerHTML = originalHtml;
                        this.classList.remove('btn-success');
                        this.classList.add('btn-primary');
                        this.disabled = false;
                    }, 2000);
                } else {
                    this.innerHTML = '<i class="bi bi-x-lg me-1"></i> ' + (data.message || 'Error');
                    this.classList.remove('btn-primary');
                    this.classList.add('btn-danger');
                    setTimeout(() => {
                        this.innerHTML = originalHtml;
                        this.classList.remove('btn-danger');
                        this.classList.add('btn-primary');
                        this.disabled = false;
                    }, 2500);
                }
            })
            .catch(() => {
                this.innerHTML = originalHtml;
                this.disabled = false;
                alert('Network error. Please try again.');
            });
        });
    });

    // ── Cart Remove ───────────────────────────────────────────
    document.querySelectorAll('.btn-remove-cart').forEach(btn => {
        btn.addEventListener('click', function () {
            if (!confirm('Remove this item from your cart?')) return;
            const row = this.closest('tr, .cart-item');
            row.style.opacity = '.4';
            row.style.transition = 'opacity .3s';

            const cartId = this.dataset.cart;
            fetch(SITE_URL + '/ajax/cart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=remove&cart_id=${cartId}`
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    row.remove();
                    updateCartSummary(data);
                    const badge = document.querySelector('.cart-badge');
                    if (badge) badge.textContent = data.cart_count;
                    if (data.cart_count === 0) location.reload();
                }
            });
        });
    });

    // ── Cart Update Quantity ──────────────────────────────────
    document.querySelectorAll('.qty-update-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const cartId  = this.dataset.cart;
            const qty     = this.querySelector('.qty-input').value;

            fetch(SITE_URL + '/ajax/cart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=update&cart_id=${cartId}&quantity=${qty}`
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    updateCartSummary(data);
                    const badge = document.querySelector('.cart-badge');
                    if (badge) badge.textContent = data.cart_count;
                    // Update row subtotal
                    const row = form.closest('tr');
                    if (row) {
                        const subtotalCell = row.querySelector('.item-subtotal');
                        if (subtotalCell) subtotalCell.textContent = '$' + data.item_subtotal;
                    }
                }
            });
        });
    });

    function updateCartSummary(data) {
        const totalEl = document.querySelector('.cart-total-amount');
        if (totalEl && data.cart_total !== undefined) {
            totalEl.textContent = '$' + parseFloat(data.cart_total).toFixed(2);
        }
    }

    // ── Product Image Gallery ─────────────────────────────────
    document.querySelectorAll('.thumb-img').forEach(thumb => {
        thumb.addEventListener('click', function () {
            const main = document.querySelector('.main-product-img');
            if (main) main.src = this.src;
            document.querySelectorAll('.thumb-img').forEach(t => t.classList.remove('active-thumb'));
            this.classList.add('active-thumb');
        });
    });

    // ── Form Validation Styling ───────────────────────────────
    document.querySelectorAll('form.needs-validate').forEach(form => {
        form.addEventListener('submit', function (e) {
            if (!this.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            this.classList.add('was-validated');
        });
    });

});

// Make SITE_URL available globally (set in PHP via inline script)
// window.SITE_URL is set by each page that needs it
