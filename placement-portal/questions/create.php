<?php
session_start();
require_once("../db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: /myphpproject/placement-portal/auth/login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $question = trim($_POST['question']);
    $option_a = trim($_POST['option_a']);
    $option_b = trim($_POST['option_b']);
    $option_c = trim($_POST['option_c']);
    $option_d = trim($_POST['option_d']);
    $correct_option = $_POST['correct_option'];
    $explanation = trim($_POST['explanation']);
    $company = trim($_POST['company']);
    $difficulty = $_POST['difficulty'];

    $stmt = $conn->prepare("INSERT INTO questions (question, option_a, option_b, option_c, option_d, correct_option, explanation, company, difficulty) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssss", $question, $option_a, $option_b, $option_c, $option_d, $correct_option, $explanation, $company, $difficulty);

    if ($stmt->execute()) {
        header("Location: dashboard.php?msg=added");
        exit;
    } else {
        $error = "Failed to add question.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Interview Question</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/myphpproject/placement-portal/assets/style.css">
</head>
<body class="<?= (isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark') ? 'bg-dark text-white' : '' ?>">

<?php include("../includes/navbar.php"); ?>

<div class="container">
    <div class="form-box">
        <h3 class="mb-4">➕ Add New Interview Question</h3>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label>Question</label>
                <textarea name="question" class="form-control" required></textarea>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Option A</label>
                    <input type="text" name="option_a" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Option B</label>
                    <input type="text" name="option_b" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Option C</label>
                    <input type="text" name="option_c" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Option D</label>
                    <input type="text" name="option_d" class="form-control" required>
                </div>
            </div>
            <div class="mb-3">
                <label>Correct Option</label>
                <select name="correct_option" class="form-select" required>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Explanation / Solution</label>
                <textarea name="explanation" class="form-control" required></textarea>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Company</label>
                    <input type="text" name="company" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Difficulty</label>
                    <select name="difficulty" class="form-select" required>
                        <option value="Easy">Easy</option>
                        <option value="Medium">Medium</option>
                        <option value="Hard">Hard</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
            <a href="dashboard.php" class="btn btn-secondary">🔙 Back to Dashboard</a>
        </form>
    </div>
</div>

</body>
</html>
