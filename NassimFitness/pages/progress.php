<?php
// Ensure user is logged in
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include '../includes/db.php';

$user_id = $_SESSION['user_id'];  
$exercise_id = isset($_GET['exercise_id']) ? intval($_GET['exercise_id']) : 0;
$data = [];

if ($exercise_id > 0) {
 
    $sql = "
        SELECT set_number, DATE_FORMAT(date, '%Y-%m-%d') AS formatted_date, reps
        FROM workout_progress
        WHERE exercise_id = ? AND user_id = ?
        ORDER BY set_number, date;
    ";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$exercise_id, $user_id]);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($result as $row) {
        $set_number = $row['set_number'];
        $date = $row['formatted_date'];
        $reps = (int)$row['reps'];

        if (!isset($data[$set_number])) {
            $data[$set_number] = ['dates' => [], 'reps' => []];
        }

        $data[$set_number]['dates'][] = $date;
        $data[$set_number]['reps'][] = $reps;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Exercise Progress</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100">

    <div class="container mx-auto my-8 p-4 bg-white rounded-lg shadow-lg">
        <h1 class="text-2xl font-bold mb-6 text-center">Track Exercise Progress</h1>

        <form method="GET" class="mb-6">
            <label for="exercise_id" class="block text-lg font-semibold mb-2">Select an Exercise:</label>
            <select id="exercise_id" name="exercise_id" class="block w-full p-2 border border-gray-300 rounded-md">
                <option value="">-- Select an Exercise --</option>
                <?php
                
                $sql = "
                    SELECT DISTINCT e.id, e.name
                    FROM exercises e
                    INNER JOIN workout_progress wp ON e.id = wp.exercise_id
                    WHERE wp.user_id = ?
                ";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$user_id]);
                $exercises = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (count($exercises) > 0) {
                    foreach ($exercises as $exercise) {
                        $selected = ($exercise['id'] == $exercise_id) ? "selected" : "";
                        echo "<option value='{$exercise['id']}' {$selected}>{$exercise['name']}</option>";
                    }
                } else {
                    echo "<option value=''>No exercises found for this user</option>";
                }
                ?>
            </select>
            <button type="submit" class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">Track Progress</button>
        </form>

        <?php if ($exercise_id > 0 && !empty($data)): ?>
            <div>
                <h2 class="text-xl font-semibold mb-4">Progress Chart</h2>
                <canvas id="progressChart" width="400" height="200"></canvas>
            </div>

            <script>
                const data = <?php echo json_encode($data); ?>;

                const datasets = Object.keys(data).map(setNumber => ({
                    label: `Set ${setNumber}`,
                    data: data[setNumber]['reps'],
                    borderColor: `hsl(${Math.random() * 360}, 70%, 50%)`,
                    tension: 0.3,
                    fill: false,
                }));

                const labels = data[Object.keys(data)[0]]['dates'];

                new Chart(document.getElementById('progressChart'), {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: datasets,
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            title: {
                                display: true,
                                text: 'Exercise Progress Over Time',
                            },
                        },
                        scales: {
                            x: {
                                title: {
                                    display: true,
                                    text: 'Date',
                                },
                            },
                            y: {
                                title: {
                                    display: true,
                                    text: 'Reps',
                                },
                                beginAtZero: true,
                            },
                        },
                    },
                });
            </script>
        <?php elseif ($exercise_id > 0): ?>
            <p class="text-center text-red-500">No progress data found for the selected exercise.</p>
        <?php endif; ?>
    </div>

</body>
</html>
