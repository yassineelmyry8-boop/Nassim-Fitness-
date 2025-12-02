<?php
include '../includes/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

$queryWorkoutPlans = "SELECT * FROM workout_plans WHERE user_id = :user_id";
$stmtWorkoutPlans = $conn->prepare($queryWorkoutPlans);
$stmtWorkoutPlans->bindParam(':user_id', $userId);
$stmtWorkoutPlans->execute();
$workoutPlans = $stmtWorkoutPlans->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workout Progress</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.0.3/dist/tailwind.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    <!-- Header -->
    <header class="bg-blue-500 text-white p-4">
        <h1 class="text-2xl font-bold text-center">Track Your Workout Progress</h1>
    </header>

    <!-- Main Content -->
    <main class="flex-grow container mx-auto p-6">
        <!-- Workout Plan Selector -->
        <div class="bg-white shadow-md rounded p-6">
            <h2 class="text-xl font-semibold mb-4">Select Your Workout Plan</h2>
            <form method="GET" action="workout_progress.php" id="workout-form">
                <label for="workout_id" class="block text-sm font-medium text-gray-700 mb-2">Workout Plan</label>
                <select name="workout_id" id="workout_id" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-500">
                    <option value="">-- Select Workout --</option>
                    <?php foreach ($workoutPlans as $workout): ?>
                        <option value="<?= $workout['id']; ?>" <?= isset($_GET['workout_id']) && $_GET['workout_id'] == $workout['id'] ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($workout['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <!-- Exercise Container -->
        <div id="exercise-container" class="mt-6 bg-white shadow-md rounded p-6">
            <!-- Exercises will be loaded dynamically via AJAX -->
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white text-center p-4">
        <p class="text-sm">&copy; <?= date('Y'); ?> Workout Progress Tracker. All rights reserved.</p>
    </footer>

    <script>
        $(document).ready(function() {
            // Load exercises based on workout selection
            $('#workout_id').change(function() {
                var workoutId = $(this).val();

                if (workoutId) {
                    $.ajax({
                        url: '../api/workout_progress.php',
                        type: 'GET',
                        data: { action: 'fetch_exercises', workout_id: workoutId },
                        success: function(response) {
                            $('#exercise-container').html(response);
                        },
                        error: function(xhr, status, error) {
                            console.error('AJAX error: ' + status + error);
                        }
                    });
                } else {
                    $('#exercise-container').empty();
                }
            });

            // Handle checkbox changes to load sets and reps
            $(document).on('change', '.exercise-checkbox', function() {
                var exerciseId = $(this).data('exercise-id');
                var isChecked = $(this).prop('checked');

                if (isChecked) {
                    $.ajax({
                        url: '../api/workout_progress.php',
                        type: 'GET',
                        data: { action: 'fetch_sets_reps', exercise_id: exerciseId },
                        success: function(response) {
                            $('#sets-reps-' + exerciseId).html(response);
                        },
                        error: function(xhr, status, error) {
                            console.error('AJAX error: ' + status + error);
                        }
                    });
                } else {
                    $('#sets-reps-' + exerciseId).empty();
                }
            });

            // Handle progress form submission
            $(document).on('submit', '#progressForm', function(e) {
                e.preventDefault();

                let exerciseId = $('input[name="exercise_id"]').val();
                let setsData = {};

                // Collect sets' reps data
                $('.reps-input').each(function() {
                    let setId = $(this).data('set-id');
                    let reps = $(this).val();
                    setsData[setId] = { reps: reps };
                });

                // Send AJAX request to save progress
                $.ajax({
                    url: '../api/workout_progress.php?action=track_progress',
                    type: 'POST',
                    data: {
                        exercise_id: exerciseId,
                        sets: setsData
                    },
                    success: function(response) {
                        alert('Progress saved successfully!');
                    },
                    error: function(xhr, status, error) {
                        alert('Error saving progress: ' + error);
                    }
                });
            });
        });
    </script>
</body>
</html>
