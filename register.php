<?php
require_once 'config/db.php';
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone_number']);
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if (!preg_match('/^(?:\+212|0)[5-7][0-9]{8}$/', $phone)) {
        $error = "Veuillez entrer un numéro de téléphone marocain valide (ex: 0612345678).";
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone_number, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $phone, $pass);
            $stmt->execute();
            $success = "Compte créé !";
        } catch (mysqli_sql_exception $e) {
            $error = "Cet email est déjà utilisé.";
        }
    }
}
?>

<div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-4">Inscription</h1>

    <?php if (isset($error)): ?>
        <div class="bg-red-50 text-red-700 p-3 rounded mb-4 text-sm">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <?php if (isset($success)): ?>
        <div class="bg-green-50 text-green-700 p-3 rounded mb-4 text-sm">
            <?= $success ?> <a href="/login.php" class="underline font-semibold">Se connecter</a>
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
        <div>
            <label class="block text-sm font-medium mb-1">Nom complet</label>
            <input type="text" name="full_name" required class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" required class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Téléphone</label>
            <input type="tel" name="phone_number" pattern="^(?:\+212|0)[5-7][0-9]{8}$" placeholder="Ex: 0612345678" title="Veuillez entrer un numéro de téléphone marocain valide (ex: 0612345678 ou +212612345678)." required class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Mot de passe</label>
            <input type="password" name="password" required class="w-full border rounded px-3 py-2">
        </div>
        <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">
            S'inscrire
        </button>
    </form>
</div>

</main>
</body>
</html>