<?php
session_start();
require_once("../db.php");
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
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

if (isset($_POST['update'])) {
    $question_text = $_POST['question'];
    $company = $_POST['company'];
    $difficulty = $_POST['difficulty'];
    $option_a = $_POST['option_a'];
    $option_b = $_POST['option_b'];
    $option_c = $_POST['option_c'];
    $option_d = $_POST['option_d'];
    $correct_option = $_POST['correct_option'];
    $explanation = $_POST['explanation'];

    $update = $conn->prepare("UPDATE questions SET question=?, company=?, difficulty=?, option_a=?, option_b=?, option_c=?, option_d=?, correct_option=?, explanation=? WHERE id=?");
    $update->bind_param("sssssssssi", $question_text, $company, $difficulty, $option_a, $option_b, $option_c, $option_d, $correct_option, $explanation, $id);
    $update->execute();

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Question</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
       <link rel="stylesheet" href="/myphpproject/placement-portal/assets/style.css">
</head>
<body>
<?php include("../includes/navbar.php"); ?>

<div class="container mt-3">
    <a href="/myphpproject/placement-portal/admin/admin-dashboard.php" class="btn btn-secondary mb-3">🔙 Back to Dashboard</a>
</div>

<div class="container">
    <h3>Edit Question</h3>
    <form method="post">
        <div class="mb-3">
            <label>Question</label>
            <textarea name="question" class="form-control" required><?= htmlspecialchars($question['question']) ?></textarea>
        </div>
        <div class="mb-3">
            <label>Company</label>
            <input type="text" name="company" class="form-control" value="<?= htmlspecialchars($question['company']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Difficulty</label>
            <select name="difficulty" class="form-select" required>
                <option value="Easy" <?= $question['difficulty'] === 'Easy' ? 'selected' : '' ?>>Easy</option>
                <option value="Medium" <?= $question['difficulty'] === 'Medium' ? 'selected' : '' ?>>Medium</option>
                <option value="Hard" <?= $question['difficulty'] === 'Hard' ? 'selected' : '' ?>>Hard</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Option A</label>
            <input type="text" name="option_a" class="form-control" value="<?= htmlspecialchars($question['option_a']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Option B</label>
            <input type="text" name="option_b" class="form-control" value="<?= htmlspecialchars($question['option_b']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Option C</label>
            <input type="text" name="option_c" class="form-control" value="<?= htmlspecialchars($question['option_c']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Option D</label>
            <input type="text" name="option_d" class="form-control" value="<?= htmlspecialchars($question['option_d']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Correct Option</label>
            <select name="correct_option" class="form-select" required>
                <option value="A" <?= $question['correct_option'] === 'A' ? 'selected' : '' ?>>A</option>
                <option value="B" <?= $question['correct_option'] === 'B' ? 'selected' : '' ?>>B</option>
                <option value="C" <?= $question['correct_option'] === 'C' ? 'selected' : '' ?>>C</option>
                <option value="D" <?= $question['correct_option'] === 'D' ? 'selected' : '' ?>>D</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Explanation</label>
            <textarea name="explanation" class="form-control"><?= htmlspecialchars($question['explanation']) ?></textarea>
        </div>
        <button type="submit" name="update" class="btn btn-primary">Update</button>
    </form>
</div>
</body>
</html>
