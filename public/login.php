<?php require_once __DIR__ . '/../includes/bootstrap.php';
if (user()) go('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_token();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $q = db()->prepare('SELECT * FROM users WHERE email=? LIMIT 1');
    $q->execute([$email]);
    $u = $q->fetch();
    if ($u && $u['status'] === 'active' && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int)$u['id'], 'name' => $u['full_name'], 'role' => $u['role']];
        go('dashboard.php');
    }
    if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
        if ($u['status'] === 'pending') $error = 'Your registration is awaiting Administrator approval.';
        elseif ($u['status'] === 'rejected') $error = 'Your registration was not approved. Contact the Administrator.';
        else $error = 'Your account is inactive. Contact the Administrator.';
    } else $error = 'Invalid email or password.';
}
$pageTitle = 'Login';
require __DIR__ . '/../includes/header.php'; ?><div class="card narrow">
    <h1>Login</h1><?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?= e(token()) ?>"><label>Email<input type="email" required name="email"></label><label>Password<input type="password" required name="password"></label>
        <p><button>Login</button></p>
    </form><a href="signup.php">Create account</a>
</div><?php require __DIR__ . '/../includes/footer.php'; ?>