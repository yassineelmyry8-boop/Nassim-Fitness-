<?php
ob_start();
session_start(); // Initialize the session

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
                <a href="dashboard.php"  class="flex font-semibold items-center py-2 px-4  text-white hover:bg-[#f59e0b] hover:text-black rounded-md">
                    <i class="ri-home-2-line mr-3 text-lg"></i>
                    <span class="text-sm">Dashboard</span>
                </a>
            </li>
            <!-- Workout Plans -->
            <li class="mb-1">
                <a href="tasks.php" class="flex font-semibold items-center py-2 px-4  bg-[#f59e0b]  text-black rounded-md">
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

    <main class="w-full md:w-[calc(100%-256px)] md:ml-64 bg-gray-300 min-h-screen transition-all main">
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
                            <h2 class="text-sm font-semibold text-[#c2410c]"><?= $_SESSION['user_name']; ?></h2>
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

// Function to get task details by ID
function getTask($conn, $taskId) {
    $stmt = $conn->prepare("SELECT * FROM tasks WHERE id = :task_id");
    $stmt->bindParam(':task_id', $taskId, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Handle Add Task
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_task'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $status = $_POST['status'];
    $priority = $_POST['priority'];
    $dueDate = $_POST['due_date'];
    $userId = $_POST['user_id'];

    try {
        $stmt = $conn->prepare("INSERT INTO tasks (title, description, status, priority, due_date, user_id) 
                                VALUES (:title, :description, :status, :priority, :due_date, :user_id)");
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':priority', $priority);
        $stmt->bindParam(':due_date', $dueDate);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();

       
        header("Location: tasks.php");  // Redirect back to tasks list
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

// Handle Edit Task
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_task'])) {
    $taskId = $_POST['task_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $status = $_POST['status'];
    $priority = $_POST['priority'];
    $dueDate = $_POST['due_date'];
    $userId = $_POST['user_id'];

    try {
        $stmt = $conn->prepare("UPDATE tasks 
                                SET title = :title, description = :description, status = :status, priority = :priority, 
                                    due_date = :due_date, user_id = :user_id 
                                WHERE id = :task_id");
        $stmt->bindParam(':task_id', $taskId);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':priority', $priority);
        $stmt->bindParam(':due_date', $dueDate);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();

        echo "Task updated successfully!";
        header("Location: tasks.php");  // Redirect back to tasks list
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

// Handle Delete Task
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['task_id'])) {
    $taskId = $_GET['task_id'];

    try {
        $stmt = $conn->prepare("DELETE FROM tasks WHERE id = :task_id");
        $stmt->bindParam(':task_id', $taskId, PDO::PARAM_INT);
        $stmt->execute();

        echo "Task deleted successfully!";
        header("Location: tasks.php");  // Redirect back to tasks list
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

// Fetch all users for the dropdown
$usersStmt = $conn->prepare("SELECT id, name FROM users");
$usersStmt->execute();
$users = $usersStmt->fetchAll(PDO::FETCH_ASSOC);

// Handle Add/Edit Task Form
if (isset($_GET['action']) && ($_GET['action'] == 'add' || $_GET['action'] == 'edit')) {
    $task = null;
    if ($_GET['action'] == 'edit' && isset($_GET['task_id'])) {
        $task = getTask($conn, $_GET['task_id']);
    }
    ?>

<h1 class="text-2xl font-bold text-center mb-6"><?= $_GET['action'] == 'add' ? 'Add New Task' : 'Edit Task'; ?></h1>

<form method="POST" action="tasksCrud.php" class="max-w-lg mx-auto p-6 bg-white rounded-lg shadow-md">
    <?php if ($_GET['action'] == 'edit' && $task): ?>
        <input type="hidden" name="task_id" value="<?= $task['id']; ?>">
    <?php endif; ?>

    <div class="mb-4">
        <label for="title" class="block text-sm font-medium text-gray-700">Task Title</label>
        <input type="text" id="title" name="title" value="<?= isset($task['title']) ? $task['title'] : ''; ?>" placeholder="Task Title" required class="mt-1 block w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <div class="mb-4">
        <label for="description" class="block text-sm font-medium text-gray-700">Task Description</label>
        <textarea id="description" name="description" placeholder="Task Description" class="mt-1 block w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"><?= isset($task['description']) ? $task['description'] : ''; ?></textarea>
    </div>

    <div class="mb-4">
        <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
        <select name="status" id="status" required class="mt-1 block w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="Pending" <?= isset($task) && $task['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
            <option value="In Progress" <?= isset($task) && $task['status'] == 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
            <option value="Completed" <?= isset($task) && $task['status'] == 'Completed' ? 'selected' : ''; ?>>Completed</option>
        </select>
    </div>

    <div class="mb-4">
        <label for="priority" class="block text-sm font-medium text-gray-700">Priority</label>
        <select name="priority" id="priority" required class="mt-1 block w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="Low" <?= isset($task) && $task['priority'] == 'Low' ? 'selected' : ''; ?>>Low</option>
            <option value="Medium" <?= isset($task) && $task['priority'] == 'Medium' ? 'selected' : ''; ?>>Medium</option>
            <option value="High" <?= isset($task) && $task['priority'] == 'High' ? 'selected' : ''; ?>>High</option>
        </select>
    </div>

    <div class="mb-4">
        <label for="due_date" class="block text-sm font-medium text-gray-700">Due Date</label>
        <input type="date" id="due_date" name="due_date" value="<?= isset($task['due_date']) ? $task['due_date'] : ''; ?>" required class="mt-1 block w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <div class="mb-4">
        <label for="user_id" class="block text-sm font-medium text-gray-700">Assign User</label>
        <select name="user_id" id="user_id" required class="mt-1 block w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Assign User</option>
            <?php foreach ($users as $user): ?>
                <option value="<?= $user['id']; ?>" <?= isset($task) && $task['user_id'] == $user['id'] ? 'selected' : ''; ?>>
                    <?= $user['name']; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="flex justify-center mt-6">
        <?php if ($_GET['action'] == 'edit'): ?>
            <button type="submit" name="edit_task" class="bg-blue-500 text-white px-6 py-2 rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">Update Task</button>
        <?php else: ?>
            <button type="submit" name="add_task" class="bg-blue-500 text-white px-6 py-2 rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">Add Task</button>
        <?php endif; ?>
    </div>
</form>

    <?php
}
ob_end_flush(); 
?>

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

