<?php
require_once "../config/db.php";
require_once "../security/auth.php";
require_once "../security/csrf.php";
require_role('admin');
$token = generate_csrf_token();
?>
<?php
$items = $pdo->query("SELECT i.*, u.full_name FROM items i LEFT JOIN users u ON i.added_by=u.id ORDER BY i.created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Items</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="page wide">
<a class="back" href="dashboard.php">← Back</a>
<h1>Coffee Inventory Items</h1>
<table>
<tr>
<th>Name</th><th>Category</th><th>Qty</th><th>Status</th><th>Approval</th><th>Added By</th><th>Timestamp</th><th>Action</th>
</tr>
<?php foreach($items as $item): ?>
<tr>
<td><?php echo clean($item['item_name']); ?></td>
<td><?php echo clean($item['category']); ?></td>
<td><?php echo clean($item['quantity'].' '.$item['unit']); ?></td>
<td><?php echo clean($item['item_status']); ?></td>
<td><?php echo clean($item['approval_status']); ?></td>
<td><?php echo clean($item['full_name'] ?? 'Unknown'); ?></td>
<td><?php echo clean($item['created_at']); ?></td>
<td>
<a class="small-btn" href="update_item.php?h=<?php echo clean($item['item_hash']); ?>">Update</a>
<?php if($item['item_status']==='active'): ?>
<a class="small-btn danger" href="archive_item.php?h=<?php echo clean($item['item_hash']); ?>">Archive</a>
<?php else: ?>
<a class="small-btn restore" href="restore_item.php?h=<?php echo clean($item['item_hash']); ?>">Restore</a>
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>
</body>
</html>
