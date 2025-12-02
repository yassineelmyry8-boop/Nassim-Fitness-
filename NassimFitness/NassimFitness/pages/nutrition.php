<?php
session_start(); // Initialize the session
if (!isset($_SESSION['user_id'])) {
    // Redirect to index.html if the user is not logged in
    header("Location: ../index.html");
    exit(); // Ensure no further code is executed after the redirect
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/svg+xml" href="{{asset('images/ofppt.png')}}" />
    <head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

</head>


    <title>Nutrition Guide</title>


</head>
<body class="text-gray-800 font-inter">
    <!--sidenav -->
    <div class="fixed left-0 top-0 w-64 h-full bg-black p-4 z-50 sidebar-menu transition-transform">
        <a href="" class="flex items-center pb-4 border-b border-b-gray-800">
            <h2 class="font-bold text-[#ea580c] text-2xl">Nassim<span class="bg-[#ea580c] text-white px-2 rounded-md">Fitness</span></h2>
        </a>
      <ul class="mt-4">
   
        <ul class="space-y-1">
            <!-- Dashboard -->
            <li class="mb-1 group">
                <a href="dashboard.php"  class="flex font-semibold items-center py-2 px-4 text-white hover:bg-[#f59e0b] hover:text-black rounded-md">
                    <i class="ri-home-2-line mr-3 text-lg"></i>
                    <span class="text-sm">Dashboard</span>
                </a>
            </li>
            <!-- Workout Plans -->
            <li class="mb-1">
                <a href="tasks.php" class="flex font-semibold items-center py-2 px-4 text-white hover:bg-[#f59e0b] hover:text-black rounded-md">
                    <i class="fas fa-tasks mr-3 text-lg"></i>
                    <span class="text-sm"> Task Management</span>
                </a>
            </li>
            <!-- Nutrition Guides -->
            <li class="mb-1">
                <a href="workouts.php" class="flex font-semibold items-center py-2 px-4 text-white hover:bg-[#f59e0b] hover:text-black rounded-md">
                <i class="fas fa-dumbbell mr-3 text-lg"></i>
                    <span class="text-sm">Workout Plan</span>
                </a>
            </li>
            <!-- Progress Tracking -->
            <li class="mb-1">
                <a href="nutrition.php" class="flex font-semibold items-center py-2 px-4  bg-[#f59e0b]  text-black rounded-md">
                    <i class="fas fa-apple-alt mr-3 text-lg"></i> 
                    <span class="text-sm">Nutrition Guide</span>
                </a>
            </li>
            <!-- Community -->
            <li class="mb-1 relative">
                    <!-- Progress Tracking Link -->
                    <a href="progress.php" class="flex font-semibold items-center py-2 px-4 text-white hover:bg-[#f59e0b] hover:text-black rounded-md" id="progressLink">
                        <i class="fas fa-chart-line mr-3 text-lg"></i>
                        <span class="text-sm">Progress Tracking</span>
                    </a>
                    <!-- Dropdown Menu -->
                    <ul class="absolute left-0 mt-2 bg-white shadow-lg rounded-md w-full hidden" id="progressDropdown">
                        <li>
                            <a href="workout_progress.php" class="block px-4 py-2 text-sm text-black hover:bg-[#f59e0b] hover:text-black rounded-md">
                            Workout Achievement
                            </a>
                        </li>
                        <li>
                            <a href="progress.php" class="block px-4 py-2 text-sm text-black hover:bg-[#f59e0b] hover:text-black rounded-md">
                                View Progress
                            </a>
                        </li>
                    </ul>
            </li>

                <!-- JavaScript for Toggle -->
                <script>
                    // Get the Progress Tracking link and dropdown menu
                    const progressLink = document.getElementById('progressLink');
                    const progressDropdown = document.getElementById('progressDropdown');

                    // Toggle the dropdown visibility on click
                    progressLink.addEventListener('click', function(event) {
                        event.preventDefault(); // Prevent default action of the link
                        progressDropdown.classList.toggle('hidden');
                    });

                    // Close the dropdown if clicking outside
                    document.addEventListener('click', function(event) {
                        if (!progressLink.contains(event.target) && !progressDropdown.contains(event.target)) {
                            progressDropdown.classList.add('hidden');
                        }
                    });
                </script>
            <!-- Settings -->
            <li class="mb-1">
                <a href="settings.php" class="flex font-semibold items-center py-2 px-4 text-white hover:bg-[#f59e0b] hover:text-black rounded-md">
                    <i class="fas fa-cog mr-3 text-lg"></i>
                    <span class="text-sm">Settings</span>
                </a>
            </li>
        </ul>

     </ul>

    </div>
    <div class="fixed top-0 left-0 w-full h-full bg-black/50 z-40 md:hidden sidebar-overlay"></div>
    <!-- end sidenav -->

    <main class="w-full md:w-[calc(100%-256px)] md:ml-64 bg-gray min-h-screen transition-all main">
        <!-- navbar -->
        <div class="py-2 px-6 bg-black flex items-center shadow-md shadow-black/5 sticky top-0 left-0 z-30">
            <button type="button" class="text-lg text-white font-semibold sidebar-toggle">
                <i class="ri-menu-line"></i>
            </button>

            <ul class="ml-auto flex items-center">
                <li class="dropdown ml-3">
                    <button type="button" class="dropdown-toggle flex items-center">
                        <div class="flex-shrink-0 w-10 h-10 relative">
                            <div class="p-1 bg-white rounded-full focus:outline-none focus:ring">
                            <img class="w-8 h-8 rounded-full" src="../assets/img/logo.png" alt=""/>
                                <div class="top-0 left-7 absolute w-3 h-3 bg-lime-400 border-2 border-white rounded-full animate-ping"></div>
                                <div class="top-0 left-7 absolute w-3 h-3 bg-lime-500 border-2 border-white rounded-full"></div>
                            </div>
                        </div>
                        <div class="p-2 md:block text-left">
                            <h2 class="text-sm font-semibold text-[#c2410c]"><?php echo $_SESSION['user_name']; ?></h2>
                        </div>
                    </button>
                    <ul class="dropdown-menu shadow-md shadow-black/5 z-30 hidden py-1.5 rounded-md bg-white border border-gray-100 w-full max-w-[140px]">
                <!-- Lien vers la page de profil -->
                <li>
                    <a 
                        href="profile.php" 
                        role="menuitem" 
                        class="flex items-center text-[13px] py-1.5 px-4 text-gray-600 hover:text-[#f84525] hover:bg-gray-50 cursor-pointer">
                        Profile
                    </a>
                </li>
                <!-- Bouton de déconnexion -->
                <li>
                    <form id="logoutForm" method="POST" style="display: none;">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <input type="hidden" name="action" value="logout">
                    </form>

                    <a 
                        id="logoutButton"
                        role="menuitem" 
                        class="flex items-center text-[13px] py-1.5 px-4 text-gray-600 hover:text-[#f84525] hover:bg-gray-50 cursor-pointer"
                        onclick="logout()">
                        Log Out
                    </a>
                </li>
            </ul>
                </li>
            </ul>
        </div>
        <!-- end navbar -->
        <script>
   
   //logout

   function logout() {
       fetch('http://localhost/NassimFitness/api/auth.php', {
           method: 'POST',
           headers: {
               'Content-Type': 'application/json'
           },
           body: JSON.stringify({
               action: 'logout'
           })
       })
       .then(response => response.json())
       .then(data => {
           if (data.message) {
                               
               // Redirect to index.html after successful logout
               window.location.href = '../index.html'; // Change this to the correct path of your index page
           } else if (data.error) {
              alert(data.error);
           }
       })
       .catch(error => {
           alert('Une erreur est survenue. Veuillez réessayer.');
       });
}


</script>








      <!-- Content -->
      <?php
include '../includes/db.php';
$user_id = $_SESSION['user_id'];

// Get the current date or fallback to today
$selected_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Get meals for the selected date along with food details and their respective grams
$query = "
    SELECT m.meal_name, m.meal_date, f.name AS food_name, mf.grams, 
           (f.calories_per_100g * mf.grams / 100) AS calories, 
           (f.carbs_per_100g * mf.grams / 100) AS carbs,
           (f.protein_per_100g * mf.grams / 100) AS protein, 
           (f.fat_per_100g * mf.grams / 100) AS fat
    FROM meals m
    LEFT JOIN meal_foods mf ON m.id = mf.meal_id
    LEFT JOIN foods f ON mf.food_id = f.id
    WHERE m.meal_date = :selected_date AND m.user_id = :user_id
";
$stmt = $conn->prepare($query);
$stmt->bindParam(':selected_date', $selected_date);
$stmt->bindParam(':user_id', $user_id); // Bind the session user_id
$stmt->execute();
$meals = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate total calories for the selected day
$total_calories_query = "
    SELECT SUM(f.calories_per_100g * mf.grams / 100) AS total_calories
    FROM meals m
    LEFT JOIN meal_foods mf ON m.id = mf.meal_id
    LEFT JOIN foods f ON mf.food_id = f.id
    WHERE m.meal_date = :selected_date AND m.user_id = :user_id
";
$stmt = $conn->prepare($total_calories_query);
$stmt->bindParam(':selected_date', $selected_date);
$stmt->bindParam(':user_id', $user_id); // Bind the session user_id
$stmt->execute();
$total_calories = $stmt->fetch(PDO::FETCH_ASSOC)['total_calories'];

// Calculate previous and next date
$prev_date = date('Y-m-d', strtotime($selected_date . ' -1 day'));
$next_date = date('Y-m-d', strtotime($selected_date . ' +1 day'));
?>

<div class="container mx-auto py-6">
 

    <!-- Navigation Links for Previous and Next Day -->
    <div class="text-center bg-white p-6 rounded-lg shadow-md border border-gray-200">
    <div class="flex items-center justify-center">
        <!-- Previous Day Link with icon -->
        <a href="nutrition.php?date=<?= $prev_date ?>" class="text-blue-600 font-semibold hover:text-blue-800 transition mr-4">
            <i class="fa fa-fast-backward"></i> <!-- Backward icon -->
        </a>

        <!-- Calendar Navigation -->
        <div id="calendar" class="relative inline-block mr-4">
            <!-- Calendar Icon (click to show calendar) -->
            <i id="calendar-icon" class="fa fa-calendar text-blue-600 font-semibold cursor-pointer hover:text-blue-800 transition"
               onclick="openCalendar()"></i>
            
            <!-- Hidden input field (used by flatpickr) -->
            <input 
                type="text" 
                id="calendar-date" 
                value="<?= $selected_date ?>" 
                class="hidden p-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 
                    bg-gray-50 text-gray-700 hover:bg-white w-full max-w-xs mt-2"
            />
        </div>

        <!-- Next Day Link with icon -->
        <a href="nutrition.php?date=<?= $next_date ?>" class="text-blue-600 font-semibold hover:text-blue-800 transition">
            <i class="fa fa-fast-forward"></i> <!-- Forward icon -->
        </a>
    </div>
 

<script>
    // Initialize flatpickr for the input field
    function openCalendar() {
        flatpickr("#calendar-date", {
            onChange: function(selectedDates, dateStr, instance) {
                // When a date is selected, redirect with the selected date
                window.location.href = 'nutrition.php?date=' + dateStr;
            },
            dateFormat: "Y-m-d", // Format the date as needed
            // Disable the input field after calendar is opened
            disableMobile: true
        }).open(); // Open the calendar on icon click
    }
</script>

 

    <a href="insert_meal.php?meal_date=<?= $selected_date ?>" class="inline-block bg-blue-500 text-white font-semibold py-2 px-4 rounded hover:bg-blue-600 transition mb-6">
        + Add New Meal
    </a>
    <!-- Daily Total Calories -->
    <div class="mb-6">
        <p class="text-lg font-medium">
            <strong>Total Calories for <?= $selected_date ?>:</strong> 
            <span class="text-blue-700"><?= round($total_calories, 2) ?> kcal</span>
        </p>
    </div>

    <!-- List of Meals -->
    <div id="meal-list">
        <?php if (count($meals) > 0): ?>
            <?php
            // Group meals by meal name
            $grouped_meals = [];
            foreach ($meals as $meal) {
                $grouped_meals[$meal['meal_name']][] = $meal;
            }
            ?>

            <?php foreach ($grouped_meals as $meal_name => $foods): ?>
                <div class="meal mb-8 p-4 border rounded-lg bg-gray-50">
                    <h2 class="text-2xl font-semibold text-gray-800 mb-4">
                        <?= htmlspecialchars($meal_name) ?>
                    </h2>
                    <table class="min-w-full mt-2 table-auto border-collapse border border-gray-300 rounded-lg shadow">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border border-gray-300 px-6 py-3 text-left text-sm font-medium text-gray-700">Food</th>
                                <th class="border border-gray-300 px-6 py-3 text-left text-sm font-medium text-gray-700">Grams</th>
                                <th class="border border-gray-300 px-6 py-3 text-left text-sm font-medium text-gray-700">Calories (per 100g)</th>
                                <th class="border border-gray-300 px-6 py-3 text-left text-sm font-medium text-gray-700">Carbs (per 100g)</th>
                                <th class="border border-gray-300 px-6 py-3 text-left text-sm font-medium text-gray-700">Protein (per 100g)</th>
                                <th class="border border-gray-300 px-6 py-3 text-left text-sm font-medium text-gray-700">Fat (per 100g)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($foods as $food): ?>
                                <tr class="odd:bg-white even:bg-gray-50 hover:bg-gray-100">
                                    <td class="border border-gray-300 px-6 py-3 text-sm text-gray-800"><?= htmlspecialchars($food['food_name']) ?></td>
                                    <td class="border border-gray-300 px-6 py-3 text-sm text-gray-800"><?= htmlspecialchars($food['grams']) ?> g</td>
                                    <td class="border border-gray-300 px-6 py-3 text-sm text-gray-800"><?= round($food['calories'], 2) ?> kcal</td>
                                    <td class="border border-gray-300 px-6 py-3 text-sm text-gray-800"><?= round($food['carbs'], 2) ?> g</td>
                                    <td class="border border-gray-300 px-6 py-3 text-sm text-gray-800"><?= round($food['protein'], 2) ?> g</td>
                                    <td class="border border-gray-300 px-6 py-3 text-sm text-gray-800"><?= round($food['fat'], 2) ?> g</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                    <div style="width: 30%; margin: 0 auto;">
                    <canvas id="chart-<?= htmlspecialchars($meal_name) ?>" width="400" height="400"></canvas>
                </div>
                </div>
            <?php endforeach; ?>
        
        <?php endif; ?>
    </div>


    <?php

$chart_data_by_meal = [];


if (!empty($grouped_meals)): // Check if $grouped_meals is not empty
    foreach ($grouped_meals as $meal_name => $foods) {
        // Initialize totals for each meal
        $total_calories = 0;
        $total_carbs = 0;
        $total_protein = 0;
        $total_fat = 0;

        // Check if there are foods for this meal
        if (!empty($foods)) {
            // Calculate totals for the current meal
            foreach ($foods as $food) {
                $total_calories += $food['calories'];
                $total_carbs += $food['carbs'];
                $total_protein += $food['protein'];
                $total_fat += $food['fat'];
            }

            // Calculate percentages if total_calories > 0
            if ($total_calories > 0) {
                $percent_carbs = ($total_carbs * 4 / $total_calories) * 100; // Carbs: 4 kcal per gram
                $percent_protein = ($total_protein * 4 / $total_calories) * 100; // Protein: 4 kcal per gram
                $percent_fat = ($total_fat * 9 / $total_calories) * 100; // Fat: 9 kcal per gram
            } else {
                $percent_carbs = 0;
                $percent_protein = 0;
                $percent_fat = 0;
            }

            // Store chart data for this meal
            $chart_data_by_meal[$meal_name] = [
                'Carbs' => $percent_carbs,
                'Protein' => $percent_protein,
                'Fat' => $percent_fat
            ];
        }
    }
else:
    echo "<p>No meals found.</p>"; // Optional message if $grouped_meals is empty
endif;

?>


<script type="text/javascript">
    var chartDataByMeal = <?= json_encode($chart_data_by_meal); ?>;
</script>



 


<script>
    
document.addEventListener("DOMContentLoaded", function () {
    Object.keys(chartDataByMeal).forEach(function (mealName) {
        var ctx = document.getElementById('chart-' + mealName).getContext('2d');
        var mealData = chartDataByMeal[mealName];

        new Chart(ctx, {
            type: 'pie', // Pie chart
            data: {
                labels: ['Carbs', 'Protein', 'Fat'],
                datasets: [{
                    data: [mealData.Carbs, mealData.Protein, mealData.Fat],
                    backgroundColor: ['#FFCE56','#FF6384', '#36A2EB' ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function (tooltipItem) {
                                return tooltipItem.label + ': ' + tooltipItem.raw.toFixed(2) + '%';
                            }
                        }
                    }
                }
            }
        });
    });
});

</script>








    
</div>


      <!-- End Content -->











    </main>

    <script src="https://unpkg.com/@popperjs/core@2"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // start: Sidebar
        const sidebarToggle = document.querySelector('.sidebar-toggle')
        const sidebarOverlay = document.querySelector('.sidebar-overlay')
        const sidebarMenu = document.querySelector('.sidebar-menu')
        const main = document.querySelector('.main')
        sidebarToggle.addEventListener('click', function (e) {
            e.preventDefault()
            main.classList.toggle('active')
            sidebarOverlay.classList.toggle('hidden')
            sidebarMenu.classList.toggle('-translate-x-full')
        })
        sidebarOverlay.addEventListener('click', function (e) {
            e.preventDefault()
            main.classList.add('active')
            sidebarOverlay.classList.add('hidden')
            sidebarMenu.classList.add('-translate-x-full')
        })
        document.querySelectorAll('.sidebar-dropdown-toggle').forEach(function (item) {
            item.addEventListener('click', function (e) {
                e.preventDefault()
                const parent = item.closest('.group')
                if (parent.classList.contains('selected')) {
                    parent.classList.remove('selected')
                } else {
                    document.querySelectorAll('.sidebar-dropdown-toggle').forEach(function (i) {
                        i.closest('.group').classList.remove('selected')
                    })
                    parent.classList.add('selected')
                }
            })
        })
        // end: Sidebar



        // start: Popper
        const popperInstance = {}
        document.querySelectorAll('.dropdown').forEach(function (item, index) {
            const popperId = 'popper-' + index
            const toggle = item.querySelector('.dropdown-toggle')
            const menu = item.querySelector('.dropdown-menu')
            menu.dataset.popperId = popperId
            popperInstance[popperId] = Popper.createPopper(toggle, menu, {
                modifiers: [
                    {
                        name: 'offset',
                        options: {
                            offset: [0, 8],
                        },
                    },
                    {
                        name: 'preventOverflow',
                        options: {
                            padding: 24,
                        },
                    },
                ],
                placement: 'bottom-end'
            });
        })
        document.addEventListener('click', function (e) {
            const toggle = e.target.closest('.dropdown-toggle')
            const menu = e.target.closest('.dropdown-menu')
            if (toggle) {
                const menuEl = toggle.closest('.dropdown').querySelector('.dropdown-menu')
                const popperId = menuEl.dataset.popperId
                if (menuEl.classList.contains('hidden')) {
                    hideDropdown()
                    menuEl.classList.remove('hidden')
                    showPopper(popperId)
                } else {
                    menuEl.classList.add('hidden')
                    hidePopper(popperId)
                }
            } else if (!menu) {
                hideDropdown()
            }
        })

        function hideDropdown() {
            document.querySelectorAll('.dropdown-menu').forEach(function (item) {
                item.classList.add('hidden')
            })
        }
        function showPopper(popperId) {
            popperInstance[popperId].setOptions(function (options) {
                return {
                    ...options,
                    modifiers: [
                        ...options.modifiers,
                        { name: 'eventListeners', enabled: true },
                    ],
                }
            });
            popperInstance[popperId].update();
        }
        function hidePopper(popperId) {
            popperInstance[popperId].setOptions(function (options) {
                return {
                    ...options,
                    modifiers: [
                        ...options.modifiers,
                        { name: 'eventListeners', enabled: false },
                    ],
                }
            });
        }
        // end: Popper

        


    </script>

