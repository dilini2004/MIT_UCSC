<?php
require_once __DIR__ . '/../includes/bootstrap.php';
allow(['admin']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_token();
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    $action = $_POST['action'] ?? '';
    if (!$id || !in_array($action, ['approve','reject'], true)) {
        http_response_code(400); exit('Invalid approval request.');
    }
    $status = $action === 'approve' ? 'active' : 'rejected';
    $q = db()->prepare("UPDATE users SET status=? WHERE id=? AND role='donor' AND status='pending'");
    $q->execute([$status, $id]);
    flash($q->rowCount() ? 'Registration reviewed successfully.' : 'No pending donor found for that request.');
    go('approvals.php');
}
$rows = db()->query("SELECT id, full_name, email, created_at FROM users WHERE role='donor' AND status='pending' ORDER BY created_at ASC, id ASC")->fetchAll();
$pageTitle = 'Donor Approvals';
require __DIR__ . '/../includes/header.php';
?>
<div class="card"><h1>Pending Donor Registrations</h1>
<p>Only an Administrator can approve or reject new donor accounts.</p>
<?php if (!$rows): ?><p>No pending registrations.</p><?php else: ?>
<div style="overflow-x:auto"><table style="width:100%;text-align:left;border-spacing:12px">
<thead><tr><th>Name</th><th>Email</th><th>Registered</th><th>Action</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr>
<td><?= e($r['full_name']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['created_at']) ?></td>
<td><form method="post" style="display:inline">
<input type="hidden" name="csrf" value="<?= e(token()) ?>">
<input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
<button name="action" value="approve" type="submit">Approve</button>
<button name="action" value="reject" type="submit" onclick="return confirm('Reject this registration?')">Reject</button>
</form></td></tr><?php endforeach; ?></tbody></table></div>
<?php endif; ?></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
