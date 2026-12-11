<?php
// ============================================================
// products.php - Shop / Products Listing Page
// ============================================================
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Shop — ' . SITE_NAME;

// ── Input Sanitization ──────────────────────────────────────
$search   = trim($_GET['search'] ?? '');
$catSlug  = trim($_GET['category'] ?? '');
$sort     = $_GET['sort'] ?? 'newest';
$page     = max(1, (int)($_GET['page'] ?? 1));
$perPage  = 12;

// ── Categories ──────────────────────────────────────────────
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

// ── Build Query ─────────────────────────────────────────────
$where  = ["p.status = 'active'"];
$params = [];

if ($search !== '') {
    $where[]  = "(p.name LIKE ? OR p.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($catSlug !== '') {
    $where[]  = "c.slug = ?";
    $params[] = $catSlug;
}

$whereSQL = 'WHERE ' . implode(' AND ', $where);

$orderSQL = match ($sort) {
    'price_asc'  => 'ORDER BY p.price ASC',
    'price_desc' => 'ORDER BY p.price DESC',
    'name_asc'   => 'ORDER BY p.name ASC',
    default      => 'ORDER BY p.created_at DESC',
};

// Count total for pagination
$countStmt = $pdo->prepare("
    SELECT COUNT(*) FROM products p
    JOIN categories c ON p.category_id = c.id $whereSQL
");
$countStmt->execute($params);
$totalProducts = (int)$countStmt->fetchColumn();

$pagInfo = paginate($totalProducts, $perPage, $page);

// Fetch products
$stmt = $pdo->prepare("
    SELECT p.*, c.name as category_name, c.slug as category_slug
    FROM products p
    JOIN categories c ON p.category_id = c.id
    $whereSQL
    $orderSQL
    LIMIT {$pagInfo['perPage']} OFFSET {$pagInfo['offset']}
");
$stmt->execute($params);
$products = $stmt->fetchAll();

// Active category name for display
$activeCat = null;
if ($catSlug) {
    foreach ($categories as $c) {
        if ($c['slug'] === $catSlug) { $activeCat = $c; break; }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<script>const SITE_URL = '<?= SITE_URL ?>';</script>

<!-- ── Page Header ────────────────────────────────────────── -->
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/">Home</a></li>
                <li class="breadcrumb-item active">Shop</li>
                <?php if ($activeCat): ?>
                <li class="breadcrumb-item active"><?= e($activeCat['name']) ?></li>
                <?php endif; ?>
            </ol>
        </nav>
        <h1>
            <?php if ($search): ?>
                Search: "<?= e($search) ?>"
            <?php elseif ($activeCat): ?>
                <?= e($activeCat['name']) ?>
            <?php else: ?>
                All Products
            <?php endif; ?>
        </h1>
        <p class="text-white-50 mb-0"><?= $totalProducts ?> product<?= $totalProducts !== 1 ? 's' : '' ?> found</p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">

        <!-- ── Sidebar ──────────────────────────────────────── -->
        <div class="col-lg-3">
            <!-- Categories Filter -->
            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-funnel me-2"></i>Categories</h6>
                    <div class="d-flex flex-column gap-1">
                        <a href="<?= SITE_URL ?>/products.php<?= $search ? '?search='.urlencode($search) : '' ?>"
                           class="category-pill <?= !$catSlug ? 'active' : '' ?> justify-content-start">
                            <i class="bi bi-grid"></i> All
                        </a>
                        <?php foreach ($categories as $cat): ?>
                        <a href="<?= SITE_URL ?>/products.php?category=<?= e($cat['slug']) ?><?= $search ? '&search='.urlencode($search) : '' ?>"
                           class="category-pill <?= $catSlug === $cat['slug'] ? 'active' : '' ?> justify-content-start">
                            <?= e($cat['name']) ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Search Box -->
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-search me-2"></i>Search</h6>
                    <form action="<?= SITE_URL ?>/products.php" method="GET">
                        <?php if ($catSlug): ?>
                        <input type="hidden" name="category" value="<?= e($catSlug) ?>">
                        <?php endif; ?>
                        <div class="input-group">
                            <input type="text" name="search" class="form-control"
                                   placeholder="Search..." value="<?= e($search) ?>">
                            <button class="btn btn-primary" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                    <?php if ($search): ?>
                    <a href="<?= SITE_URL ?>/products.php<?= $catSlug ? '?category='.$catSlug : '' ?>"
                       class="btn btn-sm btn-outline-secondary mt-2 w-100">
                        <i class="bi bi-x me-1"></i>Clear Search
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- ── Product Grid ─────────────────────────────────── -->
        <div class="col-lg-9">
            <!-- Sort Bar -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <p class="text-muted mb-0 small">
                    Showing <strong><?= count($products) ?></strong> of
                    <strong><?= $totalProducts ?></strong> results
                </p>
                <form method="GET" action="<?= SITE_URL ?>/products.php" class="d-flex gap-2 align-items-center">
                    <?php if ($search): ?>
                    <input type="hidden" name="search" value="<?= e($search) ?>">
                    <?php endif; ?>
                    <?php if ($catSlug): ?>
                    <input type="hidden" name="category" value="<?= e($catSlug) ?>">
                    <?php endif; ?>
                    <label class="text-muted small mb-0">Sort:</label>
                    <select name="sort" class="form-select form-select-sm" style="width:auto;"
                            onchange="this.form.submit()">
                        <option value="newest"     <?= $sort==='newest'     ? 'selected':'' ?>>Newest</option>
                        <option value="price_asc"  <?= $sort==='price_asc'  ? 'selected':'' ?>>Price: Low–High</option>
                        <option value="price_desc" <?= $sort==='price_desc' ? 'selected':'' ?>>Price: High–Low</option>
                        <option value="name_asc"   <?= $sort==='name_asc'   ? 'selected':'' ?>>Name: A–Z</option>
                    </select>
                </form>
            </div>

            <?php if (empty($products)): ?>
            <div class="empty-state">
                <i class="bi bi-search"></i>
                <h4>No products found</h4>
                <p class="text-muted">Try a different search term or browse all categories.</p>
                <a href="<?= SITE_URL ?>/products.php" class="btn btn-primary mt-2">View All Products</a>
            </div>
            <?php else: ?>
            <div class="row g-4">
                <?php foreach ($products as $p): ?>
                <div class="col-6 col-md-4">
                    <?php include __DIR__ . '/includes/product_card.php'; ?>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($pagInfo['totalPages'] > 1): ?>
            <nav class="mt-5 d-flex justify-content-center">
                <ul class="pagination">
                    <?php if ($page > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?= $page-1 ?>&sort=<?= e($sort) ?>&category=<?= e($catSlug) ?>&search=<?= e($search) ?>">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $pagInfo['totalPages']; $i++): ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>&sort=<?= e($sort) ?>&category=<?= e($catSlug) ?>&search=<?= e($search) ?>">
                            <?= $i ?>
                        </a>
                    </li>
                    <?php endfor; ?>
                    <?php if ($page < $pagInfo['totalPages']): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?= $page+1 ?>&sort=<?= e($sort) ?>&category=<?= e($catSlug) ?>&search=<?= e($search) ?>">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </nav>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
