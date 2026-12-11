<?php
// ============================================================
// login.php - User Login
// ============================================================
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Login — ' . SITE_NAME;
if (isLoggedIn()) redirect(SITE_URL . '/');

$error    = '';
$email    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Please enter both email and password.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND status = 'active'");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Regenerate session to prevent session fixation
            session_regenerate_id(true);
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_name']  = $user['name'];
            $_SESSION['user_email'] = $user['email'];

            $redirect = $_GET['redirect'] ?? (SITE_URL . '/');
            setFlash('success', 'Welcome back, ' . $user['name'] . '!');
            redirect($redirect);
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">
            <a href="<?= SITE_URL ?>/"><i class="bi bi-bag-heart-fill"></i> <?= SITE_NAME ?></a>
        </div>

        <h2 class="auth-title">Welcome Back</h2>
        <p class="auth-subtitle">Login to your account to continue shopping.</p>

        <?php if ($error): ?>
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-circle me-2"></i><?= e($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control"
                       value="<?= e($email) ?>"
                       placeholder="john@example.com" required autofocus>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="password-toggle">
                    <input type="password" name="password" class="form-control"
                           placeholder="Your password" required>
                    <button type="button" class="toggle-btn">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 mb-3">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login
            </button>

            <p class="text-center text-muted mb-0" style="font-size:14px;">
                Don't have an account?
                <a href="<?= SITE_URL ?>/register.php" class="fw-600">Sign up free</a>
            </p>
        </form>

        <!-- Demo credentials note -->
        <div class="mt-4 p-3 rounded" style="background:var(--gray-100);font-size:12px;">
            <strong>Admin access:</strong> <a href="<?= SITE_URL ?>/admin/">Admin Panel →</a><br>
            <strong>Email:</strong> admin@store.com &nbsp;|&nbsp; <strong>Password:</strong> password
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
