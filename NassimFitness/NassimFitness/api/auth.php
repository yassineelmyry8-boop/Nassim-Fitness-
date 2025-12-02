<?php
session_start();
require_once '../includes/db.php';
header('Content-Type: application/json');

$requestMethod = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"), true);

if ($requestMethod === 'POST') {
    if (isset($data['action'])) {
        switch ($data['action']) {
            case 'signup':
                signup($data, $conn);
                break;
            case 'login':
                login($data, $conn);
                break;
            case 'logout':
                logout();
                break;
            default:
                echo json_encode(['error' => 'Action invalide.']);
        }
    } else {
        echo json_encode(['error' => 'Aucune action spécifiée.']);
    }
} else {
    echo json_encode(['error' => 'Méthode de requête invalide.']);
}
function signup($data, $conn) {
    // Vérification des paramètres requis
    $requiredFields = ['name', 'email', 'password', 'phone', 'age', 'gender', 'weight', 'height', 'goal'];
    foreach ($requiredFields as $field) {
        if (empty($data[$field])) {
            echo json_encode(['error' => "Le champ $field est requis."]);
            return;
        }
    }

    // Sanitize and assign values to variables
    $name = htmlspecialchars($data['name']);
    $email = filter_var($data['email'], FILTER_VALIDATE_EMAIL);
    $password = $data['password'];
    $phone = htmlspecialchars($data['phone']);
    $age = filter_var($data['age'], FILTER_VALIDATE_INT);
    $gender = htmlspecialchars($data['gender']);
    $weight = filter_var($data['weight'], FILTER_VALIDATE_FLOAT);
    $height = filter_var($data['height'], FILTER_VALIDATE_FLOAT);
    $goal = htmlspecialchars($data['goal']); // Sanitize goal

    if (!$email) {
        echo json_encode(['error' => 'Adresse e-mail invalide.']);
        return;
    }

    if (!$age || $age <= 0) {
        echo json_encode(['error' => 'Âge invalide.']);
        return;
    }

    if (!$weight || $weight <= 0) {
        echo json_encode(['error' => 'Poids invalide.']);
        return;
    }

    if (!$height || $height <= 0) {
        echo json_encode(['error' => 'Taille invalide.']);
        return;
    }

    if (!in_array($goal, ['lose weight', 'gain weight'])) {
        echo json_encode(['error' => 'Objectif invalide.']);
        return;
    }

    // Hash du mot de passe
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    try {
        // Vérifier si l'e-mail existe déjà
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        if ($stmt->fetch()) {
            echo json_encode(['error' => 'Cet e-mail est déjà utilisé.']);
            return;
        }

        // Insérer dans la table users
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, age, gender, weight, height, goal) VALUES (:name, :email, :password, :phone, :age, :gender, :weight, :height, :goal)");
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword,
            'phone' => $phone,
            'age' => $age,
            'gender' => $gender,
            'weight' => $weight,
            'height' => $height,
            'goal' => $goal
        ]);
         
        echo json_encode(['message' => 'Inscription réussie.']);
    } catch (PDOException $e) {
        error_log("Erreur lors de l'inscription : " . $e->getMessage());
        echo json_encode(['error' => 'Erreur lors de l\'inscription. Veuillez réessayer plus tard.']);
    }
}

function login($data, $conn) {
    if (empty($data['email']) || empty($data['password'])) {
        echo json_encode(['error' => 'E-mail et mot de passe sont requis.']);
        return;
    }

    $email = filter_var($data['email'], FILTER_VALIDATE_EMAIL);
    $password = $data['password'];

    if (!$email) {
        echo json_encode(['error' => 'Adresse e-mail invalide.']);
        return;
    }

    try {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            echo json_encode(['message' => 'Connexion réussie.', 'user' => $user['name']]);
        } else {
            echo json_encode(['error' => 'E-mail ou mot de passe incorrect.']);
        }
    } catch (PDOException $e) {
        error_log("Erreur lors de la connexion : " . $e->getMessage());
        echo json_encode(['error' => 'Erreur lors de la connexion. Veuillez réessayer plus tard.']);
    }
}

function logout() {
    session_destroy();
    echo json_encode(['message' => 'Déconnexion réussie.']);
}
?>
