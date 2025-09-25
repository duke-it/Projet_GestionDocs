<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['message'] = "Veuillez vous connecter pour accéder à cette page.";
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['file']) && $_FILES['file']['error'] === 0) {
        $filename = $_FILES['file']['name'];
        $filepath = '../uploads/' . basename($filename);

        if (!is_dir('../uploads')) {
            mkdir('../uploads', 0755, true);
        }

        if (move_uploaded_file($_FILES['file']['tmp_name'], $filepath)) {
            $stmt = $conn->prepare("INSERT INTO files (user_id, filename, filepath) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $_SESSION['user_id'], $filename, $filepath);
            $stmt->execute();
            $stmt->close();

            $_SESSION['message'] = "Fichier uploadé avec succès !";
        } else {
            $_SESSION['message'] = "Erreur lors de l'upload.";
        }
    } else {
        $_SESSION['message'] = "Aucun fichier sélectionné ou erreur lors de l'upload.";
    }
    header("Location: upload.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Upload Document - DocManager</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
/* Zone Drag & Drop */
#drop-zone {
  transition: all 0.3s ease;
}
#drop-zone.dragover {
  background-color: #ebf8ff;
  border-color: #3b82f6;
}
</style>
</head>
<body class="bg-gradient-to-br from-blue-100 to-blue-300 min-h-screen flex items-center justify-center">

<div class="w-full max-w-lg bg-white rounded-2xl shadow-2xl p-8 relative overflow-hidden">
    <h2 class="text-3xl font-bold text-center text-blue-700 mb-8">📤 Uploader un Document</h2>

    <?php if (isset($_SESSION['message'])): ?>
        <p class="text-center text-red-500 mb-6 font-medium">
            <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
        </p>
    <?php endif; ?>

    <form action="upload.php" method="POST" enctype="multipart/form-data" class="flex flex-col items-center space-y-6">
        <div id="drop-zone" class="w-full flex flex-col items-center justify-center border-4 border-dashed border-blue-400 rounded-xl p-10 cursor-pointer hover:border-blue-600 hover:bg-blue-50 transition">
            <svg class="w-12 h-12 mb-4 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M12 12v8m0 0l-3-3m3 3l3-3m-9-7h6a2 2 0 012 2v1H5v-1a2 2 0 012-2z"/>
            </svg>
            <span class="text-gray-600 font-medium">Glissez-déposez ou cliquez pour choisir un fichier</span>
            <input type="file" name="file" id="file-input" class="hidden" required>
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-xl font-semibold hover:bg-blue-700 transition shadow-lg hover:shadow-xl">
            Upload
        </button>
    </form>

    <p class="text-center text-gray-500 mt-6">
        <a href="dashboard.php" class="text-blue-700 font-medium hover:underline">← Retour au Dashboard</a>
    </p>
</div>

<script>
const dropZone = document.getElementById('drop-zone');
const fileInput = document.getElementById('file-input');

dropZone.addEventListener('click', () => fileInput.click());

dropZone.addEventListener('dragover', (e) => {
    e.preventDefault();
    dropZone.classList.add('dragover');
});

dropZone.addEventListener('dragleave', () => {
    dropZone.classList.remove('dragover');
});

dropZone.addEventListener('drop', (e) => {
    e.preventDefault();
    dropZone.classList.remove('dragover');

    if (e.dataTransfer.files.length) {
        fileInput.files = e.dataTransfer.files;
    }
});
</script>

</body>
</html>
