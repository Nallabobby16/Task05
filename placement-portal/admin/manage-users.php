<?php
session_start();
require_once("../db.php");

// ✅ Admin check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: /myphpproject/placement-portal/auth/login.php");
    exit;
}

// ✅ Fetch only regular users
$stmt = $conn->prepare("SELECT id, name, email, created_at FROM users WHERE role = 'user' ORDER BY created_at DESC");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>👥 Registered Users</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/myphpproject/placement-portal/assets/style.css">
</head>
<body class="<?= (isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark') ? 'bg-dark text-white' : '' ?>">

<?php include("../includes/navbar.php"); ?>

<div class="container mt-4">
    <a href="/myphpproject/placement-portal/admin/admin-dashboard.php" class="btn btn-secondary mb-3">🔙 Back to Dashboard</a>

    <h3>👥 Registered Users (Non-Admin)</h3>

    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered <?= (isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark') ? 'table-dark' : 'table-striped' ?>">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Registered On</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= date('d M Y, h:i A', strtotime($row['created_at'])) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning">No registered users found.</div>
    <?php endif; ?>
</div>

</body>
</html>
