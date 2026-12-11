<?php
// ============================================================
// includes/functions.php - Global Helper Functions
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── Security Helpers ────────────────────────────────────────

/**
 * Sanitize output to prevent XSS
 */
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect to a URL
 */
function redirect(string $url): void {
    header("Location: $url");
    exit();
}

/**
 * Flash message system
 */
function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function showFlash(): void {
    $flash = getFlash();
    if ($flash) {
        $type = $flash['type'] === 'error' ? 'danger' : $flash['type'];
        echo '<div class="alert alert-' . e($type) . ' alert-dismissible fade show" role="alert">'
           . e($flash['message'])
           . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}

// ── Auth Helpers ─────────────────────────────────────────────

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        setFlash('warning', 'Please log in to continue.');
        redirect(SITE_URL . '/login.php');
    }
}

function isAdminLoggedIn(): bool {
    return isset($_SESSION['admin_id']);
}

function requireAdmin(): void {
    if (!isAdminLoggedIn()) {
        setFlash('error', 'Admin access required.');
        redirect(SITE_URL . '/admin/login.php');
    }
}

// ── Product Helpers ──────────────────────────────────────────

/**
 * Get product image URL (fallback to placeholder)
 */
function productImage(string $image): string {
    $path = UPLOAD_PATH . $image;
    if ($image && file_exists($path)) {
        return UPLOAD_URL . $image;
    }
    return SITE_URL . '/assets/images/placeholder.jpg';
}

/**
 * Format price with currency symbol
 */
function formatPrice(float $price): string {
    return '$' . number_format($price, 2);
}

/**
 * Generate a URL-friendly slug from a string
 */
function makeSlug(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

// ── Cart Helpers ─────────────────────────────────────────────

/**
 * Get number of items in the user's cart
 */
function cartCount(PDO $pdo): int {
    if (!isLoggedIn()) return 0;
    $stmt = $pdo->prepare("SELECT SUM(quantity) FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return (int) $stmt->fetchColumn();
}

/**
 * Get full cart with product details
 */
function getCartItems(PDO $pdo): array {
    if (!isLoggedIn()) return [];
    $stmt = $pdo->prepare("
        SELECT c.id as cart_id, c.quantity, 
               p.id as product_id, p.name, p.price, p.image, p.stock
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetchAll();
}

/**
 * Get cart total price
 */
function cartTotal(array $items): float {
    return array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));
}

// ── Pagination ───────────────────────────────────────────────

function paginate(int $total, int $perPage, int $currentPage): array {
    $totalPages = (int) ceil($total / $perPage);
    $offset = ($currentPage - 1) * $perPage;
    return compact('totalPages', 'offset', 'perPage');
}

// ── Order Status Badge ───────────────────────────────────────

function statusBadge(string $status): string {
    $map = [
        'pending'    => 'warning',
        'processing' => 'info',
        'shipped'    => 'primary',
        'delivered'  => 'success',
        'cancelled'  => 'danger',
    ];
    $color = $map[$status] ?? 'secondary';
    return '<span class="badge bg-' . $color . '">' . ucfirst(e($status)) . '</span>';
}
