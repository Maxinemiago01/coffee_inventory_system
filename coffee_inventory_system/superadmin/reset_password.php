<?php
require_once "../config/db.php";
require_once "../security/auth.php";
require_once "../security/csrf.php";
require_role('superadmin');
$token = generate_csrf_token();
?>
<?php
$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $id = (int)$_POST['admin_id'];
        $pass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE users SET password=? WHERE id=? AND role='admin'")->execute([$pass, $id]);
        $msg = "Admin password reset.";
    }
}
$admins = $pdo->query("SELECT * FROM users WHERE role='admin' AND status='active'")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Reset Admin Password</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="page">
<a class="back" href="dashboard.php">← Back</a>
<h1>Reset Admin Password</h1>
<?php if($msg) echo "<div class='alert'>".clean($msg)."</div>"; ?>
<form method="POST" class="panel">
<input type="hidden" name="csrf_token" value="<?php echo $token; ?>">
<label>Select Admin</label>
<select name="admin_id">
<?php foreach($admins as $a): ?>
<option value="<?php echo $a['id']; ?>"><?php echo clean($a['full_name'].' - '.$a['username']); ?></option>
<?php endforeach; ?>
</select>
<label>New Password</label>
<input type="password" name="new_password" required>
<button class="btn">Reset Password</button>
</form>
</div>
</body>
</html>
