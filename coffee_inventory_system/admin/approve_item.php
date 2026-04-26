<?php
require_once "../config/db.php";
require_once "../security/auth.php";
require_once "../security/csrf.php";
require_role('admin');
$token = generate_csrf_token();
?>
<?php
if (isset($_GET['approve'])) {
    $h = clean($_GET['approve']);
    $stmt = $pdo->prepare("UPDATE items SET approval_status='approved' WHERE item_hash=?");
    $stmt->execute([$h]);
}
if (isset($_GET['decline'])) {
    $h = clean($_GET['decline']);
    $stmt = $pdo->prepare("UPDATE items SET approval_status='declined' WHERE item_hash=?");
    $stmt->execute([$h]);
}
$stmt = $pdo->query("SELECT i.*, u.full_name FROM items i LEFT JOIN users u ON i.added_by=u.id WHERE i.approval_status='pending' ORDER BY i.created_at DESC");
$items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Approve Items</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="page wide">
<a class="back" href="dashboard.php">← Back</a>
<h1>Approve Added Items</h1>
<table>
<tr><th>Name</th><th>Qty</th><th>Added By</th><th>Created At</th><th>Action</th></tr>
<?php foreach($items as $item): ?>
<tr>
<td><?php echo clean($item['item_name']); ?></td>
<td><?php echo clean($item['quantity'].' '.$item['unit']); ?></td>
<td><?php echo clean($item['full_name']); ?></td>
<td><?php echo clean($item['created_at']); ?></td>
<td>
<a class="small-btn restore" href="?approve=<?php echo clean($item['item_hash']); ?>">Approve</a>
<a class="small-btn danger" href="?decline=<?php echo clean($item['item_hash']); ?>">Decline</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>
</body>
</html>
