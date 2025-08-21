<?php
if (!isset($_SESSION)) session_start();
?>

<nav class="navbar navbar-expand-lg <?= (isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark') ? 'navbar-dark bg-dark' : 'navbar-light bg-light' ?>">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">📚 Placement Portal</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <span class="nav-link">
                            👤 <?= htmlspecialchars($_SESSION['username']) ?> (<?= $_SESSION['role'] ?>)
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-danger" href="/myphpproject/placement-portal/auth/logout.php">🚪 Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/myphpproject/placement-portal/auth/login.php">Login</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
