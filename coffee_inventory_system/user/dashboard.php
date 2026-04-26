<?php
require_once "../config/db.php";
require_once "../security/auth.php";
require_role('regular');

$approvedItems = $pdo->query("SELECT COUNT(*) AS total FROM items WHERE approval_status='approved' AND item_status='active'")->fetch()['total'];
$myRequests = $pdo->prepare("SELECT COUNT(*) AS total FROM items WHERE added_by=?");
$myRequests->execute([$_SESSION['user_id']]);
$myRequests = $myRequests->fetch()['total'];

$pendingRequests = $pdo->prepare("SELECT COUNT(*) AS total FROM items WHERE added_by=? AND approval_status='pending'");
$pendingRequests->execute([$_SESSION['user_id']]);
$pendingRequests = $pendingRequests->fetch()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="dash-body">

<div class="dash-layout">

    <aside class="dash-sidebar">
        <img src="../resources/logo.png" class="dash-logo">
        <h2>User Panel</h2>

        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="search.php">View / Search Items</a>
        <a href="add_item.php">Add Item Request</a>
        <a href="../auth/logout.php" class="logout-link">Logout</a>
    </aside>

    <main class="dash-main">
        <div class="dash-header">
            <div>
                <h1>Hello, <?php echo clean($_SESSION['full_name']); ?></h1>
                <p>View approved coffee items and request new inventory items.</p>
            </div>
            <span class="role-badge">User</span>
        </div>

        <div class="dash-cards">
            <div class="dash-card">
                <h3>Available Items</h3>
                <p><?php echo $approvedItems; ?></p>
                <small>Approved active inventory</small>
            </div>

            <div class="dash-card">
                <h3>My Requests</h3>
                <p><?php echo $myRequests; ?></p>
                <small>Your submitted items</small>
            </div>

            <div class="dash-card">
                <h3>Pending Requests</h3>
                <p><?php echo $pendingRequests; ?></p>
                <small>Waiting for admin approval</small>
            </div>
        </div>

        <div class="dash-section">
            <h2>User Features</h2>

            <div class="feature-grid">
                <a href="search.php" class="feature-box">🔍 Search Item</a>
                <a href="search.php" class="feature-box">📦 View Items</a>
                <a href="add_item.php" class="feature-box">➕ Add Item Request</a>
            </div>
        </div>
    </main>

</div>

</body>
</html>