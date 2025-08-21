<?php
session_start();

// ✅ Ensure user is logged in and is a regular user
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: /myphpproject/placement-portal/auth/login.php");
    exit;
}

// ✅ Fallback in case username is not set (prevents warning)
$username = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'User';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/myphpproject/placement-portal/assets/style.css" rel="stylesheet">
</head>
<body class="<?= (isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark') ? 'bg-dark text-white' : '' ?>">

<?php include("../includes/navbar.php"); ?>

<div class="container mt-5">
    <h3 class="mb-4 text-center">🎓 Welcome, <?= $username ?>!</h3>

    <!-- Row 1: Practice & Quiz -->
    <div class="row justify-content-center g-4">
        <!-- Practice -->
        <div class="col-md-4">
            <div class="card text-white bg-success h-100">
                <div class="card-body d-flex flex-column justify-content-between">
                    <h5 class="card-title">📝 Practice Questions</h5>
                    <p class="card-text">Browse and filter interview questions by company or difficulty.</p>
                    <a href="/myphpproject/placement-portal/practice/practice.php" class="btn btn-light mt-3">Go to Practice</a>
                </div>
            </div>
        </div>

        <!-- Quiz -->
        <div class="col-md-4">
            <div class="card text-white bg-primary h-100">
                <div class="card-body d-flex flex-column justify-content-between">
                    <h5 class="card-title">🧠 Take Quiz</h5>
                    <p class="card-text">Attempt random interview questions and test your preparation.</p>
                    <a href="/myphpproject/placement-portal/practice/quiz.php" class="btn btn-light mt-3">Start Quiz</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 2: Review -->
    <div class="row justify-content-center mt-4">
        <div class="col-md-4">
            <div class="card bg-warning text-dark h-100">
                <div class="card-body d-flex flex-column justify-content-between">
                    <h5 class="card-title">📊 Quiz Review</h5>
                    <p class="card-text">See your past quiz performance and explanations.</p>
                    <a href="/myphpproject/placement-portal/practice/quiz-review.php" class="btn btn-dark mt-3">Review Quiz</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
