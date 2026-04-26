<?php
require_once "../config/db.php";
require_once "../security/csrf.php";
require_once "../security/auth.php";

$message = "";
$role = $_GET['role'] ?? 'regular';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $message = "Invalid security token.";
    } else {
        $username = clean($_POST['username']);
        $password = $_POST['password'];
        $role = clean($_POST['role']);

        $stmt = $pdo->prepare("SELECT * FROM users WHERE username=? AND role=? AND status='active'");
        $stmt->execute([$username, $role]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            if ($role === 'superadmin') {
                header("Location: ../superadmin/dashboard.php");
            } elseif ($role === 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../user/dashboard.php");
            }
            exit();
        } else {
            $message = "Invalid login for this account type.";
        }
    }
}

$token = generate_csrf_token();

function labelRole($role) {
    if ($role === "superadmin") return "Super Admin";
    if ($role === "admin") return "Admin";
    return "User";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="auth-page">

<div class="auth-layout">

    <div class="auth-banner">
        <img src="../resources/logo.png" class="auth-logo">
        <h1><?php echo labelRole($role); ?> Login</h1>
        <p>Welcome back to Coffee Inventory System.</p>
    </div>

    <div class="auth-form-card">
        <a href="../index.php" class="back-link">← Back</a>

        <?php if ($message): ?>
            <div class="alert"><?php echo clean($message); ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $token; ?>">
            <input type="hidden" name="role" value="<?php echo clean($role); ?>">

            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button class="coffee-btn">Login</button>
        </form>

        <p class="switch-text">
            No account?
            <a href="register.php?role=<?php echo clean($role); ?>">Create account</a>
        </p>
    </div>

</div>

</body>
</html>