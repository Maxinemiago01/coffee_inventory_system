<?php
require_once "../config/db.php";
require_once "../security/auth.php";
require_role('admin');

$totalItems = $pdo->query("SELECT COUNT(*) AS total FROM items")->fetch()['total'];
$pendingItems = $pdo->query("SELECT COUNT(*) AS total FROM items WHERE approval_status='pending'")->fetch()['total'];
$activeUsers = $pdo->query("SELECT COUNT(*) AS total FROM users WHERE role='regular' AND status='active'")->fetch()['total'];
$archivedItems = $pdo->query("SELECT COUNT(*) AS total FROM items WHERE item_status='archived'")->fetch()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="dash-body">

<div class="dash-layout">

    <aside class="dash-sidebar">
        <img src="../resources/logo.png" class="dash-logo">
        <h2>Admin Panel</h2>

        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="items.php">View Items</a>
        <a href="add_item.php">Add Item</a>
        <a href="approve_item.php">Approve Items</a>
        <a href="users.php">Manage Users</a>
        <a href="../user/dashboard.php">View User Dashboard</a>
        <a href="../auth/logout.php" class="logout-link">Logout</a>
    </aside>

    <main class="dash-main">
        <div class="dash-header">
            <div>
                <h1>Welcome, <?php echo clean($_SESSION['full_name']); ?></h1>
                <p>Manage coffee inventory, users, and approval requests.</p>
            </div>
            <span class="role-badge">Admin</span>
        </div>

        <div class="dash-cards">
            <div class="dash-card">
                <h3>Total Items</h3>
                <p><?php echo $totalItems; ?></p>
                <small>All coffee inventory items</small>
            </div>

            <div class="dash-card">
                <h3>Pending Items</h3>
                <p><?php echo $pendingItems; ?></p>
                <small>Waiting for approval</small>
            </div>

            <div class="dash-card">
                <h3>Active Users</h3>
                <p><?php echo $activeUsers; ?></p>
                <small>Registered regular users</small>
            </div>

            <div class="dash-card">
                <h3>Archived Items</h3>
                <p><?php echo $archivedItems; ?></p>
                <small>Removed but restorable</small>
            </div>
        </div>

        <div class="dash-section">
            <h2>Admin Features</h2>

            <div class="feature-grid">
                <a href="add_item.php" class="feature-box">☕ Add Item</a>
                <a href="items.php" class="feature-box">📦 View / Update Items</a>
                <a href="approve_item.php" class="feature-box">✅ Approve Added Items</a>
                <a href="users.php" class="feature-box">👤 Manage Users</a>
            </div>
        </div>
    </main>

</div>

</body>
</html>