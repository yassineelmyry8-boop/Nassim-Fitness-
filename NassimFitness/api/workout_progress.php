<?php
require_once '../includes/db.php';  // Include db.php
 

 

session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "User not logged in"]);
    exit;
}

$userId = $_SESSION['user_id']; // Get logged-in user ID

// Handle different actions (fetch exercises, track progress)
$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'fetch_exercises':
        fetchExercises($userId);
        break;

    case 'fetch_sets_reps':
        fetchSetsReps($userId);
        break;

    case 'track_progress':
        trackProgress($userId);
        break;

    default:
        echo json_encode(["error" => "Invalid action"]);
        break;
}

// Function to fetch exercises based on the selected workout plan
function fetchExercises($userId) {
    if (isset($_GET['workout_id'])) {
        $workoutId = $_GET['workout_id'];

        // Fetch exercises related to the selected workout plan
        $queryExercises = "SELECT * FROM exercises WHERE workout_plan_id = :workout_plan_id";
        $stmtExercises = $GLOBALS['conn']->prepare($queryExercises);
        $stmtExercises->bindParam(':workout_plan_id', $workoutId);
        $stmtExercises->execute();
        $exercises = $stmtExercises->fetchAll(PDO::FETCH_ASSOC);

        if ($exercises) {
            echo '<h2 class="text-2xl font-bold mb-4">Exercises for Selected Workout Plan</h2>';
            foreach ($exercises as $exercise) {
                echo '<div class="mb-4">';
                echo '<label class="inline-flex items-center">';
                echo '<input type="checkbox" class="exercise-checkbox" data-exercise-id="' . $exercise['id'] . '">';
                echo '<span class="ml-2">' . htmlspecialchars($exercise['name']) . '</span>';
                echo '</label>';
                echo '<div id="sets-reps-' . $exercise['id'] . '" class="ml-4"></div>';
                echo '</div>';
            }
        } else {
            echo '<p>No exercises found for this workout plan.</p>';
        }
    } else {
        echo '<p>No workout plan selected.</p>';
    }
}

// Function to fetch sets and reps for a specific exercise
function fetchSetsReps($userId) {
    if (isset($_GET['exercise_id'])) {
        $exerciseId = $_GET['exercise_id'];

        // Query the `exercise_sets` table to get the sets and reps for the selected exercise
        $querySetsReps = "SELECT id, set_number, reps FROM exercise_sets WHERE exercise_id = :exercise_id";
        $stmtSetsReps = $GLOBALS['conn']->prepare($querySetsReps);
        $stmtSetsReps->bindParam(':exercise_id', $exerciseId);
        $stmtSetsReps->execute();
        $setsReps = $stmtSetsReps->fetchAll(PDO::FETCH_ASSOC);

        if ($setsReps) {
            echo '<form id="progressForm">';
            echo '<input type="hidden" name="exercise_id" value="' . $exerciseId . '">';  // Add hidden exercise_id field
            echo '<ul>';
            foreach ($setsReps as $setRep) {
                echo '<li>';
                echo 'Set ' . htmlspecialchars($setRep['set_number']) . ': ';
                echo '<input type="number" name="sets[' . $setRep['id'] . '][reps]" value="' . htmlspecialchars($setRep['reps']) . '" class="reps-input" data-set-id="' . $setRep['id'] . '">';
                echo '</li>';
            }
            echo '</ul>';
            echo '<button type="submit" class="save-progress-btn">Save Progress</button>';
            echo '</form>';
        } else {
            echo '<p>No sets and reps available for this exercise.</p>';
        }
        
    } else {
        echo '<p>Invalid exercise selected.</p>';
    }
}
function trackProgress($userId) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['exercise_id']) && isset($_POST['sets'])) {
        $exerciseId = $_POST['exercise_id'];
        $sets = $_POST['sets'];
        $userId = $_SESSION['user_id']; // Assuming you're getting the user ID from the session
        
        if ($exerciseId && !empty($sets)) {
            try {
                // Loop through the sets array to insert progress for each set
                foreach ($sets as $setId => $setData) {
                    $reps = isset($setData['reps']) ? $setData['reps'] : null;
                    $caloriesBurned = isset($setData['calories_burned']) ? $setData['calories_burned'] : null;
                    $date = date('Y-m-d'); // Set the date value

                    // Fetch the set_number from the exercise_sets table based on the setId
                    $querySetNumber = "SELECT set_number FROM exercise_sets WHERE id = :setId AND exercise_id = :exerciseId";
                    $stmtSetNumber = $GLOBALS['conn']->prepare($querySetNumber);
                    $stmtSetNumber->bindParam(':setId', $setId);
                    $stmtSetNumber->bindParam(':exerciseId', $exerciseId);
                    $stmtSetNumber->execute();
                    $setNumberData = $stmtSetNumber->fetch(PDO::FETCH_ASSOC);
                    
                    if ($setNumberData) {
                        $setNumber = $setNumberData['set_number'];  // Get the set_number from the exercise_sets table
                    } else {
                        // If no set_number found, set a default value (this could be an error scenario)
                        $setNumber = 0; // Or handle as needed
                    }

                    // Construct the query to insert progress
                    $queryProgress = "INSERT INTO workout_progress (user_id, exercise_id, set_number, reps, calories_burned, date) 
                                      VALUES ('$userId', '$exerciseId', '$setNumber', '$reps', '$caloriesBurned', '$date')";
                
                    // Execute the query via global $conn
                    $GLOBALS['conn']->query($queryProgress);
                }
                
                echo json_encode(["success" => "Progress saved successfully!"]);
            } catch (PDOException $e) {
                echo json_encode(["error" => "Error saving progress: " . $e->getMessage()]);
            }
        } else {
            echo json_encode(["error" => "Invalid data"]);
        }
    }
}


?>
