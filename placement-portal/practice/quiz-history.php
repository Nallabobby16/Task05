<?php
session_start();
require_once("../db.php");

// ✅ Ensure only logged-in users can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: /myphpproject/placement-portal/auth/login.php");
    exit;
}

// ✅ Fetch user quiz history
$query = "SELECT score, attempted_on FROM quiz_attempts WHERE user_id = ? ORDER BY attempted_on ASC";
$stmt = $conn->prepare($query);

// ✅ Check for SQL errors
if (!$stmt) {
    die("SQL Error: " . $conn->error);
}

$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

$scores = [];
$dates = [];

while ($row = $result->fetch_assoc()) {
    $scores[] = $row['score'];
    $dates[] = date('d M', strtotime($row['attempted_on']));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>📊 Quiz History</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/myphpproject/placement-portal/assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        #scoreChart {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
        }

        body.bg-dark #scoreChart {
            background-color: #2c2c2c;
        }
    </style>
</head>
<body class="<?= (isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark') ? 'bg-dark text-white' : '' ?>">

<?php include("../includes/navbar.php"); ?>

<div class="container mt-4">
    <a href="/myphpproject/placement-portal/user/user-dashboard.php" class="btn btn-secondary mb-3">🔙 Back to Dashboard</a>

    <h3>📈 Your Quiz Performance Over Time</h3>

    <?php if (count($scores) > 0): ?>
        <canvas id="scoreChart" height="100"></canvas>
        <script>
            const ctx = document.getElementById('scoreChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar', // You can also try 'line'
                data: {
                    labels: <?= json_encode($dates) ?>,
                    datasets: [{
                        label: 'Score',
                        data: <?= json_encode($scores) ?>,
                        backgroundColor: 'rgba(54, 162, 235, 0.7)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 2,
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            labels: {
                                color: document.body.classList.contains('bg-dark') ? '#fff' : '#000'
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            ticks: {
                                color: document.body.classList.contains('bg-dark') ? '#fff' : '#000'
                            }
                        },
                        x: {
                            ticks: {
                                color: document.body.classList.contains('bg-dark') ? '#fff' : '#000'
                            }
                        }
                    }
                }
            });
        </script>
    <?php else: ?>
        <div class="alert alert-warning mt-3">You haven't attempted any quizzes yet.</div>
    <?php endif; ?>
</div>

</body>
</html>
