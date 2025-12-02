<?php
include '../includes/db.php';

// Check if exercise ID is provided
if (!isset($_GET['exercise_id'])) {
    header("Location: workouts.php");
    exit;
}

$exerciseId = $_GET['exercise_id'];

// Fetch the exercise details to get the workout plan ID
$query = "SELECT workout_plan_id FROM exercises WHERE id = :id";
$stmt = $conn->prepare($query);
$stmt->bindParam(':id', $exerciseId);
$stmt->execute();
$exercise = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$exercise) {
    echo "Exercise not found.";
    exit;
}

$workoutPlanId = $exercise['workout_plan_id'];

try {
    // Delete the exercise
    $deleteQuery = "DELETE FROM exercises WHERE id = :id";
    $deleteStmt = $conn->prepare($deleteQuery);
    $deleteStmt->bindParam(':id', $exerciseId);
    $deleteStmt->execute();

    // Redirect back to exercises page
    header("Location: exercises.php?workout_plan_id=" . $workoutPlanId);
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
