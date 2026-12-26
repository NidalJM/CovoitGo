<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) { header("Location: /login.php"); exit; }
$user_id = $_SESSION['user_id'];

if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM trips WHERE id = ? AND driver_id = ?");
    $stmt->bind_param("ii", $_GET['delete'], $user_id);
    $stmt->execute();
    header("Location: /my_trips.php"); exit;
}

if (isset($_POST['update_status'])) {
    $stmt = $conn->prepare("UPDATE reservations r JOIN trips t ON r.trip_id = t.id SET r.status = ? WHERE r.id = ? AND t.driver_id = ?");
    $stmt->bind_param("sii", $_POST['status'], $_POST['res_id'], $user_id);
    $stmt->execute();
    $success = "Statut mis à jour.";
}

if (isset($_POST['save_trip'])) {
    $dep = trim($_POST['departure_city']); $arr = trim($_POST['arrival_city']);
    $date = $_POST['trip_date']; $hour = $_POST['trip_hour'];
    $price = (float)$_POST['price']; $seats = (int)$_POST['available_seats'];

    if (!$dep || !$arr || $price <= 0 || $seats < 1) {
        $error = "Champs invalides.";
    } elseif (!empty($_POST['trip_id'])) {
        $stmt = $conn->prepare("UPDATE trips SET departure_city=?, arrival_city=?, trip_date=?, trip_hour=?, price=?, available_seats=? WHERE id=? AND driver_id=?");
        $stmt->bind_param("ssssdiii", $dep, $arr, $date, $hour, $price, $seats, $_POST['trip_id'], $user_id);
        $stmt->execute();
        $success = "Trajet modifié !";
    } else {
        $stmt = $conn->prepare("INSERT INTO trips (driver_id, departure_city, arrival_city, trip_date, trip_hour, price, available_seats) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssdi", $user_id, $dep, $arr, $date, $hour, $price, $seats);
        $stmt->execute();
        $success = "Trajet ajouté !";
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM trips WHERE id = ? AND driver_id = ?");
    $stmt->bind_param("ii", $_GET['edit'], $user_id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

$stmt = $conn->prepare("SELECT * FROM trips WHERE driver_id = ? ORDER BY trip_date ASC");
$stmt->bind_param("i", $user_id); $stmt->execute();
$trips = $stmt->get_result();

$stmt = $conn->prepare("SELECT r.id, r.seats_reserved, r.status, t.departure_city, t.arrival_city, u.full_name
                        FROM reservations r JOIN trips t ON r.trip_id = t.id JOIN users u ON r.passenger_id = u.id
                        WHERE t.driver_id = ?");
$stmt->bind_param("i", $user_id); $stmt->execute();
$reservations = $stmt->get_result();

require_once 'includes/header.php';
?>

<h1 class="text-2xl font-bold mb-6">Mes trajets</h1>
<?php if (isset($error)): ?><div class="bg-red-50 text-red-700 p-3 rounded mb-4 text-sm"><?= $error ?></div><?php endif; ?>
<?php if (isset($success)): ?><div class="bg-green-50 text-green-700 p-3 rounded mb-4 text-sm"><?= $success ?></div><?php endif; ?>

<form method="POST" class="bg-white p-6 rounded-lg shadow mb-8 grid gap-4 md:grid-cols-3">
    <input type="hidden" name="trip_id" value="<?= $edit['id'] ?? '' ?>">
    <input type="text" name="departure_city" placeholder="Départ" value="<?= htmlspecialchars($edit['departure_city'] ?? '') ?>" required class="border rounded px-3 py-2">
    <input type="text" name="arrival_city" placeholder="Arrivée" value="<?= htmlspecialchars($edit['arrival_city'] ?? '') ?>" required class="border rounded px-3 py-2">
    <input type="date" name="trip_date" value="<?= $edit['trip_date'] ?? '' ?>" required class="border rounded px-3 py-2">
    <input type="time" name="trip_hour" value="<?= isset($edit['trip_hour']) ? substr($edit['trip_hour'], 0, 5) : '' ?>" required class="border rounded px-3 py-2">
    <input type="number" step="0.01" name="price" placeholder="Prix (DH)" value="<?= $edit['price'] ?? '' ?>" required class="border rounded px-3 py-2">
    <input type="number" name="available_seats" placeholder="Places" min="1" value="<?= $edit['available_seats'] ?? '' ?>" required class="border rounded px-3 py-2">
    <button name="save_trip" class="md:col-span-3 bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">
        <?= $edit ? 'Modifier le trajet' : 'Publier le trajet' ?>
    </button>
</form>

<div class="grid gap-4 md:grid-cols-2 mb-8">
    <?php while ($t = $trips->fetch_assoc()): ?>
        <div class="bg-white p-5 rounded-lg shadow border flex justify-between items-center">
            <div>
                <h2 class="font-bold"><?= htmlspecialchars($t['departure_city']) ?> → <?= htmlspecialchars($t['arrival_city']) ?></h2>
                <p class="text-sm text-gray-600"><?= $t['trip_date'] ?> à <?= substr($t['trip_hour'], 0, 5) ?> | <?= $t['price'] ?> DH | <?= $t['available_seats'] ?> places</p>
            </div>
            <div class="flex gap-2 text-sm">
                <a href="?edit=<?= $t['id'] ?>" class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded">Modifier</a>
                <a href="?delete=<?= $t['id'] ?>" onclick="return confirm('Supprimer ?')" class="bg-red-50 text-red-600 px-3 py-1 rounded">Supprimer</a>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<h2 class="text-xl font-bold mb-4">Réservations reçues</h2>
<div class="grid gap-4 md:grid-cols-2">
    <?php while ($r = $reservations->fetch_assoc()): ?>
        <form method="POST" class="bg-white p-4 rounded-lg shadow border flex justify-between items-center">
            <input type="hidden" name="res_id" value="<?= $r['id'] ?>">
            <div class="text-sm">
                <p class="font-bold"><?= htmlspecialchars($r['full_name']) ?> (<?= $r['seats_reserved'] ?> pl.)</p>
                <p class="text-gray-600"><?= htmlspecialchars($r['departure_city']) ?> → <?= htmlspecialchars($r['arrival_city']) ?></p>
            </div>
            <div class="flex gap-2">
                <select name="status" class="border rounded px-2 py-1 text-sm">
                    <?php foreach (['pending', 'confirmed', 'completed', 'cancelled'] as $s): ?>
                        <option value="<?= $s ?>" <?= $r['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
                <button name="update_status" class="bg-indigo-600 text-white text-sm px-3 py-1 rounded">OK</button>
            </div>
        </form>
    <?php endwhile; ?>
</div>
</main></body></html>