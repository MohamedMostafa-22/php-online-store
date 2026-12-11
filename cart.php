<?php
// ============================================================
// cart.php - Shopping Cart Page
// ============================================================
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'My Cart — ' . SITE_NAME;

$cartItems = isLoggedIn() ? getCartItems($pdo) : [];
$total     = cartTotal($cartItems);
$shipping  = $total >= 50 ? 0 : 5.99;
$grandTotal= $total + $shipping;

require_once __DIR__ . '/includes/header.php';
?>
<script>const SITE_URL = '<?= SITE_URL ?>';</script>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/">Home</a></li>
                <li class="breadcrumb-item active">Cart</li>
            </ol>
        </nav>
        <h1>Shopping Cart</h1>
        <p class="text-white-50 mb-0"><?= count($cartItems) ?> item<?= count($cartItems) !== 1 ? 's' : '' ?></p>
    </div>
</div>

<div class="container py-5">
    <?php if (!isLoggedIn()): ?>
    <!-- Not logged in -->
    <div class="empty-state">
        <i class="bi bi-person-lock"></i>
        <h4>Login to view your cart</h4>
        <p class="text-muted">You need to be logged in to manage your cart.</p>
        <a href="<?= SITE_URL ?>/login.php?redirect=<?= urlencode(SITE_URL.'/cart.php') ?>"
           class="btn btn-primary mt-2">
            <i class="bi bi-box-arrow-in-right me-2"></i>Login
        </a>
    </div>

    <?php elseif (empty($cartItems)): ?>
    <!-- Empty cart -->
    <div class="empty-state">
        <i class="bi bi-cart-x"></i>
        <h4>Your cart is empty</h4>
        <p class="text-muted">Add some products to get started!</p>
        <a href="<?= SITE_URL ?>/products.php" class="btn btn-primary mt-2">
            <i class="bi bi-grid me-2"></i>Browse Products
        </a>
    </div>

    <?php else: ?>
    <div class="row g-4">
        <!-- Cart Items -->
        <div class="col-lg-8">
            <div class="cart-table">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th style="width:50%">Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cartItems as $item): ?>
                        <tr>
                            <!-- Product -->
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="<?= productImage($item['image']) ?>"
                                         alt="<?= e($item['name']) ?>"
                                         class="cart-img">
                                    <div>
                                        <a href="<?= SITE_URL ?>/product-details.php?id=<?= (int)$item['product_id'] ?>"
                                           class="fw-600 text-dark d-block">
                                            <?= e($item['name']) ?>
                                        </a>
                                        <small class="text-muted">
                                            Stock: <?= (int)$item['stock'] ?>
                                        </small>
                                    </div>
                                </div>
                            </td>

                            <!-- Unit Price -->
                            <td><?= formatPrice($item['price']) ?></td>

                            <!-- Quantity Update Form -->
                            <td>
                                <form class="qty-update-form" data-cart="<?= (int)$item['cart_id'] ?>">
                                    <div class="qty-control">
                                        <button type="button" class="qty-btn" data-action="decrease">−</button>
                                        <input type="number" class="qty-input"
                                               value="<?= (int)$item['quantity'] ?>"
                                               min="1" max="<?= (int)$item['stock'] ?>"
                                               data-max="<?= (int)$item['stock'] ?>">
                                        <button type="button" class="qty-btn" data-action="increase">+</button>
                                    </div>
                                    <button type="submit" class="btn btn-sm btn-outline-primary mt-2 w-100">
                                        <i class="bi bi-arrow-repeat me-1"></i>Update
                                    </button>
                                </form>
                            </td>

                            <!-- Subtotal -->
                            <td class="fw-700 item-subtotal">
                                <?= formatPrice($item['price'] * $item['quantity']) ?>
                            </td>

                            <!-- Remove -->
                            <td>
                                <button class="btn btn-sm btn-outline-danger btn-remove-cart"
                                        data-cart="<?= (int)$item['cart_id'] ?>"
                                        title="Remove item">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Continue Shopping -->
            <div class="mt-3">
                <a href="<?= SITE_URL ?>/products.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Continue Shopping
                </a>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="cart-summary sticky-top" style="top:90px;">
                <h5 class="fw-bold mb-4">Order Summary</h5>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal</span>
                    <span class="cart-total-amount"><?= formatPrice($total) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Shipping</span>
                    <span>
                        <?php if ($shipping === 0): ?>
                        <span class="text-success">FREE</span>
                        <?php else: ?>
                        <?= formatPrice($shipping) ?>
                        <?php endif; ?>
                    </span>
                </div>
                <?php if ($shipping > 0): ?>
                <div class="alert alert-info py-2 px-3 mb-2" style="font-size:12px;">
                    <i class="bi bi-truck me-1"></i>
                    Add <?= formatPrice(50 - $total) ?> more for FREE shipping!
                </div>
                <?php endif; ?>

                <hr>
                <div class="d-flex justify-content-between mb-4">
                    <strong>Total</strong>
                    <strong class="text-primary" style="font-size:1.3rem;">
                        <?= formatPrice($grandTotal) ?>
                    </strong>
                </div>

                <a href="<?= SITE_URL ?>/checkout.php" class="btn btn-primary w-100 py-3">
                    <i class="bi bi-credit-card me-2"></i>Proceed to Checkout
                </a>

                <div class="d-flex justify-content-center gap-3 mt-3 text-muted" style="font-size:12px;">
                    <span><i class="bi bi-shield-lock me-1"></i>Secure</span>
                    <span><i class="bi bi-credit-card me-1"></i>Safe Payment</span>
                    <span><i class="bi bi-truck me-1"></i>Fast Delivery</span>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
