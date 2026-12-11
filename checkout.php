<?php
// ============================================================
// checkout.php - Checkout & Place Order
// ============================================================
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Checkout — ' . SITE_NAME;
requireLogin();

$cartItems = getCartItems($pdo);
if (empty($cartItems)) {
    setFlash('warning', 'Your cart is empty.');
    redirect(SITE_URL . '/cart.php');
}

$total    = cartTotal($cartItems);
$shipping = $total >= 50 ? 0 : 5.99;
$grand    = $total + $shipping;

// Pre-fill with user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$errors   = [];
$formData = [
    'full_name' => $user['name'],
    'email'     => $user['email'],
    'phone'     => $user['phone'] ?? '',
    'address'   => $user['address'] ?? '',
    'city'      => '',
    'zip_code'  => '',
    'notes'     => '',
];

// ── Place Order ─────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $f = [
        'full_name' => trim($_POST['full_name'] ?? ''),
        'email'     => trim($_POST['email'] ?? ''),
        'phone'     => trim($_POST['phone'] ?? ''),
        'address'   => trim($_POST['address'] ?? ''),
        'city'      => trim($_POST['city'] ?? ''),
        'zip_code'  => trim($_POST['zip_code'] ?? ''),
        'notes'     => trim($_POST['notes'] ?? ''),
    ];
    $formData = $f;

    if (!$f['full_name']) $errors[] = 'Full name is required.';
    if (!filter_var($f['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
    if (!$f['address']) $errors[] = 'Shipping address is required.';
    if (!$f['city'])    $errors[] = 'City is required.';

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            // Insert order
            $stmt = $pdo->prepare("
                INSERT INTO orders
                    (user_id, total_amount, full_name, email, phone, address, city, zip_code, notes)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $_SESSION['user_id'], $grand,
                $f['full_name'], $f['email'], $f['phone'],
                $f['address'], $f['city'], $f['zip_code'], $f['notes']
            ]);
            $orderId = $pdo->lastInsertId();

            // Insert order items & decrease stock
            $itemStmt = $pdo->prepare("
                INSERT INTO order_items (order_id, product_id, product_name, price, quantity)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stockStmt = $pdo->prepare("
                UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?
            ");
            foreach ($cartItems as $item) {
                $itemStmt->execute([
                    $orderId, $item['product_id'],
                    $item['name'], $item['price'], $item['quantity']
                ]);
                $stockStmt->execute([$item['quantity'], $item['product_id'], $item['quantity']]);
            }

            // Clear cart
            $pdo->prepare("DELETE FROM cart WHERE user_id = ?")
                ->execute([$_SESSION['user_id']]);

            $pdo->commit();
            setFlash('success', 'Order placed successfully! Order #' . $orderId);
            redirect(SITE_URL . '/user/order-confirmation.php?id=' . $orderId);

        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = 'Failed to place order. Please try again.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/cart.php">Cart</a></li>
                <li class="breadcrumb-item active">Checkout</li>
            </ol>
        </nav>
        <h1>Checkout</h1>
    </div>
</div>

<div class="container py-5">
    <?php if (!empty($errors)): ?>
    <div class="alert alert-danger mb-4">
        <ul class="mb-0 ps-3">
            <?php foreach ($errors as $err): echo '<li>' . e($err) . '</li>'; endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <form method="POST" class="needs-validate" novalidate>
        <div class="row g-4">
            <!-- Shipping Details -->
            <div class="col-lg-7">
                <div class="checkout-card">
                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-geo-alt me-2 text-primary"></i>Shipping Information
                    </h5>

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="full_name" class="form-control"
                                   value="<?= e($formData['full_name']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control"
                                   value="<?= e($formData['email']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="tel" name="phone" class="form-control"
                                   value="<?= e($formData['phone']) ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Street Address *</label>
                            <input type="text" name="address" class="form-control"
                                   value="<?= e($formData['address']) ?>"
                                   placeholder="123 Main St, Apt 4B" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">City *</label>
                            <input type="text" name="city" class="form-control"
                                   value="<?= e($formData['city']) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">ZIP Code</label>
                            <input type="text" name="zip_code" class="form-control"
                                   value="<?= e($formData['zip_code']) ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Order Notes <span class="text-muted fw-normal">(optional)</span></label>
                            <textarea name="notes" class="form-control" rows="2"
                                      placeholder="Any special delivery instructions..."><?= e($formData['notes']) ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Payment Note -->
                <div class="checkout-card mt-4">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-credit-card me-2 text-primary"></i>Payment
                    </h5>
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        This is a demo store. No real payment is processed.
                        Click "Place Order" to complete your order.
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-5">
                <div class="checkout-card sticky-top" style="top:90px;">
                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-receipt me-2 text-primary"></i>Order Summary
                    </h5>

                    <!-- Items -->
                    <div class="mb-3">
                        <?php foreach ($cartItems as $item): ?>
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex gap-2">
                                <img src="<?= productImage($item['image']) ?>"
                                     style="width:46px;height:46px;border-radius:8px;object-fit:cover;">
                                <div>
                                    <div class="fw-600" style="font-size:13px;"><?= e($item['name']) ?></div>
                                    <small class="text-muted">Qty: <?= (int)$item['quantity'] ?></small>
                                </div>
                            </div>
                            <span class="fw-600"><?= formatPrice($item['price'] * $item['quantity']) ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <hr>

                    <div class="d-flex justify-content-between mb-2 text-muted">
                        <span>Subtotal</span><span><?= formatPrice($total) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 text-muted">
                        <span>Shipping</span>
                        <span><?= $shipping ? formatPrice($shipping) : '<span class="text-success">FREE</span>' ?></span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <strong style="font-size:1.1rem;">Total</strong>
                        <strong class="text-primary" style="font-size:1.4rem;"><?= formatPrice($grand) ?></strong>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3">
                        <i class="bi bi-bag-check me-2"></i>Place Order — <?= formatPrice($grand) ?>
                    </button>

                    <p class="text-center text-muted mt-3 mb-0" style="font-size:12px;">
                        <i class="bi bi-shield-lock me-1"></i>
                        Your information is safe and secure.
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
