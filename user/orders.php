<?php
// ============================================================
// user/orders.php - My Orders Page
// ============================================================
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'My Orders — ' . SITE_NAME;
requireLogin();

$stmt = $pdo->prepare("
    SELECT * FROM orders WHERE user_id = ?
    ORDER BY created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/">Home</a></li>
                <li class="breadcrumb-item active">My Orders</li>
            </ol>
        </nav>
        <h1>My Orders</h1>
        <p class="text-white-50 mb-0"><?= count($orders) ?> order<?= count($orders) !== 1 ? 's' : '' ?> placed</p>
    </div>
</div>

<div class="container py-5">
    <?php if (empty($orders)): ?>
    <div class="empty-state">
        <i class="bi bi-box-seam"></i>
        <h4>No orders yet</h4>
        <p class="text-muted">Start shopping and your orders will appear here.</p>
        <a href="<?= SITE_URL ?>/products.php" class="btn btn-primary mt-2">
            <i class="bi bi-grid me-2"></i>Browse Products
        </a>
    </div>
    <?php else: ?>
    <?php foreach ($orders as $order): ?>
    <div class="order-card">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
                <span class="order-id">Order #<?= (int)$order['id'] ?></span>
                <div class="text-muted small mt-1">
                    <i class="bi bi-calendar3 me-1"></i>
                    <?= date('F j, Y \a\t g:i A', strtotime($order['created_at'])) ?>
                </div>
            </div>
            <div class="text-end">
                <?= statusBadge($order['status']) ?>
                <div class="fw-700 text-primary mt-1" style="font-size:1.1rem;">
                    <?= formatPrice($order['total_amount']) ?>
                </div>
            </div>
        </div>
        <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
            <div class="text-muted small">
                <i class="bi bi-geo-alt me-1"></i>
                <?= e($order['city'] ? $order['city'] . ', ' : '') ?>
                <?= e($order['address']) ?>
            </div>
            <a href="<?= SITE_URL ?>/user/order-confirmation.php?id=<?= (int)$order['id'] ?>"
               class="btn btn-sm btn-outline-primary">
                <i class="bi bi-eye me-1"></i>View Details
            </a>
        </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
