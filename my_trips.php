<?php
require_once 'config/db.php';
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dep   = $_POST['departure_city'];
    $arr   = $_POST['arrival_city'];
    $date  = $_POST['trip_date'];
    $hour  = $_POST['trip_hour'];
    $price = $_POST['price'];
    $seats = $_POST['available_seats'];

    $stmt = $conn->prepare("INSERT INTO trips (driver_id, departure_city, arrival_city, trip_date, trip_hour, price, available_seats) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssdi", $user_id, $dep, $arr, $date, $hour, $price, $seats);
    $stmt->execute();
    $success = "Trajet ajouté !";
}

if (isset($_GET['delete'])) {
    $del_id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM trips WHERE id = ? AND driver_id = ?");
    $stmt->bind_param("ii", $del_id, $user_id);
    $stmt->execute();
    header("Location: /my_trips.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM trips WHERE driver_id = ? ORDER BY trip_date ASC, trip_hour ASC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$trips = $stmt->get_result();
?>

<h1 class="text-2xl font-bold mb-6">Mes trajets</h1>

<?php if (isset($success)): ?>
    <div class="bg-green-50 text-green-700 p-3 rounded mb-4 text-sm"><?= $success ?></div>
<?php endif; ?>

<form method="POST" class="bg-white p-6 rounded-lg shadow mb-8 grid gap-4 md:grid-cols-3">
    <input type="text" name="departure_city" placeholder="Ville de départ" required class="border rounded px-3 py-2">
    <input type="text" name="arrival_city" placeholder="Ville d'arrivée" required class="border rounded px-3 py-2">
    <input type="date" name="trip_date" required class="border rounded px-3 py-2">
    <input type="time" name="trip_hour" required class="border rounded px-3 py-2">
    <input type="number" step="0.01" name="price" placeholder="Prix (DH)" required class="border rounded px-3 py-2">
    <input type="number" name="available_seats" placeholder="Places" min="1" required class="border rounded px-3 py-2">
    <button type="submit" class="md:col-span-3 bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">
        Publier le trajet
    </button>
</form>

<div class="grid gap-4 md:grid-cols-2">
    <?php while ($trip = $trips->fetch_assoc()): ?>
        <div class="bg-white p-5 rounded-lg shadow border border-gray-100 flex justify-between items-center">
            <div>
                <h2 class="font-bold text-lg">
                    <?= htmlspecialchars($trip['departure_city']) ?> → <?= htmlspecialchars($trip['arrival_city']) ?>
                </h2>
                <p class="text-sm text-gray-600">
                    <?= $trip['trip_date'] ?> à <?= substr($trip['trip_hour'], 0, 5) ?> |
                    <?= $trip['price'] ?> DH | <?= $trip['available_seats'] ?> places
                </p>
            </div>
            <a href="/my_trips.php?delete=<?= $trip['id'] ?>"
               onclick="return confirm('Supprimer ce trajet ?')"
               class="text-sm bg-red-50 text-red-600 px-3 py-1 rounded hover:bg-red-100">
                Supprimer
            </a>
        </div>
    <?php endwhile; ?>
</div>

</main>
</body>
</html>