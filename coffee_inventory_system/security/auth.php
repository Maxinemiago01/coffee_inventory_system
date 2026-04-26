<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* Prevent XSS */
function clean($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/* Check if user is logged in */
function require_login() {
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
        header("Location: ../index.php");
        exit();
    }
}

/*
Role access:
- regular can only access user pages
- admin can access admin + user pages
- superadmin can access superadmin + admin + user pages
*/
function require_role($requiredRole) {
    require_login();

    $currentRole = $_SESSION['role'];

    $permissions = [
        'regular' => ['regular'],
        'admin' => ['regular', 'admin'],
        'superadmin' => ['regular', 'admin', 'superadmin']
    ];

    if (!isset($permissions[$currentRole]) || !in_array($requiredRole, $permissions[$currentRole])) {
        header("Location: ../index.php");
        exit();
    }
}

/* Redirect after login */
function redirect_by_role($role) {
    if ($role === 'superadmin') {
        header("Location: ../superadmin/dashboard.php");
    } elseif ($role === 'admin') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../user/dashboard.php");
    }
    exit();
}
?>