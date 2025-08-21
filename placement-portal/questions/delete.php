<?php
session_start();
require_once("../db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: /myphpproject/placement-portal/auth/login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid request.");
}

$id = intval($_GET['id']);

// 1. Delete from quiz_history first
$stmt1 = $conn->prepare("DELETE FROM quiz_history WHERE question_id = ?");
$stmt1->bind_param("i", $id);
$stmt1->execute();

// 2. Then delete from questions
$stmt2 = $conn->prepare("DELETE FROM questions WHERE id = ?");
$stmt2->bind_param("i", $id);

if ($stmt2->execute()) {
    header("Location: dashboard.php?msg=deleted");
    exit;
} else {
    die("Error deleting question: " . $stmt2->error);
}
?>
