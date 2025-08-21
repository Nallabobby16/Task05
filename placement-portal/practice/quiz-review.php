<?php
session_start();
require_once("../db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: /myphpproject/placement-portal/auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch quiz history
$stmt = $conn->prepare("
    SELECT q.question, q.option_a, q.option_b, q.option_c, q.option_d, q.correct_option,
           q.explanation, h.selected_option, h.is_correct, h.answered_on
    FROM quiz_history h
    JOIN questions q ON h.question_id = q.id
    WHERE h.user_id = ?
    ORDER BY h.answered_on DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quiz Review</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="<?= (isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark') ? 'bg-dark text-white' : '' ?>">
<?php include("../includes/navbar.php"); ?>

<div class="container mt-3">
    <a href="/myphpproject/placement-portal/user/user-dashboard.php" class="btn btn-secondary">🔙 Back to Dashboard</a>
</div>

<div class="container mt-4">
    <h3>🧾 Quiz Review</h3>
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <h5><?= htmlspecialchars($row['question']) ?></h5>
                    <ul class="list-group">
                        <?php foreach (['A', 'B', 'C', 'D'] as $opt): ?>
                            <li class="list-group-item
                                <?= ($row['correct_option'] == $opt) ? 'list-group-item-success' : '' ?>
                                <?= ($row['selected_option'] == $opt && $row['selected_option'] != $row['correct_option']) ? 'list-group-item-danger' : '' ?>">
                                <?= $opt ?>. <?= htmlspecialchars($row['option_' . strtolower($opt)]) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="mt-2"><strong>Selected:</strong> <?= $row['selected_option'] ?> | 
                    <strong>Correct:</strong> <?= $row['correct_option'] ?> | 
                    <strong>Status:</strong> <?= $row['is_correct'] ? '✅ Correct' : '❌ Wrong' ?></p>
                    <p><strong>Explanation:</strong> <?= htmlspecialchars($row['explanation']) ?></p>
                    <small class="text-muted">Answered on: <?= $row['answered_on'] ?></small>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-warning">No quiz history found.</div>
    <?php endif; ?>
</div>
</body>
</html>
