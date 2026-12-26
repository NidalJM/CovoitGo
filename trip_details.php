<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'config/db.php';

$trip_id = (int)($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'] ?? null;

$stmt = $conn->prepare("SELECT t.*, u.full_name, u.phone_number FROM trips t JOIN users u ON t.driver_id = u.id WHERE t.id = ?");
$stmt->bind_param("i", $trip_id);
$stmt->execute();
$trip = $stmt->get_result()->fetch_assoc();

if (!$trip) { header("Location: /index.php"); exit; }

if (isset($_POST['reserve']) && $user_id) {
    $seats = (int)($_POST['seats'] ?? 1);
    if ($trip['driver_id'] == $user_id) {
        $error = "Vous ne pouvez pas réserver votre propre trajet.";
    } elseif ($seats < 1 || $seats > $trip['available_seats']) {
        $error = "Nombre de places invalide (disponibles : {$trip['available_seats']}).";
    } else {
        $stmt = $conn->prepare("INSERT INTO reservations (trip_id, passenger_id, seats_reserved) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $trip_id, $user_id, $seats);
        $stmt->execute();

        $stmt = $conn->prepare("UPDATE trips SET available_seats = available_seats - ? WHERE id = ?");
        $stmt->bind_param("ii", $seats, $trip_id);
        $stmt->execute();

        $trip['available_seats'] -= $seats;
        $success = "$seats place(s) réservée(s) avec succès !";
    }
}

$can_review = false;
if ($user_id) {
    $stmt = $conn->prepare("SELECT r.id FROM reservations r JOIN trips t ON r.trip_id = t.id
                            WHERE r.trip_id = ? AND r.passenger_id = ? AND r.status IN ('confirmed', 'completed') AND t.trip_date < CURDATE()");
    $stmt->bind_param("ii", $trip_id, $user_id);
    $stmt->execute();
    $can_review = $stmt->get_result()->num_rows > 0;
}

if (isset($_POST['add_review']) && $can_review) {
    $comment = trim($_POST['comment'] ?? '');
    if (!$comment) {
        $error = "Le commentaire ne peut pas être vide.";
    } else {
        $stmt = $conn->prepare("INSERT INTO reviews (trip_id, author_id, comment) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $trip_id, $user_id, $comment);
        $stmt->execute();
        $success = "Avis ajouté !";
    }
}

$stmt = $conn->prepare("SELECT r.comment, u.full_name FROM reviews r JOIN users u ON r.author_id = u.id WHERE r.trip_id = ? ORDER BY r.id DESC");
$stmt->bind_param("i", $trip_id);
$stmt->execute();
$reviews = $stmt->get_result();

require_once 'includes/header.php';
?>

<div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow space-y-6">
    <div>
        <h1 class="text-2xl font-bold mb-4"><?= htmlspecialchars($trip['departure_city']) ?> → <?= htmlspecialchars($trip['arrival_city']) ?></h1>
        <?php if (isset($error)): ?><div class="bg-red-50 text-red-700 p-3 rounded mb-4 text-sm"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <?php if (isset($success)): ?><div class="bg-green-50 text-green-700 p-3 rounded mb-4 text-sm"><?= htmlspecialchars($success) ?></div><?php endif; ?>

        <div class="space-y-2 text-gray-700 mb-6">
            <p><strong>Date :</strong> <?= $trip['trip_date'] ?> à <?= substr($trip['trip_hour'], 0, 5) ?></p>
            <p><strong>Prix :</strong> <?= $trip['price'] ?> DH</p>
            <p><strong>Places disponibles :</strong> <?= $trip['available_seats'] ?></p>
            <p><strong>Conducteur :</strong> <?= htmlspecialchars($trip['full_name']) ?></p>
            <p><strong>Téléphone :</strong> <?= htmlspecialchars($trip['phone_number']) ?></p>
        </div>

        <?php if (!$user_id): ?>
            <a href="/login.php" class="block text-center bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">Connectez-vous pour réserver</a>
        <?php elseif ($trip['driver_id'] == $user_id): ?>
            <p class="text-center text-gray-500 text-sm">C'est votre propre trajet.</p>
        <?php elseif ($trip['available_seats'] > 0): ?>
            <form method="POST" class="flex gap-2">
                <input type="number" name="seats" value="1" min="1" max="<?= $trip['available_seats'] ?>" required class="w-24 border rounded px-3 py-2">
                <button name="reserve" class="flex-1 bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">Réserver</button>
            </form>
        <?php else: ?>
            <p class="text-center text-red-600 font-medium">Complet</p>
        <?php endif; ?>
    </div>

    <hr>

    <div>
        <h2 class="text-xl font-bold mb-3">Avis</h2>
        <?php if ($can_review): ?>
            <form method="POST" class="mb-4 space-y-2">
                <textarea name="comment" placeholder="Laissez votre avis..." required class="w-full border rounded px-3 py-2 text-sm"></textarea>
                <button name="add_review" class="bg-indigo-600 text-white text-sm px-4 py-2 rounded hover:bg-indigo-700">Publier l'avis</button>
            </form>
        <?php endif; ?>

        <?php if ($reviews->num_rows === 0): ?>
            <p class="text-sm text-gray-500">Aucun avis pour le moment.</p>
        <?php else: ?>
            <div class="space-y-2">
                <?php while ($rev = $reviews->fetch_assoc()): ?>
                    <div class="bg-gray-50 p-3 rounded border text-sm">
                        <p class="font-bold"><?= htmlspecialchars($rev['full_name']) ?></p>
                        <p class="text-gray-700"><?= htmlspecialchars($rev['comment']) ?></p>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
</main>
</body>
</html>