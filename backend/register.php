<?php
session_start();
require 'db.php'; // Connexion à la base

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Vérifications basiques
    if (empty($username) || empty($email) || empty($password)) {
        $_SESSION['message'] = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['message'] = "Email invalide.";
    } elseif ($password !== $confirm_password) {
        $_SESSION['message'] = "Les mots de passe ne correspondent pas.";
    } else {
        // Vérifier si l'email existe déjà
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $_SESSION['message'] = "Un compte existe déjà avec cet email.";
        } else {
            // Hash du mot de passe
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insérer l'utilisateur
            $stmt_insert = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt_insert->bind_param("sss", $username, $email, $hashed_password);

            if ($stmt_insert->execute()) {
                $_SESSION['message'] = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
                header("Location: login.php");
                exit();
            } else {
                $_SESSION['message'] = "Erreur lors de l'inscription. Réessayez.";
            }
            $stmt_insert->close();
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inscription - DocManager</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="../frontend/assets/css/style.css">
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="w-full max-w-md bg-white shadow-lg rounded-xl p-8">
    <h2 class="text-2xl font-bold text-center text-blue-600 mb-6">Créer un compte</h2>

    <!-- Message -->
    <?php if (isset($_SESSION['message'])): ?>
        <p class="text-center text-red-500 mb-4">
            <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
        </p>
    <?php endif; ?>

    <form action="register.php" method="POST" class="space-y-4">
        <div>
            <label class="block text-gray-700">Nom d'utilisateur</label>
            <input type="text" name="username" placeholder="Votre nom"
                   class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-400" required>
        </div>
        <div>
            <label class="block text-gray-700">Email</label>
            <input type="email" name="email" placeholder="exemple@mail.com"
                   class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-400" required>
        </div>
        <div>
            <label class="block text-gray-700">Mot de passe</label>
            <input type="password" name="password" placeholder="********"
                   class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-400" required>
        </div>
        <div>
            <label class="block text-gray-700">Confirmer le mot de passe</label>
            <input type="password" name="confirm_password" placeholder="********"
                   class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-400" required>
        </div>
        <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700">
            S'inscrire
        </button>
    </form>

    <p class="text-center text-gray-600 mt-6">
        Déjà un compte ? <a href="login.php" class="text-blue-600 hover:underline">Connectez-vous ici</a>
    </p>
</div>

</body>
</html>
