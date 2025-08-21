<?php
session_start();
require_once("../db.php");

// 🔐 Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: /myphpproject/placement-portal/auth/login.php");
    exit;
}

// ✅ Track already shown questions
if (!isset($_SESSION['quiz_shown'])) {
    $_SESSION['quiz_shown'] = [];
}

$answered = false;
$selected = '';
$correct = '';
$explanation = '';
$question = null;

// 🌐 Filters
$company = $_GET['company'] ?? '';
$difficulty = $_GET['difficulty'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['question_id'], $_POST['answer'])) {
    // ✅ Handle answer submission
    $qid = (int) $_POST['question_id'];
    $selected = $_POST['answer'];

    $stmt = $conn->prepare("SELECT * FROM questions WHERE id = ?");
    $stmt->bind_param("i", $qid);
    $stmt->execute();
    $question = $stmt->get_result()->fetch_assoc();

    $correct = $question['correct_option'];
    $explanation = $question['explanation'];
    $answered = true;

    // ✅ Save attempt
    $stmt = $conn->prepare("INSERT INTO quiz_history (user_id, question_id, selected_option, is_correct, answered_on)
                            VALUES (?, ?, ?, ?, NOW())");
    $isCorrect = ($selected === $correct) ? 1 : 0;
    $stmt->bind_param("iisi", $_SESSION['user_id'], $qid, $selected, $isCorrect);
    $stmt->execute();
} else {
    // 🆕 Load new question, excluding shown ones
    $sql = "SELECT * FROM questions WHERE 1=1";
    $params = [];
    $types = '';

    if (!empty($company)) {
        $sql .= " AND company = ?";
        $params[] = $company;
        $types .= 's';
    }
    if (!empty($difficulty)) {
        $sql .= " AND difficulty = ?";
        $params[] = $difficulty;
        $types .= 's';
    }

    if (!empty($_SESSION['quiz_shown'])) {
        $placeholders = implode(',', array_fill(0, count($_SESSION['quiz_shown']), '?'));
        $sql .= " AND id NOT IN ($placeholders)";
        $params = array_merge($params, $_SESSION['quiz_shown']);
        $types .= str_repeat('i', count($_SESSION['quiz_shown']));
    }

    $sql .= " ORDER BY RAND() LIMIT 1";
    $stmt = $conn->prepare($sql);

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $question = $result->fetch_assoc();

    if ($question) {
        $_SESSION['quiz_shown'][] = $question['id'];
    } else {
        $_SESSION['quiz_shown'] = []; // reset
        header("Location: quiz.php?msg=completed");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>🧠 Quiz</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/myphpproject/placement-portal/assets/style.css">
    <style>
        .correct-answer { background-color: #d4edda; }
        .incorrect-answer { background-color: #f8d7da; }
    </style>
</head>
<body class="<?= (isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark') ? 'bg-dark text-white' : '' ?>">

<?php include("../includes/navbar.php"); ?>

<div class="container mt-3">
    <a href="/myphpproject/placement-portal/user/user-dashboard.php" class="btn btn-secondary">🔙 Back to Dashboard</a>
</div>

<div class="container mt-4">
    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'completed'): ?>
        <div class="alert alert-info text-center">🎉 You've completed all questions. Starting over.</div>
    <?php endif; ?>

    <h3>🧠 Quiz Mode</h3>

    <!-- Filters -->
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-4">
            <label>Company</label>
            <select name="company" class="form-select">
                <option value="">All</option>
                <?php
                $res = $conn->query("SELECT DISTINCT company FROM questions");
                while ($row = $res->fetch_assoc()) {
                    $sel = ($company === $row['company']) ? 'selected' : '';
                    echo "<option value='{$row['company']}' $sel>{$row['company']}</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-4">
            <label>Difficulty</label>
            <select name="difficulty" class="form-select">
                <option value="">All</option>
                <?php
                $res = $conn->query("SELECT DISTINCT difficulty FROM questions");
                while ($row = $res->fetch_assoc()) {
                    $sel = ($difficulty === $row['difficulty']) ? 'selected' : '';
                    echo "<option value='{$row['difficulty']}' $sel>{$row['difficulty']}</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-4 align-self-end">
            <button type="submit" class="btn btn-primary">Apply</button>
            <a href="quiz.php" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <?php if ($question): ?>
        <form method="POST">
            <input type="hidden" name="question_id" value="<?= $question['id'] ?>">
            <div class="card">
                <div class="card-body">
                    <h5><?= htmlspecialchars($question['question']) ?></h5>

                    <?php foreach (['A', 'B', 'C', 'D'] as $opt): ?>
                        <?php
                            $text = $question["option_" . strtolower($opt)];
                            $isCorrect = $answered && $opt === $correct;
                            $isWrong = $answered && $opt === $selected && $selected !== $correct;
                            $class = $isCorrect ? 'correct-answer' : ($isWrong ? 'incorrect-answer' : '');
                        ?>
                        <div class="form-check <?= $class ?>">
                            <input class="form-check-input" type="radio" name="answer" value="<?= $opt ?>"
                                   id="opt<?= $opt ?>" <?= $answered ? 'disabled' : '' ?>
                                   <?= ($selected === $opt) ? 'checked' : '' ?> required>
                            <label class="form-check-label" for="opt<?= $opt ?>">
                                <?= $opt ?>. <?= htmlspecialchars($text) ?>
                            </label>
                        </div>
                    <?php endforeach; ?>

                    <?php if (!$answered): ?>
                        <button type="submit" class="btn btn-success mt-3">✅ Submit Answer</button>
                    <?php endif; ?>
                </div>
            </div>
        </form>

        <?php if ($answered): ?>
            <div class="mt-3">
                <?php if ($selected === $correct): ?>
                    <div class="alert alert-success">✅ Correct!</div>
                <?php else: ?>
                    <div class="alert alert-danger">❌ Incorrect! Correct Answer: <?= $correct ?></div>
                <?php endif; ?>
                <div class="alert alert-info"><strong>Explanation:</strong> <?= htmlspecialchars($explanation) ?></div>
                <form method="GET" class="mt-3">
                    <input type="hidden" name="company" value="<?= htmlspecialchars($company) ?>">
                    <input type="hidden" name="difficulty" value="<?= htmlspecialchars($difficulty) ?>">
                    <button type="submit" class="btn btn-primary">➡️ Next Question</button>
                </form>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="alert alert-warning">⚠️ No questions found.</div>
    <?php endif; ?>
</div>

</body>
</html>
