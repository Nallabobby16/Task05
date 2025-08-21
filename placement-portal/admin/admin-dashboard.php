<?php
session_start();
require_once("../db.php");

// ✅ Admin access check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: /myphpproject/placement-portal/auth/login.php");
    exit;
}

// ✅ Count registered users (excluding admins)
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM users WHERE role = 'user'");
$stmt->execute();
$totalUsers = $stmt->get_result()->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>📊 Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/myphpproject/placement-portal/assets/style.css">
</head>
<body class="<?= (isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark') ? 'bg-dark text-white' : '' ?>">

<?php include("../includes/navbar.php"); ?>

<div class="container mt-4">
    <h3 class="mb-4">
        📊 Welcome, <?= isset($_SESSION['name']) ? ucfirst(htmlspecialchars($_SESSION['name'])) : 'Admin' ?>!
    </h3>

    <div class="row g-3 mb-4 dashboard-actions">
        <!-- Total Registered Users -->
        <div class="col-md-4">
            <div class="card border-primary shadow">
                <div class="card-body">
                    <h5 class="card-title">👥 Registered Users</h5>
                    <p class="card-text display-6"><?= $totalUsers ?></p>
                </div>
            </div>
        </div>

        <!-- Manage Interview Questions -->
        <div class="col-md-4">
            <div class="card border-success shadow">
                <div class="card-body">
                    <h5 class="card-title">📝 Manage Interview Questions</h5>
                    <a href="/myphpproject/placement-portal/questions/dashboard.php" class="btn btn-success mt-2">Go</a>
                </div>
            </div>
        </div>

        <!-- Manage Users -->
        <div class="col-md-4">
            <div class="card border-info shadow">
                <div class="card-body">
                    <h5 class="card-title">📋 Registered Users</h5>
                    <a href="/myphpproject/placement-portal/admin/manage-users.php" class="btn btn-info mt-2">View</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
