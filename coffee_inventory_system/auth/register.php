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
        $full_name = clean($_POST['full_name']);
        $username = clean($_POST['username']);
        $email = clean($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role = clean($_POST['role']);

        try {
            $stmt = $pdo->prepare("
                INSERT INTO users(full_name, username, email, password, role, status)
                VALUES (?, ?, ?, ?, ?, 'active')
            ");
            $stmt->execute([$full_name, $username, $email, $password, $role]);

            header("Location: login.php?role=$role");
            exit();
        } catch (PDOException $e) {
            $message = "Username or email already exists.";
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
    <title>Register</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="auth-page">

<div class="auth-layout reverse">

    <div class="auth-banner">
        <img src="../resources/logo.png" class="auth-logo">
        <h1><?php echo labelRole($role); ?> Sign Up</h1>
        <p>Create your Coffee Inventory account.</p>
    </div>

    <div class="auth-form-card">
        <a href="../index.php" class="back-link">← Back</a>

        <?php if ($message): ?>
            <div class="alert"><?php echo clean($message); ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $token; ?>">
            <input type="hidden" name="role" value="<?php echo clean($role); ?>">

            <label>Full Name</label>
            <input type="text" name="full_name" required>

            <label>Username</label>
            <input type="text" name="username" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button class="coffee-btn">Create Account</button>
        </form>

        <p class="switch-text">
            Already have an account?
            <a href="login.php?role=<?php echo clean($role); ?>">Login here</a>
        </p>
    </div>

</div>

</body>
</html>