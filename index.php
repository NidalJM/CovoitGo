<?php
require_once 'config/db.php';
require_once 'includes/header.php';

$departure = $_GET['departure'] ?? '';
$arrival   = $_GET['arrival'] ?? '';

$sql = "SELECT trips.*, users.full_name
        FROM trips
        INNER JOIN users ON trips.driver_id = users.id
        WHERE trips.departure_city LIKE ? AND trips.arrival_city LIKE ?
        ORDER BY trips.trip_date ASC, trips.trip_hour ASC";

$stmt = $conn->prepare($sql);
$dep_search = "%$departure%";
$arr_search = "%$arrival%";
$stmt->bind_param("ss", $dep_search, $arr_search);
$stmt->execute();
$trips = $stmt->get_result();
?>

<h1 class="text-2xl font-bold mb-6">Trajets disponibles</h1>

<form method="GET" class="bg-white p-4 rounded-lg shadow mb-6 flex flex-wrap gap-3">
    <input type="text" name="departure" placeholder="Ville de départ (ex: Safi)"
           value="<?= htmlspecialchars($departure) ?>"
           class="flex-1 border rounded px-3 py-2">
    <input type="text" name="arrival" placeholder="Ville d'arrivée (ex: Marrakech)"
           value="<?= htmlspecialchars($arrival) ?>"
           class="flex-1 border rounded px-3 py-2">
    <button type="submit" class="bg-indigo-600 text-white px-5 py-2 rounded hover:bg-indigo-700">
        Rechercher
    </button>
    <?php if ($departure || $arrival): ?>
        <a href="/index.php" class="px-4 py-2 border rounded text-gray-600 hover:bg-gray-100">Reset</a>
    <?php endif; ?>
</form>

<?php if ($trips->num_rows === 0): ?>
    <p class="text-gray-500 text-sm bg-white p-5 rounded-lg shadow border">Aucun trajet trouvé.</p>
<?php else: ?>
    <div class="grid gap-4 md:grid-cols-2">
        <?php while ($trip = $trips->fetch_assoc()): ?>
            <div class="bg-white p-5 rounded-lg shadow border border-gray-100 flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start mb-2">
                        <h2 class="text-lg font-bold text-gray-800">
                            <?= htmlspecialchars($trip['departure_city']) ?> → <?= htmlspecialchars($trip['arrival_city']) ?>
                        </h2>
                        <span class="text-lg font-bold text-indigo-600"><?= $trip['price'] ?> DH</span>
                    </div>
                    <p class="text-sm text-gray-600 mb-1">
                        Date : <?= $trip['trip_date'] ?> à <?= substr($trip['trip_hour'], 0, 5) ?>
                    </p>
                    <p class="text-sm text-gray-600 mb-1">
                        Conducteur : <?= htmlspecialchars($trip['full_name']) ?>
                    </p>
                    <p class="text-sm text-gray-600 mb-4">
                        Places disponibles : <?= $trip['available_seats'] ?>
                    </p>
                </div>
                <a href="/trip_details.php?id=<?= $trip['id'] ?>"
                   class="text-center bg-indigo-50 text-indigo-700 font-medium py-2 rounded hover:bg-indigo-100">
                    Voir détails / Réserver
                </a>
            </div>
        <?php endwhile; ?>
    </div>
<?php endif; ?>

</main>
</body>
</html>