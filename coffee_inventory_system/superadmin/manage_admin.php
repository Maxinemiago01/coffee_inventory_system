<?php
require_once "../config/db.php";
require_once "../security/auth.php";
require_once "../security/csrf.php";
require_role('superadmin');
$token = generate_csrf_token();
?>
<?php
$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_admin'])) {
    if (verify_csrf_token($_POST['csrf_token'] ?? '')) {
        try {
            $stmt = $pdo->prepare("INSERT INTO users(full_name, username, email, password, role) VALUES(?,?,?,?, 'admin')");
            $stmt->execute([clean($_POST['full_name']), clean($_POST['username']), clean($_POST['email']), password_hash($_POST['password'], PASSWORD_DEFAULT)]);
            $msg = "Admin added.";
        } catch(PDOException $e) { $msg = "Username or email already exists."; }
    }
}
if (isset($_GET['archive'])) {
    $pdo->prepare("UPDATE users SET status='archived' WHERE id=? AND role='admin'")->execute([(int)$_GET['archive']]);
}
if (isset($_GET['restore'])) {
    $pdo->prepare("UPDATE users SET status='active' WHERE id=? AND role='admin'")->execute([(int)$_GET['restore']]);
}
$admins = $pdo->query("SELECT * FROM users WHERE role='admin' ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Manage Admin</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="page wide">
<a class="back" href="dashboard.php">← Back</a>
<h1>Manage Admin</h1>
<?php if($msg) echo "<div class='alert'>".clean($msg)."</div>"; ?>
<form method="POST" class="panel grid-form">
<input type="hidden" name="csrf_token" value="<?php echo $token; ?>">
<input name="full_name" placeholder="Full name" required>
<input name="username" placeholder="Username" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="add_admin" class="btn">Add Admin</button>
</form>
<table>
<tr><th>Name</th><th>Username</th><th>Email</th><th>Status</th><th>Created</th><th>Action</th></tr>
<?php foreach($admins as $a): ?>
<tr>
<td><?php echo clean($a['full_name']); ?></td>
<td><?php echo clean($a['username']); ?></td>
<td><?php echo clean($a['email']); ?></td>
<td><?php echo clean($a['status']); ?></td>
<td><?php echo clean($a['created_at']); ?></td>
<td>
<?php if($a['status']==='active'): ?>
<a class="small-btn danger" href="?archive=<?php echo $a['id']; ?>">Archive</a>
<?php else: ?>
<a class="small-btn restore" href="?restore=<?php echo $a['id']; ?>">Restore</a>
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>
</body>
</html>
