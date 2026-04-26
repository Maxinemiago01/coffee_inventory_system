<?php
require_once "../config/db.php";
require_once "../security/auth.php";
require_once "../security/csrf.php";
require_role('regular');
$token = generate_csrf_token();
?>
<?php
$q = clean($_GET['q'] ?? '');
if ($q) {
    $stmt = $pdo->prepare("SELECT * FROM items WHERE approval_status='approved' AND item_status='active' AND (item_name LIKE ? OR category LIKE ? OR description LIKE ?) ORDER BY created_at DESC");
    $like = "%$q%";
    $stmt->execute([$like, $like, $like]);
} else {
    $stmt = $pdo->query("SELECT * FROM items WHERE approval_status='approved' AND item_status='active' ORDER BY created_at DESC");
}
$items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Search Items</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="page wide">
<a class="back" href="dashboard.php">← Back</a>
<h1>View / Search Coffee Items</h1>
<form method="GET" class="search-bar">
<input name="q" placeholder="Search item, category, description..." value="<?php echo clean($q); ?>">
<button class="btn">Search</button>
</form>
<table>
<tr><th>Name</th><th>Description</th><th>Category</th><th>Quantity</th><th>Date Added</th></tr>
<?php foreach($items as $item): ?>
<tr>
<td><?php echo clean($item['item_name']); ?></td>
<td><?php echo clean($item['description']); ?></td>
<td><?php echo clean($item['category']); ?></td>
<td><?php echo clean($item['quantity'].' '.$item['unit']); ?></td>
<td><?php echo clean($item['created_at']); ?></td>
</tr>
<?php endforeach; ?>
</table>
</div>
</body>
</html>
