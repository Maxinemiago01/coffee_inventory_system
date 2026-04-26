<!DOCTYPE html>
<html>
<head>
    <title>Coffee Inventory System</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="home-body">

<div class="home-wrapper">

    <div class="home-left">
        <img src="resources/logo.png" class="home-logo" alt="Logo">
        <h1>Coffee Inventory System</h1>
        <p>Manage coffee stocks, supplies, users, and item approvals in one secure system.</p>
    </div>

    <div class="home-right">
        <h2>Choose Account Type</h2>

        <a href="auth/login.php?role=regular" class="role-card">
            <span>👤</span>
            <div>
                <h3>User</h3>
                <p>View, search, and request items</p>
            </div>
        </a>

        <a href="auth/login.php?role=admin" class="role-card">
            <span>🛠</span>
            <div>
                <h3>Admin</h3>
                <p>Manage items, users, and approvals</p>
            </div>
        </a>

        <a href="auth/login.php?role=superadmin" class="role-card">
            <span>👑</span>
            <div>
                <h3>Super Admin</h3>
                <p>Manage admin accounts</p>
            </div>
        </a>
    </div>

</div>

</body>
</html>