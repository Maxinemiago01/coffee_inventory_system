<?php
require_once "../config/db.php";
require_once "../security/auth.php";
require_once "../security/csrf.php";
require_role('admin');
$token = generate_csrf_token();
?>
<?php
$hash = clean($_GET['h'] ?? '');
$stmt = $pdo->prepare("SELECT * FROM items WHERE item_hash=?");
$stmt->execute([$hash]);
$item = $stmt->fetch();
if (!$item) die("Item not found.");

$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $msg = "Invalid token.";
    } else {
        $name = clean($_POST['item_name']);
        $desc = clean($_POST['description']);
        $category = clean($_POST['category']);
        $qty = (int)$_POST['quantity'];
        $unit = clean($_POST['unit']);

        $stmt = $pdo->prepare("UPDATE items SET item_name=?, description=?, category=?, quantity=?, unit=? WHERE item_hash=?");
        $stmt->execute([$name, $desc, $category, $qty, $unit, $hash]);
        $msg = "Item updated.";
        $stmt = $pdo->prepare("SELECT * FROM items WHERE item_hash=?");
        $stmt->execute([$hash]);
        $item = $stmt->fetch();
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Update Item</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="page">
<a class="back" href="items.php">← Back</a>
<h1>Update Item</h1>
<?php if($msg) echo "<div class='alert'>".clean($msg)."</div>"; ?>
<form method="POST" class="panel">
<input type="hidden" name="csrf_token" value="<?php echo $token; ?>">
<label>Item Name</label><input name="item_name" value="<?php echo clean($item['item_name']); ?>" required>
<label>Description</label><textarea name="description"><?php echo clean($item['description']); ?></textarea>
<label>Category</label><input name="category" value="<?php echo clean($item['category']); ?>">
<label>Quantity</label><input type="number" name="quantity" min="0" value="<?php echo clean($item['quantity']); ?>" required>
<label>Unit</label><input name="unit" value="<?php echo clean($item['unit']); ?>">
<button class="btn">Update</button>
</form>
</div>
</body>
</html>
