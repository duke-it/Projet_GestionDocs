<?php
session_start();
require 'db.php'; // connexion DB

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // Rechercher l'utilisateur par email
    $sql = "SELECT id, username, email, password FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Vérifier le mot de passe
            if (password_verify($password, $user["password"])) {
                // Stocker l’utilisateur en session
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["username"] = $user["username"];
                header("Location: dashboard.php"); // Redirection
                exit();
            } else {
                $_SESSION["message"] = "Mot de passe incorrect.";
            }
        } else {
            $_SESSION["message"] = "Aucun compte trouvé avec cet email.";
        }
        $stmt->close();
    } else {
        $_SESSION["message"] = "Erreur SQL : " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion - DocManager</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="../frontend/assets/css/style.css">
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

  <div class="w-full max-w-md bg-white shadow-lg rounded-xl p-8">
    <h2 class="text-2xl font-bold text-center text-blue-600 mb-6">Se connecter</h2>

    <!-- Message d’erreur -->
    <?php if (isset($_SESSION['message'])): ?>
      <p class="text-center text-red-500 mb-4">
        <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
      </p>
    <?php endif; ?>

    <form action="login.php" method="POST" class="space-y-4">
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
      <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700">
        Connexion
      </button>
    </form>

    <p class="text-center text-gray-600 mt-6">
      Pas encore de compte ?
      <a href="register.php" class="text-blue-600 hover:underline">Inscris-toi ici</a>
    </p>
  </div>

</body>
</html>
