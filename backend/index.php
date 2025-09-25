<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DocManager - Accueil</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-gradient-to-br from-blue-100 to-blue-300 min-h-screen flex flex-col">

<!-- Header sticky -->
<header class="bg-white shadow-md py-4 px-6 flex justify-between items-center sticky top-0 z-50">
  <h1 class="text-2xl font-bold text-blue-600">📂 DocManager</h1>
  <nav class="space-x-4">
    <a href="../backend/login.php" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Connexion</a>
    <a href="../backend/register.php" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">Inscription</a>
  </nav>
</header>

<!-- Hero section -->
<section class="flex-1 flex flex-col md:flex-row justify-center items-center text-center md:text-left px-6 md:px-20 py-12">
  <div class="md:w-1/2 space-y-6">
    <h2 class="text-5xl font-bold text-blue-700 animate-fadeIn">Bienvenue sur DocManager</h2>
    <p class="text-gray-700 text-lg md:text-xl animate-fadeIn delay-200">
      Gérez vos documents en toute simplicité. Uploadez, téléchargez et organisez vos fichiers en toute sécurité.
    </p>
    <div class="space-x-4 animate-fadeIn delay-400">
      <a href="../backend/upload.php" class="px-6 py-3 bg-blue-600 text-white rounded-xl font-semibold hover:bg-blue-700 transition shadow-lg hover:shadow-xl">Uploader un document</a>
      <a href="../backend/login.php" class="px-6 py-3 bg-green-500 text-white rounded-xl font-semibold hover:bg-green-600 transition shadow-lg hover:shadow-xl">Accéder au Dashboard</a>
    </div>
  </div>
  <div class="md:w-1/2 mt-10 md:mt-0">
    <img src="../img/4.jpg" alt="Illustration documents" style="border-radius: 1rem;" class="w-full animate-bounce-slow">
  </div>
</section>

<!-- Fonctionnalités -->
<section class="bg-white py-12 px-6">
  <div class="max-w-6xl mx-auto grid md:grid-cols-3 gap-8 text-center">
    <div class="p-6 bg-blue-50 rounded-xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
      <svg class="w-12 h-12 mx-auto mb-4 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M12 12v8m0 0l-3-3m3 3l3-3m-9-7h6a2 2 0 012 2v1H5v-1a2 2 0 012-2z"/>
      </svg>
      <h3 class="text-xl font-bold text-blue-700 mb-2">Upload facile</h3>
      <p class="text-gray-700">Ajoutez vos fichiers en quelques clics grâce à notre interface simple et moderne.</p>
    </div>
    <div class="p-6 bg-green-50 rounded-xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
      <svg class="w-12 h-12 mx-auto mb-4 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M12 12v8m0 0l-3-3m3 3l3-3"/>
      </svg>
      <h3 class="text-xl font-bold text-green-700 mb-2">Téléchargement rapide</h3>
      <p class="text-gray-700">Téléchargez vos documents à tout moment avec un simple clic.</p>
    </div>
    <div class="p-6 bg-yellow-50 rounded-xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
      <svg class="w-12 h-12 mx-auto mb-4 text-yellow-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 12v8m0 0l-3-3m3 3l3-3"/>
      </svg>
      <h3 class="text-xl font-bold text-yellow-700 mb-2">Sécurité</h3>
      <p class="text-gray-700">Vos fichiers sont stockés de manière sécurisée, accessibles uniquement à votre compte.</p>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="bg-gray-800 text-gray-300 text-center py-6 mt-auto">
  <p>&copy; <?php echo date("Y"); ?> DocManager. Tous droits réservés.</p>
</footer>

<!-- Animations -->
<style>
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fadeIn { animation: fadeIn 1s forwards; }
.animate-fadeIn.delay-200 { animation-delay: 0.2s; }
.animate-fadeIn.delay-400 { animation-delay: 0.4s; }

@keyframes bounce-slow {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-10px); }
}
.animate-bounce-slow { animation: bounce-slow 3s infinite; }
</style>

</body>
</html>
