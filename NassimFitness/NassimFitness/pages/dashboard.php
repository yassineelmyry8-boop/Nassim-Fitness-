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
    
    <head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
     
    <!-- Other head elements -->
    <script src="../assets/js/progressInsert.js"></script> <!-- Include the global JS file -->
 

</head>


    <title>dashboard</title>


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
                <a href="dashboard.php" class="flex font-semibold items-center py-2 px-4  bg-[#f59e0b] text-black rounded-md">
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
                <a href="nutrition.php" class="flex font-semibold items-center py-2 px-4 text-white hover:bg-[#f59e0b] hover:text-black rounded-md">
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

    <main class="w-full md:w-[calc(100%-256px)] md:ml-64 bg-[#c2410c] min-h-screen transition-all main">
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

      <!-- Content -->

      <?php 
include '../includes/db.php';
$user_id = $_SESSION['user_id']; 
$queryTasks = "SELECT 
SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed,
SUM(CASE WHEN status != 'completed' THEN 1 ELSE 0 END) AS notCompleted
FROM tasks
WHERE user_id = :user_id"; // Filter by user_id
$stmtTasks = $conn->prepare($queryTasks);
$stmtTasks->bindParam(':user_id', $user_id, PDO::PARAM_INT); // Bind user_id parameter
$stmtTasks->execute();
$tasksData = $stmtTasks->fetch(PDO::FETCH_ASSOC);

// Query for the number of workouts, filtered by user_id
$queryWorkouts = "SELECT COUNT(*) AS totalWorkouts FROM workout_plans WHERE user_id = :user_id";
$stmtWorkouts = $conn->prepare($queryWorkouts);
$stmtWorkouts->bindParam(':user_id', $user_id, PDO::PARAM_INT); // Bind user_id parameter
$stmtWorkouts->execute();
$workoutsData = $stmtWorkouts->fetch(PDO::FETCH_ASSOC);

// Query for the number of exercises, filtered by user_id
$queryExercises = "SELECT COUNT(*) AS totalExercises FROM exercises WHERE user_id = :user_id";
$stmtExercises = $conn->prepare($queryExercises);
$stmtExercises->bindParam(':user_id', $user_id, PDO::PARAM_INT); // Bind user_id parameter
$stmtExercises->execute();
$exercisesData = $stmtExercises->fetch(PDO::FETCH_ASSOC);

// Query for the number of meals, filtered by user_id
$queryMeals = "SELECT COUNT(*) AS totalMeals FROM meals WHERE user_id = :user_id";
$stmtMeals = $conn->prepare($queryMeals);
$stmtMeals->bindParam(':user_id', $user_id, PDO::PARAM_INT); // Bind user_id parameter
$stmtMeals->execute();
$mealsData = $stmtMeals->fetch(PDO::FETCH_ASSOC);
?>
     <div class="p-6">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
        <!-- Tasks -->
        <div class="bg-white rounded-md border border-gray-100 p-6 shadow-md shadow-black/5">
            <div class="flex justify-between mb-6">
                <div>
                    <div class="flex items-center mb-1">
                        <div class="text-2xl font-semibold">Tasks</div>
                    </div>
                    <div class="text-sm font-medium text-gray-400"><?= $tasksData['completed'] ?> Completed | <?= $tasksData['notCompleted'] ?> Not Completed</div>
                </div>
            </div>
            <a href="tasks.php" class="text-[#f84525] font-medium text-sm hover:text-red-800">View</a>
        </div>

        <!-- Workouts -->
        <div class="bg-white rounded-md border border-gray-100 p-6 shadow-md shadow-black/5">
            <div class="flex justify-between mb-6">
                <div>
                    <div class="flex items-center mb-1">
                        <div class="text-2xl font-semibold">Workouts</div>
                    </div>
                    <div class="text-sm font-medium text-gray-400"><?= $workoutsData['totalWorkouts'] ?></div>
                </div>
            </div>
            <a href="workouts.php" class="text-[#f84525] font-medium text-sm hover:text-red-800">View</a>
        </div>

        <!-- Exercises -->
     

        <!-- Meals -->
        <div class="bg-white rounded-md border border-gray-100 p-6 shadow-md shadow-black/5">
            <div class="flex justify-between mb-6">
                <div>
                    <div class="flex items-center mb-1">
                        <div class="text-2xl font-semibold">Meals</div>
                    </div>
                    <div class="text-sm font-medium text-gray-400"><?= $mealsData['totalMeals'] ?></div>
                </div>
            </div>
            <a href="nutrition.php" class="text-[#f84525] font-medium text-sm hover:text-red-800">View</a>
        </div>
    </div>
</div>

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

