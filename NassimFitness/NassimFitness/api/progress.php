<?php
include '../includes/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$action = $_GET['action'] ?? '';

if ($action === 'fetch_exercises') {
    $userId = $_SESSION['user_id'];
    $query = "SELECT id, name FROM exercises WHERE user_id = :user_id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':user_id', $userId);
    $stmt->execute();
    $exercises = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($exercises);
}

if ($action === 'fetch_progress') {
    $exerciseId = $_GET['exercise_id'];
    $query = "SELECT set_number, reps, date FROM workout_progress WHERE exercise_id = :exercise_id ORDER BY date ASC";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':exercise_id', $exerciseId);
    $stmt->execute();
    $progress = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($progress);
}
