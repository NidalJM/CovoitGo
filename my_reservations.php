<?php
require_once 'config/db.php';
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['cancel']) && isset($_GET['trip_id'])) {
    $res_id  = $_GET['cancel'];
    $trip_id = $_GET['trip_id'];

    $stmt = $conn->prepare("DELETE FROM reservations WHERE id = ? AND passenger_id = ?");
    $stmt->bind_param("ii", $res_id, $user_id);
    $stmt->execute();

    $stmt = $conn->prepare("UPDATE trips SET available_seats = available_seats + 1 WHERE id = ?");
    $stmt->bind_param("i", $trip_id);
    $stmt->execute();

    header("Location: /my_reservations.php");
    exit;
}

$sql = "SELECT reservations.id AS res_id, trips.*, users.full_name, users.phone_number
        FROM reservations
        INNER JOIN trips ON reservations.trip_id = trips.id
        INNER JOIN users ON trips.driver_id = users.id
        WHERE reservations.passenger_id = ?
        ORDER BY trips.trip_date ASC, trips.trip_hour ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$reservations = $stmt->get_result();
?>

<h1 class="text-2xl font-bold mb-6">Mes réservations</h1>

<div class="grid gap-4 md:grid-cols-2">
    <?php while ($res = $reservations->fetch_assoc()): ?>
        <div class="bg-white p-5 rounded-lg shadow border border-gray-100 flex justify-between items-center">
            <div>
                <h2 class="font-bold text-lg">
                    <?= htmlspecialchars($res['departure_city']) ?> → <?= htmlspecialchars($res['arrival_city']) ?>
                </h2>
                <p class="text-sm text-gray-600">
                    <?= $res['trip_date'] ?> à <?= substr($res['trip_hour'], 0, 5) ?> | <?= $res['price'] ?> DH
                </p>
                <p class="text-sm text-gray-600">
                    Conducteur : <?= htmlspecialchars($res['full_name']) ?> (<?= htmlspecialchars($res['phone_number']) ?>)
                </p>
            </div>
            <a href="/my_reservations.php?cancel=<?= $res['res_id'] ?>&trip_id=<?= $res['id'] ?>"
               onclick="return confirm('Annuler cette réservation ?')"
               class="text-sm bg-red-50 text-red-600 px-3 py-1 rounded hover:bg-red-100">
                Annuler
            </a>
        </div>
    <?php endwhile; ?>
</div>

</main>
</body>
</html>