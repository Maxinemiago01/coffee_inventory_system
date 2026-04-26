<?php
require_once "../config/db.php";
require_once "../security/auth.php";
require_once "../security/csrf.php";
require_role('admin');
$token = generate_csrf_token();
?>
<?php
$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_user'])) {
    if (verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $stmt = $pdo->prepare("INSERT INTO users(full_name, username, email, password, role) VALUES(?,?,?,?, 'regular')");
        try {
            $stmt->execute([clean($_POST['full_name']), clean($_POST['username']), clean($_POST['email']), password_hash($_POST['password'], PASSWORD_DEFAULT)]);
            $msg = "User added.";
        } catch(PDOException $e) { $msg = "Username or email already exists."; }
    }
}
if (isset($_GET['archive'])) {
    $id = (int)$_GET['archive'];
    $pdo->prepare("UPDATE users SET status='archived' WHERE id=? AND role='regular'")->execute([$id]);
}
if (isset($_GET['restore'])) {
    $id = (int)$_GET['restore'];
    $pdo->prepare("UPDATE users SET status='active' WHERE id=? AND role='regular'")->execute([$id]);
}
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['reset'])) {
    if (verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $id = (int)$_POST['user_id'];
        $new = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE users SET password=? WHERE id=? AND role='regular'")->execute([$new, $id]);
        $msg = "Password reset.";
    }
}
$users = $pdo->query("SELECT * FROM users WHERE role='regular' ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Manage Users</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="page wide">
<a class="back" href="dashboard.php">← Back</a>
<h1>Manage Regular Users</h1>
<?php if($msg) echo "<div class='alert'>".clean($msg)."</div>"; ?>
<form method="POST" class="panel grid-form">
<input type="hidden" name="csrf_token" value="<?php echo $token; ?>">
<input name="full_name" placeholder="Full name" required>
<input name="username" placeholder="Username" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="add_user" class="btn">Add User</button>
</form>
<table>
<tr><th>Name</th><th>Username</th><th>Email</th><th>Status</th><th>Created</th><th>Action</th></tr>
<?php foreach($users as $u): ?>
<tr>
<td><?php echo clean($u['full_name']); ?></td>
<td><?php echo clean($u['username']); ?></td>
<td><?php echo clean($u['email']); ?></td>
<td><?php echo clean($u['status']); ?></td>
<td><?php echo clean($u['created_at']); ?></td>
<td>
<?php if($u['status']==='active'): ?>
<a class="small-btn danger" href="?archive=<?php echo $u['id']; ?>">Archive</a>
<?php else: ?>
<a class="small-btn restore" href="?restore=<?php echo $u['id']; ?>">Restore</a>
<?php endif; ?>
<form method="POST" class="inline-form">
<input type="hidden" name="csrf_token" value="<?php echo $token; ?>">
<input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
<input type="password" name="new_password" placeholder="New password" required>
<button name="reset" class="small-btn">Reset</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>
</body>
</html>
