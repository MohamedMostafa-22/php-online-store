<?php
// ============================================================
// index.php - Homepage
// ============================================================
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = SITE_NAME . ' — Shop Online';

// Fetch featured products
$stmt = $pdo->query("
    SELECT p.*, c.name as category_name
    FROM products p
    JOIN categories c ON p.category_id = c.id
    WHERE p.featured = 1 AND p.status = 'active'
    LIMIT 8
");
$featured = $stmt->fetchAll();

// Fetch all categories
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

// Fetch newest products
$newest = $pdo->query("
    SELECT p.*, c.name as category_name
    FROM products p JOIN categories c ON p.category_id = c.id
    WHERE p.status = 'active'
    ORDER BY p.created_at DESC LIMIT 4
")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<script>const SITE_URL = '<?= SITE_URL ?>';</script>

<!-- ── Hero ──────────────────────────────────────────────── -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-badge">🔥 Summer Sale — Up to 40% Off</div>
                <h1 class="fade-up">Everything You <span>Love,</span><br>Delivered Fast.</h1>
                <p class="lead text-white-50 mt-3 mb-4 fade-up fade-up-1">
                    Shop thousands of products across electronics, fashion, books, and more.
                    Free shipping on orders over $50.
                </p>
                <div class="d-flex gap-3 flex-wrap fade-up fade-up-2">
                    <a href="<?= SITE_URL ?>/products.php" class="btn btn-accent btn-lg px-4">
                        <i class="bi bi-grid-fill me-2"></i>Browse All Products
                    </a>
                    <?php if (!isLoggedIn()): ?>
                    <a href="<?= SITE_URL ?>/register.php" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-person-plus me-2"></i>Join Free
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-5 mt-lg-0">
                <div style="font-size:9rem;line-height:1;opacity:.15;">🛍️</div>
            </div>
        </div>
    </div>
</section>

<!-- ── Features ───────────────────────────────────────────── -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row g-4">
            <div class="col-sm-6 col-lg-3">
                <div class="feature-box">
                    <div class="feature-icon"><i class="bi bi-truck"></i></div>
                    <h6>Free Shipping</h6>
                    <p class="text-muted small mb-0">On all orders over $50</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="feature-box">
                    <div class="feature-icon"><i class="bi bi-arrow-return-left"></i></div>
                    <h6>Easy Returns</h6>
                    <p class="text-muted small mb-0">30-day return policy</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="feature-box">
                    <div class="feature-icon"><i class="bi bi-shield-check"></i></div>
                    <h6>Secure Payments</h6>
                    <p class="text-muted small mb-0">SSL encrypted checkout</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="feature-box">
                    <div class="feature-icon"><i class="bi bi-headset"></i></div>
                    <h6>24/7 Support</h6>
                    <p class="text-muted small mb-0">We're here to help</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── Categories ─────────────────────────────────────────── -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="section-title">Shop by Category</h2>
            <div class="section-divider mx-auto"></div>
        </div>
        <div class="d-flex flex-wrap gap-2 justify-content-center">
            <a href="<?= SITE_URL ?>/products.php" class="category-pill">
                <i class="bi bi-grid-3x3-gap"></i> All Products
            </a>
            <?php foreach ($categories as $cat): ?>
            <a href="<?= SITE_URL ?>/products.php?category=<?= e($cat['slug']) ?>"
               class="category-pill">
                <?= e($cat['name']) ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ── Featured Products ───────────────────────────────────── -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="section-title mb-0">Featured Products</h2>
                <div class="section-divider mb-0 mt-2"></div>
            </div>
            <a href="<?= SITE_URL ?>/products.php" class="btn btn-outline-primary">
                View All <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <?php if (empty($featured)): ?>
        <div class="empty-state">
            <i class="bi bi-box-seam"></i>
            <h4>No featured products yet</h4>
        </div>
        <?php else: ?>
        <div class="row g-4">
            <?php foreach ($featured as $p): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <?php include __DIR__ . '/includes/product_card.php'; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ── CTA Banner ─────────────────────────────────────────── -->
<section class="py-5">
    <div class="container">
        <div class="p-5 rounded-4 text-center"
             style="background:linear-gradient(135deg,#0f172a,#1e3a6e);color:white;">
            <h2 style="color:white;font-size:2rem;">Get 10% Off Your First Order</h2>
            <p class="text-white-50 mb-4">Sign up today and use code <strong style="color:#f97316;">WELCOME10</strong> at checkout.</p>
            <?php if (!isLoggedIn()): ?>
            <a href="<?= SITE_URL ?>/register.php" class="btn btn-accent btn-lg px-5">
                <i class="bi bi-person-plus me-2"></i>Create Account
            </a>
            <?php else: ?>
            <a href="<?= SITE_URL ?>/products.php" class="btn btn-accent btn-lg px-5">
                <i class="bi bi-cart3 me-2"></i>Shop Now
            </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
