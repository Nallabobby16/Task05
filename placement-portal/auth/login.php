<?php
session_start();
require_once("../db.php");

// Redirect logged-in users
if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['role'];
    header("Location: /myphpproject/placement-portal/" . ($role === 'admin' ? 'admin/admin-dashboard.php' : 'user/user-dashboard.php'));
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check user by email
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $user = $res->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            // ✅ Set all required session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['name'];   // Used in dashboards
            $_SESSION['role'] = $user['role'];

            // Redirect based on role
            $dashboard = ($user['role'] === 'admin') ? 'admin/admin-dashboard.php' : 'user/user-dashboard.php';
            header("Location: /myphpproject/placement-portal/$dashboard");
            exit;
        }
    }

    $error = "Invalid credentials.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Placement Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/myphpproject/placement-portal/assets/style.css">
</head>
<body class="<?= isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark' ? 'bg-dark text-white' : '' ?>">

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card p-4 shadow" style="width: 100%; max-width: 400px;">
        <h3 class="text-center mb-3">🔐 Login</h3>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-primary w-100" type="submit">Login</button>
        </form>

        <div class="mt-3 text-center">
            <a href="register.php">Don't have an account? Register</a>
        </div>
    </div>
</div>

</body>
</html>
