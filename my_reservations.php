<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['cancel'])) {
    $res_id = (int)$_GET['cancel'];

    $stmt = $conn->prepare("SELECT trip_id, seats_reserved FROM reservations WHERE id = ? AND passenger_id = ?");
    $stmt->bind_param("ii", $res_id, $user_id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();

    if ($res) {
        $stmt = $conn->prepare("DELETE FROM reservations WHERE id = ? AND passenger_id = ?");
        $stmt->bind_param("ii", $res_id, $user_id);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            $stmt = $conn->prepare("UPDATE trips SET available_seats = available_seats + ? WHERE id = ?");
            $stmt->bind_param("ii", $res['seats_reserved'], $res['trip_id']);
            $stmt->execute();
        }
    }

    header("Location: /my_reservations.php");
    exit;
}

$sql = "SELECT reservations.id AS res_id, reservations.seats_reserved, reservations.status,
               trips.*, users.full_name, users.phone_number
        FROM reservations
        INNER JOIN trips ON reservations.trip_id = trips.id
        INNER JOIN users ON trips.driver_id = users.id
        WHERE reservations.passenger_id = ?
        ORDER BY trips.trip_date ASC, trips.trip_hour ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$reservations = $stmt->get_result();

require_once 'includes/header.php';
?>

<h1 class="text-2xl font-bold mb-6">Mes réservations</h1>

<?php if ($reservations->num_rows === 0): ?>
    <p class="text-gray-500 text-sm bg-white p-5 rounded-lg shadow border">Aucune réservation pour le moment.</p>
<?php else: ?>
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
                        Places : <?= (int)$res['seats_reserved'] ?> | Statut : <strong><?= htmlspecialchars($res['status']) ?></strong>
                    </p>
                    <p class="text-sm text-gray-600">
                        Conducteur : <?= htmlspecialchars($res['full_name']) ?> (<?= htmlspecialchars($res['phone_number']) ?>)
                    </p>
                </div>
                <a href="/my_reservations.php?cancel=<?= $res['res_id'] ?>"
                   onclick="return confirm('Annuler cette réservation ?')"
                   class="text-sm bg-red-50 text-red-600 px-3 py-1 rounded hover:bg-red-100">
                    Annuler
                </a>
            </div>
        <?php endwhile; ?>
    </div>
<?php endif; ?>

</main>
</body>
</html>