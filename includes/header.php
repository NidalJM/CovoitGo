<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CovoitGo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen">
    <nav class="bg-white shadow-sm border-b mb-6">
        <div class="max-w-5xl mx-auto px-4 py-3 flex justify-between items-center">
            <a href="/index.php" class="text-xl font-bold text-indigo-600">CovoitGo</a>
            <div class="flex items-center gap-4 text-sm">
                <a href="/index.php" class="hover:text-indigo-600">Trajets</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="/my_trips.php" class="hover:text-indigo-600">Mes trajets</a>
                    <a href="/my_reservations.php" class="hover:text-indigo-600">Mes réservations</a>
                    <span class="text-gray-500"><?= $_SESSION['user_name'] ?></span>
                    <a href="/logout.php" class="bg-red-50 text-red-600 px-3 py-1 rounded hover:bg-red-100">Déconnexion</a>
                <?php else: ?>
                    <a href="/login.php" class="hover:text-indigo-600">Connexion</a>
                    <a href="/register.php" class="bg-indigo-600 text-white px-3 py-1 rounded hover:bg-indigo-700">Inscription</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <main class="max-w-5xl mx-auto px-4 pb-12">