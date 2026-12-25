<?php
require_once 'config/db.php';
require_once 'includes/header.php';

$trip_id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("SELECT driver_id, available_seats FROM trips WHERE id = ?");
    $stmt->bind_param("i", $trip_id);
    $stmt->execute();
    $t = $stmt->get_result()->fetch_assoc();

    if ($t['driver_id'] == $user_id) {
        $error = "Vous ne pouvez pas réserver votre propre trajet.";
    } elseif ($t['available_seats'] <= 0) {
        $error = "Plus de places disponibles.";
    } else {
        $stmt = $conn->prepare("INSERT INTO reservations (trip_id, passenger_id, seats_reserved) VALUES (?, ?, 1)");
        $stmt->bind_param("ii", $trip_id, $user_id);
        $stmt->execute();

        $stmt = $conn->prepare("UPDATE trips SET available_seats = available_seats - 1 WHERE id = ?");
        $stmt->bind_param("i", $trip_id);
        $stmt->execute();

        $success = "Place réservée avec succès !";
    }
}

$stmt = $conn->prepare("SELECT trips.*, users.full_name, users.phone_number
                        FROM trips
                        INNER JOIN users ON trips.driver_id = users.id
                        WHERE trips.id = ?");
$stmt->bind_param("i", $trip_id);
$stmt->execute();
$trip = $stmt->get_result()->fetch_assoc();
?>

<div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-4">
        <?= htmlspecialchars($trip['departure_city']) ?> → <?= htmlspecialchars($trip['arrival_city']) ?>
    </h1>

    <?php if (isset($error)): ?>
        <div class="bg-red-50 text-red-700 p-3 rounded mb-4 text-sm"><?= $error ?></div>
    <?php endif; ?>

    <?php if (isset($success)): ?>
        <div class="bg-green-50 text-green-700 p-3 rounded mb-4 text-sm">
            <?= $success ?> <a href="/my_reservations.php" class="underline font-semibold">Voir mes réservations</a>
        </div>
    <?php endif; ?>

    <div class="space-y-2 text-gray-700 mb-6">
        <p><strong>Date :</strong> <?= $trip['trip_date'] ?> à <?= substr($trip['trip_hour'], 0, 5) ?></p>
        <p><strong>Prix :</strong> <?= $trip['price'] ?> DH</p>
        <p><strong>Places disponibles :</strong> <?= $trip['available_seats'] ?></p>
        <p><strong>Conducteur :</strong> <?= htmlspecialchars($trip['full_name']) ?></p>
        <p><strong>Téléphone :</strong> <?= htmlspecialchars($trip['phone_number']) ?></p>
    </div>

    <?php if (!isset($_SESSION['user_id'])): ?>
        <a href="/login.php" class="block text-center bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">
            Connectez-vous pour réserver
        </a>
    <?php elseif ($trip['driver_id'] == $_SESSION['user_id']): ?>
        <p class="text-center text-gray-500 text-sm">C'est votre propre trajet.</p>
    <?php elseif ($trip['available_seats'] > 0): ?>
        <form method="POST">
            <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">
                Réserver une place
            </button>
        </form>
    <?php else: ?>
        <p class="text-center text-red-600 font-medium">Complet</p>
    <?php endif; ?>
</div>

</main>
</body>
</html>