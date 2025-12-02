<?php
// Ensure user is logged in
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include '../includes/db.php'; // Ensure this file initializes a PDO connection as $conn
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Update user details
    $name = $_POST['name'];
    $email = $_POST['email'];

    $sql = "UPDATE users SET name = :name, email = :email WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':name', $name);
    $stmt->bindValue(':email', $email);
    $stmt->bindValue(':id', $user_id, PDO::PARAM_INT);
    $stmt->execute();

    header("Location: profile.php");
    exit;
}

// Fetch current user details
$sql = "SELECT * FROM users WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindValue(':id', $user_id, PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">

    <div class="container mx-auto my-8 p-4 bg-white rounded-lg shadow-lg">
        <h1 class="text-2xl font-semibold mb-6 text-center">Edit Profile</h1>
        <form method="POST">
            <div class="mb-4">
                <label for="name" class="text-sm font-semibold text-gray-700">Name:</label>
                <input type="text" id="name" name="name" class="mt-2 w-full px-4 py-2 border border-gray-300 rounded-md" value="<?php echo $user['name']; ?>" required>
            </div>
            <div class="mb-4">
                <label for="email" class="text-sm font-semibold text-gray-700">Email:</label>
                <input type="email" id="email" name="email" class="mt-2 w-full px-4 py-2 border border-gray-300 rounded-md" value="<?php echo $user['email']; ?>" required>
            </div>
            <div class="flex justify-end mt-6">
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">Save Changes</button>
            </div>
        </form>
    </div>

</body>
</html>
