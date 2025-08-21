<?php
session_start();
require_once("../db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: /myphpproject/placement-portal/auth/login.php");
    exit;
}

$result = $conn->query("SELECT * FROM questions ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Questions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/myphpproject/placement-portal/assets/style.css">
</head>
<body class="<?= isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark' ? 'bg-dark text-white' : '' ?>">
<?php include("../includes/navbar.php"); ?>

<div class="container mt-3 d-flex justify-content-between">
    <a href="/myphpproject/placement-portal/admin/admin-dashboard.php" class="btn btn-secondary back-button">🔙 Back to Dashboard</a>
    <a href="/myphpproject/placement-portal/questions/create.php" class="btn btn-success">➕ Add Question</a>
</div>

<div class="container mt-4">
    <h3>📚 Manage Interview Questions</h3>

    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered table-striped mt-3">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Question</th>
                    <th>Company</th>
                    <th>Difficulty</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($q = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $q['id'] ?></td>
                        <td><?= htmlspecialchars($q['question']) ?></td>
                        <td><?= htmlspecialchars($q['company']) ?></td>
                        <td><?= htmlspecialchars($q['difficulty']) ?></td>
                        <td>
                            <a href="view.php?id=<?= $q['id'] ?>" class="btn btn-sm btn-info">View</a>
                            <a href="edit.php?id=<?= $q['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="delete.php?id=<?= $q['id'] ?>" onclick="return confirm('Delete this question?')" class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No questions found.</p>
    <?php endif; ?>
</div>
</body>
</html>
