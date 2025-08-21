<?php
session_start();
require_once("../db.php");
if (!isset($_SESSION['user_id'])) {
    header("Location: /myphpproject/placement-portal/auth/login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("Invalid request.");
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM questions WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$question = $result->fetch_assoc();

if (!$question) {
    die("Question not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Question</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
       <link rel="stylesheet" href="/myphpproject/placement-portal/assets/style.css">
</head>
<body>
<?php include("../includes/navbar.php"); ?>

<div class="container mt-3">
    <a href="<?php 
        echo ($_SESSION['role'] === 'admin') 
            ? '/myphpproject/placement-portal/admin/admin-dashboard.php' 
            : '/myphpproject/placement-portal/user/user-dashboard.php';
    ?>" class="btn btn-secondary mb-3">🔙 Back to Dashboard</a>
</div>

<div class="container">
    <h4><?= htmlspecialchars($question['question']) ?></h4>
    <p><strong>Company:</strong> <?= htmlspecialchars($question['company']) ?></p>
    <p><strong>Difficulty:</strong> <?= htmlspecialchars($question['difficulty']) ?></p>
    <p><strong>Option A:</strong> <?= htmlspecialchars($question['option_a']) ?></p>
    <p><strong>Option B:</strong> <?= htmlspecialchars($question['option_b']) ?></p>
    <p><strong>Option C:</strong> <?= htmlspecialchars($question['option_c']) ?></p>
    <p><strong>Option D:</strong> <?= htmlspecialchars($question['option_d']) ?></p>
    <p><strong>Correct Option:</strong> <?= htmlspecialchars($question['correct_option']) ?></p>
    <p><strong>Explanation:</strong> <?= nl2br(htmlspecialchars($question['explanation'])) ?></p>
</div>
</body>
</html>
