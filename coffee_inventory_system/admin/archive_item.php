<?php
require_once "../config/db.php";
require_once "../security/auth.php";
require_once "../security/csrf.php";
require_role('admin');
$token = generate_csrf_token();
?>
<?php
$hash = clean($_GET['h'] ?? '');
$stmt = $pdo->prepare("UPDATE items SET item_status='archived' WHERE item_hash=?");
$stmt->execute([$hash]);
header("Location: items.php");
exit();
?>
