<?php
session_start(); // Initialize the session
ob_start();
 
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
// Include the database connection file
include '../includes/db.php';

// Get the date from the URL if available, otherwise use the current date
$meal_date = isset($_GET['meal_date']) ? $_GET['meal_date'] : date('Y-m-d'); // Use the current date if no meal_date is provided

// Check if the form has been submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the meal name, selected food items, and grams from the POST data
    $meal_name = $_POST['meal_name'];
    $food_ids = $_POST['food_id'];  // Array of selected food IDs
    $grams = $_POST['grams'];  
    $user_id=$_SESSION['user_id'];
         // Array of grams for each food

    try {
        // Start the transaction to ensure all inserts are done atomically
        $conn->beginTransaction();

        // Insert into the 'meals' table
        $stmt = $conn->prepare("INSERT INTO meals (meal_name, meal_date, user_id) VALUES (:meal_name, :meal_date ,$user_id)");
        $stmt->bindParam(':meal_name', $meal_name);
        $stmt->bindParam(':meal_date', $meal_date);
        $stmt->execute();

        // Get the last inserted meal ID
        $meal_id = $conn->lastInsertId();

        // Prepare the SQL insert statement for the 'meal_foods' table
        $stmt = $conn->prepare("INSERT INTO meal_foods (meal_id, food_id, grams, calories, carbs, protein, fat) 
                                VALUES (:meal_id, :food_id, :grams, :calories, :carbs, :protein, :fat)");

        // Loop through each food item and insert into the 'meal_foods' table
        foreach ($food_ids as $index => $food_id) {
            // Get the food's nutritional information
            $food_stmt = $conn->prepare("SELECT calories_per_100g, carbs_per_100g, protein_per_100g, fat_per_100g FROM foods WHERE id = :food_id");
            $food_stmt->bindParam(':food_id', $food_id);
            $food_stmt->execute();
            $food = $food_stmt->fetch(PDO::FETCH_ASSOC);

            // Calculate the nutritional values based on the grams
            $calories = ($food['calories_per_100g'] * $grams[$index]) / 100;
            $carbs = ($food['carbs_per_100g'] * $grams[$index]) / 100;
            $protein = ($food['protein_per_100g'] * $grams[$index]) / 100;
            $fat = ($food['fat_per_100g'] * $grams[$index]) / 100;

            // Bind parameters and insert the row into the meal_foods table
            $stmt->bindParam(':meal_id', $meal_id);
            $stmt->bindParam(':food_id', $food_id);
            $stmt->bindParam(':grams', $grams[$index]);
            $stmt->bindParam(':calories', $calories);
            $stmt->bindParam(':carbs', $carbs);
            $stmt->bindParam(':protein', $protein);
            $stmt->bindParam(':fat', $fat);
            $stmt->execute();
        }

        // Commit the transaction
        $conn->commit();

        // Success message
        echo "<p>Meal added successfully for " . $meal_date . "!</p>";

        // Redirect to the nutrition page for the current day
        header("Location: nutrition.php?meal_date=" . $meal_date);
        exit();  // Always call exit after a header redirect to stop further code execution
    } catch (PDOException $e) {
        // Rollback the transaction in case of an error
        $conn->rollBack();
        // If there's an error, show it
        echo "<p>Error: " . $e->getMessage() . "</p>";
    }
}
?>

<!-- HTML form for adding meals -->
<div class="max-w-lg mx-auto bg-white p-8 rounded-lg shadow-lg">
    <h1 class="text-3xl font-semibold text-center text-gray-800 mb-6">Add a Meal</h1>
    
    <!-- Show the date automatically if it's from the URL -->
    <p class="text-lg font-medium text-gray-700 mb-4">
        <strong>Meal Date:</strong> <?php echo $meal_date; ?>
    </p>
    
    <form action="insert_meal.php<?php echo "?meal_date=" . $meal_date; ?>" method="POST">
        <!-- Meal Date will be pre-filled, hidden from the user -->
        <input type="hidden" name="meal_date" value="<?php echo $meal_date; ?>">

        <!-- Meal Name -->
        <div class="mb-4">
            <label for="meal_name" class="block text-gray-700 font-medium">Meal Name:</label>
            <input type="text" id="meal_name" name="meal_name" required class="w-full mt-1 p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Food Items Search -->
        <div class="mb-4">
             <label class="block text-gray-700 font-medium">Food Items:</label>
            <input type="text" id="food_search" class="w-full mt-1 p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Search for food...">
        </div>

        <!-- Food Items (Checkboxes) -->
        <div id="food_list" class="mb-6">
            
            <?php
            // Fetch the list of food items from the 'foods' table
            $stmt = $conn->query("SELECT * FROM foods");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "
                <div class='mb-4 flex items-center food-item'>
                    <input type='checkbox' name='food_id[]' value='" . $row['id'] . "' class='mr-2'>
                    <label class='text-lg food-name'>" . $row['name'] . "</label>
                    <input type='number' name='grams[]' min='1' class='ml-4 w-1/4 p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500' placeholder='Grams'>
                </div>
                ";
            }
            ?>
        </div>

        <!-- Submit Button -->
        <div class="text-center">
            <button type="submit" class="px-6 py-2 bg-blue-500 text-white font-semibold rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                Add Meal
            </button>
        </div>
    </form>
</div>

<script>
    // JavaScript to filter food items
    document.getElementById('food_search').addEventListener('input', function () {
        const query = this.value.toLowerCase();
        const foodItems = document.querySelectorAll('.food-item');

        foodItems.forEach(item => {
            const foodName = item.querySelector('.food-name').textContent.toLowerCase();
            if (foodName.includes(query)) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });
    });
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
<?php 
ob_end_flush(); 
?>