
<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Supprimer un fichier
if (isset($_GET['delete'])) {
    $fileId = (int)$_GET['delete'];
    $stmt = $conn->prepare("SELECT filepath FROM files WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $fileId, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $file = $result->fetch_assoc();

    if ($file && file_exists($file['filepath'])) {
        unlink($file['filepath']);
        $stmtDel = $conn->prepare("DELETE FROM files WHERE id = ? AND user_id = ?");
        $stmtDel->bind_param("ii", $fileId, $_SESSION['user_id']);
        $stmtDel->execute();
        $stmtDel->close();
    }

    $stmt->close();
    $_SESSION['message'] = "Fichier supprimé avec succès.";
    header("Location: dashboard.php");
    exit();
}

// Récupérer fichiers
$stmt = $conn->prepare("SELECT * FROM files WHERE user_id = ? ORDER BY uploaded_at DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$files = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - DocManager</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="../frontend/assets/css/style.css">
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

<header class="bg-blue-600 text-white p-4 flex justify-between items-center">
    <h1 class="text-xl font-bold">📂 DocManager</h1>
    <nav>
        <a href="upload.php" class="bg-white text-blue-600 px-4 py-2 rounded-lg shadow hover:bg-gray-200">Uploader</a>
        <a href="logout.php" class="ml-3 bg-red-500 px-4 py-2 rounded-lg shadow hover:bg-red-600">Déconnexion</a>
    </nav>
</header>

<main class="flex-1 container mx-auto p-6">
    <h2 class="text-2xl font-semibold text-gray-700 mb-6">Bienvenue, 
        <span class="text-blue-600"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
    </h2>

    <?php if (isset($_SESSION['message'])): ?>
        <p class="text-center text-red-500 mb-4"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></p>
    <?php endif; ?>

    <div class="bg-white p-6 rounded-xl shadow-md">
        <h3 class="text-lg font-bold mb-4">Vos fichiers</h3>

        <?php if (count($files) > 0): ?>
            <ul class="space-y-3">
                <?php foreach ($files as $file): ?>
                    <li class="flex justify-between items-center p-3 border rounded-lg hover:bg-gray-50">
                        <div>
                            <p class="font-medium"><?php echo htmlspecialchars($file['filename']); ?></p>
                            <p class="text-sm text-gray-400">Uploadé le <?php echo $file['uploaded_at']; ?></p>
                        </div>
                        <div class="flex space-x-3">
                            <a href="<?php echo $file['filepath']; ?>" download class="bg-green-500 text-white px-3 py-1 rounded-lg hover:bg-green-600">Télécharger</a>
                            <a href="dashboard.php?delete=<?php echo $file['id']; ?>" class="bg-red-500 text-white px-3 py-1 rounded-lg hover:bg-red-600" onclick="return confirm('Voulez-vous vraiment supprimer ce fichier ?')">Supprimer</a>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="text-gray-600">Aucun fichier uploadé pour le moment.</p>
        <?php endif; ?>
    </div>
</main>

<footer class="bg-gray-800 text-gray-300 text-center p-4">
    <p>&copy; <?php echo date("Y"); ?> DocManager. Tous droits réservés.</p>
</footer>

</body>
</html>
