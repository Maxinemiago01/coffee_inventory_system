<?php
require_once "../config/db.php";
require_once "../security/auth.php";
require_once "../security/csrf.php";
require_role('admin');
$token = generate_csrf_token();
?>
<?php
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
        $hash = hash('sha256', uniqid($name, true));

        $stmt = $pdo->prepare("INSERT INTO items (item_hash, item_name, description, category, quantity, unit, added_by, approval_status) VALUES (?, ?, ?, ?, ?, ?, ?, 'approved')");
        $stmt->execute([$hash, $name, $desc, $category, $qty, $unit, $_SESSION['user_id']]);
        $msg = "Item added successfully.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Item</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="page">
<a class="back" href="dashboard.php">← Back</a>
<h1>Add Coffee Item</h1>
<?php if($msg) echo "<div class='alert'>".clean($msg)."</div>"; ?>
<form method="POST" class="panel">
<input type="hidden" name="csrf_token" value="<?php echo $token; ?>">
<label>Item Name</label><input name="item_name" required>
<label>Description</label><textarea name="description"></textarea>
<label>Category</label><input name="category" placeholder="Beans, Cups, Syrup, Machine">
<label>Quantity</label><input type="number" name="quantity" min="0" required>
<label>Unit</label><input name="unit" value="pcs">
<button class="btn">Save Item</button>
</form>
</div>
</body>
</html>
