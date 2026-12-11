<?php
// ============================================================
// includes/footer.php - Site Footer Template
// ============================================================
?>
</main>
<!-- ── Footer ────────────────────────────────────────────── -->
<footer class="site-footer mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="footer-brand">
                    <i class="bi bi-bag-heart-fill"></i> <?= SITE_NAME ?>
                </h5>
                <p class="text-muted small">Your one-stop shop for everything you need. Quality products, great prices, fast delivery.</p>
                <div class="social-links mt-3">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
            <div class="col-md-2">
                <h6 class="footer-heading">Shop</h6>
                <ul class="footer-links">
                    <li><a href="<?= SITE_URL ?>/products.php">All Products</a></li>
                    <li><a href="<?= SITE_URL ?>/products.php?category=electronics">Electronics</a></li>
                    <li><a href="<?= SITE_URL ?>/products.php?category=clothing">Clothing</a></li>
                    <li><a href="<?= SITE_URL ?>/products.php?category=books">Books</a></li>
                </ul>
            </div>
            <div class="col-md-2">
                <h6 class="footer-heading">Account</h6>
                <ul class="footer-links">
                    <li><a href="<?= SITE_URL ?>/login.php">Login</a></li>
                    <li><a href="<?= SITE_URL ?>/register.php">Register</a></li>
                    <li><a href="<?= SITE_URL ?>/user/orders.php">My Orders</a></li>
                    <li><a href="<?= SITE_URL ?>/user/profile.php">Profile</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="footer-heading">Newsletter</h6>
                <p class="text-muted small">Get updates on new arrivals and special offers.</p>
                <div class="input-group">
                    <input type="email" class="form-control" placeholder="Your email">
                    <button class="btn btn-primary">Subscribe</button>
                </div>
                <div class="payment-icons mt-3">
                    <i class="bi bi-credit-card-2-front"></i>
                    <i class="bi bi-paypal"></i>
                    <i class="bi bi-shield-check"></i>
                    <span class="small text-muted ms-2">Secure Payments</span>
                </div>
            </div>
        </div>
        <hr class="footer-divider">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <p class="text-muted small mb-0">&copy; <?= date('Y') ?> <?= SITE_NAME ?>. All rights reserved.</p>
            <p class="text-muted small mb-0">Built with PHP + MySQL | Running on XAMPP</p>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
