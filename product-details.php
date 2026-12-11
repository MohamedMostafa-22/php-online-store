<?php
// ============================================================
// product-details.php - Single Product Page
// ============================================================
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { setFlash('error', 'Invalid product.'); redirect(SITE_URL . '/products.php'); }

// Fetch product
$stmt = $pdo->prepare("
    SELECT p.*, c.name as category_name, c.slug as category_slug
    FROM products p JOIN categories c ON p.category_id = c.id
    WHERE p.id = ? AND p.status = 'active'
");
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) { setFlash('error', 'Product not found.'); redirect(SITE_URL . '/products.php'); }

$pageTitle = e($p['name']) . ' — ' . SITE_NAME;

// Related products
$related = $pdo->prepare("
    SELECT p.*, c.name as category_name FROM products p
    JOIN categories c ON p.category_id = c.id
    WHERE p.category_id = ? AND p.id != ? AND p.status = 'active'
    LIMIT 4
");
$related->execute([$p['category_id'], $id]);
$relatedProducts = $related->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<script>const SITE_URL = '<?= SITE_URL ?>';</script>

<!-- ── Breadcrumb ─────────────────────────────────────────── -->
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/products.php">Shop</a></li>
                <li class="breadcrumb-item">
                    <a href="<?= SITE_URL ?>/products.php?category=<?= e($p['category_slug']) ?>">
                        <?= e($p['category_name']) ?>
                    </a>
                </li>
                <li class="breadcrumb-item active"><?= e($p['name']) ?></li>
            </ol>
        </nav>
        <h1><?= e($p['name']) ?></h1>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">
        <!-- ── Product Image ──────────────────────────────── -->
        <div class="col-md-5">
            <div class="product-detail-img">
                <img src="<?= productImage($p['image']) ?>"
                     alt="<?= e($p['name']) ?>"
                     class="main-product-img w-100"
                     style="aspect-ratio:1;object-fit:cover;">
            </div>
        </div>

        <!-- ── Product Info ───────────────────────────────── -->
        <div class="col-md-7">
            <div class="product-detail-card">
                <!-- Category Tag -->
                <div class="product-category-tag mb-2">
                    <a href="<?= SITE_URL ?>/products.php?category=<?= e($p['category_slug']) ?>">
                        <?= e($p['category_name']) ?>
                    </a>
                </div>

                <h1 style="font-size:1.8rem;margin-bottom:8px;"><?= e($p['name']) ?></h1>

                <!-- Price -->
                <div class="product-detail-price mb-3"><?= formatPrice($p['price']) ?></div>

                <!-- Stock Status -->
                <?php if ($p['stock'] > 0): ?>
                <div class="stock-badge in-stock mb-3">
                    <i class="bi bi-check-circle-fill"></i>
                    In Stock (<?= (int)$p['stock'] ?> available)
                </div>
                <?php else: ?>
                <div class="stock-badge out-stock mb-3">
                    <i class="bi bi-x-circle-fill"></i> Out of Stock
                </div>
                <?php endif; ?>

                <hr>

                <!-- Description -->
                <p class="text-muted"><?= nl2br(e($p['description'])) ?></p>

                <hr>

                <!-- Add to Cart -->
                <?php if ($p['stock'] > 0): ?>
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <div class="qty-control">
                        <button class="qty-btn" data-action="decrease">−</button>
                        <input type="number" class="qty-input" value="1"
                               min="1" max="<?= (int)$p['stock'] ?>"
                               data-max="<?= (int)$p['stock'] ?>">
                        <button class="qty-btn" data-action="increase">+</button>
                    </div>
                    <button class="btn btn-primary btn-lg flex-grow-1 btn-add-cart"
                            data-product="<?= (int)$p['id'] ?>">
                        <i class="bi bi-cart-plus me-2"></i>Add to Cart
                    </button>
                </div>
                <div class="mt-3">
                    <a href="<?= SITE_URL ?>/cart.php" class="btn btn-outline-primary w-100">
                        <i class="bi bi-cart3 me-2"></i>View Cart & Checkout
                    </a>
                </div>
                <?php else: ?>
                <button class="btn btn-secondary btn-lg w-100" disabled>
                    <i class="bi bi-x-circle me-2"></i>Out of Stock
                </button>
                <?php endif; ?>

                <hr>

                <!-- Meta -->
                <div class="row g-2 text-muted small">
                    <div class="col-6"><i class="bi bi-truck me-1"></i> Free Shipping $50+</div>
                    <div class="col-6"><i class="bi bi-shield-check me-1"></i> Secure Checkout</div>
                    <div class="col-6"><i class="bi bi-arrow-return-left me-1"></i> 30-Day Returns</div>
                    <div class="col-6"><i class="bi bi-award me-1"></i> Quality Guaranteed</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── Related Products ──────────────────────────────── -->
    <?php if (!empty($relatedProducts)): ?>
    <div class="mt-5 pt-4">
        <h3 class="section-title mb-2">Related Products</h3>
        <div class="section-divider"></div>
        <div class="row g-4">
            <?php foreach ($relatedProducts as $p): ?>
            <div class="col-6 col-md-3">
                <?php include __DIR__ . '/includes/product_card.php'; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
