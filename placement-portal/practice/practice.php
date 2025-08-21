<?php
session_start();
require_once("../db.php");

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: /myphpproject/placement-portal/auth/login.php");
    exit;
}

// Filters
$company = $_GET['company'] ?? '';
$difficulty = $_GET['difficulty'] ?? '';

// Prepare base query
$sql = "SELECT * FROM questions WHERE 1=1";
$params = [];
$types = "";

// Apply filters
if (!empty($company)) {
    $sql .= " AND company = ?";
    $types .= "s";
    $params[] = $company;
}
if (!empty($difficulty)) {
    $sql .= " AND difficulty = ?";
    $types .= "s";
    $params[] = $difficulty;
}
$sql .= " ORDER BY id DESC";

// Pagination
$limit = 5;
$page = isset($_GET['page']) ? max((int)$_GET['page'], 1) : 1;
$offset = ($page - 1) * $limit;
$sql .= " LIMIT ?, ?";
$types .= "ii";
$params[] = $offset;
$params[] = $limit;

// Prepare statement
$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $questions = $stmt->get_result();
}

// Get unique filter values
$companies = $conn->query("SELECT DISTINCT company FROM questions")->fetch_all(MYSQLI_ASSOC);
$difficulties = $conn->query("SELECT DISTINCT difficulty FROM questions")->fetch_all(MYSQLI_ASSOC);

// Get total count for pagination
$countResult = $conn->query("SELECT COUNT(*) AS total FROM questions")->fetch_assoc();
$totalPages = ceil($countResult['total'] / $limit);
?>

<!DOCTYPE html>
<html>
<head>
    <title>📚 Practice Questions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/myphpproject/placement-portal/assets/style.css">
</head>
<body class="<?= (isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark') ? 'bg-dark text-white' : '' ?>">

<?php include("../includes/navbar.php"); ?>

<div class="container mt-3">
    <a href="/myphpproject/placement-portal/user/user-dashboard.php" class="btn btn-secondary">🔙 Back to Dashboard</a>
</div>

<div class="container mt-4">
    <h3>📚 Practice Questions</h3>

    <!-- Filter Form -->
    <form method="GET" class="row g-3 mt-2 mb-4">
        <div class="col-md-4">
            <label for="company" class="form-label">Company</label>
            <select class="form-select" name="company" id="company">
                <option value="">All</option>
                <?php foreach ($companies as $c): ?>
                    <option value="<?= $c['company'] ?>" <?= ($company === $c['company']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['company']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-4">
            <label for="difficulty" class="form-label">Difficulty</label>
            <select class="form-select" name="difficulty" id="difficulty">
                <option value="">All</option>
                <?php foreach ($difficulties as $d): ?>
                    <option value="<?= $d['difficulty'] ?>" <?= ($difficulty === $d['difficulty']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($d['difficulty']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-4 align-self-end">
            <button type="submit" class="btn btn-primary">Apply Filters</button>
            <a href="practice.php" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <!-- Questions -->
    <?php if ($questions && $questions->num_rows > 0): ?>
        <?php while ($q = $questions->fetch_assoc()): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <h5><?= htmlspecialchars($q['question']) ?></h5>
                    <ul>
                        <li>A. <?= htmlspecialchars($q['option_a']) ?></li>
                        <li>B. <?= htmlspecialchars($q['option_b']) ?></li>
                        <li>C. <?= htmlspecialchars($q['option_c']) ?></li>
                        <li>D. <?= htmlspecialchars($q['option_d']) ?></li>
                    </ul>
                    <span class="badge bg-info"><?= htmlspecialchars($q['company']) ?></span>
                    <span class="badge bg-secondary"><?= htmlspecialchars($q['difficulty']) ?></span>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-warning">No questions found for selected filters.</div>
    <?php endif; ?>

    <!-- Pagination -->
    <nav>
        <ul class="pagination justify-content-center">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>&company=<?= urlencode($company) ?>&difficulty=<?= urlencode($difficulty) ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
</div>

</body>
</html>
