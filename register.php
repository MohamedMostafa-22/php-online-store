<?php
// ============================================================
// register.php - User Registration
// ============================================================
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Create Account — ' . SITE_NAME;

// Redirect if already logged in
if (isLoggedIn()) redirect(SITE_URL . '/');

$errors = [];
$formData = ['name' => '', 'email' => '', 'phone' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    $formData = compact('name', 'email', 'phone');

    // Validation
    if (strlen($name) < 2) $errors[] = 'Name must be at least 2 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';

    // Check if email exists
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) $errors[] = 'An account with this email already exists.';
    }

    // Create account
    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $hash]);

        $userId = $pdo->lastInsertId();
        $_SESSION['user_id']   = $userId;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email']= $email;

        setFlash('success', 'Welcome, ' . $name . '! Your account has been created.');
        redirect(SITE_URL . '/');
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">
            <a href="<?= SITE_URL ?>/"><i class="bi bi-bag-heart-fill"></i> <?= SITE_NAME ?></a>
        </div>

        <h2 class="auth-title">Create Account</h2>
        <p class="auth-subtitle">Join thousands of happy shoppers today!</p>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <ul class="mb-0 ps-3">
                <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <form method="POST" class="needs-validate" novalidate>
            <div class="mb-3">
                <label class="form-label">Full Name *</label>
                <input type="text" name="name" class="form-control"
                       value="<?= e($formData['name']) ?>"
                       placeholder="John Doe" required minlength="2">
                <div class="invalid-feedback">Please enter your name.</div>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address *</label>
                <input type="email" name="email" class="form-control"
                       value="<?= e($formData['email']) ?>"
                       placeholder="john@example.com" required>
                <div class="invalid-feedback">Please enter a valid email.</div>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone <span class="text-muted fw-normal">(optional)</span></label>
                <input type="tel" name="phone" class="form-control"
                       value="<?= e($formData['phone']) ?>"
                       placeholder="+1 (555) 000-0000">
            </div>

            <div class="mb-3">
                <label class="form-label">Password *</label>
                <div class="password-toggle">
                    <input type="password" name="password" class="form-control"
                           placeholder="Min. 6 characters" required minlength="6">
                    <button type="button" class="toggle-btn">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <div class="invalid-feedback">Password must be at least 6 characters.</div>
            </div>

            <div class="mb-4">
                <label class="form-label">Confirm Password *</label>
                <div class="password-toggle">
                    <input type="password" name="confirm_password" class="form-control"
                           placeholder="Repeat your password" required>
                    <button type="button" class="toggle-btn">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 mb-3">
                <i class="bi bi-person-plus me-2"></i>Create Account
            </button>

            <p class="text-center text-muted mb-0" style="font-size:14px;">
                Already have an account?
                <a href="<?= SITE_URL ?>/login.php" class="fw-600">Login here</a>
            </p>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
