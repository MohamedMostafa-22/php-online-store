<?php
// ============================================================
// includes/product_card.php - Reusable Product Card
// Variable $p must be set before including this file
// ============================================================
?>
<div class="product-card h-100">
    <div class="product-card-img">
        <a href="<?= SITE_URL ?>/product-details.php?id=<?= (int)$p['id'] ?>">
            <img src="<?= productImage($p['image']) ?>"
                 alt="<?= e($p['name']) ?>" loading="lazy">
        </a>

        <?php if ($p['featured']): ?>
            <span class="product-badge">Featured</span>
        <?php endif; ?>

        <?php if ((int)$p['stock'] === 0): ?>
            <div class="out-of-stock-badge">OUT OF STOCK</div>
        <?php endif; ?>

        <div class="product-card-overlay">
            <a href="<?= SITE_URL ?>/product-details.php?id=<?= (int)$p['id'] ?>"
               class="overlay-btn" title="Quick View">
                <i class="bi bi-eye"></i>
            </a>
        </div>
    </div>

    <div class="product-card-body">
        <div class="product-category-tag"><?= e($p['category_name'] ?? '') ?></div>
        <a href="<?= SITE_URL ?>/product-details.php?id=<?= (int)$p['id'] ?>"
           class="text-dark text-decoration-none">
            <div class="product-name"><?= e($p['name']) ?></div>
        </a>
        <div class="product-price"><?= formatPrice($p['price']) ?></div>

        <?php if ((int)$p['stock'] > 0): ?>
            <button class="btn btn-primary btn-add-cart"
                    data-product="<?= (int)$p['id'] ?>">
                <i class="bi bi-cart-plus me-1"></i> Add to Cart
            </button>
        <?php else: ?>
            <button class="btn btn-secondary btn-add-cart" disabled>
                <i class="bi bi-x-circle me-1"></i> Out of Stock
            </button>
        <?php endif; ?>
    </div>
</div>
