<?php
require_once "../config/db.php";
require_once "../security/auth.php";
require_role('superadmin');

$totalAdmins = $pdo->query("SELECT COUNT(*) AS total FROM users WHERE role='admin'")->fetch()['total'];
$activeAdmins = $pdo->query("SELECT COUNT(*) AS total FROM users WHERE role='admin' AND status='active'")->fetch()['total'];
$archivedAdmins = $pdo->query("SELECT COUNT(*) AS total FROM users WHERE role='admin' AND status='archived'")->fetch()['total'];
$totalUsers = $pdo->query("SELECT COUNT(*) AS total FROM users WHERE role='regular'")->fetch()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Super Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="dash-body">

<div class="dash-layout">

    <aside class="dash-sidebar">
        <img src="../resources/logo.png" class="dash-logo">
        <h2>Super Admin</h2>

        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="manage_admin.php">Manage Admin</a>
        <a href="reset_password.php">Reset Admin Password</a>
        <a href="../admin/dashboard.php">View Admin Dashboard</a>
        <a href="../user/dashboard.php">View User Dashboard</a>
        <a href="../auth/logout.php" class="logout-link">Logout</a>
    </aside>

    <main class="dash-main">
        <div class="dash-header">
            <div>
                <h1>Welcome, <?php echo clean($_SESSION['full_name']); ?></h1>
                <p>Manage admin accounts and monitor system users.</p>
            </div>
            <span class="role-badge">Super Admin</span>
        </div>

        <div class="dash-cards">
            <div class="dash-card">
                <h3>Total Admins</h3>
                <p><?php echo $totalAdmins; ?></p>
                <small>All admin accounts</small>
            </div>

            <div class="dash-card">
                <h3>Active Admins</h3>
                <p><?php echo $activeAdmins; ?></p>
                <small>Currently active admins</small>
            </div>

            <div class="dash-card">
                <h3>Archived Admins</h3>
                <p><?php echo $archivedAdmins; ?></p>
                <small>Removed admin accounts</small>
            </div>

            <div class="dash-card">
                <h3>Total Users</h3>
                <p><?php echo $totalUsers; ?></p>
                <small>Regular users registered</small>
            </div>
        </div>

        <div class="dash-section">
            <h2>Super Admin Features</h2>

            <div class="feature-grid">
                <a href="manage_admin.php" class="feature-box">👑 Add Admin</a>
                <a href="manage_admin.php" class="feature-box">🗂 Archive Admin</a>
                <a href="reset_password.php" class="feature-box">🔐 Reset Admin Password</a>
            </div>
        </div>
    </main>

</div>

</body>
</html>