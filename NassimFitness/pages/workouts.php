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
                <a href="dashboard.php" class="flex font-semibold items-center py-2 px-4 text-white hover:bg-[#f59e0b] hover:text-black  rounded-md">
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
                <a href="workouts.php" class="flex font-semibold items-center py-2 px-4  bg-[#f59e0b]  text-black rounded-md">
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

    <main class="w-full md:w-[calc(100%-256px)] md:ml-64 bg-gray-300 min-h-screen transition-all bg-no-repeat bg-cover bg-center" 
     >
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

// Fetch all workout plans where user_id matches the session's user_id
$query = "SELECT * FROM workout_plans WHERE user_id = :user_id";
$stmt = $conn->prepare($query);

// Bind the session's user_id to the prepared statement
$stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);

// Execute the query
$stmt->execute();

// Fetch all results as an associative array
$workouts = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="container mx-auto py-6">
    <a href="add_workout.php" class="bg-blue-500 text-white py-2 px-4 rounded">+ Add New Workout Plan</a>
    
    <table class="min-w-full mt-4 table-auto border-collapse border border-gray-300 shadow-lg rounded-lg">
        <thead class="bg-gray-100">
            <tr>
                <th class="border border-gray-300 px-6 py-3 text-left text-sm font-medium text-gray-700">Name</th>
                <th class="border border-gray-300 px-6 py-3 text-left text-sm font-medium text-gray-700">Description</th>
                <th class="border border-gray-300 px-6 py-3 text-left text-sm font-medium text-gray-700">Actions</th>
            </tr>
        </thead>
        <tbody id="workout_table_body">
            <?php foreach ($workouts as $workout): ?>
                <?php
                // Check if there are exercises linked to the current workout
                $exerciseQuery = "SELECT COUNT(*) FROM exercises WHERE workout_plan_id = :workout_id";
                $exerciseStmt = $conn->prepare($exerciseQuery);
                $exerciseStmt->bindParam(':workout_id', $workout['id'], PDO::PARAM_INT);
                $exerciseStmt->execute();
                $exerciseCount = $exerciseStmt->fetchColumn();
                ?>
                <tr class="odd:bg-white even:bg-gray-50 hover:bg-gray-100">
                    <td class="border border-gray-300 px-6 py-3 text-sm text-gray-800"><?= htmlspecialchars($workout['name']); ?></td>
                    <td class="border border-gray-300 px-6 py-3 text-sm text-gray-800"><?= htmlspecialchars($workout['description']); ?></td>
                    <td class="border border-gray-300 px-6 py-3 text-sm">
                        <?php if ($exerciseCount > 0): ?>
                            <a href="exercises.php?workout_id=<?= $workout['id']; ?>" class="text-blue-500 hover:text-blue-700 font-semibold">View Exercises</a>
                        <?php else: ?>
                            <span class="text-gray-500 italic">No exercises yet</span>
                            <a href="add_exercise.php?workout_id=<?= $workout['id']; ?>" class="ml-4 bg-green-500 text-white py-1 px-3 rounded hover:bg-green-600">Add Exercises</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
    // JavaScript to filter table rows
    document.getElementById('name_filter').addEventListener('input', function () {
        filterTable('name_filter', 0); // Filter Name column (0th index)
    });

    document.getElementById('description_filter').addEventListener('input', function () {
        filterTable('description_filter', 1); // Filter Description column (1st index)
    });

    function filterTable(inputId, columnIndex) {
        const filterValue = document.getElementById(inputId).value.toLowerCase();
        const rows = document.querySelectorAll('#workout_table_body tr');

        rows.forEach(row => {
            const cell = row.children[columnIndex];
            if (cell && cell.textContent.toLowerCase().includes(filterValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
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

