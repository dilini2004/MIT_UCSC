<?php require_once __DIR__ . '/../includes/bootstrap.php';
if (user()) go('dashboard.php');
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_token();
    $name = trim($_POST['full_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    if (mb_strlen($name) < 2 || mb_strlen($name) > 120) $errors[] = 'Name must be 2–120 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) $errors[] = 'Enter a valid email.';
    if (strlen($pass) < 8 || !preg_match('/[A-Za-z]/', $pass) || !preg_match('/[0-9]/', $pass)) $errors[] = 'Password needs at least 8 characters, one letter and one number.';
    if ($pass !== $confirm) $errors[] = 'Passwords do not match.';
    if (!$errors) {
        try {
            $q = db()->prepare("INSERT INTO users(full_name,email,password_hash,role,status) VALUES(?,?,?,'donor','pending')");
            $q->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
            flash('Registration submitted. Wait for Administrator approval before logging in.');
            go('login.php');
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') $errors[] = 'Email is already registered.';
            else throw $ex;
        }
    }
}
$pageTitle = 'Sign up';
require __DIR__ . '/../includes/header.php'; ?><div class="card narrow">
    <h1>Create donor account</h1>
    <p class="muted">Organiser, Treasurer and Administrator access is assigned by an administrator.</p><?php foreach ($errors as $error): ?><p class="error"><?= e($error) ?></p><?php endforeach; ?><form method="post"><input type="hidden" name="csrf" value="<?= e(token()) ?>"><label>Full name<input required maxlength="120" name="full_name" value="<?= e($_POST['full_name'] ?? '') ?>"></label><label>Email<input required type="email" maxlength="190" name="email" value="<?= e($_POST['email'] ?? '') ?>"></label><label>Password<input required type="password" minlength="8" name="password"></label><label>Confirm password<input required type="password" name="confirm"></label>
        <p><button>Create account</button></p>
    </form><a href="login.php">Already registered? Login</a>
</div><?php require __DIR__ . '/../includes/footer.php'; ?>